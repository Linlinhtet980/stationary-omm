@extends('admin.layouts.app')

@section('title', 'Categories')
@section('page-title', 'Categories')

@section('content')
    <div class="admin-toolbar">
        <span>{{ $categories->total() }} categor{{ $categories->total() === 1 ? 'y' : 'ies' }}</span>
        <a href="{{ route('admin.categories.create') }}" class="btn btn--primary">+ Add Category</a>
    </div>

    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Category</th>
                    <th>Types</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($categories as $category)
                    <tr>
                        <td>
                            <div class="admin-table__thumb">
                                @if ($category->image)
                                    <img src="{{ asset('storage/' . $category->image) }}" alt="{{ $category->name }}">
                                @else
                                    🖼️
                                @endif
                            </div>
                        </td>
                        <td>
                            <span style="font-size:18px; margin-right:8px;">{{ $category->icon }}</span>
                            <strong>{{ $category->name }}</strong>
                        </td>
                        <td>{{ $category->types_count }}</td>
                        <td><span class="badge badge--{{ $category->status }}">{{ ucfirst($category->status) }}</span></td>
                        <td>
                            <div class="table-actions">
                                <a href="{{ route('admin.categories.edit', $category) }}" title="Edit">✏️</a>
                                <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" data-confirm="Delete this category? This is only possible if it has no types.">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="table-actions--danger" title="Delete">🗑</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="admin-table__empty">No categories yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination">{{ $categories->links() }}</div>
@endsection
