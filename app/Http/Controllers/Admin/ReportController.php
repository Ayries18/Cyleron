<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $period = $request->string('periode', 'monthly')->toString();
        [$start, $label] = $this->resolvePeriod($period);

        $orders = Order::query()
            ->where('created_at', '>=', $start)
            ->where('order_status', '!=', OrderStatus::Cancelled)
            ->with(['user', 'items'])
            ->latest()
            ->get();

        $totalRevenue = (int) $orders->sum('total_amount');
        $totalOrders = $orders->count();
        $averageOrderValue = $totalOrders > 0 ? (int) round($totalRevenue / $totalOrders) : 0;

        $topProducts = Product::query()
            ->with('category')
            ->orderByDesc('sold_count')
            ->take(10)
            ->get();

        return view('admin.reports.index', compact(
            'period',
            'label',
            'orders',
            'totalRevenue',
            'totalOrders',
            'averageOrderValue',
            'topProducts'
        ));
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $period = $request->string('periode', 'monthly')->toString();
        [$start] = $this->resolvePeriod($period);

        $orders = Order::query()
            ->where('created_at', '>=', $start)
            ->where('order_status', '!=', OrderStatus::Cancelled)
            ->with('user')
            ->latest()
            ->get();

        $filename = 'laporan-penjualan-cyleron-'.$period.'-'.now()->format('Ymd').'.csv';

        return response()->streamDownload(function () use ($orders): void {
            $handle = fopen('php://output', 'w');
            // UTF-8 BOM for clean Excel opening in Windows Indonesia
            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, [
                'Nomor Pesanan',
                'Tanggal',
                'Pembeli',
                'Metode Bayar',
                'Status Bayar',
                'Status Pesanan',
                'Kurir',
                'Subtotal',
                'Ongkir',
                'Biaya COD',
                'Diskon',
                'Total Bayar',
            ]);

            foreach ($orders as $order) {
                fputcsv($handle, [
                    $order->order_number,
                    $order->created_at->format('Y-m-d H:i'),
                    $order->user?->name ?? '-',
                    $order->payment_method->shortLabel(),
                    $order->payment_status->label(),
                    $order->order_status->label(),
                    strtoupper($order->courier).' '.$order->courier_service,
                    $order->subtotal,
                    $order->shipping_cost,
                    $order->cod_fee,
                    $order->discount_amount,
                    $order->total_amount,
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * @return array{0: Carbon, 1: string}
     */
    private function resolvePeriod(string $period): array
    {
        return match ($period) {
            'daily' => [Carbon::today(), 'Hari Ini'],
            'weekly' => [Carbon::now()->subDays(7)->startOfDay(), '7 Hari Terakhir'],
            default => [Carbon::now()->startOfMonth(), 'Bulan Ini'],
        };
    }
}
