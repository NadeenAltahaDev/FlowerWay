<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;

class PageController extends Controller
{
    public function about()
    {
        return view('shop.pages.about');
    }

    public function delivery()
    {
        return view('shop.pages.delivery');
    }
}
