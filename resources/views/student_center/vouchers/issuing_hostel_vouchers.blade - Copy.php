@extends('layout.main')
@section('title', 'Issuing Hostel Voucher')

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
            font-weight: 500;
        }

        .t-Report-colHead {
            border: 1px solid #000;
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
            line-height: 3;
        }

        /* Style the buttons inside the tab */
        .tab button {
            background-color: white;
            float: left;
            border: 1px solid #00c292;
            outline: none;
            cursor: pointer;
            transition: 0.3s;
            font-size: 12px;
            color: #00c292;
        }

        ..tab button:hover {
            color: #333f4f;
            background: #fff;
            border: 1px solid rgba(59 89 152);
            transition: 0.8s;
            -webkit-transition-duration: 0.4s;
            transition-duration: 0.4s;
            box-shadow: 0 5px 5px 0 #343a40, 0 5px 5px 0 #343a40;
        }

        /* Change background color of buttons on hover */
        /* .tab button:hover {
                    color: #00c292;
                    background-color: white;
                } */

        /* Create an active/current tablink class */
        .tab button.active {
            border-bottom: 2px solid white;
            background-color: #00c292;
            color: white;
            box-shadow: 0 0 0 1px #0076df inset;
            font-weight: 500;
        }

        .tab button.active2 {
            border-bottom: 2px solid white;
            background-color: #00c292;
            color: white;
            box-shadow: 0 0 0 1px #0076df inset;
            font-weight: 500;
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
                <h4 class="text-themecolor" style="color: darkgreen;"><b>Issuing Hostel Voucher</b></h4>
            </div>
            <div class="col-md-7 align-self-center text-right">
                <div class="d-flex justify-content-end align-items-center">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item active">Issuing Hostel Voucher</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <div class="row" style="margin-top: 2rem;">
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
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body" style="background: white;">
                    <h6 style="color: #d22b67;" class="card-subtitle">This page is used to issue a bank voucher to student
                        against his/her outstanding hostel fee.
                        <br>You can also issue a voucher in advance.
                    </h6>
                    <hr>
                    <form action="{{ route('issuing-hostel-vouchers') }}" method="GET" style="margin-top: 15px;">
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group searchstudentclass">
                                    <input type="text" class="form-control inquiry_id_check keyupupperinput"
                                        id="search_student" name="search_student" placeholder="Search Student by ID"
                                        value="{{ isset($student_id) ? $student_id : '' }}" autocomplete="off">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <button type="submit" name="submitbtn" value="submitbtn" class="btn btn-clr"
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
                </div>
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
    </div>
    <div class="card">
        <div class="card-body profiledata">
            <div class="tab">
                <button class="tablinks active2 pr-4 pl-4" onclick="openCity(event, 'bank_voucher_tab')">Bank
                    Voucher</button>
                <button class="tablinks pr-4 pl-4" onclick="openCity(event, 'pending_balances_tab')">Pending
                    Balances</button>
                <button class="tablinks pr-4 pl-4" onclick="openCity(event, 'fee_ledger_tab')">Hostel Ledger</button>
                <button class="tablinks pr-4 pl-4" onclick="openCity(event, 'voucher_history_tab')">Vouchers
                    History</button>
            </div>

            <div id="bank_voucher_tab" class="tabcontent">
                @if ($generate_voucher_btn == true)
                    <form action="{{ url('studentcenter/vouchers/issuing-hostel-student-data') }}" method="get">
                        <div class="row">
                            <div class="col-md-10"></div>
                            <div class="col-md-2" style="margin-top:1.5rem; ">
                                <input type="hidden" name="student_id" value="{{ $student_id }}">
                                <td><input type="submit" name="submit" class="btn btn-clr" value="Generate Voucher"
                                        style="
                                        margin-bottom: 9px;
                                    ">
                                </td>
                            </div>
                        </div>
                    </form>
                    <div class="t-Region t-Region--hiddenOverflow a-Tabs-panel apex-rds-before apex-rds-element-selected"
                        id="R236401000676533575" role="tabpanel" aria-labelledby="R236401000676533575_tab"
                        aria-live="polite" aria-hidden="false" style="">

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
                                                            <th style="background:#343a40;color:white;"
                                                                class="t-Report-colHead" align="left" id="DESCRIPTION">
                                                                Description</th>
                                                            <th style="background:#343a40;color:white;text-align: end;text-align: end;"
                                                                class="t-Report-colHead" align="right" id="BALANCE">
                                                                Balance</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @php
                                                            if (isset($student_id)) {
                                                                $std_balance_get = DB::select(
                                                                    "select 'Hostel' as Description,nvl(sum(dr),0)-nvl(sum(cr),0) Balance from student_hostel_ledger where student_id='$student_id' and '$student_id' is not null",
                                                                );

                                                                // var_dump($std_balance_get[0]->balance);
                                                            }
                                                        @endphp
                                                        <tr>
                                                            <td class="t-Report-cell" headers="DESCRIPTION">
                                                                {{ isset($std_balance_get[0]->description) ? $std_balance_get[0]->description : '' }}
                                                            </td>
                                                            <td class="t-Report-cell" align="right" headers="BALANCE">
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
                @else
                    <form action="{{ route('issuing-student-hostel-voucher-apply-changes') }}" id="empForm"
                        method="post" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-body">
                                        {{-- Student Info Form --}}
                                        <h6 style="color: #d22b67;" class="card-subtitle">This page is used to issue a
                                            bank voucher to student against his/her outstanding hostel fee. You can also
                                            issue a voucher in advance without any outstanding balance.</h6>
                                        <hr>
                                        <div class="row">
                                            <div class="col-md-6 offset-6 text-right">
                                                <a href="{{ url('/studentcenter/vouchers/issuing-hostel-vouchers?_token=zbfMOTCNgwdkLOLaaBNSiaVt1uVO6WkahxqEwODS&search_student=' . $student_id . '&submitbtn=submitbtn') }}"
                                                    class="btn-xs btn btn-primary">Exit</a>

                                                @if ($voucher_generated == false)
                                                    {{-- <a href="#" class="btn-xs btn btn-danger"
                                                        id="delete-selected">Delete</a> --}}
                                                    <button type="submit" class="btn-xs btn btn-clr"
                                                        value="generate voucher" name="generate voucher">Apply
                                                        Changes</button>
                                                @endif

                                                @if ($voucher_generated == true && $voucher_no != null)
                                                    <a href="{{ url('/studentcenter/vouchers/' . encrypt($voucher_no) . '') }}/Hostel"
                                                        class="btn-xs btn btn-secondary" target="_blank">Print Voucher</a>
                                                @endif

                                            </div>

                                            @if ($voucher_generated == false)
                                                <div class="col-md-6">
                                                    <label>Bank Id</label>
                                                    <select class="custom-select form-control" name="bank_id" required>
                                                        @php
                                                            $student_info = DB::table('students_enrollment_report')
                                                                ->where('student_id', $student_id)
                                                                ->first();

                                                            $project_id = DB::select(
                                                                "select detail_account_title,detail_account_id
                                                                    from detail_chart_of_accounts
                                                                    where detail_account_id in (select bank_id from student_vouchers_banks where project_id='" .
                                                                    $student_info->project_id .
                                                                    "')",
                                                            );
                                                        @endphp
                                                        @foreach ($project_id as $project_ids)
                                                            <option value="{{ $project_ids->detail_account_id }}">
                                                                {{ $project_ids->detail_account_title }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>

                                                <div class="col-md-6 mb-3">
                                                    <label>Voucher No</label>
                                                    @if ($voucher_no != null)
                                                        <input type="text" name="voucher_no" class="form-control"
                                                            value="{{ $voucher_no }}" disabled>
                                                    @endif
                                                </div>

                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label>Payment method</label>
                                                        <select class=" custom-select form-control " id="paymentMethod"
                                                            name="payment_method" onchange="" required>
                                                            <option value="Voucher" selected>Voucher</option>
                                                            <option value="Cash">Cash</option>
                                                            <option value="Pay Order">Pay Order</option>
                                                            <option value="Cheque">Cheque</option>
                                                        </select>
                                                    </div>
                                                </div>

                                                <div class="col-md-4" id="instrumentno">
                                                    <label id="instrumentno_">Instrument No</label>
                                                    <div class='input-group mb-3'>
                                                        <input type='text' class="form-control" value=""
                                                            name="instrument_no" id="" disabled />
                                                        <div class="input-group-append">
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-md-4">
                                                    <label>Instrument Bank</label>
                                                    <div class='input-group mb-3'>
                                                        <input type='text' class="form-control" value=""
                                                            name="instrument_bank" id="intrument_bank" disabled />
                                                        <div class="input-group-append">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-12">
                                                    <label>General Remarks</label>
                                                    <div class='input-group mb-3'>
                                                        <input type='text' class="form-control" value=""
                                                            name="general_remarks" />
                                                        <div class="input-group-append">
                                                        </div>
                                                    </div>
                                                </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-4">
                                                <label>Entry Date:</label>
                                                <div class='input-group mb-3'>
                                                    <input type='date' class="form-control"
                                                        value="{{ date('Y-m-d') }}" readonly name="entry_date" />
                                                    <div class="input-group-append">
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-4">
                                                <label>Issued Date:</label>
                                                <div class='input-group mb-3'>
                                                    <input type='date' class="form-control"
                                                        value="{{ date('Y-m-d') }}" name="issued_date" />
                                                    <div class="input-group-append">
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-4">
                                                <label>Due Date:</label>
                                                <div class='input-group mb-3'>
                                                    @php
                                                        $date = strtotime('+7 day');
                                                    @endphp
                                                    <input type='date' class="form-control"
                                                        value="{{ date('Y-m-d', $date) }}" name="due_date" />
                                                    <div class="input-group-append">
                                                    </div>
                                                </div>
                                            </div>
                                        @else
                                            @php
                                                if ($voucher_no != null) {
                                                    $std_voucher_data = DB::table('student_bank_voucher_detail')
                                                        ->where('student_id', $student_id)
                                                        ->where('voucher_no', $voucher_no)
                                                        ->first();
                                                }
                                            @endphp
                                            <div class="col-md-6">
                                                <label>Bank Id</label>
                                                <select class="custom-select form-control" name="bank_id" required>
                                                    @php
                                                        $student_info = DB::table('students_enrollment_report')
                                                            ->where('student_id', $student_id)
                                                            ->first();

                                                        $project_id = DB::select(
                                                            "select detail_account_title,detail_account_id
                                                                    from detail_chart_of_accounts
                                                                    where detail_account_id in (select bank_id from student_vouchers_banks where project_id='" .
                                                                $student_info->project_id .
                                                                "')",
                                                        );
                                                    @endphp
                                                    @foreach ($project_id as $project_ids)
                                                        <option value="{{ $project_ids->detail_account_id }}"
                                                            @if (isset($std_voucher_data)) @if ($std_voucher_data->bank_id == $project_ids->detail_account_id) selected @endif
                                                            @endif
                                                            >{{ $project_ids->detail_account_title }}</option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            <div class="col-md-6 mb-3">
                                                <label>Voucher No</label>
                                                @if ($voucher_no != null)
                                                    <input type="text" name="voucher_no" class="form-control"
                                                        value="{{ $voucher_no }}" disabled>
                                                @endif
                                            </div>

                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label>Payment method</label>
                                                    <select class=" custom-select form-control " id="paymentMethod"
                                                        name="payment_method" onchange="" required>
                                                        <option value="Voucher"
                                                            @if (isset($std_voucher_data)) @if ($std_voucher_data->payment_method == 'Voucher') selected @endif
                                                            @endif>Voucher</option>
                                                        <option value="Cash"
                                                            @if (isset($std_voucher_data)) @if ($std_voucher_data->payment_method == 'Cash') selected @endif
                                                            @endif>Cash</option>
                                                        <option value="Pay Order"
                                                            @if (isset($std_voucher_data)) @if ($std_voucher_data->payment_method == 'Pay Order') selected @endif
                                                            @endif>Pay Order</option>
                                                        <option value="Cheque"
                                                            @if (isset($std_voucher_data)) @if ($std_voucher_data->payment_method == 'Cheque') selected @endif
                                                            @endif>Cheque</option>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col-md-4" id="instrumentno">
                                                <label id="instrumentno_">Instrument No</label>
                                                <div class='input-group mb-3'>
                                                    <input type='text' class="form-control"
                                                        @if (isset($std_voucher_data)) value="{{ $std_voucher_data->instrument_no }}" @endif
                                                        name="instrument_no" id="" disabled />
                                                    <div class="input-group-append">
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-4">
                                                <label>Instrument Bank</label>
                                                <div class='input-group mb-3'>
                                                    <input type='text' class="form-control"
                                                        @if (isset($std_voucher_data)) value="{{ $std_voucher_data->instrument_bank }}" @endif
                                                        name="instrument_bank" id="intrument_bank" disabled />
                                                    <div class="input-group-append">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <label>General Remarks</label>
                                                <div class='input-group mb-3'>
                                                    <input type='text' class="form-control"
                                                        @if (isset($std_voucher_data)) value="{{ $std_voucher_data->general_remarks }}" @endif
                                                        name="general_remarks" />
                                                    <div class="input-group-append">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-4">
                                                <label>Entry Date:</label>
                                                <div class='input-group mb-3'>
                                                    <input type='date' class="form-control"
                                                        @if (isset($std_voucher_data)) value="{{ date('Y-m-d', strtotime($std_voucher_data->entry_date)) }}" @endif
                                                        readonly name="entry_date" />
                                                    <div class="input-group-append">
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-4">
                                                <label>Issued Date:</label>
                                                <div class='input-group mb-3'>
                                                    <input type='date' class="form-control"
                                                        @if (isset($std_voucher_data)) value="{{ date('Y-m-d', strtotime($std_voucher_data->issue_date)) }}" @endif
                                                        name="issued_date" />
                                                    <div class="input-group-append">
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-4">
                                                <label>Due Date:</label>
                                                <div class='input-group mb-3'>
                                                    @php
                                                        $date = strtotime('+5 day');
                                                    @endphp
                                                    <input type='date' class="form-control"
                                                        @if (isset($std_voucher_data)) value="{{ date('Y-m-d', strtotime($std_voucher_data->due_date)) }}" @endif
                                                        name="due_date" />
                                                    <div class="input-group-append">
                                                    </div>
                                                </div>
                                            </div>
                @endif

            </div>
            <h4 class="card-title"></h4>
            <h6 class="card-subtitle"></h6>
            <input type="hidden" name="student_id" value="{{ $student_id }}">
        </div>
    </div>
    </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table color-table primary-table">
                            <thead>
                                <tr>
                                <tr>
                                    {{-- @if ($voucher_generated == false)
                                        <th width="50px"> </th>
                                    @endif --}}
                                    <th>Sno</th>
                                    <th>Student id</th>
                                    <th>Account</th>
                                    <th>Balance</th>
                                </tr>
                                </tr>
                            </thead>
                            <tbody>

                                @if ($voucher_no != null)
                                    <input type="hidden" name="voucher_no" value="{{ $voucher_no }}">
                                @endif

                                @php

                                    if ($voucher_no != null) {

                                        $std_balances = DB::select(
                                            "select
                                                            ROWIDTOCHAR(rowid) as id,
                                                            student_id,
                                                            bank_id,
                                                            issue_date,
                                                            due_date,
                                                            entry_Date,
                                                            sno,
                                                            a.detail_account_id,
                                                            (select detail_account_title from detail_chart_of_accounts where detail_account_id=a.detail_account_id)
account,
                                                            amount,
                                                            amount as amount_display
                                                            from student_bank_voucher_detail a
                                                            where student_id='" .
                                                $student_id .
                                                "'
                                                            and   voucher_no='" .
                                                $voucher_no .
                                                "'
                                                            and '" .
                                                $student_id .
                                                "' is not null
                                                            order by sno",
                                        );
                                    } else {
                                        $std_balances = [];
                                    }

                                    $voucher_total=0;
                                @endphp

                                @forelse ($std_balances as $key=>$row)
                                    <tr>
                                        {{-- @if ($voucher_generated == false)
                                            <td><input type="checkbox" class="delete-checkbox"
                                                    value="{{ $row->id }}"></td>
                                        @endif --}}
                                        <td>{{ ++$key }}</td>
                                        <td><input type="text" class="form-control" readonly name="student_id"
                                                value="{{ $student_id }}">
                                                <input type="hidden" class="form-control"
                                                name="detail_account_id[]" value="{{ $row->detail_account_id }}">
                                            </td>
                                        <td><input type="text" class="form-control" readonly
                                                name="" value="{{ $row->account }}"></td>
                                        <td><input type="text" class="form-control balance-input" name="balances[]" @if ($voucher_generated == true && $voucher_no != null) readonly @endif
                                                value="{{ $row->amount }}"></td>
                                    </tr>
                                    @php
                                         $voucher_total+=$row->amount;
                                    @endphp
                                @empty

                                @endforelse
                                    <tr>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td style="font-weight: 700;
                                        font-size: 20px;" id="voucher-total">{{ $voucher_total }}</td>
                                    </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </form>
    @endif
    </div>

    <div id="pending_balances_tab" class="tabcontent">
        <div class="t-Region t-Region--hiddenOverflow a-Tabs-panel apex-rds-before apex-rds-element-selected"
            id="R236401000676533575" role="tabpanel" aria-labelledby="R236401000676533575_tab" aria-live="polite"
            aria-hidden="false" style="">
            <div class="t-Region-header">
                <div class="t-Region-headerItems t-Region-headerItems--title">
                    <span class="t-Region-headerIcon"><span class="t-Icon " aria-hidden="true"></span></span>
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
                                    <table class="t-Report-report" aria-label="Current Balance" style="width: 100%">
                                        <thead>
                                            <tr>
                                                <th style="background:#343a40;color:white;" class="t-Report-colHead"
                                                    align="left" id="DESCRIPTION">
                                                    Account</th>
                                                <th style="background:#343a40;color:white;text-align: end;text-align: end;"
                                                    class="t-Report-colHead" align="right" id="BALANCE">
                                                    Balance</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @php
                                                if (isset($student_id)) {
                                                    //$std_balance_get = DB::select("select 'Account Fee' as Description,nvl(sum(dr),0)-nvl(sum(cr),0) Balance from student_ledger where student_id='$student_id' and '$student_id' is not null");

                                                    $pb = DB::select("select detail_account_id,
                                                                                (select detail_account_title from detail_chart_of_accounts
                                                                                 where detail_account_id=a.detail_account_id)
account,
                                                                                nvl(sum(dr),0)-nvl(sum(cr),0) as balance
                                                                                  from student_hostel_ledger1 a
                                                                                 where student_id='$student_id'
                                                                                and '$student_id' is not null
                                                                                 group by detail_account_id
                                                                                order by  detail_account_id");
                                                    $total_balance = 0;
                                                }
                                            @endphp

                                            @foreach ($pb as $row)
                                                <tr>
                                                    <td class="t-Report-cell" headers="DESCRIPTION">
                                                        {{ isset($row->account) ? $row->account : '' }}
                                                    </td>
                                                    <td class="t-Report-cell" align="right" headers="BALANCE">
                                                        {{ isset($row->balance) ? number_format($row->balance) : '' }}
                                                        @php
                                                            $total_balance += $row->balance;
                                                        @endphp

                                                    </td>
                                                </tr>
                                            @endforeach

                                            <tr>
                                                <td class="t-Report-cell" style="font-weight: 600;">
                                                    <b>Total</b>
                                                </td>
                                                <td class="t-Report-cell" style="font-weight: 600;text-align: end">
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
            id="R224100238082149529" role="tabpanel" aria-labelledby="R224100238082149529_tab" aria-live="polite"
            aria-hidden="false" style="">
            <div class="t-Region-header">
                <div class="t-Region-headerItems t-Region-headerItems--title">
                    <span class="t-Region-headerIcon"><span class="t-Icon " aria-hidden="true"></span></span>
                    <h2 class="t-Region-title" id="R224100238082149529_heading">Hostel Ledger</h2>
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
                                                <th style="background:#343a40;color:white;" class="t-Report-colHead"
                                                    align="left" id="TRANSACTION_DATE">TransDate&nbsp;&nbsp;</th>
                                                <th style="background:#343a40;color:white;" class="t-Report-colHead"
                                                    align="left" id="TRANSACTION_ID">TransID</th>

                                                <th style="background:#343a40;color:white;" class="t-Report-colHead"
                                                    align="left" id="NARRATION">
                                                    Narration</th>
                                                <th style="background:#343a40;color:white;" class="t-Report-colHead"
                                                    align="left" id="ACCOUNT">
                                                    Account</th>
                                                <th style="background:#343a40;color:white;text-align: end"
                                                    class="t-Report-colHead" align="right" id="DR">Dr
                                                </th>
                                                <th style="background:#343a40;color:white;text-align: end"
                                                    class="t-Report-colHead" align="right" id="CR">Cr
                                                </th>
                                                <th style="background:#343a40;color:white;text-align: end"
                                                    class="t-Report-colHead" align="right" id="BALANCE">
                                                    Balance</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @php
                                                if (isset($student_id)) {
                                                    $fee_ledger_list = DB::select("select
transaction_Date,transaction_id,narration,
semester_id,
(select semester_name from semesters where semester_id=a.semester_id)
as class,
detail_account_id,
(select detail_account_title from detail_chart_of_accounts
 where detail_account_id=a.detail_account_id) as account,
dr,
cr,
sum(nvl(dr,0)-nvl(cr,0)) over (order by transaction_date,transaction_id,semester_id,detail_account_id,narration,dr,cr) as balance
from student_hostel_ledger a
where student_id='$student_id'
and '$student_id' is not null
order by transaction_Date,transaction_id,semester_id,detail_account_id,narration,dr,cr
");
                                                } else {
                                                    $fee_ledger_list = [];
                                                }
                                                $dr_total = 0;
                                                $cr_total = 0;
                                            @endphp

                                            @forelse ($fee_ledger_list as $item)
                                                <tr>
                                                    <td class="t-Report-cell" headers="TRANSACTION_DATE">
                                                        {{ date('d-M-y', strtotime($item->transaction_date)) }}
                                                    </td>
                                                    <td class="t-Report-cell" headers="TRANSACTION_ID">
                                                        {{ $item->transaction_id }}</td>

                                                        <td class="t-Report-cell" headers="NARRATION">
                                                            @php
                                                            $entry['description'] = $item->narration; // Default assignment
                                                        
                                                            if (str_contains($item->narration, '00:00:00')) {
                                                                // Extract the date portion
                                                                if (preg_match('/\d{4}-\d{2}-\d{2}/', $item->narration, $matches)) {
                                                                    $formattedDate = \Carbon\Carbon::parse($matches[0])->format('d-M-Y');
                                                                    // Replace the date with the formatted date
                                                                    $entry['description'] = str_replace(
                                                                        $matches[0] . ' 00:00:00',
                                                                        $formattedDate,
                                                                        $item->narration
                                                                    );
                                                                }
                                                            }
                                                        @endphp
                                                            {{ $entry['description'] }}</td>
                                                    <td class="t-Report-cell" headers="ACCOUNT">

                                                        {{ $item->account }}
                                                    </td>
                                                    <td class="t-Report-cell" align="right" headers="DR">
                                                        {{ number_format($item->dr) }}
                                                        @php
                                                            $dr_total += $item->dr;
                                                            $cr_total += $item->cr;
                                                        @endphp
                                                    </td>
                                                    <td class="t-Report-cell" align="right" headers="CR">
                                                        {{ number_format($item->cr) }}
                                                    </td>
                                                    <td class="t-Report-cell" align="right" headers="BALANCE">
                                                        {{ number_format($item->balance) }}</td>
                                                </tr>
                                            @empty
                                            @endforelse
                                            <tr>
                                                <td class="t-Report-cell" style="font-weight: 600;">Total:
                                                </td>
                                                <td class="t-Report-cell"></td>
                                                <td class="t-Report-cell"></td>
                                                <td class="t-Report-cell"></td>
                                                <td class="t-Report-cell" style="font-weight: 600;text-align: end;">
                                                    {{ number_format($dr_total) }}</td>
                                                <td class="t-Report-cell" style="font-weight: 600;text-align: end;">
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

    <div id="voucher_history_tab" class="tabcontent">
        <div class="t-Region t-Region--hiddenOverflow a-Tabs-panel apex-rds-after apex-rds-element-selected"
            id="R237340729468374278" role="tabpanel" aria-labelledby="R237340729468374278_tab" aria-live="polite"
            aria-hidden="false" style="">
            <div class="t-Region-header">
                <div class="t-Region-headerItems t-Region-headerItems--title">
                    <span class="t-Region-headerIcon"><span class="t-Icon" aria-hidden="true"></span></span>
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

                                        @php

                                            if (isset($student_id)) {
                                                $voucher_history = DB::select("SELECT VOUCHER_NO
from student_bank_voucher_detail
where student_id='$student_id'
and ledger_type='Hostel Related'
and '$student_id' is not null
group by VOUCHER_NO
order by voucher_no asc");
                                            } else {
                                                $voucher_history = [];
                                            }
                                            $row_total = 0;
                                        @endphp

                                        @foreach ($voucher_history as $item)
                                            @php
                                                $record = DB::select("SELECT ENTRY_DATE,VOUCHER_NO,SNO,BANK_ID,ISSUE_DATE,DUE_DATE,status,
DETAIL_ACCOUNT_ID,Payment_method,
(select detail_account_title from detail_chart_of_accounts where detail_account_id=a.detail_account_id)
as Account,
AMOUNT,
(select emp_name from employees where emp_id=a.entry_user) as Entry_By,
Payment_Method
from student_bank_voucher_detail a
where student_id='$student_id'
and ledger_type='Hostel Related'
and voucher_no='$item->voucher_no'
and '$student_id' is not null
order by to_Date(entry_Date) desc,voucher_no desc,sno");

                                                $amountTotal = 0;
                                            @endphp
                                            <thead>
                                                <tr>
                                                    <th style="background:#343a40;color:white;" class="t-Report-colHead"
                                                        align="left" id="TRANSACTION_DATE">Entry Date</th>
                                                    <th style="background:#343a40;color:white;" class="t-Report-colHead"
                                                        align="left" id="TRANSACTION_ID">Payment Method</th>
                                                    <th style="background:#343a40;color:white;" class="t-Report-colHead"
                                                        align="left" id="VOUCHER_TYPE">Status</th>
                                                    <th style="background:#343a40;color:white;" class="t-Report-colHead"
                                                        align="left" id="OFFER_TYPE">Entry By</th>
                                                    <th style="background:#343a40;color:white;" class="t-Report-colHead"
                                                        align="left" id="NARRATION">
                                                        SNO</th>
                                                    <th style="background:#343a40;color:white;" class="t-Report-colHead"
                                                        align="left" id="ACCOUNT">
                                                        Issue Date</th>
                                                    <th style="background:#343a40;color:white;text-align: end"
                                                        class="t-Report-colHead" align="right" id="DR">Due Date
                                                    </th>
                                                    <th style="background:#343a40;color:white;text-align: end"
                                                        class="t-Report-colHead" align="right" id="CR">Account
                                                    </th>
                                                    <th style="background:#343a40;color:white;text-align: end"
                                                        class="t-Report-colHead" align="right" id="BALANCE">
                                                        Amount</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td colspan="9"><span><b>
                                                                <a href="{{ url('/studentcenter/vouchers/' . encrypt($item->voucher_no) . '') }}/Hostel"
                                                                    style="    color: white;
    font-size: 16px;"
                                                                    class="badge badge-purple p-10"
                                                                    target="_blank">{{ $item->voucher_no }}</a>

                                                            </b></span></td>
                                                </tr>

                                                @foreach ($record as $row)
                                                    @if ($item->voucher_no == $row->voucher_no)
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
                                                            <td class="t-Report-cell" align="right" headers="DR">
                                                                {{ date('d-M-y', strtotime($row->due_date)) }}
                                                            </td>
                                                            <td class="t-Report-cell" align="right" headers="CR">
                                                                {{ $row->account }}
                                                            </td>
                                                            <td class="t-Report-cell" align="right" headers="BALANCE">
                                                                {{ number_format($row->amount) }}
                                                                @php
                                                                    $amountTotal += $row->amount;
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
                                                    <td class="t-Report-cell" align="right" headers="DR">

                                                    </td>
                                                    <td class="t-Report-cell" align="right" headers="CR">

                                                    </td>
                                                    <td class="t-Report-cell" align="right" headers="BALANCE"
                                                        style="font-weight: 600;">
                                                        <strong>{{ number_format($amountTotal) }}</strong>
                                                        @php
                                                            $row_total += $amountTotal;
                                                        @endphp
                                                    </td>
                                                </tr>

                                            </tbody>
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
                                            <td class="t-Report-cell" align="right" headers="DR">

                                            </td>
                                            <td class="t-Report-cell" align="right" headers="CR">

                                            </td>
                                            <td class="t-Report-cell" align="right" headers="BALANCE"
                                                style="font-weight: 600;">
                                                <strong>{{ number_format($row_total) }}</strong>

                                            </td>
                                        </tr>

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

<script>
    $(document).ready(function () {
        function updateTotal() {
            let total = 0;
            $('.balance-input').each(function () {
                const value = parseFloat($(this).val());
                if (!isNaN(value)) {
                    total += value;
                }
            });
            $('#voucher-total').text(total); // Update the total with 2 decimal precision
        }

        // Trigger total update when input changes
        $(document).on('input', '.balance-input', function () {
            updateTotal();
        });

        // Calculate initial total on page load
        updateTotal();
    });
</script>
@endsection
