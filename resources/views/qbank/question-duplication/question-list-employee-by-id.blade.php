@extends('layout.main')
@section('title', 'Question List By Employee Id ')
@section('script')
    <style>
        .custom-break {
            overflow-wrap: break-word;
            word-wrap: break-word;
            hyphens: auto;
            white-space: normal !important;
        }
    </style>

@section('main')
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">Question List By Employee Id </h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active">Question List By Employee Id </li>

                </ol>
            </div>
        </div>
    </div>
    <div class="card">
        <div class="card-body">

            <h4 class="card-title" style="text-align:end;">
                <a id="scanDuplicationButton" class="btn btn-primary mr-1" href="{{ route('dulicationAndUniqueScanQuestion') }}" rel="noopener noreferrer">Scan Duplication</a>
                <a type="button" id="delete-selected" class="btn btn-danger m-l-15"><i class="fa fa-plus-circle"></i>&nbsp;&nbsp;Archive Selected</a>
            </h4>
            @if (session('error'))
                <div id="errorMessage" class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            @if (session('success'))
                <div id="successMessage" class="alert alert-success ">
                    {{ session('success') }}
                </div>
            @endif
            <div class="table-responsive" id="table-container">
                <table id="example23" class="display nowrap table table-hover table-striped table-bordered" cellspacing="0"
                    width="100%">
                    <thead>
                        <tr>
                            <th><input type="checkbox" id="select-all"></th>
                            <th>Q.No</th>
                            <th>Question</th>
                            <th>Options</th>
                            <th>Similarty %</th>
                            <th>User Name</th>
                            <th>Program</th>
                            <th>Module Name</th>
                            <th>Status</th>
                            <th>Create At</th>
                            <th>Action</th>

                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($getQuestionByEmployeeId as $item)
                            <tr data-question-id="{{ $item->id }}">
                                <td><input type="checkbox" class="delete-checkbox" value="{{ $item->id }}"></td>
                                <td>{{ $item->id }}</td>
                                <td class="custom-break">{{ $item->question }}</td>
                                <td class="custom-break">
                                    <p style="{{ $item->optionstatus1 == 1 ? 'color: blue;' : '' }}">
                                        {{ $item->answeroption1 }}
                                    </p>
                                    <p style="{{ $item->optionstatus2 == 1 ? 'color: blue;' : '' }}">
                                        {{ $item->answeroption2 }}
                                    </p>
                                    <p style="{{ $item->optionstatus3 == 1 ? 'color: blue;' : '' }}">
                                        {{ $item->answeroption3 }}
                                    </p>
                                    <p style="{{ $item->optionstatus4 == 1 ? 'color: blue;' : '' }}">
                                        {{ $item->answeroption4 }}
                                    </p>
                                    <p style="{{ $item->optionstatus5 == 1 ? 'color: blue;' : '' }}">
                                        {{ $item->answeroption5 }}
                                    </p>


                                </td>
                                <td>{{ isset($item->percentage_similarity) ? formatToTwoDecimalsWithoutRounding($item->percentage_similarity) . '%' : '' }}
                                </td>
                                <td>{{ $item->empname }}</td>
                                <td>{{ $item->programname }}</td>
                                <td>{{ ucfirst($item->module_name) }}</td>
                                <td>{{ isset($item->duplication_status) ? ucfirst($item->duplication_status) : '' }}</td>
                                <td>{{ $item->created_at }}</td>
                                <td>
                                    <select class="status-update">
                                        <option value="duplicate"
                                            {{ $item->duplication_status == 'duplicate' ? 'selected' : '' }}>Duplicate
                                        </option>
                                        <option value="unique"
                                            {{ $item->duplication_status == 'unique' ? 'selected' : '' }}>Unique</option>
                                            <option value="archive">Archive</option>
                                    </select>
                                </td>
                            </tr>
                        @endforeach


                    </tbody>
                </table>
            </div>
        </div>
    </div>

