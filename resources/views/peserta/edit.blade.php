@extends('layouts.app')
@section('content')
<h3>Edit Peserta</h3>
<form action="{{ route('peserta.update', $peserta) }}" method="POST">
    @csrf @method('PUT')
    <div class="mb-3">
        <label>Nama</label>
        <input type="text" name="nama" class="form-control" value="{{ $peserta->nama }}">
    </div>
    <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" class="form-control" value="{{ $peserta->email }}">
    </div>
    <div class="mb-3">
        <label>No HP</label>
        <input type="text" name="no_hp" class="form-control" value="{{ $peserta->no_hp }}">
    </div>
    <button class="btn btn-warning">Update</button>
    <a href="{{ route('peserta.index') }}" class="btn btn-secondary">Batal</a>
</form>
@endsection