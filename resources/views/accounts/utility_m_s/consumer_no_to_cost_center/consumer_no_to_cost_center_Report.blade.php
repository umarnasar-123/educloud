@extends('layout.finance_main')
@section('title', 'Assign Consumer No. To Cost Center Report')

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

        .report:hover {
            color: #343a40;
            background: #fff;
            transition-duration: 0.8s;
        }

        /* // */

        ::-webkit-scrollbar {
            width: 15px;
        }

        ::-webkit-scrollbar-track {
            box-shadow: inset 0 0 5px #333f4f;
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

        #submitBtn:hover {
            box-shadow: 0 3px 12px 0 #333F4F;
            transition: all 0.9s ease;
            font-weight: 600;
            background: #fff;
            color: #333F4F;
        }

        #submitBtn {
            background: #333F4F;
        }

        .view-btn li:hover {
            border: 1px solid #333f4f;
            box-shadow: 0 3px 12px 0 #333F4F;
            transition: all 0.9s ease;
            font-weight: 600;
            background: #fff;
            color: #333F4F;
        }
    </style>

    {{-- <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Assign Consumer No. To Cost Center Report</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item active">Assign Consumer No. To Cost Center Report</li>
                </ol>
            </div>
        </div>
    </div> --}}

    <div class="row mt-lg-n5">
        <div class="col-md-12">
            <div class="card">

                <div class="card-body p-b-0">
                    <div class="tab-content">
                        <div class="tab-pane active" id="home7" role="tabpanel">

                            <div class="form-head mb-2 text-center">
                                <div class="white-box p-1">
                                    <h4>Utility Management System</h4>
                                    <h4>Hamdard University</h4>
                                    <h4>@yield('title')</h4>
                                </div>
                            </div>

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

                            {{-- container --}}

                            <div class="">
                                <form class="form-box form pt-3" action="{{ route('assignConsumerCostCenter.report') }}"
                                    method="GET">

                                    <!-- Company Code Row -->
                                    <div class="row align-items-center border py-1 rounded"
                                        style="border-bottom: 4px solid #333F4F !important;">
                                        <div class="col-md-2">
                                            <h6 class="mb-0 font-weight-bold">Company</h6>
                                        </div>
                                        <div class="col-md-4">
                                            @php
                                                $company_list = DB::select('select * from acc_companies');
                                            @endphp
                                            <select class="form-select form-control select2" id="check_assign_company"
                                                name="assign_company">
                                                <option value="">--- Choose ---</option>
                                                @foreach ($company_list as $key => $val)
                                                    <option value="{{ $val->company_code }}"
                                                        @if ($r_assign_company == $val->company_code) selected @endif>
                                                        {{ $val->company_code }}
                                                        ({{ $val->company_name }})
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <!-- Project Opening Unit Row -->
                                    <div class="row align-items-center border py-1 rounded"
                                        style="border-bottom: 4px solid #333F4F !important;">
                                        <div class="col-sm-2">
                                            <h6 class="mb-0 font-weight-bold">Project / Operating Unit</h6>
                                        </div>
                                        <div class="col-sm-4">

                                            @php

                                                if ($r_assign_company != null) {
                                                    $project = DB::table('acc_operating_units')
                                                        ->select('*')
                                                        ->where('company_code', $r_assign_company)
                                                        ->get();

                                                    $faculty = DB::table('acc_faculties')
                                                        ->select('*')
                                                        ->where('company_code', $r_assign_company)
                                                        ->get();

                                                    $institute = DB::table('acc_institute')
                                                        ->where('company_code', $r_assign_company)
                                                        ->get();

                                                    $department = DB::table('acc_department')
                                                        ->where('company_code', $r_assign_company)
                                                        ->get();

                                                    $utility_head = DB::table('um_utility_head')
                                                        ->where('assign_company', $r_assign_company)
                                                        ->get();

                                                    $utility_group = DB::table('um_utility_group')
                                                        ->where('assign_company', $r_assign_company)
                                                        ->get();

                                                    $utility_type = DB::table('um_utility_type')
                                                        ->where('assign_company', $r_assign_company)
                                                        ->get();
                                                } else {
                                                    $project = [];
                                                    $faculty = [];
                                                    $institute = [];
                                                    $department = [];
                                                    $utility_head = [];
                                                    $utility_group = [];
                                                    $utility_type = [];
                                                }

                                            @endphp

                                            <select class="form-select form-control select2" id="check_assign_project"
                                                name="assign_project">
                                                <option value="">Select</option>
                                                @foreach ($project as $item)
                                                    <option value="{{ $item->project_code }}"
                                                        @if ($r_assign_project == $item->project_code) selected @endif>
                                                        {{ $item->project_name }}
                                                        - ({{ $item->project_code }})</option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="col-sm-2">
                                            <h6 class="mb-0 font-weight-bold">Faculty</h6>
                                        </div>
                                        <div class="col-sm-4">
                                            <select class="form-select form-control select2" id="check_assign_faculty"
                                                name="assign_faculty">
                                                <option value="">Select</option>
                                                @foreach ($faculty as $item)
                                                    <option value="{{ $item->faculty_code }}"
                                                        @if ($r_assign_faculty == $item->faculty_code) selected @endif>
                                                        {{ $item->faculty_name }}
                                                        - ({{ $item->faculty_code }})</option>
                                                @endforeach
                                            </select>
                                        </div>

                                    </div>

                                    <!-- Project Opening Unit Row 2-->
                                    <div class="row align-items-center border py-1 rounded"
                                        style="border-bottom: 4px solid #333F4F !important;">
                                        <div class="col-sm-2">
                                            <h6 class="mb-0 font-weight-bold">Institue</h6>
                                        </div>
                                        <div class="col-sm-4">
                                            <select class="form-select form-control select2" id="check_assign_institute"
                                                name="assign_institute">
                                                <option value="">Select</option>
                                                @foreach ($institute as $item)
                                                    <option value="{{ $item->institute_code }}"
                                                        @if ($r_assign_institute == $item->institute_code) selected @endif>
                                                        {{ $item->institute_name }} - ({{ $item->institute_code }})
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="col-sm-2">
                                            <h6 class="mb-0 font-weight-bold">Department</h6>
                                        </div>
                                        <div class="col-sm-4">
                                            <select class="form-select form-control select2" id="check_assign_department"
                                                name="assign_department">
                                                <option value="">Select</option>
                                                @foreach ($department as $item)
                                                    <option value="{{ $item->department_code }}"
                                                        @if ($r_assign_department == $item->department_code) selected @endif>
                                                        {{ $item->department_name }} - ({{ $item->department_code }})
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <div class="row align-items-center border py-1 rounded"
                                        style="border-bottom: 4px solid #333F4F !important;">
                                        <div class="col-sm-2">
                                            <h6 class="mb-0 font-weight-bold">Utility Head</h6>
                                        </div>
                                        <div class="col-sm-4">
                                            <select class="form-select form-control select2" id="check_assign_head_utility"
                                                name="assign_head_utility">
                                                <option value="">Select</option>
                                                @foreach ($utility_head as $item)
                                                    <option value="{{ $item->hou_code }}"
                                                        @if ($r_assign_head_utility == $item->hou_code) selected @endif>
                                                        {{ $item->hou_title }} - ({{ $item->hou_code }})</option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="col-sm-2">
                                            <h6 class="mb-0 font-weight-bold">Utility Group</h6>
                                        </div>
                                        <div class="col-sm-4">
                                            <select class="form-select form-control select2" id="check_assign_utility_group"
                                                name="assign_utility_group">
                                                <option value="">Select</option>
                                                @foreach ($utility_group as $item)
                                                    <option value="{{ $item->utility_group_code }}"
                                                        @if ($r_assign_utility_group == $item->utility_group_code) selected @endif>
                                                        {{ $item->utility_group_name }} -
                                                        ({{ $item->utility_group_code }})
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <div class="row mb-2 align-items-center border py-1 rounded"
                                        style="border-bottom: 4px solid #333F4F !important;">
                                        <div class="col-sm-2">
                                            <h6 class="mb-0 font-weight-bold">Utility Type</h6>
                                        </div>
                                        <div class="col-sm-4">
                                            <select class="form-select form-control select2" id="check_assign_utility_type"
                                                name="assign_utility_type">
                                                <option value="">Select</option>
                                                @foreach ($utility_type as $item)
                                                    <option value="{{ $item->utility_type_code }}"
                                                        @if ($r_assign_utility_type == $item->utility_type_code) selected @endif>
                                                        {{ $item->utility_type_name }} -
                                                        ({{ $item->utility_type_code }})
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>

                                    </div>

                                    <div class="row align-items-center">
                                        <div class="col-sm-2">
                                            <button style="font-size: 12px" type="submit"
                                                class="btn btn-dark btn-lg report" name="submitbtn" value="submit">Run
                                                Report</button>
                                        </div>
                                    </div>
                                </form>

                            </div>
                        </div>
                    </div>



                    {{-- <div class="row mt-5"> --}}
                    {{-- <h4 class="ps-0 mb-4">Grid View</h4> --}}

                    {{-- <nav class="mt-5">
                                <div class="nav nav-tabs" id="nav-tab" role="tablist">
                                  <a class="nav-item nav-link active" id="nav-home-tab" data-toggle="tab" href="#nav-home" role="tab" aria-controls="nav-home" aria-selected="true">VENDOR ACCOUNT STATEMENT</a>
                                  <a class="nav-item nav-link" id="nav-profile-tab" data-toggle="tab" href="#nav-profile" role="tab" aria-controls="nav-profile" aria-selected="false">GL DETAIL REPORT</a>
                                </div>
                              </nav> --}}
                    <div class="tab-content mt-4" id="nav-tabContent">
                        <div class="tab-pane fade show active" id="nav-home" role="tabpanel"
                            aria-labelledby="nav-home-tab">
                            <div class="row mb-3">
                                <div class="col-md-4 d-flex align-items-center">
                                    <p class="mb-0 fw-bold mr-3">PDF</p>
                                    {{-- <a href="#" class="btn btn-outline-dark mr-3">View In PDF</a> --}}
                                    <form action="{{ route('assignConsumerCostCenter.pdf') }}" method="GET"
                                        target="_blank">

                                        <input type="hidden" name="pdf_assign_company"
                                            value="{{ $r_assign_company != null ? $r_assign_company : '' }}">
                                        <input type="hidden" name="pdf_assign_project"
                                            value="{{ $r_assign_project != null ? $r_assign_project : '' }}">
                                        <input type="hidden" name="pdf_assign_faculty"
                                            value="{{ $r_assign_faculty != null ? $r_assign_faculty : '' }}">
                                        <input type="hidden" name="pdf_assign_institute"
                                            value="{{ $r_assign_institute != null ? $r_assign_institute : '' }}">
                                        <input type="hidden" name="pdf_assign_department"
                                            value="{{ $r_assign_department != null ? $r_assign_department : '' }}">
                                        <input type="hidden" name="pdf_assign_head_utility"
                                            value="{{ $r_assign_head_utility != null ? $r_assign_head_utility : '' }}">
                                        <input type="hidden" name="pdf_assign_utility_group"
                                            value="{{ $r_assign_utility_group != null ? $r_assign_utility_group : '' }}">
                                        <input type="hidden" name="pdf_assign_utility_type"
                                            value="{{ $r_assign_utility_type != null ? $r_assign_utility_type : '' }}">

                                        <button type="submit" class="btn btn-outline-dark ms-3 me-3">View In
                                            PDF</button>
                                    </form>
                                    {{-- <a href="#" class="btn btn-outline-dark">View In PDF</a> --}}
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
                                <thead class="bg-dark text-white fw-normal">

                                    {{-- <th class="fw-normal">Company</th> --}}
                                    <th class="fw-normal">Project</th>
                                    <th class="fw-normal">Faculty</th>
                                    <th class="fw-normal">Institute</th>
                                    <th class="fw-normal">Department</th>
                                    <th class="fw-normal">Consumer No.</th>
                                    <th class="fw-normal">Account ID</th>

                                </thead>
                                <tbody>

                                    @forelse ($assign_consumer_no_to_cost_center_list as $item)
                                        <tr>
                                            {{-- <td>{{ $item->assign_company }}</td> --}}
                                            <td>{{ $item->assign_project }}</td>
                                            <td>{{ $item->assign_faculty }}</td>
                                            <td>{{ $item->assign_institute }}</td>
                                            <td>{{ $item->department_name }}</td>
                                            <td>{{ $item->assign_consumer }}</td>
                                            <td>{{ $item->account_id }}</td>
                                            {{-- <td>{{ $item->assign_department }} ( {{ $item->department_name }} )</td> --}}
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6">No Data Found</td>
                                        </tr>
                                    @endforelse

                                </tbody>

                                <tfoot>
                                    <tr>
                                        {{-- <th>Total</th> --}}
                                        <th></th> <!-- Placeholder For Company -->
                                        <th></th> <!-- Placeholder For Project -->
                                        <th></th> <!-- Placeholder For Faculty -->
                                        <th></th> <!-- Placeholder For Institute -->
                                        <th></th> <!-- Placeholder For Department -->
                                    </tr>
                                </tfoot>

                            </table>
                        </div>
                        <div class="tab-pane fade" id="nav-profile" role="tabpanel" aria-labelledby="nav-profile-tab">
                            <div class="row mb-3">
                                <div class="col-md-4 d-flex align-items-center">
                                    <p class="mb-0 fw-bold">PDF</p>
                                    <a href="#" class="btn btn-outline-dark ms-3 me-3">View In PDF</a>
                                    <a href="#" class="btn btn-outline-dark">View In PDF</a>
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

                                    {{-- @forelse ($gl_report_data_list as $item)
                                                <tr>
                                                 <td>{{ date('d-M-y',strtotime($item->transaction_date)) }}</td>
                                    <td>{{ $item->voucher_type }}</td>
                                    <td>{{ $item->transaction_id }}</td>
                                    <td>{{ $item->project }}</td>
                                    <td>{{ $item->faculty }}</td>
                                    <td>{{ $item->faculty }}</td>
                                    <td>{{ $item->detail_narration }}</td>
                                    <td>{{ $item->detail_narration }}</td>
                                    <td>{{ number_format($item->dr) }}</td>
                                    <td>{{ number_format($item->cr) }}</td>
                                    <td>{{ number_format($item->balance) }}</td>

                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="7">No data found</td>
                                    </tr>
                                    @endforelse --}}

                                </tbody>

                                <tfoot>
                                    <tr>
                                        <th>Total</th>
                                        <th></th> <!-- Placeholder for Voucher Type -->
                                        <th></th> <!-- Placeholder for Transaction ID -->
                                        <th></th> <!-- Placeholder for Description Opening Balance -->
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
                                        type="button" role="tab" aria-controls="home" aria-selected="true">VENDOR ACCOUNT STATEMENT</button>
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

            // $('#check_assign_project').prop('disabled', true);
            // $('#check_assign_faculty').prop('disabled', true);
            // $('#check_assign_institute').prop('disabled', true);
            // $('#check_assign_department').prop('disabled', true);
            // $('#check_assign_head_utility').prop('disabled', true);
            // $('#check_assign_utility_group').prop('disabled', true);
            // $('#check_assign_utility_type').prop('disabled', true);


            $('#check_assign_company').change(function() {

                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                var assign_company = $(this).val();
                if (assign_company == '') {
                    $("#c_name").val('');
                }
                $.ajax({
                    url: "{{ url('/company/assign-consumer/cost-center') }}",
                    method: "POST",
                    data: {
                        'assign_company': assign_company
                    },
                    success: function(data) {
                        $("#check_assign_project").html(data.project);
                        $("#check_assign_faculty").html(data.faculty);
                        $("#check_assign_head_utility").html(data.utility_head);
                        $("#check_assign_utility_group").html(data.utility_group);
                        $("#check_assign_utility_type").html(data.utility_type);
                        $("#check_assign_institute").html(data.institute);
                        $("#check_assign_department").html(data.department);
                    }
                });

            });

            $('#check_assign_project').change(function() {

                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                var p_code = $(this).val();

                $.ajax({
                    url: "{{ url('/getinstitutebyproject/assign-consumer/cost-center') }}",
                    method: "POST",
                    data: {
                        'p_code': p_code
                    },
                    success: function(data) {
                        $("#check_assign_institute").html(data.institute);
                    }
                });

            });


            $('#check_assign_faculty').change(function() {

                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                var f_code = $(this).val();

                $.ajax({
                    url: "{{ url('/getdeptbyfaculty/assign-consumer/cost-center') }}",
                    method: "POST",
                    data: {
                        'f_code': f_code
                    },
                    success: function(data) {
                        $("#check_assign_department").html(data.department);
                    }
                });

            });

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
                }],
                columnDefs: [{
                        type: 'date',
                        targets: 0
                    } // Assuming "Date" is the first column (index 0)
                ],
                order: [
                    [0, 'asc']
                ]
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
