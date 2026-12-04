<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk — {{ config('app.name') }}</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="login-page">
    <div class="login-card">
        <div class="login-brand">
            <span class="brand-mark">KT</span>
            <div>
                <div class="login-title">{{ config('app.name') }}</div>
                <div class="login-subtitle">Aplikasi Kasir Internal</div>
            </div>
        </div>

        @include('partials.flash')

        <form method="POST" action="{{ route('login.store') }}" class="login-form" autocomplete="off">
            @csrf

            <div class="field">
                <label for="username">Username</label>
                <input
                    type="text"
                    id="username"
                    name="username"
                    class="input @error('username') is-invalid @enderror"
                    value="{{ old('username') }}"
                    autofocus
                    required
                >
                @error('username')
                    <span class="field-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="field">
                <label for="password">Password</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    class="input @error('password') is-invalid @enderror"
                    required
                >
                @error('password')
                    <span class="field-error">{{ $message }}</span>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary btn-block">Masuk</button>
        </form>

        <div class="login-footer">
            Akses internal — hubungi admin untuk akun
        </div>
    </div>
</body>
</html>
