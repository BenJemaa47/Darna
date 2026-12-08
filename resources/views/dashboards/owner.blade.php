@extends('layouts.app')
@section('title', 'Owner dashboard')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4"><div><p class="section-kicker mb-1">Property management</p><h1 class="serif mb-0">Owner dashboard</h1></div><a class="btn btn-darna" href="{{ route('properties.create') }}">Add property</a></div>
<div class="dashboard-card p-4"><div class="d-flex justify-content-between"><h2 class="serif fs-4">My properties</h2><a class="text-link" href="{{ route('visits.index') }}">View visit requests →</a></div>@if($properties->isEmpty())<p class="text-muted mb-0">You have not created any properties yet.</p>@else<div class="table-responsive"><table class="table mt-3"><thead><tr><th>Title</th><th>City</th><th>Type</th><th>Status</th><th></th></tr></thead><tbody>@foreach($properties as $property)<tr><td>{{ $property->title }}</td><td>{{ $property->city }}</td><td>{{ ucfirst($property->type) }}</td><td>{{ ucfirst($property->status) }}</td><td><a class="text-link" href="{{ route('properties.edit', $property) }}">Edit</a></td></tr>@endforeach</tbody></table></div>@endif</div>
@endsection
