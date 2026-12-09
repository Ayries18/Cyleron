<?php

declare(strict_types=1);

namespace App\Livewire;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Review;
use App\Models\Wishlist;
use App\Services\CartService;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('components.layouts.app')]
class ProductDetail extends Component
{
    use WithFileUploads;

    private const SIZE_ORDER = [
        'XS' => 1,
        'S' => 2,
        'M' => 3,
        'L' => 4,
        'XL' => 5,
        'XXL' => 6,
        'XXXL' => 7,
        'All Size' => 8,
    ];

    public Product $product;

    public string $activeImage = '';

    public string $selectedColor = '';

    public string $selectedSize = '';

    public int $quantity = 1;

    public bool $showSizeChart = false;

    public bool $showAllReviews = false;

    public bool $inWishlist = false;

    public string $feedbackMessage = '';

    public string $feedbackError = '';

    // Review form
    public int $reviewRating = 5;

    public string $reviewComment = '';

    public $reviewPhoto = null;

    public function mount(string $slug): void
    {
        $this->product = Product::active()
            ->where('slug', $slug)
            ->with(['category', 'images', 'variants', 'reviews.user'])
            ->firstOrFail();

        $firstInStock = $this->product->variants->firstWhere('stock', '>', 0)
            ?? $this->product->variants->first();

        if ($firstInStock) {
            $this->selectedColor = $firstInStock->color;
            $colorSizes = $this->product->variants
                ->where('color', $this->selectedColor)
                ->pluck('size')
                ->unique();
            $this->selectedSize = $colorSizes->count() === 1
                ? (string) $colorSizes->first()
                : '';
        }

        $matchingImage = $this->product->images->firstWhere('color', $this->selectedColor);
        $this->activeImage = $matchingImage ? $matchingImage->url() : $this->product->primaryImageUrl();

        if (Auth::check()) {
            $this->inWishlist = Wishlist::query()
                ->where('user_id', Auth::id())
                ->where('product_id', $this->product->id)
                ->exists();
        }
    }

    public function selectColor(string $color): void
    {
        $this->selectedColor = $color;
        $this->feedbackError = '';
        $this->feedbackMessage = '';

        $matchingImage = $this->product->images->firstWhere('color', $color);
        if ($matchingImage) {
            $this->activeImage = $matchingImage->url();
        }

        $uniqueSizes = $this->product->variants
            ->where('color', $color)
            ->pluck('size')
            ->unique();

        if ($uniqueSizes->count() === 1) {
            $this->selectedSize = (string) $uniqueSizes->first();
        } elseif ($this->selectedSize !== '') {
            $currentMatch = $this->findVariant($color, $this->selectedSize);
            if (! $currentMatch || $currentMatch->stock <= 0) {
                $this->selectedSize = '';
            }
        }

        $this->quantity = 1;
    }

    public function selectSize(string $size): void
    {
        $variant = $this->findVariant($this->selectedColor, $size);
        if (! $variant || $variant->stock <= 0) {
            return;
        }

        $this->selectedSize = $size;
        $this->quantity = 1;
        $this->feedbackError = '';
        $this->feedbackMessage = '';
    }

    public function incrementQty(): void
    {
        $max = $this->selectedVariant()?->stock ?? 1;
        if ($this->quantity < $max) {
            $this->quantity++;
        }
    }

    public function decrementQty(): void
    {
        if ($this->quantity > 1) {
            $this->quantity--;
        }
    }

    public function addToCart(CartService $cartService): void
    {
        $this->feedbackError = '';
        $this->feedbackMessage = '';

        if ($this->selectedSize === '') {
            $this->feedbackError = 'Silakan pilih ukuran terlebih dahulu.';

            return;
        }

        $variant = $this->selectedVariant();
        if (! $variant || $variant->stock <= 0) {
            $this->feedbackError = 'Varian yang dipilih sedang habis stoknya.';

            return;
        }

        $cartService->addItem($variant, $this->quantity);
        $this->dispatch('cart-updated');
        $this->feedbackMessage = "{$this->product->name} ({$variant->size} / {$variant->color}) ditambahkan ke keranjang.";
    }

