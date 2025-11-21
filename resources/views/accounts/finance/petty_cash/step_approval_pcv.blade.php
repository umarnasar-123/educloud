@extends('layout.finance_main')

{{-- @extends('layout.finance_main') --}}
@section('title', 'Approval of Pettycash')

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

        .remark-box {
            padding: 10px;
            margin-bottom: 10px;
            border: 1px solid #ccc;
        }

        .remark-box p {
            margin: 0;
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
        input[type="file"] {
  display: none;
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
        .custom-file-upload {
  display: inline-block;
  padding: 8px 12px;
  cursor: pointer;
  background-color: #333f4f;
  color: #fff;
  border: 1px solid #333f4f;
  border-radius: 4px;
  text-align: center;
}

/* Optional: Hover and focus styles */
.custom-file-upload:hover,
.custom-file-upload:focus {
  background-color: #1b1a1a;
  border-color: #1b1a1a;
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
            /* min-width: 20%; */
            display: inline-block;
            width: fit-content;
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

        .readonly-checkbox {
            pointer-events: none;
        }

        a {
            color: white !important
        }
        /* styles.css */

.form-item {
    margin-bottom: 20px;
}

.status {
    font-weight: bold;
}

.status-revert {
    color: red;
}

.status-approved {
    color: green;
}

.remark-box {
    padding: 10px;
    border-radius: 5px;
    margin-top: 10px;
}

.remark-text {
    color: white;
}

.sign-by-id {
    position: absolute;
    top: 5px;
    right: 10px;
    color: black;
    font-size: 14px;
}

.remark-revert {
    background-color: #DC143C;
    color: white;
}

.remark-approved {
    background-color: #008000;
    color: white;
}

.remark-none {
    background-color: #f2f2f2;
    color: black;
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
                                    <h4>ACCOUNT MANAGEMENT SYSTEM</h4>
                                    <h4 class="titlecomp" id="titlecomp"></h4>
                                    <h4>@yield('title')</h4>
                                </div>
                            </div>
                           @php
                            //   dd( $signing);
                           @endphp
                            {{-- @if ($signing->status == 'pending' && $signing->level_id == Auth::user()->emp_id) --}}
                                <div class="nav nav-tabs" id="nav-tab" role="tablist"
                                    style="gap: 3px; display: grid !important; grid-template-columns: 1fr 1fr 1fr 1fr 1fr 1fr 1fr !important;  border-block-start: 2px solid #343a40; padding-top: 10px; padding-bottom: 2%;">



                                    <button class="btn btn-success" onclick="submit('approved',{{$step}})">Approve</button>
                                    <button class="btn btn-danger" onclick="submit('rejected',{{$step}})" >Reject</button>
                                    <button class="btn btn-primary" onclick="submit('revert',{{$step}})" >Revert</button>

                                    <!-- Modal -->
                                  


                                </div>
                            {{-- @else
                                <p style="color: red;text-align:center"> current comparative statement status is
                                    {{ $signing }}</p>
                            @endif --}}
                            <div class="row">
                            <div style="width: 100%; ">
                            <form style="margin: 10px" id="approval_pcra" action="">
                                @php
                                
                                    $signingForms = DB::table('signing_form')
                                    ->join('employees','employees.emp_id','=','signing_form.sign_by')
                                    ->where('form_no',$pcra->pcra_no)
                                    ->where('form_type','pcra')

                                    ->where('step', '!=', $step)
                                    ->get();
                                    // dd($signingForms)
                                @endphp
                           @foreach ($signingForms as $form)
                           @if($form->remarks != null)
                           <div class="form-item">
                               <p>Step: {{ $form->step }}</p>
                               <p>Status: 
                                   <span class="status {{ $form->status == 'revert' ? 'status-revert' : 'status-approved' }}">
                                       {{ ucfirst($form->status) }}
                                   </span>
                               </p>
                               <p>@if ($form->status == 'revert' )
                                    Revert
                                    @else
                                    Sign
                               @endif By: {{ $form->emp_name }}</p>
                               
                               @if (!empty($form->remarks))
                                   <div class="remark-box {{ $form->status == 'revert' ? 'remark-revert' : 'remark-approved' }}">
                                       <p class="remark-text">{{ $form->remarks }}</p>
                                       <div class="sign-by-id">
                                           Sign By ID: {{ $form->sign_by }}
                                       </div>
                                   </div>
                               @else
                                   <div class="remark-box remark-none">
                                       <p class="remark-text">No remarks.</p>
                                   </div>
                               @endif
                               <hr>
                           </div>
                           @endif                       @endforeach
                           
                       
                            

                                @csrf
                                <div class="container mb-3 justify-content-center border pt-0 py-2 rounded row-with-shadow"
                                    style="border-inline: 9px solid #16365c !important;">
                                    <div class="row justify-content-center align-items-center g-2">
                                        <div class="col-md-3">
                                            <div class= "form-group">

                                                <label class="mb-0 font-weight-bold">PCRA No.</label>

                                                <input type="text"
                                                    style="text-align: start;border-width: 1px;border-color: #aaaaaa;"
                                                    placeholder="CS NO." id="cs_no" name="pcra_no"
                                                    class="form-control text-start submitted" readonly
                                                    value="{{ $pcra->pcra_no }}">
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class= "form-group">

                                                <label class="mb-0 font-weight-bold">Date</label>

                                                <input type="text"   class="form-control text-start submitted" value="{{$pcra->pcra_date}}">
                                            </div>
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
                                                class="form-control submitted" value="{{ $pcra->company_code }}" readonly>
                                        </div>
                                        <div class="col-md-8">
                                            <input type="text" style="text-align: left;" placeholder="Company Name"
                                                id="company_title" class="form-control submitted"
                                                value="{{ $pcra->company_name }}" readonly>
                                        </div>
                                        <div class="col-sm-1 hide-input">
                                            <h6 class="mb-0 font-weight-bold" style="text-align: right;">Project 
                                            </h6>
                                        </div>
                                        <div class="col-md-3">
                                            <input type="text" style="text-align: left; background-color:white"
                                                placeholder="Expense Account Code" id="project_code" name="project_code"
                                                class="form-control submitted" value="{{ $pcra->project_code }}" readonly>
                                        </div>
                                        <div class="col-md-8">
                                            <input type="text" style="text-align: left;"
                                                placeholder="Expense Account Name" id="project_title"
                                                class="form-control submitted" value="{{ $pcra->project_name }}" readonly>
                                        </div>
                                        <div class="col-sm-1 hide-input">
                                            <h6 class="mb-0 font-weight-bold" style="text-align: right;">Institute 
                                            </h6>
                                        </div>
                                        <div class="col-md-3">
                                            <input type="text" style="text-align: left; background-color:white"
                                                placeholder="Expense Account Code" id="institute_code" name="institute_code"
                                                class="form-control submitted" value="{{ $pcra->institute_code }}" readonly>
                                        </div>
                                        <div class="col-md-8">
                                            <input type="text" style="text-align: left;"
                                                placeholder="Expense Account Name" id="institute_title"
                                                class="form-control submitted" value="{{ $pcra->institute_name }}" readonly>
                                        </div>
                                        <div class="col-sm-2 hide-input">
                                            <h6 class="mb-0 font-weight-bold" style="text-align: right;">Description</h6>
                                        </div>
                                        <div class="col-md-10">
                                            <input type="text" style="text-align: left;" placeholder="Description"
                                                name="description" class="form-control submitted"
                                                value="{{ $pcra->description }}" readonly>
                                        </div>
                                    </div>
                                </div>
                                {{--  --}}
                                    <table id="myDataTable1"
                                        class="table table-responsive display table-bordered table-striped no-wrap">
                                        
                                        <thead>
                                            <tr>
                                                <th style="text-align:center;"> <input type="checkbox" id="SelectAllRow"></th>
                                                <th>PCV No.</th>
                                                <th>Department / Cost Center</th>
                                                {{-- <th>Items code</th> --}}
                                                <th>Title of items</th>
                                                {{-- <th>Measurement of Unit</th> --}}
                                                <th>Quantity</th>
                                                <th>Per QTY budget</th>
                                                <th>Total Buget Amount</th>
                                                <th>Remarks</th>
                                                <th><a href="#myDataTable1" >Bill</a></th>
                                                <th></th>
                                                <th>Remove</th>

                                            </tr>
                                        </thead>
                                        <tbody>
                                        
                                            @php
                                            $total = 0;
                                            // dd($pcra->items);
                                        @endphp
                                        

                                            @foreach ($pcra->items as $index => $item)
                                            <tr>
                                                <input type="hidden" value="{{$item->id}}" name="items[{{$index}}][pcra_id]">

                                                <td style="text-align:center;padding: 18px;">
                                                    <input type="checkbox" class="deleteRowbyCheckbox">
                                                </td>
                                                <td align="center">
                                                    <input type="text" name="items[{{$index}}][pcv]" readonly
                                                        class="expened-text submitted" value="{{$item->pcv_no}}">
                                                </td>
                                                
                                                <td align="center">
                                                    <select class="form-select  select2  submitted"
                                                        style="text-align:center;" name="items[{{$index}}][department_id]">
                                                        <option value="{{$item->department_code}}">{{$item->department_name}}</option>
                                                        
                                                    </select>
                                                </td>
                                                <td align="center">
                                                    <select class="form-select  select2  submitted"
                                                        style="text-align:center;" name="items[{{$index}}][title_of_item]"
                                                        onchange="updateItemsCode(this)">
                                                        @foreach ($items as $val )
                                                            <option value="{{$val->item_code}}" @if($val->item_code == $item->item_code )
                                                                selected
                                                            @endif>{{$val->item}} ( {{ $val->sub_gl_acc}})</option>
                                                        @endforeach
                                                    </select>
                                                </td>
                                                <td align="center">
                                                    <div class="quantity">
                                                        <button class="minus" type="button" aria-label="Decrease"
                                                            name="minus[{{$index}}]">-</button>
                                                        <input type="number" minlength="0" class="input-box input1 submitted"
                                                            value="{{$item->quantity}}" name="items[{{$index}}][total_qty]" inputattr="0" min="1"
                                                            max="1000" onchange="getTotal(this)">
                                                        <button class="plus" type="button" aria-label="Increase"
                                                            name="plus[{{$index}}]">+</button>
                                                    </div>
                                                </td>
                                                <td align="center">
                                                    <input type="text"   value="{{$item->per_qty_budget}}" name="items[{{$index}}][per_qty_budget]"
                                                        class="expened-text submitted" onchange="getTotal(this)">
                                                </td>
                                                <td align="center">
                                                    <input type="text"    value="{{$item->total_budget_amount}}" name="items[{{$index}}][total_budget_amount]"
                                                        class="expened-text submitted" readonly>
                                                </td>
                                                <td align="center">
                                                    <input type="text"  value="{{$item->remarks}}" name="items[{{$index}}][remarks]" class="expened-text submitted">
                                                </td>
                                               
                                                <td>
                                                    <input type="hidden" name="items[{{$index}}][old_bill]" value="{{$item->bill}}">
                                                    
                                                    @if($item->bill == null || $item->bill == 'null')
                                                      
                                                         @else   

                                                        <a target="_blank" href="{{ asset('/public/petty_cash/voucher/'.$item->bill)}}" class="btn btn-primary" >View</a>

                                                        @endif
                                                </td>
                                                <td> <input type="file" id="file{{$index}}" name="items[{{$index}}][bill]" accept=".pdf"
                                                    class="submitted" required>
                                             <!-- Custom styled button -->
                                             <label for="file{{$index}}" class="custom-file-upload">
                                                @if($item->bill == null || $item->bill == 'null')
                                                Upload File
                                                         @else   
                                                         Change File

                                                        @endif 
                                            </label>
                                                {{-- <td >
                                                    {{$item->total_budget_amount}}
                                                </td> --}}
                                                @php
                                                   
                                                        $total += $item->total_budget_amount;

                                                    @endphp
                                                </td>
                                                <td><input type="checkbox" class="deleteRowbyCheckbox" name="items[{{$index}}][remove_file]"></td>
                                            </tr>
                                                {{-- <tr>
                                                    <td style="text-align:center;padding: 18px;">
                                                        <input type="checkbox" class="deleteRowbyCheckbox">
                                                    </td>
                
                                                    <td align="center">
                                                        <input type="text" name="items[{{$index}}][pcv]" readonly
                                                            class="expened-text submitted" value="{{$item->pcv_no}}">
                                                    </td>
                
                                                    <td align="center">
                                                        <select class="form-select  select2  submitted"
                                                            style="text-align:center;" name="items[{{$index}}][department_id]">
                                                            <option value="{{$item->department_code}}">{{$item->department_name}}</option>
                                                            
                                                        </select>
                                                    </td>
                
                                                    
                                                    <td align="center">
                                                        <select class="form-select  select2  submitted"
                                                            style="text-align:center;" name="items[{{$index}}][title_of_item]"
                                                            onchange="updateItemsCode(this)">
                                                            @foreach ($items as $val )
                                                                <option value="{{$val->item_code}}" @if($val->item_code == $item->item_code )
                                                                    selected
                                                                @endif>{{$val->item}}</option>
                                                            @endforeach
                                                        </select>
                                                    </td>
                
                                                 
                
                                                    <td align="center">
                                                        <div class="quantity">
                                                            <button class="minus" type="button" aria-label="Decrease"
                                                                name="minus[{{$index}}]">-</button>
                                                            <input type="number" minlength="0" class="input-box input1 submitted"
                                                                value="{{$item->quantity}}" name="items[{{$index}}][total_qty]" inputattr="0" min="1"
                                                                max="1000" onchange="getTotal(this)">
                                                            <button class="plus" type="button" aria-label="Increase"
                                                                name="plus[{{$index}}]">+</button>
                                                        </div>
                                                    </td>
                
                                                    <td align="center">
                                                        <input type="text"   value="{{$item->per_qty_budget}}" name="items[{{$index}}][per_qty_budget]"
                                                            class="expened-text submitted" onchange="getTotal(this)">
                                                    </td>
                
                                                    <td align="center">
                                                        <input type="text"    value="{{$item->total_budget_amount}}" name="items[{{$index}}][total_budget_amount]"
                                                            class="expened-text submitted" readonly>
                                                    </td>
                
                                                    <td align="center">
                                                        <input type="text"  value="{{$item->remarks}}" name="items[{{$index}}][remarks]" class="expened-text submitted">
                                                    </td>
                                                   
                                                    <td align="center">
                                                       
                                                        @if($item->bill == null || $item->bill == 'null')
                                                      
                                                         @else   
                                                        <a href="{{ asset('/public/petty_cash/voucher/'.$item->bill)}}" class="btn btn-primary" >View Bill</a>

                                                        @endif
                                                    </td>

                                                    @php
                                                   
                                                        $total += $item->total_budget_amount;

                                                    @endphp
                                                </tr> --}}
                                            @endforeach
                                        </tbody>
                                        

                                        <tfoot id="foot1">
                                            <tr>
                                                <th style="border:0px !important" colspan="4"></th>

                                                <td style="border:3px solid  !important" colspan="2">Total</td>

                                               
                                                    <th style="border:3px solid  !important"><input class="expened-text"
                                                           id="total_input" type="number" name="in_total"
                                                            value="{{ $total }}"></th>

                                                            <td></td>
                                              
                                                {{-- <th>{{ $credit_amount }}</th> --}}

                                            </tr>

                                        </tfoot>
                                       
                                    </table>
                               
                            </form>
                        </div>
                       
                    </div>  
                        </div>

                    </div>
                </div>




            </div>
        </div>
    </div>
    <script>
  
        function submit(action,step)
        {
                // alert('hi')
                    var formData = new FormData($("#approval_pcra")[0]);
                    var url =
                        "{{ route('pettyCashVoucher-ApprovalSubmit') }}"; // the script where you handle the form input.
                        formData.append('action', action);
                        formData.append('step', step);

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

                                window.location.href = '/acc/pettycash/approval';

                            }
                        }
                    });

        }
       
    </script>

