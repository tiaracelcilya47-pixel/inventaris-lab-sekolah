<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        // Ubah kolom status agar mendukung 'menunggu_konfirmasi'
        DB::statement("ALTER TABLE borrowings MODIFY COLUMN status ENUM('dipinjam', 'menunggu_konfirmasi', 'dikembalikan') NOT NULL DEFAULT 'dipinjam'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE borrowings MODIFY COLUMN status ENUM('dipinjam', 'dikembalikan') NOT NULL DEFAULT 'dipinjam'");
    }
};