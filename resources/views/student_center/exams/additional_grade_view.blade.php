@extends('layout.main')
@section('title', 'Additonal Grade Exam')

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
            padding: 10px 4px;
            font-size: 0.7rem;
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
            font-size: 0.8rem;
            line-height: 1.6rem;
            padding: 0.1rem 0.6rem;
            font-weight: 500;
        }

        .t-Button:hover {
            text-decoration: underline;
        }

        Button:focus {
            outline: 0 !important;
        }

        .modalbtnstyle,
        .addrowbtn,
        .applychangesbtn,
        .closebtn {
            background: white;
            color: #006ed0;
            border: none;
            font-weight: 600;
            font-size: 0.8rem;
            line-height: 1.6rem;
            padding: 0.8rem 1.2rem;
        }

        .modalbtnstyle:hover {
            text-decoration: underline;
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
            width: 98%;
            margin-left: 14px;
            /* margin-bottom: 22px;
            margin-top: 16px; */
        }

        .t-Button--danger {
            color: #f44336 !important;
        }
        .toptableexam{
            margin-top: 16px;
        }
        .secondtableexam{
            margin-bottom: 22px;
        }
        /*.container-fluid, .container-lg, .container-md, .container-sm, .container-xl{*/
        /*    background-color: white;*/
        /*}*/
    </style>
    {{--    <div class="row page-titles">--}}

    {{--        <div class="col-md-6 align-self-center text-right offset-6">--}}
    {{--            <div class="d-flex justify-content-end align-items-center">--}}
    {{--                <ol class="breadcrumb">--}}
    {{--                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>--}}
    {{--                    <li class="breadcrumb-item">Manual Exam Entry</li>--}}
    {{--                </ol>--}}
    {{--            </div>--}}
    {{--        </div>--}}
    {{--    </div>--}}
    <div class="container-fluid" style="background-color: white;margin-top: -10px;">
        <div class="row page-titles">
            <div class="col-md-5 align-self-center">
                <h4 class="text-themecolor">Additonal Grade Exam</h4>
            </div>
            <div class="col-md-7 align-self-center text-right">
                <div class="d-flex justify-content-end align-items-center">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{route('additional-grade-list')}}">Additonal Grade Exam List</a></li>
                        <li class="breadcrumb-item active">Additonal Grade Exam</li>
                    </ol>
                    {{--                    <button type="button" class="btn btn-info d-none d-lg-block m-l-15"><i class="fa fa-plus-circle"></i> Create New</button>--}}
                </div>
            </div>
        </div>
    </div>
    {{--********************************new one *******************************************--}}
    {{--****************************************new one************************************************************************                                --}}
    <div class="row" style="margin-top: 0.5rem;">
        <div class="col-12">
            <div class="card">
                <div class="card-body" style="background: #eeeeee;">
                    <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%">
                        <tbody>
                        <tr style="border-bottom: 1px solid #CCC;">
                            <td>
                                <h4 class="card-title heading-blue">Student Additional-Grade Exam (Remove From SGPA & CGPA Cacluation)</h4>
                                <span style="text-align: justify;color: maroon;margin-top: -5px;">In certiain situation where the student Pass or Fail Exam is going to be Additional one.
Additional-Grade exams will show in transcript with grade but not part of SGPA and CGPA caclulation.
</span>
                            </td>
                        </tr>
                        </tbody>
                    </table>
                    {{-- Student Info Form--}}
                    <form action="{{route('additional-grade-list')}}" method="GET">
                        <div class="row" style="margin-top: 22px;">
                            <div class="col-md-3">
                                <div class="form-group searchstudentclass">
                                    <input type="text" class="form-control inquiry_id_check keyupupperinput"
                                           id="search_student" name="search_student" placeholder="Search Student by ID"
                                           value="{{ isset($student_id) ? $student_id : '' }}" autocomplete="off" pattern="^[0-9-( )]+$">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <button type="submit" name="submitbtn" value="submitbtn" class="btn btn-primary"
                                >Search</button>
                            </div>

                        </div>
                    </form>
                    {{-- Student Info Form--}}

                    {{-- Student Info --}}
                    @if($data != null)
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
    {{--                                *******************************************************************--}}

    {{--        *******************************************************--}}
    <div class="row" >
        <div class="col-12">
            {{--                    <h4 class="text-themecolor heading-blue">Student Manual Exam Entry</h4>--}}
            {{--                    <span style="text-align: justify;color: maroon;margin-top: -5px;">This page is used to add student marks--}}
            {{--                        without Offer No. You can not update or delete previous records.<br>--}}
            {{--                        Recent entry in one day time period is available for updation and deletion.<br></span>--}}
            <div class="card-body">
                <h4 class="card-title"></h4>
                <h6 class="card-subtitle"></h6>
                {{--                        <div class="table-responsive m-t-0">--}}
                {{--                            <h3>Approved Batch Curriculum</h3>--}}
                @if($semester != null)


