<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'SlotNest Salon')</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}?v=2">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@500;700&family=Figtree:wght@400;600&display=swap">
    <link rel="stylesheet" href="{{ asset('css/salon.css') }}">
</head>

<body>
    <header class="container nav-bar">
        <a class="brand d-inline-flex align-items-center gap-2" href="{{ route('home') }}">
            <img src="{{ asset('favicon.svg') }}?v=2" alt="" width="34" height="34">
            SlotNest Salon
        </a>
        <nav>
            <a href="{{ route('home') }}" @class(['active' => request()->routeIs('home')])>Home</a>
            <a href="{{ route('services') }}" @class(['active' => request()->routeIs('services')])>Services</a>
            @auth
                @unless (auth()->user()->isAdmin())
                    <a href="{{ route('bookings') }}" @class(['active' => request()->routeIs('bookings')])>My Bookings</a>
                @endunless
                @if (auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" @class(['active' => request()->routeIs('admin.*')])>Admin</a>
                @endif
                <span class="hello">Hi, {{ auth()->user()->name }}</span>
                <form method="post" action="{{ route('logout') }}">@csrf<button class="link">Log out</button></form>
            @else
                <a href="{{ route('login') }}" @class(['active' => request()->routeIs('login')])>Log in</a>
                <a href="{{ route('register') }}" @class(['active' => request()->routeIs('register')])>Register</a>
            @endauth
        </nav>
    </header>
    <main>
        @yield('content')</main>
    <footer>
        <div class="container">
            <p class="brand">SlotNest Salon</p>
            <p>Pick a service, choose a time, and skip the waiting chair.</p>
        </div>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.14.5/dist/sweetalert2.all.min.js"></script>
    <script src="{{ asset('js/salon.js') }}"></script>
    @if (session('status'))
        <script>
            showStatus(@json(session('status')));
        </script>
    @endif
</body>

</html>
