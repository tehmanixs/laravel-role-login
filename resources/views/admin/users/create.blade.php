@extends('layouts.app')

@section('title', 'Tambah Pengguna')

@section('content')
    <div class="page-header">
        <div>
            <p class="eyebrow">Area Super Admin</p>
            <h1>Tambah Pengguna</h1>
            <p class="muted">Buat akun baru dan tentukan perannya.</p>
        </div>
        <a href="{{ route('admin.users.index') }}" class="btn btn-ghost">&larr; Kembali</a>
    </div>

    <section class="form-card">
        @include('admin.users._form')
    </section>
@endsection
