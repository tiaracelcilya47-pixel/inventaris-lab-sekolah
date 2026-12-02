<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('items', function (Blueprint $table) {
            $table->integer('stok_baik')->default(0)->after('stok');
            $table->integer('stok_rusak_ringan')->default(0)->after('stok_baik');
            $table->integer('stok_rusak_berat')->default(0)->after('stok_rusak_ringan');
        });

        // Migrasi data lama ke kolom rincian baru sesuai kondisi sebelumnya
        DB::table('items')->where('kondisi', 'Baik')->update([
            'stok_baik' => DB::raw('stok'),
        ]);
        DB::table('items')->where('kondisi', 'Rusak Ringan')->update([
            'stok_rusak_ringan' => DB::raw('stok'),
        ]);
        DB::table('items')->where('kondisi', 'Rusak Berat')->update([
            'stok_rusak_berat' => DB::raw('stok'),
        ]);
    }

    public function down(): void
    {
        Schema::table('items', function (Blueprint $table) {
            $table->dropColumn(['stok_baik', 'stok_rusak_ringan', 'stok_rusak_berat']);
        });
    }
};