@extends('layouts.auth')

@section('title', 'Admin Login')

@section('content')
    <div class="auth-panel auth-panel--form auth-panel--center">
        <h1>Admin Portal 🔐</h1>
        <p class="auth-panel__subtitle">Sign in to manage SchoolStash</p>

        <form action="{{ route('admin.login') }}" method="POST">
            @csrf

            <div class="form-field">
                <label>Email Address</label>
                <input type="email" name="email" placeholder="admin@schoolstash.test" value="{{ old('email') }}" autofocus>
                @error('email') <p class="form-error">{{ $message }}</p> @enderror
            </div>

            <div class="form-field">
                <label>Password</label>
                <input type="password" name="password" placeholder="••••••••">
            </div>

            <label class="checkbox">
                <input type="checkbox" name="remember" value="1">
                Remember me
            </label>

            <button type="submit" class="btn btn--primary btn--block">Login 🔑</button>

            <p class="auth-panel__switch">Staff accounts are created by an administrator — there's no self sign-up here.</p>
        </form>
    </div>
@endsection
