<?php

namespace App\Http\Controllers;

use App\Models\DestinasiWisata;
use App\Models\Aturan;
use App\Models\Konsultasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BackwardChainingController extends Controller
{
    // Ambang validasi (0..1). Ubah sesuai kebutuhan
    private float $thresholdValid = 0.5;

    public function index()
    {
        $daftarDestinasi = DestinasiWisata::with('kategori')->get();
        return view('backward-chaining.index', compact('daftarDestinasi'));
    }

    public function pilihDestinasi($id)
    {
        $destinasi = DestinasiWisata::findOrFail($id);

        $daftarAturan = Aturan::where('destinasi_id', $id)
            ->with(['grup.items.gejala'])
            ->get();

        $gejalaDiperlukan = [];

        foreach ($daftarAturan as $aturan) {
            foreach ($aturan->grup as $grup) {
                foreach ($grup->items as $item) {
                    $g = $item->gejala;
                    if ($g && !isset($gejalaDiperlukan[$g->id])) {
                        $gejalaDiperlukan[$g->id] = $g;
                    }
                }
            }
        }

        return view('backward-chaining.pertanyaan', [
            'destinasi' => $destinasi,
            'daftarGejala' => array_values($gejalaDiperlukan),
        ]);
    }

    public function proses(Request $request, $idDestinasi)
    {
        // gejala[] berisi ID (int) dari blade kamu
        $gejalaTerpilih = collect($request->input('gejala', []))
            ->map(fn($v) => (int) $v)
            ->filter(fn($v) => $v > 0)
            ->unique()
            ->values()
            ->all();

        $destinasi = DestinasiWisata::findOrFail($idDestinasi);

        $daftarAturan = Aturan::where('destinasi_id', $idDestinasi)
            ->with(['grup.items']) // cukup gejala_id untuk evaluasi
            ->get();

        $keyakinanMaksimal = 0.0;
        $bestRuleScore = 0.0;

        $bestGejalaCocok = 0;
        $bestTotalGejala = 0;

        $bestGrupCocok = 0;
        $bestTotalGrup = 0;

        $adaRuleFullMatch = false;

        foreach ($daftarAturan as $aturan) {
            if ($aturan->grup->isEmpty()) continue;

            $faktor = (float) ($aturan->faktor_kepastian ?? 1.0);
            // kalau ternyata di DB kamu simpan persen 0-100, aktifkan baris ini:
            // $faktor = $faktor > 1 ? ($faktor / 100) : $faktor;

            $opAturan = strtoupper($aturan->operator ?? 'AND');

            $totalGrup = 0;
            $grupTerpenuhiFull = 0;     // grup yang terpenuhi penuh sesuai operator grup
            $skorGrupList = [];         // skor 0..1 per grup
            $allItemIds = [];

            foreach ($aturan->grup as $grup) {
                $totalGrup++;

                $opGrup = strtoupper($grup->operator ?? 'OR');
                $itemIds = $grup->items->pluck('gejala_id')->map(fn($x) => (int)$x)->filter()->values()->all();
                $allItemIds = array_merge($allItemIds, $itemIds);

                if (count($itemIds) === 0) {
                    $skorGrupList[] = 0.0;
                    continue;
                }

                $jumlahCocok = count(array_intersect($itemIds, $gejalaTerpilih));
                $totalItemGrup = count($itemIds);

                // skor grup (0..1)
                if ($opGrup === 'AND') {
                    // AND: proporsi item terpenuhi
                    $skorGrup = $jumlahCocok / $totalItemGrup;
                    $full = ($jumlahCocok === $totalItemGrup);
                } else {
                    // OR: 1 kalau minimal ada satu cocok, selain itu 0
                    $skorGrup = $jumlahCocok > 0 ? 1.0 : 0.0;
                    $full = ($jumlahCocok > 0);
                }

                if ($full) $grupTerpenuhiFull++;
                $skorGrupList[] = $skorGrup;
            }

            // Skor rule dari skor grup:
            // - AND rule: rata-rata skor grup (bukan harus semua true)
            // - OR rule: ambil skor grup tertinggi
            $skorRuleBase = 0.0;
            if ($totalGrup > 0) {
                if ($opAturan === 'OR') {
                    $skorRuleBase = max($skorGrupList);
                } else {
                    $skorRuleBase = array_sum($skorGrupList) / $totalGrup;
                }
            }

            $skorRule = min(1.0, $skorRuleBase * $faktor);

            // cek full match "keras" (untuk status validasi jika mau)
            $fullMatchRule = ($opAturan === 'AND')
                ? ($grupTerpenuhiFull === $totalGrup)
                : ($grupTerpenuhiFull > 0);

            if ($fullMatchRule) $adaRuleFullMatch = true;

            if ($skorRule > $bestRuleScore) {
                $bestRuleScore = $skorRule;

                $allItemIds = array_values(array_unique($allItemIds));
                $bestGejalaCocok = count(array_intersect($allItemIds, $gejalaTerpilih));
                $bestTotalGejala = count($allItemIds);

                $bestGrupCocok = $grupTerpenuhiFull;
                $bestTotalGrup = $totalGrup;
            }

            $keyakinanMaksimal = max($keyakinanMaksimal, $skorRule);
        }

        // Validasi: pilih salah satu aturan berikut
        // 1) valid jika ada rule full match (ketat)
        // $validasi = $adaRuleFullMatch;

        // 2) valid jika skor melewati threshold (lebih realistis untuk user memilih sebagian)
        $validasi = $keyakinanMaksimal >= $this->thresholdValid;

        if (Auth::check()) {
            $konsultasi = Konsultasi::create([
                'pengguna_id' => Auth::id(),
                'destinasi_id' => $idDestinasi,
                'faktor_kepastian' => $keyakinanMaksimal,
                'metode_inferensi' => 'backward-chaining',
            ]);

            if (!empty($gejalaTerpilih)) {
                $konsultasi->gejala()->attach($gejalaTerpilih);
            }
        }

        $persentase = round($keyakinanMaksimal * 100, 2);

        return view('backward-chaining.hasil', [
            'destinasi' => $destinasi,
            'validasi' => $validasi,
            'tingkat_keyakinan' => $keyakinanMaksimal,
            'persentase' => $persentase,

            'gejala_cocok' => $bestGejalaCocok,
            'total_gejala' => $bestTotalGejala,

            'grup_cocok' => $bestGrupCocok,
            'total_grup' => $bestTotalGrup,
        ]);
    }
}