{{--                    @csrf--}}
{{--                                                            <input type="hidden" name="searchpatient" value="{{$searchpatient}}">--}}
{{--                                                            <input type="hidden" name="searchedclass" value="{{$searchedclass}}">--}}
                    <div class="table-responsive">
                        <table class="table color-table primary-table">

                            <?php


                            //                    echo '<pre>';
                            //                    print_r($semester);
                            //                    die;
                            $all_tot_marks=0;
                            $all_cr=0;
                            ?>


                            @foreach($semester as $val)

                                <thead>
                                <tr>
                                    <th>Course ID</th>
                                    <th>Course Code</th>
                                    <th>Course Title</th>
                                    <th>Cr-Hrs</th>
                                    <th>Obtain Marks</th>
                                    <th>Total Marks</th>
                                    <th>Grade</th>
                                    <th>GPA</th>
                                    <th>Occurrence</th>
                                    <th>Edit</th>
                                </tr>
                                </thead>

                                <tbody>

                                <?php
                                $count=0;

                                ?>

                                <tr style="color: #2587be">
                                    <td><label><b>{{$val->semester}}</b></label></td>
                                </tr>
                                <?php $count++; ?>

                                <?php
                                $tot_marks=0;
                                $cr=0;
                                ?>

                                @foreach($exams_list as $class_schedules)
                                    @if($class_schedules->semester == $val->semester )
                                        <tr>
                                            <td>{{$class_schedules->course_id}}</td>
                                            <td>{{$class_schedules->course_code}}</td>
                                            <td>{{$class_schedules->course_title}}</td>
                                            <?php      $cr+= $class_schedules->credit_hrs;
                                            $all_cr+= $class_schedules->credit_hrs;
                                            ?>
                                            <td>{{$class_schedules->credit_hrs}}</td>
                                            <?php

                                            $tot_marks+=$class_schedules->obtained_marks;
                                            $all_tot_marks+=$class_schedules->obtained_marks;

                                            ?>
                                            <td>{{$class_schedules->obtained_marks}}</td>
                                            <td>{{$class_schedules->total_marks}}</td>
                                            <td>{{$class_schedules->grade}}</td>
                                            <td>{{$class_schedules->gpa}}</td>
                                            <td>{{$class_schedules->occurrence}}</td>
                                            <form action="{{url('studentcenter/studentexam/additional-grade-edit')}}" method="get">
                                                @csrf
                                                <input type="hidden" class="form-control"   readonly name="c_id" value="{{$class_schedules->course_id}}">
                                                <input type="hidden" class="form-control"   readonly name="c_code" value="{{$class_schedules->course_code}}">
                                                <input type="hidden" class="form-control"   readonly name="c_title" value="{{$class_schedules->course_title}}">
                                                <input type="hidden" class="form-control"   readonly name="t_marks" value="{{$class_schedules->total_marks}}">
                                                <input type="hidden" class="form-control"   readonly name="grade" value="{{$class_schedules->grade}}">
                                                <input type="hidden" class="form-control"   readonly name="gpa" value="{{$class_schedules->gpa}}">
                                                <input type="hidden" class="form-control"  readonly name="semester"  value="{{$val->semester}}">
                                                <input type="hidden" class="form-control"   readonly name="cr_hrs" value="{{$class_schedules->credit_hrs}}">
                                                <input type="hidden" name="student_id" value="{{$student_id}}">

                                                <td><input type="submit"  name="submit" style="background-color: #fb9678;color: white;" class="btn" value="Edit" ></td>
                                            </form>
{{--                                                                                                        <form action="{{url('studentcenter/studentexam/manual-exam-delete')}}" method="get">--}}
{{--                                                                                                            @csrf--}}
{{--                                                                                                            <input type="hidden" class="form-control"   readonly name="c_id" value="{{$class_schedules->course_id}}">--}}
{{--                                                                                                            <input type="hidden" class="form-control"   readonly name="c_code" value="{{$class_schedules->course_code}}">--}}
{{--                                                                                                            <input type="hidden" class="form-control"   readonly name="c_title" value="{{$class_schedules->course_title}}">--}}
{{--                                                                                                            <input type="hidden" class="form-control"   readonly name="t_marks" value="{{$class_schedules->total_marks}}">--}}
{{--                                                                                                            <input type="hidden" class="form-control"   readonly name="grade" value="{{$class_schedules->grade}}">--}}
{{--                                                                                                            <input type="hidden" class="form-control"   readonly name="gpa" value="{{$class_schedules->gpa}}">--}}
{{--                                                                                                            <input type="hidden" class="form-control"  readonly name="semester"  value="{{$val->semester}}">--}}
{{--                                                                                                            <input type="hidden" class="form-control"   readonly name="cr_hrs" value="{{$class_schedules->credit_hrs}}">--}}
{{--                                                                                                            <input type="hidden" name="student_id" value="{{$student_id}}">--}}

