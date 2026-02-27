@extends('layouts.app', ['title' => 'Cart'])

@section('content')
    <div class="row-between" style="margin-bottom: 14px;">
        <h1 style="margin: 0; font-size: 22px;">Cart</h1>
        <a class="btn btn-secondary" href="{{ route('products.index') }}">Continue shopping</a>
    </div>

    @if (count($items) === 0)
        <div class="card">Your cart is empty.</div>
    @else
        <div class="card" style="padding: 0; overflow: hidden;">
            <table>
                <thead>
                    <tr>
                        <th>Product</th>
                        <th class="right">Price</th>
                        <th class="right">Qty</th>
                        <th class="right">Subtotal</th>
                        <th class="right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($items as $item)
                        <tr>
                            <td>{{ $item['name'] }}</td>
                            <td class="right nowrap">USD {{ number_format((float) $item['price'], 2) }}</td>
                            <td class="right" style="width: 140px;">
                                <form method="POST" action="{{ route('cart.items.update', $item['product_id']) }}" class="row cart-auto" style="justify-content: flex-end;">
                                    @csrf
                                    @method('PATCH')
                                    <input class="input" style="max-width: 90px;" name="quantity" type="number" min="1" value="{{ $item['quantity'] }}" onchange="this.form.submit()">
                                </form>
                            </td>
                            <td class="right nowrap">USD {{ number_format((float) bcmul((string) $item['price'], (string) $item['quantity'], 2), 2) }}</td>
                            <td class="right" style="width: 160px;">
                                <form method="POST" action="{{ route('cart.items.destroy', $item['product_id']) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-secondary" type="submit">Remove</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="3" class="right"><strong>Total</strong></td>
                        <td class="right nowrap"><strong>USD {{ number_format((float) $total, 2) }}</strong></td>
                        <td class="right">
                            <div class="row" style="justify-content: flex-end;">
                                <a class="btn" href="{{ route('checkout.show') }}">Checkout</a>
                                <form method="POST" action="{{ route('cart.clear') }}">
                                    @csrf
                                    <button class="btn btn-secondary" type="submit">Clear</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
    @endif
@endsection
