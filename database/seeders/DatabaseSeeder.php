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
        // 1. Akun Demo (Admin, Guru, Siswa)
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

        // 2. Kategori Bawaan Asli
        $categories = [
            'Perangkat Jaringan',
            'Komponen PC',
            'Periferal & Input',
            'Alat Ukur & Kabel',
        ];

        foreach ($categories as $catName) {
            Category::updateOrCreate(['name' => $catName]);
        }

        // 3. Contoh Barang Awal
        $catJaringan = Category::where('name', 'Perangkat Jaringan')->first();
        $catKomponen = Category::where('name', 'Komponen PC')->first();
        $catPeriferal = Category::where('name', 'Periferal & Input')->first();
        $catAlatUkur = Category::where('name', 'Alat Ukur & Kabel')->first();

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

        if ($catKomponen) {
            Item::updateOrCreate(
                ['kode_barang' => 'BRG-003'],
                [
                    'category_id' => $catKomponen->id,
                    'nama_barang' => 'RAM DDR4 8GB Kingston',
                    'stok' => 12,
                    'kondisi' => 'baik',
                    'deskripsi' => 'Modul memori untuk praktik perakitan PC',
                ]
            );
        }

        if ($catPeriferal) {
            Item::updateOrCreate(
                ['kode_barang' => 'BRG-004'],
                [
                    'category_id' => $catPeriferal->id,
                    'nama_barang' => 'Keyboard & Mouse Logitech USB',
                    'stok' => 20,
                    'kondisi' => 'baik',
                    'deskripsi' => 'Perangkat input standar laboratorium komputer',
                ]
            );
        }

        if ($catAlatUkur) {
            Item::updateOrCreate(
                ['kode_barang' => 'BRG-005'],
                [
                    'category_id' => $catAlatUkur->id,
                    'nama_barang' => 'LAN Tester & Tang Crimping',
                    'stok' => 8,
                    'kondisi' => 'baik',
                    'deskripsi' => 'Alat penguji dan pembuat kabel UTP RJ45',
                ]
            );
        }
    }
}