@extends('layout.finance_main')
@section('title', 'Sale Invoice')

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
        }

        .col-sm-1 {
            padding-bottom: 6px;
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


        span.select2.select2-container {
            width: 342px !important;
        }


        span.select2.select2-container.select2-container--open {
            width: 342px !important;
        }


        .modal-content {
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .modal-header {
            border-bottom: 2px solid #007bff;
            background-color: #007bff;
            color: white;
        }

        .form-label {
            font-weight: bold;
        }

        .form-control {
            border-radius: 8px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }

        .justify-content-end .btn {
            font-weight: bold;
            border-radius: 8px;
            padding: 10px 20px;
        }

        .justify-content-end .btn-primary {
            background-color: #007bff;
            border-color: #007bff;
        }

        .justify-content-end .btn-secondary {
            background-color: #6c757d;
            border-color: #6c757d;
        }

        .table {
            border-radius: 10px;
            border: 1px solid #ddd;
        }

        .table-striped tbody tr:nth-child(odd) {
            background-color: #f9f9f9;
        }

        .table-dark {
            background-color: #343a40;
            color: white;
        }

        .table th,
        .table td {
            vertical-align: middle;
        }

        .modal-body .d-flex {
            margin-top: 10px;
        }

        .modal-body input {
            font-size: 14px;
            padding: 10px;
        }

        .modal-body select {
            font-size: 14px;
            padding: 10px;
        }

        #totalPrice,
        #totalQty {
            font-weight: bold;
            font-size: 16px;
        }

        .ui-autocomplete {
            max-height: 300px;
            overflow-y: auto;
            overflow-x: hidden;
            background: white;
            border: 1px solid #ddd;
            z-index: 9999 !important;
            /* Ensure it's above other elements */
            position: absolute !important;
        }

        .custom-select{
            height: 42px !important;
        }
    </style>

    <div class="card">

        <div class="card-body">
            <div>
                <div class="form-head mb-2 text-center">
                    <div class="white-box p-1">
                        <h4>INVENTORY MANAGEMENT SYSTEM</h4>

                        <h4 id="company_name">HAMDARD UNIVERSITY</h4>
                        <h4>SALE INVOICE<h4>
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
            <div class="nav nav-tabs" id="nav-tab" role="tablist"
                style="gap: 3px; display: grid !important; grid-template-columns: 1fr 1fr 1fr 1fr 1fr 1fr 1fr !important;  border-block-start: 2px solid #343a40; padding-top: 10px; padding-bottom: 2%;">
                <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#saleModal">
                    Create
                </button>

            </div>
            <div>
                <div class="modal fade" id="saleModal" tabindex="-1" role="dialog" aria-labelledby="saleModalLabel"
                    aria-hidden="true">
                    <div class="modal-dialog modal-lg" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="saleModalLabel">Create Sale Invoice</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <form id="saleForm">
                                    @csrf
                                    <div class="row">
                                        <div class="col-md-6">
                                            <label for="purchaseDate">Sale Date</label>
                                            <input type="date" id="saleDate" name="sale_date" class="form-control"
                                                value="{{ date('Y-m-d') }}" required>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="invoiceNo">Invoice No</label>
                                            <input type="text" id="invoiceNo" name="invoice_no" class="form-control"
                                                required>
                                        </div>
                                    </div>
                                    <div class="row mt-3">
                                        <div class="col-md-6">
                                            <label for="projectId">Project</label>
                                            <select name="project_id" id="projectId" class="custom-select" required>
                                                <option value="" selected>Select</option>
                                                @foreach ($projects as $item)
                                                    <option value="{{ $item->project_id }}">
                                                        {{ $item->project }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="departmentId">Department</label>
                                            <select name="department_id" id="departmentId" class="custom-select" required>
                                                <option value="" selected>Select</option>
                                                @foreach ($departments as $item)
                                                    <option value="{{ $item->department_id }}">
                                                        {{ $item->department_name }}
                                                    </option>
                                                @endforeach
                                            </select>

                                        </div>
                                    </div>
                                    <div class="row mt-3">
                                        <div class="col-md-6">

                                            <label for="warehouseId">Warehouse</label>
                                            <select name="warehouse_id" id="warehouseId" class="custom-select" required>
                                                <option value="" selected>Select</option>
                                                @foreach ($warehouses as $item)
                                                    <option value="{{ $item->warehouse_id }}">{{ $item->warehouse_name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="row mt-3">
                                        <div class="col-md-6">
                                            <label for="receivedBy">Received By</label>
                                            <input type="text" id="receivedBy" name="received_by" class="form-control"
                                                required>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="narration">Narration</label>
                                            <input type="text" id="narration" name="narration" class="form-control"
                                                required>
                                        </div>
                                    </div>
                                    <div class="modal-footer mt-4">
                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                        <button type="submit" id="saveSale" class="btn btn-primary">Save</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Add Product Modal -->
                <div class="modal fade bd-example-modal-lg" id="addSaleModal" tabindex="-1"
                    aria-labelledby="addSaleModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content shadow-lg rounded-3"
                            style="background: rgba(255, 255, 255, 0.9); backdrop-filter: blur(10px);">
                            <div class="modal-header bg-primary text-white">
                                <h5 class="modal-title fw-bold" id="addSaleModalLabel">Add Product</h5>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>

                            <div class="modal-body">
                                <form id="addSaleForm">
                                    <input type="hidden" id="sale_id" name="sale_id" value="">

                                    <div class="mb-3">
                                        <label for="product_search" class="form-label fw-semibold">Product</label>
                                        <input type="text" id="product_search" class="form-control"
                                            placeholder="Search Product">
                                        <input type="hidden" id="product_id" name="product_id">
                                        <input type="hidden" id="prod_id" name="prod_id">
                                        <!-- Hidden field for storing selected product ID -->
                                        <!-- Stores the selected product ID -->
                                    </div>



                                    <div class="mb-3">
                                        <label for="quantity" class="form-label fw-semibold">Quantity</label>
                                        <input type="number" class="form-control shadow-sm input-focus" id="quantity"
                                            name="quantity">
                                    </div>

                                    <div class="d-flex justify-content-end gap-2">
                                        <button type="submit" class="btn btn-primary shadow-sm px-4 py-2">Add
                                            Product</button>
                                        <button type="button" class="btn btn-secondary shadow-sm px-4 py-2"
                                            data-bs-dismiss="modal">Close</button>
                                    </div>
                                </form>
                            </div>

                            <div class="modal-body">
                                <table class="table table-hover table-striped mt-3 table-responsive shadow-sm rounded-3"
                                    id="saleTable">
                                    <thead class="bg-dark text-white">
                                        <tr>
                                            <th style="text-align:center;"> <input type="checkbox" id="SelectAllRow">
                                            </th>
                                            <th>SNO</th>
                                            <th>Product</th>
                                            <th>Description</th>
                                            <th>Barcode</th>
                                            <th>Price</th>
                                            <th>Qty</th>
                                            <th>Net Amt</th>
                                        </tr>
                                    </thead>
                                    <tbody id="saleTableBody">
                                    </tbody>
                                    <tfoot class="bg-dark text-white">
                                        <tr>
                                            <th></th>
                                            <th colspan="3">Total</th>
                                            <th></th>
                                            <th></th>
                                            <th id="totalQty"></th>
                                            <th id="totalNet"></th>
                                        </tr>
                                    </tfoot>
                                </table>
                                <button id="deleteSelected" class="btn btn-danger">Delete Selected</button>
                            </div>
                        </div>
                    </div>
                </div>


                <div class="show_table">
                    <div class="filters">
                        <form action="{{ route('saleinvoice-create') }}" id="filterForm" method="GET">
                            <label for="from_date">From Date:</label>
                            <input type="date" name="from_date" id="from_date" value="{{ request('from_date') }}">

                            <label for="to_date">To Date:</label>
                            <input type="date" name="to_date" id="to_date" value="{{ request('to_date') }}">

                            <label for="sale_id">Sale ID:</label>
                            <input type="text" name="sale_id" id="sale_id" value="{{ request('sale_id') }}">

                            <button type="submit" class="btn btn-primary">Filter</button>

                            <button type="submit" id="clearFilters" class="btn btn-secondary">Clear</button>
                        </form>
                    </div>
                    <table id="myDataTable"
                        class="appendrowtable display nowrap table table-hover table-responsive table-striped table-bordered"
                        style="width:100%;">
                        <thead style="color: white; background: #16365c; ">
                            <tr>
                                <th align="center" style="width: 10%;    text-align: center;font-size: 15px;">SNO.</th>
                                <th align="center" style="width: 27%;    text-align: center;font-size: 15px;">Sale ID.
                                </th>
                                <th align="center" style="width: 27%;    text-align: center;font-size: 15px;">Transaction
                                    Date</th>
                                <th align="center" style="width: 27%;    text-align: center;font-size: 15px;">Invoice No.
                                </th>
                                <th align="center" style="width: 27%;    text-align: center;font-size: 15px;">Project</th>
                                <th align="center" style="width: 27%;    text-align: center;font-size: 15px;">Department
                                </th>
                                <th align="center" style="width: 27%;    text-align: center;font-size: 15px;">Warehouse
                                </th>
                                <th align="center" style="width: 27%;    text-align: center;font-size: 15px;">Grand Amount
                                </th>
                                <th align="center" style="width: 27%;    text-align: center;font-size: 15px;">Received By
                                </th>
                                <th align="center" style="width: 27%;    text-align: center;font-size: 15px;">Narration
                                </th>
                                <th align="center" style="width: 27%;    text-align: center;font-size: 15px;">Action</th>
                            </tr>
                        </thead>

                        <tbody id="saleVouchers">
                            @php
                                $count = 1;
                            @endphp
                            @foreach ($saleVouchers as $voucher)
                                <tr>
                                    <td>
                                        <a target="_blank" href="/acc/saleinvoice/pdf/{{ $voucher->sale_id }}">
                                            <i class="fas fa-print" style="color: #3a825f;"></i>
                                        </a>
                                        {{ $count }}</td>
                                    <td>{{ $voucher->sale_id }}</td>
                                    <td>{{ $voucher->transaction_date }}</td>
                                    <td>{{ $voucher->invoice_no }}</td>
                                    <td>{{ $voucher->project }}</td>
                                    <td>{{ $voucher->department }}</td>
                                    <td>{{ $voucher->warehouse }}</td>
                                    <td>{{ $voucher->grand_amount }}</td>
                                    <td>{{ $voucher->received_by }}</td>
                                    <td>{{ $voucher->narration }}</td>
                                    <td>

                                        <button class="btn btn-primary add-product-btn"
                                            data-sale-id="{{ $voucher->sale_id }}" data-bs-toggle="modal"
                                            data-bs-target="#addSaleModal">Add/Edit Product</button>
                                        <button class="btn btn-danger delete-sale-btn"
                                            data-sale-id="{{ $voucher->sale_id }}">Delete</button>
                                          
                                    </td>

                                    @php
                                        $count++;
                                    @endphp
                                </tr>
                            @endforeach
                        </tbody>

                        <tfoot style="color: white; background: #16365c;">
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
    <!-- jQuery and DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.1/js/jquery.dataTables.min.js"></script>
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css">

    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.min.js"></script>
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/smoothness/jquery-ui.css">
    <script>
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });



        $("#view").click(function() {
            if ($('#view').html() == 'Form') {
                $('.show_table').hide()
                $('#save').show()
                $('.form').show()
                $('#view').text('Listing')
            } else {
                $('.form').hide()
                $('#save').hide()

                $('.show_table').show()
                $('#view').text('Form')
            }
        })





        $('.close').click(function() {
            $('#myModal').modal('hide');
        });


        $(document).ready(function() {

            $("#product_search").autocomplete({
                source: function(request, response) {
                    $.ajax({
                        url: "{{ route('saleinvoiceproduct-getproducts') }}",
                        type: "GET",
                        dataType: "json",
                        data: {
                            search: request.term,
                            sale_id: $("#sale_id").val() // Ensure correct spacing and syntax
                        },

                        success: function(data) {

                            let mappedData = $.map(data, function(item) {
                                let parts = [];

                                if (item.product_name) parts.push(item.product_name);
                                if (item.description) parts.push(item.description);
                                if (item.barcode_id) parts.push(`(${item.barcode_id})`);
                                if (item.qty) parts.push(`(${item.qty})`);

                                let labelValue = parts.join(" ");

                                return {
                                    label: labelValue,
                                    value: labelValue,
                                    id: item.id
                                };
                            });
                            response(mappedData);
                        },
                        error: function(xhr, status, error) {
                            console.error("AJAX Error:", error);
                        }
                    });
                },
                minLength: 2,
                select: function(event, ui) {
                    $("#prod_id").val(ui.item.id);
                    $("#product_id").val(ui.item.label);
                },
                open: function() {
                    $(".ui-autocomplete").css("z-index", 1000);
                }
            });


            $(document).on('click', '.update-product', function(e) {
                e.preventDefault();

                var productId = $(this).data("product-id");
                var row = $(this).closest('tr');

                var description = row.find('.product-description').val();
                var qty = row.find('.product-qty').val();
                var purchasePrice = row.find('.product-price').val();
                var saleId = $('.sale-id').val();

                var formData = {
                    sale_id: saleId,
                    product_id: productId,
                    description: description,
                    quantity: qty,
                    purchase_price: purchasePrice
                };

                $.ajax({
                    url: '/acc/saleinvoiceproduct/update',
                    method: 'POST',
                    data: formData,
                    success: function(response) {
                        if (response.status) {
                            $('#editProductModal').modal('hide');
                            alert('Product updated successfully!');
                            loadSaleProducts(saleId);
                        } else {
                            alert('Error: ' + response.message);
                        }
                    },
                    error: function(xhr, status, error) {
                        alert('An error occurred. Please try again.');
                    }
                });
            });

            $(".add-product-btn").click(function() {
                var saleId = $(this).data("sale-id");
                $("#sale_id").val(saleId);
                loadSaleProducts(saleId);
            });

            $('#addSaleForm').submit(function(e) {
                e.preventDefault();
                var saleId = $("#sale_id").val();
                var formData = $(this).serialize();
                var selectedOption = $('#product_id').find('option:selected');
                var fullText = selectedOption.data('text');

                $.ajax({
                    url: '/acc/saleinvoiceproduct/store',
                    method: 'POST',
                    data: formData,
                    success: function(response) {
                        if (response.status) {
                            alert('Product added successfully!');
                            $('#addSaleForm')[0].reset();
                            $('.select2').val(null).trigger('change');
                            loadSaleProducts(saleId);
                        } else {
                            alert('Error: ' + response.message);
                        }
                    },
                    error: function(xhr, status, error) {
    var response = xhr.responseJSON;
    var errorMessage = response && response.message ? response.message : 'An unexpected error occurred.';

    Swal.fire({
        icon: 'error',
        title: 'Error!',
        html: `<p>${errorMessage}</p><button id="copyError" class="swal2-confirm swal2-styled" style="background-color:#3085d6;">Copy Error</button>`,
        showConfirmButton: false,
        didRender: () => {
            document.getElementById("copyError").addEventListener("click", function() {
                navigator.clipboard.writeText(errorMessage).then(() => {
                    Swal.fire({
                        icon: 'success',
                        title: 'Copied!',
                        text: 'Error message copied to clipboard.',
                        timer: 1500,
                        showConfirmButton: false
                    });
                });
            });
        }
    });
}


                });
            });


            function closeAddProductModal() {
                $('#addSaleModal').fadeOut(300, function() {
                    $(this).modal('hide');
                });
            }

            function openAddProductModal() {
                $('#addSaleModal').fadeIn(300, function() {
                    $(this).modal('show');
                });
            }

            function closePurchaseModal() {
                $('#saleModal').fadeOut(300, function() {
                    $(this).modal('hide');
                });
            }

            function openPurchaseModal() {
                $('#saleModal').fadeIn(300, function() {
                    $(this).modal('show');
                });
            }

            // Load sale products
            function loadSaleProducts(saleId) {
                $.ajax({
                    url: '/acc/saleinvoiceproduct/get-sale-details',
                    method: 'GET',
                    data: {
                        saleId: saleId
                    },
                    success: function(response) {
                        var productRows = "";
                        var totalQty = 0;
                        var totalNetAmount = 0;

                        if (response.data && response.data.length > 0) {
                            var products = response.data;

                            products.forEach(function(product, index) {
                                var netAmount = parseFloat(product.net).toFixed(2);

                                productRows += `
                        <tr>
                            <td style="text-align:center;padding: 18px;">
                                <input type="checkbox" class="deleteRowbyCheckbox" data-product-qty="${product.qty}" data-product-id="${product.product_id}" data-sale-id="${product.sale_id}">
                            </td>
                            <td>${index + 1}
                                <input type="hidden" class="form-control sale-id" value="${product.sale_id}" />
                            </td>
                            <td>${product.product}</td>
                            <td>${product.description}</td>
                            <td>${product.bc}</td>
                            <td>${product.sale_price}</td>
                            <td>${product.qty}</td>
                            <td class="netAmount">${netAmount}</td>
                        </tr>
                    `;

                                totalQty += parseFloat(product.qty) || 0;
                                totalNetAmount += parseFloat(product.net) || 0;
                            });

                            $("#saleTableBody").html(productRows);

                            $("#totalQty").text(totalQty);
                            $("#totalNet").text(totalNetAmount.toFixed(2));

                        } else {
                            productRows = `
                    <tr>
                        <td colspan="8" class="text-center">No products found for this sale.</td>
                    </tr>
                `;
                            $("#saleTableBody").html(productRows);
                        }
                    },
                    error: function(xhr, status, error) {
                        alert("An error occurred while loading products. " + error);
                    }
                });
            }

            // Handle Select All checkbox click
            $("#SelectAllRow").change(function() {
                var isChecked = $(this).prop("checked");
                $(".deleteRowbyCheckbox").prop("checked", isChecked);
                toggleDeleteButton();
            });

            // Handle individual checkbox click
            $(document).on("change", ".deleteRowbyCheckbox", function() {
                toggleDeleteButton();
            });

            // Toggle delete button visibility
            function toggleDeleteButton() {
                var selectedCount = $(".deleteRowbyCheckbox:checked").length;
                if (selectedCount > 0) {
                    $("#deleteSelected").show();
                } else {
                    $("#deleteSelected").hide();
                }
            }

            // Handle delete button click
            $("#deleteSelected").click(function() {
                var selectedSaleIds = [];
                var selectedProductsIds = []; // Initialize the array here
                var selectedProductsQty = []; // Initialize the array here

                $(".deleteRowbyCheckbox:checked").each(function() {
                    selectedSaleIds.push($(this).data("sale-id"));
                    selectedProductsIds.push($(this).data("product-id"));
                    selectedProductsQty.push($(this).data("product-qty"));
                });

                if (selectedSaleIds.length > 0) {
                    $.ajax({
                        url: '/acc/saleinvoiceproduct/delete-selected-products',
                        method: 'POST',
                        data: {
                            sale_id: selectedSaleIds,
                            product_ids: selectedProductsIds,
                            product_qty: selectedProductsQty,
                            _token: "{{ csrf_token() }}"
                        },
                        success: function(response) {
                            loadSaleProducts($("#sale_id").val());
                            alert("Selected products deleted successfully.");
                        },
                        error: function(xhr, status, error) {
                            alert("Error deleting selected products.");
                        }
                    });
                }
            });

            function reloadSaleVouchersTable() {
                $.ajax({
                    type: 'GET',
                    url: '/acc/saleinvoice/ajax',
                    dataType: 'json', // Ensure response is parsed as JSON
                    success: function(response) {
                        if (!Array.isArray(response.saleVouchers)) {
                            console.error("Error: saleVouchers is not an array", response);
                            return;
                        }

                        var tableHtml = '';
                        var count = 1;

                        response.saleVouchers.forEach(function(voucher) {
                            tableHtml += '<tr>';
                            tableHtml += '<td>' + count + '</td>';
                            tableHtml += '<td>' + voucher.sale_id + '</td>';
                            tableHtml += '<td>' + voucher.transaction_date + '</td>';
                            tableHtml += '<td>' + voucher.invoice_no + '</td>';
                            tableHtml += '<td>' + (voucher.project || '') + '</td>';
                            tableHtml += '<td>' + (voucher.department || '') + '</td>';
                            tableHtml += '<td>' + (voucher.warehouse || '') + '</td>';
                            tableHtml += '<td>' + (voucher.grand_amount || '0') + '</td>';
                            tableHtml += '<td>' + (voucher.received_by || '') + '</td>';
                            tableHtml += '<td>' + (voucher.narration || '') + '</td>';
                            tableHtml += '<td>';
                            tableHtml +=
                                '<button class="btn btn-primary add-product-btn" data-sale-id="' +
                                voucher.sale_id +
                                '" data-bs-toggle="modal" data-bs-target="#addSaleModal">Add/Edit Product</button> ';
                            tableHtml +=
                                '<button class="btn btn-danger delete-sale-btn" data-sale-id="' +
                                voucher.sale_id + '">Delete</button>';
                            tableHtml += '</td>';
                            tableHtml += '</tr>';
                            count++;
                        });


                        $('#saleVouchers').html(tableHtml);
                    },
                    error: function(xhr, status, error) {
                        console.error("Error loading sale vouchers data:", error);
                    }
                });
            }

            $(".delete-sale-btn").click(function() {
                let saleId = $(this).data("sale-id");
                let row = $(this).closest("tr");

                Swal.fire({
                    title: "Are you sure?",
                    text: "You will not be able to recover this record!",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#d33",
                    cancelButtonColor: "#3085d6",
                    confirmButtonText: "Yes, delete it!"
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: "/acc/saleinvoiceproduct/delete-sale",
                            type: "POST",
                            data: {
                                sale_id: saleId,
                                _token: $('meta[name="csrf-token"]').attr("content")
                            },
                            success: function(response) {
                                if (response.status === "success") {
                                    Swal.fire("Deleted!", response.message, "success");

                                    row.fadeOut(500, function() {
                                        $(this).remove();
                                    });
                                } else {
                                    Swal.fire("Error!", response.message, "error");
                                }
                            },
                            error: function() {
                                Swal.fire("Error!", "Something went wrong. Try again!",
                                    "error");
                            }
                        });
                    }
                });
            });


            $('#myDataTable').DataTable({
                "processing": true,
                "searching": true,
                "paging": true,
                "ordering": true,
            });


            $('#clearFilters').click(function() {
                $('#from_date').val('');
                $('#to_date').val('');
                $('#sale_id').val('');

                $('#filterForm').submit();
                reloadSaleVouchersTable();
            });


            $("#saleForm").submit(function(e) {
                e.preventDefault();

                var formData = new FormData(this);
                var url = "{{ route('saleinvoice-store') }}";

                $.ajax({
                    type: "POST",
                    url: url,
                    data: formData,
                    processData: false,
                    contentType: false,
                    beforeSend: function() {
                        $("#saveSale").prop("disabled", true).text("Saving...");
                    },
                    success: function(response) {
                        if (!response.status) {
                            Swal.fire("Error", response.message, "error");
                            $("#saveSale").prop("disabled", false).text("Save");
                        } else {
                            Swal.fire("Success", response.message, "success");
                            $("#saleModal").modal("hide");
                            $("#saleForm")[0].reset();
                            $('.select2').val(null).trigger('change');
                            $("#sale_id").val(response.saleId);
                            $("#saveSale").prop("disabled", false).text("Save");
                            reloadSaleVouchersTable();
                            closePurchaseModal();
                            openAddProductModal();
                        }
                    },
                    error: function(xhr) {
                        Swal.fire("Error", "Something went wrong!", "error");
                        $("#saveSale").prop("disabled", false).text("Save");
                    }
                });
            });
        });
    </script>
@endsection
