@extends('client.layout')

@section('content')
<link rel="stylesheet" href="{{ asset('assets/css/client-login.css') }}">



<div class="row g-0 login-card mx-auto" style="max-width:900px;">

    <!-- LEFT FORM -->
    <div class="col-md-6 login-left">
        <div class="text-primary fw-bold text-center mb-3" style="font-size: 28px;">
            🔐 Client Login
        </div>

        @if(session('error'))
            <div class="alert alert-danger text-center py-2">{{ session('error') }}</div>
        @endif

        <form action="{{ route('client.login.submit') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label fw-semibold">Email</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                    <input type="email" class="form-control" name="email" required placeholder="Enter your email">
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Password</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-lock"></i></span>
                    <input type="password" class="form-control" name="password" required placeholder="Enter your password">
                </div>
            </div>

            <button type="submit" class="btn btn-primary login-btn">Login</button>
        </form>

        <div class="text-center mt-3">
            <p class="m-0">Don't have an account?</p>
            <a href="{{ route('client.register') }}">
                <button class="register-btn"><i class="bi bi-person-plus"></i> Create Account</button>
            </a>
        </div>
    </div>

    <!-- RIGHT IMAGE -->
    <div class="col-md-6 login-right">
        <div class="court-image-box">
            <span>Welcome Back</span>
        </div>
    </div>

</div>

@endsection
