@extends('admin.layouts.app')

@section('title', 'Products')
@section('page-title', 'Products')

@section('content')
    <div class="admin-toolbar">
        <form method="GET" action="{{ route('admin.products.index') }}" class="admin-toolbar__search">
            <input type="text" name="q" placeholder="Search products..." value="{{ request('q') }}">
            <select name="status" data-auto-submit>
                <option value="">All Statuses</option>
                <option value="active" @selected(request('status') === 'active')>Active</option>
                <option value="inactive" @selected(request('status') === 'inactive')>Inactive</option>
            </select>
            <button type="submit" class="btn btn--outline btn--sm">Search</button>
        </form>
        <a href="{{ route('admin.products.create') }}" class="btn btn--primary">+ Add Product</a>
    </div>

    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Type</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($items as $item)
                    <tr>
                        <td style="display:flex; align-items:center; gap:10px;">
                            <div class="admin-table__thumb">
                                @if ($item->image)
                                    <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->name }}">
                                @else
                                    📦
                                @endif
                            </div>
                            <strong>{{ $item->name }}</strong>
                        </td>
                        <td>{{ $item->type->category->name }} &rsaquo; {{ $item->type->name }}</td>
                        <td>MMK {{ number_format($item->price, 0) }}</td>
                        <td>
                            {{ $item->stock_quantity }}
                            @if ($item->stock_quantity <= 10)
                                <span class="badge badge--inactive">Low</span>
                            @endif
                        </td>
                        <td><span class="badge badge--{{ $item->status }}">{{ ucfirst($item->status) }}</span></td>
                        <td>
                            <div class="table-actions">
                                <a href="{{ route('admin.products.edit', $item) }}" title="Edit">✏️</a>
                                <form action="{{ route('admin.products.toggle-status', $item) }}" method="POST">
                                    @csrf @method('PATCH')
                                    <button type="submit" title="{{ $item->status === 'active' ? 'Deactivate' : 'Activate' }}">
                                        {{ $item->status === 'active' ? '⏸' : '▶️' }}
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="admin-table__empty">No products found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination">{{ $items->links() }}</div>
@endsection
