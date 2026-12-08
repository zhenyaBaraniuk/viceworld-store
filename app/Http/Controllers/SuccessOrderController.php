<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Support\Arr;
use Inertia\Inertia;

class SuccessOrderController extends Controller
{
    public function __invoke(Order $order)
    {
        return Inertia::render('SuccessOrder/index', [
            'number' => $order->order_number,
            'delivery_method' => $order->delivery_method,
            'city' => Arr::get($order->shipping_address, 'city'),
            'warehouse' => Arr::get($order->shipping_address, 'warehouse'),
        ]);
    }
}
