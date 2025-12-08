@extends('client.layout')

@section('content')

<link rel="stylesheet" href="{{ asset('assets/css/client-register.css') }}">



<div class="row g-0 register-card mx-auto" style="max-width:900px;">

    <!-- LEFT SIDE FORM -->
    <div class="col-md-6 register-left">
        <div class="text-primary fw-bold text-center mb-3" style="font-size: 28px;">
            📝 Create Account
        </div>

        @if(session('success'))
            <div class="alert alert-success text-center">{{ session('success') }}</div>
        @endif

        <form action="{{ route('client.register.submit') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label fw-semibold">Full Name</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-person"></i></span>
                    <input type="text" name="name" class="form-control" required placeholder="Enter full name">
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Email</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                    <input type="email" name="email" class="form-control" required placeholder="Enter email">
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Password</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-lock"></i></span>
                    <input type="password" name="password" class="form-control" required placeholder="Create password">
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Confirm Password</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-shield-check"></i></span>
                    <input type="password" name="password_confirmation" class="form-control" required placeholder="Confirm password">
                </div>
            </div>

            <button class="btn btn-primary register-btn">Register</button>
        </form>

        <div class="text-center mt-3">
            <p class="m-0">Already have an account?</p>
            <a href="{{ route('client.login') }}">
                <button class="login-btn mt-2">
                    <i class="bi bi-box-arrow-in-right"></i> Login
                </button>
            </a>
        </div>
    </div>

    <!-- RIGHT SIDE VISUAL -->
    <div class="col-md-6 register-right">
        <div class="court-image-box">
            <span></span>
        </div>
    </div>

</div>

@endsection
