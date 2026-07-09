@extends('admin.layouts.app')

@section('title', 'Add Banner')
@section('page-title', 'Add Banner')

@section('content')
    <a href="{{ route('admin.banners.index') }}" class="page-back">&larr; Back to Banners</a>

    <form action="{{ route('admin.banners.store') }}" method="POST" enctype="multipart/form-data" class="admin-form-card">
        @include('admin.banners._form')
    </form>
@endsection
