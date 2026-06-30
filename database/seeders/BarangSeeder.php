<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Barang;

class BarangSeeder extends Seeder
{
    public function run(): void
    {
        Barang::insert([

            [
                'kode_barang'=>'BR001',
                'nama_barang'=>'Keyboard Logitech K120',
                'kategori_id'=>2,
                'lokasi_id'=>2,
                'stok'=>25,
                'kondisi'=>'Baik',
            ],

            [
                'kode_barang'=>'BR002',
                'nama_barang'=>'Mouse Logitech B100',
                'kategori_id'=>2,
                'lokasi_id'=>2,
                'stok'=>30,
                'kondisi'=>'Baik',
            ],

            [
                'kode_barang'=>'BR003',
                'nama_barang'=>'Monitor LG 24 Inch',
                'kategori_id'=>1,
                'lokasi_id'=>3,
                'stok'=>12,
                'kondisi'=>'Baik',
            ],

            [
                'kode_barang'=>'BR004',
                'nama_barang'=>'Printer Epson L3210',
                'kategori_id'=>1,
                'lokasi_id'=>4,
                'stok'=>4,
                'kondisi'=>'Maintenance',
            ],

            [
                'kode_barang'=>'BR005',
                'nama_barang'=>'Meja Komputer',
                'kategori_id'=>3,
                'lokasi_id'=>2,
                'stok'=>20,
                'kondisi'=>'Baik',
            ],

            [
                'kode_barang'=>'BR006',
                'nama_barang'=>'Kursi Kantor',
                'kategori_id'=>3,
                'lokasi_id'=>5,
                'stok'=>10,
                'kondisi'=>'Baik',
            ],

            [
                'kode_barang'=>'BR007',
                'nama_barang'=>'Kertas A4',
                'kategori_id'=>4,
                'lokasi_id'=>1,
                'stok'=>150,
                'kondisi'=>'Baik',
            ],

            [
                'kode_barang'=>'BR008',
                'nama_barang'=>'Switch TP-Link 24 Port',
                'kategori_id'=>5,
                'lokasi_id'=>1,
                'stok'=>3,
                'kondisi'=>'Rusak',
            ],

        ]);
    }
}