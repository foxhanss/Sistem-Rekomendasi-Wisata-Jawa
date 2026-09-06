<?php

namespace App\Http\Controllers;

use App\Models\Gejala;
use App\Models\KriteriaKategori;
use App\Models\Konsultasi;
use App\Services\RuleEngineService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ForwardChainingController extends Controller
{
    private float $thresholdValid = 0.5;

    public function index()
    {
        return redirect()->route('forward.start');
    }

    /**
     * Start baru = reset session jawaban.
     */
    public function start(Request $request)
    {
        // Hapus semua state forward chaining
        $request->session()->forget([
            'answers_by_kategori',
            'selected_gejala_ids',
            'selected_provinsi_gejala_id',
        ]); // bisa forget banyak key sekaligus [web:4382]

        return view('forward-chaining.start');
    }

    public function pertanyaan(int $step)
    {
        $kategoriList = KriteriaKategori::query()->orderBy('urutan')->get()->values();

        abort_if($kategoriList->isEmpty(), 404);
        abort_if($step < 1 || $step > $kategoriList->count(), 404);

        $current = $kategoriList[$step - 1];

        $pilihan = Gejala::query()
            ->where('kriteria_kategori_id', $current->id)
            ->orderBy('kode')
            ->get();

        $teksPertanyaan =
            $current->pertanyaan
            ?? optional($pilihan->first())->pertanyaan
            ?? 'Pilih opsi yang sesuai:';

        $pertanyaan = (object) [
            'pertanyaan' => $teksPertanyaan,
            'multi' => (bool) ($current->is_multiselect ?? false),
        ];

        $answersByKategori = $this->getAnswersByKategori();
        $selectedIds = $answersByKategori[$current->id] ?? [];

        return view('forward-chaining.pertanyaan', [
            'step' => $step,
            'totalPertanyaan' => $kategoriList->count(),
            'pertanyaan' => $pertanyaan,
            'pilihan' => $pilihan,
            'selectedIds' => $selectedIds,
        ]);
    }

    public function simpanJawaban(Request $request, int $step)
    {
        $kategoriList = KriteriaKategori::query()->orderBy('urutan')->get()->values();

        abort_if($kategoriList->isEmpty(), 404);
        abort_if($step < 1 || $step > $kategoriList->count(), 404);

        $current = $kategoriList[$step - 1];
        $isMulti = (bool) ($current->is_multiselect ?? false);

        if ($isMulti) {
            $validated = $request->validate([
                'gejala_id' => ['required', 'array', 'min:1'],
                'gejala_id.*' => ['integer', 'exists:gejala,id'],
            ]);
            $chosen = array_map('intval', $validated['gejala_id'] ?? []);
        } else {
            $validated = $request->validate([
                'gejala_id' => ['required', 'integer', 'exists:gejala,id'],
            ]);
            $chosen = [(int) ($validated['gejala_id'] ?? 0)];
        }

        $chosen = array_values(array_unique(array_filter($chosen)));

        $answersByKategori = $this->getAnswersByKategori();
        $answersByKategori[$current->id] = $chosen;

        $selected = $this->flattenAnswers($answersByKategori);

        session([
            'answers_by_kategori' => $answersByKategori,
            'selected_gejala_ids' => $selected,
        ]);

        // Step 1 dianggap provinsi
        if ($step === 1) {
            session(['selected_provinsi_gejala_id' => (int) ($chosen[0] ?? 0)]);
        }

        if ($step < $kategoriList->count()) {
            return redirect()->route('forward.pertanyaan', $step + 1);
        }

        return redirect()->route('forward.hasil');
    }

    public function hasil(Request $request, RuleEngineService $engine)
    {
        $selected = session('selected_gejala_ids', []);
        $selected = array_values(array_unique(array_map('intval', (array) $selected)));

        if (empty($selected)) {
            return redirect()->route('forward.start')
                ->with('error', 'Jawaban belum ada. Silakan mulai konsultasi dulu.');
        }

        $provinsiGejalaId = (int) session('selected_provinsi_gejala_id', 0);

        $hasil = $engine->rekomendasi(
            $selected,
            mode: 'loose',
            debug: false,
            mustHaveGejalaIds: $provinsiGejalaId ? [$provinsiGejalaId] : []
        );

        $top = null;
        if (is_object($hasil) && method_exists($hasil, 'first')) {
            $top = $hasil->first();
        } elseif (is_array($hasil)) {
            $top = reset($hasil);
        }

        $destinasiId =
            data_get($top, 'destinasi.id') ??
            data_get($top, 'destinasi_id') ??
            data_get($top, 'destinasiId') ??
            data_get($top, 'id');

        $destinasiId = (int) $destinasiId;

        $keyakinan = (float) (
            data_get($top, 'score') ??
            data_get($top, 'faktor_kepastian') ??
            data_get($top, 'cf') ??
            0.0
        );

        if ($keyakinan > 1) $keyakinan = $keyakinan / 100;
        $keyakinan = max(0.0, min(1.0, $keyakinan));

        $persentase = round($keyakinan * 100, 2);
        $validasi = $keyakinan >= $this->thresholdValid;

        $gejalaCocok = 0;
        $totalGejala = count($selected);

        if (Auth::check() && $destinasiId > 0) {
            $konsultasi = Konsultasi::create([
                'pengguna_id' => Auth::id(),
                'destinasi_id' => $destinasiId,
                'faktor_kepastian' => $keyakinan,
                'metode_inferensi' => 'forward-chaining',
            ]);

            if (!empty($selected)) {
                $konsultasi->gejala()->attach($selected);
            }
        }

        return view('forward-chaining.hasil', [
            'selected_gejala_ids' => $selected,
            'hasil' => $hasil,
            'validasi' => $validasi,
            'tingkat_keyakinan' => $keyakinan,
            'persentase' => $persentase,
            'gejala_cocok' => $gejalaCocok,
            'total_gejala' => $totalGejala,
        ]);
    }

    /**
     * Route khusus reset (opsional kalau mau tombol "Ulangi" mengarah ke sini)
     */
    public function ulang(Request $request)
    {
        $request->session()->forget([
            'answers_by_kategori',
            'selected_gejala_ids',
            'selected_provinsi_gejala_id',
        ]); // [web:4382]

        return redirect()->route('forward.start');
    }

    // Helpers
    private function getAnswersByKategori(): array
    {
        $answersByKategori = session('answers_by_kategori', []);
        if (!is_array($answersByKategori)) $answersByKategori = [];

        foreach ($answersByKategori as $kategoriId => $arr) {
            $arr = is_array($arr) ? $arr : [];
            $answersByKategori[$kategoriId] = array_values(array_unique(array_map('intval', $arr)));
        }

        return $answersByKategori;
    }

    private function flattenAnswers(array $answersByKategori): array
    {
        $flat = [];

        foreach ($answersByKategori as $arr) {
            foreach ((array) $arr as $id) {
                $flat[] = (int) $id;
            }
        }

        $flat = array_values(array_unique(array_filter(array_map('intval', $flat))));
        sort($flat);

        return $flat;
    }
}
