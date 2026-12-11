@extends('layouts.app')
@section('title', 'Edit property')
@section('content')
<h1 class="serif mb-4">Edit property</h1>
<div class="dashboard-card p-4">
    <form method="POST" action="{{ route('properties.update',$property) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('properties.form')
        <button class="btn btn-darna mt-3">Save changes</button>
    </form>

    @if($property->contracts()->doesntExist())
        <form method="POST" action="{{ route('properties.destroy',$property) }}" class="mt-3" onsubmit="return confirm('Are you sure you want to delete this property?')">
            @csrf
            @method('DELETE')
            <button class="btn btn-outline-danger">Delete property</button>
        </form>
    @else
        <p class="text-muted mt-3 mb-0">This property cannot be deleted because it has contract history.</p>
    @endif
</div>
@endsection
