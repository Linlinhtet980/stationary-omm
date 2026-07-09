@extends('admin.layouts.app')

@section('title', 'Banners')
@section('page-title', 'Banner Sliders')

@section('content')
    <div class="admin-toolbar">
        <span>{{ $banners->total() }} banner(s)</span>
        <a href="{{ route('admin.banners.create') }}" class="btn btn--primary">+ Add Banner</a>
    </div>

    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Title</th>
                    <th>Order</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($banners as $banner)
                    <tr>
                        <td>
                            <div class="admin-table__thumb">
                                @if ($banner->image)
                                    <img src="{{ asset('storage/' . $banner->image) }}" alt="{{ $banner->title }}">
                                @else
                                    🖼️
                                @endif
                            </div>
                        </td>
                        <td>
                            <strong>{{ $banner->title }}</strong><br>
                            <span style="color:var(--color-text-muted); font-size:12px;">{{ $banner->subtitle }}</span>
                        </td>
                        <td>{{ $banner->sort_order }}</td>
                        <td><span class="badge badge--{{ $banner->status }}">{{ ucfirst($banner->status) }}</span></td>
                        <td>
                            <div class="table-actions">
                                <a href="{{ route('admin.banners.edit', $banner) }}" title="Edit">✏️</a>
                                <form action="{{ route('admin.banners.destroy', $banner) }}" method="POST" data-confirm="Delete this banner?">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="table-actions--danger" title="Delete">🗑</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="admin-table__empty">No banners yet. Add your first one! 🖼️</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination">{{ $banners->links() }}</div>
@endsection
