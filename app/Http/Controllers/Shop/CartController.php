<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    private string $sessionKey = 'flowerway_cart';

    private function cart(): array
    {
        $cart = session()->get($this->sessionKey, []);
        return is_array($cart) ? $cart : [];
    }

    private function save(array $cart): void
    {
        session()->put($this->sessionKey, $cart);
    }

    public function index()
    {
        $cart = $this->cart(); // [product_id => qty]
        $ids = array_map('intval', array_keys($cart));

        $products = Product::whereIn('id', $ids)->get()->keyBy('id');

        $items = [];
        $subtotal = 0.0;

        foreach ($cart as $productId => $qty) {
            $productId = (int)$productId;
            $qty = (int)$qty;
            if ($qty <= 0) continue;

            $product = $products->get($productId);
            if (!$product) continue;

            $lineTotal = (float)$product->price * $qty;
            $subtotal += $lineTotal;

            $items[] = [
                'id' => $product->id,
                'slug' => $product->slug,
                'name' => $product->name,
                'price' => (float)$product->price,
                'qty' => $qty,
                'line_total' => $lineTotal,
                'image_path' => $product->image_path,
            ];
        }

        return view('shop.cart.index', compact('items', 'subtotal'));
    }

    public function add(Request $request, Product $product)
    {
        $qty = (int)$request->input('qty', 1);
        if ($qty < 1) $qty = 1;

        $cart = $this->cart();
        $cart[$product->id] = ($cart[$product->id] ?? 0) + $qty;

        $this->save($cart);

        return redirect()->back()->with('success', '✅ Zum Warenkorb hinzugefügt.');
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'qty' => ['required', 'array'],
            'qty.*' => ['nullable', 'integer', 'min:0'],
        ]);

        $cart = $this->cart();

        foreach ($data['qty'] as $productId => $qty) {
            $productId = (int)$productId;
            $qty = (int)$qty;

            if ($qty <= 0) {
                unset($cart[$productId]);
            } else {
                $cart[$productId] = $qty;
            }
        }

        $this->save($cart);

        return redirect()->route('shop.cart.index')->with('success', '✅ Warenkorb aktualisiert.');
    }

    public function remove($productId)
    {
        $cart = $this->cart();
        unset($cart[(int)$productId]);
        $this->save($cart);

        return redirect()->route('shop.cart.index')->with('success', '✅ Produkt entfernt.');
    }

    public function clear()
    {
        session()->forget($this->sessionKey);
        return redirect()->route('shop.cart.index')->with('success', '✅ Warenkorb geleert.');
    }
}
