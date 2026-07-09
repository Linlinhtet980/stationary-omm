<header class="admin-topbar">
    <button type="button" class="admin-topbar__menu-btn" id="sidebar-toggle" aria-label="Toggle menu">☰</button>

    <h1 class="admin-topbar__title">@yield('page-title', 'Dashboard')</h1>

    <div class="admin-topbar__user">
        <div class="admin-topbar__avatar">{{ strtoupper(substr(auth('staff')->user()->name, 0, 1)) }}</div>
        <div class="admin-topbar__user-info">
            <strong>{{ auth('staff')->user()->name }}</strong>
            <span>{{ ucfirst(auth('staff')->user()->role->name ?? 'Staff') }}</span>
        </div>
    </div>
</header>
