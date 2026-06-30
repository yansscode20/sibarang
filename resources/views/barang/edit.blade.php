@extends('layouts.app')

@section('title','Edit Barang')

@section('content')

<div class="card shadow-sm border-0 rounded-4">

    <div class="card-header bg-white">

        <h5 class="mb-0">
            Edit Barang
        </h5>

    </div>

    <div class="card-body">

        @if ($errors->any())

            <div class="alert alert-danger">

                <ul class="mb-0">

                    @foreach ($errors->all() as $error)

                        <li>{{ $error }}</li>

                    @endforeach

                </ul>

            </div>

        @endif

        <form action="{{ route('barang.update', $barang->id) }}" method="POST">

            @csrf
            @method('PUT')

            <div class="mb-3">

                <label class="form-label">Kode Barang</label>

                <input
                    type="text"
                    name="kode_barang"
                    class="form-control"
                    value="{{ old('kode_barang', $barang->kode_barang) }}"
                    required>

            </div>

            <div class="mb-3">

                <label class="form-label">Nama Barang</label>

                <input
                    type="text"
                    name="nama_barang"
                    class="form-control"
                    value="{{ old('nama_barang', $barang->nama_barang) }}"
                    required>

            </div>

            <div class="mb-3">

                <label class="form-label">Kategori</label>

                <select
                    name="kategori_id"
                    class="form-select">

                    @foreach($kategori as $item)

                        <option
                            value="{{ $item->id }}"
                            {{ $barang->kategori_id == $item->id ? 'selected' : '' }}>

                            {{ $item->nama_kategori }}

                        </option>

                    @endforeach

                </select>

            </div>

            <div class="mb-3">

                <label class="form-label">Lokasi</label>

                <select
                    name="lokasi_id"
                    class="form-select">

                    @foreach($lokasi as $item)

                        <option
                            value="{{ $item->id }}"
                            {{ $barang->lokasi_id == $item->id ? 'selected' : '' }}>

                            {{ $item->nama_lokasi }}

                        </option>

                    @endforeach

                </select>

            </div>

            <div class="mb-3">

                <label class="form-label">Stok</label>

                <input
                    type="number"
                    name="stok"
                    class="form-control"
                    value="{{ old('stok', $barang->stok) }}"
                    required>

            </div>

            <div class="mb-3">

                <label class="form-label">Kondisi</label>

                <select
                    name="kondisi"
                    class="form-select"
                    required>

                    <option value="Baik" {{ $barang->kondisi == 'Baik' ? 'selected' : '' }}>
                        Baik
                    </option>

                    <option value="Rusak" {{ $barang->kondisi == 'Rusak' ? 'selected' : '' }}>
                        Rusak
                    </option>

                    <option value="Maintenance" {{ $barang->kondisi == 'Maintenance' ? 'selected' : '' }}>
                        Maintenance
                    </option>

                </select>

            </div>

            <button class="btn btn-warning">

                <i class="bi bi-pencil-square"></i>

                Update

            </button>

            <a
                href="{{ route('barang.index') }}"
                class="btn btn-secondary">

                Kembali

            </a>

        </form>

    </div>

</div>

@endsection