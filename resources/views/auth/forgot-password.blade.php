@extends('layouts.app')

@section('title', 'Forgot password')

@section('content')
<div class="row justify-content-center align-items-center min-vh-75">
    <div class="col-md-6 col-lg-4">
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-body p-4 p-md-5">
                <p class="section-kicker mb-1">Password recovery</p>
                <h1 class="serif fs-2 mb-3">Forgot your password?</h1>
                <p class="text-muted mb-4">Enter your email and we'll send you a password reset link.</p>

                @if (session('status'))
                    <div class="alert alert-success">{{ session('status') }}</div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger">
                        @foreach ($errors->all() as $error)<div>{{ $error }}</div>@endforeach
                    </div>
                @endif

                <form method="POST" action="{{ route('password.email') }}">
                    @csrf
                    <div class="mb-4">
                        <label for="email" class="form-label">Email address</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" class="form-control" required autofocus>
                    </div>
                    <button type="submit" class="btn btn-darna w-100">Send reset link</button>
                </form>

                <p class="text-center mt-4 mb-0"><a class="text-link" href="{{ route('login') }}">Back to sign in</a></p>
            </div>
        </div>
    </div>
</div>
@endsection
