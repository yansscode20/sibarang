<?php

namespace App\Soap;

use Illuminate\Support\Facades\DB;

class BarangService
{
    /*
    |--------------------------------------------------------------------------
    | Mengambil seluruh data barang
    |--------------------------------------------------------------------------
    */

    public function getSemuaBarang()
    {
        $barang = DB::table('barang')
            ->join('kategori', 'barang.kategori_id', '=', 'kategori.id')
            ->join('lokasi', 'barang.lokasi_id', '=', 'lokasi.id')
            ->select(
                'barang.kode_barang',
                'barang.nama_barang',
                'kategori.nama_kategori',
                'lokasi.nama_lokasi',
                'barang.stok',
                'barang.kondisi'
            )
            ->orderBy('barang.id')
            ->get();

        $hasil = [];

        foreach ($barang as $item) {

            $hasil[] = [
                'kode_barang'   => $item->kode_barang,
                'nama_barang'   => $item->nama_barang,
                'nama_kategori' => $item->nama_kategori,
                'nama_lokasi'   => $item->nama_lokasi,
                'stok'          => $item->stok,
                'kondisi'       => $item->kondisi,
            ];

        }

        return $hasil;
    }

    /*
    |--------------------------------------------------------------------------
    | Tambah Barang
    |--------------------------------------------------------------------------
    */

    public function tambahBarang(
        $kode_barang,
        $nama_barang,
        $kategori_id,
        $lokasi_id,
        $stok,
        $kondisi
    ) {

        DB::table('barang')->insert([

            'kode_barang' => $kode_barang,
            'nama_barang' => $nama_barang,
            'kategori_id' => $kategori_id,
            'lokasi_id' => $lokasi_id,
            'stok' => $stok,
            'kondisi' => $kondisi

        ]);

        return "Data berhasil ditambahkan";
    }
}