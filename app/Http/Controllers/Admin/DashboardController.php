<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $todaySales = (int) Order::query()
            ->whereDate('created_at', today())
            ->where('order_status', '!=', OrderStatus::Cancelled)
            ->sum('total_amount');

        $newOrdersCount = Order::query()
            ->whereIn('order_status', [OrderStatus::PendingPayment, OrderStatus::Processing])
            ->count();

        $totalProducts = Product::count();

        $lowStockVariants = ProductVariant::query()
            ->with('product')
            ->where('stock', '<=', 5)
            ->orderBy('stock')
            ->take(6)
            ->get();

        $topProducts = Product::query()
            ->with('category')
            ->orderByDesc('sold_count')
            ->take(5)
            ->get();

        $recentOrders = Order::query()
            ->with('user')
            ->latest()
            ->take(6)
            ->get();

        // Last 7 days revenue chart
        $chartDays = [];
        $maxChartValue = 1;
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $total = (int) Order::query()
                ->whereDate('created_at', $date)
                ->where('order_status', '!=', OrderStatus::Cancelled)
                ->sum('total_amount');
            $maxChartValue = max($maxChartValue, $total);
            $chartDays[] = [
                'label' => $date->format('d M'),
                'total' => $total,
            ];
        }

        return view('admin.dashboard', compact(
            'todaySales',
            'newOrdersCount',
            'totalProducts',
            'lowStockVariants',
            'topProducts',
            'recentOrders',
            'chartDays',
            'maxChartValue'
        ));
    }
}
