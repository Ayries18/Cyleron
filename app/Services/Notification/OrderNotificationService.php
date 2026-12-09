<?php

declare(strict_types=1);

namespace App\Services\Notification;

use App\Models\Order;
use Illuminate\Support\Facades\Http;

class OrderNotificationService
{
    public function orderCreated(Order $order): void
    {
        $this->sendWhatsApp(
            (string) ($order->shipping_address_snapshot['phone'] ?? $order->user->phone ?? ''),
            sprintf(
                "Halo %s! Pesanan Cyleron #%s berhasil dibuat. Total: Rp%s (%s). Pantau status pesanan Anda di %s",
                $order->shipping_address_snapshot['recipient_name'] ?? $order->user->name,
                $order->order_number,
                number_format($order->total_amount, 0, ',', '.'),
                $order->payment_method->shortLabel(),
                route('account.orders.show', $order->order_number)
            )
        );
    }

    public function paymentConfirmed(Order $order): void
    {
        $this->sendWhatsApp(
            (string) ($order->shipping_address_snapshot['phone'] ?? $order->user->phone ?? ''),
            sprintf(
                "Pembayaran untuk pesanan #%s telah diterima! Tim Cyleron sedang menyiapkan pesanan Anda.",
                $order->order_number
            )
        );
    }

    public function orderShipped(Order $order): void
    {
        $this->sendWhatsApp(
            (string) ($order->shipping_address_snapshot['phone'] ?? $order->user->phone ?? ''),
            sprintf(
                "Pesanan Cyleron #%s sudah dikirim via %s %s! Nomor Resi: %s",
                $order->order_number,
                strtoupper($order->courier),
                $order->courier_service,
                $order->tracking_number ?? '-'
            )
        );
    }

    private function sendWhatsApp(string $phone, string $message): void
    {
        if ($phone === '') {
            return;
        }

        $driver = (string) config('cyleron.whatsapp.driver', 'log');

        if ($driver !== 'http' || empty(config('cyleron.whatsapp.api_url'))) {
            logger()->info('[Cyleron WhatsApp Notification]', [
                'phone' => $phone,
                'message' => $message,
            ]);

            return;
        }

        try {
            Http::withToken((string) config('cyleron.whatsapp.api_token'))
                ->timeout(6)
                ->post((string) config('cyleron.whatsapp.api_url'), [
                    'target' => $phone,
                    'message' => $message,
                ]);
        } catch (\Throwable $e) {
            logger()->warning('WhatsApp notification failed', ['error' => $e->getMessage()]);
        }
    }
}
