@extends('layout.main')
@section('title','Payroll Information')

@section('main')
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->

    <style>
        input.textbox.salaryfor {
            text-transform: capitalize;
        }
    </style>
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">Payroll Information</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item active"><a href="{{route('dashboard')}}">Dashboard</a></li>
                   {{--<a href="{{route('supp_sal_excelupload')}}" class="btn btn-primary  m-l-15"><i class="fa fa-plus-circle"></i> Excel Upload</a>--}}
                </ol>
            </div>
        </div>
    </div>
    <div id="loadingIcon" style="position: fixed;padding: 0;margin: 0px auto;top: 0;left: 0;width: 100%;height: 100%;background: rgba(0, 0, 0, 0.5);z-index: 99; text-align: center; display: none">
        <img src="{{asset('/public/loading_icon/grey_style.gif')}}" width="10%" style="position: relative;top: 50%;-ms-transform: translateY(-50%);    transform: translateY(-50%);">
    </div>

    <div class="card">
        <div class="card-body">
            <h4 class="card-title">Payments</h4>
                <div class="section">
                    <div class="row">
                        <div class="col-md-6" >
                            <div class="form-group">
                                <label>Employee Code</label>
                                <div class="input-group mb-3">
                                    <input type="text" class="form-control" name="emp_code" id="emp_code" placeholder="Employee Code" required maxlength="100">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6" >
                            <div class="form-group">
                                <label>Employee Name</label>
                                <div class="input-group mb-3">
                                    <input type="text" class="form-control" name="emp_name" id="emp_name" placeholder="Employee Name" required maxlength="100">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">

                        <div class="col-md-3" >
                            <div class="form-group">
                                <label>Basic Salary</label>
                                <div class="input-group mb-3">
                                    <input type="text" class="form-control" name="basic" id="basic" placeholder="Basic Salary">
                                </div>
                            </div>
                        </div>

                        <div class="col-md-3" >
                            <div class="form-group">
                                <label>Non Practicing</label>
                                <div class="input-group mb-3">
                                    <input type="text" class="form-control" name="all_nonprac" id="all_nonprac" placeholder="Non Practicing">
                                </div>
                            </div>
                        </div>

                        <div class="col-md-3" >
                            <div class="form-group">
                                <label>Special Pay</label>
                                <div class="input-group mb-3">
                                    <input type="text" class="form-control" name="all_special_allowance" id="all_special_allowance" placeholder="Special Pay">
                                </div>
                            </div>
                        </div>

                        <div class="col-md-3" >
                            <div class="form-group">
                                <label>Orderly</label>
                                <div class="input-group mb-3">
                                    <input type="text" class="form-control" name="all_orderly" id="all_orderly" placeholder="Orderly">
                                </div>
                            </div>
                        </div>

                    </div>

                    <div class="row">

                        <div class="col-md-3" >
                            <div class="form-group">
                                <label>Ph. D.</label>
                                <div class="input-group mb-3">
                                    <input type="text" class="form-control" name="all_phd" id="all_phd" placeholder="Ph. D.">
                                </div>
                            </div>
                        </div>

                        <div class="col-md-3" >
                            <div class="form-group">
                                <label>Entertainment</label>
                                <div class="input-group mb-3">
                                    <input type="text" class="form-control" name="all_enter" id="all_enter" placeholder="Entertainment">
                                </div>
                            </div>
                        </div>

                        <div class="col-md-3" >
                            <div class="form-group">
                                <label>Dearness</label>
                                <div class="input-group mb-3">
                                    <input type="text" class="form-control" name="all_dear" id="all_dear" placeholder="Dearness">
                                </div>
                            </div>
                        </div>

                        <div class="col-md-3" >
                            <div class="form-group">
                                <label>Senior Post</label>
                                <div class="input-group mb-3">
                                    <input type="text" class="form-control" name="all_senpost" id="all_senpost" placeholder="Senior Post">
                                </div>
                            </div>
                        </div>

                    </div>

                    <div class="row">

                        <div class="col-md-3" >
                            <div class="form-group">
                                <label>Opportunity</label>
                                <div class="input-group mb-3">
                                    <input type="text" class="form-control" name="all_opp" id="all_opp" placeholder="Opportunity">
                                </div>
                            </div>
                        </div>

                        <div class="col-md-3" >
                            <div class="form-group">
                                <label>Medical <input type="checkbox" checked></label>
                                <div class="input-group mb-3">
                                    <input type="text" class="form-control" name="" id="">
                                </div>
                            </div>
                        </div>

                        <div class="col-md-3" >
                            <div class="form-group">
                                <label>House Rent <input type="checkbox" checked></label>
                                <div class="input-group mb-3">
                                    <input type="text" class="form-control" name="" id="">
                                </div>
                            </div>
                        </div>

                        <div class="col-md-3" >
                            <div class="form-group">
                                <label>Utility <input type="checkbox" checked></label>
                                <div class="input-group mb-3">
                                    <input type="text" class="form-control" name="" id="">
                                </div>
                            </div>
                        </div>

                    </div>

                    <div class="row">

                        <div class="col-md-12" >
                            <div class="form-group">
                                <label>Actual Gross Pay</label>
                                <div class="input-group mb-3">
                                    <input type="text" class="form-control" name="" id="" placeholder="Actual Gross Pay">
                                </div>
                            </div>
                        </div>

                    </div>

                </div>
        </div>
    </div>


    <div class="card">
        <div class="card-body">
            <h4 class="card-title">Other Constant Allowances and Reimbursements</h4>
            <div class="section">
                <div class="row">

                    <div class="col-md-3" >
                        <div class="form-group">
                            <label>Conveyance</label>
                            <div class="input-group mb-3">
                                <input type="text" class="form-control" name="all_convey" id="all_convey" placeholder="Conveyance">
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3" >
                        <div class="form-group">
                            <label>Comm. Allow</label>
                            <div class="input-group mb-3">
                                <input type="text" class="form-control" name="" id="" placeholder="Comm. Allow">
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3" >
                        <div class="form-group">
                            <label>Additional</label>
                            <div class="input-group mb-3">
                                    <input type="text" class="form-control" name="all_additional" id="all_additional" placeholder="Additional">
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3" >
                        <div class="form-group">
                            <label>House Rent Reimb</label>
                            <div class="input-group mb-3">
                                <input type="text" class="form-control" name="house_rent_reimburs" id="house_rent_reimburs" placeholder="House Rent Reimb">
                            </div>
                        </div>
                    </div>

                </div>

                <div class="row">

                    <div class="col-md-3" >
                        <div class="form-group">
                            <label>Transport Reimb</label>
                            <div class="input-group mb-3">
                                <input type="text" class="form-control" name="transport_reimburs" id="transport_reimburs" placeholder="Transport Reimb">
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3" >
                        <div class="form-group">
                            <label>Special Allow</label>
                            <div class="input-group mb-3">
                                <input type="text" class="form-control" name="all_special_allowance" id="all_special_allowance" placeholder="Special Allow">
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3" >
                        <div class="form-group">
                            <label>OT Fixed Allow</label>
                            <div class="input-group mb-3">
                                <input type="text" class="form-control" name="reason" id="" placeholder="reason">
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3" >
                        <div class="form-group">
                            <label>MPhil</label>
                            <div class="input-group mb-3">
                                <input type="text" class="form-control" name="all_mphil" id="all_mphil" placeholder="MPhil">
                            </div>
                        </div>
                    </div>

                </div>

                <div class="row">

                    <div class="col-md-6" >
                        <div class="form-group">
                            <label>Total Other Constant Allowances and Reimbursements</label>
                            <div class="input-group mb-3">
                                <input type="text" class="form-control" name="other_allowances" id="other_allowances" placeholder="Total Other Constant Allowances and Reimbursements">
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6" >
                        <div class="form-group">
                            <label>Gross Pay</label>
                            <div class="input-group mb-3">
                                <input type="text" class="form-control" name="" id="" placeholder="Gross Pay">
                            </div>
                        </div>
                    </div>

                </div>

            </div>
        </div>
    </div>


    <div class="card">
        <div class="card-body">
            <h4 class="card-title">Unpaid Salaries, Other Remunerations and Allowances</h4>
            <div class="section">
                <div class="row">

                    <div class="col-md-3" >
                        <div class="form-group">
                            <label>Visiting</label>
                            <div class="input-group mb-3">
                                <input type="text" class="form-control" name="visiting" id="visiting" placeholder="Visiting">
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3" >
                        <div class="form-group">
                            <label>Examination</label>
                            <div class="input-group mb-3">
                                <input type="text" class="form-control" name="examination" id="examination" placeholder="Examination">
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3" >
                        <div class="form-group">
                            <label>H. Officers</label>
                            <div class="input-group mb-3">
                                <input type="text" class="form-control" name="house_officers" id="house_officers" placeholder="House Officers">
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3" >
                        <div class="form-group">
                            <label>FCPS</label>
                            <div class="input-group mb-3">
                                <input type="text" class="form-control" name="fcps" id="fcps" placeholder="FCPS">
                            </div>
                        </div>
                    </div>

                </div>

                <div class="row">

                    <div class="col-md-3" >
                        <div class="form-group">
                            <label>Trainee</label>
                            <div class="input-group mb-3">
                                <input type="text" class="form-control" name="trainee" id="trainee" placeholder="Trainee">
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3" >
                        <div class="form-group">
                            <label>Daily Wages</label>
                            <div class="input-group mb-3">
                                <input type="text" class="form-control" name="daily_wages" id="daily_wages" placeholder="Daily Wages">
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3" >
                        <div class="form-group">
                            <label>Over Time</label>
                            <div class="input-group mb-3">
                                <input type="text" class="form-control" name="overtime" id="overtime" placeholder="Over Time">
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3" >
                        <div class="form-group">
                            <label>Transp. Allow</label>
                            <div class="input-group mb-3">
                                <input type="text" class="form-control" name="transport_allowance" id="transport_allowance" placeholder="Transp. Allow">
                            </div>
                        </div>
                    </div>

                </div>

                <div class="row">

                    <div class="col-md-3" >
                        <div class="form-group">
                            <label>Supplementary</label>
                            <div class="input-group mb-3">
                                <input type="text" class="form-control" name="all_supp" id="all_supp" placeholder="Supplementary">
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3" >
                        <div class="form-group">
                            <label>Increment/Arrears</label>
                            <div class="input-group mb-3">
                                <input type="text" class="form-control" name="increment_arrears" id="increment_arrears" placeholder="Increment/Arrears">
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3" >
                        <div class="form-group">
                            <label>Gratuity</label>
                            <div class="input-group mb-3">
                                <input type="text" class="form-control" name="gratuity" id="gratuity" placeholder="Gratuity">
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3" >
                        <div class="form-group">
                            <label>Leave Encash</label>
                            <div class="input-group mb-3">
                                <input type="text" class="form-control" name="leave_encashment" id="leave_encashment" placeholder="Leave Encash">
                            </div>
                        </div>
                    </div>

                </div>

                <div class="row">
                    <div class="col-md-12" >
                        <div class="form-group">
                            <label>Other Allowances</label>
                            <div class="input-group mb-3">
                                <input type="text" class="form-control" name="other_allowances" id="other_allowances" placeholder="Other Allowances">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">

                    <div class="col-md-6" >
                        <div class="form-group">
                            <label>Total Salaries, Other Remunerations and Allowances</label>
                            <div class="input-group mb-3">
                                <input type="text" class="form-control" name="" id="" placeholder="Total Salaries, Other Remunerations and Allowances">
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6" >
                        <div class="form-group">
                            <label>Total Gross Including Other Remunerations</label>
                            <div class="input-group mb-3">
                                <input type="text" class="form-control" name="" id="" placeholder="Total Gross Including Other Remunerations">
                            </div>
                        </div>
                    </div>

                </div>

            </div>
        </div>
    </div>


    <div class="card">
        <div class="card-body">
            <h4 class="card-title">Deductions</h4>
            <div class="section">
                <div class="row">

                    <div class="col-md-3" >
                        <div class="form-group">
                            <label>E.O.B.I. <input type="checkbox" checked></label>
                            <div class="input-group mb-3">
                                <input type="text" class="form-control" name="eobi" id="eobi" placeholder="E.O.B.I.">
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3" >
                        <div class="form-group">
                            <label>SEESI <input type="checkbox" checked></label>
                            <div class="input-group mb-3">
                                <input type="text" class="form-control" name="sessi" id="sessi" placeholder="SEESI">
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3" >
                        <div class="form-group">
                            <label>Income Tax</label>
                            <div class="input-group mb-3">
                                <input type="text" class="form-control" name="ded_itax" id="ded_itax" placeholder="Income Tax">
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3" >
                        <div class="form-group">
                            <label>P.F. <input type="checkbox" checked></label>
                            <div class="input-group mb-3">
                                <input type="text" class="form-control" name="ded_pf" id="ded_pf" placeholder="P.F.">
                            </div>
                        </div>
                    </div>

                </div>

                <div class="row">

                    <div class="col-md-3" >
                        <div class="form-group">
                            <label>P.F. Others</label>
                            <div class="input-group mb-3">
                                <input type="text" class="form-control" name="ded_pfother" id="ded_pfother" placeholder="P.F. Others">
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3" >
                        <div class="form-group">
                            <label>Loan Recovery</label>
                            <div class="input-group mb-3">
                                <input type="text" class="form-control" name="ded_loan" id="ded_loan" placeholder="Loan Recovery">
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3" >
                        <div class="form-group">
                            <label>Home Appliances</label>
                            <div class="input-group mb-3">
                                <input type="text" class="form-control" name="" id="" placeholder="reason">
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3" >
                        <div class="form-group">
                            <label>Other Loan</label>
                            <div class="input-group mb-3">
                                <input type="text" class="form-control" name="ded_other" id="ded_other" placeholder="Other Loan">
                            </div>
                        </div>
                    </div>

                </div>

                <div class="row">

                    <div class="col-md-3" >
                        <div class="form-group">
                            <label>Adv. Salary</label>
                            <div class="input-group mb-3">
                                <input type="text" class="form-control" name="ded_advsal" id="ded_advsal" placeholder="Adv. Salary">
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3" >
                        <div class="form-group">
                            <label>Ot. Sal Deduction</label>
                            <div class="input-group mb-3">
                                <input type="text" class="form-control" name="other_salary_deduction" id="other_salary_deduction" placeholder="other_salary_deduction">
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3" >
                        <div class="form-group">
                            <label>Leave W/Out Pay</label>
                            <div class="input-group mb-3">
                                <input type="text" class="form-control" name="ded_lwop" id="ded_lwop" placeholder="Leave W/Out Pay">
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3" >
                        <div class="form-group">
                            <label>Pick & Drop</label>
                            <div class="input-group mb-3">
                                <input type="text" class="form-control" name="ded_pick_drop" id="ded_pick_drop" placeholder="Pick & Drop">
                            </div>
                        </div>
                    </div>

                </div>

                <div class="row">
                    <div class="col-md-3" >
                        <div class="form-group">
                            <label>Education Fee</label>
                            <div class="input-group mb-3">
                                <input type="text" class="form-control" name="reason" id="" placeholder="reason">
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3" >
                        <div class="form-group">
                            <label>Others</label>
                            <div class="input-group mb-3">
                                <input type="text" class="form-control" name="reason" id="" placeholder="Reason">
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3" >
                        <div class="form-group">
                            <label>Medical Insurance</label>
                            <div class="input-group mb-3">
                                <input type="text" class="form-control" name="ded_medical" id="ded_medical" placeholder="Medical Insurance">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">

                    <div class="col-md-6" >
                        <div class="form-group">
                            <label>Total Deductions</label>
                            <div class="input-group mb-3">
                                <input type="text" class="form-control" name="reason" id="" placeholder="Reason">
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6" >
                        <div class="form-group">
                            <label>Net Pay</label>
                            <div class="input-group mb-3">
                                <input type="text" class="form-control" name="reason" id="" placeholder="Reason">
                            </div>
                        </div>
                    </div>

                </div>

                <button class="btn btn-success">Save</button>

            </div>
        </div>
    </div>

