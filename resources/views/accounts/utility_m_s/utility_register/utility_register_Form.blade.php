{{-- @extends('layout.main') --}}

@extends('layout.finance_main')
@section('title', 'Utility Register')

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
            font-size: 10px;
        }

        tbody tr td {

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
            /* box-shadow: 10px 10px 5px #333F4F; */
        }

        .white-box {
            border: 2px solid #fff;
            border-radius: 10px;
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
                    <li class="breadcrumb-item active">Utility Register</li>
                </ol>
            </div>
        </div>
    </div> --}}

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

    <div class="card mt-lg-n5">
        <div class="card-body">
            {{-- <div class="p-3">
                <h2 class="text-center title" style="font-weight: 700;">UTILITY MANAGEMENT SYSTEM</h2>
                <h3 class="text-center title font-weight-bold">Utility Register</h3>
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
                    <button id="submit_form" name="submitbtn" value="0" class="button nav-link button">Run
                        Report</button>

                </div>

                <form id="utility_register" action="{{ route('utilityRegister.form') }}" method="GET"
                    enctype="multipart/form-data">

                    <input type="hidden" name="saved_as" id="saved_as" value=''>
                    <input type="hidden" name="submitbtn" value="submit">
                    <input type="hidden" name="total_amount" id="total_amount" value='0'>

                    <div class="container mb-3 justify-content-center border pt-0 py-2 rounded row-with-shadow"
                        style="border-inline: 9px solid #16365c !important; } ">
                        <div class="row justify-content-center align-items-center g-2">

                            <div class="col-md-4">
                                <div class= "form-group">
                                    <label class="mb-0 font-weight-bold">Month From:</label>
                                    <div class="input-group mb-0 form-input">
                                        <input type="month" name="from_month" id="from_month" placeholder="Date"
                                            class="form-control " value="{{ $r_from_month }}" style="height: 32px !important;">
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class= "form-group">
                                    <label class="mb-0 font-weight-bold">Month To:</label>
                                    <div class="input-group mb-0 form-input">
                                        <input type="month" name="to_month" id="to_month" placeholder="Date"
                                            class="form-control " value="{{ $r_to_month }}" style="height: 32px !important;">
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
                            <select name="assign_company" id="check_assign_company"
                                class="form-control form_wrapper select2" required>
                                <option value="" disabled selected>Select</option>
                                @foreach ($companies as $key => $val)
                                    <option value="{{ $val->company_code }}"
                                        @if ($r_assign_company == $val->company_code) selected @endif>
                                        {{ $val->company_code }}
                                        ({{ $val->company_name }})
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
                                @foreach ($projects as $key => $val)
                                    <option value="{{ $val->project_code }}"
                                        @if ($r_assign_project == $val->project_code) selected @endif>
                                        {{ $val->project_code }}
                                        ({{ $val->project_name }})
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
                                @foreach ($faculty as $key => $val)
                                    <option value="{{ $val->faculty_code }}"
                                        @if ($r_assign_faculty == $val->faculty_code) selected @endif>
                                        {{ $val->faculty_code }}
                                        ({{ $val->faculty_name }})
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
                                @foreach ($institutes as $key => $val)
                                    <option value="{{ $val->institute_code }}"
                                        @if ($r_assign_institute == $val->institute_code) selected @endif>
                                        {{-- {{ $val->institute_code }} --}}
                                        ({{ $val->institute_name }})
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
                                class="form-control form_wrapper select2" required>
                                <option value="" disabled selected>Select</option>
                                @foreach ($utility_types as $key => $val)
                                    <option value="{{ $val->utility_type_code }}"
                                        @if ($r_assign_utility_type == $val->utility_type_code) selected @endif>
                                        ({{ $val->utility_type_name }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-7">
                            <input type="text" style="text-align: center;" placeholder="Utility Title"
                                id="utility_title" class="form-control" readonly disabled>
                        </div>
                    </div>
                </form>

            </div>

            <div class="tab-content mt-4" id="nav-tabContent">

                <div class="tab-pane fade show active" id="nav-home" role="tabpanel" aria-labelledby="nav-home-tab">
                    <div class="row mb-3">
                        <div class="col-md-4 d-flex align-items-center">
                        </div>
                    </div>

                    <table class="table table-striped" id="utility_register_DataTable">

                        <thead class="bg-dark text-white fw-normal">

                            <th class="fw-normal">UFA No.</th>

                            <th class="fw-normal">Billing Month</th>

                            <th class="fw-normal">Posting Date</th>

                            <th class="fw-normal">Consumer No.</th>

                            <th class="fw-normal">Measurement Of Unit</th>

                            <th class="fw-normal">Total Qty</th>

                            <th class="fw-normal">Per Unit Price</th>

                            <th class="fw-normal">Total Unit Amount</th>

                            <th class="fw-normal">Other Charges</th>

                            <th class="fw-normal">Total Bill Amount</th>

                            <th class="fw-normal">View Bills</th>

                        </thead>

                        <tbody>

                            @forelse ($utility_register_list as $item)
                                <tr>
                                    <td>{{ $item->id }}</td>

                                    @php
                                        $count_qty = DB::table('um_financial_advices_item')
                                            ->where('ufa_id', $item->id)
                                            ->sum('total_qty');
                                        $price_per_unit = DB::table('um_financial_advices_item')
                                            ->where('ufa_id', $item->id)
                                            ->sum('price_per_unit');
                                        $unit_amount = DB::table('um_financial_advices_item')
                                            ->where('ufa_id', $item->id)
                                            ->sum('total_unit_amount');
                                        $bill_amount = DB::table('um_financial_advices_item')
                                            ->where('ufa_id', $item->id)
                                            ->sum('total_bill_amount');
                                        $consumer_no = DB::table('um_financial_advices_item')
                                            ->where('ufa_id', $item->id)
                                            ->select('consumer_no')
                                            ->first();
                                        $measurement_unit = DB::table('um_financial_advices_item')
                                            ->where('ufa_id', $item->id)
                                            ->select('measurement_unit')
                                            ->first();
                                        $other_charges = DB::table('um_financial_advices_item')
                                            ->where('ufa_id', $item->id)
                                            ->select('other_charges')
                                            ->first();
                                        $upload_file = DB::table('um_financial_advices_item')
                                            ->where('ufa_id', $item->id)
                                            ->select('upload_file')
                                            ->first();
                                    @endphp

                                    <td>{{ date('M-y', strtotime($item->billing_month)) }}</td>

                                    <td>{{ date('d-M-y', strtotime($item->posting_date)) }}</td>

                                    <td>{{ $consumer_no->consumer_no }}</td>

                                    <td>{{ $measurement_unit->measurement_unit }}</td>

                                    <td>{{ number_format($count_qty) }}</td>

                                    <td>{{ number_format($price_per_unit) }}</td>

                                    <td>{{ number_format($unit_amount) }}</td>

                                    <td>{{ number_format($other_charges->other_charges) }}</td>

                                    <td>{{ number_format($bill_amount) }}</td>

                                    <td>
                                        <a href="{{ route('utilityRegister.viewbill', ['ufa_id' => $item->id]) }}"
                                            target="_blank" style="font-size: 10px" class="button nav-link button">Show
                                            Bill</a>
                                        {{-- </td><td>{{ $upload_file->upload_file }}
                                        <a href="{{ route('utilityRegister.viewbill') }}" target="_blank"
                                            style="font-size: 10px" class="button nav-link button">View Bill</a>
                                    </td> --}}
                                </tr>

                            @empty
                                {{-- <tr>
                                    <td colspan="11">No data found</td>
                                </tr> --}}
                            @endforelse

                        </tbody>

                        <tfoot>

                            <tr>
                                <th></th>

                                <th></th> <!-- Placeholder for Voucher Type -->

                                <th></th> <!-- Placeholder for Transaction ID -->

                                <th></th> <!-- Placeholder for Description Opening Balance -->

                                <th></th> <!-- Placeholder for Instrument No -->

                                <th></th> <!-- Placeholder for Instrument No -->

                                <th></th> <!-- Placeholder for Instrument No -->

                                <th style="font-size: 12px; font-weight: 700;" class="totalDebit"></th>
                                <!-- Placeholder for Debit Total -->

                                <th style="font-size: 12px; font-weight: 700;" class="totalCredit"></th>
                                <!-- Placeholder for Credit Total -->

                                <th></th> <!-- Placeholder for Instrument No -->

                                <th></th> <!-- Placeholder for Balance -->
                            </tr>

                        </tfoot>

                    </table>
                </div>
            </div>
        </div>

        <script>
            var items = @json($items);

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
                $('#totalInput2').html(totalUnit.toFixed(2));
                $('.total_unit_amount').val(totalUnit.toFixed(2))
            }

            function getTotalBill(selected) {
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
                    calculateTotalBill()
                }
            }

            function calculateTotalBill(rowIndex) {
                var totalBill = 0;

                // Iterate through each row in the table body
                $('#myDataTable tbody tr').each(function() {
                    // Get the quantity and per quantity budget values for the current row
                    // var quantity = parseFloat($(this).find('input[name^="items["][name$="[total_qty]"]').val()) || 0;
                    var Bill = parseFloat($(this).find('input[name^="items["][name$="[total_bill_amount]"]')
                        .val()) || 0;

                    // Calculate the row's total budget and add it to the overall total
                    var rowTotal = Bill;
                    totalBill += rowTotal;
                });

                console.log(totalBill, "total");
                // Update the total budget in the table footer
                // $('#totalInput1').text(totalBill.toFixed(2));
                $('#totalInputBill').html(totalBill.toFixed(2));
                $('#total_bill').val(totalBill.toFixed(2))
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
            $(document).ready(function() {

                var companies = @json($companies);
                var projects = @json($projects);
                var institutes = @json($institutes);
                var utility_types = @json($utility_types);
                var departments = @json($departments);
                var measurements = @json($measurements);
                var items = @json($items);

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
                    $('#utility_register').submit();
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
                        <select class="form-select custom-select select2 dept_listing" row_index="${rowIndex}"
                            style="text-align:center;" name="department_id[]">
                            <option value="">Select</option>'
                            @foreach ($departments as $item)
                                <option value="{{ $item->department_code }}">
                                    {{ $item->department_code . ' (' . $item->department_name . ')' }}
                                </option>
                            @endforeach
                        </select>
                    </td>`;


                    // Step 2: Consumer No.
                    newRow += `
                    <td align="center"  id="list_items_code">
                        <input type="text" name="consumer_no[]" row_index="${rowIndex}" class="expened-text">
                    </td>`;


                    // Step 3: Measurement of Unit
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

                            <input type="number" minlength="0" class="input-box input1 qty${rowIndex}" row_index="${rowIndex}" value="0"
                                name="total_qty[]" inputattr="0" min="1" max="1000" onchange="getTotal(this)">

                            <button class="plus plus${rowIndex}" type="button" aria-label="Increase" row_index="${rowIndex}"
                            name="plus[]">&plus;</button>
                        </div>
                    </td>`;


                    // Step 5: Price Per Unit
                    newRow += `
                    <td align="center">
                        <input type="text" name="price_per_unit[]" row_index="${rowIndex}" class="expened-text" required>
                    </td>`;


                    // Step 6: Total Unit Amount
                    newRow += `
                    <td align="center">
                        <input type="text" name="total_unit_amount[]" row_index="${rowIndex}" class="expened-text total_unit_amount${rowIndex}" required readonly    onchange="getTotal(this)">
                    </td>`;


                    // Step 7: Other Charges
                    newRow += `
                    <td align="center">
                        <input type="text" name="other_charges[]" row_index="${rowIndex}" class="expened-text" required>
                    </td>`;


                    // Step 8: Advance Income Tax
                    newRow += `
                    <td align="center">
                        <input type="text" name="adv_income_tax[]" row_index="${rowIndex}" class="expened-text adv_income_tax_1" onkeydown="checkEnter(event)" required>
                    </td>`;


                    // Step 9: Total Bill Amount
                    newRow += `
                    <td align="center">
                        <input type="text" name="total_bill_amount[]" row_index="${rowIndex}" class="expened-text" required onchange="getTotalBill(this)">
                    </td>`;


                    // Step 10: Upload Bill
                    newRow += `
                    <td align="center">
                        <input type="file" name="upload_bill[]" row_index="${rowIndex}" class="expened-text" id="upload_petty_cash">
                    </td>`;


                    // Step 11: View Bill
                    newRow += `
                    <td align="center">
                        <a href="{{ route('UtilityFinancialAdvice.viewbill') }}" target="_blank" style="font-size: 10px" class="button nav-link button">Show Bill</a>
                    </td>`;


                    // Close the <tr> tag
                    newRow += '</tr>';

                    $('#myDataTable tbody').append(newRow);

                    // Recalculate total budget after adding a new row
                    $('.select2').select2();
                    console.log($('.select2').select2())
                }

                // Function to calculate the total budget

                // Event handler for item specification input change
                $(document).on('keydown', '.adv_income_tax_1', function() {
                    if (event.keyCode === 13) {
                        // Check if the changed input is the last one
                        if ($('#check_assign_company').val() && $('#check_assign_project').val()) {
                            if ($(this).closest('tr').is(':last-child')) {
                                // Add a new row if the changed input is in the last row
                                addNewRow();
                            }
                        } else {
                            alert('select Department & Measurement Unit otherwise the row will not expand')
                        }
                    }
                });

                $(document).on('change', 'input[name^="items["][name$="[total_unit_amount]"]', function() {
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

                // $('#deleteSelected').click(function() {
                //     // ... your logic to delete selected rows goes here ...
                //     // Recalculate total budget after deleting rows
                //     calculateTotalBill();
                // });

                // Initialize DataTable
                var dataTable = $('#myDataTable').DataTable({
                    dom: 'r',
                    ordering: false, // Disable sorting if needed
                });

                var dataTable = $('#myDataTable_last').DataTable({
                    dom: 'r',
                    ordering: false, // Disable sorting if needed
                });

                //from company to get project/institute

                $('#check_assign_project').prop('disabled', true);
                $('#project_title').prop('disabled', true);

                $('#check_assign_institute').prop('disabled', true);
                $('#institute_title').prop('disabled', true);

                $('#check_assign_utility_type').prop('disabled', true);
                $('#utility_title').prop('disabled', true);

                $('#check_assign_department').prop('disabled', true);
                $('#department_title').prop('disabled', true);

                $('#check_assign_faculty').prop('disabled', true);
                $('#faculty_title').prop('disabled', true);


                // $("#check_assign_company").change(function(e) {
                //     e.preventDefault();
                //     $.ajaxSetup({
                //         headers: {
                //             'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                //         }
                //     });
                //     var company_code = $('#check_assign_company').val();
                //     $.ajax({
                //         url: "{{ url('/acc/utility_register/get-accounttitlebyid') }}",
                //         method: "POST",
                //         data: {
                //             'assign_company': company_code
                //         },

                //         success: function(data) {
                //             $('#company_title').val(data.response.company_title);
                //             $('#check_assign_project').prop('disabled', true);
                //             $('#project_title').prop('disabled', true);
                //             $('#check_assign_institute').prop('disabled', true);
                //             $('#institute_title').prop('disabled', true);
                //             $('#check_assign_utility_type').prop('disabled', true);
                //             $('#utility_title').prop('disabled', true);
                //             if (data.response.duplicate_error == 1) {
                //                 $('#duplicate_error').show();
                //                 $('#submitBtn').attr('disabled', true);
                //             } else {
                //                 $('#duplicate_error').hide();
                //                 $('#submitBtn').attr('disabled', false);
                //             }
                //         }
                //     });
                // })

                // For Companys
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
                            // get_department()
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

                // $('#check_assign_institute').change(function() {
                //     $('#institute_title').val($(this).find(":selected").html());
                //     var selectedinstituteCode = $('#check_assign_company').val();

                //     if (selectedinstituteCode) {
                //         $('#check_assign_utility_type').prop('disabled', false);

                //         $('#check_assign_utility_type').empty();

                //         // Check Data From Company
                //         var filteredutility_types = utility_types.filter(function(utility_types) {
                //             return utility_types.assign_company === selectedinstituteCode;
                //         });


                //         // Add a default "Select" option without being automatically selected
                //         $('.assign_utility_type').append(
                //             '<option value="" disabled selected>Select</option>');

                //         $.each(filteredutility_types, function(index, utility_types) {
                //             $('.assign_utility_type').append('<option value="' + utility_types
                //                 .utility_type_code + '">' +
                //                 utility_types.utility_type_name +
                //                 '</option>');
                //         });

                //         // Set selected index to -1 to have no default selection
                //         $('#check_assign_utility_type').prop('selectedIndex', -1);

                //         $('#utility_title').prop('disabled', false);

                //         // Add this line to set the value of utility_title based on the selected option
                //         $('#check_assign_utility_type').change(function() {
                //             $('#utility_title').val($('#check_assign_utility_type option:selected')
                //                 .text());
                //         });
                //     } else {
                //         $('#check_assign_utility_type').append(
                //             '<option value="" disabled selected>Select</option>');
                //         $('#utility_title').prop('disabled', true);
                //     }
                // });

                // For Department
                // $('#check_assign_department').change(function() {
                //     $('#department_title').val($(this).find(":selected").html())
                //     var selectedinstituteCode = $('#check_assign_company').val();

                //     if (selectedinstituteCode) {
                //         $('#check_assign_utility_type').prop('disabled', false);

                //         $('#check_assign_utility_type').empty();

                //         // Check Data From Company
                //         var filteredutility_types = utility_types.filter(function(utility_types) {
                //             return utility_types.assign_company === selectedinstituteCode;
                //         });

                //         if (filteredutility_types.length > 0) {
                //             $('#check_assign_utility_type').append(
                //                 '<option value="" disabled>Select</option>');

                //             $.each(filteredutility_types, function(index, utility_types) {
                //                 $('#check_assign_utility_type').append('<option value="' +
                //                     utility_types
                //                     .utility_type_code + '">' +
                //                     utility_types.utility_type_name +
                //                     '</option>');
                //                 // if (index == 0) {
                //                 //     $('#utility_title').val(filteredutility_types[0].utility_type_name)
                //                 // }
                //             });


                //             $('#utility_title').prop('disabled', false);
                //         } else {
                //             $('#check_assign_utility_type').append(
                //                 '<option value="" disabled selected>No data found</option>');
                //             $('#utility_title').prop('disabled', true);
                //         }
                //     }
                // });

                // $('#check_assign_faculty').change(function() {
                //     if ($('#check_assign_budget_type').val() && $('#check_assign_faculty').val()) {
                //         get_rows_of_last_year($('#check_assign_budget_type').val(), $('#check_assign_faculty')
                //             .val())
                //     }
                // })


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

                        var filtereddepartment = departments.filter(function(departments) {
                            return departments.faculty_code === selectedfacultyCode;
                        });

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

                            // Add default option to all index inputs
                            for (var i = 0; i < length; i++) {
                                $(`[name="items[${i}][department_id]"]`).append(
                                    '<option value="" selected>Select</option>');

                                // Add options for all index inputs
                                $.each(filtereddepartment, function(index, departments) {
                                    $(`[name="items[${i}][department_id]"]`).append('<option value="' +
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

                var table = $('#utility_register_DataTable').DataTable({

                    responsive: false,

                    scrollY: 'calc(75vh - 200px)',

                    scrollX: true,

                    fixedHeader: true,

                    dom: 'lBfrtip',

                    lengthMenu: [
                        [10, 25, 50, -1],
                        [10, 25, 50, 'All']
                    ],

                    buttons: [{
                        extend: 'excel',
                        text: 'Download In Excel',
                        exportOptions: {
                            columns: ':visible:not(.no-export)'
                        }
                    }],

                    columnDefs: [{
                            type: 'date',
                            targets: 0
                        } // Assuming "Date" is the first column (index 0)
                    ],

                    order: [
                        [0, 'asc']
                    ]
                });
            });
        </script>

    @endsection
