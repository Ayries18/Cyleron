<div class="studio-shell py-8 sm:py-12">
    <h1 class="section-head-ink mb-6">Keranjang belanja</h1>

    @if ($items->isEmpty())
        <div class="p-10 sm:p-14 text-center studio-well space-y-5">
            <div class="w-16 h-16 mx-auto rounded-full flex items-center justify-center bg-paper-hi border border-rule text-ink">
                <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                </svg>
            </div>
            <div class="space-y-2 max-w-md mx-auto">
                <div class="font-display text-2xl font-bold text-ink">Keranjang Anda masih kosong</div>
                <p class="text-sm muted-copy">Jelajahi kaos boxy 240 GSM, hoodie fleece, kemeja kerja, dan celana cargo dari lima lini Cyleron.</p>
            </div>
            <div class="pt-1 flex flex-wrap justify-center gap-3">
                <a href="{{ route('catalog.index') }}" class="btn btn--primary">
                    Mulai belanja
                </a>
                <a href="{{ route('catalog.index', ['sort' => 'terlaris']) }}" class="btn btn--quiet">
                    Lihat produk terlaris
                </a>
            </div>
        </div>

        @if ($recommendedProducts->isNotEmpty())
            <section class="mt-12 pt-8 rule-ink-top">
                <div class="flex items-center justify-between gap-4 mb-6">
                    <h2 class="section-head-ink">Rekomendasi untuk Anda</h2>
                    <a href="{{ route('catalog.index') }}" class="text-sm font-medium nav-link">Lihat semua</a>
                </div>
                <div class="grid grid-cols-[minmax(0,1fr)_minmax(0,1fr)] lg:grid-cols-[minmax(0,1fr)_minmax(0,1fr)_minmax(0,1fr)_minmax(0,1fr)] gap-4 sm:gap-6">
                    @foreach ($recommendedProducts as $recommended)
                        <x-product-card :product="$recommended" />
                    @endforeach
                </div>
            </section>
        @endif
    @else
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <div class="lg:col-span-8 set">
                @foreach ($items as $item)
                    <div wire:key="cart-item-{{ $item->id }}" class="flex gap-4 py-5">
                        <a href="{{ route('products.show', $item->product->slug) }}" class="photo-frame w-20 sm:w-24 aspect-[4/5] shrink-0">
                            <img src="{{ $item->product->primaryImageUrl() }}" alt="{{ $item->product->name }}" width="96" height="120">
                        </a>

                        <div class="flex-1 min-w-0 flex flex-col justify-between">
                            <div class="flex items-start justify-between gap-3">
                                <div class="space-y-1">
                                    <a href="{{ route('products.show', $item->product->slug) }}" class="font-display text-base sm:text-lg no-underline text-ink hover:underline">
                                        {{ $item->product->name }}
                                    </a>
                                    <div class="caption-copy num">
                                        Ukuran {{ $item->variant->size }} | Warna {{ $item->variant->color }} | Stok {{ $item->variant->stock }}
                                    </div>
                                </div>
                                <button
                                    type="button"
                                    wire:click="removeItem({{ $item->id }})"
                                    class="text-xs underline text-error cursor-pointer shrink-0"
                                >
                                    Hapus
                                </button>
                            </div>

                            <div class="mt-3 flex flex-wrap items-center justify-between gap-3">
                                <div class="inline-flex items-center border border-muted rounded-card bg-paper-hi">
                                    <button type="button" wire:click="updateQuantity({{ $item->id }}, {{ $item->quantity - 1 }})" class="px-3 py-1.5 font-medium cursor-pointer" aria-label="Kurangi">−</button>
                                    <span class="w-9 text-center text-sm font-medium num">{{ $item->quantity }}</span>
                                    <button type="button" wire:click="updateQuantity({{ $item->id }}, {{ $item->quantity + 1 }})" @disabled($item->quantity >= $item->variant->stock) class="px-3 py-1.5 font-medium disabled:opacity-40 cursor-pointer" aria-label="Tambah">+</button>
                                </div>

                                <div class="text-right">
                                    <div class="font-semibold text-base price-tabular num text-ink">
                                        Rp{{ number_format($item->subtotal(), 0, ',', '.') }}
                                    </div>
                                    <div class="caption-copy price-tabular num">
                                        Rp{{ number_format($item->unitPrice(), 0, ',', '.') }} per item
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="lg:col-span-4 space-y-5">
                {{-- Promo Box --}}
                <div class="p-5 studio-well space-y-3">
                    <div class="text-sm font-medium text-ink">Kode promo</div>
                    @if ($appliedPromoCode)
                        <div class="flex items-center justify-between p-3 text-sm bg-status-done-bg text-status-done-ink rounded-card">
                            <div>
                                <div class="font-medium">{{ $appliedPromoCode }}</div>
                                <div class="text-xs">{{ $promoLabel }}</div>
                            </div>
                            <button type="button" wire:click="removePromo" class="text-xs underline cursor-pointer">Hapus</button>
                        </div>
                    @else
                        <form wire:submit="applyPromo" class="flex gap-2">
                            <label for="cart-promo" class="visually-hidden">Kode promo</label>
                            <input
                                id="cart-promo"
                                type="text"
                                wire:model="promoCode"
                                placeholder="Contoh: CYLERON15"
                                class="field field--sm flex-1"
                            >
                            <button type="submit" class="btn btn--quiet btn--sm shrink-0">Pakai</button>
                        </form>
                    @endif
                    @if ($promoError)
                        <div class="text-xs text-error">{{ $promoError }}</div>
                    @endif
                </div>

                {{-- Summary --}}
                <div class="p-6 studio-card space-y-4">
                    <h2 class="font-display text-xl text-ink">Ringkasan belanja</h2>
                    <div class="space-y-2 text-sm">
                        <div class="flex justify-between muted-copy">
                            <span>Subtotal ({{ $items->sum('quantity') }} item)</span>
                            <span class="font-medium num text-ink">Rp{{ number_format($subtotal, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between muted-copy">
                            <span>Estimasi berat</span>
                            <span class="font-medium num text-ink">{{ number_format($totalWeight / 1000, 2, ',', '.') }} kg</span>
                        </div>
                        @if ($discountAmount > 0)
                            <div class="flex justify-between text-success">
                                <span>Diskon promo</span>
                                <span class="font-medium num">−Rp{{ number_format($discountAmount, 0, ',', '.') }}</span>
                            </div>
                        @endif
                        <div class="flex justify-between caption-copy">
                            <span>Ongkos kirim</span>
                            <span>Dihitung saat checkout</span>
                        </div>
                    </div>

                    <div class="pt-3 rule-top flex items-baseline justify-between">
                        <span class="font-medium text-sm text-ink">Total sementara</span>
                        <span class="font-bold text-2xl price-tabular num text-ink">Rp{{ number_format($estimatedTotal, 0, ',', '.') }}</span>
                    </div>

                    <a href="{{ route('checkout.index') }}" class="btn btn--primary w-full">
                        Lanjut ke checkout
                    </a>
                </div>
            </div>
        </div>
    @endif
</div>
