<x-layouts.admin title="Dashboard Admin — Cyleron" heading="Dashboard Penjualan">
    <div class="space-y-6">
        {{-- KPI Strip --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="p-5 studio-card">
                <div class="caption-copy">Penjualan Hari Ini</div>
                <div class="font-display text-2xl num mt-1.5" style="color: var(--color-ink);">Rp{{ number_format($todaySales, 0, ',', '.') }}</div>
                <div class="caption-copy mt-1">Pesanan non-dibatalkan</div>
            </div>
            <div class="p-5 studio-card">
                <div class="caption-copy">Pesanan perlu diproses</div>
                <div class="font-display text-2xl num mt-1.5" style="color: var(--color-ink);">{{ $newOrdersCount }}</div>
                <div class="caption-copy mt-1">Menunggu bayar dan diproses</div>
            </div>
            <div class="p-5 studio-card">
                <div class="caption-copy">Total produk</div>
                <div class="font-display text-2xl num mt-1.5" style="color: var(--color-ink);">{{ $totalProducts }}</div>
                <div class="caption-copy mt-1">Aktif di katalog</div>
            </div>
            <div class="p-5 studio-card">
                <div class="caption-copy">Varian stok menipis</div>
                <div class="font-display text-2xl num mt-1.5 text-error">{{ $lowStockVariants->count() }}</div>
                <div class="caption-copy mt-1">Stok 5 pcs ke bawah</div>
            </div>
        </div>

        {{-- Chart + Low Stock --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <div class="lg:col-span-7 p-6 studio-card">
                <div class="flex items-center justify-between mb-6 pb-3 rule-bottom">
                    <h2 class="font-display text-lg" style="color: var(--color-ink);">Penjualan 7 hari terakhir</h2>
                    <a href="{{ route('admin.reports.index') }}" class="text-xs underline">Laporan lengkap</a>
                </div>
                <div class="h-52 flex items-end gap-3">
                    @foreach ($chartDays as $day)
                        @php $height = max(6, (int) round(($day['total'] / $maxChartValue) * 100)); @endphp
                        <div class="flex-1 flex flex-col items-center gap-2 h-full justify-end">
                            <div class="caption-copy num">
                                {{ $day['total'] > 0 ? number_format($day['total'] / 1000, 0) . 'k' : '0' }}
                            </div>
                            <div class="w-full max-w-[44px]" style="height: {{ $height }}%; background: var(--color-accent); border-radius: var(--radius-card) var(--radius-card) 0 0;"></div>
                            <div class="caption-copy num">{{ $day['label'] }}</div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="lg:col-span-5 p-6 studio-card">
                <h2 class="font-display text-lg pb-3 mb-4 rule-bottom" style="color: var(--color-ink);">Peringatan stok menipis</h2>
                <div class="set">
                    @forelse ($lowStockVariants as $variant)
                        <div class="flex items-center justify-between py-3 text-xs">
                            <div>
                                <div class="font-medium" style="color: var(--color-ink);">{{ $variant->product?->name }}</div>
                                <div class="caption-copy">{{ $variant->size }} / {{ $variant->color }}</div>
                            </div>
                            <span class="badge num {{ $variant->stock === 0 ? 'badge--cancel' : 'badge--pending' }}">
                                {{ $variant->stock }} pcs
                            </span>
                        </div>
                    @empty
                        <p class="text-sm muted-copy py-3">Semua stok varian aman.</p>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Top Products & Recent Orders --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <div class="lg:col-span-5 p-6 studio-card">
                <h2 class="font-display text-lg pb-3 mb-4 rule-bottom" style="color: var(--color-ink);">Produk terlaris</h2>
                <div class="set">
                    @foreach ($topProducts as $prod)
                        <div class="flex items-center justify-between py-3 text-sm">
                            <div>
                                <div class="font-medium" style="color: var(--color-ink);">{{ $prod->name }}</div>
                                <div class="caption-copy">{{ $prod->category?->name }}</div>
                            </div>
                            <span class="font-medium num" style="color: var(--color-ink);">{{ $prod->sold_count }} terjual</span>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="lg:col-span-7 p-6 studio-card">
                <div class="flex items-center justify-between pb-3 mb-4 rule-bottom">
                    <h2 class="font-display text-lg" style="color: var(--color-ink);">Pesanan terbaru</h2>
                    <a href="{{ route('admin.orders.index') }}" class="text-xs underline">Kelola semua</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="studio-table">
                        <thead>
                            <tr>
                                <th>Order</th>
                                <th>Pembeli</th>
                                <th>Total</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($recentOrders as $ord)
                                <tr>
                                    <td class="font-medium num">
                                        <a href="{{ route('admin.orders.show', $ord) }}" class="underline">{{ $ord->order_number }}</a>
                                    </td>
                                    <td class="muted-copy">{{ $ord->user?->name }}</td>
                                    <td class="font-medium num">Rp{{ number_format($ord->total_amount, 0, ',', '.') }}</td>
                                    <td>
                                        <span class="badge {{ $ord->order_status->badgeClasses() }}">
                                            {{ $ord->order_status->label() }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-layouts.admin>
