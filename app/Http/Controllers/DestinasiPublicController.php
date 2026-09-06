<?php

namespace App\Http\Controllers;

use App\Models\DestinasiWisata;
use Illuminate\Http\Request;

class DestinasiPublicController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->query('q');

        $destinasi = DestinasiWisata::query()
            ->when($q, fn($qr) => $qr->where('nama', 'like', "%{$q}%")
                ->orWhere('lokasi', 'like', "%{$q}%"))
            ->orderBy('nama')
            ->paginate(9)
            ->withQueryString();

        return view('destinasi.index', compact('destinasi', 'q'));
    }

    public function show(DestinasiWisata $destinasi)
    {
        return view('destinasi.show', compact('destinasi'));
    }
}
