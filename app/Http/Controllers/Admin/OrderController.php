<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::query()
            ->withCount('items')
            ->orderByDesc('id')
            ->paginate(10);

        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $order->load('items');

        $statusOptions = [
            'pending'   => 'Pending',
            'confirmed' => 'Confirmed',
            'delivered' => 'Delivered',
            'cancelled' => 'Cancelled',
        ];

        return view('admin.orders.show', compact('order', 'statusOptions'));
    }

    public function update(Request $request, Order $order)
    {
        $data = $request->validate([
            'status' => ['required', 'in:pending,confirmed,delivered,cancelled'],
        ]);

        $order->update(['status' => $data['status']]);

        return redirect()->route('admin.orders.show', $order)->with('success', 'Order status updated.');
    }
}