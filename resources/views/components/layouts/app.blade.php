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

    {{-- Search-led Studio Nav --}}
    <header class="proof rule-bottom sticky top-0 z-40">
        <div class="studio-shell h-16 flex items-center justify-between gap-2 sm:gap-4">
            <div class="flex items-center gap-2 sm:gap-3 shrink-0 min-w-0">
                <button
                    type="button"
                    id="nav-menu-toggle"
                    class="btn btn--quiet btn--sm shrink-0 !px-2.5 sm:!px-3"
                    aria-label="Buka menu navigasi"
                    aria-expanded="false"
                    aria-controls="mobile-drawer"
                >
                    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M4 12h16M4 17h16" />
                    </svg>
                    <span>Menu</span>
                </button>

                <a href="{{ route('home') }}" class="flex items-center gap-2 sm:gap-3 no-underline shrink-0" aria-label="Cyleron Beranda">
                    <img src="{{ asset('images/brand/cyleron-logo.png') }}" alt="Cyleron Logo" width="36" height="36" class="w-7 h-7 sm:w-9 sm:h-9 object-cover shrink-0 rounded-card">
                    <span class="brand-wordmark brand-wordmark--nav whitespace-nowrap text-ink">CYLERON</span>
                </a>
            </div>

            {{-- Search-led bar --}}
            <form action="{{ route('catalog.index') }}" method="GET" class="hidden md:flex items-center gap-2 flex-1 max-w-md">
                <label for="nav-search" class="visually-hidden">Cari produk Cyleron</label>
                <input
                    id="nav-search"
                    type="search"
                    name="cari"
                    value="{{ request('cari') }}"
                    placeholder="Cari kaos 240 GSM, hoodie, cargo…"
                    class="field field--sm flex-1"
                >
                <button type="submit" class="btn btn--quiet btn--sm shrink-0">Cari</button>
            </form>

            {{-- Navigation links & account actions --}}
            <nav aria-label="Navigasi utama" class="flex items-center gap-2.5 sm:gap-5 shrink-0">
                <a href="{{ route('catalog.index') }}" class="hidden sm:inline-block nav-link" @if (request()->routeIs('catalog.*')) aria-current="page" @endif>Katalog</a>

                @auth
                    <a href="{{ route('account.wishlist') }}" class="hidden lg:inline-block nav-link" @if (request()->routeIs('account.wishlist')) aria-current="page" @endif>Wishlist</a>
                @endauth

                <livewire:cart-badge />

                @auth
                    @if (auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="hidden md:inline-flex btn btn--quiet btn--sm">Admin</a>
                    @endif
                    <a href="{{ route('account.profile') }}" class="nav-link whitespace-nowrap" @if (request()->routeIs('account.*')) aria-current="page" @endif>
                        {{ explode(' ', auth()->user()->name)[0] }}
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn btn--quiet btn--sm shrink-0 !px-2.5 sm:!px-3">Masuk</a>
                @endauth
            </nav>
        </div>

        {{-- Navigation Drawer (Desktop & Mobile) --}}
        <div id="mobile-drawer" class="hidden rule-top bg-paper-hi animate-fade-in">
            <div class="studio-shell py-4 space-y-4">
                <form action="{{ route('catalog.index') }}" method="GET" class="flex md:hidden items-center gap-2">
                    <label for="mobile-search" class="visually-hidden">Cari produk</label>
                    <input id="mobile-search" type="search" name="cari" value="{{ request('cari') }}" placeholder="Cari produk…" class="field field--sm flex-1">
                    <button type="submit" class="btn btn--quiet btn--sm">Cari</button>
                </form>
                <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-7 gap-2 text-sm">
                    <a href="{{ route('home') }}" class="nav-link py-1.5">Beranda</a>
                    <a href="{{ route('catalog.index') }}" class="nav-link py-1.5">Semua produk</a>
                    <a href="{{ route('catalog.index', ['kategori' => 'kaos']) }}" class="nav-link py-1.5">Kaos</a>
                    <a href="{{ route('catalog.index', ['kategori' => 'hoodie']) }}" class="nav-link py-1.5">Hoodie</a>
                    <a href="{{ route('catalog.index', ['kategori' => 'kemeja']) }}" class="nav-link py-1.5">Kemeja</a>
                    <a href="{{ route('catalog.index', ['kategori' => 'celana']) }}" class="nav-link py-1.5">Celana</a>
                    <a href="{{ route('catalog.index', ['kategori' => 'aksesoris']) }}" class="nav-link py-1.5">Aksesoris</a>
                    @auth
                        <a href="{{ route('account.orders') }}" class="nav-link py-1.5">Pesanan saya</a>
                        <a href="{{ route('account.wishlist') }}" class="nav-link py-1.5">Wishlist</a>
                        @if (auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="nav-link py-1.5">Admin panel</a>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="nav-link py-1.5">Masuk</a>
                        <a href="{{ route('register') }}" class="nav-link py-1.5">Daftar</a>
                    @endauth
                </div>
            </div>
        </div>
    </header>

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

    {{-- Index Columns Footer on Studio Proof Grid --}}
    <footer class="proof rule-ink-top mt-16">
        <div class="studio-shell py-12 grid gap-10 grid-cols-[repeat(auto-fit,minmax(12rem,1fr))]">
            <div class="space-y-3">
                <div class="flex items-center gap-3">
                    <img src="{{ asset('images/brand/cyleron-logo.png') }}" alt="Cyleron Logo" width="32" height="32" class="w-8 h-8 object-cover shrink-0 rounded-card">
                    <span class="brand-wordmark brand-wordmark--sm text-ink">CYLERON</span>
                </div>
                <p class="text-sm muted-copy max-w-[30ch]">
                    Pakaian kasual streetwear Indonesia. Dikirim dari Jakarta Selatan ke seluruh nusantara.
                </p>
            </div>

            <div class="space-y-2.5">
                <div class="text-sm font-medium text-ink">Kategori</div>
                <ul class="space-y-1.5 text-sm muted-copy">
                    <li><a href="{{ route('catalog.index', ['kategori' => 'kaos']) }}" class="nav-link">Kaos</a></li>
                    <li><a href="{{ route('catalog.index', ['kategori' => 'hoodie']) }}" class="nav-link">Hoodie</a></li>
                    <li><a href="{{ route('catalog.index', ['kategori' => 'kemeja']) }}" class="nav-link">Kemeja</a></li>
                    <li><a href="{{ route('catalog.index', ['kategori' => 'celana']) }}" class="nav-link">Celana</a></li>
                    <li><a href="{{ route('catalog.index', ['kategori' => 'aksesoris']) }}" class="nav-link">Aksesoris</a></li>
                </ul>
            </div>

            <div class="space-y-2.5">
                <div class="text-sm font-medium text-ink">Belanja dan Akun</div>
                <ul class="space-y-1.5 text-sm muted-copy">
                    <li><a href="{{ route('catalog.index') }}" class="nav-link">Semua produk</a></li>
                    <li><a href="{{ route('cart.index') }}" class="nav-link">Keranjang belanja</a></li>
                    @auth
                        <li><a href="{{ route('account.orders') }}" class="nav-link">Pesanan dan lacak resi</a></li>
                        <li><a href="{{ route('account.wishlist') }}" class="nav-link">Wishlist saya</a></li>
                    @else
                        <li><a href="{{ route('login') }}" class="nav-link">Masuk akun</a></li>
                        <li><a href="{{ route('register') }}" class="nav-link">Daftar akun</a></li>
                    @endauth
                </ul>
            </div>

            <div class="space-y-2.5">
                <div class="text-sm font-medium text-ink">Studio dan Bantuan</div>
                <p class="text-sm muted-copy">{{ config('cyleron.brand.origin_address') }}</p>
                <p class="text-sm muted-copy">{{ config('cyleron.brand.email') }}</p>
                <div class="pt-1">
                    <a
                        href="https://wa.me/{{ config('cyleron.brand.whatsapp') }}?text={{ urlencode('Halo Admin Cyleron, saya ingin bertanya tentang produk.') }}"
                        target="_blank"
                        rel="noopener"
                        class="btn btn--quiet btn--sm"
                    >
                        Hubungi WhatsApp CS
                    </a>
                </div>
            </div>
        </div>

        <div class="studio-shell py-5 rule-top flex flex-col md:flex-row md:items-center justify-between gap-3 caption-copy">
            <span>Cyleron Apparel Indonesia. Wear Your Move.</span>
            <p data-credits class="caption-copy">
                Photographs:
                <a href="https://commons.wikimedia.org/wiki/File:Cloth-roll.jpg" target="_blank" rel="noopener">Samanthafara</a>,
                <a href="https://commons.wikimedia.org/wiki/File:Jeansfabric.jpg" target="_blank" rel="noopener">Thegreenj</a>,
                <a href="https://commons.wikimedia.org/wiki/File:Tailor%C2%B4s_shop_-_Werkstatt_2.jpg" target="_blank" rel="noopener">Wolfgang Sauber</a>,
                <a href="https://commons.wikimedia.org/wiki/File:Woman_sewing_a_face_mask_with_a_Singer_machine_14.jpg" target="_blank" rel="noopener">Tadeáš Bednarz</a>
                (Wikimedia Commons)
            </p>
        </div>
    </footer>

    <script>
        (() => {
            const toggle = document.getElementById('nav-menu-toggle');
            const drawer = document.getElementById('mobile-drawer');
            const header = toggle ? toggle.closest('header') : null;
            if (!toggle || !drawer) return;

            const setOpen = (open) => {
                drawer.classList.toggle('hidden', !open);
                toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
            };

            toggle.addEventListener('click', () => {
                setOpen(drawer.classList.contains('hidden'));
            });

            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && !drawer.classList.contains('hidden')) {
                    setOpen(false);
                }
            });

            document.addEventListener('click', (e) => {
                if (!drawer.classList.contains('hidden') && header && !header.contains(e.target)) {
                    setOpen(false);
                }
            });
        })();
    </script>
    @livewireScripts
</body>
</html>
