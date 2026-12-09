<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Livewire\CartPage;
use App\Livewire\ProductDetail;
use App\Models\Product;
use App\Models\User;
use App\Services\CartService;
use App\Services\PromoService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class CartAndPromoTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_customer_can_add_product_to_cart_and_stock_limit_is_enforced(): void
    {
        $user = User::where('email', 'aris@cyleron.id')->firstOrFail();
        $product = Product::where('slug', 'cyleron-heavyweight-boxy-tee-240gsm')->firstOrFail();
        $variant = $product->variants()->where('stock', '>', 0)->firstOrFail();

        $this->actingAs($user);

        Livewire::test(ProductDetail::class, ['slug' => $product->slug])
            ->call('selectColor', $variant->color)
            ->call('selectSize', $variant->size)
            ->set('quantity', 2)
            ->call('addToCart')
            ->assertDispatched('cart-updated');

        $cartService = app(CartService::class);
        $this->assertSame(2, $cartService->itemCount($user));

        // Adding far beyond stock clamps cleanly to available stock
        $cartService->addItem($variant, 999, $user);
        $this->assertSame($variant->stock, $cartService->itemCount($user));
    }

    public function test_all_four_promo_types_calculate_discounts_accurately(): void
    {
        $user = User::where('email', 'aris@cyleron.id')->firstOrFail();
        $tee = Product::where('slug', 'cyleron-heavyweight-boxy-tee-240gsm')->firstOrFail(); // effective 119.000
        $hoodie = Product::where('slug', 'cyleron-core-fleece-hoodie-330gsm')->firstOrFail(); // effective 299.000

        $teeVariant = $tee->variants()->where('stock', '>', 0)->firstOrFail();
        $hoodieVariant = $hoodie->variants()->where('stock', '>', 0)->firstOrFail();

        $cartService = app(CartService::class);
        $cartService->addItem($teeVariant, 2, $user); // 2 * 119.000 = 238.000
        $cartService->addItem($hoodieVariant, 1, $user); // 299.000 -> total 537.000

        $items = $cartService->getItems($user);
        $subtotal = $cartService->subtotal($user);
        $promoService = app(PromoService::class);

        $percent = $promoService->validateAndCalculate('CYLERON15', $items, $subtotal, 20000);
        $this->assertSame(50000, $percent['discount']); // capped at max_discount 50.000

        $fixed = $promoService->validateAndCalculate('HEMAT30K', $items, $subtotal, 20000);
        $this->assertSame(30000, $fixed['discount']);

        $freeShip = $promoService->validateAndCalculate('ONGKIRFREE', $items, $subtotal, 20000);
        $this->assertSame(20000, $freeShip['discount']);

        $b2g1 = $promoService->validateAndCalculate('BELI2GRATIS1', $items, $subtotal, 20000);
        $this->assertSame(119000, $b2g1['discount']); // cheapest of the 3 items is 119.000
    }

    public function test_cart_page_applies_promo_code(): void
    {
        $user = User::where('email', 'aris@cyleron.id')->firstOrFail();
        $hoodie = Product::where('slug', 'cyleron-core-fleece-hoodie-330gsm')->firstOrFail();
        $variant = $hoodie->variants()->where('stock', '>', 0)->firstOrFail();

        app(CartService::class)->addItem($variant, 1, $user);
        $this->actingAs($user);

        Livewire::test(CartPage::class)
            ->set('promoCode', 'HEMAT30K')
            ->call('applyPromo')
            ->assertSet('appliedPromoCode', 'HEMAT30K')
            ->assertSet('discountAmount', 30000);
    }
}
