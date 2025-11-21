@extends('layout.finance_main')
@section('title', 'Petty Cash Voucher')

@section('main')

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11">
    <link href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css" rel="stylesheet">
    </head>
    </head>

    <style>
        div#ui-datepicker-div {
            width: 350px;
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

        /* button.btn.btn-info {
                                                                                                                                    padding-left: 9.2px;
                                                                                                                                    padding-right: 9px;
                                                                                                                                } */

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
            background-color: #000000;
            border-color: #000000;
        }

        button:disabled,
        button[disabled] {
            background-color: #bfbebed0;
            border-color: #bfbebed0;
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
            font-size: 12px;
            border-collapse
        }

        tbody tr td {
            font-size: 12px;
        }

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
            top: 10px;
            right: 15px;
            color: #aaa;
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

        table thead tr th {
            background: #333f4f;
            color: #fff;
            /* position: sticky; */
            top: 0;
            z-index: 1;
        }

        tbody tr td {
            border: 2px solid #333F4F !important;
        }
    </style>

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            {{-- <h4 class="text-themecolor">Letter Of Indent</h4> --}}
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item active">Petty Cash Voucher</li>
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
                <h2 class="text-center title" style="font-weight: 700;">ACCOUNTING MANAGEMENT SYSTEM</h2>
                <h3 class="text-center title font-weight-bold">HAMDARD UNIVERSITY</h3>
                <h3 class="text-center title font-weight-bold">Petty Cash Voucher</h3>
            </div>
            @php
               
                if(isset($content))
                {
                    $pcv_no = $content->pcv_no;
                }
                else{
                    $pcv_no = '';
                }
            @endphp
            {{-- container --}}

            <div class="">

                <form id="petty_cash_voucher" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="loader"></div>
                    <div class="nav nav-tabs" id="nav-tab" role="tablist"
                        style="gap: 3px; display: grid !important; grid-template-columns: 1fr 1fr 1fr 1fr 1fr 1fr 1fr !important;  border-block-start: 2px solid #343a40; padding-top: 10px; padding-bottom: 2%;">
                        
                        @if (isset($content))
                        <button id="update" class="btn btn-primary">Update</button>
                           
                            @else
                            <a href="{{ route('pettyCashVoucher-create') }}" class="nav-item nav-link  button">Create New</a>
                        <button id="save"  class="btn btn-primary">Save</button>

                            {{-- <button type="button" id="print" onclick="print_pdf({{ $pcv_no }})"
                            class="btn btn-primary" disabled>Print</button> --}}
                        @endif
                        
                        <a  href="{{route('pettyCashVoucher-list')}}" class="btn btn-primary">@if (isset($content))
                            Back
                            @else
                            Listing
                        @endif</a>
                    </div>
                    
                    <div id="fileModal" class="modal">
                        <div class="modal-content">
                            <span class="close" onclick="closeModal()">&times;</span>
                            <div id="fileViewer"></div>
                        </div>
                    </div>
                    
                    <input type="hidden" name="saved_as" id="saved_as" value=''>
                    <input type="hidden" name="total_amount" id="total_amount" value='@if (isset($content->total_amount))
                      {{$content->total_amount  }}
                      @else
                      0
                    @endif'>

                    <div class="form">
                        <div class="container mb-3 justify-content-center border pt-0 py-2 rounded row-with-shadow"
                            style="border-inline: 9px solid #16365c !important; }">     
                            <div class="row justify-content-center align-items-center g-2">

                                <div class="col-md-4">
                                    <div class="form-group">

                                        <label class="mb-0 font-weight-bold submitted">PCV No.</label>

                                        <div class="input-group mb-0 form-input ">
                                            <input type="text" class="form-control custom-placeholder submitted"
                                                placeholder="Auto generated No" name="pcv_no" value="{{$pcv_no}}" readonly
                                                id="form-input" style="border: 2px solid #c1c1c1;height: 32px !important;">
                                        </div>
                                    </div>
                                </div>
                              
                                @php
                                    use Carbon\Carbon;
                                @endphp
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="mb-0 font-weight-bold">Date :</label>
                                        <div class="input-group mb-0 form-input ">
                                            @if(isset($content))
                                            <strong>{{Carbon::parse($content->pcv_date)->format('d-m-Y')}}</strong>
                                            @else
                                            <input type="date" name="date" id="" placeholder="Date"
                                            class="form-control submitted" value=""
                                            style="height: 32px !important;">
                                            <div class="input-group-append">
                                                <span class="input-group-text" id="calendar-icon"><i
                                                        class="fas fa-calendar"></i></span>
                                            </div>
                                            @endif
                                         
                                            
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Company Code Row -->
                        <div class="row mb-2 align-items-center border py-2 rounded row-with-shadow"
                            style="
                        /* border: 3px solid; */
                        border-block: 9px solid #16365c !important;">
                            <div class="col-sm-2" style="text-align: right;">
                                <h6 class="mb-0 font-weight-bold">Company</h6>
                            </div>

                            <div class="col-md-2">
                                @php
                                    $company_list = DB::select('select * from acc_companies');
                                @endphp
                                <select name="assign_company" id="check_assign_company"
                                    class="form-control form_wrapper select2 submitted">
                                    <option value="" selected>Select</option>
                                    @foreach ($companies as $item)
                                        <option value="{{ $item->company_code }}" @if(isset($content)) @if ($item->company_code == $content->company_code)
                                            selected
                                        @endif  @endif>
                                            {{ $item->company_code }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-sm-8">
                                <input type="text" style="text-align: left;" placeholder="Company Title"
                                    id="company_title" class="form-control" value="@if(isset($content)) {{$content->company_name}}  @endif" disabled>
                            </div>

                            <div class="col-sm-2">
                                <h6 class="mb-0 font-weight-bold" style="text-align: right;">Project</h6>
                            </div>

                            <div class="col-sm-2">
                                
                                <select name="assign_project" id="check_assign_project"
                                    class="form-control form_wrapper select2 submitted @if(!isset($content)) disabled  @endif">
                                    <option value="" selected>Select</option>
                                    @if(isset($content))
                                     @foreach ($projects as $item)
                                    <option value="{{$item->project_code}}" @if($item->project_code ==  $content->project_code)
                                       selected 
                                    @endif>{{$item->project_code}}</option>
                                          
                                     @endforeach
                                    @endif
                                </select>
                            </div>

                            <div class="col-sm-8">
                                <input type="text" style="text-align: start;" placeholder="Project Title"
                                    id="project_title" class="form-control" value="@if(isset($content)) {{$content->project_name}}  @endif" readonly disabled>
                            </div>

                            <div class="col-sm-2">
                                <h6 class="mb-0 font-weight-bold" style="text-align: right;">Institue / Operating Unite
                                </h6>
                            </div>

                            <div class="col-sm-2">
                                <select name="assign_institute" id="check_assign_institute"
                                    class="form-control form_wrapper select2 submitted">
                                    <option value="" selected>Select</option>
                                    @if(isset($content))
                                    @foreach ($institutes as $item)
                                   <option value="{{$item->institute_code}}" @if($item->institute_code ==  $content->institute_code)
                                      selected 
                                   @endif>{{$item->institute_code}}</option>
                                         
                                    @endforeach
                                   @endif
                                </select>
                            </div>

                            <div class="col-sm-8">
                                <input type="text" style="text-align: start;" placeholder="Institute Title"
                                    id="institute_title" class="form-control"  value="@if(isset($content)) {{$content->institute_name}}  @endif" readonly disabled>
                            </div>

                            <div class="col-sm-2">
                                <h6 class="mb-0 font-weight-bold" style="text-align: right;">Description</h6>
                            </div>

                            <div class="col-sm-8">
                                <input type="text" style="text-align: start;" placeholder="description"
                                    id="description" name="description"  value="@if(isset($content)) {{$content->description}}  @endif" class="form-control text-start submitted">
                            </div>
                        </div>

                        <div class="table-responsive m-t-40">
                            <div class="row ml-3">
                                <button type="button" id="add_new_row" class="btn btn-primary mr-2 submitted">Add
                                    Rows</button>
                                <button type="button" id="deleteSelected" class="btn btn-danger submitted"><svg
                                        xmlns="http://www.w3.org/2000/svg" style="margin-right: 3px;" width="16"
                                        height="16" fill="currentColor" class="bi bi-trash" viewBox="0 0 16 16">
                                        <path
                                            d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5Zm2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5Zm3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0V6Z" />
                                        <path
                                            d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1v1ZM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4H4.118ZM2.5 3h11V2h-11v1Z" />
                                    </svg>Delete
                                </button>
                            </div>
                            <table id="myDataTable"
                                class="appendrowtable display nowrap table table-hover table-responsive table-striped table-bordered"
                                style="width:100%">
                                <thead style="    color: white;
                            background: #16365c;">
                                    <tr>
                                        <th style="text-align:center;"> <input type="checkbox" id="SelectAllRow"></th>

                                        <th  id="department">Department / Cost Center</th>

                                        <th >Title of items             </th>
                                        <th>Measurement of Unit</th>
                                        <th>Quantity</th>
                                        <th>Per QTY Price</th>
                                        <th>Total Amount</th>
                                        <th>Remarks</th>
                                        
                                        <th>Upload petty cash bills</th>
                                      
                                        <th>view bills</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @if(isset($content))
                                    @foreach ($content->items as $index => $value)
                                    <tr>
                                        <td style="text-align:center;padding: 18px;">
                                            <input type="checkbox" class="deleteRowbyCheckbox submitted">
                                        </td>

                                        <td align="center">
                                            <select class="form-select custom-select select2 dept_listing submitted"
                                                style="text-align:center;" name="items[{{$index}}][department_id]">
                                                <option value="">Select</option>
                                                @foreach ($department as $item)
                                                <option value="{{$item->department_code}}" @if($item->department_code ==  $value->department_code)
                                                   selected 
                                                @endif>{{$item->department_name}}</option>
                                                      
                                                 @endforeach
                                            </select>
                                        </td>

                                        <input type="hidden" name="items[{{$index}}][items_code]" readonly
                                            id="list_items_code[{{$index}}]" class="expened-text" value="{{$value->item_code}}">

                                        <td align="center">
                                            <select class="form-select custom-select select2 dept_listing submitted"
                                                style="text-align:center;" name="items[{{$index}}][title_of_item]"
                                                onchange="updateItemsCode(this)">
                                                <option value="">Select</option>
                                                @foreach ($items as $item)
                                                    <option @if( $item->item_code == $value->item_code)  selected @endif value="{{ $item->item_code }}">
                                                        {{ $item->item }}
                                                    </option>
                                                @endforeach

                                            </select>
                                        </td>

                                        <td align="center">
                                            <input value="{{$value->measurement_of_unit}}" type="text" name="items[{{$index}}][measurement_of_unit]" readonly
                                                class="expened-text">
                                        </td>

                                        <td align="center">
                                            <div class="quantity">
                                                <button class="minus submitted" type="button" aria-label="Decrease"
                                                    name="minus[{{$index}}]">-</button>
                                                <input type="number" minlength="0" class="input-box input1 submitted"
                                                value="{{$value->quantity}}" name="items[{{$index}}][total_qty]" inputattr="0" min="1"
                                                    max="1000" onchange="getTotal(this)" >
                                                <button class="plus submitted" type="button" aria-label="Increase"
                                                    name="plus[{{$index}}]">+</button>
                                            </div>
                                        </td>

                                        <td align="center">
                                            <input type="text" name="items[{{$index}}][per_qty_budget]"  value="{{ $value->per_qty_budget}}"
                                                class="expened-text submitted" onchange="getTotal(this)">
                                        </td>

                                        <td align="center">
                                            <input type="text" name="items[{{$index}}][total_budget_amount]" value="{{$value->quantity * $value->per_qty_budget}}"
                                                class="expened-text submitted" readonly>
                                        </td>

                                        <td align="center">
                                            <input type="text" name="items[{{$index}}][remarks]" value="{{ $value->remarks}}"
                                                class="expened-text submitted">
                                        </td>
                                        <td align="center">
                                      file already uploaded
                                        </td>
                                        <td align="center">
                                            <input type="hidden" name="items[{{$index}}][bill]" value="{{$value->bill}}" >
                                            <a href="{{asset('public/petty_cash/voucher/'.$value->bill)}}" target="_blank" class="button">View Bill</a>

                                        </td>
                                        </td>
                                    </tr>   
                                    @endforeach
                                    
                                  @else
                                  <tr>
                                    <td style="text-align:center;padding: 18px;">
                                        <input type="checkbox" class="deleteRowbyCheckbox submitted">
                                    </td>

                                    <td align="center">
                                        <select class="form-select custom-select select2 dept_listing submitted"
                                            style="text-align:center;" name="items[0][department_id]">
                                            <option value="">Select</option>
                                        </select>
                                    </td>

                                    <input type="hidden" name="items[0][items_code]" readonly
                                        id="list_items_code[0]" class="expened-text">

                                    <td align="center">
                                        <select class="form-select custom-select select2 dept_listing submitted"
                                            style="text-align:center;" name="items[0][title_of_item]"
                                            onchange="updateItemsCode(this)">
                                            <option value="">Select</option>
                                            @foreach ($items as $item)
                                                <option value="{{ $item->item_code }}">
                                                    {{ $item->item }}
                                                </option>
                                            @endforeach

                                        </select>
                                    </td>

                                    <td align="center">
                                        <input type="text" name="items[0][measurement_of_unit]" readonly
                                            class="expened-text">
                                    </td>

                                    <td align="center">
                                        <div class="quantity">
                                            <button class="minus submitted" type="button" aria-label="Decrease"
                                                name="minus[0]">-</button>
                                            <input type="number" minlength="0" class="input-box input1 submitted"
                                                value=0 name="items[0][total_qty]" inputattr="0" min="1"
                                                max="1000" onchange="getTotal(this)">
                                            <button class="plus submitted" type="button" aria-label="Increase"
                                                name="plus[0]">+</button>
                                        </div>
                                    </td>

                                    <td align="center">
                                        <input type="text" name="items[0][per_qty_budget]"
                                            class="expened-text submitted" onchange="getTotal(this)">
                                    </td>

                                    <td align="center">
                                        <input type="text" name="items[0][total_budget_amount]"
                                            class="expened-text submitted" readonly>
                                    </td>

                                    <td align="center">
                                        <input type="text" name="items[0][remarks]"
                                            class="expened-text submitted">
                                    </td>
                                    <td align="center">
                                        <input type="file" id="file0" name="items[0][bill]" accept=".pdf"
                                            class="submitted" onchange="handleFileSelect(0)" required>
                                    </td>
                                    <td align="center">
                                        <a href="#" class="button" onclick="viewBill(0)">View Bill</a>
                                    </td>
                                    </td>
                                </tr>
                                   @endif
                                   
                                </tbody>

                                <tfoot style=" color: white; background: #16365c;">
                                    <tr>
                                        <th>Total</th>
                                        <th></th>
                                        <th></th>
                                        <th></th>
                                        <th></th>
                                        <th></th>
                                        <th id="totalInput2">@if (isset($content->total_amount))
                                            {{$content->total_amount  }}
                                            @else
                                            0
                                          @endif</th>
                                        <th></th>
                                       
                                        <th></th>
                                        
                                        <th></th>
                                    </tr>
                                </tfoot>

                            </table>
                        </div>
                    </div>
                </form>
            </div>
        </div>

      

        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script>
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

            $(document).ready(function() {
                // responsive table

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

            let selectedFile = [];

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
                        fileViewer.innerHTML = `<img src="${URL.createObjectURL(selectedFile[rowIndex])}" alt="Image">`;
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
        <script>
            var items = @json($items);
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            function updateItemsCode(selected) {
                var selectedValue = selected.value;
                var rowIndex = selected.name.match(/\d+/)[0];
                selected_item = $(`[name="items[${rowIndex}][title_of_item]"]`).val()
                console.log(selected_item, "item")
                var filtered_item_code = items.filter(function(item) {
                    return item.item_code === selected_item;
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
                $(`[name="items[${rowIndex}][bill]"]`).prop("required", true);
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

            function getTotal(selected = 0, index) {
                if (selected) {
                    var selectedValue = selected.value;
                    var rowIndex = selected.name.match(/\d+/)[0];
                } else {
                    rowIndex = index
                }

                qty = $(`[name="items[${rowIndex}][total_qty]"]`).val()
                //  alert(qty)
                budget = $(`[name="items[${rowIndex}][per_qty_budget]"]`).val()
                // alert(budget)

                if (qty && budget) {
                    total = parseInt(qty) * parseInt(budget)

                    $(`[name="items[${rowIndex}][total_budget_amount]"]`).val(total)
                    calculateTotalBudget()
                }
            }

            function print_pdf(pcv) {

                var url = '/acc/pettycash/voucher/print/' + pcv;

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

                        swal.fire('Petty cash voucher is downloaded',
                            data.message, "success");
                        var blob = new Blob([data], {
                            type: 'application/pdf'
                        });
                        var link = document.createElement('a');
                        link.href = window.URL.createObjectURL(blob);
                        link.download = 'pcv.pdf';
                        // Append the link to the document body and trigger the click event to initiate download
                        document.body.appendChild(link);
                        link.click();
                        // Remove the link from the document body
                        document.body.removeChild(link);

                        console.log(data)
                    }
                })
            }

            function calculateTotalBudget() {
                var totalBudget = 0;

                // Iterate through each row in the table body
                $('#myDataTable tbody tr').each(function() {
                    // Get the quantity and per quantity budget values for the current row
                    // var quantity = parseFloat($(this).find('input[name^="items["][name$="[total_qty]"]').val()) || 0;
                    var total_qty = parseFloat($(this).find('input[name^="items["][name$="[total_qty]"]')
                        .val()) || 0;
                        var per_qty_budget = parseFloat($(this).find('input[name^="items["][name$="[per_qty_budget]"]')
                        .val()) || 0;
                    // Calculate the row's total budget and add it to the overall total
                    var rowTotal = total_qty * per_qty_budget;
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

        <script>
            $(document).ready(function() {

                var companies = @json($companies);
                var projects = @json($projects);
                var institutes = @json($institutes);
                var department = @json($department);
                var items = @json($items);

               console.log(department)
                //minus
                $(document).on('click', 'button[name^="minus"]', function() {
                    var button = $(this);
                    var inputId = button.attr('name').match(/\[(.*?)\]/)[1];
                    var $input = $(`input[name="items[${inputId}][total_qty]"]`);
                    budget = $(`[name="items[${inputId}][per_qty_budget]"]`).val()
                  
                    var $value = parseInt($input.val());

                    if ($value > 0) {
                        $value = $value - 1;
                        $input.val($value);
                    }
                    if (budget) {
                        getTotal(0, inputId)
                        calculateTotalBudget()
                    }
                });

                //plus
                $(document).on('click', 'button[name^="plus"]', function() {
                    var button = $(this);
                    var inputId = button.attr('name').match(/\[(.*?)\]/)[1];
                    var $input = $(`input[name="items[${inputId}][total_qty]"]`);
                    budget = $(`[name="items[${inputId}][per_qty_budget]"]`).val()
                  

                    var $value = parseInt($input.val());
                    $value = $value + 1;

                    $input.val($value);
                    if (budget) {
                        getTotal(0, inputId)
                        calculateTotalBudget()
                    }
                });

                //submit form
                //-----------------------------------------------------------------------
                $("#save").click(function() {
                    $('#save').prop('disabled', true);

                    $('#saved_as').val('active');
                    var formData = new FormData($("#petty_cash_voucher")[0]);
                    var url =
                        "{{ route('pettyCashVoucher-store') }}"; // the script where you handle the form input.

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
                        }, // serializes the form's elements.
                        success: function(data) {
                            if (!data.status) {
                                if (Array.isArray(data.message)) {
                                    var string = data.message.join('\n');

                                } else {
                                    var string = data.message
                                }
                                $('#save').prop('disabled', false);

                                swal.fire('error',
                                    string, "error");
                            }
                            if (data.status) {

                                swal.fire('Operation Successful',
                                    data.message, "success");
                                $('#save').prop('disabled', true);
                                $('#print').prop('disabled', false);
                                $('.submitted').prop('disabled', true);

                            }
                        }
                    });

                    return false; // avoid to execute the actual submit of the form.
                });


                $("#update").click(function() {
                    $('#saved_as').val('active');
                    var formData = new FormData($("#petty_cash_voucher")[0]);
                    var url =
                        "{{ route('pettyCashVoucher-Update') }}"; // the script where you handle the form input.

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
                        }, // serializes the form's elements.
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
                                $('#update').prop('disabled', true);
                                $('#print').prop('disabled', false);
                                $('.submitted').prop('disabled', true);

                            }
                        }
                    });

                    return false; // avoid to execute the actual submit of the form.
                });
                //-----------------------------------------------------------------------
                var todayDate = new Date().toISOString().split('T')[0];

                // Set the date input value to today's date
                $('input[name="date"]').val(todayDate);
                var rowIndex = $('#myDataTable tbody tr').length - 1

                //delete row of table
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
        <input type="checkbox" class="deleteRowbyCheckbox submitted">
    </td>`;
                    console.log($('#check_assign_department').val());
                    // Step 2: Department dropdown
                    var selectedcompanyCode = $('#check_assign_institute').val();
                    // alert(selectedcompanyCode)
                    var filtereddepartment = department.filter(function(department) {
                        return department.institute_code === selectedcompanyCode;
                    });
                    console.log(filtereddepartment)
                    if (selectedcompanyCode) {
                        console.log(selectedcompanyCode);
                        console.log(filtereddepartment);

                        newRow += `
    <td align="center">
        <select class="form-select custom-select select2 dept_listing submitted"
            style="text-align:center;" name="items[${rowIndex}][department_id]">
            <option value="">Select</option>`
                        $.each(filtereddepartment, function(index, department) {
                            newRow +=
                                `<option value="${department.department_code}">${department.department_name}</option>`
                        });
                        newRow += ` </select>
    </td>`;
                    } else {
                        newRow += `
    <td align="center">
        <select class="form-select custom-select select2 dept_listing submitted"
            style="text-align:center;" name="items[${rowIndex}][department_id]">
            <option value="">Select</option>'
            @foreach ($department as $item)
                <option value="{{ $item->department_code }}">
                    {{ $item->department_code . ' (' . $item->department_name . ')' }}
                </option>
            @endforeach
        </select>
    </td>`;
                    }

                    // Step 4: Item Code input
                    newRow += `

        <input type="hidden" name="items[${rowIndex}][items_code]" readonly
            class="expened-text">
    `;

                    // Step 5: Title of Item input


                    newRow += `
    <td align="center"  >
    <select class="form-select custom-select select2 dept_listing submitted"
                                            style="text-align:center;"name="items[${rowIndex}][title_of_item]" onchange="updateItemsCode(this)">
                                            <option value="" disable>Select</option>

                                            @foreach ($items as $item)
                                        <option value="{{ $item->item_code }}">
                                            {{ $item->item }}
                                        </option>
                                        @endforeach


                                        </select>
    </td>`;



                    // Step 6: Measurement of Unit input
                    newRow += `
    <td align="center">
        <input type="text" name="items[${rowIndex}][measurement_of_unit]"  readonly
             class="expened-text submitted">
    </td>`;

                    // Step 7: Quantity input
                    newRow += `
    <td align="center">
        <div class="quantity">
            <button class="minus submitted" type="button" aria-label="Decrease"
            name="minus[${rowIndex}]">&minus;</button>
            <input type="number" minlength="0" class="input-box input1 submitted" value="0"
                name="items[${rowIndex}][total_qty]" inputattr="0"
                min="0" max="1000" onchange="getTotal(this)">
            <button class="plus submitted" type="button" aria-label="Increase"
            name="plus[${rowIndex}]">&plus;</button>
        </div>
    </td>`;

                    // Step 8: Per Quantity Budget input
                    newRow += `
    <td align="center">
        <input type="text" name="items[${rowIndex}][per_qty_budget]" class="expened-text submitted"
              onchange="getTotal(this)">
    </td>`;

                    // Step 9: Total Budget Amount input
                    newRow += `
    <td align="center">
        <input type="text" name="items[${rowIndex}][total_budget_amount]" class="expened-text submitted"
           readonly>
    </td>`;

                    // Step 10: Item Specification input
                    newRow += `
    <td align="center">
        <input type="text" name="items[${rowIndex}][remarks]" class="expened-text submitted" >
    </td>`;
                    newRow += `<td align="center">
                                    <input type="file" class="submitted" id="file${rowIndex}" name="items[${rowIndex}][bill]" accept=".pdf" onchange="handleFileSelect(${rowIndex})" >
                                </td>
                                <td align="center">
                                <a href="#" class="button" onclick="viewBill(${rowIndex})">View Bill</a>
                                </td>`
                    // Close the <tr> tag
                    newRow += '</tr>';

                    $('#myDataTable tbody').append(newRow);

                    // Recalculate total budget after adding a new row
                    $('.select2').select2();
                    console.log($('.select2').select2())
                }

                // Function to calculate the total budget


                // Event handler for item specification input change
                $(document).on('click', '#add_new_row', function() {
                    // Check if the changed input is the last one
                    if ($('#company_title').val()) {

                        // Add a new row if the changed input is in the last row

                        addNewRow();
                      

                    } else {
                        alert('select company otherwise the row will not expand')
                    }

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


                //from company to get project/institute


                // $('#check_assign_institute').prop('disabled', true);
                $('#institute_title').prop('disabled', true);

                // $('#check_assign_project').prop('disabled', true);
                $('#project_title').prop('disabled', true);

                // $('#check_assign_department').prop('disabled', true);
                $('#department_title').prop('disabled', true);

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
                                '<option value="" disabled selected>No data found</option>');

                            $('#institute_title').prop('disabled', true);
                        }
                    } else {

                        $('#check_assign_institute').prop('disabled', true);
                        $('#institute_title').prop('disabled', true);

                    }
                })

                //set project-institute-faculty-deaprtment

                $('#check_assign_project').change(function() {
                    var selectedprojectCode = $(this).val();

                    const foundproject = projects.find(item => item.project_code === selectedprojectCode)
                    const projectname = foundproject ? foundproject.project_name : null;
                    console.log(compname)
                    $('#project_title').val(projectname)
                })

                $('#check_assign_institute').change(function() {
                    var selectedinstituteCode = $(this).val();
                    const foundinstitute = institutes.find(item => item.institute_code ===
                        selectedinstituteCode)
                    const institutename = foundinstitute ? foundinstitute.institute_name : '';

                    $('#institute_title').val(institutename)

                    if (selectedinstituteCode) {
                        get_department()
                        $('#check_assign_project').prop('disabled', false);

                        $('#check_assign_project').empty();

                        var filteredprojects = projects.filter(function(projects) {
                            return projects.institute_code === selectedinstituteCode;
                        });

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
                    $('#department_title').val($(this).find(":selected").html());
                });


                function get_department() {
                    var selectedcompanyCode = $('#check_assign_company').val();
                    var selected = $('#check_assign_institute').val();
                    // console.log(department.institute_code, "depart")

                    console.log(selectedcompanyCode, "1")
                    if (selectedcompanyCode) {
                        $('#check_assign_department').prop('disabled', false);

                        $('#check_assign_department').empty();

                        var filtereddepartment = department.filter(function(department) {
                            return department.institute_code === selected;
                        });
                        console.log(filtereddepartment, "filter")

                        if (filtereddepartment.length > 0) {
                            $('#check_assign_department').append('<option value=""  selected>Select</option>');

                            $.each(filtereddepartment, function(index, department) {
                                $('#check_assign_department').append('<option value="' + department
                                    .department_code + '">' +
                                    department.department_name +
                                    '</option>');
                            });

                            for (var i = 0; i <= rowIndex; i++) {
                                // alert(i)
                                $(`[name="items[${rowIndex}][department_id]"]`).prop(`disabled`, false);

                                $(`[name="items[${rowIndex}][department_id]"]`).empty();
                                $(`[name="items[${rowIndex}][department_id]"]`).append(
                                    `<option value=""  selected>Select</option>`);

                                $.each(filtereddepartment, function(index, department) {
                                    $(`[name="items[${rowIndex}][department_id]"]`).append(`<option value="` +
                                        department
                                        .department_code + `">` +
                                        department.department_name +
                                        `</option>`);
                                });
                            }

                            $('department_title').prop('disabled', false);
                        } else {

                            $('#check_assign_department').append(
                                '<option value="" disabled selected>No data found</option>');

                            $('#department_title').prop('disabled', true);
                        }
                    }
                }

            });
        </script>

    @endsection
