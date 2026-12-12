<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Menu - Soto Tangkar 369</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css">

    <style>
    body {
        background: #FFFBE6;
        color: #222222;
    }

    .navbar, footer {
        background: #D71920;
    }

    .navbar-brand {
        color: #FFD600 !important;
        font-weight: bold;
    }

    .navbar .nav-link {
        color: #FFFFFF !important;
    }

    .navbar .nav-link:hover {
        color: #FFD600 !important;
    }
    .menu-card {
        border: 1px solid #FFD600;
        border-radius: 15px;
        overflow: hidden;
    }

    .menu-card .card-body {
        background: white;
    }

    .menu-image {
        width: 100%;
        height: 210px;
        object-fit: cover;
    }

    h1 {
        color: #D71920;
    }

    .harga {
        color: #D71920;
        font-weight: bold;
        font-size: 20px;
    }
</style>
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="/">
            Soto Tangkar 369
        </a>

        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse" data-bs-target="#nav"
                aria-controls="nav" aria-expanded="false"
                aria-label="Buka navigasi">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="nav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="/">Beranda</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/profil">Profil</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/tentang">Tentang Kami</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" href="/menu">Menu</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/cabang">Cabang Kami</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/kontak">Kontak</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="container py-5">
    <h1 class="text-center fw-bold">Menu Kami</h1>

    <p class="text-center mb-5">
        Pilih hidangan favoritmu di Soto Tangkar 369.
    </p>

    <div class="row g-4">

        @forelse ($menus as $menu)
            <div class="col-md-4">
                <div class="card menu-card shadow-sm h-100">

                    <img
                        src="{{ asset($menu->image) }}"
                        class="menu-image"
                        alt="{{ $menu->name }}"
                    >

                    <div class="card-body text-center p-4">

                        <span class="badge bg-secondary mb-2">
    {{ $menu->category }}
</span>

@if ($menu->is_available)
    <span class="badge bg-success mb-2">Tersedia</span>
@else
    <span class="badge bg-danger mb-2">Habis</span>
@endif
                        <h5 class="card-title mt-2">
                            {{ $menu->name }}
                        </h5>

                        <p>
                            {{ $menu->description }}
                        </p>

                        <p class="harga">
                            Rp{{ number_format((float) $menu->price, 0, ',', '.') }}
                        </p>

                       <button type="button"
        class="btn btn-outline-warning mt-2"
        data-bs-toggle="modal"
        data-bs-target="#detailMenu{{ $menu->id }}">
    Detail Makanan
</button>

<div class="modal fade"
     id="detailMenu{{ $menu->id }}"
     tabindex="-1"
     aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header"
                 style="background: #5c3020; color: white;">
                <h5 class="modal-title">
                    Detail Makanan
                </h5>

                <button type="button"
                        class="btn-close btn-close-white"
                        data-bs-dismiss="modal"
                        aria-label="Tutup">
                </button>
            </div>

            <div class="modal-body text-center">

                <img src="{{ asset($menu->image) }}"
                     alt="{{ $menu->name }}"
                     class="img-fluid rounded mb-3"
                     style="width: 100%; height: 230px; object-fit: cover;">

                <h4 style="color: #8b4513;">
                    {{ $menu->name }}
                </h4>

                <span class="badge bg-secondary mb-3">
                    {{ $menu->category }}
                </span>

                <p>{{ $menu->description }}</p>

                <h5 class="harga">
                    Rp{{ number_format((float) $menu->price, 0, ',', '.') }}
                </h5>

                <p class="text-muted">
                    @if ($menu->is_available)
                        Menu tersedia untuk dipesan.
                    @else
                        Menu sedang tidak tersedia.
                    @endif
                </p>

            </div>

            <div class="modal-footer">
                <button type="button"
                        class="btn btn-secondary"
                        data-bs-dismiss="modal">
                    Tutup
                </button>
            </div>

        </div>
    </div>
</div>

                    </div>
                </div>
            </div>

        @empty
            <div class="col-12 text-center">
                <p>Belum ada data menu di database.</p>
            </div>
        @endforelse

    </div>
</div>

 <footer class="text-center py-4">
        <div class="container">
            <h5>SOTO TANGKAR 369</h5>
            <p class="mb-1">Kuliner Khas Betawi</p>
            <small>@sototangkar369</small>
        </div>
    </footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>