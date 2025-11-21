@extends('layout.main')
@section('title','Unofficial Transcript')

@section('main')

        <!-- ============================================================== -->
    <!-- End Left Sidebar - style you can find in sidebar.scss  -->
    <!-- ============================================================== -->
    <!-- ============================================================== -->
    <!-- Page wrapper  -->
    <!-- ============================================================== -->
    {{--    <div class="page-wrapper">--}}
    <!-- ============================================================== -->
    <!-- Container fluid  -->
    <!-- ============================================================== -->

    <style>
        .tabcontent {
            display: none;
            padding: 6px 12px;
            border: 1px solid #ccc;
            border-top: none;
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
    </style>
    <div class="container-fluid" style="background-color: white;margin-top: -10px;">
        <div class="row page-titles">
            <div class="col-md-5 align-self-center">
                <h4 class="text-themecolor">Student Unofficial Transcript</h4>
            </div>
            <div class="col-md-7 align-self-center text-right">
                <div class="d-flex justify-content-end align-items-center">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                        <li class="breadcrumb-item active">Student Unofficial Transcript</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

        {{--****************************************new one************************************************************************                                --}}
        <div class="row" style="margin-top: 2rem;">
            <div class="col-12">
                <div class="card">
                    <div class="card-body" style="background: #eeeeee;">
                        <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%">
                            <tbody>
                            <tr style="border-bottom: 1px solid #CCC;">
                                <td>
                                    <h4 class="card-title heading-blue"> Student Unofficial Transcript</h4>
                                    <span style="text-align: justify;color: maroon;margin-top: -5px;">This page is used to view and print student unofficial transcript.</span>
                                </td>
                            </tr>
                            </tbody>
                        </table>
                        {{-- Student Info Form--}}
                                            <form action="{{route('examination-unofficial-transcript-list')}}" method="GET">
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
        <!-- row tab1 -->
        <div class="row profiledata">

            <div class="col-md-12">
                <div class="card">
                    <div class="card-body tab">
                        {{--                        <h4 class="card-title">Nav Pills Tabs</h4>--}}
                        <ul class="nav nav-pills m-t-30 justify-content-end m-b-30">
                            <button class="tablinks active btn btn-info rs-100" onclick="openCity(event, 'gel_infooo')">
                                Unofficial Transcript
                            </button>&nbsp;
                            <button class="tablinks btn btn-info rs-100" onclick="openCity(event, 'wk_exp')">Semester GPA & CGPA</button>&nbsp;
                            {{--                            <button class="tablinks btn btn-info" onclick="openCity(event, 'cet_tec')">Certificates</button>&nbsp;--}}
                            <button class="tablinks btn btn-info rs-100" onclick="openCity(event, 'language_proficiency')">
                                Assessment Detail
                            </button>&nbsp;
                            {{-- <button class="tablinks btn btn-info  rs-100" onclick="openCity(event, 'academic_detail')">
                                Assessment Break Up
                            </button>&nbsp; --}}
                            <button class="tablinks btn btn-info  rs-100" onclick="openCity(event, 'alumni_graduate')">
                                Assessment GPA
                            </button>&nbsp;
                            <button class="tablinks btn btn-info rs-100" onclick="openCity(event, 'grading_criteria')">Curriculum</button>&nbsp;
                            <button class="tablinks btn btn-info rs-100" onclick="openCity(event, 'unofficial_dmc')">Printing Transcript</button>&nbsp;
                            <button class="tablinks btn btn-info rs-100" onclick="openCity(event, 'degree_completion')">Degree Completion Status</button>&nbsp;
                            {{--                            <button class="tablinks btn btn-info" onclick="openCity(event, 'course_contents')">Course Contents</button>--}}

                        </ul>

                        {{--                            *********************TAB1********************************--}}
                        <div class="tabcontent br-n pn " id="gel_infooo" style="display: block;">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title">Unofficial Transcript</h4>
                                    <hr>
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="card-body">

                                                <section>
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <div class="table-responsive ">
                                                                <table class="table color-table primary-table">
                                                                    <tbody>
                                                                    <?php
                                                                    $tot_sem_cr = 0;
                                                                    $tot_sem_obt_marks = 0;
                                                                    $tot_sem_tot_marks = 0;


                                                                    ?>
                                                                    @foreach($semester1 as $sem)
                                                                        <tr>

                                                                            <td colspan="8"
                                                                                style="background: #BA9F33">{{$sem->semester}}</td>
                                                                        </tr>
                                                                        <tr style="background: #787f91">
                                                                            <th>Course ID</th>
                                                                            <th>Course Code</th>
                                                                            <th>Course Title</th>
                                                                            <th>CrHrs</th>
                                                                            <th>Obt Marks</th>
                                                                            <th>Total Marks</th>
                                                                            <th>Grade</th>
                                                                            <th>GPA</th>
                                                                        </tr>
                                                                        <?php

                                                                        $ind_sem_cr = 0;
                                                                        $ind_sem_obt_marks = 0;
                                                                        $ind_sem_tot_marks = 0;


                                                                        ?>

                                                                        @php
                                                                            /*if($student_id == '1741-2022' || $student_id == '1744-2022' || $student_id == '1729-2022' || $student_id == '1752-2022'
                || $student_id == '1028-2022' || $student_id == '1757-2022' || $student_id == '1750-2022' || $student_id == '1715-2022'
                || $student_id == '1740-2022' || $student_id == '1716-2022' || $student_id == '1912-2022' || $student_id == '1028-2022'
                || $student_id == '1734-2022' || $student_id == '1747-2022' || $student_id == '1749-2022') {

                                                                                $unoffical_dmc = DB::select("select
                                                                            semester_id,
                                                                            (select semester_name from semesters where semester_id=a.semester_id) as Semester,
                                                                            course_id,
                                                                            (select course_code from courses where course_id=a.course_id) course_Code,
                                                                            (select course_title from courses where course_id=a.course_id) course_title,
                                                                            (select to_number(credit_hrs) from courses where course_id=a.course_id) credit_hrs,
                                                                            total_marks,
                                                                            obtained_marks,
                                                                             (SELECT MAX(grade) FROM class_code_grade_crieteria WHERE class_code_id = '3073' and a.obtained_marks BETWEEN min_grade AND max_grade) grade,
                                                                            (SELECT MAX(gpa) FROM class_code_grade_crieteria WHERE class_code_id = '3073' and a.obtained_marks BETWEEN min_grade AND max_grade) gpa,
                                                                            (SELECT MAX(gpa) FROM class_code_grade_crieteria WHERE class_code_id = '3073' and a.obtained_marks BETWEEN min_grade AND max_grade)*(select to_number(credit_hrs) from courses where course_id=a.course_id) Grade_Point
                                                                            from students_pass_and_fail_exams a
                                                                            where a.student_id='".$student_id."' and semester_id='".$sem->semester_id."'
                                                                            --and offer_type not in (select offer_type from temporary_not_showing_result
                                                                                            --   where (project_id,faculty_id) in (select project_id,faculty_id from students_Enrollment_report where student_id='".$student_id."')
                                                                                            --   )
                                                                            order by upper(course_title) desc");

                } else {*/
                                                                            $unoffical_dmc = DB::select("select
                                                                            semester_id,
                                                                            (select semester_name from semesters where semester_id=a.semester_id) as Semester,
                                                                            course_id,
                                                                            (select course_code from courses where course_id=a.course_id) course_Code,
                                                                            (select course_title from courses where course_id=a.course_id) course_title,
                                                                            (select to_number(credit_hrs) from courses where course_id=a.course_id) credit_hrs,
                                                                            total_marks,
                                                                            obtained_marks,
                                                                            grade,
                                                                            gpa,
                                                                            gpa*(select to_number(credit_hrs) from courses where course_id=a.course_id) Grade_Point
                                                                            from students_pass_and_fail_exams a
                                                                            where a.student_id='".$student_id."' and semester_id='".$sem->semester_id."'
                                                                            --and offer_type not in (select offer_type from temporary_not_showing_result
                                                                                            --   where (project_id,faculty_id) in (select project_id,faculty_id from students_Enrollment_report where student_id='".$student_id."')
                                                                                            --   )
                                                                            order by upper(course_title) desc");
                //}
                                                                        @endphp
                                                                        @foreach($unoffical_dmc as $val)

                                                                                <tr>
                                                                                    <td>{{isset($val->course_id)?$val->course_id:'-'}}</td>
                                                                                    <td>{{isset($val->course_code)?$val->course_code:'-'}}</td>
                                                                                    <td>{{isset($val->course_title)?$val->course_title:'-'}}</td>
                                                                                    <?php  $ind_sem_cr += $val->credit_hrs;
                                                                                    $tot_sem_cr += $val->credit_hrs;
                                                                                    ?>
                                                                                    <td>{{isset($val->credit_hrs)?$val->credit_hrs:'-'}}</td>
                                                                                    <?php
                                                                                    $ind_sem_obt_marks += $val->obtained_marks;
                                                                                    $tot_sem_obt_marks += $val->obtained_marks;

                                                                                    ?>
                                                                                    <td>{{isset($val->obtained_marks)?$val->obtained_marks:'-'}}</td>

                                                                                    <?php
                                                                                    $ind_sem_tot_marks += $val->total_marks;
                                                                                    $tot_sem_tot_marks += $val->total_marks;

                                                                                    ?>
                                                                                    <td>{{isset($val->total_marks)?$val->total_marks:'-'}}</td>
                                                                                    <td>{{isset($val->grade)?$val->grade:'-'}}</td>
                                                                                    <td>{{isset($val->grade)?$val->gpa:'-'}}</td>


                                                                                </tr>
                                                                        @endforeach
                                                                        <tr>
                                                                            <td></td>
                                                                            <td></td>
                                                                            <td></td>
                                                                            <td style="background: #BA9F33;font-weight: 700;">{{$ind_sem_cr}}</td>
                                                                            <td style="background: #787f91;font-weight: 700;">{{$ind_sem_obt_marks}}</td>
                                                                            <td style="background: #a0dffb;font-weight: 700;">{{$ind_sem_tot_marks}}</td>
                                                                            <td></td>
                                                                            <td></td>
                                                                            <td></td>
                                                                        </tr>
                                                                    @endforeach
                                                                    <tr>
                                                                        <td></td>
                                                                        <td></td>
                                                                        <td style="font-weight: 700;">Grand Total:</td>
                                                                        <td style="font-weight: 700;">{{$tot_sem_cr}}</td>
                                                                        <td style="font-weight: 700;">{{$tot_sem_obt_marks}}</td>
                                                                        <td style="font-weight: 700;">{{$tot_sem_tot_marks}}</td>
                                                                        <td></td>
                                                                        <td></td>
                                                                        <td></td>
                                                                    </tr>
                                                                    </tbody>
                                                                </table>
                                                                {{--                                                    <h6 style="color:#FB9678;">Note:- If Academic Information is not present or Incomplete, then Inform the Admission Department to update your Academic Information.Thank You</h6>--}}

                                                            </div>
                                                            <br>
                                                        </div>


                                                        {{--                                        </div>--}}
                                                    </div>
                                                </section>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- row -->
                                </div>
                            </div>
                        </div>


                        {{--                            *******************TAB2*******************************--}}
                        <div class="tabcontent br-n pn " id="wk_exp">
                            <div class="row">
                                <div class="col-md-2">

                                    <div class="row">

                                        <div class="col-md-12">
                                            <a href="#">
                                                <div class="card">
                                                    <div class="card-body" style="background: gray;">
                                                        <h4 class="card-title">CGPA Including Fail Courses</h4>
                                                        {{--                    <h4 class="card-title">{{isset($cgpa_including[0]->label)?$cgpa_including[0]->label:'-'}}</h4>--}}
                                                        <div class="text-center">
                                                            <h1 class="font-light"> {{isset($cgpa_including[0]->value)?$cgpa_including[0]->value:'-'}}</h1>
                                                            {{--                                                    <h1 class="font-light"> 3.6</h1>--}}
                                                        </div>

                                                    </div>
                                                </div>
                                            </a>
                                        </div>


                                        <div class="col-md-12">
                                            <a href="#">
                                                <div class="card">
                                                    <div class="card-body" style="background: gray;">
                                                        <h4 class="card-title">CGPA Excluding Fail Courses</h4>
                                                        {{--                    <h4 class="card-title">CGPA Including Fail Courses{{isset($cgpa_including[0]->label)?$cgpa_including[0]->label:'-'}}</h4>--}}
                                                        <div class="text-center">

                                                            <h1 class="font-light"> {{isset($cgpa_including[1]->value)?$cgpa_including[1]->value:'-'}}</h1>
                                                            {{--                                                    <h1 class="font-light">3.6</h1>--}}
                                                        </div>

                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                </div>


                                <div class="col-md-10">

                                    <div class="card">
                                        <div class="card-body">
                                            <h4 class="card-title">Semester Wise GPA</h4>
                                            <section>
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <div class="table-responsive ">
                                                            <table class="table color-table primary-table">
                                                                <thead>
                                                                <tr>
                                                                    <th>Semester</th>
                                                                    <th>Credit Hrs</th>
                                                                    <th>Semester GPA</th>
                                                                </tr>
                                                                </thead>

                                                                <tbody>
                                                                <?php
                                                                $tot_cr = 0;
                                                                ?>
                                                                @foreach($cgpa as $class_schedules)
                                                                    <tr>
                                                                        <td>{{$class_schedules->semester}}</td>
                                                                        <?php $tot_cr += $class_schedules->credit_hrs; ?>
                                                                        <td>{{$class_schedules->credit_hrs}}</td>
                                                                        <td>{{$class_schedules->semester_gpa}}</td>
                                                                    </tr>
                                                                @endforeach
                                                                <tr>
                                                                    <td></td>
                                                                    <td style="background: #BA9F33">{{$tot_cr}}</td>
                                                                    <td></td>
                                                                </tr>
                                                                </tbody>
                                                            </table>
                                                            {{--                                                    <h6 style="color:#FB9678;">Note:- If Academic Information is not present or Incomplete, then Inform the Admission Department to update your Academic Information.Thank You</h6>--}}

                                                        </div>
                                                        <br>
                                                    </div>


                                                    {{--                                        </div>--}}
                                                </div>
                                            </section>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>


                    {{--                    --}}{{-- ************************TAB3***************************************--}}
                    {{--                    <div class="tabcontent br-n pn " id="cet_tec">--}}
                    {{--                        <div class="card">--}}
                    {{--                            <div class="card-body">--}}
                    {{--                                <h4 class="card-title">Semester Wise GPA--}}
                    {{--                                </h4>--}}
                    {{--                                <form action="{{url('/student/certificate/list')}}" method="get">--}}
                    {{--                                    --}}{{--                                        <h4 class="card-title">Student Alumni General Info</h4>--}}
                    {{--                                    <div class="row">--}}
                    {{--                                        <div class="col-md-4"></div>--}}
                    {{--                                        <div class="col-md-4">--}}
                    {{--                                            --}}{{--                                            <h6>testingg</h6>--}}
                    {{--                                        </div>--}}
                    {{--                                        <div class="col-md-4">--}}
                    {{--                                            <br>--}}
                    {{--                                            <input type="submit" style="margin-left:8rem;" class="btn btn-primary" value="Click To Add/Edit Certificate">--}}
                    {{--                                            --}}{{--                                            <button type="submit" class="btn btn-info  d-lg-block m-l-15"> Click To Start Alumni Form Survey</button> </div>--}}
                    {{--                                        </div>--}}
                    {{--                                    </div>--}}
                    {{--                                </form>--}}
                    {{--                            </div>--}}
                    {{--                        </div>--}}
                    {{--                    </div>--}}
                    {{--                        </div>--}}
                    {{-- ************************TAB4***************************************--}}


                    <?php

                    foreach ($offer_type as $offer) {

                        $assessment_detail = DB::select("
select
semester_id,
a.offer_type,
 (select semester_name from semesters where semester_id=a.semester_id) as Semester,
course_id,
offer_no,
(select course_code from courses where course_id=a.course_id) course_Code,
(select initcap(course_title) from courses where course_id=a.course_id) course_title,
(select to_number(credit_hrs) from courses where course_id=a.course_id) credit_hrs,
total_marks,
obtained_marks,
grade,
gpa,
exam_date
from students_exams_history a
where a.student_id='" . $student_id . "'
and offer_type not in (select offer_type from temporary_not_showing_result
                     where (project_id,faculty_id) in (select project_id,faculty_id from students_Enrollment_report where student_id='" . $student_id . "')
                    )");


//dd($assessment_detail);

                    }

                    $offer_types = DB::select(" select distinct a.offer_type from students_exams_history a where a.student_id='" . $student_id . "'
and offer_type not in (select offer_type from temporary_not_showing_result
                     where (project_id,faculty_id) in (select project_id,faculty_id from students_enrollment_report where student_id='" . $student_id . "') )
                      order by a.offer_type asc");

                    ?>
                    <div class="tabcontent br-n pn " id="language_proficiency">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">Assessment Detail</h4>
                                <div class="col-md-12">

                                    <div class="card">
                                        <div class="card-body">
                                            <section>
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <div class="table-responsive ">
                                                            <table class="table color-table primary-table">

                                                                <tbody>
                                                                <?php
                                                                $tot_cr=0;
                                                                $tot_obt_marks=0;
                                                                $tot_marks=0;

                                                                ?>
                                                                @foreach($offer_types as $types)
                                                                    <tr style="background: #008300;color: white;">
                                                                        <th>Course ID</th>
                                                                        <th>Offer No</th>
                                                                        <th>Course Title</th>
                                                                        <th>Course Code</th>
                                                                        <th>CrHrs</th>
                                                                        <th>Exam Date</th>
                                                                        <th>Obt Marks</th>
                                                                        <th>Total Marks</th>
                                                                        <th>Grade</th>
                                                                        <th>GPA</th>
                                                                    </tr>
                                                                    <tr>
                                                                        <td colspan="10"
                                                                            style="background: #8fd271;font-weight: 600;">{{$types->offer_type}}</td>
                                                                    </tr>
                                                                    <?php
                                                                    $indv_cr=0;
                                                                    $indv_obt_marks=0;
                                                                    $total_marks=0;

                                                                    ?>
                                                                    @foreach($assessment_detail as $detail)

                                                                        @if($types->offer_type == $detail->offer_type)
                                                                            <tr>
                                                                                <td>{{$detail->course_id}}</td>
                                                                                <td>{{$detail->offer_no}}</td>
                                                                                <td>{{$detail->course_title}}</td>
                                                                                <td>{{$detail->course_code}}</td>
                                                                                <?php $indv_cr+=$detail->credit_hrs; $tot_cr+=$detail->credit_hrs;  ?>
                                                                                <td>{{$detail->credit_hrs}}</td>
                                                                                <td>{{date('d-M-y',strtotime($detail->exam_date))}}</td>
                                                                                <?php $indv_obt_marks+=$detail->obtained_marks; $tot_obt_marks+=$detail->obtained_marks;  ?>
                                                                                <td>{{$detail->obtained_marks}}</td>
                                                                                <?php $total_marks+=$detail->total_marks;  $tot_marks+=$detail->total_marks;  ?>
                                                                                <td>{{$detail->total_marks}}</td>
                                                                                <td>{{$detail->grade}}</td>
                                                                                <td>{{$detail->gpa}}</td>

                                                                            </tr>
                                                                        @endif
                                                                    @endforeach
                                                                    <tr>

                                                                        <td></td>
                                                                        <td></td>
                                                                        <td></td>
                                                                        <td></td>
                                                                        <td style="font-weight: 700;">{{$indv_cr}}</td>
                                                                        <td></td>
                                                                        <td style="font-weight: 700;">{{$indv_obt_marks}}</td>
                                                                        <td style="font-weight: 700;">{{$total_marks}}</td>
                                                                        <td></td>
                                                                        <td></td>
                                                                    </tr>

                                                                @endforeach
                                                                <tr>

                                                                    <td></td>
                                                                    <td></td>
                                                                    <td></td>
                                                                    <td style="font-weight: 700;">Grand Total</td>
                                                                    <td style="font-weight: 700;">{{$tot_cr}}</td>
                                                                    <td></td>
                                                                    <td style="font-weight: 700;">{{$tot_obt_marks}}</td>
                                                                    <td style="font-weight: 700;">{{$tot_marks}}</td>
                                                                    <td></td>
                                                                    <td></td>
                                                                </tr>

                                                                </tbody>
                                                            </table>

                                                        </div>
                                                        <br>
                                                    </div>
                                                </div>
                                            </section>
                                        </div>
                                    </div>

                                </div>

                            </div>
                        </div>
                    </div>
                    {{-- ************************TAB5***************************************--}}




                    {{-- <div class=" tabcontent br-n pn " id="academic_detail">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">Assessment Break Up</h4>
                                <div class="table-responsive ">
                                    <table class="table color-table primary-table">
                                        <thead>
                                        <tr>
                                            <th>Course Title</th>
                                            <th>Offer No</th>
                                            <th>Exam </th>
                                            <th>Obt Marks </th>
                                            <th>Total Marks</th>
                                        </tr>
                                        </thead>

                                        <tbody>
                                        <?php

                                        $offer_typess=DB::select("select
                                        distinct b.offer_type,a.offer_no
                                        from sessional_exams a,all_offerings b
                                        where a.offer_no=b.offer_no
                                        and a.student_id='". $student_id ."'
                                        and b.result_Status='Posted'
                                        and b.offer_type not in (select offer_type from temporary_not_showing_result
                                                            where (project_id,faculty_id) in (select project_id,faculty_id from students_Enrollment_report
                                        where student_id='". $student_id . "'))
                                        group by b.offer_type,a.offer_no
                                        order by b.offer_type desc");
                                        $previous_offer_type="";
                                        ?>

                                        @php
                                            $offer_type_totalmarks_total=0;
                                            $offer_type_obtmarks_total=0;
                                        @endphp
                                        @foreach ($offer_typess as $item)



                                            @if ($previous_offer_type != $item->offer_type)
                                                <tr style="color: white;background: #2b2b2b;font-weight: 500;">
                                                    <td colspan="5">{{$item->offer_type}}</td>
                                                </tr>
                                            @endif

                                            @php
                                                $assesment_break_up=DB::table('sessional_exams')
                                                ->join('all_offerings', 'all_offerings.offer_no', '=', 'sessional_exams.offer_no')
                                                ->where('sessional_exams.student_id',$student_id)
                                                ->where('sessional_exams.offer_no',$item->offer_no)
                                                ->where('all_offerings.result_Status','Posted')
                                                ->select('sessional_exams.*','sessional_exams.total_marks as total_marks2')
                                                ->get();

                                            @endphp
                                            @php
                                                $obt_marks_total=0;
                                                $total_marks_total=0;
                                                $previous_course_title="";
                                            @endphp
                                            @foreach($assesment_break_up as $data)

                                                <tr>
                                                    <td style="color: red;font-weight: 600">

                                                        @php
                                                            if (isset($data->course_id)) {
                                                                $get_course_title=DB::table('courses')->where('course_id',$data->course_id)->first();
                                                                $course_title=$get_course_title->course_title;
                                                            } else {
                                                                $course_title="";
                                                            }

                                                        @endphp
                                                        @if ($previous_course_title != $course_title)
                                                            {{ $course_title }}
                                                        @endif

                                                    </td>
                                                    <td>{{$data->offer_no}}</td>
                                                    <td>
                                                        @php
                                                            if (isset($data->sessional_exam_id)) {
                                                                $get_exam_title=DB::table('sessional_exam_types')->where('sessional_exam_id',$data->sessional_exam_id)->first();
                                                                $exam_title=$get_exam_title->exam_title;
                                                            } else {
                                                                $exam_title="";
                                                            }

                                                        @endphp

                                                        {{ $exam_title }}
                                                    </td>
                                                    <td>{{$data->obtained_marks}}</td>
                                                    <td>{{$data->total_marks2}}</td>

                                                    @php
                                                        $obt_marks_total+=$data->obtained_marks;
                                                        $total_marks_total+=$data->total_marks;
                                                    @endphp
                                                </tr>

                                                @php
                                                    $previous_course_title=$course_title;
                                                @endphp


                                            @endforeach
                                            @php
                                                $previous_offer_type=$item->offer_type;
                                                $offer_type_obtmarks_total+=$obt_marks_total;
                                                        $offer_type_totalmarks_total+=$total_marks_total;
                                            @endphp
                                            <tr style="font-weight: 600">
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td>{{ $obt_marks_total }}</td>
                                                <td>{{ $total_marks_total }}</td>
                                            </tr>

                                        @endforeach
                                        <tr style="font-weight: 600">
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td>{{ $offer_type_obtmarks_total }}</td>
                                            <td>{{ $offer_type_totalmarks_total }}</td>
                                        </tr>

                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div> --}}
                    {{-- ************************TAB6***************************************--}}


                    <?php
                        $assm_gpa=DB::select("select
                                    a.offer_type,
                                    no_of_subjects,
                                    no_of_credit_hrs,
                                    no_of_pass_subjects,
                                    --NO_OF_FAIL_SUBJECTS,
                                    GPA
                                    from students_offered_semester_gpa a
                                    where a.student_id='".$student_id."'
                                    and offer_type not in (select offer_type from temporary_not_showing_result
                                                        where (project_id,faculty_id) in (select project_id,faculty_id from students_Enrollment_report where student_id='".$student_id."')
                                    )");
                    ?>

                    <div class="tabcontent br-n pn " id="alumni_graduate">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">Assessment GPA</h4>
                                <hr>
                                <div class="row table-responsive ">
                                    <table class="table color-table primary-table">
                                        <thead>
                                        <tr>
                                            <th>Semester Offer Type</th>
                                            <th>No Of Subjects</th>
                                            <th>No Of Credit Hrs </th>
                                            <th>No Of Pass Subjects	</th>
                                            {{-- <th>No Of Fail Subjects</th> --}}
                                            <th>GPA</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <?php
                                        $no_subj=0;
                                        $no_cr=0;
                                        $no_pass=0;
                                        $no_fail=0;
                                        ?>
                                        @if($assm_gpa != null)
                                        @foreach($assm_gpa as $val)
                                            <tr>
                                                <td>{{isset($val->offer_type)? $val->offer_type :'-'}}</td>
                                                <?php $no_subj+=$val->no_of_subjects; ?>
                                                <td>{{isset($val->no_of_subjects)? $val->no_of_subjects :'-'}}</td>
                                                <?php $no_cr+=$val->no_of_credit_hrs; ?>
                                                <td>{{isset($val->no_of_credit_hrs)? $val->no_of_credit_hrs :'-'}}</td>
                                                <?php $no_pass+=$val->no_of_pass_subjects; ?>
                                                <td>{{isset($val->no_of_pass_subjects)? $val->no_of_pass_subjects :'-'}}</td>
                                                <?php // $no_fail+=$val->no_of_fail_subjects; ?>
{{--                                                <td>{{isset($val->no_of_fail_subjects)? $val->no_of_fail_subjects :'-'}}</td>--}}
                                                <td>{{isset($val->gpa)? $val->gpa :'-'}}</td>

                                            </tr>
                                        @endforeach
                                        @endif
                                        <tr>

                                            <td></td>
                                            <td style="font-weight: 700;">{{isset($no_subj)? $no_subj:'-'}}</td>
                                            <td style="font-weight: 700;">{{isset($no_cr)? $no_cr :'-'}}</td>
                                            <td style="font-weight: 700;">{{isset($no_pass)? $no_pass :'-'}}</td>
                                            <td style="font-weight: 700;">
                                                {{-- {{isset($no_fail)? $no_fail :'-'}} --}}
                                            </td>
                                            <td></td>


                                        </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    {{--                            *******************TAB7*******************************--}}
                    <div class="tabcontent br-n pn " id="grading_criteria">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">Approved Batch Curriculum</h4>
                                <section>
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="table-responsive ">
                                                @php
                                                    $semester_list_for_approved_batch_c=DB::select("select distinct(a.semester_id),
                (select semester_name from semesters where semester_id=a.semester_id) as semester
                from class_code_semester_courses a,COURSE_PREREQUISITE b
                                                where a.course_id=b.course_id(+)
                                                and a.class_code_id=(select class_code_id from students_enrollment where student_id='".$student_id."')
                                                group by a.semester_id,a.course_id order by a.semester_id asc
                                                ");

                                                $crhr_total_subtotal=0;
                                                @endphp
                                                <table class="table color-table primary-table">

                                                    @foreach ($semester_list_for_approved_batch_c as $item)

                                                    <thead>
                                                        <tr>
                                                            <th colspan="6">{{ $item->semester }}</th>
                                                        </tr>
                                                    </thead>

                                                    <thead>
                                                    <tr>
                                                        <th>Couse ID</th>
                                                        <th>Course Code</th>
                                                        <th>Course Title</th>
                                                        <th>CrHrs</th>
                                                        <th>Total Marks</th>
                                                        <th>Prerequisite</th>
                                                    </tr>
                                                    </thead>

                                                    <tbody>
                                                        @php
                                                        $data_list_for_approved_batch_c=DB::select("select a.semester_id,
                                                        (select semester_name from semesters where semester_id=a.semester_id) as Semester,
                                                        a.course_id,
                                                        (select course_code from courses where course_id=a.course_id) as course_code,
                                                        (select course_title from courses where course_id=a.course_id) as course_title,
                                                        (select to_number(credit_hrs) from courses where course_id=a.course_id) as credit_hrs,
                                                        (select total_marks from courses where course_id=a.course_id) as total_marks,
                                                        rtrim (xmlagg (xmlelement (e, b.PREREQUISITE_COURSE_ID||',')).extract ('//text()'), ',') prereq
                                                        from class_code_semester_courses a,COURSE_PREREQUISITE b
                                                        where a.course_id=b.course_id(+) and a.semester_id='".$item->semester_id."'
                                                        and a.class_code_id=(select class_code_id from students_enrollment where student_id='".$student_id."')
                                                        group by a.semester_id,a.course_id order by course_title asc
                                                        ");

                                                        $crhr_total=0;
                                                    @endphp
                                                    @foreach($data_list_for_approved_batch_c as $data)
                                                        <tr>
                                                            <td>{{$data->course_id}}</td>
                                                            <td>{{$data->course_code}}</td>
                                                            <td>{{$data->course_title}}</td>
                                                            <td>{{$data->credit_hrs}}</td>
                                                            <td>{{$data->total_marks}}</td>
                                                            <td>{{$data->prereq}}</td>

                                                            @php
                                                                $crhr_total+=$data->credit_hrs;
                                                                $crhr_total_subtotal+=$data->credit_hrs;
                                                            @endphp
                                                        </tr>
                                                    @endforeach

                                                    <tr>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td style="font-weight: 700;">{{ $crhr_total }}</td>
                                                        <td></td>
                                                        <td></td>
                                                    </tr>
                                                    </tbody>
                                                    @endforeach

                                                    <tr>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td style="font-weight: 700;">{{ $crhr_total_subtotal }}</td>
                                                        <td></td>
                                                        <td></td>
                                                    </tr>
                                                </table>
                                            </div>
                                            <br>
                                        </div>
                                    </div>
                                </section>
                            </div>
                        </div>

                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">Grading Criteria
                                </h4>
                                <section>
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="table-responsive ">
                                                <table class="table color-table primary-table">
                                                    <thead>
                                                    <tr>
                                                        <th>Minimum Marks</th>
                                                        <th>Maximum Marks</th>
                                                        <th>Grade</th>
                                                        <th>GPA</th>
                                                    </tr>
                                                    </thead>
                                                    <tbody>
                                                    @foreach($grading_criteria as $class_schedules)
                                                        <tr>
                                                            <td>{{$class_schedules->min_grade}}</td>
                                                            <td>{{$class_schedules->max_grade}}</td>
                                                            <td>{{$class_schedules->grade}}</td>
                                                            <td>{{$class_schedules->gpa}}</td>
                                                        </tr>
                                                    @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                            <br>
                                        </div>
                                    </div>
                                </section>
                            </div>
                        </div>
                    </div>

                    {{--*******************TAB8*******************************--}}
                    <div class="tabcontent br-n pn " id="unofficial_dmc">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">Printing Transcript</h4>
                                <hr>
                                <div class="row">
                                    <div class="col-12">
                                        <div class="card card-body">
                                            <form action="{{url('examination/studentexam/unofficial-transcript-report-pdf')}}" method="get">
@csrf
                                                <input type="hidden" name="student_iid" value="{{$student_id}}">
                                            <a href="{{ url('/examination/studentexam/unofficial-transcript-report-pdf') }}/{{$student_id}}" target="_blank" style="font-weight: 700;font-size: 23px;">Download Unofficial Transcript</a>
{{--                                                <input type="submit" value="Download Exam Assessment Report">--}}
{{--                                            </form>--}}
                                            <p>Student Unofficial Transcript where GPA and CGPA is calculated and not including your previous fail exams that was cleared or improved later on.</p>
                                            <a href="{{ url('/examination/studentexam/exam-assessment-report-pdf')}}/{{$student_id}}" target="_blank" style="font-weight: 700;font-size: 23px;">Download Exam Assessment Report</a>
                                            <p>Complete History of Exams given by the student, either Pass, Fail or Repeated
                                                etc</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    {{--*******************TAB9*******************************--}}
                    <div class="tabcontent br-n pn " id="degree_completion">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">Degree Completion Status </h4>
                                <div class="row">
                                    <div class="col-12">
                                        <div class="card card-body">
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <h3 class="font-bold"> {{isset($degree_completion_status[0]->alert_title)?$degree_completion_status[0]->alert_title:'-'}}</h3>
                                                    <p>{{isset($degree_completion_status[0]->alert_desc)?$degree_completion_status[0]->alert_desc:'-'}}</p>
                                                    <h5 class="font-bold">{{isset($degree_completion_status[0]->alert_action)?$degree_completion_status[0]->alert_action:'-'}}</h5>
                                                </div>
                                                <div class="col-md-4">
                                                    <h3  class="font-bold">{{isset($degree_completion_status[1]->alert_title)?$degree_completion_status[1]->alert_title:'-'}}</h3>
                                                    <p>{{isset($degree_completion_status[1]->alert_desc)?$degree_completion_status[1]->alert_desc:'-'}}</p>
                                                    <h5 class="font-bold">{{isset($degree_completion_status[1]->alert_action)?$degree_completion_status[1]->alert_action:'-'}}</h5>
                                                </div>
                                                <div class="col-md-4">
                                                    <h3  class="font-bold">{{isset($degree_completion_status[2]->alert_title)?$degree_completion_status[2]->alert_title:'-'}}</h3>
                                                    <p>{{isset($degree_completion_status[2]->alert_desc)?$degree_completion_status[2]->alert_desc:'-'}}</p>
                                                    <h5 class="font-bold">{{isset($degree_completion_status[2]->alert_action)?$degree_completion_status[2]->alert_action:'-'}}</h5>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
    <!-- row -->





    <!-- row -->
    <!-- ============================================================== -->
    <!-- End PAge Content -->
    <!-- ============================================================== -->
    <!-- ============================================================== -->
    <!-- Right sidebar -->
    <!-- ============================================================== -->
    <!-- .right-sidebar -->
    <div class="right-sidebar">
        <div class="slimscrollright">
            <div class="rpanel-title"> Service Panel <span><i class="ti-close right-side-toggle"></i></span></div>
            <div class="r-panel-body">
                <ul id="themecolors" class="m-t-20">
                    <li><b>With Light sidebar</b></li>
                    <li><a href="javascript:void(0)" data-skin="skin-default" class="default-theme">1</a></li>
                    <li><a href="javascript:void(0)" data-skin="skin-green" class="green-theme">2</a></li>
                    <li><a href="javascript:void(0)" data-skin="skin-red" class="red-theme">3</a></li>
                    <li><a href="javascript:void(0)" data-skin="skin-blue" class="blue-theme working">4</a></li>
                    <li><a href="javascript:void(0)" data-skin="skin-purple" class="purple-theme">5</a></li>
                    <li><a href="javascript:void(0)" data-skin="skin-megna" class="megna-theme">6</a></li>
                    <li class="d-block m-t-30"><b>With Dark sidebar</b></li>
                    <li><a href="javascript:void(0)" data-skin="skin-default-dark" class="default-dark-theme ">7</a>
                    </li>
                    <li><a href="javascript:void(0)" data-skin="skin-green-dark" class="green-dark-theme">8</a></li>
                    <li><a href="javascript:void(0)" data-skin="skin-red-dark" class="red-dark-theme">9</a></li>
                    <li><a href="javascript:void(0)" data-skin="skin-blue-dark" class="blue-dark-theme">10</a></li>
                    <li><a href="javascript:void(0)" data-skin="skin-purple-dark" class="purple-dark-theme">11</a></li>
                    <li><a href="javascript:void(0)" data-skin="skin-megna-dark" class="megna-dark-theme ">12</a></li>
                </ul>
                <ul class="m-t-20 chatonline">
                    <li><b>Chat option</b></li>
                    <li>
                        <a href="javascript:void(0)"><img src="../public/assets/images/users/1.jpg" alt="user-img"
                                                          class="img-circle"> <span>Varun Dhavan <small
                                    class="text-success">online</small></span></a>
                    </li>
                    <li>
                        <a href="javascript:void(0)"><img src="../public/assets/images/users/2.jpg" alt="user-img"
                                                          class="img-circle"> <span>Genelia Deshmukh <small
                                    class="text-warning">Away</small></span></a>
                    </li>
                    <li>
                        <a href="javascript:void(0)"><img src="../public/assets/images/users/3.jpg" alt="user-img"
                                                          class="img-circle"> <span>Ritesh Deshmukh <small
                                    class="text-danger">Busy</small></span></a>
                    </li>
                    <li>
                        <a href="javascript:void(0)"><img src="../public/assets/images/users/4.jpg" alt="user-img"
                                                          class="img-circle"> <span>Arijit Sinh <small
                                    class="text-muted">Offline</small></span></a>
                    </li>
                    <li>
                        <a href="javascript:void(0)"><img src="../public/assets/images/users/5.jpg" alt="user-img"
                                                          class="img-circle"> <span>Govinda Star <small
                                    class="text-success">online</small></span></a>
                    </li>
                    <li>
                        <a href="javascript:void(0)"><img src="../public/assets/images/users/6.jpg" alt="user-img"
                                                          class="img-circle"> <span>John Abraham<small
                                    class="text-success">online</small></span></a>
                    </li>
                    <li>
                        <a href="javascript:void(0)"><img src="../public/assets/images/users/7.jpg" alt="user-img"
                                                          class="img-circle"> <span>Hritik Roshan<small
                                    class="text-success">online</small></span></a>
                    </li>
                    <li>
                        <a href="javascript:void(0)"><img src="../public/assets/images/users/8.jpg" alt="user-img"
                                                          class="img-circle"> <span>Pwandeep rajan <small
                                    class="text-success">online</small></span></a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
    <!-- ============================================================== -->
    <!-- End Right sidebar -->
    <!-- ============================================================== -->
{{--    </div>--}}
    <!-- ============================================================== -->
    <!-- End Container fluid  -->
    <!-- ============================================================== -->
    {{--    </div>--}}
    <script>
        $('#class_schedules').show();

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

    <script src="{{asset('/public/public/assets/node_modules/datatables.net/js/jquery.dataTables.min.js')}}"></script>

    <script src="{{asset('/public/public/assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js')}}"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.flash.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.print.min.js"></script>
    <script>
        $(function () {
            $('#myTable').DataTable();
            var table = $('#example').DataTable({
                "columnDefs": [{
                    "visible": false,
                    "targets": 2
                }],
                "order": [
                    [2, 'asc']
                ],
                "displayLength": 25,
                "drawCallback": function (settings) {
                    var api = this.api();
                    var rows = api.rows({
                        page: 'current'
                    }).nodes();
                    var last = null;
                    api.column(2, {
                        page: 'current'
                    }).data().each(function (group, i) {
                        if (last !== group) {
                            $(rows).eq(i).before('<tr class="group"><td colspan="5">' + group + '</td></tr>');
                            last = group;
                        }
                    });
                }
            });
            // Order by the grouping
            $('#example tbody').on('click', 'tr.group', function () {
                var currentOrder = table.order()[0];
                if (currentOrder[0] === 2 && currentOrder[1] === 'asc') {
                    table.order([2, 'desc']).draw();
                } else {
                    table.order([2, 'asc']).draw();
                }
            });
            // responsive table
            $('#config-table').DataTable({
                responsive: true
            });
            $('#example23').DataTable({
                dom: 'Bfrtip',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });
            $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass('btn btn-primary mr-1');
        });

    </script>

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

@endsection
