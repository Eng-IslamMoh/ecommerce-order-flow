<?php

namespace App\Services\Store;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class OrderService
{
    public function __construct(private CartService $cart)
    {
    }

    public function checkout(): Order
    {
        $items = $this->cart->items();

        if ($items === []) {
            throw new RuntimeException('Your cart is empty.');
        }

        $productIds = array_map(static fn (array $item) => (int) $item['product_id'], $items);

        $order = DB::transaction(function () use ($items, $productIds) {
            $query = Product::query()->whereIn('id', $productIds);

            if (DB::connection()->getDriverName() !== 'sqlite') {
                $query->lockForUpdate();
            }

            $products = $query->get()->keyBy('id');

            foreach ($items as $item) {
                $productId = (int) $item['product_id'];
                $qty = (int) $item['quantity'];

                $product = $products->get($productId);

                if (!$product) {
                    throw new RuntimeException('One or more products are no longer available.');
                }

                if ((int) $product->stock_quantity < $qty) {
                    throw new RuntimeException('Insufficient stock for one or more items.');
                }
            }

            $order = Order::query()->create([
                'total_amount' => $this->cart->total(),
            ]);

            foreach ($items as $item) {
                $productId = (int) $item['product_id'];
                $qty = (int) $item['quantity'];
                $product = $products->get($productId);

                $affected = Product::query()
                    ->whereKey($productId)
                    ->where('stock_quantity', '>=', $qty)
                    ->decrement('stock_quantity', $qty);

                if ($affected !== 1) {
                    throw new RuntimeException('Insufficient stock for one or more items.');
                }

                OrderItem::query()->create([
                    'order_id' => $order->getKey(),
                    'product_id' => $productId,
                    'quantity' => $qty,
                    'unit_price' => (string) $product->price,
                ]);
            }

            return $order;
        });

        $this->cart->clear();

        return $order;
    }
}
