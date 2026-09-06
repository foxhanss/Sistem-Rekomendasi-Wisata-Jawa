<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kategori;

class KategoriSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            [
                'nama' => 'Wisata Alam',
                'deskripsi' => 'Nikmati pesona alam Pulau Jawa, mulai dari pegunungan, air terjun, hingga pantai yang menakjubkan.',
            ],
            [
                'nama' => 'Wisata Kuliner',
                'deskripsi' => 'Jelajahi kota di Pulau Jawa dengan keliling untuk menikmati kuliner khas daerah yang beragam.',
            ],
            [
                'nama' => 'Wisata Modern',
                'deskripsi' => 'Rasakan sensasi berwisata di tempat-tempat modern seperti taman hiburan, spot foto kekinian, dan pusat wisata baru.',
            ],
            [
                'nama' => 'Wisata Budaya',
                'deskripsi' => 'Jelajahi sejarah Tanah Jawa dengan mengunjungi berbagai situs bersejarah seperti candi, museum, dan tempat sarat budaya.',
            ],
        ];

        foreach ($rows as $r) {
            Kategori::updateOrCreate(
                ['nama' => $r['nama']],
                ['deskripsi' => $r['deskripsi']]
            );
        }
    }
}
