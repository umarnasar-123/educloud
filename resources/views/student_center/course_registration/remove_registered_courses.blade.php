@extends('layout.main')
@section('title', 'Remove Registered Courses')

<style>
    table.color-table.primary-table.table th {
        background-color: #00c282;
    }
</style>

@section('main')

    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->

    <style>
        .modal-th-td {
            font-size: 9px;
            font-weight: 400;
            padding: 1px
        }

        .bestSellerRgt {
            float: left !important;
            color: #fff !important;
            background: #f5821e !important;
            /* padding:4px 30px 3px 10px; */
            /* margin-top:5px; */
            padding: 0px 20px 0px 4px !important;
            margin-top: 0px !important;
            position: relative !important;
        }

        .bestSellerRgt:after {
            content: '';
            width: 0;
            height: 0;
            top: 0;
            position: absolute;
            right: 0;
            border-right: 13px solid #fff;
            border-top: 13px solid transparent;
            border-bottom: 13px solid transparent;
        }

        .card {
            border: 1px solid #00c282;
            font: message-box;
            box-shadow: 0 0 5px #00c282;
        }
    </style>

    <div class="container-fluid" style="background-color: white;margin-top: -10px;background-color:#03a9f3">
        <div class="row page-titles">
            <div class="col-md-5 align-self-center">
                <h4 class="text-themecolor">@yield('title')</h4>
            </div>
            <div class="col-md-7 align-self-center text-right">
                <div class="d-flex justify-content-end align-items-center">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item active">@yield('title')</li>
                    </ol>
                    {{--                    <button type="button" class="btn btn-info d-none d-lg-block m-l-15"><i class="fa fa-plus-circle"></i> Create New</button> --}}
                </div>
            </div>
        </div>
    </div>


    {{-- ********************************new one ******************************************* --}}
    {{-- ****************************************new one************************************************************************                                --}}
    <div class="row" style="margin-top: 0.5rem;">
        <div class="col-12">
            <div class="card">
                <div class="card-body" style="background: #eeeeee;">
                    <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%">
                        <tbody>
                            <tr style="border-bottom: 1px solid #CCC;">
                                <td>
                                    <h4 class="card-title heading-blue">
                                        @yield('title')
                                    </h4>
                                    <span style="text-align: justify;color: maroon;margin-top: -5px;">
                                        Registered Courses
                                    </span>
                                </td>
                            </tr>
                        </tbody>
                    </table>

                    {{-- Student Info Form --}}
                    <form action="{{ url('studentcenter/remove/course_list') }}" method="GET">
                        <div class="row" style="margin-top: 22px;">
                            <div class="col-md-3">
                                <div class="form-group searchstudentclass">
                                    <input type="text" class="form-control inquiry_id_check keyupupperinput"
                                        id="search_student" name="search_student" placeholder="Search Student by ID"
                                        value="{{ isset($student_id) ? $student_id : '' }}" autocomplete="off"
                                        pattern="^[0-9-( )]+$">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <button type="submit" name="submitbtn" value="submitbtn" class="btn btn-clr">
                                    Search
                                </button>
                            </div>
                        </div>
                    </form>

                    {{-- Student Info Form --}}

                    {{-- Student Info --}}
                    @if ($data != null)
                        <div class="t-Body-title" id="t_Body_title" style="top: 88px;">
                            <div class="t-TabsRegion t-TabsRegion-mod--pill apex-tabs-region js-apex-region"
                                id="R1570039132247568055">
                                <table width="100%">
                                    <tbody>
                                        <tr>
                                            <td style="width:10%;">
                                                @php
                                                    if (isset($student_id)) {
                                                        $student_picture = DB::table('students_pictures')
                                                            ->where('student_id', $student_id)
                                                            ->first();
                                                    }
                                                @endphp
                                                @if (isset($student_picture))
                                                    <img src="data:image/png;base64,{{ chunk_split(base64_encode($student_picture->pic)) }}"
                                                        height="100" width="100"
                                                        style="border: 4px solid #CCC;-webkit-border-radius: 50%;">
                                                @else
                                                    <img style="border: 4px solid #CCC; -moz-border-radius: 4px; -webkit-border-radius: 4px;"
                                                        src="http://cms.hamdard.edu.pk:8080/apex/r/erasoft/700/files/static/v40/blankpic.png"
                                                        height="85" width="85" alt="Student picture is missing"
                                                        title="Pic">
                                                @endif
                                            </td>
                                            <td>
                                                <table>
                                                    <tbody>
                                                        <tr>
                                                            <td>
                                                                <div align="left" style="color:darkblue; font-size:25px;">
                                                                    @if (isset($data->student_name))
                                                                        <b>{{ $data->student_name }} S/D O
                                                                            {{ $data->father_name }}</b>
                                                                </div>
                    @endif
                    </td>
                    </tr>
                    <tr>
                        <td style="color:maroon;padding:0px;">
                            @php
                                if (isset($data->class_code_id)) {
                                    $get_class_code_data = DB::table('main_class_codes')
                                        ->where('class_code_id', $data->class_code_id)
                                        ->first();

                                    if (isset($get_class_code_data)) {
                                        $class_code_id = $get_class_code_data->class_code_id;
                                        $class_code = $get_class_code_data->class_code;
                                        $semester_id = $get_class_code_data->semester_id;
                                        $project_id = $get_class_code_data->project_id;
                                    } else {
                                        $class_code = '';
                                        $semester_id = '';
                                        $class_code_id = '';
                                    }
                                    $get_semester = DB::table('semesters')->where('semester_id', $semester_id)->first();
                                    $get_project = DB::table('projects')->where('project_id', $project_id)->first();
                                }
                            @endphp
                            <div align="left">
                                <b>{{ isset($class_code) ? $class_code : '' }}
                                    @if (isset($get_semester))
                                        ({{ $get_semester->semester_name }})
                                    @else
                                    @endif

                                    @php
                                        $get_faculty = DB::table('all_student_active_vl')
                                            ->where('student_id', $student_id)
                                            ->first();
                                        if (isset($get_faculty)) {
                                            $faculty_id = $get_faculty->faculty_id;
                                            $get_faculty_data = DB::table('faculties')
                                                ->where('faculty_id', $faculty_id)
                                                ->first();
                                            $faculty_name = $get_faculty_data->faculty;
                                        } else {
                                            $faculty_name = '';
                                        }

                                    @endphp

                                    - {{ isset($class_code_id) ? $class_code_id : '' }} -
                                    {{ isset($get_project->project) ? $get_project->project : '' }}
                                    - {{ $faculty_name }}
                                </b>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td style="color:maroon;padding:0px;">
                            <div align="left">
                                <b>{{ isset($data->admission_status) ? $data->admission_status : '' }}
                                    ({{ isset($data->status) ? $data->status : '' }})
                                    Hostel
                                    ({{ isset($data->hostel_status) ? $data->hostel_status : '' }}
                                    {{ isset($data->hostel_dropped_date) ? date('d-M-Y', strtotime($data->hostel_dropped_date)) : '' }})
                                    Transport
                                    ({{ isset($data->transport_status) ? $data->transport_status : '' }}
                                    {{ isset($data->transport_dropped_date) ? date('d-M-Y', strtotime($data->transport_dropped_date)) : '' }})</b>
                                @php
                                    // Fetch course offering info
                                    $course_offering_info = DB::table('course_offering')
                                        ->where('project_id', $data->project_id)
                                        ->where('program_id', $data->program_id)
                                        ->orderby('offer_id', 'desc')
                                        ->first();

                                    // Check if offer_type exists in freeze_semester_students table
                                    $offer_type_exists = DB::table('freeze_semester_students')
                                        ->where('offer_type', $course_offering_info->offer_type)
                                        ->where('student_id', $data->student_id)
                                        ->exists();
                                @endphp
                                @if ($offer_type_exists)
                                    <br> <span style="color: red;font-weight: 600;">Freeze:
                                        ({{ $course_offering_info->offer_type }})</span>
                                @endif
                            </div>
                        </td>
                    </tr>
                    </tbody>
                    </table>
                    </td>
                    </tr>
                    </tbody>
                    </table>

                    <div class="t-TabsRegion-items" style="min-height: 0px;">
                        <div class="apex-rds-slider">
                            <div class="apex-rds-hover left" style="display: none;"><a>
                                    <span class="a-Icon icon-left-chevron"></span> </a>
                            </div>
                            <div class="apex-rds-hover right" style="display: none;"><a> <span
                                        class="a-Icon icon-right-chevron"></span> </a>
                            </div>
                        </div>
                        <ul class="t-Tabs t-Tabs--pill a-Tabs" role="tablist"
                            style="white-space: nowrap; overflow-x: hidden;">
                        </ul>

                    </div>
                </div>
            </div>
            {{-- Student Info --}}
            @endif
        </div>
    </div>
    </div>
    </div>
    {{-- No Record Error Message --}}
    @if (isset($show_all_view))
        @if ($show_all_view == false && $search_message == false)
            <div class="nostdrecord">
                Student Not Found
            </div>
        @endif
    @endif

    <div class="modal fade" id="exampleModalCenter" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content"
                style="width: max-content;border: 1px solid #00c282;font: message-box;box-shadow: 0 0 5px #00c282;">
                <div class="modal-header">
                    <h5 style="color: #00c282;font-weight:500;" class="modal-title" id="exampleModalLongTitle">Before Delete
                        Add Reason</h5>
                    <br>
                    <hr>
                    <p id="offer_no_title"></p>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                {{-- style="overflow-y: scroll; height:400px;width: max-content" --}}
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12">
                            Delete Reason
                            <input type="text" id="delete_reason" class="form-control">
                        </div>
                    </div>
                    {{-- <table class="table table-bordered">
                        <h5><strong>Student Attendance</strong></h5>
                        <thead style="background-color: #fb9678c7" class="modal-th-td">
                            <tr>
                                <th scope="col">Entry By</th>
                                <th scope="col">Date</th>
                                <th scope="col">Day</th>
                                <th scope="col">Status</th>
                            </tr>
                        </thead>
                        <tbody id="attendance" class="modal-th-td">
                            <tr id="spinner-row">
                                <td colspan="3" class="text-center">
                                    <div id="student_attendence_spinner" class="spinner-border" role="status">
                                        <span class="sr-only">Loading...</span>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table> --}}
                    <div class="row">
                        <div style="margin-right: 10px;width: 49%">
                            {{-- <table class="table table-bordered">
                                <h5><strong>Sessional Exams</strong></h5>
                                <thead style="background-color: #fb9678c7" class="modal-th-td">
                                    <tr>
                                        <th scope="col">Exam</th>
                                        <th scope="col">Obt Marks</th>
                                        <th scope="col">Total Marks</th>
                                    </tr>
                                </thead>
                                <tbody id="sessional_exams" class="modal-th-td">
                                    <tr id="spinner-row">
                                        <td colspan="3" class="text-center">
                                            <div id="student_attendence_spinner" class="spinner-border" role="status">
                                                <span class="sr-only">Loading...</span>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table> --}}
                        </div>
                        <div style="width: 48%">
                            {{-- <table class="table table-bordered">
                                <h5><strong>Student Exams</strong></h5>
                                <thead style="background-color: #fb9678c7" class="modal-th-td">
                                    <tr>
                                        <th scope="col">Offer no</th>
                                        <th scope="col">Obt Marks</th>
                                        <th scope="col">Total Marks</th>
                                    </tr>
                                </thead>
                                <tbody id="student_exams" class="modal-th-td">
                                    <tr id="spinner-row">
                                        <td colspan="3" class="text-center">
                                            <div id="student_attendence_spinner" class="spinner-border" role="status">
                                                <span class="sr-only">Loading...</span>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table> --}}

                            <input type="hidden" id="offer_no" name="offer_no">
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-info" data-dismiss="modal">Close</button>
                    <button id="delete_checked" type="button" class="btn btn-danger">Delete</button>
                </div>

            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="row">
                <div class="col-12">
                    @if (session()->has('success'))
                        <div class="alert alert-success">
                            {{ session()->get('success') }}
                        </div>
                    @endif

                    @if (session()->has('errors'))
                        <div class="alert alert-danger">
                            {{ session()->get('errors') }}
                        </div>
                    @endif
                </div>
            </div>
            <h4 class="card-title"></h4>
            <h6 class="card-subtitle"></h6>
            <div class="table-responsive m-t-40">
                <div id="success-alert" class="alert alert-success message" style="display: none;">
                </div>
                <div class="table-responsive">
                    <table class="table color-table primary-table">
                        @if ($registered_courses != null)
                            <?php
                            $all_sum = 0;
                            $all_cr = 0;
                            ?>
                            <h3 class="mb-2" style="color: #00c282;font-weight:500;">All Registered Courses</h3>
                            <thead>
                                <tr>
                                    <th><input type="checkbox" id="select_all" /></th> <!-- Select All -->
                                    <th>Offer Type</th>
                                    <th>Offer No</th>
                                    <th>Section</th>
                                    <th>Course Title</th>
                                    <th>Cr-Hrs</th>
                                    <th>Amount</th>
                                    {{-- <th>Remove</th> --}}
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $sum = 0;
                                $cr = 0;
                                ?>

                                @foreach ($registered_courses as $class_schedules)
                                    <tr id="tr_{{ $class_schedules->offer_no }}">
                                        <td><input type="checkbox" class="select_row"
                                            value="{{ $class_schedules->offer_no }}" /></td>
                                            <td>{{ $class_schedules->offer_type }}</td>
                                            <td><span class="bestSellerRgt">{{ $class_schedules->offer_no }}</span></td>
                                            <td>{{ $class_schedules->section }}</td>
                                        <td>{{ $class_schedules->course }}</td>
                                        <?php
                                        $cr += $class_schedules->credit_hrs;
                                        $all_cr += $class_schedules->credit_hrs;
                                        
                                        ?>
                                        <td>{{ $class_schedules->credit_hrs }}</td>
                                        {{--                                                                    <td>{{$class_schedules->lecturer}}</td> --}}
                                        <?php
                                        
                                        $sum += $class_schedules->amount;
                                        $all_sum += $class_schedules->amount;
                                        
                                        ?>
                                        <td>{{ $class_schedules->amount }}</td>
                                        {{-- <td>
                                            <button type="button" class="btn btn-primary" data-toggle="modal"
                                                data-target="#exampleModalCenter"
                                                onclick="getdata({{ $class_schedules->offer_no }}, '{{ $class_schedules->offer_type }}')">
                                                Delete
                                            </button>
                                        </td> --}}

                                    </tr>
                                @endforeach
                                <tr class="bg-megna text-white">
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td><b>{{ number_format($cr) }}</b></td>
                                    {{--                                                            <td></td> --}}
                                    <td><b>{{ number_format($sum) }}</b></td>
                                </tr>
                        @endif
                        </tbody>
                    </table>
                    <button type="button" class="btn btn-danger" data-toggle="modal" data-target="#exampleModalCenter">
                        Delete Selected
                    </button>

                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <h4 class="card-title"></h4>
            <h6 class="card-subtitle"></h6>
            <div class="table-responsive m-t-40">
                <div id="success-alert" class="alert alert-success message" style="display: none;">
                </div>
                <div class="table-responsive">
                    <table class="table color-table primary-table">

                        <h3 style="color: #00c282;font-weight:500;">Courses Delete History</h3>
                        <thead>
                            <tr>
                                <th>Offer Type</th>
                                <th>Offer No</th>
                                <th>Course Title</th>
                                <th>Credit Hrs</th>
                                <th>Deleted Reason</th>
                                <th>Deleted Date</th>
                                <th>Deleted User</th>
                            </tr>
                        </thead>
                        <tbody>

                            @if (!empty($registered_courses_delete_history))

                                @foreach ($registered_courses_delete_history as $item)
                                    <tr>
                                        <td>{{ $item->offer_type }}</td>
                                        <td> <span class="bestSellerRgt">{{ $item->offer_no }}</span></td>
                                        <td>{{ $item->course_title }}</td>
                                        <td>{{ $item->credit_hrs }}</td>
                                        <td>{{ $item->delete_reason }}</td>
                                        <td>{{ date('d-F-Y H:i:s', strtotime($item->entry_date)) }}</td>
                                        <td>{{ $item->reg_by }}</td>
                                    </tr>
                                @endforeach
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    </div>

    <script>
        $(document).ready(function() {
            // Select all checkboxes
            $('#select_all').on('change', function() {
                $('.select_row').prop('checked', this.checked);
            });

            // Delete selected rows
            $('#delete_checked').on('click', function() {
                let selected = [];
                $('.select_row:checked').each(function() {
                    selected.push($(this).val());
                });

                if (selected.length === 0) {
                    alert("Please select at least one course to delete.");
                    return;
                }

                // Check if delete_reason is filled
                if ($('#delete_reason').val().trim() === '') {
                    alert("Please fill in the delete reason before deleting the course(s).");
                    return;
                }

                $.ajax({
                    url: '/studentcenter/remove/registered_course', // Adjust your endpoint
                    type: 'GET', // Use POST for batch deletion
                    data: {
                        offer_nos: selected,
                        delete_reason: $('#delete_reason').val(),
                        student_id: $('#search_student').val()
                    },
                    success: function(response) {
                        // Remove rows from the table
                        selected.forEach(function(offer_no) {
                            $("#tr_" + offer_no).remove();
                        });

                        $('#exampleModalCenter').modal('hide');
                        alert(response.message || "Selected courses deleted successfully.");
                    },
                    error: function(xhr) {
                        alert("An error occurred while deleting the selected courses.");
                    }
                });
            });
        });

        let offer_no = 0;

        function showSuccessAlert() {
            const alert = document.getElementById('success-alert');

            // Show the alert
            alert.style.display = 'block';
            alert.style.opacity = '1'; // Fade in

            // Hide the alert after 5 seconds
            setTimeout(() => {
                alert.style.opacity = '0'; // Fade out
                setTimeout(() => {
                    alert.style.display = 'none'; // Hide completely after fading out
                }, 500); // Match the transition duration
            }, 5000); // Show for 5 seconds
        }

        // Example usage: call this function when an operation is successful

        function getdata(offer_no, offer_type) {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $('#attendance').html(`<tr id="spinner-row">
                                <td colspan="3" class="text-center">
                                    <div id="student_attendence_spinner" class="spinner-border" role="status">
                                        <span class="sr-only">Loading...</span>
                                    </div>
                                </td>
                            </tr>`)
            $('#sessional_exams').html(`<tr id="spinner-row">
                                <td colspan="3" class="text-center">
                                    <div id="student_attendence_spinner" class="spinner-border" role="status">
                                        <span class="sr-only">Loading...</span>
                                    </div>
                                </td>
                            </tr>`)
            $('#student_exams').html(`<tr id="spinner-row">
                                <td colspan="3" class="text-center">
                                    <div id="student_attendence_spinner" class="spinner-border" role="status">
                                        <span class="sr-only">Loading...</span>
                                    </div>
                                </td>
                            </tr>`)

            $.ajax({
                url: '/studentcenter/remove/registered_course/docs', // Replace with your actual endpoint
                type: 'POST', // Use the appropriate HTTP method (GET, POST, etc.)
                data: {
                    offer_no: offer_no,
                    student_id: $('#search_student').val()
                },
                success: function(response) {
                    $('#offer_no').val(response.offer_no)
                    $('#offer_no_title').html('<strong>' + offer_type + '(' + response.offer_no + ')</strong>')
                    offer_no = response.offer_no
                    console.log(offer_no);
                    $('#attendance').empty()
                    $('#attendance').html(response.student_attendance)
                    $('#sessional_exams').empty()
                    $('#sessional_exams').html(response.sessional_exams)
                    $('#student_exams').empty()
                    $('#student_exams').html(response.students_exams)

                }
            })
        }

        // function delete_all() {

        //     // Check if delete_reason is empty
        //     if ($('#delete_reason').val().trim() === '') {
        //         alert("Please fill in the delete reason before deleting the course.");
        //         return;
        //     }

        //     $.ajaxSetup({
        //         headers: {
        //             'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        //         }
        //     });
        //     console.log(offer_no, 'delete')
        //     $.ajax({
        //         url: '/studentcenter/remove/registered_course', // Replace with your actual endpoint
        //         type: 'GET', // Use the appropriate HTTP method (GET, POST, etc.)
        //         data: {
        //             offer_no: $('#offer_no').val(),
        //             delete_reason: $('#delete_reason').val(),
        //             student_id: $('#search_student').val()
        //         },
        //         success: function(response) {
        //             $('.message').append(response.message)
        //             offer_no = $('#offer_no').val()
        //             $('#exampleModalCenter').modal('hide')
        //             $("#tr_" + offer_no).remove();

        //             showSuccessAlert();
        //             // Reload the page after success
        //             location.reload();
        //         }
        //     })
        // }
    </script>
    {{--    ***************************************************************************************************** --}}
