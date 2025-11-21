@extends('layout.main')
@section('title', 'Student Course Registration MBBS & BDS')

@section('main')
    <style>
        .color-table.primary-table thead th {
            background-color: #000000 !important;
            color: #fff;
        }

        .myheadingclass {
            font-weight: 600;
            color: #e46a76;
        }

        .heading-blue {
            padding-bottom: 5px;
            margin-bottom: 5px;
            color: #c30101;
            font-size: 15px;
            font-weight: bold;
        }

        .modal {
            position: fixed;
            top: 250px;
            left: 300px;
            z-index: 1050;
            display: none;
            width: 100%;
            height: 100%;
            transition: 2s;
            overflow: hidden;
            outline: 0;
        }

        button.close {
            color: #aaa;
            background: #16365c;
            float: right;
            font-size: 28px;
            font-weight: bold;
            width: 34px;
            height: 35px;
            margin-bottom: 5px;
            padding: 1px;
            border-radius: 20px;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        ..modal-header {
            width: 100% !important;
        }

        .modal-content:hover {
            box-shadow: 0 5px 10px rgb(0 194 146);
            transition: 2s;
            background: #343a40;
            color: #fff !important;
        }

        .modal-content:hover .modal-p {
            color: #fff !important;
            transition: 2s;
        }

        button:hover {
            text-shadow: none;
            background-color: transparent;
            box-shadow: none;
        }

        .modal-dialog {
            max-width: 500px;
            margin: 35px 382px;
        }

        .modal-content {
            width: 1000px !important;
            padding: 10px;
        }

        .tabcontent {
            display: none;
            padding: 6px 12px;
            border: 1px solid #ccc;
            border-top: none;
        }

        table thead tr th {
            font-size: 13px;
        }

        table tbody tr td {
            font-size: 12px;
        }

        .bestSellerRgt {
            float: left;
            color: #fff;
            background: #f5821e;
            font-size: 10px;
            padding: 0px 20px 0px 4px;
            margin-top: 0px;
            position: relative;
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

        @import url('https://fonts.googleapis.com/css2?family=Red+Hat+Display:wght@700&display=swap');

        :root {
            font-family: 'Red Hat Display', sans-serif;
            --color-foreground: #03a9f3;
            --color-background: #fdfdfd;
        }

        .c-xray {
            color: var(--color-foreground);
            position: relative;
            display: inline-flex;
        }

        .c-xray:before {
            content: attr(data-value);
            color: var(--color-background);
            background-color: var(--color-foreground);
            text-align: center;
            position: absolute;
            height: 100%;
            width: 100%;
            left: 0;
            top: 0;
            animation: xRay 2s ease-in-out forwards infinite;
        }

        @keyframes xRay {
            0% {
                clip-path: polygon(0 0, 0 100%, 0 100%, 0 0);
            }

            50% {
                clip-path: polygon(100% 0, 100% 100%, 0 100%, 0 0);
            }

            100% {
                clip-path: polygon(100% 0, 100% 100%, 100% 100%, 100% 0);
            }
        }

        .btn-clr {
            background-color: #00C292;
            color: #fff;
            transition: 2s;
        }

        .btn-clr:hover {
            transition: 2s;
            color: #00C292;
            background: #fff;
            border: 1px solid #333f4f;
            transition: 2s;
            -webkit-transition-duration: 0.4s;
            transition-duration: 0.4s;
            box-shadow: 0 12px 16px 0 rgba(0, 0, 0, 0.24), 0 17px 50px 0 rgba(0, 0, 0, 0.19);
        }

        td {
            font-weight: 700;
            font-size: 16px !important;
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


    <div class="container-fluid">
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
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">@yield('title')</h4>
                        <hr>
                        <div class="row">
                            <div class="col-md-12">
                                @if (session()->has('success_message'))
                                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                                        {{ session()->get('success_message') }}
                                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                @endif

                                @if (session()->has('error_message'))
                                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                        {{ session()->get('error_message') }}
                                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                @endif

                                @if (session()->has('error_message2'))
                                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                        {{ session()->get('error_message2') }}
                                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                @endif

                            </div>

                            <div class="col-md-12">
                                <div class="card">
                                    {{-- Student Info Form --}}
                                    <form action="{{ route('studentcenter-course-registration-mbbs-bds') }}" method="GET"
                                        style="margin-top: 15px;">
                                        <div class="row">
                                            <div class="col-md-3 ml-2">
                                                <div class="form-group searchstudentclass">
                                                    <input type="text"
                                                        class="form-control inquiry_id_check keyupupperinput get_search_std_id"
                                                        id="search_student" name="search_student"
                                                        placeholder="Search Student by ID"
                                                        value="{{ isset($student_id) ? $student_id : '' }}"
                                                        autocomplete="off" required>
                                                    @if ($errors->first('search_student'))
                                                        {{ $errors->first('search_student') }}
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="col-md-2">
                                                <button type="submit" name="submitbtn" value="submitbtn"
                                                    class="btn btn-clr" style="margin-top: 2px;">Search</button>
                                            </div>

                                        </div>
                                    </form>
                                    {{-- Student Info Form --}}

                                    {{-- Student Info --}}
                                    @if ($show_all_view == true)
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
                                                                        $student_picture = DB::table(
                                                                            'students_pictures',
                                                                        )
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
                                                                        height="85" width="85"
                                                                        alt="Student picture is missing" title="Pic">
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
                                                                                                D/O
                                                                                                {{ $data->father_name }}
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

                                                                                        if (
                                                                                            isset($get_class_code_data)
                                                                                        ) {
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
                                                                                        $get_semester = DB::table(
                                                                                            'semesters',
                                                                                        )
                                                                                            ->where(
                                                                                                'semester_id',
                                                                                                $semester_id,
                                                                                            )
                                                                                            ->first();
                                                                                        $get_project = DB::table(
                                                                                            'projects',
                                                                                        )
                                                                                            ->where(
                                                                                                'project_id',
                                                                                                $project_id,
                                                                                            )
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
                                                                                                ->where(
                                                                                                    'student_id',
                                                                                                    $student_id,
                                                                                                )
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
                                                                                            ->where(
                                                                                                'project_id',
                                                                                                $data->project_id,
                                                                                            )
                                                                                            ->where(
                                                                                                'program_id',
                                                                                                $data->program_id,
                                                                                            )
                                                                                            ->orderby(
                                                                                                'offer_id',
                                                                                                'desc',
                                                                                            )
                                                                                            ->first();

                                                                                        // Check if offer_type exists in freeze_semester_students table
                                                                                        $offer_type_exists = DB::table(
                                                                                            'freeze_semester_students',
                                                                                        )
                                                                                            ->where(
                                                                                                'offer_type',
                                                                                                $course_offering_info->offer_type,
                                                                                            )
                                                                                            ->where(
                                                                                                'student_id',
                                                                                                $data->student_id,
                                                                                            )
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
                                            </div>
                                        </div>

                                    @endif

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

                            @if ($show_all_view == true)

                                @php
                                    // dd('aa');
                                    // GET Student Info
                                    $std_info = DB::table('students_enrollment_report')
                                        ->where('student_id', $student_id)
                                        ->first();
                                    // GET Course Offereing Detail
                                    // $course_offering_info=DB::table('course_offering')->where('project_id',$std_info->project_id)->where('program_id',$std_info->program_id)->whereDate('reg_start_date','>',date('Y-m-d'))->orderby('offer_id','desc')->first();
                                    $course_offering_info = DB::table('course_offering')
                                        ->where('project_id', $std_info->project_id)
                                        ->where('program_id', $std_info->program_id)
                                        ->orderby('offer_id', 'desc')
                                        ->first();
                                    // dd($course_offering_info);
                                    // Trial
                                    $course_registeration_div_show = true;
                                    if (isset($course_offering_info)) {
                                        $start_time = \Carbon\Carbon::now();
                                        $finish_time = \Carbon\Carbon::parse($course_offering_info->reg_end_date);
                                        $v_days = $start_time->diffInDays($finish_time, false) + 2;
                                    } else {
                                        // $course_registeration_div_show = false;
                                    }

                                    // dd($v_days);
                                    // Trial

                                @endphp
                                <div class="col-md-8 text-right">
                                    <div class="heading-blue">

                                        @if (isset($course_offering_info->reg_start_date))
                                            @if (date('Y-m-d', strtotime($course_offering_info->reg_start_date)) > date('Y-m-d'))

                                                @php
                                                    $start_time = \Carbon\Carbon::now();
                                                    $finish_time = \Carbon\Carbon::parse(
                                                        $course_offering_info->reg_start_date,
                                                    );
                                                    $v_days = $start_time->diffInDays($finish_time, false);
                                                    // $course_registeration_div_show = false;
                                                @endphp
                                                COURSES REGISTRATION WILL START SOON
                                                '{{ $v_days }}' Days to go for New Courses Registration
                                            @else
                                                @if ($v_days > 0)
                                                    COURSES REGISTRATION IS OPEN
                                                    '{{ $v_days }}' Days Left to Register New Courses
                                                @else
                                                    @php
                                                        // $course_registeration_div_show = false;
                                                    @endphp
                                                    <span style="font-size: 20px;" class="badge badge-pill p-lg-3">
                                                        Sorry! Course Registration is Closed.</span>
                                                @endif

                                            @endif
                                        @endif

                                        {{-- Sorry! Course Registration is Closed. --}}

                                        {{-- NEW CONDITION CHECK BALANCE START  --}}
                                        @php
                                            // $course_registeration_btn_show=false;
                                            $userprofile = session()->get('std_info');
                                            $check_status = DB::select(
                                                "select project_id,faculty_id,semester_id,department_id,program_id,class_status,class_code_id,reg_no
                                    from students_enrollment_report where student_id='" .
                                                    $student_id .
                                                    "' and status='Active'",
                                            );
                                            if ($check_status != null) {
                                                // $course_registeration_btn_show=true;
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
                                                    // $course_registeration_div_show = false;
                                                    $degree_duration_expired_message =
                                                        'Your degree duration expired. Course Registration is not allowed';
                                                }
                                                //find batch_enrollment_Date & max_duration_in_years diff end

                                                // Balance Chk start

                                                // Trial
                                                $dummy2 = DB::table('student_course_registeration')
                                                    ->where('student_id', $student_id)
                                                    ->orderby('transaction_id', 'desc')
                                                    ->first();
                                                // $course_data_list = DB::select("select sum(amount) as amount from student_course_registeration where student_id='" . $student_id . "' and trans_date<to_date('01-'||to_char(sysdate,'Mon-YYYY')) order by trans_date,semester_id,transaction_id,detail_account_id");
                                                $std_info = DB::table('students_enrollment_report')
                                                    ->where('student_id', $student_id)
                                                    ->first();
                                                $course_offering_info = DB::table('course_offering')
                                                    ->where('project_id', $std_info->project_id)
                                                    ->where('program_id', $std_info->program_id)
                                                    ->orderby('offer_id', 'desc')
                                                    ->first();
                                                $course_data_list = DB::table('student_course_registeration')
                                                    ->select(DB::raw('SUM(amount) as amount'))
                                                    ->where('student_id', $student_id)
                                                    ->where('base_offer_id', '!=', $course_offering_info->offer_id)
                                                    // ->whereDate('trans_date', '<', date('Y-m') . '-01')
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
                                        sum(nvl(CASE WHEN transaction_date < '" .
                                                        date('Y-m' . '-01') .
                                                        "' THEN dr ELSE 0 END,0)-nvl(cr,0)) over (order by
                                        semester_id,transaction_id,detail_account_id,narration,dr,cr) as balance
                                        from student_ledger a
                                        where student_id='" .
                                                        $student_id .
                                                        "' and offer_Type is null
                                        order by transaction_Date,semester_id,transaction_id,detail_account_id,narration,dr,cr",
                                                );

                                                $dr_total = 0;
                                                $cr_total = 0;
                                                foreach ($dummyloop as $key => $value) {
                                                    if ($value->semester_id != $check_status[0]->semester_id) {
                                                        $dr_total += $value->dr;
                                                    }
                                                    $cr_total += $value->cr;
                                                }
                                                $installment_v_due_payment = DB::select(
                                                    "select nvl(sum(dr),0)-nvl(sum(cr),0) as installment_due_payment from students_installment_v where student_id='" .
                                                        $student_id .
                                                        "'",
                                                );

                                                $fee_due_payment =
                                                    $dr_total -
                                                    $cr_total +
                                                    $course_data_list[0]->amount +
                                                    $installment_v_due_payment[0]->installment_due_payment;

                                                // $fee_due_payment=$dr_total-$cr_total+$course_data_list[0]->amount;
                                                // Trial
                                                // OLD START

                                                $hostel_due_payment = DB::select(
                                                    "select NVL(SUM(CASE WHEN transaction_date < '" .
                                                        date('Y-m' . '-01') .
                                                        "' THEN dr ELSE 0 END), 0)-NVL(SUM(cr), 0) as hostel_due_payment from student_hostel_ledger where student_id='" .
                                                        $student_id .
                                                        "'",
                                                );
                                                $transport_due_payment = DB::select(
                                                    "select NVL(SUM(CASE WHEN transaction_date < '" .
                                                        date('Y-m' . '-01') .
                                                        "' THEN dr ELSE 0 END), 0)-NVL(SUM(cr), 0) as transport_due_payment from student_transport_ledger where student_id='" .
                                                        $student_id .
                                                        "'",
                                                );
                                                // OLD END
                                                // dd($fee_due_payment[0]->fee_due_payment);
                                                $balance_message = '';
                                                if (
                                                    $fee_due_payment > 0 ||
                                                    $hostel_due_payment[0]->hostel_due_payment > 0 ||
                                                    $transport_due_payment[0]->transport_due_payment > 0
                                                ) {
                                                    // $course_registeration_div_show = false;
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
                                                    // $course_registeration_div_show = false;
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

                                                    if (
                                                        $check_status[0]->project_id ==
                                                            $cgpa_check2[0]->v_limit_project_id &&
                                                        $check_status[0]->faculty_id ==
                                                            $cgpa_check2[0]->v_limit_faculty_id &&
                                                        $cgpa_check1[0]->v_cgpa < $cgpa_check2[0]->v_limit_cgpa
                                                    ) {
                                                        // $course_registeration_div_show = false;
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
                                                    // $course_registeration_div_show = false;
                                                    $deficiency_message =
                                                        "You are having '" .
                                                        $v_deficiency_courses .
                                                        "' deficiency courses you will be unable to register new courses.";
                                                }

                                                // dd($b_check1[0]->v_fbalance);
                                                // Deficiency courses end

                                                // **other condition end**

                                                // STOP Islamabad Campus START
                                                // if ($check_status[0]->project_id==4) {
                                                //     $course_registeration_div_show=false;
                                                // }
                                                // STOP Islamabad Campus START
                                            }
                                        @endphp
                                        {{-- NEW CONDITION CHECK BALANCE END --}}
                                    </div>
                                </div>
                                <div class="col-md-4 text-right">
                                    <button class="btn btn-clr btn-dark" data-toggle="modal"
                                        data-target="#course_reg_help_modal">
                                        <span class="t-Icon t-Icon--left fa fa-question-circle" aria-hidden="true">
                                        </span>
                                        View
                                        Registration Help / Guidelines</button>
                                </div>
                                <div class="col-md-5">
                                    <div class="form-group">
                                        <span style="font-size: 16px; color: #fff;"
                                            class="badge badge-info myheadingclass">Offer ID
                                            =
                                            {{ isset($course_offering_info->offer_id) ? $course_offering_info->offer_id : '' }}</span>
                                    </div>
                                </div>
                                <div class="col-md-5">
                                    <div class="form-group">
                                        <span style="font-size: 16px; color: #fff;"
                                            class="badge badge-info myheadingclass">Offer
                                            Type =
                                            {{ isset($course_offering_info->offer_type) ? $course_offering_info->offer_type : '' }}</span>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    @php
                                        $get_mapping_id = DB::table('programs')
                                            ->where('program_id', $std_info->program_id)
                                            ->first();
                                    @endphp
                                    <span style="font-size: 16px; color: #fff;"
                                        class="badge badge-info myheadingclass">Mapping ID
                                        =
                                        {{ $get_mapping_id->mapping_id }}</span>
                                </div>
                        </div>

                    </div>
                </div>

                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <div class="@if ($course_registeration_div_show == true) col-6 @else col-12 @endif">
                                <h4 class="card-title">Your Registered Courses</h4>
                                <form action="{{ url('/go/course/registration/delete') }}" method="POST">
                                    @csrf

                                    <input type="hidden" name="student_id_5" value="{{ encrypt($student_id) }}">

                                    <div class="row">
                                        <div class="col-md-2">
                                            @if ($course_registeration_div_show == true)
                                                <button type="submit" class="btn btn-danger btn-md mb-2">Delete</button>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="table-responsive ">
                                        <table class="table color-table primary-table">
                                            <thead>
                                                <tr>
                                                    @if ($course_registeration_div_show == true)
                                                        <th><input type="checkbox" id="selectAllregister_course"
                                                                name="selectAllregister_course"></th>
                                                    @else
                                                        <th></th>
                                                    @endif
                                                    <th>Course Title</th>
                                                    <th>CrHrs</th>
                                                    <th>Section</th>
                                                    <th>Timetable</th>
                                                    <th>Amount</th>
                                                </tr>
                                            </thead>

                                            <tbody>
                                                @php

                                                    if (isset($course_offering_info)) {
                                                        $std_register_courses = DB::select(
                                                            "select
student_id,
offer_no,
offer_id,
course_id,
trans_date,
(select initcap(course_title) from courses where course_id=(select course_id from course_offering_detail where offer_no=a.offer_no))
course_title,
(select to_number(credit_hrs) from courses where course_id=(select course_id from course_offering_detail where offer_no=a.offer_no)) as crhrs,
(select section from course_offering_detail where offer_no=a.offer_no) as section,
(select semester_name from semesters where semester_id=a.semester_id) as semester,
(select initcap(emp_name) from employees where emp_id=(select emp_id from course_offering_detail where offer_no=a.offer_no)) lecturar,
(select rtrim (xmlagg (xmlelement (e, substr(day,1,3)||'('||session_ids||')' || ',')).extract ('//text()'), ',')
 from course_offering_timetable where offer_no=a.offer_no) timetable,
 detail_account_id,
amount,
status,
(select count(*) from student_attendance where offer_no=a.offer_no and student_id=a.student_id) att,
(select count(*) from students_exams where offer_no=a.offer_no and student_id=a.student_id) exam
from student_course_registeration a
where student_id='" .
                                                                $student_id .
                                                                "'
and offer_no in (select offer_no from course_offering_detail where base_offer_id='" .
                                                                $course_offering_info->offer_id .
                                                                "')
order by  course_title",
                                                        );
                                                    } else {
                                                        $std_register_courses = [];
                                                    }
                                                    // dd($std_register_courses);
                                                    $credit_h_total = 0;
                                                    $amount_total = 0;
                                                @endphp

                                                @forelse ($std_register_courses as $key=>$item)
                                                    <tr>
                                                        @if ($course_registeration_div_show == true && $item->att <= 0 && $item->exam <= 0)
                                                            <td>
                                                                <label>
                                                                    <input type="checkbox" name="checked_offer_no[]"
                                                                        class="record2" value="{{ $item->offer_no }}">
                                                                </label>
                                                                <input type="hidden" name="course_id[]"
                                                                    value="{{ $item->course_id }}">
                                                                <input type="hidden" name="offer_id[]"
                                                                    value="{{ $item->offer_id }}">
                                                                <input type="hidden" name="offer_no[]"
                                                                    value="{{ $item->offer_no }}">
                                                            </td>
                                                        @else
                                                            <td></td>
                                                        @endif
                                                        <td>
                                                            {{ $item->course_title }}
                                                        </td>
                                                        <td> {{ $item->crhrs }}

                                                        </td>
                                                        <td>
                                                            {{ $item->section }}
                                                        </td>
                                                        <td>
                                                            {{ $item->timetable }}
                                                        </td>
                                                        <td>{{ number_format($item->amount) }}</td>
                                                        @php
                                                            $credit_h_total += $item->crhrs;
                                                            $amount_total += $item->amount;
                                                        @endphp
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="5" style="font-weight: 500">You did not registered
                                                            any
                                                            course yet</td>
                                                    </tr>
                                                @endforelse

                                                <tr style="font-weight: 600">
                                                    @if ($course_registeration_div_show == true)
                                                        <td></td>
                                                    @else
                                                        <td></td>
                                                    @endif
                                                    <td></td>
                                                    <td>{{ $credit_h_total != 0 ? $credit_h_total : '' }}</td>
                                                    <td></td>
                                                    <td></td>
                                                    <td>{{ $amount_total != 0 ? number_format($amount_total) : '' }}</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </form>
                            </div>

                            @if ($course_registeration_div_show == true)
                                <div class="col-6">
                                    <div class="tab">
                                        <div class="row">
                                            <div class="col-md-12">
                                                @php
                                                    $result_tab = DB::table('course_offering')
                                                        ->selectRaw(
                                                            'summer_reg_restriction, TRIM(SUBSTR(offer_type, 1, 6)) as offer_type',
                                                        )
                                                        ->where('offer_id', $course_offering_info->offer_id)
                                                        ->first();

                                                    $tab_v_found = $result_tab->summer_reg_restriction;
                                                    $tab_v_offer_type = $result_tab->offer_type;
                                                    $show_tab = true;
                                                    if ($tab_v_found == 2 && $tab_v_offer_type == 'Summer') {
                                                        $show_tab = false;
                                                    }
                                                @endphp

                                            </div>
                                        </div>
                                        <form action="{{ url('/go/course/registration/store') }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="top_base_offer_id"
                                                value="{{ isset($course_offering_info->offer_id) ? encrypt($course_offering_info->offer_id) : encrypt('') }}"
                                                id="">

                                            <input type="hidden" name="student_id_1"
                                                value="{{ encrypt($student_id) }}">
                                            <div class="row">
                                                <div class="col-md-4 offset-8">
                                                    <button type="submit" class="btn btn-success btn-md">Register
                                                        Selected Courses Now</button>
                                                </div>
                                            </div>
                                            {{-- ***TAB1*** --}}
                                            <div class="tabcontent br-n pn " id="new_course_reg"
                                                @if ($show_tab == true) style="display: block;" @endif>
                                                <h4 class="card-title">New</h4>
                                                <hr>
                                                <div class="table-responsive ">
                                                    <table class="table color-table primary-table">
                                                        <thead>
                                                            <tr>
                                                                <th></th>
                                                                <th>Course</th>
                                                                <th>CrHrs</th>
                                                                <th>Teacher</th>
                                                                <th>Section</th>
                                                                <th>Timetable</th>
                                                            </tr>
                                                        </thead>

                                                        <tbody>
                                                            @php
                                                                // Trial
                                                                $v_project_id = $std_info->project_id;
                                                                $v_faculty_id = $std_info->faculty_id;
                                                                $v_mapping_id = $get_mapping_id->mapping_id;
                                                                $v_reg_start_date = date(
                                                                    'Y-m-d',
                                                                    strtotime($course_offering_info->reg_start_date),
                                                                );
                                                                $v_offer_type = $course_offering_info->offer_type;

                                                                // Other Trial
                                                                $mapping_offer_ids = DB::select(
                                                                    " select offer_id from course_offering where project_id='" .
                                                                        $v_project_id .
                                                                        "'
                                                        and offer_type='" .
                                                                        $v_offer_type .
                                                                        "'
                                                        and program_id in (select program_id from programs
                                                                                        where faculty_id='" .
                                                                        $v_faculty_id .
                                                                        "'
                                                                                        and mapping_id='" .
                                                                        $v_mapping_id .
                                                                        "' and (to_date(sysdate)-to_date('" .
                                                                        $v_reg_start_date .
                                                                        "'))+1>2
                                                                                        )",
                                                                );
                                                                // Other Trial

                                                                $v_mapping_offer_ids = '';
                                                                foreach ($mapping_offer_ids as $row) {
                                                                    $v_mapping_offer_ids .= ',' . $row->offer_id;
                                                                }
                                                                $v_mapping_offer_ids = substr($v_mapping_offer_ids, 1);

                                                                $new_course_reg_list = DB::select(
                                                                    "select
        (select program_short_name from programs where program_id=(select program_id from course_offering where offer_id=a.offer_id))
as type,
        course_title, a.offer_id, a.offer_no, a.emp_id, a.course_id, a.max_capacity, a.section,
        (select semester_name from semesters where semester_id=a.semester_id) as Semester,
        nvl(a.max_capacity,0)-nvl((select count(*) from student_course_Registeration where offer_no=a.offer_no),0) as Rseats,
        credit_hrs as CrHrs,
        (select initcap(emp_name) from employees where emp_id=a.emp_id) as Lecturer
    from
        course_offering_detail a, courses c
    where
        a.course_id = c.course_id
        and (
            offer_id = '" .
                                                                        $course_offering_info->offer_id .
                                                                        "'
            or (
                '" .
                                                                        $course_offering_info->offer_id .
                                                                        "' is not null
                and offer_id in (
                    select regexp_substr('" .
                                                                        $v_mapping_offer_ids .
                                                                        "', '[^,]+', 1, level)
                    from dual connect by regexp_substr('" .
                                                                        $v_mapping_offer_ids .
                                                                        "', '[^,]+', 1, level) is not null
                )
            )
            or offer_id in (
                select offer_id
                from course_offering
                where project_id = '" .
                                                                        $std_info->project_id .
                                                                        "'
                and program_id in (
                    select program_id
                    from programs
                    where faculty_id = '" .
                                                                        $std_info->faculty_id .
                                                                        "'
                )
                and offer_type = '" .
                                                                        $course_offering_info->offer_type .
                                                                        "'
                and sysdate < activity_end_date
            )
        )
        and a.offer_no not in (
            select offer_no
            from student_course_registeration
            where student_id = '" .
                                                                        $student_id .
                                                                        "'
        )
        and a.course_id not in (
            select course_id
            from student_course_reg_report
            where student_id = '" .
                                                                        $student_id .
                                                                        "'
            and base_offer_id = '" .
                                                                        $course_offering_info->offer_id .
                                                                        "'
        )
        and (c.course_title, c.credit_hrs, c.total_marks) not in (
            select course_title, credit_hrs, total_marks
            from student_course_reg_report
            where student_id = '" .
                                                                        $student_id .
                                                                        "'
            and base_offer_id = '" .
                                                                        $course_offering_info->offer_id .
                                                                        "'
        )
        and nvl(a.max_capacity,0)-nvl((select count(*) from student_course_Registeration where offer_no=a.offer_no),0) >= 1
        and (
            (c.course_title, c.credit_hrs, c.total_marks) in (
                select course_title, credit_hrs, total_marks
                from class_code_semester_courses csc, courses cs
                where csc.course_id = cs.course_id
                and csc.class_code_id = '" .
                                                                        $std_info->class_code_id .
                                                                        "'
                and (
                    csc.semester_id = (
                        select semester_id
                        from main_class_codes
                        where class_code_id = '" .
                                                                        $std_info->class_code_id .
                                                                        "'
                    )
                    or (
                        csc.semester_id = 50
                        and cs.course_title in (
                            select course_title
                            from courses, course_offering_detail
                            where courses.course_id = course_offering_detail.course_id
                            and (
                                offer_id = '" .
                                                                        $course_offering_info->offer_id .
                                                                        "'
                                or (
                                    '" .
                                                                        $course_offering_info->offer_id .
                                                                        "' is not null
                                    and offer_id in (
                                        select regexp_substr('" .
                                                                        $v_mapping_offer_ids .
                                                                        "', '[^,]+', 1, level)
                                        from dual connect by regexp_substr('" .
                                                                        $v_mapping_offer_ids .
                                                                        "', '[^,]+', 1, level) is not null
                                    )
                                )
                            )
                        )
                    )
                )
                and cs.course_id not in (
                    select course_id
                    from students_exams
                    where student_id = '" .
                                                                        $student_id .
                                                                        "'
                    and course_id is not null
                )
            )
            or (
                c.course_id in (
                    select course_id
                    from course_offering_detail
                    where offer_id = '" .
                                                                        $course_offering_info->offer_id .
                                                                        "'
                    and semester_id = (
                        select semester_id
                        from main_class_codes
                        where class_code_id = '" .
                                                                        $std_info->class_code_id .
                                                                        "'
                    )
                    and course_id in (
                        select course_id
                        from class_code_semester_courses
                        where class_code_id = '" .
                                                                        $std_info->class_code_id .
                                                                        "'
                    )
                )
            )
        )
    group by
        a.offer_id, a.offer_no, a.emp_id, a.course_id, c.course_title, c.credit_hrs, a.max_capacity, a.semester_id, a.section
    order by
        decode(a.offer_id, '" .
                                                                        $course_offering_info->offer_id .
                                                                        "', 0, a.offer_id), a.section, c.course_title",
                                                                );
                                                                // Trial
                                                                //    dd($new_course_reg_list);
                                                            @endphp
                                                            @if ($new_course_reg_list != null)
                                                            @endif
                                                            @forelse ($new_course_reg_list as $key=>$item)
                                                                @php
                                                                    //                                                                 $check_class_code_batch_plan = DB::table(
                                                                    //                                                                     'class_code_semester_courses as a',
                                                                    //                                                                 )
                                                                    //                                                                     ->leftJoin(
                                                                    //                                                                         'COURSE_PREREQUISITE as b',
                                                                    //                                                                         'a.course_id',
                                                                    //                                                                         '=',
                                                                    //                                                                         'b.course_id',
                                                                    //                                                                     )
                                                                    //                                                                     ->where(
                                                                    //                                                                         'a.class_code_id',
                                                                    //                                                                         $std_info->class_code_id,
                                                                    //                                                                     )
                                                                    //                                                                     ->where(function ($query) use ($std_info) {
                                                                    //     $query->where('a.semester_id', $std_info->semester_id)
                                                                    //           ->orWhere('a.semester_id', 50);
                                                                    // })
                                                                    //                                                                     ->where('a.course_id', $item->course_id)
                                                                    //                                                                     ->groupBy('a.semester_id', 'a.course_id')
                                                                    //                                                                     ->exists();
                                                                @endphp

                                                                {{-- @if ($check_class_code_batch_plan) --}}
                                                                <tr>
                                                                    <td>
                                                                        <label><input type="checkbox"
                                                                                name="checked_offer_no[]"
                                                                                value="{{ encrypt($item->offer_no) }}"></label>
                                                                        <input type="hidden" name="course_id[]"
                                                                            value="{{ encrypt($item->course_id) }}">
                                                                        <input type="hidden" name="offer_id[]"
                                                                            value="{{ encrypt($item->offer_id) }}">
                                                                    </td>
                                                                    <td>
                                                                        <div class="bestSellerRgt">{{ $item->type }}
                                                                        </div>
                                                                        <br>
                                                                        {{ $item->course_title }} <span
                                                                            class="badge badge-info"
                                                                            style="font-weight: 600;font-size: 14px;color: white;background-color: black;">{{ $item->offer_no }}
                                                                            ({{ $item->course_id }},{{ $item->semester }})
                                                                        </span>
                                                                    </td>
                                                                    <td>{{ $item->crhrs }}</td>
                                                                    <td>{{ $item->lecturer }}</td>
                                                                    <td>{{ $item->section }}</td>
                                                                    <td>
                                                                        @php
                                                                            $get_timetable_data = DB::table(
                                                                                'course_offering_timetable',
                                                                            )
                                                                                ->where('offer_no', $item->offer_no)
                                                                                ->get();
                                                                        @endphp
                                                                        @foreach ($get_timetable_data as $data)
                                                                            {{ date('D', strtotime($data->day)) }}
                                                                            ({{ $data->session_ids }})
                                                                            ,
                                                                        @endforeach
                                                                    </td>
                                                                </tr>
                                                                {{-- @endif --}}
                                                            @empty
                                                                <tr>
                                                                    <td colspan="5"> Sorry! no further schedule found
                                                                        against your account</td>
                                                                </tr>
                                                            @endforelse
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>

                                        </form>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </div>


        <!-- Modal -->
        <div class="modal fade" id="course_reg_help_modal" tabindex="-1" role="dialog"
            aria-labelledby="course_reg_help_modalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="btn-clr modal-title p-lg-3 text-center w-100" id="course_reg_help_modalLabel">Student
                            Course Registration
                            Help /
                            Guidelines
                        </h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="modal-p" style="text-align:justify;color:maroon;font-size:15px;">
                            01- First 2-3 days of registration will allows the students to register their regular new
                            courses.<br>
                            02- In first 2-3 days student cannot register failure courses.<br>
                            03- In first 2-3 days the course mapping facility from other discipline will also be not
                            available.<br>
                            04- In first 2-3 days of registration regular pass students take benefit to register their new
                            regular courses on priority basis.<br>
                            05- After 2-3 days mapping and failure courses will show and every student can register courses
                            on
                            first come first serve basis.<br>
                            06- Student having cgpa less than specified limit cannot register courses online<br>
                            07- Student having cgpa less than specified limit needs to contact his/her HOD for course
                            registration.<br>
                            08- During add and drop period student can only drop two courses.<br>
                            09- Student cannot register course which Pre Requisite not yet clear.<br>
                            10- Student cannot register courses in same days and time slot.<br>
                            11- Student cannot register more credit hrs than the limit specified.<br>
                            12- Student Cannot register courses after registration end date.<br>
                            13- To Register courses select the check boxes in front of each course and press the "Register
                            Selected Courses Now" button
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-clr" data-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>
    @endsection

    @section('script')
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

            $(document).ready(function() {
                $(':checkbox[name=selectAllregister_course]').click(function() {
                    $('.record2').prop('checked', this.checked);
                });
            });
        </script>
    @endsection
