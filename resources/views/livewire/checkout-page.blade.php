<div class="studio-shell py-8 sm:py-12">
    <h1 class="section-head-ink mb-6" style="font-size: var(--text-section);">Checkout pesanan</h1>

    @if ($checkoutError)
        <div class="mb-6 p-4 text-sm rule-ink-top rule-bottom" style="background: var(--color-status-cancel-bg); color: var(--color-status-cancel-ink);">
            {{ $checkoutError }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        {{-- Left Column: Address, Shipping, Payment --}}
        <div class="lg:col-span-7 space-y-8">
            {{-- 1. Shipping Address --}}
            <section class="p-6 studio-card space-y-4">
                <div class="flex items-center justify-between pb-3 rule-bottom">
                    <h2 class="font-display text-xl" style="color: var(--color-ink);">1. Alamat pengiriman</h2>
                    @if ($savedAddresses->isNotEmpty())
                        <button type="button" wire:click="enableNewAddress" class="text-sm underline cursor-pointer">
                            Tambah alamat baru
                        </button>
                    @endif
                </div>

                @if ($savedAddresses->isNotEmpty() && ! $useNewAddress)
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        @foreach ($savedAddresses as $addr)
                            <button
                                type="button"
                                wire:key="addr-{{ $addr->id }}"
                                wire:click="selectSavedAddress({{ $addr->id }})"
                                class="text-left p-4 cursor-pointer"
                                style="border-radius: var(--radius-card); border: {{ $selectedAddressId === $addr->id ? '2px solid var(--color-ink)' : '1px solid var(--color-rule)' }}; background: {{ $selectedAddressId === $addr->id ? 'var(--color-paper-2)' : 'var(--color-paper-hi)' }};"
                            >
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-xs font-medium" style="color: var(--color-ink);">{{ $addr->label }}</span>
                                    @if ($addr->is_default)
                                        <span class="badge">Utama</span>
                                    @endif
                                </div>
                                <div class="font-medium text-sm mt-1.5" style="color: var(--color-ink);">{{ $addr->recipient_name }}</div>
                                <div class="caption-copy num">{{ $addr->phone }}</div>
                                <p class="text-xs muted-copy mt-1.5 line-clamp-2">{{ $addr->formattedFullAddress() }}</p>
                            </button>
                        @endforeach
                    </div>
                @endif

                @if ($useNewAddress || $savedAddresses->isEmpty())
                    <div class="space-y-3 pt-1">
                        @if ($savedAddresses->isNotEmpty())
                            <button type="button" wire:click="selectSavedAddress({{ $savedAddresses->first()->id }})" class="text-xs underline cursor-pointer">
                                Gunakan alamat tersimpan
                            </button>
                        @endif

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-medium muted-copy mb-1">Nama penerima</label>
                                <input type="text" wire:model="recipientName" class="field field--sm">
                                @error('recipientName') <span class="text-xs text-error">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="block text-xs font-medium muted-copy mb-1">Nomor HP / WhatsApp</label>
                                <input type="text" wire:model="phone" class="field field--sm">
                                @error('phone') <span class="text-xs text-error">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-medium muted-copy mb-1">Provinsi</label>
                                <select wire:model.live="provinceId" class="field field--sm">
                                    <option value="0">Pilih provinsi</option>
                                    @foreach ($provinces as $prov)
                                        <option value="{{ $prov['province_id'] }}">{{ $prov['province'] }}</option>
                                    @endforeach
                                </select>
                                @error('provinceId') <span class="text-xs text-error">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="block text-xs font-medium muted-copy mb-1">Kota / Kabupaten</label>
                                <select wire:model.live="cityId" class="field field--sm">
                                    <option value="0">Pilih kota</option>
                                    @foreach ($cities as $c)
                                        <option value="{{ $c['city_id'] }}">{{ $c['city_name'] }}</option>
                                    @endforeach
                                </select>
                                @error('cityId') <span class="text-xs text-error">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-medium muted-copy mb-1">Alamat lengkap (jalan, RT/RW, patokan)</label>
                            <textarea wire:model="addressLine" rows="2" class="field"></textarea>
                            @error('addressLine') <span class="text-xs text-error">{{ $message }}</span> @enderror
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 items-center">
                            <div>
                                <label class="block text-xs font-medium muted-copy mb-1">Kode pos</label>
                                <input type="text" wire:model="postalCode" class="field field--sm">
                                @error('postalCode') <span class="text-xs text-error">{{ $message }}</span> @enderror
                            </div>
                            <label class="flex items-center gap-2 text-xs font-medium muted-copy pt-4">
                                <input type="checkbox" wire:model="saveNewAddress" class="w-4 h-4">
                                Simpan alamat ini untuk belanja berikutnya
                            </label>
                        </div>
                    </div>
                @endif
            </section>

            {{-- 2. Courier & Automatic Shipping Rate --}}
            <section class="p-6 studio-card space-y-4">
                <div class="flex items-center justify-between pb-3 rule-bottom">
                    <h2 class="font-display text-xl" style="color: var(--color-ink);">2. Pilih kurir pengiriman</h2>
                    <span class="caption-copy num">Berat total {{ $totalWeight }} g</span>
                </div>

                @if ($shippingRates === [])
                    <div class="p-4 studio-well text-xs muted-copy">
                        Pilih provinsi dan kota tujuan terlebih dahulu untuk menghitung ongkir otomatis.
                    </div>
                @else
                    <div class="set">
                        @foreach ($shippingRates as $rate)
                            @php $key = $rate['courier'].'|'.$rate['service']; @endphp
                            <label wire:key="rate-{{ $key }}" class="flex items-center justify-between py-3.5 px-2 cursor-pointer" style="background: {{ $selectedRateKey === $key ? 'var(--color-paper-2)' : 'transparent' }};">
                                <div class="flex items-center gap-3">
                                    <input type="radio" wire:model.live="selectedRateKey" value="{{ $key }}" class="w-4 h-4">
                                    <div>
                                        <div class="font-medium text-sm" style="color: var(--color-ink);">{{ $rate['courier_name'] }} {{ $rate['service'] }}</div>
                                        <div class="caption-copy">{{ $rate['description'] }}, estimasi {{ $rate['etd'] }}</div>
                                    </div>
                                </div>
                                <div class="font-medium text-sm num" style="color: var(--color-ink);">
                                    Rp{{ number_format($rate['cost'], 0, ',', '.') }}
                                </div>
                            </label>
                        @endforeach
                    </div>
                @endif
                @error('selectedRateKey') <span class="text-xs text-error">{{ $message }}</span> @enderror
            </section>

            {{-- 3. Payment Method --}}
            <section class="p-6 studio-card space-y-3">
                <h2 class="font-display text-xl pb-2 rule-bottom" style="color: var(--color-ink);">3. Metode pembayaran</h2>

                <label class="flex items-start gap-3 p-4 cursor-pointer" style="border-radius: var(--radius-card); border: {{ $paymentMethod === 'midtrans' ? '2px solid var(--color-ink)' : '1px solid var(--color-rule)' }}; background: {{ $paymentMethod === 'midtrans' ? 'var(--color-paper-2)' : 'var(--color-paper-hi)' }};">
                    <input type="radio" wire:model.live="paymentMethod" value="midtrans" class="mt-1 w-4 h-4">
                    <div class="flex-1">
                        <div class="font-medium text-sm" style="color: var(--color-ink);">QRIS, Virtual Account, atau E-Wallet (Midtrans)</div>
                        <div class="caption-copy mt-0.5">QRIS, VA BCA/BRI/Mandiri, GoPay, DANA, OVO. Status terverifikasi otomatis.</div>
                    </div>
                </label>

                <label class="flex items-start gap-3 p-4 cursor-pointer" style="border-radius: var(--radius-card); border: {{ $paymentMethod === 'manual_transfer' ? '2px solid var(--color-ink)' : '1px solid var(--color-rule)' }}; background: {{ $paymentMethod === 'manual_transfer' ? 'var(--color-paper-2)' : 'var(--color-paper-hi)' }};">
                    <input type="radio" wire:model.live="paymentMethod" value="manual_transfer" class="mt-1 w-4 h-4">
                    <div class="flex-1">
                        <div class="font-medium text-sm" style="color: var(--color-ink);">Transfer Bank Manual (BCA, BRI, Mandiri)</div>
                        <div class="caption-copy mt-0.5">Transfer ke rekening resmi Cyleron lalu unggah bukti bayar untuk verifikasi admin.</div>
                    </div>
                </label>

                <label class="flex items-start gap-3 p-4 cursor-pointer" style="border-radius: var(--radius-card); border: {{ $paymentMethod === 'cod' ? '2px solid var(--color-ink)' : '1px solid var(--color-rule)' }}; background: {{ $paymentMethod === 'cod' ? 'var(--color-paper-2)' : 'var(--color-paper-hi)' }};">
                    <input type="radio" wire:model.live="paymentMethod" value="cod" class="mt-1 w-4 h-4">
                    <div class="flex-1">
                        <div class="flex items-center justify-between gap-2">
                            <span class="font-medium text-sm" style="color: var(--color-ink);">COD (Bayar di Tempat)</span>
                            <span class="badge num">Biaya layanan Rp{{ number_format((int) config('cyleron.cod.fee', 5000), 0, ',', '.') }}</span>
                        </div>
                        <div class="caption-copy mt-0.5">Bayar tunai ke kurir saat paket tiba (maksimal total pesanan Rp{{ number_format($codMaxTotal, 0, ',', '.') }}).</div>
                    </div>
                </label>

                <div class="pt-2">
                    <label for="checkout-notes" class="block text-xs font-medium muted-copy mb-1">Catatan pesanan (opsional)</label>
                    <input id="checkout-notes" type="text" wire:model="notes" placeholder="Contoh: Titipkan ke satpam jika rumah kosong" class="field field--sm">
                </div>
            </section>
        </div>

        {{-- Right Column: Summary --}}
        <div class="lg:col-span-5">
            <div class="sticky top-20 p-6 studio-well space-y-5">
                <h2 class="font-display text-xl" style="color: var(--color-ink);">Ringkasan pesanan</h2>

                <div class="space-y-3 max-h-64 overflow-y-auto pr-1">
                    @foreach ($items as $item)
                        <div class="flex items-center gap-3 text-sm">
                            <img src="{{ $item->product->primaryImageUrl() }}" alt="{{ $item->product->name }}" width="48" height="56" class="w-12 h-14 object-cover shrink-0" style="border: var(--rule-hair) solid var(--color-rule); border-radius: var(--radius-card);">
                            <div class="flex-1 min-w-0">
                                <div class="font-medium truncate" style="color: var(--color-ink);">{{ $item->product->name }}</div>
                                <div class="caption-copy num">{{ $item->variant->size }} / {{ $item->variant->color }} x {{ $item->quantity }}</div>
                            </div>
                            <div class="font-semibold price-tabular num" style="color: var(--color-ink);">Rp{{ number_format($item->subtotal(), 0, ',', '.') }}</div>
                        </div>
                    @endforeach
                </div>

                {{-- Promo --}}
                <div class="pt-3 rule-top">
                    @if ($appliedPromoCode)
                        <div class="flex items-center justify-between p-3 text-xs" style="background: var(--color-status-done-bg); color: var(--color-status-done-ink); border-radius: var(--radius-card);">
                            <span class="font-medium">{{ $appliedPromoCode }} ({{ $promoLabel }})</span>
                            <button type="button" wire:click="removePromo" class="underline cursor-pointer">Hapus</button>
                        </div>
                    @else
                        <div class="flex gap-2">
                            <input type="text" wire:model="promoCode" placeholder="Kode promo" class="field field--sm flex-1">
                            <button type="button" wire:click="applyPromo" class="btn btn--quiet btn--sm shrink-0">Terapkan</button>
                        </div>
                    @endif
                    @if ($promoError)
                        <div class="text-xs text-error mt-1">{{ $promoError }}</div>
                    @endif
                </div>

                <div class="pt-3 rule-top space-y-2 text-sm">
                    <div class="flex justify-between muted-copy">
                        <span>Subtotal produk</span>
                        <span class="font-medium num" style="color: var(--color-ink);">Rp{{ number_format($subtotal, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between muted-copy">
                        <span>Ongkos kirim</span>
                        <span class="font-medium num" style="color: var(--color-ink);">Rp{{ number_format($shippingCost, 0, ',', '.') }}</span>
                    </div>
                    @if ($codFee > 0)
                        <div class="flex justify-between muted-copy">
                            <span>Biaya layanan COD</span>
                            <span class="font-medium num" style="color: var(--color-ink);">Rp{{ number_format($codFee, 0, ',', '.') }}</span>
                        </div>
                    @endif
                    @if ($discountAmount > 0)
                        <div class="flex justify-between text-success">
                            <span>Diskon promo</span>
                            <span class="font-medium price-tabular num">-Rp{{ number_format($discountAmount, 0, ',', '.') }}</span>
                        </div>
                    @endif
                </div>

                <div class="pt-3 rule-ink-top flex items-baseline justify-between">
                    <span class="font-medium text-sm" style="color: var(--color-ink);">Total bayar</span>
                    <span class="font-bold text-2xl price-tabular num" style="color: var(--color-ink);">Rp{{ number_format($totalAmount, 0, ',', '.') }}</span>
                </div>

                <button
                    type="button"
                    wire:click="placeOrder"
                    wire:loading.attr="disabled"
                    class="btn btn--primary w-full"
                >
                    <span wire:loading.remove wire:target="placeOrder">Buat pesanan sekarang</span>
                    <span wire:loading wire:target="placeOrder">Memproses pesanan...</span>
                </button>
            </div>
        </div>
    </div>
</div>
