<header class="navbar">
    <div class="navbar__inner">
        <a href="{{ route('home') }}" class="navbar__logo">
            <span class="navbar__logo-badge">✏️</span> SchoolStash
        </a>

        <div class="navbar__menu" id="navbar-menu">
            <nav class="navbar__links">
                <a href="{{ route('products.index') }}">Shop</a>
                <a href="{{ route('products.index', ['sort' => 'newest']) }}">New Arrivals</a>
                <a href="{{ route('about') }}">About Us</a>
            </nav>

            <form action="{{ route('products.index') }}" method="GET" class="navbar__search">
                <input type="text" name="q" placeholder="Find cute notebooks, pens..." value="{{ request('q') }}">
                <button type="submit" aria-label="Search">🔍</button>
            </form>

            <div class="navbar__auth mobile-auth">
                @auth('customer')
                    <a href="{{ route('profile.index') }}" class="btn btn--outline btn--block">My Profile</a>
                @else
                    <a href="{{ route('login') }}" class="btn btn--ghost btn--block">Login</a>
                    <a href="{{ route('register') }}" class="btn btn--primary btn--block">Sign Up</a>
                @endauth
            </div>
        </div>

        <div class="navbar__actions">
            <button type="button" class="navbar__cart-btn" id="cart-toggle" aria-label="Open cart">
                🛒
                @if ($cart->count() > 0)
                    <span class="navbar__cart-count">{{ $cart->count() }}</span>
                @endif
            </button>

            <button type="button" class="navbar__mobile-toggle" id="mobile-menu-toggle" aria-label="Toggle menu">☰</button>

            <div class="navbar__auth desktop-auth">
                @auth('customer')
                    <div class="navbar__user">
                        <a href="{{ route('profile.index') }}" class="navbar__avatar">
                            @if (Auth::guard('customer')->user()->image)
                                <img src="{{ asset('storage/' . Auth::guard('customer')->user()->image) }}" alt="Avatar">
                            @else
                                {{ strtoupper(substr(Auth::guard('customer')->user()->name, 0, 1)) }}
                            @endif
                        </a>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="btn btn--ghost btn--sm">Login</a>
                    <a href="{{ route('register') }}" class="btn btn--primary btn--sm">Sign Up</a>
                @endauth
            </div>
        </div>
    </div>
</header>
