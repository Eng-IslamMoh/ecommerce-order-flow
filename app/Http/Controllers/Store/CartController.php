<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Services\Store\CartService;
use Illuminate\Http\Request;
use RuntimeException;

class CartController extends Controller
{
    public function __construct(private CartService $cart)
    {
    }

    public function show(Request $request)
    {
        return view('cart.show', [
            'items' => $this->cart->items(),
            'total' => $this->cart->total(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        try {
            $this->cart->addByProductId((int) $data['product_id'], (int) $data['quantity']);
        } catch (RuntimeException $e) {
            return redirect()->back()->with('status', $e->getMessage());
        }

        return redirect()->back()->with('status', 'Added to cart.');
    }

    public function update(Request $request, int $product)
    {
        $data = $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        try {
            $this->cart->update($product, (int) $data['quantity']);
        } catch (RuntimeException $e) {
            return redirect()->route('cart.show')->with('status', $e->getMessage());
        }

        return redirect()->route('cart.show');
    }

    public function destroy(Request $request, int $product)
    {
        $this->cart->remove($product);

        return redirect()->route('cart.show');
    }

    public function clear(Request $request)
    {
        $this->cart->clear();

        return redirect()->route('cart.show');
    }
}
