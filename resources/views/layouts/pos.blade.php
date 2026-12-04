<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Kasir') — {{ config('app.name') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="pos-body">
    <header class="pos-topbar">
        <div class="pos-topbar-left">
            <span class="brand-mark">KT</span>
            <div>
                <span class="brand-name">{{ config('app.name') }}</span>
                <span class="brand-sub">Point of Sale</span>
            </div>
        </div>

        <div class="pos-topbar-right">
            <span class="pos-user">Kasir: <strong>{{ auth()->user()->name }}</strong></span>
            <a href="{{ route('pos.history') }}" class="btn btn-secondary btn-small">Riwayat Hari Ini</a>
            <form method="POST" action="{{ route('logout') }}" class="inline-form">
                @csrf
                <button type="submit" class="btn btn-ghost btn-small">Keluar</button>
            </form>
        </div>
    </header>

    <main class="pos-main @yield('main-class')">
        @yield('content')
    </main>

    <div id="pos-toast" class="pos-toast hidden" role="status" aria-live="polite"></div>
    @stack('scripts')
</body>
</html>
