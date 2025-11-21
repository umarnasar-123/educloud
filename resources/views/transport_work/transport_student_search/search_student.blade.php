@extends('layout.main')
@section('title', 'Search Student')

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

        .btn-primary {
            background-color: #343a40;
            border-color: #343a40;
        }

        .color-table.primary-table thead th {
            background-color: #343a40;
            color: #fff;
        }

        .btn-primary.focus,
        .btn-primary:focus,
        .btn-primary:hover {
            background-color: #ffffff;
            border-color: #040506;
            color: rgb(0, 0, 0) !important;
        }

        .btn-danger.focus,
        .btn-danger:focus,
        .btn-danger:hover {
            background-color: #ffffff;
            border-color: #dc3f4e;
            color: #f00;
        }

        .std-card {
            color: #01c0c8;
            font-size: 28px;
            font-weight: 400;
        }

        .std-name {
            color: maroon;
            padding: 0px;
            font-size: 16px;
        }
    </style>
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->

    <div class="container-fluid" style="background-color: white;margin-top: -10px;">
        <div class="row page-titles">
            <div class="col-md-5 align-self-center">
                <h4 class="text-themecolor">Search Student</h4>
            </div>
            <div class="col-md-7 align-self-center text-right">
                <div class="d-flex justify-content-end align-items-center">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ url('get_student_id_wise') }}">Search Student</a></li>
                        <li class="breadcrumb-item active">Search Student</li>
                    </ol>
                    {{-- <button type="button" class="btn btn-info d-none d-lg-block m-l-15"><i class="fa fa-plus-circle"></i> Create New</button> --}}
                </div>
            </div>
        </div>
    </div>

    {{-- ********************************new one ******************************************* --}}
    {{-- ****************************************new one************************************************************************                                --}}
    {{--    <div class="container-fluid"> --}}

    <div class="row" style="margin-top: 0.5rem;">
        <div class="col-12">
            <div class="card">
                <div class="card-body" style="background: #eeeeee;">

                    {{-- Student Info Form --}}
                    <form action="{{ url('get_student_search') }}" method="get">
                        <div class="row" style="margin-top: 22px;">
                            <div class="col-md-3">
                                <div class="form-group searchstudentclass">
                                    <input type="text" class="form-control inquiry_id_check keyupupperinput"
                                        id="search_student" name="searchstudents" placeholder="Search Student by ID"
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
                                                                <div class="std-card">
                                                                    @if (isset($data->student_name))
                                                                        <b>
                                                                            {{ $data->student_name }}
                                                                            @if ($data->gender == 'Male')
                                                                                S/O {{ $data->father_name }}
                                                                            @elseif($data->gender == 'Female')
                                                                                D/O {{ $data->father_name }}
                                                                            @endif
                                                                        </b>
                                                                    @endif
                                                                </div>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td class="std-name">
                                                                @php
                                                                    if (isset($data->class_code_id)) {
                                                                        $get_class_code_data = DB::table(
                                                                            'main_class_codes',
                                                                        )
                                                                            ->where(
                                                                                'class_code_id',
                                                                                $data->class_code_id,
                                                                            )
                                                                            ->first();

                                                                        if (isset($get_class_code_data)) {
                                                                            $class_code_id =
                                                                                $get_class_code_data->class_code_id;
                                                                            $class_code =
                                                                                $get_class_code_data->class_code;
                                                                            $semester_id =
                                                                                $get_class_code_data->semester_id;
                                                                            $project_id =
                                                                                $get_class_code_data->project_id;
                                                                        } else {
                                                                            $class_code = '';
                                                                            $semester_id = '';
                                                                            $class_code_id = '';
                                                                        }
                                                                        $get_semester = DB::table('semesters')
                                                                            ->where('semester_id', $semester_id)
                                                                            ->first();
                                                                        $get_project = DB::table('projects')
                                                                            ->where('project_id', $project_id)
                                                                            ->first();
                                                                    }
                                                                @endphp
                                                                <div align="left">
                                                                    <b>{{ isset($class_code) ? $class_code : '' }}
                                                                        @if (isset($get_semester))
                                                                            ({{ $get_semester->semester_name }})
                                                                        @endif

                                                                        @php
                                                                            $get_faculty = DB::table(
                                                                                'all_student_active_vl',
                                                                            )
                                                                                ->where('student_id', $student_id)
                                                                                ->first();
                                                                            if (isset($get_faculty)) {
                                                                                $faculty_id = $get_faculty->faculty_id;
                                                                                $get_faculty_data = DB::table(
                                                                                    'faculties',
                                                                                )
                                                                                    ->where('faculty_id', $faculty_id)
                                                                                    ->first();
                                                                                $faculty_name =
                                                                                    $get_faculty_data->faculty;
                                                                            } else {
                                                                                $faculty_name = '';
                                                                            }

                                                                        @endphp

                                                                        - {{ isset($class_code_id) ? $class_code_id : '' }}
                                                                        -
                                                                        {{ isset($get_project->project) ? $get_project->project : '' }}
                                                                        - {{ $faculty_name }}
                                                                    </b>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td class="std-name">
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
            <div class="card">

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

                <div class="card-body">
                    <h4 class="card-title"></h4>
                    <h6 class="card-subtitle"></h6>

                    {{--                                    ******************************************************** --}}
                    <div class="table-responsive">
                        <form action="{{ url('save_std_attendance') }}" method="POST">
                            @csrf
                            <table class="table primary-table">
                                <label style="font-size: 18px;color: maroon;font-weight: 500;">
                                    This page is used to view student transport status.
                                </label>
                                <thead class="bg-success text-white">
                                    <tr>
                                        <th>Student ID </th>
                                        <th>Student Name</th>
                                        <th style="width: 153.933px;!important;">Class Code </th>
                                        <th>Project </th>
                                        <th>Faculty </th>
                                        {{-- <th>Transport</th> --}}
                                        {{-- <th>Station </th> --}}
                                        <th>Transport Status </th>
                                        {{-- <th>Station Fee </th> --}}
                                        <th>Registration</th>
                                        <th>Drop Transport</th>
                                    </tr>
                                </thead>

                                <tbody class="attendance_show_std">

                                    @foreach ($transport as $key => $val)
                                        <tr>
                                            {{-- <input type="hidden" name="transverse" value="{{$posts[0]->transaction_id}}"> --}}
                                            <input type="hidden" class="form-control" name="searchstudents"
                                                id="searchstudents">
                                            <td><input type="text" class="form-control" name="student_id" id=""
                                                    value="{{ $val->student_id }}" readonly></td>

                                            {{-- <input type="text" class="form-control" name="rate_type" id="" value="{{ $val->rate_type }}"> --}}
                                            <td><input type="text" class="form-control" name="student_name"
                                                    id="" readonly value="{{ $val->student_name }}">
                                            </td>
                                            <td>
                                                <input type="text" class="form-control" name="class_code"
                                                    id="" readonly value="{{ $val->class_code }}"
                                                    style="font-size: 10px;">
                                            </td>
                                            <td><input type="text" class="form-control" name="project_short_name"
                                                    id="" readonly value="{{ $val->project_short_name }}"
                                                    readonly></td>
                                            <td><input type="text" class="form-control" name="faculty_short_name"
                                                    id="" readonly value="{{ $val->faculty_short_name }}"
                                                    readonly></td>

                                            {{-- <td><input type="text" class="form-control" readonly name="transport_name" id="" value="{{ $val->transport_name }}"></td> --}}
                                            {{-- <td><input type="text" class="form-control" name="transport_station" id="" readonly style="font-size: 10px;  value="{{ $val->transport_station }}"></td> --}}

                                            <td><input type="text" class="form-control" name="transport_status"
                                                    id="" readonly value="{{ $val->transport_status }}"></td>
                                            {{-- <td><input type="text" class="form-control" name="stationfee" id="" readonly  value="{{ $val->stationfee }}" readonly></td> --}}
                                            {{-- <td><input type="text" class="form-control" name="balance" id="" value="{{ $val->balance }}" readonly></td> --}}

                                            {{-- <input type="hidden" class="form-control" name="return_amount" id="" value="{{ $val->return_amount == null ? '' : $val->return_amount}}"> --}}
                                            <td>
                                                <a href="{{ url('edit_student') }}/{{ $val->student_id }}"
                                                    class="btn btn-clrs">Transport Registration
                                                </a>
                                            </td>
                                            <td>
                                                <a href="{{ url('to_drop_student') }}/{{ $val->student_id }}"
                                                    class="btn btn-danger">Drop Transport
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach

                                </tbody>

                            </table>
                            {{-- <input type="submit" class="form-group btn btn-primary" value="Save Attendance"> --}}
                        </form>
                    </div>


                    {{-- ************************************Cancel Treatments************************************************************************** --}}
                    {{--                        *******************************Partials Payments****************************************************** --}}

                </div>
                {{--                @endif --}}

            </div>

        </div>

    </div>


    {{--    </div> --}}


    <!-- Modal -->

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
                alert(id);
            });
        });
    </script>
@endsection
