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
        <div class="studio-shell h-16 flex items-center justify-between gap-3 lg:gap-6">
            {{-- Left: Hamburger Menu & Brand Wordmark --}}
            <div class="flex items-center gap-2.5 sm:gap-3 shrink-0 min-w-0">
                <button
                    type="button"
                    id="nav-menu-toggle"
                    class="inline-flex items-center justify-center w-9 h-9 rounded-lg text-ink hover:bg-paper-2 transition-colors cursor-pointer shrink-0"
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

                <a href="{{ route('home') }}" class="flex items-center gap-2.5 sm:gap-3 no-underline shrink-0" aria-label="Cyleron Beranda">
                    <img src="{{ asset('images/brand/cyleron-logo.png') }}" alt="Cyleron Logo" width="36" height="36" class="w-8 h-8 sm:w-9 sm:h-9 object-cover shrink-0 rounded-card">
                    <span class="brand-wordmark brand-wordmark--nav whitespace-nowrap text-ink">CYLERON</span>
                </a>
            </div>

            {{-- Center: Desktop Direct Category Navigation --}}
            <nav aria-label="Navigasi kategori" class="hidden lg:flex items-center gap-5 xl:gap-6 shrink-0">
                @php $activeKat = request('kategori'); @endphp
                <a href="{{ route('catalog.index') }}" class="nav-link" @if (request()->routeIs('catalog.*') && ! $activeKat) aria-current="page" @endif>Katalog</a>
                <a href="{{ route('catalog.index', ['kategori' => 'kaos']) }}" class="nav-link" @if (request()->routeIs('catalog.*') && $activeKat === 'kaos') aria-current="page" @endif>Kaos</a>
                <a href="{{ route('catalog.index', ['kategori' => 'hoodie']) }}" class="nav-link" @if (request()->routeIs('catalog.*') && $activeKat === 'hoodie') aria-current="page" @endif>Hoodie</a>
                <a href="{{ route('catalog.index', ['kategori' => 'kemeja']) }}" class="nav-link" @if (request()->routeIs('catalog.*') && $activeKat === 'kemeja') aria-current="page" @endif>Kemeja</a>
                <a href="{{ route('catalog.index', ['kategori' => 'celana']) }}" class="nav-link" @if (request()->routeIs('catalog.*') && $activeKat === 'celana') aria-current="page" @endif>Celana</a>
                <a href="{{ route('catalog.index', ['kategori' => 'aksesoris']) }}" class="nav-link" @if (request()->routeIs('catalog.*') && $activeKat === 'aksesoris') aria-current="page" @endif>Aksesoris</a>
            </nav>

            {{-- Right: Integrated Search, Cart & Account Actions --}}
            <div class="flex items-center gap-2.5 sm:gap-4 shrink-0">
                <form action="{{ route('catalog.index') }}" method="GET" class="hidden md:block relative w-44 xl:w-60">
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
                    <a href="{{ route('login') }}" class="inline-flex items-center justify-center h-9 px-3.5 sm:px-4 rounded-lg bg-ink text-paper text-xs font-semibold hover:bg-ink/90 no-underline transition-colors shrink-0">Masuk</a>
                @endauth
            </div>
        </div>
    </header>

    {{-- Off-Canvas Slide-Over Navigation Drawer (Clothing Flagship Style) --}}
    <div id="mobile-drawer" class="fixed inset-0 z-50 hidden" role="dialog" aria-modal="true" aria-label="Menu navigasi Cyleron">
        <div data-drawer-backdrop class="absolute inset-0 bg-ink/40 backdrop-blur-[2px]"></div>

        <aside data-drawer-panel class="relative w-[340px] sm:w-[380px] max-w-[88vw] h-full bg-paper-hi shadow-2xl border-r border-rule/80 flex flex-col animate-slide-in-left">
            {{-- Drawer Header --}}
            <div class="px-6 h-16 flex items-center justify-between border-b border-rule/80 shrink-0">
                <a href="{{ route('home') }}" class="flex items-center gap-2.5 no-underline" aria-label="Cyleron Beranda">
                    <img src="{{ asset('images/brand/cyleron-logo.png') }}" alt="Cyleron Logo" width="32" height="32" class="w-8 h-8 object-cover rounded-card shrink-0">
                    <span class="brand-wordmark brand-wordmark--sm text-ink">CYLERON</span>
                </a>
                <button
                    type="button"
                    id="nav-drawer-close"
                    class="w-9 h-9 rounded-lg inline-flex items-center justify-center text-ink-2 hover:text-ink hover:bg-paper-2 transition-colors cursor-pointer"
                    aria-label="Tutup menu navigasi"
                >
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            {{-- Drawer Scrollable Body --}}
            <div class="flex-1 overflow-y-auto px-6 py-5 space-y-6">
                {{-- Mobile Search --}}
                <form action="{{ route('catalog.index') }}" method="GET" class="md:hidden">
                    <label for="mobile-search" class="visually-hidden">Cari produk</label>
                    <div class="relative">
                        <svg class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-muted" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                        <input id="mobile-search" type="search" name="cari" value="{{ request('cari') }}" placeholder="Cari kaos, hoodie, cargo…" class="w-full h-10 pl-9 pr-3 rounded-lg border border-rule bg-paper-2/60 text-sm text-ink placeholder:text-muted focus:bg-paper-hi focus:border-ink focus:outline-none">
                    </div>
                </form>

                {{-- Koleksi --}}
                <div>
                    <div class="text-[11px] font-semibold uppercase tracking-[0.16em] text-muted mb-2">Koleksi</div>
                    <div class="divide-y divide-rule/60 border-y border-rule/60">
                        <a href="{{ route('home') }}" class="py-3 flex items-center justify-between text-sm font-medium text-ink hover:text-accent no-underline transition-colors">
                            <span>Beranda</span>
                            <svg class="w-4 h-4 text-muted" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" /></svg>
                        </a>
                        <a href="{{ route('catalog.index') }}" class="py-3 flex items-center justify-between text-sm font-medium text-ink hover:text-accent no-underline transition-colors">
                            <span class="flex items-center gap-2">
                                <span>Semua Produk</span>
                                <span class="px-2 py-0.5 rounded-full bg-accent/12 text-accent text-[10px] font-semibold uppercase tracking-wider">Drop 04</span>
                            </span>
                            <svg class="w-4 h-4 text-muted" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" /></svg>
                        </a>
                        <a href="{{ route('catalog.index', ['sort' => 'terlaris']) }}" class="py-3 flex items-center justify-between text-sm font-medium text-ink hover:text-accent no-underline transition-colors">
                            <span>Produk Terlaris</span>
                            <svg class="w-4 h-4 text-muted" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" /></svg>
                        </a>
                    </div>
                </div>

                {{-- Kategori dengan Mini Thumbnail Produk --}}
                <div>
                    <div class="text-[11px] font-semibold uppercase tracking-[0.16em] text-muted mb-3">Kategori Pakaian</div>
                    <div class="space-y-1.5">
                        @php
                            $drawerCategories = [
                                ['slug' => 'kaos', 'name' => 'Kaos', 'sub' => 'Heavyweight 240 GSM', 'img' => 'images/products/boxy-tee-charcoal.jpg'],
                                ['slug' => 'hoodie', 'name' => 'Hoodie', 'sub' => 'Cotton Fleece 330 GSM', 'img' => 'images/products/core-hoodie-black.jpg'],
                                ['slug' => 'kemeja', 'name' => 'Kemeja', 'sub' => 'Work &amp; Camp Collar', 'img' => 'images/products/ripstop-shirt-khaki.jpg'],
                                ['slug' => 'celana', 'name' => 'Celana', 'sub' => 'Cargo &amp; Carpenter Denim', 'img' => 'images/products/cargo-pants-olive.jpg'],
                                ['slug' => 'aksesoris', 'name' => 'Aksesoris', 'sub' => 'Cap &amp; Crossbody Sling', 'img' => 'images/products/ripstop-cap-charcoal.jpg'],
                            ];
                        @endphp
                        @foreach ($drawerCategories as $dCat)
                            <a href="{{ route('catalog.index', ['kategori' => $dCat['slug']]) }}" class="group flex items-center gap-3 p-2 -mx-2 rounded-lg hover:bg-paper-2/70 no-underline transition-colors">
                                <div class="w-10 h-12 rounded overflow-hidden bg-paper-2 shrink-0 border border-rule/70">
                                    <img src="{{ asset($dCat['img']) }}" alt="{{ $dCat['name'] }}" width="40" height="48" class="w-full h-full object-cover">
                                </div>
                                <div class="flex-1 min-w-0">
                                    <div class="text-sm font-semibold text-ink">{{ $dCat['name'] }}</div>
                                    <div class="text-xs text-muted truncate">{!! $dCat['sub'] !!}</div>
                                </div>
                                <svg class="w-4 h-4 text-muted group-hover:text-ink group-hover:translate-x-0.5 transition-[color,transform] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                                </svg>
                            </a>
                        @endforeach
                    </div>
                </div>

                {{-- Akun & Bantuan --}}
                <div class="space-y-2 pt-2 border-t border-rule/70">
                    @auth
                        <div class="text-[11px] font-semibold uppercase tracking-[0.16em] text-muted pt-1 mb-2">Akun Saya</div>
                        <a href="{{ route('account.orders') }}" class="py-2 flex items-center justify-between text-sm text-ink-2 hover:text-ink no-underline">
                            <span>Pesanan &amp; Lacak Resi</span>
                            <svg class="w-4 h-4 text-muted" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" /></svg>
                        </a>
                        <a href="{{ route('account.wishlist') }}" class="py-2 flex items-center justify-between text-sm text-ink-2 hover:text-ink no-underline">
                            <span>Wishlist</span>
                            <svg class="w-4 h-4 text-muted" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" /></svg>
                        </a>
                        <a href="{{ route('account.profile') }}" class="py-2 flex items-center justify-between text-sm text-ink-2 hover:text-ink no-underline">
                            <span>Profil &amp; Alamat</span>
                            <svg class="w-4 h-4 text-muted" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" /></svg>
                        </a>
                        @if (auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="py-2 flex items-center justify-between text-sm font-semibold text-accent no-underline">
                                <span>Admin Studio</span>
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" /></svg>
                            </a>
                        @endif
                    @endauth

                    <a
                        href="https://wa.me/{{ config('cyleron.brand.whatsapp') }}?text={{ urlencode('Halo Admin Cyleron, saya ingin bertanya tentang produk.') }}"
                        target="_blank"
                        rel="noopener"
                        class="py-2 flex items-center justify-between text-sm text-ink-2 hover:text-ink no-underline"
                    >
                        <span>Bantuan WhatsApp CS</span>
                        <span class="text-xs text-muted">09:00–21:00</span>
                    </a>
                </div>
            </div>

            {{-- Sticky Drawer Footer --}}
            <div class="px-6 py-4 border-t border-rule/80 bg-paper/70 shrink-0 space-y-2.5">
                @auth
                    <div class="flex items-center justify-between gap-3">
                        <div class="text-xs text-ink-2 truncate">Halo, <strong class="text-ink">{{ explode(' ', auth()->user()->name)[0] }}</strong></div>
                        <a href="{{ route('account.orders') }}" class="text-xs font-semibold text-ink underline shrink-0">Lihat Pesanan</a>
                    </div>
                @else
                    <div class="flex items-center gap-2.5">
                        <a href="{{ route('login') }}" class="inline-flex items-center justify-center flex-1 h-10 rounded-lg bg-ink text-paper text-xs font-semibold hover:bg-ink/90 no-underline transition-colors">Masuk</a>
                        <a href="{{ route('register') }}" class="inline-flex items-center justify-center flex-1 h-10 rounded-lg border border-rule bg-paper-hi text-ink text-xs font-semibold hover:bg-paper-2 no-underline transition-colors">Daftar Akun</a>
                    </div>
                @endauth
                <div class="text-[11px] text-muted text-center">Cyleron Apparel · Wear Your Move</div>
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

    {{-- Flagship Dark Footer --}}
    <footer class="bg-ink text-paper mt-16 border-t border-ink">
        <div class="studio-shell py-14 grid gap-10 grid-cols-[repeat(auto-fit,minmax(12rem,1fr))]">
            <div class="space-y-3.5">
                <div class="flex items-center gap-3">
                    <img src="{{ asset('images/brand/cyleron-logo.png') }}" alt="Cyleron Logo" width="32" height="32" class="w-8 h-8 object-cover shrink-0 rounded-card border border-paper/15">
                    <span class="brand-wordmark brand-wordmark--sm text-paper">CYLERON</span>
                </div>
                <p class="text-sm text-paper/70 max-w-[30ch] leading-relaxed">
                    Pakaian kasual streetwear Indonesia. Dikirim dari Jakarta Selatan ke seluruh nusantara.
                </p>
            </div>

            <div class="space-y-3">
                <div class="text-xs font-semibold uppercase tracking-[0.14em] text-paper/90">Kategori</div>
                <ul class="space-y-2 text-sm">
                    <li><a href="{{ route('catalog.index', ['kategori' => 'kaos']) }}" class="text-paper/70 hover:text-paper no-underline transition-colors">Kaos</a></li>
                    <li><a href="{{ route('catalog.index', ['kategori' => 'hoodie']) }}" class="text-paper/70 hover:text-paper no-underline transition-colors">Hoodie</a></li>
                    <li><a href="{{ route('catalog.index', ['kategori' => 'kemeja']) }}" class="text-paper/70 hover:text-paper no-underline transition-colors">Kemeja</a></li>
                    <li><a href="{{ route('catalog.index', ['kategori' => 'celana']) }}" class="text-paper/70 hover:text-paper no-underline transition-colors">Celana</a></li>
                    <li><a href="{{ route('catalog.index', ['kategori' => 'aksesoris']) }}" class="text-paper/70 hover:text-paper no-underline transition-colors">Aksesoris</a></li>
                </ul>
            </div>

            <div class="space-y-3">
                <div class="text-xs font-semibold uppercase tracking-[0.14em] text-paper/90">Belanja dan Akun</div>
                <ul class="space-y-2 text-sm">
                    <li><a href="{{ route('catalog.index') }}" class="text-paper/70 hover:text-paper no-underline transition-colors">Semua produk</a></li>
                    <li><a href="{{ route('cart.index') }}" class="text-paper/70 hover:text-paper no-underline transition-colors">Keranjang belanja</a></li>
                    @auth
                        <li><a href="{{ route('account.orders') }}" class="text-paper/70 hover:text-paper no-underline transition-colors">Pesanan dan lacak resi</a></li>
                        <li><a href="{{ route('account.wishlist') }}" class="text-paper/70 hover:text-paper no-underline transition-colors">Wishlist saya</a></li>
                    @else
                        <li><a href="{{ route('login') }}" class="text-paper/70 hover:text-paper no-underline transition-colors">Masuk akun</a></li>
                        <li><a href="{{ route('register') }}" class="text-paper/70 hover:text-paper no-underline transition-colors">Daftar akun</a></li>
                    @endauth
                </ul>
            </div>

            <div class="space-y-3">
                <div class="text-xs font-semibold uppercase tracking-[0.14em] text-paper/90">Studio dan Bantuan</div>
                <p class="text-sm text-paper/70">{{ config('cyleron.brand.origin_address') }}</p>
                <p class="text-sm text-paper/70">{{ config('cyleron.brand.email') }}</p>
                <div class="pt-1">
                    <a
                        href="https://wa.me/{{ config('cyleron.brand.whatsapp') }}?text={{ urlencode('Halo Admin Cyleron, saya ingin bertanya tentang produk.') }}"
                        target="_blank"
                        rel="noopener"
                        class="inline-flex items-center justify-center gap-2 min-h-9 px-4 rounded-card border border-paper/25 text-xs font-medium text-paper hover:bg-paper/10 no-underline transition-colors"
                    >
                        Hubungi WhatsApp CS
                    </a>
                </div>
            </div>
        </div>

        <div class="studio-shell py-5 border-t border-paper/15 flex flex-col md:flex-row md:items-center justify-between gap-3 text-xs text-paper/60">
            <span>Cyleron Apparel Indonesia. Wear Your Move.</span>
            <p data-credits>
                Photographs:
                <a href="https://commons.wikimedia.org/wiki/File:Cloth-roll.jpg" target="_blank" rel="noopener" class="underline hover:text-paper">Samanthafara</a>,
                <a href="https://commons.wikimedia.org/wiki/File:Jeansfabric.jpg" target="_blank" rel="noopener" class="underline hover:text-paper">Thegreenj</a>,
                <a href="https://commons.wikimedia.org/wiki/File:Tailor%C2%B4s_shop_-_Werkstatt_2.jpg" target="_blank" rel="noopener" class="underline hover:text-paper">Wolfgang Sauber</a>,
                <a href="https://commons.wikimedia.org/wiki/File:Woman_sewing_a_face_mask_with_a_Singer_machine_14.jpg" target="_blank" rel="noopener" class="underline hover:text-paper">Tadeáš Bednarz</a>
                (Wikimedia Commons)
            </p>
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

            const setOpen = (open) => {
                drawer.classList.toggle('hidden', !open);
                document.body.style.overflow = open ? 'hidden' : '';
                toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
                if (openIcon && closeIcon) {
                    openIcon.classList.toggle('hidden', open);
                    closeIcon.classList.toggle('hidden', !open);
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
        })();
    </script>
    @livewireScripts
</body>
</html>
