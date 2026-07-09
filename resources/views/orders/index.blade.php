@extends('layouts.app')

@section('title', 'My Orders')

@section('content')
    <div class="account-layout">
        @include('partials.account-sidebar')

        <div class="account-main">
            <h1>My Orders 📦</h1>

            <div class="order-tabs">
                @foreach (['all' => 'All', 'pending' => 'Pending', 'shipped' => 'Shipped', 'delivered' => 'Delivered'] as $key => $label)
                    <a href="{{ route('orders.index', ['status' => $key]) }}"
                       class="order-tab @if(request('status', 'all') === $key) order-tab--active @endif">
                        {{ $label }}
                    </a>
                @endforeach
            </div>

            <div class="order-list">
                @forelse ($orders as $order)
                    <div class="order-row">
                        <span class="order-row__icon">📝</span>
                        <div class="order-row__info">
                            <p class="order-row__title">
                                {{ $order->order_number }}
                                <span class="order-row__date">{{ $order->created_at->format('d M Y') }}</span>
                            </p>
                            <p class="order-row__items">
                                {{ $order->items->first()->item->name ?? '' }}
                                @if ($order->items->count() > 1)
                                    + {{ $order->items->count() - 1 }} more
                                @endif
                            </p>
                            <span class="badge badge--{{ $order->status }}">{{ ucfirst($order->status) }}</span>
                        </div>
                        <span class="order-row__price">{{ $order->formattedTotal() }}</span>
                        <a href="{{ route('orders.show', $order->order_number) }}" class="order-row__link">View Details &rsaquo;</a>
                    </div>
                @empty
                    <p class="empty-state">No orders yet in this category. Time to go shopping! 🛍</p>
                @endforelse
            </div>

            <div class="pagination">
                {{ $orders->links() }}
            </div>

            <div class="promo-banner">
                <div>
                    <h3>Stocking up for a new term? 🎒</h3>
                    <p>Check out our new arrivals — wholesome desk decor and pastel pens, free shipping over MMK 50,000.</p>
                    <a href="{{ route('products.index') }}" class="btn btn--primary">Explore Shop</a>
                </div>
            </div>
        </div>
    </div>
@endsection
