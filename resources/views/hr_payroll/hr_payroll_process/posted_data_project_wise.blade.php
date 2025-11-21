@extends('layout.main')
@php
    $title = 'Payroll';
    if (isset($start) && isset($end)) {
        $title .= ' from ' . date('d-M-Y',strtotime($start)) . ' to ' . date('d-M-Y',strtotime($end));
    }
@endphp

@section('title', $title)

@section('main')

    <?php
    $userinfo = Session::get('userinfo');
    $updated_by = $userinfo->emp_id;
    ?>
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">Payroll View</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active">Payroll View</li>

                </ol>
            </div>
        </div>
    </div>

    <div id="loadingIcon"
        style="position: fixed;padding: 0;margin: 0px auto;top: 0;left: 0;width: 100%;height: 100%;background: rgba(0, 0, 0, 0.5);z-index: 99; text-align: center; display: none">
        <img src="{{ asset('/public/loading_icon/grey_style.gif') }}" width="10%"
            style="position: relative;top: 50%;-ms-transform: translateY(-50%);    transform: translateY(-50%);">
    </div>

    <div class="col-lg-12">
        <div class="card">
            <div class="card-body">

                @if (session()->has('success'))
                    <div class="alert alert-success">
                        {{ session()->get('success') }}
                    </div>
                @endif

                @if (session()->has('error'))
                    <div class="alert alert-danger">
                        {{ session()->get('error') }}
                    </div>
                @endif
                <div class="row">

                    <div class="col-md-7">
                        <h4 class="card-title">Payroll View</h4>
                        <h6 class="card-subtitle">Search Month</h6>
                        <form method="GET" action="{{ route('get-posted-data-project-wise') }}">
                            @csrf

                            <div class="row">
                                <div class="col-md-3">
                                    <label>Start Date:</label>
                                    <div class='input-group mb-3'>
                                        <input type='date' class="form-control" name="start_date"
                                            value="{{ isset($start) ? date('Y-m-d', strtotime($start)) : date('Y-m-d') }}" />

                                        @if ($errors->first('start_date'))
                                            <div class="text-danger">
                                                {{ $errors->first('start_date') }}
                                            </div>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <label>End Date:</label>
                                    <div class='input-group mb-3'>
                                        <input type='date' class="form-control" name="end_date"
                                            value="{{ isset($end) ? date('Y-m-d', strtotime($end)) : date('Y-m-d') }}" />

                                        @if ($errors->first('end_date'))
                                            <div class="text-danger">
                                                {{ $errors->first('end_date') }}
                                            </div>
                                        @endif
                                    </div>
                                </div>
                                {{-- <div class="col-md-3">
                                    <label>Project:</label>
                                    <div class='input-group mb-3'>
                                        <select class=" custom-select form-control" id="project_id" name="project_id">
                                            <option value="">--- Choose ---</option>
                                            @foreach ($project as $item)
                                                <option value="{{ $item->project_id }}"
                                                    {{ $item->project_id == request('project_id') ? 'selected' : '' }}>
                                                    {{ $item->project }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div> --}}

                                <div class="col-md-3">
                                    <div class='input-group' style="margin-top: 30px;">
                                        <button type="submit" name="submit" class="btn btn-info mb-2 d-lg-block m-l-15">
                                            Search
                                        </button>
                                    </div>
                                </div>

                            </div>

                        </form>
                    </div>

                </div>

            </div>
        </div>
    </div>

    <div class="col-lg-12">

        <div class="alert alert-success" id="attSuccess" style="display: none"></div>

        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-12">

                        <div class="card">

                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-2 offset-10 text-right">
                                        @if ($allShowStatusOne)
                                        <a href="{{ url('emp/payroll/done/process') }}"
                                            class="btn btn-dark loanprocess">Submit Payroll</a>
                                        @endif
                                    </div>
                                </div>
                                <div class="table-responsive m-t-40">
                                    <table id="example23"
                                        class="display wrap table table-hover table-striped table-bordered" cellspacing="0"
                                        width="100%">
                                        <thead>
                                            <tr>
                                                <th>EMP CODE</th>
                                                <th>GRADE</th>
                                                <th>EXEMPT</th>
                                                <th>NAME</th>
                                                <th>DESIGNATION</th>
                                                <th>DEPARTMENT</th>
                                                <th>FACULTY</th>
                                                <th>PROJECT</th>
                                                <th>TOTAL WORKED DAYS PRESENT</th>
                                                <th>TOTAL WORKED DAYS</th>
                                                <th>DAY ABSENT</th>
                                                <th>EXTRA DAYS</th>
                                                <th>TOTAL LEAVE APPLIED</th>
                                                <th>TOTAL WORKING DAYS</th>
                                                <th>DAY OFF</th>
                                                <th>HOLIDAY</th>
                                                <th>CASUAL LEAVE</th>
                                                <th>EARNED LEAVE</th>
                                                <th>LEAVE WOP</th>
                                                <th>STUDY LEAVE WOP</th>
                                                <th>MATERNITY LEAVE WOP</th>
                                                <th>DUTY LEAVE</th>
                                                <th>PENDING LEAVES</th>
                                                <th>DAYS IN A MONTH</th>
                                                <th>PER DAY SALARY</th>
                                                <th>DED DAYS</th>
                                                <th>DEDUCTION</th>
                                                <th>SALARY MONTH</th>


                                                <th>PAYROLL DATE</th>
                                                <th>BASIC</th>
                                                <th>MEDICAL</th>
                                                <th>HOUSE RENT</th>
                                                <th>UTILITY</th>
                                                <th>ALL NON PRAC</th>
                                                <th>ALL ORDERLY</th>
                                                <th>ALL ENTER</th>
                                                <th>ALL SEN POST</th>
                                                <th>SPECIAL PAY</th>
                                                <th>ALL PHD</th>
                                                <th>ALL DEAR</th>
                                                <th>OPPORTUNITY</th>
                                                <th>ACTUAL GROSS</th>
                                                <th>ALL CONVEY</th>
                                                <th>TRANSPORT REIMBURS</th>
                                                <th>ALL TRANSP</th>
                                                <th>ALL SPECIAL ALLOWANCE</th>
                                                <th>ALL ADDITIONAL</th>
                                                <th>ALL OTHER FIXED ALLOW</th>
                                                <th>HOUSE RENT REIMBURS</th>
                                                <th>ALL MPHIL</th>
                                                <th>TOTAL CONSTANT ALLOWANCES</th>
                                                <th>GROSS</th>
                                                <th>VISITING</th>
                                                <th>EXAMINATION</th>
                                                <th>HOUSE OFFICERS</th>
                                                <th>FCPS</th>
                                                <th>TRAINEE</th>
                                                <th>DAILY WAGES</th>
                                                <th>OVERTIME</th>
                                                <th>TRANSPORT ALLOWANCE</th>
                                                <th>ALL SUPP</th>
                                                <th>INCREMENT ARREARS</th>
                                                <th>GRATUITY</th>
                                                <th>LEAVE ENCASHMENT</th>
                                                <th>OTHER ALLOWANCES</th>
                                                <th>TOTAL OT REMUN ALLOWANCE</th>
                                                <th>TOTAL GROSS INCLUDING OT</th>
                                                <th>DED ITAX</th>
                                                <th>PF EMPCONT</th>
                                                <th>PF LOAN DED</th>
                                                <th>OF OTHER DED</th>
                                                <th>HOME APP</th>
                                                <th>OTHER LOAN DED</th>
                                                <th>ADVANCE SAL</th>
                                                <th>OTHER SALARY DED</th>
                                                <th>LWOP</th>
                                                <th>DED PICK DROP</th>
                                                <th>EDUCATIONAL FEE</th>
                                                <th>OTHERS DED</th>
                                                <th>MEDICAL INSUR</th>
                                                <th>TOTAL DEDUCTIONS</th>
                                                <th>NET SALARY</th>


                                                <th>CNIC</th>
                                                <th>NTN NO</th>
                                                <th>PHONE</th>
                                                <th>EMAIL</th>
                                                <th>APP NATURE</th>
                                                <th>STATUS</th>
                                                {{-- <th>BIRTH DATE</th> --}}
                                                <th>ADDRESS</th>
                                                <th>BANK NAME</th>
                                                <th>ACCOUNT NO</th>
                                                <th>ACCOUNT TYPE</th>
                                            </tr>
                                        </thead>
                                        <tbody id="target">
                                            @if (isset($record))
                                                @php

                                                    // Initialize totals for each column
                                                    $total_worked_days_present = 0;
                                                    $total_worked_days = 0;
                                                    $total_absent = 0;
                                                    $total_extra_days = 0;
                                                    $total_leave_applied = 0;
                                                    $total_working_days = 0;
                                                    $total_day_off = 0;
                                                    $total_holiday = 0;
                                                    $total_casual_leave = 0;
                                                    $total_earned_leave = 0;
                                                    $total_leave_wop = 0;
                                                    $total_study_leave_wop = 0;
                                                    $total_maternity_leave_wop = 0;
                                                    $total_duty_leave = 0;
                                                    $total_pending_leaves = 0;
                                                    $total_days = 0;
                                                    $total_per_day_salary = 0;
                                                    $total_ded_days = 0;
                                                    $total_deduction = 0;
                                                    $total_basic = 0;
                                                    $total_medical = 0;
                                                    $total_house_rent = 0;
                                                    $total_utility = 0;
                                                    $total_all_non_prac = 0;
                                                    $total_all_orderly = 0;
                                                    $total_all_enter = 0;
                                                    $total_all_sen_post = 0;
                                                    $total_all_other = 0;
                                                    $total_all_phd = 0;
                                                    $total_all_dear = 0;
                                                    $total_opportunity = 0;
                                                    $total_actual_gross = 0;
                                                    $total_all_convey = 0;
                                                    $total_transport_reimburs = 0;
                                                    $total_all_transp = 0;
                                                    $total_all_special_allowance = 0;
                                                    $total_all_additional = 0;
                                                    $total_all_other_fixed_allow = 0;
                                                    $total_house_rent_reimburs = 0;
                                                    $total_all_mphil = 0;
                                                    $total_total_constant_allowances = 0;
                                                    $total_gross_salary = 0;
                                                    $total_visiting = 0;
                                                    $total_examination = 0;
                                                    $total_house_officers = 0;
                                                    $total_fcps = 0;
                                                    $total_trainee = 0;
                                                    $total_daily_wages = 0;
                                                    $total_overtime = 0;
                                                    $total_transport_allowance = 0;
                                                    $total_all_supp = 0;
                                                    $total_increment_arrears = 0;
                                                    $total_gratuity = 0;
                                                    $total_leave_encashment = 0;
                                                    $total_other_allowances = 0;
                                                    $total_net_salary = 0;
                                                    $total_ded_itax = 0;
                                                    $total_pf_empcont = 0;
                                                    $total_pf_loan_ded = 0;
                                                    $total_of_other_ded = 0;
                                                    $total_home_app = 0;
                                                    $total_other_loan_ded = 0;
                                                    $total_advance_sal = 0;
                                                    $total_other_salary_ded = 0;
                                                    $total_lwop = 0;
                                                    $total_ded_pick_drop = 0;
                                                    $total_educational_fee = 0;
                                                    $total_others_ded = 0;
                                                    $total_medical_insur = 0;
                                                    $total_total_deductions = 0;

                                                    $total_computed_allowances = 0;
                                                    $total_computed_gross_salary = 0;
                                                    $total_final_salary = 0;

                                                @endphp
                                                @foreach ($record as $row)
                                                    @php
                                                        // Increment totals
                                                        $total_worked_days_present += $row->total_worked_days_present;
                                                        $total_worked_days += $row->total_worked_days;
                                                        $total_absent += $row->day_absent;
                                                        $total_extra_days += $row->extra_days;
                                                        $total_leave_applied += $row->total_leave_applied;
                                                        $total_working_days += $row->total_working_days;
                                                        $total_day_off += $row->day_off;
                                                        $total_holiday += $row->holiday;
                                                        $total_casual_leave += $row->casual_leave;
                                                        $total_earned_leave += $row->earned_leave;
                                                        $total_leave_wop += $row->leave_wop;
                                                        $total_study_leave_wop += $row->study_leave_wop;
                                                        $total_maternity_leave_wop += $row->maternity_leave_wop;
                                                        $total_duty_leave += $row->duty_leave;
                                                        $total_pending_leaves += $row->pending_leaves;
                                                        $total_days += $row->total_days;
                                                        $total_per_day_salary += $row->per_day_salary;
                                                        $total_ded_days += $row->ded_days;
                                                        $total_deduction += $row->deduction;
                                                        $total_basic += $row->basic;
                                                        $total_medical += $row->medical;
                                                        $total_house_rent += $row->house_rent;
                                                        $total_utility += $row->utility;
                                                        $total_all_non_prac += $row->all_non_prac;
                                                        $total_all_orderly += $row->all_orderly;
                                                        $total_all_enter += $row->all_enter;
                                                        $total_all_sen_post += $row->all_sen_post;
                                                        $total_all_other += $row->all_other;
                                                        $total_all_phd += $row->all_phd;
                                                        $total_all_dear += $row->all_dear;
                                                        $total_opportunity += $row->opportunity;
                                                        $total_actual_gross += $row->actual_gross;
                                                        $total_all_convey += $row->all_convey;
                                                        $total_transport_reimburs += $row->transport_reimburs;
                                                        $total_all_transp += $row->all_transp;
                                                        $total_all_special_allowance += $row->all_special_allowance;
                                                        $total_all_additional += $row->all_additional;
                                                        $total_all_other_fixed_allow += $row->all_other_fixed_allow;
                                                        $total_house_rent_reimburs += $row->house_rent_reimburs;
                                                        $total_all_mphil += $row->all_mphil;
                                                        $total_total_constant_allowances +=
                                                            $row->total_constant_allowances;
                                                        $total_gross_salary +=
                                                            $row->gross_salary + $row->total_constant_allowances;
                                                        $total_visiting += $row->visiting;
                                                        $total_examination += $row->examination;
                                                        $total_house_officers += $row->house_officers;
                                                        $total_fcps += $row->fcps;
                                                        $total_trainee += $row->trainee;
                                                        $total_daily_wages += $row->daily_wages;
                                                        $total_overtime += $row->overtime;
                                                        $total_transport_allowance += $row->transport_allowance;
                                                        $total_all_supp += $row->all_supp;
                                                        $total_increment_arrears += $row->increment_arrears;
                                                        $total_gratuity += $row->gratuity;
                                                        $total_leave_encashment += $row->leave_encashment;
                                                        $total_other_allowances += $row->other_allowances;
                                                        $total_net_salary +=
                                                            $row->gross_salary +
                                                            $row->total_constant_allowances +
                                                            $row->visiting +
                                                            $row->examination +
                                                            $row->house_officers +
                                                            $row->fcps +
                                                            $row->trainee +
                                                            $row->daily_wages +
                                                            $row->overtime +
                                                            $row->transport_allowance +
                                                            $row->all_supp +
                                                            $row->increment_arrears +
                                                            $row->gratuity +
                                                            $row->leave_encashment +
                                                            $row->other_allowances -
                                                            $row->total_deductions;
                                                        $total_ded_itax += $row->ded_itax;
                                                        $total_pf_empcont += $row->pf_empcont;
                                                        $total_pf_loan_ded += $row->pf_loan_ded;
                                                        $total_of_other_ded += $row->of_other_ded;
                                                        $total_home_app += $row->home_app;
                                                        $total_other_loan_ded += $row->other_loan_ded;
                                                        $total_advance_sal += $row->advance_sal;
                                                        $total_other_salary_ded += $row->other_salary_ded;
                                                        $total_lwop += $row->lwop;
                                                        $total_ded_pick_drop += $row->ded_pick_drop;
                                                        $total_educational_fee += $row->educational_fee;
                                                        $total_others_ded += $row->others_ded;
                                                        $total_medical_insur += $row->medical_insur;
                                                        $total_total_deductions += $row->total_deductions;

                                                        $computed_allowances =
                                                            $row->visiting +
                                                            $row->examination +
                                                            $row->house_officers +
                                                            $row->fcps +
                                                            $row->trainee +
                                                            $row->daily_wages +
                                                            $row->overtime +
                                                            $row->transport_allowance +
                                                            $row->all_supp +
                                                            $row->increment_arrears +
                                                            $row->gratuity +
                                                            $row->leave_encashment +
                                                            $row->other_allowances;

                                                        $computed_gross_salary =
                                                            $row->gross_salary +
                                                            $row->total_constant_allowances +
                                                            $computed_allowances;

                                                        // Calculate the final salary after deductions
                                                        $final_salary = round(
                                                            $computed_gross_salary - $row->total_deductions,
                                                        );

                                                        // Increment totals
                                                        $total_computed_allowances += $computed_allowances;
                                                        $total_computed_gross_salary += $computed_gross_salary;
                                                        $total_final_salary += $final_salary;
                                                        // $employee = \App\Models\Employee::where('emp_id', $row->emp_id)
                                                        //     ->with(
                                                        //         'department',
                                                        //         'designation',
                                                        //         'project',
                                                        //         'faculty',
                                                        //         'web_access',
                                                        //     )
                                                        //     ->first();
                                                            $designat = DB::table('emp_designation')
                                                                ->where('designation_id', $row->desig)
                                                                ->first();

                                                            $departm = DB::table('departments')
                                                                ->where('department_id', $row->depart)
                                                                ->first();

                                                            $facult = DB::table('faculties')
                                                                ->where('faculty_id', $row->faculty)
                                                                ->first();

                                                            $projec = DB::table('projects')
                                                                ->where('project_id', $row->project_id)
                                                                ->first();

                                                            // dd($designat);

                                                    @endphp

                                                    <tr>
                                                        <td>{{ $row->emp_id }}</td>
                                                        <td>{{ $row->grade }}</td>
                                                        <td>{{ $row->exempt }}</td>
                                                        <td>{{ $row->emp_name }}</td>
                                                        <td>{{ isset($designat->designation) ? $designat->designation : "" }}</td>
                                                        <td>{{ isset($departm->department_name) ? $departm->department_name : "" }}</td>
                                                        <td>{{ isset($facult->faculty) ? $facult->faculty : "" }}</td>
                                                        <td>{{ isset($projec->project) ? $projec->project : "" }}</td>
                                                        <td>{{ $row->total_worked_days_present }}</td>
                                                        <td>{{ $row->total_worked_days }}</td>
                                                        <td>{{ $row->day_absent }}</td>
                                                        <td>{{ $row->extra_days }}</td>
                                                        <td>{{ $row->total_leave_applied }}</td>
                                                        <td>{{ $row->total_working_days }}</td>
                                                        <td>{{ $row->day_off }}</td>
                                                        <td>{{ $row->holiday }}</td>
                                                        <td>{{ $row->casual_leave }}</td>
                                                        <td>{{ $row->earned_leave }}</td>
                                                        <td>{{ $row->leave_wop }}</td>
                                                        <td>{{ $row->study_leave_wop }}</td>
                                                        <td>{{ $row->maternity_leave_wop }}</td>
                                                        <td>{{ $row->duty_leave }}</td>
                                                        <td>{{ $row->pending_leaves }}</td>
                                                        <td>{{ $row->total_days }}</td>
                                                        <td>{{ $row->per_day_salary }}</td>
                                                        <td>{{ $row->ded_days }}</td>
                                                        <td>{{ $row->deduction }}</td>
                                                        <td>{{ $row->salary_month }}</td>




                                                        <td>{{ date('d-M-y', strtotime($row->salary_month)) }}</td>
                                                        <td>{{ $row->basic }}</td>
                                                        <td>{{ $row->medical }}</td>
                                                        <td>{{ $row->house_rent }}</td>
                                                        <td>{{ $row->utility }}</td>
                                                        <td>{{ $row->all_non_prac }}</td>
                                                        <td>{{ $row->all_orderly }}</td>
                                                        <td>{{ $row->all_enter }}</td>
                                                        <td>{{ $row->all_sen_post }}</td>
                                                        <td>{{ $row->all_other }}</td>
                                                        <td>{{ $row->all_phd }}</td>
                                                        <td>{{ $row->all_dear }}</td>
                                                        <td>{{ $row->opportunity }}</td>
                                                        <td>{{ $row->actual_gross }}</td>
                                                        <td>{{ $row->all_convey }}</td>
                                                        <td>{{ $row->transport_reimburs }}</td>
                                                        <td>{{ $row->all_transp }}</td>
                                                        <td>{{ $row->all_special_allowance }}</td>
                                                        <td>{{ $row->all_additional }}</td>
                                                        <td>{{ $row->all_other_fixed_allow }}</td>
                                                        <td>{{ $row->house_rent_reimburs }}</td>
                                                        <td>{{ $row->all_mphil }}</td>
                                                        <td>{{ $row->total_constant_allowances }}</td>
                                                        <td>{{ $row->gross_salary + $row->total_constant_allowances }}</td>
                                                        <td>{{ $row->visiting }}</td>
                                                        <td>{{ $row->examination }}</td>
                                                        <td>{{ $row->house_officers }}</td>
                                                        <td>{{ $row->fcps }}</td>
                                                        <td>{{ $row->trainee }}</td>
                                                        <td>{{ $row->daily_wages }}</td>
                                                        <td>{{ $row->overtime }}</td>
                                                        <td>{{ $row->transport_allowance }}</td>
                                                        <td>{{ $row->all_supp }}</td>
                                                        <td>{{ $row->increment_arrears }}</td>
                                                        <td>{{ $row->gratuity }}</td>
                                                        <td>{{ $row->leave_encashment }}</td>
                                                        <td>{{ $row->other_allowances }}</td>
                                                        <td>{{ $row->visiting + $row->examination + $row->house_officers + $row->fcps + $row->trainee + $row->daily_wages + $row->overtime + $row->transport_allowance + $row->all_supp + $row->increment_arrears + $row->gratuity + $row->leave_encashment + $row->other_allowances }}
                                                        </td>
                                                        <td>{{ $row->gross_salary + $row->total_constant_allowances + $row->visiting + $row->examination + $row->house_officers + $row->fcps + $row->trainee + $row->daily_wages + $row->overtime + $row->transport_allowance + $row->all_supp + $row->increment_arrears + $row->gratuity + $row->leave_encashment + $row->other_allowances }}
                                                        </td>
                                                        <td>{{ $row->ded_itax }}</td>
                                                        <td>{{ $row->pf_empcont }}</td>
                                                        <td>{{ $row->pf_loan_ded }}</td>
                                                        <td>{{ $row->of_other_ded }}</td>
                                                        <td>{{ $row->home_app }}</td>
                                                        <td>{{ $row->other_loan_ded }}</td>
                                                        <td>{{ $row->advance_sal }}</td>
                                                        <td>{{ $row->other_salary_ded }}</td>
                                                        <td>{{ $row->lwop }}</td>
                                                        <td>{{ $row->ded_pick_drop }}</td>
                                                        <td>{{ $row->educational_fee }}</td>
                                                        <td>{{ $row->others_ded }}</td>
                                                        <td>{{ $row->medical_insur }}</td>
                                                        <td>{{ $row->total_deductions }}</td>
                                                        <td>{{ round($row->gross_salary + $row->total_constant_allowances + $row->visiting + $row->examination + $row->house_officers + $row->fcps + $row->trainee + $row->daily_wages + $row->overtime + $row->transport_allowance + $row->all_supp + $row->increment_arrears + $row->gratuity + $row->leave_encashment + $row->other_allowances - $row->total_deductions) }}
                                                        </td>



                                                        <td>{{ $row->cnic }}</td>
                                                        <td>{{ $row->ntn_no }}</td>
                                                        <td>{{ $row->phone }}</td>
                                                        <td>{{ $row->email }}</td>
                                                        <td>{{ $row->app_nature }}</td>
                                                        <td>ACTIVE</td>
                                                        <td>{{ $row->address }}</td>
                                                        <td>{{ $row->bank_name }}</td>
                                                        <td>{{ $row->account_no }}</td>
                                                        <td>{{ $row->account_type }}</td>
                                                        {{-- <td><button type="button"
                                                                class="btn btn-primary update-button">update</button></td> --}}
                                                    </tr>
                                                @endforeach


                                        </tbody>


                                        <tfoot>
                                            <tr>
                                                <th>Total:</th>
                                                <th></th>
                                                <th></th>
                                                <th></th>
                                                <th></th>
                                                <th></th>
                                                <th></th>
                                                <th></th>
                                                <th>{{ $total_worked_days_present }}</th>
                                                <th>{{ $total_worked_days }}</th>
                                                <th>{{ $total_absent }}</th>
                                                <th>{{ $total_extra_days }}</th>
                                                <th>{{ $total_leave_applied }}</th>
                                                <th>{{ $total_working_days }}</th>
                                                <th>{{ $total_day_off }}</th>
                                                <th>{{ $total_holiday }}</th>
                                                <th>{{ $total_casual_leave }}</th>
                                                <th>{{ $total_earned_leave }}</th>
                                                <th>{{ $total_leave_wop }}</th>
                                                <th>{{ $total_study_leave_wop }}</th>
                                                <th>{{ $total_maternity_leave_wop }}</th>
                                                <th>{{ $total_duty_leave }}</th>
                                                <th>{{ $total_pending_leaves }}</th>
                                                <th>{{ $total_days }}</th>
                                                <th>{{ $total_per_day_salary }}</th>
                                                <th>{{ $total_ded_days }}</th>
                                                <th>{{ $total_deduction }}</th>
                                                <th></th>
                                                <th></th>
                                                <th>{{ $total_basic }}</th>
                                                <th>{{ $total_medical }}</th>
                                                <th>{{ $total_house_rent }}</th>
                                                <th>{{ $total_utility }}</th>
                                                <th>{{ $total_all_non_prac }}</th>
                                                <th>{{ $total_all_orderly }}</th>
                                                <th>{{ $total_all_enter }}</th>
                                                <th>{{ $total_all_sen_post }}</th>
                                                <th>{{ $total_all_other }}</th>
                                                <th>{{ $total_all_phd }}</th>
                                                <th>{{ $total_all_dear }}</th>
                                                <th>{{ $total_opportunity }}</th>
                                                <th>{{ $total_actual_gross }}</th>
                                                <th>{{ $total_all_convey }}</th>
                                                <th>{{ $total_transport_reimburs }}</th>
                                                <th>{{ $total_all_transp }}</th>
                                                <th>{{ $total_all_special_allowance }}</th>
                                                <th>{{ $total_all_additional }}</th>
                                                <th>{{ $total_all_other_fixed_allow }}</th>
                                                <th>{{ $total_house_rent_reimburs }}</th>
                                                <th>{{ $total_all_mphil }}</th>
                                                <th>{{ $total_total_constant_allowances }}</th>
                                                <th>{{ $total_gross_salary }}</th>
                                                <th>{{ $total_visiting }}</th>
                                                <th>{{ $total_examination }}</th>
                                                <th>{{ $total_house_officers }}</th>
                                                <th>{{ $total_fcps }}</th>
                                                <th>{{ $total_trainee }}</th>
                                                <th>{{ $total_daily_wages }}</th>
                                                <th>{{ $total_overtime }}</th>
                                                <th>{{ $total_transport_allowance }}</th>
                                                <th>{{ $total_all_supp }}</th>
                                                <th>{{ $total_increment_arrears }}</th>
                                                <th>{{ $total_gratuity }}</th>
                                                <th>{{ $total_leave_encashment }}</th>
                                                <th>{{ $total_other_allowances }}</th>
                                                <th>{{ $total_computed_allowances }}</th>
                                                <th>{{ $total_computed_gross_salary }}</th>
                                                <th>{{ $total_ded_itax }}</th>
                                                <th>{{ $total_pf_empcont }}</th>
                                                <th>{{ $total_pf_loan_ded }}</th>
                                                <th>{{ $total_of_other_ded }}</th>
                                                <th>{{ $total_home_app }}</th>
                                                <th>{{ $total_other_loan_ded }}</th>
                                                <th>{{ $total_advance_sal }}</th>
                                                <th>{{ $total_other_salary_ded }}</th>
                                                <th>{{ $total_lwop }}</th>
                                                <th>{{ $total_ded_pick_drop }}</th>
                                                <th>{{ $total_educational_fee }}</th>
                                                <th>{{ $total_others_ded }}</th>
                                                <th>{{ $total_medical_insur }}</th>
                                                <th>{{ $total_total_deductions }}</th>
                                                <th>{{ $total_final_salary }}</th>
                                                <th></th>
                                                <th></th>
                                                <th></th>
                                                <th></th>
                                                <th></th>
                                                <th></th>
                                                <th></th>
                                                <th></th>
                                                <th></th>
                                                <th></th>
                                            </tr>

                                        </tfoot>
                                        @endif
                                    </table>
                                </div>
                            </div>

                        </div>

                    </div>

                </div>
            </div>
        </div>
    </div>

@endsection

@section('script')
    <script src="{{ asset('public/assets/node_modules/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('/public/assets/node_modules/popper/popper.min.js') }}"></script>
    <script src="{{ asset('/public/assets/node_modules/bootstrap/dist/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/popper/popper.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/bootstrap/dist/js/bootstrap.min.js') }}"></script>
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
       

            $('#example23').DataTable({
    responsive: false,
    dom: 'Bfrtip',
    lengthMenu: [
        [10, 25, 50, -1],
        [10, 25, 50, 'All']
    ],
    buttons: [{
            extend: 'csv',
            text: 'Export to CSV',
            // footer: true,
            exportOptions: {
                modifier: {
                    page: 'all' // This ensures all data is included
                }
            },
            customize: function(csv) {
                // Append footer data to the CSV string
                var footerData = [];
                $('#example23 tfoot tr').each(function() {
                    var row = [];
                    $(this).find('th').each(function() {
                        row.push($(this).text()); // Collect footer cell text
                    });
                    footerData.push(row.join(',')); // Join cells into a string
                });

                // Join footer data to the main CSV data
                return csv + '\n' + footerData.join('\n');
            }
        },
        'pdf', 'print'
    ]
});

// Add button classes
$('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass('btn btn-primary mr-1');


});
        </script>

@endsection
