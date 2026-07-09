@extends('layouts.auth')

@section('title', 'Login')

@section('content')
    <div class="auth-panel auth-panel--brand">
        <h2>Welcome Back! 👋</h2>
        <p>We've missed you and your stash!</p>
        <div class="auth-panel__art">🐣📔✏️</div>
    </div>

    <div class="auth-panel auth-panel--form">
        <h1>Login to Your Account 🔑</h1>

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

            <button type="submit" class="btn btn--primary btn--block">Let's Go! 🚀</button>

            <div class="auth-panel__divider"><span>or login with</span></div>

            <div class="auth-panel__social">
                <button type="button" class="btn btn--outline btn--block">🔴 Google</button>
                <button type="button" class="btn btn--outline btn--block"> Apple</button>
            </div>

            <p class="auth-panel__switch">New here? <a href="{{ route('register') }}">Create an account 🌱</a></p>
        </form>
    </div>
@endsection
