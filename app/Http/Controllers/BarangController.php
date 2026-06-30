<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BarangController extends Controller
{
    public function index(Request $request)
    {
        $keyword = $request->keyword;

        $barang = DB::table('barang')
            ->join('kategori', 'barang.kategori_id', '=', 'kategori.id')
            ->join('lokasi', 'barang.lokasi_id', '=', 'lokasi.id')
            ->select(
                'barang.*',
                'kategori.nama_kategori',
                'lokasi.nama_lokasi'
            )
            ->when($keyword, function ($query) use ($keyword) {
                $query->where('nama_barang', 'like', "%$keyword%")
                    ->orWhere('kode_barang', 'like', "%$keyword%");
            })
            ->orderByDesc('barang.id')
            ->get();

        return view('barang.index', compact('barang'));
    }

    public function create()
    {
        $kategori = DB::table('kategori')->get();
        $lokasi = DB::table('lokasi')->get();

        return view('barang.create', compact('kategori', 'lokasi'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_barang' => 'required',
            'nama_barang' => 'required',
            'kategori_id' => 'required',
            'lokasi_id' => 'required',
            'stok' => 'required|integer',
            'kondisi' => 'required'
        ]);

        DB::table('barang')->insert([
            'kode_barang' => $request->kode_barang,
            'nama_barang' => $request->nama_barang,
            'kategori_id' => $request->kategori_id,
            'lokasi_id' => $request->lokasi_id,
            'stok' => $request->stok,
            'kondisi' => $request->kondisi,
        ]);

        return redirect('/barang')
            ->with('success', 'Barang berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $barang = DB::table('barang')
            ->where('id', $id)
            ->first();

        $kategori = DB::table('kategori')->get();
        $lokasi = DB::table('lokasi')->get();

        return view('barang.edit', compact(
            'barang',
            'kategori',
            'lokasi'
        ));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'kode_barang' => 'required',
            'nama_barang' => 'required',
            'kategori_id' => 'required',
            'lokasi_id' => 'required',
            'stok' => 'required|integer',
            'kondisi' => 'required'
        ]);

        DB::table('barang')
            ->where('id', $id)
            ->update([
                'kode_barang' => $request->kode_barang,
                'nama_barang' => $request->nama_barang,
                'kategori_id' => $request->kategori_id,
                'lokasi_id' => $request->lokasi_id,
                'stok' => $request->stok,
                'kondisi' => $request->kondisi,
            ]);

        return redirect('/barang')
            ->with('success', 'Barang berhasil diubah.');
    }

    public function destroy($id)
    {
        DB::table('barang')
            ->where('id', $id)
            ->delete();

        return redirect('/barang')
            ->with('success', 'Barang berhasil dihapus.');
    }
}