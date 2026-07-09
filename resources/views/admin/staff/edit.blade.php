@extends('admin.layouts.app')

@section('title', 'Edit Staff')
@section('page-title', 'Edit Staff Account')

@section('content')
    <a href="{{ route('admin.staff.index') }}" class="page-back">&larr; Back to Staff</a>

    <form action="{{ route('admin.staff.update', $staff) }}" method="POST" class="admin-form-card">
        @method('PUT')
        @include('admin.staff._form')
    </form>
@endsection
