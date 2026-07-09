@extends('admin.layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
    <div class="stat-grid">
        <div class="stat-card">
            <span class="stat-card__icon">💰</span>
            <p class="stat-card__label">Sales Today</p>
            <p class="stat-card__value">MMK {{ number_format($stats['sales_today'], 0) }}</p>
        </div>
        <div class="stat-card">
            <span class="stat-card__icon">📈</span>
            <p class="stat-card__label">Sales This Month</p>
            <p class="stat-card__value">MMK {{ number_format($stats['sales_month'], 0) }}</p>
        </div>
        <div class="stat-card">
            <span class="stat-card__icon">🧾</span>
            <p class="stat-card__label">Orders Today</p>
            <p class="stat-card__value">{{ $stats['orders_today'] }}</p>
        </div>
        <div class="stat-card">
            <span class="stat-card__icon">🧑‍🎓</span>
            <p class="stat-card__label">New Customers (Month)</p>
            <p class="stat-card__value">{{ $stats['new_customers_month'] }}</p>
        </div>
    </div>

    <div class="dashboard-grid">
        <div class="panel">
            <h3 class="panel__title">Recent Orders 🧾</h3>

            @forelse ($recentOrders as $order)
                <div class="panel__row">
                    <span>
                        <a href="{{ route('admin.orders.show', $order) }}">{{ $order->order_number }}</a>
                        &middot; {{ $order->customer->name }}
                    </span>
                    <span>
                        <span class="badge badge--{{ $order->status }}">{{ ucfirst($order->status) }}</span>
                        MMK {{ number_format($order->total_amount, 0) }}
                    </span>
                </div>
            @empty
                <p class="panel__empty">No orders yet.</p>
            @endforelse

            <p style="margin-top:14px;"><a href="{{ route('admin.orders.index') }}">View all orders &rarr;</a></p>
        </div>

        <div class="panel @if($stats['low_stock_count'] > 0) stat-card--alert @endif">
            <h3 class="panel__title">⚠️ Low Stock ({{ $stats['low_stock_count'] }})</h3>

            @forelse ($lowStockItems as $item)
                <div class="panel__row">
                    <span>{{ $item->name }}</span>
                    <span class="badge badge--inactive">{{ $item->stock_quantity }} left</span>
                </div>
            @empty
                <p class="panel__empty">All products are well stocked. 🎉</p>
            @endforelse

            <p style="margin-top:14px;"><a href="{{ route('admin.products.index') }}">Manage products &rarr;</a></p>
        </div>
    </div>

    <div class="panel" style="margin-top:20px;">
        <h3 class="panel__title">⏳ Orders Awaiting Action</h3>
        <div class="panel__row">
            <span>Pending orders that need fulfillment</span>
            <span class="badge badge--pending">{{ $stats['orders_pending'] }} pending</span>
        </div>
        <p style="margin-top:14px;"><a href="{{ route('admin.orders.index', ['status' => 'pending']) }}">Review pending orders &rarr;</a></p>
    </div>
@endsection
