<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Login Admin | Soto Tangkar 369</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #FFFBE6;
            font-family: Arial, sans-serif;
        }

        .login-card {
            background: white;
            border-radius: 15px;
            padding: 35px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }

        .judul {
            color: #D71920;
            font-weight: bold;
        }

        .btn-login {
            background: #D71920;
            color: white;
            font-weight: bold;
        }

        .btn-login:hover {
            background: #B51219;
            color: #FFD600;
        }
    </style>
</head>

<body>

<div class="container">
    <div class="row justify-content-center align-items-center"
         style="min-height: 100vh;">

        <div class="col-md-5">
            <div class="login-card">

                <h3 class="judul text-center">
                    SOTO TANGKAR 369
                </h3>

                <h5 class="text-center mb-4">
                    Login Administrator
                </h5>

                @if ($errors->any())
                    <div class="alert alert-danger">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form action="{{ route('admin.login.process') }}"
                      method="POST">

                    @csrf

                    <div class="mb-3">
                        <label>Email</label>
                        <input type="email"
                               name="email"
                               class="form-control"
                               value="{{ old('email') }}"
                               required>
                    </div>

                    <div class="mb-3">
                        <label>Password</label>
                        <input type="password"
                               name="password"
                               class="form-control"
                               required>
                    </div>

                    <button type="submit"
                            class="btn btn-login w-100">
                        LOGIN
                    </button>

                    <a href="/"
                       class="btn btn-outline-secondary w-100 mt-3">
                        Kembali ke Beranda
                    </a>
                    <div class="text-center mt-3">
                    <small class="text-muted">
                        <strong>Akun Demo Admin</strong><br>
                            Email: admin@sototangkar369.com<br>
                            Password: Admin12345
                           </small>
                    </div>
                </form>
            </div>
        </div>

    </div>
</div>

</body>
</html>