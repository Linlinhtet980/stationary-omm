@extends('admin.layouts.app')

@section('title', 'Edit Banner')
@section('page-title', 'Edit Banner')

@section('content')
    <a href="{{ route('admin.banners.index') }}" class="page-back">&larr; Back to Banners</a>

    <form action="{{ route('admin.banners.update', $banner) }}" method="POST" enctype="multipart/form-data" class="admin-form-card">
        @method('PUT')
        @include('admin.banners._form')
    </form>
@endsection
