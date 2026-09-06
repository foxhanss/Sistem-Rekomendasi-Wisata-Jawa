<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Sesuaikan nama tabel & kolom kalau berbeda.
        DB::statement("ALTER TABLE `aturan` MODIFY COLUMN `operator` ENUM('AND','OR') NOT NULL DEFAULT 'AND'");
    }

    public function down(): void
    {
        // Kembalikan seperti semula (jika dulu hanya AND)
        DB::statement("ALTER TABLE `aturan` MODIFY COLUMN `operator` ENUM('AND') NOT NULL DEFAULT 'AND'");
    }
};
