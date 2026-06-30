@extends('layouts.app')

@section('title','Data Barang')

@section('content')

<div class="card shadow-sm border-0 rounded-4">

    <div class="d-flex justify-content-between align-items-center">

        <form action="{{ route('barang.index') }}" method="GET" class="d-flex">

            <input
                type="text"
                name="keyword"
                class="form-control me-2"
                placeholder="Cari kode atau nama barang..."
                value="{{ request('keyword') }}">

            <button class="btn btn-outline-primary">

                <i class="bi bi-search"></i>

            </button>

        </form>

        <a href="{{ route('barang.create') }}"
            class="btn btn-primary rounded-pill">

            <i class="bi bi-plus-circle"></i>

            Tambah Barang

        </a>

    </div>

    <div class="card-body">

        @if(session('success'))

            <div class="alert alert-success">

                {{ session('success') }}

            </div>

        @endif

        @if(session('error'))

            <div class="alert alert-danger">

                {{ session('error') }}

            </div>

        @endif

        <table class="table table-hover align-middle">

            <thead>

                <tr>

                    <th>No</th>
                    <th>Kode</th>
                    <th>Nama Barang</th>
                    <th>Kategori</th>
                    <th>Lokasi</th>
                    <th>Stok</th>
                    <th>Kondisi</th>
                    <th width="180">Aksi</th>

                </tr>

            </thead>

            <tbody>

            @forelse($barang as $item)

                <tr>

                    <td>{{ $loop->iteration }}</td>

                    <td>{{ $item->kode_barang }}</td>

                    <td>{{ $item->nama_barang }}</td>

                    <td>{{ $item->nama_kategori }}</td>

                    <td>{{ $item->nama_lokasi }}</td>

                    <td>{{ $item->stok }}</td>

                    <td>{{ $item->kondisi }}</td>

                    <td>

                        <a href="{{ route('barang.edit',$item->id) }}"
                            class="btn btn-warning btn-sm rounded-pill">

                            <i class="bi bi-pencil"></i>
                            Edit

                        </a>

                        <form action="{{ route('barang.destroy',$item->id) }}"
                            method="POST"
                            class="d-inline">

                            @csrf
                            @method('DELETE')

                            <button
                                class="btn btn-danger btn-sm rounded-pill"
                                onclick="return confirm('Hapus barang ini?')">

                                <i class="bi bi-trash"></i>
                                Hapus

                            </button>

                        </form>

                    </td>

                </tr>

            @empty

                <tr>

                    <td colspan="8" class="text-center">

                        Belum ada data barang.

                    </td>

                </tr>

            @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection