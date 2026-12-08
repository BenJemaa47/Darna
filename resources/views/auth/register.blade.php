@extends('layouts.app')

@section('title', 'Create account')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7 col-lg-5">
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-body p-4 p-md-5">
                <p class="section-kicker mb-1">Join Darna</p>
                <h1 class="serif fs-2 mb-4">Create your account</h1>

                @if ($errors->any())
                    <div class="alert alert-danger">
                        @foreach ($errors->all() as $error)<div>{{ $error }}</div>@endforeach
                    </div>
                @endif

                <form method="POST" action="{{ route('register') }}">
                    @csrf
                    <div class="mb-3"><label for="name" class="form-label">Full name</label><input id="name" name="name" value="{{ old('name') }}" class="form-control" required></div>
                    <div class="mb-3"><label for="email" class="form-label">Email address</label><input id="email" type="email" name="email" value="{{ old('email') }}" class="form-control" required></div>
                    <div class="mb-3"><label for="phone" class="form-label">Phone <span class="text-muted">(optional)</span></label><input id="phone" name="phone" value="{{ old('phone') }}" class="form-control"></div>
                    <div class="mb-3"><label for="role" class="form-label">Register as</label><select id="role" name="role" class="form-select" required><option value="client" @selected(old('role') !== 'owner')>Client</option><option value="owner" @selected(old('role') === 'owner')>Property owner</option></select></div>
                    <div class="mb-3"><label for="password" class="form-label">Password</label><input id="password" type="password" name="password" class="form-control" required></div>
                    <div class="mb-4"><label for="password_confirmation" class="form-label">Confirm password</label><input id="password_confirmation" type="password" name="password_confirmation" class="form-control" required></div>
                    <button type="submit" class="btn btn-darna w-100">Create account</button>
                </form>

                <p class="text-center mt-4 mb-0">Already have an account? <a class="text-link" href="{{ route('login') }}">Sign in</a></p>
            </div>
        </div>
    </div>
</div>
@endsection
