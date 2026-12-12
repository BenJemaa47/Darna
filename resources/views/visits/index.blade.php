@extends('layouts.app')
@section('title', 'Visit requests')
@push('styles')
<style>
.resource-table{min-width:760px}.resource-table tbody tr{transition:background-color .18s ease}.resource-table tbody tr:hover{background:#fafaf7}.resource-action-group{display:flex;flex-wrap:wrap;justify-content:flex-end;gap:.45rem}.resource-action{display:inline-flex;min-height:38px;align-items:center;justify-content:center;gap:.45rem;border-radius:.55rem;padding:.5rem .75rem;font-size:.78rem;font-weight:700;line-height:1;white-space:nowrap}.resource-action svg{width:15px;height:15px}.resource-action-success{border:1px solid #b8d4c6;background:#eff7f3;color:#31574b}.resource-action-success:hover{border-color:#31574b;background:#31574b;color:#fff}.resource-action-danger{border:1px solid #e8caca;background:#fff7f7;color:#a94442}.resource-action-danger:hover{border-color:#a94442;background:#a94442;color:#fff}.resource-action-primary{border:1px solid #c8d5da;background:#f4f7f8;color:#375867}.resource-action-primary:hover{border-color:#375867;background:#375867;color:#fff}.status-pill{display:inline-flex;align-items:center;border-radius:999px;padding:.38rem .65rem;font-size:.72rem;font-weight:700}.status-pill.pending{background:#fff4d6;color:#8a6415}.status-pill.accepted{background:#eaf5ef;color:#35684f}.status-pill.rejected,.status-pill.cancelled{background:#f7eded;color:#925454}.status-pill.completed{background:#edf3f7;color:#416276}@media(max-width:767.98px){.resource-action-group{justify-content:flex-start}.resource-action{flex:1 1 auto}.resource-table{min-width:680px}}
</style>
@endpush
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
            <table class="table align-middle resource-table mb-0">
                <thead><tr><th>Property</th>@if(auth()->user()->role !== 'client')<th>Client</th>@endif<th>Date &amp; time</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
                <tbody>
                @foreach($visits as $visit)
                    @php
                        $statusClass = match($visit->status) { 'pending'=>'warning', 'accepted'=>'success', 'rejected'=>'danger', 'completed'=>'primary', 'cancelled'=>'secondary', default=>'secondary' };
                    @endphp
                    <tr>
                        <td><strong>{{ $visit->property->title }}</strong><div class="text-muted small">{{ $visit->property->city }}</div></td>
                        @if(auth()->user()->role !== 'client')<td>{{ $visit->client->name }}<div class="text-muted small">{{ $visit->client->phone ?? $visit->client->email }}</div></td>@endif
                        <td>{{ $visit->visit_date->format('d/m/Y H:i') }}</td>
                        <td><span class="status-pill {{ $visit->status }}"><span aria-hidden="true">●</span>&nbsp;{{ ucfirst($visit->status) }}</span></td>
                        <td>
                            <div class="resource-action-group">
                                @can('cancel', $visit)<form method="POST" action="{{ route('visits.cancel', $visit) }}">@csrf @method('PATCH')<button class="btn resource-action resource-action-danger" title="Cancel visit"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>Cancel</button></form>@endcan
                                @can('accept', $visit)<form method="POST" action="{{ route('visits.accept', $visit) }}">@csrf @method('PATCH')<button class="btn resource-action resource-action-success" title="Accept visit"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>Accept</button></form>@endcan
                                @can('reject', $visit)<form method="POST" action="{{ route('visits.reject', $visit) }}">@csrf @method('PATCH')<button class="btn resource-action resource-action-danger" title="Reject visit"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-12.728 12.728M5.636 5.636l12.728 12.728"/></svg>Reject</button></form>@endcan
                                @can('complete', $visit)<form method="POST" action="{{ route('visits.complete', $visit) }}">@csrf @method('PATCH')<button class="btn resource-action resource-action-primary" title="Mark visit complete"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>Complete</button></form>@endcan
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
