# AksesKu — Contoh Login dan Otorisasi Laravel + PostgreSQL

Contoh aplikasi sederhana untuk belajar **login** dan **otorisasi berbasis peran** dengan Laravel 13 dan PostgreSQL.

Ada tiga peran:

- **Super Admin**: mengelola pengguna dan peran.
- **Admin**: melihat daftar pengguna tanpa bisa mengubah data.
- **User**: hanya membuka dashboard pribadi.

Repository: <https://github.com/tehmanixs/laravel-role-login>

## Fitur

- Login dan logout dengan email dan password.
- Satu tabel `users` dengan kolom `role`.
- Middleware `role` untuk membatasi halaman berdasarkan peran.
- Dashboard yang menampilkan menu dan ringkasan sesuai peran.
- Manajemen pengguna: cari, filter peran, tambah, ubah, dan hapus.
- Hanya Super Admin yang dapat menambah, mengubah, dan menghapus pengguna.
- Super Admin tidak dapat menghapus akun sendiri atau mengubah peran sendiri.
- 22 pengujian otomatis untuk login dan hak akses.
- Tampilan memakai CSS biasa, jadi tidak perlu menjalankan Vite atau npm.

## Matriks hak akses

| Kemampuan | Super Admin | Admin | User |
| --- | :---: | :---: | :---: |
| Login dan membuka dashboard | Ya | Ya | Ya |
| Melihat daftar pengguna | Ya | Ya | Tidak (403) |
| Mencari dan memfilter pengguna | Ya | Ya | Tidak (403) |
| Menambah pengguna | Ya | Tidak (403) | Tidak (403) |
| Mengubah pengguna | Ya | Tidak (403) | Tidak (403) |
| Menghapus pengguna lain | Ya | Tidak (403) | Tidak (403) |
| Menghapus akun sendiri | Tidak | Tidak | Tidak |

## Akun demo

Akun dibuat saat menjalankan `php artisan db:seed`.

| Peran | Email | Password |
| --- | --- | --- |
| Super Admin | `superadmin@example.com` | `password` |
| Admin | `admin@example.com` | `password` |
| User | `user@example.com` | `password` |

> Password di atas hanya untuk demo. Jangan dipakai di produksi.

## Teknologi

- Laravel 13 (butuh PHP 8.3 atau lebih baru)
- PostgreSQL 14 atau lebih baru (diuji dengan PostgreSQL 18)
- Composer 2
- CSS biasa dan Blade

## Langkah menjalankan

### 1. Siapkan kebutuhan

Pastikan sudah terpasang:

- PHP 8.3+ dengan ekstensi `pdo_pgsql`, `pgsql`, `mbstring`, `openssl`, `xml`, `ctype`, `fileinfo`, `curl`, dan `tokenizer`.
- Composer 2.
- PostgreSQL yang sedang berjalan.
- Git.

Cek versi:

```bash
php -v
composer -V
psql --version
```

### 2. Ambil kode dari GitHub

```bash
git clone https://github.com/tehmanixs/laravel-role-login.git
cd laravel-role-login
```

### 3. Pasang dependency Laravel

```bash
composer install
```

### 4. Buat database PostgreSQL

Buat dua database: satu untuk aplikasi, satu untuk pengujian.

Contoh lewat terminal PostgreSQL:

```bash
sudo -u postgres psql
```

Lalu jalankan di dalam `psql`:

```sql
ALTER USER postgres WITH PASSWORD 'postgres';
CREATE DATABASE laravel_rbac;
CREATE DATABASE laravel_rbac_test;
\q
```

Jika memakai pengguna PostgreSQL lain, sesuaikan nilai `DB_USERNAME` dan `DB_PASSWORD` di file `.env`.

### 5. Siapkan file environment

Linux atau macOS:

```bash
cp .env.example .env
```

Windows PowerShell:

```powershell
Copy-Item .env.example .env
```

Buat application key:

```bash
php artisan key:generate
```

Buka `.env`, lalu pastikan bagian ini sesuai dengan PostgreSQL Anda:

```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=laravel_rbac
DB_USERNAME=postgres
DB_PASSWORD=postgres
```

Jika aplikasi dibuka lewat alamat atau port lain, sesuaikan `APP_URL` di `.env`.

### 6. Jalankan migrasi dan isi data demo

```bash
php artisan migrate:fresh --seed
```

Perintah ini membuat tabel dan tiga akun demo.

### 7. Jalankan aplikasi

```bash
php artisan serve
```

Buka <http://localhost:8000>.

### 8. Coba setiap peran

1. Login sebagai `superadmin@example.com`.
   - Buka menu **Manajemen Pengguna**.
   - Tambah pengguna baru, ubah peran pengguna lain, lalu hapus pengguna tersebut.
   - Coba hapus akun sendiri. Sistem akan menolak.
