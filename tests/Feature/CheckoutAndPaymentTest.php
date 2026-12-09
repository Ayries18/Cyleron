<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Models\Product;
use App\Models\User;
use App\Services\CartService;
use App\Services\OrderService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CheckoutAndPaymentTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_midtrans_checkout_and_signed_webhook_flow(): void
    {
        $user = User::where('email', 'aris@cyleron.id')->firstOrFail();
        $product = Product::where('slug', 'cyleron-heavyweight-boxy-tee-240gsm')->firstOrFail();
        $variant = $product->variants()->where('stock', '>', 5)->firstOrFail();
        $initialStock = $variant->stock;

        app(CartService::class)->addItem($variant, 2, $user);

        $order = app(OrderService::class)->createOrder($user, [
            'recipient_name' => 'Bima Pratama',
            'phone' => '081298765432',
            'address_line' => 'Jl. Tebet Timur Dalam No. 18',
            'province_id' => 6,
            'province_name' => 'DKI Jakarta',
            'city_id' => 153,
            'city_name' => 'Kota Jakarta Selatan',
            'postal_code' => '12820',
            'courier' => 'jne',
            'courier_service' => 'REG',
            'payment_method' => 'midtrans',
            'promo_code' => 'CYLERON15',
        ]);

        $this->assertSame(OrderStatus::PendingPayment, $order->order_status);
        $this->assertSame(PaymentStatus::Unpaid, $order->payment_status);
        $this->assertSame($initialStock - 2, $variant->fresh()->stock);

        // Bad signature is rejected
        $this->postJson(route('api.webhooks.midtrans'), [
            'order_id' => $order->order_number,
            'status_code' => '200',
            'gross_amount' => (string) $order->total_amount,
            'transaction_status' => 'settlement',
            'signature_key' => 'invalid-signature',
        ])->assertStatus(403);

        // Valid SHA-512 signature settles order idempotently
        $serverKey = config('cyleron.midtrans.server_key') ?: 'SIMULATION_KEY';
        $signature = hash('sha512', $order->order_number.'200'.(string) $order->total_amount.$serverKey);

        $this->postJson(route('api.webhooks.midtrans'), [
            'order_id' => $order->order_number,
            'status_code' => '200',
            'gross_amount' => (string) $order->total_amount,
            'transaction_status' => 'settlement',
            'payment_type' => 'qris',
            'transaction_id' => 'MID-TRX-123',
            'signature_key' => $signature,
        ])->assertOk()
            ->assertJsonPath('payment_status', 'paid')
            ->assertJsonPath('order_status', 'processing');

        $this->assertSame(PaymentStatus::Paid, $order->fresh()->payment_status);
        $this->assertSame(OrderStatus::Processing, $order->fresh()->order_status);
    }

    public function test_expired_midtrans_webhook_restores_variant_stock(): void
    {
        $user = User::where('email', 'aris@cyleron.id')->firstOrFail();
        $product = Product::where('slug', 'cyleron-core-fleece-hoodie-330gsm')->firstOrFail();
        $variant = $product->variants()->where('stock', '>', 3)->firstOrFail();
        $initialStock = $variant->stock;

        app(CartService::class)->addItem($variant, 2, $user);

        $order = app(OrderService::class)->createOrder($user, [
            'recipient_name' => 'Bima',
            'phone' => '081234',
            'address_line' => 'Jl. Merdeka 1',
            'province_id' => 6,
            'province_name' => 'DKI Jakarta',
            'city_id' => 153,
            'city_name' => 'Kota Jakarta Selatan',
            'postal_code' => '12820',
            'courier' => 'jnt',
            'courier_service' => 'EZ',
            'payment_method' => 'midtrans',
        ]);

        $this->assertSame($initialStock - 2, $variant->fresh()->stock);

        $serverKey = config('cyleron.midtrans.server_key') ?: 'SIMULATION_KEY';
        $signature = hash('sha512', $order->order_number.'202'.(string) $order->total_amount.$serverKey);

        $this->postJson(route('api.webhooks.midtrans'), [
            'order_id' => $order->order_number,
            'status_code' => '202',
            'gross_amount' => (string) $order->total_amount,
            'transaction_status' => 'expire',
            'signature_key' => $signature,
        ])->assertOk();

        $this->assertSame(OrderStatus::Cancelled, $order->fresh()->order_status);
        $this->assertSame($initialStock, $variant->fresh()->stock);
    }

    public function test_cod_checkout_and_completion_marks_payment_paid(): void
    {
        $user = User::where('email', 'aris@cyleron.id')->firstOrFail();
        $product = Product::where('slug', 'cyleron-ripstop-work-shirt')->firstOrFail();
        $variant = $product->variants()->where('stock', '>', 0)->firstOrFail();

        app(CartService::class)->addItem($variant, 1, $user);

        $orderService = app(OrderService::class);
        $order = $orderService->createOrder($user, [
            'recipient_name' => 'Bima',
            'phone' => '081298765432',
            'address_line' => 'Jl. Kemang 10',
            'province_id' => 6,
            'province_name' => 'DKI Jakarta',
            'city_id' => 153,
            'city_name' => 'Kota Jakarta Selatan',
            'postal_code' => '12730',
            'courier' => 'sicepat',
            'courier_service' => 'REG',
            'payment_method' => 'cod',
        ]);

        $this->assertSame(PaymentMethod::Cod, $order->payment_method);
        $this->assertSame(OrderStatus::Processing, $order->order_status);
        $this->assertSame(PaymentStatus::Unpaid, $order->payment_status);
        $this->assertSame((int) config('cyleron.cod.fee'), $order->cod_fee);

        $order->update(['order_status' => OrderStatus::Shipped]);

        $this->actingAs($user)
            ->post(route('account.orders.confirm', $order->order_number))
            ->assertRedirect();

        $fresh = $order->fresh();
        $this->assertSame(OrderStatus::Completed, $fresh->order_status);
        $this->assertSame(PaymentStatus::Paid, $fresh->payment_status);
    }

    public function test_manual_transfer_proof_upload_moves_payment_to_waiting_verification(): void
    {
        Storage::fake('public');

        $user = User::where('email', 'aris@cyleron.id')->firstOrFail();
        $product = Product::where('slug', 'cyleron-heavyweight-boxy-tee-240gsm')->firstOrFail();
        $variant = $product->variants()->where('stock', '>', 0)->firstOrFail();

        app(CartService::class)->addItem($variant, 1, $user);

        $order = app(OrderService::class)->createOrder($user, [
            'recipient_name' => 'Bima',
            'phone' => '081298765432',
            'address_line' => 'Jl. Tebet 18',
            'province_id' => 6,
            'province_name' => 'DKI Jakarta',
            'city_id' => 153,
            'city_name' => 'Kota Jakarta Selatan',
            'postal_code' => '12820',
            'courier' => 'jne',
            'courier_service' => 'REG',
            'payment_method' => 'manual_transfer',
        ]);

        $this->actingAs($user)
            ->post(route('orders.proof', $order->order_number), [
                'bank_name' => 'BCA',
                'proof_image' => UploadedFile::fake()->image('bukti.jpg', 600, 800),
            ])->assertRedirect();

        $this->assertSame(PaymentStatus::WaitingVerification, $order->fresh()->payment_status);
        $this->assertNotNull($order->payment->fresh()->proof_image);
    }
}
