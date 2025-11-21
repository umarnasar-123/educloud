@extends('layout.main')
@section('title', 'EMPLOYEE BLOCK LIST')

@section('main')
    <!-- Bootstrap Toggle CSS -->
    <link href="https://gitcdn.github.io/bootstrap-toggle/2.2.2/css/bootstrap-toggle.min.css" rel="stylesheet">


    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->

    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">Employee Block List</h4>

        </div>


        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active">Employee Block List</li>
                    <a type="button" id="delete-selected" class="btn btn-danger m-l-15"><i
                            class="fa fa-plus-circle"></i>&nbsp;&nbsp;Unblock Selected</a>
                </ol>
            </div>
        </div>
    </div>
    <div class="card">
        <div class="card-body">
            {{--            <ol style="text-justify: auto;font-weight: 600;color: #800000"> --}}
            {{--                <li>This page is used to define Courses, its Prerequisite, Course Outlines, Course Learning Outcomes and CLO to PLO Mapping.</li> --}}
            {{--                <li>Every Faculty has their own Courses mapped to Faculty Programs.</li> --}}
            {{--            </ol> --}}
            {{--            <h4 class="card-title">Courses List</h4> --}}
            <div class="table-responsive">
                <table id="block_list_datatable_id" class="display nowrap table table-hover table-striped table-bordered"
                    cellspacing="0" width="100%">
                    <thead>
                        <tr>
                            <th><input type="checkbox" id="select-all"></th>
                            <th>S.No</th>
                            <th>EMP-ID</th>
                            <th>EMP-NAME</th>
                            <th>EMP-F-NAME</th>
                            <th>FACULTY</th>
                            <th>PROJECT</th>
                            <th>BLOCK-STATUS</th>
                            <th>CURRENT-STATUS</th>
                            <th>ACTION</th>
                        </tr>
                    </thead>
                    <tbody>

                        @foreach ($data as $key => $item)
                            <tr>
                                <td><input type="checkbox" class="delete-checkbox" value="{{ $item->emp_id }}"></td>
                                <td>{{ ++$key }}</td>
                                <td>{{ $item->emp_id ?? '' }}</td>
                                <td>{{ $item->emp_name ?? '' }}</td>
                                <td>{{ $item->father_name ?? '' }}</td>
                                <td>{{ $item->faculty_short_name ?? '' }}</td>
                                <td>{{ $item->project ?? '' }}</td>
                                <td>
                                    @if ($item->is_blocked == '1')
                                        <span class="badge badge-danger">Blocked</span>
                                    @endif
                                </td>


                                <td>{{ $item->emp_status }}</td>
                                <td>
                                    @php
                                        $pageNo = '10581';
                                        $viewRight = 'Y';
                                        $empId = auth()->user()->emp_id;

                                        $employeeRight = DB::table('employee_rights')
                                            ->where('page_no', $pageNo)
                                            ->where('view_right', $viewRight)
                                            ->where('emp_id', $empId)
                                            ->first();
                                    @endphp

                                    @if (isset($employeeRight))
                                        <!-- Assuming $item->is_blocked == 1 means blocked -->
                                        <input type="checkbox" class="toggle-block" data-id="{{ $item->emp_id }}"
                                            {{ $item->is_blocked == '1' ? 'checked' : '' }} data-toggle="toggle"
                                            data-on="Blocked" data-off="Unblocked" data-onstyle="danger"
                                            data-offstyle="success">
                                        {{-- <a class="btn btn-primary btn-sm" href="">Un-Block</a>
                                <a class="btn btn-primary btn-sm" href="{{route('question-delete', $item->id)}}">Delete</a> --}}
                                </td>
                            @else
                                <script>
                                    window.location.href = '/no/access/denied'; // Redirect to a 404 page
                                </script>
                        @endif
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

    <!-- Bootstrap Toggle JS -->
    <script src="https://gitcdn.github.io/bootstrap-toggle/2.2.2/js/bootstrap-toggle.min.js"></script>
    <!-- start - This is for export functionality only -->
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.flash.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.print.min.js"></script>
    <script>
        $(document).ready(function() {

            $('#block_list_datatable_id').DataTable({
                dom: 'Bfrtip',
                order: [
                    [0, 'desc']
                ],
                responsive: true,
                paging: false, // Pagination disable
                buttons: [
                    'csv', 'excel'
                ]
            });
            // $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass('btn btn-primary mr-1');
            $('.buttons-csv,.buttons-excel').addClass('btn btn-primary mr-1');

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
                        text: "You want to Un-Block Of  these selected Emplyees!",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#3085d6',
                        cancelButtonColor: '#d33',
                        confirmButtonText: 'Yes, Unblock it!'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            $.ajax({
                                url: '{{ route('emp-ublk-multiple') }}',
                                method: 'POST',
                                data: {
                                    ids: selectedIds,
                                    _token: '{{ csrf_token() }}'
                                },
                                success: function(response) {
                                    Swal.fire(
                                        'Unblock Employees!',
                                        'Selected Employees have been Unblocked.',
                                        'success'
                                    ).then(() => {
                                        location
                                            .reload(); // Reload the page to reflect the changes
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
                        'Please select at least one employee to Unblock.',
                        'warning'
                    );
                }
            });




        });

        var isConfirming = false;

        $(document).on('change', '.toggle-block', function() {
            if (isConfirming) return; // prevent re-trigger

            var $checkbox = $(this);
            var emp_id = $checkbox.data('id');
            var new_status = $checkbox.prop('checked') ? 1 : 0;

            // Prevent loop
            isConfirming = true;

            Swal.fire({
                title: 'Are you sure?',
                text: new_status ? "Block this employee?" : "Unblock this employee?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, do it!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Proceed with AJAX
                    $.ajax({
                        url: '{{ route('employee.block.toggle') }}',
                        type: 'POST',
                        data: {
                            _token: '{{ csrf_token() }}',
                            emp_id: emp_id,
                            is_blocked: new_status
                        },
                        success: function(response) {
                            Swal.fire('Updated!', 'Employee status has been changed.',
                                'success');
                            setTimeout(function() {
                                location.reload();
                            }, 3000);
                        },
                        complete: function() {
                            isConfirming = false;
                        }
                    });
                } else {
                    // Revert checkbox
                    $checkbox.prop('checked', !new_status).bootstrapToggle('destroy').bootstrapToggle(
                        new_status ? 'off' : 'on');
                    isConfirming = false;
                }
            });
        });
    </script>

@endsection
