<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Informasi Pembelajaran IT</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.8.0/styles/default.min.css">
    <!-- Bootstrap Icons CDN -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">


    <style>
        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .main-content {
            flex: 1;
            /* This makes sure the main content takes the remaining space */
        }

        .nav-link {
            font-weight: 500;
        }

        .btn-create {
            background-color: #ffc107;
            color: #000;
            font-weight: bold;
        }

        .web-logo {
            height: 40px;
        }
    </style>
</head>

<body>
    {{-- Navbar --}}
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary sticky-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="/">
                <img src="{{ asset('images/laravel.png') }}" alt="Web" class="web-logo me-2">

            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarWeb">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarWeb">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                    <li class="nav-item"><a class="nav-link" href="/">Home</a></li>
                    {{-- <li class="nav-item"><a class="nav-link" href="/berita">Berita</a></li> --}}
                    <li class="nav-item"><a class="nav-link" href="/video">Video</a></li>
                    <li class="nav-item"><a class="nav-link" href="/course">Materi</a></li>
                    {{-- <li class="nav-item"><a class="nav-link" href="/about-us">About Us</a></li> --}}
                    <li class="nav-item"><a class="nav-link" href="/quizzes">Kuis</a></li>
                    <li class="nav-item"><a class="nav-link" href="/forum">Forum</a></li>
                    {{-- <li class="nav-item"><a class="nav-link" href="/online-compiler">Compiler</a></li> --}}
                    {{-- <li class="nav-item"><a class="btn btn-create me-2" href="{{ route('postingan.index') }}">Create Post</a></li> --}}

                    @guest
                        <li class="nav-item"><a class="btn btn-outline-light me-2" href="{{ route('login') }}">Log In</a>
                        </li>
                        <li class="nav-item"><a class="btn btn-light" href="{{ route('register') }}">Sign Up</a></li>
                    @else
                        <li class="nav-item dropdown">
                            <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button"
                                data-bs-toggle="dropdown">
                                {{ Auth::user()->name }}
                            </a>

                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <a class="dropdown-item" href="{{ url('profile') }} ">
                                        Profile
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="{{ route('logout') }} "
                                        onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                        Logout
                                    </a>
                                </li>
                            </ul>

                            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                @csrf
                            </form>
                        </li>
                    @endguest
                </ul>
            </div>
        </div>
    </nav>

    {{-- Konten Halaman --}}
    <main class="main-content">
        @yield('content')
    </main>

    {{-- Footer opsional --}}
    <footer class="bg-dark text-white pt-5 pb-4">
        <div class="container">
            <div class="row">

            </div>

            <!-- Copyright Section -->
            <div class="pt-4 mt-4 border-top border-secondary">
                <div class="row align-items-center">
                    <div class="col-md-6 text-center text-md-start">
                        <p class="mb-md-0">&copy; {{ date('Y') }} sistem informasi pembelajaran IT. All rights
                            reserved.
                        </p>
                    </div>
                    <div class="col-md-6">
                        <ul class="list-inline text-center text-md-end mb-0">
                            <li class="list-inline-item"><a href="/terms"
                                    class="text-white text-decoration-none small">Terms of Service</a></li>
                            <li class="list-inline-item ms-3"><a href="/privacy"
                                    class="text-white text-decoration-none small">Privacy Policy</a></li>
                            <li class="list-inline-item ms-3"><a href="/faq"
                                    class="text-white text-decoration-none small">FAQ</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </footer>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.8.0/highlight.min.js"></script>
    <script>
        hljs.highlightAll();
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
