@extends('layouts.app')

@section('title','Tambah Barang')

@section('content')

<div class="card shadow-sm border-0 rounded-4">

    <div class="card-header bg-white">

        <h5 class="mb-0">
            Tambah Barang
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

        <form action="{{ route('barang.store') }}" method="POST">

            @csrf

            <div class="mb-3">

                <label class="form-label">Kode Barang</label>

                <input
                    type="text"
                    name="kode_barang"
                    class="form-control"
                    value="{{ old('kode_barang') }}">

            </div>

            <div class="mb-3">

                <label class="form-label">Nama Barang</label>

                <input
                    type="text"
                    name="nama_barang"
                    class="form-control"
                    value="{{ old('nama_barang') }}">

            </div>

            <div class="mb-3">

                <label class="form-label">Kategori</label>

                <select
                    name="kategori_id"
                    class="form-select">

                    <option value="">-- Pilih Kategori --</option>

                    @foreach($kategori as $item)

                        <option
                            value="{{ $item->id }}">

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

                    <option value="">-- Pilih Lokasi --</option>

                    @foreach($lokasi as $item)

                        <option
                            value="{{ $item->id }}">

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
                    value="{{ old('stok') }}">

            </div>

            <div class="mb-3">

                <label class="form-label">Kondisi</label>

                <select
                    name="kondisi"
                    class="form-select">

                    <option value="">-- Pilih Kondisi --</option>
                    <option value="Baik">Baik</option>
                    <option value="Rusak">Rusak</option>
                    <option value="Maintenance">Maintenance</option>

                </select>

            </div>

            <button class="btn btn-primary">

                <i class="bi bi-save"></i>

                Simpan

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