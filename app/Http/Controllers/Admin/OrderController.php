<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\Notification\OrderNotificationService;
use App\Services\OrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->string('status')->toString();
        $method = $request->string('metode')->toString();
        $search = $request->string('cari')->toString();

        $orders = Order::query()
            ->with(['user', 'payment'])
            ->when($status !== '' && OrderStatus::tryFrom($status), fn ($q) => $q->where('order_status', $status))
            ->when($method !== '' && PaymentMethod::tryFrom($method), fn ($q) => $q->where('payment_method', $method))
            ->when($search !== '', fn ($q) => $q->where('order_number', 'like', "%{$search}%"))
            ->latest()
            ->paginate(15);

        return view('admin.orders.index', compact('orders', 'status', 'method', 'search'));
    }

    public function show(Order $order): View
    {
        $order->load(['user', 'items', 'payment', 'promo']);

        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(
        Request $request,
        Order $order,
        OrderService $orderService,
        OrderNotificationService $notifications
    ): RedirectResponse {
        $validated = $request->validate([
            'order_status' => ['required', 'in:pending_payment,processing,shipped,completed,cancelled'],
            'tracking_number' => ['nullable', 'string', 'max:100'],
        ]);

        $newStatus = OrderStatus::from($validated['order_status']);

        if ($newStatus === OrderStatus::Cancelled) {
            $orderService->cancelOrder($order);

            return back()->with('success', 'Pesanan dibatalkan dan stok produk telah dikembalikan.');
        }

        if ($newStatus === OrderStatus::Completed) {
            $orderService->confirmReceived($order);

            return back()->with('success', 'Pesanan ditandai Selesai.');
        }

        $updates = [
            'order_status' => $newStatus,
            'tracking_number' => $validated['tracking_number'] ?: $order->tracking_number,
        ];

        if ($newStatus === OrderStatus::Shipped && ! $order->shipped_at) {
            $updates['shipped_at'] = now();
        }

        $order->update($updates);

        if ($newStatus === OrderStatus::Shipped) {
            $notifications->orderShipped($order->fresh());
        }

        return back()->with('success', 'Status pesanan dan nomor resi berhasil diperbarui.');
    }

    public function verifyManualPayment(Request $request, Order $order, OrderNotificationService $notifications): RedirectResponse
    {
        $action = $request->input('decision', 'approve');
        $order->load('payment');

        if ($action === 'approve') {
            $order->update([
                'payment_status' => PaymentStatus::Paid,
                'order_status' => OrderStatus::Processing,
                'paid_at' => now(),
            ]);
            $order->payment?->update([
                'status' => PaymentStatus::Paid,
                'paid_at' => now(),
            ]);
            $notifications->paymentConfirmed($order);

            return back()->with('success', 'Pembayaran manual disetujui! Pesanan masuk tahap Diproses.');
        }

        $order->update(['payment_status' => PaymentStatus::Failed]);
        $order->payment?->update(['status' => PaymentStatus::Failed]);

        return back()->with('info', 'Bukti pembayaran ditolak. Pembeli dapat mengunggah ulang bukti yang valid.');
    }

    public function printLabel(Order $order): View
    {
        $order->load(['items', 'user']);

        return view('admin.orders.label', compact('order'));
    }

    public function destroy(Order $order, OrderService $orderService): RedirectResponse
    {
        $order->load('payment');
        $orderNumber = $order->order_number;

        if ($order->order_status === OrderStatus::PendingPayment) {
            $orderService->cancelOrder($order);
        }

        if ($order->payment?->proof_image) {
            Storage::disk('public')->delete($order->payment->proof_image);
        }

        $order->delete();

        return redirect()
            ->route('admin.orders.index')
            ->with('success', "Pesanan {$orderNumber} berhasil dihapus.");
    }
}
