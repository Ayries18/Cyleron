<?php

declare(strict_types=1);

namespace App\Services\Payment;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Models\Order;
use App\Services\Notification\OrderNotificationService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class MidtransService
{
    public function __construct(
        private readonly OrderNotificationService $notifications,
    ) {}

    /**
     * @return array{snap_token: string, payment_url: string, is_simulated: bool}
     */
    public function createSnapTransaction(Order $order): array
    {
        $serverKey = (string) config('cyleron.midtrans.server_key');
        if ($serverKey === '') {
            return [
                'snap_token' => 'SIM-SNAP-'.$order->order_number,
                'payment_url' => route('orders.pay', $order->order_number),
                'is_simulated' => true,
            ];
        }

        $order->loadMissing('items', 'user');
        $address = $order->shipping_address_snapshot;

        $itemDetails = [];
        foreach ($order->items as $item) {
            $itemDetails[] = [
                'id' => (string) ($item->variant_id ?? $item->id),
                'price' => $item->unit_price,
                'quantity' => $item->quantity,
                'name' => mb_substr("{$item->product_name} ({$item->size}/{$item->color})", 0, 50),
            ];
        }

        if ($order->shipping_cost > 0) {
            $itemDetails[] = [
                'id' => 'SHIPPING',
                'price' => $order->shipping_cost,
                'quantity' => 1,
                'name' => mb_substr("Ongkir {$order->courier} {$order->courier_service}", 0, 50),
            ];
        }

        if ($order->discount_amount > 0) {
            $itemDetails[] = [
                'id' => 'DISCOUNT',
                'price' => -$order->discount_amount,
                'quantity' => 1,
                'name' => 'Diskon Promo',
            ];
        }

        $payload = [
            'transaction_details' => [
                'order_id' => $order->order_number,
                'gross_amount' => $order->total_amount,
            ],
            'customer_details' => [
                'first_name' => $address['recipient_name'] ?? $order->user->name,
                'email' => $order->user->email,
                'phone' => $address['phone'] ?? $order->user->phone ?? '',
                'shipping_address' => [
                    'first_name' => $address['recipient_name'] ?? $order->user->name,
                    'phone' => $address['phone'] ?? '',
                    'address' => $address['address_line'] ?? '',
                    'city' => $address['city_name'] ?? '',
                    'postal_code' => $address['postal_code'] ?? '',
                    'country_code' => 'IDN',
                ],
            ],
            'item_details' => $itemDetails,
            'expiry' => [
                'unit' => 'hours',
                'duration' => 24,
            ],
        ];

        $response = Http::withBasicAuth($serverKey, '')
            ->acceptJson()
            ->timeout(15)
            ->post((string) config('cyleron.midtrans.snap_url'), $payload);

        if (! $response->successful()) {
            throw new \RuntimeException('Gagal membuat transaksi Midtrans: '.$response->body());
        }

        $data = $response->json();

        return [
            'snap_token' => (string) ($data['token'] ?? ''),
            'payment_url' => (string) ($data['redirect_url'] ?? route('orders.pay', $order->order_number)),
            'is_simulated' => false,
        ];
    }

    public function verifySignature(array $payload): bool
    {
        $serverKey = (string) config('cyleron.midtrans.server_key');
        if ($serverKey === '') {
            $serverKey = 'SIMULATION_KEY';
        }

        $orderId = (string) ($payload['order_id'] ?? '');
        $statusCode = (string) ($payload['status_code'] ?? '');
        $grossAmount = (string) ($payload['gross_amount'] ?? '');
        $signatureKey = (string) ($payload['signature_key'] ?? '');

        if ($orderId === '' || $statusCode === '' || $grossAmount === '' || $signatureKey === '') {
            return false;
        }

        $expected = hash('sha512', $orderId.$statusCode.$grossAmount.$serverKey);

        return hash_equals($expected, $signatureKey);
    }

    public function handleWebhook(array $payload): Order
    {
        $orderNumber = (string) ($payload['order_id'] ?? '');
        $transactionStatus = (string) ($payload['transaction_status'] ?? '');
        $fraudStatus = (string) ($payload['fraud_status'] ?? 'accept');
        $paymentType = (string) ($payload['payment_type'] ?? 'qris');

        return DB::transaction(function () use ($orderNumber, $transactionStatus, $fraudStatus, $paymentType, $payload): Order {
            $order = Order::query()
                ->where('order_number', $orderNumber)
                ->lockForUpdate()
                ->with(['items.variant', 'payment'])
                ->firstOrFail();

            // Idempotency guard: if already paid, return immediately without double processing.
            if ($order->payment_status === PaymentStatus::Paid) {
                return $order;
            }

            $isSuccess = ($transactionStatus === 'capture' && $fraudStatus === 'accept')
                || $transactionStatus === 'settlement';
            $isCancelled = in_array($transactionStatus, ['cancel', 'deny', 'expire'], true);

            if ($isSuccess) {
                $order->update([
                    'payment_status' => PaymentStatus::Paid,
                    'order_status' => OrderStatus::Processing,
                    'paid_at' => now(),
                ]);

                $order->payment?->update([
                    'method' => $paymentType,
                    'external_id' => (string) ($payload['transaction_id'] ?? $orderNumber),
                    'status' => PaymentStatus::Paid,
                    'raw_payload' => $payload,
                    'paid_at' => now(),
                ]);

                $this->notifications->paymentConfirmed($order);
            } elseif ($isCancelled && $order->order_status !== OrderStatus::Cancelled) {
                $newPayStatus = $transactionStatus === 'expire' ? PaymentStatus::Expired : PaymentStatus::Failed;

                foreach ($order->items as $item) {
                    if ($item->variant) {
                        $item->variant->increment('stock', $item->quantity);
                    }
                    if ($item->product) {
                        $item->product->decrement('sold_count', min($item->quantity, $item->product->sold_count));
                    }
                }

                $order->update([
                    'payment_status' => $newPayStatus,
                    'order_status' => OrderStatus::Cancelled,
                ]);

                $order->payment?->update([
                    'method' => $paymentType,
                    'external_id' => (string) ($payload['transaction_id'] ?? $orderNumber),
                    'status' => $newPayStatus,
                    'raw_payload' => $payload,
                ]);
            }

            return $order->fresh(['items', 'payment']);
        });
    }
}
