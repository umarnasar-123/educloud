@extends('layout.finance_main')

@if (isset($faEditData))
    @section('title', 'EDIT MANUAL FINANCIAL ADVICE')
  
@else
    @section('title', 'MANUAL FINANCIAL ADVICE')
@endif

@section('main')
  @php
    use App\Models\User;
      @endphp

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
            min-width: 200px;
            max-width: 100% !important;
        }

        .th {
            font-weight: 600 !important;
        }

        .td {
            font-weight: 600 !important;
        }

        .checkbox-wrapper {
            --borderColor: #333f4f;
            --borderWidth: 0.1em !important;
            margin-block-end: 0.3em !important;
            margin-inline-start: 0.1em !important;
        }

        input#selectAllCheckbox {
            background: white;
        }

        .quantity {
            display: inline-flex;
            border: 1px solid black;
            border-radius: 4px;
            overflow: hidden;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .quantity button {
            background: #333f4f;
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

        ::-webkit-scrollbar {
            width: 15px;
        }

        ::-webkit-scrollbar-track {
            box-shadow: inset 0 0 5px grey;
            /* border-radius: 10px; */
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
            /* box-shadow: 10px 10px 5px #333F4F; */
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
            /* border-radius: 10px !important; */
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
            background: #333f4f;
            color: white;
            cursor: pointer;
            width: 35%;
        }

        .formbold-btn:hover {
            box-shadow: 0px 3px 8px rgba(0, 0, 0, 0.05);
        }

        .vertical-responsive-container {
            display: flex;
            flex-direction: column;
            height: 100%;
            max-height: 100%;
        }

        .vertical-responsive-content {
            flex-grow: 1;
            overflow-y: auto;
            /* Enable vertical scrolling if content overflows */
        }

        #loader {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-100%, -100%);
            z-index: 1000;
            background: rgba(255, 255, 255, 0.8);
            padding: 10px;
            border-radius: 5px;
        }

        .spinner-border {
            width: 6rem;
            height: 6rem;
            border: .75em solid currentColor;
            color: #03a9f3 !important;
            border-right-color: transparent;
            border-radius: 50%;
            animation: spinner-border 1.70s linear infinite;
        }

        .fileItem {
            display: grid !important;
            grid-template-columns: auto auto !important;
            align-items: center !important;
            border: 1px solid #ccc !important;
            border-radius: 5px !important;
            padding: 5px 10px !important;
            margin-bottom: 5px !important;
        }

        .fileName {
            overflow: hidden !important;
            white-space: normal !important;
            word-wrap: break-word !important;
            margin-right: 10px !important;
        }

        .p-info {
            margin-bottom: 5px !important;
            font-weight: 500 !important;
        }

        .swal2-icon-content {
            display: none !important;
        }

        .switch {
            position: relative;
            display: inline-block;
            width: 80px;
            /* Adjusted width for labels */
            height: 34px;
        }

        .switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }

        .slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: #ccc;
            transition: .4s;
            border-radius: 34px;
        }

        .slider:before {
            position: absolute;
            content: "OFF";
            height: 26px;
            width: 26px;
            left: 4px;
            bottom: 4px;
            background-color: white;
            transition: .4s;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: bold;
            color: #f32121;
        }

        input:checked+.slider {
            background-color: #2196F3;
            /* background-color: #04ff00; */

        }

        input:checked+.slider:before {
            transform: translateX(46px);
            /* Adjusted for width and position */
            content: "ON";
            color: #05ab03;
        }

        .label-text {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            font-size: 12px;
            font-weight: bold;
            color: white;
        }

        .label-off {
            left: 12px;
        }

        .label-on {
            right: 12px;
        }

        .sweet-alert .confirm {
            background-color: #ff5733 !important;
        }

        .sweet-alert .confirm:hover {
            background-color: #c0392b !important;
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

    @csrf
    <form method="POST" id="{{ isset($faEditData) ? 'UpdateFa' : 'manual_financial_advice' }}"
        enctype="multipart/form-data">
        <div class="row">
            <div class="col-lg-10 form-wid" style="padding-right: 0; padding-left: 0;">
                <div class="card">
                    <div class="card-body">
                        <div class="tab-content">
                            <div class="tab-pane active" id="home7" role="tabpanel">

                                <div class="form-head mb-2 text-center">
                                    <div class="white-box p-1">
                                        <h4>ACCOUNTS MANAGEMENT SYSTEM</h4>
                                        <h4 class="titlecomp" id="titlecomp">
                                            @if (isset($faEditData))
                                                {{ $faEditData->company_name }}
                                            @endif
                                        </h4>
                                        <h4>
                                            @if (isset($faEditData))
                                                EDIT
                                            @else
                                                CREATE
                                            @endif MANUAL FINANCIAL ADVICE
                                        </h4>
                                    </div>
                                </div>

                                <div class="nav nav-tabs" id="nav-tab" role="tablist"
                                    style="gap: 3px; display: grid !important;grid-template-columns: 2fr 2fr 2fr 2fr 2fr 2fr 2fr !important;  border-block-start: 2px solid #343a40;padding-top: 10px;padding-bottom: 2%;">

                                    <button class="btn btn-dropbox Btn" type="button" id="create_form"
                                        @if (isset($faEditData)) target="_blank" @endif>Create New</button>
                                    <button class="btn btn-dropbox Btn" id="save" type="submit" name="submit_type"
                                        value="save">Save</button>
                                    {{-- <button type="submit" class="btn btn-dropbox  Btn" name="submit_type"
                                            value="save_as_draft">Save
                                            as Draft</button> --}}
                                    <button type="button" id="print" onclick="print_pdf()"
                                        class="btn btn-dropbox Btn nav-link button"
                                        @if (!isset($faEditData)) disabled @endif>Print</button>
                                    @if (!isset($faEditData))
                                        <button id="view" type="button" class="btn btn-primary ">Listing</button>
                                        <button id="form" type="button" class="btn btn-primary d-none">Create
                                            Manual
                                            Financial Advice</button>
                                    @endif


                                </div>
                                <div class="financial_advice">


                                    <div class="container mb-3 justify-content-center border pt-0 py-2 rounded row-with-shadow"
                                        style="border-inline: 9px solid #16365c !important;">
                                        <div class="row justify-content-center align-items-center g-2">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label class="mb-0 font-weight-bold">FA No.</label>
                                                    <div class="input-group mb-0 form-input">
                                                        <input type="text" class="form-control custom-placeholder"
                                                            placeholder="FA No." id="fa_no" name="fa_no" readonly
                                                            id="form-input"
                                                            @if (isset($faEditData)) value="{{ $faEditData->fa_no }}"
                                                            @else
                                                            value="{{ $fa_no }}" @endif
                                                            style="border: 2px solid #c1c1c1;height: 32px !important;">
                                                    </div>

                                                </div>
                                            </div>

                                            <div class="col-md-4">

                                                {{-- <label class="mb-0 font-weight-bold">Fetch Data by Created GRN No.</label>
                                                <div class= "form-group" style="display: inline-table;">

                                                    <div class="input-group mb-0">
                                                        <select class="form-select custom-select select2"
                                                            style="max-width: 70px !important" id="grn" name="grn"
                                                            style="border: 2px solid #c1c1c1;height: 32px !important;">
                                                            <option value="" selected>--- Select GRN No ---</option>
                                                            @foreach ($goodsReceivedNote as $val)
                                                                <option value="{{ $val->grn_no }}">{{ $val->grn_no }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                                <button class="btn btn-success" type="button"
                                                    id="enter">Enter</button> --}}
                                            </div>

                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    @if (isset($faEditData))
                                                        <label class="mb-0 font-weight-bold">Posted Date:</label>
                                                        <input type="hidden" name="editfa" value="edit_fa">
                                                    @else
                                                        <label class="mb-0 font-weight-bold">Posting Date:</label>
                                                    @endif
                                                    <div class="input-group mb-0 form-input">
                                                        <input type="text" name="posting_date"
                                                            @if (isset($faEditData)) value="{{ \Carbon\Carbon::parse($faEditData->posting_date)->format('d-m-Y') }}"
                                                                @else
                                                                    id="datePicker" @endif
                                                            placeholder="Posting Date" class="form-control"
                                                            style="height: 32px !important;" readonly>
                                                        <div class="input-group-append">
                                                            <span class="input-group-text" id="calendar-icon">
                                                                <i class="fas fa-calendar"></i>
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row mb-2 align-items-center border py-2 rounded row-with-shadow"
                                        style="border-block: 9px solid #16365c !important;">
                                        <div class="col-md-1" style="padding-left: 5px;padding-right: 0;">
                                            <h6 class="mb-0 font-weight-bold">Company</h6>
                                        </div>
                                        <div class="col-md-4">
                                            @php
                                                if (isset($faEditData)) {
                                                    $company_list = DB::table('acc_companies')
                                                        ->where('company_code', $faEditData->company_code)
                                                        ->first();
                                                } else {
                                                    $company_list = DB::table('acc_companies')->get();
                                                }
                                            @endphp

                                            <select class="form-select custom-select select2 form-select2 submitted"
                                                id="comp_code" name="company_code" onchange="appendOptions(this)">
                                                @if (isset($faEditData))
                                                    <option value="{{ $company_list->company_code }}"
                                                        data-company-name="{{ $company_list->company_name }}">
                                                        {{ $company_list->company_code }}
                                                        ({{ $company_list->company_name }})
                                                    </option>
                                                @else
                                                    <option value="">--------- Select ---------</option>
                                                    @foreach ($company_list as $key => $val)
                                                        <option value="{{ $val->company_code }}"
                                                            data-company-name="{{ $val->company_name }}">
                                                            {{ $val->company_code }} ({{ $val->company_name }})
                                                        </option>
                                                    @endforeach
                                                @endif
                                            </select>
                                        </div>

                                        <div class="col-md-7">
                                            <input type="text" placeholder="Company Title" id="company_title"
                                                class="form-control" disabled
                                                value="@if (isset($faEditData)) {{ $faEditData->company_name }} @endif">
                                        </div>

                                        <div class="col-sm-1">
                                            <h6 class="mb-0 font-weight-bold">Title Of Vendor</h6>
                                        </div>

                                        <div class="col-sm-4">
                                            <select class="form-select custom-select select2 form-select2 submitted"
                                                id="titleOfVendor" name="vendor_id">
                                                @if (isset($faEditData))
                                                    <option value="">--------- Select ---------</option>
                                                    @foreach ($vendor as $key => $val)
                                                        <option value="{{ $val->id }}"
                                                            @if ($val->id === $faEditData->vendor_id) selected @endif
                                                            data-vendor-name="{{ $val->vendor_company_name }}">
                                                            {{ $val->vendor_company_name }} -({{ $val->id }})
                                                        </option>
                                                    @endforeach
                                                @else
                                                    <option value="">First Select Company</option>
                                                @endif
                                            </select>

                                        </div>

                                        <div class="col-md-7">

                                            <input type="text" placeholder="Vendor Title" id="vendor_title"
                                                class="form-control" disabled
                                                value="@if (isset($faEditData)) {{ $faEditData->vendor_company_name }} @endif">

                                        </div>
                                        <div class="col-sm-2">
                                            <h6 class="mb-0 font-weight-bold"> BILL CATEGORY</h6>
                                        </div>

                                        <div class="col-sm-4">
                                            <select class="form-select custom-select select2 form-select2 submitted"
                                                required id="bill_type_select" name="specify_type" onchange="setBillType()">
                                                <option value="">SELECT BILL CATEGORY</option>
                                                @foreach ($fa_category as $f)
                                                    <option value="{{ $f->id }}" 
                                                        data-billtype="{{ $f->bill_type }}"
                                                        @if (isset($faEditData) && $faEditData->specify_type == $f->id) selected @endif>
                                                        {{ $f->category_name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        
                                        <!-- Hidden input to store bill_type -->
                                        <input type="hidden" id="bill_type" name="bill_type" value="{{ isset($faEditData) ? $faEditData->bill_type : '' }}">
                                        
                                        {{-- <div class="col-sm-1">
                                            <h6 class="mb-0 font-weight-bold">Institute</h6>
                                        </div>

                                        <div class="col-sm-3">
                                            <select class="form-select custom-select select2 form-select2 submitted"
                                                id="instituteCode" name="institute_id"
                                                onchange="appendDepartemntOptions(this)">
                                                @if (isset($faEditData))
                                                    <option value="">--------- Select ---------</option>
                                                    @foreach ($institute as $inst)
                                                        <option value="{{ $inst->institute_code }}"
                                                            @if ($inst->institute_code === $faEditData->items[0]->institute_id) selected @endif>
                                                            {{ $inst->institute_name }}
                                                            -({{ $inst->institute_code }})
                                                        </option>
                                                    @endforeach
                                                @else
                                                    <option value="">First Select Company</option>
                                                @endif
                                            </select>
                                            <div class="d-none">
                                                <input type="text"
                                                    value="@if (isset($faEditData)) {{ $faEditData->items[0]->project_id }} @endif"
                                                    name="project_id">
                                            </div>
                                        </div>

                                        <div class="col-md-8">

                                            <input type="text" placeholder="Institute Title" id="inst_title"
                                                class="form-control" disabled
                                                value="@if (isset($faEditData)) {{ $faEditData->items[0]->institute_name }} @endif">

                                        </div> --}}

                                    </div>

                                    <div class="table-responsive table-height scrollit m-t-20">
                                        <div align="right" class="mb-2">
                                            <button id="add_new_row" type="button" class="btn btn-primary submitted">
                                                <i class="fa fa-plus"></i> Add Row
                                            </button>

                                            <button type="button" id="deleteSelected"
                                                class="btn btn-dribbble submitted"><svg xmlns="http://www.w3.org/2000/svg"
                                                    style="margin-right: 3px;" width="16" height="16"
                                                    fill="currentColor" class="bi bi-trash" viewBox="0 0 16 16">
                                                    <path
                                                        d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5Zm2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5Zm3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0V6Z" />
                                                    <path
                                                        d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1v1ZM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4H4.118ZM2.5 3h11V2h-11v1Z" />
                                                </svg>Delete
                                            </button>
                                        </div>
                                        <table id="example9"
                                            class=" display nowrap table table-hover table-responsive table-striped table-bordered"
                                            style="width:100%">
                                            <thead>
                                                <tr>
                                                    <th style="text-align:center;"> <input type="checkbox"
                                                            id="SelectAllRow">
                                                    </th>
                                                    <th>Institute</th>
                                                    <th>Department</th>
                                                    <th>Title Of Item</th>
                                                    {{-- <th>Unit Price Before SST</th> --}}
                                                    {{-- <th>SST Rate</th>
                                                    <th>W.H.T Rate</th> --}}
                                                    <th>Qty</th>
                                                    <th>Per Qty Price</th>
                                                    <th>Total Purchased Amount</th>
                                                    <th>Invoice No</th>
                                                    <th>Invoice Date</th>
                                                    <th>Dc No.</th>
                                                    <th>Delivery Date</th>
                                                    <th>Descriptions</th>

                                                </tr>
                                            </thead>

                                            <tbody id="financialAdviceTable">
                                                @if (isset($faEditData))
                                                    @php
                                                        $total_of_total_purchase_amount = 0;

                                                    @endphp
                                                    @foreach ($faEditData->items as $key => $item)
                                                        <tr data-id="{{ $item->id }}">
                                                            @php
                                                                $total_of_total_purchase_amount +=
                                                                    $item->total_purchase_amount;
                                                            @endphp

                                                            <input type="hidden"
                                                                name="items[{{ $key }}][fa_row_id]"
                                                                value="{{ $item->id }}">

                                                            <td style="text-align:center;padding: 18px;">
                                                                <input type="checkbox" class="deleteRowbyCheckbox">
                                                            </td>
                                                            <td align="center">
                                                                <select class="form-select custom-select select2 submitted"
                                                                    style="text-align:center;"
                                                                    name="items[{{ $key }}][institute_id]"
                                                                    onchange="appendDepartemntOptions(this)">
                                                                    <option value="">--------- Select ---------
                                                                    </option>
                                                                    @foreach ($institute as $inst)
                                                                        <option value="{{ $inst->institute_code }}"
                                                                            @if ($inst->institute_code === $item->institute_id) selected @endif>
                                                                            {{ $inst->institute_name }}
                                                                            -({{ $inst->institute_code }})
                                                                        </option>
                                                                    @endforeach
                                                                </select>
                                                                <div class="d-none">
                                                                    <input type="text" value="{{ $item->project_id }}"
                                                                        name="items[{{ $key }}][project_id]">
                                                                    <input type="text" value="{{ $item->faculty_id }}"
                                                                        name="items[{{ $key }}][faculty_id]">
                                                                </div>
                                                            </td>
                                                            <td align="center">
                                                                <select class="form-select custom-select select2 submitted"
                                                                    style="text-align:center;"
                                                                    name="items[{{ $key }}][department_id]">
                                                                    <option value="">--------- Select ---------
                                                                    </option>
                                                                    @foreach ($institute_department_list as $dept)
                                                                        <option value="{{ $dept->department_code }}"
                                                                            @if ($dept->department_code === $item->department_id) selected @endif>
                                                                            {{ $dept->department_name }}
                                                                            -({{ $dept->department_code }})
                                                                        </option>
                                                                    @endforeach
                                                                </select>
                                                            </td>

                                                            <td align="center">
                                                                <select
                                                                    class="form-select custom-select select2 itm_listing submitted"
                                                                    style="text-align:center;"
                                                                    name="items[{{ $key }}][item_code]"
                                                                    onchange="updateItemCodeMou(this)">
                                                                    <option value="">--------- Select ---------
                                                                    </option>
                                                                    @foreach ($itemsListing as $itm)
                                                                        <option value="{{ $itm->item_code }}"
                                                                            @if ($itm->item_code === $item->item_code) selected @endif>
                                                                            {{ $itm->item }} -({{ $itm->item_code }})
                                                                        </option>
                                                                    @endforeach
                                                                </select>
                                                                <div class="d-none">
                                                                    <input type="text"
                                                                        value="{{ $item->gl_acc_code }}"
                                                                        name="items[{{ $key }}][gl_acc_code]">
                                                                    <input type="text" value="{{ $item->item }}"
                                                                        name="items[{{ $key }}][item]">
                                                                    <input type="text"
                                                                        value="{{ $item->measurement_of_unit_code }}"
                                                                        name="items[{{ $key }}][mou]">
                                                                </div>
                                                            </td>
                                                            {{-- <td align="center">
                                                                <input type="number"
                                                                    class="expened-text submitted input2"
                                                                    value="{{ $item->unit_price_before_sst }}"
                                                                    min="0" style="min-width: 193px"
                                                                    name="items[{{ $key }}][unit_price_before_sst]"
                                                                    placeholder="Unit Price Before SST">
                                                            </td> --}}
                                                            {{-- <td align="center">
                                                                <input type="number"
                                                                    class="expened-text submitted input6" readonly
                                                                    value="{{ $item->sst_rate }}"
                                                                    style="min-width: 110px"
                                                                    name="items[{{ $key }}][sst_rate]"
                                                                    placeholder="SST Rate">
                                                            </td>
                                                            <td align="center">
                                                                <input type="number"
                                                                    name="items[{{ $key }}][wht_rate]" readonly
                                                                    value="{{ $item->wht_rate }}"
                                                                    style="min-width: 110px" placeholder="W.H.T Rate"
                                                                    class="expened-text input7 submitted">
                                                            </td> --}}
                                                            <td>
                                                                <input type="number"
                                                                    class="form-control submitted input4"
                                                                    value="{{ $item->qty }}" min="0"
                                                                    style="min-width: 90px"
                                                                    name="items[{{ $key }}][qty]"
                                                                    placeholder="Qty">
                                                            </td>
                                                            <td align="center">
                                                                <input type="number"
                                                                    class="expened-text submitted input3"
                                                                    value="{{ $item->qty_price }}" min="0"
                                                                    style="min-width: 235px"
                                                                    name="items[{{ $key }}][unit_price_including_taxes]"
                                                                    placeholder="Unit Price">
                                                            </td>
                                                            <td align="center">
                                                                <input type="number"
                                                                    class="expened-text submitted input5"
                                                                    value="{{ $item->total_purchase_amount }}" readonly
                                                                    min="0" style="min-width: 228px"
                                                                    name="items[{{ $key }}][total_purchased_amount]"
                                                                    placeholder="Total Purchased Amount">
                                                            </td>
                                                            <td align="center">
                                                                <input type="text" class="expened-text submitted"
                                                                    style="min-width: 228px"
                                                                    value="{{ $item->invoice_no }}"
                                                                    name="items[{{ $key }}][invoice_no]"
                                                                    placeholder="Invoice No.">
                                                            </td>
                                                            <td align="center">
                                                                <input type="date" class="form-control submitted"
                                                                    style="min-width: 200px"
                                                                    value="{{ $item->invoice_date }}"
                                                                    name="items[{{ $key }}][invoice_date]">
                                                            </td>
                                                            <td align="center">
                                                                <input type="text" class="expened-text submitted"
                                                                    style="min-width: 228px" value="{{ $item->dc_no }}"
                                                                    name="items[{{ $key }}][dc_no]"
                                                                    placeholder="Dc No.">
                                                            </td>
                                                            <td align="center">
                                                                <input type="date" class="form-control submitted"
                                                                    style="min-width: 200px"
                                                                    value="{{ $item->delivery_date }}"
                                                                    name="items[{{ $key }}][delivery_date]">
                                                            </td>
                                                            <td align="center">
                                                                <input type="text" value="{{ $item->description }}"
                                                                    name="items[{{ $key }}][description]"
                                                                    placeholder="Description"
                                                                    class="expened-text submitted">
                                                            </td>

                                                        </tr>
                                                    @endforeach
                                                @endif
                                            </tbody>

                                            <tfoot style="color: white; background: #333f4f;line-height: 5px;">
                                                @if (isset($faEditData))
                                                    <tr>
                                                        <th colspan="6">Total</th>
                                                        <th id="totalInput1">{{ $total_of_total_purchase_amount }}</th>
                                                        <th></th>
                                                        <th></th>
                                                        <th></th>
                                                        <th></th>
                                                        <th></th>
                                                    </tr>
                                                @else
                                                    <tr>
                                                        <th colspan="6">Total</th>
                                                        <th id="totalInput1"></th>
                                                        <th></th>
                                                        <th></th>
                                                        <th></th>
                                                        <th></th>
                                                        <th></th>
                                                    </tr>
                                                @endif
                                            </tfoot>
                                        </table>
                                        @if (isset($faEditData))
                                            <div class="d-none">
                                                <input type="text" value="{{ $total_of_total_purchase_amount }}"
                                                    name="total_of_total_purchase_amount" id="totalInput11">
                                            </div>
                                        @else
                                            <div class="d-none">
                                                <input type="text" name="total_of_total_purchase_amount"
                                                    id="totalInput11">
                                            </div>
                                        @endif
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            {{-- @if (!isset($faEditData)) --}}
            <div class="card show_table" style="display: none">

                <div class="card-body">
                    <h4 class="card-title"></h4>
                    <h6 class="card-subtitle"></h6>
                    <div class="table-responsive  scrollitm-t-40">
                        <table id="table1"
                            class="display nowrap text-center table table-hover table-striped table-bordered"
                            cellspacing="0" width="100%">

                            <thead>
                                <tr>
                                    <th>S.No.</th>
                                    <th>FA No.</th>
                                    <th>Posting Date</th>
                                    <th>Company</th>
                                    <th>Title Of Vendor</th>
                                    <th>Type</th>
                                        @php
        $userRights = User::userhaspermission(10586);
    @endphp
        @if ($userRights == true)
                                    <th>Action</th>
                                     @endif
                                </tr>
                            </thead>

                            <tbody>

                                @php
                                    $count = 1;
                                @endphp

                                @foreach ($financialAdvice as $key => $item)
                                    <tr>
                                        <td>
                                            <a target="_blank" href="/pdf/financialadvice/{{ $item->fa_no }}">
                                                <i style="color: #3a825f;" class="fas fa-print mr-4"></i>
                                            </a>{{ $count }}
                                        </td>
                                        <td>{{ $item->fa_no }}</td>
                                        <td>{{ $item->posting_date }}</td>
                                        <td>{{ $item->company_code }}</td>
                                        <td>{{ $item->vendor_company_name }} - {{ $item->vendor_id }}
                                        </td>
                                        <td>{{ $item->type === 'manual' ? 'Manual' : 'Auto' }}</td>
                                        @if ($userRights == true)
                                       <td>
                                            @if ($item->type === 'manual')
                                                <a href="{{ url('/editmanualfinancialadvice/' . $item->fa_no) }}"
                                                    target="_blank" class="btn btn-primary">Edit</a>
                                            @endif
                                        </td>
                                             @endif
                                        @php
                                            $count++;
                                        @endphp
                                    </tr>
                                @endforeach

                            </tbody>

                            <tfoot style=" color: white; background: #333F4F;">
                                <tr>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                         @if ($userRights == true)
                                    <th></th>   
                                       @endif
                                </tr>
                            </tfoot>

                        </table>
                    </div>
                </div>
            </div>

            <div class="col-lg-2 doc form-width" style="padding-right: 0;">

                <div class="p-3" style="background: #333f4f;color: white;">
                    <h4 class="text-center title font-weight-bold">Vendor's Contact & Bank Info:</h4>
                </div>
                <div class="card overflow-auto" style="margin-bottom: 0;max-height: 100%;">
                    <h5 class="text-left title font-weight-bold" style="padding-left: 3px;font-size: 16px;">
                        Contact
                        Information:</h5>
                    <div class="card-body contact-info" style="padding: 4px 5px 4px 12px;">
                    </div>
                </div>
                <div class="p-3" style="background: #333f4f;color: white;">
                    <h4 class="text-center title font-weight-bold">Bank Details:</h4>
                </div>
                <div class="card overflow-auto" style="max-height: 100%;">
                    <div class="card-body bank-details" style="padding: 13px 5px 4px 12px;">
                    </div>
                </div>

                <div class="p-3" style="background: #333f4f;color: white;margin-bottom: 2px;">
                    <h4 class="text-center title font-weight-bold">
                        {{ isset($faEditData) ? 'Attached Documents:' : 'Documents Attachment:' }}</h4>

                </div>

                <div class="card" style="margin-bottom: 0;max-height: 100%;">

                    <!-- Invoice -->
                    <div class="card auto-adjust" style="margin-bottom: 0;">
                        <div class="p-1" style="background: #333f4f; color: white;">
                            <h5 class="text-center title font-weight-bold" style="margin: 0px">Invoice
                            </h5>
                        </div>
                        <div class="overflow-auto">
                            <div class="card-body" style="padding-bottom: 12px;">
                                <ul id="InvoiceFileList" class="list-unstyled"></ul>
                                <div class="row" style="display: inline-block;">
                                    <span id="addInvoiceFileBtn" type="button" class="badge badge-primary submitted"><i
                                            class="fa fa-plus-circle" style="margin-right: 3px;"></i>Add
                                        File</span>
                                    <span id="removeInvoiceFilesBtn" type="button"
                                        class="badge badge-danger submitted">Remove</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Delivery Challan -->
                    <div class="card auto-adjust" style="margin-bottom: 0;">
                        <div class="p-1" style="background: #333f4f; color: white;">
                            <h5 class="text-center title font-weight-bold" style="margin: 0px">
                                Delivery Challan</h5>
                        </div>
                        <div class="overflow-auto">
                            <div class="card-body" style="padding-bottom: 12px;">
                                <ul id="dcFileList" class="list-unstyled"></ul>
                                <div class="row" style="display: inline-block;">
                                    <span id="addDc" type="button" class="badge badge-primary submitted"><i
                                            class="fa fa-plus-circle" style="margin-right: 3px;"></i>Add
                                        File</span>
                                    <span id="removeDcFilesBtn" type="button"
                                        class="badge badge-danger submitted">Remove</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card auto-adjust" style="margin-bottom: 0;">
                        <div class="p-1" style="background: #333f4f; color: white;">
                            <h5 class="text-center title font-weight-bold" style="margin: 0px">
                                Other Documents</h5>
                        </div>
                        <div class="overflow-auto">
                            <div class="card-body" style="padding-bottom: 12px;">
                                <ul id="othrDocList" class="list-unstyled"></ul>
                                <div class="row" style="display: inline-block;">
                                    <span id="addothrdoc" type="button" class="badge badge-primary submitted">
                                        <i class="fa fa-plus-circle" style="margin-right: 3px;"></i>Add File
                                    </span>
                                    <span id="removeothrFilesBtn" type="button"
                                        class="badge badge-danger submitted">Remove</span>
                                </div>
                            </div>
                        </div>
                    </div>


                </div>
            </div>
        </div>
        <div class="d-none" id="deletedFiles"></div>
    </form>

    <div id="loader" style="display:none;">
        <div class="spinner-border" role="status">
            <span class="sr-only">Loading...</span>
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

    <script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- Include select2 CSS and JS files -->
    {{-- <link href="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/js/select2.min.js"></script> --}}
    <!-- start - This is for export functionality only -->
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.flash.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.print.min.js"></script>
    <script src="https://cdn.datatables.net/searchbuilder/1.6.0/js/dataTables.searchBuilder.min.js"></script>
    <script src="https://cdn.datatables.net/datetime/1.5.1/js/dataTables.dateTime.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.colVis.min.js"></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.min.js"></script>

        
    @if (isset($faEditData))
        <script>
            $(document).ready(function() {
                var vendorId = "{{ $faEditData->vendor_id }}";
                fetchVendorInformation(vendorId);
            });
        </script>
    @endif
    <script>

function setBillType() {
    var selectedOption = document.getElementById('bill_type_select').selectedOptions[0];
    var billType = selectedOption.getAttribute('data-billtype');
    document.getElementById('bill_type').value = billType;
}

@if (isset($faEditData))
    document.addEventListener('DOMContentLoaded', function() {
        setBillType();
    });
@endif
        $('#create_form').click(function() {
            window.location.href = "{{ route('manual-fa') }}";
        });

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        @if (isset($faEditData))
            var rowkey = @json($key);
            var faEditData = @json($faEditData);
        @endif
        var vendors = @json($vendor);
        var institutes = @json($institute);
        var items_code = @json($itemsListing);
        var inst_dept = @json($institute_department_list);
        var wtr_tax_rate = @json($tax_rate_wtr);
        var expense_tax_rate = @json($tax_rate_expense);
        var active_wtr = @json($activeWTRTaxpayerlist);
        var active_srb = @json($activeSRBTaxpayerlist);
        @if (!isset($loiEditData))
            jQuery('button#view').click(function() {
                jQuery('.financial_advice').hide();
                jQuery('.doc').hide();
                jQuery('.form-width').remove('col-lg-2');
                jQuery('.form-wid').addClass('col-lg-12');
                jQuery('.show_table').show()
                jQuery('#form').show().removeClass('d-none');
                jQuery('#create_form').hide()
                jQuery(this).hide();
                jQuery('#save').hide();
                jQuery('#print').hide();
            });

            jQuery('button#form').click(function() {
                jQuery('.financial_advice').show();
                jQuery('.doc').show();
                jQuery('#save').show();
                jQuery('#view').show().removeClass('d-none');
                jQuery('#print').show();
                jQuery('.form-width').addClass('col-lg-2');
                jQuery('.form-wid').removeClass('col-lg-12');
                jQuery('.show_table').hide()
                jQuery('#create_form').show()
                jQuery('button#form').hide();
                jQuery('button#view').show();
            });
            document.addEventListener('DOMContentLoaded', function() {
                var today = new Date().toISOString().split('T')[0];
                document.getElementById('datePicker').value = today;
            });
        @endif


        function checkFileName(fileInput, prefix) {
            var fileName = fileInput.val().split('\\').pop();
            return fileName.toLowerCase().startsWith(prefix.toLowerCase());
        }

        function removeFileItem(fileItem) {
            var removedFileName = fileItem.find('.fileName').text();
            fileItem.remove();
            // Mark the file for deletion
            $('#deletedFiles').append(`<input type="hidden" name="deletedFiles[]" value="${removedFileName}">`);
        }

        function showAlert(message) {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: message
            });
        }

        function setupAddFileButton(addBtnId, fileListId, fileClass, prefix, documentName) {
            $('#' + addBtnId).on('click', function() {
                var fileInput = $(
                    '<input type="file" name="files[]" accept=".pdf" class="form-control-file submitted mb-2 fileInput ' +
                    fileClass + '">');
                var fileListItem = $(
                    '<li style="padding-bottom: 8px;display: inline-flex;" class="fileItem"></li>'
                );
                var checkbox = $('<input type="checkbox" class="fileCheckbox">');

                fileListItem.append(fileInput);
                fileListItem.append(checkbox);

                $('#' + fileListId).append(fileListItem);
            });

            $('#' + fileListId).on('change', '.fileInput', function() {
                var fileInput = $(this);
                var fileName = fileInput.val().split('\\').pop();
                var isValid = false;

                if (fileInput.hasClass(fileClass)) {
                    isValid = checkFileName(fileInput, prefix);
                }

                if (isValid) {
                    $(this).parent().append('<span class="fileName" style="font-weight: 500;">' +
                        fileName + '</span>');
                    $(this).hide();
                    // $(this).siblings('.resources/views/accounts/finance/petty_cash/Approvalofpcv.blade.php').show();
                } else {
                    $(this).parent().find('.fileName').remove(); // Remove previous error message
                    showAlert('Please select a file starting with "' + documentName + '".');
                    $(this).val('');
                }
            });
        }

        function setupRemoveFileButton(removeBtnId, fileListId) {
            $('#' + removeBtnId).on('click', function() {
                $('#' + fileListId).find('.fileItem').each(function() {
                    var checkbox = $(this).find('.fileCheckbox');
                    if (checkbox.prop('checked')) {
                        removeFileItem($(this));
                    }
                });
            });
        }
        // Setup Add File Button for Other Documents
        function setupAddOtherDocumentsButton(addBtnId, fileListId, fileClass) {
            $('#' + addBtnId).on('click', function() {
                var fileInput = $(`
            <input type="file" name="files[]" accept=".pdf" class="form-control-file submitted mb-2 fileInput ${fileClass}">
        `);
                var fileListItem = $(
                    '<li style="padding-bottom: 8px; display: inline-flex;" class="fileItem"></li>');
                var checkbox = $('<input type="checkbox" class="fileCheckbox">');

                fileListItem.append(fileInput);
                fileListItem.append(checkbox);
                $('#' + fileListId).append(fileListItem);
            });

            $('#' + fileListId).on('change', '.fileInput', function() {
                var fileInput = $(this);
                var fileName = fileInput.val().split('\\').pop();

                $(this).parent().append('<span class="fileName" style="font-weight: 500;">' + fileName + '</span>');
                $(this).hide();
            });
        }

        // Call the setup for Other Documents
        setupAddOtherDocumentsButton('addothrdoc', 'othrDocList', 'OtherDocFile');

        // Setup Remove File Buttons

        setupRemoveFileButton('removeDcFilesBtn', 'dcFileList');
        setupRemoveFileButton('removeInvoiceFilesBtn', 'InvoiceFileList');
        setupRemoveFileButton('removeothrFilesBtn', 'othrDocList');

        // Setup Add File Buttons with SweetAlert2 alerts for each document section
        setupAddFileButton('addDc', 'dcFileList', 'DcFile',
            'delivery_challan', 'delivery_challan');
        setupAddFileButton('addInvoiceFileBtn', 'InvoiceFileList', 'InvoiceFile',
            'invoice', 'invoice');


        function disableSelectOptions(selector) {
            $(selector).empty().append(`<option value="" selected>No data found</option>`);
        }

        function fetchVendorInformation(selectedVendor) {
            if (!selectedVendor.trim()) {
                $('.contact-info').empty();
                $('.bank-details').empty();
                return;
            }

            $.ajax({
                type: 'GET',
                url: '/get-vendor-info',
                data: {
                    vendor_name: selectedVendor
                },
                success: function(response) {
                    var contactInfoHtml = '';
                    var bankDetailsHtml = '';

                    if (response.ntn_number ||
                        response.sst_number ||
                        response.gst_number ||
                        response.owner_cnic_number ||
                        response.mobile_number ||
                        response.office_phone_number ||
                        response.email_address) {
                        contactInfoHtml +=
                            '<p class="p-info">NTN No: <span style="font-weight: 400;font-size: 13px;">' +
                            response.ntn_number + '</span></p>' +
                            '<p class="p-info">SST No: <span style="font-weight: 400;font-size: 13px;">' +
                            response.sst_number + '</span></p>' +
                            '<p class="p-info">GST No: <span style="font-weight: 400;font-size: 13px;">' +
                            response.gst_number + '</span></p>' +
                            '<p class="p-info">CNIC No: <span style="font-weight: 400;font-size: 13px;">' +
                            response.owner_cnic_number + '</span></p>' +
                            '<p class="p-info">Mobile No: <span style="font-weight: 400;font-size: 13px;">' +
                            response.mobile_number + '</span></p>' +
                            '<p class="p-info">PTCL No: <span style="font-weight: 400;font-size: 13px;">' +
                            response.office_phone_number + '</span></p>' +
                            '<p class="p-info">Email Address: <span style="font-weight: 400;font-size: 13px;">' +
                            response.email_address + '</span></p>';
                    } else {
                        contactInfoHtml =
                            '<p class="p-info">Contact information not available.</p>';
                    }

                    if (response.bank_title || response.iban_number || response.bank_acc_number) {
                        bankDetailsHtml +=
                            '<p class="p-info">Bank Title: <span style="font-weight: 400;font-size: 13px;">' +
                            response.bank_title + '</span></p>' +
                            '<p class="p-info">Bank Account No: <span style="font-weight: 400;font-size: 13px;">' +
                            response.bank_acc_number + '</span></p>' +
                            '<p class="p-info">IBAN No: <span style="font-weight: 400;font-size: 13px;">' +
                            response.iban_number + '</span></p>';
                    } else {
                        bankDetailsHtml =
                            '<p class="p-info">Bank details not available.</p>';
                    }

                    $('.contact-info').html(contactInfoHtml);
                    $('.bank-details').html(bankDetailsHtml);
                },
                error: function(xhr, status, error) {
                    console.error(error);
                }
            });
        }



        function appendOptions(selected) {
            var selectedValue = selected.value;
            //for company
            var selectedValueComp = $(selected).val();
            var selectedCompanyName = $(selected).find(":selected").data('company-name');
            $('.titlecomp').text(selectedCompanyName);
            ///////////////////////////////////////////////////////////////////////////////
            if (selectedValue) {
                var filteredvendors = vendors.filter(function(vendor) {
                    return vendor.assign_company === selectedValue;
                });

                var filteredinst = institutes.filter(function(institute) {
                    return institute.company_code === selectedValue;
                });


                if (Array.isArray(items_code)) {
                    var filtereditem = items_code.filter(function(item) {
                        return item.assign_company === selectedValue;
                    });

                    if (Array.isArray(filtereditem) && filtereditem.length > 0) {
                        var selectItem = $(`[name^="items"][name$="[item_code]"]`);

                        selectItem.empty().append(`<option value="">--------- Select ---------</option>`);

                        $.each(filtereditem, function(index, item) {
                            selectItem.append(
                                `<option value="${item.item_code}" >${item.item} -(${item.item_code})</option>`
                            );
                        });
                    } else {
                        disableSelectOptions(`[name^="items"][name$="[item_code]"]`);
                    }
                } else {
                    console.error('items is not an array:', items);
                }

                if (filteredvendors.length > 0) {
                    var selectElement = $(`[name="vendor_id"]`);

                    selectElement.empty().append(`<option value="">--------- Select ---------</option>`);

                    $.each(filteredvendors, function(index, vendor) {
                        selectElement.append(
                            `<option value="${vendor.id}" data-vendor-name="${vendor.vendor_company_name}" >${vendor.vendor_company_name} -(${vendor.id})</option>`
                        );
                    });
                } else {
                    disableSelectOptions(`[name="vendor_id"]`);
                }

                if (filtereditem.length > 0) {
                    var selectItem = $(`[name^="items"][name$="[item_code]"]`);

                    selectItem.empty().append(`<option value="">--------- Select ---------</option>`);

                    $.each(filtereditem, function(index, item) {
                        selectItem.append(
                            `<option value="${item.item_code}" >${item.item} -(${item.item_code})</option>`
                        );
                    });
                } else {
                    disableSelectOptions(`[name^="items"][name$="[item_code]"]`);
                }

                if (filteredinst.length > 0) {
                    var selectInst = $(`[name^="items"][name$="[institute_id]"]`);

                    selectInst.empty().append(`<option value="">--------- Select ---------</option>`);

                    $.each(filteredinst, function(index, institute) {
                        selectInst.append(
                            `<option value="${institute.institute_code}" >${institute.institute_name} -(${institute.institute_code})</option>`
                        );
                    });

                } else {
                    disableSelectOptions(`[name^="items"][name$="[institute_id]"]`);
                    disableSelectOptions(`[name^="items"][name$="[department_id]"]`);
                    $(`[name^="items"][name$="[project_id]"]`).val('');

                }

                $(`[name^="items"][name$="[department_id]"]`).empty().append(
                    `<option value="">First Select Institute</option>`);
            } else {
                disableSelectOptions(`[name="vendor_id"]`);
                disableSelectOptions(`[name^="items"][name$="[institute_id]"]`);
                disableSelectOptions(`[name^="items"][name$="[item_code]"]`);
                disableSelectOptions(`[name^="items"][name$="[department_id]"]`);
                $(`[name^="items"][name$="[project_id]"]`).val('');
            }
        }

        function updateProjectValue(selected) {
            if (!selected || !selected.name) {
                console.error("Invalid element or missing name attribute in 'selected' parameter.");
                return;
            }

            const rowIndexMatch = selected.name.match(/\d+/);
            if (!rowIndexMatch) {
                console.error("Row index not found in the name attribute.");
                return;
            }
            const rowIndex = rowIndexMatch[0];
            const selectedValue = selected.value;
            const selectInt = $(`[name="items[${rowIndex}][project_id]"]`);
            const selectFac = $(`[name="items[${rowIndex}][faculty_id]"]`);

            selectInt.val('');
            selectFac.val('');

            if (selectedValue) {
                const filteredInstitute = institutes.find(item => item.institute_code === selectedValue);
                // console.log(filteredInstitute,'kk')
                if (filteredInstitute) {
                    selectInt.val(filteredInstitute.project_code);
                    selectFac.val(filteredInstitute.faculty_code);
                } else {
                    selectInt.val('');
                    selectFac.val('');
                }
            } else {
                selectInt.val('');
                selectFac.val('');
            }
        }




        //to stop inspect element

        // let inspectEnabled = false;
        // document.addEventListener('keydown', function(e) {
        //     if (e.ctrlKey && e.shiftKey && e.key === 'I') {
        //         inspectEnabled = !inspectEnabled;
        //         document.body.classList.toggle('locked', !inspectEnabled);

        //         if (inspectEnabled) {
        //             alert('Enabled.');
        //         } else {
        //             alert('Disabled.');
        //         }
        //         e.preventDefault();
        //     }
        // });
        // document.addEventListener('contextmenu', function(e) {
        //     if (!inspectEnabled) {
        //         e.preventDefault();
        //     }
        // });
        // document.addEventListener('keydown', function(e) {
        //     if (!inspectEnabled && (e.key === 'F12' || (e.ctrlKey && (e.key === 'U' || e.key === 'S')))) {
        //         e.preventDefault();
        //     }
        // });

        //////////////////////////////////////////////////////////////////////////////////////////////////////////

        function updateItemCodeMou(selected) {
            var selectedValue = selected.value;
            var rowIndex = selected.name.match(/\d+/)[0];

            const selectedItem = $(`[name="items[${rowIndex}][item_code]"]`).val();
            // const selectedVendor = $(`[name="vendor_id"]`).val();

            // if (!selectedVendor) {
            //     return showSwalError('Vendor Required', 'Please select a vendor before proceeding.');
            // }

            if (selectedItem) {
                if (!Array.isArray(items_code)) {
                    return consoleError('items_code is not an array:', items_code);
                }

                var filteredItem = items_code.find(item => item.item_code === selectedValue);
                resetItemFields(rowIndex);

                if (filteredItem) {
                    setItemFields(rowIndex, filteredItem);

                    // const subGlAccCode = filteredItem.sub_gl_acc_code;

                    // if (!Array.isArray(expense_tax_rate)) {
                    //     return showSwalError('Expense Rate Required', 'Expense rates not found!');
                    // }

                    // var filteredExpTaxRates = expense_tax_rate.filter(tax => tax.tr_detail_sub_gl_acc_code ===
                    //     subGlAccCode);
                    // console.log(filteredExpTaxRates);
                    // if (filteredExpTaxRates.length === 0) {
                    //     return showSwalError('Filter Not Working', 'Error in Filteration Expense Rate!');
                    // }

                    // var headOfTaxSection = filteredExpTaxRates[0].tr_detail_head_of_tax_section;
                    // console.log(headOfTaxSection);

                    // if (!headOfTaxSection) {
                    //     return showSwalError('Head Of Tax Section Required', 'Head of tax section not found!');
                    // }

                    // var filteredWtrTaxRates = filterTaxRatesByHeadOfTaxSection(headOfTaxSection);

                    // var filteredVendorData = vendors.filter(vendor => vendor.id === selectedVendor);
                    // if (filteredVendorData.length === 0) {
                    //     return showSwalError('Vendor Data Required', 'Vendor data not found against selected vendor!');
                    // }

                    // const {
                    //     vendor_type_code: vendorTypeCode,
                    //     ntn_number: ntnNo,
                    //     owner_cnic_number: cnicNo,
                    //     id: vendorId
                    // } = filteredVendorData[0];

                    // if (!vendorTypeCode) {
                    //     return showSwalError('Vendor Type Code Required',
                    //         'Vendor type code not found against selected vendor!');
                    // }

                    // const filteredTaxRate = filterTaxRateByVendorType(filteredWtrTaxRates, vendorTypeCode);
                    // console.log(filteredTaxRate);

                    // if (ntnNo || cnicNo) {
                    //     handleTaxFilerStatus(vendorId, ntnNo, cnicNo, filteredTaxRate, rowIndex);
                    // } else {
                    //     return showSwalError('NTN or CNIC No. Required',
                    //         'NTN or Cnic no not found against selected vendor!');

                    // }
                } else {
                    return showSwalError('Item Required', 'Item not found!');

                }
            } else {
                resetItemFields(rowIndex);
            }
        }

        function showSwalError(title, text) {
            Swal.fire({
                icon: 'error',
                title: title,
                text: text,
                confirmButtonText: 'OK'
            });
        }

        function consoleError(message, data = '') {
            console.error(message, data);
        }

        function resetItemFields(rowIndex) {
            $(`[name="items[${rowIndex}][sub_gl_acc]"]`).val('');
            $(`[name="items[${rowIndex}][item]"]`).val('');
            $(`[name="items[${rowIndex}][gl_acc_code]"]`).val('');
            $(`[name="items[${rowIndex}][mou]"]`).val('');
            $(`[name="items[${rowIndex}][sst_rate]"]`).val(0);
            $(`[name="items[${rowIndex}][wht_rate]"]`).val(0);
        }

        function setItemFields(rowIndex, filteredItem) {
            console.log(filteredItem);
            var subGl = filteredItem.sub_gl_acc + ' -(' + filteredItem.sub_gl_acc_code + ')';
            $(`[name="items[${rowIndex}][sub_gl_acc]"]`).val(subGl);
            $(`[name="items[${rowIndex}][item]"]`).val(filteredItem.item);
            $(`[name="items[${rowIndex}][gl_acc_code]"]`).val(filteredItem.gl_acc);
            $(`[name="items[${rowIndex}][mou]"]`).val(filteredItem.measurement_of_unit_code);
        }

        // function filterTaxRatesByHeadOfTaxSection(headOfTaxSection) {
        //     return wtr_tax_rate.filter(tax => tax.tr_detail_head_of_tax_section === headOfTaxSection);
        // }

        // function filterTaxRateByVendorType(filteredWtrTaxRates, vendorTypeCode) {
        //     return filteredWtrTaxRates.filter(tax => tax.tr_detail_vendor_type_code === vendorTypeCode);
        // }

        // function handleTaxFilerStatus(vendorId, ntnNo, cnicNo, filteredTaxRate, rowIndex) {
        //     var filteredWtr = active_wtr.filter(awtr => (awtr.wtr_ntn === ntnNo || awtr.wtr_ntn === cnicNo) && awtr
        //         .wtr_srno === vendorId);
        //     var filteredSrb = active_srb.filter(asrb => (asrb.srb_ntn === ntnNo || asrb.srb_cnic === cnicNo) && asrb
        //         .srb_srno === vendorId);

        //     var vendorWtrFilerStatus = filteredWtr.length > 0 ? 'TF' : 'TNF';
        //     var vendorSrbFilerStatus = filteredSrb.length > 0 ? 'TF' : 'TNF';

        //     var combinedArrayOfFTaxRates = [];
        //     var combinedArrayOfNFTaxRates = [];

        //     if ((filteredWtr.length > 0 && vendorWtrFilerStatus === 'TF') || (filteredSrb.length > 0 &&
        //             vendorSrbFilerStatus === 'TF')) {
        //         combinedArrayOfFTaxRates = filterFilerTaxRates(filteredTaxRate, vendorWtrFilerStatus, vendorSrbFilerStatus);
        //     } else if ((filteredWtr.length === 0 && vendorWtrFilerStatus === 'TNF') || (filteredSrb.length === 0 &&
        //             vendorSrbFilerStatus === 'TNF')) {
        //         combinedArrayOfNFTaxRates = filterNonFilerTaxRates(filteredTaxRate, vendorWtrFilerStatus,
        //             vendorSrbFilerStatus);
        //     } else {
        //         return showSwalError('Some Thing Went Wrong', 'Error occurred in WTR or SRB filer non-filer!');
        //     }

        //     applyTaxRates([...combinedArrayOfFTaxRates, ...combinedArrayOfNFTaxRates], rowIndex);
        // }

        // function filterFilerTaxRates(filteredTaxRate, vendorWtrFilerStatus, vendorSrbFilerStatus) {

        //     var filteredFilerWtrTaxRate = filteredTaxRate.filter(tax => tax.tr_detail_tax_payer_status_code ===
        //         vendorWtrFilerStatus && tax.tax_rate_type_of_taxation_code === 'IT01');
        //     console.log(filteredFilerWtrTaxRate, 'filer filter wtr');
        //     var filteredFilerSrbTaxRate = filteredTaxRate.filter(tax => tax.tr_detail_tax_payer_status_code ===
        //         vendorSrbFilerStatus && tax.tax_rate_type_of_taxation_code === 'SST');
        //     console.log(filteredFilerWtrTaxRate, 'filer filter srb');

        //     return [...filteredFilerWtrTaxRate, ...filteredFilerSrbTaxRate];
        // }

        // function filterNonFilerTaxRates(filteredTaxRate, vendorWtrFilerStatus, vendorSrbFilerStatus) {

        //     var filteredN_FilerWtrTaxRate = filteredTaxRate.filter(tax => tax.tr_detail_tax_payer_status_code ===
        //         vendorWtrFilerStatus && tax.tax_rate_type_of_taxation_code === 'IT01');
        //     var filteredN_FilerSrbTaxRate = filteredTaxRate.filter(tax => tax.tr_detail_tax_payer_status_code ===
        //         vendorSrbFilerStatus && tax.tax_rate_type_of_taxation_code === 'SST');
        //     return [...filteredN_FilerWtrTaxRate, ...filteredN_FilerSrbTaxRate];
        // }

        // function applyTaxRates(combinedArray, rowIndex) {
        //     combinedArray.forEach(filer_rate => {
        //         if (filer_rate.tax_rate_type_of_taxation_code === 'IT01') {
        //             $(`[name="items[${rowIndex}][wht_rate]"]`).val(filer_rate.tr_detail_tax_rate);
        //         } else if (filer_rate.tax_rate_type_of_taxation_code === 'SST') {
        //             $(`[name="items[${rowIndex}][sst_rate]"]`).val(filer_rate.tr_detail_tax_rate);
        //         } else {
        //             return Swal.fire({
        //                 icon: 'error',
        //                 title: 'Error To Show Tax Rate',
        //                 text: `Taxation type '${filer_rate.tax_rate_type_of_taxation_code}' is neither WITHHOLDING INCOME TAX nor SINDH SALES TAX.`,
        //                 confirmButtonText: 'OK'
        //             });

        //         }
        //     });
        // }

        function appendDepartemntOptions(selected) {
            var selectedValue = selected.value;
            var rowIndex = selected.name.match(/\d+/)[0];

            const selectedInstitute = $(`[name="items[${rowIndex}][institute_id]"]`).val();

            // const selectedInstitute = $(`[name="institute_id"]`).val();
            if (selectedInstitute.length > 0) {
                const filteredDepartment = inst_dept.filter(department => department.institute_code ===
                    selectedInstitute);


                const selectElement = $(`[name="items[${rowIndex}][department_id]"]`);

                selectElement.empty().append('<option value="">--------- Select ---------</option>');

                if (filteredDepartment.length > 0) {
                    filteredDepartment.forEach(department => {
                        selectElement.append(
                            `<option value="${department.department_code}">${department.department_name} -(${department.department_code})</option>`
                        );
                    });
                } else {
                    disableSelectOptions(`[name="items[${rowIndex}][department_id]"]`);
                }
            } else {
                disableSelectOptions(`[name="items[${rowIndex}][department_id]"]`);
            }
            updateProjectValue(selected);
        }

        @if (isset($faEditData))
            var rowIndex = rowkey + 1;
        @else
            var rowIndex = 0;
            addNewRow();
        @endif


        async function addNewRow() {
            try {
                var selectedCompanyCode = $('[name="company_code"]').val();
                var filteredInst = institutes.filter(inst => inst.company_code === selectedCompanyCode);
                var filteredItem = items_code.filter(itm => itm.assign_company === selectedCompanyCode);



                var newRow = `
        <tr>
            <td style="text-align:center;padding: 18px;">
                <input type="checkbox" class="deleteRowbyCheckbox">
            </td>
             <td align="center">
                <select class="form-select custom-select select2 submitted" style="text-align:center;" name="items[${rowIndex}][institute_id]" onchange="appendDepartemntOptions(this)">
                    <option value="">--------- Select ---------</option>
                    ${filteredInst.map(i => `<option value="${i.institute_code}">${i.institute_name} -(${i.institute_code})</option>`).join('')}

                </select>
                 <div class="d-none">
                    <input type="text" name="items[${rowIndex}][project_id]">
                    <input type="text" name="items[${rowIndex}][faculty_id]">
                </div> 
            </td>
            <td align="center">
                <select class="form-select custom-select select2 submitted" style="text-align:center;" name="items[${rowIndex}][department_id]">
                    <option value="">--------- Select ---------</option>
                </select>
            </td>
            <td align="center">
                <select class="form-select custom-select select2 itm_listing submitted" style="text-align:center;" name="items[${rowIndex}][item_code]" onchange="updateItemCodeMou(this)">
                    <option value="">--------- Select ---------</option>
                    ${filteredItem.map(itm => `<option value="${itm.item_code}">${itm.item} -(${itm.item_code})</option>`).join('')}
                </select>
                <div class="d-none">
                    <input type="text" name="items[${rowIndex}][gl_acc_code]">
                    <input type="text" name="items[${rowIndex}][item]">
                    <input type="text" name="items[${rowIndex}][mou]">
                </div> 
            </td>
            <td>
                <input type="number" class="form-control submitted input4" value="0" min="0" style="min-width: 90px" name="items[${rowIndex}][qty]" placeholder="Qty">
            </td>
            <td align="center">
                <input type="number" class="expened-text submitted input3" value="0" min="0" style="min-width: 235px" name="items[${rowIndex}][unit_price_including_taxes]" placeholder="Unit Price">
            </td>
            <td align="center">
                <input type="number" class="expened-text submitted input5" value="0" readonly min="0" style="min-width: 228px" name="items[${rowIndex}][total_purchased_amount]" placeholder="Total Purchased Amount">
            </td>
            <td align="center">
                <input type="text" class="expened-text submitted" style="min-width: 228px" name="items[${rowIndex}][invoice_no]" placeholder="Invoice No.">
            </td>
            <td align="center">
                <input type="date" class="form-control submitted" style="min-width: 200px" name="items[${rowIndex}][invoice_date]">
            </td>
            <td align="center">
                <input type="text" class="expened-text submitted" style="min-width: 228px" name="items[${rowIndex}][dc_no]" placeholder="Dc No.">
            </td>
            <td align="center">
                <input type="date" class="form-control submitted" style="min-width: 200px" name="items[${rowIndex}][delivery_date]">
            </td>
            <td align="center">
                <input type="text" name="items[${rowIndex}][description]" placeholder="Description" class="expened-text submitted">
            </td>
        </tr>
        `;
                // <td align="center">
                //         <input type="number" class="expened-text submitted input2" value="0" min="0" style="min-width: 193px" name="items[${rowIndex}][unit_price_before_sst]" placeholder="Unit Price Before SST">
                //     </td>
                // <td align="center">
                //         <input type="number" class="expened-text submitted input6" readonly value="0" style="min-width: 110px" name="items[${rowIndex}][sst_rate]" placeholder="SST Rate">
                //     </td>
                //     <td align="center">
                //         <input type="number" name="items[${rowIndex}][wht_rate]" readonly value="0" style="min-width: 110px" placeholder="W.H.T Rate" class="expened-text input7 submitted">
                //     </td>
                rowIndex++;

                $('#example9 tbody').append(newRow);
                $('.select2').select2();
            } catch (error) {
                console.error('Error adding new row:', error);
            }
        }


        $(document).on('click', '#add_new_row', async function() {
            if ($('#company_title').val()) {
                await addNewRow();
                let lastAddedRow = $('#example9 tbody tr:last');
                // let departmentSelect = lastAddedRow.find(`[name^="items"][name$="[department_id]"]`);
                // appendDepartemntOptionsbybtn(departmentSelect);
            } else {
                alert('Please select a company, otherwise the row will not expand.');
            }
        });

        // let selectedMonth = null;

        // $(document).on('change', '.invoice-date', function() {
        //     const selectedDate = new Date($(this).val());
        //     const monthNames = ["January", "February", "March", "April", "May", "June", "July", "August",
        //         "September", "October", "November", "December"
        //     ];

        //     if (!selectedMonth) {
        //         selectedMonth = selectedDate.getMonth();
        //     } else if (selectedDate.getMonth() !== selectedMonth) {
        //         $(this).val('');
        //         const selectedMonthName = monthNames[selectedDate.getMonth()];
        //         swal({
        //             title: '<strong>Invalid Month Selected</strong>',
        //             text: `<p style="display: block;color: darkgray;font-weight: 500;">You can only select dates in <span style="font-weight: bold; color: #ff5722;">${monthNames[selectedMonth]}</span>, the month you initially selected.</p>`,
        //             type: 'warning',
        //             html: true,
        //             confirmButtonText: 'OK',
        //             confirmButtonColor: '#ff5722'
        //         });
        //     }
        // });


        // function appendDepartemntOptionsbybtn(selectedElement) {

        //     const selectedInstitute = $(`[name="institute_id"]`).val();
        //     if (selectedInstitute.length > 0) {
        //         const currentSelectedValue = selectedElement.value;

        //         const filteredDepartment = inst_dept.filter(department => department.institute_code === selectedInstitute);

        //         selectedElement.empty().append('<option value="">--------- Select ---------</option>');

        //         if (filteredDepartment.length > 0) {
        //             filteredDepartment.forEach(department => {
        //                 selectedElement.append(
        //                     `<option value="${department.department_code}">${department.department_name} -(${department.department_code})</option>`
        //                 );
        //             });
        //         } else {
        //             disableSelectOptions(selectedElement);
        //         }

        //         if (filteredDepartment.some(department => department.department_code === currentSelectedValue)) {
        //             selectedElement.val(currentSelectedValue);
        //         }

        //     } else {
        //         disableSelectOptions(selectedElement);
        //     }
        // }



        $(document).ready(function() {

            const basePath = "{{ asset('public/financial_advice') }}";

            @if (isset($faEditData))
                var faNo = "{{ $faEditData->fa_no }}";
                var faEditFiles = {!! json_encode(explode(',', $faEditData->file)) !!};

                faEditFiles.forEach(function(fileName) {
                    if (fileName.toLowerCase().includes(`fa_no_${faNo}_invoice`)) {
                        addFileToList('InvoiceFileList', fileName);
                    } else if (fileName.toLowerCase().includes(`fa_no_${faNo}_dc`)) {
                        addFileToList('dcFileList', fileName);
                    } else if (fileName.toLowerCase().includes(`fa_no_${faNo}_other`)) {
                        addFileToList('othrDocList', fileName);
                    } else {
                        Swal.fire('Error!', 'Invalid file name error.', 'error');
                    }
                });
            @endif

            function addFileToList(listId, fileName) {
                var listItem = `
        <li style="padding-bottom: 8px; display: inline-flex;" class="fileItem">
            <div class="d-none">
                <input type="text" name="uploadedFiles[]" value="${fileName}" class="form-control-file submitted mb-2" readonly style="width: auto; margin-right: 10px;">
            </div>
            <a href="${basePath}/${fileName}" target="_blank" class="badge badge-info fileName" style="font-weight: 500; margin-right: 10px;">${fileName}<br><h6 style="font-size: 12px;font-weight: 600;">View</h6></a>
            <input type="checkbox" class="fileCheckbox">
        </li>
    `;
                $('#' + listId).append(listItem);
            }


            $('#comp_code').change(function() {
                var selectedCompanyName = $(this).find('option:selected').data('company-name');
                $('#company_title').val(selectedCompanyName);
                $('#vendor_title').val('');
                $('#titlecomp').val('');
                if ($(this).val() === '') {
                    $('#titlecomp').text('');
                } else {
                    $('#titlecomp').text(selectedCompanyName);
                }

            });

            $('#titleOfVendor').change(function() {
                var selectedVendor = $(this).val();
                fetchVendorInformation(selectedVendor);
                var selectedVendorName = $(this).find('option:selected').data('vendor-name');
                $('#vendor_title').val(selectedVendorName);
            });


            $("#save").on('click', function(e) {
                e.preventDefault();

                $('#saved_as').val('Active');

                @if (!isset($faEditData))
                    var formSelector = "#manual_financial_advice";
                    var formData = new FormData($(formSelector)[0]);
                @else
                    var formSelector = "#UpdateFa";
                    var formData = new FormData($(formSelector)[0]);
                    
                    formData.append('deletedRowIds', JSON.stringify(deletedRowIds));
                @endif

                var url = "{{ route('manual-fa-store') }}";

                $.ajax({
                    type: "POST",
                    enctype: 'multipart/form-data',
                    url: url,
                    data: formData,
                    processData: false,
                    contentType: false,
                    beforeSend: function() {
                        $('#loader').show();
                        $('#save').prop('disabled', true);
                    },
                    complete: function() {
                        $('#loader').hide();
                        $('#save').prop('disabled', false);
                    },
                    success: function(data) {
                        if (!data.status) {
                            handleErrorResponse(data.message);
                        } else {
                            handleSuccessResponse(data);
                        }
                    },
                    error: function(xhr, status, error) {
                        $('#loader').hide();
                        $('#save').prop('disabled', false);
                        Swal.fire({
                            icon: 'error',
                            title: 'Unexpected Error',
                            text: 'An unexpected error occurred. Please try again.',
                        });
                        console.error("Error: " + error);
                    }
                });
            });

            function handleErrorResponse(messages) {
                var errorString = Array.isArray(messages) ? messages.join('<br>') : messages;
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    html: errorString,
                });
            }

            function handleSuccessResponse(data) {
                $('#loader').hide();
                Swal.fire({
                    icon: 'success',
                    title: 'Operation Successful',
                    text: data.message,
                }).then(() => {
                    $('#save').prop('disabled', true);
                    $('#print').prop('disabled', false);
                    $('.submitted').prop('disabled', true);
                    window.location.href = '{{ route('manual-fa') }}';
                });
            }


            function TotalPrice() {
                let advance_amount = 0;
                $(".input5").each(function() {
                    var amount = parseFloat($(this).val()) || 0;
                    advance_amount += amount;
                });

                if (advance_amount) {
                    $("#totalInput1").text(advance_amount.toFixed(2));
                    // alert(advance_amount)
                    $("#totalInput11").val(advance_amount);

                } else {
                    $("#totalInput1").text('0.00');
                    $("#totalInput11").val('0');
                }
            }



            $(document).on('input', '.input3, .input4', function() {
                var $row = $(this).closest('tr');
                var input3Val = parseFloat($row.find('.input3').val()) || 0;
                var input4Val = parseFloat($row.find('.input4').val()) || 0;

                if (input4Val < 0) {
                    $row.find('.input4').val(0);
                    input4Val = 0;
                }

                if (input3Val < 0) {
                    $row.find('.input3').val(0);
                    input3Val = 0;
                }
                var total = input3Val * input4Val;
                $row.find('.input5').val(total);
                TotalPrice();
            });

            $('#SelectAllRow').change(function() {
                $('.deleteRowbyCheckbox').prop('checked', $(this).prop('checked'));
                // TotalPrice();
            });

            @if (isset($faEditData))

                let deletedRowIds = [];

                $('#deleteSelected').on('click', function() {
                    const selectedRows = $('.deleteRowbyCheckbox:checked');

                    // Add IDs of selected rows to the deletedRowIds array
                    selectedRows.each(function() {
                        const rowId = $(this).closest('tr').data('id');
                        if (!deletedRowIds.includes(rowId)) {
                            deletedRowIds.push(rowId);
                        }
                    });

                    // Remove selected rows from the table
                    selectedRows.closest('tr').remove();

                    // Uncheck the "Select All" checkbox after deletion
                    $('#SelectAllRow').prop('checked', false);

                    // Recalculate the total price after rows are removed
                    TotalPrice();
                });
            @else

                $('#deleteSelected').on('click', function() {
                    const selectedRows = $('.deleteRowbyCheckbox:checked');

                    // Remove selected rows
                    selectedRows.closest('tr').remove();

                    // Uncheck the "Select All" checkbox after deletion
                    $('#SelectAllRow').prop('checked', false);

                    // Recalculate the total price after rows are removed
                    TotalPrice();
                });
            @endif



            @if (!isset($faEditData))

                // $('.financial_advice').hide();
                // $('.doc').hide();

                // // Modify classes
                // $('.form-width').removeClass('col-lg-2');
                // $('.form-wid').addClass('col-lg-12');

                // // Show and hide elements as needed
                // $('.show_table').show();
                // $('#create_form').hide();
                $('#form').hide().addClass('d-none');
                // $('#save').hide();
                // $('#print').hide();

                $('#table1').DataTable({
                    ordering: true,
                    dom: 'QBlfrtip',
                    buttons: [{
                        extend: 'colvis',
                        collectionLayout: 'dt-button-collection fixed columns',
                        collectionTitle: 'Column visibility control'
                    }],

                    language: {
                        searchBuilder: {
                            title: {
                                0: 'Filter',
                                _: 'Filter (%d)'
                            }
                        },
                        // dom: 'Bfrtip',
                    },
                    columnDefs: [{
                        // searchBuilderTitle: 'Job'
                    }],

                    initComplete: function() {
                        let myArray = ["SNO", "FA NO", "CREATED DATE", "COMPANY CODE", 'VENDOR',
                            'TYPE'
                        ];
                        let lastIndex = -1;
                        this.api().columns().every(function(index) {
                            if (index === 6) {
                                return;
                            }

                            function removeBrTags(inputText) {
                                return inputText.replace(/<br>/g, '');
                            }
                            let column = this;
                            let select = $('<select class="select2"><option value="">' +
                                    myArray[
                                        index] + '</option></select>')
                                .appendTo($(column.header()).empty())
                                .on('change', function() {
                                    let val = $.fn.dataTable.util.escapeRegex(
                                        $(this).val()
                                    );
                                    var cleanedText = removeBrTags(val);
                                    column
                                        .search(cleanedText ? '^' + cleanedText + '$' : '',
                                            true, false)
                                        .draw();
                                });
                            $('.select2').select2({
                                width: '100%'
                            });
                            column.data().unique().sort().each(function(d, j) {
                                select.append('<option value="' + d + '">' + d +
                                    '</option>')
                            });
                        });
                    }
                });
                // $('#form').addClass('d-none');
            @endif
        });

        function print_pdf() {

            var fa_no = $('#fa_no').val();
            //alert(fa_no);

            var url = '/pdf/financialadvice/' + fa_no;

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

                    swal.fire('Financial Advice Downloaded',
                        data.message, "success");
                    var blob = new Blob([data], {
                        type: 'application/pdf'
                    });

                    var link = document.createElement('a');
                    link.href = window.URL.createObjectURL(blob);
                    link.download = 'fa.pdf';
                    // Append the link to the document body and trigger the click event to initiate download
                    document.body.appendChild(link);
                    link.click();
                    // Remove the link from the document body
                    document.body.removeChild(link);

                    console.log(data)
                }
            })
        }



        $(".alert-success").delay(2000).slideUp(300);
    </script>

@endsection
