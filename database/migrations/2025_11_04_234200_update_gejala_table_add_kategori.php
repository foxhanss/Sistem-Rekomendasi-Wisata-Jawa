<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('gejala', function (Blueprint $table) {
            $table->string('kategori')->after('kode')->nullable(); // provinsi, jenis_wisata, usia, dll
            $table->integer('urutan')->after('kategori')->default(0); // urutan pertanyaan
        });
    }

    public function down()
    {
        Schema::table('gejala', function (Blueprint $table) {
            $table->dropColumn(['kategori', 'urutan']);
        });
    }
};
