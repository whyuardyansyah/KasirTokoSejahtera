<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk — {{ config('app.name') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="login-page">
    <div class="login-card">
        <aside class="login-aside" aria-hidden="true">
            <div>
                <div style="display:flex;align-items:center;gap:11px;">
                    <span class="brand-mark">KT</span>
                    <div>
                        <span class="brand-name">{{ config('app.name') }}</span>
                        <span class="brand-sub">Internal POS System</span>
                    </div>
                </div>
                <h2 class="login-aside-title">Kasir rapi,<br>operasional terkendali.</h2>
                <p class="login-aside-copy">Kelola transaksi, stok, dan laporan dalam satu ruang kerja yang bersih untuk admin dan kasir.</p>
            </div>
            <div class="login-aside-tag">Akses internal terenkripsi</div>
        </aside>

        <main class="login-panel">
            <div class="login-brand">
                <span class="brand-mark">KT</span>
                <div>
                    <div class="login-title">{{ config('app.name') }}</div>
                    <div class="login-subtitle">Aplikasi Kasir Internal</div>
                </div>
            </div>

            <p class="eyebrow">Selamat datang</p>
            <h1 class="login-title">Masuk ke akun Anda</h1>
            <p class="text-secondary" style="margin-top:6px;font-size:12.5px;">Gunakan username dan password yang diberikan admin.</p>

            <div style="margin-top:18px;">
                @include('partials.flash')
            </div>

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
                        autocomplete="username"
                        autofocus
                        required
                    >
                    @error('username')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="field">
                    <label for="password">Password</label>
                    <div class="password-wrap">
                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="input @error('password') is-invalid @enderror"
                            autocomplete="current-password"
                            required
                        >
                        <button type="button" class="password-toggle" id="toggle-password" aria-controls="password" aria-pressed="false">Tampilkan</button>
                    </div>
                    @error('password')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary btn-block">Masuk</button>
            </form>

            <div class="login-footer">
                Akses internal — hubungi admin untuk akun
            </div>
        </main>
    </div>

    <script>
        (function () {
            var toggle = document.getElementById('toggle-password');
            var password = document.getElementById('password');

            if (!toggle || !password) {
                return;
            }

            toggle.addEventListener('click', function () {
                var hidden = password.type === 'password';
                password.type = hidden ? 'text' : 'password';
                toggle.textContent = hidden ? 'Sembunyikan' : 'Tampilkan';
                toggle.setAttribute('aria-pressed', String(hidden));
            });
        })();
    </script>
</body>
</html>
