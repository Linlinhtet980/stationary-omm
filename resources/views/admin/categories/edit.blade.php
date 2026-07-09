@extends('admin.layouts.app')

@section('title', 'Edit Category')
@section('page-title', 'Edit Category')

@section('content')
    <a href="{{ route('admin.categories.index') }}" class="page-back">&larr; Back to Categories</a>

    <form action="{{ route('admin.categories.update', $category) }}" method="POST" enctype="multipart/form-data" class="admin-form-card">
        @method('PUT')
        @include('admin.categories._form')
    </form>
@endsection
