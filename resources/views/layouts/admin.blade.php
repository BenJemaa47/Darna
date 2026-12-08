<!doctype html>
<html lang="{{ str_replace('_','-',app()->getLocale()) }}">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title','Admin') — Darna</title>
    <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>:root{--ink:#1d302d;--green:#31574b;--green-dark:#233f37;--gold:#c8a86b;--cream:#f6f5f0;--line:#e8e7df}.serif{font-family:'Playfair Display',Georgia,serif}.section-kicker{color:var(--green);font-size:.7rem;font-weight:700;letter-spacing:.15em;text-transform:uppercase}.admin-shell{min-height:100vh;background:var(--cream);font-family:'DM Sans',sans-serif;color:var(--ink)}.admin-sidebar{position:fixed;inset:0 auto 0 0;width:240px;background:var(--green-dark);color:white;z-index:1030}.admin-sidebar a{color:rgba(255,255,255,.78)}.admin-sidebar a:hover,.admin-sidebar a.active{color:white;background:rgba(255,255,255,.09)}.admin-topbar{height:68px;background:white;border-bottom:1px solid var(--line)}.admin-main{margin-left:240px}.admin-content{padding:2rem}.dashboard-card{border:1px solid var(--line);border-radius:5px;background:white}.text-link{color:var(--green);font-weight:700}.btn-darna{--bs-btn-color:white;--bs-btn-bg:var(--green);--bs-btn-border-color:var(--green);border-radius:3px}.admin-brand{border-bottom:1px solid rgba(255,255,255,.12)}.sidebar-link{display:block;padding:.75rem 1rem;border-radius:3px;text-decoration:none}@media(max-width:991.98px){.admin-sidebar{width:74px}.admin-sidebar .sidebar-label,.admin-sidebar .brand-name{display:none}.admin-main{margin-left:74px}.sidebar-link{text-align:center}.admin-content{padding:1rem}}
    </style>
</head>
<body class="admin-shell">
<aside class="admin-sidebar">
    <div class="admin-brand px-3 py-3"><a class="navbar-brand text-white fw-bold" href="{{ route('admin.dashboard') }}">د <span class="brand-name">DARNA</span></a></div>
    <nav class="p-2">
        <a class="sidebar-link active mb-1" href="{{ route('admin.dashboard') }}"><span aria-hidden="true">▦</span> <span class="sidebar-label">Overview</span></a>
        <a class="sidebar-link mb-1" href="{{ route('admin.users.index') }}"><span aria-hidden="true">♙</span> <span class="sidebar-label">Users</span></a>
        <a class="sidebar-link mb-1" href="{{ route('properties.index') }}"><span aria-hidden="true">⌂</span> <span class="sidebar-label">Properties</span></a>
        <a class="sidebar-link mb-1" href="{{ route('visits.index') }}"><span aria-hidden="true">◷</span> <span class="sidebar-label">Visits</span></a>
        <a class="sidebar-link mb-1" href="{{ route('contracts.index') }}"><span aria-hidden="true">▤</span> <span class="sidebar-label">Contracts</span></a>
    </nav>
</aside>
<div class="admin-main">
    <header class="admin-topbar d-flex align-items-center justify-content-end px-3 px-lg-4">
        <a class="text-link small me-3 d-none d-md-inline" href="{{ route('properties.index') }}">View public site</a>
        <span class="text-muted small me-3">{{ auth()->user()->name }}</span>
        <div class="dropdown me-2">
            <button class="btn btn-outline-secondary position-relative btn-sm" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Notifications">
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
                    </a>
                @empty
                    <p class="text-muted text-center small py-3 mb-0">No notifications yet.</p>
                @endforelse
            </div>
        </div>
        <form method="POST" action="{{ route('logout') }}">@csrf<button class="btn btn-outline-secondary btn-sm">Sign out</button></form>
    </header>
    <main class="admin-content">
        @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
        @yield('content')
    </main>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
@stack('scripts')
</body>
</html>
