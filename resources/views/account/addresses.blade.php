<x-layouts.app title="Alamat Tersimpan — Cyleron">
    <div class="studio-shell py-8 sm:py-12">
        <h1 class="section-head-ink mb-4" style="font-size: var(--text-section);">Alamat pengiriman</h1>
        @include('account._nav')

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <div class="lg:col-span-7 set">
                @forelse ($addresses as $address)
                    <div class="py-5 flex items-start justify-between gap-4">
                        <div class="space-y-1">
                            <div class="flex items-center gap-2">
                                <span class="text-sm font-medium" style="color: var(--color-ink);">{{ $address->label }}</span>
                                @if ($address->is_default)
                                    <span class="badge">Utama</span>
                                @endif
                            </div>
                            <div class="text-sm muted-copy num">{{ $address->recipient_name }} ({{ $address->phone }})</div>
                            <p class="text-sm muted-copy">{{ $address->formattedFullAddress() }}</p>
                        </div>

                        <form method="POST" action="{{ route('account.addresses.destroy', $address) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-xs underline text-error cursor-pointer">Hapus</button>
                        </form>
                    </div>
                @empty
                    <div class="p-8 studio-well text-center text-sm muted-copy">
                        Belum ada alamat tersimpan.
                    </div>
                @endforelse
            </div>

            <form method="POST" action="{{ route('account.addresses.store') }}" class="lg:col-span-5 p-6 studio-well space-y-3">
                @csrf
                <h2 class="font-display text-xl" style="color: var(--color-ink);">Tambah alamat baru</h2>
                @if ($errors->any())
                    <div class="text-xs text-error">{{ $errors->first() }}</div>
                @endif
                <input type="text" name="label" placeholder="Label (Rumah, Kantor, Kos)" required class="field field--sm">
                <input type="text" name="recipient_name" placeholder="Nama penerima" required class="field field--sm">
                <input type="text" name="phone" placeholder="Nomor HP / WhatsApp" required class="field field--sm">
                <select id="addr-province" name="province_id" required class="field field--sm">
                    <option value="">Pilih provinsi</option>
                    @foreach ($provinces as $prov)
                        <option value="{{ $prov['province_id'] }}">{{ $prov['province'] }}</option>
                    @endforeach
                </select>
                <select id="addr-city" name="city_id" required class="field field--sm">
                    <option value="">Pilih kota</option>
                </select>
                <textarea name="address_line" rows="2" placeholder="Alamat lengkap..." required class="field"></textarea>
                <input type="text" name="postal_code" placeholder="Kode pos" required class="field field--sm">
                <label class="flex items-center gap-2 text-xs font-medium muted-copy">
                    <input type="checkbox" name="is_default" value="1" class="w-4 h-4">
                    Jadikan alamat utama
                </label>
                <button type="submit" class="btn btn--primary w-full">
                    Simpan alamat
                </button>
            </form>
        </div>
    </div>

    <script>
        document.getElementById('addr-province').addEventListener('change', async function () {
            const citySelect = document.getElementById('addr-city');
            citySelect.innerHTML = '<option value="">Memuat...</option>';
            if (!this.value) {
                citySelect.innerHTML = '<option value="">Pilih kota</option>';
                return;
            }
            const res = await fetch(`/akun/wilayah/kota/${this.value}`);
            const cities = await res.json();
            citySelect.innerHTML = '<option value="">Pilih kota</option>' +
                cities.map(c => `<option value="${c.city_id}">${c.city_name}</option>`).join('');
        });
    </script>
</x-layouts.app>
