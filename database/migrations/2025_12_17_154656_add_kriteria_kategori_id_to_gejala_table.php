<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('gejala', function (Blueprint $table) {
            $table->unsignedBigInteger('kriteria_kategori_id')->nullable()->after('id');

            $table->foreign('kriteria_kategori_id')
                ->references('id')
                ->on('kriteria_kategori')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('gejala', function (Blueprint $table) {
            $table->dropForeign(['kriteria_kategori_id']);
            $table->dropColumn('kriteria_kategori_id');
        });
    }
};
