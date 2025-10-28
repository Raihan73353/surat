<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Sistem Surat</title>

    <!-- AdminLTE & FontAwesome -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        body {
            background: linear-gradient(135deg, #1e3c72, #2a5298);
            height: 100vh;
        }
        .login-box {
            width: 380px;
        }
        .login-logo a {
            font-size: 1.8rem;
            color: #fff !important;
            font-weight: 600;
            letter-spacing: 0.5px;
        }
        .login-card-body {
            border-radius: 10px;
            padding: 2rem 1.5rem;
            background: #ffffff;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
        }
        .input-group-text {
            border-radius: 0 5px 5px 0;
        }
        .btn-primary {
            border-radius: 5px;
            background-color: #2a5298;
            border: none;
        }
        .btn-primary:hover {
            background-color: #1e3c72;
        }
        .alert {
            font-size: 0.9rem;
            padding: 0.5rem;
        }
        .footer-text {
            font-size: 0.8rem;
            color: #6c757d;
        }
    </style>
</head>
<body class="hold-transition d-flex justify-content-center align-items-center">

<div class="login-box">
    <div class="login-logo mb-3">
        <a href="#">
            <i class="fas fa-envelope-open-text"></i> Sistem <b>Surat</b>
        </a>
    </div>

    <div class="card rounded shadow-lg border-0">
        <div class="login-card-body">
            <p class="login-box-msg text-muted mb-4">Masuk untuk mengelola surat</p>

            {{-- Notifikasi --}}
            @if (session('error'))
                <div class="alert alert-danger text-center">{{ session('error') }}</div>
            @endif
            @if (session('success'))
                <div class="alert alert-success text-center">{{ session('success') }}</div>
            @endif

            {{-- Form Login --}}
            <form action="{{ route('login.post') }}" method="POST">
                @csrf
                <div class="input-group mb-3">
                    <input type="email" name="email" class="form-control" placeholder="Email" required autofocus>
                    <div class="input-group-append">
                        <div class="input-group-text bg-primary text-white">
                            <i class="fas fa-user"></i>
                        </div>
                    </div>
                </div>

                <div class="input-group mb-4">
                    <input type="password" name="password" class="form-control" placeholder="Password" required>
                    <div class="input-group-append">
                        <div class="input-group-text bg-primary text-white">
                            <i class="fas fa-lock"></i>
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary btn-block py-2 mb-2">
                    <i class="fas fa-sign-in-alt"></i> Masuk
                </button>
            </form>

            <hr class="my-3">

            <p class="text-center footer-text mb-0">
                &copy; {{ date('Y') }} <strong>Sistem Surat</strong> <br>
                <span class="text-secondary">Dibangun dengan AdminLTE</span>
            </p>
        </div>
    </div>
</div>

<!-- Script -->
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/plugins/jquery/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>

</body>
</html>
