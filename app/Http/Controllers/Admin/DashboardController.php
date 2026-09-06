<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DestinasiWisata;
use App\Models\Kategori;
use App\Models\Konsultasi;
use Illuminate\Support\Facades\DB; // ← TAMBAHKAN INI

class DashboardController extends Controller
{
    public function index()
    {
        $totalDestinasi = DestinasiWisata::count();
        $totalKategori = Kategori::count();
        $totalKonsultasi = Konsultasi::count();
        
        // Jika ada query yang menggunakan DB::raw()
        // Contoh: destinasi terpopuler
        $destinasiTerpopuler = Konsultasi::select('destinasi_id', DB::raw('count(*) as total'))
            ->groupBy('destinasi_id')
            ->orderBy('total', 'desc')
            ->limit(5)
            ->with('destinasi')
            ->get();
        
        return view('admin.dashboard', compact(
            'totalDestinasi',
            'totalKategori',
            'totalKonsultasi',
            'destinasiTerpopuler'
        ));
    }
}
