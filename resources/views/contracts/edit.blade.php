@extends('layouts.app')
@section('title', 'Edit contract')
@section('content')
<h1 class="serif mb-4">Edit contract</h1>
<div class="dashboard-card p-4">
    @if($errors->any())<div class="alert alert-danger">@foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div>@endif
    <form method="POST" action="{{ route('contracts.update',$contract) }}">@csrf @method('PUT')
        @include('contracts.form')
        <button class="btn btn-darna mt-3">Save contract</button>
    </form>
</div>
@endsection
