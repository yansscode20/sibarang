@extends('layouts.app')

@section('title','Dashboard')

@section('content')

<div class="row g-4">

    <div class="col-md-3">

        <div class="card shadow-sm border-0 rounded-4">

            <div class="card-body">

                <h6 class="text-muted">

                    Total Barang

                </h6>

                <h2 class="fw-bold text-primary">

                    {{ $totalBarang }}

                </h2>

            </div>

        </div>

    </div>

    <div class="col-md-3">

        <div class="card shadow-sm border-0 rounded-4">

            <div class="card-body">

                <h6 class="text-muted">

                    Total Kategori

                </h6>

                <h2 class="fw-bold text-success">

                    {{ $totalKategori }}

                </h2>

            </div>

        </div>

    </div>

    <div class="col-md-3">

        <div class="card shadow-sm border-0 rounded-4">

            <div class="card-body">

                <h6 class="text-muted">

                    Total Lokasi

                </h6>

                <h2 class="fw-bold text-warning">

                    {{ $totalLokasi }}

                </h2>

            </div>

        </div>

    </div>

    <div class="col-md-3">

        <div class="card shadow-sm border-0 rounded-4">

            <div class="card-body">

                <h6 class="text-muted">

                    Total Stok

                </h6>

                <h2 class="fw-bold text-danger">

                    {{ $totalStok }}

                </h2>

            </div>

        </div>

    </div>

</div>

@endsection