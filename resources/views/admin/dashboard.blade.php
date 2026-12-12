
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Dashboard Admin | Soto Tangkar 369</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background: #f5f5f5;
            font-family: Arial, sans-serif;
        }

        .sidebar {
            width: 250px;
            min-height: 100vh;
            background: #a71919;
            color: white;
            position: fixed;
            top: 0;
            left: 0;
            padding: 25px 15px;
        }

        .brand {
            text-align: center;
            padding-bottom: 25px;
            border-bottom: 1px solid rgba(255,255,255,.2);
        }

        .brand h4 {
            font-weight: bold;
            color: #ffdc73;
        }

        .sidebar a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 13px 15px;
            margin-top: 8px;
            border-radius: 8px;
            transition: .3s;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #ffcc45;
            color: #7d1111;
        }

        .sidebar a i {
            margin-right: 10px;
        }

        .main-content {
            margin-left: 250px;
            padding: 25px;
        }

        .topbar {
            background: white;
            padding: 18px 25px;
            border-radius: 12px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 8px rgba(0,0,0,.05);
            margin-bottom: 25px;
        }

        .welcome {
            background: linear-gradient(120deg, #a71919, #d83b27);
            color: white;
            padding: 30px;
            border-radius: 15px;
            margin-bottom: 25px;
        }

        .welcome h3 {
            color: #ffdc73;
            font-weight: bold;
        }

        .stat-card {
            background: white;
            padding: 22px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,.05);
            height: 100%;
        }

        .stat-card h6 {
            color: #777;
            margin-bottom: 12px;
        }

        .stat-card h3 {
            font-size: 27px;
            font-weight: bold;
            color: #a71919;
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            background: #fff0e8;
            color: #a71919;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            font-size: 23px;
            margin-bottom: 15px;
        }

        .section-title {
            font-weight: bold;
            color: #a71919;
            margin-bottom: 18px;
        }

        .management-card {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 2px 8px rgba(0,0,0,.05);
            height: 100%;
        }

        .management-card i {
            font-size: 35px;
            color: #a71919;
        }

        .management-card h5 {
            margin-top: 15px;
            font-weight: bold;
        }

        .btn-primary-custom {
            background: #a71919;
            color: white;
            border: none;
        }

        .btn-primary-custom:hover {
            background: #811010;
            color: white;
        }

        footer {
            text-align: center;
            color: #888;
            margin-top: 40px;
            padding: 15px;
        }

        @media(max-width: 768px) {
            .sidebar {
                width: 75px;
                padding: 15px 8px;
            }

            .brand h4,
            .sidebar span {
                display: none;
            }

            .sidebar a {
                text-align: center;
                padding: 13px 5px;
            }

            .sidebar a i {
                margin: 0;
                font-size: 20px;
            }

            .main-content {
                margin-left: 75px;
                padding: 15px;
            }
        }
    </style>
</head>

