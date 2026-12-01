<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@lab.test'],
            [
                'name' => 'Admin Lab',
                'password' => bcrypt('password'),
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'guru@lab.test'],
            [
                'name' => 'Budi Santoso (Guru)',
                'password' => bcrypt('password'),
                'role' => 'guru',
            ]
        );

        User::updateOrCreate(
            ['email' => 'siswa@lab.test'],
            [
                'name' => 'Siti Aminah (Siswa)',
                'password' => bcrypt('password'),
                'role' => 'siswa',
            ]
        );
    }
}