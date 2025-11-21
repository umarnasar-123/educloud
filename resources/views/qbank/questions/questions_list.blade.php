@extends('layout.main')
@section('title', 'Questions Management')

@section('main')
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">Questions List</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active">Questions List</li>
                    <a href="{{ route('questions-create') }}" class="btn btn-info m-l-15"><i
                            class="fa fa-plus-circle"></i>&nbsp;&nbsp;Create New Question</a>
                    <a href="{{ route('import-questions') }}" class="btn btn-info m-l-15"><i
                            class="fa fa-plus-circle"></i>&nbsp;&nbsp;Import Questions</a>
                    <a type="button" id="delete-selected" class="btn btn-danger m-l-15"><i
                            class="fa fa-plus-circle"></i>&nbsp;&nbsp;Archive Selected</a>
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
                <table id="example23" class="display nowrap table table-hover table-striped table-bordered" cellspacing="0"
                    width="100%">
                    <thead>
                        <tr>
                            <th><input type="checkbox" id="select-all"></th>
                            <th>S.No</th>
                            <th>Program</th>
                            <th>Module</th>
                            <th>Subject</th>
                            <th>Sub Subject</th>
                            <th>Question Code</th>
                            <th>Question</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $arrayOfEngineeringProgramIds = [7, 1, 187, 184, 188, 169, 189, 129, 121, 240, 94, 3, 245];

                        @endphp
                        @foreach ($data as $key => $item)
                            <tr>
                                <td><input type="checkbox" class="delete-checkbox" value="{{ $item->id }}"></td>
                                <td>{{ ++$key }}</td>
                                <td>{{ $item->program_short_name }}</td>
                                <td>{{ $item->module_name }}</td>
                                <td>{{ in_array($item->program_id, $arrayOfEngineeringProgramIds) ? strtoupper($item->q_clo_column) : $item->course_title }}
                                </td>
                                <td>{{ $item->sub_subject_name }}</td>
                                <td>{{ $item->question_code }}</td>
                                {{-- <td>
                               //  <?php
                               //  $words = str_word_count($item->question, 1); // Split text into words
                               // $limitedWords = array_slice($words, 0, 6); // Take the first 30 words
                               // $limitedText = implode(' ', $limitedWords); // Combine back into a string

                               // if (count($words) > 30) {
                               //     echo $limitedText . " ..."; // Add ... if the original text had more than 30 words
                               // } else {
                               //     echo $limitedText;
                               // }
                               //
                               ?>
                                </td> --}}
                                <td>{{ $item->question }}</td>
                                <td>{{ $item->status }}</td>
                                <td>
                                    <a class="btn btn-primary btn-sm"
                                        href="{{ route('questions-edit', $item->id) }}">Edit</a>
                                    <a class="btn btn-primary btn-sm"
                                        href="{{ route('question-delete', $item->id) }}">Delete</a>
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
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.flash.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.print.min.js"></script>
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
                        text: "You won't be able to revert this!",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#3085d6',
                        cancelButtonColor: '#d33',
                        confirmButtonText: 'Yes, archive it!'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            $.ajax({
                                url: '{{ route('questions-multiple-archive') }}',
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
                        'Please select at least one question to delete.',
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
