<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('kriteria_kategori', function (Blueprint $table) {
            $table->id();
            $table->string('kode')->unique();
            $table->string('nama_tampil');
            $table->text('pertanyaan')->nullable();
            $table->boolean('is_multiselect')->default(false);
            $table->unsignedSmallInteger('urutan')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kriteria_kategori');
    }
};
