@extends('client.layout')

@section('content')
<link rel="stylesheet" href="{{ asset('assets/css/client-dashboard.css') }}">

<!-- SEARCH AREA -->
<div class="search-box-container">
    <select class="master-dropdown">
        <option value="case">Case</option>
        <option value="court">Court</option>
        <option value="judge">Judge</option>
        <option value="lawyer">Lawyer</option>
    </select>

    <input type="text" placeholder="Search here..." class="master-input">

    <button class="search-btn">
        <i class="bi bi-search"></i>
    </button>
</div>

<!-- HERO BANNER -->
<div class="hero-banner">
    <div class="overlay"></div>
    <div class="hero-content">
        <h1 class="hero-title">CCIP</h1>
        <p class="hero-tagline">Justice • Transparency • Accessibility</p>
    </div>
</div>

<!-- WELCOME / ABOUT SECTION -->
<div class="welcome-card shadow-sm mb-4">
    <h3 class="fw-bold">Welcome to Court Case Information Portal (CCIP)</h3>
    <p class="text-muted mt-2">
        This platform provides access to legal case details, hearing updates, judgments, and related court information
        with fast and secure access.
    </p>

    <h5 class="mt-3 fw-semibold">About the System</h5>
    <p>
        CCIP enables users to search legal records using multiple filters including case type, judge name,
        party name, year, and court category. The platform modernizes access to public legal data
        while ensuring security and transparency.
    </p>

    <!-- ACTIONS -->
    <div class="mt-4 d-flex gap-3">
        <a href="{{ route('client.cases.index') }}" class="btn btn-primary btn-lg">
            <i class="bi bi-folder"></i> Browse Cases
        </a>

        <a href="#" class="btn btn-outline-dark btn-lg">
            <i class="bi bi-person-lines-fill"></i> About Us
        </a>
    </div>
</div>
@endsection
