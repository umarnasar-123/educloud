@extends('layout.finance_main')

@section('title', 'FINANCIAL ADVICE')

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

        #loader {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-100%, -100%);
            z-index: 1000;
            background: rgba(255, 255, 255, 0.8);
            padding: 10px;
            border-radius: 5px;
        }

        .spinner-border {
            width: 6rem;
            height: 6rem;
            border: .75em solid currentColor;
            color: #03a9f3 !important;
            border-right-color: transparent;
            border-radius: 50%;
            animation: spinner-border 1.70s linear infinite;
        }

        .fileItem {
            display: grid !important;
            grid-template-columns: auto auto !important;
            align-items: center !important;
            border: 1px solid #ccc !important;
            border-radius: 5px !important;
            padding: 5px 10px !important;
            margin-bottom: 5px !important;
        }

        .fileName {
            overflow: hidden !important;
            white-space: normal !important;
            word-wrap: break-word !important;
            margin-right: 10px !important;
        }

        .p-info {
            margin-bottom: 5px !important;
            font-weight: 500 !important;
        }



        .switch {
            position: relative;
            display: inline-block;
            width: 80px;
            /* Adjusted width for labels */
            height: 34px;
        }

        .switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }

        .slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: #ccc;
            transition: .4s;
            border-radius: 34px;
        }

        .slider:before {
            position: absolute;
            content: "OFF";
            height: 26px;
            width: 26px;
            left: 4px;
            bottom: 4px;
            background-color: white;
            transition: .4s;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: bold;
            color: #f32121;
        }

        input:checked+.slider {
            background-color: #2196F3;
            /* background-color: #04ff00; */

        }

        input:checked+.slider:before {
            transform: translateX(46px);
            /* Adjusted for width and position */
            content: "ON";
            color: #05ab03;
        }

        .label-text {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            font-size: 12px;
            font-weight: bold;
            color: white;
        }

        .label-off {
            left: 12px;
        }

        .label-on {
            right: 12px;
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

    <form method="POST" id="financial_advice" enctype="multipart/form-data" action="">
        @csrf
        <div class="row">
            <div class="col-lg-10 form-wid" style="padding-right: 0; padding-left: 0;">
                <div class="card">

                    <div class="card-body">
                        <div class="tab-content">
                            <div class="tab-pane active" id="home7" role="tabpanel">

                                <div class="form-head mb-2 text-center">
                                    <div class="white-box p-1">
                                        <h4>ACCOUNTS MANAGEMENT SYSTEM</h4>
                                        <h4 class="titlecomp" id="titlecomp"></h4>
                                        <h4>CREATE FINANCIAL ADVICE</h4>
                                    </div>
                                </div>


                                <div class="nav nav-tabs" id="nav-tab" role="tablist"
                                    style="gap: 3px; display: grid !important;grid-template-columns: 1fr 1fr 1fr 1fr 1fr 1fr 1fr !important;  border-block-start: 2px solid #343a40;padding-top: 10px;padding-bottom: 2%;">
                                    {{-- <button class="btn btn-dropbox" type="button">View</button>
                        <button class="btn btn-dropbox" type="button">Edit</button>
                        <button class="btn btn-dropbox" type="button">Delete</button> --}}

                                    <button class="btn btn-dropbox Btn" id="save" type="submit" name="submit_type"
                                        value="save">Save</button>
                                    {{-- <button type="submit" class="btn btn-dropbox  Btn" name="submit_type"
                                            value="save_as_draft">Save
                                            as Draft</button> --}}
                                    <button type="button" id="print" onclick="print_pdf()"
                                        class="btn btn-dropbox Btn nav-link button" disabled>Print</button>
                                    <button id="view" type="button" class="btn btn-primary">Listing</button>
                                    <button id="form" type="button" class="btn btn-primary">Form</button>
                                    {{-- <button class="btn btn-dropbox" type="button">Prepaid By</button>
                            <button class="btn btn-dropbox" type="button">Verified By</button> --}}
                                    {{-- <button class="btn btn-dropbox" type="button">Approved By HOD</button> --}}
                                    {{-- <button class="btn btn-dropbox" type="button">Submit</button>
                        <button class="btn btn-dropbox" type="button">Verified by Store</button>
                        <button class="btn btn-dropbox" type="button">Submit for inspection</button>
                        <button class="btn btn-dropbox" type="button">Verified by Tech.Dept</button>
                        <button class="btn btn-dropbox" type="button">Approved by Admin</button> --}}
                                </div>
                                <div class="financial_advice">


                                    <div class="container mb-3 justify-content-center border pt-0 py-2 rounded row-with-shadow"
                                        style="border-inline: 9px solid #16365c !important;">
                                        <div class="row justify-content-center align-items-center g-2">
                                            <div class="col-md-4">
                                                <div class="form-group">

                                                    <label class="mb-0 font-weight-bold">FA No.</label>

                                                    <div class="input-group mb-0 form-input">
                                                        <input type="text" class="form-control custom-placeholder"
                                                            placeholder="FA No." id="fa_no" name="fa_no" 
                                                            id="form-input" value="{{ $fa_no }}"
                                                            style="border: 2px solid #c1c1c1;height: 32px !important;">
                                                    </div>

                                                </div>
                                            </div>

                                            <div class="col-md-4">

                                                <label class="mb-0 font-weight-bold">Fetch Data by Created GRN No.</label>
                                                <div class= "form-group" style="display: inline-table;">

                                                    <div class="input-group mb-0">
                                                        <select class="form-select custom-select select2"
                                                            style="max-width: 70px !important" id="grn" name="grn"
                                                            style="border: 2px solid #c1c1c1;height: 32px !important;">
                                                            <option value="" selected>--- Select GRN No ---</option>
                                                            @foreach ($goodsReceivedNote as $val)
                                                                <option value="{{ $val->grn_no }}">{{ $val->grn_no }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                                <button class="btn btn-success" type="button"
                                                    id="enter">Enter</button>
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

                                    <div class="row mb-2 align-items-center border py-2 rounded row-with-shadow"
                                        style="border-block: 9px solid #16365c !important;">
                                        <div class="col-md-1" style="padding-left: 10px;padding-right: 0;">
                                            <h6 class="mb-0 font-weight-bold">Company</h6>
                                        </div>
                                        <div class="col-md-3">
                                            @php
                                                $company_list = DB::select('select * from acc_companies');
                                            @endphp
                                            <select class="form-select custom-select select2 form-select2 submitted"
                                                id="comp_code" name="company_code">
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

                                        <div class="col-md-8">
                                            <input type="text" placeholder="Company Title" id="company_title"
                                                class="form-control" disabled>
                                        </div>

                                        <div class="col-sm-1">
                                            <h6 class="mb-0 font-weight-bold">Title Of Vendor</h6>
                                        </div>

                                        <div class="col-sm-3">

                                            <select class="form-select custom-select select2 form-select2 submitted"
                                                id="titleOfVendor" name="vendor_id">
                                                <option value="">--------- Select ---------</option>
                                            </select>

                                        </div>

                                        <div class="col-md-8">

                                            <input type="text" placeholder="Vendor Title" id="vendor_title"
                                                class="form-control" disabled>

                                        </div>
                                        <div class="col-sm-5">
                                            <h6 class="mb-0 font-weight-bold">Total Amount After Deducting Advance Amount
                                            </h6>
                                        </div>
                                        <div class="col-md-6">
                                            {{-- <label class="switch">
                                                <input type="checkbox" id="onOffSwitch">
                                                <span class="slider"></span>
                                            </label>
                                            <div class="d-none">
                                                <input type="number" id="switchValue" name="srb_tax" value="0">
                                            </div> --}}
                                            <input type="text"
                                                placeholder="Total Amount After Deducting Advance Amount" id="totalInput4"
                                                class="form-control" readonly>

                                        </div>
                                        <div class="col-sm-2">
                                            <h6 class="mb-0 font-weight-bold">Upload Invoice</h6>
                                        </div>
                                        <div class="col-md-4">
                                          
                                            <input  type="file" accept=".pdf" name="invoice_doc" class="form-control">

                                        </div>
                                    </div>

                                    <div class="table-responsive table-height scrollit m-t-20">
                                        <div align="left">
                                            <button type="button" id="deleteSelected"
                                                class="btn btn-dribbble submitted"><svg xmlns="http://www.w3.org/2000/svg"
                                                    style="margin-right: 3px;" width="16" height="16"
                                                    fill="currentColor" class="bi bi-trash" viewBox="0 0 16 16">
                                                    <path
                                                        d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5Zm2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5Zm3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0V6Z" />
                                                    <path
                                                        d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1v1ZM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4H4.118ZM2.5 3h11V2h-11v1Z" />
                                                </svg>Delete
                                            </button>
                                        </div>
                                        <table id="example9"
                                            class=" display nowrap table table-hover table-responsive table-striped table-bordered"
                                            style="width:100%">
                                            <thead>
                                                <tr>
                                                    <th style="text-align:center;"> <input type="checkbox"
                                                            id="SelectAllRow">
                                                    </th>
                                                    <th>LOI No.</th>
                                                    <th>RFQ No.</th>
                                                    <th>GRN No.</th>
                                                    <th>PO No.</th>
                                                    <th>Invoice No.</th>
                                                    <th>Delivery Date.</th>
                                                    <th>Invoice Date.</th>
                                                    <th>Expense Account</th>
                                                    <th>Project</th>
                                                    <th>institute</th>
                                                    <th>Department</th>
                                                    <th>Item Code</th>
                                                    <th>Title Of Item</th>
                                                    <th>Measurement of Unit</th>
                                                    <th>Qty</th>
                                                    <th>Unit/Qty Price</th>
                                                    <th>Total Purchased Amount</th>
                                                    <th>Descriptions</th>
                                                </tr>
                                            </thead>

                                            <tbody>
                                                <tr>

                                                </tr>
                                            </tbody>

                                            <tfoot style="color: white; background: #333f4f;line-height: 5px;">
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
                                                    <th></th>
                                                    <th></th>
                                                    <th></th>
                                                    <th></th>
                                                    <th></th>
                                                    <th>Total</th>
                                                    <th id="totalInput1"></th>
                                                    <th></th>
                                                </tr>
                                            </tfoot>
                                        </table>

                                        <input type="hidden" name="totalInput1" id="totalInput11">
                                    </div>
                                    <div class="p-1">
                                        <h4 class="text-center title font-weight-bold">Less: Advance Paid:</h4>
                                    </div>

                                    <div class="table-responsive scrollit m-t-20">
                                        <table id="example10"
                                            class=" display nowrap table table-hover table-responsive table-striped table-bordered"
                                            style="width:100%">
                                            <thead>
                                                <tr>
                                                    <th style="text-align:center;">
                                                    </th>
                                                    <th>RAPV No.</th>
                                                    <th>PO No.</th>
                                                    <th>Title Of Advance</th>
                                                    <th>Project</th>
                                                    <th>institute</th>
                                                    <th>Department</th>
                                                    <th>Item</th>
                                                    <th>Sub GL Code</th>
                                                    <th>Sub GL Account</th>
                                                    <th>Quantity</th>
                                                    <th>Unit Price After Discount</th>
                                                    <th>Total Advance Amount</th>
                                                    <th>Description </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                </tr>
                                            </tbody>
                                            <tfoot style="color: white; background: #333f4f;line-height: 1px;">
                                                <tr>
                                                    <th colspan="12">Total</th>
                                                    <th id="totalInput2"></th>
                                                    <th></th>
                                                </tr>
                                                <tr>
                                                    <th colspan="12">Total Amount Payable after advance paid before
                                                        Withholding Tax</th>
                                                    <th id="totalInput3"></th>
                                                    <th></th>
                                                </tr>
                                            </tfoot>
                                        </table>

                                    </div>
                                </div>
                                <div class="card show_table" style="display: none">

                                    <div class="card-body">
                                        <h4 class="card-title"></h4>
                                        <h6 class="card-subtitle"></h6>
                                        <div class="table-responsive  scrollitm-t-40">
                                            <table id="table1"
                                                class="display nowrap text-center table table-hover table-striped table-bordered"
                                                cellspacing="0" width="100%">

                                                <thead>
                                                    <tr>
                                                        <th>S.No.</th>
                                                        <th>FA No.</th>
                                                        <th>Posting Date</th>
                                                        <th>Company</th>
                                                        <th>Title Of Vendor</th>
                                                        <th>Status</th>
                                                        <th>Remarks by Finance Department</th>
                                                        <th>Action</th>

                                                        {{-- <th>Srb Tax</th> --}}

                                                    </tr>
                                                </thead>

                                                <tbody>

                                                    @php
                                                        $count = 1;
                                                    @endphp

                                                    @foreach ($financialAdvice as $key => $item)
                                                        <tr id="row_{{ $item->fa_no }}">
                                                            <td>
                                                                <a target="_blank"
                                                                    href="/pdf/financialadvice/{{ $item->fa_no }}">
                                                                    <i style="color: #3a825f;"
                                                                        class="fas fa-print mr-4"></i>
                                                                </a>{{ $count }}
                                                            </td>
                                                            <td>{{ $item->fa_no }}</td>
                                                            <td>{{ $item->posting_date }}</td>
                                                            <td>{{ $item->company_code }}</td>
                                                            <td>{{ $item->vendor_company_name }} - {{ $item->vendor_id }}
                                                            </td>
                                                            <td>

                                                                @if ($item->status == 'reject')
                                                                    <a href="#" class="btn btn-danger">Revert</a>
                                                                @else
                                                                    <a href="#"
                                                                        class="btn btn-success">Submitted</a>
                                                                @endif
                                                            </td>

                                                            <td>{{ $item->remarks_by_fd }}</td>

                                                            <td>
                                                                @if ($item->status == 'reject')
                                                                    <button type="button" class="btn btn-danger"
                                                                        onclick="delete_fa({{ $item->fa_no }})">Delete</button>
                                                                        @endif
                                                    </td>


                                                    {{-- <td>{{ $item->type_name }} - {{ $item->inventory_type_code }}</td> --}}
                                                    {{-- <td>
                                                                @if (isset($item->srb_tax) && $item->srb_tax == 1)
                                                                    <span style="font-size: 13px; font-weight: 600;"
                                                                        class="badge badge-success">Enable</span>
                                                                @elseif(isset($item->srb_tax) && $item->srb_tax == 0)
                                                                    <span style="font-size: 13px; font-weight: 600;"
                                                                        class="badge badge-danger">Disable</span>
                                                                @endif

                                                            </td> --}}
                                                    {{-- <td>{{ $item->invoice_date }}</td>
                                                            <td>{{ $item->delivery_date }}</td> --}}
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

            <div class="col-lg-2 doc form-width" style="padding-right: 0;">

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





                {{--   <div class="card" id="yourDivId" style="margin-bottom: 0;max-height: 100%;">
                    <!-- Letter Of Indent -->
                    <div class="card auto-adjust" style="margin-bottom: 0;">
                        <div class="p-1" style="background: #333f4f; color: white;">
                            <h5 class="text-center title font-weight-bold" style="margin: 0px">Letter Of Indent</h5>
                        </div>
                        <div class="overflow-auto">
                            <div class="card-body" style="padding-bottom: 12px;">
                                <ul id="letterOfIndentFileList" class="list-unstyled"></ul>
                                <div class="row" style="display: inline-block;">
                                    <span id="addLetterOfIndentFileBtn" type="button" class="badge badge-primary"><i
                                            class="fa fa-plus-circle" style="margin-right: 3px;"></i>Add File</span>
                                    <span id="removeLetterOfIndentFilesBtn" type="button"
                                        class="badge badge-danger">Remove</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Purchase Order -->
                    <div class="card auto-adjust" style="margin-bottom: 0;">
                        <div class="p-1" style="background: #333f4f; color: white;">
                            <h5 class="text-center title font-weight-bold" style="margin: 0px">Purchase Order</h5>
                        </div>
                        <div class="overflow-auto">
                            <div class="card-body" style="padding-bottom: 12px;">
                                <ul id="purchaseOrderFileList" class="list-unstyled"></ul>
                                <div class="row" style="display: inline-block;">
                                    <span id="addPurchaseOrderFileBtn" type="button" class="badge badge-primary"><i
                                            class="fa fa-plus-circle" style="margin-right: 3px;"></i>Add File</span>
                                    <span id="removePurchaseOrderFilesBtn" type="button"
                                        class="badge badge-danger">Remove</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Request for Quotation -->
                    <div class="card auto-adjust" style="margin-bottom: 0;">
                        <div class="p-1" style="background: #333f4f; color: white;">
                            <h5 class="text-center title font-weight-bold" style="margin: 0px">Request for Quotation</h5>
                        </div>
                        <div class="overflow-auto">
                            <div class="card-body" style="padding-bottom: 12px;">
                                <ul id="requestForQuotationFileList" class="list-unstyled"></ul>
                                <div class="row" style="display: inline-block;">
                                    <span id="addRequestForQuotationFileBtn" type="button"
                                        class="badge badge-primary"><i class="fa fa-plus-circle"
                                            style="margin-right: 3px;"></i>Add File</span>
                                    <span id="removeRequestForQuotationFilesBtn" type="button"
                                        class="badge badge-danger">Remove</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Received Quotation -->
                    <div class="card auto-adjust" style="margin-bottom: 0;">
                        <div class="p-1" style="background: #333f4f; color: white;">
                            <h5 class="text-center title font-weight-bold" style="margin: 0px">Received Quotation</h5>
                        </div>
                        <div class="overflow-auto">
                            <div class="card-body" style="padding-bottom: 12px;">
                                <ul id="receivedQuotationFileList" class="list-unstyled"></ul>
                                <div class="row" style="display: inline-block;">
                                    <span id="addReceivedQuotationFileBtn" type="button" class="badge badge-primary"><i
                                            class="fa fa-plus-circle" style="margin-right: 3px;"></i>Add File</span>
                                    <span id="removeReceivedQuotationFilesBtn" type="button"
                                        class="badge badge-danger">Remove</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Email of RFQ -->
                    <div class="card auto-adjust" style="margin-bottom: 0;">
                        <div class="p-1" style="background: #333f4f; color: white;">
                            <h5 class="text-center title font-weight-bold" style="margin: 0px">Email of RFQ</h5>
                        </div>
                        <div class="overflow-auto">
                            <div class="card-body" style="padding-bottom: 12px;">
                                <ul id="emailOfRFQFileList" class="list-unstyled"></ul>
                                <div class="row" style="display: inline-block;">
                                    <span id="addEmailOfRFQFileBtn" type="button" class="badge badge-primary"><i
                                            class="fa fa-plus-circle" style="margin-right: 3px;"></i>Add File</span>
                                    <span id="removeEmailOfRFQFilesBtn" type="button"
                                        class="badge badge-danger">Remove</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Comparative Statement -->
                    <div class="card auto-adjust" style="margin-bottom: 0;">
                        <div class="p-1" style="background: #333f4f; color: white;">
                            <h5 class="text-center title font-weight-bold" style="margin: 0px">Comparative Statement</h5>
                        </div>
                        <div class="overflow-auto">
                            <div class="card-body" style="padding-bottom: 12px;">
                                <ul id="comparativeStatementFileList" class="list-unstyled"></ul>
                                <div class="row" style="display: inline-block;">
                                    <span id="addComparativeStatementFileBtn" type="button"
                                        class="badge badge-primary"><i class="fa fa-plus-circle"
                                            style="margin-right: 3px;"></i>Add File</span>
                                    <span id="removeComparativeStatementFilesBtn" type="button"
                                        class="badge badge-danger">Remove</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Minutes of Purchase Committee -->
                    <div class="card auto-adjust" style="margin-bottom: 0;">
                        <div class="p-1" style="background: #333f4f; color: white;">
                            <h5 class="text-center title font-weight-bold" style="margin: 0px">Minutes of Purchase
                                Committee</h5>
                        </div>
                        <div class="overflow-auto">
                            <div class="card-body" style="padding-bottom: 12px;">
                                <ul id="minutesOfPurchaseCommitteeFileList" class="list-unstyled"></ul>
                                <div class="row" style="display: inline-block;">
                                    <span id="addMinutesOfPurchaseCommitteeFileBtn" type="button"
                                        class="badge badge-primary"><i class="fa fa-plus-circle"
                                            style="margin-right: 3px;"></i>Add File</span>
                                    <span id="removeMinutesOfPurchaseCommitteeFilesBtn" type="button"
                                        class="badge badge-danger">Remove</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Quality Checking Report-->
                    <div class="card auto-adjust" style="margin-bottom: 0;">
                        <div class="p-1" style="background: #333f4f; color: white;">
                            <h5 class="text-center title font-weight-bold" style="margin: 0px">Quality Checking Report
                            </h5>
                        </div>
                        <div class="overflow-auto">
                            <div class="card-body" style="padding-bottom: 12px;">
                                <ul id="qualityCheckingReportFileList" class="list-unstyled"></ul>
                                <div class="row" style="display: inline-block;">
                                    <span id="addqualityCheckingReportFileBtn" type="button"
                                        class="badge badge-primary"><i class="fa fa-plus-circle"
                                            style="margin-right: 3px;"></i>Add File</span>
                                    <span id="removequalityCheckingReportFilesBtn" type="button"
                                        class="badge badge-danger">Remove</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Goods Received Note -->
                    <div class="card auto-adjust" style="margin-bottom: 0;">
                        <div class="p-1" style="background: #333f4f; color: white;">
                            <h5 class="text-center title font-weight-bold" style="margin: 0px">Goods Received Note</h5>
                        </div>
                        <div class="overflow-auto">
                            <div class="card-body" style="padding-bottom: 12px;">
                                <ul id="goodsReceivedNoteFileList" class="list-unstyled"></ul>
                                <div class="row" style="display: inline-block;">
                                    <span id="addgoodsReceivedNoteFileBtn" type="button" class="badge badge-primary"><i
                                            class="fa fa-plus-circle" style="margin-right: 3px;"></i>Add File</span>
                                    <span id="removegoodsReceivedNoteFilesBtn" type="button"
                                        class="badge badge-danger">Remove</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Purchase Return -->
                    <div class="card auto-adjust" style="margin-bottom: 0;">
                        <div class="p-1" style="background: #333f4f; color: white;">
                            <h5 class="text-center title font-weight-bold" style="margin: 0px">Purchase Return</h5>
                        </div>
                        <div class="overflow-auto">
                            <div class="card-body" style="padding-bottom: 12px;">
                                <ul id="purchaseReturnFileList" class="list-unstyled"></ul>
                                <div class="row" style="display: inline-block;">
                                    <span id="addpurchaseReturnFileBtn" type="button" class="badge badge-primary"><i
                                            class="fa fa-plus-circle" style="margin-right: 3px;"></i>Add File</span>
                                    <span id="removepurchaseReturnFilesBtn" type="button"
                                        class="badge badge-danger">Remove</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Invoice -->
                    <div class="card auto-adjust" style="margin-bottom: 0;">
                        <div class="p-1" style="background: #333f4f; color: white;">
                            <h5 class="text-center title font-weight-bold" style="margin: 0px">Invoice</h5>
                        </div>
                        <div class="overflow-auto">
                            <div class="card-body" style="padding-bottom: 12px;">
                                <ul id="invoiceFileList" class="list-unstyled"></ul>
                                <div class="row" style="display: inline-block;">
                                    <span id="addinvoiceFileBtn" type="button" class="badge badge-primary"><i
                                            class="fa fa-plus-circle" style="margin-right: 3px;"></i>Add File</span>
                                    <span id="removeinvoiceFilesBtn" type="button"
                                        class="badge badge-danger">Remove</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Delivery Challan -->
                    <div class="card auto-adjust" style="margin-bottom: 0;">
                        <div class="p-1" style="background: #333f4f; color: white;">
                            <h5 class="text-center title font-weight-bold" style="margin: 0px">Delivery Challan</h5>
                        </div>
                        <div class="overflow-auto">
                            <div class="card-body" style="padding-bottom: 12px;">
                                <ul id="deliveryChallanFileList" class="list-unstyled"></ul>
                                <div class="row" style="display: inline-block;">
                                    <span id="adddeliveryChallanFileBtn" type="button" class="badge badge-primary"><i
                                            class="fa fa-plus-circle" style="margin-right: 3px;"></i>Add File</span>
                                    <span id="removedeliveryChallanFilesBtn" type="button"
                                        class="badge badge-danger">Remove</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Advance Payment -->
                    <div class="card auto-adjust" style="margin-bottom: 0;">
                        <div class="p-1" style="background: #333f4f; color: white;">
                            <h5 class="text-center title font-weight-bold" style="margin: 0px">Advance Payment</h5>
                        </div>
                        <div class="overflow-auto">
                            <div class="card-body" style="padding-bottom: 12px;">
                                <ul id="advancePaymentFileList" class="list-unstyled"></ul>
                                <div class="row" style="display: inline-block;">
                                    <span id="addadvancePaymentFileBtn" type="button" class="badge badge-primary"><i
                                            class="fa fa-plus-circle" style="margin-right: 3px;"></i>Add File</span>
                                    <span id="removeadvancePaymentFilesBtn" type="button"
                                        class="badge badge-danger">Remove</span>
                                </div>
                            </div>
                        </div>
                    </div> 

                </div> --}}

            </div>

        </div>
    </form>



    <div id="loader" style="display:none;">
        <div class="spinner-border" role="status">
            <span class="sr-only">Loading...</span>
        </div>
    </div>
    <script>
        function delete_fa(id)
        // alert('hi')
        {

            $.ajax({
                type: "GET",

                url: "{{ url('delete-fa') }}/" + id,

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
                        $("#row_" + id).remove();
                        // $('.submitted').prop('disabled', true);
                        
                    }
                }
            });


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

    <script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- Include select2 CSS and JS files -->
    {{-- <link href="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/js/select2.min.js"></script> --}}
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
        //submit form
        //-----------------------------------------------------------------------
        $("#save").click(function() {

            $('#saved_as').val('active');
            var formData = new FormData($("#financial_advice")[0]);
            var url =
                "{{ route('submit-fa') }}"; // the script where you handle the form input.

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
        //-----------------------------------------------------------------------

        function print_pdf() {

            var fa_no = $('#fa_no').val();
            //alert(fa_no);

            var url = '/pdf/financialadvice/' + fa_no;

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

                    swal.fire('Financial Advice Downloaded',
                        data.message, "success");
                    var blob = new Blob([data], {
                        type: 'application/pdf'
                    });

                    var link = document.createElement('a');
                    link.href = window.URL.createObjectURL(blob);
                    link.download = 'fa.pdf';
                    // Append the link to the document body and trigger the click event to initiate download
                    document.body.appendChild(link);
                    link.click();
                    // Remove the link from the document body
                    document.body.removeChild(link);

                    console.log(data)
                }
            })
        }

        jQuery('button#view').click(function() {
            jQuery('.financial_advice').hide();
            jQuery('.doc').hide();
            jQuery('.form-width').remove('col-lg-2');
            jQuery('.form-wid').addClass('col-lg-12');
            jQuery('.show_table').show()
            jQuery(this).hide();
            jQuery('#form').show().removeClass('d-none');
            jQuery('#save').hide();
            jQuery('#print').hide();

        });

        jQuery('button#form').click(function() {
            jQuery('.financial_advice').show();
            jQuery('.doc').show();
            jQuery('#save').show();
            jQuery('#print').show();
            jQuery('.form-width').addClass('col-lg-2');
            jQuery('.form-wid').removeClass('col-lg-12');
            jQuery('.show_table').hide()
            jQuery(this).hide();
            jQuery('button#view').show();
        });

        document.addEventListener('DOMContentLoaded', function() {
            var today = new Date().toISOString().split('T')[0];
            document.getElementById('datePicker').value = today;
        });

        var isfirst = 1;
        List = [];

        $(document).ready(function() {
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
                    let myArray = ["SNO", "FA NO", "CREATED DATE", "COMPANY CODE", 'VENDOR'];
                    let lastIndex = -1;
                    this.api().columns().every(function(index) {
                        if (myArray[index] == 'Action' || index == 5 || index == 6  || index == 7)  {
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
            $('#form').addClass('d-none');

            $('#onOffSwitch').change(function() {
                if ($(this).is(':checked')) {
                    $('#switchValue').val('1');
                } else {
                    $('#switchValue').val('0');
                }

                // // Optionally, you can submit the value here or perform any action you want
                console.log($('#switchValue').val());
            });

            $('#create_form').click(function() {
                window.location.href = "{{ route('createfinancialadvice') }}";
            });

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            // $(document).on('click', '#mergePDFButton', function() {
            //     var selectedFiles = [];
            //     $('.fileCheckbox:checked').each(function() {
            //         selectedFiles.push($(this).val());
            //     });

            //     if (selectedFiles.length > 0) {
            //         mergePDF(selectedFiles);
            //     } else {
            //         alert('Please select at least one file to merge.');
            //     }
            // });

            // function mergePDF(selectedFiles) {
            //     $.ajax({
            //         type: 'POST',
            //         url: "{{ route('fa-pdf_merger') }}",
            //         data: {
            //             files: selectedFiles
            //         },
            //         dataType: 'json',
            //         success: function(response) {
            //             if (response.status) {
            //                 console.log('PDF merged successfully.');
            //             } else {
            //                 console.log('PDF merge failed.');
            //             }
            //         },
            //         error: function(xhr, status, error) {
            //             console.error('Error:', error);
            //         }
            //     });
            // }

            // function checkFileName(fileInput, prefix) {
            //     var fileName = fileInput.val().split('\\').pop();
            //     var fileExtension = fileName.split('.').pop().toLowerCase();
            //     return fileName.toLowerCase().startsWith(prefix.toLowerCase()) && fileExtension === 'pdf';
            // }

            // function removeFileItem(fileItem) {
            //     fileItem.remove();
            // }

            // function showAlert(message) {
            //     Swal.fire({
            //         icon: 'error',
            //         title: 'Error',
            //         text: message
            //     });
            // }

            // function setupAddFileButton(addBtnId, fileListId, fileClass, prefix, documentName) {
            //     $('#' + addBtnId).on('click', function() {
            //         var fileInput = $(
            //             '<input type="file" name="upload_file[]" accept=".pdf" class="form-control-file mb-2 fileInput ' +
            //             fileClass + '">');
            //         var fileListItem = $(
            //             '<li style="padding-bottom: 8px;display: flow;" class="fileItem"></li>');
            //         var checkbox = $('<input type="checkbox" class="fileCheckbox">');

            //         fileListItem.append(fileInput);
            //         fileListItem.append(checkbox);

            //         $('#' + fileListId).append(fileListItem);
            //     });

            //     $('#' + fileListId).on('change', '.fileInput', function() {
            //         var fileInput = $(this);
            //         var fileName = fileInput.val().split('\\').pop();
            //         var isValid = false;

            //         if (fileInput.hasClass(fileClass)) {
            //             isValid = checkFileName(fileInput, prefix);
            //         }

            //         if (isValid) {
            //             $(this).parent().append('<span class="fileName" style="font-weight: 500;">' +
            //                 fileName + '</span>');
            //             $(this).hide();
            //             $(this).siblings('.removeFileBtn').show();
            //         } else {
            //             $(this).parent().find('.fileName').remove(); // Remove previous error message
            //             if (fileInput.attr('accept') === '.pdf') {
            //                 showAlert('Please select a PDF file for ' + documentName + '.');
            //             } else {
            //                 showAlert('Please select a file starting with "' + documentName + '".');
            //             }
            //             $(this).val('');
            //         }
            //     });
            // }

            // function setupRemoveFileButton(removeBtnId, fileListId) {
            //     $('#' + removeBtnId).on('click', function() {
            //         $('#' + fileListId).find('.fileItem').each(function() {
            //             var checkbox = $(this).find('.fileCheckbox');
            //             if (checkbox.prop('checked')) {
            //                 removeFileItem($(this));
            //             }
            //         });
            //     });
            // }

            // setupRemoveFileButton('removeRequestForQuotationFilesBtn', 'requestForQuotationFileList');
            // setupRemoveFileButton('removeReceivedQuotationFilesBtn', 'receivedQuotationFileList');
            // setupRemoveFileButton('removeEmailOfRFQFilesBtn', 'emailOfRFQFileList');
            // setupRemoveFileButton('removeComparativeStatementFilesBtn', 'comparativeStatementFileList');
            // setupRemoveFileButton('removeMinutesOfPurchaseCommitteeFilesBtn', 'minutesOfPurchaseCommitteeFileList');
            // setupRemoveFileButton('removeLetterOfIndentFilesBtn', 'letterOfIndentFileList');
            // setupRemoveFileButton('removePurchaseOrderFilesBtn', 'purchaseOrderFileList');
            // setupRemoveFileButton('removeQualityCheckingReportFilesBtn', 'qualityCheckingReportFileList');
            // setupRemoveFileButton('removeGoodsReceivedNoteFilesBtn', 'goodsReceivedNoteFileList');
            // setupRemoveFileButton('removePurchaseReturnFilesBtn', 'purchaseReturnFileList');
            // setupRemoveFileButton('removeInvoiceFilesBtn', 'invoiceFileList');
            // setupRemoveFileButton('removeDeliveryChallanFilesBtn', 'deliveryChallanFileList');
            // setupRemoveFileButton('removeAdvancePaymentFilesBtn', 'advancePaymentFileList');

            // setupAddFileButton('addLetterOfIndentFileBtn', 'letterOfIndentFileList', 'letterOfIndentFile',
            //     'letter_of_indent', 'letter_of_indent');
            // setupAddFileButton('addPurchaseOrderFileBtn', 'purchaseOrderFileList', 'purchaseOrderFile',
            //     'purchase_order', 'purchase_order');
            // setupAddFileButton('addRequestForQuotationFileBtn', 'requestForQuotationFileList',
            //     'requestForQuotationFile', 'request_for_quotation', 'request_for_quotation');
            // setupAddFileButton('addReceivedQuotationFileBtn', 'receivedQuotationFileList', 'receivedQuotationFile',
            //     'received_quotation', 'received_quotation');
            // setupAddFileButton('addEmailOfRFQFileBtn', 'emailOfRFQFileList', 'emailOfRFQFile', 'email_of_rfq',
            //     'email_of_rfq');
            // setupAddFileButton('addComparativeStatementFileBtn', 'comparativeStatementFileList',
            //     'comparativeStatementFile', 'comparative_statement', 'comparative_statement');
            // setupAddFileButton('addMinutesOfPurchaseCommitteeFileBtn', 'minutesOfPurchaseCommitteeFileList',
            //     'minutesOfPurchaseCommitteeFile', 'minutes_of_purchase_comittee',
            //     'minutes_of_purchase_comittee');
            // setupAddFileButton('addQualityCheckingReportFileBtn', 'qualityCheckingReportFileList',
            //     'qualityCheckingReportFile',
            //     'quality_checking_report', 'quality_checking_report');
            // setupAddFileButton('addGoodsReceivedNoteFileBtn', 'goodsReceivedNoteFileList', 'goodsReceivedNoteFile',
            //     'goods_received_note', 'goods_received_note');
            // setupAddFileButton('addPurchaseReturnFileBtn', 'purchaseReturnFileList', 'purchaseReturnFile',
            //     'purchase_return', 'purchase_return');
            // setupAddFileButton('addInvoiceFileBtn', 'invoiceFileList', 'invoiceFile',
            //     'invoice', 'invoice');
            // setupAddFileButton('addDeliveryChallanFileBtn', 'deliveryChallanFileList', 'deliveryChallanFile',
            //     'delivery_challan', 'delivery_challan');
            // setupAddFileButton('addAdvancePaymentFileBtn', 'advancePaymentFileList', 'advancePaymentFile',
            //     'advance_payment', 'advance_payment');


            // async function fetchData() {
            //     // const rfp = $('#rfp').val();
            //     const grnNo = $('#grn').val();
            //     try {
            //         const response = await fetch('/get-request-for-quotation-data', {
            //             method: 'POST',
            //             headers: {
            //                 'Content-Type': 'application/json',
            //                 'X-CSRF-TOKEN': '{{ csrf_token() }}'
            //             },
            //             body: JSON.stringify({
            //                 grnNo: grnNo
            //             })
            //         });

            //         if (!response.ok) {
            //             throw new Error(`${response.status}: ${response.statusText}`);
            //         }

            //         const data = await response.json();
            //         const grn = data.grn;

            //         if (grn && grn.length > 0) {
            //             grn.forEach(item => {
            //                 let loiListHtml = '';

            //                 item.items.forEach(loiItem => {
            //                     loiListHtml += `
        //             <div style="text-align: center; margin-bottom: 5px;">
        //                 <button type="button" style="padding: 1px 12px 1px 12px;" class="btn btn-primary view-details-btn" data-po="${loiItem.po_no}">
        //                     View PO No: ${loiItem.po_no}
        //                 </button>
        //             </div>`;
            //                 });

            //                 const cardHtml = `
        //         <div class="card">
        //             <button type="button" style="padding: 1px 12px 1px 12px;" class="btn btn-info view-grn-details-btn" data-grn="${item.grn_no}">
        //                 View GRN No: ${item.grn_no}
        //             </button>
        //             ${loiListHtml}
        //         </div>`;

            //                 $('#cardContainer').append(cardHtml);
            //             });
            //         } else {
            //             console.log("No data found.");
            //         }
            //     } catch (error) {
            //         console.error('Error:', error);
            //     }
            // }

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

            // function updateMaxHeight() {
            //     var tableHeight = $('.table-height').height();
            //     console.log(tableHeight);
            //     var additionalHeight = 2000;
            //     var numElements = $('.auto-adjust').length;
            //     var Height = tableHeight + additionalHeight;
            //     var adjustedHeight = Math.floor(Height / numElements);
            //     var remainder = Height % numElements;

            //     $('.auto-adjust').each(function(index) {
            //         var finalHeight = adjustedHeight;
            //         if (index === 0) {
            //             finalHeight += remainder;
            //         }
            //         $(this).css('height', finalHeight + 'px');
            //     });
            // }
            // $(window).on('load', function() {
            //     updateMaxHeight();
            // });

            // $(window).on('resize', function() {
            //     updateMaxHeight();
            // });

            // function FileManager() {
            //                 this.uniqueFiles = {};
            //             }

            // FileManager.prototype.processVouchers = function(vouchers) {
            //                 var self = this;

            //                 var fileTypeToListId = {
            //                     'letter_of_indent': 'letterOfIndentFileList',
            //                     'comparative_statement': 'comparativeStatementFileList',
            //                     'purchase_order': 'purchaseOrderFileList',
            //                     'request_for_quotation': 'requestForQuotationFileList',
            //                     'received_quotation': 'receivedQuotationFileList',
            //                     'email_of_rfq': 'emailOfRFQFileList',
            //                     'minutes_of_purchase_comittee': 'minutesOfPurchaseCommitteeFileList',
            //                     'quality_checking_report': 'qualityCheckingReportFileList', // Added file type
            //                     'goods_received_note': 'goodsReceivedNoteFileList', // Added file type
            //                     'purchase_return': 'purchaseReturnFileList', // Added file type
            //                     'invoice': 'invoiceFileList', // Added file type
            //                     'delivery_challan': 'deliveryChallanFileList', // Added file type
            //                     'advance_payment': 'advancePaymentFileList' // Added file type
            //                 };

            //                 vouchers.forEach(function(voucher) {
            //                     if (voucher.file) {
            //                         var files = voucher.file.split(',');

            //                         files.forEach(function(file) {
            //                             var lowerCaseFile = file.toLowerCase()
            //                                 .trim();

            //                             Object.keys(fileTypeToListId).forEach(
            //                                 function(fileType) {
            //                                     if (lowerCaseFile.startsWith(
            //                                             fileType)) {
            //                                         var listId =
            //                                             fileTypeToListId[
            //                                                 fileType];

            //                                         if (!self.uniqueFiles[
            //                                                 fileType]) {
            //                                             self.uniqueFiles[
            //                                                     fileType] =
            //                                                 new Set();
            //                                         }

            //                                         if (!self.uniqueFiles[
            //                                                 fileType].has(
            //                                                 lowerCaseFile)) {
            //                                             var listItem =
            //                                                 '<li style="padding-bottom: 8px;display: flow;" class="fileItem">' +
            //                                                 '<input type="checkbox" class="fileCheckbox" value="' +
            //                                                 file + '">' +
            //                                                 '<span class="viewButton badge badge badge-cyan" type="button" data-file="' +
            //                                                 file +
            //                                                 '"><i class="fa fa-eye"></i> View</span>' +
            //                                                 '<span style="max-width: 102px;">' +
            //                                                 file +
            //                                                 '</span>' +
            //                                                 '<input type="hidden" accept=".pdf" name="fetch_files[]" class="fileNameInput" value="' +
            //                                                 file + '">' +
            //                                                 '</li>';

            //                                             $('#' + listId).append(
            //                                                 listItem);
            //                                             self.uniqueFiles[
            //                                                 fileType].add(
            //                                                 lowerCaseFile);
            //                                         }
            //                                     }
            //                                 });
            //                         });
            //                     }
            //                     // else {
            //                     //     swal.fire("File Error",
            //                     //         "The 'GRN No.' does not have files.", "info");
            //                     // }
            //                 });
            //             };

            // Usage of FileManager
            //  var fileManager = new FileManager();
            //             fileManager.processVouchers(data.goods_received_note_voucher);

            //             $(document).on('click', '.viewButton', function() {
            //                 var fileName = $(this).data('file');
            //                 const baseUrl = "{{ asset('/public/goods_received_note') }}";
            //                 var fileUrl = `${baseUrl}/${fileName}`;

            //                 if (fileName.endsWith('.pdf')) {
            //                     // Open PDF in a new window
            //                     window.open(fileUrl, '_blank');
            //                 } else {
            //                     swal.fire("File Error", "Only PDF files can be viewed.",
            //                         "info");
            //                 }
            //             });


            function loadData() {
                var grnNo = $('#grn').val();
                count = $('#example9 tbody tr').length;
                count2 = $('#example10 tbody tr').length;

                // Show the loader
                $('#loader').show();

                $.ajax({
                    url: "{{ route('fetchDataByGrnNo') }}",
                    type: 'POST',
                    dataType: 'JSON',
                    data: {
                        'count': count,
                        'count2': count2,
                        grn: grnNo,
                        isfirst: isfirst,
                        comp: $('#comp_code').val(),
                        vendor_id: $('#titleOfVendor').val(),
                    },
                    success: function(data) {
                        console.log(data);
                        isfirst = 0;

                        var selectedVendorId = data.goods_received_note_voucher[0].vendor_id;
                        if (selectedVendorId) {
                            fetchVendorInformation(selectedVendorId);
                        }

                        $('#example9 tbody').append(data.append_row);
                        var advanceRowsAppended = false; // Flag to track if advance rows are appended
                        if (data.advance_append_row) {
                            $('#example10 tbody').append(data.advance_append_row);
                            advanceRowsAppended = true;
                        }
                        window.advanceRowsAppended = advanceRowsAppended;

                        // fetchData();

                        $('#comp_code').empty();
                        $('#comp_code').append('<option value="" disabled>Select</option>');

                        var selectedCompanyCode = data.goods_received_note_voucher[0].company_code;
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

                        $('#titleOfVendor').empty();
                        $('#titleOfVendor').append('<option value="" disabled>Select</option>');

                        var selectedVendorId = data.goods_received_note_voucher[0].vendor_id;
                        var selectedVendorName = '';

                        data.vendor_company_list.forEach(function(item) {
                            if (item.id === selectedVendorId) {
                                selectedVendorName = item.vendor_company_name;
                                $('#titleOfVendor').append('<option value="' + item.id +
                                    '" selected>' + item.id + '</option>');
                            }
                        });

                        $('#vendor_title').val(selectedVendorName);

                        if (data.lst.isfirst == 1) {
                            $('#grn').empty().append(
                                '<option value="" selected>--- Select GRN No ---</option>');
                            $.each(data.lst.list, function(index, item) {
                                $('#grn').append('<option value="' + item.grn_no + '">' + item
                                    .grn_no + '</option>');
                            });
                        } else if (data.lst.isfirst == 0) {
                            var grnNo = $('#grn').val();
                            $('#grn option').each(function() {
                                if ($(this).val() === grnNo) {
                                    $(this).remove();
                                }
                            });
                            $('#grn').val("");
                        }

                        $('#example9 tbody tr').each(function(index, row) {
                            $(row).find('.group_acc_listing').attr('id', 'group_acc_code_lst' +
                                    count)
                                .removeClass('group_acc_listing').addClass('group_acc_lst');
                            $(row).find('.project_listing').attr('id', 'proj_lst' + count)
                                .removeClass('project_listing').addClass('project_lst');
                            $(row).find('.i_listing').attr('id', 'inst_lst' + count)
                                .removeClass('i_listing').addClass('inst_lst');
                            $(row).find('.faculty_listing').attr('id', 'fac_lst' + count)
                                .removeClass('faculty_listing').addClass('fac_lst');
                            $(row).find('.dept_listing').attr('id', 'dpt_lst' + count)
                                .removeClass('dept_listing').addClass('dpt_lst');

                            $(row).find('.item_input').attr('id', 'searchInput' + count)
                                .removeClass('item_input').addClass('searchInput');

                            $('#group_acc_code_lst' + count).select2();
                            $('#proj_lst' + count).select2();
                            $('#inst_lst' + count).select2();
                            $('#fac_lst' + count).select2();
                            $('#dpt_lst' + count).select2();
                            $('#searchInput' + count).select2();

                            window.itemDetails = data.itemDetails;
                            var grnNo = data.grn_no;

                            $('#searchInput' + grnNo + index).on('select2:select', function(e) {
                                var selectedItem = e.params.data.text;
                                var selectedDetails = window.itemDetails.find(
                                    item => item.item === selectedItem
                                );

                                if (selectedDetails) {
                                    var selectedCode = selectedDetails.item_code;
                                    var selectedName = selectedDetails.item;
                                    var selectedMeasurementOfUnitCode = selectedDetails
                                        .measurement_of_unit_code;

                                    $('#itemCode' + grnNo + index).val(selectedCode);
                                    $('#itemName' + grnNo + index).val(selectedName);
                                    $('#measurementUnit' + grnNo + index).val(
                                        selectedMeasurementOfUnitCode);
                                } else {
                                    $('#itemCode' + grnNo + index).val('');
                                    $('#itemName' + grnNo + index).val('');
                                    $('#measurementUnit' + grnNo + index).val('');
                                }
                            });

                            count++;
                        });

                        $('#example10 tbody tr').each(function(index, row) {
                            $(row).find('.pro_listing').attr('id', 'proje_lst' + count2)
                                .removeClass('pro_listing').addClass('proje_lst');
                            $(row).find('.ins_listing').attr('id', 'insti_lst' + count2)
                                .removeClass('ins_listing').addClass('insti_lst');
                            $(row).find('.dep_listing').attr('id', 'depart_lst' + count2)
                                .removeClass('dep_listing').addClass('depart_lst');

                            $(row).find('.item_list').attr('id', 'item_lst' + count2)
                                .removeClass('item_list').addClass('items_lst');

                            $(row).find('.adv_listing').attr('id', 'adv_lst' + count2)
                                .removeClass('adv_listing').addClass('adv_lst');

                            $('#proje_lst' + count2).select2();
                            $('#insti_lst' + count2).select2();
                            $('#depart_lst' + count2).select2();
                            $('#item_lst' + count2).select2();
                            $('#adv_lst' + count2).select2();

                            count2++;
                        });

                        TotalPrice(advanceRowsAppended);

                        // Hide the loader after data is processed
                        $('#loader').hide();
                    },
                    error: function(xhr, status, error) {
                        console.error(error);
                        // Hide the loader even if there's an error
                        $('#loader').hide();
                    }
                });
            }

            $(document).on('click', '#enter', function(e) {
                e.preventDefault();
                loadData();
            });


            $('#comp_code').change(function() {
                var selectedOption = $(this).find(':selected');
                updateDisabledInput(selectedOption, '#company_title');
                $('#titlecomp').val();
                $('#group_title').val('');
                $('#vendor_title').val('');

                if ($(this).val() === '') {
                    $('.titlecomp').text('');
                } else {
                    $('.titlecomp').text(selectedCompanyName);
                }

                // var companyCode = $(this).val();

                // $.ajax({
                //     url: "{{ url('/letter/indent/group-acc/by-company') }}",
                //     method: "POST",
                //     data: {
                //         'company_code': companyCode
                //     },
                //     success: function(data) {
                //         $(".group_acc_lst").html(data.groupAccounts);

                //     }
                // });

                // $.ajax({
                //     type: 'POST',
                //     url: "{{ route('get_vendorcompany_dropdown') }}",
                //     data: {
                //         'company_code': companyCode
                //     },
                //     dataType: 'json',
                //     success: function(response) {
                //         $('#titleOfVendor').html(response.vendorCompany);
                //     },
                //     error: function(xhr, status, error) {
                //         console.error(error);
                //     }
                // });
            });


            // $(document).on('change', '.group_acc_lst', function() {
            //     var selectedGroupAccCode = $(this).val();
            //     var $currentRow = $(this).closest('tr'); // Get the closest parent row

            //     $currentRow.find('.item').val('');
            //     $currentRow.find('.item_code').val('').prop('readonly', true);
            //     $currentRow.find('.measurement_of_unit_code').val('').prop('readonly', true);

            //     $.ajax({
            //         type: 'POST',
            //         url: "{{ route('letter-ofIndent-getItemsByGroupAccCode') }}",
            //         data: {
            //             'group_acc_code': selectedGroupAccCode
            //         },
            //         dataType: 'json',
            //         success: function(response) {
            //             console.log(response);
            //             var $itemInput = $currentRow.find(
            //                 '.item'); // Find the item input within the current row
            //             var $itemCodeInput = $currentRow.find(
            //                 '.item_code'); // Find the item code input within the current row
            //             var $measurementInput = $currentRow.find(
            //                 '.measurement_of_unit_code'
            //             ); // Find the measurement input within the current row

            //             $itemInput.autocomplete({
            //                 source: response.suggestions,
            //                 minLength: 1,
            //                 select: function(event, ui) {
            //                     var selectedItem = ui.item.value;
            //                     var selectedItemId = response.itemDetails.find(
            //                             item => item.item === selectedItem)
            //                         .item_code;
            //                     var selectedMeasurementUnit = response.itemDetails
            //                         .find(item => item.item === selectedItem)
            //                         .measurement_of_unit_code;

            //                     console.log(selectedItem);
            //                     console.log(selectedItemId);
            //                     console.log(selectedMeasurementUnit);

            //                     $itemInput.val(selectedItem);
            //                     $itemCodeInput.val(selectedItemId).prop('readonly',
            //                         true);
            //                     $measurementInput.val(selectedMeasurementUnit).prop(
            //                         'readonly', true);
            //                 }
            //             }).on('input', function() {
            //                 var inputValue = $(this).val();
            //                 if (!inputValue) {
            //                     $itemCodeInput.val('').prop('readonly', true);
            //                     $measurementInput.val('').prop('readonly', true);
            //                 }
            //             });
            //         },
            //         error: function(xhr, status, error) {
            //             console.error(error);
            //         }
            //     });
            // });


            $('.select2').select2();

            $(document).on('change', '.project_lst', function() {
                var p_code = $(this).val();

                $.ajax({
                    url: "{{ url('/letter/indent/getinstitutebyproject') }}",
                    method: "POST",
                    data: {
                        'p_code': p_code
                    },
                    success: function(data) {
                        $(this).closest('tr').find(".inst_lst").html(data.institute);
                    }.bind(this)
                });
            });

            $(document).on('change', '.fac_lst', function() {
                var f_code = $(this).val();

                $.ajax({
                    url: "{{ url('/letter/indent/getdeptbyfaculty') }}",
                    method: "POST",
                    data: {
                        'f_code': f_code
                    },
                    success: function(data) {
                        $(this).closest('tr').find(".dpt_lst").html(data.dept);
                    }.bind(this)
                });
            });

            $(document).on('change', '.inst_lst', function() {
                var selectedOption = $(this).find(':selected');
                var instituteCode = selectedOption.val();
                var currentRow = $(this).closest('tr');

                $.ajax({
                    url: "{{ url('/letter/indent/getfacultybyinstitute') }}",
                    method: "POST",
                    data: {
                        'institute_code': instituteCode
                    },
                    success: function(data) {
                        currentRow.find(".fac_lst").html(data.faculty);

                        var selectedFacultyOption = currentRow.find(".fac_lst").find(
                            ':selected');
                        var selectedFacultyCode = selectedFacultyOption.val();
                        // alert(selectedFacultyCode);
                        if (selectedFacultyCode !== '') {
                            $.ajax({
                                url: "{{ url('/letter/indent/getdeptbyfaculty') }}",
                                method: "POST",
                                data: {
                                    'f_code': selectedFacultyCode
                                },
                                success: function(deptData) {
                                    currentRow.find(".dpt_lst").html(deptData.dept);
                                }
                            });
                        } else {
                            currentRow.find(".dpt_lst").html(
                                '<option value="">No Department Found</option>');
                        }
                    }
                });
            });

            function updateDisabledInput(selectedOption, inputFieldId) {
                var selectedText = selectedOption.text().trim();
                var companyName = selectedText.substring(selectedText.indexOf("(") + 1, selectedText.lastIndexOf(
                    ")"));
                $(inputFieldId).val(companyName).prop('disabled', true);
            }

            $(document).on('click', '.plus', function() {
                try {
                    var inputValue = parseInt($(this).siblings('.input1').val()) || 0;
                    $(this).siblings('.input1').val(inputValue + 1).trigger('input');
                } catch (error) {
                    console.error('Error in plus button click event:', error);
                }
            });

            $(document).on('click', '.minus', function() {
                try {
                    var inputValue = parseInt($(this).siblings('.input1').val()) || 0;
                    if (inputValue > 0) {
                        $(this).siblings('.input1').val(inputValue - 1).trigger('input');
                    }
                } catch (error) {
                    console.error('Error in minus button click event:', error);
                }
            });

            $(document).on('input', '.input3, .input1', function() {
                try {
                    calculateTotalPrice($(this));
                    TotalPrice(advanceRowsAppended);

                } catch (error) {
                    console.error('Error in input event:', error);
                }
            });

            function calculateTotalPrice(inputElement) {
                var row = inputElement.closest('tr');
                var unitPrice = parseFloat(row.find('.input3').val()) || 0;
                var quantity = parseInt(row.find('.input1').val()) || 0;
                var totalPrice = unitPrice * quantity;
                row.find('.input4').val(totalPrice.toFixed(2));
            }

            function TotalPrice(advanceRowsAppended) {
                let totalPurchaseAmount = 0.00;
                let advance_amount = 0;

                $(".input4").each(function() {
                    var purchaseAmount = parseFloat($(this).val()) || 0;
                    totalPurchaseAmount += purchaseAmount;
                });

                $(".input10").each(function() {
                    var amount = parseFloat($(this).val()) || 0;
                    advance_amount += amount;
                });

                var total_amount = totalPurchaseAmount - advance_amount;

                // Display totals
                $("#totalInput1").text(totalPurchaseAmount.toFixed(2));
                $("#totalInput11").val(totalPurchaseAmount.toFixed(2));

                // Check if advance rows were appended
                if (advanceRowsAppended) {
                    $("#totalInput2").text(advance_amount.toFixed(2));
                    $("#totalInput3").text(total_amount.toFixed(2));
                    $("#totalInput4").val(total_amount);
                } else {
                    // If no advance rows are appended, clear related fields
                    $("#totalInput2").text('0.00');
                    $("#totalInput3").text('0.00');
                    $("#totalInput4").val('0');
                }
            }



            $('#SelectAllRow').change(function() {
                $('.deleteRowbyCheckbox').prop('checked', $(this).prop('checked'));
                // TotalPrice();
            });

            $('#deleteSelected').on('click', function() {
                const selectedRows = $('.deleteRowbyCheckbox:checked');

                selectedRows.closest('tr').remove();

                $('#SelectAllRow').prop('checked', false);

                TotalPrice(advanceRowsAppended);

            });

            $(".alert-success").delay(2000).slideUp(300);
        });
    </script>

@endsection