<script>
    let selectedFile = [];

    function handleFileSelect(rowIndex) {
        const fileInput = document.getElementById(`file${rowIndex}`);
        selectedFile[rowIndex] = fileInput.files[0];
    }

    function viewBills(rowIndex) {
        const modal = document.getElementById('fileModal');
        const fileViewer = document.getElementById('fileViewer');

        const fileName = selectedFile[rowIndex];

        const baseUrl = "{{ asset('/public/petty_cash/voucher') }}";
        const fileUrl = `${baseUrl}/${fileName}`;

        if (fileName.endsWith('.jpg') || fileName.endsWith('.jpeg')) {
            // Open image in modal
            fileViewer.innerHTML = `<img src="${fileUrl}" alt="Image">`;

            modal.style.display = 'block';
        } else if (fileName.endsWith('.pdf')) {
            // Open image in modal

            window.open(fileUrl, '_blank');

        } else {
            fileViewer.innerHTML = `<h3>no file attached</h3>`;

            modal.style.display = 'block';
        }
        //     // Handle other file types or show an error message
        //     console.error("Unsupported file type");
        // }
    }

    // Display image in modal
    function getAll() {
        if (selectedFile.length !== 0) {
            $.ajax({
                type: 'POST',
                url: '/acc/pettycash/mergepdf',
                data: {
                    files: selectedFile
                },
                success: function(data) {
                    if (data?.status == false) {
                        fileViewer.innerHTML = `unexpected Exception `;

                        modal.style.display = 'block';
                    }
                    if (data?.status == true) {

                        const baseUrl = "{{ asset('/public/petty_cash/voucher') }}" || 0;
                        const fileUrl = `${baseUrl}/${data.path}` || '1.dd';

                        window.open(fileUrl, '_blank');
                    }
                }
            })
        }
    }

    function closeModal() {
        const modal = document.getElementById('fileModal');

        // Close modal
        modal.style.display = 'none';
    }
