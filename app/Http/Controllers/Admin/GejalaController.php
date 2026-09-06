<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gejala;
use App\Models\KriteriaKategori;
use Illuminate\Http\Request;

class GejalaController extends Controller
{
    public function index()
    {
        $gejala = Gejala::with('kriteriaKategori')
            ->orderBy('urutan')
            ->paginate(15);

        return view('admin.gejala.index', compact('gejala'));
    }

    public function create()
    {
        $kategoriList = KriteriaKategori::orderBy('urutan')->get();
        return view('admin.gejala.create', compact('kategoriList'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode' => 'required|string|unique:gejala,kode|max:50',
            'nama' => 'required|string|max:255',
            'pertanyaan' => 'required|string',
            'kriteria_kategori_id' => 'required|integer|exists:kriteria_kategori,id',
            'urutan' => 'required|integer|min:1|max:100',
        ]);

        Gejala::create($validated);

        return redirect()->route('admin.gejala.index')
            ->with('success', 'Gejala berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $gejala = Gejala::findOrFail($id);
        $kategoriList = KriteriaKategori::orderBy('urutan')->get();

        return view('admin.gejala.edit', compact('gejala', 'kategoriList'));
    }

    public function update(Request $request, $id)
    {
        $gejala = Gejala::findOrFail($id);

        $validated = $request->validate([
            'kode' => 'required|string|unique:gejala,kode,' . $gejala->id . '|max:50',
            'nama' => 'required|string|max:255',
            'pertanyaan' => 'required|string',
            'kriteria_kategori_id' => 'required|integer|exists:kriteria_kategori,id',
            'urutan' => 'required|integer|min:1|max:100',
        ]);

        $gejala->update($validated);

        return redirect()->route('admin.gejala.index')
            ->with('success', 'Gejala berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $gejala = Gejala::findOrFail($id);
        $gejala->delete();

        return redirect()->route('admin.gejala.index')
            ->with('success', 'Gejala berhasil dihapus!');
    }
}
