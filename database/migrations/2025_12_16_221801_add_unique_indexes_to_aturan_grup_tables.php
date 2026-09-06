<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('aturan_grup', function (Blueprint $table) {
            $table->unique(['aturan_id', 'kategori_id'], 'aturan_grup_aturan_kategori_unique');
        });

        Schema::table('aturan_grup_item', function (Blueprint $table) {
            $table->unique(['aturan_grup_id', 'gejala_id'], 'aturan_grup_item_grup_gejala_unique');
        });
    }

    public function down(): void
    {
        Schema::table('aturan_grup', function (Blueprint $table) {
            $table->dropUnique('aturan_grup_aturan_kategori_unique');
        });

        Schema::table('aturan_grup_item', function (Blueprint $table) {
            $table->dropUnique('aturan_grup_item_grup_gejala_unique');
        });
    }
};
