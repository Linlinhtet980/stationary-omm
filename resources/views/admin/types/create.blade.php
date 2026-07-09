@extends('admin.layouts.app')

@section('title', 'Add Type')
@section('page-title', 'Add Type')

@section('content')
    <a href="{{ route('admin.types.index') }}" class="page-back">&larr; Back to Types</a>

    <form action="{{ route('admin.types.store') }}" method="POST" class="admin-form-card">
        @include('admin.types._form')
    </form>
@endsection
