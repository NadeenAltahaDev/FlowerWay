<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\DeliveryZip;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    private string $sessionKey = 'flowerway_cart';

    /**
     * Cart format: [product_id => qty]
     */
    private function cart(): array
    {
        $cart = session()->get($this->sessionKey, []);

        if (!is_array($cart)) {
            return [];
        }

        // Normalize values to int qty >= 0
        $normalized = [];
        foreach ($cart as $productId => $qty) {
            $pid = (int) $productId;
            $q = (int) $qty;
            if ($pid <= 0) continue;
            if ($q <= 0) continue;
            $normalized[$pid] = $q;
        }

        return $normalized;
    }

    /**
     * Show checkout page with totals
     */
    public function index()
    {
        $cart = $this->cart();

        if (empty($cart)) {
            return redirect()
                ->route('shop.cart.index')
                ->with('success', 'Your cart is empty.');
        }

        $products = Product::query()
            ->whereIn('id', array_keys($cart))
            ->where('is_active', true)
            ->get()
            ->keyBy('id');

        $subtotal = 0.0;
        foreach ($cart as $productId => $qty) {
            $product = $products->get($productId);
            if (!$product) continue;
            $subtotal += (float) $product->price * (int) $qty;
        }

        if ($subtotal <= 0) {
            session()->forget($this->sessionKey);

            return redirect()
                ->route('shop.cart.index')
                ->with('success', 'Your cart is empty.');
        }

        $deliveryFee = 0.0; // optional later
        $total = $subtotal + $deliveryFee;

        return view('shop.checkout.index', compact('subtotal', 'deliveryFee', 'total'));
    }

    /**
     * Create order + order items (simulated payment)
     */
    public function store(Request $request)
    {
        $cart = $this->cart();

        if (empty($cart)) {
            return redirect()
                ->route('shop.cart.index')
                ->with('success', 'Your cart is empty.');
        }

        $data = $request->validate([
            'customer_name'  => ['required', 'string', 'max:255'],
            'customer_phone' => ['required', 'string', 'max:50'],
            'address_line'   => ['required', 'string', 'max:255'],
            'city'           => ['required', 'string', 'max:255'],
            'postal_code'    => ['required', 'string', 'max:10'],
            'payment_method' => ['required', 'in:simulated_card,cod_sim'],
        ]);

        // Normalize postal code: remove spaces, keep digits/letters (safe)
        $data['postal_code'] = strtoupper(preg_replace('/\s+/', '', trim($data['postal_code'])));

        // ZIP whitelist check
        $allowed = DeliveryZip::query()
            ->where('postal_code', $data['postal_code'])
            ->where('is_active', true)
            ->exists();

        if (!$allowed) {
            return back()
                ->withErrors([
                    'postal_code' => 'Delivery is only available within our local delivery area (ZIP whitelist).'
                ])
                ->withInput();
        }

        // Load products (active only)
        $products = Product::query()
            ->whereIn('id', array_keys($cart))
            ->where('is_active', true)
            ->get()
            ->keyBy('id');

        if ($products->isEmpty()) {
            session()->forget($this->sessionKey);

            return redirect()
                ->route('shop.home')
                ->with('success', 'Your cart was cleared (products are no longer available).');
        }

        // Calculate totals (ignore missing products)
        $subtotal = 0.0;
        foreach ($cart as $productId => $qty) {
            $product = $products->get($productId);
            if (!$product) continue;
            $subtotal += (float) $product->price * (int) $qty;
        }

        if ($subtotal <= 0) {
            session()->forget($this->sessionKey);

            return redirect()
                ->route('shop.cart.index')
                ->with('success', 'Your cart is empty.');
        }

        $deliveryFee = 0.0;
        $total = $subtotal + $deliveryFee;

        // Create order + items transaction
        $order = DB::transaction(function () use ($data, $cart, $products, $subtotal, $deliveryFee, $total) {

            // Ensure unique order number
            do {
                $orderNumber = 'FW-' . strtoupper(Str::random(8));
            } while (Order::where('order_number', $orderNumber)->exists());

            $order = Order::create([
                'order_number'   => $orderNumber,
                'customer_name'  => $data['customer_name'],
                'customer_phone' => $data['customer_phone'],
                'address_line'   => $data['address_line'],
                'city'           => $data['city'],
                'postal_code'    => $data['postal_code'],
                'subtotal'       => $subtotal,
                'delivery_fee'   => $deliveryFee,
                'total'          => $total,
                'payment_method' => $data['payment_method'],
                'payment_status' => 'simulated_paid',
                'status'         => 'pending',
            ]);

            foreach ($cart as $productId => $qty) {
                $product = $products->get((int) $productId);
                if (!$product) continue;

                $qty = (int) $qty;
                if ($qty <= 0) continue;

                OrderItem::create([
                    'order_id'              => $order->id,
                    'product_id'            => $product->id,
                    'product_name_snapshot' => $product->name,
                    'unit_price_snapshot'   => $product->price,
                    'quantity'              => $qty,
                    'line_total'            => (float) $product->price * $qty,
                ]);
            }

            return $order;
        });

        // Clear cart after success
        session()->forget($this->sessionKey);

        return redirect()->route('shop.order.success', $order->order_number);
    }
}