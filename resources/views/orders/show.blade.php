@extends('layouts.app')

@section('title', 'Order ' . $order->order_number)

@section('content')
    <div class="account-layout">
        @include('partials.account-sidebar')

        <div class="account-main">
            <a href="{{ route('orders.index') }}" class="back-link">&larr; Back to My Orders</a>

            <div class="confirmation__summary">
                <div class="confirmation__summary-header">
                    <span>{{ $order->order_number }}</span>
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
                        <p>{{ strtoupper($order->payment_method) }} &middot; {{ ucfirst($order->payment_status) }}</p>
                    </div>
                </div>

                <div class="confirmation__total-row">
                    <span>Total Paid</span>
                    <strong>MMK {{ number_format($order->total_amount, 0) }}</strong>
                </div>
            </div>
        </div>
    </div>
@endsection
