@extends('admin.layout.main')

@section('content')
    <div class="container">
        <h1>Edit Video</h1>

        <form action="{{ url('admin/videoupdate/' . $video->idvideo) }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label for="judul" class="form-label">Judul</label>
                <input type="text" name="judul" id="judul" class="form-control" value="{{ $video->judul }}" required>
            </div>

            <div class="mb-3">
                <label for="deskripsi" class="form-label">Deskripsi</label>
                <textarea name="deskripsi" id="editor" class="form-control" rows="5" required>{{ $video->deskripsi }}</textarea>
            </div>

            <div class="mb-3">
                <label for="video" class="form-label">Ganti Video (kosongkan jika tidak ingin mengubah)</label>
                @if ($video->video)
                    <video width="200" controls class="mb-2">
                        <source src="{{ asset('uploads/' . $video->video) }}" type="video/mp4">
                    </video>
                @endif
                <input type="file" name="video" id="video" class="form-control" accept="video/*">
            </div>

            <button type="submit" class="btn btn-primary">Update</button>
            <a href="{{ url('admin/video') }}" class="btn btn-secondary">Kembali</a>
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
