@extends('layout.finance_main')

{{-- @extends('layout.finance_main') --}}
@section('title', 'REQUEST FOR QUOTATION By Vendor')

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

        /* .odd {
                    display: none !important;
                } */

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
        <div class="col-lg-12" style="padding-right: 0; padding-left: 0;">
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


                            {{--                <div class="card-body"> --}}
                            {{--                    <div class="p-3"> --}}
                            {{--                        <h1 class="text-center title" style="font-weight: 700;">PURCHASE MANAGEMENT SYSTEM</h1> --}}
                            {{--                        <h2 class="text-center titlecomp font-weight-bold" id="titlecomp"></h2> --}}
                            {{--                        <h3 class="text-center title font-weight-bold">@yield('title')</h3> --}}
                            {{--                    </div> --}}

                            {{-- container --}}
                            @php
                                $vendor = DB::table('request_for_quotation_by_vendor')
                                    // ->orderBy('rfqv_no', 'desc')
                                    ->get();
                            @endphp
                            @php
                                $rpfv = DB::table('request_for_quotation_by_vendor')
                                    ->select(DB::raw('MAX(TO_NUMBER(rfqv_no)) as rfqv_no'))
                                    ->value('rfqv_no');
                                $rpfv = $rpfv + 1;
                                //   dd( $rpfv);
                            @endphp
                            <div class="">
                                <div class="nav nav-tabs" id="nav-tab" role="tablist"
                                    style="gap: 3px; display: grid !important; grid-template-columns: 1fr 1fr 1fr 1fr 1fr 1fr 1fr !important;  border-block-start: 2px solid #343a40; padding-top: 10px; padding-bottom: 2%;">
                                    <a href="{{ route('rfq.vendor') }}" type="button" class="btn btn-dropbox Btn"
                                        value="save_as_draft">Create
                                        New</a>
                                    <button class="btn btn-dropbox Btn" type="button" id="save" name="submit_type"
                                        value="save">Save</button>
                                    <button class="btn btn-dropbox Btn" id="print" type="button" value="print"
                                        onclick="print_pdf({{ $rpfv }})" disabled>print</button>
                                    <button class="btn btn-dropbox Btn" id="view" type="button"
                                        value="view">Listing</button>


                                </div>
                                <div class="show_table" style="display: none">
                                    <table id="table1" style="width:100%;">
                                        <thead style="color: white; background: #16365c; ">
                                            <tr>
                                                <th align="center"
                                                    style="width: 10%;    text-align: center;font-size: 15px;">
                                                    SNO.</th>
                                                <th align="center"
                                                    style="width: 20%;    text-align: center;font-size: 15px;">
                                                    RFQV No</th>
                                                <th align="center"
                                                    style="width: 20%;    text-align: center;font-size: 15px;">
                                                    RFQ No</th>
                                                <th align="center"
                                                    style="width: 27%;    text-align: center;font-size: 15px;">
                                                    Company</th>
                                                <th align="center"
                                                    style="width: 27%;    text-align: center;font-size: 15px;">
                                                    Vendor Name</th>
                                                <th align="center"
                                                    style="width: 27%;    text-align: center;font-size: 15px;">
                                                    Total Amount</th>
                                                    <th align="center"
                                                    style="width: 27%;    text-align: center;font-size: 15px;">
                                                    Action</th>

                                            </tr>
                                        </thead>

                                        <tbody id="head_table">
                                            @foreach ($vendor as $key => $item)
                                                <tr id="row_{{ $item->rfqv_no }}_{{$item->rfq_no}}">
                                                    <td>
                                                        <a target="_blank" href="/vendor/quotation/print/{{ $item->id }}">
                                                            <i style="color: #3a825f;" class="fas fa-print mr-4"></i>
                                                        </a>{{ $key + 1 }}
                                                    </td>
                                                    <td>{{ $item->rfqv_no }}</td>
                                                    <td>{{ $item->rfq_no }}</td>
                                                    <td>{{ $item->company_code }}</td>
                                                    @php
                                                        $vendor_name = DB::table('acc_vendor_profile')
                                                            ->where('id', $item->vendor_id)
                                                            ->pluck('vendor_company_name')
                                                            ->first();
                                                    @endphp
                                                    <td>{{ $vendor_name }}</td>
                                                    <td>{{ $item->total_amount }}</td>
                                                    <td>
                                                        <button onclick="delete_rfq({{ $item->rfqv_no }}, {{ $item->rfq_no }})">
                                                            <i style="color: red" class="fa fa-trash" aria-hidden="true">Delete</i>
                                                        </button>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                        


                                    </table>
                                </div>
                                <form method="POST" id="vendor" action="">
                                    @csrf




                                    <div class="container mb-3 justify-content-center border pt-0 py-2 rounded row-with-shadow"
                                        style="border-inline: 9px solid #16365c !important;">
                                        <div class="row justify-content-center align-items-center g-2">
                                            <div class="col-md-4">
                                                <div class= "form-group">
                                                    @php
                                                        $rpfv = DB::table('request_for_quotation_by_vendor')
                                                            ->select(DB::raw('MAX(TO_NUMBER(rfqv_no)) as rfqv_no'))
                                                            ->value('rfqv_no');
                                                        $rpfv = $rpfv + 1;
                                                        //   dd( $rpfv);
                                                    @endphp
                                                    <label class="mb-0 font-weight-bold">RFQV No.</label>

                                                    <div class="input-group mb-0 form-input">
                                                        <input type="text" class="form-control custom-placeholder"
                                                            placeholder="RFQV No" name="rfqv_no"
                                                            value="{{ $rpfv }}" readonly id="form-input"
                                                            style="border: 2px solid #c1c1c1;height: 32px !important;">

                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-4">
                                                <div class= "form-group">

                                                    <label class="mb-0 font-weight-bold">Fetch RFQ</label>

                                                    <div class="input-group-append">

                                                        <select class="form-select custom-select select2 fetchloi"
                                                            id="rfq_no" name="rfq_no"
                                                            style="border: 2px solid #c1c1c1;height: 32px !important;">
                                                            <option value="" selected>--- Select RFQ ---</option>
                                                            @foreach ($rfq as $val)
                                                                <option value="{{ $val->rfq_no }}">{{ $val->rfq_no }}
                                                                </option>
                                                            @endforeach
                                                        </select>

                                                        <button class="btn btn-info d-lg-block ml-2" type="button"
                                                            id="load">Load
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
                                                            style="height: 32px !important;"
                                                            value="@php
