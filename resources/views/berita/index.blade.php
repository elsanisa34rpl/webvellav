@extends('layouts.app')

@section('content')
    <style>
        .berita-section {
            margin-top: 2rem;
        }

        .berita-title {
            font-weight: 700;
            font-size: 1.75rem;
            margin-bottom: 1rem;
            border-bottom: 3px solid #007bff;
            padding-bottom: 0.5rem;
            color: #007bff;
        }

        .berita-card {
            cursor: pointer;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border-radius: 0.5rem;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            background-color: #fff;
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        .berita-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
            text-decoration: none;
        }

        .berita-card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-bottom: 1px solid #dee2e6;
        }

        .berita-card .card-body {
            padding: 1rem;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            min-height: 180px;
        }

        .berita-card .card-title {
            font-size: 1.25rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: #343a40;
        }

        .berita-card .card-text {
            font-size: 0.95rem;
            color: #6c757d;
            flex-grow: 1;
        }

        @media (max-width: 576px) {
            .berita-card img {
                height: 150px;
            }
        }
    </style>

    <div class="container berita-section">
        <h1 class="mb-4">Berita Terbaru</h1>
        <div class="row g-4">
            @forelse ($berita as $item)
                <div class="col-lg-4 col-md-6 col-sm-12 d-flex">
                    <a href="{{ url('beritadetail', $item->idberita) }}" class="berita-card text-decoration-none w-100">
                        @if ($item->foto)
                            <img src="{{ asset('uploads/' . $item->foto) }}" alt="{{ $item->judul }}">
                        @endif
                        <div class="card-body">
                            <h5 class="card-title">{{ $item->judul }}</h5>
                            <p class="card-text">{{ Str::limit(strip_tags($item->deskripsi), 100) }}</p>
                        </div>
                    </a>
                </div>
            @empty
                <div class="col-12">
                    <p>Tidak ada berita saat ini.</p>
                </div>
            @endforelse
        </div>
    </div>
@endsection
