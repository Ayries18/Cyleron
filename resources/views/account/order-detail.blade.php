<x-layouts.app :title="'Pesanan #' . $order->order_number . ' | Cyleron'">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12 space-y-6">
        <div class="flex items-center justify-between">
            <a href="{{ route('account.orders') }}" class="nav-link">Kembali ke riwayat pesanan</a>
            <span class="badge">{{ $order->order_status->label() }}</span>
        </div>

        <div class="studio-sheet p-6 sm:p-8 space-y-6">
            <div class="flex flex-wrap justify-between gap-4 pb-5 rule-bottom">
                <div>
                    <h1 class="section-head-ink num" style="font-size: var(--text-section);">{{ $order->order_number }}</h1>
                    <p class="caption-copy mt-1 num">Dipesan pada {{ $order->created_at->format('d M Y, H:i') }} WIB</p>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    @if ($order->order_status->value === 'pending_payment')
                        <a href="{{ route('orders.pay', $order->order_number) }}" class="btn btn--primary btn--sm">
                            Lanjutkan pembayaran
                        </a>
                    @endif
                    @if ($order->order_status->value === 'shipped')
                        <form method="POST" action="{{ route('account.orders.confirm', $order->order_number) }}">
                            @csrf
                            <button type="submit" class="btn btn--primary btn--sm">
                                Konfirmasi pesanan diterima
                            </button>
                        </form>
                    @endif
                </div>
            </div>

            {{-- Tracking Timeline --}}
            @if ($tracking)
                <div class="p-5 studio-well space-y-3">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div class="font-display text-base" style="color: var(--color-ink);">
                            Pelacakan pengiriman ({{ strtoupper($order->courier) }} {{ $order->courier_service }})
                        </div>
                        <span class="badge num">Resi: {{ $order->tracking_number }}</span>
                    </div>
                    <div class="set pt-1">
                        @foreach ($tracking['manifests'] as $step)
                            <div class="py-2.5 text-xs space-y-0.5">
                                <div class="font-medium" style="color: var(--color-ink);">{{ $step['description'] }}</div>
                                <div class="caption-copy num">{{ $step['date'] }}, {{ $step['location'] }}</div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- Items --}}
            <div class="space-y-2">
                <h2 class="font-display text-lg" style="color: var(--color-ink);">Item pesanan</h2>
                <div class="set">
                    @foreach ($order->items as $item)
                        <div class="flex items-center justify-between gap-4 py-3.5">
                            <div>
                                <div class="font-medium text-sm" style="color: var(--color-ink);">{{ $item->product_name }}</div>
                                <div class="caption-copy num">{{ $item->size }} / {{ $item->color }} x {{ $item->quantity }} @ Rp{{ number_format($item->unit_price, 0, ',', '.') }}</div>
                                @if ($order->order_status->value === 'completed' && $item->product)
                                    <a href="{{ route('products.show', $item->product->slug) }}" class="inline-block mt-1 text-xs underline" style="color: var(--color-ink);">
                                        Tulis ulasan produk
                                    </a>
                                @endif
                            </div>
                            <div class="font-medium text-sm price-tabular num" style="color: var(--color-ink);">Rp{{ number_format($item->subtotal, 0, ',', '.') }}</div>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Address & Cost Summary --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-4 rule-top text-sm">
                <div class="space-y-1">
                    <div class="caption-copy">Alamat pengiriman</div>
                    <div class="font-medium" style="color: var(--color-ink);">{{ $order->shipping_address_snapshot['recipient_name'] ?? '' }}</div>
                    <div class="muted-copy num">{{ $order->shipping_address_snapshot['phone'] ?? '' }}</div>
                    <div class="muted-copy">
                        {{ $order->shipping_address_snapshot['address_line'] ?? '' }},
                        {{ $order->shipping_address_snapshot['city_name'] ?? '' }},
                        {{ $order->shipping_address_snapshot['province_name'] ?? '' }}
                        {{ $order->shipping_address_snapshot['postal_code'] ?? '' }}
                    </div>
                </div>

                <div class="space-y-1.5">
                    <div class="caption-copy">Rincian pembayaran ({{ $order->payment_method->shortLabel() }})</div>
                    <div class="flex justify-between muted-copy"><span>Subtotal</span><span class="num">Rp{{ number_format($order->subtotal, 0, ',', '.') }}</span></div>
                    <div class="flex justify-between muted-copy"><span>Ongkir ({{ strtoupper($order->courier) }} {{ $order->courier_service }})</span><span class="num">Rp{{ number_format($order->shipping_cost, 0, ',', '.') }}</span></div>
                    @if ($order->cod_fee > 0)
                        <div class="flex justify-between muted-copy"><span>Biaya COD</span><span class="num">Rp{{ number_format($order->cod_fee, 0, ',', '.') }}</span></div>
                    @endif
                    @if ($order->discount_amount > 0)
                        <div class="flex justify-between text-success"><span>Diskon promo</span><span class="price-tabular num">-Rp{{ number_format($order->discount_amount, 0, ',', '.') }}</span></div>
                    @endif
                    <div class="flex justify-between font-bold text-xl pt-2 rule-top">
                        <span>Total</span>
                        <span class="price-tabular num" style="color: var(--color-ink);">Rp{{ number_format($order->total_amount, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>