echo date('Y-m-d'); @endphp">
                                                        <div class="input-group-append">
                                                            <span class="input-group-text" id="calendar-icon"><i
                                                                    class="fas fa-calendar"></i></span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>

                                    </div>
                                    {{-- <div class="container mb-3 justify-content-center border pt-0 py-2 rounded row-with-shadow"
                                        style="border-inline: 9px solid #16365c !important;} ">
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
                                                <div class= "form-group">

                                                    <label class="mb-0 font-weight-bold">Budget Short By Rs.</label>

                                                    <div class="input-group mb-0 form-input">
                                                        <input type="text" readonly
                                                            class="form-control custom-placeholder" placeholder=""
                                                            name="budget_short_by_rs" id="result2"
                                                            style="border: 2px solid #c1c1c1;height: 32px !important;">

                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                    </div> --}}

                                    <!-- Company Code Row -->
                                    <div class="row mb-2 align-items-center border py-2 rounded row-with-shadow"
                                        style="border-block: 9px solid #16365c !important;">
                                        <div class="col-md-1" style="padding-left: 10px;padding-right: 0;">
                                            <h6 class="mb-0 font-weight-bold">Company</h6>
                                        </div>
                                        <div class="col-md-3">
                                            @php
                                                $company_list = DB::select('select * from acc_companies');
                                            @endphp
                                            <select class="form-select custom-select select2 form-select2"
                                                id="check_assign_company" name="check_assign_company">
                                                <option value="">--------- Select ---------</option>

                                            </select>

                                        </div>

                                        <div class="col-md-4"
                                            style="margin-left: -9px;padding-left: 0px; padding-bottom: 4.3px;">
                                            <input type="text" placeholder="Company Title" id="company_title"
                                                class="form-control" disabled>
                                        </div>

                                        <div class="col-sm-1">
                                            <h6 class="mb-0 font-weight-bold">Payment Terms</h6>
                                        </div>
                                        <div class="col-md-3" style="padding: 1px;" id="budgetControlDiv">
                                            <div class="input-group mb-0 form-input" style="width: 96.7%;">
                                                <input type="text" class="form-control custom-placeholder" 
                                                    placeholder="Payment Terms" name="p_terms"
                                                    id="p_terms" style="border: 2px solid #c1c1c1;">
                                            </div>
                                        </div>

                                        <div class="col-sm-1">
                                            <h6 class="mb-0 font-weight-bold">GL Account</h6>
                                        </div>

                                        <div class="col-sm-3">
                                            <select class="form-select custom-select select2 form-select2" readonly
                                                id="check_assign_gl" name="check_assign_gl">
                                                <option value="">--------- Select ---------</option>

                                            </select>
                                        </div>

                                        <div class="col-md-4">
                                            <input type="text" placeholder="GL Account Title" id="gl_title"
                                                class="form-control" disabled>
                                        </div>
                                        @php
                                            $acc_vendor = DB::table('acc_vendor_profile')->get();
                                        @endphp
                                        <div class="col-sm-1">
                                            <h6 class="mb-0 font-weight-bold">Title of Vendor</h6>
                                        </div>

                                        <div class="col-sm-3">
                                            <select class="form-select custom-select select2 form-select2"
                                                id="check_assign_vendor" name="check_assign_vendor" required>
                                                <option value="">--------- Select ---------</option>
                                                @foreach ($acc_vendor as $item)
                                                    <option value="{{ $item->id }}">{{ $item->vendor_company_name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="col-sm-1">
                                            <h6 class="mb-0 font-weight-bold">Document by Vendor</h6>
                                        </div>
                                        <div class="col-sm-3">
                                            <input type="file" name="file" id="">
                                        </div>
                                    </div>

                                    <div class="table-responsive m-t-40">


                                        <table id="myDataTable1"
                                            class="appendrowtable display nowrap table table-hover table-responsive table-striped table-bordered"
                                            style="width:100%">
                                            <thead style="color: white;background: #16365c;">

                                                <tr>

                                                    <th>S No.</th>

                                                    <th>Item Title</th>
                                                    <th>Brand</th>
                                                    <th>Measurement Unit</th>
                                                    <th>Required Qty</th>
                                                    <th>Before Tax Qty Price</th>
                                                    <th>Before Tax Total Purchase Price</th>
                                                    <th>SST (%)</th>
                                                    <th>After Tax Qty Price</th>
                                                    <th>After Tax Total Purchase Price</th>
                                                    <th>Item Specification</th>
                                                    <th>Delivery Location</th>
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
                                                    <th id="totalInput2">0</th>

                                                    <th></th>

                                                    <th></th>
                                                    <th id="totalInput3">0</th>
                                                    <th></th>

                                                    


                                                    <th></th>
                                                </tr>
                                            </tfoot>

                                        </table>
                                        <table>
                                           
                                            <tfoot style="color: white;background: #333f4f;">

                                                <th colspan="4"></th>
                                                <th colspan="2">Total Purchase Price including all Tax</th>
                                                <th><input type="text" id="total_amount_vendor1"
                                                        name="total_amount_vendor1" class="expened-text" readonly></th>
                                                <th></th>
                                                <th></th>
                                            </tfoot>
                                            <tfoot style="color: white;background: #333f4f;">

                                                <th colspan="5"></th>
                                                <th>special discount</th>
                                                <th><input type="number" id="special_discount" name="special_discount"
                                                        onchange="calculate()" class="expened-text" value="0"></th>
                                                <th></th>
                                                <th></th>
                                            </tfoot>
                                            <tfoot style="color: white;background: #333f4f;">

                                                <th colspan="4"></th>
                                                <th colspan="2">Total Purchase Price</th>
                                                <th><input type="text" id="total_amount_vendor"
                                                        name="total_amount_vendor" class="expened-text" readonly></th>
                                                <th></th>
                                                <th></th>
                                            </tfoot>
                                        </table>
                                    </div>

                                </form>

                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>




    </div>
    <script>
        function getTotal(selected = 0, index) {
            if (selected) {
                var selectedValue = selected.value;
                var rowIndex = selected.name.match(/\d+/)[0];
            } else {
                rowIndex = index
            }

            qty = $(`[name="items[${rowIndex}][required_qty]"]`).val()

            budget = $(`[name="items[${rowIndex}][before_unit_price]"]`).val()
            sst = $(`[name="items[${rowIndex}][sst]"]`).val()


            if (qty && budget && sst == 0) {
                total = parseFloat(qty) * parseFloat(budget)
                $(`[name="items[${rowIndex}][unit_price]"]`).val(parseFloat(budget).toFixed(2))

                $(`[name="items[${rowIndex}][before_total_price]"]`).val(total.toFixed(2))
                $(`[name="items[${rowIndex}][total_price]"]`).val(total.toFixed(2))

                calculateTotalBudget()
            } else if (qty && budget && sst) {
                total = parseFloat(qty) * parseFloat(budget)
                unit =  ((sst * parseFloat(budget))/100 ) + parseFloat(budget)
                after_total = unit * parseFloat(qty)
                $(`[name="items[${rowIndex}][unit_price]"]`).val(unit.toFixed(2))

                $(`[name="items[${rowIndex}][before_total_price]"]`).val(total.toFixed(2))
                $(`[name="items[${rowIndex}][total_price]"]`).val(after_total.toFixed(2))
                calculateTotalBudget()

            }
        }

        function calculateTotalBudget() {
            var totalBudget = 0;
            var totalBudget1 = 0;


            // Iterate through each row in the table body
            $('#myDataTable1 tbody tr').each(function() {
                // Get the quantity and per quantity budget values for the current row
                // var quantity = parseFloat($(this).find('input[name^="items["][name$="[total_qty]"]').val()) || 0;
                var Budget = parseFloat($(this).find('input[name^="items["][name$="[total_price]"]')
                    .val()) || 0;

                // Calculate the row's total budget and add it to the overall total
                var rowTotal = Budget;
                totalBudget += rowTotal;
            });
            $('#myDataTable1 tbody tr').each(function() {
                // Get the quantity and per quantity budget values for the current row
                // var quantity = parseFloat($(this).find('input[name^="items["][name$="[total_qty]"]').val()) || 0;
                var Budget = parseFloat($(this).find('input[name^="items["][name$="[before_total_price]"]')
                    .val()) || 0;

                // Calculate the row's total budget and add it to the overall total
                var rowTotal = Budget;
                totalBudget1 += rowTotal;
            });

            console.log(totalBudget, "total");
            // Update the total budget in the table footer
            // $('#totalInput1').text(totalBudget.toFixed(2));
            $('#totalInput2').html(totalBudget1.toFixed(2));
            $('#totalInput3').html(totalBudget.toFixed(2));
            $('#total_amount').val(totalBudget.toFixed(2))
            calculate()
        }

        function calculate() {
            total = parseFloat($('#totalInput2').html());
            total1 = parseFloat($('#totalInput3').html());

            discount = $('#special_discount').val();

            $('#total_amount_vendor').val(total - discount)
            var tax = total1 - total
            $('#total_amount_vendor1').val((total - discount) + tax)


        }
        function delete_rfq(id,rfq)
                    // alert('hi')
                {

                    $.ajax({
                        type: "GET",
                    
                        url: "{{ url('vendor/quotation/delete') }}/" + id + "/" + rfq,

                        beforeSend: function() {
                            $('.loader').show();
                        },
                        complete: function() {
                            $('.loader').hide();
                        }, // serializes the form's elements.
                        success: function(data) {
                            console.log(data)
                            if (!data.status) {
                            
                                swal.fire('error',
                                    data.msg, "error");
                            }
                            if (data.status) {

                                swal.fire('Operation Successful',
                                    data.msg, "success");
                                    $("#row_" + id+"_"+rfq).remove();
                                // $('.submitted').prop('disabled', true);

                            }
                        }
                    });

              
            }
        function print_pdf(value) {

            // var rfq_no = $('#rfq_no').val();


            var url = '/vendor/quotation/print/' + value;

            console.log(url)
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
                    swal.fire('vendor quotation Downloaded',
                        data.message, "success");
                    var blob = new Blob([data], {
                        type: 'application/pdf'
                    });
                    var link = document.createElement('a');
                    link.href = window.URL.createObjectURL(blob);
                    link.download = 'rfqv.pdf';
                    // Append the link to the document body and trigger the click event to initiate download
                    document.body.appendChild(link);
                    link.click();
                    // Remove the link from the document body
                    document.body.removeChild(link);
                    console.log(data)
                }
            })
        }
    </script>
