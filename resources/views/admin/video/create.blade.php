@extends('admin.layout.main')

@section('content')
    <div class="container">
        <h1>Tambah Video Baru</h1>

        <form action="{{ url('admin/videosimpan') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label for="judul" class="form-label">Judul Video</label>
                <input type="text" name="judul" id="judul" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="deskripsi" class="form-label">Deskripsi</label>
                <textarea name="deskripsi" id="editor" class="form-control" rows="5" required></textarea>
            </div>

            <div class="mb-3">
                <label for="video" class="form-label">File Video</label>
                <input type="file" name="video" id="video" class="form-control" accept="video/*" required>
            </div>

            <button type="submit" class="btn btn-success">Simpan Video</button>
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