{{--                                                                                                            <td><input type="submit"  name="submit" style="background-color: #fb9678;color: white;" class="btn" value="Delete" ></td>--}}
{{--                                                                                                        </form>--}}

                                        </tr>
                                    @endif
                                @endforeach
                                <tr>

                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td><b>{{number_format($cr)}}</></td>


                                    <td><b>{{$tot_marks}}</b></td>
                                    <td></td>
                                </tr>
                                @endforeach
                                <tr>

                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td style="background-color:salmon;">{{$all_cr}}</td>


                                    <td></td>
                                    <td></td>
                                </tr>

                                </tbody>

                        </table>
{{--                                                                <input type="submit" class="form-group btn btn-primary" value="Save Attendance">--}}
                    </div>
                                            </div>

                @endif

                {{--************************************Cancel Treatments**************************************************************************--}}
                {{--                        *******************************Partials Payments******************************************************--}}




                {{--                       ************************************************************************--}}
            </div>


        </div>
{{--    </div>--}}

{{--    ********************Additional Grade Exam*******************************************************--}}
    <div class="row" >
        <div class="col-12">
            {{--                    <h4 class="text-themecolor heading-blue">Student Manual Exam Entry</h4>--}}
            {{--                    <span style="text-align: justify;color: maroon;margin-top: -5px;">This page is used to add student marks--}}
            {{--                        without Offer No. You can not update or delete previous records.<br>--}}
            {{--                        Recent entry in one day time period is available for updation and deletion.<br></span>--}}
            <div class="card-body">
                <h4 class="card-title"></h4>
                <h6 class="card-subtitle"></h6>
                {{--                        <div class="table-responsive m-t-0">--}}
                                            <h3>Student Additional Grade Exams</h3>
                @if($additional_grade != null)


                    {{--                    @csrf--}}
                    {{--                                                            <input type="hidden" name="searchpatient" value="{{$searchpatient}}">--}}
                    {{--                                                            <input type="hidden" name="searchedclass" value="{{$searchedclass}}">--}}
                    <div class="table-responsive">
                        <table class="table color-table primary-table">

                            <?php


                            //                    echo '<pre>';
                            //                    print_r($semester);
                            //                    die;
                            $all_tot_marks=0;
                            $all_cr=0;
                            ?>


{{--                            @foreach($semester as $val)--}}

                                <thead>
                                <tr>
                                    <th>Course ID</th>
                                    <th>Course Code</th>
                                    <th>Course Title</th>
                                    <th>Cr-Hrs</th>
                                    <th>Obtain Marks</th>
                                    <th>Total Marks</th>
                                </tr>
                                </thead>

                                <tbody>

                                <?php
                                $count=0;

                                ?>

