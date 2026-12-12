@extends('layouts.app')
@section('title', 'Manage users')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div><p class="section-kicker mb-1">Administration</p><h1 class="serif mb-0">Manage users</h1></div>
</div>

<form method="GET" action="{{ route('admin.users.index') }}" class="dashboard-card p-3 mb-4">
    <div class="row g-3">
        <div class="col-md-7"><label class="form-label" for="search">Search name, email or phone</label><input id="search" name="search" value="{{ $filters['search'] ?? '' }}" class="form-control"></div>
        <div class="col-md-3"><label class="form-label" for="role">Role</label><select id="role" name="role" class="form-select"><option value="">All roles</option>@foreach(['admin','owner','client'] as $role)<option value="{{ $role }}" @selected(($filters['role'] ?? '') === $role)>{{ ucfirst($role) }}</option>@endforeach</select></div>
        <div class="col-md-2 d-flex align-items-end"><button class="btn btn-darna w-100">Search</button></div>
    </div>
</form>

<div class="dashboard-card p-4">
    <div class="table-responsive">
        <table class="table align-middle">
            <thead><tr><th>Name</th><th>Email</th><th>Phone</th><th>Role</th><th>Actions</th></tr></thead>
            <tbody>
            @forelse($users as $user)
                <tr>
                    <td><a class="text-link" href="{{ route('admin.users.show',$user) }}">{{ $user->name }}</a></td>
                    <td>{{ $user->email }}</td>
                    <td>{{ $user->phone ?? '—' }}</td>
                    <td>@if(auth()->id() !== $user->id)<form method="POST" action="{{ route('admin.users.role',$user) }}" class="d-flex gap-2">@csrf @method('PATCH')<select name="role" class="form-select form-select-sm" aria-label="Role for {{ $user->name }}">@foreach(['admin','owner','client'] as $role)<option value="{{ $role }}" @selected($user->role === $role)>{{ ucfirst($role) }}</option>@endforeach</select><button class="btn btn-darna btn-sm">Update</button></form>@else<span class="text-muted small">Current admin</span>@endif</td>
                    <td><div class="d-flex flex-wrap gap-2">@if(auth()->id() !== $user->id)<a class="btn btn-outline-secondary btn-sm" href="{{ route('admin.users.edit',$user) }}">Edit</a>@if($user->is_active)<form method="POST" action="{{ route('admin.users.deactivate',$user) }}">@csrf @method('PATCH')<button class="btn btn-outline-warning btn-sm">Deactivate</button></form>@else<form method="POST" action="{{ route('admin.users.activate',$user) }}">@csrf @method('PATCH')<button class="btn btn-outline-success btn-sm">Activate</button></form>@endif<form method="POST" action="{{ route('admin.users.destroy',$user) }}">@csrf @method('DELETE')<button class="btn btn-outline-danger btn-sm" onclick="return confirm('Delete this user?')">Delete</button></form>@endif</div></td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-muted py-5">No users match these filters.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    {{ $users->links() }}
</div>
@endsection
