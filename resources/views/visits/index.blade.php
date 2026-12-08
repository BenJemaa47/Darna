@extends('layouts.app')
@section('title', 'Visit requests')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div><p class="section-kicker mb-1">Appointments</p><h1 class="serif mb-0">Visit requests</h1></div>
</div>

<form method="GET" action="{{ route('visits.index') }}" class="dashboard-card p-3 mb-4">
    <div class="row g-3">
        <div class="col-md-3"><label class="form-label" for="status">Status</label><select id="status" name="status" class="form-select"><option value="">All statuses</option>@foreach(['pending','accepted','rejected','completed','cancelled'] as $status)<option value="{{ $status }}" @selected(($filters['status'] ?? '') === $status)>{{ ucfirst($status) }}</option>@endforeach</select></div>
        <div class="col-md-3"><label class="form-label" for="date">Date</label><input id="date" type="date" name="date" value="{{ $filters['date'] ?? '' }}" class="form-control"></div>
        <div class="col-md-3"><label class="form-label" for="property">Property</label><input id="property" name="property" value="{{ $filters['property'] ?? '' }}" class="form-control" placeholder="Property title"></div>
        @if(auth()->user()->role === 'admin')<div class="col-md-3"><label class="form-label" for="owner">Owner</label><input id="owner" name="owner" value="{{ $filters['owner'] ?? '' }}" class="form-control" placeholder="Owner name"></div>@endif
        @if(auth()->user()->role !== 'client')<div class="col-md-3"><label class="form-label" for="period">Period</label><select id="period" name="period" class="form-select"><option value="all" @selected(($filters['period'] ?? 'all') === 'all')>All visits</option><option value="upcoming" @selected(($filters['period'] ?? '') === 'upcoming')>Upcoming</option><option value="previous" @selected(($filters['period'] ?? '') === 'previous')>Previous</option></select></div>@endif
        <div class="col-12 d-flex gap-2"><button class="btn btn-darna" type="submit">Filter visits</button><a class="btn btn-outline-secondary" href="{{ route('visits.index') }}">Reset</a></div>
    </div>
</form>

<div class="dashboard-card p-3 p-md-4">
    @if($visits->isEmpty())
        <div class="text-center py-5"><p class="serif fs-4 mb-1">No visits found</p><p class="text-muted mb-0">There are no visit requests matching this view.</p></div>
    @else
        <div class="table-responsive">
            <table class="table align-middle">
                <thead><tr><th>Property</th>@if(auth()->user()->role !== 'client')<th>Client</th>@endif<th>Date &amp; time</th><th>Status</th><th>Actions</th></tr></thead>
                <tbody>
                @foreach($visits as $visit)
                    @php
                        $statusClass = match($visit->status) { 'pending'=>'warning', 'accepted'=>'success', 'rejected'=>'danger', 'completed'=>'primary', 'cancelled'=>'secondary', default=>'secondary' };
                    @endphp
                    <tr>
                        <td><strong>{{ $visit->property->title }}</strong><div class="text-muted small">{{ $visit->property->city }}</div></td>
                        @if(auth()->user()->role !== 'client')<td>{{ $visit->client->name }}<div class="text-muted small">{{ $visit->client->phone ?? $visit->client->email }}</div></td>@endif
                        <td>{{ $visit->visit_date->format('d/m/Y H:i') }}</td>
                        <td><span class="badge text-bg-{{ $statusClass }}">{{ ucfirst($visit->status) }}</span></td>
                        <td>
                            <div class="d-flex flex-wrap gap-2">
                                @can('cancel', $visit)<form method="POST" action="{{ route('visits.cancel', $visit) }}">@csrf @method('PATCH')<button class="btn btn-outline-danger btn-sm">Cancel</button></form>@endcan
                                @can('accept', $visit)<form method="POST" action="{{ route('visits.accept', $visit) }}">@csrf @method('PATCH')<button class="btn btn-success btn-sm">Accept</button></form>@endcan
                                @can('reject', $visit)<form method="POST" action="{{ route('visits.reject', $visit) }}">@csrf @method('PATCH')<button class="btn btn-outline-danger btn-sm">Reject</button></form>@endcan
                                @can('complete', $visit)<form method="POST" action="{{ route('visits.complete', $visit) }}">@csrf @method('PATCH')<button class="btn btn-primary btn-sm">Complete</button></form>@endcan
                            </div>
                        </td>
                    </tr>
                    @if($visit->notes)<tr><td colspan="5" class="text-muted small border-top-0 pt-0">Notes: {{ $visit->notes }}</td></tr>@endif
                @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $visits->links() }}</div>
    @endif
</div>
@endsection
