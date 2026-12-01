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

        $catJaringan = Category::where('name', 'Jaringan & Komputer')->first();
        $catElektro = Category::where('name', 'Elektronika & Mikrokontroler')->first();
        $catUkur = Category::where('name', 'Alat Ukur & Optik')->first();

        if ($catJaringan) {
            Item::updateOrCreate(
                ['kode_barang' => 'BRG-001'],
                [
                    'category_id' => $catJaringan->id,
                    'nama_barang' => 'Router Mikrotik RB941',
                    'stok' => 10,
                    'kondisi' => 'baik',
                    'deskripsi' => 'Routerboard praktik jaringan dasar',
                ]
            );

            Item::updateOrCreate(
                ['kode_barang' => 'BRG-002'],
                [
                    'category_id' => $catJaringan->id,
                    'nama_barang' => 'Switch Hub TP-Link 16 Port',
                    'stok' => 5,
                    'kondisi' => 'baik',
                    'deskripsi' => 'Switch gigabit untuk praktikum LAN',
                ]
            );
        }

        if ($catElektro) {
            Item::updateOrCreate(
                ['kode_barang' => 'BRG-003'],
                [
                    'category_id' => $catElektro->id,
                    'nama_barang' => 'Arduino Uno R3',
                    'stok' => 15,
                    'kondisi' => 'baik',
                    'deskripsi' => 'Mikrokontroler lengkap dengan kabel USB',
                ]
            );
        }

        if ($catUkur) {
            Item::updateOrCreate(
                ['kode_barang' => 'BRG-004'],
                [
                    'category_id' => $catUkur->id,
                    'nama_barang' => 'Multimeter Digital Sanwa',
                    'stok' => 8,
                    'kondisi' => 'baik',
                    'deskripsi' => 'Alat ukur tegangan, arus, dan hambatan',
                ]
            );
        }
    }
}