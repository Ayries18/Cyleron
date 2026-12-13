<x-layouts.admin :title="'Pesanan #' . $order->order_number" :heading="'Detail Pesanan ' . $order->order_number">
    <div class="max-w-5xl space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <a href="{{ route('admin.orders.index') }}" class="nav-link">Kembali ke daftar pesanan</a>
            <div class="flex items-center gap-2">
                <a href="{{ route('admin.orders.label', $order) }}" target="_blank" class="btn btn--quiet btn--sm">
                    Cetak label pengiriman
                </a>
                <form
                    method="POST"
                    action="{{ route('admin.orders.destroy', $order) }}"
                    onsubmit="return confirm('Hapus pesanan {{ $order->order_number }} secara permanen?')"
                >
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn--danger btn--sm">Hapus pesanan</button>
                </form>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            <div class="lg:col-span-7 space-y-6">
                <div class="studio-card p-6 space-y-4">
                    <h2 class="font-display text-lg pb-2 rule-bottom" style="color: var(--color-ink);">Item pesanan</h2>
                    <div class="set">
                        @foreach ($order->items as $item)
                            <div class="flex items-center justify-between py-3 text-sm">
                                <div>
                                    <div class="font-medium" style="color: var(--color-ink);">{{ $item->product_name }}</div>
                                    <div class="caption-copy">{{ $item->size }} / {{ $item->color }} x {{ $item->quantity }}</div>
                                </div>
                                <div class="font-medium price-tabular num">Rp{{ number_format($item->subtotal, 0, ',', '.') }}</div>
                            </div>
                        @endforeach
                    </div>

                    <div class="pt-3 rule-top text-sm space-y-1">
                        <div class="flex justify-between muted-copy"><span>Subtotal</span><span class="num">Rp{{ number_format($order->subtotal, 0, ',', '.') }}</span></div>
                        <div class="flex justify-between muted-copy"><span>Ongkir ({{ strtoupper($order->courier) }} {{ $order->courier_service }})</span><span class="num">Rp{{ number_format($order->shipping_cost, 0, ',', '.') }}</span></div>
                        @if ($order->cod_fee > 0)
                            <div class="flex justify-between muted-copy"><span>Biaya COD</span><span class="num">Rp{{ number_format($order->cod_fee, 0, ',', '.') }}</span></div>
                        @endif
                        @if ($order->discount_amount > 0)
                            <div class="flex justify-between text-success"><span>Diskon</span><span class="price-tabular num">-Rp{{ number_format($order->discount_amount, 0, ',', '.') }}</span></div>
                        @endif
                        <div class="flex justify-between font-display text-xl pt-2 rule-top">
                            <span>Total</span>
                            <span class="num" style="color: var(--color-ink);">Rp{{ number_format($order->total_amount, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>

                <div class="studio-card p-6 text-sm space-y-2">
                    <h2 class="font-display text-lg pb-2 rule-bottom" style="color: var(--color-ink);">Tujuan pengiriman</h2>
                    <div class="font-medium">{{ $order->shipping_address_snapshot['recipient_name'] ?? '' }}</div>
                    <div class="muted-copy num">{{ $order->shipping_address_snapshot['phone'] ?? '' }}</div>
                    <p class="muted-copy">
                        {{ $order->shipping_address_snapshot['address_line'] ?? '' }},
                        {{ $order->shipping_address_snapshot['city_name'] ?? '' }},
                        {{ $order->shipping_address_snapshot['province_name'] ?? '' }}
                        {{ $order->shipping_address_snapshot['postal_code'] ?? '' }}
                    </p>
                    @if ($order->notes)
                        <div class="p-3 text-xs" style="background: var(--color-status-pending-bg); color: var(--color-status-pending-ink); border-radius: var(--radius-card);">
                            Catatan pembeli: {{ $order->notes }}
                        </div>
                    @endif
                </div>
            </div>

            <div class="lg:col-span-5 space-y-6">
                @if ($order->payment_method->value === 'manual_transfer')
                    <div class="studio-card p-6 space-y-4">
                        <h2 class="font-display text-lg" style="color: var(--color-ink);">Verifikasi transfer manual</h2>
                        <div class="text-xs flex items-center gap-2">
                            <span>Status pembayaran:</span>
                            <span class="badge {{ $order->payment_status->badgeClasses() }}">
                                {{ $order->payment_status->label() }}
                            </span>
                        </div>

                        @if ($order->payment?->proof_image)
                            <a href="{{ route('media.public', $order->payment->proof_image) }}" target="_blank" class="block">
                                <img src="{{ route('media.public', $order->payment->proof_image) }}" alt="Bukti transfer" width="400" height="256" class="w-full max-h-64 object-contain" style="border: var(--rule-hair) solid var(--color-rule); border-radius: var(--radius-card); background: var(--color-paper-2);">
                            </a>
                            @if ($order->payment_status->value !== 'paid')
                                <div class="flex gap-2">
                                    <form method="POST" action="{{ route('admin.orders.verify', $order) }}" class="flex-1">
                                        @csrf
                                        <input type="hidden" name="decision" value="approve">
                                        <button type="submit" class="btn btn--primary btn--sm w-full">
                                            Setujui pembayaran
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.orders.verify', $order) }}" class="flex-1">
                                        @csrf
                                        <input type="hidden" name="decision" value="reject">
                                        <button type="submit" class="btn btn--danger btn--sm w-full">
                                            Tolak bukti
                                        </button>
                                    </form>
                                </div>
                            @endif
                        @else
                            <p class="caption-copy">Pembeli belum mengunggah bukti transfer.</p>
                        @endif
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.orders.status', $order) }}" class="studio-card p-6 space-y-4">
                    @csrf
                    @method('PATCH')
                    <h2 class="font-display text-lg pb-2 rule-bottom" style="color: var(--color-ink);">Update status dan nomor resi</h2>

                    <div>
                        <label class="block text-xs font-medium muted-copy mb-1">Status pesanan</label>
                        <select name="order_status" class="field field--sm">
                            @foreach (\App\Enums\OrderStatus::cases() as $st)
                                <option value="{{ $st->value }}" @selected($order->order_status === $st)>{{ $st->label() }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-medium muted-copy mb-1">Nomor resi ({{ strtoupper($order->courier) }} {{ $order->courier_service }})</label>
                        <input type="text" name="tracking_number" value="{{ old('tracking_number', $order->tracking_number) }}" placeholder="Masukkan resi pengiriman..." class="field field--sm num">
                    </div>

                    <button type="submit" class="btn btn--primary w-full">
                        Simpan perubahan pesanan
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-layouts.admin>
