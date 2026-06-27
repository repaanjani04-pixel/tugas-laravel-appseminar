@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between mb-3">
    <h3>📁 Kategori Seminar</h3>
    <a href="{{ route('kategori.create') }}" class="btn btn-primary">+ Tambah</a>
</div>
<form method="GET" class="mb-3">
    <div class="input-group">
        <input type="text" name="search" class="form-control" placeholder="Cari kategori..." value="{{ request('search') }}">
        <button class="btn btn-outline-secondary">Cari</button>
    </div>
</form>
<table class="table table-bordered table-hover">
    <thead class="table-primary">
        <tr><th>#</th><th>Nama Kategori</th><th>Deskripsi</th><th>Aksi</th></tr>
    </thead>
    <tbody>
        @foreach($kategoris as $k)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $k->nama_kategori }}</td>
            <td>{{ $k->deskripsi }}</td>
            <td>
                <a href="{{ route('kategori.edit', $k) }}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('kategori.destroy', $k) }}" method="POST" class="d-inline"
                      onsubmit="return confirm('Hapus?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
{{ $kategoris->links() }}
@endsection