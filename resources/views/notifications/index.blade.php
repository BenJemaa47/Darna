@extends('layouts.app')
@section('title', 'Notifications')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div><p class="section-kicker mb-1">Updates</p><h1 class="serif mb-0">Notifications</h1></div>
    @if(auth()->user()->unreadNotifications()->exists())
        <form method="POST" action="{{ route('notifications.read-all') }}">@csrf @method('PATCH')<button class="btn btn-darna">Mark all as read</button></form>
    @endif
</div>

<div class="dashboard-card p-3 p-md-4">
    @forelse($notifications as $notification)
        @php $data = $notification->data; @endphp
        <article class="border-bottom py-3 {{ $notification->unread() ? 'px-3 bg-light rounded mb-2 border' : '' }}">
            <div class="d-flex flex-column flex-md-row justify-content-between gap-3">
                <div>
                    <div class="d-flex align-items-center gap-2"><h2 class="serif fs-5 mb-1">{{ $data['title'] ?? 'Notification' }}</h2>@if($notification->unread())<span class="badge text-bg-success">Unread</span>@endif</div>
                    <p class="text-muted mb-1">{{ $data['message'] ?? '' }}</p>
                    <span class="small text-muted">{{ $notification->created_at->format('d/m/Y H:i') }} · {{ $notification->created_at->diffForHumans() }}</span>
                </div>
                <div class="d-flex flex-wrap gap-2 align-content-start">
                    @if(! empty($data['url']))<a class="btn btn-darna btn-sm" href="{{ route('notifications.open', $notification) }}">Open</a>@endif
                    @if($notification->unread())<form method="POST" action="{{ route('notifications.read', $notification) }}">@csrf @method('PATCH')<button class="btn btn-outline-secondary btn-sm">Mark read</button></form>@endif
                    <form method="POST" action="{{ route('notifications.destroy', $notification) }}" onsubmit="return confirm('Delete this notification?')">@csrf @method('DELETE')<button class="btn btn-outline-danger btn-sm">Delete</button></form>
                </div>
            </div>
        </article>
    @empty
        <div class="text-center py-5"><p class="serif fs-4 mb-1">You're all caught up</p><p class="text-muted mb-0">There are no notifications yet.</p></div>
    @endforelse
    <div class="mt-4">{{ $notifications->links() }}</div>
</div>
@endsection
