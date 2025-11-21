@extends('layout.finance_main')

{{-- @extends('layout.finance_main') --}}
@section('title', 'REQUEST FOR PURCHASE')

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

        .odd {
            display: none !important;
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
                                <form method="POST" id="" action="{{ route('request-purchase') }}">
                                    @csrf

                                    <div class="nav nav-tabs" id="nav-tab" role="tablist"
                                        style="gap: 3px; display: grid !important; grid-template-columns: 1fr 1fr 1fr 1fr 1fr 1fr 1fr !important;  border-block-start: 2px solid #343a40; padding-top: 10px; padding-bottom: 2%;">
                                        <button class="btn btn-dropbox Btn" type="submit" name="submit_type"
                                            value="save">Save</button>
                                        <button type="submit" class="btn btn-dropbox Btn" name="submit_type"
                                            value="save_as_draft">Save as
                                            Draft</button>
                                    </div>

                                    <div class="container mb-3 justify-content-center border pt-0 py-2 rounded row-with-shadow"
                                        style="border-inline: 9px solid #16365c !important;">
                                        <div class="row justify-content-center align-items-center g-2">
                                            <div class="col-md-4">
                                                <div class= "form-group">

                                                    @php
                                                        $value = DB::table('request_for_purchase')->max('rfp_no');
                                                        if (!isset($value)) {
                                                            $value = 1;
                                                        } else {
                                                            $value = $value + 1;
                                                        }
                                                    @endphp

                                                    <label class="mb-0 font-weight-bold">RFP No.</label>

                                                    <div class="input-group mb-0 form-input">
                                                        <input type="text" class="form-control custom-placeholder"
                                                            placeholder="RFP No" name="rfp_no" readonly id="form-input"
                                                            value="{{ $value }}"
                                                            style="border: 2px solid #c1c1c1;height: 32px !important;">
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-4">
                                                <div class= "form-group">

                                                    <label class="mb-0 font-weight-bold">Fetch Data by Created LOI.</label>

                                                    <div class="input-group-append">

                                                        <select class="form-select custom-select select2 fetchloi"
                                                            id="loi"
                                                            style="border: 2px solid #c1c1c1;height: 32px !important;">
                                                            <option value="" selected>--- Select LOI ---</option>
                                                            @foreach ($loi_list as $val)
                                                                <option value="{{ $val->loi_no }}">{{ $val->loi_no }}
                                                                </option>
                                                            @endforeach
                                                        </select>

                                                        <button class="btn btn-info d-lg-block ml-2" type="button"
                                                            id="loadDataBtn">
                                                            Load
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label class="mb-0 font-weight-bold">Date :</label>
                                                    <div class="input-group mb-0 form-input">
                                                        <input type="date" name="date" id="datePicker"
                                                            placeholder="Date" class="form-control"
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

                                    <div class="container mb-3 justify-content-center border pt-0 py-2 rounded row-with-shadow"
                                        style="border-inline: 9px solid #16365c !important;}">
                                        <div class="row justify-content-center align-items-center g-2">

                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label class="mb-0 font-weight-bold">Budget Year</label>
                                                    <div class="input-group mb-0 form-input">
                                                        <input type="text" class="form-control custom-placeholder"
                                                            placeholder="Budget Year" name="budget_year" id="budgetYear"
                                                            style="border: 2px solid #c1c1c1;height: 32px !important;"
                                                            value="{{ $latestBudgetYear->financial_year }}" readonly>
                                                        <input type="hidden" id="budgetYearCode" name="budget_year"
                                                            value="{{ $latestBudgetYear->financial_year_code }}">
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-4">
                                                <div class= "form-group">

                                                    <label class="mb-0 font-weight-bold">Budget Short By Rs.</label>

                                                    <div class="input-group mb-0 form-input">
                                                        <input type="text" readonly
                                                            class="form-control custom-placeholder" placeholder=""
                                                            name="budget_short_by_rs" id="result2"
                                                            style="border: 2px solid #c1c1c1;height: 32px !important;">
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                    </div>

                                    <!-- Company Code Row -->
                                    <div class="row mb-2 align-items-center border py-2 rounded row-with-shadow"
                                        style="border-block: 9px solid #16365c !important;">

                                        <div class="col-md-1" style="padding-left: 10px;padding-right: 0;">
                                            <h6 class="mb-0 font-weight-bold">Company</h6>
                                        </div>

                                        <div class="col-md-3">

                                            @php
                                                $company_list = DB::select('select * from acc_companies');
                                            @endphp

                                            <select class="form-select custom-select select2 form-select2" id="comp_code"
                                                name="company_code">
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

                                        <div class="col-md-4"
                                            style="margin-left: -9px;padding-left: 0px; padding-bottom: 4.3px;">
                                            <input type="text" placeholder="Company Title" id="company_title"
                                                class="form-control ml-1" disabled>
                                        </div>

                                        <div class="col-sm-1">
                                            <h6 class="mb-0 font-weight-bold">Status.</h6>
                                        </div>

                                        <div class="col-md-3" style="padding: 1px;" id="budgetControlDiv">
                                            <div class="input-group mb-0 form-input" style="width: 96.7%;">
                                                <input type="text" class="form-control custom-placeholder" readonly
                                                    placeholder="Budget Status" name="budget_status_by_total_cost"
                                                    id="budgetStatus" style="border: 2px solid #c1c1c1;">
                                            </div>
                                        </div>

                                        <div class="col-sm-1">
                                            <h6 class="mb-0 font-weight-bold">Expense</h6>
                                        </div>

                                        <div class="col-sm-3">
                                            <select class="form-select custom-select select2 form-select2" readonly
                                                id="group_acc_code" name="group_acc_id">
                                                <option value="">--------- Select ---------</option>
                                            </select>
                                        </div>

                                        <div class="col-md-8">
                                            <input type="text" placeholder="Expense Account Title" id="group_title"
                                                class="form-control ml-1" disabled>
                                        </div>

                                        <div class="col-sm-1 d-none" id="gl_hadig">
                                            <h6 class="mb-0 font-weight-bold">Detail Expense Account</h6>
                                        </div>

                                        <div class="col-sm-3 d-none" id="gl_acc_container">
                                            <select class="form-select custom-select select2 form-select2"
                                                id="gl_acc_code" name="gl_acc_id">
                                                <option value="" disabled>--------- Select ---------</option>
                                            </select>
                                        </div>

                                        <div class="col-md-8 d-none" id="gl_title_container">
                                            <input type="text" placeholder="Detail Expense Account Title"
                                                id="gl_title" class="form-control" disabled>
                                        </div>

                                    </div>

                                    <div class="table-responsive m-t-40">
                                        <table id="myDataTable"
                                            class="appendrowtable display nowrap table table-hover table-responsive table-striped table-bordered"
                                            style="width:100%">
                                            <thead style="color: white;background: #16365c;">

                                                <tr>
                                                    <th style="text-align:center;"> <input type="checkbox"
                                                            id="SelectAllRow">
                                                    </th>
                                                    <th>LOI No.</th>
                                                    <th>Project</th>
                                                    <th>Faculty</th>
                                                    <th>institute</th>
                                                    <th>Department</th>
                                                    <th>Description</th>
                                                    <th>Title Of Item</th>
                                                    <th>Code Of Item</th>
                                                    <th>Measurement of Unit</th>
                                                    <th>Fixed Assets Tag No</th>
                                                    <th>Brand</th>
                                                    <th>Item Specification</th>
                                                    <th>Total Qty</th>
                                                    <th>Qty Available in Store</th>
                                                    <th>Required Qty</th>
                                                    <th>Price of Last Item Purchased/Repaired</th>
                                                    <th>Total Cost by Last Item Purchased/Repaired</th>
                                                    <th>Budget Available</th>
                                                    <th id="budget_status_th" style="">Budget Status</th>
                                                    <th class="checkbox-th">
                                                        Verified by Store
                                                    </th>
                                                    <th>Approved/Reject by Admin
                                                    </th>
                                                    <th>Reasons in case of rejection and in case of approval when budget is
                                                        not
                                                        available
                                                    </th>
                                                </tr>

                                            </thead>
                                            <tbody>

                                            </tbody>
                                            <tfoot style="color: white;background: #333f4f;">
                                                <tr>
                                                    <th>Total</th>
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
                                                    <th id="totalInput1"></th>
                                                    <th id="totalInput2"></th>
                                                    <th></th>
                                                    <th id="totalInput3"></th>
                                                    <th id="totalInput4"></th>
                                                    <th id="totalInput5"></th>
                                                    <th id="budget_status_tft_th" style=""></th>
                                                    <th></th>
                                                    <th></th>
                                                    <th></th>
                                                </tr>
                                            </tfoot>
                                        </table>

                                        <button type="button" id="deleteSelected" class="btn btn-dribbble"><svg
                                                xmlns="http://www.w3.org/2000/svg" style="margin-right: 3px;"
                                                width="16" height="16" fill="currentColor" class="bi bi-trash"
                                                viewBox="0 0 16 16">
                                                <path
                                                    d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5Zm2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5Zm3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0V6Z" />
                                                <path
                                                    d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1v1ZM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4H4.118ZM2.5 3h11V2h-11v1Z" />
                                            </svg>Delete
                                        </button>

                                        <button type="button" id="toggleEditModeBtn" class="btn btn-primary"><svg
                                                xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                                fill="currentColor" class="bi bi-pencil-square" viewBox="0 0 16 16">
                                                <path
                                                    d="M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z" />
                                                <path fill-rule="evenodd"
                                                    d="M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5z" />
                                            </svg> Edit</button>

                                        <input type="hidden" name="totalInput1" id="totalInput11">
                                        <input type="hidden" name="totalInput2" id="totalInput22">
                                        <input type="hidden" name="totalInput3" id="totalInput33">
                                        <input type="hidden" name="totalInput4" id="totalInput44">
                                        <input type="hidden" name="totalInput5" id="totalInput55">
                                    </div>

                                </form>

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

                    <div class="modal-body modal-dialog-scrollable" style="background: #dee2e6;">
                        <div class="container-fluid">
                            <button id="myButtonControlID" class="btn btn-primary">Export Excel</button>
                            <div class="table-responsive" id="divTableDataHolder">
                                <table id="loiDetailsTable"
                                    class="display nowrap table table-hover table-responsive table-striped table-bordered">
                                    <thead>
                                        <tr>
                                            <th>LOI No.</th>
                                            <th>Project Name</th>
                                            <th>Faculty Name</th>
                                            <th>Institute Name</th>
                                            <th>Department Name</th>
                                            <th>Description</th>
                                            <th>Title Of Item</th>
                                            <th>Code Of Item</th>
                                            <th>Measurement of Unit</th>
                                            <th>Fixed Assets Tag No</th>
                                            <th>Brand</th>
                                            <th>Item Specification</th>
                                            <th>Total Qty</th>
                                            <th>Qty Available in Store</th>
                                            <th>Required Qty</th>
                                            <th>Price of Last Item Purchased/Repaired</th>
                                            <th>Total Cost by Last Item Purchased/Repaired</th>
                                            <th>Budget Available</th>
                                            <th>Budget Status</th>
                                            <th>Verified by Store</th>
                                            <th>Approved/Reject by Admin</th>
                                            <th>Reasons rejection</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        {{-- dynamic data    --}}

                                    </tbody>
                                </table>

                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">

                    </div>
                </div>
            </div>
        </div>
        <!-- /.modal -->

    </div>

@endsection


@section('script')

    {{-- <script src="{{ asset('assets/node_modules/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js') }}"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.flash.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.print.min.js"></script> --}}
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


    <script type="text/javascript">
        $("#export_pdf").click(function() {
            html2canvas($('#loiDetailsTable')[0]).then(function(canvas) {
                var imgData = canvas.toDataURL('image/png');
                var imgWidth = 210; // A4 width in mm
                var pageHeight = 297; // A4 height in mm
                var imgHeight = canvas.height * imgWidth / canvas.width;
                var heightLeft = imgHeight;
                var doc = new pdfMake.createPdf({
                    pageSize: 'A4',
                    pageOrientation: 'landscape',
                    content: [{
                        image: imgData,
                        width: imgWidth,
                        height: imgHeight
                    }]
                });
                doc.download("table_data.pdf");
            });
        });
    </script>

    <script>
        $(document).ready(function() {

            $("#myButtonControlID").click(function(e) {
                // Add CSS styles to the HTML table to display gridlines
                $('div[id$=divTableDataHolder] table').css('border-collapse', 'collapse');
                $('div[id$=divTableDataHolder] th, div[id$=divTableDataHolder] td').css('border',
                    '1px solid #000');

                // Open the HTML content in a new Excel window
                var tableHtml = $('div[id$=divTableDataHolder]').html();
                var excelData = 'data:application/vnd.ms-excel,' + encodeURIComponent(tableHtml);
                window.open(excelData);

                e.preventDefault();
            });
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var today = new Date().toISOString().split('T')[0];
            document.getElementById('datePicker').value = today;
        });

        $(document).ready(function() {

            $('#closeModalBtn').click(function() {
                $('#modal-xl').modal('hide');
            });

            function fetchData() {
                $.ajax({
                    url: '/get-request-for-purchase-data',
                    type: 'GET',
                    success: function(response) {
                        var titleData = response.titleData;

                        if (titleData) {
                            var cardHtml = `
                            <div class="card">
                                <h4 class="card-title" style="text-align: center; padding: 4px; margin-bottom: 4px; font-size: larger; margin-top: 4px; font-weight: 700;">
                                    LOI No: ${titleData.loi_no}
                                </h4>
                                <div class="card-body" style="border-top: 1px solid #9a9a9a; padding: 5px 8px 11px 8px;">
                                    <h5 style="color: #0074c7; margin-bottom: 4px;" class="card-title">Institute Name: </h5>
                                    <h6 class="card-title" style="margin-bottom: 0px;">${titleData.institute_name}</h6>
                                    <div style="text-align: center;">
                                        <span type="button" style="padding: 1px 12px 1px 12px;" class="btn btn-primary view-details-btn" data-loi="${titleData.loi_no}">View</span>
                                    </div>
                                </div>
                            </div>
                        `;
                            $('#cardContainer').append(cardHtml);
                        } else {
                            console.log("No data found.");
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error(xhr.status + ': ' + xhr.statusText);
                        console.error('Error:', error);
                        alert('Error fetching document. Please try again later.');
                    }
                });
            }

            function fetchDetailsForLOINo(loiNo) {
                $.ajax({
                    url: '/get-details-for-loi-no',
                    type: 'post',
                    data: {
                        '_token': '{{ csrf_token() }}',
                        loi_no: loiNo
                    },
                    success: function(response) {
                        var loiDetails = response.loiDetails;
                        var tbody = $('#loiDetailsTable tbody');
                        tbody.empty();

                        loiDetails.forEach(function(item) {
                            var verificationStatus = item.verification_by_store == 1 ?
                                'Verified' : 'Unverified';
                            var row = $('<tr>');

                            row.append(
                                $('<td>').text(item.loi_no || 'null'),
                                $('<td>').text(item.project_name || 'null'),
                                $('<td>').text(item.faculty_name || 'null'),
                                $('<td>').text(item.institute_name || 'null'),
                                $('<td>').text(item.department_name || 'null'),
                                $('<td>').text(item.description || 'null'),
                                $('<td>').text(item.item || 'null'),
                                $('<td>').text(item.item_code || 'null'),
                                $('<td>').text(item.measurement_name || 'null'),
                                $('<td>').text(item.fixed_assets_tag_no || 'null'),
                                $('<td>').text(item.brand || 'null'),
                                $('<td>').text(item.item_specification || 'null'),
                                $('<td>').text(item.total_qty || 'null'),
                                $('<td>').text(item.qty_available_in_store || 'null'),
                                $('<td>').text(item.required_qty || 'null'),
                                $('<td>').text(item.price_of_last_item_purchased || 'null'),
                                $('<td>').text(item.total_cost_by_last_item_purchased ||
                                    'null'),
                                $('<td>').text(item.budget_available || 'null'),
                                $('<td>').text(item.budget_status_by_item || 'null'),
                                $('<td>').text(verificationStatus),
                                $('<td>').text(item.approval_status_name || 'null'),
                                $('<td>').text(item.reject_reason || 'null')
                            );

                            tbody.append(row);
                        });

                        $('#modal-xl').modal('show');
                    },
                    error: function(xhr, status, error) {
                        console.error(xhr.status + ': ' + xhr.statusText);
                        console.error('Error:', error);
                        alert('Error fetching data. Please try again later.');
                    }
                });
            }

            fetchData();

            $(document).on('click', '.view-details-btn', function() {
                var loiNo = $(this).data('loi');
                $('#modalLoiNo').text(loiNo);
                fetchDetailsForLOINo(loiNo);
            });
        });
    </script>


    <script>
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $(document).ready(function() {
            updateTotals();
            $("#myDataTable tfoot tr th:nth-child(14)").text("");
            $("#myDataTable tfoot tr th:nth-child(15)").text("");
            $("#myDataTable tfoot tr th:nth-child(17)").text("");
            $("#myDataTable tfoot tr th:nth-child(18)").text("");
            $("#myDataTable tfoot tr th:nth-child(19)").text("");

            $('#group_acc_code').change(function(e) {
                e.preventDefault();
                var groupAccountCode = $(this).val();
                var loiNo = $('#loi').val();

                if (groupAccountCode === 'HUBGGA0006') {
                    $("#fixed_assets_th").show();
                    $("#fixed_assets_td").show();
                    $("#fixed_assets_tft_th").show();

                } else {
                    $("#fixed_assets_th").hide();
                    $("#fixed_assets_td").hide();
                    $("#fixed_assets_tft_th").hide();
                }

                var selectedGroupAccountCodes = ['BGCE0001'];
                var companyCode = $('#comp_code').val();

                var selectedOption = $(this).find(':selected');
                var groupTitle = selectedOption.text().trim().split('-')[0].trim();
                $('#group_title').val(groupTitle).prop('disabled', true);

                if (selectedGroupAccountCodes.includes(groupAccountCode)) {

                    $("#gl_hadig, #gl_acc_container, #gl_title_container").removeClass('d-none');

                    $("#gl_acc_code").select2({});

                    $.ajax({
                        url: "{{ route('letter-ofIndent-getDetailExpenseAccounts') }}",
                        method: "POST",
                        data: {
                            'company_code': companyCode,
                            'group_account_code': groupAccountCode,
                            'loi_no': loiNo
                        },
                        success: function(data) {
                            $("#gl_acc_code").html(data.glAccounts);
                            if (data.seletedname) {
                                $('#gl_title').val(data.seletedname).prop('disabled', true);

                            }
                        }
                    });
                } else {
                    $("#gl_hadig, #gl_acc_container, #gl_title_container").addClass('d-none');
                    $("#gl_acc_code").html('<option value="">--------- Select ---------</option>').trigger(
                        'change');

                }
            });

            $('#gl_acc_code').change(function() {
                var selectedOption = $(this).find(':selected');
                var groupTitle = selectedOption.text().trim().split('-')[0].trim();
                $('#gl_title').val(groupTitle).prop('disabled', true);
            });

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

            var previousData = {
                company_code: null,
                group_acc_id: null,
                gl_acc_id: null
            };

            var selectedLoiNos = [];

            function loadData() {

                var loiNo = $('#loi').val();

                count = $('.appendrowtable tbody tr').length - 1;

                if (selectedLoiNos.includes(loiNo)) {
                    swal.fire('Oops!', 'This loi_no has already been selected!', 'error');
                    return;
                } else {
                    $('#loadDataBtn').prop('disabled', false);
                }

                // Store previous data
                var prevCompCode = previousData.company_code;
                var prevGroupAccCode = previousData.group_acc_id;
                var prevGlAccCode = previousData.gl_acc_id;

                selectedLoiNos.push(loiNo);

                $.ajax({
                    url: "{{ route('fetchDataByLoiNo') }}",
                    type: 'POST',
                    dataType: 'JSON',
                    data: {
                        'count': count,
                        loi_no: loiNo
                    },

                    success: function(data) {
                        console.log(data, 'urgent')
                        var changedValues = [];
                        if (prevCompCode !== null && prevCompCode !== data.letter_of_indent
                            .company_code) {
                            changedValues.push('Company');
                        }
                        if (prevGroupAccCode !== null && prevGroupAccCode !== data.letter_of_indent
                            .group_acc_id) {
                            changedValues.push('Expense Account');
                        }
                        if (prevGlAccCode !== null && prevGlAccCode !== data.letter_of_indent
                            .gl_acc_id) {
                            changedValues.push('Detail Expense Account');
                        }

                        if (changedValues.length > 0) {
                            var alertMessage =
                                'The following values have changed compared to previous loi_no selections: ' +
                                changedValues.join(', ') + '. Cannot load data.';

                            swal.fire({
                                title: 'Warning!',
                                text: alertMessage,
                                icon: 'warning',
                                confirmButtonText: 'OK'
                            });

                            // previousData.company_code = null;
                            // previousData.group_acc_id = null;
                            // previousData.gl_acc_id = null;
                            return;
                        }

                        previousData.company_code = data.letter_of_indent.company_code;
                        previousData.group_acc_id = data.letter_of_indent.group_acc_id;
                        previousData.gl_acc_id = data.letter_of_indent.gl_acc_id;

                        // Append rows only if there are no changed values
                        if (changedValues.length === 0) {
                            $('.appendrowtable tbody').append(data.append_row);

                            $('.appendrowtable tbody tr').each(function(index) {

                                $('#comp_code').val(data.letter_of_indent.company_code).trigger(
                                    'change');

                                var $selectProject = $('#proj_lst' + loiNo + index);
                                $selectProject.select2();
                                var projectId = data.letter_of_indent.products[index]
                                    .project_id;
                                if (projectId) {
                                    $selectProject.val(projectId).trigger('change');
                                } else {
                                    console.log('Project not found');
                                }

                                var $selectFaculty = $('#fac_lst' + loiNo + index);
                                $selectFaculty.select2();
                                var facultyId = data.letter_of_indent.products[index]
                                    .faculty_id;

                                if (facultyId) {
                                    $selectFaculty.val(facultyId).trigger('change');
                                } else {
                                    console.log('Faculty not found');
                                }

                                var $selectInstitute = $('#inst_lst' + loiNo + index);
                                $selectInstitute.select2();
                                var instituteId = data.letter_of_indent.products[index]
                                    .institute_id;

                                if (instituteId) {
                                    $selectInstitute.val(instituteId).trigger('change');
                                } else {
                                    console.log('Institute not found');
                                }

                                var $selectDepartment = $('#dpt_lst' + loiNo + index);
                                $selectDepartment.select2();
                                var departmentId = data.letter_of_indent.products[index]
                                    .department_id;

                                if (departmentId) {
                                    $selectDepartment.val(departmentId).trigger('change');
                                } else {
                                    console.log('Department not found');
                                }

                                $('#searchInput' + loiNo + index).autocomplete({
                                    source: data.suggestions,
                                    minLength: 1,
                                    select: function(event, ui) {
                                        var selectedItem = ui.item.value;
                                        var selectedItemId = data.itemDetails
                                            .find(item => item.item ===
                                                selectedItem).item_code;

                                        $.ajax({
                                            type: 'POST',
                                            url: "{{ route('letter-ofIndent-getMeasurementUnitCode') }}",
                                            data: {
                                                'selectedItem': selectedItem
                                            },
                                            dataType: 'json',
                                            success: function(
                                                response) {
                                                $('#itemCode' + loiNo +
                                                    index).val(
                                                    selectedItemId
                                                );

                                                $('#measurementUnitCode' +
                                                    loiNo +
                                                    index).val(
                                                    response
                                                    .measurement_unit_code
                                                );
                                            },
                                            error: function(xhr, status,
                                                error) {
                                                console.error(
                                                    error);
                                            }
                                        });
                                    }
                                });

                            });
                        }

                    },
                    error: function(xhr, status, error) {
                        console.error(error);
                    }
                });
            }

            var readonlyState = {};

            function toggleReadonly() {

                $('tbody input.expened-text, tbody input.form-control, tbody input.input-box').each(function() {
                    var inputId = $(this).attr('id');
                    if (!(inputId in readonlyState)) {
                        readonlyState[inputId] = true;
                    }
                    $(this).prop('readonly', readonlyState[inputId]);
                });

                $('tbody .select2').each(function() {
                    var selectId = $(this).attr('id');
                    if (!(selectId in readonlyState)) {
                        readonlyState[selectId] = true;
                    }
                    $(this).prop('readonly', readonlyState[selectId]);
                });

                // Uncomment this block if you have checkboxes inside tbody
                // $('tbody .deleteRowbyCheckbox').each(function() {
                //     var checkboxId = $(this).attr('id');
                //     if (!(checkboxId in readonlyState)) {
                //         readonlyState[checkboxId] = true; // Initialize the state to true
                //     }
                //     $(this).prop('disabled', readonlyState[checkboxId]);
                // });
            }

            $('#loadDataBtn').on('click', function() {
                loadData();
                setTimeout(function() {
                    toggleReadonly();
                }, 1000);
                setTimeout(function() {
                    updateTotals();
                }, 1500);
            });

            $('#toggleEditModeBtn').on('click', function() {
                // Toggle the readonly state for all input fields and select2 elements
                for (var key in readonlyState) {
                    readonlyState[key] = !readonlyState[key];
                }
                toggleReadonly();
            });

            // Listen for changes in the select element
            $('#comp_code').change(function() {
                var selectedCompanyName = $(this).find(":selected").data('company-name');
                var selectedOption = $(this).find(':selected');
                updateDisabledInput(selectedOption, '#company_title');
                $('#titlecomp').val();
                $('#group_title').val('');
                $('#gl_title').val('');

                if ($(this).val() === '') {
                    $('.titlecomp').text('');
                } else {
                    $('.titlecomp').text(selectedCompanyName);
                }

                var companyCode = $(this).val();
                var loiNo = $('#loi').val();

                $.ajax({
                    url: "{{ url('/letter/indent/group-acc/by-company') }}",
                    method: "POST",
                    data: {
                        'company_code': companyCode,
                        'loi_no': loiNo
                    },
                    success: function(data) {
                        $("#group_acc_code").html(data.groupAccounts);
                        if (data.seletedvalue) {
                            $('#group_title').val(data.seletedvalue).prop('disabled', true);
                            var groupAccountCode = $("#group_acc_code").val();
                            var loiNo = $('#loi').val();

                            // if (groupAccountCode === 'HUBGGA0006') {
                            //     $("#fixed_assets_th").show();
                            //     $("#fixed_assets_td").show();
                            //     $("#fixed_assets_tft_th").show();

                            // } else {
                            //     $("#fixed_assets_th").hide();
                            //     $("#fixed_assets_td").hide();
                            //     $("#fixed_assets_tft_th").hide();
                            // }
                            var selectedGroupAccountCodes = ['BGCE0001'];
                            var companyCode = $('#comp_code').val();
                            if (selectedGroupAccountCodes.includes(groupAccountCode)) {

                                $("#gl_hadig, #gl_acc_container, #gl_title_container")
                                    .removeClass('d-none');

                                $("#gl_acc_code").select2({});

                                $.ajax({
                                    url: "{{ route('letter-ofIndent-getDetailExpenseAccounts') }}",
                                    method: "POST",
                                    data: {
                                        'company_code': companyCode,
                                        'group_account_code': groupAccountCode,
                                        'loi_no': loiNo
                                    },
                                    success: function(data) {
                                        $("#gl_acc_code").html(data.glAccounts);
                                        if (data.seletedname) {
                                            $('#gl_title').val(data.seletedname)
                                                .prop('disabled', true);

                                        }
                                    }
                                });
                            } else {
                                $("#gl_hadig, #gl_acc_container, #gl_title_container").addClass(
                                    'd-none');

                                // $("#gl_acc_code").select2('destroy');
                                $("#gl_acc_code").html(
                                        '<option value="">--------- Select ---------</option>')
                                    .trigger(
                                        'change');
                            }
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

            function ApprovalStatusOptions() {
                $.ajax({
                    url: "{{ route('letter-ofIndent-get-approval-status') }}",
                    type: 'GET',
                    success: function(response) {
                        $('#appvl_code').empty();
                        $('#appvl_code').append(response);
                    },
                    error: function(xhr, status, error) {
                        console.error(xhr.responseText);
                    }
                });
            }

            ApprovalStatusOptions();

            function calculateDifferenceAndUpdate() {
                const budgetShort1Element = document.querySelector("#myDataTable tfoot tr th:nth-child(18)");
                const budgetShort2Element = document.querySelector("#myDataTable tfoot tr th:nth-child(19)");
                const result2Input = document.getElementById('result2');

                function calculateDifference() {
                    const budgetShort1Text = budgetShort1Element.textContent.trim();
                    const budgetShort2Text = budgetShort2Element.textContent.trim();

                    const budgetShort1 = parseFloat(budgetShort1Text);
                    const budgetShort2 = parseFloat(budgetShort2Text);

                    // Calculate difference and update input field
                    if (!isNaN(budgetShort1) && !isNaN(budgetShort2)) {
                        const difference = budgetShort2 - budgetShort1;
                        result2Input.value = difference < 0 ? difference : "";
                    } else {
                        result2Input.value = "";
                    }
                }

                calculateDifference();

                const observer = new MutationObserver(calculateDifference);
                const config = {
                    childList: true,
                    subtree: true,
                    characterData: true
                };

                observer.observe(budgetShort1Element, config);
                observer.observe(budgetShort2Element, config);
            }

            // Call the function whenever necessary
            calculateDifferenceAndUpdate();

            function updateBudgetStatus() {
                const budgetValue1 = parseFloat(document.querySelector("#myDataTable tfoot tr th:nth-child(18)")
                    .textContent
                    .trim());
                const budgetValue2 = parseFloat(document.querySelector("#myDataTable tfoot tr th:nth-child(19)")
                    .textContent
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
                const targetNode1 = document.querySelector("#myDataTable tfoot tr th:nth-child(18)");
                const targetNode2 = document.querySelector("#myDataTable tfoot tr th:nth-child(19)");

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

            function updateResult(inputId) {
                const value1 = parseInt(document.getElementById('input1' + inputId).value) || 0;
                const value2 = parseInt(document.getElementById('input2' + inputId).value) || 0;
                const value3 = parseInt(document.getElementById('input3' + inputId).value) || 0;
                const result = value1 - value2;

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

                // Update totals based on input field values
                $("#myDataTable tbody tr").each(function() {
                    totalInput1 += parseInt($(this).find(".input1").val()) || 0;
                    totalInput2 += parseInt($(this).find(".input2").val()) || 0;
                    totalInput3 += parseInt($(this).find(".input3").val()) || 0;
                    totalInput4 += parseInt($(this).find(".input4").val()) || 0;
                    totalInput5 += parseInt($(this).find(".input5").val()) || 0;
                });

                // Set the values of hidden inputs with the calculated totals
                document.getElementById("totalInput11").value = totalInput1;
                document.getElementById("totalInput22").value = totalInput2;
                document.getElementById("totalInput33").value = totalInput3;
                document.getElementById("totalInput44").value = totalInput4;
                document.getElementById("totalInput55").value = totalInput5;

                // Update the total values in the table footer
                $("#myDataTable tfoot tr th:nth-child(14)").text(totalInput1);
                $("#myDataTable tfoot tr th:nth-child(15)").text(totalInput2);
                $("#myDataTable tfoot tr th:nth-child(17)").text(totalInput3);
                $("#myDataTable tfoot tr th:nth-child(18)").text(totalInput4);
                $("#myDataTable tfoot tr th:nth-child(19)").text(totalInput5);
            }

            // Update totals after keyup events on specified input fields
            $(document).on('keyup', '.input1, .input2, .input3, .input4, .input5', function(e) {
                updateTotals();
                calculateDifferenceAndUpdate();
            });

            $(document).on('keyup', '.input1, .input2, .input3, .input5', function(e) {
                $id = $(this).attr('inputattr');

                updateResult($id);
                checkAvailability($id);
            });

            $(document).on('keyup', '.input4, .input5', function(e) {
                $id = $(this).attr('inputattr');
                checkAvailability($id);
            });

            $('#SelectAllRow').change(function() {
                $('.deleteRowbyCheckbox').prop('checked', $(this).prop('checked'));
            });

            $('#deleteSelected').on('click', function() {
                const selectedRows = $('.deleteRowbyCheckbox:checked');
                selectedRows.closest('tr').remove();
                $('#SelectAllRow').prop('checked', false);
                updateTotals();
            });

            // document.getElementById('selectAllCheckbox').addEventListener('change', function() {
            //     const checkboxes = document.querySelectorAll('.row-checkbox');
            //     checkboxes.forEach(function(checkbox) {
            //         checkbox.checked = document.getElementById('selectAllCheckbox').checked;
            //     });
            // });

            $('#myDataTable').DataTable({
                dom: 'r',
                ordering: false, // Disable sorting if needed
            });

            $('#searchInput').on('keyup', function() {
                var selectedItem = $(this).val().trim();
                if (selectedItem === '') {
                    $('#measurementUnitCode').val('');
                }
            });

            $('#project_code').change(function() {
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

            $('#i_code').change(function() {
                var selectedOption = $(this).find(':selected');
                var instituteCode = selectedOption.val();

                $.ajax({
                    url: "{{ url('/letter/indent/getfacultybyinstitute') }}",
                    method: "POST",
                    data: {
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
