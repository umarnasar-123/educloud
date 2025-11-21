{{-- @extends('layout.main') --}}

@extends('layout.finance_main')
@section('title', 'Proposed Annual Budget For Other Income')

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
            min-width: 200px;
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
        }

        form.form-box.form.pt-3:hover {
            box-shadow: 5px 5px 5px #333F4F;
            transition: all 0.9s ease;
        }

        .white-box {
            border: 2px solid #fff;
            border-radius: 10px;
        }

        .dept_selectopt {
            display: none;
        }

        span.select2.select2-container.select2-container--default {
            width: 220px
        }

        table thead tr th {
            background: #333f4f;
            color: #fff;
            position: sticky;
            top: 0;
            z-index: 1;
        }

        tbody tr td {
            font-size: 14px;
            font-weight: 500;
            border: 2px solid #333F4F !important;
            vertical-align: middle !important;
        }

        .btn-clr {
            background-color: #333f4f;
        }

        .btn-clr:hover {
            color: #333f4f;
            background: #fff;
            border: 1px solid #333f4f;
            transition: 0.8s;
            -webkit-transition-duration: 0.4s;
            transition-duration: 0.4s;
            box-shadow: 0 12px 16px 0 rgba(0, 0, 0, 0.24), 0 17px 50px 0 rgba(0, 0, 0, 0.19);
        }

        .hidecolumn {
            display: none !important;
        }
    </style>


    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card mt-lg-n5">

        <div class="card-body">
            {{-- <div class="p-3">
            <h2 class="text-center title" style="font-weight: 700;">BUDGET MANAGEMENT SYSTEM</h2>
            <h3 class="text-center title font-weight-bold">Proposed Annual budget</h3>
        </div> --}}

            <div class="form-head mb-2 text-center">
                <div class="white-box p-1">
                    <h4>BUDGET MANAGEMENT SYSTEM</h4>
                    <h4>Hamdard University</h4>
                    <h4>@yield('title')</h4>
                </div>
            </div>
            {{-- container --}}
            {{-- @if (session()->has('status'))
                <div class="row" style="margin-top: 8px !important;">
                    <div class="col-md-12">
                        <div class="alert alert-success">
                            {{ session()->get('status') }}
                        </div>
                    </div>
                </div>
            @endif --}}

            <div class="">

                <div class="nav nav-tabs" id="nav-tab" role="tablist"
                    style="gap: 3px; display: grid !important; grid-template-columns: 1fr 1fr 1fr 1fr 1fr 1fr 1fr !important;  border-block-start: 2px solid #343a40; padding-top: 10px; padding-bottom: 2%;">
                    {{-- <button class="nav-item nav-link active button" id="nav-home-tab" data-toggle="tab" href="#nav-home"
                        role="tab" aria-controls="nav-home" aria-selected="true">Create New</button> --}}
                    <button type="button" id="create_form" class="button nav-link button btn-clr">Create New</button>
                    <button type="submit" class="btn btn-dropbox btn-clr" id="save" name="submit_type"
                        value="save">Save</button>
                    <button type="button" id="print" onclick="print_pdf()" class="btn btn-dropbox Btn nav-link button"
                        disabled>Print</button>
                    <button type="button" class="btn btn-dropbox btn-clr" id="view"
                        class="btn btn-dropbox btn-clr">Proposed Listing</button>

                    @if (auth()->user()->emp_id == '1002899' || auth()->user()->emp_id == '10012' || auth()->user()->emp_id == '1005359')
                        <button type="button" class="btn btn-dropbox btn-clr" id="draft"
                            class="btn btn-dropbox btn-clr">Draft Listing</button>
                    @endif
                </div>

                @if (session()->has('error'))
                    <div class="row" style="margin-top: 8px !important;">
                        <div class="col-md-12">
                            <div class="alert alert-danger">
                                {{ session()->get('error') }}
                            </div>
                        </div>
                    </div>
                @endif

                @if (session()->has('status'))
                    <div class="row" style="margin-top: 8px !important;">
                        <div class="col-md-12">
                            <div class="alert alert-success">
                                {{ session()->get('status') }}
                            </div>
                        </div>
                    </div>
                @endif

                <form id="proposed_annual_budget_other_income">
                    @csrf

                    <input type="hidden" name="saved_as" id="saved_as" value=''>
                    {{-- <input type="hidden" name="total_amount" id="total_amount" value='0'> --}}

                    <div class="form">
                        <div class="container mb-3 justify-content-center border pt-0 py-2 rounded row-with-shadow"
                            style="border-inline: 9px solid #16365c !important; } ">
                            <div class="row justify-content-center align-items-center g-2">

                                <div class="col-md-2">
                                    <div class="form-group">

                                        <label class="mb-0 font-weight-bold">PABOI No.</label>

                                        <div class="input-group mb-0 form-input">
                                            <input type="text" class="form-control custom-placeholder"
                                                placeholder="PABVP No" name="paboi_id" readonly id="paboi_id"
                                                value="{{ $paboi_id }}"
                                                style="border: 2px solid #c1c1c1;height: 32px !important;">
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label class="mb-0 font-weight-bold">Financial / Budget year:</label>
                                        <div class="input-group mb-0 form-input">
                                            <select name="budget_year" id="budget_year"
                                                class="form-control form_wrapper select2" required>
                                                {{-- <option disabled selected>Select Financial Year</option> --}}
                                                @foreach ($years as $year)
                                                    <option value="{{ $year->financial_year }}">
                                                        {{ $year->financial_year_code }} -
                                                        {{ $year->financial_year }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            {{-- <input type="text" name="budget_year" id="budget_year" placeholder="year"
                                                class="form-control " value="" style="height: 32px !important;"> --}}
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label class="mb-0 font-weight-bold">Date :</label>
                                        <div class="input-group mb-0 form-input">
                                            <input type="date" name="date" id="" placeholder="Date"
                                                class="form-control " value="" style="height: 32px !important;">
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>

                        <!-- Company Code Row -->
                        <div class="row mb-2 align-items-center border py-2 rounded row-with-shadow"
                            style="border-block: 9px solid #16365c !important;">
                            <div class="col-sm-2" style="text-align: right;">
                                <h6 class="mb-0 font-weight-bold">Company</h6>
                            </div>

                            <div class="col-md-2">
                                @php
                                    $company_list = DB::select('select * from acc_companies');
                                @endphp
                                <select name="company_code" id="check_assign_company"
                                    class="form-control form_wrapper select2" required>
                                    <option value="" disabled selected>Select</option>
                                    @foreach ($companies as $item)
                                        <option value="{{ $item->company_code }}">
                                            {{ $item->company_code }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-sm-8">
                                <input type="text" style="text-align: left;" placeholder="Company Title"
                                    id="company_title" class="form-control" disabled>
                            </div>

                            <div class="col-sm-2 d-none">
                                <h6 class="mb-0 font-weight-bold" style="text-align: right;">Project</h6>
                            </div>

                            <div class="col-sm-2 d-none">
                                <select name="project_code" id="check_assign_project"
                                    class="form-control form_wrapper select2" required>
                                    <option value="" disabled selected>Select</option>
                                </select>
                            </div>

                            <div class="col-sm-8 d-none">
                                <input type="text" style="text-align: start;" placeholder="Project Title"
                                    id="project_title" class="form-control" readonly disabled>
                            </div>

                            <div class="col-sm-2 d-none">
                                <h6 class="mb-0 font-weight-bold" style="text-align: right;">Faculty / business Area </h6>
                            </div>

                            <div class="col-sm-2 d-none">
                                <select name="faculty_code" id="check_assign_faculty"
                                    class="form-control form_wrapper select2" required>
                                    <option value="" disabled selected>Select</option>
                                    @foreach ($faculties as $item)
                                        <option value="{{ $item->faculty_code }}">
                                            {{ $item->faculty_code . ' (' . $item->faculty_name . ')' }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-sm-8 d-none">
                                <input type="text" style="text-align: start;" placeholder="faculty Title"
                                    id="faculty_title" class="form-control" readonly disabled>
                            </div>

                            <div class="col-sm-2">
                                <h6 class="mb-0 font-weight-bold" style="text-align: right;">Institue / Operating Unit
                                </h6>
                            </div>

                            <div class="col-sm-2">
                                <select name="institute_code" id="check_assign_institute"
                                    class="form-control form_wrapper select2" required>
                                    <option value="" disabled selected>Select</option>
                                    @foreach ($institutes as $item)
                                        <option value="{{ $item->institute_code }}">
                                            {{ $item->institute_code . ' (' . $item->institute_name . ')' }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-sm-8">
                                <input type="text" style="text-align: start;" placeholder="Institute Title"
                                    id="institute_title" class="form-control" readonly disabled>
                            </div>

                            <div class="col-sm-2 dept_selectopt">
                                <h6 class="mb-0 font-weight-bold" style="text-align: right;">Department</h6>
                            </div>

                            <div class="col-sm-2 dept_selectopt">
                                <select name="department_id" id="check_assign_department"
                                    class="form-control form_wrapper select2" required>
                                    <option value="" disabled selected>Select</option>
                                    @foreach ($department as $item)
                                        <option value="{{ $item->department_code }}">
                                            {{ $item->department_code . ' (' . $item->department_name . ')' }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-sm-8 dept_selectopt">
                                <input type="text" style="text-align: start;" placeholder="department Title"
                                    id="department_title" class="form-control text-start" readonly disabled>
                            </div>

                            <div class="col-sm-2">
                                <h6 class="mb-0 font-weight-bold" style="text-align: right;">Budget Type</h6>
                            </div>

                            <div class="col-sm-2">
                                <select name="budget_type" id="check_assign_budget_type"
                                    class="form-control form_wrapper select2" required>
                                    <option value="" disabled selected>Select</option>
                                    @foreach ($budget_account_type as $item)
                                        <option value="{{ $item->budget_acc_type_code }}">
                                            {{ $item->budget_acc_type }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- <div class="col-sm-2">
                                <select name="budget_type" id="check_assign_budget_type"
                                    class="form-control form_wrapper select2" required>
                                    <option value="" disabled>Select</option>
                                    @foreach ($budget_account_type as $item)
                                        <option value="{{ $item->budget_acc_type_code }}"
                                            {{ $item->budget_acc_type == 'SALARIES & ALLOWANCES' ? 'id=defaultBudgetType' : '' }}>
                                            {{ $item->budget_acc_type }}
                                        </option>
                                    @endforeach
                                </select>
                            </div> --}}

                            <div class="col-sm-8">
                                <input type="text" style="text-align: left;" placeholder="Budget Type Title"
                                    id="budget_type_title" class="form-control" disabled>
                            </div>

                            <div class="col-sm-2">
                                <h6 class="mb-0 font-weight-bold" style="text-align: right;">Budget Group Account</h6>
                            </div>

                            <div class="col-sm-2">
                                <select name="budget_group_acc" id="group_acc_code"
                                    class="form-control form_wrapper select2" required onchange="getItems(this)">>
                                    <option value="" disabled selected>Select</option>
                                    @foreach ($budget_group_accounts as $item)
                                        <option value="{{ $item->budget_group_acc_code }}">
                                            {{ $item->budget_group_acc_code }} - {{ $item->budget_group_acc }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-sm-8">
                                <input type="text" style="text-align: start;" placeholder="Budget Group Account Title"
                                    id="budget_group_acc_title" class="form-control" readonly disabled>
                            </div>

                            <div class="col-sm-2">
                                <h6 class="mb-0 font-weight-bold" style="text-align: right;">Budget Items For Project</h6>
                            </div>

                            <div class="col-sm-2">
                                <select name="budget_item" id="check_assign_budget_item_for_project"
                                    class="form-control form_wrapper select2">
                                    <option value="" disabled selected>Select</option>
                                </select>
                            </div>

                            <div class="col-sm-8">
                                <input type="text" placeholder="Budget Items For Project Title"
                                    id="budget_item_for_project_title" class="form-control" disabled>
                            </div>

                        </div>

                        <div class="table-responsive m-t-40">
                            <table id="myDataTable"
                                class="appendrowtable display nowrap table table-hover table-striped table-bordered"
                                style="width:100%">

                                <thead style="color: white;background-color: #16365c;">
                                    <tr>
                                        <th style="text-align:center;"> <input type="checkbox" id="SelectAllRow"></th>
                                        <th class="dept_selectopt_2">Department</th>
                                        <th>Item</th>
                                        <th class="hidecolumn">Quantity</th>
                                        <th class="hidecolumn">Rate</th>
                                        <th class="hidecolumn">Actual Income</th>
                                        <th>Quantity</th>
                                        <th>Rate</th>
                                        <th>Budget Income</th>
                                        <th>Remarks</th>
                                    </tr>
                                </thead>

                                @php
                                    $row_index = 0;
                                    $row_index++;
                                @endphp

                                <tbody>
                                    <tr>
                                        <td style="text-align:center;padding: 18px;">
                                            <input type="checkbox" class="deleteRowbyCheckbox">
                                        </td>

                                        <td class="dept_selectopt_2" align="center">
                                            <select class="form-select custom-select select2" row_index="0"
                                                style="text-align:center; width:100%;" id="check_assign_department"
                                                name="items[0][department_id]">
                                                <option style="width: 200px" value="">Select</option>
                                                @foreach ($department as $item)
                                                    <option value="{{ $item->department_code }}">
                                                        {{ $item->department_name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </td>

                                        <td align="center">
                                            <select class="form-select custom-select select2" row_index="0"
                                                style="text-align:center; width:100%;" id="check_item_code"
                                                name="items[0][item_code]">
                                                <option style="width: 200px" value="">Select</option>
                                            </select>
                                        </td>

                                        <td align="center" class="hidecolumn">
                                            <div class="quantity">
                                                <button class="minus" type="button"
                                                    aria-label="Decrease">&minus;</button>
                                                <input type="number" minlength="0" class="input-box input1 submitted"
                                                    name="items[0][item_quantity]" placeholder="" id="input10"
                                                    inputattr="0" min="1">
                                                <button class="plus" type="button"
                                                    aria-label="Increase">&plus;</button>
                                            </div>
                                        </td>

                                        <td align="center" class="hidecolumn">
                                            <input type="number" name="items[0][item_rate]" id='item_rate_0'
                                                row_index="0" class="expened-text item_rate">
                                        </td>

                                        <td align="center" class="hidecolumn">
                                            <input type="number" name="items[0][actual_income]" id="actual_income_0"
                                                row_index="0" class="expened-text actual_income">
                                        </td>

                                        <td align="center">
                                            <div class="quantity">

                                                <input type="number" minlength="0"
                                                    class="input-box input1 submitted quantity" name="items[0][quantity]"
                                                    id="quantity_0" placeholder="" row_index="0" inputattr="0"
                                                    min="1">
                                            </div>
                                        </td>

                                        <td align="center">
                                            <input type="number" name="items[0][rate]" id="rate_0" row_index="0"
                                                class="expened-text rate">
                                        </td>

                                        <td align="center">
                                            <input type="number" name="items[0][budget_income]" id="budget_income_0"
                                                row_index="0" class="expened-text" readonly>
                                        </td>

                                        <td align="center">
                                            <input type="text" name="items[0][remarks]" id="remarks_0" row_index="0"
                                                class="expened-text">
                                        </td>
                                    </tr>
                                </tbody>

                                <tfoot style=" color: white; background: #16365c;">
                                    <tr>
                                        <th>Total</th>
                                        <th class="dept_selectopt_2"></th>
                                        <th></th>
                                        <th class="hidecolumn"></th>
                                        <th class="hidecolumn"></th>
                                        <th class="hidecolumn"></th>
                                        <th></th>
                                        <th id="totalInput2"></th>
                                        <th></th>
                                        <th></th>
                                    </tr>
                                </tfoot>

                            </table>

                            <button type="button" id="addSelected" class="btn btn-skype">
                                <svg width="16px" height="16px" viewBox="0 0 24 24" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M12 4a1 1 0 0 1 1 1v6h6a1 1 0 1 1 0 2h-6v6a1 1 0 1 1-2 0v-6H5a1 1 0 1 1 0-2h6V5a1 1 0 0 1 1-1z"
                                        fill="#ffffff" />
                                </svg>Add
                            </button>

                            <button type="button" id="deleteSelected" class="btn btn-danger"><svg
                                    xmlns="http://www.w3.org/2000/svg" style="margin-right: 3px;" width="16"
                                    height="16" fill="currentColor" class="bi bi-trash" viewBox="0 0 16 16">
                                    <path
                                        d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5Zm2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5Zm3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0V6Z" />
                                    <path
                                        d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1v1ZM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4H4.118ZM2.5 3h11V2h-11v1Z" />
                                </svg>Delete
                            </button>

                        </div>
                    </div>

                </form>
            </div>
        </div>

        <div class="card show_proposed_listing" style="display: none">

            <div class="card-body">
                <h4 class="card-title"></h4>
                <h6 class="card-subtitle"></h6>
                <div class="table-responsive  scrollitm-t-40">
                    <table id="proposed_table"
                        class="display nowrap text-center table table-hover table-striped table-bordered" cellspacing="0"
                        width="100%">

                        <thead>
                            <tr>
                                <th>S.No.</th>
                                {{-- <th class="dept_selectopt_2">Department</th> --}}
                                <th>Date</th>
                                <th>Budget Year</th>
                                <th>Company</th>
                                <th>Institue</th>
                                <th>Department</th>
                                <th>Budget Type</th>
                                <th>Budget Groupc Acc</th>
                                <th>Budget Item</th>
                                <th>Status</th>
                                <th>Edit</th>
                                <th>Submit</th>
                                @if (in_array(auth()->user()->emp_id, ['1002899', '1005359', '1006151']))
                                    <th>Approval</th>
                                @endif
                            </tr>
                        </thead>

                        <tbody>

                            @foreach ($paboi_proposed as $key => $item)
                                <tr>

                                    <td>
                                        <a href="/acc/proposedannualbudget/other-income/pdf/{{ $item->id }}"
                                            target="_blank">
                                            <i style="color: #3a825f;" class="fas fa-print mr-4"></i>
                                        </a>{{ $loop->iteration }}
                                    </td>
                                    <td>{{ \Carbon\Carbon::parse($item->date)->format('Y-m-d') }}</td>
                                    {{-- <td>{{ $item->pabvp_no }}</td> --}}
                                    <td>{{ $item->budget_year }}</td>
                                    <td>{{ $item->company_code }}</td>
                                    <td>{{ $item->institute_code }}</td>
                                    <td>{{ $item->department_id }}</td>
                                    <td>{{ $item->budget_type }}</td>
                                    <td>{{ $item->budget_group_acc }}</td>
                                    <td>{{ $item->budget_item }}</td>
                                    <td class="status">
                                        @if ($item->status == 'Active')
                                            <span style="font-size: 11px; font-weight: 600;"
                                                class="badge badge-cyan text-capitalize">{{ $item->status }}</span>
                                        @else
                                            <span style="font-size: 11px; font-weight: 600;"
                                                class="badge badge-cyan text-capitalize">{{ $item->status }}</span>
                                        @endif
                                    </td>

                                    @if ($item->approval != '1')
                                        <td>
                                            @if ($item->edit_status == 'true')
                                                <a href="{{ route('proposedannualbudgetotherincome-edit', ['id' => $item->id]) }}"
                                                    style="font-size: 10px" class="btn btn-info" target="_blank">
                                                    Edit
                                                </a>
                                            @endif
                                        </td>
                                        <td>
                                            @if ($item->edit_status == 'true')
                                                <a href="{{ route('proposedannualbudgetotherincome-submit', ['id' => $item->id]) }}"
                                                    style="font-size: 10px" class="btn btn-sm btn-success">
                                                    Submit
                                                </a>
                                            @endif
                                        </td>
                                    @else
                                        <td></td>
                                        <td></td>
                                    @endif
                                    {{-- <td><a href="{{ route('proposedannualbudgetvacant-inner', ['id' => $item->id]) }}"
                                            style="font-size: 10px" class="btn btn-primary" target="_blank">Detail</a>
                                    </td> --}}
                                    @if (in_array(auth()->user()->emp_id, ['1002899', '1005359', '1006151']))
                                        <td>
                                            <input type="checkbox" {{ $item->approval ? 'checked' : '' }} name="approval"
                                                class="approval-checkbox" data-approval-id="{{ $item->id }}">
                                        </td>
                                    @endif
                                </tr>
                            @endforeach

                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="card show_draft_listing" style="display: none">

            <div class="card-body">
                <h4 class="card-title"></h4>
                <h6 class="card-subtitle"></h6>
                <div class="table-responsive  scrollitm-t-40">
                    <table id="draft_table"
                        class="display nowrap text-center table table-hover table-striped table-bordered" cellspacing="0"
                        width="100%">

                        <thead>
                            <tr>
                                <th>Edit</th>
                                <th>S.No.</th>
                                {{-- <th class="dept_selectopt_2">Department</th> --}}
                                <th>Date</th>
                                <th>Budget Year</th>
                                <th>Company</th>
                                <th>Institue</th>
                                <th>Department</th>
                                <th>Budget Type</th>
                                <th>Budget Groupc Acc</th>
                                <th>Budget Item</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>

                            @foreach ($paboi_draft as $key => $item)
                                <tr>
                                    <td>
                                        <a href="{{ route('proposedannualbudgetotherincome-edit', ['id' => $item->id]) }}"
                                            style="font-size: 10px" class="btn btn-info" target="_blank">
                                            Edit
                                        </a>
                                    </td>
                                    <td>
                                        <a href="/acc/proposedannualbudget/other-income/pdf/{{ $item->id }}"
                                            target="_blank">
                                            <i style="color: #3a825f;" class="fas fa-print mr-4"></i>
                                        </a>{{ $loop->iteration }}
                                    </td>
                                    <td>{{ \Carbon\Carbon::parse($item->date)->format('Y-m-d') }}</td>
                                    {{-- <td>{{ $item->pabvp_no }}</td> --}}
                                    <td>{{ $item->budget_year }}</td>
                                    <td>{{ $item->company_code }}</td>
                                    <td>{{ $item->institute_code }}</td>
                                    <td>{{ $item->department_id }}</td>
                                    <td>{{ $item->budget_type }}</td>
                                    <td>{{ $item->budget_group_acc }}</td>
                                    <td>{{ $item->budget_item }}</td>
                                    <td class="status">
                                        @if ($item->status == 'Active')
                                            <span style="font-size: 11px; font-weight: 600;"
                                                class="badge badge-success">{{ $item->status }}</span>
                                        @else
                                            <span style="font-size: 11px; font-weight: 600;"
                                                class="badge badge-danger">{{ $item->status }}</span>
                                        @endif
                                    </td>
                                    {{-- <td><a href="{{ route('proposedannualbudgetvacant-inner', ['id' => $item->id]) }}"
                                            style="font-size: 10px" class="btn btn-primary" target="_blank">Detail</a>
                                    </td> --}}
                                </tr>
                            @endforeach

                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <script>
            var items = @json($items);

            function getTotal(selected, index) {
                var selectedValue = selected.value;
                var rowIndex = selected.name.match(/\d+/)[0];

                qty = $(`[name="items[${rowIndex}][total_qty]"]`).val()
                // alert(qty)
                budget = $(`[name="items[${rowIndex}][per_qty_budget]"]`).val()
                // alert(budget)
                if (qty && budget) {
                    total = parseInt(qty) * parseInt(budget)

                    $(`[name="items[${rowIndex}][total_budget_amount]"]`).val(total)
                    calculateTotalBudget()
                }
            }

            function calculateTotalBudget() {
                var totalBudget = 0;

                // Iterate through each row in the table body
                $('#myDataTable tbody tr').each(function() {
                    // Get the quantity and per quantity budget values for the current row
                    // var quantity = parseFloat($(this).find('input[name^="items["][name$="[total_qty]"]').val()) || 0;
                    var Budget = parseFloat($(this).find('input[name^="items["][name$="[total_budget_amount]"]')
                        .val()) || 0;

                    // Calculate the row's total budget and add it to the overall total
                    var rowTotal = Budget;
                    totalBudget += rowTotal;
                });

                console.log(totalBudget, "total");
                // Update the total budget in the table footer
                // $('#totalInput1').text(totalBudget.toFixed(2));
                $('#totalInput2').html(totalBudget.toFixed(2));
                $('#total_amount').val(totalBudget.toFixed(2))
            }
        </script>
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

        <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>

        <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>

        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11">
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script>
            //submit form
            //-----------------------------------------------------------------------
            $("#save").click(function() {
                $('#saved_as').val('active');
                var formData = new FormData($("#proposed_annual_budget_other_income")[0]);
                var url =
                    "{{ route('proposedannualbudgetotherincome-store') }}"; // the script where you handle the form input.

                $.ajax({
                    type: "POST",
                    enctype: 'multipart/form-data',
                    url: url,
                    data: formData,
                    processData: false, // Important! Prevent jQuery from automatically processing the data
                    contentType: false,

                    beforeSend: function() {
                        $('.loader').show();
                    },

                    complete: function() {
                        $('.loader').hide();
                    },

                    success: function(data) {
                        if (!data.status) {
                            if (Array.isArray(data.message)) {
                                var string = data.message.join('\n');

                            } else {
                                var string = data.message
                            }
                            swal.fire('error',
                                string, "error");
                        }

                        if (data.status) {
                            swal.fire('Operation Successful',
                                data.message, "success");
                            $('#save').prop('disabled', true);
                            $('#print').prop('disabled', false);
                            $('.submitted').prop('disabled', true);
                            window.location.reload();
                        }
                    }
                });

                return false; // avoid to execute the actual submit of the form.
            });

            //-----------------------------------------------------------------------

            function print_pdf() {

                var paboi_id = $('#paboi_id').val();
                alert(paboi_id);

                var url = '/acc/proposedannualbudget/other-income/pdf/' + paboi_id;
                console.log("Print Url: ", url);

                $.ajax({
                    type: "GET",
                    url: url,
                    xhrFields: {
                        responseType: 'blob' // Set response type to blob
                    },

                    beforeSend: function() {
                        $('.loader').show();
                    },

                    complete: function() {
                        $('.loader').hide();
                    }, // serializes the form's elements.

                    success: function(data) {
                        swal.fire('Proposed Annual Budget Other Income Downloaded',
                            data.message, "success");
                        var blob = new Blob([data], {
                            type: 'application/pdf'
                        });
                        var link = document.createElement('a');
                        link.href = window.URL.createObjectURL(blob);
                        link.download = 'proposed_annual_budget_other_income.pdf';
                        // Append the link to the document body and trigger the click event to initiate download
                        document.body.appendChild(link);
                        link.click();
                        // Remove the link from the document body
                        document.body.removeChild(link);
                        console.log(data)
                    }
                })
            }

            $('#create_form').click(function() {
                window.location.href = "{{ route('proposedannualbudgetotherincome-create') }}";
            });

            // $("#view").click(function() {
            //     if ($('#view').html() == 'Form') {
            //         // $('.form-width').remove('col-lg-10')
            //         // $('.form-width').addClass('col-lg-12')
            //         $('.show_proposed_listing').hide()
            //         $('.form').show()
            //         $('#view').text('Proposed Listing')

            //     } else {
            //         $('.form').hide()
            //         $('.show_proposed_listing').show()
            //         $('#view').text('Form')
            //     }
            // })

            // $("#draft").click(function() {
            //     if ($('#draft').html() == 'Form') {
            //         // $('.form-width').remove('col-lg-10')
            //         // $('.form-width').addClass('col-lg-12')
            //         $('.show_draft_listing').hide()
            //         $('.form').show()
            //         $('#draft').text('Draft Listing')

            //     } else {
            //         $('.form').hide()
            //         $('.show_draft_listing').show()
            //         $('#draft').text('Form')
            //     }
            // })

            $("#view").click(function() {
                if ($('#view').text().trim() === 'Form') {
                    $('.form').show();
                    $('.show_proposed_listing, .show_draft_listing').hide();
                    $('#view').text('Proposed Listing');
                    $('#draft').text('Draft Listing');
                } else {
                    $('.form').hide();
                    $('.show_proposed_listing').show();
                    $('.show_draft_listing').hide();
                    $('#view').text('Form');
                    $('#draft').text('Draft Listing');
                }
            });

            $("#draft").click(function() {
                if ($('#draft').text().trim() === 'Form') {
                    $('.form').show();
                    $('.show_proposed_listing, .show_draft_listing').hide();
                    $('#draft').text('Draft Listing');
                    $('#view').text('Proposed Listing');
                } else {
                    $('.form').hide();
                    $('.show_draft_listing').show();
                    $('.show_proposed_listing').hide();
                    $('#draft').text('Form');
                    $('#view').text('Proposed Listing');
                }
            });



            // $('#group_acc_code').change(function() {
            //     var selectedGroupAccCode = $(this).val();

            //     console.log("Selected Group Acc Code: ", selectedGroupAccCode);

            //     var filtered_budget_group_accounts = budget_group_accounts.filter(function(budget_group_accounts) {
            //         return budget_group_accounts.budget_group_acc_code === selectedGroupAccCode;
            //     });


            //     var budget_group_acc_values = filtered_budget_group_accounts.map(function(account) {
            //         return account.budget_group_acc;
            //     });

            //     $('#budget_group_acc_title').val(budget_group_acc_values);

            //     console.log("Filter Group Acc Code: ", filtered_budget_group_accounts);
            //     console.log("Budget Group Acc Values: ", budget_group_acc_values);
            // });




            function total_budget_income(id) {
                var quantity = $('#quantity_' + id).val();
                var rate = $('#rate_' + id).val();

                console.log("quantity: ", quantity, "ID: ", id);

                var totalBudgetIncome = quantity * rate;

                console.log("Total Budget income: ", totalBudgetIncome);

                $('#budget_income_' + id).val(totalBudgetIncome);
            }

            $(document).on('keyup', '.rate', '.quantity', function() {
                var rowIndex = $(this).attr('row_index');
                total_budget_income(rowIndex);
            });

            $(document).on('keyup', '.input1', function() {
                var rowIndex = $(this).attr('row_index');
                total_budget_income(rowIndex);
            });

            var selecteditemaddrow = [];

            function disableSelectOptions(selector) {
                var selectElement = $(selector);
                selectElement.empty().append(`<option value="" disabled selected>No data found</option>`);
            }

            function getItems(selected) {
                var selectedValue = selected.value;
                var selectedGroup = selecteditemaddrow[selecteditemaddrow.length - 1];

                console.log(selectedGroup);
                if (selectedGroup) {

                    var filtered_items = items.filter(function(item) {
                        return item.budget_group_acc_code === selectedGroup;
                    });
                    console.log(filtered_items);


                    if (filtered_items.length > 0) {

                        $(`[name^="items"][name$="[item_code]"]`).empty().append(
                            `<option value="">--------- Select ---------</option>`);

                        console.log(filtered_items);

                        $.each(filtered_items, function(index, item) {
                            $(`[name^="items"][name$="[item_code]"]`).append('<option value="' + item.item_code + '">' +
                                item.item +
                                '</option>');
                        });

                    } else {
                        disableSelectOptions(`[name^="item_code"][name$="[item_code]"]`);

                    }
                } else {
                    disableSelectOptions(`[name^="item_code"][name$="[item_code]"]`);

                }
            }

            var projects = @json($projects);
            var payrolls = @json($payrolls);
            var faculties = @json($faculties);
            var employees = @json($employees);
            var institutes = @json($institutes);
            var department = @json($department);
            var designations = @json($designations);
            var budget_group_accounts = @json($budget_group_accounts);

            $(document).ready(function() {

                $('.approval-checkbox').on('click', function(e) {
                    e.preventDefault(); // stop default behavior

                    let checkbox = $(this);
                    let originalState = checkbox.is(':checked'); // current click state (future)
                    let approvalId = checkbox.data('approval-id');
                    let isChecked = originalState ? 1 : 0;

                    Swal.fire({
                        title: 'Are you sure?',
                        text: isChecked ?
                            "You want to Approve this Proposed Annual Budget Other Income?" :
                            "You want to Disapprove this Proposed Annual Budget Other Income?",
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonColor: '#3085d6',
                        cancelButtonColor: '#d33',
                        confirmButtonText: 'Yes, confirm it!'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            $.ajax({
                                url: '{{ route('proposedannualbudgetotherincome-approval') }}',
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



                var rowIndex = 0;

                $(document).on('change', '.calender_month', function() {
                    var monthValue = $(this).val();
                    var monthID = $(this).attr('row_index');
                    var selectedYear = parseInt(monthValue.split('-')[0], 10);
                    var selectedMonth = parseInt(monthValue.split('-')[1], 10);
                    var targetMonth = 6; // June
                    // Calculate the difference in months
                    if (selectedMonth === targetMonth) {
                        monthsDifference = 12;
                    } else if (selectedMonth < targetMonth) {
                        monthsDifference = (targetMonth - selectedMonth);
                    } else {
                        monthsDifference = (12 - (selectedMonth - targetMonth));
                    }

                    $('#budget_month_' + monthID).val(monthsDifference);
                    total_annual_budget(monthID);
                });


                function total_annual_budget(id) {
                    var monthSalary = $('#month_salary_' + id).val();
                    var monthSalaryID = $('#month_salary_' + id).attr('row_index');
                    var budgetMonth = $('#budget_month_' + monthSalaryID).val();

                    console.log("monthSalary: ", monthSalary, monthSalaryID);

                    var totalAnnualBudget = monthSalary * budgetMonth;

                    console.log("Total Annual Budget: ", totalAnnualBudget);

                    $('#total_annual_budget_' + monthSalaryID).val(totalAnnualBudget);
                }


                $(document).on('keyup', '.month_salary', function() {
                    var monthSalaryID = $(this).attr('row_index');

                    total_annual_budget(monthSalaryID);
                });


                $('#group_acc_code').change(function() {

                    var selectedGroupAccCode = $(this).val();

                    console.log("Selected Group Acc Code: ", selectedGroupAccCode);

                    var filtered_budget_group_accounts = budget_group_accounts.filter(function(
                        budget_group_accounts) {
                        return budget_group_accounts.budget_group_acc_code === selectedGroupAccCode;
                    });


                    var budget_group_acc_values = filtered_budget_group_accounts.map(function(account) {
                        return account.budget_group_acc;
                    });

                    $('#budget_group_acc_title').val(budget_group_acc_values);

                    console.log("Filter Group Acc Code: ", filtered_budget_group_accounts);
                    console.log("Budget Group Acc Values: ", budget_group_acc_values);

                    var selectedGroupAccCode = $(this).val();
                    selecteditemaddrow.push($(this).val());

                    if (selecteditemaddrow.length > 1) {
                        selecteditemaddrow.shift(); // Remove the oldest value if there are more than one
                    }
                    var selectedOption = $(this).find(':selected');
                    var groupTitle = selectedOption.text().trim().split('-')[0].trim();
                    $('#group_title').val(groupTitle).prop('disabled', true);
                    $.ajax({
                        type: 'POST',
                        url: "{{ route('letter-ofIndent-getItemsByGroupAccCode') }}",
                        data: {
                            '_token': '{{ csrf_token() }}',
                            'group_acc_code': selectedGroupAccCode
                        },
                        dataType: 'json',
                        success: function(response) {
                            $("#check_item_code").html(response.item_dropdown).select2();
                        },
                        error: function(xhr, status, error) {
                            console.error(error);
                        }
                    });
                });


                $(document).on('click', '.plus', function() {
                    var inputValue = parseInt($(this).siblings('.input1').val()) || 0;
                    $(this).siblings('.input1').val(inputValue + 1).trigger('input');
                });

                // Minus button click event
                $(document).on('click', '.minus', function() {
                    var inputValue = parseInt($(this).siblings('.input1').val()) || 0;
                    if (inputValue > 0) {
                        $(this).siblings('.input1').val(inputValue - 1).trigger('input');
                    }
                });

                $("#datepicker").datepicker({
                    dateFormat: 'MM yy',
                    changeMonth: true,
                    changeYear: true,
                    showButtonPanel: true,
                    buttonImageOnly: true,

                    onClose: function(dateText, inst) {
                        var month = $("#ui-datepicker-div .ui-datepicker-month :selected").val();
                        var year = $("#ui-datepicker-div .ui-datepicker-year :selected").val();
                        $(this).val($.datepicker.formatDate('MM yy', new Date(year, month, 1)));
                    }
                });

                var companies = @json($companies);
                var projects = @json($projects);
                var institutes = @json($institutes);
                var faculties = @json($faculties);
                var department = @json($department);
                var budget_group_accounts = @json($budget_group_accounts);
                var budget_account_type = @json($budget_account_type);
                var items = @json($items);

                //minus
                $(document).on('click', 'button[name^="minus"]', function() {
                    var button = $(this);
                    var inputId = button.attr('name').match(/\[(.*?)\]/)[1];
                    var $input = $(`input[name="items[${inputId}][total_qty]"]`);

                    var $value = parseInt($input.val());

                    if ($value > 0) {
                        $value = $value - 1;
                        $input.val($value);
                    }
                });

                //plus
                $(document).on('click', 'button[name^="plus"]', function() {
                    var button = $(this);
                    var inputId = button.attr('name').match(/\[(.*?)\]/)[1];
                    var $input = $(`input[name="items[${inputId}][total_qty]"]`);

                    var $value = parseInt($input.val());
                    $value = $value + 1;

                    $input.val($value);
                });

                //submit form
                $('#submit_form').click(function() {
                    console.log('you click submit');
                    $('#saved_as').val('active');
                    $('#proposed_annual_budget_other_income').submit();
                })

                //date modified budget year
                var currentYear = new Date().getFullYear(); // 2024
                var previousYear = currentYear - 1; // 2023
                var secondpreviousYear = currentYear - 2; // 2022

                var year = previousYear + '-' + currentYear.toString().slice(-2);
                // $('#budget_year').val(year);
                var last_year = secondpreviousYear + '-' + previousYear.toString().slice(-2);
                $('#last_budget_year').val(last_year);

                var todayDate = new Date().toISOString().split('T')[0];

                // Set the date input value to today's date
                $('input[name="date"]').val(todayDate);
                var rowIndex = 0;

                //delete row of table
                $('#deleteSelected').on('click', function() {

                    var checkedCheckboxes = $('#myDataTable tbody .deleteRowbyCheckbox:checked');
                    var totalRows = $('#myDataTable tbody tr').length;

                    if (totalRows > 1) {
                        checkedCheckboxes.each(function() {
                            $(this).closest('tr').remove();
                        });
                    } else {
                        // Show a message or handle the case when there's only one row
                        alert("Cannot delete the last row.");
                    }
                });

                $('#addSelected').on('click', function() {
                    addNewRow();
                });

                // Function to add a new row to the table
                function addNewRow() {
                    rowIndex++;
                    var newRow = '<tr>';

                    // Step 1: Checkbox
                    newRow += `
                    <td style="text-align:center;padding: 18px;">
                        <input type="checkbox" class="deleteRowbyCheckbox">
                    </td>`;

                    // Step 1: Department No.
                    var selectedfacultyCode = $('#check_assign_faculty').val();
                    var filtereddepartment = department.filter(function(department) {
                        return department.faculty_code === selectedfacultyCode;
                    });
                    $.each(filtereddepartment, function(index, department) {
                        $('#check_assign_department').append('<option value="' + department.department_code +
                            '">' +
                            department.department_code + ' (' + department.department_name + ')' +
                            '</option>');
                    });

                    if (selectedfacultyCode) {
                        newRow += `
                    <td align="center" class="dept_selectopt_2">
                        <select class="form-select custom-select select2 dept_listing"
                            style="text-align:center;" name="items[${rowIndex}][department_id]">
                            <option value="">Select</option>`
                        $.each(filtereddepartment, function(index, department) {
                            newRow +=
                                `<option value="${department.department_code}">${department.department_name}</option>`
                        });
                        newRow += ` </select>
                    </td>`;
                    } else {
                        newRow += `
                    <td align="center" class="dept_selectopt_2">
                        <select class="form-select custom-select select2 dept_listing"
                            style="text-align:center;" name="items[${rowIndex}][department_id]">
                            <option value="">Select</option>'
                            @foreach ($department as $item)
                                <option value="{{ $item->department_code }}">
                                    {{ $item->department_code . ' (' . $item->department_name . ')' }}
                                </option>
                            @endforeach
                        </select>
                    </td>`;
                    }
                    // Step 5: Item dropdown
                    var selectedBudgetGroup = $('[name="budget_group_acc"]').val();
                    console.log(selectedBudgetGroup);
                    if (selectedBudgetGroup) {
                        var filteredItems = items.filter(function(item) {
                            return item.budget_group_acc_code === selectedBudgetGroup;
                        });

                        newRow += `<td align="center">
                            <select class="form-select custom-select select2 item_input submitted" style="text-align:center;" name="items[${rowIndex}][item_code]" >
                                <option value="">--------- Select ---------</option>`;
                        $.each(filteredItems, function(index, item) {
                            newRow += `<option value="${item.item_code}">${item.item}</option>`;
                        });
                        newRow += `</select>
                        </td>`;
                    } else {
                        newRow += `<td align="center">
                            <select class="form-select custom-select select2 item_input submitted" style="text-align:center;" name="items[${rowIndex}][item]" >
                                <option value="">--------- Select ---------</option>`;
                        @foreach ($items as $item)
                            newRow += `<option value="{{ $item->item_code }}">{{ $item->item }}</option>`;
                        @endforeach
                        newRow += `</select>
                        </td>`;
                    }


                    // Step 4: Item Quantity.
                    newRow += `
                    <td align="center" class="hidecolumn">
                        <div class="quantity">
                            <button class="minus" type="button"
                                aria-label="Decrease">&minus;</button>
                            <input type="number" minlength="0" class="input-box input1 item_quantity submitted"
                                name="items[${rowIndex}][item_quantity]" placeholder="" id="item_quantity_${rowIndex}"
                                inputattr="0" min="1">
                            <button class="plus" type="button"
                                aria-label="Increase">&plus;</button>
                        </div>
                    </td>`;

                    // Step 5: Item Rate
                    newRow += `
                    <td align="center" class="hidecolumn">
                        <input type="number" name="items[${rowIndex}][item_rate]" id="item_rate_${rowIndex}" row_index="${rowIndex}" class="expened-text item_rate" required>
                    </td>`;

                    // Step 6: Actual Income.
                    newRow += `
                    <td align="center" class="hidecolumn">
                        <input type="number" name="items[${rowIndex}][actual_income]" id="actual_income_${rowIndex}" row_index="${rowIndex}" class="expened-text actual_income">
                    </td>`;

                    // Step 7: Quantity
                    newRow += `
                    <td align="center">
                        <div class="quantity">
                           
                            <input type="number" minlength="0" class="input-box input1 quantity submitted"
                                name="items[${rowIndex}][quantity]" placeholder="" id="quantity_${rowIndex}"
                                inputattr="0" min="1">
                            
                        </div>
                    </td>`;

                    // Step 8: Rate
                    newRow += `
                    <td align="center">
                        <input type="number" name="items[${rowIndex}][rate]" id="rate_${rowIndex}" class="expened-text rate" row_index="${rowIndex}" required>
                    </td>`;

                    // Step 8: Budget Income.
                    newRow += `
                    <td align="center">
                        <input type="number" name="items[${rowIndex}][budget_income]" id="budget_income_${rowIndex}" row_index="${rowIndex}" class="expened-text budget_income" required readonly>
                    </td>`;

                    // Step 9: Remarks
                    newRow += `
                    <td align="center">
                        <input type="text" name="items[${rowIndex}][remarks]" id="remarks_${rowIndex}" row_index="${rowIndex}" class="expened-text" required>
                    </td>`;

                    // Close the <tr> tag
                    newRow += '</tr>';

                    $('#myDataTable tbody').append(newRow);
                    //get_department();
                    var selectedinstituteCode = $('#check_assign_institute').val();

                    // NEW CONDITION DEPT
                    if (selectedinstituteCode == "ADMIN") {
                        $('.dept_selectopt').show();
                        $('.dept_selectopt_2').hide();
                        $('.select2').select2();

                    } else {
                        $('.dept_selectopt').hide();
                        $('.dept_selectopt_2').show();
                    }

                    $('.hidecolumn').hide();
                    // NEW CONDITION DEPT
                    // Recalculate total budget after adding a new row
                    $('.select2').select2();
                    console.log($('.select2').select2());


                }

                // window.onload = function() {
                //     addNewRow();
                //     addNewRow();
                //     addNewRow();
                //     addNewRow();
                // }

                $(document).on('click', '#add_new_row', function() {
                    // Check if the changed input is the last one
                    if ($('#company_title').val()) {
                        // Add a new row if the changed input is in the last row
                        addNewRow();
                    } else {
                        alert('select company otherwise the row will not expand')
                    }
                });

                // Function to calculate the total budget


                // Event handler for item specification input change
                $(document).on('change', 'input[name^="items["][name$="[remarks]"]', function() {
                    // Check if the changed input is the last one
                    if ($('#faculty_title').val() && $('#budget_type_title').val()) {
                        if ($(this).closest('tr').is(':last-child')) {
                            // Add a new row if the changed input is in the last row
                            addNewRow();
                        }
                    } else {
                        alert('select faculty budget type otherwise the row will not expand')
                    }

                });

                $(document).on('change', 'input[name^="items["][name$="[total_budget_amount]"]', function() {
                    calculateTotalBudget();
                });

                // Event handler for deleteSelected button
                $('#deleteSelected').click(function() {
                    // ... your logic to delete selected rows goes here ...
                    // Recalculate total budget after deleting rows
                    calculateTotalBudget();
                });

                // Initialize DataTable
                var dataTable = $('#myDataTable').DataTable({
                    dom: 'r',
                    ordering: false, // Disable sorting if needed
                });

                var dataTable = $('#myDataTable_last').DataTable({
                    dom: 'r',
                    ordering: false, // Disable sorting if needed
                });

                //from company to get project/institute

                $('#check_assign_institute').prop('disabled', true);
                $('#institute_title').prop('disabled', true);

                $('#check_assign_project').prop('disabled', true);
                $('#project_title').prop('disabled', true);

                $('#check_assign_faculty').prop('disabled', true);
                $('#faculty_title').prop('disabled', true);

                $('#check_assign_department').prop('disabled', true);
                $('#department_title').prop('disabled', true);

                $('#check_assign_department').prop('disabled', true);
                $('#department_title').prop('disabled', true);

                $('#check_assign_budget_type').prop('disabled', true);
                $('#budget_type_title').prop('disabled', true);

                $('#check_assign_budget_group_acc').prop('disabled', true);
                $('#budget_group_acc_title').prop('disabled', true);

                $('#check_assign_budget_item_for_project').prop('disabled', true);
                $('#budget_item_for_project_title').prop('disabled', true);

                $('#check_assign_company').change(function() {
                    var selectedCompanyCode = $(this).val();
                    $('#budget_item_for_project_title').val('');

                    const foundCompany = companies.find(item => item.company_code === selectedCompanyCode)
                    const compname = foundCompany ? foundCompany.company_name : null;
                    console.log(compname)
                    $('#company_title').val(compname)
                    if (selectedCompanyCode) {
                        $('#check_assign_institute').prop('disabled', false);
                        $('#check_assign_institute').empty();

                        $('#check_assign_budget_type').prop('disabled', false);
                        $('#budget_type_title').empty();

                        $('#check_assign_budget_group_acc').prop('disabled', false);
                        $('#budget_group_acc_title').empty();

                        $('#check_assign_budget_item_for_project').prop('disabled', false);
                        $('#budget_item_for_project_title').empty();

                        var filteredinstitute = institutes.filter(function(institute) {
                            return institute.company_code === selectedCompanyCode;
                        });

                        if (filteredinstitute.length > 0) {
                            $('#check_assign_institute').append(
                                '<option value="" disabled selected>Select</option>');
                            $('#check_assign_institute').append('<option value=""   selected>Select</option>');

                            $.each(filteredinstitute, function(index, institute) {
                                $('#check_assign_institute').append('<option value="' + institute
                                    .institute_code + '">' +
                                    institute.institute_code +
                                    '</option>');
                            });

                            $('#institute_title').prop('disabled', false);
                        } else {

                            $('#check_assign_institute').append(
                                '<option value="" disabled selected>No Data Found</option>');

                            $('#institute_title').prop('disabled', true);
                        }
                    } else {

                        $('#check_assign_institute').prop('disabled', true);
                        $('#institute_title').prop('disabled', true);
                    }
                })


                //set project-institute-faculty-deapartment

                $('#check_assign_project').change(function() {
                    var selectedprojectCode = $(this).val();
                    $('#budget_item_for_project_title').val('');

                    const foundproject = projects.find(item => item.project_code === selectedprojectCode)
                    const projectname = foundproject ? foundproject.project_name : null;
                    console.log(compname)
                    $('#project_title').val(projectname)
                    // if(selectedprojectCode){

                    // $('#check_assign_institute').prop('disabled', false);

                    //    $('#check_assign_institute').empty();


                    //    var filteredinstitutes = institutes.filter(function (institute) {
                    //        return institute.project_code === selectedprojectCode;
                    //    });

                    //    if (filteredinstitutes.length > 0) {
                    //     $('#check_assign_institute').append('<option value="" disabled  selected>Select</option>');

                    //        $.each(filteredinstitutes, function (index, institute) {
                    //            $('#check_assign_institute').append('<option value="' + institute.institute_code + '">' +
                    //                institute.institute_name +
                    //                '</option>');
                    //        });


                    //        $('#institute_title').prop('disabled', false);
                    //    } else {

                    //        $('#check_assign_institute').append('<option value="" disabled selected>No data found</option>');

                    //        $('#institute_title').prop('disabled', true);
                    //    }
                    // }

                })

                $('#check_assign_institute').change(function() {

                    $('#budget_item_for_project_title').val('');
                    var selectedinstituteCode = $('#check_assign_institute').val();

                    // NEW CONDITION DEPT
                    if (selectedinstituteCode == "ADMIN") {
                        $('.dept_selectopt').show();
                        $('.dept_selectopt_2').hide();
                        $('.select2').select2();

                    } else {
                        $('.dept_selectopt').hide();
                        $('.dept_selectopt_2').show();
                    }

                    // NEW CONDITION DEPT
                    const foundinstitute = institutes.find(item => item.institute_code ===
                        selectedinstituteCode)
                    const institutename = foundinstitute ? foundinstitute.institute_name : '';

                    $('#institute_title').val(institutename)

                    if (selectedinstituteCode) {
                        $('#check_assign_faculty').prop('disabled', false);

                        $('#check_assign_faculty').empty();

                        var filteredfaculties = institutes.filter(function(faculties) {
                            return faculties.institute_code === selectedinstituteCode;
                        });

                        $('#check_assign_project').prop('disabled', false);

                        $('#check_assign_project').empty();

                        var filteredprojects = projects.filter(function(projects) {
                            return projects.institute_code === selectedinstituteCode;
                        });

                        if (filteredfaculties.length > 0) {
                            $('#check_assign_faculty').append('<option value="" disabled>Select</option>');

                            $.each(filteredfaculties, function(index, faculties) {
                                $('#check_assign_faculty').append('<option value="' + faculties
                                    .faculty_code + '" ' + (index === 0 ? 'selected' : '') + '>' +
                                    faculties.faculty_code +
                                    '</option>');
                                if (index == 0) {
                                    $('#faculty_title').val(filteredfaculties[0].faculty_name)
                                }
                            });

                            $('#faculty_title').prop('disabled', false);
                            get_department()
                        } else {
                            $('#check_assign_faculty').append(
                                '<option value="" disabled selected>No data found</option>');
                            $('#faculty_title').prop('disabled', true);
                        }

                        if (filteredprojects.length > 0) {
                            $('#check_assign_project').append('<option value="" disabled>Select</option>');

                            $.each(filteredprojects, function(index, projects) {
                                $('#check_assign_project').append('<option value="' + projects
                                    .project_code + '" ' + (index === 0 ? 'selected' : '') + '>' +
                                    projects.project_code +
                                    '</option>');
                                if (index == 0) {
                                    $('#project_title').val(filteredprojects[0].project_name)
                                }
                            });

                            $('#project_title').prop('disabled', false);

                        } else {
                            $('#check_assign_project').append(
                                '<option value="" disabled selected>No data found</option>');
                            $('#project_title').prop('disabled', true);
                        }
                    }
                });

                $('#check_assign_department').change(function() {
                    $('#budget_item_for_project_title').val('');
                    $('#department_title').val($(this).find(":selected").html());

                    // if ($('#department_title').val()) {
                    //     // Hide the department column header
                    //     $('#myDataTable thead th:eq(1)').hide();

                    //     // Hide the corresponding cells in all rows for the department column
                    //     $('#myDataTable tbody tr').each(function () {
                    //         $(this).find('td:eq(1)').hide();
                    //     });
                    // } else {
                    //     // Show the department column header if condition is not met
                    //     $('#myDataTable thead th:eq(1)').show();

                    //     // Show the corresponding cells in all rows for the department column if condition is not met
                    //     $('#myDataTable tbody tr').each(function () {
                    //         $(this).find('td:eq(1)').show();
                    //     });
                    // }
                });

                $('#check_assign_budget_group_acc').change(function() {
                    $('#budget_group_acc_title').val($(this).find(":selected").html());
                    var company_code = $('#check_assign_company').val();
                    var bgroup_code = $(this).val();

                    $.ajax({
                        url: "{{ url('/acc/proposedannualbudget/getbprojectitembybgroupacc') }}",
                        method: "GET",
                        data: {
                            'bgroup_code': bgroup_code,
                            'company_code': company_code
                        },

                        success: function(data) {

                            $('#check_assign_budget_item_for_project').html(data.response
                                .projectbudgetitem_dropdown);
                        }
                    });

                });

                $('#check_assign_budget_item_for_project').change(function() {
                    var bpitem_code = $(this).val();

                    $.ajax({
                        url: "{{ url('/acc/proposedannualbudget/getbprojectitemtitlebycode') }}",
                        method: "GET",
                        data: {
                            'bpitem_code': bpitem_code
                        },
                        success: function(data) {
                            $('#budget_item_for_project_title').val(data.response
                                .projectbudgetitem_title);
                        }
                    });
                });

                $('#check_assign_budget_type').change(function() {

                    if ($('#check_assign_budget_type').val() && $('#check_assign_faculty').val()) {
                        get_rows_of_last_year($('#check_assign_budget_type').val(), $('#check_assign_faculty')
                            .val())
                    }

                    var selectedbudgettype = $(this).val();
                    $('#budget_item_for_project_title').val('');

                    const found = budget_account_type.find(item => item.budget_acc_type_code ===
                        selectedbudgettype)
                    const name = found ? found.budget_acc_type : '';
                    $('#budget_type_title').val(name)

                    var selectedbudgettype = $(this).val();

                    if (selectedbudgettype) {
                        $('#check_assign_budget_group_acc').prop('disabled', false);

                        $('#check_assign_budget_group_acc').empty();
                        $('[name="items[0][group_of_acc]"]').empty();

                        var filtered_budget_group_acc = budget_group_accounts.filter(function(
                            budget_group_accounts) {
                            return budget_group_accounts.budget_acc_type_code === selectedbudgettype;
                        });

                        if (filtered_budget_group_acc.length > 0) {
                            $('#check_assign_budget_group_acc').append(
                                '<option value="" disabled selected>Select</option>');
                            $('[name="items[0][group_of_acc]"]').append(
                                '<option value="" disabled selected>Select</option>');

                            $.each(filtered_budget_group_acc, function(index, item) {
                                // console.log(item.budget_group_acc_code, 'inside loop')
                                $('#check_assign_budget_group_acc').append('<option value="' + item
                                    .budget_group_acc_code + '">' +
                                    item.budget_group_acc +
                                    '</option>');
                            });

                            $.each(filtered_budget_group_acc, function(index, item) {
                                // console.log(item.budget_group_acc_code, 'inside loop')
                                $('[name="items[0][group_of_acc]"]').append('<option value="' + item
                                    .budget_group_acc_code + '">' +
                                    item.budget_group_acc +
                                    '</option>');
                            });

                            $('budget_group_acc_title').prop('disabled', false);
                        } else {

                            $('#check_assign_budget_group_acc').append(
                                '<option value="" disabled selected>No data found</option>');

                            $('#budget_group_acc_title').prop('disabled', true);
                        }
                    }
                })

                $('#check_assign_faculty').change(function() {
                    $('#budget_item_for_project_title').val('');

                    if ($('#check_assign_budget_type').val() && $('#check_assign_faculty').val()) {
                        get_rows_of_last_year($('#check_assign_budget_type').val(), $('#check_assign_faculty')
                            .val())
                    }
                    get_department()
                })

                function get_department() {
                    var selectedfacultyCode = $('#check_assign_faculty').val();

                    console.log(selectedfacultyCode, "1")
                    if (selectedfacultyCode) {
                        $('#check_assign_department').prop('disabled', false);

                        $('#check_assign_department').empty();
                        $('[name="items[0][department_id]"]').prop('disabled', false);

                        $('[name="items[0][department_id]"]').empty();

                        var filtereddepartment = department.filter(function(department) {
                            return department.faculty_code === selectedfacultyCode;
                        });

                        console.log(filtereddepartment, "1")

                        if (filtereddepartment.length > 0) {
                            $('#check_assign_department').append('<option value=""  selected>Select</option>');

                            $.each(filtereddepartment, function(index, department) {
                                $('#check_assign_department').append('<option value="' + department
                                    .department_code + '">' +
                                    department.department_name +
                                    '</option>');
                            });

                            $('[name="items[0][department_id]"]').append('<option value="" selected>Select</option>');

                            $.each(filtereddepartment, function(index, department) {
                                $('[name="items[0][department_id]"]').append('<option value="' + department
                                    .department_code + '">' +
                                    department.department_name +
                                    '</option>');
                            });

                            $('department_title').prop('disabled', false);
                        } else {

                            $('#check_assign_department').append(
                                '<option value="" disabled selected>No Data Found</option>');

                            $('#department_title').prop('disabled', true);
                        }
                    }
                }

                function get_rows_of_last_year(b_type_code, f_code) {
                    $.ajaxSetup({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                    });
                    var total = 0

                    $.ajax({
                        url: "{{ url('/acc/proposedannualbudget/lastYear') }}",
                        method: "POST",
                        dataType: 'json',
                        data: {
                            'f_code': f_code,
                            'b_type_code': b_type_code,
                            'budget_year': $('#last_budget_year').val()
                        },

                        success: function(data) {
                            if (data.status == true) {
                                var tableBody = $('#myDataTable_last tbody');

                                // Clear existing rows
                                tableBody.empty()
                                console.log(data.item, 'all')
                                // Iterate through the items and append rows to the table
                                $.each(data.data, function(index, item) {
                                    var newRow = $('<tr>');
                                    console.log(item)
                                    // Assuming the keys in the item object match the th elements in your table
                                    newRow.append(
                                        '<td><input type="checkbox" class="rowCheckbox"></td>');
                                    newRow.append('<td>' + item.department + '</td>');
                                    newRow.append('<td>' + item.budget_group_acc + '</td>');
                                    newRow.append('<td>' + item.item_code + '</td>');
                                    newRow.append('<td>' + item.title_of_item + '</td>');
                                    newRow.append('<td>' + item.measurement_of_unit + '</td>');
                                    newRow.append('<td>' + item.quantity + '</td>');
                                    newRow.append('<td>' + item.per_qty_budget + '</td>');
                                    newRow.append('<td>' + item.total_budget_amount + '</td>');
                                    newRow.append('<td>' + item.specification_of_item + '</td>');
                                    total = total + parseInt(item.total_budget_amount)
                                    tableBody.append(newRow);
                                });

                                // Assuming the keys in the item object match the th elements in your table
                                $('#total').html(total.toFixed(2));
                            }
                            if (data.status == false) {
                                var tableBody = $('#myDataTable_last tbody');
                                tableBody.empty()
                                var newRow = $('<tr><td align="center">no data found </td></tr>');
                                tableBody.append(newRow);
                                $('#total').html(total.toFixed(2));
                            }
                        }
                    });
                }
            });
        </script>

    @endsection
