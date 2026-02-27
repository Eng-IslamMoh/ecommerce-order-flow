<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Services\Store\CartService;
use App\Services\Store\OrderService;
use Illuminate\Http\Request;
use RuntimeException;

class CheckoutController extends Controller
{
    public function __construct(
        private CartService $cart,
        private OrderService $orders,
    )
    {
    }

    public function show(Request $request)
    {
        $items = $this->cart->items();

        $productIds = array_map(static fn (array $item) => (int) $item['product_id'], $items);

        if ($productIds !== []) {
            $products = Product::query()
                ->whereIn('id', $productIds)
                ->get(['id', 'stock_quantity'])
                ->keyBy('id');

            $productSet = array_flip(array_map(static fn (int $id) => $id, $products->keys()->all()));

            foreach (array_unique($productIds) as $productId) {
                if (!isset($productSet[$productId])) {
                    $this->cart->remove($productId);
                }
            }

            if ($products->count() !== count(array_unique($productIds))) {
                return redirect()->route('cart.show')->with('status', 'One or more products are no longer available.');
            }

            foreach ($items as $item) {
                $productId = (int) $item['product_id'];
                $qty = (int) $item['quantity'];
                $product = $products->get($productId);

                if (!$product) {
                    $this->cart->remove($productId);
                    return redirect()->route('cart.show')->with('status', 'One or more products are no longer available.');
                }

                if ((int) $product->stock_quantity < $qty) {
                    return redirect()->route('cart.show')->with('status', 'Insufficient stock for one or more items.');
                }
            }
        }

        return view('checkout.show', [
            'items' => $items,
            'total' => $this->cart->total(),
        ]);
    }

    public function store(Request $request)
    {
        try {
            $order = $this->orders->checkout();
        } catch (RuntimeException $e) {
            return redirect()->route('checkout.show')->with('status', $e->getMessage());
        }

        return redirect()->route('checkout.success', ['order' => $order->getKey()]);
    }

    public function success(Request $request, int $order)
    {
        $order = Order::query()->with('items.product')->findOrFail($order);

        return view('checkout.success', [
            'order' => $order,
        ]);
    }
}
