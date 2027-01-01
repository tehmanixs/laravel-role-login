<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Masuk &mdash; {{ config('app.name', 'AksesKu') }}</title>
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="guest-body">
    <main class="login-shell">
        <section class="login-intro">
            <div>
                <a class="brand brand-light" href="{{ route('login') }}">
                    <span class="brand-mark" aria-hidden="true">A</span>
                    <span>{{ config('app.name', 'AksesKu') }}</span>
                </a>

                <p class="eyebrow eyebrow-light">Laravel &middot; PostgreSQL</p>
                <h1>Masuk dengan peran yang berbeda.</h1>
                <p class="login-lead">
                    Contoh sederhana login dan otorisasi. Setiap peran mendapat menu dan hak akses yang berbeda.
                </p>
            </div>

            <ul class="login-points">
                <li><strong>Super Admin</strong> mengelola pengguna dan peran.</li>
                <li><strong>Admin</strong> melihat daftar pengguna tanpa mengubah data.</li>
                <li><strong>User</strong> hanya membuka dashboard pribadi.</li>
            </ul>
        </section>

        <section class="login-panel">
            <p class="eyebrow">Selamat datang</p>
            <h2>Masuk ke akun Anda</h2>
            <p class="muted">Gunakan email dan password yang sudah terdaftar.</p>

            @if (session('success'))
                <div class="alert alert-success" role="status">{{ session('success') }}</div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger" role="alert">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('login.store') }}" method="POST" class="login-form" novalidate>
                @csrf

                <div class="field">
                    <label for="email">Email</label>
                    <input
                        id="email"
                        name="email"
                        type="email"
                        class="input @error('email') input-error @enderror"
                        value="{{ old('email') }}"
                        placeholder="nama@example.com"
                        autocomplete="email"
                        autofocus
                        required
                    >
                </div>

                <div class="field">
                    <label for="password">Password</label>
                    <input
                        id="password"
                        name="password"
                        type="password"
                        class="input @error('password') input-error @enderror"
                        placeholder="Masukkan password"
                        autocomplete="current-password"
                        required
                    >
                </div>

                <div class="form-row">
                    <label class="checkbox">
                        <input type="checkbox" name="remember" value="1" @checked(old('remember'))>
                        <span>Ingat saya</span>
                    </label>
                </div>

                <button type="submit" class="btn btn-primary btn-lg btn-block">Masuk</button>
            </form>

            <div class="demo-box">
                <h3>Akun demo</h3>
                <p class="demo-note">Klik &ldquo;Isi&rdquo; untuk mengisi form. Semua akun memakai password <code>password</code>.</p>

                <div class="demo-list">
                    <div class="demo-item">
                        <span class="role-badge role-super-admin">Super Admin</span>
                        <span class="demo-email">superadmin@example.com</span>
                        <button type="button" class="demo-fill" data-demo-email="superadmin@example.com" data-demo-password="password">Isi</button>
                    </div>
                    <div class="demo-item">
                        <span class="role-badge role-admin">Admin</span>
                        <span class="demo-email">admin@example.com</span>
                        <button type="button" class="demo-fill" data-demo-email="admin@example.com" data-demo-password="password">Isi</button>
                    </div>
                    <div class="demo-item">
                        <span class="role-badge role-user">User</span>
                        <span class="demo-email">user@example.com</span>
                        <button type="button" class="demo-fill" data-demo-email="user@example.com" data-demo-password="password">Isi</button>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <script>
        document.querySelectorAll('[data-demo-email]').forEach(function (button) {
            button.addEventListener('click', function () {
                document.getElementById('email').value = button.dataset.demoEmail;
                document.getElementById('password').value = button.dataset.demoPassword;
                document.getElementById('password').focus();
            });
        });
    </script>
</body>
</html>
