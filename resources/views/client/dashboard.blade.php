@extends('client.layout')

@section('content')

<style>
    .info-box {
        border-left: 6px solid #0d6efd;
        padding: 18px;
        border-radius: 8px;
        background: #ffffff;
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        transition: .3s;
    }
    .info-box:hover {
        transform: translateY(-6px);
    }
    .section-title {
        font-size: 20px;
        font-weight: 600;
        margin-top: 25px;
    }
    .feature-list li {
        margin-bottom: 6px;
        font-size: 15px;
    }
</style>

<h2 class="fw-bold mb-3"><i class="bi bi-house-door-fill"></i> Welcome to Court Case Information Portal</h2>

<p class="text-muted mb-4">A platform designed to make legal case information easy, fast, and transparent for the public.</p>

<!-- ABOUT SECTION -->
<div class="info-box mb-4">
    <h5 class="fw-bold"><i class="bi bi-info-circle"></i> What is this System?</h5>
    <p class="mt-2">
        The <strong>Court Case Information Portal</strong> is a digital platform developed using Laravel to allow users 
        to search court cases, view hearing schedules, track case status, and download judgments securely and easily.
    </p>
</div>

<!-- OBJECTIVES -->
<h4 class="section-title"><i class="bi bi-bullseye"></i> Project Objectives</h4>
<ul class="feature-list">
    <li>✔ Provide online access to case details and judgments.</li>
    <li>✔ Allow users to search cases by party name, year, case number, or type.</li>
    <li>✔ Support downloadable PDF judgments.</li>
    <li>✔ Ensure transparency and faster access to legal records.</li>
    <li>✔ Use secure authentication and structured case management.</li>
</ul>

<!-- SCOPE -->
<h4 class="section-title"><i class="bi bi-box-seam"></i> System Scope</h4>
<ul class="feature-list">
    <li>✔ Admin can manage hearings, case details, and judgments.</li>
    <li>✔ Users can search and view case data without logging in.</li>
    <li>✔ Judgment files can be uploaded and downloaded.</li>
    <li>✔ Advanced filtering by year and type.</li>
    <li>✔ Fully mobile-friendly and responsive UI.</li>
</ul>


<!-- FEATURES GRID -->
<h4 class="section-title"><i class="bi bi-stars"></i> Key Features</h4>

<div class="row g-3 mt-2">
    <div class="col-md-4">
        <div class="card p-3 text-center shadow-sm">
            <i class="bi bi-search fs-2 text-primary"></i>
            <h6 class="fw-bold mt-2">Smart Case Search</h6>
            <p class="text-muted small">Find cases instantly using multiple filters.</p>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card p-3 text-center shadow-sm">
            <i class="bi bi-file-earmark-pdf fs-2 text-danger"></i>
            <h6 class="fw-bold mt-2">Judgment Download</h6>
            <p class="text-muted small">Download official judgment PDFs anytime.</p>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card p-3 text-center shadow-sm">
            <i class="bi bi-shield-lock fs-2 text-success"></i>
            <h6 class="fw-bold mt-2">Secure & Reliable</h6>
            <p class="text-muted small">Built with Laravel security best practices.</p>
        </div>
    </div>
</div>

<hr>

<!-- CTA -->
<div class="text-center mt-4">
    <a href="{{ route('client.cases.index') }}" class="btn btn-primary btn-lg">
        <i class="bi bi-folder"></i> Browse All Court Cases
    </a>
</div>

@endsection
