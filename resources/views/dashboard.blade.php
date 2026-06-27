@extends('layouts.app')
@section('content')
<h2 class="mb-4">📊 Dashboard</h2>
<div class="row">
    <div class="col-md-4">
        <div class="card text-white bg-primary mb-3">
            <div class="card-body text-center">
                <h1>{{ $totalSeminar }}</h1>
                <p class="mb-0">Total Seminar</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-white bg-success mb-3">
            <div class="card-body text-center">
                <h1>{{ $totalPeserta }}</h1>
                <p class="mb-0">Total Peserta</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-white bg-warning mb-3">
            <div class="card-body text-center">
                <h1>{{ $totalPendaftaran }}</h1>
                <p class="mb-0">Total Pendaftaran</p>
            </div>
        </div>
    </div>
</div>
@endsection