@extends('layouts.app')

@section('title','Edit Kategori')

@section('content')

<div class="card shadow-sm border-0 rounded-4">

    <div class="card-header bg-white">

        <h5>Edit Kategori</h5>

    </div>

    <div class="card-body">

        <form action="{{ route('kategori.update',$kategori->id) }}" method="POST">

            @csrf
            @method('PUT')

            <div class="mb-3">

                <label class="form-label">

                    Nama Kategori

                </label>

                <input
                    type="text"
                    name="nama_kategori"
                    value="{{ $kategori->nama_kategori }}"
                    class="form-control"
                    required>

            </div>

            <button class="btn btn-primary rounded-pill">

                Update

            </button>

            <a href="{{ route('kategori.index') }}"
                class="btn btn-secondary rounded-pill">

                Kembali

            </a>

        </form>

    </div>

</div>

@endsection