@extends('layouts.admin')
@section('title', 'Admin dashboard')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div><p class="section-kicker mb-1">Administration</p><h1 class="serif mb-0">Admin dashboard</h1></div>
    <a class="btn btn-darna" href="{{ route('admin.users.index') }}">Manage users</a>
</div>

<div class="row g-3 mb-4">
@foreach([
['Users', $statistics['total_users'], 'users'], ['Owners', $statistics['owners'], 'people'], ['Clients', $statistics['clients'], 'people'], ['Properties', $statistics['total_properties'], 'buildings'],
['Available', $statistics['available_properties'], 'status'], ['Pending visits', $statistics['pending_visits'], 'calendar'], ['Accepted visits', $statistics['accepted_visits'], 'calendar'], ['Active contracts', $statistics['active_contracts'], 'contracts']
] as [$label,$value,$icon])
<div class="col-6 col-lg-3"><div class="dashboard-card p-3 h-100"><p class="text-muted mb-1 small">{{ $label }}</p><h2 class="serif mb-0">{{ number_format($value) }}</h2></div></div>
@endforeach
</div>

<div class="row g-4 mb-4">
<div class="col-lg-3"><div class="dashboard-card p-3 h-100"><h2 class="serif fs-5">Properties by status</h2><canvas id="propertyStatusChart"></canvas></div></div>
<div class="col-lg-3"><div class="dashboard-card p-3 h-100"><h2 class="serif fs-5">Properties by type</h2><canvas id="propertyTypeChart"></canvas></div></div>
<div class="col-lg-3"><div class="dashboard-card p-3 h-100"><h2 class="serif fs-5">Contracts by type</h2><canvas id="contractTypeChart"></canvas></div></div>
<div class="col-lg-3"><div class="dashboard-card p-3 h-100"><h2 class="serif fs-5">Properties by transaction</h2><canvas id="propertyTransactionChart"></canvas></div></div>
</div>

<div class="row g-4 mb-4">
<div class="col-lg-7"><div class="dashboard-card p-3 h-100"><h2 class="serif fs-5">Visit requests — 30 days</h2><canvas id="visitChart"></canvas></div></div>
<div class="col-lg-5"><div class="dashboard-card p-3 h-100"><h2 class="serif fs-5">Properties created — 12 months</h2><canvas id="monthlyPropertyChart"></canvas></div></div>
</div>

<div class="row g-4 mb-4">
<div class="col-lg-4"><div class="dashboard-card p-3"><h2 class="serif fs-5">Recent properties</h2>@forelse($recentProperties as $property)<div class="border-top py-2"><strong>{{ $property->title }}</strong><div class="small text-muted">{{ $property->city }} · {{ ucfirst($property->status) }}</div></div>@empty<p class="text-muted mb-0">No properties yet.</p>@endforelse</div></div>
<div class="col-lg-4"><div class="dashboard-card p-3"><h2 class="serif fs-5">Recent visits</h2>@forelse($recentVisits as $visit)<div class="border-top py-2"><strong>{{ $visit->property->title }}</strong><div class="small text-muted">{{ $visit->client->name }} · {{ ucfirst($visit->status) }}</div></div>@empty<p class="text-muted mb-0">No visits yet.</p>@endforelse</div></div>
<div class="col-lg-4"><div class="dashboard-card p-3"><h2 class="serif fs-5">Recent contracts</h2>@forelse($recentContracts as $contract)<div class="border-top py-2"><strong>{{ $contract->property->title }}</strong><div class="small text-muted">{{ $contract->client->name }} · {{ ucfirst($contract->status) }}</div></div>@empty<p class="text-muted mb-0">No contracts yet.</p>@endforelse</div></div>
</div>

<div class="row g-3"><div class="col-md-3"><a class="dashboard-card d-block p-3 h-100 text-link" href="{{ route('properties.index') }}">Properties →</a></div><div class="col-md-3"><a class="dashboard-card d-block p-3 h-100 text-link" href="{{ route('visits.index') }}">Visits →</a></div><div class="col-md-3"><a class="dashboard-card d-block p-3 h-100 text-link" href="{{ route('contracts.index') }}">Contracts →</a></div><div class="col-md-3"><a class="dashboard-card d-block p-3 h-100 text-link" href="{{ route('admin.users.index') }}">Users →</a></div></div>

@push('scripts')
<script>
const chartColors=['#31574b','#c8a86b','#78827c','#d66b5b','#92a89d'];
new Chart(document.getElementById('propertyStatusChart'),{type:'doughnut',data:{labels:@json($propertiesByStatus->keys()),datasets:[{data:@json($propertiesByStatus->values()),backgroundColor:chartColors}]},options:{plugins:{legend:{position:'bottom'}}}});
new Chart(document.getElementById('propertyTypeChart'),{type:'bar',data:{labels:@json($propertiesByType->keys()),datasets:[{label:'Properties',data:@json($propertiesByType->values()),backgroundColor:'#31574b'}]},options:{plugins:{legend:{display:false}},scales:{y:{beginAtZero:true,ticks:{precision:0}}}}});
new Chart(document.getElementById('contractTypeChart'),{type:'pie',data:{labels:@json($contractsByType->keys()),datasets:[{data:@json($contractsByType->values()),backgroundColor:['#31574b','#c8a86b']}]},options:{plugins:{legend:{position:'bottom'}}}});
new Chart(document.getElementById('visitChart'),{type:'line',data:{labels:@json($visitsOverTime->pluck('date')),datasets:[{label:'Visit requests',data:@json($visitsOverTime->pluck('total')),borderColor:'#31574b',backgroundColor:'rgba(49,87,75,.12)',fill:true,tension:.3}]},options:{scales:{y:{beginAtZero:true,ticks:{precision:0}}}}});
new Chart(document.getElementById('monthlyPropertyChart'),{type:'bar',data:{labels:@json($monthlyProperties->pluck('month')),datasets:[{label:'Properties',data:@json($monthlyProperties->pluck('total')),backgroundColor:'#c8a86b'}]},options:{plugins:{legend:{display:false}},scales:{y:{beginAtZero:true,ticks:{precision:0}}}}});
new Chart(document.getElementById('propertyTransactionChart'),{type:'doughnut',data:{labels:@json($propertiesByTransaction->keys()),datasets:[{data:@json($propertiesByTransaction->values()),backgroundColor:['#31574b','#c8a86b']}]},options:{plugins:{legend:{position:'bottom'}}}});
</script>
@endpush
@endsection