{{--                                <tr style="color: #2587be">--}}
{{--                                    <td><label><b>{{$val->semester}}</b></label></td>--}}
{{--                                </tr>--}}
                                <?php $count++; ?>

                                <?php
                                $tot_marks=0;
                                $cr=0;
                                ?>

                                @foreach($additional_grade as $class_schedules)
                                    @if($class_schedules->semester == $val->semester )
                                        <tr>
                                            <td>{{$class_schedules->course_id}}</td>
                                            <td>{{$class_schedules->course_code}}</td>
                                            <td>{{$class_schedules->course_title}}</td>
                                            <?php      $cr+= $class_schedules->credit_hrs;
                                            $all_cr+= $class_schedules->credit_hrs;
                                            ?>
                                            <td>{{$class_schedules->credit_hrs}}</td>
                                            <?php

                                            $tot_marks+=$class_schedules->obtained_marks;
                                            $all_tot_marks+=$class_schedules->obtained_marks;

                                            ?>
                                            <td>{{$class_schedules->obtained_marks}}</td>
                                            <td>{{$class_schedules->total_marks}}</td>
                                            <form action="{{url('studentcenter/studentexam/additional-grade-edit')}}" method="get">
                                                @csrf
                                                <input type="hidden" class="form-control"   readonly name="c_id" value="{{$class_schedules->course_id}}">
                                                <input type="hidden" class="form-control"   readonly name="c_code" value="{{$class_schedules->course_code}}">
                                                <input type="hidden" class="form-control"   readonly name="c_title" value="{{$class_schedules->course_title}}">
                                                <input type="hidden" class="form-control"   readonly name="t_marks" value="{{$class_schedules->total_marks}}">
                                                <input type="hidden" class="form-control"  readonly name="semester"  value="{{$val->semester}}">
                                                <input type="hidden" class="form-control"   readonly name="cr_hrs" value="{{$class_schedules->credit_hrs}}">
                                                <input type="hidden" name="student_id" value="{{$student_id}}">

                                                <td><input type="submit"  name="submit" style="background-color: #fb9678;color: white;" class="btn" value="Edit" ></td>
                                            {{--                                            </form>--}}
                                            {{--                                                                                                        <form action="{{url('studentcenter/studentexam/manual-exam-delete')}}" method="get">--}}
                                            {{--                                                                                                            @csrf--}}
                                            {{--                                                                                                            <input type="hidden" class="form-control"   readonly name="c_id" value="{{$class_schedules->course_id}}">--}}
                                            {{--                                                                                                            <input type="hidden" class="form-control"   readonly name="c_code" value="{{$class_schedules->course_code}}">--}}
                                            {{--                                                                                                            <input type="hidden" class="form-control"   readonly name="c_title" value="{{$class_schedules->course_title}}">--}}
                                            {{--                                                                                                            <input type="hidden" class="form-control"   readonly name="t_marks" value="{{$class_schedules->total_marks}}">--}}
                                            {{--                                                                                                            <input type="hidden" class="form-control"   readonly name="grade" value="{{$class_schedules->grade}}">--}}
                                            {{--                                                                                                            <input type="hidden" class="form-control"   readonly name="gpa" value="{{$class_schedules->gpa}}">--}}
                                            {{--                                                                                                            <input type="hidden" class="form-control"  readonly name="semester"  value="{{$val->semester}}">--}}
                                            {{--                                                                                                            <input type="hidden" class="form-control"   readonly name="cr_hrs" value="{{$class_schedules->credit_hrs}}">--}}
                                            {{--                                                                                                            <input type="hidden" name="student_id" value="{{$student_id}}">--}}

                                            {{--                                                                                                            <td><input type="submit"  name="submit" style="background-color: #fb9678;color: white;" class="btn" value="Delete" ></td>--}}
                                            {{--                                                                                                        </form>--}}

                                        </tr>
                                    @endif
                                @endforeach
                                <tr>

                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td><b>{{number_format($cr)}}</></td>


                                    <td><b>{{$tot_marks}}</b></td>
                                    <td></td>
                                </tr>
{{--                                @endforeach--}}
                                <tr>

                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td style="background-color:salmon;">{{$all_cr}}</td>


                                    <td></td>
                                    <td></td>
                                </tr>

                                </tbody>

                        </table>
                        {{--                                                                <input type="submit" class="form-group btn btn-primary" value="Save Attendance">--}}
                    </div>
            </div>

            @endif

            {{--************************************Cancel Treatments**************************************************************************--}}
            {{--                        *******************************Partials Payments******************************************************--}}




            {{--                       ************************************************************************--}}
        </div>


    </div>
