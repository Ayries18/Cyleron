@php
    $heroProduct = $bestSellers->first(fn ($p): bool => ! $p->isSoldOut())
        ?? $bestSellers->first()
        ?? $latestProducts->first();
    $railProducts = $bestSellers->merge($latestProducts)->unique('id')->take(8);
    $heroColors = $heroProduct
        ? $heroProduct->variants->unique('color')->values()
        : collect();
    $categoryThumbnails = [
        'kaos' => 'images/products/boxy-tee-charcoal.jpg',
        'hoodie' => 'images/products/core-hoodie-black.jpg',
        'kemeja' => 'images/products/ripstop-shirt-khaki.jpg',
        'celana' => 'images/products/cargo-pants-olive.jpg',
        'aksesoris' => 'images/products/ripstop-cap-charcoal.jpg',
    ];
@endphp

<x-layouts.app title="Cyleron: Wear Your Move | Toko Baju Streetwear">
    {{-- Section 1: Flagship Store Editorial Hero --}}
    <section class="bg-gradient-to-b from-paper-hi to-paper border-b border-rule/70">
        <div class="studio-shell py-7 sm:py-10 lg:py-14 grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
            <div class="lg:col-span-6 space-y-5 sm:space-y-6">
                <div class="inline-flex items-center gap-2.5 text-[11px] font-semibold uppercase tracking-[0.22em] text-accent-cta">
                    <span class="w-6 h-px bg-accent-cta inline-block" aria-hidden="true"></span>
                    <span>CYLERON</span>
                </div>

                <h1 class="font-display font-bold text-ink tracking-[-0.03em] leading-[0.98] text-[clamp(2.5rem,4.6vw+0.6rem,4.5rem)] max-w-[12ch]">
                    BEYOND THE ORDINARY
                </h1>

                <p class="text-base sm:text-lg text-ink-2 leading-relaxed max-w-[46ch]">
                    Cyleron adalah label streetwear modern yang memadukan siluet bersih dengan karakter minimalis. Setiap potongannya dibuat dari material pilihan 240–330 GSM agar jatuh rapi, nyaman dipakai seharian, dan bebas mengikuti setiap langkah Anda.
                </p>

                <div class="flex flex-col min-[420px]:flex-row flex-wrap items-stretch min-[420px]:items-center gap-3 pt-1">
                    <a href="{{ route('catalog.index') }}" class="group btn btn--primary rounded-lg">
                        <span>Belanja Sekarang</span>
                        <svg class="w-4 h-4 shrink-0 transition-transform duration-150 group-hover:translate-x-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                        </svg>
                    </a>
                    <a href="{{ route('catalog.index', ['sort' => 'terlaris']) }}" class="btn btn--quiet rounded-lg">
                        Koleksi Terlaris
                    </a>
                </div>

                <dl class="grid grid-cols-3 gap-3 sm:gap-0 sm:divide-x sm:divide-rule/70 pt-5 sm:pt-6 border-t border-rule/80">
                    <div class="sm:pr-5">
                        <dt class="text-[11px] font-medium text-muted leading-tight">Material Pilihan</dt>
                        <dd class="text-xs sm:text-[13px] font-semibold mt-1 num text-ink leading-snug">240–330 GSM</dd>
                    </div>
                    <div class="sm:px-5">
                        <dt class="text-[11px] font-medium text-muted leading-tight">Pembayaran Aman</dt>
                        <dd class="text-xs sm:text-[13px] font-semibold mt-1 text-ink leading-snug">QRIS, VA &amp; COD</dd>
                    </div>
                    <div class="sm:pl-5">
                        <dt class="text-[11px] font-medium text-muted leading-tight">Garansi Tukar</dt>
                        <dd class="text-xs sm:text-[13px] font-semibold mt-1 text-ink leading-snug">Retur 7 Hari</dd>
                    </div>
                </dl>
            </div>

            <div class="lg:col-span-6 min-w-0">
                <div class="relative overflow-hidden rounded-xl bg-paper-2 aspect-[4/5] sm:aspect-[4/4.3] lg:aspect-[5/5.4] lg:max-h-[600px] shadow-sm ring-1 ring-ink/8">
                    <img
                        src="{{ asset('images/hero-cyleron.jpg') }}"
                        alt="Model mengenakan kaos boxy charcoal dan celana cargo olive Cyleron"
                        width="900"
                        height="1200"
                        fetchpriority="high"
                        class="w-full h-full object-cover object-[50%_18%]"
                    >
                    <div class="absolute inset-0 bg-gradient-to-t from-ink/55 via-ink/15 to-transparent pointer-events-none" aria-hidden="true"></div>

                    @if ($heroProduct)
                        <div class="hero-shop-look absolute bottom-3 sm:bottom-4 inset-x-3 sm:inset-x-4 bg-paper-hi/94 backdrop-blur-md rounded-xl p-2.5 sm:p-3.5 shadow-[0_14px_34px_-10px_rgba(15,23,42,0.32)] ring-1 ring-white/60 border border-ink/10 flex items-center gap-3 sm:gap-3.5">
                            <a href="{{ route('products.show', $heroProduct->slug) }}" class="w-14 h-[68px] sm:w-16 sm:h-20 rounded-lg overflow-hidden shrink-0 bg-paper-2 ring-1 ring-ink/10">
                                <img
                                    src="{{ $heroProduct->primaryImageUrl() }}"
                                    alt="{{ $heroProduct->name }}"
                                    width="80"
                                    height="96"
                                    loading="eager"
                                    class="w-full h-full object-cover"
                                >
                            </a>

                            <div class="min-w-0 flex-1 space-y-1">
                                <div class="flex items-center gap-2">
                                    <span class="text-[10px] font-semibold uppercase tracking-[0.14em] text-muted">
                                        Pilihan Terlaris
                                    </span>
                                    @if ($heroProduct->discountPercent())
                                        <span class="px-1.5 py-0.5 rounded bg-accent/12 text-accent-cta text-[10px] font-semibold num leading-none">
                                            Hemat {{ $heroProduct->discountPercent() }}%
                                        </span>
                                    @endif
                                </div>

                                <a href="{{ route('products.show', $heroProduct->slug) }}" class="block font-semibold text-xs sm:text-sm text-ink leading-snug truncate no-underline hover:underline">
                                    {{ $heroProduct->name }}
                                </a>

                                <div class="flex items-center gap-2 flex-wrap">
                                    <span class="font-bold text-sm sm:text-base price-tabular num text-ink">
                                        Rp{{ number_format($heroProduct->effectivePrice(), 0, ',', '.') }}
                                    </span>
                                    @if ($heroProduct->hasDiscount())
                                        <span class="text-xs line-through price-tabular num text-muted">
                                            Rp{{ number_format($heroProduct->price, 0, ',', '.') }}
                                        </span>
                                    @endif
                                    @if ($heroColors->isNotEmpty())
                                        <span class="inline-flex items-center gap-1 text-[11px] text-muted">
                                            <span class="inline-flex items-center gap-0.5" aria-hidden="true">
                                                @foreach ($heroColors->take(3) as $hColor)
                                                    <span class="w-2.5 h-2.5 rounded-full border border-ink/25 inline-block" style="background-color: {{ $hColor->color_hex }};"></span>
                                                @endforeach
                                            </span>
                                            <span>{{ $heroColors->count() }} warna</span>
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <a href="{{ route('products.show', $heroProduct->slug) }}" class="btn btn--primary btn--sm rounded-lg shrink-0 !px-3.5 sm:!px-4">
                                Lihat
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    {{-- Section 2: Main Collection Grid --}}
    <section class="studio-shell py-12 lg:py-14">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
            <div class="space-y-1.5">
                <div class="text-xs font-semibold uppercase tracking-[0.16em] text-muted">New Arrivals &amp; Best Sellers</div>
                <h2 class="section-head-ink">Koleksi Utama</h2>
                <p class="muted-copy text-sm sm:text-base">Pilihan terlaris dan rilisan terbaru dari lima kategori Cyleron.</p>
            </div>
            <a href="{{ route('catalog.index') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-ink no-underline hover:text-accent transition-colors shrink-0">
                <span>Lihat Semua</span>
                <span aria-hidden="true">→</span>
            </a>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 sm:gap-6">
            @foreach ($railProducts as $product)
                <x-product-card :product="$product" />
            @endforeach
        </div>
    </section>

    {{-- Section 3: Five Categories Visual Grid --}}
    <section class="studio-shell py-12 lg:py-14 border-t border-rule/70">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3 mb-8">
            <div class="space-y-1.5">
                <div class="text-xs font-semibold uppercase tracking-[0.16em] text-muted">Shop By Category</div>
                <h2 class="section-head-ink">Kategori Pakaian</h2>
                <p class="muted-copy text-sm sm:text-base">Lima lini pakaian harian dengan gramasi dan potongan terukur.</p>
            </div>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4 sm:gap-5">
            @foreach ($categories as $category)
                <a href="{{ route('catalog.index', ['kategori' => $category->slug]) }}" class="studio-card group p-3 space-y-3 no-underline">
                    <div class="photo-frame aspect-[4/5]">
                        <img
                            src="{{ asset($categoryThumbnails[$category->slug] ?? 'images/products/boxy-tee-charcoal.jpg') }}"
                            alt="Kategori {{ $category->name }}"
                            width="450"
                            height="560"
                            loading="lazy"
                            class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105"
                        >
                    </div>
                    <div class="space-y-1">
                        <div class="flex items-center justify-between gap-2">
                            <span class="font-semibold text-base text-ink">{{ $category->name }}</span>
                            <span class="caption-copy text-xs num">{{ $category->products_count }} produk</span>
                        </div>
                        <p class="text-xs muted-copy line-clamp-2">{{ $category->description }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </section>

    {{-- Section 4: Craft & Material Light Editorial Showcase --}}
    <section id="craft-section" class="studio-shell py-12 lg:py-16 border-t border-rule/70">
        <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 pb-8 mb-8 border-b border-rule/70">
            <div class="space-y-2.5">
                <div class="inline-flex items-center gap-2 text-[11px] font-semibold uppercase tracking-[0.2em] text-accent-cta">
                    <span class="w-5 h-px bg-accent-cta inline-block" aria-hidden="true"></span>
                    <span>Craft &amp; Material</span>
                </div>
                <h2 class="section-head-ink">
                    Bahan dan Jahitan
                </h2>
                <p class="text-sm sm:text-base text-ink-2 max-w-[52ch] leading-relaxed">
                    Setiap potongan Cyleron dibuat dari kain pilihan bergramasi tinggi dengan konstruksi jahitan presisi agar jatuh rapi, nyaman dipakai seharian, dan tahan lama.
                </p>
            </div>

            <dl class="grid grid-cols-3 gap-4 sm:gap-0 sm:divide-x sm:divide-rule/70 shrink-0 pt-5 lg:pt-0 border-t lg:border-t-0 border-rule/70">
                <div class="sm:pr-6">
                    <dt class="text-lg sm:text-2xl font-bold text-ink num">240–330</dt>
                    <dd class="text-xs text-muted mt-0.5">Gramasi GSM</dd>
                </div>
                <div class="sm:px-6">
                    <dt class="text-lg sm:text-2xl font-bold text-ink num">±1–2 cm</dt>
                    <dd class="text-xs text-muted mt-0.5">Toleransi Pola</dd>
                </div>
                <div class="sm:pl-6">
                    <dt class="text-lg sm:text-2xl font-bold text-ink">Rantai</dt>
                    <dd class="text-xs text-muted mt-0.5">Jahitan Bahu</dd>
                </div>
            </dl>
        </div>

        @php
            $craftCards = [
                [
                    'slug' => 'kaos',
                    'badge' => '240 GSM',
                    'material' => 'Cotton Combed 20s',
                    'title' => 'Kaos Boxy',
                    'desc' => 'Tebal, adem, dan tidak menerawang dengan kerah rib 3 cm yang kokoh.',
                    'img' => 'images/products/cut-tee.jpg',
                    'alt' => 'Detail kerah rib 3 cm dan serat Cotton Combed 240 GSM',
                ],
                [
                    'slug' => 'hoodie',
                    'badge' => '330 GSM',
                    'material' => 'Heavyweight Fleece',
                    'title' => 'Hoodie Fleece',
                    'desc' => 'Jatuh terstruktur dengan tudung lapis ganda tanpa tali yang bersih.',
                    'img' => 'images/products/cut-hoodie.jpg',
                    'alt' => 'Detail tudung lapis ganda Hoodie Fleece 330 GSM',
                ],
                [
                    'slug' => 'kemeja',
                    'badge' => '190 GSM',
                    'material' => 'Cotton Ripstop & Twill',
                    'title' => 'Kemeja Ripstop',
                    'desc' => 'Tenun kotak anti-sobek dan rayon twill adem untuk aktivitas harian.',
                    'img' => 'images/products/detail-ripstop.jpg',
                    'alt' => 'Detail jahitan saku dan tenun Cotton Ripstop 190 GSM',
                ],
                [
                    'slug' => 'celana',
                    'badge' => '13 Oz',
                    'material' => 'Nylon Crinkle & Denim',
                    'title' => 'Cargo & Denim',
                    'desc' => 'Nylon crinkle water-repellent serta denim carpenter non-stretch.',
                    'img' => 'images/products/detail-denim.jpg',
                    'alt' => 'Detail makro tenunan diagonal Denim 13 Oz',
                ],
            ];
        @endphp

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
            @foreach ($craftCards as $card)
                <a
                    href="{{ route('catalog.index', ['kategori' => $card['slug']]) }}"
                    class="studio-card group no-underline flex flex-col"
                >
                    <div class="relative aspect-[4/3] overflow-hidden bg-paper-2">
                        <img
                            src="{{ asset($card['img']) }}"
                            alt="{{ $card['alt'] }}"
                            width="600"
                            height="450"
                            loading="lazy"
                            class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105"
                        >
                        <span class="absolute top-3 left-3 bg-paper-hi/95 backdrop-blur-sm border border-rule/80 text-ink text-[11px] font-semibold num px-2.5 py-1 rounded-full shadow-xs">
                            {{ $card['badge'] }}
                        </span>
                    </div>

                    <div class="p-4 sm:p-5 flex-1 flex flex-col justify-between gap-4">
                        <div class="space-y-1.5">
                            <div class="text-[11px] font-semibold uppercase tracking-[0.14em] text-accent-cta">
                                {{ $card['material'] }}
                            </div>
                            <h3 class="text-base font-bold text-ink">
                                {{ $card['title'] }}
                            </h3>
                            <p class="text-xs sm:text-[13px] text-ink-2 leading-relaxed">
                                {{ $card['desc'] }}
                            </p>
                        </div>

                        <div class="pt-3 border-t border-rule/70 flex items-center justify-between text-xs font-semibold text-ink group-hover:text-accent-cta transition-colors">
                            <span>Lihat Koleksi</span>
                            <span class="group-hover:translate-x-0.5 transition-transform" aria-hidden="true">→</span>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    </section>

    {{-- Section 5: Shipping & Payment Trust Grid --}}
    <section class="bg-paper-2/70 border-t border-rule/70 py-12">
        <div class="studio-shell space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                <div>
                    <div class="text-xs font-semibold uppercase tracking-[0.16em] text-muted">Store Assurance</div>
                    <h2 class="text-2xl font-bold text-ink mt-1">Belanja Nyaman di Cyleron</h2>
                </div>
                <a href="{{ route('catalog.index') }}" class="btn btn--primary btn--sm shrink-0">Buka Katalog</a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="bg-paper-hi rounded-lg p-5 border border-rule/80 space-y-2">
                    <div class="w-9 h-9 rounded-lg bg-paper-2 flex items-center justify-center text-ink">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 00-3.213-9.193 2.056 2.056 0 00-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 00-10.026 0 1.106 1.106 0 00-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12" />
                        </svg>
                    </div>
                    <h3 class="text-sm font-semibold text-ink">Pengiriman Nasional</h3>
                    <p class="text-xs muted-copy leading-relaxed">Hitung ongkir otomatis lewat JNE, J&amp;T Express, SiCepat, AnterAja, dan Pos Indonesia.</p>
                </div>

                <div class="bg-paper-hi rounded-lg p-5 border border-rule/80 space-y-2">
                    <div class="w-9 h-9 rounded-lg bg-paper-2 flex items-center justify-center text-ink">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5z" />
                        </svg>
                    </div>
                    <h3 class="text-sm font-semibold text-ink">Pembayaran Lengkap</h3>
                    <p class="text-xs muted-copy leading-relaxed">Mendukung QRIS, Virtual Account BCA, BRI, Mandiri, e-wallet, transfer manual, dan COD.</p>
                </div>

                <div class="bg-paper-hi rounded-lg p-5 border border-rule/80 space-y-2">
                    <div class="w-9 h-9 rounded-lg bg-paper-2 flex items-center justify-center text-ink">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 003 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 005.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 009.568 3z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6z" />
                        </svg>
                    </div>
                    <h3 class="text-sm font-semibold text-ink">Promo Eksklusif</h3>
                    <p class="text-xs muted-copy leading-relaxed">Gunakan kode CYLERON15, HEMAT30K, ONGKIRFREE, atau BELI2GRATIS1 di keranjang.</p>
                </div>

                <div class="bg-paper-hi rounded-lg p-5 border border-rule/80 space-y-2">
                    <div class="w-9 h-9 rounded-lg bg-paper-2 flex items-center justify-center text-ink">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182m0-4.991v4.99" />
                        </svg>
                    </div>
                    <h3 class="text-sm font-semibold text-ink">Garansi Tukar 7 Hari</h3>
                    <p class="text-xs muted-copy leading-relaxed">Penukaran ukuran dilayani hingga 7 hari setelah paket diterima selama hangtag masih utuh.</p>
                </div>
            </div>
        </div>
    </section>
</x-layouts.app>
