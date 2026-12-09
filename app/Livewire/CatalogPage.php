<?php

declare(strict_types=1);

namespace App\Livewire;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.layouts.app')]
#[Title('Katalog Produk | Cyleron')]
class CatalogPage extends Component
{
    use WithPagination;

    #[Url(as: 'cari')]
    public string $search = '';

    #[Url(as: 'kategori')]
    public string $category = '';

    #[Url(as: 'ukuran')]
    public string $size = '';

    #[Url(as: 'warna')]
    public string $color = '';

    #[Url(as: 'harga_min')]
    public string $minPrice = '';

    #[Url(as: 'harga_max')]
    public string $maxPrice = '';

    #[Url(as: 'tersedia')]
    public bool $onlyInStock = false;

    #[Url(as: 'sort')]
    public string $sort = 'terbaru';

    private const COLOR_GROUPS = [
        'Hitam & Charcoal' => ['hex' => '#1F2937', 'colors' => ['Hitam Charcoal', 'Hitam Pekat', 'Jet Black', 'Charcoal', 'Washed Charcoal', 'Black Wash']],
        'Putih & Tulang' => ['hex' => '#F3F4F6', 'colors' => ['Putih Tulang']],
        'Abu-abu' => ['hex' => '#9CA3AF', 'colors' => ['Abu Heather', 'Abu Mist']],
        'Olive & Hijau' => ['hex' => '#3F6212', 'colors' => ['Olive Army', 'Olive Gelap', 'Olive Cordura']],
        'Oranye & Terracotta' => ['hex' => '#EA580C', 'colors' => ['Oranye Burnt', 'Oranye Aksen', 'Terracotta']],
        'Biru & Navy' => ['hex' => '#1E3A8A', 'colors' => ['Navy Gelap', 'Indigo Raw', 'Slate Blue']],
        'Khaki & Pasir' => ['hex' => '#A8A29E', 'colors' => ['Khaki Pasir']],
    ];

    public bool $mobileFiltersOpen = false;

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingCategory(): void
    {
        $this->resetPage();
    }

    public function updatingSize(): void
    {
        $this->resetPage();
    }

    public function updatingColor(): void
    {
        $this->resetPage();
    }

    public function updatingMinPrice(): void
    {
        $this->resetPage();
    }

    public function updatingMaxPrice(): void
    {
        $this->resetPage();
    }

    public function updatingOnlyInStock(): void
    {
        $this->resetPage();
    }

    public function updatingSort(): void
    {
        $this->resetPage();
    }

    public function resetFilters(): void
    {
        $this->reset(['search', 'category', 'size', 'color', 'minPrice', 'maxPrice', 'onlyInStock', 'sort']);
        $this->sort = 'terbaru';
        $this->resetPage();
    }

    public function render()
    {
        $categories = Category::active()->get();
        $availableSizes = ['S', 'M', 'L', 'XL', 'XXL', 'All Size'];
        $dbColors = ProductVariant::query()
            ->select('color', 'color_hex')
            ->distinct()
            ->get()
            ->unique('color');

        $dbColorNames = $dbColors->pluck('color')->all();
        $mappedRawColors = [];
        $availableColors = collect();

        foreach (self::COLOR_GROUPS as $groupLabel => $groupData) {
            $mappedRawColors = array_merge($mappedRawColors, $groupData['colors']);
            if (array_intersect($groupData['colors'], $dbColorNames) !== []) {
                $availableColors->push((object) [
                    'label' => $groupLabel,
                    'hex' => $groupData['hex'],
                ]);
            }
        }

        foreach ($dbColors as $extraColor) {
            if (! in_array($extraColor->color, $mappedRawColors, true)) {
                $availableColors->push((object) [
                    'label' => $extraColor->color,
                    'hex' => $extraColor->color_hex,
                ]);
            }
        }

        $query = Product::active()
            ->with(['category', 'images', 'variants'])
            ->when($this->search !== '', function (Builder $q): void {
                $term = '%'.trim($this->search).'%';
                $q->where(function (Builder $sub) use ($term): void {
                    $sub->where('name', 'like', $term)
                        ->orWhere('description', 'like', $term)
                        ->orWhere('material', 'like', $term);
                });
            })
            ->when($this->category !== '', function (Builder $q): void {
                $q->whereHas('category', fn (Builder $cat) => $cat->where('slug', $this->category));
            })
            ->when($this->size !== '', function (Builder $q): void {
                $q->whereHas('variants', fn (Builder $v) => $v->where('size', $this->size)->where('stock', '>', 0));
            })
            ->when($this->color !== '', function (Builder $q): void {
                if (isset(self::COLOR_GROUPS[$this->color])) {
                    $q->whereHas('variants', fn (Builder $v) => $v->whereIn('color', self::COLOR_GROUPS[$this->color]['colors']));
                } else {
                    $q->whereHas('variants', fn (Builder $v) => $v->where('color', $this->color));
                }
            })
            ->when($this->minPrice !== '' && is_numeric($this->minPrice), function (Builder $q): void {
                $min = (int) $this->minPrice;
                $q->whereRaw('COALESCE(discount_price, price) >= ?', [$min]);
            })
            ->when($this->maxPrice !== '' && is_numeric($this->maxPrice), function (Builder $q): void {
                $max = (int) $this->maxPrice;
                $q->whereRaw('COALESCE(discount_price, price) <= ?', [$max]);
            })
            ->when($this->onlyInStock, function (Builder $q): void {
                $q->whereHas('variants', fn (Builder $v) => $v->where('stock', '>', 0));
            });

        match ($this->sort) {
            'termurah' => $query->orderByRaw('COALESCE(discount_price, price) ASC'),
            'termahal' => $query->orderByRaw('COALESCE(discount_price, price) DESC'),
            'terlaris' => $query->orderByDesc('sold_count'),
            default => $query->latest(),
        };

        return view('livewire.catalog-page', [
            'products' => $query->paginate(12),
            'categories' => $categories,
            'availableSizes' => $availableSizes,
            'availableColors' => $availableColors,
        ]);
    }
}
