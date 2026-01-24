@extends('layouts.app')

@section('content')
<div class="container">
    <h2>{{ $case->case_number }} — {{ $case->title }}</h2>
    <p><strong>Status:</strong> {{ $case->status }}</p>

    <h4>Parties</h4>
    <ul>
        @foreach($case->parties as $p)
            <li>{{ $p->name }} ({{ $p->role ?? '' }})</li>
        @endforeach
    </ul>

    <h4>Latest Judgment</h4>
    @if($case->judgment)
        <p><strong>{{ $case->judgment->title }}</strong></p>
        <p>{{ \Illuminate\Support\Str::limit($case->judgment->summary, 300) }}</p>
        @if($case->judgment->file_path)
            <a href="{{ route('public.judgment.download', $case->judgment->id) }}" class="btn btn-sm btn-primary">Download PDF</a>
        @endif
    @else
        <div class="alert alert-secondary">No judgment published for this case.</div>
    @endif
</div>
@endsection
