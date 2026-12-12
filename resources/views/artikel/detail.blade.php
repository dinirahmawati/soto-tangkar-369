
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $artikel->judul }} | Soto Tangkar 369</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f8f8f8;
            font-family: Arial, sans-serif;
        }

        .artikel-detail {
            background: white;
            padding: 30px;
            border-radius: 12px;
        }

        .artikel-detail img {
            width: 100%;
            max-height: 400px;
            object-fit: cover;
            border-radius: 10px;
        }
    </style>
</head>

<body>

<div class="container py-5">

    <a href="{{ route('artikel.index') }}"
       class="btn btn-outline-danger mb-4">
        Kembali ke Artikel
    </a>

    <div class="artikel-detail">

        <h1 class="fw-bold">{{ $artikel->judul }}</h1>

        <p class="text-muted">
            {{ $artikel->tanggal }}
        </p>

        @if($artikel->gambar)
            <img src="{{ asset($artikel->gambar) }}"
                 alt="{{ $artikel->judul }}"
                 class="mb-4">
        @endif

        <div style="line-height: 1.8; white-space: pre-line;">
            {{ $artikel->isi }}
        </div>

    </div>

</div>

</body>
</html>
