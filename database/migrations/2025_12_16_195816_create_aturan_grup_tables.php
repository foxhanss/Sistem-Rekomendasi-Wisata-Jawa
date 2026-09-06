<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('aturan_grup', function (Blueprint $table) {
            $table->id();

            $table->foreignId('aturan_id')
                ->constrained('aturan')
                ->cascadeOnDelete();

            $table->foreignId('kategori_id')
                ->constrained('kriteria_kategori')
                ->cascadeOnDelete();

            $table->string('operator')->default('OR'); // untuk saat ini OR saja

            $table->timestamps();

            $table->unique(['aturan_id', 'kategori_id']); // 1 grup per kategori per aturan
        });

        Schema::create('aturan_grup_item', function (Blueprint $table) {
            $table->id();

            $table->foreignId('aturan_grup_id')
                ->constrained('aturan_grup')
                ->cascadeOnDelete();

            $table->foreignId('gejala_id')
                ->constrained('gejala')
                ->cascadeOnDelete();

            $table->timestamps();

            $table->unique(['aturan_grup_id', 'gejala_id']); // cegah dobel item
        });

        // Disarankan: cegah duplikat juga di pivot lama (kalau masih dipakai sementara)
        Schema::table('aturan_gejala', function (Blueprint $table) {
            $table->unique(['aturan_id', 'gejala_id']);
        });
    }

    public function down(): void
    {
        Schema::table('aturan_gejala', function (Blueprint $table) {
            $table->dropUnique(['aturan_id', 'gejala_id']);
        });

        Schema::dropIfExists('aturan_grup_item');
        Schema::dropIfExists('aturan_grup');
    }
};