@endsection
@section('script')

    <script src="{{ asset('public/assets/node_modules/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js') }}"></script>

    <!-- start - This is for export functionality only -->
    {{--    <script src="https://cdn.datatables.net/buttons/1.5.1/js/dataTables.buttons.min.js"></script> --}}
    {{--    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.flash.min.js"></script> --}}
    {{--    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script> --}}
    {{--    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/pdfmake.min.js"></script> --}}
    {{--    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/vfs_fonts.js"></script> --}}
    {{--    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.html5.min.js"></script> --}}
    {{--    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.print.min.js"></script> --}}
    <script type="text/javascript">

        $(document).ready(function() {

            $('#example23').DataTable({
                dom: 'Bfrtip',
                order: [
                    [0, 'desc']
                ],
                responsive: true,
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });

            // Define your change event handler function
            var updateStatusHandler = function() {
                var questionId = $(this).closest('tr').data('question-id');
                var newStatus = $(this).val();
                console.log(questionId,newStatus);
                // Send AJAX request to update status
                $.ajax({
                    url: '{{ route('question-duplication-updateStatus') }}',
                    method: 'POST',
                    data: {
                        question_id: questionId,
                        status: newStatus,
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        // Update the row if update was successful
                        var row = $('tr[data-question-id="' + questionId + '"]');
                        row.find('td:nth-child(5)').text(newStatus.charAt(0).toUpperCase() +
                            newStatus.slice(1));
                        // Update status column
                    },
                    error: function(xhr, status, error) {
                        console.error('Error updating status:', error);
                    }
                });
            };

            // Initial binding
            $('.status-update').change(updateStatusHandler);

            // Rebind after DataTable search or update
            $('#example23').on('draw.dt', function() {
                $('.status-update').off('change').on('change', updateStatusHandler);
                console.log('asdsadsad test');
            });
            // $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass('btn btn-primary mr-1');
        });
        // $('#myTable').DataTable({
        //     responsive: true
        // });

       document.getElementById('scanDuplicationButton').addEventListener('click', function(event) {
        // Prevent the default action if necessary (e.g., for Ajax requests)
        // event.preventDefault();

        // Add the 'disabled' class and set 'aria-disabled' attribute
        this.classList.add('disabled');
        this.setAttribute('aria-disabled', 'true');

        // Optionally, prevent the button from being clicked again
        this.style.pointerEvents = 'none';
        this.style.opacity = '0.65';
    });
        $(document).ready(function() {


             // multiple archive =================
               // Handle "Select All" checkbox
               $('#select-all').on('click', function() {
                    $('.delete-checkbox').prop('checked', this.checked);
                });
            // multiple selected delete
            $('#delete-selected').on('click', function() {
            var selectedIds = [];
            $('.delete-checkbox:checked').each(function() {
                selectedIds.push($(this).val());
            });
                if (selectedIds.length > 0) {
                    Swal.fire({
                        title: 'Are you sure?',
                        text: "You won't be able to revert this!",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#3085d6',
                        cancelButtonColor: '#d33',
                        confirmButtonText: 'Yes, archive it!'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            $.ajax({
                                url: '{{ route('duplicate-questions-multiple-archive') }}',
                                method: 'POST',
                                data: {
                                    ids: selectedIds,
                                    _token: '{{ csrf_token() }}'
                                },
                                success: function(response) {
                                    Swal.fire(
                                        'Archived!',
                                        'SSelected questions have been archived.',
                                        'success'
                                    ).then(() => {
                                        location.reload(); // Reload the page to reflect the changes
                                    });
                                },
                                error: function(xhr, status, error) {
                                    Swal.fire(
                                        'Error!',
                                        'An error occurred while deleting the questions.',
                                        'error'
                                    );
                                }
                            });
                        }
                    });
                } else {
                    Swal.fire(
                        'No Selection',
                        'Please select at least one question to delete.',
                        'warning'
                    );
                }
            });
            // multiple archive =================

        setTimeout(function() {
        $('#successMessage').fadeOut('fast');
        $('#errorMessage').fadeOut('fast');
        }, 3000)

        });
    </script>


@endsection
