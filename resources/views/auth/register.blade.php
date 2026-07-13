@extends('layouts.auth')

@section('title', 'Register')

@section('content')
    <div class="auth-panel auth-panel--brand">
        <img src="https://images.unsplash.com/photo-1503676260728-1c00da094a0b?q=80&w=1000&auto=format&fit=crop" class="auth-cover" alt="School Supplies">
        <div class="auth-panel__overlay">
            <div class="navbar__logo"><span class="navbar__logo-badge">✏️</span> SchoolStash</div>
            <h2>Create your account</h2>
            <p>Start your journey with the right school essentials.</p>
        </div>
    </div>

    <div class="auth-panel auth-panel--form">
        <h1>Create Your Account</h1>
        <p class="auth-panel__subtitle">Set up your profile to start stashing!</p>

        <form action="{{ route('register') }}" method="POST">
            @csrf

            <div class="form-field">
                <label>Full Name</label>
                <input type="text" name="name" placeholder="Enter your full name" value="{{ old('name') }}">
                @error('name') <p class="form-error">{{ $message }}</p> @enderror
            </div>

            <div class="form-field">
                <label>Email Address</label>
                <input type="email" name="email" placeholder="example@email.com" value="{{ old('email') }}">
                @error('email') <p class="form-error">{{ $message }}</p> @enderror
            </div>

            <div class="form-field">
                <label>Phone Number</label>
                <input type="text" name="phone" placeholder="09 XXXXXXXXX" value="{{ old('phone') }}">
                @error('phone') <p class="form-error">{{ $message }}</p> @enderror
            </div>

            <div class="form-row">
                <div class="form-field">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="••••••••">
                    @error('password') <p class="form-error">{{ $message }}</p> @enderror
                </div>
                <div class="form-field">
                    <label>Confirm Password</label>
                    <input type="password" name="password_confirmation" placeholder="••••••••">
                </div>
            </div>

            <button type="submit" class="btn btn--primary btn--block">Sign Up</button>

            <label class="checkbox checkbox--center">
                <input type="checkbox" name="terms">
                I agree to the <a href="#">Terms &amp; Conditions</a>
            </label>
            @error('terms') <p class="form-error form-error--center">{{ $message }}</p> @enderror

            <p class="auth-panel__switch">Already a member? <a href="{{ route('login') }}">Login here</a></p>
        </form>
    </div>
@endsection
