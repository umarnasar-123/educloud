@extends('layout.main')
@section('title', ' Issuing General Voucher')

@section('main')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    <style>
        .requiredstarcolor {
            color: red;
        }

        .buttondisabled {
            pointer-events: none;
            cursor: default;
        }

        .heading-blue {
            margin-bottom: 0.5rem;
            font-weight: 300;
            color: inherit;
        }

        .wizard-content .wizard>.steps .step {
            background-color: #eee;
            color: #787676;
            display: inline-block;
            position: absolute;
            top: 0;
            left: 50%;
            margin-left: -24px;
            z-index: 10;
            text-align: center;
        }

        .modalbtnstyle,
        .addrowbtn,
        .applychangesbtn,
        .closebtn {
            background: white;
            color: #006ed0;
            border: none;
            font-weight: 600;
            font-size: 0.7rem;
            line-height: 1.6rem;
            padding: 0.8rem 1.2rem;
        }

        .modalbtnstyle:hover {
            text-decoration: underline;
        }

        .addrowbtn:hover,
        .applychangesbtn:hover,
        .closebtn:hover {
            background-color: #fff;
            box-shadow: 0 0 0 1px rgb(0 0 0 / 15%) inset;
        }

        .modal-content {
            position: relative;
            display: flex;
            flex-direction: column;
            width: 1359px;
            pointer-events: auto;
            background-color: #fff;
            background-clip: padding-box;
            border: 1px solid rgba(0, 0, 0, .2);
            border-radius: 0.3rem;
            outline: 0;
        }

        .modal {
            padding-right: 870px !important;
        }

        .t-Report-cell,
        .t-Report-colHead {
            border: 1px solid #e6e6e6;
            padding: 8px 12px;
            font-size: 0.8rem;
        }

        .t-Report-colHead {
            border: 1px solid #e6e6e6;
            font-weight: 500;
            /* padding: 8px 52px; */
        }

        .t-Report-colHead2 {
            border: 1px solid #e6e6e6;
            padding: 8px 14px;
            font-weight: 500;
        }

        .t-Button {
            background-color: transparent;
            border: none;
            color: #0076df;
            font-size: 0.8;
            line-height: 1.6rem;
            padding: 0.1rem 0.6rem;
            font-weight: 500;
        }

        .t-Button:hover {
            box-shadow: 0 0 0 1px rgb(0 0 0 / 15%) inset;
            color: #0076df;
            z-index: 100;
            outline: 0 !important;
            border: none;
        }

        Button:focus {
            outline: 0 !important;
        }

        /* .select2-container{
            width: 250px !important;
        } */
        .t-Button--danger {
            color: #f44336 !important;
        }

        .selectlist {
            -webkit-appearance: none;
            width: 669px;
            -moz-appearance: none;
            border: none;
            text-indent: 0.1rem;
            background-image: url(data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSI0MDAiIGhlaWdodD0iMjAwIiB2aWV3Qm94PSItOTkuNSAwLjUgNDAwIDIwMCIgZW5hYmxlLWJhY2tncm91bmQ9Im5ldyAtOTkuNSAwLjUgNDAwIDIwMCI+PHBhdGggZmlsbD0iIzQ0NCIgZD0iTTE1Ni4yNSA3My43YzAgMS42LS42MTIgMy4yLTEuODI1IDQuNDI1bC01NC40MjUgNTQuNDI1LTU0LjQyNS01NC40MjVjLTIuNDM4LTIuNDM4LTIuNDM4LTYuNCAwLTguODM3czYuNC0yLjQzOCA4LjgzNyAwbDQ1LjU4OCA0NS41NzQgNDUuNTc1LTQ1LjU3NWMyLjQzOC0yLjQzOCA2LjM5OS0yLjQzOCA4LjgzNyAwIDEuMjI2IDEuMjI2IDEuODM4IDIuODI1IDEuODM4IDQuNDEzeiIvPjwvc3ZnPg==);
            background-repeat: no-repeat;
            background-position: 100% 50%;
            background-size: 3.2rem 1.6rem;
            padding-right: 8.2rem;
            color: #202020;
            background-color: #f9f9f9;
            border-color: #c9c4c4 !important;
        }

        .selectlist2 {
            -webkit-appearance: none;
            width: 336px;
            -moz-appearance: none;
            border: none;
            text-indent: 0.1rem;
            background-image: url(data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSI0MDAiIGhlaWdodD0iMjAwIiB2aWV3Qm94PSItOTkuNSAwLjUgNDAwIDIwMCIgZW5hYmxlLWJhY2tncm91bmQ9Im5ldyAtOTkuNSAwLjUgNDAwIDIwMCI+PHBhdGggZmlsbD0iIzQ0NCIgZD0iTTE1Ni4yNSA3My43YzAgMS42LS42MTIgMy4yLTEuODI1IDQuNDI1bC01NC40MjUgNTQuNDI1LTU0LjQyNS01NC40MjVjLTIuNDM4LTIuNDM4LTIuNDM4LTYuNCAwLTguODM3czYuNC0yLjQzOCA4LjgzNyAwbDQ1LjU4OCA0NS41NzQgNDUuNTc1LTQ1LjU3NWMyLjQzOC0yLjQzOCA2LjM5OS0yLjQzOCA4LjgzNyAwIDEuMjI2IDEuMjI2IDEuODM4IDIuODI1IDEuODM4IDQuNDEzeiIvPjwvc3ZnPg==);
            background-repeat: no-repeat;
            background-position: 100% 50%;
            background-size: 3.2rem 1.6rem;
            padding-right: 8.2rem;
            color: #202020;
            background-color: #f9f9f9;
            border-color: #c9c4c4 !important;
        }

        /* Style the tab */
        .tab {
            overflow: hidden;
            /* border: 1px solid #ccc; */
            background-color: #f1f1f1;
        }

        /* Style the buttons inside the tab */
        .tab button {
            background-color: inherit;
            float: left;
            border: none;
            outline: none;
            cursor: pointer;
            padding: 3px 22px;
            transition: 0.3s;
            font-size: 14px;
        }

        /* Change background color of buttons on hover */
        .tab button:hover {
            color: #0076df;
        }

        /* Create an active/current tablink class */
        .tab button.active {
            border-bottom: 2px solid #006ed0;
            background-color: transparent;
            color: #006ed0;
            box-shadow: 0 0 0 1px #0076df inset;
        }

        .tab button.active2 {
            border: none;
            border-bottom: 2px solid #006ed0;
            background-color: transparent;
            color: #006ed0;
        }

        /* Style the tab content */
        .tabcontent {
            display: none;
            padding: 6px 12px;
            border: 1px solid #ccc;
            border-top: none;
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

        table {
            width: 99%;
            margin-left: 6px;
        }


        .card {
            padding-bottom: 16px;
        }

        #btn_search_name_1 {
            display: none;
        }

        .labelstyl {
            font-weight: 600;
        }

        div#ui-datepicker-div {
            width: 350px;
        }

        .generatebtn:hover {
            background-color: white !important;
            color: black !important;
            font-weight: 500 !important;
        }
        span#total-amount {
    font-weight: 600;
    font-size: 18px;
}
    </style>
    <div class="container-fluid" style="background: white;margin-top: -10px;">
        <div class="row page-titles">
            <div class="col-md-5 align-self-center">
                <h4 class="text-themecolor" style="color: darkgreen;"><b>Issuing General Voucher</b></h4>
            </div>
            <div class="col-md-7 align-self-center text-right">
                <div class="d-flex justify-content-end align-items-center">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item active">Issuing General Voufcher</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-12">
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
    <br>
    <div class="row">

        <div class="col-12">
            <div class="card">
                <div class="card-body" style="background: white;">
                    <span style="text-align: justify;color: maroon;margin-top: -5px;font-weight: 600;">This page is used to
                        issue a bank
                        voucher to student against his/her general amount which is not part of any ledger. Like Verification
                        Fee, Degree Fee etc.</span>
                    <hr>
                </div>
                <div class="row">
                
                    <div class="col col-md-6 apex-col-auto">
                        <div class="t-Region t-Region--hiddenOverflow t-Form--slimPadding t-Form--stretchInputs"
                            id="R122506995253656810">
                           
                            <div class="t-Region-bodyWrap">
                                <form action="{{ route('general-voucher-store') }}" method="post">
                                    @csrf
                                    <div class="t-Region-body">
                                        <div class="container">
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        <label class="labelstyl">Project</label>
                                                        <select class="form-control" onchange="getBank();" required
                                                            id="project_id" name="project_id">

                                                            <option value="">--- Choose ---</option>
                                                            @foreach ($project_id as $key => $project)
                                                                <option value="{{ $project->project_id }}">
                                                                    {{ $project->project }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>

                                            </div>
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        <label class="labelstyl">Faculty</label>
                                                        <select id="faculty_id" name="faculty_id" class="form-control"
                                                            size="1" onchange="getDept();">
                                                            <option value="" selected="selected"></option>
                                                            @foreach ($faculty_id as $faculty_ids)
                                                                <option value="{{ $faculty_ids->faculty_id }}">
                                                                    {{ $faculty_ids->faculty }}</option>
                                                            @endforeach
                                                        </select>
                                                        <div id="searchError" class="alert-danger"></div>
                                                    </div>
                                                </div>

                                            </div>

                                            <div class="row">
                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        <label class="labelstyl">Dept</label>
                                                        <select id="department" name="department" class="form-control"
                                                            size="1">
                                                            <option value="" selected="selected"></option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        <label class="labelstyl">Bank ID</label>
                                                        <select id="bank_id" name="bank_id" class="form-control">
                                                            <option value="" selected="selected"></option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        <label class="labelstyl">Payment Method</label>
                                                        <select id="payment_method" name="payment_method"
                                                            class="form-control" size="1">
                                                            <option value="Voucher" selected="selected">Voucher
                                                            </option>
                                                            <option value="Cash">Cash</option>
                                                            <option value="Pay Order">Pay Order</option>
                                                            <option value="Cheque">Cheque</option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        <label class="labelstyl">Instrument No</label>
                                                        <input type="text" id="instrument_no"
                                                               name="instrument_no"
                                                               class=" form-control"
                                                               value="" size="25" maxlength="4000"
                                                               >
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        <label class="labelstyl">Bank</label>
                                                        <input type="text"
                                                               id="instrument_bank" name="instrument_bank"
                                                               class="form-control"
                                                               value="" size="10" maxlength="4000"
                                                               >
                                                        <div id="searchError" class="alert-danger"></div>

                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="labelstyl">Issue Date</label>
                                                        <div class="input-group mb-3">
                                                            <input type="text" name="issue_date"
                                                                id="check_month_range_to" class="form-control date-input"
                                                                value="{{ date('d-M-y') }}">
                                                            <div class="input-group-append">
                                                                <span class="input-group-text" id="calendar-icon"><i
                                                                        class="fas fa-calendar"></i></span>
                                                            </div>
                                                        </div>

                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="labelstyl">Due Date</label>
                                                    <div class="input-group mb-3">
                                                        <input type="text" name="due_date" id="check_month_range_from"
                                                            class="form-control date-input"
                                                            value="{{ date('d-M-y', strtotime('+7 days')) }}">
                                                        <div class="input-group-append">
                                                            <span class="input-group-text" id="calendar-icon2"><i
                                                                    class="fas fa-calendar"></i></span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        <label class="labelstyl">Student Id</label>
                                                        <input type="text" id="student_search" class="form-control"
                                                            placeholder="Search for a student">
                                                        <input type="hidden" id="selected_student_id" name="student_id">
                                                        <input type="text" id="selected_student"
                                                            name="search_student_id" class="form-control"
                                                            placeholder="Selected student details will appear here"
                                                            readonly
                                                            style="
        margin-top: 19px;
        font-weight: 600;
        font-size: 16px;color:red;">
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label class="labelstyl">General Remarks</label>
                                                    <input type="text" id="general_remark" name="general_remark"
                                                        class="form-control">

                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">

                                            {{--                                            *****************Testing**************************** --}}


                                            {{--                                            ***************************************************************************** --}}

                                            {{--                                            <hr class="m-t-0 m-b-40"> --}}


                                            {{--                                            #############################################################################33 --}}

                                            <div class="form-group col-md-12" style="margin-top: 1rem;">


                                                <table id="tblSaleInvoice"
                                                    class="table table-striped table-bordered table-sm "
                                                    style="text-align: center;">
                                                    <thead>
                                                        <tr align="center">
                                                            {{-- <td style="width: 3px;font-size: 17px;"><a id="btnAddGrid"
                                                                    title="Add" class="btn btn-xs btn-clr"
                                                                    href="javascript:void(0);">Add</a></td> --}}
                                                            <td style="width: 300px;font-weight: 700;">Account</td>
                                                            <td style="width: 120px;font-weight: 700;">Amount</td>

                                                            <td style="width: 3px;font-size: 17px;"><a id="btnAddGrid"
                                                                    title="Add" class="btn btn-sm btn-clr"
                                                                    href="javascript:void(0);">
                                                                    Add</a></td>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr id="grid_row_1" data-row_id="1">
                                                            {{-- <td>
                                                                <a onclick="removeRow(this);" title="Remove"
                                                                    style="height:30px;font-size: 12px;"
                                                                    class="btn btn-xs btn-danger"
                                                                    href="javascript:void(0);">Remove</a>
                                                            </td> --}}
                                                            <td>
                                                                <select class="custom-select form-control " required
                                                                    id="account_1" name="student_detail[1][account]"->
                                                                    <option value="" selected="selected"></option>
                                                                    @foreach ($account as $accounts)
                                                                        <option
                                                                            value="{{ $accounts->detail_account_id }}">
                                                                            {{ $accounts->detail_account_title }}</option>
                                                                    @endforeach
                                                                </select>

                                                            </td>

                                                            <td>
                                                                <input style="min-width: 100px;" type="number"
                                                                    class="form-control fpDecimal amount-input"
                                                                    name="student_detail[1][amount]" id="amount_1"
                                                                    value="" />
                                                            </td>


                                                            <td>
                                                                <a onclick="removeRow(this);" title="Remove"
                                                                    style="height:30px;font-size: 12px;"
                                                                    class="btn btn-xs btn-danger"
                                                                    href="javascript:void(0);">Remove</a>
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                    <tfoot>
                                                        <tr>
                                                            <td></td>
                                                            <td style="text-align: left;"><span id="total-amount">0</span></td>
                                                            <td></td>
                                                        </tr>
                                                    </tfoot>
                                                </table>
                                            </div>

                                            {{--                                            #################################################################3 --}}

                                            {{--                            *************************************************************** --}}
                                            {{--                                            *************************************** --}}

                                        </div>

                                    </div>
                                    <table role="presentation" cellspacing="0" cellpadding="0" border="0"
                                        width="100%">
                                        <tbody>
                                            <tr>
                                                <td align="right">
                                                    <input style="background-color: #343a40;color: white;" type="submit"
                                                        name="submit" class="btn generatebtn" value="Generate Voucher">
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                            </div>
                            </div>
                            </div>

                            </form>
                        <div class="col col-md-6 apex-col-auto">
                            <div class="card">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <h4 class="card-title">Your Issued Bank Vouchers History</h4>
                                            <form action="{{ route('general-voucher-list') }}" method="get">
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <label>Searching By Student ID or Voucher No or Instrument No.....</label>
                                                        <div class='input-group mb-3'>
                                                            <input type="text" class="form-control"
                                                                name="searchstudents" pattern="^[0-9-( )]+$"
                                                                id="searchstudents"
                                                                value="{{ isset($std_id) ? $std_id : '' }}" placeholder="Search general voucher by stdudent ID / Voucher No / Instrument No">
                                                        </div>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>

                                        <div class="col-md-12">
                                            <table id="example23"
                                                class="display nowrap table table-hover table-striped table-bordered table-responsive"
                                                cellspacing="0" width="70%">
                                                <thead>
                                    <tr class="col-md-4">
                                        <th>Print</th>
                                        <th>Voucher No</th>
                                        <th>Status</th>
                                        <th>Payment Method </th>
                                        <th>Student ID </th>
                                        <th>Issue Date </th>
                                        <th>Due Date</th>
                                        <th>Amount</th>
                                    </tr>
                                    </thead>

                                    <tbody>


                                        @foreach ($voucher_list as $key => $val)
                                            <tr class="">
                                                <td><a href="{{ url('/studentcenter/vouchers') . '/' . encrypt($val->voucher_no) }}/General"
                                                    style="font-weight: 600;" class="btn btn-clr"
                                                    target="_blank">Print</a></td>
                                                <td>{{ $val->voucher_no }}</td>
                                                <td>{{ $val->status }}</td>

                                                <td>{{ $val->payment_method }}</td>

                                                <td>{{ $val->student_id }}</td>
                                                <td>{{ date('d-F-Y', strtotime($val->issue_date)) }}</td>

                                                <td>{{ date('d-F-Y', strtotime($val->due_date)) }}</td>
                                                <td>
                                                    {{ $val->amount }}
                                                </td>

                                </tr>
                                @endforeach
                                </tbody>
                                </table>
                            </div>

                                    </div>

                                </div>
                            </div>


                            {{--                        <div class="col-lg-12"> --}}

                           

                            {{-- ************************************Cancel Treatments************************************************************************** --}}
                            {{--                        *******************************Partials Payments****************************************************** --}}




                            {{--                       ************************************************************************ --}}
                        </div>

                    </div>
                </div>
            </div>
        </div>


    </div>

    </div>
    {{--                        </div> --}}
    {{--                    ********************************************************************** --}}
    </div>
    </div>
    </div>
    </div>

    </div>
    {{-- </form> --}}

    <!--Extra Hostel Fee Package Modal -->


    <!--Edit Package Modal -->

@endsection


@section('script')
    <script src="{{ asset('public/assets/node_modules/wizard/jquery.steps.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/wizard/jquery.validate.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/sweetalert2/dist/sweetalert2.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/dropify/dist/js/dropify.min.js') }}"></script>

    <script src="{{ asset('public/assets/node_modules/inputmask/dist/min/jquery.inputmask.bundle.min.js') }}"></script>

    <script src="https://cdn.datatables.net/buttons/1.5.1/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.flash.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.print.min.js"></script>



    <script type="text/javascript" src="js/jquery-1.8.3.js"></script>
    <script type="text/javascript" src="js/jquery-ui-1.9.2.custom.js"></script>


    <script src="{{ asset('public/assets/node_modules/inputmask/dist/min/jquery.inputmask.bundle.min.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        const d = new Date();
        let text = d.toString();
        document.getElementById("date_text").innerHTML = text;
    </script>

    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>


    <script>
        $(document).ready(function() {
            function formatStudent(student) {
                if (student.loading) {
                    return student.text;
                }
                return `${student.id} (${student.text})`;
            }

            $('#student_search').select2({
                ajax: {
                    url: '{{ route('general-voucher-getStudents') }}',
                    dataType: 'json',
                    delay: 250,
                    data: function(params) {
                        return {
                            search: params.term, // search term
                            page: params.page || 1
                        };
                    },
                    processResults: function(data, params) {
                        params.page = params.page || 1;

                        return {
                            results: $.map(data.data, function(item) {
                                return {
                                    id: item.student_id,
                                    text: item.student_name
                                };
                            }),
                            pagination: {
                                more: data.next_page_url ? true : false
                            }
                        };
                    },
                    cache: true
                },
                placeholder: 'Search for a student',
                minimumInputLength: 1,
                templateResult: formatStudent,
                templateSelection: formatStudent,
                escapeMarkup: function(markup) {
                    return markup;
                } // let our custom formatter work
            }).on('select2:select', function(e) {
                var data = e.params.data;
                // Update the hidden input with the selected student ID
                $('#selected_student_id').val(data.id);
                // Update the readonly input with selected student details
                $('#selected_student').val(`${data.id} (${data.text})`);
            });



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
        });

        $('#loader').hide();
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        function getDept() {
            // console.log();
            $('#program').html('');
            let faculty_id = $('#faculty_id').val();

            $option = '<option selected disabled>-- Select Module --</option>';
            $.ajax({
                type: "POST",
                url: '{{ route('getexamdept') }}',
                data: {
                    faculty_id: faculty_id
                },
                success: function(response) {
                    $('#loader').hide();
                    var html = '';
                    // console.log(html);
                    // console.log(response.data.data.emp_id);
                    $("#department").empty();
                    $("#department").append("<option value=''>- select -</option>");
                    $.each(response.response.data, function(i, v) {
                        console.log(v.offer_id);
                        console.log(html);
                        $("#department").append("<option value='" + v.department_id + "'>" + v
                            .department_name + "</option>");
                    })
                }
            });
        }

        function getBank() {
            // console.log();
            $('#program').html('');
            let project_id = $('#project_id').val();
            console.log('Project Start');

            // console.log(project_id);
            console.log('Project End');
            // $option = '<option selected disabled>-- Select Module --</option>';
            $.ajax({
                type: "POST",
                url: '{{ route('getbank') }}',
                data: {
                    project_id: project_id
                },
                success: function(response) {
                    $('#loader').hide();
                    var html = '';
                    // console.log(html);
                    // console.log(response.data.data.emp_id);
                    $("#bank_id").empty();
                    // $("#bank_id").append("<option value=''>- select -</option>");
                    $.each(response.response.data, function(i, v) {
                        // console.log(v.project_id);
                        console.log(html);
                        $("#bank_id").append("<option value='" + v.detail_account_id + "'>" + v
                            .detail_account_title + "</option>");
                    })
                }
            });
        }

        // *************************************************************************
    </script>

    <script>
        var $grid_row = jQuery('#tbl_posts >tbody >tr').length + 2;

$(document).ready(function () {
    // Function to add a new row
    function addGridRow() {
        let $html = '';
        $html += '<tr id="grid_row_' + $grid_row + '" data-row_id="' + $grid_row + '">';
        $html += '<td style="min-width: 150px;">';
        $html += '<div class="">';
        $html +=
            '<select style="min-width: 150px;" onchange="GetFee(this);" class="form-control" id="account_' +
            $grid_row + '" data-row_id="' + $grid_row + '" name="student_detail[' + $grid_row +
            '][account]">';
        $html += '<option></option>';
        @foreach ($account as $accounts)
            $html +=
                '<option value="{{ $accounts->detail_account_id }}">{{ $accounts->detail_account_title }}</option>';
        @endforeach
        $html += '</select>';
        $html += '</div>';
        $html += '</td>';
        $html += '<td>';
        $html +=
            '<input style="min-width: 100px;" type="number" class="form-control fPDecimal amount-input" name="student_detail[' +
            $grid_row + '][amount]" id="amount_' + $grid_row + '" value="" />';
        $html += '</td>';
        $html +=
            '<td><a onclick="removeRow(this);" title="Remove" class="btn btn-xs btn-danger" href="javascript:void(0);" style="font-size: 12px;">Remove</a></td>';
        $html += '</tr>';
        $('#tblSaleInvoice tbody').append($html);
        $grid_row++;
    }

    // Add two rows on page load
    addGridRow();
    addGridRow();

    // Add a row on button click
    $(document).on('click', '#btnAddGrid', function () {
        addGridRow();
    });
});
        function removeRow($obj) {
            //console.log($obj);
            var $row_id = $($obj).parent().parent().data('row_id');
            $('#grid_row_' + $row_id).remove();
            // calculateTotal();
        }


        document.addEventListener('input', function (event) {
    if (event.target.classList.contains('amount-input')) {
        updateTotal();
    }
});

function updateTotal() {
    let total = 0;

    // Select all input fields with the class `amount-input`
    const inputs = document.querySelectorAll('.amount-input');

    // Calculate the total
    inputs.forEach(input => {
        const value = parseFloat(input.value);
        if (!isNaN(value)) {
            total += value;
        }
    });

    // Update the total in the footer
    document.getElementById('total-amount').textContent = total;
}


    </script>
@endsection
