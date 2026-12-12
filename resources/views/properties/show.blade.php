@extends('layouts.app')
@section('title', $property->title)
@section('content')
<a class="text-link" href="{{ route('properties.index') }}">← Back to properties</a>
<article class="dashboard-card overflow-hidden mt-3">
    <img src="{{ $property->image_path ? Storage::disk('public')->url($property->image_path) : asset('images/property-default.svg') }}" alt="{{ $property->title }}" style="width:100%;max-height:460px;object-fit:cover">
    <div class="p-4">
    <p class="section-kicker mb-1">{{ ucfirst($property->transaction_type) }} · {{ ucfirst($property->status) }}</p>
    <h1 class="serif">{{ $property->title }}</h1>
    <p class="text-muted">{{ $property->address }}, {{ $property->city }}</p>
    <p>{{ $property->description }}</p>
    <div class="d-flex flex-wrap gap-4 mb-4">
        <strong>{{ number_format((float) $property->price, 2) }} TND</strong>
        <span>{{ $property->surface }} m²</span>
        <span>{{ $property->bedrooms ?? '—' }} bedrooms</span>
        <span>{{ $property->bathrooms ?? '—' }} bathrooms</span>
        <span>{{ ucfirst($property->type) }}</span>
        <span>{{ number_format($property->views) }} views</span>
    </div>

    @if($property->owner)
        <div class="border-top pt-3">
            <p class="section-kicker mb-1">Property owner</p>
            <strong>{{ $property->owner->name }}</strong>
            @if($property->owner->phone)<div>{{ $property->owner->phone }}</div>@endif
            <div>{{ $property->owner->email }}</div>
        </div>
    @endif

    @can('update', $property)
        <div class="d-flex gap-2 mt-4">
            <a class="btn btn-darna" href="{{ route('properties.edit', $property) }}">Edit property</a>

        </div>
    @endcan

    @if($property->status === 'available')
        @can('create', App\Models\Visit::class)
            @if(auth()->user()->role === 'client')
                @if($errors->any())<div class="alert alert-danger mt-3">@foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div>@endif
                <form class="mt-4" method="POST" action="{{ route('visits.store') }}">
                    @csrf
                    <input type="hidden" name="property_id" value="{{ $property->id }}">
                    <div class="row g-3">
                        <div class="col-md-4"><label for="visit_date" class="form-label">Preferred date</label><input id="visit_date" type="datetime-local" name="visit_date" value="{{ old('visit_date') }}" class="form-control" required></div>
                        <div class="col-md-6"><label for="notes" class="form-label">Notes</label><input id="notes" name="notes" value="{{ old('notes') }}" class="form-control"></div>
                        <div class="col-md-2 d-flex align-items-end"><button class="btn btn-darna w-100">Request visit</button></div>
                    </div>
                </form>
            @endif
        @endcan
    @else
        <p class="text-muted mt-4 mb-0">This property is not available for visit requests.</p>
    @endif
    </div>
</article>
@endsection
