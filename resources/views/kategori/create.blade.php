@extends('layouts.app')

@section('title','Tambah Kategori')

@section('content')

<div class="card shadow-sm border-0 rounded-4">

    <div class="card-header bg-white">

        <h5>Tambah Kategori</h5>

    </div>

    <div class="card-body">

        <form action="{{ route('kategori.store') }}" method="POST">

            @csrf

            <div class="mb-3">

                <label class="form-label">

                    Nama Kategori

                </label>

                <input
                    type="text"
                    name="nama_kategori"
                    class="form-control"
                    required>

            </div>

            <button class="btn btn-primary rounded-pill">

                Simpan

            </button>

            <a href="{{ route('kategori.index') }}"
                class="btn btn-secondary rounded-pill">

                Kembali

            </a>

        </form>

    </div>

</div>

@endsection