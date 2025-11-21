@extends('layout.finance_main')

{{-- @extends('layout.finance_main') --}}
@section('title', 'COMPARATIVE STATEMENT')

@section('main')

    <!-- Add Font Awesome CDN link to your head tag -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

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




        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 6px 154px;
            font-size: 15px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            border-radius: 5px;
            border: 2px solid transparent;
            cursor: pointer;
            position: relative;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease-in-out;
        }

        .btn i {
            margin-right: 10px;
            font-size: 20px;
        }

        .btn-succ {
            background-color: #28a745;
            color: #fff;
            border: 2px solid #28a745;
        }

        .btn-dan {
            background-color: #dc3545;
            color: #fff;
            border: 2px solid #dc3545;
        }

        .btn-prim {
            background-color: #007bff;
            color: #fff;
            border: 2px solid #007bff;
        }

        .btn-inf {
            background-color: #17a2b8;
            color: #fff;
            border: 2px solid #17a2b8;
        }

        .btn:hover {
            /* transform: scale(1.05); */
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
            /* background-color: rgba(0, 0, 0, 0.05); */
        }

        .btn-succ:hover {
            /* box-shadow: 0 6px 20px rgba(40, 167, 69, 0.3); */
            border-color: #28a745;
        }

        .btn-dan:hover {
            /* box-shadow: 0 6px 20px rgba(220, 53, 69, 0.3); */
            border-color: #dc3545;
        }

        .btn-prim:hover {
            /* box-shadow: 0 6px 20px rgba(0, 123, 255, 0.3); */
            border-color: #007bff;
        }

        .btn-inf:hover {
            /* box-shadow: 0 6px 20px rgba(23, 162, 184, 0.3); */
            border-color: #17a2b8;
        }

        .btn:focus {
            outline: none;
            box-shadow: 0 0 0 3px rgba(0, 123, 255, 0.25);
        }

        /* @keyframes pulse {
            0% {
                transform: scale(1);
                opacity: 0.9;
            }

            50% {
                transform: scale(1.1);
                opacity: 1;
            }

            100% {
                transform: scale(1);
                opacity: 0.9;
            }
        } */
