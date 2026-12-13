<div class="studio-shell py-8 sm:py-12">
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 pb-6 rule-ink-bottom">
        <div class="space-y-1">
            <h1 class="section-head-ink">Katalog Cyleron</h1>
            <p class="text-sm muted-copy">Pilih ukuran, warna, dan ketersediaan stok secara langsung.</p>
        </div>

        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5 w-full md:w-auto min-w-0">
            <div class="flex-1 sm:w-64 lg:w-72 min-w-0">
                <label for="catalog-search" class="visually-hidden">Cari nama atau bahan produk</label>
                <input
                    id="catalog-search"
                    type="search"
                    wire:model.live.debounce.300ms="search"
                    placeholder="Cari kaos, hoodie, warna…"
                    class="field field--sm"
                >
            </div>

            <div class="flex items-center gap-2 min-w-0 w-full sm:w-auto">
                <button
                    type="button"
                    wire:click="$toggle('mobileFiltersOpen')"
                    class="lg:hidden btn btn--quiet btn--sm shrink-0"
                >
                    Filter
                </button>

                <label for="catalog-sort" class="visually-hidden">Urutkan produk</label>
                <select
                    id="catalog-sort"
                    wire:model.live="sort"
                    class="field field--sm flex-1 min-w-0 sm:w-48 sm:flex-none"
                >
                    <option value="terbaru">Urutkan: Terbaru</option>
                    <option value="terlaris">Urutkan: Terlaris</option>
                    <option value="termurah">Harga: Termurah</option>
                    <option value="termahal">Harga: Termahal</option>
                </select>
            </div>
        </div>
    </div>

    <div class="mt-8 grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        {{-- Filter Sidebar / Mobile Drawer --}}
        <aside class="{{ $mobileFiltersOpen ? 'fixed inset-0 z-50 flex justify-end bg-ink/45 lg:static lg:z-auto lg:block lg:bg-transparent' : 'hidden lg:block' }} lg:col-span-3 min-w-0">
            <div class="w-80 lg:w-full max-w-full h-full lg:h-auto p-5 overflow-y-auto space-y-6 bg-paper-2 rounded-card">
                <div class="flex items-center justify-between gap-2 pb-3 rule-bottom">
                    <h2 class="text-base font-bold whitespace-nowrap text-ink">Filter produk</h2>
                    <div class="flex items-center gap-3">
                        <button type="button" wire:click="resetFilters" class="text-sm underline cursor-pointer text-ink">
                            Reset
                        </button>
                        <button type="button" wire:click="$set('mobileFiltersOpen', false)" class="lg:hidden btn btn--quiet btn--sm">
                            Tutup
                        </button>
                    </div>
                </div>

                {{-- Category --}}
                <div class="space-y-2">
                    <div class="text-sm font-medium text-ink">Kategori</div>
                    <div class="space-y-1">
                        <button
                            type="button"
                            wire:click="$set('category', '')"
                            class="w-full text-left px-3 py-2 text-sm cursor-pointer rounded-card {{ $category === '' ? 'bg-ink text-paper' : 'bg-transparent text-ink-2 hover:bg-paper-3/60' }}"
                        >
                            Semua kategori
                        </button>
                        @foreach ($categories as $cat)
                            <button
                                type="button"
                                wire:key="cat-{{ $cat->id }}"
                                wire:click="$set('category', '{{ $cat->slug }}')"
                                class="w-full text-left px-3 py-2 text-sm cursor-pointer rounded-card {{ $category === $cat->slug ? 'bg-ink text-paper' : 'bg-transparent text-ink-2 hover:bg-paper-3/60' }}"
                            >
                                {{ $cat->name }}
                            </button>
                        @endforeach
                    </div>
                </div>

                {{-- Size --}}
                <div class="space-y-2">
                    <div class="text-sm font-medium text-ink">Ukuran</div>
                    <div class="flex flex-wrap gap-2">
                        @foreach ($availableSizes as $sz)
                            <button
                                type="button"
                                wire:key="sz-{{ $sz }}"
                                wire:click="$set('size', '{{ $size === $sz ? '' : $sz }}')"
                                class="btn btn--sm {{ $size === $sz ? 'btn--primary' : 'btn--quiet' }}"
                            >
                                {{ $sz }}
                            </button>
                        @endforeach
                    </div>
                </div>

                {{-- Color --}}
                <div class="space-y-2">
                    <div class="text-sm font-medium text-ink">Warna</div>
                    <div class="flex flex-wrap gap-2">
                        @foreach ($availableColors as $clr)
                            @php $isActiveColorFilter = $color === $clr->label; @endphp
                            <button
                                type="button"
                                wire:key="clr-{{ $clr->label }}"
                                wire:click="$set('color', '{{ $isActiveColorFilter ? '' : $clr->label }}')"
                                class="btn btn--sm btn--quiet {{ $isActiveColorFilter ? '!border-ink !bg-paper-2 !font-semibold' : '' }}"
                            >
                                <span
                                    class="w-4 h-4 rounded-full shrink-0 inline-block border border-ink/25"
                                    style="background-color: {{ $clr->hex }};"
                                    aria-hidden="true"
                                ></span>
                                <span>{{ $clr->label }}</span>
                            </button>
                        @endforeach
                    </div>
                </div>

                {{-- Price Range --}}
                <div class="space-y-2">
                    <div class="text-sm font-medium text-ink">Rentang harga (Rp)</div>
                    <div class="grid grid-cols-2 gap-2">
                        <input type="number" wire:model.live.debounce.400ms="minPrice" placeholder="Minimum" class="field field--sm">
                        <input type="number" wire:model.live.debounce.400ms="maxPrice" placeholder="Maksimum" class="field field--sm">
                    </div>
                </div>

                {{-- In stock toggle --}}
                <label class="flex items-center justify-between p-3 cursor-pointer bg-paper-hi border border-rule rounded-card">
                    <span class="text-sm font-medium text-ink">Stok tersedia saja</span>
                    <input type="checkbox" wire:model.live="onlyInStock" class="w-4 h-4 rounded border-muted text-accent focus:ring-focus">
                </label>

                <button
                    type="button"
                    wire:click="$set('mobileFiltersOpen', false)"
                    class="lg:hidden btn btn--primary w-full"
                >
                    Terapkan filter
                </button>
            </div>
        </aside>

        {{-- Product Grid --}}
        <div class="lg:col-span-9 min-w-0">
            <div wire:loading.delay class="mb-4 text-sm caption-copy">
                Memperbarui katalog...
            </div>

            @if ($products->isEmpty())
                <div class="p-12 text-center studio-well space-y-3">
                    <div class="font-display text-xl text-ink">Produk tidak ditemukan</div>
                    <p class="text-sm muted-copy">Coba ubah kata kunci atau reset filter pencarian Anda.</p>
                    <button type="button" wire:click="resetFilters" class="btn btn--quiet">
                        Tampilkan semua produk
                    </button>
                </div>
            @else
                <div class="grid grid-cols-[minmax(0,1fr)_minmax(0,1fr)] md:grid-cols-[minmax(0,1fr)_minmax(0,1fr)_minmax(0,1fr)] gap-4 sm:gap-6">
                    @foreach ($products as $product)
                        <div wire:key="prod-{{ $product->id }}" class="min-w-0 h-full">
                            <x-product-card :product="$product" />
                        </div>
                    @endforeach
                </div>

                <div class="mt-8">
                    {{ $products->links('vendor.pagination.studio') }}
                </div>
            @endif
        </div>
    </div>
</div>
