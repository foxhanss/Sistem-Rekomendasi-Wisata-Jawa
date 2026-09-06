<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MigrasiAturanKeGrupSeeder extends Seeder
{
    public function run(): void
    {
        // 1) Pastikan kategori wizard sudah ada
        $mapKategori = DB::table('kriteria_kategori')->pluck('id', 'kode'); // ['provinsi'=>1, ...]

        // 2) Ambil semua aturan
        $aturanIds = DB::table('aturan')->pluck('id');

        foreach ($aturanIds as $aturanId) {
            // ambil gejala untuk aturan ini + kategori stringnya
            $items = DB::table('aturan_gejala as ag')
                ->join('gejala as g', 'g.id', '=', 'ag.gejala_id')
                ->where('ag.aturan_id', $aturanId)
                ->select('g.id as gejala_id', 'g.kategori as kategori_kode')
                ->get();

            // group by kategori
            $grouped = $items->groupBy('kategori_kode');

            foreach ($grouped as $kategoriKode => $list) {
                if (!$kategoriKode || !isset($mapKategori[$kategoriKode])) {
                    // kalau ada kategori yang tidak terdaftar, skip supaya tidak gagal
                    continue;
                }

                $kategoriId = $mapKategori[$kategoriKode];

                // buat / ambil grup
                $grupId = DB::table('aturan_grup')->where([
                    'aturan_id' => $aturanId,
                    'kategori_id' => $kategoriId,
                ])->value('id');

                if (!$grupId) {
                    $grupId = DB::table('aturan_grup')->insertGetId([
                        'aturan_id' => $aturanId,
                        'kategori_id' => $kategoriId,
                        'operator' => 'OR',
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }

                // insert items unik
                foreach ($list as $row) {
                    DB::table('aturan_grup_item')->updateOrInsert(
                        ['aturan_grup_id' => $grupId, 'gejala_id' => $row->gejala_id],
                        ['updated_at' => now(), 'created_at' => now()]
                    );
                }
            }
        }
    }
}
