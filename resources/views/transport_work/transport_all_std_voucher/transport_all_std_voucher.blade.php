@extends('layout.main')
@section('title',' Student Transport Accounts')

@section('main')

    <style>
        .requiredstarcolor{
            color: red;
        }
        .buttondisabled {
            pointer-events: none;
            cursor: default;
        }
        .heading-blue {
            border-bottom: 1px solid #CCC;
            padding-bottom: 5px;
            margin-bottom: 5px;
            color: #2370c2;
            font-size: 20px;
            font-weight: 600 !important;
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
        .modalbtnstyle, .addrowbtn, .applychangesbtn, .closebtn{
            background: white;
            color: #006ed0;
            border: none;
            font-weight: 600;
            font-size: 0.7rem;
            line-height: 1.6rem;
            padding: 0.8rem 1.2rem;
        }
        .modalbtnstyle:hover{
            text-decoration: underline;
        }

        .addrowbtn:hover, .applychangesbtn:hover, .closebtn:hover {
            background-color: #fff;
            box-shadow: 0 0 0 1px rgb(0 0 0 / 15%) inset;
        }
.disabled{
    display: none;
}
        .modal-content {
            position: relative;
            display: flex;
            flex-direction: column;
            width: 1359px;
            pointer-events: auto;
            background-color: #fff;
            background-clip: padding-box;
            border: 1px solid rgba(0,0,0,.2);
            border-radius: 0.3rem;
            outline: 0;
        }
        .modal{
            padding-right: 870px !important;
        }
        .t-Report-cell, .t-Report-colHead {
            border: 1px solid #e6e6e6;
            padding: 8px 12px;
            font-size: 0.8rem;
        }
        .t-Report-colHead {
            border: 1px solid #e6e6e6;
            font-weight: 600;
            /* padding: 8px 52px; */
        }

        .t-Report-colHead2 {
            border: 1px solid #e6e6e6;
            padding: 8px 14px;
            font-weight: 500;
        }
        .t-Button{
            background-color: transparent;
            border: none;
            color: #0076df;
            font-size: 12.8px;
            line-height: 1.6rem;
            padding: 0.1rem 0.6rem;
            font-weight: 500;
        }

        .t-Button:hover{
            box-shadow: 0 0 0 1px rgb(0 0 0 / 15%) inset;
            color: #0076df;
            z-index: 100;
            outline: 0!important;
            border: none;
        }
        Button:focus{
            outline: 0!important;
        }
        /* .select2-container{
            width: 250px !important;
        } */
        .t-Button--danger {
            color: #f44336!important;
        }
        .selectlist{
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

        .t-Region-headerItems--title h2{
            border-bottom-right-radius: 0!important;
            border-bottom-left-radius: 0!important;
            border-bottom: 1px solid rgba(0,0,0,.075);
            width: 100%;
            font-size: 1.0rem;
            font-weight: 500;
            line-height: 2.4rem;
            display: flex;
            align-items: center;
        }
        table{
            width: 100%;
        }
        .voucherhistory_transporttable tr:last-child{
            font-weight: 400;
        }
        .studentledgertaxinfo{
            display: block;
            border: 1px solid rgba(0,0,0,.1);
            box-shadow: 0 2px 4px -2px rgb(0 0 0 / 8%);
            margin-bottom: 16px;
        }
        .studentledgertaxinfo table{
            width:99%;
            margin: 11px 8px 26px 9px;
        }
    </style>
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">Apply New Package</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                    <li class="breadcrumb-item active">Apply Package>


                </ol>
            </div>
        </div>
    </div>

    <div class="col-lg-12">
        <div class="card">
            <div class="card-body">

                <div class="row">
                    <div class="col-md-12">
                        {{--                        <button type="button" class="btn btn-primary float-right" style="margin:0.5em;"><a href="{{url('create_patient_treatment')}}/{{$searchpatient}}" type="button" class="btn btn-primary float-right">Add New Treatment</a></button>--}}
{{--                                                &nbsp;&nbsp; <button type="button" class="btn btn-primary float-right" style="margin:0.5em;"><a href="" type="button" class="btn btn-primary float-right">Add New Visit</a></button>_--}}
                        <h4 class="card-title">Apply Monthly Package</h4>
                        <form action="{{url('get_std_transport_history')}}" method="get">
                            {{--                                @csrf--}}
                            <div class="row">


                                <div class="col-md-8">
{{--                                    <td>{{$data[0]->name_display ?? ''}}</td>--}}
{{--                                    <input type="text" value="{{$data[0]->name_display ?? ''}}">--}}
                                    <label style="color: #2370c2;font-size: 18px;font-size: 18px;font-style: oblique;"><b>{{$data[0]->name_display ?? ''}}</b></label><br>
                                    <label style="color: #2370c2;font-size:18px;font-style: oblique;"><b>{{$data[0]->class ?? ''}}</b></label><br>
                                    <label style="color: #2370c2;font-size: 18px;font-style: oblique;"><b>{{$data[0]->admission_status ?? ''}}({{$data[0]->status ?? ''}})Hostel({{$data[0]->hostel_status ?? ''}})Transport({{$data[0]->transport_status ?? ''}})</b></label>
                                </div>

                                <div class="col-md-2">
                                    <label> Search Student </label>
                                    <div class='input-group mb-3'>
                                        <input type="text" class="form-control" required name="searchstd" pattern="^[0-9-( )]+$" id="searchstd">
                                    </div>
                                </div>

                                <div class="col-md-2">
                                    <div class='input-group' style="margin-top: 30px;">
                                        {{--                                        <input type="hidden" name="summerizeReport" value="summerizeReport">--}}
                                        <button type="submit" id="btn_loading" name="submit" class="btn btn-info mb-2 d-lg-block m-l-15">
                                            <i
                                                class="fa fa-plus-circle"></i>Search
                                        </button>
                                    </div>
                                </div>


                            </div>
{{--                            <div class="row">--}}
{{--                                <div class="col-md-8"></div>--}}
{{--                                <div class="col-md-4">--}}
{{--                                    <div class='input-group' style="margin-top: 30px;">--}}
{{--                                        --}}{{--                                        <input type="hidden" name="summerizeReport" value="summerizeReport">--}}
{{--                                        <button type="submit" id="btn_loading" name="submit" class="btn btn-info mb-2 d-lg-block m-l-15">--}}
{{--                                            <i--}}
{{--                                                class="fa fa-plus-circle"></i>Search--}}
{{--                                        </button>--}}
{{--                                    </div>--}}
{{--                                </div>--}}

{{--                            </div>--}}
                        </form>

                    </div>

                </div>
            </div>


        </div>
    </div>
{{--    </div>--}}

{{--    <div class="col-lg-12">--}}
{{--        <div class="card">--}}
{{--            <div class="card-body">--}}
{{--                <div class="row">--}}
{{--                    <div class="col-md-12">--}}
{{--                        <div class="card">--}}
                            <div class="row">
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
                <div class="card-body" style="background: #eeeeee;">
{{--                    <h4 class="text-themecolor heading-blue"><svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" fill="currentColor" class="bi bi-cash" viewBox="0 0 16 16">--}}
{{--                            <path d="M8 10a2 2 0 1 0 0-4 2 2 0 0 0 0 4z"></path>--}}
{{--                            <path d="M0 4a1 1 0 0 1 1-1h14a1 1 0 0 1 1 1v8a1 1 0 0 1-1 1H1a1 1 0 0 1-1-1V4zm3 0a2 2 0 0 1-2 2v4a2 2 0 0 1 2 2h10a2 2 0 0 1 2-2V6a2 2 0 0 1-2-2H3z"></path>--}}
{{--                        </svg>Student Ledger</h4>--}}
                    <h2><b>Student Ledger</b></h2>
                    <button type="button" class="btn btn-dark float-right" style="margin:0.5em;"><a href="{{url('generate_all_student_voucher')}}" type="button" class="btn btn-dark float-right">Generate Voucher</a></button>
{{--                    <span style="text-align: justify;color: maroon;margin-top: -5px;">This page is used to view and print student ledgers.</span>--}}
                </div>
                <div class="tab">
                    <button class="tablinks active2" onclick="openCity(event, 'combine_balance_tab')">Bank Voucher</button>
                    <button class="tablinks" onclick="openCity(event, 'free_ledger_tab')">Pending Balances</button>
                    <button class="tablinks" onclick="openCity(event, 'hostel_ledger_tab')">Transport Ledger</button>
                    <button class="tablinks" onclick="openCity(event, 'transport_ledger_tab')">Transport Fee Package</button>
                    <button class="tablinks" onclick="openCity(event, 'tax_info_tab')">Extra Transport Fee Package</button>
                    <button class="tablinks" onclick="openCity(event, 'deposit_info_tab')">Voucher History</button>
                </div>

                <div id="combine_balance_tab" class="tabcontent">
                    <div class="t-Region t-Region--hiddenOverflow a-Tabs-panel apex-rds-before apex-rds-element-selected" id="R236401000676533575" role="tabpanel" aria-labelledby="R236401000676533575_tab" aria-live="polite" aria-hidden="false" style="">
                        <div class="t-Region-header">
                            <div class="t-Region-headerItems t-Region-headerItems--title">
                                <span class="t-Region-headerIcon"><span class="t-Icon " aria-hidden="true"></span></span>
                                <h2 class="t-Region-title" id="R236401000676533575_heading">Bank Voucher</h2>
                            </div>
                            <div class="t-Region-headerItems t-Region-headerItems--buttons"><span class="js-maximizeButtonContainer"></span></div>
                        </div>
                        <div class="t-Region-bodyWrap">

                            <div class="t-Region-body">
                                <div id="report_236401000676533575_catch"><div class="t-Report t-Report--stretch t-Report--staticRowColors t-Report--rowHighlight" id="report_R236401000676533575" data-region-id="R236401000676533575">
                                        <div class="t-Report-wrap">

                                            <div class="t-Report-tableWrap">
                                                <form action="{{url('print_all_std_voucher')}}" id="empForm" class="validation-wizard wizard-circle" method="get" enctype="multipart/form-data">
                                                    @csrf()
                                                <table id=""
                                                       class="display nowrap table table-hover table-striped table-bordered"
                                                       cellspacing="0" width="100%">
                                                    <thead>

                                                    @if( $errors->first('leave_start') )
                                                        <div class="text-danger">
                                                            {{ $errors->first('leave_start') }}
                                                        </div>
                                                @endif
                                            </div>
                                        </div>
                                        <tr>

                                            <th>Account </th>
                                            <th>Amount</th>
                                            <th>Print</th>

                                        </tr>
                                        </thead>

                                        <tbody>


                                        @foreach( $print_vcno as $key => $row )

                                            <tr>
{{--                                                <td>{{\Carbon\Carbon::parse($row->entry_date)->format('j F, Y')}}</td>--}}
{{--                                                <td>{{$row->voucher_no}}</td>--}}
{{--                                                <td>{{ \Carbon\Carbon::parse($row->issue_date)->format('j F, Y') }}</td>--}}
{{--                                                <td>{{ \Carbon\Carbon::parse($row->due_date)->format('j F, Y') }}</td>--}}
{{--                                                <td>{{ $row->student_id }}</td>--}}
                                                <td><input type="text" class="form-control" name="detail_account_title" readonly value="{{ $acc_title[0]->detail_account_title ?? '' }}"></td>
                                                <td><input type="text" class="form-control" name="amount" readonly value="{{ $row->amount ?? '' }}">
                                                    <input type="hidden" name="std_name" value="{{$data[0]->name_display ?? ''}}">
                                                    <input type="hidden" name="semester" value="{{$data[0]->class ?? ''}}">
                                                    <input type="hidden" name="student_id" value="{{ $std_id ?? '' }}">
{{--                                                    <input type="hidden" name="detail_account_title" value="{{ $acc_title[0]->detail_account_title ?? '' }}">--}}
                                                </td>
                                                <td><button type="submit" class="btn btn-dark" name="submit" style="color: white;"  >Print</button></td>

{{--                                                --}}{{--                                    <td>--</td>--}}

{{--                                                <td>{{ $row->transaction_id ?? '--'}}</td>--}}
{{--                                                <td>{{ \Carbon\Carbon::parse($row->transaction_date)->format('j F, Y') ?? '--'}}</td>--}}

                                                {{--                                    <td>--</td>--}}

                                            </tr>
                                        @endforeach
                                        {{--                            @endif--}}


                                        </tbody>


                                        </table>
                                    </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div id="free_ledger_tab" class="tabcontent">
                    <div class="t-Region t-Region--hiddenOverflow a-Tabs-panel apex-rds-after apex-rds-element-selected" id="R224100238082149529" role="tabpanel" aria-labelledby="R224100238082149529_tab" aria-live="polite" aria-hidden="false" style="">
                        <div class="t-Region-header">
                            <div class="t-Region-headerItems t-Region-headerItems--title">
                                <span class="t-Region-headerIcon"><span class="t-Icon " aria-hidden="true"></span></span>
                                <h2 class="t-Region-title" id="R224100238082149529_heading">Pending Balances </h2>
                            </div>
                            <div class="t-Region-headerItems t-Region-headerItems--buttons"><span class="js-maximizeButtonContainer"></span></div>
                        </div>
                        <div class="t-Region-bodyWrap">
                            <div class="t-Region-body">
                                <div id="report_224100238082149529_catch"><div class="t-Report t-Report--stretch t-Report--staticRowColors t-Report--rowHighlight" id="report_R224100238082149529" data-region-id="R224100238082149529">
                                        <div class="t-Report-wrap">
                                            <div class="t-Report-tableWrap">
                                                <table id="example23"
                                                       class="display nowrap table table-hover table-striped table-bordered"
                                                       cellspacing="0" width="100%">
                                                    <thead>

                                                    @if( $errors->first('leave_start') )
                                                        <div class="text-danger">
                                                            {{ $errors->first('leave_start') }}
                                                        </div>
                                                @endif
                                            </div>
                                        </div>
                                        <tr>
                                            <th>Account </th>
                                            <th>Balance</th>
                                        </tr>
                                        </thead>

                                        <tbody>


                                                                                @foreach( $pending_balances as $key => $row )

                                        <tr>
                                            {{--                                                <td>{{\Carbon\Carbon::parse($row->entry_date)->format('j F, Y')}}</td>--}}
                                            {{--                                                <td>{{$row->voucher_no}}</td>--}}
                                            {{--                                                <td>{{ \Carbon\Carbon::parse($row->issue_date)->format('j F, Y') }}</td>--}}
                                            {{--                                                <td>{{ \Carbon\Carbon::parse($row->due_date)->format('j F, Y') }}</td>--}}
                                                                                            <td>{{ $row->account }}</td>
                                                                                            <td>{{ $row->balance }}</td>
{{--                                                                                            <td>{{ $row->status }}</td>--}}
{{--                                                                                            <td>{{$row->amount}}</td>--}}

                                            {{--                                                --}}{{--                                    <td>--</td>--}}

{{--                                                                                            <td>{{ $row->transaction_id ?? '--'}}</td>--}}
                                            {{--                                                <td>{{ \Carbon\Carbon::parse($row->transaction_date)->format('j F, Y') ?? '--'}}</td>--}}

                                            {{--                                    <td>--</td>--}}

                                        </tr>
                                                                                @endforeach
                                        {{--                            @endif--}}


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

                <div id="hostel_ledger_tab" class="tabcontent">
                    <div class="t-Region t-Region--hiddenOverflow a-Tabs-panel apex-rds-after apex-rds-element-selected" id="R237340729468374278" role="tabpanel" aria-labelledby="R237340729468374278_tab" aria-live="polite" aria-hidden="false" style="">
                        <div class="t-Region-header">
                            <div class="t-Region-headerItems t-Region-headerItems--title">
                                <span class="t-Region-headerIcon"><span class="t-Icon " aria-hidden="true"></span></span>
                                <h2 class="t-Region-title" id="R237340729468374278_heading">Transport Ledger</h2>
                            </div>
                            <div class="t-Region-headerItems t-Region-headerItems--buttons"><span class="js-maximizeButtonContainer"></span></div>
                        </div>
                        <div class="t-Region-bodyWrap">
                            <div class="t-Region-body">
                                <div id="report_237340729468374278_catch"><div class="t-Report t-Report--stretch t-Report--staticRowColors t-Report--rowHighlight" id="report_R237340729468374278" data-region-id="R237340729468374278">
                                        <div class="t-Report-wrap">
                                            <div class="t-Report-tableWrap">
                                                <table id="example23"
                                                       class="display nowrap table table-hover table-striped table-bordered"
                                                       cellspacing="0" width="100%">
                                                    <thead>

                                                    @if( $errors->first('leave_start') )
                                                        <div class="text-danger">
                                                            {{ $errors->first('leave_start') }}
                                                        </div>
                                                @endif
                                            </div>
                                        </div>
                                        <tr>
                                            <th>TransDate </th>
                                            <th>TransID </th>
                                            <th>Narration</th>
                                            <th> Account </th>
                                            <th>Dr </th>
                                            <th>Cr </th>
                                            <th>Balance</th>
{{--                                            <th>Amount</th>--}}
{{--                                            <th>Trans ID</th>--}}
{{--                                            <th>Trans Date</th>--}}
                                        </tr>
                                        </thead>

                                        <tbody>


                                                                                @foreach( $transport_ledgers as $key => $row )
{{----}}
                                        <tr>
                                            {{--                                                <td>{{\Carbon\Carbon::parse($row->entry_date)->format('j F, Y')}}</td>--}}
                                            {{--                                                <td>{{$row->voucher_no}}</td>--}}
                                            {{--                                                <td>{{ \Carbon\Carbon::parse($row->issue_date)->format('j F, Y') }}</td>--}}
                                            {{--                                                <td>{{ \Carbon\Carbon::parse($row->due_date)->format('j F, Y') }}</td>--}}
                                            <td>{{\Carbon\Carbon::parse($row->transaction_date)->format('j F, Y') ?? ''}}</td>
                                            <td>{{ $row->transaction_id ?? ''}}</td>
                                            <td>{{$row->narration ?? ''}}</td>
                                            <td>{{$row->account ?? ''}}</td>
                                            <td>{{ $row->dr  ?? ''}}</td>
                                            <td>{{$row->cr ?? ''}}</td>

                                            {{--                                                --}}{{--                                    <td>--</td>--}}
                                            <td>{{ $row->balance }}</td>
                                            {{--                                                <td>{{ \Carbon\Carbon::parse($row->transaction_date)->format('j F, Y') ?? '--'}}</td>--}}

                                            {{--                                    <td>--</td>--}}

                                        </tr>
                                                                                @endforeach
                                        {{--                            @endif--}}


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

                <div id="transport_ledger_tab" class="tabcontent">
                    <div class="t-Region t-Region--scrollBody a-Tabs-panel apex-rds-after apex-rds-element-selected" id="R208707569005432481" role="tabpanel" aria-labelledby="R208707569005432481_tab" aria-live="polite" aria-hidden="false" style="">
                        <div class="t-Region-header">
                            <div class="t-Region-headerItems t-Region-headerItems--title">
                                <span class="t-Region-headerIcon"><span class="t-Icon " aria-hidden="true"></span></span>
                                <h2 class="t-Region-title" id="R208707569005432481_heading">Transport Fee Package</h2>
                            </div>
                        </div>
                        <div class="t-Region-bodyWrap">
                            <div class="t-Region-buttons t-Region-buttons--top">
                                <div class="t-Region-buttons-left"></div>
                                <div class="t-Region-buttons-right"></div>
                            </div>
                            <div class="t-Region-body">
                                <div id="report_208707569005432481_catch"><div class="t-Report t-Report--stretch t-Report--staticRowColors t-Report--rowHighlight" id="report_R208707569005432481" data-region-id="R208707569005432481">
                                        <div class="t-Report-wrap">
                                            <div class="t-Report-tableWrap">
                                                <table id="example23"
                                                       class="display nowrap table table-hover table-striped table-bordered"
                                                       cellspacing="0" width="100%">
                                                    <thead>

                                                    @if( $errors->first('leave_start') )
                                                        <div class="text-danger">
                                                            {{ $errors->first('leave_start') }}
                                                        </div>
                                                @endif
                                            </div>
                                        </div>
                                        <tr>
                                            <th>Month </th>
                                            <th>For Month</th>
                                            <th>Semester </th>
                                            <th> Account </th>
                                            <th>Amount</th>
                                        </tr>
                                        </thead>

                                        <tbody>


                                                                                @foreach( $transport_fee_pacakge as $key => $row )

                                        <tr>
                                            {{--                                                <td>{{\Carbon\Carbon::parse($row->entry_date)->format('j F, Y')}}</td>--}}
                                            {{--                                                <td>{{$row->voucher_no}}</td>--}}
                                            {{--                                                <td>{{ \Carbon\Carbon::parse($row->issue_date)->format('j F, Y') }}</td>--}}
                                            {{--                                                <td>{{ \Carbon\Carbon::parse($row->due_date)->format('j F, Y') }}</td>--}}
                                                                                            <td>{{\Carbon\Carbon::parse($row->month)->format('j F, Y')}}</td>
                                                                                            <td>{{\Carbon\Carbon::parse($row->month)->format('j F, Y')}}</td>
                                                                                            <td>{{ $row->semester }}</td>
                                            <td>{{$row->account ?? ''}}</td>

                                            <td>{{$row->amount ?? ''}}</td>

{{--                                                --}}{{--                                    <td>--</td>--}}

                                            {{--                                                <td>{{ $row->transaction_id ?? '--'}}</td>--}}
                                            {{--                                                <td>{{ \Carbon\Carbon::parse($row->transaction_date)->format('j F, Y') ?? '--'}}</td>--}}

                                            {{--                                    <td>--</td>--}}

                                        </tr>
                                                                                @endforeach
                                        {{--                            @endif--}}


                                        </tbody>


                                        </table>
                                            </div>
                                        </div>
                                    </div></div>
                                {{-- <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%"><tbody><tr><td align="right"><button class="t-Button t-Button--icon t-Button--iconLeft t-Button--link t-Button--hot" type="button" id="B85605215531389480"><span class="t-Icon t-Icon--left fa fa-table-edit" aria-hidden="true"></span><span class="t-Button-label">Edit Package</span><span class="t-Icon t-Icon--right fa fa-table-edit" aria-hidden="true"></span></button></td></tr></tbody></table> --}}
                                <div style="display:flex; justify-content:flex-end; width:100%; padding:0;">
                                    <!-- modal -->
                                    <button type="button" class="modalbtnstyle">
                                        <i class="fa fa-print" aria-hidden="true"></i> Print Transport Ledger
                                    </button>
                                    <button type="button" class="modalbtnstyle">
                                        <i class="fa fa-print" aria-hidden="true"></i> Print Transport Ledger(LS)
                                    </button>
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
                                <span class="t-Region-headerIcon"><span class="t-Icon " aria-hidden="true"></span></span>
                                <h2 class="t-Region-title" id="R208707569005432481_heading">&nbsp;&nbsp; Tax Summary</h2>
                            </div>
                        </div>
                        <table id="example23"
                               class="display nowrap table table-hover table-striped table-bordered"
                               cellspacing="0" width="100%">
                            <thead>

                            @if( $errors->first('leave_start') )
                                <div class="text-danger">
                                    {{ $errors->first('leave_start') }}
                                </div>
                        @endif
                    </div>
                </div>
    <tr>
        <th>Entry Date</th>
        <th>Voucher No</th>
        <th>Issue Date</th>
        <th>Due Date </th>
        <th>Student ID</th>
        <th>Account </th>
        <th>Status</th>
        <th>Amount</th>
        <th>Trans ID</th>
        <th>Trans Date</th>
    </tr>
    </thead>

    <tbody>


    {{--                                        @foreach( $voucher_history as $key => $row )--}}

    <tr>
        {{--                                                <td>{{\Carbon\Carbon::parse($row->entry_date)->format('j F, Y')}}</td>--}}
        {{--                                                <td>{{$row->voucher_no}}</td>--}}
        {{--                                                <td>{{ \Carbon\Carbon::parse($row->issue_date)->format('j F, Y') }}</td>--}}
        {{--                                                <td>{{ \Carbon\Carbon::parse($row->due_date)->format('j F, Y') }}</td>--}}
        {{--                                                <td>{{ $row->student_id }}</td>--}}
        {{--                                                <td>{{ $row->ledger_type }}</td>--}}
        {{--                                                <td>{{ $row->status }}</td>--}}
        {{--                                                <td>{{$row->amount}}</td>--}}

        {{--                                                --}}{{--                                    <td>--</td>--}}

        {{--                                                <td>{{ $row->transaction_id ?? '--'}}</td>--}}
        {{--                                                <td>{{ \Carbon\Carbon::parse($row->transaction_date)->format('j F, Y') ?? '--'}}</td>--}}

        {{--                                    <td>--</td>--}}

    </tr>
    {{--                                        @endforeach--}}
    {{--                            @endif--}}


    </tbody>


    </table>

                    </div>
                </div>

                <div id="deposit_info_tab" class="tabcontent">
                    <div class="studentledgertaxinfo">
                        <div class="t-Region-header">
                            <div class="t-Region-headerItems t-Region-headerItems--title">
                                <span class="t-Region-headerIcon"><span class="t-Icon " aria-hidden="true"></span></span>
                                <h2 class="t-Region-title" id="R208707569005432481_heading">&nbsp;&nbsp; Voucher History </h2>
                            </div>
                        </div>
                        <table id="example23"
                               class="display nowrap table table-hover table-striped table-bordered"
                               cellspacing="0" width="100%">
                            <thead>

                            @if( $errors->first('leave_start') )
                                <div class="text-danger">
                                    {{ $errors->first('leave_start') }}
                                </div>
                        @endif
                    </div>
                </div>
    <tr>
        <th>Entry Date</th>
        <th>Payment Method</th>
        <th>Status</th>
        <th>Entry By</th>
        <th>Voucher No</th>
        <th>Issue Date</th>
        <th>Due Date </th>
        <th>Account </th>
        <th>Amount</th>
    </tr>
    </thead>

    <tbody>


                                            @foreach( $voucher_history as $key => $row )
{{----}}
    <tr>
        {{--                                                <td>{{\Carbon\Carbon::parse($row->entry_date)->format('j F, Y')}}</td>--}}
        {{--                                                <td>{{$row->voucher_no}}</td>--}}
        {{--                                                <td>{{ \Carbon\Carbon::parse($row->issue_date)->format('j F, Y') }}</td>--}}
        {{--                                                <td>{{ \Carbon\Carbon::parse($row->due_date)->format('j F, Y') }}</td>--}}
                                                        <td>{{\Carbon\Carbon::parse($row->entry_date)->format('j F, Y')}}</td>
                                                        <td>{{ $row->payment_method }}</td>
        @if($row->status == 'Pending' || $row->status == 'pending')
                                            <td style="color: #0D3459;font-size:15px;"><b>{{ $row->status }}</b></td>
            @else($row->status == 'Posted')
                                                        <td style="color: coral;font-size:15px;"><b>{{$row->status}}</b></td>
        @endif
                                                        <td>{{$row->entry_by}}</td>
                                                        <td>{{ $row->voucher_no }}</td>
                                                        <td>{{\Carbon\Carbon::parse($row->issue_date)->format('j F, Y')}}</td>
                                                        <td>{{\Carbon\Carbon::parse($row->due_date)->format('j F, Y')}}</td>
                                                        <td>{{ $row->account }}</td>
                                                        <td>{{ $row->amount }}</td>
        {{--                                                --}}{{--                                    <td>--</td>--}}

        {{--                                                <td>{{ $row->transaction_id ?? '--'}}</td>--}}
        {{--                                                <td>{{ \Carbon\Carbon::parse($row->transaction_date)->format('j F, Y') ?? '--'}}</td>--}}

        {{--                                    <td>--</td>--}}

    </tr>
                                            @endforeach
    {{--                            @endif--}}


    </tbody>


    </table>
                    </div>
{{--                    <div class="studentledgertaxinfo">--}}
{{--                        <div class="t-Region-header">--}}
{{--                            <div class="t-Region-headerItems t-Region-headerItems--title">--}}
{{--                                <span class="t-Region-headerIcon"><span class="t-Icon " aria-hidden="true"></span></span>--}}
{{--                                <h2 class="t-Region-title" id="R208707569005432481_heading">&nbsp;&nbsp; Hostel Deposit</h2>--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                        &nbsp;&nbsp;No data found.--}}
{{--                    </div>--}}
                </div>
            </div>
        </div>

    </div>
    {{-- </form> --}}

    <!--Extra Transport Fee Package Modal -->
    <div class="modal fade" id="extrahostelfeepkgModal" tabindex="-1" role="dialog" aria-labelledby="extrahostelfeepkgModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="extrahostelfeepkgModalLabel">Student Extra Transport Fee Package</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">

                    <table class="t-Report-report tablestudentextrahostelfee" aria-label="Student Extra Transport Fee Package">
                        <thead>
                        <tr>
                            <th abbr="Select Row" style="background:#000000;color:#FFFFFF;" class="t-Report-colHead" align="center" id="CHECK$01">
                                <input type="checkbox" id="selectAll" name="selectAll" value="1">
                            </th>
                            <th style="background:#000000;color:#FFFFFF;" class="t-Report-colHead" align="left">Trans Date</th>
                            <th style="background:#000000;color:#FFFFFF;" class="t-Report-colHead" align="left">Semester</th>
                            <th style="background:#000000;color:#FFFFFF;" class="t-Report-colHead" align="left">Detail Account</th>
                            <th style="background:#000000;color:#FFFFFF;" class="t-Report-colHead" align="left">Narration</th>
                            <th style="background:#000000;color:#FFFFFF;" class="t-Report-colHead" align="left">Entry User</th>
                            <th style="background:#000000;color:#FFFFFF;" class="t-Report-colHead" align="left">Dr</th>
                            <th style="background:#000000;color:#FFFFFF;" class="t-Report-colHead" align="left">Cr</th>
                        </tr></thead>
                        <tbody>
{{--                        <tr>--}}
{{--                            <td class="t-Report-cell" align="center" headers="CHECK$01">--}}
{{--                                <input type="checkbox" name="record" value="1" class="" id="record" style="margin-left: -19px;">--}}
{{--                            </td>--}}
{{--                            <td class="t-Report-cell" headers="TRANSACTION_DATE">--}}
{{--                                <input type="date" class="" name="transaction_date" id="transaction_date" style="width: 219px;">--}}
{{--                            </td>--}}
{{--                            <td class="t-Report-cell" headers="SEMESTER">I</td>--}}
{{--                            <td class="t-Report-cell" headers="DETAIL_ACCOUNT_ID">--}}
{{--                                <select name="f03" class="" id="f03_0001" autocomplete="off">--}}
{{--                                    <option value="" selected>Select</option>--}}
{{--                                    <option value="648">ADMISSION CONCESSION</option>--}}
{{--                                    <option value="337">ADMISSION FEE INCOME</option>--}}
{{--                                    <option value="2179">AMORTIZATION OF GOVERNMENT GRANT ON LOAN</option>--}}
{{--                                    <option value="339">ANNUAL CHARGES INCOME</option>--}}
{{--                                    <option value="401">ATTESTATION FEE INCOME</option>--}}
{{--                                    <option value="29">BAGH &amp; CFH INCOME</option>--}}
{{--                                    <option value="24">BANK PROFIT INTEREST INCOME</option>--}}
{{--                                    <option value="373">BENCH FEE INCOME</option>--}}
{{--                                    <option value="642">BROTHER SISTER CONCESSION</option>--}}
{{--                                    <option value="10">CERTIFICATE FEE INCOME</option>--}}
{{--                                    <option value="9">CLEARANCE FEE INCOME</option>--}}
{{--                                    <option value="375">COMPREHENSIVE EXAM FEE INCOME</option>--}}
{{--                                    <option value="36">CONFERENCE &amp; SEMINARS INCOME</option>--}}
{{--                                    <option value="395">CONSTITUENT CONTRIBUTION - PTC</option>--}}
{{--                                    <option value="396">CONSTITUENT CONTRIBUTION - SYNTHETIC</option>--}}
{{--                                    <option value="40">CONSTITUENT CONTRIBUTION - UIT INCOME</option>--}}
{{--                                    <option value="161">CONSULTANCY EXECUTIVE CLINICS</option>--}}
{{--                                    <option value="13">CONVOCATION INCOME</option>--}}
{{--                                    <option value="32">COURIER INCOME</option>--}}
{{--                                    <option value="575">DEGREE FEE INCOME</option>--}}
{{--                                    <option value="1017">DISCOUNTING INCOME LTR &amp; SD</option>--}}
{{--                                    <option value="402">DISCOUNTING LONG - TERM LOAN</option>--}}
{{--                                    <option value="399">DISCOUNTS ON STUDENT FACILITATION INCOME</option>--}}
{{--                                    <option value="376">DISSERTATION EVALUATION INCOME</option>--}}
{{--                                    <option value="1963">DIVIDEND INCOME</option>--}}
{{--                                    <option value="961">DROPOUT INCOME</option>--}}
{{--                                    <option value="397">ELECTRICAL APPLIANCE FEE INCOME</option>--}}
{{--                                    <option value="671">EMERGENCY TRANSPORT FEE INCOME</option>--}}
{{--                                    <option value="645">EMPLOYEE CHILD CONCESSION - HAMDARD GROUP</option>--}}
{{--                                    <option value="644">EMPLOYEE CHILD CONCESSION - HAMDARD UNIVERSITY</option>--}}
{{--                                    <option value="647">EMPLOYEE CONCESSION - HAMDARD GROUP</option>--}}
{{--                                    <option value="646">EMPLOYEE CONCESSION - HAMDARD UNIVERSITY</option>--}}
{{--                                    <option value="7">ENROLLMENT &amp; REGISTRATION INCOME</option>--}}
{{--                                    <option value="627">ENROLLMENT FEE DUPLICATE INCOME</option>--}}
{{--                                    <option value="626">EXAM FEE OTHER INCOME</option>--}}
{{--                                    <option value="47">EXAMINATION CHARGE EXPENSE </option>--}}
{{--                                    <option value="12">EXAMINATION CHARGE INCOME</option>--}}
{{--                                    <option value="403">EXCHANGE GAIN INCOME</option>--}}
{{--                                    <option value="6">FEE CONCESSIONS</option>--}}
{{--                                    <option value="5">FEE INCOME REFUNDS</option>--}}
{{--                                    <option value="822">FEE INCOME-NICT</option>--}}
{{--                                    <option value="1054">FEE TRANSFER &amp; ADDITIONS</option>--}}
{{--                                    <option value="1105">FINE FEE INCOME</option>--}}
{{--                                    <option value="2166">GAIN ON MODIFICATION</option>--}}
{{--                                    <option value="377">GEC EVALUATION FEE FOR 5 MEETINGS INCOME</option>--}}
{{--                                    <option value="650">GRANT CONCESSION</option><option value="26">GRANTS FROM HFP INCOME</option>--}}
{{--                                    <option value="27">GRANTS OTHER SOURCES INCOME</option>--}}
{{--                                    <option value="34">HAMDARD DENTAL HOSPITAL INCOME</option>--}}
{{--                                    <option value="641">HARDSHIP CONCESSION</option>--}}
{{--                                    <option value="371">HOSPITAL ATTACHMENT INCOME</option>--}}
{{--                                    <option value="574">HOSTEL DEPOSIT</option>--}}
{{--                                    <option value="22">HOSTEL INCOME</option>--}}
{{--                                    <option value="820">HOSTEL INCOME-NICT</option>--}}
{{--                                    <option value="643">HUSBAND WIFE CONCESSION</option>--}}
{{--                                    <option value="824">INCOME AGAINST DEFERRED GRANT</option>--}}
{{--                                    <option value="955">INCOME FROM MINERAL WATER</option>--}}
{{--                                    <option value="1471">INCOME FROM SPORTS ACTIVITIES</option>--}}
{{--                                    <option value="2323">INCOME FROM SPORTS ACTIVITIES</option>--}}
{{--                                    <option value="823">INCOME FROM TRADING INVESTMENT</option>--}}
{{--                                    <option value="16">INSTALMENT PROCESSING FEE INCOME</option>--}}
{{--                                    <option value="639">MERIT AWARD CONCESSION</option><option value="20">MISC INCOME FROM STUDENTS</option><option value="394">MISCELLANEOUS INCOME</option><option value="28">NICT SCHOLARSHIP &amp; GRANT</option><option value="38">OPD CHARGES - SHIFA UL MULK INCOME</option><option value="31">OPD HU GENERAL HOSPITAL INCOME</option><option value="651">OTHER CONCESSION</option><option value="11">PHOTOGRAPHY INCOME</option><option value="1102">PRIVILEGED PACKAGE CONCESSION</option><option value="825">PROFIT / LOSS ON SHARES CAPITAL</option><option value="653">PROFIT INCOME FROM ENDOWMENT FUND</option><option value="37">PROFIT ON DISPOSAL OF FIXED ASSETS</option><option value="230">PROVISION FOR FEE RECEIVABLE</option><option value="393">RENT INCOME</option><option value="39">RESEARCH PROJECT INCOME</option><option value="23">SALE OF PROSPECTUS INCOME</option><option value="35">SALES OF BOOKS &amp; JOURNAL INCOME</option><option value="1101">SCHOLAR PACKAGE CONCESSION</option><option value="640">SCHOLARSHIP CONCESSION</option><option value="573">SECURITY DEPOSIT</option><option value="649">SELF FINANCE CONCESSION</option><option value="25">SELF FINANCE INCOME</option><option value="14">SEMESTER CONTRIBUTION INCOME</option><option value="3">STUDENT FACILITATION INCOME</option><option value="1848">STUDENTS MEDICAL EXAMINATION RECEIPTS</option><option value="340">SUPERVISION FEE INCOME</option><option value="865">TDR PROFIT INTEREST INCOME</option><option value="372">TEACHING PRACTISE</option><option value="374">THESIS EXAMINATION &amp; VIVA INCOME</option><option value="389">THESIS SUPERVISION INCOME</option><option value="8">TRAINING OR WORKSHOP - INCOME</option><option value="15">TRANSCRIPTION FEE INCOME</option><option value="398">TRANSPORTATION FEE INCOME</option><option value="821">TRANSPORTATION INCOME-NICT</option><option value="2">TUITION FEE INCOME</option><option value="826">UNREALIZE GAIN OR LOSS</option><option value="1825">UNWINDING OF FINANCIAL ASSET INTEREST INCOME</option><option value="1192">VC QUOTA CONCESSION</option><option value="400">VERIFICATION FEE INCOME</option><option value="321">W.H.TAX EDUCATIONAL -236I</option>--}}
{{--                                </select>--}}
{{--                            </td>--}}
{{--                            <td class="t-Report-cell" headers="NARRATION">--}}
{{--                                <input type="text" name="f04" size="25" maxlength="2000" value="" class="" id="f04_0001" autocomplete="off">--}}
{{--                            </td>--}}
{{--                            <td class="t-Report-cell" headers="ENTRY_USER">--}}
{{--                                1005211--}}
{{--                            </td>--}}
{{--                            <td class="t-Report-cell" align="right" headers="DR">--}}
{{--                                <input type="text" name="f05" size="5" maxlength="2000" value="" class="" id="f05_0001" autocomplete="off">--}}
{{--                            </td>--}}
{{--                            <td class="t-Report-cell" align="right" headers="CR">--}}
{{--                                <input type="text" name="f06" size="5" maxlength="2000" value="" class="" id="f06_0001" autocomplete="off">--}}
{{--                            </td>--}}
{{--                        </tr>--}}
{{--                        <tr><td class="t-Report-cell" align="center" headers="CHECK$01"><b>Total</b></td><td class="t-Report-cell" headers="MONTH"><b>&nbsp;</b></td><td class="t-Report-cell" headers="FOR_MONTH"><b>&nbsp;</b></td><td class="t-Report-cell" headers="TRANSACTION_ID"><b>&nbsp;</b></td><td class="t-Report-cell" headers="SEMESTER_ID"><b>&nbsp;</b></td><td class="t-Report-cell" align="center" headers="INSTALLMENT_NO"><b>&nbsp;</b></td><td class="t-Report-cell" headers="DETAIL_ACCOUNT_ID"><b>&nbsp;</b></td><td class="t-Report-cell" align="right" headers="AMOUNT"><b></b></td></tr>--}}
                        </tbody>
                    </table>

                    <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%" style="margin-top: 12px;">
                        <tbody>
                        <tr>
                            <td align="left">
                                <button class="t-Button t-Button--icon t-Button--iconLeft t-Button--noUI t-Button--hot closebtn" type="button" id="B86153036916416235" data-dismiss="modal">
                                    <span class="t-Icon t-Icon--left fa fa-undo" aria-hidden="true" style="margin-right: 0.4rem;"></span>
                                    <span class="t-Button-label">Exit</span>
                                </button>
                            </td>
                            <td align="right">
                                <button class="t-Button t-Button--icon t-Button--iconLeft t-Button--noUI t-Button--danger t-Button--hot delete-row" type="button" id="B86151397895416232">
                                    <span class="t-Button-label"><span style="font-size: 11px;font-weight: bolder;">&#9587;</span>&nbsp; Delete</span>
                                </button>
                                <button class="t-Button t-Button--icon t-Button--iconLeft t-Button--noUI t-Button--hot" type="button" id="B86151813786416233"><span class="t-Icon t-Icon--left fa fa-save" aria-hidden="true"></span>
                                    <span class="t-Button-label">Apply Changes</span>
                                </button>
                                <button class="t-Button t-Button--icon t-Button--iconLeft t-Button--noUI t-Button--hot add-row" type="button" id="B86152265137416234">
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

    <!--Edit Package Modal -->
    <div class="modal fade" id="editpkgModal" tabindex="-1" role="dialog" aria-labelledby="editpkgModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editpkgModalLabel">Student Transport Package</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="t-Region-body">
                        <input type="hidden" id="P8671_V_STUDENT_ID" name="P8671_V_STUDENT_ID" value="3080-2022"><input type="hidden" data-for="P8671_V_STUDENT_ID" value="Ep5C9VslyRtO6GhU6afnnXNZtYnDDKoBKM7qu5IiP4Q0C7Fqgevl5clyiig-7Py0F2GyUw8Cr9zjyfhHVTmOGg"><div class="container">
                            <div class="row">
                                <div class="col col-12 apex-col-auto"><div class="t-Form-fieldContainer rel-col t-Form-fieldContainer--stretchInputs apex-item-wrapper apex-item-wrapper--select-list " id="P8671_SEMESTER_ID_CONTAINER"><div class="t-Form-labelContainer col col-2">

                                        </div>
                                        <div class="t-Form-inputContainer col col-10"><div class="t-Form-itemWrapper">
                                                Semester/Class
                                                <select id="P8671_SEMESTER_ID" name="P8671_SEMESTER_ID" class="selectlist apex-item-select" size="1">
                                                    <option value="" selected="selected">&nbsp;Select</option>
                                                    <option value="1">&nbsp;I</option>
                                                    <option value="2">&nbsp;II</option>
                                                    <option value="3">&nbsp;III</option>
                                                    <option value="4">&nbsp;IV</option>
                                                    <option value="5">&nbsp;V</option>
                                                    <option value="6">&nbsp;VI</option>
                                                    <option value="7">&nbsp;VII</option>
                                                    <option value="8">&nbsp;VIII</option>
                                                </select>

                                            </div><span id="P8671_SEMESTER_ID_error_placeholder" class="a-Form-error" data-template-id="1577972988889392221_ET"></span></div></div></div>
                            </div>
                        </div>
                        <div class="t-Report t-Report--stretch t-Report--staticRowColors t-Report--rowHighlight" id="report_R162960042107363486" data-region-id="R162960042107363486" style="margin-top: 9px;">
                            <div class="t-Report-wrap">
{{--                                <table class="t-Report-pagination" role="presentation"><tbody><tr><td></td></tr></tbody></table>--}}
                                <div class="t-Report-tableWrap">
                                    <table class="t-Report-report tablefeepkg" aria-label="Student Hostel Fee Package" style="width: 100%;">
                                        <thead>
                                        <tr>
                                            <th abbr="Select Row" style="background:#000000;color:#FFFFFF;" class="t-Report-colHead" align="center" id="CHECK$01">
                                                <input type="checkbox" id="selectAllfeepkg" name="selectAllfeepkg" value="1" autocomplete="off">
                                            </th>
                                            <th style="background:#000000;color:#FFFFFF;" class="t-Report-colHead" align="left" id="MONTH">Month</th>
                                            <th style="background:#000000;color:#FFFFFF;" class="t-Report-colHead" align="left" id="FOR_MONTH">For Month</th>
                                            <th style="background:#000000;color:#FFFFFF;" class="t-Report-colHead" align="left" id="TRANSACTION_ID">Trans ID</th>
                                            <th style="background:#000000;color:#FFFFFF;" class="t-Report-colHead" align="left" id="SEMESTER_ID">Semester</th>
                                            <th style="background:#000000;color:#FFFFFF;" class="t-Report-colHead" align="center" id="INSTALLMENT_NO">Sno</th>
                                            <th style="background:#000000;color:#FFFFFF;" class="t-Report-colHead" align="left" id="DETAIL_ACCOUNT_ID">Detail Account</th>
                                            <th style="background:#000000;color:#FFFFFF;" class="t-Report-colHead" align="right" id="AMOUNT">Amount</th>
                                        </tr>
                                        </thead>
                                        <tbody>

                                        <tr>
                                            <td class="t-Report-cell" align="center" headers="CHECK$01">
                                                <input type="checkbox" name="record2" value="1" class="u-TF-item u-TF-item--checkbox row-selector" id="f01_0001" autocomplete="off" style="margin-left: -24px;">
                                            </td>
                                            <td class="t-Report-cell" headers="MONTH">
                                                <input type="date" name="" id="" style="width: 219px;">
                                            </td>
                                            <td class="t-Report-cell" headers="FOR_MONTH">
                                                <input type="date" name="" id="" style="width: 219px;">
                                            </td>
                                            <td class="t-Report-cell" headers="TRANSACTION_ID">&nbsp;</td><td class="t-Report-cell" headers="SEMESTER_ID">
                                                <select name="f04" class="u-TF-item u-TF-item--select " id="f04_0001" autocomplete="off"><option value="1" selected="selected">I</option><option value="2">II</option><option value="3">III</option><option value="4">IV</option><option value="5">V</option><option value="6">VI</option><option value="7">VII</option><option value="8">VIII</option><option value="50">Electives</option></select>
                                            </td>
                                            <td class="t-Report-cell" align="center" headers="INSTALLMENT_NO">
                                                <input type="text" name="f05" size="2" maxlength="2000" value="1" class="u-TF-item u-TF-item--text " style="text-align:center;" id="f05_0001" autocomplete="off">
                                            </td>
                                            <td class="t-Report-cell" headers="DETAIL_ACCOUNT_ID">
                                                <select name="f06" class="u-TF-item u-TF-item--select " id="f06_0001" autocomplete="off"><option value="" selected="selected">Select</option><option value="397">ELECTRICAL APPLIANCE FEE INCOME</option><option value="677">FEE RECEIVABLE - TRANSPORT</option><option value="574">HOSTEL DEPOSIT</option><option value="22">HOSTEL INCOME</option><option value="16">INSTALMENT PROCESSING FEE INCOME</option><option value="321">W.H.TAX EDUCATIONAL -236I</option></select>
                                            </td>
                                            <td class="t-Report-cell" align="right" headers="AMOUNT">
                                                <input type="text" name="f07" size="8" maxlength="2000" value="" class="u-TF-item u-TF-item--text " style="text-align:right;" id="f07_0001" autocomplete="off"><input type="hidden" id="fcs_0001" name="fcs" value="7A44B58B80A34FAA1E7EA4D5CC2C0853E52CB71DE7F444D84739DA545BBDEA4CD79F4BF3A7424AB4D86D23145EE02DB6EE7C6C1A76AEEB5D036B10E35E92A52C" autocomplete="off"><input type="hidden" id="frowid_0001" name="frowid" value="AAATBUAAHAAHafLABe" autocomplete="off"><input type="hidden" id="fcud_0001" name="fcud" value="U" autocomplete="off">
                                            </td>
                                        </tr>

                                        <tr><td class="t-Report-cell" align="center" headers="CHECK$01"><b>Total</b></td><td class="t-Report-cell" headers="MONTH"><b>&nbsp;</b></td><td class="t-Report-cell" headers="FOR_MONTH"><b>&nbsp;</b></td><td class="t-Report-cell" headers="TRANSACTION_ID"><b>&nbsp;</b></td><td class="t-Report-cell" headers="SEMESTER_ID"><b>&nbsp;</b></td><td class="t-Report-cell" align="center" headers="INSTALLMENT_NO"><b>&nbsp;</b></td><td class="t-Report-cell" headers="DETAIL_ACCOUNT_ID"><b>&nbsp;</b></td><td class="t-Report-cell" align="right" headers="AMOUNT"><b></b></td></tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%" style="margin-top: 9px;">
                            <tbody>
                            <tr>
                                <td align="left">
                                    <button class="t-Button t-Button--icon t-Button--iconLeft t-Button--noUI t-Button--hot closebtn" type="button" id="B86153036916416235" data-dismiss="modal">
                                        <span class="t-Icon t-Icon--left fa fa-undo" aria-hidden="true" style="margin-right: 0.4rem;"></span>
                                        <span class="t-Button-label">Exit</span>
                                    </button>
                                </td>
                                <td align="right">
                                    <button class="t-Button t-Button--icon t-Button--iconLeft t-Button--noUI t-Button--danger t-Button--hot delete-rowfeepkg" type="button" id="B86151397895416232">
                                        <span class="t-Button-label"><span style="font-size: 11px;font-weight: bolder;">&#9587;</span>&nbsp; Delete</span>
                                    </button>
                                    <button class="t-Button t-Button--icon t-Button--iconLeft t-Button--noUI t-Button--hot" type="button" id="B86151813786416233"><span class="t-Icon t-Icon--left fa fa-save" aria-hidden="true"></span>
                                        <span class="t-Button-label">Apply Changes</span>
                                    </button>
                                    <button class="t-Button t-Button--icon t-Button--iconLeft t-Button--noUI t-Button--hot add-rowfeepkg" type="button" id="B86152265137416234">
                                        <span class="t-Icon t-Icon--left fa fa-plus-square" aria-hidden="true"></span>
                                        <span class="t-Button-label">Add Row</span>
                                    </button>
                                    {{-- <button class="t-Button t-Button--icon t-Button--iconLeft t-Button--noUI t-Button--hot" type="button" id="B86152611187416234">
                                        <span class="t-Icon t-Icon--left fa fa-plus-square" aria-hidden="true"></span>
                                        <span class="t-Button-label">Refresh From Batch</span>
                                    </button> --}}
                                </td>
                            </tr>
                            </tbody>
                        </table>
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

    <script>
        // $(document).ready(function() {
        //
        //     $(".international-inputmask").inputmask("+9(999)999-9999"),
        //
        //         // Basic
        //         $('.dropify').dropify();
        //
        //     //Disable previous days
        //     var dtToday = new Date();
        //
        //     var month = dtToday.getMonth() + 1;
        //     var day = dtToday.getDate();
        //     var year = dtToday.getFullYear();
        //     if(month < 10)
        //         month = '0' + month.toString();
        //     if(day < 10)
        //         day = '0' + day.toString();
        //
        //     var maxDate = year + '-' + month + '-' + day;
        //
        //     //alert(maxDate);
        //     $('#startDate').attr('min', maxDate);
        //     $('#endDate').attr('min', maxDate);
        //
        // });

        var form = $(".validation-wizard").show();

        $(".validation-wizard").steps({
            headerTag: "h6",
            bodyTag: "section",
            transitionEffect: "fade",
            titleTemplate: '<span class="step">#index#</span> #title#',
            labels: {
                finish: "Submit"
            },
            onStepChanging: function (event, currentIndex, newIndex) {
                return currentIndex > newIndex || !(3 === newIndex && Number($("#age-2").val()) < 18) && (currentIndex < newIndex && (form.find(".body:eq(" + newIndex + ") label.error").remove(), form.find(".body:eq(" + newIndex + ") .error").removeClass("error")), form.validate().settings.ignore = ":disabled,:hidden", form.valid())
            },
            onFinishing: function (event, currentIndex) {
                return form.validate().settings.ignore = ":disabled", form.valid()
            },
            onFinished: function (event, currentIndex) {
                //Swal.fire("Form Submitted!", "Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed lorem erat eleifend ex semper, lobortis purus sed.");
                $( "#empForm" ).submit();
            }
        }), $(".validation-wizard").validate({
            ignore: "input[type=hidden]",
            errorClass: "text-danger",
            successClass: "text-success",
            highlight: function (element, errorClass) {
                $(element).removeClass(errorClass)
            },
            unhighlight: function (element, errorClass) {
                $(element).removeClass(errorClass)
            },
            errorPlacement: function (error, element) {
                error.insertAfter(element)
            },
            rules: {
                email: {
                    email: !0
                }
            }
        })

        $("#searchBtn").click(function (){
            var searchInput = $("#search").val();

            if( searchInput.length > 2 ){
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

        $(document).ready(function(){

            $(".add-row").click(function(){
                var add = '<tr>';
                add+= '<td class="t-Report-cell" align="center" headers="CHECK$01"><input type="checkbox" name="record" style="margin-left: -19px;"></td>';
                add+= '<td class="t-Report-cell" headers="TRANSACTION_DATE"><input type="date" name="transaction_date" id="transaction_date" style="width: 219px;"></td>';
                add+= '<td class="t-Report-cell" headers="SEMESTER">I</td>';
                add+= '<td class="t-Report-cell" headers="DETAIL_ACCOUNT_ID"><select name="f03" id="f03_0001" autocomplete="off"><option value="" selected>Select</option>';
                add+= '<option value="648">ADMISSION CONCESSION</option>';
                add+= '<option value="337">ADMISSION FEE INCOME</option>';
                add+= '<option value="2179">AMORTIZATION OF GOVERNMENT GRANT ON LOAN</option>';
                add+= '<option value="339">ANNUAL CHARGES INCOME</option>';
                add+= '<option value="401">ATTESTATION FEE INCOME</option>';
                add+= '<option value="29">BAGH &amp; CFH INCOME</option>';
                add+= '<option value="24">BANK PROFIT INTEREST INCOME</option>';
                add+= '<option value="373">BENCH FEE INCOME</option>';
                add+= '<option value="642">BROTHER SISTER CONCESSION</option>';
                add+= '<option value="10">CERTIFICATE FEE INCOME</option>';
                add+= '<option value="9">CLEARANCE FEE INCOME</option>';
                add+= '<option value="375">COMPREHENSIVE EXAM FEE INCOME</option>';
                add+= '<option value="36">CONFERENCE &amp; SEMINARS INCOME</option>';
                add+= '<option value="395">CONSTITUENT CONTRIBUTION - PTC</option>';
                add+= '<option value="396">CONSTITUENT CONTRIBUTION - SYNTHETIC</option>';
                add+= '<option value="40">CONSTITUENT CONTRIBUTION - UIT INCOME</option>';
                add+= '<option value="161">CONSULTANCY EXECUTIVE CLINICS</option>';
                add+= '<option value="13">CONVOCATION INCOME</option>';
                add+= '<option value="32">COURIER INCOME</option>';
                add+= '<option value="575">DEGREE FEE INCOME</option>';
                add+= '<option value="1017">DISCOUNTING INCOME LTR &amp; SD</option>';
                add+= '<option value="402">DISCOUNTING LONG - TERM LOAN</option>';
                add+= '<option value="399">DISCOUNTS ON STUDENT FACILITATION INCOME</option>';
                add+= '<option value="376">DISSERTATION EVALUATION INCOME</option>';
                add+= '<option value="1963">DIVIDEND INCOME</option>';
                add+= '<option value="961">DROPOUT INCOME</option>';
                add+= '<option value="397">ELECTRICAL APPLIANCE FEE INCOME</option>';
                add+= '<option value="671">EMERGENCY TRANSPORT FEE INCOME</option>';
                add+= '<option value="645">EMPLOYEE CHILD CONCESSION - HAMDARD GROUP</option>';
                add+= '<option value="644">EMPLOYEE CHILD CONCESSION - HAMDARD UNIVERSITY</option>';
                add+= '<option value="647">EMPLOYEE CONCESSION - HAMDARD GROUP</option>';
                add+= '<option value="646">EMPLOYEE CONCESSION - HAMDARD UNIVERSITY</option>';
                add+= '<option value="7">ENROLLMENT &amp; REGISTRATION INCOME</option>';
                add+= '<option value="627">ENROLLMENT FEE DUPLICATE INCOME</option>';
                add+= '<option value="626">EXAM FEE OTHER INCOME</option>';
                add+= '<option value="47">EXAMINATION CHARGE EXPENSE </option>';
                add+= '<option value="12">EXAMINATION CHARGE INCOME</option>';
                add+= '<option value="403">EXCHANGE GAIN INCOME</option>';
                add+= '<option value="6">FEE CONCESSIONS</option>';
                add+= '<option value="5">FEE INCOME REFUNDS</option>';
                add+= '<option value="822">FEE INCOME-NICT</option>';
                add+= '<option value="1054">FEE TRANSFER &amp; ADDITIONS</option>';
                add+= '<option value="1105">FINE FEE INCOME</option>';
                add+= '<option value="2166">GAIN ON MODIFICATION</option>';
                add+= '<option value="377">GEC EVALUATION FEE FOR 5 MEETINGS INCOME</option>';
                add+= '<option value="650">GRANT CONCESSION</option><option value="26">GRANTS FROM HFP INCOME</option>';
                add+= '<option value="27">GRANTS OTHER SOURCES INCOME</option>';
                add+= '<option value="34">HAMDARD DENTAL HOSPITAL INCOME</option>';
                add+= '<option value="641">HARDSHIP CONCESSION</option>';
                add+= '<option value="371">HOSPITAL ATTACHMENT INCOME</option>';
                add+= '<option value="574">HOSTEL DEPOSIT</option>';
                add+= '<option value="22">HOSTEL INCOME</option>';
                add+= '<option value="820">HOSTEL INCOME-NICT</option>';
                add+= '<option value="643">HUSBAND WIFE CONCESSION</option>';
                add+= '<option value="824">INCOME AGAINST DEFERRED GRANT</option>';
                add+= '<option value="955">INCOME FROM MINERAL WATER</option>';
                add+= '<option value="1471">INCOME FROM SPORTS ACTIVITIES</option>';
                add+= '<option value="2323">INCOME FROM SPORTS ACTIVITIES</option>';
                add+= '<option value="823">INCOME FROM TRADING INVESTMENT</option>';
                add+= '<option value="16">INSTALMENT PROCESSING FEE INCOME</option>';
                add+= '<option value="639">MERIT AWARD CONCESSION</option><option value="20">MISC INCOME FROM STUDENTS</option><option value="394">MISCELLANEOUS INCOME</option><option value="28">NICT SCHOLARSHIP &amp; GRANT</option><option value="38">OPD CHARGES - SHIFA UL MULK INCOME</option><option value="31">OPD HU GENERAL HOSPITAL INCOME</option><option value="651">OTHER CONCESSION</option><option value="11">PHOTOGRAPHY INCOME</option><option value="1102">PRIVILEGED PACKAGE CONCESSION</option><option value="825">PROFIT / LOSS ON SHARES CAPITAL</option><option value="653">PROFIT INCOME FROM ENDOWMENT FUND</option><option value="37">PROFIT ON DISPOSAL OF FIXED ASSETS</option><option value="230">PROVISION FOR FEE RECEIVABLE</option><option value="393">RENT INCOME</option><option value="39">RESEARCH PROJECT INCOME</option><option value="23">SALE OF PROSPECTUS INCOME</option><option value="35">SALES OF BOOKS &amp; JOURNAL INCOME</option><option value="1101">SCHOLAR PACKAGE CONCESSION</option><option value="640">SCHOLARSHIP CONCESSION</option><option value="573">SECURITY DEPOSIT</option><option value="649">SELF FINANCE CONCESSION</option><option value="25">SELF FINANCE INCOME</option><option value="14">SEMESTER CONTRIBUTION INCOME</option><option value="3">STUDENT FACILITATION INCOME</option><option value="1848">STUDENTS MEDICAL EXAMINATION RECEIPTS</option><option value="340">SUPERVISION FEE INCOME</option><option value="865">TDR PROFIT INTEREST INCOME</option><option value="372">TEACHING PRACTISE</option><option value="374">THESIS EXAMINATION &amp; VIVA INCOME</option><option value="389">THESIS SUPERVISION INCOME</option><option value="8">TRAINING OR WORKSHOP - INCOME</option><option value="15">TRANSCRIPTION FEE INCOME</option><option value="398">TRANSPORTATION FEE INCOME</option><option value="821">TRANSPORTATION INCOME-NICT</option><option value="2">TUITION FEE INCOME</option><option value="826">UNREALIZE GAIN OR LOSS</option><option value="1825">UNWINDING OF FINANCIAL ASSET INTEREST INCOME</option><option value="1192">VC QUOTA CONCESSION</option><option value="400">VERIFICATION FEE INCOME</option><option value="321">W.H.TAX EDUCATIONAL -236I</option>';
                add+= '</select>';
                add+= '</td>';
                add+= '<td class="t-Report-cell" headers="NARRATION">';
                add+= ' <input type="text" name="f04" size="25" maxlength="2000" value="" id="f04_0001" autocomplete="off">';
                add+= '</td>';
                add+= '<td class="t-Report-cell" headers="ENTRY_USER">1005211</td>';
                add+= '<td class="t-Report-cell" align="right" headers="DR"><input type="text" name="f05" size="5" maxlength="2000" value="" id="f05_0001" autocomplete="off"></td>';
                add+= '<td class="t-Report-cell" align="right" headers="CR">';
                add+= '<input type="text" name="f06" size="5" maxlength="2000" value="" id="f06_0001" autocomplete="off">';
                add+= '</td>';
                add+= '</tr>';
                $(".tablestudentextrahostelfee tbody").find("tr:last").before(add);
            });

            // Find and remove selected table rows
            $(".delete-row").click(function(){
                $(".tablestudentextrahostelfee tbody").find('input[name="record"]').each(function(){
                    if($(this).is(":checked")){
                        $(this).parents("tr").remove();
                    }
                });
            });
        });

        $(':checkbox[name=selectAll]').click (function () {
            $(':checkbox[name=record]').prop('checked', this.checked);
        });

        //Transport Fee Package Edit Package
        $(document).ready(function(){

            $(".add-rowfeepkg").click(function(){

                var add = '<tr>';
                add+= '<td class="t-Report-cell" align="center" headers="CHECK$01">';
                add+= '<input type="checkbox" name="record2" value="1" class="u-TF-item u-TF-item--checkbox row-selector" id="f01_0001" autocomplete="off" style="margin-left: -24px;">';
                add+= '</td>';
                add+= '<td class="t-Report-cell" headers="MONTH">';
                add+= '<input type="date" name="" id="" style="width: 219px;">';
                add+= '</td>';
                add+= '<td class="t-Report-cell" headers="FOR_MONTH">';
                add+= '<input type="date" name="" id="" style="width: 219px;">';
                add+= '</td>';
                add+= '<td class="t-Report-cell" headers="TRANSACTION_ID">&nbsp;</td><td class="t-Report-cell" headers="SEMESTER_ID">';
                add+= ' <select name="f04" class="u-TF-item u-TF-item--select " id="f04_0001" autocomplete="off"><option value="1" selected="selected">I</option><option value="2">II</option><option value="3">III</option><option value="4">IV</option><option value="5">V</option><option value="6">VI</option><option value="7">VII</option><option value="8">VIII</option><option value="50">Electives</option></select>';
                add+= '</td>';
                add+= '<td class="t-Report-cell" align="center" headers="INSTALLMENT_NO">';
                add+= ' <input type="text" name="f05" size="2" maxlength="2000" value="1" class="u-TF-item u-TF-item--text " style="text-align:center;" id="f05_0001" autocomplete="off">';
                add+= ' </td>';
                add+= '<td class="t-Report-cell" headers="DETAIL_ACCOUNT_ID">';
                add+= ' <select name="f06" class="u-TF-item u-TF-item--select " id="f06_0001" autocomplete="off"><option value="" selected="selected">Select</option><option value="397">ELECTRICAL APPLIANCE FEE INCOME</option><option value="677">FEE RECEIVABLE - TRANSPORT</option><option value="574">HOSTEL DEPOSIT</option><option value="22">HOSTEL INCOME</option><option value="16">INSTALMENT PROCESSING FEE INCOME</option><option value="321">W.H.TAX EDUCATIONAL -236I</option></select>';
                add+= '</td>';
                add+= ' <td class="t-Report-cell" align="right" headers="AMOUNT">';
                add+= '<input type="text" name="f07" size="8" maxlength="2000" value="" class="u-TF-item u-TF-item--text " style="text-align:right;" id="f07_0001" autocomplete="off"><input type="hidden" id="fcs_0001" name="fcs" value="7A44B58B80A34FAA1E7EA4D5CC2C0853E52CB71DE7F444D84739DA545BBDEA4CD79F4BF3A7424AB4D86D23145EE02DB6EE7C6C1A76AEEB5D036B10E35E92A52C" autocomplete="off"><input type="hidden" id="frowid_0001" name="frowid" value="AAATBUAAHAAHafLABe" autocomplete="off"><input type="hidden" id="fcud_0001" name="fcud" value="U" autocomplete="off">';
                add+= '</td>';
                add+= '</tr>';
                $(".tablefeepkg tbody").find("tr:last").before(add);
            });

            // Find and remove selected table rows
            $(".delete-rowfeepkg").click(function(){
                $(".tablefeepkg tbody").find('input[name="record2"]').each(function(){
                    if($(this).is(":checked")){
                        $(this).parents("tr").remove();
                    }
                });
            });
        });

        $(':checkbox[name=selectAllfeepkg]').click (function () {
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
    <script>

        // MAterial Date picker
        $('#mdate').bootstrapMaterialDatePicker({weekStart: 0, time: false});
        $('#date-format').bootstrapMaterialDatePicker({format: 'dddd DD MMMM YYYY - HH:mm'});
        $('#min-date').bootstrapMaterialDatePicker({format: 'DD/MM/YYYY HH:mm', minDate: new Date()});

        $(document).ready(function () {
            // responsive table

            $('#example23').DataTable({
                responsive: true,
                dom: 'Bfrtip',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });
            $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass('btn btn-primary mr-1');
        });
    </script>
@endsection
