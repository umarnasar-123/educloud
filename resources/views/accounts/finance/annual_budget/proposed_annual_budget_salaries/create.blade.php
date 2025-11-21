{{-- @extends('layout.main') --}}

@extends('layout.finance_main')
@section('title', 'Proposed Annual Budget Salaries Of Employees')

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

        #example23 thead tr th {
            border: 1px solid #fff !important;
            background: #333f4f !important;
            color: #fff !important;
            font-size: 10px !important;
            padding: 5px;
            font-weight: 600;
        }

        .table-responsive {
            max-height: 500px;
            /* Adjust height as needed */
            overflow-y: auto;
            position: relative;
        }

        table thead th {
            position: sticky;
            top: 0;
            background-color: #fff;
            /* Match your table's background */
            z-index: 10;
        }

        #example23 tbody tr td {
            border: 1px solid #333F4F !important;
            font-size: 9px;
            padding: 5px;
            font-weight: 600;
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
            border: 2px solid #333F4F !important;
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

        .showloader {
            display: block !important;
        }

        .loader-container2 {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 9999;
        }

        .loaderform2 {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            border: 4px solid #f3f3f3;
            border-top: 4px solid #3498db;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            animation: spin 2s linear infinite;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        .totalshowcount {
            font-size: 27px;
            font-weight: 700;
            color: red;
        }

        td {
            font-weight: 500;
            font-size: 12px !important;
        }

        th {
            font-weight: 500;
            font-size: 11px !important;
        }

        .year-sec span.select2.select2-container.select2-container--default.select2-container--below.select2-container {
            width: 150px !important;
        }

        .deptBadge {
            float: left !important;
            color: #fff !important;
            background: #f5821e !important;
            padding: 4px 20px 4px 4px !important;
            margin-top: 0px !important;
            position: relative !important;
            font-size: 14px;
        }

        .deptBadge:after {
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
    </style>

    <div id="loaderform" class="loader-container2 loader_s">
        <div class="loaderform2"></div>
    </div>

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
            @if (session()->has('status'))
                <div class="row" style="margin-top: 8px !important;">
                    <div class="col-md-12">
                        <div class="alert alert-success">
                            {{ session()->get('status') }}
                        </div>
                    </div>
                </div>
            @endif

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
                    <button type="button" class="btn btn-dropbox btn-clr" id="view">Listing</button>
                    {{-- <button type="button" class="btn btn-dropbox btn-clr" value="draft">Save As Draft</button> --}}

                    {{-- <button class="button nav-link button">View</button>
                    <button class="button nav-link button">Edit</button>
                    <button class="button nav-link button">Delete</button>
                    <button class="button nav-link button">Print</button>
                    <button class="button nav-link button">Prepaid By</button>
                    <button class="button nav-link button">Verified By</button>
                    <button class="button nav-link button">Budget Proposed By</button> --}}
                    {{-- <button id="submit_form" class="button nav-link button" style="background-color: #333f4f;">Save</button> --}}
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

                <form id="proposed_annual_budget_salaries">
                    @csrf

                    <input type="hidden" name="saved_as" id="saved_as" value=''>
                    <input type="hidden" name="total_amount" id="total_amount" value='0'>

                    <div class="form">
                        <div class="container mb-3 justify-content-center border pt-0 py-2 rounded row-with-shadow"
                            style="border-inline: 9px solid #16365c !important; } ">
                            <div class="row justify-content-center align-items-center g-2">

                                {{-- <div class="col-md-2">
                                    <div class="form-group">

                                        <label class="mb-0 font-weight-bold">Fetch Saved PABS</label>

                                        <div class="input-group mb-0 form-input">
                                            <select name="fetch_pabs" id="fetch_pabs"
                                                class="form-control form_wrapper select2" required>
                                                @foreach ($pabs_fetch as $fetch)
                                                    <option value="{{ $fetch->id }}">
                                                        {{ $fetch->id }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <div class="load">
                                    <button type="button" id="fetch_all_pabs" class="btn btn-success mr-2">Fetch</button>
                                </div> --}}

                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label class="mb-0 font-weight-bold">PABS No.</label>
                                        <div class="input-group mb-0 form-input">
                                            <input type="text" class="form-control custom-placeholder"
                                                placeholder="PABS No" name="pabs_no" readonly id="pabs_no"
                                                value="{{ $pabs_no }}"
                                                style="border: 2px solid #c1c1c1;height: 32px !important;">
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label class="mb-0 font-weight-bold">Financial / Budget Year:</label>
                                        <div class="input-group mb-0 form-input">
                                            <select name="budget_year" id="budget_year"
                                                class="form-control form_wrapper select2" required>
                                                {{-- <option value="" disabled selected>Select Financial Year</option> --}}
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

                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label class="mb-0 font-weight-bold">Date :</label>
                                        <div class="input-group mb-0 form-input">
                                            <input type="date" name="date" id="" placeholder="Date"
                                                class="form-control " value="{{ old('date') }}"
                                                style="height: 32px !important;">
                                            <div class="input-group-append">
                                                <span class="input-group-text" id="calendar-icon">
                                                    <i class="fas fa-calendar">
                                                    </i>
                                                </span>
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

                            <div class="col-md-3">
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

                            <div class="col-sm-7">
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

                            <div class="col-sm-3 d-none">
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

                            <div class="col-sm-7 d-none">
                                <input type="text" style="text-align: start;" placeholder="faculty Title"
                                    id="faculty_title" class="form-control" readonly disabled>
                            </div>

                            <div class="col-sm-2">
                                <h6 class="mb-0 font-weight-bold" style="text-align: right;">Institue / Operating Unit
                                </h6>
                            </div>

                            <div class="col-sm-3">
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

                            <div class="col-sm-7">
                                <input type="text" style="text-align: start;" placeholder="Institute Title"
                                    id="institute_title" class="form-control" readonly disabled>
                            </div>

                            <div class="col-sm-2 dept_selectopt">
                                <h6 class="mb-0 font-weight-bold" style="text-align: right;">Department</h6>
                            </div>

                            <div class="col-sm-3 dept_selectopt">
                                <select name="department_code" id="check_assign_department"
                                    class="form-control form_wrapper select2" required>
                                    <option value="" disabled selected>Select</option>
                                    @foreach ($department as $item)
                                        <option value="{{ $item->department_code }}">
                                            {{ $item->department_code . ' (' . $item->department_name . ')' }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-sm-7 dept_selectopt">
                                <input type="text" style="text-align: start;" placeholder="Department Title"
                                    id="department_title" class="form-control text-start" readonly disabled>
                            </div>

                            <div class="col-sm-2">
                                <h6 class="mb-0 font-weight-bold" style="text-align: right;">Budget Type</h6>
                            </div>

                            {{-- <div class="col-sm-2">
                                <select name="budget_type" id="check_assign_budget_type"
                                    class="form-control form_wrapper select2" required>
                                    <option value="" disabled selected>Select</option>
                                    @foreach ($budget_account_type as $item)
                                        <option value="{{ $item->budget_acc_type_code }}">
                                            {{ $item->budget_acc_type }}
                                        </option>
                                    @endforeach
                                </select>
                            </div> --}}

                            <div class="col-sm-3">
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
                            </div>

                            <div class="col-sm-7">
                                <input type="text" style="text-align: left;" placeholder="Budget Type Title"
                                    id="budget_type_title" class="form-control" disabled>
                            </div>

                            <div class="col-sm-2">
                                <h6 class="mb-0 font-weight-bold" style="text-align: right;">Budget Group Account</h6>
                            </div>

                            <div class="col-sm-3">
                                <select name="budget_group_acc" id="check_assign_budget_group_acc"
                                    class="form-control form_wrapper select2" required>
                                    <option value="" disabled selected>Select</option>
                                    @foreach ($budget_group_accounts as $item)
                                        <option value="{{ $item->budget_group_acc_code }}">
                                            {{ $item->budget_group_acc }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-sm-7">
                                <input type="text" style="text-align: start;" placeholder="Budget Group Account Title"
                                    id="budget_group_acc_title" class="form-control" readonly disabled>
                            </div>

                            {{-- <div class="col-sm-2">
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
                            </div> --}}

                            <div class="col-sm-2">
                                <h6 class="mb-0 font-weight-bold" style="text-align: right;">Increment Rate %</h6>
                            </div>

                            <div class="col-sm-3">
                                <input type="number" class="expened-text" id="check_assign_increment_rate">
                            </div>

                            <div class="col-sm-8">
                            </div>

                        </div>

                        <div class="table-responsive m-t-40">
                            <table style="height:600px;" id="myDataTable"
                                class="appendrowtable display nowrap table table-hover table-responsive table-striped table-bordered"
                                style="width:100%">

                                <div class="card-title">
                                    Total Count: <span class="badge badge-success font-18" id="totalCount">0</span>
                                </div>

                                <thead
                                    style="color: white;background-color: #16365c; position: sticky !important; top: 0px;">
                                    <tr>
                                        <th class="header_sticky" style="text-align:center;"> <input type="checkbox"
                                                id="SelectAllRow"></th>
                                        <th class="header_sticky">Type</th>
                                        <th class="header_sticky">Employee Code</th>
                                        <th class="header_sticky">Employee Name</th>
                                        <th class="header_sticky">Grade</th>
                                        <th class="header_sticky">Designation</th>
                                        <th class="header_sticky">Department</th>
                                        <th class="header_sticky">Gross Salary</th>
                                        <th class="header_sticky">Increment Rate</th>
                                        <th class="header_sticky">Increment</th>
                                        <th class="header_sticky">Gross After Increment</th>
                                        <th class="header_sticky">Annual Gross Salary</th>
                                        <th class="header_sticky">Remark</th>
                                    </tr>
                                </thead>

                                <tbody>

                                </tbody>

                                <tfoot style=" color: white; background: #16365c;">
                                    <tr>
                                        <th>Total</th>
                                        <th class="dept_selectopt_2"></th>
                                        <th></th>
                                        <th></th>
                                        <th></th>
                                        <th></th>
                                        <th></th>
                                        <th></th>
                                        <th></th>
                                        <th></th>
                                        <th id="totalInput2"></th>
                                        <th></th>
                                        <th></th>
                                    </tr>
                                </tfoot>
                            </table>

                            {{-- <button type="button" id="add_new_row" class="btn btn-success"
                                style="background-color: #28a745; border-color: #28a745;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                    fill="currentColor" class="bi bi-plus-lg" viewBox="0 0 16 16">
                                    <path fill-rule="evenodd"
                                        d="M8 4a.5.5 0 0 1 .5.5V7.5H12a.5.5 0 0 1 0 1H8.5V12a.5.5 0 0 1-1 0V8.5H4a.5.5 0 0 1 0-1h3.5V4.5A.5.5 0 0 1 8 4Z" />
                                </svg>
                                Add Row
                            </button> --}}

                            <button type="button" id="deleteSelected" class="btn btn-danger"><svg
                                    xmlns="http://www.w3.org/2000/svg" style="margin-right: 3px;" width="16"
                                    height="16" fill="currentColor" class="bi bi-trash" viewBox="0 0 16 16">
                                    <path
                                        d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5Zm2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5Zm3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0V6Z" />
                                    <path
                                        d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1v1ZM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4H4.118ZM2.5 3h11V2h-11v1Z" />
                                </svg>Delete
                            </button>

                            {{-- <div class="totalshowcount">
                                Total Count: <span id="totalCount">0</span>
                            </div> --}}

                        </div>
                </form>
            </div>
        </div>

        <div class="card show_table" style="display: none">

            <div class="card-body">
                <h4 class="card-title">
                    <a href="{{ url('acc/salaries/report') }}" class="btn btn-sm btn-dropbox btn-clr">
                        Reports
                    </a>
                </h4>

                <h6 class="card-subtitle"></h6>
                <div class="table-responsive scrollitm-t-40">

                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <div class="year-sec" style="width: 400px;">
                            <label class="font-weight-bold">Budget Year:</label>
                            <select id="filter_budget_year" class="form-control select2">
                                <option value="">All Years</option>
                                @foreach ($years as $year)
                                    <option value="{{ $year->financial_year }}">
                                        {{ $year->financial_year_code }} - {{ $year->financial_year }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Search box will be injected here later -->
                        <div id="custom_search_box" class="ml-auto"></div>
                    </div>

                    <table id="example23" style="height:300px;"
                        class="display nowrap text-center table table-hover table-striped table-bordered" cellspacing="0"
                        width="100%">

                        <thead style="color: white;background-color: #16365c; position: sticky !important; top: 0px;">
                            <tr>
                                <th class="header_sticky text-nowrap">Edit</th>
                                <th class="header_sticky text-nowrap">S.No.</th>
                                <th class="header_sticky text-nowrap">Date</th>
                                {{-- <th class="header_sticky text-nowrap">PABS No</th> --}}
                                <th class="header_sticky text-nowrap" id="budget_year_column">Budget Year</th>
                                <th class="header_sticky text-nowrap">Company</th>
                                <th class="header_sticky text-nowrap">Institute</th>
                                <th class="header_sticky text-nowrap">Department</th>
                                <th class="header_sticky text-nowrap">Budget Type</th>
                                <th class="header_sticky text-nowrap">Budget Group Account</th>
                                <th class="header_sticky text-nowrap">Budget Item</th>
                                <th class="header_sticky text-nowrap">Status</th>
                                <th class="header_sticky text-nowrap">View</th>
                                <th class="header_sticky text-nowrap">Submit</th>
                            </tr>
                        </thead>

                        <tbody>

                            @foreach ($pabs as $key => $item)
                                <tr>
                                    {{-- <td>
                                        <a href="{{ route('proposedannualbudgetsalaries-edit', ['id' => $item->id]) }}"
                                            style="font-size: 10px" class="btn btn-info" target="_blank">Edit
                                        </a>
                                    </td> --}}
                                    <td>
                                        @if ($item->edit_status == 'true')
                                            <a href="{{ route('proposedannualbudgetsalaries-edit', ['id' => $item->id]) }}"
                                                style="font-size: 10px" class="btn btn-sm btn-info" target="_blank">
                                                Edit
                                            </a>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ url('/acc') }}/proposedannualbudget/salaries/pdf/{{ $item->id }}"
                                            target="_blank">
                                            <i style="color: #3a825f;" class="fas fa-print mr-4"></i>
                                        </a>{{ $loop->iteration }}
                                    </td>
                                    <td>{{ \Carbon\Carbon::parse($item->date)->format('Y-m-d') }}</td>
                                    {{-- <td>{{ $item->pabs_no }}</td> --}}
                                    <td>{{ $item->budget_year }}</td>
                                    <td>{{ $item->company_code }}</td>
                                    <td>{{ $item->institute_code }}</td>
                                    <td>
                                        <span class="badge badge-cyan p-1 fa-1x">
                                            @php
                                                $get_dept_name = DB::table('acc_department')
                                                    ->where('department_code', $item->department_code)
                                                    ->first();
                                            @endphp
                                            @if (isset($get_dept_name))
                                                {{ $get_dept_name->department_name }}
                                            @endif
                                        </span>
                                    </td>
                                    <td>{{ $item->budget_type }}</td>
                                    <td>{{ $item->budget_group_acc }}</td>
                                    <td>{{ $item->budget_item }}</td>
                                    <td><span class="badge badge-success">{{ $item->status }}</span></td>
                                    <td>
                                        <a href="{{ route('proposedannualbudgetsalaries-inner', ['id' => $item->id]) }}"
                                            style="font-size: 10px" class="btn btn-sm btn-primary" target="_blank">
                                            Detail
                                        </a>
                                    </td>

                                    <td>
                                        @if ($item->edit_status == 'true')
                                            <a href="{{ route('proposedannualbudget-salaries-submit', ['id' => $item->id]) }}"
                                                style="font-size: 10px" class="btn btn-sm btn-success">
                                                Submit
                                            </a>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach

                        </tbody>

                    </table>
                </div>
            </div>
        </div>
        <script>
            // document.addEventListener('DOMContentLoaded', function() {
            //     const defaultOption = document.getElementById('bb');
            //     if (defaultOption) {
            //         defaultOption.selected = true;
            //         document.getElementById('check_assign_company').click();
            //     }
            // });

            document.addEventListener('DOMContentLoaded', function() {
                const selectElement = document.getElementById('check_assign_budget_type');
                const inputElement = document.getElementById('budget_type_title');
                const defaultOption = document.getElementById('defaultBudgetType');

                function updateInput() {
                    const selectedOption = selectElement.options[selectElement.selectedIndex];
                    inputElement.value = selectedOption.text;
                }

                if (defaultOption) {
                    defaultOption.selected = true;
                    updateInput();
                    document.getElementById('check_assign_company').click();
                }

                selectElement.addEventListener('change', updateInput);
            });

            var items = @json($items);

            function updateItemsCode(selected) {
                var selectedValue = selected.value;
                var rowIndex = selected.name.match(/\d+/)[0];
                selected_item = $(`[name="items[${rowIndex}][title_of_item]"]`).val()
                // console.log(selected_item, "item")
                var filtered_item_code = items.filter(function(item) {
                    return item.item === selected_item;
                });
                // console.log(filtered_item_code)
                $(`[name="items[${rowIndex}][items_code]"]`).val(filtered_item_code[0].item_code)
                $(`[name="items[${rowIndex}][measurement_of_unit]"]`).val(filtered_item_code[0].measurement_of_unit)
            }

            function getItems(selected) {

                var selectedValue = selected.value;

                var rowIndex = selected.name.match(/\d+/)[0];
                selectedbudgetgroup = $(`[name="items[${rowIndex}][group_of_acc]"]`).val()
                // console.log(selectedbudgetgroup);

                $(`[name="items[${rowIndex}][title_of_item]"]`).empty();

                var filtered_items = items.filter(function(item) {
                    return item.budget_group_acc_code === selectedbudgetgroup;
                });

                $(`[name="items[${rowIndex}][title_of_item]"]`).append(`<option value="" disabled>Select</option>`);
                $(`[name="items[${rowIndex}][title_of_item]"]`).append(`<option value="" >Select</option>`);

                $.each(filtered_items, function(index, item) {
                    $('[name="items[' + rowIndex + '][title_of_item]"]').append('<option value="' + item.item + '">' +
                        item.item + '</option>');
                })
            }

            function getTotal(selected, index) {
                var selectedValue = selected.value;
                var rowIndex = selected.name.match(/\d+/)[0];

                // alert(rowIndex)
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

                // console.log(totalBudget, "total");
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
                var pabs_id = $('#pabs_no').val();

                var formData = new FormData($("#proposed_annual_budget_salaries")[0]);
                var url = "/acc/proposedannualbudget/salaries/store";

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
                    }, // serializes the form's elements.

                    success: function(data) {
                        if (data.status == "success") {
                            swal.fire({
                                title: 'Operation Successful',
                                text: data.message,
                                icon: 'success'
                            }).then(() => {
                                // This will reload the page after the alert is closed
                                location.reload();
                            });
                            $('#save').prop('disabled', true);
                            $('#print').prop('disabled', false);
                            $('.submitted').prop('disabled', true);
                        } else {
                            swal.fire({
                                title: 'Already Exists',
                                text: ' ',
                                icon: 'error'
                            }).then(() => {
                                // This will reload the page after the alert is closed
                                location.reload();
                            });
                        }
                    }
                });

                return false; // avoid to execute the actual submit of the form.
            });
            //-----------------------------------------------------------------------

            function print_pdf() {

                var pabs_no = $('#pabs_no').val();
                alert(pabs_no);

                var url = '/acc/proposedannualbudget/salaries/pdf/' + pabs_no;

                // console.log(url)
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
                        swal.fire('Proposed Annual Budget Salaries Downloaded',
                            data.message, "success");
                        var blob = new Blob([data], {
                            type: 'application/pdf'
                        });
                        var link = document.createElement('a');
                        link.href = window.URL.createObjectURL(blob);
                        link.download = 'proposed_annual_budget_salaries.pdf';
                        // Append the link to the document body and trigger the click event to initiate download
                        document.body.appendChild(link);
                        link.click();
                        // Remove the link from the document body
                        document.body.removeChild(link);
                        // console.log(data)
                    }
                })
            }

            $('#create_form').click(function() {
                window.location.href = "{{ route('proposedannualbudgetsalaries-create') }}";
            });

            $("#view").click(function() {
                if ($('#view').html() == 'Form') {
                    // $('.form-width').remove('col-lg-10')
                    // $('.form-width').addClass('col-lg-12')
                    $('.show_table').hide()
                    $('.form').show()
                    $('#view').text('Listing')

                } else {
                    $('.form').hide()
                    $('.show_table').show()
                    $('#view').text('Form')
                }
            })

            document.addEventListener("DOMContentLoaded", function() {
                const selectAllCheckbox = document.getElementById("selectAllRows");
                const rowCheckboxes = document.querySelectorAll("input[name^='selectedOfferNumberss']");

                selectAllCheckbox.addEventListener("change", function() {
                    const isChecked = selectAllCheckbox.checked;

                    rowCheckboxes.forEach(function(checkbox) {
                        checkbox.checked = isChecked;
                    });
                });
            });

            var projects = @json($projects);
            var payrolls = @json($payrolls);
            var faculties = @json($faculties);
            var employees = @json($employees);
            var institutes = @json($institutes);
            var department = @json($department);
            var designations = @json($designations);

            $(document).ready(function() {

                var table = $('#example23').DataTable({
                    responsive: true,
                    dom: 'Blfrtip',
                    buttons: [
                        'copy', 'csv', 'excel', 'pdf', 'print'
                    ],
                    orderCellsTop: true,
                    fixedHeader: true,
                    paging: false // ✅ Pagination off
                });

                // var table = $('#example23').DataTable({
                //     scrollY: '300px',
                //     scrollCollapse: true,
                //     paging: true
                // });

                $('#filter_budget_year').on('change', function() {
                    var year = $(this).val();
                    table.column(3).search(year).draw(); // 4 is the Budget Year column index (0-based)
                });

                $('#filter_budget_year').select2({
                    width: '400%'
                });

                $("#example23_filter").appendTo("#custom_search_box").addClass("d-inline-block").css("margin-left",
                    "20px");

                var rowIndex = 0;

                $('#check_assign_institute').change(function() {
                    var selectedinstituteCode = $(this).val();
                    //$('.loader_s').attr('style', 'display: block !important;');
                    // console.log("Selected Institute Code: " + selectedinstituteCode);

                    if (selectedinstituteCode === 'ADMIN') {
                        $('#myDataTable tbody').empty();
                        $('#totalCount').text(0);
                        // $('.loader_s').attr('style', 'display: none !important;');

                        return;
                    }

                    const foundInstitutes = institutes.find(int => int.institute_code === selectedinstituteCode)
                    const facultyCode = foundInstitutes ? foundInstitutes.faculty_code : null;
                    const projectCode = foundInstitutes ? foundInstitutes.project_code : null;

                    // console.log("Selected Faculty Code: " + facultyCode, "Selected Project Code: " +
                    // projectCode);

                    const foundFaculty = faculties.find(fac => fac.faculty_code === facultyCode)
                    const facultyOld = foundFaculty ? foundFaculty.old_faculty_id1 : null;

                    const foundProjects = projects.find(pro => pro.project_code === projectCode)
                    const projectOld = foundProjects ? foundProjects.old_project_id : null;

                    // console.log("Selected Old Faculty ID: " + facultyOld, "Selected Old Project ID: " +
                    // projectOld);

                    $('#myDataTable tbody').empty();

                    var filteredEmployees = employees.filter(emp => emp.ums_institute ===
                        selectedinstituteCode);

                    // // console.log("Filtered Employees: ", filteredEmployees);

                    filteredEmployees.forEach((employee, index) => {
                        var designationName = '';
                        var designationId = employee.designation_id;
                        var designation = <?php echo json_encode($designations); ?>;
                        designation.forEach(desig => {
                            if (desig.designation_id === designationId) {
                                designationName = desig.designation;
                            }
                        });

                        var departmentName = '';
                        var departmentId = employee.department_id;

                        var department = <?php echo json_encode($department); ?>;
                        department.forEach(dept => {
                            if (dept.old_departments_id1 === departmentId ||
                                dept.old_departments_id2 === departmentId ||
                                dept.old_departments_id3 === departmentId ||
                                dept.old_departments_id4 === departmentId ||
                                dept.old_departments_id5 === departmentId ||
                                dept.old_departments_id6 === departmentId ||
                                dept.old_departments_id7 === departmentId ||
                                dept.old_departments_id8 === departmentId ||
                                dept.old_departments_id9 === departmentId) {
                                departmentName = dept.department_name;
                                // console.log("departmentName: ", departmentName);
                            }
                        });

                        var currentYear = new Date().getFullYear().toString(); // "2024"
                        var empId = employee.emp_id;
                        var gross = <?php echo json_encode($payrolls); ?>;

                        var filteredGross = payrolls.find(pay => pay.emp_id ===
                            empId);
                        var gross = filteredGross?.gross || '';
                        var actualGross = filteredGross?.actual_gross || '';

                        console.log("Filtered Gross: ", filteredGross);

                        // var maxGrossAmount = gross.reduce((max, payroll) => {
                        //     if (payroll.emp_code === empId && payroll.pay_year ===
                        //         currentYear) {
                        //         return Math.max(max, payroll.actual_gross);
                        //     }
                        //     return max;
                        // }, 0);

                        rowIndex++;
                        var row = `<tr>
                            <td style="text-align:center;padding: 18px;"><input type="checkbox" class="deleteRowbyCheckbox"></td>
                            <td><input type="text" class="form-control w-auto" value="${employee.type}" readonly></td>
                            <td><input type="number" class="form-control w-auto" id="emp_id" name="items[${rowIndex}][emp_id]" value="${employee.emp_id}" readonly></td>
                            <td><input type="text" class="form-control w-auto" id="emp_name" name="items[${rowIndex}][emp_name]" value="${employee.emp_name}" readonly></td>
                            <td><input type="number" class="form-control w-auto" name="items[${rowIndex}][grade]" value="${employee.grade}" readonly></td>
                            <td>
                                <input type="text" class="form-control w-auto" value="${designationId ? `${designationName} - ${designationId}` : ''}" readonly>
                                <input type="hidden" name="items[${rowIndex}][designation_id]" value="${designationId}">
                            </td>
                            <td>
                                <input type="text" class="form-control w-auto" value="${departmentId ? `${departmentName} - ${departmentId}` : ''}" readonly>
                                <input type="hidden" name="items[${rowIndex}][department_id]" value="${departmentId}">
                            </td>
                            <td>
                                <input type="text" class="form-control w-auto" id="gross_salary_${index}" name="items[${rowIndex}][gross_salary]" value="${gross}" readonly>
                                <input type="hidden" class="form-control w-auto" id="actual_gross_salary_${index}" name="items[${rowIndex}][actual_gross_salary]" value="${actualGross}" readonly>
                            </td>
                            <td><input type="number" class="form-control w-auto increment_rate" id="increment_rate_${index}" data-id="${index}" name="items[${rowIndex}][increment_rate]" placeholder="Increment %" data-index="${index}"></td>
                            <td><input type="number" class="form-control w-auto total_increment" id="total_increment_${index}" name="items[${rowIndex}][total_increment]" data-index="${index}"></td>
                            <td><input type="number" class="form-control w-auto" id="after_increment_${index}" name="items[${rowIndex}][after_increment]" readonly></td>
                            <td><input type="number" class="form-control w-auto" id="annual_gross_salary_${index}" name="items[${rowIndex}][annual_gross_salary]" readonly></td>
                            <td><input type="text" class="form-control w-auto" id="remarks_${index}" name="items[${rowIndex}][remarks]"></td>
                        </tr>`;
                        $('#myDataTable tbody').append(row);
                    });

                    $('#totalCount').text(filteredEmployees.length);
                    selectedincrementRate = 0;

                    $('#check_assign_increment_rate').val(selectedincrementRate);
                    $('.increment_rate').val(selectedincrementRate);
                    $('.increment_rate').each(function() {
                        let value = $(this).val();
                        let dataid = $(this).attr('data-id');
                        var grossSalary = parseFloat($(`#gross_salary_${dataid}`).val());
                        var actualgrossSalary = parseFloat($(`#actual_gross_salary_${dataid}`).val());
                        if (!isNaN(grossSalary) && !isNaN(selectedincrementRate)) {
                            var increment = Math.round((actualgrossSalary * selectedincrementRate) /
                                100);
                            var newSalary = Math.round(actualgrossSalary + increment);

                            $(`#total_increment_${dataid}`).val(increment);
                            $(`#after_increment_${dataid}`).val(newSalary)
                        } else {
                            $(`#total_increment_${dataid}`).val('');
                            $(`#after_increment_${dataid}`).val('');
                        }
                        // Annual Gross Salary
                        var annualGrossSalary = newSalary * 12;
                        var roundannualGrossSalary = Math.round(annualGrossSalary);
                        // console.log("Annual Gross Salary: ", roundannualGrossSalary);
                        $(`#annual_gross_salary_${dataid}`).val(roundannualGrossSalary)
                    });

                    //$('.loader_s').attr('style', 'display: none !important;');

                });

                $("#add_new_row").click(function() {
                    var rowCounter = $("#myDataTable tbody tr").length; // Initialize with existing rows
                    // var rowIndex = $("#myDataTable tbody tr").length;
                    var rowIndex = rowCounter; // Use counter instead of length
                    rowCounter++; // Increment for next row

                    var empOptions = '<option value="">Select Employee Code</option>';
                    var empDesig = '<option value="">Select Employee Designation</option>';
                    var empDepart = '<option value="">Select Employee Department</option>';
                    var uniqueTypes = new Set(); // Set to store unique types

                    designations.forEach(desig => {
                        empDesig +=
                            `<option value="${desig.designation_id}">${desig.designation} - ${desig.designation_id}</option>`;
                    });

                    department.forEach(dept => {
                        empDepart +=
                            `<option value="${dept.old_departments_id1}">${dept.department_name} - ${dept.old_departments_id1}</option>`;
                    });

                    employees.forEach(emp => {
                        empOptions +=
                            `<option value="${emp.emp_id}">${emp.emp_id}</option>`;
                        console.log("Employee Type:", emp.type);
                        uniqueTypes.add(emp.type);
                    });

                    // console.log("Unique Types:", uniqueTypes);

                    var empType = '<option value="">Select Employee Type</option>';
                    uniqueTypes.forEach(type => {
                        empType += `<option value="${type}">${type}</option>`;
                    });

                    var newRow = `<tr>
                        <td style="text-align:center;padding: 18px;"><input type="checkbox" class="deleteRowbyCheckbox"></td>
                        <td>
                            <select class="form-control w-auto type-select" name="items[${rowIndex}][type]">
                                ${empType}
                            </select>
                        </td>
                        <td>
                            <select class="form-control w-auto emp-select" name="items[${rowIndex}][emp_id]">
                                ${empOptions}
                            </select>
                        </td>
                        <td><input type="text" class="form-control w-auto emp-name" name="items[${rowIndex}][emp_name]" readonly></td>
                        <td><input type="number" class="form-control w-auto grade" name="items[${rowIndex}][grade]"></td>
                        <td>
                            <select class="form-control emp-desig w-auto designation_id" name="items[${rowIndex}][designation_id]">
                                ${empDesig}
                            </select>
                        </td>
                        <td>
                            <select class="form-control emp-depart w-auto department_id" name="items[${rowIndex}][department_id]">
                                ${empDepart}
                            </select>
                        </td>
                        <td><input type="number" class="form-control w-auto gross_salary" id="gross_salary_${rowIndex}" data-id="${rowIndex}" data-index="${index} name="items[${rowIndex}][gross_salary]"></td>
                        <td><input type="number" class="form-control w-auto increment_rate" " id="increment_rate_${rowIndex}" data-id="${rowIndex}" data-index="${index} name="items[${rowIndex}][increment_rate]"></td>
                        <td><input type="number" class="form-control w-auto total_increment" id="total_increment_${rowIndex}" data-id="${rowIndex}" data-index="${index} name="items[${rowIndex}][total_increment]"></td>
                        <td><input type="number" class="form-control w-auto after_increment" id="after_increment_${rowIndex}" data-id="${rowIndex}" data-index="${index} name="items[${rowIndex}][after_increment]"></td>
                        <td><input type="number" class="form-control w-auto annual_gross_salary" id="annual_gross_salary_${rowIndex}" data-id="${index}" data-index="${index} name="items[${rowIndex}][annual_gross_salary]"></td>
                        <td><input type="number" class="form-control w-auto remarks" id="remarks_${rowIndex}" data-id="${rowIndex}" name="items[${rowIndex}][remarks]"></td>
                    </tr>`;

                    $("#myDataTable tbody").append(newRow);
                    $(".emp-select").select2();
                    $(".emp-desig").select2();
                    $(".emp-depart").select2();
                });


                $(document).on("change", ".emp-select", function() {
                    var selectedEmpId = $(this).val();
                    var selectedRow = $(this).closest("tr");

                    var employee = employees.find(emp => emp.emp_id == selectedEmpId);
                    var actuallGross = payrolls.find(payroll => payroll.emp_id == selectedEmpId);

                    if (employee) {
                        selectedRow.find(".emp-name").val(employee.emp_name);
                        selectedRow.find("[name*='[type]']").val(employee.type);
                        selectedRow.find("[name*='[grade]']").val(employee.grade);
                        selectedRow.find("[name*='[gross_salary]']").val(actuallGross.actual_gross);

                        // Designation Dropdown Update
                        var designationDropdown = selectedRow.find("[name*='[designation_id]']");
                        designationDropdown.val(employee.designation_id).change();

                        // Department Dropdown Update
                        var departmentDropdown = selectedRow.find("[name*='[department_id]']");

                        // Check if the value exists in dropdown options
                        if (departmentDropdown.find("option[value='" + employee.department_id + "']").length >
                            0) {
                            departmentDropdown.val(employee.department_id).change();
                        } else {
                            console.warn("Department ID not found in dropdown:", employee.department_id);
                        }
                    }
                });


                // Jab Employee Select Ho to Name & Other Details Auto Fill Ho Jaye
                // $(document).on("change", ".emp-select", function() {
                //     var selectedEmpId = $(this).val();
                //     var selectedRow = $(this).closest("tr");

                //     var employee = employees.find(emp => emp.emp_id == selectedEmpId);
                //     if (employee) {
                //         selectedRow.find(".emp-name").val(employee.emp_name);
                //         selectedRow.find("[name*='[type]']").val(employee.type);
                //         selectedRow.find("[name*='[grade]']").val(employee.grade);
                //         selectedRow.find("[name*='[designation_id]']").val(employee.designation_id);
                //     }
                // });

                // -------------------------------------
                // $(document).on("change", ".emp-select", function() {
                //     var selectedRow = $(this).closest("tr");

                //     // Pehle saari fields reset karen
                //     selectedRow.find(".emp-name").val("");
                //     selectedRow.find("[name*='[type]']").val("");
                //     selectedRow.find("[name*='[grade]']").val("");

                //     var selectedEmpId = $(this).val();
                //     var employee = employees.find(emp => emp.emp_id == selectedEmpId);

                //     // Ab naye data se fill karein
                //     if (employee) {
                //         selectedRow.find(".emp-name").val(employee.emp_name);
                //         selectedRow.find("[name*='[type]']").val(employee.type);
                //         selectedRow.find("[name*='[grade]']").val(employee.grade);
                //     }
                // });

                //Apply Increment Rate As Input
                $(document).on('keyup', '#check_assign_increment_rate', function() {
                    var selectedincrementRate = $(this).val();
                    // console.log("Apply Increment Rate: ", selectedincrementRate);

                    $('.increment_rate').val(selectedincrementRate);
                    $('.increment_rate').each(function() {
                        let value = $(this).val();
                        let dataid = $(this).attr('data-id');
                        var grossSalary = parseFloat($(`#gross_salary_${dataid}`).val());
                        var actualgrossSalary = parseFloat($(`#actual_gross_salary_${dataid}`).val());
                        if (!isNaN(grossSalary) && !isNaN(selectedincrementRate)) {
                            var increment = Math.round((actualgrossSalary * selectedincrementRate) /
                                100);
                            var newSalary = Math.round(actualgrossSalary + increment);

                            $(`#total_increment_${dataid}`).val(increment);
                            $(`#after_increment_${dataid}`).val(newSalary)
                        } else {
                            $(`#total_increment_${dataid}`).val('');
                            $(`#after_increment_${dataid}`).val('');
                        }
                        // Annual Gross Salary
                        var annualGrossSalary = newSalary * 12;
                        var roundannualGrossSalary = Math.round(annualGrossSalary);
                        // console.log("Annual Gross Salary: ", roundannualGrossSalary);
                        $(`#annual_gross_salary_${dataid}`).val(roundannualGrossSalary)
                    });
                });


                // With Increment %
                $(document).on('keyup', '.increment_rate', function() {

                    var index = $(this).data('index');
                    var grossSalary = parseFloat($(`#gross_salary_${index}`).val());
                    var actualgrossSalary = parseFloat($(`#actual_gross_salary_${index}`).val());
                    var incrementRate = parseFloat($(this).val());

                    if (!isNaN(grossSalary) && !isNaN(incrementRate)) {
                        var increment = Math.round((actualgrossSalary * incrementRate) / 100);
                        var newSalary = Math.round(actualgrossSalary + increment);

                        $(`#total_increment_${index}`).val(increment);
                        $(`#after_increment_${index}`).val(newSalary)
                    } else {
                        $(`#total_increment_${index}`).val('');
                        $(`#after_increment_${index}`).val('');
                    }

                    // Annual Gross Salary
                    var annualGrossSalary = newSalary * 12;
                    var roundannualGrossSalary = Math.round(annualGrossSalary);
                    // console.log("Annual Gross Salary: ", roundannualGrossSalary);
                    $(`#annual_gross_salary_${index}`).val(roundannualGrossSalary)
                });


                // Without Increment %
                $(document).on('keyup', '.total_increment', function() {
                    var index = $(this).data('index');
                    var grossSalary = parseFloat($(`#gross_salary_${index}`).val());
                    var totalIncrement = parseFloat($(this).val());

                    if (!isNaN(grossSalary) && !isNaN(totalIncrement)) {
                        // var newSalary = grossSalary + totalIncrement;
                        var newSalary = Math.round(grossSalary + totalIncrement);

                        $(`#after_increment_${index}`).val(newSalary)
                    } else {
                        $(`#after_increment_${index}`).val('');
                    }

                    // Annual Gross Salary
                    var annualGrossSalary = newSalary * 12;
                    var roundannualGrossSalary = Math.round(annualGrossSalary);
                    // console.log("Annual Gross Salary: ", roundannualGrossSalary);
                    $(`#annual_gross_salary_${index}`).val(roundannualGrossSalary)
                });


                $('#check_assign_department').change(function() {
                    var selecteddepartmentCode = $(this).val();
                    // console.log("Selected Department Code: " + selecteddepartmentCode);

                    const foundDepartment = department.find(dept => dept.department_code ===
                        selecteddepartmentCode);

                    const DepartmentOld = foundDepartment ? [
                        foundDepartment.old_departments_id1,
                        foundDepartment.old_departments_id2,
                        foundDepartment.old_departments_id3,
                        foundDepartment.old_departments_id4,
                        foundDepartment.old_departments_id5,
                        foundDepartment.old_departments_id6,
                        foundDepartment.old_departments_id7,
                        foundDepartment.old_departments_id8,
                        foundDepartment.old_departments_id9
                    ].filter(id => id != null) : [];

                    // console.log("Selected Old Department IDs: ", DepartmentOld);

                    $('#myDataTable tbody').empty();

                    var filteredEmployees = employees.filter(emp => DepartmentOld.includes(emp.department_id));

                    // console.log("Filtered Employees: ", filteredEmployees);
                    $('#totalCount').text(filteredEmployees.length);
                    filteredEmployees.forEach((employee, index) => {
                        var designationName = '';
                        var designationId = employee.designation_id;
                        var designation = <?php echo json_encode($designations); ?>;
                        designation.forEach(desig => {
                            if (desig.designation_id === designationId) {
                                designationName = desig.designation;
                            }
                        });

                        var departmentName = '';
                        var departmentId = employee.department_id;

                        var department = <?php echo json_encode($department); ?>;
                        department.forEach(dept => {
                            if (dept.old_departments_id1 === departmentId ||
                                dept.old_departments_id2 === departmentId ||
                                dept.old_departments_id3 === departmentId ||
                                dept.old_departments_id4 === departmentId ||
                                dept.old_departments_id5 === departmentId ||
                                dept.old_departments_id6 === departmentId ||
                                dept.old_departments_id7 === departmentId ||
                                dept.old_departments_id8 === departmentId ||
                                dept.old_departments_id9 === departmentId) {
                                departmentName = dept.department_name;
                            }
                        });

                        // var currentYear = new Date().getFullYear().toString(); // "2024"
                        // var empId = employee.emp_id;
                        // var gross = <?php echo json_encode($payrolls); ?>;

                        // var maxGrossAmount = gross.reduce((max, payroll) => {
                        //     if (payroll.emp_code === empId && payroll.pay_year ===
                        //         currentYear) {
                        //         return Math.max(max, payroll.actual_gross);
                        //     }
                        //     return max;
                        // }, 0);

                        var currentYear = new Date().getFullYear().toString(); // "2024"
                        var empId = employee.emp_id;
                        var gross = <?php echo json_encode($payrolls); ?>;

                        var filteredGross = payrolls.find(pay => pay.emp_id ===
                            empId);
                        var gross = filteredGross?.gross || '';
                        var actualGross = filteredGross?.actual_gross || '';

                        rowIndex++;
                        var row = `<tr>
                            <td style="text-align:center;padding: 18px;"><input type="checkbox" class="deleteRowbyCheckbox"></td>
                            <td><input type="text" class="form-control w-auto" value="${employee.type}" readonly></td>
                            <td><input type="number" class="form-control w-auto" id="emp_id" name="items[${rowIndex}][emp_id]" value="${employee.emp_id}" readonly></td>
                            <td><input type="text" class="form-control w-auto" id="emp_name" name="items[${rowIndex}][emp_name]" value="${employee.emp_name}" readonly></td>
                            <td><input type="number" class="form-control w-auto" name="items[${rowIndex}][grade]" value="${employee.grade}" readonly></td>
                            <td>
                                <input type="text" class="form-control w-auto" value="${designationId ? `${designationName} - ${designationId}` : ''}" readonly>
                                <input type="hidden" name="items[${rowIndex}][designation_id]" value="${designationId}">
                            </td>
                            <td>
                                <input type="text" class="form-control w-auto" value="${departmentId ? `${departmentName} - ${departmentId}` : ''}" readonly>
                                <input type="hidden" name="items[${rowIndex}][department_id]" value="${departmentId}">
                            </td>
                            <td>
                                <input type="text" class="form-control w-auto" id="gross_salary_${index}" name="items[${rowIndex}][gross_salary]" value="${gross}" readonly>
                                <input type="hidden" class="form-control w-auto" id="actual_gross_salary_${index}" name="items[${rowIndex}][actual_gross_salary]" value="${actualGross}" readonly>
                            </td>
                            <td><input type="number" class="form-control w-auto increment_rate" id="increment_rate_${index}" data-id="${index}" name="items[${rowIndex}][increment_rate]" data-index="${index}"></td>
                            <td><input type="number" class="form-control w-auto total_increment" id="total_increment_${index}" name="items[${rowIndex}][total_increment]" data-index="${index}"></td>
                            <td><input type="number" class="form-control w-auto" id="after_increment_${index}" name="items[${rowIndex}][after_increment]" readonly></td>
                            <td><input type="number" class="form-control w-auto" id="annual_gross_salary_${index}" name="items[${rowIndex}][annual_gross_salary]" readonly></td>
                            <td><input type="text" class="form-control w-auto" id="remarks_${index}" name="items[${rowIndex}][remarks]"></td>
                                 </tr>`;
                        $('#myDataTable tbody').append(row);
                    });

                    selectedincrementRate = 0;

                    $('#check_assign_increment_rate').val(selectedincrementRate);
                    $('.increment_rate').val(selectedincrementRate);
                    $('.increment_rate').each(function() {
                        let value = $(this).val();
                        let dataid = $(this).attr('data-id');
                        var grossSalary = parseFloat($(`#gross_salary_${dataid}`).val());
                        if (!isNaN(grossSalary) && !isNaN(selectedincrementRate)) {
                            var increment = Math.round((grossSalary * selectedincrementRate) / 100);
                            var newSalary = Math.round(grossSalary + increment);

                            $(`#total_increment_${dataid}`).val(increment);
                            $(`#after_increment_${dataid}`).val(newSalary)
                        } else {
                            $(`#total_increment_${dataid}`).val('');
                            $(`#after_increment_${dataid}`).val('');
                        }
                        // Annual Gross Salary
                        var annualGrossSalary = newSalary * 12;
                        var roundannualGrossSalary = Math.round(annualGrossSalary);
                        // console.log("Annual Gross Salary: ", roundannualGrossSalary);
                        $(`#annual_gross_salary_${dataid}`).val(roundannualGrossSalary)
                    });
                });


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

                //Plus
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
                    // console.log('you click submit');
                    $('#saved_as').val('active');
                    $('#proposed_annual_budget_salaries').submit();
                })

                //date modified budget year
                // var currentYear = new Date().getFullYear(); // 2024
                // var previousYear = currentYear - 1; // 2023
                // var secondpreviousYear = currentYear - 2; // 2022

                // var year = previousYear + '-' + currentYear.toString().slice(-2);
                // $('#budget_year').val(year);
                // var last_year = secondpreviousYear + '-' + previousYear.toString().slice(-2);
                // $('#last_budget_year').val(last_year);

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

                // Function to add a new row to the table
                function addNewRow() {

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

                    rowIndex++;
                    var newRow = '<tr>';
                    // Step 1: Checkbox
                    newRow += `
                    <td style="text-align:center;padding: 18px;">
                        <input type="checkbox" class="deleteRowbyCheckbox">
                    </td>`;
                    // console.log($('#check_assign_department').val());
                    // Step 2: Department dropdown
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
                    <td align="center" >
                        <select class="form-select custom-select select2 dept_listing"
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
                    <td align="center">
                        <select class="form-select custom-select select2 dept_listing" onchange="getItems(this)"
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

                    // Step 3: Group of Accounts dropdown


                    // Step 4: Item Code input


                    // Step 5: Title of Item input

                    newRow += `
                    <td align="center"  >
                        <input type="hidden" name="items[${rowIndex}][items_code]" readonly
                            class="expened-text">
                    <select class="form-select custom-select select2 dept_listing"
                        style="text-align:center;"name="items[${rowIndex}][title_of_item]" onchange="updateItemsCode(this)">
                        <option value="" disable>Select</option>

                        <option value="1" disable>
                            first select budget group acc
                        </option>

                    </select>
                    </td>`;

                    // Step 6: Measurement of Unit input
                    newRow += `
                    <td align="center">
                        <input type="text" name="items[${rowIndex}][measurement_of_unit]"  readonly
                            class="expened-text">
                    </td>`;

                    // Step 7: Quantity input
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

                    // Step 8: Per Quantity Budget input
                    newRow += `
                    <td align="center">
                        <input type="text" name="items[${rowIndex}][per_qty_budget]" class="expened-text"
                            required onchange="getTotal(this)">
                    </td>`;

                    // Step 9: Total Budget Amount input
                    newRow += `
                    <td align="center">
                        <input type="text" name="items[${rowIndex}][total_budget_amount]" class="expened-text"
                        readonly>
                    </td>`;

                    // Step 10: Item Specification input
                    newRow += `
                    <td align="center">
                        <input type="text" name="items[${rowIndex}][item_specification]" class="expened-text" >
                    </td>`;
                    newRow += `
                    <td align="center">
                        <input type="text" name="items[${rowIndex}][required_month]" class="expened-text">
                    </td> `
                    // Close the <tr> tag
                    newRow += '</tr>';

                    $('#myDataTable tbody').append(newRow);

                    // Recalculate total budget after adding a new row
                    $('.select2').select2();
                    $('span.select2.select2-container.select2-container--default').css('width', '220px');
                    console.log($('.select2').select2())
                }

                // $(document).on('click', '#add_new_row', function() {
                //     // Check if the changed input is the last one
                //     if ($('#company_title').val()) {
                //         // Add a new row if the changed input is in the last row
                //         addNewRow();
                //     } else {
                //         alert('select company otherwise the row will not expand')
                //     }
                // });

                // Function to calculate the total budget

                // Event handler for item specification input change
                $(document).on('change', 'input[name^="items["][name$="[item_specification]"]', function() {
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

                $('#check_assign_increment_rate').prop('disabled', true);

                $('#check_assign_company').change(function() {
                    var selectedCompanyCode = $(this).val();
                    $('#budget_item_for_project_title').val('');

                    const foundCompany = companies.find(item => item.company_code === selectedCompanyCode)
                    const compname = foundCompany ? foundCompany.company_name : null;
                    // console.log(compname)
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
                    // console.log(compname)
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

                    $('#check_assign_increment_rate').prop('disabled', false);
                    $('#check_assign_increment_rate').empty();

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
                                '<option value="" disabled selected>No Data Found</option>');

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

                    if (selectedfacultyCode) {
                        $('#check_assign_department').prop('disabled', false);

                        $('#check_assign_department').empty();
                        $('[name="items[0][department_id]"]').prop('disabled', false);

                        $('[name="items[0][department_id]"]').empty();

                        var filtereddepartment = department.filter(function(department) {
                            return department.faculty_code === selectedfacultyCode;
                        });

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
                                // console.log(data.item, 'all')
                                // Iterate through the items and append rows to the table

                                $.each(data.data, function(index, item) {
                                    var newRow = $('<tr>');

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
                                var newRow = $('<tr><td align="center">No Data Found </td></tr>');
                                tableBody.append(newRow);
                                $('#total').html(total.toFixed(2));
                            }
                        }
                    });
                }
            });


            $('#fetch_all_pabs').on('click', function() {
                let selectedId = $('#fetch_pabs').val();

                if (!selectedId) {
                    alert('Please Select PABS ID');
                    return;
                }

                $('#fetch_all_pabs').prop('disabled', true);

                $.ajax({
                    url: '/acc/proposedannualbudget/salaries/fetch_data/' + selectedId,
                    method: 'GET',
                    success: function(response) {
                        let tableBody = $('#myDataTable tbody');
                        tableBody.empty();

                        if (!response.data || response.data.length === 0) {
                            tableBody.append(
                                '<tr><td colspan="13" class="text-center">No Data Found.</td></tr>');
                            $('#totalCount').text(0);
                            return;
                        }

                        let count = 0;

                        $.each(response.data, function(index, item) {
                            count++;
                            let row = `
                                <tr>
                                    <td><input type="checkbox" class="select-row" value="${item.id}" /></td>
                                    <td><input type="text" class="form-control w-auto" name="items[${index}][type]" value="${item.type || ''}" readonly></td>
                                    <td><input type="number" class="form-control w-auto" name="items[${index}][emp_id]" value="${item.emp_code || ''}" readonly></td>
                                    <td><input type="text" class="form-control w-auto" name="items[${index}][emp_name]" value="${item.emp_name || ''}" readonly></td>
                                    <td><input type="number" class="form-control w-auto" name="items[${index}][grade]" value="${item.grade || ''}" readonly></td>
                                    <td><input type="text" class="form-control w-auto" name="items[${index}][designation]" value="${item.designation && item.designation_id ? `${item.designation} - ${item.designation_id}` : ''}" readonly></td>
                                    <td>
                                        <input type="hidden" name="items[${index}][designation_id]" value="${item.designation_id}">
                                        <input type="text" class="form-control w-auto" name="items[${index}][designation_id]" value="${item.designation_id || ''}" readonly>
                                    </td>
                                    <td><input type="number" class="form-control w-auto" name="items[${index}][department_id]" value="${item.department_id || ''}" readonly></td>
                                    <td><input type="number" class="form-control w-auto" name="items[${index}][gross_salary]" value="${item.gross_salary || ''}" readonly></td>
                                    <td><input type="number" class="form-control w-auto increment_rate" id="increment_rate_[${index}]" data-id="[${index}]" data-index="[${index}]" name="items[${index}][increment_rate]" value="${item.increment_rate || ''}"></td>
                                    <td><input type="number" class="form-control w-auto total_increment" name="items[${index}][increment]" value="${item.increment || ''}"></td>
                                    <td><input type="number" class="form-control w-auto" name="items[${index}][gross_after_increment]" value="${item.gross_after_increment || ''}" readonly></td>
                                    <td><input type="number" class="form-control w-auto" name="items[${index}][annual_gross_salary]" value="${item.annual_gross_salary || ''}" readonly></td>
                                    <td><input type="text" class="form-control w-auto" name="items[${index}][remark]" value="${item.remark || ''}"></td>
                                </tr>
                            `;
                            tableBody.append(row);
                        });

                        $('#totalCount').text(count);
                    },
                    error: function(xhr) {
                        console.error(xhr.responseText);
                        alert("Something went wrong while fetching the data.");
                    },
                    complete: function() {
                        $('#fetch_all_pabs').prop('disabled', false);
                    }
                });
            });
        </script>

    @endsection
