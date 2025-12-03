@extends('layouts.admin')

@section('content')
<a href="{{ url('admin/dashboard') }}" class="btn btn-secondary mb-5">Back</a>
    <h1>Cases</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <a href="{{ route('admin.cases.create') }}" class="btn btn-primary mb-3">Add New Case</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Case Number</th>
                <th>Title</th>
                <th>Type</th>
                <th>Year</th>
                <th>Status</th>
                <th>Filing Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($cases as $case)
                <tr>
                    <td>{{ $case->case_number }}</td>
                    <td>{{ $case->title }}</td>
                    <td>{{ $case->caseType->type_name ?? 'N/A' }}</td>
                    <td>{{ $case->year }}</td>
                    <td>{{ ucfirst($case->status) }}</td>
                    <td>{{ $case->filing_date }}</td>
                    <td>
                        <a href="{{ route('admin.case.view', Crypt::encrypt($case->id)) }}" class="btn btn-sm btn-info">View</a>

                        <a href="{{ route('admin.cases.edit', $case->id) }}" class="btn btn-sm btn-warning">Edit</a>
                        {{-- for delete data but i put this delete inside view blade bec its sensitive here --}}
                        {{-- <form action="{{ route('admin.cases.destroy', $case->id) }}" method="POST"
                            style="display:inline-block;">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger" onclick="return confirm('Delete this case?')">Delete</button>
                        </form> --}}
                    </td>



                </tr>
            @empty
                <tr>
                    <td colspan="7">No cases found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="paginationDiv">

    {{ $cases->links('pagination::bootstrap-5') }}
</div>
@endsection