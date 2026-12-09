<x-layouts.admin title="Banner Beranda — Cyleron" heading="Kelola Banner Beranda">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <div class="lg:col-span-7 space-y-4">
            @foreach ($banners as $banner)
                <div class="studio-card p-4 flex flex-col sm:flex-row gap-4">
                    <img src="{{ $banner->imageUrl() }}" alt="{{ $banner->title }}" width="176" height="112" class="w-full sm:w-44 h-28 object-cover shrink-0" style="border-radius: var(--radius-card); background: var(--color-paper-2);">
                    <div class="flex-1 flex flex-col justify-between">
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="badge">{{ $banner->position }}</span>
                                <span class="badge {{ $banner->is_active ? 'badge--done' : '' }}">
                                    {{ $banner->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </div>
                            <div class="font-medium text-sm mt-2" style="color: var(--color-ink);">{{ $banner->title }}</div>
                            <p class="caption-copy mt-0.5">{{ $banner->subtitle }}</p>
                        </div>
                        <div class="flex items-center gap-4 pt-2">
                            <form method="POST" action="{{ route('admin.banners.toggle', $banner) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="text-xs underline cursor-pointer">
                                    {{ $banner->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                </button>
                            </form>
                            <form method="POST" action="{{ route('admin.banners.destroy', $banner) }}" onsubmit="return confirm('Hapus banner?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs underline text-error cursor-pointer">Hapus</button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <form method="POST" action="{{ route('admin.banners.store') }}" enctype="multipart/form-data" class="lg:col-span-5 studio-card p-6 space-y-3">
            @csrf
            <h2 class="font-display text-lg pb-2 rule-bottom" style="color: var(--color-ink);">Tambah banner baru</h2>
            <input type="text" name="title" placeholder="Judul banner" required class="field field--sm">
            <input type="text" name="subtitle" placeholder="Subjudul singkat" class="field field--sm">
            <input type="text" name="badge" placeholder="Label singkat (opsional)" class="field field--sm">
            <select name="position" class="field field--sm">
                <option value="hero">Hero utama (atas)</option>
                <option value="promo">Banner promo (tengah)</option>
            </select>
            <input type="text" name="cta_text" value="Belanja sekarang" placeholder="Teks tombol" class="field field--sm">
            <input type="text" name="cta_url" value="/katalog" placeholder="URL tujuan" class="field field--sm">
            <div>
                <label class="block text-xs font-medium muted-copy mb-1">Gambar banner (opsional)</label>
                <input type="file" name="image" accept="image/*" class="text-xs muted-copy">
            </div>
            <button type="submit" class="btn btn--primary w-full">
                Simpan banner
            </button>
        </form>
    </div>
</x-layouts.admin>