2. Klik **Keluar**, lalu login sebagai `admin@example.com`.
   - Admin dapat melihat dan mencari pengguna.
   - Tombol tambah, ubah, dan hapus tidak muncul.
   - Buka <http://localhost:8000/admin/users/create> langsung. Hasilnya **403 Forbidden**.
3. Klik **Keluar**, lalu login sebagai `user@example.com`.
   - Hanya dashboard yang tersedia.
   - Buka <http://localhost:8000/admin/users> langsung. Hasilnya **403 Forbidden**.

### 9. Jalankan pengujian otomatis

Pastikan database `laravel_rbac_test` sudah dibuat.

```bash
php artisan test
```

Hasil yang diharapkan: **22 passed**.

> File `phpunit.xml` memakai database `laravel_rbac_test` dari PostgreSQL. Kredensial diambil dari `.env`.

## Cara kerja otorisasi

### 1. Peran disimpan di tabel `users`

File migrasi `database/migrations/0001_01_01_000000_create_users_table.php` menambahkan kolom:

```php
$table->string('role', 20)->default('user')->index();
```

Nilai peran didefinisikan di `app/Models/User.php`:

```php
public const ROLE_SUPER_ADMIN = 'super_admin';
public const ROLE_ADMIN = 'admin';
public const ROLE_USER = 'user';
```

Model `User` punya helper `hasRole()`, `isSuperAdmin()`, `isAdmin()`, dan `roleLabel()`.

### 2. Middleware `role`

File `app/Http/Middleware/EnsureUserHasRole.php` memeriksa peran pengguna yang sedang login.

Middleware ini didaftarkan dengan nama `role` di `bootstrap/app.php`:

```php
$middleware->alias([
    'role' => EnsureUserHasRole::class,
]);
```

### 3. Pembatasan di routes

File `routes/web.php` membagi halaman menjadi tiga kelompok:

```php
// Semua pengguna yang sudah login.
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
});

// Admin dan Super Admin.
Route::middleware('role:admin,super_admin')->group(function () {
    Route::get('/admin/users', [UserController::class, 'index'])->name('admin.users.index');
});

// Hanya Super Admin.
Route::middleware('role:super_admin')->group(function () {
    Route::get('/admin/users/create', [UserController::class, 'create'])->name('admin.users.create');
    Route::post('/admin/users', [UserController::class, 'store'])->name('admin.users.store');
    // ...
});
```

Jika peran tidak cocok, middleware memanggil `abort(403)`.

### 4. Aturan tambahan di controller

`app/Http/Controllers/Admin/UserController.php` menolak dua tindakan berisiko:

- Super Admin tidak dapat mengubah peran akun sendiri.
- Super Admin tidak dapat menghapus akun sendiri.

Tujuannya agar selalu ada Super Admin yang dapat mengelola sistem.

## Struktur file penting

| File | Fungsi |
| --- | --- |
| `app/Models/User.php` | Konstanta peran, helper peran, model pengguna |
| `app/Http/Middleware/EnsureUserHasRole.php` | Pemeriksaan peran di setiap request |
| `app/Http/Controllers/AuthController.php` | Login dan logout |
| `app/Http/Controllers/DashboardController.php` | Dashboard dan ringkasan pengguna |
| `app/Http/Controllers/Admin/UserController.php` | CRUD pengguna |
| `app/Http/Requests/LoginRequest.php` | Validasi login |
| `app/Http/Requests/StoreUserRequest.php` | Validasi tambah pengguna |
| `app/Http/Requests/UpdateUserRequest.php` | Validasi ubah pengguna |
| `routes/web.php` | Daftar route dan middleware peran |
| `database/migrations/0001_01_01_000000_create_users_table.php` | Tabel pengguna dengan kolom `role` |
| `database/seeders/DatabaseSeeder.php` | Tiga akun demo |
| `resources/views/auth/login.blade.php` | Halaman login |
| `resources/views/dashboard.blade.php` | Halaman dashboard |
| `resources/views/admin/users/` | Daftar, tambah, ubah, dan form pengguna |
| `public/css/app.css` | Seluruh tampilan aplikasi |
| `tests/Feature/` | Pengujian login dan otorisasi |

## Catatan keamanan untuk produksi

Contoh ini sengaja dibuat sederhana untuk belajar. Sebelum dipakai di produksi:

- Ganti semua akun dan password demo.
- Set `APP_ENV=production` dan `APP_DEBUG=false`.
- Pakai HTTPS.
- Tambahkan rate limit pada route login.
- Gunakan password yang kuat dan unik.
- Pisahkan kredensial database ke secret manager.
- Pertimbangkan sistem peran yang lebih lengkap, misalnya tabel `roles` dan `permissions` terpisah atau package seperti Spatie Laravel Permission.
