<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            KriteriaKategoriSeeder::class,
            KategoriSeeder::class,
            DestinasiWisataSeeder::class,
            GejalaSeeder::class,

            AturanSeeder::class,      // WAJIB: ini yang isi aturan + aturan_gejala
            AturanGrupSeeder::class,  // baru generate grup & item dari pivot

            CreateAdminUserSeeder::class,
        ]);
    }
}
