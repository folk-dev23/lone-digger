<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Lone Digger' }}</title>
    @vite(['resources/scss/app.scss', 'resources/js/app.js'])
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark border-bottom sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('home') }}">Lone Digger</a>
        <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav"><span class="navbar-toggler-icon"></span></button>
        <div class="collapse navbar-collapse" id="nav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="{{ route('events.index') }}">Events</a></li>
                @auth
                    <li class="nav-item"><a class="nav-link" href="{{ auth()->user()->role === 'organizer' ? route('organizer.dashboard') : route('dashboard') }}">Dashboard</a></li>
                    @if(auth()->user()->role === 'admin')<li class="nav-item"><a class="nav-link" href="{{ route('admin.dashboard') }}">Admin</a></li>@endif
                @endauth
            </ul>
            <div class="d-flex gap-2">
                @guest
                    <a class="btn btn-outline-light btn-sm" href="{{ route('login') }}">Login</a>
                    <a class="btn btn-primary btn-sm" href="{{ route('register') }}">Register</a>
                @else
                    <a class="btn btn-outline-light btn-sm" href="{{ route('profile.edit') }}">Profile</a>
                    <form method="post" action="{{ route('logout') }}">@csrf<button class="btn btn-primary btn-sm">Logout</button></form>
                @endguest
            </div>
        </div>
    </div>
</nav>
@if(session('status'))<div class="container mt-3"><div class="alert alert-success">{{ session('status') }}</div></div>@endif
<main>@yield('content')</main>
<footer class="border-top py-4 mt-5">
    <div class="container d-flex flex-wrap justify-content-between gap-3">
        <span class="fw-semibold">Lone Digger</span>
        <span class="ld-muted">Dark ticketing for events, clubs, concerts, and parties.</span>
    </div>
</footer>
</body>
</html>
