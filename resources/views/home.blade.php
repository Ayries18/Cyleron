@php
    $heroProduct = $bestSellers->first(fn ($p): bool => ! $p->isSoldOut())
        ?? $bestSellers->first()
        ?? $latestProducts->first();
    $railProducts = $bestSellers->merge($latestProducts)->unique('id')->take(8);
    $sizeRank = ['XS' => 1, 'S' => 2, 'M' => 3, 'L' => 4, 'XL' => 5, 'XXL' => 6, 'XXXL' => 7, 'All Size' => 8];
    $heroSizes = $heroProduct
        ? $heroProduct->variants
            ->where('stock', '>', 0)
            ->pluck('size')
            ->unique()
            ->sortBy(fn (string $s): int => $sizeRank[$s] ?? 99)
            ->values()
        : collect();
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
    {{-- Section 1: Streetwear Editorial Hero + Flagship Piece --}}
    <section class="proof rule-ink-bottom">
        <div class="studio-shell py-8 lg:py-10 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
            <div class="lg:col-span-5 space-y-5">
                <span class="badge">Drop 04 — Koleksi Streetwear Harian</span>

                <h1 class="section-head-ink leading-[1.02]">
                    WEAR YOUR MOVE
                </h1>

                <p class="lead muted-copy">
                    Kaos boxy 240 GSM, hoodie fleece 330 GSM, kemeja utilitas, dan celana cargo untuk gerak aktif setiap hari.
                </p>

                <div class="flex flex-wrap items-center gap-3 pt-1">
                    <a href="{{ route('catalog.index') }}" class="btn btn--primary">
                        Belanja sekarang
                    </a>
                    <a href="{{ route('catalog.index', ['sort' => 'terlaris']) }}" class="btn btn--quiet">
                        Lihat katalog
                    </a>
                </div>

                <dl class="grid grid-cols-3 gap-4 pt-3 rule-top text-xs">
                    <div>
                        <dt class="caption-copy">Gramasi</dt>
                        <dd class="font-semibold mt-0.5 num text-ink">240–330 GSM</dd>
                    </div>
                    <div>
                        <dt class="caption-copy">Pembayaran</dt>
                        <dd class="font-semibold mt-0.5 text-ink">QRIS, VA &amp; COD</dd>
                    </div>
                    <div>
                        <dt class="caption-copy">Garansi</dt>
                        <dd class="font-semibold mt-0.5 text-ink">Retur 7 Hari</dd>
                    </div>
                </dl>
            </div>

            <div class="lg:col-span-7 min-w-0 grid grid-cols-1 sm:grid-cols-12 gap-5 items-stretch">
                <div class="sm:col-span-7 min-w-0">
                    <div class="photo-frame w-full aspect-[3/4] sm:aspect-auto sm:h-full sm:min-h-[420px]">
                        <img
                            src="{{ asset('images/hero-cyleron.jpg') }}"
                            alt="Model mengenakan kaos boxy charcoal dan celana cargo olive Cyleron"
                            width="900"
                            height="1200"
                            fetchpriority="high"
                            class="w-full h-full object-cover object-top"
                        >
                    </div>
                </div>

                @if ($heroProduct)
                    <div class="sm:col-span-5 min-w-0 studio-sheet p-4 sm:p-5 flex flex-col justify-between gap-4">
                        <div class="space-y-3">
                            <div class="flex items-center justify-between gap-2 pb-2 rule-bottom">
                                <span class="caption-copy">{{ $heroProduct->category?->name ?? 'Kaos' }} terlaris</span>
                                <span class="caption-copy num">{{ $heroProduct->weight_grams }} g</span>
                            </div>

                            <a href="{{ route('products.show', $heroProduct->slug) }}" class="photo-frame block aspect-[4/5]">
                                <img
                                    src="{{ $heroProduct->primaryImageUrl() }}"
                                    alt="{{ $heroProduct->name }}"
                                    width="450"
                                    height="560"
                                    loading="eager"
                                >
                            </a>

                            <h2 class="font-semibold text-base leading-snug text-ink">
                                <a href="{{ route('products.show', $heroProduct->slug) }}" class="no-underline hover:underline">
                                    {{ $heroProduct->name }}
                                </a>
                            </h2>

                            <div class="flex items-baseline gap-2.5 flex-wrap">
                                <span class="font-bold text-xl price-tabular num text-ink">
                                    Rp{{ number_format($heroProduct->effectivePrice(), 0, ',', '.') }}
                                </span>
                                @if ($heroProduct->hasDiscount())
                                    <span class="text-xs line-through price-tabular num caption-copy">
                                        Rp{{ number_format($heroProduct->price, 0, ',', '.') }}
                                    </span>
                                @endif
                            </div>

                            <div class="text-xs muted-copy flex flex-wrap items-center gap-x-3 gap-y-1">
                                <span>Ukuran: <strong class="text-ink">{{ $heroSizes->implode(', ') ?: 'S, M, L, XL' }}</strong></span>
                                <span>·</span>
                                <span>{{ $heroColors->count() }} warna</span>
                            </div>
                        </div>

                        <a href="{{ route('products.show', $heroProduct->slug) }}" class="btn btn--quiet btn--sm w-full">
                            Pilih ukuran
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </section>

    {{-- Section 2: Main Collection Grid (No horizontal viewport overflow) --}}
    <section class="studio-shell py-10 lg:py-12">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
            <div class="space-y-1.5">
                <h2 class="section-head-ink">Koleksi utama</h2>
                <p class="lead muted-copy">Pilihan terlaris dan rilisan terbaru dari lima kategori Cyleron.</p>
            </div>
            <a href="{{ route('catalog.index') }}" class="btn btn--quiet shrink-0">Semua produk</a>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 sm:gap-6">
            @foreach ($railProducts as $product)
                <x-product-card :product="$product" />
            @endforeach
        </div>
    </section>

    {{-- Section 3: Five Categories Visual Grid --}}
    <section class="studio-shell py-10 lg:py-12 rule-top">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3 mb-7">
            <div class="space-y-1">
                <h2 class="section-head-ink">Kategori pakaian</h2>
                <p class="muted-copy text-base">Lima lini pakaian harian dengan gramasi dan potongan terukur.</p>
            </div>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4">
            @foreach ($categories as $category)
                <a href="{{ route('catalog.index', ['kategori' => $category->slug]) }}" class="studio-card p-3 space-y-3 no-underline">
                    <div class="photo-frame aspect-[4/5]">
                        <img
                            src="{{ asset($categoryThumbnails[$category->slug] ?? 'images/products/boxy-tee-charcoal.jpg') }}"
                            alt="Kategori {{ $category->name }}"
                            width="450"
                            height="560"
                            loading="lazy"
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

    {{-- Section 4: Materials & Craft --}}
    <section class="studio-shell py-10 lg:py-12 rule-top">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-start">
            <div class="lg:col-span-6 space-y-5">
                <h2 class="section-head-ink">Bahan dan jahitan</h2>
                <p class="lead muted-copy">
                    Setiap produk mencantumkan jenis kain, gramasi, berat kirim, dan panduan ukuran sebelum Anda membeli.
                </p>

                <dl class="set text-sm">
                    <div class="py-3.5 grid grid-cols-12 gap-3">
                        <dt class="col-span-5 font-medium text-ink">Kaos Boxy 240 GSM</dt>
                        <dd class="col-span-7 muted-copy">Cotton Combed 20s tebal, kerah rib kokoh, tidak menerawang.</dd>
                    </div>
                    <div class="py-3.5 grid grid-cols-12 gap-3">
                        <dt class="col-span-5 font-medium text-ink">Hoodie Fleece 330 GSM</dt>
                        <dd class="col-span-7 muted-copy">Cotton Fleece berat, tudung lapis ganda, potongan boxy rapi.</dd>
                    </div>
                    <div class="py-3.5 grid grid-cols-12 gap-3">
                        <dt class="col-span-5 font-medium text-ink">Kemeja Ripstop 190 GSM</dt>
                        <dd class="col-span-7 muted-copy">Tenun kotak anti-sobek dan rayon twill adem untuk aktivitas luar.</dd>
                    </div>
                    <div class="py-3.5 grid grid-cols-12 gap-3">
                        <dt class="col-span-5 font-medium text-ink">Cargo dan Denim 13 Oz</dt>
                        <dd class="col-span-7 muted-copy">Nylon crinkle water-repellent serta denim carpenter non-stretch.</dd>
                    </div>
                </dl>
            </div>

            <div class="lg:col-span-6 grid grid-cols-[minmax(0,1fr)_minmax(0,1fr)] gap-4">
                <figure class="space-y-2 col-span-2">
                    <div class="photo-frame aspect-[16/10]">
                        <img
                            src="{{ asset('images/studio/tailor-s-shop-werkstatt-2-1920.jpg') }}"
                            alt="Gunting penjahit, pita ukur, dan kapur pola di atas meja potong kayu"
                            width="1920"
                            height="1284"
                            loading="lazy"
                            style="object-position: 45% 55%;"
                        >
                    </div>
                    <figcaption class="caption-copy">Pemotongan pola mengikuti toleransi jahitan 1 sampai 2 sentimeter per ukuran S hingga XXL.</figcaption>
                </figure>

                <figure class="space-y-2">
                    <div class="photo-frame aspect-[4/3]">
                        <img
                            src="{{ asset('images/studio/cloth-roll-1920.jpg') }}"
                            alt="Gulungan kain katun tenun tersusun berdampingan"
                            width="1920"
                            height="1440"
                            loading="lazy"
                            style="object-position: 45% 55%;"
                        >
                    </div>
                </figure>

                <figure class="space-y-2">
                    <div class="photo-frame aspect-[4/3]">
                        <img
                            src="{{ asset('images/studio/woman-sewing-a-face-mask-with-a-singer-machine-14-1920.jpg') }}"
                            alt="Proses jahit kain katun pada mesin jahit"
                            width="1920"
                            height="1280"
                            loading="lazy"
                            style="object-position: 50% 55%;"
                        >
                    </div>
                </figure>
            </div>
        </div>
    </section>

    {{-- Section 5: Shipping, Payment & Promo Plain-Facts Band --}}
    <section class="proof-band rule-ink-top py-10 lg:py-12">
        <div class="studio-shell grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <div class="lg:col-span-5 space-y-4">
                <h2 class="section-head-ink">Pengiriman dan bayar</h2>
                <p class="lead muted-copy">
                    Hitung ongkir otomatis sebelum bayar sesuai pilihan kurir Anda.
                </p>
                <div class="pt-1">
                    <a href="{{ route('catalog.index') }}" class="btn btn--primary">Buka katalog</a>
                </div>
            </div>

            <div class="lg:col-span-7 set">
                <div class="py-3.5 grid grid-cols-12 gap-4">
                    <div class="col-span-4 font-medium text-sm text-ink">Kurir</div>
                    <div class="col-span-8 text-sm muted-copy">JNE, J&amp;T Express, SiCepat, AnterAja, dan Pos Indonesia dengan tarif otomatis.</div>
                </div>
                <div class="py-3.5 grid grid-cols-12 gap-4">
                    <div class="col-span-4 font-medium text-sm text-ink">Pembayaran</div>
                    <div class="col-span-8 text-sm muted-copy">QRIS, Virtual Account BCA, BRI, Mandiri, e-wallet, transfer manual, dan COD.</div>
                </div>
                <div class="py-3.5 grid grid-cols-12 gap-4">
                    <div class="col-span-4 font-medium text-sm text-ink">Promo aktif</div>
                    <div class="col-span-8 text-sm muted-copy">CYLERON15, HEMAT30K, ONGKIRFREE, dan BELI2GRATIS1.</div>
                </div>
                <div class="py-3.5 grid grid-cols-12 gap-4">
                    <div class="col-span-4 font-medium text-sm text-ink">Retur ukuran</div>
                    <div class="col-span-8 text-sm muted-copy">Penukaran dilayani dalam 7 hari selama hangtag utuh.</div>
                </div>
            </div>
        </div>
    </section>
</x-layouts.app>
