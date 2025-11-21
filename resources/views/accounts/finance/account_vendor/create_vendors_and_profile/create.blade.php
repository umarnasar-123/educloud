@extends('layout.finance_main')
@section('title', 'Create Vendors & Profile')

@section('main')
    <style>
        .close {
            float: right;
            font-size: 21px;
            font-weight: bold;
            line-height: 1;
            color: #000;
            text-shadow: 0 1px 0 #fff;
            opacity: .2;
        }

        .close:hover,
        .close:focus {
            color: #000;
            text-decoration: none;
            cursor: pointer;
            opacity: .5;
        }

        button.close {
            padding: 0;
            cursor: pointer;
            background: transparent;
            border: 0;
            -webkit-appearance: none;
        }

        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border: 1px solid transparent;
            border-radius: 4px;
        }

        .alert h4 {
            margin-top: 0;
            color: inherit;
        }

        .alert .alert-link {
            font-weight: bold;
        }

        .alert>p,
        .alert>ul {
            margin-bottom: 0;
        }

        .alert>p+p {
            margin-top: 5px;
        }

        .alert-dismissable {
            padding-right: 35px;
        }

        .alert-dismissable .close {
            position: relative;
            top: -2px;
            right: -21px;
            color: inherit;
        }

        .alert-danger {
            background-color: #f2dede;
            border-color: #ebccd1;
            color: #a94442;
        }

        .alert-danger hr {
            border-top-color: #e4b9c0;
        }

        .alert-danger .alert-link {
            color: #843534;
        }

        .alert {
            border-radius: 0;
            -webkit-border-radius: 0;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.11);
        }

        .alert .sign {
            font-size: 20px;
            vertical-align: middle;
            margin-right: 5px;
            text-align: center;
            width: 25px;
            display: inline-block;
        }

        .alert-warning {
            background-color: #fcf8e3;
            border-color: #f1daab;
            color: #c09853;
        }

        .alert-danger {
            background-color: #f2dede;
            border-color: #e0b1b8;
            color: #b94a48;
        }

        .alert-white {
            background-image: linear-gradient(to bottom, #FFFFFF, #F9F9F9);
            border-top-color: #d8d8d8;
            border-bottom-color: #bdbdbd;
            border-left-color: #cacaca;
            border-right-color: #cacaca;
            color: #404040;
            padding-left: 61px;
            position: relative;
        }

        .alert-white .icon {
            text-align: center;
            width: 45px;
            height: 100%;
            position: absolute;
            top: -1px;
            left: -1px;
            border: 1px solid #bdbdbd;
        }

        .alert-white .icon:after {
            -webkit-transform: rotate(45deg);
            -moz-transform: rotate(45deg);
            -ms-transform: rotate(45deg);
            -o-transform: rotate(45deg);
            -webkit-transform: rotate(45deg);
            display: block;
            content: '';
            width: 10px;
            height: 10px;
            border: 1px solid #bdbdbd;
            position: absolute;
            border-left: 0;
            border-bottom: 0;
            top: 50%;
            right: -6px;
            margin-top: -5px;
            background: #fff;
        }

        .alert-white.rounded {
            border-radius: 3px;
            -webkit-border-radius: 3px;
        }

        .alert-white.rounded .icon {
            border-radius: 3px 0 0 3px;
            -webkit-border-radius: 3px 0 0 3px;
        }

        .alert-white .icon i {
            font-size: 20px;
            color: #FFF;
            left: 12px;
            margin-top: -10px;
            position: absolute;
            top: 50%;
        }

        .alert-white.alert-danger .icon,
        .alert-white.alert-danger .icon:after {
            border-color: #ca452e;
            background: #da4932;
        }

        .alert-white.alert-info .icon,
        .alert-white.alert-info .icon:after {
            border-color: #3a8ace;
            background: #4d90fd;
        }

        .alert-white.alert-warning .icon,
        .alert-white.alert-warning .icon:after {
            border-color: #d68000;
            background: #fc9700;
        }

        .alert-white.alert-success .icon,
        .alert-white.alert-success .icon:after {
            border-color: #54a754;
            background: #60c060;
        }

        .error_color {
            color: red;
        }

        select.form-control.form-control-sm {
            background: #f1f1f1;
            ;
        }

        input.form-control.form-control-sm {
            background: #f1f1f1;
            ;
        }

        .custom-placeholder::placeholder {
            font-size: 15px;
            /* Set your desired font size */
            font-weight: 500;
            /* Make it bold */
        }
    </style>
    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">
                @if (isset($content))
                    Edit
                @else
                    Create
                @endif Vendors & Profile
            </h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">

                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item active"><a href="{{ route('createvendorsandprofile-list') }}">List</a></li>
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
            @if (session()->has('error'))
                <div class="alert alert-danger">
                    {{ session()->get('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger" id="errorAlert">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- NEW ERROR  --}}
            {{-- @if (session()->has('data_errors'))
                @php
                    $error_data = session()->get('data_errors');
                @endphp
                <div class='content'>
                    <div class="alert alert-danger alert-white rounded">
                        <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                        <div class="icon"><i class="fa fa-times-circle"></i></div>
                        <strong><b>Error! Already Status Active :</b></strong> <br>
                        <strong>Company:</strong> <span class="error_color">{{ $error_data['company_code'] }}
                            ({{ $error_data['company_title'] }})</span> <br>
                            <strong>Head Of Vendor Code:</strong> <span
                            class="error_color">{{ $error_data['head_of_vendor_code'] }}({{ $error_data['head_of_vendor_title'] }})
                        </span> <br>
                        <strong>Group Of Vendor Code:</strong> <span class="error_color">{{ $error_data['group_of_vendor_code'] }}</span> <br>
                        <strong>Group Of Vendor:</strong> <span class="error_color">{{ $error_data['group_of_vendor'] }}</span> <br>
                        <span style="color: red;font-weight: 500;">If You Want to Change Coding Range First Deactive</span>

                    </div>
                </div>
            @endif --}}
            {{-- NEW ERROR  --}}

            <div class="card">

                <div class="card-body p-b-0">
                    <!-- Tab panes -->
                    <div class="tab-content">
                        <div class="tab-pane active" role="tabpanel">

                            <div class="alert alert-danger" role="alert" id="duplicate_error" style="display: none;">
                                Duplicate Data!
                            </div>
                            <div class="row mb-4 align-items-center border pt-0 py-2 rounded"
                                style="background: #16365c;
                                color: white;">
                                <div class="col-md-2">
                                    <h5 class="mb-0 font-weight-bold">Vendor ID</h5>
                                </div>
                                <div class="col-md-4">
                                    @php
                                        $p601_detail_account_id =
                                            DB::table('detail_chart_of_accounts')->max('detail_account_id') + 1;
                                        $id = $p601_detail_account_id;
                                        if (isset($content)) {
                                            $id = $content->id; # code...
                                        }
                                    @endphp
                                    <div class="input-group mb-1">
                                        <input type="text" class="form-control custom-placeholder"
                                            placeholder="Enter Vendor ID" name="vendor_id" id="check_vendor_id"
                                            style="border: 2px solid #c1c1c1;height: 50px !important;font-size: 36px;
                                            font-weight: 700;
                                            color: red;"
                                            value="{{ $id }}" disabled>

                                    </div>
                                </div>
                                {{-- @if ($errors->first('address'))
                                            <div class="text-danger">
                                                {{ $errors->first('address') }}
                                            </div>
                                        @endif --}}
                                <div class="col-md-2">
                                    <h5 class="mb-0 font-weight-bold">Customer ID</h5>
                                </div>
                                <div class="col-md-4">

                                    <div class="input-group mb-1">
                                        <input type="text" class="form-control custom-placeholder"
                                            placeholder="Enter Customer ID" name="customer_id" id="check_customer_id"
                                            style="border: 2px solid #c1c1c1;height: 50px !important;">

                                    </div>
                                </div>

                            </div>

                            <form class="form pt-2" method="post" enctype="multipart/form-data"
                                action="@if (isset($content)) {{ route('createvendorsandprofile-update') }}
                                    @else
                                    {{ route('createvendorsandprofile-store') }} @endif">
                                @CSRF

                                <div class="container-fluid">

                                    <div class="col-12">
                                        <h6 class="mb-2 border-bottom py-3 px-2 mt-0 text-white rounded-top"
                                            style="background-color: #16365c;text-align: center !important;
                                                font-weight: 600 !important;
                                                font-size: 19px !important;">
                                            Company Information</h6>
                                    </div>
                                </div>
                                @if (isset($content))
                                    <div class="d-none">
                                        <input type="text" name="id" value="{{ base64_encode($content->id) }}">
                                    </div>
                                @endif


                                <div class="row mb-2 align-items-center border pt-0 py-2 rounded"
                                    style="border-bottom: 10px solid #16365c !important;">

                                    <div class="col-md-2">
                                        <h6 class="mb-0 font-weight-bold">Company Code</h6>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="input-group mb-1">
                                            @php
                                                $company_list = DB::table('acc_companies')->get();
                                            @endphp
                                            <select name="assign_company" id="check_company_code"
                                                class="form-control  select2" required>
                                                <option value="">Select</option>
                                                @if (isset($content))

                                                    @foreach ($company_list as $item)
                                                        <option value="{{ $item->company_code }}"
                                                            @if ($item->company_code === $content->assign_company) selected @endif>
                                                            {{ $item->company_code . ' (' . $item->company_name . ')' }}
                                                        </option>
                                                    @endforeach
                                                @else
                                                    @foreach ($company_list as $item)
                                                        <option value="{{ $item->company_code }}">
                                                            {{ $item->company_code . ' (' . $item->company_name . ')' }}
                                                        </option>
                                                    @endforeach

                                                @endif
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-2">
                                        <h6 class="mb-0 font-weight-bold">Company Title</h6>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="input-group mb-1">
                                            <input type="text" id="company_title" class="form-control"
                                                value="@if (isset($content)) {{ $content->company_name }} @endif"
                                                disabled>
                                        </div>
                                    </div>
                                </div>

                                <div class="row mb-2 align-items-center border pt-0 py-2 rounded"
                                    style="border-bottom: 10px solid #16365c !important;">
                                    <div class="col-md-2">
                                        <h6 class="mb-0 font-weight-bold">Head of Vendor Code</h6>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="input-group mb-1">

                                            @php
                                                if (isset($content)) {
                                                    $head = DB::table('acc_head_of_vendor')
                                                        ->select('*')
                                                        ->where([
                                                            'assign_company' => $content->assign_company,
                                                            'status' => 'Active',
                                                        ])
                                                        ->get();
                                                }
                                            @endphp
                                            <select name="head_of_vendor_code" id="check_head_of_vendor_code"
                                                class="form-control select2" required>
                                                <option value="">Select</option>
                                                @if (isset($content))
                                                    @foreach ($head as $item)
                                                        <option value="{{ $item->head_of_vendor_code }}"
                                                            @if ($item->head_of_vendor_code == $content->head_of_vendor_code) selected
                                                    @php
                                                        $head_name = $item->head_of_vendor;
                                                    @endphp @endif>
                                                            {{ $item->head_of_vendor }} ( {{ $item->head_of_vendor_code }}
                                                            )</option>
                                                    @endforeach
                                                @endif
                                            </select>
                                            @if ($errors->first('head_of_vendor_code'))
                                                <div class="text-danger">
                                                    {{ $errors->first('head_of_vendor_code') }}
                                                </div>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="col-md-2">
                                        <h6 class="mb-0 font-weight-bold">Head of Vendor Title</h6>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="input-group mb-1">
                                            <input type="text" id="head_of_vendor_title" class="form-control"
                                                value="@if (isset($content->head_of_vendor_code)) {{ $head_name }} @endif"
                                                disabled>
                                        </div>
                                    </div>
                                </div>

                                @php
                                    if (isset($content)) {
                                        $group = DB::table('acc_group_of_vendor')
                                            ->select('*')
                                            ->where([
                                                'assign_company' => $content->assign_company,
                                                'status' => 'Active',
                                            ])
                                            ->get();
                                    }
                                @endphp


                                <div class="row mb-2 align-items-center border pt-0 py-2 rounded"
                                    style="border-bottom: 10px solid #16365c !important;">
                                    <div class="col-md-2">
                                        <h6 class="mb-0 font-weight-bold">Vendor Group Code</h6>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="input-group mb-1">
                                            <select name="group_of_vendor_code" id="check_group_of_vendor_code"
                                                class="form-control select2" required>
                                                <option value="">Select</option>
                                                @if (isset($content))
                                                    @foreach ($group as $item)
                                                        <option value="{{ $item->group_of_vendor_code }}"
                                                            @if ($item->group_of_vendor_code == $content->group_of_vendor_code) selected
                                                @php
                                                    $group_name = $item->group_of_vendor;
                                                @endphp @endif>
                                                            {{ $item->group_of_vendor }} (
                                                            {{ $item->group_of_vendor_code }}
                                                            )</option>
                                                    @endforeach
                                                @endif
                                            </select>
                                            @if ($errors->first('group_of_vendor_code'))
                                                <div class="text-danger">
                                                    {{ $errors->first('group_of_vendor_code') }}
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <h6 class="mb-0 font-weight-bold">Vendor Group Title</h6>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="input-group mb-1">
                                            <input type="text" id="group_of_vendor_title" class="form-control"
                                                value="@if (isset($content->group_of_vendor_code)) {{ $group_name }} @endif"
                                                disabled>
                                        </div>
                                    </div>
                                </div>

                                @php
                                    if (isset($content)) {
                                        $type = DB::table('acc_vendor_type')
                                            ->select('*')
                                            ->where([
                                                'assign_company' => $content->assign_company,
                                                'status' => 'Active',
                                            ])
                                            ->get();
                                    }
                                @endphp

                                <div class="row mb-2 align-items-center border pt-0 py-2 rounded"
                                    style="border-bottom: 10px solid #16365c !important;">
                                    <div class="col-md-2">
                                        <h6 class="mb-0 font-weight-bold">Vendor Type Code</h6>
                                    </div>
                                    <div class="col-md-4">

                                        <div class="input-group mb-1">
                                            <select name="vendor_type_code" id="check_vendor_type_code"
                                                class="form-control select2" required>
                                                <option value="">Select</option>
                                                @if (isset($content))
                                                    @foreach ($type as $item)
                                                        <option value="{{ $item->vendor_type_code }}"
                                                            @if ($item->vendor_type_code == $content->vendor_type_code) selected
                                                @php
                                                    $type_name = $item->vendor_type;
                                                    // dd(  $type_name);
                                                @endphp @endif>
                                                            {{ $item->vendor_type }} ( {{ $item->vendor_type_code }}
                                                            )</option>
                                                    @endforeach
                                                @endif
                                            </select>

                                            @if ($errors->first('vendor_type_code'))
                                                <div class="text-danger">
                                                    {{ $errors->first('vendor_type_code') }}
                                                </div>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="col-md-2">
                                        <h6 class="mb-0 font-weight-bold">Vendor Type Title</h6>
                                    </div>
                                    <div class="col-md-4">

                                        <div class="input-group mb-1">
                                            <input type="text" id="vendor_type_code_title" class="form-control"
                                                value="@if (isset($content->vendor_type_code)) {{ $type_name }} @endif"
                                                disabled>
                                        </div>
                                    </div>
                                </div>
                                @php
                                    if (isset($content)) {
                                        $business = DB::table('acc_business_class_of_vendor')
                                            ->select('*')
                                            ->where([
                                                'assign_company' => $content->assign_company,
                                                'status' => 'Active',
                                            ])
                                            ->get();
                                    }
                                @endphp
                                <div class="row mb-2 align-items-center border pt-0 py-2 rounded"
                                    style="border-bottom: 10px solid #16365c !important;">
                                    <div class="col-md-2">
                                        <h6 class="mb-0 font-weight-bold">Vendor Business Class Code</h6>
                                    </div>
                                    <div class="col-md-4">

                                        <div class="input-group mb-1">
                                            <select name="vendor_business_class_code"
                                                id="check_vendor_business_class_code" class="form-control select2"
                                                required>
                                                <option value="">Select</option>

                                                @if (isset($content))
                                                    @foreach ($business as $item)
                                                        <option value="{{ $item->vendor_business_class_code }}"
                                                            @if ($item->vendor_business_class_code == $content->vendor_business_class_code) selected
                                                @php
                                                    $business_name = $item->vendor_business_class;
                                                    // dd(  $type_name);
                                                @endphp @endif>
                                                            {{ $item->vendor_business_class }} (
                                                            {{ $item->vendor_business_class_code }}
                                                            )</option>
                                                    @endforeach
                                                @endif
                                            </select>
                                            @if ($errors->first('vendor_business_class_code'))
                                                <div class="text-danger">
                                                    {{ $errors->first('vendor_business_class_code') }}
                                                </div>
                                            @endif
                                        </div>

                                    </div>
                                    <div class="col-md-2">
                                        <h6 class="mb-0 font-weight-bold">Vendor Business Class Title</h6>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="input-group mb-1">
                                            <input type="text" id="vendor_business_class_code_title"
                                                class="form-control"
                                                value="@if (isset($content->vendor_business_class_code)) {{ $business_name }} @endif"
                                                disabled>
                                        </div>
                                    </div>
                                </div>

                                {{-- {{ dd($content) }} --}}

                                <div class="row mb-2 align-items-center border pt-0 py-2 rounded"
                                    style="border-bottom: 3px solid #16365c !important;">
                                    <div class="col-md-2">
                                        <h6 class="mb-0 font-weight-bold">Income Tax Filling Status</h6>
                                    </div>
                                    <div class="col-md-10">

                                        <div class="input-group mb-1">
                                            <input type="text" class="form-control"
                                                placeholder="Enter Income Tax Filling Status"
                                                name="income_tax_filing_status" value disabled
                                                id="check_income_tax_filing_status">

                                        </div>
                                        {{-- @if ($errors->first('income_tax_filing_status'))
                                            <div class="text-danger">
                                                {{ $errors->first('income_tax_filing_status') }}
                                            </div>
                                        @endif --}}
                                    </div>

                                </div>

                                <div class="row mb-2 align-items-center border pt-0 py-2 rounded"
                                    style="border-bottom: 3px solid #16365c !important;">
                                    <div class="col-md-2">
                                        <h6 class="mb-0 font-weight-bold">Service Sales Tax Filling Status</h6>
                                    </div>
                                    <div class="col-md-4">

                                        <div class="input-group mb-1">
                                            <input type="text" class="form-control"
                                                placeholder="Enter Service Sales Tax Filing Status" disabled
                                                name="service_sale_tax_filing_status"
                                                id="check_service_sale_tax_filing_status">

                                        </div>
                                        {{-- @if ($errors->first('service_sale_tax_filing_status'))
                                            <div class="text-danger">
                                                {{ $errors->first('service_sale_tax_filing_status') }}
                                            </div>
                                        @endif --}}
                                    </div>
                                    <div class="col-md-2">
                                        <h6 class="mb-0 font-weight-bold">General Sales Tax Filling Status</h6>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="input-group mb-1">
                                            <input type="text" name="general_sale_tax_filing_status"
                                                placeholder="Enter General Sales Tax Filing Status"
                                                id="check_general_sale_tax_filing_status" class="form-control" disabled>
                                        </div>
                                        @if ($errors->first('general_sale_tax_filing_status'))
                                            <div class="text-danger">
                                                {{ $errors->first('general_sale_tax_filing_status') }}
                                            </div>
                                        @endif
                                    </div>

                                </div>




                                <div class="container-fluid">

                                    <div class="col-12">
                                        <h6 class="mb-2 border-bottom py-3 px-2 mt-4 text-white rounded-top"
                                            style="background-color: #16365c;text-align: center !important;
                                                    font-weight: 600 !important;
                                                    font-size: 19px !important;">
                                            Vendor's Information</h6>
                                    </div>
                                </div>

                                <div class="row mb-2 align-items-center border pt-0 py-2 rounded"
                                    style="border-bottom: 3px solid #16365c !important;">
                                    <div class="col-md-2">
                                        <h6 class="mb-0 font-weight-bold">Vendor's Company Name</h6>
                                    </div>
                                    <div class="col-md-4">

                                        <div class="input-group mb-1">
                                            <input type="text" class="form-control"
                                                placeholder="Enter Vendor Company Name" required
                                                name="vendor_company_name" id="check_vendor_company_name"
                                                value="@if (isset($content->vendor_company_name)) {{ $content->vendor_company_name }} @endif">

                                        </div>
                                        @if ($errors->first('vendor_company_name'))
                                            <div class="text-danger">
                                                {{ $errors->first('vendor_company_name') }}
                                            </div>
                                        @endif
                                    </div>
                                    <div class="col-md-2">
                                        <h6 class="mb-0 font-weight-bold">Name Of Owner</h6>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="input-group mb-1">
                                            <input type="text" name="owner_name" placeholder="Enter Owner Name"
                                                id="check_owner_name" class="form-control" required
                                                value="@if (isset($content->owner_name)) {{ $content->owner_name }} @endif"
                                                required>
                                        </div>
                                        @if ($errors->first('owner_name'))
                                            <div class="text-danger">
                                                {{ $errors->first('owner_name') }}
                                            </div>
                                        @endif
                                    </div>

                                </div>

                                <div class="row mb-2 align-items-center border pt-0 py-2 rounded"
                                    style="border-bottom: 3px solid #16365c !important;">
                                    <div class="col-md-2">
                                        <h6 class="mb-0 font-weight-bold">Owner's CNIC No.</h6>
                                    </div>
                                    <div class="col-md-4">

                                        <div class="input-group mb-1">
                                            <input type="text" class="form-control" name="owner_cnic_number"
                                                placeholder="Enter Owner's CNIC Number" id="check_owner_cnic_number"
                                                value="@if (isset($content->owner_cnic_number)) {{ $content->owner_cnic_number }} @endif">
                                            <div class="text-danger" id="vendor_business_class_code_error"></div>

                                        </div>
                                        @if ($errors->first('owner_cnic_number'))
                                            <div class="text-danger">
                                                {{ $errors->first('owner_cnic_number') }}
                                            </div>
                                        @endif
                                    </div>
                                    <div class="col-md-2">
                                        <h6 class="mb-0 font-weight-bold">Passport No.</h6>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="input-group mb-1">
                                            <input type="text" name="passport_number"
                                                placeholder="Enter Passport Number" id="check_passport_number"
                                                class="form-control"
                                                value="@if (isset($content->passport_number)) {{ $content->passport_number }} @endif">
                                        </div>
                                        @if ($errors->first('passport_number'))
                                            <div class="text-danger">
                                                {{ $errors->first('passport_number') }}
                                            </div>
                                        @endif
                                    </div>

                                </div>

                                <div class="row mb-2 align-items-center border pt-0 py-2 rounded"
                                    style="border-bottom: 3px solid #16365c !important;">
                                    <div class="col-md-2">
                                        <h6 class="mb-0 font-weight-bold">NTN No.</h6>
                                    </div>
                                    <div class="col-md-4">

                                        <div class="input-group mb-1">
                                            <input type="text" class="form-control" placeholder="Enter NTN Number"
                                                name="ntn_number" id="check_ntn_number"
                                                value="@if (isset($content->ntn_number)) {{ $content->ntn_number }} @endif">
                                            <div class="text-danger" id="vendor_business_class_code_error"></div>

                                        </div>
                                        @if ($errors->first('ntn_number'))
                                            <div class="text-danger">
                                                {{ $errors->first('ntn_number') }}
                                            </div>
                                        @endif
                                    </div>
                                    <div class="col-md-2">
                                        <h6 class="mb-0 font-weight-bold">FTN No.</h6>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="input-group mb-1">
                                            <input type="text" name="ftn_number" placeholder="Enter FTN Number"
                                                id="check_ftn_number" class="form-control"
                                                value="@if (isset($content->ftn_number)) {{ $content->ftn_number }} @endif">
                                        </div>
                                        @if ($errors->first('ftn_number'))
                                            <div class="text-danger">
                                                {{ $errors->first('ftn_number') }}
                                            </div>
                                        @endif
                                    </div>

                                </div>


                                <div class="row mb-2 align-items-center border pt-0 py-2 rounded"
                                    style="border-bottom: 3px solid #16365c !important;">
                                    <div class="col-md-2">
                                        <h6 class="mb-0 font-weight-bold">GST No.</h6>
                                    </div>
                                    <div class="col-md-4">

                                        <div class="input-group mb-1">
                                            <input type="text" class="form-control" placeholder="Enter GST Number"
                                                name="gst_number" id="check_gst_number"
                                                value="@if (isset($content->gst_number)) {{ $content->gst_number }} @endif">
                                            <div class="text-danger" id="vendor_business_class_code_error"></div>

                                        </div>
                                        @if ($errors->first('gst_number'))
                                            <div class="text-danger">
                                                {{ $errors->first('gst_number') }}
                                            </div>
                                        @endif
                                    </div>
                                    <div class="col-md-2">
                                        <h6 class="mb-0 font-weight-bold">SST No.</h6>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="input-group mb-1">
                                            <input type="text" name="sst_number" placeholder="Enter SST Number"
                                                id="check_sst_number" class="form-control"
                                                value="@if (isset($content->sst_number)) {{ $content->sst_number }} @endif">
                                        </div>
                                        @if ($errors->first('sst_number'))
                                            <div class="text-danger">
                                                {{ $errors->first('sst_number') }}
                                            </div>
                                        @endif
                                    </div>

                                </div>


                                <div class="row mb-2 align-items-center border pt-0 py-2 rounded"
                                    style="border-bottom: 3px solid #16365c !important;">
                                    <div class="col-md-2">
                                        <h6 class="mb-0 font-weight-bold">WEBOC Registration No.</h6>
                                    </div>
                                    <div class="col-md-4">

                                        <div class="input-group mb-1">
                                            <input type="text" class="form-control"
                                                placeholder="Enter WEBOC Registration Number"
                                                name="weboc_registration_number" id="check_weboc_registration_number"
                                                value="@if (isset($content->weboc_registration_number)) {{ $content->weboc_registration_number }} @endif">
                                            <div class="text-danger" id="vendor_business_class_code_error"></div>

                                        </div>
                                        @if ($errors->first('weboc_registration_number'))
                                            <div class="text-danger">
                                                {{ $errors->first('weboc_registration_number') }}
                                            </div>
                                        @endif
                                    </div>
                                    <div class="col-md-2">
                                        <h6 class="mb-0 font-weight-bold">Office Phone No.</h6>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="input-group mb-1">
                                            <input type="text" name="office_phone_number"
                                                placeholder="Enter Office Phone Number" id="check_office_phone_number"
                                                class="form-control"
                                                value="@if (isset($content->office_phone_number)) {{ $content->office_phone_number }} @endif">
                                        </div>
                                        @if ($errors->first('office_phone_number'))
                                            <div class="text-danger">
                                                {{ $errors->first('office_phone_number') }}
                                            </div>
                                        @endif
                                    </div>

                                </div>


                                <div class="row mb-2 align-items-center border pt-0 py-2 rounded"
                                    style="border-bottom: 3px solid #16365c !important;">
                                    <div class="col-md-2">
                                        <h6 class="mb-0 font-weight-bold">Mobile No.</h6>
                                    </div>
                                    <div class="col-md-4">

                                        <div class="input-group mb-1">
                                            <input type="text" class="form-control" placeholder="Enter Mobile Number"
                                                name="mobile_number"
                                                value="@if (isset($content->mobile_number)) {{ $content->mobile_number }} @endif"
                                                id="check_mobile_number">
                                            <div class="text-danger" id="vendor_business_class_code_error"></div>

                                        </div>
                                        @if ($errors->first('mobile_number'))
                                            <div class="text-danger">
                                                {{ $errors->first('mobile_number') }}
                                            </div>
                                        @endif
                                    </div>
                                    <div class="col-md-2">
                                        <h6 class="mb-0 font-weight-bold">Fax No.</h6>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="input-group mb-1">
                                            <input type="text" name="fax_number" placeholder="Enter Fax Number"
                                                id="check_fax_number" class="form-control"
                                                value="@if (isset($content->fax_number)) {{ $content->fax_number }} @endif">
                                        </div>
                                        @if ($errors->first('fax_number'))
                                            <div class="text-danger">
                                                {{ $errors->first('fax_number') }}
                                            </div>
                                        @endif
                                    </div>

                                </div>


                                <div class="row mb-2 align-items-center border pt-0 py-2 rounded"
                                    style="border-bottom: 3px solid #16365c !important;">
                                    <div class="col-md-2">
                                        <h6 class="mb-0 font-weight-bold">Email Address</h6>
                                    </div>
                                    <div class="col-md-4">

                                        <div class="input-group mb-1">
                                            <input type="text" class="form-control" placeholder="Enter Email Address"
                                                name="email_address"
                                                value="@if (isset($content->email_address)) {{ $content->email_address }} @endif"
                                                id="check_email_address">
                                            <div class="text-danger" id="vendor_business_class_code_error"></div>

                                        </div>
                                        @if ($errors->first('email_address'))
                                            <div class="text-danger">
                                                {{ $errors->first('email_address') }}
                                            </div>
                                        @endif
                                    </div>

                                    @php
                                        if (isset($content)) {
                                            $countries = DB::table('acc_company_countries')
                                                ->select('*')
                                                ->where([
                                                    'company_code' => $content->assign_company,
                                                ])
                                                ->get();
                                        }
                                    @endphp

                                    <div class="col-md-2">
                                        <h6 class="mb-0 font-weight-bold">Country</h6>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="input-group mb-1">
                                            <select name="country_name" style="width: 332px !important;"
                                                class="form-select select2" id="check_country_name">
                                                <option value="" selected>--Select Country Name--</option>
                                                @if (isset($content))
                                                    @foreach ($countries as $item)
                                                        <option value="{{ $item->country_name }}"
                                                            @if ($item->country_name == $content->country_name) selected @endif>
                                                            {{ $item->country_name }} - ({{ $item->country_code }})
                                                        </option>
                                                    @endforeach
                                                @endif
                                            </select>
                                        </div>
                                        @if ($errors->first('country_name'))
                                            <div class="text-danger">
                                                {{ $errors->first('country_name') }}
                                            </div>
                                        @endif
                                    </div>

                                </div>

                                @php
                                    if (isset($content)) {
                                        $province = DB::table('acc_provinces')
                                            ->select('*')
                                            ->where([
                                                'company_code' => $content->assign_company,
                                            ])
                                            ->get();
                                    }
                                @endphp

                                <div class="row mb-2 align-items-center border pt-0 py-2 rounded"
                                    style="border-bottom: 3px solid #16365c !important;">
                                    <div class="col-md-2">
                                        <h6 class="mb-0 font-weight-bold">Province / Estate</h6>
                                    </div>
                                    <div class="col-md-4">

                                        <div class="input-group mb-1">
                                            <select name="province_name" class="form-select select2"
                                                id="check_province_name" style="width: 332px !important;">
                                                <option value="" selected>--Select Province / Estate--</option>
                                                @if (isset($content))
                                                    @foreach ($province as $item)
                                                        <option value="{{ $item->province_name }}"
                                                            @if ($item->province_name == $content->province_name) selected @endif>
                                                            {{ $item->province_name }} - ({{ $item->province_code }})
                                                        </option>
                                                    @endforeach
                                                @endif
                                            </select>
                                            <div class="text-danger" id="vendor_business_class_code_error"></div>

                                        </div>
                                        @if ($errors->first('province_name'))
                                            <div class="text-danger">
                                                {{ $errors->first('province_name') }}
                                            </div>
                                        @endif
                                    </div>

                                    @php
                                        if (isset($content)) {
                                            $city = DB::table('acc_cities')
                                                ->select('*')
                                                ->where([
                                                    'company_code' => $content->assign_company,
                                                ])
                                                ->get();
                                        }
                                    @endphp


                                    <div class="col-md-2">
                                        <h6 class="mb-0 font-weight-bold">City</h6>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="input-group mb-1">
                                            <select name="city_name" class="form-select select2" id="check_city_name"
                                                style="width: 332px !important;">
                                                <option value="" selected>--Select City Name--</option>
                                                @if (isset($content))
                                                    @foreach ($city as $item)
                                                        <option value="{{ $item->city_name }}"
                                                            @if ($item->city_name == $content->city_name) selected @endif>
                                                            {{ $item->city_name }} - ({{ $item->city_code }})
                                                        </option>
                                                    @endforeach
                                                @endif
                                            </select>
                                        </div>
                                        @if ($errors->first('city_name'))
                                            <div class="text-danger">
                                                {{ $errors->first('city_name') }}
                                            </div>
                                        @endif
                                    </div>

                                </div>

                                <div class="row mb-2 align-items-center border pt-0 py-2 rounded"
                                    style="border-bottom: 3px solid #16365c !important;">
                                    <div class="col-md-2">
                                        <h6 class="mb-0 font-weight-bold">Business Address</h6>
                                    </div>
                                    <div class="col-md-10">

                                        <div class="input-group mb-1">
                                            <input type="text" class="form-control" placeholder="Enter Address"
                                                name="address" id="check_address"
                                                value="@if (isset($content->address)) {{ $content->address }} @endif">
                                            <div class="text-danger" id="vendor_business_class_code_error"></div>

                                        </div>
                                        @if ($errors->first('address'))
                                            <div class="text-danger">
                                                {{ $errors->first('address') }}
                                            </div>
                                        @endif
                                    </div>

                                </div>

                                <div class="row mb-2 align-items-center border pt-0 py-2 rounded"
                                    style="border-bottom: 3px solid #16365c !important;">
                                    <div class="col-md-2">
                                        <h6 class="mb-0 font-weight-bold">Other Information</h6>
                                    </div>
                                    <div class="col-md-10">

                                        <div class="input-group mb-1">
                                            <input type="text" class="form-control"
                                                placeholder="Enter Other Information"
                                                value="@if (isset($content->other_information)) {{ $content->other_information }} @endif"
                                                name="other_information" id="check_other_information">
                                            <div class="text-danger" id="vendor_business_class_code_error"></div>

                                        </div>
                                        @if ($errors->first('other_information'))
                                            <div class="text-danger">
                                                {{ $errors->first('other_information') }}
                                            </div>
                                        @endif
                                    </div>
                                </div>


                                <div class="container-fluid">

                                    <div class="col-12">
                                        <h6 class="mb-2 border-bottom py-3 px-2 mt-4 text-white rounded-top"
                                            style="background-color: #16365c;text-align: center !important;
                                                    font-weight: 600 !important;
                                                    font-size: 19px !important;">
                                            Banking Information Of Vendor</h6>
                                    </div>
                                </div>

                                <input type="hidden" value="Active" name="status">


                                <div class="row mb-2 align-items-center border pt-0 py-2 rounded"
                                    style="border-bottom: 3px solid #16365c !important;">
                                    <div class="col-md-2">
                                        <h6 class="mb-0 font-weight-bold">Bank Code</h6>
                                    </div>

                                    @php
                                        if (isset($content)) {
                                            $bank = DB::table('acc_banks_head_office')
                                                ->select('*')
                                                ->where([
                                                    'assign_company' => $content->assign_company,
                                                    'status' => 'Active',
                                                ])
                                                ->get();
                                        }
                                    @endphp

                                    <div class="col-md-4">

                                        <div class="input-group mb-1">
                                            <select name="bank_code" class="form-select custom-select select2"
                                                id="check_bank_code" style="width: 332px !important;">
                                                <option value="" selected>--Select Bank Code--</option>
                                                @if (isset($content))
                                                    @foreach ($bank as $item)
                                                        <option value="{{ $item->head_office_code }}"
                                                            @if ($item->head_office_code == $content->bank_code) selected
                                            @php
                                            // $bank_name = '';
                                                $bank_name = $item->head_office_title;
                                            @endphp @endif>
                                                            {{ $item->head_office_title }} -
                                                            ({{ $item->head_office_code }})
                                                        </option>
                                                    @endforeach
                                                @endif
                                            </select>
                                            <div class="text-danger" id="vendor_business_class_code_error"></div>

                                        </div>
                                        @if ($errors->first('bank_code'))
                                            <div class="text-danger">
                                                {{ $errors->first('bank_code') }}
                                            </div>
                                        @endif
                                    </div>
                                    <div class="col-md-2">
                                        <h6 class="mb-0 font-weight-bold">Bank Title</h6>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="input-group mb-1">
                                            <input type="text" id="check_bank_title" name="bank_title"
                                                class="form-control"
                                                value="@if (isset($content->bank_code)) {{ $bank_name }} @endif">
                                            <input type="hidden" name="bank_title" id="check_bank_title2">
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <h6 class="mb-0 font-weight-bold">Account Title</h6>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="input-group mb-1">
                                            <input type="text" id="account_title" name="account_title"
                                                class="form-control"
                                                value="@if (isset($content->account_title)) {{ $content->account_title }} @endif">
                                            <input type="hidden" name="bank_title" id="check_bank_title2">
                                        </div>
                                    </div>

                                </div>

                                <div class="row mb-2 align-items-center border pt-0 py-2 rounded"
                                    style="border-bottom: 3px solid #16365c !important;">
                                    <div class="col-md-2">
                                        <h6 class="mb-0 font-weight-bold">IBAN No.</h6>
                                    </div>
                                    <div class="col-md-4">

                                        <div class="input-group mb-1">
                                            <input type="text" class="form-control" placeholder="Enter IBAN Number"
                                                name="iban_number" id="check_iban_number"
                                                value="@if (isset($content->iban_number)) {{ $content->iban_number }} @endif">

                                        </div>
                                        @if ($errors->first('iban_number'))
                                            <div class="text-danger">
                                                {{ $errors->first('iban_number') }}
                                            </div>
                                        @endif
                                    </div>
                                    <div class="col-md-2">
                                        <h6 class="mb-0 font-weight-bold">Bank Account No.</h6>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="input-group mb-1">
                                            <input type="text" name="bank_acc_number"
                                                placeholder="Enter Bank Account Number" id="check_bank_acc_number"
                                                class="form-control"
                                                value="@if (isset($content->bank_acc_number)) {{ $content->bank_acc_number }} @endif">
                                        </div>
                                        @if ($errors->first('bank_acc_number'))
                                            <div class="text-danger">
                                                {{ $errors->first('bank_acc_number') }}
                                            </div>
                                        @endif
                                    </div>

                                </div>

                                <div class="container-fluid">

                                    <div class="col-12">
                                        <h6 class="mb-2 border-bottom py-3 px-2 mt-4 text-white rounded-top"
                                            style="background-color: #16365c;text-align: center !important;
                                                    font-weight: 600 !important;
                                                    font-size: 19px !important;">
                                            Assign Sub GL Control Accounts to Vendor</h6>
                                    </div>
                                </div>

                                <div class="row mb-2 align-items-center border pt-0 py-2 rounded"
                                    style="border-bottom: 10px solid #16365c !important;">
                                    <div class="col-md-2">
                                        <h6 class="mb-0 font-weight-bold">Sub GL Control Account Code</h6>
                                    </div>

                                    @php
                                        if (isset($content)) {
                                            $sub_gl = DB::table('acc_sub_gl_accounts')
                                                ->select('*')
                                                ->where([
                                                    'company' => $content->assign_company,
                                                    'status' => 'Active',
                                                ])
                                                ->get();
                                        }
                                    @endphp
                                    {{-- {{ dd($sub_gl) }} --}}

                                    <div class="col-md-4">

                                        <div class="input-group mb-1">
                                            <select name="sub_gl_acc_code" id="check_sub_gl_acc_code"
                                                class="form-control select2">
                                                <option value="">--Select--</option>
                                                @if (isset($content))
                                                    @foreach ($sub_gl as $item)
                                                        <option value="{{ $item->sub_gl_acc_code }}"
                                                            @if ($item->sub_gl_acc_code == $content->sub_gl_acc_code) selected
                                            @php
                                                $sub_gl_name = $item->sub_gl_acc;
                                                // dd(  $type_name);
                                            @endphp @endif>
                                                            {{ $item->sub_gl_acc }} - ({{ $item->sub_gl_acc_code }})
                                                        </option>
                                                    @endforeach
                                                @endif
                                            </select>
                                            @if ($errors->first('sub_gl_acc_code'))
                                                <div class="text-danger">
                                                    {{ $errors->first('sub_gl_acc_code') }}
                                                </div>
                                            @endif
                                        </div>

                                    </div>
                                    <div class="col-md-2">
                                        <h6 class="mb-0 font-weight-bold">Sub GL Control Account Title</h6>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="input-group mb-1">
                                            <input type="text" id="sub_gl_acc_code_title" class="form-control"
                                                value="@if (isset($content->sub_gl_acc_code)) {{ $sub_gl_name }} @endif"
                                                disabled>
                                        </div>
                                    </div>

                                </div>

                                <div class="container-fluid">

                                    <div class="col-12">
                                        <h6 class="mb-2 border-bottom py-3 px-2 mt-4 text-white rounded-top"
                                            style="background-color: #16365c;text-align: center !important;
                                                    font-weight: 600 !important;
                                                    font-size: 19px !important;">
                                            Assign Tax Rate to Vendor</h6>
                                    </div>
                                </div>


                                <div class="row mb-2 align-items-center border pt-0 py-2 rounded"
                                    style="border-bottom: 3px solid #16365c !important;">
                                    <div class="col-md-2">
                                        <h6 class="mb-0 font-weight-bold">Head Of Tax Section(Income)</h6>
                                    </div>
                                    @php
                                        if (isset($content)) {
                                            $headsectionincome = DB::table('acc_head_of_tax_section')
                                                ->select('*')
                                                ->where([
                                                    'assign_company' => $content->assign_company,
                                                    'status' => 'Active',
                                                    'type_of_taxation_code' => 'IT01',
                                                ])
                                                ->get();
                                        }
                                    @endphp
                                    <div class="col-md-4">

                                        <div class="input-group mb-1">
                                            <select name="income_code" class="form-select select2"
                                                id="check_head_of_tax_section_income_code"
                                                style="width: 332px !important;">
                                                <option value="" selected>--Select Head Of Tax Section--</option>
                                                @if (isset($content))
                                                    @foreach ($headsectionincome as $item)
                                                        <option value="{{ $item->head_of_tax_section_code }}"
                                                            @if ($item->head_of_tax_section_code == $content->income_code) selected
                                        @php
                                            $headsectionincome_name = $item->head_of_tax_section;
                                            // dd(  $type_name);
                                        @endphp @endif>
                                                            {{ $item->head_of_tax_section }} -
                                                            ({{ $item->head_of_tax_section_code }})
                                                        </option>
                                                    @endforeach
                                                @endif
                                            </select>
                                            <div class="text-danger" id="vendor_business_class_code_error"></div>

                                        </div>
                                        @if ($errors->first('income_code'))
                                            <div class="text-danger">
                                                {{ $errors->first('income_code') }}
                                            </div>
                                        @endif
                                    </div>
                                    <div class="col-md-2">
                                        <h6 class="mb-0 font-weight-bold">Head Of Tax Section (Income) Title</h6>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="input-group mb-1">
                                            <input type="text" id="head_of_tax_section_title"
                                                name="head_of_tax_section_title" class="form-control" disabled
                                                value="@if (isset($content->income_code)) {{ $headsectionincome_name }} @endif">
                                            {{-- <input type="hidden" name="head_of_tax_section_title"
                                                id="head_of_tax_section_title"> --}}
                                        </div>
                                    </div>
                                </div>

                                <div class="row mb-2 align-items-center border pt-0 py-2 rounded"
                                    style="border-bottom: 3px solid #16365c !important;">
                                    <div class="col-md-2">
                                        <h6 class="mb-0 font-weight-bold">Head Of Tax Section(SST)</h6>
                                    </div>
                                    @php
                                        if (isset($content)) {
                                            $headsectionsst = DB::table('acc_head_of_tax_section')
                                                ->select('*')
                                                ->where([
                                                    'assign_company' => $content->assign_company,
                                                    'status' => 'Active',
                                                    'type_of_taxation_code' => 'SST',
                                                ])
                                                ->get();
                                        }
                                    @endphp
                                    <div class="col-md-4">

                                        <div class="input-group mb-1">
                                            <select name="srb_code" class="form-select select2"
                                                id="check_head_of_tax_section_sst_code" style="width: 332px !important;">
                                                <option value="" selected>--Select Head Of Tax Section--</option>
                                                @if (isset($content))
                                                    @foreach ($headsectionsst as $item)
                                                        <option value="{{ $item->head_of_tax_section_code }}"
                                                            @if ($item->head_of_tax_section_code == $content->srb_code) selected
                                    @php
                                        $headsectionsst_name = $item->head_of_tax_section;
                                        // dd(  $headsectionsst_name);
                                    @endphp @endif>
                                                            {{ $item->head_of_tax_section }} -
                                                            ({{ $item->head_of_tax_section_code }})
                                                        </option>
                                                    @endforeach
                                                @endif
                                            </select>
                                            <div class="text-danger" id="vendor_business_class_code_error"></div>

                                        </div>
                                        @if ($errors->first('srb_code'))
                                            <div class="text-danger">
                                                {{ $errors->first('srb_code') }}
                                            </div>
                                        @endif
                                    </div>
                                    <div class="col-md-2">
                                        <h6 class="mb-0 font-weight-bold">Head Of Tax Section (SST) Title</h6>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="input-group mb-1">
                                            <input type="text" id="sst_title" name="sst_title" class="form-control"
                                                disabled
                                                value="@if (isset($content->srb_code)) {{ $headsectionsst_name }} @endif">
                                            {{-- <input type="hidden" name="head_of_tax_section_title"
                                            id="head_of_tax_section_title"> --}}
                                        </div>
                                    </div>
                                </div>

                                <div class="container-fluid">

                                    <div class="col-12">
                                        <h6 class="mb-2 border-bottom py-3 px-2 mt-4 text-white rounded-top"
                                            style="background-color: #16365c;text-align: center !important;
                                                    font-weight: 600 !important;
                                                    font-size: 19px !important;">
                                            CMS FIELDS</h6>
                                    </div>
                                </div>

                                <div class="row mb-2 align-items-center border pt-0 py-2 rounded"
                                    style="border-bottom: 10px solid #16365c !important;">
                                    <div class="col-md-3">
                                        <div class="form-group" id="">
                                            <label style="font-weight: bold;">Select Business Type</label>
                                            <div class="input-group mb-3">
                                                <select name="cms_business_type" id="check_cms_business_type"
                                                    class="form-control select2">
                                                    <option value="">Select</option>
                                                    <option value="REGISTERED FIRM">REGISTERED FIRM</option>
                                                    <option value="BUSINESS INDIVIDUAL">BUSINESS INDIVIDUAL</option>
                                                    <option value="COMPANY">COMPANY</option>
                                                    <option value="AOP">AOP</option>
                                                    <option value="INDIVIDUAL">INDIVIDUAL</option>
                                                    <option value="OTHER INDIVIDUAL">OTHER INDIVIDUAL</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group" id="">
                                            <label style="font-weight: bold;">Select Vendor Type</label>
                                            <div class="input-group mb-3">
                                                <select name="cms_vendor_type" id="check_cms_vendor_type"
                                                    class="form-control select2">
                                                    <option value="">Select</option>
                                                    <option value="CONTRACTOR">CONTRACTOR</option>
                                                    <option value="SERVICE PROVIDER">SERVICE PROVIDER</option>
                                                    <option value="SUPPLIER">SUPPLIER</option>
                                                    <option value="LANDLORD">LANDLORD</option>
                                                    <option value="COMMISSION AGENT">COMMISSION AGENT</option>
                                                    <option value="TRANSPORT PROVIDER">TRANSPORT PROVIDER</option>
                                                    <option value="FUEL PROVIDER">FUEL PROVIDER</option>
                                                    <option value="VISITING">VISITING</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group" id="">
                                            <label style="font-weight: bold;">Select Tax Flag</label>
                                            <div class="input-group mb-3">
                                                <select name="tax_flag" id="check_tax_flag" class="form-control select2">
                                                    <option value="N">No</option>
                                                    <option value="Y">Yes</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <button id="submitBtn" type="submit"
                                    class="btn btn-success mr-2 mt-3 mb-4">Submit</button>
                            </form>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('script')

    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.11.6/css/jquery.dataTables.min.css">

    <!-- DataTables JS -->
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.11.6/js/jquery.dataTables.min.js">
    </script>

    <!-- DataTables Buttons CSS -->
    <link rel="stylesheet" type="text/css"
        href="https://cdn.datatables.net/buttons/2.1.0/css/buttons.dataTables.min.css">

    <!-- DataTables Buttons JS -->
    <script type="text/javascript" charset="utf8"
        src="https://cdn.datatables.net/buttons/2.1.0/js/dataTables.buttons.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js">
    </script>

    <script>
        $(document).ready(function() {
            var dataTable = $('#employeeTable').DataTable({
                dom: 'Blfrtip',
            });

        });
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const errorAlert = document.getElementById('errorAlert');
            if (errorAlert) {
                setTimeout(() => {
                    errorAlert.style.display = 'none';
                }, 15000);
            }
        });

        $('#check_head_of_tax_section_sst_code').change(function() {
            var selectedOption = $(this).find(':selected');
            var groupTitlesst = selectedOption.text().trim().split('-')[0].trim();
            $('#sst_title').val(groupTitlesst).prop('disabled', true);
        });

        $("#check_company_code").change(function(e) {
            e.preventDefault();
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            var company_code = $(this).val();
            var head_of_vendor_code = $('#check_head_of_vendor_code').val();
            var group_of_vendor_code = $('#check_group_of_vendor_code').val();
            var vendor_type_code = $('#check_vendor_type_code').val();
            var vendor_business_class_code = $('#check_vendor_business_class_code').val();
            var vendor_company_name = $('#check_vendor_company_name').val();
            var owner_name = $('#check_owner_name').val();
            var owner_cnic_number = $('#check_owner_cnic_number').val();
            var passport_number = $('#check_passport_number').val();
            var ntn_number = $('#check_ntn_number').val();
            var ftn_number = $('#check_ftn_number').val();
            var gst_number = $('#check_gst_number').val();
            var sst_number = $('#check_sst_number').val();
            var weboc_registration_number = $('#check_weboc_registration_number').val();
            var office_phone_number = $('#check_office_phone_number').val();
            var mobile_number = $('#check_mobile_number').val();
            var fax_number = $('#check_fax_number').val();
            var email_address = $('#check_email_address').val();
            var country_name = $('#check_country_name').val();
            var province_name = $('#check_province_name').val();
            var city_name = $('#check_city_name').val();
            var address = $('#check_address').val();
            var other_information = $('#check_other_information').val();
            var bank_title = $('#check_bank_title').val();
            var iban_number = $('#check_iban_number').val();
            var bank_acc_number = $('#check_bank_acc_number').val();
            var sub_gl_acc_code = $('#check_sub_gl_acc_code').val();
            var head_of_tax_section_income_code = $('#check_head_of_tax_section_income_code').val();
            var head_of_tax_section_sst_code = $('#check_head_of_tax_section_sst_code').val();

            $.ajax({
                url: "{{ url('/acc/createvendorsandprofile/get-companytitlebyid') }}",
                method: "POST",
                data: {
                    'company_code': company_code,
                    'head_of_vendor_code': head_of_vendor_code,
                    'group_of_vendor_code': group_of_vendor_code,
                    'vendor_type_code': vendor_type_code,
                    'vendor_business_class_code': vendor_business_class_code,
                    'vendor_company_name': vendor_company_name,
                    'owner_name': owner_name,
                    'owner_cnic_number': owner_cnic_number,
                    'passport_number': passport_number,
                    'ntn_number': ntn_number,
                    'ftn_number': ftn_number,
                    'gst_number': gst_number,
                    'sst_number': sst_number,
                    'weboc_registration_number': weboc_registration_number,
                    'office_phone_number': office_phone_number,
                    'mobile_number': mobile_number,
                    'fax_number': fax_number,
                    'email_address': email_address,
                    'country_name': country_name,
                    'province_name': province_name,
                    'city_name': city_name,
                    'address': address,
                    'other_information': other_information,
                    'bank_title': bank_title,
                    'iban_number': iban_number,
                    'bank_acc_number': bank_acc_number,
                    'sub_gl_acc_code': sub_gl_acc_code,
                    'head_of_tax_section_income_code': head_of_tax_section_income_code,
                    'head_of_tax_section_sst_code': head_of_tax_section_sst_code
                },
                success: function(data) {
                    console.log(data.response)
                    $('#company_title').val(data.response.company_title);
                    $("#check_head_of_vendor_code").html(data.response.headofvendor_dropdown);
                    $("#check_group_of_vendor_code").html(data.response.groupofvendor_dropdown);
                    $("#check_vendor_type_code").html(data.response.vendortype_dropdown);
                    $("#check_vendor_business_class_code").html(data.response
                        .vendorbusinessclass_dropdown);
                    $("#check_country_name").html(data.response.countryname_dropdown);
                    $("#check_province_name").html(data.response.provincename_dropdown);
                    $("#check_city_name").html(data.response.cityname_dropdown);
                    $("#check_bank_code").html(data.response.bank_dropdown);
                    $("#check_sub_gl_acc_code").html(data.response.subglacc_dropdown);
                    $("#check_head_of_tax_section_income_code").html(data.response
                        .headoftaxsection_dropdown);
                    $("#check_head_of_tax_section_sst_code").html(data.response
                        .headoftaxsection_sst_dropdown);
                    $('#head_of_vendor_title').val('');
                    $('#head_of_tax_section_title').val('');
                    $('#head_of_tax_section_sst_title').val('');
                    $('#group_of_vendor_title').val('');
                    $('#vendor_type_code_title').val('');
                    $('#vendor_business_class_code_title').val('');
                    $('#bank_name_title').val('');
                    $('#sub_gl_acc_code_title').val('');
                    var initialSelectedText = $('#check_sub_gl_acc_code').find('option:selected').text()
                        .split(' - ')[0]; // Extract text before ' - '
                    $('#sub_gl_acc_code_title').val(initialSelectedText);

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

        $('#check_head_of_tax_section_income_code').change(function() {
            var selectedOption = $(this).find(':selected');
            var groupTitle = selectedOption.text().trim().split('-')[0].trim();
            $('#head_of_tax_section_title').val(groupTitle).prop('disabled', true);
        });


        $("#check_bank_code").change(function(e) {
            e.preventDefault();
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            var bankcode = $(this).val();

            $.ajax({
                url: "{{ url('/acc/createvendorsandprofile/get-bankheadofficetitlebyid') }}",
                method: "POST",
                data: {
                    'bankcode': bankcode,
                },
                success: function(data) {
                    $('#check_bank_title').val(data.response.bank_title);
                    $('#check_bank_title2').val(data.response.bank_title);
                }
            });
        })

        //Get Head Of Vendor code and check duplicate
        $("#check_head_of_vendor_code").change(function(e) {
            e.preventDefault();
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            var company_code = $('#check_company_code').val();
            var head_of_vendor_code = $('#check_head_of_vendor_code').val();
            var group_of_vendor_code = $('#check_group_of_vendor_code').val();
            var vendor_type_code = $('#check_vendor_type_code').val();
            var vendor_business_class_code = $('#check_vendor_business_class_code').val();
            var vendor_company_name = $('#check_vendor_company_name').val();
            var owner_name = $('#check_owner_name').val();
            var owner_cnic_number = $('#check_owner_cnic_number').val();
            var passport_number = $('#check_passport_number').val();
            var ntn_number = $('#check_ntn_number').val();
            var ftn_number = $('#check_ftn_number').val();
            var gst_number = $('#check_gst_number').val();
            var sst_number = $('#check_sst_number').val();
            var weboc_registration_number = $('#check_weboc_registration_number').val();
            var office_phone_number = $('#check_office_phone_number').val();
            var mobile_number = $('#check_mobile_number').val();
            var fax_number = $('#check_fax_number').val();
            var email_address = $('#check_email_address').val();
            var country_name = $('#check_country_name').val();
            var province_name = $('#check_province_name').val();
            var city_name = $('#check_city_name').val();
            var address = $('#check_address').val();
            var other_information = $('#check_other_information').val();
            var bank_title = $('#check_bank_title').val();
            var iban_number = $('#check_iban_number').val();
            var bank_acc_number = $('#check_bank_acc_number').val();
            var sub_gl_acc_code = $('#check_sub_gl_acc_code').val();
            var head_of_tax_section_income_code = $('#check_head_of_tax_section_income_code').val();
            var head_of_tax_section_sst_code = $('#check_head_of_tax_section_sst_code').val();
            $.ajax({
                url: "{{ url('/acc/createvendorsandprofile/get-headofvendordata') }}",
                method: "POST",
                data: {
                    'company_code': company_code,
                    'head_of_vendor_code': head_of_vendor_code,
                    'group_of_vendor_code': group_of_vendor_code,
                    'vendor_type_code': vendor_type_code,
                    'vendor_business_class_code': vendor_business_class_code,
                    'vendor_company_name': vendor_company_name,
                    'owner_name': owner_name,
                    'owner_cnic_number': owner_cnic_number,
                    'passport_number': passport_number,
                    'ntn_number': ntn_number,
                    'ftn_number': ftn_number,
                    'gst_number': gst_number,
                    'sst_number': sst_number,
                    'weboc_registration_number': weboc_registration_number,
                    'office_phone_number': office_phone_number,
                    'mobile_number': mobile_number,
                    'fax_number': fax_number,
                    'email_address': email_address,
                    'country_name': country_name,
                    'province_name': province_name,
                    'city_name': city_name,
                    'address': address,
                    'other_information': other_information,
                    'bank_title': bank_title,
                    'iban_number': iban_number,
                    'bank_acc_number': bank_acc_number,
                    'sub_gl_acc_code': sub_gl_acc_code,
                    'head_of_tax_section_income_code': head_of_tax_section_income_code,
                    'head_of_tax_section_sst_code': head_of_tax_section_sst_code,

                },
                success: function(data) {
                    $('#head_of_vendor_title').val(data.response.headofvendor_title);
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


        //Get Group Of Vendor code and check duplicate
        $("#check_group_of_vendor_code").change(function(e) {
            e.preventDefault();
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            var company_code = $('#check_company_code').val();
            var head_of_vendor_code = $('#check_head_of_vendor_code').val();
            var group_of_vendor_code = $('#check_group_of_vendor_code').val();
            var vendor_type_code = $('#check_vendor_type_code').val();
            var vendor_business_class_code = $('#check_vendor_business_class_code').val();
            var vendor_company_name = $('#check_vendor_company_name').val();
            var owner_name = $('#check_owner_name').val();
            var owner_cnic_number = $('#check_owner_cnic_number').val();
            var passport_number = $('#check_passport_number').val();
            var ntn_number = $('#check_ntn_number').val();
            var ftn_number = $('#check_ftn_number').val();
            var gst_number = $('#check_gst_number').val();
            var sst_number = $('#check_sst_number').val();
            var weboc_registration_number = $('#check_weboc_registration_number').val();
            var office_phone_number = $('#check_office_phone_number').val();
            var mobile_number = $('#check_mobile_number').val();
            var fax_number = $('#check_fax_number').val();
            var email_address = $('#check_email_address').val();
            var country_name = $('#check_country_name').val();
            var province_name = $('#check_province_name').val();
            var city_name = $('#check_city_name').val();
            var address = $('#check_address').val();
            var other_information = $('#check_other_information').val();
            var bank_title = $('#check_bank_title').val();
            var iban_number = $('#check_iban_number').val();
            var bank_acc_number = $('#check_bank_acc_number').val();
            var sub_gl_acc_code = $('#check_sub_gl_acc_code').val();
            var head_of_tax_section_income_code = $('#check_head_of_tax_section_income_code').val();
            var head_of_tax_section_sst_code = $('#check_head_of_tax_section_sst_code').val();
            $.ajax({
                url: "{{ url('/acc/createvendorsandprofile/get-groupofvendordata') }}",
                method: "POST",
                data: {
                    'company_code': company_code,
                    'head_of_vendor_code': head_of_vendor_code,
                    'group_of_vendor_code': group_of_vendor_code,
                    'vendor_type_code': vendor_type_code,
                    'vendor_business_class_code': vendor_business_class_code,
                    'vendor_company_name': vendor_company_name,
                    'owner_name': owner_name,
                    'owner_cnic_number': owner_cnic_number,
                    'passport_number': passport_number,
                    'ntn_number': ntn_number,
                    'ftn_number': ftn_number,
                    'gst_number': gst_number,
                    'sst_number': sst_number,
                    'weboc_registration_number': weboc_registration_number,
                    'office_phone_number': office_phone_number,
                    'mobile_number': mobile_number,
                    'fax_number': fax_number,
                    'email_address': email_address,
                    'country_name': country_name,
                    'province_name': province_name,
                    'city_name': city_name,
                    'address': address,
                    'other_information': other_information,
                    'bank_title': bank_title,
                    'iban_number': iban_number,
                    'bank_acc_number': bank_acc_number,
                    'sub_gl_acc_code': sub_gl_acc_code,
                    'head_of_tax_section_income_code': head_of_tax_section_income_code,
                    'head_of_tax_section_sst_code': head_of_tax_section_sst_code,

                },
                success: function(data) {
                    $('#group_of_vendor_title').val(data.response.groupofvendor_title);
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

        //Get Vendor Type code and check duplicate
        $("#check_vendor_type_code").change(function(e) {
            e.preventDefault();
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            var company_code = $('#check_company_code').val();
            var head_of_vendor_code = $('#check_head_of_vendor_code').val();
            var group_of_vendor_code = $('#check_group_of_vendor_code').val();
            var vendor_type_code = $('#check_vendor_type_code').val();
            var vendor_business_class_code = $('#check_vendor_business_class_code').val();
            var vendor_company_name = $('#check_vendor_company_name').val();
            var owner_name = $('#check_owner_name').val();
            var owner_cnic_number = $('#check_owner_cnic_number').val();
            var passport_number = $('#check_passport_number').val();
            var ntn_number = $('#check_ntn_number').val();
            var ftn_number = $('#check_ftn_number').val();
            var gst_number = $('#check_gst_number').val();
            var sst_number = $('#check_sst_number').val();
            var weboc_registration_number = $('#check_weboc_registration_number').val();
            var office_phone_number = $('#check_office_phone_number').val();
            var mobile_number = $('#check_mobile_number').val();
            var fax_number = $('#check_fax_number').val();
            var email_address = $('#check_email_address').val();
            var country_name = $('#check_country_name').val();
            var province_name = $('#check_province_name').val();
            var city_name = $('#check_city_name').val();
            var address = $('#check_address').val();
            var other_information = $('#check_other_information').val();
            var bank_title = $('#check_bank_title').val();
            var iban_number = $('#check_iban_number').val();
            var bank_acc_number = $('#check_bank_acc_number').val();
            var sub_gl_acc_code = $('#check_sub_gl_acc_code').val();
            var head_of_tax_section_income_code = $('#check_head_of_tax_section_income_code').val();
            var head_of_tax_section_sst_code = $('#check_head_of_tax_section_sst_code').val();
            $.ajax({
                url: "{{ url('/acc/createvendorsandprofile/get-vendortypedata') }}",
                method: "POST",
                data: {
                    'company_code': company_code,
                    'head_of_vendor_code': head_of_vendor_code,
                    'group_of_vendor_code': group_of_vendor_code,
                    'vendor_type_code': vendor_type_code,
                    'vendor_business_class_code': vendor_business_class_code,
                    'vendor_company_name': vendor_company_name,
                    'owner_name': owner_name,
                    'owner_cnic_number': owner_cnic_number,
                    'passport_number': passport_number,
                    'ntn_number': ntn_number,
                    'ftn_number': ftn_number,
                    'gst_number': gst_number,
                    'sst_number': sst_number,
                    'weboc_registration_number': weboc_registration_number,
                    'office_phone_number': office_phone_number,
                    'mobile_number': mobile_number,
                    'fax_number': fax_number,
                    'email_address': email_address,
                    'country_name': country_name,
                    'province_name': province_name,
                    'city_name': city_name,
                    'address': address,
                    'other_information': other_information,
                    'bank_title': bank_title,
                    'iban_number': iban_number,
                    'bank_acc_number': bank_acc_number,
                    'sub_gl_acc_code': sub_gl_acc_code,
                    'head_of_tax_section_income_code': head_of_tax_section_income_code,
                    'head_of_tax_section_sst_code': head_of_tax_section_sst_code,
                },
                success: function(data) {
                    $('#vendor_type_code_title').val(data.response.vendortype_title);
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


        $("#check_vendor_business_class_code").change(function(e) {
            e.preventDefault();
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            var company_code = $('#check_company_code').val();
            var head_of_vendor_code = $('#check_head_of_vendor_code').val();
            var group_of_vendor_code = $('#check_group_of_vendor_code').val();
            var vendor_type_code = $('#check_vendor_type_code').val();
            var vendor_business_class_code = $('#check_vendor_business_class_code').val();
            var vendor_company_name = $('#check_vendor_company_name').val();
            var owner_name = $('#check_owner_name').val();
            var owner_cnic_number = $('#check_owner_cnic_number').val();
            var passport_number = $('#check_passport_number').val();
            var ntn_number = $('#check_ntn_number').val();
            var ftn_number = $('#check_ftn_number').val();
            var gst_number = $('#check_gst_number').val();
            var sst_number = $('#check_sst_number').val();
            var weboc_registration_number = $('#check_weboc_registration_number').val();
            var office_phone_number = $('#check_office_phone_number').val();
            var mobile_number = $('#check_mobile_number').val();
            var fax_number = $('#check_fax_number').val();
            var email_address = $('#check_email_address').val();
            var country_name = $('#check_country_name').val();
            var province_name = $('#check_province_name').val();
            var city_name = $('#check_city_name').val();
            var address = $('#check_address').val();
            var other_information = $('#check_other_information').val();
            var bank_title = $('#check_bank_title').val();
            var iban_number = $('#check_iban_number').val();
            var bank_acc_number = $('#check_bank_acc_number').val();
            var sub_gl_acc_code = $('#check_sub_gl_acc_code').val();
            var head_of_tax_section_income_code = $('#check_head_of_tax_section_income_code').val();
            var head_of_tax_section_sst_code = $('#check_head_of_tax_section_sst_code').val();
            $.ajax({
                url: "{{ url('/acc/createvendorsandprofile/get-vendorbusinessclassdata') }}",
                method: "POST",
                data: {
                    'company_code': company_code,
                    'head_of_vendor_code': head_of_vendor_code,
                    'group_of_vendor_code': group_of_vendor_code,
                    'vendor_type_code': vendor_type_code,
                    'vendor_business_class_code': vendor_business_class_code,
                    'vendor_company_name': vendor_company_name,
                    'owner_name': owner_name,
                    'owner_cnic_number': owner_cnic_number,
                    'passport_number': passport_number,
                    'ntn_number': ntn_number,
                    'ftn_number': ftn_number,
                    'gst_number': gst_number,
                    'sst_number': sst_number,
                    'weboc_registration_number': weboc_registration_number,
                    'office_phone_number': office_phone_number,
                    'mobile_number': mobile_number,
                    'fax_number': fax_number,
                    'email_address': email_address,
                    'country_name': country_name,
                    'province_name': province_name,
                    'city_name': city_name,
                    'address': address,
                    'other_information': other_information,
                    'bank_title': bank_title,
                    'iban_number': iban_number,
                    'bank_acc_number': bank_acc_number,
                    'sub_gl_acc_code': sub_gl_acc_code,
                    'head_of_tax_section_income_code': head_of_tax_section_income_code,
                    'head_of_tax_section_sst_code': head_of_tax_section_sst_code,
                },
                success: function(data) {
                    $('#vendor_business_class_code_title').val(data.response.vendorbusinessclass_title);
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


        // $("#check_bank_title").change(function(e) {
        //     e.preventDefault();
        //     $.ajaxSetup({
        //         headers: {
        //             'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        //         }
        //     });
        //     var company_code = $('#check_company_code').val();
        //     var head_of_vendor_code = $('#check_head_of_vendor_code').val();
        //     var group_of_vendor_code = $('#check_group_of_vendor_code').val();
        //     var vendor_type_code = $('#check_vendor_type_code').val();
        //     var vendor_business_class_code = $('#check_vendor_business_class_code').val();
        //     var vendor_company_name = $('#check_vendor_company_name').val();
        //     var owner_name = $('#check_owner_name').val();
        //     var owner_cnic_number = $('#check_owner_cnic_number').val();
        //     var passport_number = $('#check_passport_number').val();
        //     var ntn_number = $('#check_ntn_number').val();
        //     var ftn_number = $('#check_ftn_number').val();
        //     var gst_number = $('#check_gst_number').val();
        //     var sst_number = $('#check_sst_number').val();
        //     var weboc_registration_number = $('#check_weboc_registration_number').val();
        //     var office_phone_number = $('#check_office_phone_number').val();
        //     var mobile_number = $('#check_mobile_number').val();
        //     var fax_number = $('#check_fax_number').val();
        //     var email_address = $('#check_email_address').val();
        //     var country_name = $('#check_country_name').val();
        //     var province_name = $('#check_province_name').val();
        //     var city_name = $('#check_city_name').val();
        //     var address = $('#check_address').val();
        //     var other_information = $('#check_other_information').val();
        //     var bank_title = $('#check_bank_title').val();
        //     var iban_number = $('#check_iban_number').val();
        //     var bank_acc_number = $('#check_bank_acc_number').val();
        //     var sub_gl_acc_code = $('#check_sub_gl_acc_code').val();

        //     $.ajax({
        //         url: "{{ url('/acc/createvendorsandprofile/get-bankdata') }}",
        //         method: "POST",
        //         data: {
        //             'company_code': company_code,
        //             'head_of_vendor_code': head_of_vendor_code,
        //             'group_of_vendor_code': group_of_vendor_code,
        //             'vendor_type_code': vendor_type_code,
        //             'vendor_business_class_code': vendor_business_class_code,
        //             'vendor_company_name': vendor_company_name,
        //             'owner_name': owner_name,
        //             'owner_cnic_number': owner_cnic_number,
        //             'passport_number': passport_number,
        //             'ntn_number': ntn_number,
        //             'ftn_number': ftn_number,
        //             'gst_number': gst_number,
        //             'sst_number': sst_number,
        //             'weboc_registration_number': weboc_registration_number,
        //             'office_phone_number': office_phone_number,
        //             'mobile_number': mobile_number,
        //             'fax_number': fax_number,
        //             'email_address': email_address,
        //             'country_name': country_name,
        //             'province_name': province_name,
        //             'city_name': city_name,
        //             'address': address,
        //             'other_information': other_information,
        //             'bank_title': bank_title,
        //             'iban_number': iban_number,
        //             'bank_acc_number': bank_acc_number,
        //             'sub_gl_acc_code': sub_gl_acc_code,

        //         },
        //         success: function(data) {
        //             $('#bank_name_title').val(data.response.bankname_title);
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

        //Get Sub GL ACC by code and check duplicate
        $("#check_sub_gl_acc_code").change(function(e) {
            e.preventDefault();
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            var company_code = $('#check_company_code').val();
            var head_of_vendor_code = $('#check_head_of_vendor_code').val();
            var group_of_vendor_code = $('#check_group_of_vendor_code').val();
            var vendor_type_code = $('#check_vendor_type_code').val();
            var vendor_business_class_code = $('#check_vendor_business_class_code').val();
            var vendor_company_name = $('#check_vendor_company_name').val();
            var owner_name = $('#check_owner_name').val();
            var owner_cnic_number = $('#check_owner_cnic_number').val();
            var passport_number = $('#check_passport_number').val();
            var ntn_number = $('#check_ntn_number').val();
            var ftn_number = $('#check_ftn_number').val();
            var gst_number = $('#check_gst_number').val();
            var sst_number = $('#check_sst_number').val();
            var weboc_registration_number = $('#check_weboc_registration_number').val();
            var office_phone_number = $('#check_office_phone_number').val();
            var mobile_number = $('#check_mobile_number').val();
            var fax_number = $('#check_fax_number').val();
            var email_address = $('#check_email_address').val();
            var country_name = $('#check_country_name').val();
            var province_name = $('#check_province_name').val();
            var city_name = $('#check_city_name').val();
            var address = $('#check_address').val();
            var other_information = $('#check_other_information').val();
            var bank_title = $('#check_bank_title').val();
            var iban_number = $('#check_iban_number').val();
            var bank_acc_number = $('#check_bank_acc_number').val();
            var sub_gl_acc_code = $('#check_sub_gl_acc_code').val();
            var head_of_tax_section_income_code = $('#check_head_of_tax_section_income_code').val();
            var head_of_tax_section_sst_code = $('#check_head_of_tax_section_sst_code').val();
            $.ajax({
                url: "{{ url('/acc/createvendorsandprofile/get-subglaccdata') }}",
                method: "POST",
                data: {
                    'company_code': company_code,
                    'head_of_vendor_code': head_of_vendor_code,
                    'group_of_vendor_code': group_of_vendor_code,
                    'vendor_type_code': vendor_type_code,
                    'vendor_business_class_code': vendor_business_class_code,
                    'vendor_company_name': vendor_company_name,
                    'owner_name': owner_name,
                    'owner_cnic_number': owner_cnic_number,
                    'passport_number': passport_number,
                    'ntn_number': ntn_number,
                    'ftn_number': ftn_number,
                    'gst_number': gst_number,
                    'sst_number': sst_number,
                    'weboc_registration_number': weboc_registration_number,
                    'office_phone_number': office_phone_number,
                    'mobile_number': mobile_number,
                    'fax_number': fax_number,
                    'email_address': email_address,
                    'country_name': country_name,
                    'province_name': province_name,
                    'city_name': city_name,
                    'address': address,
                    'other_information': other_information,
                    'bank_title': bank_title,
                    'iban_number': iban_number,
                    'bank_acc_number': bank_acc_number,
                    'sub_gl_acc_code': sub_gl_acc_code,
                    'head_of_tax_section_income_code': head_of_tax_section_income_code,
                    'head_of_tax_section_sst_code': head_of_tax_section_sst_code,
                },
                success: function(data) {
                    $('#sub_gl_acc_code_title').val(data.response.sub_gl_acc_code_title);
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


        $('#check_vendor_company_name').keyup(function(e) {
            checkduplicatedata();
        });

        $('#check_owner_name').keyup(function(e) {
            checkduplicatedata();
        });

        $('#check_owner_cnic_number').keyup(function(e) {
            checkduplicatedata();
        });

        $('#check_passport_number').keyup(function(e) {
            checkduplicatedata();
        });

        $('#check_ntn_number').keyup(function(e) {
            checkduplicatedata();
        });

        $('#check_ftn_number').keyup(function(e) {
            checkduplicatedata();
        });

        $('#check_gst_number').keyup(function(e) {
            checkduplicatedata();
        });

        $('#check_sst_number').keyup(function(e) {
            checkduplicatedata();
        });

        $('#check_weboc_registration_number').keyup(function(e) {
            checkduplicatedata();
        });

        $('#check_office_phone_number').keyup(function(e) {
            checkduplicatedata();
        });

        $('#check_mobile_number').keyup(function(e) {
            checkduplicatedata();
        });

        $('#check_fax_number').keyup(function(e) {
            checkduplicatedata();
        });

        $('#check_province_name').on('select2:select', function(e) {
            checkduplicatedata();
        });

        $('#check_country_name').on('select2:select', function(e) {
            checkduplicatedata();
        });

        $('#check_city_name').on('select2:select', function(e) {
            checkduplicatedata();
        });

        $('#check_email_address').keyup(function(e) {
            checkduplicatedata();
        });

        $('#check_address').keyup(function(e) {
            checkduplicatedata();
        });

        $('#check_other_information').keyup(function(e) {
            checkduplicatedata();
        });

        $('#check_iban_number').keyup(function(e) {
            checkduplicatedata();
        });

        $('#check_bank_acc_number').keyup(function(e) {
            checkduplicatedata();
        });

        //         $('#check_bank_acc_number').on('select2:select select2:unselect', function(e) {
        //     checkduplicatedata();
        // });


        function checkduplicatedata() {

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            var company_code = $('#check_company_code').val();
            var head_of_vendor_code = $('#check_head_of_vendor_code').val();
            var group_of_vendor_code = $('#check_group_of_vendor_code').val();
            var vendor_type_code = $('#check_vendor_type_code').val();
            var vendor_business_class_code = $('#check_vendor_business_class_code').val();
            var vendor_company_name = $('#check_vendor_company_name').val();
            var owner_name = $('#check_owner_name').val();
            var owner_cnic_number = $('#check_owner_cnic_number').val();
            var passport_number = $('#check_passport_number').val();
            var ntn_number = $('#check_ntn_number').val();
            var ftn_number = $('#check_ftn_number').val();
            var gst_number = $('#check_gst_number').val();
            var sst_number = $('#check_sst_number').val();
            var weboc_registration_number = $('#check_weboc_registration_number').val();
            var office_phone_number = $('#check_office_phone_number').val();
            var mobile_number = $('#check_mobile_number').val();
            var fax_number = $('#check_fax_number').val();
            var email_address = $('#check_email_address').val();
            var country_name = $('#check_country_name').val();
            var province_name = $('#check_province_name').val();
            var city_name = $('#check_city_name').val();
            var address = $('#check_address').val();
            var other_information = $('#check_other_information').val();
            var bank_title = $('#check_bank_title').val();
            var iban_number = $('#check_iban_number').val();
            var bank_acc_number = $('#check_bank_acc_number').val();
            var sub_gl_acc_code = $('#check_sub_gl_acc_code').val();
            var head_of_tax_section_income_code = $('#check_head_of_tax_section_income_code').val();
            var head_of_tax_section_sst_code = $('#check_head_of_tax_section_sst_code').val();
            $.ajax({
                url: "{{ url('/acc/createvendorsandprofile/check-duplicatedata') }}",
                method: "POST",
                data: {
                    'company_code': company_code,
                    'head_of_vendor_code': head_of_vendor_code,
                    'group_of_vendor_code': group_of_vendor_code,
                    'vendor_type_code': vendor_type_code,
                    'vendor_business_class_code': vendor_business_class_code,
                    'vendor_company_name': vendor_company_name,
                    'owner_name': owner_name,
                    'owner_cnic_number': owner_cnic_number,
                    'passport_number': passport_number,
                    'ntn_number': ntn_number,
                    'ftn_number': ftn_number,
                    'gst_number': gst_number,
                    'sst_number': sst_number,
                    'weboc_registration_number': weboc_registration_number,
                    'office_phone_number': office_phone_number,
                    'mobile_number': mobile_number,
                    'fax_number': fax_number,
                    'email_address': email_address,
                    'country_name': country_name,
                    'province_name': province_name,
                    'city_name': city_name,
                    'address': address,
                    'other_information': other_information,
                    'bank_title': bank_title,
                    'iban_number': iban_number,
                    'bank_acc_number': bank_acc_number,
                    'sub_gl_acc_code': sub_gl_acc_code,
                    'head_of_tax_section_income_code': head_of_tax_section_income_code,
                    'head_of_tax_section_sst_code': head_of_tax_section_sst_code,

                },
                success: function(data) {
                    if (data.response.duplicate_error == 1) {
                        $('#duplicate_error').show();
                        $('#submitBtn').attr('disabled', true);
                    } else {
                        $('#duplicate_error').hide();
                        $('#submitBtn').attr('disabled', false);
                    }
                }
            });
        }
        $(".alert-success").delay(2000).slideUp(300);
    </script>
@endsection
