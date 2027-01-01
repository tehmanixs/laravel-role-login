<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>403 &mdash; Akses Ditolak &mdash; {{ config('app.name', 'AksesKu') }}</title>
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="guest-body">
    <main class="error-shell">
        <span class="error-code">403</span>
        <h1>Akses ditolak</h1>
        <p class="muted">
            {{ $exception?->getMessage() && $exception->getMessage() !== 'Forbidden'
                ? $exception->getMessage()
                : 'Akun Anda tidak memiliki izin untuk membuka halaman ini.' }}
        </p>
        <div class="error-actions">
            @auth
                <a href="{{ route('dashboard') }}" class="btn btn-primary">Kembali ke Dashboard</a>
            @else
                <a href="{{ route('login') }}" class="btn btn-primary">Masuk</a>
            @endauth
        </div>
    </main>
</body>
</html>
