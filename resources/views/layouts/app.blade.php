<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seminar App</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('dashboard') }}">🎓 Seminar App</a>
        <div class="navbar-nav ms-auto">
            <a class="nav-link text-white" href="{{ route('dashboard') }}">Dashboard</a>
            <a class="nav-link text-white" href="{{ route('kategori.index') }}">Kategori</a>
            <a class="nav-link text-white" href="{{ route('seminar.index') }}">Seminar</a>
            <a class="nav-link text-white" href="{{ route('peserta.index') }}">Peserta</a>
            <a class="nav-link text-white" href="{{ route('pendaftaran.index') }}">Pendaftaran</a>
        </div>
    </div>
</nav>
<div class="container mt-4">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @yield('content')
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>