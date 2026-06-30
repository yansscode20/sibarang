<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Lokasi;

class LokasiSeeder extends Seeder
{
    public function run(): void
    {
        $lokasi = [
            ['nama_lokasi' => 'Gudang Utama'],
            ['nama_lokasi' => 'Lab Komputer A'],
            ['nama_lokasi' => 'Lab Komputer B'],
            ['nama_lokasi' => 'Ruang Administrasi'],
            ['nama_lokasi' => 'Ruang Dosen'],
        ];

        Lokasi::insert($lokasi);
    }
}