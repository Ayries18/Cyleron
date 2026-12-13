<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Cyleron: Wear Your Move | Toko Baju Streetwear' }}</title>
    <meta name="description" content="{{ $metaDescription ?? 'Cyleron adalah brand fashion kasual streetwear modern. Kaos boxy 240 GSM, hoodie 330 GSM, kemeja kerja, celana cargo, dan aksesoris dengan pembayaran QRIS, VA, transfer manual, dan COD.' }}">

    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="min-h-screen flex flex-col">

    {{-- Flagship Store Navigation --}}
    <header class="bg-paper-hi/95 backdrop-blur-md border-b border-rule/80 sticky top-0 z-40">
        <div class="studio-shell h-16 flex items-center justify-between gap-2 sm:gap-4 lg:grid lg:grid-cols-[auto_1fr_auto] lg:items-center lg:gap-6">
            {{-- Left: Hamburger Menu & Brand Wordmark --}}
            <div class="flex items-center gap-2 sm:gap-3 shrink-0 min-w-0">
                <button
                    type="button"
                    id="nav-menu-toggle"
                    class="inline-flex items-center justify-center w-9 h-9 rounded-lg text-ink hover:bg-paper-2 active:scale-[0.96] transition-[background-color,transform] duration-150 cursor-pointer shrink-0"
                    aria-label="Buka menu navigasi"
                    aria-expanded="false"
                    aria-controls="mobile-drawer"
                >
                    <svg data-menu-open-icon class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M4 12h16M4 17h16" />
                    </svg>
                    <svg data-menu-close-icon class="w-5 h-5 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>

                <a href="{{ route('home') }}" class="flex items-center gap-2 sm:gap-3 no-underline shrink-0" aria-label="Cyleron Beranda">
                    <img src="{{ asset('images/brand/cyleron-logo.png') }}" alt="Cyleron Logo" width="36" height="36" class="w-7 h-7 sm:w-9 sm:h-9 object-cover shrink-0 rounded-card">
                    <span class="brand-wordmark brand-wordmark--nav whitespace-nowrap text-ink">CYLERON</span>
                </a>
            </div>

            {{-- Center: Desktop Direct Category Navigation --}}
            <nav aria-label="Navigasi kategori" class="hidden lg:flex items-center justify-center gap-5 xl:gap-7 min-w-0">
                @php $activeKat = request('kategori'); @endphp
                <a href="{{ route('catalog.index') }}" class="nav-link" @if (request()->routeIs('catalog.*') && ! $activeKat) aria-current="page" @endif>Katalog</a>
                <a href="{{ route('catalog.index', ['kategori' => 'kaos']) }}" class="nav-link" @if (request()->routeIs('catalog.*') && $activeKat === 'kaos') aria-current="page" @endif>Kaos</a>
                <a href="{{ route('catalog.index', ['kategori' => 'hoodie']) }}" class="nav-link" @if (request()->routeIs('catalog.*') && $activeKat === 'hoodie') aria-current="page" @endif>Hoodie</a>
                <a href="{{ route('catalog.index', ['kategori' => 'kemeja']) }}" class="nav-link" @if (request()->routeIs('catalog.*') && $activeKat === 'kemeja') aria-current="page" @endif>Kemeja</a>
                <a href="{{ route('catalog.index', ['kategori' => 'celana']) }}" class="nav-link" @if (request()->routeIs('catalog.*') && $activeKat === 'celana') aria-current="page" @endif>Celana</a>
                <a href="{{ route('catalog.index', ['kategori' => 'aksesoris']) }}" class="nav-link" @if (request()->routeIs('catalog.*') && $activeKat === 'aksesoris') aria-current="page" @endif>Aksesoris</a>
            </nav>

            {{-- Right: Integrated Search, Cart & Account Actions --}}
            <div class="flex items-center gap-2 sm:gap-3.5 shrink-0">
                <form action="{{ route('catalog.index') }}" method="GET" class="hidden md:block relative w-40 lg:w-44 xl:w-56">
                    <label for="nav-search" class="visually-hidden">Cari produk Cyleron</label>
                    <svg class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-muted" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    <input
                        id="nav-search"
                        type="search"
                        name="cari"
                        value="{{ request('cari') }}"
                        placeholder="Cari produk…"
                        class="w-full h-9 pl-9 pr-3 rounded-lg border border-rule/90 bg-paper-2/60 text-xs sm:text-sm text-ink placeholder:text-muted focus:bg-paper-hi focus:border-ink focus:ring-2 focus:ring-focus/30 focus:outline-none transition-colors"
                    >
                </form>

                <livewire:cart-badge />

                @auth
                    <a href="{{ route('account.wishlist') }}" class="hidden xl:inline-flex nav-link" @if (request()->routeIs('account.wishlist')) aria-current="page" @endif>Wishlist</a>
                    @if (auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="hidden md:inline-flex items-center justify-center h-8 px-3 rounded-lg border border-rule bg-paper-hi text-xs font-medium text-ink hover:bg-paper-2 no-underline transition-colors">Admin</a>
                    @endif
                    <a href="{{ route('account.profile') }}" class="inline-flex items-center gap-1.5 h-9 px-3 rounded-lg border border-rule/80 bg-paper-hi text-xs sm:text-sm font-medium text-ink hover:bg-paper-2 no-underline transition-colors whitespace-nowrap" @if (request()->routeIs('account.*')) aria-current="page" @endif>
                        {{ explode(' ', auth()->user()->name)[0] }}
                    </a>
                @else
                    <a href="{{ route('login') }}" class="inline-flex items-center justify-center h-9 px-3 sm:px-4 rounded-lg bg-ink text-paper text-xs font-semibold hover:bg-ink/90 active:scale-[0.985] no-underline transition-[background-color,transform] duration-150 shrink-0">Masuk</a>
                @endauth
            </div>
        </div>
    </header>

    {{-- Off-Canvas Slide-Over Navigation Drawer (Refined Editorial Navigation) --}}
    <div id="mobile-drawer" class="fixed inset-0 z-[100] hidden" role="dialog" aria-modal="true" aria-label="Menu navigasi Cyleron">
        <div data-drawer-backdrop class="absolute inset-0 bg-ink/35 backdrop-blur-[2px]"></div>

        <aside data-drawer-panel class="relative w-[340px] sm:w-[372px] max-w-[88vw] h-dvh max-h-dvh overflow-hidden bg-paper shadow-xl border-r border-rule/70 flex flex-col animate-slide-in-left">
            {{-- Drawer Header --}}
            <div class="px-6 h-16 flex items-center justify-between border-b border-rule/70 bg-paper-hi/90 shrink-0">
                <a href="{{ route('home') }}" class="flex items-center gap-2.5 no-underline" aria-label="Cyleron Beranda">
                    <img src="{{ asset('images/brand/cyleron-logo.png') }}" alt="Cyleron Logo" width="32" height="32" class="w-8 h-8 object-cover rounded-lg shrink-0">
                    <span class="brand-wordmark brand-wordmark--sm text-ink">CYLERON</span>
                </a>
                <button
                    type="button"
                    id="nav-drawer-close"
                    class="w-8 h-8 -mr-1.5 rounded-lg inline-flex items-center justify-center text-ink-2 hover:text-ink hover:bg-paper-2 active:scale-[0.97] transition-[color,background-color,transform] duration-150 cursor-pointer"
                    aria-label="Tutup menu navigasi"
                >
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            {{-- Drawer Scrollable Body (unified 24px optical left/right alignment) --}}
            <div class="flex-1 min-h-0 overflow-y-auto overscroll-contain drawer-scroll px-3 py-4 pb-6 space-y-5">
                {{-- Mobile Search --}}
                <form action="{{ route('catalog.index') }}" method="GET" class="px-3 md:hidden">
                    <label for="mobile-search" class="visually-hidden">Cari produk</label>
                    <div class="relative">
                        <svg class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-muted" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                        <input id="mobile-search" type="search" name="cari" value="{{ request('cari') }}" placeholder="Cari kaos, hoodie, cargo…" class="w-full h-10 pl-9 pr-3 rounded-lg border border-rule/80 bg-paper-hi text-sm text-ink placeholder:text-muted focus:border-ink focus:outline-none">
                    </div>
                </form>

                {{-- Koleksi --}}
                <div>
                    <div class="px-3 text-[10px] font-semibold uppercase tracking-[0.2em] text-muted mb-1.5">Koleksi</div>
                    @php
                        $isHome = request()->routeIs('home');
                        $isAllProducts = request()->routeIs('catalog.index') && ! request('kategori') && request('sort') !== 'terlaris';
                        $isBestSeller = request()->routeIs('catalog.index') && request('sort') === 'terlaris';
                    @endphp
                    <nav aria-label="Koleksi utama" class="space-y-0.5">
                        <a
                            href="{{ route('home') }}"
                            @class([
                                'group px-3 py-2 rounded-lg flex items-center justify-between text-sm no-underline transition-colors duration-150',
                                'bg-paper-2 text-ink font-semibold' => $isHome,
                                'font-medium text-ink-2 hover:bg-paper-2/60 hover:text-ink' => ! $isHome,
                            ])
                        >
                            <span>Beranda</span>
                            <svg @class(['w-4 h-4 transition-transform duration-150 group-hover:translate-x-0.5', 'text-accent-cta' => $isHome, 'text-muted group-hover:text-ink' => ! $isHome]) fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" /></svg>
                        </a>
                        <a
                            href="{{ route('catalog.index') }}"
                            @class([
                                'group px-3 py-2 rounded-lg flex items-center justify-between text-sm no-underline transition-colors duration-150',
                                'bg-paper-2 text-ink font-semibold' => $isAllProducts,
                                'font-medium text-ink-2 hover:bg-paper-2/60 hover:text-ink' => ! $isAllProducts,
                            ])
                        >
                            <span class="flex items-center gap-2.5">
                                <span>Semua Produk</span>
                                <span class="px-2 py-0.5 rounded-full bg-accent/12 text-accent-cta text-[10px] font-semibold uppercase tracking-[0.12em]">Drop 04</span>
                            </span>
                            <svg @class(['w-4 h-4 transition-transform duration-150 group-hover:translate-x-0.5', 'text-accent-cta' => $isAllProducts, 'text-muted group-hover:text-ink' => ! $isAllProducts]) fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" /></svg>
                        </a>
                        <a
                            href="{{ route('catalog.index', ['sort' => 'terlaris']) }}"
                            @class([
                                'group px-3 py-2 rounded-lg flex items-center justify-between text-sm no-underline transition-colors duration-150',
                                'bg-paper-2 text-ink font-semibold' => $isBestSeller,
                                'font-medium text-ink-2 hover:bg-paper-2/60 hover:text-ink' => ! $isBestSeller,
                            ])
                        >
                            <span>Produk Terlaris</span>
                            <svg @class(['w-4 h-4 transition-transform duration-150 group-hover:translate-x-0.5', 'text-accent-cta' => $isBestSeller, 'text-muted group-hover:text-ink' => ! $isBestSeller]) fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" /></svg>
                        </a>
                    </nav>
                </div>

                {{-- Kategori dengan Mini Thumbnail Produk --}}
                <div>
                    <div class="px-3 text-[10px] font-semibold uppercase tracking-[0.2em] text-muted mb-1.5">Kategori Pakaian</div>
                    <div class="space-y-1">
                        @php
                            $drawerCategories = [
                                ['slug' => 'kaos', 'name' => 'Kaos', 'sub' => 'Heavyweight 240 GSM', 'img' => 'images/products/boxy-tee-charcoal.jpg'],
                                ['slug' => 'hoodie', 'name' => 'Hoodie', 'sub' => 'Cotton Fleece 330 GSM', 'img' => 'images/products/core-hoodie-black.jpg'],
                                ['slug' => 'kemeja', 'name' => 'Kemeja', 'sub' => 'Work &amp; Camp Collar', 'img' => 'images/products/ripstop-shirt-khaki.jpg'],
                                ['slug' => 'celana', 'name' => 'Celana', 'sub' => 'Cargo &amp; Carpenter Denim', 'img' => 'images/products/cargo-pants-olive.jpg'],
                                ['slug' => 'aksesoris', 'name' => 'Aksesori', 'sub' => 'Cap &amp; Crossbody Sling', 'img' => 'images/products/ripstop-cap-charcoal.jpg'],
                            ];
                        @endphp
                        @foreach ($drawerCategories as $dCat)
                            @php
                                $isActiveCategory = request()->routeIs('catalog.index') && request('kategori') === $dCat['slug'];
                            @endphp
                            <a
                                href="{{ route('catalog.index', ['kategori' => $dCat['slug']]) }}"
                                @class([
                                    'group flex items-center gap-3 px-3 py-1.5 rounded-lg border no-underline transition-[background-color,border-color] duration-150',
                                    'bg-paper-2 border-rule/80' => $isActiveCategory,
                                    'border-transparent hover:bg-paper-2/60 hover:border-rule/50 active:bg-paper-2' => ! $isActiveCategory,
                                ])
                                @if ($isActiveCategory) aria-current="page" @endif
                            >
                                <div class="w-10 h-10 rounded-lg overflow-hidden bg-paper-hi shrink-0 border border-rule/60 p-0.5">
                                    <img src="{{ asset($dCat['img']) }}" alt="{{ $dCat['name'] }}" width="40" height="40" class="w-full h-full object-cover rounded-[5px] transition-transform duration-200 group-hover:scale-105">
                                </div>
                                <div class="flex-1 min-w-0">
                                    <div class="text-[13.5px] font-semibold text-ink leading-tight">{{ $dCat['name'] }}</div>
                                    <div class="text-[11.5px] text-muted leading-tight truncate mt-0.5">{!! $dCat['sub'] !!}</div>
                                </div>
                                <svg @class([
                                    'w-4 h-4 transition-[color,transform] duration-150 group-hover:translate-x-0.5 shrink-0',
                                    'text-accent-cta' => $isActiveCategory,
                                    'text-muted group-hover:text-ink' => ! $isActiveCategory,
                                ]) fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                                </svg>
                            </a>
                        @endforeach
                    </div>
                </div>

                {{-- Akun & Bantuan --}}
                <div class="px-3">
                    <div class="pt-3 border-t border-rule/60 space-y-0.5">
                        @auth
                            <div class="px-3 text-[10px] font-semibold uppercase tracking-[0.2em] text-muted pb-1">Akun Saya</div>
                            <a href="{{ route('account.orders') }}" class="px-3 py-2 -mx-3 rounded-lg flex items-center justify-between text-sm text-ink-2 hover:text-ink hover:bg-paper-2/60 no-underline transition-colors">
                                <span>Pesanan &amp; Lacak Resi</span>
                                <svg class="w-4 h-4 text-muted" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" /></svg>
                            </a>
                            <a href="{{ route('account.wishlist') }}" class="px-3 py-2 -mx-3 rounded-lg flex items-center justify-between text-sm text-ink-2 hover:text-ink hover:bg-paper-2/60 no-underline transition-colors">
                                <span>Wishlist</span>
                                <svg class="w-4 h-4 text-muted" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" /></svg>
                            </a>
                            <a href="{{ route('account.profile') }}" class="px-3 py-2 -mx-3 rounded-lg flex items-center justify-between text-sm text-ink-2 hover:text-ink hover:bg-paper-2/60 no-underline transition-colors">
                                <span>Profil &amp; Alamat</span>
                                <svg class="w-4 h-4 text-muted" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" /></svg>
                            </a>
                            @if (auth()->user()->isAdmin())
                                <a href="{{ route('admin.dashboard') }}" class="px-3 py-2 -mx-3 rounded-lg flex items-center justify-between text-sm font-semibold text-accent-cta hover:bg-paper-2/60 no-underline transition-colors">
                                    <span>Admin Studio</span>
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" /></svg>
                                </a>
                            @endif
                        @endauth

                        <a
                            href="https://wa.me/{{ config('cyleron.brand.whatsapp') }}?text={{ urlencode('Halo Admin Cyleron, saya ingin bertanya tentang produk.') }}"
                            target="_blank"
                            rel="noopener"
                            class="px-3 py-2 -mx-3 rounded-lg flex items-center justify-between text-sm text-ink-2 hover:text-ink hover:bg-paper-2/60 no-underline transition-colors"
                        >
                            <span>Bantuan WhatsApp CS</span>
                            <span class="text-xs text-muted">09:00–21:00</span>
                        </a>
                    </div>
                </div>
            </div>

            {{-- Sticky Drawer Footer --}}
            <div class="px-6 py-4 border-t border-rule/70 bg-paper-hi shrink-0 space-y-2.5">
                @auth
                    <div class="flex items-center justify-between gap-3">
                        <div class="text-xs text-ink-2 truncate">Halo, <strong class="text-ink">{{ explode(' ', auth()->user()->name)[0] }}</strong></div>
                        <a href="{{ route('account.orders') }}" class="text-xs font-semibold text-ink hover:text-accent-cta underline underline-offset-2 shrink-0 transition-colors">Lihat Pesanan</a>
                    </div>
                @else
                    <div class="flex items-center gap-2.5">
                        <a href="{{ route('login') }}" class="inline-flex items-center justify-center flex-1 h-10 px-4 rounded-lg bg-ink text-paper text-xs font-semibold hover:bg-ink/90 active:scale-[0.985] no-underline transition-[background-color,transform] duration-150">Masuk</a>
                        <a href="{{ route('register') }}" class="inline-flex items-center justify-center flex-1 h-10 px-4 rounded-lg border border-rule/90 bg-paper-hi text-ink text-xs font-semibold hover:border-ink/40 hover:bg-paper-2 active:scale-[0.985] no-underline transition-[background-color,border-color,transform] duration-150">Daftar Akun</a>
                    </div>
                @endauth
                <div class="text-[10px] uppercase tracking-[0.18em] text-muted text-center">CYLERON &middot; Wear Your Move</div>
            </div>
        </aside>
    </div>

    {{-- Flash Messages --}}
    @if (session('success') || session('error') || session('info'))
        <div class="studio-shell pt-5">
            @if (session('success'))
                <div class="p-4 text-sm rule-ink-top rule-bottom bg-status-done-bg text-status-done-ink">
                    {{ session('success') }}
                </div>
            @endif
            @if (session('error'))
                <div class="p-4 text-sm rule-ink-top rule-bottom bg-status-cancel-bg text-status-cancel-ink">
                    {{ session('error') }}
                </div>
            @endif
            @if (session('info'))
                <div class="p-4 text-sm rule-ink-top rule-bottom bg-status-pending-bg text-status-pending-ink">
                    {{ session('info') }}
                </div>
            @endif
        </div>
    @endif

    {{-- Main Page Content --}}
    <main class="flex-1">
        {{ $slot }}
    </main>

    {{-- Premium Editorial Dark Footer --}}
    <footer class="bg-ink text-paper mt-16 lg:mt-20 border-t border-paper/10">
        <div class="studio-shell py-16 lg:py-20 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-10 lg:gap-8">
            <div class="sm:col-span-2 lg:col-span-5 lg:pr-10 space-y-5">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-3 no-underline group">
                    <img src="{{ asset('images/brand/cyleron-logo.png') }}" alt="Cyleron Logo" width="36" height="36" class="w-9 h-9 object-cover shrink-0 rounded-lg border border-paper/15">
                    <span class="brand-wordmark text-paper text-lg tracking-[0.18em]">CYLERON</span>
                </a>
                <p class="text-sm text-paper/65 max-w-[36ch] leading-[1.7]">
                    Siluet streetwear modern dengan material pilihan dan detail presisi untuk gerak harian Anda.
                </p>
                <div class="inline-flex items-center gap-2.5 text-[10px] font-semibold uppercase tracking-[0.24em] text-accent/90 pt-0.5">
                    <span class="w-4 h-px bg-accent/80 inline-block" aria-hidden="true"></span>
                    <span>Wear Your Move</span>
                </div>
            </div>

            <div class="lg:col-span-2 space-y-4">
                <h2 class="text-[10px] font-semibold uppercase tracking-[0.22em] text-paper/45">Koleksi</h2>
                <ul class="space-y-2.5 text-[13.5px]">
                    <li><a href="{{ route('catalog.index', ['kategori' => 'kaos']) }}" class="text-paper/75 hover:text-accent no-underline transition-colors duration-200 inline-block">Kaos</a></li>
                    <li><a href="{{ route('catalog.index', ['kategori' => 'hoodie']) }}" class="text-paper/75 hover:text-accent no-underline transition-colors duration-200 inline-block">Hoodie</a></li>
                    <li><a href="{{ route('catalog.index', ['kategori' => 'kemeja']) }}" class="text-paper/75 hover:text-accent no-underline transition-colors duration-200 inline-block">Kemeja</a></li>
                    <li><a href="{{ route('catalog.index', ['kategori' => 'celana']) }}" class="text-paper/75 hover:text-accent no-underline transition-colors duration-200 inline-block">Celana</a></li>
                    <li><a href="{{ route('catalog.index', ['kategori' => 'aksesoris']) }}" class="text-paper/75 hover:text-accent no-underline transition-colors duration-200 inline-block">Aksesori</a></li>
                </ul>
            </div>

            <div class="lg:col-span-2 space-y-4">
                <h2 class="text-[10px] font-semibold uppercase tracking-[0.22em] text-paper/45">Belanja &amp; Akun</h2>
                <ul class="space-y-2.5 text-[13.5px]">
                    <li><a href="{{ route('catalog.index') }}" class="text-paper/75 hover:text-accent no-underline transition-colors duration-200 inline-block">Semua Koleksi</a></li>
                    <li><a href="{{ route('cart.index') }}" class="text-paper/75 hover:text-accent no-underline transition-colors duration-200 inline-block">Keranjang</a></li>
                    @auth
                        <li><a href="{{ route('account.orders') }}" class="text-paper/75 hover:text-accent no-underline transition-colors duration-200 inline-block">Pesanan &amp; Lacak Resi</a></li>
                        <li><a href="{{ route('account.wishlist') }}" class="text-paper/75 hover:text-accent no-underline transition-colors duration-200 inline-block">Wishlist</a></li>
                    @else
                        <li><a href="{{ route('login') }}" class="text-paper/75 hover:text-accent no-underline transition-colors duration-200 inline-block">Masuk</a></li>
                        <li><a href="{{ route('register') }}" class="text-paper/75 hover:text-accent no-underline transition-colors duration-200 inline-block">Daftar</a></li>
                    @endauth
                </ul>
            </div>

            <div class="sm:col-span-2 lg:col-span-3 space-y-4">
                <h2 class="text-[10px] font-semibold uppercase tracking-[0.22em] text-paper/45">Studio &amp; Kontak</h2>
                <div class="space-y-2 text-[13.5px]">
                    <p class="text-paper/65 leading-relaxed max-w-[28ch]">{{ config('cyleron.brand.origin_address') }}</p>
                    <p>
                        <a href="mailto:{{ config('cyleron.brand.email') }}" class="inline-block text-paper/85 hover:text-accent no-underline transition-colors duration-200">
                            {{ config('cyleron.brand.email') }}
                        </a>
                    </p>
                </div>
                <div class="pt-2">
                    <a
                        href="https://wa.me/{{ config('cyleron.brand.whatsapp') }}?text={{ urlencode('Halo Admin Cyleron, saya ingin bertanya tentang produk.') }}"
                        target="_blank"
                        rel="noopener"
                        class="group inline-flex items-center justify-center gap-2.5 h-9 px-4 rounded-full border border-paper/15 text-xs font-medium tracking-wide text-paper/90 hover:border-accent hover:text-accent no-underline transition-colors duration-200"
                    >
                        <span>Layanan WhatsApp</span>
                        <span class="transition-transform duration-200 group-hover:translate-x-0.5" aria-hidden="true">→</span>
                    </a>
                </div>
            </div>
        </div>

        <div class="border-t border-paper/8">
            <div class="studio-shell py-6 flex flex-col lg:flex-row lg:items-center justify-between gap-3 text-[11px] tracking-wide leading-relaxed text-paper/40">
                <span>&copy; {{ date('Y') }} CYLERON Indonesia. Seluruh hak cipta dilindungi.</span>
                <p data-credits class="lg:text-right">
                    Foto:
                    <a href="https://commons.wikimedia.org/wiki/File:Cloth-roll.jpg" target="_blank" rel="noopener" class="underline decoration-paper/20 underline-offset-2 hover:text-paper/75 transition-colors">Samanthafara</a>,
                    <a href="https://commons.wikimedia.org/wiki/File:Jeansfabric.jpg" target="_blank" rel="noopener" class="underline decoration-paper/20 underline-offset-2 hover:text-paper/75 transition-colors">Thegreenj</a>,
                    <a href="https://commons.wikimedia.org/wiki/File:Tailor%C2%B4s_shop_-_Werkstatt_2.jpg" target="_blank" rel="noopener" class="underline decoration-paper/20 underline-offset-2 hover:text-paper/75 transition-colors">Wolfgang Sauber</a>,
                    <a href="https://commons.wikimedia.org/wiki/File:Woman_sewing_a_face_mask_with_a_Singer_machine_14.jpg" target="_blank" rel="noopener" class="underline decoration-paper/20 underline-offset-2 hover:text-paper/75 transition-colors">Tadeáš Bednarz</a>
                    &middot; Wikimedia Commons
                </p>
            </div>
        </div>
    </footer>

    <script>
        (() => {
            const toggle = document.getElementById('nav-menu-toggle');
            const drawer = document.getElementById('mobile-drawer');
            const closeBtn = document.getElementById('nav-drawer-close');
            const backdrop = drawer?.querySelector('[data-drawer-backdrop]');
            const openIcon = toggle?.querySelector('[data-menu-open-icon]');
            const closeIcon = toggle?.querySelector('[data-menu-close-icon]');
            if (!toggle || !drawer) return;

            const lockScroll = (locked) => {
                const root = document.documentElement;
                if (locked) {
                    const scrollbarWidth = window.innerWidth - root.clientWidth;
                    root.style.paddingRight = scrollbarWidth > 0 ? `${scrollbarWidth}px` : '';
                    root.style.overflow = 'hidden';
                    document.body.style.overflow = 'hidden';
                } else {
                    root.style.overflow = '';
                    root.style.paddingRight = '';
                    document.body.style.overflow = '';
                }
            };

            const setOpen = (open, restoreFocus = true) => {
                const wasOpen = !drawer.classList.contains('hidden');
                drawer.classList.toggle('hidden', !open);
                lockScroll(open);
                toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
                if (openIcon && closeIcon) {
                    openIcon.classList.toggle('hidden', open);
                    closeIcon.classList.toggle('hidden', !open);
                }
                if (open && !wasOpen) {
                    requestAnimationFrame(() => closeBtn?.focus({ preventScroll: true }));
                } else if (!open && wasOpen && restoreFocus) {
                    toggle.focus({ preventScroll: true });
                }
            };

            toggle.addEventListener('click', () => {
                setOpen(drawer.classList.contains('hidden'));
            });

            closeBtn?.addEventListener('click', () => setOpen(false));
            backdrop?.addEventListener('click', () => setOpen(false));

            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && !drawer.classList.contains('hidden')) {
                    setOpen(false);
                }
            });

            window.addEventListener('pageshow', () => {
                if (!drawer.classList.contains('hidden')) {
                    setOpen(false, false);
                } else {
                    lockScroll(false);
                }
            });
        })();
    </script>
    @livewireScripts
</body>
</html>
