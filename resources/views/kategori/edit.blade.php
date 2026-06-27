@extends('layouts.app')
@section('content')
<h3>Edit Kategori</h3>
<form action="{{ route('kategori.update', $kategori) }}" method="POST">
    @csrf @method('PUT')
    <div class="mb-3">
        <label>Nama Kategori</label>
        <input type="text" name="nama_kategori" class="form-control" value="{{ $kategori->nama_kategori }}">
    </div>
    <div class="mb-3">
        <label>Deskripsi</label>
        <textarea name="deskripsi" class="form-control">{{ $kategori->deskripsi }}</textarea>
    </div>
    <button class="btn btn-warning">Update</button>
    <a href="{{ route('kategori.index') }}" class="btn btn-secondary">Batal</a>
</form>
@endsection