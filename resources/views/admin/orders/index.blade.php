@extends('admin.layouts.app')

@section('title', 'Orders')
@section('page-title', 'Orders')

@section('content')
    <div class="admin-toolbar">
        <form method="GET" action="{{ route('admin.orders.index') }}" class="admin-toolbar__search">
            <input type="text" name="q" placeholder="Search order number..." value="{{ request('q') }}">
            <select name="status" data-auto-submit>
                <option value="all" @selected(request('status', 'all') === 'all')>All Statuses</option>
                <option value="pending" @selected(request('status') === 'pending')>Pending</option>
                <option value="shipped" @selected(request('status') === 'shipped')>Shipped</option>
                <option value="delivered" @selected(request('status') === 'delivered')>Delivered</option>
                <option value="cancelled" @selected(request('status') === 'cancelled')>Cancelled</option>
            </select>
            <button type="submit" class="btn btn--outline btn--sm">Search</button>
        </form>
    </div>

    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Order #</th>
                    <th>Customer</th>
                    <th>Total</th>
                    <th>Payment</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($orders as $order)
                    <tr>
                        <td><strong>{{ $order->order_number }}</strong></td>
                        <td>{{ $order->customer->name }}</td>
                        <td>MMK {{ number_format($order->total_amount, 0) }}</td>
                        <td><span class="badge badge--{{ $order->payment_status }}">{{ ucfirst($order->payment_status) }}</span></td>
                        <td><span class="badge badge--{{ $order->status }}">{{ ucfirst($order->status) }}</span></td>
                        <td>{{ $order->created_at->format('d M Y') }}</td>
                        <td>
                            <div class="table-actions">
                                <a href="{{ route('admin.orders.show', $order) }}" title="View">👁</a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="admin-table__empty">No orders found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination">{{ $orders->links() }}</div>
@endsection
