<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\Admin\RefundService;
use Illuminate\Http\Request;
use RuntimeException;

class OrderRefundController extends Controller
{
    public function __construct(private RefundService $refunds)
    {
    }

    public function store(Request $request, int $order)
    {
        try {
            $this->refunds->refund($order);
        } catch (RuntimeException $e) {
            return redirect()->route('admin.orders.show', ['order' => $order])->with('status', $e->getMessage());
        }

        return redirect()->route('admin.orders.show', ['order' => $order])->with('status', 'Order refunded.');
    }
}
