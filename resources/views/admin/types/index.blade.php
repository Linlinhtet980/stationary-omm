@extends('admin.layouts.app')

@section('title', 'Types')
@section('page-title', 'Product Types')

@section('content')
    <div class="admin-toolbar">
        <span>{{ $types->total() }} type(s)</span>
        <a href="{{ route('admin.types.create') }}" class="btn btn--primary">+ Add Type</a>
    </div>

    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Type</th>
                    <th>Category</th>
                    <th>Products</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($types as $type)
                    <tr>
                        <td><strong>{{ $type->name }}</strong></td>
                        <td>{{ $type->category->name }}</td>
                        <td>{{ $type->items_count }}</td>
                        <td><span class="badge badge--{{ $type->status }}">{{ ucfirst($type->status) }}</span></td>
                        <td>
                            <div class="table-actions">
                                <a href="{{ route('admin.types.edit', $type) }}" title="Edit">✏️</a>
                                <form action="{{ route('admin.types.destroy', $type) }}" method="POST" data-confirm="Delete this type? This is only possible if it has no products.">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="table-actions--danger" title="Delete">🗑</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="admin-table__empty">No types yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination">{{ $types->links() }}</div>
@endsection
