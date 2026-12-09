<x-layouts.app title="Riwayat Pesanan | Cyleron">
    <div class="studio-shell py-8 sm:py-12">
        <h1 class="section-head-ink mb-4" style="font-size: var(--text-section);">Pesanan saya</h1>
        @include('account._nav')

        <div class="flex flex-wrap gap-2 mb-6">
            <a href="{{ route('account.orders') }}" class="btn btn--sm {{ $activeStatus === '' ? 'btn--primary' : 'btn--quiet' }}">Semua</a>
            @foreach (\App\Enums\OrderStatus::cases() as $st)
                <a href="{{ route('account.orders', ['status' => $st->value]) }}" class="btn btn--sm {{ $activeStatus === $st->value ? 'btn--primary' : 'btn--quiet' }}">
                    {{ $st->label() }}
                </a>
            @endforeach
        </div>

        <div class="space-y-4">
            @forelse ($orders as $order)
                <div class="p-5 studio-card space-y-4">
                    <div class="flex flex-wrap items-center justify-between gap-2 pb-3 rule-bottom">
                        <div>
                            <span class="font-display text-base num" style="color: var(--color-ink);">{{ $order->order_number }}</span>
                            <span class="caption-copy ml-2 num">{{ $order->created_at->format('d M Y, H:i') }}</span>
                        </div>
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="badge">{{ $order->order_status->label() }}</span>
                            <span class="badge">{{ $order->payment_method->shortLabel() }} ({{ $order->payment_status->label() }})</span>
                        </div>
                    </div>

                    <div class="space-y-2">
                        @foreach ($order->items->take(2) as $item)
                            <div class="flex items-center justify-between text-sm">
                                <div class="muted-copy">
                                    <span class="font-medium" style="color: var(--color-ink);">{{ $item->product_name }}</span>
                                    <span class="caption-copy">({{ $item->size }}/{{ $item->color }} x {{ $item->quantity }})</span>
                                </div>
                                <span class="font-medium price-tabular num" style="color: var(--color-ink);">Rp{{ number_format($item->subtotal, 0, ',', '.') }}</span>
                            </div>
                        @endforeach
                        @if ($order->items->count() > 2)
                            <div class="caption-copy">+ {{ $order->items->count() - 2 }} item lainnya</div>
                        @endif
                    </div>

                    <div class="pt-3 rule-top flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <span class="caption-copy">Total belanja:</span>
                            <span class="font-bold text-lg price-tabular num ml-1" style="color: var(--color-ink);">Rp{{ number_format($order->total_amount, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex items-center gap-2">
                            @if ($order->order_status->value === 'pending_payment')
                                <a href="{{ route('orders.pay', $order->order_number) }}" class="btn btn--primary btn--sm">
                                    Bayar sekarang
                                </a>
                            @endif
                            <a href="{{ route('account.orders.show', $order->order_number) }}" class="btn btn--quiet btn--sm">
                                Detail dan lacak
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="p-10 studio-well text-center text-sm muted-copy">
                    Belum ada pesanan pada kategori ini.
                </div>
            @endforelse
        </div>

        <div class="mt-6">
            {{ $orders->links() }}
        </div>
    </div>
</x-layouts.app>
