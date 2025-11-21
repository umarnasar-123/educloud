@extends('layout.main')
@section('title', 'Request For Loan To Purchse Items On Installment')

@section('main')

    <style>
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

            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Add New @yield('title')</h4>
                    <div class="nav nav-tabs" id="nav-tab" role="tablist"
                        style="gap: 3px; display: grid !important; grid-template-columns: 1fr 1fr 1fr 1fr 1fr 1fr 1fr !important;  border-block-start: 2px solid #343a40; padding-top: 10px; padding-bottom: 2%;">
                        <button class="btn Btn btn-tumblr" type="button" id="create_form">Create
                            New</button>
                        <button class="btn Btn btn-tumblr" type="submit" name="submit_type" id="save"
                            value="save">Save</button>
                        <button type="submit" class="btn Btn btn-tumblr" name="submit_type" value="save_as_draft">Save as
                            Draft</button>
                        <button type="button" id="print" class="btn Btn btn-tumblr" disabled>Print</button>
                        <button id="view" class="btn Btn btn-tumblr">Listing</button>
                        <button id="form" class="btn Btn btn-tumblr">Form</button>
                    </div>

                    <form class="form pt-3" method="POST">
                        @CSRF
                        <div class="row align-items-center">
                            <div class="col">
                                <div class="form-group">
                                    <label>RFL No.</label>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text" id="basic-addon11"><i class="ti-user"></i></span>
                                        </div>
                                        <input type="text" class="form-control" name="rfl_no" id="rfl_no"
                                            placeholder="RFL No." aria-label="RFL No." aria-describedby="basic-addon11">
                                    </div>
                                </div>
                            </div>


                            <div class="col">
                                <div class="form-group">
                                    <label>Date</label>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text" id="basic-addon11"><i class="ti-user"></i></span>
                                        </div>
                                        <input type="date" name="date" id="date" required class="form-control"
                                            placeholder="Date">
                                    </div>
                                </div>

                                @if ($errors->first('date'))
                                    <div class="text-danger">
                                        {{ $errors->first('date') }}
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="row align-items-center">
                            <div class="col">
                                <div class="form-group">
                                    <label>Employee ID</label>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text" id="basic-addon11"><i class="ti-user"></i></span>
                                        </div>

                                        <input type="text" class="form-control" name="emp_id" id="emp_id"
                                            placeholder="Employee ID" aria-label="Employee ID"
                                            aria-describedby="basic-addon11">
                                    </div>
                                </div>

                                @if ($errors->first('emp_id'))
                                    <div class="text-danger">
                                        {{ $errors->first('emp_id') }}
                                    </div>
                                @endif

                            </div>

                            <div class="col">
                                <div class="form-group">
                                    <label>Designation</label>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text" id="basic-addon11"><i class="ti-user"></i></span>
                                        </div>
                                        <input type="text" class="form-control" name="designation" id="designation"
                                            placeholder="Designation">
                                    </div>
                                </div>

                                @if ($errors->first('designation'))
                                    <div class="text-danger">
                                        {{ $errors->first('designation') }}
                                    </div>
                                @endif

                            </div>

                            <div class="col">
                                <div class="form-group">
                                    <label>Grade</label>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text" id="basic-addon11"><i
                                                    class="ti-user"></i></span>
                                        </div>
                                        <input type="text" class="form-control" name="grade" id="Grade"
                                            placeholder="Grade">
                                    </div>
                                </div>

                                @if ($errors->first('grade'))
                                    <div class="text-danger">
                                        {{ $errors->first('grade') }}
                                    </div>
                                @endif

                            </div>

                            <div class="col">
                                <div class="form-group">
                                    <label>Job Nature</label>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text" id="basic-addon11"><i
                                                    class="ti-user"></i></span>
                                        </div>
                                        <input type="text" class="form-control" name="job_nature" id="job_nature"
                                            placeholder="Job Nature">
                                    </div>
                                </div>

                                @if ($errors->first('job_nature'))
                                    <div class="text-danger">
                                        {{ $errors->first('job_nature') }}
                                    </div>
                                @endif

                            </div>
                        </div>

                        <div class="row align-items-center">
                            <div class="col">
                                <div class="form-group">
                                    <label>Company</label>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text" id="basic-addon11"><i
                                                    class="ti-user"></i></span>
                                        </div>

                                        <select name="assign_company" id="check_assign_company"
                                            class="form-control form_wrapper select2" required>
                                            <option value="" disabled selected>Select Company</option>
                                        </select>

                                    </div>
                                </div>
                                @if ($errors->first('assign_company'))
                                    <div class="text-danger">
                                        {{ $errors->first('assign_company') }}
                                    </div>
                                @endif
                            </div>

                            <div class="col">
                                <div class="form-group">
                                    <label>Institute</label>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text" id="basic-addon11"><i
                                                    class="ti-user"></i></span>
                                        </div>
                                        <input type="text" class="form-control" name="institute" id="institute"
                                            placeholder="Institute">
                                    </div>
                                </div>

                                @if ($errors->first('institute'))
                                    <div class="text-danger">
                                        {{ $errors->first('institute') }}
                                    </div>
                                @endif

                            </div>

                            <div class="col">
                                <div class="form-group">
                                    <label>Department</label>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text" id="basic-addon11"><i
                                                    class="ti-user"></i></span>
                                        </div>

                                        <input type="text" class="form-control" name="department" id="department"
                                            placeholder="Department">
                                    </div>
                                </div>

                                @if ($errors->first('department'))
                                    <div class="text-danger">
                                        {{ $errors->first('department') }}
                                    </div>
                                @endif

                            </div>

                            <div class="col">
                                <div class="form-group">
                                    <label>Gross Salary</label>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text" id="basic-addon11"><i
                                                    class="ti-user"></i></span>
                                        </div>
                                        <input type="text" class="form-control" name="gross_salary" id="gross_salary"
                                            placeholder="Gross Salary">
                                    </div>
                                </div>

                                @if ($errors->first('gross_salary'))
                                    <div class="text-danger">
                                        {{ $errors->first('gross_salary') }}
                                    </div>
                                @endif

                            </div>

                            <div class="col">
                                <div class="form-group">
                                    <label>Net Salary</label>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text" id="basic-addon11"><i
                                                    class="ti-user"></i></span>
                                        </div>
                                        <input type="text" class="form-control" name="net_salary" id="net_salary"
                                            placeholder="Net Salary">
                                    </div>
                                </div>
                                @if ($errors->first('net_salary'))
                                    <div class="text-danger">
                                        {{ $errors->first('net_salary') }}
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="row align-items-center">
                            <div class="col">
                                <div class="form-group">
                                    <label>Previous Loan Balance</label>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text" id="basic-addon11"><i
                                                    class="ti-user"></i></span>
                                        </div>
                                        <input type="text" class="form-control" name="pre_loan_balance"
                                            id="pre_loan_balance" placeholder="Previous Loan Balance">
                                    </div>
                                </div>
                                @if ($errors->first('pre_loan_balance'))
                                    <div class="text-danger">
                                        {{ $errors->first('pre_loan_balance') }}
                                    </div>
                                @endif
                            </div>

                            <div class="col">
                                <div class="form-group ">
                                    <label>Loan Required</label>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text" id="basic-addon11"><i
                                                    class="ti-user"></i></span>
                                        </div>
                                        <input type="text" name="load_required" id="load_required" required
                                            class="form-control" placeholder="Loan Required">
                                    </div>
                                </div>
                                @if ($errors->first('load_required'))
                                    <div class="text-danger">
                                        {{ $errors->first('load_required') }}
                                    </div>
                                @endif

                            </div>

                            <div class="col">
                                <div class="form-group">
                                    <label>No.of Installments</label>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text" id="basic-addon11"><i
                                                    class="ti-user"></i></span>
                                        </div>
                                        <input type="text" class="form-control" name="no_of_installment"
                                            id="no_of_installment" placeholder="No.of Installments">
                                    </div>
                                </div>
                                @if ($errors->first('no_of_installment'))
                                    <div class="text-danger">
                                        {{ $errors->first('no_of_installment') }}
                                    </div>
                                @endif
                            </div>

                            <div class="col">
                                <div class="form-group">
                                    <label>Monthly Installments</label>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text" id="basic-addon11"><i
                                                    class="ti-user"></i></span>
                                        </div>
                                        <input type="text" class="form-control" name="monthly_installment"
                                            id="monthly_installment" placeholder="Monthly Installments">
                                    </div>
                                </div>
                                @if ($errors->first('monthly_installment'))
                                    <div class="text-danger">
                                        {{ $errors->first('monthly_installment') }}
                                    </div>
                                @endif
                            </div>

                            <div class="col">
                                <div class="form-group">
                                    <label>Guarantor-1 Employee ID</label>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text" id="basic-addon11"><i
                                                    class="ti-user"></i></span>
                                        </div>
                                        <input type="text" class="form-control" name="gua_emp_id_1" id="gua_emp_id_1"
                                            placeholder="Guarantor-1 Employee ID">
                                    </div>
                                </div>
                                @if ($errors->first('gua_emp_id_1'))
                                    <div class="text-danger">
                                        {{ $errors->first('gua_emp_id_1') }}
                                    </div>
                                @endif
                            </div>

                        </div>

                        <div class="row align-items-center">

                            <div class="col">
                                <div class="form-group">
                                    <label>Job Nature</label>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text" id="basic-addon11"><i
                                                    class="ti-user"></i></span>
                                        </div>
                                        <input type="text" class="form-control" name="job_nature" id="job_nature"
                                            placeholder="Job Nature" aria-label="Job Nature"
                                            aria-describedby="basic-addon11">
                                    </div>
                                </div>
                            </div>

                            <div class="col">
                                <div class="form-group">
                                    <label>Graduity Balance</label>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text" id="basic-addon11"><i
                                                    class="ti-user"></i></span>
                                        </div>
                                        <input type="text" class="form-control" placeholder="Graduity Balance"
                                            name="gra_balance" id="gra_balance" aria-label="Graduity Balance"
                                            aria-describedby="basic-addon11">
                                    </div>
                                </div>
                            </div>

                            <div class="col">
                                <div class="form-group">
                                    <label>Guarantor-2 Employee ID</label>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text" id="basic-addon11"><i
                                                    class="ti-user"></i></span>
                                        </div>
                                        <input type="text" class="form-control" name="gua_emp_id_2" id="gua_emp_id_2"
                                            placeholder="Guarantor-2 Employee ID">
                                    </div>
                                </div>
                                @if ($errors->first('gua_emp_id_2'))
                                    <div class="text-danger">
                                        {{ $errors->first('gua_emp_id_2') }}
                                    </div>
                                @endif
                            </div>

                            <div class="col">
                                <div class="form-group">
                                    <label>Job Nature</label>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text" id="basic-addon11"><i
                                                    class="ti-user"></i></span>
                                        </div>
                                        <input type="text" class="form-control" name="job_nature" id="job_nature"
                                            placeholder="Job Nature" aria-label="Job Nature"
                                            aria-describedby="basic-addon11">
                                    </div>
                                </div>
                            </div>

                            <div class="col">
                                <div class="form-group">
                                    <label>Graduity Balance</label>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text" id="basic-addon11"><i
                                                    class="ti-user"></i></span>
                                        </div>
                                        <input type="text" class="form-control" name="gra_balance" id="gra_balance"
                                            placeholder="Graduity Balance" aria-label="Graduity Balance"
                                            aria-describedby="basic-addon11">
                                    </div>
                                </div>
                            </div>

                        </div>

                        <div class="row align-items-center">

                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>Loan Approved</label>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text" id="basic-addon11"><i
                                                    class="ti-user"></i></span>
                                        </div>
                                        <input type="text" class="form-control" placeholder="Loan Approved"
                                            name="loan_approved" aria-label="Loan Approved"
                                            aria-describedby="basic-addon11">
                                    </div>
                                </div>
                            </div>

                        </div>

                        <div class="row align-items-center">

                            <div class="col">
                                <div class="form-group">
                                    <label>Reason To Apply PF Loan</label>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">

                                        </div>
                                        <textarea class="form-control" name="reason_pf_loan" id="reason_pf_loan" cols="500" rows="10"></textarea>
                                    </div>
                                </div>
                            </div>

                        </div>

                        <div class="form-group col-md-2">
                            <button type="button" id="other_remuneration" class="btn btn-success mr-2">Load
                                Data</button>
                        </div>
                </div>
                </form>
            </div>

            <div class="card card-body">
                <div class="card show_table col-md-12">

                    <div class="card-body">
                        <h4 class="card-title"></h4>
                        <h6 class="card-subtitle"></h6>
                        <div class="table-responsive  scrollitm-t-40">
                            <table id="example23"
                                class="display nowrap text-center table table-hover table-striped table-bordered"
                                cellspacing="0" width="100%">

                                <thead>
                                    <tr>
                                        <th>S.No</th>
                                        <th>RFL No</th>
                                        <th>Loan Amount</th>
                                        <th>Loan Recovery</th>
                                        <th>Loan Balance</th>
                                    </tr>
                                </thead>

                                <tbody>

                                    @php
                                        $count = 1;
                                        // $ttl_of_total_purchase_price = 0;
                                    @endphp

                                    {{-- @foreach ($lists as $key => $item)
                                        @php
                                            // $ttl_of_total_purchase_price += $item->ttl_of_total_purchase_price;
                                        @endphp

                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>
                                                <a href="/request/for/quotation/pdf/{{ $item->id }}">
                                                    <i style="color: #3a825f;" class="fas fa-print mr-4"></i>
                                                </a>{{ $item->rfq_no }}
                                            </td>
                                            <td>{{ date('d-m-Y', strtotime($item->date)) }}</td>
                                            <td>{{ $item->company_name }} - {{ $item->company_code }}</td>
                                            <td>{{ $item->gl_acc }} - {{ $item->gl_acc_code }}</td>
                                            <td>{{ $item->description }}</td>
                                            <td>
                                                <span
                                                    class="badge p-2 {{ $item->status == 'Active' ? 'badge-success' : 'badge-danger' }}">
                                                    {{ $item->status }}
                                                </span>
                                            </td>
                                            @php
                                                $count++;
                                            @endphp
                                        </tr>
                                    @endforeach --}}

                                </tbody>

                                {{-- <tfoot style=" color: white; background: #333F4F;">
                                    <tr>
                                        <th colspan="5">Total</th>
                                        <th></th>
                                        <th></th>
                                    </tr>
                                </tfoot> --}}

                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    </div>

@endsection
