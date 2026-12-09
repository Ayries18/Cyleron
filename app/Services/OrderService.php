<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\ProductVariant;
use App\Models\User;
use App\Services\Notification\OrderNotificationService;
use App\Services\Payment\MidtransService;
use App\Services\Shipping\ShippingServiceInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderService
{
    public function __construct(
        private readonly CartService $cartService,
        private readonly PromoService $promoService,
        private readonly ShippingServiceInterface $shippingService,
        private readonly MidtransService $midtransService,
        private readonly OrderNotificationService $notifications,
    ) {}

    /**
     * @param  array{
     *     recipient_name: string,
     *     phone: string,
     *     address_line: string,
     *     province_id: int,
     *     province_name: string,
     *     city_id: int,
     *     city_name: string,
     *     postal_code: string,
     *     courier: string,
     *     courier_service: string,
     *     payment_method: string,
     *     promo_code?: ?string,
     *     notes?: ?string
     * }  $data
     */
    public function createOrder(User $user, array $data): Order
    {
        $paymentMethod = PaymentMethod::from($data['payment_method']);

        $order = DB::transaction(function () use ($user, $data, $paymentMethod): Order {
            $cartItems = $this->cartService->getItems($user);
            if ($cartItems->isEmpty()) {
                throw new \InvalidArgumentException('Keranjang belanja Anda kosong.');
            }

            $variantIds = $cartItems->pluck('variant_id')->all();
            $lockedVariants = ProductVariant::query()
                ->whereIn('id', $variantIds)
                ->lockForUpdate()
                ->with('product')
                ->get()
                ->keyBy('id');

            $subtotal = 0;
            $totalWeight = 0;
            $orderItemPayloads = [];

            foreach ($cartItems as $cartItem) {
                $variant = $lockedVariants->get($cartItem->variant_id);
                if (! $variant || ! $variant->product || ! $variant->product->is_active) {
                    throw new \InvalidArgumentException('Salah satu produk di keranjang tidak lagi tersedia.');
                }

                if ($variant->stock < $cartItem->quantity) {
                    throw new \InvalidArgumentException(
                        "Stok {$variant->product->name} ({$variant->size}/{$variant->color}) tersisa {$variant->stock}."
                    );
                }

                $unitPrice = $variant->effectivePrice();
                $lineSubtotal = $unitPrice * $cartItem->quantity;
                $subtotal += $lineSubtotal;
                $totalWeight += $variant->product->weight_grams * $cartItem->quantity;

                $variant->decrement('stock', $cartItem->quantity);
                $variant->product->increment('sold_count', $cartItem->quantity);

                $orderItemPayloads[] = [
                    'product_id' => $variant->product_id,
                    'variant_id' => $variant->id,
                    'product_name' => $variant->product->name,
                    'size' => $variant->size,
                    'color' => $variant->color,
                    'unit_price' => $unitPrice,
                    'weight_grams' => $variant->product->weight_grams,
                    'quantity' => $cartItem->quantity,
                    'subtotal' => $lineSubtotal,
                ];
            }

            // Recalculate shipping cost server-side
            $rates = $this->shippingService->calculateRates((int) $data['city_id'], $totalWeight);
            $matchedRate = collect($rates)->first(fn (array $rate): bool => strtolower($rate['courier']) === strtolower($data['courier'])
                && strtoupper($rate['service']) === strtoupper($data['courier_service']));

            if (! $matchedRate) {
                throw new \InvalidArgumentException('Layanan kurir yang dipilih tidak valid.');
            }

            $shippingCost = (int) $matchedRate['cost'];

            // Apply promo if provided
            $promoId = null;
            $discountAmount = 0;
            if (! empty($data['promo_code'])) {
                $promoResult = $this->promoService->validateAndCalculate(
                    (string) $data['promo_code'],
                    $cartItems,
                    $subtotal,
                    $shippingCost
                );
                $promo = $promoResult['promo'];
                $promoId = $promo->id;
                $discountAmount = $promoResult['discount'];
                $promo->increment('used_count');
            }

            // Calculate COD fee & enforce limit
            $codFee = 0;
            if ($paymentMethod === PaymentMethod::Cod) {
                $codFee = (int) config('cyleron.cod.fee', 5000);
                $maxCod = (int) config('cyleron.cod.max_total', 1500000);
                if (($subtotal + $shippingCost - $discountAmount) > $maxCod) {
                    throw new \InvalidArgumentException(
                        'Pembayaran COD maksimal untuk total pesanan Rp'.number_format($maxCod, 0, ',', '.').'.'
                    );
                }
            }

            $totalAmount = max(0, $subtotal + $shippingCost + $codFee - $discountAmount);
            $orderStatus = $paymentMethod === PaymentMethod::Cod
                ? OrderStatus::Processing
                : OrderStatus::PendingPayment;

            $order = Order::create([
                'user_id' => $user->id,
                'promo_id' => $promoId,
                'order_number' => $this->generateOrderNumber(),
                'shipping_address_snapshot' => [
                    'recipient_name' => $data['recipient_name'],
                    'phone' => $data['phone'],
                    'address_line' => $data['address_line'],
                    'province_id' => (int) $data['province_id'],
                    'province_name' => $data['province_name'],
                    'city_id' => (int) $data['city_id'],
                    'city_name' => $data['city_name'],
                    'postal_code' => $data['postal_code'],
                ],
                'courier' => $matchedRate['courier'],
                'courier_service' => $matchedRate['service'],
                'courier_etd' => $matchedRate['etd'],
                'shipping_cost' => $shippingCost,
                'cod_fee' => $codFee,
                'subtotal' => $subtotal,
                'discount_amount' => $discountAmount,
                'total_amount' => $totalAmount,
                'payment_method' => $paymentMethod,
                'payment_status' => PaymentStatus::Unpaid,
                'order_status' => $orderStatus,
                'notes' => $data['notes'] ?? null,
                'expires_at' => $paymentMethod === PaymentMethod::Cod ? null : now()->addHours(24),
            ]);

            foreach ($orderItemPayloads as $itemPayload) {
                $order->items()->create($itemPayload);
            }

            Payment::create([
                'order_id' => $order->id,
                'gateway' => match ($paymentMethod) {
                    PaymentMethod::Midtrans => 'midtrans',
                    PaymentMethod::ManualTransfer => 'manual',
                    PaymentMethod::Cod => 'cod',
                },
                'method' => $paymentMethod->value,
                'status' => PaymentStatus::Unpaid,
            ]);

            $this->cartService->clear($user);

            return $order->load(['items', 'payment', 'user']);
        });

        if ($paymentMethod === PaymentMethod::Midtrans) {
            $snap = $this->midtransService->createSnapTransaction($order);
            $order->payment?->update([
                'snap_token' => $snap['snap_token'],
                'payment_url' => $snap['payment_url'],
            ]);
        }

        $this->notifications->orderCreated($order);

        return $order->fresh(['items', 'payment']);
    }

    public function cancelOrder(Order $order): Order
    {
        return DB::transaction(function () use ($order): Order {
            $locked = Order::query()
                ->where('id', $order->id)
                ->lockForUpdate()
                ->with(['items.variant', 'items.product', 'payment'])
                ->firstOrFail();

            if ($locked->order_status === OrderStatus::Cancelled) {
                return $locked;
            }

            foreach ($locked->items as $item) {
                if ($item->variant) {
                    $item->variant->increment('stock', $item->quantity);
                }
                if ($item->product) {
                    $item->product->decrement('sold_count', min($item->quantity, $item->product->sold_count));
                }
            }

            $locked->update([
                'order_status' => OrderStatus::Cancelled,
                'payment_status' => $locked->payment_status === PaymentStatus::Paid
                    ? PaymentStatus::Refunded
                    : PaymentStatus::Expired,
            ]);

            if ($locked->payment && $locked->payment->status !== PaymentStatus::Paid) {
                $locked->payment->update(['status' => PaymentStatus::Expired]);
            }

            return $locked->fresh(['items', 'payment']);
        });
    }

    public function confirmReceived(Order $order): Order
    {
        return DB::transaction(function () use ($order): Order {
            $updates = [
                'order_status' => OrderStatus::Completed,
                'completed_at' => now(),
            ];

            if ($order->payment_method === PaymentMethod::Cod && $order->payment_status !== PaymentStatus::Paid) {
                $updates['payment_status'] = PaymentStatus::Paid;
                $updates['paid_at'] = now();

                $order->payment?->update([
                    'status' => PaymentStatus::Paid,
                    'paid_at' => now(),
                ]);
            }

            $order->update($updates);

            return $order->fresh(['items', 'payment']);
        });
    }

    private function generateOrderNumber(): string
    {
        return 'CYL-'.now()->format('Ymd').'-'.strtoupper(Str::random(5));
    }
}
