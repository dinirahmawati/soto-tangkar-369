
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title') | Soto Tangkar 369</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background: #f5f6fa;
            font-family: Arial, sans-serif;
        }

        .sidebar {
            min-height: 100vh;
            background: #a9141b;
            color: white;
            padding: 25px 15px;
        }

        .brand {
            font-size: 20px;
            font-weight: bold;
            text-align: center;
            padding-bottom: 25px;
            border-bottom: 1px solid rgba(255,255,255,.2);
        }

        .sidebar a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 13px;
            border-radius: 8px;
            margin-bottom: 8px;
        }

        .sidebar a:hover {
            background: #f5c400;
            color: #222;
        }

        .main-content {
            padding: 30px;
        }

        .topbar {
            background: white;
            padding: 18px 25px;
            border-radius: 12px;
            margin-bottom: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,.05);
        }

        @media(max-width:767px) {
            .sidebar {
                min-height: auto;
            }

            .main-content {
                padding: 18px;
            }
        }
    </style>
</head>

<body>

<div class="container-fluid">
    <div class="row">

        <div class="col-md-3 col-lg-2 sidebar">

            <div class="brand">
                <i class="bi bi-shop"></i>
                <br>
                SOTO TANGKAR 369
                <small class="d-block mt-2 fw-normal">ADMIN PANEL</small>
            </div>

            <div class="mt-4">

                <a href="{{ route('admin.dashboard') }}">
                    <i class="bi bi-speedometer2 me-2"></i>
                    Dashboard
                </a>

                <a href="{{ route('admin.menus.index') }}">
                    <i class="bi bi-egg-fried me-2"></i>
                    Data Menu
                </a>

                <a href="{{ route('admin.artikels.index') }}">
                   <i class="bi bi-newspaper"></i>
                    Artikel / Berita
                </a>

                <a href="/">
                    <i class="bi bi-house-door me-2"></i>
                    Lihat Website
                </a>

            </div>

            <hr class="border-light">

            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf

                <button type="submit" class="btn btn-warning w-100 fw-bold">
                    <i class="bi bi-box-arrow-right me-2"></i>
                    Logout
                </button>
            </form>

        </div>

        <div class="col-md-9 col-lg-10 main-content">

            <div class="topbar d-flex justify-content-between align-items-center">
                <h4 class="fw-bold mb-0">@yield('title')</h4>

                <span class="badge bg-danger p-2">
                    <i class="bi bi-person-circle me-1"></i>
                    {{ session('admin_name') }}
                </span>
            </div>

            @yield('content')

        </div>

    </div>
</div>

</body>
</html>
