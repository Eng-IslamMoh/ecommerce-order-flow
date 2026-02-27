<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\Admin\OrderService;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function __construct(private OrderService $orders)
    {
    }

    public function index(Request $request)
    {
        $orders = $this->orders->paginate(20);

        return view('admin.orders.index', [
            'orders' => $orders,
        ]);
    }

    public function show(Request $request, int $order)
    {
        $order = $this->orders->findOrFailWithItems($order);

        return view('admin.orders.show', [
            'order' => $order,
        ]);
    }
}
