<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

use App\Models\Aturan;
use App\Models\Gejala;
use App\Models\DestinasiWisata;

class AturanSeeder extends Seeder
{
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();
        DB::table('aturan_gejala')->truncate();
        DB::table('aturan')->truncate();
        Schema::enableForeignKeyConstraints(); // aman saat truncate tabel ber-FK [web:2220]

        $gejalaIdByKode = Gejala::pluck('id', 'kode')->toArray();
        $destIdByNama = DestinasiWisata::pluck('id', 'nama')->toArray();

        $getGejalaId = function (string $kode) use ($gejalaIdByKode): int {
            if (!isset($gejalaIdByKode[$kode])) {
                throw new \RuntimeException("Gejala kode '{$kode}' tidak ditemukan.");
            }
            return (int) $gejalaIdByKode[$kode];
        };

        $getDestId = function (string $nama) use ($destIdByNama): int {
            if (!isset($destIdByNama[$nama])) {
                throw new \RuntimeException("Destinasi '{$nama}' tidak ditemukan.");
            }
            return (int) $destIdByNama[$nama];
        };

        $rules = [
            ['dest' => 'Kawah Ijen', 'g' => ['K-P3', 'K-J1', 'K-L2', 'K-B4', 'K-S2', 'K-K1', 'K-C1', 'K-W1']],
            ['dest' => 'Gunung Bromo', 'g' => ['K-P3', 'K-J1', 'K-L2', 'K-B5', 'K-S1', 'K-K1', 'K-C1', 'K-W1']],
            ['dest' => 'Pantai Menjangan Tabuhan', 'g' => ['K-P3', 'K-J2', 'K-L2', 'K-B4', 'K-S2', 'K-K1', 'K-C3', 'K-W2']],

            ['dest' => 'Taman Safari Bogor', 'g' => ['K-P1', 'K-J6', 'K-L2', 'K-B5', 'K-S1', 'K-K1', 'K-C3', 'K-W2']],
            ['dest' => 'Kebun Raya Bogor', 'g' => ['K-P1', 'K-J7', 'K-L2', 'K-B3', 'K-S2', 'K-K1', 'K-C3', 'K-W2']],

            ['dest' => 'Gunung Prau', 'g' => ['K-P2', 'K-J1', 'K-L2', 'K-B4', 'K-S2', 'K-K1', 'K-C1', 'K-W1']],
            ['dest' => 'Gunung Merbabu', 'g' => ['K-P2', 'K-J1', 'K-L2', 'K-B5', 'K-S2', 'K-K1', 'K-C1', 'K-W1']],

            ['dest' => 'Pantai Anyer', 'g' => ['K-P4', 'K-J2', 'K-L2', 'K-B3', 'K-S1', 'K-K1', 'K-C3', 'K-W2']],
            ['dest' => 'Malioboro', 'g' => ['K-P5', 'K-J8', 'K-L2', 'K-B1', 'K-S1', 'K-K1', 'K-C3', 'K-W3']],

            ['dest' => 'Monumen Nasional (MONAS)', 'g' => ['K-P6', 'K-J3', 'K-L2', 'K-B1', 'K-S1', 'K-K1', 'K-C3', 'K-W2']],
            ['dest' => 'Taman Margasatwa Ragunan', 'g' => ['K-P6', 'K-J6', 'K-L2', 'K-B3', 'K-S1', 'K-K1', 'K-C3', 'K-W2']],
            ['dest' => 'Taman Mini Indonesia Indah (TMII)', 'g' => ['K-P6', 'K-J5', 'K-L1', 'K-B4', 'K-S1', 'K-K1', 'K-C3', 'K-W2']],
            ['dest' => 'Dunia Fantasi (DUFAN)', 'g' => ['K-P6', 'K-J5', 'K-L2', 'K-B5', 'K-S1', 'K-K1', 'K-C3', 'K-W2']],
            ['dest' => 'Seaworld Ancol', 'g' => ['K-P6', 'K-J6', 'K-L1', 'K-B5', 'K-S1', 'K-K1', 'K-C3', 'K-W2']],
            ['dest' => 'Blok M', 'g' => ['K-P6', 'K-J8', 'K-L2', 'K-B1', 'K-S1', 'K-K1', 'K-C3', 'K-W4']],
            ['dest' => 'Kepulauan Seribu', 'g' => ['K-P6', 'K-J2', 'K-L2', 'K-B5', 'K-S2', 'K-K1', 'K-C1', 'K-W1']],
        ];

        DB::transaction(function () use ($rules, $getDestId, $getGejalaId) {
            foreach ($rules as $r) {
                if (count($r['g']) !== 8) {
                    throw new \RuntimeException("Rule '{$r['dest']}' harus tepat 8 gejala.");
                }

                $aturan = Aturan::create([
                    'destinasi_id' => $getDestId($r['dest']),
                    'faktor_kepastian' => 1.0,
                ]);

                $gejalaIds = array_map($getGejalaId, $r['g']);

                // idempotent dan aman dengan unique index aturan_gejala (aturan_id, gejala_id) [web:3369]
                $aturan->gejala()->sync($gejalaIds);
            }
        });
    }
}
