<x-layouts.app title="Wishlist Saya — Cyleron">
    <div class="studio-shell py-8 sm:py-12">
        <h1 class="section-head-ink mb-4" style="font-size: var(--text-section);">Wishlist saya</h1>
        @include('account._nav')

        @if ($wishlists->isEmpty())
            <div class="p-10 studio-well text-center space-y-3">
                <p class="text-sm muted-copy mx-auto">Belum ada produk di wishlist Anda.</p>
                <a href="{{ route('catalog.index') }}" class="btn btn--quiet">Jelajahi katalog</a>
            </div>
        @else
            <div class="grid grid-cols-[minmax(0,1fr)_minmax(0,1fr)] md:grid-cols-[minmax(0,1fr)_minmax(0,1fr)_minmax(0,1fr)] lg:grid-cols-[minmax(0,1fr)_minmax(0,1fr)_minmax(0,1fr)_minmax(0,1fr)] gap-4 sm:gap-6">
                @foreach ($wishlists as $wish)
                    @if ($wish->product)
                        <div class="space-y-2 min-w-0">
                            <x-product-card :product="$wish->product" />
                            <form method="POST" action="{{ route('account.wishlist.destroy', $wish) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn--quiet btn--sm w-full text-error">
                                    Hapus dari wishlist
                                </button>
                            </form>
                        </div>
                    @endif
                @endforeach
            </div>
        @endif
    </div>
</x-layouts.app>
