<?php

namespace App\Http\Controllers;

use App\Models\DestinasiWisata; // <-- INI WAJIB
use Illuminate\Http\Request;

class DestinasiWisataController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->query('q');

        $destinasi = DestinasiWisata::with('kategori')
            ->when($q, function ($qr) use ($q) {
                $qr->where('nama', 'like', "%{$q}%")
                    ->orWhere('lokasi', 'like', "%{$q}%");
            })
            ->orderBy('nama')
            ->paginate(9)
            ->withQueryString();

        return view('destinasi.index', compact('destinasi'));
    }

    public function show(\App\Models\DestinasiWisata $destinasi)
    {
        $destinasi->load('kategori');
        return view('destinasi.show', compact('destinasi'));
    }
}
