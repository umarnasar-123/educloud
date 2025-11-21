@extends('layout.finance_main')

{{-- @extends('layout.finance_main') --}}
@section('title', 'LETTER OF INDENT')

@section('main')
{{-- {{ dd(1) }} --}}


    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">

    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    <!-- Include Select2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>



    <link href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css" rel="stylesheet">



    <style>
        .swal2-icon-content {
            display: none !important;
        }

        div#ui-datepicker-div {
            width: 350px;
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

        button.btn.btn-info {

            /* padding-left: 9.2px;
                                                                                                                                                                                                                        padding-right: 9px; */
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
            text-align: left;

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
            background-color: #007ee5;
            color: white;
            cursor: pointer;
            width: 35%;
        }

        .formbold-btn:hover {
            box-shadow: 0px 3px 8px rgba(0, 0, 0, 0.05);
        }

        .hidden {
            display: none;
        }

        .remarks {
            margin-top: 20px;
            font-size: 15px;
            font-weight: 400;
        }

        .remarks-p {
            border: 1px solid #000;
            padding: 10px;
            font-size: 12px;
            margin-top: 5px;
        }
    </style>

    <div class="card">
        <div class="card-body">
            <div class="tab-content">
                <div class="tab-pane active" id="home7" role="tabpanel">

                    <div class="form-head mb-2 text-center">
                        <div class="white-box p-1">
                            <h4>PURCHASE MANAGEMENT SYSTEM</h4>
                            <h4>{{ $data['loi']->company_name }}</h4>
                            <h4>LETTER OF INDENT</h4>
                        </div>
                    </div>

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
                            <div id="alert-container"></div>
                            @if (session()->has('error'))
                                <div class="alert alert-danger">
                                    {{ session()->get('error') }}
                                </div>
                            @endif
                            @if ($errors->any())
                                <div class="alert alert-danger d-flex align-items-center" role="alert">
                                    <ul>
                                        @foreach ($errors->all() as $error)
                                            <li><svg class="bi flex-shrink-0 me-2" style="margin-top: -2px;" width="23px"
                                                    height="16px" role="img" aria-label="Danger:">
                                                    <use xlink:href="#exclamation-triangle-fill" />
                                                </svg>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                        </div>
                    </div>


                    <div class="">

                        <form class="form pt-3" method="post" enctype="multipart/form-data"
                            action="{{ route('loi-approval-update') }}">
                            @csrf

                            <input type="hidden" name="id" value="{{ base64_encode($data['loi']->id) }}">

                            <div class="nav nav-tabs" id="nav-tab" role="tablist"
                                style="gap: 3px; display: grid !important;
