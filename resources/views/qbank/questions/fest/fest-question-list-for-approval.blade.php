@extends('layout.main')
@section('title', 'Questions Management Approval')

@section('script')
    <style>
        /* Add a 3D effect on hover */
        .custom-card {
            transition: transform 0.3s, box-shadow 0.3s ease-in-out;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.2), 0px 6px 12px rgba(0, 0, 0, 0.1);
            border: none;
            /* Optional: removes card borders */
        }

        .custom-card:hover {
            transform: translateY(-10px) scale(1.05);
            box-shadow: 0px 12px 24px rgba(0, 0, 0, 0.3), 0px 16px 32px rgba(0, 0, 0, 0.2);
        }

        .custom-card.new {
            border-left: 5px solid #f5f6f7;
            /* Optional: adds a left border for 'new' cards */
        }
    </style>
@section('main')
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">Questions List By this Offer No {{ $offerno }}
                {{ $data[0]->program_short_name ?? '' }}
                {{ $data[0]->faculty_short_name ?? '' }}

                {{ $data[0]->course_title ?? '' }} | Teacher : ({{ $data[0]->emp_name ?? '' }})</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active">Questions List By this Offer No {{ $offerno }}</li>
                    {{-- <a type="button" id="delete-selected" class="btn btn-danger m-l-15"><i class="fa fa-plus-circle"></i>&nbsp;&nbsp;Archive Selected</a> --}}
                </ol>
            </div>
        </div>
    </div>
    {{-- ============================== insight  question --}}

    <div class="container mt-1">
        <div class="row justify-content-center">
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header bg-success text-white text-center">
                        <h3 class="mb-0">Mid Term Meta Data</h3>
                    </div>

                </div>
            </div>
        </div>
    </div>
    <div class="row row-cols-1 row-cols-md-3">
        <div class="col mb-2">
            <div class="card custom-card">
                <div class="card-body d-flex w-100">
                    <p class="card-title pr-3"> {{ strtoupper('Hard :') }} {{ $result_mid->hard_count ?? 0 }} </p>
                    <p class="card-title pr-3"> {{ strtoupper('Moderate :') }} {{ $result_mid->moderate_count ?? 0 }} </p>
                    <p class="card-title pr-3"> {{ strtoupper('Easy :') }} {{ $result_mid->easy_count ?? 0 }} </p>
                    <p class="card-title pr-3"> {{ strtoupper('Total :') }} {{ $result_mid->total_count ?? 0 }} </p>
                </div>
            </div>
        </div>

        <div class="col mb-2">
            <div class="card custom-card new">
                <div class="card-body d-flex w-100">
                    <p class="card-title pr-3">{{ strtoupper('New :') }} {{ $result_mid->status_new_count ?? 0 }}</p>
                    <p class="card-title pr-3">{{ strtoupper('Reverted :') }}
                        {{ $result_mid->status_reverted_count ?? 0 }}</p>
                    <p class="card-title pr-3">{{ strtoupper('Approved :') }}
                        {{ $result_mid->status_approved_count ?? 0 }}</p>
                </div>
            </div>
        </div>

        <div class="col mb-2">
            <div class="card custom-card">
                <div class="card-body">
                    @if (isset($result_CLO_count_mid) && count($result_CLO_count_mid) > 0)
                        @foreach ($result_CLO_count_mid as $val)
                            <p class="card-title"> {{ $val->q_clo_column ?? 'No CLO' }} {{ $val->count ?? 0 }}</p>
                        @endforeach
                    @else
                        <p class="card-title">{{ 'No CLO' }}</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="row row-cols-1 row-cols-md-1">
        <div class="col mb-2">
            <div class="card custom-card">
                <div class="card-body d-flex w-100">
                    @if (isset($result_topic_name_count_mid) && count($result_topic_name_count_mid) > 0)
                        @foreach ($result_topic_name_count_mid as $val)
                            <?php
                            $topic_name = DB::table('qb_fop_course_with_topics')
                                ->where('id', $val->topic_name)
                                ->first();
                            ?>
                            <p class="card-title pr-3"> {{ $topic_name->topic_name ?? 'No Topic' }} {{ $val->count ?? 0 }}
                            </p>
                        @endforeach
                    @else
                        <p class="card-title">{{ 'No Topic' }}</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="container mt-1">
        <div class="row justify-content-center">
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header bg-info text-white text-center">
                        <h3 class="mb-0">FInal Term Meta Data</h3>
                    </div>

                </div>
            </div>
        </div>
    </div>
    <div class="row row-cols-1 row-cols-md-3">
        <div class="col mb-2">
            <div class="card custom-card">
                <div class="card-body d-flex w-100">
                    <p class="card-title pr-3"> {{ strtoupper('Hard :') }} {{ $result_final->hard_count ?? 0 }} </p>
                    <p class="card-title pr-3"> {{ strtoupper('Moderate :') }} {{ $result_final->moderate_count ?? 0 }}
                    </p>
                    <p class="card-title pr-3"> {{ strtoupper('Easy :') }} {{ $result_final->easy_count ?? 0 }} </p>
                    <p class="card-title pr-3"> {{ strtoupper('Total :') }} {{ $result_final->total_count ?? 0 }} </p>
                </div>
            </div>
        </div>

        <div class="col mb-2">
            <div class="card custom-card new">
                <div class="card-body d-flex w-100">
                    <p class="card-title pr-3">{{ strtoupper('New :') }} {{ $result_final->status_new_count ?? 0 }}</p>
                    <p class="card-title pr-3">{{ strtoupper('Reverted :') }}
                        {{ $result_final->status_reverted_count ?? 0 }}</p>
                    <p class="card-title pr-3">{{ strtoupper('Approved :') }}
                        {{ $result_final->status_approved_count ?? 0 }}</p>
                </div>
            </div>
        </div>
        <div class="col mb-2">
            <div class="card custom-card">
                <div class="card-body">
                    @if (isset($result_CLO_count_final) && count($result_CLO_count_final) > 0)
                        @foreach ($result_CLO_count_final as $val)
                            <p class="card-title"> {{ $val->q_clo_column ?? 'No CLO' }} {{ $val->count ?? 0 }}</p>
                        @endforeach
                    @else
                        <p class="card-title">{{ 'No CLO' }}</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="row row-cols-1 row-cols-md-1">
        <div class="col mb-2">
            <div class="card custom-card">
                <div class="card-body d-flex w-100">
                    @if (isset($result_topic_name_count_final) && count($result_topic_name_count_final) > 0)
                        @foreach ($result_topic_name_count_final as $val)
                            <?php
                            $topic_name = DB::table('qb_fop_course_with_topics')
                                ->where('id', $val->topic_name)
                                ->first();
                            ?>
                            <p class="card-title pr-3"> {{ $topic_name->topic_name ?? 'No Topic' }} {{ $val->count ?? 0 }}
                            </p>
                        @endforeach
                    @else
                        <p class="card-title">{{ 'No Topic' }}</p>
                    @endif
                </div>
            </div>
        </div>
    </div>





    {{-- ============================== insight  question --}}
    <div class="card">
        <div class="card-body">

            <div class="card">
                <div class="card-body">
                    <select id="MultiplestatusDropdown" class="custom-select">
                        <option disabled selected>Multiple Status</option>
                        <option value="Approved">Approved</option>
                        <option value="Reverted">Reverted</option>
                        <option value="Archived">Archived</option>
                    </select>

                    <button type="button" class="btn btn-primary btn-sm" id="changeStatusBtn">Change Status</button>
                </div>
            </div>

            {{--            <ol style="text-justify: auto;font-weight: 600;color: #800000"> --}}
            {{--                <li>This page is used to define Courses, its Prerequisite, Course Outlines, Course Learning Outcomes and CLO to PLO Mapping.</li> --}}
            {{--                <li>Every Faculty has their own Courses mapped to Faculty Programs.</li> --}}
            {{--            </ol> --}}
            {{--            <h4 class="card-title">Courses List</h4> --}}
            <div class="table-responsive">

                <table id="example23" class="display table table-hover table-bordered" cellspacing="0" width="100%">
                    <thead>
                        <tr>
                            {{-- <th><input type="checkbox" id="select-all"></th> --}}
                            <th></th>
                            <th>S.No</th>
                            <th>Question & Options</th>

                            <th> {{ isset($data[0]) && $data[0]->faculty_id == '4' ? 'Topic' : 'ClO-PLO/None-OB' }}</th>
                            @if (isset($data[0]) && $data[0]->faculty_id != '4')
                                <th>Q-Marks</th>
                                <th>Mid/Final Term</th>
                            @endif
                            <th>Status</th>
                            {{-- <th>Action</th> --}}
                        </tr>
                    </thead>
                    <tbody>
                          @php

                            $offerInfo = DB::table('active_offerings')->where('offer_no',  $offerno)->first();
                            $secret = DB::table('safaculty_eds')->where('faculty_id', $offerInfo->faculty_id)->where('status', '1')->first();
                            $facultySecret = isset($secret) ? $secret->faculty_no : 100000;
                        @endphp

                        @foreach ($data as $key => $item)
                            <tr>
                                {{-- <td><input type="checkbox" class="delete-checkbox" value="{{ $item->id }}"></td> --}}
                                <td>{{ ++$key }}</td>
                                @if ($item->status == 'Reverted' || $item->status == 'New')

                                <td><input type="checkbox" class="delete-checkbox" value="{{ $item->id }}"></td>
                                @else
                                <td></td>

                                @endif
                                <input type="hidden" class="q-class" value="{{ $item->id }}" name="">
                                <td>
                                 {!! \App\Helpers\NotificationHelper::customEcrypto($item->question, $secret->faculty_no) ?? '' !!}


                                    @if (isset($item->imagename))
                                        <img src="{{ url('public/qbank/fest_image_upload/' . $item->imagename) }}"
                                            alt="Image" class="img-fluid img-thumbnail"
                                            style="max-width: 20%; max-height: 20%; cursor: pointer;"
                                            onclick="showImageModal('{{ url('public/qbank/fest_image_upload/' . $item->imagename) }}')">
                                    @endif

                                    <!-- Modal -->
                                    <div class="modal fade" id="imageModal" tabindex="-1" role="dialog"
                                        aria-labelledby="imageModalLabel" aria-hidden="true">
                                        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="imageModalLabel">Image Preview</h5>
                                                    <button type="button" class="close" data-dismiss="modal"
                                                        aria-label="Close">
                                                        <span aria-hidden="true">&times;</span>
                                                    </button>
                                                </div>
                                                <div class="modal-body text-center">
                                                    <img id="modalImage" src="" alt="Image" class="img-fluid"
                                                        style="max-width: 100%; height: auto;">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <p></p>
                                    <p style="text-decoration: underline">
                                        <b> Options </b>
                                    </p>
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


                                {{-- <td>{{isset($item->q_clo_column) ? $item->q_clo_column .' & '. $item->q_plo_column :  $item->none_ob}}</td> --}}
                                <td>{{ isset($item->q_clo_column)
                                    ? $item->q_clo_column . ' & ' . $item->q_plo_column
                                    : ($item->faculty_id == '4'
                                        ? $item->topic_course_code . ' - ' . $item->topic_course_name
                                        : $item->none_ob) }}
                                </td>
                                {{-- <td>{{$item->q_marks ?? 'N/A'}}</td> --}}
                                @if (isset($data[0]) && $data[0]->faculty_id != '4')
                                    <td>{{ $item->q_marks ?? 'N/A' }}</td>
                                    <td>{{ $item->q_type_term ?? 'N/A' }}</td>
                                @endif
                                <td>
                                    @if ($item->status == 'Approved')
                                        <span class=" btn-success ">{{ strtoupper($item->status) ?? '' }}</span>
                                    @elseif ($item->status == 'New')
                                        <select id="statusDropdown" class="custom-select">
                                            <option disabled selected>New</option>

                                            <option value="Approved" {{ $item->status == 'Approved' ? 'selected' : '' }}>
                                                Approved</option>
                                            <option value="Reverted" {{ $item->status == 'Reverted' ? 'selected' : '' }}>
                                                Reverted</option>
                                            <option value="Archived" {{ $item->status == 'Archived' ? 'selected' : '' }}>
                                                Archived</option>
                                        </select>
                                    @elseif ($item->status == 'Reverted')
                                        <select id="statusDropdown" class="custom-select">
                                            <option disabled selected> Reverted</option>

                                            <option value="Approved" {{ $item->status == 'Approved' ? 'selected' : '' }}>
                                                Approved</option>
                                            <option value="Archived" {{ $item->status == 'Archived' ? 'selected' : '' }}>
                                                Archived</option>
                                        </select>
                                    @endif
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
                    [0, 'asc']
                ],
                responsive: false,
                paging: false,
                scrollX: true,
                buttons: [

                ]
            });
            $('#top-scroll').on('scroll', function() {
                $('#example_wrapper .dataTables_scrollBody').scrollLeft($(this).scrollLeft());
            });

            // Synchronize bottom scrollbar with top scrollbar
            $('#example_wrapper .dataTables_scrollBody').on('scroll', function() {
                $('#top-scroll').scrollLeft($(this).scrollLeft());
            });

            // $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass('btn btn-primary mr-1');
            $('.buttons-csv,.buttons-excel').addClass('btn btn-primary mr-1');




            // status change  question
            $(document).on('change', '#statusDropdown', function() {
                var selectedStatus = $(this).val(); // Get selected status
                var questionId = $(this).closest('tr').find('.q-class').val(); // Assuming you add checkbox for ID


                // SweetAlert confirmation before AJAX
                Swal.fire({
                    title: 'Are you sure?',
                    text: "You want to change the status to " + selectedStatus + "?",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, change it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // If confirmed, make an AJAX request
                        $.ajax({
                            url: '{{ route('fest-questions-qbank-update-fest-question-status') }}', // Replace with your route for updating status
                            method: 'POST',
                            data: {
                                id: questionId,
                                status: selectedStatus,
                                _token: '{{ csrf_token() }}'
                            },
                            success: function(response) {
                                Swal.fire(
                                    'Updated!',
                                    'Question status has been updated to ' + selectedStatus + '.',
                                    'success'
                                ).then(() => {
                                    setTimeout(() => {
                                        location
                                    .reload(); // Reload the page to reflect the changes
                                    }, 20000);
                                });
                            },
                            error: function(xhr, status, error) {
                                Swal.fire(
                                    'Error!',
                                    'An error occurred while updating the status.',
                                    'error'
                                );
                            }
                        });
                    }
                });
            });





            // Select/Deselect all checkboxes
            $('#select-all').on('click', function() {
                var isChecked = $(this).prop('checked');
                $('.delete-checkbox').prop('checked', isChecked);
            });

            // Handle the Change Status button click
            $('#changeStatusBtn').on('click', function() {
                var selectedIds = [];
                $('.delete-checkbox:checked').each(function() {
                    selectedIds.push($(this).val());
                });

                var selectedStatus = $('#MultiplestatusDropdown').val();

                // Check if any IDs are selected
                if (selectedIds.length === 0) {
                    Swal.fire(
                        'No Selection',
                        'Please select at least one item to change its status.',
                        'warning'
                    );
                    return;
                }

                // SweetAlert confirmation before making the request
                Swal.fire({
                    title: 'Are you sure?',
                    text: "You want to change the status of " + selectedIds.length + " items to " +selectedStatus + "?",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, change it!',
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Proceed with AJAX request if confirmed
                        $.ajax({
                            url: '{{ route('fest-questions-qbank-update-fest-question-multiple-status') }}', // Replace with your route for updating status

                            method: 'POST',
                            data: {
                                _token: '{{ csrf_token() }}',
                                ids: selectedIds,
                                status: selectedStatus
                            },
                            success: function(response) {
                                Swal.fire(
                                    'Updated!',
                                    'The status of ' + selectedIds.length + ' items has been updated to ' + selectedStatus + '.',
                                    'success'
                                ).then(() => {
                                    // Optionally reload the page or update the table here
                                    location
                                .reload(); // This reloads the page after a delay
                                });
                            },
                            error: function(error) {
                                Swal.fire(
                                    'Error!',
                                    'An error occurred while updating the status.',
                                    'error'
                                );
                            }
                        });
                    }
                });
            });


        });
        // $('#myTable').DataTable({
        //     responsive: true
        // });

        function showImageModal(imageUrl) {
            // Set the modal image src dynamically
            document.getElementById('modalImage').src = imageUrl;
            // Show the modal
            $('#imageModal').modal('show');
        }




        // ====================== drag
        // Select all bubbles
    </script>

@endsection
