{{-- @extends('layout.main') --}}

@extends('layout.finance_main')
@section('title', 'Proposed Annual Budget For Students Hostel Fee Income')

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

        .dept_selectopt {
            display: none;
        }

        span.select2.select2-container.select2-container--default {
            width: 220px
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
            font-size: 14px;
            font-weight: 500;
            vertical-align: middle !important;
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

        td {
            font-weight: 500;
            font-size: 12px !important;
        }

        th {
            font-weight: 500;
            font-size: 11px !important;
        }

        .capitalize-text {
            text-transform: capitalize;
        }

        .hidecolumn {
            display: none !important;
        }
    </style>

    <div class="card mt-lg-n5">

        <div class="card-body">

            <div class="form-head mb-2 text-center">
                <div class="white-box p-1">
                    <h4>BUDGET MANAGEMENT SYSTEM</h4>
                    <h4>Hamdard University</h4>
                    <h4>@yield('title')</h4>
                </div>
            </div>

            @if (session()->has('status'))
                <div class="row" style="margin-top: 8px !important;">
                    <div class="col-md-12">
                        <div class="alert alert-success">
                            {{ session()->get('status') }}
                        </div>
                    </div>
                </div>
            @endif

            <div class="">

                <div class="nav nav-tabs" id="nav-tab" role="tablist"
                    style="gap: 3px; display: grid !important; grid-template-columns: 1fr 1fr 1fr 1fr 1fr 1fr 1fr !important;  border-block-start: 2px solid #343a40; padding-top: 10px; padding-bottom: 2%;">
                    <button type="button" id="create_form" class="button nav-link button btn-clr">Create New</button>
                    <button type="submit" class="btn btn-dropbox btn-clr" id="save" name="submit_type"
                        value="save">Update</button>
                </div>

                @if (session()->has('error'))
                    <div class="row" style="margin-top: 8px !important;">
                        <div class="col-md-12">
                            <div class="alert alert-danger">
                                {{ session()->get('error') }}
                            </div>
                        </div>
                    </div>
                @endif

                <form id="proposed_annual_budget_students_hostel">
                    @csrf

                    <input type="hidden" name="saved_as" id="saved_as" value=''>
                    {{-- <input type="hidden" name="total_amount" id="total_amount" value='0'> --}}

                    <div class="form">
                        <div class="container mb-3 justify-content-center border pt-0 py-2 rounded row-with-shadow"
                            style="border-inline: 9px solid #16365c !important; } ">
                            <div class="row justify-content-center align-items-center g-2">

                                <div class="col-md-1 mt-4">
                                    <div class="form-group">

                                        <a href="/acc/proposedannualbudget/students-hostel/pdf/{{ $pabshi[0]->pabsh_id }}"
                                            target="_blank">
                                            <i style="color: #3a825f; font-size: 25px;" class="fas fa-print mr-4"></i>
                                        </a>
                                    </div>
                                </div>

                                <div class="col-md-2">
                                    <div class="form-group">

                                        <label class="mb-0 font-weight-bold">PABSH No.</label>

                                        <div class="input-group mb-0 form-input">
                                            <input type="text" class="form-control custom-placeholder"
                                                placeholder="PABSH No" name="pabsh_id" readonly id="pabsh_id"
                                                value="{{ $pabshi[0]->pabsh_id }}"
                                                style="border: 2px solid #c1c1c1;height: 32px !important; font-weight: 700;font-size: 20px !important;">
                                        </div>
                                    </div>
                                </div>

                            </div>

                        </div>

                    </div>

                    {{-- <div class="row mb-2 align-items-center border py-2 rounded row-with-shadow"
                        style="border-block: 9px solid #16365c !important;">

                        <div class="col-sm-3">
                            <h6 class="mb-0 font-weight-bold" style="text-align: right;">Fee Increment Fall Rate %
                            </h6>
                        </div>

                        <div class="col-sm-2">
                            <input type="number" class="expened-text check_fall_rate" id="check_fall_rate">
                        </div>

                        <div class="col-sm-3">
                            <h6 class="mb-0 font-weight-bold" style="text-align: right;">Fee Increment Spring Rate %
                            </h6>
                        </div>

                        <div class="col-sm-2">
                            <input type="number" class="expened-text" id="check_spring_rate">
                        </div>

                    </div> --}}

                    <div class="card show_table">

                        <div class="table-responsive m-t-40">
                            <table id="myDataTable"
                                class="appendrowtable display nowrap table table-hover table-striped table-bordered"
                                style="width:100%">

                                <thead
                                    style="color: white;background-color: #16365c; position: sticky !important;top: 0px;">
                                    <tr>
                                    <tr>
                                        <th class="text-center" colspan="12"
                                            style="background-color: #333f4f;color:white;font-size: 12px;">
                                            Estimated Student Hostel Fee</th>
                                    </tr>
                                    <th class="header_sticky" style="text-align:center;"> <input type="checkbox"
                                            id="SelectAllRow"></th>
                                    <th class="header_sticky">Hostel Fee Type</th>
                                    <th class="header_sticky">Total No. Of Beds</th>
                                    <th class="header_sticky">Per Month</th>
                                    <th class="header_sticky">No. of Exist Std / Beds</th>
                                    <th class="header_sticky">No. of New Intake</th>
                                    <th class="header_sticky">Total No. of Students</th>
                                    <th class="header_sticky">Budgeted Income Exist Students Per Month</th>
                                    <th class="header_sticky">Budgeted Income New Students Per Month</th>
                                    <th class="header_sticky">Total Budgeted Income Per Month</th>
                                    <th class="header_sticky">Budgeted Months</th>
                                    <th class="header_sticky">Budgeted Income Per Annual</th>
                                    </tr>
                                </thead>

                                @php
                                    $row_index = 0;
                                    $row_index++;
                                    $per_month = 0;
                                    $no_of_exist_std = 0;
                                    $no_of_new_intake = 0;
                                    $total_no_of_std = 0;
                                    $budget_income_new_std = 0;
                                    $budget_income_exist_std = 0;
                                    $total_budget_income = 0;
                                    $budget_month = 0;
                                    $budget_income = 0;
                                    $total_no_of_beds = 0;
                                @endphp

                                <input type="hidden" value="{{ $row_index }}" id="rowIndex">

                                <tbody>
                                    @foreach ($pabshi as $key => $item)
                                        @php
                                            $per_month += $item->per_month;
                                            $no_of_exist_std += $item->no_of_exist_std;
                                            $no_of_new_intake += $item->no_of_new_intake;
                                            $total_no_of_std += $item->total_no_of_std;
                                            $budget_income_exist_std += $item->budget_income_exist_std;
                                            $budget_income_new_std += $item->budget_income_new_std;
                                            $total_budget_income += $item->total_budget_income;
                                            $budget_month += $item->budget_month;
                                            $budget_income += $item->budget_income;
                                            $total_no_of_beds += $item->total_no_of_beds;
                                        @endphp

                                        <tr data-id="{{ ++$key }}">
                                            <td style="text-align:center;padding: 18px;">
                                                <input type="checkbox" class="deleteRowbyCheckbox"
                                                    value="{{ $item->id }}">
                                            </td>

                                            <input type="hidden" value="{{ $item->id }}"
                                                name="items[{{ $key }}][pabsh_id]">

                                            <input type="hidden" name="parent_id" value="{{ $item->pabsh_id }}">

                                            <td align="center">
                                                <input type="text" name="items[{{ $key }}][fee_type]"
                                                    id="fee_type_{{ $key }}" row_index="{{ $key }}"
                                                    data-id="{{ $key }}" value="{{ $item->fee_type }}"
                                                    class="expened-text fee_type calculate">
                                            </td>

                                            <td align="center">
                                                <input type="number" name="items[{{ $key }}][total_no_of_beds]"
                                                    id="total_no_of_beds_{{ $key }}"
                                                    row_index="{{ $key }}" data-id="{{ $key }}"
                                                    value="{{ $item->total_no_of_beds }}"
                                                    class="expened-text total_no_of_beds calculate">
                                            </td>

                                            <td align="center">
                                                <input type="number" name="items[{{ $key }}][per_month]"
                                                    id="per_month_{{ $key }}" row_index="{{ $key }}"
                                                    data-id="{{ $key }}" value="{{ $item->per_month }}"
                                                    class="expened-text per_month calculate">
                                            </td>

                                            <td align="center">
                                                <input type="number" name="items[{{ $key }}][no_of_exist_std]"
                                                    id="no_of_exist_std_{{ $key }}"
                                                    row_index="{{ $key }}" data-id="{{ $key }}"
                                                    value="{{ $item->no_of_exist_std }}"
                                                    class="expened-text no_of_exist_std calculate">
                                            </td>

                                            <td align="center">
                                                <input type="number" name="items[{{ $key }}][no_of_new_intake]"
                                                    id="no_of_new_intake_{{ $key }}"
                                                    row_index="{{ $key }}" data-id="{{ $key }}"
                                                    value="{{ $item->no_of_new_intake }}"
                                                    class="expened-text no_of_new_intake calculate">
                                            </td>

                                            <td align="center">
                                                <input type="number" name="items[{{ $key }}][total_no_of_std]"
                                                    id="total_no_of_std_{{ $key }}"
                                                    row_index="{{ $key }}" data-id="{{ $key }}"
                                                    value="{{ $item->total_no_of_std }}"
                                                    class="expened-text total_no_of_std calculate" readonly>
                                            </td>

                                            <td align="center">
                                                <input type="number"
                                                    name="items[{{ $key }}][budget_income_exist_std]"
                                                    id="budget_income_exist_std_{{ $key }}"
                                                    row_index="{{ $key }}" data-id="{{ $key }}"
                                                    value="{{ $item->budget_income_exist_std }}"
                                                    class="expened-text budget_income_exist_std calculate" readonly>
                                            </td>

                                            <td align="center">
                                                <input type="number"
                                                    name="items[{{ $key }}][budget_income_new_std]"
                                                    id="budget_income_new_std_{{ $key }}"
                                                    row_index="{{ $key }}" data-id="{{ $key }}"
                                                    value="{{ $item->budget_income_new_std }}"
                                                    class="expened-text budget_income_new_std calculate" readonly>
                                            </td>

                                            <td align="center">
                                                <input type="number"
                                                    name="items[{{ $key }}][total_budget_income]"
                                                    id="total_budget_income_{{ $key }}"
                                                    row_index="{{ $key }}" data-id="{{ $key }}"
                                                    value="{{ $item->total_budget_income }}"
                                                    class="expened-text total_budget_income calculate" readonly>
                                            </td>

                                            <td align="center">
                                                <input type="number" name="items[{{ $key }}][budget_month]"
                                                    id="budget_month_{{ $key }}"
                                                    row_index="{{ $key }}" data-id="{{ $key }}"
                                                    value="{{ $item->budget_month }}"
                                                    class="expened-text budget_month calculate" readonly>
                                            </td>

                                            <td align="center">
                                                <input type="number" name="items[{{ $key }}][budget_income]"
                                                    id="budget_income_{{ $key }}"
                                                    row_index="{{ $key }}" data-id="{{ $key }}"
                                                    value="{{ $item->budget_income }}"
                                                    class="expened-text budget_income calculate">
                                            </td>

                                        </tr>
                                    @endforeach
                                </tbody>

                                <tfoot style=" color: white; background: #16365c;">
                                    <tr>
                                        <th>Total</th>
                                        <th></th>
                                        <th>{{ $total_no_of_beds }}</th>
                                        <th>{{ $per_month }}</th>
                                        <th>{{ $no_of_exist_std }}</th>
                                        <th>{{ $no_of_new_intake }}</th>
                                        <th>{{ $total_no_of_std }}</th>
                                        <th>{{ $budget_income_exist_std }}</th>
                                        <th>{{ $budget_income_new_std }}</th>
                                        <th>{{ $total_budget_income }}</th>
                                        <th>{{ $budget_month }}</th>
                                        <th>{{ $budget_income }}</th>
                                    </tr>
                                </tfoot>

                            </table>

                            <div class="btn-sec mb-lg-3">

                                <button type="button" id="addSelected" class="btn btn-skype">
                                    <svg width="16px" height="16px" viewBox="0 0 24 24" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M12 4a1 1 0 0 1 1 1v6h6a1 1 0 1 1 0 2h-6v6a1 1 0 1 1-2 0v-6H5a1 1 0 1 1 0-2h6V5a1 1 0 0 1 1-1z"
                                            fill="#ffffff" />
                                    </svg>Add Row
                                </button>

                                <button type="button" id="deleteSelected" class="btn btn-danger">
                                    <svg xmlns="http://www.w3.org/2000/svg" style="margin-right: 3px;" width="16"
                                        height="16" fill="currentColor" class="bi bi-trash" viewBox="0 0 16 16">
                                        <path
                                            d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5Zm2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5Zm3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0V6Z" />
                                        <path
                                            d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1v1ZM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4H4.118ZM2.5 3h11V2h-11v1Z" />
                                    </svg>Delete
                                </button>

                            </div>

                        </div>
                    </div>

                </form>
            </div>
        </div>

        <script>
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

            function getItems(selected) {

                var selectedValue = selected.value;

                var rowIndex = selected.name.match(/\d+/)[0];
                selectedbudgetgroup = $(`[name="items[${rowIndex}][group_of_acc]"]`).val()
                console.log(selectedbudgetgroup);

                $(`[name="items[${rowIndex}][title_of_item]"]`).empty();

                var filtered_items = items.filter(function(item) {
                    return item.budget_group_acc_code === selectedbudgetgroup;
                });

                $(`[name="items[${rowIndex}][title_of_item]"]`).append(`<option value="" disabled>Select</option>`);
                $(`[name="items[${rowIndex}][title_of_item]"]`).append(`<option value="" >Select</option>`);

                $.each(filtered_items, function(index, item) {
                    $('[name="items[' + rowIndex + '][title_of_item]"]').append('<option value="' + item.item + '">' +
                        item.item + '</option>');
                })
            }

            function getTotal(selected, index) {
                var selectedValue = selected.value;
                var rowIndex = selected.name.match(/\d+/)[0];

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
                $('#myDataTable tbody tr').each(function() {
                    // Get the quantity and per quantity budget values for the current row
                    // var quantity = parseFloat($(this).find('input[name^="items["][name$="[total_qty]"]').val()) || 0;
                    var Budget = parseFloat($(this).find('input[name^="items["][name$="[total_budget_amount]"]')
                        .val()) || 0;

                    // Calculate the row's total budget and add it to the overall total
                    var rowTotal = Budget;
                    totalBudget += rowTotal;
                });

                console.log(totalBudget, "total");
                // Update the total budget in the table footer
                // $('#totalInput1').text(totalBudget.toFixed(2));
                $('#totalInput2').html(totalBudget.toFixed(2));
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

        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11">
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script>
            function total_budget_income(id) {
                var quantity = $('#quantity_' + id).val();
                var rate = $('#rate_' + id).val();

                console.log("quantity: ", quantity, "ID: ", id);

                var totalBudgetIncome = quantity * rate;

                console.log("Total Budget Income: ", totalBudgetIncome);

                $('#budget_income_' + id).val(totalBudgetIncome);
            }

            $(document).on('keyup', '.rate', '.quantity', function() {
                var rowIndex = $(this).attr('row_index');
                total_budget_income(rowIndex);
            });

            $(document).on('keyup', '.input1', function() {
                var rowIndex = $(this).attr('row_index');
                total_budget_income(rowIndex);
            });

            $("#save").click(function() {
                $('#saved_as').val('active');
                var pabsh_id = $('#pabsh_id').val();

                var formData = new FormData($("#proposed_annual_budget_students_hostel")[0]);
                var url = "/acc/proposedannualbudget/students-hostel/update/" + pabsh_id;
                console.log(formData, 'formData');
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
                    },

                    success: function(data) {
                        if (!data.status) {
                            if (Array.isArray(data.message)) {
                                var string = data.message.join('\n');
                            } else {
                                var string = data.message;
                            }
                            swal.fire('error', string, "error");
                        }

                        if (data.status) {
                            swal.fire('Operation Successful', data.message, "success").then(function() {
                                window.location.reload();
                            });
                            // $('#save').prop('disabled', true);
                            $('#print').prop('disabled', false);
                            $('.submitted').prop('disabled', true);
                        }
                    }
                });

                return false; // avoid to execute the actual submit of the form.
            });

            //-----------------------------------------------------------------------

            function print_pdf() {

                var pabsh_id = $('#pabsh_id').val();
                // alert(pabsh_id);

                var url = '/acc/proposedannualbudget/students-hostel/pdf/' + pabsh_id;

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
                        swal.fire('Proposed Annual Budget Of Students Hostel Downloaded',
                            data.message, "success");
                        var blob = new Blob([data], {
                            type: 'application/pdf'
                        });
                        var link = document.createElement('a');
                        link.href = window.URL.createObjectURL(blob);
                        link.download = 'proposed_annual_budget_students_hostel.pdf';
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
                window.location.href = "{{ route('proposedannualbudgetstudentshostel-create') }}";
            });

            $("#view").click(function() {
                if ($('#view').html() == 'Form') {
                    // $('.form-width').remove('col-lg-10')
                    // $('.form-width').addClass('col-lg-12')
                    $('.show_table').hide()
                    $('.form').show()
                    $('#view').text('Listing')

                } else {
                    $('.form').hide()
                    $('.show_table').show()
                    $('#view').text('Form')
                }
            })

            $('#addSelected').on('click', function() {
                addNewRow();
            });

            // Function to add a new row to the table
            function addNewRow() {
                var last_serial = $('#myDataTable tbody tr').last().attr('data-id');

                // Check if last_serial is null, undefined, or 0
                if (!last_serial || last_serial == 0) {
                    var rowIndex = 1;
                } else {
                    var rowIndex = parseFloat(last_serial) + 1;
                }
                var newRow = `<tr data-id="${rowIndex}">`;

                // Step 1: Checkbox
                newRow += `
                    <td style="text-align:center;padding: 18px;">
                        <input type="checkbox" class="deleteRowbyCheckbox">
                    </td>`;

                // Step 2: Fee Type.
                newRow += `
                    <td align="center"  id="list_items_code">
                        <input type="text" name="items[${rowIndex}][fee_type]" id="fee_type_${rowIndex}" row_index="${rowIndex}" class="expened-text fee_type">
                    </td>`;

                // Step 3: Total No Of Beds
                newRow += `
                        <td align="center">
                            <input type="number" name="items[${rowIndex}][total_no_of_beds]" id="total_no_of_beds_${rowIndex}" row_index="${rowIndex}" class="expened-text total_no_of_beds">
                        </td>`;

                // Step 4: Routes Rates Per Month.
                newRow += `
                    <td align="center">
                        <input type="number" name="items[${rowIndex}][per_month]" id="per_month_${rowIndex}" row_index="${rowIndex}" class="expened-text per_month">
                    </td>`;

                // Step 5: No. Of Existing Students.
                newRow += `
                    <td align="center">
                        <input type="number" name="items[${rowIndex}][no_of_exist_std]" id="no_of_exist_std_${rowIndex}" row_index="${rowIndex}" class="expened-text no_of_exist_std">
                    </td>`;

                // Step 6: No. Of New Intake.
                newRow += `
                    <td align="center">
                        <input type="number" name="items[${rowIndex}][no_of_new_intake]" id="no_of_new_intake_${rowIndex}" row_index="${rowIndex}" class="expened-text no_of_new_intake" required>
                    </td>`;

                // Step 7: Total No. Of Students
                newRow += `
                    <td align="center">
                        <input type="number" name="items[${rowIndex}][total_no_of_std]" id="total_no_of_std_${rowIndex}" row_index="${rowIndex}" class="expened-text total_no_of_std" readonly>
                    </td>`;

                // Step 8: Budget Income Exist Students
                newRow += `
                    <td align="center">
                        <input type="number" name="items[${rowIndex}][budget_income_exist_std]" id="budget_income_exist_std_${rowIndex}" row_index="${rowIndex}" class="expened-text budget_income_exist_std" readonly>
                    </td>`;


                // Step 9: Budget Income New Students
                newRow += `
                    <td align="center">
                        <input type="number" name="items[${rowIndex}][budget_income_new_std]" id="budget_income_new_std_${rowIndex}" class="expened-text budget_income_new_std" row_index="${rowIndex}" readonly>
                    </td>`;

                // Step 10: Total Budget Income.
                newRow += `
                    <td align="center">
                        <input type="number" name="items[${rowIndex}][total_budget_income]" id="total_budget_income_${rowIndex}" row_index="${rowIndex}" class="expened-text total_budget_income" readonly>
                    </td>`;

                // Step 11: Budget Month
                newRow += `
                    <td align="center">
                        <input type="text" name="items[${rowIndex}][budget_month]" id="budget_month_${rowIndex}" row_index="${rowIndex}" class="expened-text budget_month" required>
                    </td>`;

                // Step 12: Budget Income
                newRow += `
                    <td align="center">
                        <input type="text" name="items[${rowIndex}][budget_income]" id="budget_income_${rowIndex}" row_index="${rowIndex}" class="expened-text budget_income" readonly>
                    </td>`;

                // Close the <tr> tag
                newRow += '</tr>';

                $('#myDataTable tbody').append(newRow);
                //get_department();

                // Recalculate total budget after adding a new row
                $('.select2').select2();
                console.log($('.select2').select2())
            }

            function getTotal(selected, index) {
                var selectedValue = selected.value;
                var rowIndex = selected.name.match(/\d+/)[0];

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

            function calculateTotalBudgetIncomeExist() {
                var TotalBudgetIncomeExist = 0;
                var TotalBudgetIncomenew = 0;
                var Budget = 0;
                var Budget_2 = 0;
                var Budget_3 = 0;
                var Budget_4 = 0;
                var Budget_5 = 0;
                var Budget_6 = 0;
                var Budget_7 = 0;
                var Budget_8 = 0;

                $('.budget_income_exist_std').each(function() {
                    let dataid = $(this).attr('row_index');
                    let exist_std = parseFloat($(`#no_of_exist_std_` + dataid).val()) || 0;
                    let permonth_fee = parseFloat($(`#per_month_` + dataid).val()) || 0;

                    TotalBudgetIncomeExist = Math.round(exist_std * permonth_fee);
                    $(`#budget_income_exist_std_` + dataid).val(TotalBudgetIncomeExist);
                    Budget += TotalBudgetIncomeExist;

                    let new_std = parseFloat($(`#no_of_new_intake_` + dataid).val()) || 0;
                    TotalBudgetIncomenew = Math.round(new_std * permonth_fee);
                    $(`#budget_income_new_std_` + dataid).val(TotalBudgetIncomenew);
                    Budget_5 += new_std + exist_std;
                    Budget_6 += exist_std;
                    Budget_7 += new_std;
                    Budget_8 += permonth_fee;
                    $(`#total_no_of_std_` + dataid).val(new_std + exist_std);
                    Budget_2 += TotalBudgetIncomenew;
                    let g_total = TotalBudgetIncomenew + TotalBudgetIncomeExist;
                    Budget_3 += g_total;
                    let no_ofmonths = parseFloat($(`#budget_month_` + dataid).val()) || 0;
                    g_TotalBudget = Math.round(g_total * no_ofmonths);
                    Budget_4 += g_TotalBudget;
                    $(`#total_budget_income_` + dataid).val(g_total);
                    $(`#budget_income_` + dataid).val(g_TotalBudget);

                    // a1 = $(`#total_no_of_beds_` + dataid).val();
                    // b1 = a1 - exist_std;
                    // $(`#no_of_new_intake_` + dataid).val(b1);
                });

                $('#tnoextstd').text(Budget_6);
                $('#tnonewstd').text(Budget_7);
                $('#troutepermonth').text(Budget_8);
                $('#Budgettotalnoofstds').text(Budget_5);
                $('#BudgetIncomeExistStd').text(Budget);
                $('#BudgetIncomeNewStd').text(Budget_2);
                $('#TotalBudgetnewext').text(Budget_3);
                $('#TotalBudgetedIncome').text(Budget_4);
            }

            $(document).on('keyup', '.budget_month', function() {
                var monthValue = $(this).val();
                var monthID = $(this).attr('row_index');
                var selectedYear = parseInt(monthValue.split('-')[0], 10);
                var selectedMonth = parseInt(monthValue.split('-')[1], 10);
                var targetMonth = 6; // June

                // Calculate the difference in months
                if (selectedMonth === targetMonth) {
                    monthsDifference = 12;
                } else if (selectedMonth < targetMonth) {
                    monthsDifference = (targetMonth - selectedMonth);
                } else {
                    monthsDifference = (12 - (selectedMonth - targetMonth));
                }

                //$('#budget_month_' + monthID).val(monthsDifference);
                total_annual_budget(monthID);
            });

            var department = @json($department);

            function total_annual_budget(id) {
                var monthSalary = $('#month_salary_' + id).val();
                var monthSalaryID = $('#month_salary_' + id).attr('row_index');
                var budgetMonth = $('#budget_month_' + monthSalaryID).val();

                console.log("monthSalary: ", monthSalary, monthSalaryID);

                var totalAnnualBudget = monthSalary * budgetMonth;

                console.log("Total Annual Budget: ", totalAnnualBudget);

                $('#total_annual_budget_' + monthSalaryID).val(totalAnnualBudget);
            }

            $(document).on('keyup', '.month_salary', function() {
                var monthSalaryID = $(this).attr('row_index');

                total_annual_budget(monthSalaryID);
            });

            //minus
            $(document).on('click', 'button[name^="minus"]', function() {
                var button = $(this);
                var inputId = button.attr('name').match(/\[(.*?)\]/)[1];
                var $input = $(`input[name="items[${inputId}][total_qty]"]`);

                var $value = parseInt($input.val());

                if ($value > 0) {
                    $value = $value - 1;
                    $input.val($value);
                }
            });

            //plus
            $(document).on('click', 'button[name^="plus"]', function() {
                var button = $(this);
                var inputId = button.attr('name').match(/\[(.*?)\]/)[1];
                var $input = $(`input[name="items[${inputId}][total_qty]"]`);

                var $value = parseInt($input.val());
                $value = $value + 1;

                $input.val($value);
            });

            //submit form
            $('#submit_form').click(function() {
                console.log('you click submit');
                $('#saved_as').val('active');
                $('#proposed_annual_budget_students_hostel').submit();
            })

            //date modified budget year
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

            //delete row of table
            // $('#deleteSelected').on('click', function() {

            //     var checkedCheckboxes = $('#myDataTable tbody .deleteRowbyCheckbox:checked');
            //     var totalRows = $('#myDataTable tbody tr').length;

            //     if (totalRows > 1) {
            //         checkedCheckboxes.each(function() {
            //             $(this).closest('tr').remove();
            //         });
            //     } else {
            //         // Show a message or handle the case when there's only one row
            //         alert("Cannot delete the last row.");
            //     }
            // });

            $('#deleteSelected').on('click', function() {
                var checkedCheckboxes = $('#myDataTable tbody .deleteRowbyCheckbox:checked');
                var totalRows = $('#myDataTable tbody tr').length;

                if (totalRows > 1) {
                    var ids = [];

                    checkedCheckboxes.each(function() {
                        ids.push($(this).val()); // Assuming the checkbox value is the ID
                    });
                    console.log(ids);

                    if (ids.length > 0) {
                        $.ajax({
                            url: '/acc/proposedannualbudget/students-hostel/deleterow', // Your Laravel route
                            type: 'GET',
                            data: {
                                ids: ids,
                            },

                            success: function(response) {
                                // Remove rows from the table if the server responds successfully
                                checkedCheckboxes.each(function() {
                                    $(this).closest('tr').remove();
                                });
                            },
                            error: function(xhr, status, error) {
                                // Handle error
                                //alert("An error occurred: " + error);
                            }
                        });
                    }
                } else {
                    // Show a message or handle the case when there's only one row
                    alert("Cannot delete the last row.");
                }
            });

            $(document).on('keyup', '.check_fall_rate', function() {
                var checkFallRateValue = parseFloat($(this).val());
                $('.fee_fall').each(function() {
                    let value = parseFloat($(this).val());
                    let dataid = $(this).attr('data-id');
                    let data_amount = parseFloat($(this).attr('data-amount'));

                    // Check if checkFallRateValue and value are numbers
                    if (!isNaN(checkFallRateValue) && !isNaN(value)) {
                        var incrementFeeFall = Math.round((value * checkFallRateValue) / 100);
                        let newValue = incrementFeeFall + value;

                        // Update the fee fall field
                        $(`#fee_fall_` + dataid).val(newValue);

                        // Calculate the new total fee fall value
                        let exist_std_fall = parseFloat($(`#exist_std_fall_` + dataid).val());
                        var incrementFeeFall_1 = Math.round(newValue * exist_std_fall);
                        $(`#total_fee_fall_` + dataid).val(incrementFeeFall_1);

                        // Calculate the grand total fee
                        var total_fallfee = parseFloat($(`#total_fee_fall_` + dataid).val());
                        var total_springfee = parseFloat($(`#total_fee_spring_` + dataid).val());
                        var total_fall_spring = Math.round(total_fallfee + total_springfee);
                        $(`#grand_total_fee_` + dataid).val(total_fall_spring);

                    } else {
                        // If either value is NaN, reset to the original data amount
                        $(`#fee_fall_` + dataid).val(data_amount);
                        let newValue = data_amount;
                        let exist_std_fall = parseFloat($(`#exist_std_fall_` + dataid).val());
                        var incrementFeeFall_1 = Math.round(newValue * exist_std_fall);
                        $(`#total_fee_fall_` + dataid).val(incrementFeeFall_1);

                        // Calculate the grand total fee
                        var total_fallfee = parseFloat($(`#total_fee_fall_` + dataid).val());
                        var total_springfee = parseFloat($(`#total_fee_spring_` + dataid).val());
                        var total_fall_spring = Math.round(total_fallfee + total_springfee);
                        $(`#grand_total_fee_` + dataid).val(total_fall_spring);
                    }
                });
            });

            $(document).on('keyup', '#check_spring_rate', function() {
                var checkSpringRateValue = parseFloat($(this).val());

                $('.fee_spring').each(function() {
                    let value = parseFloat($(this).val());
                    let dataid = $(this).attr('data-id');
                    let data_amount = parseFloat($(this).attr('data-amount'));

                    // Check if checkSpringRateValue and value are numbers
                    if (!isNaN(checkSpringRateValue) && !isNaN(value)) {
                        var incrementFeeSpring = Math.round((value * checkSpringRateValue) / 100);
                        let newValue = incrementFeeSpring + value;

                        // Update the fee spring field
                        $(`#fee_spring_` + dataid).val(newValue);

                        // Calculate the new total fee spring value
                        let exist_std_spring = parseFloat($(`#exist_std_spring_` + dataid).val());
                        if (!isNaN(newValue) && !isNaN(exist_std_spring)) {
                            var incrementFeeSpring_1 = Math.round(newValue * exist_std_spring);
                            $(`#total_fee_spring_` + dataid).val(incrementFeeSpring_1);

                            // Calculate the grand total fee
                            var total_fallfee = parseFloat($(`#total_fee_fall_` + dataid).val());
                            var total_springfee = parseFloat($(`#total_fee_spring_` + dataid)
                                .val());
                            var total_fall_spring = Math.round(total_fallfee + total_springfee);

                            $(`#grand_total_fee_` + dataid).val(total_fall_spring);
                        } else {
                            $(`#total_fee_spring_` + dataid).val(0);
                        }
                    } else {
                        // If either value is NaN, reset to the original data amount
                        $(`#fee_spring_` + dataid).val(data_amount);

                        let newValue = data_amount;
                        // Calculate the new total fee spring value
                        let exist_std_spring = parseFloat($(`#exist_std_spring_` + dataid).val());
                        var incrementFeeSpring_1 = Math.round(newValue * exist_std_spring);
                        $(`#total_fee_spring_` + dataid).val(incrementFeeSpring_1);

                        // Calculate the grand total fee
                        var total_fallfee = parseFloat($(`#total_fee_fall_` + dataid).val());
                        var total_springfee = parseFloat($(`#total_fee_spring_` + dataid).val());
                        var total_fall_spring = Math.round(total_fallfee + total_springfee);

                        $(`#grand_total_fee_` + dataid).val(total_fall_spring);
                    }
                });
            });


            $('#deleteSelected').on('click', function() {
                var checkedCheckboxes = $('#myDataTable tbody .deleteRowbyCheckbox:checked');
                var totalRows = $('#myDataTable tbody tr').length;

                if (totalRows > 1) {
                    var ids = [];

                    checkedCheckboxes.each(function() {
                        ids.push($(this).val()); // Assuming the checkbox value is the ID
                    });
                    console.log(ids);

                    if (ids.length > 0) {
                        $.ajax({
                            url: '/acc/proposedannualbudget/exist-students/deleterow', // Your Laravel route
                            type: 'GET',
                            data: {
                                ids: ids,
                            },

                            success: function(response) {
                                // Remove rows from the table if the server responds successfully
                                checkedCheckboxes.each(function() {
                                    $(this).closest('tr').remove();
                                });
                            },
                            error: function(xhr, status, error) {
                                // Handle error
                                //alert("An error occurred: " + error);
                            }
                        });
                    }
                } else {
                    // Show a message or handle the case when there's only one row
                    alert("Cannot delete the last row.");
                }
            });

            $(document).ready(function() {

                var rowIndex = 0;

                $(document).on('keyup', '.no_of_exist_std, .no_of_new_intake, .routes_rate_per_month, .budget_month',
                    function() {
                        calculateTotalBudgetIncomeExist();
                    });
            });

            $(document).on('change', 'input[name^="items["][name$="[total_budget_amount]"]', function() {
                calculateTotalBudget();
            });

            // Event handler for deleteSelected button
            $('#deleteSelected').click(function() {
                // ... your logic to delete selected rows goes here ...
                // Recalculate total budget after deleting rows
                calculateTotalBudget();
            });

            // Initialize DataTable
            // var dataTable = $('#myDataTable').DataTable({
            //     dom: 'r',
            //     ordering: false, // Disable sorting if needed
            // });

            var dataTable = $('#myDataTable_last').DataTable({
                dom: 'r',
                ordering: false, // Disable sorting if needed
            });

            //from company to get project/institute

            $('#check_assign_institute').prop('disabled', true);
            $('#institute_title').prop('disabled', true);

            $('#check_assign_project').prop('disabled', true);
            $('#project_title').prop('disabled', true);

            $('#check_assign_faculty').prop('disabled', true);
            $('#faculty_title').prop('disabled', true);

            $('#check_assign_department').prop('disabled', true);
            $('#department_title').prop('disabled', true);

            $('#check_assign_department').prop('disabled', true);
            $('#department_title').prop('disabled', true);

            $('#check_assign_budget_type').prop('disabled', true);
            $('#budget_type_title').prop('disabled', true);

            $('#check_assign_budget_group_acc').prop('disabled', true);
            $('#budget_group_acc_title').prop('disabled', true);

            $('#check_assign_budget_item_for_project').prop('disabled', true);
            $('#budget_item_for_project_title').prop('disabled', true);

            $('#check_assign_company').change(function() {
                var selectedCompanyCode = $(this).val();
                $('#budget_item_for_project_title').val('');

                const foundCompany = companies.find(item => item.company_code === selectedCompanyCode)
                const compname = foundCompany ? foundCompany.company_name : null;
                console.log(compname)
                $('#company_title').val(compname)
                if (selectedCompanyCode) {
                    $('#check_assign_institute').prop('disabled', false);
                    $('#check_assign_institute').empty();

                    $('#check_assign_budget_type').prop('disabled', false);
                    $('#budget_type_title').empty();

                    $('#check_assign_budget_group_acc').prop('disabled', false);
                    $('#budget_group_acc_title').empty();

                    $('#check_assign_budget_item_for_project').prop('disabled', false);
                    $('#budget_item_for_project_title').empty();

                    var filteredinstitute = institutes.filter(function(institute) {
                        return institute.company_code === selectedCompanyCode;
                    });

                    if (filteredinstitute.length > 0) {
                        $('#check_assign_institute').append(
                            '<option value="" disabled selected>Select</option>');
                        $('#check_assign_institute').append('<option value=""   selected>Select</option>');

                        $.each(filteredinstitute, function(index, institute) {
                            $('#check_assign_institute').append('<option value="' + institute
                                .institute_code + '">' +
                                institute.institute_code +
                                '</option>');
                        });

                        $('#institute_title').prop('disabled', false);
                    } else {

                        $('#check_assign_institute').append(
                            '<option value="" disabled selected>No Data Found</option>');

                        $('#institute_title').prop('disabled', true);
                    }
                } else {

                    $('#check_assign_institute').prop('disabled', true);
                    $('#institute_title').prop('disabled', true);
                }
            })


            //set project-institute-faculty-deapartment

            $('#check_assign_project').change(function() {
                var selectedprojectCode = $(this).val();
                $('#budget_item_for_project_title').val('');

                const foundproject = projects.find(item => item.project_code === selectedprojectCode)
                const projectname = foundproject ? foundproject.project_name : null;
                console.log(compname)
                $('#project_title').val(projectname)
                // if(selectedprojectCode){

                // $('#check_assign_institute').prop('disabled', false);

                //    $('#check_assign_institute').empty();


                //    var filteredinstitutes = institutes.filter(function (institute) {
                //        return institute.project_code === selectedprojectCode;
                //    });

                //    if (filteredinstitutes.length > 0) {
                //     $('#check_assign_institute').append('<option value="" disabled  selected>Select</option>');

                //        $.each(filteredinstitutes, function (index, institute) {
                //            $('#check_assign_institute').append('<option value="' + institute.institute_code + '">' +
                //                institute.institute_name +
                //                '</option>');
                //        });


                //        $('#institute_title').prop('disabled', false);
                //    } else {

                //        $('#check_assign_institute').append('<option value="" disabled selected>No data found</option>');

                //        $('#institute_title').prop('disabled', true);
                //    }
                // }

            })

            $('#check_assign_institute').change(function() {

                var selectedinstituteCode = $('#check_assign_institute').val();
                $('#budget_item_for_project_title').val('');

                // NEW CONDITION DEPT
                if (selectedinstituteCode == "ADMIN") {
                    $('.dept_selectopt').show();
                    $('.dept_selectopt_2').hide();
                    $('.select2').select2();

                } else {
                    $('.dept_selectopt').hide();
                    $('.dept_selectopt_2').show();
                }
                $('.select2').select2();

                // NEW CONDITION DEPT
                const foundinstitute = institutes.find(item => item.institute_code ===
                    selectedinstituteCode)
                const institutename = foundinstitute ? foundinstitute.institute_name : '';

                $('#institute_title').val(institutename)

                if (selectedinstituteCode) {
                    $('#check_assign_faculty').prop('disabled', false);

                    $('#check_assign_faculty').empty();

                    var filteredfaculties = institutes.filter(function(faculties) {
                        return faculties.institute_code === selectedinstituteCode;
                    });

                    $('#check_assign_project').prop('disabled', false);

                    $('#check_assign_project').empty();

                    var filteredprojects = projects.filter(function(projects) {
                        return projects.institute_code === selectedinstituteCode;
                    });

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

            $('#check_assign_department').change(function() {
                $('#budget_item_for_project_title').val('');
                $('#department_title').val($(this).find(":selected").html());

                // if ($('#department_title').val()) {
                //     // Hide the department column header
                //     $('#myDataTable thead th:eq(1)').hide();

                //     // Hide the corresponding cells in all rows for the department column
                //     $('#myDataTable tbody tr').each(function () {
                //         $(this).find('td:eq(1)').hide();
                //     });
                // } else {
                //     // Show the department column header if condition is not met
                //     $('#myDataTable thead th:eq(1)').show();

                //     // Show the corresponding cells in all rows for the department column if condition is not met
                //     $('#myDataTable tbody tr').each(function () {
                //         $(this).find('td:eq(1)').show();
                //     });
                // }
            });

            $('#check_assign_budget_group_acc').change(function() {
                $('#budget_group_acc_title').val($(this).find(":selected").html());
                var company_code = $('#check_assign_company').val();
                var bgroup_code = $(this).val();

                $.ajax({
                    url: "{{ url('/acc/proposedannualbudget/getbprojectitembybgroupacc') }}",
                    method: "GET",
                    data: {
                        'bgroup_code': bgroup_code,
                        'company_code': company_code
                    },

                    success: function(data) {

                        $('#check_assign_budget_item_for_project').html(data.response
                            .projectbudgetitem_dropdown);
                    }
                });

            });

            $('#check_assign_budget_item_for_project').change(function() {
                var bpitem_code = $(this).val();

                $.ajax({
                    url: "{{ url('/acc/proposedannualbudget/getbprojectitemtitlebycode') }}",
                    method: "GET",
                    data: {
                        'bpitem_code': bpitem_code
                    },
                    success: function(data) {
                        $('#budget_item_for_project_title').val(data.response
                            .projectbudgetitem_title);
                    }
                });
            });

            $('#check_assign_budget_type').change(function() {

                if ($('#check_assign_budget_type').val() && $('#check_assign_faculty').val()) {
                    get_rows_of_last_year($('#check_assign_budget_type').val(), $('#check_assign_faculty')
                        .val())
                }

                var selectedbudgettype = $(this).val();
                $('#budget_item_for_project_title').val('');

                const found = budget_account_type.find(item => item.budget_acc_type_code ===
                    selectedbudgettype)
                const name = found ? found.budget_acc_type : '';
                $('#budget_type_title').val(name)

                var selectedbudgettype = $(this).val();

                if (selectedbudgettype) {
                    $('#check_assign_budget_group_acc').prop('disabled', false);

                    $('#check_assign_budget_group_acc').empty();
                    $('[name="items[0][group_of_acc]"]').empty();

                    var filtered_budget_group_acc = budget_group_accounts.filter(function(
                        budget_group_accounts) {
                        return budget_group_accounts.budget_acc_type_code === selectedbudgettype;
                    });

                    if (filtered_budget_group_acc.length > 0) {
                        $('#check_assign_budget_group_acc').append(
                            '<option value="" disabled selected>Select</option>');
                        $('[name="items[0][group_of_acc]"]').append(
                            '<option value="" disabled selected>Select</option>');

                        $.each(filtered_budget_group_acc, function(index, item) {
                            // console.log(item.budget_group_acc_code, 'inside loop')
                            $('#check_assign_budget_group_acc').append('<option value="' + item
                                .budget_group_acc_code + '">' +
                                item.budget_group_acc +
                                '</option>');
                        });

                        $.each(filtered_budget_group_acc, function(index, item) {
                            // console.log(item.budget_group_acc_code, 'inside loop')
                            $('[name="items[0][group_of_acc]"]').append('<option value="' + item
                                .budget_group_acc_code + '">' +
                                item.budget_group_acc +
                                '</option>');
                        });

                        $('budget_group_acc_title').prop('disabled', false);
                    } else {

                        $('#check_assign_budget_group_acc').append(
                            '<option value="" disabled selected>No data found</option>');

                        $('#budget_group_acc_title').prop('disabled', true);
                    }
                }
            })

            $('#check_assign_faculty').change(function() {
                $('#budget_item_for_project_title').val('');

                if ($('#check_assign_budget_type').val() && $('#check_assign_faculty').val()) {
                    get_rows_of_last_year($('#check_assign_budget_type').val(), $('#check_assign_faculty')
                        .val())
                }
                get_department()
            })

            function get_department() {
                var selectedfacultyCode = $('#check_assign_faculty').val();

                console.log(selectedfacultyCode, "1")
                if (selectedfacultyCode) {
                    $('#check_assign_department').prop('disabled', false);

                    $('#check_assign_department').empty();
                    $('[name="items[0][department_id]"]').prop('disabled', false);

                    $('[name="items[0][department_id]"]').empty();

                    var filtereddepartment = department.filter(function(department) {
                        return department.faculty_code === selectedfacultyCode;
                    });

                    console.log(filtereddepartment, "1")

                    if (filtereddepartment.length > 0) {
                        $('#check_assign_department').append('<option value=""  selected>Select</option>');

                        $.each(filtereddepartment, function(index, department) {
                            $('#check_assign_department').append('<option value="' + department
                                .department_code + '">' +
                                department.department_name +
                                '</option>');
                        });

                        $('[name="items[0][department_id]"]').append('<option value="" selected>Select</option>');

                        $.each(filtereddepartment, function(index, department) {
                            $('[name="items[0][department_id]"]').append('<option value="' + department
                                .department_code + '">' +
                                department.department_name +
                                '</option>');
                        });

                        $('department_title').prop('disabled', false);
                    } else {

                        $('#check_assign_department').append(
                            '<option value="" disabled selected>No Data Found</option>');

                        $('#department_title').prop('disabled', true);
                    }
                }
            }

            function get_rows_of_last_year(b_type_code, f_code) {
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });
                var total = 0

                $.ajax({
                    url: "{{ url('/acc/proposedannualbudget/lastYear') }}",
                    method: "POST",
                    dataType: 'json',
                    data: {
                        'f_code': f_code,
                        'b_type_code': b_type_code,
                        'budget_year': $('#last_budget_year').val()
                    },

                    success: function(data) {
                        if (data.status == true) {
                            var tableBody = $('#myDataTable_last tbody');

                            // Clear existing rows
                            tableBody.empty()
                            console.log(data.item, 'all')
                            // Iterate through the items and append rows to the table
                            $.each(data.data, function(index, item) {
                                var newRow = $('<tr>');
                                console.log(item)
                                // Assuming the keys in the item object match the th elements in your table
                                newRow.append(
                                    '<td><input type="checkbox" class="rowCheckbox"></td>');
                                newRow.append('<td>' + item.department + '</td>');
                                newRow.append('<td>' + item.budget_group_acc + '</td>');
                                newRow.append('<td>' + item.item_code + '</td>');
                                newRow.append('<td>' + item.title_of_item + '</td>');
                                newRow.append('<td>' + item.measurement_of_unit + '</td>');
                                newRow.append('<td>' + item.quantity + '</td>');
                                newRow.append('<td>' + item.per_qty_budget + '</td>');
                                newRow.append('<td>' + item.total_budget_amount + '</td>');
                                newRow.append('<td>' + item.specification_of_item + '</td>');
                                total = total + parseInt(item.total_budget_amount)
                                tableBody.append(newRow);
                            });

                            // Assuming the keys in the item object match the th elements in your table
                            $('#total').html(total.toFixed(2));
                        }
                        if (data.status == false) {
                            var tableBody = $('#myDataTable_last tbody');
                            tableBody.empty()
                            var newRow = $('<tr><td align="center">no data found </td></tr>');
                            tableBody.append(newRow);
                            $('#total').html(total.toFixed(2));
                        }
                    }
                });
            }
        </script>

    @endsection
