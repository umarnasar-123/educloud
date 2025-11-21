@extends('layout.finance_main')

{{-- @extends('layout.finance_main') --}}
@section('title', 'COMPARATIVE STATEMENT')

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
            min-width: 20%;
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
        <div class="col-lg-12" style="padding-right: 0; padding-left: 0;">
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
                            @php
                                $value = DB::table('purchase_comparative_statement')
                                    ->select(DB::raw('MAX(TO_NUMBER(cs_no)) as cs_no'))
                                    ->value('cs_no');
                                // dd($value);
                                $value = $value + 1;
                            @endphp
                            <div class="nav nav-tabs" id="nav-tab" role="tablist"
                                style="gap: 3px; display: grid !important; grid-template-columns: 1fr 1fr 1fr 1fr 1fr 1fr 1fr !important;  border-block-start: 2px solid #343a40; padding-top: 10px; padding-bottom: 2%;">
                                <a type="submit" href="/purchase/comparative/statement" id="create_form"
                                    class="btn btn-primary">Create New</a>
                                <button type="submit" id="save" value="save" class="btn btn-primary">Save</button>
                                <button type="button" id="print" onclick="print_pdf({{ $value }})"
                                    class="btn btn-primary" disabled>Print</button>
                                <button id="view" class="btn btn-primary">Listing</button>
                            </div>
                            <form id="vendor" action="">

                                @csrf
                                <div class="container mb-3 justify-content-center border pt-0 py-2 rounded row-with-shadow"
                                    style="border-inline: 9px solid #16365c !important;">
                                    <div class="row justify-content-center align-items-center g-2">
                                        <div class="col-md-3">
                                            <div class= "form-group">

                                                <label class="mb-0 font-weight-bold">CS No.</label>

                                                <input type="text"
                                                    style="text-align: start;border-width: 1px;border-color: #aaaaaa;"
                                                    placeholder="CS NO." id="cs_no" name="cs_no"
                                                    class="form-control text-start submitted" readonly
                                                    value="{{ $value }}">
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class= "form-group">

                                                <label class="mb-0 font-weight-bold">RFQ No.</label>

                                                <select class="form-select custom-select select2 fetchloi" id="rfq_no"
                                                    name="rfq_no"
                                                    style="border: 2px solid #c1c1c1;height: 32px !important;">
                                                    <option value="" selected>--- Select RFQ ---</option>
                                                    @foreach ($rfq as $val)
                                                        <option value="{{ $val->rfq_no }}">{{ $val->rfq_no }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-md-3">
                                            <div class= "form-group">

                                                <label class="mb-0 font-weight-bold">No of Vendors</label>

                                                <div class="input-group-append">

                                                    <select class="form-select custom-select select2 fetchloi"
                                                        name="no_of_vendors" id="no_of_vendors"
                                                        style="border: 2px solid #c1c1c1;height: 32px !important;">
                                                        <option value="" selected>--- Select ---</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>
                                                    </select>


                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class= "form-group">

                                                <label class="mb-0 font-weight-bold">Compare Type</label>

                                                <select class="form-select custom-select select2 fetchloi"
                                                    id="compare_type" name="compare_type"
                                                    style="border: 2px solid #c1c1c1;height: 32px !important;">
                                                    <option value="item_wise" selected>Item Wise</option>
                                                    <option value="lowest_total" selected>Lowest Total</option>
                                                </select>


                                            </div>

                                        </div>
                                        <div class="col-md-1">
                                            <button class="btn btn-info d-lg-block ml-2" type="button"
                                                id="load">Load
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <div class="container mb-3 justify-content-center border pt-0 py-1 rounded row-with-shadow"
                                    style="border-inline: 7px solid #16365c !important;">
                                    <div class="row justify-content-center align-items-center g-2">
                                        <div class="col-sm-1 hide-input">
                                            <h6 class="mb-0 font-weight-bold" style="text-align: right;">Company</h6>
                                        </div>
                                        <div class="col-md-3">
                                            <input type="text" style="text-align: left; background-color:white"
                                                placeholder="Company Code" id="company_code" name="company_code"
                                                class="form-control submitted" readonly>
                                        </div>
                                        <div class="col-md-8">
                                            <input type="text" style="text-align: left;" placeholder="Company Name"
                                                id="company_title" class="form-control submitted" readonly>
                                        </div>
                                        <div class="col-sm-1 hide-input">
                                            <h6 class="mb-0 font-weight-bold" style="text-align: right;">Expense Account
                                            </h6>
                                        </div>
                                        <div class="col-md-3">
                                            <input type="text" style="text-align: left; background-color:white"
                                                placeholder="Expense Account Code" id="expense_code" name="expense_code"
                                                class="form-control submitted" readonly>
                                        </div>
                                        <div class="col-md-8">
                                            <input type="text" style="text-align: left;"
                                                placeholder="Expense Account Name" id="expense_title"
                                                class="form-control submitted" readonly>
                                        </div>
                                        <div class="col-sm-2 hide-input">
                                            <h6 class="mb-0 font-weight-bold" style="text-align: right;">Description</h6>
                                        </div>
                                        <div class="col-md-10">
                                            <input type="text" style="text-align: left;" placeholder="Description"
                                                name="description" class="form-control ">
                                        </div>
                                        <div class="col-sm-2 hide-input">
                                            <h6 class="mb-0 font-weight-bold" style="text-align: right;">Payment Terms</h6>
                                        </div>
                                        <div class="col-md-10">
                                            <input type="text" style="text-align: left;" placeholder="Payment Terms"
                                                name="p_terms" class="form-control ">
                                        </div>
                                    </div>
                                </div>
                                <button class="mt-4 mt-0 button" id="export_csv" style="display: none" type="button"
                                    onclick="exportCSVExcel()">Excel Export</button>

                                <div id="show_table">
                                    <table id="myDataTable1"
                                        class="appendrowtable display nowrap table table-hover table-responsive table-striped table-bordered"
                                        style="width:100%">
                                        <thead style="color: white;background: #16365c;">
                                        </thead>
                                        <tbody>
                                        </tbody>
                                        <tfoot id="foot1"></tfoot>
                                        <tfoot id="foot2"></tfoot>
                                        <tfoot id="foot3"></tfoot>

                                    </table>
                                </div>
                            </form>
                            <div class="show_table" style="display: none">
                                <div class="table-responsive">

                                    @php
                                        $count = 1;
                                        // $ttl_of_total_purchase_price = 0;
                                        $lists = DB::table('purchase_comparative_statement')
                                            ->join(
                                                'acc_gl_accounts',
                                                'acc_gl_accounts.gl_acc_code',
                                                '=',
                                                'purchase_comparative_statement.gl_acc_code',
                                            )
                                            ->orderByRaw('TO_NUMBER(cs_no) ASC')
                                            ->get();
                                        foreach ($lists as $key => $value) {
                                            $status = DB::table('signing_form')
                                                ->where('form_type', 'cs')
                                                ->where('form_no', $value->cs_no)
                                                ->orderBy('step', 'asc')
                                                ->get();
                                            $value->level = $status;
                                            # code...
                                        }
                                    @endphp
                                    <table id="requests-table" class="table display table-bordered table-striped no-wrap">
                                        <thead class="thead-dark">
                                            <tr>
                                                <th>S.No</th>
                                                <th>CS No</th>
                                                <th>RFQ No</th>
                                                <th>Company</th>
                                                <th>GL Account</th>
                                                <th>No of Vendor</th>
                                                <th>Description</th>
                                                <th>Status</th>
                                                <th>Level 1</th>
                                                <th>Level 2</th>
                                                <th>Level 3</th>
                                                <th>Level 4</th>
                                                <th>Level 5</th>
                                                <th>Level 6</th>

                                                {{-- <th>Vendor</th> --}}
                                            </tr>
                                        </thead>
                                        <tbody>

                                            @foreach ($lists as $index => $item)
                                                <tr>
                                                    <td>
                                                        <a href="/comparative/statement/print/{{ $item->cs_no }}"
                                                            target="_blank"> {{ $index + 1 }}
                                                            <i style="color: #3a825f;" class="fas fa-print mr-4"></i>
                                                        </a>
                                                    </td>

                                                    <td>{{ $item->cs_no }}</td>
                                                    <td>{{ $item->rfq_no }}</td>
                                                    <td>{{ $item->company_code }}</td>
                                                    <td>{{ $item->gl_acc }}</td>
                                                    <td>{{ $item->no_of_vendors }}</td>
                                                    <td>{{ $item->description }}</td>
                                                    <td>{{ $item->status }}</td>
                                                    @foreach ($item->level as $val)
                                                        @if ($val->status == 'approved')
                                                            <td><button class="badge badge-success">approved</button></td>
                                                        @elseif ($val->status == 'revert')
                                                            <td><button class="badge badge-danger">revert</button></td>
                                                        @elseif ($val->status == 'pending')
                                                            <td><button class="badge badge-warning">pending</button></td>
                                                        @elseif ($val->status == 'rejected')
                                                            <td><button class="badge badge-danger">rejected</button></td>
                                                        @elseif ($val->status == 'wait')
                                                            <td><button class="badge badge-info">wait</button></td>
                                                        @elseif ($val->status == 'hold')
                                                        <td><button class="badge badge-cyan">hold</button></td>
                                                        @endif
                                                    @endforeach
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

    <script>
        var col_count = 11;

        function exportCSVExcel() {
            var tableElement = document.getElementById("myDataTable1");
            var rows = tableElement.rows;
            var sourceData = "data:text/csv;charset=utf-8,";

            for (var i = 0; i < rows.length; i++) {
                var row = rows[i];
                var rowData = [];
                for (var j = 0; j < row.cells.length; j++) {
                    var cell = row.cells[j];
                    var colspan = cell.colSpan || 1;
                    var cellText = "";

                    // Check if the cell contains an input element
                    if (cell.querySelector('input[type="checkbox"]')) {
                        cellText = cell.querySelector('input[type="checkbox"]').checked ? "checked" : "unchecked";
                    } else if (cell.querySelector('input[type="hidden"]')) {
                        cellText = cell.querySelector('input[type="hidden"]').value;
                    } else {
                        cellText = cell.innerText.trim();
                    }

                    // Repeat cellText for the number of columns it spans
                    for (var k = 0; k < colspan; k++) {
                        rowData.push(cellText);
                    }
                }
                sourceData += rowData.join(",") + "\r\n";
            }

            // Create a download link and simulate a click to download the CSV
            var encodedUri = encodeURI(sourceData);
            var link = document.createElement("a");
            link.setAttribute("href", encodedUri);
            link.setAttribute("download", "table_data.csv");
            document.body.appendChild(link); // Required for Firefox
            link.click();
            document.body.removeChild(link);
        }


        function print_pdf(value) {

            // var rfq_no = $('#rfq_no').val();


            var url = '/comparative/statement/print/' + value;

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
                    swal.fire('comparative statement Downloaded',
                        data.message, "success");
                    var blob = new Blob([data], {
                        type: 'application/pdf'
                    });
                    var link = document.createElement('a');
                    link.href = window.URL.createObjectURL(blob);
                    link.download = 'cs.pdf';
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
@section('script')
    <script src="{{ asset('assets/node_modules/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <link rel="stylesheet" href="https://cdn.datatables.net/2.0.8/css/dataTables.dataTables.css">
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

            $("#view").click(function() {
                // alert('hi')
                if ($('#view').html() == 'Form') {
                    $('.show_table').hide()
                    $('#vendor').show()
                    $('#view').text('Listing')
                } else {
                    $('#vendor').hide()

                    $('.show_table').show()
                    $('#view').text('Form')
                }
            })

            var unit_price = []
            var total_amount = []
            var min = 0
            var vendor = []
            var all_total = []
            var old_rejected = []
            var old_discount = []
            final_total = 0

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            var table = $('#requests-table').DataTable({


            });



            $("#save").click(function() {
                // $('#saved_as').val('active');
                var formData = new FormData($("#vendor")[0]);
                var url = "{{ route('ComparativeStatementStore') }}";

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

                        }
                    }
                });
            })
            $(document).on('change', 'input[name^="discount"]', function() {
                var button = $(this);
                var inputId = button.attr('name').match(/\[(.*?)\]/)[1];

                var discount = $(`input[name="discount[${inputId}]"]`).val();
                var total = $(`input[name="total[${inputId}]"]`).val();
                var final = $(`input[name="final"]`).val();
                var discount_all = 0
                $.each(old_discount, function(index, value) {
                    discount_all = discount_all + parseFloat(value)
                })
                diff = parseFloat(discount) - parseFloat(old_discount[inputId])
                old_discount[inputId] = discount
                final_total = final_total - diff
                $(`input[name="all_total[${inputId}]"]`).val(total - discount);
                $(`input[name="final"]`).val(final_total);




            })


            $(document).on('change', 'input[name^="rejected"]', function() {
                var button = $(this);
                var inputId = button.attr('name').match(/\[(.*?)\]/)[1];
                var required = $(`input[name="required_qty[${inputId}]"]`).val();
                var rejected = $(`input[name="rejected_qty[${inputId}]"]`).val();
                 

                diff = rejected - old_rejected[inputId]
                //    alert(total)

               console.log(required , 'requied')
               console.log(rejected , 'rejected')
               console.log(required > rejected && required != rejected ,'status')
                console.log(unit_price, 'array')
                if (parseFloat( rejected) > parseFloat(required) && parseFloat(required) != parseFloat(rejected) ) {
                     
                    swal.fire('error',
                        'Rejected value cannot more than Requested', "error");
                    var rejected = $(`input[name="rejected_qty[${inputId}]"]`).val(old_rejected[inputId]);

                } else {
                    $(`input[name="total_qty[${inputId}]"]`).val(required - rejected);

                    var total_qty = $(`input[name="total_qty[${inputId}]"]`).val();
                    var total = parseFloat(total_amount[inputId])
                    total = []
                    after_total = []

                    $.each(unit_price[inputId], function(index, value) {

                        console.log(value)
                        if (value) {
                            if ($('#compare_type').val() == 'lowest_total') {
                                var unit = value.price
                                $(`input[name="total_price[${inputId}][${index}]"]`).val(value
                                    .price *
                                    total_qty)
                                console.log(rejected, 'rejected')
                                old_rejected[inputId] = rejected
                                total_amount[index] = parseFloat(total_amount[index]) - parseFloat(
                                    unit *
                                    diff)
                                console.log(total_amount, 'total')
                                all_total[index] = parseFloat(all_total[index]) - parseFloat(unit *
                                    diff)
                            } else {
                                var unit = value.price
                                $(`input[name="total_price[${inputId}][${index}]"]`).val(value
                                    .price *
                                    total_qty)
                                old_rejected[inputId] = rejected
                                select = $(
                                        `input[name="select_status_child[${inputId}][${index}]"]`)
                                    .val()
                                console.log(select)
                                if (select == 'approved') {
                                    // final_total = 0


                                    total_amount[index] = parseFloat(total_amount[index]) -
                                        parseFloat(
                                            unit *
                                            diff)
                                    all_total[index] = parseFloat(all_total[index]) - parseFloat(
                                        unit *
                                        diff)

                                }
                            }

                        }
                    })
                }

                total = total_amount
                after_total = all_total

                updatetotal(total, after_total)

            });
            $('#table-view').DataTable({
                responsive: true
            });


            $('#load').on('click', function() {
                // alert(1);
                final_total = 0
                rfq_no = $('#rfq_no').val();
                no_of_vendor = $('#no_of_vendors').val();
                val = $('#compare_type').val()

                if (rfq_no != "" || no_of_vendor != "") {
                    rowIndex = 0

                    $.ajax({
                        type: 'POST',
                        url: '/comparative/statement/detail',
                        data: {
                            rfq_no: rfq_no,
                            no_of_vendor: no_of_vendor
                        },
                        success: function(data) {
                            if (!data.status) {
                                swal.fire('error', data.message, 'error')
                            }
                            if (data.status) {
                                $('#export_csv').show()
                                $('#company_code').val(data.col[0].company_code)
                                $('#company_title').val(data.col[0].company_name)
                                $('#expense_code').val(data.col[0].gl_acc_code)
                                $('#expense_title').val(data.col[0].gl_acc)

                                unit_price = []
                                total_amount = []
                                min = 0
                                vendor = []
                                all_total = []
                                $('#myDataTable1 thead').empty()
                                $('#myDataTable1 tfoot').empty()

                                var col = '<tr>'
                                col += '<th colspan="10"></th>'
                                $.each(data.col, function(index, item) {
                                    col_count = col_count + 1
                                    if (val == 'lowest_total') {
                                        col += '<th><input type="checkbox" id=' + item
                                            .vendor_id + ' name=check[' + index +
                                            ']" class="vendor_select"></th>'
                                    }

                                    col += '<input type="hidden" id=check-' + item
                                        .vendor_id + ' name=check_status[' + index +
                                        ']" class="vendor_select" value="rejected">'
                                    col += '<input type="hidden" id=VE' + item
                                        .vendor_id + ' name=vendor[' + index +
                                        ']" class="vendor_select" value="' + item
                                        .vendor_id + '">'
                                    col += '<input type="hidden" id=rfqv' + item
                                        .rfqv_no + ' name=rfqv[' + index +
                                        ']" class="vendor_rfqv" value="' + item
                                        .rfqv_no + '">'
                                });
                                col += '<th></th>'


                                col += '</tr>'

                                col += '<tr>'
                                // col += '<th> LOI No </th>'
                                col += '<th> RFQ No </th>'
                                col += '<th> Project </th>'
                                col += '<th> Institue </th>'
                                col += '<th> Department </th>'
                                col += '<th> Title of Item</th>'
                                col += '<th> Brand </th>'
                                col += '<th> MoU </th>'
                                col += '<th> Rejected Qty </th>'
                                col += '<th> Required Qty </th>'
                                col += '<th> Total Qty </th>'


                                $.each(data.col, function(index, item) {
                                    col += '<th>' + item.vendor_company_name + '</th>'
                                    vendor[index] = item
                                    all_total[index] = item.total_amount
                                });
                                col += '<th> item Specification </th>'

                                col += '</tr>'
                                $('#myDataTable1 thead').append(col)

                                $('#myDataTable1 tbody').empty()
                                var row = ''
                                var total = []

                                $.each(data.row, function(index, item) {
                                    old_rejected[index] = 0
                                    row += '<tr>'
                                    row += `<input type="hidden" name="department[${index}]" class="expened-text" value = "${item
                                        .department_id}"
             required  readonly>`
                                    row += `<input type="hidden" name="item_code[${index}]" class="expened-text" value = "${item
                                        .item_code}"
             required  readonly>`
                                    row += '<td>' + item.rfp_no + '</td>'
                                    row += '<td>' + item.project_name + '</td>'
                                    row += '<td>' + item.institute_name + '</td>'
                                    row += '<td>' + item.department_name + '</td>'
                                    row += '<td>' + item.item_name + '</td>'
                                    row += '<td>' + item.brand + '</td>'
                                    row += '<td>' + item.measurement_of_unit_code +
                                        '</td>'
                                    row += `<td style="align-text:center"><input type="number" min="0" max="${item.required_qty}" name="rejected_qty[${index}]" class="expened-text" value = "0"
             required></td>`
                                    row += `<td style="align-text:center"><input type="number" name="required_qty[${index}]" class="expened-text" value = "${item
                                        .required_qty}"
             required  readonly></td>`
                                    row += `<td style="align-text:center"><input type="number" name="total_qty[${index}]" class="expened-text" value = "${item
                                        .required_qty}"
             required  readonly></td>`
                                    unit_price[index] = item.unit_price
                                    // console.log(item.unit_price ,'hello')

                                    $.each(item.unit_price, function(index1, value) {
                                        if (val == 'lowest_total') {
                                            row += `<td  style="background-color:${value.color}; padding:10px; align-text:center">
                                      
                                            <input type="number" name="total_price[${index}][${index1}]" class="expened-text" value = "${item
                                        .required_qty * value.price }"
             required  readonly>
                                             </td>`
                                            if (typeof total[index1] ==
                                                'number') {
                                                total[index1] = parseFloat(
                                                    total[
                                                        index1]) + (
                                                    parseFloat(
                                                        item
                                                        .required_qty) *
                                                    parseFloat(value.price))

                                            } else {
                                                total[index1] = (parseFloat(item
                                                        .required_qty) *
                                                    parseFloat(value.price))
                                            }
                                        } else {

                                            row += `<td style="background-color:${value.color}; padding:10px; text-align:center">
            <input type="checkbox" 
                   id="select-${index}-${index1}-${value.vendor_id}" 
                   name="select-child[${index}][${index1}]" 
                   class="vendor_select" 
                   ${value.checked ? 'checked' : ''}>
            <input type="hidden" 
                   id="select_status-${index}-${index1}-${value.vendor_id}" 
                   name="select_status_child[${index}][${index1}]" 
                   class="vendor_select" 
                   value="${value.status}">
            <input type="number" 
                   name="total_price[${index}][${index1}]" 
                   class="expened-text" 
                   value="${item.required_qty * value.price}" 
                   required readonly>
            <input type="hidden" 
                   name="total_price_old[${index}][${index1}]" 
                   class="expened-text" 
                   value="${item.required_qty * value.price}" 
                   required readonly>
        </td>`;


                                            if (value.status == 'approved') {
                                                if (typeof total[index1] ==
                                                    'number') {
                                                    total[index1] = parseFloat(
                                                        total[
                                                            index1]) + (
                                                        parseFloat(item
                                                            .required_qty) *
                                                        parseFloat(value
                                                            .price))
                                                    console.log(total)
                                                } else {
                                                    total[index1] = (parseFloat(
                                                            item
                                                            .required_qty) *
                                                        parseFloat(value
                                                            .price))
                                                    console.log(total)

                                                }
                                            }
                                        }
                                    })
                                    $.each(item.unit_price, function(index1, value) {
                                        if (!total[index1]) {
                                            total[index1] = 0
                                        }
                                    })
                                    row += '<td>' + item.item_specification + '</td>'
                                    row += '</tr>'
                                });


                                $('#myDataTable1 tbody').append(row)
                                // $('#myDataTable1 tfoot').empty()
                                // $('#foot1').empty()
                                // $('#foot2').empty()
                                // $('#foot3').empty()


                                total_amount = total
                                // if(val == 'lowest_total'){
                                updatetotal(total_amount, all_total)
                                // }
                                // else{
                                //     updatetotal_itemwise(total_amount, all_total)

                                // }
                                min = Math.min.apply(Math, total_amount)

                                $(document).on('click', 'input[name^="check"]', function() {
                                    var input = $(this);

                                    var inputId = input.attr('name').match(/\[(.*?)\]/)[
                                        1];
                                    val = $("input[name='check[" + inputId + "]']")
                                        .attr('id')
                                    // $(this).removeAttr('checked')
                                    $("input[name^='check']").prop('checked', false)
                                    $("input[name^='check_status']").val('rejected')

                                    $('#check-' + vendor[inputId].vendor_id).val(
                                        'approved')
                                    $('#' + vendor[inputId].vendor_id).prop('checked',
                                        true)
                                    // console.log(vendor[inputId].vendor_id)
                                })

                            }
                        }
                    })
                }
            })
            $(document).on('change', 'input[name^="select-child"]', function() {
                // Get the checkbox element
                var checkbox = $(this);

                // Extract the indexes from the name attribute (name="select-child[index][index1]")
                var nameParts = checkbox.attr('name').match(/\[([^\]]+)\]\[([^\]]+)\]/);
                var index = nameParts[1]; // index for the row
                var index1 = nameParts[2]; // index for the vendor
                var value = $(`input[name="select_status_child[${index}][${index1}]"]`).val();
                alert(value)
                // Find the corresponding hidden status input based on index and index1
                var statusInput = $('#select_status-' + index + '-' + index1 + '-' + checkbox.data(
                    'vendor-id'));

                // Toggle the status based on checkbox state (checked or unchecked)
                if (value == 'approved') {

                    $(`input[name="select_status_child[${index}][${index1}]"]`).val('rejected');
                    total = $(`input[name="total_price_old[${index}][${index1}]"]`).val();

                    $(`input[name="total_price[${index}][${index1}]"]`).val(0);
                    total_all = $(`input[name="total[${index1}]"]`).val();
                    $(`input[name="total[${index1}]"]`).val(parseFloat(total_all)  - parseFloat(total));
                    total_all_all = $(`input[name="all_total[${index1}]"]`).val();
                    $(`input[name="all_total[${index1}]"]`).val(parseFloat(total_all_all)  - parseFloat(total));    
                    final = $(`input[name="final"]`).val();
                    $(`input[name="final"]`).val(parseFloat(final)  - parseFloat(total));    
                 

                } else {
                    $(`input[name="select_status_child[${index}][${index1}]"]`).val('approved');
                    total = $(`input[name="total_price_old[${index}][${index1}]"]`).val();
                  alert(total)
                    $(`input[name="total_price[${index}][${index1}]"]`).val(total);
                    total_all = $(`input[name="total[${index1}]"]`).val();
                   $(`input[name="total[${index1}]"]`).val(parseFloat(total_all)  + parseFloat(total));
                   total_all_all = $(`input[name="all_total[${index1}]"]`).val();
                    $(`input[name="all_total[${index1}]"]`).val(parseFloat(total_all_all)  + parseFloat(total));    
                    final = $(`input[name="final"]`).val();
                    $(`input[name="final"]`).val(parseFloat(final)  + parseFloat(total));    
                }
            });


            function updatetotal(total, after_total) {
                $('#myDataTable1 tfoot').empty()



                min = Math.min.apply(Math, total)
                // console.log(min)
                var foot = '<tr>'
                foot += '<th colspan="9    ">  </th>'
                foot +=
                    '<th colspan="1" style="border : 3px solid black !important " > Total </th>'

                $.each(total, function(index, value) {

                    foot += `<th  style="align-text:center;border : 3px solid black !important"><input type="number" name="total[${index}]" class="expened-text" value = "${value ?? 0}"
             required  readonly></th>`

                })
                foot += '<th> </th>'
                foot += '<th> </th>'

                foot += '</tr>'
                $('#foot2').append(foot)

                foot = '<tr>'
                foot += '<th colspan="9" style="border:0px"></th>'
                foot +=
                    '<th colspan="1" style="border : 3px solid black !important " >Special discount</th>'

                $.each(vendor, function(index, value) {


                    // console.log(value.discount)
                    data = value.discount != null ? value.discount : 0
                    old_discount[index] = value.discount
                    foot += `<th style="border : 3px solid black !important" ><input type="number" name="discount[${index}]" class="expened-text" value = "${data}"
             required  ></th>`

                })
                foot += '<th> </th>'
                foot += '</tr>'
                $('#foot3').append(foot)

                foot = '<tr>'
                foot += '<th colspan="8" style="border:0px"></th>'
                foot +=
                    '<th colspan="2" style="border : 3px solid black !important" >Total after all tax</th>'
                $.each(total, function(index, value) {

                    data = value != null ? value : 0
                    let filteredTotal = total.filter(value => value !== 0);

                    let min = Math.min.apply(Math, filteredTotal);
                    //  alert(min)
                    final_total += data - vendor[index].discount

                    if (val == 'lowest_total') {
                        if (min == data) {
                            // console.log(vendor, 'vendors')
                            $("input[name^='check']").prop('checked', false)
                            $("input[name^='check_status']").val('rejected')

                            $('#check-' + vendor[index].vendor_id).val('approved')
                            $('#' + vendor[index].vendor_id).prop('checked', true)


                            foot += `<th style="background-color:yellow;border : 3px solid black !important"><input type="number" name="all_total[${index}]" class="expened-text" value = "${data - vendor[index].discount}"
             required  readonly></th>`
                        } else {
                            foot += `<th style="border : 3px solid black !important"  ><input type="number" name="all_total[${index}]" class="expened-text" value = "${data - vendor[index].discount}"
             required  readonly></th>`
                        }

                    } else {
                        foot += `<th style="border : 3px solid black !important"  ><input type="number" name="all_total[${index}]" class="expened-text" value = "${data - vendor[index].discount}"
             required  readonly></th>`

                    }

                })


                foot += '<th> </th>'


                if (val == 'item_wise') {
                    final_total = 0
                    foot += '</tr>'
                    $.each(total_amount, function(index, value) {
                        multiple_total = value - old_discount[index]
                        //   alert(multiple_total)
                        final_total += multiple_total
                    })

                    foot += '<tr>'
                    foot += '<th colspan="8" style="border:0px"></th>'
                    foot +=
                        '<th colspan="2" style="border : 3px solid black !important" >Item Wise Total</th>'
                    foot += `<th style="background-color:yellow;border : 3px solid black !important"  ><input type="number" name="final" class="expened-text" value = "${final_total}"
             required  readonly></th>`
                }
                $('#foot1').append(foot)

                foot += '</tr>'
            }

            // function updatetotal_itemwise(total, after_total) {
            //     $('#myDataTable1 tfoot').empty()



            //     min = Math.min.apply(Math, total)
            //     // console.log(min)
            //     var foot = '<tr>'
            //     foot += '<th colspan="9    ">  </th>'
            //     foot +=
            //         '<th colspan="1" style="border : 3px solid black !important " > Total </th>'

            //     $.each(total, function(index, value) {

            //         foot += `<th id="value_${value.vendor_id}" style="align-text:center;border : 3px solid black !important"><input type="number" name="total[${index}]" class="expened-text" value = "${value}"
        //  required  readonly></th>`

            //     })
            //     foot += '<th> </th>'
            //     foot += '<th> </th>'

            //     foot += '</tr>'
            //     $('#foot2').append(foot)

            //     foot = '<tr>'
            //     foot += '<th colspan="9" style="border:0px"></th>'
            //     foot +=
            //         '<th colspan="1" style="border : 3px solid black !important " >Special discount</th>'

            //     $.each(vendor, function(index, value) {


            //         // console.log(value.discount)
            //         data = value.discount != null ? value.discount : 0

            //         foot += `<th style="border : 3px solid black !important" ><input type="number" name="discount[${index}]" class="expened-text" value = "${data}"
        //  required  ></th>`

            //     })
            //     foot += '<th> </th>'
            //     foot += '</tr>'
            //     $('#foot3').append(foot)

            //     foot = '<tr>'
            //     foot += '<th colspan="8" style="border:0px"></th>'
            //     foot +=
            //         '<th colspan="2" style="border : 3px solid black !important" >Total after all tax</th>'

            //     $.each(after_total, function(index, value) {

            //         data = value != null ? value : 0
            //         min = Math.min.apply(Math, after_total)
            //         if (min == data) {
            //             // console.log(vendor, 'vendors')
            //             $("input[name^='check']").prop('checked', false)
            //             $("input[name^='check_status']").val('rejected')
            //             if(val== 'lowest_total')
            //             {
            //                 $('#check-' + vendor[index].vendor_id).val('approved')
            //             $('#' + vendor[index].vendor_id).prop('checked', true)
            //             }

            //             foot += `<th style="background-color:yellow;border : 3px solid black !important"><input type="number" name="all_total[${index}]" class="expened-text" value = "${data}"
        //  required  readonly></th>`
            //         } else {
            //             foot += `<th style="border : 3px solid black !important"  ><input type="number" name="all_total[${index}]" class="expened-text" value = "${data}"
        //  required  readonly></th>`
            //         }



            //     })
            //     foot += '<th> </th>'
            //     $('#foot1').append(foot)

            //     foot += '</tr>'
            // }
        })
    </script>
@endsection
