<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('konsultasi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pengguna_id')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('destinasi_id')->nullable()->constrained('destinasi_wisata')->onDelete('set null');
            $table->decimal('faktor_kepastian', 5, 2)->nullable();
            $table->string('metode_inferensi'); // 'forward' atau 'backward'
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('konsultasi');
    }
};
