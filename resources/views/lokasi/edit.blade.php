@extends('layouts.app')

@section('title','Edit Lokasi')

@section('content')

<div class="card shadow-sm border-0 rounded-4">

    <div class="card-header bg-white">
        <h5 class="mb-0">Edit Lokasi</h5>
    </div>

    <div class="card-body">

        <form action="{{ route('lokasi.update',$lokasi->id) }}"
            method="POST">

            @csrf
            @method('PUT')

            <div class="mb-3">

                <label class="form-label">
                    Nama Lokasi
                </label>

                <input
                    type="text"
                    name="nama_lokasi"
                    value="{{ $lokasi->nama_lokasi }}"
                    class="form-control"
                    required>

            </div>

            <button class="btn btn-warning">
                Update
            </button>

            <a href="{{ route('lokasi.index') }}"
                class="btn btn-secondary">

                Kembali

            </a>

        </form>

    </div>

</div>

@endsection