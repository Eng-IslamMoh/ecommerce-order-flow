@extends('layouts.app', ['title' => 'Admin Orders'])

@section('content')
    <div class="row-between" style="margin-bottom: 14px;">
        <h1 style="margin: 0; font-size: 22px;">Orders</h1>
        <a class="btn btn-secondary" href="{{ route('products.index') }}">Back to store</a>
    </div>

    <div class="card" style="padding: 0; overflow: hidden;">
        <table>
            <thead>
                <tr>
                    <th style="text-align: center;">#</th>
                    <th style="text-align: center;">Status</th>
                    <th style="text-align: center;">Total</th>
                    <th style="text-align: center;">Refunded</th>
                    <th style="text-align: center;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($orders as $order)
                    <tr>
                        <td style="text-align: center;">{{ $order->id }}</td>
                        <td style="text-align: center; text-transform: uppercase;">{{ $order->status->value }}</td>
                        <td style="text-align: center;" class="nowrap">USD {{ number_format((float) $order->total_amount, 2) }}</td>
                        <td style="text-align: center;" class="nowrap">{{ $order->refunded_at?->toDateTimeString() }}</td>
                        <td style="text-align: center;">
                            <a class="btn btn-secondary" href="{{ route('admin.orders.show', ['order' => $order->id]) }}">View</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div style="margin-top: 12px;">
        {{ $orders->links() }}
    </div>
@endsection
