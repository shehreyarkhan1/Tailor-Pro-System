<?php

namespace App\Http\Controllers;

use App\Models\Order;

class OrderTrackingController extends Controller
{
    public function show(string $token)
    {
        $order = Order::with(['customer', 'items', 'invoice'])
            ->where('tracking_token', $token)
            ->firstOrFail();

        return view('tracking.show', compact('order'));
    }
}
