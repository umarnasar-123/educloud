@extends('layout.finance_main')
@section('title', 'Financial Statements')

@section('main')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">

    <style>
        div#ui-datepicker-div {
            width: 350px;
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

        span.select2.select2-container.select2-container--default.select2-container--above.select2-container--focus {
            width: 518.312px;
        }

        .font-weight-bold {
            font-weight: 600 !important;
        }

        .dataTables_scrollHeadInner table {
            width: 100% !important;
            max-width: 100% !important;
        }

        #example23_filter input.form-control.form-control-sm {
            border: 1px solid black;
        }

        table#example23 {
            width: 100% !important;
        }

        .dataTables_scrollHeadInner {
            width: 100% !important;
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

        #trial_balance_report thead tr th {
            border: 1px solid #fff !important;
            background: #333f4f !important;
            color: #fff !important;
            font-size: 10px !important;
            padding: 5px;
            font-weight: 600;
        }

        #trial_balance_report tbody tr td {
            border: 1px solid #333F4F !important;
            font-size: 9px;
            padding: 5px;
            font-weight: 600;
        }

        table#trial_balance_report th {
            padding: 5px;
        }
    </style>

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">@yield('title')</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item active"><a href="{{ route('vt-list') }}">@yield('title')</a></li>
                </ol>
                {{-- <a href="{{ route('vt-form') }}" class="btn btn-success  d-lg-block m-l-15">
                    <i class="fa fa-plus-circle"></i> Create Voucher Type</a> --}}
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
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
            <div class="card">

                <div class="card-body">
                    <div class="p-3 text-center">
                        {{-- <h2 class="text-center title">HAMDARD UNIVERSITY</h2> --}}
                        {{-- <h4 style="font-size: 20px;" class="title font-weight-bold badge badge-success ">@yield('title') --}}
                        <h4 style="font-size: 20px;" class="title font-weight-bold badge badge-success ">TRIAL BALANCE</h4>
                        </h4>
                    </div>

                    {{-- container --}}

                    <div class="">
                        <form action="{{ url('/acc/reports/financial/statements') }}" method="GET" target="_self"
                            id="myForm">

                            <input type="hidden" id="submitpdf_sub_gl_btn" name="submitpdf_sub_gl_btn" value="">
                            <input type="hidden" id="submitbtn" name="submitbtn" value="">

                            <!-- Company Code Row -->
                            <div class="row mb-2 align-items-center border py-2 rounded"
                                style="border-bottom: 10px solid #16365c !important;">
                                <div class="col-md-2">
                                    <h6 class="mb-0 font-weight-bold">Company Code</h6>
                                </div>
                                <div class="col-md-4">
                                    @php
                                        $company_list = DB::select('select * from acc_companies');
                                    @endphp
                                    <select class="form-select form-control select2" id="comp_code" name="comp_code">
                                        <option value="">------ Select Company ------</option>
                                        @foreach ($company_list as $key => $val)
                                            <option value="{{ $val->company_code }}"
                                                @if ($r_comp_code == $val->company_code) selected @endif>{{ $val->company_code }}
                                                ({{ $val->company_name }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-sm-2">
                                    <h6 class="mb-0 font-weight-bold">Project / Operating Unit</h6>
                                </div>
                                <div class="col-sm-4">
                                    @php

                                        if ($r_comp_code != null) {
                                            $oUint = DB::table('acc_operating_units')
                                                ->select('*')
                                                ->where('company_code', $r_comp_code)
                                                ->get();

                                            $faculty = DB::table('acc_faculties')
                                                ->select('*')
                                                ->where('company_code', $r_comp_code)
                                                ->get();

                                            $institute = DB::table('acc_institute')
                                                ->where('company_code', $r_comp_code)
                                                ->get();

                                            $dept = DB::table('acc_department')
                                                ->where('company_code', $r_comp_code)
                                                ->get();
                                        } else {
                                            $oUint = [];
                                            $faculty = [];
                                            $institute = [];
                                            $dept = [];
                                        }
                                    @endphp
                                    <select class="form-select form-control select2" id="project_code" name="project_id">
                                        <option value="">------ Select Project ------</option>
                                        @foreach ($oUint as $item)
                                            <option value="{{ $item->project_code }}"
                                                @if ($r_project_id == $item->project_code) selected @endif>{{ $item->project_name }}
                                                - ({{ $item->project_code }})</option>
                                        @endforeach
                                    </select>
                                </div>

                                {{-- <div class="col-sm-2">
                                    <h6 class="mb-0 font-weight-bold">Faculty</h6>
                                </div>
                                <div class="col-sm-4">
                                    <select class="form-select form-control select2" id="faculty_code" name="faculty_id">
                                        <option value="">Select</option>
                                        @foreach ($faculty as $item)
                                            <option value="{{ $item->faculty_code }}"
                                                @if ($r_faculty_id == $item->faculty_code) selected @endif>{{ $item->faculty_name }}
                                                - ({{ $item->faculty_code }})</option>
                                        @endforeach
                                    </select>
                                </div> --}}
                            </div>

                            <!-- Period Range Row -->
                            <div class="row mb-2 align-items-center border pt-0 py-2 rounded"
                                style="border-bottom: 10px solid #16365c !important;">
                                {{-- <div class="col-md-12">
                                    <h6 class="mb-2 border-bottom py-3 px-2 mt-0 text-white rounded-top"
                                        style="background-color: #16365c;">Period Range</h6>
                                </div> --}}
                                <div class="col-md-2">
                                    <h6 class="mb-0 font-weight-bold">Date Form</h6>
                                </div>
                                <div class="col-md-4">
                                    {{-- <input type="date" class="form-control" name="from_date" value="{{ ($from_date != null) ? date('Y-m-d',strtotime($from_date)) : date('Y-m-d')}}"> --}}
                                    <div class="input-group mb-3">
                                        <input type="text" name="from_date" id="check_month_range_to"
                                            class="form-control date-input"
                                            value="{{ $from_date != null ? date('d-M-y', strtotime($from_date)) : date('d-M-y') }}">
                                        <div class="input-group-append">
                                            <span class="input-group-text" id="calendar-icon"><i
                                                    class="fas fa-calendar"></i></span>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-2">
                                    <h6 class="mb-0 font-weight-bold">Date To</h6>
                                </div>
                                <div class="col-md-4">
                                    {{-- <input type="date" class="form-control" name="to_date" value="{{ ($to_date != null) ? date('Y-m-d',strtotime($to_date)) : date('Y-m-d')}}"> --}}
                                    <div class="input-group mb-3">
                                        <input type="text" name="to_date" id="check_month_range_from"
                                            class="form-control date-input"
                                            value="{{ $to_date != null ? date('d-M-y', strtotime($to_date)) : date('d-M-y') }}">
                                        <div class="input-group-append">
                                            <span class="input-group-text" id="calendar-icon2"><i
                                                    class="fas fa-calendar"></i></span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- GL Code Row -->
                            {{-- <div class="row mb-2 align-items-center border py-2 rounded"
                                style="border-bottom: 10px solid #16365c !important;">
                                <div class="col-md-2">
                                    <h6 class="mb-0 font-weight-bold">Gl Code</h6>
                                </div>
                                <div class="col-md-4">
                                    @php
                                        if ($r_comp_code != null) {
                                            $gl_accounts_list = DB::table('acc_gl_accounts')
                                                ->where('company', $r_comp_code)
                                                ->where('status', 'Active')
                                                ->get();
                                        } else {
                                            $gl_accounts_list = [];
                                        }

                                    @endphp
                                    <select class="form-select form-control select2" id="gl_accounts_code"
                                        name="gl_acc_code">
                                        <option value="">Select GL</option>
                                        @foreach ($gl_accounts_list as $item)
                                            <option value="{{ $item->gl_acc_code }}"
                                                @if ($r_gl_acc_code == $item->gl_acc_code) selected @endif>{{ $item->gl_acc }} -
                                                ({{ $item->gl_acc_code }})</option>
                                        @endforeach

                                    </select>
                                </div>
                            </div> --}}

                            <!--Sub GL Code Row -->
                            {{-- <div class="row mb-2 align-items-center border py-2 rounded"
                                style="border-bottom: 10px solid #16365c !important;">
                                <div class="col-md-2">
                                    <h6 class="mb-0 font-weight-bold">Sub Gl Code</h6>
                                </div>
                                <div class="col-md-4">
                                    @php
                                        if ($r_gl_acc_code != null) {
                                            $sub_gl_accounts_list = DB::table('acc_sub_gl_accounts')
                                                ->where('gl_acc', $r_gl_acc_code)
                                                ->where('status', 'Active')
                                                ->get();
                                        } else {
                                            $sub_gl_accounts_list = [];
                                        }

                                    @endphp
                                    <select class="form-select form-control select2" id="sub_gl_accounts_code"
                                        name="sub_gl_acc_code">
                                        <option value="">Select Sub GL</option>
                                        @foreach ($sub_gl_accounts_list as $item)
                                            <option value="{{ $item->sub_gl_acc_code }}"
                                                @if ($r_sub_gl_acc_code == $item->sub_gl_acc_code) selected @endif>{{ $item->sub_gl_acc }} -
                                                ({{ $item->sub_gl_acc_code }})</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div> --}}

                            <!-- Project Opening Unit Row 2-->
                            {{-- <div class="row mb-2 align-items-center border py-2 rounded"
                                style="border-bottom: 10px solid #16365c !important;">
                                <div class="col-sm-2">
                                    <h6 class="mb-0 font-weight-bold">Institue</h6>
                                </div>
                                <div class="col-sm-4">
                                    <select class="form-select form-control select2" id="i_code" name="institute_id">
                                        <option value="">Select</option>
                                        @foreach ($institute as $item)
                                            <option value="{{ $item->institute_code }}"
                                                @if ($r_institute_id == $item->institute_code) selected @endif>
                                                {{ $item->institute_name }} - ({{ $item->institute_code }})</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-sm-2">
                                    <h6 class="mb-0 font-weight-bold">Department</h6>
                                </div>
                                <div class="col-sm-4">
                                    <select class="form-select form-control select2" id="dept_code" name="department_id">
                                        <option value="">Select</option>
                                        @foreach ($dept as $item)
                                            <option value="{{ $item->department_code }}"
                                                @if ($r_department_id == $item->department_code) selected @endif>
                                                {{ $item->department_name }} - ({{ $item->department_code }})</option>
                                        @endforeach
                                    </select>
                                </div>

                            </div> --}}

                            <div class="row mb-2">
                                <div class="col-sm-6 text-left">
                                    <button type="button" class="btn btn-clr btn-outline-dark ms-3 me-3 mysubmitbtn"
                                        btnaction="sub_gl_pdf">Sub Gl View In
                                        PDF</button>
                                </div>

                                <div class="col-sm-6 text-right">
                                    <nav class="">
                                        <div class="nav nav-tabs" id="nav-tab" role="tablist"
                                            style="padding-left: 270px;border-bottom: none;">
                                            <a class="nav-item nav-link active font-weight-bold" id="nav-home-tab"
                                                data-toggle="tab" href="#nav-home" role="tab" aria-controls="nav-home"
                                                aria-selected="true">Sub GL Trial Balance</a>
                                            {{-- <a class="nav-item nav-link font-weight-bold" id="nav-profile-tab"
                                                data-toggle="tab" href="#nav-profile" role="tab"
                                                aria-controls="nav-profile" aria-selected="false">Sub GL Trial Balance</a> --}}
                                            <button type="submit" class="ml-2 btn btn-clr btn-md mysubmitbtn"
                                                btnaction="sub_gl_grid" name="submitbtn" value="submit">Run
                                                Report</button>
                                        </div>
                                    </nav>
                                </div>

                                {{-- <div class="col-sm-1 text-right">

                                </div> --}}
                            </div>

                        </form>

                        {{-- <div class="row mt-5"> --}}
                        {{-- <h4 class="ps-0 mb-4">Grid View</h4> --}}

                        <div class="tab-content mt-4" id="nav-tabContent">

                            <div class="tab-pane fade show active" id="nav-home" role="tabpanel"
                                aria-labelledby="nav-home-tab">

                                {{-- <div class="row mb-3">
                                            <div class="col-md-4 d-flex align-items-center">
                                                <p class="mb-0 fw-bold mr-3 font-weight-bold">Current Financial Year</p>
                                                <form action="{{ url('/acc/reports/trialbalance/cfy') }}" method="GET" target="_blank">
                                                    <input type="hidden" name="tb_cfy_project_id"
                                                        value="{{ $r_project_id != null ? $r_project_id : '' }}">
                                                        <input type="hidden" name="tb_cfy_from_date"
                                                        value="{{ $from_date != null ? date('d-M-y', strtotime($from_date)) : date('d-M-y') }}">
                                                    <input type="hidden" name="tb_cfy_to_date"
                                                        value="{{ $to_date != null ? date('d-M-y', strtotime($to_date)) : date('d-M-y') }}">
                                                    <button type="submit" class="btn btn-outline-dark mr-3">View</button>
                                                </form>
                                            </div>
                                        </div> --}}

                                {{-- <div class="row mb-3">
                                            <div class="col-md-4 d-flex align-items-center">
                                                <p class="mb-0 fw-bold mr-3 font-weight-bold">Previous Financial Years (Fiscal Years)</p>

                                            </div>
                                        </div> --}}

                                <div class="row mb-3">

                                    <div class="col-md-4 d-flex align-items-center">
                                        <button type="button" id="trial_balance_excel" class="btn btn-clr">Trial Balance
                                            Excel
                                        </button>
                                        {{-- <form action="{{ url('/acc/reports/trialbalance/cfy') }}" method="GET"
                                            target="_blank">
                                            <input type="hidden" name="tb_cfy_from_date"
                                                value="{{ $from_date != null ? date('d-M-y', strtotime($from_date)) : date('d-M-y') }}">
                                            <input type="hidden" name="tb_cfy_to_date"
                                                value="{{ $to_date != null ? date('d-M-y', strtotime($to_date)) : date('d-M-y') }}">
                                            <button type="submit" class="btn btn-outline-dark ms-3 me-3">View In
                                                PDF</button>
                                        </form> --}}
                                    </div>

                                </div>
                                {{-- example23 --}}
                                <div style="height: 350px;" class="table-responsive">
                                    <table
                                        style="{{ count($sub_gl_report_data_list) > 0 ? 'height: 350px; width: 100%;' : 'height: auto; width: 100%;' }}"
                                        id="trial_balance_report">
                                        <thead
                                            style="color: white;background-color: #16365c; position: sticky !important; top: 0px;">
                                            <tr>
                                                <th class="header_sticky text-nowrap">Head Of
                                                    Account</th>
                                                <th class="header_sticky text-nowrap">Head Of
                                                    Account Type</th>
                                                <th class="header_sticky text-nowrap">Sub GL Code</th>
                                                <th class="header_sticky text-nowrap">Title of Sub GL Account</th>
                                                <th class="header_sticky text-nowrap">Opening Balance Dr</th>
                                                <th class="header_sticky text-nowrap">Opening Balance Cr</th>
                                                <th class="header_sticky text-nowrap">During the Year Dr</th>
                                                <th class="header_sticky text-nowrap">During the Year Cr</th>
                                                <th class="header_sticky text-nowrap">Closing Balance Dr</th>
                                                <th class="header_sticky text-nowrap">Closing Balance Cr</th>
                                            <tr>

                                        </thead>

                                        @php
                                            $dr_total = 0;
                                            $cr_total = 0;
                                            $balance_total = 0;
                                            $std_balance = 0;
                                            $balance_total = 0;
                                            $balance_dr = 0;
                                            $balance_cr = 0;
                                            $t_op_dr = 0;
                                            $t_op_cr = 0;
                                            $t_dr = 0;
                                            $t_cr = 0;
                                            $t_balance_dr = 0;
                                            $t_balance_cr = 0;
                                            $op_dr = 0;
                                            $op_cr = 0;
                                            $op_balance = 0;
                                            $vendor_t_op_dr = 0;
                                            $vendor_t_op_cr = 0;
                                            $vendor_t_dr = 0;
                                            $vendor_t_cr = 0;
                                            $vendor_t_balance_dr = 0;
                                            $vendor_t_balance_cr = 0;
                                            $transaction_dr = 0;
                                            $transaction_cr = 0;

                                            $previous_general_reserve = 0;
                                            $pre_general_reserve = DB::select(
                                                "SELECT
                                            ABS((SELECT NVL(SUM(dr), 0) - NVL(SUM(cr), 0) AS balance
                                            FROM transactions_drcr_ums
                                            WHERE TRUNC(transaction_date)<'" .
                                                    date('Y-m-d', strtotime($from_date)) .
                                                    "'
                                            AND detail_account_id IN (SELECT detail_account_id
                                            FROM coa_heads
                                            WHERE main_account_type IN ('Revenue', 'Expense')))) AS op_cr,
                                            TO_NUMBER(NULL) AS Dr,
                                            TO_NUMBER(NULL) AS Cr
                                            FROM dual",
                                            );

                                            $previous_general_reserve = $pre_general_reserve[0]->op_cr;
                                        @endphp
                                        <tbody>

                                            @forelse ($sub_gl_report_data_list as $item)

                                                @php
                                                    // GET SUB GL ACC OLD IDS
                                                    $get_sub_gl_old_ids = DB::table('acc_sub_gl_accounts')
                                                        ->where('sub_gl_acc_code', $item->sub_gl_acc_code)
                                                        ->first();
                                                    $get_cms_old_ids = \App\Models\User::get_cms_old_ids_by_subgl(
                                                        $item->sub_gl_acc_code,
                                                    );
                                                    if (!empty($get_cms_old_ids)) {
                                                        $cms_old_ids = implode(',', $get_cms_old_ids);
                                                    } else {
                                                        $cms_old_ids = '';
                                                    }

                                                    if (!empty($cms_old_ids)) {
                                                        $get_transactions_dr_cr = DB::select(
                                                            "SELECT
                                                        SUM(dr) as dr,
                                                        SUM(cr) as cr
                                                        FROM transactions_drcr_ums a
                                                            WHERE detail_account_id IN ($cms_old_ids)
                                                        AND (project_id in ('" .
                                                                implode(',', $old_project_ids) .
                                                                "') or nvl('" .
                                                                implode(',', $old_project_ids) .
                                                                "',0)=0)
                                                            AND TRUNC(transaction_date) BETWEEN '" .
                                                                $from_date .
                                                                "' AND '" .
                                                                $to_date .
                                                                "'",
                                                        );
                                                        $transaction_dr = isset($get_transactions_dr_cr[0]->dr)
                                                            ? $get_transactions_dr_cr[0]->dr
                                                            : 0;
                                                        $transaction_cr = isset($get_transactions_dr_cr[0]->cr)
                                                            ? $get_transactions_dr_cr[0]->cr
                                                            : 0;
                                                    } else {
                                                        $transaction_dr = 0;
                                                        $transaction_cr = 0;
                                                    }

                                                    $get_sub_gl_data = DB::table('acc_sub_gl_accounts')
                                                        ->join(
                                                            'acc_head_of_acc_type',
                                                            'acc_sub_gl_accounts.head_acc_type',
                                                            '=',
                                                            'acc_head_of_acc_type.head_of_acc_type_code',
                                                        )
                                                        ->join(
                                                            'acc_head_of_accounts',
                                                            'acc_head_of_acc_type.head_of_acc',
                                                            '=',
                                                            'acc_head_of_accounts.head_acc_code',
                                                        )
                                                        ->select(
                                                            'acc_head_of_accounts.head_acc as main_acc_type',
                                                            'acc_head_of_acc_type.head_of_acc_type as main_account_title',
                                                            'acc_sub_gl_accounts.sub_gl_acc_code',
                                                            'acc_sub_gl_accounts.sub_gl_acc',
                                                        )
                                                        ->where(
                                                            'acc_sub_gl_accounts.sub_gl_acc_code',
                                                            $item->sub_gl_acc_code,
                                                        )
                                                        ->first();

                                                    // dd($get_sub_gl_data);

                                                    if (isset($get_sub_gl_data->main_acc_type)) {
                                                        if (
                                                            $get_sub_gl_data->main_acc_type == 'ASSETS' ||
                                                            $get_sub_gl_data->main_acc_type == 'LIABILITIES' ||
                                                            $get_sub_gl_data->main_acc_type == 'RESERVE'
                                                        ) {
                                                            if (!empty($get_cms_old_ids)) {
                                                                $op_balance = DB::table('transactions_drcr_ums')
                                                                    ->selectRaw(
                                                                        'NVL(SUM(dr), 0) - NVL(SUM(cr), 0) AS balance',
                                                                    )
                                                                    ->where(
                                                                        DB::raw('TRUNC(transaction_date)'),
                                                                        '<',
                                                                        $from_date,
                                                                    )
                                                                    ->whereIn('detail_account_id', $get_cms_old_ids)
                                                                    ->value('balance');
                                                            } else {
                                                                $op_balance = 0;
                                                            }

                                                            // $op_balance = null;
                                                        } else {
                                                            $op_balance = 0;
                                                        }
                                                    } else {
                                                        $op_balance = 0;
                                                    }

                                                    if ($op_balance > 0) {
                                                        $op_dr = $op_balance;
                                                        $op_cr = 0;
                                                    }

                                                    if ($op_balance < 0) {
                                                        $op_cr = abs($op_balance);
                                                        $op_dr = 0;
                                                    }

                                                    if ($op_balance == 0) {
                                                        $op_dr = 0;
                                                        $op_cr = 0;
                                                    }

                                                    if ($item->sub_gl_acc_code == '100003') {
                                                        $op_cr = abs($previous_general_reserve);
                                                    }

                                                    $dr_total = $transaction_dr + $op_dr;
                                                    $cr_total = $transaction_cr + $op_cr;
                                                    $balance_total = $dr_total - $cr_total;

                                                    if ($balance_total > 0) {
                                                        $balance_dr = abs($balance_total);
                                                        $balance_cr = 0;
                                                    } else {
                                                        $balance_cr = abs($balance_total);
                                                        $balance_dr = 0;
                                                    }

                                                    // Calculate Total
                                                    $t_op_dr += $op_dr;
                                                    $t_op_cr += $op_cr;
                                                    $t_dr += $transaction_dr;
                                                    $t_cr += $transaction_cr;
                                                    $t_balance_dr += $balance_dr;
                                                    $t_balance_cr += $balance_cr;

                                                @endphp

                                                <tr>
                                                    <td class="text-nowrap" style="width: 85px !important;">&nbsp;

                                                        @if (isset($get_sub_gl_data->main_acc_type))
                                                            @if ($get_sub_gl_data->main_acc_type == 'REVENUE')
                                                                4-REVENUE
                                                            @elseif($get_sub_gl_data->main_acc_type == 'EXPENSES')
                                                                5-EXPENSES
                                                            @elseif($get_sub_gl_data->main_acc_type == 'ASSETS')
                                                                3-ASSETS
                                                            @else
                                                                5-Other
                                                            @endif
                                                        @else
                                                            5-Other
                                                        @endif
                                                    </td>
                                                    <td class="text-nowrap" style="width: 85px !important;">&nbsp;
                                                        {{ isset($get_sub_gl_data->main_account_title) ? $get_sub_gl_data->main_account_title : '' }}
                                                    </td>
                                                    <td class="text-nowrap">&nbsp;
                                                        {{ isset($get_sub_gl_data->sub_gl_acc_code) ? $get_sub_gl_data->sub_gl_acc_code : '' }}
                                                    </td>
                                                    <td class="text-nowrap">&nbsp;
                                                        {{ isset($get_sub_gl_data->sub_gl_acc) ? $get_sub_gl_data->sub_gl_acc : '' }}
                                                    </td>

                                                    @if ($op_dr != 0)
                                                        <td class="text-nowrap">{{ number_format($op_dr) }}</td>
                                                    @else
                                                        <td></td>
                                                    @endif

                                                    @if ($op_cr != 0)
                                                        <td class="text-nowrap">{{ number_format($op_cr) }}
                                                        </td>
                                                    @else
                                                        <td></td>
                                                    @endif

                                                    @if ($transaction_dr != 0)
                                                        <td class="text-nowrap">{{ number_format($transaction_dr) }}</td>
                                                    @else
                                                        <td class="text-nowrap"></td>
                                                    @endif

                                                    @if ($transaction_cr != 0)
                                                        <td class="text-nowrap">{{ number_format($transaction_cr) }}</td>
                                                    @else
                                                        <td class="text-nowrap"></td>
                                                    @endif

                                                    @if ($balance_dr != 0)
                                                        <td class="text-nowrap">
                                                            {{ number_format($balance_dr) }}
                                                        </td>
                                                    @else
                                                        <td class="text-nowrap"></td>
                                                    @endif
                                                    @if ($balance_cr != 0)
                                                        <td class="text-nowrap">
                                                            {{ number_format($balance_cr) }}
                                                        </td>
                                                    @else
                                                        <td class="text-nowrap"></td>
                                                    @endif
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="10">No Data Found</td>
                                                </tr>
                                            @endforelse

                                            {{-- Vendor Total  Start --}}
                                            @forelse ($vendor_report_data_list as $key=>$item)
                                                @php
                                                    $get_sub_gl_data = DB::table('acc_sub_gl_accounts')
                                                        ->join(
                                                            'acc_head_of_acc_type',
                                                            'acc_sub_gl_accounts.head_acc_type',
                                                            '=',
                                                            'acc_head_of_acc_type.head_of_acc_type_code',
                                                        )
                                                        ->join(
                                                            'acc_head_of_accounts',
                                                            'acc_head_of_acc_type.head_of_acc',
                                                            '=',
                                                            'acc_head_of_accounts.head_acc_code',
                                                        )
                                                        ->select(
                                                            'acc_head_of_accounts.head_acc as main_acc_type',
                                                            'acc_head_of_acc_type.head_of_acc_type as main_account_title',
                                                            'acc_sub_gl_accounts.sub_gl_acc_code',
                                                            'acc_sub_gl_accounts.sub_gl_acc',
                                                        )
                                                        ->where('acc_sub_gl_accounts.sub_gl_acc_code', '250000')
                                                        ->first();
                                                    $get_vendor_data = DB::table('acc_vendor_profile')
                                                        ->where('id', $item->detail_account_id)
                                                        ->first();

                                                    if (isset($get_sub_gl_data->main_acc_type)) {
                                                        if (
                                                            $get_sub_gl_data->main_acc_type == 'ASSETS' ||
                                                            $get_sub_gl_data->main_acc_type == 'LIABILITIES' ||
                                                            $get_sub_gl_data->main_acc_type == 'RESERVE'
                                                        ) {
                                                            $op_balance = DB::table('transactions_drcr_ums')
                                                                ->selectRaw(
                                                                    'NVL(SUM(dr), 0) - NVL(SUM(cr), 0) AS balance',
                                                                )
                                                                ->where(
                                                                    DB::raw('TRUNC(transaction_date)'),
                                                                    '<',
                                                                    $from_date,
                                                                )
                                                                ->where('detail_account_id', $item->detail_account_id)
                                                                ->value('balance');
                                                            // $op_balance = null;
                                                        } else {
                                                            $op_balance = 0;
                                                        }
                                                    } else {
                                                        $op_balance = 0;
                                                    }

                                                    if ($op_balance > 0) {
                                                        $op_dr = $op_balance;
                                                    } else {
                                                        $op_cr = 0;
                                                    }

                                                    if ($op_balance < 0) {
                                                        $op_cr = abs($op_balance);
                                                    } else {
                                                        $op_dr = 0;
                                                    }
                                                    if ($op_balance == 0) {
                                                        $op_dr = 0;
                                                        $op_cr = 0;
                                                    }

                                                    $dr_total = $item->dr + $op_dr;
                                                    $cr_total = $item->cr + $op_cr;
                                                    $balance_total = $dr_total - $cr_total;

                                                    if ($balance_total > 0) {
                                                        $balance_dr = abs($balance_total);
                                                        $balance_cr = 0;
                                                    } else {
                                                        $balance_cr = abs($balance_total);
                                                        $balance_dr = 0;
                                                    }

                                                    // Calculate Total
                                                    $vendor_t_op_dr += $op_dr;
                                                    $vendor_t_op_cr += $op_cr;
                                                    $vendor_t_dr += $item->dr;
                                                    $vendor_t_cr += $item->cr;
                                                    $vendor_t_balance_dr += $balance_dr;
                                                    $vendor_t_balance_cr += $balance_cr;

                                                @endphp

                                            @empty
                                            @endforelse

                                            @if (!empty($vendor_report_data_list))
                                                @php
                                                    $t_op_dr += $vendor_t_op_dr;
                                                    $t_op_cr += $vendor_t_op_cr;
                                                    $t_dr += $vendor_t_dr;
                                                    $t_cr += $vendor_t_cr;
                                                    $t_balance_dr += $vendor_t_balance_dr;
                                                    $t_balance_cr += $vendor_t_balance_cr;
                                                @endphp
                                                <tr>

                                                    <td style="width: 85px !important;">&nbsp;

                                                        @if (isset($get_sub_gl_data->main_acc_type))
                                                            @if ($get_sub_gl_data->main_acc_type == 'REVENUE')
                                                                4-REVENUE
                                                            @elseif($get_sub_gl_data->main_acc_type == 'EXPENSES')
                                                                5-EXPENSES
                                                            @elseif($get_sub_gl_data->main_acc_type == 'ASSETS')
                                                                3-ASSETS
                                                            @else
                                                                5-Other
                                                            @endif
                                                        @else
                                                            5-Other
                                                        @endif
                                                    </td>
                                                    <td style="width: 85px !important;">&nbsp;
                                                        {{ isset($get_sub_gl_data->main_account_title) ? $get_sub_gl_data->main_account_title : '' }}
                                                    </td>
                                                    <td>&nbsp;

                                                        {{ isset($get_sub_gl_data->sub_gl_acc_code) ? $get_sub_gl_data->sub_gl_acc_code : '' }}
                                                    </td>
                                                    <td>&nbsp;
                                                        {{ isset($get_sub_gl_data->sub_gl_acc) ? $get_sub_gl_data->sub_gl_acc : '' }}
                                                    </td>

                                                    @if ($vendor_t_op_dr != 0)
                                                        <td>{{ number_format($vendor_t_op_dr) }}</td>
                                                    @else
                                                        <td></td>
                                                    @endif

                                                    @if ($vendor_t_op_cr != 0)
                                                        <td>{{ number_format($vendor_t_op_cr) }}
                                                        </td>
                                                    @else
                                                        <td></td>
                                                    @endif

                                                    @if ($vendor_t_dr != 0)
                                                        <td>{{ number_format($vendor_t_dr) }}</td>
                                                    @else
                                                        <td></td>
                                                    @endif

                                                    @if ($vendor_t_cr != 0)
                                                        <td>{{ number_format($vendor_t_cr) }}</td>
                                                    @else
                                                        <td></td>
                                                    @endif

                                                    @if ($vendor_t_balance_dr != 0)
                                                        <td>
                                                            {{ number_format($vendor_t_balance_dr) }}
                                                        </td>
                                                    @else
                                                        <td></td>
                                                    @endif

                                                    @if ($vendor_t_balance_cr != 0)
                                                        <td>
                                                            {{ number_format($vendor_t_balance_cr) }}
                                                        </td>
                                                    @else
                                                        <td></td>
                                                    @endif

                                                </tr>
                                            @endif

                                            {{-- Vendor Total  End --}}

                                        </tbody>

                                        <tfoot
                                            style="color: white;background-color: #16365c; position: sticky !important; bottom: 0px;font-size:10px;">
                                            <tr>
                                                <th>Total</th>
                                                <th></th> <!-- Placeholder for Voucher Type -->
                                                <th></th> <!-- Placeholder for Voucher Type -->
                                                <th></th> <!-- Placeholder for Transaction ID -->
                                                <th class="total_open_balance_dr">0</th>
                                                <!-- Placeholder for Description Opening Balance -->
                                                <th class="total_open_balance_cr">0</th>
                                                <!-- Placeholder for Instrument No -->
                                                <th class="totalDebit2">0</th> <!-- Placeholder for Debit Total -->
                                                <th class="totalCredit2">0</th> <!-- Placeholder for Credit Total -->
                                                <th class="total_closing_balance_dr">0</th>
                                                <!-- Placeholder for Balance -->
                                                <th class="total_closing_balance_cr">0</th>
                                                <!-- Placeholder for Balance -->
                                            </tr>
                                        </tfoot>

                                    </table>
                                </div>
                                @if ($sub_gl_report_data_list)
                                    {{-- {{ $gl_report_data_list->appends(request()->query())->links() }} --}}
                                @endif
                            </div>

                            <div class="tab-pane fade" id="nav-profile" role="tabpanel"
                                aria-labelledby="nav-profile-tab">
                                <div class="row mb-3">
                                    <div class="col-md-4 d-flex align-items-center">
                                        <p class="mb-0 fw-bold mr-3 font-weight-bold">Trial</p>
                                        <form action="{{ url('/acc/reports/trialbalance/cfy') }}" method="GET"
                                            target="_blank">
                                            <input type="hidden" name="tb_cfy_from_date"
                                                value="{{ $from_date != null ? date('d-M-y', strtotime($from_date)) : date('d-M-y') }}">
                                            <input type="hidden" name="tb_cfy_to_date"
                                                value="{{ $to_date != null ? date('d-M-y', strtotime($to_date)) : date('d-M-y') }}">
                                            <button type="submit" class="btn btn-outline-dark mr-3">View</button>
                                        </form>
                                    </div>
                                </div>

                            </div>

                            <div class="tab-pane fade" id="nav-profile" role="tabpanel"
                                aria-labelledby="nav-profile-tab">
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script src="{{ asset('assets/node_modules/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js') }}"></script>

    <!-- start - This is for export functionality only -->
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.flash.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.print.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx-populate/2.10.1/xlsx-populate.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.17.5/xlsx.full.min.js"></script>

    <script>
        $(document).ready(function() {
            // ====================================
            function html_table_to_excel(type) {
                var data = document.getElementById('trial_balance_report');

                var file = XLSX.utils.table_to_book(data, {
                    sheet: "sheet1"
                });

                XLSX.write(file, {
                    bookType: type,
                    bookSST: true,
                    type: 'base64'
                });

                XLSX.writeFile(file, 'Trial Balance Report.' + type);
            }

            const trial_balance_excel = document.getElementById('trial_balance_excel');

            trial_balance_excel.addEventListener('click', () => {
                html_table_to_excel('xlsx');
            });

            // ====================================

            $('.mysubmitbtn').click(function(e) {
                e.preventDefault();
                btnaction = $(this).attr('btnaction');

                if (btnaction === 'sub_gl_pdf') {
                    $('#myForm').attr('target', '_blank');
                    $('#submitpdf_sub_gl_btn').val('11');
                    $('#myForm').submit();
                } else {
                    $('#myForm').attr('target', '_self');
                    $('#submitbtn').val('11');
                    $('#myForm').submit();
                }
            });

            $('#comp_code').change(function() {

                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                var companyAccId = $(this).val();
                if (companyAccId == '') {
                    $("#c_name").val('');
                }
                $.ajax({
                    url: "{{ url('/acc/company/name') }}",
                    method: "POST",
                    data: {
                        'companyAccId': companyAccId
                    },
                    success: function(data) {
                        $("#project_code").html(data.oUnit);
                        $("#faculty_code").html(data.faculty);
                        $("#dg_code").html(data.dept_group);
                        $("#i_code").html(data.institute);
                        $("#dept_code").html(data.dept);
                        $("#gl_accounts_code").html(data.gl_accounts);
                    }
                });
            });


            $('#gl_accounts_code').change(function() {

                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                var gl_acc_code = $(this).val();

                $.ajax({
                    url: "{{ url('/acc/reports/getsubgl') }}",
                    method: "POST",
                    data: {
                        'gl_acc_code': gl_acc_code
                    },
                    success: function(data) {
                        $("#sub_gl_accounts_code").html(data.sub_gl_accounts);
                    }
                });
            });


            $('#project_code').change(function() {

                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                var p_code = $(this).val();

                $.ajax({
                    url: "{{ url('/acc/reports/getinstitutebyproject') }}",
                    method: "POST",
                    data: {
                        'p_code': p_code
                    },
                    success: function(data) {
                        $("#i_code").html(data.institute);
                    }
                });
            });

            $('#faculty_code').change(function() {

                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                var f_code = $(this).val();

                $.ajax({
                    url: "{{ url('/acc/reports/getdeptbyfaculty') }}",
                    method: "POST",
                    data: {
                        'f_code': f_code
                    },
                    success: function(data) {
                        $("#dept_code").html(data.dept);
                    }
                });
            });


            // responsive table

            //   $('#example23').DataTable({
            //         responsive: true,
            //         dom: 'Bfrtip',
            //         buttons: [
            //             'copy', 'csv', 'excel', 'pdf', 'print'
            //         ]
            //     });
            //     $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass('btn btn-primary mr-1');

        });
    </script>
    <!-- end - This is for export functionality only -->
    <!-- Include jQuery UI -->
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>

    <script>
        $(document).ready(function() {
            // Initialize the date picker
            $("#check_month_range_to").datepicker({
                dateFormat: "d-M-y",
                changeMonth: true, // Allow month selection
                changeYear: true, // Allow year selection
            });

            // Trigger the date picker on icon click
            $("#calendar-icon").click(function() {
                $("#check_month_range_to").datepicker("show");
            });

            // Initialize the date picker
            $("#check_month_range_from").datepicker({
                dateFormat: "d-M-y",
                changeMonth: true, // Allow month selection
                changeYear: true, // Allow year selection
            });

            // Trigger the date picker on icon click
            $("#calendar-icon2").click(function() {
                $("#check_month_range_from").datepicker("show");
            });

            var table = $('#example23').DataTable({
                responsive: false,
                scrollY: 'calc(75vh - 200px)',
                scrollX: true,
                fixedHeader: true,
                dom: 'lBfrtip',
                lengthMenu: [
                    [10, 25, 50, -1],
                    [10, 25, 50, 'All']
                ],

                buttons: [{
                    extend: 'excelHtml5',
                    footer: true,
                    text: 'Download In Excel',
                    exportOptions: {
                        columns: ':visible:not(.no-export)'
                    }
                }],

                order: [
                    [0, 'asc']
                ]
            });

            // Calculate and update Debit and Credit totals
            function updateFooterTotals() {
                let totalOpenBalanceDr = 0;
                let totalOpenBalanceCr = 0;
                let totalDebit = 0;
                let totalCredit = 0;
                let totalClosingBalanceDr = 0;
                let totalClosingBalanceCr = 0;

                // Loop through each row in the table body to accumulate values for each column
                $('#trial_balance_report tbody tr').each(function() {
                    // Get values for each column, converting them to numbers and handling empty cells as 0
                    let openBalanceDr = parseFloat($(this).find('td').eq(4).text().replace(/,/g, '')) || 0;
                    let openBalanceCr = parseFloat($(this).find('td').eq(5).text().replace(/,/g, '')) || 0;
                    let debit = parseFloat($(this).find('td').eq(6).text().replace(/,/g, '')) || 0;
                    let credit = parseFloat($(this).find('td').eq(7).text().replace(/,/g, '')) || 0;
                    let closingBalanceDr = parseFloat($(this).find('td').eq(8).text().replace(/,/g, '')) ||
                        0;
                    let closingBalanceCr = parseFloat($(this).find('td').eq(9).text().replace(/,/g, '')) ||
                        0;

                    // Add values to the corresponding totals
                    totalOpenBalanceDr += openBalanceDr;
                    totalOpenBalanceCr += openBalanceCr;
                    totalDebit += debit;
                    totalCredit += credit;
                    totalClosingBalanceDr += closingBalanceDr;
                    totalClosingBalanceCr += closingBalanceCr;
                });

                // Display the formatted totals in the footer
                $('.total_open_balance_dr').text(totalOpenBalanceDr.toLocaleString());
                $('.total_open_balance_cr').text(totalOpenBalanceCr.toLocaleString());
                $('.totalDebit2').text(totalDebit.toLocaleString());
                $('.totalCredit2').text(totalCredit.toLocaleString());
                $('.total_closing_balance_dr').text(totalClosingBalanceDr.toLocaleString());
                $('.total_closing_balance_cr').text(totalClosingBalanceCr.toLocaleString());
            }

            // Initially calculate and update footer totals
            updateFooterTotals();

            // Re-calculate and update footer totals whenever the table is redrawn
            table.on('draw', function() {
                updateFooterTotals();
            });

            var table2 = $('#example2311').DataTable({
                responsive: false,
                scrollY: 'calc(75vh - 200px)',
                scrollX: true,
                fixedHeader: true,
                dom: 'lBfrtip',
                lengthMenu: [
                    [10, 25, 50, -1],
                    [10, 25, 50, 'All']
                ],
                buttons: [{
                    extend: 'excel',
                    footer: true,
                    text: 'Download In Excel',
                    exportOptions: {
                        columns: ':visible:not(.no-export)'
                    }
                }],
                order: [
                    [0, 'asc']
                ]
            });
        });
    </script>

@endsection
