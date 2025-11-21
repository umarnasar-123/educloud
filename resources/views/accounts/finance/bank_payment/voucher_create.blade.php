@extends('layout.finance_main')
@section('title', 'Bank Payment Voucher')

@section('main')

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">

    <link href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css" rel="stylesheet">
    </head>
    </head>

    <style>
        button#form {
            display: none;
        }
        td {
    font-size: 16px !important;
    font-weight: 600;
}
        .highlight {
            color: white;
            background-color: #333f4f;
        }

        div#ui-datepicker-div {
            width: 350px;
        }

        .bank_details {
            box-shadow: rgba(17, 17, 26, 0.1) 0px 4px 16px, rgba(17, 17, 26, 0.1) 0px 8px 24px, rgba(17, 17, 26, 0.1) 0px 16px 56px;

        }

        .bank_details:hover {
            box-shadow: rgba(0, 0, 0, 0.56) 0px 22px 70px 4px;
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

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        div#ui-datepicker-div {
            width: 350px;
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

        .Btn {
            background: #333F4F;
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

        #submitBtn:hover {
            box-shadow: 0 3px 12px 0 #333F4F;
            transition: all 0.9s ease;
            font-weight: 600;
            background: #fff;
            color: #333F4F;
        }

        #submitBtn {
            background: #333F4F;
        }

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

        .row-with-shadow {
            box-shadow: 6px 12px 6px rgba(0, 0, 0, 0.1);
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
            text-align: center;
            width: 100% !important;
            min-width: 200px;
            max-width: 100% !important;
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

        input#selectAllCheckbox {
            background: white;
        }

        input#input20 {
            width: 100px !important;
        }

        input#result0 {
            width: 100px !important;
        }

        /* Image styles */
        #fileViewer img {
            width: 100%;
            height: auto;
            max-height: 80vh;
            object-fit: contain;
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

        .white-box {
            border: 2px solid #fff;
            border-radius: 10px;
        }

        .fixed-header .page-wrapper,
        .fixed-layout .page-wrapper {
            padding-top: 17px !important;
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

        .fileItem {
            display: grid;
            grid-template-columns: auto auto;
            align-items: center;
            border: 1px solid #ccc;
            border-radius: 5px;
            padding: 5px 10px;
            margin-bottom: 5px;
        }

        .form-control:disabled,
        .form-control[readonly] {
            opacity: 1 !important;
            padding-bottom: 6px !important;
            text-align: center;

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
    </style>

    <div class="card">

        <div class="card-body">
            <div>
                <div class="form-head mb-2 text-center">
                    <div class="white-box p-1">
                        <h4>Accounting Management System</h4>
                        <h4>Hamdard University</h4>
                        <h4>@yield('title')</h4>
                    </div>
                </div>
            </div>

            {{-- container --}}
            <div class="row">
                <div class="col-md-12">
                    @if (session()->has('status'))
                        <div class="alert alert-success">
                            {{ session()->get('status') }}
                        </div>
                    @endif

                    @if (session()->has('errors'))
                        <div class="alert alert-danger">
                            {{ session()->get('errors') }}
                        </div>
                    @endif
                </div>
            </div>
            <div class="row">
                <div style="width: 80%" class="form-width">
                    <div class="">
                        <form id="bank_payment_voucher">
                            @csrf
                            <div class="nav nav-tabs" id="nav-tab" role="tablist"
                                style="gap: 3px; display: grid !important; grid-template-columns: 1fr 1fr 1fr 1fr 1fr 1fr 1fr !important;  border-block-start: 2px solid #343a40; padding-top: 10px; padding-bottom: 2%;">
                                <button type="button" id="create_form" class="btn btn-primary">Create New</button>
                                <button type="submit" id="save" value="save" class="btn btn-primary">Save</button>
                                <button type="button" id="print" onclick="print_pdf()" class="btn btn-primary"
                                    disabled>Print</button>
                                <button id="view" type="button" class="btn btn-primary">Listing</button>
                                <button id="form" type="button" class="btn btn-primary">Form</button>
                            </div>

                            <div id="Advice_modal" class="modal">
                                <div class="modal-content">
                                    <span class="close" onclick="closeModal('Advice_modal')">&times;</span>
                                    <div id="fileViewer">
                                        <h5 style="text-align: center">BANK PAYMENT VOUCHER</h5>
                                        <div class="container mb-3 justify-content-center border pt-0 py-2 rounded row-with-shadow"
                                            style="border-inline: 9px solid #16365c !important; } ">
                                            <div class="row justify-content-center align-items-center g-2">

                                                <div class="col-sm-2">
                                                    <h6 class="mb-0 font-weight-bold" style="text-align: right;">Company
                                                    </h6>
                                                </div>

                                                <div class="col-sm-2">
                                                    <input type="text" style="text-align: left;"
                                                        placeholder="Company Title" id="advice_company" class="form-control"
                                                        readonly>
                                                </div>

                                                <div class="col-md-8">
                                                    <input type="text" style="text-align: left;"
                                                        placeholder="Company Title" id="advice_company_title"
                                                        class="form-control" readonly disabled>
                                                </div>

                                            </div>
                                        </div>

                                        <table id="advice_datatables"
                                            class="appendrowtable display nowrap table table-hover table-responsive table-striped table-bordered"
                                            style="width:100%">
                                            <thead style="color: white;background: #16365c;">
                                                <tr>
                                                    <th>PCRA No.</th>
                                                    <th>PCV No.</th>
                                                    <th>Project</th>
                                                    <th>Institute</th>
                                                    <th>Department / Cost Center</th>
                                                    <th>Title of items</th>
                                                    <th>Measurement of Unit</th>
                                                    <th>Quantity</th>
                                                    <th>Per QTY Price</th>
                                                    <th>Total Amount</th>
                                                    <th>Remarks</th>
                                                    <th><a href="#Advice_modal" class="button"
                                                            onclick="getAll(selectedFileAdvice)">All</a></th>
                                                </tr>
                                            </thead>
                                            <tbody>

                                            </tbody>
                                            <tfoot style=" color: white; background: #16365c;">
                                                <tr>
                                                    <th></th>
                                                    <th></th>
                                                    <th></th>
                                                    <th></th>
                                                    <th></th>
                                                    <th></th>
                                                    <th></th>
                                                    <th></th>
                                                    <th>Total Ammount</th>
                                                    <th id="debit_total"></th>
                                                    <th id="credit_total"></th>
                                                    <th></th>
                                                </tr>
                                            </tfoot>
                                        </table>

                                    </div>
                                </div>
                            </div>

                            <div id="Register_modal" class="modal">
                                <div class="modal-content">
                                    <span class="close" onclick="closeModal('Register_modal')">&times;</span>
                                    <div id="fileViewer">
                                        <h5 style="text-align: center">PETTY CASH REGISTER</h5>
                                        <div class="container mb-3 justify-content-center border pt-0 py-2 rounded row-with-shadow"
                                            style="border-inline: 9px solid #16365c !important; } ">
                                            <div class="row justify-content-center align-items-center g-2">

                                                <div class="col-sm-2">
                                                    <h6 class="mb-0 font-weight-bold" style="text-align: right;">Company
                                                    </h6>
                                                </div>

                                                <div class="col-sm-3">
                                                    <input type="text" style="text-align: left;"
                                                        placeholder="Company Title" id="register_company"
                                                        class="form-control" readonly>
                                                </div>

                                                <div class="col-md-7">
                                                    <input type="text" style="text-align: left;"
                                                        placeholder="Company Title" id="register_company_title"
                                                        class="form-control" readonly disabled>
                                                </div>

                                            </div>
                                        </div>

                                        <table id="register_datatables"
                                            class="appendrowtable display nowrap table table-hover table-responsive table-striped table-bordered"
                                            style="width:100%">
                                            <thead style="color: white;background: #16365c;">
                                                <tr>
                                                    <th>PCV No.</th>
                                                    <th>Project</th>
                                                    <th>Institute</th>
                                                    <th>Department / Cost Center</th>
                                                    <th>Title of items</th>
                                                    <th>Measurement of Unit</th>
                                                    <th>Quantity</th>
                                                    <th>Per QTY Price</th>
                                                    <th>Total Amount</th>
                                                    <th>Remarks</th>
                                                    <th><a href="#Register_modal" class="button"
                                                            onclick="getAll(selectedFileRegister)">All</a></th>
                                                </tr>
                                            </thead>
                                            <tbody>

                                            </tbody>
                                            <tfoot style=" color: white; background: #16365c;">
                                                <tr>
                                                    <th></th>
                                                    <th></th>
                                                    <th></th>
                                                    <th></th>
                                                    <th></th>
                                                    <th></th>
                                                    <th></th>
                                                    <th>Total Ammount</th>
                                                    <th id="register_total"></th>
                                                    <th></th>
                                                    <th></th>
                                                </tr>
                                            </tfoot>
                                        </table>

                                    </div>
                                </div>
                            </div>
                            <div class="modal fade" id="exampleModalCenter" tabindex="-1" role="dialog"
                                aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="exampleModalLongTitle">All Documents</h5>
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
                                            {{-- <button type="button" class="btn btn-primary">Save changes</button> --}}
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div id="fileModal" class="modal">
                                <div class="modal-content">
                                    <span class="close" onclick="closeModal('fileModal')">&times;</span>
                                    <div id="fileViewer"></div>
                                </div>
                            </div>

                            <div class="loader"></div>
                            <input type="hidden" name="saved_as" id="saved_as" value=''>
                            <input type="hidden" name="total_amount" id="total_amount" value='0'>
                            <input type="hidden" name="pab_no">

                            <div class="form">
                                <div class="row">
                                    <div class="col-md-9">
                                        <input type="hidden" name="cms_result" id="cms_result" value="[]">
                                        <div class="container mb-3 justify-content-center border pt-0 py-2 rounded row-with-shadow"
                                            style="border-inline: 9px solid #16365c !important; } ">
                                            <div class="row justify-content-center align-items-center g-2">

                                                @php
                                                    $value = DB::table('transactions')
                                                        ->select(
                                                            DB::raw(
                                                                'MAX(TO_NUMBER(UMS_TRANSACTION_ID)) as UMS_TRANSACTION_ID',
                                                            ),
                                                        )
                                                        ->value('UMS_TRANSACTION_ID');

                                                    $ums_transaction_id = $value + 1;

                                                @endphp

                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label class="mb-0 font-weight-bold">BPV No.</label>
                                                        <div class="input-group mb-0 form-input">
                                                            <input type="text" class="form-control custom-placeholder"
                                                                name="bpv_no" readonly id="bpv_no" value=""
                                                                placeholder="Auto Generated ID"
                                                                style="border: 2px solid #c1c1c1;height: 32px !important;">
                                                        </div>
                                                    </div>
                                                </div>
                                                <input type="hidden" name="type_of_voucher" id="type_of_voucher"
                                                    value="">
                                                <div class="col-md-6">
                                                    <div class="form-group">

                                                        <label class="mb-0 font-weight-bold">Transaction No.</label>
                                                        <div class="input-group mb-0 form-input">
                                                            <select name="code" id="check_code"
                                                                class="form-control form_wrapper select2 submitted">
                                                                <option value="" selected>Select</option>
                                                                @foreach ($List as $item)
                                                                    <option value="{{ $item['id'] }}"
                                                                        data-type="{{ $item['voucher_type'] }}">
                                                                        {{ $item['id'] }} ({{ $item['voucher_type'] }})
                                                                        ({{ $item['submit_type'] }})
                                                                    </option>
                                                                @endforeach
                                                            </select>

                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-2">
                                                    <div class="form-group">


                                                        <div class="input-group mt-3 ">

                                                            <button type="button" id="fetch"
                                                                class="btn btn-primary ml-2">Fetch</button>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label class="mb-0 font-weight-bold"> Payment Date :</label>
                                                        <div class="input-group mb-0 form-input">
                                                            <input type="date" name="value_date" id="value_date"
                                                                placeholder="Date" class="form-control" value=""
                                                                style="height: 32px !important;">
                                                            <div class="input-group-append">
                                                                <span class="input-group-text" id="calendar-icon"><i
                                                                        class="fas fa-calendar"></i></span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label class="mb-0 font-weight-bold"> Transaction Date :</label>
                                                        <div class="input-group mb-0 form-input">
                                                            <input type="date" name="posting_date" id="posting_date"
                                                                placeholder="Date" class="form-control"
                                                                value="<?php echo date('Y-m-d'); ?>"
                                                                style="height: 32px !important;">
                                                            <div class="input-group-append">
                                                                <span class="input-group-text" id="calendar-icon"><i
                                                                        class="fas fa-calendar"></i></span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label class="mb-0 font-weight-bold"> Recieving in FD Date
                                                            :</label>
                                                        <div class="input-group mb-0 form-input">
                                                            <input type="date" name="recieing_date" id="recieing_date"
                                                                placeholder="Date" class="form-control"
                                                                value="<?php echo date('Y-m-d'); ?>"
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

                                        <!-- Company Code Row -->
                                        <div class="row mb-2 align-items-center border py-2 rounded row-with-shadow"
                                            style="border-block: 9px solid #16365c !important;">

                                            <div class="col-md-2">
                                                <h6 class="mb-0 font-weight-bold" style="text-align: right;">Company</h6>
                                            </div>

                                            <div class="col-md-3">
                                                <select name="assign_company" id="check_assign_company"
                                                    class="form-control form_wrapper select2 submitted">
                                                    <option value="" disabled selected>Select</option>
                                                </select>
                                            </div>

                                            <div class="col-md-7">
                                                <input type="text" style="text-align: left;"
                                                    placeholder="Company Title" id="company_title" class="form-control"
                                                    disabled>
                                            </div>

                                            <div class="col-md-2">
                                                <h6 class="mb-0 font-weight-bold" style="text-align: right;">Beneficiary
                                                    Name</h6>
                                            </div>

                                            <div class="col-md-3">
                                                <select name="assign_beneficiary_id" id="check_assign_beneficiary"
                                                    class="form-control form_wrapper select2 submitted">
                                                    <option value="" disabled selected>Select</option>
                                                </select>
                                            </div>

                                            <div class="col-md-7">
                                                <input type="text" style="text-align: left;"
                                                    placeholder="Beneficiary Title" id="beneficiary_title"
                                                    class="form-control" disabled>
                                            </div>

                                            <div class="col-sm-2">
                                                <h6 class="mb-0 font-weight-bold" style="text-align: right;">Payment Mode
                                                </h6>
                                            </div>

                                            <div class="col-sm-3">
                                                <select name="assign_payment_mode" id="check_assign_payment_mode"
                                                    class="form-control form_wrapper select2 submitted">

                                                </select>
                                            </div>

                                            <div class="col-md-2">
                                                <h6 class="mb-0 font-weight-bold" style="text-align: right;">Transfer
                                                    Amount</h6>
                                            </div>

                                            <div class="col-md-5">
                                                <input type="text" style="text-align: left;" placeholder="Amount"
                                                    id="transfer_amount" class="form-control">
                                            </div>
                                            <div class="col-sm-2">
                                                <h6 class="mb-0 font-weight-bold" style="text-align: right;">Additional
                                                    Documents</h6>
                                            </div>

                                            <div class="col-sm-6">
                                                <input type="file" name="all_documents[]" multiple id="documentsInput"
                                                    accept=".pdf">
                                                <div id="previewArea"></div>
                                            </div>


                                        </div>
                                    </div>

                                </div>

                                <div class="table-responsive m-t-40">
                                    <div align="right" class="mb-2 d-none" id = "actionDiv">
                                        <button id="add_new_row" type="button" class="btn btn-primary submitted">
                                            <i class="fa fa-plus"></i> Add Row
                                        </button>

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
                                    <table id="myDataTable"
                                        class="appendrowtable display nowrap table table-hover table-responsive table-striped table-bordered"
                                        style="width:100%">
                                        <thead style="color: white;background: #16365c;">
                                            <tr>
                                                <th style="text-align:center;"> <input type="checkbox" id="SelectAllRow">
                                                </th>
                                                <th>JV/VI No.</th>
                                                {{-- <th>Sub GL Code</th> --}}
                                                <th>Title of Sub GL Account</th>
                                                <th>Project</th>
                                                <th>Institue / Operating Unit</th>
                                                <th>Department / Cost Center</th>
                                                <th>Chq No/cash</th>

                                                <th>WHT</th>
                                                {{-- <th>WHT Amount DR</th>
                                        <th>WHT Amount CR</th> --}}
                                                <th>Debit Amount</th>
                                                <th>Credit Amount</th>
                                                <th>Remarks</th>
                                            </tr>
                                        </thead>
                                        <tbody>

                                        </tbody>

                                        <tfoot style=" color: white; background: #16365c;">
                                            <tr>
                                                <th>Total Amount</th>
                                                <th></th>
                                                {{-- <th></th> --}}
                                                <th></th>
                                                <th></th>
                                                <th></th>
                                                <th></th>
                                                <th></th>
                                                <th></th>
                                                <th id="debiting"></th>
                                                <th id="crediting"></th>
                                                <th></th>
                                            </tr>
                                        </tfoot>

                                        <tfoot style=" color: white; background: #16365c !important;">
                                            <tr>
                                                <td class="credit_row_th"></td>
                                                <td class="credit_row_th"></td>
                                                <td style="display: none" class="credit_row_th" id="sub_gl_code"></td>
                                                <td class="credit_row_th" id="sub_gl_code_name"></td>
                                                <td class="credit_row_th" id="project_code"></td>
                                                <td class="credit_row_th"></td>
                                                <td class="credit_row_th"></td>

                                                <td class="credit_row_th" id="cash"></td>
                                                <td class="credit_row_th"></td>
                                                <td class="credit_row_th"></td>
                                                {{-- <td class="credit_row_th"></td>
                                        <td class="credit_row_th"></td> --}}
                                                <td class="credit_row_th" id="credit_amount">0.00</td>
                                                <td class="credit_row_th" id="description"></td>
                                                <td style="display: none" class="credit_row_th" id="type"></td>
                                            </tr>
                                        </tfoot>
                                    </table>

                                    {{-- <button type="button" id="deleteSelected" class="btn btn-danger"><svg
                                xmlns="http://www.w3.org/2000/svg" style="margin-right: 3px;" width="16"
                                height="16" fill="currentColor" class="bi bi-trash" viewBox="0 0 16 16">
                                <path
                                    d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5Zm2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5Zm3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0V6Z" />
                                <path
                                    d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1v1ZM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4H4.118ZM2.5 3h11V2h-11v1Z" />
                            </svg>Delete
                        </button> --}}

                                </div>
                            </div>


                    </div>

                    <div class="card show_table " style="display: none">

                        <div class="card-body">
                            <h4 class="card-title"></h4>
                            <h6 class="card-subtitle"></h6>
                            <div class="table-responsive  scrollitm-t-40">

                                <table id="example23"
                                    class="display nowrap text-center table table-hover table-striped table-bordered"
                                    cellspacing="0" width="100%">

                                    <thead>
                                        <tr>
                                            <th></th>

                                            <th>View</th>
                                            <th>Voucher No.</th>
                                            {{-- <th>Voucher Type</th> --}}
                                            <th>Beneficiary</th>
                                            <th>Amount</th>
                                            <th>Payment status</th>
                                            <th>Payment Date</th>
                                            <th>Doc Receving date</th>
                                            <th>Day difference</th>
                                            <th>Payment Mode</th>
                                            <th>Level 1</th>
                                            <th>Level 2</th>
                                            <th>Level 3</th>
                                            <th>Level 4</th>

                                            {{-- <th>Level 5</th> --}}
                                            {{-- <th>Debit</th>
                                    <th>Credit</th> --}}
                                        </tr>
                                    </thead>

                                    <tbody>

                                        @foreach ($bpv as $key => $item)
                                            <tr>
                                                <td>
                                                    <button type="button" class="btn btn-primary" data-toggle="modal"
                                                        data-target="#exampleModalCenter"
                                                        onclick="getdocs({{ $item->transaction_id }})"
                                                        class="btn btn-primary"> docs</button>
                                                </td>
                                                <td>
                                                    <a target="_blank"
                                                        href="/acc/bankpayment/pdf/{{ $item->transaction_id }}">
                                                        <i style="color: #3a825f;" class="fas fa-print mr-4"></i>
                                                    </a>
                                                </td>

                                                <td>{{ $item->transaction_id }}</td>
                                                {{-- <td>{{$item->t_type}}</td> --}}
                                                <td>{{ $item->beneficiary_name }}</td>
                                                <td>{{ $item->total_amount }}</td>
                                                <td>
                                                    @if (isset($item->payment_date))
                                                        <a style="padding: 5px;color:white"
                                                            class="badge badge-success">Paid</a>
                                                    @else
                                                        <a style="padding: 5px;color:white"
                                                            class="badge badge-danger">UnPaid</a>
                                                    @endif
                                                </td>
                                                <td>{{ isset($item->payment_date) ? \Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $item->payment_date)->format('j-M-Y') : '' }}
                                                </td>
                                                <td>{{ isset($item->recieving_date) ? \Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $item->recieving_date)->format('j-M-Y') : '' }}
                                                </td>
                                                <td>
                                                    @if (isset($item->payment_date) && isset($item->recieving_date))
                                                        {{ \Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $item->recieving_date)->diffInDays(
                                                            \Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $item->payment_date),
                                                        ) }}
                                                        days
                                                    @else
                                                        Not available
                                                    @endif
                                                </td>
                                                <td style="text-transform: capitalize;">
                                                    @if ($item->payment_mode == 'online')
                                                        <a style="padding: 5px;color:white"
                                                            class="badge badge-info">{{ $item->payment_mode }}</a>
                                                    @else
                                                        <a style="padding: 5px;color:white"
                                                            class="badge badge-success">{{ $item->payment_mode }}</a>
                                                    @endif
                                                </td>
                                                @foreach ($item->level as $val)
                                                    @if ($val->status == 'approved')
                                                        <td><button class="badge badge-success">approved</button></td>
                                                    @elseif ($val->status == 'revert')
                                                        <td><button class="badge badge-danger">revert</button></td>
                                                    @elseif ($val->status == 'pending')
                                                        <td><button class="badge badge-warning">pending</button></td>
                                                    @elseif ($val->status == 'reject')
                                                        <td><button class="badge badge-danger">reject</button></td>
                                                    @elseif ($val->status == 'wait')
                                                        <td><button class="badge badge-info">wait</button></td>
                                                    @endif
                                                @endforeach
                                                {{-- <td><a href="{{ route('withholdingtaxrate-inner', ['id' => $item->id]) }}"
                                                style="font-size: 10px" class="btn btn-primary" target="_blank">Tax Rate
                                                Detail
                                            </a>
                                        </td> --}}
                                            </tr>
                                        @endforeach

                                    </tbody>

                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <div style=" width: 20%;border: 2px solid;text-align:center;background-color:white!important"
                    class="doc form-width">
                    <div>

                        <!-- Content goes here -->
                        <h5 style="text-align: center">Documents</h5>


                        <div style="margin-top:10px;padding:10px;" class="bank_details">
                            <div class="col-md-12" style="background-color: #333f4f">
                                <strong class="col-md-12 mt-3 radius" style="color: white; text-align: left;">Bank
                                    Details</strong>
                            </div>

                            <div class="row col-md-12 mt-3">
                                <label for="">Benficiary: </label>
                                <label class="highlight radius ml-1" id="beneficiary"></label>
                            </div>

                            <div class="row col-md-12">
                                <label for="">Title : </label>
                                <br>
                                <input type="text" name="pay_to" class="highlight radius ml-1" id="bank" />

                            </div>

                            <div class="row col-md-12">
                                <label for="">Branch Code: </label>
                                <label class="highlight radius ml-1" id="branch_code"></label>
                            </div>

                            <div class="row col-md-12">
                                <label for="">Account No: </label>
                                <label class="highlight radius ml-1" id="acoount_number"></label>
                            </div>
                        </div>

                        <div id="document" style="margin-top:10px;padding:10px;" class="bank_details"></div>
                    </div>
                </div>
            </div>
            </form>
            <script>
                let selectedFiles = [];

                document.getElementById('documentsInput').addEventListener('change', function(e) {
                    const previewArea = document.getElementById('previewArea');
                    previewArea.innerHTML = ''; // Clear previous previews

                    selectedFiles = Array.from(e.target.files); // Store selected files

                    selectedFiles.forEach((file, index) => {
                        const fileReader = new FileReader();

                        fileReader.onload = function(e) {
                            const fileType = file.type;

                            const filePreviewWrapper = document.createElement('div');
                            filePreviewWrapper.style.position = 'relative';
                            filePreviewWrapper.style.display = 'inline-block';
                            filePreviewWrapper.style.margin = '10px';
                            filePreviewWrapper.style.cursor = 'pointer'; // Make the div clickable

                            // Create a cross (×) button to remove the file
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
                                event.stopPropagation(); // Prevent opening file when clicking the cross
                                removeFile(index); // Call function to remove file
                            };

                            filePreviewWrapper.appendChild(removeButton);

                            // Preview for images
                            if (fileType.startsWith('image/')) {
                                const img = document.createElement('img');
                                img.src = e.target.result;
                                img.width = 100; // Set width for preview
                                filePreviewWrapper.appendChild(img);
                            }
                            // Preview for PDFs
                            else if (fileType === 'application/pdf') {
                                const iframe = document.createElement('iframe');
                                iframe.src = e.target.result;
                                iframe.width = '100%';
                                iframe.height = '200px'; // Set height for preview
                                filePreviewWrapper.appendChild(iframe);

                                // Open PDF in a new tab when clicking the div
                                filePreviewWrapper.onclick = function() {
                                    const pdfWindow = window.open();
                                    pdfWindow.location = e.target.result; // Open the PDF in a new tab
                                };
                            }
                            // For other files, just display the file name
                            else {
                                const p = document.createElement('p');
                                p.textContent = file.name;
                                filePreviewWrapper.appendChild(p);
                            }

                            previewArea.appendChild(filePreviewWrapper);
                        };

                        fileReader.readAsDataURL(file);
                    });
                });

                // Function to remove file from selected list and preview
                function removeFile(index) {
                    selectedFiles.splice(index, 1); // Remove the file from selected files

                    // Update file input with the remaining files
                    const dataTransfer = new DataTransfer();
                    selectedFiles.forEach(file => dataTransfer.items.add(file));
                    document.getElementById('documentsInput').files = dataTransfer.files;

                    // Rebuild the preview area
                    const event = new Event('change');
                    document.getElementById('documentsInput').dispatchEvent(event);
                }
            </script>
            <script>
                function getdocs(id) {
                    $('.modal-body').html('')
                    var baseUrl = "{{ asset('public/petty_cash/voucher') }}";
                    var baseUrl1 = "{{ asset('public/bank_payment/docs') }}";

                    // alert(1)
                    // Get the value of data-jv
                    var transactionId = id;
                    // AJAX request
                    $.ajaxSetup({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                    });
                    $.ajax({
                        url: '/bankpayment/getdocs', // Replace with your actual endpoint
                        type: 'POST', // Use the appropriate HTTP method (GET, POST, etc.)
                        data: {
                            id: transactionId, // Pass the transaction ID
                            // Add any other data you want to send
                        },
                        success: function(response) {
                            if (response.status) {
                                if (response.type == 'jv') {

                                    html = ''
                                    for (let index = 0; index < response.pcra.length; index++) {

                                        html +=
                                            `<a target="_blank" href="/acc/pettycash/reimbursementadvice/pdf/${response.pcra[index]}"><h5>Petty cash Reimburement No ${response.pcra[index]}</h5> <br></a>`

                                        html += '<h4>Bills :</h4><br>'



                                        for (let index1 = 0; index1 < response.data[index].length; index1++) {

                                            html +=
                                                `<a target="_blank" href="${baseUrl}/${response.data[index][index1].bill}"><h5>Bill: ${index1}</h5> </a>`;

                                            // $html += '<p>Bills no '++'</p>'
                                            console.log(response.data[index][index1])

                                        }
                                        html += '<hr>'
                                    }
                                    for (let index = 0; index < response.jv_s.length; index++) {
                                        html +=
                                            `<a target="_blank" href="/acc/pettycash/journalvoucher/pdf/${response.jv_s[index]}"><br>Journal Voucher: ${response.jv_s[index]}</a>`;

                                    }
                                    html += '<hr>'

                                    if (response.add.length > 0) {


                                        html += '<h4>Additional Documents</h4>'

                                        for (let index1 = 0; index1 < response.add.length; index1++) {

                                            html +=
                                                `<a target="_blank" href="${baseUrl1}/${response.add[index1]}"><h5>Docs: ${index1}</h5> </a>`;

                                            // $html += '<p>Bills no '++'</p>'


                                        }
                                        html += '<hr>'
                                    }
                                    if (response.fbr_doc) {
                                        url1 = "{{ asset('public/vendor/invoice') }}"

                                        html +=
                                            `<a target="_blank" href="${url1}/${response.fbr_doc}"><h5>FBR docs </h5> </a>`
                                        html += '<hr>'
                                    }
                                    html +=
                                        `<a target="_blank" href="/acc/bankpayment/pdf/${transactionId}"><h5>Bank Payment ${transactionId}</h5> </a>`
                                    $('.modal-body').html('')
                                    $('.modal-body').html(html)


                                } else if (response.type == 'rapv') {
                                    url1 = "{{ asset('public/vendor/invoice') }}"
                                    html = ''
                                    for (let index = 0; index < response.loi.length; index++) {
                                        html +=
                                            `<a target="_blank" href="/letter/indent/pdf/${response.loi[index]}"><br>Loi No: ${response.loi[index]}</a>`;

                                    }
                                    html += '<hr>'


                                    for (let index = 0; index < response.vend_doc.length; index++) {
                                        url = "{{ asset('public/vendor/quotations') }}"
                                        html +=
                                            `<a target="_blank" href="${url}/${response.vend_doc[index]}"><br>vendor document</a>`;

                                    }
                                    html += '<hr>'
                                    for (let index = 0; index < response.cs.length; index++) {
                                        html +=
                                            `<a target="_blank" href="/comparative/statement/print/${response.cs[index]}"><br>CS No: ${response.cs[index]}</a>`;

                                    }
                                    html += '<hr>'

                                    for (let index = 0; index < response.po.length; index++) {

                                        html +=
                                            `<a target="_blank" href="/purchase_order/print/${response.po[index]}/single"><br>Po No: ${response.po[index]}</a>`;

                                    }
                                    html += '<hr>'

                                    for (let index = 0; index < response.jv_s.length; index++) {
                                        html +=
                                            `<a target="_blank" href="/acc/pettycash/journalvoucher/pdf/${response.jv_s[index]}"><br>Journal Voucher: ${response.jv_s[index]}</a>`;

                                    }
                                    html += '<hr>'

                                    html +=
                                        `<a target="_blank" href="${url1}/${response.fbr_doc}"><h5>FBR docs </h5> </a>`
                                    html += '<hr>'
                                    if (response.add.length > 0) {

                                        html += '<h4>Additional Documents</h4>'

                                        for (let index1 = 0; index1 < response.add.length; index1++) {

                                            html +=
                                                `<a target="_blank" href="${baseUrl1}/${response.add[index1]}"><h5>Docs: ${index1}</h5> </a>`;
                                            // $html += '<p>Bills no '++'</p>'
                                        }
                                        html += '<hr>'
                                    }

                                    html +=
                                        `<a target="_blank" href="/acc/bankpayment/pdf/${transactionId}"><h5>Bank Payment ${transactionId}</h5> </a>`
                                    $('.modal-body').html('')
                                    $('.modal-body').html(html)
                                } else if (response.type == 'INV') {
                                    console.log(response.fa_file, "mkkljl");
                                    url2 = "{{ asset('public/vendor/invoice') }}"
                                    var url4 = '/public/financial_advice';
                                    var url3 = '/public/goods_received_note';

                                    html = ''
                                    for (let index = 0; index < response.loi.length; index++) {
                                        html +=
                                            `<a target="_blank" href="/letter/indent/pdf/${response.loi[index]}"><br>Loi No: ${response.loi[index]}</a>`;

                                    }

                                    html += '<hr>'
                                    for (let index = 0; index < response.vend_doc.length; index++) {
                                        url = "{{ asset('public/vendor/quotations') }}"
                                        html +=
                                            `<a target="_blank" href="${url}/${response.vend_doc[index]}"><br>vendor document</a>`;

                                    }
                                    html += '<hr>'
                                    for (let index = 0; index < response.fa_file.length; index++) {
                                        if (index == 0) {
                                            html += '<h6>vendor invoice by vendor:</h6>'
                                        }
                                        if (response.fa_file[index] != null) {
                                            html +=
                                                `<a target="_blank" href="${url4}/${response.fa_file[index]}" ><br>Vendor docs</a>`;
                                        }
                                    }
                                    for (let index = 0; index < response.grn_file.length; index++) {
                                        if (index == 0) {
                                            html += '<h6>DC Challan:</h6>'
                                        }
                                        if (response.grn_file[index] != null) {
                                            html +=
                                                `<a target="_blank" href="${url3}/${response.grn_file[index]}" ><br>DC docs</a>`;
                                        }


                                    }
                                    for (let index = 0; index < response.cs.length; index++) {
                                        html +=
                                            `<a target="_blank" href="/comparative/statement/print/${response.cs[index]}"><br>CS No: ${response.cs[index]}</a>`;

                                    }
                                    html += '<hr>'

                                    for (let index = 0; index < response.po.length; index++) {

                                        html +=
                                            `<a target="_blank" href="/purchase_order/print/${response.po[index]}/single"><br>Po No: ${response.po[index]}</a>`;

                                    }
                                    html += '<hr>'
                                    for (let index = 0; index < response.grn.length; index++) {
                                        html +=
                                            `<a target="_blank" href="/goods/received/notes/pdf/${response.grn[index]}"><br>Grn No: ${response.grn[index]}</a>`;

                                    }
                                    html += '<hr>'


                                    for (let index = 0; index < response.fa.length; index++) {
                                        html +=
                                            `<a target="_blank" href="/pdf/financialadvice/${response.fa[index]}"><br>FA No: ${response.fa[index]}</a>`;

                                    }
                                    html += '<hr>'

                                    for (let index = 0; index < response.vi_s.length; index++) {
                                        html +=
                                            `<a target="_blank" href="/pdf/vendorinvoice/${response.vi_s[index]}"><br>Vendor Invoice: ${response.vi_s[index]}</a>`;

                                    }
                                    html += '<hr>'
                                    html +=
                                        `<a target="_blank" href="${url2}/${response.fbr_doc}"><h5>FBR docs </h5> </a>`

                                    html += '<hr>'
                                    html += '<h4>Additional Documents</h4>'

                                    if (response.add.length > 0) {


                                        html += '<h4>Additional Documents</h4>'

                                        for (let index1 = 0; index1 < response.add.length; index1++) {

                                            html +=
                                                `<a target="_blank" href="${baseUrl1}/${response.add[index1]}"><h5>Docs: ${index1}</h5> </a>`;

                                            // $html += '<p>Bills no '++'</p>'


                                        }
                                        html += '<hr>'
                                    }
                                    html +=
                                        `<a target="_blank" href="/acc/bankpayment/pdf/${transactionId}"><h5>Bank Payment ${transactionId}</h5> </a>`

                                    $('.modal-body').html('')
                                    $('.modal-body').html(html)
                                } else {
                                    url2 = "{{ asset('public/vendor/invoice') }}"

                                    console.log('hi')
                                    html = ''
                                    html += '<h4>Additional Documents</h4>'

                                    for (let index1 = 0; index1 < response.add.length; index1++) {

                                        html +=
                                            `<a target="_blank" href="${baseUrl1}/${response.add[index1]}"><h5>Docs: ${index1}</h5> </a>`;

                                        // $html += '<p>Bills no '++'</p>'


                                    }
                                    html += '<hr>'
                                    html += '<hr>'
                                    html +=
                                        `<a target="_blank" href="${url2}/${response.fbr_doc}"><h5>FBR docs </h5> </a>`
                                    html +=
                                        `<a target="_blank" href="/acc/bankpayment/pdf/${transactionId}"><h5>Bank Payment ${transactionId}</h5> </a>`
                                    $('.modal-body').html('')
                                    $('.modal-body').html(html)
                                }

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
                    })

                }
            </script>

        @endsection

        @section('script')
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

            <!-- select2 -->
            <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0/css/select2.min.css" rel="stylesheet" />
            <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0/js/select2.min.js"></script>

            <script src="https://cdn.datatables.net/datetime/1.5.4/js/dataTables.dateTime.min.js"></script>
            <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.2/moment.min.js"></script>
            <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert2/11.10.8/sweetalert2.all.js"></script>
            <meta name="csrf-token" content="{{ csrf_token() }}" />

            <script>
                // $("#view").click(function() {
                //     if ($('#view').html() == 'Form') {
                //         // $('.form-width').remove('col-lg-10')
                //         // $('.form-width').addClass('col-lg-12')
                //         $('.show_table').hide()
                //         $('.form').show()
                //         $('#view').text('Listing')

                //     } else {
                //         $('.form').hide()
                //         $('.show_table').show()
                //         $('#view').text('Form')
                //     }
                // })
                $(document).on('input', '.input4,.input5', function() {

                    TotalPrice();
                });

                function TotalPrice() {
                    var totalCr = 0;
                    var totalDr = 0;

                    $("tr").each(function() {
                        var amount3 = parseFloat($(this).find('.input4').val()) || 0;
                        var amount4 = parseFloat($(this).find('.input5').val()) || 0;
                        totalCr += amount4;
                        totalDr += amount3;
                        // alert($(this).find('.input5').val())
                    });

                    $("#crediting").html(totalCr);
                    $("#crediting1").val(totalCr);

                    $("#debiting").html(totalDr);
                    $("#debiting1").val(totalDr);

                }
                $(document).ready(function() {
                    // responsive table

                    $('#example23').DataTable({
                        responsive: true,
                        "lengthChange": true,
                        "paging": true,
                        dom: 'Blfrtip',
                        buttons: [
                            'csv', 'excel'
                        ]
                    });
                    // $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass(
                    //     'btn btn-primary mr-1');
                });

                jQuery('#view').click(function() {
                    jQuery('.form-width').eq(0).css('width', '100%'); // Set first div to 100%
                    jQuery('.form-width').eq(1).css('width', ''); // Remove width from second div
                    jQuery('.form').hide();
                    jQuery('.show_table').show();
                    jQuery('.doc').hide();
                    jQuery(this).hide();
                    jQuery('#form').show();
                });

                jQuery('#form').click(function() {
                    jQuery('.form-width').eq(0).css('width', '80%'); // Set first div back to 80%
                    jQuery('.form-width').eq(1).css('width', '20%'); // Set second div back to 20%
                    jQuery('.form').show();
                    jQuery('.show_table').hide();
                    jQuery('.doc').show();
                    jQuery(this).hide();
                    jQuery('#view').show();
                });

                //Submit Form
                //-----------------------------------------------------------------------
                $("#save").click(function() {
                    $('#saved_as').val('active');
                    var formData = new FormData($("#bank_payment_voucher")[0]);
                    var url = "{{ route('BankPaymentVoucher-Store') }}";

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
                                if (Array.isArray(data.message)) {
                                    var string = data.message.join('\n');

                                } else {
                                    var string = data.message
                                }
                                swal.fire('error',
                                    string, "error");
                            }
                            if (data.status) {
                                $('#bpv_no').val(data.id)

                                swal.fire('Operation Successful',
                                    data.message, "success");
                                $('#save').prop('disabled', true);
                                $('#print').prop('disabled', false);
                                $('.submitted').prop('disabled', true);
                            }
                        }
                    });

                    return false;
                });

                //Print Form
                //-----------------------------------------------------------------------
                function print_pdf() {

                    var bpv_no = $('#bpv_no').val();
                    // alert(bpv_no);

                    var url = '/acc/bankpayment/pdf/' + bpv_no;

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

                            swal.fire('Bank Payment Voucher Downloaded',
                                data.message, "success");
                            var blob = new Blob([data], {
                                type: 'application/pdf'
                            });

                            var link = document.createElement('a');
                            link.href = window.URL.createObjectURL(blob);
                            link.download = 'bpv.pdf';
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
                    window.location.href = "{{ route('BankPaymentVoucher-index') }}";
                });

                $(document).ready(function() {

                    $.ajaxSetup({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                    });
                    result = []
                    var rowCount = 0;

                    function update_list(list, data) {
                        for (var i = 0; i < list.length; i++) {
                            result.push(list[i]);
                        }
                        for (var i = 0; i < result.length; i++) {
                            if (result[i].debit_amount == 0) {
                                result[i].sub_gl_acc_code = data.sub_gl_code;
                                result[i].sub_gl_acc = data.sub_gl_acc;
                            }
                        }
                        $('#cms_result').val(JSON.stringify(result))
                    }


                    function updateRowCount() {
                        rowCount = $('#myDataTable tbody tr').length;
                        console.log("Updated row count: ", rowCount);
                        return rowCount;
                    }

                    var isfirst = 1
                    var debit = 0
                    var List = []
                    var tax_amount = 0
                    var credit = 0
                    count = 0

                    $('#fetch').click(function() {

                        var selectedOption = $('#check_code').find(':selected');
                        var type = selectedOption.data('type');

                        $.ajax({
                            type: 'POST',
                            url: '/acc/bankpayment/getData',
                            data: {
                                id: selectedOption.val(),
                                type: type,
                                isfirst: isfirst,
                                debit_total: debit,
                                count: count
                            },

                            beforeSend: function() {
                                $('.loader').show();
                            },

                            complete: function() {
                                $('.loader').hide();
                            },

                            success: function(data) {

                                if (!data.status) {

                                    swal.fire(data.type,
                                        data.message, "error");
                                }

                                if (data.status) {
                                    count = data.count
                                    console.log(result, 'function')
                                    if (data.type) {
                                        $('#type_of_voucher').val(data.type)

                                    }
                                    if (isfirst == 1) {
                                        List = data.t_list
                                        $('#check_code').empty()
                                        $('#check_code').append(
                                            '<option value="" selected>Select</option>');
                                        console.log(List);
                                        $.each(List, function(index, item) {
                                            $('#check_code').append('<option value="' + item
                                                .ums_transaction_id + '" data-type="' + data
                                                .type + '" >' +
                                                item.ums_transaction_id +
                                                '</option>');
                                        });

                                    } else if (isfirst == 0) {
                                        var faNo = $('#check_code').val();

                                        // Iterate through each option in the #fa select element
                                        $('#check_code').each(function() {
                                            // Check if the option's value is equal to the selected value
                                            if ($(this).val() === faNo) {

                                                // Remove the selected option
                                                $('#check_code option[value="' + faNo + '"]')
                                                    .remove();
                                                // Trigger Select2 to reflect the changes
                                                $('#check_code').trigger('change');
                                            }
                                            $('#check_code').val("");
                                        });
                                    }
                                    $('#document').append(data.document)
                                    $('#myDataTable tbody').append(data.row);
                                    updateRowCount();
                                    $('#check_assign_company').empty();
                                    $('#check_assign_company').html(data.company_list)
                                    $('#company_title').val(data.seleted_company)
                                    $('#check_assign_beneficiary').empty();
                                    $('#check_assign_beneficiary').html(data.beneficiary_list)
                                    $('#beneficiary_title').val(data?.selected_beneficiary?.name)
                                    $('#beneficiary').html(data?.selected_beneficiary?.name)
                                    $('#bank').val(data?.selected_beneficiary?.bank_title)
                                    $('#branch_code').html(data?.selected_beneficiary?.branch_code)
                                    $('#acoount_number').html(data?.selected_beneficiary?.account_no)
                                    $('#check_assign_payment_mode').empty();
                                    $('#check_assign_payment_mode').html(data.payment_list)
                                    $('.highlight').css('padding', '5px')
                                    // $('#sub_gl_code').html(
                                    //     `<input type="hidden" value="${data.credit_row.sub_gl_code}"  name="voucher[${data.count}][sub_gl_acc_code]" readonly placeholder="Invoice No." class="form-control" style="min-width: 100px">`
                                    // )
                                    console.log(data);

                                    if (data.showAddRowButton === true) {
                                        $('#actionDiv').removeClass(
                                            'd-none'); // Remove 'd-none' to show the element
                                    } else {
                                        $('#actionDiv').addClass(
                                            'd-none'); // Add 'd-none' to hide the element
                                    }
                                    $('#sub_gl_code_name').html(function() {
                                        let options = '';
                                        const selectedCode = 350032;
                                        const selectedName = "MEEZAN BANK H.U. PLS 0102804485";

                                        data.credit_row.banks.forEach(bank => {
                                            options += `<option value="${bank.sub_gl_acc_code}" 
                                                            ${bank.sub_gl_acc_code == selectedCode ? 'selected' : ''}>
                                                            ${bank.sub_gl_acc}
                                                        </option>`;
                                        });

                                        // Return the select element and the hidden input field
                                        return `
                                            <select class="select2 sub_gl_acc_c" 
                                                    name="voucher[${data.count}][sub_gl_acc_code]" 
                                                    style="min-width: 200px;" 
                                                    id="sub_gl_acc_select_${data.count}">
                                                ${options}
                                            </select>
                                            <input type="hidden" 
                                                name="voucher[${data.count}][sub_gl_acc]" 
                                                id="hidden_sub_gl_acc_${data.count}" 
                                                value="${selectedName}">
                                        `;

                                    });

                                    $('#project_code').html(
                                        `<input type="text"  class="expened-text" style="min-width: 200px" readonly value="${data.credit_row.project_code}"  name="voucher[${data.count}][project_code]" readonly placeholder="Invoice No." class="form-control" style="min-width: 100px">`
                                    )
                                    debit = data.debit_total

                                    update_list(data.result, data.credit_row);
                                    $('#debiting').html(debit);
                                    tax_amount += data.tax_credit_amount;
                                    $('#credit_amount').html(
                                        `<input type="number" name="voucher[${data.count}][credit_amount]" value="${tax_amount ? Math.round(debit - tax_amount): debit}"  placeholder="0.00" class="form-control input5" style="min-width: 100px" >`
                                    )
                                    $('#description').html(
                                        `<input type="text" 
                                                class="expened-text form-control" 
                                                style="min-width: 200px" 
                                                value="${data.credit_row.remarks}"  
                                                name="voucher[${data.count}][description]"  
                                                placeholder="description">`
                                    );

                                    $('#type').html(
                                        `<input type="text"  class="expened-text" style="min-width: 200px"  name="voucher[${data.count}][type]" value="bank"  placeholder="description" class="form-control" style="min-width: 100px">`
                                    )

                                    $('#cash').html(
                                        ` <input type="text" name="voucher[${data.count}][cash]" value=""  placeholder="" value="0" class="form-control " style="min-width: 100px" >`
                                    )
                                    $('#crediting').html(Math.round(debit))
                                    if (data.tax_credit_amount != null) {
                                        $('#tax').html(Math.round(data.tax_credit_amount))

                                    }

                                    $('#transfer_amount').val(Math.round(debit))

                                    $('.select2').select2();

                                    isfirst = 0
                                }
                            }
                        })
                    });

                    $(document).on('change', `.sub_gl_acc_c`, function() {
                        const rowIndex = $(this).attr('id').split('_')
                            .pop(); // Extract row index from the select ID
                        const selectedOptionText = $(this).find('option:selected')
                            .text(); // Get selected option text

                        // Update the corresponding hidden field
                        $(`#hidden_sub_gl_acc_${rowIndex}`).val(selectedOptionText);
                    });



                    var sub = @json($sub_gl);
                    var inst = @json($inst);
                    var dpt = @json($d);
                    var proj = @json($p);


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

                    var wtr = @json($wtr);


                    function updateWtrvalue(selected) {
                        var selectedValue = selected.value;
                        var rowIndex = selected.name.match(/\d+/)[0];
                        // console.log(rowIndex);

                        selected_item = $(`[name="voucher[${rowIndex}][tax_id]"]`).val()

                        $(`[name="voucher[${rowIndex}][wht_rate]"]`).val('');


                        if (selected_item) {

                            var filtered = wtr.find(function(item) {
                                return item.old_wtr_id === selected_item;
                            });

                            if (filtered) {
                                $(`[name="voucher[${rowIndex}][wht_rate]"]`).val(filtered.tax_rate);
                            } else {
                                $(`[name="voucher[${rowIndex}][wht_rate]"]`).val('');
                            }
                        } else {
                            $(`[name="voucher[${rowIndex}][wht_rate]"]`).val('');
                        }
                    }
                    // let rowIndex = 0; // Initialize rowIndex globally.


                    // var rowCount = rowCount ; // Assuming rowCount is defined somewhere
                    function addNewRow() {
                        rowCount++;
                        try {
                            var selectedComp = $('[name="assign_company"]').val();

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
                                            <input type="text" name="voucher[` + rowCount + `][invoice_no]" placeholder="Invoice No." class="form-control" style="min-width: 100px">
                                        </td>
                                        <td align="center">
                                            <select class="form-select custom-select select2 submitted sub_gl_ac_c" 
                                                    style="text-align:center;" 
                                                    name="voucher[${rowCount}][sub_gl_acc_code]" 
                                                    id="sub_gl_acc_code_${rowCount}">
                                                <option value="">--------- Select ---------</option>
                                                ${$.map(sub, function(s) {
                                                    return `<option value="${s.sub_gl_acc_code}">${s.sub_gl_acc} -(${s.sub_gl_acc_code})</option>`;
                                                }).join('')}
                                            </select>
                                            <input type="text" class="expened-text" id="hidden_sub_acc_${rowCount}" 
                                                name="voucher[${rowCount}][sub_gl_acc]" readonly>
                                        </td>
                                        <td align="center">
                                            <input type="text" class="expened-text" name="voucher[` + rowCount +
                                                        `][project_code]" readonly>
                                        </td>
                                        <td align="center">
                                            <select class="form-select custom-select select2 submitted" style="text-align:center;" name="voucher[` + rowCount + `][institute_code]">
                                                <option value="">--------- Select ---------</option>
                                                ` + $.map(filteredI, function(inst) {
                                                            return '<option value="' + inst.institute_code + '">' + inst.institute_name +
                                                                ' -(' + inst.institute_code + ')</option>';
                                                        }).join('') +
                                                        `
                                            </select>
                                        </td>
                                        <td align="center">
                                            <select class="form-select custom-select select2 submitted" style="text-align:center;" name="voucher[` +
                                                        rowCount + `][department_code]">
                                                <option value="">--------- Select ---------</option>
                                            </select>
                                        </td>
                                        <td align="center">
                                            <input type="text" name="voucher[` + rowCount + `][cash]" value="" placeholder="cheque no" class="form-control" style="min-width: 100px">
                                        </td>
                                        <td align="center">
                                            <select class="form-select custom-select select2 submitted" style="text-align:center;" name="voucher[${rowCount}][tax_id]">
                                                <option value="">--------- Select ---------</option>
                                                ${wtr.map(wtr => `<option value="${wtr.old_wtr_id}">${wtr.tax_item}-(${wtr.tax_rate})</option>`).join('')}
                                            </select>
                                            <div class="d-none">
                                                <input type="text" name="voucher[${rowCount}][wht_rate]">
                                            </div>
                                        </td>
                                        <td align="center">
                                            <input type="number" name="voucher[` + rowCount + `][debit_amount]" placeholder="0.00" class="form-control input4" style="min-width: 100px">
                                        </td>
                                        <td align="center">
                                            <input type="number" name="voucher[` + rowCount + `][credit_amount]" placeholder="0.00" class="form-control input5" style="min-width: 100px">
                                        </td>
                                        <td align="center">
                                            <input type="text" name="voucher[` + rowCount + `][description]" placeholder="Description" class="expened-text">
                                            <div class="d-none">
                                                <input type="text" name="voucher[` + rowCount + `][type]" value="non-bank" placeholder="Description" class="expened-text">
                                            </div>
                                        </td>
                                    </tr>
                                `;
                            // Increase rowCount after adding a new row
                            $('#myDataTable tbody').prepend(newRow); // Add new row to table
                            $('.select2').select2(); // Initialize select2 dropdowns

                            $('#sub_gl_acc_code_' + rowCount).on('change', function() {
                                var selectedSubAccCode = $(this).val();
                                var selectedSubAcc =
                                ''; // Initialize the variable to hold the corresponding sub_gl_acc.

                                // Find the corresponding sub_gl_acc from the sub data.
                                $.each(sub, function(index, item) {
                                    if (item.sub_gl_acc_code === selectedSubAccCode) {
                                        selectedSubAcc = item.sub_gl_acc; // Assign the matching sub_gl_acc.
                                    }
                                });

                                // Set the hidden input value with the corresponding sub_gl_acc.
                                $('#hidden_sub_acc_' + rowCount).val(selectedSubAcc);
                            });


                        } catch (error) {
                            console.error('Error adding new row:', error);
                        }
                    }

                    $(document).on('change', '[name^="voucher"][name$="[institute_code]"]', function() {
                        appendDepartmentOptions(this);
                    });

                    $(document).on('change', '[name^="voucher"][name$="[tax_id]"]', function() {
                        updateWtrvalue(this);
                    });
                    $(document).on('click', '#add_new_row', function() {
                        if ($('#company_title').val()) {
                            addNewRow();

                        } else {
                            alert('Please select a company, otherwise the row will not expand.');
                        }
                    });

                    $('#SelectAllRow').change(function() {
                        $('.deleteRowbyCheckbox').prop('checked', $(this).prop('checked'));
                    });

                    $('#deleteSelected').on('click', function() {
                        const selectedRows = $('.deleteRowbyCheckbox:checked');

                        selectedRows.closest('tr').remove();

                        $('#SelectAllRow').prop('checked', false);

                        TotalPrice();


                    });
                })
            </script>
        @endsection
