@extends('client.layout')

@section('content')
<div class="hero-section py-5 text-center bg-dark text-white" style="background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('https://images.unsplash.com/photo-1589829545856-d10d557cf95f?auto=format&fit=crop&w=1350&q=80'); background-size: cover; border-radius: 0 0 50px 50px;">
    <div class="container py-5">
        <h1 class="display-4 fw-bold">CCIP Public Search</h1>
        <p class="lead">Search case status, daily orders, and final judgments.</p>
        
        <div class="row justify-content-center mt-4">
            <div class="col-md-8">
                <div class="input-group input-group-lg shadow">
                    <select class="form-select w-25" id="searchType">
                        <option value="case_no">Case Number</option>
                        <option value="party">Party Name</option>
                    </select>
                    <input type="text" class="form-control" placeholder="Enter search keywords..." id="publicSearchInput">
                    <button class="btn btn-primary px-4" id="btnPublicSearch">Search</button>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container my-5">
    <div class="row g-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h5 class="fw-bold"><i class="bi bi-calendar-list text-primary me-2"></i>Daily Cause List</h5>
                    <p class="text-muted small">Check today's scheduled hearings across all courts.</p>
                    <a href="#" class="btn btn-sm btn-outline-primary">View List</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h5 class="fw-bold"><i class="bi bi-file-earmark-pdf text-danger me-2"></i>Recent Judgments</h5>
                    <p class="text-muted small">Download newly released public judgments in PDF.</p>
                    <a href="#" class="btn btn-sm btn-outline-danger">Browse PDF</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-primary text-white border-0 shadow-sm h-100">
                <div class="card-body">
                    <h5 class="fw-bold"><i class="bi bi-person-lock me-2"></i>Client Portal</h5>
                    <p class="small">Are you a party to a case? Login to see private updates.</p>
                    @if(session('client_id'))
                        <a href="{{ route('client.dashboard') }}" class="btn btn-sm btn-light text-primary fw-bold">My Dashboard</a>
                    @else
                        <a href="{{ route('client.login') }}" class="btn btn-sm btn-light text-primary fw-bold">Login / Register</a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection