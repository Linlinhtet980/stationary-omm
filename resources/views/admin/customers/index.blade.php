@extends('admin.layouts.app')

@section('title', 'Customers')
@section('page-title', 'Customers')

@section('content')
    <div class="admin-toolbar">
        <form method="GET" action="{{ route('admin.customers.index') }}" class="admin-toolbar__search">
            <input type="text" name="q" placeholder="Search name or email..." value="{{ request('q') }}">
            <button type="submit" class="btn btn--outline btn--sm">Search</button>
        </form>
    </div>

    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Customer</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Orders</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($customers as $customer)
                    <tr>
                        <td>
                            <div class="admin-table__thumb">
                                @if ($customer->image)
                                    <img src="{{ asset('storage/' . $customer->image) }}" alt="{{ $customer->name }}">
                                @else
                                    👤
                                @endif
                            </div>
                        </td>
                        <td><strong>{{ $customer->name }}</strong></td>
                        <td>{{ $customer->email }}</td>
                        <td>{{ $customer->phone }}</td>
                        <td>{{ $customer->orders_count }}</td>
                        <td><span class="badge badge--{{ $customer->status }}">{{ ucfirst($customer->status) }}</span></td>
                        <td>
                            <div class="table-actions">
                                <a href="{{ route('admin.customers.show', $customer) }}" title="View">👁</a>
                                <form action="{{ route('admin.customers.toggle-status', $customer) }}" method="POST" data-confirm="{{ $customer->status === 'active' ? 'Deactivate' : 'Activate' }} this customer account?">
                                    @csrf @method('PATCH')
                                    <button type="submit" title="{{ $customer->status === 'active' ? 'Deactivate' : 'Activate' }}">
                                        {{ $customer->status === 'active' ? '⏸' : '▶️' }}
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="admin-table__empty">No customers found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination">{{ $customers->links() }}</div>
@endsection
