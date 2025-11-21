@extends('layout.main')
@section('title', 'Issuing Fee Voucher')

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
                <h4 class="text-themecolor" style="color: darkgreen;" ><b>Issuing Fee Voucher</b></h4>
            </div>
            <div class="col-md-7 align-self-center text-right">
                <div class="d-flex justify-content-end align-items-center">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item active">Issuing Fee Voucher</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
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

    {{-- <form action="" id="empForm" class="validation-wizard wizard-circle" method="post" enctype="multipart/form-data">
        @csrf --}}
    <div class="row">

        <div class="col-12">
            <div class="card">
                <div class="card-body" style="background: white;">
                    <h4 class="">Issuing Fee Voucher</h4>
                    {{-- Student Info Form --}}
                    <h6 style="color: #d22b67;"  class="card-subtitle">This page is used to issue a bank voucher to student against his/her outstanding fee.
                        <br>You can also issue a voucher in advance without any outstanding balance.</h6>

                    <form action="{{ route('issuing-fee-vouchers') }}" method="GET" style="margin-top: 15px;">
                        @csrf
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group searchstudentclass">
                                    <input type="text" class="form-control inquiry_id_check keyupupperinput"
                                           id="search_student" name="search_student" placeholder="Search Student by ID"
                                           value="{{ isset($student_id) ? $student_id : '' }}" autocomplete="off">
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
            </div>
        </div>
    </div>
    <div class="card profiledata">
        <div class="card-body" style="background: white">
            <div class="tab">
                <button class="tablinks active2" onclick="openCity(event, 'bank_voucher_tab')">Bank Voucher</button>
                <button class="tablinks" onclick="openCity(event, 'pending_balances_tab')">Pending Balances</button>
                <button class="tablinks" onclick="openCity(event, 'fee_ledger_tab')">Fee Ledger</button>
                <button class="tablinks" onclick="openCity(event, 'fee_pkg_tab')">Fee Package</button>
                <button class="tablinks" onclick="openCity(event, 'extra_fee_pkg_tab')">Extra Fee Package</button>
                <button class="tablinks" onclick="openCity(event, 'voucher_history_tab')">Vouchers History</button>
            </div>

            <div id="bank_voucher_tab" class="tabcontent">
                <form action="{{url('studentcenter/vouchers/issuing-std-fee-data')}}" method="get">
                    <div class="row">
                        <div class="col-md-10"></div>
                        <div class="col-md-2" style="margin-top:1.5rem; ">
                            <input type="hidden" name="student_id" value="{{$student_id}}">
                            {{--                                    <a href="" class="btn btn-success  d-lg-block m-l-15">--}}
                            {{--                                        <i class="fa fa-plus-circle"></i> Add New Exam </a>--}}
                            <td><input type="submit"  name="submit" style="background-color: #fb9678;color: white;float: right;margin-right: 10px;" class="btn"
                                       value="Generate Voucher" ></td>
                        </div>
                    </div>
                </form>
                <div class="t-Region t-Region--hiddenOverflow a-Tabs-panel apex-rds-before apex-rds-element-selected"
                     id="R236401000676533575" role="tabpanel" aria-labelledby="R236401000676533575_tab"
                     aria-live="polite" aria-hidden="false" style="">
                    <div class="t-Region-header">
                        <div class="t-Region-headerItems t-Region-headerItems--title">
                                    <span class="t-Region-headerIcon"><span class="t-Icon "
                                                                            aria-hidden="true"></span></span>
                            <h2 class="t-Region-title" id="R236401000676533575_heading">Bank Voucher</h2>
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

            <div id="pending_balances_tab" class="tabcontent">
                <div class="t-Region t-Region--hiddenOverflow a-Tabs-panel apex-rds-before apex-rds-element-selected"
                     id="R236401000676533575" role="tabpanel" aria-labelledby="R236401000676533575_tab"
                     aria-live="polite" aria-hidden="false" style="">
                    <div class="t-Region-header">
                        <div class="t-Region-headerItems t-Region-headerItems--title">
                                    <span class="t-Region-headerIcon"><span class="t-Icon "
                                                                            aria-hidden="true"></span></span>
                            <h2 class="t-Region-title" id="R236401000676533575_heading">Pending Balance</h2>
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
                                                        Account</th>
                                                    <th style="background:#f8f9fa;color:black;text-align: end;text-align: end;"
                                                        class="t-Report-colHead" align="right"
                                                        id="BALANCE">
                                                        Balance</th>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                @php
                                                    if (isset($student_id)) {
                                                        //$std_balance_get = DB::select("select 'Account Fee' as Description,nvl(sum(dr),0)-nvl(sum(cr),0) Balance from student_ledger where student_id='$student_id' and '$student_id' is not null");

                                                        $pb = DB::select("select voucher_detail_account_id as detail_account_id,
                            (select detail_account_title from detail_chart_of_accounts
                            where detail_account_id=a.voucher_detail_account_id) account,
                            nvl(sum(dr),0)-nvl(sum(cr),0) as balance
                            from student_ledger1 a
                            where student_id='$student_id'
                            and '$student_id' is not null
                            group by voucher_detail_account_id
                            order by  detail_account_id");

                                                    }
                                                    else {
                                                        $pb=[];
                                                    }
                                                @endphp

                                                @foreach($pb as $row)
                                                    <tr>
                                                        <td class="t-Report-cell" headers="DESCRIPTION">
                                                            {{ isset($row->account) ? $row->account : '' }}
                                                        </td>
                                                        <td class="t-Report-cell" align="right"
                                                            headers="BALANCE">
                                                            {{ isset($row->balance) ? number_format($row->balance) : '' }}
                                                        </td>
                                                    </tr>
                                                @endforeach

                                                <tr>
                                                    <td class="t-Report-cell" style="font-weight: 600;">
                                                        <b>Total</b>
                                                    </td>
                                                    <td class="t-Report-cell"
                                                        style="font-weight: 600;text-align: end">
                                                        <b>{{ isset($pb[0]->balance) ? number_format($pb[0]->balance) : '' }}</b>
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
                                                        $fee_ledger_list = DB::select("select transaction_date,transaction_id,voucher_type,narration,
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
                                                                where student_id='".$student_id."' and offer_Type is null
                                                                and '".$student_id."' is not null
                                                                order by transaction_date,semester_id,transaction_id,detail_account_id,narration,offer_type,dr,cr");

$students_installment_v_list = DB::select("select * from students_installment_v where student_id='" . $student_id . "' order by transaction_date,semester_id,transaction_id,detail_account_id");
$course_data_list = DB::select("select * from student_course_registeration where student_id='" . $student_id . "' order by trans_date,semester_id,transaction_id,detail_account_id");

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

                                                @foreach ($students_installment_v_list as $key => $val2)
                                                    <tr>
                                                        <td class="t-Report-cell">{{ date('d-M-Y', strtotime($val2->transaction_date)) }}</td>
                                                        <td class="t-Report-cell">{{ isset($val2->transaction_id) ? $val2->transaction_id : '-' }}</td>
                                                        <td class="t-Report-cell">{{ isset($val2->class) ? $val2->class : '-' }}</td>
                                                        <td class="t-Report-cell">{{ isset($val2->offer_type) ? $val2->offer_type : '-' }}</td>
                                                        <td class="t-Report-cell">
                                                            @php
                                                                if (isset($val->detail_account_id)) {
                                                                $detail_account_get=DB::table('detail_chart_of_accounts')->where('detail_account_id',$val2->detail_account_id)->first();
                                                                $detail_account_title=$detail_account_get->detail_account_title;
                                                                } else {
                                                                $detail_account_title="";
                                                                }
                                                            @endphp
                                                            {{ $detail_account_title }}
                                                        </td>
                                                        <td class="t-Report-cell">{{ isset($val2->narration) ? $val2->narration : '-' }}</td>
                                                        <td class="t-Report-cell" align="right">{{ isset($val2->dr) ? $val2->dr : '-' }}</td>
                                                        <td class="t-Report-cell" align="right">{{ isset($val2->cr) ? $val2->cr : '-' }}</td>
                                                        @php
                                                            $dr_total+=$val2->dr;
                                                            $cr_total+=$val2->cr;
                                                            $balance_total-=$val2->cr;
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
                                    <span class="t-Region-headerIcon"><span class="t-Icon "
                                                                            aria-hidden="true"></span></span>
                            <h2 class="t-Region-title" id="R208707569005432481_heading">Fee Package</h2>
                        </div>
                    </div>
                    <div class="t-Region-bodyWrap">
                        <div class="t-Region-buttons t-Region-buttons--top">
                            <div class="t-Region-buttons-left"></div>
                            <div class="t-Region-buttons-right"></div>
                        </div>
                        <div class="t-Region-body">
                            <div id="report_208707569005432481_catch">
                                <div class="t-Report t-Report--stretch t-Report--staticRowColors t-Report--rowHighlight"
                                     id="report_R208707569005432481" data-region-id="R208707569005432481">
                                    <div class="t-Report-wrap">
                                        <table class="t-Report-pagination" role="presentation">
                                            <tbody>
                                            <tr>
                                                <td></td>
                                            </tr>
                                            </tbody>
                                        </table>
                                        <div class="t-Report-tableWrap">

                                            @php

                                                if (isset($student_id)) {

                                                   $fee_package_list=DB::table('student_semester_fee')->where('student_id',$student_id)->orderby('semester_id','ASC')->get()->unique('semester_id');

                                                } else {
                                                    $fee_package_list =[];
                                                }
                                                $grandtotal=0;
                                            @endphp
                                            <table class="t-Report-report" aria-label="Fee Package">

                                                @forelse ($fee_package_list as $item)
                                                    <tbody>
                                                    <tr>
                                                        <td colspan="9" id="SEMESTER"
                                                            class="apex_report_break"><span
                                                                style="color:blue; size=2"><b>
                                                                    @php
                                                                        $get_semester_name=DB::table('semesters')->where('semester_id',$item->semester_id)->first();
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
                                                        $show_semester_fee=DB::table('student_semester_fee')->where('student_id',$student_id)->where('semester_id',$item->semester_id)->orderby('installment_no','ASC')->get();
                                                        $amount_total=0;
                                                    @endphp
                                                    @forelse ($show_semester_fee as $key => $data)
                                                        <tr>
                                                            <td class="t-Report-cell" headers="INSTALLMENT_NO_000">{{ $data->installment_no }}
                                                            </td>
                                                            <td class="t-Report-cell" headers="MONTH_000">{{ date('d-M-y',strtotime($data->month)) }}
                                                            </td>
                                                            <td class="t-Report-cell" headers="ACCOUNT_000">
                                                                @php
                                                                    $get_account_name=DB::select("select detail_account_title,detail_account_id  from detail_chart_of_accounts where detail_account_id='".$data->detail_account_id."'");
                                                                @endphp
                                                                @foreach($get_account_name as $key => $get_account_names)
                                                                    {{ $get_account_names->detail_account_title }}
                                                                @endforeach
                                                            </td>
                                                            <td class="t-Report-cell" align="right"
                                                                headers="AMOUNT_000">{{ number_format($data->amount) }}
                                                                @php
                                                                    $amount_total+=$data->amount;
                                                                @endphp
                                                            </td>
                                                        </tr>
                                                    @empty

                                                    @endforelse
                                                    <tr>
                                                        <td class="t-Report-cell" headers="INSTALLMENT_NO_000">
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
                                                                $grandtotal+=$amount_total;
                                                            @endphp
                                                        </td>
                                                    </tr>
                                                    </tbody>
                                                @empty

                                                @endforelse
                                                <tbody>
                                                <tr>
                                                    <td class="t-Report-cell" headers="INSTALLMENT_NO_000" style="font-weight: 600;">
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
                            @if ($userRights==true)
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
                                <span class="t-Region-headerIcon"><span class="t-Icon"
                                                                        aria-hidden="true"></span></span>
                        <h2 class="t-Region-title" id="R208707569005432481_heading">Extra Fee Package</h2>
                    </div>
                </div>
                <table class="t-Report-report" aria-label="Extra Hostel Fee Package" style="width: 100%;">
                    <thead>
                    <tr>
                        <th style="background:#f8f9fa;color:black;" class="t-Report-colHead2"
                            align="left" id="TRANSACTION_DATE">Trans Date</th>
                        <th style="background:#f8f9fa;color:black;" class="t-Report-colHead2"
                            align="left" id="SEMESTER">Semester</th>
                        <th style="background:#f8f9fa;color:black;" class="t-Report-colHead2"
                            align="left" id="ACCOUNT">Account</th>
                        <th style="background:#f8f9fa;color:black;" class="t-Report-colHead2"
                            align="left" id="NARRATION">Narration</th>
                        <th style="background:#f8f9fa;color:black;" class="t-Report-colHead2"
                            align="left" id="ENTRY_BY">Entry By</th>
                        <th style="background:#f8f9fa;color:black;" class="t-Report-colHead2"
                            align="right" id="DR">Dr</th>
                        <th style="background:#f8f9fa;color:black;" class="t-Report-colHead2"
                            align="right" id="CR">Cr</th>
                    </tr>
                    </thead>
                    <tbody>

                    @php
                        if (isset($student_id)) {

                            $pb = DB::select("select
                                            student_id,
                                            transaction_date,
                                            semester_id,
                                            (select semester_name from semesters where semester_id=a.semester_id) semester,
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
                                            order by transaction_date desc");
                            $rowTotall=0;
                            $amountTotal=0;
                        }
                    @endphp

                    @foreach($pb as $row)
                        <tr>
                            <td class="t-Report-cell" headers="TRANSACTION_DATE">
                                {{ isset($row->transaction_date) ?  date('d-M-y',strtotime($row->transaction_date))  : '' }}
                            </td>
                            <td class="t-Report-cell" headers="SEMESTER">
                                {{ isset($row->semester_id) ? $row->semester_id : '' }}
                            </td>
                            <td class="t-Report-cell" headers="ACCOUNT">
                                {{ isset($row->account) ? $row->account : '' }}
                            </td>
                            <td class="t-Report-cell" headers="NARRATION">
                                {{ isset($row->narration) ? $row->narration : '' }}
                            </td>
                            <td class="t-Report-cell" headers="ENTRY_BY">
                                {{ isset($row->entry_by) ? $row->entry_by : '' }}
                            </td>
                            <td class="t-Report-cell" align="right" headers="DR">
                                {{ isset($row->dr) ? number_format($row->dr) : '' }}
                                @php
                                    $rowTotall += $row->dr;
                                @endphp
                            </td>
                            <td class="t-Report-cell" align="right" headers="CR">
                                {{ isset($row->cr) ? number_format($row->cr) : '' }}
                                {{--                                        {{ number_format($row->amount) }}--}}
                                @php
                                    $amountTotal += $row->cr;
                                @endphp
                            </td>
                        </tr>
                    @endforeach

                    <tr>
                        <td class="t-Report-cell" headers="TRANSACTION_DATE" style="font-weight: 600;">
                            <b>Total</b>
                        </td>
                        <td class="t-Report-cell" headers="SEMESTER"><b>&nbsp;</b></td>
                        <td class="t-Report-cell" headers="ACCOUNT"><b>&nbsp;</b></td>
                        <td class="t-Report-cell" headers="NARRATION"><b>&nbsp;</b></td>
                        <td class="t-Report-cell" headers="ENTRY_BY"><b>&nbsp;</b></td>
                        <td class="t-Report-cell" align="right" headers="DR"><strong>{{ number_format($rowTotall) }}</strong></td>
                        <td class="t-Report-cell" align="right" headers="CR"><strong>{{ number_format($amountTotal) }}</strong></td>
                    </tr>
                    </tbody>
                </table>

                @php
                    $userRights = User::userhaspermission(8652);
                @endphp
                @if ($userRights==true)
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

            <div id="voucher_history_tab" class="tabcontent">
                <div class="t-Region t-Region--hiddenOverflow a-Tabs-panel apex-rds-after apex-rds-element-selected"
                     id="R237340729468374278" role="tabpanel" aria-labelledby="R237340729468374278_tab"
                     aria-live="polite" aria-hidden="false" style="">
                    <div class="t-Region-header">
                        <div class="t-Region-headerItems t-Region-headerItems--title">
                                    <span class="t-Region-headerIcon"><span class="t-Icon"
                                                                            aria-hidden="true"></span></span>
                            <h2 class="t-Region-title" id="R237340729468374278_heading">Vouchers History</h2>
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
                                                        id="TRANSACTION_DATE">Entry Date</th>
                                                    <th style="background:#f8f9fa;color:black;"
                                                        class="t-Report-colHead" align="left"
                                                        id="TRANSACTION_ID">Payment Method</th>
                                                    <th style="background:#f8f9fa;color:black;"
                                                        class="t-Report-colHead" align="left"
                                                        id="VOUCHER_TYPE">Status</th>
                                                    <th style="background:#f8f9fa;color:black;"
                                                        class="t-Report-colHead" align="left"
                                                        id="OFFER_TYPE">Entry By</th>
                                                    <th style="background:#f8f9fa;color:black;"
                                                        class="t-Report-colHead" align="left"
                                                        id="NARRATION">
                                                        SNO</th>
                                                    <th style="background:#f8f9fa;color:black;"
                                                        class="t-Report-colHead" align="left"
                                                        id="ACCOUNT">
                                                        Issue Date</th>
                                                    <th style="background:#f8f9fa;color:black;text-align: end"
                                                        class="t-Report-colHead" align="right"
                                                        id="DR">Due Date
                                                    </th>
                                                    <th style="background:#f8f9fa;color:black;text-align: end"
                                                        class="t-Report-colHead" align="right"
                                                        id="CR">Account
                                                    </th>
                                                    <th style="background:#f8f9fa;color:black;text-align: end"
                                                        class="t-Report-colHead" align="right"
                                                        id="BALANCE">
                                                        Amount</th>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                @php

                                                    if (isset($student_id)) {
                                                        $voucher_history = DB::select("SELECT VOUCHER_NO
from student_bank_voucher_detail
where student_id='$student_id'
and ledger_type='Fee Related'
and '$student_id' is not null
group by VOUCHER_NO
order by voucher_no asc");

                                                    } else {
                                                        $voucher_history =[];
                                                    }
                                                         $rowTotall = 0;

                                                @endphp

                                                @foreach ($voucher_history as $item)

                                                    @php
                                                        $record = DB::select("SELECT ENTRY_DATE,VOUCHER_NO,SNO,ISSUE_DATE,DUE_DATE,status,
DETAIL_ACCOUNT_ID,PAYMENT_METHOD,
(select detail_account_title from detail_chart_of_accounts where detail_account_id=a.detail_account_id) as Account,
AMOUNT,
(select emp_name from employees where emp_id=a.entry_user) as Entry_By,
Payment_Method
from student_bank_voucher_detail a
where student_id='$student_id'
and voucher_no = '$item->voucher_no'
order by to_Date(entry_Date) desc,voucher_no desc,sno");

                                                        $amountTotal = 0;

                                                    @endphp

                                                    <tr>
                                                        <td colspan="9"><span style="color:blue; size:2"><b>
                                                                {{ $item->voucher_no }}
                                                                </b></span></td>
                                                    </tr>

                                                    @foreach($record as $row)



                                                        @if($item->voucher_no == $row->voucher_no)

                                                            <tr>
                                                                <td class="t-Report-cell" headers="TRANSACTION_DATE">
                                                                    {{ date('d-M-y', strtotime($row->entry_date)) }}
                                                                </td>
                                                                <td class="t-Report-cell" headers="TRANSACTION_ID">
                                                                    {{ $row->payment_method }}</td>
                                                                <td class="t-Report-cell" headers="VOUCHER_TYPE">
                                                                    {{ $row->status }}</td>

                                                                <td class="t-Report-cell" headers="OFFER_TYPE">
                                                                    {{ $row->entry_by }}</td>
                                                                <td class="t-Report-cell" headers="NARRATION">
                                                                    {{ $row->sno }}</td>
                                                                <td class="t-Report-cell" headers="ACCOUNT">
                                                                    {{ date('d-M-y', strtotime($row->issue_date)) }}
                                                                </td>
                                                                <td class="t-Report-cell" align="right"
                                                                    headers="DR">
                                                                    {{ date('d-M-y', strtotime($row->due_date)) }}
                                                                </td>
                                                                <td class="t-Report-cell" align="right"
                                                                    headers="CR">
                                                                    {{ $row->account }}
                                                                </td>
                                                                <td class="t-Report-cell" align="right"
                                                                    headers="BALANCE">
                                                                    {{ number_format($row->amount) }}
                                                                    @php
                                                                        $amountTotal+=$row->amount;

                                                                    @endphp
                                                                </td>
                                                            </tr>

                                                        @endif

                                                    @endforeach

                                                    <tr>
                                                        <td class="t-Report-cell" headers="TRANSACTION_DATE">

                                                        </td>
                                                        <td class="t-Report-cell" headers="TRANSACTION_ID">
                                                        </td>
                                                        <td class="t-Report-cell" headers="VOUCHER_TYPE">
                                                        </td>
                                                        <td class="t-Report-cell" headers="OFFER_TYPE">
                                                        </td>
                                                        <td class="t-Report-cell" headers="NARRATION">
                                                        </td>
                                                        <td class="t-Report-cell" headers="ACCOUNT">

                                                        </td>
                                                        <td class="t-Report-cell" align="right"
                                                            headers="DR">

                                                        </td>
                                                        <td class="t-Report-cell" align="right"
                                                            headers="CR">

                                                        </td>
                                                        <td class="t-Report-cell" align="right"
                                                            headers="BALANCE" style="font-weight: 600;">
                                                            <strong>{{ number_format($amountTotal) }}</strong>
                                                            @php
                                                                $rowTotall+=$amountTotal;
                                                            @endphp
                                                        </td>
                                                    </tr>

                                                @endforeach
                                                <tr>
                                                    <td class="t-Report-cell" headers="TRANSACTION_DATE">

                                                    </td>
                                                    <td class="t-Report-cell" headers="TRANSACTION_ID">
                                                    </td>
                                                    <td class="t-Report-cell" headers="VOUCHER_TYPE">
                                                    </td>
                                                    <td class="t-Report-cell" headers="OFFER_TYPE">
                                                    </td>
                                                    <td class="t-Report-cell" headers="NARRATION">
                                                    </td>
                                                    <td class="t-Report-cell" headers="ACCOUNT">

                                                    </td>
                                                    <td class="t-Report-cell" align="right"
                                                        headers="DR">

                                                    </td>
                                                    <td class="t-Report-cell" align="right"
                                                        headers="CR">

                                                    </td>
                                                    <td class="t-Report-cell" align="right"
                                                        headers="BALANCE" style="font-weight: 600;">
                                                        <strong>{{ number_format($rowTotall) }}</strong>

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

        </div>

    </div>

    {{-- </form> --}}

    <!--Extra Hostel Fee Package Modal -->
    @php
        $userRights = User::userhaspermission(8652);
    @endphp
    @if ($userRights==true)
        {{--**************************************************************************--}}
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
                        <form action="{{url('studentcenter/vouchers/add-extra-fee-package')}}" method='Post'>
                            @csrf
                            <div class="table-responsive form-group col-md-12" style="margin-top: 1rem;">


                                <table id="tblSaleInvoice" class="table table-striped table-bordered table-sm "
                                       style="text-align: center;">
                                    <thead>
                                    <tr align="center">
                                        <td style="width: 3px;"><a id="btnAddGrid" title="Add"
                                                                   class="btn btn-xs btn-success"
                                                                   href="javascript:void(0);">Add</a></td>
                                        <th style="background:#f8f9fa;color:black;" class="t-Report-colHead" align="left">
                                            Trans Date</th>
                                        <th style="background:#f8f9fa;color:black;" class="t-Report-colHead" align="left">
                                            Semester</th>
                                        <th style="background:#f8f9fa;color:black;" class="t-Report-colHead" align="left">
                                            Detail Account</th>
                                        <th style="background:#f8f9fa;color:black;" class="t-Report-colHead" align="left">
                                            Narration</th>
                                        <th style="background:#f8f9fa;color:black;" class="t-Report-colHead" align="left">
                                            Entry User</th>
                                        <th style="background:#f8f9fa;color:black;" class="t-Report-colHead" align="left">Dr
                                        </th>
                                        <th style="background:#f8f9fa;color:black;" class="t-Report-colHead" align="left">Cr
                                        </th>

                                        <td style="width: 3px;"><a id="btnAddGrid" title="Add"
                                                                   class="btn btn-xs btn-success" href="javascript:void(0);">
                                                Add</a></td>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <input type="hidden" name="student_id" value="{{$student_id}}">

                                    @foreach($extra_fee_package as $qualification)
                                        <tr id="grid_row_1" data-row_id="1">
                                            <td>
                                                <a onclick="removeRow(this);" title="Remove" style="height:30px"
                                                   class="btn btn-xs btn-danger" href="javascript:void(0);">Remove</a>
                                                {{--                                                                                                                                     <a id="btnAddGrid" title="Add" style="height:30px" class="btn btn-xs btn-success" href="javascript:void(0);"><i data-feather="plus"></i></a> -->--}}
                                            </td>
                                            <td>
                                                <input style="min-width:50px;" type="date"
                                                       class="form-control fpDecimal"
                                                       name="student_detail[1][transaction_date]"
                                                       id="transaction_date_1" value="{{date('Y-m-d',strtotime($qualification->transaction_date))}}"/>
                                            </td>
                                            <td >
                                                <select class="custom-select form-control " required id="semester_1" name="student_detail[1][semester]">
                                                    <option value="" selected="selected"></option>
                                                    {{--                                                        <option>select</option>--}}
                                                    @foreach($semester as $class)
                                                        <?php
                                                        $semester_name = DB::select("select semester_name,semester_id from semesters where
                                semester_name='" .$class->semester."'")
                                                        ?>
                                                        @foreach ($semester_name as $key => $semesters)
                                                            {{--                                                                    <option value="{{$semesters->semester_id}}"> {{$semesters->semester_name}}--}}
                                                            <option value="{{$semesters->semester_id}}" {{($semesters->semester_id == $qualification->semester_id) ? 'Selected' : ''}}>{{$semesters->semester_name}}</option>
                                                        @endforeach
                                                    @endforeach
                                                </select>

                                            </td>
                                            <td>
                                                <select class="custom-select form-control " required id="detail_account_id_1" name="student_detail[1][detail_account_id]"->
                                                    <option value="" selected="selected"></option>
                                                    {{--                                                        <option>select</option>--}}
                                                    @foreach($detail_account_id as $key => $class)
                                                        {{--                                                            <option value="{{$class->detail_account_id}}"> {{$class->detail_account_title}}--}}
                                                        <option value="{{$class->detail_account_id}}" {{($class->detail_account_id == $qualification->detail_account_id) ? 'Selected' : ''}}>{{$class->detail_account_title}}</option>
                                                    @endforeach
                                                </select>
                                            </td>
                                            <td>
                                                <input style="min-width: 160px;" type="text"
                                                       class="form-control fpDecimal"
                                                       name="student_detail[1][narration]"
                                                       id="narration_1" value="{{$qualification->narration}}"/>
                                            </td>

                                            <td>
                                                <input style="min-width: 50px;" type="text"
                                                       class="form-control fpDecimal"
                                                       name="student_detail[1][entry_user]"
                                                       id="entry_user_1" value="{{$emp_id->emp_id}}"/>
                                            </td>
                                            <td>
                                                <input style="min-width: 40px;" type="text"
                                                       class="form-control fpDecimal"
                                                       name="student_detail[1][dr]"
                                                       id="dr_1"  value="{{$qualification->dr}}"/>
                                            </td>
                                            <td>
                                                <input style="min-width: 40px;" type="text"
                                                       class="form-control fpDecimal"
                                                       name="student_detail[1][cr]"
                                                       id="cr_1" value="{{$qualification->cr}}"/>
                                            </td>
                                            <td>
                                                <a onclick="removeRow(this);" title="Remove" style="height:30px"
                                                   class="btn btn-xs btn-danger" href="javascript:void(0);">Remove</a>
                                                <!-- <a id="btnAddGrid" title="Add" style="height:30px" class="btn btn-xs btn-success" href="javascript:void(0);"><i data-feather="plus"></i></a> -->
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <div class="col-md-4"></div>
                            <div class="col-md-4"></div>
                            <div class="col-md-4" style="margin-left: 76rem;">
                                <div class='input-group' style="margin-top: 3px;">
                                    {{--                                        <input type="hidden" name="summerizeReport" value="summerizeReport">--}}
                                    <button type="submit" id="btn_loading" name="submit" class="btn btn-primary mb-2 d-lg-block m-l-15">
                                        <i
                                            class="fa fa-plus-circle"></i>Submit
                                    </button>
                                </div>

                            </div>
                        </form>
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
        {{--        ******************************************************************************************--}}
    @endif

    <!--Edit Package Modal -->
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
                                                @php  if (isset($student_id)) {$std_semester_list=DB::select("select semester_name,semester_id from semesters where semester_id in (select semester_id from student_semester_fee where student_id='$student_id')                                                        order by semester_id");}else {$std_semester_list=[];}@endphp
                                                <select id="P8671_SEMESTER_ID" name="P8671_SEMESTER_ID"
                                                        class="selectlist apex-item-select getsemesterfeeforeditpkg" size="1">
                                                    <option value="" selected="selected">&nbsp;Select</option>
                                                    @foreach ($std_semester_list as $item)
                                                        <option value="{{ $item->semester_id }}">&nbsp;{{ $item->semester_name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <form action="{{url('studentcenter/vouchers/add-fee-package')}}" method='Post'>
                            @csrf
                            <div class="table-responsive form-group col-md-12" style="margin-top: 1rem;">


                                <table id="tblSaleInvoice1" class="table table-striped table-bordered table-sm "
                                       style="text-align: center;">
                                    <thead>
                                    <tr align="center">
                                        <td style="width: 3px;"><a id="btnAddGrid" title="Add"
                                                                   class="btn btn-xs btn-success"
                                                                   href="javascript:void(0);">Add</a></td>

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

                                        <td style="width: 3px;"><a id="btnAddGrid" title="Add"
                                                                   class="btn btn-xs btn-success" href="javascript:void(0);">
                                                Add</a></td>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <input type="hidden" name="student_id" value="{{$student_id}}">

                                    @php
                                        if (isset($student_id)) {
                                            $fee_package_list_formodal=DB::table('student_semester_fee')->where('student_id',$student_id)->orderby('semester_id','ASC')->orderby('installment_no','ASC')->get();
                                        }else {
                                            $fee_package_list_formodal=[];
                                        }
                                    @endphp
                                    @foreach($fee_package_list_formodal as $data)
                                        <tr id="grid_row_1" data-row_id="1">
                                            <td>
                                                <a onclick="removeRow(this);" title="Remove" style="height:30px"
                                                   class="btn btn-xs btn-danger" href="javascript:void(0);">Remove</a>
                                                {{--                                                                                                                                     <a id="btnAddGrid" title="Add" style="height:30px" class="btn btn-xs btn-success" href="javascript:void(0);"><i data-feather="plus"></i></a> -->--}}
                                            </td>
                                            <td >
                                                <select class="custom-select form-control " required id="semester_1" name="student_detail[1][semester]">
                                                    <option value="" selected="selected"></option>
                                                    {{--                                                        <option>select</option>--}}
                                                    @foreach ($std_semester_list as $item)
                                                        <option value="{{ $item->semester_id }}" @if($data->semester_id==$item->semester_id) selected @endif>&nbsp;{{ $item->semester_name }}</option>
                                                    @endforeach
                                                </select>

                                            </td>
                                            <td>
                                                <input style="min-width: 160px;" type="text"
                                                       class="form-control fpDecimal"
                                                       name="student_detail[1][installment_no]"
                                                       id="installment_no_1" value="{{ $data->installment_no }}"/>
                                            </td>
                                            <td>
                                                <select class="custom-select form-control " required id="detail_account_id_1" name="student_detail[1][detail_account_id]"->
                                                    <option value="" selected="selected"></option>
                                                    {{--                                                        <option>select</option>--}}
                                                    @php
                                                        $detail_account_list=DB::table('detail_chart_of_accounts')->where('account_status','Active')->get();
                                                          $detail_account_list=DB::select("select detail_account_title,detail_account_id
                                                          from detail_chart_of_accounts
                                                          where detail_account_id in (Select detail_account_id from accounts_accessible_in_fee)
                                                          order by detail_account_title");

                                                    @endphp
                                                    @foreach ($detail_account_list as $item)
                                                        <option value="{{ $item->detail_account_id }}" @if($item->detail_account_id==$data->detail_account_id) selected @endif>&nbsp;{{ $item->detail_account_title }}</option>
                                                    @endforeach
                                                </select>
                                            </td>
                                            <td>
                                                <input style="min-width:50px;" type="date"
                                                       class="form-control fpDecimal"
                                                       name="student_detail[1][transaction_date]"
                                                       id="transaction_date_1" value="{{date('Y-m-d',strtotime($data->month))}}"/>
                                            </td>

                                            <td>
                                                <input style="min-width: 40px;" type="text"
                                                       class="form-control fpDecimal"
                                                       name="student_detail[1][amount]"
                                                       id="amount_1" value="{{ $data->amount }}"/>
                                            </td>
                                            <td>
                                                <a onclick="removeRow(this);" title="Remove" style="height:30px"
                                                   class="btn btn-xs btn-danger" href="javascript:void(0);">Remove</a>
                                                <!-- <a id="btnAddGrid" title="Add" style="height:30px" class="btn btn-xs btn-success" href="javascript:void(0);"><i data-feather="plus"></i></a> -->
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <div class="col-md-4"></div>
                            <div class="col-md-4"></div>
                            <div class="col-md-4" style="margin-left: 76rem;">
                                <div class='input-group' style="margin-top: 3px;">
                                    {{--                                        <input type="hidden" name="summerizeReport" value="summerizeReport">--}}
                                    <button type="submit" id="btn_loading" name="submit" class="btn btn-primary mb-2 d-lg-block m-l-15">
                                        <i
                                            class="fa fa-plus-circle"></i>Submit
                                    </button>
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
    <script src="{{ asset('public/assets/node_modules/wizard/jquery.steps.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/wizard/jquery.validate.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/sweetalert2/dist/sweetalert2.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/dropify/dist/js/dropify.min.js') }}"></script>

    <script src="{{ asset('public/assets/node_modules/inputmask/dist/min/jquery.inputmask.bundle.min.js') }}"></script>
    <script type="text/javascript" src="js/jquery-1.8.3.js"></script>
    <script type="text/javascript" src="js/jquery-ui-1.9.2.custom.js"></script>
    @if (isset($show_all_view))
        @if ($show_all_view == true)
            <script>
                $('.t-Body-title').show();
                $('.profiledata').show();
            </script>
        @endif
    @endif

    <script>


        //Student Fee Package Edit Package
        $(document).ready(function() {

            $(".add-rowfeepkg").click(function() {

                var add = '<tr>';
                add += '<td class="t-Report-cell" align="center" headers="CHECK$01">';
                add +=
                    '<input type="checkbox" name="record2" value="1" class="u-TF-item u-TF-item--checkbox row-selector" id="f01_0001" autocomplete="off" style="margin-left: -45px;">';
                add += '</td>';
                add += '<td class="t-Report-cell" headers="SEMESTER_ID">';
                add +=
                    ' <select name="f04" class="u-TF-item u-TF-item--select " id="f04_0001" autocomplete="off"><option value="1" selected="selected">I</option><option value="2">II</option><option value="3">III</option><option value="4">IV</option><option value="5">V</option><option value="6">VI</option><option value="7">VII</option><option value="8">VIII</option><option value="50">Electives</option></select>';
                add += '</td>';
                add += '<td class="t-Report-cell" align="center" headers="INSTALLMENT_NO">';
                add +=
                    ' <input type="text" name="f05" size="2" maxlength="2000" value="1" class="u-TF-item u-TF-item--text " style="text-align:center;" id="f05_0001" autocomplete="off">';
                add += ' </td>';
                add += '<td class="t-Report-cell" headers="DETAIL_ACCOUNT_ID">';
                add +=
                    ' <select name="f06" class="u-TF-item u-TF-item--select " id="f06_0001" autocomplete="off"><option value="" selected="selected">Select</option><option value="397">ELECTRICAL APPLIANCE FEE INCOME</option><option value="677">FEE RECEIVABLE - TRANSPORT</option><option value="574">HOSTEL DEPOSIT</option><option value="22">HOSTEL INCOME</option><option value="16">INSTALMENT PROCESSING FEE INCOME</option><option value="321">W.H.TAX EDUCATIONAL -236I</option></select>';
                add += '</td>';
                add += '<td class="t-Report-cell" headers="FOR_MONTH">';
                add += '<input type="date" name="" id="" style="width: 219px;">';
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
        $('#bank_voucher_tab').show();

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
    <script>
        $("#editpkgsubmitbtn").click(function() {
            $("#editpkgsubmitform").submit();
        });

        // Get Semester Fee By Semester id Modal
        $('.getsemesterfeeforeditpkg').on('change', function(e) {
            var semester_id = $(this).val();
            $('.semesteridvalshow').val(semester_id);
            // alert(status);
            $.ajax({
                url: "{{ route('get-semester-fee-by-semesterid-foreditpkg') }}",
                type: "POST",
                data: {
                    semester_id: semester_id,
                },
                success: function(data) {
                    // $('.substatusfilterlist').empty();
                    // $('.substatusfilterlist').append('<option value="">Select</option>');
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
    <script>
        var $grid_row = size = jQuery('#tbl_posts >tbody >tr').length + 2;

        $(document).on('click', '#btnAddGrid', function () {
            $html = '';
            $html += '<tr id="grid_row_' + $grid_row + '" data-row_id="' + $grid_row + '">';
            $html += '<td><a onclick="removeRow(this);" title="Remove" class="btn btn-xs btn-danger" href="javascript:void(0);">Remove</a></td>';
            $html += '</td>';
            $html += '<td>';
            $html += '<input  style="min-width: 100px;" type="date" class="form-control fPDecimal" name="student_detail[' + $grid_row + '][transaction_date]" id="transaction_date_' + $grid_row + '" value="" />';
            $html += '</td>';
            $html += '<td style="min-width: 150px;">';
            $html += '<div class="">';
            $html += '<select style="min-width: 150px;" onchange="GetFee(this);" class="form-control" id="semester_' + $grid_row + '"  data-row_id="' + $grid_row + '"    name="student_detail[' + $grid_row + '][semester]" required>';
            $html += '<option></option>';
            @foreach($semester as $class)
            <?php
                $semester_name = DB::select("select semester_name,semester_id from semesters where
                                semester_name='" .$class->semester."'")
                ?>
                @foreach ($semester_name as $key => $semesters)
                $html += '<option value="{{$semesters->semester_id}}">{{$semesters->semester_name}} </option>';
            // });
            @endforeach
                @endforeach
                $html += '</select>';
            $html += '</div>';
            $html += '</td>';
            // $html += '<td>';
            // $html += '<input  style="min-width: 100px;" type="text" class="form-control fPDecimal" name="student_detail[' + $grid_row + '][qualifications]" id="qualifications_' + $grid_row + '" value="" />';
            // $html += '</td>';
            $html += '<td style="min-width: 150px;">';
            $html += '<div class="">';
            $html += '<select style="min-width: 150px;" onchange="GetFee(this);" class="form-control" id="detail_account_id_' + $grid_row + '"  data-row_id="' + $grid_row + '"    name="student_detail[' + $grid_row + '][detail_account_id]" required>';
            $html += '<option></option>';
            @foreach($detail_account_id as $key => $class)
                $html += '<option value="{{$class->detail_account_id}}">{{$class->detail_account_title}} </option>';
            // });
            @endforeach
                $html += '</select>';
            $html += '</div>';
            $html += '</td>';
            // $html += '<td>';
            // $html += '<input  style="min-width: 100px;" type="number" class="form-control fPDecimal" name="student_detail[' + $grid_row + '][per]" id="per_' + $grid_row + '" value="" />';
            // $html += '</td>';
            $html += '<td>';
            $html += '<input  style="min-width: 100px;" type="text" class="form-control fPDecimal" name="student_detail[' + $grid_row + '][narration]" id="narration_' + $grid_row + '" value="" />';
            $html += '</td>';
            $html += '<td>';
            $html += '<input  style="min-width: 100px;" type="text" class="form-control fPDecimal" name="student_detail[' + $grid_row + '][entry_user]" id="entry_user_' + $grid_row + '" value="{{$emp_id->emp_id}}" />';
            $html += '</td>';
            $html += '<td>';
            $html += '<input  style="min-width: 100px;" type="text" class="form-control fPDecimal" name="student_detail[' + $grid_row + '][dr]" id="dr_' + $grid_row + '" value="" />';
            $html += '</td>';
            $html += '<td>';
            $html += '<input  style="min-width: 100px;" type="text" class="form-control fPDecimal" name="student_detail[' + $grid_row + '][cr]" id="cr_' + $grid_row + '" value="" />';
            $html += '</td>';

            // $html += '<td>';
            // $html += '<input  style="min-width: 100px;" type="text" class="form-control fPDecimal" name="student_detail[' + $grid_row + '][from_month]" id="from_month_' + $grid_row + '" value="" />';
            // $html += '</td>';

            $html += '<td><a onclick="removeRow(this);" title="Remove" class="btn btn-xs btn-danger" href="javascript:void(0);">Remove</a></td>';
            $html += '</tr>';

            $('#tblSaleInvoice tbody').append($html);
            // setFieldFormat();
            // $('#student_work_' + $grid_row).select2({width: 'resolve'});
            $grid_row++;
        });

        function removeRow($obj) {
            //console.log($obj);
            var $row_id = $($obj).parent().parent().data('row_id');
            $('#grid_row_' + $row_id).remove();
            // calculateTotal();
        }
    </script>
    <script>
        var $grid_row = size = jQuery('#tbl_posts >tbody >tr').length + 2;

        $(document).on('click', '#btnAddGrid', function () {
            $html = '';
            $html += '<tr id="grid_row_' + $grid_row + '" data-row_id="' + $grid_row + '">';
            $html += '<td><a onclick="removeRow(this);" title="Remove" class="btn btn-xs btn-danger" href="javascript:void(0);">Remove</a></td>';
            $html += '</td>';
            $html += '<td style="min-width: 150px;">';
            $html += '<div class="">';
            $html += '<select style="min-width: 150px;" onchange="GetFee(this);" class="form-control" id="semester_' + $grid_row + '"  data-row_id="' + $grid_row + '"    name="student_detail[' + $grid_row + '][semester]" required>';
            $html += '<option></option>';
            @foreach ($std_semester_list as $key => $semesters)
                $html += '<option value="{{$semesters->semester_id}}">{{$semesters->semester_name}} </option>';
            // });
            @endforeach
                $html += '</select>';
            $html += '</div>';
            $html += '</td>';
            $html += '<td>';
            $html += '<input  style="min-width: 100px;" type="text" class="form-control fPDecimal" name="student_detail[' + $grid_row + '][installment_no]" id="installment_no_' + $grid_row + '" value="" />';
            $html += '</td>';

            // $html += '<td>';
            // $html += '<input  style="min-width: 100px;" type="text" class="form-control fPDecimal" name="student_detail[' + $grid_row + '][qualifications]" id="qualifications_' + $grid_row + '" value="" />';
            // $html += '</td>';
            $html += '<td style="min-width: 150px;">';
            $html += '<div class="">';
            $html += '<select style="min-width: 150px;" onchange="GetFee(this);" class="form-control" id="detail_account_id_' + $grid_row + '"  data-row_id="' + $grid_row + '"    name="student_detail[' + $grid_row + '][detail_account_id]" required>';
            $html += '<option></option>';
            @php
                $detail_account_list=DB::table('detail_chart_of_accounts')->where('account_status','Active')->get();
                  $detail_account_list=DB::select("select detail_account_title,detail_account_id
                  from detail_chart_of_accounts
                  where detail_account_id in (Select detail_account_id from accounts_accessible_in_fee)
                  order by detail_account_title");

            @endphp
                @foreach($detail_account_list as $key => $class)
                $html += '<option value="{{$class->detail_account_id}}">{{$class->detail_account_title}} </option>';
            // });
            @endforeach
                $html += '</select>';
            $html += '</div>';
            $html += '</td>';
            // $html += '<td>';
            // $html += '<input  style="min-width: 100px;" type="number" class="form-control fPDecimal" name="student_detail[' + $grid_row + '][per]" id="per_' + $grid_row + '" value="" />';
            // $html += '</td>';
            $html += '<td>';
            $html += '<input  style="min-width: 100px;" type="date" class="form-control fPDecimal" name="student_detail[' + $grid_row + '][transaction_date]" id="transaction_date_' + $grid_row + '" value="" />';
            $html += '</td>';
            $html += '<td>';
            $html += '<input  style="min-width: 100px;" type="text" class="form-control fPDecimal" name="student_detail[' + $grid_row + '][amount]" id="amount_' + $grid_row + '" value="" />';
            $html += '</td>';

            // $html += '<td>';
            // $html += '<input  style="min-width: 100px;" type="text" class="form-control fPDecimal" name="student_detail[' + $grid_row + '][from_month]" id="from_month_' + $grid_row + '" value="" />';
            // $html += '</td>';

            $html += '<td><a onclick="removeRow(this);" title="Remove" class="btn btn-xs btn-danger" href="javascript:void(0);">Remove</a></td>';
            $html += '</tr>';

            $('#tblSaleInvoice1 tbody').append($html);
            // setFieldFormat();
            // $('#student_work_' + $grid_row).select2({width: 'resolve'});
            $grid_row++;
        });

        function removeRow($obj) {
            //console.log($obj);
            var $row_id = $($obj).parent().parent().data('row_id');
            $('#grid_row_' + $row_id).remove();
            // calculateTotal();
        }
    </script>
@endsection
