@extends('layout.finance_main')

@section('title', 'REQUEST FOR REIMBURSEMENT')

@section('main')


    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">


    <link href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css" rel="stylesheet">
    </head>
    </head>


    <style>
        i.fas.fa-print.mr-4:hover {
            color: #333f4f !important;
        }

        div#ui-datepicker-div {
            width: 350px;
        }

        button#form {
            display: none;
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
            min-width: 200px;
            max-width: 100% !important;
        }

        .th {
            font-weight: 600 !important;
        }

        .td {
            font-weight: 600 !important;
        }

        .checkbox-wrapper {
            --borderColor: #333f4f;
            --borderWidth: 0.1em !important;
            margin-block-end: 0.3em !important;
            margin-inline-start: 0.1em !important;
        }

        input#selectAllCheckbox {
            background: white;
        }

        .quantity {
            display: inline-flex;
            border: 1px solid black;
            border-radius: 4px;
            overflow: hidden;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .quantity button {
            background: #333f4f;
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

        /*
                                                                                                                                                                    tr td:nth-child(4) {
                                                                                                                                                                        text-align: left;
                                                                                                                                                                    } */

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
            background: #333f4f;
            color: white;
            cursor: pointer;
            width: 35%;
        }

        .formbold-btn:hover {
            box-shadow: 0px 3px 8px rgba(0, 0, 0, 0.05);
        }

        .vertical-responsive-container {
            display: flex;
            flex-direction: column;
            height: 100%;
            max-height: 100%;
        }

        .vertical-responsive-content {
            flex-grow: 1;
            overflow-y: auto;
            /* Enable vertical scrolling if content overflows */
        }

        .fileItem {
            display: grid;
            grid-template-columns: auto auto;
            align-items: center;
            border: 1px solid #ccc;
            border-radius: 5px;
            padding: 5px 10px;
            margin-bottom: 5px;
        }

        .fileName {
            overflow: hidden;
            white-space: normal;
            word-wrap: break-word;
            margin-right: 10px;
        }

        .p-info {
            margin-bottom: 5px;
            font-weight: 500;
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

        .table thead tr th {
            font-size: 12px;
        }

        tbody tr td {
            font-size: 12px;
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
    <form id="requestForReimbursement">
        @csrf
        <div class="row">
            <div class="col-lg-12 form-width">
                <div class="card">

                    <div class="card-body p-b-0">

                        <div class="tab-content">
                            <div class="tab-pane active" id="home7" role="tabpanel">
                                <div>
                                    <div class="form-head mb-2 text-center">
                                        <div class="white-box p-1">
                                            <h4>PURCHASE MANAGEMENT SYSTEM</h4>
                                            <h4 id="titlecomp"></h4>
                                            <h4>@yield('title')</h4>
                                        </div>
                                    </div>

                                    {{-- container --}}

                                    <div class="nav nav-tabs" id="nav-tab" role="tablist"
                                        style="gap: 3px; display: grid !important; grid-template-columns: 1fr 1fr 1fr 1fr 1fr 1fr 1fr !important;  border-block-start: 2px solid #343a40; padding-top: 10px; padding-bottom: 2%;">
                                        <a href="{{ route('advance-reimbursement') }}" type="button" id="create_form"
                                            class="btn btn-dropbox Btn">Create New</a>
                                        <button class="btn btn-dropbox Btn" type="submit" name="submit_type" id="save"
                                            value="save">Save</button>
                                        <button type="button" id="print" onclick="print_pdf()"
                                            class="btn btn-dropbox Btn nav-link button" disabled>Print</button>
                                        <button id="view" type="button" class="btn btn-primary">Listing</button>
                                        <button id="form" type="button" class="btn btn-primary">Form</button>
                                    </div>
                                    <div class="form">
                                        <div class="container mb-3 justify-content-center border pt-0 py-2 rounded row-with-shadow"
                                            style="
                            /* border: 3px solid; */
    border-inline: 9px solid #16365c !important;">
                                            <div class="row justify-content-center align-items-center g-2">
                                                <div class="col-md-4">
                                                    <div class= "form-group">

                                                        <label class="mb-0 font-weight-bold">RFR No.</label>

                                                        <div class="input-group mb-0 form-input">
                                                            <input type="text" class="form-control custom-placeholder"
                                                                placeholder="RFR No." value="{{ $rfr_no }}"
                                                                name="rfr_no" readonly id="rfr_no"
                                                                style="border: 2px solid #c1c1c1;height: 32px !important;">

                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-md-4">

                                                </div>

                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label class="mb-0 font-weight-bold">Posting Date :</label>
                                                        <div class="input-group mb-0 form-input">
                                                            <input type="date" name="posting_date" id="datePicker"
                                                                placeholder="Posting Date" class="form-control"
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
                                        @php

                                            $company_list = DB::table('acc_companies')->get();
                                            $emp_code = DB::table('employees')
                                                ->where('emp_status', 'Active')
                                                ->select('emp_id')
                                                ->get();
                                        @endphp
                                        <!-- Company Code Row -->
                                        <div class="row mb-2 align-items-center border py-2 rounded row-with-shadow"
                                            style="
                        /* border: 3px solid; */
border-block: 9px solid #16365c !important;">
                                            <div class="col-md-1" style="padding-left: 10px;padding-right: 0;">
                                                <h6 class="mb-0 font-weight-bold">Company</h6>
                                            </div>
                                            <div class="col-md-4">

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

                                            </div>

                                            <div class="col-md-7" style="">
                                                <input type="text" placeholder="Company Title" id="company_title"
                                                    class="form-control" disabled>
                                            </div>



                                            <div class="col-sm-1" id="">
                                                <h6 class="mb-0 font-weight-bold">Emp Code</h6>
                                            </div>

                                            <div class="col-sm-2" id="">

                                                <select class="form-select submitted custom-select select2 form-select2"
                                                    id="empCode" name="emp_id">
                                                    <option value="">------ Select ------</option>
                                                    @foreach ($emp_code as $item)
                                                        <option value="{{ $item->emp_id }}">
                                                            {{ $item->emp_id }}
                                                        </option>
                                                    @endforeach
                                                </select>

                                            </div>

                                            <div class="col-sm-1" id="">
                                                <h6 class="mb-0 font-weight-bold">Emp Name</h6>
                                            </div>

                                            <div class="col-md-3" id="">

                                                <input type="text" placeholder="Employee Name" id="empName"
                                                    name="emp_name" class="form-control submitted" readonly>

                                            </div>

                                            <div class="col-sm-1" id="">
                                                <h6 class="mb-0 font-weight-bold">Bank Name</h6>
                                            </div>

                                            <div class="col-md-3" id="">

                                                <input type="text" placeholder="Bank Name" id="bankName"
                                                    name="bank_name" class="form-control submitted" readonly>

                                            </div>
                                            <div class="col-sm-2" id="" style="margin-right: -116px;">
                                                <h6 class="mb-0 font-weight-bold">Bank Account</h6>
                                            </div>

                                            <div class="col-md-2" id="">

                                                <input type="text" placeholder="Bank Account" id="bankAccount"
                                                    name="bank_account_no" class="form-control submitted" readonly>

                                            </div>

                                            <div class="col-sm-1" id="">
                                                <h6 class="mb-0 font-weight-bold">IBAN No.</h6>
                                            </div>

                                            <div class="col-md-2" id="">

                                                <input type="text"  placeholder="IBAN No" id="ibanNo"
                                                    name="iban_no" class="form-control submitted"  readonly>

                                            </div>


                                            <div class="col-sm-1">
                                                <h6 class="mb-0 font-weight-bold">Expense Account</h6>
                                            </div>

                                            <div class="col-sm-4">
                                                <select class="form-select submitted custom-select select2 form-select2"
                                                    id="gl_acc_code" name="gl_acc_id">
                                                    <option value="">--------- Select ---------</option>

                                                </select>
                                            </div>

                                            <div class="col-sm-1" id="">
                                                <h6 class="mb-0 font-weight-bold">Amount</h6>
                                            </div>

                                            <div class="col-md-2" id="">
                                                <input type="text" placeholder="Enter Amount" id="amount"
                                                    name="amount" class="form-control submitted">
                                            </div>
                                            <div class="w-100"></div>

                                            <div class="col-sm-1">
                                                <h6 class="mb-0 font-weight-bold">Description</h6>
                                            </div>

                                            <div class="col-md-11">
                                                <textarea placeholder="Enter description here..." style="border: 2px solid #e4e9ec;" rows="4" id="description"
                                                    name="description" class="form-control submitted"></textarea>
                                            </div>

                                            <div class="col-sm-2">
                                                <h6 class="mb-0 font-weight-bold">Upload
                                                    Documents</h6>
                                            </div>

                                            <div class="col-sm-6">
                                                <input type="file" name="all_documents[]" multiple id="documentsInput" class="submitted" accept=".pdf">
                                                <div id="previewArea"></div>
                                            </div>


                                        </div>

                                    </div>
                                    <div class="card show_table" style="display: none">
                                        <div class="card-body">
                                            <div class="table-responsive scrollitm-t-40">
                                                <table id="advanceReimbursementTable"
                                                    class="display nowrap table table-hover table-striped table-bordered text-center"
                                                    cellspacing="0" width="100%">
                                                    <thead class="thead-dark">
                                                        <tr>
                                                            <th>S.No.</th>
                                                            <th>RFR No.</th>
                                                            <th>Posting Date</th>
                                                            <th>Company</th>
                                                            <th>Employee ID</th>
                                                            <th>Employee Name</th>
                                                            <th>Bank Name</th>
                                                            <th>Bank A/C No.</th>
                                                            <th>IBAN No.</th>
                                                            <th>Expense Account</th>
                                                            <th>Amount</th>
                                                            <th>Description</th>
                                                            <th>Documents</th>
                                                            <th>Created By</th>
                                                            <th>Created At</th>
                                                        </tr>
                                                    </thead>
                                    
                                                    <tbody>
                                                        @php $count = 1; @endphp
                                                        @foreach ($requestForReimbursement as $item)
                                                            <tr>
                                                                <td>
                                                                    <a target="_blank"
                                                                        href="/advancereimbursement/pdf/{{ $item->rfr_no }}">
                                                                        <i style="color: #3a825f;"
                                                                            class="fas fa-print mr-4"></i>
                                                                    </a>{{ $count++ }}
                                                                </td>
                                                                <td>{{ $item->rfr_no }}</td>
                                                                <td>{{ \Carbon\Carbon::parse($item->posting_date)->format('d-m-Y') }}</td>
                                                                <td>{{ $item->company_name }}</td>
                                                                <td>{{ $item->emp_id }}</td>
                                                                <td>{{ $item->emp_name }}</td>
                                                                <td>{{ $item->bank_name }}</td>
                                                                <td>{{ $item->bank_account_no }}</td>
                                                                <td>{{ $item->iban_no }}</td>
                                                                <td>{{ $item->gl_acc_id }}-({{ $item->gl_acc }})</td>
                                                                <td>{{ number_format($item->amount, 2) }}</td>
                                                                <td>
                                                                    @php
                                                                        $fullText = $item->description;
                                                                        $shortText = Str::limit($fullText, 50, '...');
                                                                    @endphp
                                                                
                                                                    <div id="shortText_{{ $item->id }}">{!! nl2br(e($shortText)) !!}</div>
                                                                    <div id="fullText_{{ $item->id }}" style="display: none;">{!! nl2br(e($fullText)) !!}</div>
                                                                
                                                                    @if(strlen($fullText) > 50)
                                                                        <button type="button" 
                                                                                id="readMore_{{ $item->id }}" 
                                                                                onclick="toggleText({{ $item->id }})" 
                                                                                class="btn btn-link p-0">
                                                                            Read More
                                                                        </button>
                                                                        <button type="button" 
                                                                                id="readLess_{{ $item->id }}" 
                                                                                onclick="toggleText({{ $item->id }})" 
                                                                                class="btn btn-link p-0" 
                                                                                style="display: none;">
                                                                            Read Less
                                                                        </button>
                                                                    @endif
                                                                </td>
                                                                <td>
                                                                    @if (!empty($item->all_documents))
                                                                        @php
                                                                            $documents = json_decode($item->all_documents, true);
                                                                        @endphp
                                                                
                                                                        @if (is_array($documents))
                                                                            <button class="btn btn-sm btn-outline-primary" data-toggle="modal" type="button" data-target="#documentsModal-{{ $item->id }}">
                                                                                View Documents
                                                                            </button>
                                                                
                                                                            <div class="modal fade" id="documentsModal-{{ $item->id }}" tabindex="-1" role="dialog" aria-labelledby="documentsModalLabel-{{ $item->id }}" aria-hidden="true">
                                                                                <div class="modal-dialog" role="document">
                                                                                    <div class="modal-content">
                                                                                        <div class="modal-header">
                                                                                            <h5 class="modal-title" id="documentsModalLabel-{{ $item->id }}">Documents for RFR No. {{ $item->rfr_no }}</h5>
                                                                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                                                <span aria-hidden="true">&times;</span>
                                                                                            </button>
                                                                                        </div>
                                                                                        <div class="modal-body">
                                                                                            @foreach ($documents as $doc)
                                                                                                <a href="{{ url('public/advance_reimbursement/docs/' . $doc) }}" target="_blank" class="btn btn-sm btn-outline-primary mb-1">
                                                                                                    View {{ $loop->iteration }}
                                                                                                </a><br>
                                                                                            @endforeach
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        @else
                                                                            <span class="text-warning">Invalid document format</span>
                                                                        @endif
                                                                    @else
                                                                        <span class="text-muted">No documents</span>
                                                                    @endif
                                                                </td>
                                                                
                                                                
                                                                <td>{{ $item->created_by }}-({{ $item->created_emp_name }})</td>
                                                                <td>{{ \Carbon\Carbon::parse($item->created_at)->format('d-m-Y H:i') }}</td>
                                                            </tr>
                                                        @endforeach
                                                    </tbody>
                                    
                                                    <tfoot class="thead-dark">
                                                        <tr>
                                                            <th colspan="15"></th>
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
                </div>
            </div>
        </div>
    </form>

@endsection


@section('script')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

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

    <script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>

function toggleText(id) {
    const shortText = document.getElementById(`shortText_${id}`);
    const fullText = document.getElementById(`fullText_${id}`);
    const readMore = document.getElementById(`readMore_${id}`);
    const readLess = document.getElementById(`readLess_${id}`);

    if (shortText.style.display === 'none') {
        shortText.style.display = 'block';
        fullText.style.display = 'none';
        readMore.style.display = 'inline-block';
        readLess.style.display = 'none';
    } else {
        shortText.style.display = 'none';
        fullText.style.display = 'block';
        readMore.style.display = 'none';
        readLess.style.display = 'inline-block';
    }
}
        let selectedFiles = [];

        document.getElementById('documentsInput').addEventListener('change', function(e) {
            const previewArea = document.getElementById('previewArea');
            previewArea.innerHTML = '';

            selectedFiles = Array.from(e.target.files);

            selectedFiles.forEach((file, index) => {
                const fileReader = new FileReader();

                fileReader.onload = function(e) {
                    const fileType = file.type;

                    const filePreviewWrapper = document.createElement('div');
                    filePreviewWrapper.style.position = 'relative';
                    filePreviewWrapper.style.display = 'inline-block';
                    filePreviewWrapper.style.margin = '10px';
                    filePreviewWrapper.style.cursor = 'pointer';

                    const removeButton = document.createElement('span');
                    removeButton.textContent = '×';
                    removeButton.style.position = 'absolute';
                    removeButton.style.top = '0';
                    removeButton.style.right = '0';
                    removeButton.style.cursor = 'pointer';
                    removeButton.style.background = 'red';
                    removeButton.style.color = 'white';
                    removeButton.style.padding = '2px 5px';
                    removeButton.style.borderRadius = '50%';

                    removeButton.onclick = function(event) {
                        event.stopPropagation();
                        removeFile(index);
                    };

                    filePreviewWrapper.appendChild(removeButton);

                    if (fileType.startsWith('image/')) {
                        const img = document.createElement('img');
                        img.src = e.target.result;
                        img.width = 100;
                        filePreviewWrapper.appendChild(img);
                    } else if (fileType === 'application/pdf') {
                        const iframe = document.createElement('iframe');
                        iframe.src = e.target.result;
                        iframe.width = '100%';
                        iframe.height = '200px';
                        filePreviewWrapper.appendChild(iframe);

                        filePreviewWrapper.onclick = function() {
                            const pdfWindow = window.open();
                            pdfWindow.location = e.target.result;
                        };
                    } else {
                        const p = document.createElement('p');
                        p.textContent = file.name;
                        filePreviewWrapper.appendChild(p);
                    }

                    previewArea.appendChild(filePreviewWrapper);
                };

                fileReader.readAsDataURL(file);
            });
        });

        function removeFile(index) {
            selectedFiles.splice(index, 1);

            const dataTransfer = new DataTransfer();
            selectedFiles.forEach(file => dataTransfer.items.add(file));
            document.getElementById('documentsInput').files = dataTransfer.files;

            const event = new Event('change');
            document.getElementById('documentsInput').dispatchEvent(event);
        }
    </script>
    <script>
        jQuery('button#view').click(function() {
            jQuery('.form').hide();
            jQuery('.doc').hide();

            jQuery('.show_table').show()
            jQuery(this).hide();
            jQuery('#form').show();
            jQuery('#print').hide();
            jQuery('#create_form').hide();
            jQuery('#save').hide();
        });

        jQuery('button#form').click(function() {
            jQuery('.form').show();
            jQuery('.doc').show();

            jQuery('.show_table').hide()
            jQuery(this).hide();
            jQuery('button#view').show();
            jQuery('#form').hide();
            jQuery('#print').show();
            jQuery('#create_form').show();
            jQuery('#save').show();
        });

        $("#save").click(function(e) {
            e.preventDefault();

            $('#saved_as').val('active');
            var formData = new FormData($("#requestForReimbursement")[0]);
            var url = "{{ route('advance-reimbursement-store') }}";

            $.ajax({
                type: "POST",
                url: url,
                data: formData,
                processData: false,
                contentType: false,
                enctype: 'multipart/form-data',

                beforeSend: function() {
                    $('.loader').show();
                    $('#save').prop('disabled', true);
                },

                complete: function() {
                    $('.loader').hide();
                    $('#save').prop('disabled', false);
                },

                success: function(response) {
                    if (response.status) {
                        Swal.fire({
                            title: 'Success!',
                            text: response.message,
                            icon: 'success',
                            timer: 2000,
                            showConfirmButton: false
                        });

                        $('#print').prop('disabled', false);
                        $('.submitted').prop('disabled', true);
                    } else {
                        let errorHtml = formatErrors(response.message);
                        Swal.fire({
                            title: 'Error!',
                            html: errorHtml,
                            icon: 'error'
                        });
                    }
                },

                error: function(xhr) {
                    if (xhr.status === 422) {
                        let errors = xhr.responseJSON?.message || ['Validation error occurred.'];
                        let errorHtml = formatErrors(errors);

                        Swal.fire({
                            title: 'Validation Error!',
                            html: errorHtml,
                            icon: 'error'
                        });
                    } else {
                        Swal.fire({
                            title: 'Server Error!',
                            text: 'An unexpected error occurred. Please try again.',
                            icon: 'error'
                        });
                    }
                }
            });

        });

        function formatErrors(errors) {
            if (typeof errors === 'string') {
                return errors;
            }

            if (Array.isArray(errors)) {
                return errors.join('<br>');
            }

            if (typeof errors === 'object') {
                return Object.values(errors).map(msg => msg).join('<br>');
            }

            return 'Something went wrong.';
        }

        function print_pdf() {
            var rfr_no = $('#rfr_no').val();

            if (!rfr_no) {
                Swal.fire({
                    title: 'Missing Information!',
                    text: 'RFR No is required to download the PDF.',
                    icon: 'warning'
                });
                return;
            }
            var url = "{{ url('/advancereimbursement/pdf/') }}/" + rfr_no;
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
                success: function(data, status, xhr) {
                    var filename = "";
                    var disposition = xhr.getResponseHeader('Content-Disposition');
                    if (disposition && disposition.indexOf('attachment') !== -1) {
                        var filenameRegex = /filename[^;=\n]*=((['"]).*?\2|[^;\n]*)/;
                        var matches = filenameRegex.exec(disposition);
                        if (matches != null && matches[1]) {
                            filename = matches[1].replace(/['"]/g, '');
                        }
                    }
                    filename = filename || 'request_for_reimbursement.pdf';

                    var blob = new Blob([data], {
                        type: 'application/pdf'
                    });
                    var link = document.createElement('a');
                    link.href = window.URL.createObjectURL(blob);
                    link.download = filename;
                    document.body.appendChild(link);
                    link.click();
                    document.body.removeChild(link);

                    Swal.fire({
                        title: 'Download Successful!',
                        text: 'Your PDF has been downloaded successfully.',
                        icon: 'success',
                        timer: 2000,
                        showConfirmButton: false
                    });
                },
                error: function(xhr) {
                    Swal.fire({
                        title: 'Error!',
                        text: 'Unable to download the PDF. Please try again later.',
                        icon: 'error'
                    });
                    console.error('PDF Download Error:', xhr);
                }
            });
        }



        document.addEventListener('DOMContentLoaded', function() {
            var today = new Date().toISOString().split('T')[0];
            document.getElementById('datePicker').value = today;
        });

        function disableSelectOptions(selector) {
            var selectElement = $(selector);
            selectElement.empty().append(`<option value="" disabled selected>No data found</option>`);
        }

        var companies = @json($company_list);
        $(document).ready(function() {
            $('#advanceReimbursementTable').DataTable({
            responsive: true,
            autoWidth: false,
            pageLength: 10,
            order: [[1, 'desc']],
            dom: 'Bfrtip',
            buttons: ['copy', 'excel', 'csv', 'pdf', 'print'],
        });
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $('#comp_code').change(async function() {
                const selectedCompanyCode = $(this).val();

                const foundCompany = companies.find(item => item.company_code === selectedCompanyCode);
                $('#company_title').val(foundCompany?.company_name || '');

                try {
                    const response = await $.post(
                        "{{ route('letter-ofIndent-getDetailExpenseAccounts') }}", {
                            _token: '{{ csrf_token() }}',
                            company_code: selectedCompanyCode
                        });

                    $('#gl_acc_code').html(response.glAccounts);
                } catch (error) {
                    console.error('Failed to fetch GL accounts:', error);
                    $('#gl_acc_code').html('<option value="">Error loading GL Accounts</option>');
                }
            });

            $('#empCode').change(async function() {
                const empCode = $(this).val().trim();

                if (!empCode) {
                    resetAllFields();
                    return;
                }

                try {
                    const data = await $.post("{{ route('get-emp-info-foradvancereimbursement') }}", {
                        _token: '{{ csrf_token() }}',
                        emp_code: empCode
                    });

                    if (data.status === 'success') {
                        updateField("#empName", data.empName);
                        updateField("#bankName", data.bankName);
                        updateField("#bankAccount", data.bankAccount);
                        updateField("#ibanNo", data.ibanNo);
                    } else {
                        console.warn('No data found:', data.message);
                    }
                } catch (error) {
                    console.error('Failed to fetch employee info:', error);
                }
            });

            const updateField = (selector, value) => {
                $(selector).val(value?.trim() || '').prop('readonly', !!value?.trim());
            };

            const resetAllFields = () => {
                ["#empName", "#bankName", "#bankAccount", "#ibanNo"].forEach(selector =>
                    $(selector).val('').prop('readonly', true)
                );
            };

        });
    </script>

@endsection
