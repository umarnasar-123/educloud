@extends('layout.finance_main')
@if (isset($loiEditData))
    @section('title', 'EDIT LETTER OF INDENT')
@else
    @section('title', 'LETTER OF INDENT')
@endif
@section('main')


    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">


    <link href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css" rel="stylesheet">


    <style>
        div#ui-datepicker-div {
            width: 350px;
        }

        ::-webkit-scrollbar {
            width: 15px;
        }

        ::-webkit-scrollbar-track {
            box-shadow: inset 0 0 5px grey;
            /* border-radius: 10px; */
        }

        ::-webkit-scrollbar-thumb {
            background: #333f4f;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #333F4F;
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

        table thead tr th {
            background: #333f4f;
            color: #fff;
            position: sticky;
            top: 0;
            z-index: 1;
        }

        tbody tr td {
            border: 2px solid #333F4F !important;
            /* border-radius: 10px !important; */
        }

        tr td:nth-child(4) {
            text-align: left;
        }

        .form-box input:hover {
            box-shadow: 0 3px 12px 0 #333F4F;
            transition: all 0.9s ease;
            font-weight: 500;
            background: #fff;
            color: #333F4F;
        }

        .form-box input {
            border: 2px solid #333F4F !important;
            border-radius: 5px !important;
            background: #fff !important;
        }

        .select2-container {
            border: 2px solid #333F4F !important;
            border-radius: 5px !important;
        }

        .select2-container:hover {
            box-shadow: 0 3px 12px 0 #333F4F;
            transition: all 0.9s ease;
            font-weight: 500;
            background: #fff;
            border-radius: 5px;
            color: #333F4F;
        }

        .Btn:hover {
            box-shadow: 0 3px 12px 0 #333F4F;
            transition: all 0.9s ease;
            font-weight: 600;
            background: #fff;
            color: #333F4F;
        }

        .Btn {
            background: #333F4F;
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

        button.btn.btn-info {

            /* padding-left: 9.2px;
                                                                                                                                                                                                                        padding-right: 9px; */
        }

        label.mb-0.font-weight-bold {
            font-size: 16px;
        }

        .col-md-1 {
            padding-bottom: 6px;
            border-bottom: 1px solid #edf1f5;
            /* max-width: 8.5%; */
        }

        .col-sm-1 {
            padding-bottom: 6px;
            border-bottom: 1px solid #edf1f5;
            /* max-width: 8%; */
        }

        .col-sm-2 {
            padding-bottom: 6px;
            border-bottom: 1px solid #edf1f5;
            /* max-width: 8%; */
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

        .col-md-5 {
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
            text-align: center;

        }

        .select2 {
            text-align: center;
            width: 100% !important;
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
            border: 1px solid black;
            border-radius: 4px;
            overflow: hidden;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .quantity button {
            background-color: #007ee5;
            color: #fff;
            border: none !important;
            cursor: pointer;
            font-size: 20px;
            width: 30px;
            height: 30px;
            text-align: center;
            transition: background-color 0.2s;
        }

        .quantity button:hover {
            background-color: #01c0c8;
        }

        .input-box {
            width: 45px;
            text-align: center;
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
        }



        .expened-text {
            min-width: 200px;
            display: block;
            width: 100%;
            padding: 0.375rem 0.75rem;
            font-size: 1rem;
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
            text-align: center;
            font-size: 16px;
            border-radius: 6px;
            padding: 14px 32px;
            border: none;
            font-weight: 600;
            background-color: #007ee5;
            color: white;
            cursor: pointer;
            width: 35%;
        }

        .formbold-btn:hover {
            box-shadow: 0px 3px 8px rgba(0, 0, 0, 0.05);
        }

        .styled-div {
            display: flex;
            justify-content: center;
            align-items: center;
            border: 2px solid #007bff;
            border-radius: 0.25rem;
            padding: 0.5rem 1rem;
            background-color: #f8f9fa;
            color: #212529;
            font-weight: bold;
            text-align: center;
            font-size: 1rem;
            box-shadow: 0 0 0.125rem rgba(0, 0, 0, .075);
            margin: 0 auto;
            max-width: 300px;
            /* Adjust as needed */
            transition: all 0.3s ease;
            /* Smooth transition for hover effect */
        }

        .styled-div:hover {
            border-color: #0056b3;
            background-color: #e9ecef;
            box-shadow: 0 0 0.25rem rgba(0, 0, 0, .125);
        }
    </style>

    <div class="row">
        <div class="col-md-12">
            <svg xmlns="http://www.w3.org/2000/svg" style="display: none;">
                <symbol id="check-circle-fill" fill="currentColor" viewBox="0 0 16 16">
                    <path
                        d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z" />
                </symbol>
                <symbol id="info-fill" fill="currentColor" viewBox="0 0 16 16">
                    <path
                        d="M8 16A8 8 0 1 0 8 0a8 8 0 0 0 0 16zm.93-9.412-1 4.705c-.07.34.029.533.304.533.194 0 .487-.07.686-.246l-.088.416c-.287.346-.92.598-1.465.598-.703 0-1.002-.422-.808-1.319l.738-3.468c.064-.293.006-.399-.287-.47l-.451-.081.082-.381 2.29-.287zM8 5.5a1 1 0 1 1 0-2 1 1 0 0 1 0 2z" />
                </symbol>
                <symbol id="exclamation-triangle-fill" fill="currentColor" viewBox="0 0 16 16">
                    <path
                        d="M8.982 1.566a1.13 1.13 0 0 0-1.96 0L.165 13.233c-.457.778.091 1.767.98 1.767h13.713c.889 0 1.438-.99.98-1.767L8.982 1.566zM8 5c.535 0 .954.462.9.995l-.35 3.507a.552.552 0 0 1-1.1 0L7.1 5.995A.905.905 0 0 1 8 5zm.002 6a1 1 0 1 1 0 2 1 1 0 0 1 0-2z" />
                </symbol>
            </svg>
            @if (session()->has('success'))
                <div class="alert alert-success d-flex align-items-center" role="alert">
                    <svg class="bi flex-shrink-0 me-2" style="width: 30px; height: 19px;" role="img"
                        aria-label="Success:">
                        <use xlink:href="#check-circle-fill" />
                    </svg>
                    {{ session()->get('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger d-flex align-items-center" role="alert">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li><svg class="bi flex-shrink-0 me-2" style="margin-top: -2px;" width="23px" height="16px"
                                    role="img" aria-label="Danger:">
                                    <use xlink:href="#exclamation-triangle-fill" />
                                </svg>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>
    </div>
    <div class="card">


        <div class="card-body">
            <div class="tab-content">
                <div class="tab-pane active" id="home7" role="tabpanel">

                    <div class="form-head mb-2 text-center">
                        <div class="white-box p-1">
                            <h4>PURCHASE MANAGEMENT SYSTEM</h4>
                            <h4 class="titlecomp" id="titlecomp"></h4>
                            <h4>
                                @if (isset($loiEditData))
                                    EDIT
                                @else
                                @endif LETTER OF INDENT
                            </h4>
                        </div>
                    </div>


                    {{-- container --}}

                    <div class="">
                        <form id="{{ isset($loiEditData) ? 'UpdateLoi' : 'grnForm' }}">

                            @if (isset($loiEditData))
                                <input type="hidden" name="updateloidata" value="Update">
                            @endif
                            {{-- @csrf --}}

                            <div class="nav nav-tabs" id="nav-tab" role="tablist"
                                style="gap: 3px; display: grid !important;
grid-template-columns: 1fr 1fr 1fr 1fr 1fr 1fr 1fr !important;  border-block-start: 2px solid #343a40;
    padding-top: 10px;
    padding-bottom: 2%;">
                                <a href="{{ route('pur-letter-ofIndent') }}" style="align-content: center;" type="button"
                                    class="btn btn-dropbox Btn"id="create_form"
                                    @if (isset($loiEditData)) target="_blank" @endif>
                                    Create New
                                </a>

                                <button class="btn btn-dropbox Btn" type="button" name="submit_type" id="save"
                                    value="save">Save</button>

                                {{-- <button type="submit" class="btn btn-dropbox Btn" name="submit_type"
                                    value="save_as_draft">Save as
                                    Draft</button> --}}
                                <button type="button" id="print"
                                    @if (isset($loiEditData)) onclick="print_pdf({{ $loiEditData->loi_no }})"
                                    @else
                                    onclick="print_pdf({{ $loi_no }})" @endif
                                    class="Btn button btn btn-dropbox" @if (!isset($loiEditData)) disabled @endif>
                                    Print
                                </button>
                                <a href="{{ route('loi-listing') }}" type="button" style="align-content: center;"
                                    class="btn btn-dropbox Btn" @if (isset($loiEditData)) target="_blank" @endif>
                                    Listing
                                </a>
                                <a href="{{ route('itemrequisition-create') }}" target="_blank" type="button"
                                    class="btn btn-dropbox Btn">Create Item Request</a>
                            </div>


                            <div class="container mb-3 justify-content-center border pt-0 py-2 rounded row-with-shadow"
                                style="
                            /* border: 3px solid; */
border-inline: 9px solid #16365c !important;
">
                                <div class="row justify-content-center align-items-center g-2">
                                    <div class="col-md-4">
                                        <div class= "form-group">
                                            <label class="mb-0 font-weight-bold">LOI No.</label>
                                            <div class="input-group mb-0 form-input">
                                                <input type="text"
                                                    class="submitted form-control custom-placeholder loi_no"
                                                    placeholder="Auto Generated LOI" name="loi_no" value="" readonly
                                                    id="loi_no"
                                                    style="border: 2px solid #c1c1c1;height: 32px !important;">
                                                <div class="d-none">
                                                    <input type="text" id="loi_id"
                                                        @if (isset($loiEditData)) value="{{ $loiEditData->loi_no }}" name="loi_no"
                                                        @else
                                                        value="{{ $loi_id }}" @endif>
                                                </div>


                                            </div>
                                        </div>
                                    </div>
                                    @if (isset($loiEditData))
                                        @php

                                            $financial_year = DB::table('acc_financial_year')
                                                ->where('financial_year_code', $loiEditData->budget_year)
                                                ->pluck('financial_year')
                                                ->first();
                                            $loiEditData->financial_year = $financial_year;
                                        @endphp
                                    @endif
                                    <div class="col-md-4">

                                        <div class="form-group">
                                            <label class="mb-0 font-weight-bold">Budget Year</label>
                                            <div class="input-group mb-0 form-input">
                                                <input type="text" class="form-control submitted custom-placeholder"
                                                    placeholder="Budget Year" name="" id="budgetYear"
                                                    style="border: 2px solid #c1c1c1; height: 32px !important;"
                                                    @if (isset($loiEditData)) value="{{ $loiEditData->financial_year }}"
                                                    @else
                                                    value="{{ $latestBudgetYear->financial_year }}" @endif
                                                    readonly>

                                                <input type="hidden" id="budgetYearCode" class="submitted"
                                                    name="budget_year"
                                                    @if (isset($loiEditData)) value="{{ $loiEditData->budget_year }}"
                                                    @else
                                                    value="{{ $latestBudgetYear->financial_year_code }}" @endif>
                                            </div>
                                        </div>


                                        <div class= "form-group d-none">

                                            <label class="mb-0 font-weight-bold">Fetch Data by Created LOI.</label>

                                            <div class="input-group mb-0 form-input">
                                                <input type="text" class="submitted form-control custom-placeholder"
                                                    placeholder="Fetch Data by Created LOI" name=""
                                                    id="form-input"
                                                    style="border: 2px solid #c1c1c1;height: 32px !important;">

                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label class="mb-0 font-weight-bold">Date :</label>
                                            <div class="input-group mb-0 form-input">
                                                <input type="date" name="date" placeholder="Date"
                                                    class="submitted form-control" style="height: 32px !important;"
                                                    @if (isset($loiEditData)) value="{{ $loiEditData->date }}"
                                                @else
                                                    id="datePicker" @endif
                                                    readonly>


                                                <div class="input-group-append">
                                                    <span class="input-group-text" id="calendar-icon"><i
                                                            class="fas fa-calendar"></i></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                </div>



                            </div>
                            <div class="d-none container mb-3 justify-content-center border pt-0 py-2 rounded row-with-shadow"
                                style="
                            /* border: 3px solid; */
border-inline: 9px solid #16365c !important;
}
                  ">
                                <div class="row justify-content-center align-items-center g-2">


                                    {{-- <div class="col-md-4">

                                    </div> --}}



                                    {{-- <div class="col-md-4" id="budgetControlDiv" style="">
                                        <div class="form-group">
                                            <label class="mb-0 font-weight-bold">Budget Status.</label>
                                            <div class="input-group mb-0 form-input">
                                                <input type="text" class="form-control submitted custom-placeholder"
                                                    readonly placeholder="Budget Status"
                                                    name="budget_status_by_total_cost" id="budgetStatus"
                                                    style="border: 2px solid #c1c1c1;height: 32px !important;">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class= "form-group">
                                            <label class="mb-0 font-weight-bold">Budget Short By Rs.</label>
                                            <div class="input-group mb-0 form-input">
                                                <input type="text" readonly
                                                    class="form-control submitted custom-placeholder" placeholder=""
                                                    name="budget_short_by_rs" id="result2"
                                                    style="border: 2px solid #c1c1c1;height: 32px !important;">

                                            </div>
                                        </div>
                                    </div> --}}

                                </div>
                            </div>

                            <!-- Company Code Row -->
                            <div class="row mb-2 align-items-center border py-2 rounded row-with-shadow"
                                style="
                        /* border: 3px solid; */
                        border-block: 9px solid #16365c !important;">


                                <div class="col-md-1">
                                    <h6 class="mb-0 font-weight-bold">Company</h6>
                                </div>
                                <div class="col-md-3">
                                    @php
                                        if (isset($loiEditData)) {
                                            $company_list = DB::table('acc_companies')
                                                ->where('company_code', $loiEditData->company_code)
                                                ->first();
                                        } else {
                                            $company_list = DB::table('acc_companies')->get();
                                        }
                                    @endphp
                                    @if (isset($loiEditData))
                                        <select class="form-select submitted custom-select select2 form-select2"
                                            id="comp_code" name="company_code">
                                            <option value="{{ $company_list->company_code }}"
                                                data-company-name="{{ $company_list->company_name }}" selected>
                                                {{ $company_list->company_code }}
                                            </option>
                                        </select>
                                    @else
                                        <select class="form-select submitted custom-select select2 form-select2"
                                            id="comp_code" name="company_code">
                                            <option value="">--------- Select ---------</option>
                                            @foreach ($company_list as $item)
                                                <option value="{{ $item->company_code }}"
                                                    data-company-name="{{ $item->company_name }}"
                                                    @if ($item->company_code === $r_comp_code) selected @endif>
                                                    {{ $item->company_code }}
                                                </option>
                                            @endforeach
                                        </select>
                                    @endif


                                </div>

                                <div class="col-md-8">
                                    <input type="text" placeholder="Company Title" id="company_title"
                                        class="form-control"
                                        value="@if (isset($loiEditData)) {{ $loiEditData->company_name }} @endif"
                                        disabled>
                                </div>

                                <div class="col-sm-1">
                                    <h6 class="mb-0 font-weight-bold">Institute</h6>
                                </div>

                                <div class="col-sm-3">
                                    @if (isset($loiEditData))
                                        <select class="form-select submitted custom-select select2 form-select2"
                                            id="i_code" name="institute_id">
                                            <option value="{{ $institutes->institute_code }}" selected>
                                                {{ $institutes->institute_code }}
                                            </option>
                                        </select>
                                    @else
                                        <select class="form-select submitted custom-select select2 form-select2"
                                            id="i_code" name="institute_id">
                                            <option value="">--------- Select ---------</option>
                                        </select>
                                    @endif

                                </div>

                                <div class="col-md-8">

                                    <input type="text"
                                        value="@if (isset($loiEditData)) {{ $loiEditData->institute_name }} @endif"
                                        placeholder="Institute Title" id="institute_title" class="form-control" disabled>

                                </div>

                                <div class="col-sm-1 d-none">
                                    <h6 class="mb-0 font-weight-bold">Project</h6>
                                </div>
                                <div class="col-sm-3 d-none">

                                    <select class="form-select submitted custom-select select2 form-select2"
                                        id="project_code" name="project_id">
                                        <option value="">--------- Select ---------</option>
                                    </select>
                                </div>

                                <div class="col-md-8 d-none">

                                    <input type="text" placeholder="Project Title" id="project_title"
                                        class="form-control" disabled>

                                </div>

                                <div class="col-sm-1 d-none">
                                    <h6 class="mb-0 font-weight-bold">Faculty</h6>
                                </div>
                                <div class="col-sm-3 d-none">
                                    @if (isset($loiEditData))
                                        <select class="form-select submitted custom-select select2 form-select2"
                                            id="faculty_code" name="faculty_id">
                                            <option value="">--------- Select ---------</option>
                                            <option value="{{ $institutes->faculty_code }}" selected>
                                                {{ $institutes->faculty_code }}
                                            </option>
                                        </select>
                                    @else
                                        <select class="form-select submitted custom-select select2 form-select2"
                                            id="faculty_code" name="faculty_id">
                                            <option value="">--------- Select ---------</option>

                                        </select>
                                    @endif
                                </div>


                                <div class="col-md-8 d-none">

                                    <input type="text" placeholder="Faculty Title" id="faculty_title"
                                        class="form-control" disabled>

                                </div>

                                @if (isset($loiEditData) && $loiEditData->institute_id == 'ADMIN')
                                    <div class="col-sm-1" style="padding-right: 2px;">
                                        <h6 class="mb-0 font-weight-bold">Department</h6>
                                    </div>
                                    <div class="col-sm-3">
                                        @php

                                            $departmentIds = array_column($loiEditData->items, 'department_id');

                                            $uniqueDepartmentIds = array_unique($departmentIds);

                                            if (count($uniqueDepartmentIds) === 1) {
                                                $adm_departmentId = $uniqueDepartmentIds[0];

                                                foreach ($loiEditData->items as $item) {
                                                    if ($item->department_id === $adm_departmentId) {
                                                        $departmentName = $item->department_name;
                                                        break;
                                                    }
                                                }
                                            } else {
                                                $adm_departmentId = null;
                                                $departmentName = null;
                                            }

                                            // dd($department_list);

                                        @endphp
                                        <select
                                            class="form-select submitted custom-select dept_listing select2 form-select2"
                                            name="department_id">
                                            <option value="" disabled>--------- Select ---------</option>
                                            @foreach ($department_list as $item)
                                                <option value="{{ $item->department_code }}"
                                                    @if ($item->department_code === $adm_departmentId) selected @endif>
                                                    {{ $item->department_name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-8">

                                        <input type="text" placeholder="Department Title"
                                            value="@if (isset($adm_departmentId)) {{ $departmentName }} @endif"
                                            id="department_title" class="form-control" disabled>

                                    </div>
                                @else
                                    <div class="col-sm-1" style="padding-right: 2px;" id="dpt_hading">
                                        <h6 class="mb-0 font-weight-bold">Department</h6>
                                    </div>

                                    <div class="col-sm-3" id="dpt_select">
                                        <select
                                            class="form-select submitted custom-select dept_listing select2 form-select2"
                                            name="department_id">
                                            <option value="" disabled>--------- Select ---------</option>

                                        </select>
                                    </div>

                                    <div class="col-md-8" id="dpt_title">

                                        <input type="text" placeholder="Department Title" id="department_title"
                                            class="form-control" disabled>

                                    </div>
                                @endif

                                <div class="col-sm-1 " id="gl_hadig">
                                    <h6 class="mb-0 font-weight-bold">Expense Account</h6>
                                </div>
                                @php
                                    if (isset($loiEditData)) {
                                        $glAccountsGroupAcc = DB::table('acc_gl_accounts as gl')
                                            ->where('gl.company', $loiEditData->company_code)
                                            ->whereIn('gl.group_acc_is_bs', [301001, 301002])
                                            ->select('gl.gl_acc_code as code', 'gl.gl_acc as name')
                                            ->get();

                                        $glAccountsAssignHead = DB::table('acc_gl_accounts as gl')
                                            ->where('gl.company', $loiEditData->company_code)
                                            ->where('gl.assign_head_acc', 5)
                                            ->select('gl.gl_acc_code as code', 'gl.gl_acc as name')
                                            ->get();

                                        $glAccounts = $glAccountsGroupAcc->merge($glAccountsAssignHead);
                                    }
                                @endphp

                                <div class="col-sm-3" id="gl_acc_container">
                                    <select class="form-select submitted custom-select select2 form-select2"
                                        id="gl_acc_code" name="gl_acc_id">
                                        @if (isset($loiEditData))
                                            @foreach ($glAccounts as $item)
                                                <option value="{{ $item->code }}"
                                                    @if ($item->code == $loiEditData->gl_acc_id) selected @endif>
                                                    {{ $item->code }} - ({{ $item->name }})
                                                </option>
                                            @endforeach
                                        @endif
                                    </select>
                                </div>



                                <div class="col-md-5" id="gl_title_container">

                                    <input type="text"
                                        value="@if (isset($loiEditData)) {{ $loiEditData->gl_name }} @endif"
                                        placeholder="Expense Account Title" id="gl_title" class="form-control" disabled>

                                </div>
                                <div class="col-md-3" id="gl_title_container">

                                    <a class="btn btn-success" style="display: grid;padding: 6px 2px 6px 2px;"
                                        href="{{ route('itemandgl-list') }}" target="_blank">Find Items Assigned to
                                        Expense Account</a>


                                </div>

                                <div class="col-md-2">
                                    <h6 class="mb-0 font-weight-bold">Description/Reasoning <span class="text-danger">*</span></h6>
                                </div>
                                <div class="col-md-10">

                                    <div class="input-group mb-1">
                                        <input type="text"
                                            class="submitted form-control"placeholder="Enter Description / Reason"
                                            @if (isset($loiEditData)) value=" {{ $loiEditData->description }} " readonly @endif
                                            name="description" id="check_description">

                                    </div>
                                    @if ($errors->first('description'))
                                        <div class="text-danger">
                                            {{ $errors->first('description') }}
                                        </div>
                                    @endif
                                </div>


                            </div>

                            <div class="table-responsive m-t-40">
                                <div align="right">
                                    <button id="add_new_row" type="button" class="submitted btn btn-primary">
                                        <i class="fa fa-plus"></i> Add Row
                                    </button>
                                </div>
                                <table id="myDataTable"
                                    class="appendrowtable display nowrap table table-hover table-responsive table-striped table-bordered"
                                    style="width:100%">
                                    <thead style="color: white;background: #16365c;">
                                        @if (isset($loiEditData))

                                        <tr>
                                            <th style="text-align:center;"> <input type="checkbox" class="submitted"
                                                    id="SelectAllRow">
                                            </th>
                                            @if (isset($loiEditData) && $loiEditData->institute_id != 'ADMIN')
                                                <th id ="dpt_th">Department/Cost Center</th>
                                            @endif
                                            <th>Title Of Item</th>
                                            {{-- <th id="fixed_assets_th" style="display: none;">Fixed Assets Tag No</th> --}}
                                            <th>Measurement of Unit</th>
                                            <th>Required Qty</th>
                                            {{-- <th>Qty Available in Store</th>
                                            <th>Required Qty</th> --}}
                                            <th>Brand</th>
                                            <th>Item Specification</th>
                                            {{-- <th>Price of Last Item Purchased/Repaired</th>
                                            <th>Total Cost by Last Item Purchased/Repaired</th>
                                            <th>Budget Available</th>
                                            <th id="budget_status_th" style="">Budget Status</th>
                                            <th class="checkbox-th">
                                                Verified by Store
                                                <span class="line"></span>
                                                <div class="checkbox-wrapper submitted">
                                                    <input type="checkbox" class="submitted" id="selectAllCheckbox">
                                                </div>
                                            </th> --}}

                                            {{-- <th>Approved/Reject by Admin <button type="button"
                                                    class="submitted badge bg-success"
                                                    onclick="selectAll('approve')">Approve All</button>
                                                <button type="button" class="badge bg-danger submitted"
                                                    onclick="selectAll('reject')">Reject
                                                    All</button>
                                            </th> --}}
                                            {{-- <th>Reasons in case of rejection and in case of approval when budget is not
                                                available
                                            </th> --}}
                                        </tr>
                                        @else

                                        <tr>
                                            <th style="text-align:center;"> <input type="checkbox" class="submitted"
                                                    id="SelectAllRow">
                                            </th>
                                                <th id ="dpt_th">Department/Cost Center</th>
                                            <th>Title Of Item</th>
                                            {{-- <th id="fixed_assets_th" style="display: none;">Fixed Assets Tag No</th> --}}
                                            <th>Measurement of Unit</th>
                                            <th>Required Qty</th>
                                            {{-- <th>Qty Available in Store</th>
                                            <th>Required Qty</th> --}}
                                            <th>Brand</th>
                                            <th>Item Specification</th>
                                            {{-- <th>Price of Last Item Purchased/Repaired</th>
                                            <th>Total Cost by Last Item Purchased/Repaired</th>
                                            <th>Budget Available</th>
                                            <th id="budget_status_th" style="">Budget Status</th>
                                            <th class="checkbox-th">
                                                Verified by Store
                                                <span class="line"></span>
                                                <div class="checkbox-wrapper submitted">
                                                    <input type="checkbox" class="submitted" id="selectAllCheckbox">
                                                </div>
                                            </th> --}}

                                            {{-- <th>Approved/Reject by Admin <button type="button"
                                                    class="submitted badge bg-success"
                                                    onclick="selectAll('approve')">Approve All</button>
                                                <button type="button" class="badge bg-danger submitted"
                                                    onclick="selectAll('reject')">Reject
                                                    All</button>
                                            </th> --}}
                                            {{-- <th>Reasons in case of rejection and in case of approval when budget is not
                                                available
                                            </th> --}}
                                        </tr>

                                        @endif
                                    </thead>
                                    <tbody>
                                        @if (isset($loiEditData))

                                            @foreach ($loiEditData->items as $key => $item)
                                                {{-- {{ dd($item) }} --}}
                                                <tr>
                                                    <td style="text-align:center;padding: 18px;">
                                                        <input type="checkbox" class="deleteRowbyCheckbox submitted">
                                                        {{-- <input type="text" name="id" value="{{ $item->id }}"> --}}
                                                    </td>
                                                    @if (isset($loiEditData) && $loiEditData->institute_id != 'ADMIN')
                                                        <td align="center" id="dpt_td">
                                                            <select
                                                                class="form-select submitted custom-select dept select2"
                                                                {{-- id="dept_code{{ $key }}" --}}
                                                                style="text-align:center;"
                                                                name="product[{{ $key }}][department_id]">
                                                                <option value="" selected>select</option>

                                                                @foreach ($department_list as $items)
                                                                    <option value="{{ $items->department_code }}"
                                                                        @if ($item->department_id === $items->department_code) selected @endif>
                                                                        {{ $items->department_name }}
                                                                    </option>
                                                                @endforeach
                                                            </select>
                                                        </td>
                                                    @endif

                                                    <td align="center">
                                                        <select
                                                            class="form-select custom-select searchInput select2 item_input submitted"
                                                            style="text-align:center;"
                                                            id="searchInput{{ $key }}"
                                                            name="product[{{ $key }}][item_code]">
                                                            <option value="">---- Select ----</option>
                                                            @foreach ($item_list as $items)
                                                                <option value="{{ $items->item_code }}"
                                                                    @if ($item->item_code === $items->item_code) selected @endif>
                                                                    {{ $items->item }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                        <br>
                                                        <input type="hidden" name="product[{{ $key }}][item]"
                                                            id="itemName{{ $key }}" value="">
                                                    </td>

                                                    <td align="center">
                                                        <input type="text"
                                                            value="{{ $item->measurement_of_unit_code }}"
                                                            name="product[{{ $key }}][measurement_of_unit_code]"
                                                            readonly id="measurementUnitCode{{ $key }}"
                                                            class="expened-text submitted">
                                                    </td>

                                                    <td align="center" style="text-align: -webkit-center;">
                                                        <div class="quantity">

                                                            <input type="number"
                                                                minlength="0"value="{{ $item->required_qty }}"
                                                                class="input-box input1 submitted"
                                                                name="product[{{ $key }}][required_qty]"
                                                                id="input10" inputattr="0" min="1">

                                                        </div>
                                                    </td>
                                                    {{-- <td align="center">
                                                <div class="quantity">

                                                    <input type="number" class="input-box input2 submitted"
                                                        name="product[0][qty_available_in_store]" inputattr="0"
                                                        id="input20" min="1" max="1000">

                                                </div>
                                            </td>
                                            <td align="center">
                                                <div class="quantity">
                                                    <input type="number" id="result0" name="product[0][required_qty]"
                                                        class="input-box input7 submitted" min="1" max="1000"
                                                        readonly>
                                                </div>
                                            </td> --}}
                                                    <td align="center">
                                                        <input type="text" name="product[{{ $key }}][brand]"
                                                            class="expened-text submitted" value="{{ $item->brand }}">
                                                    </td>
                                                    <td align="center">
                                                        <input type="text"
                                                            name="product[{{ $key }}][item_specification]"
                                                            class="expened-text submitted"
                                                            value="{{ $item->item_specification }}">
                                                    </td>
                                                    {{-- <td align="center">
                                                <input type="number" name="product[0][price_of_last_item_purchased]"
                                                    class="expened-text input3 submitted" inputattr="0" id="input30">
                                            </td>
                                            <td align="center">
                                                <input type="number" name="product[0][total_cost_by_last_item_purchased]"
                                                    class="expened-text input4 submitted" inputattr="0" readonly
                                                    id="input40">
                                            </td>
                                            <td align="center">
                                                <input type="number" name="product[0][budget_available]"
                                                    class="expened-text input5 submitted" inputattr="0" id="input50">
                                            </td>
                                            <td align="center" id="budget_status_td" style="">
                                                <input type="text" name="product[0][budget_status_by_item]"
                                                    class="expened-text submitted" inputattr="0" readonly
                                                    id="input60">
                                            </td>
                                            <td align="center">
                                                <div class="checkbox-wrapper submitted">
                                                    <input type="checkbox" class="row-checkbox submitted"
                                                        name="product[0][verification_by_store]">
                                                </div>
                                            </td> --}}
                                                    {{-- <td align="center">
                                                <select name="product[0][admin_approval_status_code]" id="appvl_code"
                                                    class="form-select submitted custom-select aprovl_code"
                                                    style="text-align: center">
                                                    <option value="" selected>---- Select ----</option>
                                                </select>

                                            </td> --}}
                                                    {{-- <td align="center">
                                                <input type="text" name="product[0][reject_reason]"
                                                    class="expened-text submitted reject-reason'" id="lastInputField">
                                            </td> --}}
                                                </tr>
                                            @endforeach
                                        @else
                                            <tr>
                                                <td style="text-align:center;padding: 18px;">
                                                    <input type="checkbox" class="deleteRowbyCheckbox submitted">

                                                </td>
                                                <td align="center" id ="dpt_td">
                                                    <select class="form-select submitted custom-select dept select2"
                                                        id="dept_code" style="text-align:center;"
                                                        name="product[0][department_id]">
                                                        <option value="">--------- Select ---------</option>
                                                        {{-- <option value="">First Select the Institute</option> --}}
                                                    </select>
                                                </td>
                                                <td align="center">
                                                    <select
                                                        class="form-select custom-select searchInput select2 item_input submitted"
                                                        style="text-align:center;" id="searchInput"
                                                        name="product[0][item_code]">
                                                        <option value="">--------- Select ---------</option>
                                                        {{-- <option value="1" disable>
                                                    First Select the Expense Account
                                                </option> --}}
                                                    </select>
                                                    <br>
                                                    {{-- <input type="text" class="expened-text submitted" id="searchInput"
                                                name="product[0][item]" placeholder="Choose Item..."> --}}
                                                    <input type="hidden" name="product[0][item]" id="itemName"
                                                        value="">

                                                </td>
                                                {{-- <td align="center" style="display: none;" id="fixed_assets_td">
                                            <input type="text" name="product[0][fixed_assets_tag_no]"
                                                class="expened-text submitted">
                                        </td> --}}
                                                <td align="center">
                                                    <input type="text" name="product[0][measurement_of_unit_code]"
                                                        readonly id="measurementUnitCode" class="expened-text submitted">
                                                </td>
                                                <td align="center" style="text-align: -webkit-center;">
                                                    <div class="quantity">

                                                        <input type="number" minlength="0"
                                                            class="input-box input1 submitted"
                                                            name="product[0][required_qty]" id="input10" inputattr="0"
                                                            min="1">

                                                    </div>
                                                </td>
                                                {{-- <td align="center">
                                            <div class="quantity">

                                                <input type="number" class="input-box input2 submitted"
                                                    name="product[0][qty_available_in_store]" inputattr="0"
                                                    id="input20" min="1" max="1000">

                                            </div>
                                        </td>
                                        <td align="center">
                                            <div class="quantity">
                                                <input type="number" id="result0" name="product[0][required_qty]"
                                                    class="input-box input7 submitted" min="1" max="1000"
                                                    readonly>
                                            </div>
                                        </td> --}}
                                                <td align="center">
                                                    <input type="text" name="product[0][brand]"
                                                        class="expened-text submitted" id="">
                                                </td>
                                                <td align="center">
                                                    <input type="text" name="product[0][item_specification]"
                                                        class="expened-text submitted" id="">
                                                </td>
                                                {{-- <td align="center">
                                            <input type="number" name="product[0][price_of_last_item_purchased]"
                                                class="expened-text input3 submitted" inputattr="0" id="input30">
                                        </td>
                                        <td align="center">
                                            <input type="number" name="product[0][total_cost_by_last_item_purchased]"
                                                class="expened-text input4 submitted" inputattr="0" readonly
                                                id="input40">
                                        </td>
                                        <td align="center">
                                            <input type="number" name="product[0][budget_available]"
                                                class="expened-text input5 submitted" inputattr="0" id="input50">
                                        </td>
                                        <td align="center" id="budget_status_td" style="">
                                            <input type="text" name="product[0][budget_status_by_item]"
                                                class="expened-text submitted" inputattr="0" readonly
                                                id="input60">
                                        </td>
                                        <td align="center">
                                            <div class="checkbox-wrapper submitted">
                                                <input type="checkbox" class="row-checkbox submitted"
                                                    name="product[0][verification_by_store]">
                                            </div>
                                        </td> --}}
                                                {{-- <td align="center">
                                            <select name="product[0][admin_approval_status_code]" id="appvl_code"
                                                class="form-select submitted custom-select aprovl_code"
                                                style="text-align: center">
                                                <option value="" selected>---- Select ----</option>
                                            </select>

                                        </td> --}}
                                                {{-- <td align="center">
                                            <input type="text" name="product[0][reject_reason]"
                                                class="expened-text submitted reject-reason'" id="lastInputField">
                                        </td> --}}
                                            </tr>
                                        @endif
                                    </tbody>
                                    <tfoot style="color: white;background: #333f4f;">
                                        @if (isset($loiEditData))

                                        <tr>
                                            <th>Total</th>
                                            @if (isset($loiEditData) && $loiEditData->institute_id != 'ADMIN')
                                                <th id ="dpt_tft"></th>
                                            @endif
                                            <th></th>
                                            <th id="fixed_assets_tft_th" style="display: none;"></th>
                                            <th></th>
                                            <th id="totalInput1"></th>
                                            <th id="totalInput2"></th>
                                            <th></th>
                                            {{-- <th></th> --}}
                                            {{-- <th></th>
                                            <th id="totalInput3"></th>
                                            <th id="totalInput4"></th>
                                            <th id="totalInput5"></th>
                                            <th id="budget_status_tft_th" style=""></th>
                                            <th></th>
                                            <th></th> --}}
                                            {{-- <th></th>  --}}
                                        </tr>
                                        @else

                                        <tr>
                                            <th>Total</th>
                                            <th id ="dpt_tft"></th>
                                            <th></th>
                                            <th id="fixed_assets_tft_th" style="display: none;"></th>
                                            <th></th>
                                            <th id="totalInput1"></th>
                                            <th id="totalInput2"></th>
                                            <th></th>
                                            {{-- <th></th> --}}
                                            {{-- <th></th>
                                            <th id="totalInput3"></th>
                                            <th id="totalInput4"></th>
                                            <th id="totalInput5"></th>
                                            <th id="budget_status_tft_th" style=""></th>
                                            <th></th>
                                            <th></th> --}}
                                            {{-- <th></th>  --}}
                                        </tr>

                                        @endif
                                    </tfoot>
                                    <div class="d-none">
                                        <input type="text" name="totalInput1" id="totalInput1" value="">
                                        {{-- <input type="text" name="totalInput2" id="totalInput2" value="">
                                        <input type="text" name="totalInput3" id="totalInput3" value="">
                                        <input type="text" name="totalInput4" id="totalInput4" value="">
                                        <input type="text" name="totalInput5" id="totalInput5" value=""> --}}
                                    </div>
                                </table>

                                <button type="button" id="deleteSelected" class="submitted btn btn-danger"><svg
                                        xmlns="http://www.w3.org/2000/svg" style="margin-right: 3px;" width="16"
                                        height="16" fill="currentColor" class="bi bi-trash" viewBox="0 0 16 16">
                                        <path
                                            d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5Zm2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5Zm3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0V6Z" />
                                        <path
                                            d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1v1ZM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4H4.118ZM2.5 3h11V2h-11v1Z" />
                                    </svg>Delete
                                </button>

                            </div>



                            {{-- <div class="row mb-3 m-t-40 align-items-center border pt-0 py-2 rounded row-with-shadow"
                                style="
                                    /* border: 3px solid; */
        border-inline: 9px solid #333f4f !important;
    }
                          ">
                                <div class="container-sm justify-content-center">
                                    <div class="row justify-content-center">
                                        <div class="col-md-6 ">
                                            <h5 class="mb-2 border-bottom py-3 px-2 text-white rounded-top"
                                                style="background-color: #333f4f;text-align: center !important;
                                            font-weight: 600 !important;
                                            font-size: 19px !important;">
                                                Store</h5>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class= "form-group">
                                        <label class="mb-0 font-weight-bold">Remarks of Stores in case when Qty available
                                            in store
                                            but
                                            can not
                                            be issued:</label>
                                        <textarea name="remarks_of_store" class="form-control submitted" id="" cols="30" rows="3"></textarea>
                                    </div>
                                </div>
                            </div>

                            <div class="row mb-3 m-t-40 align-items-center border pt-0 py-2 rounded row-with-shadow"
                                style="
                                /* border: 3px solid; */
    border-inline: 9px solid #333f4f !important;
}
                      ">
                                <div class="container-sm justify-content-center">
                                    <div class="row justify-content-center">
                                        <div class="col-md-6 ">
                                            <h5 class="mb-2 border-bottom py-3 px-2 text-white rounded-top"
                                                style="background-color: #333f4f;text-align: center !important;
                                        font-weight: 600 !important;
                                        font-size: 19px !important;">
                                                Technical Department</h5>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class= "form-group">
                                        <label class="mb-0 font-weight-bold">Remarks of inspection team to purchase /
                                            perform
                                            work:</label>
                                        <textarea name="remarks_of_tech_dept" class="form-control submitted" id="" cols="30" rows="3"></textarea>

                                    </div>
                                </div>



                            </div>


                            <div class="row mb-3 m-t-40 align-items-center border pt-0 py-2 rounded row-with-shadow"
                                style="
                            /* border: 3px solid; */
border-inline: 9px solid #333f4f !important;
}
                  ">
                                <div class="container-sm justify-content-center">
                                    <div class="row justify-content-center">
                                        <div class="col-md-6 ">
                                            <h5 class="mb-2 border-bottom py-3 px-2 text-white rounded-top"
                                                style="background-color: #333f4f;text-align: center !important;
                                    font-weight: 600 !important;
                                    font-size: 19px !important;">
                                                Admin</h5>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class= "form-group">
                                        <label class="mb-0 font-weight-bold">Remarks of admin for approval additional /
                                            transfer
                                            budget
                                            in case when budget not available of any item after assessment of needs:</label>
                                        <textarea name="remarks_of_admin" class="form-control submitted" id="" cols="30" rows="3"></textarea>

                                    </div>
                                </div>

                            </div> --}}

                        </form>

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

    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>

    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <script>
        @if (isset($loiEditData))

            $("#save").click(function() {
                // Check if at least one item_code is filled
                var isValid = false;
                $('.item_input').each(function() {
                    if ($(this).val().trim() !== '') {
                        isValid = true;
                        return false; // Break the loop
                    }
                });

                if (!isValid) {
                    // Show error using SweetAlert
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Please select at least one item from appended rows!',
                    });
                    return false; // Prevent form submission
                }

                $('#saved_as').val('Active');
                var formData = new FormData($("#UpdateLoi")[0]);
                formData.append('_token', '{{ csrf_token() }}');
                var url = "{{ route('submit-loi') }}";
            $('#save').prop('disabled', true);

                $.ajax({
                    type: "POST",
                    enctype: 'multipart/form-data',
                    url: url,
                    data: formData,
                    processData: false,
                    contentType: false,

                    beforeSend: function() {
                        $('.loader').show();
                    },

                    complete: function() {
                        $('.loader').hide();
                    },

                    success: function(data) {
                        if (!data.status) {
                            // Show validation errors
                            var errorMessages = Object.values(data.message).join('<br>');
                            Swal.fire({
                                icon: 'error',
                                title: 'Validation Errors',
                                html: errorMessages, // Display errors as HTML
                            });

                            $('#save').prop('disabled', false);
                        }

                        if (data.status) {
                            Swal.fire('Operation Successful', data.message, 'success');
                            $('#save').prop('disabled', true);
                            $('#print').prop('disabled', false);
                            $('.submitted').prop('disabled', true);
                            $('#loi_no').val(data.loi_no);
                            window.location.href = '{{ route("loi-listing") }}';
                        }
                    },

                    error: function(xhr, status, error) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Server Error',
                            text: 'Something went wrong. Please try again later.'
                        });
                        // Re-enable the save button on server error
                        $('#save').prop('disabled', false);
                    }
                });

                return false; // Prevent the actual submit of the form
            });
        @else

            $("#save").click(function() {
                // Check if at least one item_code is filled
                var isValid = false;
                $('.item_input').each(function() {
                    if ($(this).val().trim() !== '') {
                        isValid = true;
                        return false; // Break the loop
                    }
                });

                if (!isValid) {
                    // Show error using SweetAlert
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Please select at least one item from appended rows!',
                    });
                    return false; // Prevent form submission
                }

                $('#saved_as').val('Active');
                var formData = new FormData($("#grnForm")[0]);
                formData.append('_token', '{{ csrf_token() }}');
                var url = "{{ route('submit-loi') }}";
            $('#save').prop('disabled', true);
                $.ajax({
                    type: "POST",
                    enctype: 'multipart/form-data',
                    url: url,
                    data: formData,
                    processData: false,
                    contentType: false,

                    beforeSend: function() {
                        $('.loader').show();
                    },

                    complete: function() {
                        $('.loader').hide();

                    },

                    success: function(data) {
                        if (!data.status) {
                            // Show validation errors
                            var errorMessages = Object.values(data.message).join('<br>');
                            Swal.fire({
                                icon: 'error',
                                title: 'Validation Errors',
                                html: errorMessages, // Display errors as HTML
                            });

                            $('#save').prop('disabled', false);
                        }

                        if (data.status) {
                            Swal.fire('Operation Successful', data.message, 'success');
                            $('#save').prop('disabled', true);
                            $('#print').prop('disabled', false);
                            $('.submitted').prop('disabled', true);
                            $('#loi_no').val(data.loi_no);
                        }
                    },

                    error: function(xhr, status, error) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Server Error',
                            text: 'Something went wrong. Please try again later.'
                        });
                        // Re-enable the save button on server error
                        $('#save').prop('disabled', false);
                    }
                });

                return false; // Prevent the actual submit of the form
            });
        @endif

        function print_pdf(loi_id) {
            // var loi_id = $('#loi_id').val();

            if (!loi_id) {
                console.error("LOI ID is missing.");
                Swal.fire('Error', 'LOI ID is missing.', 'error');
                return;
            }

            var url = '/letter/indent/pdf/' + $('#loi_no').val();
            console.log("Request URL:", url);

            $.ajax({
                type: "GET",
                url: url,
                xhrFields: {
                    responseType: 'blob'
                },
                beforeSend: function() {
                    $('.loader').show();
                },
                complete: function() {
                    $('.loader').hide();
                },
                success: function(data) {
                    if (data.size === 0) {
                        Swal.fire('Error', 'No data received', 'error');
                        return;
                    }

                    var blob = new Blob([data], {
                        type: 'application/pdf'
                    });
                    var link = document.createElement('a');
                    link.href = window.URL.createObjectURL(blob);
                    link.download = 'letter_of_indent.pdf';

                    document.body.appendChild(link);
                    link.click();
                    document.body.removeChild(link);

                    Swal.fire('Success', 'Letter Of Indent Downloaded', 'success');
                },
                error: function(xhr, status, error) {
                    // console.error("Request failed. Status:", status, "Error:", error);
                    Swal.fire('Error', 'An error occurred while generating the PDF.', 'error');
                }
            });
        }


        $('#create_form').click(function() {
            window.location.href = "{{ route('pur-letter-ofIndent') }}";
        });

        // document.getElementById('selectAllCheckbox').addEventListener('change', function() {
        //     const checkboxes = document.querySelectorAll('.row-checkbox');
        //     checkboxes.forEach(function(checkbox) {
        //         checkbox.checked = document.getElementById('selectAllCheckbox').checked;
        //     });
        // });

        // function toggleBudgetControl() {

        //     const budgetControlDiv = document.getElementById("budgetControlDiv");
        //     const button = document.getElementById("toggleButton");
        //     const budgetStatus = document.getElementById("budgetStatus");

        //     const budgetStatusTh = document.getElementById("budget_status_th");
        //     const budgetStatusTd = document.getElementById("budget_status_td");
        //     const budgetStatusTftTh = document.getElementById("budget_status_tft_th");

        //     if (budgetControlDiv.style.display === "none") {
        //         budgetControlDiv.style.display = "block";
        //         // $('#budgetControlDiv input').prop('disabled', false);

        //         budgetStatusTh.style.display = "none";
        //         budgetStatusTd.style.display = "none";
        //         budgetStatusTftTh.style.display = "none";

        //         button.textContent = "Budget Controlled by Item Cost";

        //         saveToLocalStorage();
        //     } else {
        //         budgetControlDiv.style.display = "none";
        //         // $('#budgetControlDiv input').prop('disabled', true);

        //         budgetStatusTh.style.display = "table-cell";
        //         budgetStatusTd.style.display = "table-cell";
        //         budgetStatusTftTh.style.display = "table-cell";

        //         button.textContent = "Budget Controlled by Total Cost";

        //         // Save state to localStorage
        //         saveToLocalStorage();
        //         updateBudgetStatus();

        //     }
        // }

        // function saveToLocalStorage() {
        //     const budgetControlDivState = document.getElementById("budgetControlDiv").style.display;
        //     const button = document.getElementById("toggleButton");
        //     const buttonText = button.textContent;
        //     const budgetStatusVisibility = document.getElementById("budgetStatus").style.display;
        //     const budgetStatusTh = document.getElementById("budget_status_th").style.display;
        //     const budgetStatusTd = document.getElementById("budget_status_td").style.display;
        //     const budgetStatusTftTh = document.getElementById("budget_status_tft_th").style.display;

        //     localStorage.setItem('budgetControlDivState', budgetControlDivState);
        //     localStorage.setItem('buttonText', buttonText);
        //     localStorage.setItem('budgetStatusVisibility', budgetStatusVisibility);
        //     localStorage.setItem('budgetStatusThVisibility', budgetStatusTh);
        //     localStorage.setItem('budgetStatusTdVisibility', budgetStatusTd);
        //     localStorage.setItem('budgetStatusTftThVisibility', budgetStatusTftTh);
        // }

        // window.onload = function() {
        //     const budgetControlDivState = localStorage.getItem('budgetControlDivState');
        //     const buttonText = localStorage.getItem('buttonText');
        //     const budgetStatusVisibility = localStorage.getItem('budgetStatusVisibility');
        //     const budgetStatusThVisibility = localStorage.getItem('budgetStatusThVisibility');
        //     const budgetStatusTdVisibility = localStorage.getItem('budgetStatusTdVisibility');
        //     const budgetStatusTftThVisibility = localStorage.getItem('budgetStatusTftThVisibility');

        //     const budgetControlDiv = document.getElementById("budgetControlDiv");
        //     const button = document.getElementById("toggleButton");
        //     const budgetStatus = document.getElementById("budgetStatus");
        //     const budgetStatusTh = document.getElementById("budget_status_th");
        //     const budgetStatusTd = document.getElementById("budget_status_td");
        //     const budgetStatusTftTh = document.getElementById("budget_status_tft_th");

        //     if (budgetControlDivState === 'none') {
        //         budgetControlDiv.style.display = "none";
        //     } else {
        //         budgetControlDiv.style.display = "block";
        //     }

        //     if (buttonText) {
        //         button.textContent = buttonText;
        //     }

        //     if (budgetStatusVisibility) {
        //         budgetStatus.style.display = budgetStatusVisibility;
        //     }

        //     if (budgetStatusThVisibility) {
        //         budgetStatusTh.style.display = budgetStatusThVisibility;
        //     }

        //     if (budgetStatusTdVisibility) {
        //         budgetStatusTd.style.display = budgetStatusTdVisibility;
        //     }

        //     if (budgetStatusTftThVisibility) {
        //         budgetStatusTftTh.style.display = budgetStatusTftThVisibility;
        //     }
        // };

        @if (!isset($loiEditData))


        document.addEventListener('DOMContentLoaded', function() {
            var today = new Date().toISOString().split('T')[0];
            if(document.getElementById('datePicker').value)
        {
            document.getElementById('datePicker').value = today;

        }
        });
