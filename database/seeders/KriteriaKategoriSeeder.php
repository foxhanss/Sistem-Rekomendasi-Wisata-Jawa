<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KriteriaKategoriSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            ['kode' => 'provinsi',     'nama_tampil' => 'Provinsi',      'is_multiselect' => false, 'urutan' => 1],
            ['kode' => 'jenis_wisata', 'nama_tampil' => 'Jenis Wisata',  'is_multiselect' => true,  'urutan' => 2],
            ['kode' => 'lokasi',       'nama_tampil' => 'Lokasi',        'is_multiselect' => true,  'urutan' => 3],
            ['kode' => 'budget',       'nama_tampil' => 'Budget',        'is_multiselect' => true,  'urutan' => 4],
            ['kode' => 'suasana',      'nama_tampil' => 'Suasana',       'is_multiselect' => true,  'urutan' => 5],
            ['kode' => 'kesehatan',    'nama_tampil' => 'Kesehatan',     'is_multiselect' => false, 'urutan' => 6],
            ['kode' => 'cuaca',        'nama_tampil' => 'Cuaca',         'is_multiselect' => true,  'urutan' => 7],
            ['kode' => 'waktu',        'nama_tampil' => 'Waktu',         'is_multiselect' => true,  'urutan' => 8],
        ];

        foreach ($rows as $r) {
            DB::table('kriteria_kategori')->updateOrInsert(
                ['kode' => $r['kode']],
                $r + ['created_at' => now(), 'updated_at' => now()]
            );
        }
    }
}
