<x-layouts.admin title="Laporan Penjualan — Cyleron" heading="Laporan Penjualan">
    <div class="space-y-6">
        <div class="no-print flex flex-wrap items-center justify-between gap-3">
            <div class="flex gap-2">
                <a href="{{ route('admin.reports.index', ['periode' => 'daily']) }}" class="btn btn--sm {{ $period === 'daily' ? '' : 'btn--quiet' }}">Harian</a>
                <a href="{{ route('admin.reports.index', ['periode' => 'weekly']) }}" class="btn btn--sm {{ $period === 'weekly' ? '' : 'btn--quiet' }}">Mingguan</a>
                <a href="{{ route('admin.reports.index', ['periode' => 'monthly']) }}" class="btn btn--sm {{ $period === 'monthly' ? '' : 'btn--quiet' }}">Bulanan</a>
            </div>

            <div class="flex gap-2">
                <a href="{{ route('admin.reports.export', ['periode' => $period]) }}" class="btn btn--quiet btn--sm">
                    Ekspor CSV Excel
                </a>
                <button type="button" onclick="window.print()" class="btn btn--primary btn--sm">
                    Cetak / Simpan PDF
                </button>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="studio-card p-5">
                <div class="caption-copy">Omzet ({{ $label }})</div>
                <div class="font-display text-2xl num mt-1" style="color: var(--color-ink);">Rp{{ number_format($totalRevenue, 0, ',', '.') }}</div>
            </div>
            <div class="studio-card p-5">
                <div class="caption-copy">Jumlah pesanan</div>
                <div class="font-display text-2xl num mt-1" style="color: var(--color-ink);">{{ $totalOrders }}</div>
            </div>
            <div class="studio-card p-5">
                <div class="caption-copy">Rata-rata nilai pesanan</div>
                <div class="font-display text-2xl num mt-1" style="color: var(--color-ink);">Rp{{ number_format($averageOrderValue, 0, ',', '.') }}</div>
            </div>
        </div>

        <div class="studio-card overflow-x-auto">
            <div class="p-4 rule-bottom font-display text-lg" style="color: var(--color-ink);">
                Rincian transaksi ({{ $label }})
            </div>
            <table class="studio-table">
                <thead>
                    <tr>
                        <th>Pesanan</th>
                        <th>Tanggal</th>
                        <th>Pembeli</th>
                        <th>Metode</th>
                        <th>Status</th>
                        <th style="text-align: right;">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($orders as $ord)
                        <tr>
                            <td class="font-medium num">{{ $ord->order_number }}</td>
                            <td class="caption-copy num">{{ $ord->created_at->format('d M Y H:i') }}</td>
                            <td>{{ $ord->user?->name }}</td>
                            <td class="text-xs">{{ $ord->payment_method->shortLabel() }}</td>
                            <td class="text-xs">{{ $ord->order_status->label() }}</td>
                            <td style="text-align: right;" class="font-medium num">Rp{{ number_format($ord->total_amount, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-8 text-center muted-copy">Belum ada transaksi pada periode ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-layouts.admin>
