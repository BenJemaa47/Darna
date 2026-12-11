@extends('layouts.app')

@section('title', 'Verify email')

@section('content')
<div class="row justify-content-center align-items-center min-vh-75">
    <div class="col-md-7 col-lg-5">
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-body p-4 p-md-5 text-center">
                <p class="section-kicker mb-1">One more step</p>
                <h1 class="serif fs-2 mb-3">Verify your email</h1>
                <p class="text-muted">Before continuing, please verify your email address using the link we sent you.</p>

                @if (session('status') === 'verification-link-sent')
                    <div class="alert alert-success">A new verification link has been sent to your email address.</div>
                @endif

                <div class="d-flex flex-column flex-sm-row justify-content-center gap-2 mt-4">
                    <form method="POST" action="{{ route('verification.send') }}">
                        @csrf
                        <button type="submit" class="btn btn-darna">Resend verification email</button>
                    </form>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-outline-secondary">Sign out</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
