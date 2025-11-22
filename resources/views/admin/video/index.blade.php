@extends('admin.layout.main')

@section('content')
    <h1>Daftar Video</h1>
    <a href="{{ url('admin/videotambah') }}" class="btn btn-primary mb-3">Tambah Video</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Judul</th>
                <th>Deskripsi</th>
                <th>Video</th>
                <th>Tanggal</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($video as $key => $item)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td>{{ $item->judul }}</td>
                    <td>{!! Str::limit($item->deskripsi, 50) !!}</td>
                    <td>
                        @if ($item->video)
                            <video width="200" controls>
                                <source src="{{ asset('uploads/' . $item->video) }}" type="video/mp4">
                                Your browser does not support the video tag.
                            </video>
                        @else
                            -
                        @endif
                    </td>
                    <td>{{ \Carbon\Carbon::parse($item->created_at)->format('d-m-Y') }}</td>
                    <td>
                        <a href="{{ url('admin/videoedit/' . $item->idvideo) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ url('admin/videohapus/' . $item->idvideo) }}" method="POST"
                            style="display:inline-block">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm"
                                onclick="return confirm('Yakin ingin menghapus video ini?')">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection
