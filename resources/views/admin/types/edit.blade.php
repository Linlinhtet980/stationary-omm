@extends('admin.layouts.app')

@section('title', 'Edit Type')
@section('page-title', 'Edit Type')

@section('content')
    <a href="{{ route('admin.types.index') }}" class="page-back">&larr; Back to Types</a>

    <form action="{{ route('admin.types.update', $type) }}" method="POST" class="admin-form-card">
        @method('PUT')
        @include('admin.types._form')
    </form>
@endsection
