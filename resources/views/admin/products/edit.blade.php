@extends('admin.layouts.app')

@section('title', 'Edit Product')
@section('page-title', 'Edit Product')

@section('content')
    <a href="{{ route('admin.products.index') }}" class="page-back">&larr; Back to Products</a>

    <form action="{{ route('admin.products.update', $item) }}" method="POST" enctype="multipart/form-data" class="admin-form-card">
        @method('PUT')
        @include('admin.products._form')
    </form>
@endsection
