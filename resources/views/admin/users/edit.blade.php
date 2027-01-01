@extends('layouts.app')

@section('title', 'Ubah Pengguna')

@section('content')
    <div class="page-header">
        <div>
            <p class="eyebrow">Area Super Admin</p>
            <h1>Ubah Pengguna</h1>
            <p class="muted">Perbarui data akun <strong>{{ $user->name }}</strong>.</p>
        </div>
        <a href="{{ route('admin.users.index') }}" class="btn btn-ghost">&larr; Kembali</a>
    </div>

    <section class="form-card">
        @include('admin.users._form')
    </section>
@endsection
