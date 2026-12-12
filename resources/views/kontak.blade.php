<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kontak - Soto Tangkar 369</title>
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

    .contact-box {
        background: white;
        padding: 30px;
        border-radius: 15px;
        border: 1px solid #FFD600;
    }

    h1 {
        color: #D71920;
    }
</style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="/">Soto Tangkar 369</a>
        <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="nav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="/">Beranda</a></li>
                <li class="nav-item"><a class="nav-link" href="/profil">Profil</a></li>
                <li class="nav-item"><a class="nav-link" href="/tentang">Tentang Kami</a></li>
                <li class="nav-item"><a class="nav-link" href="/menu">Menu</a></li>
                <li class="nav-item"><a class="nav-link" href="/cabang">Cabang Kami</a></li>
                <li class="nav-item"><a class="nav-link active" href="/kontak">Kontak</a></li>
            </ul>
        </div>
    </div>
</nav>

<div class="container py-5">
    <h1 class="text-center fw-bold mb-2">Hubungi Kami</h1>
    <p class="text-center mb-5">Kami senang menerima pertanyaan dan masukan dari Anda.</p>

    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="contact-box shadow-sm">
                <h4 class="mb-4">Informasi Kontak</h4>

                <p><strong>Nama usaha:</strong> Soto Tangkar 369</p>
                <p><strong>Alamat:</strong> Jl. Tanah Abang IV No.48 2, RT.2/RW.4, Petojo Sel., Kecamatan Gambir, Kota Jakarta Pusat, Daerah Khusus Ibukota Jakarta 10160</p>
                <p><strong>Telepon/WhatsApp:</strong> 085819625751 </p>
                <p><strong>Jam operasional:</strong> 10.00 - habis </p>

                <hr>

                <h5>Kirim Pesan</h5>
                <form>
                    <div class="mb-3">
                        <label class="form-label">Nama</label>
                        <input type="text" class="form-control" placeholder="Masukkan nama Anda">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" placeholder="Masukkan email Anda">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Pesan</label>
                        <textarea class="form-control" rows="4" placeholder="Tulis pesan Anda"></textarea>
                    </div>

                    <button type="button" class="btn btn-dark"
                            onclick="alert('Form ini masih berupa tampilan contoh dan belum mengirim pesan.')">
                        Kirim Pesan
                    </button>
                </form>
            </div>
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