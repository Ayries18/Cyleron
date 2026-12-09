<x-layouts.admin title="Kode Promo — Cyleron" heading="Kelola Kode Promo">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <div class="lg:col-span-8 studio-card overflow-x-auto">
            <table class="studio-table">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Jenis dan nilai</th>
                        <th>Min. belanja</th>
                        <th>Pemakaian</th>
                        <th>Status</th>
                        <th style="text-align: right;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($promos as $promo)
                        <tr>
                            <td>
                                <span class="font-medium num" style="color: var(--color-ink);">{{ $promo->code }}</span>
                                <div class="caption-copy">{{ $promo->description }}</div>
                            </td>
                            <td class="text-xs">
                                <div class="font-medium">{{ $promo->type->label() }}</div>
                                <div class="num muted-copy">
                                    @if ($promo->type->value === 'percentage')
                                        {{ $promo->value }}%
                                    @elseif ($promo->type->value === 'buy_2_get_1')
                                        Gratis 1 termurah
                                    @else
                                        Rp{{ number_format($promo->value, 0, ',', '.') }}
                                    @endif
                                </div>
                            </td>
                            <td class="num">Rp{{ number_format($promo->min_purchase, 0, ',', '.') }}</td>
                            <td class="num">{{ $promo->used_count }} / {{ $promo->usage_limit ?? 'Tanpa batas' }}</td>
                            <td>
                                <form method="POST" action="{{ route('admin.promos.toggle', $promo) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="badge cursor-pointer {{ $promo->is_active ? 'badge--done' : '' }}">
                                        {{ $promo->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </button>
                                </form>
                            </td>
                            <td style="text-align: right;">
                                <form method="POST" action="{{ route('admin.promos.destroy', $promo) }}" onsubmit="return confirm('Hapus promo ini?')">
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

        <form method="POST" action="{{ route('admin.promos.store') }}" class="lg:col-span-4 studio-card p-6 space-y-3">
            @csrf
            <h2 class="font-display text-lg pb-2 rule-bottom" style="color: var(--color-ink);">Buat kode promo baru</h2>
            @if ($errors->any())
                <div class="text-xs text-error">{{ $errors->first() }}</div>
            @endif
            <input type="text" name="code" placeholder="KODEPROMO" required class="field field--sm num">
            <input type="text" name="description" placeholder="Keterangan singkat" class="field field--sm">
            <select name="type" class="field field--sm">
                @foreach (\App\Enums\PromoType::cases() as $pt)
                    <option value="{{ $pt->value }}">{{ $pt->label() }}</option>
                @endforeach
            </select>
            <input type="number" name="value" value="10" min="0" placeholder="Nilai (% atau Rp)" required class="field field--sm">
            <input type="number" name="min_purchase" value="100000" min="0" placeholder="Minimal belanja (Rp)" required class="field field--sm">
            <input type="number" name="max_discount" placeholder="Maksimal diskon (opsional)" class="field field--sm">
            <input type="number" name="usage_limit" placeholder="Batas pemakaian (opsional)" class="field field--sm">
            <button type="submit" class="btn btn--primary w-full">
                Simpan promo
            </button>
        </form>
    </div>
</x-layouts.admin>
