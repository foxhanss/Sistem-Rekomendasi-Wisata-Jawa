<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('aturan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('destinasi_id')->constrained('destinasi_wisata')->onDelete('cascade');
            $table->decimal('faktor_kepastian', 5, 2)->default(1.0);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('aturan');
    }
};
