@extends('layouts.app')
@section('title', 'Properties')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div><p class="section-kicker mb-1">Explore</p><h1 class="serif mb-0">Properties</h1></div>
    <div class="d-flex gap-2"><a class="btn btn-outline-secondary" href="{{ route('properties.map') }}">Map view</a>@can('create', App\Models\Property::class)<a class="btn btn-darna" href="{{ route('properties.create') }}">Add property</a>@endcan</div>
</div>

<form method="GET" action="{{ route('properties.index') }}" class="dashboard-card p-3 mb-4">
    <div class="row g-3">
        <div class="col-md-3"><label class="form-label" for="city">City</label><input id="city" name="city" value="{{ $validatedFilters['city'] ?? '' }}" class="form-control" placeholder="Tunis, Sousse..."></div>
        <div class="col-md-3"><label class="form-label" for="type">Property type</label><select id="type" name="type" class="form-select"><option value="">Any type</option>@foreach(['apartment','house','villa','land','commercial'] as $type)<option value="{{ $type }}" @selected(($validatedFilters['type'] ?? '') === $type)>{{ ucfirst($type) }}</option>@endforeach</select></div>
        <div class="col-md-3"><label class="form-label" for="transaction_type">Transaction</label><select id="transaction_type" name="transaction_type" class="form-select"><option value="">Sale or rent</option>@foreach(['sale','rent'] as $transaction)<option value="{{ $transaction }}" @selected(($validatedFilters['transaction_type'] ?? '') === $transaction)>{{ ucfirst($transaction) }}</option>@endforeach</select></div>
        <div class="col-md-3"><label class="form-label" for="bedrooms">Minimum bedrooms</label><input id="bedrooms" type="number" min="0" name="bedrooms" value="{{ $validatedFilters['bedrooms'] ?? '' }}" class="form-control"></div>
        <div class="col-md-3"><label class="form-label" for="min_price">Minimum price</label><input id="min_price" type="number" min="0" name="min_price" value="{{ $validatedFilters['min_price'] ?? '' }}" class="form-control"></div>
        <div class="col-md-3"><label class="form-label" for="max_price">Maximum price</label><input id="max_price" type="number" min="0" name="max_price" value="{{ $validatedFilters['max_price'] ?? '' }}" class="form-control"></div>
        <div class="col-md-3"><label class="form-label" for="min_surface">Minimum surface m²</label><input id="min_surface" type="number" min="0" name="min_surface" value="{{ $validatedFilters['min_surface'] ?? '' }}" class="form-control"></div>
        <div class="col-md-3"><label class="form-label" for="max_surface">Maximum surface m²</label><input id="max_surface" type="number" min="0" name="max_surface" value="{{ $validatedFilters['max_surface'] ?? '' }}" class="form-control"></div>
        <div class="col-md-3"><label class="form-label" for="sort">Sort by</label><select id="sort" name="sort" class="form-select"><option value="latest" @selected(($validatedFilters['sort'] ?? 'latest') === 'latest')>Newest</option><option value="views" @selected(($validatedFilters['sort'] ?? '') === 'views')>Most viewed</option></select></div>
        <div class="col-12 d-flex gap-2"><button class="btn btn-darna" type="submit">Apply filters</button><a class="btn btn-outline-secondary" href="{{ route('properties.index') }}">Reset</a></div>
    </div>
</form>

@if($errors->any())<div class="alert alert-danger">@foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div>@endif

<div class="row g-4">
@forelse($properties as $property)
    <div class="col-md-6 col-lg-4">
        <article class="dashboard-card h-100 overflow-hidden">
            <img src="{{ $property->image_path ? Storage::disk('public')->url($property->image_path) : asset('images/property-default.svg') }}" alt="{{ $property->title }}" style="width:100%;height:220px;object-fit:cover">
            <div class="p-3">
            <div class="d-flex justify-content-between mb-2"><span class="badge text-bg-light border">{{ ucfirst($property->type) }}</span><span class="badge text-bg-success">{{ ucfirst($property->status) }}</span></div>
            <h2 class="serif fs-5">{{ $property->title }}</h2>
            <p class="text-muted mb-2">{{ $property->address }}, {{ $property->city }}</p>
            <p class="fw-bold text-success mb-2">{{ number_format((float) $property->price, 2) }} TND <small class="fw-normal text-muted">· {{ ucfirst($property->transaction_type) }}</small></p>
            <p class="text-muted mb-3">{{ $property->surface }} m² · {{ $property->bedrooms ?? '—' }} bedrooms · {{ $property->bathrooms ?? '—' }} bathrooms</p>
            <p class="text-muted small mb-2">{{ number_format($property->views) }} views</p>
            <a class="text-link" href="{{ route('properties.show', $property) }}">View details →</a>
            </div>
        </article>
    </div>
@empty
    <div class="col-12"><div class="dashboard-card p-5 text-center"><p class="serif fs-4 mb-1">No properties match</p><p class="text-muted mb-0">Try changing or resetting the filters.</p></div></div>
@endforelse
</div>

<div class="mt-4">{{ $properties->links() }}</div>
@endsection
