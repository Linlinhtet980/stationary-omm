@extends('admin.layouts.app')

@section('title', $customer->name)
@section('page-title', 'Customer Profile')

@section('content')
    <a href="{{ route('admin.customers.index') }}" class="page-back">&larr; Back to Customers</a>

    <div class="detail-cols">
        <div>
            <div class="detail-card">
                <h3>Order History</h3>
                @forelse ($customer->orders as $order)
                    <div class="panel__row">
                        <span><a href="{{ route('admin.orders.show', $order) }}">{{ $order->order_number }}</a></span>
                        <span>
                            <span class="badge badge--{{ $order->status }}">{{ ucfirst($order->status) }}</span>
                            MMK {{ number_format($order->total_amount, 0) }}
                        </span>
                    </div>
                @empty
                    <p class="panel__empty">This customer hasn't placed any orders yet.</p>
                @endforelse
            </div>
        </div>

        <div>
            <div class="detail-card">
                <h3>Profile</h3>
                <p><strong>{{ $customer->name }}</strong></p>
                <p>{{ $customer->email }}</p>
                <p>{{ $customer->phone }}</p>
                <p>Joined {{ $customer->created_at->format('d M Y') }}</p>
                <p><span class="badge badge--{{ $customer->status }}">{{ ucfirst($customer->status) }}</span></p>

                <form action="{{ route('admin.customers.toggle-status', $customer) }}" method="POST" data-confirm="{{ $customer->status === 'active' ? 'Deactivate' : 'Activate' }} this customer account?" style="margin-top:14px;">
                    @csrf @method('PATCH')
                    <button type="submit" class="btn btn--outline btn--sm">
                        {{ $customer->status === 'active' ? 'Deactivate Account' : 'Activate Account' }}
                    </button>
                </form>
            </div>

            <div class="detail-card">
                <h3>Saved Addresses</h3>
                @forelse ($customer->addresses as $address)
                    <div class="panel__row" style="display:block;">
                        <strong>{{ $address->receiver_name }}</strong> {{ $address->is_default ? '(Default)' : '' }}<br>
                        <span style="color:var(--color-text-muted); font-size:13px;">{{ $address->phone_number }} &middot; {{ $address->address_line }}</span>
                    </div>
                @empty
                    <p class="panel__empty">No saved addresses.</p>
                @endforelse
            </div>
        </div>
    </div>
@endsection
