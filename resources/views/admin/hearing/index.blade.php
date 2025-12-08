@extends('layouts.admin')

@section('content')
    <div class="container">

        <div class="d-flex justify-content-between mb-3">
            <h2>Hearing List</h2>

        </div>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <table class="table table-bordered" id="hearingTable">
            <thead class="bg-light">
                <tr>
                    {{-- <th>ID</th> --}}
                    <th>Case Title</th>
                    <th width="120">Is Next</th>
                    <th>Hearing Date</th>
                    <th>Hearing Notes</th>
                    <th width="180px">Actions</th>
                </tr>
            </thead>
        </table>

        <div class="modal" tabindex="-1" role="dialog" id="hearingDescription">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <div class="col-md-6">
                            <h5 class="modal-title"></h5>
                        </div>
                        <div class="col-md-6 justify-content-end d-flex">
                            <button type="button" class="close-modal" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    </div>
                    <div class="modal-body">
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>

        $(document).ready(function () {
            $('#hearingTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('admin.hearing.index') }}",
                columns: [
                    // { data: 'id', name: 'id', orderable: true, searchable: true },
                    { data: 'title', name: 'title', orderable: true, searchable: true },
                    { data: 'is_next', name: 'is_next', orderable: true, searchable: false },
                    { data: 'hearing_date', name: 'hearing_date', orderable: true, searchable: false },
                    { data: 'notes', name: 'notes', orderable: false, searchable: true },
                    { data: 'action', name: 'action', orderable: false, searchable: false },
                ]
            });

            $('body').on('click', '#description', function () {
                var id = $(this).data('id');
                $.ajax({
                    url: "{{ route('admin.hearing.description') }}",
                    type: 'POST',
                    data: {
                        _token: "{{ csrf_token() }}",
                        id: id
                    },
                    success: function (response) {
                        if (response.status === 'error') {
                            alert(response.notes);
                            return;
                        }
                        $('#hearingDescription .modal-title').text(response.data.case_id);
                        $('#hearingDescription .modal-body').html('<p>' + response.data.notes + '</p>');
                        $('#hearingDescription').modal('show');
                    },
                    error: function () {
                        alert('Error retrieving notes.');
                    }
                });
            });

            $('body').on('click', '.close-modal', function () {
                $('#hearingDescription').modal('hide');
            });
        });


        // delete function
        function deleteJudge(id) {
            if (confirm("Are you sure?")) {
                $.ajax({
                    url: "/admin/hearing/" + id,
                    type: "DELETE",
                    data: { _token: "{{ csrf_token() }}" },
                    success: function () {
                        $('#judgeTable').DataTable().ajax.reload();
                    }
                });
            }
        }
    </script>
@endsection