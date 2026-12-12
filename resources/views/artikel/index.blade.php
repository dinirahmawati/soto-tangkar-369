
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Artikel dan Berita | Soto Tangkar 369</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f8f8f8;
            font-family: Arial, sans-serif;
        }

        .header {
            background: #a71919;
            color: white;
            padding: 45px 20px;
            text-align: center;
        }

        .artikel-card {
            border: none;
            border-radius: 12px;
            overflow: hidden;
            height: 100%;
            box-shadow: 0 3px 12px rgba(0,0,0,.08);
        }

        .artikel-card img {
            width: 100%;
            height: 210px;
            object-fit: cover;
        }

        .artikel-card .card-body {
            padding: 20px;
        }

        .btn-baca {
            background: #a71919;
            color: white;
        }

        .btn-baca:hover {
            background: #811010;
            color: white;
        }
    </style>
</head>

<body>

<div class="header">
    <h1>Artikel & Berita</h1>
    <p>Informasi dan cerita seputar Soto Tangkar 369</p>
</div>

<div class="container py-5">

    <div class="mb-4">
        <a href="{{ url('/') }}" class="btn btn-outline-danger">
            Kembali ke Beranda
        </a>
    </div>

    <div class="row g-4">

        @forelse($artikels as $artikel)

            <div class="col-md-6 col-lg-4">
                <div class="card artikel-card">

                    @if($artikel->gambar)
                        <img src="{{ asset($artikel->gambar) }}"
                             alt="{{ $artikel->judul }}">
                    @else
                        <div class="bg-secondary text-white d-flex align-items-center justify-content-center"
                             style="height:210px">
                            Tidak ada gambar
                        </div>
                    @endif

                    <div class="card-body">

                        <small class="text-muted">
                            {{ $artikel->tanggal }}
                        </small>

                        <h5 class="fw-bold mt-2">
                            {{ $artikel->judul }}
                        </h5>

                        <p class="text-muted">
                            {{ \Illuminate\Support\Str::limit(strip_tags($artikel->isi), 120) }}
                        </p>

                        <a href="{{ route('artikel.show', $artikel->slug) }}"
                           class="btn btn-baca">
                            Baca Selengkapnya
                        </a>

                    </div>
                </div>
            </div>

        @empty

            <div class="col-12 text-center py-5">
                <h5>Belum ada artikel.</h5>
                <p class="text-muted">
                    Artikel akan ditampilkan di halaman ini.
                </p>
            </div>

        @endforelse

    </div>

</div>

</body>
</html>
