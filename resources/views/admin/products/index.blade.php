<x-layouts.admin title="Kelola Produk — Cyleron" heading="Produk dan Stok Varian">
    <div class="space-y-5">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <form method="GET" class="flex gap-2">
                <input type="search" name="cari" value="{{ $search }}" placeholder="Cari nama produk..." class="field field--sm w-64">
                <button type="submit" class="btn btn--quiet btn--sm">Cari</button>
            </form>
            <a href="{{ route('admin.products.create') }}" class="btn btn--primary btn--sm">
                Tambah produk baru
            </a>
        </div>

        <div class="studio-card overflow-x-auto">
            <table class="studio-table">
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Total stok</th>
                        <th>Status</th>
                        <th style="text-align: right;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($products as $product)
                        @php $totalStock = $product->variants->sum('stock'); @endphp
                        <tr>
                            <td>
                                <div class="flex items-center gap-3">
                                    <img src="{{ $product->primaryImageUrl() }}" alt="{{ $product->name }}" width="44" height="52" class="w-11 h-13 object-cover shrink-0" style="border: var(--rule-hair) solid var(--color-rule); border-radius: var(--radius-card);">
                                    <div>
                                        <div class="font-medium" style="color: var(--color-ink);">{{ $product->name }}</div>
                                        <div class="caption-copy num">{{ $product->variants->count() }} varian ukuran/warna</div>
                                    </div>
                                </div>
                            </td>
                            <td class="muted-copy">{{ $product->category?->name }}</td>
                            <td class="font-medium num">
                                Rp{{ number_format($product->effectivePrice(), 0, ',', '.') }}
                                @if ($product->hasDiscount())
                                    <div class="caption-copy line-through">Rp{{ number_format($product->price, 0, ',', '.') }}</div>
                                @endif
                            </td>
                            <td>
                                <span class="badge num {{ $totalStock <= 0 ? 'badge--cancel' : 'badge--done' }}">
                                    {{ $totalStock }} pcs
                                </span>
                            </td>
                            <td>
                                <span class="badge {{ $product->is_active ? 'badge--done' : '' }}">
                                    {{ $product->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td style="text-align: right;" class="space-x-2 whitespace-nowrap">
                                <a href="{{ route('admin.products.edit', $product) }}" class="btn btn--quiet btn--sm">Edit</a>
                                <form method="POST" action="{{ route('admin.products.destroy', $product) }}" class="inline" onsubmit="return confirm('Hapus produk ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn--quiet btn--sm text-error">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{ $products->links() }}
    </div>
</x-layouts.admin>
