<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AturanGrupSeeder extends Seeder
{
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();
        DB::table('aturan_grup_item')->truncate();
        DB::table('aturan_grup')->truncate();
        Schema::enableForeignKeyConstraints();

        $aturanList = DB::table('aturan')->select('id')->get();

        DB::transaction(function () use ($aturanList) {
            foreach ($aturanList as $a) {

                // Ambil gejala untuk aturan ini + kategori gejalanya
                $rows = DB::table('aturan_gejala as ag')
                    ->join('gejala as g', 'g.id', '=', 'ag.gejala_id')
                    ->where('ag.aturan_id', $a->id)
                    ->select('ag.gejala_id', 'g.kriteria_kategori_id')
                    ->get();

                if ($rows->isEmpty()) {
                    continue;
                }

                // Group per kategori gejala (kriteria_kategori_id)
                $grouped = $rows->groupBy('kriteria_kategori_id');

                foreach ($grouped as $kategoriId => $items) {

                    // 1 grup per kategori per aturan (sesuai unique index aturan_id + kategori_id)
                    $aturanGrupId = DB::table('aturan_grup')->insertGetId([
                        'aturan_id'   => (int) $a->id,
                        'kategori_id' => (int) $kategoriId, // FK ke kriteria_kategori.id
                        'operator'    => 'AND',             // default operator per kategori
                        'created_at'  => now(),
                        'updated_at'  => now(),
                    ]);

                    // Insert items untuk grup tsb
                    $insertItems = $items->map(fn($it) => [
                        'aturan_grup_id' => (int) $aturanGrupId,
                        'gejala_id'      => (int) $it->gejala_id,
                        'created_at'     => now(),
                        'updated_at'     => now(),
                    ])->all();

                    DB::table('aturan_grup_item')->insertOrIgnore($insertItems);
                }
            }
        });
    }
}
