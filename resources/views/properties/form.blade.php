@if($errors->any())<div class="alert alert-danger">@foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div>@endif
@pushOnce('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
<style>
#propertyLocationMap{position:relative;isolation:isolate;max-width:100%;overflow:hidden}.leaflet-container{font-family:'DM Sans',sans-serif}
</style>
@endpushOnce
<div class="row g-3">
<div class="col-12">
    <label class="form-label" for="image">Property image <span class="text-muted">(optional)</span></label>
    <input id="image" type="file" name="image" accept="image/jpeg,image/png,image/webp" class="form-control">
    <div class="form-text">JPG, PNG or WebP. Maximum size: 5 MB.</div>
    @isset($property)
        @if($property->image_path)
            <img src="{{ Storage::disk('public')->url($property->image_path) }}" alt="Current image for {{ $property->title }}" class="mt-3 rounded border" style="width:220px;height:140px;object-fit:cover">
        @endif
    @endisset
</div>
<div class="col-md-8"><label class="form-label" for="title">Title</label><input id="title" name="title" value="{{ old('title',$property->title ?? '') }}" class="form-control" required></div><div class="col-md-4"><label class="form-label" for="city">City</label><input id="city" name="city" value="{{ old('city',$property->city ?? '') }}" class="form-control" required></div><div class="col-12"><label class="form-label" for="description">Description</label><textarea id="description" name="description" class="form-control" rows="4" required>{{ old('description',$property->description ?? '') }}</textarea></div><div class="col-md-4"><label class="form-label" for="type">Type</label><select id="type" name="type" class="form-select" required>@foreach(['apartment','house','villa','land','commercial'] as $type)<option value="{{ $type }}" @selected(old('type',$property->type ?? '') === $type)>{{ ucfirst($type) }}</option>@endforeach</select></div><div class="col-md-4"><label class="form-label" for="transaction_type">Transaction</label><select id="transaction_type" name="transaction_type" class="form-select" required>@foreach(['sale','rent'] as $type)<option value="{{ $type }}" @selected(old('transaction_type',$property->transaction_type ?? '') === $type)>{{ ucfirst($type) }}</option>@endforeach</select></div><div class="col-md-4"><label class="form-label" for="status">Status</label><select id="status" name="status" class="form-select" required>@foreach(['available','rented','sold'] as $status)<option value="{{ $status }}" @selected(old('status',$property->status ?? 'available') === $status)>{{ ucfirst($status) }}</option>@endforeach</select></div><div class="col-md-3"><label class="form-label" for="price">Price</label><input id="price" type="number" min="0" step="0.01" name="price" value="{{ old('price',$property->price ?? '') }}" class="form-control" required></div><div class="col-md-3"><label class="form-label" for="surface">Surface m²</label><input id="surface" type="number" min="0" step="0.01" name="surface" value="{{ old('surface',$property->surface ?? '') }}" class="form-control" required></div><div class="col-md-3"><label class="form-label" for="bedrooms">Bedrooms</label><input id="bedrooms" type="number" min="0" name="bedrooms" value="{{ old('bedrooms',$property->bedrooms ?? '') }}" class="form-control"></div><div class="col-md-3"><label class="form-label" for="bathrooms">Bathrooms</label><input id="bathrooms" type="number" min="0" name="bathrooms" value="{{ old('bathrooms',$property->bathrooms ?? '') }}" class="form-control"></div><div class="col-md-8"><label class="form-label" for="address">Address</label><input id="address" name="address" value="{{ old('address',$property->address ?? '') }}" class="form-control" required></div>
<div class="col-md-4"><label class="form-label" for="postal_code">Postal code</label><input id="postal_code" name="postal_code" value="{{ old('postal_code',$property->postal_code ?? '') }}" class="form-control"></div>
<div class="col-md-6"><label class="form-label" for="latitude">Latitude</label><input id="latitude" type="number" name="latitude" value="{{ old('latitude',$property->latitude ?? '') }}" class="form-control" min="-90" max="90" step="0.0000001" readonly></div>
<div class="col-md-6"><label class="form-label" for="longitude">Longitude</label><input id="longitude" type="number" name="longitude" value="{{ old('longitude',$property->longitude ?? '') }}" class="form-control" min="-180" max="180" step="0.0000001" readonly></div>
<div class="col-12">
    <div class="d-flex justify-content-between align-items-center mb-2">
        <label class="form-label mb-0">Property location</label>
        <button type="button" id="clearPropertyLocation" class="btn btn-outline-secondary btn-sm">Clear location</button>
    </div>
    <div class="position-relative overflow-hidden rounded" style="width:100%;border:1px solid var(--line)">
        <div id="propertyLocationMap" style="width:100%;height:360px"></div>
    </div>
    <div class="form-text">Click the map or drag the marker to set the property location.</div>
</div>
</div>

@pushOnce('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
(() => {
    const latitudeInput = document.getElementById('latitude');
    const longitudeInput = document.getElementById('longitude');
    const mapElement = document.getElementById('propertyLocationMap');
    if (!mapElement || typeof L === 'undefined') return;

    const initialLatitude = Number.parseFloat(latitudeInput.value);
    const initialLongitude = Number.parseFloat(longitudeInput.value);
    const hasCoordinates = Number.isFinite(initialLatitude) && Number.isFinite(initialLongitude);
    const tunisiaBounds = L.latLngBounds([30.20, 7.40], [37.55, 11.70]);
    const map = L.map(mapElement, { minZoom: 6, maxBounds: tunisiaBounds, maxBoundsViscosity: 1 }).setView(hasCoordinates ? [initialLatitude, initialLongitude] : [34.0, 9.5], hasCoordinates ? 14 : 6);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    let marker = null;

    const setLocation = (latitude, longitude) => {
        latitudeInput.value = latitude.toFixed(7);
        longitudeInput.value = longitude.toFixed(7);
        if (marker) marker.setLatLng([latitude, longitude]);
        else {
            marker = L.marker([latitude, longitude], { draggable: true }).addTo(map);
            marker.on('dragend', event => {
                const position = event.target.getLatLng();
                setLocation(position.lat, position.lng);
            });
        }
    };

    if (hasCoordinates) setLocation(initialLatitude, initialLongitude);

    map.on('click', event => {
        if (tunisiaBounds.contains(event.latlng)) {
            setLocation(event.latlng.lat, event.latlng.lng);
        }
    });

    document.getElementById('clearPropertyLocation')?.addEventListener('click', () => {
        latitudeInput.value = '';
        longitudeInput.value = '';
        if (marker) {
            map.removeLayer(marker);
            marker = null;
        }
    });

    requestAnimationFrame(() => map.invalidateSize());
    window.addEventListener('resize', () => map.invalidateSize(), { passive: true });
})();
</script>
@endpushOnce
