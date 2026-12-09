@php
    $isEdit = $product->exists;
    $existingVariants = old('variants', $isEdit ? $product->variants->map(fn($v) => [
        'id' => $v->id,
        'size' => $v->size,
        'color' => $v->color,
        'color_hex' => $v->color_hex,
        'stock' => $v->stock,
        'additional_price' => $v->additional_price,
    ])->toArray() : [
        ['size' => 'M', 'color' => 'Hitam Charcoal', 'color_hex' => '#1F2937', 'stock' => 15, 'additional_price' => 0],
        ['size' => 'L', 'color' => 'Hitam Charcoal', 'color_hex' => '#1F2937', 'stock' => 15, 'additional_price' => 0],
    ]);
@endphp

<x-layouts.admin :title="($isEdit ? 'Edit Produk' : 'Tambah Produk') . ' — Cyleron'" :heading="$isEdit ? 'Edit Produk dan Varian' : 'Tambah Produk Baru'">
    <form method="POST" action="{{ $isEdit ? route('admin.products.update', $product) : route('admin.products.store') }}" enctype="multipart/form-data" class="max-w-4xl space-y-6">
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        @if ($errors->any())
            <div class="p-4 text-xs space-y-1" style="background: var(--color-status-cancel-bg); color: var(--color-status-cancel-ink); border-radius: var(--radius-card);">
                @foreach ($errors->all() as $err)
                    <div>{{ $err }}</div>
                @endforeach
            </div>
        @endif

        <div class="studio-card p-6 space-y-4">
            <h2 class="font-display text-lg pb-2 rule-bottom" style="color: var(--color-ink);">Informasi utama</h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-medium muted-copy mb-1">Nama produk</label>
                    <input type="text" name="name" value="{{ old('name', $product->name) }}" required class="field field--sm">
                </div>
                <div>
                    <label class="block text-xs font-medium muted-copy mb-1">Kategori</label>
                    <select name="category_id" required class="field field--sm">
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->id }}" @selected(old('category_id', $product->category_id) == $cat->id)>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-medium muted-copy mb-1">Harga normal (Rp)</label>
                    <input type="number" name="price" value="{{ old('price', $product->price) }}" required class="field field--sm">
                </div>
                <div>
                    <label class="block text-xs font-medium muted-copy mb-1">Harga diskon (opsional)</label>
                    <input type="number" name="discount_price" value="{{ old('discount_price', $product->discount_price) }}" class="field field--sm">
                </div>
                <div>
                    <label class="block text-xs font-medium muted-copy mb-1">Berat (gram)</label>
                    <input type="number" name="weight_grams" value="{{ old('weight_grams', $product->weight_grams ?? 300) }}" required class="field field--sm">
                </div>
            </div>

            <div>
                <label class="block text-xs font-medium muted-copy mb-1">Bahan / Material</label>
                <input type="text" name="material" value="{{ old('material', $product->material) }}" required placeholder="Contoh: Cotton Combed 20s 240 GSM" class="field field--sm">
            </div>

            <div>
                <label class="block text-xs font-medium muted-copy mb-1">Deskripsi produk</label>
                <textarea name="description" rows="3" required class="field">{{ old('description', $product->description) }}</textarea>
            </div>

            <div>
                <label class="block text-xs font-medium muted-copy mb-1">Petunjuk perawatan</label>
                <input type="text" name="care_instructions" value="{{ old('care_instructions', $product->care_instructions) }}" class="field field--sm">
            </div>

            <div class="flex flex-wrap gap-6 pt-1">
                <label class="flex items-center gap-2 text-sm font-medium">
                    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $product->is_active ?? true)) class="w-4 h-4">
                    Produk aktif di katalog
                </label>
                <label class="flex items-center gap-2 text-sm font-medium">
                    <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $product->is_featured)) class="w-4 h-4">
                    Tandai sebagai produk unggulan
                </label>
            </div>

            <div>
                <label class="block text-xs font-medium muted-copy mb-1">Upload foto produk (opsional, lembar proof otomatis dibuat jika kosong)</label>
                <input type="file" name="images[]" multiple accept="image/*" class="text-xs muted-copy">
                @if ($isEdit && $product->images->isNotEmpty())
                    <div class="mt-3 flex gap-2">
                        @foreach ($product->images as $img)
                            <img src="{{ $img->url() }}" alt="{{ $product->name }}" width="56" height="64" class="w-14 h-16 object-cover" style="border: var(--rule-hair) solid var(--color-rule); border-radius: var(--radius-card);">
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        {{-- Variants Editor --}}
        <div class="studio-card p-6 space-y-4">
            <div class="flex items-center justify-between pb-3 rule-bottom">
                <div>
                    <h2 class="font-display text-lg" style="color: var(--color-ink);">Varian ukuran dan warna</h2>
                    <p class="caption-copy">Kelola stok untuk setiap kombinasi ukuran dan warna.</p>
                </div>
                <button type="button" onclick="addVariantRow()" class="btn btn--quiet btn--sm">
                    Tambah varian
                </button>
            </div>

            <div id="variants-container" class="space-y-2.5">
                @foreach ($existingVariants as $idx => $v)
                    <div class="variant-row grid grid-cols-2 sm:grid-cols-6 gap-2 p-3 studio-well items-end">
                        @if (!empty($v['id']))
                            <input type="hidden" name="variants[{{ $idx }}][id]" value="{{ $v['id'] }}">
                        @endif
                        <div>
                            <label class="block caption-copy">Ukuran</label>
                            <input type="text" name="variants[{{ $idx }}][size]" value="{{ $v['size'] }}" required class="field field--sm">
                        </div>
                        <div>
                            <label class="block caption-copy">Warna</label>
                            <input type="text" name="variants[{{ $idx }}][color]" value="{{ $v['color'] }}" required class="field field--sm">
                        </div>
                        <div>
                            <label class="block caption-copy">Hex warna</label>
                            <input type="text" name="variants[{{ $idx }}][color_hex]" value="{{ $v['color_hex'] ?? '#1F2937' }}" class="field field--sm">
                        </div>
                        <div>
                            <label class="block caption-copy">Stok</label>
                            <input type="number" name="variants[{{ $idx }}][stock]" value="{{ $v['stock'] }}" min="0" required class="field field--sm">
                        </div>
                        <div>
                            <label class="block caption-copy">Harga + (Rp)</label>
                            <input type="number" name="variants[{{ $idx }}][additional_price]" value="{{ $v['additional_price'] ?? 0 }}" min="0" class="field field--sm">
                        </div>
                        <div>
                            <button type="button" onclick="this.closest('.variant-row').remove()" class="btn btn--quiet btn--sm w-full text-error">Hapus</button>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="flex items-center gap-3">
            <button type="submit" class="btn btn--primary">
                {{ $isEdit ? 'Simpan perubahan' : 'Simpan produk' }}
            </button>
            <a href="{{ route('admin.products.index') }}" class="btn btn--quiet">Batal</a>
        </div>
    </form>

    <script>
        let variantIdx = {{ count($existingVariants) }};
        function addVariantRow() {
            const container = document.getElementById('variants-container');
            const html = `
                <div class="variant-row grid grid-cols-2 sm:grid-cols-6 gap-2 p-3 studio-well items-end">
                    <div>
                        <label class="block caption-copy">Ukuran</label>
                        <input type="text" name="variants[${variantIdx}][size]" value="XL" required class="field field--sm">
                    </div>
                    <div>
                        <label class="block caption-copy">Warna</label>
                        <input type="text" name="variants[${variantIdx}][color]" value="Hitam Charcoal" required class="field field--sm">
                    </div>
                    <div>
                        <label class="block caption-copy">Hex warna</label>
                        <input type="text" name="variants[${variantIdx}][color_hex]" value="#1F2937" class="field field--sm">
                    </div>
                    <div>
                        <label class="block caption-copy">Stok</label>
                        <input type="number" name="variants[${variantIdx}][stock]" value="10" min="0" required class="field field--sm">
                    </div>
                    <div>
                        <label class="block caption-copy">Harga + (Rp)</label>
                        <input type="number" name="variants[${variantIdx}][additional_price]" value="0" min="0" class="field field--sm">
                    </div>
                    <div>
                        <button type="button" onclick="this.closest('.variant-row').remove()" class="btn btn--quiet btn--sm w-full text-error">Hapus</button>
                    </div>
                </div>
            `;
            container.insertAdjacentHTML('beforeend', html);
            variantIdx++;
        }
    </script>
</x-layouts.admin>
