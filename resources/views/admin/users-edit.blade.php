@extends('layouts.admin')
@section('title', 'Edit user')
@section('content')
<a class="text-link" href="{{ route('admin.users.index') }}">← Back to users</a>
<h1 class="serif mt-3 mb-4">Edit {{ $managedUser->name }}</h1>
<div class="dashboard-card p-4">
@if($errors->any())<div class="alert alert-danger">@foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div>@endif
<form method="POST" action="{{ route('admin.users.update',$managedUser) }}">
@csrf @method('PUT')
<div class="row g-3">
<div class="col-md-6"><label class="form-label" for="name">Name</label><input id="name" name="name" value="{{ old('name',$managedUser->name) }}" class="form-control" required></div>
<div class="col-md-6"><label class="form-label" for="email">Email</label><input id="email" type="email" name="email" value="{{ old('email',$managedUser->email) }}" class="form-control" required></div>
<div class="col-md-6"><label class="form-label" for="phone">Phone</label><input id="phone" name="phone" value="{{ old('phone',$managedUser->phone) }}" class="form-control"></div>
<div class="col-md-6"><label class="form-label" for="role">Role</label><select id="role" name="role" class="form-select">@foreach(['admin','owner','client'] as $role)<option value="{{ $role }}" @selected(old('role',$managedUser->role)===$role)>{{ ucfirst($role) }}</option>@endforeach</select></div>
<div class="col-md-6"><label class="form-label" for="password">New password <span class="text-muted">(optional)</span></label><input id="password" type="password" name="password" class="form-control"></div>
<div class="col-md-6"><label class="form-label" for="password_confirmation">Confirm new password</label><input id="password_confirmation" type="password" name="password_confirmation" class="form-control"></div>
</div>
<button class="btn btn-darna mt-4">Save changes</button>
</form>
</div>
@endsection
