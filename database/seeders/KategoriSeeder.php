<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kategori;

class KategoriSeeder extends Seeder
{
    public function run(): void
    {
        $kategori = [
            ['nama_kategori' => 'Elektronik'],
            ['nama_kategori' => 'Periferal'],
            ['nama_kategori' => 'Furniture'],
            ['nama_kategori' => 'ATK'],
            ['nama_kategori' => 'Jaringan'],
        ];

        Kategori::insert($kategori);
    }
}