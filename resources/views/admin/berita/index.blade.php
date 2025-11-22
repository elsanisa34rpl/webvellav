@extends('admin.layout.main')

@section('content')
    <h1>Daftar Berita</h1>
    <a href="{{ url('admin/beritatambah') }}" class="btn btn-primary mb-3">Tambah Berita</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Judul</th>
                <th>Deskripsi</th>
                <th>Foto</th>
                <th>Tanggal</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($berita as $key => $item)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td>{{ $item->judul }}</td>
                    <td>{!! Str::limit($item->deskripsi, 50) !!}</td>
                    <td>
                        @if ($item->foto)
                            <img src="{{ asset('uploads/' . $item->foto) }}" width="100">
                        @else
                            -
                        @endif
                    </td>
                    <td>{{ \Carbon\Carbon::parse($item->created_at)->format('d-m-Y') }}</td>
                    <td>
                        <a href="{{ url('admin/beritaedit', $item->idberita) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ url('admin/beritahapus', $item->idberita) }}" method="POST"
                            style="display:inline-block">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm"
                                onclick="return confirm('Yakin ingin menghapus berita ini?')">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection
