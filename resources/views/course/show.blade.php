@extends('layouts.app')

@section('content')
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-8 col-md-10">
            <div class="card shadow-sm">
                <div class="card-body">
                    @if($course->thumbnail)
                        <img src="{{ asset('storage/' . $course->thumbnail) }}" class="img-fluid mb-3" width="100%" alt="Thumbnail">
                    @endif
                    <h2 class="card-title mb-3">{{ $course->judul }}</h2>
                    @if($course->subbab)
                        <p class="text-muted"><strong>Subbab:</strong> {{ $course->subbab->namasubbab }}</p>
                    @endif
                    <div class="course-description mb-4">
                        {!! $course->deskripsi !!}
                    </div>
                    @if($course->kode)
                    <div class="course-code bg-light p-3 rounded">
                        <pre><code class="language-html">
{!! htmlentities($course->kode) !!}
                        </code></pre>
                    </div>
                    @endif

                    @if($course->document)
                    <div class="course-document mt-4">
                        <h5>Dokumen Materi:</h5>
                        <embed src="{{ asset('storage/' . $course->document) }}" type="application/pdf" width="100%" height="600px" />
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
