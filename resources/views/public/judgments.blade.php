@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Judgments</h2>
    <table class="table">
        <thead>
            <tr>
                <th>Case</th>
                <th>Title</th>
                <th>Date</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @foreach($judgments as $j)
                <tr>
                    <td>{{ $j->case->case_number ?? '' }}</td>
                    <td>{{ $j->title }}</td>
                    <td>{{ $j->judgment_date }}</td>
                    <td>
                        @if($j->file_path)
                            <a href="{{ route('public.judgment.download', $j->id) }}" class="btn btn-sm btn-primary">Download</a>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    {{ $judgments->links() }}
</div>
@endsection
