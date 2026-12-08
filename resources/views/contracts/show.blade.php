@extends('layouts.app')
@section('title', 'Contract details')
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

    <div class="d-flex flex-wrap gap-2 mt-4">
        @can('update', $contract)
            <a class="btn btn-darna" href="{{ route('contracts.edit', $contract) }}">Edit contract</a>
        @endcan
        @can('complete', $contract)
            <form method="POST" action="{{ route('contracts.complete', $contract) }}">
                @csrf
                @method('PATCH')
                <button class="btn btn-primary">Complete</button>
            </form>
        @endcan
        @can('cancel', $contract)
            <form method="POST" action="{{ route('contracts.cancel', $contract) }}">
                @csrf
                @method('PATCH')
                <button class="btn btn-outline-danger">Cancel</button>
            </form>
        @endcan
    </div>
</article>
@endsection
