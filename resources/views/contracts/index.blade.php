@extends('layouts.app')
@section('title', 'Contracts')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div><p class="section-kicker mb-1">Contract history</p><h1 class="serif mb-0">Contracts</h1></div>
    @can('create', App\Models\Contract::class)<a class="btn btn-darna" href="{{ route('contracts.create') }}">Create contract</a>@endcan
</div>

<form method="GET" action="{{ route('contracts.index') }}" class="dashboard-card p-3 mb-4">
    <div class="row g-3">
        <div class="col-md-3"><label class="form-label" for="status">Status</label><select id="status" name="status" class="form-select"><option value="">All statuses</option>@foreach(['active','completed','cancelled'] as $status)<option value="{{ $status }}" @selected(($filters['status'] ?? '') === $status)>{{ ucfirst($status) }}</option>@endforeach</select></div>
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
        <div class="table-responsive"><table class="table align-middle"><thead><tr><th>Property</th>@if(auth()->user()->role !== 'client')<th>Client</th>@endif<th>Type</th><th>Amount</th><th>Dates</th><th>Status</th><th>Actions</th></tr></thead><tbody>
        @foreach($contracts as $contract)
            @php $statusClass = match($contract->status) { 'active'=>'success', 'completed'=>'primary', 'cancelled'=>'secondary', default=>'secondary' }; @endphp
            <tr>
                <td><strong>{{ $contract->property->title }}</strong><div class="text-muted small">{{ $contract->property->city }}</div></td>
                @if(auth()->user()->role !== 'client')<td>{{ $contract->client->name }}</td>@endif
                <td>{{ ucfirst($contract->contract_type) }}</td>
                <td>{{ number_format((float) $contract->amount, 2) }} TND</td>
                <td>{{ $contract->start_date->format('d/m/Y') }}@if($contract->end_date)<br><span class="text-muted small">to {{ $contract->end_date->format('d/m/Y') }}</span>@endif</td>
                <td><span class="badge text-bg-{{ $statusClass }}">{{ ucfirst($contract->status) }}</span></td>
                <td>
                    <div class="d-flex flex-wrap gap-2">
                        <a class="btn btn-outline-secondary btn-sm" href="{{ route('contracts.show', $contract) }}">Details</a>
                        @if(auth()->user()->can('update', $contract))
                            <a class="btn btn-darna btn-sm" href="{{ route('contracts.edit', $contract) }}">Edit</a>
                        @endif
                        @if(auth()->user()->can('complete', $contract))
                            <form method="POST" action="{{ route('contracts.complete', $contract) }}">
                                @csrf
                                @method('PATCH')
                                <button class="btn btn-primary btn-sm">Complete</button>
                            </form>
                        @endif
                        @if(auth()->user()->can('cancel', $contract))
                            <form method="POST" action="{{ route('contracts.cancel', $contract) }}">
                                @csrf
                                @method('PATCH')
                                <button class="btn btn-outline-danger btn-sm">Cancel</button>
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
