<?php

declare(strict_types=1);

namespace App\Livewire;

use App\Models\Product;
use App\Services\CartService;
use App\Services\PromoService;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('components.layouts.app')]
#[Title('Keranjang Belanja | Cyleron')]
class CartPage extends Component
{
    public string $promoCode = '';

    public string $appliedPromoCode = '';

    public string $promoLabel = '';

    public int $discountAmount = 0;

    public string $promoError = '';

    public function mount(): void
    {
        $savedCode = (string) session('checkout_promo_code', '');
        if ($savedCode !== '') {
            $this->promoCode = $savedCode;
            $this->applyPromo();
        }
    }

    public function updateQuantity(int $cartItemId, int $qty, CartService $cartService): void
    {
        $cartService->updateQuantity($cartItemId, $qty);
        $this->dispatch('cart-updated');
        if ($this->appliedPromoCode !== '') {
            $this->recalculatePromo($cartService);
        }
    }

    public function removeItem(int $cartItemId, CartService $cartService): void
    {
        $cartService->removeItem($cartItemId);
        $this->dispatch('cart-updated');
        if ($this->appliedPromoCode !== '') {
            $this->recalculatePromo($cartService);
        }
    }

    public function applyPromo(): void
    {
        $this->promoError = '';
        $cartService = app(CartService::class);
        $items = $cartService->getItems();

        if ($items->isEmpty()) {
            $this->promoError = 'Keranjang Anda masih kosong.';

            return;
        }

        try {
            $result = app(PromoService::class)->validateAndCalculate(
                $this->promoCode,
                $items,
                $cartService->subtotal(),
                0
            );

            $this->appliedPromoCode = $result['promo']->code;
            $this->discountAmount = $result['discount'];
            $this->promoLabel = $result['label'];
            session(['checkout_promo_code' => $this->appliedPromoCode]);
        } catch (\InvalidArgumentException $e) {
            $this->appliedPromoCode = '';
            $this->discountAmount = 0;
            $this->promoLabel = '';
            session()->forget('checkout_promo_code');
            $this->promoError = $e->getMessage();
        }
    }

    public function removePromo(): void
    {
        $this->reset(['promoCode', 'appliedPromoCode', 'promoLabel', 'discountAmount', 'promoError']);
        session()->forget('checkout_promo_code');
    }

    private function recalculatePromo(CartService $cartService): void
    {
        $items = $cartService->getItems();
        if ($items->isEmpty()) {
            $this->removePromo();

            return;
        }

        try {
            $result = app(PromoService::class)->validateAndCalculate(
                $this->appliedPromoCode,
                $items,
                $cartService->subtotal(),
                0
            );
            $this->discountAmount = $result['discount'];
            $this->promoLabel = $result['label'];
        } catch (\InvalidArgumentException $e) {
            $this->removePromo();
            $this->promoError = $e->getMessage();
        }
    }

    public function render(CartService $cartService)
    {
        $items = $cartService->getItems();
        $subtotal = $cartService->subtotal();
        $totalWeight = $cartService->totalWeightGrams();
        $recommendedProducts = $items->isEmpty()
            ? Product::active()
                ->with(['category', 'images', 'variants'])
                ->orderByDesc('sold_count')
                ->take(4)
                ->get()
            : collect();

        return view('livewire.cart-page', [
            'items' => $items,
            'subtotal' => $subtotal,
            'totalWeight' => $totalWeight,
            'estimatedTotal' => max(0, $subtotal - $this->discountAmount),
            'recommendedProducts' => $recommendedProducts,
        ]);
    }
}
