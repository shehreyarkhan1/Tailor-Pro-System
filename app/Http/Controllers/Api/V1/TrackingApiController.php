<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\OrderItemResource;
use App\Models\Order;
use Illuminate\Http\JsonResponse;

class TrackingApiController extends Controller
{
    public function show(string $token): JsonResponse
    {
        $order = Order::with(['customer', 'items', 'invoice'])
            ->where('tracking_token', $token)
            ->firstOrFail();

        $paid = $order->invoice ? (float) $order->invoice->paid_amount : (float) $order->advance_paid;

        return response()->json([
            'data' => [
                'order_number' => $order->order_number,
                'customer_name' => $order->customer?->name,
                'status' => $order->status,
                'priority' => $order->priority,
                'order_date' => $order->order_date?->toDateString(),
                'delivery_date' => $order->delivery_date?->toDateString(),
                'total_amount' => (float) $order->total_amount,
                'paid_amount' => $paid,
                'remaining_amount' => max(0, (float) $order->total_amount - $paid),
                'items' => OrderItemResource::collection($order->items),
            ],
        ]);
    }
}
