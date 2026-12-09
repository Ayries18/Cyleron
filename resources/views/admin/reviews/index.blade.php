<x-layouts.admin title="Ulasan Pembeli — Cyleron" heading="Kelola Ulasan Produk">
    <div class="space-y-4">
        @foreach ($reviews as $review)
            <div class="studio-card p-5 space-y-3">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div class="text-sm">
                        <span class="font-medium" style="color: var(--color-ink);">{{ $review->user?->name }}</span>
                        <span class="caption-copy mx-1">pada</span>
                        <span class="font-medium" style="color: var(--color-ink);">{{ $review->product?->name }}</span>
                        <span class="caption-copy num ml-2">({{ $review->order?->order_number }})</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="text-sm font-medium num" style="color: var(--color-ink);">{{ $review->rating }} / 5</span>
                        <form method="POST" action="{{ route('admin.reviews.hide', $review) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn--quiet btn--sm">
                                {{ $review->is_hidden ? 'Tampilkan ulasan' : 'Sembunyikan spam' }}
                            </button>
                        </form>
                    </div>
                </div>

                <p class="text-sm muted-copy">{{ $review->comment }}</p>

                <form method="POST" action="{{ route('admin.reviews.reply', $review) }}" class="flex flex-col sm:flex-row gap-2 pt-2">
                    @csrf
                    <input type="text" name="admin_reply" value="{{ $review->admin_reply }}" placeholder="Tulis balasan admin..." required class="field field--sm flex-1">
                    <button type="submit" class="btn btn--quiet btn--sm shrink-0">
                        Simpan balasan
                    </button>
                </form>
            </div>
        @endforeach

        {{ $reviews->links() }}
    </div>
</x-layouts.admin>
