@extends('layouts.app')

@section('title', 'Order Confirmation')

@section('content')
    <div class="confirmation">
        <div class="confirmation__card">
            <div class="confirmation__icon">📦</div>
            <h1>Yay! Order Placed! 🎉</h1>
            <p>Your stationery goodies are being packed with love and will be on their way to you soon!</p>

            <span class="confirmation__order-id">Order ID: {{ $order->order_number }}</span>

            <div class="confirmation__summary">
                <div class="confirmation__summary-header">
                    <span>Order Summary</span>
                    <span class="badge badge--{{ $order->status }}">{{ ucfirst($order->status) }}</span>
                </div>

                @foreach ($order->items as $orderItem)
                    <div class="confirmation__summary-row">
                        <span>{{ $orderItem->item->name }} <small>Qty: {{ $orderItem->quantity }}</small></span>
                        <span>MMK {{ number_format($orderItem->subtotal(), 0) }}</span>
                    </div>
                @endforeach

                <div class="confirmation__divider"></div>

                <div class="confirmation__cols">
                    <div>
                        <span class="confirmation__label">SHIPPING TO</span>
                        <p>{{ $order->shippingAddress->receiver_name }}</p>
                        <p class="confirmation__muted">{{ $order->shippingAddress->address_line }}</p>
                    </div>
                    <div>
                        <span class="confirmation__label">PAYMENT METHOD</span>
                        <p>{{ strtoupper($order->payment_method) }}</p>
                    </div>
                </div>

                <div class="confirmation__total-row">
                    <span>Total Paid</span>
                    <strong>MMK {{ number_format($order->total_amount, 0) }}</strong>
                </div>
            </div>

            <div class="confirmation__actions">
                <a href="{{ route('orders.index') }}" class="btn btn--primary">View My Orders</a>
                <a href="{{ route('products.index') }}" class="btn btn--outline">Keep Shopping</a>
            </div>
        </div>
    </div>
@endsection
