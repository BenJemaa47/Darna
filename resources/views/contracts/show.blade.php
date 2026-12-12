@extends('layouts.app')
@section('title', 'Contract details')
@push('styles')
<style>
.contract-detail-actions{display:flex;flex-wrap:wrap;gap:.65rem}.contract-detail-action{display:inline-flex;min-height:44px;align-items:center;justify-content:center;gap:.55rem;border-radius:.6rem;padding:.65rem 1rem;font-size:.82rem;font-weight:700}.contract-detail-action svg{width:17px;height:17px}.contract-detail-primary{border:1px solid #31574b;background:#31574b;color:#fff}.contract-detail-primary:hover{border-color:#233f37;background:#233f37;color:#fff}.contract-detail-complete{border:1px solid #c8d5da;background:#f4f7f8;color:#375867}.contract-detail-complete:hover{border-color:#375867;background:#375867;color:#fff}.contract-detail-danger{border:1px solid #e8caca;background:#fff7f7;color:#a94442}.contract-detail-danger:hover{border-color:#a94442;background:#a94442;color:#fff}@media(max-width:575.98px){.contract-detail-action{width:100%}}
</style>
@endpush
@section('content')
<a class="text-link" href="{{ route('contracts.index') }}">← Back to contracts</a>
<article class="dashboard-card p-4 mt-3">
    <p class="section-kicker mb-1">{{ ucfirst($contract->contract_type) }} contract</p>
    <h1 class="serif">{{ $contract->property->title }}</h1>
    <p class="text-muted">{{ $contract->property->address }}, {{ $contract->property->city }}</p>

    <div class="row g-4 mt-2">
        <div class="col-md-6">
            <p class="mb-1 text-muted">Client</p>
            <strong>{{ $contract->client->name }}</strong>
            <div>{{ $contract->client->email }}</div>
            @if($contract->client->phone)<div>{{ $contract->client->phone }}</div>@endif
        </div>
        <div class="col-md-6">
            <p class="mb-1 text-muted">Owner</p>
            <strong>{{ $contract->property->owner->name }}</strong>
            <div>{{ $contract->property->owner->email }}</div>
            @if($contract->property->owner->phone)<div>{{ $contract->property->owner->phone }}</div>@endif
        </div>
    </div>

    <hr>
    <div class="d-flex flex-wrap gap-4">
        <strong>{{ number_format((float) $contract->amount, 2) }} TND</strong>
        <span>Start: {{ $contract->start_date->format('d/m/Y') }}</span>
        <span>End: {{ $contract->end_date?->format('d/m/Y') ?? '—' }}</span>
        <span>Status: {{ ucfirst($contract->status) }}</span>
    </div>

    <div class="contract-detail-actions mt-4">
        @can('update', $contract)
            <a class="btn contract-detail-action contract-detail-primary" href="{{ route('contracts.edit', $contract) }}"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-9-4l9-9m-4 0h4v4"/></svg>Edit contract</a>
        @endcan
        @can('submit', $contract)
            <form method="POST" action="{{ route('contracts.submit', $contract) }}">@csrf @method('PATCH')<button class="btn contract-detail-action contract-detail-complete">Submit for approval</button></form>
        @endcan
        @can('approve', $contract)
            <form method="POST" action="{{ route('contracts.approve', $contract) }}">@csrf @method('PATCH')<button class="btn contract-detail-action contract-detail-primary">Approve</button></form>
        @endcan
        @can('reject', $contract)
            <form method="POST" action="{{ route('contracts.reject', $contract) }}">@csrf @method('PATCH')<button class="btn contract-detail-action contract-detail-danger">Reject</button></form>
        @endcan
        @can('sign', $contract)
            <form method="POST" action="{{ route('contracts.sign', $contract) }}">@csrf @method('PATCH')<button class="btn contract-detail-action contract-detail-primary">Sign contract</button></form>
        @endcan
        @can('cancel', $contract)
            <form method="POST" action="{{ route('contracts.cancel', $contract) }}">
                @csrf
                @method('PATCH')
                <button class="btn contract-detail-action contract-detail-danger"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>Cancel contract</button>
            </form>
        @endcan
    </div>
</article>
@endsection
