@extends('layout.finance_main')
@section('title','BALANCE SHEET SUMMARIZED / NOTES')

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
    font-weight: 600!important;
}

.dataTables_scrollHeadInner table {
  width: 100% !important;
  max-width: 100% !important;
}


#example23_filter input.form-control.form-control-sm{
    border: 1px solid black;
}

table#example23 {
    width: 100% !important;
}

table#example2311 {
    width: 100% !important;
}

.dataTables_scrollHeadInner {
    width: 100% !important;
}


/* loader  */

.loader-container2 {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 9999;
        }

        .loader2 {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            border: 4px solid #f3f3f3;
            border-top: 4px solid #3498db;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            animation: spin 2s linear infinite;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }
/* loader  */


</style>
{{-- loader  --}}
<div id="loader" class="loader-container2">
    <div class="loader2"></div>
</div>
{{-- loader  --}}
    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">BALANCE SHEET SUMMARIZED / NOTES</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                    <li class="breadcrumb-item active">BALANCE SHEET SUMMARIZED / NOTES</li>
                </ol>
                {{-- <a href="{{ route('vt-form') }}" class="btn btn-success  d-lg-block m-l-15">
                    <i class="fa fa-plus-circle"></i> Create Voucher Type</a> --}}
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            @if(session()->has('status'))
                <div class="alert alert-success">
                    {{ session()->get('status') }}
                </div>
            @endif

            @if(session()->has('errors'))
                <div class="alert alert-danger">
                    {{ session()->get('errors') }}
                </div>
            @endif
            <div class="card">

                <div class="card-body">
                    <div class="p-3">
                        {{-- <h2 class="text-center title">HAMDARD UNIVERSITY</h2> --}}
                        <h4 class="text-center title font-weight-bold">BALANCE SHEET SUMMARIZED / NOTES</h4>
                    </div>

                    {{-- container --}}

                    <div class="">
                        <form action="{{ url('/acc/financial-reporting/balance-sheet/summarized-notes/report') }}" method="GET" id="searchresult">
                        <!-- Company Code Row -->
                        <div class="row mb-2 align-items-center border py-2 rounded"
                            style="border-bottom: 10px solid #16365c !important;">
                            <div class="col-md-2">
                                <h6 class="mb-0 font-weight-bold">Company Code</h6>
                            </div>
                            <div class="col-md-4">
                                @php
                                    $company_list=DB::select("select * from acc_companies");
                                @endphp
                                <select class="form-select form-control select2" id="comp_code" name="comp_code">
                                    <option value="">--- Choose ---</option>
                                    @foreach($company_list as $key => $val)
                                        <option value="{{$val->company_code}}" @if($r_comp_code==$val->company_code) selected @endif>{{$val->company_code}} ({{$val->company_name}})</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                
                
                        <!-- Period Range Row -->
                        <div class="row mb-2 align-items-center border pt-0 py-2 rounded"
                            style="border-bottom: 10px solid #16365c !important;">
                            <div class="col-md-12">
                            <h6 class="mb-2 border-bottom py-3 px-2 mt-0 text-white rounded-top" style="background-color: #16365c;">Period Range</h6>
                            </div>

                            {{-- For Date START --}}
                            <div class="col-md-2">
                                <h6 class="mb-0 font-weight-bold">Date From</h6>
                            </div>
                            <div class="col-md-4">
                                <div class="input-group mb-3">
                                    <input type="text" name="from_date" id="check_month_range_to" class="form-control date-input" value="{{ ($from_date != null) ? date('d-M-y',strtotime($from_date)) : ''}}">
                                    <div class="input-group-append">
                                        <span class="input-group-text" id="calendar-icon"><i class="fas fa-calendar"></i></span>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-2">
                                <h6 class="mb-0 font-weight-bold">Date To</h6>
                            </div>
                            <div class="col-md-4">
                                <div class="input-group mb-3">
                                    <input type="text" name="to_date" id="check_month_range_from" class="form-control date-input" value="{{ ($to_date != null) ? date('d-M-y',strtotime($to_date)) : ''}}">
                                    <div class="input-group-append">
                                     <span class="input-group-text" id="calendar-icon2"><i class="fas fa-calendar"></i></span>
                                     </div>
                                </div>
                            </div>
                            {{-- For Date END --}}

                            {{-- For Month START --}}
                            <div class="col-md-2">
                                <h6 class="mb-0 font-weight-bold">Month From</h6>
                            </div>
                            <div class="col-md-4">
                                <div class="input-group mb-3">
                                    <input type="month" name="from_month" id="check_month_range_to" class="form-control" value="{{ ($from_month != null) ? date('Y-m',strtotime($from_month)) : ''}}">
                                </div>
                            </div>
                
                            <div class="col-md-2">
                                <h6 class="mb-0 font-weight-bold">Month To</h6>
                            </div>
                            <div class="col-md-4">
                                <div class="input-group mb-3">
                                    <input type="month" name="to_month" id="check_month_range_from" class="form-control" value="{{ ($to_month != null) ? date('Y-m',strtotime($to_month)) : ''}}">
                                </div>
                            </div>

                            {{-- For Month END --}}

                             {{-- For Year START --}}
                             <div class="col-md-2">
                                <h6 class="mb-0 font-weight-bold">Year From</h6>
                            </div>
                            <div class="col-md-4">
                                <div class="input-group mb-3">
                                    <input type="text" name="from_year" id="" class="form-control" value="{{ ($from_year != null) ? $from_year : ''}}">
                                </div>
                            </div>
                
                            <div class="col-md-2">
                                <h6 class="mb-0 font-weight-bold">Year To</h6>
                            </div>
                            <div class="col-md-4">
                                <div class="input-group mb-3">
                                    <input type="text" name="to_year" id="" class="form-control" value="{{ ($to_year != null) ? $to_year : ''}}">
                                </div>
                            </div>
                            {{-- For Year END --}}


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
                                        $vendor_profile_list = DB::table('acc_vendor_profile')->where('assign_company',$r_comp_code)->where('status','Active')->get();
                                    } else {
                                        $vendor_profile_list =[];
                                    }
                                @endphp
                                <select class="form-select form-control select2" id="vendor_profile_code" name="vendor_profile_code">
                                    <option value="">Select vendor</option>
                                    @foreach ($vendor_profile_list as $item)
                                        <option value="{{ $item->id }}" @if($r_vendor_profile_code==$item->id) selected @endif>{{ $item->vendor_company_name }} - ({{ $item->id }})</option>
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
                                        $oUint = DB::table('acc_operating_units')->select('*')->where('company_code',$r_comp_code)->get();

                                        $faculty = DB::table('acc_faculties')->select('*')->where('company_code',$r_comp_code)->get();


                                        $institute = DB::table('acc_institute')->where('company_code',$r_comp_code)->get();

                                        $dept = DB::table('acc_department')->where('company_code',$r_comp_code)->get();
                                    } else {
                                        $oUint =[];
                                        $faculty =[];
                                        $institute =[];
                                        $dept =[];
                                    }
                                @endphp
                                <select class="form-select form-control select2" id="project_code" name="project_id">
                                    <option value="">Select</option>
                                    @foreach ($oUint as $item)
                                        <option value="{{ $item->project_code }}" @if($r_project_id==$item->project_code) selected @endif>{{ $item->project_name }} - ({{ $item->project_code }})</option>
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
                                        <option value="{{ $item->faculty_code }}" @if($r_faculty_id==$item->faculty_code) selected @endif>{{ $item->faculty_name }} - ({{ $item->faculty_code }})</option>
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
                                    <option value="{{ $item->institute_code }}" @if($r_institute_id==$item->institute_code) selected @endif>{{ $item->institute_name }} - ({{ $item->institute_code }})</option>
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
                                    <option value="{{ $item->department_code }}" @if($r_department_id==$item->department_code) selected @endif>{{ $item->department_name }} - ({{ $item->department_code }})</option>
                                    @endforeach
                                </select>
                            </div>                            
                        </div>

                        <div class="row mb-2 align-items-center">
                        <div class="col-sm-2">
                            <input type="hidden" name="submitbtn" value="submit">
                            <button type="button" class="btn btn-dark btn-lg submitbtn123" id="submitbtn123">Run Report</button>
                        </div>
                        </div>

                    </form>
                
                        {{-- <div class="row mt-5"> --}}
                            {{-- <h4 class="ps-0 mb-4">Grid View</h4> --}}
                            
                            <nav class="mt-5">
                                <div class="nav nav-tabs" id="nav-tab" role="tablist">
                                  <a class="nav-item nav-link active" id="nav-home-tab" data-toggle="tab" href="#nav-home" role="tab" aria-controls="nav-home" aria-selected="true">BALANCE SHEET SUMMARIZED / NOTES</a>
                                  {{-- <a class="nav-item nav-link" id="nav-profile-tab" data-toggle="tab" href="#nav-profile" role="tab" aria-controls="nav-profile" aria-selected="false">Sub GL Account (BALANCE SHEET SUMMARIZED / NOTES)</a> --}}
                                </div>
                              </nav>
                              @php
                              function getValueForKey($key, $old_ids) {
                                 // Check if the key exists in the array
                                 if (array_key_exists($key, $old_ids)) {
                                     // Return the corresponding value
                                     return $old_ids[$key];
                                 } else {
                                     // Key not found
                                     return "Key not found";
                                 }
                             }
                             
                             @endphp
                              <div class="tab-content mt-4" id="nav-tabContent">
                                <div class="tab-pane fade show active" id="nav-home" role="tabpanel" aria-labelledby="nav-home-tab">
                                    
                                    @if ($from_year !=null && $to_year !=null)

                                    @php
                                      $previous_general_reserve=[];
                                                foreach ($years as $key => $year) {
                                                    $previous_general_reserve[$year]=0;
                                                    $pre_general_reserve = DB::select("SELECT
                    ABS((SELECT NVL(SUM(dr), 0) - NVL(SUM(cr), 0) AS balance
                         FROM transactions_drcr_ums
                         WHERE TRUNC(transaction_date)<'".($year-1)."-07-01'
                           AND detail_account_id IN (SELECT detail_account_id
                           FROM coa_heads
                           WHERE main_account_type IN ('Revenue', 'Expense')))) AS op_cr,
                    TO_NUMBER(NULL) AS Dr,
                    TO_NUMBER(NULL) AS Cr
                FROM dual");

                // dd($pre_general_reserve);
                                                    $previous_general_reserve[$year]=$pre_general_reserve[0]->op_cr;
                                                }
                                    @endphp
                                    {{-- Year Gl Start  --}}
                                    <div class="row mb-3">
                                            <div class="col-md-4 d-flex align-items-center">
                                                <p class="mb-0 fw-bold mr-3">PDF</p>
                                                <form action="{{ url('/acc/financial-reporting/balance-sheet/summarized-notes/report/pdf') }}" method="GET" target="_blank">
                                                    <input type="hidden" name="pdf_report_from_year" value="{{ $from_year != null ? $from_year : '' }}">
                                                    <input type="hidden" name="pdf_report_to_year" value="{{ $to_year != null ? $to_year : '' }}">
                                                    <input type="hidden" name="pdf_report_from_month" value="{{ $from_month != null ? $from_month : '' }}">
                                                    <input type="hidden" name="pdf_report_to_month" value="{{ $to_month != null ? $to_month : '' }}">
                                                    <input type="hidden" name="pdf_report_from_date" value="{{ $from_date != null ? $from_date : '' }}">
                                                    <input type="hidden" name="pdf_report_to_date" value="{{ $to_date != null ? $to_date : '' }}">
                                                    <input type="hidden" name="pdf_report_project_id" value="{{ $r_project_id != null ? $r_project_id : '' }}">
                                                    <input type="hidden" name="pdf_report_faculty_id" value="{{ $r_faculty_id != null ? $r_faculty_id : '' }}">
                                                    <input type="hidden" name="pdf_report_institute_id" value="{{ $r_institute_id != null ? $r_institute_id : '' }}">
                                                    <input type="hidden" name="pdf_report_department_id" value="{{ $r_department_id != null ? $r_department_id : '' }}">
                                                    <button type="submit" class="btn btn-outline-dark ms-3 me-3">View In PDF</button>
                                                </form>

                                                <button class="btn btn-outline-dark ms-3 me-3 ml-2" id="btnExport">EXPORT REPORT</button>
                                            </div>
                                        </div>
                                        <table class="table table-striped" id="tableyear">
                                            <thead class="bg-blue text-white fw-normal">
                                                <th class="fw-normal" style="width: 78px;">Head Of Accounts</th>
                                                <th class="fw-normal" style="width: 78px;">Title of Group Accounts</th>
                                                @foreach ($years as $year)
                                                <th class="fw-normal">{{ $year }}</th>
                                                @endforeach
                                            </thead>
                                            
                                            <tbody>
                                                @php
                                                $get_head_acc_data = DB::table('acc_gl_accounts')
                                                    ->join('acc_group_accounts', 'acc_gl_accounts.group_acc_is_bs', '=', 'acc_group_accounts.group_acc_code')
                                                    ->join('acc_report_class', 'acc_gl_accounts.report_class', '=', 'acc_report_class.define_class_code')
                                                    ->join('acc_sub_gl_accounts', 'acc_gl_accounts.gl_acc_code', '=', 'acc_sub_gl_accounts.gl_acc')
                                                    // ->join('acc_group_accounts', 'acc_head_of_accounts.head_acc_code', '=', 'acc_group_accounts.assign_head_acc')
                                                    ->select('acc_gl_accounts.head_acc_type')
                                                    ->where('acc_gl_accounts.report_class','HUBSA0001')
                                                    ->whereIn('acc_gl_accounts.head_acc_type',['301','302'])
                                                    ->where('acc_gl_accounts.status','Active')
                                                    ->groupBy('acc_gl_accounts.head_acc_type')
                                                    ->orderby('acc_gl_accounts.head_acc_type','asc')
                                                    ->limit(2)
                                                    ->get();
                                                    // dd('aa');
                                                    $previousTotal=[];
                                                    foreach ($years as $key => $year) {
                                                    $previousTotal[$year]=0;
                                                }
                                                @endphp
    
                                                @forelse ($get_head_acc_data as $headacc)
                                                    @php
    
                                                $grand_group_total=[];
                                                $group_total=[];
                                                foreach ($years as $key => $year) {
                                                    $difference[$year]=0;
                                                   
                                                    $grand_group_total[$year]=0;
                                                }
    
                                                    $get_group_acc_data = DB::table('acc_gl_accounts')
                                                    ->join('acc_group_accounts', 'acc_gl_accounts.group_acc_is_bs', '=', 'acc_group_accounts.group_acc_code')
                                                    ->join('acc_report_class', 'acc_gl_accounts.report_class', '=', 'acc_report_class.define_class_code')
                                                    ->join('acc_sub_gl_accounts', 'acc_gl_accounts.gl_acc_code', '=', 'acc_sub_gl_accounts.gl_acc')
                                                    ->select('acc_group_accounts.group_acc','acc_group_accounts.group_acc_code')
                                                    ->where('acc_gl_accounts.report_class','HUBSA0001')
                                                    ->where('acc_gl_accounts.status','Active')
                                                    ->where('acc_gl_accounts.head_acc_type',$headacc->head_acc_type)
                                                    ->groupBy('acc_group_accounts.group_acc','acc_group_accounts.group_acc_code')
                                                    ->get();
                                                    @endphp
    
                                                    <tr>
                                                        <td style="text-decoration: underline;font-size: 31px;font-weight: 600;" colspan="2">
                                                            @php
                                                                $get_head_acc_type_title=DB::table('acc_head_of_acc_type')->where('head_of_acc_type_code',$headacc->head_acc_type)->first();
                                                            @endphp
                                                            {{ $get_head_acc_type_title->head_of_acc_type }}
                                                        </td>
    
                                                        @foreach ($years as $year)
                                                        <td></td>
                                                        @endforeach
    
                                                    </tr>
                                                
                                           @forelse ($get_group_acc_data as $item1)
                                           <tr>
                                            <td></td>
                                            <td style="width: 432px;font-weight: 400;font-size: medium;">{{ $item1->group_acc }}</td>
                                            
                                            @php
                                             foreach ($years as $key => $year) {
                                                    $group_total[$year]=0;
                                                }
                                                $get_gl_acc_data = DB::table('acc_gl_accounts')
        ->join('acc_group_accounts', 'acc_gl_accounts.group_acc_is_bs', '=', 'acc_group_accounts.group_acc_code')
        ->join('acc_report_class', 'acc_gl_accounts.report_class', '=', 'acc_report_class.define_class_code')
        ->join('acc_sub_gl_accounts', 'acc_gl_accounts.gl_acc_code', '=', 'acc_sub_gl_accounts.gl_acc')
        ->select('acc_gl_accounts.gl_acc_code')
        ->addSelect(DB::raw('MAX(acc_gl_accounts.gl_acc) as gl_acc'))
        ->where('acc_gl_accounts.report_class','HUBSA0001')
        ->where('acc_gl_accounts.status','Active')
        ->where('acc_group_accounts.group_acc_code', $item1->group_acc_code)
        ->groupBy('acc_gl_accounts.gl_acc_code')
        ->get();
    
                                            @endphp
    
                                            @foreach ($get_gl_acc_data as $item2)
                                            
                                            @php
                                                $get_cms_old_ids = \App\Models\User::get_cms_old_ids_by_gl($item2->gl_acc_code);
                                                                            if (!empty($get_cms_old_ids)) {
                                                                                $cms_old_ids = implode(',', $get_cms_old_ids);
                                                                            } else {
                                                                                $cms_old_ids ="";
                                                                            }
                                        $get_gl_report_class = DB::table('acc_sub_gl_accounts')
                                        ->join('acc_gl_accounts', 'acc_sub_gl_accounts.gl_acc', '=', 'acc_gl_accounts.gl_acc_code')
                                        ->join('acc_head_of_acc_type', 'acc_sub_gl_accounts.head_acc_type', '=', 'acc_head_of_acc_type.head_of_acc_type_code')
                                        ->join('acc_head_of_accounts', 'acc_head_of_acc_type.head_of_acc', '=', 'acc_head_of_accounts.head_acc_code')
                                        ->select('acc_head_of_accounts.head_acc as main_acc_type','acc_head_of_acc_type.head_of_acc_type as main_account_title','acc_sub_gl_accounts.sub_gl_acc_code','acc_sub_gl_accounts.sub_gl_acc')
                                        ->where('acc_gl_accounts.gl_acc_code', $item2->gl_acc_code)
                                        ->first();
    
                                        @endphp
                                        
    
                                        @foreach ($years as $key=>$year)
    
                                        @php
                                            
                                        if (!empty($cms_old_ids)) {
                                            if ($cms_old_ids != "vendor") {
                                                    if ($get_gl_report_class->main_acc_type == 'RESERVE' || $get_gl_report_class->main_acc_type == 'LIABILITIES' || $get_gl_report_class->main_acc_type == 'REVENUE') {
                                                        $total_show = DB::select("SELECT nvl(sum(cr),0)-nvl(sum(dr),0) as balance
                                                        FROM transactions_drcr_ums
                                                        WHERE detail_account_id IN ($cms_old_ids)
                                                        AND (project_id in ('" . implode(',', $r_old_project_id) . "') or nvl('".implode(',', $r_old_project_id)."',0)=0)
                                                        AND (faculty_id in ('" . implode(',', $r_old_faculty_id) . "') or nvl('".implode(',', $r_old_faculty_id)."',0)=0)
                                                        AND (department_id in ('" . implode(',', $r_old_department_id) . "') or nvl('".implode(',', $r_old_department_id)."',0)=0)
                                                        AND TRUNC(transaction_date) BETWEEN
                                                            '1992-01-01'
                                                            AND
                                                                (SELECT month_range_to
                                                                FROM acc_financialyear_month_range 
                                                                WHERE financial_year_code = ?)", [$year]);
                                                    }else {
                                                        $total_show = DB::select("SELECT nvl(sum(dr),0)-nvl(sum(cr),0) as balance
                                                        FROM transactions_drcr_ums
                                                        WHERE detail_account_id IN ($cms_old_ids)
                                                        AND (project_id in ('" . implode(',', $r_old_project_id) . "') or nvl('".implode(',', $r_old_project_id)."',0)=0)
                                                        AND (faculty_id in ('" . implode(',', $r_old_faculty_id) . "') or nvl('".implode(',', $r_old_faculty_id)."',0)=0)
                                                        AND (department_id in ('" . implode(',', $r_old_department_id) . "') or nvl('".implode(',', $r_old_department_id)."',0)=0)
                                                        AND TRUNC(transaction_date) BETWEEN
                                                            '1992-01-01'
                                                            AND
                                                                (SELECT month_range_to
                                                                FROM acc_financialyear_month_range 
                                                                WHERE financial_year_code = ?)", [$year]);
                                                    }
                                                } else {
                                                    $total_show = DB::select("SELECT nvl(sum(cr),0)-nvl(sum(dr),0) as balance
                                                        FROM transactions_drcr_ums
                                                        WHERE detail_account_id IN (SELECT id FROM acc_vendor_profile)
                                                        AND (project_id in ('" . implode(',', $r_old_project_id) . "') or nvl('".implode(',', $r_old_project_id)."',0)=0)
                                                        AND (faculty_id in ('" . implode(',', $r_old_faculty_id) . "') or nvl('".implode(',', $r_old_faculty_id)."',0)=0)
                                                        AND (department_id in ('" . implode(',', $r_old_department_id) . "') or nvl('".implode(',', $r_old_department_id)."',0)=0)
                                                        AND TRUNC(transaction_date) BETWEEN
                                                            '1992-01-01'
                                                            AND
                                                                (SELECT month_range_to
                                                                FROM acc_financialyear_month_range 
                                                                WHERE financial_year_code = ?)", [$year]);
                                                        }
                                                                                            $total_amount=$total_show[0]->balance;
                                                                                    } else {
                                                                                        $total_amount=0;
                                                                                    }
    
                                                                                    $group_total[$year]+=$total_amount;
                                                                                    
    
    
                                        @endphp
                                                
                                        @endforeach {{-- Year Filter Loop  --}}
    
                                            @endforeach {{-- GL Account Loop  --}}
    
                                            @foreach ($years as $year)
                                            @php
                                                $grand_group_total[$year]+=$group_total[$year];
                                            @endphp
                                            <td style="font-weight: 400;font-size: medium;">{{ number_format($group_total[$year]) }}</td>
                                            @endforeach
                                        </tr>
                                           @empty
    
                                           @endforelse {{-- Group Loop  --}}
    
                                           <tr>
                                            <td style="font-weight: 500;font-size: large;">Total</td>
                                            <td></td>
                                            @foreach ($years as $year)
                                            @php
                                                        $currentTotal = $grand_group_total[$year]; // Store the current total in a variable
                                                        $difference[$year] = $currentTotal + $previousTotal[$year]; // Calculate the difference
                                                        $previousTotal[$year] = $currentTotal; 
                                            @endphp
                                            <td style="font-weight: 500;font-size: large;">{{ number_format($grand_group_total[$year]) }}</td>
                                            @endforeach
                                           </tr>
                                           @empty
                                                    
                                                @endforelse {{-- Head Account --}}
    
                                                <tr>
                                                    <th colspan="2">Total Assets</th>
                                                    @foreach ($years as $year)
                                                    <th style="font-size: large;">{{ number_format($difference[$year]) }}</th>
                                                    @endforeach
                                                </tr>
    
                                                <tr>
                                                    <td style="font-size: 21px;font-weight: 600;" colspan="2">
                                                        TOTAL FUND BALANCE,RESERVES AND LIABILITIES
                                                    </td>
                                                </tr>
                                                {{-- *******Second Loop Start****** --}}

                                                {{-- REVENUE MINUS EXPENSE START  --}}
                                                @php
                                                        
 $get_head_acc_data = DB::table('acc_gl_accounts')
    ->join('acc_group_accounts', 'acc_gl_accounts.group_acc_is_bs', '=', 'acc_group_accounts.group_acc_code')
    ->join('acc_report_class', 'acc_gl_accounts.report_class', '=', 'acc_report_class.define_class_code')
    ->join('acc_sub_gl_accounts', 'acc_gl_accounts.gl_acc_code', '=', 'acc_sub_gl_accounts.gl_acc')
    // ->join('acc_group_accounts', 'acc_head_of_accounts.head_acc_code', '=', 'acc_group_accounts.assign_head_acc')
    ->select('acc_group_accounts.assign_head_acc')
    ->where('acc_report_class.summarized_or_annexure_report','ANNEXURE')
    ->where('acc_gl_accounts.report_class','HUISA0001')
    ->where('acc_gl_accounts.status','Active')
    ->groupBy('acc_group_accounts.assign_head_acc')
    ->orderby('acc_group_accounts.assign_head_acc','asc')
    ->get();

    //head Acc
    $previousTotal=[];
                                                    foreach ($years as $year) {
                                                    $previousTotal[$year]=0;
                                                }

      
   foreach ($get_head_acc_data as $key => $headacc) : 
        $grand_group_total=[];
                                                $group_total=[];
                                                foreach ($years as $year) {
                                                    $difference[$year]=0;
                                                    // $group_total[$year]=0;
                                                    $grand_group_total[$year]=0;
                                                }
                                                
                                                // if ($key==1) {
                                                //     dd($group_total);
                                                //     # code...
                                                // }


        $get_head_title=DB::table('acc_head_of_accounts')->where('head_acc_code',$headacc->assign_head_acc)->first();
      
    
        foreach ($years as $year):
       endforeach; 
    $get_group_acc_data = DB::table('acc_gl_accounts')
    ->join('acc_group_accounts', 'acc_gl_accounts.group_acc_is_bs', '=', 'acc_group_accounts.group_acc_code')
    ->join('acc_report_class', 'acc_gl_accounts.report_class', '=', 'acc_report_class.define_class_code')
    ->join('acc_sub_gl_accounts', 'acc_gl_accounts.gl_acc_code', '=', 'acc_sub_gl_accounts.gl_acc')
    ->select('acc_group_accounts.group_acc','acc_group_accounts.group_acc_code')
    ->where('acc_report_class.summarized_or_annexure_report','ANNEXURE')
    ->where('acc_gl_accounts.report_class','HUISA0001')
    ->where('acc_gl_accounts.status','Active')
    ->where('acc_group_accounts.assign_head_acc',$headacc->assign_head_acc)
    ->groupBy('acc_group_accounts.group_acc','acc_group_accounts.group_acc_code')
    ->get();

 
   

        
            // Group Account 

             foreach ($get_group_acc_data as $item1): 
             
                foreach ($years as $year) {
                    $group_total[$year]=0;
                }
                

                 $get_gl_acc_data = DB::table('acc_gl_accounts')
    ->join('acc_group_accounts', 'acc_gl_accounts.group_acc_is_bs', '=', 'acc_group_accounts.group_acc_code')
    ->join('acc_report_class', 'acc_gl_accounts.report_class', '=', 'acc_report_class.define_class_code')
    ->join('acc_sub_gl_accounts', 'acc_gl_accounts.gl_acc_code', '=', 'acc_sub_gl_accounts.gl_acc')
    ->select('acc_gl_accounts.gl_acc_code')
    ->addSelect(DB::raw('MAX(acc_gl_accounts.gl_acc) as gl_acc'))
    ->where('acc_report_class.summarized_or_annexure_report','ANNEXURE')
    ->where('acc_gl_accounts.report_class','HUISA0001')
    ->where('acc_gl_accounts.status','Active')
    ->where('acc_group_accounts.group_acc_code', $item1->group_acc_code)
    ->groupBy('acc_gl_accounts.gl_acc_code')
    ->get();

 

    // <!-- Gl  -->
 
foreach ($get_gl_acc_data as $item2):
// $cms_old_ids = getValueForKey($item2->gl_acc_code, $old_ids);
$get_cms_old_ids = \App\Models\User::get_cms_old_ids_by_gl($item2->gl_acc_code);
if (!empty($get_cms_old_ids)) {
    $cms_old_ids = implode(',', $get_cms_old_ids);
} else {
    $cms_old_ids ="";
}
$get_gl_report_class = DB::table('acc_sub_gl_accounts')
->join('acc_gl_accounts', 'acc_sub_gl_accounts.gl_acc', '=', 'acc_gl_accounts.gl_acc_code')
->join('acc_head_of_acc_type', 'acc_sub_gl_accounts.head_acc_type', '=', 'acc_head_of_acc_type.head_of_acc_type_code')
->join('acc_head_of_accounts', 'acc_head_of_acc_type.head_of_acc', '=', 'acc_head_of_accounts.head_acc_code')
->select('acc_head_of_accounts.head_acc as main_acc_type','acc_head_of_acc_type.head_of_acc_type as main_account_title','acc_sub_gl_accounts.sub_gl_acc_code','acc_sub_gl_accounts.sub_gl_acc')
->where('acc_gl_accounts.gl_acc_code', $item2->gl_acc_code)
->first();

               
               foreach ($years as $key=>$year): 
  

  if (!empty($cms_old_ids)) {
    if ($get_gl_report_class->main_acc_type == 'RESERVE' || $get_gl_report_class->main_acc_type == 'LIABILITIES' || $get_gl_report_class->main_acc_type == 'REVENUE') {
        $total_show = DB::select("SELECT nvl(sum(cr),0)-nvl(sum(dr),0) as balance
        FROM transactions_drcr_ums
        WHERE detail_account_id IN ($cms_old_ids)
        AND (project_id='".$r_project_id."' or nvl('".$r_project_id."',0)=0)
        AND (faculty_id='".$r_faculty_id."' or nvl('".$r_faculty_id."',0)=0)
        AND (department_id='".$r_department_id."' or nvl('".$r_department_id."',0)=0)
        AND TRUNC(transaction_date) BETWEEN
        (SELECT month_range_from
        FROM acc_financialyear_month_range 
        WHERE financial_year_code = ?)
        AND
        (SELECT month_range_to
        FROM acc_financialyear_month_range 
        WHERE financial_year_code = ?)", [$year, $year]);
    }else {
        $total_show = DB::select("SELECT nvl(sum(dr),0)-nvl(sum(cr),0) as balance
        FROM transactions_drcr_ums
        WHERE detail_account_id IN ($cms_old_ids)
        AND (project_id='".$r_project_id."' or nvl('".$r_project_id."',0)=0)
        AND (faculty_id='".$r_faculty_id."' or nvl('".$r_faculty_id."',0)=0)
        AND (department_id='".$r_department_id."' or nvl('".$r_department_id."',0)=0)
        AND TRUNC(transaction_date) BETWEEN
        (SELECT month_range_from
        FROM acc_financialyear_month_range 
        WHERE financial_year_code = ?)
        AND
        (SELECT month_range_to
        FROM acc_financialyear_month_range 
        WHERE financial_year_code = ?)", [$year, $year]);
    }
        $total_amount=$total_show[0]->balance;
    // $total_amount=1;

} else {
    $total_amount=0;
}
//   echo number_format($total_amount);

  $group_total[$year]+=$total_amount;

  $data_check[]=$total_amount;
//   dd($group_total,$item1->group_acc,$cms_old_ids,$data_check);

  
 endforeach; 
               

endforeach; 
// <!--Gl Total -->


// <!--Group Total -->
  foreach ($years as $key=>$year): 
  
     $grand_group_total[$year]+=$group_total[$year];
    // echo number_format($group_total[$year]);
    // $group_total[$year]=0;
    
  endforeach;
// <!--Group Total -->

            // <!-- Group  -->
             endforeach; 


// <!--Head Total -->
 foreach ($years as $key=>$year):
    $currentTotal = $grand_group_total[$year]; // Store the current total in a variable
    $difference[$year] = $previousTotal[$year]-$currentTotal; // Calculate the difference
    $previousTotal[$year] = $currentTotal; 
    // echo number_format($grand_group_total[$year]);
 endforeach; 
// <!--Head Total -->

         endforeach; //head Acc 
                                                    @endphp
                                                {{-- REVENUE MINUS EXPENSE END  --}}

                                                @php
                                                $get_head_acc_data = DB::table('acc_gl_accounts')
                                                    ->join('acc_group_accounts', 'acc_gl_accounts.group_acc_is_bs', '=', 'acc_group_accounts.group_acc_code')
                                                    ->join('acc_report_class', 'acc_gl_accounts.report_class', '=', 'acc_report_class.define_class_code')
                                                    ->join('acc_sub_gl_accounts', 'acc_gl_accounts.gl_acc_code', '=', 'acc_sub_gl_accounts.gl_acc')
                                                    // ->join('acc_group_accounts', 'acc_head_of_accounts.head_acc_code', '=', 'acc_group_accounts.assign_head_acc')
                                                    ->select('acc_gl_accounts.head_acc_type')
                                                    ->where('acc_gl_accounts.report_class','HUBSA0001')
                                                    ->whereNotIn('acc_gl_accounts.head_acc_type',['301','302'])
                                                    ->where('acc_gl_accounts.status','Active')
                                                    ->groupBy('acc_gl_accounts.head_acc_type')
                                                    ->orderby('acc_gl_accounts.head_acc_type','desc')
                                                    // ->limit(2)
                                                    ->get();
                                                    // dd('aa');
                                                    $second_loop_Total=[];
                                                    foreach ($years as $key => $year) {
                                                    $second_loop_Total[$year]=0;
                                                }
                                                @endphp
    
                                                @forelse ($get_head_acc_data as $headacc)
                                                    @php
    
                                                $grand_group_total=[];
                                                $group_total=[];
                                                foreach ($years as $key => $year) {
                                                    // $difference[$year]=0;
                                                    
                                                    $grand_group_total[$year]=0;
                                                }
    
                                                    $get_group_acc_data = DB::table('acc_gl_accounts')
                                                    ->join('acc_group_accounts', 'acc_gl_accounts.group_acc_is_bs', '=', 'acc_group_accounts.group_acc_code')
                                                    ->join('acc_report_class', 'acc_gl_accounts.report_class', '=', 'acc_report_class.define_class_code')
                                                    ->join('acc_sub_gl_accounts', 'acc_gl_accounts.gl_acc_code', '=', 'acc_sub_gl_accounts.gl_acc')
                                                    ->select('acc_group_accounts.group_acc','acc_group_accounts.group_acc_code')
                                                    ->where('acc_gl_accounts.report_class','HUBSA0001')
                                                    ->where('acc_gl_accounts.status','Active')
                                                    ->where('acc_gl_accounts.head_acc_type',$headacc->head_acc_type)
                                                    ->groupBy('acc_group_accounts.group_acc','acc_group_accounts.group_acc_code')
                                                    ->get();
                                                    @endphp
    
                                                    <tr>
                                                        <td style="text-decoration: underline;font-size: 31px;font-weight: 600;" colspan="2">
                                                            @php
                                                                $get_head_acc_type_title=DB::table('acc_head_of_acc_type')->where('head_of_acc_type_code',$headacc->head_acc_type)->first();
                                                            @endphp
                                                            {{ $get_head_acc_type_title->head_of_acc_type }}
                                                        </td>
    
                                                        @foreach ($years as $year)
                                                        <td></td>
                                                        @endforeach
    
                                                    </tr>
                                                
                                           @forelse ($get_group_acc_data as $item1)
                                           <tr>
                                            <td></td>
                                            <td style="width: 432px;font-weight: 400;font-size: medium;">{{ $item1->group_acc }}</td>
                                            
                                            @php
                                            foreach ($years as $key => $year) {
                                                    $group_total[$year]=0;
                                                }
                                                $get_gl_acc_data = DB::table('acc_gl_accounts')
        ->join('acc_group_accounts', 'acc_gl_accounts.group_acc_is_bs', '=', 'acc_group_accounts.group_acc_code')
        ->join('acc_report_class', 'acc_gl_accounts.report_class', '=', 'acc_report_class.define_class_code')
        ->join('acc_sub_gl_accounts', 'acc_gl_accounts.gl_acc_code', '=', 'acc_sub_gl_accounts.gl_acc')
        ->select('acc_gl_accounts.gl_acc_code')
        ->addSelect(DB::raw('MAX(acc_gl_accounts.gl_acc) as gl_acc'))
        ->where('acc_gl_accounts.report_class','HUBSA0001')
        ->where('acc_gl_accounts.status','Active')
        ->where('acc_group_accounts.group_acc_code', $item1->group_acc_code)
        ->groupBy('acc_gl_accounts.gl_acc_code')
        ->get();
    
                                            @endphp
    
                                            @foreach ($get_gl_acc_data as $item2)
                                            
                                            @php
                                                $get_cms_old_ids = \App\Models\User::get_cms_old_ids_by_gl($item2->gl_acc_code);
                                                                            if (!empty($get_cms_old_ids)) {
                                                                                $cms_old_ids = implode(',', $get_cms_old_ids);
                                                                            } else {
                                                                                $cms_old_ids ="";
                                                                            }
                                        $get_gl_report_class = DB::table('acc_sub_gl_accounts')
                                        ->join('acc_gl_accounts', 'acc_sub_gl_accounts.gl_acc', '=', 'acc_gl_accounts.gl_acc_code')
                                        ->join('acc_head_of_acc_type', 'acc_sub_gl_accounts.head_acc_type', '=', 'acc_head_of_acc_type.head_of_acc_type_code')
                                        ->join('acc_head_of_accounts', 'acc_head_of_acc_type.head_of_acc', '=', 'acc_head_of_accounts.head_acc_code')
                                        ->select('acc_head_of_accounts.head_acc as main_acc_type','acc_head_of_acc_type.head_of_acc_type as main_account_title','acc_sub_gl_accounts.sub_gl_acc_code','acc_sub_gl_accounts.sub_gl_acc')
                                        ->where('acc_gl_accounts.gl_acc_code', $item2->gl_acc_code)
                                        ->first();
    
                                        @endphp
                                        
    
                                        @foreach ($years as $key=>$year)
    
                                        @php
                                            
                                        if (!empty($cms_old_ids)) {
                                            if ($cms_old_ids != "vendor") {
                                                    if ($get_gl_report_class->main_acc_type == 'RESERVE' || $get_gl_report_class->main_acc_type == 'LIABILITIES' || $get_gl_report_class->main_acc_type == 'REVENUE') {
                                                        $total_show = DB::select("SELECT nvl(sum(cr),0)-nvl(sum(dr),0) as balance
                                                        FROM transactions_drcr_ums
                                                        WHERE detail_account_id IN ($cms_old_ids)
                                                        AND (project_id in ('" . implode(',', $r_old_project_id) . "') or nvl('".implode(',', $r_old_project_id)."',0)=0)
                                                        AND (faculty_id in ('" . implode(',', $r_old_faculty_id) . "') or nvl('".implode(',', $r_old_faculty_id)."',0)=0)
                                                        AND (department_id in ('" . implode(',', $r_old_department_id) . "') or nvl('".implode(',', $r_old_department_id)."',0)=0)
                                                        AND TRUNC(transaction_date) BETWEEN
                                                            '1992-01-01'
                                                            AND
                                                                (SELECT month_range_to
                                                                FROM acc_financialyear_month_range 
                                                                WHERE financial_year_code = ?)", [$year]);
                                                    }else {
                                                        $total_show = DB::select("SELECT nvl(sum(dr),0)-nvl(sum(cr),0) as balance
                                                        FROM transactions_drcr_ums
                                                        WHERE detail_account_id IN ($cms_old_ids)
                                                        AND (project_id in ('" . implode(',', $r_old_project_id) . "') or nvl('".implode(',', $r_old_project_id)."',0)=0)
                                                        AND (faculty_id in ('" . implode(',', $r_old_faculty_id) . "') or nvl('".implode(',', $r_old_faculty_id)."',0)=0)
                                                        AND (department_id in ('" . implode(',', $r_old_department_id) . "') or nvl('".implode(',', $r_old_department_id)."',0)=0)
                                                        AND TRUNC(transaction_date) BETWEEN
                                                            '1992-01-01'
                                                            AND
                                                                (SELECT month_range_to
                                                                FROM acc_financialyear_month_range 
                                                                WHERE financial_year_code = ?)", [$year]);
                                                    }
                                                } else {
                                                    $total_show = DB::select("SELECT nvl(sum(cr),0)-nvl(sum(dr),0) as balance
                                                        FROM transactions_drcr_ums
                                                        WHERE detail_account_id IN (SELECT id FROM acc_vendor_profile)
                                                        AND (project_id in ('" . implode(',', $r_old_project_id) . "') or nvl('".implode(',', $r_old_project_id)."',0)=0)
                                                        AND (faculty_id in ('" . implode(',', $r_old_faculty_id) . "') or nvl('".implode(',', $r_old_faculty_id)."',0)=0)
                                                        AND (department_id in ('" . implode(',', $r_old_department_id) . "') or nvl('".implode(',', $r_old_department_id)."',0)=0)
                                                        AND TRUNC(transaction_date) BETWEEN
                                                            '1992-01-01'
                                                            AND
                                                                (SELECT month_range_to
                                                                FROM acc_financialyear_month_range 
                                                                WHERE financial_year_code = ?)", [$year]);
                                                        }
                                                                                            $total_amount=$total_show[0]->balance;
                                                                                    } else {
                                                                                        $total_amount=0;
                                                                                    }
    
                                                                                    $group_total[$year]+=$total_amount;

                                                                                    if ($item2->gl_acc_code=="10001") {
                                                                                        $group_total[$year]+=$previous_general_reserve[$year];
                                                                                    }
                                                                                    
    
    
                                        @endphp
                                                
                                        @endforeach {{-- Year Filter Loop  --}}
    
                                            @endforeach {{-- GL Account Loop  --}}
    
                                            @foreach ($years as $year)
                                            @php
                                                $grand_group_total[$year]+=$group_total[$year];
                                            @endphp
                                            <td style="font-weight: 400;font-size: medium;">{{ number_format($group_total[$year]) }}</td>
                                            @endforeach
                                        </tr>
                                           @empty
    
                                           @endforelse {{-- Group Loop  --}}
    
                                           <tr>
                                            <td style="font-weight: 500;font-size: large;">Total</td>
                                            <td></td>
                                            @foreach ($years as $year)
                                            @php
                                                        // $currentTotal = $grand_group_total[$month]; // Store the current total in a variable
                                                        // $difference[$month] = $currentTotal + $previousTotal[$month]; // Calculate the difference
                                                        $second_loop_Total[$year] += $grand_group_total[$year]; 
                                            @endphp
                                            <td style="font-weight: 500;font-size: large;">{{ number_format($grand_group_total[$year]) }}</td>
                                            @endforeach
                                           </tr>
                                           @empty
                                                    
                                                @endforelse {{-- Head Account --}}
    
                                                <tr>
                                                    <th colspan="2">Total Fund Balance,Reserves and Liabilities w/o Income Statement Balance</th>
                                                    @foreach ($years as $year)
                                                    <th style="font-size: large;">{{ number_format($second_loop_Total[$year]) }}</th>
                                                    @endforeach
                                                </tr>
                                                {{-- Second Loop  End--}}
                                                <tr>
                                                    <th colspan="2">Income and Expenditure Account (Excess / Loss)</th>
                                                    @foreach ($years as $year)
                                                    <th style="font-size: large;">{{ number_format($difference[$year]) }}</th>
                                                    @endforeach
                                                </tr>
                                                <tr>
                                                    <th colspan="2">Total Fund Balance,Reserves and Liabilities</th>
                                                    @foreach ($years as $year)
                                                    <th style="font-size: large;">{{ number_format($second_loop_Total[$year]+$difference[$year]) }}</th>
                                                    @endforeach
                                                </tr>
                                            
                                        </tbody>
                                        
                                        </table>
                                    {{-- Year Gl End  --}}
                                    @elseif($from_month != null && $to_month != null)

                                    @php
                                         $previous_general_reserve=[];
                                                foreach ($months as $key => $month) {
                                                    $previous_general_reserve[$month]=0;
                                                    $pre_general_reserve = DB::select("SELECT
                    ABS((SELECT NVL(SUM(dr), 0) - NVL(SUM(cr), 0) AS balance
                         FROM transactions_drcr_ums
                         WHERE TRUNC(transaction_date)<'" . date('Y-m', strtotime($month)).'-01' . "'
                           AND detail_account_id IN (SELECT detail_account_id
                           FROM coa_heads
                           WHERE main_account_type IN ('Revenue', 'Expense')))) AS op_cr,
                    TO_NUMBER(NULL) AS Dr,
                    TO_NUMBER(NULL) AS Cr
                FROM dual");

                                                    $previous_general_reserve[$month]=$pre_general_reserve[0]->op_cr;
                                                }
                                    @endphp
                                    {{-- Month Gl Start  --}}
                                    <div class="row mb-3">
                                        <div class="col-md-4 d-flex align-items-center">
                                            <p class="mb-0 fw-bold mr-3">PDF</p>
                                            <form action="{{ url('/acc/financial-reporting/balance-sheet/summarized-notes/report/pdf') }}" method="GET" target="_blank">
                                                <input type="hidden" name="pdf_report_from_year" value="{{ $from_year != null ? $from_year : '' }}">
                                                <input type="hidden" name="pdf_report_to_year" value="{{ $to_year != null ? $to_year : '' }}">
                                                <input type="hidden" name="pdf_report_from_month" value="{{ $from_month != null ? $from_month : '' }}">
                                                <input type="hidden" name="pdf_report_to_month" value="{{ $to_month != null ? $to_month : '' }}">
                                                <input type="hidden" name="pdf_report_from_date" value="{{ $from_date != null ? $from_date : '' }}">
                                                <input type="hidden" name="pdf_report_to_date" value="{{ $to_date != null ? $to_date : '' }}">
                                                <input type="hidden" name="pdf_report_project_id" value="{{ $r_project_id != null ? $r_project_id : '' }}">
                                                <input type="hidden" name="pdf_report_faculty_id" value="{{ $r_faculty_id != null ? $r_faculty_id : '' }}">
                                                <input type="hidden" name="pdf_report_institute_id" value="{{ $r_institute_id != null ? $r_institute_id : '' }}">
                                                <input type="hidden" name="pdf_report_department_id" value="{{ $r_department_id != null ? $r_department_id : '' }}">
                                                <button type="submit" class="btn btn-outline-dark ms-3 me-3">View In PDF</button>
                                            </form>
                                            <button class="btn btn-outline-dark ms-3 me-3 ml-2" id="btnExport">EXPORT REPORT</button>
                                        </div>
                                    </div>
                                    <table class="table table-striped" id="tableyear">
                                        <thead class="bg-blue text-white fw-normal">
                                            <th class="fw-normal" style="width: 78px;">Head Of Accounts</th>
                                            <th class="fw-normal" style="width: 78px;">Title of Group Accounts</th>
                                            @foreach ($months as $month)
                                            <th class="fw-normal">{{ date('F Y',strtotime($month)) }}</th>
                                            @endforeach
                                        </thead>
                                        <tbody>
                                            @php
                                            $get_head_acc_data = DB::table('acc_gl_accounts')
                                                ->join('acc_group_accounts', 'acc_gl_accounts.group_acc_is_bs', '=', 'acc_group_accounts.group_acc_code')
                                                ->join('acc_report_class', 'acc_gl_accounts.report_class', '=', 'acc_report_class.define_class_code')
                                                ->join('acc_sub_gl_accounts', 'acc_gl_accounts.gl_acc_code', '=', 'acc_sub_gl_accounts.gl_acc')
                                                // ->join('acc_group_accounts', 'acc_head_of_accounts.head_acc_code', '=', 'acc_group_accounts.assign_head_acc')
                                                ->select('acc_gl_accounts.head_acc_type')
                                                ->where('acc_gl_accounts.report_class','HUBSA0001')
                                                ->whereIn('acc_gl_accounts.head_acc_type',['301','302'])
                                                ->where('acc_gl_accounts.status','Active')
                                                ->groupBy('acc_gl_accounts.head_acc_type')
                                                ->orderby('acc_gl_accounts.head_acc_type','asc')
                                                ->limit(2)
                                                ->get();
                                                // dd('aa');
                                                $previousTotal=[];
                                                foreach ($months as $key => $month) {
                                                $previousTotal[$month]=0;
                                            }
                                            @endphp

                                            @forelse ($get_head_acc_data as $headacc)
                                                @php

                                            $grand_group_total=[];
                                            $group_total=[];
                                            foreach ($months as $key => $month) {
                                                $difference[$month]=0;
                                             
                                                $grand_group_total[$month]=0;
                                            }

                                                $get_group_acc_data = DB::table('acc_gl_accounts')
                                                ->join('acc_group_accounts', 'acc_gl_accounts.group_acc_is_bs', '=', 'acc_group_accounts.group_acc_code')
                                                ->join('acc_report_class', 'acc_gl_accounts.report_class', '=', 'acc_report_class.define_class_code')
                                                ->join('acc_sub_gl_accounts', 'acc_gl_accounts.gl_acc_code', '=', 'acc_sub_gl_accounts.gl_acc')
                                                ->select('acc_group_accounts.group_acc','acc_group_accounts.group_acc_code')
                                                ->where('acc_gl_accounts.report_class','HUBSA0001')
                                                ->where('acc_gl_accounts.status','Active')
                                                ->where('acc_gl_accounts.head_acc_type',$headacc->head_acc_type)
                                                ->groupBy('acc_group_accounts.group_acc','acc_group_accounts.group_acc_code')
                                                ->get();
                                                @endphp

                                                <tr>
                                                    <td style="text-decoration: underline;font-size: 31px;font-weight: 600;" colspan="2">
                                                        @php
                                                            $get_head_acc_type_title=DB::table('acc_head_of_acc_type')->where('head_of_acc_type_code',$headacc->head_acc_type)->first();
                                                        @endphp
                                                        {{ $get_head_acc_type_title->head_of_acc_type }}
                                                    </td>

                                                    @foreach ($months as $month)
                                                    <td></td>
                                                    @endforeach

                                                </tr>
                                            
                                       @forelse ($get_group_acc_data as $item1)
                                       <tr>
                                        <td></td>
                                        <td style="width: 432px;font-weight: 400;font-size: medium;">{{ $item1->group_acc }}</td>
                                        
                                        @php

                                        foreach ($months as $key => $month) {
                                                $group_total[$month]=0;
                                            }

                                            $get_gl_acc_data = DB::table('acc_gl_accounts')
    ->join('acc_group_accounts', 'acc_gl_accounts.group_acc_is_bs', '=', 'acc_group_accounts.group_acc_code')
    ->join('acc_report_class', 'acc_gl_accounts.report_class', '=', 'acc_report_class.define_class_code')
    ->join('acc_sub_gl_accounts', 'acc_gl_accounts.gl_acc_code', '=', 'acc_sub_gl_accounts.gl_acc')
    ->select('acc_gl_accounts.gl_acc_code')
    ->addSelect(DB::raw('MAX(acc_gl_accounts.gl_acc) as gl_acc'))
    ->where('acc_gl_accounts.report_class','HUBSA0001')
    ->where('acc_gl_accounts.status','Active')
    ->where('acc_group_accounts.group_acc_code', $item1->group_acc_code)
    ->groupBy('acc_gl_accounts.gl_acc_code')
    ->get();

                                        @endphp

                                        @foreach ($get_gl_acc_data as $item2)
                                        
                                        @php
                                            $get_cms_old_ids = \App\Models\User::get_cms_old_ids_by_gl($item2->gl_acc_code);
                                                                        if (!empty($get_cms_old_ids)) {
                                                                            $cms_old_ids = implode(',', $get_cms_old_ids);
                                                                        } else {
                                                                            $cms_old_ids ="";
                                                                        }
                                    $get_gl_report_class = DB::table('acc_sub_gl_accounts')
                                    ->join('acc_gl_accounts', 'acc_sub_gl_accounts.gl_acc', '=', 'acc_gl_accounts.gl_acc_code')
                                    ->join('acc_head_of_acc_type', 'acc_sub_gl_accounts.head_acc_type', '=', 'acc_head_of_acc_type.head_of_acc_type_code')
                                    ->join('acc_head_of_accounts', 'acc_head_of_acc_type.head_of_acc', '=', 'acc_head_of_accounts.head_acc_code')
                                    ->select('acc_head_of_accounts.head_acc as main_acc_type','acc_head_of_acc_type.head_of_acc_type as main_account_title','acc_sub_gl_accounts.sub_gl_acc_code','acc_sub_gl_accounts.sub_gl_acc')
                                    ->where('acc_gl_accounts.gl_acc_code', $item2->gl_acc_code)
                                    ->first();

                                    @endphp
                                    

                                    @foreach ($months as $key=>$month)

                                    @php
                                        
                                    if (!empty($cms_old_ids)) {
                                        if ($cms_old_ids != "vendor") {
                                                if ($get_gl_report_class->main_acc_type == 'RESERVE' || $get_gl_report_class->main_acc_type == 'LIABILITIES' || $get_gl_report_class->main_acc_type == 'REVENUE') {
                                                    $total_show = DB::select("SELECT nvl(sum(cr),0)-nvl(sum(dr),0) as balance
                                                    FROM transactions_drcr_ums
                                                    WHERE detail_account_id IN ($cms_old_ids)
                                                    AND (project_id in ('" . implode(',', $r_old_project_id) . "') or nvl('".implode(',', $r_old_project_id)."',0)=0)
                                                    AND (faculty_id in ('" . implode(',', $r_old_faculty_id) . "') or nvl('".implode(',', $r_old_faculty_id)."',0)=0)
                                                    AND (department_id in ('" . implode(',', $r_old_department_id) . "') or nvl('".implode(',', $r_old_department_id)."',0)=0)
                                                    AND TRUNC(transaction_date) BETWEEN '1992-01-01' and '" . $to_month . "'");
                                                }else {
                                                    $total_show = DB::select("SELECT nvl(sum(dr),0)-nvl(sum(cr),0) as balance
                                                    FROM transactions_drcr_ums
                                                    WHERE detail_account_id IN ($cms_old_ids)
                                                    AND (project_id in ('" . implode(',', $r_old_project_id) . "') or nvl('".implode(',', $r_old_project_id)."',0)=0)
                                                    AND (faculty_id in ('" . implode(',', $r_old_faculty_id) . "') or nvl('".implode(',', $r_old_faculty_id)."',0)=0)
                                                    AND (department_id in ('" . implode(',', $r_old_department_id) . "') or nvl('".implode(',', $r_old_department_id)."',0)=0)
                                                    AND TRUNC(transaction_date) BETWEEN '1992-01-01' and '" . $to_month . "'");
                                                }
                                            } else {
                                                $total_show = DB::select("SELECT nvl(sum(cr),0)-nvl(sum(dr),0) as balance
                                                    FROM transactions_drcr_ums
                                                    WHERE detail_account_id IN (SELECT id FROM acc_vendor_profile)
                                                    AND (project_id in ('" . implode(',', $r_old_project_id) . "') or nvl('".implode(',', $r_old_project_id)."',0)=0)
                                                    AND (faculty_id in ('" . implode(',', $r_old_faculty_id) . "') or nvl('".implode(',', $r_old_faculty_id)."',0)=0)
                                                    AND (department_id in ('" . implode(',', $r_old_department_id) . "') or nvl('".implode(',', $r_old_department_id)."',0)=0)
                                                    AND TRUNC(transaction_date) BETWEEN '1992-01-01' and '" . $to_month . "'");
                                                    }
                                                                                        $total_amount=$total_show[0]->balance;
                                                                                } else {
                                                                                    $total_amount=0;
                                                                                }

                                                                                $group_total[$month]+=$total_amount;
                                                                                


                                    @endphp
                                            
                                    @endforeach {{-- Year Filter Loop  --}}

                                        @endforeach {{-- GL Account Loop  --}}

                                        @foreach ($months as $month)
                                        @php
                                            $grand_group_total[$month]+=$group_total[$month];
                                        @endphp
                                        <td style="font-weight: 400;font-size: medium;">{{ number_format($group_total[$month]) }}</td>
                                        @endforeach
                                    </tr>
                                       @empty

                                       @endforelse {{-- Group Loop  --}}

                                       <tr>
                                        <td style="font-weight: 500;font-size: large;">Total</td>
                                        <td></td>
                                        @foreach ($months as $month)
                                        @php
                                                    $currentTotal = $grand_group_total[$month]; // Store the current total in a variable
                                                    $difference[$month] = $currentTotal + $previousTotal[$month]; // Calculate the difference
                                                    $previousTotal[$month] = $currentTotal; 
                                        @endphp
                                        <td style="font-weight: 500;font-size: large;">{{ number_format($grand_group_total[$month]) }}</td>
                                        @endforeach
                                       </tr>
                                       @empty
                                                
                                            @endforelse {{-- Head Account --}}

                                            <tr>
                                                <th colspan="2">Total Assets</th>
                                                @foreach ($months as $month)
                                                <th style="font-size: large;">{{ number_format($difference[$month]) }}</th>
                                                @endforeach
                                            </tr>

                                            <tr>
                                                <td style="font-size: 21px;font-weight: 600;" colspan="2">
                                                    TOTAL FUND BALANCE,RESERVES AND LIABILITIES
                                                </td>
                                            </tr>
                                            {{-- *******Second Loop Start****** --}}
 {{-- REVENUE MINUS EXPENSE START  --}}
 @php
                                                        
 $get_head_acc_data = DB::table('acc_gl_accounts')
    ->join('acc_group_accounts', 'acc_gl_accounts.group_acc_is_bs', '=', 'acc_group_accounts.group_acc_code')
    ->join('acc_report_class', 'acc_gl_accounts.report_class', '=', 'acc_report_class.define_class_code')
    ->join('acc_sub_gl_accounts', 'acc_gl_accounts.gl_acc_code', '=', 'acc_sub_gl_accounts.gl_acc')
    // ->join('acc_group_accounts', 'acc_head_of_accounts.head_acc_code', '=', 'acc_group_accounts.assign_head_acc')
    ->select('acc_group_accounts.assign_head_acc')
    ->where('acc_report_class.summarized_or_annexure_report','ANNEXURE')
    ->where('acc_gl_accounts.report_class','HUISA0001')
    ->where('acc_gl_accounts.status','Active')
    ->groupBy('acc_group_accounts.assign_head_acc')
    ->orderby('acc_group_accounts.assign_head_acc','asc')
    ->get();

    //head Acc
    $previousTotal=[];
                                                    foreach ($months as $month) {
                                                    $previousTotal[$month]=0;
                                                }

      
   foreach ($get_head_acc_data as $key => $headacc) : 
        $grand_group_total=[];
                                                $group_total=[];
                                                foreach ($months as $month) {
                                                    $difference[$month]=0;
                                                    // $group_total[$year]=0;
                                                    $grand_group_total[$month]=0;
                                                }
                                                
                                                // if ($key==1) {
                                                //     dd($group_total);
                                                //     # code...
                                                // }


        $get_head_title=DB::table('acc_head_of_accounts')->where('head_acc_code',$headacc->assign_head_acc)->first();
      
    
        foreach ($months as $month):
       endforeach; 
    $get_group_acc_data = DB::table('acc_gl_accounts')
    ->join('acc_group_accounts', 'acc_gl_accounts.group_acc_is_bs', '=', 'acc_group_accounts.group_acc_code')
    ->join('acc_report_class', 'acc_gl_accounts.report_class', '=', 'acc_report_class.define_class_code')
    ->join('acc_sub_gl_accounts', 'acc_gl_accounts.gl_acc_code', '=', 'acc_sub_gl_accounts.gl_acc')
    ->select('acc_group_accounts.group_acc','acc_group_accounts.group_acc_code')
    ->where('acc_report_class.summarized_or_annexure_report','ANNEXURE')
    ->where('acc_gl_accounts.report_class','HUISA0001')
    ->where('acc_gl_accounts.status','Active')
    ->where('acc_group_accounts.assign_head_acc',$headacc->assign_head_acc)
    ->groupBy('acc_group_accounts.group_acc','acc_group_accounts.group_acc_code')
    ->get();

 
   

        
            // Group Account 

             foreach ($get_group_acc_data as $item1): 
             
                foreach ($months as $month) {
                    $group_total[$month]=0;
                }
                

                 $get_gl_acc_data = DB::table('acc_gl_accounts')
    ->join('acc_group_accounts', 'acc_gl_accounts.group_acc_is_bs', '=', 'acc_group_accounts.group_acc_code')
    ->join('acc_report_class', 'acc_gl_accounts.report_class', '=', 'acc_report_class.define_class_code')
    ->join('acc_sub_gl_accounts', 'acc_gl_accounts.gl_acc_code', '=', 'acc_sub_gl_accounts.gl_acc')
    ->select('acc_gl_accounts.gl_acc_code')
    ->addSelect(DB::raw('MAX(acc_gl_accounts.gl_acc) as gl_acc'))
    ->where('acc_report_class.summarized_or_annexure_report','ANNEXURE')
    ->where('acc_gl_accounts.report_class','HUISA0001')
    ->where('acc_gl_accounts.status','Active')
    ->where('acc_group_accounts.group_acc_code', $item1->group_acc_code)
    ->groupBy('acc_gl_accounts.gl_acc_code')
    ->get();

 

    // <!-- Gl  -->
 
foreach ($get_gl_acc_data as $item2):
// $cms_old_ids = getValueForKey($item2->gl_acc_code, $old_ids);
$get_cms_old_ids = \App\Models\User::get_cms_old_ids_by_gl($item2->gl_acc_code);
if (!empty($get_cms_old_ids)) {
    $cms_old_ids = implode(',', $get_cms_old_ids);
} else {
    $cms_old_ids ="";
}
$get_gl_report_class = DB::table('acc_sub_gl_accounts')
->join('acc_gl_accounts', 'acc_sub_gl_accounts.gl_acc', '=', 'acc_gl_accounts.gl_acc_code')
->join('acc_head_of_acc_type', 'acc_sub_gl_accounts.head_acc_type', '=', 'acc_head_of_acc_type.head_of_acc_type_code')
->join('acc_head_of_accounts', 'acc_head_of_acc_type.head_of_acc', '=', 'acc_head_of_accounts.head_acc_code')
->select('acc_head_of_accounts.head_acc as main_acc_type','acc_head_of_acc_type.head_of_acc_type as main_account_title','acc_sub_gl_accounts.sub_gl_acc_code','acc_sub_gl_accounts.sub_gl_acc')
->where('acc_gl_accounts.gl_acc_code', $item2->gl_acc_code)
->first();

               
               foreach ($months as $key=>$month): 
  

  if (!empty($cms_old_ids)) {
    if ($get_gl_report_class->main_acc_type == 'RESERVE' || $get_gl_report_class->main_acc_type == 'LIABILITIES' || $get_gl_report_class->main_acc_type == 'REVENUE') {
        $total_show = DB::select("SELECT nvl(sum(cr),0)-nvl(sum(dr),0) as balance
        FROM transactions_drcr_ums
        WHERE detail_account_id IN ($cms_old_ids)
        AND (project_id='".$r_project_id."' or nvl('".$r_project_id."',0)=0)
        AND (faculty_id='".$r_faculty_id."' or nvl('".$r_faculty_id."',0)=0)
        AND (department_id='".$r_department_id."' or nvl('".$r_department_id."',0)=0)
        AND TRUNC(transaction_date) BETWEEN '" . $from_month . "' and '" . $to_month . "'");
    }else {
        $total_show = DB::select("SELECT nvl(sum(dr),0)-nvl(sum(cr),0) as balance
        FROM transactions_drcr_ums
        WHERE detail_account_id IN ($cms_old_ids)
        AND (project_id='".$r_project_id."' or nvl('".$r_project_id."',0)=0)
        AND (faculty_id='".$r_faculty_id."' or nvl('".$r_faculty_id."',0)=0)
        AND (department_id='".$r_department_id."' or nvl('".$r_department_id."',0)=0)
        AND TRUNC(transaction_date) BETWEEN '" . $from_month . "' and '" . $to_month . "'");
    }
        $total_amount=$total_show[0]->balance;
    // $total_amount=1;

} else {
    $total_amount=0;
}
//   echo number_format($total_amount);

  $group_total[$month]+=$total_amount;

  $data_check[]=$total_amount;
//   dd($group_total,$item1->group_acc,$cms_old_ids,$data_check);

  
 endforeach; 
               

endforeach; 
// <!--Gl Total -->


// <!--Group Total -->
  foreach ($months as $key=>$month): 
  
     $grand_group_total[$month]+=$group_total[$month];
    // echo number_format($group_total[$year]);
    // $group_total[$year]=0;
    
  endforeach;
// <!--Group Total -->

            // <!-- Group  -->
             endforeach; 


// <!--Head Total -->
 foreach ($months as $key=>$month):
    $currentTotal = $grand_group_total[$month]; // Store the current total in a variable
    $difference[$month] = $previousTotal[$month]-$currentTotal; // Calculate the difference
    $previousTotal[$month] = $currentTotal; 
    // echo number_format($grand_group_total[$year]);
 endforeach; 
// <!--Head Total -->

         endforeach; //head Acc 
                                                    @endphp
                                                {{-- REVENUE MINUS EXPENSE END  --}}


                                            @php
                                            $get_head_acc_data = DB::table('acc_gl_accounts')
                                                ->join('acc_group_accounts', 'acc_gl_accounts.group_acc_is_bs', '=', 'acc_group_accounts.group_acc_code')
                                                ->join('acc_report_class', 'acc_gl_accounts.report_class', '=', 'acc_report_class.define_class_code')
                                                ->join('acc_sub_gl_accounts', 'acc_gl_accounts.gl_acc_code', '=', 'acc_sub_gl_accounts.gl_acc')
                                                // ->join('acc_group_accounts', 'acc_head_of_accounts.head_acc_code', '=', 'acc_group_accounts.assign_head_acc')
                                                ->select('acc_gl_accounts.head_acc_type')
                                                ->where('acc_gl_accounts.report_class','HUBSA0001')
                                                ->whereNotIn('acc_gl_accounts.head_acc_type',['301','302'])
                                                ->where('acc_gl_accounts.status','Active')
                                                ->groupBy('acc_gl_accounts.head_acc_type')
                                                ->orderby('acc_gl_accounts.head_acc_type','desc')
                                                // ->limit(2)
                                                ->get();
                                                // dd('aa');
                                                $second_loop_Total=[];
                                                foreach ($months as $key => $month) {
                                                $second_loop_Total[$month]=0;
                                            }
                                            @endphp

                                            @forelse ($get_head_acc_data as $headacc)
                                                @php

                                            $grand_group_total=[];
                                            $group_total=[];
                                            foreach ($months as $key => $month) {
                                                // $difference[$month]=0;
                                               
                                                $grand_group_total[$month]=0;
                                            }

                                                $get_group_acc_data = DB::table('acc_gl_accounts')
                                                ->join('acc_group_accounts', 'acc_gl_accounts.group_acc_is_bs', '=', 'acc_group_accounts.group_acc_code')
                                                ->join('acc_report_class', 'acc_gl_accounts.report_class', '=', 'acc_report_class.define_class_code')
                                                ->join('acc_sub_gl_accounts', 'acc_gl_accounts.gl_acc_code', '=', 'acc_sub_gl_accounts.gl_acc')
                                                ->select('acc_group_accounts.group_acc','acc_group_accounts.group_acc_code')
                                                ->where('acc_gl_accounts.report_class','HUBSA0001')
                                                ->where('acc_gl_accounts.status','Active')
                                                ->where('acc_gl_accounts.head_acc_type',$headacc->head_acc_type)
                                                ->groupBy('acc_group_accounts.group_acc','acc_group_accounts.group_acc_code')
                                                ->get();
                                                @endphp

                                                <tr>
                                                    <td style="text-decoration: underline;font-size: 31px;font-weight: 600;" colspan="2">
                                                        @php
                                                            $get_head_acc_type_title=DB::table('acc_head_of_acc_type')->where('head_of_acc_type_code',$headacc->head_acc_type)->first();
                                                        @endphp
                                                        {{ $get_head_acc_type_title->head_of_acc_type }}
                                                    </td>

                                                    @foreach ($months as $month)
                                                    <td></td>
                                                    @endforeach

                                                </tr>
                                            
                                       @forelse ($get_group_acc_data as $item1)
                                       <tr>
                                        <td></td>
                                        <td style="width: 432px;font-weight: 400;font-size: medium;">{{ $item1->group_acc }}</td>
                                        
                                        @php
                                         foreach ($months as $key => $month) {
                                                $group_total[$month]=0;
                                            }
                                            $get_gl_acc_data = DB::table('acc_gl_accounts')
    ->join('acc_group_accounts', 'acc_gl_accounts.group_acc_is_bs', '=', 'acc_group_accounts.group_acc_code')
    ->join('acc_report_class', 'acc_gl_accounts.report_class', '=', 'acc_report_class.define_class_code')
    ->join('acc_sub_gl_accounts', 'acc_gl_accounts.gl_acc_code', '=', 'acc_sub_gl_accounts.gl_acc')
    ->select('acc_gl_accounts.gl_acc_code')
    ->addSelect(DB::raw('MAX(acc_gl_accounts.gl_acc) as gl_acc'))
    ->where('acc_gl_accounts.report_class','HUBSA0001')
    ->where('acc_gl_accounts.status','Active')
    ->where('acc_group_accounts.group_acc_code', $item1->group_acc_code)
    ->groupBy('acc_gl_accounts.gl_acc_code')
    ->get();

                                        @endphp

                                        @foreach ($get_gl_acc_data as $item2)
                                        
                                        @php
                                            $get_cms_old_ids = \App\Models\User::get_cms_old_ids_by_gl($item2->gl_acc_code);
                                                                        if (!empty($get_cms_old_ids)) {
                                                                            $cms_old_ids = implode(',', $get_cms_old_ids);
                                                                        } else {
                                                                            $cms_old_ids ="";
                                                                        }
                                    $get_gl_report_class = DB::table('acc_sub_gl_accounts')
                                    ->join('acc_gl_accounts', 'acc_sub_gl_accounts.gl_acc', '=', 'acc_gl_accounts.gl_acc_code')
                                    ->join('acc_head_of_acc_type', 'acc_sub_gl_accounts.head_acc_type', '=', 'acc_head_of_acc_type.head_of_acc_type_code')
                                    ->join('acc_head_of_accounts', 'acc_head_of_acc_type.head_of_acc', '=', 'acc_head_of_accounts.head_acc_code')
                                    ->select('acc_head_of_accounts.head_acc as main_acc_type','acc_head_of_acc_type.head_of_acc_type as main_account_title','acc_sub_gl_accounts.sub_gl_acc_code','acc_sub_gl_accounts.sub_gl_acc')
                                    ->where('acc_gl_accounts.gl_acc_code', $item2->gl_acc_code)
                                    ->first();

                                    @endphp
                                    

                                    @foreach ($months as $key=>$month)

                                    @php
                                        
                                    if (!empty($cms_old_ids)) {
                                        if ($cms_old_ids != "vendor") {
                                                if ($get_gl_report_class->main_acc_type == 'RESERVE' || $get_gl_report_class->main_acc_type == 'LIABILITIES' || $get_gl_report_class->main_acc_type == 'REVENUE') {
                                                    $total_show = DB::select("SELECT nvl(sum(cr),0)-nvl(sum(dr),0) as balance
                                                    FROM transactions_drcr_ums
                                                    WHERE detail_account_id IN ($cms_old_ids)
                                                    AND (project_id in ('" . implode(',', $r_old_project_id) . "') or nvl('".implode(',', $r_old_project_id)."',0)=0)
                                                    AND (faculty_id in ('" . implode(',', $r_old_faculty_id) . "') or nvl('".implode(',', $r_old_faculty_id)."',0)=0)
                                                    AND (department_id in ('" . implode(',', $r_old_department_id) . "') or nvl('".implode(',', $r_old_department_id)."',0)=0)
                                                    AND TRUNC(transaction_date) BETWEEN '1992-01-01' and '" . $to_month . "'");
                                                }else {
                                                    $total_show = DB::select("SELECT nvl(sum(dr),0)-nvl(sum(cr),0) as balance
                                                    FROM transactions_drcr_ums
                                                    WHERE detail_account_id IN ($cms_old_ids)
                                                    AND (project_id in ('" . implode(',', $r_old_project_id) . "') or nvl('".implode(',', $r_old_project_id)."',0)=0)
                                                    AND (faculty_id in ('" . implode(',', $r_old_faculty_id) . "') or nvl('".implode(',', $r_old_faculty_id)."',0)=0)
                                                    AND (department_id in ('" . implode(',', $r_old_department_id) . "') or nvl('".implode(',', $r_old_department_id)."',0)=0)
                                                    AND TRUNC(transaction_date) BETWEEN '1992-01-01' and '" . $to_month . "'");
                                                }
                                            } else {
                                                $total_show = DB::select("SELECT nvl(sum(cr),0)-nvl(sum(dr),0) as balance
                                                    FROM transactions_drcr_ums
                                                    WHERE detail_account_id IN (SELECT id FROM acc_vendor_profile)
                                                    AND (project_id in ('" . implode(',', $r_old_project_id) . "') or nvl('".implode(',', $r_old_project_id)."',0)=0)
                                                    AND (faculty_id in ('" . implode(',', $r_old_faculty_id) . "') or nvl('".implode(',', $r_old_faculty_id)."',0)=0)
                                                    AND (department_id in ('" . implode(',', $r_old_department_id) . "') or nvl('".implode(',', $r_old_department_id)."',0)=0)
                                                    AND TRUNC(transaction_date) BETWEEN '1992-01-01' and '" . $to_month . "'");
                                                    }
                                                                                        $total_amount=$total_show[0]->balance;
                                                                                } else {
                                                                                    $total_amount=0;
                                                                                }

                                                                                $group_total[$month]+=$total_amount;

                                                                                if ($item2->gl_acc_code=="10001") {
                                                                                $group_total[$month]+=$previous_general_reserve[$month];
                                                                                }
                                                                                


                                    @endphp
                                            
                                    @endforeach {{-- Year Filter Loop  --}}

                                        @endforeach {{-- GL Account Loop  --}}

                                        @foreach ($months as $month)
                                        @php
                                            $grand_group_total[$month]+=$group_total[$month];
                                        @endphp
                                        <td style="font-weight: 400;font-size: medium;">{{ number_format($group_total[$month]) }}</td>
                                        @endforeach
                                    </tr>
                                       @empty

                                       @endforelse {{-- Group Loop  --}}

                                       <tr>
                                        <td style="font-weight: 500;font-size: large;">Total</td>
                                        <td></td>
                                        @foreach ($months as $month)
                                        @php
                                                    // $currentTotal = $grand_group_total[$month]; // Store the current total in a variable
                                                    // $difference[$month] = $currentTotal + $previousTotal[$month]; // Calculate the difference
                                                    $second_loop_Total[$month] += $grand_group_total[$month]; 
                                        @endphp
                                        <td style="font-weight: 500;font-size: large;">{{ number_format($grand_group_total[$month]) }}</td>
                                        @endforeach
                                       </tr>
                                       @empty
                                                
                                            @endforelse {{-- Head Account --}}

                                            <tr>
                                                <th colspan="2">Total Fund Balance,Reserves and Liabilities w/o Income Statement Balance</th>
                                                @foreach ($months as $month)
                                                <th style="font-size: large;">{{ number_format($second_loop_Total[$month]) }}</th>
                                                @endforeach
                                            </tr>
                                            {{-- Second Loop  End--}}
                                            <tr>
                                                <th colspan="2">Income and Expenditure Account (Excess / Loss)</th>
                                                @foreach ($months as $month)
                                                <th style="font-size: large;">{{ number_format($difference[$month]) }}</th>
                                                @endforeach
                                            </tr>
                                            <tr>
                                                <th colspan="2">Total Fund Balance,Reserves and Liabilities</th>
                                                @foreach ($months as $month)
                                                <th style="font-size: large;">{{ number_format($second_loop_Total[$month]+$difference[$month]) }}</th>
                                                @endforeach
                                            </tr>
                                        
                                    </tbody>

                                       {{-- <tfoot> --}}
                                        
                                        {{-- </tfoot> --}}
                                    
                                    </table>

                                    {{-- Month Gl End  --}}
                                    @elseif($from_date != null && $to_date != null)
                                    @php
                                         $previous_general_reserve=0;
                                                    $pre_general_reserve = DB::select("SELECT
                    ABS((SELECT NVL(SUM(dr), 0) - NVL(SUM(cr), 0) AS balance
                         FROM transactions_drcr_ums
                         WHERE TRUNC(transaction_date)<'" . date('Y-m-d', strtotime($from_date)) . "'
                           AND detail_account_id IN (SELECT detail_account_id
                           FROM coa_heads
                           WHERE main_account_type IN ('Revenue', 'Expense')))) AS op_cr,
                    TO_NUMBER(NULL) AS Dr,
                    TO_NUMBER(NULL) AS Cr
                FROM dual");

                // dd($pre_general_reserve);
                                                    $previous_general_reserve=$pre_general_reserve[0]->op_cr;
                                    @endphp
                                    {{-- Month Gl Start  --}}
                                    <div class="row mb-3">
                                        <div class="col-md-4 d-flex align-items-center">
                                            <p class="mb-0 fw-bold mr-3">PDF</p>
                                            <form action="{{ url('/acc/financial-reporting/balance-sheet/summarized-notes/report/pdf') }}" method="GET" target="_blank">
                                                <input type="hidden" name="pdf_report_from_year" value="{{ $from_year != null ? $from_year : '' }}">
                                                <input type="hidden" name="pdf_report_to_year" value="{{ $to_year != null ? $to_year : '' }}">
                                                <input type="hidden" name="pdf_report_from_month" value="{{ $from_month != null ? $from_month : '' }}">
                                                <input type="hidden" name="pdf_report_to_month" value="{{ $to_month != null ? $to_month : '' }}">
                                                <input type="hidden" name="pdf_report_from_date" value="{{ $from_date != null ? $from_date : '' }}">
                                                <input type="hidden" name="pdf_report_to_date" value="{{ $to_date != null ? $to_date : '' }}">
                                                <input type="hidden" name="pdf_report_project_id" value="{{ $r_project_id != null ? $r_project_id : '' }}">
                                                <input type="hidden" name="pdf_report_faculty_id" value="{{ $r_faculty_id != null ? $r_faculty_id : '' }}">
                                                <input type="hidden" name="pdf_report_institute_id" value="{{ $r_institute_id != null ? $r_institute_id : '' }}">
                                                <input type="hidden" name="pdf_report_department_id" value="{{ $r_department_id != null ? $r_department_id : '' }}">
                                                <button type="submit" class="btn btn-outline-dark ms-3 me-3">View In PDF</button>
                                            </form>
                                            <button class="btn btn-outline-dark ms-3 me-3 ml-2" id="btnExport">EXPORT REPORT</button>
                                        </div>
                                    </div>
                                    <table class="table table-striped" id="tableyear">
                                        <thead class="bg-blue text-white fw-normal">
                                            <th class="fw-normal" style="width: 78px;">Head Of Accounts</th>
                                            <th class="fw-normal" style="width: 78px;">Title of Group Accounts</th>
                                            <th class="fw-normal">{{ date('d-F-Y',strtotime($from_date)) }} To {{ date('d-F-Y',strtotime($to_date)) }}</th>
                                        </thead>
                                        <tbody>
                                            @php
                                            $get_head_acc_data = DB::table('acc_gl_accounts')
                                                ->join('acc_group_accounts', 'acc_gl_accounts.group_acc_is_bs', '=', 'acc_group_accounts.group_acc_code')
                                                ->join('acc_report_class', 'acc_gl_accounts.report_class', '=', 'acc_report_class.define_class_code')
                                                ->join('acc_sub_gl_accounts', 'acc_gl_accounts.gl_acc_code', '=', 'acc_sub_gl_accounts.gl_acc')
                                                // ->join('acc_group_accounts', 'acc_head_of_accounts.head_acc_code', '=', 'acc_group_accounts.assign_head_acc')
                                                ->select('acc_gl_accounts.head_acc_type')
                                                ->where('acc_gl_accounts.report_class','HUBSA0001')
                                                ->whereIn('acc_gl_accounts.head_acc_type',['301','302'])
                                                ->where('acc_gl_accounts.status','Active')
                                                ->groupBy('acc_gl_accounts.head_acc_type')
                                                ->orderby('acc_gl_accounts.head_acc_type','asc')
                                                ->limit(2)
                                                ->get();
                                                // dd('aa');
                                                $previousTotal=0;
                                            @endphp

                                            @forelse ($get_head_acc_data as $headacc)
                                                @php

                                            $grand_group_total=[];
                                            $group_total=[];
                                                $difference=0;
                                                $grand_group_total=0;

                                                $get_group_acc_data = DB::table('acc_gl_accounts')
                                                ->join('acc_group_accounts', 'acc_gl_accounts.group_acc_is_bs', '=', 'acc_group_accounts.group_acc_code')
                                                ->join('acc_report_class', 'acc_gl_accounts.report_class', '=', 'acc_report_class.define_class_code')
                                                ->join('acc_sub_gl_accounts', 'acc_gl_accounts.gl_acc_code', '=', 'acc_sub_gl_accounts.gl_acc')
                                                ->select('acc_group_accounts.group_acc','acc_group_accounts.group_acc_code')
                                                ->where('acc_gl_accounts.report_class','HUBSA0001')
                                                ->where('acc_gl_accounts.status','Active')
                                                ->where('acc_gl_accounts.head_acc_type',$headacc->head_acc_type)
                                                ->groupBy('acc_group_accounts.group_acc','acc_group_accounts.group_acc_code')
                                                ->get();
                                                @endphp

                                                <tr>
                                                    <td style="text-decoration: underline;font-size: 31px;font-weight: 600;" colspan="2">
                                                        @php
                                                            $get_head_acc_type_title=DB::table('acc_head_of_acc_type')->where('head_of_acc_type_code',$headacc->head_acc_type)->first();
                                                        @endphp
                                                        {{ $get_head_acc_type_title->head_of_acc_type }}
                                                    </td>

                                                    <td></td>

                                                </tr>
                                            
                                       @forelse ($get_group_acc_data as $item1)
                                       <tr>
                                        <td></td>
                                        <td style="width: 432px;font-weight: 400;font-size: medium;">{{ $item1->group_acc }}</td>
                                        
                                        @php
                                                $group_total=0;

                                            $get_gl_acc_data = DB::table('acc_gl_accounts')
    ->join('acc_group_accounts', 'acc_gl_accounts.group_acc_is_bs', '=', 'acc_group_accounts.group_acc_code')
    ->join('acc_report_class', 'acc_gl_accounts.report_class', '=', 'acc_report_class.define_class_code')
    ->join('acc_sub_gl_accounts', 'acc_gl_accounts.gl_acc_code', '=', 'acc_sub_gl_accounts.gl_acc')
    ->select('acc_gl_accounts.gl_acc_code')
    ->addSelect(DB::raw('MAX(acc_gl_accounts.gl_acc) as gl_acc'))
    ->where('acc_gl_accounts.report_class','HUBSA0001')
    ->where('acc_gl_accounts.status','Active')
    ->where('acc_group_accounts.group_acc_code', $item1->group_acc_code)
    ->groupBy('acc_gl_accounts.gl_acc_code')
    ->get();

                                        @endphp

                                        @foreach ($get_gl_acc_data as $item2)
                                        
                                        @php
                                            $get_cms_old_ids = \App\Models\User::get_cms_old_ids_by_gl($item2->gl_acc_code);
                                                                        if (!empty($get_cms_old_ids)) {
                                                                            $cms_old_ids = implode(',', $get_cms_old_ids);
                                                                        } else {
                                                                            $cms_old_ids ="";
                                                                        }
                                    $get_gl_report_class = DB::table('acc_sub_gl_accounts')
                                    ->join('acc_gl_accounts', 'acc_sub_gl_accounts.gl_acc', '=', 'acc_gl_accounts.gl_acc_code')
                                    ->join('acc_head_of_acc_type', 'acc_sub_gl_accounts.head_acc_type', '=', 'acc_head_of_acc_type.head_of_acc_type_code')
                                    ->join('acc_head_of_accounts', 'acc_head_of_acc_type.head_of_acc', '=', 'acc_head_of_accounts.head_acc_code')
                                    ->select('acc_head_of_accounts.head_acc as main_acc_type','acc_head_of_acc_type.head_of_acc_type as main_account_title','acc_sub_gl_accounts.sub_gl_acc_code','acc_sub_gl_accounts.sub_gl_acc')
                                    ->where('acc_gl_accounts.gl_acc_code', $item2->gl_acc_code)
                                    ->first();

                                    @endphp
                                    


                                    @php
                                        
                                    if (!empty($cms_old_ids)) {
                                        if ($cms_old_ids != "vendor") {
                                                if ($get_gl_report_class->main_acc_type == 'RESERVE' || $get_gl_report_class->main_acc_type == 'LIABILITIES' || $get_gl_report_class->main_acc_type == 'REVENUE') {
                                                    $total_show = DB::select("SELECT nvl(sum(cr),0)-nvl(sum(dr),0) as balance
                                                    FROM transactions_drcr_ums
                                                    WHERE detail_account_id IN ($cms_old_ids)
                                                    AND (project_id in ('" . implode(',', $r_old_project_id) . "') or nvl('".implode(',', $r_old_project_id)."',0)=0)
                                                    AND (faculty_id in ('" . implode(',', $r_old_faculty_id) . "') or nvl('".implode(',', $r_old_faculty_id)."',0)=0)
                                                    AND (department_id in ('" . implode(',', $r_old_department_id) . "') or nvl('".implode(',', $r_old_department_id)."',0)=0)
                                                    AND TRUNC(transaction_date) BETWEEN '1992-01-01' and '" . $to_date . "'");
                                                }else {
                                                    $total_show = DB::select("SELECT nvl(sum(dr),0)-nvl(sum(cr),0) as balance
                                                    FROM transactions_drcr_ums
                                                    WHERE detail_account_id IN ($cms_old_ids)
                                                    AND (project_id in ('" . implode(',', $r_old_project_id) . "') or nvl('".implode(',', $r_old_project_id)."',0)=0)
                                                    AND (faculty_id in ('" . implode(',', $r_old_faculty_id) . "') or nvl('".implode(',', $r_old_faculty_id)."',0)=0)
                                                    AND (department_id in ('" . implode(',', $r_old_department_id) . "') or nvl('".implode(',', $r_old_department_id)."',0)=0)
                                                    AND TRUNC(transaction_date) BETWEEN '1992-01-01' and '" . $to_date . "'");
                                                }
                                            } else {
                                                $total_show = DB::select("SELECT nvl(sum(cr),0)-nvl(sum(dr),0) as balance
                                                    FROM transactions_drcr_ums
                                                    WHERE detail_account_id IN (SELECT id FROM acc_vendor_profile)
                                                    AND (project_id in ('" . implode(',', $r_old_project_id) . "') or nvl('".implode(',', $r_old_project_id)."',0)=0)
                                                    AND (faculty_id in ('" . implode(',', $r_old_faculty_id) . "') or nvl('".implode(',', $r_old_faculty_id)."',0)=0)
                                                    AND (department_id in ('" . implode(',', $r_old_department_id) . "') or nvl('".implode(',', $r_old_department_id)."',0)=0)
                                                    AND TRUNC(transaction_date) BETWEEN '1992-01-01' and '" . $to_date . "'");
                                                    }
                                                                                        $total_amount=$total_show[0]->balance;
                                                                                } else {
                                                                                    $total_amount=0;
                                                                                }

                                                                                $group_total+=$total_amount;
                                                                                


                                    @endphp
                                            

                                        @endforeach {{-- GL Account Loop  --}}

                                        @php
                                            $grand_group_total+=$group_total;
                                        @endphp
                                        <td style="font-weight: 400;font-size: medium;">{{ number_format($group_total) }}</td>
                                    </tr>
                                       @empty

                                       @endforelse {{-- Group Loop  --}}

                                       <tr>
                                        <td style="font-weight: 500;font-size: large;">Total</td>
                                        <td></td>
                                        @php
                                                    $currentTotal = $grand_group_total; // Store the current total in a variable
                                                    $difference = $currentTotal + $previousTotal; // Calculate the difference
                                                    $previousTotal = $currentTotal; 
                                        @endphp
                                        <td style="font-weight: 500;font-size: large;">{{ number_format($grand_group_total) }}</td>
                                       </tr>
                                       @empty
                                                
                                            @endforelse {{-- Head Account --}}

                                            <tr>
                                                <th colspan="2">Total Assets</th>
                                                <th style="font-size: large;">{{ number_format($difference) }}</th>
                                            </tr>

                                            <tr>
                                                <td style="font-size: 21px;font-weight: 600;" colspan="2">
                                                    TOTAL FUND BALANCE,RESERVES AND LIABILITIES
                                                </td>
                                            </tr>
                                            {{-- *******Second Loop Start****** --}}


                                            {{-- REVENUE MINUS EXPENSE START  --}}
 @php
                                                        
 $get_head_acc_data = DB::table('acc_gl_accounts')
    ->join('acc_group_accounts', 'acc_gl_accounts.group_acc_is_bs', '=', 'acc_group_accounts.group_acc_code')
    ->join('acc_report_class', 'acc_gl_accounts.report_class', '=', 'acc_report_class.define_class_code')
    ->join('acc_sub_gl_accounts', 'acc_gl_accounts.gl_acc_code', '=', 'acc_sub_gl_accounts.gl_acc')
    // ->join('acc_group_accounts', 'acc_head_of_accounts.head_acc_code', '=', 'acc_group_accounts.assign_head_acc')
    ->select('acc_group_accounts.assign_head_acc')
    ->where('acc_report_class.summarized_or_annexure_report','ANNEXURE')
    ->where('acc_gl_accounts.report_class','HUISA0001')
    ->where('acc_gl_accounts.status','Active')
    ->groupBy('acc_group_accounts.assign_head_acc')
    ->orderby('acc_group_accounts.assign_head_acc','asc')
    ->get();

    //head Acc
    $previousTotal=[];
                                                    $previousTotal=0;

      
   foreach ($get_head_acc_data as $key => $headacc) : 
        $grand_group_total=[];
                                                $group_total=[];
                                                    $difference=0;
                                                    // $group_total[$year]=0;
                                                    $grand_group_total=0;
                                                
                                                // if ($key==1) {
                                                //     dd($group_total);
                                                //     # code...
                                                // }


        $get_head_title=DB::table('acc_head_of_accounts')->where('head_acc_code',$headacc->assign_head_acc)->first();
      
    
        
    $get_group_acc_data = DB::table('acc_gl_accounts')
    ->join('acc_group_accounts', 'acc_gl_accounts.group_acc_is_bs', '=', 'acc_group_accounts.group_acc_code')
    ->join('acc_report_class', 'acc_gl_accounts.report_class', '=', 'acc_report_class.define_class_code')
    ->join('acc_sub_gl_accounts', 'acc_gl_accounts.gl_acc_code', '=', 'acc_sub_gl_accounts.gl_acc')
    ->select('acc_group_accounts.group_acc','acc_group_accounts.group_acc_code')
    ->where('acc_report_class.summarized_or_annexure_report','ANNEXURE')
    ->where('acc_gl_accounts.report_class','HUISA0001')
    ->where('acc_gl_accounts.status','Active')
    ->where('acc_group_accounts.assign_head_acc',$headacc->assign_head_acc)
    ->groupBy('acc_group_accounts.group_acc','acc_group_accounts.group_acc_code')
    ->get();

 
   

        
            // Group Account 

             foreach ($get_group_acc_data as $item1): 
             
                    $group_total=0;
                

                 $get_gl_acc_data = DB::table('acc_gl_accounts')
    ->join('acc_group_accounts', 'acc_gl_accounts.group_acc_is_bs', '=', 'acc_group_accounts.group_acc_code')
    ->join('acc_report_class', 'acc_gl_accounts.report_class', '=', 'acc_report_class.define_class_code')
    ->join('acc_sub_gl_accounts', 'acc_gl_accounts.gl_acc_code', '=', 'acc_sub_gl_accounts.gl_acc')
    ->select('acc_gl_accounts.gl_acc_code')
    ->addSelect(DB::raw('MAX(acc_gl_accounts.gl_acc) as gl_acc'))
    ->where('acc_report_class.summarized_or_annexure_report','ANNEXURE')
    ->where('acc_gl_accounts.report_class','HUISA0001')
    ->where('acc_gl_accounts.status','Active')
    ->where('acc_group_accounts.group_acc_code', $item1->group_acc_code)
    ->groupBy('acc_gl_accounts.gl_acc_code')
    ->get();

 

    // <!-- Gl  -->
 
foreach ($get_gl_acc_data as $item2):
// $cms_old_ids = getValueForKey($item2->gl_acc_code, $old_ids);
$get_cms_old_ids = \App\Models\User::get_cms_old_ids_by_gl($item2->gl_acc_code);
if (!empty($get_cms_old_ids)) {
    $cms_old_ids = implode(',', $get_cms_old_ids);
} else {
    $cms_old_ids ="";
}
$get_gl_report_class = DB::table('acc_sub_gl_accounts')
->join('acc_gl_accounts', 'acc_sub_gl_accounts.gl_acc', '=', 'acc_gl_accounts.gl_acc_code')
->join('acc_head_of_acc_type', 'acc_sub_gl_accounts.head_acc_type', '=', 'acc_head_of_acc_type.head_of_acc_type_code')
->join('acc_head_of_accounts', 'acc_head_of_acc_type.head_of_acc', '=', 'acc_head_of_accounts.head_acc_code')
->select('acc_head_of_accounts.head_acc as main_acc_type','acc_head_of_acc_type.head_of_acc_type as main_account_title','acc_sub_gl_accounts.sub_gl_acc_code','acc_sub_gl_accounts.sub_gl_acc')
->where('acc_gl_accounts.gl_acc_code', $item2->gl_acc_code)
->first();

               
  

  if (!empty($cms_old_ids)) {
    if ($get_gl_report_class->main_acc_type == 'RESERVE' || $get_gl_report_class->main_acc_type == 'LIABILITIES' || $get_gl_report_class->main_acc_type == 'REVENUE') {
        $total_show = DB::select("SELECT nvl(sum(cr),0)-nvl(sum(dr),0) as balance
        FROM transactions_drcr_ums
        WHERE detail_account_id IN ($cms_old_ids)
        AND (project_id='".$r_project_id."' or nvl('".$r_project_id."',0)=0)
        AND (faculty_id='".$r_faculty_id."' or nvl('".$r_faculty_id."',0)=0)
        AND (department_id='".$r_department_id."' or nvl('".$r_department_id."',0)=0)
        AND TRUNC(transaction_date) BETWEEN '" . $from_date . "' and '" . $to_date . "'");
    }else {
        $total_show = DB::select("SELECT nvl(sum(dr),0)-nvl(sum(cr),0) as balance
        FROM transactions_drcr_ums
        WHERE detail_account_id IN ($cms_old_ids)
        AND (project_id='".$r_project_id."' or nvl('".$r_project_id."',0)=0)
        AND (faculty_id='".$r_faculty_id."' or nvl('".$r_faculty_id."',0)=0)
        AND (department_id='".$r_department_id."' or nvl('".$r_department_id."',0)=0)
        AND TRUNC(transaction_date) BETWEEN '" . $from_date . "' and '" . $to_date . "'");
    }
        $total_amount=$total_show[0]->balance;
    // $total_amount=1;

} else {
    $total_amount=0;
}
//   echo number_format($total_amount);

  $group_total+=$total_amount;

  $data_check[]=$total_amount;
//   dd($group_total,$item1->group_acc,$cms_old_ids,$data_check);

  
               

endforeach; 
// <!--Gl Total -->


// <!--Group Total -->
  
     $grand_group_total+=$group_total;
    // echo number_format($group_total[$year]);
    // $group_total[$year]=0;
    
// <!--Group Total -->

            // <!-- Group  -->
             endforeach; 


// <!--Head Total -->
    $currentTotal = $grand_group_total; // Store the current total in a variable
    $difference = $previousTotal-$currentTotal; // Calculate the difference
    $previousTotal = $currentTotal; 
    // echo number_format($grand_group_total[$year]);
// <!--Head Total -->

         endforeach; //head Acc 
                                                    @endphp
                                                {{-- REVENUE MINUS EXPENSE END  --}}
                                            @php
                                            $get_head_acc_data = DB::table('acc_gl_accounts')
                                                ->join('acc_group_accounts', 'acc_gl_accounts.group_acc_is_bs', '=', 'acc_group_accounts.group_acc_code')
                                                ->join('acc_report_class', 'acc_gl_accounts.report_class', '=', 'acc_report_class.define_class_code')
                                                ->join('acc_sub_gl_accounts', 'acc_gl_accounts.gl_acc_code', '=', 'acc_sub_gl_accounts.gl_acc')
                                                // ->join('acc_group_accounts', 'acc_head_of_accounts.head_acc_code', '=', 'acc_group_accounts.assign_head_acc')
                                                ->select('acc_gl_accounts.head_acc_type')
                                                ->where('acc_gl_accounts.report_class','HUBSA0001')
                                                ->whereNotIn('acc_gl_accounts.head_acc_type',['301','302'])
                                                ->where('acc_gl_accounts.status','Active')
                                                ->groupBy('acc_gl_accounts.head_acc_type')
                                                ->orderby('acc_gl_accounts.head_acc_type','desc')
                                                // ->limit(2)
                                                ->get();
                                                // dd('aa');
                                                $second_loop_Total=[];
                                                $second_loop_Total=0;
                                            @endphp

                                            @forelse ($get_head_acc_data as $headacc)
                                                @php

                                            $grand_group_total=[];
                                            $group_total=[];
                                                // $difference=0;
                                                $grand_group_total=0;

                                                $get_group_acc_data = DB::table('acc_gl_accounts')
                                                ->join('acc_group_accounts', 'acc_gl_accounts.group_acc_is_bs', '=', 'acc_group_accounts.group_acc_code')
                                                ->join('acc_report_class', 'acc_gl_accounts.report_class', '=', 'acc_report_class.define_class_code')
                                                ->join('acc_sub_gl_accounts', 'acc_gl_accounts.gl_acc_code', '=', 'acc_sub_gl_accounts.gl_acc')
                                                ->select('acc_group_accounts.group_acc','acc_group_accounts.group_acc_code')
                                                ->where('acc_gl_accounts.report_class','HUBSA0001')
                                                ->where('acc_gl_accounts.status','Active')
                                                ->where('acc_gl_accounts.head_acc_type',$headacc->head_acc_type)
                                                ->groupBy('acc_group_accounts.group_acc','acc_group_accounts.group_acc_code')
                                                ->get();
                                                @endphp

                                                <tr>
                                                    <td style="text-decoration: underline;font-size: 31px;font-weight: 600;" colspan="2">
                                                        @php
                                                            $get_head_acc_type_title=DB::table('acc_head_of_acc_type')->where('head_of_acc_type_code',$headacc->head_acc_type)->first();
                                                        @endphp
                                                        {{ $get_head_acc_type_title->head_of_acc_type }}
                                                    </td>

                                                    <td></td>

                                                </tr>
                                            
                                       @forelse ($get_group_acc_data as $item1)
                                       <tr>
                                        <td></td>
                                        <td style="width: 432px;font-weight: 400;font-size: medium;">{{ $item1->group_acc }}</td>
                                        
                                        @php
                                                $group_total=0;
                                            $get_gl_acc_data = DB::table('acc_gl_accounts')
    ->join('acc_group_accounts', 'acc_gl_accounts.group_acc_is_bs', '=', 'acc_group_accounts.group_acc_code')
    ->join('acc_report_class', 'acc_gl_accounts.report_class', '=', 'acc_report_class.define_class_code')
    ->join('acc_sub_gl_accounts', 'acc_gl_accounts.gl_acc_code', '=', 'acc_sub_gl_accounts.gl_acc')
    ->select('acc_gl_accounts.gl_acc_code')
    ->addSelect(DB::raw('MAX(acc_gl_accounts.gl_acc) as gl_acc'))
    ->where('acc_gl_accounts.report_class','HUBSA0001')
    ->where('acc_gl_accounts.status','Active')
    ->where('acc_group_accounts.group_acc_code', $item1->group_acc_code)
    ->groupBy('acc_gl_accounts.gl_acc_code')
    ->get();

                                        @endphp

                                        @foreach ($get_gl_acc_data as $item2)
                                        
                                        @php
                                            $get_cms_old_ids = \App\Models\User::get_cms_old_ids_by_gl($item2->gl_acc_code);
                                                                        if (!empty($get_cms_old_ids)) {
                                                                            $cms_old_ids = implode(',', $get_cms_old_ids);
                                                                        } else {
                                                                            $cms_old_ids ="";
                                                                        }
                                    $get_gl_report_class = DB::table('acc_sub_gl_accounts')
                                    ->join('acc_gl_accounts', 'acc_sub_gl_accounts.gl_acc', '=', 'acc_gl_accounts.gl_acc_code')
                                    ->join('acc_head_of_acc_type', 'acc_sub_gl_accounts.head_acc_type', '=', 'acc_head_of_acc_type.head_of_acc_type_code')
                                    ->join('acc_head_of_accounts', 'acc_head_of_acc_type.head_of_acc', '=', 'acc_head_of_accounts.head_acc_code')
                                    ->select('acc_head_of_accounts.head_acc as main_acc_type','acc_head_of_acc_type.head_of_acc_type as main_account_title','acc_sub_gl_accounts.sub_gl_acc_code','acc_sub_gl_accounts.sub_gl_acc')
                                    ->where('acc_gl_accounts.gl_acc_code', $item2->gl_acc_code)
                                    ->first();

                                    @endphp
                                    


                                    @php
                                        
                                    if (!empty($cms_old_ids)) {
                                        if ($cms_old_ids != "vendor") {
                                                if ($get_gl_report_class->main_acc_type == 'RESERVE' || $get_gl_report_class->main_acc_type == 'LIABILITIES' || $get_gl_report_class->main_acc_type == 'REVENUE') {
                                                    $total_show = DB::select("SELECT nvl(sum(cr),0)-nvl(sum(dr),0) as balance
                                                    FROM transactions_drcr_ums
                                                    WHERE detail_account_id IN ($cms_old_ids)
                                                    AND (project_id in ('" . implode(',', $r_old_project_id) . "') or nvl('".implode(',', $r_old_project_id)."',0)=0)
                                                    AND (faculty_id in ('" . implode(',', $r_old_faculty_id) . "') or nvl('".implode(',', $r_old_faculty_id)."',0)=0)
                                                    AND (department_id in ('" . implode(',', $r_old_department_id) . "') or nvl('".implode(',', $r_old_department_id)."',0)=0)
                                                    AND TRUNC(transaction_date) BETWEEN '1992-01-01' and '" . $to_date . "'");
                                                }else {
                                                    $total_show = DB::select("SELECT nvl(sum(dr),0)-nvl(sum(cr),0) as balance
                                                    FROM transactions_drcr_ums
                                                    WHERE detail_account_id IN ($cms_old_ids)
                                                    AND (project_id in ('" . implode(',', $r_old_project_id) . "') or nvl('".implode(',', $r_old_project_id)."',0)=0)
                                                    AND (faculty_id in ('" . implode(',', $r_old_faculty_id) . "') or nvl('".implode(',', $r_old_faculty_id)."',0)=0)
                                                    AND (department_id in ('" . implode(',', $r_old_department_id) . "') or nvl('".implode(',', $r_old_department_id)."',0)=0)
                                                    AND TRUNC(transaction_date) BETWEEN '1992-01-01' and '" . $to_date . "'");
                                                }
                                            } else {
                                                $total_show = DB::select("SELECT nvl(sum(cr),0)-nvl(sum(dr),0) as balance
                                                    FROM transactions_drcr_ums
                                                    WHERE detail_account_id IN (SELECT id FROM acc_vendor_profile)
                                                    AND (project_id in ('" . implode(',', $r_old_project_id) . "') or nvl('".implode(',', $r_old_project_id)."',0)=0)
                                                    AND (faculty_id in ('" . implode(',', $r_old_faculty_id) . "') or nvl('".implode(',', $r_old_faculty_id)."',0)=0)
                                                    AND (department_id in ('" . implode(',', $r_old_department_id) . "') or nvl('".implode(',', $r_old_department_id)."',0)=0)
                                                    AND TRUNC(transaction_date) BETWEEN '1992-01-01' and '" . $to_date . "'");
                                                    }
                                                                                        $total_amount=$total_show[0]->balance;
                                                                                } else {
                                                                                    $total_amount=0;
                                                                                }

                                                                                $group_total+=$total_amount;

                                                                                if ($item2->gl_acc_code=="10001") {
                                                                                $group_total+=$previous_general_reserve;
                                                                                }
                                                                                


                                    @endphp
                                            

                                        @endforeach {{-- GL Account Loop  --}}

                                        @php
                                            $grand_group_total+=$group_total;
                                        @endphp
                                        <td style="font-weight: 400;font-size: medium;">{{ number_format($group_total) }}</td>
                                    </tr>
                                       @empty

                                       @endforelse {{-- Group Loop  --}}

                                       <tr>
                                        <td style="font-weight: 500;font-size: large;">Total</td>
                                        <td></td>
                                        @php
                                                    // $currentTotal = $grand_group_total[$month]; // Store the current total in a variable
                                                    // $difference[$month] = $currentTotal + $previousTotal[$month]; // Calculate the difference
                                                    $second_loop_Total += $grand_group_total; 
                                        @endphp
                                        <td style="font-weight: 500;font-size: large;">{{ number_format($grand_group_total) }}</td>
                                       </tr>
                                       @empty
                                                
                                            @endforelse {{-- Head Account --}}

                                            <tr>
                                                <th colspan="2">Total Fund Balance,Reserves and Liabilities w/o Income Statement Balance</th>
                                                <th style="font-size: large;">{{ number_format($second_loop_Total) }}</th>
                                            </tr>
                                            {{-- Second Loop  End--}}
                                            <tr>
                                                <th colspan="2">Income and Expenditure Account (Excess / Loss)</th>
                                                <th style="font-size: large;">{{ number_format($difference) }}</th>
                                            </tr>
                                            <tr>
                                                <th colspan="2">Total Fund Balance,Reserves and Liabilities</th>
                                                <th style="font-size: large;">{{ number_format($second_loop_Total+$difference) }}</th>
                                            </tr>
                                        
                                    </tbody>
                                    
                                    </table>

                                    {{-- Date Gl End  --}}
                                    @else
                                        
                                    @endif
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
 
 <script src="https://cdn.jsdelivr.net/npm/table2excel@1.0.4/dist/table2excel.min.js"></script>

 <script>
   $(document).ready(function() {
    $("#loader").hide();

    

    $("#btnExport").click(function() {
    let table2excel = new Table2Excel();
    table2excel.export(document.querySelector("#tableyear"));
    TableToExcel.convert(table[0], { // html code may contain multiple tables so here we are refering to 1st table tag
        name: `export.xlsx`, // fileName you could use any name
        sheet: {
            name: 'Sheet 1' // sheetName
        }
    }, function() {
        adjustColumnWidths();
    });
});

function adjustColumnWidths() {
    const workbook = new ExcelJS.Workbook();
    workbook.xlsx.readFile('export.xlsx').then(function() {
        const worksheet = workbook.getWorksheet('Sheet 1');

        // Iterate over each column
        worksheet.columns.forEach(function(column, i) {
            let maxWidth = 0;

            // Iterate over each row to find the maximum width of content
            column.eachCell({ includeEmpty: true }, function(cell) {
                const length = cell.value ? cell.value.toString().length : 40; // Minimum width is 10
                maxWidth = Math.max(maxWidth, length);
            });

            // Set the column width
            column.width = maxWidth;
        });

        // Save the modified workbook
        return workbook.xlsx.writeFile('export.xlsx');
    }).then(function() {
        console.log('Column widths adjusted successfully');
    });
}


    $('.submitbtn123').click(function() {
        // Show the loader
        $('#loader').show();
        $('#searchresult').submit();
    });
});

  </script>
    <script>
      $(document).ready(function () {
        $('#comp_code').change(function () {

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            var companyAccId = $(this).val();
            if(companyAccId==''){
                $("#c_name").val('');
            }
            $.ajax({
                url: "{{url('/acc/company/name')}}",
                method: "POST",
                data: {'companyAccId': companyAccId},
                success: function (data) {
                    $("#project_code").html(data.oUnit);
                    $("#faculty_code").html(data.faculty);
                    $("#dg_code").html(data.dept_group);
                    $("#i_code").html(data.institute);
                    $("#dept_code").html(data.dept);
                    $("#vendor_profile_code").html(data.vendor_profile_dropdown);
                }
            });

        });

        $('#project_code').change(function () {

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            var p_code = $(this).val();

            $.ajax({
                url: "{{url('/acc/reports/getinstitutebyproject')}}",
                method: "POST",
                data: {'p_code': p_code},
                success: function (data) {
                    $("#i_code").html(data.institute);
                }
            });

            });


            $('#faculty_code').change(function () {

                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                var f_code = $(this).val();

                $.ajax({
                    url: "{{url('/acc/reports/getdeptbyfaculty')}}",
                    method: "POST",
                    data: {'f_code': f_code},
                    success: function (data) {
                        $("#dept_code").html(data.dept);
                    }
                });

                });
         
    });

    
    </script>
<!-- end - This is for export functionality only -->
<!-- Include jQuery UI -->
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>

<script>
    $(document).ready(function () {
        // Initialize the date picker
        $("#check_month_range_to").datepicker({
            dateFormat: "d-M-y",
            changeMonth: true, // Allow month selection
            changeYear: true,  // Allow year selection
        });

        // Trigger the date picker on icon click
        $("#calendar-icon").click(function () {
            $("#check_month_range_to").datepicker("show");
        });


        // Initialize the date picker
        $("#check_month_range_from").datepicker({
            dateFormat: "d-M-y",
            changeMonth: true, // Allow month selection
            changeYear: true,  // Allow year selection
        });

        // Trigger the date picker on icon click
        $("#calendar-icon2").click(function () {
            $("#check_month_range_from").datepicker("show");
        });
    
    
    
        var table = $('#example23').DataTable({
        responsive: false,
        scrollY: 'calc(75vh - 200px)',
        scrollX: true,
        fixedHeader: true,
        dom: 'lBfrtip',
        lengthMenu: [[10, 25, 50, -1], [10, 25, 50, 'All']],
        buttons: [
            {
                extend: 'excel',
                text: 'Download In Excel',
                exportOptions: {
                    columns: ':visible:not(.no-export)'
                }
            }
        ]
        ,
    columnDefs: [
        { type: 'date', targets: 0 } // Assuming "Date" is the first column (index 0)
    ],
    order: [[0, 'asc']]
    });

    // Calculate and update Debit and Credit totals
    function updateFooterTotals() {
    var totalDebit = 0;
    var totalCredit = 0;

    table.rows({ search: 'applied' }).data().each(function (row) {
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
    table.on('draw', function () {
        updateFooterTotals();
    });
    
    });

$(document).ready(function () {

    var table = $('#example2311').DataTable({
        responsive: false,
        scrollY: 'calc(75vh - 200px)',
        scrollX: true,
        fixedHeader: true,
        dom: 'lBfrtip',
        lengthMenu: [[10, 25, 50, -1], [10, 25, 50, 'All']],
        buttons: [
            {
                extend: 'excel',
                text: 'Download In Excel',
                exportOptions: {
                    columns: ':visible:not(.no-export)'
                }
            }
        ]
        ,
    columnDefs: [
        { type: 'date', targets: 0 }
    ],
    order: [[0, 'asc']]
    });

    // Calculate and update Debit and Credit totals
    function updateFooterTotals2() {
    var totalDebit = 0;
    var totalCredit = 0;

    table2.rows({ search: 'applied' }).data().each(function (row) {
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
    table2.on('draw', function () {
        updateFooterTotals2();
    });
    
});

</script>



  
@endsection 
