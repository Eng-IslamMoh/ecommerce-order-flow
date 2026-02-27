@extends('layouts.app', ['title' => 'Admin Order'])

@section('content')
    <div class="row-between" style="margin-bottom: 14px;">
        <h1 style="margin: 0; font-size: 22px;">Order #{{ $order->id }}</h1>
        <a class="btn btn-secondary" href="{{ route('products.index') }}">Back to store</a>
    </div>

    <div class="card" style="margin-bottom: 12px;">
        <div class="row-between">
            <div>
                <div class="muted">Status</div>
                <div style="font-weight: 700; text-transform: uppercase;">{{ $order->status->value }}</div>
            </div>
            <div>
                <div class="muted">Total</div>
                <div style="font-weight: 700;" class="nowrap">USD {{ number_format((float) $order->total_amount, 2) }}</div>
            </div>
        </div>

        @if ($order->refunded_at)
            <div class="muted" style="margin-top: 10px;">Refunded at: {{ $order->refunded_at->toDateTimeString() }}</div>
        @endif

        <div style="margin-top: 12px;">
            @if ($order->status->value === 'completed')
                <form method="POST" action="{{ route('admin.orders.refund', ['order' => $order->id]) }}" onsubmit="this.querySelector('button[type=submit]').disabled = true; this.querySelector('button[type=submit]').innerText = 'Refunding...';">
                    @csrf
                    <button class="btn" type="submit">Refund</button>
                </form>
            @else
                <button class="btn btn-secondary" type="button" disabled>Refund</button>
            @endif
        </div>
    </div>

    <div class="card" style="padding: 0; overflow: hidden;">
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
@endsection