@endif

        function disableSelectOptions(selector) {
            var selectElement = $(selector);
            selectElement.empty().append(`<option value="" disabled selected>No data found</option>`);
        }

        // function selectAll(action) {
        //     const selectElements = document.querySelectorAll('.aprovl_code');

        //     selectElements.forEach((select) => {
        //         if (action === 'approve') {
        //             select.value = 'APPD';
        //         } else if (action === 'reject') {
        //             select.value = 'REJT';
        //         }
        //     });
        // }

        // document.addEventListener('DOMContentLoaded', function() {
        //     const budgetShort1Element = document.querySelector("#myDataTable tfoot tr th:nth-child(12)");
        //     const budgetShort2Element = document.querySelector("#myDataTable tfoot tr th:nth-child(13)");
        //     const result2Input = document.getElementById('result2');

        //     function calculateDifference() {
        //         const budgetShort1Text = budgetShort1Element.textContent.trim();
        //         const budgetShort2Text = budgetShort2Element.textContent.trim();

        //         const budgetShort1 = parseFloat(budgetShort1Text);
        //         const budgetShort2 = parseFloat(budgetShort2Text);

        //         if (!isNaN(budgetShort1) && !isNaN(budgetShort2)) {
        //             const difference = budgetShort2 - budgetShort1;
        //             if (difference < 0) {
        //                 result2Input.value = difference;
        //             } else {
        //                 result2Input.value = "";
        //             }
        //         } else {
        //             result2Input.value = "";
        //         }
        //     }

        //     if (budgetShort1Element && budgetShort2Element && result2Input) {
        //         document.addEventListener('keyup', calculateDifference);

        //         budgetShort1Element.addEventListener('DOMSubtreeModified', calculateDifference);
        //         budgetShort2Element.addEventListener('DOMSubtreeModified', calculateDifference);

        //         calculateDifference();
        //     }
        // });



        // function updateBudgetStatus() {
        //     const budgetValue1 = parseFloat(document.querySelector("#myDataTable tfoot tr th:nth-child(12)").textContent
        //         .trim());
        //     const budgetValue2 = parseFloat(document.querySelector("#myDataTable tfoot tr th:nth-child(13)").textContent
        //         .trim());
        //     const inputBudgetStatus = document.getElementById('budgetStatus');

        //     if (budgetValue1 === 0 && budgetValue2 === 0) {
        //         inputBudgetStatus.value = '';
        //     } else if (!isNaN(budgetValue1) && !isNaN(budgetValue2)) {
        //         if (budgetValue1 > budgetValue2) {
        //             inputBudgetStatus.value = 'Not Available';
        //         } else {
        //             inputBudgetStatus.value = 'Available';
        //         }
        //     } else {
        //         inputBudgetStatus.value = '';
        //     }
        // }


        // updateBudgetStatus();


        // function observeBudgetValues() {
        //     const targetNode1 = document.querySelector("#myDataTable tfoot tr th:nth-child(12)");
        //     const targetNode2 = document.querySelector("#myDataTable tfoot tr th:nth-child(13)");

        //     const observer = new MutationObserver(updateBudgetStatus);
        //     const config = {
        //         childList: true,
        //         subtree: true,
        //         characterData: true
        //     };

        //     observer.observe(targetNode1, config);
        //     observer.observe(targetNode2, config);
        // }

        // observeBudgetValues();

        // function measureTextWidth(input) {
        //     const style = window.getComputedStyle(input, null);
        //     const text = input.value || input.placeholder;
        //     const element = document.createElement('canvas');
        //     let context = element.getContext("2d");
        //     context.font = style.font;
        //     const width = context.measureText(text).width;
        //     return (
        //         parseInt(style.borderLeftWidth) +
        //         parseInt(style.paddingLeft) +
        //         Math.ceil(width) +
        //         1 +
        //         parseInt(style.paddingRight) +
        //         parseInt(style.borderRightWidth)
        //     );
        // }

        // const inputElement = document.querySelector('.expened-text');

        // function handleInputChange() {
        //     inputElement.style.width = measureTextWidth(inputElement) + 'px';
        // }

        // function handleItemSelection() {
        //     inputElement.style.width = measureTextWidth(inputElement) + 'px';
        // }

        // inputElement.addEventListener('input', handleInputChange);
        // inputElement.addEventListener('change', handleInputChange);
        // inputElement.addEventListener('click', handleItemSelection);
        // inputElement.addEventListener('keyup', handleInputChange);

        // inputElement.addEventListener('blur', handleInputChange);
        // inputElement.addEventListener('focus', handleInputChange);

        function decreaseValue(inputId) {
            const input = document.getElementById('input1' + inputId);
            const value = parseInt(input.value) || 0;
            if (value > input.min) {
                input.value = value - 1;
                updateTotals();
                // updateResult(inputId);
            }
        }

        function increaseValue(inputId) {
            const input = document.getElementById('input1' + inputId);
            const value = parseInt(input.value) || 0;
            if (value < input.max) {
                input.value = value + 1;
                updateTotals();
                // updateResult(inputId);
            }
        }

        // function updateResult(inputId) {
        //     const value1 = parseInt(document.getElementById('input1' + inputId).value) || 0;
        //     const value2 = parseInt(document.getElementById('input2' + inputId).value) || 0;
        //     const value3 = parseInt(document.getElementById('input3' + inputId).value) || 0;

        //     const result = value1 - value2;
        //     // alert(result);
        //     if (result < 0) {
        //         $('#result' + inputId).val(value1);
        //     } else {
        //         $('#result' + inputId).val(result);
        //     }

        //     const input4 = document.getElementById('input4' + inputId);
        //     input4.value = value1 * value3;

        // }

        // function checkAvailability($id) {
        //     // alert($id);
        //     const input4 = parseInt(document.getElementById('input4' + $id).value) || 0;
        //     const input5 = parseInt(document.getElementById('input5' + $id).value) || 0;
        //     const input6 = document.getElementById('input6' + $id);

        //     if (input4 > input5) {
        //         input6.value = 'Not Available';
        //     } else {
        //         input6.value = 'Available';
        //     }

        // }

        function updateTotals() {
            let totalInput1 = 0;
            // let totalInput2 = 0;
            // let totalInput3 = 0;
            // let totalInput4 = 0;
            // let totalInput5 = 0;

            const rows = document.querySelectorAll("#myDataTable tbody tr");

            rows.forEach((row) => {
                const input1 = parseInt(row.querySelector(".input1").value) || 0;
                // const input2 = parseInt(row.querySelector(".input2").value) || 0;
                // const input3 = parseInt(row.querySelector(".input3").value) || 0;
                // const input4 = parseInt(row.querySelector(".input4").value) || 0;
                // const input5 = parseInt(row.querySelector(".input5").value) || 0;

                totalInput1 += input1;
                // totalInput2 += input2;
                // totalInput3 += input3;
                // totalInput4 += input4;
                // totalInput5 += input5;
            });

            document.querySelector("#myDataTable tfoot tr th:nth-child(6)").textContent = totalInput1;
            // document.querySelector("#myDataTable tfoot tr th:nth-child(7)").textContent = totalInput2;
            // document.querySelector("#myDataTable tfoot tr th:nth-child(11)").textContent = totalInput3;
            // document.querySelector("#myDataTable tfoot tr th:nth-child(12)").textContent = totalInput4;
            // document.querySelector("#myDataTable tfoot tr th:nth-child(13)").textContent = totalInput5;


            document.getElementById('totalInput1').value = totalInput1;
            // document.getElementById('totalInput2').value = totalInput2;
            // document.getElementById('totalInput3').value = totalInput3;
            // document.getElementById('totalInput4').value = totalInput4;
            // document.getElementById('totalInput5').value = totalInput5;

        }

        updateTotals();

        // $(document).on('input', '.input3', function() {
        //     var value = parseInt($(this).val());
        //     if (value < 0 || isNaN(value)) {
        //         $(this).val(0);
        //     }
        // });

        // $(document).on('input', '.input5', function() {
        //     var value = parseInt($(this).val());
        //     if (value < 0 || isNaN(value)) {
        //         $(this).val(0);
        //     }
        // });

        $(document).on('keyup', '.input1', function(e) {
            $id = $(this).attr('inputattr');
            updateTotals();
            // updateResult($id);
        });

        // $(document).on('keyup', '.input1, .input2, .input3, .input5', function(e) {
        //     $id = $(this).attr('inputattr');
        //     updateTotals();
        //     updateResult($id);
        // });

        // $(document).on('keyup', '.input4, .input5', function(e) {
        //     $id = $(this).attr('inputattr');
        //     checkAvailability($id);
        // });



        @if (!isset($loiEditData))
            var companies = @json($companies);
            var dept = @json($dept);
            var projects = @json($projects);
            var institutes = @json($institutes);
            var faculties = @json($faculties);
        @endif
        var gl_acc = @json($gl_acc);

        $(document).ready(function() {
            $('print').prop('disabled', true);
            @if (!isset($loiEditData))

                $('#gl_acc_code').append(
                    '<option value="" disabled selected>--------- Select ---------</option>');
            @endif



            $('#comp_code').change(function() {
                var selectedCompanyCode = $(this).val();

                const foundCompany = companies.find(item => item.company_code === selectedCompanyCode)
                const compname = foundCompany ? foundCompany.company_name : null;
                console.log(compname)
                $('#company_title').val(compname)

                $("#project_code").val('');
                $("#faculty_code").val('');
                $("#i_code").val('');
                $('#titlecomp').val();
                $('#project_title').val('');
                $('#faculty_title').val('');
                $('#institute_title').val('');
                $('#gl_title').val('');
                var companyCode = $(this).val();


                $.ajax({
                    url: "{{ route('letter-ofIndent-getDetailExpenseAccounts') }}",
                    method: "POST",
                    data: {
                        '_token': '{{ csrf_token() }}',
                        'company_code': companyCode
                        // 'group_account_code': groupAccountCode
                    },
                    success: function(data) {
                        $("#gl_acc_code").html(data.glAccounts);
                    }
                });

                if (selectedCompanyCode) {
                    $('#i_code').prop('disabled', false);

                    $('#i_code').empty();
                    var filteredinstitute = institutes.filter(function(institute) {
                        return institute.company_code === selectedCompanyCode;
                    });

                    if (filteredinstitute.length > 0) {
                        $('#i_code').append(
                            '<option value="" selected>--------- Select ---------</option>');
                        $.each(filteredinstitute, function(index, institute) {
                            $('#i_code').append('<option value="' + institute.institute_code +
                                '">' +
                                institute.institute_code +
                                '</option>');
                        });


                        $('#institute_title').prop('disabled', true);
                    } else {

                        $('#i_code').append('<option value="" disabled selected>No data found</option>');

                        $('#institute_title').prop('disabled', true);
                    }
                } else {

                    // $('#i_code').prop('disabled', true);

                    disableSelectOptions('#i_code');
                    disableSelectOptions('#project_code');
                    disableSelectOptions('#faculty_code');
                    disableSelectOptions('#gl_acc_code');
                    disableSelectOptions('.dept_listing');

                }
            })

            $('#gl_acc_code').change(function() {
                var selectedGl = $(this).val();
                const foundGl = gl_acc.find(item => item.gl_acc_code === selectedGl);
                const glname = foundGl ? foundGl.gl_acc : null;
                $('#gl_title').val(glname);

                var selectedGLAccCode = $(this).val();
                var item_for_loi = "item_for_loi";

                $.ajax({
                    type: 'POST',
                    url: "{{ route('letter-ofIndent-getItemsByGroupAccCode') }}",
                    data: {
                        '_token': '{{ csrf_token() }}',
                        'gl_acc_code': selectedGLAccCode,
                        'item_for_loi': item_for_loi,
                    },
                    dataType: 'json',
                    success: function(response) {
                        console.log(response.itemDetails);
                        $(".searchInput").html(response.item_dropdown).select2();

                        window.itemDetails = response.itemDetails;
                    },
                    error: function(xhr, status, error) {
                        console.error(error);
                        alert('Failed to retrieve item details. Please try again.');
                    }
                });
            });

            $('#searchInput').on('select2:select', function(e) {
                var selectedItem = e.params.data.text;
                var selectedDetails = window.itemDetails.find(item => item.item === selectedItem);

                if (selectedDetails) {
                    var selectedCode = selectedDetails.item;
                    var selectedMeasurementOfUnitCode = selectedDetails.measurement_of_unit_code;

                    // Display the selected item details
                    $('#itemName').val(selectedCode);
                    $('#measurementUnitCode').val(selectedMeasurementOfUnitCode);
                } else {
                    // Clear the fields if no valid selection is made
                    $('#itemName').val('');
                    $('#measurementUnitCode').val('');
                }
            });

            @if (isset($loiEditData))

                @foreach ($loiEditData->items as $key => $item)
                    $('#searchInput{{ $key }}').on('select2:select', function(e) {
                        var selectedItem = e.params.data.text;
                        var selectedDetails = window.itemDetails.find(item => item.item === selectedItem);

                        if (selectedDetails) {
                            var selectedCode = selectedDetails.item;
                            var selectedMeasurementOfUnitCode = selectedDetails.measurement_of_unit_code;

                            // Display the selected item details
                            $('#itemName{{ $key }}').val(selectedCode);
                            $('#measurementUnitCode{{ $key }}').val(
                                selectedMeasurementOfUnitCode);
                        } else {
                            // Clear the fields if no valid selection is made
                            $('#itemName{{ $key }}').val('');
                            $('#measurementUnitCode{{ $key }}').val('');
                        }
                    });
                @endforeach
            @endif


            $('.dept_listing').change(function() {
                var selectedDpt = $(this).val();
                const foundGl = dept.find(item => item.department_code === selectedDpt)
                const glname = foundGl ? foundGl.department_name : null;
                $('#department_title').val(glname);
            });

            $('#i_code').change(function() {
                var selectedinstituteCode = $(this).val();
                const foundinstitute = institutes.find(item => item.institute_code ===
                    selectedinstituteCode)
                const institutename = foundinstitute ? foundinstitute.institute_name : '';

                $('#project_title').val('');
                $('#faculty_title').val('');
                $('#institute_title').val('');
                $('#institute_title').val(institutename)

                if (selectedinstituteCode) {
                    $('#faculty_code').prop('disabled', false);

                    $('#faculty_code').empty();

                    var filteredfaculties = institutes.filter(function(faculties) {
                        return faculties.institute_code === selectedinstituteCode;
                    });

                    $('#project_code').prop('disabled', false);

                    $('#project_code').empty();

                    var filteredprojects = projects.filter(function(projects) {
                        return projects.institute_code === selectedinstituteCode;
                    });

                    if (filteredfaculties.length > 0) {
                        $('#faculty_code').append(
                            '<option value="" disabled>--------- Select ---------</option>');

                        $.each(filteredfaculties, function(index, faculties) {
                            $('#faculty_code').append('<option value="' + faculties.faculty_code +
                                '" ' + (index === 0 ? 'selected' : '') + '>' +
                                faculties.faculty_code +
                                '</option>');
                            if (index == 0) {
                                $('#faculty_title').val(filteredfaculties[0].faculty_name)
                            }
                        });

                        $('#faculty_title').prop('disabled', true);

                    } else {
                        $('#faculty_code').append(
                            '<option value="" disabled selected>No data found</option>');
                        $('#faculty_title').prop('disabled', true);
                    }
                    if (filteredprojects.length > 0) {
                        $('#project_code').append(
                            '<option value="" disabled>--------- Select ---------</option>');

                        $.each(filteredprojects, function(index, projects) {
                            $('#project_code').append('<option value="' + projects.project_code +
                                '" ' + (index === 0 ? 'selected' : '') + '>' +
                                projects.project_code +
                                '</option>');
                            if (index == 0) {
                                $('#project_title').val(filteredprojects[0].project_name)
                            }
                        });

                        $('#project_title').prop('disabled', true);

                    } else {
                        $('#project_code').append(
                            '<option value="" disabled selected>No data found</option>');
                        $('#project_title').prop('disabled', true);
                    }
                } else {

                    disableSelectOptions('#faculty_code');
                    disableSelectOptions('#project_code');
                    disableSelectOptions('.dept_listing');

                }

                var selectedOption = $(this).find(':selected');
                var instituteCode = selectedOption.val();
                if (instituteCode === 'ADMIN') {
                    handleInstituteCodeSelection(instituteCode);

                    $.ajax({
                        url: "{{ url('/letter/indent/getfacultybyinstitute') }}",
                        method: "POST",
                        data: {
                            _token: '{{ csrf_token() }}',
                            'institute_code': instituteCode
                        },
                        success: function(data) {
                            // $("#faculty_code").html(data.faculty);

                            var selectedFacultyOption = $("#faculty_code").find(':selected');
                            var selectedFacultyCode = selectedFacultyOption.val();

                            $('.dept').val('');

                            if (selectedFacultyCode !== '') {
                                $.ajax({
                                    url: "{{ url('/letter/indent/getdeptbyfaculty') }}",
                                    method: "POST",
                                    data: {
                                        _token: '{{ csrf_token() }}',
                                        'f_code': selectedFacultyCode
                                    },
                                    success: function(deptData) {
                                        $(".dept_listing").html(deptData.dept)
                                            .select2();
                                    }
                                });
                            } else {
                                $(".dept_listing").html(
                                        '<option value="">Select Department</option>')
                                    .select2();
                            }
                        }
                    });

                } else {
                    $('.dept_listing').val('');
                    $('#dpt_hading, #dpt_select, #dpt_title').hide();

                    // Show tbody department related HTML elements
                    $('thead #dpt_th, tbody #dpt_td, tfoot #dpt_tft').show();


                    $.ajax({
                        url: "{{ url('/letter/indent/getfacultybyinstitute') }}",
                        method: "POST",
                        data: {
                            _token: '{{ csrf_token() }}',
                            'institute_code': instituteCode
                        },
                        success: function(data) {
                            // $("#faculty_code").html(data.faculty);

                            var selectedFacultyOption = $("#faculty_code").find(':selected');
                            var selectedFacultyCode = selectedFacultyOption.val();

                            // $('#faculty_title').val(selectedFacultyOption.text().trim().split('-')[
                            //     0].trim()).prop('disabled', true);

                            if (selectedFacultyCode !== '') {
                                $.ajax({
                                    url: "{{ url('/letter/indent/getdeptbyfaculty') }}",
                                    method: "POST",
                                    data: {
                                        _token: '{{ csrf_token() }}',
                                        'f_code': selectedFacultyCode
                                    },

                                    success: function(deptData) {
                                        $(".dept").html(deptData.dept)
                                            .select2();

                                    }
                                });
                            } else {
                                $(".dept").html(
                                    '<option value="">Select Department</option>').select2();
                            }
                        }
                    });
                }

            });

            $('#dpt_hading, #dpt_select, #dpt_title').hide();


            function handleInstituteCodeSelection(instituteCode) {
                if (instituteCode === 'ADMIN') {
                    // Show department related HTML elements
                    $('#dpt_hading, #dpt_select, #dpt_title').show();
                    // Hide tbody department related HTML elements
                    $('thead #dpt_th, tbody #dpt_td, tfoot #dpt_tft').hide();

                }
            }

            function addNewRow() {
                count = $('.appendrowtable tbody tr').length;
                console.log(count);
                selectedGroupAccCode = $('#gl_acc_code').val();
                Faculty_Code = $("#faculty_code").val();
                var instituteCode = $('#i_code').val();
                $.ajax({
                    url: "{{ route('append-row-letter-ofIndent') }}",
                    type: "GET",
                    dataType: 'json',
                    data: {
                        'gl_acc_code': selectedGroupAccCode,
                        'f_code': Faculty_Code,
                        'count': count
                    },
                    success: function(response) {

                        var appendRow = response.append_row;
                        var randomNumber = response.randnumber;

                        $(".appendrowtable tbody").append(appendRow);
                        console.log(response.itemDetails)

                        $('#dpt_lst' + randomNumber).select2();
                        $('#searchInput' + randomNumber).select2();

                        handleInstituteCodeSelection(instituteCode);
                        $('#searchInput' + randomNumber).on('select2:select', function(e) {
                            var selectedItem = e.params.data.text;
                            var selectedDetails = response.itemDetails.find(item => item
                                .item ===
                                selectedItem);

                            if (selectedDetails) {
                                var selectedCode = selectedDetails.item;
                                var selectedMeasurementOfUnitCode = selectedDetails
                                    .measurement_of_unit_code;

                                // Display the selected item details
                                $('#itemName' + randomNumber).val(selectedCode);
                                $('#measurementUnitCode' + randomNumber).val(
                                    selectedMeasurementOfUnitCode);
                            } else {
                                // Clear the fields if no valid selection is made
                                $('#itemName' + randomNumber).val('');
                                $('#measurementUnitCode' + randomNumber).val('');
                            }
                        });

                        $('#input1' + randomNumber).siblings('.minus').click(function() {
                            decreaseValue(randomNumber);
                        });
                        $('#input1' + randomNumber).siblings('.plus').click(function() {
                            increaseValue(randomNumber);
                        });

                    },
                    error: function(xhr, status, error) {
                        console.error(xhr.responseText);
                    }
                });
            }

            $('#add_new_row').on('click', function() {

                addNewRow();

            });

            $('#SelectAllRow').change(function() {
                const checkboxes = document.querySelectorAll('.deleteRowbyCheckbox');
                checkboxes.forEach(function(checkbox) {
                    checkbox.checked = document.getElementById('SelectAllRow').checked;
                });
            });

            $('#deleteSelected').on('click', function() {
                const selectedRows = $('.deleteRowbyCheckbox:checked');
                const totalRows = $('.deleteRowbyCheckbox').length;
                const remainingRows = totalRows - selectedRows.length;


                if (remainingRows === 0) {
                    selectedRows.each(function() {
                        const row = $(this).closest('tr');
                        row.remove();
                    });

                    addNewRow();
                } else {
                    selectedRows.each(function() {
                        const row = $(this).closest('tr');
                        row.remove();
                    });
                }

                updateTotals();
            });


            // $('#myDataTable').DataTable({
            //     dom: 'r',
            //     ordering: false, // Disable sorting if needed
            // });



        });
    </script>
@endsection
