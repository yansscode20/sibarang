@extends('layouts.app')

@section('title','SOAP Client')

@section('content')

<div class="card shadow-sm border-0 rounded-4">

    <div class="card-header bg-white">

        <h5 class="mb-0">

            Data Barang dari SOAP Server

        </h5>

    </div>

    <div class="card-body">

        @if(isset($error))

            <div class="alert alert-danger">

                {{ $error }}

            </div>

        @endif

        <table class="table table-bordered">

            <thead>

                <tr>

                    <th>No</th>
                    <th>Kode</th>
                    <th>Nama Barang</th>
                    <th>Kategori</th>
                    <th>Lokasi</th>
                    <th>Stok</th>
                    <th>Kondisi</th>

                </tr>

            </thead>

            <tbody>

            @forelse($barang as $item)

                <tr>

                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item['kode_barang'] }}</td>
                    <td>{{ $item['nama_barang'] }}</td>
                    <td>{{ $item['nama_kategori'] }}</td>
                    <td>{{ $item['nama_lokasi'] }}</td>
                    <td>{{ $item['stok'] }}</td>
                    <td>{{ $item['kondisi'] }}</td>

                </tr>

            @empty

                <tr>

                    <td colspan="7" class="text-center">

                        Tidak ada data.

                    </td>

                </tr>

            @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection