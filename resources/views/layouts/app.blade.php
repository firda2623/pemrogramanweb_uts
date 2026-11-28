<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'UTS Pemrograman Web')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root { --pink: #e7a1b5; --pink-dark: #d98aa2; --pink-soft: #fdf0f3; --ink: #2b2d33; --muted: #6c727d; }
        body { background: #fff; color: var(--ink); min-height: 100vh; display: flex; flex-direction: column; }
        main { flex: 1; }

        .navbar { background: #f8f9fa; border-bottom: 1px solid #eceef1; }
        .navbar-brand { font-weight: 600; letter-spacing: .2px; }
        .navbar .nav-link { color: #4a4f58; }
        .navbar .nav-link.active { color: #000; font-weight: 600; }

        .btn-pink { background: var(--pink); border-color: var(--pink); color: #fff; }
        .btn-pink:hover, .btn-pink:focus { background: var(--pink-dark); border-color: var(--pink-dark); color: #fff; }
        .form-control:focus, .form-select:focus { border-color: var(--pink); box-shadow: 0 0 0 .2rem rgba(231, 161, 181, .25); }

        .page-title { font-weight: 700; }
        .page-sub { color: var(--muted); }

        .member-card { border: 1px solid #eef0f2; border-radius: 16px; box-shadow: 0 2px 10px rgba(0, 0, 0, .05); overflow: hidden; transition: transform .15s ease, box-shadow .15s ease; }
        .member-card:hover { transform: translateY(-3px); box-shadow: 0 6px 18px rgba(0, 0, 0, .08); }
        .member-photo { width: 100%; height: 220px; object-fit: cover; background: var(--pink-soft); }
        .badge-role { background: var(--pink-soft); color: #b5607a; font-weight: 500; }
        .member-desc { color: var(--muted); font-size: .92rem; }

        .add-card { border: 2px dashed #ebcdd5; border-radius: 16px; background: #fff; color: #c4718a; text-decoration: none; transition: background .15s ease; }
        .add-card:hover { background: var(--pink-soft); color: #b5607a; }
        .add-circle { width: 64px; height: 64px; border-radius: 50%; background: var(--pink-soft); display: inline-flex; align-items: center; justify-content: center; }

        .detail-photo { width: 100%; max-height: 360px; object-fit: cover; border-radius: 16px; }
        .detail-card { border: 1px solid #eef0f2; border-radius: 16px; box-shadow: 0 2px 10px rgba(0, 0, 0, .05); }
        .detail-label { color: var(--muted); font-size: .85rem; margin-bottom: 0; }
        .quote-box { background: var(--pink-soft); border-radius: 12px; padding: .9rem 1.1rem; }

        footer { background: #f8f9fa; border-top: 1px solid #eceef1; }
        footer a { color: #4a4f58; text-decoration: none; }
        footer a:hover { color: #c4718a; }
    </style>
</head>
<body>
@php
    try { $allMembers = \App\Models\Member::orderBy('id')->get(); } catch (\Throwable $e) { $allMembers = collect(); }
    $master = $allMembers->firstWhere('position', 'Master');
    $others = $allMembers->where('position', '!=', 'Master');
@endphp

<nav class="navbar navbar-expand-lg">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">UTS Pemrograman Web</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav" aria-label="Menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="nav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Home</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('features') ? 'active' : '' }}" href="{{ route('features') }}">Features</a></li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ $master ? route('members.show', $master) : '#' }}">Master: {{ $master->name ?? '-' }}</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ $master ? route('members.show', $master) : '#' }}">NIM: {{ $master->nim ?? '-' }}</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<main class="container py-5">
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif
    @yield('content')
</main>

<footer class="py-4 mt-4">
    <div class="container text-center">
        <ul class="list-inline mb-2">
            <li class="list-inline-item"><a href="{{ route('home') }}">Home</a></li>
            <li class="list-inline-item"><a href="{{ route('features') }}">Features</a></li>
            <li class="list-inline-item"><a href="{{ route('about') }}">About</a></li>
        </ul>
        <div class="small text-muted">&copy; 2026 UTS Pemrograman Web</div>
        <div class="small text-muted">
            Master: {{ $master->name ?? '-' }}
            @if ($others->count())
                &middot; Anggota: {{ $others->pluck('name')->implode(', ') }}
            @endif
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
