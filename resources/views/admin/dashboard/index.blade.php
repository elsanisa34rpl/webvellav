@extends('admin.layout.main')

@section('title', 'Dashboard')

@section('content')
    <div class="container mt-4">
        <h2>Selamat Datang di Dashboard Admin</h2>
        <div class="row mt-4">
            <div class="col-md-4">
                <div class="card p-3 shadow-sm">
                    <h5>📝 Subbab</h5>
                    <p>{{ $artikelCount }} Subbab</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card p-3 shadow-sm">
                    <h5>📚 Materi</h5>
                    <p>{{ $courseCount }} Materi</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card p-3 shadow-sm">
                    <h5>👥 Pengguna</h5>
                    <p>{{ $userCount }} User</p>
                </div>
            </div>
        </div>
    </div>
@endsection
