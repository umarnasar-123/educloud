@extends('layout.finance_main')

{{-- @extends('layout.finance_main') --}}
@section('title', 'CREATE PURCHASE ORDER')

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
            border: 1px solid #000000;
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

                            <div class="">
                                <div class="nav nav-tabs" id="nav-tab" role="tablist"
                                    style="gap: 3px; display: grid !important; grid-template-columns: 1fr 1fr 1fr 1fr 1fr 1fr 1fr !important;  border-block-start: 2px solid #343a40; padding-top: 10px; padding-bottom: 2%;">
                                    <a href="/purchase_order" class="btn btn-dropbox Btn" type="button"
                                        id="create_form">Create
                                        New</a>
                                    @php
                                        $value = DB::table('purchase_order')->max('po_no');
                                        if (!isset($value)) {
                                            $value = 1;
                                        } else {
                                            $value = $value + 1;
                                        }
                                    @endphp
                                    <button class="btn btn-dropbox Btn" type="submit" name="submit_type" id="save"
                                        value="save">Save</button>
                                    <button type="button" id="print" onclick="print_pdf()"
                                        class="btn btn-dropbox Btn nav-link button" disabled>Print</button>
                                    <button type="button" id="view"
                                        class="btn btn-dropbox Btn nav-link button">Listing</button>
                                </div>
                                <form id="request_purchase_order">
                                    @csrf



                                    <div class="container mb-3 justify-content-center border pt-0 py-2 rounded row-with-shadow"
                                        style="border-inline: 9px solid #16365c !important;">
                                        <div class="row justify-content-center align-items-center g-2">
                                            <div class="col-md-4">
                                                <div class= "form-group">



                                                    <label class="mb-0 font-weight-bold po">PO No.</label>

                                                    <div class="input-group mb-0 form-input po">
                                                        <input type="text" class="form-control custom-placeholder"
                                                            placeholder="PO No" name="po_no" id="po_no" readonly
                                                            style="border: 2px solid #c1c1c1;height: 32px !important;"
                                                            value="{{ $value }}">
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-4">
                                                <div class= "form-group">

                                                    <label class="mb-0 font-weight-bold">Fetch Data by Created CS.</label>

                                                    <div class="input-group-append">


                                                        <select class="form-select custom-select select2 fetchloi"
                                                            id="cs_no"
                                                            style="border: 2px solid #c1c1c1;height: 32px !important;">
                                                            <option value="" selected>--- Select CS ---</option>

                                                            @foreach ($cs as $val)
                                                                <option value="{{ $val->cs_no }}">{{ $val->cs_no }}
                                                                </option>
                                                            @endforeach
                                                        </select>

                                                        <button class="btn btn-info d-lg-block ml-2" type="button"
                                                            id="load">Load
                                                        </button>
                                                        <input type="hidden" id="selected_cs" value="">
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label class="mb-0 font-weight-bold">Date :</label>
                                                    <div class="input-group mb-0 form-input">
                                                        <input type="date" value="{{ date('Y-m-d') }}" name="date"
                                                            id="datePicker" placeholder="Date" class="form-control"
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
                                       >

                                        <div class="col-md-1" style="padding-left: 10px;padding-right: 0;">
                                            <h6 class="mb-0 font-weight-bold">Company</h6>
                                        </div>

                                        <div class="col-md-3 mr-1">

                                            @php

                                            @endphp

                                            <select class="form-select custom-select select2 form-select2 submitted"
                                                id="check_assign_company" name="assign_company">
                                                <option value="">----- Select Company -----</option>

                                            </select>

                                        </div>

                                        <div class="col-md-5"
                                            style="margin-left: -9px;padding-left: 0px; padding-bottom: 4.3px;">
                                            <input type="text" placeholder="Company Title" id="company_title"
                                                class="form-control" disabled>
                                        </div>
                                        <input type="hidden" id="po_type" name="po_type" value="single">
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

                                        <div class="col-sm-1">
                                            <h6 class="mb-0 font-weight-bold">Expense Account</h6>
                                        </div>

                                        <div class="col-sm-3 mr-1">
                                            <select class="form-select custom-select select2 form-select2 submitted"
                                                readonly id="check_assign_gl" name="assign_gl">
                                                <option value="">-- Select Expense Account --</option>
                                            </select>
                                        </div>

                                        <div class="col-md-8">
                                            <input type="text" placeholder="Expense Account Title" id="gl_title"
                                                class="form-control" disabled>
                                        </div>

                                        <div class="col-sm-1 vendor">
                                            <h6 class="mb-0 font-weight-bold"> Title of Vendor</h6>
                                        </div>

                                        <div class="col-sm-3 vendor">
                                            <select class="form-select custom-select select2 form-select2 submitted"
                                                id="check_assign_vendor" name="assign_vendor">
                                                <option value="">--------- Select ---------</option>

                                            </select>
                                        </div>

                                        <div class="col-md-8 vendor">
                                            <input type="text" placeholder=" Vendor Title" id="vendor_title"
                                                class="form-control" disabled>
                                        </div>
                                        
                                    </div>
                                    <h4><strong>Additional field for PO </strong></h4>

                                    <div class="row mb-2 align-items-center border py-2 rounded row-with-shadow"
                                   >
                                    <div class="col-sm-1 vendor">
                                        <h6 class="mb-0 font-weight-bold"> Delivery Location</h6>
                                    </div>
                                    <div class="col-sm-5 vendor">
                                      <input class="expened-text" type="text" name="delivery_location" required>
                                    </div>
                                    <div class="col-sm-1 ">
                                        <h6 class="mb-0 font-weight-bold"> Remarks</h6>
                                    </div>
                                    <div class="col-sm-5 ">
                                      <input class="expened-text" type="text" name="remarks" required>
                                    </div>
                                    <div class="col-sm-1 ">
                                        <h6 class="mb-0 font-weight-bold">Payment terms</h6>
                                    </div>

                                    <div class="col-sm-12 ">
                                        <textarea rows="6" class="summernote" name="payment_terms"></textarea>
                                    </div>

                                    </div>
                                    <div class="table-responsive m-t-40">

                                        <table id="myDataTable1"
                                            class="appendrowtable display nowrap table table-hover table-responsive table-striped table-bordered"
                                            style="width:100%">
                                            <thead style="color: white;background: #16365c;">

                                                <tr>
                                                    <th>
                                                        SNo
                                                    </th>
                                                    {{-- <th>Ref. PC No.</th> --}}
                                                    <th>CS No.</th>
                                                    <th>LOI No.</th>
                                                    <th class="vendor_head" style="display: none">Vendor Company name</th>
                                                    <th>RFQ No.</th>
                                                    <th>Project</th>
                                                    <th>Faculty</th>
                                                    <th>institute</th>
                                                    <th>Department</th>
                                                    <th>Item</th>
                                                    <th>Measurement of Unit</th>
                                                    <th>Brand</th>
                                                    <th>Required Qty</th>
                                                    <th>Unit Price</th>
                                                    <th>Total Price</th>

                                                    <th>Item Specification</th>
                                                    <th class="vendor_head" style="display: none">Payment Terms</th>

                                                    {{-- <th>Delivery Location</th> --}}
                                                </tr>
                                            </thead>
                                            <tbody>

                                            </tbody>
                                            <tfoot style="color: white;background: #333f4f;">
                                                <tr>
                                                    <th>Total</th>
                                                    {{-- <th></th> --}}
                                                    <th></th>
                                                    <th></th>
                                                    <th class="vendor_head" style="display: none"></th>
                                                    <th></th>
                                                    <th></th>
                                                    <th></th>
                                                    <th></th>
                                                    <th></th>
                                                    <th></th>
                                                    <th id="totalInput2"></th>
                                                    <th></th>
                                                    <th></th>
                                                    <th></th>
                                                    <th id="totalInput4"></th>
                                                    <th id="totalInput5"></th>
                                                    <th class="vendor_head" style="display: none"></th>

                                                    {{-- <th id="budget_status_tft_th" style=""></th> --}}
                                                </tr>
                                            </tfoot>
                                        </table>



                                        <input type="hidden" name="totalInput1" id="totalInput11">
                                        <input type="hidden" name="totalInput2" id="totalInput22">
                                        <input type="hidden" name="totalInput3" id="totalInput33">
                                        <input type="hidden" name="totalInput4" id="totalInput44">
                                        <input type="hidden" name="totalInput5" id="totalInput55">
                                    </div>

                                </form>
                                <div class="show_table" style="display: none">
                                    <div class="table-responsive">

                                        @php
                                            $count = 1;
                                            // $ttl_of_total_purchase_price = 0;
                                            $lists = DB::table('purchase_order')
                                                ->join(
                                                    'acc_gl_accounts',
                                                    'acc_gl_accounts.gl_acc_code',
                                                    '=',
                                                    'purchase_order.gl_acc_code',
                                                )
                                                ->join(
                                                    'acc_vendor_profile',
                                                    'acc_vendor_profile.id',
                                                    '=',
                                                    'purchase_order.vendor_id',
                                                )
                                                ->get();
                                        @endphp
                                        <table id="requests-table"
                                            class="table display table-bordered table-striped no-wrap">
                                            <thead class="thead-dark">
                                                <tr>
                                                    <th>Option</th>

                                                    <th>S.No</th>
                                                    <th>PO No</th>
                                                    <th>RFQ No</th>
                                                    <th>Company</th>
                                                    <th>GL Account</th>
                                                    <th>No of Vendor</th>
                                                    <th>Description</th>
                                                    <th>Status</th>
                                                </tr>
                                            </thead>
                                            <tbody>

                                                @foreach ($lists as $index => $item)
                                                    <tr>
                                                        <td><a class="btn btn-primary"
                                                                href="/purchase_order/view/{{ $item->po_no }}">View</a>
                                                        </td>

                                                        <td>
                                                            <a href="/purchase_order/print/{{ $item->po_no }}/single"
                                                                target="_blank"> {{ $index + 1 }}
                                                                <i style="color: #3a825f;" class="fas fa-print mr-4"></i>
                                                            </a>
                                                        </td>

                                                        <td>{{ $item->po_no }}</td>
                                                        <td>{{ $item->po_date }}</td>
                                                        <td>{{ $item->company_code }}</td>
                                                        <td>{{ $item->gl_acc }}</td>
                                                        <td>{{ $item->vendor_company_name }}</td>
                                                        <td>{{ $item->description }}</td>
                                                        <td>{{ $item->status }}</td>
                                                    </tr>
                                                @endforeach


                                            </tbody>
                                        </table>
                                    </div>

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
                        <button type="button" class="close" id="closeModalBtn" data-dismiss="modal"
                            aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>

                    </div>

                    <div class="modal-footer">

                    </div>
                </div>
            </div>
        </div>
        <!-- /.modal -->

    </div>
  
    <script type="text/javascript">

        $(document).ready(function() {

          $('.summernote').summernote();

        });

    </script>
    <script>
        function print_pdf() {
            // window.open('/purchase_order/print/1/multi', '_blank');

            // var rfq_no = $('#rfq_no').val();

            if ($('#po_type').val() == 'single') {
                // alert($('#po_no').val())

                var url = '/purchase_order/print/' + $('#po_no').val() + '/single';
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
                        console.log(data)

                        swal.fire(' Downloaded',
                            data.message, "success");
                        var blob = new Blob([data], {
                            type: 'application/pdf'
                        });
                        var link = document.createElement('a');
                        link.href = window.URL.createObjectURL(blob);
                        link.download = 'po.pdf';
                        // Append the link to the document body and trigger the click event to initiate download
                        document.body.appendChild(link);
                        link.click();
                        // Remove the link from the document body
                        document.body.removeChild(link);
                        console.log(data)
                    }
                })
            } else {
                // alert($('#selected_cs').val())
                var url = '/purchase_order/print/' + $('#selected_cs').val() + '/multi';
                $.ajax({
                    type: "GET",
                    url: url,

                    beforeSend: function() {
                        $('.loader').show();
                    },

                    complete: function() {
                        $('.loader').hide();
                    },

                    success: function(data) {
                        console.log('inside')
                        if (data.status == false) {
                            fileViewer.innerHTML = `unexpected Exception `;

                            modal.style.display = 'block';
                        }
                        if (data.status == true) {
                            console.log('true')

                            const baseUrl = "{{ asset('/public/purchase/order/') }}" || 0;
                            const fileUrl = `${baseUrl}/${data.path}` || '1.dd';
                            console.log(fileUrl)
                            // alert(fileUrl)
                            window.open(fileUrl, '_blank');
                        }

                    }
                })
            }

            // console.log(url)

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
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.print.min.js"></script>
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

    <script>
        $(document).ready(function() {

            $('#table').DataTable({
                responsive: true,
                // dom: 'Bfrtip',
                // buttons: [
                //     'copy', 'csv', 'excel', 'pdf', 'print'
                // ]
            });




            var table = $('#requests-table').DataTable({


            });
            $("#view").click(function() {
                if ($('#view').html() == 'Form') {
                    $('.show_table').hide()
                    $('#request_purchase_order').show()
                    $('#view').text('Listing')
                } else {
                    $('#request_purchase_order').hide()

                    $('.show_table').show()
                    $('#view').text('Form')
                }
            })


            var companies = @json($companies);
            // console.log(companies)
            var glaccounts = @json($glaccounts);
            var rowIndex = 0
            var current_project = '';
            var isfirst = 0
            var total = 0



            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            //submiting the form from ajax

            $("#save").click(function() {

                var formData = new FormData($("#request_purchase_order")[0]);
                var url = "{{ route('rpo.submit') }}";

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

                            swal.fire('Operation Successful',
                                data.message, "success");
                            $('#save').prop('disabled', true);
                            $('#print').prop('disabled', false);
                            $('.locked').prop('disabled', true);
                            $('#save').prop('disabled', true)
                            $('#print').prop('disabled', false)
                        }
                    }
                });

                return false;
            });


            $('#load').on('click', function() {
                // alert(1);
                cs_no = $('#cs_no').val();
                company_code = $('#check_assign_company').val();
                gl_acc = $('#check_assign_gl').val();
                vendor = $('#check_assign_vendor').val();

                if (cs_no != "" || cs_no != null) {

                    $.ajax({
                        type: 'POST',
                        url: '/request/cs/detail',
                        data: {
                            cs_no: cs_no,
                            company_code: company_code,
                            gl_acc: gl_acc,
                            vendor: vendor,
                            isfirst: isfirst
                        },
                        success: function(data) {
                            newRow = ''
                            console.log(data)
                            // if(isfirst == 0)
                            // {
                            //     $('#myDataTable1 tbody').empty()

                            // }
                            if (data.items) {
                                // console.log(data.data.items,'items')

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
                                        console.log(filtered)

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
                                if (data.data.compare_type == 'lowest_total') {
                                    $('#check_assign_vendor').append(
                                        '<option value="' + data.items[0].vendor_id +
                                        '" selected>' + data.items[0].vendor_id +
                                        '</option>');

                                    $('#vendor_title').val(data.items[0].vendor_company_name)
                                } else {
                                    $('.vendor').hide()
                                    $('.po').hide()
                                    $('#selected_cs').val($('#cs_no').val())
                                    $('#cs_no').prop('disabled', true)

                                }


                                $.each(data.items, function(index, item) {


                                    newRow += ` <tr>`

                                    newRow +=
                                        `<td> <input type="text" name="items[${rowIndex}][sno]" value="${rowIndex + 1}" readonly class="expened-text">`
                                    newRow += ` </td>
                                        <td> <input type="text" name="items[${rowIndex}][cs_no]" readonly 
                                        value="${data.data.cs_no}" class="expened-text">`

                                    newRow += ` </td>
                                        <td><input type="text" name="items[${rowIndex}][loi_no]" readonly 
                                        value="${item.loi_no}" class="expened-text">`
                                    if (data.data.compare_type == 'item_wise') {
                                        $('#po_type').val('multi')
                                        $('.vendor_head').show()
                                        $('#load').prop('disabled', true)
                                        newRow += ` </td>
                                        <td><input type="hidden" name="items[${rowIndex}][vendor_id]" readonly 
                                        value="${item.vendor_id }" class="expened-text"> <input type="text" name="items[${rowIndex}][vendor_name]" readonly 
                                        value="${item.vendor_company_name}" class="expened-text">`
                                    }
                                    newRow += ` </td>
                                        <td> <input type="text" name="items[${rowIndex}][rfq_no]" readonly 
                                        value="${data.data.rfq_no}" class="expened-text">`

                                    newRow += ` </td>
                                        <td> <input type="text" name="items[${rowIndex}][project_code]" readonly 
                                        value="${item.project_id}" class="expened-text">`
                                    newRow += ` </td>
                                        <td> <input type="text" name="items[${rowIndex}][faculty_code]" readonly 
                                        value="${item.faculty_id}" class="expened-text">`
                                    newRow += ` </td>
                                        <td> <input type="text" name="items[${rowIndex}][institute_code]" readonly 
                                        value="${item.institute_id}" class="expened-text">`
                                    newRow += ` </td>
                                        <td> <input type="hidden" name="items[${rowIndex}][department_code]" readonly 
                                        value="${item.department_id}" class="expened-text">
                                        <input type="text" name="items[${rowIndex}][department]" readonly 
                                        value="${item.department}" class="expened-text">`
                                    newRow += ` </td>
                                    <input type="hidden" name="items[${rowIndex}][items_code]" readonly 
                                        value="${item.item_code}" class="expened-text">`
                                    newRow += ` <td>  <input type="text" name="items[${rowIndex}][title_of_item]" value="${item.item}"  readonly class="expened-text">
`
                                    newRow += ` </td><td> <input type="text" name="items[${rowIndex}][measurement_of_unit]" readonly
                                value="${item.measurement_of_unit_code}"  class="expened-text">`
                                    newRow += ` </td><td> <input type="text" name="items[${rowIndex}][brand]" 
                                 class="expened-text">`



                                    newRow += `</td> <td align="center">
            <div class="quantity">
                       
                <input type="number" onchange="getTotal(this)" minlength="0" class="input-box input1" value="${item.total_qty}"
                    name="items[${rowIndex}][total_qty]" inputattr="0" readonly
                    min="1" max="1000" >
                
</div>
</td>
<td>
    <input type="text" name="items[${rowIndex}][unit_price]" readonly 
                                        value="${item.unit_price}" class="expened-text"></td>
                                        <input type="hidden" name="items[${rowIndex}][discount]" readonly 
                                        value="${item.discount}" class="expened-text"></td>
                    <td>
                        <input type="text" name="items[${rowIndex}][total_price]" readonly 
                                        value="${item.total_qty * item.unit_price}" class="expened-text"></td>
`

                                    newRow += ` <td> <input type="text" name="items[${rowIndex}][item_specification]" 
                                 class="expened-text" value="${item.item_specification}" >`
                                 
                                 newRow += ` <td> <input type="text" name="items[${rowIndex}][payment_terms]" 
                                 class="expened-text" value="" >`

                                    //     newRow += ` <td> <input type="text" name="items[${rowIndex}][delivery_location]" 
                                //  class="expened-text" value="${item.delivery_location}"></td>`


                                    newRow +=
                                        `  </tr>`
                                    rowIndex++
                                    total += item.total_qty * item.unit_price
                                    $('#totalInput4').html(total)

                                })
                                // console.log(newRow)  
                                $('#myDataTable1 tbody').append(newRow)
                                $('#lock').prop('disabled', false)
                                if (isfirst == 0) {
                                    // alert(0)
                                    $('#cs_no').empty()
                                    $('#cs_no').append(
                                        '<option value="" selected>select</option>');
                                    console.log(data, 'abc')
                                    $.each(data.list, function(index, lists) {

                                        $('#cs_no').append(
                                            '<option value="' + lists
                                            .cs_no + '" >' +
                                            lists.cs_no +
                                            '</option>');

                                    });
                                } else {
                                    // alert(1)
                                    var cs_no = $('#cs_no').val();

                                    // Iterate through each option in the #fa select element
                                    $('#cs_no').each(function() {
                                        // Check if the option's value is equal to the selected value
                                        if ($(this).val() === cs_no) {

                                            // Remove the selected option
                                            $('#cs_no option[value="' + cs_no +
                                                    '"]')
                                                .remove();
                                            // Trigger Select2 to reflect the changes
                                            $('#cs_no').trigger('change');
                                        }
                                        $('#cs_no').val("");
                                    });
                                }
                                isfirst = data.is_first

                            }
                        }


                    })

                }
                // alert(total)


            })

        });
    </script>
@endsection
