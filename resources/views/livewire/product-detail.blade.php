<div class="pb-24 md:pb-12">
    <div class="studio-shell py-8 sm:py-12">
        {{-- Breadcrumb --}}
        <nav aria-label="Breadcrumb" class="caption-copy flex flex-wrap items-center gap-2 mb-6">
            <a href="{{ route('home') }}" class="nav-link">Beranda</a>
            <span aria-hidden="true">/</span>
            <a href="{{ route('catalog.index', ['kategori' => $product->category?->slug]) }}" class="nav-link">
                {{ $product->category?->name }}
            </a>
            <span aria-hidden="true">/</span>
            <span class="font-medium truncate text-ink">{{ $product->name }}</span>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-start">
            {{-- Photo Gallery --}}
            <div class="lg:col-span-6 space-y-3">
                <div class="photo-frame aspect-[4/5]">
                    <img src="{{ $activeImage }}" alt="{{ $product->name }}" width="644" height="760" fetchpriority="high">
                    @if ($product->isSoldOut())
                        <span class="badge badge--soldout absolute top-4 left-4 z-10">HABIS</span>
                    @elseif ($product->discountPercent())
                        <span class="badge badge--accent num absolute top-4 left-4 z-10">Hemat {{ $product->discountPercent() }}%</span>
                    @endif
                </div>

                <div class="grid grid-cols-4 gap-3">
                    @foreach ($product->images as $img)
                        <button
                            type="button"
                            wire:key="img-{{ $img->id }}"
                            wire:click="$set('activeImage', '{{ $img->url() }}')"
                            class="photo-frame aspect-[4/5] cursor-pointer border-2 {{ $activeImage === $img->url() ? 'border-accent opacity-100' : 'border-rule opacity-80 hover:opacity-100' }}"
                        >
                            <img src="{{ $img->url() }}" alt="{{ $img->label ?? $product->name }}" width="220" height="260">
                        </button>
                    @endforeach
                </div>
            </div>

            {{-- Product Info & Variant Selector --}}
            <div class="lg:col-span-6 space-y-6">
                <div class="space-y-2 pb-5 rule-bottom">
                    <div class="flex items-center justify-between gap-2 caption-copy">
                        <span>{{ $product->category?->name }}</span>
                        <span class="num">
                            Rating {{ $avgRating > 0 ? $avgRating : 'Baru' }} ({{ $product->reviews->count() }} ulasan) | {{ $product->sold_count }} terjual
                        </span>
                    </div>

                    <h1 class="section-head-ink leading-[1.08]">
                        {{ $product->name }}
                    </h1>

                    <div class="pt-2 flex items-baseline gap-3">
                        <span class="font-bold text-3xl price-tabular num text-ink">
                            Rp{{ number_format($selectedVariant?->effectivePrice() ?? $product->effectivePrice(), 0, ',', '.') }}
                        </span>
                        @if ($product->hasDiscount())
                            <span class="text-base line-through price-tabular num caption-copy">
                                Rp{{ number_format($product->price + ($selectedVariant?->additional_price ?? 0), 0, ',', '.') }}
                            </span>
                        @endif
                    </div>
                </div>

                {{-- Color Selector --}}
                <div class="space-y-2.5">
                    <div class="text-sm font-medium text-ink">
                        Warna: <span class="font-semibold">{{ $selectedColor }}</span>
                    </div>
                    <div class="flex flex-wrap gap-2.5">
                        @foreach ($colors as $clr)
                            @php $isActiveColor = $selectedColor === $clr->color; @endphp
                            <button
                                type="button"
                                wire:key="pcolor-{{ $clr->color }}"
                                wire:click="selectColor('{{ $clr->color }}')"
                                class="btn btn--sm btn--quiet {{ $isActiveColor ? '!border-ink !bg-paper-2 !font-semibold' : '' }}"
                            >
                                <span
                                    class="w-5 h-5 rounded-full shrink-0 inline-block border border-ink/30"
                                    style="background-color: {{ $clr->color_hex }};"
                                    aria-hidden="true"
                                ></span>
                                <span>{{ $clr->color }}</span>
                            </button>
                        @endforeach
                    </div>
                </div>

                {{-- Size Selector --}}
                <div class="space-y-2.5">
                    <div class="flex items-center justify-between text-sm">
                        <span class="font-medium text-ink">
                            Ukuran{!! $selectedSize !== '' ? ': <strong>'.e($selectedSize).'</strong>' : '' !!}
                        </span>
                        <button type="button" wire:click="$set('showSizeChart', true)" class="text-sm underline cursor-pointer text-ink">
                            Lihat Size Chart
                        </button>
                    </div>

                    <div class="flex flex-wrap gap-2">
                        @foreach ($sizesForColor as $variant)
                            @php $outOfStock = $variant->stock <= 0; @endphp
                            <button
                                type="button"
                                wire:key="psize-{{ $variant->id }}"
                                @disabled($outOfStock)
                                wire:click="selectSize('{{ $variant->size }}')"
                                class="btn btn--sm min-w-[3.25rem] {{ $selectedSize === $variant->size && ! $outOfStock ? 'btn--primary' : 'btn--quiet' }} {{ $outOfStock ? 'line-through' : '' }}"
                            >
                                {{ $variant->size }}
                            </button>
                        @endforeach
                    </div>

                    <div class="text-xs num">
                        @if ($selectedSize === '')
                            <span class="muted-copy">Pilih ukuran untuk melihat ketersediaan stok.</span>
                        @elseif ($selectedVariant && $selectedVariant->stock > 0)
                            <span class="text-success font-medium">
                                Stok tersedia: {{ $selectedVariant->stock }} pcs (SKU {{ $selectedVariant->sku }})
                            </span>
                        @else
                            <span class="text-error font-medium">Stok ukuran dan warna ini sedang habis</span>
                        @endif
                    </div>
                </div>

                {{-- Quantity & Actions --}}
                <div class="space-y-3 pt-2">
                    <div class="flex flex-wrap items-center gap-3">
                        <div class="inline-flex items-center border border-muted rounded-card bg-paper-hi">
                            <button type="button" wire:click="decrementQty" class="px-3.5 py-2.5 font-medium cursor-pointer" aria-label="Kurangi jumlah">−</button>
                            <span class="w-10 text-center text-sm font-medium num">{{ $quantity }}</span>
                            <button type="button" wire:click="incrementQty" class="px-3.5 py-2.5 font-medium cursor-pointer" aria-label="Tambah jumlah">+</button>
                        </div>

                        <button
                            type="button"
                            wire:click="toggleWishlist"
                            class="btn btn--quiet btn--sm"
                        >
                            <svg class="w-4 h-4 shrink-0" fill="{{ $inWishlist ? 'currentColor' : 'none' }}" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                            </svg>
                            <span>{{ $inWishlist ? 'Tersimpan' : 'Wishlist' }}</span>
                        </button>

                        <a
                            href="https://wa.me/?text={{ urlencode('Cek produk Cyleron ini: '.$product->name.' - '.route('products.show', $product->slug)) }}"
                            target="_blank"
                            rel="noopener"
                            class="btn btn--quiet btn--sm"
                        >
                            Bagikan WhatsApp
                        </a>
                    </div>

                    @if ($feedbackMessage)
                        <div class="p-4 text-sm flex items-center justify-between gap-3 rule-ink-top rule-bottom bg-status-done-bg text-status-done-ink">
                            <span>{{ $feedbackMessage }}</span>
                            <a href="{{ route('cart.index') }}" class="underline font-medium shrink-0">Lihat keranjang</a>
                        </div>
                    @endif
                    @if ($feedbackError)
                        <div class="p-4 text-sm rule-ink-top rule-bottom bg-status-cancel-bg text-status-cancel-ink">
                            {{ $feedbackError }}
                        </div>
                    @endif

                    @php
                        $cannotPurchase = $product->isSoldOut() || ($selectedSize !== '' && (! $selectedVariant || $selectedVariant->stock <= 0));
                    @endphp
                    <div class="hidden md:grid grid-cols-2 gap-3 pt-1">
                        <button
                            type="button"
                            wire:click="addToCart"
                            @disabled($cannotPurchase)
                            class="btn btn--quiet w-full"
                        >
                            Tambah ke keranjang
                        </button>
                        <button
                            type="button"
                            wire:click="buyNow"
                            @disabled($cannotPurchase)
                            class="btn btn--primary w-full"
                        >
                            Beli sekarang
                        </button>
                    </div>
                </div>

                {{-- Details & Specifications --}}
                <div class="pt-5 rule-top space-y-4 text-sm">
                    <div class="space-y-1.5">
                        <h2 class="font-display text-xl text-ink">Deskripsi produk</h2>
                        <div class="prose prose-sm max-w-none text-ink-2">
                            <p>{{ $product->description }}</p>
                        </div>
                    </div>

                    <dl class="set text-sm">
                        <div class="py-3 grid grid-cols-12 gap-3">
                            <dt class="col-span-4 font-medium text-ink">Bahan</dt>
                            <dd class="col-span-8 muted-copy">{{ $product->material }}</dd>
                        </div>
                        <div class="py-3 grid grid-cols-12 gap-3">
                            <dt class="col-span-4 font-medium text-ink">Berat kirim</dt>
                            <dd class="col-span-8 muted-copy num">{{ $product->weight_grams }} gram</dd>
                        </div>
                        <div class="py-3 grid grid-cols-12 gap-3">
                            <dt class="col-span-4 font-medium text-ink">Perawatan</dt>
                            <dd class="col-span-8 muted-copy">{{ $product->care_instructions ?? 'Cuci dengan air dingin, hindari pemutih.' }}</dd>
                        </div>
                    </dl>
                </div>
            </div>
        </div>

        {{-- Reviews Section --}}
        <section class="mt-16 pt-10 rule-ink-top">
            <div class="mb-6 space-y-1">
                <h2 class="section-head-ink">Ulasan pembeli ({{ $totalReviewsCount }})</h2>
                <p class="text-sm muted-copy">Hanya pembeli dengan pesanan selesai yang dapat mengirim ulasan.</p>
            </div>

            @if ($canReview)
                <form wire:submit="submitReview" class="mb-8 p-6 studio-well space-y-4">
                    <div class="font-display text-lg text-ink">Tulis ulasan Anda</div>
                    <div class="flex items-center gap-2">
                        <span class="text-sm font-medium muted-copy">Rating:</span>
                        @for ($r = 1; $r <= 5; $r++)
                            <button type="button" wire:click="$set('reviewRating', {{ $r }})" class="cursor-pointer p-1 {{ $r <= $reviewRating ? 'text-accent' : 'text-rule' }}" aria-label="Beri rating {{ $r }}">
                                <svg class="w-5 h-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                </svg>
                            </button>
                        @endfor
                    </div>
                    <div>
                        <label for="review-comment" class="visually-hidden">Komentar ulasan</label>
                        <textarea id="review-comment" wire:model="reviewComment" rows="3" placeholder="Ceritakan kualitas bahan, ukuran, dan pengalaman belanjamu..." class="field"></textarea>
                        @error('reviewComment') <span class="text-xs text-error block mt-1">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label for="review-photo" class="block text-sm font-medium mb-1">Foto produk (opsional, maksimal 2 MB)</label>
                        <input id="review-photo" type="file" wire:model="reviewPhoto" accept="image/*" class="text-sm muted-copy">
                        @error('reviewPhoto') <span class="text-xs text-error block mt-1">{{ $message }}</span> @enderror
                    </div>
                    <button type="submit" class="btn btn--primary">
                        Kirim ulasan
                    </button>
                </form>
            @endif

            @if ($visibleReviews->isEmpty())
                <div class="p-8 studio-well text-center text-sm muted-copy">
                    Belum ada ulasan untuk produk ini.
                </div>
            @else
                <div class="set">
                    @foreach ($visibleReviews as $review)
                        <div wire:key="rev-{{ $review->id }}" class="py-5 space-y-2.5">
                            <div class="flex items-center justify-between gap-4">
                                <div>
                                    <span class="font-medium text-sm text-ink">{{ $review->user?->name }}</span>
                                    <span class="caption-copy ml-2">{{ $review->created_at->format('d M Y') }}</span>
                                </div>
                                <div class="text-sm font-medium num text-ink">
                                    {{ $review->rating }} / 5
                                </div>
                            </div>
                            <p class="text-sm muted-copy">{{ $review->comment }}</p>
                            @if ($review->photo)
                                <img src="{{ route('media.public', $review->photo) }}" alt="Foto ulasan pembeli" width="80" height="80" class="w-20 h-20 object-cover border border-rule rounded-card">
                            @endif
                            @if ($review->admin_reply)
                                <div class="p-3.5 text-sm bg-paper-2 border-l-2 border-accent">
                                    <span class="font-medium text-ink">Balasan Cyleron:</span>
                                    <span class="muted-copy">{{ $review->admin_reply }}</span>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>

                @if ($totalReviewsCount > $visibleReviews->count())
                    <div class="pt-4 flex flex-wrap items-center justify-between gap-3">
                        <span class="caption-copy">Menampilkan {{ $visibleReviews->count() }} dari {{ $totalReviewsCount }} ulasan</span>
                        <button type="button" wire:click="$set('showAllReviews', true)" class="btn btn--quiet btn--sm">
                            Lihat semua ulasan ({{ $totalReviewsCount }})
                        </button>
                    </div>
                @endif
            @endif
        </section>

        {{-- Frequently Bought Together --}}
        @if ($relatedProducts->isNotEmpty())
            <section class="mt-16 pt-10 rule-ink-top">
                <h2 class="section-head-ink mb-6">Sering dibeli bersama</h2>
                <div class="grid grid-cols-[minmax(0,1fr)_minmax(0,1fr)] lg:grid-cols-[minmax(0,1fr)_minmax(0,1fr)_minmax(0,1fr)_minmax(0,1fr)] gap-4 sm:gap-6">
                    @foreach ($relatedProducts as $rel)
                        <x-product-card :product="$rel" />
                    @endforeach
                </div>
            </section>
        @endif
    </div>

    {{-- Mobile Sticky Bottom Buy Bar --}}
    <div class="md:hidden fixed bottom-0 inset-x-0 px-4 py-3 grid grid-cols-2 gap-2.5 rule-ink-top z-30 bg-paper-hi">
        <button
            type="button"
            wire:click="addToCart"
            @disabled($cannotPurchase)
            class="btn btn--quiet w-full"
        >
            Tambah keranjang
        </button>
        <button
            type="button"
            wire:click="buyNow"
            @disabled($cannotPurchase)
            class="btn btn--primary w-full"
        >
            Beli sekarang
        </button>
    </div>

    {{-- Size Chart Modal --}}
    @if ($showSizeChart)
        <div class="fixed inset-0 flex items-center justify-center p-4 z-50 bg-ink/55">
            <div class="studio-sheet max-w-md w-full p-6 space-y-4">
                <div class="flex items-center justify-between pb-3 rule-bottom">
                    <h3 class="font-display text-xl text-ink">Panduan Ukuran</h3>
                    <button type="button" wire:click="$set('showSizeChart', false)" class="btn btn--quiet btn--sm">Tutup</button>
                </div>
                <table class="studio-table">
                    <thead>
                        <tr>
                            <th>Ukuran</th>
                            @if (isset($product->size_chart[0]['waist']))
                                <th>Lingkar pinggang</th>
                                <th>Panjang</th>
                            @else
                                <th>Lebar dada</th>
                                <th>Panjang baju</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($product->size_chart ?? [] as $row)
                            <tr>
                                <td class="font-medium">{{ $row['size'] ?? '-' }}</td>
                                <td class="num muted-copy">{{ $row['chest'] ?? $row['waist'] ?? '-' }}</td>
                                <td class="num muted-copy">{{ $row['length'] ?? '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <p class="caption-copy">Toleransi jahitan 1 sampai 2 cm. Jika ragu antara dua ukuran, pilih satu ukuran di atasnya.</p>
            </div>
        </div>
    @endif
</div>
