@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between mb-3">
    <h3>👤 Peserta</h3>
    <a href="{{ route('peserta.create') }}" class="btn btn-primary">+ Tambah</a>
</div>
<form method="GET" class="mb-3">
    <div class="input-group">
        <input type="text" name="search" class="form-control" placeholder="Cari nama..." value="{{ request('search') }}">
        <button class="btn btn-outline-secondary">Cari</button>
    </div>
</form>
<table class="table table-bordered table-hover">
    <thead class="table-primary">
        <tr><th>#</th><th>Nama</th><th>Email</th><th>No HP</th><th>Aksi</th></tr>
    </thead>
    <tbody>
        @foreach($pesertas as $p)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $p->nama }}</td>
            <td>{{ $p->email }}</td>
            <td>{{ $p->no_hp }}</td>
            <td>
                <a href="{{ route('peserta.edit', $p) }}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('peserta.destroy', $p) }}" method="POST" class="d-inline"
                      onsubmit="return confirm('Hapus?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
{{ $pesertas->links() }}
@endsection