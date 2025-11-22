@extends('admin.layout.main')

@section('content')
    <div class="container">
        <h1>Edit Berita</h1>

        <form action="{{ url('admin/beritaupdate/' . $berita->idberita) }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label for="judul" class="form-label">Judul</label>
                <input type="text" name="judul" id="judul" class="form-control" value="{{ $berita->judul }}" required>
            </div>

            <div class="mb-3">
                <label for="deskripsi" class="form-label">Deskripsi</label>
                <textarea name="deskripsi" id="editor" class="form-control" rows="5" required>{{ $berita->deskripsi }}</textarea>
            </div>

            <div class="mb-3">
                <label for="foto" class="form-label">Foto</label><br>
                @if ($berita->foto)
                    <img src="{{ asset('uploads/' . $berita->foto) }}" width="120" class="mb-2">
                @endif
                <input type="file" name="foto" id="foto" class="form-control">
            </div>

            <button type="submit" class="btn btn-primary">Update</button>
            <a href="{{ url('admin/berita') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>

    <script src="https://cdn.ckeditor.com/4.21.0/standard-all/ckeditor.js"></script>
    <script>
        CKEDITOR.replace('editor', {
            extraPlugins: 'codesnippet',
            codeSnippet_theme: 'monokai_sublime',
            height: 300
        });
    </script>
@endsection
