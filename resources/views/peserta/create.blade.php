@extends('layouts.app')
@section('content')
<h3>Tambah Peserta</h3>
<form action="{{ route('peserta.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label>Nama</label>
        <input type="text" name="nama" class="form-control" value="{{ old('nama') }}">
    </div>
    <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}">
        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="mb-3">
        <label>No HP</label>
        <input type="text" name="no_hp" class="form-control" value="{{ old('no_hp') }}">
    </div>
    <button class="btn btn-primary">Simpan</button>
    <a href="{{ route('peserta.index') }}" class="btn btn-secondary">Batal</a>
</form>
@endsection