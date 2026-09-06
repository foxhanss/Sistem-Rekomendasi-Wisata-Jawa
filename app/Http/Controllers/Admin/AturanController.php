<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Aturan;
use App\Models\AturanGrup;
use App\Models\AturanGrupItem;
use App\Models\DestinasiWisata;
use App\Models\Gejala;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AturanController extends Controller
{
    public function index()
    {
        $aturan = Aturan::with(['destinasi', 'grup.kategori', 'grup.items.gejala'])->paginate(10);
        // nested eager load pakai dot notation [web:2894]
        return view('admin.aturan.index', compact('aturan'));
    }

    public function create()
    {
        $destinasi = DestinasiWisata::with('kategori')->orderBy('nama')->get();

        $gejala = Gejala::with('kriteriaKategori')
            ->orderBy('kriteria_kategori_id')
            ->orderBy('nama')
            ->get();

        $gejalaTerpilihByKategori = [];
        $grupOperatorByKategori = [];

        return view('admin.aturan.create', compact(
            'destinasi',
            'gejala',
            'gejalaTerpilihByKategori',
            'grupOperatorByKategori'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'destinasi_id' => 'required|exists:destinasi_wisata,id',
            'faktor_kepastian' => 'required|numeric|min:0|max:1',

            // key array = kategori_id (angka), value = array gejala_id
            'gejala_by_kategori' => 'required|array|min:1',
            'gejala_by_kategori.*' => 'required|array|min:1',
            'gejala_by_kategori.*.*' => 'required|exists:gejala,id',

            'grup_operator' => 'sometimes|array',
            'grup_operator.*' => 'in:AND,OR',
        ]); // validasi array nested memang pakai pola *.* seperti ini [web:3407]

        DB::transaction(function () use ($validated) {
            $aturan = Aturan::create([
                'destinasi_id' => $validated['destinasi_id'],
                'faktor_kepastian' => $validated['faktor_kepastian'],
            ]);

            foreach ($validated['gejala_by_kategori'] as $kategoriId => $gejalaIds) {
                $op = $validated['grup_operator'][$kategoriId] ?? 'OR';

                $grup = AturanGrup::create([
                    'aturan_id' => $aturan->id,
                    'kategori_id' => (int) $kategoriId,
                    'operator' => $op,
                ]);

                foreach ($gejalaIds as $gejalaId) {
                    AturanGrupItem::create([
                        'aturan_grup_id' => $grup->id,
                        'gejala_id' => $gejalaId,
                    ]);
                }
            }
        });

        return redirect()->route('admin.aturan.index')
            ->with('success', 'Aturan berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $aturan = Aturan::with(['grup.items.gejala'])->findOrFail($id);

        $destinasi = DestinasiWisata::with('kategori')->orderBy('nama')->get();

        $gejala = Gejala::with('kriteriaKategori')
            ->orderBy('kriteria_kategori_id')
            ->orderBy('nama')
            ->get();

        $gejalaTerpilihByKategori = [];
        $grupOperatorByKategori = [];

        foreach ($aturan->grup as $grup) {
            $katId = (int) $grup->kategori_id;
            $grupOperatorByKategori[$katId] = $grup->operator;
            $gejalaTerpilihByKategori[$katId] = $grup->items->pluck('gejala_id')->toArray();
        }

        return view('admin.aturan.edit', compact(
            'aturan',
            'destinasi',
            'gejala',
            'gejalaTerpilihByKategori',
            'grupOperatorByKategori'
        ));
    }

    public function update(Request $request, $id)
    {
        $aturan = Aturan::with('grup.items')->findOrFail($id);

        $validated = $request->validate([
            'destinasi_id' => 'required|exists:destinasi_wisata,id',
            'faktor_kepastian' => 'required|numeric|min:0|max:1',
            'gejala_by_kategori' => 'required|array|min:1',
            'gejala_by_kategori.*' => 'required|array|min:1',
            'gejala_by_kategori.*.*' => 'required|exists:gejala,id',

            'grup_operator' => 'sometimes|array',
            'grup_operator.*' => 'in:AND,OR',
        ]); // validasi array nested [web:3407]

        DB::transaction(function () use ($aturan, $validated) {
            $aturan->update([
                'destinasi_id' => $validated['destinasi_id'],
                'faktor_kepastian' => $validated['faktor_kepastian'],
            ]);

            foreach ($aturan->grup as $grup) {
                $grup->items()->delete();
            }
            $aturan->grup()->delete();

            foreach ($validated['gejala_by_kategori'] as $kategoriId => $gejalaIds) {
                $op = $validated['grup_operator'][$kategoriId] ?? 'OR';

                $grup = AturanGrup::create([
                    'aturan_id' => $aturan->id,
                    'kategori_id' => (int) $kategoriId,
                    'operator' => $op,
                ]);

                foreach ($gejalaIds as $gejalaId) {
                    AturanGrupItem::create([
                        'aturan_grup_id' => $grup->id,
                        'gejala_id' => $gejalaId,
                    ]);
                }
            }
        });

        return redirect()->route('admin.aturan.index')
            ->with('success', 'Aturan berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $aturan = Aturan::with('grup.items')->findOrFail($id);

        DB::transaction(function () use ($aturan) {
            foreach ($aturan->grup as $grup) {
                $grup->items()->delete();
            }
            $aturan->grup()->delete();
            $aturan->delete();
        });

        return redirect()->route('admin.aturan.index')
            ->with('success', 'Aturan berhasil dihapus!');
    }
}
