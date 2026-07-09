@extends('admin.layouts.app')

@section('title', 'Add Staff')
@section('page-title', 'Add Staff Account')

@section('content')
    <a href="{{ route('admin.staff.index') }}" class="page-back">&larr; Back to Staff</a>

    <form action="{{ route('admin.staff.store') }}" method="POST" class="admin-form-card">
        @include('admin.staff._form')
    </form>
@endsection
