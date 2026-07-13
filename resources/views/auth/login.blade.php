@extends('layouts.auth')

@section('title', 'Login')

@section('content')
    <div class="auth-panel auth-panel--brand">
        <img src="https://images.unsplash.com/photo-1497633762265-9d179a990aa6?q=80&w=1000&auto=format&fit=crop" class="auth-cover" alt="School Supplies">
        <div class="auth-panel__overlay">
            <div class="navbar__logo"><span class="navbar__logo-badge">✏️</span> SchoolStash</div>
            <h2>Welcome Back</h2>
            <p>Sign in to continue your school supplies journey.</p>
        </div>
    </div>

    <div class="auth-panel auth-panel--form">
        <h1>Login to Your Account</h1>

        <form action="{{ route('login') }}" method="POST">
            @csrf

            <div class="form-field">
                <label>Email Address</label>
                <input type="email" name="email" placeholder="name@example.com" value="{{ old('email') }}">
                @error('email') <p class="form-error">{{ $message }}</p> @enderror
            </div>

            <div class="form-field">
                <div class="form-field__row">
                    <label>Password</label>
                    <a href="#" class="form-field__forgot">Forgot password?</a>
                </div>
                <input type="password" name="password" placeholder="••••••••">
            </div>

            <button type="submit" class="btn btn--primary btn--block">Login</button>

            <p class="auth-panel__switch">New here? <a href="{{ route('register') }}">Create an account</a></p>
        </form>
    </div>
@endsection
