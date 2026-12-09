<a href="{{ route('cart.index') }}" class="relative inline-flex items-center gap-1.5 text-sm font-medium text-ink-2 hover:text-ink no-underline transition-colors py-1" aria-label="Keranjang belanja">
    <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
        <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
    </svg>
    <span class="hidden sm:inline">Keranjang</span>
    @if ($count > 0)
        <span class="min-w-5 h-5 px-1.5 rounded-full bg-accent text-accent-ink text-[11px] font-semibold inline-flex items-center justify-center num">
            {{ $count > 99 ? '99+' : $count }}
        </span>
    @endif
</a>
