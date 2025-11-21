@extends('layout.main')
@section('title', 'Gl Employees Payroll History Edit')

@section('main')

    <style>
        #walHistoryTable thead tr th {
            border: 1px solid #fff !important;
            background: #333f4f !important;
            color: #fff !important;
            font-size: 10px !important;
            padding: 5px;
            font-weight: 600;
        }

        #walHistoryTable tbody tr td {
            border: 1px solid #333F4F !important;
            font-size: 9px;
            padding: 5px;
            font-weight: 600;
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

        .emp_img:hover {
            transform: scale(1.4);
            box-shadow: 0 8px 34px 6px #008000 !important;
            transition: .3s ease-in !important;
        }

        .hod_img:hover {
            transform: scale(1.4);
            box-shadow: 0 8px 34px 6px #008000 !important;
            transition: .3s ease-in !important;
        }

        label {
            font-weight: 600 !important;
        }

        .btn-clr {
            background-color: #00c292;
            color: #fff;
        }

        .btn-clr:hover {
            color: #00c292;
            background: #fff;
            border: 1px solid #00c292;
            transition: 2s;
            box-shadow: 0 5px 10px rgb(0 194 146);
            -webkit-transition-duration: 0.4s;
            transition-duration: 0.4s;
        }

        .btn-facebook:hover {
            color: #333f4f;
            background: #fff;
            border: 1px solid rgba(59 89 152);
            transition: 0.8s;
            -webkit-transition-duration: 0.4s;
            transition-duration: 0.4s;
            box-shadow: 0 12px 16px 0 rgba(59 89 152), 0 17px 50px 0 rgba(59 89 152);
        }

        .btn-linkedin:hover {
            color: #333f4f;
            background: #fff;
            border: 1px solid rgba(0 123 182);
            transition: 0.8s;
            -webkit-transition-duration: 0.4s;
            transition-duration: 0.4s;
            box-shadow: 0 12px 16px 0 rgba(0 123 182), 0 17px 50px 0 rgba(0 123 182);
        }

        .badge {
            padding: 5px 25px;
        }

        .card1 {
            border: 1px solid #ccc;
            border-radius: 15px;
            padding: 16px;
            margin: 12px;
            width: 100%;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.6);
            text-align: center;
            text-transform: capitalize;
        }

        .card1 h2 {
            margin: 10px 0;
            font-size: 24px;
        }

        .card1 p {
            margin: 5px 0;
            font-size: 15px;
            color: #555;
        }

        .card1:hover {
            box-shadow: 0 5px 10px rgb(0 194 146);
            transition: 2s;
            background: #343a40;
            color: #fff !important;
        }

        .card1:hover p {
            color: #fff !important;
            transition: 2s;
        }

        .form-input {
            min-height: 38px;
            display: initial;
            width: 100%;
            height: calc(1.5em + .75rem + 2px);
            padding: .375rem .75rem;
            font-size: .875rem;
            line-height: 1.5;
            background-color: #fff;
            background-clip: padding-box;
            border: 1px solid #e9ecef;
            border-radius: .25rem;
            transition: border-color .15s ease-in-out, box-shadow .15s ease-in-out;
        }

        .table-responsive td {
            vertical-align: middle;
        }

        span.select2.select2-container.select2-container--default {
            width: 180px !important;
        }

        select {
            width: 165px !important;
        }

        select#app_nature {
            font-size: 10px !important;
        }
    </style>

    <div class="row page-titles">

        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">@yield('title')</h4>
        </div>

        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">HR</a></li>
                    <li class="breadcrumb-item"><a href="#">@yield('title')</a></li>

                </ol>
            </div>
        </div>

    </div>

    <div class="row">

        <div class="col-lg-12 ">
            @if (session()->has('status'))
                <div class="alert alert-success">
                    {{ session()->get('status') }}
                </div>
            @endif

            <div class="card">
                <div class="card-body">
                    <div style="justify-content: space-between;" class="d-flex">
                        <h4 class="card-title">@yield('title')</h4>
                        <a href="{{ route('gl-employee-payroll-history', ['emp_id' => $glEmpPayrollHistoryEdit[0]->emp_code]) }}"
                            class="btn btn-clr">Back
                        </a>
                    </div>

                    <div style="place-content: space-evenly;" class="row align-items-center">

                        <div class="col-md-4">
                            <div class="form-group">
                                <div class="white-box text-center aos-init aos-animate" data-aos="fade-down"
                                    data-aos-easing="linear" data-aos-duration="2000">
                                    <img style="width: 150px;height: 150px;object-fit: cover;object-position: 25% 25%; border: 5px solid #4cd4b2;border-radius: 20px;"
                                        class="emp_img mb-1" id="emp_img" src="/public/profile_images/dummy.jpg">
                                </div>
                            </div>

                            {{-- <div class="form-group text-center">
                                <label>Employee ID</label>
                                <div class="input-group mb-3">
                                    <select name="emp_id" id="emp_id"
                                        class="form-control form_wrapper select2 font-medium" required>
                                        <option disabled selected>Select Employee</option>
                                        @foreach ($users as $user)
                                            <option value="{{ $user->emp_id }}">{{ $user->emp_name }} - (
                                                {{ $user->emp_id }} )
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div> --}}
                        </div>

                        <div class="col-md-6">
                            <div id="emp_details" class="emp_details" style="display: grid;">
                                <div id="employeeCard" class="card1">
                                    <h2 class="badge badge-success">Employee Details</h2>
                                </div>
                            </div>
                        </div>

                    </div>

                    <div class="row mb-2 align-items-center border pt-0 py-2 rounded"
                        style="border-bottom: 10px solid #343A40 !important;">
                        <div class="col-md-12">

                            <h6 class="mb-2 border-bottom py-3 px-2 mt-0 text-white rounded-top"
                                style="background-color: #343A40;">@yield('title')
                                <a href="{{ route('glEmpInfoPayrollMonthHistoryEdit') }}" target="_blank"
                                    class="btn btn-clr btn-sm ml-lg-2">
                                    Month Wise Report
                                </a>
                            </h6>

                            <div class="table-responsive">
                                <form action="{{ route('employee.glEmpPayrollHistoryUpdate') }}" method="POST">

                                    @csrf
                                    <table id="walHistoryTable"
                                        class="appendrowtable display nowrap table table-hover table-responsive table-striped table-bordered"
                                        style="width:100%">
                                        <thead
                                            style="color: white;background-color: #16365c; position: sticky !important; top: 0px;">
                                            <tr>
                                                <th class="header_sticky text-nowrap">Emp ID</th>
                                                <th class="header_sticky text-nowrap">Payroll Date</th>
                                                <th class="header_sticky text-nowrap">Basic</th>
                                                <th class="header_sticky text-nowrap">Medical</th>
                                                <th class="header_sticky text-nowrap">H Rent</th>
                                                <th class="header_sticky text-nowrap">Utility</th>
                                                <th class="header_sticky text-nowrap">Non-Prac</th>
                                                <th class="header_sticky text-nowrap">Orderly</th>
                                                <th class="header_sticky text-nowrap">Enter</th>
                                                <th class="header_sticky text-nowrap">Sr. Post</th>
                                                <th class="header_sticky text-nowrap">Sp .Pay</th>
                                                <th class="header_sticky text-nowrap">PHD</th>
                                                <th class="header_sticky text-nowrap">Dearness</th>
                                                <th class="header_sticky text-nowrap">Opportunity Cost</th>
                                                <th class="header_sticky text-nowrap">Actual Gross</th>

                                                <th class="header_sticky text-nowrap">Convey</th>
                                                <th class="header_sticky text-nowrap">Transport Reimburs</th>
                                                <th class="header_sticky text-nowrap">Comm. Allow.</th>
                                                <th class="header_sticky text-nowrap">Special Allowance</th>
                                                <th class="header_sticky text-nowrap">Additional</th>
                                                <th class="header_sticky text-nowrap">Fixed Other Allow.</th>
                                                <th class="header_sticky text-nowrap">House Rent Reimb.</th>
                                                <th class="header_sticky text-nowrap">M.Phil</th>
                                                <th class="header_sticky text-nowrap">Total Constant Allow</th>
                                                <th class="header_sticky text-nowrap">Total Gross</th>

                                                <th class="header_sticky text-nowrap">Visiting</th>
                                                <th class="header_sticky text-nowrap">Examination</th>
                                                <th class="header_sticky text-nowrap">House Officers</th>
                                                <th class="header_sticky text-nowrap">FCPS</th>
                                                <th class="header_sticky text-nowrap">Trainee</th>
                                                <th class="header_sticky text-nowrap">Daily Wages</th>
                                                <th class="header_sticky text-nowrap">Overtime</th>
                                                <th class="header_sticky text-nowrap">Trans. Allow</th>
                                                <th class="header_sticky text-nowrap">Supp. Sal.</th>
                                                <th class="header_sticky text-nowrap">Increment / Arrears</th>
                                                <th class="header_sticky text-nowrap">Gratuity</th>
                                                <th class="header_sticky text-nowrap">Leave Encashment</th>
                                                <th class="header_sticky text-nowrap">OT Allowances</th>
                                                <th class="header_sticky text-nowrap">Total Salaries Other Remune. &
                                                    Allow.</th>
                                                <th class="header_sticky text-nowrap">Total Gross Including Other
                                                    Remunerations
                                                </th>

                                                <th class="header_sticky text-nowrap">ITax</th>
                                                <th class="header_sticky text-nowrap">PF</th>
                                                <th class="header_sticky text-nowrap">PF Other</th>
                                                <th class="header_sticky text-nowrap">Loan</th>
                                                <th class="header_sticky text-nowrap">Ask Loan</th>
                                                <th class="header_sticky text-nowrap">Other Loan</th>
                                                <th class="header_sticky text-nowrap">Adv Sal</th>
                                                <th class="header_sticky text-nowrap">Other Salary Deduction</th>
                                                <th class="header_sticky text-nowrap">LWOP</th>
                                                <th class="header_sticky text-nowrap">Pick & Drop</th>
                                                <th class="header_sticky text-nowrap">Other</th>
                                                <th class="header_sticky text-nowrap">Medical</th>
                                                <th class="header_sticky text-nowrap">Total Deduction</th>
                                                <th class="header_sticky text-nowrap">Net Salary</th>

                                                <th class="header_sticky text-nowrap">Nature</th>
                                                <th class="header_sticky text-nowrap text-center">Status</th>
                                                <th class="header_sticky text-nowrap">Bank Name</th>
                                                <th class="header_sticky text-nowrap">Account Type</th>
                                                <th class="header_sticky text-nowrap">Account No.</th>
                                                <th class="header_sticky text-nowrap">Remarks</th>
                                                <th class="header_sticky text-nowrap">Faculty</th>
                                                <th class="header_sticky text-nowrap">Department</th>
                                                <th class="header_sticky text-nowrap">Designation</th>
                                                <th class="header_sticky text-nowrap">Grade</th>
                                                <th class="header_sticky text-nowrap">Edit</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>

                                                @foreach ($glEmpPayrollHistoryEdit as $key => $edit)
                                                    @php
                                                        $actualGross =
                                                            $edit->basic +
                                                            $edit->all_medical +
                                                            $edit->all_hrent +
                                                            $edit->all_utility +
                                                            $edit->all_nonprac +
                                                            $edit->all_orderly +
                                                            $edit->all_enter +
                                                            $edit->all_senpost +
                                                            $edit->all_other +
                                                            $edit->all_phd +
                                                            $edit->all_dear +
                                                            $edit->all_opp;

                                                        $totalConstantAllow =
                                                            $edit->all_convey +
                                                            $edit->transport_reimburs +
                                                            $edit->all_transp +
                                                            $edit->all_special_allowance +
                                                            $edit->all_additional +
                                                            $edit->all_other_fixed_allowance +
                                                            $edit->house_rent_reimburs +
                                                            $edit->all_mphil;

                                                        $totalUnpaidSalaries =
                                                            $edit->visiting +
                                                            $edit->examination +
                                                            $edit->house_officers +
                                                            $edit->fcps +
                                                            $edit->trainee +
                                                            $edit->daily_wages +
                                                            $edit->overtime +
                                                            $edit->transport_allowance +
                                                            $edit->all_supp +
                                                            $edit->increment_arrears +
                                                            $edit->gratuity +
                                                            $edit->leave_encashment +
                                                            $edit->other_allowances;

                                                        $totalDeduction =
                                                            $edit->ded_itax +
                                                            $edit->ded_pf +
                                                            $edit->ded_pfother +
                                                            $edit->ded_loan +
                                                            $edit->ded_ask +
                                                            $edit->ded_other_loan +
                                                            $edit->ded_advsal +
                                                            $edit->other_salary_deduction +
                                                            $edit->ded_lwop +
                                                            $edit->ded_pick_drop +
                                                            $edit->ded_other +
                                                            $edit->ded_medical;
                                                    @endphp


                                                    <td class="text-nowrap">
                                                        <input value="{{ $edit->emp_code }}" id="emp_code"
                                                            name="emp_code" type="number" readonly>
                                                    </td>
                                                    <td class="text-nowrap">
                                                        <input value="{{ date('Y-m-d', strtotime($edit->payroll_date)) }}"
                                                            name="payroll_date" type="date">
                                                    </td>
                                                    <td class="text-nowrap">
                                                        <input value="{{ $edit->basic }}" name="basic" type="text">
                                                    </td>
                                                    <td class="text-nowrap">
                                                        <input value="{{ $edit->all_medical }}" name="all_medical"
                                                            type="number">
                                                    </td>
                                                    <td class="text-nowrap">
                                                        <input value="{{ $edit->all_hrent }}" name="all_hrent"
                                                            type="number">
                                                    </td>
                                                    <td class="text-nowrap">
                                                        <input value="{{ $edit->all_utility }}" name="all_utility"
                                                            type="number">
                                                    </td>
                                                    <td class="text-nowrap">
                                                        <input value="{{ $edit->all_nonprac }}" name="all_nonprac"
                                                            type="number">
                                                    </td>
                                                    <td class="text-nowrap">
                                                        <input value="{{ $edit->all_orderly }}" name="all_orderly"
                                                            type="number">
                                                    </td>
                                                    <td class="text-nowrap">
                                                        <input value="{{ $edit->all_enter }}" name="all_enter"
                                                            type="number">
                                                    </td>
                                                    <td class="text-nowrap">
                                                        <input value="{{ $edit->all_senpost }}" name="all_senpost"
                                                            type="number">
                                                    </td>
                                                    <td class="text-nowrap">
                                                        <input value="{{ $edit->all_other }}" name="all_other"
                                                            type="number">
                                                    </td>
                                                    <td class="text-nowrap">
                                                        <input value="{{ $edit->all_phd }}" name="all_phd"
                                                            type="number">
                                                    </td>
                                                    <td class="text-nowrap">
                                                        <input value="{{ $edit->all_dear }}" name="all_dear"
                                                            type="number">
                                                    </td>
                                                    <td class="text-nowrap">
                                                        <input value="{{ $edit->all_opp }}" name="all_opp"
                                                            type="number">
                                                    </td>
                                                    <td class="text-nowrap"><input value="{{ round($actualGross) }}"
                                                            type="text"></td>


                                                    <td class="text-nowrap">
                                                        <input value="{{ $edit->all_convey }}" name="all_convey"
                                                            type="number">
                                                    </td>
                                                    <td class="text-nowrap">
                                                        <input value="{{ $edit->transport_reimburs }}"
                                                            name="transport_reimburs" type="number">
                                                    </td>
                                                    <td class="text-nowrap">
                                                        <input value="{{ $edit->all_transp }}" name="all_transp"
                                                            type="number">
                                                    </td>
                                                    <td class="text-nowrap">
                                                        <input value="{{ $edit->all_special_allowance }}"
                                                            name="all_special_allowance" type="number">
                                                    </td>
                                                    <td class="text-nowrap">
                                                        <input value="{{ $edit->all_additional }}" name="all_additional"
                                                            type="number">
                                                    </td>
                                                    <td class="text-nowrap">
                                                        <input value="{{ $edit->all_other_fixed_allowance }}"
                                                            name="all_other_fixed_allowance" type="number">
                                                    </td>
                                                    <td class="text-nowrap">
                                                        <input value="{{ $edit->house_rent_reimburs }}"
                                                            name="house_rent_reimburs" type="number">
                                                    </td>
                                                    <td class="text-nowrap">
                                                        <input value="{{ $edit->all_mphil }}" name="all_mphil"
                                                            type="number">
                                                    </td>
                                                    <td class="text-nowrap"><input
                                                            value="{{ round($totalConstantAllow) }}" type="text"></td>
                                                    <td class="text-nowrap"><input
                                                            value="{{ round($actualGross + $totalConstantAllow) }}"
                                                            type="text"></td>




                                                    <td class="text-nowrap">
                                                        <input value="{{ $edit->visiting }}" name="visiting"
                                                            type="number">
                                                    </td>
                                                    <td class="text-nowrap">
                                                        <input value="{{ $edit->examination }}" name="examination"
                                                            type="number">
                                                    </td>
                                                    <td class="text-nowrap">
                                                        <input value="{{ $edit->house_officers }}" name="house_officers"
                                                            type="number">
                                                    </td>
                                                    <td class="text-nowrap">
                                                        <input value="{{ $edit->fcps }}" name="fcps"
                                                            type="number">
                                                    </td>
                                                    <td class="text-nowrap">
                                                        <input value="{{ $edit->trainee }}" name="trainee"
                                                            type="number">
                                                    </td>
                                                    <td class="text-nowrap">
                                                        <input value="{{ $edit->daily_wages }}" name="daily_wages"
                                                            type="number">
                                                    </td>
                                                    <td class="text-nowrap">
                                                        <input value="{{ $edit->overtime }}" name="overtime"
                                                            type="number">
                                                    </td>
                                                    <td class="text-nowrap">
                                                        <input value="{{ $edit->transport_allowance }}"
                                                            name="transport_allowance" type="number">
                                                    </td>
                                                    <td class="text-nowrap">
                                                        <input value="{{ $edit->all_supp }}" name="all_supp"
                                                            type="number">
                                                    </td>
                                                    <td class="text-nowrap">
                                                        <input value="{{ $edit->increment_arrears }}"
                                                            name="increment_arrears" type="number">
                                                    </td>
                                                    <td class="text-nowrap">
                                                        <input value="{{ $edit->gratuity }}" name="gratuity"
                                                            type="number">
                                                    </td>
                                                    <td class="text-nowrap">
                                                        <input value="{{ $edit->leave_encashment }}"
                                                            name="leave_encashment" type="number">
                                                    </td>
                                                    <td class="text-nowrap">
                                                        <input value="{{ $edit->other_allowances }}"
                                                            name="other_allowances" type="number">
                                                    </td>
                                                    <td class="text-nowrap">
                                                        <input value="{{ round($totalUnpaidSalaries) }}" type="number">
                                                    </td>
                                                    <td class="text-nowrap">
                                                        <input
                                                            value="{{ round($actualGross + $totalConstantAllow + $totalUnpaidSalaries) }}"
                                                            type="number">
                                                    </td>



                                                    <td class="text-nowrap">
                                                        <input value="{{ $edit->ded_itax }}" name="ded_itax"
                                                            type="number">
                                                    </td>
                                                    <td class="text-nowrap">
                                                        <input value="{{ $edit->ded_pf }}" name="ded_pf"
                                                            type="number">
                                                    </td>
                                                    <td class="text-nowrap">
                                                        <input value="{{ $edit->ded_pfother }}" name="ded_pfother"
                                                            type="number">
                                                    </td>
                                                    <td class="text-nowrap">
                                                        <input value="{{ $edit->ded_loan }}" name="ded_loan"
                                                            type="number">
                                                    </td>
                                                    <td class="text-nowrap">
                                                        <input value="{{ $edit->ded_ask }}" name="ded_ask"
                                                            type="number">
                                                    </td>
                                                    <td class="text-nowrap">
                                                        <input value="{{ $edit->ded_other_loan }}" name="ded_other_loan"
                                                            type="number">
                                                    </td>
                                                    <td class="text-nowrap">
                                                        <input value="{{ $edit->ded_advsal }}" name="ded_advsal"
                                                            type="number">
                                                    </td>
                                                    <td class="text-nowrap">
                                                        <input value="{{ $edit->other_salary_deduction }}"
                                                            name="other_salary_deduction" type="number">
                                                    </td>
                                                    <td class="text-nowrap">
                                                        <input value="{{ $edit->ded_lwop }}" name="ded_lwop"
                                                            type="number">
                                                    </td>
                                                    <td class="text-nowrap">
                                                        <input value="{{ $edit->ded_pick_drop }}" name="ded_pick_drop"
                                                            type="number">
                                                    </td>
                                                    <td class="text-nowrap">
                                                        <input value="{{ $edit->ded_other }}" name="ded_other"
                                                            type="number">
                                                    </td>
                                                    <td class="text-nowrap">
                                                        <input value="{{ $edit->ded_medical }}" name="ded_medical"
                                                            type="number">
                                                    </td>
                                                    <td class="text-nowrap"><input value="{{ round($totalDeduction) }}"
                                                            type="number"></td>
                                                    <td class="text-nowrap"><input
                                                            value="{{ round($actualGross + $totalConstantAllow + $totalUnpaidSalaries - $totalDeduction) }}"
                                                            type="number"></td>




                                                    <td class="text-nowrap">
                                                        <select name="app_nature" id="app_nature"
                                                            class="form-control form_wrapper select2 font-medium">
                                                            <option disabled <?= !$edit->app_nature ? 'selected' : '' ?>>
                                                                Select
                                                                Nature</option>
                                                            @foreach ($appointment_nature as $nature)
                                                                <option value="{{ $nature->appointment_nature }}"
                                                                    {{ $edit->app_nature == $nature->appointment_nature ? 'selected' : '' }}>
                                                                    {{ $nature->appointment_nature }} -
                                                                    ({{ $nature->shortcode }})
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                    </td>

                                                    <td class="text-nowrap">
                                                        <span class="badge badge-success">
                                                            {{ $edit->status }}
                                                        </span>
                                                    </td>
                                                    <td class="text-nowrap">
                                                        <select name="bank_name" id="bank_name"
                                                            class="form_wrapper select2 font-medium">
                                                            <option disabled <?= !$edit->bank_name ? 'selected' : '' ?>>
                                                                Select
                                                                Bank Name</option>
                                                            <option value="UBL"
                                                                <?= $edit->bank_name == 'UBL' ? 'selected' : '' ?>>UBL
                                                            </option>
                                                            <option value="BAH KHI"
                                                                <?= $edit->bank_name == 'BAH KHI' ? 'selected' : '' ?>>BAH
                                                                KHI
                                                            </option>
                                                            <option value="MEEZAN-BANK"
                                                                <?= $edit->bank_name == 'MEEZAN-BANK' ? 'selected' : '' ?>>
                                                                MEEZAN-BANK</option>
                                                            <option value="ABL"
                                                                <?= $edit->bank_name == 'ABL' ? 'selected' : '' ?>>ABL
                                                            </option>
                                                        </select>

                                                        {{-- </div> --}}
                                                    </td>
                                                    <td class="text-nowrap">
                                                        <select name="account_cat" id="account_cat"
                                                            class="form-control form_wrapper select2 font-medium">
                                                            <option disabled <?= !$edit->account_cat ? 'selected' : '' ?>>
                                                                Select
                                                                Account Type</option>
                                                            <option value="Current"
                                                                <?= $edit->account_cat == 'Current' ? 'selected' : '' ?>>
                                                                Current
                                                            </option>
                                                            <option value="Cheque"
                                                                <?= $edit->account_cat == 'Cheque' ? 'selected' : '' ?>>
                                                                Cheque
                                                            </option>
                                                            <option value="Cash"
                                                                <?= $edit->account_cat == 'Cash' ? 'selected' : '' ?>>Cash
                                                            </option>
                                                        </select>

                                                    </td>
                                                    <td class="text-nowrap">
                                                        <input value="{{ $edit->account_no }}" name="account_no"
                                                            type="text">
                                                    </td>
                                                    <td class="text-nowrap">
                                                        <input style="width: 400px;" value="{{ $edit->remarks }}"
                                                            name="remarks" type="text">
                                                    </td>
                                                    <td class="text-nowrap">
                                                        <select name="app_nature" id="app_nature"
                                                            class="form-control form_wrapper select2 font-medium">
                                                            <option disabled <?= !$edit->app_nature ? 'selected' : '' ?>>
                                                                Select
                                                                Nature</option>
                                                            @foreach ($faculties as $faculty)
                                                                <option value="{{ $faculty->faculty_short_name }}"
                                                                    {{ $edit->faculty_code == $faculty->faculty_short_name ? 'selected' : '' }}>
                                                                    {{ $faculty->faculty }} -
                                                                    ({{ $faculty->faculty_short_name }})
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                    </td>
                                                    <td class="text-nowrap">
                                                        <select name="dept_code" id="dept_code"
                                                            class="form-control form_wrapper select2 font-medium">
                                                            <option disabled <?= !$edit->app_nature ? 'selected' : '' ?>>
                                                                Select
                                                                Department</option>
                                                            @foreach ($departments as $department)
                                                                <option value="{{ $department->department_id }}"
                                                                    {{ $edit->dept_code == $department->department_id ? 'selected' : '' }}>
                                                                    {{ $department->department_name }} -
                                                                    ({{ $department->department_id }})
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                    </td>
                                                    <td class="text-nowrap">
                                                        <select name="desig_code" id="desig_code"
                                                            class="form-control form_wrapper select2 font-medium">
                                                            <option disabled <?= !$edit->app_nature ? 'selected' : '' ?>>
                                                                Select
                                                                Designation</option>
                                                            @foreach ($designations as $designation)
                                                                <option value="{{ $designation->designation_id }}"
                                                                    {{ $edit->desig_code == $designation->designation_id ? 'selected' : '' }}>
                                                                    {{ $designation->designation }} -
                                                                    ({{ $designation->designation_id }})
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                    </td>
                                                    <td class="text-nowrap">
                                                        <input value="{{ $edit->salary_code }}" name="salary_code"
                                                            type="number">
                                                    </td>
                                                    {{-- <td class="text-nowrap">
                                                        <a style="font-size: 10px;padding: 5px;" class="btn btn-clr"
                                                            href="{{ route('employee.glEmpPayrollHistoryUpdate') }}">Update</a>
                                                    </td> --}}
                                                @endforeach
                                                <td class="text-nowrap">
                                                    <button type="submit" style="font-size: 10px; padding: 5px;"
                                                        class="btn btn-clr">Update</button>
                                                </td>

                                            </tr>
                                        </tbody>
                                    </table>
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
        <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
        <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11">
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script src="http://localhost:8080/public/assets/node_modules/bootstrap-daterangepicker/daterangepicker.js"></script>
        <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11">
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

        <script>
            $(document).ready(function() {

                var glEmpPayrollHistoryEdit = @json($glEmpPayrollHistoryEdit);
                var users = @json($users);
                var departments = @json($departments);
                var olddepartments = @json($olddepartments);
                var natures = @json($natures);
                var designations = @json($designations);
                var projects = @json($projects);
                var name_title = @json($name_title);

                var emp_code = $('#emp_code').val();

                const EmpCode = emp_code;
                var imageUrl = "/public/profile_images/" + EmpCode + ".jpg";

                // Set the src attribute of the image and handle error with onerror
                $("#emp_img").attr("src", imageUrl).on("error", function() {
                    $(this).attr("src", "/public/profile_images/dummy.jpg");
                });

                console.log(EmpCode, imageUrl);

                const foundUser = glEmpPayrollHistoryEdit.find(item => item.emp_code === EmpCode)
                const foundEmp = users.find(item => item.emp_id === EmpCode)


                const userbankname = foundUser ? foundUser.bank_name : null;
                const userappnature = foundUser ? foundUser.app_nature : null;
                const empstatus = foundEmp ? foundEmp.emp_status : null;


                const empname = foundEmp ? foundEmp.emp_name : null;
                const empfather = foundEmp ? foundEmp.father_name : null;
                const empdesignation = foundEmp ? foundEmp.designation_id : null;
                const empdepartment = foundEmp ? foundEmp.department_id : null;
                const empproject = foundEmp ? foundEmp.project_id : null;
                const empnametitle = foundEmp ? foundEmp.name_title_id : null;


                var departmentName = '';
                var departmentId = foundEmp.department_id;
                // console.log(departmentId, 'Shariq Department id');

                var departments = <?php echo json_encode($departments); ?>;
                departments.forEach(dept => {
                    if (dept.old_departments_id1 === departmentId ||
                        dept.old_departments_id2 === departmentId ||
                        dept.old_departments_id3 === departmentId ||
                        dept.old_departments_id4 === departmentId ||
                        dept.old_departments_id5 === departmentId ||
                        dept.old_departments_id6 === departmentId ||
                        dept.old_departments_id7 === departmentId ||
                        dept.old_departments_id8 === departmentId ||
                        dept.old_departments_id9 === departmentId) {
                        departmentName = dept.department_name;
                    }
                });

                console.log(departmentName, 'Shariq Department');

                //Name Title
                const title = name_title.find(tit => tit.name_title_id ===
                    empnametitle);
                const titleCode = title ? title.name_title_id : '';
                const titleName = title ? title.name_title : '';

                //Old Department
                const olddepartment = olddepartments.find(de => de.department_id ===
                    empdepartment);
                const olddepartmentCode = olddepartment ? olddepartment.department_id : '';
                const olddepartmentName = olddepartment ? olddepartment.department_name : '';

                $('#designation_id_display').val(`${olddepartmentCode} - ${olddepartmentName}`);

                //Designation
                const designation = designations.find(desig => desig.designation_id ===
                    empdesignation);
                const designationCode = designation ? designation.designation_id : '';
                const designationName = designation ? designation.designation : '';

                $('#designation_id_display').val(`${designationCode} - ${designationName}`);

                //Project
                const project = projects.find(pro => pro.project_id ===
                    empproject);
                const projectCode = project ? project.project_id : '';
                const projectName = project ? project.project : '';

                $('#designation_id_display').val(`${projectCode} - ${projectName}`);
                $('#designation_id').val(projectCode);

                const cardDiv = document.getElementById('employeeCard');

                cardDiv.innerHTML = `
                    <h1 style="color: #4cd4b2;font-weight: 500;font-size: 24px;">${titleName  ? titleName : ''}
                        ${empname ? empname : 'Employee Not Found'}
                        <span class="badge badge-success" style="font-size: 35%; color: #fff;">(${empstatus})</span>
                    </h1>
                    <p>${empfather ? empfather : 'N/A'}</p>
                    <p>${designationName ? designationName : 'Designation Not Found'}</p>
                    <p>${olddepartmentName ? olddepartmentName : 'Designation Not Found'}</p>
                    <p>${projectName ? projectName : 'Project Not Found'}</p>
                    `;

                // Check if emp_id is in the session
                @if (session('emp_id'))
                    var empId = "{{ session('emp_id') }}";
                    $('#emp_id').val(empId).change(); // Set the value and trigger change event
                @endif
            });
        </script>

    @endsection
