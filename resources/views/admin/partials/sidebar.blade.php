@php
    $staff = auth('staff')->user();
    $isAdmin = $staff?->role?->name === 'admin';
@endphp

<aside class="admin-sidebar">
    <div class="admin-sidebar__logo">
        <span class="navbar__logo-badge">✏️</span> SchoolStash
        <span class="admin-sidebar__tag">Admin</span>
    </div>

    <nav class="admin-sidebar__nav">
        <a href="{{ route('admin.dashboard') }}" class="@if(request()->routeIs('admin.dashboard')) admin-sidebar__link--active @endif admin-sidebar__link">
            <span>📊</span> Dashboard
        </a>

        <p class="admin-sidebar__heading">Catalog</p>
        <a href="{{ route('admin.banners.index') }}" class="@if(request()->routeIs('admin.banners.*')) admin-sidebar__link--active @endif admin-sidebar__link">
            <span>🖼️</span> Banners
        </a>
        <a href="{{ route('admin.categories.index') }}" class="@if(request()->routeIs('admin.categories.*')) admin-sidebar__link--active @endif admin-sidebar__link">
            <span>🗂️</span> Categories
        </a>
        <a href="{{ route('admin.types.index') }}" class="@if(request()->routeIs('admin.types.*')) admin-sidebar__link--active @endif admin-sidebar__link">
            <span>🏷️</span> Types
        </a>
        <a href="{{ route('admin.products.index') }}" class="@if(request()->routeIs('admin.products.*')) admin-sidebar__link--active @endif admin-sidebar__link">
            <span>📦</span> Products
        </a>

        <p class="admin-sidebar__heading">Sales</p>
        <a href="{{ route('admin.orders.index') }}" class="@if(request()->routeIs('admin.orders.*')) admin-sidebar__link--active @endif admin-sidebar__link">
            <span>🧾</span> Orders
        </a>
        <a href="{{ route('admin.customers.index') }}" class="@if(request()->routeIs('admin.customers.*')) admin-sidebar__link--active @endif admin-sidebar__link">
            <span>🧑‍🎓</span> Customers
        </a>

        @if ($isAdmin)
            <p class="admin-sidebar__heading">Administration</p>
            <a href="{{ route('admin.staff.index') }}" class="@if(request()->routeIs('admin.staff.*')) admin-sidebar__link--active @endif admin-sidebar__link">
                <span>🔐</span> Staff Accounts
            </a>
        @endif
    </nav>

    <form action="{{ route('admin.logout') }}" method="POST" class="admin-sidebar__logout">
        @csrf
        <button type="submit">🚪 Logout</button>
    </form>
</aside>
