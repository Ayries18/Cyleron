@props(['product'])

@php
    $isSoldOut = $product->isSoldOut();
    $discountPercent = $product->discountPercent();
    $primaryImage = $product->primaryImageUrl();
    $allColors = $product->variants->unique('color');
    $colors = $allColors->take(4);
@endphp

<article class="studio-card group">
    <a href="{{ route('products.show', $product->slug) }}" class="photo-frame block aspect-[4/5] rounded-none">
        <img
            src="{{ $primaryImage }}"
            alt="{{ $product->name }}"
            width="644"
            height="760"
            loading="lazy"
            class="transition-transform duration-300 group-hover:scale-[1.03] {{ $isSoldOut ? 'opacity-60 grayscale' : '' }}"
        >
        <div class="absolute top-3 left-3 flex flex-wrap gap-1.5 z-10">
            @if ($isSoldOut)
                <span class="badge badge--soldout">HABIS</span>
            @elseif ($discountPercent)
                <span class="badge badge--accent num">Hemat {{ $discountPercent }}%</span>
            @endif
        </div>
    </a>

    <div class="p-4 flex flex-col flex-1 justify-between gap-3">
        <div class="space-y-1.5">
            <div class="flex items-center justify-between gap-2">
                <span class="caption-copy">
                    {{ $product->category?->name ?? 'Streetwear' }}
                </span>
                @if ($colors->isNotEmpty())
                    <div class="flex items-center gap-1.5 shrink-0" aria-label="Pilihan warna">
                        <div class="flex items-center gap-1">
                            @foreach ($colors as $variantColor)
                                <span
                                    title="{{ $variantColor->color }}"
                                    class="w-3 h-3 sm:w-3.5 sm:h-3.5 rounded-full shrink-0 inline-block border border-ink/25"
                                    style="background-color: {{ $variantColor->color_hex }};"
                                    aria-hidden="true"
                                ></span>
                            @endforeach
                        </div>
                        <span class="text-[11px] caption-copy whitespace-nowrap shrink-0">{{ $allColors->count() }} warna</span>
                    </div>
                @endif
            </div>

            <a href="{{ route('products.show', $product->slug) }}" class="block font-semibold text-sm sm:text-base leading-snug no-underline text-ink hover:underline">
                {{ $product->name }}
            </a>
        </div>

        <div class="pt-2 rule-top flex items-baseline justify-between gap-2">
            <div>
                <div class="text-base font-semibold price-tabular num text-ink">
                    Rp{{ number_format($product->effectivePrice(), 0, ',', '.') }}
                </div>
                @if ($product->hasDiscount())
                    <div class="text-xs line-through price-tabular num caption-copy">
                        Rp{{ number_format($product->price, 0, ',', '.') }}
                    </div>
                @endif
            </div>

            <div class="text-xs num caption-copy">
                @if ($isSoldOut)
                    <span class="text-error font-medium">Stok habis</span>
                @else
                    {{ $product->sold_count }} terjual
                @endif
            </div>
        </div>
    </div>
</article>
