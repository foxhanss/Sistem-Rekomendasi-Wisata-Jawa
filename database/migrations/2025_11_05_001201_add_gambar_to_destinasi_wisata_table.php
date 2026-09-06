<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('destinasi_wisata', function (Blueprint $table) {
            if (!Schema::hasColumn('destinasi_wisata', 'gambar')) {
                $table->string('gambar')->nullable()->after('lokasi');
            }
        });
    }

    public function down()
    {
        Schema::table('destinasi_wisata', function (Blueprint $table) {
            if (Schema::hasColumn('destinasi_wisata', 'gambar')) {
                $table->dropColumn('gambar');
            }
        });
    }
};
