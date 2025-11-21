{{-- @extends('layout.main') --}}

@extends('layout.finance_main')
@section('title', 'Approved Annual Budget For Expenditure')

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

        font-size: 10px;

    }



    tbody tr td {

        font-size: 10px;

    }
</style>



<div class="row page-titles">
    <div class="col-md-6 align-self-center">

    </div>
    <div class="col-md-6 align-self-center text-right">
        <div class="d-flex justify-content-end align-items-center">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                <li class="breadcrumb-item active">Approved Annual Budget For Expenditure</li>
            </ol>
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
            <h2 class="text-center title" style="font-weight: 700;">BUDGET MANAGEMENT SYSTEM</h2>
            <h3 class="text-center title font-weight-bold">Approved Annual Budget For Expenditure</h3>
        </div>

        {{-- container --}}

        <div class="">

            <div class="nav nav-tabs" id="nav-tab" role="tablist"
                style="gap: 3px; display: grid !important; grid-template-columns: 1fr 1fr 1fr 1fr 1fr 1fr 1fr !important;  border-block-start: 2px solid #343a40; padding-top: 10px; padding-bottom: 2%;">
                <button class="nav-item nav-link active button" id="nav-home-tab" data-toggle="tab" href="#nav-home"
                    role="tab" aria-controls="nav-home" aria-selected="true">Create New</button>
                {{-- <button class="nav-item nav-link button" id="nav-veiw-tab" data-toggle="tab" href="#nav-veiw" role="tab"
                    aria-controls="nav-veiw" aria-selected="true">Save as Draft</button>

                <button class="button nav-link button">View</button>
                <button class="button nav-link button">Edit</button>
                <button class="button nav-link button">Delete</button>
                <button class="button nav-link button">Print</button>
                <button class="button nav-link button">Prepaid By</button>
                <button class="button nav-link button">Verified By</button>
                <button class="button nav-link button">Budget Proposed By</button>
                <button class="button nav-link button">Submit</button> --}}
                <button id="submit_form" class="button nav-link button">Save</button>


            </div>


            <form id="proposed_annual_budget" action="{{ route('Approvedannualbudget-store') }}" method="POST">
                @csrf

                <input type="hidden" name="saved_as" id="saved_as" value=''>
                <input type="hidden" name="total_amount" id="total_amount" value='0'>
                <input type="hidden" name="dab_no">
                <div class="container mb-3 justify-content-center border pt-0 py-2 rounded row-with-shadow" style="
                            /* border: 3px solid; */
                            border-inline: 9px solid #16365c !important; } ">
                    <div class="row justify-content-center align-items-center g-2">
                        <div class="col-md-3">
                            <div class="form-group">

                                <label class="mb-0 font-weight-bold">AAB No.</label>

                                <div class="input-group mb-0 form-input">
                                    <input type="text" class="form-control custom-placeholder" placeholder="AAB No"
                                        name="aab_no" readonly id="form-input"
                                        style="border: 2px solid #c1c1c1;height: 32px !important;">

                                </div>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="mb-0 font-weight-bold">Dab No.</label>
                                <div class="input-group mb-0 form-input">
                                    <select id="dab_no" class="form-control form_wrapper select2" required>
                                        <option value="" selected>Select</option>
                                        @foreach($data as $item)
                                        <option value="{{ $item->id }}">{{ $item->dab_no }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">

                                <label class="mb-0 font-weight-bold">Budget year:</label>

                                <div class="input-group mb-0 form-input">
                                    <input type="text" name="budget_year" id="budget_year" placeholder="year"
                                        class="form-control " value="" style="height: 32px !important;" disable
                                        readonly>

                                </div>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group">

                                <label class="mb-0 font-weight-bold">Date :</label>

                                <div class="input-group mb-0 form-input">
                                    <input type="date" name="date" id="date" placeholder="Date" class="form-control "
                                        value="" style="height: 32px !important;" disable>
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
                <div class="row mb-2 align-items-center border py-2 rounded row-with-shadow" style="
                        /* border: 3px solid; */
                        border-block: 9px solid #16365c !important;">
                    <div class="col-md-2">
                        <h6 class="mb-0 font-weight-bold" style="text-align: right;">Company</h6>
                    </div>

                    <div class="col-md-3">
                        <select name="assign_company" id="check_assign_company"
                            class="form-control form_wrapper select2" required>
                            <option value="" disabled selected>Select</option>

                        </select>
                    </div>

                    <div class="col-md-7">
                        <input type="text" style="text-align: left;" placeholder="Company Title" id="company_title"
                            class="form-control" disabled>
                    </div>

                    <div class="col-sm-2">
                        <h6 class="mb-0 font-weight-bold" style="text-align: right;">Project</h6>
                    </div>

                    <div class="col-sm-3">
                        <select name="assign_project" id="check_assign_project"
                            class="form-control form_wrapper select2" required>
                            <option value="" disabled selected>Select</option>

                        </select>
                    </div>

                    <div class="col-md-7">
                        <input type="text" style="text-align: left;" placeholder="Project Title" id="project_title"
                            class="form-control" readonly disabled>
                    </div>

                    <div class="col-sm-2">
                        <h6 class="mb-0 font-weight-bold" style="text-align: right;">Institue/Operating Unite</h6>
                    </div>

                    <div class="col-sm-3">
                        <select name="assign_institute" id="check_assign_institute"
                            class="form-control form_wrapper select2" required>
                            <option value="" disabled selected>Select</option>

                        </select>
                    </div>

                    <div class="col-md-7">
                        <input type="text" style="text-align: left;" placeholder="Institute Title" id="institute_title"
                            class="form-control" readonly disabled>
                    </div>

                    <div class="col-sm-2">
                        <h6 class="mb-0 font-weight-bold" style="text-align: right;">Faculty/Business Area</h6>
                    </div>

                    <div class="col-sm-3">
                        <select name="assign_faculty" id="check_assign_faculty"
                            class="form-control form_wrapper select2" required>
                            <option value="" disabled selected>Select</option>

                        </select>
                    </div>

                    <div class="col-md-7">
                        <input type="text" style="text-align: left;" placeholder="faculty Title" id="faculty_title"
                            class="form-control" readonly disabled>
                    </div>

                    <div class="col-sm-2">
                        <h6 class="mb-0 font-weight-bold" style="text-align: right;">Department/Cost Center</h6>
                    </div>

                    <div class="col-sm-3">
                        <select name="assign_department" id="check_assign_department"
                            class="form-control form_wrapper select2" required>
                            <option value="" disabled selected>Select</option>

                        </select>
                    </div>

                    <div class="col-md-7">
                        <input type="text" style="text-align: left !important;" placeholder="department Title"
                            id="department_title" class="form-control text-center" readonly disabled>
                    </div>




                </div>
                <div class="table-responsive m-t-40">
                    <table id="myDataTable"
                        class="appendrowtable display nowrap table table-hover table-responsive table-striped table-bordered"
                        style="width:100%">
                        <thead
                            style="    color: white;
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    background: #16365c;">
                            <tr>
                                <th colspan="11"></th>
                                <th colspan="3" style="text-align:center">last year actual expenditures</th>
                                <th colspan="3" style="text-align:center">Estimate budget</th>
                                <th colspan="1"></th>

                            </tr>

                        </thead>
                        <thead
                            style="    color: white;
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            background: #16365c;">
                            <tr>
                                <th style="text-align:center;"> <input type="checkbox" id="SelectAllRow"></th>
                                <th>Project</th>
                                <th>Faculty/Business Area</th>
                                <th>Institue / Operating Unite</th>
                                <th>Department / Cost Center</th>
                                <th>Budget Type</th>
                                <th>Budget Group Account</th>
                                <th>Budget item for Project</th>
                                <th>Items code</th>
                                <th>Title of items</th>
                                <th>Measurement of Unit</th>
                                <th>Quantity</th>
                                <th>Per QTY budget</th>
                                <th>Total Buget Amount</th>
                                <th>Quantity</th>
                                <th>Per QTY budget</th>
                                <th>Total Buget Amount</th>
                                <th>Item Specification</th>

                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td style="text-align:center;padding: 18px;">
                                    <input type="checkbox" class="deleteRowbyCheckbox">

                                </td>
                                <td align="center">
                                    <select class="form-select custom-select select2 dept_listing"
                                        style="text-align:center;width: 101.6px" name="items[0][project]">
                                        <option value="">Select</option>
                                    </select>
                                </td>
                                <td align="center">
                                    <select class="form-select custom-select select2 dept_listing"
                                        style="text-align:center;" name="items[0][faculty]">
                                        <option value="">Select</option>
                                    </select>
                                </td>
                                <td align="center">
                                    <select class="form-select custom-select select2 dept_listing"
                                        style="text-align:center;" name="items[0][institute]">
                                        <option value="">Select</option>
                                    </select>
                                </td>
                                <td align="center">
                                    <select class="form-select custom-select select2 dept_listing"
                                        style="text-align:center;" name="items[0][department_id]">
                                        <option value="">Select</option>
                                    </select>
                                </td>


                                <td align="center">
                                    <select class="form-select custom-select select2 dept_listing"
                                        style="text-align:center;" name="items[0][budget_type]">
                                        <option value="">Select</option>
                                    </select>
                                </td>
                                <td align="center">
                                    <select class="form-select custom-select select2 dept_listing"
                                        style="text-align:center;" name="items[0][group_of_acc]">
                                        <option value="">Select</option>

                                    </select>
                                </td>
                                <td align="center">
                                    <select class="form-select custom-select select2 dept_listing"
                                        style="text-align:center;" name="items[0][budget_item_for_project]">
                                        <option value="">Select</option>

                                    </select>
                                </td>
                                <td align="center">
                                    <input type="text" name="items[0][items_code]" readonly id="list_items_code[0]"
                                        class="expened-text" required>
                                </td>

                                <td align="center">
                                    <select class="form-select custom-select select2 dept_listing"
                                        style="text-align:center;" name="items[0][title_of_item]">
                                        <option value="">Select</option>

                                        <option value="">
                                            select
                                        </option>
                                    </select>
                                </td>

                                <td align="center">
                                    <input type="text" name="items[0][measurement_of_unit]" readonly
                                        class="expened-text" required>
                                </td>

                                <td align="center">
                                    <div class="quantity">
                                        <button class="minus" type="button" aria-label="Decrease"
                                            name="minus[0]">-</button>
                                        <input type="number" minlength="0" class="input-box input1" value=0
                                            name="items[0][total_qty]" inputattr="0" min="1" max="1000"
                                            onchange="getTotal(this)">
                                        <button class="plus" type="button" aria-label="Increase"
                                            name="plus[0]">+</button>
                                    </div>
                                </td>

                                <td align="center">
                                    <input type="text" name="items[0][per_qty_budget]" class="expened-text"
                                        onchange="getTotal(this)" required>
                                </td>

                                <td align="center">
                                    <input type="text" name="items[0][total_budget_amount]" class="expened-text"
                                        readonly>
                                </td>
                                <td align="center">
                                    <div class="quantity">
                                        <button class="minus" type="button" aria-label="Decrease"
                                            name="minus[0]">-</button>
                                        <input type="number" minlength="0" class="input-box input1" value=0
                                            name="items[0][last_total_qty]" inputattr="0" min="1" max="1000"
                                            onchange="getTotal(this)">
                                        <button class="plus" type="button" aria-label="Increase"
                                            name="plus[0]">+</button>
                                    </div>
                                </td>
                                <td align="center">
                                    <input type="text" name="items[0][last_per_qty_budget]" class="expened-text"
                                        onchange="getTotal(this)" required>
                                </td>
                                <td align="center">
                                    <input type="text" name="items[0][last_total_budget_amount]" class="expened-text"
                                        readonly>
                                </td>
                                <td align="center">
                                    <input type="text" name="items[0][item_specification]" class="expened-text">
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
                                <th></th>
                                <th></th>
                                <th></th>
                                <th></th>
                                <th>Total Ammount</th>
                                <th id='last_year_total'></th>
                                <th></th>
                                <th></th>
                                <th id='current_total'></th>
                                <th></th>
                            </tr>
                        </tfoot>
                    </table>

                    <button type="button" id="deleteSelected" class="btn btn-danger"><svg
                            xmlns="http://www.w3.org/2000/svg" style="margin-right: 3px;" width="16" height="16"
                            fill="currentColor" class="bi bi-trash" viewBox="0 0 16 16">
                            <path
                                d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5Zm2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5Zm3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0V6Z" />
                            <path
                                d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1v1ZM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4H4.118ZM2.5 3h11V2h-11v1Z" />
                        </svg>Delete
                    </button>

                </div>

            </form>
        </div>
    </div>
    <script>
        function getTotal(selected = 0, index = 0) {

            if (index) {
                rowIndex = index
            } else {
                var selectedValue = selected.value;

                var rowIndex = selected.name.match(/\d+/)[0];
            }
            // alert(rowIndex)
            qty = $(`[name="items[${rowIndex}][total_qty]"]`).val()
            // alert(qty)
            budget = $(`[name="items[${rowIndex}][per_qty_budget]"]`).val()
            // alert(budget)
            if (qty && budget) {
                total = parseInt(qty) * parseInt(budget)

                $(`[name="items[${rowIndex}][total_budget_amount]"]`).val(total)
                calculateTotalBudget()

            }


        }
        function calculateTotalBudget() {
            var totalBudget = 0;

            // Iterate through each row in the table body
            $('#myDataTable tbody tr').each(function () {
                // Get the quantity and per quantity budget values for the current row
                // var quantity = parseFloat($(this).find('input[name^="items["][name$="[total_qty]"]').val()) || 0;
                var Budget = parseFloat($(this).find('input[name^="items["][name$="[total_budget_amount]"]').val()) || 0;

                // Calculate the row's total budget and add it to the overall total
                var rowTotal = Budget;
                totalBudget += rowTotal;
            });
            console.log(totalBudget, "total");
            // Update the total budget in the table footer
            // $('#totalInput1').text(totalBudget.toFixed(2));
            $('#current_total').html(totalBudget.toFixed(2));
            $('#total_amount').val(totalBudget.toFixed(2))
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

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        $(document).ready(function () {
            rowIndex = 0;
            var companies = [];
            var projects = [];
            var institutes = [];
            var faculties = [];
            var department = [];
            var budget_group_accounts = [];
            var budget_account_type = [];
            var items = [];

            var dataTable = $('#myDataTable_last').DataTable({

                dom: 'r',

                ordering: false, // Disable sorting if needed

            });


            var CSRF_TOKEN = $('meta[name="csrf-token"]').attr('content');
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            $('#submit_form').click(function () {
                console.log('you click submit');

                $('#saved_as').val('active');
                $('#proposed_annual_budget').submit();
            })
            $('#dab_no').on('change', function () {
                filtered_institutes = []
                filtered_depart = []
                filtered_faculty = []
                filtered_projects = []
                total = 0
                last_total = 0
                var selectedValue = $(this).val();
                console.log(selectedValue)
                if (selectedValue) {
                    console.log(123)
                    $.ajax({
                        type: 'POST',
                        url: '/acc/approvedannualbudget/getdata',
                        data: { id: selectedValue },
                        success: function (data) {
                            console.log(data)

                            if (data.status) {
                                console.log(data.data.dab_no)
                                $('[name="dab_no"]').val(data.data.dab_no);
                                companies = data.companies;
                                projects = data.projects;
                                institutes = data.institutes;
                                faculties = data.faculties;
                                department = data.department;
                                budget_group_accounts = data.budget_group_accounts;
                                budget_account_type = data.budget_account_type;
                                items = data.items;

                                $('#budget_year').val(data.data.budget_year)
                                var rawDate = data.data.date;
                                var formattedDate = rawDate.split(' ')[0];

                                //companies
                                $('#date').val(formattedDate);

                                $.each(data.companies, function (index, companies) {
                                    $('#check_assign_company').append('<option value="' + companies.company_code + '" ' + (data.data.company_code == companies.company_code ? 'selected' : '') + '>' +
                                        companies.company_code +
                                        '</option>');
                                    if (data.data.company_code == companies.company_code) {
                                        $('#company_title').val(data.data.company)
                                    }

                                });
                                //institute
                                selected_company = $('#check_assign_company').val()
                                var filtered_institutes = data.institutes.filter(function (company) {
                                    return company.company_code === selected_company;
                                });
                                $.each(filtered_institutes, function (index, institutes) {
                                    $('#check_assign_institute').append('<option value="' + institutes.institute_code + '" ' + (data.data.institute_code == institutes.institute_code ? 'selected' : '') + '>' +
                                        institutes.institute_code +
                                        '</option>');
                                    if (data.data.institute_code == institutes.institute_code) {
                                        $('#institute_title').val(data.data.institute)
                                    }

                                });

                                //project and faculty 
                                selected_institute = $('#check_assign_institute').val()
                                var filtered_projects = data.projects.filter(function (institute) {
                                    return institute.institute_code === selected_institute;
                                });
                                // nsole.log(filtered_projects, ' projects')
                                $.each(filtered_projects, function (index, projects) {
                                    $('#check_assign_project').append('<option value="' + projects.project_code + '" ' + (data.data.project_code == projects.project_code ? 'selected' : '') + '>' +
                                        projects.project_code +
                                        '</option>');
                                    if (data.data.project_code === projects.project_code) {
                                        $('#project_title').val(data.data.project)
                                    }

                                });

                                var filtered_faculty = data.institutes.filter(function (faculty) {
                                    return faculty.institute_code === selected_institute;
                                });
                                console.log(filtered_faculty, 'faculties')

                                $.each(filtered_faculty, function (index, faculties) {
                                    $('#check_assign_faculty').append('<option value="' + faculties.faculty_code + '" ' + (data.data.faculty_code == faculties.faculty_code ? 'selected' : '') + '>' +
                                        faculties.faculty_code +
                                        '</option>');
                                    console.log(faculties, index)
                                    if (data.data.faculty_code == faculties.faculty_code) {
                                        $('#faculty_title').val(data.data.faculty)
                                    }

                                });

                                //department

                                selected_faculty = $('#check_assign_faculty').val()
                                // console.log(data.data.items[0].department_code, 'items')
                                var filtered_depart = data.department.filter(function (department) {
                                    return department.faculty_code === selected_faculty;
                                });
                                $.each(filtered_depart, function (index, department) {
                                    $('#check_assign_department').append('<option value="' + department.department_code + '" ' + (data.data.department_code == department.department_code ? 'selected' : '') + '>' +
                                        department.department_name +
                                        '</option>');
                                    if (data.data.department_code == department.department_code) {
                                        $('#department_title').val(data.data.department)
                                    }

                                });

                                //item set value
                                $('#myDataTable tbody').empty()

                                $.each(data.data.items, function (rowIndex, item) {
                                    var newRow = '<tr>';
                                    // Step 1: Checkbox
                                    newRow += `
                                                        <td style="text-align:center;padding: 18px;">
                                                            <input type="checkbox" class="deleteRowbyCheckbox">
                                                        </td>`;
                                    newRow += `
                                                        <td align="center" >
                                                            <select style="width: 101.6px" class="form-select custom-select select2 dept_listing" 
                                                                style="text-align:center;" name="items[${rowIndex}][project]">
                                                                <option value="">Select</option>`
                                    $.each(filtered_projects, function (index, project) {

                                        newRow += `<option value="${project.project_code}" ${data.data.project_code === project.project_code ? 'selected' : ''}>${project.project_code}</option>`;
                                    });
                                    newRow += ` </select>
                                                        </td>`;

                                    newRow += `
                                                        <td align="center">
                                                            <select class="form-select custom-select select2 dept_listing" 
                                                                style="text-align:center;" name="items[${rowIndex}][faculty]">
                                                                <option value="">Select</option>`
                                    $.each(filtered_faculty, function (index, faculty) {


                                        newRow += `<option value="${faculty.faculty_code}" ${data.data.faculty_code === faculty.faculty_code ? 'selected' : ''}>${faculty.faculty_code}</option>`;
                                    });
                                    newRow += ` </select>
                                                        </td>`;
                                    newRow += `
                                                        <td align="center">
                                                            <select class="form-select custom-select select2 dept_listing" 
                                                                style="text-align:center;" name="items[${rowIndex}][institute]">
                                                                <option value="">Select</option>`
                                    $.each(filtered_institutes, function (index, institute) {


                                        newRow += `<option value="${institute.institute_code}" ${data.data.institute_code === institute.institute_code ? 'selected' : ''}>${institute.institute_code}</option>`;
                                    });
                                    newRow += ` </select>
                                                        </td>`;
                                    //2
                                    newRow += `
                                                        <td align="center">
                                                            <select class="form-select custom-select select2 dept_listing" 
                                                                style="text-align:center;" name="items[${rowIndex}][department_id]">
                                                                <option value="">Select</option>`
                                    $.each(filtered_depart, function (index, department) {
                                        console.log(department.department_code === data.data.items[rowIndex].department_code, 'depart');

                                        newRow += `<option value="${department.department_code}" ${data.data.items[rowIndex].department_code === department.department_code ? 'selected' : ''}>${department.department_name}</option>`;
                                    });
                                    newRow += ` </select>
                                                        </td>`;
                                    //3
                                    newRow += `
                                                        <td align="center">
                                                            <select class="form-select custom-select select2 dept_listing" 
                                                                style="text-align:center;" name="items[${rowIndex}][budget_type]">
                                                                <option value="">Select</option>`
                                    $.each(data.budget_account_type, function (index, bud) {
                                        console.log('accot_type')
                                        newRow += `<option value="${bud.budget_acc_type_code}" ${data.data.items[rowIndex].budget_type_code == bud.budget_acc_type_code ? 'selected' : ''}>${bud.budget_acc_type}</option>`
                                    });
                                    newRow += ` </select>
                        
                                                        </td>`;
                                    //4
                                    newRow += `
                                                        <td align="center" >
                                                            <select class="form-select custom-select select2 dept_listing" 
                                                                style="text-align:center;" name="items[${rowIndex}][group_of_acc]" onchange="getItems(this)">
                                                                <option value="">Select</option>`


                                    console.log(data.data.budget_type_code, 'selected_acc')
                                    var filtered_group_acc = data.budget_group_accounts.filter(function (group) {
                                        return group.budget_acc_type_code === data.data.items[rowIndex].budget_type_code
                                    });
                                    console.log(filtered_group_acc, 'grou_acc')
                                    $.each(filtered_group_acc, function (index, item) {
                                        // console.log(item.budget_group_acc_code, 'inside loop')
                                        newRow += ` <option value="${item.budget_group_acc_code}"  ${data.data.items[0].budget_group_acc_code === item.budget_group_acc_code ? 'selected' : ''}>${item.budget_group_acc}</option>`
                                    })
                                    newRow += `  </select>
                                                        </td>`;
                                    //5

                                    newRow += `
                                                        <td align="center" >
                                                            <select class="form-select custom-select select2 dept_listing" 
                                                                style="text-align:center;" name="items[${rowIndex}][budget_item_for_project]" onchange="getItems(this)">
                                                                <option value="">Select</option>`

                                    newRow += `  </select>
                                                        </td>`;

                                    //6
                                    newRow += `
                                                        <td align="center"  id="list_items_code">
                                                            <input type="text" name="items[${rowIndex}][items_code]" readonly value="${item.item_code}"
                                                                class="expened-text">
                                                        </td>`;
                                    //7
                                    newRow += `
                                                        <td align="center" >
                                                            <select class="form-select custom-select select2 dept_listing"
                                                                style="text-align:center;" name="items[${rowIndex}][title_of_item]" onchange="getItems(this)">
                                                                <option value="">Select</option>`

                                    selected_group_acc = data.data.items[rowIndex].budget_group_acc_code

                                    var filtered_items = data.all_items.filter(function (item) {
                                        return item.budget_group_acc_code === selected_group_acc;
                                    });
                                    $.each(filtered_items, function (index, item) {
                                        // console.log(item.budget_group_acc_code, 'inside loop')
                                        newRow += ` <option value="${item.item_code}"  ${data.data.items[rowIndex].item_code === item.item_code ? 'selected' : ''}>${item.item}</option>`
                                    })
                                    newRow += `  </select>
                                                        </td>`;
                                    //8
                                    newRow += `
                    <td align="center">
                        <input type="text" name="items[${rowIndex}][measurement_of_unit]"  readonly value="${item.measurement_of_unit}"
                             class="expened-text">
                    </td>`;
                                    //9
                                    newRow += `
                    <td align="center">
                        <div class="quantity">

                            <input type="number" minlength="0" class="input-box input1"  value="${item.last_quantity}"
                                name="items[${rowIndex}][last_total_qty]" inputattr="0"
                                min="1" max="1000" readonly >

        </div>
    </td>`;
                                    //10
                                    newRow += `
    <td align="center">
        <input type="text" name="items[${rowIndex}][last_per_qty_budget]" class="expened-text"
             required onchange="getTotal(this)" value="${item.last_per_qty_budget}" readonly>
    </td>`;
                                    //11
                                    newRow += `
    <td align="center">
        <input type="text" name="items[${rowIndex}][last_total_budget_amount]" class="expened-text" value="${item.last_total_budget_amount}"
           readonly>
    </td>`;
                                    //12
                                    newRow += `
                    <td align="center">
                        <div class="quantity">
                            <button class="minus" type="button" aria-label="Decrease"
                            name="minus[${rowIndex}]">&minus;</button>
                            <input type="number" onchange="getTotal(this)" minlength="0" class="input-box input1" value="${item.quantity}"
                                name="items[${rowIndex}][total_qty]" inputattr="0"
                                min="1" max="1000" >
                            <button class="plus" type="button" aria-label="Increase"
                            name="plus[${rowIndex}]">&plus;</button>
        </div>
    </td>`;
                                    //13
                                    newRow += `
    <td align="center">
        <input type="text" name="items[${rowIndex}][per_qty_budget]" class="expened-text" value="${item.per_qty_budget}"
             required onchange="getTotal(this)">
    </td>`;
                                    //14
                                    newRow += `
    <td align="center">
        <input type="text" name="items[${rowIndex}][total_budget_amount]" class="expened-text" value="${item.total_budget_amount}"
           readonly>
    </td>`;
                                    //15
                                    newRow += `
    <td align="center">
        <input type="text" name="items[${rowIndex}][item_specification]" class="expened-text"   value="${item.specification_of_item}" >
    </td>`;


                                    $('#myDataTable tbody').append(newRow);
                                    total = total + parseInt(item.total_budget_amount)
                                    last_total = last_total + parseInt(item.last_total_budget_amount)
                                    $('.select2').select2();
                                    $('#current_total').html(total)
                                    $('#last_year_total').html(last_total)

                                })

                            }
                        }
                    });
                }

            });
            $(document).on('click', 'button[name^="minus"]', function () {
                var button = $(this);
                var inputId = button.attr('name').match(/\[(.*?)\]/)[1];
                var $input = $(`input[name="items[${inputId}][total_qty]"]`);

                var $value = parseInt($input.val());
                getTotal(0, inputId)
                calculateTotalBudget()
                if ($value > 0) {
                    $value = $value - 1;
                    $input.val($value);
                }
            });

            //plus
            $(document).on('click', 'button[name^="plus"]', function () {
                var button = $(this);
                var inputId = button.attr('name').match(/\[(.*?)\]/)[1];
                var $input = $(`input[name="items[${inputId}][total_qty]"]`);
                getTotal(0, inputId)
                calculateTotalBudget()
                var $value = parseInt($input.val());
                $value = $value + 1;

                $input.val($value);
            });

            //company select

            $('#check_assign_company').change(function () {
                var selectedCompanyCode = $(this).val();

                const foundCompany = companies.find(item => item.company_code === selectedCompanyCode)
                const compname = foundCompany ? foundCompany.company_name : null;
                console.log(compname)
                $('#company_title').val(compname)
                if (selectedCompanyCode) {
                    $('#check_assign_institute').prop('disabled', false);

                    $('#check_assign_institute').empty();


                    var filteredinstitute = institutes.filter(function (institute) {
                        return institute.company_code === selectedCompanyCode;
                    });


                    if (filteredinstitute.length > 0) {
                        $('#check_assign_institute').append('<option value="" disabled selected>Select</option>');
                        $('#check_assign_institute').append('<option value=""   selected>Select</option>');

                        $.each(filteredinstitute, function (index, institute) {
                            $('#check_assign_institute').append('<option value="' + institute.institute_code + '">' +
                                institute.institute_code +
                                '</option>');
                        });


                        $('#institute_title').prop('disabled', false);
                    } else {

                        $('#check_assign_institute').append('<option value="" disabled selected>No data found</option>');

                        $('#institute_title').prop('disabled', true);
                    }
                } else {

                    $('#check_assign_institute').prop('disabled', true);
                    $('#institute_title').prop('disabled', true);

                }
            })

            //institute select

            $('#check_assign_institute').change(function () {
                var selectedinstituteCode = $(this).val();
                const foundinstitute = institutes.find(item => item.institute_code === selectedinstituteCode)
                const institutename = foundinstitute ? foundinstitute.institute_name : '';

                $('#institute_title').val(institutename)

                if (selectedinstituteCode) {
                    $('#check_assign_faculty').prop('disabled', false);

                    $('#check_assign_faculty').empty();

                    var filteredfaculties = institutes.filter(function (faculties) {
                        return faculties.institute_code === selectedinstituteCode;
                    });

                    $('#check_assign_project').prop('disabled', false);

                    $('#check_assign_project').empty();

                    var filteredprojects = projects.filter(function (projects) {
                        return projects.institute_code === selectedinstituteCode;
                    });

                    if (filteredfaculties.length > 0) {
                        $('#check_assign_faculty').append('<option value="" disabled>Select</option>');

                        $.each(filteredfaculties, function (index, faculties) {
                            $('#check_assign_faculty').append('<option value="' + faculties.faculty_code + '" ' + (index === 0 ? 'selected' : '') + '>' +
                                faculties.faculty_code +
                                '</option>');
                            if (index == 0) {
                                $('#faculty_title').val(filteredfaculties[0].faculty_name)
                            }
                        });

                        $('#faculty_title').prop('disabled', false);
                        get_department()
                    } else {
                        $('#check_assign_faculty').append('<option value="" disabled selected>No data found</option>');
                        $('#faculty_title').prop('disabled', true);
                    }
                    if (filteredprojects.length > 0) {
                        $('#check_assign_project').append('<option value="" disabled>Select</option>');

                        $.each(filteredprojects, function (index, projects) {
                            $('#check_assign_project').append('<option value="' + projects.project_code + '" ' + (index === 0 ? 'selected' : '') + '>' +
                                projects.project_code +
                                '</option>');
                            if (index == 0) {
                                $('#project_title').val(filteredprojects[0].project_name)
                            }
                        });

                        $('#project_title').prop('disabled', false);

                    } else {
                        $('#check_assign_project').append('<option value="" disabled selected>No data found</option>');
                        $('#project_title').prop('disabled', true);
                    }
                }
            });

            //project select

            $('#check_assign_project').change(function () {
                var selectedprojectCode = $(this).val();

                const foundproject = projects.find(item => item.project_code === selectedprojectCode)
                const projectname = foundproject ? foundproject.project_name : null;
                console.log(compname)
                $('#project_title').val(projectname)

            })

            //department select 

            $('#check_assign_department').change(function () {
                var selecteddepartCode = $(this).val();

                const founddepart = department.find(item => item.department_code === selecteddepartCode)
                const departname = founddepart ? founddepart.department_name : null;
                console.log(founddepart)
                $('#department_title').val(departname);

            });

            //funtion of get departments related to

            function get_department() {
                var selectedfacultyCode = $('#check_assign_faculty').val();

                console.log(selectedfacultyCode, "1")
                if (selectedfacultyCode) {
                    // Enable or disable main select box
                    $('#check_assign_department').prop('disabled', false);

                    // Clear main select box options
                    $('#check_assign_department').empty();
                    length = document.getElementById('myDataTable').rows.length - 3;
                    // length = $('myDataTable').dataTable().rows().count()
                    console.log(length, 'length of table')
                    console.log($(`[name="items[0][department_id]"]`).val())
                    // Enable or disable all index inputs
                    for (var i = 0; i < length; i++) {
                        $(`[name="items[${i}][department_id]"]`).prop('disabled', false);

                        // Clear options for all index inputs
                        $(`[name="items[${i}][department_id]"]`).empty();
                    }


                    var filtereddepartment = department.filter(function (department) {
                        return department.faculty_code === selectedfacultyCode;
                    });

                    console.log(filtereddepartment, "1");

                    if (filtereddepartment.length > 0) {
                        // Add default option to main select box
                        $('#check_assign_department').append('<option value="" selected>Select</option>');

                        // Add options for main select box
                        $.each(filtereddepartment, function (index, department) {
                            $('#check_assign_department').append('<option value="' + department.department_code + '">' +
                                department.department_name +
                                '</option>');
                        });

                        // Add default option to all index inputs
                        for (var i = 0; i < length; i++) {
                            $(`[name="items[${i}][department_id]"]`).append('<option value="" selected>Select</option>');

                            // Add options for all index inputs
                            $.each(filtereddepartment, function (index, department) {
                                $(`[name="items[${i}][department_id]"]`).append('<option value="' + department.department_code + '">' +
                                    department.department_name +
                                    '</option>');
                            });
                        }


                        // Enable or disable other related elements
                        $('#department_title').prop('disabled', false);
                    } else {
                        // Add disabled option to main select box
                        $('#check_assign_department').append('<option value="" disabled selected>No data found</option>');

                        // Disable other related elements
                        $('#department_title').prop('disabled', true);
                    }
                }
            }


        });  
    </script>
    @endsection