<body>

    <!-- SIDEBAR -->
    <div class="sidebar">

        <div class="brand">
            <h4>SOTO TANGKAR 369</h4>
            <small>ADMIN PANEL</small>
        </div>

        <a href="{{ route('admin.dashboard') }}" class="active">
            <i class="bi bi-speedometer2"></i>
            <span>Dashboard</span>
        </a>

        <a href="{{ route('admin.menus.index') }}">
            <i class="bi bi-egg-fried"></i>
            <span>Data Menu</span>
        </a>
        <a href="{{ route('admin.artikels.index') }}">
             <i class="bi bi-newspaper"></i>
           <span>Artikel / Berita</span>
        </a>


        <a href="{{ route('admin.menus.pdf') }}" target="_blank">
            <i class="bi bi-file-earmark-pdf"></i>
            <span>Laporan PDF</span>
        </a>

        <a href="{{ url('/') }}" target="_blank">
            <i class="bi bi-globe"></i>
            <span>Lihat Website</span>
        </a>

        <hr>

        <form action="{{ route('admin.logout') }}" method="POST">
            @csrf

            <button type="submit"
                class="btn text-white w-100 text-start">
                <i class="bi bi-box-arrow-right"></i>
                <span>Logout</span>
            </button>
        </form>

    </div>


    <!-- MAIN CONTENT -->
    <div class="main-content">

        <!-- TOPBAR -->
        <div class="topbar">

            <div>
                <h5 class="mb-1 fw-bold">Dashboard Admin</h5>
                <small class="text-muted">
                    Sistem Pengelolaan Soto Tangkar 369
                </small>
            </div>

            <div>
                <i class="bi bi-person-circle fs-4 text-danger"></i>
                <span class="ms-2 fw-semibold">
                    {{ session('admin_name', 'Administrator') }}
                </span>
            </div>

        </div>


        <!-- WELCOME -->
        <div class="welcome">

            <h3>Selamat Datang, Admin!</h3>

            <p class="mb-0">
                Selamat datang di halaman administrator
                website Soto Tangkar 369.
                Kelola data menu dan laporan melalui dashboard ini.
            </p>

        </div>


        <!-- STATISTIK -->
        <h5 class="section-title">
            <i class="bi bi-bar-chart-fill"></i>
            Ringkasan Data
        </h5>

        <div class="row g-4 mb-4">

            <div class="col-md-6 col-xl-3">
                <div class="stat-card">

                    <div class="stat-icon">
                        <i class="bi bi-egg-fried"></i>
                    </div>

                    <h6>Total Menu</h6>

                    <h3>{{ $totalMenu ?? 0 }}</h3>

                    <small class="text-muted">
                        Seluruh data menu
                    </small>

                </div>
            </div>


            <div class="col-md-6 col-xl-3">
                <div class="stat-card">

                    <div class="stat-icon">
                        <i class="bi bi-check-circle"></i>
                    </div>

                    <h6>Menu Tersedia</h6>

                    <h3>{{ $totalTersedia ?? 0 }}</h3>

                    <small class="text-muted">
                        Menu siap dipesan
                    </small>

                </div>
            </div>


            <div class="col-md-6 col-xl-3">
                <div class="stat-card">

                    <div class="stat-icon">
                        <i class="bi bi-x-circle"></i>
                    </div>

                    <h6>Menu Habis</h6>

                    <h3>{{ $totalHabis ?? 0 }}</h3>

                    <small class="text-muted">
                        Menu tidak tersedia
                    </small>

                </div>
            </div>


            <div class="col-md-6 col-xl-3">
                <div class="stat-card">

                    <div class="stat-icon">
                        <i class="bi bi-images"></i>
                    </div>

                    <h6>Total Foto Menu</h6>

                    <h3>{{ $totalFoto ?? 0 }}</h3>

                    <small class="text-muted">
                        Foto tersimpan
                    </small>

                </div>
            </div>

        </div>


        <!-- PENGELOLAAN -->
        <h5 class="section-title">
            <i class="bi bi-grid-fill"></i>
            Pengelolaan Sistem
        </h5>

        <div class="row g-4">

            <div class="col-md-6 col-xl-4">
                <div class="management-card">

                    <i class="bi bi-egg-fried"></i>

                    <h5>Kelola Menu</h5>

                    <p class="text-muted">
                        Tambah, lihat, ubah, dan hapus data menu restoran.
                    </p>

                    <a href="{{ route('admin.menus.index') }}"
                        class="btn btn-primary-custom">
                        Kelola Menu
                    </a>

                </div>
            </div>


            <div class="col-md-6 col-xl-4">
                <div class="management-card">

                    <i class="bi bi-file-earmark-pdf"></i>

                    <h5>Laporan Menu</h5>

                    <p class="text-muted">
                        Lihat dan cetak laporan data menu dalam format PDF.
                    </p>

                    <a href="{{ route('admin.menus.pdf') }}"
                        target="_blank"
                        class="btn btn-danger">
                        Lihat Laporan
                    </a>

                </div>
            </div>


            <div class="col-md-6 col-xl-4">
                <div class="management-card">

                    <i class="bi bi-globe"></i>

                    <h5>Website Utama</h5>

                    <p class="text-muted">
                        Lihat tampilan website Company Profile Soto Tangkar 369.
                    </p>

                    <a href="{{ url('/') }}"
                        target="_blank"
                        class="btn btn-warning">
                        Buka Website
                    </a>

                </div>
            </div>

        </div>


        <!-- FOOTER -->
        <footer>
            <p class="mb-0">
                &copy; {{ date('Y') }} Soto Tangkar 369.
                Admin Dashboard.
            </p>
        </footer>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
