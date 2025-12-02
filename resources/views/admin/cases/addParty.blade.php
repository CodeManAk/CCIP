<div>
    @extends('layouts.admin')
    @section('content')
        <div class="container p-5">
            <div class="row justify-content-center align-items-center">
                <div class="col-md-6">

                    <div class="card p-5">
                        <h2>Add New Party for :<b>{{ $cases->title }}</b></h2>

                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul>
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('admin.party.store', $cases->id) }}">
                            @csrf

                            <div class="mb-3">
                                <label for="pName" class="form-label">Party Name</label>
                                <input type="pName" class="form-control" id="pName" name="pName" required
                                    value="{{ old('pName') }}">
                            </div>

                            <div class="mb-3">
                                <label for="partyType" class="form-label">Party Type</label>
                                <select name="partyType" id="partyType" class="form-control" required>
                                    <option value="" disabled>-- Select Party Type --</option>

                                    <option value="petitioner">Petitioner</option>
                                    <option value="respondent">Respondent</option>

                                    </option>

                                </select>
                            </div>



                            <button type="submit" class="btn btn-primary">Create Party</button>
                            <a href="{{ route('admin.case.view', Crypt::encrypt($cases->id)) }}" class="btn btn-secondary">Cancel</a>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    @endsection
</div>