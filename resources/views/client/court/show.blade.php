@extends('client.layout')

@section('content')
<div class="container py-3">

    <h3 class="fw-bold mb-3">Court Details</h3>

    <div class="card mb-4 shadow-sm">
        <div class="card-header bg-primary text-white fw-bold">
            Court Information
        </div>
        <div class="card-body">
            <table class="table table-borderless">
                <tr>
                    <th>ID</th>
                    <td>{{ $court->id }}</td>
                </tr>
                <tr>
                    <th>Name</th>
                    <td>{{ $court->name }}</td>
                </tr>
                <tr>
                    <th>Type</th>
                    <td>{{ $court->type }}</td>
                </tr>
                <tr>
                    <th>Location</th>
                    <td>{{ $court->location }}</td>
                </tr>
                <tr>
                    <th>Created At</th>
                    <td>{{ $court->created_at }}</td>
                </tr>
                <tr>
                    <th>Last Updated</th>
                    <td>{{ $court->updated_at }}</td>
                </tr>
            </table>
        </div>
    </div>

    <!-- Judges Section -->
    <div class="card shadow-sm">
        <div class="card-header bg-success text-white fw-bold">
            Assigned Judges 👨‍⚖️
        </div>

        <div class="card-body">

            @if($court->judges->count() > 0)
            <table class="table table-striped align-middle">
    <thead class="table-dark">
        <tr>
            <th>#</th>
            <th>Name</th>
            <th>Code</th>
            <th>Designation</th>
            <th>Experience</th>
            <th>Appointed Date</th>
            <th>Retirement Status</th>
            <th>Email</th>
            <th>Phone</th>
        </tr>
    </thead>
    <tbody>
        @forelse($court->judges as $judge)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $judge->name }}</td>
            <td>{{ $judge->code ?? '—' }}</td>
            <td>{{ $judge->designation ?? 'Judge' }}</td>
            <td>{{ $judge->experience_years ? $judge->experience_years.' years' : '—' }}</td>
            <td>{{ $judge->appointed_at ? \Carbon\Carbon::parse($judge->appointed_at)->format('d M, Y') : '—' }}</td>
            <td>{{ $judge->retired_at ? \Carbon\Carbon::parse($judge->retired_at)->format('d M, Y') : 'Active' }}</td>
            <td>{{ $judge->email ?? 'Not Provided' }}</td>
            <td>{{ $judge->phone ?? 'Not Provided' }}</td>
        </tr>
        @empty
        <tr>
            <td colspan="9" class="text-center text-muted">No judges assigned.</td>
        </tr>
        @endforelse
    </tbody>
</table>

            @else
            <div class="alert alert-warning text-center">
                No judges assigned to this court.
            </div>
            @endif

        </div>
    </div>

    <a href="{{ route('client.courts.index') }}" class="btn btn-secondary mt-4">
        ← Back to Courts
    </a>

</div>
@endsection