<a href="{{ route('cart.index') }}" class="relative inline-flex items-center gap-1.5 nav-link" aria-label="Keranjang belanja">
    <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
        <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
    </svg>
    <span class="hidden sm:inline">Keranjang</span>
    @if ($count > 0)
        <span class="badge badge--accent num">{{ $count > 99 ? '99+' : $count }}</span>
    @endif
</a>
