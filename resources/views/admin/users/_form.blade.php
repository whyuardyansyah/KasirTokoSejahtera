@php($editing = isset($user))

<div class="form-grid">
    <div class="field">
        <label for="name">Nama Lengkap</label>
        <input type="text" id="name" name="name"
               class="input @error('name') is-invalid @enderror"
               value="{{ old('name', $user->name ?? '') }}" maxlength="100" required>
        @error('name')
            <span class="field-error">{{ $message }}</span>
        @enderror
    </div>

    <div class="field">
        <label for="username">Username</label>
        <input type="text" id="username" name="username"
               class="input mono @error('username') is-invalid @enderror"
               value="{{ old('username', $user->username ?? '') }}" maxlength="50" required>
        <span class="field-hint">Huruf, angka, strip, dan garis bawah.</span>
        @error('username')
            <span class="field-error">{{ $message }}</span>
        @enderror
    </div>

    <div class="field">
        <label for="password">
            {{ $editing ? 'Password Baru' : 'Password' }}
            @if ($editing)
                <span class="optional">(opsional)</span>
            @endif
        </label>
        <input type="password" id="password" name="password"
               class="input @error('password') is-invalid @enderror"
               minlength="6" autocomplete="new-password"
               @if (! $editing) required @endif>
        <span class="field-hint">
            {{ $editing ? 'Kosongkan bila password tidak diubah.' : 'Minimal 6 karakter.' }}
        </span>
        @error('password')
            <span class="field-error">{{ $message }}</span>
        @enderror
    </div>

    <div class="field">
        <label for="role">Role</label>
        <select id="role" name="role" class="select @error('role') is-invalid @enderror" required>
            <option value="kasir" @selected(old('role', $user->role ?? 'kasir') === 'kasir')>Kasir</option>
            <option value="admin" @selected(old('role', $user->role ?? 'kasir') === 'admin')>Admin</option>
        </select>
        @error('role')
            <span class="field-error">{{ $message }}</span>
        @enderror
    </div>

    <div class="field span-2">
        <label>Status Akun</label>
        <label class="checkbox">
            <input type="checkbox" name="is_active" value="1"
                   @checked(old('is_active', $user->is_active ?? true))>
            Akun aktif dan dapat login
        </label>
    </div>
</div>

@if ($editing && $user->id === auth()->id())
    <div class="muted-note section-gap">
        Anda sedang mengedit akun sendiri. Role dan status akun tidak dapat diturunkan/dinonaktifkan.
    </div>
@endif
