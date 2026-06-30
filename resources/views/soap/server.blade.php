@extends('layouts.app')

@section('title','SOAP Server')

@section('content')

<div class="card shadow-sm border-0 rounded-4">

    <div class="card-header bg-primary text-white">

        <h4 class="mb-0">

            SOAP Server - SIBARANG

        </h4>

    </div>

    <div class="card-body">

        <div class="alert alert-success">

            <h5>SOAP Server Aktif</h5>

            <p class="mb-0">
                Server berhasil dijalankan dan siap menerima request dari SOAP Client.
            </p>

        </div>

        <table class="table table-bordered">

            <tr>

                <th width="220">Status</th>

                <td>
                    <span class="badge bg-success">
                        Running
                    </span>
                </td>

            </tr>

            <tr>

                <th>Endpoint</th>

                <td>

                    http://sibarang.test/soap/server

                </td>

            </tr>

            <tr>

                <th>Metode</th>

                <td>

                    POST (SOAP)

                </td>

            </tr>

            <tr>

                <th>Teknologi</th>

                <td>

                    PHP Native SoapServer (Non-WSDL)

                </td>

            </tr>

            <tr>

                <th>Service</th>

                <td>

                    BarangService

                </td>

            </tr>

            <tr>

                <th>Operasi</th>

                <td>

                    getSemuaBarang(), tambahBarang()

                </td>

            </tr>

        </table>

        <div class="alert alert-info mt-4">

            <strong>Keterangan</strong>

            <p class="mb-0 mt-2">

                Halaman ini hanya ditampilkan ketika endpoint dibuka melalui browser (GET).
                Saat SOAP Client melakukan request menggunakan metode POST,
                halaman ini tidak digunakan dan server langsung memproses request SOAP.

            </p>

        </div>

    </div>

</div>

@endsection