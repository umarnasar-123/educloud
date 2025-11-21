@extends('layout.main')
@section('title', 'Questions Hierarchy')
@section('style')
    <style>
        span.select2 {
            width: 100% !important;
        }
    </style>
@endsection

@section('main')
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">Hierarchy List</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active">Hierarchy List</li>
                    <a type="button" id="update-selected" class="btn btn-danger m-l-15"><i
                            class="fa fa-plus-circle"></i>&nbsp;&nbsp;Update Selected Hierarchy</a>
                </ol>
            </div>
        </div>
    </div>
    <div class="card">
        <div class="card-body">

            <div class="table-responsive">
                <table id="example23" class="display nowrap table table-hover table-striped table-bordered" cellspacing="0"
                    width="100%">
                    <thead>
                        <tr>
                            <th><input type="checkbox" id="select-all"></th>
                            <th>S.No</th>
                            <th>Course Title</th>
                            <th>EMP Name</th>




                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($get_qb_hierarchy as $key => $item)
                            <tr>
                                <td><input type="checkbox" class="update-checkbox" value="{{ $item->id }}"></td>
                                <td>{{ ++$key }}</td>
                                <td>{{ $item->course_code ?? '' }} - {{ $item->course_title ?? '' }}</td>
                                <td>
                                    <select class="custom-select select2" name="emp_id" required>
                                        <option selected disabled value="">Select HOD/CO</option>

                                        @foreach ($getFestEmployees as $employee)
                                            {{-- Show employees who are either not selected in other rows OR are selected in this row --}}
                                            @if (!in_array($employee->emp_id, $selectedEmpIds) || $employee->emp_id == $item->level_id)
                                                <option value="{{ $employee->emp_id }}"
                                                    @if ($employee->emp_id == $item->level_id) selected @endif>
                                                    {{ $employee->emp_id }} {{ $employee->emp_name }}
                                                    ({{ $employee->father_name }})
                                                </option>
                                            @endif
                                        @endforeach

                                    </select>
                                </td>
                                <td>
                                    <a class="btn btn-primary btn-sm update-single-row" href="JavaScript:void(0)">Update</a>
                                </td>
                            </tr>
                        @endforeach



                    </tbody>
                </table>
                {{-- <div class="d-flex justify-content-center">
                    {{ $get_qb_hierarchy->links() }}
                </div> --}}
            </div>
        </div>
    </div>

