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
        body{font-family:'DM Sans',sans-serif;color:var(--ink);background:var(--cream)}a{color:inherit;text-decoration:none}.serif{font-family:'Playfair Display',Georgia,serif}.section-kicker{color:var(--green);font-size:.7rem;font-weight:700;letter-spacing:.17em;text-transform:uppercase}.navbar-brand{color:var(--ink);font-size:1.15rem;font-weight:700;letter-spacing:.15em}.brand-mark{display:inline-grid;place-items:center;width:35px;height:35px;margin-right:.55rem;border:1px solid var(--gold);border-radius:50%;color:var(--green);font-family:Georgia,serif;font-size:1.15rem}.nav-link{color:#59645f}.btn-darna{--bs-btn-color:#fff;--bs-btn-bg:var(--green);--bs-btn-border-color:var(--green);--bs-btn-hover-bg:var(--green-dark);--bs-btn-hover-border-color:var(--green-dark);border-radius:3px;padding:.75rem 1.25rem;font-weight:600}.text-link{color:var(--green);font-weight:700}.min-vh-75{min-height:75vh}.dashboard-card{border:1px solid var(--line);border-radius:4px;background:#fff}.table{vertical-align:middle}
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg bg-white border-bottom py-3">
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
                @endguest
                @auth
                    <a class="nav-link" href="{{ route('properties.index') }}">Properties</a>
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
                    <div class="dropdown">
                        <button class="btn btn-outline-secondary position-relative" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Notifications">
                            <span aria-hidden="true">🔔</span>
                            @if(auth()->user()->unreadNotifications()->count() > 0)
                                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">{{ auth()->user()->unreadNotifications()->count() }}</span>
                            @endif
                        </button>
                        <div class="dropdown-menu dropdown-menu-end p-2 shadow" style="width:min(320px, calc(100vw - 2rem));">
                            <div class="d-flex justify-content-between align-items-center px-2 pb-2"><strong>Notifications</strong><a class="text-link small" href="{{ route('notifications.index') }}">View all</a></div>
                            @forelse(auth()->user()->notifications()->latest()->take(5)->get() as $notification)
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
<main class="container py-5">
    @if(session('success'))<div class="alert alert-success" role="alert">{{ session('success') }}</div>@endif
    @if(session('error'))<div class="alert alert-danger" role="alert">{{ session('error') }}</div>@endif
    @yield('content')
</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
@stack('scripts')
</body>
</html>
