@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Welcome to the Court Case Info Portal</h1>
    <form method="GET" action="{{ route('public.search') }}" class="mb-4">
        <div class="input-group">
            <input type="text" name="q" class="form-control" placeholder="Search by case number or title">
            <button class="btn btn-primary">Search</button>
        </div>
    </form>

    <h3>Recent Cases</h3>
    <div class="row">
        @foreach($recentCases as $case)
            <div class="col-md-4 mb-3">
                <div class="card p-2">
                    <div class="card-body">
                        <h5>{{ $case->case_number }}</h5>
                        <p class="mb-1">{{ $case->title }}</p>
                        <a href="{{ route('public.case', $case->id) }}" class="btn btn-sm btn-outline-primary">View</a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <h3 class="mt-4">Recent Judgments</h3>
    <ul>
        @foreach($recentJudgments as $j)
            <li>{{ $j->case->case_number ?? '' }} - {{ $j->title ?? '' }} ({{ $j->judgment_date }})</li>
        @endforeach
    </ul>
</div>
@endsection
