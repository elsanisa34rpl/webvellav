@extends('layouts.app') {{-- Use main layout --}}

@section('content')
    <style>
        .hero-section {
            background-image: url('{{ asset('images/bag.jpg') }}');
            background-size: cover;
            background-position: center;
            height: 50vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            color: white;
            text-align: center;
        }

        .subbab-section {
            margin-top: 2rem;
        }

        .subbab-title {
            font-weight: bold;
            font-size: 1.5rem;
            margin-bottom: 1rem;
        }

        .course-card {
            cursor: pointer;
            transition: transform 0.2s ease-in-out;
        }

        .course-card:hover {
            transform: scale(1.05);
        }
    </style>

    <!-- Hero Section -->
    <div class="bg-primary text-white py-5">
        <div class="hero-section">
            <h1 class="fw-bold">BELAJAR <span style="color:#00f2ff">TEKNOLOGI INFORMASI</span></h1>
            <p>Platform edukatif untuk meningkatkan pemahaman dan keterampilan di bidang teknologi informasi</p>
        </div>
    </div>

    <!-- Feature Section -->
    <div class="bg-light py-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body text-center">
                            <i class="fas fa-laptop-code fa-3x text-primary mb-3"></i>
                            <h4>Materi Pemrograman</h4>
                            <p>Pelajari dasar hingga lanjutan pemrograman web, aplikasi, dan sistem</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body text-center">
                            <i class="fas fa-network-wired fa-3x text-primary mb-3"></i>
                            <h4>Simulasi & Kuis Interaktif</h4>
                            <p>Uji pemahaman Anda dengan kuis, studi kasus, dan latihan praktis dunia IT</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body text-center">
                            <i class="fas fa-users fa-3x text-primary mb-3"></i>
                            <h4>Komunitas Belajar</h4>
                            <p>Bergabung dengan sesama pelajar dan profesional IT untuk berbagi dan berdiskusi</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('footer')
@endsection
