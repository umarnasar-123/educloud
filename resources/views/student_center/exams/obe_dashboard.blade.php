@extends('layout.main')
@section('title', 'Student OBE Dashboard')

@section('main')

    <style>
        .requiredstarcolor {
            color: red;
        }

        .buttondisabled {
            pointer-events: none;
            cursor: default;
        }

        .heading-blue {
            margin-bottom: 0.5rem;
            font-weight: 300;
            color: inherit;
        }

        .wizard-content .wizard>.steps .step {
            background-color: #eee;
            color: #787676;
            display: inline-block;
            position: absolute;
            top: 0;
            left: 50%;
            margin-left: -24px;
            z-index: 10;
            text-align: center;
        }

        .modalbtnstyle,
        .addrowbtn,
        .applychangesbtn,
        .closebtn {
            background: white;
            color: #2962ff;
            border: none;
        }

        .modalbtnstyle:hover {
            text-decoration: underline;
        }

        .addrowbtn:hover,
        .applychangesbtn:hover,
        .closebtn:hover {
            background-color: #fff;
            box-shadow: 0 0 0 1px rgb(0 0 0 / 15%) inset;
        }

        .modal-content {
            position: relative;
            display: flex;
            flex-direction: column;
            width: 1359px;
            pointer-events: auto;
            background-color: #fff;
            background-clip: padding-box;
            border: 1px solid rgba(0, 0, 0, .2);
            border-radius: 0.3rem;
            outline: 0;
        }

        .modal {
            padding-right: 870px !important;
        }

        .t-Report-cell,
        .t-Report-colHead {
            border: 1px solid #e6e6e6;
            padding: 8px 12px;
            font-size: 0.8rem;
        }

        .t-Report-colHead {
            border: 1px solid #e6e6e6;
            font-weight: 500;
            /* padding: 8px 52px; */
        }

        .t-Report-colHead2 {
            border: 1px solid #e6e6e6;
            padding: 8px 14px;
            font-weight: 500;
        }

        .t-Button {
            background-color: transparent;
            border: none;
            color: #0076df;
            font-size: 0.8;
            line-height: 1.6rem;
            padding: 0.1rem 0.6rem;
            font-weight: 500;
        }

        .t-Button:hover {
            box-shadow: 0 0 0 1px rgb(0 0 0 / 15%) inset;
            color: #0076df;
            z-index: 100;
            outline: 0 !important;
            border: none;
        }

        Button:focus {
            outline: 0 !important;
        }

        /* .select2-container{
                                            width: 250px !important;
                                        } */
        .t-Button--danger {
            color: #f44336 !important;
        }

        .selectlist {
            -webkit-appearance: none;
            width: 795px;
            -moz-appearance: none;
            border: none;
            text-indent: 0.1rem;
            background-image: url(data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSI0MDAiIGhlaWdodD0iMjAwIiB2aWV3Qm94PSItOTkuNSAwLjUgNDAwIDIwMCIgZW5hYmxlLWJhY2tncm91bmQ9Im5ldyAtOTkuNSAwLjUgNDAwIDIwMCI+PHBhdGggZmlsbD0iIzQ0NCIgZD0iTTE1Ni4yNSA3My43YzAgMS42LS42MTIgMy4yLTEuODI1IDQuNDI1bC01NC40MjUgNTQuNDI1LTU0LjQyNS01NC40MjVjLTIuNDM4LTIuNDM4LTIuNDM4LTYuNCAwLTguODM3czYuNC0yLjQzOCA4LjgzNyAwbDQ1LjU4OCA0NS41NzQgNDUuNTc1LTQ1LjU3NWMyLjQzOC0yLjQzOCA2LjM5OS0yLjQzOCA4LjgzNyAwIDEuMjI2IDEuMjI2IDEuODM4IDIuODI1IDEuODM4IDQuNDEzeiIvPjwvc3ZnPg==);
            background-repeat: no-repeat;
            background-position: 100% 50%;
            background-size: 3.2rem 1.6rem;
            padding-right: 8.2rem;
            color: #202020;
            background-color: #f9f9f9;
            border-color: #c9c4c4 !important;
        }

        /* Style the tab */
        .tab {
            overflow: hidden;
            /* border: 1px solid #ccc; */
            background-color: #f1f1f1;
        }

        /* Style the buttons inside the tab */
        .tab button {
            background-color: inherit;
            float: left;
            border: none;
            outline: none;
            cursor: pointer;
            padding: 3px 22px;
            transition: 0.3s;
            font-size: 14px;
        }

        /* Change background color of buttons on hover */
        .tab button:hover {
            color: #0076df;
        }

        /* Create an active/current tablink class */
        .tab button.active {
            border-bottom: 2px solid #006ed0;
            background-color: transparent;
            color: #006ed0;
            box-shadow: 0 0 0 1px #0076df inset;
        }

        .tab button.active2 {
            border: none;
            border-bottom: 2px solid #006ed0;
            background-color: transparent;
            color: #006ed0;
        }

        /* Style the tab content */
        .tabcontent {
            display: none;
            padding: 6px 12px;
            border: 1px solid #ccc;
            border-top: none;
        }

        .t-Region-headerItems--title h2 {
            border-bottom-right-radius: 0 !important;
            border-bottom-left-radius: 0 !important;
            border-bottom: 1px solid rgba(0, 0, 0, .075);
            width: 100%;
            font-size: 1.0rem;
            font-weight: 500;
            line-height: 2.4rem;
            display: flex;
            align-items: center;
        }

        table {
            width: 100%;
        }

        .t-Body-title {
            display: none;
            background: white;
            padding-top: 10px;
            padding-bottom: 2px;
            margin-top: 12px;
        }

        .profiledata {
            display: none;
        }

        .nostdrecord {
            color: red;
            font-size: 15px;
            padding: 11px;
            margin-left: 44px;
        }

        .btn-circle {
            border-radius: 100%;
            width: 52px;
            height: 43px;
            padding: 1px;
        }
    </style>

    <div class="container-fluid" style="background: white;margin-top: -10px;">
        <div class="row page-titles">
            <div class="col-md-5 align-self-center">
                <h4 class="text-themecolor">Student OBE Dashboard</h4>
            </div>
            <div class="col-md-7 align-self-center text-right">
                <div class="d-flex justify-content-end align-items-center">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item active">Student OBE Dashboard</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <div class="row" style="margin-top: 2rem;">
        <div class="col-12">
            @if (session()->has('status'))
                <div class="alert alert-success">
                    {{ session()->get('status') }}
                </div>
            @endif
            <div class="card">
                <div class="card-body" style="background: #eeeeee;">
                    <h4 class="text-themecolor heading-blue">Student OBE Dashboard</h4>
                    <span style="text-align: justify;color: maroon;margin-top: -5px;">
                        This page is used to view Student OBE related information.
                    </span>
                    {{-- Student Info Form --}}
                    <form action="{{ route('obe-dashboard-list') }}" method="GET" style="margin-top: 15px;"
                        enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group searchstudentclass">
                                    <input type="text"
                                        class="form-control inquiry_id_check keyupupperinput get_search_std_id"
                                        id="search_student" name="search_student" placeholder="Search Student by ID"
                                        value="{{ isset($student_id) ? $student_id : '' }}" autocomplete="off" required>
                                    @if ($errors->first('search_student'))
                                        {{ $errors->first('search_student') }}
                                    @endif
                                </div>
                            </div>
                            <div class="col-md-2">
                                <button type="submit" name="submitbtn" value="submitbtn" class="btn btn-primary"
                                    style="margin-top: 2px;">Search</button>
                            </div>

                        </div>
                    </form>
                    {{-- Student Info Form --}}

                    {{-- Student Info --}}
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
                                                                        $class_code_id =
                                                                            $get_class_code_data->class_code_id;
                                                                        $class_code = $get_class_code_data->class_code;
                                                                        $semester_id =
                                                                            $get_class_code_data->semester_id;
                                                                        $project_id = $get_class_code_data->project_id;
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
                                                                    @else
                                                                    @endif

                                                                    @php
                                                                        $get_faculty = DB::table(
                                                                            'all_student_active_vl',
                                                                        )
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
                    {{-- No Record Error Message --}}
                    @if (isset($show_all_view))
                        @if ($show_all_view == false && $search_message == false)
                            <div class="nostdrecord">
                                Student Not Found
                            </div>
                        @endif
                    @endif
                    {{-- No Record Error Message --}}
                </div>
            </div>
        </div>
    </div>




    <div class="card profiledata">
        <div class="card-body" style="background: white">
            <div class="tab">
                <button class="tablinks active2" onclick="openCity(event, 'midterm_admitcard_tab')">PLO Attainment
                    Summary</button>
                <button class="tablinks" onclick="openCity(event, 'midterm_admitcard_withbalance_tab')">PLO Attainment
                    Semester Wise</button>
                <button class="tablinks" onclick="openCity(event, 'cancel_midterm_admitcard_tab')">PLO Attainment Subject
                    Wise</button>
            </div>

            <div id="midterm_admitcard_tab" class="tabcontent">
                <div class="card">
                    <div class="card-body" style="background: white">
                        <h4 class="card-title">PLO Attainment Summary</h4>
                        <hr>
                        <div class="row">
                            <div class="col-12">
                                {{--                                @if ($plo_attainment_sem_wise != null) --}}
                                @if ($summary != null)
                                    <div class="table-responsive">
                                        <table class="table color-table primary-table">
                                            {{--                                            @foreach ($offer as $offers) --}}
                                            {{--                                                <thead> --}}
                                            {{--                                                <tr style="color: #ffffff;background: #2b2b2b;font-weight: 500;"> --}}

                                            {{--                                                    <td colspan="12">{{$offers->offer_type}}</td> --}}
                                            {{--                                                </tr> --}}
                                            {{--                                                </thead> --}}
                                            <thead>
                                                <tr>
                                                    <th>PLO</th>
                                                    <th>Attainment %</th>
                                                </tr>
                                            </thead>

                                            <tbody>
                                                <?php

                                                ?>
                                                @foreach ($summary as $val)
                                                    {{--                                                @if ($offers->offer_type == $val->offer_type) --}}
                                                    <tr>
                                                        <td>{{ $val->plo_outcomes }}</td>
                                                        <td>{{ $val->plo_per }}</td>
                                                    </tr>
                                                    {{--                                                @endif --}}
                                                @endforeach
                                                {{--                                            @endforeach --}}
                                            </tbody>
                                        </table>
                                    </div>
                                    {{--                                @else --}}
                                    {{--                                    <span style="padding: 21px;color: red;font-weight: 600;">Note: Sorry! no previous registered courses found against your account</span> --}}
                                    {{--                                @endif --}}
                                @else
                                    <span style="padding: 21px;color: red;font-weight: 600;">Note: Sorry! no previous
                                        registered courses found against your account</span>
                                @endif
                            </div>
                        </div>
                        <!-- row -->
                    </div>
                </div>
            </div>

            <div id="midterm_admitcard_withbalance_tab" class="tabcontent">
                <div class="card">
                    <div class="card-body" style="background: white">
                        <h4 class="card-title">PLO Attainment Semester Wise</h4>
                        <hr>
                        <div class="row">
                            <div class="col-12">
                                @if ($plo_attainment_sem_wise != null)
                                    <div class="table-responsive">
                                        <table class="table color-table primary-table">
                                            @foreach ($offer as $offers)
                                                <thead>
                                                    <tr style="color: #ffffff;background: #2b2b2b;font-weight: 500;">

                                                        <td colspan="12">{{ $offers->offer_type }}</td>
                                                    </tr>
                                                </thead>
                                                <thead>
                                                    <tr>
                                                        <th>PLO</th>
                                                        <th>Attainment %</th>
                                                    </tr>
                                                </thead>

                                                <tbody>
                                                    @foreach ($plo_attainment_sem_wise as $val)
                                                        @if ($offers->offer_type == $val->offer_type)
                                                            <tr>
                                                                <td>{{ $val->plo_outcomes }}</td>
                                                                <td>{{ $val->plo_per }}</td>
                                                            </tr>
                                                        @endif
                                                    @endforeach
                                            @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                @else
                                    <span style="padding: 21px;color: red;font-weight: 600;">Note: Sorry! no previous
                                        registered courses found against your account</span>
                                @endif
                            </div>
                        </div>
                        <!-- row -->
                    </div>
                </div>
            </div>

            <div id="cancel_midterm_admitcard_tab" class="tabcontent">
                <div class="card">
                    <div class="card-body" style="background: white">
                        <h4 class="card-title">PLO Attainment Subject Wise</h4>
                        <hr>
                        <div class="row">
                            <div class="col-12">

                                @if ($subject_wise != null)
                                    <div class="table-responsive">
                                        <table class="table color-table primary-table">
                                            @foreach ($offer as $offers)
                                                <thead>
                                                    <tr style="color: #ffffff;background: #2b2b2b;font-weight: 500;">

                                                        <td colspan="15">{{ $offers->offer_type }}</td>
                                                    </tr>
                                                </thead>
                                                <thead>
                                                    <tr>
                                                        <th>Course Title</th>
                                                        <th>Offer No</th>
                                                        <th>PLO-1</th>
                                                        <th>PLO-2</th>
                                                        <th>PLO-3</th>
                                                        <th>PLO-4</th>
                                                        <th>PLO-5</th>
                                                        <th>PLO-6</th>
                                                        <th>PLO-7</th>
                                                        <th>PLO-8</th>
                                                        <th>PLO-9</th>
                                                        <th>PLO-10</th>
                                                        <th>PLO-11</th>
                                                        <th>PLO-12</th>
                                                    </tr>
                                                </thead>

                                                <tbody>
                                                    @foreach ($subject_wise as $val)
                                                        @if ($offers->offer_type == $val->offer_type)
                                                            <tr>
                                                                <td>{{ $val->course_title }}</td>
                                                                <form
                                                                    action="{{ url('studentcenter/studentexam/obe-activity-wise') }}"
                                                                    method="get">
                                                                    <td><input type="submit" name="offer_no"
                                                                            value="{{ $val->offer_no }}"
                                                                            class="modalbtnstyle btn btn-circle "
                                                                            align="center"
                                                                            style="background-color:#fb9678; color: whitesmoke "
                                                                            data-id="{{ $val->offer_no }}"></td>
                                                                    <input type="hidden" name="student_id"
                                                                        value="{{ $student_id }}">
                                                                </form>
                                                                <td>{{ $val->plo1 }}</td>
                                                                <td>{{ $val->plo2 }}</td>
                                                                <td>{{ $val->plo3 }}</td>
                                                                <td>{{ $val->plo4 }}</td>
                                                                <td>{{ $val->plo5 }}</td>
                                                                <td>{{ $val->plo6 }}</td>
                                                                <td>{{ $val->plo7 }}</td>
                                                                <td>{{ $val->plo8 }}</td>
                                                                <td>{{ $val->plo9 }}</td>
                                                                <td>{{ $val->plo10 }}</td>
                                                                <td>{{ $val->plo11 }}</td>
                                                                <td>{{ $val->plo12 }}</td>
                                                            </tr>
                                                        @endif
                                                    @endforeach
                                            @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                @else
                                    <span style="padding: 21px;color: red;font-weight: 600;">Note: Sorry! no previous
                                        registered courses found against your account</span>
                                @endif

                            </div>
                        </div>
                        <!-- row -->
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{--    </div> --}}





    {{--    ******************************************************************* --}}

    <div class="modal fade" id="AttendancedetailModal" tabindex="-1" role="dialog"
        aria-labelledby="extrahostelfeepkgModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="extrahostelfeepkgModalLabel">CLO & PLO Attainment Activity Wise</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-12">


                            <table class="attendance_detail_body">

                            </table>
                        </div>
                    </div>
                </div>
                {{-- <div class="modal-footer">
                <button type="button" class="addrowbtn delete-row">Delete Checked Row</button>
                <button type="button" class="addrowbtn add-row">Add Row</button>
                <div style="margin-left: 890px;">
                <button type="button" class="closebtn" data-dismiss="modal">Close</button>
                <button type="button" class="applychangesbtn">Apply changes</button>
            </div>
        </div> --}}
            </div>
        </div>
    </div>


    {{--    ******************************************************* --}}