@endsection
@section('script')

    <script src="{{asset('public/assets/node_modules/datatables.net/js/jquery.dataTables.min.js')}}"></script>
    <script src="{{asset('public/assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js')}}"></script>

    <script>
        $('#emp_code').on('focusout', function() {
            var emp_code = $("#emp_code").val();

            $.ajax({
                url: "{{ route('emp-payroll-information-form-post') }}",
                type: "POST",
                data: {
                    "_token": "{{ csrf_token() }}",
                    emp_id: emp_code
                },
                success: function(data) {
                   $("#emp_name").val(data.emp_name);
                   $("#basic").val(data.basic);
                   $("#all_nonprac").val(data.all_nonprac);
                   $("#all_special_allowance").val(data.all_special_allowance);
                   $("#all_orderly").val(data.all_orderly);
                   $("#all_phd").val(data.all_phd);
                   $("#all_enter").val(data.all_enter);
                   $("#all_dear").val(data.all_dear);
                   $("#all_senpost").val(data.all_senpost);
                   $("#all_opp").val(data.all_opp);


                   $("#all_convey").val(data.all_convey);
                   $("#all_additional").val(data.all_additional);
                   $("#house_rent_reimburs").val(data.house_rent_reimburs);
                   $("#transport_reimburs").val(data.transport_reimburs);
                   $("#all_special_allowance").val(data.all_special_allowance);
                   $("#all_mphil").val(data.all_mphil);
                   $("#visiting").val(data.visiting);
                   $("#examination").val(data.examination);
                   $("#house_officers").val(data.house_officers);
                   $("#fcps").val(data.fcps);
                   $("#trainee").val(data.trainee);
                   $("#daily_wages").val(data.daily_wages);
                   $("#overtime").val(data.overtime);
                   $("#transport_allowance").val(data.transport_allowance);
                   $("#all_supp").val(data.all_supp);
                   $("#increment_arrears").val(data.increment_arrears);
                   $("#gratuity").val(data.gratuity);
                   $("#leave_encashment").val(data.leave_encashment);
                   $("#other_allowances").val(data.other_allowances);


                   $("#eobi").val(data.eobi);
                   $("#sessi").val(data.sessi);
                   $("#ded_itax").val(data.ded_itax);
                   $("#ded_pf").val(data.ded_pf);
                   $("#ded_pfother").val(data.ded_pfother);
                   $("#ded_loan").val(data.ded_loan);
                   $("#ded_other").val(data.ded_other);
                   $("#ded_advsal").val(data.ded_advsal);
                   $("#other_salary_deduction").val(data.other_salary_deduction);
                   $("#ded_lwop").val(data.ded_lwop);
                   $("#ded_pick_drop").val(data.ded_pick_drop);
                   $("#ded_medical").val(data.ded_medical);
                }
            });
        });
    </script>

@endsection
