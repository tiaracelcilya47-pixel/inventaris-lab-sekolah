<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Item;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Demo (sesuai tombol isi otomatis di halaman login)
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

        // 2. Daftar Kategori Inventaris Lab
        $categories = [
            'Jaringan & Komputer',
            'Elektronika & Mikrokontroler',
            'Alat Ukur & Optik',
            'Perkakas & Aksesoris',
            'Bahan Habis Pakai',
        ];

        foreach ($categories as $catName) {
            Category::updateOrCreate(['name' => $catName]);
        }

        // 3. Contoh Barang Awal
        $catJaringan = Category::where('name', 'Jaringan & Komputer')->first();
        $catElektro = Category::where('name', 'Elektronika & Mikrokontroler')->first();

        if ($catJaringan) {
            Item::updateOrCreate(
                ['code' => 'BRG-001'],
                [
                    'category_id' => $catJaringan->id,
                    'name' => 'Router Mikrotik RB941',
                    'stock' => 10,
                    'condition' => 'Baik',
                    'description' => 'Routerboard praktik jaringan dasar',
                ]
            );
        }

        if ($catElektro) {
            Item::updateOrCreate(
                ['code' => 'BRG-002'],
                [
                    'category_id' => $catElektro->id,
                    'name' => 'Arduino Uno R3',
                    'stock' => 15,
                    'condition' => 'Baik',
                    'description' => 'Mikrokontroler lengkap dengan kabel USB',
                ]
            );
        }
    }
}