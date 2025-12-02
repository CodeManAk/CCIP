@extends('layouts.admin')

@section('content')
<div class="container p-4">
    <h2>All Parties</h2>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>#</th>
                <th>Party Name</th>
                <th>Party Type</th>
                <th>Case Title</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>
            @foreach($parties as $party)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $party->party_name }}</td>
                <td>{{ ucfirst($party->party_type) }}</td>
                <td>{{ $party->case->title ?? 'N/A' }}</td>
                <td>
                    <a href="{{ route('admin.party.show', $party->id) }}" class="btn btn-info btn-sm">View</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
