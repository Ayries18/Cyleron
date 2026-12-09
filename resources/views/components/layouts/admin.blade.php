<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Admin Panel — Cyleron' }}</title>

    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col lg:flex-row">
    {{-- Studio Ink Sidebar --}}
    <aside class="no-print proof-ink w-full lg:w-64 flex flex-col shrink-0">
        <div class="px-5 h-16 flex items-center justify-between" style="border-bottom: var(--rule-hair) solid color-mix(in oklab, var(--color-paper) 16%, transparent);">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5 no-underline">
                <img src="{{ asset('images/brand/cyleron-logo.png') }}" alt="Cyleron Logo" width="36" height="36" class="w-9 h-9 object-cover shrink-0" style="border-radius: var(--radius-card); border: var(--rule-hair) solid color-mix(in oklab, var(--color-paper) 22%, transparent);">
                <div>
                    <div class="brand-wordmark brand-wordmark--sm" style="color: var(--color-paper);">CYLERON</div>
                    <div class="text-xs mt-1" style="color: var(--color-paper-3);">Admin Studio</div>
                </div>
            </a>
            <button type="button" onclick="document.getElementById('admin-nav').classList.toggle('hidden')" class="lg:hidden btn btn--quiet btn--sm">
                Menu
            </button>
        </div>

        <nav id="admin-nav" aria-label="Menu Admin" class="hidden lg:flex flex-col flex-1 p-4 space-y-1 text-sm font-medium">
            @php
                $navItems = [
                    ['route' => 'admin.dashboard', 'match' => 'admin.dashboard', 'label' => 'Dashboard'],
                    ['route' => 'admin.orders.index', 'match' => 'admin.orders.*', 'label' => 'Pesanan dan resi'],
                    ['route' => 'admin.products.index', 'match' => 'admin.products.*', 'label' => 'Produk dan varian'],
                    ['route' => 'admin.categories.index', 'match' => 'admin.categories.*', 'label' => 'Kategori'],
                    ['route' => 'admin.banners.index', 'match' => 'admin.banners.*', 'label' => 'Banner beranda'],
                    ['route' => 'admin.promos.index', 'match' => 'admin.promos.*', 'label' => 'Kode promo'],
                    ['route' => 'admin.reviews.index', 'match' => 'admin.reviews.*', 'label' => 'Ulasan pembeli'],
                    ['route' => 'admin.reports.index', 'match' => 'admin.reports.*', 'label' => 'Laporan penjualan'],
                    ['route' => 'admin.users.index', 'match' => 'admin.users.*', 'label' => 'Pengguna'],
                ];
            @endphp

            @foreach ($navItems as $nav)
                @php $active = request()->routeIs($nav['match']); @endphp
                <a
                    href="{{ route($nav['route']) }}"
                    class="px-3.5 py-2.5 no-underline"
                    style="border-radius: var(--radius-card); background: {{ $active ? 'var(--color-accent)' : 'transparent' }}; color: {{ $active ? 'var(--color-accent-ink)' : 'var(--color-paper-2)' }};"
                >
                    {{ $nav['label'] }}
                </a>
            @endforeach

            <div class="pt-4 mt-4 space-y-2" style="border-top: var(--rule-hair) solid color-mix(in oklab, var(--color-paper) 16%, transparent);">
                <a href="{{ route('home') }}" class="btn btn--quiet btn--sm w-full">
                    Lihat toko depan
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full px-3.5 py-2 text-xs text-left cursor-pointer" style="color: var(--color-paper-3);">
                        Keluar
                    </button>
                </form>
            </div>
        </nav>
    </aside>

    {{-- Main Workspace --}}
    <div class="flex-1 min-w-0 flex flex-col">
        <header class="no-print proof h-16 px-6 flex items-center justify-between rule-bottom">
            <h1 class="font-display text-xl" style="color: var(--color-ink);">{{ $heading ?? 'Admin Panel' }}</h1>
            <div class="caption-copy">
                Masuk sebagai <strong style="color: var(--color-ink);">{{ auth()->user()?->name }}</strong>
            </div>
        </header>

        <main class="p-4 sm:p-6 lg:p-8 flex-1">
            @if (session('success'))
                <div class="no-print mb-5 p-4 text-sm rule-ink-top rule-bottom" style="background: var(--color-status-done-bg); color: var(--color-status-done-ink);">
                    {{ session('success') }}
                </div>
            @endif
            @if (session('error'))
                <div class="no-print mb-5 p-4 text-sm rule-ink-top rule-bottom" style="background: var(--color-status-cancel-bg); color: var(--color-status-cancel-ink);">
                    {{ session('error') }}
                </div>
            @endif
            @if (session('info'))
                <div class="no-print mb-5 p-4 text-sm rule-ink-top rule-bottom" style="background: var(--color-status-pending-bg); color: var(--color-status-pending-ink);">
                    {{ session('info') }}
                </div>
            @endif

            {{ $slot }}
        </main>
    </div>
</body>
</html>
