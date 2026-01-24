@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Search results for "{{ $q }}"</h3>
    @if($cases->count())
        <ul class="list-group">
        @foreach($cases as $case)
            <li class="list-group-item">
                <strong>{{ $case->case_number }}</strong> — {{ $case->title }}
                <a href="{{ route('public.case', $case->id) }}" class="float-end">View</a>
            </li>
        @endforeach
        </ul>
        <div class="mt-3">{{ $cases->links() }}</div>
    @else
        <div class="alert alert-info">No cases found.</div>
    @endif
</div>
@endsection
