<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Profil - Soto Tangkar 369</title>

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css">

    <style>
    body {
        background-color: #FFFBE6;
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
    .profil-box {
        background-color: white;
        padding: 35px;
        border-radius: 15px;
        border: 1px solid #FFD600;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    }

    .judul {
        color: #D71920;
        font-weight: bold;
    }

    footer {
        background-color: #D71920;
        color: white;
        padding: 18px;
        margin-top: 50px;
    }
</style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="/">Soto Tangkar 369</a>

        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse" data-bs-target="#navbarMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMenu">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="/">Beranda</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" href="/profil">Profil</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/tentang">Tentang Kami</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/menu">Menu</a>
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
    <div class="profil-box">
        <h1 class="judul text-center mb-4">Profil Soto Tangkar 369</h1>

        <p>
            Selamat datang di Soto Tangkar 369, tempat untuk menikmati
            hidangan soto tangkar dengan cita rasa khas Indonesia.
        </p>

        <p>
            Website ini dibuat untuk memperkenalkan Soto Tangkar 369,
            menampilkan pilihan menu, serta memudahkan pengunjung
            memperoleh informasi mengenai hidangan yang tersedia.
        </p>

        <h4 class="judul mt-4">Visi</h4>
        <p>
            Menjadi pilihan kuliner yang dikenal karena cita rasa
            dan pelayanan yang baik.
        </p>

        <h4 class="judul mt-4">Misi</h4>
        <ul>
            <li>Menyajikan hidangan yang berkualitas.</li>
            <li>Memberikan pelayanan yang ramah.</li>
            <li>Memperkenalkan kuliner Indonesia kepada masyarakat.</li>
        </ul>

        <div class="text-center mt-4">
            <a href="/menu" class="btn btn-dark">Lihat Menu</a>
            <a href="/" class="btn btn-outline-secondary">Kembali ke Beranda</a>
        </div>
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