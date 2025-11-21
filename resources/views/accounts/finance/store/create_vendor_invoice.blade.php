@extends('layout.finance_main')

@section('title', 'VENDOR INVOICE')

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

        input#selectAllCheckbox {
            background: white;
        }

        .expened-text {
            min-width: 300px;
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

        .swal2-icon-content {
            display: none !important;
        }

        #loadervif {
            display: none !important;
        }

        .loader {
            display: none;
            position: fixed;
            /* or 'absolute' depending on your layout needs */
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            border: 16px solid #f3f3f3;
            border-top: 16px solid #3498db;
            border-radius: 50%;
            width: 120px;
            height: 120px;
            animation: spin 2s linear infinite;
            z-index: 9999;
            /* Adjust this value based on your needs */
        }

        .edit-icon {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #007bff;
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
                <div class="card-body p-b-0">
                    <div class="tab-content">
                        <div class="tab-pane active" id="home7" role="tabpanel">
                            <div>

                                <div class="form-head mb-2 text-center">
                                    <div class="white-box p-1">
                                        <h4>ACCOUNTS MANAGEMENT SYSTEM</h4>
                                        <h4 class="titlecomp" id="comp_title"></h4>
                                        <h4>CREATE VENDOR INVOICE</h4>
                                    </div>
                                </div>
                                <div class="loader"></div>

                                <div class="d-flex justify-content-center text-center" id="loadervif">
                                    <div class="spinner-border text-primary" role="status">
                                        <span class="visually-hidden">Loading...</span>
                                    </div>
                                </div>
                                <div class="nav nav-tabs" id="nav-tab" role="tablist"
                                    style="gap: 3px; display: grid !important;
grid-template-columns: 1fr 1fr 1fr 1fr 1fr 1fr 1fr !important;  border-block-start: 2px solid #343a40;
padding-top: 10px;
padding-bottom: 2%;">
                                    {{-- <button class="btn btn-dropbox" type="button">View</button>
                <button class="btn btn-dropbox" type="button">Edit</button>
                <button class="btn btn-dropbox" type="button">Delete</button> --}}
                                    <button class="btn btn-dropbox Btn" type="button" id="save"
                                        value="save">Save</button>

                                    <button disabled class="btn btn-dropbox Btn" type="button" id="print"
                                        value="save" onclick="print_pdf()">Print</button>
                                    <a class="btn btn-dropbox Btn" type="button" id="save"
                                        href="{{ route('lisitngvendorinvoice') }}">Listing</a>
                                    <a target="_blank" class="btn btn-dropbox Btn" type="button" id="save"
                                        href="{{ route('upload_fbr_status') }}"> Add Active Filer</a>
                                    <a target="_blank" class="btn btn-dropbox Btn" type="button" id="save"
                                        href="{{ route('srb-fbr-activetaxpayer-list') }}">View Active Filer</a>
                                    <a target="_blank" class="btn btn-dropbox Btn" type="button" id="save"
                                        href="https://iris.fbr.gov.pk/#verifications">FBR List</a>
                                    {{-- <button class="btn btn-dropbox" type="button">Prepaid By</button>
                    <button class="btn btn-dropbox" type="button">Verified By</button> --}}
                                    {{-- <button class="btn btn-dropbox" type="button">Approved By HOD</button> --}}
                                    {{-- <button class="btn btn-dropbox" type="button">Submit</button>
                <button class="btn btn-dropbox" type="button">Verified by Store</button>
                <button class="btn btn-dropbox" type="button">Submit for inspection</button>
                <button class="btn btn-dropbox" type="button">Verified by Tech.Dept</button>
                <button class="btn btn-dropbox" type="button">Approved by Admin</button> --}}

                                </div>

                                {{-- <div class="p-3">
                            <h1 class="text-center title" style="font-weight: 700;">ACCOUNTS MANAGEMENT SYSTEM</h1>
                            <h2 class="text-center titlecomp font-weight-bold" id="titlecomp"></h2>
                            <h3 class="text-center title font-weight-bold">CREATE VENDOR INVOICE</h3>
                        </div> --}}

                                {{-- container --}}

                                <div class="">
                                    @php
                                        $transaction_id = DB::table('transactions')->max('transaction_id');
                                        $invoice = DB::table('transactions')
                                            ->select(
                                                DB::raw('MAX(TO_NUMBER(UMS_TRANSACTION_ID)) as UMS_TRANSACTION_ID'),
                                            )
                                            ->value('UMS_TRANSACTION_ID');

                                        $new_ums_transaction_id = $invoice + 1;
                                    @endphp

                                    <form id="invoice" method="POST" enctype="multipart/form-data" action="">
                                        @csrf
                                        <div class="container mb-3 justify-content-center border pt-0 py-2 rounded row-with-shadow"
                                            style="
                            /* border: 3px solid; */
    border-inline: 9px solid #16365c !important;

                 ">
                                            <div class="modal fade" id="exampleModalCenter" tabindex="-1" role="dialog"
                                                aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
                                                <div class="modal-dialog modal-dialog-centered" role="document">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title" id="exampleModalLongTitle">All
                                                                Documents
                                                            </h5>
                                                            <button type="button" class="close" data-dismiss="modal"
                                                                aria-label="Close">
                                                                <span aria-hidden="true">&times;</span>
                                                            </button>
                                                        </div>
                                                        <div class="modal-body">

                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary"
                                                                data-dismiss="modal">Close</button>
                                                            <button type="button" class="btn btn-primary">Save
                                                                changes</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row justify-content-center align-items-center g-2">
                                                <div class="col-md-4">
                                                    <div class="form-group">

                                                        <label class="mb-0 font-weight-bold">VI No.</label>

                                                        <div class="input-group mb-0 form-input">
                                                            <input type="text" class="form-control custom-placeholder"
                                                                placeholder="Auto Generated No" name="vi_no"
                                                                id="vi_no" readonly id="form-input"
                                                                style="border: 2px solid #c1c1c1;height: 32px !important;">

                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-md-4">

                                                    <label class="mb-0 font-weight-bold">Fetch Data by FA No.</label>
                                                    <div class= "form-group" style="display: inline-table;">

                                                        <div class="input-group mb-0">
                                                            <select class="form-select custom-select select2"
                                                                style="max-width: 70px !important" id="fa"
                                                                name="fa"
                                                                style="border: 2px solid #c1c1c1;height: 32px !important;">
                                                                <option value="" selected>--- Select FA No ---
                                                                </option>

                                                                @foreach ($array as $val)
                                                                    <option value="{{ $val['fa_no'] }}">
                                                                        {{ $val['fa_no'] }} @if ($val['type'] == 'utility')
                                                                            <strong> ({{ $val['type'] }}) (urgent)</strong>
                                                                        @else
                                                                            <strong> ({{ $val['type'] }})</strong>
                                                                        @endif
                                                                    </option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <button class="btn btn-success" type="button"
                                                        id="enter">Enter</button>
                                                    <button class="btn btn-success" type="button" id="reject"
                                                        data-toggle="modal" data-target="#exampleModal1">Reject</button>
                                                </div>
                                                <div class="modal fade" id="exampleModal1" tabindex="-1" role="dialog"
                                                    aria-labelledby="exampleModal1Label" aria-hidden="true">
                                                    <div class="modal-dialog" role="document">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title" id="exampleModalLabel">Add remarks
                                                                    for Purchase department</h5>
                                                                <button type="button" class="close"
                                                                    data-dismiss="modal" aria-label="Close">
                                                                    <span aria-hidden="true">&times;</span>
                                                                </button>
                                                            </div>
                                                            <div class="modal-body">


                                                                <div class="col-md-12">
                                                                    <textarea class="input-group mb-0 form-input" name="remarks_by_fd" id="remarks_by_fd" cols="30"
                                                                        rows="10"></textarea>
                                                                </div>
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-secondary"
                                                                    data-dismiss="modal">Close</button>
                                                                <button class="btn btn-primary" type="button"
                                                                    name="submit_type" id="reject_button"
                                                                    value="reject_button">Reject</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label class="mb-0 font-weight-bold">Posting Date :</label>
                                                        <div class="input-group mb-0 form-input">
                                                            <input type="date" name="posting_date" id="datePicker"
                                                                placeholder="Posting Date" class="form-control"
                                                                style="height: 32px !important;">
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

                                                <select class="form-select custom-select select2 form-select2"
                                                    id="comp_code" name="company_code">
                                                    <option value="">--------- Select ---------</option>
                                                </select>

                                            </div>

                                            <div class="col-md-5" style="">
                                                <input type="text" placeholder="Company Title" id="company_title"
                                                    class="form-control" disabled>
                                            </div>

                                            <div class="col-sm-1">
                                                <h6 class="mb-0 font-weight-bold">Value Date:</h6>
                                            </div>
                                            <input type="hidden" id="adjustment" name="adjustment" value="0">
                                            <div class="col-md-2" style="padding: 1px;">
                                                <div class="input-group mb-0 form-input" style="width: 96.7%;">
                                                    <input type="date" class="form-control custom-placeholder"
                                                        name="value_date" value="{{ date('Y-m-d') }}"
                                                        style="border: 2px solid #c1c1c1;">
                                                    <div class="input-group-append">
                                                        <span class="input-group-text" id="calendar-icon"><i
                                                                class="fas fa-calendar"></i></span>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-sm-1" id="">
                                                <h6 class="mb-0 font-weight-bold">Title Of Vendor</h6>
                                            </div>

                                            <div class="col-sm-3" id="">

                                                <select class="form-select custom-select select2 form-select2"
                                                    id="titleOfVendor" name="title_of_vendor">
                                                    <option value="">--------- Select ---------</option>
                                                </select>

                                            </div>


                                            <div class="col-md-5" id="">

                                                <input type="text" placeholder="Vendor Title" id="vendor_title"
                                                    class="form-control" disabled>

                                            </div>
                                            <div class="col-sm-3" id="">

                                            </div>
                                            <div class="col-sm-1" id="">
                                                <h6 class="mb-0 font-weight-bold">FBR document</h6>
                                            </div>

                                            <div class="col-sm-3" id="">

                                                <input type="file" name="fbr_docs" id="" accept=".pdf">

                                            </div>
                                            <div class="col-sm-1">
                                                <h6 class="mb-0 font-weight-bold">Budget Status :</h6>
                                            </div>
                                            <div class="col-md-2" style="padding: 1px;" id="" style="">

                                                <div class="input-group mb-0 form-input" style="width: 96.7%;">
                                                    <input type="text" class="form-control custom-placeholder"
                                                        placeholder="Budget Status" name="budget_status"
                                                        id="budgetStatus" style="border: 2px solid #c1c1c1;" readonly>
                                                </div>


                                            </div>

                                        </div>

                                        <div class="container mb-3 justify-content-center border pt-0 py-2 rounded row-with-shadow"
                                            style="
                        /* border: 3px solid; */
border-inline: 9px solid #16365c !important;">
                                            <div class="row justify-content-center align-items-center g-2">
                                                <div class="col-md-3">
                                                    <div class= "form-group">

                                                        <label class="mb-0 font-weight-bold">Total Invoice Amount</label>

                                                        <div class="input-group mb-0 form-input">
                                                            <input type="number" class="form-control custom-placeholder"
                                                                placeholder="Total Invoice Amount"
                                                                name="total_invoice_amount" id="totalInvoiceAmount"
                                                                readonly
                                                                style="border: 2px solid #c1c1c1;height: 32px !important;">

                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-md-3">
                                                    <div class= "form-group">

                                                        <label class="mb-0 font-weight-bold">Less: Advance Amount</label>

                                                        <div class="input-group mb-0 form-input">
                                                            <input type="number" class="form-control custom-placeholder"
                                                                placeholder="Advance Amount" name="advance_amount"
                                                                id="advanceAmount"
                                                                style="border: 2px solid #c1c1c1;height: 32px !important;">

                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-md-3">
                                                    <div class= "form-group">

                                                        <label class="mb-0 font-weight-bold">Less: Amount of
                                                            Returned</label>

                                                        <div class="input-group mb-0 form-input">
                                                            <input type="number" class="form-control custom-placeholder"
                                                                placeholder="Amount of Returned" name="amount_of_returned"
                                                                id="amountofReturned"
                                                                style="border: 2px solid #c1c1c1;height: 32px !important;">

                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-md-3">
                                                    <div class= "form-group">

                                                        <label class="mb-0 font-weight-bold">Total Amount Payable</label>

                                                        <div class="input-group mb-0 form-input">
                                                            <input type="number" class="form-control custom-placeholder"
                                                                placeholder="Total Amount Payable"
                                                                name="total_amount_payable" id="totalAmountPayable"
                                                                readonly
                                                                style="border: 2px solid #c1c1c1;height: 32px !important;">

                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="table-responsive table-height scrollit m-t-20">
                                            <div align="right" class="mb-2">
                                                <button id="add_new_row" type="button"
                                                    class="btn btn-primary submitted">
                                                    <i class="fa fa-plus"></i> Add Row
                                                </button>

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
                                            <table id="example11"
                                                class=" display nowrap table table-hover table-responsive table-striped table-bordered"
                                                style="width:100%">
                                                <thead
                                                    style="color: white;
                                        background: #16365c;">

                                                    <tr>
                                                        <th style="text-align:center;"> <input type="checkbox"
                                                                id="SelectAllRow">
                                                        </th>
                                                        <th style="display :none;">Expense Account</th>
                                                        <th>DOCS</th>
                                                        <th>GRN No</th>
                                                        <th>FA No.</th>

                                                        {{-- <th>Sub Gl A/C Code</th> --}}
                                                        <th>Title of Sub Gl A/C</th>
                                                        <th style="display :none;">Title of Account</th>
                                                        <th>Project</th>
                                                        <th>institute</th>
                                                        <th>Department</th>
                                                        <th>WHT Rate</th>

                                                        <th>Debit Amount</th>
                                                        <th>Credit Amount</th>
                                                        <th>Invoice No</th>
                                                        <th>Invoice Date</th>
                                                        <th>Delivery Date</th>
                                                        <th>Narration</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>

                                                    </tr>
                                                </tbody>
                                                <tfoot style="color: white;background: #333f4f;line-height: 5px;">
                                                    <tr>
                                                        <th style="display :none;"></th>
                                                        <th style="display :none;"></th>
                                                        <th></th>

                                                        <th></th>



                                                        <th></th>
                                                        <th></th>
                                                        <th></th>
                                                        <th></th>
                                                        <th></th>
                                                        <th>Total</th>
                                                        <th id=""></th>
                                                        <th id="totalInput1"></th>
                                                        <th id="totalInput2"></th>
                                                        <th id=""></th>
                                                        <th id=""></th>
                                                        <th id=""></th>
                                                        <th></th>
                                                    </tr>
                                                </tfoot>
                                            </table>
                                            <input type="hidden" name="totalInput1" id="totalInput11">
                                            <input type="hidden" name="totalInput2" id="totalInput22">
                                            <button type="button" id="deleteSelected"
                                                class="btn btn-dribbble d-none"><svg xmlns="http://www.w3.org/2000/svg"
                                                    style="margin-right: 3px;" width="16" height="16"
                                                    fill="currentColor" class="bi bi-trash" viewBox="0 0 16 16">
                                                    <path
                                                        d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5Zm2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5Zm3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0V6Z" />
                                                    <path
                                                        d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1v1ZM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4H4.118ZM2.5 3h11V2h-11v1Z" />
                                                </svg>Delete
                                            </button>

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
    <script>
        function print_pdf() {

            var vi_no = $('#vi_no').val();
            //alert(fa_no);

            var url = '/pdf/vendorinvoice/' + vi_no;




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
                    link.download = 'vendor_invoice.pdf';
                    // Append the link to the document body and trigger the click event to initiate download
                    document.body.appendChild(link);
                    link.click();
                    // Remove the link from the document body
                    document.body.removeChild(link);

                    console.log(data)
                }
            })
        }

        function getdocs(fa_no) {
            // alert(1)
            // Get the value of data-jv
            var transactionId = fa_no;

            var url1 = '/public/financial_advice';
            var url2 = '/public/goods_received_note';
            // AJAX request
            $.ajax({
                url: '/financial/getdocs', // Replace with your actual endpoint
                type: 'POST', // Use the appropriate HTTP method (GET, POST, etc.)
                data: {
                    fa_no: transactionId, // Pass the transaction ID
                    // Add any other data you want to send
                },
                success: function(response) {
                    $('.modal-body').empty();

                    if (response.status) {
                        html =
                            `<a target="_blank" href="/pdf/financialadvice/${transactionId}"><h5>Financial Advice ${transactionId}</h5> <br></a>`;
                        html += '<hr>';
                        if (response.fa_file && response.fa_file.length != 0) {
                            console.log(response.fa_file.length);

                            for (let index = 0; index < response.fa_file.length; index++) {
                                html +=
                                    `<a target="_blank" href="${url1}/${response.fa_file[index]}"><br>vendor document ${index}</a>`;
                            }
                            html += '<hr>';
                        }
                        if (response.loi && response.loi.length != 0) {
                            console.log(response.loi.length, 'loi');

                            for (let index = 0; index < response.loi.length; index++) {
                                if (index == 0) {
                                    html += '<h6>Letter of indent:</h6>';
                                }

                                html +=
                                    `<a target="_blank" href="/letter/indent/pdf/${response.loi[index]}"><br>Loi No: ${response.loi[index]}</a>`;
                            }
                            html += '<hr>';
                        }

                        if (response.cs && response.cs.length != 0) {
                            for (let index = 0; index < response.cs.length; index++) {
                                console.log(response.cs.length, 'cs');

                                if (index == 0) {
                                    html += '<h6>Comparative Statement:</h6>';
                                }

                                html +=
                                    `<a target="_blank" href="/comparative/statement/print/${response.cs[index]}"><br>CS No: ${response.cs[index]}</a>`;
                            }
                            html += '<hr>';
                        }

                        if (response.po && response.po.length != 0) {
                            for (let index = 0; index < response.po.length; index++) {
                                if (index == 0) {
                                    html += '<h6>Purchase Order:</h6>';
                                }

                                html +=
                                    `<a target="_blank" href="/purchase_order/print/${response.po[index]}/single"><br>Po No: ${response.po[index]}</a>`;
                            }
                            html += '<hr>';
                        }
                        if (response.grn && response.grn.length != 0) {
                            for (let index = 0; index < response.grn.length; index++) {
                                if (index == 0) {
                                    html += '<h6>Good Received Note:</h6>';
                                }

                                html +=
                                    `<a target="_blank" href="/goods/received/notes/pdf/${response.grn[index]}"><br>Grn No: ${response.grn[index]}</a>`;
                            }
                        }
                        if (response.grn_file && response.grn_file.length != 0) {
                            for (let index = 0; index < response.grn_file.length; index++) {
                                if (index == 0) {
                                    html += '<h6>DC Challan:</h6>';
                                }
                                if (response.grn_file[index] != null) {
                                    html +=
                                        `<a target="_blank" href="${url2}/${response.grn_file[index]}" ><br>DC docs</a>`;
                                }
                            }
                        }
                        if (response.vend_doc && response.vend_doc.length != 0) {
                            for (let index = 0; index < response.vend_doc.length; index++) {
                                if (index == 0) {
                                    html += '<h6>Vendor Document:</h6><br>';
                                }
                                url = "{{ asset('public/vendor/quotations') }}";
                                html +=
                                    `<a target="_blank" href="${url}/${response.vend_doc[index]}"><br>vendor document</a>`;
                            }
                        }
                        $('.modal-body').html('');
                        $('.modal-body').html(html);
                        // $('#exampleModalCenter').show()
                    }
                    // Handle the success response
                    console.log('Success:', response);
                    // You can update the modal content here if needed
                },
                error: function(xhr, status, error) {
                    // Handle any errors
                    console.error('Error:', error);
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

    <script src="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/js/select2.min.js"></script>



    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var today = new Date().toISOString().split('T')[0];
            document.getElementById('datePicker').value = today;
        });

        function toggleEditItemName(itemId) {
            let inputField = document.querySelector(`.grn-${itemId}`);
            inputField.readOnly = !inputField.readOnly;
            if (!inputField.readOnly) {
                inputField.focus();

                inputField.addEventListener('keydown', function(event) {
                    if (event.key === 'Enter') {
                        inputField.readOnly = true;
                    }
                });

                inputField.addEventListener('blur', function() {
                    inputField.readOnly = true;
                });
            }
        }



        debit_amount = 0;
        credit_amount = 0;
        var adjustment = 0
        var isfirst = 1;
        List = [];
        $(document).ready(function() {

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $(document).on('click', '#mergePDFButton', function() {
                var selectedFiles = [];
                $('.fileCheckbox:checked').each(function() {
                    selectedFiles.push($(this).val());
                });

                if (selectedFiles.length > 0) {
                    mergePDF(selectedFiles);
                } else {
                    alert('Please select at least one file to merge.');
                }
            });

            function mergePDF(selectedFiles) {
                $.ajax({
                    type: 'POST',
                    url: "{{ route('fa-pdf_merger') }}",
                    data: {
                        files: selectedFiles
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.status) {
                            console.log('PDF merged successfully.');
                        } else {
                            console.log('PDF merge failed.');
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('Error:', error);
                    }
                });
            }

            function checkFileName(fileInput, prefix) {
                var fileName = fileInput.val().split('\\').pop();
                var fileExtension = fileName.split('.').pop().toLowerCase(); // Get the file extension
                return fileName.toLowerCase().startsWith(prefix.toLowerCase()) && fileExtension === 'pdf';
            }

            function removeFileItem(fileItem) {
                fileItem.remove();
            }

            function showAlert(message) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: message
                });
            }
            $("#save").click(function() {
                $('#saved_as').val('active');
                var formData = new FormData($("#invoice")[0]);
                var url =
                    "{{ route('submit-vi') }}"; // the script where you handle the form input.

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
                            console.log(data.id);
                            // alert(data.id);

                            // Set the value of the input field
                            $('#vi_no').val(data.id);
                        }
                    }
                });

                return false; // avoid to execute the actual submit of the form.
            });


            function setupAddFileButton(addBtnId, fileListId, fileClass, prefix, documentName) {
                $('#' + addBtnId).on('click', function() {
                    var fileInput = $(
                        '<input type="file" name="upload_file[]" accept=".pdf" class="form-control-file mb-2 fileInput ' +
                        fileClass + '">');
                    var fileListItem = $(
                        '<li style="padding-bottom: 8px;display: flow;" class="fileItem"></li>');
                    var checkbox = $('<input type="checkbox" class="fileCheckbox">');

                    fileListItem.append(fileInput);
                    fileListItem.append(checkbox);

                    $('#' + fileListId).append(fileListItem);
                });

                $('#' + fileListId).on('change', '.fileInput', function() {
                    var fileInput = $(this);
                    var fileName = fileInput.val().split('\\').pop();
                    var isValid = false;

                    if (fileInput.hasClass(fileClass)) {
                        isValid = checkFileName(fileInput, prefix);
                    }

                    if (isValid) {
                        $(this).parent().append('<span class="fileName" style="font-weight: 500;">' +
                            fileName + '</span>');
                        $(this).hide();
                        $(this).siblings('.removeFileBtn').show();
                    } else {
                        $(this).parent().find('.fileName').remove();
                        if (fileInput.attr('accept') === '.pdf') {
                            showAlert('Please select a PDF file for ' + documentName + '.');
                        } else {
                            showAlert('Please select a file starting with "' + documentName + '".');
                        }
                        $(this).val('');
                    }
                });
            }

            function setupRemoveFileButton(removeBtnId, fileListId) {
                $('#' + removeBtnId).on('click', function() {
                    $('#' + fileListId).find('.fileItem').each(function() {
                        var checkbox = $(this).find('.fileCheckbox');
                        if (checkbox.prop('checked')) {
                            removeFileItem($(this));
                        }
                    });
                });
            }

            setupRemoveFileButton('removeRequestForQuotationFilesBtn', 'requestForQuotationFileList');
            setupRemoveFileButton('removeReceivedQuotationFilesBtn', 'receivedQuotationFileList');
            setupRemoveFileButton('removeEmailOfRFQFilesBtn', 'emailOfRFQFileList');
            setupRemoveFileButton('removeComparativeStatementFilesBtn', 'comparativeStatementFileList');
            setupRemoveFileButton('removeMinutesOfPurchaseCommitteeFilesBtn', 'minutesOfPurchaseCommitteeFileList');
            setupRemoveFileButton('removeLetterOfIndentFilesBtn', 'letterOfIndentFileList');
            setupRemoveFileButton('removePurchaseOrderFilesBtn', 'purchaseOrderFileList');
            setupRemoveFileButton('removeQualityCheckingReportFilesBtn', 'qualityCheckingReportFileList');
            setupRemoveFileButton('removeGoodsReceivedNoteFilesBtn', 'goodsReceivedNoteFileList');
            setupRemoveFileButton('removePurchaseReturnFilesBtn', 'purchaseReturnFileList');
            setupRemoveFileButton('removeInvoiceFilesBtn', 'invoiceFileList');
            setupRemoveFileButton('removeDeliveryChallanFilesBtn', 'deliveryChallanFileList');
            setupRemoveFileButton('removeAdvancePaymentFilesBtn', 'advancePaymentFileList');
            setupRemoveFileButton('removefinancialAdviceFilesBtn', 'financialAdviceFileList');

            setupAddFileButton('addLetterOfIndentFileBtn', 'letterOfIndentFileList', 'letterOfIndentFile',
                'letter_of_indent', 'Letter of Indent');
            setupAddFileButton('addPurchaseOrderFileBtn', 'purchaseOrderFileList', 'purchaseOrderFile',
                'purchase_order', 'Purchase Order');
            setupAddFileButton('addRequestForQuotationFileBtn', 'requestForQuotationFileList',
                'requestForQuotationFile', 'request_for_quotation', 'Request for Quotation');
            setupAddFileButton('addReceivedQuotationFileBtn', 'receivedQuotationFileList', 'receivedQuotationFile',
                'received_quotation', 'Received Quotation');
            setupAddFileButton('addEmailOfRFQFileBtn', 'emailOfRFQFileList', 'emailOfRFQFile', 'email_of_rfq',
                'Email of RFQ');
            setupAddFileButton('addComparativeStatementFileBtn', 'comparativeStatementFileList',
                'comparativeStatementFile', 'comparative_statement', 'Comparative Statement');
            setupAddFileButton('addMinutesOfPurchaseCommitteeFileBtn', 'minutesOfPurchaseCommitteeFileList',
                'minutesOfPurchaseCommitteeFile', 'minutes_of_purchase_committee',
                'Minutes of Purchase Committee');
            setupAddFileButton('addQualityCheckingReportFileBtn', 'qualityCheckingReportFileList',
                'qualityCheckingReportFile', 'quality_checking_report', 'Quality Checking Report');
            setupAddFileButton('addGoodsReceivedNoteFileBtn', 'goodsReceivedNoteFileList', 'goodsReceivedNoteFile',
                'goods_received_note', 'Goods Received Note');
            setupAddFileButton('addPurchaseReturnFileBtn', 'purchaseReturnFileList', 'purchaseReturnFile',
                'purchase_return', 'Purchase Return');
            setupAddFileButton('addInvoiceFileBtn', 'invoiceFileList', 'invoiceFile', 'invoice', 'Invoice');
            setupAddFileButton('addDeliveryChallanFileBtn', 'deliveryChallanFileList', 'deliveryChallanFile',
                'delivery_challan', 'Delivery Challan');
            setupAddFileButton('addAdvancePaymentFileBtn', 'advancePaymentFileList', 'advancePaymentFile',
                'advance_payment', 'Advance Payment');
            setupAddFileButton('addfinancialAdviceFileBtn', 'financialAdviceFileList', 'financialAdviceFile',
                'financial_advice', 'Financial Advice');


            function TotalPrice() {
                let totalPurchaseAmount1 = 0.00;
                let totalPurchaseAmount2 = 0.00;
                let totalPurchaseAmount3 = 0.00;
                let totalPurchaseAmount4 = 0.00;


                $(".input4").each(function() {
                    var purchaseAmount1 = parseFloat($(this).val()) || 0.00;
                    totalPurchaseAmount1 += purchaseAmount1;
                });

                $(".input5").each(function() {
                    var purchaseAmount2 = parseFloat($(this).val()) || 0.00;
                    totalPurchaseAmount2 += purchaseAmount2;
                });
                $(".input6").each(function() {
                    var purchaseAmount3 = parseFloat($(this).val()) || 0.00;
                    totalPurchaseAmount3 += purchaseAmount3;
                });
                $(".input7").each(function() {
                    var purchaseAmount4 = parseFloat($(this).val()) || 0.00;
                    totalPurchaseAmount4 += purchaseAmount4;
                });
                // alert(totalPurchaseAmount2)



                $("#totalInput11").val(totalPurchaseAmount1);
                $("#totalInvoiceAmount").val(totalPurchaseAmount1);
                $("#totalInput1").text(totalPurchaseAmount1.toFixed(2));
                $("#totalInput22").val(totalPurchaseAmount2);
                $("#totalInput2").text(totalPurchaseAmount2.toFixed(2));
                $("#totalInput3").html(totalPurchaseAmount4.toFixed(2));
                $("#totalInput4").html(totalPurchaseAmount3.toFixed(2));

            }

            $(document).on('input', '.input4, .input5', function() {
                var inputValue = parseFloat($(this).val()) || 0.00;
                if (inputValue < 0) {
                    $(this).val(0.00);
                }
                TotalPrice();
                calculateTotalAmountPayable();

            });

            $('#SelectAllRow').change(function() {
                $('.deleteRowbyCheckbox').prop('checked', $(this).prop('checked'));
                TotalPrice();
            });

            $('#deleteSelected').on('click', function() {
                const selectedRows = $('.deleteRowbyCheckbox:checked');

                selectedRows.closest('tr').remove();

                $('#SelectAllRow').prop('checked', false);

                // Recalculate total amount payable and total price after row deletion
                TotalPrice();
                calculateTotalAmountPayable();
            });

            $('#advanceAmount, #amountofReturned').on('input', function() {
                var inputValue = parseFloat($(this).val()) || 0.00;
                if (inputValue < 0) {
                    $(this).val(0.00);
                }
                calculateTotalAmountPayable();
            });

            // Function to calculate the total payable amount
            function calculateTotalAmountPayable() {
                var totalInvoiceAmount = parseFloat($('#totalInvoiceAmount').val()) || 0.00;
                var advanceAmount = parseFloat($('#advanceAmount').val()) || 0.00;
                var amountofReturned = parseFloat($('#amountofReturned').val()) || 0.00;

                var totalAmountPayable = totalInvoiceAmount - advanceAmount - amountofReturned;

                // Update the totalAmountPayable input with the calculated value
                $('#totalAmountPayable').val(totalAmountPayable.toFixed(2));
            }


            calculateTotalAmountPayable();


            function loadCompanyCodes() {
                $.ajax({
                    url: "{{ route('fetchDataByFaNo') }}",
                    type: 'GET',
                    dataType: 'JSON',
                    success: function(data) {
                        $('.select2').select2();
                        $('#comp_code').empty();
                        $('#comp_code').append('<option value="">--------- Select ---------</option>');
                        $.each(data.company_codes, function(index, value) {
                            $('#comp_code').append('<option value="' + value.company_code +
                                '">' + value.company_code + ' (' + value.company_name +
                                ')' + '</option>');
                        });
                    },
                    error: function(xhr, status, error) {
                        console.error(error);
                    }
                });
            }

            function handleVendorTitleChange() {
                var selectedVendorName = $('#titleOfVendor').val();
                if (!selectedVendorName.trim()) {
                    $('.contact-info').empty();
                    $('.bank-details').empty();
                    return;
                }
                $.ajax({
                    type: 'GET',
                    url: '/get-vendor-info',
                    data: {
                        vendor_name: selectedVendorName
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

            function loadVendorCompany() {
                $.ajax({
                    url: "{{ route('fetchDataByFaNo') }}",
                    type: 'GET',
                    dataType: 'JSON',
                    success: function(data) {
                        $('.select2').select2();
                    },
                    error: function(xhr, status, error) {
                        console.error(error);
                    }
                });
            }
            // var cumulativeTotal1 = 0;
            var fetchedFaNumbers = [];
            var autoRowCount = 0;

            function loadData() {

                var faNo = $('#fa').val();
                count = $('#example11 tbody tr').length - 1;
                $('#loadervif').show();

                $.ajax({
                    url: "{{ route('fetchDataByFaNo') }}",
                    type: 'POST',
                    dataType: 'JSON',
                    data: {
                        count: count,
                        fa: faNo,
                        isfirst: isfirst,
                        comp: $('#comp_code').val(),
                        vendor_id: $('#titleOfVendor').val(),
                    },
                    success: function(data) {
                        console.log(data);
                        isfirst = 0

                        function FileManager() {
                            this.uniqueFiles = {};
                        }

                        $('#example11 tbody').append(data.append_row);
                        autoRowCount = data.count;
                        window.autoRowCount = autoRowCount;
                        // console.log(autoRowCount,"count hai bhai");

                        debit_amount = data.financial_advice.total_debit
                        credit_amount = data.financial_advice.total_credit
                        console.log(debit_amount);
                        console.log(credit_amount);
                        $('#adjustment').val(data.adjustment)

                        $('#totalInput1').html(debit_amount)
                        $('#totalInput2').html(credit_amount)

                        $('#comp_code').empty();
                        $('#comp_code').append('<option value="" disabled>Select</option>');

                        var selectedCompanyCode = data.financial_advice.company_code;
                        var selectedCompanyName = '';

                        data.company_codes.forEach(function(item) {
                            if (item.company_code === selectedCompanyCode) {
                                selectedCompanyName = item.company_name;
                                $('#comp_code').append('<option value="' + item.company_code +
                                    '" selected>' + item.company_code + '</option>');
                            }
                        });

                        $('#company_title, #comp_title').val(selectedCompanyName).text(
                            selectedCompanyName);

                        $('#totalInvoiceAmount').val(debit_amount)

                        $('#titleOfVendor').empty();
                        $('#titleOfVendor').append('<option value="" disabled>Select</option>');

                        var selectedVendorId = data.financial_advice.vendor_id;
                        var selectedVendorName = '';

                        data.vendor_company_list.forEach(function(item) {
                            if (item.id === selectedVendorId) {
                                selectedVendorName = item.vendor_company_name;
                                $('#titleOfVendor').append('<option value="' + item.id +
                                    '" selected>' + item.id + '</option>');
                            }
                        });

                        $('#vendor_title').val(selectedVendorName);


                        setTimeout(handleVendorTitleChange, 100);

                        TotalPrice();
                        if (data.isfirst == 1) {
                            List = data.list
                            $('#fa').empty()
                            $('#fa').append('<option value="" selected>Select</option>');

                            $.each(data.list, function(index, item) {
                                $('#fa').append('<option value="' + item
                                    .fa_no + '" >' +
                                    item.fa_no +
                                    '</option>');

                            });
                        } else if (data.isfirst == 0) {
                            var faNo = $('#fa').val();

                            // Iterate through each option in the #fa select element
                            $('#fa option').each(function() {
                                // Check if the option's value is equal to the selected value
                                if ($(this).val() === faNo) {
                                    // Remove the selected option
                                    $(this).remove();
                                }
                                $('#fa').val("");
                            });
                        }
                        // FileManager.prototype.processVouchers = function(vouchers) {
                        //     var self = this;

                        //     var fileTypeToListId = {
                        //         'letter_of_indent': 'letterOfIndentFileList',
                        //         'comparative_statement': 'comparativeStatementFileList',
                        //         'purchase_order': 'purchaseOrderFileList',
                        //         'request_for_quotation': 'requestForQuotationFileList',
                        //         'received_quotation': 'receivedQuotationFileList',
                        //         'email_of_rfq': 'emailOfRFQFileList',
                        //         'minutes_of_purchase_committee': 'minutesOfPurchaseCommitteeFileList',
                        //         'quality_checking_report': 'qualityCheckingReportFileList', // Added file type
                        //         'goods_received_note': 'goodsReceivedNoteFileList', // Added file type
                        //         'purchase_return': 'purchaseReturnFileList', // Added file type
                        //         'invoice': 'invoiceFileList', // Added file type
                        //         'delivery_challan': 'deliveryChallanFileList', // Added file type
                        //         'advance_payment': 'advancePaymentFileList', // Added file type
                        //         'financial_advice': 'financialAdviceFileList' // Added file type
                        //     };

                        //     vouchers.forEach(function(voucher) {
                        //         if (voucher.file) {
                        //             var files = voucher.file.split(',');

                        //             files.forEach(function(file) {
                        //                 var lowerCaseFile = file.toLowerCase()
                        //                     .trim();

                        //                 Object.keys(fileTypeToListId).forEach(
                        //                     function(fileType) {
                        //                         if (lowerCaseFile.startsWith(
                        //                                 fileType)) {
                        //                             var listId =
                        //                                 fileTypeToListId[
                        //                                     fileType];

                        //                             if (!self.uniqueFiles[
                        //                                     fileType]) {
                        //                                 self.uniqueFiles[
                        //                                         fileType] =
                        //                                     new Set();
                        //                             }

                        //                             if (!self.uniqueFiles[
                        //                                     fileType].has(
                        //                                     lowerCaseFile)) {
                        //                                 var listItem =
                        //                                     '<li style="padding-bottom: 8px;display: flow;" class="fileItem">' +
                        //                                     '<input type="checkbox" class="fileCheckbox" value="' +
                        //                                     file + '">' +
                        //                                     '<span class="viewButton badge badge badge-cyan" type="button" data-file="' +
                        //                                     file +
                        //                                     '"><i class="fa fa-eye"></i> View</span>' +
                        //                                     '<span>' + file +
                        //                                     '</span>' +
                        //                                     '<input type="hidden" accept=".pdf" name="fetch_files[]" class="fileNameInput" value="' +
                        //                                     file + '">' +
                        //                                     '</li>';

                        //                                 $('#' + listId).append(
                        //                                     listItem);
                        //                                 self.uniqueFiles[
                        //                                     fileType].add(
                        //                                     lowerCaseFile);
                        //                             }
                        //                         }
                        //                     });
                        //             });
                        //         } else {
                        //             swal.fire("File Error",
                        //                 "The 'FA No.' does not have files.", "info");
                        //         }
                        //     });
                        // };

                        // // Usage of FileManager
                        // var fileManager = new FileManager();
                        // fileManager.processVouchers(data.financial_advice_grn);

                        // $(document).on('click', '.viewButton', function() {
                        //     var fileName = $(this).data('file');
                        //     const baseUrl = "{{ asset('/public/financial_advice') }}";
                        //     var fileUrl = `${baseUrl}/${fileName}`;

                        //     if (fileName.endsWith('.pdf')) {
                        //         // Open PDF in a new window
                        //         window.open(fileUrl, '_blank');
                        //     } else {
                        //         swal.fire("File Error", "Only PDF files can be viewed.",
                        //             "info");
                        //     }
                        // });

                        // $('#fa').empty();
                        // $('#fa').append('<option value="">--- Select FA No ---</option>');

                        // if (Array.isArray(data.matching_fa_numbers)) {
                        //     $.each(data.financial_advice_grn, function(index, value) {
                        //         var fetchedFaNo = value.fa_no; // Store fetched fa_no value
                        //         $('#example11 tbody tr').each(function() {
                        //             var faNoInTable = $(this).find('[name^="voucher["]')
                        //                 .find('[name$="[fa_no]"]').val();
                        //             if (faNoInTable !== undefined && faNoInTable !==
                        //                 '' && faNoInTable === fetchedFaNo) {
                        //                 $('#fa option[value="' + fetchedFaNo + '"]')
                        //                     .remove(); // Remove fetched fa_no from the dropdown
                        //             }
                        //         });
                        //     });

                        //     $.each(data.matching_fa_numbers, function(index, value) {
                        //         if (value && typeof value.fa_no !== 'undefined') {
                        //             $('#fa').append('<option value="' + value.fa_no + '">' +
                        //                 value.fa_no + '</option>');
                        //         } else {
                        //             console.error('Invalid fa_no value:', value);
                        //         }
                        //     });
                        // } else {
                        //     console.error('matching_fa_numbers is not an array or is undefined:', data
                        //         .matching_fa_numbers);
                        // }

                        // $('#comp_code').empty();
                        // $('#comp_code').append('<option value="">--------- Select ---------</option>');
                        // $.each(data.company_codes, function(index, value) {
                        //     $('#comp_code').append('<option value="' + value.company_code +
                        //         '">' + value.company_code + ' (' + value.company_name +
                        //         ')' + '</option>');
                        // });

                        // $('#titleOfVendor').empty();
                        // $('#titleOfVendor').append(
                        //     '<option value="">--------- Select ---------</option>');
                        // $.each(data.vendor_company_list, function(index, value) {
                        //     $('#titleOfVendor').append('<option value="' + value
                        //         .vendor_company_name + '">' + value.vendor_company_name +
                        //         '</option>');
                        // });

                        // var currentTotal1 = parseInt(data.financial_advice_grn[0].total_of_total_purchase_amount);
                        // cumulativeTotal1 += currentTotal1;

                        // $('#totalInvoiceAmount').val(cumulativeTotal1.toFixed(2));

                        // $('#example11 tbody tr').each(function(index, row) {

                        //     $('#comp_code').val(data.financial_advice_grn[0].company_code)
                        //         .trigger('change');
                        //     $('#titleOfVendor').val(data.financial_advice_grn[0]
                        //         .title_of_vendor).trigger('change');

                        //     $(row).find('.gp_acc_code').attr('id', 'group_acc_code' +
                        //         count).removeClass('gp_acc_code').addClass(
                        //         'group_acc_code');

                        //     $(row).find('.dept_listing').attr('id', 'dpt_lst' + count)
                        //         .removeClass('dept_listing').addClass('dpt_lst');

                        //     $('#group_acc_code' + count).select2();
                        //     $('#dpt_lst' + count).select2();
                        //     count++;
                        // });

                        // TotalPrice();
                        // calculateTotalAmountPayable();
                        // $('#loadervif').hide();
                        $('.select2').select2();
                    },
                    error: function(xhr, status, error) {
                        console.error(error);
                        $('#loadervif').hide();

                    }
                });
            }
            var rowIndex = autoRowCount;
            var counting = 0;

            var dpt = @json($d);
            var proj = @json($p);
            var inst = @json($i);
            var sub = @json($sub);
            var wtr = @json($wtr);


            function disableSelectOptions(selector) {
                $(selector).empty().append('<option value="" selected>No data found</option>');
            }

            function getMessage(count) {
                if (count === 1) {
                    return "1st Row Added";
                } else if (count === 2) {
                    return "2nd Row Added";
                } else if (count === 3) {
                    return "3rd Row Added";
                } else if (count > 3 && count < 21) {
                    return count + "th Row Added";
                } else {
                    var suffixes = ["th", "st", "nd", "rd"];
                    var lastDigit = count % 10;
                    var lastTwoDigits = count % 100;

                    var suffix = suffixes[0];

                    if (lastTwoDigits < 11 || lastTwoDigits > 13) {
                        if (lastDigit >= 1 && lastDigit <= 3) {
                            suffix = suffixes[lastDigit];
                        }
                    }
                    return count + suffix + " Row Added";
                }
            }

            function updateProjectValue(selected) {
                if (!selected || !$(selected).attr('name')) {
                    console.error("Invalid element or missing name attribute in 'selected' parameter.");
                    return;
                }

                var rowIndexMatch = $(selected).attr('name').match(/\d+/);
                if (!rowIndexMatch) {
                    console.error("Row index not found in the name attribute.");
                    return;
                }

                var rowIndex = rowIndexMatch[0];
                var selectedValue = $(selected).val();
                var selectInt = $('[name="voucher[' + rowIndex + '][project_code]"]');

                selectInt.val('');

                if (selectedValue) {
                    var filteredInstitute = $.grep(inst, function(inst) {
                        return inst.institute_code === selectedValue;
                    });

                    if (filteredInstitute.length > 0) {
                        selectInt.val(filteredInstitute[0].project_code);
                    } else {
                        selectInt.val('');
                    }
                }
            }

            function appendDepartmentOptions(selected) {
                var selectedValue = $(selected).val();
                var rowIndex = $(selected).attr('name').match(/\d+/)[0];
                var selectElement = $(`[name="voucher[${rowIndex}][department_code]"]`);
                selectElement.empty().append('<option value="">--------- Select ---------</option>');

                if (selectedValue) {
                    var filteredDepartment = $.grep(dpt, function(dept) {
                        return dept.institute_code === selectedValue;
                    });

                    if (filteredDepartment.length > 0) {
                        $.each(filteredDepartment, function(index, department) {
                            selectElement.append(
                                `<option value="${department.department_code}">${department.department_name} -(${department.department_code})</option>`
                            );
                        });
                    } else {
                        selectElement.append('<option value="" selected>No data found</option>');
                    }
                } else {
                    selectElement.append('<option value="" selected>No data found</option>');
                }
                updateProjectValue(selected);
            }

            function addNewRow() {
                counting++;
                try {
                    var selectedComp = $('[name="company_code"]').val();

                    // Filter institutes
                    var filteredI = $.grep(inst, function(inst) {
                        return inst.company_code === selectedComp;
                    });

                    var newRow = `
            <tr>
                <td style="text-align:center;padding: 18px;">
                    <input type="checkbox" class="deleteRowbyCheckbox">
                </td>
                <td align="center">
                    <h4 style="font-family: fangsong;font-weight: 800;">` + getMessage(counting) +
                        `</h4>
                </td>
                <td align="center" style="position: relative;">
                    <input type="number" 
                        name="voucher[` + autoRowCount + `][grn_no]" 
                        class="form-control " 
                        style="min-width: 100px;">
                </td>
                <td align="center" style="position: relative;">
                    <input type="number" 
                        name="voucher[` + autoRowCount +
                        `][fa_no]" 
                        class="form-control " 
                        style="min-width: 100px;">
                </td>
                <td align="center">
                    <select class="form-select custom-select select2 submitted" style="text-align:center;" name="voucher[` + autoRowCount + `][sub_gl_acc_code]">
                        <option value="">--------- Select ---------</option>
                        ` + $.map(sub, function(s) {
                            return '<option value="' + s.sub_gl_acc_code + '">' +
                                s.sub_gl_acc + ' -(' + s.sub_gl_acc_code + ')</option>';
                        }).join('') + `
                    </select>
                </td>
                <td align="center">
                    <input type="text" class="expened-text" name="voucher[` + autoRowCount +
                        `][project_code]" readonly>
                </td>
                <td align="center">
                    <select class="form-select custom-select select2 submitted" style="text-align:center;" name="voucher[` +
                        autoRowCount + `][institute_code]">
                        <option value="">--------- Select ---------</option>
                        ` + $.map(filteredI, function(inst) {
                            return '<option value="' + inst.institute_code + '">' +
                                inst.institute_name + ' -(' + inst.institute_code + ')</option>';
                        }).join('') +
                        `
                    </select>
                </td>
                <td align="center">
                    <select class="form-select custom-select select2 submitted" style="text-align:center;" name="voucher[` +
                        autoRowCount +
                        `][department_code]">
                        <option value="">--------- Select ---------</option>
                    </select>
                </td>
                 <td align="center">
                    <select class="form-select custom-select select2 submitted" style="text-align:center;" name="voucher[` +
                        autoRowCount + `][wht_id]">
                        <option value="">--------- Select ---------</option>
                        ` + $.map(wtr, function(w) {
                            return '<option value="' + w.old_wtr_id + '">' +
                                w.sub_gl_acc + ' -(' + w.tax_rate + ')</option>';
                        }).join('') + `
                    </select>
                </td>
                <td align="center">
                   <input type="number" name="voucher[` + autoRowCount + `][debit_amount]" placeholder="0.00" class="form-control input4" style="min-width: 100px">
                </td>
                  <td align="center">
                   <input type="number" name="voucher[` + autoRowCount + `][credit_amount]" placeholder="0.00" class="form-control input5" style="min-width: 100px">
                </td>
                  <td align="center">
           <input type="number" name="voucher[` + autoRowCount + `][invoice_no]" placeholder="Invoice No." class="form-control" style="min-width: 100px">
           </td>
            <td align="center">
           <input type="date" name="voucher[` + autoRowCount + `][invoice_date]" class="form-control" style="min-width: 100px">
           </td>
               <td align="center">
           <input type="date" name="voucher[` + autoRowCount + `][delivery_date]" class="form-control" style="min-width: 100px">
           </td>
           <td align="center">
            <input type="text" name="voucher[` + autoRowCount + `][description]" placeholder="Narration" class="expened-text">
            </td>
           </tr>
        `;
                    autoRowCount++;
                    $('#example11 tbody').prepend(newRow);
                    $('.select2').select2();
                } catch (error) {
                    console.error('Error adding new row:', error);
                }
            }

            $(document).on('change', '[name^="voucher"][name$="[institute_code]"]', function() {
                appendDepartmentOptions(this);
            });

            $(document).on('click', '#add_new_row', function() {
                if ($('#company_title').val()) {
                    addNewRow();
                    resetRowIndexAndCounting();

                } else {
                    alert('Please select a company, otherwise the row will not expand.');
                }
            });

            $(document).on('click', '#reject_button', function(e) {
                // alert(1)
                e.preventDefault();
                var remarks = $('#remarks_by_fd').val();
                // alert(remarks)
                var faNo = $('#fa').val();

                $.ajax({
                    url: "{{ route('reject-fa') }}",
                    type: 'POST',
                    dataType: 'JSON',
                    data: {
                        fa: faNo,
                        remarks: remarks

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
                            $('#exampleModal1').modal('hide');
                            swal.fire('Operation Successful',
                                data.message, "success");
                            $('#save').prop('disabled', true);
                            $('#print').prop('disabled', false);
                            $('.submitted').prop('disabled', true);
                            
                        }

                    },
                    error: function(xhr, status, error) {
                        console.error(error);
                        $('#loadervif').hide();

                    }
                });

            });

            $(document).on('click', '#enter', function(e) {
                e.preventDefault();
                loadData();

            });

            $('#titleOfVendor').change(function() {
                var selectedOption = $(this).find(':selected');
                var groupTitle = selectedOption.text().trim().split('-')[0].trim();

                $('#vendor_title').val(groupTitle).prop('disabled', true);
            });


            $('#titleOfVendor').on('change', handleVendorTitleChange);

            $('.select2').select2();

            $(document).on('change', '.project_listing', function() {
                var p_code = $(this).val();
                $.ajax({
                    url: "{{ url('/letter/indent/getinstitutebyproject') }}",
                    method: "POST",
                    data: {
                        'p_code': p_code
                    },
                    success: function(data) {
                        $(this).closest('tr').find(".i_listing").html(data.institute);
                    }.bind(this)
                });
            });

            $(document).on('change', '.faculty_listing', function() {
                var f_code = $(this).val();
                $.ajax({
                    url: "{{ url('/letter/indent/getdeptbyfaculty') }}",
                    method: "POST",
                    data: {
                        'f_code': f_code
                    },
                    success: function(data) {
                        $(this).closest('tr').find(".dept_listing").html(data.dept);
                    }.bind(this)
                });
            });

            $(document).on('change', '.i_listing', function() {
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
                        currentRow.find(".faculty_listing").html(data.faculty);

                        var selectedFacultyOption = currentRow.find(".faculty_listing").find(
                            ':selected');
                        var selectedFacultyCode = selectedFacultyOption.val();

                        if (selectedFacultyCode !== '') {
                            $.ajax({
                                url: "{{ url('/letter/indent/getdeptbyfaculty') }}",
                                method: "POST",
                                data: {
                                    'f_code': selectedFacultyCode
                                },
                                success: function(deptData) {
                                    currentRow.find(".dept_listing").html(deptData
                                        .dept);
                                }
                            });
                        } else {
                            currentRow.find(".dept_listing").html(
                                '<option value="">Select Department</option>');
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

            // Function to reset row index and counting
            function resetRowIndexAndCounting() {
                counting = 0; // Reset the counter
                autoRowCount = 0; // Reset the row index

                // Iterate over table rows and update index and messages
                $('#example11 tbody tr').each(function(index) {
                    counting++;
                    autoRowCount++;

                    // Update row message
                    const message = getMessage(counting);
                    $(this).find('h4').text(message);

                    // Update input names to match the new row index
                    $(this).find('[name]').each(function() {
                        const name = $(this).attr('name');
                        if (name) {
                            const updatedName = name.replace(/\[\d+\]/, `[${index}]`);
                            $(this).attr('name', updatedName);
                        }
                    });
                });
            }

            $('#SelectAllRow').change(function() {
                $('.deleteRowbyCheckbox').prop('checked', $(this).prop('checked'));
            });

            $('#deleteSelected').on('click', function() {
                const selectedRows = $('.deleteRowbyCheckbox:checked');

                selectedRows.closest('tr').remove();

                $('#SelectAllRow').prop('checked', false);

                TotalPrice();
                // Reset counting and row indices
                resetRowIndexAndCounting();

            });

        });
        $(".alert-success").delay(2000).slideUp(300);
    </script>

@endsection
