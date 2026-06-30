@extends('layouts.app')

@section('title','Tambah Lokasi')

@section('content')

<div class="card shadow-sm border-0 rounded-4">

    <div class="card-header bg-white">
        <h5 class="mb-0">Tambah Lokasi</h5>
    </div>

    <div class="card-body">

        <form action="{{ route('lokasi.store') }}" method="POST">

            @csrf

            <div class="mb-3">

                <label class="form-label">
                    Nama Lokasi
                </label>

                <input
                    type="text"
                    name="nama_lokasi"
                    class="form-control"
                    required>

            </div>

            <button class="btn btn-primary">
                Simpan
            </button>

            <a href="{{ route('lokasi.index') }}"
                class="btn btn-secondary">

                Kembali

            </a>

        </form>

    </div>

</div>

@endsection