@extends('admin.layouts.app')

@section('title', 'Add Category')
@section('page-title', 'Add Category')

@section('content')
    <a href="{{ route('admin.categories.index') }}" class="page-back">&larr; Back to Categories</a>

    <form action="{{ route('admin.categories.store') }}" method="POST" enctype="multipart/form-data" class="admin-form-card">
        @include('admin.categories._form')
    </form>
@endsection
