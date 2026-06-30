<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KategoriController extends Controller
{
    public function index()
    {
        $kategori = DB::table('kategori')->get();

        return view('kategori.index', compact('kategori'));
    }

    public function create()
    {
        return view('kategori.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kategori' => 'required'
        ]);

        DB::table('kategori')->insert([
            'nama_kategori' => $request->nama_kategori
        ]);

        return redirect('/kategori')
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $kategori = DB::table('kategori')
            ->where('id', $id)
            ->first();

        return view('kategori.edit', compact('kategori'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_kategori' => 'required'
        ]);

        DB::table('kategori')
            ->where('id', $id)
            ->update([
                'nama_kategori' => $request->nama_kategori
            ]);

        return redirect('/kategori')
            ->with('success', 'Kategori berhasil diubah.');
    }

    public function destroy($id)
    {
    try {

            DB::table('kategori')
                ->where('id',$id)
                ->delete();

            return redirect('/kategori')
                ->with('success','Kategori berhasil dihapus.');

        } catch (\Exception $e) {

            return redirect('/kategori')
                ->with('error','Kategori tidak dapat dihapus karena masih digunakan oleh data barang.');

        }
    }
}