@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between mb-3">
    <h3>📝 Pendaftaran</h3>
    <a href="{{ route('pendaftaran.create') }}" class="btn btn-primary">+ Daftarkan</a>
</div>
<table class="table table-bordered table-hover">
    <thead class="table-primary">
        <tr><th>#</th><th>Peserta</th><th>Seminar</th><th>Tanggal Daftar</th><th>Aksi</th></tr>
    </thead>
    <tbody>
        @foreach($pendaftarans as $d)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $d->nama_peserta }}</td>
            <td>{{ $d->judul_seminar }}</td>
            <td>{{ $d->tanggal_daftar }}</td>
            <td>
                <form action="{{ route('pendaftaran.destroy', $d->id) }}" method="POST" class="d-inline"
                      onsubmit="return confirm('Hapus?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
{{ $pendaftarans->links() }}
@endsection