grid-template-columns: 1fr 1fr 1fr 1fr 1fr 1fr 1fr !important;  border-block-start: 2px solid #343a40;
    padding-top: 10px;
    padding-bottom: 2%;">
                                @php
                                    use App\Models\User;
                                    $userRights_edit_enrolment_no = User::userhaspermission(10439);
                                    $userRights_edit_enrolment_no1 = User::userhaspermission(10440);

                                @endphp
                                @if ($userRights_edit_enrolment_no == 1)
                                    <button class="btn btn-dropbox Btn" type="submit" name="submit_type" id="save"
                                        value="save">Execute Action</button>
                               

                                <!-- Button trigger modal -->
                                <button type="button" class="btn btn-primary" data-toggle="modal"
                                    data-target="#exampleModal">
                                    Assign
                                </button>
                                <button class="btn btn-dropbox revert-loino-{{ $data['loi']->loi_no }} Btn" type="button"
                                    onclick="revertLoi({{ $data['loi']->id }}, '{{ $data['loi']->loi_no }}')">Revert</button>
                                    @endif
                                    @if ($userRights_edit_enrolment_no1 == 1)
                                    <button type="button" class="btn btn-primary" data-toggle="modal"
                                    data-target="#exampleModal1">
                                        Verified
                                    </button>
                                    @endif
                                    <a type="button" class="btn btn-primary" href="{{route('loi-list')}}">
                                      back
                                </a>
                                <!-- Modal -->
                                <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog"
                                    aria-labelledby="exampleModalLabel" aria-hidden="true">
                                    <div class="modal-dialog" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="exampleModalLabel">Assign Letter of Indent</h5>
                                                <button type="button" class="close" data-dismiss="modal"
                                                    aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <div class="modal-body">
                                                @php
                                                    $employees = DB::table('employees')
                                                        // ->where('ums_institute', 'ADMIN')
                                                        ->where('grade', '>', 4)
                                                        ->where('emp_status', 'Active')
                                                        ->get();
                                                    // dd($employees);
                                                @endphp
                                                <div class="col-md-12">
                                                    <select class="form-select custom-select select2" name="assign_id"
                                                        style="width: 100%;">
                                                        <option value="" selected>--------- Select Employees ---------
                                                        </option>
                                                        @foreach ($employees as $key => $val)
                                                            <option value="{{ $val->emp_id }}">{{ $val->emp_name }} -
                                                                {{ $val->emp_id }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary"
                                                    data-dismiss="modal">Close</button>
                                                <button class="btn btn-primary" type="submit" name="submit_type"
                                                    id="save" value="save">Save</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="modal fade" id="exampleModal1" tabindex="-1" role="dialog"
                                aria-labelledby="exampleModal1Label" aria-hidden="true">
                                <div class="modal-dialog" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="exampleModalLabel">Add remarks for ADMIN Department</h5>
                                            <button type="button" class="close" data-dismiss="modal"
                                                aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                            
                                            
                                            <div class="col-md-12">
                                                <textarea class="input-group mb-0 form-input" name="remarks_by_purchase" id="" cols="30" rows="10"></textarea>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary"
                                                data-dismiss="modal">Close</button>
                                            <button class="btn btn-primary" type="submit" name="submit_type"
                                                id="verified" value="verified">Verified</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            </div>

                            @if (isset($data['loi']->verified_by_purchase))
                                <div class="row mb-3 m-t-40 align-items-center border pt-0 py-2 rounded row-with-shadow"
                                    style="background-color:rgb(168, 216, 168)">

                                    <div class="col-md-12">
                                        <div class= "form-group">
                                            <div class="remarks">
                                                <strong>
                                                    <svg class="bi flex-shrink-0 me-2" style="width: 30px; height: 20px;" role="img"
                                                    aria-label="Success:">
                                                    <use xlink:href="#check-circle-fill" />
                                                </svg>   Verified by Purchase Department
                                                <br>
                                                <br>
                                                <br>
                                                    Remarks by ({{ DB::table('employees')->where('emp_id',$data['loi']->verified_id)->pluck('emp_name')->first() }}
                                                    ({{ $data['loi']->verified_id }})) :
                                                </strong>
                                                <div  class="remarks-p">
                                                    {{ $data['loi']->remarks_by_purchase }}
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @else
                                <div class="row mb-3 m-t-40 align-items-center border pt-0 py-2 rounded row-with-shadow"
                                style="background-color:rgb(221, 100, 100)">

                                <div class="col-md-12">
                                    <div class= "form-group">
                                        <div class="remarks">
                                            <strong>
                                                <svg height="20px" width="30px" version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" 
                                                viewBox="0 0 511.999 511.999" xml:space="preserve">
                                           <path style="fill:#000000;" d="M384.955,256l120.28-120.28c9.019-9.019,9.019-23.642,0-32.66L408.94,6.765
                                               c-9.019-9.019-23.642-9.019-32.66,0l-120.28,120.28L135.718,6.765c-9.019-9.019-23.642-9.019-32.66,0L6.764,103.058
                                               c-9.019,9.019-9.019,23.642,0,32.66l120.28,120.28L6.764,376.28c-9.019,9.019-9.019,23.642,0,32.66l96.295,96.294
                                               c9.019,9.019,23.642,9.019,32.66,0l120.28-120.28l120.28,120.28c9.019,9.019,23.642,9.019,32.66,0l96.295-96.294
                                               c9.019-9.019,9.019-23.642,0-32.66L384.955,256z"/>
                                           </svg>
                                                     NOT Verified by Purchase Department
                                            
                                        </div>
                                    </div>
                                </div>
                            </div>

                            @endif
                            @if (isset($data['loi']->remarks))
                                <div class="row mb-3 m-t-40 align-items-center border pt-0 py-2 rounded row-with-shadow"
                                    style="background-color:rgb(159, 255, 159)">

                                    <div class="col-md-12">
                                        <div class= "form-group">
                                            <div class="remarks">
                                                <strong>
                                                    Remarks by {{ $data['loi']->remarks_by_emp }}
                                                    ({{ $data['loi']->remarks_by }}) :
                                                </strong>
                                                <div class="remarks-p">
                                                    {{ $data['loi']->remarks }}
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif

                            @if (isset($data['loi']->hod_approval_reason))
                            <div class="row mb-3 m-t-40 align-items-center border pt-0 py-2 rounded row-with-shadow"
                                style="background-color:rgb(168, 216, 168)">

                                <div class="col-md-12">
                                    <div class= "form-group">
                                        <div class="remarks">
                                            <strong>
                                                 HOD Approval Remarks
                                            <br>
                                            <br>
                                            <br>
                                                Remarks by ({{ DB::table('employees')->where('emp_id',$data['loi']->hod_approval_by)->pluck('emp_name')->first() }}
                                                ({{ $data['loi']->hod_approval_by }})) :
                                            </strong>
                                            <div  class="remarks-p">
                                                {{ $data['loi']->hod_approval_reason }}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endif

                            <div class="container mb-3 justify-content-center border pt-0 py-2 rounded row-with-shadow"
                                style="
                            /* border: 3px solid; */
border-inline: 9px solid #16365c !important;
">
                                <div class="row justify-content-center align-items-center g-2">
                                    <div class="col-md-2">
                                        <div class= "form-group">
                                            <label class="mb-0 font-weight-bold">LOI No.</label>
                                            <div class="input-group mb-0 form-input">
                                                <input
                                                    type="number"class="submitted form-control custom-placeholder loi_no"
                                                    placeholder="LOI No" name="loi_no"
                                                    value="{{ $data['loi']->loi_no }}" readonly id="loi_no"
                                                    style="border: 2px solid #c1c1c1;height: 32px !important;">
                                                {{-- <input type="hidden" value="{{ $loi_id }}" id="loi_id"> --}}
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                    </div>

                                    <div class="col-md-2">

                                        <div class="form-group">
                                            <label class="mb-0 font-weight-bold">Budget Year</label>
                                            <div class="input-group mb-0 form-input">
                                                <input type="text" class="form-control submitted custom-placeholder"
                                                    placeholder="Budget Year" name="" id="budgetYear"
                                                    style="border: 2px solid #c1c1c1;height: 32px !important;"
                                                    value="{{ $data['loi']->year_name }}" readonly>
                                                {{-- <input type="hidden" id="budgetYearCode" class="submitted"
                                                    name="budget_year" value="{{ $latestBudgetYear->financial_year_code }}"> --}}
                                            </div>
                                        </div>


                                        <div class= "form-group d-none">

                                            <label class="mb-0 font-weight-bold">Fetch Data by Created LOI.</label>

                                            <div class="input-group mb-0 form-input">
                                                <input type="text" class="submitted form-control custom-placeholder"
                                                    placeholder="Fetch Data by Created LOI" name=""
                                                    id="form-input"
                                                    style="border: 2px solid #c1c1c1;height: 32px !important;">

                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                    </div>


                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label class="mb-0 font-weight-bold">Date :</label>
                                            <div class="input-group mb-0 form-input">
                                                <input type="date" name="requisition_date"
                                                    value="{{ $data['loi']->date }}" id="datePicker" placeholder="Date"
                                                    class="submitted form-control" style="height: 32px !important;"
                                                    readonly>
                                                <div class="input-group-append">
                                                    <span class="input-group-text" id="calendar-icon"><i
                                                            class="fas fa-calendar"></i></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                </div>

                            </div>
                            <div class="d-none container mb-3 justify-content-center border pt-0 py-2 rounded row-with-shadow"
                                style="
                            /* border: 3px solid; */
border-inline: 9px solid #16365c !important;">
                                <div class="row justify-content-center align-items-center g-2">


                                    {{-- <div class="col-md-4">

                                    </div> --}}



                                    {{-- <div class="col-md-4" id="budgetControlDiv" style="">
                                        <div class="form-group">
                                            <label class="mb-0 font-weight-bold">Budget Status.</label>
                                            <div class="input-group mb-0 form-input">
                                                <input type="text" class="form-control submitted custom-placeholder"
                                                    readonly placeholder="Budget Status"
                                                    name="budget_status_by_total_cost" id="budgetStatus"
                                                    style="border: 2px solid #c1c1c1;height: 32px !important;">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class= "form-group">
                                            <label class="mb-0 font-weight-bold">Budget Short By Rs.</label>
                                            <div class="input-group mb-0 form-input">
                                                <input type="text" readonly
                                                    class="form-control submitted custom-placeholder" placeholder=""
                                                    name="budget_short_by_rs" id="result2"
                                                    style="border: 2px solid #c1c1c1;height: 32px !important;">

                                            </div>
                                        </div>
                                    </div> --}}

                                </div>
                            </div>

                            <!-- Company Code Row -->
                            <div class="row mb-2 align-items-center border py-2 rounded row-with-shadow"
                                style="
                        /* border: 3px solid; */
                        border-block: 9px solid #16365c !important;">
                                {{-- @if ($column_permission->id) --}}


                                <div class="col-md-1">
                                    <h6 class="mb-0 font-weight-bold">Company</h6>
                                </div>
                                <div class="col-md-3">

                                    <div class="expened-text" align="center">
                                        {{ $data['loi']->company_code }}
                                    </div>
                                    <input type="hidden" name="company_code" value="{{ $data['loi']->company_code }}">

                                </div>

                                <div class="col-md-8">
                                    <input type="text" value="{{ $data['loi']->company_name }}"
                                        placeholder="Company Title" id="company_title" class="form-control" disabled>
                                </div>
                                {{-- @endif --}}

                                <div class="col-sm-1">
                                    <h6 class="mb-0 font-weight-bold">Institute</h6>
                                </div>
                                <div class="col-sm-3">
                                    <div class="expened-text" align="center">
                                        {{ $data['loi']->institute_id }}
                                    </div>
                                    <input type="hidden" name="institute_code"
                                        value="{{ $data['loi']->institute_id }}">
                                </div>

                                <div class="col-md-8">
                                    <input type="text" value="{{ $data['loi']->institute_name }}"
                                        placeholder="Institute Title" id="institute_title" class="form-control" disabled>
                                </div>

                                <div class="col-sm-1 d-none">
                                    <h6 class="mb-0 font-weight-bold">Project</h6>
                                </div>
                                <div class="col-sm-3 d-none">
                                    <div class="expened-text" align="center">
                                        {{ $data['loi']->project_id }}
                                    </div>
                                    <input type="hidden" name="project_code" value="{{ $data['loi']->project_id }}">
                                </div>

                                <div class="col-md-8 d-none">

                                    <input type="text" value="{{ $data['loi']->project_name }}"
                                        placeholder="Project Title" id="project_title" class="form-control" disabled>

                                </div>

                                <div class="col-sm-1 d-none">
                                    <h6 class="mb-0 font-weight-bold">Faculty</h6>
                                </div>
                                <div class="col-sm-3 d-none">
                                    <div class="expened-text" align="center">
                                        {{ $data['loi']->faculty_id }}
                                    </div>
                                </div>


                                <div class="col-md-8 d-none">

                                    <input type="text" value="{{ $data['loi']->faculty_name }}"
                                        placeholder="Faculty Title" id="faculty_title" class="form-control" disabled>

                                </div>

                                {{-- <div class="col-sm-1" style="padding-right: 2px;" id="dpt_hading">
                                    <h6 class="mb-0 font-weight-bold">Department</h6>
                                </div>

                                <div class="col-sm-3" id="dpt_select">
                                    <select class="form-select submitted custom-select dept_listing select2 form-select2"
                                        name="department_id">
                                        <option value="" disabled>--------- Select ---------</option>

                                    </select>
                                </div>

                                <div class="col-md-8" id="dpt_title">

                                    <input type="text" placeholder="Department Title" id="department_title"
                                        class="form-control" disabled>

                                </div> --}}

                                <div class="col-sm-1 " id="gl_hadig">
                                    <h6 class="mb-0 font-weight-bold">Expense Account</h6>
                                </div>

                                <div class="col-sm-3" id="gl_acc_container">
                                    <div class="expened-text" align="center">
                                        {{ $data['loi']->gl_acc_id }}
                                    </div>
                                </div>

                                <div class="col-md-8" id="gl_title_container">

                                    <input type="text" value="{{ $data['loi']->gl_name }}"
                                        placeholder="Expense Account Title" id="gl_title" class="form-control" readonly>

                                </div>

                                <div class="col-md-1">
                                    <h6 class="mb-0 font-weight-bold">Description</h6>
                                </div>
                                <div class="col-md-11">

                                    <div class="input-group mb-1">
                                        <input type="text" value="{{ $data['loi']->description }}"
                                            class="submitted form-control" placeholder="Enter Description"
                                            name="description">

                                    </div>

                                </div>


                            </div>

                            <div class="table-responsive m-t-40">

                                <table id="myDataTable"
                                    class="appendrowtable display nowrap table table-hover table-responsive table-striped table-bordered"
                                    style="width:100%">
                                    <thead style="    color: white;
                        background: #16365c;">

                                        <tr>
                                            <th style="text-align:center;"> <input type="checkbox" disabled
                                                    class="submitted" id="SelectAllRow">
                                            </th>

                                            <th id ="dpt_th">Department/Cost Center</th>
                                            <th>Title Of Item</th>
                                            {{-- <th id="fixed_assets_th" style="display: none;">Fixed Assets Tag No</th> --}}
                                            <th>MOU</th>
                                            <th>Issue Qty</th>
                                            <th>Required Qty</th>
                                            <th>Reject Qty</th>
                                            <th>Purchase Qty</th>
                                            {{-- <th>Qty Available in Store</th>
                                            <th>Required Qty</th> --}}
                                            <th>Brand</th>
                                            <th>Item Specification</th>
                                            {{-- <th>Price of Last Item Purchased/Repaired</th>
                                            <th>Total Cost by Last Item Purchased/Repaired</th>
                                            <th>Budget Available</th>
                                            <th id="budget_status_th" style="">Budget Status</th>
                                            <th class="checkbox-th">
                                                Verified by Store
                                                <span class="line"></span>
                                                <div class="checkbox-wrapper submitted">
                                                    <input type="checkbox" class="submitted" id="selectAllCheckbox">
                                                </div>
                                            </th> --}}

                                            <th>Approved/Reject by Admin <button type="button" class=" badge bg-success"
                                                    onclick="selectAll('approve')">Approve All</button>
                                                <button type="button" class="badge bg-danger "
                                                    onclick="selectAll('reject')">Reject
                                                    All</button>
                                            </th>
                                            <th>Reasons in case of rejection or hold</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php
                                            $total_of_required_qty = 0;
                                        @endphp
                                        @foreach ($data['loi']->items as $index => $item)
                                            <tr>
                                                @php
                                                    $total_of_required_qty += $item->required_qty;
                                                @endphp
                                                <td style="text-align:center;padding: 18px;">
                                                    <input type="checkbox" disabled class="deleteRowbyCheckbox submitted">
                                                    <input type="hidden" name="product[{{ $index }}][id]"
                                                        value="{{ $item->id }}">
                                                </td>
                                                <td align="center" id="dpt_td">
                                                    <div class="expened-text" style="text-align: left;">
                                                        {{ $item->department_id }}-({{ $item->department_name }})
                                                    </div>
                                                    <input type="hidden"
                                                        name="product[{{ $index }}][department_code]"
                                                        value="{{ $item->department_id }}">
                                                </td>
                                                <td align="center">
                                                    <div class="expened-text" style="text-align: left;">
                                                        {{ $item->item_code }}-({{ $item->item }})
                                                    </div>
                                                    <input type="hidden" name="product[{{ $index }}][item_code]"
                                                        value="{{ $item->item_code }}">
                                                    <input type="hidden" name="product[{{ $index }}][item]"
                                                        value="{{ $item->item }}">
                                                </td>
                                                <td align="center">
                                                    <input type="text"
                                                        name="product[{{ $index }}][measurement_of_unit_code]"
                                                        value="{{ $item->measurement_of_unit_code }}" readonly
                                                        style="width: 65px;" class="form-control submitted">
                                                </td>
                                                <td align="center">
                                                    <div class="quantity">
                                                        <input type="number"
                                                            name="product[{{ $index }}][issue_qty]"
                                                            class="input-box input4" id="issue_qty_{{ $index }}"
                                                            inputattr="0" min="0"
                                                            max="{{ $item->required_qty }}"
                                                            oninput="updateTotalQty({{ $index }})">
                                                    </div>
                                                </td>
                                                <td align="center">
                                                    <div class="quantity">
                                                        <input type="number"
                                                            name="product[{{ $index }}][required_qty]"
                                                            value="{{ $item->required_qty }}" class="input-box input1"
                                                            id="required_qty_{{ $index }}" inputattr="0"
                                                            min="0" max="1000" readonly>
                                                    </div>
                                                </td>
                                                <td align="center">
                                                    <div class="quantity">
                                                        <input type="number"
                                                            name="product[{{ $index }}][rejected_qty]"
                                                            class="input-box input2"
                                                            id="rejected_qty_{{ $index }}" inputattr="0"
                                                            min="0" max="{{ $item->required_qty }}"
                                                            oninput="updateTotalQty({{ $index }})">
                                                    </div>
                                                </td>
                                                <td align="center">
                                                    <div class="quantity">
                                                        <input type="number" value="{{ $item->required_qty }}"
                                                            name="product[{{ $index }}][total_qty]"
                                                            class="input-box input3" id="total_qty_{{ $index }}"
                                                            inputattr="{{ $index }}" min="0" readonly>
                                                    </div>
                                                </td>
                                                <td align="center">
                                                    <input type="text" class="expened-text submitted"
                                                        name="product[{{ $index }}][brand]"
                                                        value="{{ $item->brand }}">
                                                </td>
                                                <td align="center">
                                                    <input type="text" class="expened-text submitted"
                                                        name="product[{{ $index }}][item_specification]"
                                                        value="{{ $item->item_specification }}">
                                                </td>
                                                <td align="center">
                                                    <select
                                                        name="product[{{ $index }}][admin_approval_status_code]"
                                                        id="appvl_code_{{ $index }}"
                                                        class="form-select custom-select aprovl_code"
                                                        style="text-align: center"
                                                        onchange="checkApprovalStatus(this, {{ $index }})">
                                                        <option value="" selected>---- Select ----</option>
                                                    </select>
                                                </td>
                                                <td align="center">
                                                    <input type="text"
                                                        name="product[{{ $index }}][reject_reason]"
                                                        class="expened-text reject-reason hidden"
                                                        id="reject_reason_{{ $index }}"
                                                        placeholder="Enter reason">
                                                </td>
                                            </tr>
                                        @endforeach

                                    <tfoot style="color: white;background: #333f4f;">
                                        <tr>
                                            <th>Total</th>
                                            <th id ="dpt_tft"></th>
                                            <th></th>
                                            <th id="fixed_assets_tft_th" style="display: none;"></th>
                                            <th></th>
                                            <th></th>
                                            <th>{{ $total_of_required_qty }}</th>
                                            <th></th>
                                            <th id="totalInput2">{{ $total_of_required_qty }}</th>
                                            <th></th>
                                            <th></th>
                                            <th></th>
                                            <th></th>
                                            {{-- <th id="totalInput3"></th>
                                            <th id="totalInput4"></th>
                                            <th id="totalInput5"></th>
                                            <th id="budget_status_tft_th" style=""></th>
                                            <th></th>
                                            <th></th> --}}
                                            {{-- <th></th>  --}}
                                        </tr>
                                    </tfoot>
                                </table>
                                <div class="d-none">
                                    <input type="text" name="totalInput2" id="totalInput3">
                                </div>

                            </div>


                            {{--    <div class="row mb-3 m-t-40 align-items-center border pt-0 py-2 rounded row-with-shadow"
                                style="
                                /* border: 3px solid; */
    border-inline: 9px solid #333f4f !important;
}
                      ">
                                <div class="container-sm justify-content-center">
                                    <div class="row justify-content-center">
                                        <div class="col-md-6 ">
                                            <h5 class="mb-2 border-bottom py-3 px-2 text-white rounded-top"
                                                style="background-color: #333f4f;text-align: center !important;
                                        font-weight: 600 !important;
                                        font-size: 19px !important;">
                                                Technical Department</h5>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class= "form-group">
                                        <label class="mb-0 font-weight-bold">Remarks of inspection team to purchase /
                                            perform
                                            work:</label>
                                        <textarea name="remarks_of_tech_dept" class="form-control submitted" id="" cols="30" rows="3"></textarea>

                                    </div>
                                </div>



                            </div>
 --}}

                            <div class="row mb-3 m-t-40 align-items-center border pt-0 py-2 rounded row-with-shadow"
                                style="
                            /* border: 3px solid; */
