@extends('layouts.app')

@section('content')
    <div class="container py-5">
        <h2 class="mb-4">Forum Diskusi</h2>
        <div class="row g-4">
            <a href="{{ url('forumtambah') }}" class="btn btn-primary mb-3">+ Tambah Forum</a>

            @forelse ($forum as $item)
                <div class="col-md-4">
                    <a href="{{ url('forumdetail', $item->idforum) }}" class="text-decoration-none">
                        <div class="card h-100 shadow-sm">
                            @if ($item->foto)
                                <img src="{{ asset('uploads/' . $item->foto) }}" class="card-img-top" alt="Foto Forum">
                            @endif
                            <div class="card-body">
                                <h5 class="card-title">{{ $item->judul }}</h5>
                                <p class="card-text text-muted">{{ Str::limit(strip_tags($item->deskripsi), 100) }}</p>
                            </div>
                            <div class="card-footer small text-muted">
                                {{ $item->created_at->diffForHumans() }} - {{ $item->comment->count() }} Komentar
                            </div>
                        </div>
                    </a>
                </div>
            @empty
                <div class="col-12">
                    <p>Tidak ada diskusi forum saat ini.</p>
                </div>
            @endforelse
        </div>
    </div>
@endsection
