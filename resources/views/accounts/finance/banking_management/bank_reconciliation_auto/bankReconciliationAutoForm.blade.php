@extends('layout.finance_main')
@section('title', 'Create Bank Reconciliation Auto Process')

@section('main')

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">

    <style>
        /* Set the width of the date picker */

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

        span.select2.select2-container.select2-container--default.select2-container--above.select2-container--focus {
            width: 518.312px;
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

        .table thead tr th {
            font-size: 10px;
        }

        tbody tr td {
            font-size: 10px;
        }

        .container-fluid,
        .container-lg,
        .container-md,
        .container-sm,
        .container-xl {
            padding: 0 1px !important;
        }

        h6.mb-0.font-weight-bold {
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

        .loader-container2 {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 9999;
        }

        .loader2 {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            border: 4px solid #f3f3f3;
            border-top: 4px solid #3498db;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            animation: spin 2s linear infinite;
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

    <div id="loader" class="loader-container2">
        <div class="loader2"></div>
    </div>

    <div class="row row mt-lg-n5">

        <div class="col-md-12">

            @if (session()->has('success'))
                <div class="alert alert-success">
                    {{ session()->get('success') }}

                </div>
            @endif

            @if (session()->has('errors'))
                <div class="alert alert-danger">
                    {{ session()->get('errors') }}
                </div>
            @endif

            <div class="card">
                <div class="card-body p-b-0">
                    <!-- Tab panes -->
                    <div class="tab-content">
                        <div class="tab-pane active" id="home7" role="tabpanel">

                            <div>
                                <div class="form-head mb-2 text-center">
                                    <div class="white-box p-1">
                                        <h4>Finance Management System</h4>
                                        <h4>Hamdard University</h4>
                                        <h4>Bank Reconciliation Auto Process</h4>
                                    </div>
                                </div>
                            </div>

                            <div class="manual-form pr-2 pl-2"
                                style="border: 2px solid #333F4F !important; border-radius:10px;">
                                <form action="{{ route('bankReconciliationAuto.serach') }}" method="GET">

                                    <input type="hidden" class="sub_gl_account" name="sub_gl_account"
                                        value="{{ $r_sub_gl_account_acc_code != null ? $r_sub_gl_account_acc_code : '' }}">

                                    <!-- Period Range Row -->

                                    <div class="row mb-1 align-items-center pt-0 rounded"
                                        style="border-bottom: 2px solid #333F4F !important;">

                                        <div class="col-md-2">
                                            <h6 class="mb-0 font-weight-bold">Date From</h6>
                                        </div>

                                        <div class="col-md-4">

                                            <div class="input-group mb-3">
                                                <input type="text" name="from_date" autocomplete="off"
                                                    id="check_month_range_to"
                                                    class="form-control date-input balance_from_date"
                                                    @if ($from_date != null) value="{{ date('d-M-y', strtotime($from_date)) }}" @else value="" @endif>
                                                <div class="input-group-append">
                                                    <span class="input-group-text" id="calendar-icon"><i
                                                            class="fas fa-calendar"></i></span>
                                                </div>
                                            </div>

                                        </div>

                                        <div class="col-md-2">
                                            <h6 class="mb-0 font-weight-bold">Date To</h6>
                                        </div>

                                        <div class="col-md-4">

                                            <div class="input-group mb-3">
                                                <input type="text" name="to_date" id="check_month_range_from"
                                                    class="form-control date-input balance_to_date"
                                                    @if ($to_date != null) value="{{ date('d-M-y', strtotime($to_date)) }}" @else value="" @endif>
                                                <div class="input-group-append">
                                                    <span class="input-group-text" id="calendar-icon2"><i
                                                            class="fas fa-calendar"></i></span>
                                                </div>
                                            </div>

                                        </div>
                                    </div>

                                    <!-- Company Code Row -->

                                    <div class="row mb-1 align-items-center rounded"
                                        style="border-bottom: 2px solid #333F4F !important;">

                                        <div class="col-md-2">
                                            <h6 class="mb-0 font-weight-bold">Company Code</h6>
                                        </div>

                                        <div class="col-md-4">
                                            @php
                                                $company_list = DB::select('select * from acc_companies');
                                            @endphp

                                            <select class="form-select form-control select2" id="comp_code"
                                                name="comp_code">
                                                <option value="">--- Choose ---</option>
                                                @foreach ($company_list as $key => $val)
                                                    <option value="{{ $val->company_code }}"
                                                        @if ($r_comp_code == $val->company_code) selected @endif>
                                                        {{ $val->company_code }}
                                                        ({{ $val->company_name }})
                                                    </option>
                                                @endforeach
                                            </select>

                                        </div>

                                        <div class="col-md-2">
                                            <h6 class="mb-0 font-weight-bold">Bank Branch Code</h6>
                                        </div>

                                        <div class="col-md-4">

                                            @php
                                                $bank_branches = DB::select("select * from acc_banks_branches where assign_company='" . $r_comp_code . "'");

                                            @endphp

                                            <select class="form-select form-control assign_bank_branch" id="comp_code"
                                                name="assign_bank_branch">
                                                <option value="">--- Choose ---</option>
                                                @if ($r_assign_bank_branch != null)
                                                    @foreach ($bank_branches as $key => $val)
                                                        <option value="{{ $val->bank_branch_code }}"
                                                            @if ($r_assign_bank_branch == $val->bank_branch_code) selected @endif>
                                                            {{ $val->bank_branch_code }}
                                                            ({{ $val->bank_branch_title }})
                                                        </option>
                                                    @endforeach
                                                @endif

                                            </select>

                                        </div>
                                    </div>

                                    <div class="row mb-1 align-items-center rounded"
                                        style="border-bottom: 2px solid #333F4F !important;">

                                        <div class="col-md-2">
                                            <h6 class="mb-0 font-weight-bold">Bank Account</h6>
                                        </div>

                                        <div class="col-md-4">

                                            @php
                                                $banks = DB::select('select * from acc_banks_accounts');
                                            @endphp

                                            <select class="form-select form-control select2 assign_bank_account"
                                                id="comp_code" name="assign_bank">
                                                <option value="">--- Choose ---</option>
                                                @if ($r_assign_bank != null)
                                                    @foreach ($banks as $key => $val)
                                                        <option value="{{ $val->bank_id }}"
                                                            @if ($r_assign_bank == $val->bank_id) selected @endif>
                                                            {{ $val->bank_id }}
                                                            ({{ $val->bank_title }})
                                                        </option>
                                                    @endforeach
                                                @endif
                                            </select>

                                        </div>

                                        <div class="col-md-2">
                                            <h6 class="mb-0 font-weight-bold">Assign Sub GL Account</h6>
                                        </div>

                                        <div class="col-md-4">
                                            <input type="text" class="form-control" readonly name="sub_gl_title"
                                                id="assign_sub_gl"
                                                value="{{ ($r_sub_gl_title != null ? $r_sub_gl_title : isset($_GET['sub_gl_title'])) ? $_GET['sub_gl_title'] : '' }}"
                                                placeholder="Assign Sub GL Account">
                                        </div>

                                    </div>

                                    <div class="row mb-1 align-items-center rounded"
                                        style="border-bottom: 2px solid #333F4F !important;">

                                        <div class="col-md-2">
                                            <h6 class="mb-0 font-weight-bold">Closing Balance As Per Bank</h6>
                                        </div>

                                        <div class="col-md-2">
                                            <input type="text" class="form-control" name="close_balance"
                                                id="close_balance" readonly value="{{ $close_balance }}">
                                        </div>

                                        <div class="col-md-2">
                                            <h6 class="mb-0 font-weight-bold">Total Transists Unclear</h6>
                                        </div>

                                        <div class="col-md-2">
                                            <input type="text" class="form-control depoite_unclear" readonly
                                                name="" id="depoite_unclear" value=""
                                                placeholder="Total Transists Unclear">
                                        </div>

                                        <div class="col-md-2">
                                            <h6 class="mb-0 font-weight-bold">Direct Deposit Unclear</h6>
                                        </div>

                                        <div class="col-md-2">
                                            <input type="text" class="form-control" readonly name=""
                                                id="deposit_unclear" value="">
                                        </div>

                                    </div>

                                    <div class="row mb-1 align-items-center rounded"
                                        style="border-bottom: 2px solid #333F4F !important;">

                                        <div class="col-md-2">
                                            <h6 class="mb-0 font-weight-bold">Unrepresented Cheque</h6>
                                        </div>

                                        <div class="col-md-2">
                                            <input type="text" class="form-control unrepresented_cheque" readonly
                                                name="" id="unrepresented_cheque" value=""
                                                placeholder="Total Unrepresented Cheque">
                                        </div>

                                        <div class="col-md-2">
                                            <h6 class="mb-0 font-weight-bold">Balance Amount</h6>
                                        </div>

                                        <div class="col-md-2">
                                            <input type="text" class="form-control" readonly name=""
                                                id="balance_amount" placeholder="">
                                        </div>

                                        <div class="col-md-2">
                                            <h6 class="mb-0 font-weight-bold">Closing As Per General Ledger</h6>
                                        </div>

                                        <div class="col-md-2">
                                            <input type="text" class="form-control closing_general_ledger" readonly
                                                name="" id="closing_general_ledger">
                                        </div>

                                    </div>

                                    <div class="row mb-1 align-items-center rounded"
                                        style="border-bottom: 2px solid #333F4F !important;">

                                        <div class="col-md-2">
                                            <h6 class="mb-0 font-weight-bold">Difference Amount</h6>
                                        </div>

                                        <div class="col-md-4">
                                            <input type="text" class="form-control" readonly name=""
                                                id="difference_amount" placeholder="Difference Amount">
                                        </div>

                                    </div>

                                    <div class="row mb-1 align-items-center rounded">

                                        <div class="col-md-4">
                                            <h6 class="mb-0 font-weight-bold">Total Difference Amount of Cleared Transactions of GL Debit - Bank Credit</h6>
                                        </div>

                                        <div class="col-md-2">
                                            <input type="text" class="form-control transactionGlDebit2" readonly
                                                name="" id="balance_amount">
                                        </div>

                                        <div class="col-md-4">
                                            <h6 class="mb-0 font-weight-bold">Total Difference Amount of Cleared Transactions of GL Credit - Bank Debit</h6>
                                        </div>

                                        <div class="col-md-2">
                                            <input type="text" class="form-control transactionGlCredit2" readonly
                                                name="" id="general_ledger" placeholder="">
                                        </div>

                                    </div>

                                    <div class="row m-lg-1">
                                        <button style="font-size: 12px;" type="submit" class="btn btn-dark"
                                            name="submitbtn" value="submit">Run Report</button>
                                    </div>

                                </form>
                            </div>

                            <div class="tab-content mt-4" id="nav-tabContent">

                                <div class="tab-pane fade show active" id="nav-home" role="tabpanel"
                                    aria-labelledby="nav-home-tab">
                                    <div class="row mb-3">
                                        <div class="col-md-4 d-flex align-items-center">
                                            {{-- <p class="mb-0 fw-bold mr-3">PDF</p> --}}
                                        </div>
                                    </div>

                                    @if (session()->has('success'))
                                        <div class="alert alert-success">
                                            {{ session()->get('success') }}

                                        </div>
                                    @endif

                                    @if (session()->has('errors'))
                                        <div class="alert alert-danger">
                                            {{ session()->get('errors') }}
                                        </div>
                                    @endif

                                    <div class="d-flex align-items-center">
                                        <form class="mr-3" id="updateForm">
                                            @csrf
                                            <button style="font-size: 12px" class="btn btn-dark update_instrument"
                                                type="button">Update Instrument No.</button>
                                        </form>

                                        <form class="mt-lg-6" action="{{ route('bankReconciliationAuto.serach') }}"
                                            method="GET">

                                            <div class="row mb-1 align-items-center rounded">

                                                <div class="col-md-5">
                                                    <h6 class="mb-0 font-weight-bold">Instrument No. / PV No.</h6>
                                                </div>

                                                <div class="col-md-5">
                                                    <input type="text" class="form-control" name="instrument_no"
                                                        id="instrument_no" placeholder=""
                                                        value="{{ isset($_GET['instrument_no']) ? $_GET['instrument_no'] : '' }}">
                                                </div>

                                                <div class="col-md-2">
                                                    <button type="submit" class="btn btn-dark" name="submitbtn"
                                                        value="submit">Search</button>
                                                </div>

                                            </div>
                                        </form>

                                    </div>

                                    <div class="row mb-3">

                                        <div class="col-md-6 p-lg-0 ">

                                            <table class="table table-striped" id="example23">
                                                <h4 style="font-size: 15px;"
                                                    class="bg-dark mt-1 p-1 text-center text-light">
                                                    *------ General Ledger Data Of Unclear Transactions ------*</h4>

                                                <thead class="bg-dark text-white fw-normal">

                                                    <th class="fw-normal">Transaction Date</th>

                                                    <th class="fw-normal">Transaction ID</th>

                                                    <th class="fw-normal">Value Date</th>

                                                    <th class="fw-normal">Document No.</th>

                                                    <th class="fw-normal">PV No.</th>

                                                    <th class="fw-normal">Post Instrument No.</th>

                                                    <th class="fw-normal">Instrument No.</th>

                                                    <th class="fw-normal">Descriptions</th>

                                                    <th class="fw-normal">Debit</th>

                                                    <th class="fw-normal">Credit</th>

                                                    <th class="fw-normal">Balance Per GL</th>

                                                    {{-- <th class="fw-normal">Button</th> --}}

                                                </thead>

                                                <tbody>

                                                    @forelse ($gl_reconciliation_data_unclear as $item)
                                                        <tr>
                                                            <td>{{ date('d-M-y', strtotime($item->transaction_date)) }}
                                                            </td>

                                                            <td>{{ $item->transaction_id }}</td>

                                                            <td>{{ date('d-M-y', strtotime($item->transaction_date)) }}
                                                            </td>

                                                            <td></td>

                                                            <td>
                                                                @php
                                                                    $get_voucher_no = DB::table('drcr_transactions')
                                                                        ->where('transaction_id', $item->transaction_id)
                                                                        ->first();
                                                                @endphp
                                                                {{ isset($get_voucher_no->issued_voucher_no) ? $get_voucher_no->issued_voucher_no : '' }}
                                                            </td>

                                                            <td>
                                                                <input style="border: double; width: 50px;" type="text"
                                                                    name="post_instrument_no[]" class="post_instrument_no"
                                                                    value="{{ $item->cheque_no }}">
                                                                <input type="hidden" name="post_instrument_no_id[]"
                                                                    class="post_instrument_no_id" value="">
                                                            </td>

                                                            <td>{{ $item->cheque_no }}</td>

                                                            <td>{{ $item->detail_narration }}</td>

                                                            <td>{{ number_format($item->dr) }}</td>

                                                            <td>{{ number_format($item->cr) }}</td>

                                                            <td>{{ number_format($item->balance) }}</td>

                                                            {{-- @php
                                                                $get_transaction_type = DB::table('acc_clearunclear_transactions')
                                                                    ->where('transaction_id', $item->transaction_id)
                                                                    ->where('transaction_type', $item->voucher_type)
                                                                    ->first();
                                                            @endphp

                                                            @if (isset($get_transaction_type->status))
                                                                <td></td>
                                                            @else
                                                                <td>
                                                                    @if ($item->transaction_id != 0)
                                                                        @if (isset($_GET['instrument_no']))
                                                                            <a style="font-size: 10px"
                                                                                class="btn btn-dark"
                                                                                href="{{ url('acc/bank/bank-reconciliation/manual/clearinstrumentsearch') }}/{{ $item->transaction_id }}/{{ $item->voucher_type }}/{{ $_GET['instrument_no'] }}">Clear
                                                                            </a>
                                                                        @else
                                                                            <a style="font-size: 10px"
                                                                                class="btn btn-dark"
                                                                                href="{{ url('acc/bank/bank-reconciliation/manual/clearsearch') }}/{{ $item->transaction_id }}/{{ $item->voucher_type }}/{{ $_GET['sub_gl_account'] }}/{{ $from_date }}/{{ $to_date }}/{{ $r_comp_code }}/{{ $r_assign_bank_branch }}/{{ $r_assign_bank }}/{{ $_GET['sub_gl_title'] }}">Clear
                                                                            </a>
                                                                        @endif
                                                                    @else
                                                                    @endif
                                                                </td>
                                                            @endif
                                                        </tr> --}}

                                                        @empty
                                                            {{-- <tr>
                                                            <td>No data found</td>
                                                        </tr> --}}
                                                    @endforelse

                                                </tbody>

                                                <tfoot>

                                                    <tr>
                                                        <th>Total</th>

                                                        <th></th> <!-- Placeholder for Transaction Date -->

                                                        <th></th> <!-- Placeholder for Transaction ID -->

                                                        <th></th> <!-- Placeholder for Value Date -->

                                                        <th></th> <!-- Placeholder for PV No -->

                                                        <th></th> <!-- Placeholder for Post Instrument No -->

                                                        <th></th> <!-- Placeholder for Instrument No -->

                                                        <th style="font-size: 10px">Total Amount of GL Transactions</th>
                                                        <!-- Placeholder for Descriptions -->

                                                        <th style="font-size: 10px" class="totalDebit">0</th>
                                                        <!-- Placeholder for Debit Total -->

                                                        <th style="font-size: 10px" class="totalCredit">0</th>
                                                        <!-- Placeholder for Credit Total -->

                                                        <th class="gl_closing"></th>
                                                        <!-- Placeholder for Balance -->

                                                    </tr>

                                                </tfoot>

                                            </table>
                                        </div>

                                        <div class="col-md-6 p-lg-0">
                                            <table class="table table-striped" id="example25">
                                                <h4 style="border-left: 2px solid; font-size: 15px;"
                                                    class="bg-dark mt-1 p-1 text-center text-light">
                                                    *------ Bank Statement Data Of Unclear Transactions ------*</h4>

                                                <thead class="bg-dark text-white fw-normal">

                                                    <th class="fw-normal">Transaction Date</th>

                                                    <th class="fw-normal">Transaction ID</th>

                                                    <th class="fw-normal">Value Date</th>

                                                    <th class="fw-normal">Document No.</th>

                                                    <th class="fw-normal">PV No.</th>

                                                    <th class="fw-normal">Post Instrument No.</th>

                                                    <th class="fw-normal">Instrument No.</th>

                                                    <th class="fw-normal">Debit</th>

                                                    <th class="fw-normal">Credit</th>

                                                    <th class="fw-normal">Balance Per Bank Statement</th>

                                                    {{-- <th class="fw-normal">Cleared / Uncleared Transactions</th> --}}

                                                </thead>

                                                <tbody>

                                                    @forelse ($bank_reconciliation_bank_unclear as $item)
                                                        <tr>
                                                            <td>{{ date('d-M-y', strtotime($item->transaction_date)) }}
                                                            </td>

                                                            <td>{{ $item->id }}</td>

                                                            <td>{{ date('d-M-y', strtotime($item->value_date)) }}</td>

                                                            <td>{{ $item->document_no }}</td>

                                                            <td>{{ $item->pv_no }}</td>

                                                            <td><input style="border: double; width: 50px;" type="text"
                                                                    name="post_instrument_no[]" class="post_instrument_no"
                                                                    value="{{ $item->post_instrument_no }}">
                                                                <input type="hidden" name="post_instrument_no_id[]"
                                                                    class="post_instrument_no_id"
                                                                    value="{{ $item->id }}">
                                                            </td>

                                                            <td>{{ $item->instrument_no }}</td>

                                                            <td>{{ number_format($item->dr) }}</td>

                                                            <td>{{ number_format($item->cr) }}</td>

                                                            <td>{{ number_format($item->balance) }}</td>

                                                        </tr>

                                                    @empty
                                                        {{-- <tr>
                                                            <td colspan="7">No data found</td>
                                                        </tr> --}}
                                                    @endforelse

                                                </tbody>

                                                <tfoot>

                                                    <tr>
                                                        <th>Total</th>

                                                        <th></th> <!-- Placeholder for Transaction Date -->

                                                        <th></th> <!-- Placeholder for Transaction ID -->

                                                        <th></th> <!-- Placeholder for Value Date -->

                                                        <th></th> <!-- Placeholder for PV No -->

                                                        <th></th> <!-- Placeholder for Post Instrument No -->

                                                        <th style="font-size: 10px">Total Amount of Banking Transactions
                                                        </th> <!-- Placeholder for Instrument No -->

                                                        <th style="font-size: 10px" class="totalDebit2">0</th>
                                                        <!-- Placeholder for Debit Total -->

                                                        <th style="font-size: 10px" class="totalCredit2">0</th>
                                                        <!-- Placeholder for Credit Total -->

                                                        <th style="font-size: 10px">Bank Closing</th>
                                                        <!-- Placeholder for Balance -->

                                                        {{-- <th></th> <!-- Placeholder for Button --> --}}
                                                    </tr>

                                                </tfoot>

                                            </table>
                                        </div>
                                    </div>

                                    <div class="row bg-dark mb-4 mt-4" style="border: 6px solid #333f4f;">
                                        <div class="shadow"
                                            style="border: 2px solid #fff; border-radius: 100px; width:100%;">
                                        </div>
                                    </div>



                                    {{-- <form id="updateForm">
                                @csrf
                                <button class="btn btn-dark update_instrument" type="button">Update Post Instrument
                                    No.</button>
                            </form> --}}

                                    <div class="row">
                                        <div class="col-md-6 p-lg-0">
                                            <table class="table table-striped" id="example24">
                                                <h4 style="font-size: 15px;"
                                                    class="bg-dark mt-1 p-1 text-center text-light">
                                                    *------ General Ledger Data Of Unclear & Clear Transactions ------*</h4>

                                                <thead class="bg-dark text-white fw-normal">

                                                    <th class="fw-normal">Transaction Date</th>

                                                    <th class="fw-normal">Transaction ID</th>

                                                    <th class="fw-normal">Value Date</th>

                                                    <th class="fw-normal">Document No.</th>

                                                    <th class="fw-normal">PV No.</th>

                                                    <th class="fw-normal">Post Instrument No.</th>

                                                    <th class="fw-normal">Instrument No.</th>

                                                    <th class="fw-normal">Descriptions</th>

                                                    <th class="fw-normal">Debit</th>

                                                    <th class="fw-normal">Credit</th>

                                                    <th class="fw-normal">Balance</th>

                                                    <th class="fw-normal">Cleared / Uncleared GL Transactions</th>

                                                </thead>

                                                <tbody>

                                                    @forelse ($gl_reconciliation_data_unclear as $item)
                                                        <tr>
                                                            <td>{{ date('d-M-y', strtotime($item->transaction_date)) }}
                                                            </td>

                                                            <td>{{ $item->transaction_id }}</td>

                                                            <td>{{ date('d-M-y', strtotime($item->transaction_date)) }}
                                                            </td>

                                                            <td></td>

                                                            <td>
                                                                @php
                                                                    $get_voucher_no = DB::table('drcr_transactions')
                                                                        ->where('transaction_id', $item->transaction_id)
                                                                        ->first();
                                                                @endphp
                                                                {{ isset($get_voucher_no->issued_voucher_no) ? $get_voucher_no->issued_voucher_no : '' }}
                                                            </td>

                                                            <td>
                                                                <input style="border: double; width: 50px;" type="text"
                                                                    name="post_instrument_no[]" class="post_instrument_no"
                                                                    value="{{ $item->cheque_no }}">
                                                                <input type="hidden" name="post_instrument_no_id[]"
                                                                    class="post_instrument_no_id" value="">
                                                            </td>

                                                            <td>{{ $item->cheque_no }}</td>

                                                            <td>{{ $item->detail_narration }}</td>

                                                            <td>{{ number_format($item->dr) }}</td>

                                                            <td>{{ number_format($item->cr) }}</td>

                                                            <td>{{ number_format($item->balance) }}</td>

                                                            @php
                                                                $get_transaction_type = DB::table('acc_clearunclear_transactions')
                                                                    ->where('transaction_id', $item->transaction_id)
                                                                    ->where('transaction_type', $item->voucher_type)
                                                                    ->first();
                                                            @endphp

                                                            @if (isset($get_transaction_type->status))
                                                                <td></td>
                                                            @else
                                                                <td>
                                                                    @if ($item->transaction_id != 0)
                                                                        @if (isset($_GET['instrument_no']))
                                                                            <a style="font-size: 10px"
                                                                                class="btn btn-dark"
                                                                                href="{{ url('acc/bank/bank-reconciliation/manual/clearinstrumentsearch') }}/{{ $item->transaction_id }}/{{ $item->voucher_type }}/{{ $_GET['instrument_no'] }}">Clear
                                                                            </a>
                                                                        @else
                                                                            <a style="font-size: 10px"
                                                                                class="btn btn-dark"
                                                                                href="{{ url('acc/bank/bank-reconciliation/manual/clearsearch') }}/{{ $item->transaction_id }}/{{ $item->voucher_type }}/{{ $_GET['sub_gl_account'] }}/{{ $from_date }}/{{ $to_date }}/{{ $r_comp_code }}/{{ $r_assign_bank_branch }}/{{ $r_assign_bank }}/{{ $_GET['sub_gl_title'] }}">Clear
                                                                            </a>
                                                                        @endif
                                                                    @else
                                                                    @endif
                                                                </td>
                                                            @endif
                                                        </tr>

                                                    @empty
                                                        {{-- <tr>
                                                    <td>No data found</td>
                                                </tr> --}}
                                                    @endforelse

                                                    @forelse ($gl_reconciliation_data_clear as $item)
                                                        <tr>
                                                            <td>{{ date('d-M-y', strtotime($item->transaction_date)) }}
                                                            </td>

                                                            <td>{{ $item->transaction_id }}</td>

                                                            <td>{{ date('d-M-y', strtotime($item->transaction_date)) }}
                                                            </td>

                                                            <td></td>

                                                            <td>
                                                                @php
                                                                    $get_voucher_no = DB::table('drcr_transactions')
                                                                        ->where('transaction_id', $item->transaction_id)
                                                                        ->first();
                                                                @endphp

                                                                {{ isset($get_voucher_no->issued_voucher_no) ? $get_voucher_no->issued_voucher_no : '' }}
                                                            </td>

                                                            <td>
                                                                <input style="border: double; width: 50px;" type="text"
                                                                    name="post_instrument_no[]" class="post_instrument_no"
                                                                    value="{{ $item->cheque_no }}">
                                                                <input type="hidden" name="post_instrument_no_id[]"
                                                                    class="post_instrument_no_id" value="">
                                                            </td>

                                                            <td>{{ $item->cheque_no }}</td>

                                                            <td style="width: 100% !important">
                                                                {{ $item->detail_narration }}</td>

                                                            <td>{{ number_format($item->dr) }}</td>

                                                            <td>{{ number_format($item->cr) }}</td>

                                                            <td>{{ number_format($item->balance) }}</td>

                                                            @php
                                                                $get_transaction_type = DB::table('acc_clearunclear_transactions')
                                                                    ->where('transaction_id', $item->transaction_id)
                                                                    ->where('transaction_type', $item->voucher_type)
                                                                    ->first();
                                                            @endphp

                                                            @if (isset($get_transaction_type->status) && $item->transaction_id != 0)
                                                                @if ($get_transaction_type->status == 'clear')
                                                                    <td>
                                                                        @if (isset($_GET['instrument_no']))
                                                                            <a style="font-size: 10px"
                                                                                class="btn btn-dark" name="submitbtn"
                                                                                value="submit"
                                                                                href="{{ url('acc/bank/bank-reconciliation/manual/unclearinstrumentsearch') }}/{{ $item->transaction_id }}/{{ $item->voucher_type }}/{{ $_GET['instrument_no'] }}">UnClear
                                                                            </a>
                                                                        @else
                                                                            <a style="font-size: 10px"
                                                                                class="btn btn-dark" name="submitbtn"
                                                                                value="submit"
                                                                                href="{{ url('acc/bank/bank-reconciliation/manual/unclearsearch') }}/{{ $item->transaction_id }}/{{ $item->voucher_type }}/{{ $_GET['sub_gl_account'] }}/{{ $from_date }}/{{ $to_date }}/{{ $r_comp_code }}/{{ $r_assign_bank_branch }}/{{ $r_assign_bank }}/{{ $_GET['sub_gl_title'] }}">UnClear
                                                                            </a>
                                                                        @endif
                                                                    </td>
                                                                @else
                                                                    <td></td>
                                                                    {{-- <td>
                                                                    @if (isset($_GET['instrument_no']))
                                                                        <a style="font-size: 10px" class="btn btn-dark"
                                                                            href="{{ url('acc/bank/bank-reconciliation/manual/unclearinstrumentsearch') }}/{{ $item->transaction_id }}/{{ $item->voucher_type }}/{{ $_GET['instrument_no'] }}">UnClear
                                                                        </a>
                                                                    @else
                                                                        <a style="font-size: 10px" class="btn btn-dark"
                                                                            href="{{ url('acc/bank/bank-reconciliation/manual/unclearsearch') }}/{{ $item->transaction_id }}/{{ $item->voucher_type }}/{{ $_GET['sub_gl_account'] }}/{{ $from_date }}/{{ $to_date }}/{{ $r_comp_code }}/{{ $r_assign_bank_branch }}/{{ $r_assign_bank }}/{{ $_GET['sub_gl_title'] }}">UnClear
                                                                        </a>
                                                                    @endif
                                                                </td> --}}
                                                                @endif
                                                            @else
                                                                <td></td>
                                                            @endif

                                                        </tr>

                                                    @empty
                                                        {{-- <tr>
                                                        <td colspan="11">No data found</td>
                                                    </tr> --}}
                                                    @endforelse

                                                </tbody>

                                                <tfoot>

                                                    <tr>
                                                        <th>Total</th>

                                                        <th></th> <!-- Placeholder for Transaction Date -->

                                                        <th></th> <!-- Placeholder for Transaction ID -->

                                                        <th></th> <!-- Placeholder for Value Date -->

                                                        <th></th> <!-- Placeholder for PV No -->

                                                        <th></th> <!-- Placeholder for Post Instrument No -->

                                                        <th></th> <!-- Placeholder for Instrument No -->

                                                        <th></th> <!-- Placeholder for Descriptions -->

                                                        <th style="font-size: 10px" class="totalDebit">0</th>
                                                        <!-- Placeholder for Debit Total -->

                                                        <th style="font-size: 10px" class="totalCredit">0</th>
                                                        <!-- Placeholder for Credit Total -->

                                                        <th></th> <!-- Placeholder for Balance -->

                                                        <th></th> <!-- Placeholder for Button -->
                                                    </tr>

                                                </tfoot>

                                            </table>
                                        </div>

                                        <div class="col-md-6 p-lg-0">
                                            <table class="table table-striped" id="example26">
                                                <h4 style="border-left: 2px solid; font-size: 15px;"
                                                    class="bg-dark mt-1 p-1 text-center text-light">
                                                    *------ Bank Statement Data Of Uncleared & Cleared Transactions ------*
                                                </h4>

                                                <thead class="bg-dark text-white fw-normal">

                                                    <th class="fw-normal">Transaction Date</th>

                                                    <th class="fw-normal">Transaction ID</th>

                                                    <th class="fw-normal">Value Date</th>

                                                    <th class="fw-normal">Document No.</th>

                                                    <th class="fw-normal">PV No.</th>

                                                    <th class="fw-normal">Post Instrument No.</th>

                                                    <th class="fw-normal">Instrument No.</th>

                                                    <th class="fw-normal">Debit</th>

                                                    <th class="fw-normal">Credit</th>

                                                    <th class="fw-normal">Balance</th>

                                                    <th class="fw-normal">Cleared / Uncleared Bank Transactions</th>

                                                </thead>

                                                <tbody>

                                                    @forelse ($bank_reconciliation_bank_clear_unclear as $item)
                                                        <tr>
                                                            <td>{{ date('d-M-y', strtotime($item->transaction_date)) }}
                                                            </td>

                                                            <td>{{ $item->id }}</td>

                                                            <td>{{ date('d-M-y', strtotime($item->value_date)) }}</td>

                                                            <td>{{ $item->document_no }}</td>

                                                            <td>{{ $item->pv_no }}</td>

                                                            <td><input style="border: double; width: 50px;" type="text"
                                                                    name="post_instrument_no[]" class="post_instrument_no"
                                                                    value="{{ $item->post_instrument_no }}">
                                                                <input type="hidden" name="post_instrument_no_id[]"
                                                                    class="post_instrument_no_id"
                                                                    value="{{ $item->id }}">
                                                            </td>

                                                            <td>{{ $item->instrument_no }}</td>

                                                            <td>{{ number_format($item->dr) }}</td>

                                                            <td>{{ number_format($item->cr) }}</td>

                                                            <td>{{ number_format($item->balance) }}</td>

                                                            @if ($item->status == 'clear')
                                                                <td>
                                                                    @if (isset($_GET['instrument_no']))
                                                                        <a style="font-size: 10px;" class="btn btn-dark"
                                                                            href="{{ url('acc/bank/bank-reconciliation/auto/clearinstrumentsearch') }}/{{ $item->id }}/{{ $_GET['instrument_no'] }}">UnClear</a>
                                                                    @else
                                                                        <a style="font-size: 10px;" class="btn btn-dark"
                                                                            href="{{ url('acc/bank/bank-reconciliation/auto/clearsearch') }}/{{ $item->id }}/{{ $from_date }}/{{ $to_date }}/{{ $r_comp_code }}/{{ $r_assign_bank_branch }}/{{ $r_assign_bank }}">UnClear</a>
                                                                    @endif

                                                                </td>
                                                            @else
                                                                <td>
                                                                    @if (isset($_GET['instrument_no']))
                                                                        <a style="font-size: 10px;" class="btn btn-dark"
                                                                            href="{{ url('acc/bank/bank-reconciliation/auto/unclearinstrumentsearch') }}/{{ $item->id }}/{{ $_GET['instrument_no'] }}">Clear</a>
                                                                    @else
                                                                        <a style="font-size: 10px;" class="btn btn-dark"
                                                                            href="{{ url('acc/bank/bank-reconciliation/auto/unclearsearch') }}/{{ $item->id }}/{{ $from_date }}/{{ $to_date }}/{{ $r_comp_code }}/{{ $r_assign_bank_branch }}/{{ $r_assign_bank }}">Clear</a>
                                                                    @endif

                                                                </td>
                                                            @endif

                                                        </tr>

                                                    @empty
                                                        {{-- <tr>
                                                            <td colspan="7">No data found</td>
                                                        </tr> --}}
                                                    @endforelse

                                                    @forelse ($bank_reconciliation_bank_unclear as $item)
                                                        <tr>
                                                            <td>{{ date('d-M-y', strtotime($item->transaction_date)) }}
                                                            </td>

                                                            <td>{{ $item->id }}</td>

                                                            <td>{{ date('d-M-y', strtotime($item->value_date)) }}</td>

                                                            <td>{{ $item->document_no }}</td>

                                                            <td>{{ $item->pv_no }}</td>

                                                            <td><input style="border: double; width: 50px;" type="text"
                                                                    name="post_instrument_no[]" class="post_instrument_no"
                                                                    value="{{ $item->post_instrument_no }}">
                                                                <input type="hidden" name="post_instrument_no_id[]"
                                                                    class="post_instrument_no_id"
                                                                    value="{{ $item->id }}">
                                                            </td>

                                                            <td>{{ $item->instrument_no }}</td>

                                                            <td>{{ number_format($item->dr) }}</td>

                                                            <td>{{ number_format($item->cr) }}</td>

                                                            <td>{{ number_format($item->balance) }}</td>

                                                            @if ($item->status != 'clear')
                                                                <td>
                                                                    @if (isset($_GET['instrument_no']))
                                                                        <a style="font-size: 10px;" class="btn btn-dark"
                                                                            href="{{ url('acc/bank/bank-reconciliation/auto/clearinstrumentsearch') }}/{{ $item->id }}/{{ $_GET['instrument_no'] }}">Clear</a>
                                                                    @else
                                                                        <a style="font-size: 10px;" class="btn btn-dark"
                                                                            href="{{ url('acc/bank/bank-reconciliation/auto/clearsearch') }}/{{ $item->id }}/{{ $from_date }}/{{ $to_date }}/{{ $r_comp_code }}/{{ $r_assign_bank_branch }}/{{ $r_assign_bank }}">Clear</a>
                                                                    @endif

                                                                </td>
                                                            @else
                                                                <td>
                                                                    @if (isset($_GET['instrument_no']))
                                                                        <a style="font-size: 10px;" class="btn btn-dark"
                                                                            href="{{ url('acc/bank/bank-reconciliation/auto/unclearinstrumentsearch') }}/{{ $item->id }}/{{ $_GET['instrument_no'] }}">UnClear</a>
                                                                    @else
                                                                        <a style="font-size: 10px;" class="btn btn-dark"
                                                                            href="{{ url('acc/bank/bank-reconciliation/auto/unclearsearch') }}/{{ $item->id }}/{{ $from_date }}/{{ $to_date }}/{{ $r_comp_code }}/{{ $r_assign_bank_branch }}/{{ $r_assign_bank }}">UnClear</a>
                                                                    @endif

                                                                </td>
                                                            @endif

                                                        </tr>
                                                    @empty
                                                        {{-- <tr>
                                                        <td colspan="7">No data found</td>
                                                    </tr> --}}
                                                    @endforelse

                                                </tbody>

                                                <tfoot>

                                                    <tr>
                                                        <th>Total</th>

                                                        <th></th> <!-- Placeholder for Transaction Date -->

                                                        <th></th> <!-- Placeholder for Transaction ID -->

                                                        <th></th> <!-- Placeholder for Value Date -->

                                                        <th></th> <!-- Placeholder for PV No -->

                                                        <th></th> <!-- Placeholder for Post Instrument No -->

                                                        <th></th> <!-- Placeholder for Instrument No -->

                                                        <th class="totalDebit4">0</th>
                                                        <!-- Placeholder for Debit Total -->

                                                        <th class="totalCredit4">0</th>
                                                        <!-- Placeholder for Credit Total -->

                                                        <th></th> <!-- Placeholder for Balance -->

                                                        <th></th> <!-- Placeholder for Button -->
                                                    </tr>

                                                </tfoot>

                                            </table>
                                        </div>
                                    </div>

                                </div>

                                <div class="tab-pane fade" id="nav-profile" role="tabpanel"
                                    aria-labelledby="nav-profile-tab">

                                    <div class="row mb-3">
                                        <div class="col-md-4 d-flex align-items-center">
                                            {{-- <p class="mb-0 fw-bold">PDF</p> --}}
                                            <a href="#" class="btn btn-outline-dark ms-3 me-3">View In PDF</a>
                                            {{-- <a href="#" class="btn btn-outline-dark">View In PDF</a> --}}
                                        </div>
                                    </div>

                                </div>
                            </div>

                            <div class="card-body">
                                <div class="tab-content mt-4" id="nav-tabContent">

                                    <div class="tab-pane fade show active" id="nav-home" role="tabpanel"
                                        aria-labelledby="nav-home-tab">
                                    </div>

                                    <div class="tab-pane fade" id="nav-profile" role="tabpanel"
                                        aria-labelledby="nav-profile-tab">

                                        <div class="row mb-3">
                                            <div class="col-md-4 d-flex align-items-center">
                                                {{-- <p class="mb-0 fw-bold">PDF</p> --}}
                                                <a href="#" class="btn btn-outline-dark ms-3 me-3">View In PDF</a>
                                                <a href="#" class="btn btn-outline-dark">View In PDF</a>
                                            </div>
                                        </div>

                                        <table class="table table-striped" id="">

                                            <thead class="bg-blue text-white fw-normal">

                                                <th class="fw-normal">Date</th>

                                                <th class="fw-normal">Voucher Type</th>

                                                <th class="fw-normal">Transaction ID</th>

                                                <th class="fw-normal">Project</th>

                                                <th class="fw-normal">Faculty</th>

                                                <th class="fw-normal">Institute</th>

                                                <th class="fw-normal">Department</th>

                                                <th class="fw-normal">Description Opening Balance</th>

                                                <th class="fw-normal">Instrument No</th>

                                                <th class="fw-normal">Debit</th>

                                                <th class="fw-normal">Credit</th>

                                                <th class="fw-normal">Balance</th>

                                            </thead>

                                            <tbody>

                                                {{-- @forelse ($gl_report_data_list as $item)

                                                <tr>

                                                 <td>{{ date('d-M-y',strtotime($item->transaction_date)) }}</td>

                                                 <td>{{ $item->voucher_type }}</td>

                                                 <td>{{ $item->transaction_id }}</td>

                                                 <td>{{ $item->project }}</td>

                                                 <td>{{ $item->faculty }}</td>

                                                 <td>{{ $item->faculty }}</td>

                                                 <td>{{ $item->detail_narration }}</td>

                                                 <td>{{ $item->detail_narration }}</td>

                                                 <td>{{ number_format($item->dr) }}</td>

                                                 <td>{{ number_format($item->cr) }}</td>

                                                 <td>{{ number_format($item->balance) }}</td>

                                             </tr>

                                                @empty
                                                  <tr>
                                                     <td colspan="7">No data found</td>
                                                 </tr>
                                                @endforelse --}}
                                            </tbody>

                                            <tfoot>
                                                <tr>
                                                    <th>Total</th>

                                                    <th></th> <!-- Placeholder for Voucher Type -->

                                                    <th></th> <!-- Placeholder for Transaction ID -->

                                                    <th></th> <!-- Placeholder for Description Opening Balance -->

                                                    <th></th> <!-- Placeholder for Instrument No -->

                                                    <th class="totalDebit2">0</th> <!-- Placeholder for Debit Total -->

                                                    <th class="totalCredit2">0</th> <!-- Placeholder for Credit Total -->

                                                    <th></th> <!-- Placeholder for Balance -->
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>
                                </div>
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

            <script>
                $(document).ready(function() {

                    var lastTdData = $('#example23 tbody tr:last-child td:nth-last-child(2)').text();
                    $('#closing_general_ledger').val(lastTdData);

                    function updateDifferenceAmount() {

                        // Get the values of Balance Amount and Closing General Ledger
                        var balanceAmount = $('#balance_amount').val();
                        var closingGeneralLedger = $('#closing_general_ledger').val() ?? 0;
                        var stringWithoutCommas = closingGeneralLedger.replace(/,/g, '');

                        // Calculate the Difference Amount
                        var differenceAmount = balanceAmount - stringWithoutCommas;

                        // Update the Difference Amount input field
                        $('#difference_amount').val(differenceAmount);
                    }

                    // Call the function when the Balance Amount or Closing General Ledger inputs change
                    $('#close_balance').on('keyup', function() {
                        calculateBalance();
                        updateDifferenceAmount();
                    });

                    // Initial call to set the initial Difference Amount
                    updateDifferenceAmount();

                    function calculateBalance() {

                        // Get the values from input fields
                        var closingBalance = parseFloat($('#close_balance').val().replace(/,/g, '')) || 0;
                        var totalTransistsUnclear = parseFloat($('#depoite_unclear').val().replace(/,/g, '')) || 0;
                        var directDepositUnclear = parseFloat($('#deposit_unclear').val().replace(/,/g, '')) || 0;
                        var unrepresentedCheque = parseFloat($('#unrepresented_cheque').val().replace(/,/g, '')) || 0;

                        // Perform the calculation
                        balanceAmount = closingBalance + totalTransistsUnclear - directDepositUnclear - unrepresentedCheque;

                        // Display the result in the 'Balance Amount' input field
                        $('#balance_amount').val(balanceAmount);
                    }

                    // Initial calculation when the page loads
                    calculateBalance();

                    $(".assign_bank_account").change(function(e) {

                        $("#loader").show();
                        e.preventDefault();
                        $.ajaxSetup({
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            }
                        });

                        var assign_company = $('#comp_code').val();
                        var assign_bank_account = $('.assign_bank_account').val();
                        var assign_bank_branch = $('.assign_bank_branch').val();
                        var from_date = $('.balance_from_date').val();
                        var to_date = $('.balance_to_date').val();

                        $.ajax({
                            url: "{{ url('/acc/banks/bank-reconciliation/get-bankglbyid') }}",
                            method: "POST",
                            data: {
                                'assign_company': assign_company,
                                'assign_bank_account': assign_bank_account,
                                'assign_bank_branch': assign_bank_branch,
                                'from_date': from_date,
                                'to_date': to_date,
                            },

                            success: function(data) {
                                $('#assign_sub_gl').val(data.response.bank_sub_gl_title);
                                $('#close_balance').val(data.response.closing_balance);
                                $('.sub_gl_account').val(data.response.bank_gl);
                                $("#loader").hide();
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

                    // Get Bank Account By Bank Branch
                    $(".assign_bank_branch").change(function(e) {

                        e.preventDefault();
                        $.ajaxSetup({
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            }
                        });

                        var assign_bank_branch = $('.assign_bank_branch').val();

                        $.ajax({
                            url: "{{ url('/acc/banks/bank-reconciliation/get-bankaccountbyid') }}",
                            method: "POST",
                            data: {
                                'assign_bank_branch': assign_bank_branch,

                            },

                            success: function(data) {
                                $('.assign_bank_account').html(data.response.bank_account_dropdown);
                                $("#assign_sub_gl ").val('');

                            }
                        });
                    })


                    $('#comp_code').change(function() {
                        $.ajaxSetup({
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            }
                        });

                        var companyAccId = $(this).val();

                        if (companyAccId == '') {
                            $("#c_name").val('');
                        }

                        $.ajax({

                            url: "{{ url('/acc/company/name') }}",
                            method: "POST",
                            data: {
                                'companyAccId': companyAccId
                            },

                            success: function(data) {
                                $("#project_code").html(data.oUnit);
                                $("#faculty_code").html(data.faculty);
                                $("#dg_code").html(data.dept_group);
                                $("#i_code").html(data.institute);
                                $("#dept_code").html(data.dept);
                                $(".assign_bank_branch").html(data.bank_branch_dropdown);
                                $(".assign_bank_account ").html(
                                    '<option>Select Bank Accounts</option> ');
                                $("#assign_sub_gl ").val('');
                                $("#vendor_profile_code").html(data.vendor_profile_dropdown);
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

                            url: "{{ url('/acc/reports/getinstitutebyproject') }}",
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

                            url: "{{ url('/acc/reports/getdeptbyfaculty') }}",
                            method: "POST",
                            data: {
                                'f_code': f_code
                            },
                            success: function(data) {
                                $("#dept_code").html(data.dept);
                            }
                        });
                    });
                });
            </script>

            <!-- end - This is for export functionality only -->
            <!-- Include jQuery UI -->

            <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>

            <script>
                $(document).ready(function() {

                    // Initialize the date picker

                    $("#check_month_range_to").datepicker({
                        dateFormat: "d-M-y",
                        changeMonth: true, // Allow month selection
                        changeYear: true, // Allow year selection
                    });

                    // Trigger the date picker on icon click

                    $("#calendar-icon").click(function() {
                        $("#check_month_range_to").datepicker("show");
                    });


                    // Initialize the date picker

                    $("#check_month_range_from").datepicker({
                        dateFormat: "d-M-y",
                        changeMonth: true, // Allow month selection
                        changeYear: true, // Allow year selection
                    });

                    // Trigger the date picker on icon click

                    $("#calendar-icon2").click(function() {
                        $("#check_month_range_from").datepicker("show");
                    });

                    var table = $('#example23').DataTable({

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

                    // Calculate and update Debit and Credit totals

                    function updateFooterTotals() {

                        var totalDebit = 0;
                        var totalCredit = 0;
                        table.rows({
                            search: 'applied'
                        }).data().each(function(row) {

                            // Assuming Debit and Credit are formatted strings, e.g., "1,234.56"

                            var debitValue = parseFloat(row[7].replace(/,/g, '')) || 0; // Parse and remove commas

                            var creditValue = parseFloat(row[8].replace(/,/g, '')) || 0; // Parse and remove commas

                            totalDebit += debitValue;

                            totalCredit += creditValue;

                        });

                        // Format the totals for display

                        var formattedTotalDebit = totalDebit.toFixed().replace(/\B(?=(\d{3})+(?!\d))/g, ',');
                        var formattedTotalCredit = totalCredit.toFixed().replace(/\B(?=(\d{3})+(?!\d))/g, ',');

                        var closingBalance = formattedTotalCredit - formattedTotalDebit;

                        // Update the footer elements

                        // $('#example23 tfoot th:nth-child(6)').text(formattedTotalDebit);

                        // $('#example23 tfoot th:nth-child(7)').text(formattedTotalCredit);

                        // $('.totalDebit').text(totalDebit.toFixed(2));

                        // $('.totalCredit').text(totalCredit.toFixed(2));

                        $('.totalDebit').text(formattedTotalDebit);
                        $('.totalCredit').text(formattedTotalCredit);
                        $('.depoite_unclear').val(formattedTotalDebit);
                        $('.unrepresented_cheque').val(formattedTotalCredit);

                        $('.general_ledger').val(closingBalance);
                    }

                    // Initially calculate and update footer totals

                    updateFooterTotals();

                    // Re-calculate and update footer totals whenever the table is redrawn

                    table.on('draw', function() {
                        updateFooterTotals();
                    });
                });

                $(document).ready(function() {

                    var table2 = $('#example24').DataTable({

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

                        order: [
                            [1, 'asc']
                        ]
                    });

                    var table2 = $('#example25').DataTable({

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

                        order: [
                            [1, 'asc']
                        ]
                    });

                    var table2 = $('#example26').DataTable({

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

                        order: [
                            [1, 'asc']
                        ]
                    });


                    // Calculate and update Debit and Credit totals
                    function updateFooterTotals2() {

                        var totalDebit = 0;
                        var totalCredit = 0;
                        table2.rows({
                            search: 'applied'
                        }).data().each(function(row) {

                            // Assuming Debit and Credit are formatted strings, e.g., "1,234.56"

                            var debitValue = parseFloat(row[7].replace(/,/g, '')) || 0; // Parse and remove commas

                            var creditValue = parseFloat(row[8].replace(/,/g, '')) || 0; // Parse and remove commas

                            totalDebit += debitValue;

                            totalCredit += creditValue;
                        });

                        // Format the totals for display

                        var formattedTotalDebit = totalDebit.toFixed().replace(/\B(?=(\d{3})+(?!\d))/g, ',');
                        var formattedTotalCredit = totalCredit.toFixed().replace(/\B(?=(\d{3})+(?!\d))/g, ',');

                        var closingBalance = formattedTotalCredit - formattedTotalDebit;

                        // Update the footer elements

                        // $('#example23 tfoot th:nth-child(6)').text(formattedTotalDebit);

                        // $('#example23 tfoot th:nth-child(7)').text(formattedTotalCredit);

                        // $('.totalDebit').text(totalDebit.toFixed(2));

                        // $('.totalCredit').text(totalCredit.toFixed(2));

                        $('.totalDebit2').text(formattedTotalDebit);
                        $('.totalCredit2').text(formattedTotalCredit);
                        $('.transactionGlDebit2').val(formattedTotalDebit);
                        $('.transactionGlCredit2').val(formattedTotalCredit);

                        $('.gl_closing').val(closingBalance);

                    }

                    // Initially calculate and update footer totals

                    updateFooterTotals2();

                    // Re-calculate and update footer totals whenever the table is redrawn

                    table2.on('draw', function() {
                        updateFooterTotals2();
                    });
                });


                $(document).ready(function() {

                    $(".update_instrument").click(function() {

                        var postInstrumentNos = $('.post_instrument_no').map(function() {
                            return $(this).val();
                        }).get();

                        var postInstrumentNos_id = $('.post_instrument_no_id').map(function() {
                            return $(this).val();
                        }).get();

                        $.ajax({
                            type: 'GET',
                            url: "{{ route('bankReconciliationAutoInstrumentUpdate.serach') }}",
                            data: {
                                post_instrument_no: postInstrumentNos,
                                post_instrument_no_id: postInstrumentNos_id,
                            },

                            success: function(response) {
                                location.reload();
                            },

                            error: function(error) {
                                // console.log(error);
                            }
                        });
                    });


                    $(".update_bank_manual").click(function() {

                        var postInstrumentNos = $('.post_instrument_no').map(function() {
                            return $(this).val();
                        }).get();

                        var postInstrumentNos_id = $('.post_instrument_no_id').map(function() {
                            return $(this).val();
                        }).get();

                        // AJAX request
                        $.ajax({
                            type: 'GET',
                            url: "#",
                            data: {
                                post_instrument_no: postInstrumentNos,
                                post_instrument_no_id: postInstrumentNos_id,
                            },

                            success: function(response) {
                                location.reload();
                            },

                            error: function(error) {
                                // console.log(error);
                            }
                        });
                    });
                });
            </script>


        @endsection
