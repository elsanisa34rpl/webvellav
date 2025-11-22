@extends('layouts.app')

@section('content')
    <div class="container py-4">
        {{-- Header Section --}}
        <div class="row mb-4">
            <div class="col-12">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb bg-transparent p-0">
                        <li class="breadcrumb-item"><a href="{{ url('/forum') }}" class="text-decoration-none">Forum</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Detail Diskusi</li>
                    </ol>
                </nav>
            </div>
        </div>

        {{-- Main Forum Card --}}
        <div class="row justify-content-center mb-5">
            <div class="col-lg-10">
                <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                    @if ($forum->foto)
                        <div class="position-relative">
                            <img src="{{ asset('uploads/' . $forum->foto) }}" class="card-img-top" alt="Foto Forum"
                                style="height: 300px; object-fit: cover;">
                            <div class="position-absolute top-0 start-0 w-100 h-100 bg-dark bg-opacity-25"></div>
                        </div>
                    @endif

                    <div class="card-body p-4 p-md-5">
                        <div class="row">
                            <div class="col-12">
                                <h1 class="card-title display-6 fw-bold text-dark mb-3">{{ $forum->judul }}</h1>
                                <div class="card-text fs-6 text-secondary lh-lg mb-4">
                                    {!! nl2br(e($forum->deskripsi)) !!}
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card-footer bg-gradient bg-light border-0 p-4">
                        <div class="row align-items-center">
                            <div class="col-md-6">
                                <div class="d-flex align-items-center">
                                    <div class="bg-primary rounded-circle p-2 me-3">
                                        <i class="bi bi-calendar3 text-white"></i>
                                    </div>
                                    <div>
                                        <small class="text-muted d-block">Dibuat Oleh {{ $forum->user->name }}</small>
                                        <strong class="text-dark">{{ $forum->created_at->diffForHumans() }}</strong>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 text-md-end mt-3 mt-md-0">
                                {{-- Like/Unlike Button --}}
                                @php
                                    $sudahLike = $forum->like->where('iduser', auth()->id())->count() > 0;
                                @endphp

                                <form action="{{ url('forumlike/' . $forum->idforum) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit"
                                        class="btn {{ $sudahLike ? 'btn-danger' : 'btn-primary' }} rounded-pill px-4 me-3">
                                        <i class="bi {{ $sudahLike ? 'bi-heart-fill' : 'bi-heart' }} me-1"></i>
                                        {{ $sudahLike ? 'Unlike' : 'Like' }}
                                    </button>
                                </form>

                                {{-- Stats --}}
                                <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-3 py-2 me-2">
                                    <i class="bi bi-heart-fill me-1"></i>{{ $forum->like->count() }}
                                </span>
                                <span class="badge bg-info bg-opacity-10 text-info rounded-pill px-3 py-2">
                                    <i class="bi bi-chat-left-dots me-1"></i>{{ $forum->comment->count() }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Comments Section --}}
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-header bg-white border-0 pb-0 pt-4 px-4">
                        <div class="d-flex align-items-center justify-content-between">
                            <h4 class="mb-0 fw-bold text-dark">
                                <i class="bi bi-chat-square-text text-primary me-2"></i>
                                Diskusi & Komentar
                            </h4>
                            <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3 py-2">
                                {{ $forum->comment->count() }} Komentar
                            </span>
                        </div>
                    </div>

                    <div class="card-body p-4">
                        @forelse ($forum->comment as $komen)
                            <div
                                class="border border-primary border-opacity-25 rounded-4 p-4 mb-4 bg-light bg-opacity-50 position-relative">
                                <div class="position-absolute top-0 start-0 bg-primary rounded-end"
                                    style="width: 4px; height: 100%;"></div>

                                <div class="row">
                                    <div class="col-md-8">
                                        <div class="d-flex align-items-center mb-2">
                                            <div class="bg-primary rounded-circle p-2 me-3">
                                                <i class="bi bi-person-fill text-white"></i>
                                            </div>
                                            <div>
                                                <strong class="text-dark">User :
                                                    {{ $komen->user->name }}</strong>
                                                <small
                                                    class="text-muted d-block">{{ $komen->created_at->diffForHumans() }}</small>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4 text-md-end">
                                        @if ($komen->file)
                                            <a href="{{ asset('uploads/' . $komen->file) }}" target="_blank"
                                                class="btn btn-outline-secondary btn-sm rounded-pill">
                                                <i class="bi bi-paperclip me-1"></i> Lampiran
                                            </a>
                                        @endif
                                    </div>
                                </div>

                                <div class="ms-5 ps-2">
                                    <p class="mb-0 text-dark lh-lg">{{ $komen->comment }}</p>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-5">
                                <div class="mb-3">
                                    <i class="bi bi-chat-square-dots text-muted" style="font-size: 3rem;"></i>
                                </div>
                                <h5 class="text-muted">Belum ada komentar</h5>
                                <p class="text-muted">Jadilah yang pertama untuk memulai diskusi!</p>
                            </div>
                        @endforelse
                    </div>
                </div>

                {{-- Comment Form --}}
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-4">
                        <h5 class="card-title fw-bold text-dark mb-4">
                            <i class="bi bi-pencil-square text-success me-2"></i>
                            Tulis Komentar Anda
                        </h5>

                        <form action="{{ url('forumcomment/' . $forum->idforum) }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            <div class="row">
                                <div class="col-12">
                                    <div class="mb-4">
                                        <textarea name="comment" class="form-control border-2 rounded-3 shadow-sm" rows="5"
                                            placeholder="Bagikan pendapat, pertanyaan, atau ide Anda di sini..." required style="resize: vertical;"></textarea>
                                    </div>
                                </div>
                                <div class="col-md-8">
                                    <div class="mb-3">
                                        <label for="file-input" class="form-label text-muted">
                                            <i class="bi bi-paperclip me-1"></i>Lampiran (Opsional)
                                        </label>
                                        <input type="file" id="file-input" name="file"
                                            class="form-control border-2 rounded-3 shadow-sm" accept=".pdf,.jpg,.jpeg,.png">
                                        <div class="form-text">
                                            <i class="bi bi-info-circle me-1"></i>
                                            Format: PDF, JPG, PNG (maksimal 2MB)
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 d-flex align-items-end">
                                    <div class="w-100">
                                        <button type="submit"
                                            class="btn btn-success rounded-pill px-4 py-2 w-100 fw-semibold shadow-sm">
                                            <i class="bi bi-send-fill me-2"></i>Kirim Komentar
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Back to Top Button --}}
    <div class="position-fixed bottom-0 end-0 p-3">
        <button class="btn btn-primary rounded-circle shadow-lg" onclick="window.scrollTo({top: 0, behavior: 'smooth'})"
            title="Kembali ke atas">
            <i class="bi bi-arrow-up"></i>
        </button>
    </div>
@endsection
