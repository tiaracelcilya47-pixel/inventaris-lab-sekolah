<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category; // <-- Tambahkan baris ini

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = ['Perangkat Jaringan', 'Komponen PC', 'Periferal & Input', 'Alat Ukur & Kabel'];

        foreach ($categories as $cat) {
            Category::create(['name' => $cat]);
        }
    }
}