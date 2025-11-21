@extends('layout.main')
@section('title', 'Student Fee Accounts')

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
    </style>

    <div class="row page-titles">
        <div class="col-md-6 align-self-center"></div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item">Student Fee Accounts</li>
                </ol>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            @if (session()->has('status'))
                <div class="alert alert-success" style="font-weight: 600;">
                    {{ session()->get('status') }}
                </div>
            @endif

            @if (session()->has('errors'))
                <div class="alert alert-danger">
                    {{ session()->get('errors') }}
                </div>
            @endif
        </div>
    </div>

    {{-- <form action="" id="empForm" class="validation-wizard wizard-circle" method="post" enctype="multipart/form-data">
        @csrf --}}
    <div class="row">

        <div class="col-12">
            <div class="card">
                <div class="card-body" style="background: #eeeeee;">
                    <h4 class="text-themecolor heading-blue">Student Fee Accounts</h4>
                    <span style="text-align: justify;color: maroon;margin-top: -5px;">This page is used to manage student
                        fee accounts only.</span>

                    {{-- Student Info Form --}}
                    <form action="{{ route('student-fee-account') }}" method="GET" style="margin-top: 15px;">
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

                <div class="profiledata">
                    <div class="tab">
                        <button class="tablinks active2" onclick="openCity(event, 'curr_balance_tab')">Current
                            Balance</button>
                        <button class="tablinks" onclick="openCity(event, 'fee_ledger_tab')">Fee Ledger</button>
                        <button class="tablinks" onclick="openCity(event, 'full_degree_ledger_tab')">Full Degree
                            Ledger</button>
                        <button class="tablinks feepackage_tab_class" onclick="openCity(event, 'fee_pkg_tab')">Fee
                            Package</button>
                        <button class="tablinks extrafeepackage_tab_class"
                            onclick="openCity(event, 'extra_fee_pkg_tab')">Extra Fee Package</button>
                    </div>

                    <div id="curr_balance_tab" class="tabcontent">
                        <div class="t-Region t-Region--hiddenOverflow a-Tabs-panel apex-rds-before apex-rds-element-selected"
                            id="R236401000676533575" role="tabpanel" aria-labelledby="R236401000676533575_tab"
                            aria-live="polite" aria-hidden="false" style="">
                            <div class="t-Region-header">
                                <div class="t-Region-headerItems t-Region-headerItems--title">
                                    <span class="t-Region-headerIcon"><span class="t-Icon "
                                            aria-hidden="true"></span></span>
                                    <h2 class="t-Region-title" id="R236401000676533575_heading">Current Balance</h2>
                                </div>
                                <div class="t-Region-headerItems t-Region-headerItems--buttons"><span
                                        class="js-maximizeButtonContainer"></span></div>
                            </div>
                            <div class="t-Region-bodyWrap">

                                <div class="t-Region-body">
                                    <div id="report_236401000676533575_catch">
                                        <div class="t-Report t-Report--stretch t-Report--staticRowColors t-Report--rowHighlight"
                                            id="report_R236401000676533575" data-region-id="R236401000676533575">
                                            <div class="t-Report-wrap">

                                                <div class="t-Report-tableWrap">
                                                    <table class="t-Report-report" aria-label="Current Balance"
                                                        style="width: 100%">
                                                        <thead>
                                                            <tr>
                                                                <th style="background:#f8f9fa;color:black;"
                                                                    class="t-Report-colHead" align="left"
                                                                    id="DESCRIPTION">
                                                                    Description</th>
                                                                <th style="background:#f8f9fa;color:black;text-align: end;text-align: end;"
                                                                    class="t-Report-colHead" align="right"
                                                                    id="BALANCE">
                                                                    Balance</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @php
                                                                if (isset($student_id)) {
                                                                    $std_balance_get = DB::select("select 'Account Fee' as Description,nvl(sum(dr),0)-nvl(sum(cr),0) Balance from student_ledger where student_id='$student_id' and '$student_id' is not null");

                                                                    // var_dump($std_balance_get[0]->balance);
                                                                }
                                                            @endphp
                                                            <tr>
                                                                <td class="t-Report-cell" headers="DESCRIPTION">
                                                                    {{ isset($std_balance_get[0]->description) ? $std_balance_get[0]->description : '' }}
                                                                </td>
                                                                <td class="t-Report-cell" align="right"
                                                                    headers="BALANCE">
                                                                    {{ isset($std_balance_get[0]->balance) ? number_format($std_balance_get[0]->balance) : '' }}
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td class="t-Report-cell" style="font-weight: 600;">
                                                                    <b>Total</b>
                                                                </td>
                                                                <td class="t-Report-cell"
                                                                    style="font-weight: 600;text-align: end">
                                                                    <b>{{ isset($std_balance_get[0]->balance) ? number_format($std_balance_get[0]->balance) : '' }}</b>
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div id="fee_ledger_tab" class="tabcontent">
                        <div class="t-Region t-Region--hiddenOverflow a-Tabs-panel apex-rds-after apex-rds-element-selected"
                            id="R224100238082149529" role="tabpanel" aria-labelledby="R224100238082149529_tab"
                            aria-live="polite" aria-hidden="false" style="">
                            <div class="t-Region-header">
                                <div class="t-Region-headerItems t-Region-headerItems--title">
                                    <span class="t-Region-headerIcon"><span class="t-Icon "
                                            aria-hidden="true"></span></span>
                                    <h2 class="t-Region-title" id="R224100238082149529_heading">Fee Ledger</h2>
                                </div>
                                <div class="t-Region-headerItems t-Region-headerItems--buttons"><span
                                        class="js-maximizeButtonContainer"></span></div>
                            </div>
                            <div class="t-Region-bodyWrap">
                                <div class="t-Region-body">
                                    <div id="report_224100238082149529_catch">
                                        <div class="t-Report t-Report--stretch t-Report--staticRowColors t-Report--rowHighlight"
                                            id="report_R224100238082149529" data-region-id="R224100238082149529">
                                            <div class="t-Report-wrap">
                                                <div class="t-Report-tableWrap">
                                                    <table class="t-Report-report" aria-label="Fee Ledger">
                                                        <thead>
                                                            <tr>
                                                                <th style="background:#f8f9fa;color:black;"
                                                                    class="t-Report-colHead" align="left"
                                                                    id="TRANSACTION_DATE">TransDate&nbsp;&nbsp;</th>
                                                                <th style="background:#f8f9fa;color:black;"
                                                                    class="t-Report-colHead" align="left"
                                                                    id="TRANSACTION_ID">TransID</th>
                                                                <th style="background:#f8f9fa;color:black;"
                                                                    class="t-Report-colHead" align="left"
                                                                    id="VOUCHER_TYPE">Voucher</th>
                                                                <th style="background:#f8f9fa;color:black;"
                                                                    class="t-Report-colHead" align="left"
                                                                    id="OFFER_TYPE">
                                                                    OfferType&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; </th>
                                                                <th style="background:#f8f9fa;color:black;"
                                                                    class="t-Report-colHead" align="left"
                                                                    id="NARRATION">
                                                                    Narration</th>
                                                                <th style="background:#f8f9fa;color:black;"
                                                                    class="t-Report-colHead" align="left"
                                                                    id="ACCOUNT">
                                                                    Account</th>
                                                                <th style="background:#f8f9fa;color:black;text-align: end"
                                                                    class="t-Report-colHead" align="right"
                                                                    id="DR">Dr
                                                                </th>
                                                                <th style="background:#f8f9fa;color:black;text-align: end"
                                                                    class="t-Report-colHead" align="right"
                                                                    id="CR">Cr
                                                                </th>
                                                                <th style="background:#f8f9fa;color:black;text-align: end"
                                                                    class="t-Report-colHead" align="right"
                                                                    id="BALANCE">
                                                                    Balance</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @php

                                                                if (isset($student_id)) {
                                                                    // OLD CODE START

                                                                    // $fee_ledger_list = DB::select("select transaction_Date,transaction_id,voucher_type,narration,
    // offer_type,
    // semester_id,
    // (select semester_name from semesters where semester_id=a.semester_id)
    // as class,
    // detail_account_id,
    // (select detail_account_title from detail_chart_of_accounts
    // where detail_account_id=a.detail_account_id) as account,
    // dr,
    // cr,
    // sum(nvl(dr,0)-nvl(cr,0)) over (order by transaction_date,
    // semester_id,transaction_id,detail_account_id,narration,offer_type,dr,cr) as balance
    // from student_ledger a
    // where student_id='$student_id'
    // and '$student_id' is not null
    // order by transaction_Date,semester_id,transaction_id,detail_account_id,narration,offer_type,dr,cr");

                                                                    // OLD CODE END

                                                                    // NEW CODE START
                                                                    $fee_ledger_list = DB::select(
                                                                        "select
                                                                    transaction_Date,transaction_id,narration,
                                                                    semester_id,
                                                                    offer_Type,
                                                                    voucher_type,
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
                                                                            $student_id .
                                                                            "' and offer_Type is null
                                                                    order by transaction_Date,semester_id,transaction_id,detail_account_id,narration,dr,cr",
                                                                    );

                                                                    $course_data_list = DB::select("select * from student_course_registeration where student_id='" . $student_id . "' order by trans_date,semester_id,transaction_id,detail_account_id");

                                                                    $students_installment_v_list = DB::select("select * from students_installment_v where student_id='" . $student_id . "' order by transaction_date,semester_id,transaction_id,detail_account_id");
                                                                    // NEW CODE END
                                                                } else {
                                                                    $fee_ledger_list = [];
                                                                    $course_data_list = [];
                                                                    $students_installment_v_list = [];
                                                                }
                                                                $dr_total = 0;
                                                                $cr_total = 0;
                                                                $balance_total3 = 0;
                                                                $std_balance3 = 0;
                                                            @endphp

                                                            @forelse ($fee_ledger_list as $item)
                                                                <tr>
                                                                    <td class="t-Report-cell" headers="TRANSACTION_DATE">
                                                                        {{ date('d-M-y', strtotime($item->transaction_date)) }}
                                                                    </td>
                                                                    <td class="t-Report-cell" headers="TRANSACTION_ID">
                                                                        {{ $item->transaction_id }}</td>
                                                                    <td class="t-Report-cell" headers="VOUCHER_TYPE">
                                                                        {{ $item->voucher_type }}</td>
                                                                    <td class="t-Report-cell" headers="OFFER_TYPE">
                                                                        {{ $item->offer_type }}</td>
                                                                    <td class="t-Report-cell" headers="NARRATION">
                                                                        {{ $item->narration }}</td>
                                                                    <td class="t-Report-cell" headers="ACCOUNT">
                                                                        {{ $item->account }}
                                                                    </td>
                                                                    <td class="t-Report-cell" align="right"
                                                                        headers="DR">
                                                                        {{ number_format($item->dr) }}
                                                                        @php
                                                                            $dr_total += $item->dr;
                                                                            $cr_total += $item->cr;
                                                                            // $balance_total3=$item->balance;
                                                                        @endphp
                                                                    </td>
                                                                    <td class="t-Report-cell" align="right"
                                                                        headers="CR">
                                                                        {{ number_format($item->cr) }}
                                                                    </td>
                                                                    <td class="t-Report-cell" align="right"
                                                                        headers="BALANCE">
                                                                        {{ number_format($item->balance) }}</td>
                                                                </tr>
                                                            @empty
                                                            @endforelse
                                                            @php
                                                                $balance_total3 = $dr_total - $cr_total;
                                                            @endphp
                                                            {{-- FOR INSTALLMENT_V START  --}}
                                                            @forelse ($students_installment_v_list as $item)
                                                                <tr>
                                                                    <td class="t-Report-cell" headers="TRANSACTION_DATE">
                                                                        {{ date('d-M-y', strtotime($item->transaction_date)) }}
                                                                    </td>
                                                                    <td class="t-Report-cell" headers="TRANSACTION_ID">
                                                                        {{ $item->transaction_id }}</td>
                                                                    <td class="t-Report-cell" headers="VOUCHER_TYPE"></td>
                                                                    <td class="t-Report-cell" headers="OFFER_TYPE">
                                                                        {{ $item->offer_type }}</td>
                                                                    <td class="t-Report-cell" headers="NARRATION">
                                                                        {{ $item->narration }}</td>
                                                                    <td class="t-Report-cell" headers="ACCOUNT">
                                                                        @php
                                                                            if (isset($item->detail_account_id)) {
                                                                                $detail_account_get = DB::table('detail_chart_of_accounts')
                                                                                    ->where('detail_account_id', $item->detail_account_id)
                                                                                    ->first();
                                                                                $detail_account_title = $detail_account_get->detail_account_title;
                                                                            } else {
                                                                                $detail_account_title = '';
                                                                            }
                                                                        @endphp
                                                                        {{ $detail_account_title }}
                                                                    </td>
                                                                    <td class="t-Report-cell" align="right"
                                                                        headers="DR">
                                                                        {{ number_format($item->dr) }}
                                                                        @php
                                                                            $dr_total += $item->dr;
                                                                            $cr_total += $item->cr;
                                                                            $balance_total3 -= $item->cr;
                                                                        @endphp
                                                                    </td>
                                                                    <td class="t-Report-cell" align="right"
                                                                        headers="CR">
                                                                        {{ number_format($item->cr) }}
                                                                    </td>
                                                                    <td class="t-Report-cell" align="right"
                                                                        headers="BALANCE">
                                                                        {{ number_format($balance_total3) }}</td>
                                                                </tr>
                                                            @empty
                                                            @endforelse
                                                            {{-- FOR INSTALLMENT_V END  --}}

                                                            <tr
                                                                style="color: #ffffff;font-weight: 500;background: #4f5467;">
                                                                <td colspan="9"
                                                                    style="height: 45px;text-align: center;">Courses Fee
                                                                    Ledger</td>
                                                            </tr>

                                                            @forelse ($course_data_list as $val)
                                                                <tr>
                                                                    <td class="t-Report-cell">
                                                                        {{ date('d-M-Y', strtotime($val->trans_date)) }}
                                                                    </td>
                                                                    <td class="t-Report-cell">
                                                                        {{ isset($val->transaction_id) ? $val->transaction_id : '-' }}
                                                                    </td>
                                                                    <td class="t-Report-cell">
                                                                        @php
                                                                            if (isset($val->transaction_id)) {
                                                                                $voucher_type_get2 = DB::table('student_full_ledger')
                                                                                    ->where('transaction_id', $val->transaction_id)
                                                                                    ->where('student_id', $student_id)
                                                                                    ->select('voucher_type')
                                                                                    ->first();
                                                                                $voucher_type2 = $voucher_type_get2->voucher_type;
                                                                            } else {
                                                                                $voucher_type2 = '';
                                                                            }
                                                                        @endphp
                                                                        {{ $voucher_type2 }}

                                                                    </td>
                                                                    <td class="t-Report-cell">
                                                                        @php
                                                                            if (isset($val->offer_id)) {
                                                                                $offer_name_get = DB::table('course_offering')
                                                                                    ->where('offer_id', $val->offer_id)
                                                                                    ->first();
                                                                                $offer_type = $offer_name_get->offer_type;
                                                                            } else {
                                                                                $offer_type = '';
                                                                            }
                                                                        @endphp
                                                                        {{ $offer_type }}

                                                                    </td>
                                                                    <td class="t-Report-cell">

                                                                        @php
                                                                            if (isset($val->detail_account_id)) {
                                                                                $detail_account_get = DB::table('detail_chart_of_accounts')
                                                                                    ->where('detail_account_id', $val->detail_account_id)
                                                                                    ->first();
                                                                                $detail_account_title = $detail_account_get->detail_account_title;
                                                                            } else {
                                                                                $detail_account_title = '';
                                                                            }
                                                                        @endphp
                                                                        {{ $detail_account_title }}
                                                                    </td>
                                                                    <td class="t-Report-cell">
                                                                        @php
                                                                            if (isset($val->offer_no)) {
                                                                                $get_course_id = DB::table('course_offering_detail')
                                                                                    ->where('offer_no', $val->offer_no)
                                                                                    ->first();
                                                                                $course_id = $get_course_id->course_id;
                                                                                if (isset($course_id)) {
                                                                                    $get_course_title = DB::table('courses')
                                                                                        ->where('course_id', $course_id)
                                                                                        ->first();
                                                                                    $course_title = $get_course_title->course_title;
                                                                                } else {
                                                                                    $course_title = '';
                                                                                }
                                                                            } else {
                                                                                $course_id = '';
                                                                            }
                                                                        @endphp
                                                                        {{ $course_title }}
                                                                    </td>

                                                                    <td class="t-Report-cell">
                                                                        {{ isset($val->amount) ? $val->amount : '-' }}</td>
                                                                    <td class="t-Report-cell"></td>
                                                                    @php
                                                                        $dr_total += $val->amount;
                                                                        $balance_total3 += $val->amount;
                                                                    @endphp
                                                                    <td class="t-Report-cell">{{ $balance_total3 }}</td>
                                                                </tr>
                                                            @empty
                                                            @endforelse
                                                            <tr>
                                                                <td class="t-Report-cell" style="font-weight: 600;">Total:
                                                                </td>
                                                                <td class="t-Report-cell"></td>
                                                                <td class="t-Report-cell"></td>
                                                                <td class="t-Report-cell"></td>
                                                                <td class="t-Report-cell"></td>
                                                                <td class="t-Report-cell"></td>
                                                                <td class="t-Report-cell"
                                                                    style="font-weight: 600;text-align: end;">
                                                                    {{ number_format($dr_total) }}</td>
                                                                <td class="t-Report-cell"
                                                                    style="font-weight: 600;text-align: end;">
                                                                    {{ number_format($cr_total) }}</td>
                                                                <td class="t-Report-cell"></td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div id="full_degree_ledger_tab" class="tabcontent">
                        <div class="t-Region t-Region--hiddenOverflow a-Tabs-panel apex-rds-after apex-rds-element-selected"
                            id="R237340729468374278" role="tabpanel" aria-labelledby="R237340729468374278_tab"
                            aria-live="polite" aria-hidden="false" style="">
                            <div class="t-Region-header">
                                <div class="t-Region-headerItems t-Region-headerItems--title">
                                    <span class="t-Region-headerIcon"><span class="t-Icon "
                                            aria-hidden="true"></span></span>
                                    <h2 class="t-Region-title" id="R237340729468374278_heading">Full Degree Ledger</h2>
                                </div>
                                <div class="t-Region-headerItems t-Region-headerItems--buttons"><span
                                        class="js-maximizeButtonContainer"></span></div>
                            </div>
                            <div class="t-Region-bodyWrap">
                                <div class="t-Region-body">
                                    <div id="report_237340729468374278_catch">
                                        <div class="t-Report t-Report--stretch t-Report--staticRowColors t-Report--rowHighlight"
                                            id="report_R237340729468374278" data-region-id="R237340729468374278">
                                            <div class="t-Report-wrap">
                                                <div class="t-Report-tableWrap">
                                                    <table class="t-Report-report" aria-label="Full Degree Ledger">
                                                        <thead>
                                                            <tr>
                                                                <th style="background:#f8f9fa;color:black;"
                                                                    class="t-Report-colHead" align="left"
                                                                    id="TRANSACTION_DATE">TransDate&nbsp;&nbsp;</th>
                                                                <th style="background:#f8f9fa;color:black;"
                                                                    class="t-Report-colHead" align="left"
                                                                    id="TRANSACTION_ID">TransID</th>
                                                                <th style="background:#f8f9fa;color:black;"
                                                                    class="t-Report-colHead" align="left"
                                                                    id="VOUCHER_TYPE">Voucher</th>
                                                                <th style="background:#f8f9fa;color:black;"
                                                                    class="t-Report-colHead" align="left"
                                                                    id="OFFER_TYPE">
                                                                    OfferType&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; </th>
                                                                <th style="background:#f8f9fa;color:black;"
                                                                    class="t-Report-colHead" align="left"
                                                                    id="NARRATION">
                                                                    Narration</th>
                                                                <th style="background:#f8f9fa;color:black;"
                                                                    class="t-Report-colHead" align="left"
                                                                    id="ACCOUNT">
                                                                    Account</th>
                                                                <th style="background:#f8f9fa;color:black;text-align: end"
                                                                    class="t-Report-colHead" align="right"
                                                                    id="DR">Dr
                                                                </th>
                                                                <th style="background:#f8f9fa;color:black;text-align: end"
                                                                    class="t-Report-colHead" align="right"
                                                                    id="CR">Cr
                                                                </th>
                                                                <th style="background:#f8f9fa;color:black;text-align: end"
                                                                    class="t-Report-colHead" align="right"
                                                                    id="BALANCE">
                                                                    Balance</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @php

                                                                if (isset($student_id)) {
                                                                    // $ardummy=DB::select("SELECT transaction_date FROM student_full_ledger WHERE student_id = '277-2017'");

                                                                    // OLD CODE START

                                                                    //     $full_degree_ledger_list = DB::select("select
    //     transaction_date,transaction_id,voucher_type,narration,
    // offer_type,
    // semester_id,
    // (select semester_name from semesters where semester_id=a.semester_id)
    // as class,
    // detail_account_id,
    // (select detail_account_title from detail_chart_of_accounts
    // where detail_account_id=a.detail_account_id) as account,
    // dr,
    // cr,
    // sum(nvl(dr,0)-nvl(cr,0)) over (order by transaction_date,
    // semester_id,transaction_id,detail_account_id,narration,offer_type,dr,cr) as balance
    // from student_full_ledger a
    // where student_id='$student_id'
    // and '$student_id' is not null
    // order by transaction_date,semester_id,transaction_id,detail_account_id,narration,offer_type,dr,cr");

                                                                    // OLD CODE END

                                                                    // NEW CODE START
                                                                    $get_courses_transaction_id = DB::table('student_course_registeration')
                                                                        ->where('student_id', $student_id)
                                                                        ->distinct()
                                                                        ->get();

                                                                    $courses_transaction_id = [];
                                                                    foreach ($get_courses_transaction_id as $key => $value) {
                                                                        if ($value->transaction_id != null) {
                                                                            $courses_transaction_id[] = $value->transaction_id;
                                                                        }
                                                                    }
                                                                    $dataAsString = implode(',', $courses_transaction_id);
                                                                    // dd($courses_transaction_id);

                                                                    if ($dataAsString != '') {
                                                                        $full_degree_ledger_list = DB::select(
                                                                            "select
                                                                    transaction_date,
                                                                    transaction_id,voucher_type,narration,
                                                                    offer_type,
                                                                    semester_id,
                                                                    (select semester_name from semesters where semester_id=a.semester_id)
as class,
                                                                    detail_account_id,
                                                                    (select detail_account_title from detail_chart_of_accounts
                                                                    where detail_account_id=a.detail_account_id) as account,
                                                                    dr,
                                                                    cr,
                                                                    sum(nvl(dr,0)-nvl(cr,0)) over (order by transaction_date,
                                                                    semester_id,transaction_id,detail_account_id,narration,offer_type,dr,cr) as balance
                                                                    from student_full_ledger a
                                                                    where student_id='" .
                                                                                $student_id .
                                                                                "'
                                                                    and '" .
                                                                                $student_id .
                                                                                "' is not null and transaction_id not in ($dataAsString) and offer_Type is null
                                                                    order by transaction_date,semester_id,transaction_id,detail_account_id,narration,offer_type,dr,cr",
                                                                        );
                                                                        // if (isset($student_id)) {
                                                                        // $course_data_list = DB::select("select * from student_course_registeration where student_id='" . $student_id . "' order by trans_date,semester_id,transaction_id,detail_account_id");
                                                                        // }else {
                                                                        // $course_data_list = [];
                                                                        // }
                                                                    } else {
                                                                        $full_degree_ledger_list = DB::select(
                                                                            "select
                                                                    transaction_date,
                                                                    transaction_id,voucher_type,narration,
                                                                    offer_type,
                                                                    semester_id,
                                                                    (select semester_name from semesters where semester_id=a.semester_id)
                                                                    as class,
                                                                    detail_account_id,
                                                                    (select detail_account_title from detail_chart_of_accounts
                                                                    where detail_account_id=a.detail_account_id) as account,
                                                                    dr,
                                                                    cr,
                                                                    sum(nvl(dr,0)-nvl(cr,0)) over (order by transaction_date,
                                                                    semester_id,transaction_id,detail_account_id,narration,offer_type,dr,cr) as balance
                                                                    from student_full_ledger a
                                                                    where student_id='" .
                                                                                $student_id .
                                                                                "'
                                                                    and '" .
                                                                                $student_id .
                                                                                "' is not null and offer_Type is null
                                                                    order by transaction_date,semester_id,transaction_id,detail_account_id,narration,offer_type,dr,cr",
                                                                        );
                                                                    }
                                                                    // NEW CODE END
                                                                    // dd($student_id);
                                                                } else {
                                                                    $full_degree_ledger_list = [];
                                                                }

                                                                $dr_total2 = 0;
                                                                $cr_total2 = 0;
                                                                $balance_total = 0;
                                                                $std_balance = 0;
                                                            @endphp

                                                            @forelse ($full_degree_ledger_list as $item)
                                                                <tr>
                                                                    <td class="t-Report-cell" headers="TRANSACTION_DATE">
                                                                        {{ date('d-M-y', strtotime($item->transaction_date)) }}
                                                                    </td>
                                                                    {{-- <td>{{ \Carbon\Carbon::parse($data->transaction_date)->format('Y-m-d H:i:s') }}</td> --}}
                                                                    <td class="t-Report-cell" headers="TRANSACTION_ID">
                                                                        {{ $item->transaction_id }}</td>
                                                                    <td class="t-Report-cell" headers="VOUCHER_TYPE">
                                                                        {{ $item->voucher_type }}</td>
                                                                    <td class="t-Report-cell" headers="OFFER_TYPE">
                                                                        {{ $item->offer_type }}</td>
                                                                    <td class="t-Report-cell" headers="NARRATION">
                                                                        {{ $item->narration }}</td>
                                                                    <td class="t-Report-cell" headers="ACCOUNT">

                                                                        {{ $item->account }}
                                                                    </td>
                                                                    <td class="t-Report-cell" align="right"
                                                                        headers="DR">
                                                                        {{ number_format($item->dr) }}
                                                                        @php
                                                                            $dr_total2 += $item->dr;
                                                                            $cr_total2 += $item->cr;
                                                                            $balance_total = $item->balance;
                                                                        @endphp
                                                                    </td>
                                                                    <td class="t-Report-cell" align="right"
                                                                        headers="CR">
                                                                        {{ number_format($item->cr) }}
                                                                    </td>
                                                                    <td class="t-Report-cell" align="right"
                                                                        headers="BALANCE">
                                                                        {{ number_format($item->balance) }}</td>
                                                                </tr>
                                                            @empty
                                                            @endforelse

                                                            {{-- FOR INSTALLMENT_V START  --}}
                                                            @forelse ($students_installment_v_list as $item)
                                                                <tr>
                                                                    <td class="t-Report-cell" headers="TRANSACTION_DATE">
                                                                        {{ date('d-M-y', strtotime($item->transaction_date)) }}
                                                                    </td>
                                                                    <td class="t-Report-cell" headers="TRANSACTION_ID">
                                                                        {{ $item->transaction_id }}</td>
                                                                    <td class="t-Report-cell" headers="VOUCHER_TYPE"></td>
                                                                    <td class="t-Report-cell" headers="OFFER_TYPE">
                                                                        {{ $item->offer_type }}</td>
                                                                    <td class="t-Report-cell" headers="NARRATION">
                                                                        {{ $item->narration }}</td>
                                                                    <td class="t-Report-cell" headers="ACCOUNT">
                                                                        @php
                                                                            if (isset($item->detail_account_id)) {
                                                                                $detail_account_get = DB::table('detail_chart_of_accounts')
                                                                                    ->where('detail_account_id', $item->detail_account_id)
                                                                                    ->first();
                                                                                $detail_account_title = $detail_account_get->detail_account_title;
                                                                            } else {
                                                                                $detail_account_title = '';
                                                                            }
                                                                        @endphp
                                                                        {{ $detail_account_title }}
                                                                    </td>
                                                                    <td class="t-Report-cell" align="right"
                                                                        headers="DR">
                                                                        {{ number_format($item->dr) }}
                                                                        @php
                                                                            $dr_total2 += $item->dr;
                                                                            $cr_total2 += $item->cr;
                                                                            $balance_total -= $item->cr;
                                                                        @endphp
                                                                    </td>
                                                                    <td class="t-Report-cell" align="right"
                                                                        headers="CR">
                                                                        {{ number_format($item->cr) }}
                                                                    </td>
                                                                    <td class="t-Report-cell" align="right"
                                                                        headers="BALANCE">
                                                                        {{ number_format($balance_total) }}</td>
                                                                </tr>
                                                            @empty
                                                            @endforelse

                                                            {{-- FOR INSTALLMENT_V END  --}}

                                                            @php
                                                                if (isset($student_id)) {
                                                                    $course_data_list = DB::select("select * from student_course_registeration where student_id='" . $student_id . "' order by trans_date,semester_id,transaction_id,detail_account_id");
                                                                } else {
                                                                    $course_data_list = [];
                                                                }
                                                            @endphp
                                                            @if ($course_data_list != null)
                                                                <tr
                                                                    style="color: #ffffff;font-weight: 500;background: #008000;font-size: 16px;">
                                                                    <td colspan="9"
                                                                        style="height: 45px;text-align: center;">Courses
                                                                        Fee Ledger</td>
                                                                </tr>
                                                            @endif
                                                            @forelse ($course_data_list as $val)
                                                                <tr>
                                                                    <td class="t-Report-cell">
                                                                        {{ date('d-M-Y', strtotime($val->trans_date)) }}
                                                                    </td>
                                                                    <td class="t-Report-cell">
                                                                        {{ isset($val->transaction_id) ? $val->transaction_id : '-' }}
                                                                    </td>
                                                                    <td class="t-Report-cell">
                                                                        @php
                                                                            if (isset($val->transaction_id)) {
                                                                                $voucher_type_get = DB::table('student_full_ledger')
                                                                                    ->where('transaction_id', $val->transaction_id)
                                                                                    ->where('student_id', $student_id)
                                                                                    ->select('voucher_type')
                                                                                    ->first();
                                                                                $voucher_type = $voucher_type_get->voucher_type;
                                                                            } else {
                                                                                $voucher_type = '';
                                                                            }
                                                                        @endphp
                                                                        {{ $voucher_type }}
                                                                    </td>
                                                                    <td class="t-Report-cell">
                                                                        @php
                                                                            if (isset($val->offer_id)) {
                                                                                $offer_name_get = DB::table('course_offering')
                                                                                    ->where('offer_id', $val->offer_id)
                                                                                    ->first();
                                                                                $offer_type = $offer_name_get->offer_type;
                                                                            } else {
                                                                                $offer_type = '';
                                                                            }
                                                                        @endphp
                                                                        {{ $offer_type }}

                                                                    </td>
                                                                    <td class="t-Report-cell">

                                                                        @php
                                                                            if (isset($val->detail_account_id)) {
                                                                                $detail_account_get = DB::table('detail_chart_of_accounts')
                                                                                    ->where('detail_account_id', $val->detail_account_id)
                                                                                    ->first();
                                                                                $detail_account_title = $detail_account_get->detail_account_title;
                                                                            } else {
                                                                                $detail_account_title = '';
                                                                            }
                                                                        @endphp
                                                                        {{ $detail_account_title }}
                                                                    </td>
                                                                    <td class="t-Report-cell">
                                                                        @php
                                                                            if (isset($val->offer_no)) {
                                                                                $get_course_id = DB::table('course_offering_detail')
                                                                                    ->where('offer_no', $val->offer_no)
                                                                                    ->first();
                                                                                $course_id = $get_course_id->course_id;
                                                                                if (isset($course_id)) {
                                                                                    $get_course_title = DB::table('courses')
                                                                                        ->where('course_id', $course_id)
                                                                                        ->first();
                                                                                    $course_title = $get_course_title->course_title;
                                                                                } else {
                                                                                    $course_title = '';
                                                                                }
                                                                            } else {
                                                                                $course_id = '';
                                                                            }
                                                                        @endphp
                                                                        {{ $course_title }}
                                                                    </td>

                                                                    <td class="t-Report-cell" align="right">
                                                                        {{ isset($val->amount) ? $val->amount : '-' }}</td>
                                                                    <td></td>
                                                                    @php
                                                                        $dr_total2 += $val->amount;
                                                                        $balance_total += $val->amount;
                                                                    @endphp
                                                                    <td class="t-Report-cell" align="right">
                                                                        {{ $balance_total }}</td>
                                                                </tr>
                                                            @empty
                                                            @endforelse

                                                            <tr>
                                                                <td class="t-Report-cell" style="font-weight: 600;">Total:
                                                                </td>
                                                                <td class="t-Report-cell"></td>
                                                                <td class="t-Report-cell"></td>
                                                                <td class="t-Report-cell"></td>
                                                                <td class="t-Report-cell"></td>
                                                                <td class="t-Report-cell"></td>
                                                                <td class="t-Report-cell"
                                                                    style="font-weight: 600;text-align: end;">
                                                                    {{ number_format($dr_total2) }}</td>
                                                                <td class="t-Report-cell"
                                                                    style="font-weight: 600;text-align: end;">
                                                                    {{ number_format($cr_total2) }}</td>
                                                                <td class="t-Report-cell"></td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div id="fee_pkg_tab" class="tabcontent">
                        <div class="t-Region t-Region--scrollBody a-Tabs-panel apex-rds-after apex-rds-element-selected"
                            id="R208707569005432481" role="tabpanel" aria-labelledby="R208707569005432481_tab"
                            aria-live="polite" aria-hidden="false" style="">
                            <div class="t-Region-header">
                                <div class="t-Region-headerItems t-Region-headerItems--title">
                                    <h2 class="t-Region-title" id="R208707569005432481_heading">Fee Package</h2>
                                </div>
                            </div>
                            <div class="t-Region-bodyWrap">

                                <div class="t-Region-body">
                                    <div id="report_208707569005432481_catch">
                                        <div class="t-Report t-Report--stretch t-Report--staticRowColors t-Report--rowHighlight"
                                            id="report_R208707569005432481" data-region-id="R208707569005432481">
                                            <div class="t-Report-wrap">
                                                <div class="t-Report-tableWrap">
                                                    @php

                                                        if (isset($student_id)) {
                                                            $fee_package_list = DB::table('student_semester_fee')
                                                                ->where('student_id', $student_id)
                                                                ->orderby('semester_id', 'ASC')
                                                                ->get()
                                                                ->unique('semester_id');
                                                        } else {
                                                            $fee_package_list = [];
                                                        }
                                                        $grandtotal = 0;
                                                    @endphp
                                                    <table class="t-Report-report" aria-label="Fee Package">

                                                        @forelse ($fee_package_list as $item)
                                                            <tbody>
                                                                <tr>
                                                                    <td colspan="9" id="SEMESTER"
                                                                        class="apex_report_break"><span
                                                                            style="color:blue; size=2"><b>
                                                                                @php
                                                                                    $get_semester_name = DB::table('semesters')
                                                                                        ->where('semester_id', $item->semester_id)
                                                                                        ->first();
                                                                                @endphp
                                                                                {{ $get_semester_name->semester_name }}
                                                                            </b></span>
                                                                    </td>
                                                                </tr>
                                                            </tbody>
                                                            <thead>
                                                                <tr>
                                                                    <th style="background:#f8f9fa;color:black;"
                                                                        class="t-Report-colHead" align="left"
                                                                        id="INSTALLMENT_NO_000">Inst. No</th>
                                                                    <th style="background:#f8f9fa;color:black;"
                                                                        class="t-Report-colHead" align="left"
                                                                        id="MONTH_000">Month</th>
                                                                    <th style="background:#f8f9fa;color:black;"
                                                                        class="t-Report-colHead" align="left"
                                                                        id="ACCOUNT_000">Account</th>
                                                                    <th style="background:#f8f9fa;color:black;text-align: end;"
                                                                        class="t-Report-colHead" align="right"
                                                                        id="AMOUNT_000">Amount</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                @php
                                                                    $show_semester_fee = DB::table('student_semester_fee')
                                                                        ->where('student_id', $student_id)
                                                                        ->where('semester_id', $item->semester_id)
                                                                        ->orderby('installment_no', 'ASC')
                                                                        ->get();
                                                                    $amount_total = 0;
                                                                @endphp
                                                                @forelse ($show_semester_fee as $data)
                                                                    <tr>
                                                                        <td class="t-Report-cell"
                                                                            headers="INSTALLMENT_NO_000">
                                                                            {{ $data->installment_no }}
                                                                        </td>
                                                                        <td class="t-Report-cell" headers="MONTH_000">
                                                                            {{ date('d-M-y', strtotime($data->month)) }}
                                                                        </td>
                                                                        <td class="t-Report-cell" headers="ACCOUNT_000">
                                                                            @php
                                                                                $get_account_name = DB::table('detail_chart_of_accounts')
                                                                                    ->where('detail_account_id', $data->detail_account_id)
                                                                                    ->first();
                                                                                if (isset($get_account_name)) {
                                                                                    $account_name = $get_account_name->detail_account_title;
                                                                                } else {
                                                                                    $account_name = '';
                                                                                }
                                                                            @endphp
                                                                            {{ $account_name }}
                                                                        </td>
                                                                        <td class="t-Report-cell" align="right"
                                                                            headers="AMOUNT_000">
                                                                            {{ number_format($data->amount) }}

                                                                            @php
                                                                                $amount_total += $data->amount;
                                                                            @endphp
                                                                        </td>
                                                                    </tr>
                                                                @empty
                                                                @endforelse
                                                                <tr>
                                                                    <td class="t-Report-cell"
                                                                        headers="INSTALLMENT_NO_000">
                                                                        <b></b>
                                                                    </td>
                                                                    <td class="t-Report-cell" headers="MONTH_000">
                                                                        <b>&nbsp;</b>
                                                                    </td>
                                                                    <td class="t-Report-cell" headers="ACCOUNT_000">
                                                                        <b>&nbsp;</b>
                                                                    </td>
                                                                    <td class="t-Report-cell" align="right"
                                                                        headers="AMOUNT_000" style="font-weight: 600;">
                                                                        <b>{{ number_format($amount_total) }}</b>
                                                                        @php
                                                                            $grandtotal += $amount_total;
                                                                        @endphp
                                                                    </td>
                                                                </tr>
                                                            </tbody>
                                                        @empty

                                                        @endforelse
                                                        <tbody>
                                                            <tr>
                                                                <td class="t-Report-cell" headers="INSTALLMENT_NO_000"
                                                                    style="font-weight: 600;">
                                                                    <b>Total</b>
                                                                </td>
                                                                <td class="t-Report-cell" headers="MONTH_000">
                                                                    <b>&nbsp;</b>
                                                                </td>
                                                                <td class="t-Report-cell" headers="ACCOUNT_000">
                                                                    <b>&nbsp;</b>
                                                                </td>
                                                                <td class="t-Report-cell" align="right"
                                                                    headers="AMOUNT_000" style="font-weight: 600;">
                                                                    <b>{{ number_format($grandtotal) }}</b>
                                                                </td>
                                                            </tr>
                                                        </tbody>

                                                    </table>
                                                </div>
                                                <div class="t-Report-links"></div>
                                            </div>
                                        </div>
                                    </div>
                                    {{-- <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%"><tbody><tr><td align="right"><button class="t-Button t-Button--icon t-Button--iconLeft t-Button--link t-Button--hot" type="button" id="B85605215531389480"><span class="t-Icon t-Icon--left fa fa-table-edit" aria-hidden="true"></span><span class="t-Button-label">Edit Package</span><span class="t-Icon t-Icon--right fa fa-table-edit" aria-hidden="true"></span></button></td></tr></tbody></table> --}}

                                    @php
                                        use App\Models\User;
                                        $userRights = User::userhaspermission(8651);
                                    @endphp

                                    @if ($userRights == true)
                                        <div style="display:flex; justify-content:flex-end; width:100%; padding:0;">
                                            <!-- modal -->
                                            <button type="button" class="modalbtnstyle" data-toggle="modal"
                                                data-target="#editpkgModal">
                                                <i class="fa fa-edit"></i> Edit Package
                                            </button>
                                            <br>
                                            <br>
                                        </div>
                                    @endif

                                </div>

                            </div>
                        </div>
                    </div>

                    <div id="extra_fee_pkg_tab" class="tabcontent">
                        <div class="t-Region-header">
                            <div class="t-Region-headerItems t-Region-headerItems--title">
                                <span class="t-Region-headerIcon"><span class="t-Icon " aria-hidden="true"></span></span>
                                <h2 class="t-Region-title" id="R208707569005432481_heading">Extra Fee Package</h2>
                            </div>
                        </div>
                        <table class="t-Report-report" aria-label="Extra Hostel Fee Package" style="width: 100%;">
                            <thead>
                                <tr>
                                    <th style="background:#f8f9fa;color:black;" class="t-Report-colHead2" align="left"
                                        id="TRANSACTION_DATE">Trans Date</th>
                                    <th style="background:#f8f9fa;color:black;" class="t-Report-colHead2" align="left"
                                        id="SEMESTER">Semester</th>
                                    <th style="background:#f8f9fa;color:black;" class="t-Report-colHead2" align="left"
                                        id="ACCOUNT">Account</th>
                                    <th style="background:#f8f9fa;color:black;" class="t-Report-colHead2" align="left"
                                        id="NARRATION">Narration</th>
                                    <th style="background:#f8f9fa;color:black;" class="t-Report-colHead2" align="left"
                                        id="ENTRY_BY">Entry By</th>
                                    <th style="background:#f8f9fa;color:black;text-align: end;" class="t-Report-colHead2"
                                        align="right" id="DR">Dr</th>
                                    <th style="background:#f8f9fa;color:black;text-align: end;" class="t-Report-colHead2"
                                        align="right" id="CR">Cr</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    if (isset($student_id)) {
                                        $extra_fee_pkg_list = DB::Select("select
                                    student_id,
                                    transaction_Date,
                                    semester_id,
                                    (select semester_name from semesters where semester_id=a.semester_id)
semester,
                                    detail_account_id,
                                    (select detail_account_title from detail_chart_of_accounts where detail_Account_id=a.detail_account_id) as Account,
                                    narration,
                                    dr,
                                    cr,
                                    entry_user,
                                    (select emp_name from employees where emp_id=a.entry_user) as Entry_by
                                    from STUDENT_EXTRA_FEE a
                                    where  student_id='$student_id'
                                    and '$student_id' is not null
                                    order by transaction_Date desc
                                    ");
                                    } else {
                                        $extra_fee_pkg_list = [];
                                    }
                                    $extra_fee_pkg_dr_total = 0;
                                    $extra_fee_pkg_cr_total = 0;
                                @endphp

                                @forelse ($extra_fee_pkg_list as $item)
                                    <tr>
                                        <td class="t-Report-cell" headers="TRANSACTION_DATE">
                                            {{ date('d-M-y', strtotime($item->transaction_date)) }}</td>
                                        <td class="t-Report-cell" headers="SEMESTER">{{ $item->semester }}</td>
                                        <td class="t-Report-cell" headers="ACCOUNT">{{ $item->account }}</td>
                                        <td class="t-Report-cell" headers="NARRATION">{{ $item->narration }}</td>
                                        <td class="t-Report-cell" headers="ENTRY_BY">{{ $item->entry_by }}</td>
                                        <td class="t-Report-cell" align="right" headers="DR">{{ $item->dr }}
                                            @php
                                                $extra_fee_pkg_dr_total += $item->dr;
                                            @endphp
                                        </td>
                                        <td class="t-Report-cell" align="right" headers="CR">{{ $item->cr }}
                                            @php
                                                $extra_fee_pkg_cr_total += $item->cr;
                                            @endphp
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7">no data found</td>
                                    </tr>
                                @endforelse
                                @if ($extra_fee_pkg_list != null)
                                    <tr>
                                        <td class="t-Report-cell" headers="TRANSACTION_DATE" style="font-weight: 600;">
                                            <b>Total</b>
                                        </td>
                                        <td class="t-Report-cell" headers="SEMESTER"><b>&nbsp;</b></td>
                                        <td class="t-Report-cell" headers="ACCOUNT"><b>&nbsp;</b></td>
                                        <td class="t-Report-cell" headers="NARRATION"><b>&nbsp;</b></td>
                                        <td class="t-Report-cell" headers="ENTRY_BY"><b>&nbsp;</b></td>
                                        <td class="t-Report-cell" align="right" headers="DR"
                                            style="font-weight: 600;">
                                            <b>{{ $extra_fee_pkg_dr_total != 0 ? $extra_fee_pkg_dr_total : '' }}</b>
                                        </td>
                                        <td class="t-Report-cell" align="right" headers="CR"
                                            style="font-weight: 600;">
                                            <b>{{ $extra_fee_pkg_cr_total != 0 ? $extra_fee_pkg_cr_total : '' }}</b>
                                        </td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>

                        @php
                            $userRights = User::userhaspermission(8652);
                        @endphp

                        @if ($userRights == true)
                            <div style="display:flex; justify-content:flex-end; width:100%; padding:0;">
                                <!-- modal -->
                                <button type="button" class="modalbtnstyle" data-toggle="modal"
                                    data-target="#extrahostelfeepkgModal">
                                    <i class="fa fa-plus-circle" aria-hidden="true"></i> Add Extra Package
                                </button>
                                <br>
                                <br>
                            </div>
                        @endif

                    </div>
                </div>

            </div>
        </div>

    </div>
    {{-- </form> --}}

    <!--Student Extra Fee Package Modal -->
    @php
        $userRights = User::userhaspermission(8652);
    @endphp

    @if ($userRights == true)
        <div class="modal fade" id="extrahostelfeepkgModal" tabindex="-1" role="dialog"
            aria-labelledby="extrahostelfeepkgModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="extrahostelfeepkgModalLabel">Student Extra Fee Package</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">

                        <form method="post" enctype="multipart/form-data"
                            action="{{ route('extrafee-pkg-modal-store') }}" id="extrafeepkgmodalsumbitform">
                            @csrf

                            @if (isset($student_id))
                                <input type="hidden" name="student_id" value="{{ $student_id }}">
                            @endif

                            <table class="t-Report-report tablestudentextrahostelfee"
                                aria-label="Student Extra Hostel Fee Package">
                                <thead>
                                    <tr>
                                        <th abbr="Select Row" style="background:#f8f9fa;color:black;"
                                            class="t-Report-colHead" align="center" id="CHECK$01">
                                            <input type="checkbox" id="selectAll" name="selectAll" value="1">
                                        </th>
                                        <th style="background:#f8f9fa;color:black;" class="t-Report-colHead"
                                            align="left">
                                            Trans Date</th>
                                        <th style="background:#f8f9fa;color:black;" class="t-Report-colHead"
                                            align="left">
                                            Semester</th>
                                        <th style="background:#f8f9fa;color:black;" class="t-Report-colHead"
                                            align="left">
                                            Detail Account</th>
                                        <th style="background:#f8f9fa;color:black;" class="t-Report-colHead"
                                            align="left">
                                            Narration</th>
                                        <th style="background:#f8f9fa;color:black;" class="t-Report-colHead"
                                            align="left">
                                            Entry User</th>
                                        <th style="background:#f8f9fa;color:black;text-align: end;"
                                            class="t-Report-colHead" align="left">Dr
                                        </th>
                                        <th style="background:#f8f9fa;color:black;text-align: end;"
                                            class="t-Report-colHead" align="left">Cr
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        if (isset($student_id)) {
                                            $extra_fee_pkg_list = DB::Select("select
                                        ROWIDTOCHAR(rowid) as row_id,
                                        student_id,
                                        transaction_Date,
                                        semester_id,
                                        (select semester_name from semesters where semester_id=a.semester_id)
semester,
                                        detail_account_id,
                                        (select detail_account_title from detail_chart_of_accounts where detail_Account_id=a.detail_account_id) as Account,
                                        narration,
                                        dr,
                                        cr,
                                        entry_user,
                                        (select emp_name from employees where emp_id=a.entry_user) as Entry_by
                                        from STUDENT_EXTRA_FEE a
                                        where  student_id='$student_id'
                                        and '$student_id' is not null
                                        order by transaction_Date desc");
                                        } else {
                                            $extra_fee_pkg_list = [];
                                        }
                                        $extra_fee_pkg_dr_total = 0;
                                        $extra_fee_pkg_cr_total = 0;
                                    @endphp

                                    @forelse ($extra_fee_pkg_list as $item)
                                        <tr id="tr_{{ $item->row_id }}">
                                            <td class="t-Report-cell" align="center" headers="CHECK$01">
                                                <input type="checkbox" name="record" value="1" class=""
                                                    id="record" style="margin-left: -19px;"
                                                    data-id="{{ $item->row_id }}">
                                            </td>
                                            <td class="t-Report-cell" headers="TRANSACTION_DATE">
                                                <input type="date" class="" name="transaction_date[]"
                                                    id="transaction_date" style="width: 219px;"
                                                    value="{{ date('Y-m-d', strtotime($item->transaction_date)) }}">
                                            </td>
                                            <td class="t-Report-cell" headers="SEMESTER">{{ $item->semester }} <input
                                                    type="hidden" name="semester_id[]"
                                                    value="{{ $item->semester_id }}">
                                            </td>
                                            <td class="t-Report-cell" headers="DETAIL_ACCOUNT_ID">
                                                @php
                                                    // $detail_account_list = DB::table('detail_chart_of_accounts')
                                                    //     ->where('account_status', 'Active')
                                                    //     ->get();
                                                    $detail_account_list = DB::select("select detail_account_title,detail_account_id
                                                from detail_chart_of_accounts
                                                where detail_account_id in (Select detail_account_id from accounts_accessible_in_fee)
                                                order by detail_account_title");
                                                @endphp
                                                <select name="detail_account_id[]" class="" id="f03_0001"
                                                    autocomplete="off" style="width:340px;">
                                                    <option value="" selected>Select</option>
                                                    @foreach ($detail_account_list as $data_list)
                                                        <option value="{{ $data_list->detail_account_id }}"
                                                            @if ($data_list->detail_account_id == $item->detail_account_id) selected @endif>
                                                            {{ $data_list->detail_account_title }}</option>
                                                    @endforeach
                                                </select>
                                            </td>
                                            <td class="t-Report-cell" headers="NARRATION">
                                                <input type="text" name="narration[]" size="25" maxlength="2000"
                                                    value="{{ $item->narration }}" class="" id="f04_0001"
                                                    autocomplete="off">
                                            </td>
                                            <td class="t-Report-cell" headers="ENTRY_USER">
                                                {{ $item->entry_user }}
                                                <input type="hidden" name="entry_user[]"
                                                    value="{{ $item->entry_user }}">
                                                <input type="hidden" name="entry_date[]"
                                                    value="{{ isset($item->entry_date) ? $item->entry_date : '' }}">
                                            </td>
                                            <td class="t-Report-cell" align="right" headers="DR">
                                                <input type="text" name="dr[]" size="5" maxlength="2000"
                                                    value="{{ $item->dr }}" class="extra_fee_pkg_dr_onchange"
                                                    id="f05_0001" autocomplete="off" style="text-align: end;">
                                                @php
                                                    $extra_fee_pkg_dr_total += $item->dr;
                                                @endphp
                                            </td>
                                            <td class="t-Report-cell" align="right" headers="CR">
                                                <input type="text" name="cr[]" size="5" maxlength="2000"
                                                    value="{{ $item->cr }}" class="extra_fee_pkg_cr_onchange"
                                                    id="f06_0001" autocomplete="off" style="text-align: end;">
                                                @php
                                                    $extra_fee_pkg_cr_total += $item->cr;
                                                @endphp
                                            </td>
                                        </tr>

                                    @empty
                                    @endforelse
                                    <tr>
                                        <td class="t-Report-cell" headers="TRANSACTION_DATE" style="font-weight: 600;">
                                            <b>Total</b>
                                        </td>
                                        <td class="t-Report-cell" headers="MONTH"><b>&nbsp;</b></td>
                                        <td class="t-Report-cell" headers="FOR_MONTH"><b>&nbsp;</b></td>
                                        <td class="t-Report-cell" headers="TRANSACTION_ID"><b>&nbsp;</b></td>
                                        <td class="t-Report-cell" headers="SEMESTER_ID"><b>&nbsp;</b></td>
                                        <td class="t-Report-cell" align="center" headers="INSTALLMENT_NO"><b>&nbsp;</b>
                                        </td>
                                        <td class="t-Report-cell" align="right" headers="DR"
                                            style="font-weight: 600;">
                                            <b
                                                class="extra_fee_pkg_total_dr_onchange">{{ $extra_fee_pkg_dr_total != 0 ? $extra_fee_pkg_dr_total : '' }}</b>
                                        </td>
                                        <td class="t-Report-cell" align="right" headers="CR"
                                            style="font-weight: 600;">
                                            <b
                                                class="extra_fee_pkg_total_cr_onchange">{{ $extra_fee_pkg_cr_total != 0 ? $extra_fee_pkg_cr_total : '' }}</b>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </form>

                        <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%"
                            style="margin-top: 12px;">
                            <tbody>
                                <tr>
                                    <td align="left">
                                        <button
                                            class="t-Button t-Button--icon t-Button--iconLeft t-Button--noUI t-Button--hot closebtn"
                                            type="button" id="B86153036916416235" data-dismiss="modal">
                                            <span class="t-Icon t-Icon--left fa fa-undo" aria-hidden="true"
                                                style="margin-right: 0.4rem;"></span>
                                            <span class="t-Button-label">Exit</span>
                                        </button>
                                    </td>
                                    <td align="right">
                                        <button
                                            class="t-Button t-Button--icon t-Button--iconLeft t-Button--noUI t-Button--danger t-Button--hot delete-row"
                                            type="button"
                                            data-url="{{ url('studentcenter/accounts/fee/extrafee-package/DeleteAll') }}">
                                            <span class="t-Button-label"><span
                                                    style="font-size: 11px;font-weight: bolder;">&#9587;</span>&nbsp;
                                                Delete</span>
                                        </button>
                                        <button
                                            class="t-Button t-Button--icon t-Button--iconLeft t-Button--noUI t-Button--hot"
                                            type="button" id="extrafeepkgmodalsumbitbtn"><span
                                                class="t-Icon t-Icon--left fa fa-save" aria-hidden="true"></span>
                                            <span class="t-Button-label">Apply Changes</span>
                                        </button>
                                        <button
                                            class="t-Button t-Button--icon t-Button--iconLeft t-Button--noUI t-Button--hot add-row"
                                            type="button" id="B86152265137416234">
                                            <span class="t-Icon t-Icon--left fa fa-plus-square" aria-hidden="true"></span>
                                            <span class="t-Button-label">Add Row</span>
                                        </button>

                                    </td>
                                </tr>
                            </tbody>
                        </table>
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

    @endif

    <!--Edit Package Modal -->
    @php
        $userRights = User::userhaspermission(8651);
    @endphp
    @if ($userRights == true)
        <div class="modal fade" id="editpkgModal" tabindex="-1" role="dialog" aria-labelledby="editpkgModalLabel"
            aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="editpkgModalLabel">Student Fee Package</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="t-Region-body">
                            <div class="container">
                                <div class="row">
                                    <div class="col col-12 apex-col-auto">
                                        <div class="t-Form-fieldContainer rel-col t-Form-fieldContainer--stretchInputs apex-item-wrapper apex-item-wrapper--select-list "
                                            id="P8671_SEMESTER_ID_CONTAINER">
                                            <div class="t-Form-labelContainer col col-2">

                                            </div>
                                            <div class="t-Form-inputContainer col col-10">
                                                <div class="t-Form-itemWrapper">
                                                    Semester/Class
                                                    @php
                                                        if (isset($student_id)) {
                                                            $std_semester_list = DB::select("select semester_name,semester_id
                                                        from semesters
                                                        where semester_id in (select semester_id from student_semester_fee where student_id='$student_id')
                                                        order by semester_id");
                                                        } else {
                                                            $std_semester_list = [];
                                                        }
                                                    @endphp
                                                    <select id="P8671_SEMESTER_ID" name="P8671_SEMESTER_ID"
                                                        class="selectlist apex-item-select getsemesterfeeforeditpkg"
                                                        size="1">
                                                        <option value="" selected="selected">&nbsp;Select</option>
                                                        @foreach ($std_semester_list as $item)
                                                            <option value="{{ $item->semester_id }}">
                                                                &nbsp;{{ $item->semester_name }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="t-Report t-Report--stretch t-Report--staticRowColors t-Report--rowHighlight"
                                id="report_R162960042107363486" data-region-id="R162960042107363486"
                                style="margin-top: 9px;">
                                <div class="t-Report-wrap">
                                    <div class="t-Report-tableWrap">
                                        <form action="{{ route('edit-pkg-modal-store') }}" id="editpkgmodalsumbitform"
                                            method="post" enctype="multipart/form-data">
                                            @csrf
                                            {{-- <table class="t-Report-report tablefeepkg tableeditpkg" aria-label="Student Hostel Fee Package"
                                        style="width: 100%;">
                                        <thead>
                                            <tr>
                                                <th abbr="Select Row" style="background:#f8f9fa;color:black;"
                                                    class="t-Report-colHead" align="center" id="CHECK$01">
                                                    <input type="checkbox" id="selectAllfeepkg" name="selectAllfeepkg"
                                                        value="1" autocomplete="off">
                                                </th>
                                                <th style="background:#f8f9fa;color:black;" class="t-Report-colHead"
                                                    align="left" id="SEMESTER_ID">Semester</th>
                                                <th style="background:#f8f9fa;color:black;text-align: center;"
                                                    class="t-Report-colHead" align="center" id="INSTALLMENT_NO">Sno
                                                </th>
                                                <th style="background:#f8f9fa;color:black;" class="t-Report-colHead"
                                                    align="left" id="DETAIL_ACCOUNT_ID">Detail Account</th>
                                                <th style="background:#f8f9fa;color:black;" class="t-Report-colHead"
                                                    align="left" id="FOR_MONTH">Date</th>
                                                <th style="background:#f8f9fa;color:black;" class="t-Report-colHead"
                                                    align="right" id="AMOUNT">Amount</th>
                                            </tr>
                                        </thead>
                                        <input type="hidden" name="semester_id" class="semesteridvalshow">
                                        <tbody>

                                            @php
                                            if (isset($student_id)) {
                                                $fee_package_list_formodal=DB::table('student_semester_fee')->where('student_id',$student_id)->orderby('semester_id','ASC')->orderby('installment_no','ASC')->get();
                                            }
                                            @endphp
                                            @forelse ($fee_package_list_formodal as $data)
                                            <tr>
                                                <td class="t-Report-cell" align="center" headers="CHECK$01">
                                                    <input type="checkbox" name="record2" value="1"
                                                        class="u-TF-item u-TF-item--checkbox row-selector"
                                                        id="f01_0001" autocomplete="off" style="margin-left: -45px;">
                                                </td>
                                                <td class="t-Report-cell" headers="SEMESTER_ID">
                                                    <select name="f04" class="u-TF-item u-TF-item--select "
                                                        id="f04_0001" autocomplete="off">
                                                        @foreach ($std_semester_list as $item)
                                                        <option value="{{ $item->semester_id }}" @if ($data->semester_id == $item->semester_id) selected @endif>&nbsp;{{ $item->semester_name }}</option>
                                                        @endforeach
                                                    </select>
                                                </td>
                                                <td class="t-Report-cell" align="center" headers="INSTALLMENT_NO">
                                                    <input type="text" name="f05" size="2"
                                                        maxlength="2000" value="{{ $data->installment_no }}"
                                                        class="u-TF-item u-TF-item--text " style="text-align:center;"
                                                        id="f05_0001" autocomplete="off">
                                                </td>
                                                <td class="t-Report-cell" headers="DETAIL_ACCOUNT_ID">
                                                    @php
                                                        $detail_account_list=DB::table('detail_chart_of_accounts')->where('account_status','Active')->get();
                                                    @endphp
                                                    <select name="f06" class="u-TF-item u-TF-item--select "
                                                        id="f06_0001" autocomplete="off">
                                                        @foreach ($detail_account_list as $item)
                                                        <option value="{{ $item->detail_account_id }}" @if ($item->detail_account_id == $data->detail_account_id) selected @endif>&nbsp;{{ $item->detail_account_title }}</option>
                                                        @endforeach
                                                    </select>
                                                </td>
                                                <td class="t-Report-cell" headers="FOR_MONTH">
                                                    <input type="date" name="" id="" value="{{ date('Y-m-d',strtotime($data->month)) }}"
                                                        style="width: 219px;">
                                                </td>
                                                <td class="t-Report-cell" align="left" headers="AMOUNT">
                                                    <input type="text" name="f07" size="8"
                                                        maxlength="2000" value="{{ $data->amount }}"
                                                        class="u-TF-item u-TF-item--text " style="text-align:right;"
                                                        id="f07_0001" autocomplete="off">
                                                </td>
                                            </tr>
                                            @empty

                                            @endforelse --}}
                                            <input type="hidden" name="student_id"
                                                value="{{ isset($student_id) ? $student_id : '' }}">

                                            <table class="t-Report-report tablefeepkg tableeditpkg" style="width: 100%;">
                                                <thead>
                                                    <tr>
                                                        <th abbr="Select Row" style="background:#f8f9fa;color:black;"
                                                            class="t-Report-colHead" align="center" id="CHECK$01">
                                                            <input type="checkbox" id="selectAllfeepkg"
                                                                name="selectAllfeepkg" value="1" autocomplete="off">
                                                        </th>
                                                        <th style="background:#f8f9fa;color:black;"
                                                            class="t-Report-colHead" align="left" id="SEMESTER_ID">
                                                            Semester</th>
                                                        <th style="background:#f8f9fa;color:black;text-align: center;"
                                                            class="t-Report-colHead" align="center" id="INSTALLMENT_NO">
                                                            Sno
                                                        </th>
                                                        <th style="background:#f8f9fa;color:black;"
                                                            class="t-Report-colHead" align="left"
                                                            id="DETAIL_ACCOUNT_ID">Detail Account</th>
                                                        <th style="background:#f8f9fa;color:black;"
                                                            class="t-Report-colHead" align="left" id="FOR_MONTH">Date
                                                        </th>
                                                        <th style="background:#f8f9fa;color:black;text-align: end;"
                                                            class="t-Report-colHead" align="right" id="AMOUNT">Amount
                                                        </th>
                                                    </tr>
                                                </thead>
                                                <tbody class="editpkgtbody">

                                                    @php
                                                        if (isset($student_id)) {
                                                            // $fee_package_list_formodal = DB::table('student_semester_fee')
                                                            //     ->where('student_id', $student_id)
                                                            //     ->orderby('semester_id', 'ASC')
                                                            //     ->orderby('installment_no', 'ASC')
                                                            //     ->get();
                                                            $fee_package_list_formodal = DB::select(
                                                                'SELECT ROWIDTOCHAR(ROWID) AS ROW_ID, "STUDENT_SEMESTER_FEE".*
                                                        FROM "STUDENT_SEMESTER_FEE"
                                                        WHERE "STUDENT_ID" = :student_id
                                                        ORDER BY "SEMESTER_ID" ASC, "INSTALLMENT_NO" ASC',
                                                                ['student_id' => $student_id],
                                                            );
                                                        } else {
                                                            $fee_package_list_formodal = [];
                                                        }
                                                        $editpkgtotal = 0;
                                                    @endphp
                                                    @forelse ($fee_package_list_formodal as $data)
                                                        <tr sno="{{ $data->installment_no }}"
                                                            last_semester_id="{{ $data->semester_id }}"
                                                            id="tr_{{ $data->row_id }}">
                                                            <td class="t-Report-cell" align="center" headers="CHECK$01">
                                                                <input type="checkbox" name="record2" value="1"
                                                                    class="u-TF-item u-TF-item--checkbox row-selector"
                                                                    id="f01_0001" autocomplete="off"
                                                                    style="margin-left: -31px;"
                                                                    data-id="{{ $data->row_id }}">
                                                            </td>
                                                            <td class="t-Report-cell" headers="SEMESTER_ID">
                                                                <select name="semester_id[]"
                                                                    class="u-TF-item u-TF-item--select " id="f04_0001"
                                                                    autocomplete="off">
                                                                    @foreach ($std_semester_list as $item)
                                                                        <option value="{{ $item->semester_id }}"
                                                                            @if ($data->semester_id == $item->semester_id) selected @endif>
                                                                            &nbsp;{{ $item->semester_name }}</option>
                                                                    @endforeach
                                                                </select>
                                                            </td>
                                                            <td class="t-Report-cell" align="center"
                                                                headers="INSTALLMENT_NO">
                                                                <input type="text" name="installment_no[]"
                                                                    size="2" maxlength="2000"
                                                                    value="{{ $data->installment_no }}"
                                                                    class="u-TF-item u-TF-item--text "
                                                                    style="text-align:center;" id="f05_0001"
                                                                    autocomplete="off">
                                                            </td>
                                                            <td class="t-Report-cell" headers="DETAIL_ACCOUNT_ID">
                                                                @php
                                                                    // $detail_account_list = DB::table('detail_chart_of_accounts')
                                                                    //     ->where('account_status', 'Active')
                                                                    //     ->get();
                                                                    $detail_account_list = DB::select("select detail_account_title,detail_account_id
                                                                    from detail_chart_of_accounts
                                                                    where detail_account_id in (Select detail_account_id from accounts_accessible_in_fee)
                                                                    order by detail_account_title");
                                                                @endphp
                                                                <select name="detail_account_id[]"
                                                                    class="u-TF-item u-TF-item--select " id="f06_0001"
                                                                    autocomplete="off">
                                                                    @foreach ($detail_account_list as $item)
                                                                        <option value="{{ $item->detail_account_id }}"
                                                                            @if ($item->detail_account_id == $data->detail_account_id) selected @endif>
                                                                            &nbsp;{{ $item->detail_account_title }}
                                                                        </option>
                                                                    @endforeach
                                                                </select>
                                                            </td>
                                                            <td class="t-Report-cell" headers="FOR_MONTH">
                                                                <input type="date" name="month[]" id=""
                                                                    value="{{ date('Y-m-d', strtotime($data->month)) }}"
                                                                    style="width: 219px;">
                                                            </td>
                                                            <td class="t-Report-cell" align="right" headers="AMOUNT">
                                                                <input type="text" name="amount[]" size="8"
                                                                    maxlength="2000" value="{{ $data->amount }}"
                                                                    class="u-TF-item u-TF-item--text editpkgamount"
                                                                    style="text-align:right;" id="f07_0001"
                                                                    autocomplete="off">

                                                                <input type="hidden" name="entry_date[]"
                                                                    value="{{ $data->entry_date }}">
                                                                <input type="hidden" name="entry_user[]"
                                                                    value="{{ $data->entry_user }}">
                                                            </td>
                                                            @php
                                                                $editpkgtotal += $data->amount;
                                                            @endphp
                                                        </tr>
                                                    @empty
                                                    @endforelse

                                                </tbody>

                                                <tbody>
                                                    <tr>
                                                        <td class="t-Report-cell" align="center" headers="CHECK$01"
                                                            style="font-weight: 400;">
                                                            <b>Total</b>
                                                        </td>
                                                        <td class="t-Report-cell" headers="TRANSACTION_ID"><b>&nbsp;</b>
                                                        </td>
                                                        <td class="t-Report-cell" headers="SEMESTER_ID"><b>&nbsp;</b></td>
                                                        <td class="t-Report-cell" align="center"
                                                            headers="INSTALLMENT_NO">
                                                            <b>&nbsp;</b>
                                                        </td>
                                                        <td class="t-Report-cell" headers="DETAIL_ACCOUNT_ID">
                                                            <b>&nbsp;</b>
                                                        </td>
                                                        <td class="t-Report-cell" align="right" headers="AMOUNT"
                                                            style="font-weight: 400;"><b
                                                                class="editpkgtotal">{{ $editpkgtotal }}</b></td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </form>
                                    </div>
                                </div>
                            </div>

                            <table role="presentation" cellspacing="0" class="adddeleterowtable" cellpadding="0"
                                border="0" width="100%" style="margin-top: 9px;">
                                <tbody>
                                    <tr>
                                        <td align="left">
                                            <button
                                                class="t-Button t-Button--icon t-Button--iconLeft t-Button--noUI t-Button--hot closebtn"
                                                type="button" id="B86153036916416235" data-dismiss="modal">
                                                <span class="t-Icon t-Icon--left fa fa-undo" aria-hidden="true"
                                                    style="margin-right: 0.4rem;"></span>
                                                <span class="t-Button-label">Exit</span>
                                            </button>
                                        </td>
                                        <td align="right">
                                            <button
                                                class="t-Button t-Button--icon t-Button--iconLeft t-Button--noUI t-Button--danger t-Button--hot delete-rowfeepkg"
                                                type="button"
                                                data-url="{{ url('studentcenter/accounts/fee/fee-package/DeleteAll') }}">
                                                <span class="t-Button-label"><span
                                                        style="font-size: 11px;font-weight: bolder;">&#9587;</span>&nbsp;
                                                    Delete</span>
                                            </button>
                                            <button
                                                class="t-Button t-Button--icon t-Button--iconLeft t-Button--noUI t-Button--hot"
                                                type="button" id="editpkgmodalsumbitbtn"><span
                                                    class="t-Icon t-Icon--left fa fa-save" aria-hidden="true"></span>
                                                <span class="t-Button-label">Apply Changes</span>
                                            </button>
                                            <button
                                                class="t-Button t-Button--icon t-Button--iconLeft t-Button--noUI t-Button--hot add-rowfeepkg"
                                                type="button" id="B86152265137416234">
                                                <span class="t-Icon t-Icon--left fa fa-plus-square"
                                                    aria-hidden="true"></span>
                                                <span class="t-Button-label">Add Row</span>
                                            </button>
                                            <a href="{{ url('studentcenter/accounts/fee/refresh/from/batch' . '/' . encrypt($student_id)) }}"
                                                class="t-Button t-Button--icon t-Button--iconLeft t-Button--noUI t-Button--hot">
                                                <span class="t-Icon t-Icon--left fa fa-plus-square"
                                                    aria-hidden="true"></span>
                                                <span class="t-Button-label">Refresh From Batch</span>
                                                </button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>

                        </div>
                    </div>
                </div>
            </div>
        </div>

    @endif

@endsection


@section('script')
    <script src="{{ asset('public/assets/node_modules/wizard/jquery.steps.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/wizard/jquery.validate.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/sweetalert2/dist/sweetalert2.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/dropify/dist/js/dropify.min.js') }}"></script>

    <script src="{{ asset('public/assets/node_modules/inputmask/dist/min/jquery.inputmask.bundle.min.js') }}"></script>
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
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $(".international-inputmask").inputmask("+9(999)999-9999"),

                // Basic
                $('.dropify').dropify();

            //Disable previous days
            var dtToday = new Date();
            var month = dtToday.getMonth() + 1;
            var day = dtToday.getDate();
            var year = dtToday.getFullYear();
            if (month < 10)
                month = '0' + month.toString();
            if (day < 10)
                day = '0' + day.toString();

            var maxDate = year + '-' + month + '-' + day;

            //alert(maxDate);
            $('#startDate').attr('min', maxDate);
            $('#endDate').attr('min', maxDate);
        });

        var form = $(".validation-wizard").show();

        $(".validation-wizard").steps({
            headerTag: "h6",
            bodyTag: "section",
            transitionEffect: "fade",
            titleTemplate: '<span class="step">#index#</span> #title#',
            labels: {
                finish: "Submit"
            },

            onStepChanging: function(event, currentIndex, newIndex) {
                return currentIndex > newIndex || !(3 === newIndex && Number($("#age-2").val()) < 18) && (
                    currentIndex < newIndex && (form.find(".body:eq(" + newIndex + ") label.error")
                        .remove(), form.find(".body:eq(" + newIndex + ") .error").removeClass("error")),
                    form
                    .validate().settings.ignore = ":disabled,:hidden", form.valid())
            },

            onFinishing: function(event, currentIndex) {
                return form.validate().settings.ignore = ":disabled", form.valid()
            },

            onFinished: function(event, currentIndex) {
                //Swal.fire("Form Submitted!", "Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed lorem erat eleifend ex semper, lobortis purus sed.");
                $("#empForm").submit();
            }
        }), $(".validation-wizard").validate({
            ignore: "input[type=hidden]",
            errorClass: "text-danger",
            successClass: "text-success",
            highlight: function(element, errorClass) {
                $(element).removeClass(errorClass)
            },

            unhighlight: function(element, errorClass) {
                $(element).removeClass(errorClass)
            },

            errorPlacement: function(error, element) {
                error.insertAfter(element)
            },
            rules: {
                email: {
                    email: !0
                }
            }
        })

        $("#searchBtn").click(function() {
            var searchInput = $("#search").val();
            if (searchInput.length > 2) {
                $("#searchEmpForm").submit();
            } else {
                $("#searchError").html('Type minimum 3 characters.');
            }
        });
    </script>

    <script>
        $(document).ready(function() {

            $(".add-row").click(function() {
                var student_id = $('.get_search_std_id').val();
                $.ajax({
                    url: "{{ route('append-row-forextrafeepkg') }}",
                    type: "POST",
                    data: {
                        student_id: student_id,
                    },
                    success: function(data) {
                        $(".tablestudentextrahostelfee tbody").find("tr:last").before(data
                            .extrafee_append_row);
                    }
                })
            });

            // Find and remove selected table rows
            $(".delete-row").click(function() {
                // Trial
                var allVals = [];
                $(".tablestudentextrahostelfee tbody").find('input[name="record"]').each(function() {
                    if ($(this).is(":checked")) {
                        allVals.push($(this).attr('data-id'));
                    }
                });

                if (allVals.length <= 0) {
                    alert("Please select row.");
                } else {
                    var check = confirm("Are you sure you want to delete this row?");
                    if (check == true) {

                        var join_selected_values = allVals.join(",");
                        var student_id = $('#search_student').val();
                        $.ajax({
                            url: $(this).data('url'),
                            type: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            data: {
                                'ids': join_selected_values,
                                'student_id': student_id
                            },
                            success: function(data) {
                                if (data['success']) {
                                    $(".tablestudentextrahostelfee tbody").find(
                                        'input[name="record"]').each(function() {
                                        if ($(this).is(":checked")) {
                                            $(this).parents("tr").remove();
                                        }
                                    });
                                    var url =
                                        "{{ url('/studentcenter/accounts/fee') }}?search_student={{ $student_id }}&submitbtn=submitbtn&extra_fee_pkg_tab=1";
                                    window.location.href = url;

                                } else if (data['error']) {
                                    alert(data['error']);
                                } else {
                                    alert('Whoops Something went wrong!!');
                                }
                            },
                            error: function(data) {
                                alert(data.responseText);
                            }
                        });

                        $.each(allVals, function(index, value) {
                            $('.tablestudentextrahostelfee tbody').filter("[data-row-id='" + value +
                                "']").remove();
                        });
                    }
                }
            });
        });

        $(':checkbox[name=selectAll]').click(function() {
            $(':checkbox[name=record]').prop('checked', this.checked);
        });

        //Student Fee Package Edit Package
        $(document).ready(function() {
            $("#extrafeepkgmodalsumbitbtn").click(function() {
                $("#extrafeepkgmodalsumbitform").submit();
            });
            $(".add-rowfeepkg").click(function() {
                last_serial = $('.tablefeepkg .editpkgtbody tr').last().attr('sno');
                var student_id = $('.get_search_std_id').val();
                selected_semester_id = $('.getsemesterfeeforeditpkg').val();
                if (selected_semester_id.length === 0) {
                    selected_semester_id = $('.tablefeepkg .editpkgtbody tr').last().attr(
                        'last_semester_id');
                }
                $.ajax({
                    url: "{{ route('append-row-foreditpkg') }}",
                    type: "POST",
                    data: {
                        selected_semester_id: selected_semester_id,
                        student_id: student_id,
                        last_serial: last_serial,
                    },
                    success: function(data) {
                        $('.tablefeepkg .editpkgtbody').append(data.editpkg_append_row);
                    }
                })
            });

            // Find and remove selected table rows
            $(".delete-rowfeepkg").click(function() {

                // Trial
                var allVals = [];
                $(".tablefeepkg .editpkgtbody").find('input[name="record2"]').each(function() {

                    if ($(this).is(":checked")) {
                        allVals.push($(this).attr('data-id'));
                    }
                });

                if (allVals.length <= 0) {
                    alert("Please select row.");
                } else {
                    var check = confirm("Are you sure you want to delete this row?");
                    if (check == true) {
                        var join_selected_values = allVals.join(",");
                        var student_id = $('#search_student').val();
                        $.ajax({
                            url: $(this).data('url'),
                            type: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            data: {
                                'ids': join_selected_values,
                                'student_id': student_id
                            },
                            success: function(data) {
                                if (data['success']) {
                                    $(".tablefeepkg .editpkgtbody").find(
                                        'input[name="record2"]').each(function() {
                                        if ($(this).is(":checked")) {
                                            $(this).parents("tr").remove();
                                        }
                                    });
                                    var url =
                                        "{{ url('/studentcenter/accounts/fee') }}?search_student={{ $student_id }}&submitbtn=submitbtn&fee_package_tab=1";
                                    window.location.href = url;

                                } else if (data['error']) {
                                    alert(data['error']);
                                } else {
                                    alert('Whoops Something went wrong!!');
                                }
                            },
                            error: function(data) {
                                alert(data.responseText);
                            }
                        });

                        $.each(allVals, function(index, value) {
                            $('.tablefeepkg .editpkgtbody').filter("[data-row-id2='" + value + "']")
                                .remove();
                        });
                    }
                }

                // TRIAL
                // $(".tablefeepkg .editpkgtbody").find('input[name="record2"]').each(function() {
                //     if ($(this).is(":checked")) {
                //         $(this).parents("tr").remove();
                //     }
                // });

            });
        });

        $(':checkbox[name=selectAllfeepkg]').click(function() {
            $('checkbox[record2]').prop('checked', this.checked);
        });
    </script>

    <script>
        $('#curr_balance_tab').show();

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

    {{-- Edit Package START  --}}
    <script type="text/javascript">
        $("#editpkgmodalsumbitbtn").click(function() {
            $("#editpkgmodalsumbitform").submit();
        });

        // Get Semester Fee By Semester id Modal
        $('.getsemesterfeeforeditpkg').on('change', function(e) {
            var semester_id = $(this).val();
            var student_id = $('.get_search_std_id').val();
            // $('.semesteridvalshow').val(semester_id);
            // alert(status);
            $.ajax({
                url: "{{ route('get-semester-fee-by-semesterid-foreditpkg') }}",
                type: "POST",
                data: {
                    semester_id: semester_id,
                    student_id: student_id,
                },
                success: function(data) {
                    //                     $('.tableeditpkg .editpkgtbody').empty();
                    //                     if (data.semesterfee_list == 0) {} else {
                    //                         $('.tableeditpkg .editpkgtbody').html(data.semesterfee_list);
                    //                         $('.editpkgtotal').text(data.total);
                    $('.tableeditpkg tbody').empty();
                    if (data.substatus_list == 0) {

                    } else {
                        var add = '';
                        $.each(data.semesterfee_list, function(index, substatus) {
                            add += '<tr>';
                            add +=
                                '<td class="t-Report-cell" align="center" headers="CHECK$01">';
                            add +=
                                '<input type="checkbox" name="record2" value="1" class="u-TF-item u-TF-item--checkbox row-selector" id="f01_0001" autocomplete="off" style="margin-left: -23px;">';
                            add += '</td>';
                            add +=
                                '<td class="t-Report-cell" align="center" headers="INSTALLMENT_NO" style="text-align: left;">' +
                                substatus.status + '</td>';
                            add +=
                                ' <td class="t-Report-cell" align="center" headers="INSTALLMENT_NO" style="text-align: left;">';
                            add +=
                                ' <input type="text" name="sub_status[]" class="u-TF-item u-TF-item--text" style="width: 543px;" id="sub_status" autocomplete="off" value="' +
                                substatus.sub_status + '" >';
                            add += '</td>';
                            add += '</tr>';
                        })
                        $('.tableeditpkg tbody').append(add);
                    }
                }
            })
        });
    </script>
    {{-- Edit Package END  --}}

    @if (isset($_GET['fee_package_tab']))
        <script>
            $(document).ready(function() {

                $('.tablinks').removeClass('active2');
                $('.feepackage_tab_class').addClass('active');
                $('#fee_pkg_tab').css("display", "block");
                $('#curr_balance_tab').css("display", "none");

            });
        </script>
    @endif

    @if (isset($_GET['extra_fee_pkg_tab']))
        <script>
            $(document).ready(function() {

                $('.tablinks').removeClass('active2');
                $('.extrafeepackage_tab_class').addClass('active');
                $('#extra_fee_pkg_tab').css("display", "block");
                $('#curr_balance_tab').css("display", "none");

            });
        </script>
    @endif

    <script>
        $(document).on("keydown keyup", ".extra_fee_pkg_dr_onchange", function() {
            calculateSum_dr_forextrafeepkg();
        });

        function calculateSum_dr_forextrafeepkg() {
            var sum = 0;
            //iterate through each textboxes and add the values
            $(".extra_fee_pkg_dr_onchange").each(function() {
                //add only if the value is number
                if (!isNaN(this.value) && this.value.length != 0) {
                    sum += parseFloat(this.value);
                    $(this).css("background-color", "#FEFFB0");
                } else if (this.value.length != 0) {
                    $(this).css("background-color", "red");
                }
            });

            $(".extra_fee_pkg_total_dr_onchange").text(sum);
        }

        $(document).on("keydown keyup", ".extra_fee_pkg_cr_onchange", function() {
            calculateSum_cr_forextrafeepkg();
        });

        function calculateSum_cr_forextrafeepkg() {
            var sum = 0;
            //iterate through each textboxes and add the values
            $(".extra_fee_pkg_cr_onchange").each(function() {
                //add only if the value is number
                if (!isNaN(this.value) && this.value.length != 0) {
                    sum += parseFloat(this.value);
                    $(this).css("background-color", "#FEFFB0");
                } else if (this.value.length != 0) {
                    $(this).css("background-color", "red");
                }
            });

            $(".extra_fee_pkg_total_cr_onchange").text(sum);
        }

        $(document).on("keydown keyup", ".editpkgamount", function() {
            calculateSum_editpkgamount();
        });

        function calculateSum_editpkgamount() {
            var sum = 0;
            //iterate through each textboxes and add the values
            $(".editpkgamount").each(function() {
                //add only if the value is number
                if (!isNaN(this.value) && this.value.length != 0) {
                    sum += parseFloat(this.value);
                    $(this).css("background-color", "#FEFFB0");
                } else if (this.value.length != 0) {
                    $(this).css("background-color", "red");
                }
            });
            $(".editpkgtotal").text(sum);
        }
    </script>
@endsection
