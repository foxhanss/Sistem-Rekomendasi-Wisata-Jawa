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
        Schema::table('aturan', function (Blueprint $table) {
            $table->enum('operator', ['AND', 'OR'])->default('AND')->after('destinasi_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('aturan', function (Blueprint $table) {
            $table->dropColumn('operator');
        });
    }
};
