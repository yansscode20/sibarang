<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\QueryException;

class LokasiController extends Controller
{
    public function index()
    {
        $lokasi = DB::table('lokasi')->get();

        return view('lokasi.index', compact('lokasi'));
    }

    public function create()
    {
        return view('lokasi.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_lokasi' => 'required'
        ]);

        DB::table('lokasi')->insert([
            'nama_lokasi' => $request->nama_lokasi
        ]);

        return redirect('/lokasi')
            ->with('success', 'Lokasi berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $lokasi = DB::table('lokasi')
            ->where('id', $id)
            ->first();

        return view('lokasi.edit', compact('lokasi'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_lokasi' => 'required'
        ]);

        DB::table('lokasi')
            ->where('id', $id)
            ->update([
                'nama_lokasi' => $request->nama_lokasi
            ]);

        return redirect('/lokasi')
            ->with('success', 'Lokasi berhasil diubah.');
    }

    public function destroy($id)
    {
        try {

            DB::table('lokasi')
                ->where('id', $id)
                ->delete();

            return redirect('/lokasi')
                ->with('success', 'Lokasi berhasil dihapus.');

        } catch (QueryException $e) {

            return redirect('/lokasi')
                ->with('error', 'Lokasi tidak dapat dihapus karena masih digunakan oleh data barang.');

        }
    }
}