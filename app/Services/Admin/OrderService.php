<?php

namespace App\Services\Admin;

use App\Models\Order;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class OrderService
{
    public function paginate(int $perPage = 20): LengthAwarePaginator
    {
        return Order::query()->orderByDesc('id')->paginate($perPage);
    }

    public function findOrFailWithItems(int $orderId): Order
    {
        return Order::query()->with('items.product')->findOrFail($orderId);
    }
}
