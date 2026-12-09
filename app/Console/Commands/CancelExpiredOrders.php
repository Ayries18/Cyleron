<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Console\Command;

class CancelExpiredOrders extends Command
{
    protected $signature = 'cyleron:cancel-expired-orders';

    protected $description = 'Cancel pending_payment orders past their expiration time and restore variant stock';

    public function handle(OrderService $orderService): int
    {
        $expiredOrders = Order::query()
            ->where('order_status', OrderStatus::PendingPayment)
            ->whereNotNull('expires_at')
            ->where('expires_at', '<', now())
            ->get();

        $count = 0;
        foreach ($expiredOrders as $order) {
            $orderService->cancelOrder($order);
            $count++;
        }

        $this->info("Cancelled {$count} expired order(s).");

        return self::SUCCESS;
    }
}
