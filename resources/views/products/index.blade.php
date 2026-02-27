@extends('layouts.app', ['title' => 'Products'])

@section('content')
    <div class="row-between" style="margin-bottom: 14px;">
        <h1 style="margin: 0; font-size: 22px;">Products</h1>
        <a class="btn btn-secondary" href="{{ route('cart.show') }}">View cart ({{ $cartCount }})</a>
    </div>

    <div class="grid">
        @foreach ($products as $product)
            <div class="card">
                <div class="row-between" style="gap: 12px;">
                    <div>
                        <div style="font-weight: 600;">{{ $product->name }}</div>
                        <div class="muted">USD {{ number_format((float) $product->price, 2) }}</div>
                    </div>
                    <div class="muted nowrap">Stock: {{ $product->stock_quantity }}</div>
                </div>

                @if ((int) $product->stock_quantity === 0)
                    <div style="margin-top: 10px; color: #dc2626; font-weight: 600;">Out of stock</div>
                @else

                    <form method="POST" action="{{ route('cart.items.store') }}" style="margin-top: 12px;">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">

                        <div class="row" style="margin-bottom: 10px;">
                            <input class="input" name="quantity" type="number" min="1" max="{{ $product->stock_quantity }}" value="1">
                            <button class="btn" type="submit">Add</button>
                        </div>

                        @error('quantity')
                            <div class="muted">{{ $message }}</div>
                        @enderror
                    </form>
                @endif
            </div>
        @endforeach
    </div>
@endsection
