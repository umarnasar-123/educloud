@extends('layout.finance_main')
@section('title', 'Item Issuance')

@section('main')

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
    {{-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11"> --}}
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
            /* border-bottom: 1px solid #edf1f5; */
            /* max-width: 8.5%; */
        }

        .col-sm-1 {
            padding-bottom: 6px;
            /* border-bottom: 1px solid #edf1f5; */
            /* max-width: 8%; */
        }

        .col-sm-2 {
            /* padding-bottom: 6px;
                                                                                                border-bottom: 1px solid #edf1f5; */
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
            /* box-shadow: 6px 12px 6px rgba(0, 0, 0, 0.1); */
            row-gap: 15px;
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
            text-align: left;

        }

        .select2 {
            text-align: left;
        }

        .button {
            display: inline-block;
            text-align: center;
            vertical-align: middle;
            user-select: none;
            background-color: transparent;
            border: 1px solid transparent;
            padding: 0.375rem 2.75rem;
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
            border: 2px solid #3498db;
            border-radius: 4px;
            overflow: hidden;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .quantity button {
            background-color: #333f4f;
            color: #fff;
            border: none;
            cursor: pointer;
            font-size: 20px;
            width: 30px;
            height: 30px;
            text-align: center;
            transition: background-color 0.2s;
        }

        .quantity button:hover {
            background-color: #2980b9;
        }

        .input-box {
            width: 45px;
            text-align: left;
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

        button:disabled,
        button[disabled] {
            background-color: #bfbebed0;
            border-color: #bfbebed0;
        }

        .input-box[type="number"] {
            -moz-appearance: textfield;
            text-align: center !important;
        }

        .expened-text {
            min-width: 200px;
            display: block;
            width: 100%;
            padding: 5px 5px;
            font-size: 10px;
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
            text-align: left;
            font-size: 16px;
            border-radius: 6px;
            padding: 14px 32px;
            border: none;
            font-weight: 600;
            background-color: #6a64f1;
            color: white;
            cursor: pointer;
            width: 45%;
        }

        .formbold-btn:hover {
            box-shadow: 0px 3px 8px rgba(0, 0, 0, 0.05);
        }

        .table thead tr th {
            margin-top: 10px;
            font-size: 10px;

        }



        tbody tr td {

            font-size: 14px;

        }

        .modal {
            display: none;
            position: fixed;
            z-index: 1;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgba(0, 0, 0, 0.8);
        }

        .modal-content {
            margin: 5% auto;
            width: 80%;
            max-width: 800px;
            background-color: #fefefe;
            padding: 20px;
            position: relative;
        }

        .close {
            position: absolute;
            top: 10px;
            right: 15px;
            color: #aaa;
            font-size: 25px;
            font-weight: bold;
            cursor: pointer;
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

        .checkbox-wrapper-10 .tgl {
            display: none;
        }

        .checkbox-wrapper-10 .tgl,
        .checkbox-wrapper-10 .tgl:after,
        .checkbox-wrapper-10 .tgl:before,
        .checkbox-wrapper-10 .tgl *,
        .checkbox-wrapper-10 .tgl *:after,
        .checkbox-wrapper-10 .tgl *:before,
        .checkbox-wrapper-10 .tgl+.tgl-btn {
            box-sizing: border-box;
        }

        .checkbox-wrapper-10 .tgl::-moz-selection,
        .checkbox-wrapper-10 .tgl:after::-moz-selection,
        .checkbox-wrapper-10 .tgl:before::-moz-selection,
        .checkbox-wrapper-10 .tgl *::-moz-selection,
        .checkbox-wrapper-10 .tgl *:after::-moz-selection,
        .checkbox-wrapper-10 .tgl *:before::-moz-selection,
        .checkbox-wrapper-10 .tgl+.tgl-btn::-moz-selection,
        .checkbox-wrapper-10 .tgl::selection,
        .checkbox-wrapper-10 .tgl:after::selection,
        .checkbox-wrapper-10 .tgl:before::selection,
        .checkbox-wrapper-10 .tgl *::selection,
        .checkbox-wrapper-10 .tgl *:after::selection,
        .checkbox-wrapper-10 .tgl *:before::selection,
        .checkbox-wrapper-10 .tgl+.tgl-btn::selection {
            background: none;
        }

        .checkbox-wrapper-10 .tgl+.tgl-btn {
            outline: 0;
            display: block;
            width: 4em;
            height: 2em;
            position: relative;
            cursor: pointer;
            -webkit-user-select: none;
            -moz-user-select: none;
            -ms-user-select: none;
            user-select: none;
        }

        .checkbox-wrapper-10 .tgl+.tgl-btn:after,
        .checkbox-wrapper-10 .tgl+.tgl-btn:before {
            position: relative;
            display: block;
            content: "";
            width: 50%;
            height: 100%;
        }

        .checkbox-wrapper-10 .tgl+.tgl-btn:after {
            left: 0;
        }

        .checkbox-wrapper-10 .tgl+.tgl-btn:before {
            display: none;
        }

        .checkbox-wrapper-10 .tgl:checked+.tgl-btn:after {
            left: 50%;
        }

        .checkbox-wrapper-10 .tgl-flip+.tgl-btn {
            padding: 2px;
            transition: all 0.2s ease;
            font-family: sans-serif;
            perspective: 100px;
        }

        .checkbox-wrapper-10 .tgl-flip+.tgl-btn:after,
        .checkbox-wrapper-10 .tgl-flip+.tgl-btn:before {
            display: inline-block;
            transition: all 0.4s ease;
            width: 100%;
            text-align: center;
            position: absolute;
            line-height: 2em;
            font-weight: bold;
            color: #fff;
            position: absolute;
            top: 0;
            left: 0;
            -webkit-backface-visibility: hidden;
            backface-visibility: hidden;
            border-radius: 4px;
        }

        .checkbox-wrapper-10 .tgl-flip+.tgl-btn:after {
            content: attr(data-tg-on);
            background: #02C66F;
            transform: rotateY(-180deg);
        }

        .checkbox-wrapper-10 .tgl-flip+.tgl-btn:before {
            background: #FF3A19;
            content: attr(data-tg-off);
        }

        .checkbox-wrapper-10 .tgl-flip+.tgl-btn:active:before {
            transform: rotateY(-20deg);
        }

        .checkbox-wrapper-10 .tgl-flip:checked+.tgl-btn:before {
            transform: rotateY(180deg);
        }

        .checkbox-wrapper-10 .tgl-flip:checked+.tgl-btn:after {
            transform: rotateY(0);
            left: 0;
            background: #7FC6A6;
        }

        .checkbox-wrapper-10 .tgl-flip:checked+.tgl-btn:active:after {
            transform: rotateY(20deg);
        }

        .btn-success {
            background-color: #7FC6A6 !important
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
    </style>



    <div class="card">
        @php
            $sr_no = DB::table('acc_store_requisition')->max('sr_no');

            if ($sr_no == null) {
                $sr_no = 1;
            } else {
                $sr_no = $sr_no + 1;
            }
        @endphp
        <div class="card-body">
            <div>
                <div class="form-head mb-2 text-center">
                    <div class="white-box p-1">
                        <h4>INVENTORY MANAGEMENT SYSTEM</h4>

                        <h4 id="company_name">--------</h4>
                        <h4>ITEM ISSUANCE<h4>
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

                    {{-- @if (session()->has('errors'))
                        <div class="alert alert-danger">
                            {{ session()->get('errors')->first('assign_max') }}
                        </div>
                    @endif --}}
                </div>
            </div>

            <div class="">

                @php
             
                    $iiv_no = DB::table('acc_item_issuance')->select(DB::raw('MAX(TO_NUMBER(iiv_no)) as iiv_no'))
                    ->value('iiv_no');

                    if ($iiv_no == null) {
                        $iiv_no = 1;
                    } else {
                        $iiv_no = $iiv_no + 1;
                    }
                @endphp
                <div class="loader"></div>

                <div class="nav nav-tabs" id="nav-tab" role="tablist"
                    style="gap: 3px; display: grid !important; grid-template-columns: 1fr 1fr 1fr 1fr 1fr 1fr 1fr !important;  border-block-start: 2px solid #343a40; padding-top: 10px; padding-bottom: 2%;">
                    <a href="{{ route('item-issuance-form') }}" class="btn btn-primary">Create New</a>

                    <button id="save" class="btn btn-primary">Save</button>

                    {{-- <button id="view" class="btn btn-primary">View</button> --}}
                    <button type="button" id="print" class="btn btn-primary" onclick="print_pdf({{ $iiv_no }})"
                        disabled>Print</button>

                    <button type="button" id="view" class="btn btn-primary">Listing</button>
                </div>
                <div id="form">
                    <form id="store_requisition" action="" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div id="fileModal" class="modal">
                            <div class="modal-content">
                                <span class="close" onclick="closeModal()">&times;</span>
                                <div id="fileViewer"></div>
                            </div>
                        </div>
                        <input type="hidden" name="saved_as" id="saved_as" value=''>
                        <input type="hidden" name="total_amount" id="total_amount" value='0'>
                        <div style=" border: 2px solid #333f4f52; !important; border-radius:5px">

                            <div class="container mb-3 justify-content-center  pt-0 py-2 rounded row-with-shadow"
                                style="
                            /* border: 3px solid; */
                             } ">
                                <div class="row justify-content-center align-items-center g-2">

                                    <div class="col-md-4">
                                        <div class="form-group">

                                            <label class="mb-0 font-weight-bold submitted">IIV No.</label>

                                            <div class="input-group mb-0 form-input ">
                                                <input type="text" class="form-control custom-placeholder submitted"
                                                    placeholder="Item Issuance No." name="iiv_no"
                                                    value="{{ $iiv_no }}" readonly id="form-input"
                                                    style="border: 2px solid #c1c1c1;height: 32px !important;">

                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">

                                            <label class="mb-0 font-weight-bold submitted">SR No.</label>
                                            <div class="row">
                                                <div class="input-group mb-0 form-input col-md-8 ">

                                                    <select name="assign_sr" id="check_assign_sr"
                                                        class="form-control form_wrapper select2 ">
                                                        <option value="" selected>Select</option>
                                                        @foreach ($sr as $key => $value)
                                                            <option value="{{ $value->sr_no }}">{{ $value->sr_no }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="input-group mb-0 form-input col-md-2 ">

                                                    <button class="btn btn-primary" id="fetch_sr" type="button"
                                                        submitted>Load</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>




                                    <div class="col-md-4">
                                        <div class="form-group">

                                            <label class="mb-0 font-weight-bold">Issue Date :</label>

                                            <div class="input-group mb-0 form-input ">
                                                <input type="date" name="date" id="" placeholder="Date"
                                                    class="form-control submitted" value="<?php echo date('Y-m-d'); ?>"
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
                            <div class="row mb-2 align-items-center  py-2 rounded row-with-shadow"
                                style="
                        /* border: 3px solid; */
                       ">
                                <div class="col-sm-2" style="text-align: right;">
                                    <h6 class="mb-0 font-weight-bold">Company</h6>
                                </div>

                                <div class="col-md-2">
                                    @php
                                        $company_list = DB::select('select * from acc_companies');
                                    @endphp
                                    <select name="assign_company" id="check_assign_company"
                                        class="form-control form_wrapper select2 submitted" disabled>
                                        <option value="" selected>Select</option>

                                    </select>
                                </div>

                                <div class="col-sm-7">
                                    <input type="text" style="text-align: left;" placeholder="Company Title"
                                        id="company_title" class="form-control" disabled>
                                </div>

                                <div class="col-sm-2">
                                    <h6 class="mb-0 font-weight-bold" style="text-align: right;">Project</h6>
                                </div>

                                <div class="col-sm-2">
                                    <select name="assign_project" id="check_assign_project"
                                        class="form-control form_wrapper select2 submitted" disabled>
                                        <option value="" selected>Select</option>

                                    </select>
                                </div>

                                <div class="col-sm-7">
                                    <input type="text" style="text-align: start;" placeholder="Project Title"
                                        id="project_title" class="form-control" readonly disabled>
                                </div>


                                <div class="col-sm-2">
                                    <h6 class="mb-0 font-weight-bold" style="text-align: right;">Institue / Operating
                                        Unite
                                    </h6>
                                </div>

                                <div class="col-sm-2">
                                    <select name="assign_institute" id="check_assign_institute"
                                        class="form-control form_wrapper select2 submitted" disabled>
                                        <option value="" selected>Select</option>
                                    </select>
                                </div>

                                <div class="col-sm-7">
                                    <input type="text" style="text-align: start;" placeholder="Institute Title"
                                        id="institute_title" class="form-control" readonly disabled>
                                </div>
                                <div class="col-sm-2">
                                    <h6 class="mb-0 font-weight-bold" style="text-align: right;">Inventory Type
                                    </h6>
                                </div>

                                <div class="col-sm-2">
                                    <select name="assign_type" id="check_assign_type"
                                        class="form-control form_wrapper select2 submitted" disabled>
                                        <option value="" selected>Select</option>
                                    </select>
                                </div>

                                <div class="col-sm-7">
                                    <input type="text" style="text-align: start;" placeholder="Inventory Type Title"
                                        id="type_title" class="form-control" readonly disabled>
                                </div>
                                <div class="col-sm-2">
                                    <h6 class="mb-0 font-weight-bold" style="text-align: right;">Description</h6>
                                </div>

                                <div class="col-sm-10">
                                    <input type="text" style="text-align: start;" placeholder="description"
                                        id="description" name="description" class="form-control text-start submitted">
                                </div>
                                <div class="col-sm-2">
                                    <h6 class="mb-0 font-weight-bold" style="text-align: right;">
                                        Recieved by
                                    </h6>
                                </div>
@php
    $employees = DB::table('employees')->where('emp_status','Active')->get();
@endphp
                                <div class="col-sm-4">
                                    <select name="emp_name" id="emp_name"
                                        class="form-control form_wrapper select2 submitted" >
                                        <option value="" selected>Select</option>
                                        @foreach ($employees as $emp)
                                        <option value="{{$emp->emp_id}}" >{{$emp->emp_name}}({{$emp->emp_id}})</option>
                                            
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="table-responsive m-t-40">

                            <table id="myDataTable"
                                class="appendrowtable display nowrap table table-hover  table-striped table-bordered"
                                style="width:100%">
                                <thead style="    color: white;
                            background: #16365c;">
                                    <tr>
                                        <th id="department">Department / Cost Center</th>
                                        <th>GRN No</th>
                                        <th>Title of items</th>
                                        <th>Measurement of Unit</th>
                                        <th>Issued Qty</th>
                                        <th>Per Unit</th>
                                        <th>Total</th>
                                        <th>Remarks</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>


                                        <td align="center">
                                            <input type="text" name="items[0][department_id]" value="" readonly
                                                class="expened-text">

                                        </td>


                                        <input type="hidden" name="items[0][items_code]" readonly
                                            id="list_items_code[0]" class="expened-text">


                                        <td align="center">
                                            <input type="text" name="items[0][title_of_item]" value="" readonly
                                                class="expened-text">
                                        </td>

                                        <td align="center">
                                            <input type="text" name="items[0][measurement_of_unit]" readonly
                                                class="expened-text">
                                        </td>

                                        <td align="center">
                                            <div class="quantity">

                                                <input type="number" minlength="0" class="input-box input1 submitted"
                                                    value=0 name="items[0][requested_qty]" inputattr="0" min="1"
                                                    max="1000" onchange="getTotal(this)">

                                            </div>
                                        </td>
                                        <td align="center">
                                            <div class="quantity">

                                                <input type="number" minlength="0" class="input-box input1 submitted"
                                                    value=0 name="items[0][requested_qty]" inputattr="0" min="1"
                                                    max="1000" onchange="getTotal(this)">

                                            </div>
                                        </td>
                                        <td align="center">
                                            <div class="quantity">

                                                <input type="number" minlength="0" class="input-box input1 submitted"
                                                    value=0 name="items[0][requested_qty]" inputattr="0" min="1"
                                                    max="1000" onchange="getTotal(this)">

                                            </div>
                                        </td>
                                        <td align="center">
                                            <div class="quantity">

                                                <input type="number" minlength="0" class="input-box input1 submitted"
                                                    value=0 name="items[0][requested_qty]" inputattr="0" min="1"
                                                    max="1000" onchange="getTotal(this)">

                                            </div>
                                        </td>


                                        <td align="center">
                                            <input type="text" name="items[0][remarks]"
                                                class="expened-text submitted">
                                        </td>


                                    </tr>
                                </tbody>
                                <tfoot style=" color: white; background: #16365c;">
                                    <tr>
                                        <th></th>
                                        <th></th>
                                        <th></th>
                                        <th></th>
                                        <th></th>
                                        <th></th>
                                        <th id="Total_amount"></th>
                                        <th></th>
                                    </tr>
                                </tfoot>
                            </table>



                        </div>

                        <div class="table-responsive m-t-40">
                            <div class="row">
                                <h3 style="margin:10px ">Requested Items:</h3>
                                <button style="width:100px" id="lock" class="btn btn-primary" type="button"
                                    disabled>Lock</button>
                            </div>

                            <table id="myDataTable1"
                                class="appendrowtable display nowrap table table-hover  table-striped table-bordered"
                                style="width:100%">
                                <thead style="    color: white;
                            background: #16365c;">
                                    <tr>


                                        <th id="department">Department / Cost Center</th>
                                        <th>Title of items</th>
                                        <th>Measurement of Unit</th>
                                        <th>Total Qty</th>
                                        <th>Requested Qty</th>
                                        <th>Rejected Qty</th>
                                        <th>Issue Qty</th>
                                        <th>Remarks</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>


                                        <td align="center">
                                            <input type="text" name="items[0][department_id]" value="" readonly
                                                class="expened-text">

                                        </td>


                                        <input type="hidden" name="items[0][items_code]" readonly
                                            id="list_items_code[0]" class="expened-text">


                                        <td align="center">
                                            <input type="text" name="items[0][title_of_item]" value="" readonly
                                                class="expened-text">

                                        </td>

                                        <td align="center">
                                            <input type="text" name="items[0][measurement_of_unit]" readonly
                                                class="expened-text">
                                        </td>
                                        <td align="center">
                                            <div class="quantity">

                                                <input type="number" minlength="0" class="input-box input1 submitted"
                                                    value=0 name="items[0][total_qty]" inputattr="0" min="1"
                                                    max="1000" onchange="getTotal(this)">

                                            </div>
                                        </td>
                                        <td align="center">
                                            <div class="quantity">

                                                <input type="number" minlength="0" class="input-box input1 submitted"
                                                    value=0 name="items[0][requested_qty]" inputattr="0" min="1"
                                                    max="1000" onchange="getTotal(this)">

                                            </div>
                                        </td>
                                        <td align="center">
                                            <div class="quantity">
                                                <button class="minus submitted" type="button" aria-label="Decrease"
                                                    name="minus[0]">-</button>
                                                <input type="number" minlength="0" class="input-box input1 submitted"
                                                    value=0 name="items[0][rejected_qty]" inputattr="0" min="1"
                                                    max="1000" onchange="getTotal(this)">
                                                <button class="plus submitted" type="button" aria-label="Increase"
                                                    name="plus[0]">+</button>
                                            </div>
                                        </td>
                                        <td align="center">
                                            <div class="quantity">

                                                <input type="number" minlength="0" class="input-box input1 submitted"
                                                    value=0 name="items[0][issue_qty]" inputattr="0" min="1"
                                                    max="1000" onchange="getTotal(this)">

                                            </div>
                                        </td>


                                        <td align="center">
                                            <input type="text" name="items[0][remarks]"
                                                class="expened-text submitted">
                                        </td>


                                    </tr>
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
                                    </tr>
                                </tfoot>
                            </table>



                        </div>
                    </form>
                </div>
                @php
                    $inventory = DB::table('acc_item_issuance')->orderBy('iiv_no', 'desc')->get();
                @endphp
                <div class="show_table" style="display: none">
                    <table id="myDataTable2"
                        class="appendrowtable display nowrap table table-hover  table-striped table-bordered"
                        style="width:100%;">
                        <thead style="color: white; background: #16365c; ">
                            <tr>
                                <th align="center" style="width: 10%;    text-align: center;font-size: 15px;">SNO.</th>
                                <th align="center" style="width: 20%;    text-align: center;font-size: 15px;">IIV No</th>
                                <th align="center" style="width: 20%;    text-align: center;font-size: 15px;">SR No</th>
                                <th align="center" style="width: 27%;    text-align: center;font-size: 15px;">Company</th>
                                <th align="center" style="width: 27%;    text-align: center;font-size: 15px;">Project</th>
                                <th align="center" style="width: 27%;    text-align: center;font-size: 15px;">Inventory
                                    Type</th>

                            </tr>
                        </thead>

                        <tbody id="head_table">
                            @php
                                $count = 1;
                            @endphp
                            @foreach ($inventory as $item)
                                <tr>
                                    <td>
                                        <a href="/inventory/item/issuance/print/{{ $item->iiv_no }}">
                                            <i style="color: #3a825f;" class="fas fa-print mr-4"></i>
                                        </a>{{ $count }}
                                    </td>
                                    <td>{{ $item->iiv_no }}</td>
                                    <td>{{ $item->sr_no }}</td>
                                    <td>{{ $item->company_code }}</td>
                                    <td>{{ $item->project_code }}</td>
                                    <td>{{ $item->type_code }}</td>
                                    @php
                                        $count++;
                                    @endphp

                                </tr>
                            @endforeach
                        </tbody>

                        <tfoot style=" color: white; background: #16365c;">
                            <tr>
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
                <div id="list">

                </div>
            </div>
        </div>
        <script>
            function print_pdf(iiv) {
                $.ajax({
                    type: "GET",
                    url: '/inventory/item/issuance/print/' + iiv,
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

                        swal.fire('Item Issuance is downloaded',
                            data.message, "success");
                        var blob = new Blob([data], {
                            type: 'application/pdf'
                        });
                        var link = document.createElement('a');
                        link.href = window.URL.createObjectURL(blob);
                        link.download = 'pcv.pdf';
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
        <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.html5.min.js"></script>
        <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.print.min.js"></script>
        <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
        <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script>
            $(document).ready(function() {

                var dataTable = $('#myDataTable2').DataTable({

                    ordering: false,
                });
                $("#view").click(function() {
                    if ($('#view').html() == 'Form') {
                        $('.show_table').hide()
                        $('#store_requisition').show()
                        $('#view').text('Listing')
                    } else {
                        $('#store_requisition').hide()

                        $('.show_table').show()
                        $('#view').text('Form')
                    }
                })
                var companies = [];
                var projects = [];
                var institutes = [];
                var Inventory_type = [];
                var rowIndex = 1
                var current_project = '';
               // Function to handle decreasing issue quantity
function decreaseIssueQty(inputId) {
    var issue = $(`input[name="items[${inputId}][issue_qty]"]`);
    var rejected = $(`input[name="items[${inputId}][rejected_qty]"]`);
    var value = parseInt(issue.val());

    if (value > 0) {
        value = value - 1;
        issue.val(value);
        rejected.val(parseInt(rejected.val()) + 1);
    }
}

// Function to handle increasing issue quantity
function increaseIssueQty(inputId) {
    var issue = $(`input[name="items[${inputId}][issue_qty]"]`);
    var rejected = $(`input[name="items[${inputId}][rejected_qty]"]`);
    var requested = $(`input[name="items[${inputId}][request]"]`);
    var total = $(`input[name="items[${inputId}][total_qty]"]`);
    var title = $(`input[name="items[${inputId}][title_of_item]"]`);

    var total_val = parseInt(total.val()) - parseInt(issue.val());

    if (total_val > 0 && parseInt(issue.val()) < parseInt(requested.val())) {
        var value = parseInt(issue.val());
        value = value + 1;
        issue.val(value);
        rejected.val(parseInt(rejected.val()) - 1);
    } else {
        if (total_val > 0) {
            swal.fire('Quantity Requested',
                'Your Requested Quantity is ' + parseInt(requested.val()) + ' for ' + title.val() + 
                ', You cannot issue it more than it', "error");
        }
        if (parseInt(issue.val()) >= parseInt(requested.val())) {
            swal.fire('Quantity Availability',
                'Quantity is not available more than ' + parseInt(issue.val()) + ' for ' + title.val(), "error");
        }
    }
}

// Event listeners for click and input events
$(document).on('click', 'button[name^="minus"]', function() {
    var inputId = $(this).attr('name').match(/\[(.*?)\]/)[1];
    decreaseIssueQty(inputId);
});

$(document).on('click', 'button[name^="plus"]', function() {
    var inputId = $(this).attr('name').match(/\[(.*?)\]/)[1];
    increaseIssueQty(inputId);
});

// Event listener for manual input changes
$(document).on('input', 'input[name^="items"][name$="[issue_qty]"]', function() {
    var inputId = $(this).attr('name').match(/\[(.*?)\]/)[1];
    var issueQty = parseInt($(this).val());
    var requested = parseInt($(`input[name="items[${inputId}][request]"]`).val());
    var total = parseInt($(`input[name="items[${inputId}][total_qty]"]`).val());
    var rejected = $(`input[name="items[${inputId}][rejected_qty]"]`);

    // Ensure the value cannot be negative or less than zero
    if (issueQty < 0) {
        swal.fire('Invalid Quantity', 'Quantity cannot be less than zero.', "error");
        $(this).val(0);  // Reset to 0 if negative
        rejected.val(total);  // Reset rejected quantity
    } else if (issueQty > requested) {
        swal.fire('Quantity Exceeded', 'Issue quantity cannot exceed requested quantity.', "error");
        $(this).val(requested);
    } else if (issueQty > total) {
        swal.fire('Not Enough Stock', 'Issue quantity cannot exceed total available stock.', "error");
        $(this).val(total);
    } else {
        rejected.val(total - issueQty);
    }
});

                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                //submiting the form from ajax

                $("#save").click(function() {

                    var formData = new FormData($("#store_requisition")[0]);
                    var url = "{{ route('item-issuance-store') }}";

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


                $('#lock').on('click', function() {
                    var length = rowIndex;
                    var grnIndex = 0;
                    const data = [];
                    var total = 0;
                    for (var i = 1; i < length; i++) {
                        data[i] = {}; // Initialize an empty object at index i
                        data[i]['item_code'] = $(`input[name="items[${i}][items_code]"]`).val();
                        data[i]['project_code'] = current_project;

                        data[i]['issued_qty'] = $(`input[name="items[${i}][issue_qty]"]`).val();
                        // alert(data[i]['project_code']);
                    }
                    console.log(data);
                    $.ajax({
                        type: 'POST',
                        url: '/inventory/getDataFromGRN',
                        data: {
                            data: data
                        },
                        beforeSend: function() {
                            $('.loader').show();
                        },
                        complete: function() {
                            $('.loader').hide();
                        }, // serializes the form's elements.
                        success: function(data) {
                            Row = '';
                            if (data.success) {
                                $('#myDataTable tbody').empty()
                                $.each(data.data, function(key, value) {

                                    $.each(value, function(index, item) {

                                        Row += ` <tr>`
                                        Row +=
                                            `<td> <input type="text" name="grn[${grnIndex}][department_id]" value="${item.department_name}" readonly class="expened-text"></td>`
                                        Row +=
                                            `<td> <input type="text" name="grn[${grnIndex}][grn]" value="${item.grn}" readonly class="expened-text">`
                                        Row += ` </td>
                                                <input type="hidden" name="grn[${grnIndex}][department_code]" readonly 
                                                    value="${item.department_code}" class="expened-text">`

                                        Row += ` 
                                                <input type="hidden" name="grn[${grnIndex}][items_code]" readonly 
                                                    value="${item.item_code}" class="expened-text">`
                                        Row += ` <td>  <input type="text" name="grn[${grnIndex}][title_of_item]" value="${item.item_name}"  readonly class="expened-text">
            `
                                        Row += ` </td><td> <input type="text" name="grn[${grnIndex}][measurement_of_unit]" readonly
                                            value="${item.unit}"  class="expened-text">`
                                        Row += `</td> <td align="center">
                        <div class="quantity">
                       
                            <input type="number" onchange="getTotal(this)" minlength="0" class="input-box input1"value="${item.issue_qty}"
                                name="grn[${grnIndex}][issue_qty]" inputattr="0"
                                min="1" max="100000" >
                            
        </div>
    `
                                        Row += ` </td><td> <input type="text" name="grn[${grnIndex}][price_per_unit]" readonly
                                            value="${item.price_per_unit}"  class="expened-text">`
                                        Row += ` </td><td> <input type="text" name="grn[${grnIndex}][Total]" readonly
                                            value="${item.Total}"  class="expened-text">`
                                        total += item.Total

                                        Row += ` </td><td> <input type="text" name="grn[${grnIndex}][remarks]" 
                                            value=""  class="expened-text"></td>`
                                        grnIndex++
                                    })
                                })

                                $('#myDataTable tbody').append(Row)
                                $('#Total_amount').html(total);
                                $('.locked').prop('disabled', true)
                            }
                        }
                    })
                })
                $('#fetch_sr').on('click', function() {
                    // alert(1);
                    store_requisition_no = $('#check_assign_sr').val();
                    if (store_requisition_no != "" || tore_requisition_no != null) {
                        rowIndex = 1

                        $.ajax({
                            type: 'POST',
                            url: '/inventory/store/requisition/detail',
                            data: {
                                sr_no: store_requisition_no
                            },
                            beforeSend: function() {
                                $('.loader').show();
                            },
                            complete: function() {
                                $('.loader').hide();
                            }, // serializes the form's elements.
                            success: function(data) {
                                newRow = ''
                                console.log(data.data)
                                if (data.data.items) {
                                    companies = data.companies;
                                    projects = data.projects;
                                    current_project = data.data.project_code
                                    institutes = data.institutes;
                                    Inventory_type = data.Inventory_type;
                                    //companies fetch
                                    $.each(data.companies, function(index, companies) {
                                        $('#check_assign_company').append(
                                            '<option value="' + companies
                                            .company_code + '" ' + (data.data
                                                .company_code == companies
                                                .company_code ? 'selected' : '') +
                                            '>' +
                                            companies.company_code +
                                            '</option>');
                                        if (data.data.company_code == companies
                                            .company_code) {

                                            var filtered = data.companies.filter(
                                                function(company) {
                                                    return company.company_code ===
                                                        data.data.company_code;
                                                });

                                            $('#company_title').val(filtered[0]
                                                .company_name)
                                        }

                                    });
                                    $('#check_assign_company').prop('disabled', false)

                                    // project fetch

                                    $.each(data.projects, function(index, project) {
                                        $('#check_assign_project').append(
                                            '<option value="' + project
                                            .project_code + '" ' + (data.data
                                                .project_code == project
                                                .project_code ? 'selected' : '') +
                                            '>' +
                                            project.project_code +
                                            '</option>');
                                        if (data.data.project_code == project
                                            .project_code) {

                                            var filtered = data.projects.filter(
                                                function(project) {
                                                    return project.project_code ===
                                                        data.data.project_code;
                                                });

                                            $('#project_title').val(filtered[0]
                                                .project_name)
                                        }

                                    });
                                    $('#check_assign_project').prop('disabled', false)

                                    //institutes
                                    $.each(data.institutes, function(index, institute) {
                                        $('#check_assign_institute').append(
                                            '<option value="' + institute
                                            .institute_code + '" ' + (data.data
                                                .institute_code == institute
                                                .institute_code ? 'selected' : '') +
                                            '>' +
                                            institute.institute_code +
                                            '</option>');
                                        if (data.data.institute_code == institute
                                            .institute_code) {

                                            var filtered = data.institutes.filter(
                                                function(institute) {
                                                    return institute.institute_code ===
                                                        data.data.institute_code;
                                                });

                                            $('#institute_title').val(filtered[0]
                                                .institute_name)
                                        }

                                    });
                                    $('#check_assign_institute').prop('disabled', false)

                                    //inventory type

                                    $.each(data.inventory_type, function(index, inv) {
                                        $('#check_assign_type').append(
                                            '<option value="' + inv
                                            .type_code + '" ' + (data.data
                                                .type_code == inv
                                                .type_code ? 'selected' : '') +
                                            '>' +
                                            inv.type_code +
                                            '</option>');
                                        if (data.data.type_code == inv
                                            .type_code) {

                                            var filtered = data.inventory_type.filter(
                                                function(inv) {
                                                    return inv.type_code ===
                                                        data.data.type_code;
                                                });

                                            $('#type_title').val(filtered[0]
                                                .type_name)
                                        }

                                    });
                                    $('#check_assign_type').prop('disabled', false)

                                    $('#myDataTable1 tbody').empty()
                                    $.each(data.data.items, function(index, item) {


                                        newRow += ` <tr>`
                                        newRow += ` </td>
                                                <input type="hidden" name="items[${rowIndex}][department_code]" readonly 
                                                    value="${item.department_code}" class="expened-text">`
                                        newRow +=
                                            `<td> <input type="text" name="items[${rowIndex}][department_id]" value="${item.department_name}-${item.department_code}" readonly class="expened-text">`
                                        newRow += ` </td>
                                                <input type="hidden" name="items[${rowIndex}][items_code]" readonly 
                                                    value="${item.item_code}" class="expened-text">`
                                        newRow += ` <td>  <input type="text" name="items[${rowIndex}][title_of_item]" value="${item.item}"  readonly class="expened-text">
            `
                                        newRow += ` </td><td> <input type="text" name="items[${rowIndex}][measurement_of_unit]" readonly
                                            value="${item.unit}"  class="expened-text">`
                                        newRow += `</td> <td align="center">
                        <div class="quantity">
                       
                            <input type="number" onchange="getTotal(this)" minlength="0" class="input-box input1"value="${item.available_qty}"
                                name="items[${rowIndex}][total_qty]" inputattr="0"
                                min="1" max="1000" >
                            
        </div>
    </td>`
                                        newRow += ` <td> <div class="quantity"> <input type="number" minlength="0" class="input-box input1 "
                                            value="${item.requested_qty}" name="items[${rowIndex}][request]" inputattr="0" min="1"
                                                            max="1000" onchange="getTotal(this)"> </div>`

                                        newRow += `</td> <td><div class="quantity">  
                                                        <input type="number" minlength="0" class="input-box input1 "
                                                            value="${item.requested_qty}" name="items[${rowIndex}][rejected_qty]" inputattr="0" min="1"
                                                            max="1000" onchange="getTotal(this)" readonly>
                                                             </div>`

                                        newRow += ` </td><td>  <div class="quantity"> <button class="minus locked" type="button" aria-label="Decrease"
                                                            name="minus[${rowIndex}]">-</button>  <input type="number" minlength="0" class="input-box input1 "
                                                            value=0 name="items[${rowIndex}][issue_qty]" inputattr="0" min="1"
                                                            max="1000" onchange="getTotal(this)"><button class="plus locked" type="button" aria-label="Increase"
                                                            name="plus[${rowIndex}]">+</button> </div>`

                                        newRow +=
                                            `</td><td>  <input type="text" name="items[${rowIndex}][remarks]" value="${item.remarks}"  readonly class="expened-text"></td>  </tr>`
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