@endsection
@section('script')

    <script src="{{ asset('public/assets/node_modules/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js') }}"></script>


    <!-- start - This is for export functionality only -->
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.flash.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.print.min.js"></script>

    </script>

    <script>
        $(document).ready(function() {


            $('#example23').DataTable({
                dom: 'Bfrtip',
                order: [
                    [0, 'desc']
                ],
                responsive: true,
                buttons: [
                    'csv', 'excel'
                ],
                pageLength: 50 // Set page length to 50 records per page
            });

            // $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass('btn btn-primary mr-1');
            $('.buttons-csv,.buttons-excel').addClass('btn btn-primary mr-1');

            // Handle "Select All" checkbox
            // $('#select-all').on('click', function() {
            //     $('.update-checkbox').prop('checked', this.checked);
            // });
            // // multiple selected delete
            // $('#update-selected').on('click', function() {
            //     var selectedData = []; // Array to hold selected ids and level_id
            //     $('.update-checkbox:checked').each(function() {
            //         // Get the corresponding row
            //         var row = $(this).closest('tr');

            //     .trim(); // Extract the level_id from the corresponding td

            //         // Push the ID and level_id into the array
            //         selectedData.push({
            //             id: $(this).val()

            //         });
            //     });

            //     if (selectedData.length > 0) {
            //         Swal.fire({
            //             title: 'Are you sure?',
            //             text: "You want to update selected records!",
            //             icon: 'warning',
            //             showCancelButton: true,
            //             confirmButtonColor: '#3085d6',
            //             cancelButtonColor: '#d33',
            //             confirmButtonText: 'Yes, Update it!'
            //         }).then((result) => {
            //             if (result.isConfirmed) {
            //                 $.ajax({
            //                     url: '{{ route('fest-questions-qbank-multiple-hierarchy-update') }}',
            //                     method: 'POST',
            //                     data: {
            //                         selectedData: selectedData, // Send the selectedData array
            //                         _token: '{{ csrf_token() }}'
            //                     },
            //                     success: function(response) {
            //                         Swal.fire(
            //                             'Archived!',
            //                             'Selected record have been updated.',
            //                             'success'
            //                         ).then(() => {
            //                             location
            //                         .reload(); // Reload the page to reflect the changes
            //                         });
            //                     },
            //                     error: function(xhr, status, error) {
            //                         Swal.fire(
            //                             'Error!',
            //                             'An error occurred while deleting the questions.',
            //                             'error'
            //                         );
            //                     }
            //                 });
            //             }
            //         });
            //     } else {
            //         Swal.fire(
            //             'No Selection',
            //             'Please select at least one row to update.',
            //             'warning'
            //         );
            //     }
            // });

            $('#select-all').on('click', function() {
                $('.update-checkbox').prop('checked', this.checked);
            });

            // Multiple selected update
            $('#update-selected').on('click', function() {
                var selectedData = []; // Array to hold selected ids and level_id
                $('.update-checkbox:checked').each(function() {
                    // Get the corresponding row
                    var row = $(this).closest('tr');

                    // Get the selected emp_id from the select dropdown in the same row
                    var selectedEmpId = row.find('select[name="emp_id"]').val();

                    // Push the ID and selected emp_id (level_id) into the array
                    selectedData.push({
                        id: $(this).val(),
                        emp_id: selectedEmpId // Add selected emp_id from the dropdown
                    });
                });

                console.log(selectedData, 'selectedData');

                if (selectedData.length > 0) {
                    Swal.fire({
                        title: 'Are you sure?',
                        text: "You want to update selected records!",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#3085d6',
                        cancelButtonColor: '#d33',
                        confirmButtonText: 'Yes, Update it!'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            $.ajax({
                                url: '{{ route('fest-questions-qbank-multiple-hierarchy-update') }}',
                                method: 'POST',
                                data: {
                                    selectedData: selectedData, // Send the selectedData array
                                    _token: '{{ csrf_token() }}'
                                },
                                success: function(response) {
                                    Swal.fire(
                                        'Updated!',
                                        'Selected records have been updated.',
                                        'success'
                                    ).then(() => {
                                        location
                                            .reload(); // Reload the page to reflect the changes
                                    });
                                },
                                error: function(xhr, status, error) {
                                    Swal.fire(
                                        'Error!',
                                        'An error occurred while updating the records.',
                                        'error'
                                    );
                                }
                            });
                        }
                    });
                } else {
                    Swal.fire(
                        'No Selection',
                        'Please select at least one row to update.',
                        'warning'
                    );
                }
            });


            // single record  updated

            // Single row update on 'Update' button click
            $('.update-single-row').on('click', function(e) {
                e.preventDefault(); // Prevent default link behavior

                // Get the corresponding row
                var row = $(this).closest('tr');

                // Get the ID from the checkbox in the same row
                var rowId = row.find('.update-checkbox').val();

                // Get the selected emp_id from the dropdown in the same row
                var selectedEmpId = row.find('select[name="emp_id"]').val();

                if (selectedEmpId) { // Ensure an employee is selected
                    Swal.fire({
                        title: 'Are you sure?',
                        text: "You want to update this record!",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#3085d6',
                        cancelButtonColor: '#d33',
                        confirmButtonText: 'Yes, Update it!'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            $.ajax({
                                url: '{{ route('fest-questions-qbank-single-hierarchy-update') }}', // Update the route for single update
                                method: 'POST',
                                data: {
                                    id: rowId, // Send the row ID
                                    emp_id: selectedEmpId, // Send the selected emp_id
                                    _token: '{{ csrf_token() }}'
                                },
                                success: function(response) {
                                    Swal.fire(
                                        'Updated!',
                                        'The record has been updated.',
                                        'success'
                                    ).then(() => {
                                        location
                                            .reload(); // Reload the page to reflect the changes
                                    });
                                },
                                error: function(xhr, status, error) {
                                    Swal.fire(
                                        'Error!',
                                        'An error occurred while updating the record.',
                                        'error'
                                    );
                                }
                            });
                        }
                    });
                } else {
                    Swal.fire(
                        'No Employee Selected',
                        'Please select an employee before updating.',
                        'warning'
                    );
                }
            });


        });
        // $('#myTable').DataTable({
        //     responsive: true
        // });
    </script>

@endsection
