<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Livewire\ProductDetail;
use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class ReviewAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_non_buyer_cannot_submit_product_review(): void
    {
        $customer2 = User::where('email', 'nadia@cyleron.id')->firstOrFail();
        $tee = Product::where('slug', 'cyleron-heavyweight-boxy-tee-240gsm')->firstOrFail();

        $this->actingAs($customer2);

        $beforeCount = Review::where('product_id', $tee->id)->count();

        Livewire::test(ProductDetail::class, ['slug' => $tee->slug])
            ->set('reviewRating', 1)
            ->set('reviewComment', 'Saya belum pernah beli tapi mau review.')
            ->call('submitReview')
            ->assertHasErrors('reviewComment');

        $this->assertSame($beforeCount, Review::where('product_id', $tee->id)->count());
    }

    public function test_buyer_with_completed_order_can_submit_review(): void
    {
        $bima = User::where('email', 'aris@cyleron.id')->firstOrFail();
        $tee = Product::where('slug', 'cyleron-heavyweight-boxy-tee-240gsm')->firstOrFail();

        // Delete existing seeded review for Bima on tee so he is eligible again on his completed order
        Review::where('user_id', $bima->id)->where('product_id', $tee->id)->delete();

        $this->actingAs($bima);

        Livewire::test(ProductDetail::class, ['slug' => $tee->slug])
            ->set('reviewRating', 5)
            ->set('reviewComment', 'Jahitan sangat rapi dan nyaman dipakai!')
            ->call('submitReview')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('reviews', [
            'user_id' => $bima->id,
            'product_id' => $tee->id,
            'rating' => 5,
        ]);
    }
}
