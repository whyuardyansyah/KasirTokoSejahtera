<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>403 — Akses Ditolak</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="login-page">
    <div class="login-card">
        <div class="login-brand">
            <span class="brand-mark">KT</span>
            <div>
                <div class="login-title">Akses Ditolak</div>
                <div class="login-subtitle">403 Forbidden</div>
            </div>
        </div>

        <p class="text-secondary" style="font-size: 13px; margin-bottom: 18px;">
            Akun Anda tidak memiliki hak akses ke halaman ini. Silakan kembali ke halaman utama
            sesuai role Anda.
        </p>

        @auth
            <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('pos.index') }}"
               class="btn btn-primary btn-block">Kembali ke Halaman Utama</a>
        @else
            <a href="{{ route('login') }}" class="btn btn-primary btn-block">Ke Halaman Login</a>
        @endauth
    </div>
</body>
</html>
