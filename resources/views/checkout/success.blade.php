@extends('layouts.app', ['title' => 'Order placed'])

@section('content')
    <div class="card" style="margin-bottom: 12px;">
        <div style="font-size: 18px; font-weight: 700;">Order placed</div>
        <div class="muted" style="margin-top: 6px;">Order #{{ $order->id }}</div>
        <div style="margin-top: 10px; font-weight: 700;">Total: USD {{ number_format((float) $order->total_amount, 2) }}</div>
    </div>

    <div class="card" style="padding: 0; overflow: hidden; margin-bottom: 12px;">
        <table>
            <thead>
                <tr>
                    <th>Product</th>
                    <th class="right">Unit price</th>
                    <th class="right">Qty</th>
                    <th class="right">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($order->items as $item)
                    <tr>
                        <td>{{ $item->product?->name ?? ('Product #' . $item->product_id) }}</td>
                        <td class="right nowrap">USD {{ number_format((float) $item->unit_price, 2) }}</td>
                        <td class="right">{{ $item->quantity }}</td>
                        <td class="right nowrap">USD {{ number_format((float) $item->subtotal, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <a class="btn btn-secondary" href="{{ route('products.index') }}">Back to products</a>
@endsection
