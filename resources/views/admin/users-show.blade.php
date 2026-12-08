@extends('layouts.admin')
@section('title', 'User details')
@section('content')
<a class="text-link" href="{{ route('admin.users.index') }}">← Back to users</a>
<div class="d-flex justify-content-between align-items-center mt-3 mb-4"><div><p class="section-kicker mb-1">User details</p><h1 class="serif mb-0">{{ $managedUser->name }}</h1></div><a class="btn btn-darna" href="{{ route('admin.users.edit',$managedUser) }}">Edit user</a></div>
<div class="dashboard-card p-4">
<div class="row g-4"><div class="col-md-6"><strong>Email</strong><div>{{ $managedUser->email }}</div></div><div class="col-md-6"><strong>Phone</strong><div>{{ $managedUser->phone ?? 'Not provided' }}</div></div><div class="col-md-4"><strong>Role</strong><div>{{ ucfirst($managedUser->role) }}</div></div><div class="col-md-4"><strong>Properties</strong><div>{{ $managedUser->properties_count }}</div></div><div class="col-md-4"><strong>Visits</strong><div>{{ $managedUser->visits_count }}</div></div><div class="col-md-4"><strong>Contracts</strong><div>{{ $managedUser->contracts_count }}</div></div><div class="col-md-4"><strong>Joined</strong><div>{{ $managedUser->created_at->format('d/m/Y') }}</div></div></div>
</div>
@endsection
