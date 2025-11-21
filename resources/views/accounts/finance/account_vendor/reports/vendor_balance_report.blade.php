@extends('layout.finance_main')
@section('title', 'VENDOR BALANCE REPORT')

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
            <h4 class="text-themecolor">VENDOR BALANCE REPORT</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item active">VENDOR BALANCE REPORT</li>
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
                        <h4 class="text-center title font-weight-bold">VENDOR BALANCE REPORT</h4>
                    </div>

                    {{-- container --}}

                    <div class="">
                        <form action="{{ url('/acc/vendor/vendor-balance/report') }}" method="GET" target="_self" id="myForm">

                            <input type="hidden" id="submitpdfbtn" name="submitpdfbtn" value="">
                            <input type="hidden" id="submitbtn" name="submitbtn" value="">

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
                                                ({{ $val->company_name }})</option>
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
                                    <h6 class="mb-0 font-weight-bold">Date Form</h6>
                                </div>
                                <div class="col-md-4">
                                    {{-- <input type="date" class="form-control" name="from_date" value="{{ ($from_date != null) ? date('Y-m-d',strtotime($from_date)) : date('Y-m-d')}}"> --}}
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
                                    {{-- <input type="date" class="form-control" name="to_date" value="{{ ($to_date != null) ? date('Y-m-d',strtotime($to_date)) : date('Y-m-d')}}"> --}}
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
                            {{-- <div class="row mb-2 align-items-center border py-2 rounded"
                                style="border-bottom: 10px solid #16365c !important;">
                                <div class="col-md-2">
                                    <h6 class="mb-0 font-weight-bold">Vendor Code</h6>
                                </div>
                                <div class="col-md-4">
                                    @php
                                        if ($r_comp_code != null) {
                                            $vendor_profile_list = DB::table('acc_vendor_profile')
                                                ->where('assign_company', $r_comp_code)
                                                ->where('status', 'Active')
                                                ->get();
                                        } else {
                                            $vendor_profile_list = [];
                                        }

                                    @endphp
                                    <select class="form-select form-control select2" id="vendor_profile_code"
                                        name="vendor_profile_code">
                                        <option value="">Select vendor</option>
                                        @foreach ($vendor_profile_list as $item)
                                            <option value="{{ $item->id }}"
                                                @if ($r_vendor_profile_code == $item->id) selected @endif>
                                                {{ $item->vendor_company_name }} - ({{ $item->id }})</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div> --}}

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
                                    <button type="button" class="btn btn-dark btn-lg mysubmitbtn" btnaction="grid"
                                        >Go</button>
                                      
                                </div>
                                <div class="col-sm-2 offset-8 text-right">
                                    <button type="button" class="btn btn-outline-dark ms-3 me-3 mysubmitbtn" btnaction="pdf"
                                    >View In
                                        PDF</button>
                                </div>
                            </div>

                        </form>

                        {{-- <div class="row mt-5"> --}}
                        {{-- <h4 class="ps-0 mb-4">Grid View</h4> --}}

                        {{-- <nav class="mt-5">
                                <div class="nav nav-tabs" id="nav-tab" role="tablist">
                                  <a class="nav-item nav-link active" id="nav-home-tab" data-toggle="tab" href="#nav-home" role="tab" aria-controls="nav-home" aria-selected="true">VENDOR BALANCE REPORT</a>
                                  <a class="nav-item nav-link" id="nav-profile-tab" data-toggle="tab" href="#nav-profile" role="tab" aria-controls="nav-profile" aria-selected="false">GL DETAIL REPORT</a>
                                </div>
                              </nav> --}}
                        <div class="tab-content mt-4" id="nav-tabContent">
                            <div class="tab-pane fade show active" id="nav-home" role="tabpanel"
                                aria-labelledby="nav-home-tab">
                                <div class="row mb-3">
                                    <div class="col-md-4 d-flex align-items-center">
                                        {{-- <p class="mb-0 fw-bold mr-3">PDF</p> --}}
                                        {{-- <a href="#" class="btn btn-outline-dark mr-3">View In PDF</a> --}}
                                        {{-- <form action="{{ url('/acc/vendor/vendor-balance/report/pdf') }}"
                                            method="GET" target="_blank">

                                            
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
                                        </form> --}}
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

                                <table class="table table-striped" id="example2311">
                                    <thead class="bg-blue text-white fw-normal">
                                        <th class="fw-normal" style="width: 85px !important;">S.NO.</th>
                                        <th class="fw-normal">VENDOR CODE</th>
                                        <th class="fw-normal">TITLE OF VENDOR</th>
                                        <th class="fw-normal">OPENING BALANCE DEBIT</th>
                                        <th class="fw-normal">OPENING BALANCE CREDIT</th>
                                        <th class="fw-normal">DEBIT FOR THE YEAR</th>
                                        <th class="fw-normal">CREDIT FOR THE YEAR</th>
                                        <th class="fw-normal">CLOSING BALANCE DEBIT</th>
                                        <th class="fw-normal">CLOSING BALANCE CREDIT</th>
                                    </thead>
                                    @php
                                        $dr_total = 0;
                                        $cr_total = 0;
                                        $balance_total=0;
                                        $std_balance=0;
                                        $balance_total = 0;
                                        $balance_dr=0;
                                        $balance_cr=0;
                                        $t_op_dr=0;
                                        $t_op_cr=0;
                                        $t_dr=0;
                                        $t_cr=0;
                                        $t_balance_dr=0;
                                        $t_balance_cr=0;
                                        $op_dr=0;
                                        $op_cr=0;
                                        $op_balance=0;
                                    @endphp
                                    <tbody>
                                                           
                                        @forelse ($vendor_report_data_list as $key=>$item)

                                         
                                        @php
                                        $get_sub_gl_data = DB::table('acc_sub_gl_accounts')
                                                ->join('acc_head_of_acc_type', 'acc_sub_gl_accounts.head_acc_type', '=', 'acc_head_of_acc_type.head_of_acc_type_code')
                                                ->join('acc_head_of_accounts', 'acc_head_of_acc_type.head_of_acc', '=', 'acc_head_of_accounts.head_acc_code')
                                                ->select('acc_head_of_accounts.head_acc as main_acc_type','acc_head_of_acc_type.head_of_acc_type as main_account_title','acc_sub_gl_accounts.sub_gl_acc_code','acc_sub_gl_accounts.sub_gl_acc')
                                                ->where('acc_sub_gl_accounts.sub_gl_acc_code', '250000')
                                                            ->first();
                                                $get_vendor_data=DB::table('acc_vendor_profile')->where('id',$item->detail_account_id)->first();
                                                // $main_acc_type=DB::table('ums_drcr_transactions')
                                                // ->join('acc_coa_heads', 'ums_drcr_transactions.gl_acc', '=', 'acc_coa_heads.gl_acc_code')
                                                // ->where('ums_drcr_transactions.detail_account_id', $item->vendor_code)
                                                // ->select('acc_coa_heads.main_acc_type as main_acc_type')
                                                // ->first();
                                                if (isset($get_sub_gl_data->main_acc_type)) {
                                                    if ($get_sub_gl_data->main_acc_type == 'ASSETS' || $get_sub_gl_data->main_acc_type == 'LIABILITIES' || $get_sub_gl_data->main_acc_type == 'RESERVE') {
                                                        $op_balance = DB::table('transactions_drcr_ums')
                                                            ->selectRaw('NVL(SUM(dr), 0) - NVL(SUM(cr), 0) AS balance')
                                                            ->where(DB::raw('TRUNC(transaction_date)'), '<', $from_date)
                                                            ->where('detail_account_id', $item->detail_account_id)
                                                            ->value('balance');
                                                        // $op_balance = null;
                                                    } else {
                                                        $op_balance = 0;
                                                    }
                                                } else {
                                                    $op_balance = 0;
                                                }
                                    
                                               

                                         if ($op_balance>0) {
                                            $op_dr=$op_balance;
                                         }else {
                                            $op_cr=0;
                                         }

                                         if ($op_balance<0) {
                                            $op_cr=abs($op_balance);
                                         }else {
                                            $op_dr=0;
                                         }

                                         if ($op_balance == 0) {
                                                    $op_dr = 0;
                                                    $op_cr = 0;
                                                }
                                                
                                            $dr_total = $item->dr+$op_dr;
                                            $cr_total = $item->cr+$op_cr;
                                            $balance_total=$dr_total-$cr_total;

                                            if ($balance_total > 0 ) {
                                                $balance_dr=abs($balance_total);
                                                $balance_cr=0;
                                            } else {
                                                $balance_cr=abs($balance_total);
                                                $balance_dr=0;
                                            }

                                            // Calculate Total 
                                            $t_op_dr+=$op_dr;
                                            $t_op_cr+=$op_cr;
                                            $t_dr+=$item->dr;
                                            $t_cr+=$item->cr;
                                            $t_balance_dr+=$balance_dr;
                                            $t_balance_cr+=$balance_cr;
                                        @endphp

                                        <tr>
                                         <td style="width: 85px !important;">&nbsp;
                                            {{ ++$key }}
                                        </td>
                                        <td>&nbsp;
                                            {{ $get_vendor_data->id }}
                                        </td>
                                         <td>&nbsp;
                                            {{ $get_vendor_data->vendor_company_name }}
                                        </td>
                                        
                                         @if ($op_dr!=0)
                                         <td>{{number_format($op_dr)}}</td>
                                         @else
                                             <td></td>
                                         @endif

                                         @if ($op_cr!=0)
                                         <td>{{number_format($op_cr)}} 
                                        </td>
                                         @else
                                             <td></td>
                                         @endif

                                         @if ($item->dr!=0)
                                         <td>{{number_format($item->dr)}}</td>
                                         @else
                                             <td></td>
                                         @endif

                                         @if ($item->cr!=0)
                                         <td>{{number_format($item->cr)}}</td>
                                         @else
                                             <td></td>
                                         @endif
                                         
                                         @if ($balance_dr!=0)
                                         <td>
                                            {{number_format($balance_dr)}}
                                        </td>
                                         @else
                                             <td></td>
                                         @endif

                                         @if ($balance_cr!=0)
                                        <td>
                                         {{ number_format($balance_cr) }}
                                        </td>
                                         @else
                                             <td></td>
                                         @endif
                                         
                                     </tr>
                                        @empty
                                          <tr>
                                             <td colspan="9">No data found</td>
                                         </tr>  
                                        @endforelse
                                        
                                     </tbody>

                                        <tfoot>
                                         <tr>
                                             <th>Total</th>
                                             <th></th> <!-- Placeholder for Voucher Type -->
                                             <th></th> <!-- Placeholder for Transaction ID -->
                                             <th class="total_open_balance_dr">0</th> <!-- Placeholder for Description Opening Balance -->
                                             <th class="total_open_balance_cr">0</th> <!-- Placeholder for Instrument No -->
                                             <th class="totalDebit2">0</th> <!-- Placeholder for Debit Total -->
                                             <th class="totalCredit2">0</th> <!-- Placeholder for Credit Total -->
                                             <th class="total_closing_balance_dr">0</th> <!-- Placeholder for Balance -->
                                             <th class="total_closing_balance_cr">0</th> <!-- Placeholder for Balance -->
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

    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx-populate/2.10.1/xlsx-populate.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.17.5/xlsx.full.min.js"></script>


    <script>
        $(document).ready(function() {

          

    $('.mysubmitbtn').click(function (e) { 
        e.preventDefault();
        btnaction=$(this).attr('btnaction');

        if (btnaction === 'pdf') {
            $('#myForm').attr('target', '_blank');
            $('#submitpdfbtn').val('11');
            $('#myForm').submit();
        }else{
            $('#myForm').attr('target', '_self');
            $('#submitbtn').val('11');
            $('#myForm').submit();
        }
       
    });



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
                    extend: 'excelHtml5',
                    footer: true,
                    text: 'Download In Excel',
                    exportOptions: {
                        columns: ':visible:not(.no-export)'
                    }
                }]
                ,order: [[1, 'asc']]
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
                    footer: true,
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
                var totaltotal_open_balance_drValue = 0;
                var totaltotal_open_balance_crValue = 0;
                var totalDebit = 0;
                var totalCredit = 0;
                var totaltotal_open_closing_drValue = 0;
                var totaltotal_open_closing_crValue = 0;

                table2.rows({
                    search: 'applied'
                }).data().each(function(row) {
                    // Assuming Debit and Credit are formatted strings, e.g., "1,234.56"
                    var total_open_balance_drValue = parseFloat(row[3].replace(/,/g, '')) || 0; // Parse and remove commas
                    var total_open_balance_crValue = parseFloat(row[4].replace(/,/g, '')) || 0; // Parse and remove commas
                    var debitValue = parseFloat(row[5].replace(/,/g, '')) || 0; // Parse and remove commas
                    var creditValue = parseFloat(row[6].replace(/,/g, '')) || 0; // Parse and remove commas
                    var total_open_closing_drValue = parseFloat(row[7].replace(/,/g, '')) || 0; // Parse and remove commas
                    var total_open_closing_crValue = parseFloat(row[8].replace(/,/g, '')) || 0; // Parse and remove commas


                    totaltotal_open_balance_drValue += total_open_balance_drValue;
                    totaltotal_open_balance_crValue += total_open_balance_crValue;
                    totalDebit += debitValue;
                    totalCredit += creditValue;
                    totaltotal_open_closing_drValue += total_open_closing_drValue;
                    totaltotal_open_closing_crValue += total_open_closing_crValue;
                });

                // Format the totals for display
                var formattedTotal_open_balance_drValue = totaltotal_open_balance_drValue.toFixed().replace(/\B(?=(\d{3})+(?!\d))/g, ',');
                var formattedTotal_open_balance_crValue = totaltotal_open_balance_crValue.toFixed().replace(/\B(?=(\d{3})+(?!\d))/g, ',');
                var formattedTotalDebit = totalDebit.toFixed().replace(/\B(?=(\d{3})+(?!\d))/g, ',');
                var formattedTotalCredit = totalCredit.toFixed().replace(/\B(?=(\d{3})+(?!\d))/g, ',');
                var formattedTotal_open_closing_drValue = totaltotal_open_closing_drValue.toFixed().replace(/\B(?=(\d{3})+(?!\d))/g, ',');
                var formattedTotal_open_closing_crValue = totaltotal_open_closing_crValue.toFixed().replace(/\B(?=(\d{3})+(?!\d))/g, ',');


                // Update the footer elements
                // $('#example23 tfoot th:nth-child(6)').text(formattedTotalDebit);
                // $('#example23 tfoot th:nth-child(7)').text(formattedTotalCredit);
                // $('.totalDebit').text(totalDebit.toFixed(2));
                // $('.totalCredit').text(totalCredit.toFixed(2));
                $('.total_open_balance_dr').text(formattedTotal_open_balance_drValue);
                $('.total_open_balance_cr').text(formattedTotal_open_balance_crValue);
                $('.totalDebit2').text(formattedTotalDebit);
                $('.totalCredit2').text(formattedTotalCredit);
                $('.total_closing_balance_dr').text(formattedTotal_open_closing_drValue);
                $('.total_closing_balance_cr').text(formattedTotal_open_closing_crValue);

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
