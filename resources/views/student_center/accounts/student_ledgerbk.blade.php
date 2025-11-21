@extends('layout.main')
@section('title', 'Student Ledger')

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
            font-size: 0.8px;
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
            line-height: 4.5;
        }

        /* Style the buttons inside the tab */
        .tab button {
            background-color: inherit;
            float: left;
            border: none;
            outline: none;
            cursor: pointer;
            padding: 3px 13px;
            transition: 0.3s;
            font-size: 12px;
        }

        /* Change background color of buttons on hover */
        .tab button:hover {
            color: white;
            background-color: #fb9678;
        }

        /* Create an active/current tablink class */
        .tab button.active {
            border-bottom: 2px solid white;
            background-color: #fb9678;
            color: white;
            box-shadow: 0 0 0 1px #0076df inset;
        }

        .tab button.active2 {
            border: none;
            border-bottom: 2px solid white;
            background-color: #fb9678;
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
            /*display: none;*/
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
                <h4 class="text-themecolor" style="color: darkgreen;" ><b>Student Ledger</b></h4>
            </div>
            <div class="col-md-7 align-self-center text-right">
                <div class="d-flex justify-content-end align-items-center">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item active">Student Ledger</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            @if (session()->has('status'))
                <div class="alert alert-success">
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
    <br>
    <div class="row">

        <div class="col-12">
            <div class="card">
                <div class="card-body" style="background: white;">
                    <h4 class="text-themecolor heading-blue">Student Ledger</h4>
                    <span style="text-align: justify;color: maroon;margin-top: -5px;">This page is used to view and print
                        student ledgers.</span>
                    {{-- Student Info Form --}}
                    <form action="{{ route('student-ledger-account') }}" method="GET" style="margin-top: 15px;">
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
                        <button class="tablinks active2" onclick="openCity(event, 'combine_balance_tab')">Combine
                            Balance</button>
                        <button class="tablinks" onclick="openCity(event, 'fee_ledger_tab')">Fee Ledger</button>
                        <button class="tablinks" onclick="openCity(event, 'hostel_ledger_tab')">Hostel Ledger</button>
                        <button class="tablinks" onclick="openCity(event, 'transport_ledger_tab')">Transport Ledger</button>
                        <button class="tablinks" onclick="openCity(event, 'tax_info_tab')">Tax Info</button>
                        <button class="tablinks" onclick="openCity(event, 'deposit_info_tab')">Deposit Info</button>
                    </div>

                    <div id="combine_balance_tab" class="tabcontent">
                        <div class="t-Region t-Region--hiddenOverflow a-Tabs-panel apex-rds-before apex-rds-element-selected"
                            id="R236401000676533575" role="tabpanel" aria-labelledby="R236401000676533575_tab"
                            aria-live="polite" aria-hidden="false" style="">
                            <div class="t-Region-header">
                                <div class="t-Region-headerItems t-Region-headerItems--title">
                                    <h2 class="t-Region-title" id="R236401000676533575_heading">Combine Balance</h2>
                                </div>
                            </div>
                            <div class="t-Region-bodyWrap">
                                <div class="t-Region-body">
                                    <div id="report_236401000676533575_catch">
                                        <div class="t-Report t-Report--stretch t-Report--staticRowColors t-Report--rowHighlight"
                                            id="report_R236401000676533575" data-region-id="R236401000676533575">
                                            <div class="t-Report-wrap">
                                                <div class="t-Report-tableWrap">
                                                    <table class="t-Report-report" aria-label="Combine Balance">
                                                        <thead>
                                                            <tr>
                                                                <th style="background:#f8f9fa;color:black;"
                                                                    class="t-Report-colHead" align="left"
                                                                    id="DESCRIPTION">
                                                                    Description</th>
                                                                <th style="background:#f8f9fa;color:black;"
                                                                    class="t-Report-colHead" align="left"
                                                                    id="BALANCE">
                                                                    Balance</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                        @php
                                                        $total_balance=0;
                                                        @endphp
                                                            @foreach($comine_balance as $comine_balances)
                                                            <tr>
                                                                <td class="t-Report-cell"
                                                                    style="font-weight: 600;">{{$comine_balances->description}}
                                                                </td>
                                                                <td class="t-Report-cell"
                                                                    style="font-weight: 600;">{{number_format($comine_balances->balance)}}
                                                                    @php
                                                            $total_balance += $comine_balances->balance;
                                                                    @endphp
                                                                </td>
                                                            </tr>
                                                            @endforeach
                                                                <tr>
                                                                    <td style="font-weight: 600;" class="t-Report-cell" align="left">Total</td>
                                                                <td class="t-Report-cell" align="left"
                                                                    headers="BALANCE" style="font-weight: 600;">
                                                                    <b>{{ number_format($total_balance) }}</b>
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
                                    <h2 class="t-Region-title" id="R224100238082149529_heading">Fee Ledger</h2>
                                </div>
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
                                                        <tbody>
                                                            {{-- {{ var_dump($student_id) }} --}}
                                                            @php
                                                                if (isset($student_id)) {
                                                                    $fee_ledger_list = DB::select("select transaction_Date,transaction_id,voucher_type,narration,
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
                                                                        from student_ledger a
                                                                        where student_id='$student_id' and offer_Type is null
                                                                        and '$student_id' is not null
                                                                        order by transaction_Date,semester_id,transaction_id,detail_account_id,narration,offer_type,dr,cr");

                                                                        $students_installment_v_list = DB::select("select * from students_installment_v where student_id='" . $student_id . "' order by transaction_date,semester_id,transaction_id,detail_account_id");

                                                                        $course_data_list = DB::select("select * from student_course_registeration where student_id='" . $student_id . "' order by trans_date,semester_id,transaction_id,detail_account_id");

                                                                    //Trial
                                                                    // ,'transaction_date' this error
                                                                    // $fee_ledger_list=DB::table('student_ledger')->where('student_id',$student_id)
                                                                    //                 ->select('student_id','transaction_id','detail_account_id','dr','cr','narration','voucher_type','offer_type')
                                                                    //                 ->get();

                                                                    //  $fee_ledger_list = DB::select("select transaction_id,voucher_type,narration,
                                                                    //     offer_type,
                                                                    //     semester_id,
                                                                    //     (select semester_name from semesters where semester_id=a.semester_id)
                                                                    //     as class,
                                                                    //     detail_account_id,
                                                                    //     (select detail_account_title from detail_chart_of_accounts
                                                                    //     where detail_account_id=a.detail_account_id) as account,
                                                                    //     dr,
                                                                    //     cr,
                                                                    //     sum(nvl(dr,0)-nvl(cr,0)) over (order by
                                                                    //     semester_id,transaction_id,detail_account_id,narration,offer_type,dr,cr) as balance
                                                                    //     from student_ledger a
                                                                    //     where student_id='$student_id'
                                                                    //     and '$student_id' is not null
                                                                    //     order by semester_id,transaction_id,detail_account_id,narration,offer_type,dr,cr");
                                                                    //Trial
                                                                } else {
                                                                    $fee_ledger_list = [];
                                                                    $course_data_list = [];
                                                                    $students_installment_v_list = [];
                                                                }
                                                                $dr_total = 0;
                                                                $cr_total = 0;
                                                                $balance_total=0;
                                                                $std_balance=0;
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
                                                                            // $balance_total=$item->balance;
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
                                                            $balance_total=$dr_total-$cr_total;
                                                        @endphp
                                                            @foreach ($students_installment_v_list as $key => $val)
                                    <tr>
                                        <td class="t-Report-cell">{{ date('d-M-Y', strtotime($val->transaction_date)) }}</td>
                                        <td class="t-Report-cell">{{ isset($val->transaction_id) ? $val->transaction_id : '-' }}</td>
                                        <td class="t-Report-cell">{{ isset($val->class) ? $val->class : '-' }}</td>
                                        <td class="t-Report-cell">{{ isset($val->offer_type) ? $val->offer_type : '-' }}</td>
                                        <td class="t-Report-cell">
                                            @php
                                            if (isset($val->detail_account_id)) {
                                                $detail_account_get=DB::table('detail_chart_of_accounts')->where('detail_account_id',$val->detail_account_id)->first();
                                                $detail_account_title=$detail_account_get->detail_account_title;
                                            } else {
                                                $detail_account_title="";
                                            }
                                            @endphp
                                            {{ $detail_account_title }}
                                        </td>
                                        <td class="t-Report-cell">{{ isset($val->narration) ? $val->narration : '-' }}</td>
                                        <td class="t-Report-cell" align="right">{{ isset($val->dr) ? $val->dr : '-' }}</td>
                                        <td class="t-Report-cell" align="right">{{ isset($val->cr) ? $val->cr : '-' }}</td>
                                        @php
                                            $dr_total+=$val->dr;
                                            $cr_total+=$val->cr;
                                            $balance_total-=$val->cr;
                                        @endphp
                                        <td class="t-Report-cell" align="right">{{ isset($balance_total) ? $balance_total : '-' }}</td>
                                    </tr>
                                    @endforeach

                                                            @if ($course_data_list != null)
                                                            <tr style="color: #ffffff;font-weight: 500;background: #4f5467;">
                                                                <td colspan="9">Courses Fee Ledger</td>
                                                            </tr>
                                                            @endif

                                                            @forelse ($course_data_list as $val)
                                                            <tr>
                                                                <td class="t-Report-cell">{{ date('d-M-Y', strtotime($val->trans_date)) }}</td>
                                                                <td class="t-Report-cell">{{ isset($val->transaction_id) ? $val->transaction_id : '-' }}</td>
                                                                <td class="t-Report-cell">
                                                                    @php
                                                                    if (isset($val->semester_id)) {
                                                                        $semester_name_get=DB::table('semesters')->where('semester_id',$val->semester_id)->first();
                                                                        $semester_name=$semester_name_get->semester_name;
                                                                    } else {
                                                                        $semester_name="";
                                                                    }
                                                                    @endphp
                                                                    {{ $semester_name }}
                                                                </td>
                                                                <td class="t-Report-cell">
                                                                    @php
                                                                    if (isset($val->offer_id)) {
                                                                        $offer_name_get=DB::table('course_offering')->where('offer_id',$val->offer_id)->first();
                                                                        $offer_type=$offer_name_get->offer_type;
                                                                    } else {
                                                                        $offer_type="";
                                                                    }
                                                                    @endphp
                                                                    {{ $offer_type }}

                                                                </td>
                                                                <td class="t-Report-cell">

                                                                @php
                                                                    if (isset($val->detail_account_id)) {
                                                                        $detail_account_get=DB::table('detail_chart_of_accounts')->where('detail_account_id',$val->detail_account_id)->first();
                                                                        $detail_account_title=$detail_account_get->detail_account_title;
                                                                    } else {
                                                                        $detail_account_title="";
                                                                    }
                                                                    @endphp
                                                                    {{ $detail_account_title }}
                                                                </td>
                                                                <td class="t-Report-cell">
                                                                    @php
                                                                    if (isset($val->offer_no)) {
                                                                        $get_course_id=DB::table('course_offering_detail')->where('offer_no',$val->offer_no)->first();
                                                                        $course_id=$get_course_id->course_id;
                                                                        if (isset($course_id)) {
                                                                            $get_course_title=DB::table('courses')->where('course_id',$course_id)->first();
                                                                            $course_title=$get_course_title->course_title;
                                                                        } else {
                                                                            $course_title="";
                                                                        }

                                                                    } else {
                                                                        $course_id="";
                                                                    }
                                                                    @endphp
                                                                    {{ $course_title }}
                                                                </td>

                                                                <td class="t-Report-cell" align="right">{{ isset($val->amount) ? $val->amount : '-' }}</td>
                                                                <td class="t-Report-cell" align="right"></td>
                                                                @php
                                                                    $dr_total+=$val->amount;
                                                                    $balance_total+=$val->amount;
                                                                @endphp
                                                                <td class="t-Report-cell" align="right">{{ $balance_total }}</td>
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
                                                        </tbody>
                                                    </table>
                                                    <div
                                                        style="display:flex; justify-content:flex-end; width:100%; padding:0;">
                                                        <!-- modal -->
                                                        {{-- <button type="button" class="modalbtnstyle">
                                                            <i class="fa fa-print"></i> Print Fee Ledger
                                                        </button> --}}
                                                        @if (isset($student_id))
                                                        <a href="{{ url('studentcenter/accounts/ledger/fee-ledger-pdf/' . encrypt($student_id)) }}" class="modalbtnstyle" target="_blank"><i class="fa fa-print"></i> Print Fee Ledger</a>
                                                        @endif

                                                        {{-- <button type="button" class="modalbtnstyle">
                                                            <i class="fa fa-print"></i> Print Fee Ledger With SD
                                                        </button> --}}
                                                        @if (isset($student_id))
                                                        <a href="{{ url('studentcenter/accounts/ledger/fee-ledger-pdf/sd/' . encrypt($student_id)) }}" class="modalbtnstyle" target="_blank"><i class="fa fa-print"></i> Print Fee Ledger With SD</a>
                                                        @endif
                                                        <br>
                                                        <br>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>

                    <div id="hostel_ledger_tab" class="tabcontent">
                        <div class="t-Region t-Region--hiddenOverflow a-Tabs-panel apex-rds-after apex-rds-element-selected"
                            id="R237340729468374278" role="tabpanel" aria-labelledby="R237340729468374278_tab"
                            aria-live="polite" aria-hidden="false" style="">
                            <div class="t-Region-header">
                                <div class="t-Region-headerItems t-Region-headerItems--title">
                                    <span class="t-Region-headerIcon"><span class="t-Icon "
                                            aria-hidden="true"></span></span>
                                    <h2 class="t-Region-title" id="R237340729468374278_heading">Hostel Ledger</h2>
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
                                                    <table class="t-Report-report" aria-label="Hostel Ledger">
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
                                                                    $fee_hostel_ledger_list = DB::select("select
                                                                    transaction_Date,transaction_id,voucher_type,narration,
                                                                    semester_id,
                                                                    (select semester_name from semesters where semester_id=a.semester_id) as class,
                                                                    detail_account_id,
                                                                    (select detail_account_title from detail_chart_of_accounts
                                                                    where detail_account_id=a.detail_account_id) as account,
                                                                    dr,
                                                                    cr,
                                                                    sum(nvl(dr,0)-nvl(cr,0)) over (order by transaction_date,
                                                                    semester_id,transaction_id,detail_account_id,narration,dr,cr) as balance
                                                                    from student_hostel_ledger a
                                                                    where student_id='$student_id'
                                                                    and '$student_id' is not null
                                                                    order by transaction_Date,semester_id,transaction_id,detail_account_id,narration,dr,cr");

                                                                } else {
                                                                    $fee_hostel_ledger_list = [];
                                                                }
                                                                $dr_hostel_total = 0;
                                                                $cr_hostel_total = 0;
                                                            @endphp

                                                            @forelse ($fee_hostel_ledger_list as $item)
                                                                <tr>
                                                                    <td class="t-Report-cell" headers="TRANSACTION_DATE">
                                                                        {{ date('d-M-y', strtotime($item->transaction_date)) }}
                                                                    </td>
                                                                    <td class="t-Report-cell" headers="TRANSACTION_ID">
                                                                        {{ $item->transaction_id }}</td>
                                                                    <td class="t-Report-cell" headers="VOUCHER_TYPE">
                                                                        {{ $item->voucher_type }}</td>
                                                                    <td class="t-Report-cell" headers="NARRATION">
                                                                        {{ $item->narration }}</td>
                                                                    <td class="t-Report-cell" headers="ACCOUNT">
                                                                        {{ $item->account }}
                                                                    </td>
                                                                    <td class="t-Report-cell" align="right"
                                                                        headers="DR">
                                                                        {{ number_format($item->dr) }}
                                                                        @php
                                                                            $dr_hostel_total += $item->dr;
                                                                            $cr_hostel_total += $item->cr;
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
                                                            <tr>
                                                                <td class="t-Report-cell" colspan="8">
                                                                    No data found.
                                                                </td>
                                                            </tr>
                                                            @endforelse
                                                            <tr>
                                                                <td class="t-Report-cell" style="font-weight: 600;">Total:
                                                                </td>
                                                                <td class="t-Report-cell"></td>
                                                                <td class="t-Report-cell"></td>
                                                                <td class="t-Report-cell"></td>
                                                                <td class="t-Report-cell"></td>
                                                                <td class="t-Report-cell"
                                                                    style="font-weight: 600;text-align: end;">
                                                                    {{ number_format($dr_hostel_total) }}</td>
                                                                <td class="t-Report-cell"
                                                                    style="font-weight: 600;text-align: end;">
                                                                    {{ number_format($cr_hostel_total) }}</td>
                                                                <td class="t-Report-cell"></td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                    <div
                                                        style="display:flex; justify-content:flex-end; width:100%; padding:0;">
                                                        <!-- modal -->
                                                        {{-- <button type="button" class="modalbtnstyle">
                                                            <i class="fa fa-print"></i> Print Hostel Ledger
                                                        </button> --}}
                                                        @if (isset($student_id) && $dr_hostel_total!=0 && $cr_hostel_total != 0)
                                                        <a href="{{ url('studentcenter/accounts/ledger/hostel/fee-ledger-pdf/' . encrypt($student_id)) }}" class="modalbtnstyle" target="_blank"><i class="fa fa-print"></i> Print Hostel Ledger</a>
                                                        @endif
                                                        {{-- <button type="button" class="modalbtnstyle">
                                                            <i class="fa fa-print"></i> Print Hostel Ledger With SD
                                                        </button> --}}
                                                        @if (isset($student_id) && $dr_hostel_total!=0 && $cr_hostel_total != 0)
                                                        <a href="{{ url('studentcenter/accounts/ledger/hostel/fee-ledger-pdf/sd/' . encrypt($student_id)) }}" class="modalbtnstyle" target="_blank"><i class="fa fa-print"></i> Print Hostel Ledger With SD</a>
                                                        @endif
                                                        <br>
                                                        <br>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div id="transport_ledger_tab" class="tabcontent">
                        <div class="t-Region t-Region--scrollBody a-Tabs-panel apex-rds-after apex-rds-element-selected"
                            id="R208707569005432481" role="tabpanel" aria-labelledby="R208707569005432481_tab"
                            aria-live="polite" aria-hidden="false" style="">
                            <div class="t-Region-header">
                                <div class="t-Region-headerItems t-Region-headerItems--title">
                                    <span class="t-Region-headerIcon"><span class="t-Icon "
                                            aria-hidden="true"></span></span>
                                    <h2 class="t-Region-title" id="R208707569005432481_heading">Transport Ledger</h2>
                                </div>
                            </div>
                            <div class="t-Region-bodyWrap">
                                <div class="t-Region-body">
                                    <div id="report_208707569005432481_catch">
                                        <div class="t-Report t-Report--stretch t-Report--staticRowColors t-Report--rowHighlight"
                                            id="report_R208707569005432481" data-region-id="R208707569005432481">
                                            <div class="t-Report-wrap">
                                                <div class="t-Report-tableWrap">
                                                    <table class="t-Report-report" aria-label="Transport Ledger">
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
                                                                $fee_transport_ledger_list = DB::select("select
                                                                transaction_Date,transaction_id,voucher_type,narration,
                                                                semester_id,
                                                                (select semester_name from semesters where semester_id=a.semester_id) as class,
                                                                detail_account_id,
                                                                (select detail_account_title from detail_chart_of_accounts
                                                                where detail_account_id=a.detail_account_id) as account,
                                                                dr,
                                                                cr,
                                                                sum(nvl(dr,0)-nvl(cr,0)) over (order by transaction_date,
                                                                semester_id,transaction_id,detail_account_id,narration,dr,cr) as balance
                                                                from student_transport_ledger a
                                                                where student_id='$student_id'
                                                                and '$student_id' is not null
                                                                order by transaction_Date,semester_id,transaction_id,detail_account_id,narration,dr,cr");

                                                            } else {
                                                                $fee_transport_ledger_list = [];
                                                            }
                                                            $dr_transport_total = 0;
                                                            $cr_transport_total = 0;
                                                        @endphp

                                                        @forelse ($fee_transport_ledger_list as $item)
                                                            <tr>
                                                                <td class="t-Report-cell" headers="TRANSACTION_DATE">
                                                                    {{ date('d-M-y', strtotime($item->transaction_date)) }}
                                                                </td>
                                                                <td class="t-Report-cell" headers="TRANSACTION_ID">
                                                                    {{ $item->transaction_id }}</td>
                                                                <td class="t-Report-cell" headers="VOUCHER_TYPE">
                                                                    {{ $item->voucher_type }}</td>
                                                                <td class="t-Report-cell" headers="NARRATION">
                                                                    {{ $item->narration }}</td>
                                                                <td class="t-Report-cell" headers="ACCOUNT">
                                                                    {{ $item->account }}
                                                                </td>
                                                                <td class="t-Report-cell" align="right"
                                                                    headers="DR">
                                                                    {{ number_format($item->dr) }}
                                                                    @php
                                                                        $dr_transport_total += $item->dr;
                                                                        $cr_transport_total += $item->cr;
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
                                                        <tr>
                                                            <td class="t-Report-cell" colspan="8">
                                                                No data found.
                                                            </td>
                                                        </tr>
                                                        @endforelse
                                                        <tr>
                                                            <td class="t-Report-cell" style="font-weight: 600;">Total:
                                                            </td>
                                                            <td class="t-Report-cell"></td>
                                                            <td class="t-Report-cell"></td>
                                                            <td class="t-Report-cell"></td>
                                                            <td class="t-Report-cell"></td>
                                                            <td class="t-Report-cell"
                                                                style="font-weight: 600;text-align: end;">
                                                                {{ number_format($dr_transport_total) }}</td>
                                                            <td class="t-Report-cell"
                                                                style="font-weight: 600;text-align: end;">
                                                                {{ number_format($cr_transport_total) }}</td>
                                                            <td class="t-Report-cell"></td>
                                                        </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    {{-- <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%"><tbody><tr><td align="right"><button class="t-Button t-Button--icon t-Button--iconLeft t-Button--link t-Button--hot" type="button" id="B85605215531389480"><span class="t-Icon t-Icon--left fa fa-table-edit" aria-hidden="true"></span><span class="t-Button-label">Edit Package</span><span class="t-Icon t-Icon--right fa fa-table-edit" aria-hidden="true"></span></button></td></tr></tbody></table> --}}
                                    <div style="display:flex; justify-content:flex-end; width:100%; padding:0;">
                                        <!-- modal -->
                                        {{-- <button type="button" class="modalbtnstyle">
                                            <i class="fa fa-print" aria-hidden="true"></i> Print Transport Ledger
                                        </button> --}}
                                        @if (isset($student_id) && $dr_transport_total!=0 && $cr_transport_total != 0)
                                        <a href="{{ url('studentcenter/accounts/ledger/transport/fee-ledger-pdf/' . encrypt($student_id)) }}" class="modalbtnstyle" target="_blank"><i class="fa fa-print"></i> Print Transport Ledger</a>
                                        @endif

                                        {{-- <button type="button" class="modalbtnstyle">
                                            <i class="fa fa-print" aria-hidden="true"></i> Print Transport Ledger(LS)
                                        </button> --}}

                                        @if (isset($student_id) && $dr_transport_total!=0 && $cr_transport_total != 0)
                                        <a href="{{ url('studentcenter/accounts/ledger/transport/fee-ledger-pdf/' . encrypt($student_id)) }}" class="modalbtnstyle" target="_blank"><i class="fa fa-print"></i> Print Transport Ledger(LS)</a>
                                        @endif

                                        <br>
                                        <br>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>

                    <div id="tax_info_tab" class="tabcontent">
                        <div class="studentledgertaxinfo">
                            <div class="t-Region-header">
                                <div class="t-Region-headerItems t-Region-headerItems--title">
                                    <span class="t-Region-headerIcon"><span class="t-Icon "
                                            aria-hidden="true"></span></span>
                                    <h2 class="t-Region-title" id="R208707569005432481_heading">&nbsp;&nbsp; Tax Summary
                                    </h2>
                                </div>
                            </div>
                            <table class="t-Report-report" aria-label="Tax Summary">
                                <thead>
                                    <tr>
                                        <th style="background:#f8f9fa;color:black;" class="t-Report-colHead"
                                            align="left" id="FROM_DATE">From Date</th>
                                        <th style="background:#f8f9fa;color:black;" class="t-Report-colHead"
                                            align="left" id="TO_DATE">To Date</th>
                                        <th style="background:#f8f9fa;color:black;" class="t-Report-colHead"
                                            align="right" id="DR">Dr</th>
                                        <th style="background:#f8f9fa;color:black;" class="t-Report-colHead"
                                            align="right" id="CR">Cr</th>
                                        <th style="background:#f8f9fa;color:black;" class="t-Report-colHead"
                                            align="right" id="PAYABLE_TAX">Payable Tax</th>
                                        <th style="background:#f8f9fa;color:black;" class="t-Report-colHead"
                                            align="right" id="PAID_TAX">Paid Tax</th>
                                        <th style="background:#f8f9fa;color:black;" class="t-Report-colHead"
                                            align="right" id="DIFFERENCE">Difference</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                    if (isset($student_id)) {
                                        $get_to_from_date=DB::table('current_fiscal_year')->select('from_date','to_date')->first();
                                        $start=date('Y-m-d',strtotime($get_to_from_date->from_date));
                                        $end=date('Y-m-d',strtotime($get_to_from_date->to_date));

                                        $get_detail_acc_id_from_coa_heads=DB::table('coa_heads')->where('main_account_id',5)->get();
                                        foreach ($get_detail_acc_id_from_coa_heads as $key => $value) {
                                            $detail_account_id_arr[]=$value->detail_account_id;
                                        }

                                        $get_dr_sum=DB::table('dr_Cr_transactions')->where('student_id',$student_id)->whereBetween('transaction_date', [$start, $end])->whereIn('detail_account_id', $detail_account_id_arr)->sum('dr');
                                        $get_cr_sum=DB::table('dr_Cr_transactions')->where('student_id',$student_id)->whereBetween('transaction_date', [$start, $end])->whereIn('detail_account_id', $detail_account_id_arr)->sum('cr');
                                        //Payable_Tax
                                        if ($get_cr_sum>500000) {
                                            $payable_tax=$get_cr_sum*3/100;
                                        }
                                        else {
                                            $payable_tax=0;
                                        }
                                        //Paid_Tax
                                        $paid_tax=DB::table('dr_Cr_transactions')->where('detail_account_id','3111')->where('student_id',$student_id)->whereBetween('transaction_date', [$start, $end])->whereIn('detail_account_id', $detail_account_id_arr)->sum('cr');

                                        //difference
                                        $difference=$payable_tax-$paid_tax;
                                    }
                                    @endphp
                                    <tr>
                                        <td class="t-Report-cell" headers="FROM_DATE">{{ isset($start) ? date('d-M-Y',strtotime($start)) : '' }}</td>
                                        <td class="t-Report-cell" headers="TO_DATE">{{ isset($end) ? date('d-M-Y',strtotime($end)) : '' }}</td>
                                        <td class="t-Report-cell" align="right" headers="DR">{{ isset($get_dr_sum) ? ($get_dr_sum !=0) ? number_format($get_dr_sum) : '' : '' }}</td>
                                        <td class="t-Report-cell" align="right" headers="CR">{{ isset($get_cr_sum) ? ($get_cr_sum !=0) ? number_format($get_cr_sum) : '' : '' }}</td>
                                        <td class="t-Report-cell" align="right" headers="PAYABLE_TAX"> {{ isset($payable_tax) ? ($payable_tax !=0) ? $payable_tax : '' : '' }}</td>
                                        <td class="t-Report-cell" align="right" headers="PAID_TAX"> {{ isset($paid_tax) ? ($paid_tax !=0) ? $paid_tax : '' : '' }}</td>
                                        <td class="t-Report-cell" align="right" headers="DIFFERENCE"> {{ isset($difference) ? ($difference !=0) ? $difference : '' : '' }}</td>
                                    </tr>
                                </tbody>
                            </table>

                        </div>
                        <div class="studentledgertaxinfo">
                            <div class="t-Region-header">
                                <div class="t-Region-headerItems t-Region-headerItems--title">
                                    <span class="t-Region-headerIcon"><span class="t-Icon "
                                            aria-hidden="true"></span></span>
                                    <h2 class="t-Region-title" id="R208707569005432481_heading">&nbsp;&nbsp; Tax Ledger
                                        Wise
                                    </h2>
                                </div>
                            </div>
                            <table class="t-Report-report" aria-label="Tax Ledger Wise">
                                <thead>
                                    <tr>
                                        <th style="background:#f8f9fa;color:black;" class="t-Report-colHead"
                                            align="left" id="TRANSACTION_DATE">Transaction Date</th>
                                        <th style="background:#f8f9fa;color:black;" class="t-Report-colHead"
                                            align="left" id="ISSUED_VOUCHER_NO">Voucher No</th>
                                        <th style="background:#f8f9fa;color:black;" class="t-Report-colHead"
                                            align="left" id="TRANSACTION_ID">Trans ID</th>
                                        <th style="background:#f8f9fa;color:black;" class="t-Report-colHead"
                                            align="left" id="LEDGER_TYPE">Ledger Type</th>
                                        <th style="background:#f8f9fa;color:black;" class="t-Report-colHead"
                                            align="left" id="ACCOUNT">Account</th>
                                        <th style="background:#f8f9fa;color:black;" class="t-Report-colHead"
                                            align="right" id="DR">Dr</th>
                                        <th style="background:#f8f9fa;color:black;" class="t-Report-colHead"
                                            align="right" id="CR">Cr</th>
                                        <th style="background:#f8f9fa;color:black;" class="t-Report-colHead"
                                            align="right" id="TAX_RECEIVED">Tax Received</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php

                                    if (isset($student_id)) {
                                    $tax_ledger_wise=DB::table('dr_Cr_transactions')
                                                ->select('detail_account_id','transaction_id','issued_voucher_no','transaction_date','ledger_type', DB::raw('SUM(dr) AS dr'), DB::raw('SUM(cr) AS cr'))
                                                ->where('student_id',$student_id)
                                                ->whereBetween('transaction_date', [$start, $end])
                                                ->whereIn('detail_account_id', $detail_account_id_arr)
                                                ->orderby('transaction_date')
                                                ->groupby('detail_account_id','transaction_id','issued_voucher_no','transaction_date','ledger_type')
                                                ->get();
                                    }else {
                                        $tax_ledger_wise=[];
                                    }

                                    $dr_total_for_taxledger_wise=0;
                                    $cr_total_for_taxledger_wise=0;
                                    $taxrec_total_for_taxledger_wise=0;
                                        // select
                                        // (select detail_account_title from detail_chart_of_accounts where detail_account_id=a.detail_account_id) as account,
                                        // transaction_id,
                                        // issued_voucher_no,
                                        // transaction_date,
                                        // b.from_Date,
                                        // b.to_date,
                                        // ledger_type,
                                        // ***
                                        // sum(dr) Dr,
                                        // ***
                                        // case
                                        // when detail_account_id<>3111 then
                                        //     Sum(CR)
                                        // else
                                        //     null
                                        // end CR,
                                        // ***
                                        // sum(decode(detail_account_id,3111,cr)) Tax_Received
                                        // ***
                                        // from dr_cr_transactions a,current_fiscal_year b
                                        // where a.transaction_date between '$start' and '$end'
                                        // and student_id='25-2023'
                                        // and '25-2023' is not null
                                        // and transaction_date '$start' and '$end'
                                        // and detail_account_id in (select detail_account_id from coa_heads where main_account_id=5 or detail_account_id=3111)
                                        // group by detail_account_id,transaction_id,issued_voucher_no,transaction_date,ledger_type,b.from_date,b.to_Date
                                        // order by transaction_date
                                    @endphp

                                   @forelse ($tax_ledger_wise as $item)
                                   <tr>
                                    <td class="t-Report-cell" headers="TRANSACTION_DATE">{{ isset($item->transaction_date) ? date('d-M-y',strtotime($item->transaction_date)) : '' }}</td>
                                    <td class="t-Report-cell" headers="ISSUED_VOUCHER_NO">{{ isset($item->issued_voucher_no) ? $item->issued_voucher_no : '' }}</td>
                                    <td class="t-Report-cell" headers="TRANSACTION_ID">{{ isset($item->transaction_id) ? $item->transaction_id : '' }}</td>
                                    <td class="t-Report-cell" headers="LEDGER_TYPE">{{ isset($item->ledger_type) ? $item->ledger_type : '' }}</td>
                                    <td class="t-Report-cell" headers="ACCOUNT">
                                        @php
                                        if (isset($item->detail_account_id)) {
                                            $get_std_account_data=DB::table('detail_chart_of_accounts')->where('detail_account_id',$item->detail_account_id)->first();
                                            $detail_account_title=$get_std_account_data->detail_account_title;
                                        } else {
                                            $detail_account_title='';
                                        }
                                        @endphp
                                        {{ $detail_account_title }}
                                    </td>
                                    <td class="t-Report-cell" align="right" headers="DR">{{ $item->dr }}</td>
                                    <td class="t-Report-cell" align="right" headers="CR">
                                        @if (isset($item->detail_account_id))
                                            @if ($item->detail_account_id<>3111)
                                            {{ number_format($item->cr) }}
                                            @endif
                                        @endif
                                            @php
                                                $dr_total_for_taxledger_wise+=$item->dr;
                                                $cr_total_for_taxledger_wise+=$item->cr;
                                            @endphp
                                    </td>
                                    <td class="t-Report-cell" align="right" headers="TAX_RECEIVED">
                                        @if (isset($item->detail_account_id))
                                        @if ($item->detail_account_id==3111)
                                        {{ number_format($item->cr) }}
                                        @php
                                        $taxrec_total_for_taxledger_wise+=$item->dr;
                                        @endphp
                                        @endif
                                        @endif
                                    </td>
                                    </tr>
                                   @empty

                                   @endforelse

                                    <tr>
                                        <td class="t-Report-cell" headers="TRANSACTION_DATE" style="font-weight: 600"><b>Total</b></td>
                                        <td class="t-Report-cell" headers="ISSUED_VOUCHER_NO"><b>&nbsp;</b></td>
                                        <td class="t-Report-cell" headers="TRANSACTION_ID"><b>&nbsp;</b></td>
                                        <td class="t-Report-cell" headers="LEDGER_TYPE"><b>&nbsp;</b></td>
                                        <td class="t-Report-cell" headers="ACCOUNT"><b>&nbsp;</b></td>
                                        <td class="t-Report-cell" align="right" headers="DR" style="font-weight: 600"><b>{{ ($dr_total_for_taxledger_wise!=0) ? $dr_total_for_taxledger_wise : '' }}</b></td>
                                        <td class="t-Report-cell" align="right" headers="CR" style="font-weight: 600"><b>{{ ($cr_total_for_taxledger_wise!=0) ? $cr_total_for_taxledger_wise : '' }}</b></td>
                                        <td class="t-Report-cell" align="right" headers="TAX_RECEIVED" style="font-weight: 600"><b>{{ ($taxrec_total_for_taxledger_wise!=0) ? $taxrec_total_for_taxledger_wise : '' }}</b></td>
                                    </tr>
                                </tbody>
                            </table>

                        </div>
                    </div>

                    <div id="deposit_info_tab" class="tabcontent">
                        <div class="studentledgertaxinfo">
                            <div class="t-Region-header">
                                <div class="t-Region-headerItems t-Region-headerItems--title">
                                    <span class="t-Region-headerIcon"><span class="t-Icon "
                                            aria-hidden="true"></span></span>
                                    <h2 class="t-Region-title" id="R208707569005432481_heading">&nbsp;&nbsp; Security
                                        Deposit
                                    </h2>
                                </div>
                            </div>
                            @php
                                    // select
                                    // transaction_Date,transaction_id,voucher_type,narration,
                                    // detail_account_id,
                                    // (select detail_account_title from detail_chart_of_accounts where detail_account_id=a.detail_account_id) as account,
                                    // dr,
                                    // cr,
                                    // sum(nvl(dr,0)-nvl(cr,0)) over (order by transaction_date,
                                    // transaction_id,detail_account_id,narration,dr,cr) as balance
                                    // from student_security_ledger a
                                    // where student_id='$student_id'
                                    // and '$student_id' is not null
                                    // and detail_account_id=573
                                    // and ledger_type='Fee Related'
                                    // order by transaction_Date
                            @endphp

                            {{-- Trial  --}}
                            <table class="t-Report-report" aria-label="Transport Ledger">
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
                                            id="ACCOUNT">
                                            Account</th>
                                        <th style="background:#f8f9fa;color:black;"
                                            class="t-Report-colHead" align="left"
                                            id="NARRATION">
                                            Narration</th>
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
                                        $security_deposit_list = DB::select("select
                                        transaction_Date,transaction_id,voucher_type,narration,
                                        detail_account_id,
                                        (select detail_account_title from detail_chart_of_accounts where detail_account_id=a.detail_account_id) as account,
                                        dr,
                                        cr,
                                        sum(nvl(dr,0)-nvl(cr,0)) over (order by transaction_date,
                                        transaction_id,detail_account_id,narration,dr,cr) as balance
                                        from student_security_ledger a
                                        where student_id='$student_id'
                                        and '$student_id' is not null
                                        and detail_account_id=573
                                        and ledger_type='Fee Related'
                                        order by transaction_Date");

                                    } else {
                                        $security_deposit_list = [];
                                    }
                                    $dr_security_deposit_total = 0;
                                    $cr_security_deposit_total = 0;
                                @endphp

                                @forelse ($security_deposit_list as $item)
                                    <tr>
                                        <td class="t-Report-cell" headers="TRANSACTION_DATE">
                                            {{ date('d-M-y', strtotime($item->transaction_date)) }}
                                        </td>
                                        <td class="t-Report-cell" headers="TRANSACTION_ID">
                                            {{ $item->transaction_id }}</td>
                                        <td class="t-Report-cell" headers="VOUCHER_TYPE">
                                            {{ $item->voucher_type }}</td>
                                        <td class="t-Report-cell" headers="ACCOUNT">
                                            {{ $item->account }}
                                        </td>
                                        <td class="t-Report-cell" headers="NARRATION">
                                            {{ $item->narration }}</td>
                                        <td class="t-Report-cell" align="right"
                                            headers="DR">
                                            {{ number_format($item->dr) }}
                                            @php
                                                $dr_security_deposit_total += $item->dr;
                                                $cr_security_deposit_total += $item->cr;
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
                                <tr>
                                    <td class="t-Report-cell" colspan="8">
                                        No data found.
                                    </td>
                                </tr>
                                @endforelse
                                <tr>
                                    <td class="t-Report-cell" style="font-weight: 600;">Total:
                                    </td>
                                    <td class="t-Report-cell"></td>
                                    <td class="t-Report-cell"></td>
                                    <td class="t-Report-cell"></td>
                                    <td class="t-Report-cell"></td>
                                    <td class="t-Report-cell"
                                        style="font-weight: 600;text-align: end;">
                                        {{ number_format($dr_security_deposit_total) }}</td>
                                    <td class="t-Report-cell"
                                        style="font-weight: 600;text-align: end;">
                                        {{ number_format($cr_security_deposit_total) }}</td>
                                    <td class="t-Report-cell"></td>
                                </tr>
                                </tbody>
                            </table>
                            {{-- Trial  --}}
                        </div>
                        <div class="studentledgertaxinfo">
                            <div class="t-Region-header">
                                <div class="t-Region-headerItems t-Region-headerItems--title">
                                    <span class="t-Region-headerIcon"><span class="t-Icon "
                                            aria-hidden="true"></span></span>
                                    <h2 class="t-Region-title" id="R208707569005432481_heading">&nbsp;&nbsp; Hostel
                                        Deposit
                                    </h2>
                                </div>
                            </div>
                            {{-- Trial  --}}
                            <table class="t-Report-report" aria-label="Transport Ledger">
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
                                            id="ACCOUNT">
                                            Account</th>
                                        <th style="background:#f8f9fa;color:black;"
                                            class="t-Report-colHead" align="left"
                                            id="NARRATION">
                                            Narration</th>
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
                                        $hostel_deposit_list = DB::select("select
                                        transaction_Date,transaction_id,voucher_type,narration,
                                        detail_account_id,
                                        (select detail_account_title from detail_chart_of_accounts where detail_account_id=a.detail_account_id) as account,
                                        dr,
                                        cr,
                                        sum(nvl(dr,0)-nvl(cr,0)) over (order by transaction_date,
                                        transaction_id,detail_account_id,narration,dr,cr) as balance
                                        from student_security_ledger a
                                        where student_id='$student_id'
                                        and '$student_id' is not null
                                        and detail_account_id=574
                                        and ledger_type='Hostel Related'
                                        order by transaction_Date");

                                    } else {
                                        $hostel_deposit_list = [];
                                    }
                                    $dr_hostel_deposit_total = 0;
                                    $cr_hostel_deposit_total = 0;
                                @endphp

                                @forelse ($hostel_deposit_list as $item)
                                    <tr>
                                        <td class="t-Report-cell" headers="TRANSACTION_DATE">
                                            {{ date('d-M-y', strtotime($item->transaction_date)) }}
                                        </td>
                                        <td class="t-Report-cell" headers="TRANSACTION_ID">
                                            {{ $item->transaction_id }}</td>
                                        <td class="t-Report-cell" headers="VOUCHER_TYPE">
                                            {{ $item->voucher_type }}</td>
                                        <td class="t-Report-cell" headers="ACCOUNT">
                                            {{ $item->account }}
                                        </td>
                                        <td class="t-Report-cell" headers="NARRATION">
                                            {{ $item->narration }}</td>
                                        <td class="t-Report-cell" align="right"
                                            headers="DR">
                                            {{ number_format($item->dr) }}
                                            @php
                                                $dr_hostel_deposit_total += $item->dr;
                                                $cr_hostel_deposit_total += $item->cr;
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
                                <tr>
                                    <td class="t-Report-cell" colspan="8">
                                        No data found.
                                    </td>
                                </tr>
                                @endforelse
                                <tr>
                                    <td class="t-Report-cell" style="font-weight: 600;">Total:
                                    </td>
                                    <td class="t-Report-cell"></td>
                                    <td class="t-Report-cell"></td>
                                    <td class="t-Report-cell"></td>
                                    <td class="t-Report-cell"></td>
                                    <td class="t-Report-cell"
                                        style="font-weight: 600;text-align: end;">
                                        {{ number_format($dr_hostel_deposit_total) }}</td>
                                    <td class="t-Report-cell"
                                        style="font-weight: 600;text-align: end;">
                                        {{ number_format($cr_hostel_deposit_total) }}</td>
                                    <td class="t-Report-cell"></td>
                                </tr>
                                </tbody>
                            </table>
                            {{-- Trial  --}}
                        </div>
                    </div>

                </div>
            </div>
        </div>

    </div>
    {{-- </form> --}}

@endsection


{{-- @section('script')
    <script src="{{ asset('public/assets/node_modules/wizard/jquery.steps.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/wizard/jquery.validate.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/sweetalert2/dist/sweetalert2.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/dropify/dist/js/dropify.min.js') }}"></script>

    <script src="{{ asset('public/assets/node_modules/inputmask/dist/min/jquery.inputmask.bundle.min.js') }}"></script>

    <script>
        $(document).ready(function() {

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
                    .remove(), form.find(".body:eq(" + newIndex + ") .error").removeClass("error")), form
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

        // $("#faculty").change(function (){
        //    var faculty_id = $("#faculty").val();
        //    var _token = $('meta[name="csrf-token"]').attr('content');

        //     $.ajax({
        //         url: "{{ route('get_emp_institute') }}",
        //         type: "POST",
        //         data: {_token:_token,
        //             faculty_id:faculty_id},
        //         success: function (data) {
        //             $("#institute_id").html(data);
        //         }
        //     });
        // });

        // $("#nameTitle").change(function (){
        //     var selectedValue = $(this).val();

        //     var husbandName = 'Husband Name : <span class="danger">*</span>';
        //     var FatherName = 'Father Name : <span class="danger">*</span>';

        //     if( selectedValue == 7 ){
        //         $("#fatherName").html(FatherName);
        //     } else if( selectedValue == 8 ){
        //         $("#fatherName").html(husbandName);
        //     } else {
        //         $("#fatherName").html(FatherName);
        //     }
        // });
    </script>

    <script>
        $(document).ready(function() {

            $(".add-row").click(function() {
                var add = '<tr>';
                add +=
                    '<td class="t-Report-cell" align="center" headers="CHECK$01"><input type="checkbox" name="record" style="margin-left: -19px;"></td>';
                add +=
                    '<td class="t-Report-cell" headers="TRANSACTION_DATE"><input type="date" name="transaction_date" id="transaction_date" style="width: 219px;"></td>';
                add += '<td class="t-Report-cell" headers="SEMESTER">I</td>';
                add +=
                    '<td class="t-Report-cell" headers="DETAIL_ACCOUNT_ID"><select name="f03" id="f03_0001" autocomplete="off"><option value="" selected>Select</option>';
                add += '<option value="648">ADMISSION CONCESSION</option>';
                add += '<option value="337">ADMISSION FEE INCOME</option>';
                add += '<option value="2179">AMORTIZATION OF GOVERNMENT GRANT ON LOAN</option>';
                add += '<option value="339">ANNUAL CHARGES INCOME</option>';
                add += '<option value="401">ATTESTATION FEE INCOME</option>';
                add += '<option value="29">BAGH &amp; CFH INCOME</option>';
                add += '<option value="24">BANK PROFIT INTEREST INCOME</option>';
                add += '<option value="373">BENCH FEE INCOME</option>';
                add += '<option value="642">BROTHER SISTER CONCESSION</option>';
                add += '<option value="10">CERTIFICATE FEE INCOME</option>';
                add += '<option value="9">CLEARANCE FEE INCOME</option>';
                add += '<option value="375">COMPREHENSIVE EXAM FEE INCOME</option>';
                add += '<option value="36">CONFERENCE &amp; SEMINARS INCOME</option>';
                add += '<option value="395">CONSTITUENT CONTRIBUTION - PTC</option>';
                add += '<option value="396">CONSTITUENT CONTRIBUTION - SYNTHETIC</option>';
                add += '<option value="40">CONSTITUENT CONTRIBUTION - UIT INCOME</option>';
                add += '<option value="161">CONSULTANCY EXECUTIVE CLINICS</option>';
                add += '<option value="13">CONVOCATION INCOME</option>';
                add += '<option value="32">COURIER INCOME</option>';
                add += '<option value="575">DEGREE FEE INCOME</option>';
                add += '<option value="1017">DISCOUNTING INCOME LTR &amp; SD</option>';
                add += '<option value="402">DISCOUNTING LONG - TERM LOAN</option>';
                add += '<option value="399">DISCOUNTS ON STUDENT FACILITATION INCOME</option>';
                add += '<option value="376">DISSERTATION EVALUATION INCOME</option>';
                add += '<option value="1963">DIVIDEND INCOME</option>';
                add += '<option value="961">DROPOUT INCOME</option>';
                add += '<option value="397">ELECTRICAL APPLIANCE FEE INCOME</option>';
                add += '<option value="671">EMERGENCY TRANSPORT FEE INCOME</option>';
                add += '<option value="645">EMPLOYEE CHILD CONCESSION - HAMDARD GROUP</option>';
                add += '<option value="644">EMPLOYEE CHILD CONCESSION - HAMDARD UNIVERSITY</option>';
                add += '<option value="647">EMPLOYEE CONCESSION - HAMDARD GROUP</option>';
                add += '<option value="646">EMPLOYEE CONCESSION - HAMDARD UNIVERSITY</option>';
                add += '<option value="7">ENROLLMENT &amp; REGISTRATION INCOME</option>';
                add += '<option value="627">ENROLLMENT FEE DUPLICATE INCOME</option>';
                add += '<option value="626">EXAM FEE OTHER INCOME</option>';
                add += '<option value="47">EXAMINATION CHARGE EXPENSE </option>';
                add += '<option value="12">EXAMINATION CHARGE INCOME</option>';
                add += '<option value="403">EXCHANGE GAIN INCOME</option>';
                add += '<option value="6">FEE CONCESSIONS</option>';
                add += '<option value="5">FEE INCOME REFUNDS</option>';
                add += '<option value="822">FEE INCOME-NICT</option>';
                add += '<option value="1054">FEE TRANSFER &amp; ADDITIONS</option>';
                add += '<option value="1105">FINE FEE INCOME</option>';
                add += '<option value="2166">GAIN ON MODIFICATION</option>';
                add += '<option value="377">GEC EVALUATION FEE FOR 5 MEETINGS INCOME</option>';
                add +=
                    '<option value="650">GRANT CONCESSION</option><option value="26">GRANTS FROM HFP INCOME</option>';
                add += '<option value="27">GRANTS OTHER SOURCES INCOME</option>';
                add += '<option value="34">HAMDARD DENTAL HOSPITAL INCOME</option>';
                add += '<option value="641">HARDSHIP CONCESSION</option>';
                add += '<option value="371">HOSPITAL ATTACHMENT INCOME</option>';
                add += '<option value="574">HOSTEL DEPOSIT</option>';
                add += '<option value="22">HOSTEL INCOME</option>';
                add += '<option value="820">HOSTEL INCOME-NICT</option>';
                add += '<option value="643">HUSBAND WIFE CONCESSION</option>';
                add += '<option value="824">INCOME AGAINST DEFERRED GRANT</option>';
                add += '<option value="955">INCOME FROM MINERAL WATER</option>';
                add += '<option value="1471">INCOME FROM SPORTS ACTIVITIES</option>';
                add += '<option value="2323">INCOME FROM SPORTS ACTIVITIES</option>';
                add += '<option value="823">INCOME FROM TRADING INVESTMENT</option>';
                add += '<option value="16">INSTALMENT PROCESSING FEE INCOME</option>';
                add +=
                    '<option value="639">MERIT AWARD CONCESSION</option><option value="20">MISC INCOME FROM STUDENTS</option><option value="394">MISCELLANEOUS INCOME</option><option value="28">NICT SCHOLARSHIP &amp; GRANT</option><option value="38">OPD CHARGES - SHIFA UL MULK INCOME</option><option value="31">OPD HU GENERAL HOSPITAL INCOME</option><option value="651">OTHER CONCESSION</option><option value="11">PHOTOGRAPHY INCOME</option><option value="1102">PRIVILEGED PACKAGE CONCESSION</option><option value="825">PROFIT / LOSS ON SHARES CAPITAL</option><option value="653">PROFIT INCOME FROM ENDOWMENT FUND</option><option value="37">PROFIT ON DISPOSAL OF FIXED ASSETS</option><option value="230">PROVISION FOR FEE RECEIVABLE</option><option value="393">RENT INCOME</option><option value="39">RESEARCH PROJECT INCOME</option><option value="23">SALE OF PROSPECTUS INCOME</option><option value="35">SALES OF BOOKS &amp; JOURNAL INCOME</option><option value="1101">SCHOLAR PACKAGE CONCESSION</option><option value="640">SCHOLARSHIP CONCESSION</option><option value="573">SECURITY DEPOSIT</option><option value="649">SELF FINANCE CONCESSION</option><option value="25">SELF FINANCE INCOME</option><option value="14">SEMESTER CONTRIBUTION INCOME</option><option value="3">STUDENT FACILITATION INCOME</option><option value="1848">STUDENTS MEDICAL EXAMINATION RECEIPTS</option><option value="340">SUPERVISION FEE INCOME</option><option value="865">TDR PROFIT INTEREST INCOME</option><option value="372">TEACHING PRACTISE</option><option value="374">THESIS EXAMINATION &amp; VIVA INCOME</option><option value="389">THESIS SUPERVISION INCOME</option><option value="8">TRAINING OR WORKSHOP - INCOME</option><option value="15">TRANSCRIPTION FEE INCOME</option><option value="398">TRANSPORTATION FEE INCOME</option><option value="821">TRANSPORTATION INCOME-NICT</option><option value="2">TUITION FEE INCOME</option><option value="826">UNREALIZE GAIN OR LOSS</option><option value="1825">UNWINDING OF FINANCIAL ASSET INTEREST INCOME</option><option value="1192">VC QUOTA CONCESSION</option><option value="400">VERIFICATION FEE INCOME</option><option value="3111">W.H.TAX EDUCATIONAL -236I</option>';
                add += '</select>';
                add += '</td>';
                add += '<td class="t-Report-cell" headers="NARRATION">';
                add +=
                    ' <input type="text" name="f04" size="25" maxlength="2000" value="" id="f04_0001" autocomplete="off">';
                add += '</td>';
                add += '<td class="t-Report-cell" headers="ENTRY_USER">1005211</td>';
                add +=
                    '<td class="t-Report-cell" align="right" headers="DR"><input type="text" name="f05" size="5" maxlength="2000" value="" id="f05_0001" autocomplete="off"></td>';
                add += '<td class="t-Report-cell" align="right" headers="CR">';
                add +=
                    '<input type="text" name="f06" size="5" maxlength="2000" value="" id="f06_0001" autocomplete="off">';
                add += '</td>';
                add += '</tr>';
                $(".tablestudentextrahostelfee tbody").find("tr:last").before(add);
            });

            // Find and remove selected table rows
            $(".delete-row").click(function() {
                $(".tablestudentextrahostelfee tbody").find('input[name="record"]').each(function() {
                    if ($(this).is(":checked")) {
                        $(this).parents("tr").remove();
                    }
                });
            });
        });

        $(':checkbox[name=selectAll]').click(function() {
            $(':checkbox[name=record]').prop('checked', this.checked);
        });

        //Transport Fee Package Edit Package
        $(document).ready(function() {

            $(".add-rowfeepkg").click(function() {

                var add = '<tr>';
                add += '<td class="t-Report-cell" align="center" headers="CHECK$01">';
                add +=
                    '<input type="checkbox" name="record2" value="1" class="u-TF-item u-TF-item--checkbox row-selector" id="f01_0001" autocomplete="off" style="margin-left: -24px;">';
                add += '</td>';
                add += '<td class="t-Report-cell" headers="MONTH">';
                add += '<input type="date" name="" id="" style="width: 219px;">';
                add += '</td>';
                add += '<td class="t-Report-cell" headers="FOR_MONTH">';
                add += '<input type="date" name="" id="" style="width: 219px;">';
                add += '</td>';
                add +=
                    '<td class="t-Report-cell" headers="TRANSACTION_ID">&nbsp;</td><td class="t-Report-cell" headers="SEMESTER_ID">';
                add +=
                    ' <select name="f04" class="u-TF-item u-TF-item--select " id="f04_0001" autocomplete="off"><option value="1" selected="selected">I</option><option value="2">II</option><option value="3">III</option><option value="4">IV</option><option value="5">V</option><option value="6">VI</option><option value="7">VII</option><option value="8">VIII</option><option value="50">Electives</option></select>';
                add += '</td>';
                add += '<td class="t-Report-cell" align="center" headers="INSTALLMENT_NO">';
                add +=
                    ' <input type="text" name="f05" size="2" maxlength="2000" value="1" class="u-TF-item u-TF-item--text " style="text-align:center;" id="f05_0001" autocomplete="off">';
                add += ' </td>';
                add += '<td class="t-Report-cell" headers="DETAIL_ACCOUNT_ID">';
                add +=
                    ' <select name="f06" class="u-TF-item u-TF-item--select " id="f06_0001" autocomplete="off"><option value="" selected="selected">Select</option><option value="397">ELECTRICAL APPLIANCE FEE INCOME</option><option value="677">FEE RECEIVABLE - TRANSPORT</option><option value="574">HOSTEL DEPOSIT</option><option value="22">HOSTEL INCOME</option><option value="16">INSTALMENT PROCESSING FEE INCOME</option><option value="3111">W.H.TAX EDUCATIONAL -236I</option></select>';
                add += '</td>';
                add += ' <td class="t-Report-cell" align="right" headers="AMOUNT">';
                add +=
                    '<input type="text" name="f07" size="8" maxlength="2000" value="" class="u-TF-item u-TF-item--text " style="text-align:right;" id="f07_0001" autocomplete="off"><input type="hidden" id="fcs_0001" name="fcs" value="7A44B58B80A34FAA1E7EA4D5CC2C0853E52CB71DE7F444D84739DA545BBDEA4CD79F4BF3A7424AB4D86D23145EE02DB6EE7C6C1A76AEEB5D036B10E35E92A52C" autocomplete="off"><input type="hidden" id="frowid_0001" name="frowid" value="AAATBUAAHAAHafLABe" autocomplete="off"><input type="hidden" id="fcud_0001" name="fcud" value="U" autocomplete="off">';
                add += '</td>';
                add += '</tr>';
                $(".tablefeepkg tbody").find("tr:last").before(add);
            });

            // Find and remove selected table rows
            $(".delete-rowfeepkg").click(function() {
                $(".tablefeepkg tbody").find('input[name="record2"]').each(function() {
                    if ($(this).is(":checked")) {
                        $(this).parents("tr").remove();
                    }
                });
            });
        });

        $(':checkbox[name=selectAllfeepkg]').click(function() {
            $(':checkbox[name=record2]').prop('checked', this.checked);
        });
    </script>
    <script>
        $('#combine_balance_tab').show();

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
@endsection --}}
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
        $('#combine_balance_tab').show();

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
