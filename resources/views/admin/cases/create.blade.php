
    @extends('layouts.admin')

    @section('content')
    <div class="container col-md-3">
        <h1>Add New Case</h1>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.cases.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="case_number" class="form-label">Case Number</label>
                <input type="text" name="case_number" id="case_number" class="form-control" value="{{ old('case_number') }}"
                    required>
            </div>

            <div class="mb-3">
                <label for="title" class="form-label">Case Title</label>
                <input type="text" name="title" id="title" class="form-control" value="{{ old('title') }}" required>
            </div>

            <div class="mb-3">
                <label for="case_type_id" class="form-label">Case Type</label>
                <select name="case_type_id" id="case_type_id" class="form-control" required>
                    <option value="">-- Select Case Type --</option>
                    @foreach($caseTypes as $type)
                        <option value="{{ $type->id }}" {{ old('case_type_id') == $type->id ? 'selected' : '' }}>
                            {{ $type->type_name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label for="year" class="form-label">Year</label>
                <input type="number" name="year" id="year" class="form-control" value="{{ old('year', date('Y')) }}"
                    required>
            </div>

            <div class="mb-3">
                <label for="filing_date" class="form-label">Filing Date</label>
                <input type="date" name="filing_date" id="filing_date" class="form-control"
                    value="{{ old('filing_date', date('Y-m-d')) }}" required>
            </div>

            <div class="mb-3">
                <label for="status" class="form-label">Status</label>
                <select name="status" id="status" class="form-control" required>
                    <option value="pending" {{ old('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="disposed" {{ old('status') == 'disposed' ? 'selected' : '' }}>Disposed</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label d-block">Is Public</label>

                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="isPublic" id="isPublicTrue" value="1" {{ old('isPublic', '1') == '1' ? 'checked' : '' }}>
                    <label class="form-check-label" for="isPublicTrue">True</label>
                </div>

                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="isPublic" id="isPublicFalse" value="0" {{ old('isPublic') == '0' ? 'checked' : '' }}>
                    <label class="form-check-label" for="isPublicFalse">False</label>
                </div>
            </div>

            <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <textarea name="description" id="description" rows="4"
                    class="form-control">{{ old('description') }}</textarea>
            </div>

            <button type="submit" class="btn btn-primary">Add Case</button>
            <a href="{{ route('admin.cases.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
        </div>
    @endsection

