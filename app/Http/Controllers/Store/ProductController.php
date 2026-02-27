<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Services\Store\CartService;
use App\Services\Store\ProductService;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function __construct(
        private ProductService $products,
        private CartService $cart,
    )
    {
    }

    public function index(Request $request)
    {
        return view('products.index', [
            'products' => $this->products->list(),
            'cartCount' => $this->cart->count(),
        ]);
    }
}
