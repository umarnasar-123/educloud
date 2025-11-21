@extends('layout.finance_main')

{{-- @extends('layout.finance_main') --}}
@section('title', 'REQUEST FOR QUOTATION')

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

        .odd {
            display: none !important;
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

        ::-webkit-scrollbar {
            width: 15px;
        }

        ::-webkit-scrollbar-track {
            box-shadow: inset 0 0 5px grey;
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

        .formbold-btn:hover {
            box-shadow: 0px 3px 8px rgba(0, 0, 0, 0.05);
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

    <div class="row">
        <div class="col-lg-10" style="padding-right: 0; padding-left: 0;">
            <div class="card">

                <div class="card-body">
                    <div class="tab-content">
                        <div class="tab-pane active" id="home7" role="tabpanel">

                            <div class="form-head mb-2 text-center">
                                <div class="white-box p-1">
                                    <h4>PURCHASE MANAGEMENT SYSTEM</h4>
                                    <h4 class="titlecomp" id="titlecomp"></h4>
                                    <h4>@yield('title')</h4>
                                </div>
                            </div>
                            @php
                                $value = DB::table('request_for_quotation')
                                    ->select(DB::raw('MAX(TO_NUMBER(rfq_no)) as rfq_no'))
                                    ->value('rfq_no');
                                if (!isset($value)) {
                                    $value = 1;
                                } else {
                                    $value = $value + 1;
                                }
                            @endphp
                            <div class="">
                                {{-- <form method="POST" id="" action="{{ route('rfq.submit') }}"> --}}
                                <form id="request_for_quotation">
                                    @csrf

                                    <div class="nav nav-tabs" id="nav-tab" role="tablist"
                                        style="gap: 3px; display: grid !important; grid-template-columns: 1fr 1fr 1fr 1fr 1fr 1fr 1fr !important;  border-block-start: 2px solid #343a40; padding-top: 10px; padding-bottom: 2%;">
                                        <button class="btn btn-dropbox Btn" type="button" id="create_form">Create
                                            New</button>
                                        <button class="btn btn-dropbox Btn" type="submit" name="submit_type" id="save"
                                            value="save">Save</button>
                                        {{-- <button type="submit" class="btn btn-dropbox Btn" name="submit_type"
                                            value="save_as_draft">Save as
                                            Draft</button> --}}
                                        <button type="button" id="print" onclick="print_pdf({{ $value }})"
                                            class="btn btn-dropbox Btn nav-link button" disabled>Print</button>
                                        <button type="button" id="view"
                                            class="btn btn-dropbox Btn nav-link button">Listing</button>

                                    </div>

                                    <div class="container mb-3 justify-content-center border pt-0 py-2 rounded row-with-shadow"
                                        style="border-inline: 9px solid #16365c !important;">
                                        <div class="row justify-content-center align-items-center g-2">
                                            <div class="col-md-4">
                                                <div class= "form-group">

                                                    <label class="mb-0 font-weight-bold">RFQ No.</label>

                                                    <div class="input-group mb-0 form-input">
                                                        <input type="text" class="form-control custom-placeholder"
                                                            placeholder="Auto generated ID" id="rfq_no" name="rfq_no"
                                                            readonly
                                                            style="border: 2px solid #c1c1c1;height: 32px !important;"
                                                            value="">
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-4">
                                                <div class= "form-group">

                                                    <label class="mb-0 font-weight-bold">Fetch Data by Created RFP.</label>

                                                    <div class="input-group-append">

                                                        <select class="form-select custom-select submitted select2 fetchloi"
                                                            id="rfp"
                                                            style="border: 2px solid #c1c1c1;height: 32px !important;">
                                                            <option value="" selected>--- Select RFP No ---</option>
                                                            @foreach ($rfp as $val)
                                                                <option value="{{ $val }}">{{ $val }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                        <button class="btn btn-info d-lg-block ml-2" type="button"
                                                            id="loadDataBtn">
                                                            Load
                                                        </button>

                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label class="mb-0 font-weight-bold">Date :</label>
                                                    <div class="input-group mb-0 form-input">
                                                        <input type="date" name="date" id="datePicker"
                                                            placeholder="Date" class="form-control"
                                                            style="height: 32px !important;" readonly>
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

                                        <div class="col-md-1" style="padding-left: 10px;padding-right: 0;">
                                            <h6 class="mb-0 font-weight-bold">Company</h6>
                                        </div>

                                        <div class="col-md-3 mr-1">

                                            @php
                                                $company_list = DB::select('select * from acc_companies');
                                            @endphp

                                            <select class="form-select custom-select select2 form-select2 submitted"
                                                id="comp_code" name="company_code">
                                                <option value="">----- Select Company -----</option>
                                                @foreach ($company_list as $key => $val)
                                                    <option value="{{ $val->company_code }}"
                                                        data-company-name="{{ $val->company_name }}"
                                                        @if ($r_comp_code == $val->company_code) selected @endif>
                                                        {{ $val->company_code }} ({{ $val->company_name }})
                                                    </option>
                                                @endforeach
                                            </select>

                                        </div>

                                        <div class="col-md-5"
                                            style="margin-left: -9px;padding-left: 0px; padding-bottom: 4.3px;">
                                            <input type="text" placeholder="Company Title" id="company_title"
                                                class="form-control" disabled>
                                        </div>

                                        <div class="col-sm-1">
                                            <h6 class="mb-0 font-weight-bold">Status.</h6>
                                        </div>

                                        <div class="col-md-2" style="padding: 1px;" id="budgetControlDiv">
                                            <div class="input-group mb-0 form-input" style="width: 96.7%;">
                                                <input type="text" class="form-control custom-placeholder" readonly
                                                    placeholder="Budget Status" name="budget_status_by_total_cost"
                                                    id="budgetStatus" style="border: 2px solid #c1c1c1;">
                                            </div>
                                        </div>

                                        <div class="col-sm-1 d-none">
                                            <h6 class="mb-0 font-weight-bold">GL</h6>
                                        </div>

                                        <div class="col-sm-3 mr-1 d-none">
                                            <select class="form-select custom-select select2 form-select2 submitted"
                                                readonly id="group_acc_code" name="group_acc_id">
                                                <option value="">--------- Select GL ---------</option>
                                            </select>
                                        </div>

                                        <div class="col-md-8 d-none">
                                            <input type="text" placeholder="GL Account Title" id="group_title"
                                                class="form-control" disabled>
                                        </div>

                                        <div class="col-sm-1 " id="gl_hadig">
                                            <h6 class="mb-0 font-weight-bold"> Expense Account</h6>
                                        </div>

                                        <div class="col-sm-3" id="gl_acc_container">
                                            <select class="form-select custom-select select2 form-select2 submitted"
                                                id="gl_acc_code" name="gl_acc_id">
                                                <option value="" disabled>--------- Select ---------</option>

                                            </select>
                                        </div>

                                        <div class="col-md-8 " id="gl_title_container">
                                            <input type="text" placeholder=" GL Account Title" id="gl_title"
                                                class="form-control" disabled>
                                        </div>

                                    </div>

                                    <div class="table-responsive m-t-40">

                                        <table id="myDataTable"
                                            class="appendrowtable display nowrap table table-hover table-responsive table-striped table-bordered"
                                            style="width:100%">
                                            <thead style="color: white;background: #16365c;">

                                                <tr>
                                                    <th style="text-align:center;"> <input type="checkbox"
                                                            id="SelectAllRow">
                                                    </th>
                                                    <th>RFP No.</th>
                                                    <th>Project</th>
                                                    <th>Faculty</th>
                                                    <th>institute</th>
                                                    <th>Department</th>
                                                    <th>Description</th>
                                                    <th>Title Of Item</th>
                                                    <th>Code Of Item</th>
                                                    <th>Measurement of Unit</th>
                                                    {{-- <th>Fixed Assets Tag No</th> --}}
                                                    <th>Brand</th>
                                                    <th>Total Qty</th>

                                                    <th>Item Specification</th>
                                                    {{-- <th>Total Qty</th>
                                            <th>Qty Available in Store</th> --}}
                                                    {{-- <th>Price of Last Item Purchased/Repaired</th>
                                            <th>Total Cost by Last Item Purchased/Repaired</th>
                                            <th>Budget Available</th>
                                            <th id="budget_status_th" style="">Budget Status</th>
                                            <th class="checkbox-th">
                                                Verified by Store

                                            </th>

                                            <th>Approved/Reject by Admin

                                            </th>
                                            <th>Reasons in case of rejection and in case of approval when budget is not
                                                available
                                            </th> --}}
                                                </tr>
                                            </thead>
                                            <tbody>

                                            </tbody>
                                            <tfoot style="color: white;background: #333f4f;">
                                                <tr>
                                                    <th>Total</th>
                                                    <th></th>
                                                    <th></th>
                                                    <th></th>
                                                    <th></th>
                                                    <th></th>
                                                    <th></th>
                                                    <th></th>
                                                    <th></th>
                                                    <th></th>
                                                    <th></th>
                                                    {{-- <th id="totalInput1"></th> --}}
                                                    <th id="totalInput11"></th>
                                                    <th></th>
                                                    {{-- <th id="totalInput3"></th>
                                            <th id="totalInput4"></th>
                                            <th id="totalInput5"></th>
                                            <th id="budget_status_tft_th" style=""></th>
                                            <th></th>
                                            <th></th>
                                            <th></th> --}}
                                                </tr>
                                            </tfoot>
                                        </table>

                                        <button type="button" id="deleteSelected"
                                            class="submitted btn btn-dribbble"><svg xmlns="http://www.w3.org/2000/svg"
                                                style="margin-right: 3px;" width="16" height="16"
                                                fill="currentColor" class="bi bi-trash" viewBox="0 0 16 16">
                                                <path
                                                    d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5Zm2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5Zm3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0V6Z" />
                                                <path
                                                    d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1v1ZM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4H4.118ZM2.5 3h11V2h-11v1Z" />
                                            </svg>Delete
                                        </button>

                                        {{-- <button type="button" id="toggleEditModeBtn" class="btn btn-primary"><svg
                                                xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                                fill="currentColor" class="bi bi-pencil-square" viewBox="0 0 16 16">
                                                <path
                                                    d="M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z" />
                                                <path fill-rule="evenodd"
                                                    d="M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5z" />
                                            </svg> Edit</button> --}}
                                        <div class="d-none">

                                            <input type="text" name="totalInput1" id="totalInput1">
                                        </div>
                                    </div>

                                </form>

                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-2" style="padding-right: 0;">

            <div class="p-3" style="background: #333f4f;color: white;">
                <h4 class="text-center title font-weight-bold">Documents Attached:</h4>
            </div>
            <div id="cardContainer"></div>
        </div>

        {{-- MODAL --}}
        <div class="modal fade dataModal extra-large-modal" id="modal-xl" tabindex="-1" role="dialog"
            aria-labelledby="modalLabel" aria-hidden="true">
            <div class="modal-dialog modal-xl" style="max-width: 1200px;" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <b>
                            <h4 class="modal-title" style="font-weight: 600;font-size: 21px;"><span
                                    id="modalLoiNo"></span></h4>
                        </b>
                        <button type="button" class="close" id="closeModalBtn" data-dismiss="modal"
                            aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body modal-dialog-scrollable" style="background: #dee2e6;">
                        <div class="container-fluid">
                            <button id="myButtonControlID" class="btn btn-primary">Export Excel</button>
                            {{--                            <button id="export_pdf">Exportar PDF</button> --}}
                            <div class="table-responsive" id="divTableDataHolder">
                                <table id="loiDetailsTable"
                                    class="display nowrap table table-hover table-responsive table-striped table-bordered">
                                    <thead>
                                        {{-- dynamic data    --}}
                                    </thead>
                                    <tbody>
                                        {{-- dynamic data    --}}
                                    </tbody>
                                </table>

                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">

                    </div>
                </div>
            </div>
        </div>
        <!-- /.modal -->

    </div>

@endsection


@section('script')

    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/js/select2.min.js"></script>
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/0.4.1/html2canvas.min.js">
    </script>


    <script>
        $("#save").click(function() {
            // alert(1);
            $('#saved_as').val('active');
            var formData = new FormData($("#request_for_quotation")[0]);
            var url =
                "{{ route('rfq.submit') }}"; // the script where you handle the form input.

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
                        $('#rfq_no').val(data.id)
                        $('#save').prop('disabled', true);
                        $('#print').prop('disabled', false);
                        $('.submitted').prop('disabled', true);
                    }
                }
            });

            return false;
        });

        function print_pdf(rfq_no) {

            var url = '/request/for/quotation/pdf/' + rfq_no;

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
                    swal.fire('Request For Quotation Downloaded',
                        data.message, "success");
                    var blob = new Blob([data], {
                        type: 'application/pdf'
                    });
                    var link = document.createElement('a');
                    link.href = window.URL.createObjectURL(blob);
                    link.download = 'rfq.pdf';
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
            window.location.href = "{{ route('rfp') }}";
        });

        $('#view').click(function() {
            window.location.href = "{{ route('rfp.list') }}";
        });

        document.addEventListener('DOMContentLoaded', function() {
            var today = new Date().toISOString().split('T')[0];
            document.getElementById('datePicker').value = today;
        });

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });


        $(document).ready(function() {

            $('#closeModalBtn').click(function() {
                $('#modal-xl').modal('hide');
            });


            $("#myButtonControlID").click(function(e) {
                // Add CSS styles to the HTML table to display gridlines
                $('div[id$=divTableDataHolder] table').css('border-collapse', 'collapse');
                $('div[id$=divTableDataHolder] th, div[id$=divTableDataHolder] td').css('border',
                    '1px solid #000');

                // Open the HTML content in a new Excel window
                var tableHtml = $('div[id$=divTableDataHolder]').html();
                var excelData = 'data:application/vnd.ms-excel,' + encodeURIComponent(tableHtml);
                window.open(excelData);

                e.preventDefault();
            });


            async function fetchData() {
                const rfp = $('#rfp').val();
                try {
                    const response = await fetch('/get-request-for-quotation-data', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({
                            rfp: rfp
                        })
                    });

                    if (!response.ok) {
                        throw new Error(`${response.status}: ${response.statusText}`);
                    }

                    const data = await response.json();
                    const rfq = data.rfq;

                    if (rfq && rfq.length > 0) {
                        rfq.forEach(item => {
                            let loiListHtml = '';

                            item.items.forEach(loiItem => {
                                loiListHtml += `
                        <div style="text-align: center; margin-bottom: 5px;">
                            <button type="button" style="padding: 1px 12px 1px 12px;" class="btn btn-primary view-details-btn" data-loi="${loiItem.loi_no}">
                                View LOI No: ${loiItem.loi_no}
                            </button>
                        </div>`;
                            });

                            const cardHtml = `
                    <div class="card">
                        <button type="button" style="padding: 1px 12px 1px 12px;" class="btn btn-info view-rfp-details-btn" data-rfp="${item.rfp_no}">
                            View RFP No: ${item.rfp_no}
                        </button>
                        ${loiListHtml}
                    </div>`;

                            $('#cardContainer').append(cardHtml);
                        });
                    } else {
                        console.log("No data found.");
                    }
                } catch (error) {
                    console.error('Error:', error);
                }
            }

            async function fetchDetailsForLOINo(loiNo) {
                try {
                    const response = await fetch('{{ route('get-details-for-rfq') }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({
                            loi_no: loiNo
                        })
                    });

                    if (!response.ok) {
                        throw new Error(`${response.status}: ${response.statusText}`);
                    }

                    const data = await response.json();
                    const loiDetails = data.loiDetails;
                    const table = $('#loiDetailsTable');
                    const thead = table.find('thead');
                    const tbody = table.find('tbody');

                    $('.modal-title').text('LOI No: ' + loiNo + ' Details......');

                    thead.html(`<tr>
            <th>LOI No.</th>
            <th>Budget Year</th>
            <th>Project Name</th>
            <th>Faculty Name</th>
            <th>Institute Name</th>
            <th>Department Name</th>
            <th>Description</th>
            <th>Title Of Item</th>
            <th>Code Of Item</th>
            <th>Measurement of Unit</th>
            <th>Brand</th>
            <th>Item Specification</th>
            <th>Required Qty</th>
            <th>Total Qty</th>
            <th>Approved/Reject by Admin</th>
            <th>Reasons rejection</th>
        </tr>`);

                    tbody.empty();

                    if (loiDetails && loiDetails.length > 0) {
                        loiDetails.forEach(function(parentItem) {
                            if (parentItem.items && parentItem.items.length > 0) {
                                parentItem.items.forEach(function(childItem) {
                                    const row = $('<tr>');

                                    row.append(
                                        $('<td>').text(parentItem.loi_no || 'null'),
                                        $('<td>').text(parentItem.year_name || 'null'),
                                        $('<td>').text(parentItem.project_name || 'null'),
                                        $('<td>').text(parentItem.faculty_name || 'null'),
                                        $('<td>').text(parentItem.institute_name || 'null'),
                                        $('<td>').text(childItem.department_name || 'null'),
                                        $('<td>').text(parentItem.description || 'null'),
                                        $('<td>').text(childItem.item || 'null'),
                                        $('<td>').text(childItem.item_code || 'null'),
                                        $('<td>').text(childItem.measurement_of_unit_code ||
                                            'null'),
                                        $('<td>').text(childItem.brand || 'null'),
                                        $('<td>').text(childItem.item_specification ||
                                            'null'),
                                        $('<td>').text(childItem.required_qty || 'null'),
                                        $('<td>').text(childItem.total_qty || 'null'),
                                        $('<td>').text(parentItem.admin_approval || 'null'),
                                        $('<td>').text(childItem.reject_reason || 'null')
                                    );

                                    tbody.append(row);
                                });
                            } else {
                                alert("Error: No child items found for LOI No. " + parentItem.loi_no);
                            }
                        });
                    } else {
                        alert("Error: No LOI details found for LOI No. " + loiNo);
                    }

                    $('#modal-xl').modal('show');
                } catch (error) {
                    console.error('Error:', error);
                    alert('Error fetching data. Please try again later.');
                }
            }

            async function fetchDetailsForRFPNo(rfpNo) {
                try {
                    const response = await fetch('{{ route('get-details-for-rfq') }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({
                            rfp_no: rfpNo
                        })
                    });

                    if (!response.ok) {
                        throw new Error(`${response.status}: ${response.statusText}`);
                    }

                    const data = await response.json();
                    const rfpDetails = data.rfpDetails;
                    const table = $('#loiDetailsTable');
                    const thead = table.find('thead');
                    const tbody = table.find('tbody');

                    $('.modal-title').text('RFP No: ' + rfpNo + ' Details......');

                    thead.html(`<tr>
            <th>RFP No.</th>
            <th>LOI No.</th>
            <th>Budget Year</th>
            <th>Project Name</th>
            <th>Faculty Name</th>
            <th>Institute Name</th>
            <th>Department Name</th>
            <th>Description</th>
            <th>Title Of Item</th>
            <th>Code Of Item</th>
            <th>Measurement of Unit</th>
            <th>Brand</th>
            <th>Item Specification</th>
            <th>Total Qty</th>
            <th>Approved/Reject by Admin</th>
            <th>Reasons rejection</th>
        </tr>`);

                    tbody.empty();

                    if (rfpDetails && rfpDetails.length > 0) {
                        rfpDetails.forEach(function(parentItem) {
                            if (parentItem.items && parentItem.items.length > 0) {
                                parentItem.items.forEach(function(childItem) {
                                    const row = $('<tr>');

                                    row.append(
                                        $('<td>').text(parentItem.rfp_no || 'null'),
                                        $('<td>').text(childItem.loi_no || 'null'),
                                        $('<td>').text(parentItem.year_name || 'null'),
                                        $('<td>').text(childItem.project_name || 'null'),
                                        $('<td>').text(childItem.faculty_name || 'null'),
                                        $('<td>').text(childItem.institute_name || 'null'),
                                        $('<td>').text(childItem.department_name || 'null'),
                                        $('<td>').text(childItem.description || 'null'),
                                        $('<td>').text(childItem.item_name || 'null'),
                                        $('<td>').text(childItem.item_code || 'null'),
                                        $('<td>').text(childItem.measurement_of_unit_code ||
                                            'null'),
                                        $('<td>').text(childItem.brand || 'null'),
                                        $('<td>').text(childItem.item_specification ||
                                            'null'),
                                        $('<td>').text(childItem.total_qty || 'null'),
                                        $('<td>').text(childItem.approval_status || 'null'),
                                        $('<td>').text(childItem.reject_reason || 'null')
                                    );

                                    tbody.append(row);
                                });
                            } else {
                                alert("Error: No child items found for RFP No. " + parentItem.rfp_no);
                            }
                        });
                    } else {
                        alert("Error: No RFP details found for RFP No. " + rfpNo);
                    }

                    $('#modal-xl').modal('show');
                } catch (error) {
                    console.error('Error:', error);
                    alert('Error fetching data. Please try again later.');
                }
            }

            $(document).on('click', '.view-details-btn', function() {
                const loiNo = $(this).data('loi');
                fetchDetailsForLOINo(loiNo);
            });

            $(document).on('click', '.view-rfp-details-btn', function() {
                const rfpNo = $(this).data('rfp');
                fetchDetailsForRFPNo(rfpNo);
            });

            var previousData = {
                company_code: null,
                gl_acc_id: null
            };

            var isfirst = 1;
            List = [];

            function loadData() {
                $('#loadDataBtn').prop('disabled',true)

                var rfpNo = $('#rfp').val();
                // alert(rfpNo);
                count = $('.appendrowtable tbody tr').length - 1;
                $.ajax({
                    url: "{{ route('fetchDataByRFPNo') }}",
                    type: 'POST',
                    dataType: 'JSON',
                    data: {
                        'count': count,
                        isfirst: isfirst,
                        rfpNo: rfpNo
                    },
                    beforeSend: function() {
                        $('.loader').show();
                        $('#loadDataBtn').prop('disabled',true)

                    },

                    complete: function() {
                        $('.loader').hide();
                        $('#loadDataBtn').prop('disabled',false)

                    },
                    
                    success: function(data) {
                        isfirst = 0;

                        $('.appendrowtable tbody').append(data.append_row);
                        fetchData();
                        $('#loadDataBtn').prop('disabled',false)
                        $('#comp_code').empty();
                        $('#comp_code').append('<option value="" disabled>Select</option>');

                        var selectedCompanyCode = data.request_for_purchase.company_code;
                        var selectedCompanyName = '';

                        data.company_codes.forEach(function(item) {
                            if (item.company_code === selectedCompanyCode) {
                                selectedCompanyName = item.company_name;
                                $('#comp_code').append('<option value="' + item.company_code +
                                    '" selected>' + item.company_code + '</option>');
                            }
                        });

                        $('#company_title, #titlecomp').val(selectedCompanyName).text(
                            selectedCompanyName);


                        $('#gl_acc_code').empty();
                        $('#gl_acc_code').append('<option value="" disabled>Select</option>');
                        var selectedGlId = data.request_for_purchase.gl_acc_id;
                        var selectedGlName = '';

                        data.gl_list.forEach(function(item) {
                            if (item.gl_acc_code === selectedGlId) {
                                selectedGlName = item.gl_acc;
                                $('#gl_acc_code').append('<option value="' + item.gl_acc_code +
                                    '" selected>' + item.gl_acc_code + '</option>');
                            }
                        });

                        $('#gl_title').val(selectedGlName);

                        if (data.lst.isfirst == 1) {
                            $('#rfp').empty().append(
                                '<option value="" selected>--- Select RFP No ---</option>');

                            $.each(data.lst.list, function(index, item) {
                                $('#rfp').append('<option value="' + item.rfp_no + '">' + item
                                    .rfp_no + '</option>');
                            });
                        } else if (data.lst.isfirst == 0) {
                            var rfpNo = $('#rfp').val();
                            $('#rfp option').each(function() {
                                if ($(this).val() === rfpNo) {
                                    $(this).remove();
                                }
                            });

                            $('#rfp').val("");
                        }
                        var rfpNo = data.rfp_no;

                        $('.appendrowtable tbody tr').each(function(index) {
                            var $selectProject = $('#proj_lst' + rfpNo + index);
                            $selectProject.select2();
                            var projectId = data.request_for_purchase.products[index]
                                .project_id;

                            var $selectFaculty = $('#fac_lst' + rfpNo + index);
                            $selectFaculty.select2();
                            var facultyId = data.request_for_purchase.products[index]
                                .faculty_id;

                            var $selectInstitute = $('#inst_lst' + rfpNo + index);
                            $selectInstitute.select2();
                            var instituteId = data.request_for_purchase.products[index]
                                .institute_id;

                            var $selectDepartment = $('#dpt_lst' + rfpNo + index);
                            $selectDepartment.select2();
                            var departmentId = data.request_for_purchase.products[index]
                                .department_id;

                            var $selectItem = $('#searchInput' + rfpNo + index);
                            $selectItem.select2();
                            var itemId = data.request_for_purchase.products[index].item_code;
                            if (itemId) {
                                $selectItem.val(itemId).trigger('change');
                            }

                            window.itemDetails = data.itemDetails;

                            $('#searchInput' + rfpNo + index).on('select2:select', function(e) {
                                var selectedItem = e.params.data.text;
                                var selectedDetails = window.itemDetails.find(
                                    item => item.item ===
                                    selectedItem);

                                if (selectedDetails) {
                                    var selectedCode = selectedDetails.item_code;
                                    var selectedName = selectedDetails.item;
                                    var selectedMeasurementOfUnitCode = selectedDetails
                                        .measurement_of_unit_code;

                                    $('#itemCode' + rfpNo + index).val(selectedCode);
                                    $('#itemName' + rfpNo + index).val(selectedName);
                                    $('#measurementUnitCode' + rfpNo + index).val(
                                        selectedMeasurementOfUnitCode);
                                } else {
                                    $('#itemCode' + rfpNo + index).val('');
                                    $('#itemName' + rfpNo + index).val('');
                                    $('#measurementUnitCode' + rfpNo + index).val('');
                                }
                            });
                            calculateTotal();
                        });

                    },
                    error: function(xhr, status, error) {
                        console.error(error);
                    }
                });
            }

            // Function to recalculate total quantity
            function calculateTotal() {
                var total = 0;
                $('.totalInput11').each(function() {
                    total += parseFloat($(this).val()) || 0;
                });
                $('#totalInput11,#totalInput1').text(total).val(total);
            }


            $('#loadDataBtn').on('click', function() {
                loadData();
            });

            $('#SelectAllRow').change(function() {
                $('.deleteRowbyCheckbox').prop('checked', $(this).prop('checked'));
            });

            $('#deleteSelected').on('click', function() {
                const selectedRows = $('.deleteRowbyCheckbox:checked');
                selectedRows.closest('tr').remove();
                $('#SelectAllRow').prop('checked', false);

                calculateTotal();
            });

            $('#myDataTable').DataTable({
                dom: 'r',
                ordering: false,
            });


        });
    </script>

@endsection
