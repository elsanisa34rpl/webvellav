@extends('layouts.app')

@section('content')
    <div class="container">
        <h1 class="mb-4">Tambah Materi</h1>

        <form action="{{ url('coursesimpan') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label for="idsubbab" class="form-label">Subbab</label>
                <select name="idsubbab" id="idsubbab" class="form-select" required>
                    <option value="">-- Pilih Subbab --</option>
                    @foreach ($subbabs as $subbab)
                        <option value="{{ $subbab->idsubbab }}">{{ $subbab->namasubbab }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label for="judul" class="form-label">Judul</label>
                <input type="text" name="judul" id="judul" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="deskripsi" class="form-label">Deskripsi</label>
                <textarea name="deskripsi" id="deskripsi" rows="5" class="form-control" required></textarea>
            </div>

            <div class="mb-3">
                <label for="thumbnail" class="form-label">Thumbnail</label>
                <input type="file" name="thumbnail" id="thumbnail" class="form-control" accept="image/*">
            </div>

            <div class="mb-3">
                <label for="document" class="form-label">Dokumen (PDF/DOCX)</label>
                <input type="file" name="document" id="document" class="form-control" accept=".pdf,.docx">
            </div>

            <button type="submit" class="btn btn-success">Simpan</button>
            <a href="{{ url()->previous() }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
@endsection
