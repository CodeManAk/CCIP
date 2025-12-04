@extends('layouts.admin')

@section('content')

<div class="container">

    <h2 class="mb-3">Edit Case</h2>

    {{-- ================= CASE INFORMATION ================ --}}
    <form action="{{ route('admin.cases.update', $case->id) }}" method="POST">
        @csrf @method('PUT')

        <div class="card p-3 mb-4">
            <div class="row">
                <div class="col-md-6">
                    <label>Case Number</label>
                    <input type="text" class="form-control" name="case_number" value="{{ $case->case_number }}" required>
                </div>

                <div class="col-md-6">
                    <label>Title</label>
                    <input type="text" class="form-control" name="title" value="{{ $case->title }}">
                </div>

                <div class="col-md-6 mt-2">
                    <label>Case Type</label>
                    <select name="case_type_id" class="form-control" required>
                        @foreach($caseTypes as $type)
                            <option value="{{ $type->id }}" @if($case->case_type_id == $type->id) selected @endif>
                                {{ $type->type_name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6 mt-2">
                    <label>Year</label>
                    <input type="number" name="year" class="form-control" value="{{ $case->year }}" required>
                </div>

                <div class="col-md-6 mt-2">
                    <label>Filing Date</label>
                    <input type="date" name="filing_date" class="form-control" value="{{ $case->filing_date }}">
                </div>

                <div class="col-md-6 mt-2">
                    <label>Status</label>
                    <select name="status" class="form-control" required>
                        <option value="pending" @if($case->status=='pending') selected @endif>Pending</option>
                        <option value="disposed" @if($case->status=='disposed') selected @endif>Disposed</option>
                    </select>
                </div>

                <div class="col-md-6 mt-2">
                    <label>Is Public</label>
                    <select name="isPublic" class="form-control">
                        <option value="1" @if($case->isPublic) selected @endif>Yes</option>
                        <option value="0" @if(!$case->isPublic) selected @endif>No</option>
                    </select>
                </div>

                <div class="col-12 mt-2">
                    <label>Description</label>
                    <textarea name="description" class="form-control" rows="4">{{ $case->description }}</textarea>
                </div>
            </div>

            <button type="submit" class="btn btn-success mt-3">Save Changes</button>
        </div>
    </form>



    {{-- ================= HEARING SECTION ================= --}}
    <h3 class="mt-4">Hearings</h3>
    
    <div class="card p-3 mb-3">
        <form id="addHearingForm">

            <input type="hidden" name="case_id" value="{{ $case->id }}">

            <div class="row">
                <div class="col-md-4">
                    <label>Hearing Date</label>
                    <input type="date" name="hearing_date" class="form-control" required>
                </div>

                <div class="col-md-6">
                    <label>Notes</label>
                    <input type="text" name="notes" class="form-control">
                </div>

                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">Add</button>
                </div>
            </div>
        </form>
    </div>


    {{-- ================= HEARING TABLE ================= --}}
    <table class="table table-bordered" id="hearingTable">
        <thead>
        <tr>
            <th>Date</th>
            <th>Notes</th>
            <th width="90">Action</th>
        </tr>
        </thead>
        <tbody>
        @foreach($case->hearings as $h)
            <tr id="row-{{ $h->id }}">
                <td>{{ $h->hearing_date }}</td>
                <td>{{ $h->notes }}</td>
                <td>
                    <button class="btn btn-danger btn-sm deleteHearing"
                            data-id="{{ $h->id }}">Delete</button>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>

</div>



{{-- ================= AJAX SCRIPTS ================= --}}
<script>
    // ADD HEARING AJAX
    document.getElementById('addHearingForm').addEventListener('submit', function(e){
        e.preventDefault();

        let formData = new FormData(this);
        
        fetch("{{ route('admin.cases.hearings.store', $case->id) }}",{
            method:"POST",
            headers:{ "X-CSRF-TOKEN":"{{ csrf_token() }}" },
            body: formData
        })
        .then(res=>res.json())
        .then(data=>{
            if(data.success){
                let row = `
                <tr id="row-${data.hearing.id}">
                    <td>${data.hearing.hearing_date}</td>
                    <td>${data.hearing.notes ?? ''}</td>
                    <td>
                        <button class='btn btn-danger btn-sm deleteHearing' data-id='${data.hearing.id}'>Delete</button>
                    </td>
                </tr>`;

                document.querySelector("#hearingTable tbody").insertAdjacentHTML("afterbegin",row);
                this.reset();
            }
        });
    });



    // DELETE HEARING AJAX
    document.addEventListener('click',function(e){
        if(e.target.classList.contains('deleteHearing')){
            let id = e.target.dataset.id;

            if(confirm("Delete hearing?")===false) return;

            fetch("/admin/hearings/"+id,{
                method:"DELETE",
                headers:{ "X-CSRF-TOKEN":"{{ csrf_token() }}" }
            })
            .then(res=>res.json())
            .then(data=>{
                if(data.success){
                    document.getElementById("row-"+id).remove();
                }
            });
        }
    });

</script>


@endsection
