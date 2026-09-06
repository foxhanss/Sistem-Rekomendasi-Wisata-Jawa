<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Konsultasi;
use Illuminate\Http\Request;

class KonsultasiController extends Controller
{
    public function index()
    {
        $konsultasi = Konsultasi::with(['pengguna', 'destinasi'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);


        return view('admin.konsultasi.index', compact('konsultasi'));
    }

    public function show($id)
    {
        $konsultasi = Konsultasi::with(['pengguna', 'destinasi', 'gejala'])
            ->findOrFail($id);

        return view('admin.konsultasi.show', compact('konsultasi'));
    }

    public function destroy($id)
    {
        $konsultasi = Konsultasi::findOrFail($id);
        $konsultasi->gejala()->detach();
        $konsultasi->delete();

        return redirect()->route('admin.konsultasi.index')
            ->with('success', 'Konsultasi berhasil dihapus!');
    }
}
