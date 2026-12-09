@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Navigasi halaman" class="flex flex-wrap items-center justify-between gap-4 pt-4 rule-top">
        <div class="caption-copy num">
            Menampilkan {{ $paginator->firstItem() }} sampai {{ $paginator->lastItem() }} dari {{ $paginator->total() }} hasil
        </div>

        <div class="flex items-center gap-2">
            @if ($paginator->onFirstPage())
                <span class="btn btn--quiet btn--sm" aria-disabled="true">Sebelumnya</span>
            @else
                <button type="button" wire:click="previousPage('{{ $paginator->getPageName() }}')" class="btn btn--quiet btn--sm">Sebelumnya</button>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="caption-copy px-1">{{ $element }}</span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span class="btn btn--primary btn--sm num" aria-current="page">{{ $page }}</span>
                        @else
                            <button type="button" wire:click="gotoPage({{ $page }}, '{{ $paginator->getPageName() }}')" class="btn btn--quiet btn--sm num">{{ $page }}</button>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <button type="button" wire:click="nextPage('{{ $paginator->getPageName() }}')" class="btn btn--quiet btn--sm">Berikutnya</button>
            @else
                <span class="btn btn--quiet btn--sm" aria-disabled="true">Berikutnya</span>
            @endif
        </div>
    </nav>
@endif
