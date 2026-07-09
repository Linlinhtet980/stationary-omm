@extends('admin.layouts.app')

@section('title', 'Add Product')
@section('page-title', 'Add Product')

@section('content')
    <a href="{{ route('admin.products.index') }}" class="page-back">&larr; Back to Products</a>

    <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="admin-form-card">
        @include('admin.products._form')
    </form>
@endsection
