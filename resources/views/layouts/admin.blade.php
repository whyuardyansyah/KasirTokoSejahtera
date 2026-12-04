<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — {{ config('app.name') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="admin-page">
<div class="app-shell">
    <header class="admin-header">
        <div class="admin-header-inner">
            <div class="admin-brand">
                <span class="brand-mark">KT</span>
                <div>
                    <span class="brand-name">{{ config('app.name') }}</span>
                    <span class="brand-sub">Admin Workspace</span>
                </div>
            </div>

            <div class="admin-user">
                <div class="admin-user-meta">
                    <span class="admin-user-name">{{ auth()->user()->name }}</span>
                    <span class="admin-user-role">{{ auth()->user()->role }}</span>
                </div>
                <span class="user-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
            </div>
        </div>
    </header>

    <div class="app-main">
        <main class="content">
            @include('partials.flash')
            @yield('content')
        </main>
    </div>

    <nav class="admin-dock" aria-label="Navigasi utama">
        <div class="dock-nav">
            <a href="{{ route('admin.dashboard') }}"
               class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <rect x="3" y="3" width="7" height="7" rx="1.5"></rect>
                    <rect x="14" y="3" width="7" height="7" rx="1.5"></rect>
                    <rect x="3" y="14" width="7" height="7" rx="1.5"></rect>
                    <rect x="14" y="14" width="7" height="7" rx="1.5"></rect>
                </svg>
                Dashboard
            </a>

            <a href="{{ route('admin.categories.index') }}"
               class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M4 5h6l2 2h8v12H4z"></path>
                    <path d="M4 9h16"></path>
                </svg>
                Kategori
            </a>

            <a href="{{ route('admin.products.index') }}"
               class="nav-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M3.5 7.5 12 3l8.5 4.5v9L12 21l-8.5-4.5z"></path>
                    <path d="M3.5 7.5 12 12l8.5-4.5"></path>
                    <path d="M12 12v9"></path>
                </svg>
                Produk
            </a>

            <a href="{{ route('admin.stocks.index') }}"
               class="nav-link {{ request()->routeIs('admin.stocks.*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M3 8h13v9H3z"></path>
                    <path d="M16 11h3l2 3v3h-5z"></path>
                    <circle cx="7" cy="18" r="2"></circle>
                    <circle cx="18" cy="18" r="2"></circle>
                </svg>
                Stok
            </a>

            <a href="{{ route('admin.users.index') }}"
               class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="9" cy="8" r="3.5"></circle>
                    <path d="M3 20a6 6 0 0 1 12 0"></path>
                    <path d="M17 11a3 3 0 1 0 0-6"></path>
                    <path d="M17 14a5 5 0 0 1 4 5"></path>
                </svg>
                Pengguna
            </a>

            <a href="{{ route('admin.reports.index') }}"
               class="nav-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M4 20V9"></path>
                    <path d="M10 20V4"></path>
                    <path d="M16 20v-7"></path>
                    <path d="M22 20H2"></path>
                </svg>
                Laporan
            </a>

            <span class="dock-separator" aria-hidden="true"></span>

            <form method="POST" action="{{ route('logout') }}" class="inline-form">
                @csrf
                <button type="submit" class="btn btn-ghost dock-logout" aria-label="Keluar">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M10 4H5v16h5"></path>
                        <path d="M14 8l4 4-4 4"></path>
                        <path d="M18 12H9"></path>
                    </svg>
                    Keluar
                </button>
            </form>
        </div>
    </nav>
</div>
@stack('scripts')
</body>
</html>
