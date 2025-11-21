@extends('layout.finance_main')
@section('title', 'ASSIGN SUBGL TO RETURN TYPES')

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
            font-size: 10px;
        }

        tbody tr td {
            font-size: 10px;
        }

        .fixed-header .page-wrapper,
        .fixed-layout .page-wrapper {
            padding-top: 17px !important;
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
            max-width: 900px;
            background-color: #fefefe;
            padding: 20px;
            position: relative;
        }

        .close {
            position: absolute;
            top: 0px;
            right: 5px;
            color: #0b0909;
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
    </style>

    <div class="row">
        
    </div>
    <div class="card">

        <div class="card-body">
            <div>
                <div class="form-head mb-2 text-center">
                    <div class="white-box p-1">
                        <h4>Acounting Management System</h4>
                        <h4>Hamdard University</h4>
                        <h4>@yield('title')</h4>
                    </div>
                </div>
            </div>
            <div class="container mt-5">
                <div class="col-md-12">
                    @if (session()->has('status'))
                        <div class="alert alert-success">
                            {{ session()->get('status') }}
                        </div>
                    @endif
        
                    @if (session()->has('errors'))
                        <div class="alert alert-danger">
                            {{ session()->get('errors')}}
                        </div>
                    @endif
                </div>
            <div class="card shadow-sm">
                <div class="card-header bg-dark text-white" style="background-color: #333f4f !important;">
                    <h4 class="mb-0">{{ isset($refundType) ? 'Edit Assign SUBGL to Refund Types' : 'Create Assign SUBGL to Refund Types' }}</h4>
                </div>
                <div class="card-body">
                    <form action="{{ isset($refundType) ? route('refund_types_assign_subgl.save', $refundType->sub_gl_debit) : route('refund_types_assign_subgl.save') }}" method="POST">
                        @csrf
                        <div class="row mb-3 align-items-center">
                            <label for="sub_gl_debit" class="col-md-2 col-form-label font-weight-bold">Refund Types:</label>
                            <div class="col-md-4">
                                @php
                                    $subgl_list = DB::table('acc_sub_gl_accounts')->get();
                                    $banklist = DB::table('acc_sub_gl_accounts')
                                    ->join('acc_gl_accounts','acc_sub_gl_accounts.gl_acc','=','acc_gl_accounts.gl_acc_code')
                                    ->join('acc_group_accounts','acc_group_accounts.group_acc_code','=','acc_gl_accounts.group_acc_is_bs')
                                    ->where('acc_group_accounts.group_acc_code','302001')
                                    ->get();

                                    $refund_types = DB::table('refund_types')->get();

                                @endphp
                                @if(isset($refundType))
                                <strong>{{DB::table('refund_types')->where('id',$refundType->refund_types_id)->pluck('refund_type')->first()}}</strong>
                                <input type="hidden" name="refund_types" readonly value="{{$refundType->refund_types_id}}"
                                class="expened-text">
                                   @else 
                            
                                <select 
                                    class="form-select select2" 
                                    id="refund_types" 
                                    name="refund_types"
                                >
                                    <option value="">--- Select ---</option>
                                    @foreach ($refund_types as $type)
                                        <option 
                                            value="{{ $type->id }}" 
                                            {{ old('refund_types', $refundType->refund_types_id ?? '') == $type->id ? 'selected' : '' }}
                                        >
                                            {{ $type->refund_type }} 
                                        </option>
                                    @endforeach
                                </select>
                                @error('refund_types')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                                @endif
                            </div>
                            
                        </div>
                        <!-- Company Selection -->
                        <div class="row mb-3 align-items-center">
                            <label for="sub_gl_debit" class="col-md-2 col-form-label font-weight-bold">Sub GL Debit:</label>
                            <div class="col-md-4">
                                @if(isset($refundType))
                                <strong>{{DB::table('acc_sub_gl_accounts')->where('sub_gl_acc_code',$refundType->sub_gl_debit)->pluck('sub_gl_acc')->first()}}</strong>

                                <input type="hidden" name="sub_gl_debit" readonly value="{{$refundType->sub_gl_debit}}"
                                class="expened-text">
                                   @else 
                            
                                <select 
                                    class="form-select select2" 
                                    id="sub_gl_debit" 
                                    name="sub_gl_debit"
                                >
                                    <option value="">--------- Select ---------</option>
                                    @foreach ($subgl_list as $list)
                                        <option 
                                            value="{{ $list->sub_gl_acc_code }}" 
                                            data-subgl-name="{{ $list->sub_gl_acc }}"
                                            {{ old('sub_gl_debit', $refundType->sub_gl_debit ?? '') == $list->sub_gl_acc_code ? 'selected' : '' }}
                                        >
                                            {{ $list->sub_gl_acc }} ({{ $list->sub_gl_acc_code }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('sub_gl_debit')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                                @endif
                            </div>
                            
                        </div>
                        <div class="row mb-3 align-items-center">
                            <label for="sub_gl_debit" class="col-md-2 col-form-label font-weight-bold">Sub GL Credit:</label>
                            <div class="col-md-4">
                                
                                <select 
                                    class="form-select select2" 
                                    id="sub_gl_credit" 
                                    name="sub_gl_credit"
                                >
                                    <option value="">--------- Select ---------</option>
                                    @foreach ($subgl_list as $list)
                                        <option 
                                            value="{{ $list->sub_gl_acc_code }}" 
                                            data-subgl-name="{{ $list->sub_gl_acc }}"
                                            {{ old('sub_gl_credit', $refundType->sub_gl_credit ?? '') == $list->sub_gl_acc_code ? 'selected' : '' }}
                                        >
                                            {{ $list->sub_gl_acc }} ({{ $list->sub_gl_acc_code }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('sub_gl_credit')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            
                        </div>
                        <div class="row mb-3 align-items-center">
                            <label for="sub_gl_debit" class="col-md-2 col-form-label font-weight-bold">Sub GL BANK:</label>
                            <div class="col-md-4">
                               
                                <select 
                                    class="form-select select2" 
                                    id="sub_gl_bank" 
                                    name="sub_gl_bank"
                                >
                                    <option value="">--------- Select ---------</option>
                                    @foreach ($banklist as $list)
                                        <option 
                                            value="{{ $list->sub_gl_acc_code }}" 
                                            data-subgl-name="{{ $list->sub_gl_acc }}"
                                            {{ old('sub_gl_bank', $refundType->sub_gl_bank ?? '') == $list->sub_gl_acc_code ? 'selected' : '' }}
                                        >
                                            {{ $list->sub_gl_acc }} ({{ $list->sub_gl_acc_code }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('sub_gl_bank')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            
                        </div>
                        <div class="row mb-3 align-items-center">
                            <label for="con_type" class="col-md-2 col-form-label font-weight-bold">Condition type:</label>
                            <div class="col-md-4">
                               
                                <select 
                                    class="form-select select2" 
                                    id="con_type" 
                                    name="con_type"
                                >
                                    <option value="">--------- Select ---------</option>
                                    <option value="hostel_status" @if(isset($refundType) && $refundType->condition_type == 'hostel_status')
                                        selected
                                    @endif>Hostel Status</option>
                                    <option value="status" @if(isset($refundType) && $refundType->condition_type == 'status')
                                        selected
                                        @endif>Student Status</option>
                                        <option value="transport_status" @if(isset($refundType) && $refundType->condition_type == 'transport_status')
                                            selected
                                            @endif>Transport Status</option>
                                    

                                     
                                </select>
                                @error('con_type')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            
                        </div>
                        <div class="row mb-3 align-items-center">
                            <label for="student_status" class="col-md-2 col-form-label font-weight-bold">Condition Status:</label>
                            <div class="col-md-4">
                               
                                <select 
                                    class="form-select select2" 
                                    id="student_status" 
                                    name="student_status"
                                >
                                    <option value="">--------- Select ---------</option>
                                    <option value="Alumni" @if(isset($refundType) && $refundType->student_status == 'Alumni')
                                        selected
                                    @endif>Alumni</option>
                                    <option value="Active" @if(isset($refundType) &&  $refundType->student_status == 'Active')
                                        selected
                                    @endif>Active</option>
                                    <option value="Inactive" @if( isset($refundType) &&  $refundType->student_status == 'Inactive')
                                        selected
                                    @endif>Inactive</option>
                                    <option value="Left" @if( isset($refundType) && $refundType->student_status == 'Left')
                                        selected
                                    @endif>Left</option>

                                     
                                </select>
                                @error('student_status')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            
                        </div>
                        <div class="row mb-3 align-items-center">
                            <label for="ledger_type" class="col-md-2 col-form-label font-weight-bold">Ledger type:</label>
                            <div class="col-md-4">
                               
                                <select 
                                    class="form-select select2" 
                                    id="ledger_type" 
                                    name="ledger_type"
                                >
                                    <option value="">--------- Select ---------</option>
                                    <option value="Normal" @if(isset($refundType) && $refundType->ledger_type == 'Normal')
                                        selected
                                    @endif>Normal</option>
                                    <option value="Fee Related" @if(isset($refundType) &&  $refundType->ledger_type == 'Fee Related')
                                        selected
                                    @endif>Fee Related</option>
                                    <option value="Hostel Related" @if( isset($refundType) &&  $refundType->ledger_type == 'Hostel Related')
                                        selected
                                    @endif>Hostel Related</option>
                                    {{-- <option value="Left" @if( isset($refundType) && $refundType->ledger_type == 'Left')
                                        selected
                                    @endif>Left</option> --}}

                                     
                                </select>
                                @error('ledger_type')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            
                        </div>
                        <div class="row mb-3 align-items-center">
                            <label for="remarks" class="col-md-2 col-form-label font-weight-bold">Remarks / Narration / Description:</label>
                            <div class="col-md-4">
                               
                              <textarea name="remarks" id="" cols="100" rows="5" required> @if( isset($refundType) )
                               {{$refundType->remarks}}
                            @endif</textarea>
                                @error('remarks')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            
                        </div>
                        <!-- Refund Type -->
                     
        
                        <!-- Action Buttons -->
                        <div class="row">
                            <div class="col-md-12 text-end">
                                <a href="{{ route('refund_types_assign_subgl.index') }}" class="btn btn-secondary me-2">Back</a>
                                <button type="submit" class="btn btn-primary">
                                    {{ isset($refundType) ? 'Update' : 'Assign' }}
                                </button>
                            </div>
                        </div>
                    </form>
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
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert2/11.10.8/sweetalert2.all.js"></script>
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <script>
       
    </script>
@endsection
