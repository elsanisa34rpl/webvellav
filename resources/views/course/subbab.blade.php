@extends('layouts.app')

@section('content')
<style>
    .subbab-detail-section {
        margin-top: 2rem;
    }
    .subbab-title {
        font-weight: 700;
        font-size: 2rem;
        margin-bottom: 1.5rem;
        color: #007bff;
        border-bottom: 3px solid #007bff;
        padding-bottom: 0.5rem;
    }
    .course-card {
        cursor: pointer;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        border-radius: 0.5rem;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        background-color: #fff;
        height: 100%;
        display: flex;
        flex-direction: column;
    }
    .course-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.15);
        text-decoration: none;
    }
    .course-card img {
        width: 100%;
        height: 180px;
        object-fit: cover;
        border-bottom: 1px solid #dee2e6;
    }
    .course-card .card-body {
        padding: 1rem;
        flex-grow: 1;
        display: flex;
        flex-direction: column;
    }
    .course-card .card-title {
        font-size: 1.25rem;
        font-weight: 600;
        margin-bottom: 0.5rem;
        color: #343a40;
        flex-grow: 0;
    }
    .course-card .card-text {
        font-size: 0.95rem;
        color: #6c757d;
        flex-grow: 1;
    }
    @media (max-width: 576px) {
        .course-card img {
            height: 140px;
        }
    }
</style>

<div class="container subbab-detail-section">
    <h1 class="subbab-title">{{ $subbab->namasubbab }}</h1>
    <div class="row g-4">
        @foreach($subbab->courses as $course)
            <div class="col-lg-4 col-md-6 col-sm-12 d-flex">
                <a href="{{ route('course.show', $course->id) }}" class="course-card text-decoration-none">
                    @if($course->thumbnail)
                        <img src="{{ asset('storage/' . $course->thumbnail) }}" alt="{{ $course->judul }}">
                    @endif
                    <div class="card-body">
                        <h5 class="card-title">{{ $course->judul }}</h5>
                        <p class="card-text text-truncate">{{ Str::limit(strip_tags($course->deskripsi), 120) }}</p>
                    </div>
                </a>
            </div>
        @endforeach
    </div>
</div>
@endsection
