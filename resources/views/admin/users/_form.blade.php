@php
    $editing = isset($user);
    $editingSelf = $editing && $user->is(auth()->user());
    $selectedRole = old('role', $user->role ?? \App\Models\User::ROLE_USER);
@endphp

<form
    action="{{ $editing ? route('admin.users.update', $user) : route('admin.users.store') }}"
    method="POST"
    class="user-form"
>
    @csrf
    @if ($editing)
        @method('PUT')
    @endif

    <div class="form-grid">
        <div class="field">
            <label for="name">Nama lengkap</label>
            <input
                id="name"
                name="name"
                type="text"
                class="input @error('name') input-error @enderror"
                value="{{ old('name', $user->name ?? '') }}"
                placeholder="Contoh: Budi Santoso"
                autocomplete="name"
                required
            >
            @error('name')
                <span class="field-error">{{ $message }}</span>
            @enderror
        </div>

        <div class="field">
            <label for="email">Email</label>
            <input
                id="email"
                name="email"
                type="email"
                class="input @error('email') input-error @enderror"
                value="{{ old('email', $user->email ?? '') }}"
                placeholder="nama@example.com"
                autocomplete="email"
                required
            >
            @error('email')
                <span class="field-error">{{ $message }}</span>
            @enderror
        </div>

        <div class="field field-full">
            <label for="role">Peran</label>
            <select id="role" name="role" class="select @error('role') input-error @enderror" required>
                @foreach (\App\Models\User::roleLabels() as $value => $label)
                    <option value="{{ $value }}" @selected($selectedRole === $value)>{{ $label }}</option>
                @endforeach
            </select>
            @if ($editingSelf)
                <span class="field-hint">Anda sedang mengubah akun sendiri. Peran sendiri tidak dapat diubah.</span>
            @endif
            @error('role')
                <span class="field-error">{{ $message }}</span>
            @enderror
        </div>

        <div class="field">
            <label for="password">
                Password
                @if ($editing)
                    <span class="field-hint">(opsional)</span>
                @endif
            </label>
            <input
                id="password"
                name="password"
                type="password"
                class="input @error('password') input-error @enderror"
                placeholder="{{ $editing ? 'Kosongkan jika tidak diubah' : 'Minimal 8 karakter' }}"
                autocomplete="new-password"
                @required(! $editing)
            >
            <span class="field-hint">
                {{ $editing ? 'Isi hanya jika ingin mengganti password.' : 'Minimal 8 karakter.' }}
            </span>
            @error('password')
                <span class="field-error">{{ $message }}</span>
            @enderror
        </div>

        <div class="field">
            <label for="password_confirmation">Konfirmasi password</label>
            <input
                id="password_confirmation"
                name="password_confirmation"
                type="password"
                class="input"
                placeholder="Ulangi password"
                autocomplete="new-password"
                @required(! $editing)
            >
        </div>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">
            {{ $editing ? 'Simpan Perubahan' : 'Simpan Pengguna' }}
        </button>
        <a href="{{ route('admin.users.index') }}" class="btn btn-ghost">Batal</a>
    </div>
</form>
