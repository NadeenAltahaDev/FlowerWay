<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Order;

class OrderController extends Controller
{
    public function success(Order $order)
    {
        $order->load('items');

        return view('shop.order.success', compact('order'));
    }
}
