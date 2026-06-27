@extends('layouts.app')
@section('content')
<h3>Tambah Seminar</h3>
<form action="{{ route('seminar.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="mb-3">
        <label>Kategori</label>
        <select name="kategori_id" class="form-select @error('kategori_id') is-invalid @enderror">
            <option value="">-- Pilih Kategori --</option>
            @foreach($kategoris as $k)
            <option value="{{ $k->id }}">{{ $k->nama_kategori }}</option>
            @endforeach
        </select>
        @error('kategori_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="mb-3">
        <label>Judul</label>
        <input type="text" name="judul" class="form-control @error('judul') is-invalid @enderror" value="{{ old('judul') }}">
        @error('judul')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="mb-3">
        <label>Pembicara</label>
        <input type="text" name="pembicara" class="form-control" value="{{ old('pembicara') }}">
    </div>
    <div class="row">
        <div class="col-md-6 mb-3">
            <label>Tanggal</label>
            <input type="date" name="tanggal" class="form-control" value="{{ old('tanggal') }}">
        </div>
        <div class="col-md-6 mb-3">
            <label>Kuota</label>
            <input type="number" name="kuota" class="form-control @error('kuota') is-invalid @enderror" value="{{ old('kuota') }}" min="1">
            @error('kuota')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>
    <div class="mb-3">
        <label>Lokasi</label>
        <input type="text" name="lokasi" class="form-control" value="{{ old('lokasi') }}">
    </div>
    <div class="mb-3">
        <label>Poster (jpg/png)</label>
        <input type="file" name="poster" class="form-control @error('poster') is-invalid @enderror" accept="image/jpg,image/jpeg,image/png">
        @error('poster')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <button class="btn btn-primary">Simpan</button>
    <a href="{{ route('seminar.index') }}" class="btn btn-secondary">Batal</a>
</form>
@endsection