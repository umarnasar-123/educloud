@extends('layout.finance_main')

@section('title', 'REQUEST FOR ADVANCE PAYMENT TO VENDOR')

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
    <form id="requestForAdvancePaymentToVendor">
        @csrf
        <div class="row">
            <div class="col-lg-10 form-width" style="padding-right: 0; padding-left: 0;">
                <div class="card">

                    <div class="card-body p-b-0">

                        <div class="tab-content">
                            <div class="tab-pane active" id="home7" role="tabpanel">
                                <div>
                                    <div class="form-head mb-2 text-center">
                                        <div class="white-box p-1">
                                            <h4>BANKING MANAGEMENT SYSTEM</h4>
                                            <h4 id="titlecomp"></h4>
                                            <h4>@yield('title')</h4>
                                        </div>
                                    </div>

                                    {{-- container --}}

                                    <div class="nav nav-tabs" id="nav-tab" role="tablist"
                                        style="gap: 3px; display: grid !important; grid-template-columns: 1fr 1fr 1fr 1fr 1fr 1fr 1fr !important;  border-block-start: 2px solid #343a40; padding-top: 10px; padding-bottom: 2%;">
                                        <button class="btn btn-dropbox Btn" type="button" id="create_form">Create
                                            New</button>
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

                                                        <label class="mb-0 font-weight-bold">RAPV No.</label>

                                                        <div class="input-group mb-0 form-input">
                                                            <input type="text" class="form-control custom-placeholder"
                                                                placeholder="RAPV No." value="{{ $rapv_no }}"
                                                                name="rapv_no" readonly id="rapv_no"
                                                                style="border: 2px solid #c1c1c1;height: 32px !important;">

                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-md-4">

                                                    <label class="mb-0 font-weight-bold">Fetch Data by Created PO
                                                        No.</label>
                                                    <div class= "form-group" style="display: inline-table;">

                                                        <div class="input-group mb-0">
                                                            <select class="form-select custom-select select2 submitted"
                                                                style="max-width: 70px !important" id="po"
                                                                style="border: 2px solid #c1c1c1;height: 32px !important;">
                                                                <option value="" selected>--- Select PO ---</option>
                                                                @foreach ($po_list as $item)
                                                                    <option value="{{ $item->po_no }}">{{ $item->po_no }}
                                                                    </option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <button class="btn btn-success" type="button"
                                                        id="loadDataBtn">Enter</button>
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

                                        <!-- Company Code Row -->
                                        <div class="row mb-2 align-items-center border py-2 rounded row-with-shadow"
                                            style="
                        /* border: 3px solid; */
