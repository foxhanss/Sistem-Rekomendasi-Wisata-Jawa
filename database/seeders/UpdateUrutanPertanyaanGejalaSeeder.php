<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Gejala;

class UpdateUrutanPertanyaanGejalaSeeder extends Seeder
{
    public function run(): void
    {
        $mapUrutan = [
            'K-P' => 1, // Provinsi
            'K-J' => 2, // Jenis Wisata
            'K-L' => 3, // Lokasi
            'K-B' => 4, // Budget
            'K-S' => 5, // Suasana
            'K-K' => 6, // Kesehatan
            'K-C' => 7, // Cuaca
            'K-W' => 8, // Waktu
        ];

        $mapPertanyaan = [
            'K-P' => 'Pilih provinsi tujuan wisata:',
            'K-J' => 'Pilih jenis wisata yang diinginkan:',
            'K-L' => 'Pilih preferensi lokasi wisata:',
            'K-B' => 'Pilih kisaran budget wisata:',
            'K-S' => 'Pilih suasana yang diinginkan:',
            'K-K' => 'Pilih kondisi kesehatan:',
            'K-C' => 'Pilih preferensi cuaca:',
            'K-W' => 'Pilih waktu berkunjung:',
        ];

        Gejala::query()->select(['id', 'kode'])->chunkById(200, function ($rows) use ($mapUrutan, $mapPertanyaan) {
            foreach ($rows as $g) {
                $prefix = substr((string) $g->kode, 0, 3); // contoh: "K-P", "K-J"

                $urutan = $mapUrutan[$prefix] ?? 0;
                $pertanyaan = $mapPertanyaan[$prefix] ?? null;

                Gejala::whereKey($g->id)->update([
                    'urutan' => $urutan,
                    'pertanyaan' => $pertanyaan,
                ]);
            }
        });
    }
}
