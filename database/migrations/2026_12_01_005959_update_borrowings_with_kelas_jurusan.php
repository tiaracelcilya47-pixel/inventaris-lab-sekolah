<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Pastikan kolom role ada di tabel users
        if (!Schema::hasColumn('users', 'role')) {
            Schema::table('users', function (Blueprint $table) {
                $table->enum('role', ['admin', 'guru', 'siswa'])->default('siswa')->after('email');
            });
        }

        // Buat atau perbarui tabel borrowings
        Schema::dropIfExists('borrowings');
        Schema::create('borrowings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('item_id')->constrained()->onDelete('cascade');
            $table->string('kelas'); // 10, 11, 12
            $table->string('jurusan'); // RPL, TKR 1-3, TPM 1-2, TPK 1-2, TITL, TKJ 1-2
            $table->integer('jumlah');
            $table->date('tanggal_pinjam');
            $table->date('tanggal_kembali'); // Rencana tanggal kembali
            $table->date('tanggal_dikembalikan')->nullable(); // Realisasi dikembalikan
            $table->enum('status', ['dipinjam', 'dikembalikan'])->default('dipinjam');
            $table->text('keperluan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('borrowings');
    }
};