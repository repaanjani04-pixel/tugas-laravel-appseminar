@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between mb-3">
    <h3>🎤 Seminar</h3>
    <a href="{{ route('seminar.create') }}" class="btn btn-primary">+ Tambah</a>
</div>
<form method="GET" class="row mb-3">
    <div class="col-md-4">
        <input type="text" name="search" class="form-control" placeholder="Cari judul/pembicara..." value="{{ request('search') }}">
    </div>
    <div class="col-md-3">
        <select name="kategori_id" class="form-select">
            <option value="">Semua Kategori</option>
            @foreach($kategoris as $k)
            <option value="{{ $k->id }}" {{ request('kategori_id')==$k->id?'selected':'' }}>{{ $k->nama_kategori }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-3">
        <input type="date" name="tanggal" class="form-control" value="{{ request('tanggal') }}">
    </div>
    <div class="col-md-2">
        <button class="btn btn-outline-secondary w-100">Filter</button>
    </div>
</form>
<table class="table table-bordered table-hover">
    <thead class="table-primary">
        <tr><th>#</th><th>Judul</th><th>Pembicara</th><th>Kategori</th><th>Tanggal</th><th>Kuota</th><th>Poster</th><th>Aksi</th></tr>
    </thead>
    <tbody>
        @foreach($seminars as $s)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $s->judul }}</td>
            <td>{{ $s->pembicara }}</td>
            <td>{{ $s->kategori->nama_kategori }}</td>
            <td>{{ $s->tanggal }}</td>
            <td>{{ $s->kuota }}</td>
            <td>
                @if($s->poster)
                    <img src="{{ asset('storage/'.$s->poster) }}" width="60" class="img-thumbnail">
                @else - @endif
            </td>
            <td>
                <a href="{{ route('seminar.edit', $s) }}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('seminar.destroy', $s) }}" method="POST" class="d-inline"
                      onsubmit="return confirm('Hapus?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
{{ $seminars->links() }}
@endsection