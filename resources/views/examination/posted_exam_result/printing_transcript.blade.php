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
                <h4 class="text-themecolor">Student  Transcript</h4>
            </div>
            <div class="col-md-7 align-self-center text-right">
                <div class="d-flex justify-content-end align-items-center">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                        <li class="breadcrumb-item active">Student  Transcript</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    {{--****************************************new one************************************************************************                                --}}
    <div class="row" style="margin-top: 2rem;">
        <div class="col-12">
            @if(session()->has('success'))
                <div class="alert alert-success">
                    {{ session()->get('success') }}
                </div>
            @endif

            @if(session()->has('errors'))
                <div class="alert alert-danger">
                    {{ session()->get('errors') }}
                </div>
            @endif
        </div>
    </div>
    <div class="row" style="margin-top: 2rem;">
        <div class="col-12">
            <div class="card">
                <div class="card-body" style="background: white;">
                    <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%">
                        <tbody>
                        <tr style="border-bottom: 1px solid #CCC;">
                            <td>
                                <h4 class="card-title heading-blue"> Search By Student</h4>
                                <span style="text-align: justify;color: maroon;margin-top: -5px;">This page is used to view and print student unofficial transcript.</span>
                            </td>
                        </tr>
                        </tbody>
                    </table>
                    {{-- Student Info Form--}}
                    <form action="{{route('printing-transcript-data')}}" method="GET">
                        <div class="row" style="margin-top: 22px;">
                            <div class="col-md-3">
                                <div class="form-group searchstudentclass">
                                    <input type="text" class="form-control inquiry_id_check keyupupperinput"
                                           id="search_student" name="searchstudents" placeholder="Search Student by ID"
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
                            Student Transcript
                        </button>&nbsp;
{{--                        <button class="tablinks btn btn-info rs-100" onclick="openCity(event, 'wk_exp')">Semester GPA & CGPA</button>&nbsp;--}}
                        {{--                            <button class="tablinks btn btn-info" onclick="openCity(event, 'cet_tec')">Certificates</button>&nbsp;--}}
                        <button class="tablinks btn btn-info rs-100" onclick="openCity(event, 'language_proficiency')">
                            Assessment Detail
                        </button>&nbsp;
                        <button class="tablinks  btn btn-info rs-100" onclick="openCity(event, 'degree_completion')">Printing Transcript </button>&nbsp;

                        {{-- <button class="tablinks btn btn-info  rs-100" onclick="openCity(event, 'academic_detail')">
                            Assessment Break Up
                        </button>&nbsp; --}}
{{--                        <button class="tablinks btn btn-info  rs-100" onclick="openCity(event, 'alumni_graduate')">--}}
{{--                            Assessment GPA--}}
{{--                        </button>&nbsp;--}}
{{--                        <button class="tablinks btn btn-info rs-100" onclick="openCity(event, 'grading_criteria')">Curriculum</button>&nbsp;--}}
{{--                        <button class="tablinks btn btn-info rs-100" onclick="openCity(event, 'unofficial_dmc')">Printing Transcript</button>&nbsp;--}}
                        {{--                            <button class="tablinks btn btn-info" onclick="openCity(event, 'course_contents')">Course Contents</button>--}}

                    </ul>

                    {{--                            *********************TAB1********************************--}}
                    <div class="tabcontent br-n pn " id="degree_completion">
                        <div class="card">
                            <div class="card-body">
{{--                                <h4 class="card-title">Degree Completion Status </h4>--}}
                                <div class="row">
                                    <div class="col-md-8">
                                        <div class="card card-body">
                                            <h4 class="card-title">Setting Admission Date and Passout Date
                                            </h4>
                                            <hr>
                                            <form action="{{url('passout/date/change')}}" method="get">
                                                @csrf
                                                <input type="hidden" name="student_iid" value="{{$student_id}}">
                                        <div class="row">
                                            <div class="col-md-3">

                                                <div class="form-group">

                                                    <label>Admission Date
                                                    </label>

                                                    <input type="text" class="form-control" readonly name="admission_date" id="admission_date" value="{{date('Y-M-d',strtotime($admission_date))}}">

                                                </div>

                                            </div>

                                            <div class="col-md-3">

                                                <div class="form-group">

                                                    <label>Passout Date
                                                    </label>

                                                    <input type="date" class="form-control"  name="passout_date" id="passout_date" value="{{ isset($data->passout_date) ? date('d-M-Y', strtotime($data->passout_date)) : '' }}">

                                                </div>

                                            </div>
                                            <div class="col-md-2">

                                                <div class="form-group">

                                                    <label>Min Credit Hrs
                                                    </label>

                                                    <input type="text" class="form-control" readonly name="m_crdt_hr" id="m_crdt_hr" value="{{$m_crdt_hr}}">

                                                </div>

                                            </div>
                                        </div>
                                            <div class="row">
                                                <div class="col-md-5">
                                                    <button type="submit" name="submitbtn" value="submitbtn" class="btn btn-primary"
                                                    >Change Admission Date and Passout Date</button>
                                                </div>
                                                </form>

                                                <div class="col-md-3">
                                                    <button type="submit" name="submitbtn" value="submitbtn" class="btn btn-primary"
                                                    >Correct Class Code</button>
                                                </div>
                                            </div>
                                    </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="card card-body">
                                            <h4 class="card-title">Printing Transcript</h4>
                                            <hr>
                                            <div class="row">
                                                <div class="col-12">
                                                    <div class="card card-body">
                                                        <form action="{{url('studentcenter/studentexam/unofficial-transcript-report-pdf')}}" method="get">
                                                            @csrf
                                                            <input type="hidden" name="student_iid" value="{{$student_id}}">
                                                            <a href="{{ url('/studentcenter/studentexam/unofficial-transcript-report-pdf') }}/{{$student_id}}" target="_blank" style="font-weight: 700;font-size: 22px;color: #03a9f3;">Transcript Sample</a>
                                                            {{--                                                <input type="submit" value="Download Exam Assessment Report">--}}
                                                            {{--                                            </form>--}}
{{--                                                            <p>Student Unofficial Transcript where GPA and CGPA is calculated and not including your previous fail exams that was cleared or improved later on.</p>--}}
{{--                                                            <a href="{{ url('/studentcenter/studentexam/exam-assessment-report-pdf')}}/{{$student_id}}" target="_blank" style="font-weight: 700;font-size: 23px;">Download Exam Assessment Report</a>--}}
{{--                                                            <p>Complete History of Exams given by the student, either Pass, Fail or Repeated--}}
{{--                                                                etc</p>--}}
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="tabcontent br-n pn " id="gel_infooo" style="display: block;">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">Student Transcript</h4>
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
{{--                    <div class="tabcontent br-n pn " id="wk_exp">--}}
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
case
    when a.offer_type is not null and a.offer_type='" . $offer->offer_type . "'  then
       ''
  else
        to_char(obtained_marks)
end obtained_marks,
case
    when a.offer_type is not null and a.offer_type='" . $offer->offer_type . "'  then
        ''
    else
        to_char(grade)
end grade,
case
    when a.offer_type is not null and a.offer_type='" . $offer->offer_type . "'  then
        ''
    else
        to_char(gpa)
end gpa,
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
                     where (project_id,faculty_id) in (select project_id,faculty_id from students_Enrollment_report where student_id='" . $student_id . "') )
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

                </div> --}}
                {{-- ************************TAB6***************************************--}}



                {{--*******************TAB9*******************************--}}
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
    <!-- End Right sidebar -->
    <!-- ============================================================== -->
    {{--    </div>--}}
    <!-- ============================================================== -->
    <!-- End Container fluid  -->
    <!-- ============================================================== -->
    {{--    </div>--}}
    <script>
        $('#gel_infooo').show();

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
