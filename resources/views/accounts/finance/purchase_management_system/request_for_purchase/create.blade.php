@extends('layout.finance_main')

{{-- @extends('layout.finance_main') --}}
@section('title', 'REQUEST FOR PURCHASE')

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


        .formbold-btn:hover {
            box-shadow: 0px 3px 8px rgba(0, 0, 0, 0.05);
        }
    </style>


    <div class="row">
        <div class="col-lg-10" style="padding-right: 0; padding-left: 0;">

            <div class="card">

                <div class="card-body">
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
                                            <li><svg class="bi flex-shrink-0 me-2" style="margin-top: -2px;" width="23px"
                                                    height="16px" role="img" aria-label="Danger:">
                                                    <use xlink:href="#exclamation-triangle-fill" />
                                                </svg>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                        </div>
                    </div>
                    <div class="tab-content">
                        <div class="form-head mb-2 text-center">
                            <div class="white-box p-1">
                                <h4>PURCHASE MANAGEMENT SYSTEM</h4>
                                <h4 class="titlecomp" id="comp_title"></h4>
                                <h4>REQUEST FOR PURCHASE</h4>
                            </div>
                        </div>
                        <form id="requestForPurchase">
                            @csrf
                            <div class="nav nav-tabs" id="nav-tab" role="tablist"
                                style="gap: 3px; display: grid !important;
                                grid-template-columns: 1fr 1fr 1fr 1fr 1fr 1fr 1fr !important;  border-block-start: 2px solid #343a40;
                                padding-top: 10px;
                                padding-bottom: 2%;">
                                <button class="btn btn-dropbox Btn" type="button" name="submit_type" id="save"
                                    value="save">Save</button>
                                {{-- <button type="submit" class="btn btn-dropbox Btn" name="submit_type"
                                    value="save_as_draft">Save as
                                    Draft</button> --}}
                                <button type="button" id="print" onclick="print_pdf({{ $rfp_no }})"
                                    class="btn btn-dropbox Btn nav-link button" disabled>Print</button>
                                <button id="view" type="button" class="btn btn-dropbox Btn ">Listing</button>
                            </div>
                            <div class="tab-pane active form_rfp" id="home7" role="tabpanel">



                                <div class="">



                                    <div class="container mb-3 justify-content-center border pt-0 py-2 rounded row-with-shadow"
                                        style="
                            /* border: 3px solid; */
                        border-inline: 9px solid #16365c !important;
                        }
                                        ">
                                        <div class="row justify-content-center align-items-center g-2">
                                            <div class="col-md-4">
                                                <div class= "form-group">

                                                    <label class="mb-0 font-weight-bold">RFP No.</label>

                                                    <div class="input-group mb-0 form-input">
                                                        <input type="text" class="form-control custom-placeholder"
                                                            placeholder="RFP No" name="rfp_no" value="{{ $rfp_no }}"
                                                            readonly id="form-input"
                                                            style="border: 2px solid #c1c1c1;height: 32px !important;">
                                                        <input type="hidden" value="{{ $rfp_id }}" id="rfp_id">
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-4">
                                                <div class= "form-group">

                                                    <label class="mb-0 font-weight-bold">Fetch Data by Created LOI.</label>

                                                    {{--                                            <div class='input-group mb-3'> --}}
                                                    <div class="input-group-append">

                                                        <select class="form-select custom-select select2 fetchloi"
                                                            id="loi"
                                                            style="border: 2px solid #c1c1c1;height: 32px !important;">
                                                            <option value="" selected>--- Select LOI ---</option>
                                                            @foreach ($loi_list as $val)
                                                                <option value="{{ $val->loi_no }}">{{ $val->loi_no }}
                                                                </option>
                                                            @endforeach
                                                        </select>

                                                        <button class="btn btn-info d-lg-block" type="button"
                                                            id="loadDataBtn">
                                                            {{--                                                        <i class="fa fa-plus-circle" style="margin-left: -2px;"></i> --}}
                                                            Load
                                                        </button>
                                                    </div>
                                                    {{--                                            </div> --}}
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
                                    <div class="container mb-3 justify-content-center border pt-0 py-2 rounded row-with-shadow"
                                        style="
                                   /* border: 3px solid; */
                                    border-inline: 9px solid #16365c !important;} ">
                                        <div class="row justify-content-center align-items-center g-2">


                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label class="mb-0 font-weight-bold">Budget Year</label>
                                                    <div class="input-group mb-0 form-input">
                                                        <input type="text" class="form-control custom-placeholder"
                                                            placeholder="Budget Year" name="budget_year" id="budgetYear"
                                                            style="border: 2px solid #c1c1c1;height: 32px !important;"
                                                            value="{{ $latestBudgetYear->financial_year }}" readonly>
                                                        <input type="hidden" id="budgetYearCode" name="budget_year"
                                                            value="{{ $latestBudgetYear->financial_year_code }}">
                                                    </div>
                                                </div>
                                            </div>




                                            <div class="col-md-4">
                                                {{-- <div class= "form-group">

                                                    <label class="mb-0 font-weight-bold">Budget Short By Rs.</label>

                                                    <div class="input-group mb-0 form-input">
                                                        <input type="text" readonly
                                                            class="form-control custom-placeholder" placeholder=""
                                                            name="budget_short_by_rs" id="result2"
                                                            style="border: 2px solid #c1c1c1;height: 32px !important;">

                                                    </div>
                                                </div> --}}
                                            </div>

                                        </div>
                                    </div>

                                    <!-- Company Code Row -->
                                    <div class="row mb-2 align-items-center border py-2 rounded row-with-shadow"
                                        style="
                        /* border: 3px solid; */
                                                    border-block: 9px solid #16365c !important;">
                                        <div class="col-md-1" style="padding-left: 10px;padding-right: 0;">
                                            <h6 class="mb-0 font-weight-bold">Company</h6>
                                        </div>
                                        <div class="col-md-3">
                                            @php
                                                $company_list = DB::select('select * from acc_companies');
                                            @endphp
                                            <select class="form-select custom-select select2 form-select2" id="comp_code"
                                                name="company_code">
                                                <option value="">--------- Select ---------</option>
                                                @foreach ($company_list as $key => $val)
                                                    <option value="{{ $val->company_code }}"
                                                        data-company-name="{{ $val->company_name }}"
                                                        @if ($r_comp_code == $val->company_code) selected @endif>
                                                        {{ $val->company_code }} ({{ $val->company_name }})
                                                    </option>
                                                @endforeach
                                            </select>

                                        </div>

                                        <div class="col-md-8"
                                            style="margin-left: -9px;padding-left: 0px; padding-bottom: 4.3px;">
                                            <input type="text" placeholder="Company Title" id="company_title"
                                                class="form-control" disabled>
                                        </div>

                                        {{-- <div class="col-sm-1">
                                            <h6 class="mb-0 font-weight-bold">Budget Status.</h6>
                                        </div>
                                        <div class="col-md-3" style="padding: 1px;" id="budgetControlDiv"
                                            style="">
                                            <div class="form-group"> 
                                            <label class="mb-0 font-weight-bold">Budget Status.</label> 
                                            <div class="input-group mb-0 form-input" style="width: 96.7%;">
                                                <input type="text" class="form-control custom-placeholder" readonly
                                                    placeholder="Budget Status" name="budget_status_by_total_cost"
                                                    id="budgetStatus" style="border: 2px solid #c1c1c1;">
                                            </div>
                                            </div> 
                                        </div>  --}}


                                        {{-- <div class="col-sm-1">
                                            <h6 class="mb-0 font-weight-bold">Expense Account</h6>
                                        </div>

                                        <div class="col-sm-3">
                                            <select class="form-select custom-select select2 form-select2" readonly
                                                id="group_acc_code" name="group_acc_id">
                                                <option value="">--------- Select ---------</option>

                                            </select>
                                        </div>


                                        <div class="col-md-8">

                                            <input type="text" placeholder="Expense Account Title" id="group_title"
                                                class="form-control" disabled>

                                        </div> --}}
                                        <div class="col-sm-1 " id="gl_hadig">
                                            <h6 class="mb-0 font-weight-bold">Expense Account</h6>
                                        </div>

                                        <div class="col-sm-3 " id="gl_acc_container">
                                            <select class="form-select custom-select select2 form-select2"
                                                id="gl_acc_code" name="gl_acc_id">
                                                <option value="">--------- Select ---------</option>

                                            </select>
                                        </div>

                                        <div class="col-md-8 " id="gl_title_container">
                                            <input type="text" placeholder="Expense Account Title" id="gl_title"
                                                class="form-control" disabled>
                                        </div>
                                    </div>

                                    <div class="table-responsive m-t-40">

                                        <table id="myDataTable"
                                            class="appendrowtable display nowrap table table-hover table-responsive table-striped table-bordered"
                                            style="width:100%">
                                            <thead style="    color: white;
                        background: #16365c;">

                                                <tr>
                                                    <th style="text-align:center;"> <input type="checkbox"
                                                            id="SelectAllRow">
                                                    </th>
                                                    <th>LOI No.</th>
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
                                                    <th>Item Specification</th>
                                                    <th>Reject Qty</th>
                                                    <th>Required Qty</th>
                                                    <th>Issue Qty</th>
                                                    <th>Total Qty</th>
                                                    {{-- <th>Qty Available in Store</th>
                                                    <th>Required Qty</th>
                                                    <th>Price of Last Item Purchased/Repaired</th>
                                                    <th>Total Cost by Last Item Purchased/Repaired</th>
                                                    <th>Budget Available</th>
                                                    <th id="budget_status_th" style="">Budget Status</th>
                                                    <th>
                                                        Verified by Store

                                                    </th> --}}

                                                    <th>Approved/Reject by Admin

                                                    </th>
                                                    <th>Reason</th>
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
                                                    {{-- <th></th> --}}
                                                    <th></th>
                                                    <th></th>
                                                    <th></th>
                                                    <th></th>
                                                    <th></th>
                                                    <th></th>
                                                    <th id="totalInput4"></th>
                                                    <th id="totalInput1"></th>
                                                    <th id="totalInput2"></th>
                                                    <th id="totalInput3"></th>
                                                    {{-- <th id="totalInput2"></th>
                                                    <th></th>
                                                    <th id="totalInput3"></th>
                                                    <th id="totalInput4"></th>
                                                    <th id="totalInput5"></th>
                                                    <th id="budget_status_tft_th" style=""></th>
                                                    <th></th> --}}
                                                    <th></th>
                                                    <th></th>
                                                </tr>
                                            </tfoot>
                                        </table>

                                        <button type="button" id="deleteSelected" class="btn btn-dribbble"><svg
                                                xmlns="http://www.w3.org/2000/svg" style="margin-right: 3px;"
                                                width="16" height="16" fill="currentColor" class="bi bi-trash"
                                                viewBox="0 0 16 16">
                                                <path
                                                    d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5Zm2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5Zm3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0V6Z" />
                                                <path
                                                    d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1v1ZM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4H4.118ZM2.5 3h11V2h-11v1Z" />
                                            </svg>Delete
                                        </button>
                                        {{-- 
                                        <button type="button" id="toggleEditModeBtn" class="btn btn-primary"><svg
                                                xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                                fill="currentColor" class="bi bi-pencil-square" viewBox="0 0 16 16">
                                                <path
                                                    d="M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z" />
                                                <path fill-rule="evenodd"
                                                    d="M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5z" />
                                            </svg> Edit</button> --}}
                                        <div class="d-none">
                                            <input type="text" name="totalInput1" id="totalInput11">
                                            <input type="text" name="totalInput2" id="totalInput22">
                                            <input type="text" name="totalInput3" id="totalInput33">
                                            <input type="text" name="totalInput4" id="totalInput44">
                                        </div>

                                        {{-- <input type="hidden" name="totalInput2" id="totalInput22">
                                        <input type="hidden" name="totalInput3" id="totalInput33">
                                        <input type="hidden" name="totalInput4" id="totalInput44">
                                        <input type="hidden" name="totalInput5" id="totalInput55"> --}}
                                    </div>

                        </form>

                    </div>

                </div>
                <div class="card show_table" style="display: none">
                    <div class="card-body">
                        <h4 class="card-title"></h4>
                        <h6 class="card-subtitle"></h6>
                        <div class="table-responsive  scrollitm-t-40">
                            <table id="example23"
                                class="display nowrap text-center table table-hover table-striped table-bordered"
                                cellspacing="0" width="100%">

                                <thead>
                                    <tr>
                                        <th>S No.</th>
                                        <th>Rfp No.</th>
                                        {{-- <th>Posting Date</th> --}}
                                        <th>Budget Year</th>
                                        {{-- <th>Budget Status by Total Cost</th>
                                        <th>Budget Short by Rs.</th> --}}
                                        <th>Company</th>
                                        <th>Expense Account</th>
                                        <th>Total of Total Qty</th>
                                        {{-- <th>Total of Qty Available in Store</th>
                                        <th>Total of Price of Last Item Purchased</th>
                                        <th>Total of Total Cost by Last Item Purchased</th>
                                        <th>Total of Budget Available</th> --}}
                                    </tr>
                                </thead>
                                <tbody>

                                    @foreach ($rfpDataList as $key => $item)
                                        <tr>
                                            <td>
                                                <a href="/requestforpurchase/pdf/{{ $item->rfp_no }}">
                                                    <i style="color: #3a825f;" class="fas fa-print mr-4"></i>
                                                </a>{{ $loop->iteration }}
                                            </td>
                                            <td>{{ $item->rfp_no }}</td>
                                            {{-- <td>{{ $item->date ? \Carbon\Carbon::parse($item->date)->format('d-m-Y'): '' }}</td> --}}
                                            <td>{{ $item->year_name }}</td>
                                            {{-- <td>{{ $item->budget_status_by_total_cost }}</td>
                                            <td>{{ $item->budget_short_by_rs }}</td> --}}
                                            <td>{{ $item->company_code }} -({{ $item->company_name }})</td>
                                            {{-- <td>{{ $item->group_acc_id }} -({{ $item->budget_name }})</td> --}}
                                            <td>
                                                {{ $item->gl_acc_id }}
                                                {{ $item->gl_acc_id ? '- (' . $item->gl_name . ')' : 'null' }}
                                            </td>
                                            <td>{{ $item->total_of_total_qty }}</td>
                                            {{-- <td>{{ $item->total_of_qty_available_in_store }}</td>
                                            <td>{{ $item->total_of_price_of_last_item_purchased }}</td>
                                            <td>{{ $item->total_of_total_cost_by_last_item_purchased }}</td>
                                            <td>{{ $item->total_of_budget_available }}</td> --}}
                                        </tr>
                                    @endforeach

                                </tbody>
                                <tfoot style="color: white;background: #333f4f;">
                                    <tr>
                                        <th></th>
                                        <th></th>
                                        {{-- <th></th> --}}
                                        <th></th>
                                        <th></th>
                                        <th></th>
                                        <th></th>
                                        {{-- <th></th>
                                        <th></th>
                                        <th></th>
                                        <th></th>
                                        <th></th>
                                        <th></th> --}}
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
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
    </div>



    {{-- MODAL --}}
    <div class="modal fade dataModal extra-large-modal" id="modal-xl" tabindex="-1" role="dialog"
        aria-labelledby="modalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl" style="max-width: 1200px;" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <b>
                        <h4 class="modal-title" style="font-weight: 600;font-size: 21px;">LOI No :<span
                                id="modalLoiNo"></span> Details......</h4>
                    </b>
                    <button type="button" class="close" id="closeModalBtn" data-dismiss="modal" aria-label="Close">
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
                                    <tr>
                                        <th>LOI No.</th>
                                        <th>Project Name</th>
                                        <th>Faculty Name</th>
                                        <th>Institute Name</th>
                                        <th>Department Name</th>
                                        <th>Description</th>
                                        <th>Title Of Item</th>
                                        <th>Code Of Item</th>
                                        <th>Measurement of Unit</th>
                                        <th>Fixed Assets Tag No</th>
                                        <th>Brand</th>
                                        <th>Item Specification</th>
                                        <th>Total Qty</th>
                                        <th>Qty Available in Store</th>
                                        <th>Required Qty</th>
                                        <th>Price of Last Item Purchased/Repaired</th>
                                        <th>Total Cost by Last Item Purchased/Repaired</th>
                                        <th>Budget Available</th>
                                        <th>Budget Status</th>
                                        <th>Verified by Store</th>
                                        <th>Approved/Reject by Admin</th>
                                        <th>Reasons rejection</th>
                                    </tr>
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
@endsection


