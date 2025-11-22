@extends('layouts.app')

@section('content')
    <style>
        .berita-detail-container {
            max-width: 800px;
            margin: 3rem auto;
            padding: 1rem;
            background-color: #ffffff;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        .berita-detail-title {
            font-size: 2.5rem;
            font-weight: 700;
            color: #212529;
            margin-bottom: 0.5rem;
        }

        .berita-detail-date {
            font-size: 0.95rem;
            color: #6c757d;
            margin-bottom: 1.5rem;
        }

        .berita-detail-image {
            width: 100%;
            max-height: 500px;
            object-fit: cover;
            border-radius: 0.5rem;
            margin-bottom: 1.5rem;
        }

        .berita-detail-description {
            font-size: 1.1rem;
            color: #343a40;
            line-height: 1.8;
            text-align: justify;
        }

        .back-link {
            display: inline-block;
            margin-bottom: 2rem;
            color: #007bff;
            text-decoration: none;
        }

        .back-link:hover {
            text-decoration: underline;
        }
    </style>

    <div class="container berita-detail-container">
        <a href="{{ url('berita') }}" class="back-link">&larr; Kembali ke Daftar Berita</a>

        <h1 class="berita-detail-title">{{ $berita->judul }}</h1>
        <div class="berita-detail-date">
            Dipublikasikan pada {{ \Carbon\Carbon::parse($berita->created_at)->translatedFormat('l, d F Y') }}
        </div>

        @if ($berita->foto)
            <img src="{{ asset('uploads/' . $berita->foto) }}" alt="{{ $berita->judul }}" class="berita-detail-image">
        @endif

        <div class="berita-detail-description">
            {!! $berita->deskripsi !!}
        </div>
    </div>
@endsection
