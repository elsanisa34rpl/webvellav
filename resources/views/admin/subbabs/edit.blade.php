@extends('admin.layout.main')

@section('content')
<div class="container">
    <h1>Edit Subbab</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.subbabs.update', $subbab->idsubbab) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="form-group">
            <label for="namasubbab">Nama Subbab</label>
            <input type="text" name="namasubbab" id="namasubbab" class="form-control" value="{{ old('namasubbab', $subbab->namasubbab) }}" required>
        </div>
        <button type="submit" class="btn btn-primary mt-2">Update</button>
        <a href="{{ route('admin.subbabs.index') }}" class="btn btn-secondary mt-2">Batal</a>
    </form>
</div>
@endsection
