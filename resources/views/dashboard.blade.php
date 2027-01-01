@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <section class="hero-card">
        <div>
            <p class="eyebrow">Dashboard</p>
            <h1>Halo, {{ $user->name }}!</h1>
            <p class="muted">
                Anda masuk sebagai
                <span class="role-badge role-{{ str_replace('_', '-', $user->role) }}">{{ $user->roleLabel() }}</span>.
                @if ($user->isSuperAdmin())
                    Anda memiliki akses penuh untuk mengelola pengguna dan peran.
                @elseif ($user->isAdmin())
                    Anda dapat melihat data pengguna, tetapi tidak dapat mengubahnya.
                @else
                    Anda dapat membuka dashboard pribadi ini.
                @endif
            </p>
        </div>

        @if ($user->isSuperAdmin())
            <a href="{{ route('admin.users.create') }}" class="btn btn-primary">Tambah Pengguna</a>
        @elseif ($user->isAdmin())
            <a href="{{ route('admin.users.index') }}" class="btn btn-primary">Lihat Pengguna</a>
        @endif
    </section>

    @if ($stats)
        <section class="stats-grid" aria-label="Ringkasan pengguna">
            <article class="stat-card">
                <p class="stat-label">Total Pengguna</p>
                <p class="stat-value">{{ $stats['total'] }}</p>
            </article>
            <article class="stat-card">
                <p class="stat-label">Super Admin</p>
                <p class="stat-value">{{ $stats['super_admin'] }}</p>
            </article>
            <article class="stat-card">
                <p class="stat-label">Admin</p>
                <p class="stat-value">{{ $stats['admin'] }}</p>
            </article>
            <article class="stat-card">
                <p class="stat-label">User</p>
                <p class="stat-value">{{ $stats['user'] }}</p>
            </article>
        </section>
    @endif

    <div class="grid-2">
        <section class="card">
            <p class="eyebrow">Hak akses</p>
            <h2>Yang dapat Anda lakukan</h2>

            <ul class="access-list">
                <li>Melihat dashboard pribadi.</li>

                @if ($user->hasRole(\App\Models\User::ROLE_ADMIN, \App\Models\User::ROLE_SUPER_ADMIN))
                    <li>Melihat daftar semua pengguna beserta perannya.</li>
                    <li>Mencari pengguna berdasarkan nama atau email.</li>
                    <li>Menyaring daftar pengguna berdasarkan peran.</li>
                @endif

                @if ($user->isSuperAdmin())
                    <li>Menambah pengguna baru dan memilih perannya.</li>
                    <li>Mengubah nama, email, peran, atau password pengguna lain.</li>
                    <li>Menghapus pengguna lain, tetapi tidak akun sendiri.</li>
                @endif
            </ul>

            @if ($user->hasRole(\App\Models\User::ROLE_ADMIN, \App\Models\User::ROLE_SUPER_ADMIN))
                <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">Buka Manajemen Pengguna</a>
            @else
                <p class="callout">
                    Halaman <strong>Manajemen Pengguna</strong> hanya tersedia untuk Admin dan Super Admin.
                    Jika Anda membuka alamatnya langsung, sistem akan menjawab <strong>403 Forbidden</strong>.
                </p>
            @endif
        </section>

        <section class="card">
            <p class="eyebrow">Peran</p>
            <h2>Tingkatan akses</h2>

            <div class="role-row">
                <span class="role-badge role-super-admin">Super Admin</span>
                <p>Akses penuh. Dapat melihat, menambah, mengubah, dan menghapus pengguna lain.</p>
            </div>
            <div class="role-row">
                <span class="role-badge role-admin">Admin</span>
                <p>Dapat melihat daftar dan ringkasan pengguna. Tidak dapat mengubah data.</p>
            </div>
            <div class="role-row">
                <span class="role-badge role-user">User</span>
                <p>Hanya dapat membuka dashboard pribadi setelah login.</p>
            </div>
        </section>
    </div>
@endsection