@endsection
@section('script')
    <script src="{{ asset('assets/node_modules/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js') }}"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.flash.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/vfs_fonts.js"></script>

    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- start - This is for export functionality only -->
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.flash.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.print.min.js"></script>
    <script src="https://cdn.datatables.net/searchbuilder/1.6.0/js/dataTables.searchBuilder.min.js"></script>
    <script src="https://cdn.datatables.net/datetime/1.5.1/js/dataTables.dateTime.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.colVis.min.js"></script>
    <script>
        $(document).ready(function() {

            // $('#table123456789').DataTable({
            //     // responsive: true,
            //     dom: 'Bfrtip',
            //     // buttons: [
            //     //     'copy', 'csv', 'excel', 'pdf', 'print'
            //     // ]
            // });
            // let table = new DataTable('#table1');

            $('#table1').DataTable({
                ordering: true,
                dom: 'QBlfrtip',
                buttons: [{
                    extend: 'colvis',
                    collectionLayout: 'dt-button-collection fixed columns',
                    collectionTitle: 'Column visibility control'
                }],

                language: {
                    searchBuilder: {
                        title: {
                            0: 'Filter',
                            _: 'Filter (%d)'
                        }
                    },
                    // dom: 'Bfrtip',
                },
                columnDefs: [{
                    // searchBuilderTitle: 'Job',
                    // targets: [1]
                }],

                initComplete: function() {
                    let myArray = ["SNO", "RFQV NO", "RFQ NO", "COMPANY CODE", 'VENDOR',
                        "TOTAL AMOUNT","Action"
                    ];
                    let lastIndex = -1;
                    this.api().columns().every(function(index) {
                        if (index === 0 || myArray[index] == 'Action') {
                            return;
                        }

                        function removeBrTags(inputText) {
                            return inputText.replace(/<br>/g, '');
                        }
                        let column = this;
                        let select = $('<select class="select2"><option value="">' + myArray[
                                index] + '</option></select>')
                            .appendTo($(column.header()).empty())
                            .on('change', function() {
                                let val = $.fn.dataTable.util.escapeRegex(
                                    $(this).val()
                                );
                                var cleanedText = removeBrTags(val);
                                column
                                    .search(cleanedText ? '^' + cleanedText + '$' : '',
                                        true, false)
                                    .draw();
                            });
                        $('.select2').select2({
                            width: '100%'
                        });
                        column.data().unique().sort().each(function(d, j) {
                            select.append('<option value="' + d + '">' + d +
                                '</option>')
                        });
                    });
                }
            });
               
            // $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass('btn btn-primary mr-1')
            $("#save").click(function() {
                // alert('hi')
                var formData = new FormData($("#vendor")[0]);
                var url =
                    "{{ route('rfqv.submit') }}"; // the script where you handle the form input.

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
                        console.log(data)
                        if (!data.status) {
                            if (Array.isArray(data.message)) {
                                var string = data.message.join('\n');

                            } else {
                                var string = data.message
                            }
                            swal.fire('error',
                                data.message, "error");
                        }
                        if (data.status) {

                            swal.fire('Operation Successful',
                                data.message, "success");
                            $('#save').prop('disabled', true);
                            $('#print').prop('disabled', false);
                            // $('.submitted').prop('disabled', true);

                        }
                    }
                });

                return false; // avoid to execute the actual submit of the form.
            });

            $("#view").click(function() {
                if ($('#view').html() == 'Form') {
                    $('.show_table').hide()
                    $('#vendor').show()
                    $('#view').text('Listing')
                } else {
                    $('#vendor').hide()

                    $('.show_table').show()
                    $('#view').text('Form')
                }
            })
            var companies = @json($companies);
            // console.log(companies)
            var glaccounts = @json($glaccounts);
            var rowIndex = 1
            var current_project = '';





            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            //submiting the form from ajax

            // $("#save").click(function() {

            //     var formData = new FormData($("#store_requisition")[0]);
            //     var url = "{{ route('item-issuance-store') }}";

            //     $.ajax({
            //         type: "POST",
            //         enctype: 'multipart/form-data',
            //         url: url,
            //         data: formData,
            //         processData: false,
            //         contentType: false,

            //         beforeSend: function() {
            //             $('.loader').show();
            //         },

            //         complete: function() {
            //             $('.loader').hide();
            //         },

            //         success: function(data) {
            //             if (!data.status) {
            //                 if (Array.isArray(data.message)) {
            //                     var string = data.message.join('\n');

            //                 } else {
            //                     var string = data.message
            //                 }
            //                 swal.fire('error',
            //                     string, "error");
            //             }
            //             if (data.status) {

            //                 swal.fire('Operation Successful',
            //                     data.message, "success");
            //                 $('#save').prop('disabled', true);
            //                 $('#print').prop('disabled', false);
            //                 $('.locked').prop('disabled', true);
            //                 $('#save').prop('disabled', true)
            //                 $('#print').prop('disabled', false)
            //             }
            //         }
            //     });

            //     return false;
            // });


            $('#load').on('click', function() {
                // alert(1);
                rfq_no = $('#rfq_no').val();
                if (rfq_no != "" || rfq_no != null) {
                    rowIndex = 0

                    $.ajax({
                        type: 'POST',
                        url: '/request/quotation/detail',
                        data: {
                            rfq_no: rfq_no
                        },
                        success: function(data) {
                            if (data.status == false) {
                                swal.fire('error',
                                    data.message, "error");
                            }
                            newRow = ''
                            console.log(data)
                            if (data.data.items) {

                                console.log(companies)

                                //companies fetch
                                $.each(companies, function(index, company) {

                                    $('#check_assign_company').append(
                                        '<option value="' + company
                                        .company_code + '" ' + (data.data
                                            .company_code == company
                                            .company_code ? 'selected' : '') +
                                        '>' +
                                        company.company_name +
                                        '</option>');
                                    if (data.data.company_code == company
                                        .company_code) {

                                        var filtered = companies.filter(
                                            function(company) {
                                                return company.company_code ===
                                                    data.data.company_code;
                                            });

                                        $('#company_title').val(filtered[0]
                                            .company_name)
                                    }

                                });
                                $('#check_assign_company').prop('disabled', false)

                                $.each(glaccounts, function(index, gl) {
                                    $('#check_assign_gl').append(
                                        '<option value="' + gl
                                        .gl_acc_code + '" ' + (data.data
                                            .gl_acc_code == gl
                                            .gl_acc_code ? 'selected' : '') +
                                        '>' +
                                        gl.gl_acc +
                                        '</option>');
                                    if (data.data.gl_acc_code == gl
                                        .gl_acc_code) {

                                        var filtered = glaccounts.filter(
                                            function(gl) {
                                                return gl.gl_acc_code ===
                                                    data.data.gl_acc_code;
                                            });
                                        $('#gl_title').val(filtered[0]
                                            .gl_acc)
                                    }

                                });
                                $('#check_assign_gl').prop('disabled', false)


                                $('#myDataTable1 tbody').empty()
                                $.each(data.items, function(index, item) {


                                    newRow += ` <tr>`

                                    newRow +=
                                        `<td> <input type="text" name="items[${rowIndex}][department_id]" value="${rowIndex + 1}" readonly class="expened-text">`
                                    newRow += ` </td>
                                        <input type="hidden" name="items[${rowIndex}][items_code]" readonly 
                                            value="${item.item_code}" class="expened-text">`
                                    newRow += ` <td>  <input type="text" name="items[${rowIndex}][title_of_item]" value="${item.item_name}"  readonly class="expened-text">
    `
                                    newRow += ` </td><td> <input type="text" name="items[${rowIndex}][brand]" 
                                     class="expened-text">`
                                    newRow += ` </td><td> <input type="text" name="items[${rowIndex}][measurement_of_unit]" readonly
                                    value="${item.unit}"  class="expened-text">`

                                    newRow += `</td> <td align="center">
                <div class="quantity">
               
                    <input type="number" onchange="getTotal(this)" minlength="0" class="input-box input1"value="${item.quantity}"
                        name="items[${rowIndex}][required_qty]" inputattr="0" readonly
                        min="1" max="1000" >
                    
</div>
</td>`
                                    newRow += ` <td> <input type="number" name="items[${rowIndex}][before_unit_price]" required onchange="getTotal(this)"
                                     class="expened-text" required></td>`

                                    newRow += ` <td> <input type="number" name="items[${rowIndex}][before_total_price]"   readonly
                                     class="expened-text"></td>`
                                    newRow += ` <td> <input min="0" max="100" value="0" type="number" name="items[${rowIndex}][sst]" required onchange="getTotal(this)"
                                     class="expened-text" required></td>`


                                    newRow += ` <td> <input type="number" name="items[${rowIndex}][unit_price]" required onchange="getTotal(this)"
                                     class="expened-text" required></td>`

                                    newRow += ` <td> <input type="number" name="items[${rowIndex}][total_price]"   readonly
                                     class="expened-text"></td>`
                                    newRow += ` <td> <input type="text" name="items[${rowIndex}][item_specification]" 
                                     class="expened-text"></td>`

                                    newRow += ` <td> <input type="text" name="items[${rowIndex}][delivery_location]" 
                                     class="expened-text"></td>`


                                    newRow +=
                                        `  </tr>`
                                    rowIndex++
                                })
                                // console.log(newRow)  
                                $('#myDataTable1 tbody').append(newRow)
                                $('#lock').prop('disabled', false)


                            }
                        }


                    })
                }
            })
        });
    </script>
@endsection