@endsection

<?php
$startdate = date('Y/m/d', strtotime('-20 days'));
$prevous = date('Y-m-', strtotime('-1 months', strtotime($startdate))) . '-21';
$end = date('Y-m', strtotime('-0 months', strtotime($startdate))) . '-20';

$todate = date('dd-mm-yy');

?>
@section('script')
    <script src="{{ asset('public/assets/node_modules/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('/public/assets/node_modules/popper/popper.min.js') }}"></script>
    <script src="{{ asset('/public/assets/node_modules/bootstrap/dist/js/bootstrap.min.js') }}"></script>

    <script src="{{ asset('public/assets/node_modules/popper/popper.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/bootstrap/dist/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/clockpicker/dist/jquery-clockpicker.min.js') }}"></script>

    <script src="{{ asset('public/assets/node_modules/icheck/icheck.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/icheck/icheck.init.js') }}"></script>

    <script src="{{ asset('public/assets/node_modules/moment/moment.js') }}"></script>
    <script
        src="{{ asset('public/assets/node_modules/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js') }}">
    </script>
    <!-- Clock Plugin JavaScript -->
    <script src="{{ asset('public/assets/node_modules/clockpicker/dist/jquery-clockpicker.min.js') }}"></script>

    <!-- Date Picker Plugin JavaScript -->
    <script src="{{ asset('public/assets/node_modules/bootstrap-datepicker/bootstrap-datepicker.min.js') }}"></script>
    <!-- Date range Plugin JavaScript -->
    <script src="{{ asset('public/assets/node_modules/timepicker/bootstrap-timepicker.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/bootstrap-daterangepicker/daterangepicker.js') }}"></script>

    <!-- start - This is for export functionality only -->
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.flash.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.print.min.js"></script>
    <!-- end - This is for export functionality only -->

    <script>
        // MAterial Date picker
        $('#mdate').bootstrapMaterialDatePicker({
            weekStart: 0,
            time: false
        });

        $('#date-format').bootstrapMaterialDatePicker({
            format: 'dddd DD MMMM YYYY - HH:mm'
        });

        $('#min-date').bootstrapMaterialDatePicker({
            format: 'DD/MM/YYYY HH:mm',
            minDate: new Date()
        });

        $(document).ready(function() {
            $('#example23').DataTable({
                responsive: true,
                dom: 'Bfrtip',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });
            $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass(
                'btn btn-primary mr-1');
        });

        $(document).ready(function() {
            {{-- $(".singledate1").datepicker({ --}}
            {{--    dateFormat: 'dd-mm-yy', --}}


            {{-- }).datepicker("setDate", '<?= $prevous ?>'); --}}

            {{-- $( ".singledate2" ).datepicker({ dateFormat: 'dd-mm-yy' }).datepicker("setDate", '<?= date('d-m-Y') ?>'); --}}

            $('.singledate1').daterangepicker({

                singleDatePicker: true,
                showDropdowns: true,
                dateFormat: 'mm/dd/yy'
            });

            $('.singledate2').daterangepicker({
                singleDatePicker: true,
                showDropdowns: true
            });


            $('.clockpicker').clockpicker({
                donetext: 'Done',
            }).find('input').change(function() {
                console.log(this.value);
            });
        });

        // $("#btn_loading").on('click',function (){
        //
        //     alert('loading');
        //     $("#summarize_loding").submit();
        //     $("#loading_2").show();
        //
        // })
    </script>

@endsection
