<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>SIBARANG</title>

    @vite(['resources/css/app.css','resources/js/app.js'])

    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Bootstrap Icon --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.css" rel="stylesheet">

    {{-- Font --}}
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">

</head>

<body>

<div class="wrapper">

    {{-- Sidebar --}}
    <aside class="sidebar">

        <div class="logo">
            <i class="bi bi-box-seam-fill"></i>
            <span>SIBARANG</span>
        </div>

        <ul>

            <li>
                <a href="/dashboard">
                    <i class="bi bi-grid-fill"></i>
                    Dashboard
                </a>
            </li>

            <li>
                <a href="/barang">
                    <i class="bi bi-box"></i>
                    Barang
                </a>
            </li>

            <li>
                <a href="/kategori">
                    <i class="bi bi-tags"></i>
                    Kategori
                </a>
            </li>

            <li>
                <a href="/lokasi">
                    <i class="bi bi-geo-alt"></i>
                    Lokasi
                </a>
            </li>

            <li>
                <a href="/soap/server">
                    <i class="bi bi-cloud-upload"></i>
                    SOAP Server
                </a>
            </li>

            <li>
                <a href="/soap/client">
                    <i class="bi bi-cloud-download"></i>
                    SOAP Client
                </a>
            </li>

        </ul>

    </aside>

    {{-- Content --}}
    <main class="content">

        <nav class="topbar">

            <h3>@yield('title')</h3>

        </nav>

        <div class="page-content">

            @yield('content')

        </div>

    </main>

</div>

</body>

</html>