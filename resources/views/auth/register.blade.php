<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
        }

        .register-container {
            background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)),
                url('{{ asset('images/tech-background.jpg') }}') no-repeat center center;
            background-size: cover;
            min-height: 100vh;
        }

        .brand-box {
            background: #006040;
            width: 200px;
            height: 80px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .brand-title {
            font-family: 'Orbitron', sans-serif;
            color: #00ffff;
            text-shadow: 0 0 5px #00ffff;
        }

        .card-register {
            background: #022c43;
            color: white;
            box-shadow: 0 0 30px rgba(0, 255, 255, 0.2);
            border-radius: 20px;
        }

        .form-label {
            color: #00ffff;
        }

        .form-control {
            background-color: #011f30;
            border: 1px solid #00ffff;
            color: white;
        }

        .form-control:focus {
            background-color: #011f30;
            color: white;
            border-color: #00ffff;
            box-shadow: 0 0 10px #00ffff;
        }

        .btn-google:hover {
            background-color: #eee;
        }
    </style>
</head>

<body>
    <div class="container-fluid register-container p-0 d-flex justify-content-center align-items-center">
        <div class="col-md-6 col-lg-4">
            <div class="card card-register p-4">
                <!-- Logo -->
                <div class="text-center mb-4">
                    <div class="rounded-circle mx-auto brand-box">
                        <h2 class="mb-0 brand-title">
                            Daftar
                            <span style="font-size: 0.5em; display: block; text-transform: uppercase;"></span>
                        </h2>
                    </div>
                </div>

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    <!-- Nama Lengkap -->
                    <div class="mb-3">
                        <label for="name" class="form-label">Nama Lengkap</label>
                        <input id="name" type="text" class="form-control" name="name"
                            value="{{ old('name') }}" required autocomplete="name" autofocus
                            placeholder="Masukkan Nama Lengkap">
                    </div>

                    <!-- Email -->
                    <div class="mb-3">
                        <label for="email" class="form-label">E-Mail</label>
                        <input id="email" type="email" class="form-control" name="email"
                            value="{{ old('email') }}" required autocomplete="email" placeholder="Masukkan E-mail">
                    </div>

                    <!-- Password -->
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input id="password" type="password" class="form-control" name="password" required
                            autocomplete="new-password" placeholder="Masukkan Password">
                    </div>

                    <!-- Konfirmasi Password -->
                    <div class="mb-3">
                        <label for="password-confirm" class="form-label">Konfirmasi Password</label>
                        <input id="password-confirm" type="password" class="form-control" name="password_confirmation"
                            required autocomplete="new-password" placeholder="Konfirmasi Password">
                    </div>

                    <!-- Login Link -->
                    <div class="mb-3 text-white">
                        Sudah punya akun? <a href="{{ route('login') }}"
                            class="text-warning fw-bold text-decoration-none">Login</a> di sini
                    </div>

                    <!-- Submit Button -->
                    <div class="d-grid gap-2 mb-4">
                        <button type="submit" class="btn btn-success" style="background-color: #4CD964; border: none;">
                            Daftar
                        </button>
                    </div>

                    <!-- Google Register/Login (Optional) -->
                    {{-- <div class="d-grid">
                        <a href="{{ route('auth.google') }}"
                            class="btn btn-light d-flex align-items-center justify-content-center gap-2 btn-google">
                            <img src="{{ asset('images/google.webp') }}" alt="Google" style="height: 24px;">
                            Daftar dengan Google
                        </a>
                    </div> --}}
                </form>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
