@extends('admin.layouts.app')

@section('title', 'Staff Accounts')
@section('page-title', 'Staff Accounts')

@section('content')
    <div class="admin-toolbar">
        <span>{{ $staff->total() }} staff account(s)</span>
        <a href="{{ route('admin.staff.create') }}" class="btn btn--primary">+ Add Staff</a>
    </div>

    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($staff as $member)
                    <tr>
                        <td><strong>{{ $member->name }}</strong></td>
                        <td>{{ $member->email }}</td>
                        <td><span class="badge badge--active">{{ ucfirst($member->role->name ?? 'staff') }}</span></td>
                        <td><span class="badge badge--{{ $member->status }}">{{ ucfirst($member->status) }}</span></td>
                        <td>
                            <div class="table-actions">
                                <a href="{{ route('admin.staff.edit', $member) }}" title="Edit">✏️</a>
                                @if ($member->id !== auth('staff')->id())
                                    <form action="{{ route('admin.staff.destroy', $member) }}" method="POST" data-confirm="Remove this staff account?">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="table-actions--danger" title="Delete">🗑</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="admin-table__empty">No staff accounts yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination">{{ $staff->links() }}</div>
@endsection
