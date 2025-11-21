{{-- @extends('layout.main') --}}

@extends('layout.finance_main')
@section('title', 'Draft Annual Budget')

@section('main')

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">

    <link href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css" rel="stylesheet">
    </head>
    </head>

    <style>
        div#ui-datepicker-div {
            width: 350px;
        }

        .select2-container--default .select2-selection--single {
            width: 100% !important;
        }

        #filter_budget_institute {
            width: 100% !important;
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

        label.mb-0.font-weight-bold {
            font-size: 16px;
        }

        .col-md-1 {
            padding-bottom: 6px;
            border-bottom: 1px solid #edf1f5;
        }

        .col-sm-1 {
            padding-bottom: 6px;
            border-bottom: 1px solid #edf1f5;
        }

        .col-sm-2 {
            padding-bottom: 6px;
            border-bottom: 1px solid #edf1f5;
        }

        .col-md-3 {
            padding-bottom: 4px;
        }

        .col-sm-3 {
            padding-bottom: 4px;
        }

        .col-md-8 {
            margin-left: -9px;
            padding-left: 0px;
            padding-bottom: 4.3px;
        }

        .col-md-11 {
            max-width: 91%;
        }

        .row-with-shadow {
            box-shadow: 6px 12px 6px rgba(0, 0, 0, 0.1);
        }

        .checkbox-th {
            display: flex;
            align-items: center;
        }

        .checkbox-th .line {
            flex-grow: 1;
            border-bottom: 1px solid #ccc;
            margin: 0 10px;
        }

        .checkbox-th input[type="checkbox"] {
            margin-right: 5px;
        }

        .form-input {
            width: 85%;
        }

        .form-control:disabled,
        .form-control[readonly] {
            opacity: 1 !important;
            padding-bottom: 6px !important;
            text-align: left;
        }

        .select2 {
            text-align: left;
        }

        .button {
            display: inline-block;
            text-align: center;
            vertical-align: middle;
            user-select: none;
            background-color: transparent;
            border: 1px solid transparent;
            padding: 0.375rem 0.75rem;
            font-size: .875rem;
            line-height: 1.5;
            border-radius: 0.25rem;
            transition: color .15s ease-in-out, background-color .15s ease-in-out, border-color .15s ease-in-out, box-shadow .15s ease-in-out;
            color: #fff;
            background-color: #03a9f3;
            border-color: #03a9f3;
        }

        th {
            background-color: #333f4f !important;
        }

        .th {
            font-weight: 600 !important;
        }

        .td {
            font-weight: 600 !important;
        }

        .checkbox-wrapper {
            --borderColor: #16365c;
            --borderWidth: 0.1em !important;
            margin-block-end: 0.3em !important;
            margin-inline-start: 0.1em !important;
        }

        input#selectAllCheckbox {
            background: white;
        }

        .checkbox-wrapper input[type=checkbox] {
            -webkit-appearance: none;
            appearance: none;
            vertical-align: middle;
            background: transparent;
            font-size: 1.8em;
            border-radius: 0.125em;
            display: inline-block;
            border: var(--borderWidth) solid var(--borderColor);
            width: 0.75em;
            aspect-ratio: 1;
            position: relative;
        }

        .checkbox-wrapper input[type=checkbox]:before,
        .checkbox-wrapper input[type=checkbox]:after {
            content: "";
            position: absolute;
            background: var(--borderColor);
            width: calc(var(--borderWidth) * 3);
            height: var(--borderWidth);
            top: 50%;
            left: 10%;
            transform-origin: left center;
        }

        .checkbox-wrapper input[type=checkbox]:before {
            transform: rotate(45deg) translate(calc(var(--borderWidth) / -2), calc(var(--borderWidth) / -2)) scaleX(0);
            transition: transform 200ms ease-in 200ms;
        }

        .checkbox-wrapper input[type=checkbox]:after {
            width: calc(var(--borderWidth) * 5);
            transform: rotate(-45deg) translateY(calc(var(--borderWidth) * 2)) scaleX(0);
            transform-origin: left center;
            transition: transform 200ms ease-in;
        }

        .checkbox-wrapper input[type=checkbox]:checked:before {
            transform: rotate(45deg) translate(calc(var(--borderWidth) / -2), calc(var(--borderWidth) / -2)) scaleX(1);
            transition: transform 200ms ease-in;
        }

        .checkbox-wrapper input[type=checkbox]:checked:after {
            width: calc(var(--borderWidth) * 5);
            transform: rotate(-45deg) translateY(calc(var(--borderWidth) * 2)) scaleX(1);
            transition: transform 200ms ease-out 200ms;
        }

        .checkbox-wrapper input[type=checkbox]:focus {
            outline: calc(var(--borderWidth) / 2) dotted rgba(0, 0, 0, 0.25);
        }

        .quantity {
            display: inline-flex;
            border: 2px solid #3498db;
            border-radius: 4px;
            overflow: hidden;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .quantity button {
            background-color: #333f4f;
            color: #fff;
            border: none;
            cursor: pointer;
            font-size: 20px;
            width: 30px;
            height: 30px;
            text-align: center;
            transition: background-color 0.2s;
        }

        .quantity button:hover {
            background-color: #2980b9;
        }

        .input-box {
            width: 45px;
            text-align: left;
            border: none;
            padding: 8px 10px;
            font-size: 16px;
            outline: none;
            height: 30px;
            padding: 0px;
        }

        /* Hide the number input spin buttons */
        .input-box::-webkit-inner-spin-button,
        .input-box::-webkit-outer-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        .input-box[type="number"] {
            -moz-appearance: textfield;
            text-align: center !important;
        }

        .expened-text {
            min-width: 17px;
            display: block;
            width: 100%;
            padding: 5px 5px;
            font-size: 10px;
            line-height: 1.5;
            color: #495057;
            background-color: #fff;
            background-clip: padding-box;
            border: 1px solid #ced4da;
            border-radius: 0.25rem;
            transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
        }

        .expened-text:focus {
            border-color: #80bdff;
            outline: 0;
            box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
        }

        input#input20 {
            width: 100px !important;
        }

        input#result0 {
            width: 100px !important;
        }

        .formbold-btn {
            text-align: left;
            font-size: 16px;
            border-radius: 6px;
            padding: 14px 32px;
            border: none;
            font-weight: 600;
            background-color: #6a64f1;
            color: white;
            cursor: pointer;
            width: 45%;
        }

        .formbold-btn:hover {
            box-shadow: 0px 3px 8px rgba(0, 0, 0, 0.05);
        }

        .table thead tr th {
            font-size: 10px;
        }

        tbody tr td {
            font-size: 10px;
        }

        .form-head {
            background: #333f4f;
            color: #fff;
            padding: 10px;
            border-radius: 10px;
        }

        .form-head h4 {
            font-weight: 500;
            line-height: 1;
        }

        .form-box {
            border: 3px solid #333F4F;
            padding: 15px;
            border-radius: 10px;
            /* box-shadow: 10px 10px 5px #333F4F; */
        }

        form.form-box.form.pt-3:hover {
            box-shadow: 5px 5px 5px #333F4F;
            transition: all 0.9s ease;
        }

        .white-box {
            border: 2px solid #fff;
            border-radius: 10px;
        }

        .dept_selectopt,
        .groupofitemcls,
        .requirement_selectopt {
            display: none;
        }

        span.select2.select2-container.select2-container--default {
            width: 470px !important;
        }

        th.sorting {
            color: white;
        }

        .btn-primary.focus,
        .btn-primary:focus,
        .btn-primary:hover {
            background-color: #ffffff !important;
            border-color: #000000 !important;
            color: black !important;
        }

        td {
            font-size: 13px !important;
            font-weight: 500;
        }

        .badge {
            line-height: normal;
            color: white;
            font-weight: 700;
            font-size: 13px;
        }
    </style>

    <div class="card mt-lg-n5">
        <div class="card-body">
            <div class="form-head mb-2 text-center">
                <div class="white-box p-1">
                    <h4>BUDGET MANAGEMENT SYSTEM</h4>
                    <h4>Hamdard University</h4>
                    <h4>@yield('title')</h4>
                </div>
            </div>
            @if (session()->has('status'))
                <div class="row" style="margin-top: 8px !important;">
                    <div class="col-md-12">
                        <div class="alert alert-success">
                            {{ session()->get('status') }}
                        </div>
                    </div>
                </div>
            @endif

            @if (session()->has('error'))
                <div class="row" style="margin-top: 8px !important;">
                    <div class="col-md-12">
                        <div class="alert alert-danger">
                            {{ session()->get('error') }}
                        </div>
                    </div>
                </div>
            @endif

            <div class="nav nav-tabs" id="nav-tab" role="tablist"
                style="gap: 3px; display: grid !important; grid-template-columns: 1fr 1fr 1fr 1fr 1fr 1fr 1fr !important;  border-block-start: 2px solid #343a40; padding-top: 10px; padding-bottom: 2%;">
                <a href="#" class="button nav-link button"
                    style="background-color: #ffffff;color: black;font-weight: 600;border:1px solid black;">
                    Draft Listing
                </a>
            </div>

            {{-- <form id="proposed_annual_budget" method="POST">
                @csrf --}}

            {{-- <meta name="csrf-token" content="{{ csrf_token() }}"> --}}

            {{-- <input type="hidden" name="saved_as" id="saved_as" value=''>
                <input type="hidden" name="total_amount" id="total_amount" value='0'> --}}

            <div class="row mb-2 align-items-center border py-2 rounded row-with-shadow filter"
                style="border-block: 9px solid #16365c !important;">

                <div class="col-sm-2">
                    <h6 class="mb-0 font-weight-bold" style="text-align: right;">Institue / Operating Unit</h6>
                </div>

                <div class="col-sm-6">
                    <select name="institute_code" id="filter_budget_institute" class="form-control form_wrapper select2"
                        required>
                        <option value="" selected>Select Institute</option>
                        @foreach ($institutes as $item)
                            <option value="{{ $item->institute_code }}">
                                {{ $item->institute_name }} - {{ $item->institute_code }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-sm-4">
                    {{-- <input type="text" style="text-align: start;" placeholder="Institute Title" id="institute_title"
                        class="form-control text-start" readonly disabled> --}}
                </div>

                <div class="col-sm-2 dept_selectopt">
                    <h6 class="mb-0 font-weight-bold" style="text-align: right;">Department</h6>
                </div>

                <div class="col-sm-4 dept_selectopt">
                    <select name="department_code" id="check_assign_department" class="form-control form_wrapper select2">
                        <option value="" selected>Select Department</option>
                        @foreach ($department as $item)
                            <option value="{{ $item->department_code }}">
                                {{ $item->department_code . ' (' . $item->department_name . ')' }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-sm-6 dept_selectopt">
                    {{-- <input type="text" style="text-align: start;" placeholder="Department Title" id="department_title"
                        class="form-control text-start" readonly disabled> --}}
                </div>

                <div class="col-sm-2">
                    <h6 class="mb-0 font-weight-bold" style="text-align: right;">Budget Type</h6>
                </div>

                <div class="col-sm-4">
                    <select name="budget_type_code" id="filter_budget_type" class="form-control form_wrapper select2">
                        <option value="" selected>Select Budget Type</option>
                        @foreach ($budget_account_type as $item)
                            <option value="{{ $item->budget_acc_type_code }}">
                                {{-- {{ $item->budget_acc_type }} --}}
                                {{ $item->budget_acc_type }} - {{ $item->budget_acc_type_code }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-sm-6">
                    {{-- <input type="text" style="text-align: start;" placeholder="Budget Type" id="budget_type_title"
                        class="form-control text-start" readonly disabled> --}}
                </div>

                <div class="col-sm-2">
                    <h6 class="mb-0 font-weight-bold" style="text-align: right;">Budget Group Account</h6>
                </div>

                <div class="col-sm-4">
                    <select name="budget_group_acc_code" id="filter_budget_group" class="form-control form_wrapper select2"
                        data-id="0">
                        <option value="" selected>Select</option>
                        @foreach ($budget_group_accounts as $item)
                            <option value="{{ $item->budget_group_acc_code }}">
                                {{ $item->budget_group_acc }} -
                                {{ $item->budget_group_acc_code }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-sm-6">
                    {{-- <input type="text" style="text-align: start;" placeholder="Budget Group Account Title"
                        id="budget_group_acc_title" class="form-control" readonly disabled> --}}
                </div>

            </div> <!-- end of main row -->

            {{-- <div class="row mt-3">
                    <div class="col-sm-2 offset-sm-10 text-right">
                        <button class="btn btn-sm btn-success" type="submit">Search</button>
                    </div>
                </div> --}}

            {{-- </form> --}}

            <div>
                <div class="table-responsive  scrollitm-t-40">

                    <div class="d-flex justify-content-between align-items-center mb-2">

                        <div class="d-flex align-items-center">

                            <div class="budget-year mr-3" style="width: auto;">
                                <label class="font-weight-bold">Budget Year:</label>
                                <select id="filter_budget_year" class="form-control select2">
                                    <option value="">All Years</option>
                                    @foreach ($years as $year)
                                        <option value="{{ $year->financial_year }}"
                                            {{ $year->financial_year == '2025-26' ? 'selected' : '' }}>
                                            {{ $year->financial_year_code }} - {{ $year->financial_year }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- @if (in_array(auth()->user()->emp_id, ['1002899', '1005359', '1006151'])) --}}
                            <div class="d-flex align-items-center">
                                <div class="budget-approval mr-3" style="width: auto;">
                                    <label class="font-weight-bold">Approval:</label>
                                    <select id="filter_approval_status" class="form-control select2">
                                        <option value="">All</option>
                                        <option value="Pending">Pending</option>
                                        <option value="Submitted">Submitted</option>
                                    </select>
                                </div>
                            </div>
                            {{-- @endif --}}

                            <!-- Search box will be injected here later -->
                            <div id="custom_search_box" class="ml-auto"></div>
                        </div>

                    </div>

                    <table id="example23" style="height:300px;"
                        class="display nowrap text-center table table-hover table-striped table-bordered" cellspacing="0"
                        width="100%">

                        <thead style="color: white;background-color: #16365c; position: sticky !important; top: 0px;">
                            <tr>
                                <th>S.No.</th>
                                <th>Date</th>
                                <th>Budget Year</th>
                                {{-- <th>Company</th>
                                <th>Project</th>
                                <th>Faculty</th> --}}
                                <th class="text-left">Institute</th>
                                <th class="text-left">Department</th>
                                <th class="text-left">Budget Type</th>
                                <th class="text-left">Budget Group Account</th>
                                <th class="text-left">Total Budget</th>
                                {{-- <th>View</th> --}}
                                <th>Print</th>
                                <th>Action</th>
                                {{-- @if (in_array(auth()->user()->emp_id, ['1002899', '1005359', '1006151', '1005713']))
                                @endif --}}
                                <th>Submited</th>
                            </tr>
                        </thead>

                        <tbody id="filtered-budget-table">
                            @foreach ($proposed_annual_budget_list as $key => $item)
                                <tr>
                                    <td>{{ ++$key }}</td>
                                    @php
                                        $budget_total_amount = DB::table('proposed_annual_budget_items')
                                            ->where('pab_id', $item->id)
                                            ->sum('total_budget_amount');

                                        $get_date = DB::table('proposed_annual_budget')
                                            ->where('id', $item->id)
                                            ->first();
                                        $formattedDate = date('d-F-Y', strtotime($get_date->date));
                                    @endphp
                                    <td>{{ date('d-F-Y', strtotime($formattedDate)) }}</td>
                                    <td>{{ $item->budget_year }}</td>
                                    {{-- <td>{{ $item->company_name }} - {{ $item->company_code }}</td> --}}
                                    {{-- <td>{{ $item->project }} - {{ $item->project_code }}</td> --}}
                                    {{-- <td>{{ $item->faculty }} - {{ $item->faculty_code }}</td> --}}
                                    <td class="text-left">{{ $item->institute }} - {{ $item->institute_code }}</td>
                                    <td class="text-left">{{ $item->department }} - {{ $item->department_code }}</td>
                                    <td class="text-left">{{ $item->budget_type }} - {{ $item->budget_type_code }}</td>
                                    <td class="text-left">{{ $item->budget_group_acc }} -
                                        {{ $item->budget_group_acc_code }}</td>
                                    <td class="text-left">{{ $budget_total_amount }}</td>
                                    {{-- <td>
                                        <a href="{{ route('proposedannualbudget-inner', ['id' => $item->id]) }}"
                                            class="btn btn-sm btn-cyan" target="_blank">
                                            Detail
                                        </a>
                                    </td> --}}

                                    <td>
                                        <a href="{{ url('/acc') }}/proposedannualbudget/pdf/{{ $item->id }}"
                                            target="_blank">
                                            <i style="color: #3a825f;" class="fas fa-print mr-4"></i>
                                        </a>
                                    </td>


                                    <td>
                                        {{-- @if ($item->edit_status == 'true') --}}
                                        <a href="{{ route('proposedannualbudget-edit', ['id' => $item->id]) }}"
                                            style="font-size: 10px" class="btn btn-sm btn-success" target="_blank">
                                            Edit
                                        </a>
                                        {{-- @endif --}}
                                    </td>


                                    {{-- @if (in_array(auth()->user()->emp_id, ['1002899', '1005359', '1006151', '1005713'])) --}}
                                    <td>
                                        @if ($item->edit_status == 'true')
                                            <span class="badge bg-danger">Pending</span>
                                        @else
                                            <span class="badge bg-success">Submitted</span>
                                        @endif
                                    </td>
                                    {{-- @endif --}}

                                </tr>
                            @endforeach


                            {{-- Salaries Listing  --}}

                            @foreach ($pab_salaries_listing as $key => $item)
                                <tr>
                                    <td>{{ ++$key }}</td>
                                    @php
                                        $budget_total_amount = DB::table('proposed_annual_budget_salaries_items')
                                            ->where('pabs_id', $item->id)
                                            ->sum('annual_gross_salary');

                                        $get_date = DB::table('proposed_annual_budget_salaries')
                                            ->where('id', $item->id)
                                            ->first();
                                        $formattedDate = date('d-F-Y', strtotime($get_date->date));
                                    @endphp
                                    <td>{{ date('d-F-Y', strtotime($formattedDate)) }}</td>
                                    <td>{{ $item->budget_year }}</td>
                                    <td class="text-left">{{ $item->institute }} - {{ $item->institute_code }}</td>
                                    <td class="text-left">{{ $item->department }} - {{ $item->department_code }}</td>
                                    <td class="text-left">{{ $item->budget_type }} - {{ $item->budget_type_code }}</td>
                                    <td class="text-left">{{ $item->budget_group_acc }} -
                                        {{ $item->budget_group_acc_code }}</td>
                                    <td class="text-left">{{ $budget_total_amount }}</td>
                                    <td>
                                        <a href="{{ url('/acc') }}/proposedannualbudget/salaries/pdf/{{ $item->id }}"
                                            target="_blank">
                                            <i style="color: #3a825f;" class="fas fa-print mr-4"></i>
                                        </a>
                                    </td>

                                    <td>
                                        <a href="{{ route('proposedannualbudgetsalaries-edit', ['id' => $item->id]) }}"
                                            style="font-size: 10px" class="btn btn-sm btn-success" target="_blank">
                                            Edit
                                        </a>
                                    </td>



                                    <td>
                                        @if (empty($item->edit_status == 'true'))
                                            <span class="badge bg-success">Submitted</span>
                                        @else
                                            <span class="badge bg-danger">Pending</span>
                                        @endif
                                    </td>
                                    {{-- @if (in_array(auth()->user()->emp_id, ['1002899', '1005359', '1006151', '1005713']))
                                        <td>
                                            <span style="display:none;">{{ $item->approval ? '1' : '0' }}</span>
                                            <input type="checkbox" {{ $item->approval ? 'checked' : '' }} name="approval"
                                                class="approval-checkbox" data-approval-id="{{ $item->id }}">
                                        </td>
                                    @endif --}}

                                </tr>
                            @endforeach


                            {{-- Salaries Vacant  --}}

                            @foreach ($pab_vacant_salaries_listing as $key => $item)
                                <tr>
                                    <td>{{ ++$key }}</td>
                                    @php
                                        $budget_total_amount = DB::table('proposed_annual_budget_vacant_items')
                                            ->where('pabvp_id', $item->id)
                                            ->sum('total_annua_budget');

                                        $get_date = DB::table('proposed_annual_budget_vacant')
                                            ->where('id', $item->id)
                                            ->first();
                                        $formattedDate = date('d-F-Y', strtotime($get_date->date));
                                    @endphp
                                    <td>{{ date('d-F-Y', strtotime($formattedDate)) }}</td>
                                    <td>{{ $item->budget_year }}</td>
                                    <td class="text-left">{{ $item->institute }} - {{ $item->institute_code }}</td>
                                    <td class="text-left">{{ $item->department }} - {{ $item->department_code }}</td>
                                    <td class="text-left">{{ $item->budget_type }} - {{ $item->budget_type_code }}</td>
                                    <td class="text-left">{{ $item->budget_group_acc }} -
                                        {{ $item->budget_group_acc_code }}</td>
                                    <td class="text-left">{{ $budget_total_amount }}</td>
                                    <td>
                                        <a href="{{ url('/acc') }}/proposedannualbudget/vacant/pdf/{{ $item->id }}"
                                            target="_blank">
                                            <i style="color: #3a825f;" class="fas fa-print mr-4"></i>
                                        </a>
                                    </td>

                                    <td>
                                        <a href="{{ route('proposedannualbudgetvacant-edit', ['id' => $item->id]) }}"
                                            style="font-size: 10px" class="btn btn-sm btn-success" target="_blank">
                                            Edit
                                        </a>
                                    </td>


                                    {{-- @if (in_array(auth()->user()->emp_id, ['1002899', '1005359', '1006151', '1005713']))
                                        <td>
                                            <span style="display:none;">{{ $item->approval ? '1' : '0' }}</span>
                                            <input type="checkbox" {{ $item->approval ? 'checked' : '' }} name="approval"
                                                class="approval-checkbox" data-approval-id="{{ $item->id }}">
                                        </td>
                                    @endif --}}

                                    <td>
                                        @if (empty($item->edit_status == 'true'))
                                            <span class="badge bg-success">Submitted</span>
                                        @else
                                            <span class="badge bg-danger">Pending</span>
                                        @endif
                                    </td>

                                </tr>
                            @endforeach


                            {{-- Salaries Of Other Employees  --}}

                            @foreach ($pab_other_emp_listing as $key => $item)
                                <tr>
                                    <td>{{ ++$key }}</td>
                                    @php
                                        $budget_total_amount = DB::table('annual_budget_other_emp_items')
                                            ->where('paboe_id', $item->id)
                                            ->sum('budget_income');

                                        $get_date = DB::table('annual_budget_other_emp')
                                            ->where('id', $item->id)
                                            ->first();
                                        $formattedDate = date('d-F-Y', strtotime($get_date->date));
                                    @endphp
                                    <td>{{ date('d-F-Y', strtotime($formattedDate)) }}</td>
                                    <td>{{ $item->budget_year }}</td>
                                    <td class="text-left">{{ $item->institute }} - {{ $item->institute_code }}</td>
                                    <td class="text-left">{{ $item->department }} - {{ $item->department_code }}</td>
                                    <td class="text-left">{{ $item->budget_type }} - {{ $item->budget_type_code }}</td>
                                    <td class="text-left">{{ $item->budget_group_acc }} -
                                        {{ $item->budget_group_acc_code }}</td>
                                    <td class="text-left">{{ $budget_total_amount }}</td>
                                    <td>
                                        <a href="{{ url('/acc') }}/proposedannualbudget/other-emp/pdf/{{ $item->id }}"
                                            target="_blank">
                                            <i style="color: #3a825f;" class="fas fa-print mr-4"></i>
                                        </a>
                                    </td>

                                    <td>
                                        <a href="{{ route('proposedannualbudgetotheremp-edit', ['id' => $item->id]) }}"
                                            style="font-size: 10px" class="btn btn-sm btn-success" target="_blank">
                                            Edit
                                        </a>
                                    </td>


                                    {{-- @if (in_array(auth()->user()->emp_id, ['1002899', '1005359', '1006151', '1005713']))
                                        <td>
                                            <span style="display:none;">{{ $item->approval ? '1' : '0' }}</span>
                                            <input type="checkbox" {{ $item->approval ? 'checked' : '' }} name="approval"
                                                class="approval-checkbox" data-approval-id="{{ $item->id }}">
                                        </td>
                                    @endif --}}
                                    <td>
                                        @if (empty($item->edit_status == 'true'))
                                            <span class="badge bg-success">Submitted</span>
                                        @else
                                            <span class="badge bg-danger">Pending</span>
                                        @endif
                                    </td>

                                </tr>
                            @endforeach



                            {{-- Student Hostel Fee Income  --}}

                            @foreach ($pab_hostel_income_listing as $key => $item)
                                <tr>
                                    <td>{{ ++$key }}</td>
                                    @php
                                        $budget_total_amount = DB::table('annual_budget_std_hostel_items')
                                            ->where('pabsh_id', $item->id)
                                            ->sum('budget_income');

                                        $get_date = DB::table('annual_budget_std_hostel')
                                            ->where('id', $item->id)
                                            ->first();
                                        $formattedDate = date('d-F-Y', strtotime($get_date->date));
                                    @endphp
                                    <td>{{ date('d-F-Y', strtotime($formattedDate)) }}</td>
                                    <td>{{ $item->budget_year }}</td>
                                    <td class="text-left">{{ $item->institute }} - {{ $item->institute_code }}</td>
                                    <td class="text-left">{{ $item->department }} - {{ $item->department_code }}</td>
                                    <td class="text-left">{{ $item->budget_type }} - {{ $item->budget_type_code }}</td>
                                    <td class="text-left">{{ $item->budget_group_acc }} -
                                        {{ $item->budget_group_acc_code }}</td>
                                    <td class="text-left">{{ $budget_total_amount }}</td>
                                    <td>
                                        <a href="{{ url('/acc') }}/proposedannualbudget/students-hostel/pdf/{{ $item->id }}"
                                            target="_blank">
                                            <i style="color: #3a825f;" class="fas fa-print mr-4"></i>
                                        </a>
                                    </td>

                                    {{-- @if ($item->edit_status == 'true') --}}
                                    <td>
                                        <a href="{{ route('proposedannualbudgetstudentshostel-edit', ['id' => $item->id]) }}"
                                            style="font-size: 10px" class="btn btn-sm btn-success" target="_blank">
                                            Edit
                                        </a>
                                    </td>
                                    {{-- @else
                                        <td></td>
                                    @endif --}}

                                    {{-- @if (in_array(auth()->user()->emp_id, ['1002899', '1005359', '1006151', '1005713']))
                                        <td>
                                            <span style="display:none;">{{ $item->approval ? '1' : '0' }}</span>
                                            <input type="checkbox" {{ $item->approval ? 'checked' : '' }} name="approval"
                                                class="approval-checkbox" data-approval-id="{{ $item->id }}">
                                        </td>
                                    @endif --}}
                                    <td>


                                        <span class="badge bg-success">Submitted</span>

                                    </td>

                                </tr>
                            @endforeach

                            @foreach ($pab_transport_income_listing as $key => $item)
                                <tr>
                                    <td>{{ ++$key }}</td>
                                    @php
                                        $budget_total_amount = DB::table('annual_budget_std_transport_items')
                                            ->where('pabst_id', $item->id)
                                            ->sum('budget_income');

                                        $get_date = DB::table('annual_budget_std_transport')
                                            ->where('id', $item->id)
                                            ->first();
                                        $formattedDate = date('d-F-Y', strtotime($get_date->date));
                                    @endphp
                                    <td>{{ date('d-F-Y', strtotime($formattedDate)) }}</td>
                                    <td>{{ $item->budget_year }}</td>
                                    <td class="text-left">{{ $item->institute }} - {{ $item->institute_code }}</td>
                                    <td class="text-left">{{ $item->department }} - {{ $item->department_code }}</td>
                                    <td class="text-left">{{ $item->budget_type }} - {{ $item->budget_type_code }}</td>
                                    <td class="text-left">{{ $item->budget_group_acc }} -
                                        {{ $item->budget_group_acc_code }}</td>
                                    <td class="text-left">{{ $budget_total_amount }}</td>
                                    <td>
                                        <a href="{{ url('/acc') }}/proposedannualbudget/students-transport/pdf/{{ $item->id }}"
                                            target="_blank">
                                            <i style="color: #3a825f;" class="fas fa-print mr-4"></i>
                                        </a>
                                    </td>

                                    {{-- @if ($item->edit_status == 'true') --}}
                                    <td>
                                        <a href="{{ route('proposedannualbudgetstudentstransport-edit', ['id' => $item->id]) }}"
                                            style="font-size: 10px" class="btn btn-sm btn-success" target="_blank">
                                            Edit
                                        </a>
                                    </td>
                                    {{-- @else
                                        <td></td>
                                    @endif --}}

                                    {{-- @if (in_array(auth()->user()->emp_id, ['1002899', '1005359', '1006151', '1005713']))
                                        <td>
                                            <span style="display:none;">{{ $item->approval ? '1' : '0' }}</span>
                                            <input type="checkbox" {{ $item->approval ? 'checked' : '' }} name="approval"
                                                class="approval-checkbox" data-approval-id="{{ $item->id }}">
                                        </td>
                                    @endif --}}
                                    <td>


                                        <span class="badge bg-success">Submitted</span>

                                    </td>

                                </tr>
                            @endforeach


                            @foreach ($pab_other_fee_income_listing as $key => $item)
                                <tr>
                                    <td>{{ ++$key }}</td>
                                    @php
                                        $budget_total_amount = DB::table('annual_budget_other_fee_income_items')
                                            ->where('pabofi_id', $item->id)
                                            ->sum('budget_income');

                                        $get_date = DB::table('annual_budget_other_fee_income')
                                            ->where('id', $item->id)
                                            ->first();
                                        $formattedDate = date('d-F-Y', strtotime($get_date->date));
                                    @endphp
                                    <td>{{ date('d-F-Y', strtotime($formattedDate)) }}</td>
                                    <td>{{ $item->budget_year }}</td>
                                    <td class="text-left">{{ $item->institute }} - {{ $item->institute_code }}</td>
                                    <td class="text-left">{{ $item->department }} - {{ $item->department_code }}</td>
                                    <td class="text-left">{{ $item->budget_type }} - {{ $item->budget_type_code }}</td>
                                    <td class="text-left">{{ $item->budget_group_acc }} -
                                        {{ $item->budget_group_acc_code }}</td>
                                    <td class="text-left">{{ $budget_total_amount }}</td>
                                    <td>
                                        <a href="{{ url('/acc') }}/proposedannualbudget/other-fee-income/pdf/{{ $item->id }}"
                                            target="_blank">
                                            <i style="color: #3a825f;" class="fas fa-print mr-4"></i>
                                        </a>
                                    </td>

                                    @if ($item->edit_status == 'true')
                                        <td>
                                            <a href="{{ route('proposedannualbudgetotherfeeincome-edit', ['id' => $item->id]) }}"
                                                style="font-size: 10px" class="btn btn-sm btn-success" target="_blank">
                                                Edit
                                            </a>
                                        </td>
                                    @else
                                        <td></td>
                                    @endif

                                    <td>
                                        @if (empty($item->edit_status == 'true'))
                                            <span class="badge bg-success">Submitted</span>
                                        @else
                                            <span class="badge bg-danger">Pending</span>
                                        @endif
                                    </td>

                                </tr>
                            @endforeach


                            @foreach ($pab_other_income_listing as $key => $item)
                                <tr>
                                    <td>{{ ++$key }}</td>
                                    @php
                                        $budget_total_amount = DB::table('annual_budget_other_income_items')
                                            ->where('paboi_id', $item->id)
                                            ->sum('budget_income');

                                        $get_date = DB::table('annual_budget_other_income')
                                            ->where('id', $item->id)
                                            ->first();
                                        $formattedDate = date('d-F-Y', strtotime($get_date->date));
                                    @endphp
                                    <td>{{ date('d-F-Y', strtotime($formattedDate)) }}</td>
                                    <td>{{ $item->budget_year }}</td>
                                    <td class="text-left">{{ $item->institute }} - {{ $item->institute_code }}</td>
                                    <td class="text-left">{{ $item->department }} - {{ $item->department_id }}</td>
                                    <td class="text-left">{{ $item->budget_type }} - {{ $item->budget_type_code }}</td>
                                    <td class="text-left">{{ $item->budget_group_acc }} -
                                        {{ $item->budget_group_acc_code }}</td>
                                    <td class="text-left">{{ $budget_total_amount }}</td>
                                    <td>
                                        <a href="{{ url('/acc') }}/proposedannualbudget/other-income/pdf/{{ $item->id }}"
                                            target="_blank">
                                            <i style="color: #3a825f;" class="fas fa-print mr-4"></i>
                                        </a>
                                    </td>

                                    <td>
                                        <a href="{{ route('proposedannualbudgetotherincome-edit', ['id' => $item->id]) }}"
                                            style="font-size: 10px" class="btn btn-sm btn-success" target="_blank">
                                            Edit
                                        </a>
                                    </td>


                                    <td>
                                        @if ($item->edit_status == 'false')
                                            <span class="badge bg-success">Submitted</span>
                                        @else
                                            <span class="badge bg-danger">Pending</span>
                                        @endif
                                    </td>

                                </tr>
                            @endforeach

                        </tbody>
                    </table>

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
    <script>
        var institutes = @json($institutes);

        $(document).ready(function() {
            $('#filter_budget_year').val('2025-26').trigger('change');
        });


        $(document).ready(function() {

            $('#filter_budget_institute').on('change', function() {
                var fullText = $(this).find('option:selected').text();

                // Set the full text in the disabled input field
                $('#institute_title').val(fullText);
            });

            $('#filter_budget_type').on('change', function() {
                var fullText = $(this).find('option:selected').text();

                // Set the full text in the disabled input field
                $('#budget_type_title').val(fullText);
            });

            $('#filter_budget_group').on('change', function() {
                var fullText = $(this).find('option:selected').text();

                // Set the full text in the disabled input field
                $('#budget_group_acc_title').val(fullText);
            });

            var table = $('#example23').DataTable({
                responsive: false,
                orderCellsTop: true,
                fixedHeader: true,
                paging: false,
                order: [
                    [1, 'desc']
                ] // here “1” is column 2 in the UI
            });

            $('#filter_budget_year').on('change', function() {
                var year = $(this).val();
                table.column(2).search(year).draw(); // 4 is the Budget Year column index (0-based)
            });


            $('#filter_budget_year').select2({
                width: '400%'
            });

            $('#filter_budget_institute').select2({
                width: '100%' // important to apply full width
            });

            $('#filter_budget_institute').on('change', function() {
                var ins = $(this).val();
                var year = $('#filter_budget_year').val();
                table.column(3).search(ins).draw(); // 3 is the Institute column index (0-based)
                table.column(2).search(year).draw(); // 2 is the Budget Year column index (0-based)
            });


            $('#filter_budget_type').on('change', function() {
                var type = $(this).val();
                var ins = $('#filter_budget_institute').val();
                var year = $('#filter_budget_year').val();
                table.column(3).search(ins).draw(); // 3 is the Institute column index (0-based)
                table.column(2).search(year).draw(); // 2 is the Year column index (0-based)
                table.column(5).search(type).draw(); // 5 is the Budget Year column index (0-based)
            });

            $('#filter_budget_group').on('change', function() {
                var group = $(this).val();
                var type = $('#filter_budget_type').val();
                var ins = $('#filter_budget_institute').val();
                var year = $('#filter_budget_year').val();
                table.column(3).search(ins).draw(); // 3 is the Institute column index (0-based)
                table.column(2).search(year).draw(); // 2 is the Budget Year column index (0-based)
                table.column(5).search(type).draw(); // 5 is the Budget Type column index (0-based)
                table.column(6).search(group).draw(); // 6 is the Budget Group column index (0-based)
            });


            $("#example23_filter").appendTo("#custom_search_box").addClass("d-inline-block").css("margin-left",
                "20px");

            $('#filter_approval_status').on('change', function() {
                var selectedValue = $(this).val();
                table.column(-1).search(selectedValue).draw(); // -1 means last column
            });

            $('.approval-checkbox').on('click', function(e) {
                e.preventDefault(); // stop default behavior

                let checkbox = $(this);
                let originalState = checkbox.is(':checked'); // current click state (future)
                let approvalId = checkbox.data('approval-id');
                let isChecked = originalState ? 1 : 0;

                Swal.fire({
                    title: 'Are you sure?',
                    text: isChecked ? "You want to Approve this Proposed Annual Budget?" :
                        "You want to Disapprove this Proposed Annual Budget?",
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, confirm it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: '{{ route('proposedannualbudget-approval') }}',
                            type: 'POST',
                            data: {
                                _token: '{{ csrf_token() }}',
                                id: approvalId,
                                approval: isChecked
                            },
                            success: function(response) {
                                Swal.fire({
                                    title: 'Success!',
                                    text: response.message ||
                                        'Status Updated Successfully.',
                                    icon: 'success',
                                    timer: 2000,
                                    showConfirmButton: false
                                });

                                setTimeout(function() {
                                    window.location.reload();
                                }, 2000);

                                // Keep the new state
                                checkbox.prop('checked', originalState);
                            },
                            error: function() {
                                // Revert checkbox to previous state on error
                                checkbox.prop('checked', !originalState);

                                Swal.fire({
                                    title: 'Error!',
                                    text: 'Something went wrong while updating.',
                                    icon: 'error'
                                });
                            }
                        });
                    } else {
                        // Revert checkbox if user cancels
                        checkbox.prop('checked', !originalState);
                    }
                });
            });

            $('#proposed_annual_budget').on('submit', function(e) {
                e.preventDefault(); // Prevent form reload

                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                var formData = $(this).serialize(); // serialized string
                var year = $('#filter_budget_year').val();
                formData += '&year=' + encodeURIComponent(year); // append year

                $.ajax({
                    url: "{{ route('proposedannualbudget-draftlisting-search') }}",
                    method: "POST",
                    data: formData,
                    beforeSend: function() {
                        $('#filtered-budget-table').html(
                            '<tr><td colspan="13" class="text-center">Loading...</td></tr>');
                    },
                    success: function(response) {
                        $('#filtered-budget-table').html(response);

                    },
                    error: function() {
                        alert("An error occurred while fetching data.");
                    }
                });
            });

        });

        $('#filter_budget_year').change(function() {

            var selectedinstituteCode = $('#filter_budget_year').val();
            $('#budget_item_for_project_title').val('');

            // New Condition Department 
            if (selectedinstituteCode == "ADMIN") {
                $('.dept_selectopt').show();
                $('.dept_selectopt_2').hide();
                $('.select2').select2();

            } else {
                $('.dept_selectopt').hide();
                $('.dept_selectopt_2').show();
            }
            // New Condition Department
            const foundinstitute = institutes.find(item => item.institute_code ===
                selectedinstituteCode)
            const institutename = foundinstitute ? foundinstitute.institute_name : '';

            $('#institute_title').val(institutename)

        });
    </script>
@endsection
