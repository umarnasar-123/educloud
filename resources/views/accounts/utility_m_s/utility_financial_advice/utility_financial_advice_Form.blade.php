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
            top: 2px;
            right: 4px;
            color: #333F4F;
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

        .button:hover {
            background: #fff;
            color: #03a9f3;
            border: 2px solid #03a9f3;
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

        .table thead tr th {
            font-size: 12px;
        }

        tbody tr td {
            font-size: 12px;
        }

        tfoot th {
            font-size: 12px;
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

        .white-box {
            border: 2px solid #fff;
            border-radius: 10px;
        }

        tbody tr td {
            padding: 5px 5px !important;
            vertical-align: middle !important;
        }

        .calendar-table th {
            color: #fff;
        }
    </style>


    {{-- <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Letter Of Indent</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item active">Utility Financial Advice</li>
                </ol>
            </div>
        </div>
    </div> --}}

    {{-- <div class="row row mt-lg-n5">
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
    </div> --}}

    <div class="card mt-lg-n5">
        <div class="card-body">
            {{-- <div class="p-3">
                <h2 class="text-center title" style="font-weight: 700;">UTILITY MANAGEMENT SYSTEM</h2>
                <h3 class="text-center title font-weight-bold">Utility Financial Advice</h3>
            </div> --}}

            <div>
                <div class="form-head mb-2 text-center">
                    <div class="white-box p-1">
                        <h4>Utility Management System</h4>
                        <h4>Hamdard University</h4>
                        <h4>@yield('title')</h4>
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

            {{-- container --}}

            <div class="">

                <div class="nav nav-tabs" id="nav-tab" role="tablist"
                    style="gap: 3px; display: grid !important; grid-template-columns: 1fr 1fr 1fr 1fr 1fr 1fr 1fr !important;  border-block-start: 2px solid #343a40; padding-top: 10px; padding-bottom: 2%;">
                    {{-- <button class="nav-item nav-link active button" id="nav-home-tab" data-toggle="tab" href="#nav-home"
                        role="tab" aria-controls="nav-home" aria-selected="true">Create New</button>
                    <button class="nav-item nav-link button" id=" nav-veiw-tab" data-toggle="tab" href="#nav-veiw"
                        role="tab" aria-controls="nav-veiw" aria-selected="true">Save as Draft</button>
                    <button id="saved_as" class="button nav-link button">Save as Draft</button> --}}

                    {{-- <button class="button nav-link button">View</button>
                    <button class="button nav-link button">Edit</button>
                    <button class="button nav-link button">Delete</button>
                    <button class="button nav-link button">Print</button>
                    <button class="button nav-link button">Prepaid By</button>
                    <button class="button nav-link button">Verified By</button> --}}
                    <button id="submit_form" class="button nav-link button">Submit</button>
                </div>

                <form id="utility_financial_advice" action="{{ route('UtilityFinancialAdvice.submit') }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf

                    <div id="fileModal" class="modal">
                        <div class="modal-content">
                            <span class="close" onclick="closeModal()">&times;</span>
                            <div id="fileViewer"></div>
                        </div>
                    </div>

                    <input type="hidden" name="saved_as" id="saved_as" value=''>
                    <input type="hidden" name="total_amount" id="total_amount" value='0'>

                    <div class="container mb-3 justify-content-center border pt-0 py-2 rounded row-with-shadow"
                        style="border-inline: 9px solid #16365c !important; } ">
                        <div class="row justify-content-center align-items-center g-2">

                            {{-- <div class="col-md-4">
                                <div class= "form-group">

                                    <label class="mb-0 font-weight-bold">UFA No.</label>

                                    <div class="input-group mb-0 form-input">
                                        <input type="text" class="form-control custom-placeholder" placeholder="UFA No"
                                            name="ufa_no" readonly id="form-input"
                                            style="border: 2px solid #c1c1c1;height: 32px !important;">
                                    </div>
                                </div>
                            </div> --}}

                            <div class="col-md-4">
                                <div class= "form-group">
                                    <label class="mb-0 font-weight-bold">Billing Month :</label>

                                    <div class="input-group mb-0 form-input">
                                        <input type="month" name="billing_month" id="billing_month"
                                            placeholder="Billing Month" class="form-control"
                                            style="height: 32px !important;">
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class= "form-group">
                                    <label class="mb-0 font-weight-bold">Posting Date :</label>

                                    <div class="input-group mb-0 form-input">
                                        <input type="text" name="posting_date" id="posting_date" placeholder="Date"
                                            class="form-control posting_date" style="height: 32px !important;">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Company Code Row -->
                    <div class="row mb-2 align-items-center border py-2 rounded row-with-shadow"
                        style="border-block: 9px solid #16365c !important;">

                        <div class="col-md-2">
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

                        <div class="col-md-7">
                            <input type="text" style="text-align: center;" placeholder="Company Title" id="company_title"
                                class="form-control" disabled>
                        </div>

                        <div class="col-sm-2">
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

                        <div class="col-md-7">
                            <input type="text" style="text-align: center;" placeholder="Project Title" id="project_title"
                                class="form-control" readonly disabled>
                        </div>

                        <div class="col-sm-2">
                            <h6 class="mb-0 font-weight-bold">Faculty</h6>
                        </div>

                        <div class="col-sm-3">
                            <select name="assign_faculty" id="check_assign_faculty"
                                class="form-control form_wrapper select2" required>
                                <option value="" disabled selected>Select</option>
                                @foreach ($faculties as $item)
                                    <option value="{{ $item->faculty_code }}">
                                        {{ $item->faculty_code . ' (' . $item->faculty_name . ')' }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-7">
                            <input type="text" style="text-align: center;" placeholder="Faculty Title"
                                id="faculty_title" class="form-control" readonly disabled>
                        </div>

                        <div class="col-sm-2">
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

                        <div class="col-md-7">
                            <input type="text" style="text-align: center;" placeholder="Institute Title"
                                id="institute_title" class="form-control" readonly disabled>
                        </div>

                        <div class="col-sm-2">
                            <h6 class="mb-0 font-weight-bold">Utility Type</h6>
                        </div>

                        <div class="col-sm-3">
                            <select name="assign_utility_type" id="check_assign_utility_type"
                                class="form-control assign_utility_type form_wrapper select2" required>
                                <option value="" disabled selected>Select</option>
                                @foreach ($utility_types as $item)
                                    <option value="{{ $item->utility_type_code }}">
                                        {{ $item->utility_type_code . ' (' . $item->utility_type_name . ')' }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-7">
                            <input type="text" style="text-align: center;" placeholder="Utility Title"
                                id="utility_title" class="form-control" readonly disabled>
                        </div>

                        <div class="col-md-2">
                            <h6 class="mb-0 font-weight-bold">Descriptions</h6>
                        </div>

                        <div class="col-md-10">
                            <div class="input-group mb-1">
                                <input type="text" class="form-control" placeholder="Enter Descriptions" required
                                    name="descriptions" id="check_descriptions">
                            </div>
                            @if ($errors->first('descriptions'))
                                <div class="text-danger">
                                    {{ $errors->first('descriptions') }}
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="table-responsive m-t-40">
                        <table id="myDataTable"
                            class="appendrowtable display nowrap table table-hover table-responsive table-striped table-bordered"
                            style="width:100%">

                            <thead style=" color: white; background: #16365c;">
                                <tr>
                                    <th style="text-align:center;"> <input type="checkbox" id="SelectAllRow"></th>
                                    <th id="department">Department / Cost Center</th>
                                    <th>Consumer No.</th>
                                    <th>Measurement Of Unit</th>
                                    <th>Total Qty</th>
                                    <th>Per Unit Price</th>
                                    <th>Total Unit Amount</th>
                                    <th>Other Charges</th>
                                    <th>Advance Income Tax</th>
                                    <th>Total Bill Amount</th>
                                    <th>Upload Utility Bill</th>
                                    <th>View Bill / Invoice</th>
                                </tr>
                            </thead>

                            <tbody>
                                <tr>
                                    <td style="text-align:center;padding: 18px;">
                                        <input type="checkbox" class="deleteRowbyCheckbox">
                                    </td>

                                    <td align="center">
                                        <select class="form-select custom-select select2" row_index="0"
                                            style="text-align:center; width:100%;" id="check_assign_department"
                                            name="department_id[0]">
                                            <option style="width: 200px" value="">Select</option>
                                            {{-- @foreach ($departments as $item)
                                                <option value="{{ $item->department_code }}">
                                                    {{ $item->department_name }}
                                                </option>
                                            @endforeach --}}
                                        </select>
                                    </td>

                                    <td align="center">
                                        {{-- <input type="text" name="consumer_no[]" class="expened-text" row_index="0"
                                            required> --}}
                                        <select class="form-select custom-select select2 assign_consumers_no"
                                            row_index="0" style="text-align:center; width:100%;"
                                            id="check_assign_consumers_no" name="consumer_no[]">
                                            <option style="width: 200px" value="">Select</option>

                                        </select>
                                    </td>

                                    <td align="center">
                                        <select class="form-select custom-select select2" style="text-align:center;"
                                            row_index="0" name="measurement_unit[]">
                                            <option value="">Select</option>
                                            @foreach ($measurements as $item)
                                                <option value="{{ $item->measurement_of_unit_code }}">
                                                    {{ $item->measurement_of_unit }}
                                                </option>
                                            @endforeach
                                        </select>
                                        </select>
                                    </td>

                                    <td align="center">
                                        <div class="quantity">
                                            <button class="minus minus0" type="button" aria-label="Decrease"
                                                row_index="0" name="minus[]">-</button>
                                            <input style="font-size: 12px" type="number" minlength="0"
                                                class="input-box total_calc input1 qty0 qty" value="0"
                                                row_index="0" name="total_qty[]" inputattr="0" min="1"
                                                max="1000" onchange="getTotalUnit(this,0)">
                                            <button class="plus plus0" type="button" aria-label="Increase"
                                                row_index="0" name="plus[]">+</button>
                                        </div>
                                    </td>

                                    <td align="center">
                                        <input type="number" name="price_per_unit[]" row_index="0"
                                            class="expened-text total_calc price_per_unit price_per_unit0"
                                            onchange="getTotalUnit(this,0)" required>
                                    </td>

                                    <td align="center">
                                        <input type="number" name="total_unit_amount[]" row_index="0" readonly
                                            class="expened-text total_calc total_unit_amount total_unit_amount0">
                                    </td>

                                    <td align="center">
                                        <input type="number" name="other_charges[]" row_index="0"
                                            class="expened-text total_calc other_charges other_charges0"
                                            onchange="getTotalBill(this,0)" required>
                                    </td>

                                    <td align="center">
                                        <input type="number" name="adv_income_tax[]" row_index="0"
                                            class="expened-text total_calc adv_income_tax adv_income_tax0 adv_income_tax_1"
                                            onkeydown="checkEnter(event)" onchange="getTotalBill(this,0)" row_index="0">
                                    </td>

                                    <td align="center">
                                        <input type="number" name="total_bill_amount[]" row_index="0" readonly
                                            class="expened-text total_calc total_bill_amount total_bill_amount0">
                                    </td>

                                    <td class="d-flex" align="center">
                                        <input type="file" class="file" id="file0" name="upload_bill[]"
                                            accept=" .pdf" row_index="0" onchange="handleFileSelect(0)">
                                    </td>

                                    <td align="center">
                                        <a style="font-size: 10px" href="#" class="button"
                                            onclick="viewBill(0)">View Bill</a>
                                    </td>
                                </tr>
                            </tbody>

                            <tfoot style=" color: white; background: #16365c;">
                                <tr>
                                    <th>Total</th>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    <th id="TotalQuantity"></th>
                                    <th id="totalPriceUnit"></th>
                                    <th id="totalUnitAmount"></th>
                                    <th id="totalOtherCharges"></th>
                                    <th id="totalAdvIncomeTax"></th>
                                    <th id="totalBillAmount"></th>
                                    <th></th>
                                    <th></th>
                                </tr>
                            </tfoot>
                        </table>

                        <button type="button" id="addSelected" class="btn btn-skype">
                            <svg width="16px" height="16px" viewBox="0 0 24 24" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M12 4a1 1 0 0 1 1 1v6h6a1 1 0 1 1 0 2h-6v6a1 1 0 1 1-2 0v-6H5a1 1 0 1 1 0-2h6V5a1 1 0 0 1 1-1z"
                                    fill="#ffffff" />
                            </svg>Add
                        </button>

                        <button type="button" id="deleteSelected" class="btn btn-danger">
                            <svg xmlns="http://www.w3.org/2000/svg" style="margin-right: 3px;" width="16"
                                height="16" fill="currentColor" class="bi bi-trash" viewBox="0 0 16 16">
                                <path
                                    d=" M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5Zm2.5                                                                                                                                                                                                       0v6a.5.5 0 0 0 1 0V6Z" />
                                <path
                                    d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1v1ZM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4H4.118ZM2.5 3h11V2h-11v1Z" />
                            </svg>Delete
                        </button>

                    </div>
                </form>
            </div>
        </div>

        <script>
            var items = @json($items);

            let selectedFile = [];

            function updateItemsCode(selected) {
                var selectedValue = selected.value;
                var rowIndex = selected.name.match(/\d+/)[0];
                selected_item = $(`[name="items[${rowIndex}][title_of_item]"]`).val()
                console.log(selected_item, "item")
                var filtered_item_code = items.filter(function(item) {
                    return item.item === selected_item;
                });
                console.log(filtered_item_code)
                $(`[name="items[${rowIndex}][items_code]"]`).val(filtered_item_code[0].item_code)
                $(`[name="items[${rowIndex}][measurement_of_unit]"]`).val(filtered_item_code[0].measurement_of_unit)
            }

            function getTotalUnit(selected, rowIndex) {
                var selectedValue = selected.value;
                var rowIndex = rowIndex;
                // alert(rowIndex)
                qty = $('.qty' + rowIndex).val()
                // alert(qty)
                unit = $('.price_per_unit' + rowIndex).val()
                // alert(budget)
                if (qty && unit) {
                    total = parseInt(qty) * parseInt(unit)

                    $('.total_unit_amount' + rowIndex).val(total)
                    calculateTotalUnit(rowIndex)
                }
            }

            function calculateTotalUnit(rowIndex) {
                var totalUnit = 0;

                // Iterate through each row in the table body
                $('#myDataTable tbody tr').each(function() {
                    // Get the quantity and per quantity budget values for the current row
                    // var quantity = parseFloat($(this).find('input[name^="items["][name$="[total_qty]"]').val()) || 0;
                    // var Unit = parseFloat($(this).find('input[name^="items["][name$="[total_unit_amount]"]')
                    //     .val()) || 0;
                    var Unit = parseFloat($(this).find('.total_unit_amount' + rowIndex).val()) || 0;

                    // Calculate the row's total budget and add it to the overall total
                    var rowTotal = Unit;
                    totalUnit += rowTotal;
                });

                console.log(totalUnit, "total");
                // Update the total budget in the table footer
                // $('#totalInput1').text(totalUnit.toFixed(2));
                // $('#totalUnitAmount').html(totalUnit.toFixed(2));
                $('.total_unit_amount' + rowIndex).val(totalUnit.toFixed(2))
            }

            // Trigger the event when the input with the specified class changes
            $('.total_unit_amount').on('input', function() {
                // Initialize the total sum to 0
                var totalSum = 0;

                // Iterate through each input with the class 'total_unit_amount'
                $('.total_unit_amount').each(function() {
                    // Extract the numeric value and add it to the totalSum
                    var value = parseFloat($(this).val()) || 0;
                    totalSum += value;
                });

                // Display or use the totalSum as needed
                console.log('Total Sum:', totalSum);
                $('#totalUnitAmount').html(totalSum.toFixed(2));
            });


            // Total Bill Amount
            function getTotalBill(selected, rowIndex) {
                var selectedValue = selected.value;
                var rowIndex = rowIndex;
                // alert(rowIndex)
                unit_amount = $('.total_unit_amount' + rowIndex).val()
                other = $('.other_charges' + rowIndex).val()
                // alert(qty)
                adv = $('.adv_income_tax' + rowIndex).val()
                // alert(budget)
                if (other && adv) {
                    total = parseInt(other) + parseInt(adv) + parseInt(unit_amount)

                    $('.total_bill_amount' + rowIndex).val(total)
                    calculateTotalBill(rowIndex)
                }
            }

            function calculateTotalBill(rowIndex) {
                var totalUnit = 0;

                // Iterate through each row in the table body
                $('#myDataTable tbody tr').each(function() {
                    // Get the quantity and per quantity budget values for the current row
                    // var quantity = parseFloat($(this).find('input[name^="items["][name$="[total_qty]"]').val()) || 0;
                    // var Unit = parseFloat($(this).find('input[name^="items["][name$="[total_unit_amount]"]')
                    //     .val()) || 0;
                    var Unit = parseFloat($(this).find('.total_bill_amount' + rowIndex).val()) || 0;

                    // Calculate the row's total budget and add it to the overall total
                    var rowTotal = Unit;
                    totalUnit += rowTotal;
                });

                console.log(totalUnit, "total");
                // Update the total budget in the table footer
                // $('#totalInput1').text(totalUnit.toFixed(2));
                // $('#totalBillAmount').html(totalUnit.toFixed(2));
                $('.total_bill_amount' + rowIndex).val(totalUnit.toFixed(2))
            }

            function handleFileSelect(rowIndex) {
                // alert(1)
                const fileInput = document.getElementById(`file${rowIndex}`);
                selectedFile[rowIndex] = fileInput.files[0];
            }

            function viewBill(rowIndex) {
                console.log(selectedFile[rowIndex], 'check')
                if (selectedFile[rowIndex]) {
                    const fileModal = document.getElementById('fileModal');
                    const fileViewer = document.getElementById('fileViewer');

                    if (selectedFile[rowIndex].type.startsWith('image/')) {
                        // Display image in modal
                        fileViewer.innerHTML =
                            `<img src="${URL.createObjectURL(selectedFile[rowIndex])}" alt="Image">`;
                    } else if (selectedFile[rowIndex].type === 'application/pdf') {
                        // Open PDF in new tab
                        window.open(URL.createObjectURL(selectedFile[rowIndex]), '_blank');
                        return; // Exit function for PDF files
                    } else {
                        alert('File type not supported. Please select a JPG, JPEG, or PDF file.');
                        return; // Exit function for unsupported file types
                    }

                    fileModal.style.display = 'block';
                } else {
                    alert('Please upload a file first.');
                }
            }

            function closeModal() {
                const fileModal = document.getElementById('fileModal');
                fileModal.style.display = 'none';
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
        <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11">
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script src="http://localhost:8080/public/assets/node_modules/bootstrap-daterangepicker/daterangepicker.js"></script>

        <script>
            $(document).ready(function() {

                var companies = @json($companies);
                var projects = @json($projects);
                var institutes = @json($institutes);
                var utility_types = @json($utility_types);
                var departments = @json($departments);
                var measurements = @json($measurements);
                var items = @json($items);
                var consumers = @json($consumers);

                //minus
                $(document).on('click', '.minus', function() {
                    var rowid = $(this).attr('row_index');
                    // var inputId = button.attr('name').match(/\[(.*?)\]/)[1];
                    var $input = $('.qty' + rowid);

                    var $value = parseInt($input.val());

                    if ($value > 0) {
                        $value = $value - 1;
                        $input.val($value);
                    }
                });

                //Total Quantity Plus
                $(document).on('click', '.plus', function() {
                    var rowid = $(this).attr('row_index');
                    var $input = $('.qty' + rowid);

                    var $value = parseInt($input.val());
                    $value = $value + 1;
                    $input.val($value);
                });

                //Submit Form
                $('#submit_form').click(function() {
                    console.log('you click submit');
                    $('#saved_as').val('active');
                    $('#utility_financial_advice').submit();
                })

                //Date Modified Budget Year
                var currentYear = new Date().getFullYear(); // 2024
                var previousYear = currentYear - 1; // 2023
                var secondpreviousYear = currentYear - 2; // 2022

                var year = previousYear + '-' + currentYear.toString().slice(-2);
                $('#budget_year').val(year);
                var last_year = secondpreviousYear + '-' + previousYear.toString().slice(-2);
                $('#last_budget_year').val(last_year);

                var todayDate = new Date().toISOString().split('T')[0];

                // Set the date input value to today's date
                $('input[name="date"]').val(todayDate);
                var rowIndex = 0;

                //Delete Row Of Table
                $('#deleteSelected').on('click', function() {

                    var checkedCheckboxes = $('#myDataTable tbody .deleteRowbyCheckbox:checked');
                    var totalRows = $('#myDataTable tbody tr').length;

                    if (totalRows > 1) {
                        checkedCheckboxes.each(function() {
                            $(this).closest('tr').remove();
                        });
                    } else {
                        // Show a message or handle the case when there's only one row
                        alert("Cannot delete the last row.");
                    }
                });

                // Function to add a new row to the table
                function addNewRow() {
                    rowIndex++;
                    var newRow = '<tr>';

                    // Step 1: Checkbox
                    newRow += `
                    <td style="text-align:center;padding: 18px;">
                        <input type="checkbox" class="deleteRowbyCheckbox">
                    </td>`;

                    // Step 1: Department No.
                    newRow += `
                    <td align="center">
                        <select class="form-select custom-select select2" row_index="${rowIndex}"
                            style="text-align:center;" name="department_id[${rowIndex}]">
                            <option value="">Select</option>'

                        </select>
                    </td>`;

                    // Step 2: Consumer No.
                    newRow += `
                    <td align="center"  id="list_items_code">
                        <select class="form-select custom-select select2 assign_consumers_no" row_index="${rowIndex}" style="text-align:center; width:100%;" name="consumer_no[]">
                            <option style="width: 200px" value="">Select</option>

                        </select>
                    </td>`;

                    // Step 3: Measurement Of Unit
                    newRow += `
                    <td align="center">
                        <select class="form-select custom-select select2 dept_listing" row_index="${rowIndex}"
                            style="text-align:center;" name="measurement_unit[]">
                            <option value="">Select</option>'
                            @foreach ($measurements as $item)
                                <option value="{{ $item->measurement_of_unit_code }}">
                                    {{ $item->measurement_of_unit_code . ' (' . $item->measurement_of_unit . ')' }}
                                </option>
                            @endforeach
                        </select>
                    </td>`;

                    // Step 4: Total Quantity
                    newRow += `
                    <td align="center">
                        <div class="quantity">
                            <button class="minus minus${rowIndex}" type="button" aria-label="Decrease" row_index="${rowIndex}"
                            name="minus[]">&minus;</button>

                            <input style="font-size: 12px" type="number" minlength="0" class="input-box total_calc input1 qty${rowIndex} qty" row_index="${rowIndex}" value="0"
                                name="total_qty[]" inputattr="0" min="1" max="1000" onchange="getTotalUnit(this)">

                            <button class="plus plus${rowIndex}" type="button" aria-label="Increase" row_index="${rowIndex}"
                            name="plus[]">&plus;</button>
                        </div>
                    </td>`;

                    // Step 5: Price Per Unit
                    newRow += `
                    <td align="center">
                        <input type="number" name="price_per_unit[]" row_index="${rowIndex}" class="expened-text total_calc price_per_unit price_per_unit${rowIndex}" onchange="getTotalUnit(this,${rowIndex})" required>
                    </td>`;

                    // Step 6: Total Unit Amount
                    newRow += `
                    <td align="center">
                        <input type="number" name="total_unit_amount[]" row_index="${rowIndex}" class="expened-text total_calc total_unit_amount total_unit_amount${rowIndex}" readonly>
                    </td>`;

                    // Step 7: Other Charges
                    newRow += `
                    <td align="center">
                        <input type="number" name="other_charges[]" row_index="${rowIndex}" class="expened-text total_calc other_charges other_charges${rowIndex}" onchange="getTotalBill(this,${rowIndex})" required>
                    </td>`;

                    // Step 8: Advance Income Tax
                    newRow += `
                    <td align="center">
                        <input type="number" name="adv_income_tax[]" row_index="${rowIndex}" class="expened-text total_calc adv_income_tax adv_income_tax${rowIndex} adv_income_tax_1" onkeydown="checkEnter(event)" onchange="getTotalBill(this,${rowIndex})" required>
                    </td>`;

                    // Step 9: Total Bill Amount
                    newRow += `
                    <td align="center">
                        <input type="number" name="total_bill_amount[]" row_index="${rowIndex}" class="expened-text total_calc total_bill_amount total_bill_amount${rowIndex}" readonly required>
                    </td>`;

                    // Step 10: Upload Bill
                    newRow += `
                    <td align="center">
                        <input type="file" id="file${rowIndex}" name="upload_bill[]" row_index="${rowIndex}" accept=" .pdf" row_index="0" onchange="handleFileSelect(${rowIndex})">
                    </td>`;

                    // Step 11: View Bill
                    newRow += `
                    <td align="center">
                        <a style="font-size: 10px" href="#" class="button" onclick="viewBill(${rowIndex})">View Bill</a>
                    </td>`;

                    // Close the <tr> tag
                    newRow += '</tr>';

                    $('#myDataTable tbody').append(newRow);

                    // Recalculate total budget after adding a new row
                    $('.select2').select2();
                    console.log($('.select2').select2())
                }

                window.onload = function() {
                    addNewRow();
                    addNewRow();
                    addNewRow();
                    addNewRow();
                }

                function totalCalculation() {

                    $('.qty').each(function() {

                        // Initialize the total sum to 0
                        var totalSum = 0;

                        // Iterate through each input with the class 'total_unit_amount'
                        $('.qty').each(function() {
                            // Extract the numeric value and add it to the totalSum
                            var value = parseFloat($(this).val()) || 0;
                            totalSum += value;
                        });

                        // Display or use the totalSum as needed
                        console.log('Total Price Per Unit Sum:', totalSum);
                        $('#TotalQuantity').html(totalSum.toFixed(2));
                    });

                    $('.price_per_unit').each(function() {

                        // Initialize the total sum to 0
                        var totalSum = 0;

                        // Iterate through each input with the class 'total_unit_amount'
                        $('.price_per_unit').each(function() {
                            // Extract the numeric value and add it to the totalSum
                            var value = parseFloat($(this).val()) || 0;
                            totalSum += value;
                        });

                        // Display or use the totalSum as needed
                        console.log('Total Price Per Unit Sum:', totalSum);
                        $('#totalPriceUnit').html(totalSum.toFixed(2));
                    });


                    // Loop through each element with the class 'amount'
                    $('.total_unit_amount').each(function() {

                        // Initialize the total sum to 0
                        var totalSum = 0;

                        // Iterate through each input with the class 'total_unit_amount'
                        $('.total_unit_amount').each(function() {
                            // Extract the numeric value and add it to the totalSum
                            var value = parseFloat($(this).val()) || 0;
                            totalSum += value;
                        });

                        // Display or use the totalSum as needed
                        console.log('Total Unit Amount Sum:', totalSum);
                        $('#totalUnitAmount').html(totalSum.toFixed(2));
                    });

                    // Loop through each element with the class 'amount'
                    $('.other_charges').each(function() {

                        // Initialize the total sum to 0
                        var totalSum = 0;

                        // Iterate through each input with the class 'total_unit_amount'
                        $('.other_charges').each(function() {
                            // Extract the numeric value and add it to the totalSum
                            var value = parseFloat($(this).val()) || 0;
                            totalSum += value;
                        });

                        // Display or use the totalSum as needed
                        console.log('Total Other Charges Sum:', totalSum);
                        $('#totalOtherCharges').html(totalSum.toFixed(2));
                    });

                    // Loop through each element with the class 'amount'
                    $('.adv_income_tax').each(function() {

                        // Initialize the total sum to 0
                        var totalSum = 0;

                        // Iterate through each input with the class 'total_unit_amount'
                        $('.adv_income_tax').each(function() {
                            // Extract the numeric value and add it to the totalSum
                            var value = parseFloat($(this).val()) || 0;
                            totalSum += value;
                        });

                        // Display or use the totalSum as needed
                        console.log('Total Adv Income Tax Sum:', totalSum);
                        $('#totalAdvIncomeTax').html(totalSum.toFixed(2));
                    });

                    // Loop through each element with the class 'amount'
                    $('.total_bill_amount').each(function() {

                        // Initialize the total sum to 0
                        var totalSum = 0;

                        // Iterate through each input with the class 'total_unit_amount'
                        $('.total_bill_amount').each(function() {
                            // Extract the numeric value and add it to the totalSum
                            var value = parseFloat($(this).val()) || 0;
                            totalSum += value;
                        });

                        // Display or use the totalSum as needed
                        console.log('Total Bill Amount Sum:', totalSum);
                        $('#totalBillAmount').html(totalSum.toFixed(2));
                    });
                }

                $(document).on('change', '.total_calc', function() {
                    totalCalculation();
                });

                $('#addSelected').on('click', function() {
                    addNewRow();
                });

                // Event handler for item specification input change
                $(document).on('keydown', '.adv_income_tax_1', function() {
                    //Shariq
                    if (event.keyCode === 13) {
                        // Check if the changed input is the last one
                        if ($('#check_assign_company').val() && $('#check_assign_project').val()) {
                            if ($(this).closest('tr').is(':last-child')) {
                                // Add a new row if the changed input is in the last row
                                addNewRow();
                            }
                        } else {
                            alert('select Company & Project otherwise the row will not expand')
                        }
                    }
                });

                $(document).on('change', '.total_unit_amount', function() {
                    calculateTotalUnit();
                });

                // $(document).on('change', 'input[name^="items["][name$="[total_bill_amount]"]', function() {
                //     calculateTotalBill();
                // });

                // Event handler for deleteSelected button
                $('#deleteSelected').click(function() {
                    // ... your logic to delete selected rows goes here ...
                    // Recalculate total budget after deleting rows
                    calculateTotalUnit();
                });

                // Initialize DataTable
                var dataTable = $('#myDataTable').DataTable({
                    dom: 'r',
                    ordering: false, // Disable sorting if needed
                });

                var dataTable = $('#myDataTable_last').DataTable({
                    dom: 'r',
                    ordering: false, // Disable sorting if needed
                });

                //From Company to get Project/Institute

                $('#check_assign_project').prop('disabled', true);
                $('#project_title').prop('disabled', true);

                $('#check_assign_institute').prop('disabled', true);
                $('#institute_title').prop('disabled', true);

                $('#check_assign_utility_type').prop('disabled', true);
                $('#utility_title').prop('disabled', true);

                $('#check_assign_faculty').prop('disabled', true);
                $('#faculty_title').prop('disabled', true);

                // For Company
                $('#check_assign_company').change(function() {
                    var selectedCompanyCode = $(this).val();

                    const foundCompany = companies.find(item => item.company_code === selectedCompanyCode)
                    const compname = foundCompany ? foundCompany.company_name : null;
                    console.log(compname)

                    $('#company_title').val(compname)

                    if (selectedCompanyCode) {
                        $('#check_assign_institute').prop('disabled', false);

                        $('#check_assign_institute').empty();

                        var filteredinstitute = institutes.filter(function(institute) {
                            return institute.company_code === selectedCompanyCode;
                        });

                        if (filteredinstitute.length > 0) {
                            $('#check_assign_institute').append(
                                '<option value="" disabled selected>Select</option>');
                            $('#check_assign_institute').append('<option value="" selected>Select</option>');

                            $.each(filteredinstitute, function(index, institute) {
                                $('#check_assign_institute').append('<option value="' + institute
                                    .institute_code + '">' +
                                    institute.institute_code +
                                    '</option>');
                            });

                            $('#institute_title').prop('disabled', false);
                        } else {

                            $('#check_assign_institute').append(
                                '<option value="" disabled selected>No data found</option>');
                            $('#institute_title').prop('disabled', true);
                        }
                    } else {
                        $('#check_assign_institute').prop('disabled', true);
                        $('#institute_title').prop('disabled', true);
                    }
                })

                //For Institute
                // $('#check_assign_institute').change(function() {
                //     var selectedinstituteCode = $(this).val();
                //     const foundinstitute = institutes.find(item => item.institute_code ===
                //         selectedinstituteCode)
                //     const institutename = foundinstitute ? foundinstitute.institute_name : '';
                //     var selectedUtilityCode = $('#check_assign_company').val();

                //     $('#institute_title').val(institutename)

                //     if (selectedinstituteCode) {

                //         $('#check_assign_project').prop('disabled', false);

                //         $('#check_assign_project').empty();

                //         $('#check_assign_utility_type').prop('disabled', false);

                //         $('#check_assign_utility_type').empty();

                //         $('#check_assign_faculty').prop('disabled', false);

                //         $('#check_assign_faculty').empty();

                //         var filteredutility_types = utility_types.filter(function(utility_types) {
                //             return utility_types.assign_company === selectedUtilityCode;
                //         });

                //         if (filteredutility_types.length > 0) {

                //             $('#check_assign_utility_type').append('<option value="" disabled>Select</option>');
                //             $('#check_assign_utility_type').prop('selectedIndex', 0);

                //             $.each(filteredutility_types, function(index, utility_types) {
                //                 $('#check_assign_utility_type').append('<option value="' + utility_types
                //                     .utility_type_code + '">' +
                //                     utility_types.utility_type_name +
                //                     '</option>');
                //                 // if (index == 0) {
                //                 //     $('#utility_title').val(filteredutility_types[0].utility_type_name)
                //                 // }
                //             });

                //             $('#utility_title').prop('disabled', false);

                //             $('#check_assign_utility_type').change(function() {
                //                 $('#utility_title').val($('#check_assign_utility_type option:selected')
                //                     .text());
                //             });
                //         }

                //         var filteredprojects = institutes.filter(function(projects) {
                //             return projects.institute_code === selectedinstituteCode;
                //         });

                //         console.log(filteredprojects[0].project_code);

                //         if (filteredprojects.length > 0) {
                //             $('#check_assign_project').append('<option value="" disabled>Select</option>');

                //             $.each(filteredprojects, function(index, projects) {
                //                 $('#check_assign_project').append('<option value="' + projects
                //                     .project_code + '" ' + (index === 0 ? 'selected' : '') + '>' +
                //                     projects.project_code +
                //                     '</option>');
                //                 if (index == 0) {
                //                     $('#project_title').val(filteredprojects[0].project_name)
                //                 }
                //             });

                //             $('#project_title').prop('disabled', false);

                //         } else {
                //             $('#check_assign_project').append(
                //                 '<option value="" disabled selected>No data found</option>');
                //             $('#project_title').prop('disabled', true);
                //         }
                //     }
                // });


                $('#check_assign_institute').change(function() {
                    var selectedinstituteCode = $(this).val();
                    const foundinstitute = institutes.find(item => item.institute_code ===
                        selectedinstituteCode)
                    const institutename = foundinstitute ? foundinstitute.institute_name : '';
                    var selectedUtilityCode = $('#check_assign_company').val();

                    $('#institute_title').val(institutename)

                    if (selectedinstituteCode) {
                        $('#check_assign_faculty').prop('disabled', false);

                        $('#check_assign_faculty').empty();

                        var filteredfaculties = institutes.filter(function(faculties) {
                            return faculties.institute_code === selectedinstituteCode;
                        });

                        $('#check_assign_project').prop('disabled', false);

                        $('#check_assign_project').empty();

                        var filteredprojects = institutes.filter(function(projects) {
                            return projects.institute_code === selectedinstituteCode;
                        });

                        $('#check_assign_utility_type').prop('disabled', false);

                        $('#check_assign_utility_type').empty();

                        var filteredutility_types = utility_types.filter(function(utility_types) {
                            return utility_types.assign_company === selectedUtilityCode;
                        });

                        if (filteredutility_types.length > 0) {

                            $('#check_assign_utility_type').append('<option value="" disabled>Select</option>');
                            $('#check_assign_utility_type').prop('selectedIndex', 0);

                            $.each(filteredutility_types, function(index, utility_types) {
                                $('#check_assign_utility_type').append('<option value="' + utility_types
                                    .utility_type_code + '">' +
                                    utility_types.utility_type_name +
                                    '</option>');
                                // if (index == 0) {
                                //     $('#utility_title').val(filteredutility_types[0].utility_type_name)
                                // }
                            });

                            $('#utility_title').prop('disabled', false);

                            $('#check_assign_utility_type').change(function() {
                                $('#utility_title').val($('#check_assign_utility_type option:selected')
                                    .text());
                            });
                        }

                        if (filteredfaculties.length > 0) {
                            $('#check_assign_faculty').append('<option value="" disabled>Select</option>');

                            $.each(filteredfaculties, function(index, faculties) {
                                $('#check_assign_faculty').append('<option value="' + faculties
                                    .faculty_code + '" ' + (index === 0 ? 'selected' : '') + '>' +
                                    faculties.faculty_code +
                                    '</option>');
                                if (index == 0) {
                                    $('#faculty_title').val(filteredfaculties[0].faculty_name)
                                }
                            });

                            $('#faculty_title').prop('disabled', false);
                            get_department()
                        } else {
                            $('#check_assign_faculty').append(
                                '<option value="" disabled selected>No data found</option>');
                            $('#faculty_title').prop('disabled', true);
                        }

                        if (filteredprojects.length > 0) {
                            $('#check_assign_project').append('<option value="" disabled>Select</option>');

                            $.each(filteredprojects, function(index, projects) {
                                $('#check_assign_project').append('<option value="' + projects
                                    .project_code + '" ' + (index === 0 ? 'selected' : '') + '>' +
                                    projects.project_code +
                                    '</option>');
                                if (index == 0) {
                                    $('#project_title').val(filteredprojects[0].project_name)
                                }
                            });

                            $('#project_title').prop('disabled', false);

                        } else {
                            $('#check_assign_project').append(
                                '<option value="" disabled selected>No data found</option>');
                            $('#project_title').prop('disabled', true);
                        }
                    }
                });



                // $('#check_assign_utility_type').change(function() {
                //     var selectedutitlityCode = $(this).val();
                //     const foundutility = utility_types.find(item => item.utility_type_code ===
                //         selectedutitlityCode)
                //     const utilityname = foundutility ? foundutility.utility_type_name : '';
                //     var selectedUtilityCode = $('#check_assign_company').val();

                //     $('#utility_title').val(utilityname)

                //     if (selectedutitlityCode) {

                //         $('#check_assign_utility_type').prop('disabled', false);

                //         $('#check_assign_utility_type').empty();

                //         var filteredutility_types = utility_types.filter(function(utility_types) {
                //             return utility_types.assign_company === selectedUtilityCode;
                //         });

                //         if (filteredutility_types.length > 0) {

                //             $('#check_assign_utility_type').append('<option value="" disabled>Select</option>');
                //             $('#check_assign_utility_type').prop('selectedIndex', 0);

                //             $.each(filteredutility_types, function(index, utility_types) {
                //                 $('#check_assign_utility_type').append('<option value="' + utility_types
                //                     .utility_type_code + '">' +
                //                     utility_types.utility_type_name +
                //                     '</option>');
                //             });

                //             $('#utility_title').prop('disabled', false);
                //             get_consumer()

                //             $('#check_assign_utility_type').change(function() {
                //                 $('#utility_title').val($('#check_assign_utility_type option:selected')
                //                     .text());
                //             });
                //         }
                //     }
                // });

                //Funtion Of Get Consumer No Related To
                // function get_consumer() {
                //     var selectedutilityCode = $('#check_assign_utility_type').val();

                //     console.log(selectedutilityCode, "1")

                //     if (selectedutilityCode) {
                //         // Enable or disable main select box
                //         $('#check_assign_consumer_no').prop('disabled', false);

                //         // Clear main select box options
                //         $('#check_assign_consumer_no').empty();
                //         length = document.getElementById('myDataTable').rows.length - 3;

                //         // length = $('myDataTable').dataTable().rows().count()
                //         console.log(length, 'Length Of Table')
                //         console.log($(`[name="consumer_no[]"]`).val())

                //         // Enable or disable all index inputs
                //         for (var i = 0; i < length; i++) {
                //             $(`[name="consumer_no[${i}]"]`).prop('disabled', false);

                //             // Clear options for all index inputs
                //             $(`[name="consumer_no[${i}]"]`).empty();
                //         }

                //         var filteredconsumer = consumers.filter(function(consumers) {
                //             return consumers.consumer_no_code === selectedutilityCode;
                //         });

                //         console.log('abc');

                //         console.log(filteredconsumer, "1");

                //         if (filteredconsumer.length > 0) {

                //             // Add default option to main select box
                //             $('#check_assign_consumer_no').append('<option value="" selected>Select</option>');

                //             // Add options for main select box
                //             $.each(filteredconsumer, function(index, consumers) {
                //                 $('#check_assign_consumer_no').append('<option value="' + consumers
                //                     .consumer_no_code + '">' +
                //                     consumers.consumer_no_title +
                //                     '</option>');
                //             });

                //             // Add default option to all index inputs
                //             for (var i = 0; i < length; i++) {
                //                 $(`[name="consumer_no[${i}]"]`).append(
                //                     '<option value="" selected>Select</option>');

                //                 // Add options for all index inputs
                //                 $.each(filteredconsumer, function(index, consumers) {
                //                     $(`[name="consumer_no[${i}]"]`).append('<option value="' +
                //                         consumers.consumer_no_code + '">' +
                //                         consumers.consumer_no_title +
                //                         '</option>');
                //                 });
                //             }

                //             // Enable or disable other related elements
                //             $('#consumer_title').prop('disabled', false);
                //         } else {

                //             // Add disabled option to main select box
                //             $('#check_assign_consumer_no').append(
                //                 '<option value="" disabled selected>No data found</option>');

                //             // Disable other related elements
                //             $('#consumer_title').prop('disabled', true);
                //         }
                //     }
                // }

                // For Consumer
                $('#check_assign_utility_type').change(function(e) {

                    e.preventDefault();
                    $.ajaxSetup({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                    });

                    var assign_company = $('#check_assign_company').val();
                    var assign_project = $('#check_assign_project').val();
                    var assign_faculty = $('#check_assign_faculty').val();
                    var assign_institute = $('#check_assign_institute').val();
                    var assign_utility_type = $('#check_assign_utility_type').val();

                    $.ajax({
                        url: "{{ route('getconsumerbyid-forfinancial_advice') }}",
                        method: "POST",
                        data: {
                            'assign_company': assign_company,
                            'assign_project': assign_project,
                            'assign_faculty': assign_faculty,
                            'assign_institute': assign_institute,
                            'assign_utility_type': assign_utility_type,
                        },

                        success: function(data) {

                            $('.assign_consumers_no').html(data.response.consumer_dropdown);

                        }
                    });
                })




                //For Project
                $('#check_assign_project').change(function() {
                    $('#project_title').val($(this).find(":selected").html())
                    // var selectedinstituteCode = $(this).val();
                    var selectedinstituteCode = $('#check_assign_company').val();

                    $('#check_assign_utility_type').prop('disabled', false);

                    $('#check_assign_utility_type').empty();

                    // Check Data From Company
                    var filteredutility_types = utility_types.filter(function(utility_types) {
                        return utility_types.assign_company === selectedinstituteCode;
                    });

                    if (filteredutility_types.length > 0) {

                        $('#check_assign_utility_type').append('<option value="" disabled>Select</option>');
                        $('#check_assign_utility_type').prop('selectedIndex', 0);

                        $.each(filteredutility_types, function(index, utility_types) {
                            $('#check_assign_utility_type').append('<option value="' + utility_types
                                .utility_type_code + '">' +
                                utility_types.utility_type_name +
                                '</option>');
                            // if (index == 0) {
                            //     $('#utility_title').val(filteredutility_types[0].utility_type_name)
                            // }
                        });

                        $('#utility_title').prop('disabled', false);

                        $('#check_assign_utility_type').change(function() {
                            $('#utility_title').val($('#check_assign_utility_type option:selected')
                                .text());
                        });
                    }
                })

                //For Project
                // $('#check_assign_project').change(function() {
                //     var selectedprojectCode = $(this).val();

                //     const foundproject = projects.find(item => item.project_code === selectedprojectCode)
                //     const projectname = foundproject ? foundproject.project_name : null;
                //     console.log(compname)
                //     $('#project_title').val(projectname)
                // })

                // $('#check_assign_department').change(function() {
                //     var selecteddepartCode = $(this).val();

                //     const founddepart = department.find(item => item.department_code === selecteddepartCode)
                //     const departname = founddepart ? founddepart.department_name : null;
                //     console.log(founddepart)
                //     $('#department_title').val(departname);

                // });


                //Funtion Of Get Departments Related To
                function get_department() {
                    var selectedfacultyCode = $('#check_assign_faculty').val();

                    console.log(selectedfacultyCode, "1")

                    if (selectedfacultyCode) {
                        // Enable or disable main select box
                        $('#check_assign_department').prop('disabled', false);

                        // Clear main select box options
                        $('#check_assign_department').empty();
                        length = document.getElementById('myDataTable').rows.length - 2;

                        // length = $('myDataTable').dataTable().rows().count()
                        console.log(length, 'Length Of Table')
                        console.log($(`[name="department_id[]"]`).val())

                        // Enable or disable all index inputs


                        var filtereddepartment = departments.filter(function(departments) {
                            return departments.faculty_code === selectedfacultyCode;
                        });

                        console.log('abc');

                        console.log(filtereddepartment, "1");

                        if (filtereddepartment.length > 0) {

                            // Add default option to main select box
                            $('#check_assign_department').append('<option value="" selected>Select</option>');

                            // Add options for main select box
                            $.each(filtereddepartment, function(index, departments) {
                                $('#check_assign_department').append('<option value="' + departments
                                    .department_code + '">' +
                                    departments.department_name +
                                    '</option>');
                            });
                            $(`[name="department_id[0]"]`).empty()
                            for (var i = 0; i < length; i++) {
                                $(`[name="department_id[${i}]"]`).prop('disabled', false);

                                // Clear options for all index inputs
                                $(`[name="department_id[${i}]"]`).empty();
                            }

                            // Add default option to all index inputs
                            for (var i = 0; i < length; i++) {
                                $(`[name="department_id[${i}]"]`).append(
                                    '<option value="" selected>Select</option>');

                                // Add options for all index inputs
                                $.each(filtereddepartment, function(index, departments) {
                                    $(`[name="department_id[${i}]"]`).append('<option value="' +
                                        departments.department_code + '">' +
                                        departments.department_name +
                                        '</option>');
                                });
                            }

                            // Enable or disable other related elements
                            $('#department_title').prop('disabled', false);
                        } else {

                            // Add disabled option to main select box
                            $('#check_assign_department').append(
                                '<option value="" disabled selected>No data found</option>');

                            // Disable other related elements
                            $('#department_title').prop('disabled', true);
                        }
                    }
                }


            });


            $('.posting_date').daterangepicker({
                singleDatePicker: true,
                showDropdowns: true
            });
        </script>

    @endsection
