<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Label Pengiriman #{{ $order->order_number }}</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css'])
</head>
<body class="p-6 print:p-0">
    <div class="no-print max-w-xl mx-auto mb-4 flex justify-between items-center">
        <a href="{{ route('admin.orders.show', $order) }}" class="nav-link">Kembali</a>
        <button onclick="window.print()" type="button" class="btn btn--primary btn--sm">
            Cetak sekarang
        </button>
    </div>

    <div class="max-w-xl mx-auto studio-sheet crop p-6 space-y-4">
        <div class="flex items-center justify-between pb-4 rule-ink-bottom">
            <div class="flex items-center gap-3">
                <img src="{{ asset('images/brand/cyleron-logo.png') }}" alt="Cyleron Logo" width="40" height="40" class="w-10 h-10 object-cover shrink-0" style="border-radius: var(--radius-card);">
                <div>
                    <div class="brand-wordmark brand-wordmark--nav" style="color: var(--color-ink);">CYLERON</div>
                    <div class="caption-copy mt-0.5">Wear Your Move</div>
                </div>
            </div>
            <div class="text-right">
                <div class="caption-copy">Kurir</div>
                <div class="font-display text-xl" style="color: var(--color-ink);">{{ strtoupper($order->courier) }} {{ $order->courier_service }}</div>
            </div>
        </div>

        <div class="flex items-center justify-between studio-well p-3">
            <div>
                <div class="caption-copy">Nomor pesanan</div>
                <div class="font-display text-lg num" style="color: var(--color-ink);">{{ $order->order_number }}</div>
            </div>
            @if ($order->payment_method->value === 'cod')
                <div class="px-3 py-1.5 font-medium text-sm num proof-ink" style="border-radius: var(--radius-card);">
                    COD: Rp{{ number_format($order->total_amount, 0, ',', '.') }}
                </div>
            @else
                <div class="badge">Non-COD (Lunas / Transfer)</div>
            @endif
        </div>

        <div class="grid grid-cols-2 gap-4 text-xs pb-4 rule-bottom">
            <div>
                <div class="caption-copy mb-1">Pengirim:</div>
                <div class="font-medium text-sm" style="color: var(--color-ink);">Cyleron Store</div>
                <div class="muted-copy">{{ config('cyleron.brand.origin_address') }}</div>
                <div class="muted-copy num">WhatsApp: {{ config('cyleron.brand.whatsapp') }}</div>
            </div>
            <div>
                <div class="caption-copy mb-1">Penerima:</div>
                <div class="font-medium text-sm" style="color: var(--color-ink);">{{ $order->shipping_address_snapshot['recipient_name'] ?? '' }}</div>
                <div class="muted-copy num">{{ $order->shipping_address_snapshot['phone'] ?? '' }}</div>
                <div class="muted-copy">
                    {{ $order->shipping_address_snapshot['address_line'] ?? '' }},
                    {{ $order->shipping_address_snapshot['city_name'] ?? '' }},
                    {{ $order->shipping_address_snapshot['province_name'] ?? '' }}
                    {{ $order->shipping_address_snapshot['postal_code'] ?? '' }}
                </div>
            </div>
        </div>

        <div>
            <div class="caption-copy mb-2 num">Daftar barang ({{ $order->items->sum('quantity') }} pcs):</div>
            <ul class="text-xs space-y-1">
                @foreach ($order->items as $item)
                    <li class="flex justify-between">
                        <span>{{ $item->quantity }}x {{ $item->product_name }} ({{ $item->size }}/{{ $item->color }})</span>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
</body>
</html>
