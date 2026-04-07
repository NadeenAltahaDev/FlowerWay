<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Produktliste + Suche
     */
    public function index(Request $request)
{
    $query = Product::active();

    // akzeptiert ?search=... oder ?q=...
    $search = $request->get('search') ?? $request->get('q');

    if (!empty($search)) {
        $query->where(function ($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
              ->orWhere('description', 'like', "%{$search}%");
        });
    }

    $products = $query->orderByDesc('id')->paginate(6);

    return view('shop.products.index', compact('products'));
}
    /**
     * Produktdetail
     */
    public function show(Product $product)
    {
        if (!$product->is_active) {
            abort(404);
        }

        return view('shop.products.show', compact('product'));
    }
}