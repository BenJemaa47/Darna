<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Darna') — Darna</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root{--ink:#1d302d;--muted:#78827c;--green:#31574b;--green-dark:#233f37;--gold:#c8a86b;--cream:#f6f5f0;--line:#e8e7df}
        .announcement{background:var(--green-dark);color:#eef0e9;font-size:.75rem;letter-spacing:.04em}.announcement a{color:#e1c98f}.footer{background:#192d29;color:#f4f3ed}.footer a{color:rgba(244,243,237,.72)}.footer a:hover{color:#e1c98f}.footer-muted{color:rgba(244,243,237,.58);font-size:.82rem;line-height:1.8}.footer-heading{margin-bottom:1rem;color:#e1c98f;font-size:.7rem;font-weight:700;letter-spacing:.14em;text-transform:uppercase}.footer-links{display:grid;gap:.7rem;font-size:.82rem}.footer-bottom{border-top:1px solid rgba(255,255,255,.13);color:rgba(244,243,237,.52);font-size:.72rem}
        body{font-family:'DM Sans',sans-serif;color:var(--ink);background:var(--cream)}a{color:inherit;text-decoration:none}.serif{font-family:'Playfair Display',Georgia,serif}.section-kicker{color:var(--green);font-size:.7rem;font-weight:700;letter-spacing:.17em;text-transform:uppercase}.navbar-brand{color:var(--ink);font-size:1.15rem;font-weight:700;letter-spacing:.15em}.brand-mark{display:inline-grid;place-items:center;width:35px;height:35px;margin-right:.55rem;border:1px solid var(--gold);border-radius:50%;color:var(--green);font-family:Georgia,serif;font-size:1.15rem}.nav-link{color:#59645f}.btn-darna{--bs-btn-color:#fff;--bs-btn-bg:var(--green);--bs-btn-border-color:var(--green);--bs-btn-hover-bg:var(--green-dark);--bs-btn-hover-border-color:var(--green-dark);border-radius:3px;padding:.75rem 1.25rem;font-weight:600}.text-link{color:var(--green);font-weight:700}.min-vh-75{min-height:75vh}.dashboard-card{border:1px solid var(--line);border-radius:4px;background:#fff}.table{vertical-align:middle}
    </style>
    @stack('styles')
</head>
<body>
<div class="announcement py-2 text-center">A better way to find home in Morocco <span class="mx-2">·</span> <a href="{{ route('home') }}#properties">Explore our latest listings</a></div>
<nav class="navbar navbar-expand-lg sticky-top bg-white border-bottom py-3" aria-label="Main navigation">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="{{ route('home') }}"><span class="brand-mark">د</span>DARNA</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavigation" aria-controls="mainNavigation" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNavigation">
            <div class="navbar-nav mx-lg-auto align-items-lg-center gap-lg-2">
                @guest
                    <a class="nav-link" href="{{ route('home') }}">Home</a>
                    <a class="nav-link" href="{{ route('properties.index') }}">Properties</a>
                    <a class="nav-link" href="{{ route('properties.map') }}">Map</a>
                @endguest
                @auth
                    <a class="nav-link" href="{{ route('properties.index') }}">Properties</a>
                    <a class="nav-link" href="{{ route('properties.map') }}">Map</a>
                    <a class="nav-link" href="{{ route('dashboard') }}">Dashboard</a>
                    @if(auth()->user()->role === 'client')
                        <a class="nav-link" href="{{ route('visits.index') }}">Visits</a>
                        <a class="nav-link" href="{{ route('contracts.index') }}">Contracts</a>
                    @elseif(auth()->user()->role === 'owner')
                        <a class="nav-link" href="{{ route('visits.index') }}">Visits</a>
                        <a class="nav-link" href="{{ route('contracts.index') }}">Contracts</a>
                        @can('create', App\Models\Property::class)
                            <a class="nav-link" href="{{ route('properties.create') }}">Add property</a>
                        @endcan
                    @elseif(auth()->user()->role === 'admin')
                        <a class="nav-link" href="{{ route('admin.users.index') }}">Users</a>
                        <a class="nav-link" href="{{ route('visits.index') }}">Visits</a>
                        <a class="nav-link" href="{{ route('contracts.index') }}">Contracts</a>
                    @endif
                @endauth
            </div>

            <div class="d-flex align-items-center gap-2 mt-3 mt-lg-0">
                @auth
                    @php
                        $unreadNotificationCount = auth()->user()->unreadNotifications()->count();
                        $recentNotifications = auth()->user()->notifications()->latest()->take(5)->get();
                    @endphp
                    <div class="dropdown">
                        <button class="btn btn-outline-secondary position-relative" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Notifications">
                            <span aria-hidden="true">🔔</span>
                            @if($unreadNotificationCount > 0)
                                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">{{ $unreadNotificationCount }}</span>
                            @endif
                        </button>
                        <div class="dropdown-menu dropdown-menu-end p-2 shadow" style="width:min(320px, calc(100vw - 2rem));">
                            <div class="d-flex justify-content-between align-items-center px-2 pb-2"><strong>Notifications</strong><a class="text-link small" href="{{ route('notifications.index') }}">View all</a></div>
                            @forelse($recentNotifications as $notification)
                                <a class="dropdown-item rounded py-2 {{ $notification->unread() ? 'bg-light' : '' }}" href="{{ route('notifications.open', $notification) }}">
                                    <strong class="d-block">{{ $notification->data['title'] ?? 'Notification' }}</strong>
                                    <span class="d-block small text-muted">{{ $notification->data['message'] ?? '' }}</span>
                                    <span class="d-block small text-muted mt-1">{{ $notification->created_at->diffForHumans() }}</span>
                                </a>
                            @empty
                                <p class="text-muted text-center small py-3 mb-0">No notifications yet.</p>
                            @endforelse
                        </div>
                    </div>
                    <span class="small text-muted d-none d-xl-inline">{{ auth()->user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}">@csrf<button class="btn btn-darna btn-sm">Sign out</button></form>
                @else
                    <a class="nav-link" href="{{ route('login') }}">Sign in</a>
                    <a class="btn btn-darna btn-sm" href="{{ route('register') }}">Create account</a>
                @endauth
            </div>
        </div>
    </div>
</nav>
@hasSection('body')
    @if(session('success'))<div class="container mt-3"><div class="alert alert-success" role="alert">{{ session('success') }}</div></div>@endif
    @if(session('error'))<div class="container mt-3"><div class="alert alert-danger" role="alert">{{ session('error') }}</div></div>@endif
    @yield('body')
@else
<main class="container py-5">
    @if(session('success'))<div class="alert alert-success" role="alert">{{ session('success') }}</div>@endif
    @if(session('error'))<div class="alert alert-danger" role="alert">{{ session('error') }}</div>@endif
    @yield('content')
</main>
@endif
<footer class="footer pt-5">
    <div class="container">
        <div class="row g-4 pb-5">
            <div class="col-lg-5 pe-lg-5">
                <a class="navbar-brand d-inline-flex align-items-center text-white mb-3" href="{{ route('home') }}"><span class="brand-mark text-white">د</span> DARNA</a>
                <p class="footer-muted mb-0">Thoughtful homes, local knowledge, and a warm welcome. We're here to help you find your place in Morocco.</p>
            </div>
            <div class="col-6 col-lg-2"><h2 class="footer-heading">Explore</h2><div class="footer-links"><a href="{{ route('properties.index') }}">Properties</a><a href="{{ route('home') }}#neighborhoods">Neighborhoods</a><a href="{{ route('home') }}#about">Our story</a></div></div>
            <div class="col-6 col-lg-2"><h2 class="footer-heading">Find us</h2><div class="footer-links"><a href="mailto:hello@darna.ma">hello@darna.ma</a><a href="tel:+212520000000">+212 520 00 00 00</a><span class="footer-muted">Marrakech · Casablanca · Rabat</span></div></div>
            <div class="col-lg-3"><h2 class="footer-heading">Come say hello</h2><p class="footer-muted mb-0">We'd love to hear what you're looking for. Our local advisors are just a message away.</p></div>
        </div>
        <div class="footer-bottom d-flex flex-column flex-sm-row justify-content-between gap-2 py-3"><span>© {{ date('Y') }} Darna Realty. Made with care in Morocco.</span><span>Every good story begins at home.</span></div>
    </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
@stack('scripts')
</body>
</html>
