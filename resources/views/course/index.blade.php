@extends('layouts.app')

@section('content')
    <style>
        .subbab-section {
            margin-top: 2rem;
        }

        .subbab-title {
            font-weight: 700;
            font-size: 1.75rem;
            margin-bottom: 1rem;
            border-bottom: 3px solid #007bff;
            padding-bottom: 0.5rem;
            color: #007bff;
        }

        .course-card {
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

        .course-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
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

    <div class="container subbab-section">
        <h1 class="mb-4">Daftar Materi</h1>
        <div class="mb-4">
            <a href="{{ url('coursetambah') }}" class="btn btn-primary">
                + Tambah Materi
            </a>
        </div>

        @foreach ($subbabs as $subbab)
            <div class="subbab-block mb-5">
                <div class="subbab-title">
                    <a href="{{ route('subbab.show', $subbab->idsubbab) }}" class="text-decoration-none text-primary">
                        {{ $subbab->namasubbab }}
                    </a>
                </div>
                <div class="row g-4">
                    @foreach ($subbab->courses as $course)
                        <div class="col-lg-4 col-md-6 col-sm-12 d-flex">
                            <div class="course-card text-decoration-none w-100">
                                @if ($course->thumbnail)
                                    <img src="{{ asset('storage/' . $course->thumbnail) }}" alt="{{ $course->judul }}">
                                @endif
                                <div class="card-body">
                                    <h5 class="card-title">
                                        <a href="{{ route('course.show', $course->id) }}"
                                            class="text-dark text-decoration-none">
                                            {{ $course->judul }}
                                        </a>
                                    </h5>
                                    <p class="card-text text-truncate">
                                        {{ Str::limit(strip_tags($course->deskripsi), 120) }}
                                    </p>

                                    @if ($course->iduser === Auth::id() && $course->status === 'Menunggu Konfirmasi')
                                        <span class="badge bg-warning text-dark mb-2">Menunggu konfirmasi admin</span>
                                    @endif

                                    @if ($course->iduser === Auth::id())
                                        <form action="{{ url('coursehapus', $course->id) }}" method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus materi ini?');" class="mt-2">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                        </form>
                                    @endif
                                </div>
                            </div>


                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>
@endsection
