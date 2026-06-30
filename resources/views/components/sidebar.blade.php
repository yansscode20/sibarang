<aside class="sidebar">

    <div class="logo">

        <i class="bi bi-box-seam-fill"></i>

        <span>SIBARANG</span>

    </div>

    <nav>

        <a href="/" class="{{ request()->is('/') ? 'active' : '' }}">
            <i class="bi bi-grid-fill"></i>
            Dashboard
        </a>

        <a href="/barang" class="{{ request()->is('barang*') ? 'active' : '' }}">
            <i class="bi bi-box-seam"></i>
            Barang
        </a>

        <a href="#">
            <i class="bi bi-tags"></i>
            Kategori
        </a>

        <a href="#">
            <i class="bi bi-geo-alt"></i>
            Lokasi
        </a>

        <a href="#">
            <i class="bi bi-hdd-network"></i>
            SOAP Service
        </a>

        <a href="#">
            <i class="bi bi-arrow-repeat"></i>
            SOAP Client
        </a>

    </nav>

</aside>