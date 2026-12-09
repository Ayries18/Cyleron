<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Models\Order;
use App\Services\Payment\MidtransService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function show(string $orderNumber): View
    {
        $order = Order::query()
            ->where('order_number', $orderNumber)
            ->with(['items', 'payment'])
            ->firstOrFail();

        Gate::authorize('pay', $order);

        return view('orders.pay', [
            'order' => $order,
            'banks' => config('cyleron.manual_banks', []),
            'midtransClientKey' => (string) config('cyleron.midtrans.client_key'),
            'midtransSnapJsUrl' => (string) config('cyleron.midtrans.snap_js_url'),
        ]);
    }

    public function uploadProof(Request $request, string $orderNumber): RedirectResponse
    {
        $order = Order::query()
            ->where('order_number', $orderNumber)
            ->with('payment')
            ->firstOrFail();

        Gate::authorize('pay', $order);

        if ($order->payment_method !== PaymentMethod::ManualTransfer) {
            return back()->with('error', 'Pesanan ini tidak menggunakan metode transfer manual.');
        }

        if ($order->order_status === OrderStatus::Cancelled || $order->payment_status === PaymentStatus::Paid) {
            return back()->with('error', 'Status pesanan tidak memungkinkan unggah bukti transfer.');
        }

        $validated = $request->validate([
            'proof_image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'bank_name' => ['nullable', 'string', 'max:60'],
        ]);

        $path = $request->file('proof_image')->store('proofs', 'public');

        $order->update([
            'payment_status' => PaymentStatus::WaitingVerification,
        ]);

        $order->payment?->update([
            'method' => $validated['bank_name'] ?? 'bank_transfer',
            'proof_image' => $path,
            'status' => PaymentStatus::WaitingVerification,
        ]);

        return redirect()
            ->route('account.orders.show', $order->order_number)
            ->with('success', 'Bukti transfer berhasil diunggah! Admin Cyleron akan segera memverifikasi pembayaran Anda.');
    }

    public function simulateMidtrans(Request $request, string $orderNumber, MidtransService $midtransService): RedirectResponse
    {
        $order = Order::query()
            ->where('order_number', $orderNumber)
            ->firstOrFail();

        Gate::authorize('pay', $order);

        if (! empty(config('cyleron.midtrans.server_key'))) {
            abort(403, 'Simulasi lokal dinonaktifkan saat Midtrans Server Key aktif.');
        }

        $action = $request->input('action', 'settle');
        $transactionStatus = $action === 'expire' ? 'expire' : 'settlement';
        $paymentType = (string) $request->input('channel', 'qris');

        $midtransService->handleWebhook([
            'order_id' => $order->order_number,
            'transaction_status' => $transactionStatus,
            'payment_type' => $paymentType,
            'transaction_id' => 'SIM-TRX-'.$order->id.'-'.time(),
        ]);

        if ($transactionStatus === 'settlement') {
            return redirect()
                ->route('account.orders.show', $order->order_number)
                ->with('success', 'Pembayaran berhasil dikonfirmasi! Pesanan Anda sekarang sedang diproses.');
        }

        return redirect()
            ->route('account.orders.show', $order->order_number)
            ->with('info', 'Simulasi kedaluwarsa dijalankan. Pesanan dibatalkan dan stok dikembalikan.');
    }
}
