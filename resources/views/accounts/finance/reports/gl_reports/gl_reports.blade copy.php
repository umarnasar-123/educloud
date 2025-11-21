@extends('layout.finance_main')
@section('title', 'GL REPORT')

@section('main')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">

    <style>
        /* Set the width of the date picker */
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


        #example23_filter input.form-control.form-control-sm {
            border: 1px solid black;
        }

        table#example23 {
            width: 100% !important;
        }

        .dataTables_scrollHeadInner {
            width: 100% !important;
        }
    </style>

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">GL REPORT</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item active"><a href="{{ route('vt-list') }}">GL REPORT </a></li>
                </ol>
                {{-- <a href="{{ route('vt-form') }}" class="btn btn-success  d-lg-block m-l-15">
                    <i class="fa fa-plus-circle"></i> Create Voucher Type</a> --}}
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
            <div class="card">

                <div class="card-body">
                    <div class="p-3">
                        {{-- <h2 class="text-center title">HAMDARD UNIVERSITY</h2> --}}
                        <h4 class="text-center title font-weight-bold">GENERAL LEDGER REPORT</h4>
                    </div>

                    {{-- container --}}

                    <div class="">
                        <form action="{{ url('/acc/reports/gl-reports') }}" method="GET">

                            <!-- Company Code Row -->
                            <div class="row mb-2 align-items-center border py-2 rounded"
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
                            <div class="row mb-2 align-items-center border pt-0 py-2 rounded"
                                style="border-bottom: 10px solid #16365c !important;">
                                <div class="col-md-12">
                                    <h6 class="mb-2 border-bottom py-3 px-2 mt-0 text-white rounded-top"
                                        style="background-color: #16365c;">Period Range</h6>
                                </div>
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
                            <div class="row mb-2 align-items-center border py-2 rounded"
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
                            </div>

                            <!--Sub GL Code Row -->
                            <div class="row mb-2 align-items-center border py-2 rounded"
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
                            </div>

                            <!-- Project Opening Unit Row -->
                            <div class="row mb-2 align-items-center border py-2 rounded"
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
                            <div class="row mb-2 align-items-center border py-2 rounded"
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
                                    <button type="submit" class="btn btn-dark btn-lg" name="submitbtn"
                                        value="submit">Go</button>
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

                                <table class="table table-striped" id="example23">
                                    <thead class="bg-blue text-white fw-normal">
                                        <th class="fw-normal" style="width: 78px;">Date</th>
                                        <th class="fw-normal">Voucher Type</th>
                                        <th class="fw-normal">CMS Transaction ID</th>
                                        <th class="fw-normal">Description Opening Balance</th>
                                        <th class="fw-normal">Instrument No</th>
                                        <th class="fw-normal">Debit</th>
                                        <th class="fw-normal">Credit</th>
                                        <th class="fw-normal">Balance</th>
                                        <th class="fw-normal">CMS Student ID
                                        </th>
                                    </thead>
                                    <tbody>

                                        @forelse ($gl_report_data_list as $item)
                                            <tr>
                                                <td>{{ date('d-M-y', strtotime($item->transaction_date)) }}</td>
                                                <td>{{ $item->voucher_type }}</td>
                                                <td>{{ $item->transaction_id }}</td>
                                                <td>{{ $item->detail_narration }}</td>
                                                <td>{{ $item->detail_narration }}</td>
                                                <td>{{ number_format($item->dr) }}</td>
                                                <td>{{ number_format($item->cr) }}</td>
                                                <td>{{ number_format($item->balance) }}</td>
                                                <td>{{ $item->student_id }}</td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="7">No data found</td>
                                            </tr>
                                        @endforelse

                                    </tbody>

                                    <tfoot>
                                        <tr>
                                            <th>Total</th>
                                            <th></th> <!-- Placeholder for Voucher Type -->
                                            <th></th> <!-- Placeholder for Transaction ID -->
                                            <th></th> <!-- Placeholder for Description Opening Balance -->
                                            <th></th> <!-- Placeholder for Instrument No -->
                                            <th class="totalDebit">0</th> <!-- Placeholder for Debit Total -->
                                            <th class="totalCredit">0</th> <!-- Placeholder for Credit Total -->
                                            <th></th> <!-- Placeholder for Balance -->
                                            <th></th> <!-- Placeholder for Balance -->
                                        </tr>
                                    </tfoot>

                                </table>
                            </div>
                            <div class="tab-pane fade" id="nav-profile" role="tabpanel"
                                aria-labelledby="nav-profile-tab">
                                <div class="row mb-3">
                                    <div class="col-md-4 d-flex align-items-center">
                                        {{-- <a href="#" class="btn btn-outline-dark ms-3 me-3">View In PDF</a> --}}
                                    </div>

                                    {{-- <div class="col-md-8 d-flex align-items-center">
                                        <a href="#" class="btn btn-outline-dark ms-3 me-3">Download In Excel</a>
                                        <p class="mb-0 fw-bold">Show Opening</p>
                                        <select class="form-select">
                                            <option>Yes</option>
                                            <option>No</option>
                                        </select>
                                    </div> --}}
                                </div>

                                <table class="table table-striped" id="example2311">
                                    <thead class="bg-blue text-white fw-normal">
                                        <th class="fw-normal">Date</th>
                                        <th class="fw-normal">Voucher Type</th>
                                        <th class="fw-normal">Transaction ID</th>
                                        <th class="fw-normal">Project</th>
                                        <th class="fw-normal">Faculty</th>
                                        <th class="fw-normal">Institute</th>
                                        <th class="fw-normal">Department</th>
                                        {{-- <th class="fw-normal">Cost/Profit Center</th> --}}
                                        <th class="fw-normal">Description Opening Balance</th>
                                        <th class="fw-normal">Instrument No</th>
                                        <th class="fw-normal">Debit</th>
                                        <th class="fw-normal">Credit</th>
                                        <th class="fw-normal">Balance</th>
                                    </thead>
                                    <tbody>

                                        @forelse ($gl_report_data_list as $item)
                                            <tr>
                                                <td>{{ date('d-M-y', strtotime($item->transaction_date)) }}</td>
                                                <td>{{ $item->voucher_type }}</td>
                                                <td>{{ $item->transaction_id }}</td>
                                                <td>{{ $item->project }}</td>
                                                <td>{{ $item->faculty }}</td>
                                                <td></td>
                                                <td></td>
                                                <td>{{ $item->detail_narration }}</td>
                                                <td></td>
                                                <td>{{ number_format($item->dr) }}</td>
                                                <td>{{ number_format($item->cr) }}</td>
                                                <td>{{ number_format($item->balance) }}</td>

                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="12">No data found</td>
                                            </tr>
                                        @endforelse

                                    </tbody>

                                    <tfoot>
                                        <tr>
                                            <th>Total</th>
                                            <th></th> <!-- Placeholder for Voucher Type -->
                                            <th></th> <!-- Placeholder for Transaction ID -->
                                            <th></th> <!-- Placeholder for Description Opening Balance -->
                                            <th></th> <!-- Placeholder for Instrument No -->
                                            <th></th> <!-- Placeholder for Instrument No -->
                                            <th></th> <!-- Placeholder for Instrument No -->
                                            <th></th> <!-- Placeholder for Instrument No -->
                                            <th></th> <!-- Placeholder for Instrument No -->
                                            <th class="totalDebit2">0</th> <!-- Placeholder for Debit Total -->
                                            <th class="totalCredit2">0</th> <!-- Placeholder for Credit Total -->
                                            <th></th> <!-- Placeholder for Balance -->
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>

                        </div>


                        {{-- <ul class="nav nav-tabs" id="myTab" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link active" id="home-tab" data-bs-toggle="tab" data-bs-target="#home"
                                        type="button" role="tab" aria-controls="home" aria-selected="true">GL Report</button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="profile-tab" data-bs-toggle="tab" data-bs-target="#profile"
                                        type="button" role="tab" aria-controls="profile" aria-selected="false">GL Detail Report</button>
                                </li>
                            </ul> --}}
                        {{-- <div class="tab-content px-0" id="myTabContent"> --}}




                        {{-- </div> --}}
                        {{-- </div> --}}



                    </div>
                    {{-- <div class="table-responsive m-t-40"> --}}
                    {{-- <table id="example23"
                               class="display nowrap table table-hover table-striped table-bordered"
                               cellspacing="0" width="100%">
                            <thead>
                            <tr>
                                <th>SNO</th>
                                <th>Company Code</th>
                                <th>Company Name</th>
                                <th>Voucher Type Code</th>
                                <th>Voucher Type Name</th>
                                <th>Action</th>

                            </tr>
                            </thead>
                            <tbody>

                            @foreach ($program_list as $key => $row)
                                <tr>
                                    <td>{{++$key}}</td>
                                    <td>{{$row->company_code}}</td>
                                    <td>{{$row->company_name}}</td>
                                    <td>{{$row->vt_code}}</td>
                                    <td>{{$row->vt_name}}</td>
                                    <td><a href="{{route('vt-edit')}}?id={{base64_encode($row->id)}}" class="btn btn-primary">Edit</a></td>
                                </tr>
                            @endforeach

                            </tbody>
                        </table> --}}
                    {{-- </div> --}}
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



    <script>
        $(document).ready(function() {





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

            //   $('#example23').DataTable({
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



            var table = $('#example23').DataTable({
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
                var totalDebit = 0;
                var totalCredit = 0;

                table.rows({
                    search: 'applied'
                }).data().each(function(row) {
                    // Assuming Debit and Credit are formatted strings, e.g., "1,234.56"
                    var debitValue = parseFloat(row[5].replace(/,/g, '')) || 0; // Parse and remove commas
                    var creditValue = parseFloat(row[6].replace(/,/g, '')) || 0; // Parse and remove commas

                    totalDebit += debitValue;
                    totalCredit += creditValue;
                });

                // Format the totals for display
                var formattedTotalDebit = totalDebit.toFixed().replace(/\B(?=(\d{3})+(?!\d))/g, ',');
                var formattedTotalCredit = totalCredit.toFixed().replace(/\B(?=(\d{3})+(?!\d))/g, ',');

                // Update the footer elements
                // $('#example23 tfoot th:nth-child(6)').text(formattedTotalDebit);
                // $('#example23 tfoot th:nth-child(7)').text(formattedTotalCredit);
                // $('.totalDebit').text(totalDebit.toFixed(2));
                // $('.totalCredit').text(totalCredit.toFixed(2));
                $('.totalDebit').text(formattedTotalDebit);
                $('.totalCredit').text(formattedTotalCredit);
            }


            // Initially calculate and update footer totals
            updateFooterTotals();

            // Re-calculate and update footer totals whenever the table is redrawn
            table.on('draw', function() {
                updateFooterTotals();
            });

        });





        $(document).ready(function() {
            var table2 = $('#example2311').DataTable({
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
                var totalDebit = 0;
                var totalCredit = 0;

                table2.rows({
                    search: 'applied'
                }).data().each(function(row) {
                    // Assuming Debit and Credit are formatted strings, e.g., "1,234.56"
                    var debitValue = parseFloat(row[9].replace(/,/g, '')) || 0; // Parse and remove commas
                    var creditValue = parseFloat(row[10].replace(/,/g, '')) || 0; // Parse and remove commas

                    totalDebit += debitValue;
                    totalCredit += creditValue;
                });

                // Format the totals for display
                var formattedTotalDebit = totalDebit.toFixed().replace(/\B(?=(\d{3})+(?!\d))/g, ',');
                var formattedTotalCredit = totalCredit.toFixed().replace(/\B(?=(\d{3})+(?!\d))/g, ',');

                // Update the footer elements
                // $('#example23 tfoot th:nth-child(6)').text(formattedTotalDebit);
                // $('#example23 tfoot th:nth-child(7)').text(formattedTotalCredit);
                // $('.totalDebit').text(totalDebit.toFixed(2));
                // $('.totalCredit').text(totalCredit.toFixed(2));
                $('.totalDebit2').text(formattedTotalDebit);
                $('.totalCredit2').text(formattedTotalCredit);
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