    public function buyNow(CartService $cartService)
    {
        $this->feedbackError = '';

        if ($this->selectedSize === '') {
            $this->feedbackError = 'Silakan pilih ukuran terlebih dahulu.';

            return null;
        }

        $variant = $this->selectedVariant();
        if (! $variant || $variant->stock <= 0) {
            $this->feedbackError = 'Varian yang dipilih sedang habis stoknya.';

            return null;
        }

        $cartService->addItem($variant, $this->quantity);
        $this->dispatch('cart-updated');

        return $this->redirectRoute('checkout.index');
    }

    public function toggleWishlist(): void
    {
        if (! Auth::check()) {
            $this->redirectRoute('login');

            return;
        }

        $existing = Wishlist::query()
            ->where('user_id', Auth::id())
            ->where('product_id', $this->product->id)
            ->first();

        if ($existing) {
            $existing->delete();
            $this->inWishlist = false;
        } else {
            Wishlist::create([
                'user_id' => Auth::id(),
                'product_id' => $this->product->id,
            ]);
            $this->inWishlist = true;
        }
    }

    public function submitReview(): void
    {
        if (! Auth::check()) {
            abort(403);
        }

        $eligibleOrder = $this->findEligibleOrderForReview();
        if (! $eligibleOrder) {
            $this->addError('reviewComment', 'Hanya pembeli dengan pesanan berstatus Selesai yang dapat memberi ulasan.');

            return;
        }

        $this->validate([
            'reviewRating' => ['required', 'integer', 'min:1', 'max:5'],
            'reviewComment' => ['required', 'string', 'min:5', 'max:1000'],
            'reviewPhoto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $photoPath = $this->reviewPhoto
            ? $this->reviewPhoto->store('reviews', 'public')
            : null;

        Review::create([
            'user_id' => Auth::id(),
            'product_id' => $this->product->id,
            'order_id' => $eligibleOrder->id,
            'rating' => $this->reviewRating,
            'comment' => strip_tags($this->reviewComment),
            'photo' => $photoPath,
        ]);

        $this->reset(['reviewComment', 'reviewPhoto']);
        $this->reviewRating = 5;
        $this->product->load('reviews.user');
        $this->feedbackMessage = 'Terima kasih! Ulasan Anda berhasil dikirim.';
    }

    public function selectedVariant(): ?ProductVariant
    {
        return $this->findVariant($this->selectedColor, $this->selectedSize);
    }

    private function findVariant(string $color, string $size): ?ProductVariant
    {
        return $this->product->variants->first(
            fn (ProductVariant $v): bool => $v->color === $color && $v->size === $size
        );
    }

    private function findEligibleOrderForReview(): ?Order
    {
        if (! Auth::check()) {
            return null;
        }

        $alreadyReviewedOrderIds = Review::query()
            ->where('user_id', Auth::id())
            ->where('product_id', $this->product->id)
            ->pluck('order_id');

        return Order::query()
            ->where('user_id', Auth::id())
            ->where('order_status', OrderStatus::Completed)
            ->whereNotIn('id', $alreadyReviewedOrderIds)
            ->whereHas('items', fn ($q) => $q->where('product_id', $this->product->id))
            ->latest()
            ->first();
    }

    public function render()
    {
        $selectedVariant = $this->selectedVariant();
        $colors = $this->product->variants->unique('color')->values();
        $sizesForColor = $this->product->variants
            ->where('color', $this->selectedColor)
            ->sortBy(fn (ProductVariant $v): int => self::SIZE_ORDER[$v->size] ?? 99)
            ->values();
        $canReview = $this->findEligibleOrderForReview() !== null;
        $totalReviewsCount = $this->product->reviews->count();
        $visibleReviews = $this->showAllReviews
            ? $this->product->reviews
            : $this->product->reviews->take(5);

        $relatedProducts = Product::active()
            ->where('id', '!=', $this->product->id)
            ->with(['category', 'images', 'variants'])
            ->orderByDesc('sold_count')
            ->take(4)
            ->get();

        $avgRating = $this->product->reviews->avg('rating') ?? 0;

        return view('livewire.product-detail', [
            'selectedVariant' => $selectedVariant,
            'colors' => $colors,
            'sizesForColor' => $sizesForColor,
            'canReview' => $canReview,
            'relatedProducts' => $relatedProducts,
            'avgRating' => round((float) $avgRating, 1),
            'totalReviewsCount' => $totalReviewsCount,
            'visibleReviews' => $visibleReviews,
        ])->title($this->product->name.' | Cyleron');
    }
}
