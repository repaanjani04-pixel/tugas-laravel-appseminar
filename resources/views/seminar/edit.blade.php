@extends('layouts.app')
@section('content')
<h3>Edit Seminar</h3>
<form action="{{ route('seminar.update', $seminar) }}" method="POST" enctype="multipart/form-data">
    @csrf @method('PUT')
    <div class="mb-3">
        <label>Kategori</label>
        <select name="kategori_id" class="form-select">
            @foreach($kategoris as $k)
            <option value="{{ $k->id }}" {{ $seminar->kategori_id==$k->id?'selected':'' }}>{{ $k->nama_kategori }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label>Judul</label>
        <input type="text" name="judul" class="form-control" value="{{ $seminar->judul }}">
    </div>
    <div class="mb-3">
        <label>Pembicara</label>
        <input type="text" name="pembicara" class="form-control" value="{{ $seminar->pembicara }}">
    </div>
    <div class="row">
        <div class="col-md-6 mb-3">
            <label>Tanggal</label>
            <input type="date" name="tanggal" class="form-control" value="{{ $seminar->tanggal }}">
        </div>
        <div class="col-md-6 mb-3">
            <label>Kuota</label>
            <input type="number" name="kuota" class="form-control" value="{{ $seminar->kuota }}" min="1">
        </div>
    </div>
    <div class="mb-3">
        <label>Lokasi</label>
        <input type="text" name="lokasi" class="form-control" value="{{ $seminar->lokasi }}">
    </div>
    <div class="mb-3">
        <label>Poster (opsional, kosongkan jika tidak ganti)</label>
        @if($seminar->poster)
            <br><img src="{{ asset('storage/'.$seminar->poster) }}" width="80" class="mb-2 img-thumbnail">
        @endif
        <input type="file" name="poster" class="form-control" accept="image/jpg,image/jpeg,image/png">
    </div>
    <button class="btn btn-warning">Update</button>
    <a href="{{ route('seminar.index') }}" class="btn btn-secondary">Batal</a>
</form>
@endsection