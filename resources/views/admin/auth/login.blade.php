@extends('layouts.auth')

@section('title', 'Admin Login')

@section('content')
    <div class="auth-panel auth-panel--brand">
        <img src="https://images.unsplash.com/photo-1517842645767-c639042777db?q=80&w=1000&auto=format&fit=crop" class="auth-cover" alt="Admin Workspace">
        <div class="auth-panel__overlay">
            <div class="navbar__logo"><span class="navbar__logo-badge">🛡️</span> SchoolStash Admin</div>
            <h2>Secure Access</h2>
            <p>Manage your school supplies inventory and operations securely.</p>
        </div>
    </div>

    <div class="auth-panel auth-panel--form">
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
