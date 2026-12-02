<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        $demoEmails = ['admin@lab.test', 'guru@lab.test', 'siswa@lab.test'];
        $demoIds = DB::table('users')->whereIn('email', $demoEmails)->pluck('id');

        if ($demoIds->isNotEmpty()) {
            Schema::disableForeignKeyConstraints();
            DB::table('borrowings')->whereIn('user_id', $demoIds)->delete();
            DB::table('users')->whereIn('id', $demoIds)->delete();
            Schema::enableForeignKeyConstraints();
        }
    }

    public function down(): void
    {
        //
    }
};