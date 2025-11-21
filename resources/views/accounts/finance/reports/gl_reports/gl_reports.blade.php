@extends('layout.finance_main')
@section('title', 'General Ledger Report')

@section('main')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">

    <style>
        /* Set the width of the date picker */
        #agl_detail_report thead tr th {
            border: 1px solid #fff !important;
            background: #333f4f !important;
            color: #fff !important;
            font-size: 13px !important;
            padding: 5px;
            font-weight: 600;
        }

        #agl_detail_report tbody tr td {
            border: 1px solid #333F4F !important;
            font-size: 9px;
            padding: 5px;
            font-weight: 600;
        }

        #agl_report thead tr th {
            border: 1px solid #fff !important;
            background: #333f4f !important;
            color: #fff !important;
            font-size: 13px !important;
            padding: 5px;
            font-weight: 600;
        }

        #agl_report tbody tr td {
            border: 1px solid #333F4F !important;
            font-size: 13px;
            padding: 5px;
            font-weight: 600;
        }

        table#agl_detail_report th {
            padding: 5px;
            border: 1px solid #fff;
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
        table#agl_report th {
            padding: 5px;
            border: 1px solid #fff;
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


        #gl_report input.form-control.form-control-sm {
            border: 1px solid black;
        }

        table#gl_report {
            width: 100% !important;
        }

        .dataTables_scrollHeadInner {
            width: 100% !important;
        }

        .btn-clr {
            background-color: #00C292;
            color: #fff;
            transition: 2s;

        }

        .btn-clr:hover {
            transition: 2s;
            color: #00C292;
            background: #fff;
            border: 1px solid #333f4f;
            transition: 2s;
            -webkit-transition-duration: 0.4s;
            transition-duration: 0.4s;
            box-shadow: 0 12px 16px 0 rgba(0, 0, 0, 0.24), 0 17px 50px 0 rgba(0, 0, 0, 0.19);
        }

        #nav-profile-tab:active {
            background: #333f4f;
            color: #fff;
        }
    </style>

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">@yield('title')</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item active"><a href="{{ route('vt-list') }}">@yield('title') </a></li>
                </ol>
                {{-- <a href="{{ route('vt-form') }}" class="btn btn-success  d-lg-block m-l-15">
                    <i class="fa fa-plus-circle"></i> Create Voucher Type</a> --}}
            </div>
        </div>
    </div>
    <div class="loader"></div>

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
            <div class="card">

                <div class="card-body">
                    <div class="p-3 text-center">
                        {{-- <h2 class="text-center title">HAMDARD UNIVERSITY</h2> --}}
                        <h4 style="font-size: 20px;" class="title font-weight-bold badge badge-success ">@yield('title')
                        </h4>
                    </div>

                    {{-- container --}}

                    <div class="">
                        <form id="gl_reports"  method="POST">

                            <!-- Company Code Row -->
                            <div class="row mb-2 align-items-center border py-1 rounded"
                                style="border-bottom: 10px solid #16365c !important;">
                                <div class="col-md-2">
                                    <h6 class="mb-0 font-weight-bold">Company Code</h6>
                                </div>
                                <div class="col-md-4">
                                    @php
                                        $company_list = DB::select('select * from acc_companies');
                                    @endphp
                                    <select class="form-select form-control select2" id="comp_code" name="comp_code">
                                        <option value="">--- Choose ---</option>
                                        @foreach ($company_list as $key => $val)
                                            <option value="{{ $val->company_code }}"
                                                @if ($r_comp_code == $val->company_code) selected @endif>{{ $val->company_code }}
                                                ({{ $val->company_name }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <!-- Period Range Row -->
                            <div class="row mb-2 align-items-center border pt-0 py-1 rounded"
                                style="border-bottom: 10px solid #16365c !important;">
                                {{-- <div class="col-md-12">
                                    <h6 class="mb-2 border-bottom py-3 px-2 mt-0 text-white rounded-top"
                                        style="background-color: #16365c;">Date Range</h6>
                                </div> --}}
                                <div class="col-md-2">
                                    <h6 class="mb-0 font-weight-bold">Date From</h6>
                                </div>
                                <div class="col-md-4">
                                    <div class="input-group mb-3">
                                        <input type="text" name="from_date" id="check_month_range_to"
                                            class="form-control date-input"
                                            value="{{ $from_date != null ? date('d-M-y', strtotime($from_date)) : date('d-M-y') }}">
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
                                            class="form-control date-input"
                                            value="{{ $to_date != null ? date('d-M-y', strtotime($to_date)) : date('d-M-y') }}">
                                        <div class="input-group-append">
                                            <span class="input-group-text" id="calendar-icon2"><i
                                                    class="fas fa-calendar"></i></span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- GL Code Row -->
                            <div class="row mb-2 align-items-center border py-1 rounded"
                                style="border-bottom: 10px solid #16365c !important;">
                                <div class="col-md-2">
                                    <h6 class="mb-0 font-weight-bold">Gl Code</h6>
                                </div>
                                <div class="col-md-4">
                                    @php
                                        if ($r_comp_code != null) {
                                            $gl_accounts_list = DB::table('acc_gl_accounts')
                                                ->where('company', $r_comp_code)
                                                ->where('status', 'Active')
                                                ->get();
                                        } else {
                                            $gl_accounts_list = [];
                                        }

                                    @endphp
                                    <select class="form-select form-control select2" id="gl_accounts_code"
                                        name="gl_acc_code">
                                        <option value="">Select GL</option>
                                        @foreach ($gl_accounts_list as $item)
                                            <option value="{{ $item->gl_acc_code }}"
                                                @if ($r_gl_acc_code == $item->gl_acc_code) selected @endif>{{ $item->gl_acc }} -
                                                ({{ $item->gl_acc_code }})
                                            </option>
                                        @endforeach

                                    </select>
                                </div>

                                <div class="col-md-2">
                                    <h6 class="mb-0 font-weight-bold">Sub Gl Code</h6>
                                </div>
                                <div class="col-md-4">
                                    @php
                                        if ($r_gl_acc_code != null) {
                                            $sub_gl_accounts_list = DB::table('acc_sub_gl_accounts')
                                                ->where('gl_acc', $r_gl_acc_code)
                                                ->where('status', 'Active')
                                                ->get();
                                        } else {
                                            $sub_gl_accounts_list = [];
                                        }

                                    @endphp
                                    <select class="form-select form-control select2" id="sub_gl_accounts_code"
                                        name="sub_gl_acc_code">
                                        <option value="">Select Sub GL</option>
                                        @foreach ($sub_gl_accounts_list as $item)
                                            <option value="{{ $item->sub_gl_acc_code }}"
                                                @if ($r_sub_gl_acc_code == $item->sub_gl_acc_code) selected @endif>{{ $item->sub_gl_acc }} -
                                                ({{ $item->sub_gl_acc_code }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                            </div>

                            <!--Sub GL Code Row -->
                            {{-- <div class="row mb-2 align-items-center border py-1 rounded"
                                style="border-bottom: 10px solid #16365c !important;">
                                <div class="col-md-2">
                                    <h6 class="mb-0 font-weight-bold">Sub Gl Code</h6>
                                </div>
                                <div class="col-md-4">
                                    @php
                                        if ($r_gl_acc_code != null) {
                                            $sub_gl_accounts_list = DB::table('acc_sub_gl_accounts')
                                                ->where('gl_acc', $r_gl_acc_code)
                                                ->where('status', 'Active')
                                                ->get();
                                        } else {
                                            $sub_gl_accounts_list = [];
                                        }

                                    @endphp
                                    <select class="form-select form-control select2" id="sub_gl_accounts_code"
                                        name="sub_gl_acc_code">
                                        <option value="">Select Sub GL</option>
                                        @foreach ($sub_gl_accounts_list as $item)
                                            <option value="{{ $item->sub_gl_acc_code }}"
                                                @if ($r_sub_gl_acc_code == $item->sub_gl_acc_code) selected @endif>{{ $item->sub_gl_acc }} -
                                                ({{ $item->sub_gl_acc_code }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div> --}}

                            <!-- Project Opening Unit Row -->
                            <div class="row mb-2 align-items-center border py-1 rounded"
                                style="border-bottom: 10px solid #16365c !important;">
                                <div class="col-sm-2">
                                    <h6 class="mb-0 font-weight-bold">Project / Operating Unit</h6>
                                </div>
                                <div class="col-sm-4">
                                    @php

                                        if ($r_comp_code != null) {
                                            $oUint = DB::table('acc_operating_units')
                                                ->select('*')
                                                ->where('company_code', $r_comp_code)
                                                ->get();

                                            $faculty = DB::table('acc_faculties')
                                                ->select('*')
                                                ->where('company_code', $r_comp_code)
                                                ->get();

                                            $institute = DB::table('acc_institute')
                                                ->where('company_code', $r_comp_code)
                                                ->get();

                                            $dept = DB::table('acc_department')
                                                ->where('company_code', $r_comp_code)
                                                ->get();
                                        } else {
                                            $oUint = [];
                                            $faculty = [];
                                            $institute = [];
                                            $dept = [];
                                        }
                                    @endphp
                                    <select class="form-select form-control select2" id="project_code" name="project_id">
                                        <option value="">Select</option>
                                        @foreach ($oUint as $item)
                                            <option value="{{ $item->project_code }}"
                                                @if ($r_project_id == $item->project_code) selected @endif>{{ $item->project_name }}
                                                - ({{ $item->project_code }})</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-sm-2">
                                    <h6 class="mb-0 font-weight-bold">Faculty</h6>
                                </div>
                                <div class="col-sm-4">
                                    <select class="form-select form-control select2" id="faculty_code" name="faculty_id">
                                        <option value="">Select</option>
                                        @foreach ($faculty as $item)
                                            <option value="{{ $item->faculty_code }}"
                                                @if ($r_faculty_id == $item->faculty_code) selected @endif>{{ $item->faculty_name }}
                                                - ({{ $item->faculty_code }})</option>
                                        @endforeach
                                    </select>
                                </div>

                            </div>

                            <!-- Project Opening Unit Row 2-->
                            <div class="row mb-2 align-items-center border py-1 rounded"
                                style="border-bottom: 10px solid #16365c !important;">
                                <div class="col-sm-2">
                                    <h6 class="mb-0 font-weight-bold">Institue</h6>
                                </div>
                                <div class="col-sm-4">
                                    <select class="form-select form-control select2" id="i_code" name="institute_id">
                                        <option value="">Select</option>
                                        @foreach ($institute as $item)
                                            <option value="{{ $item->institute_code }}"
                                                @if ($r_institute_id == $item->institute_code) selected @endif>
                                                {{ $item->institute_name }} - ({{ $item->institute_code }})</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-sm-2">
                                    <h6 class="mb-0 font-weight-bold">Department</h6>
                                </div>
                                <div class="col-sm-4">
                                    <select class="form-select form-control select2" id="dept_code" name="department_id">
                                        <option value="">Select</option>
                                        @foreach ($dept as $item)
                                            <option value="{{ $item->department_code }}"
                                                @if ($r_department_id == $item->department_code) selected @endif>
                                                {{ $item->department_name }} - ({{ $item->department_code }})</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="row mb-2 align-items-center">
                                <div class="col-sm-2">
                                    <button type="button" class="btn btn-clr" id="run-reports"
                                        >Go</button>
                                </div>
                            </div>

                        </form>
                        <nav class="mt-5">
                            <div class="nav nav-tabs" id="nav-tab" role="tablist">
                                <a class="nav-item nav-link active" id="nav-home-tab" data-toggle="tab" href="#nav-home"
                                    role="tab" aria-controls="nav-home" aria-selected="true">GL REPORT</a>
                                <a class="nav-item nav-link" id="nav-profile-tab" data-toggle="tab" href="#nav-profile"
                                    role="tab" aria-controls="nav-profile" aria-selected="false">GL DETAIL REPORT</a>
                            </div>
                        </nav>

                        <div class="tab-content mt-4" id="nav-tabContent">
                            <div class="tab-pane fade show active" id="nav-home" role="tabpanel"
                                aria-labelledby="nav-home-tab">
                                <div class="row mb-3">
                                    <div class="col-md-4 d-flex align-items-center">
                                        {{-- <p class="mb-0 fw-bold mr-3">PDF</p> --}}
                                        <form action="{{ url('/acc/reports/gl-report/pdf') }}" method="GET"
                                            target="_blank">
                                            <input type="hidden" name="pdf_report_r_gl_acc_code"
                                                value="{{ $r_gl_acc_code != null ? $r_gl_acc_code : '' }}">
                                            <input type="hidden" name="pdf_report_r_sub_gl_acc_code"
                                                value="{{ $r_sub_gl_acc_code != null ? $r_sub_gl_acc_code : '' }}">
                                            <input type="hidden" name="pdf_report_project_id"
                                                value="{{ $r_project_id != null ? $r_project_id : '' }}">
                                            <input type="hidden" name="pdf_report_faculty_id"
                                                value="{{ $r_faculty_id != null ? $r_faculty_id : '' }}">
                                            <input type="hidden" name="pdf_report_institute_id"
                                                value="{{ $r_institute_id != null ? $r_institute_id : '' }}">
                                            <input type="hidden" name="pdf_report_department_id"
                                                value="{{ $r_department_id != null ? $r_department_id : '' }}">
                                            <input type="hidden" name="pdf_report_from_date"
                                                value="{{ $from_date != null ? date('d-M-y', strtotime($from_date)) : date('d-M-y') }}">
                                            <input type="hidden" name="pdf_report_to_date"
                                                value="{{ $to_date != null ? date('d-M-y', strtotime($to_date)) : date('d-M-y') }}">
                                            <button type="submit" class="btn btn-outline-dark ms-3 me-3">View In
                                                PDF</button>
                                            {{-- <button type="button" id="export_button" class="btn btn-clr">Gl Report Excel
                                            </button> --}}
                                        </form>
                                    </div>

                                    {{-- <div class="col-md-8 d-flex align-items-center">
                                        <p class="mb-0 fw-bold mr-3">Show Opening</p>
                                        <select>
                                            <option>Yes</option>
                                            <option>No</option>
                                        </select>
                                    </div> --}}
                                </div>

                                <div  class="table-responsive">
                                    <table
                                        style="{{ count($gl_report_data_list) > 0 ? 'height: auto; width: 100%;' : 'height: auto; width: 100%;' }}"
                                        id="agl_report">
                                        <thead
                                            style="color: white;background-color: #16365c; position: sticky !important; top: 0px;">
                                            <tr>
                                                <th class="header_sticky">Date</th>
                                                <th class="header_sticky">Voucher Type</th>
                                                <th class="header_sticky">UMS Transaction ID</th>

                                                <th class="header_sticky">CMS Transaction ID</th>
                                                <th class="header_sticky">Description Opening Balance</th>
                                                <th class="header_sticky">Instrument No</th>
                                                <th class="header_sticky">Debit</th>
                                                <th class="header_sticky">Credit</th>
                                                <th class="header_sticky">Balance</th>
                                                <th class="header_sticky">CMS Student ID</th>
                                            </tr>
                                        </thead>
                                        <tbody id="gl_reports_list">

                                            
                                                <tr>
                                                    <td colspan="7">No Data Found</td>
                                                </tr>
                                         
                                        </tbody>

                                        <tfoot
                                            style="color: white;background-color: #16365c; position: sticky !important; bottom: 0px;font-size:10px;">
                                            <tr>
                                                <th>Total</th>
                                                <th></th> 
                                                <th></th><!-- Placeholder for Voucher Type -->
                                                <th></th> <!-- Placeholder for Transaction ID -->
                                                <th></th> <!-- Placeholder for Description Opening Balance -->
                                                <th></th> <!-- Placeholder for Instrument No -->
                                                <th class="debit">0</th> <!-- Placeholder for Debit Total -->
                                                <th class="credit">0</th> <!-- Placeholder for Credit Total -->
                                                <th></th> <!-- Placeholder for Balance -->
                                                <th></th> <!-- Placeholder for Balance -->
                                            </tr>
                                        </tfoot>

                                    </table>
                                </div>
                            </div>

                            <div class="tab-pane fade" id="nav-profile" role="tabpanel"
                                aria-labelledby="nav-profile-tab">
                                <div class="row mb-3">
                                    <div class="col-md-4 d-flex align-items-center">
                                        {{-- <a href="#" class="btn btn-outline-dark ms-3 me-3">View In PDF</a> --}}
                                        {{-- <button type="button" id="gl_report_excel" class="btn btn-clr">Gl Detail Report
                                            Excel
                                        </button> --}}
                                    </div>
                                </div>

                                <div style="height:350px;" class="table-responsive">
                                    <table
                                        style="{{ count($gl_report_data_list) > 0 ? 'height: auto; width: 100%;' : 'height: auto; width: 100%;' }}"
                                        id="agl_detail_report">
                                        <thead
                                            style="color: white;background-color: #16365c; position: sticky !important; top: 0px;">
                                            <tr>
                                                <th class="header_sticky text-nowrap">Date</th>
                                                <th class="header_sticky text-nowrap">Voucher Type</th>
                                                <th class="header_sticky text-nowrap">Transaction ID</th>
                                                <th class="header_sticky text-nowrap">Project</th>
                                                <th class="header_sticky text-nowrap">Faculty</th>
                                                {{-- <th class="header_sticky text-nowrap">Institute</th> --}}
                                                <th class="header_sticky text-nowrap">Department</th>
                                                {{-- <th class="header_sticky text-nowrap">Cost/Profit Center</th> --}}
                                                <th class="header_sticky text-nowrap">Description Opening Balance</th>
                                                <th class="header_sticky text-nowrap">Instrument No</th>
                                                <th class="header_sticky text-nowrap">Debit</th>
                                                <th class="header_sticky text-nowrap">Credit</th>
                                                <th class="header_sticky text-nowrap">Balance</th>
                                            </tr>
                                        </thead>
                                        <tbody id="gl_reports_detail_list">

                                          
                                            
                                            

                                        </tbody>

                                        <tfoot
                                            style="color: white;background-color: #16365c; position: sticky !important; bottom: 0px;font-size:10px;">
                                            <tr>
                                                <th>Total</th>
                                                <th></th> <!-- Placeholder for Voucher Type -->
                                                <th></th>
                                                <th></th> <!-- Placeholder for Transaction ID -->
                                                {{-- <th></th> <!-- Placeholder for Description Opening Balance --> --}}
                                                <th></th> <!-- Placeholder for Instrument No -->
                                                <th></th> <!-- Placeholder for Instrument No -->
                                                <th></th> <!-- Placeholder for Instrument No -->
                                                <th></th> <!-- Placeholder for Instrument No -->
                                                <th></th> <!-- Placeholder for Instrument No -->
                                                <th class="credit">0</th> <!-- Placeholder for Debit Total -->
                                                <th class="debit">0</th> <!-- Placeholder for Credit Total -->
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
        <script type="text/javascript" src="https://unpkg.com/xlsx@0.15.1/dist/xlsx.full.min.js"></script>

        <script>
            $(document).ready(function() {

                function html_table_to_excel(type) {
                    var data = document.getElementById('agl_report');

                    var file = XLSX.utils.table_to_book(data, {
                        sheet: "sheet1"
                    });

                    XLSX.write(file, {
                        bookType: type,
                        bookSST: true,
                        type: 'base64'
                    });

                    XLSX.writeFile(file, 'General Ledger Report.' + type);
                }


                const export_button = document.getElementById('export_button');

                // export_button.addEventListener('click', () => {
                //     html_table_to_excel('xlsx');
                // });

                // ====================================


                function html_table_to_excel(type) {
                    var data = document.getElementById('agl_detail_report');

                    var file = XLSX.utils.table_to_book(data, {
                        sheet: "sheet1"
                    });

                    XLSX.write(file, {
                        bookType: type,
                        bookSST: true,
                        type: 'base64'
                    });

                    XLSX.writeFile(file, 'General Ledger Detail Report.' + type);
                }

                const gl_report_excel = document.getElementById('gl_report_excel');

                // gl_report_excel.addEventListener('click', () => {
                //     html_table_to_excel('xlsx');
                // });

                // ====================================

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
                            $("#gl_accounts_code").html(data.gl_accounts);
                        }
                    });
                });


                $('#gl_accounts_code').change(function() {

                    $.ajaxSetup({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                    });

                    var gl_acc_code = $(this).val();

                    $.ajax({
                        url: "{{ url('/acc/reports/getsubgl') }}",
                        method: "POST",
                        data: {
                            'gl_acc_code': gl_acc_code
                        },
                        success: function(data) {
                            $("#sub_gl_accounts_code").html(data.sub_gl_accounts);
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


                // responsive table

                //   $('#gl_report').DataTable({
                //         responsive: true,
                //         dom: 'Bfrtip',
                //         buttons: [
                //             'copy', 'csv', 'excel', 'pdf', 'print'
                //         ]
                //     });
                //     $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass('btn btn-primary mr-1');

            });
        </script>
        <!-- end - This is for export functionality only -->
        <!-- Include jQuery UI -->
        <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>

        <script>


            $(document).ready(function() {
                // Initialize the date picker
                $("#run-reports").click(function() {
                // $('#save').prop('disabled', true);
                var html = '';
                var html1 = '';

                var debit = 0;
                var credit = 0;
                // $('#saved_as').val('active');
                var formData = new FormData($("#gl_reports")[0]);
                var url =
                    "{{ route('gl_report_ajax') }}"; // the script where you handle the form input.
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });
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
                            let string = Array.isArray(data.message) ? data.message.join('\n') :
                                data.message;
                            $('#save').prop('disabled', false);
                            swal.fire('error', string, "error");
                            return;
                        }
                        if ($.fn.DataTable.isDataTable('#agl_report')) {
                            $('#agl_report').DataTable().destroy();
                        }
                        // Construct HTML rows dynamically
                        let html = '';
                        let debit = 0,
                            credit = 0;

                        for (let index = 0; index < data.count; index++) {
                            const dr_amount = data.array[index].dr ? parseFloat(data.array[
                                index].dr) : 0;
                            const cr_amount = data.array[index].cr ? parseFloat(data.array[
                                index].cr) : 0;

                            debit += dr_amount;
                            credit += cr_amount;
                            let transactionId = (data && data.array && data.array[index].ums_transaction_id != null) ? data.array[index].ums_transaction_id : '';
                            let transactioncms = data.array[index].transaction_id;
                            let routeUrl = `{{ route('transaction-show', '__ID__') }}`.replace('__ID__', transactioncms);
                            html += `
        <tr>
            <td align="center">
                <strong style="font-weight:500">
                    ${new Date(data.array[index].transaction_date).toLocaleDateString('en-GB', {
                        day: 'numeric',
                        month: 'short',
                        year: 'numeric'
                    })}
                </strong>
            </td>
            <td align="center"><strong>${data.array[index].voucher_type}</strong></td>
              <td align="center"><strong>${transactionId}</strong></td>
          <td align="center">
        <a href="${routeUrl}" target="_blank">${transactioncms}</a>
    </td>
            <td align="center"><strong>${data.array[index].detail_narration}</strong></td>
            <td align="center"><strong>${data.array[index].cheque_no || ''}</strong></td>
            <td align="center"><strong>${dr_amount.toLocaleString()}</strong></td>
            <td align="center"><strong>${cr_amount.toLocaleString()}</strong></td>
            <td align="center"><strong>${(dr_amount - cr_amount).toLocaleString()}</strong></td>
                <td align="center"><strong>${data.array[index].student_id || ''}</strong></td>


            
        </tr>`;

        html1 += `
        <tr>
            <td align="center">
                <strong style="font-weight:500">
                    ${new Date(data.array[index].transaction_date).toLocaleDateString('en-GB', {
                        day: 'numeric',
                        month: 'short',
                        year: 'numeric'
                    })}
                </strong>
            </td>
            <td align="center"><strong>${data.array[index].voucher_type}</strong></td>
            <td align="center"><strong>${data.array[index].ums_transaction_id}</strong></td>

           <td align="center">
    <a href="route('transaction-show', ${data.array[index].transaction_id})" target="_blank">
        ${data.array[index].transaction_id}
    </a>
</td>

            <td align="center"><strong>${data.array[index].project}</strong></td>
            <td align="center"><strong>${data.array[index].faculty}</strong></td>

            <td align="center"><strong>${data.array[index].department_name}</strong></td>

            <td align="center"><strong>${data.array[index].detail_narration}</strong></td>
            <td align="center"><strong>${data.array[index].cheque_no || ''}</strong></td>
            <td align="center"><strong>${dr_amount.toLocaleString()}</strong></td>
            <td align="center"><strong>${cr_amount.toLocaleString()}</strong></td>
            <td align="center"><strong>${(dr_amount - cr_amount).toLocaleString()}</strong></td>
                <td align="center"><strong>${data.array[index].student_id || ''}</strong></td>


            
        </tr>`;
                        }
                       
                        $('#gl_reports_detail_list').html(html1);

                        // Update table body
                        $('#gl_reports_list').html(html);

                        // Update totals
                        $('.debit').html(debit.toLocaleString());
                        $('.credit').html(credit.toLocaleString());
                        $('[name="pdf_report_project_id"]').val(data.r_project_id);
                        $('[name="pdf_report_faculty_id"]').val(data.r_faculty_id);
                        $('[name="pdf_report_r_sub_gl_acc_code"]').val(data
                            .r_sub_gl_acc_code);
                        $('[name="pdf_report_department_id"]').val(data.r_department_id);
                        $('[name="pdf_report_from_date"]').val(data.from_date);
                        $('[name="pdf_report_to_date"]').val(data.to_date);
                        // Destroy existing DataTable instance


                        // Reinitialize DataTable
                        $('#agl_report').DataTable({
                            ordering: false,
                            dom: 'QBlfrtip',
                            buttons: [{
                                extend: 'csv',
                                exportOptions: {
                                    columns: [0, 1, 2, 3, 4, 5, 6, 7,8],
                                    format: {
                                        header: function(data, columnIdx) {
                                            const headers = ["date",
                                                "voucher type",
                                                "transaction id",
                                                "description",
                                                "cheque no",
                                                "debit", "credit",
                                                "balance",'student_id'
                                            ];
                                            return headers[columnIdx];
                                        }
                                    }
                                }
                            }],
                            language: {
                                searchBuilder: {
                                    title: {
                                        0: 'Filter',
                                        _: 'Filter (%d)'
                                    }
                                }
                            },

                            lengthMenu: [
                                [25, 50, 100, 500, -1], // Values for dropdown
                                [25, 50, 100, 500, "All"] // Labels for dropdown
                            ],
                            pageLength: -1 
                        });
                    }

                });

                return false; // avoid to execute the actual submit of the form.
            });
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

                var table = $('#gl_report').DataTable({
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
                    }]
                    // ,order: [[1, 'desc']]
                });

                // Calculate and update Debit and Credit totals
                function updateFooterTotals() {
                    let totalDebit = 0;
                    let totalCredit = 0;

                    // Loop through each row in the table body
                    $('#agl_detail_report tbody tr').each(function() {
                        // Get the debit and credit values, converting them to numbers
                        let debit = parseFloat($(this).find('td').eq(9).text().replace(/,/g, '')) || 0;
                        let credit = parseFloat($(this).find('td').eq(10).text().replace(/,/g, '')) || 0;

                        // Accumulate the totals
                        totalDebit += debit;
                        totalCredit += credit;
                    });

                    // Format the totals with commas and display them in the footer cells
                    $('.totalDebit').text(totalDebit.toLocaleString());
                    $('.totalCredit').text(totalCredit.toLocaleString());
                }

                // Initially calculate and update footer totals
                updateFooterTotals();

                // Re-calculate and update footer totals whenever the table is redrawn
                table.on('draw', function() {
                    updateFooterTotals();
                });

            });

            $(document).ready(function() {
                var table2 = $('#gl_detail_report').DataTable({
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
                    let totalDebit = 0;
                    let totalCredit = 0;

                    // Loop through each row in the tbody to accumulate the Debit and Credit amounts
                    $('#agl_detail_report tbody tr').each(function() {
                        // Retrieve the Debit and Credit values from the respective cells in each row
                        let debit = parseFloat($(this).find('td').eq(9).text().replace(/,/g, '')) || 0;
                        let credit = parseFloat($(this).find('td').eq(10).text().replace(/,/g, '')) || 0;

                        // Add the values to the total variables
                        totalDebit += debit;
                        totalCredit += credit;
                    });

                    // Format the totals with commas and display them in the footer cells
                    $('.totalDebit2').text(totalDebit.toLocaleString());
                    $('.totalCredit2').text(totalCredit.toLocaleString());
                }

                // Initially calculate and update footer totals
                updateFooterTotals2();

                // Re-calculate and update footer totals whenever the table is redrawn
                table2.on('draw', function() {
                    updateFooterTotals2();
                });
            });
        </script>

    @endsection
