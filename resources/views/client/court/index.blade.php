@extends('client.layout')

@section('content')
<div class="container py-3">

    <h3 class="fw-bold mb-4">Court List</h3>

    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white fw-bold">
            Available Courts
        </div>

        <div class="card-body">

            @if($court->count() > 0)

                <table class="table table-hover table-bordered align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>#</th>
                            <th>Court Name</th>
                            <th>Type</th>
                            <th>Location</th>
                            <th width="120">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($court as $c)
                            <tr>
                                <td>{{ $c->id }}</td>
                                <td>{{ $c->name }}</td>
                                <td>{{ $c->type }}</td>
                                <td>{{ $c->location }}</td>
                                <td>
                                    <a href="{{ route('client.courts.show', $c->id) }}" 
                                       class="btn btn-info btn-sm">
                                        👁 View
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <!-- Pagination -->
                <div class="mt-3 d-flex justify-content-center">
                    {{ $court->links() }}
                </div>

            @else
                <div class="alert alert-warning text-center">
                    No courts found.
                </div>
            @endif

        </div>
    </div>

</div>
@endsection
