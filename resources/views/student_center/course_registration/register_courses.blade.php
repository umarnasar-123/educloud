@extends('layout.main')
@section('title', 'Student Normal Course Registration')

@section('main')

    <style>
        .my-list2 li {
            padding: 8px;
            padding-left: 40px;
            transition: ease 400ms;
            cursor: pointer;
            display: flex;
            letter-spacing: 1px;
            opacity: 0.85;
        }

        .my-list2 li:hover {
            transform: translateX(20px);
            opacity: 1;
        }

        .my-list2 li:focus-visible {
            outline: 2px solid red;
            outline-offset: 2px;
            border-radius: 4px;
        }

        .my-list2 {
            list-style: none;
            counter-reset: ordered-list;
        }

        .my-list2 li:before {
            counter-increment: ordered-list;
            content: counter(ordered-list);
            font-family: "Sharpie", sans-serif;
            margin-right: 10px;
            background-color: #ff4e4e;
            color: #f6f6f6;
            border-radius: 5px;
            display: flex;
            justify-content: center;
            align-items: center;
            width: 30px;
        }

        /* Student Profile Css  */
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

        /* Student Profile   Css*/
    </style>
    <!-- Row -->
    <div class="container-fluid">
        <div class="row page-titles">
            <div class="col-md-5 align-self-center">
                <h4 class="text-themecolor">Student Course Registration</h4>
            </div>
            <div class="col-md-7 align-self-center text-right">
                <div class="d-flex justify-content-end align-items-center">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item active">Student Course Registration</li>
                    </ol>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-12">
                <div class="card">
                    {{-- Student Info Form --}}
                    <form action="{{ route('/studentcenter/course/registration') }}" method="GET"
                        style="margin-top: 15px;">
                        <div class="row">
                            <div class="col-md-3 ml-2">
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
                                                    // dd($student_id);
                                                    $student_picture = DB::table('students_pictures')
                                                        ->where('student_id', $student_id)
                                                        ->first();
                                                    // dd( $student_picture);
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
                                                                            @if($offer_type_exists)
                                                                           <br> <span style="color: red;font-weight: 600;">Freeze: ({{ $course_offering_info->offer_type }})</span>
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
                <div class="card">
                    <div class="profiledata">
                        <form action="{{ url('/registered/courses') }}" id=""
                            class="validation-wizard wizard-circle" method="get" enctype="multipart/form-data">
                            <div class="card-body">
                                <h2 class="card-title" style="color: #2370c2;">Student Course Registration</h2>
                                <p>Following conditions must meet before student course registration.</p>
                                <p>1- Student Account Balance must clear before registration.</p>
                                <p>2- Registration No assigned to student from Registrar Office. i-e student all documents
                                    are
                                    ok and submitted in Admission Office.</p>
                                @php
                                    if (isset($student_id)) {
                                        $check_condition_against_faculty = DB::table('students_enrollment_report')
                                            ->where('student_id', $student_id)
                                            ->first();
                                    }

                                @endphp
                                @if (isset($check_condition_against_faculty->faculty_id))

                                    @if ($check_condition_against_faculty->faculty_id == 4)
                                        <p>3- Student Degree Completion Period (8 years for
                                            Bachelor Degree) is not yet expired.</p>
                                        <p>4- Student CGPA must meet minimum required limit like
                                            greater than 2.0 etc</p>
                                    @else
                                        <p>3- Student Degree Completion Period (7 years for
                                            Bachelor Degree) is not yet expired.</p>
                                        <p>4- Student CGPA must meet minimum required limit like
                                            greater than 1.5 or 1.8 etc</p>
                                    @endif
                                @endif
                                <p>5- In case of 4 or more than 4 deficiency courses, student is not allowed to register new
                                    courses.</p>

                                <div class="row">

                                    @php
                                        $course_registeration_btn_show = false;
                                        if (isset($student_id)) {
                                            $check_status = DB::select(
                                                "select project_id,faculty_id,department_id,program_id,class_status,class_code_id,reg_no
                            from students_enrollment_report where student_id='" .
                                                    $student_id .
                                                    "' and status='Active'",
                                            );
                                            if ($check_status != null) {
                                                $course_registeration_btn_show = true;
                                                // **other condition start**
                                                // dd($check_status);
                                                $check_status2 = DB::select(
                                                    "select batch_enrollment_Date,semester_id from main_class_codes where class_code_id='" .
                                                        $check_status[0]->class_code_id .
                                                        "'",
                                                );
                                                $check_status3 = DB::select(
                                                    "select program_type,max_duration_in_years from programs where program_id='" .
                                                        $check_status[0]->program_id .
                                                        "'",
                                                );
                                                $check_status4 = DB::select(
                                                    "select max(offer_id) as offer_id from course_offering where project_id='" .
                                                        $check_status[0]->project_id .
                                                        "' and program_id='" .
                                                        $check_status[0]->program_id .
                                                        "'",
                                                );
                                                $check_status5 = DB::select(
                                                    "select reg_start_date from course_offering where offer_id='" .
                                                        $check_status4[0]->offer_id .
                                                        "'",
                                                );

                                                //find batch_enrollment_Date & max_duration_in_years diff start
                                                $month1 = date('m');
                                                $month2 = date(
                                                    'm',
                                                    strtotime($check_status2[0]->batch_enrollment_date),
                                                );
                                                $year2 = date('Y');
                                                $year1 = date('Y', strtotime($check_status2[0]->batch_enrollment_date));
                                                $diff = ($year2 - $year1) * 12 + ($month2 - $month1);
                                                $diff_year = $diff / 12;
                                                $round_diff_year = round($diff_year, 2);
                                                $degree_duration_expired_message = '';
                                                if ($round_diff_year > $check_status3[0]->max_duration_in_years) {
                                                    $course_registeration_btn_show = false;
                                                    $degree_duration_expired_message =
                                                        'Your degree duration expired. Course Registration is not allowed';
                                                }

                                                // NEW WORK **START**

                                                // Trial
                                                $dummy2 = DB::table('student_course_registeration')
                                                    ->where('student_id', $student_id)
                                                    ->orderby('transaction_id', 'desc')
                                                    ->first();
                                                // $course_data_list = DB::select("select sum(amount) as amount from student_course_registeration where student_id='" . $student_id . "' and trans_date<to_date('01-'||to_char(sysdate,'Mon-YYYY')) order by trans_date,semester_id,transaction_id,detail_account_id");
                                                $course_data_list = DB::table('student_course_registeration')
                                                    ->select(DB::raw('SUM(amount) as amount'))
                                                    ->where('student_id', $student_id)
                                                    ->whereDate('trans_date', '<', date('Y-m') . '-01')
                                                    ->orderBy('trans_date')
                                                    ->orderBy('semester_id')
                                                    ->orderBy('transaction_id')
                                                    ->orderBy('detail_account_id')
                                                    ->get();

                                                $dummyloop = DB::select(
                                                    "select
                            transaction_Date,transaction_id,narration,
                                semester_id,
                                offer_Type,
                                (select semester_name from semesters where semester_id=a.semester_id)
as class,
                                detail_account_id,
                                (select detail_account_title from detail_chart_of_accounts
                                where detail_account_id=a.detail_account_id) as account,
                                dr,
                                cr,
                                sum(nvl(dr,0)-nvl(cr,0)) over (order by 
                                semester_id,transaction_id,detail_account_id,narration,dr,cr) as balance
                                from student_ledger a
                                where student_id='" .
                                                        intval($student_id) .
                                                        "' and offer_Type is null
                                order by transaction_Date,semester_id,transaction_id,detail_account_id,narration,dr,cr",
                                                );

                                                $dr_total = 0;
                                                $cr_total = 0;
                                                foreach ($dummyloop as $key => $value) {
                                                    if (
                                                        date('Y-m-d', strtotime($value->transaction_date)) <=
                                                        date('Y-m-d', strtotime($dummy2->trans_date))
                                                    ) {
                                                        // if (date('Y-m-d', strtotime($value->transaction_date)) <= date('Y-m').'-1') {
                                                        $dr_total += $value->dr;
                                                    }
                                                    $cr_total += $value->cr;
                                                }

                                                $fee_due_payment = $dr_total - $cr_total + $course_data_list[0]->amount;
                                                // Trial

                                                // OLD START
                                                $hostel_due_payment = DB::select(
                                                    "
    SELECT 
        NVL(SUM(dr), 0) - NVL(SUM(cr), 0) AS hostel_due_payment 
    FROM 
        student_hostel_ledger 
    WHERE 
        student_id = ? 
        AND transaction_date < TO_DATE('01-' || TO_CHAR(SYSDATE, 'Mon-YYYY'), 'DD-Mon-YYYY')
",
                                                    [$student_id],
                                                );

                                                $transport_due_payment = DB::select(
                                                    "
    SELECT 
        NVL(SUM(dr), 0) - NVL(SUM(cr), 0) AS transport_due_payment 
    FROM 
        student_transport_ledger 
    WHERE 
        student_id = ? 
        AND transaction_date < TO_DATE('01-' || TO_CHAR(SYSDATE, 'Mon-YYYY'), 'DD-Mon-YYYY')
",
                                                    [$student_id],
                                                );

                                                // OLD END
                                                $balance_message = '';
                                                if (
                                                    $fee_due_payment > 0 ||
                                                    $hostel_due_payment[0]->hostel_due_payment > 0 ||
                                                    $transport_due_payment[0]->transport_due_payment > 0
                                                ) {
                                                    $course_registeration_btn_show = false;
                                                    $balance_message =
                                                        "You have outstanding balance. Course Registration is not allowed. Fee='" .
                                                        $fee_due_payment .
                                                        "' Hostel='" .
                                                        $hostel_due_payment[0]->hostel_due_payment .
                                                        "' Transport='" .
                                                        $transport_due_payment[0]->transport_due_payment .
                                                        "'";
                                                }

                                                // NEW WORK **END**

                                                // Balance Chk end

                                                // Reg No Chk start
                                                $reg_message = '';
                                                if ($check_status[0]->reg_no == null) {
                                                    $course_registeration_btn_show = false;
                                                    $reg_message =
                                                        'You have no Registration No assigned yet. Course Registration is not allowed.';
                                                }
                                                // Reg No Chk end

                                                // CGPA Chk start
                                                $cgpa_check1 = DB::select(
                                                    "select max(cgpa) as v_cgpa from cgpa_students_excluding_f where student_id='" .
                                                        $student_id .
                                                        "'",
                                                );
                                                $cgpa_message = '';
                                                if ($cgpa_check1[0]->v_cgpa != null) {
                                                    $cgpa_check2 = DB::select(
                                                        "select max(project_id) as v_limit_project_id,max(faculty_id) as v_limit_faculty_id,max(cgpa_less_than) as v_limit_cgpa
                                        from cgpa_reg_limits
                                        where project_id='" .
                                                            $check_status[0]->project_id .
                                                            "' and faculty_id='" .
                                                            $check_status[0]->faculty_id .
                                                            "'",
                                                    );
                                                    // var_dump($cgpa_check1,$cgpa_check2);
                                                    if (
                                                        $check_status[0]->project_id ==
                                                            $cgpa_check2[0]->v_limit_project_id &&
                                                        $check_status[0]->faculty_id ==
                                                            $cgpa_check2[0]->v_limit_faculty_id &&
                                                        $cgpa_check1[0]->v_cgpa < $cgpa_check2[0]->v_limit_cgpa
                                                    ) {
                                                        $course_registeration_btn_show = false;
                                                        $cgpa_message =
                                                            "Your CGPA is less than '" .
                                                            $cgpa_check2[0]->v_limit_cgpa .
                                                            "'. Course Registration is not allowed.";
                                                    }
                                                }
                                                // CGPA Chk end

                                                // Deficiency courses start
                                                $deficiency_check1 = DB::select(
                                                    "select count(*) as v_total_courses from class_code_semester_courses where class_code_id='" .
                                                        $check_status[0]->class_code_id .
                                                        "' and semester_id<='" .
                                                        $check_status2[0]->semester_id .
                                                        "' and semester_id<>50",
                                                );
                                                $deficiency_check2 = DB::select(
                                                    "select count(*) as v_pass_courses  from students_pass_exams where student_id='" .
                                                        $student_id .
                                                        "' and course_id in (select course_id from class_code_semester_courses where class_code_id='" .
                                                        $check_status[0]->class_code_id .
                                                        "' and semester_id<='" .
                                                        $check_status2[0]->semester_id .
                                                        "' and semester_id<>50)",
                                                );
                                                $v_deficiency_courses = ($deficiency_check1[0]->v_total_courses == null
                                                        ? 0
                                                        : $deficiency_check1[0]->v_total_courses -
                                                            ($deficiency_check2[0]->v_pass_courses == null))
                                                    ? 0
                                                    : $deficiency_check2[0]->v_pass_courses;

                                                $deficiency_message = '';
                                                if (
                                                    ($deficiency_check1[0]->v_total_courses == null
                                                            ? 0
                                                            : $deficiency_check1[0]->v_total_courses -
                                                                ($deficiency_check2[0]->v_pass_courses == null))
                                                        ? 0
                                                        : $deficiency_check2[0]->v_pass_courses >= 4
                                                ) {
                                                    $course_registeration_btn_show = false;
                                                    $deficiency_message =
                                                        "You are having '" .
                                                        $v_deficiency_courses .
                                                        "' deficiency courses you will be unable to register new courses. (Allow for HOD)";
                                                }

                                                // dd($b_check1[0]->v_fbalance);
                                                // Deficiency courses end

                                                // **other condition end**
                                            }
                                        } else {
                                            $check_status = null;
                                        }
                                    @endphp

                                    <div class="col-md-12">
                                        <span>
                                            @if ($check_status != null)
                                                <ol class="my-list2" style="color: red;font-weight: 600;">
                                                    @if ($degree_duration_expired_message != '')
                                                        <li> {{ $degree_duration_expired_message }}</li>
                                                    @endif
                                                    @if ($balance_message != '')
                                                        <li>
                                                            {{-- {{ $balance_message }} --}}
                                                            {!! nl2br($balance_message) !!}
                                                        </li>
                                                    @endif
                                                    @if ($reg_message != '')
                                                        <li> {{ $reg_message }}</li>
                                                    @endif
                                                    @if ($cgpa_message != '')
                                                        <li>{{ $cgpa_message }}</li>
                                                    @endif
                                                    @if ($deficiency_message != '')
                                                        <li>{{ $deficiency_message }}</li>
                                                    @endif
                                                </ol>
                                            @endif

                                        </span>
                                    </div>


                                    <div class="col-md-4 detail-course text-left">
                                        @php
                                            use App\Models\User;
                                            $userRights_with_balance = User::userhaspermission(10167);
                                        @endphp

                                        @if ($course_registeration_btn_show == true || $userRights_with_balance == true)
                                            <a href="{{ url('/studentcenter/course/registration/go/course/registration') }}/{{ isset($student_id) ? encrypt($student_id) : encrypt('') }}"
                                                class="btn btn-primary">Go For Normal Course Registration</a>
                                        @endif
                                    </div>

                                    <div class="col-md-4 offset-4 detail-course text-right">
                                        @php
                                            $userRights = User::userhaspermission(8845);
                                        @endphp
                                        @if ($course_registeration_btn_show == true || $userRights_with_balance == true || $userRights == true)
                                            {{-- @if ($userRights == true) --}}
                                            <a href="{{ url('/studentcenter/course/registration/go/equivalency/course/registration') }}/{{ isset($student_id) ? encrypt($student_id) : encrypt('') }}"
                                                class="btn btn-warning">Go For Equivalency Course Registration</a>
                                            {{-- @endif --}}
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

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
