<?php

namespace App\Services\Admin;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class RefundService
{
    public function refund(int $orderId): Order
    {
        return DB::transaction(function () use ($orderId) {
            $order = Order::query()->with('items')->findOrFail($orderId);

            if ($order->status === OrderStatus::REFUNDED) {
                throw new RuntimeException('Order already refunded.');
            }

            if ($order->status !== OrderStatus::COMPLETED) {
                throw new RuntimeException('Only completed orders can be refunded.');
            }

            $updated = Order::query()
                ->whereKey($orderId)
                ->where('status', OrderStatus::COMPLETED->value)
                ->update([
                    'status' => OrderStatus::REFUNDED->value,
                    'refunded_at' => now(),
                ]);

            if ($updated !== 1) {
                $current = Order::query()->findOrFail($orderId);

                if ($current->status === OrderStatus::REFUNDED) {
                    throw new RuntimeException('Order already refunded.');
                }

                throw new RuntimeException('Order cannot be refunded.');
            }

            foreach ($order->items as $item) {
                Product::query()
                    ->whereKey($item->product_id)
                    ->increment('stock_quantity', (int) $item->quantity);
            }

            return Order::query()->with('items.product')->findOrFail($orderId);
        });
    }
}
