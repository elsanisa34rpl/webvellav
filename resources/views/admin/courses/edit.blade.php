@extends('admin.layout.main')

@section('content')
<div class="container">
    <h1>Edit Materi</h1>

    <form action="{{ route('admin.courses.update', $course->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="judul" class="form-label">Judul Materi</label>
            <input type="text" name="judul" id="judul" value="{{ $course->judul }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="idsubbab" class="form-label">Subbab</label>
            <select name="idsubbab" id="idsubbab" class="form-select">
                <option value="">-- Pilih Subbab --</option>
                @foreach($subbabs as $subbab)
                    <option value="{{ $subbab->idsubbab }}" {{ $course->idsubbab == $subbab->idsubbab ? 'selected' : '' }}>{{ $subbab->namasubbab }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="deskripsi" class="form-label">Deskripsi</label>
            <textarea name="deskripsi" id="editor" class="form-control" rows="5" required>{{ $course->deskripsi }}</textarea>
        </div>

        <div class="mb-3">
            <label for="thumbnail" class="form-label">Thumbnail (opsional)</label>
            <input type="file" name="thumbnail" id="thumbnail" class="form-control">
            @if($course->thumbnail)
                <p class="mt-2">Thumbnail saat ini:</p>
                <img src="{{ asset('storage/' . $course->thumbnail) }}" width="150">
            @endif
        </div>

        <div class="mb-3">
            <label for="document" class="form-label">Dokumen (opsional)</label>
            <input type="file" name="document" id="document" class="form-control" accept=".pdf,.doc,.docx,.ppt,.pptx">
            @if($course->document)
                <p class="mt-2">Dokumen saat ini: <a href="{{ asset('storage/' . $course->document) }}" target="_blank">Lihat Dokumen</a></p>
            @endif
        </div>

        <button type="submit" class="btn btn-primary">Update Materi</button>
    </form>
</div>

<!-- CKEditor dan Code Snippet -->
<script src="https://cdn.ckeditor.com/4.21.0/standard-all/ckeditor.js"></script>
<script>
    CKEDITOR.replace('editor', {
        extraPlugins: 'codesnippet',
        codeSnippet_theme: 'monokai_sublime',
        height: 300
    });
</script>
{{-- @section('scripts')
<script src="https://cdn.ckeditor.com/4.21.0/standard/ckeditor.js"></script> --}}
{{-- <script>
    CKEDITOR.replace('isi_artikel');
</script> --}}

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.8.0/styles/monokai-sublime.min.css">
@endsection
