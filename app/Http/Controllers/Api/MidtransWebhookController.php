<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\Payment\MidtransService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MidtransWebhookController extends Controller
{
    public function __invoke(Request $request, MidtransService $midtransService): JsonResponse
    {
        $payload = $request->all();

        if (! $midtransService->verifySignature($payload)) {
            return response()->json(['message' => 'Signature tidak valid.'], 403);
        }

        $order = $midtransService->handleWebhook($payload);

        return response()->json([
            'message' => 'Webhook diproses.',
            'order_number' => $order->order_number,
            'payment_status' => $order->payment_status->value,
            'order_status' => $order->order_status->value,
        ]);
    }
}
