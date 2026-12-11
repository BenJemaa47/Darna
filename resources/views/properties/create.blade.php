@extends('layouts.app')
@section('title', 'Add property')
@section('content')
    <h1 class="serif mb-4">Add property</h1>
    <div class="dashboard-card p-4">
        <form method="POST" action="{{ route('properties.store') }}" enctype="multipart/form-data">
            @csrf
            @include('properties.form')
            <button class="btn btn-darna mt-3">Create property</button>
        </form>
    </div>
@endsection