border-inline: 9px solid #333f4f !important;
}
                  ">
                                <div class="container-sm justify-content-center">
                                    <div class="row justify-content-center">
                                        <div class="col-md-6 ">
                                            <h5 class="mb-2 border-bottom py-3 px-2 text-white rounded-top"
                                                style="background-color: #333f4f;text-align: center !important;
                                    font-weight: 600 !important;
                                    font-size: 19px !important;">
                                                Admin</h5>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class= "form-group">
                                        <label class="mb-0 font-weight-bold">Remarks of admin for approval additional /
                                            transfer
                                            budget
                                            in case when budget not available of any item after assessment of needs:</label>
                                        <textarea name="remarks_of_admin" class="form-control" id="" cols="30" rows="3"></textarea>

                                    </div>
                                </div>

                            </div>

                        </form>

                    </div>

                </div>
            </div>
        </div>
    </div>





@endsection
@section('script')
    {{-- <link href="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/js/select2.min.js"></script> --}}
    <script>
        $(document).ready(function() {
            $('.input4').val(0);
            // When the modal is shown, initialize Select2
            $('#exampleModal').on('shown.bs.modal', function() {
                $('.select2').select2({
                    dropdownParent: $(
                        '#exampleModal') // Ensure the dropdown is rendered within the modal
                });
            });

            @if (session('message'))
                // Show the alert if there's a message
                var message = "{{ session('message') }}";
                $('#alert-container').html(`
                    <div class="alert alert-error d-flex align-items-center" role="alert">
                        <svg class="bi flex-shrink-0 me-2" style="width: 30px; height: 19px;" role="img" aria-label="Error:">
                            <use xlink:href="#check-circle-fill" />
                        </svg>
                        ${message}
                    </div>
                `);
            @endif

        });
        document.addEventListener('DOMContentLoaded', function() {
            function updateTotals() {
                let totalInput2 = 0;

                const rows = document.querySelectorAll("#myDataTable tbody tr");

                rows.forEach((row) => {
                    const input1 = parseInt(row.querySelector(".input3").value) || 0;
                    totalInput2 += input1;
                });

                document.querySelector("#myDataTable tfoot tr th:nth-child(9)").textContent = totalInput2;


                const totalInputElement = document.getElementById('totalInput3');
                if (totalInputElement) {
                    totalInputElement.value = totalInput2;
                }
            }

            updateTotals();

            $(document).on('keyup', '.input2', function(e) {
                updateTotals();
            });
            // $(document).on('keyup', '.input4', function(e) {
            //     updateTotals();
            // });
        });

        function revertLoi(id, loiNo) {
            Swal.fire({
                title: 'Are You Sure You Want to Revert LOI?',
                input: 'text',
                inputPlaceholder: 'Enter Your Reason for Reverting',
                inputValidator: (value) => {
                    if (!value) {
                        return 'Reason is required!';
                    }
                    if (/^\d+$/.test(value)) {
                        return 'Only non-numeric characters are allowed!';
                    }
                    return null;
                },
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes',
                cancelButtonText: 'No',
                dangerMode: true
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        type: "POST",
                        url: "{{ route('revert-admin-loi') }}",
                        data: {
                            id: id,
                            loi_no: loiNo,
                            reason: result.value,
                            _token: '{{ csrf_token() }}'
                        },
                        success: function(response) {
                            if (response.status) {
                                Swal.fire({
                                    title: 'LOI Reverted Successfully!',
                                    icon: 'success',
                                    timer: 1100,
                                    showConfirmButton: false
                                }).then(() => {
                                    window.location.href = "{{ route('loi-list') }}";
                                });
                            } else {
                                Swal.fire({
                                    title: 'Oops!',
                                    text: response.message,
                                    icon: 'error'
                                });
                            }
                        },
                        error: function(error) {
                            Swal.fire({
                                title: 'Oops!',
                                text: 'An Error Occurred While Reverting LOI!',
                                icon: 'error'
                            });
                        }
                    });
                } else {
                    Swal.fire({
                        title: 'LOI is not Reverted!',
                        icon: 'info',
                        timer: 1400,
                        showConfirmButton: false
                    });
                }
            });
        }


        $(document).ready(function() {
            $('.submitted').prop('readonly', true);
        });


        function selectAll(action) {
            const selectElements = document.querySelectorAll('.aprovl_code');
            selectElements.forEach((select) => {
                var index = select.id.split('_')[2];
                var rejectReasonInput = document.getElementById('reject_reason_' + index);

                if (action === 'approve') {
                    select.value = 'APPD';
                    rejectReasonInput.classList.add('hidden');
                    rejectReasonInput.value = '';
                    rejectReasonInput.removeAttribute('required');
                } else if (action === 'reject') {
                    select.value = 'REJT';
                    rejectReasonInput.classList.remove('hidden');
                    rejectReasonInput.value = '';
                    rejectReasonInput.setAttribute('required', true);
                }
            });
        }



        function ApprovalStatusOptions() {
            $.ajax({
                url: "{{ route('letter-ofIndent-get-approval-status') }}",
                type: 'GET',
                success: function(response) {
                    $('.aprovl_code').empty();
                    $('.aprovl_code').append(response);
                },
                error: function(xhr, status, error) {
                    console.error(xhr.responseText);
                }
            });
        }

        ApprovalStatusOptions();

        function checkApprovalStatus(selectElement, index) {
            var selectedValue = selectElement.value;
            var rejectReasonInput = document.getElementById('reject_reason_' + index);

            if (selectedValue === 'REJT' || selectedValue === 'HLD') {
                rejectReasonInput.classList.remove('hidden');
                rejectReasonInput.value = '';
                rejectReasonInput.setAttribute('required', true);
            } else {
                rejectReasonInput.classList.add('hidden');
                rejectReasonInput.value = '';
                rejectReasonInput.removeAttribute('required');
            }
        }


        function updateTotalQty(index) {
            let issueQty = parseFloat(document.getElementById(`issue_qty_${index}`).value);
            let requiredQty = parseFloat(document.getElementById(`required_qty_${index}`).value);
            let rejectedQty = parseFloat(document.getElementById(`rejected_qty_${index}`).value);
            const totalQtyInput = document.getElementById(`total_qty_${index}`);

            // Check if requiredQty is a valid number
            if (isNaN(requiredQty)) {
                requiredQty = 0;
            }

            // Initialize totalQty with requiredQty value
            let totalQty = requiredQty;

            // Check if rejectedQty is a valid number
            if (isNaN(rejectedQty)) {
                rejectedQty = 0;
            }

            if (rejectedQty > requiredQty) {
                alert('Rejected quantity cannot exceed required quantity.');
                document.getElementById(`rejected_qty_${index}`).value = requiredQty;
                totalQty = 0;
            } else {
                totalQty -= rejectedQty;
                if (totalQty < 0) {
                    alert('Total quantity cannot be less than zero.');
                    document.getElementById(`rejected_qty_${index}`).value = 0;
                    totalQty = requiredQty;
                }
            }

            if (isNaN(issueQty)) {
                issueQty = 0;
            }

            if (issueQty > requiredQty) {
                alert('Issue quantity cannot exceed required quantity.');
                document.getElementById(`issue_qty_${index}`).value = requiredQty;
                totalQty = 0;
            } else {
                totalQty -= issueQty;
                if (totalQty < 0) {
                    alert('Purchase quantity cannot be less than required qty.');
                    document.getElementById(`issue_qty_${index}`).value = 0;
                    totalQty = requiredQty - rejectedQty;
                }
            }

            // Update the total quantity input value
            totalQtyInput.value = totalQty;
        }




        function checkApprovalStatus(selectElement, index) {
            var selectedValue = selectElement.value;
            var rejectReasonInput = document.getElementById('reject_reason_' + index);

            if (selectedValue === 'REJT' || selectedValue === 'HLD') {
                rejectReasonInput.classList.remove('hidden');
            } else {
                rejectReasonInput.classList.add('hidden');
            }
        }
    </script>

@endsection
