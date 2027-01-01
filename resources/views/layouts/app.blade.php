<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') &mdash; {{ config('app.name', 'AksesKu') }}</title>
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="app-body">
    @auth
        <header class="topbar">
            <div class="container topbar-inner">
                <a class="brand" href="{{ route('dashboard') }}">
                    <span class="brand-mark" aria-hidden="true">A</span>
                    <span>{{ config('app.name', 'AksesKu') }}</span>
                </a>

                <nav class="nav" aria-label="Navigasi utama">
                    <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        Dashboard
                    </a>
                    @if (auth()->user()->hasRole(\App\Models\User::ROLE_ADMIN, \App\Models\User::ROLE_SUPER_ADMIN))
                        <a href="{{ route('admin.users.index') }}" class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                            Manajemen Pengguna
                        </a>
                    @endif
                </nav>

                <div class="account">
                    <span class="role-badge role-{{ str_replace('_', '-', auth()->user()->role) }}">
                        {{ auth()->user()->roleLabel() }}
                    </span>
                    @if (auth()->user()->name !== auth()->user()->roleLabel())
                        <span class="account-name">{{ auth()->user()->name }}</span>
                    @endif
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-ghost btn-sm">Keluar</button>
                    </form>
                </div>
            </div>
        </header>
    @endauth

    <main class="container page">
        @if (session('success'))
            <div class="alert alert-success" role="status">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger" role="alert">
                <strong>Periksa kembali isian Anda.</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="footer">
        <div class="container">
            {{ config('app.name', 'AksesKu') }} &middot; Contoh login dan otorisasi berbasis peran dengan Laravel dan PostgreSQL.
        </div>
    </footer>
</body>
</html>
