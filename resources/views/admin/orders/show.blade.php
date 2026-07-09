@extends('admin.layouts.app')

@section('title', 'Order ' . $order->order_number)
@section('page-title', $order->order_number)

@section('content')
    <a href="{{ route('admin.orders.index') }}" class="page-back">&larr; Back to Orders</a>

    <div class="detail-cols">
        <div>
            <div class="detail-card">
                <h3>Order Items</h3>
                @foreach ($order->items as $orderItem)
                    <div class="panel__row">
                        <span>{{ $orderItem->item->name }} <small style="color:var(--color-text-muted);">&times;{{ $orderItem->quantity }}</small></span>
                        <span>MMK {{ number_format($orderItem->subtotal(), 0) }}</span>
                    </div>
                @endforeach
                <div class="panel__row" style="font-weight:700;">
                    <span>Total</span>
                    <span>MMK {{ number_format($order->total_amount, 0) }}</span>
                </div>
            </div>

            <div class="detail-card">
                <h3>Shipping Address</h3>
                @if ($order->shippingAddress)
                    <p><strong>{{ $order->shippingAddress->receiver_name }}</strong></p>
                    <p>{{ $order->shippingAddress->phone_number }}</p>
                    <p>{{ $order->shippingAddress->address_line }}</p>
                    @if ($order->shippingAddress->email)
                        <p>{{ $order->shippingAddress->email }}</p>
                    @endif
                @else
                    <p class="panel__empty">No shipping address on file.</p>
                @endif
            </div>
        </div>

        <div>
            <div class="detail-card">
                <h3>Customer</h3>
                <p><strong>{{ $order->customer->name }}</strong></p>
                <p>{{ $order->customer->email }}</p>
                <p>{{ $order->customer->phone }}</p>
                <p><a href="{{ route('admin.customers.show', $order->customer) }}">View customer profile &rarr;</a></p>
            </div>

            <div class="detail-card">
                <h3>Order Status</h3>
                <form action="{{ route('admin.orders.update-status', $order) }}" method="POST" class="status-form">
                    @csrf @method('PATCH')
                    <select name="status">
                        <option value="pending" @selected($order->status === 'pending')>Pending</option>
                        <option value="shipped" @selected($order->status === 'shipped')>Shipped</option>
                        <option value="delivered" @selected($order->status === 'delivered')>Delivered</option>
                        <option value="cancelled" @selected($order->status === 'cancelled')>Cancelled</option>
                    </select>
                    <button type="submit" class="btn btn--primary btn--sm">Update</button>
                </form>
            </div>

            <div class="detail-card">
                <h3>Payment</h3>
                <p>Method: <strong>{{ strtoupper($order->payment_method ?? 'N/A') }}</strong></p>
                @if ($order->payment_proof)
                    <p><a href="{{ asset('storage/' . $order->payment_proof) }}" target="_blank">View payment proof &rarr;</a></p>
                @endif
                <form action="{{ route('admin.orders.update-payment-status', $order) }}" method="POST" class="status-form">
                    @csrf @method('PATCH')
                    <select name="payment_status">
                        <option value="pending" @selected($order->payment_status === 'pending')>Pending</option>
                        <option value="paid" @selected($order->payment_status === 'paid')>Paid</option>
                        <option value="failed" @selected($order->payment_status === 'failed')>Failed</option>
                    </select>
                    <button type="submit" class="btn btn--primary btn--sm">Update</button>
                </form>
            </div>
        </div>
    </div>
@endsection
