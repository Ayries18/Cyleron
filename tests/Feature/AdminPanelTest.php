<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Models\Category;
use App\Models\Order;
use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_customer_receives_403_on_admin_routes(): void
    {
        $customer = User::where('email', 'aris@cyleron.id')->firstOrFail();

        $this->actingAs($customer)
            ->get(route('admin.dashboard'))
            ->assertForbidden();
    }

    public function test_admin_can_access_dashboard_and_create_product_with_variants(): void
    {
        $admin = User::where('email', 'admin@cyleron.id')->firstOrFail();
        $category = Category::where('slug', 'kaos')->firstOrFail();

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Penjualan Hari Ini');

        $this->actingAs($admin)
            ->post(route('admin.products.store'), [
                'category_id' => $category->id,
                'name' => 'Cyleron Test Boxy Crewneck',
                'description' => 'Crewneck streetwear test.',
                'material' => 'Cotton Fleece 320 GSM',
                'price' => 249000,
                'weight_grams' => 450,
                'is_active' => 1,
                'variants' => [
                    ['size' => 'M', 'color' => 'Hitam', 'color_hex' => '#111827', 'stock' => 12, 'additional_price' => 0],
                    ['size' => 'L', 'color' => 'Hitam', 'color_hex' => '#111827', 'stock' => 8, 'additional_price' => 0],
                ],
            ])->assertRedirect(route('admin.products.index'));

        $this->assertDatabaseHas('products', ['name' => 'Cyleron Test Boxy Crewneck']);
        $this->assertDatabaseHas('product_variants', ['size' => 'L', 'color' => 'Hitam', 'stock' => 8]);
    }

    public function test_admin_can_update_order_status_resi_print_label_reply_review_and_export_report(): void
    {
        $admin = User::where('email', 'admin@cyleron.id')->firstOrFail();
        $order = Order::firstOrFail();
        $review = Review::firstOrFail();

        $this->actingAs($admin)
            ->patch(route('admin.orders.status', $order), [
                'order_status' => OrderStatus::Shipped->value,
                'tracking_number' => 'JNE9988776655',
            ])->assertRedirect();

        $this->assertSame('JNE9988776655', $order->fresh()->tracking_number);

        $this->actingAs($admin)
            ->get(route('admin.orders.label', $order))
            ->assertOk()
            ->assertSee($order->order_number);

        $this->actingAs($admin)
            ->post(route('admin.reviews.reply', $review), [
                'admin_reply' => 'Terima kasih atas ulasan positifnya!',
            ])->assertRedirect();

        $this->assertSame('Terima kasih atas ulasan positifnya!', $review->fresh()->admin_reply);

        $this->actingAs($admin)
            ->get(route('admin.reports.export', ['periode' => 'monthly']))
            ->assertOk()
            ->assertHeader('content-type', 'text/csv; charset=UTF-8');
    }

    public function test_admin_can_verify_manual_payment(): void
    {
        $admin = User::where('email', 'admin@cyleron.id')->firstOrFail();
        $order = Order::firstOrFail();
        $order->update([
            'payment_status' => PaymentStatus::WaitingVerification,
            'order_status' => OrderStatus::PendingPayment,
        ]);

        $this->actingAs($admin)
            ->post(route('admin.orders.verify', $order), ['decision' => 'approve'])
            ->assertRedirect();

        $this->assertSame(PaymentStatus::Paid, $order->fresh()->payment_status);
        $this->assertSame(OrderStatus::Processing, $order->fresh()->order_status);
    }

    public function test_admin_can_delete_order_and_customer_cannot(): void
    {
        $customer = User::where('email', 'aris@cyleron.id')->firstOrFail();
        $admin = User::where('email', 'admin@cyleron.id')->firstOrFail();
        $order = Order::firstOrFail();

        $this->actingAs($customer)
            ->delete(route('admin.orders.destroy', $order))
            ->assertForbidden();

        $this->assertDatabaseHas('orders', ['id' => $order->id]);

        $this->actingAs($admin)
            ->delete(route('admin.orders.destroy', $order))
            ->assertRedirect(route('admin.orders.index'));

        $this->assertDatabaseMissing('orders', ['id' => $order->id]);
    }
}