</script>
<script>
    function getTotal(selected = 0, index = 0) {

        if (index) {
            rowIndex = index
        } else {
            var selectedValue = selected.value;

            var rowIndex = selected.name.match(/\d+/)[0];
        }

        qty = $(`[name="items[${rowIndex}][total_qty]"]`).val()

        budget = $(`[name="items[${rowIndex}][per_qty_budget]"]`).val()

        if (qty && budget) {
            total = parseInt(qty) * parseInt(budget)

            $(`[name="items[${rowIndex}][total_budget_amount]"]`).val(total)
            // $(`[name="items[${rowIndex}][total_budget_amount]"]`).val(total)

            calculateTotalBudget()
        }
    }

    function calculateTotalBudget() {
        var totalBudget = 0;

        // Iterate through each row in the table body
        $('#myDataTable1 tbody tr').each(function() {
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
        $('#total').html(totalBudget.toFixed(2));
        $('#total_amount').val(totalBudget.toFixed(2))
        $(`#total_input`).val(totalBudget)

        $('#amount').val(totalBudget.toFixed(2))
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

{{-- <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script> --}}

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
    //Submit Form
    //-----------------------------------------------------------------------
    $("#save").click(function() {
        $('#saved_as').val('active');
        var formData = new FormData($("#proposed_annual_budget")[0]);
        var url = "{{ route('pettyCashReimbursementAdvice-store') }}";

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
                    $('.submitted').prop('disabled', true);
                }
            }
        });

        return false;
    });

    //-----------------------------------------------------------------------
    function print_pdf() {

        var pcra_no = $('#pcra_no').val();
        // alert(pcra_no);

        var url = '/acc/pettycash/reimbursementadvice/pdf/' + pcra_no;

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

                swal.fire('Reimbursement Advice Downloaded',
                    data.message, "success");
                var blob = new Blob([data], {
                    type: 'application/pdf'
                });

                var link = document.createElement('a');
                link.href = window.URL.createObjectURL(blob);
                link.download = 'pcra.pdf';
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
        window.location.href = "{{ route('pettyCashReimbursementAdvice-create') }}";
    });


    $(document).ready(function() {
        selected_file = []
        rowIndex = 0;
        length = 1;
        var department = [];
        var items = [];
    
        $('#emp_label').hide()
        $('#code_title').hide()
        $('#assign_code').hide()
        $('.hide-input').hide()
        // $('#tbody_1').hide()
        // $('#tbody_2').hide()
        // $('#tbody_3').hide()
        // $('#tfoot_1').hide()
        // $('#tfoot_2').hide()
        // $('#tfoot_3').hide()
// 
      
        var dataTable = $('#myDataTable').DataTable({

            dom: 'r',

            ordering: false,

        });

        $(document).on('click', 'button[name^="minus"]', function() {
            var button = $(this);
            var inputId = button.attr('name').match(/\[(.*?)\]/)[1];
            var $input = $(`input[name="items[${inputId}][total_qty]"]`);

            var $value = parseInt($input.val());
           
            if ($value > 0) {
                $value = $value - 1;
                $input.val($value);
            }
            getTotal(0, inputId)
            calculateTotalBudget()
        });

        //plus
        $(document).on('click', 'button[name^="plus"]', function() {
            var button = $(this);
            var inputId = button.attr('name').match(/\[(.*?)\]/)[1];
            var $input = $(`input[name="items[${inputId}][total_qty]"]`);
           
            var $value = parseInt($input.val());
            $value = $value + 1;

            $input.val($value);
            getTotal(0, inputId)
            calculateTotalBudget()
        });
        
        var todayDate = new Date().toISOString().split('T')[0];
        $('#date').val(todayDate);

        var CSRF_TOKEN = $('meta[name="csrf-token"]').attr('content');

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $('#check_assign_petty_cash_account').change(function() {
            var selectedpettycashaccountCode = $(this).val();

            const foundPettyCashAccount = petty_cash_acc.find(item => item.sub_gl_acc_code ===
                selectedpettycashaccountCode)
            const acc_name = foundPettyCashAccount ? foundPettyCashAccount.sub_gl_acc : null;
            const acc_code = foundPettyCashAccount ? foundPettyCashAccount.sub_gl_acc_code : null;
            // console.log(compname)
            $('#petty_cash_account_title').val(acc_name + "(" + acc_code + ")")
        })
        

        $('#check_assign_payment_mode').change(function() {

            if ($(this).val() === 'online' || $(this).val() === 'cheque') {
                $('#emp_label').show()
                $('#code_title').show()
                $('#assign_code').show()
                if ($(this).val() === 'cheque') {
                    $('.hide-input').hide();

                    $(`#bank_title`).val('')
                    $(`#branch_code`).val('')
                    $(`#account_no`).val('')
                }

            } else {
                // $('.hide-column').hide();
                $('#emp_label').hide()
                $('#code_title').hide()
                $('#assign_code').hide()
                $('.hide-input').hide()

                $('#code_title').val('')
                $('#assign_code').val("")
                $(`#bank_title`).val("")
                $(`#branch_code`).val("")
                $(`#account_no`).val("")
                // for (var i = 0; i < selectedFile.length; i++) {
                //     $(`[name="items[${i}][bank_title]"]`).val()
                //     $(`[name="items[${i}][branch_code]"]`).val()
                //     $(`[name="items[${i}][account_no]"]`).val()

                // }
            }
        })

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
            if(selectedinstituteCode == 'ADMIN')
            {
                $('.departing').show()
            }
            $('#institute_title').val(institutename)

            if (selectedinstituteCode) {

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

        // $('#save').click(function() {
        //     console.log('you click submit');

        //     $('#saved_as').val('active');
        //     $('#proposed_annual_budget').submit();
        // })

        $('#check_assign_code').change(function() {
            if ($(this).val()) {
                $.ajax({
                    type: 'POST',
                    url: '/acc/pettycash/reimbursementadvice/getEmployeeBankDetails',
                    data: {
                        emp_code: $(this).val()
                    },
                    success: function(data) {

                        $('#code_title').val(data.data.emp_name)
                        console.log(selectedFile.length, 'globl')
                        if ($('#check_assign_payment_mode').val() == 'online') {

                            $('.hide-input').show();

                            $(`#bank_title`).val(data.data.bank_title ? data.data
                                .bank_title :
                                'not found')
                            $(`#branch_code`).val(data.data.branch_code ? data.data
                                .branch_code : 'not found')
                            $(`#account_no`).val(data.data.account_no ? data.data
                                .account_no :
                                'not found')
                        }

                        // if (data.data.bank_title) {
                        //     dataTable.column(2).visible(true);

                        // }
                        // if (data.data.branch_code) {
                        //     dataTable.column(3).visible(true);

                        // } if (data.data.account_no) {
                        //     dataTable.column(4).visible(true);
                        // }

                    }
                })
            }

        })
        $('#load_data').on('click', function() {
            rowIndex = 0;
            filtered_institutes = []
            filtered_depart = []
            filtered_faculty = []
            filtered_projects = []
            total = 0
            var from_date = $('#from_date').val();
            var to_date = $('#to_date').val();
            var company = $('#check_assign_company').val()
            console.log(company)
            var project = $('#check_assign_project').val()
            console.log(project)
            var institute = $('#check_assign_institute').val()
            var department = $('#check_assign_department').val()

            console.log(institute)
            if (from_date && to_date && project && company && institute) {
                $.ajax({
                    type: 'POST',
                    url: '/acc/pettycash/reimbursementadvice/getData',
                    data: {
                        from_data: from_date,
                        to_date: to_date,
                        company: company,
                        project: project,
                        institute: institute,
                        department: department
                    },
                    success: function(data) {
                        selectedFile = []
                        $('#check_assign_payment_mode').prop('disabled', false);
                        console.log(data)
                        department = data.department;
                        items = data.all_items
                        console.log(items, 'abcd')
                        $('#myDataTable tbody').empty()
                        $.each(data.data, function(index, data) {

                            $.each(data.items, function(index, item) {

                                selectedFile[rowIndex] = item.bill
                                var newRow = '<tr>';
                                // Step 1: Checkbox
                                newRow += `
                                                <td style="text-align:center;padding: 18px;">
                                                    <input type="checkbox" class="deleteRowbyCheckbox">
                                                </td>`;

                                newRow += ` <td   align="center">
                            <input type="text" name="items[${rowIndex}][pcv]" readonly class="expened-text" value="${data.pcv_no}">
                        </td>`
                                //     newRow += ` <td id="title${rowIndex}" class="hide-column"  align="center">
                        //     <input type="text" name="items[${rowIndex}][bank_title]" readonly class="expened-text" >
                        // </td>`
                                //     newRow += ` <td  id="branch${rowIndex}" class="hide-column"   align="center">
                        //     <input type="text" name="items[${rowIndex}][branch_code]" readonly class="expened-text" >
                        // </td>`
                                //     newRow += ` <td class="hide-column" align="center" id="account${rowIndex}">
                        //     <input type="text" name="items[${rowIndex}][account_no]" readonly class="expened-text">
                        // </td>`
                                //2
                                newRow += `
                                                <td align="center">
                                                    <select class="form-select custom-select select2 dept_listing"
                                                        style="text-align:center;" name="items[${rowIndex}][department_id]">
                                                        <option value="">Select</option>`
                                var filtereddepartment = department.filter(
                                    function(department) {
                                        return department
                                            .company_code === company;
                                    });

                                $.each(filtereddepartment, function(index,
                                    department) {
                                    console.log(department
                                        .department_code ===
                                        item.department_code,
                                        'depart');

                                    newRow +=
                                        `<option value="${department.department_code}" ${department.department_code === item.department_code ? 'selected' : ''}>${department.department_name}</option>`;
                                });
                                newRow += ` </select>
                                                </td>`;
                                //3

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

                                ;
                                $.each(items, function(index, items) {
                                    newRow +=
                                        ` <option value="${items.item_code}"  ${items.item_code === item.item_code ? 'selected' : ''} >${items.item}</option>`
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
                                newRow += ` <input type="text" name="items[${rowIndex}][measurement_of_unit]"  readonly value="${item.measurement_of_unit}"
                     class="expened-text">`
                                //15
                                newRow += `
<td align="center">
<input type="text" name="items[${rowIndex}][remarks]" class="expened-text"   value="${item.remarks}" >
</td>`;
                                newRow += `
                                <input type="hidden" value="${item.bill}" id="file${rowIndex}" name="items[${rowIndex}][bill]"
                                     >
                            `
                                newRow += `  <td align="center">
                            <button class="button" onclick="viewBills(${rowIndex})">View Bill</button>
                        </td>`

                                $('#myDataTable tbody').append(newRow);
                                // $(`#title${rowIndex}`).css('display', 'none')
                                // $(`#branch${rowIndex}`).css('display', 'none')
                                // $(`#account${rowIndex}`).css('display', 'none')
                                total = total + parseInt(item
                                    .total_budget_amount)
                                $('.select2').select2();
                                $('#amount').val(total)
                                $('#total_amount').val(total)

                                $('#total').html(total)
                                // $('#myDatatable td:nth-child(1)').hide();

                                rowIndex++;
                            })
                        })
                        // $('.hide-column').hide()

                    }
                    // $('.hide-column').hide()
                })

                // $('.hide-column').hide()

            } else {
                alert('select the all required field before load')
                $('.hide-column').hide()
            }

            $('.hide-column').hide()
            $('#myDataTable tbody tr td.hide-column').hide();
        })
    })
</script>
@endsection