@extends('layouts.app', ['title' => 'Checkout'])

@section('content')
    <div class="row-between" style="margin-bottom: 14px;">
        <h1 style="margin: 0; font-size: 22px;">Checkout</h1>
        <a class="btn btn-secondary" href="{{ route('cart.show') }}">Back to cart</a>
    </div>

    @if (count($items) === 0)
        <div class="card">Your cart is empty.</div>
    @else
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
                    @foreach ($items as $item)
                        <tr>
                            <td>{{ $item['name'] }}</td>
                            <td class="right nowrap">USD {{ number_format((float) $item['price'], 2) }}</td>
                            <td class="right">{{ $item['quantity'] }}</td>
                            <td class="right nowrap">USD {{ number_format((float) bcmul((string) $item['price'], (string) $item['quantity'], 2), 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="card" style="margin-bottom: 12px;">
            <div class="row-between">
                <div>
                    <div style="font-weight: 600;">Payment</div>
                    <div class="muted">Cash on delivery</div>
                </div>
                <div>
                    <div class="muted">Total</div>
                    <div style="font-weight: 700;" class="nowrap">USD {{ number_format((float) $total, 2) }}</div>
                </div>
            </div>
        </div>

        <form method="POST" action="{{ route('checkout.store') }}" onsubmit="this.querySelector('button[type=submit]').disabled = true; this.querySelector('button[type=submit]').innerText = 'Placing...';">
            @csrf
            <button class="btn" type="submit">Place order</button>
        </form>
    @endif
@endsection
