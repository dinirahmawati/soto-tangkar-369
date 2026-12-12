<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Beranda | Soto Tangkar 369</title>

    <!-- Bootstrap 5.0.2 -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css">

<style>
    /* WARNA DASAR WEBSITE */
    body {
        background-color: #FFFBE6;
        color: #222222;
        font-family: Arial, sans-serif;
        margin: 0;
    }

    /* NAVBAR BAGIAN ATAS - MERAH */
    .navbar {
        background-color: #D71920;
    }

    .navbar-brand {
        color: #FFD600 !important;
        font-weight: bold;
    }

    .navbar .nav-link {
        color: #FFFFFF !important;
        font-weight: 500;
        transition: 0.3s;
    }

    .navbar .nav-link:hover,
    .navbar .nav-link.active {
        color: #FFD600 !important;
    }

    /* HERO / BAGIAN UTAMA */
    .hero {
        background-color: #FFD600;
        color: #171717;
        padding: 100px 20px;
        text-align: center;
    }

    .hero h1 {
        font-size: 44px;
        font-weight: bold;
        color: #171717;
        margin-bottom: 20px;
    }

    .hero p {
        color: #333333;
        font-size: 18px;
    }

    /* TOMBOL MENU */
    .btn-menu {
        background-color: #D71920;
        color: #FFFFFF;
        font-weight: bold;
        padding: 12px 25px;
        border: 2px solid #D71920;
        border-radius: 8px;
        text-decoration: none;
        display: inline-block;
        transition: 0.3s;
    }

    .btn-menu:hover {
        background-color: #171717;
        border-color: #171717;
        color: #FFD600;
    }

    /* JUDUL SETIAP BAGIAN */
    .judul {
        color: #D71920;
        font-weight: bold;
    }

    /* KARTU INFORMASI */
    .info-card {
        background-color: #FFFFFF;
        color: #222222;
        border: 1px solid #F0D96B;
        border-radius: 12px;
        padding: 25px;
        height: 100%;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        transition: 0.3s;
    }

    .info-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 6px 16px rgba(0, 0, 0, 0.12);
    }

    .info-card h3,
    .info-card h4,
    .info-card h5 {
        color: #D71920;
        font-weight: bold;
    }

    .info-card p {
        color: #333333;
        line-height: 1.7;
    }

    /* GAMBAR MENU */
    .info-card img {
        max-width: 100%;
        height: auto;
        border-radius: 8px;
    }

    /* TOMBOL LAINNYA */
    .btn-danger {
        background-color: #D71920;
        border-color: #D71920;
    }

    .btn-danger:hover {
        background-color: #B51219;
        border-color: #B51219;
    }

    .btn-warning {
        background-color: #FFD600;
        border-color: #FFD600;
        color: #171717;
        font-weight: bold;
    }

    .btn-warning:hover {
        background-color: #E6C000;
        border-color: #E6C000;
        color: #171717;
    }

    /* FOOTER BAGIAN BAWAH - MERAH */
    footer {
        background-color: #D71920;
        color: #FFFFFF;
        padding: 25px 20px;
        text-align: center;
    }

    footer a {
        color: #FFD600;
        text-decoration: none;
    }

    footer a:hover {
        color: #FFFFFF;
        text-decoration: underline;
    }

    /* RESPONSIVE UNTUK HP */
    @media (max-width: 768px) {
        .hero {
            padding: 60px 15px;
        }

        .hero h1 {
            font-size: 32px;
        }

        .hero p {
            font-size: 16px;
        }

        .info-card {
            padding: 18px;
        }
    }
</style>

</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="/">SOTO TANGKAR 369</a>

            <button class="navbar-toggler" type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#navbarMenu"
                    aria-controls="navbarMenu"
                    aria-expanded="false"
                    aria-label="Buka navigasi">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarMenu">
                <ul class="navbar-nav ms-auto">

                    <li class="nav-item">
                        <a class="nav-link active" href="/">Beranda</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="/profil">Profil</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="/tentang">Tentang Kami</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="/menu">Menu</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('artikel.index') }}">Artikel</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="/cabang">Cabang Kami</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="/kontak">Kontak</a>
                    </li>

                    <!-- TOMBOL ADMIN -->
                    <li class="nav-item ms-lg-2">
                        <a href="/admin/login"
                           class="btn btn-warning btn-sm fw-bold px-3 mt-2 mt-lg-0">
                            Admin
                        </a>
                    </li>

                </ul>
            </div>
        </div>
    </nav>

    <!-- BERANDA -->
    <section class="hero text-center">
        <div class="container">
            <p class="text-uppercase">Kuliner Khas Betawi</p>

            <h1>Selamat Datang di<br>Soto Tangkar 369</h1>

            <p class="mt-3">
                Nikmati kelezatan soto tangkar dengan cita rasa
                rempah yang gurih dan menggugah selera.
            </p>

            <a href="/menu" class="btn btn-menu mt-3">
                Lihat Menu Kami
            </a>
        </div>
    </section>

    <!-- KEUNGGULAN -->
    <section class="container py-5">
        <div class="text-center mb-4">
            <h2 class="judul">Kenali Soto Tangkar 369</h2>
            <p>Temukan sajian kuliner untuk menemani waktu makan Anda.</p>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="info-card text-center">
                    <h5 class="judul">🍲 Cita Rasa Khas</h5>
                    <p>Hidangan dengan cita rasa rempah khas kuliner Betawi.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="info-card text-center">
                    <h5 class="judul">🥘 Pilihan Menu</h5>
                    <p>Tersedia pilihan menu makanan dan minuman.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="info-card text-center">
                    <h5 class="judul">❤️ Pelayanan Ramah</h5>
                    <p>Kami ingin memberikan pengalaman makan yang menyenangkan.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="text-center py-4">
        <div class="container">
            <h5>SOTO TANGKAR 369</h5>
            <p class="mb-1">Kuliner Khas Betawi</p>
            <small>@sototangkar369</small>
        </div>  
    </footer>

    <!-- Bootstrap JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>