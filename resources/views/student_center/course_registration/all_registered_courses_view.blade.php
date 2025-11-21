@extends('layout.main')
@section('title', 'Student All Registered Courses')

@section('main')

    <style>
        .profiledata,
        .t-Body-title {
            display: none;
        }

        .nostdrecord {
            color: red;
            font-size: 15px;
            padding: 11px;
            margin-left: 44px;
        }

        .color-table.primary-table thead th {
            background-color: #00c292;
            color: #fff;
            font-weight: 700;
        }

        td {
            font-weight: 500;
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

    <div class="container-fluid">
        <div class="row page-titles">
            <div class="col-md-5 align-self-center">
                <h4 class="text-themecolor">@yield('title')</h4>
            </div>
            <div class="col-md-7 align-self-center text-right">
                <div class="d-flex justify-content-end align-items-center">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item active">@yield('title')
                        <li>

                    </ol>
                </div>
            </div>
        </div>

        {{-- ********************************new one ******************************************* --}}
        {{-- ****************************************new one************************************************************************                                --}}
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body" style="background: #eeeeee;">

                        {{-- Student Info Form --}}
                        <form action="{{ route('studentcenter/registered/courses_view') }}" method="GET">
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
                                                                            @else
                                                                            @endif

                                                                            @php
                                                                                $get_faculty = DB::table(
                                                                                    'all_student_active_vl',
                                                                                )
                                                                                    ->where('student_id', $student_id)
                                                                                    ->first();
                                                                                if (isset($get_faculty)) {
                                                                                    $faculty_id =
                                                                                        $get_faculty->faculty_id;
                                                                                    $get_faculty_data = DB::table(
                                                                                        'faculties',
                                                                                    )
                                                                                        ->where(
                                                                                            'faculty_id',
                                                                                            $faculty_id,
                                                                                        )
                                                                                        ->first();
                                                                                    $faculty_name =
                                                                                        $get_faculty_data->faculty;
                                                                                } else {
                                                                                    $faculty_name = '';
                                                                                }

                                                                            @endphp

                                                                            -
                                                                            {{ isset($class_code_id) ? $class_code_id : '' }}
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
                                                                        @php
                                                                            // Fetch course offering info
                                                                            $course_offering_info = DB::table(
                                                                                'course_offering',
                                                                            )
                                                                                ->where('project_id', $data->project_id)
                                                                                ->where('program_id', $data->program_id)
                                                                                ->orderby('offer_id', 'desc')
                                                                                ->first();

                                                                            // Check if offer_type exists in freeze_semester_students table
                                                                            $offer_type_exists = DB::table(
                                                                                'freeze_semester_students',
                                                                            )
                                                                                ->where(
                                                                                    'offer_type',
                                                                                    $course_offering_info->offer_type,
                                                                                )
                                                                                ->where('student_id', $data->student_id)
                                                                                ->exists();
                                                                        @endphp
                                                                        @if ($offer_type_exists)
                                                                            <br> <span
                                                                                style="color: red;font-weight: 600;">Freeze:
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



        {{--        ******************************************************* --}}
        <div class="card">
            <div class="col-lg-12">
                <div class="profiledata">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-12">

                                <h4 class="card-title"></h4>
                                <h6 class="card-subtitle"></h6>
                                <div class="table-responsive m-t-40">
                                    <h3 class="card-title">All Registered Courses</h3>
                                    <form action="{{ url('save_std_attendance') }}" method="POST">
                                        @csrf
                                        {{--                                        <input type="hidden" name="searchpatient" value="{{$searchpatient}}"> --}}
                                        {{--                                        <input type="hidden" name="searchedclass" value="{{$searchedclass}}"> --}}
                                        <div class="table-responsive">
                                            <table class="table color-table primary-table">



                                                <?php
                                                
                                                $cd = DB::select(
                                                    "select
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                DISTINCT base_offer_id,
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                (select offer_type from course_offering where offer_id=a.base_offer_id) as Offer_type
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                from STUDENT_COURSE_REGISTERATION a
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                where student_id='" .
                                                        $student_id .
                                                        "'
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                order by base_offer_id desc
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                ",
                                                );
                                                $all_sum = 0;
                                                $all_cr = 0;
                                                ?>

                                                @foreach ($cd as $c)
                                                    <thead>
                                                        <tr>
                                                            <th>Offer No</th>
                                                            <th>Offer ID</th>
                                                            <th>Course ID</th>
                                                            <th>Course Title</th>
                                                            <th>Cr-Hrs</th>
                                                            <th>Teacher</th>
                                                            <th>Amount</th>
                                                            <th>Section</th>
                                                            <th>Registration Date</th>
                                                            <th>Reg type</th>
                                                            <th>Reg By</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr style="color: #2587be">
                                                            <td><label style="font-size: 20px;"
                                                                    class="badge badge-info"><b>{{ $c->offer_type }}</b></label>
                                                            </td>
                                                        </tr>

                                                        <?php
                                                        
                                                        $offer_type = DB::select(
                                                            "select
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                course_id,
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                offer_id,
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                base_offer_id,
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                (select offer_type from course_offering where offer_id=a.base_offer_id) as Offer_type,
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                (select initcap(course_title) from courses where course_id=a.course_id) course_title,
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                (select to_number(credit_hrs) from courses where course_id=a.course_id) CrHrs,
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                (select emp_id from course_offering_detail where offer_no=a.offer_no) Emp_id,
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            (select section from course_offering_detail where offer_no=a.offer_no) section,
                                                                                                                                                                                                                                                                                                                                                                                                    
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                (select initcap(emp_name) from employees where emp_id=(select emp_id from course_offering_detail where offer_no=a.offer_no)) LECTURER,
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                offer_no,
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                amount,
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                reg_type,
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                trans_date,
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                entry_user
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                from STUDENT_COURSE_REGISTERATION a
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                where student_id='" .
                                                                $student_id .
                                                                "'
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                and base_offer_id in (select offer_id from all_offerings)
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                order by nvl(base_offer_id,0) desc,course_title",
                                                        );
                                                        
                                                        $sum = 0;
                                                        $cr = 0;
                                                        // dd($offer_type );
                                                        ?>


                                                        @foreach ($offer_type as $class_schedules)
                                                            @if ($class_schedules->offer_type == $c->offer_type)
                                                                <tr title="{{ $class_schedules->offer_type }}">
                                                                    <td>{{ $class_schedules->offer_no }}</td>
                                                                    <td>{{ $class_schedules->offer_id }}</td>
                                                                    <td>{{ $class_schedules->course_id }}</td>
                                                                    <td>{{ $class_schedules->course_title }}</td>
                                                                    <?php
                                                                    $cr += $class_schedules->crhrs;
                                                                    $all_cr += $class_schedules->crhrs;
                                                                    
                                                                    ?>
                                                                    <td>{{ $class_schedules->crhrs }}</td>
                                                                    <td>{{ $class_schedules->lecturer }}</td>
                                                                    <?php
                                                                    
                                                                    $sum += $class_schedules->amount;
                                                                    $all_sum += $class_schedules->amount;
                                                                    
                                                                    ?>
                                                                    <td>{{ $class_schedules->amount }}</td>
                                                                    <td>{{ $class_schedules->section }}</td>
                                                                    <td>{{ date('d-M-Y', strtotime($class_schedules->trans_date)) }}
                                                                        ({{ date('H:i:s', strtotime($class_schedules->trans_date)) }})
                                                                    </td>
                                                                    <td>{{ $class_schedules->reg_type }}</td>
                                                                    <td>{{ is_numeric($class_schedules->entry_user) ? DB::table('employees')->where('emp_id', $class_schedules->entry_user)->pluck('emp_name')->first() : 'Self-registered by the student.' }}
                                                                    </td>

                                                                </tr>
                                                            @endif
                                                        @endforeach
                                                        <tr class="bg-cyan text-white">
                                                            <td></td>
                                                            <td></td>
                                                            <td></td>
                                                            <td></td>
                                                            <td style="font-weight: 700;"><b>{{ number_format($cr) }}</b>
                                                            </td>
                                                            <td></td>
                                                            <td style="font-weight: 700;"><b>{{ number_format($sum) }}</b>
                                                            </td>
                                                        </tr>
                                                @endforeach
                                                <tr class="bg-dark text-white">
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
                                                    <td style="font-weight: 700;"><b>{{ number_format($all_cr) }}</b></td>
                                                    <td></td>
                                                    <td style="font-weight: 700;"><b>{{ number_format($all_sum) }}</b>
                                                    </td>
                                                </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </form>
                                </div>

                                {{-- ************************************Cancel Treatments************************************************************************** --}}
                                {{--                        *******************************Partials Payments****************************************************** --}}

                                {{--                       ************************************************************************ --}}
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>


        {{--        Account Ledger --}}
        <div class="card">

            <div class="col-lg-12">
                <div class="profiledata">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-12">

                                <h4 class="card-title"></h4>
                                <h6 class="card-subtitle"></h6>
                                <div class="table-responsive m-t-40">
                                    <h3 class="card-title">Account Ledger</h3>
                                    <div class="table-responsive">
                                        <table class="table color-table primary-table">
                                            <thead>
                                                <tr>
                                                    <th>Trans Date</th>
                                                    <th>Trans ID</th>
                                                    <th>Offer Type</th>
                                                    <th>Semester</th>
                                                    <th>Narration</th>
                                                    <th>Account</th>
                                                    <th>Dr</th>
                                                    <th>Cr</th>
                                                    <th>Balance</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($account_ledger as $al)
                                                    <tr>
                                                        <th>{{ date('d-M-y', strtotime($al->transaction_date)) }}</th>
                                                        <th>{{ $al->transaction_id }}</th>
                                                        <th>{{ $al->offer_type }}</th>
                                                        <th>{{ $al->class }}</th>
                                                        <th>{{ $al->narration }}</th>
                                                        <th>{{ $al->account }}</th>
                                                        <th>{{ $al->dr }}</th>
                                                        <th>{{ $al->cr }}</th>
                                                        <th>{{ $al->balance }}</th>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                                {{-- ************************************Cancel Treatments************************************************************************** --}}
                                {{--                        *******************************Partials Payments****************************************************** --}}

                                {{--                       ************************************************************************ --}}

                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
        {{--        Account Ledger --}}



        {{--        Batch Wise Approved Curriculum --}}
        <div class="card">

            <div class="col-lg-12">
                <div class="profiledata">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-12">
                                <h4 class="card-title"></h4>
                                <h6 class="card-subtitle"></h6>
                                <div class="table-responsive m-t-40">
                                    <h3>Batch Wise Approved Curriculum</h3>
                                    <div class="table-responsive">
                                        <table class="table color-table primary-table">
                                            <thead>
                                                <tr>
                                                    <th>Course ID</th>
                                                    <th>Course Code</th>
                                                    <th>Course Title</th>
                                                    <th>CrHrs</th>
                                                    <th>TMarks</th>
                                                    <th>Prereq</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                {{-- @foreach ($batch_wise as $bw)
                                                    <tr>
                                                        <th>{{$bw->course_id}}</th>
                                                        <th>{{$bw->course_code}}</th>
                                                        <th>{{$bw->course_title}}</th>
                                                        <th>{{$bw->credit_hrs}}</th>
                                                        <th>{{$bw->total_marks}}</th>
                                                        <th>{{$bw->prereq}}</th>
                                                    </tr>
                                                @endforeach --}}


                                                @foreach ($batch_wise as $category => $courses)
                                                    <tr class="category">
                                                        <td colspan="2" class="bg-cyan text-white">
                                                            <strong>
                                                                @if (str_contains($category, '50'))
                                                                    Electives
                                                                @else
                                                                    {{ $category }}
                                                                @endif
                                                            </strong>
                                                        </td>
                                                    </tr>
                                                    @foreach ($courses as $course)
                                                        <tr>
                                                            <td>{{ $course->course_id }}</td>
                                                            <td>{{ $course->course_code }}</td>
                                                            <td>{{ $course->course_title }}</td>
                                                            <td>{{ $course->credit_hrs }}</td>
                                                            <td>{{ $course->total_marks }}</td>
                                                            <td>{{ $course->prerequisites }}</td>
                                                        </tr>
                                                    @endforeach
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                                {{-- ************************************Cancel Treatments************************************************************************** --}}
                                {{--                        *******************************Partials Payments****************************************************** --}}

                                {{--                       ************************************************************************ --}}
                            </div>

                        </div>

                    </div>
                </div>
            </div>
        </div>
        {{--        Batch Wise Approved Curriculum --}}


        {{--        Batch Grade Criteria --}}
        <div class="card">
            <div class="col-lg-12">
                <div class="profiledata">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-12">
                                <h4 class="card-title"></h4>
                                <h6 class="card-subtitle"></h6>
                                <div class="table-responsive m-t-40">
                                    <h3>Batch Grade Criteria</h3>
                                    <div class="table-responsive">
                                        <table class="table color-table primary-table">
                                            <thead>
                                                <tr>
                                                    <th>Min Grade</th>
                                                    <th>Max Grade</th>
                                                    <th>Grade</th>
                                                    <th>GPA</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($batch_grade as $bg)
                                                    <tr>
                                                        <td>{{ $bg->min_grade }}</td>
                                                        <td>{{ $bg->max_grade }}</td>
                                                        <td>{{ $bg->grade }}</td>
                                                        <td>{{ $bg->gpa }}</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                                {{-- ************************************Cancel Treatments************************************************************************** --}}
                                {{--                        *******************************Partials Payments****************************************************** --}}

                                {{--                       ************************************************************************ --}}
                            </div>

                        </div>

                    </div>
                </div>
            </div>
            {{--        Batch Grade Criteria --}}

        </div>

    </div>
    <div class="container-fluid">
        {{--    ***************************************************************************************************** --}}
    @endsection

    <?php
    $startdate = date('Y/m/d', strtotime('-20 days'));
    $prevous = date('Y-m-', strtotime('-1 months', strtotime($startdate))) . '-21';
    $end = date('Y-m', strtotime('-0 months', strtotime($startdate))) . '-20';
    
    $todate = date('dd-mm-yy');
    
    //dd($todate);
    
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
        @if (isset($show_all_view))
            @if ($show_all_view == true)
                <script>
                    $('.t-Body-title').show();
                    $('.profiledata').show();
                </script>
            @endif
        @endif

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
