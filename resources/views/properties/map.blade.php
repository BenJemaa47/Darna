@extends('layouts.app')

@section('title', 'Property map')

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
<style>
.map-layout{display:grid;grid-template-columns:minmax(0,1.7fr) minmax(300px,.55fr);gap:1rem;height:clamp(520px,calc(100vh - 260px),720px)}.property-map{width:100%;height:100%;min-height:520px;border-radius:5px;border:1px solid var(--line)}.property-list{overflow-y:auto;padding-right:.25rem}.property-map-card.active{border-color:var(--green)!important;box-shadow:0 0 0 2px rgba(49,87,75,.12)}.price-marker{display:flex;align-items:center;justify-content:center;min-width:58px;height:34px;padding:.25rem .55rem;border:2px solid white;border-radius:18px;background:var(--green);color:white;font-size:.78rem;font-weight:700;box-shadow:0 4px 14px rgba(29,48,45,.25)}.price-marker-wrap{background:transparent;border:none}.leaflet-popup-content-wrapper{border-radius:5px}.leaflet-popup-content{margin:.75rem}@media(max-width:991.98px){.map-layout{grid-template-columns:1fr;height:auto}.property-map{height:420px;min-height:420px}.property-list{max-height:none}}
</style>
@endpush

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4">
    <div><p class="section-kicker mb-1">Explore locations</p><h1 class="serif mb-0">Property map</h1></div>
    <a class="btn btn-outline-secondary" href="{{ route('properties.index') }}">List view</a>
</div>

<form method="GET" action="{{ route('properties.map') }}" class="dashboard-card p-3 mb-4">
    <div class="row g-3">
        <div class="col-md-3"><label class="form-label" for="city">City</label><input id="city" name="city" value="{{ $validatedFilters['city'] ?? '' }}" class="form-control"></div>
        <div class="col-md-2"><label class="form-label" for="type">Type</label><select id="type" name="type" class="form-select"><option value="">All</option>@foreach(['apartment','house','villa','land','commercial'] as $type)<option value="{{ $type }}" @selected(($validatedFilters['type'] ?? '') === $type)>{{ ucfirst($type) }}</option>@endforeach</select></div>
        <div class="col-md-2"><label class="form-label" for="transaction_type">Availability</label><select id="transaction_type" name="transaction_type" class="form-select"><option value="">Any</option><option value="sale" @selected(($validatedFilters['transaction_type'] ?? '') === 'sale')>For sale</option><option value="rent" @selected(($validatedFilters['transaction_type'] ?? '') === 'rent')>For rent</option></select></div>
        <div class="col-md-2"><label class="form-label" for="min_price">Min price</label><input id="min_price" type="number" min="0" name="min_price" value="{{ $validatedFilters['min_price'] ?? '' }}" class="form-control"></div>
        <div class="col-md-2"><label class="form-label" for="max_price">Max price</label><input id="max_price" type="number" min="0" name="max_price" value="{{ $validatedFilters['max_price'] ?? '' }}" class="form-control"></div>
        <div class="col-md-1 d-flex align-items-end"><button class="btn btn-darna w-100" type="submit">Go</button></div>
    </div>
</form>

<div class="map-layout">
    <div id="propertiesMap" class="property-map" aria-label="Map of available properties">
        <button type="button" id="resetMapView" class="btn btn-light btn-sm position-absolute" style="z-index:500;top:10px;right:10px">Reset map</button>
    </div>
    <div class="property-list">
        <div id="propertyCardList" class="d-grid gap-3">
            @forelse($properties as $property)
                <article class="property-map-card dashboard-card p-3" data-property-id="{{ $property->id }}">
                    <div class="d-flex gap-3">
                        <img src="{{ $property->image_path ? Storage::disk('public')->url($property->image_path) : asset('images/property-default.svg') }}" alt="" style="width:110px;height:88px;object-fit:cover;border-radius:4px">
                        <div class="flex-grow-1">
                            <h2 class="serif fs-6 mb-1">{{ $property->title }}</h2>
                            <p class="text-muted small mb-1">{{ $property->city }} · {{ ucfirst($property->type) }}</p>
                            <strong class="text-success">{{ number_format((float) $property->price, 2) }} TND</strong>
                            <div><a class="text-link small" href="{{ route('properties.show', $property) }}">View details →</a></div>
                        </div>
                    </div>
                </article>
            @empty
                <div class="dashboard-card p-4 text-center"><p class="serif fs-5 mb-1">No properties found</p><p class="text-muted mb-0">Try adjusting the filters or adding coordinates to listings.</p></div>
            @endforelse
        </div>
    </div>
</div>

@php
    $mapProperties = $properties->map(fn ($property) => [
        'id' => $property->id,
        'title' => $property->title,
        'price' => number_format((float) $property->price, 2),
        'latitude' => (float) $property->latitude,
        'longitude' => (float) $property->longitude,
        'url' => route('properties.show', $property),
    ])->values();
@endphp

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
(() => {
    if (typeof L === 'undefined') return;
    const properties = @json($mapProperties);
    const tunisiaBounds = L.latLngBounds([30.20, 7.40], [37.55, 11.70]);
    const map = L.map('propertiesMap', {
        minZoom: 6,
        maxBounds: tunisiaBounds,
        maxBoundsViscosity: 1
    }).setView([34.0, 9.5], 6);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    const markerByProperty = new Map();
    const bounds = [];

    properties.forEach(property => {
        const icon = L.divIcon({
            className: 'price-marker-wrap',
            html: `<span class="price-marker">${property.price} TND</span>`,
            iconSize: [70, 34],
            iconAnchor: [35, 34]
        });
        const popup = document.createElement('div');
        const title = document.createElement('strong');
        title.textContent = property.title;
        const price = document.createElement('div');
        price.textContent = `${property.price} TND`;
        const link = document.createElement('a');
        link.href = property.url;
        link.textContent = 'View details →';
        link.className = 'text-link small';
        popup.append(title, price, link);

        if (property.latitude < 30.20 || property.latitude > 37.55 || property.longitude < 7.40 || property.longitude > 11.70) return;

        const marker = L.marker([property.latitude, property.longitude], { icon })
            .addTo(map)
            .bindPopup(popup);
        markerByProperty.set(String(property.id), marker);
        bounds.push([property.latitude, property.longitude]);

        marker.on('click', () => {
            document.querySelectorAll('.property-map-card').forEach(card => card.classList.remove('active'));
            const card = document.querySelector(`[data-property-id="${property.id}"]`);
            card?.classList.add('active');
            card?.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        });
    });

    document.querySelectorAll('.property-map-card').forEach(card => {
        card.addEventListener('click', () => {
            document.querySelectorAll('.property-map-card').forEach(item => item.classList.remove('active'));
            card.classList.add('active');
            const marker = markerByProperty.get(card.dataset.propertyId);
            if (marker) {
                map.setView(marker.getLatLng(), 14);
                marker.openPopup();
            }
        });
    });

    const resetMap = () => {
        if (bounds.length) {
            map.fitBounds(bounds, { padding: [25, 25], maxZoom: 12 });
        } else {
            map.fitBounds(tunisiaBounds, { padding: [10, 10] });
        }
    };

    resetMap();
    document.getElementById('resetMapView')?.addEventListener('click', resetMap);

    requestAnimationFrame(() => map.invalidateSize(true));
    setTimeout(() => map.invalidateSize(true), 250);
    window.addEventListener('resize', () => map.invalidateSize(), { passive: true });
})();
</script>
@endpush
@endsection