/* 
        .btn:hover {
            animation: pulse 1s infinite;
        } */

        .btn span {
            position: relative;
            display: inline-block;
            transition: color 0.3s ease-in-out;
        }

        /* .btn:hover span {
            color: #fff;
        } */

        .btn:hover i {
            transform: rotate(360deg);
            transition: transform 0.3s ease;
        }

        .btn-succ:hover::before,
        .btn-dan:hover::before,
        .btn-prim:hover::before,
        .btn-inf:hover::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 5px;
            /* animation: bg-glow 1.5s ease-out infinite; */
        }

      

        strong a {
            color: #fb9678 !important;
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
                    <div class="tab-content row">
                        <div style="width: 100%" class="tab-pane active" id="home7" role="tabpanel">

                            <div class="form-head mb-2 text-center">
                                <div class="white-box p-1">
                                    <h4>PURCHASE MANAGEMENT SYSTEM</h4>
                                    <h4 class="titlecomp" id="titlecomp"></h4>
                                    <h4>@yield('title')</h4>
                                </div>
                            </div>
                            @if (in_array($signing, ['pending', 'hold']))

                                <div class="nav nav-tabs" id="nav-tab" role="tablist"
                                    style="gap: 3px; display: grid !important; grid-template-columns: 1fr 1fr 1fr 1fr 1fr 1fr 1fr !important;  border-block-start: 2px solid #343a40; padding-top: 10px; padding-bottom: 2%;">

                                    <a href="#" class="btn btn-succ" data-action="approved">
                                        <i class="fas fa-check-circle"></i> Approve
                                    </a>
                                    <a href="#" class="btn btn-dan" data-action="rejected">
                                        <i class="fas fa-times-circle"></i> Reject
                                    </a>
                                    <a href="#" class="btn btn-prim" data-action="revert">
                                        <i class="fas fa-undo"></i> Revert
                                    </a>
                                    @if ($signing != 'hold')
                                        <a href="#" class="btn btn-inf" data-action="hold">
                                            <i class="fas fa-pause-circle"></i> Hold
                                        </a>
                                    @endif

                                    <!-- Modal -->
                                    <div id="remarkModal" class="modal fade" tabindex="-1" role="dialog">
                                        <div class="modal-dialog" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Enter Remark</h5>
                                                    <button type="button" class="close" data-dismiss="modal"
                                                        aria-label="Close">
                                                        <span aria-hidden="true">&times;</span>
                                                    </button>
                                                </div>
                                                <div class="modal-body">
                                                    <form id="remarkForm">
                                                        <div class="form-group">
                                                            <label for="remark">Remark:</label>
                                                            <p style="color: red">Characters cannot be more than 400</p>
                                                            <textarea rows="4" id="remark" class="form-control" maxlength="400" required></textarea>
                                                        </div>
                                                        <button type="submit" class="btn btn-primary">Submit</button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>



                                </div>
                            @else
                                <p style="color: red;text-align:center"> current comparative statement status is
                                    {{ $signing }}</p>
                            @endif
                            <div class="row">
                                <div style="width: 80%; ">
                                    <form style="margin: 10px" id="vendor" action="">
                                        @php

                                            $signingForms = DB::table('signing_form')
                                                ->join('employees', 'employees.emp_id', '=', 'signing_form.sign_by')
                                                ->where('form_no', $cs->cs_no)
                                                ->where('step', '!=', $step)
                                                ->where('form_type', 'cs')

                                                ->get();
                                        @endphp
                                        @foreach ($signingForms as $form)
                                            @if ($form->remarks != null)
                                                <div class="form-item">
                                                    <p>Step: {{ $form->step }}</p>
                                                    <p>Status:
                                                        <span
                                                            class="status {{ $form->status == 'revert' ? 'status-revert' : 'status-approved' }}">
                                                            {{ ucfirst($form->status) }}
                                                        </span>
                                                    </p>
                                                    <p>
                                                        @if ($form->status == 'revert')
                                                            Revert
                                                        @else
                                                            Sign
                                                        @endif By: {{ $form->emp_name }}
                                                    </p>

                                                    @if (!empty($form->remarks))
                                                        <div
                                                            class="remark-box {{ $form->status == 'revert' ? 'remark-revert' : 'remark-approved' }}">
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
                                            @endif
                                        @endforeach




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
                                                            value="{{ $cs->cs_no }}">
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class= "form-group">

                                                        <label class="mb-0 font-weight-bold">RFQ No.</label>

                                                        <select class="form-select custom-select select2 fetchloi"
                                                            id="rfq_no" name="rfq_no"
                                                            style="border: 2px solid #c1c1c1;height: 32px !important;">
                                                            <option value="{{ $cs->rfq_no }}" selected>
                                                                {{ $cs->rfq_no }}
                                                            </option>

                                                            {{-- @foreach ($rfq as $val)
                                                        <option value="{{ $val->rfq_no }}">{{ $val->rfq_no }}
                                                        </option>
                                                    @endforeach --}}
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

                                                                <option value="{{ $cs->no_of_vendors }}" selected>
                                                                    {{ $cs->no_of_vendors }}</option>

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
                                                            @if ($cs->compare_type == 'lowest_total')
                                                                <option value="lowest_total" selected>Lowest Total</option>
                                                            @else
                                                                <option value="item_wise" selected>Item Wise</option>
                                                            @endif
                                                        </select>


                                                    </div>

                                                </div>
                                                <div class="col-md-1">

                                                </div>
                                            </div>
                                        </div>


                                        <div class="container mb-3 justify-content-center border pt-0 py-1 rounded row-with-shadow"
                                            style="border-inline: 7px solid #16365c !important;">
                                            <div class="row justify-content-center align-items-center g-2">
                                                <div class="col-sm-1 hide-input">
                                                    <h6 class="mb-0 font-weight-bold" style="text-align: right;">Company
                                                    </h6>
                                                </div>
                                                <div class="col-md-3">
                                                    <input type="text" style="text-align: left; background-color:white"
                                                        placeholder="Company Code" id="company_code" name="company_code"
                                                        class="form-control submitted" value="{{ $cs->company_code }}"
                                                        readonly>
                                                </div>
                                                <div class="col-md-8">
                                                    <input type="text" style="text-align: left;"
                                                        placeholder="Company Name" id="company_title"
                                                        class="form-control submitted" value="{{ $cs->company_name }}"
                                                        readonly>
                                                </div>
                                                <div class="col-sm-1 hide-input">
                                                    <h6 class="mb-0 font-weight-bold" style="text-align: right;">Expense
                                                        Account
                                                    </h6>
                                                </div>
                                                <div class="col-md-3">
                                                    <input type="text" style="text-align: left; background-color:white"
                                                        placeholder="Expense Account Code" id="expense_code"
                                                        name="expense_code" class="form-control submitted"
                                                        value="{{ $cs->gl_acc_code }}" readonly>
                                                </div>
                                                <div class="col-md-8">
                                                    <input type="text" style="text-align: left;"
                                                        placeholder="Expense Account Name" id="expense_title"
                                                        class="form-control submitted" value="{{ $cs->gl_acc }}"
                                                        readonly>
                                                </div>
                                                <div class="col-sm-1 hide-input">
                                                    <h6 class="mb-0 font-weight-bold" style="text-align: right;">
                                                        Description</h6>
                                                </div>
                                                <div class="col-md-11">
                                                    <input type="text" style="text-align: left;"
                                                        placeholder="Description" name="description"
                                                        class="form-control submitted" value="{{ $cs->description }}"
                                                        readonly>
                                                </div>
                                            </div>
                                        </div>
                                        {{-- <button class="mt-4 mt-0 button" id="export_csv" style="display: none" type="button"
                                    onclick="exportCSVExcel()">Excel Export</button> --}}
                                        @if ($cs->compare_type == 'item_wise')

                                            <h1>Check Line Item Data in pdf report</h1>

                                            <table id="requests-table"
                                                class="table table-responsive display table-bordered table-striped no-wrap d-none">
                                                @php
                                                    $debit_amount = 0;
                                                    $total = [];
                                                    $discount = [];
                                                    $final_total = 0;
                                                @endphp
                                                <thead class="d-none">
                                                    <tr>
                                                        <th>SNo</th>
                                                        <th>Institute</th>
                                                        <th>Department</th>
                                                        <th>Item</th>
                                                        <th>Mou</th>
                                                        <th>Brand</th>
                                                        <th>Rejected QTY</th>
                                                        <th>Requested QTY</th>
                                                        <th>Total QTY</th>
                                                        @foreach ($col as $index => $item)
                                                            <th colspan="1">{{ $item->vendor_company_name }}</th>
                                                            @php
                                                                $discount[$index] = $item->discount;
                                                                $total[$index] = 0;
                                                            @endphp
                                                        @endforeach
                                                        <th>Item Specification</th>

                                                    </tr>
                                                </thead>
                                                <tbody class="d-none">


                                                    @foreach ($rows as $index => $item)
                                                        <tr>
                                                            <td>{{ $index + 1 }}</td>
                                                            <td>{{ $item->institute }}</td>
                                                            <td>{{ $item->department_name }}</td>
                                                            <td>{{ $item->item }}</td>
                                                            <td>{{ $item->measurement_of_unit_code }}</td>
                                                            <td>{{ $item->measurement_of_unit_code }}</td>
                                                            <td>{{ $item->rejected_qty }}</td>
                                                            <td>{{ $item->required_qty }}</td>
                                                            <td>{{ $item->total_qty }}</td>
                                                            @for ($i = 0; $i < count($item->per_item_total); $i++)
                                                                {{-- <td>{{ $item['unit_price'][$i]}}</td>   --}}

                                                                <td>
                                                                    <div><input class="readonly-checkbox" type="checkbox"
                                                                            name="status[{{ $index }}][{{ $i }}]"
                                                                            id=""
                                                                            @if ($item->status[$i] == 'approved') checked @endif><input
                                                                            class="expened-text" type="number"
                                                                            name="total[{{ $index }}][{{ $i }}]"
                                                                            value="{{ $item->per_item_total[$i] * $item->required_qty }}">
                                                                </td>
                                                                @php
                                                                    if (
                                                                        isset($total[$i]) &&
                                                                        $item->status[$i] == 'approved'
                                                                    ) {
                                                                        $total[$i] +=
                                                                            $item->per_item_total[$i] *
                                                                            $item->required_qty;
                                                                    } elseif ($item->status[$i] == 'approved') {
                                                                        $total[$i] =
                                                                            $item->per_item_total[$i] *
                                                                            $item->required_qty;
                                                                    }
                                                                @endphp
                                                            @endfor

                                                            <td></td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                                <tfoot id="foot3" class="d-none">
                                                    <tr>
                                                        <th style="border:0px !important" colspan="7"></th>

                                                        <td style="border:3px solid  !important" colspan="2">total
                                                            after
                                                            discount</td>

                                                        @foreach ($total as $index => $item)
                                                            <td style="border:3px solid  !important"><input
                                                                    class="expened-text" type="number"
                                                                    name="total_after[{{ $index }}]"
                                                                    value="{{ intval($total[$index]) - intval($discount[$index]) }}">
                                                            </td>
                                                            @php
                                                                $final_total +=
                                                                    intval($total[$index]) - intval($discount[$index]);
                                                            @endphp
                                                        @endforeach
                                                        <td style="border:3px solid  !important;background-color: lightgreen !important"
                                                            colspan="3"><input class="expened-text" type="number"
                                                                name="final_total[{{ $index }}]"
                                                                value="{{ $final_total }}"></td>
                                                        {{-- <th>{{ $credit_amount }}</th> --}}

                                                    </tr>

                                                </tfoot>

                                                <tfoot id="foot1" class="d-none">
                                                    <tr>
                                                        <th style="border:0px !important" colspan="7"></th>

                                                        <td style="border:3px solid  !important" colspan="2">Total</td>

                                                        @foreach ($total as $item)
                                                            <th style="border:3px solid  !important"><input
                                                                    class="expened-text" type="number"
                                                                    name="in_total[{{ $index }}]"
                                                                    value="{{ $item }}"></th>
                                                        @endforeach
                                                        {{-- <th>{{ $credit_amount }}</th> --}}

                                                    </tr>

                                                </tfoot>
                                                <tfoot id="foot3" class="d-none">
                                                    <tr>
                                                        <th style="border:0px !important" colspan="7"></th>

                                                        <td style="border:3px solid  !important" colspan="2">discount
                                                        </td>

                                                        @foreach ($discount as $index => $item)
                                                            <td style="border:3px solid  !important"><input
                                                                    class="expened-text" type="number"
                                                                    name="discount[{{ $index }}]"
                                                                    value="{{ $item }}"></td>
                                                        @endforeach
                                                        {{-- <th>{{ $credit_amount }}</th> --}}

                                                    </tr>
                                                </tfoot>
                                            </table>
                                        @else
                                            <h1>Check line item data in pdf report</h1>
                                            <table id="requests-table d-none"
                                                class="table table-responsive display table-bordered table-striped no-wrap">

                                                <thead class="d-none">
                                                    <tr>
                                                        <th style="border:0px !important" colspan="9"></th>
                                                        @foreach ($col as $index => $item)
                                                            <th colspan="1"><input class="readonly-checkbox"
                                                                    type="checkbox" name="status[{{ $index }}]"
                                                                    id=""
                                                                    @if ($item->cs_status == 'approved') checked @endif></th>
                                                        @endforeach
                                                        <th>Item Specs</th>

                                                    </tr>
                                                </thead>
                                                <thead class="d-none">
                                                    <tr>
                                                        <th>SNo</th>
                                                        <th>Faculty</th>
                                                        <th>Department</th>
                                                        <th>Item</th>
                                                        <th>Mou</th>
                                                        <th>Brand</th>
                                                        <th>Rejected QTY</th>
                                                        <th>Requested QTY</th>
                                                        <th>Total QTY</th>
                                                        @foreach ($col as $item)
                                                            <th colspan="1">{{ $item->vendor_company_name }}</th>
                                                        @endforeach
                                                        <th>Item Specs</th>

                                                    </tr>
                                                </thead>
                                                <tbody class="d-none">
                                                    @php
                                                        $debit_amount = 0;
                                                        $total = [];
                                                        $discount = [];
                                                    @endphp

                                                    @foreach ($rows as $item)
                                                        <tr>
                                                            <td>{{ $item['sno'] }}</td>
                                                            <td>{{ $item['faculty'] }}</td>
                                                            <td>{{ $item['department'] }}</td>
                                                            <td>{{ $item['item_name'] }}</td>
                                                            <td>{{ $item['unit'] }}</td>
                                                            <td>{{ $item['brand'] }}</td>
                                                            <td>{{ $item['rejected_qty'] }}</td>
                                                            <td>{{ $item['required_qty'] }}</td>
                                                            <td>{{ $item['total_qty'] }}</td>
                                                            @for ($i = 0; $i < count($item['unit_price']); $i++)
                                                                {{-- <td>{{ $item['unit_price'][$i]}}</td>   --}}
                                                                <td>{{ $item['total'][$i] }}</td>
                                                                @php
                                                                    if (isset($total[$i])) {
                                                                        $total[$i] = $total[$i] + $item['total'][$i];
                                                                    } else {
                                                                        $total[$i] = $item['total'][$i];
                                                                    }
                                                                    $discount[$i] = $item['discount'];
                                                                    // $all = $item['all_total'];
                                                                @endphp
                                                            @endfor

                                                            <td></td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                                <tfoot id="foot3" class="d-none">
                                                    <tr>
                                                        <th style="border:0px !important" colspan="7"></th>

                                                        <td style="border:3px solid  !important" colspan="2">total
                                                            after
                                                            discount</td>

                                                        @foreach ($total as $index => $item)
                                                            <td style="border:3px solid  !important"><input
                                                                    class="expened-text" type="number"
                                                                    name="total_after[{{ $index }}]"
                                                                    value="{{ intval($total[$index]) - intval($discount[$index]) }}">
                                                            </td>
                                                        @endforeach

                                                        {{-- <th>{{ $credit_amount }}</th> --}}

                                                    </tr>

                                                </tfoot>

                                                <tfoot id="foot1" class="d-none">
                                                    <tr>
                                                        <th style="border:0px !important" colspan="7"></th>

                                                        <td style="border:3px solid  !important" colspan="2">Total</td>

                                                        @foreach ($total as $item)
                                                            <th style="border:3px solid  !important"><input
                                                                    class="expened-text" type="number"
                                                                    name="in_total[{{ $index }}]"
                                                                    value="{{ $item }}"></th>
                                                        @endforeach
                                                        {{-- <th>{{ $credit_amount }}</th> --}}

                                                    </tr>

                                                </tfoot>
                                                <tfoot id="foot3" class="d-none">
                                                    <tr>
                                                        <th style="border:0px !important" colspan="7"></th>

                                                        <td style="border:3px solid  !important" colspan="2">discount
                                                        </td>

                                                        @foreach ($discount as $index => $item)
                                                            <td style="border:3px solid  !important"><input
                                                                    class="expened-text" type="number"
                                                                    name="discount[{{ $index }}]"
                                                                    value="{{ $item }}"></td>
                                                        @endforeach
                                                        {{-- <th>{{ $credit_amount }}</th> --}}

                                                    </tr>
                                                </tfoot>
                                            </table>

                                        @endif
                                    </form>
                                </div>
                                <div style="width: 20%">
                                    <div style="border-radius:0px !important" class="form-head mb-2 text-center">
                                        <h4>Document Required</h4>
                                    </div>
                                    <h4 style="text-align: center;text-decoration:underline">Comparative Statement</h4>
                                    <a target="_blank" style="text-align:center;margin-bottom:5px"
                                        href="/comparative/statement/print/{{ $cs->cs_no }}">

                                        <i style="color: #3a825f;" class="fas fa-print mr-4"> CS </i>
                                    </a>
                                    <h4 style="text-align: center;text-decoration:underline">Letter of Indent</h4>

                                    @php
                                        $rfp = DB::table('request_for_quotation')
                                            ->join(
                                                'request_for_quotation_item',
                                                'request_for_quotation_item.rfq_id',
                                                '=',
                                                'request_for_quotation.id',
                                            )
                                            ->where('request_for_quotation.rfq_no', $cs->rfq_no)
                                            ->pluck('rfp_no')
                                            ->toArray();

                                        $rfp = array_unique($rfp);
                                        $all_loi = [];
                                        foreach ($rfp as $key => $value) {
                                            $loi = DB::table('request_for_purchase')
                                                ->join(
                                                    'request_for_purchase_loi',
                                                    'request_for_purchase_loi.ref_id',
                                                    '=',
                                                    'request_for_purchase.id',
                                                )
                                                ->where('request_for_purchase.rfp_no', $value)
                                                ->pluck('loi_no')
                                                ->toArray();

                                            // dd($loi);
                                            $loi = array_unique($loi);
                                            foreach ($loi as $key => $val) {
                                                $all_loi[] = $val;
                                            }
                                        }

                                        $rfqv = DB::table('request_for_quotation_by_vendor')
                                            ->join(
                                                'acc_vendor_profile',
                                                'acc_vendor_profile.id',
                                                '=',
                                                'request_for_quotation_by_vendor.vendor_id',
                                            )
                                            ->where('rfq_no', $cs->rfq_no)
                                            ->get();
                                    @endphp

                                    @foreach ($all_loi as $item)
                                        <a target="_blank" style="text-align:center;margin-bottom:5px"
                                            href="/letter/indent/pdf/{{ $item }}">

                                            <i style="color: #3a825f;" class="fas fa-print mr-4"> LOI NO
                                                {{ $item }}</i>
                                        </a>
                                    @endforeach
                                    <hr style="color: black">
                                    <h4 style="text-align: center;margin-top:10px;text-decoration:underline">Quotation By
                                        Vendor</h4>

                                    @foreach ($rfqv as $item)
                                        <a target="_blank" style="text-align:center"
                                            href="/vendor/quotation/print/{{ $item->rfqv_no }}">

                                            <i style="color: #3a825f;" class="fas fa-print mr-4">
                                                {{ $item->vendor_company_name }}</i>
                                        </a>
                                        @if (isset($item->vendor_file))
                                            <a target="_blank" style="text-align:center"
                                                href="{{ asset('public/vendor/quotations/' . $item->vendor_file) }}">
                                                <i style="color: red;" class="fas fa-print mr-4"> Vendor document</i>
                                            </a>
                                        @endif


                                        <hr>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                    </div>
                </div>




            </div>
        </div>
    </div>
    <script>
        document.getElementById('remark').addEventListener('input', function() {
            var value = this.value;
            // Remove any `/` or `\` characters
            value = value.replace(/[/\\]/g, '');
            this.value = value;
        });
    </script>
    <script>
        $(document).ready(function() {
            let actionUrl = '';
            const csNo = "{{ $cs->cs_no }}"; // Adjust according to your framework/template engine
            const step = "{{ $step }}"; // Adjust according to your framework/template engine

            // Handle button click
            $('a[data-action]').click(function(event) {
                event.preventDefault();
                const action = $(this).data('action');
                actionUrl = `/comparative/statement/action/${csNo}/${step}/${action}`;
                $('#remarkModal').modal('show');
            });

            // Handle form submission
            $('#remarkForm').submit(function(event) {
                event.preventDefault();
                const remark = $('#remark').val();
                $('#remarkModal').modal('hide');
                // Encode the remark for URL safety
                const encodedRemark = encodeURIComponent(remark);
                // Redirect to the action URL with the remark included in the path
                window.location.href = `${actionUrl}/${encodedRemark}`;
            });
        });
    </script>

@endsection
@section('scripts')


@endsection
