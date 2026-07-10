@extends('admin.layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
    <div class="stat-grid">
        <div class="stat-card">
            <span class="stat-card__icon"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg></span>
            <div class="stat-card__content">
                <p class="stat-card__label">Sales Today</p>
                <p class="stat-card__value">MMK {{ number_format($stats['sales_today'], 0) }}</p>
            </div>
        </div>
        <div class="stat-card">
            <span class="stat-card__icon text-success"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18L9 11.25l4.306 4.307a11.95 11.95 0 015.814-5.519l2.74-1.22m0 0l-5.94-2.28m5.94 2.28l-2.28 5.941" /></svg></span>
            <div class="stat-card__content">
                <p class="stat-card__label">Sales This Month</p>
                <div class="stat-card__value-wrap">
                    <p class="stat-card__value">MMK {{ number_format($stats['sales_month'], 0) }}</p>
                    <svg class="sparkline" viewBox="0 0 100 30" preserveAspectRatio="none"><path d="M0,25 L20,15 L40,20 L60,5 L80,10 L100,2" fill="none" stroke="currentColor" stroke-width="2"/></svg>
                </div>
            </div>
        </div>
        <div class="stat-card">
            <span class="stat-card__icon text-accent"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007zM8.625 10.5a.375.375 0 11-.75 0 .375.375 0 01.75 0zm7.5 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" /></svg></span>
            <div class="stat-card__content">
                <p class="stat-card__label">Orders Today</p>
                <p class="stat-card__value">{{ $stats['orders_today'] }}</p>
            </div>
        </div>
        <div class="stat-card">
            <span class="stat-card__icon text-primary"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" /></svg></span>
            <div class="stat-card__content">
                <p class="stat-card__label">New Customers (Month)</p>
                <p class="stat-card__value">{{ $stats['new_customers_month'] }}</p>
            </div>
        </div>
    </div>

    <div class="dashboard-grid">
        <div class="panel">
            <h3 class="panel__title">
                <svg class="panel__title-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25zM6.75 12h.008v.008H6.75V12zm0 3h.008v.008H6.75V15zm0 3h.008v.008H6.75V18z" /></svg>
                Recent Orders
            </h3>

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
            <h3 class="panel__title text-danger">
                <svg class="panel__title-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
                Low Stock ({{ $stats['low_stock_count'] }})
            </h3>

            @forelse ($lowStockItems as $item)
                <div class="panel__row">
                    <span>{{ $item->name }}</span>
                    <span class="badge badge--inactive">{{ $item->stock_quantity }} left</span>
                </div>
            @empty
                <p class="panel__empty">All products are well stocked.</p>
            @endforelse

            <p style="margin-top:14px;"><a href="{{ route('admin.products.index') }}">Manage products &rarr;</a></p>
        </div>
    </div>

    <div class="panel" style="margin-top:20px;">
        <h3 class="panel__title">
            <svg class="panel__title-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
            Orders Awaiting Action
        </h3>
        <div class="panel__row">
            <span>Pending orders that need fulfillment</span>
            <span class="badge badge--pending">{{ $stats['orders_pending'] }} pending</span>
        </div>
        <p style="margin-top:14px;"><a href="{{ route('admin.orders.index', ['status' => 'pending']) }}">Review pending orders &rarr;</a></p>
    </div>
@endsection
