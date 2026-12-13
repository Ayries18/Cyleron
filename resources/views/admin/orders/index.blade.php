<x-layouts.admin title="Kelola Pesanan — Cyleron" heading="Manajemen Pesanan">
    <div class="space-y-5">
        <form method="GET" class="flex flex-wrap gap-2.5">
            <input type="search" name="cari" value="{{ $search }}" placeholder="Cari nomor pesanan..." class="field field--sm w-56">
            <select name="status" class="field field--sm w-48">
                <option value="">Semua status</option>
                @foreach (\App\Enums\OrderStatus::cases() as $st)
                    <option value="{{ $st->value }}" @selected($status === $st->value)>{{ $st->label() }}</option>
                @endforeach
            </select>
            <select name="metode" class="field field--sm w-48">
                <option value="">Semua pembayaran</option>
                @foreach (\App\Enums\PaymentMethod::cases() as $pm)
                    <option value="{{ $pm->value }}" @selected($method === $pm->value)>{{ $pm->shortLabel() }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn--quiet btn--sm">Filter</button>
        </form>

        <div class="studio-card overflow-x-auto">
            <table class="studio-table">
                <thead>
                    <tr>
                        <th>No. pesanan</th>
                        <th>Pembeli</th>
                        <th>Pembayaran</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Resi</th>
                        <th style="text-align: right;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($orders as $order)
                        <tr>
                            <td class="font-medium num">
                                {{ $order->order_number }}
                                <div class="caption-copy">{{ $order->created_at->format('d M Y H:i') }}</div>
                            </td>
                            <td class="muted-copy">{{ $order->user?->name }}</td>
                            <td>
                                <div class="font-medium text-xs">{{ $order->payment_method->shortLabel() }}</div>
                                <span class="badge mt-0.5 {{ $order->payment_status->badgeClasses() }}">
                                    {{ $order->payment_status->label() }}
                                </span>
                            </td>
                            <td class="font-medium num">Rp{{ number_format($order->total_amount, 0, ',', '.') }}</td>
                            <td>
                                <span class="badge {{ $order->order_status->badgeClasses() }}">
                                    {{ $order->order_status->label() }}
                                </span>
                            </td>
                            <td class="num caption-copy">{{ $order->tracking_number ?? '-' }}</td>
                            <td style="text-align: right;" class="space-x-1.5 whitespace-nowrap">
                                <a href="{{ route('admin.orders.show', $order) }}" class="btn btn--primary btn--sm">Proses</a>
                                <a href="{{ route('admin.orders.label', $order) }}" target="_blank" class="btn btn--quiet btn--sm">Label</a>
                                <form
                                    method="POST"
                                    action="{{ route('admin.orders.destroy', $order) }}"
                                    class="inline-block"
                                    onsubmit="return confirm('Hapus pesanan {{ $order->order_number }} secara permanen?')"
                                >
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn--danger btn--sm">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{ $orders->links() }}
    </div>
</x-layouts.admin>
