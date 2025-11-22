@extends('admin.layout.main')

@section('content')
<div class="container">
    <h1>Daftar Subbab</h1>
    <a href="{{ route('admin.subbabs.create') }}" class="btn btn-primary mb-3">Tambah Subbab</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID Subbab</th>
                <th>Nama Subbab</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($subbabs as $subbab)
            <tr>
                <td>{{ $subbab->idsubbab }}</td>
                <td>{{ $subbab->namasubbab }}</td>
                <td>
                    <a href="{{ route('admin.subbabs.edit', $subbab->idsubbab) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('admin.subbabs.destroy', $subbab->idsubbab) }}" method="POST" style="display:inline-block;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus subbab ini?')">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
