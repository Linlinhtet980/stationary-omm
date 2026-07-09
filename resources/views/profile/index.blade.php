@extends('layouts.app')

@section('title', 'My Profile')

@section('content')
    <div class="account-layout">
        @include('partials.account-sidebar')

        <div class="account-main">
            <h1>My Profile 👤</h1>

            <div class="profile-card">
                <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" class="profile-card__form">
                    @csrf
                    @method('PATCH')

                    <div class="profile-card__avatar">
                        @if ($customer->image)
                            <img src="{{ asset('storage/' . $customer->image) }}" alt="{{ $customer->name }}">
                        @else
                            <div class="profile-card__avatar-fallback">{{ strtoupper(substr($customer->name, 0, 1)) }}</div>
                        @endif
                        <label class="profile-card__change-photo">
                            <span id="photo-label-text">Change Photo 📷</span>
                            <input type="file" name="image" id="photo-input" accept="image/png,image/jpeg" hidden>
                        </label>
                    </div>

                    <script>
                        document.getElementById('photo-input').addEventListener('change', function(e) {
                            if (e.target.files.length > 0) {
                                document.getElementById('photo-label-text').innerHTML = 'Photo Selected ✅<br><small>Click Save Changes 💾</small>';
                            }
                        });
                    </script>

                    <div class="profile-card__fields">
                        <div class="form-field">
                            <label>Full Name</label>
                            <input type="text" name="name" value="{{ old('name', $customer->name) }}">
                        </div>
                        <div class="form-field">
                            <label>Email Address</label>
                            <input type="email" name="email" value="{{ old('email', $customer->email) }}">
                        </div>
                        <div class="form-field">
                            <label>Phone Number</label>
                            <input type="text" name="phone" value="{{ old('phone', $customer->phone) }}">
                        </div>
                        <button type="submit" class="btn btn--primary">Save Changes 💾</button>
                    </div>
                </form>
            </div>

            <h2 class="account-section-title" id="addresses">Saved Addresses 📍</h2>
            <div class="address-grid">
                @foreach ($addresses as $address)
                    <details class="address-tile" id="address-{{ $address->id }}">
                        <summary class="address-tile__summary">
                            <span class="address-tile__name">🏠 {{ $address->receiver_name }} @if($address->is_default)<span class="badge badge--default">DEFAULT</span>@endif</span>
                            <span>{{ $address->phone_number }}</span>
                            <span class="address-tile__line">{{ $address->address_line }}</span>
                        </summary>

                        <form action="{{ route('addresses.update', $address) }}" method="POST" class="address-tile__add-form">
                            @csrf @method('PATCH')
                            <input type="text" name="receiver_name" value="{{ $address->receiver_name }}" required>
                            <input type="text" name="phone_number" value="{{ $address->phone_number }}" required>
                            <textarea name="address_line" required>{{ $address->address_line }}</textarea>
                            <label class="checkbox"><input type="checkbox" name="is_default" value="1" @checked($address->is_default)> Set as default</label>
                            <button type="submit" class="btn btn--primary btn--sm">Save Changes</button>
                        </form>

                        <form action="{{ route('addresses.destroy', $address) }}" method="POST" onsubmit="return confirm('Remove this address?')" class="address-tile__delete-form">
                            @csrf @method('DELETE')
                            <button type="submit" class="address-tile__delete">Delete this address</button>
                        </form>
                    </details>
                @endforeach

                <details class="address-tile address-tile--add">
                    <summary>+ Add New Address</summary>
                    <form action="{{ route('addresses.store') }}" method="POST" class="address-tile__add-form">
                        @csrf
                        <input type="text" name="receiver_name" placeholder="Receiver Name" required>
                        <input type="text" name="phone_number" placeholder="Phone Number" required>
                        <textarea name="address_line" placeholder="Address" required></textarea>
                        <label class="checkbox"><input type="checkbox" name="is_default" value="1"> Set as default</label>
                        <button type="submit" class="btn btn--primary btn--sm">Save Address</button>
                    </form>
                </details>
            </div>

            <div class="security-card" id="security">
                <h2 class="account-section-title">Security &amp; Password 🔒</h2>
                <form action="{{ route('profile.password') }}" method="POST" class="security-card__form">
                    @csrf @method('PATCH')

                    <div class="form-field">
                        <label>Current Password</label>
                        <input type="password" name="current_password" placeholder="••••••••">
                        @error('current_password') <p class="form-error">{{ $message }}</p> @enderror
                    </div>
                    <div class="form-field">
                        <label>New Password</label>
                        <input type="password" name="password" placeholder="Min. 8 characters">
                        @error('password') <p class="form-error">{{ $message }}</p> @enderror
                    </div>
                    <div class="form-field">
                        <label>Confirm New Password</label>
                        <input type="password" name="password_confirmation" placeholder="Confirm your new password">
                    </div>
                    <button type="submit" class="btn btn--primary">Update Password 🔑</button>
                </form>
            </div>
        </div>
    </div>
@endsection
