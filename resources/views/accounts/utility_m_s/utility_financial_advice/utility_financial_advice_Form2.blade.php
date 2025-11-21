{{-- @extends('layout.main') --}}

@extends('layout.finance_main')
@section('title', 'Utility Financial Advice')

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
            /* text-align: center; */

        }

        .select2 {
            text-align: center;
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
            background-color: #3498db;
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
            background-color: #6a64f1;
            color: white;
            cursor: pointer;
            width: 45%;
        }

        .formbold-btn:hover {
            box-shadow: 0px 3px 8px rgba(0, 0, 0, 0.05);
        }
    </style>


    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            {{-- <h4 class="text-themecolor">Letter Of Indent</h4> --}}
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item active">Letter Of Indent</li>
                </ol>
                {{-- <a href="{{ route('vt-form') }}" class="btn btn-success  d-lg-block m-l-15">
                    <i class="fa fa-plus-circle"></i> Create Voucher Type</a> --}}
            </div>
        </div>
    </div>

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
    <div class="card">

        <div class="card-body">
            <div class="p-3">
                <h2 class="text-center title" style="font-weight: 700;">UTILITY MANAGEMENT SYSTEM</h2>
                <h3 class="text-center title font-weight-bold">Utility Financial Advice</h3>
            </div>

            {{-- container --}}

            <div class="">

                {{-- <div class="row "
                        style="gap: 3px; display: grid !important;
grid-template-columns: 1fr 1fr 1fr 1fr 1fr 1fr 1fr !important;  border-block-start: 2px solid #343a40;
    padding-top: 10px;
    padding-bottom: 2%;"> --}}
                {{-- <div class="nav nav-tabs" id="nav-tab" role="tablist">
                                  <a class="nav-item nav-link active" id="nav-home-tab" data-toggle="tab" href="#nav-home" role="tab" aria-controls="nav-home" aria-selected="true">GL REPORT</a>
                                  <a class="nav-item nav-link" id="nav-profile-tab" data-toggle="tab" href="#nav-profile" role="tab" aria-controls="nav-profile" aria-selected="false">GL DETAIL REPORT</a>

                                </div> --}}
                <div class="nav nav-tabs" id="nav-tab" role="tablist"
                    style="gap: 3px; display: grid !important; grid-template-columns: 1fr 1fr 1fr 1fr 1fr 1fr 1fr !important;  border-block-start: 2px solid #343a40; padding-top: 10px; padding-bottom: 2%;">
                    <button class="nav-item nav-link active button" id="nav-home-tab" data-toggle="tab" href="#nav-home"
                        role="tab" aria-controls="nav-home" aria-selected="true">Create New</button>
                    <button class="nav-item nav-link button" id="nav-veiw-tab" data-toggle="tab" href="#nav-veiw"
                        role="tab" aria-controls="nav-veiw" aria-selected="true">Save as Draft</button>

                    <button class="button nav-link button">View</button>
                    <button class="button nav-link button">Edit</button>
                    <button class="button nav-link button">Delete</button>
                    <button class="button nav-link button">Print</button>
                    <button class="button nav-link button">Prepaid By</button>
                    <button class="button nav-link button">Verified By</button>
                    <button class="button nav-link button">Approved By</button>
                    <button class="button nav-link button">Submit</button>
                    {{-- <button class="button nav-link button">Verified by Store</button>
                    <button class="button nav-link button">Submit for inspection</button>
                    <button class="button nav-link button">Verified by Tech.Dept</button>
                    <button class="button nav-link button">Approved by Admin</button> --}}

                </div>
                {{-- </div> --}}

                <form action="{{ route('UtilityFinancialAdvice.submit') }}" method="POST">
                    @csrf
                    <div class="container mb-3 justify-content-center border pt-0 py-2 rounded row-with-shadow"
                        style="
                            /* border: 3px solid; */
                            border-inline: 9px solid #16365c !important; } ">
                        <div class="row justify-content-center align-items-center g-2">
                            <div class="col-md-4">
                                <div class= "form-group">

                                    <label class="mb-0 font-weight-bold">UFA No.</label>

                                    <div class="input-group mb-0 form-input">
                                        <input type="text" class="form-control custom-placeholder" placeholder="UFA No"
                                            name="ufa_no" readonly id="form-input"
                                            style="border: 2px solid #c1c1c1;height: 32px !important;">
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class= "form-group">

                                    <label class="mb-0 font-weight-bold">Billing Month :</label>

                                    <div class="input-group mb-0 form-input">
                                        <input type="date" name="date" id="" placeholder="Date"
                                            class="form-control " value="" style="height: 32px !important;">
                                        <div class="input-group-append">
                                            <span class="input-group-text" id="calendar-icon"><i
                                                    class="fas fa-calendar"></i></span>
                                        </div>

                                    </div>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class= "form-group">

                                    <label class="mb-0 font-weight-bold">Date :</label>

                                    <div class="input-group mb-0 form-input">
                                        <input type="date" name="date" id="" placeholder="Date"
                                            class="form-control " value="" style="height: 32px !important;">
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
                        <div class="col-md-1">
                            <h6 class="mb-0 font-weight-bold">Company</h6>
                        </div>

                        <div class="col-md-3">
                            @php
                                $company_list = DB::select('select * from acc_companies');
                            @endphp
                            <select name="assign_company" id="check_assign_company"
                                class="form-control form_wrapper select2" required>
                                <option value="" disabled selected>Select</option>
                                @foreach ($companies as $item)
                                    <option value="{{ $item->company_code }}">
                                        {{ $item->company_code . ' (' . $item->company_name . ')' }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-8">
                            <input type="text" placeholder="Company Title" id="company_title" class="form-control"
                                disabled>
                        </div>

                        <div class="col-sm-1">
                            <h6 class="mb-0 font-weight-bold">Project</h6>
                        </div>

                        <div class="col-sm-3">
                            <select name="assign_project" id="check_assign_project"
                                class="form-control form_wrapper select2" required>
                                <option value="" disabled selected>Select</option>
                                @foreach ($projects as $item)
                                    <option value="{{ $item->project_code }}">
                                        {{ $item->project_code . ' (' . $item->project_name . ')' }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-8">
                            <input type="text" placeholder="Project Title" id="project_title" class="form-control"
                                disabled>
                        </div>

                        <div class="col-sm-1">
                            <h6 class="mb-0 font-weight-bold">Institute</h6>
                        </div>

                        <div class="col-sm-3">
                            <select name="assign_institute" id="check_assign_institute"
                                class="form-control form_wrapper select2" required>
                                <option value="" disabled selected>Select</option>
                                @foreach ($institutes as $item)
                                    <option value="{{ $item->institute_code }}">
                                        {{ $item->institute_code . ' (' . $item->institute_name . ')' }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-8">
                            <input type="text" placeholder="Institute Title" id="institute_title"
                                class="form-control" disabled>
                        </div>

                        <div class="col-sm-1">
                            <h6 class="mb-0 font-weight-bold">Utility Type</h6>
                        </div>

                        <div class="col-sm-3">
                            <select name="assign_utility_type" id="check_assign_utility_type"
                                class="form-control form_wrapper select2" required>
                                <option value="" disabled selected>Select</option>
                                @foreach ($utility_types as $item)
                                    <option value="{{ $item->utility_type_code }}">
                                        {{ $item->utility_type_code . ' (' . $item->utility_type_name . ')' }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-8">
                            <input type="text" placeholder="Utility Title" id="utility_title" class="form-control"
                                disabled>
                        </div>

                        <div class="col-md-1">
                            <h6 class="mb-0 font-weight-bold">Description</h6>
                        </div>

                        <div class="col-md-11">
                            <div class="input-group mb-1">
                                <input type="text" class="form-control" placeholder="Enter Description" required
                                    name="description" id="check_description">
                            </div>
                            @if ($errors->first('description'))
                                <div class="text-danger">
                                    {{ $errors->first('description') }}
                                </div>
                            @endif
                        </div>

                    </div>

                    <div class="table-responsive m-t-40">
                        <table id="myDataTable"
                            class="appendrowtable display nowrap table table-hover table-responsive table-striped table-bordered"
                            style="width:100%">
                            <thead style="    color: white;
                        background: #16365c;">
                                <tr>
                                    <th style="text-align:center;"> <input type="checkbox" id="SelectAllRow"></th>

                                    <th>Department / Cost Center</th>
                                    <th>Consumer No.</th>
                                    {{-- <th id="fixed_assets_th" style="display: none;">Fixed Assets Tag No</th> --}}
                                    <th>Measurement of Unit</th>
                                    <th>Total Qty</th>
                                    <th>Per Unit Price</th>
                                    <th>Total Unit Amount</th>
                                    <th>Other Charges</th>
                                    <th>Adv Income Tax</th>
                                    <th>Total Bill Amount</th>
                                    <th>Upload Petty Cash Bill</th>
                                    <th>View Bill / Invoice</th>
                                    {{-- <th>Qty Available in Store</th> --}}
                                    {{-- <th>Required Qty</th> --}}
                                    {{-- <th>Brand</th> --}}
                                    {{-- <th>Item Specification</th> --}}
                                    {{-- <th>Price of Last Item Purchased/Repaired</th> --}}
                                    {{-- <th>Total Cost by Last Item Purchased/Repaired</th> --}}
                                    {{-- <th>Budget Available</th> --}}
                                    <th id="budget_status_th" style="display: none;">Budget Status</th>
                                    {{-- <th class="checkbox-th">
                                        Verified by Store
                                        <span class="line"></span>
                                        <div class="checkbox-wrapper">
                                            <input type="checkbox" id="selectAllCheckbox">
                                        </div>
                                    </th> --}}

                                    {{-- <th>Approved/Reject by Admin <button type="button" class="badge bg-success"
                                            onclick="selectAll('approve')">Approve All</button>
                                        <button type="button" class="badge bg-danger" onclick="rejectAll()">Reject
                                            All</button>
                                    </th> --}}
                                    {{-- <th>Reasons in case of rejection and in case of approval when budget is not available
                                    </th> --}}
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td style="text-align:center;padding: 18px;">
                                        <input type="checkbox" class="deleteRowbyCheckbox">

                                    </td>
                                    <td align="center">
                                        <select class="form-select custom-select select2 dept_listing" id="dept_code"
                                            style="text-align:center;" name="product[1][department_id]">
                                            <option value="">Select</option>
                                        </select>
                                    </td>
                                    <td align="center">
                                        <input type="text" class="expened-text" id="searchInput"
                                            name="product[1][item_code]" placeholder="Choose Item...">
                                    </td>
                                    <td align="center" style="display: none;" id="fixed_assets_td">
                                        <input type="text" name="product[1][fixed_assets_tag_no]"
                                            class="expened-text">
                                    </td>
                                    <td align="center">
                                        <input type="text" name="product[1][measurement_of_unit_code]" readonly
                                            id="measurementUnitCode" class="expened-text">
                                    </td>
                                    <td align="center">
                                        <div class="quantity">
                                            <button class="minus" type="button" aria-label="Decrease"
                                                onclick="decreaseValue(0)">&minus;</button>
                                            <input type="number" minlength="0" class="input-box input1"
                                                name="product[1][total_qty]" id="input10" inputattr="0"
                                                min="1" max="1000">
                                            <button class="plus" type="button" aria-label="Increase"
                                                onclick="increaseValue(0)">&plus;</button>
                                        </div>
                                    </td>

                                    <td align="center">
                                        <input type="text" name="per_unit_price" class="expened-text"
                                            id="per_unit_price">
                                    </td>

                                    <td align="center">
                                        <input type="text" name="total_unit_amount" class="expened-text"
                                            id="total_unit_amount">
                                    </td>

                                    <td align="center">
                                        <input type="text" name="other_charges" class="expened-text"
                                            id="other_charges">
                                    </td>

                                    <td align="center">
                                        <input type="text" name="total_bill_amount" class="expened-text"
                                            id="total_bill_amount">
                                    </td>

                                    <td align="center">
                                        <input type="text" name="income_tax" class="expened-text" id="income_tax">
                                    </td>

                                    <form action="{{ 'UtilityFinancialAdvice.fileupload' }}" method="POST">

                                        <td align="center">
                                            <input type="file" name="upload_petty_cash" class="expened-text"
                                                id="upload_petty_cash">
                                        </td>
                                        <button type="submit">Upload</button>
                                    </form>

                                    <td align="center">
                                        <button class="button nav-link button">View Bill</button>
                                    </td>


                                    {{-- <td align="center">
                                        <div class="quantity">
                                            <input type="number" class="input-box input2"
                                                name="product[1][qty_available_in_store]" inputattr="0" id="input20"
                                                min="1" max="1000">

                                        </div>
                                    </td> --}}
                                    {{-- <td align="center">
                                        <div class="quantity">
                                            <input type="number" id="result0" name="product[1][required_qty]"
                                                class="input-box" min="1" max="1000" readonly>
                                        </div>
                                    </td> --}}
                                    {{-- <td align="center">
                                        <input type="text" name="product[1][brand]" class="expened-text"
                                            id="">
                                    </td> --}}
                                    {{-- <td align="center">
                                        <input type="text" name="product[1][item_specification]" class="expened-text"
                                            id="">
                                    </td> --}}
                                    {{-- <td align="center">
                                        <input type="text" name="product[1][price_of_last_item_purchased]"
                                            class="expened-text input3" inputattr="0" id="input30">
                                    </td> --}}
                                    {{-- <td align="center">
                                        <input type="text" name="product[1][total_cost_by_last_item_purchased]"
                                            class="expened-text input4" inputattr="0" readonly id="input40">
                                    </td> --}}
                                    {{-- <td align="center">
                                        <input type="text" name="product[1][budget_available]"
                                            class="expened-text input5" inputattr="0" id="input50">
                                    </td> --}}
                                    <td align="center" id="budget_status_td" style="display: none;">
                                        <input type="text" name="product[1][budget_status_by_item]"
                                            class="expened-text" inputattr="0" readonly id="input60">
                                    </td>
                                    {{-- <td align="center">
                                        <div class="checkbox-wrapper">
                                            <input type="checkbox" class="row-checkbox"
                                                name="product[1][verification_by_store]">
                                        </div>
                                    </td> --}}
                                    {{-- <td align="center">
                                        <select name="product[1][admin_approval_status_code]" id="appvl_code"
                                            class="form-select custom-select aprovl_code" style="text-align: center">
                                            <option value="" selected>---- Select ----</option>
                                        </select>

                                    </td> --}}
                                    {{-- <td align="center">
                                        <input type="text" name="product[1][reject_reason]" class="expened-text"
                                            id="lastInputField">
                                    </td> --}}
                                </tr>
                            </tbody>
                            <tfoot style=" color: white; background: #16365c;">
                                <tr>
                                    <th>Total</th>
                                    <th></th>
                                    <th></th>
                                    <th id="fixed_assets_tft_th" style="display: none;"></th>
                                    <th></th>
                                    <th id="totalInput1"></th>
                                    <th id="totalInput2"></th>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    <th id="totalInput3"></th>
                                    <th id="totalInput4"></th>
                                    <th id="totalInput5"></th>
                                    {{-- <th id="budget_status_tft_th" style="display: none;"></th>
                                    <th></th>
                                    <th></th>
                                    <th></th> --}}
                                </tr>
                            </tfoot>
                        </table>

                        <button type="button" id="deleteSelected" class="btn btn-danger"><svg
                                xmlns="http://www.w3.org/2000/svg" style="margin-right: 3px;" width="16"
                                height="16" fill="currentColor" class="bi bi-trash" viewBox="0 0 16 16">
                                <path
                                    d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5Zm2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5Zm3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0V6Z" />
                                <path
                                    d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1v1ZM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4H4.118ZM2.5 3h11V2h-11v1Z" />
                            </svg>Delete
                        </button>
                        <button class="btn btn-primary toggle" type="button" id="toggleButton" class="toggleButton"
                            onclick="toggleBudgetControl()">
                            <span class="toggle-icon"></span>
                        </button>
                    </div>

                    {{-- <div class="row mb-3 m-t-40 align-items-center border pt-0 py-2 rounded row-with-shadow"
                        style=" /* border: 3px solid; */ border-inline: 9px solid #16365c !important; }">
                        <div class="container-sm justify-content-center">
                            <div class="row justify-content-center">
                                <div class="col-md-6 ">
                                    <h5 class="mb-2 border-bottom py-3 px-2 text-white rounded-top"
                                        style="background-color: #16365c;text-align: center !important;
                                            font-weight: 600 !important;
                                            font-size: 19px !important;">
                                        Store</h5>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-12">
                            <div class= "form-group">
                                <label class="mb-0 font-weight-bold">Remarks of Stores in case when Qty available in store
                                    but
                                    can not
                                    be issued:</label>
                                <textarea name="remarks_of_store" class="form-control" id="" cols="30" rows="3"></textarea>
                            </div>
                        </div>
                    </div> --}}

                    {{-- <div class="row mb-3 m-t-40 align-items-center border pt-0 py-2 rounded row-with-shadow"
                        style=" /* border: 3px solid; */ border-inline: 9px solid #16365c !important;}">
                        <div class="container-sm justify-content-center">
                            <div class="row justify-content-center">
                                <div class="col-md-6 ">
                                    <h5 class="mb-2 border-bottom py-3 px-2 text-white rounded-top"
                                        style="background-color: #16365c;text-align: center !important;
                                        font-weight: 600 !important;
                                        font-size: 19px !important;">
                                        Technical Department</h5>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-12">
                            <div class= "form-group">
                                <label class="mb-0 font-weight-bold">Remarks of inspection team to purchase / perform
                                    work:</label>
                                <textarea name="remarks_of_tech_dept" class="form-control" id="" cols="30" rows="3"></textarea>

                            </div>
                        </div>
                    </div> --}}

                    {{-- <div class="row mb-3 m-t-40 align-items-center border pt-0 py-2 rounded row-with-shadow"
                        style=" /* border: 3px solid; */ border-inline: 9px solid #16365c !important;}">
                        <div class="container-sm justify-content-center">
                            <div class="row justify-content-center">
                                <div class="col-md-6 ">
                                    <h5 class="mb-2 border-bottom py-3 px-2 text-white rounded-top"
                                        style="background-color: #16365c;text-align: center !important;
                                    font-weight: 600 !important;
                                    font-size: 19px !important;">
                                        Admin</h5>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-12">
                            <div class= "form-group">
                                <label class="mb-0 font-weight-bold">Remarks of admin for approval additional / transfer
                                    budget
                                    in case when budget not available of any item after assessment of needs:</label>
                                <textarea name="remarks_of_admin" class="form-control" id="" cols="30" rows="3"></textarea>

                            </div>
                        </div>

                    </div> --}}

                    {{-- <div class="container-sm mt-3">
                        <button class="formbold-btn btn btn-outline-cyan" type="submit" value="submit">Save</button>
                    </div> --}}

                </form>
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

        <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>

        <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>

        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11">
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

        <script>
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

            $("#check_assign_company").change(function(e) {

                e.preventDefault();
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                var assign_company = $('#check_assign_company').val();
                var assign_project = $('#check_assign_project').val();
                var assign_institute = $('#check_assign_institute').val();
                var assign_utility_type = $('#check_assign_utility_type').val();
                var description = $('#check_description').val();

                $.ajax({
                    url: "{{ url('acc/utility_financial_advice/type/get-companytitlebyid') }}",
                    method: "POST",
                    data: {
                        'assign_company': assign_company,
                        'assign_project': assign_project,
                        'assign_institute': assign_institute,
                        'assign_utility_type': assign_utility_type,
                        'description': description,
                    },

                    success: function(data) {

                        $('#company_title').val(data.response.company_title);
                        if (data.response.duplicate_error == 1) {
                            $('#duplicate_error').show();
                            $('#submitBtn').attr('disabled', true);
                        } else {
                            $('#duplicate_error').hide();
                            $('#submitBtn').attr('disabled', false);
                        }
                    }
                });
            })


            document.addEventListener('DOMContentLoaded', function() {
                const budgetShort1Element = document.querySelector("#myDataTable tfoot tr th:nth-child(12)");
                const budgetShort2Element = document.querySelector("#myDataTable tfoot tr th:nth-child(13)");
                const result2Input = document.getElementById('result2');

                function calculateDifference() {
                    const budgetShort1Text = budgetShort1Element.textContent.trim();
                    const budgetShort2Text = budgetShort2Element.textContent.trim();

                    const budgetShort1 = parseFloat(budgetShort1Text);
                    const budgetShort2 = parseFloat(budgetShort2Text);

                    if (!isNaN(budgetShort1) && !isNaN(budgetShort2)) {
                        const difference = budgetShort2 - budgetShort1;
                        if (difference < 0) {
                            result2Input.value = difference;
                        } else {
                            result2Input.value = "";
                        }
                    } else {
                        result2Input.value = "";
                    }
                }

                if (budgetShort1Element && budgetShort2Element && result2Input) {
                    document.addEventListener('keyup', calculateDifference);

                    budgetShort1Element.addEventListener('DOMSubtreeModified', calculateDifference);
                    budgetShort2Element.addEventListener('DOMSubtreeModified', calculateDifference);

                    calculateDifference();
                }
            });

            function toggleBudgetControl() {

                const budgetControlDiv = document.getElementById("budgetControlDiv");
                const button = document.getElementById("toggleButton");
                const budgetStatus = document.getElementById("budgetStatus");

                const budgetStatusTh = document.getElementById("budget_status_th");
                const budgetStatusTd = document.getElementById("budget_status_td");
                const budgetStatusTftTh = document.getElementById("budget_status_tft_th");

                if (budgetControlDiv.style.display === "none") {
                    budgetControlDiv.style.display = "block";
                    $('#budgetControlDiv input').prop('disabled', false);

                    budgetStatusTh.style.display = "none";
                    budgetStatusTd.style.display = "none";
                    budgetStatusTftTh.style.display = "none";

                    button.textContent = "Budget Controlled by Item Cost";

                    saveToLocalStorage();
                } else {
                    budgetControlDiv.style.display = "none";
                    $('#budgetControlDiv input').prop('disabled', true);

                    budgetStatusTh.style.display = "table-cell";
                    budgetStatusTd.style.display = "table-cell";
                    budgetStatusTftTh.style.display = "table-cell";

                    button.textContent = "Budget Controlled by Total Cost";

                    // Save state to localStorage
                    saveToLocalStorage();
                    updateBudgetStatus();

                }
            }

            function saveToLocalStorage() {
                const budgetControlDivState = document.getElementById("budgetControlDiv").style.display;
                const button = document.getElementById("toggleButton");
                const buttonText = button.textContent;
                const budgetStatusVisibility = document.getElementById("budgetStatus").style.display;
                const budgetStatusTh = document.getElementById("budget_status_th").style.display;
                const budgetStatusTd = document.getElementById("budget_status_td").style.display;
                const budgetStatusTftTh = document.getElementById("budget_status_tft_th").style.display;

                localStorage.setItem('budgetControlDivState', budgetControlDivState);
                localStorage.setItem('buttonText', buttonText);
                localStorage.setItem('budgetStatusVisibility', budgetStatusVisibility);
                localStorage.setItem('budgetStatusThVisibility', budgetStatusTh);
                localStorage.setItem('budgetStatusTdVisibility', budgetStatusTd);
                localStorage.setItem('budgetStatusTftThVisibility', budgetStatusTftTh);
            }

            window.onload = function() {
                const budgetControlDivState = localStorage.getItem('budgetControlDivState');
                const buttonText = localStorage.getItem('buttonText');
                const budgetStatusVisibility = localStorage.getItem('budgetStatusVisibility');
                const budgetStatusThVisibility = localStorage.getItem('budgetStatusThVisibility');
                const budgetStatusTdVisibility = localStorage.getItem('budgetStatusTdVisibility');
                const budgetStatusTftThVisibility = localStorage.getItem('budgetStatusTftThVisibility');

                const budgetControlDiv = document.getElementById("budgetControlDiv");
                const button = document.getElementById("toggleButton");
                const budgetStatus = document.getElementById("budgetStatus");
                const budgetStatusTh = document.getElementById("budget_status_th");
                const budgetStatusTd = document.getElementById("budget_status_td");
                const budgetStatusTftTh = document.getElementById("budget_status_tft_th");

                if (budgetControlDivState === 'none') {
                    budgetControlDiv.style.display = "none";
                } else {
                    budgetControlDiv.style.display = "block";
                }

                if (buttonText) {
                    button.textContent = buttonText;
                }

                if (budgetStatusVisibility) {
                    budgetStatus.style.display = budgetStatusVisibility;
                }

                if (budgetStatusThVisibility) {
                    budgetStatusTh.style.display = budgetStatusThVisibility;
                }

                if (budgetStatusTdVisibility) {
                    budgetStatusTd.style.display = budgetStatusTdVisibility;
                }

                if (budgetStatusTftThVisibility) {
                    budgetStatusTftTh.style.display = budgetStatusTftThVisibility;
                }
            };

            function updateBudgetStatus() {
                const budgetValue1 = parseFloat(document.querySelector("#myDataTable tfoot tr th:nth-child(12)").textContent
                    .trim());
                const budgetValue2 = parseFloat(document.querySelector("#myDataTable tfoot tr th:nth-child(13)").textContent
                    .trim());
                const inputBudgetStatus = document.getElementById('budgetStatus');

                if (budgetValue1 === 0 && budgetValue2 === 0) {
                    inputBudgetStatus.value = '';
                } else if (!isNaN(budgetValue1) && !isNaN(budgetValue2)) {
                    if (budgetValue1 > budgetValue2) {
                        inputBudgetStatus.value = 'Not Available';
                    } else {
                        inputBudgetStatus.value = 'Available';
                    }
                } else {
                    inputBudgetStatus.value = '';
                }
            }

            updateBudgetStatus();

            function observeBudgetValues() {
                const targetNode1 = document.querySelector("#myDataTable tfoot tr th:nth-child(12)");
                const targetNode2 = document.querySelector("#myDataTable tfoot tr th:nth-child(13)");

                const observer = new MutationObserver(updateBudgetStatus);
                const config = {
                    childList: true,
                    subtree: true,
                    characterData: true
                };

                observer.observe(targetNode1, config);
                observer.observe(targetNode2, config);
            }

            observeBudgetValues();

            function measureTextWidth(input) {
                const style = window.getComputedStyle(input, null);
                const text = input.value || input.placeholder;
                const element = document.createElement('canvas');
                let context = element.getContext("2d");
                context.font = style.font;
                const width = context.measureText(text).width;
                return (
                    parseInt(style.borderLeftWidth) +
                    parseInt(style.paddingLeft) +
                    Math.ceil(width) +
                    1 +
                    parseInt(style.paddingRight) +
                    parseInt(style.borderRightWidth)
                );
            }

            const inputElement = document.querySelector('.expened-text');

            function handleInputChange() {
                inputElement.style.width = measureTextWidth(inputElement) + 'px';
            }

            function handleItemSelection() {
                inputElement.style.width = measureTextWidth(inputElement) + 'px';
            }

            inputElement.addEventListener('input', handleInputChange);
            inputElement.addEventListener('change', handleInputChange);
            inputElement.addEventListener('click', handleItemSelection);
            inputElement.addEventListener('keyup', handleInputChange);

            inputElement.addEventListener('blur', handleInputChange);
            inputElement.addEventListener('focus', handleInputChange);

            function decreaseValue(inputId) {
                const input = document.getElementById('input1' + inputId);
                const value = parseInt(input.value) || 0;
                if (value > input.min) {
                    input.value = value - 1;
                    updateResult(inputId);
                }
            }

            function increaseValue(inputId) {
                const input = document.getElementById('input1' + inputId);
                const value = parseInt(input.value) || 0;
                if (value < input.max) {
                    input.value = value + 1;
                    updateResult(inputId);
                }
            }

            function updateResult(inputId) {
                const value1 = parseInt(document.getElementById('input1' + inputId).value) || 0;
                const value2 = parseInt(document.getElementById('input2' + inputId).value) || 0;
                const value3 = parseInt(document.getElementById('input3' + inputId).value) || 0;
                const result = value1 - value2;
                // alert(result);
                if (result < 0) {
                    $('#result' + inputId).val(value1);
                } else {
                    $('#result' + inputId).val(result);
                }

                const input4 = document.getElementById('input4' + inputId);
                input4.value = value1 * value3;

                updateTotals();
            }

            function checkAvailability($id) {
                // alert($id);
                const input4 = parseInt(document.getElementById('input4' + $id).value) || 0;
                const input5 = parseInt(document.getElementById('input5' + $id).value) || 0;
                const input6 = document.getElementById('input6' + $id);

                if (input4 > input5) {
                    input6.value = 'Not Available';
                } else {
                    input6.value = 'Available';
                }

            }

            function updateTotals() {
                let totalInput1 = 0;
                let totalInput2 = 0;
                let totalInput3 = 0;
                let totalInput4 = 0;
                let totalInput5 = 0;

                const rows = document.querySelectorAll("#myDataTable tbody tr");

                rows.forEach((row) => {
                    const input1 = parseInt(row.querySelector(".input1").value) || 0;
                    const input2 = parseInt(row.querySelector(".input2").value) || 0;
                    const input3 = parseInt(row.querySelector(".input3").value) || 0;
                    const input4 = parseInt(row.querySelector(".input4").value) || 0;
                    const input5 = parseInt(row.querySelector(".input5").value) || 0;

                    totalInput1 += input1;
                    totalInput2 += input2;
                    totalInput3 += input3;
                    totalInput4 += input4;
                    totalInput5 += input5;
                });

                document.querySelector("#myDataTable tfoot tr th:nth-child(6)").textContent = totalInput1;
                document.querySelector("#myDataTable tfoot tr th:nth-child(7)").textContent = totalInput2;
                document.querySelector("#myDataTable tfoot tr th:nth-child(11)").textContent = totalInput3;
                document.querySelector("#myDataTable tfoot tr th:nth-child(12)").textContent = totalInput4;
                document.querySelector("#myDataTable tfoot tr th:nth-child(13)").textContent = totalInput5;
            }

            $(document).on('keyup', '.input1, .input2, .input3', function(e) {
                $id = $(this).attr('inputattr');
                updateTotals();
                updateResult($id);
            });

            $(document).on('keyup', '.input4, .input5', function(e) {
                $id = $(this).attr('inputattr');
                checkAvailability($id);
            });

            $(document).ready(function() {


                $('#myDataTable').on('keypress', 'input[type="text"]:last', function(e) {
                    if (e.which === 13) {
                        e.preventDefault();
                        addNewRow();
                    }
                });

                $('#SelectAllRow').change(function() {
                    const checkboxes = document.querySelectorAll('.deleteRowbyCheckbox');
                    checkboxes.forEach(function(checkbox) {
                        checkbox.checked = document.getElementById('SelectAllRow').checked;
                    });
                });

                $('#deleteSelected').on('click', function() {
                    const selectedRows = $('.deleteRowbyCheckbox:checked');
                    const totalRows = $('.deleteRowbyCheckbox').length;
                    const remainingRows = totalRows - selectedRows.length;


                    if (remainingRows === 0) {
                        selectedRows.each(function() {
                            const row = $(this).closest('tr');
                            row.remove();
                        });

                        addNewRow();
                    } else {
                        selectedRows.each(function() {
                            const row = $(this).closest('tr');
                            row.remove();
                        });
                    }

                    updateTotals();
                });

                $('#group_acc_code').change(function() {
                    var groupAccountCode = $(this).val();

                    if (groupAccountCode === '501009') {
                        $("#fixed_assets_th").show();
                        $("#fixed_assets_td").show();
                        $("#fixed_assets_tft_th").show();

                    } else {
                        $("#fixed_assets_th").hide();
                        $("#fixed_assets_td").hide();
                        $("#fixed_assets_tft_th").hide();
                    }
                });

            });

            $(document).ready(function() {
                $('#myDataTable').DataTable({
                    dom: 'Blfrtip',

                    ordering: false
                });


                document.getElementById('selectAllCheckbox').addEventListener('change', function() {
                    const checkboxes = document.querySelectorAll('.row-checkbox');
                    checkboxes.forEach(function(checkbox) {
                        checkbox.checked = document.getElementById('selectAllCheckbox').checked;
                    });
                });
            });

            $(document).ready(function() {
                $('#comp_code').on('change', function() {
                    $('#project_title').val('');
                    $('#faculty_title').val('');
                    $('#institute_title').val('');
                    $('#group_title').val('');
                    $('#gl_title').val('');
                });

                $('#project_code').on('change', function() {
                    $('#project_title').val('');
                    $('#faculty_title').val('');
                    $('#institute_title').val('');
                });


                $('#searchInput').on('keyup', function() {
                    var selectedItem = $(this).val().trim();
                    if (selectedItem === '') {
                        $('#measurementUnitCode').val('').prop('disabled', true);
                    }

                });
            });

            $(document).ready(function() {
                function updateDisabledInput(selectedOption, inputFieldId) {
                    var selectedText = selectedOption.text().trim();
                    var companyName = selectedText.substring(selectedText.indexOf("(") + 1, selectedText.lastIndexOf(
                        ")")); // Extracting only the company name
                    $(inputFieldId).val(companyName).prop('disabled', true);
                }

                $('#comp_code').change(function() {
                    var selectedOption = $(this).find(':selected');
                    updateDisabledInput(selectedOption, '#company_title');
                });

                $('#project_code').change(function() {
                    var selectedOption = $(this).find(':selected');
                    var selectedText = selectedOption.text().trim().split('-')[0].trim();
                    $('#project_title').val(selectedText).prop('disabled', true);
                });

                $('#faculty_code').change(function() {
                    var selectedOption = $(this).find(':selected');
                    var selectedText = selectedOption.text().trim().split('-')[0].trim();
                    $('#faculty_title').val(selectedText).prop('disabled', true);
                });

                $('#i_code').change(function() {
                    var selectedOption = $(this).find(':selected');
                    var selectedText = selectedOption.text().trim().split('-')[0].trim();
                    $('#institute_title').val(selectedText).prop('disabled', true);
                });

                $('#group_acc_code').change(function() {
                    var selectedOption = $(this).find(':selected');
                    var groupTitle = selectedOption.text().trim().split('-')[0].trim();

                    $('#group_title').val(groupTitle).prop('disabled', true);
                });

                $('#gl_acc_code').change(function() {
                    var selectedOption = $(this).find(':selected');
                    var groupTitle = selectedOption.text().trim().split('-')[0].trim();

                    $('#gl_title').val(groupTitle).prop('disabled', true);
                });

            });

            $(document).ready(function() {

                $('#comp_code').change(function() {

                    $.ajaxSetup({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                    });

                    var companyAccId = $(this).val();

                    $.ajax({
                        url: "{{ url('/acc/company/name') }}",
                        method: "POST",
                        data: {
                            'companyAccId': companyAccId
                        },
                        success: function(data) {
                            // Populate select inputs with received data
                            $("#project_code").html(data.oUnit);
                            $("#faculty_code").html(data.faculty);
                            $("#i_code").html(data.institute);
                            $("#group_acc_code").html(data.groupAccounts);
                            $("#gl_acc_code").html(data.glAccounts);
                            $(".dept_listing").html(deptData.dept);
                        }
                    });

                });

                $('#project_code').change(function() {

                    $.ajaxSetup({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                    });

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

                    $.ajaxSetup({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                    });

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

                $('#comp_code').change(function() {

                    $.ajaxSetup({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                    });
                    var companyCode = $(this).val();

                    $.ajax({
                        url: "{{ url('/letter/indent/group-acc/by-company') }}",
                        method: "POST",
                        data: {
                            'company_code': companyCode
                        },
                        success: function(data) {
                            $("#group_acc_code").html(data.groupAccounts);
                        }
                    });
                });


                $('#group_acc_code').change(function() {
                    var groupAccountCode = $(this).val();
                    var selectedGroupAccountCodes = ['301001', '501025'];
                    var companyCode = $('#comp_code').val();

                    if (selectedGroupAccountCodes.includes(groupAccountCode)) {

                        $("#gl_hadig, #gl_acc_container, #gl_title_container").removeClass('d-none');

                        $("#gl_acc_code").select2({});

                        $.ajax({
                            url: "{{ route('letter-ofIndent-getDetailExpenseAccounts') }}",
                            method: "POST",
                            data: {
                                '_token': '{{ csrf_token() }}',
                                'company_code': companyCode,
                                'group_account_code': groupAccountCode
                            },
                            success: function(data) {
                                $("#gl_acc_code").html(data.glAccounts);
                            }
                        });
                    } else {
                        $("#gl_hadig, #gl_acc_container, #gl_title_container").addClass('d-none');

                        // $("#gl_acc_code").select2('destroy');
                        $("#gl_acc_code").html('<option value="">--------- Select ---------</option>').trigger(
                            'change');
                    }
                });

            });

            $(document).ready(function() {

                $('#i_code').change(function() {
                    var selectedOption = $(this).find(':selected');
                    var instituteCode = selectedOption.val();

                    $('#institute_title').val(selectedOption.text().trim().split('-')[0].trim()).prop(
                        'disabled', true);

                    $.ajax({
                        url: "{{ url('/letter/indent/getfacultybyinstitute') }}",
                        method: "POST",
                        data: {
                            _token: '{{ csrf_token() }}',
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
