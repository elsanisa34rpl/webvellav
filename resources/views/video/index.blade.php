@extends('layouts.app')

@section('content')
    <style>
        .video-container {
            padding: 2rem 0;
        }

        .video-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 1.5rem;
        }

        .video-card {
            background: #fff;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            transition: transform 0.2s;
            text-decoration: none;
            color: inherit;
        }

        .video-card:hover {
            transform: translateY(-5px);
        }

        .video-thumbnail {
            width: 100%;
            height: 180px;
            object-fit: cover;
        }

        .video-content {
            padding: 1rem;
        }

        .video-title {
            font-size: 1.1rem;
            font-weight: bold;
            margin-bottom: 0.5rem;
        }

        .video-date {
            font-size: 0.85rem;
            color: #6c757d;
        }
    </style>

    <div class="container video-container">
        <h1 class="mb-4">Daftar Video</h1>

        <div class="video-grid">
            @foreach ($videos as $video)
                <a href="{{ url('videodetail/' . $video->idvideo) }}" class="video-card">


                    <div class="video-content">
                        <div class="video-title">{{ $video->judul }}</div>
                        <div class="video-date">
                            {{ \Carbon\Carbon::parse($video->created_at)->translatedFormat('d F Y') }}
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
@endsection
