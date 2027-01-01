@extends('layouts.app')

@section('title', 'Manajemen Pengguna')

@section('content')
    @php $isSuperAdmin = auth()->user()->isSuperAdmin(); @endphp

    <div class="page-header">
        <div>
            <p class="eyebrow">Area Admin</p>
            <h1>Manajemen Pengguna</h1>
            <p class="muted">
                @if ($isSuperAdmin)
                    Cari, tambah, ubah, dan hapus pengguna beserta perannya.
                @else
                    Anda dapat melihat daftar pengguna. Hanya Super Admin yang dapat mengubah data.
                @endif
            </p>
        </div>

        @if ($isSuperAdmin)
            <a href="{{ route('admin.users.create') }}" class="btn btn-primary">Tambah Pengguna</a>
        @endif
    </div>

    <section class="card">
        <form action="{{ route('admin.users.index') }}" method="GET" class="toolbar">
            <div class="search-field">
                <label for="search" class="sr-only">Cari pengguna</label>
                <input
                    id="search"
                    name="search"
                    type="search"
                    class="input"
                    value="{{ $search }}"
                    placeholder="Cari nama atau email..."
                >
            </div>

            <div>
                <label for="role" class="sr-only">Filter peran</label>
                <select id="role" name="role" class="select">
                    <option value="">Semua peran</option>
                    @foreach (\App\Models\User::roleLabels() as $value => $label)
                        <option value="{{ $value }}" @selected($selectedRole === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="btn btn-secondary">Cari</button>

            @if ($search !== '' || $selectedRole !== '')
                <a href="{{ route('admin.users.index') }}" class="btn btn-ghost">Reset</a>
            @endif
        </form>

        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Pengguna</th>
                        <th>Peran</th>
                        <th>Dibuat</th>
                        @if ($isSuperAdmin)
                            <th>Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <td>
                                <div class="user-cell">
                                    <strong>
                                        {{ $user->name }}
                                        @if ($user->is(auth()->user()))
                                            <span class="you-label">Anda</span>
                                        @endif
                                    </strong>
                                    <span>{{ $user->email }}</span>
                                </div>
                            </td>
                            <td>
                                <span class="role-badge role-{{ str_replace('_', '-', $user->role) }}">
                                    {{ $user->roleLabel() }}
                                </span>
                            </td>
                            <td>{{ $user->created_at?->format('d M Y') }}</td>

                            @if ($isSuperAdmin)
                                <td>
                                    <div class="actions">
                                        <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-secondary btn-sm">Ubah</a>

                                        @if ($user->is(auth()->user()))
                                            <span class="muted small">Akun sendiri</span>
                                        @else
                                            <form
                                                action="{{ route('admin.users.destroy', $user) }}"
                                                method="POST"
                                                class="inline-form"
                                                onsubmit="return confirm('Hapus pengguna {{ addslashes($user->name) }}? Tindakan ini tidak dapat dibatalkan.')"
                                            >
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ $isSuperAdmin ? 4 : 3 }}" class="empty-state">
                                Tidak ada pengguna yang cocok dengan pencarian.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $users->links('pagination.custom') }}
    </section>
@endsection
