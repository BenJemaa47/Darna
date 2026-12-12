@extends('layouts.app')
@section('title', 'Contracts')
@push('styles')
<style>
.contract-table{min-width:820px}.contract-table tbody tr{transition:background-color .18s ease}.contract-table tbody tr:hover{background:#fafaf7}.contract-action-group{display:flex;flex-wrap:wrap;justify-content:flex-end;gap:.45rem}.contract-action{display:inline-flex;min-height:38px;align-items:center;justify-content:center;gap:.45rem;border-radius:.55rem;padding:.5rem .75rem;font-size:.78rem;font-weight:700;line-height:1;white-space:nowrap}.contract-action svg{width:15px;height:15px}.contract-action-neutral{border:1px solid #dfe3df;background:#fff;color:#59645f}.contract-action-neutral:hover{border-color:#aeb8b1;background:#f5f6f2}.contract-action-primary{border:1px solid #31574b;background:#31574b;color:#fff}.contract-action-primary:hover{border-color:#233f37;background:#233f37}.contract-action-complete{border:1px solid #c8d5da;background:#f4f7f8;color:#375867}.contract-action-complete:hover{border-color:#375867;background:#375867;color:#fff}.contract-action-danger{border:1px solid #e8caca;background:#fff7f7;color:#a94442}.contract-action-danger:hover{border-color:#a94442;background:#a94442;color:#fff}.contract-status{display:inline-flex;align-items:center;border-radius:999px;padding:.38rem .65rem;font-size:.72rem;font-weight:700}.contract-status.active{background:#eaf5ef;color:#35684f}.contract-status.completed{background:#edf3f7;color:#416276}.contract-status.cancelled{background:#f7eded;color:#925454}@media(max-width:767.98px){.contract-action-group{justify-content:flex-start}.contract-action{flex:1 1 auto}.contract-table{min-width:700px}}
</style>
@endpush
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div><p class="section-kicker mb-1">Contract history</p><h1 class="serif mb-0">Contracts</h1></div>
    @can('create', App\Models\Contract::class)<a class="btn btn-darna" href="{{ route('contracts.create') }}">Create contract</a>@endcan
</div>

<form method="GET" action="{{ route('contracts.index') }}" class="dashboard-card p-3 mb-4">
    <div class="row g-3">
        <div class="col-md-3"><label class="form-label" for="status">Status</label><select id="status" name="status" class="form-select"><option value="">All statuses</option>@foreach(['draft','pending','approved','rejected','signed','cancelled','expired'] as $status)<option value="{{ $status }}" @selected(($filters['status'] ?? '') === $status)>{{ ucfirst($status) }}</option>@endforeach</select></div>
        <div class="col-md-3"><label class="form-label" for="contract_type">Type</label><select id="contract_type" name="contract_type" class="form-select"><option value="">All types</option><option value="rent" @selected(($filters['contract_type'] ?? '') === 'rent')>Rent</option><option value="sale" @selected(($filters['contract_type'] ?? '') === 'sale')>Sale</option></select></div>
        <div class="col-md-3"><label class="form-label" for="property">Property</label><input id="property" name="property" value="{{ $filters['property'] ?? '' }}" class="form-control" placeholder="Title or city"></div>
        @if(auth()->user()->role !== 'client')<div class="col-md-3"><label class="form-label" for="client">Client</label><input id="client" name="client" value="{{ $filters['client'] ?? '' }}" class="form-control" placeholder="Client name"></div>@endif
        @if(auth()->user()->role === 'admin')<div class="col-md-3"><label class="form-label" for="owner">Owner</label><input id="owner" name="owner" value="{{ $filters['owner'] ?? '' }}" class="form-control" placeholder="Owner name"></div>@endif
        <div class="col-12 d-flex gap-2"><button class="btn btn-darna" type="submit">Filter contracts</button><a class="btn btn-outline-secondary" href="{{ route('contracts.index') }}">Reset</a></div>
    </div>
</form>

<div class="dashboard-card p-3 p-md-4">
    @if($contracts->isEmpty())
        <div class="text-center py-5"><p class="serif fs-4 mb-1">No contracts found</p><p class="text-muted mb-0">No contracts match the selected filters.</p></div>
    @else
        <div class="table-responsive"><table class="table align-middle contract-table mb-0"><thead><tr><th>Property</th>@if(auth()->user()->role !== 'client')<th>Client</th>@endif<th>Type</th><th>Amount</th><th>Dates</th><th>Status</th><th class="text-end">Actions</th></tr></thead><tbody>
        @foreach($contracts as $contract)
            @php $statusClass = match($contract->status) { 'active'=>'success', 'completed'=>'primary', 'cancelled'=>'secondary', default=>'secondary' }; @endphp
            <tr>
                <td><strong>{{ $contract->property->title }}</strong><div class="text-muted small">{{ $contract->property->city }}</div></td>
                @if(auth()->user()->role !== 'client')<td>{{ $contract->client->name }}</td>@endif
                <td>{{ ucfirst($contract->contract_type) }}</td>
                <td>{{ number_format((float) $contract->amount, 2) }} TND</td>
                <td>{{ $contract->start_date->format('d/m/Y') }}@if($contract->end_date)<br><span class="text-muted small">to {{ $contract->end_date->format('d/m/Y') }}</span>@endif</td>
                <td><span class="contract-status {{ $contract->status }}"><span aria-hidden="true">●</span>&nbsp;{{ ucfirst($contract->status) }}</span></td>
                <td>
                    <div class="contract-action-group">
                        <a class="btn contract-action contract-action-neutral" href="{{ route('contracts.show', $contract) }}" title="View contract details"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0zM2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>Details</a>
                        @if(auth()->user()->can('update', $contract))
                            <a class="btn contract-action contract-action-primary" href="{{ route('contracts.edit', $contract) }}" title="Edit contract"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-9-4l9-9m-4 0h4v4"/></svg>Edit</a>
                        @endif
                        @if(auth()->user()->can('submit', $contract))
                            <form method="POST" action="{{ route('contracts.submit', $contract) }}">@csrf @method('PATCH')<button class="btn contract-action contract-action-complete">Submit</button></form>
                        @endif
                        @if(auth()->user()->can('approve', $contract))
                            <form method="POST" action="{{ route('contracts.approve', $contract) }}">@csrf @method('PATCH')<button class="btn contract-action contract-action-primary">Approve</button></form>
                        @endif
                        @if(auth()->user()->can('reject', $contract))
                            <form method="POST" action="{{ route('contracts.reject', $contract) }}">@csrf @method('PATCH')<button class="btn contract-action contract-action-danger">Reject</button></form>
                        @endif
                        @if(auth()->user()->can('sign', $contract))
                            <form method="POST" action="{{ route('contracts.sign', $contract) }}">@csrf @method('PATCH')<button class="btn contract-action contract-action-primary">Sign</button></form>
                        @endif
                        @if(auth()->user()->can('cancel', $contract))
                            <form method="POST" action="{{ route('contracts.cancel', $contract) }}">
                                @csrf
                                @method('PATCH')
                                <button class="btn contract-action contract-action-danger" title="Cancel contract"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>Cancel</button>
                            </form>
                        @endif
                    </div>
                </td>
            </tr>
        @endforeach
        </tbody></table></div>
        <div class="mt-3">{{ $contracts->links() }}</div>
    @endif
</div>
@endsection
