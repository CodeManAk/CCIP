<div>

    @extends('layouts.admin')

    @section('content')

        <a href="{{ route('admin.cases.index') }}" class="btn btn-secondary mb-5">Back</a>
        <h3>Case Details</h3>

        <table class="table table-bordered">
            <tr>
                <th>ID</th>
                <td>{{ $case->id }}</td>
            </tr>
            <tr>
                <th>Case Title</th>
                <td>{{ $case->title }}</td>
            </tr>
            <tr>
                <th>Description</th>
                <td>{{ $case->description }}</td>
            </tr>
            <tr>
                <th>Status</th>
                <td>{{ $case->status }}</td>
            </tr>
            <tr>
                <th>Created At</th>
                <td>{{ $case->created_at }}</td>
            </tr>
        </table>

        <div class="container p-5">
            <div class="row justify-content-center align-items-center">
                <div class="col-md-8">
                    <h2>Case Title : {{ $case->title }}</h2>

                    <table class="table table-bordered">

                        {{-- Loop through main array --}}
                        @foreach ($parties as $type => $items)

                            <tr>
                                <th colspan="2" class="bg-dark text-white text-center">
                                    {{ strtoupper($type) }}
                                </th>
                            </tr>

                            @forelse ($items as $p)
                                <tr>
                                    <td width="200"><b>Name</b></td>
                                    <td>{{ $p->party_name }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="2" class="text-center text-muted">No {{ $type }} added</td>
                                </tr>
                            @endforelse

                        @endforeach

                    </table>

                    <a href="{{ route('admin.party.create', $case->id) }}" class="btn btn-primary">Add Party</a>
                </div>
            </div>


        </div>


        <div class="mb-3">


            <a href="{{ route('admin.case.hearing.create', $case->id) }}" class="btn btn-success btn-sm">
                Add Hearing
            </a>

            <a href="{{ route('admin.case.judgement.create', $case->id) }}" class="btn btn-warning btn-sm">
                Add Judgement
            </a>
        </div>


    @endsection

</div>