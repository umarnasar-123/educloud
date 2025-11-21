@extends('layout.finance_main')
@section('title', 'Edit Voucher')

@section('main')

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">

    <link href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css" rel="stylesheet">
    </head>
    </head>

    <style>
        button#form {
            display: none;
        }

        .highlight {
            color: white;
            background-color: #333f4f;
        }

        div#ui-datepicker-div {
            width: 350px;
        }

        .bank_details {
            box-shadow: rgba(17, 17, 26, 0.1) 0px 4px 16px, rgba(17, 17, 26, 0.1) 0px 8px 24px, rgba(17, 17, 26, 0.1) 0px 16px 56px;

        }

        .bank_details:hover {
            box-shadow: rgba(0, 0, 0, 0.56) 0px 22px 70px 4px;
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

        div#ui-datepicker-div {
            width: 350px;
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

        .Btn {
            background: #333F4F;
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

        #submitBtn:hover {
            box-shadow: 0 3px 12px 0 #333F4F;
            transition: all 0.9s ease;
            font-weight: 600;
            background: #fff;
            color: #333F4F;
        }

        #submitBtn {
            background: #333F4F;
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

        .col-md-5 {
            margin-left: -9px;
            padding-left: 0px;
            padding-bottom: 4.3px;
        }

        .row-with-shadow {
            box-shadow: 6px 12px 6px rgba(0, 0, 0, 0.1);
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
            text-align: center;
            width: 100% !important;
            min-width: 200px;
            max-width: 100% !important;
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

        input#selectAllCheckbox {
            background: white;
        }

        .swal2-icon-content {
            display: none !important;
        }

        input#input20 {
            width: 100px !important;
        }

        input#result0 {
            width: 100px !important;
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

        .fileItem {
            display: grid;
            grid-template-columns: auto auto;
            align-items: center;
            border: 1px solid #ccc;
            border-radius: 5px;
            padding: 5px 10px;
            margin-bottom: 5px;
        }

        .form-control:disabled,
        .form-control[readonly] {
            opacity: 1 !important;
            padding-bottom: 6px !important;
            text-align: center;

        }

        table thead tr th {
            background: #333f4f;
            color: #fff;
            position: sticky;
            top: 0;
            z-index: 1;
        }

        .auto-adjust {
            overflow: hidden;
            min-width: 100px;
            /* Optional: minimum width */
            min-height: 38px;
            /* Optional: set min-height to match normal input field */
            resize: none;
            /* Disable manual resize */
        }

        tbody tr td {
            border: 2px solid #333F4F !important;
        }

        .table thead tr th {
            font-size: 12px;
        }

        tbody tr td {
            font-size: 12px;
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

        .input-div {
            position: relative;
            width: 300px;
            height: 40px;
            border: 2px solid #ddd;
            border-radius: 5px;
            background-color: #fff;
            padding: 0 10px;
            box-sizing: border-box;
            font-size: 16px;
            color: #333;
            transition: border-color 0.3s, box-shadow 0.3s;
        }

        .input-div:focus-within {
            border-color: #007bff;
            box-shadow: 0 0 5px rgba(0, 123, 255, 0.5);
        }

        .input-div input {
            border: none;
            outline: none;
            width: 100%;
            height: 100%;
            font-size: 16px;
            color: #333;
            background: transparent;
        }

        .input-div input::placeholder {
            color: #999;
        }

        .input-div:hover {
            border-color: #007bff;
        }

        .input-div::before {
            content: ' ';
            position: absolute;
            top: 50%;
            left: 10px;
            transform: translateY(-50%);
            width: 15px;
            height: 15px;
            background: #007bff;
            border-radius: 50%;
            transition: background-color 0.3s;
        }

        .input-div:hover::before {
            background-color: #0056b3;
        }
    </style>

    <div class="card">

        <div class="card-body">
            <div>
                <div class="form-head mb-2 text-center">
                    <div class="white-box p-1">
                        <h4>Accounting Management System</h4>
                        <h4>Hamdard University</h4>
                        <h4>@yield('title')</h4>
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

                    @if (session()->has('errors'))
                        <div class="alert alert-danger">
                            {{ session()->get('errors') }}
                        </div>
                    @endif
                </div>
            </div>

            <div class="">
                <form id="edit_voucher">
                    @csrf
                    <div class="nav nav-tabs" id="nav-tab" role="tablist"
                        style="gap: 3px; display: grid !important; grid-template-columns: 1fr 1fr 1fr 1fr 1fr 1fr 1fr !important;  border-block-start: 2px solid #343a40; padding-top: 10px; padding-bottom: 2%;">
                        {{-- <button type="button" id="create_form" class="btn btn-primary">Create New</button> --}}
                        @php
                            use App\Models\User;
                            $userRights_edit_enrolment_no = User::userhaspermission(10438);

                        @endphp
                        @if (isset($userRights_edit_enrolment_no))
                            <button id="save" class="btn btn-success">
                                @if ($audit == 1)
                                    Update bank
                                @else
                                    Update
                                @endif
                            </button>
                        @endif   
                        <button type="button" id="submitSelected" class="btn btn-danger">Delete Selected Vouchers</button>
                        {{-- <button type="button" id="print" onclick="print_pdf($ums_transaction->)" class="btn btn-primary"
                            disabled>Print</button> --}}
                        {{-- <button id="view" type="button" class="btn btn-primary">Listing</button>
                        <button id="form" type="button" class="btn btn-primary">Form</button> --}}
                    </div>
                    {{-- {{    dd() }} --}}


                    <div class="loader"></div>
                    <input type="hidden" name="saved_as" id="saved_as" value=''>
                    <input type="hidden" name="total_amount" id="total_amount" value='0'>
                    <input type="hidden" name="pab_no">
                       @if ($tax_check == 1)
                        <h2 style="color: red">Tax has been payed</h2>
                    @endif
                    @if ($audit == 1)
                        <strong style="color: red">You can only update bank because it has been approved by audit</strong>
                    @endif
                    <div class="form">
                        <div class="row">
                            <div class="col-md-10">
                                <input type="hidden" name="cms_result" id="cms_result" value="[]">
                                <div class="container mb-3 justify-content-center border pt-0 py-2 rounded row-with-shadow"
                                    style="border-inline: 9px solid #16365c !important; ">
                                    <div class="row justify-content-center align-items-center g-2">

                                        <div class="col-md-2">
                                            <div class="form-group">
                                                <label class="mb-0 font-weight-bold">Voucher type</label>
                                                <div class="input-group mb-0 form-input">
                                                    <input type="text" class="form-control custom-placeholder"
                                                        name="voucher_type" readonly id="voucher_type"
                                                        value="{{ $ums_transaction->voucher_type }}"
                                                        placeholder="Auto Generated ID"
                                                        style="border: 2px solid #c1c1c1;height: 32px !important;">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-1">
                                            <div class="form-group">
                                                <label class="mb-0 font-weight-bold">Trans No.</label>
                                                <div class="input-group mb-0 form-input">
                                                    <input type="text" class="form-control custom-placeholder"
                                                        name="voucher_id" readonly id="voucher_id"
                                                        value="{{ $ums_transaction->transaction_id }}"
                                                        placeholder="Auto Generated ID"
                                                        style="border: 2px solid #c1c1c1;height: 32px !important;">
                                                </div>
                                            </div>
                                        </div>
                                        {{-- {{ dd($ums_transaction) }} --}}
                                        @php
                                            $paymentDate = $ums_transaction->payment_date
                                                ? \DateTime::createFromFormat(
                                                    'Y-m-d H:i:s',
                                                    $ums_transaction->payment_date,
                                                )
                                                : null;
                                            $transactionDate = $ums_transaction->cms_data->transaction_date
                                                ? \DateTime::createFromFormat(
                                                    'Y-m-d H:i:s',
                                                    $ums_transaction->transaction_date,
                                                )
                                                : null;
                                            $recievingDate = $ums_transaction->recieving_date
                                                ? \DateTime::createFromFormat(
                                                    'Y-m-d H:i:s',
                                                    $ums_transaction->recieving_date,
                                                )
                                                : null;

                                            $payment_date = $paymentDate ? $paymentDate->format('Y-m-d') : '';
                                            $transaction_date = $transactionDate
                                                ? $transactionDate->format('Y-m-d')
                                                : '';
                                            $recieving_date = isset($recievingDate)
                                                ? $recievingDate->format('Y-m-d')
                                                : '';
                                            // dd($recieving_date)
                                        @endphp

                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label class="mb-0 font-weight-bold"> Payment Date :</label>
                                                <div class="input-group mb-0 form-input">
                                                    <input type="date" name="value_date" id="value_date"
                                                        placeholder="Date" class="form-control" value="{{ $payment_date }}"
                                                        style="height: 32px !important;">
                                                    <div class="input-group-append">
                                                        <span class="input-group-text" id="calendar-icon"><i
                                                                class="fas fa-calendar"></i></span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label class="mb-0 font-weight-bold"> Transaction Date :</label>
                                                <div class="input-group mb-0 form-input">
                                                 
                                                        
                                                    <input type="date" name="posting_date" id="posting_date"
                                                        placeholder="Date" class="form-control" @if( $ums_transaction->voucher_type == 'BP')
                                                            readonly
                                                        
                                                            
                                                        @endif
                                                        value="{{ $transaction_date }}" style="height: 32px !important;">
                                                    <div class="input-group-append">
                                                        <span class="input-group-text" id="calendar-icon"><i
                                                                class="fas fa-calendar"></i></span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label class="mb-0 font-weight-bold"> Recieving in FD Date :</label>
                                                <div class="input-group mb-0 form-input">
                                                    <input type="date" name="recieing_date" id="recieing_date"
                                                        placeholder="Date" class="form-control"
                                                        value="{{ $recieving_date }}" style="height: 32px !important;">
                                                    <div class="input-group-append">
                                                        <span class="input-group-text" id="calendar-icon"><i
                                                                class="fas fa-calendar"></i></span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                    @php
                                        $company_lis = DB::table('acc_companies')
                                            // ->where('company_code', $ums_transaction->company_code)
                                            ->get();
                                    @endphp
                                    <!-- Company Code Row -->
                                    <div class="row mb-2 align-items-center border py-2 rounded row-with-shadow"
                                        style="border-block: 9px solid #16365c !important;">

                                        <div class="col-md-2">
                                            <h6 class="mb-0 font-weight-bold" style="text-align: right;">Company
                                            </h6>
                                        </div>

                                        <div class="col-md-4">
                                            <select name="assign_company" id="comp_code"
                                                class="form-control form_wrapper select2 submitted">
                                                <option value="" selected>--------- Select ---------</option>
                                                @foreach ($company_lis as $company_list)
                                                    <option value="{{ $company_list->company_code }}"
                                                        @if ($ums_transaction && $ums_transaction->company_code == $company_list->company_code) selected @endif
                                                        data-company-name="{{ $company_list->company_name }}">
                                                        {{ $company_list->company_code }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="col-md-6">
                                            <input type="text" style="text-align: left;" placeholder="Company Title"
                                                id="company_title" class="form-control"
                                                value="{{ $ums_transaction->company_name }}" disabled>
                                        </div>

                                        @php
                                            // Fetch employees and vendors
                                            $emp_list = DB::table('employees')->get();
                                            $vendor_list = DB::table('acc_vendor_profile')->get();

                                            // Fetch the selected beneficiary (either from employees or vendors)
                                            $selected_beneficiary =
                                                DB::table('employees')
                                                    ->where('emp_id', $ums_transaction->beneficiary_id)
                                                    ->first() ??
                                                DB::table('acc_vendor_profile')
                                                    ->where('id', $ums_transaction->beneficiary_id)
                                                    ->first();

                                            // Determine whether it's an employee or a vendor
                                            $is_employee = isset($selected_beneficiary->emp_id);
                                            $is_vendor = isset($selected_beneficiary->id);
                                        @endphp

                                        <!-- Employee Dropdowns -->
                                        <div class="col-sm-2 {{ $is_employee ? '' : 'd-none' }}" id="employee_dropdown">
                                            <h6 class="mb-0 font-weight-bold" style="text-align: right;" id='emp_label'>
                                                Beneficiary Emp ID</h6>
                                        </div>

                                        <div class="col-sm-4 {{ $is_employee ? '' : 'd-none' }}" id="employee_dropdown2">
                                            <select name="emp_id" id="emp_code"
                                                class="form-control form_wrapper select2 submitted" readonly>
                                                <option value="" selected>--------- Select ---------</option>
                                                @foreach ($emp_list as $item)
                                                    <option value="{{ $item->emp_id }}"
                                                        @if ($is_employee && $selected_beneficiary && $selected_beneficiary->emp_id == $item->emp_id) selected @endif>
                                                        {{ $item->emp_name }} -({{ $item->emp_id }})
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="col-sm-6 {{ $is_employee ? '' : 'd-none' }}" id="employee_dropdown3">
                                            <input type="text" style="text-align: left;"
                                                @if ($is_employee) value="{{ $selected_beneficiary->emp_name }}" @endif
                                                placeholder="Employee Name by ID" id="emp_title"
                                                class="form-control submitted" readonly disabled>
                                        </div>

                                        <!-- Vendor Dropdowns -->
                                        <div class="col-sm-2 {{ $is_vendor ? '' : 'd-none' }}" id="vendor_dropdown">
                                            <h6 class="mb-0 font-weight-bold" style="text-align: right;"
                                                id='vendor_label'>Beneficiary Vendor ID</h6>
                                        </div>

                                        <div class="col-sm-4 {{ $is_vendor ? '' : 'd-none' }}" id="vendor_dropdown2">
                                            <select name="vendor_id" id="titleOfVendor"
                                                class="form-control form_wrapper select2 submitted" readonly>
                                                <option value="" selected>--------- Select ---------</option>
                                                @foreach ($vendor_list as $item)
                                                    <option value="{{ $item->id }}"
                                                        @if ($is_vendor && $selected_beneficiary->id == $item->id) selected @endif>
                                                        {{ $item->vendor_company_name }} -({{ $item->id }})
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="col-sm-6 {{ $is_vendor ? '' : 'd-none' }}" id="vendor_dropdown3">
                                            <input type="text" style="text-align: left;"
                                                @if ($is_vendor) value="{{ $selected_beneficiary->vendor_company_name }}" @endif
                                                placeholder="Vendor Company Name" id="vendor_title"
                                                class="form-control submitted" readonly disabled>
                                        </div>




                                        {{-- <div class="col-md-7">
                                                    <input type="text" style="text-align: left;"
                                                        placeholder="Beneficiary Title" id="beneficiary_title"
                                                        class="form-control" disabled>
                                                </div> --}}

                                        <div class="col-sm-2">
                                            <h6 class="mb-0 font-weight-bold" style="text-align: right;">Payment
                                                Mode</h6>
                                        </div>

                                        <div class="col-sm-4">
                                            <select name="assign_payment_mode" id="check_assign_payment_mode"
                                                class="form-control form_wrapper select2 submitted">
                                                <option value="" selected>--------- Select ---------</option>
                                                <option value="online" @if ($ums_transaction->cms_data->pay_mode == 'online') selected @endif>
                                                    Online</option>
                                                {{-- <option value="cash" @if ($ums_transaction->cms_data->pay_mode == 'cash') selected @endif>
                                                    Cash</option> --}}
                                                <option value="cheque" @if ($ums_transaction->cms_data->pay_mode == 'cheque') selected @endif>
                                                    Cheque</option>
                                            </select>
                                        </div>

                                        @if (isset($ums_transaction) && $ums_transaction->voucher_type == 'BP')
                                            <div class="col-md-2">
                                                <h6 class="mb-0 font-weight-bold" style="text-align: right;">Transfer
                                                    Amount</h6>
                                            </div>

                                            <div class="col-md-4">
                                                <input type="text" style="text-align: left;" placeholder="Amount"
                                                    id="transfer_amount" class="form-control">
                                            </div>
                                        @endif

                                        {{-- @php
    $is_employee = isset($selected_beneficiary->emp_id); // true if it's an employee
@endphp

<div class="col-md-12">
    <button type="button" class="btn btn-primary togglebutton" id="toggleButton">
        {{ $is_employee ? 'Show Vendor Dropdown' : 'Show Employee Dropdown' }}
    </button>
</div> --}}
                                    </div>
                                </div>

                            </div>
                            <div class="col-md-2">
                                <div style="border: 2px solid;text-align:center;background-color:white!important">
                                    <div>

                                        <!-- Content goes here -->
                                        <h5 style="text-align: center">Documents</h5>


                                        <div style="margin-top:10px;padding:10px;" class="bank_details">
                                            <div class="col-md-12" style="background-color: #333f4f">
                                                <strong class="col-md-12 mt-3 radius"
                                                    style="color: white; text-align: left;">Bank
                                                    Details</strong>
                                            </div>
                                            <div class="row col-md-12 mt-2">
                                                <label for="beneficiary_input">Pay To:</label>
                                                <input type="text" class="form-control highlight radius ml-1"
                                                    id="beneficiary_input" name="pay_to"
                                                    value="{{ isset($ums_transaction->cms_data->cms_child_data) ? implode(', ', $ums_transaction->cms_data->cms_child_data->toArray()) : 'Unknown Beneficiary' }}">
                                            </div>

                                            {{-- <div class="row col-md-12">
                                                        <label for="">Title : </label>
                                                        <br>
                                                        <input type="text" name="pay_to" class="highlight radius ml-1" id="bank" />
                    
                                                    </div>
                    
                                                    <div class="row col-md-12">
                                                        <label for="">Branch Code: </label>
                                                        <label class="highlight radius ml-1" id="branch_code"></label>
                                                    </div>
                    
                                                    <div class="row col-md-12">
                                                        <label for="">Account No: </label>
                                                        <label class="highlight radius ml-1" id="acoount_number"></label>
                                                    </div> --}}
                                        </div>

                                        {{-- <div id="document" style="margin-top:10px;padding:10px;" class="bank_details"> --}}
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="table-responsive m-t-40">
                            <div align="right">
                                <button id="add_new_row" type="button" class="submitted btn btn-primary">
                                    <i class="fa fa-plus"></i> Add Row
                                </button>
                            </div>
                            <table id="myDataTable"
                                class="appendrowtable display nowrap table table-hover table-responsive table-striped table-bordered"
                                style="width:100%">
                                <thead style="color: white;background: #16365c;">
                                    <tr>
                                        <th style="text-align:center;"> <input type="checkbox" id="SelectAllRow">
                                        </th>
                                        <th>JV/VI No.</th>
                                        {{-- <th>Sub GL Code</th> --}}
                                        <th>Title of Sub GL Account</th>
                                        <th>Project</th>
                                        <th>Institue / Operating Unit</th>
                                        <th>Department / Faculty</th>
                                        <th>Chq No/cash</th>

                                        <th>WHT</th>
                                        {{-- <th>WHT Amount DR</th>
                                        <th>WHT Amount CR</th> --}}
                                        <th>Debit Amount</th>
                                        <th>Credit Amount</th>
                                        <th>Item ID</th>
                                        <th>Quantity</th>
                                        <th>Delivery date</th>
                                        <th>Remarks</th>


                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        $wtr = DB::table('acc_withholding_tr_detail')
                                            ->leftJoin(
                                                'acc_sub_gl_accounts',
                                                'acc_sub_gl_accounts.sub_gl_acc_code',
                                                '=',
                                                'acc_withholding_tr_detail.sub_gl_acc_code',
                                            )
                                            ->where('acc_withholding_tr_detail.tax_rate', '!=', null)
                                            ->where('acc_withholding_tr_detail.old_wtr_id', '!=', null)

                                            ->get();

                                        // dd($wtr);

                                    @endphp
                                    @foreach ($ums_transaction->ums_child_data as $key => $item)
                                        <tr @if ($item->bank_check == 1) style="background-color: #8fe58f" @endif
                                            @if (empty($ums_transaction->ums_child_data[$key]->cms_id)) style="background-color: orange" @endif>
                                            <td style="text-align:center;padding: 18px;">
                                                <input name="voucher[{{ $key }}][checkbox]" type="checkbox" class="deleteRowbyCheckbox">
                                                <input type="hidden" name="voucher[{{ $key }}][old_child_id]"
                                                    value="{{ $ums_transaction->ums_child_data[$key]->cms_id }}">
                                                <input type="hidden" name="voucher[{{ $key }}][old_tran_id]"
                                                    value="{{ $ums_transaction->ums_child_data[$key]->trans_cms_id }}">
                                                <input type="hidden" name="voucher[{{ $key }}][child_id]"
                                                    value="{{ $ums_transaction->ums_child_data[$key]->id }}">
                                                <input type="hidden" name="voucher[{{ $key }}][bank_check]"
                                                    value="{{ $item->bank_check }}">
                                            </td>
                                            <td align="center">

                                                <input type="text"
                                                    value="{{ $ums_transaction->ums_child_data[$key]->voucher_no }}"
                                                    name="voucher[{{ $key }}][transaction_id]"
                                                    placeholder="Voucher No." class="form-control"
                                                    style="min-width: 100px">
                                            </td>
                                            <td align="center">
                                                <select class="form-select custom-select select2 group_acc_listing"
                                                    name="voucher[{{ $key }}][sub_gl_acc_code]">
                                                    <option value="1" selected>---- Select Sub GL Acc ----</option>
                                                    @foreach ($sub_gl_account as $items)
                                                        <option value="{{ $items['sub_gl_acc_code'] }}"
                                                            @if ($items['sub_gl_acc_code'] == $item->sub_gl_acc_code) selected @endif>
                                                            {{ $items['sub_gl_acc'] }} -({{ $items['sub_gl_acc_code'] }})
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </td>
                                            <td align="center">
                                                <input type="text" class="expened-text"
                                                    name="voucher[{{ $key }}][project_code]"
                                                    value="{{ $item->project_code }}" readonly>
                                            </td>
                                            <td align="center">
                                                <input type="text" class="expened-text"
                                                    name="voucher[{{ $key }}][institute_code]"
                                                    value="{{ $item->institute_code }}" readonly>
                                            </td>
                                            <td align="center">
                                                <h6><strong>{{ $item->department_name }} -
                                                        {{ $item->department_code }}</strong></h6>
                                                <div class="d-none">
                                                    <input type="text"
                                                        name="voucher[{{ $key }}][department_code]"
                                                        value="{{ $item->department_code }}">
                                                </div>
                                            </td>
                                            <td align="center">
                                                <input type="text" name="voucher[{{ $key }}][cash]"
                                                    value="{{ $item->cheque_no }}" placeholder="cheque no"
                                                    class="form-control" style="min-width: 100px">
                                            </td>
                                            <td align="center">
                                                {{-- <input type="text" class="form-control" style="min-width: 100px"
                                                    value="{{ $item->wht }}"
                                                    name="voucher[{{ $key }}][wht_rate]" value="0"
                                                    placeholder="WHT Rate" readonly> --}}
                                                <select class="form-select custom-select select2 group_acc_listing"
                                                    name="voucher[{{ $key }}][wht_rate]">
                                                    <option value="" selected>---- Select with holding tax ----
                                                    </option>
                                                    @foreach ($wtr as $items)
                                                        <option value="{{ $items->old_wtr_id }}"
                                                            @if ($items->old_wtr_id == $item->old_tax_id) selected @endif>
                                                            {{ $items->sub_gl_acc }} -({{ $items->tax_rate }})
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </td>
                                            <td align="center">
                                                <input type="number" name="voucher[{{ $key }}][debit_amount]"
                                                    placeholder="0.00" value="{{ $item->debit_amount }}"
                                                    @if ($audit == 1 ||  $tax_check == 1) readonly @endif
                                                    class="form-control input4" style="min-width: 100px">
                                            </td>
                                            <td align="center">
                                                <input type="number" id="credit_amount_{{ $key }}"
                                                    name="voucher[{{ $key }}][credit_amount]"
                                                    @if ($audit == 1   ||  $tax_check == 1) readonly @endif
                                                    value="{{ $item->credit_amount }}" placeholder="0.00"
                                                    class="form-control input5" style="min-width: 100px">
                                            </td>
                                            <td align="center">

                                                <select class="form-select custom-select select2 group_acc_listing"
                                                    name="voucher[{{ $key }}][item_id]">
                                                    <option value="" selected>---- Select Item ----
                                                    </option>
                                                    @foreach ($items_all as $val)
                                                        <option value="{{ $val->cms_item_id }}"
                                                            @if ($val->cms_item_id == $item->item_id) selected @endif>
                                                            {{ $val->item }} -({{ $val->cms_item_id }})
                                                            -({{ $val->sub_gl_acc }})
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </td>
                                            <td align="center">
                                                <input type="number" id="quantity{{ $key }}"
                                                    name="voucher[{{ $key }}][quantity]"
                                                    value="{{ $item->quantity }}" placeholder="0"
                                                    class="form-control input5" style="min-width: 100px">
                                            </td>
                                            @php
                                                $delivery_date1 = null;
                                                if (isset($item->delivery_date)) {
                                                    $delivery_date = \DateTime::createFromFormat(
                                                        'Y-m-d H:i:s',
                                                        $item->delivery_date,
                                                    );
                                                    // dd(  $delivery_date);

                                                    $delivery_date1 = $delivery_date->format('Y-m-d');
                                                }

                                            @endphp
                                            <td align="center">
                                                <input type="date" id="del{{ $key }}"
                                                    name="voucher[{{ $key }}][delivery_date]"
                                                    value="{{ $delivery_date1 }}" placeholder="" class="form-control"
                                                    style="min-width: 100px">

                                            </td>
                                            <td align="center">
                                                <input type="text" name="voucher[{{ $key }}][remarks]"
                                                    value="{{ $item->remarks }}" placeholder="Description"
                                                    @if ($audit == 1) readonly @endif
                                                    class="expened-text">
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>

                                <tfoot style=" color: white; background: #16365c;">
                                    <tr>
                                        <th>Total Amount</th>
                                        <th></th>
                                        {{-- <th></th> --}}
                                        <th></th>
                                        <th></th>
                                        <th></th>
                                        <th></th>
                                        <th></th>
                                        <th id="tax"></th>
                                        <th id="debiting"></th>
                                        <th id="crediting"></th>
                                        <th></th>
                                        <th></th>

                                        <th></th>

                                        <th></th>
                                    </tr>
                                </tfoot>
                                <div class="d-none">
                                    <input type="text" name ="total_debit" id="debiting1">
                                    <input type="text" name ="total_credit" id="crediting1">
                                </div>

                                <tfoot style=" color: white; background: #16365c !important;">
                                    <tr>
                                        <td class="credit_row_th"></td>
                                        <td class="credit_row_th"></td>
                                        <td style="display: none" class="credit_row_th" id="sub_gl_code">
                                        </td>
                                        <td class="credit_row_th" id="sub_gl_code_name"></td>
                                        <td class="credit_row_th" id="project_code"></td>
                                        <td class="credit_row_th"></td>
                                        <td class="credit_row_th"></td>

                                        <td class="credit_row_th" id="cash"></td>
                                        <td class="credit_row_th"></td>
                                        <td class="credit_row_th"></td>
                                        {{-- <td class="credit_row_th"></td>
                                        <td class="credit_row_th"></td> --}}
                                        <td class="credit_row_th" id="credit_amount"></td>
                                        <td class="credit_row_th" id="description">
                                        <th></th>
                                        <th></th>

                                        <th></th>

                                        <td style="display: none" class="credit_row_th" id="type">

                                            </th>
                                    </tr>
                                </tfoot>
                            </table>

                            {{-- <button type="button" id="deleteSelected" class="btn btn-danger"><svg
                                            xmlns="http://www.w3.org/2000/svg" style="margin-right: 3px;" width="16"
                                            height="16" fill="currentColor" class="bi bi-trash" viewBox="0 0 16 16">
                                            <path
                                                d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5Zm2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5Zm3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0V6Z" />
                                            <path
                                                d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1v1ZM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4H4.118ZM2.5 3h11V2h-11v1Z" />
                                        </svg>Delete
                                    </button> --}}

                        </div>


                    </div>


            </div>

            <div class="card show_table" style="display: none">

                <div class="card-body">
                    <h4 class="card-title"></h4>
                    <h6 class="card-subtitle"></h6>
                    <div class="table-responsive  scrollitm-t-40">
                        <table id="example23"
                            class="display nowrap text-center table table-hover table-striped table-bordered"
                            cellspacing="0" width="100%">

                            <thead>
                                <tr>
                                    <th></th>

                                    <th>View</th>
                                    <th>Voucher No.</th>
                                    {{-- <th>Voucher Type</th> --}}
                                    <th>Beneficiary</th>
                                    {{-- <th>Payment status</th> --}}

                                    <th>Payment Mode</th>
                                    <th>Level 1</th>
                                    <th>Level 2</th>
                                    <th>Level 3</th>
                                    <th>Level 4</th>

                                    {{-- <th>Level 5</th> --}}
                                    {{-- <th>Debit</th>
                                    <th>Credit</th> --}}
                                </tr>
                            </thead>

                            {{-- <tbody> --}}

                            {{-- @foreach ($bpv as $key => $item) --}}
                            {{-- <tr>
                                        <td>
                                            <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#exampleModalCenter" onclick="getdocs({{$item->ums_transaction_id}})" class="btn btn-primary"> docs</button>
                                        </td>
                                        <td>
                                            <a target="_blank" href="/acc/bankpayment/pdf/{{ $item->ums_transaction_id }}">
                                                <i style="color: #3a825f;" class="fas fa-print mr-4"></i>
                                            </a>
                                        </td> --}}

                            {{-- <td>{{$item->ums_transaction_id}}</td> --}}
                            {{-- <td>{{$item->t_type}}</td> --}}
                            {{-- <td>{{$item->beneficiary_name}}</td> 1 --}}
                            {{-- <td>@if (isset($item->payment_status))
                                            <a style="padding: 5px;color:white" class="badge badge-success">Paid</a>
                                             @else
                                             <a style="padding: 5px;color:white" class="badge badge-danger">UnPaid</a>

                                        @endif</td> --}}
                            {{-- <td style="text-transform: capitalize;"> @if ($item->payment_mode == 'online')
                                            <a style="padding: 5px;color:white" class="badge badge-info">{{ $item->payment_mode }}</a>
                                           @else 
                                           <a style="padding: 5px;color:white" class="badge badge-success">{{ $item->payment_mode }}</a>
                                        @endif</td> --}}
                            {{-- @foreach ($item->level as $val)
                                        @if ($val->status == 'approved')
                                        <td><button class="badge badge-success">approved</button></td>  
                                          @elseif ($val->status == 'revert')  
                                        <td><button class="badge badge-danger">revert</button></td> 
                                        @elseif ($val->status == 'pending')  
                                        <td><button class="badge badge-warning">pending</button></td> 
                                        @elseif ($val->status == 'reject')  
                                        <td><button class="badge badge-danger">reject</button></td> 
                                        @elseif ($val->status == 'wait')  
                                        <td><button class="badge badge-info">wait</button></td> 
                                        @endif
                                        @endforeach --}}
                            {{-- <td><a href="{{ route('withholdingtaxrate-inner', ['id' => $item->id]) }}"
                                                style="font-size: 10px" class="btn btn-primary" target="_blank">Tax Rate
                                                Detail
                                            </a>
                                        </td> --}}
                            {{-- </tr> --}}
                            {{-- @endforeach --}}

                            {{-- </tbody> --}}

                        </table>
                    </div>
                </div>
            </div>
        </div>

    </div>
    </form>
    </div>



@endsection


@section('script')
    <script src="{{ asset('assets/node_modules/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- start - This is for export functionality only -->
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.flash.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.print.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert2/11.10.8/sweetalert2.all.js"></script>
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <script>
        $(document).ready(function() {
            $("#submitSelected").click(function (e) {
        let selectedVouchers = [];
        e.preventDefault(); 
        $(".deleteRowbyCheckbox:checked").each(function () {
            let row = $(this).closest("tr");
            selectedVouchers.push({
                old_tran_id: row.find('input[name*="[old_tran_id]"]').val(),
                old_child_id: row.find('input[name*="[old_child_id]"]').val(),
                transaction_id: row.find('input[name*="[transaction_id]"]').val(),
                child_id: row.find('input[name*="[child_id]"]').val()
            });
        });

        if (selectedVouchers.length === 0) {
            alert("No vouchers selected!");
            return;
        }

        $.ajax({
            url: "/delete-vouchers", // Laravel route to handle the request
            type: "POST",
            data: {
                _token: $('meta[name="csrf-token"]').attr("content"),
                vouchers: selectedVouchers
            },
            success: function (response) {
                alert(response.message);
                location.reload();
            },
            error: function (xhr, status, error) {
                console.error(xhr.responseText);
                alert("Error processing the request.");
            }
        });
    });
            function calculateTotalCreditAmount() {
                let total = 0;
                $('input[name^="voucher["][name$="][credit_amount]"]').each(function() {
                    total += parseFloat($(this).val()) || 0;
                });
                $('#transfer_amount').val(total.toFixed(2));
            }

            // Calculate total on page load
            calculateTotalCreditAmount();

            // Recalculate when input values change
            $('input[name^="voucher["][name$="][credit_amount]"]').on('change', calculateTotalCreditAmount);
        });
    </script>
    <script>
        $("#toggleButton").on("click", function() {
            let title, text, confirmText, cancelText;

            if (showEmployeeDropdown) {
                title = 'Switch to Vendor Dropdowns?';
                text = 'This will remove the selected employee.';
                confirmText = 'Switch to Vendor';
                cancelText = 'Cancel';
            } else {
                title = 'Switch to Employee Dropdowns?';
                text = 'This will remove the selected vendor.';
                confirmText = 'Switch to Employee';
                cancelText = 'Cancel';
            }

            Swal.fire({
                title: title,
                text: text,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: confirmText,
                cancelButtonText: cancelText,
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    if (showEmployeeDropdown) {
                        $('#employee_dropdown, #employee_dropdown2, #employee_dropdown3').fadeOut(
                            function() {
                                $(this).addClass('d-none');
                            });
                        $('#vendor_dropdown, #vendor_dropdown2, #vendor_dropdown3').removeClass('d-none')
                            .fadeIn();
                        $('#emp_code').val(null).trigger('change');
                        $('#emp_title').val('');

                        $('#toggleButton').text('Show Employee Dropdown');
                    } else {
                        $('#employee_dropdown, #employee_dropdown2, #employee_dropdown3').removeClass(
                            'd-none').fadeIn();
                        $('#vendor_dropdown, #vendor_dropdown2, #vendor_dropdown3').fadeOut(function() {
                            $(this).addClass('d-none');
                        });

                        $('#titleOfVendor').val(null).trigger('change');
                        $('#vendor_title').val('');

                        $('#toggleButton').text('Show Vendor Dropdown');
                    }

                    showEmployeeDropdown = !showEmployeeDropdown;
                }
            });
        });
    </script>
    <script>
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        $("#save").click(function(event) {
            event.preventDefault();
            console.log('hhh');
            $('#saved_as').val('active');
            var formData = new FormData($("#edit_voucher")[0]);
            var url = "{{ route('voucher-update') }}";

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
                        // $('.submitted').prop('disabled', true);
                    }
                }
            });

            return false;
        });

        // $("#view").click(function() {
        //     if ($('#view').html() == 'Form') {
        //         // $('.form-width').remove('col-lg-10')
        //         // $('.form-width').addClass('col-lg-12')
        //         $('.show_table').hide()
        //         $('.form').show()
        //         $('#view').text('Listing')

        //     } else {
        //         $('.form').hide()
        //         $('.show_table').show()
        //         $('#view').text('Form')
        //     }
        // })
        var institute = @json($institute);
        var department = @json($institute_department_list);
        var wtr = @json($wtr);

        $(document).on('input', '.input4,.input5', function() {
            var $row = $(this).closest('tr');
            let value = parseFloat($(this).val());
            if (value < 0) {
                $(this).val(0);
            }
            TotalPrice();
        });

        function TotalPrice() {
            var totalCr = 0;
            var totalDr = 0;

            $("#myDataTable tbody tr").each(function() {
                var amount3 = parseFloat($(this).find('.input4').val()) || 0;
                var amount4 = parseFloat($(this).find('.input5').val()) || 0;
                totalCr += amount4;
                totalDr += amount3;
            });

            $("#crediting").text(totalCr.toFixed(2));
            $("#crediting1").val(totalCr);

            $("#debiting").text(totalDr.toFixed(2));
            $("#debiting1").val(totalDr);

        }
        TotalPrice();


        const disableSelectOptions = (selector) => {
            const selectElement = $(selector);
            selectElement.empty().append(`<option value="" disabled selected>No Data Found</option>`);
        };

        function appendProjectAndFacultyOptions(selected) {
            const rowIndex = selected.name.match(/\d+/)[0];
            const selectedInstitute = $(`[name="voucher[${rowIndex}][institute_code]"]`).val();

            const projectCodeSelect = $(`[name="voucher[${rowIndex}][project_code]"]`);
            const facultyCodeInput = $(`[name="voucher[${rowIndex}][faculty_code]"]`);

            if (selectedInstitute) {

                const instituteData = institute.find(inst => inst.institute_code === selectedInstitute);
                const filteredDepartment = department.filter(department => department.institute_code === selectedInstitute);

                const selectElement = $(`[name="voucher[${rowIndex}][department_code]"]`);
                selectElement.empty().append('<option value="">------ Select ------</option>');

                if (filteredDepartment.length > 0) {
                    filteredDepartment.forEach(department => {
                        selectElement.append(
                            `<option value="${department.department_code}">${department.department_name} -(${department.department_code})</option>`
                        );
                    });
                } else {
                    disableSelectOptions(`[name="voucher[${rowIndex}][department_code]"]`);
                }

                if (instituteData) {

                    projectCodeSelect.empty().append(
                        `<option value="${instituteData.project_code}" selected>${instituteData.project_name} -(${instituteData.project_code})</option>`
                    ).prop('disabled', false);

                    facultyCodeInput.val(instituteData.faculty_code);
                } else {

                    projectCodeSelect.empty().append(`<option value="" disabled selected>No Data Found</option>`).prop(
                        'disabled', true);
                    facultyCodeInput.val('');
                }
            } else {

                projectCodeSelect.empty().append(`<option value="" disabled selected>First select an institute</option>`)
                    .prop('disabled', true);
                facultyCodeInput.val('');
                disableSelectOptions(`[name="voucher[${rowIndex}][department_code]"]`);
            }
        }

        $(document).ready(function() {
            var rowIndex = 1000;

            function addNewRow() {
                var selectedCompanyCode = $('[name="assign_company"]').val();

                var filteredInst = institute.filter(inst => inst.company_code === selectedCompanyCode);

                var newRow = `
            <tr>
                <td style="text-align:center;padding: 18px;">
                    <input type="checkbox" class="deleteRowbyCheckbox">
                    <br>
                    <a href="#" class="btn btn-info" >new</a>

                </td>
                                                <input type="hidden"
                                                  
                                                    name="voucher[${rowIndex}][new_row]"  
                                                    placeholder="Voucher No." class="form-control"
                                                    style="min-width: 100px" value='1'>
                                 
                 
<td align="center">

                                                <input type="text"
                                                    value=""
                                                    name="voucher[${rowIndex}][transaction_id]"  
                                                    placeholder="Voucher No." class="form-control"
                                                    style="min-width: 100px">
                                            </td>
                
                <td align="center">
                    <select class="form-select custom-select select2 group_acc_listing" name="voucher[${rowIndex}][sub_gl_acc_code]">
                        <option value="" selected>---- Select Sub GL Acc ----</option>
                         @foreach ($sub_gl_account as $items)
                        <option value="{{ $items['sub_gl_acc_code'] }}" >{{ $items['sub_gl_acc'] }} - ({{ $items['sub_gl_acc_code'] }})</option>
                        @endforeach
                    </select>
                </td>
                <td align="center">
                      <select class="form-select custom-select select2 dpt_listing" name="voucher[${rowIndex}][project_code]" disabled>
                        <option value="" selected>First select an institute</option>
                    </select>
                </td>
                <td align="center">
                    <select class="form-select custom-select select2 inst_listing" name="voucher[${rowIndex}][institute_code]" onchange="appendProjectAndFacultyOptions(this)">
                        <option value="" selected>---- Select Institute ----</option>
                         ${filteredInst.map(inst => `<option value="${inst.institute_code}">${inst.institute_name} -(${inst.institute_code})</option>`).join('')}
                    </select>
                </td>
                <td align="center">
                    <select class="form-select custom-select select2 dpt_listing" name="voucher[${rowIndex}][department_code]">
                        <option value="" selected>---- Select Department ----</option>
                    </select>
                    <div class="d-none">
                        <input type="text" name="voucher[${rowIndex}][faculty_code]" id="" value="">
                    </div>
                </td>
                <td align="center">
                    <input type="text" name="voucher[${rowIndex}][cash]" value="" placeholder="cheque no" class="expened-text">
                </td>
                <td align="center">
                     <select class="form-select custom-select select2 group_acc_listing" name="voucher[${rowIndex}][wht_rate]">
                        <option value="" selected>---- Select Wtr ----</option>
                         @foreach ($wtr as $items)
                        <option value="{{ $items->old_wtr_id }}" >{{ $items->tax_item }} -({{ $items->old_wtr_id }})</option>
                        @endforeach
                    </select>
                </td>
                <td align="center">
                    <input type="number" name="voucher[${rowIndex}][debit_amount]" placeholder="0.00" value="" class="form-control input4" style="min-width: 100px">
                </td>
                <td align="center">
                    <input type="number" id="credit_amount_${rowIndex}" name="voucher[${rowIndex}][credit_amount]" value="" placeholder="0.00" class="form-control input5" style="min-width: 100px">
                </td>
                <td align="center">
                    <input type="number" id="credit_amount_${rowIndex}" name="voucher[${rowIndex}][item_id]" value="" placeholder="0.00" class="form-control input5" style="min-width: 100px">
                </td>
                <td align="center">
                    <input type="number" id="credit_amount_${rowIndex}" name="voucher[${rowIndex}][discount]" value="" placeholder="0.00" class="form-control input5" style="min-width: 100px">
                </td>
                <td align="center">
                    <input type="date" id="credit_amount_${rowIndex}" name="voucher[${rowIndex}][delivery_date]" value="" placeholder="0.00" class="form-control input5" style="min-width: 100px">
                </td>
                <td align="center">
                    <input type="text" name="voucher[${rowIndex}][remarks]" value="" placeholder="Description" class="expened-text">
                </td>
                    <input type="hidden" name="voucher[${rowIndex}][bank_check]" value="0" placeholder="Description" class="expened-text">

            </tr>
        `;

                rowIndex++;

                $('#myDataTable tbody').prepend(newRow);
                $('.select2').select2();
            }

            $(document).on('click', '#add_new_row', function() {
                if ($('#company_title').val()) {
                    addNewRow();
                } else {
                    alert('Please select a company, otherwise the row will not expand.');
                }
            });


            $('#example23').DataTable({
                responsive: true,

                // dom: 'Bfrtip',
                // buttons: [
                //     'copy', 'csv', 'excel', 'pdf', 'print'
                // ]
            });


            // $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass(
            //     'btn btn-primary mr-1');
        });
        jQuery('button#view').click(function() {
            jQuery('.form').hide();
            jQuery('.form-width').remove('col-lg-10');
            jQuery('.form-width').addClass('col-lg-12');
            jQuery('.show_table').show()
            jQuery(this).hide();
            jQuery('#form').show();
        });

        jQuery('button#form').click(function() {
            jQuery('.form').show();
            jQuery('.form-width').addClass('col-lg-10');
            jQuery('.form-width').removeClass('col-lg-12');
            jQuery('.show_table').hide()
            jQuery(this).hide();
            jQuery('button#view').show();
        });

        //Submit Form
        //-----------------------------------------------------------------------


        let showEmployeeDropdown = @json($is_employee);





        //Print Form
        //-----------------------------------------------------------------------
        function print_pdf() {

            var bpv_no = $('#bpv_no').val();
            alert(bpv_no);

            var url = '/acc/bankpayment/pdf/' + bpv_no;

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

                    swal.fire('Bank Payment Voucher Downloaded',
                        data.message, "success");
                    var blob = new Blob([data], {
                        type: 'application/pdf'
                    });

                    var link = document.createElement('a');
                    link.href = window.URL.createObjectURL(blob);
                    link.download = 'bpv.pdf';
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
            window.location.href = "{{ route('BankPaymentVoucher-index') }}";
        });

        $(document).ready(function() {

            var companies = @json($company_list);
            var employee = @json($employee);
            var vendor = @json($vendor);


            $('#comp_code').change(function() {
                var selectedCompany = $(this).val();

                const foundCompany = companies.find(item => item.company_code === selectedCompany)
                const compname = foundCompany ? foundCompany.company_name : null;
                console.log(compname)
                $('#company_title').val(compname);
                $('#vendor_title').val('');
                $('#emp_title').val('');



            });



            $('#titleOfVendor').change(function() {
                var selectedVendor = $(this).val();
                const foundvendor = vendor.find(item => item.id === selectedVendor)
                const vendorname = foundvendor ? foundvendor.vendor_company_name : null;
                $('#vendor_title').val(vendorname);
            });

            $('#emp_code').change(function() {
                var selectedEmp = $(this).val();
                const foundemp = employee.find(item => item.emp_id === selectedEmp)
                const empname = foundemp ? foundemp.emp_name : null;
                $('#emp_title').val(empname);
            });






        });
    </script>
@endsection
