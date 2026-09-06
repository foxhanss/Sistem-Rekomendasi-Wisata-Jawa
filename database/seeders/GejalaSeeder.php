<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Gejala;
use App\Models\KriteriaKategori;

class GejalaSeeder extends Seeder
{
    public function run(): void
    {
        // urutan pertanyaan (1..8)
        $kategoriUrutan = [
            'provinsi'     => 1,
            'jenis_wisata' => 2,
            'lokasi'       => 3,
            'budget'       => 4,
            'suasana'      => 5,
            'kesehatan'    => 6,
            'cuaca'        => 7,
            'waktu'        => 8,
        ];

        // teks pertanyaan per kategori
        $kategoriPertanyaan = [
            'provinsi'     => 'Pilih provinsi tujuan wisata:',
            'jenis_wisata' => 'Pilih jenis wisata yang diinginkan:',
            'lokasi'       => 'Pilih preferensi lokasi wisata:',
            'budget'       => 'Pilih kisaran budget wisata:',
            'suasana'      => 'Pilih suasana yang diinginkan:',
            'kesehatan'    => 'Pilih kondisi kesehatan:',
            'cuaca'        => 'Pilih preferensi cuaca:',
            'waktu'        => 'Pilih waktu berkunjung:',
        ];

        // prefix kode gejala -> kode kategori (sesuai seed kriteria_kategori.kode)
        $prefixToKodeKategori = [
            'K-P' => 'provinsi',
            'K-J' => 'jenis_wisata',
            'K-L' => 'lokasi',
            'K-B' => 'budget',
            'K-S' => 'suasana',
            'K-K' => 'kesehatan',
            'K-C' => 'cuaca',
            'K-W' => 'waktu',
        ];

        // ambil kategori by kode
        $kategoriByKode = KriteriaKategori::query()->get()->keyBy('kode');

        // data gejala
        $items = [
            // Provinsi
            ['kode' => 'K-P1', 'nama' => 'Jawa Barat'],
            ['kode' => 'K-P2', 'nama' => 'Jawa Tengah'],
            ['kode' => 'K-P3', 'nama' => 'Jawa Timur'],
            ['kode' => 'K-P4', 'nama' => 'Banten'],
            ['kode' => 'K-P5', 'nama' => 'DI Yogyakarta'],
            ['kode' => 'K-P6', 'nama' => 'DKI Jakarta'],

            // Jenis Wisata
            ['kode' => 'K-J1', 'nama' => 'Gunung'],
            ['kode' => 'K-J2', 'nama' => 'Pantai'],
            ['kode' => 'K-J3', 'nama' => 'Sejarah'],
            ['kode' => 'K-J5', 'nama' => 'Wahana'],
            ['kode' => 'K-J6', 'nama' => 'Edukasi'],
            ['kode' => 'K-J7', 'nama' => 'Taman'],
            ['kode' => 'K-J8', 'nama' => 'Kota'],

            // Lokasi
            ['kode' => 'K-L1', 'nama' => 'Indoor'],
            ['kode' => 'K-L2', 'nama' => 'Outdoor'],

            // Budget
            ['kode' => 'K-B1', 'nama' => 'Gratis / Murah'],
            ['kode' => 'K-B3', 'nama' => 'Sedang'],
            ['kode' => 'K-B4', 'nama' => 'Agak Mahal'],
            ['kode' => 'K-B5', 'nama' => 'Mahal'],

            // Suasana
            ['kode' => 'K-S1', 'nama' => 'Ramai'],
            ['kode' => 'K-S2', 'nama' => 'Tenang'],
            ['kode' => 'K-S3', 'nama' => 'Sejuk'],

            // Kesehatan
            ['kode' => 'K-K1', 'nama' => 'Sehat'],

            // Cuaca
            ['kode' => 'K-C1', 'nama' => 'Cerah'],
            ['kode' => 'K-C3', 'nama' => 'Mendung / Berawan'],

            // Waktu
            ['kode' => 'K-W1', 'nama' => 'Pagi'],
            ['kode' => 'K-W2', 'nama' => 'Siang'],
            ['kode' => 'K-W3', 'nama' => 'Sore'],
            ['kode' => 'K-W4', 'nama' => 'Malam'],
        ];

        foreach ($items as $it) {
            $prefix = substr($it['kode'], 0, 3);
            $kodeKategori = $prefixToKodeKategori[$prefix] ?? null;
            if (!$kodeKategori) continue;

            $kategori = $kategoriByKode[$kodeKategori] ?? null;
            if (!$kategori) continue;

            Gejala::updateOrCreate(
                ['kode' => $it['kode']],
                [
                    'nama' => $it['nama'],
                    'pertanyaan' => $kategoriPertanyaan[$kodeKategori],
                    'urutan' => $kategoriUrutan[$kodeKategori],
                    'kriteria_kategori_id' => $kategori->id,
                ]
            );
        }
    }
}
