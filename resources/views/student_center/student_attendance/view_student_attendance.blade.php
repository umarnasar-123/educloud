@extends('layout.main')
@section('title', 'View Student Attendance')

@section('main')

    <style>
        .attendance_show_std tr td:first-child {
            font-size: 0;
        }

        .attendance_show_std tr:nth-child(2) td:first-child {
            display: block;
            font-size: 15px !important;
        }

        .attendance_show_std tr:nth-child(1) td {
            font-size: 15px !important;
        }

        b {
            font-size: 700;
        }
    </style>
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->



    <div class="container-fluid" style="background-color: white;margin-top: -10px;">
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
    {{-- ********************************new one ******************************************* --}}
    {{-- ****************************************new one************************************************************************                                --}}
    {{--    <div class="container-fluid"> --}}

    <div class="row" style="margin-top: 0.5rem;">
        <div class="col-12">
            <div class="card">
                <div class="card-body" style="background: white;">

                    <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%">
                        <tbody>
                            <tr style="border-bottom: 1px solid #CCC;">
                                <td>
                                    <h4 class="card-title heading-blue">Search student
                                    </h4>
                                    <span style="text-align: justify;color: maroon;margin-top: -5px;">
                                        This page is used view and print student attendance. Click on the selected course
                                        attendance percentage to view Present or Absent detail day wise.
                                    </span>
                                </td>
                            </tr>
                        </tbody>
                    </table>

                    {{-- Student Info Form --}}
                    <form action="{{ url('studentcenter/studentattendance/list') }}" method="get">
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
                                <button type="submit" name="submitbtn" value="submitbtn"
                                    class="btn btn-clr">Search</button>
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
                            <div class="apex-rds-hover left" style="display: none;"><a> <span
                                        class="a-Icon icon-left-chevron"></span> </a></div>
                            <div class="apex-rds-hover right" style="display: none;"><a> <span
                                        class="a-Icon icon-right-chevron"></span> </a></div>
                        </div>
                        <ul class="t-Tabs t-Tabs--pill a-Tabs" role="tablist"
                            style="white-space: nowrap; overflow-x: hidden;"></ul>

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
    {{--                                ******************************************************************* --}}

    {{--        ******************************************************* --}}

    <div class="row">
        <div class="col-md-12">
            @if ($offer_type != null)
                <div class="card-body" style="background-color: white;">
                    <h4 class="card-title"></h4>
                    <h6 class="card-subtitle"></h6>

                    {{--                                    ******************************************************** --}}
                    <div class="table-responsive">
                        <table class="table color-table primary-table">

                            <?php

                            //                    echo '<pre>';
                            //                    print_r($semester);
                            //                    die;
                            $all_tot_marks = 0;
                            $all_cr = 0;
                            ?>

                            <h3><b>@yield('title')</b></h3>
                            {{--                                                    <label>This page is used view and print student attendance. Click on the selected course attendance percentage to view Present or Absent detail day wise</label> --}}
                            @foreach ($offer_type as $val)
                                <thead>
                                    <tr>
                                        <th>Print</th>
                                        <th>Offer No</th>
                                        <th>Course Title</th>
                                        <th>Credit Hrs</th>
                                        <th>Teacher</th>
                                        <th>%age</th>
                                    </tr>
                                </thead>

                                <tbody class="attendance_show_std">

                                    <?php
                                    $count = 0;
                                    ?>
                                    <tr style="color: #2587be">
                                        @php
                                            $offer_type_get = DB::select(
                                                "select offer_type from course_offering where offer_id='" .
                                                    $val->base_offer_id .
                                                    "'",
                                            );
                                            // dd($offer_type_get[0]->offer_type);
                                        @endphp
                                        <td><label><b>{{ $offer_type_get[0]->offer_type }}</b></label></td>
                                    </tr>
                                    <?php $count++; ?>

                                    <?php
                                    $tot_marks = 0;
                                    $cr = 0;
                                    ?>

                                    @foreach ($attendance_list as $class_schedules)
                                        @if ($class_schedules->offer_type == $offer_type_get[0]->offer_type)
                                            <tr>
                                                <td><a href="{{ url('/studentcenter/attendance/view/pdf') . '/' . encrypt($student_id) . '/' . encrypt($class_schedules->base_offer_id) }}"
                                                        target="_blank">{{ $class_schedules->print }}</a></td>
                                                <td>{{ $class_schedules->offer_no }}</td>
                                                <td>{{ $class_schedules->course_title }}</td>
                                                <?php
                                                $cr += $class_schedules->credit_hrs;
                                                $all_cr += $class_schedules->credit_hrs;

                                                ?>
                                                <td>{{ $class_schedules->credit_hrs }}</td>
                                                <td>{{ $class_schedules->lecturer }}</td>

                                                <td>
                                                    @if ($class_schedules->attend_percentage != null)
                                                        <button type="button"
                                                            class="btn btn-primary attendance_detail_modal"
                                                            data-id="{{ $class_schedules->offer_no }}">
                                                            {{ $class_schedules->attend_percentage }}
                                                        </button>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endif
                                    @endforeach
                                    <tr>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td><b>{{ number_format($cr) }}</b></td>
                                        <td></td>
                                        <td></td>
                                    </tr>
                            @endforeach
                            <tr>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td style="background-color:salmon;"><b>{{ $all_cr }}</b></td>
                                <td></td>
                                <td></td>
                            </tr>

                            </tbody>

                        </table>
                        {{--                                        <input type="submit" class="form-group btn btn-primary" value="Save Attendance"> --}}
                    </div>
                    {{--                                    **************************************************** --}}

                    {{-- ************************************Cancel Treatments************************************************************************** --}}
                    {{--                        *******************************Partials Payments****************************************************** --}}




                    {{--                       ************************************************************************ --}}
                </div>
            @endif
        </div>

    </div>


    {{--    </div> --}}

    {{--    ***************************************************************************************************** --}}


    <!-- Modal -->
    <div class="modal fade" id="AttendancedetailModal" tabindex="-1" role="dialog"
        aria-labelledby="AttendancedetailModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content" style="width: 722px;margin-left: -114px;margin-top: 58px;">
                <div class="modal-header">
                    <h5 class="modal-title" id="AttendancedetailModalLabel">Attendance Detail</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" style="height: 470px;overflow-y: auto;">
                    <div class="table-responsive">
                        <table class="table color-table primary-table">
                            <thead>
                                <tr>
                                    <th>Enter By</th>
                                    <th>Att Date</th>
                                    <th>Day Name</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody class="attendance_detail_body">

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script>
        $(document).ready(function() {
            $('.attendance_detail_modal').click(function(e) {
                e.preventDefault();
                var offer_no = $(this).attr('data-id');
                var student_id = $('#search_student').val();
                // alert(student_id);
                $.ajax({
                    url: "{{ route('studentcenter-studentattendance-attendance-detail') }}",
                    type: "GET",
                    data: {
                        offer_no: offer_no,
                        student_id: student_id
                    },
                    success: function(data) {
                        $('.attendance_detail_body').empty().append(data
                            .attendance_detail_append_row);
                        $('#AttendancedetailModal').modal('show');
                    }
                })
                // alert(id);
            });
        });
    </script>
@endsection
