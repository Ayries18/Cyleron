<x-layouts.admin title="Kategori Produk — Cyleron" heading="Kelola Kategori">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <div class="lg:col-span-7 studio-card overflow-x-auto">
            <table class="studio-table">
                <thead>
                    <tr>
                        <th>Kategori</th>
                        <th>Produk</th>
                        <th>Urutan</th>
                        <th style="text-align: right;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($categories as $cat)
                        <tr>
                            <td>
                                <div class="font-medium" style="color: var(--color-ink);">{{ $cat->name }}</div>
                                <div class="caption-copy">{{ $cat->description }}</div>
                            </td>
                            <td class="font-medium num">{{ $cat->products_count }}</td>
                            <td class="num">{{ $cat->sort_order }}</td>
                            <td style="text-align: right;">
                                <form method="POST" action="{{ route('admin.categories.destroy', $cat) }}" onsubmit="return confirm('Hapus kategori?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs underline text-error cursor-pointer">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <form method="POST" action="{{ route('admin.categories.store') }}" class="lg:col-span-5 studio-card p-6 space-y-4">
            @csrf
            <h2 class="font-display text-lg pb-2 rule-bottom" style="color: var(--color-ink);">Tambah kategori baru</h2>
            <div>
                <label class="block text-xs font-medium muted-copy mb-1">Nama kategori</label>
                <input type="text" name="name" required class="field field--sm">
            </div>
            <div>
                <label class="block text-xs font-medium muted-copy mb-1">Deskripsi</label>
                <textarea name="description" rows="2" class="field"></textarea>
            </div>
            <div>
                <label class="block text-xs font-medium muted-copy mb-1">Urutan tampil</label>
                <input type="number" name="sort_order" value="6" class="field field--sm">
            </div>
            <button type="submit" class="btn btn--primary w-full">
                Simpan kategori
            </button>
        </form>
    </div>
</x-layouts.admin>
