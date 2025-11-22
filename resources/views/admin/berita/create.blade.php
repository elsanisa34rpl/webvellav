@extends('admin.layout.main')

@section('content')
    <div class="container">
        <h1>Tambah Berita Baru</h1>

        <form action="{{ url('admin/beritasimpan') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label for="judul" class="form-label">Judul Berita</label>
                <input type="text" name="judul" id="judul" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="deskripsi" class="form-label">Deskripsi</label>
                <textarea name="deskripsi" id="editor" class="form-control" rows="5" required></textarea>
            </div>

            <div class="mb-3">
                <label for="foto" class="form-label">Foto (opsional)</label>
                <input type="file" name="foto" id="foto" class="form-control" accept="image/*">
            </div>

            <button type="submit" class="btn btn-success">Simpan Berita</button>
        </form>
    </div>

    <!-- CKEditor -->
    <script src="https://cdn.ckeditor.com/4.21.0/standard-all/ckeditor.js"></script>
    <script>
        CKEDITOR.replace('editor', {
            extraPlugins: 'codesnippet',
            codeSnippet_theme: 'monokai_sublime',
            height: 300
        });
    </script>
@endsection
