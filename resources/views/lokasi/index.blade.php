@extends('layouts.app')

@section('title','Data Lokasi')

@section('content')

<div class="card shadow-sm border-0 rounded-4">

    <div class="card-header bg-white d-flex justify-content-between align-items-center">

        <h5 class="mb-0">
            Data Lokasi
        </h5>

        <a href="{{ route('lokasi.create') }}" class="btn btn-primary rounded-pill">
            <i class="bi bi-plus-circle"></i>
            Tambah Lokasi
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
                    <th width="70">No</th>
                    <th>Nama Lokasi</th>
                    <th width="180">Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse($lokasi as $item)

                <tr>

                    <td>{{ $loop->iteration }}</td>

                    <td>{{ $item->nama_lokasi }}</td>

                    <td>

                        <a href="{{ route('lokasi.edit',$item->id) }}"
                            class="btn btn-warning btn-sm rounded-pill">

                            <i class="bi bi-pencil-square"></i>
                            Edit

                        </a>

                        <form action="{{ route('lokasi.destroy',$item->id) }}"
                            method="POST"
                            class="d-inline">

                            @csrf
                            @method('DELETE')

                            <button
                                class="btn btn-danger btn-sm rounded-pill"
                                onclick="return confirm('Hapus lokasi ini?')">

                                <i class="bi bi-trash"></i>
                                Hapus

                            </button>

                        </form>

                    </td>

                </tr>

                @empty

                <tr>

                    <td colspan="3" class="text-center">
                        Belum ada data lokasi.
                    </td>

                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection