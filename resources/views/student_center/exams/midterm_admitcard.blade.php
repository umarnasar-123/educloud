@extends('layout.main')
@section('title', 'Issuing Mid Term Admit Card')

@section('main')

    <style>
        .roomBadge {
            float: left !important;
            color: #fff !important;
            background: #f5821e !important;
            padding: 2px 20px 2px 5px !important;
            margin-top: 0px !important;
            position: relative !important;
        }

        .roomBadge:after {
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

        .tab {
            overflow: hidden;
            background-color: #f1f1f1;
        }

        .tab button {
            background-color: inherit;
            float: left;
            border: none;
            outline: none;
            cursor: pointer;
            padding: 3px 13px;
            transition: 0.3s;
            font-size: 16px;
            font-weight: 500;
            padding: 15px;
        }

        .tab button:hover {
            color: #fff;
            background-color: #343a40;
            border: 1px solid #343a40;
            transition: 2s;
            box-shadow: 0 5px 10px rgb(0 194 146);
        }

        .tab button.active {
            background-color: #343a40;
            color: white;
            box-shadow: 0 0 0 1px #0076df inset;
            border: 1px solid #343a40;
            padding: 15px;
        }

        .tab button.active2 {
            border: 1px solid #343a40;
            border-bottom: 2px solid white;
            background-color: #343a40;
            color: white;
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

    <div class="container-fluid mt-2" style="background: white;margin-top: -10px;">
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
    </div>

    <div class="row mt-2">
        <div class="col-12">
            @if (session()->has('status'))
                <div class="alert alert-success">
                    {{ session()->get('status') }}
                </div>
            @endif
            <div class="card">

                <div class="card-body" style="background: #eeeeee;">
                    <h4 class="text-themecolor heading-blue">@yield('title')</h4>
                    <span style="text-align: justify;color: maroon;margin-top: -5px;font-size: 16px;font-weight: 600;">
                        You can issue Midterm Admitcard if following conditions meets <br>
                        1- Student dues are cleared.<span class="badge badge-danger"
                            style="font-weight: 600;font-size: 19px;">
                            your current overall dues are {{ number_format($balance_total) }}</span><br>
                        2- Midterm exam is already announced and the exam timetable is already scheduled.
                    </span>
                    {{-- Student Info Form --}}
                    <form action="{{ route('midterm-admitcard') }}" method="GET" style="margin-top: 15px;">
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
                                <button type="submit" name="submitbtn" value="submitbtn" class="btn btn-clr"
                                    style="margin-top: 2px;">
                                    Search
                                </button>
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

            <div class="card">
                <div class="profiledata">
                    <div class="card-body" style="background: white">
                        <div class="tab">
                            @php
                                use App\Models\User;
                                $userRights1 = User::userhaspermission(8936);
                                $userRights2 = User::userhaspermission(8937);
                            @endphp
                            @if ($userRights1 == true || $userRights2 == true)
                                <button class="tablinks active2" onclick="openCity(event, 'midterm_admitcard_tab')">Issuing
                                    Midterm Admit Card</button>
                            @endif

                            @php
                                $userRights = User::userhaspermission(8936);
                            @endphp
                            @if ($userRights == true)
                                <button class="tablinks"
                                    onclick="openCity(event, 'midterm_admitcard_withbalance_tab')">Issuing Midterm Admit
                                    Card
                                    With Balance</button>
                            @endif

                            @php
                                $userRights = User::userhaspermission(8937);
                            @endphp
                            @if ($userRights == true)
                                <button class="tablinks" onclick="openCity(event, 'cancel_midterm_admitcard_tab')">
                                    Cancel Issued Midterm Admit Card
                                </button>
                            @endif

                        </div>

                        <div id="midterm_admitcard_tab" class="tabcontent">
                            <div class="card-body" style="background: white">
                                <h4 class="card-title">Issuing Midterm Admit Card</h4>
                                <hr>
                                <div class="row">
                                    <div class="col-12">
                                        @if ($mid != null)
                                            <div class="table-responsive">
                                                <table class="table primary-table">
                                                    @foreach ($offer as $offers)
                                                        <thead>
                                                            <tr class="bg-cyan text-white">
                                                                <td colspan="2">{{ $offers->offer_type }}</td>
                                                            </tr>
                                                        </thead>

                                                        <thead>
                                                            <tr class="bg-success text-white">
                                                                <th>Exam ID</th>
                                                                <th>Course Title</th>
                                                                <th>TE</th>
                                                                <th>CE</th>
                                                                <th>Exam Day</th>
                                                                <th>Exam Time</th>
                                                                <th>Exam Date</th>
                                                                <th>Room</th>
                                                                <th>Mid</th>
                                                                <th>Issue</th>
                                                                <th>Issue By</th>
                                                                <th>Print</th>
                                                            </tr>
                                                        </thead>

                                                        <tbody>
                                                            @foreach ($mid as $val)
                                                                @if ($offers->offer_type == $val->offer_type)
                                                                    <tr>
                                                                        <td><span
                                                                                class="badge badge-success">{{ $val->exam_id }}</span>
                                                                        </td>
                                                                        <td>{{ $val->course_title }}</td>
                                                                        <td>{{ $val->te }}</td>
                                                                        <td>{{ $val->ce }}</td>
                                                                        <td>{{ $val->exam_day }}</td>
                                                                        <td>{{ $val->exam_time }}</td>
                                                                        <td>{{ isset($val->exam_date) ? date('d-M-Y', strtotime($val->exam_date)) : '-' }}
                                                                        </td>
                                                                        <td>
                                                                            <span class="roomBadge">
                                                                                {{ $val->exam_room ?? '' }}
                                                                            </span>
                                                                        </td>

                                                                        <td>{{ $val->mid }}</td>
                                                                        <td>
                                                                            @if ($val->issue != null)
                                                                                <a class="btn btn-sm btn-clr"
                                                                                    href="{{ url('/studentcenter/studentexam/midterm-admitcard/issue') . '/' . encrypt($val->base_offer_id) . '/' . encrypt($student_id) }}">{{ $val->issue }}
                                                                                </a>
                                                                            @endif
                                                                        </td>
                                                                        <td>{{ $val->mid_admitcard_user }}</td>
                                                                        <td>
                                                                            @if ($val->prints != null)
                                                                                <a class="btn btn-sm btn-clr"
                                                                                    href="{{ url('/studentcenter/studentexam/midterm/admitcart/pdf') . '/' . encrypt($val->base_offer_id) . '/' . encrypt($val->exam_id) . '/' . encrypt($student_id) }}"
                                                                                    target="_blank">{{ $val->prints }}
                                                                                </a>
                                                                            @endif
                                                                        </td>
                                                                    </tr>
                                                                @endif
                                                            @endforeach
                                                    @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                        @else
                                            <span style="padding: 21px;color: red;font-weight: 600;">Note: Sorry! no
                                                previous registered courses found against your account</span>
                                        @endif
                                    </div>
                                </div>
                                <!-- row -->
                            </div>
                        </div>
                        @php
                            $userRights = User::userhaspermission(8936);
                        @endphp
                        @if ($userRights == true)
                            <div id="midterm_admitcard_withbalance_tab" class="tabcontent">
                                <div class="card-body" style="background: white">
                                    <h4 class="card-title">Issuing Midterm Admit Card With Balance</h4>
                                    <hr>
                                    <div class="row">
                                        <div class="col-12">
                                            @if ($mid != null)
                                                <div class="table-responsive">
                                                    <table class="table primary-table">
                                                        @foreach ($offer as $offers)
                                                            <thead>
                                                                <tr class="bg-cyan text-white">

                                                                    <td colspan="2">{{ $offers->offer_type }}</td>
                                                                </tr>
                                                            </thead>
                                                            <thead class="bg-success text-white">
                                                                <tr>
                                                                    <th>Exam ID</th>
                                                                    <th>Course Title</th>
                                                                    <th>TE</th>
                                                                    <th>CE</th>
                                                                    <th>Exam Day</th>
                                                                    <th>Exam Time</th>
                                                                    <th>Exam Date</th>
                                                                    <th>Room</th>
                                                                    <th>Mid</th>
                                                                    <th>Issue</th>
                                                                    <th>Issue By</th>
                                                                    <th>Print</th>
                                                                </tr>
                                                            </thead>

                                                            <tbody>
                                                                @foreach ($mid_with_balance as $val)
                                                                    @if ($offers->offer_type == $val->offer_type)
                                                                        <tr>
                                                                            <td><span
                                                                                    class="badge badge-success">{{ $val->exam_id }}</span>
                                                                            </td>
                                                                            <td>{{ $val->course_title }}</td>
                                                                            <td>{{ $val->te }}</td>
                                                                            <td>{{ $val->ce }}</td>
                                                                            <td>{{ $val->exam_day }}</td>
                                                                            <td>{{ $val->exam_time }}</td>
                                                                            <td>{{ isset($val->exam_date) ? date('d-M-Y', strtotime($val->exam_date)) : '-' }}
                                                                            </td>
                                                                            <td>
                                                                                <span
                                                                                    class="roomBadge">{{ $val->exam_room }}
                                                                                </span>
                                                                            </td>
                                                                            <td>{{ $val->mid }}</td>
                                                                            <td>
                                                                                @if ($val->issue != null)
                                                                                    <a class="btn btn-clr btn-sm"
                                                                                        href="{{ url('/studentcenter/studentexam/midterm-admitcard/issue') . '/' . encrypt($val->base_offer_id) . '/' . encrypt($student_id) }}">{{ $val->issue }}
                                                                                    </a>
                                                                                @endif
                                                                            </td>
                                                                            <td>{{ $val->mid_admitcard_user }}</td>
                                                                            <td>
                                                                                @if ($val->prints != null)
                                                                                    <a class="btn btn-clr btn-sm"
                                                                                        href="{{ url('/studentcenter/studentexam/midterm/admitcart/pdf') . '/' . encrypt($val->base_offer_id) . '/' . encrypt($val->exam_id) . '/' . encrypt($student_id) }}"
                                                                                        target="_blank">{{ $val->prints }}
                                                                                    </a>
                                                                                @endif
                                                                            </td>
                                                                        </tr>
                                                                    @endif
                                                                @endforeach
                                                        @endforeach
                                                        </tbody>
                                                    </table>
                                                </div>
                                            @else
                                                <span style="padding: 21px;color: red;font-weight: 600;">
                                                    Note: Sorry! no previous registered courses found against your account
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                    <!-- row -->
                                </div>
                            </div>
                        @endif

                        @php
                            $userRights = User::userhaspermission(8937);
                        @endphp
                        @if ($userRights == true)
                            <div id="cancel_midterm_admitcard_tab" class="tabcontent">
                                <div class="card-body" style="background: white">
                                    <h4 class="card-title">Cancel Issued Midterm Admit Card</h4>
                                    <hr>
                                    <div class="row">
                                        <div class="col-12">
                                            @if ($mid != null)
                                                <div class="table-responsive">
                                                    <table class="table primary-table">
                                                        @foreach ($offer as $offers)
                                                            <thead>
                                                                <tr class="bg-cyan text-white">

                                                                    <td colspan="2">{{ $offers->offer_type }}</td>
                                                                </tr>
                                                            </thead>
                                                            <thead class="bg-success text-white">
                                                                <tr>
                                                                    <th>Exam ID</th>
                                                                    <th>Course Title</th>
                                                                    <th>TE</th>
                                                                    <th>CE</th>
                                                                    <th>Exam Day</th>
                                                                    <th>Exam Time</th>
                                                                    <th>Exam Date</th>
                                                                    <th>Room</th>
                                                                    <th>Mid</th>
                                                                    <th>Issue By</th>
                                                                    <th>Cancel</th>
                                                                </tr>
                                                            </thead>

                                                            <tbody>
                                                                @foreach ($mid_cancel as $val)
                                                                    @if ($offers->offer_type == $val->offer_type)
                                                                        <tr>
                                                                            <td>
                                                                                <span
                                                                                    class="badge badge-success">{{ $val->exam_id }}
                                                                                </span>
                                                                            </td>
                                                                            <td>{{ $val->course_title }}</td>
                                                                            <td>{{ $val->te }}</td>
                                                                            <td>{{ $val->ce }}</td>
                                                                            <td>{{ $val->exam_day }}</td>
                                                                            <td>{{ $val->exam_time }}</td>
                                                                            <td>{{ isset($val->exam_date) ? date('d-M-Y', strtotime($val->exam_date)) : '-' }}
                                                                            </td>
                                                                            <td>
                                                                                <span class="roomBadge">
                                                                                    {{ $val->exam_room }}
                                                                                </span>
                                                                            </td>
                                                                            <td>{{ $val->mid }}</td>
                                                                            <td>{{ $val->mid_admitcard_user }}</td>
                                                                            <td>
                                                                                @if ($val->cancel != null)
                                                                                    <a class="btn btn-sm btn-dangers"
                                                                                        href="{{ url('/studentcenter/studentexam/midterm-admitcard/cancel') . '/' . encrypt($val->base_offer_id) . '/' . encrypt($student_id) }}">{{ $val->cancel }}
                                                                                    </a>
                                                                                @endif
                                                                            </td>
                                                                        </tr>
                                                                    @endif
                                                                @endforeach
                                                        @endforeach
                                                        </tbody>
                                                    </table>
                                                </div>
                                            @else
                                                <span style="padding: 21px;color: red;font-weight: 600;">Note: Sorry!
                                                    no previous registered courses found against your account</span>
                                            @endif
                                        </div>
                                    </div>
                                    <!-- row -->
                                </div>
                            </div>
                        @endif

                    </div>
                </div>
                {{--    </div> --}}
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