@endsection


@section('script')

    @if (isset($show_all_view))
        @if ($show_all_view == true)
            <script>
                $('.t-Body-title').show();
                $('.profiledata').show();
            </script>
        @endif
    @endif

    <script>
        $(document).ready(function() {

            $('.modalbtnstyle').click(function(e) {

                e.preventDefault();

                var offer_no = $(this).attr('data-id');

                var student_id = $('#search_student').val();


                $.ajax({

                    url: "{{ route('studentcenter-studentexam-obe-detail') }}",

                    type: "GET",

                    data: {

                        offer_no: offer_no,

                        student_id: student_id

                    },

                    success: function(data) {

                        $('.attendance_detail_body').empty().append(data.obe_detail_list);

                        $('#AttendancedetailModal').modal('show');

                    }

                })


            });

        });
    </script>
    <script>
        $('#midterm_admitcard_tab').show();

        function openCity(evt, cityName) {
            var i, tabcontent, tablinks;
            tabcontent = document.getElementsByClassName("tabcontent");
            for (i = 0; i < tabcontent.length; i++) {
                tabcontent[i].style.display = "none";
            }
            tablinks = document.getElementsByClassName("tablinks");
            for (i = 0; i < tablinks.length; i++) {
                tablinks[i].className = tablinks[i].className.replace(" active2", "");
                tablinks[i].className = tablinks[i].className.replace(" active", "");
            }
            document.getElementById(cityName).style.display = "block";
            evt.currentTarget.className += " active";
        }
    </script>
@endsection
