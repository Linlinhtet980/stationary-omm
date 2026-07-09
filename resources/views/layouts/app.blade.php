<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SchoolStash') | SchoolStash</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@500;600;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    @yield('styles')
</head>
<body class="@yield('body-class')">

    @include('partials.navbar')

    @if (session('success'))
        <div class="flash flash--success" data-autodismiss>{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="flash flash--error" data-autodismiss>{{ session('error') }}</div>
    @endif

    <main>
        @yield('content')
    </main>

    @include('partials.footer')

    <div class="overlay" id="overlay"></div>
    <aside class="cart-drawer" id="cart-drawer">
        @include('partials.cart-drawer')
    </aside>

    <script src="{{ asset('js/app.js') }}"></script>
    @yield('scripts')
</body>
</html>
