@php($customer = Auth::guard('customer')->user())

<aside class="account-sidebar">
    <div class="account-sidebar__user">
        <div class="account-sidebar__avatar">
            @if ($customer->image)
                <img src="{{ asset('storage/' . $customer->image) }}" alt="{{ $customer->name }}">
            @else
                {{ strtoupper(substr($customer->name, 0, 1)) }}
            @endif
        </div>
        <p>{{ $customer->name }}</p>
        <span>{{ $customer->email }}</span>
    </div>

    <nav class="account-sidebar__nav">
        <a href="{{ route('profile.index') }}" class="@if(request()->routeIs('profile.index')) account-sidebar__link--active @endif">👤 My Profile</a>
        <a href="{{ route('orders.index') }}" class="@if(request()->routeIs('orders.*')) account-sidebar__link--active @endif">📦 My Orders</a>
        <a href="{{ route('profile.index') }}#addresses">📍 My Addresses</a>
        <a href="{{ route('profile.index') }}#security">🔒 Security</a>
    </nav>

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit" class="account-sidebar__logout">⎋ Logout</button>
    </form>

    <div class="account-sidebar__art">✏️📔✂️</div>
</aside>