@section('script')

    {{-- <script src="{{ asset('assets/node_modules/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js') }}"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.flash.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.print.min.js"></script> --}}
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- Include select2 CSS and JS files -->
    {{--    <link href="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/css/select2.min.css" rel="stylesheet" /> --}}
    <script src="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/js/select2.min.js"></script>

    {{--
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.4.0/jspdf.umd.min.js"></script> --}}


    {{-- <script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/1.8.3/jquery.min.js"></script> --}}
    {{-- <scripttype="text/javascript"src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.22/pdfmake.min.js"></script> --}}
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/0.4.1/html2canvas.min.js">
    </script>


    <script type="text/javascript">
        $("#export_pdf").click(function() {
            html2canvas($('#loiDetailsTable')[0]).then(function(canvas) {
                var imgData = canvas.toDataURL('image/png');
                var imgWidth = 210; // A4 width in mm
                var pageHeight = 297; // A4 height in mm
                var imgHeight = canvas.height * imgWidth / canvas.width;
                var heightLeft = imgHeight;
                var doc = new pdfMake.createPdf({
                    pageSize: 'A4',
                    pageOrientation: 'landscape',
                    content: [{
                        image: imgData,
                        width: imgWidth,
                        height: imgHeight
                    }]
                });
                doc.download("table_data.pdf");
            });
        });

        $("#save").click(function() {
            $('#saved_as').val('active');
            var formData = new FormData($("#requestForPurchase")[0]);
            var url =
                "{{ route('request-purchase') }}"; // the script where you handle the form input.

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
                        $('#save').prop('disabled', true);
                        $('#print').prop('disabled', false);
                        $('.submitted').prop('disabled', true);
                    }
                }
            });

            return false; // avoid to execute the actual submit of the form.
        });

        function print_pdf(rfp_id) {
            // var rfp_id = $('#rfp_id').val();

            if (!rfp_id) {
                console.error("LOI ID is missing.");
                Swal.fire('Error', 'LOI ID is missing.', 'error');
                return;
            }

            var url = '/requestforpurchase/pdf/' + rfp_id;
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
                    link.download = 'request_for_purchase.pdf';

                    document.body.appendChild(link);
                    link.click();
                    document.body.removeChild(link);

                    Swal.fire('Success', 'Request for Purchase Downloaded', 'success');
                },
                error: function(xhr, status, error) {
                    // console.error("Request failed. Status:", status, "Error:", error);
                    Swal.fire('Error', 'An error occurred while generating the PDF.', 'error');
                }
            });
        }
    </script>



    <script>
        $(document).ready(function() {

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
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var today = new Date().toISOString().split('T')[0];
            document.getElementById('datePicker').value = today;
        });
        $(document).ready(function() {

            $('#closeModalBtn').click(function() {
                $('#modal-xl').modal('hide');
            });

            function fetchData() {
                $.ajax({
                    url: '/get-request-for-purchase-data',
                    type: 'GET',
                    success: function(response) {
                        var titleData = response.titleData;
                        console.log(titleData);

                        if (titleData && titleData.length > 0) {
                            titleData.forEach(function(data) {
                                var cardHtml = `
                        <div class="card">
                            <h4 class="card-title" style="text-align: center; padding: 4px; margin-bottom: 4px; font-size: larger; margin-top: 4px; font-weight: 700;">
                                LOI No: ${data.loi_no}
                            </h4>
                            <div class="card-body" style="border-top: 1px solid #9a9a9a; padding: 5px 8px 11px 8px;">
                                <h5 style="color: #0074c7; margin-bottom: 4px;" class="card-title">Institute Name: </h5>
                                <h6 class="card-title" style="margin-bottom: 0px;">${data.institute_name}</h6>
                                <div style="text-align: center;">
                                    <span type="button" style="padding: 1px 12px 1px 12px;" class="btn btn-primary view-details-btn" data-loi="${data.loi_no}">View</span>
                                </div>
                            </div>
                        </div>
                    `;
                                $('#cardContainer').append(cardHtml);
                            });
                        } else {
                            console.log("No data found.");
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error(xhr.status + ': ' + xhr.statusText);
                        console.error('Error:', error);
                        alert('Error fetching document. Please try again later.');
                    }
                });
            }


            function fetchDetailsForLOINo(loiNo) {
                $.ajax({
                    url: '/get-details-for-loi-no',
                    type: 'post',
                    data: {
                        '_token': '{{ csrf_token() }}',
                        loi_no: loiNo
                    },
                    success: function(response) {
                        var loiDetails = response.loiDetails;
                        var tbody = $('#loiDetailsTable tbody');
                        tbody.empty();

                        loiDetails.forEach(function(item) {
                            var verificationStatus = item.verification_by_store == 1 ?
                                'Verified' : 'Unverified';
                            var row = $('<tr>');

                            row.append(
                                $('<td>').text(item.loi_no || 'null'),
                                $('<td>').text(item.project_name || 'null'),
                                $('<td>').text(item.faculty_name || 'null'),
                                $('<td>').text(item.institute_name || 'null'),
                                $('<td>').text(item.department_name || 'null'),
                                $('<td>').text(item.description || 'null'),
                                $('<td>').text(item.item || 'null'),
                                $('<td>').text(item.item_code || 'null'),
                                $('<td>').text(item.measurement_name || 'null'),
                                $('<td>').text(item.fixed_assets_tag_no || 'null'),
                                $('<td>').text(item.brand || 'null'),
                                $('<td>').text(item.item_specification || 'null'),
                                $('<td>').text(item.total_qty || 'null'),
                                $('<td>').text(item.qty_available_in_store || 'null'),
                                $('<td>').text(item.required_qty || 'null'),
                                $('<td>').text(item.price_of_last_item_purchased || 'null'),
                                $('<td>').text(item.total_cost_by_last_item_purchased ||
                                    'null'),
                                $('<td>').text(item.budget_available || 'null'),
                                $('<td>').text(item.budget_status_by_item || 'null'),
                                $('<td>').text(verificationStatus),
                                $('<td>').text(item.approval_status_name || 'null'),
                                $('<td>').text(item.reject_reason || 'null')
                            );

                            tbody.append(row);
                        });

                        $('#modal-xl').modal('show');
                    },
                    error: function(xhr, status, error) {
                        console.error(xhr.status + ': ' + xhr.statusText);
                        console.error('Error:', error);
                        alert('Error fetching data. Please try again later.');
                    }
                });
            }

            fetchData();

            $(document).on('click', '.view-details-btn', function() {
                var loiNo = $(this).data('loi');
                $('#modalLoiNo').text(loiNo);
                fetchDetailsForLOINo(loiNo);
            });
        });
    </script>


    <script>
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $(document).ready(function() {


            $("#view").click(function() {
                if ($('#view').text() === 'Form') {
                    $('.show_table').hide();
                    $('.form_rfp').show();
                    $('#view').text('Listing');
                    $('#comp_title').text('');
                } else {
                    $('.form_rfp').hide();
                    $('.show_table').show();
                    $('#view').text('Form');
                    $('#comp_title').text('HAMDARD UNIVERSITY');
                }
            });


            function selectAll(action) {
                const selectElements = document.querySelectorAll('.aprovl_code');
                selectElements.forEach((select) => {
                    if (action === 'approve') {
                        select.value = 'APPD';
                    } else if (action === 'reject') {
                        select.value = 'REJT';
                    }
                });
            }

            $(document).on('input', '.input2,.input4', function() {
                var $row = $(this).closest('tr');
                validateInput2($row);
                calculateTotal();
            });

            function validateInput2(row) {
                var input1Value = parseFloat(row.find('.input1').val()) || 0;
                var input2Value = parseFloat(row.find('.input2').val()) || 0;
                var input3Value = parseFloat(row.find('.input4').val()) || 0;

                if (input2Value > input1Value) {
                    input2Value = input1Value;
                } else if (input2Value < 0) {
                    input2Value = 0;
                }
                row.find('.input2').val(input2Value);

                if (input3Value > (input1Value - input2Value)) {
                    input3Value = (input1Value - input2Value);
                } else if (input3Value < 0) {
                    input3Value = 0;
                }
                row.find('.input4').val(input3Value);

                var totalPriceForInput2 = input1Value - input2Value - input3Value;
                row.find('.input3').val(totalPriceForInput2);
            }

            function calculateTotal() {
                var total_qty_reject = 0;
                var total_qty_received = 0;
                var total_qty_issue = 0;
                var total_of_total_purchased_qty = 0;

                $('.input1').each(function() {
                    total_qty_received += parseFloat($(this).val()) || 0;
                });
                $('.input2').each(function() {
                    total_qty_issue += parseFloat($(this).val()) || 0;
                });
                $('.input3').each(function() {
                    total_of_total_purchased_qty += parseFloat($(this).val()) || 0;
                });

                $('.input4').each(function() {
                    total_qty_reject += parseFloat($(this).val()) || 0;
                });

                $('#totalInput1').text(total_qty_received);
                $('#totalInput11').val(total_qty_received);

                $('#totalInput2').text(total_qty_issue);
                $('#totalInput22').val(total_qty_issue);

                $('#totalInput3').text(total_of_total_purchased_qty);
                $('#totalInput33').val(total_of_total_purchased_qty);

                $('#totalInput4').text(total_qty_reject);
                $('#totalInput44').val(total_qty_reject);
            }

            var isfirst = 1;
            List = [];


            function loadData() {
                var loiNo = $('#loi').val();
                var count = $('.appendrowtable tbody tr').length - 1;

                $.ajax({
                    url: "{{ route('fetchDataByLoiNo') }}",
                    type: 'POST',
                    dataType: 'JSON',
                    data: {
                        'count': count,
                        isfirst: isfirst,
                        loi_no: loiNo
                    },
                    success: function(data) {
                        isfirst = 0
                        $('.appendrowtable tbody').append(data.append_row);

                        $('#comp_code').empty();
                        $('#comp_code').append('<option value="" disabled>Select</option>');

                        var selectedCompanyCode = data.letter_of_indent.company_code;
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
                        var selectedGlId = data.letter_of_indent.gl_acc_id;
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
                            $('#loi').empty().append(
                                '<option value="" selected>--- Select Loi No ---</option>');

                            $.each(data.lst.list, function(index, item) {
                                $('#loi').append('<option value="' + item.loi_no + '">' + item
                                    .loi_no + '</option>');
                            });
                        } else if (data.lst.isfirst == 0) {
                            var grnNo = $('#loi').val();


                            $('#loi option').each(function() {
                                if ($(this).val() === grnNo) {
                                    $(this).remove();
                                }
                            });

                            $('#loi').val("");
                        }


                        $('.appendrowtable tbody tr').each(function(index, row) {

                            var $selectProject = $('#proj_lst' + loiNo + index);
                            $selectProject.select2();
                            var projectId = data.letter_of_indent.products[index]
                                .project_id;

                            var $selectFaculty = $('#fac_lst' + loiNo + index);
                            $selectFaculty.select2();
                            var facultyId = data.letter_of_indent.products[index]
                                .faculty_id;


                            var $selectInstitute = $('#inst_lst' + loiNo + index);
                            $selectInstitute.select2();
                            var instituteId = data.letter_of_indent.products[index]
                                .institute_id;


                            var $selectDepartment = $('#dpt_lst' + loiNo + index);
                            $selectDepartment.select2();
                            var departmentId = data.letter_of_indent.products[index]
                                .department_id;
                            console.log(departmentId);


                            var $selectItem = $('#searchInput' + loiNo + index);
                            $selectItem.select2();
                            var itemId = data.letter_of_indent.products[index].item_code;
                            if (itemId) {
                                $selectItem.val(itemId).trigger('change');
                            }


                            // $(row).find('.project_listing').attr('id', 'proj_lst' + loiNo + index)
                            //     .removeClass('project_listing').addClass('project_lst');
                            // $(row).find('.i_listing').attr('id', 'inst_lst' + loiNo + index)
                            //     .removeClass('i_listing').addClass('inst_lst');
                            // $(row).find('.faculty_listing').attr('id', 'fac_lst' + loiNo + index)
                            //     .removeClass('faculty_listing').addClass('fac_lst');
                            // $(row).find('.dept_listing').attr('id', 'dpt_lst' + loiNo + index)
                            //     .removeClass('dept_listing').addClass('dpt_lst');

                            // $(row).find('.item_input').attr('id', 'searchInput' + loiNo + index)
                            //     .removeClass('item_input').addClass('searchInput');

                            // // Initialize Select2 for each select element
                            // // $('#group_acc_code_lst' + count).select2();
                            // $('#proj_lst' + loiNo + index).select2();
                            // $('#inst_lst' + loiNo + index).select2();
                            // $('#fac_lst' + loiNo + index).select2();
                            // $('#dpt_lst' + loiNo + index).select2();
                            // $('#searchInput' + loiNo + index).select2();


                            window.itemDetails = data.itemDetails;

                            $('#searchInput' + loiNo + index).on('select2:select', function(
                                e) {
                                var selectedItem = e.params.data.text;
                                var selectedDetails = window.itemDetails.find(
                                    item => item.item ===
                                    selectedItem);

                                if (selectedDetails) {
                                    var selectedCode = selectedDetails.item_code;
                                    var selectedName = selectedDetails.item;
                                    var selectedMeasurementOfUnitCode =
                                        selectedDetails
                                        .measurement_of_unit_code;

                                    $('#itemCode' + loiNo + index).val(selectedCode);
                                    $('#itemName' + loiNo + index).val(selectedName);
                                    $('#measurementUnitCode' + loiNo + index).val(
                                        selectedMeasurementOfUnitCode);
                                } else {

                                    $('#itemCode' + loiNo + index).val('');
                                    $('#itemName' + loiNo + index).val('');
                                    $('#measurementUnitCode' + loiNo + index).val('');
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




            $('#loadDataBtn').on('click', function() {
                loadData();
            });

            function updateDisabledInput(selectedOption, inputFieldId) {
                var selectedText = selectedOption.text().trim();
                var companyName = selectedText.substring(selectedText.indexOf("(") + 1, selectedText.lastIndexOf(
                    ")"));
                $(inputFieldId).val(companyName).prop('disabled', true);
            }

            $('#SelectAllRow').change(function() {
                $('.deleteRowbyCheckbox').prop('checked', $(this).prop('checked'));
            });

            $('#deleteSelected').on('click', function() {
                const selectedRows = $('.deleteRowbyCheckbox:checked');

                selectedRows.closest('tr').remove();

                $('#SelectAllRow').prop('checked', false);

            });

            $('#myDataTable').DataTable({
                dom: 'r',
                ordering: false, // Disable sorting if needed
            });

            $('#searchInput').on('keyup', function() {
                var selectedItem = $(this).val().trim();
                if (selectedItem === '') {
                    $('#measurementUnitCode').val('');
                }

            });

            $('#project_code').change(function() {

                var p_code = $(this).val();

                $.ajax({
                    url: "{{ url('/letter/indent/getinstitutebyproject') }}",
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

                var f_code = $(this).val();

                $.ajax({
                    url: "{{ url('/letter/indent/getdeptbyfaculty') }}",
                    method: "POST",
                    data: {
                        'f_code': f_code
                    },
                    success: function(data) {
                        $("#dept_code").html(data.dept);
                    }
                });

            });

            $('#i_code').change(function() {
                var selectedOption = $(this).find(':selected');
                var instituteCode = selectedOption.val();

                $.ajax({
                    url: "{{ url('/letter/indent/getfacultybyinstitute') }}",
                    method: "POST",
                    data: {
                        'institute_code': instituteCode
                    },
                    success: function(data) {
                        $("#faculty_code").html(data.faculty);

                        var selectedFacultyOption = $("#faculty_code").find(':selected');
                        var selectedFacultyCode = selectedFacultyOption.val();

                        $('#faculty_title').val(selectedFacultyOption.text().trim().split('-')[
                            0].trim()).prop('disabled', true);

                        if (selectedFacultyCode !== '') {
                            $.ajax({
                                url: "{{ url('/letter/indent/getdeptbyfaculty') }}",
                                method: "POST",
                                data: {
                                    _token: '{{ csrf_token() }}',
                                    'f_code': selectedFacultyCode
                                },
                                success: function(deptData) {
                                    $(".dept_listing").html(deptData.dept);

                                }
                            });
                        } else {
                            $("#dept_code").html('<option value="">Select Department</option>');
                        }
                    }
                });
            });

        });
    </script>

@endsection