border-block: 9px solid #16365c !important;">
                                            <div class="col-md-1" style="padding-left: 10px;padding-right: 0;">
                                                <h6 class="mb-0 font-weight-bold">Company</h6>
                                            </div>
                                            <div class="col-md-3">

                                                <select class="form-select submitted custom-select select2 form-select2"
                                                    id="comp_code" name="company_code">
                                                    <option value="">--------- Select ---------</option>
                                                    {{-- @foreach ($company_list as $key => $val)
                                                    <option value="{{ $val->company_code }}"
                                                        data-company-name="{{ $val->company_name }}"
                                                        @if ($r_comp_code == $val->company_code) selected @endif>
                                                        {{ $val->company_code }} ({{ $val->company_name }})
                                                    </option>
                                                @endforeach --}}
                                                </select>

                                            </div>

                                            <div class="col-md-5" style="">
                                                <input type="text" placeholder="Company Title" id="company_title"
                                                    class="form-control" disabled>
                                            </div>

                                            <div class="col-sm-1">
                                                <h6 class="mb-0 font-weight-bold">Budget Status</h6>
                                            </div>
                                            <div class="col-md-2" style="padding: 1px;" id="" style="">

                                                <div class="input-group mb-0 form-input" style="width: 96.7%;">
                                                    <input type="text" readonly
                                                        class="form-control submitted custom-placeholder"
                                                        placeholder="Budget Status" name="budget_status"
                                                        style="border: 2px solid #c1c1c1;">
                                                </div>
                                            </div>


                                            <div class="col-sm-1" id="">
                                                <h6 class="mb-0 font-weight-bold">Title Of Vendor</h6>
                                            </div>

                                            <div class="col-sm-3" id="">

                                                <select class="form-select submitted custom-select select2 form-select2"
                                                    id="titleOfVendor" name="title_of_vendor">
                                                    <option value="">--------- Select ---------</option>
                                                </select>

                                            </div>


                                            <div class="col-md-5" id="">

                                                <input type="text" placeholder="Vendor Title" id="vendor_title"
                                                    class="form-control" disabled>

                                            </div>

                                            <div class="col-sm-1">
                                                <h6 class="mb-0 font-weight-bold">Budget Year</h6>
                                            </div>
                                            <div class="col-md-2" style="padding: 1px;" id="" style="">

                                                <div class="input-group mb-0 form-input" style="width: 96.7%;">
                                                    <input type="text" class="form-control custom-placeholder"
                                                        placeholder="Budget Year" name="" id="budgetYear"
                                                        style="border: 2px solid #c1c1c1;height: 32px !important;"
                                                        value="{{ $latestBudgetYear->financial_year }}" readonly>
                                                    <input type="hidden" id="budgetYearCode" name="budget_year"
                                                        value="{{ $latestBudgetYear->financial_year_code }}">
                                                </div>


                                            </div>

                                            <div class="col-sm-1">
                                                <h6 class="mb-0 font-weight-bold">Expense Account</h6>
                                            </div>

                                            <div class="col-sm-3">
                                                <select class="form-select submitted custom-select select2 form-select2"
                                                    id="gl_acc_id" name="gl_acc_code">
                                                    <option value="">--------- Select ---------</option>

                                                </select>
                                                @if ($errors->first('gl_acc_code'))
                                                    <div class="text-danger">
                                                        {{ $errors->first('gl_acc_code') }}
                                                    </div>
                                                @endif
                                            </div>


                                            <div class="col-md-8">

                                                <input type="text" placeholder="Expense Account Title" id="gl_title"
                                                    class="form-control" disabled>

                                            </div>


                                            <div class="col-sm-1">
                                                <h6 class="mb-0 font-weight-bold">Title of Advance</h6>
                                            </div>

                                            <div class="col-sm-3">
                                                <select class="form-select submitted custom-select select2 form-select2"
                                                    id="titleOfAdvance" name="sub_gl_acc_code">
                                                    <option value="">--------- Select ---------</option>

                                                </select>
                                                @if ($errors->first('sub_gl_acc_code'))
                                                    <div class="text-danger">
                                                        {{ $errors->first('sub_gl_acc_code') }}
                                                    </div>
                                                @endif
                                            </div>

                                            <div class="col-md-8">
                                                <input type="text" placeholder="Advance Title" id="advance_title"
                                                    class="form-control" disabled>
                                            </div>


                                            <div class="col-md-1">
                                                <h6 class="mb-0 font-weight-bold">Description</h6>
                                            </div>
                                            <div class="col-md-11">

                                                <div class="input-group mb-1">
                                                    <input type="text" class="form-control submitted" required
                                                        placeholder="Enter Description" name="description"
                                                        id="check_description">

                                                </div>
                                                @if ($errors->first('description'))
                                                    <div class="text-danger">
                                                        {{ $errors->first('description') }}
                                                    </div>
                                                @endif
                                            </div>

                                        </div>

                                        <div class="container mb-3 justify-content-center border pt-0 py-2 rounded row-with-shadow"
                                            style="
                            /* border: 3px solid; */
    border-inline: 9px solid #16365c !important;">
                                            <div class="row justify-content-center align-items-center g-2">
                                                <div class="col-md-4">
                                                    <div class= "form-group">

                                                        <label class="mb-0 font-weight-bold">Total PO Amount</label>

                                                        <div class="input-group mb-0 form-input">
                                                            <input type="number" readonly
                                                                class="form-control submitted custom-placeholder"
                                                                placeholder="Total PO Amount" name="total_po_amount"
                                                                id="po_amnt"
                                                                style="border: 2px solid #c1c1c1;height: 32px !important;">
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-md-4">
                                                    <div class= "form-group">

                                                        <label class="mb-0 font-weight-bold">Advance Required</label>

                                                        <div class="input-group mb-0 form-input">
                                                            <input type="text"
                                                                class="form-control submitted custom-placeholder"
                                                                placeholder="Advance Required" name="advance_required"
                                                                id="advanceRequired"
                                                                style="border: 2px solid #c1c1c1;height: 32px !important;">

                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-md-4">
                                                    <div class= "form-group">

                                                        <label class="mb-0 font-weight-bold">Advance Amount</label>

                                                        <div class="input-group mb-0 form-input">
                                                            <input type="text"
                                                                class="form-control submitted custom-placeholder"
                                                                placeholder="Advance Amount" name="advance_amount"
                                                                id="advanceAmount" readonly
                                                                style="border: 2px solid #c1c1c1;height: 32px !important;">

                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-md-4">
                                                    <div class= "form-group">

                                                        <label class="mb-0 font-weight-bold">Previous Advance
                                                            Balance</label>

                                                        <div class="input-group mb-0 form-input">
                                                            <input type="text"
                                                                class="form-control submitted custom-placeholder"
                                                                placeholder="Previous Advance Balance"
                                                                name="previous_advance_balance" id="form-input"
                                                                style="border: 2px solid #c1c1c1;height: 32px !important;">

                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-md-4">
                                                    <div class= "form-group">

                                                        <label class="mb-0 font-weight-bold">Total Advance Amount</label>

                                                        <div class="input-group mb-0 form-input">
                                                            <input type="text"
                                                                class="form-control submitted custom-placeholder"
                                                                placeholder="Total Advance Amount"
                                                                name="total_advance_amount" id="form-input"
                                                                style="border: 2px solid #c1c1c1;height: 32px !important;">

                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="table-responsive m-t-20">
                                            <div align="right">
                                                <button type="button" id="deleteSelected"
                                                    class="btn btn-dribbble submitted"><svg
                                                        xmlns="http://www.w3.org/2000/svg" style="margin-right: 3px;"
                                                        width="16" height="16" fill="currentColor"
                                                        class="bi bi-trash" viewBox="0 0 16 16">
                                                        <path
                                                            d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5Zm2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5Zm3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0V6Z" />
                                                        <path
                                                            d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1v1ZM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4H4.118ZM2.5 3h11V2h-11v1Z" />
                                                    </svg>Delete
                                                </button>
                                            </div>
                                            <table id="example8"
                                                class="appendrowtable display nowrap table table-hover table-responsive table-striped table-bordered"
                                                style="width:100%">
                                                <thead style="color: white;background: #333f4f;">
                                                    <tr>
                                                        <th style="text-align:center;"> <input type="checkbox"
                                                                id="SelectAllRow">
                                                        </th>
                                                        <th>PO No.</th>
                                                        <th>Project</th>
                                                        <th>institute/Operating Unit</th>
                                                        <th>Department/Cost Center</th>
                                                        <th>Item Code</th>
                                                        <th>Title Of Item</th>
                                                        <th>Measurement of Unit</th>
                                                        <th>Qty Received</th>
                                                        <th>Unit Price</th>
                                                        <th>Unit Price After Discount</th>
                                                        <th>Total Purchased Price</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    {{-- <tr>
                                                    <td style="text-align:center;padding: 18px;">
                                                        <input type="checkbox" class="deleteRowbyCheckbox">
                                                    </td>
                                                    <td align="center">
                                                        <select class="form-select custom-select select2 project_listing"
                                                            id="project_code" style="text-align:center;"
                                                            name="item[0][project_id]">
                                                            <option value="">Select</option>
                                                        </select>
                                                    </td>
                                                    <td align="center">
                                                        <select class="form-select custom-select select2 i_listing"
                                                            id="i_code" style="text-align:center;"
                                                            name="item[0][institute_id]">
                                                            <option value="">Select</option>
                                                        </select>

                                                        <div style="display: none !important">
                                                            <select
                                                                class="form-select custom-select select2 form-select2 faculty_listing"
                                                                id="faculty_code">
                                                                <option value="">--------- Select ---------</option>
                                                            </select>
                                                        </div>
                                                    </td>
                                                    <td align="center">
                                                        <select class="form-select custom-select select2 dept_listing"
                                                            id="dept_code" style="text-align:center;"
                                                            name="item[0][department_id]">
                                                            <option value="">Select</option>
                                                        </select>
                                                    </td>
                                                    <td align="center">
                                                        <input type="text" class="form-control"
                                                            style="min-width: 140px" id="itemCode"
                                                            name="item[0][item_code]" placeholder="Item Code..." readonly>
                                                    </td>
                                                    <td align="center">
                                                        <input type="text" class="expened-text" id="searchInput"
                                                            name="item[0][item]" placeholder="Choose Item...">
                                                    </td>
                                                    <td align="center">
                                                        <input type="text" id="measurementUnit"
                                                            placeholder="Measurement of Unit" readonly
                                                            class="form-control" style="min-width: 150px">
                                                        <input type="hidden" id="measurementUnitCode"
                                                            name="item[0][measurement_of_unit_code]">

                                                    </td>
                                                    <td align="center">
                                                        <div class="quantity">
                                                            <button class="minus" type="button"
                                                                aria-label="Decrease">&minus;</button>
                                                            <input type="number" minlength="0" class="input-box input1"
                                                                name="item[0][qty]" placeholder="0.00" id="input10"
                                                                inputattr="0" min="1">
                                                            <button class="plus" type="button"
                                                                aria-label="Increase">&plus;</button>
                                                        </div>
                                                    </td>
                                                    <td align="center">
                                                        <input type="number" name="item[0][qty_price]"
                                                            placeholder="0.00" min="1" style="min-width: 124px"
                                                            minlength="0" class="form-control input3" inputattr="0"
                                                            id="input30">
                                                    </td>
                                                    <td align="center">
                                                        <input type="number" name="item[0][total_purchase_price]"
                                                            placeholder="0.00" min="1" minlength="0"
                                                            class="form-control input4" inputattr="0" readonly
                                                            id="input40">
                                                    </td>

                                                </tr> --}}
                                                </tbody>
                                                <tfoot style="color: white;background: #333f4f;">
                                                    <tr>
                                                        <th></th>
                                                        <th></th>
                                                        <th></th>
                                                        <th></th>
                                                        <th></th>
                                                        <th></th>
                                                        <th></th>
                                                        <th>Total Amount</th>
                                                        <th style="text-align:center;" id="totalInput1"></th>
                                                        <th></th>
                                                        <th></th>
                                                        <th style="text-align:center;" id="totalInput2"></th>
                                                    </tr>
                                                </tfoot>
                                            </table>
                                            <div class="d-none">
                                                <input type="text" name="totalInput1" id="totalInput11">
                                                <input type="text" name="totalInput2" id="totalInput22">
                                            </div>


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
                                                            <th>S.No.</th>
                                                            <th>RAPV No.</th>
                                                            <th>Request Date</th>
                                                            <th>Company</th>
                                                            <th>Payment</th>
                                                            <th> Finance Aprroval</th>

                                                            <th>Expense Account</th>
                                                            <th>Title of Vendor</th>
                                                            <th>Title of Advance</th>
                                                            <th>Status</th>
                                                            <th>Prepared By</th>
                                                        </tr>
                                                    </thead>

                                                    <tbody>

                                                        @php
                                                            $count = 1;
                                                        @endphp

                                                        @foreach ($requestForAdvancePayment as $key => $item)
                                                            <tr>
                                                                <td>
                                                                    <a target="_blank"
                                                                        href="/requestfor/advance/paymenttovendor/pdf/{{ $item->rapv_no }}">
                                                                        <i style="color: #3a825f;"
                                                                            class="fas fa-print mr-4"></i>
                                                                    </a>{{ $count }}
                                                                </td>
                                                                <td>{{ $item->rapv_no }}</td>
                                                                <td> {{ \Carbon\Carbon::parse($item->posting_date)->format('d-m-Y') }}
                                                                </td>
                                                                <td>{{ $item->company_code }}</td>

                                                                <td>{{ $item->paid_status }}</td>
                                                                <td>{{ $item->approval_status }}</td>

                                                                <td>{{ $item->gl_acc }} - {{ $item->gl_acc_code }}</td>
                                                                <td>{{ $item->vendor_company_name }} -
                                                                    {{ $item->vendor_id }}</td>
                                                                <td>{{ $item->sub_gl_acc }} - {{ $item->sub_gl_acc_code }}
                                                                </td>
                                                                {{-- <td>{{ $item->institute_name }} - {{ $item->institute_id }}</td>
                                                                <td>{{ $item->department_name }} - {{ $item->department_id }}</td> --}}
                                                                <td>{{ $item->status }}</td>
                                                                <td>{{ $item->emp_name }} - {{ $item->created_by }}</td>
                                                                @php
                                                                    $count++;
                                                                @endphp
                                                            </tr>
                                                        @endforeach

                                                    </tbody>

                                                    <tfoot style=" color: white; background: #333F4F;">
                                                        <tr>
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
                                                            <th></th>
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
            <div class="col-lg-2 doc " style="padding-right: 0;">

                <div class="p-3" style="background: #333f4f;color: white;">
                    <h4 class="text-center title font-weight-bold">Vendor's Contact & Bank Info:</h4>
                </div>
                <div class="card overflow-auto" style="margin-bottom: 0;max-height: 100%;">
                    <h5 class="text-left title font-weight-bold" style="padding-left: 3px;font-size: 16px;">Contact
                        Information:</h5>
                    <div class="card-body contact-info" style="padding: 4px 5px 4px 12px;">
                        {{-- dynamic --}}
                    </div>
                </div>
                <div class="p-3" style="background: #333f4f;color: white;">
                    <h4 class="text-center title font-weight-bold">Bank Details:</h4>
                </div>
                <div class="card overflow-auto" style="max-height: 100%;">
                    <div class="card-body bank-details" style="padding: 13px 5px 4px 12px;">
                        {{-- dynamic --}}
                    </div>
                </div>
            </div>

        </div>
    </form>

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

    <script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


    <script>
        jQuery('button#view').click(function() {
            jQuery('.form').hide();
            jQuery('.doc').hide();
            jQuery('.form-width').remove('col-lg-10');
            jQuery('.form-width').addClass('col-lg-12');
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
            jQuery('.form-width').addClass('col-lg-10');
            jQuery('.form-width').removeClass('col-lg-12');
            jQuery('.show_table').hide()
            jQuery(this).hide();
            jQuery('button#view').show();
            jQuery('#form').hide();
            jQuery('#print').show();
            jQuery('#create_form').show();
            jQuery('#save').show();
        });

        $("#save").click(function() {
            $('#saved_as').val('active');
            var formData = new FormData($("#requestForAdvancePaymentToVendor")[0]);
            var url =
                "{{ route('submit-rapv') }}"; // the script where you handle the form input.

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
                        let errorMessages = Array.isArray(data.message) ? data.message.join('<br>') :
                            data.message;
                        Swal.fire({
                            title: 'Error',
                            html: errorMessages,
                            icon: 'error'
                        });
                    }

                    if (data.status) {
                        swal.fire('Operation Successful',
                            data.message, "success");
                        $('#save').prop('disabled', true);
                        $('#print').prop('disabled', false);
                        $('.submitted').prop('disabled', true);
                    }
                },
                error: function(data) {
                    if (data.status === 422) {
                        let errors = data.responseJSON.message;
                        let errorMessages = errors.join('<br>');

                        Swal.fire({
                            title: 'Validation Error!',
                            html: errorMessages,
                            icon: 'error'
                        });
                    } else {
                        Swal.fire({
                            title: 'Error!',
                            text: 'An unexpected error occurred.',
                            icon: 'error'
                        });
                    }
                }
            });

            return false; // avoid to execute the actual submit of the form.
        });
        //-----------------------------------------------------------------------

        function print_pdf() {

            var rapv_no = $('#rapv_no').val();
            // alert(grn_no);

            var url = '/requestfor/advance/paymenttovendor/pdf/' + rapv_no;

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
                    swal.fire('Request For Advance Payment Downloaded',
                        data.message, "success");
                    var blob = new Blob([data], {
                        type: 'application/pdf'
                    });
                    var link = document.createElement('a');
                    link.href = window.URL.createObjectURL(blob);
                    link.download = 'rapv.pdf';
                    // Append the link to the document body and trigger the click event to initiate download
                    document.body.appendChild(link);
                    link.click();
                    // Remove the link from the document body
                    document.body.removeChild(link);
                    console.log(data)
                }
            })
        }

        function calculateTotalPrice(row) {
            var unitPrice = parseFloat(row.find('.input3').val()) || 0;
            var quantity = parseInt(row.find('.input1').val()) || 0;
            var totalPrice = unitPrice * quantity;
            row.find('.input4').val(totalPrice);
        }

        function TotalPrice() {
            var totalQtyReceived = 0.00;
            var totalAmount = 0.00;

            $("#example8 tbody tr").each(function() {
                var quantity = parseInt($(this).find('.input1').val()) || 0;
                var amount = parseFloat($(this).find('.input4').val()) || 0;
                totalQtyReceived += quantity;
                totalAmount += amount;
            });

            $("#totalInput11").val(totalQtyReceived);
            $("#totalInput1").text(totalQtyReceived.toFixed(2));

            $("#totalInput22").val(totalAmount);
            $("#totalInput2").text(totalAmount.toFixed(2));
        }



        $('#create_form').click(function() {
            window.location.href = "{{ route('request-for-advance-payment-to-vendor') }}";
        });


        document.addEventListener('DOMContentLoaded', function() {
            var today = new Date().toISOString().split('T')[0];
            document.getElementById('datePicker').value = today;
        });

        var sub_glacc = @json($sub_glacc);


        $(document).ready(function() {

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });


            function fetchVendorInformation(selectedVendor) {
                if (!selectedVendor.trim()) {
                    $('.contact-info').empty();
                    $('.bank-details').empty();
                    return;
                }

                $.ajax({
                    type: 'GET',
                    url: '/get-vendor-info',
                    data: {
                        vendor_name: selectedVendor
                    },
                    success: function(response) {
                        var contactInfoHtml = '';
                        var bankDetailsHtml = '';

                        if (response.ntn_number ||
                            response.sst_number ||
                            response.gst_number ||
                            response.owner_cnic_number ||
                            response.mobile_number ||
                            response.office_phone_number ||
                            response.email_address) {
                            contactInfoHtml +=
                                '<p class="p-info">NTN No: <span style="font-weight: 400;font-size: 13px;">' +
                                response.ntn_number + '</span></p>' +
                                '<p class="p-info">SST No: <span style="font-weight: 400;font-size: 13px;">' +
                                response.sst_number + '</span></p>' +
                                '<p class="p-info">GST No: <span style="font-weight: 400;font-size: 13px;">' +
                                response.gst_number + '</span></p>' +
                                '<p class="p-info">CNIC No: <span style="font-weight: 400;font-size: 13px;">' +
                                response.owner_cnic_number + '</span></p>' +
                                '<p class="p-info">Mobile No: <span style="font-weight: 400;font-size: 13px;">' +
                                response.mobile_number + '</span></p>' +
                                '<p class="p-info">PTCL No: <span style="font-weight: 400;font-size: 13px;">' +
                                response.office_phone_number + '</span></p>' +
                                '<p class="p-info">Email Address: <span style="font-weight: 400;font-size: 13px;">' +
                                response.email_address + '</span></p>';
                        } else {
                            contactInfoHtml =
                                '<p class="p-info">Contact information not available.</p>';
                        }

                        if (response.bank_title || response.iban_number || response.bank_acc_number) {
                            bankDetailsHtml +=
                                '<p class="p-info">Bank Title: <span style="font-weight: 400;font-size: 13px;">' +
                                response.bank_title + '</span></p>' +
                                '<p class="p-info">Bank Account No: <span style="font-weight: 400;font-size: 13px;">' +
                                response.bank_acc_number + '</span></p>' +
                                '<p class="p-info">IBAN No: <span style="font-weight: 400;font-size: 13px;">' +
                                response.iban_number + '</span></p>';
                        } else {
                            bankDetailsHtml =
                                '<p class="p-info">Bank details not available.</p>';
                        }

                        $('.contact-info').html(contactInfoHtml);
                        $('.bank-details').html(bankDetailsHtml);
                    },
                    error: function(xhr, status, error) {
                        console.error(error);
                    }
                });
            }

            var isfirst = 1;
            List = [];
            var TotalUnitPrice = 0;

            function loadData() {
                var poNo = $('#po').val();
                count = $('.appendrowtable tbody tr').length;
                $.ajax({
                    url: "{{ route('fetch-po-for-rapv') }}",
                    type: 'POST',
                    dataType: 'JSON',
                    data: {
                        'count': count,
                        isfirst: isfirst,
                        poNo: poNo,
                        _token: $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(data) {
                        isfirst = 0;
                        var selectedVendorId = data.purchase_order.vendor_id;
                        if (selectedVendorId) {
                            fetchVendorInformation(selectedVendorId);
                        }
                        $('.appendrowtable tbody').append(data.append_row);

                        $('#comp_code').empty();
                        $('#comp_code').append('<option value="" disabled>Select</option>');

                        var selectedCompanyCode = data.purchase_order.company_code;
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

                        var filteredAdvance = sub_glacc.filter(function(subglacc) {
                            return subglacc.company === selectedCompanyCode;
                        });

                        window.filteredAdvance = filteredAdvance;

                        if (filteredAdvance.length > 0) {
                            $('#titleOfAdvance').empty();
                            $('#advance_title').val('');
                            $('#titleOfAdvance').append(
                                '<option value="" selected>--------- Select ---------</option>'
                            );

                            $.each(filteredAdvance, function(index, subglacc) {
                                $('#titleOfAdvance').append('<option value="' + (subglacc
                                    .sub_gl_acc_code || '') + '">' + (subglacc
                                    .sub_gl_acc_code || 'No Advance Code') + '- ' + (
                                    subglacc.sub_gl_acc || '') + '</option>');
                            });
                        } else {
                            $('#titleOfAdvance').append(
                                '<option value="" selected>No Data found</option>');
                        }

                        $('#titleOfVendor').empty();
                        $('#titleOfVendor').append('<option value="" disabled>Select</option>');
                        var selectedVendorId = data.purchase_order.vendor_id;
                        var selectedVendorName = '';

                        data.vendor_list.forEach(function(item) {
                            if (item.id === selectedVendorId) {
                                selectedVendorName = item.vendor_company_name;
                                $('#titleOfVendor').append('<option value="' + item.id +
                                    '" selected>' + item.id + '</option>');
                            }
                        });

                        $('#vendor_title').val(selectedVendorName);

                        $('#gl_acc_id').empty();
                        $('#gl_acc_id').append('<option value="" disabled>Select</option>');
                        var selectedGlId = data.purchase_order.gl_acc_code;
                        var selectedGlName = '';

                        data.gl_list.forEach(function(item) {
                            if (item.gl_acc_code === selectedGlId) {
                                selectedGlName = item.gl_acc;
                                $('#gl_acc_id').append('<option value="' + item.gl_acc_code +
                                    '" selected>' + item.gl_acc_code + '</option>');
                            }
                        });

                        $('#gl_title').val(selectedGlName);

                        if (data.lst.isfirst == 1) {
                            $('#po').empty().append(
                                '<option value="" selected>--- Select PO No ---</option>'
                            );

                            $.each(data.lst.list, function(index, item) {
                                $('#po').append('<option value="' + item.po_no + '">' + item
                                    .po_no + '</option>');
                            });
                        } else if (data.lst.isfirst == 0) {
                            var poNo = $('#po').val();
                            $('#po option').each(function() {
                                if ($(this).val() === poNo) {
                                    $(this).remove();
                                }
                            });

                            $('#po').val("");
                        }
                        console.log(data);
                        
 data.purchase_order.products.forEach(function(product) {
                            if (product.total_purchased_price) {
                                TotalUnitPrice += parseInt(product.total_purchased_price);
                            }
                        });
                        $('#po_amnt').val(TotalUnitPrice);

                        function updateAdvanceAmount() {
                            var advancePercentage = parseFloat($('#advanceRequired').val().replace('%',
                                '')) || 0;
                            if (advancePercentage > 100) {
                                advancePercentage = 100;
                            }
                            var poAmount = parseFloat($('#po_amnt').val()) || 0;
                            var advanceAmount = poAmount * (advancePercentage / 100);
                            $('#advanceAmount').val(advanceAmount.toFixed(2));
                        }

                        $('#advanceRequired').on('change', function() {
                            var inputValue = $(this).val();
                            var rowCount = $("#example8 tr").length
                            // alert()
                            for (let index = 0; index < rowCount-2; index++) {
                                let val =  ( $(`[name="items[${index}][unit_price_after_discount]"]`).val() * $(`[name="items[${index}][received_qty]"]`).val()) * (parseFloat( inputValue)/100)
                               
                                $(`[name="items[${index}][total_purchase_price]"]`).val(val)
                            }
                            var numericValue = inputValue.replace(/[^0-9.]/g, '');
                            var parts = numericValue.split('.');
                            if (parts.length > 2) {
                                numericValue = parts[0] + '.' + parts.slice(1).join('');
                            }
                            if (parseFloat(numericValue) > 100) {
                                numericValue = '100';
                            }
                            if (numericValue) {
                                $(this).val(numericValue + '%');
                            } else {
                                $(this).val('');
                            }
                            updateAdvanceAmount();
                        });


                        var poNo = data.po_no;

                        $('.appendrowtable tbody tr').each(function(index) {
                            var $selectProject = $('#proj_lst' + poNo + index);
                            $selectProject.select2();
                            var projectId = data.purchase_order.products[index].project_id;

                            var $selectInstitute = $('#inst_lst' + poNo + index);
                            $selectInstitute.select2();
                            var instituteId = data.purchase_order.products[index].institute_id;

                            var $selectDepartment = $('#dpt_lst' + poNo + index);
                            $selectDepartment.select2();
                            var departmentId = data.purchase_order.products[index]
                                .department_id;

                            var $selectItem = $('#searchInput' + poNo + index);
                            $selectItem.select2();
                            var itemId = data.purchase_order.products[index].item_code;
                            if (itemId) {
                                $selectItem.val(itemId).trigger('change');
                            }

                            calculateTotal();
                        });

                        $('#titleOfAdvance').change(function() {
                            var selectedAdvance = $(this).val();
                            var selectedType = filteredAdvance.find(function(item) {
                                return item.sub_gl_acc_code === selectedAdvance;
                            });

                            if (selectedType) {
                                $('#advance_title').val(selectedType.sub_gl_acc);
                            } else {
                                $('#advance_title').val('');
                            }
                        });
                    },
                    error: function(xhr, status, error) {
                        console.error(error);
                    }
                });
            }



            function calculateTotal() {
                var total_qty_received = 0;
                var total_of_total_purchased_price = 0;

                $('.input1').each(function() {
                    total_qty_received += parseFloat($(this).val()) || 0;
                });
                $('.input4').each(function() {
                    total_of_total_purchased_price += parseFloat($(this).val()) || 0;
                });

                $('#totalInput1').text(total_qty_received);
                $('#totalInput11').val(total_qty_received);

                $('#totalInput2').text(total_of_total_purchased_price);
                $('#totalInput22').val(total_of_total_purchased_price);
            }

            $('#loadDataBtn').on('click', function() {
                loadData();
            });

            $('#SelectAllRow').on('change', function() {
                if ($(this).is(':checked')) {
                    $('.deleteRowbyCheckbox').prop('checked', true);
                } else {
                    $('.deleteRowbyCheckbox').prop('checked', false);
                }
            });

            $('#deleteSelected').on('click', function() {
                const selectedRows = $('.deleteRowbyCheckbox:checked');
                selectedRows.closest('tr').remove();
                $('#SelectAllRow').prop('checked', false);
            });
        });
    </script>

@endsection
