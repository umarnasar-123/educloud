@extends('layout.main')
@section('title','Posted Data Project Wise')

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
            <h4 class="text-themecolor">Posted Data Project Wise</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Dashboard</a></li>
                    <li class="breadcrumb-item active">Posted Data Project Wise</li>

                </ol>
            </div>
        </div>
    </div>

    <div id="loadingIcon" style="position: fixed;padding: 0;margin: 0px auto;top: 0;left: 0;width: 100%;height: 100%;background: rgba(0, 0, 0, 0.5);z-index: 99; text-align: center; display: none">
        <img src="{{asset('/public/loading_icon/grey_style.gif')}}" width="10%" style="position: relative;top: 50%;-ms-transform: translateY(-50%);    transform: translateY(-50%);">
    </div>

    <div class="col-lg-12">
        <div class="card">
            <div class="card-body">
                <div class="row">

                    <div class="col-md-7">
                        <h4 class="card-title">Posted Data Project Wise</h4>
                        <h6 class="card-subtitle">Search Month</h6>
                        <form method="GET" action="{{route('get-posted-data-project-wise')}}">
                            @csrf

                            <div class="row">
                                <div class="col-md-3">
                                    <label>Start Date:</label>
                                    <div class='input-group mb-3'>
                                        <input type='text' class="form-control singledate1" name="start_date"/>
                                        <div class="input-group-append">
                                        <span class="input-group-text">
                                            <span class="ti-calendar"></span>
                                        </span>
                                        </div>
                                        @if( $errors->first('start_date') )
                                            <div class="text-danger">
                                                {{ $errors->first('start_date') }}
                                            </div>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <label>End Date:</label>
                                    <div class='input-group mb-3'>
                                        <input type='text' class="form-control singledate2" name="end_date"/>
                                        <div class="input-group-append">
                                        <span class="input-group-text">
                                            <span class="ti-calendar"></span>
                                        </span>
                                        </div>
                                        @if( $errors->first('end_date') )
                                            <div class="text-danger">
                                                {{ $errors->first('end_date') }}
                                            </div>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <label>Project:</label>
                                    <div class='input-group mb-3'>
                                        <select class=" custom-select form-control" id="project_id" name="project_id">
                                            <option value="">--- Choose ---</option>
                                            @foreach($project as $item)
                                                <option value="{{$item->project_id}}" {{  ( $item->project_id == request('project_id')) ? 'selected' : ''}}>{{$item->project}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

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
                                <h4 class="card-title"></h4>
                                <h6 class="card-subtitle"></h6>
                                <div class="table-responsive m-t-40">
                                    <table id="example23"
                                           class="display wrap table table-hover table-striped table-bordered"
                                           cellspacing="0" width="100%">
                                        <thead>
                                        <tr>
                                            <th>EMP ID</th>
                                            <th>GRADE</th>
                                            <th>EXEMPT</th>
                                            <th>NAME</th>
                                            <th>DESIGNATION</th>
                                            <th>DEPARTMENT</th>
                                            <th>FACULTY</th>
                                            <th>PROJECT ID</th>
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
                                            <th>GROSS SALARY</th>
                                            <th>PER DAY SALARY</th>
                                            <th>DED DAYS</th>
                                            <th>DEDUCTION</th>
                                            <th>SALARY MONTH</th>
                                            <th>BASIC</th>
                                            <th>MEDICAL</th>
                                            <th>HOUSE RENT</th>
                                            <th>UTILITY</th>
                                            <th>ALL NON PRAC</th>
                                            <th>ALL ORDERLY</th>
                                            <th>ALL ENTER</th>
                                            <th>ALL SEN POST</th>
                                            <th>ALL OTHER</th>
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
                                            <th>VISITING</th>
                                            <th>EXAMINATION</th>
                                            <th>HOUSE OFFICERS</th>
                                            <th>FCPS</th>
                                            <th>TRAINEE</th>
                                            <th>DAILY WAGES</th>
                                            <th>OVERTIME</th>
                                            <th>TRANSPORT ALLOWANCE</th>
                                            <th>ALL SUPP</th>
                                            <th>OTHER ALLOWANCES</th>
                                            <th>DED ITAX</th>
                                            <th>PF EMPCONT</th>
                                            <th>PF LOAN DED</th>
                                            <th>OF OTHER DED</th>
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
                                            <th>TAX RATE</th>
                                            <th>YEARLY TAX</th>
                                            <th>TAX CREDIT AMOUNT</th>
                                            <th>TAX REBATE AMOUNT</th>
                                            <th>CUMULATIVE TAX DED</th>
                                            <th>MONTHLY TAX</th>
                                            <th>Action</th>

                                        </tr>
                                        </thead>
                                        <tbody id="target">
                                        @if(isset($record))

                                            @foreach ($record as $row)
                                                <tr>
                                                    <td>{{$row->emp_id}}</td>
                                                    <td>{{$row->grade}}</td>
                                                    <td>{{$row->exempt}}</td>
                                                    <td>{{$row->emp_name}}</td>
                                                    <td>{{$row->desig}}</td>
                                                    <td>{{$row->depart}}</td>
                                                    <td>{{$row->faculty}}</td>
                                                    <td>{{$row->project_id}}</td>
                                                    <td>{{$row->total_worked_days_present}}</td>
                                                    <td>{{$row->total_worked_days}}</td>
                                                    <td>{{$row->day_absent}}</td>
                                                    <td>{{$row->extra_days}}</td>
                                                    <td>{{$row->total_leave_applied}}</td>
                                                    <td>{{$row->total_working_days}}</td>
                                                    <td>{{$row->day_off}}</td>
                                                    <td>{{$row->holiday}}</td>
                                                    <td>{{$row->casual_leave}}</td>
                                                    <td>{{$row->earned_leave}}</td>
                                                    <td>{{$row->leave_wop}}</td>
                                                    <td>{{$row->study_leave_wop}}</td>
                                                    <td>{{$row->maternity_leave_wop}}</td>
                                                    <td>{{$row->duty_leave}}</td>
                                                    <td>{{$row->pending_leaves}}</td>
                                                    <td>{{$row->total_days}}</td>
                                                    <td>{{$row->gross_salary}}</td>
                                                    <td>{{$row->per_day_salary}}</td>
                                                    <td>{{$row->ded_days}}</td>
                                                    <td>{{$row->deduction}}</td>
                                                    <td>{{$row->salary_month}}</td>
                                                    <td>{{$row->basic}}</td>
                                                    <td>{{$row->medical}}</td>
                                                    <td>{{$row->house_rent}}</td>
                                                    <td>{{$row->utility}}</td>
                                                    <td>{{$row->all_non_prac}}</td>
                                                    <td>{{$row->all_orderly}}</td>
                                                    <td>{{$row->all_enter}}</td>
                                                    <td>{{$row->all_sen_post}}</td>
                                                    <td>{{$row->all_other}}</td>
                                                    <td>{{$row->all_phd}}</td>
                                                    <td>{{$row->all_dear}}</td>
                                                    <td>{{$row->opportunity}}</td>
                                                    <td>{{$row->actual_gross}}</td>
                                                    <td>{{$row->all_convey}}</td>
                                                    <td>{{$row->transport_reimburs}}</td>
                                                    <td>{{$row->all_transp}}</td>
                                                    <td>{{$row->all_special_allowance}}</td>
                                                    <td>{{$row->all_additional}}</td>
                                                    <td>{{$row->all_other_fixed_allow}}</td>
                                                    <td>{{$row->house_rent_reimburs}}</td>
                                                    <td>{{$row->all_mphil}}</td>
                                                    <td>{{$row->total_constant_allowances}}</td>
                                                    <td>{{$row->visiting}}</td>
                                                    <td>{{$row->examination}}</td>
                                                    <td>{{$row->house_officers}}</td>
                                                    <td>{{$row->fcps}}</td>
                                                    <td>{{$row->trainee}}</td>
                                                    <td>{{$row->daily_wages}}</td>
                                                    <td>{{$row->overtime}}</td>
                                                    <td>{{$row->transport_allowance}}</td>
                                                    <td>{{$row->all_supp}}</td>
                                                    <td>{{$row->other_allowances}}</td>
                                                    <td>{{$row->ded_itax}}</td>
                                                    <td>{{$row->pf_empcont}}</td>
                                                    <td>{{$row->pf_loan_ded}}</td>
                                                    <td>{{$row->of_other_ded}}</td>
                                                    <td>{{$row->other_loan_ded}}</td>
                                                    <td>{{$row->advance_sal}}</td>
                                                    <td>{{$row->other_salary_ded}}</td>
                                                    <td>{{$row->lwop}}</td>
                                                    <td>{{$row->ded_pick_drop}}</td>
                                                    <td>{{$row->educational_fee}}</td>
                                                    <td>{{$row->others_ded}}</td>
                                                    <td>{{$row->medical_insur}}</td>
                                                    <td>{{$row->total_deductions}}</td>
                                                    <td>{{$row->net_salary}}</td>
                                                    <td>{{$row->tax_rate}}</td>
                                                    <td>{{$row->yearly_tax}}</td>
                                                    <td>{{$row->tax_credit_amount}}</td>
                                                    <td>{{$row->tax_rebate_amount}}</td>
                                                    <td>{{$row->cumulative_tax_ded}}</td>
                                                    <td>{{$row->monthly_tax}}</td>
                                                    <td><button type="button" class="btn btn-primary update-button">update</button></td>
                                                </tr>
                                            @endforeach

                                        @endif
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                        </div>

                    </div>

                </div>
            </div>
        </div>
    </div>



    {{--<tr>
        <td><input type="text" name="emp_id" value="{{$row->emp_id}}" readonly></td>
        <td>{{$row->grade}}</td>
        <td>{{$row->exempt}}</td>
        <td>{{$row->emp_name}}</td>
        <td>{{$row->desig}}</td>
        <td>{{$row->depart}}</td>
        <td>{{$row->faculty}}</td>
        <td>{{$row->project_id}}</td>
        <td><input type="text" name="total_worked_days_present" value="{{$row->total_worked_days_present}}"></td>
        <td><input type="text" name="total_worked_days" value="{{$row->total_worked_days}}"></td>
        <td><input type="text" name="day_absent" value="{{$row->day_absent}}"></td>
        <td><input type="text" name="extra_days" value="{{$row->extra_days}}"></td>
        <td><input type="text" name="total_leave_applied" value="{{$row->total_leave_applied}}"></td>
        <td><input type="text" name="total_working_days" value="{{$row->total_working_days}}"></td>
        <td><input type="text" name="day_off" value="{{$row->day_off}}"></td>
        <td><input type="text" name="holiday" value="{{$row->holiday}}"></td>
        <td><input type="text" name="casual_leave" value="{{$row->casual_leave}}"></td>
        <td><input type="text" name="earned_leave" value="{{$row->earned_leave}}"></td>
        <td><input type="text" name="leave_wop" value="{{$row->leave_wop}}"></td>
        <td><input type="text" name="study_leave_wop" value="{{$row->study_leave_wop}}"></td>
        <td><input type="text" name="maternity_leave_wop" value="{{$row->maternity_leave_wop}}"></td>
        <td><input type="text" name="duty_leave" value="{{$row->duty_leave}}"></td>
        <td><input type="text" name="pending_leaves" value="{{$row->pending_leaves}}"></td>
        <td><input type="text" name="total_days" value="{{$row->total_days}}"></td>
        <td><input type="text" name="gross_salary" value="{{$row->gross_salary}}"></td>
        <td><input type="text" name="per_day_salary" value="{{$row->per_day_salary}}"></td>
        <td><input type="text" name="ded_days" value="{{$row->ded_days}}"></td>
        <td><input type="text" name="deduction" value="{{$row->deduction}}"></td>
        <td><input type="text" name="salary_month" value="{{$row->salary_month}}"></td>
        <td><input type="text" name="basic" value="{{$row->basic}}"></td>
        <td><input type="text" name="medical" value="{{$row->medical}}"></td>
        <td><input type="text" name="house_rent" value="{{$row->house_rent}}"></td>
        <td><input type="text" name="utility" value="{{$row->utility}}"></td>
        <td><input type="text" name="all_non_prac" value="{{$row->all_non_prac}}"></td>
        <td><input type="text" name="all_orderly" value="{{$row->all_orderly}}"></td>
        <td><input type="text" name="all_enter" value="{{$row->all_enter}}"></td>
        <td><input type="text" name="all_sen_post" value="{{$row->all_sen_post}}"></td>
        <td><input type="text" name="all_other" value="{{$row->all_other}}"></td>
        <td><input type="text" name="all_phd" value="{{$row->all_phd}}"></td>
        <td><input type="text" name="all_dear" value="{{$row->all_dear}}"></td>
        <td><input type="text" name="opportunity" value="{{$row->opportunity}}"></td>
        <td><input type="text" name="actual_gross" value="{{$row->actual_gross}}"></td>
        <td><input type="text" name="all_convey" value="{{$row->all_convey}}"></td>
        <td><input type="text" name="transport_reimburs" value="{{$row->transport_reimburs}}"></td>
        <td><input type="text" name="all_transp" value="{{$row->all_transp}}"></td>
        <td><input type="text" name="all_special_allowance" value="{{$row->all_special_allowance}}"></td>
        <td><input type="text" name="all_additional" value="{{$row->all_additional}}"></td>
        <td><input type="text" name="all_other_fixed_allow" value="{{$row->all_other_fixed_allow}}"></td>
        <td><input type="text" name="house_rent_reimburs" value="{{$row->house_rent_reimburs}}"></td>
        <td><input type="text" name="all_mphil" value="{{$row->all_mphil}}"></td>
        <td><input type="text" name="total_constant_allowances" value="{{$row->total_constant_allowances}}"></td>
        <td><input type="text" name="visiting" value="{{$row->visiting}}"></td>
        <td><input type="text" name="examination" value="{{$row->examination}}"></td>
        <td><input type="text" name="house_officers" value="{{$row->house_officers}}"></td>
        <td><input type="text" name="fcps" value="{{$row->fcps}}"></td>
        <td><input type="text" name="trainee" value="{{$row->trainee}}"></td>
        <td><input type="text" name="daily_wages" value="{{$row->daily_wages}}"></td>
        <td><input type="text" name="overtime" value="{{$row->overtime}}"></td>
        <td><input type="text" name="transport_allowance" value="{{$row->transport_allowance}}"></td>
        <td><input type="text" name="all_supp" value="{{$row->all_supp}}"></td>
        <td><input type="text" name="other_allowances" value="{{$row->other_allowances}}"></td>
        <td><input type="text" name="ded_itax" value="{{$row->ded_itax}}"></td>
        <td><input type="text" name="pf_empcont" value="{{$row->pf_empcont}}"></td>
        <td><input type="text" name="pf_loan_ded" value="{{$row->pf_loan_ded}}"></td>
        <td><input type="text" name="of_other_ded" value="{{$row->of_other_ded}}"></td>
        <td><input type="text" name="other_loan_ded" value="{{$row->other_loan_ded}}"></td>
        <td><input type="text" name="advance_sal" value="{{$row->advance_sal}}"></td>
        <td><input type="text" name="other_salary_ded" value="{{$row->other_salary_ded}}"></td>
        <td><input type="text" name="lwop" value="{{$row->lwop}}"></td>
        <td><input type="text" name="ded_pick_drop" value="{{$row->ded_pick_drop}}"></td>
        <td><input type="text" name="educational_fee" value="{{$row->educational_fee}}"></td>
        <td><input type="text" name="others_ded" value="{{$row->others_ded}}"></td>
        <td><input type="text" name="medical_insur" value="{{$row->medical_insur}}"></td>
        <td><input type="text" name="total_deductions" value="{{$row->total_deductions}}"></td>
        <td><input type="text" name="net_salary" value="{{$row->net_salary}}"></td>
        <td><input type="text" name="tax_rate" value="{{$row->tax_rate}}"></td>
        <td><input type="text" name="yearly_tax" value="{{$row->yearly_tax}}"></td>
        <td><input type="text" name="tax_credit_amount" value="{{$row->tax_credit_amount}}"></td>
        <td><input type="text" name="tax_rebate_amount" value="{{$row->tax_rebate_amount}}"></td>
        <td><input type="text" name="cumulative_tax_ded" value="{{$row->cumulative_tax_ded}}"></td>
        <td><input type="text" name="monthly_tax" value="{{$row->monthly_tax}}"></td>
        <td><button type="button" class="btn btn-primary update-button">update</button></td>
    </tr>--}}

@endsection

<?php
$startdate = date('Y/m/d', strtotime('-20 days'));
$prevous = date('Y-m-', strtotime("-1 months", strtotime($startdate))) . '-21';
$end = date('Y-m', strtotime("-0 months", strtotime($startdate))) . '-20';

$todate = date("dd-mm-yy");

?>
@section('script')
    <script src="{{asset('public/assets/node_modules/datatables.net/js/jquery.dataTables.min.js')}}"></script>
    <script src="{{asset('public/assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js')}}"></script>
    <script src="{{asset('/public/assets/node_modules/popper/popper.min.js')}}"></script>
    <script src="{{asset('/public/assets/node_modules/bootstrap/dist/js/bootstrap.min.js')}}"></script>


    <script src="{{asset('public/assets/node_modules/popper/popper.min.js')}}"></script>
    <script src="{{asset('public/assets/node_modules/bootstrap/dist/js/bootstrap.min.js')}}"></script>
    <script src="{{asset('public/assets/node_modules/clockpicker/dist/jquery-clockpicker.min.js')}}"></script>

    <script src="{{asset('public/assets/node_modules/icheck/icheck.min.js')}}"></script>
    <script src="{{asset('public/assets/node_modules/icheck/icheck.init.js')}}"></script>

    <script src="{{asset('public/assets/node_modules/moment/moment.js')}}"></script>
    <script
        src="{{asset('public/assets/node_modules/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js')}}"></script>
    <!-- Clock Plugin JavaScript -->
    <script src="{{asset('public/assets/node_modules/clockpicker/dist/jquery-clockpicker.min.js')}}"></script>

    <!-- Date Picker Plugin JavaScript -->
    <script src="{{asset('public/assets/node_modules/bootstrap-datepicker/bootstrap-datepicker.min.js')}}"></script>
    <!-- Date range Plugin JavaScript -->
    <script src="{{asset('public/assets/node_modules/timepicker/bootstrap-timepicker.min.js')}}"></script>
    <script src="{{asset('public/assets/node_modules/bootstrap-daterangepicker/daterangepicker.js')}}"></script>


    <!-- start - This is for export functionality only -->
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.flash.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.print.min.js"></script>
    <!-- end - This is for export functionality only -->


    <script>

        // MAterial Date picker
        $('#mdate').bootstrapMaterialDatePicker({weekStart: 0, time: false});
        $('#date-format').bootstrapMaterialDatePicker({format: 'dddd DD MMMM YYYY - HH:mm'});
        $('#min-date').bootstrapMaterialDatePicker({format: 'DD/MM/YYYY HH:mm', minDate: new Date()});

        $(document).ready(function () {
            // responsive table

            $('#example23').DataTable({
                responsive: false,
                dom: 'Bfrtip',
                lengthMenu : [[50, "All", 25, 100], [50, "All", 25, 100]],
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });
            $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass('btn btn-primary mr-1');
        });

        $(document).ready(function () {

            $('.singledate1').daterangepicker({
                singleDatePicker: true,
                showDropdowns: true,
                dateFormat: 'dd-mm-yy'
            });


            $('.singledate2').daterangepicker({
                singleDatePicker: true,
                showDropdowns: true
            });


            $('.clockpicker').clockpicker({
                donetext: 'Done',


            }).find('input').change(function () {
                //console.log(this.value);
            });


            $('#insert-button').click(function (){

                var singledate1 = $('.singledate1').val();
                var singledate2 = $('.singledate2').val();
                var project_id = $('#project_id').val();

                var _token = $('meta[name="csrf-token"]').attr('content');

                $('#example23').DataTable().destroy();

                $("#loadingIcon").show();

                $.ajax({
                    url: "{{route('get-posted-data-project-wise')}}",
                    method: "POST",
                    data: {_token:_token, singledate1:singledate1, singledate2:singledate2, project_id:project_id},
                    success: function (result) {
                        $("#target").html(result)

                        $('#example23').DataTable({
                            responsive: false,
                            dom: 'Bfrtip',
                            lengthMenu : [[100, "All", 50, 25], [100, "All", 50, 25]],
                            buttons: [
                                'copy', 'csv', 'excel', 'pdf', 'print'
                            ]
                        });
                        $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass('btn btn-primary mr-1');

                        $("#loadingIcon").hide();

                    }
                });
            });


        });


    </script>

    <script>
        $(document).ready(function() {
            $('.update-button').on('click', function() {
                var $row = $(this).closest('tr');

                var data = {
                    emp_id: $row.find('input[name="emp_id"]').val(),
                   // total_worked_days_present: $row.find('input[name="total_worked_days_present"]').val(),
                    //total_worked_days: $row.find('input[name="total_worked_days"]').val(),
                    day_absent: $row.find('input[name="day_absent"]').val(),
                    extra_days: $row.find('input[name="extra_days"]').val(),
                    total_leave_applied: $row.find('input[name="total_leave_applied"]').val(),
                    total_working_days: $row.find('input[name="total_working_days"]').val(),
                    day_off: $row.find('input[name="day_off"]').val(),
                    holiday: $row.find('input[name="holiday"]').val(),
                    casual_leave: $row.find('input[name="casual_leave"]').val(),
                    earned_leave: $row.find('input[name="earned_leave"]').val(),
                    leave_wop: $row.find('input[name="leave_wop"]').val(),
                    study_leave_wop: $row.find('input[name="study_leave_wop"]').val(),
                    maternity_leave_wop: $row.find('input[name="maternity_leave_wop"]').val(),
                    duty_leave: $row.find('input[name="duty_leave"]').val(),
                    pending_leaves: $row.find('input[name="pending_leaves"]').val(),
                    total_days: $row.find('input[name="total_days"]').val(),
                    gross_salary: $row.find('input[name="gross_salary"]').val(),
                    per_day_salary: $row.find('input[name="per_day_salary"]').val(),
                    ded_days: $row.find('input[name="ded_days"]').val(),
                    deduction: $row.find('input[name="deduction"]').val(),
                    salary_month: $row.find('input[name="salary_month"]').val(),
                    basic: $row.find('input[name="basic"]').val(),
                    medical: $row.find('input[name="medical"]').val(),
                    house_rent: $row.find('input[name="house_rent"]').val(),
                    utility: $row.find('input[name="utility"]').val(),
                    all_non_prac: $row.find('input[name="all_non_prac"]').val(),
                    all_orderly: $row.find('input[name="all_orderly"]').val(),
                    all_enter: $row.find('input[name="all_enter"]').val(),
                    all_sen_post: $row.find('input[name="all_sen_post"]').val(),
                    all_other: $row.find('input[name="all_other"]').val(),
                    all_phd: $row.find('input[name="all_phd"]').val(),
                    all_dear: $row.find('input[name="all_dear"]').val(),
                    opportunity: $row.find('input[name="opportunity"]').val(),
                    actual_gross: $row.find('input[name="actual_gross"]').val(),
                    all_convey: $row.find('input[name="all_convey"]').val(),
                    transport_reimburs: $row.find('input[name="transport_reimburs"]').val(),
                    all_transp: $row.find('input[name="all_transp"]').val(),
                    all_special_allowance: $row.find('input[name="all_special_allowance"]').val(),
                    all_additional: $row.find('input[name="all_additional"]').val(),
                    all_other_fixed_allow: $row.find('input[name="all_other_fixed_allow"]').val(),
                    house_rent_reimburs: $row.find('input[name="house_rent_reimburs"]').val(),
                    all_mphil: $row.find('input[name="all_mphil"]').val(),
                    total_constant_allowances: $row.find('input[name="total_constant_allowances"]').val(),
                    visiting: $row.find('input[name="visiting"]').val(),
                    examination: $row.find('input[name="examination"]').val(),
                    house_officers: $row.find('input[name="house_officers"]').val(),
                    fcps: $row.find('input[name="fcps"]').val(),
                    trainee: $row.find('input[name="trainee"]').val(),
                    daily_wages: $row.find('input[name="daily_wages"]').val(),
                    overtime: $row.find('input[name="overtime"]').val(),
                    transport_allowance: $row.find('input[name="transport_allowance"]').val(),
                    all_supp: $row.find('input[name="all_supp"]').val(),
                    other_allowances: $row.find('input[name="other_allowances"]').val(),
                    ded_itax: $row.find('input[name="ded_itax"]').val(),
                    pf_empcont: $row.find('input[name="pf_empcont"]').val(),
                    pf_loan_ded: $row.find('input[name="pf_loan_ded"]').val(),
                    of_other_ded: $row.find('input[name="of_other_ded"]').val(),
                    other_loan_ded: $row.find('input[name="other_loan_ded"]').val(),
                    advance_sal: $row.find('input[name="advance_sal"]').val(),
                    other_salary_ded: $row.find('input[name="other_salary_ded"]').val(),
                    lwop: $row.find('input[name="lwop"]').val(),
                    ded_pick_drop: $row.find('input[name="ded_pick_drop"]').val(),
                    educational_fee: $row.find('input[name="educational_fee"]').val(),
                    others_ded: $row.find('input[name="others_ded"]').val(),
                    medical_insur: $row.find('input[name="medical_insur"]').val(),
                    total_deductions: $row.find('input[name="total_deductions"]').val(),
                    net_salary: $row.find('input[name="net_salary"]').val(),
                    tax_rate: $row.find('input[name="tax_rate"]').val(),
                    yearly_tax: $row.find('input[name="yearly_tax"]').val(),
                    tax_credit_amount: $row.find('input[name="tax_credit_amount"]').val(),
                    tax_rebate_amount: $row.find('input[name="tax_rebate_amount"]').val(),
                    cumulative_tax_ded: $row.find('input[name="cumulative_tax_ded"]').val(),
                    monthly_tax: $row.find('input[name="monthly_tax"]').val()
                };

                var csrfToken = $('meta[name="csrf-token"]').attr('content');

                console.log(data);
                $.ajax({
                    url: '/get/posted/data/project/wise/post', // Update with your actual URL endpoint
                    method: 'POST',
                    data: data,
                    headers: {
                        'X-CSRF-Token': csrfToken
                    },
                    success: function(response) {
                        // Handle success
                        alert('Record updated successfully');
                    },
                    error: function(xhr, status, error) {
                        // Handle error
                        alert('Error updating record');
                    }
                });
            });
        });
    </script>

@endsection