@endsection

@section('script')

    <script>
        $(document).ready(function() {

            $(".add-row").click(function() {
                var add = '<tr>';
                add += '<td class="t-Report-cell" align="center" headers="CHECK$01">';
                add +=
                    '<input type="checkbox" name="record" value="1" style="margin-left: -4px;" autocomplete="off"></td>';
                add += '<td class="t-Report-cell" headers="COURSE_ID">';
                add +=
                    '<select name="f02" class="u-TF-item u-TF-item--select " id="f02_0002" autocomplete="off" style="width: 360px;">';
                add += '<option value="" selected="selected"></option>';
                add += '<option value="8813">Advanced Computer Programming</option>';
                add += '<option value="8794">Advanced Computer Programming</option>';
                add += '<option value="8792">Advanced DBMS</option>';
                add += '<option value="8801">Advanced Operating Systems</option>';
                add += '<option value="8751">Advanced Web Technologies</option>';
                add += '<option value="8418">Applied Physics</option>';
                add += '<option value="8419">Applied Physics (Practical)</option>';
                add += '<option value="8733">Artificial Intelligence (Practical)</option>';
                add += '<option value="8732">Artificial Intelligence (Theory)</option>';
                add += '</select>';
                add += '</td>';
                add += '<td class="t-Report-cell" headers="OFFER_NO_DISPLAY">&nbsp;</td>';
                add += '<td class="t-Report-cell" headers="OFFER_TYPE">&nbsp;</td>';
                add += '<td class="t-Report-cell" headers="SEMESTER_ID">';
                add +=
                    '<select name="f05" class="u-TF-item u-TF-item--select " id="f05_0002" autocomplete="off">';
                add += '<option value="1">I</option>';
                add += '<option value="2">II</option>';
                add += '<option value="3">III</option>';
                add += '<option value="4">IV</option>';
                add += '<option value="5">V</option>';
                add += '<option value="6">VI</option>';
                add += '<option value="7">VII</option>';
                add += '<option value="8">VIII</option>';
                add += '<option value="50">Electives</option>';
                add += '<option value="" selected="selected"></option>';
                add += '</select>';
                add += '</td>';
                add += '<td class="t-Report-cell" headers="ENTRY_DATE_DISPLAY">02-JAN-23</td>';
                add += '<td class="t-Report-cell" headers="EXAM_DATE">';
                add +=
                    '<input type="date" class="u-TF-item u-TF-item--datepicker hasDatepicker" id="f09_0002" name="f09" maxlength="2000" size="8" value="02-JAN-23" autocomplete="off">';
                add += '</td>';
                add +=
                    '<td class="t-Report-cell" headers="ENTRY_USER_DISPLAY"><span style="color:black;">Syed Muhammad Waleed</span>';
                add += '</td>';
                add += '<td class="t-Report-cell" align="center" headers="WRITTEN_TEST_OBT">';
                add +=
                    '<input type="text" name="f10" size="5" maxlength="2000" value="" class="u-TF-item u-TF-item--text " style="text-align:center;" id="f10_0002" autocomplete="off">';
                add += '</td>';
                add += '<td class="t-Report-cell" align="center" headers="WRITTEN_TEST">';
                add +=
                    '<input type="text" name="f11" size="5" maxlength="2000" value="" class="u-TF-item u-TF-item--text " style="text-align:center;" id="f11_0002" autocomplete="off">';
                add += '</td>';
                add += '</tr>';
                $(".tableaddnewexamentry tbody").append(add);
            });

            // Find and remove selected table rows
            $(".delete-row").click(function() {
                $(".tableaddnewexamentry tbody").find('input[name="record"]').each(function() {
                    if ($(this).is(":checked")) {
                        $(this).parents("tr").remove();
                    }
                });
                $(":checkbox[name=selectAll]").prop('checked', false);
            });
        });

        $(':checkbox[name=selectAll]').click(function() {
            $(':checkbox[name=record]').prop('checked', this.checked);
        });
    </script>
@endsection
