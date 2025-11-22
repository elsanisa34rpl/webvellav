<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@500&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
        }

        .login-container {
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

        .card-login {
            background: #022c43;
            color: white;
            box-shadow: 0 0 30px rgba(0, 255, 255, 0.2);
            border-radius: 20px;
        }

        .btn-google:hover {
            background-color: #eee;
        }
    </style>
</head>

<body>
    <div class="container-fluid login-container p-0 d-flex justify-content-center align-items-center">
        <div class="col-md-6 col-lg-4">
            <div class="card card-login p-4">
                <!-- Logo -->
                <div class="text-center mb-4">
                    <div class="rounded-circle mx-auto brand-box">
                        <h2 class="mb-0 brand-title">
                            {{-- <i class="fas fa-microchip me-2"></i> --}}
                            Login
                            <span style="font-size: 0.5em; display: block; text-transform: uppercase;"></span>
                        </h2>
                    </div>
                </div>

                <form method="POST" action="{{ url('loginuser') }}">
                    @csrf

                    <!-- Email -->
                    <div class="mb-3">
                        <label for="email" class="form-label text-white">E-Mail</label>
                        <input id="email" type="email" class="form-control @error('email') is-invalid @enderror"
                            name="email" value="{{ old('email') }}" required autofocus
                            placeholder="Masukkan alamat email Anda">
                        @error('email')
                            <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                        @enderror
                    </div>

                    <!-- Password -->
                    <div class="mb-3">
                        <label for="password" class="form-label text-white">Password</label>
                        <input id="password" type="password"
                            class="form-control @error('password') is-invalid @enderror" name="password" required
                            placeholder="Masukkan password Anda">
                        @error('password')
                            <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                        @enderror
                    </div>

                    <!-- Register -->
                    <div class="mb-3 text-white">
                        Belum punya akun?
                        <a href="{{ route('register') }}" class="text-warning fw-bold text-decoration-none">Daftar</a>
                    </div>

                    <!-- Submit -->
                    <div class="d-grid gap-2 mb-3">
                        <button type="submit" class="btn btn-success" style="background-color: #4CD964; border: none;">
                            Masuk
                        </button>
                    </div>

                    <!-- Google -->
                    {{-- <div class="d-grid">
                        <a href="{{ route('auth.google') }}"
                            class="btn btn-light d-flex align-items-center justify-content-center gap-2 btn-google">
                            <img src="{{ asset('images/google.webp') }}" alt="Google" style="height: 24px;">
                            Masuk dengan Google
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
