<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DestinasiWisata;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DestinasiController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->get('q'));

        $destinasi = DestinasiWisata::query()
            ->with('kategori')
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('nama', 'like', "%{$q}%")
                        ->orWhere('lokasi', 'like', "%{$q}%")
                        ->orWhere('deskripsi', 'like', "%{$q}%")
                        ->orWhereHas('kategori', function ($k) use ($q) {
                            $k->where('nama', 'like', "%{$q}%");
                        });
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString(); // jaga q tetap kebawa ke pagination [web:5491]

        return view('admin.destinasi.index', compact('destinasi'));
    }

    public function create()
    {
        $kategori = Kategori::all();
        return view('admin.destinasi.create', compact('kategori'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'kategori_id' => 'required|exists:kategori,id',
            'lokasi' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'budget_min' => 'required|numeric',
            'budget_max' => 'required|numeric',
            'musim_terbaik' => 'required|string',
            'fasilitas' => 'nullable|string',
        ]);

        if ($request->hasFile('gambar')) {
            $path = $request->file('gambar')->store('destinasi', 'public');
            $validated['gambar'] = $path;
        }

        DestinasiWisata::create($validated);

        return redirect()->route('admin.destinasi.index')
            ->with('success', 'Destinasi berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $destinasi = DestinasiWisata::findOrFail($id);
        $kategori = Kategori::all();
        return view('admin.destinasi.edit', compact('destinasi', 'kategori'));
    }

    public function update(Request $request, $id)
    {
        $destinasi = DestinasiWisata::findOrFail($id);

        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'kategori_id' => 'required|exists:kategori,id',
            'lokasi' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'budget_min' => 'required|numeric',
            'budget_max' => 'required|numeric',
            'musim_terbaik' => 'required|string',
            'fasilitas' => 'nullable|string',
        ]);

        if ($request->hasFile('gambar')) {
            if ($destinasi->gambar) {
                Storage::disk('public')->delete($destinasi->gambar);
            }
            $path = $request->file('gambar')->store('destinasi', 'public');
            $validated['gambar'] = $path;
        }

        $destinasi->update($validated);

        return redirect()->route('admin.destinasi.index')
            ->with('success', 'Destinasi berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $destinasi = DestinasiWisata::findOrFail($id);

        if ($destinasi->gambar) {
            Storage::disk('public')->delete($destinasi->gambar);
        }

        $destinasi->delete();

        return redirect()->route('admin.destinasi.index')
            ->with('success', 'Destinasi berhasil dihapus!');
    }
}
