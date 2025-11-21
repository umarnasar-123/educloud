{{-- @extends('layout.main') --}}

@extends('layout.finance_main')
@section('title', 'Proposed Annual Budget Capital & Other Expense')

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

        .last_year_budget tbody tr td {
            font-size: 12px !important;
            font-weight: 600;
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

        .item-width span.select2.select2-container.select2-container--default.select2-container--above.select2-container {
            width: 700px !important;
        }

        .select2-container {
            width: 100% !important;
        }

        .select2-selection {
            width: 100% !important;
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

        .dept_selectopt,
        .groupofitemcls,
        .requirement_selectopt {
            display: none;
        }

        span.select2.select2-container.select2-container--default {
            width: 240px !important;
        }

        .item-width span.select2.select2-container.select2-container--default {
            width: 700px !important;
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

            {{-- container --}}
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

            <div class="">

                <div class="nav nav-tabs" id="nav-tab" role="tablist"
                    style="gap: 3px; display: grid !important; grid-template-columns: 1fr 1fr 1fr 1fr 1fr 1fr 1fr !important;  border-block-start: 2px solid #343a40; padding-top: 10px; padding-bottom: 2%;">
                    <button class="nav-item nav-link active button" id="nav-home-tab" data-toggle="tab" href="#nav-home"
                        role="tab" aria-controls="nav-home" aria-selected="true">Create New</button>
                    <button id="submit_form" class="button nav-link button" style="background-color: #333f4f;">Save</button>

                    <a href="{{ url('/acc/proposedannualbudget/listing') }}" class="button nav-link button"
                        style="background-color: #333f4f;">
                        Proposed Listing
                    </a>

                    @if (auth()->user()->emp_id == '1002899' || auth()->user()->emp_id == '10012' || auth()->user()->emp_id == '1005359' || auth()->user()->emp_id == '1006151')
                        <a href="{{ url('/acc/proposedannualbudget/draft/listing') }}" class="button nav-link button"
                            style="background-color: #333f4f;">
                            Draft Listing
                        </a>
                    @endif
                </div>

                <form id="proposed_annual_budget" action="{{ route('proposedannualbudget-store') }}" method="POST">
                    @csrf

                    <input type="hidden" name="saved_as" id="saved_as" value=''>
                    <input type="hidden" name="total_amount" id="total_amount" value='0'>

                    <div class="container mb-3 justify-content-center border pt-0 py-2 rounded row-with-shadow"
                        style="border-inline: 9px solid #16365c !important; } ">
                        <div class="row justify-content-center align-items-center g-2">

                            <div class="col-md-4">
                                <div class="form-group">

                                    <label class="mb-0 font-weight-bold">PAB No.</label>

                                    <div class="input-group mb-0 form-input">
                                        <input type="text" class="form-control custom-placeholder" placeholder="PAB No"
                                            name="Pab_no" readonly id="form-input" value="{{ $pab_no }}"
                                            style="border: 2px solid #c1c1c1;height: 32px !important;">
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">

                                    <label class="mb-0 font-weight-bold">Financial / Budget Year:</label>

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

                                    </div>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">

                                    <label class="mb-0 font-weight-bold">Date :</label>

                                    <div class="input-group mb-0 form-input">
                                        <input type="date" name="date" id="" placeholder="Date"
                                            class="form-control " value="" style="height: 32px !important;">
                                        <div class="input-group-append">
                                            <span class="input-group-text" id="calendar-icon"><i
                                                    class="fas fa-calendar"></i></span>
                                        </div>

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
                            <select name="assign_company" id="check_assign_company"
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
                            <select name="assign_project" id="check_assign_project"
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
                            <select name="assign_faculty" id="check_assign_faculty"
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
                            <h6 class="mb-0 font-weight-bold" style="text-align: right;">Institue / Operating Unite</h6>
                        </div>

                        <div class="col-sm-2">
                            <select name="assign_institute" id="check_assign_institute"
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
                            <select name="assign_department" id="check_assign_department"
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
                            <select name="assign_budget_type" id="check_assign_budget_type"
                                class="form-control form_wrapper select2" required>
                                <option value="" disabled selected>Select</option>
                                @foreach ($budget_account_type as $item)
                                    <option value="{{ $item->budget_acc_type_code }}">
                                        {{ $item->budget_acc_type }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-sm-8">
                            <input type="text" style="text-align: left;" placeholder="Company Title"
                                id="budget_type_title" class="form-control" disabled>
                        </div>

                        <div class="col-sm-2">
                            <h6 class="mb-0 font-weight-bold" style="text-align: right;">Budget Group Account</h6>
                        </div>

                        <div class="col-sm-2">
                            <select name="assign_budget_group_acc" id="check_assign_budget_group_acc"
                                class="form-control form_wrapper select2" required onchange="getItems(0)" data-id="0">
                                <option value="" disabled selected>Select</option>
                                @foreach ($budget_group_accounts as $item)
                                    <option value="{{ $item->budget_group_acc_code }}">
                                        {{ $item->budget_group_acc }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-sm-8">
                            <input type="text" style="text-align: start;" placeholder="Budget Group Account Title"
                                id="budget_group_acc_title" class="form-control" readonly disabled>
                        </div>

                        <div class="col-sm-2">
                            <h6 class="mb-0 font-weight-bold" style="text-align: right;">Budget items</h6>
                        </div>

                        <div class="col-sm-2">
                            <select name="assign_budget_item_for_project" id="check_assign_budget_item_for_project"
                                class="form-control form_wrapper select2">
                                <option value="" disabled selected>Select</option>

                            </select>
                        </div>

                        <div class="col-sm-8">
                            <input type="text" placeholder="Budget Items For Project Title"
                                id="budget_item_for_project_title" class="form-control" disabled>
                        </div>

                    </div>

                    {{-- table-responsive  --}}
                    <div class="m-t-40">
                        <table id="myDataTable"
                            class="appendrowtable display nowrap table table-hover table-responsive table-striped table-bordered"
                            style="width:100%">
                            <div class="row ml-3">
                                <button type="button" id="add_new_row" class="btn btn-primary mr-2 submitted">Add
                                    Rows</button>
                            </div>

                            <thead style="color: white;background: #16365c;">
                                <tr>
                                    <th style="text-align:center;"> <input type="checkbox" id="SelectAllRow"></th>

                                    <th id="department" class="dept_selectopt_2 text-center">Department / Cost Center</th>
                                    <th id="group_of_acc" class="groupofitemcls text-center">Group of Accounts</th>
                                    <th style="display: none;">Items Code</th>
                                    <th class="text-center">Select items</th>
                                    <th class="text-center">UOM</th>
                                    <th class="text-center">Quantity</th>
                                    <th class="text-center">Rate Per QTY</th>
                                    <th class="text-center">Total Buget Amount</th>
                                    <th class="text-center requirement_selectopt">Requirement</th>
                                    <th class="text-center">Item Specification</th>
                                    <th class="text-center">Required month</th>
                                </tr>
                            </thead>

                            <tbody>
                                <tr>
                                    <td style="text-align:center;padding: 18px;">
                                        <input type="checkbox" class="deleteRowbyCheckbox">

                                    </td>

                                    <td align="center" class="dept_selectopt_2">
                                        <select class="form-select custom-select select2 dept_listing"
                                            style="text-align:center;" name="items[0][department_id]">
                                            <option value="">Select</option>
                                            @foreach ($department as $item)
                                                <option value="{{ $item->department_code }}">
                                                    {{ $item->department_name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </td>

                                    <td align="center" class="groupofitemcls">
                                        <select class="form-select custom-select select2 " style="text-align:center;"
                                            name="items[0][group_of_acc]" onchange="getItems(this)" style="width: 100%;">
                                            <option value="">Select</option>
                                            @foreach ($budget_group_accounts as $item)
                                                <option value="{{ $item->budget_group_acc_code }}">
                                                    {{ $item->budget_group_acc }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </td>

                                    <td align="center" style="display: none;">
                                        <input type="text" name="items[0][items_code]" readonly
                                            id="list_items_code[0]" class="expened-text" required>
                                    </td>

                                    <td align="center" class="item-width w-100">
                                        <select class="form-select custom-select select2 w-100" style="text-align:center;"
                                            name="items[0][title_of_item]" onchange="updateItemsCode(this)">
                                            <option value="">Select Items</option>
                                            <option value="1" disable>
                                                First Select The Budget Type
                                            </option>
                                        </select>
                                    </td>

                                    <td align="center">
                                        <input type="text" name="items[0][measurement_of_unit]" readonly
                                            class="expened-text" required>
                                    </td>

                                    <td align="center">
                                        <div class="quantity">
                                            <button class="minus" type="button" aria-label="Decrease"
                                                name="minus[0]">-</button>
                                            <input type="number" minlength="0" class="input-box input1" value=0
                                                name="items[0][total_qty]" inputattr="0" min="1" max="1000"
                                                onchange="getTotal(this)">
                                            <button class="plus" type="button" aria-label="Increase"
                                                name="plus[0]">+</button>
                                        </div>
                                    </td>

                                    <td align="center">
                                        <input type="text" name="items[0][per_qty_budget]" class="expened-text"
                                            onchange="getTotal(this)" required>
                                    </td>

                                    <td align="center">
                                        <input type="text" name="items[0][total_budget_amount]" class="expened-text"
                                            readonly>
                                    </td>

                                    <td align="center" class="requirement_selectopt">
                                        <select class="form-select select2" style="text-align:center;"
                                            name="items[0][item_requirement]">
                                            <option>New</option>
                                            <option>Replacement</option>
                                        </select>
                                    </td>

                                    <td align="center">
                                        <input type="text" name="items[0][item_specification]" class="expened-text">
                                    </td>

                                    <td align="center">
                                        <input type="month" class="expened-text" name="items[0][required_month]">
                                    </td>
                                </tr>
                            </tbody>

                            <tfoot style=" color: white; background: #16365c;">
                                <tr>
                                    <th>Total</th>
                                    <th class="dept_selectopt_2"></th>
                                    <th class="groupofitemcls"></th>
                                    <th class="requirement_selectopt"></th>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    <th id="totalInput2"></th>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                </tr>
                            </tfoot>

                        </table>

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

                    <div class="table-responsive m-t-40">
                        <div class="col-md-4 row">
                            <div class="form-group">
                                <h4 class="card-title">LAST YEAR BUDGET UTILIZATION:</h4>
                                {{-- <label for="">LAST YEAR BUDGET UTILIZATION:</label> --}}
                                <div class="input-group mb-0 form-input">
                                    <input type="text" name="last_budget_year" id="last_budget_year"
                                        placeholder="year" class="form-control " value=""
                                        style="height: 32px !important;border: 1px solid;font-weight: 500;" readonly>
                                </div>
                            </div>
                        </div>

                        <table id="myDataTable_last"
                            class="appendrowtable display nowrap table table-hover table-responsive table-striped table-bordered last_year_budget"
                            style="width:100%">
                            <thead style="color: white;background: #16365c;">
                                <tr>
                                    <th>Particulars</th>
                                    <th>Budget</th>
                                    <th class="text-center">Actual</th>
                                    <th>Projected</th>
                                    <th>Actual + Projected</th>
                                </tr>
                            </thead>
                            <tbody>

                            </tbody class="last_year_budget">
                            {{-- <tfoot style=" color: white; background: #16365c;">
                                <tr>
                                    <th>Total</th>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    <th id="total"></th>
                                    <th></th>
                                </tr>
                            </tfoot> --}}
                        </table>
                    </div>

                    {{-- <div class="row mb-3 m-t-40 align-items-center border pt-0 py-2 rounded row-with-shadow"
                    style=" /* border: 3px solid; */ border-inline: 9px solid #16365c !important; }">
                    <div class="container-sm justify-content-center">
                        <div class="row justify-content-center">
                            <div class="col-md-6 ">
                                <h5 class="mb-2 border-bottom py-3 px-2 text-white rounded-top"
                                    style="background-color: #16365c;text-align: center !important;
                                            font-weight: 600 !important;
                                            font-size: 19px !important;">
                                    Store</h5>
                                    </div>
                                    </div>
                                    </div>

                    <div class="col-md-12">
                        <div class="form-group">
                            <label class="mb-0 font-weight-bold">Remarks of Stores in case when Qty available in store
                                but
                                can not
                                be issued:</label>
                            <textarea name="remarks_of_store" class="form-control" id="" cols="30" rows="3"></textarea>
                        </div>
                        </div>
                        </div> --}}

                    {{-- <div class="row mb-3 m-t-40 align-items-center border pt-0 py-2 rounded row-with-shadow"
                    style=" /* border: 3px solid; */ border-inline: 9px solid #16365c !important;}">
                    <div class="container-sm justify-content-center">
                        <div class="row justify-content-center">
                            <div class="col-md-6 ">
                                <h5 class="mb-2 border-bottom py-3 px-2 text-white rounded-top"
                                    style="background-color: #16365c;text-align: center !important;
                                        font-weight: 600 !important;
                                        font-size: 19px !important;">
                                    Technical Department</h5>
                                    </div>
                                    </div>
                                    </div>

                    <div class="col-md-12">
                        <div class="form-group">
                            <label class="mb-0 font-weight-bold">Remarks of inspection team to purchase / perform
                                work:</label>
                            <textarea name="remarks_of_tech_dept" class="form-control" id="" cols="30" rows="3"></textarea>

                        </div>
                        </div>
                        </div> --}}

                    {{-- <div class="row mb-3 m-t-40 align-items-center border pt-0 py-2 rounded row-with-shadow"
                    style=" /* border: 3px solid; */ border-inline: 9px solid #16365c !important;}">
                    <div class="container-sm justify-content-center">
                        <div class="row justify-content-center">
                            <div class="col-md-6 ">
                                <h5 class="mb-2 border-bottom py-3 px-2 text-white rounded-top"
                                    style="background-color: #16365c;text-align: center !important;
                                    font-weight: 600 !important;
                                    font-size: 19px !important;">
                                    Admin</h5>
                                    </div>
                                    </div>
                                    </div>

                    <div class="col-md-12">
                        <div class="form-group">
                            <label class="mb-0 font-weight-bold">Remarks of admin for approval additional / transfer
                                budget
                                in case when budget not available of any item after assessment of needs:</label>
                            <textarea name="remarks_of_admin" class="form-control" id="" cols="30" rows="3"></textarea>

                        </div>
                        </div>

                    </div> --}}

                    {{-- <div class="container-sm mt-3">
                        <button class="formbold-btn btn btn-outline-cyan" type="submit" value="submit">Save</button>
                    </div> --}}

                </form>
            </div>
        </div>
        <script>
            var items = @json($items);

            function updateItemsCode(selected) {
                var selectedValue = selected.value;
                var rowIndex = selected.name.match(/\d+/)[0];
                selected_item = $(`[name="items[${rowIndex}][title_of_item]"]`).val()
                console.log(selected_item, "item")
                var filtered_item_code = items.filter(function(item) {
                    return item.item === selected_item;
                });

                console.log(filtered_item_code)
                $(`[name="items[${rowIndex}][items_code]"]`).val(filtered_item_code[0].item_code)
                $(`[name="items[${rowIndex}][measurement_of_unit]"]`).val(filtered_item_code[0].measurement_of_unit)

            }

            function getItems(selected) {

                var selectedValue = selected.value;

                // var rowIndex = selected.name.match(/\d+/)[0];
                var rowIndex = selected;
                // alert(rowIndex);
                selectedbudgetgroup = $(`[name="assign_budget_group_acc"]`).val()
                console.log(selectedbudgetgroup);

                $(`[name="items[${rowIndex}][title_of_item]"]`).empty();

                var filtered_items = items.filter(function(item) {
                    return item.budget_group_acc_code === selectedbudgetgroup;
                });

                $(`[name="items[${rowIndex}][title_of_item]"]`).append(`<option value="" disabled>Select</option>`);
                $(`[name="items[${rowIndex}][title_of_item]"]`).append(`<option value="" >Select</option>`);

                $.each(filtered_items, function(index, item) {
                    $('[name="items[' + rowIndex + '][title_of_item]"]').append('<option value="' + item.item + '">' +
                        item.item + '(' + item.item_code + ')' + '(' + item.sub_gl_acc + ')' + '</option>');
                })

            }

            function getTotal(selected, index) {
                var selectedValue = selected.value;
                var rowIndex = selected.name.match(/\d+/)[0];

                qty = $(`[name="items[${rowIndex}][total_qty]"]`).val()
                budget = $(`[name="items[${rowIndex}][per_qty_budget]"]`).val()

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
            $(document).ready(function() {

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

                //Minus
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

                //Submit Form
                $('#submit_form').click(function() {
                    console.log('you click submit');
                    $('#saved_as').val('active');
                    $('#proposed_annual_budget').submit();
                })

                //Date Modified Budget Year
                var currentYear = new Date().getFullYear(); // 2024
                var previousYear = currentYear - 1; // 2023
                var secondpreviousYear = currentYear - 2; // 2022

                var year = previousYear + '-' + currentYear.toString().slice(-2);
                // $('#budget_year').val(year);
                var last_year = secondpreviousYear + '-' + previousYear.toString().slice(-2);
                $('#last_budget_year').val('2024-25');

                var todayDate = new Date().toISOString().split('T')[0];

                // Set the date input value to today's date
                $('input[name="date"]').val(todayDate);
                var rowIndex = 0;

                //Delete Row Of Table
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

                // Function to add a new row to the table
                function addNewRow() {

                    var selectedinstituteCode = $('#check_assign_institute').val();
                    var selectedbudget_group_acc = $('#check_assign_budget_group_acc').val();
                    $('.groupofitemcls').hide();

                    rowIndex++;
                    var newRow = '<tr>';

                    // Step 1: Checkbox
                    newRow += `
                    <td style="text-align:center;padding: 18px;">
                        <input type="checkbox" class="deleteRowbyCheckbox">
                    </td>`;
                    console.log($('#check_assign_department').val());

                    // Step 2: Department Dropdown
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

                    var selectedbudgettype = $('#check_assign_budget_type').val();

                    var filtered_budget_group_acc = budget_group_accounts.filter(function(budget_group_accounts) {
                        return budget_group_accounts.budget_acc_type_code === selectedbudgettype;
                    });

                    if (selectedbudgettype) {
                        newRow += `
                    <td align="center" class="groupofitemcls">
                        <select class="form-select custom-select select2" 
                            style="text-align:center;" name="items[${rowIndex}][group_of_acc]" onchange="getItems(this)">
                            <option value="">Select</option>`
                        $.each(filtered_budget_group_acc, function(index, item) {
                            // console.log(item.budget_group_acc_code, 'inside loop')
                            newRow +=
                                ` <option value="${item.budget_group_acc_code}">${item.budget_group_acc}</option>`
                        })
                        newRow += `  </select>
                    </td>`;
                    } else {
                        newRow += `
                    <td align="center" class="groupofitemcls">
                        <select class="form-select custom-select select2" onchange="getItems(this)"
                            style="text-align:center;" name="items[${rowIndex}][group_of_acc]" onchange="getItems(this)">
                            <option value="">Select</option>
                            @foreach ($budget_group_accounts as $item)
                                <option value="{{ $item->budget_group_acc_code }}">
                                    {{ $item->budget_group_acc_code . ' (' . $item->budget_group_acc . ')' }}
                                </option>
                            @endforeach
                        </select>
                    </td>`;
                    }

                    // Step 3: Item Code
                    newRow += `
                    <td align="center" class="item-width w-100">
                        <input type="hidden" name="items[${rowIndex}][items_code]" readonly
                            class="expened-text">
                        <select class="form-select custom-select select2 w-100" style="text-align:center;"name="items[${rowIndex}][title_of_item]" onchange="updateItemsCode(this)">
                                <option value="" disable>Select</option>
                                    <option value="1" disable>
                                        First Select Budget Group Account
                                </option>
                        </select>
                    </td>`;

                    // Step 4: Measurement Of Unit
                    newRow += `
                    <td align="center">
                        <input type="text" name="items[${rowIndex}][measurement_of_unit]"  readonly
                            class="expened-text">
                    </td>`;

                    // Step 5: Quantity
                    newRow += `
                    <td align="center">
                        <div class="quantity">
                            <button class="minus" type="button" aria-label="Decrease"
                            name="minus[${rowIndex}]">&minus;</button>
                            <input type="number" minlength="0" class="input-box input1" value="0"
                                name="items[${rowIndex}][total_qty]" inputattr="0"
                                min="1" max="1000" onchange="getTotal(this)">
                            <button class="plus" type="button" aria-label="Increase"
                            name="plus[${rowIndex}]">&plus;</button>
                        </div>
                    </td>`;

                    // Step 6: Per Quantity Budget
                    newRow += `
                    <td align="center">
                        <input type="text" name="items[${rowIndex}][per_qty_budget]" class="expened-text"
                            required onchange="getTotal(this)">
                    </td>`;

                    // Step 7: Total Budget Amount
                    newRow += `
                    <td align="center">
                        <input type="text" name="items[${rowIndex}][total_budget_amount]" class="expened-text"
                        readonly>
                    </td>`;

                    // Step 8: Item Requirement
                    newRow += `
                    <td align="center" class="requirement_selectopt">
                        <select class="form-select select2" style="text-align:center;" name="items[${rowIndex}][item_requirement]">
                                <option>New</option>
                                <option>Replacement</option>
                        </select>
                    </td>`;

                    // Step 09: Item Specification
                    newRow += `
                    <td align="center">
                        <input type="text" name="items[${rowIndex}][item_specification]" class="expened-text" >
                    </td>`;

                    // Step 10: Item Required Month
                    newRow += ` 
                    <td align="center">
                        <input type="month" name="items[${rowIndex}][required_month]" class="expened-text">
                    </td> `

                    // Close the <tr> tag
                    newRow += '</tr>';

                    $('#myDataTable tbody').append(newRow);

                    // NEW CONDITION DEPT 
                    if (selectedinstituteCode == "ADMIN") {
                        $('.dept_selectopt_2').hide();
                    }

                    if (selectedbudget_group_acc == "BGCE0001") {
                        $('.requirement_selectopt').show();
                    }

                    $('.select2').select2();

                    getItems(rowIndex);
                    $(".datepicker_month").datepicker({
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

                    // Recalculate total budget after adding a new row
                    $('.select2').select2();
                    $('span.select2.select2-container.select2-container--default').css('width', '240px !important');
                    console.log($('.select2').select2())
                }

                $(document).on('click', '#add_new_row', function() {
                    // Check if the changed input is the last one
                    if ($('#company_title').val()) {
                        // Add a new row if the changed input is in the last row
                        addNewRow();
                    } else {
                        alert('select company otherwise the row will not expand')
                    }
                });

                // Event handler for item specification input change
                // $(document).on('change', 'input[name^="items["][name$="[item_specification]"]', function() {
                //     // Check if the changed input is the last one
                //     if ($('#faculty_title').val() && $('#budget_type_title').val()) {
                //         if ($(this).closest('tr').is(':last-child')) {
                //             // Add a new row if the changed input is in the last row
                //             addNewRow();
                //         }
                //     } else {
                //         alert('select faculty budget type otherwise the row will not expand')
                //     }
                // });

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

                $('#check_assign_institute').prop('disabled', true);
                $('#institute_title').prop('disabled', true);

                $('#check_assign_budget_type').prop('disabled', true);
                $('#budget_type_title').prop('disabled', true);

                $('#check_assign_budget_group_acc').prop('disabled', true);
                $('#budget_group_acc_title').prop('disabled', true);

                $('#check_assign_project').prop('disabled', true);
                $('#project_title').prop('disabled', true);

                $('#check_assign_budget_item_for_project').prop('disabled', true);
                $('#budget_item_for_project_title').prop('disabled', true);

                $('#check_assign_department').prop('disabled', true);
                $('#department_title').prop('disabled', true);

                $('#check_assign_department').prop('disabled', true);
                $('#department_title').prop('disabled', true);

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

                //set project-institute-faculty-deaprtment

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

                    var selectedinstituteCode = $('#check_assign_institute').val();
                    $('#budget_item_for_project_title').val('');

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
                                '<option value="" disabled selected>No Data Found</option>');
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
                                '<option value="" disabled selected>No Data Found</option>');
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
                    var selectedbudget_group_acc = $('#check_assign_budget_group_acc').val();

                    if (selectedbudget_group_acc == "BGCE0001") {
                        $('.requirement_selectopt').show();
                    }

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

                    if ($('#check_assign_budget_type').val() && $('#check_assign_institute').val()) {
                        get_rows_of_last_year($('#check_assign_budget_type').val(), $('#check_assign_institute')
                            .val())
                    }

                    var selectedbudgettype = $(this).val();
                    $('#budget_item_for_project_title').val('');

                    const found = budget_account_type.find(item => item.budget_acc_type_code ===
                        selectedbudgettype)
                    const name = found ? found.budget_acc_type : '';
                    $('#budget_type_title').val(name)

                    var selectedbudgettype = $(this).val();

                    //   console.log(selectedbudgettype, "1")
                    if (selectedbudgettype) {
                        $('#check_assign_budget_group_acc').prop('disabled', false);

                        $('#check_assign_budget_group_acc').empty();
                        $('[name="items[0][group_of_acc]"]').empty();


                        var filtered_budget_group_acc = budget_group_accounts.filter(function(
                            budget_group_accounts) {
                            return budget_group_accounts.budget_acc_type_code === selectedbudgettype;
                        });

                        //   console.log(filtered_budget_group_acc, "1")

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
                                '<option value="" disabled selected>No Data Found</option>');

                            $('#budget_group_acc_title').prop('disabled', true);
                        }
                    }
                })

                $('#check_assign_institute').change(function() {
                    $('#budget_item_for_project_title').val('');

                    if ($('#check_assign_budget_type').val() && $('#check_assign_institute').val()) {
                        get_rows_of_last_year($('#check_assign_budget_type').val(), $('#check_assign_institute')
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

                            $('[name="items[0][department_id]"]').append('<option value=""  selected>Select</option>');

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
                    var dept = ($('#check_assign_department').val());

                    $.ajax({
                        url: "{{ url('/acc/proposedannualbudget/lastYear') }}",
                        method: "POST",
                        dataType: 'json',
                        data: {
                            'f_code': f_code,
                            'r_department_id': dept,
                            'b_type_code': b_type_code,
                            'budget_year': $('#last_budget_year').val()
                        },

                        success: function(response) {
                            if (response.status) {
                                $('#myDataTable_last tbody').html(response.html);
                            } else {
                                $('#myDataTable_last tbody').html(
                                    '<tr><td colspan="9">No data found</td></tr>');
                            }
                        }
                    });
                }

                $('.select2').select2({
                    width: '100%' // Yeh zaroori hai
                });
            });
        </script>

    @endsection
