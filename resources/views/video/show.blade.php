@extends('layouts.app')

@section('content')
    <style>
        .video-detail-container {
            margin-top: 2rem;
        }

        .video-detail-title {
            font-size: 2rem;
            font-weight: bold;
            color: #007bff;
            margin-bottom: 1rem;
        }

        .video-embed {
            width: 100%;
            height: 450px;
            border-radius: 0.5rem;
            margin-bottom: 1.5rem;
            background: #000;
        }

        .video-detail-description {
            font-size: 1rem;
            color: #343a40;
            line-height: 1.7;
        }

        .video-upload-date {
            font-size: 0.9rem;
            color: #6c757d;
            margin-bottom: 1rem;
        }

        .back-link {
            display: inline-block;
            margin-bottom: 1.5rem;
            color: #007bff;
            text-decoration: none;
        }

        .back-link:hover {
            text-decoration: underline;
        }
    </style>

    <div class="container video-detail-container">
        <a href="{{ url('video') }}" class="back-link">&larr; Kembali ke daftar video</a>
        <h1 class="video-detail-title">{{ $video->judul }}</h1>

        <div class="video-upload-date">
            Diunggah pada {{ \Carbon\Carbon::parse($video->created_at)->translatedFormat('d F Y') }}
        </div>

        @if ($video->video)
            <div class="video-embed">
                <video controls width="100%" height="100%" style="border-radius: 10px;">
                    <source src="{{ asset('uploads/' . $video->video) }}" type="video/mp4">
                    Browser Anda tidak mendukung tag video.
                </video>
            </div>
        @endif

        <div class="video-detail-description">
            {!! $video->deskripsi !!}
        </div>
    </div>
@endsection
