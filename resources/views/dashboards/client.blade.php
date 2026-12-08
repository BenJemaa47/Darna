@extends('layouts.app')
@section('title', 'Client dashboard')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div><p class="section-kicker mb-1">My Darna</p><h1 class="serif mb-0">Client dashboard</h1></div>
    <a class="btn btn-darna" href="{{ route('properties.index') }}">Browse properties</a>
</div>
<div class="dashboard-card p-4">
    <div class="d-flex justify-content-between"><h2 class="serif fs-4">My visit requests</h2><a class="text-link" href="{{ route('visits.index') }}">View all visits →</a></div>
    @if($visits->isEmpty())
        <p class="text-muted mb-0">You have not requested any visits yet.</p>
    @else
        <div class="table-responsive"><table class="table mt-3"><thead><tr><th>Property</th><th>Date</th><th>Status</th><th></th></tr></thead><tbody>
        @foreach($visits as $visit)
            <tr><td>{{ $visit->property->title }}</td><td>{{ $visit->visit_date->format('d/m/Y H:i') }}</td><td>{{ ucfirst($visit->status) }}</td><td>@can('cancel',$visit)<form method="POST" action="{{ route('visits.cancel',$visit) }}">@csrf @method('PATCH')<button class="btn btn-outline-danger btn-sm">Cancel</button></form>@endcan</td></tr>
        @endforeach
        </tbody></table></div>
    @endif
</div>
<div class="dashboard-card p-4 mb-4">
    <div class="d-flex justify-content-between"><h2 class="serif fs-4">Contract history</h2><a class="text-link" href="{{ route('contracts.index') }}">View all contracts →</a></div>
    @if($contracts->isEmpty())
        <p class="text-muted mb-0">You have no contract history yet.</p>
    @else
        <div class="table-responsive"><table class="table mt-3"><thead><tr><th>Property</th><th>Contract date</th><th>Status</th><th></th></tr></thead><tbody>
        @foreach($contracts as $contract)
            <tr><td>{{ $contract->property->title }}</td><td>{{ $contract->created_at->format('d/m/Y') }}</td><td>{{ ucfirst($contract->status) }}</td><td><a class="btn btn-outline-primary btn-sm" href="{{ route('contracts.show', $contract) }}">View</a></td></tr>
        @endforeach
        </tbody></table></div>
    @endif
</div>
@endsection
