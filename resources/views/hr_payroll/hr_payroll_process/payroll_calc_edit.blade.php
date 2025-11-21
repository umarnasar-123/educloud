@extends('layout.main')
@section('title','Payroll Calculation Edit')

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
            <h4 class="text-themecolor">Payroll Calculation Check and Edit</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Dashboard</a></li>
                    <li class="breadcrumb-item active">Payroll Calculation Check and Edit</li>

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
                        <h4 class="card-title">Payroll Calculation Check and Edit</h4>
                        <h6 class="card-subtitle">Search Month</h6>
                        <form method="POST" action="javascript:void(0)" id="insert">
                            @csrf
                            {{--                            <form method="POST" action="{{route('search-attendance-post')}}">--}}
                            {{--                            <input type="hidden" name="id" value="{{$id}}">--}}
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
{{--                                <div class="col-md-3">--}}
{{--                                    <label>Search Employee ID:</label>--}}
{{--                                    <div class='input-group mb-3'>--}}
{{--                                        --}}{{--                                        <input type='text' class="form-control" name="emp_id"/>--}}

{{--                                        <select id="" name="emp_id" class="form-control custom-select select2" required>--}}
{{--                                            <option value="">Choose Employee</option>--}}
{{--                                            @foreach ( $emp as $row )--}}
{{--                                                <option value="{{ $row->emp_id }}">{{ $row->emp_name }} - ({{$row->emp_id}})</option>--}}
{{--                                            @endforeach--}}
{{--                                        </select>--}}

{{--                                        <div class="input-group-append">--}}
{{--                                        <span class="input-group-text">--}}
{{--                                            <span class="ti-user"></span>--}}
{{--                                        </span>--}}
{{--                                        </div>--}}
{{--                                        @if( $errors->first('emp_id') )--}}
{{--                                            <div class="text-danger">--}}
{{--                                                {{ $errors->first('emp_id') }}--}}
{{--                                            </div>--}}
{{--                                        @endif--}}
{{--                                    </div>--}}

{{--                                </div>--}}
                                <div class="col-md-3">
                                    <div class='input-group' style="margin-top: 30px;">
                                        <button type="submit" name="submit" id="insert-button" class="btn btn-info mb-2 d-lg-block m-l-15">
                                            Search
                                        </button>
                                    </div>
                                </div>

                            </div>

                        </form>
                    </div>
{{--                    <div class="col-md-5" style="background-color: #EEEEEE;">--}}
{{--                        <h3 class="card-title" id="emp_name"></h3>--}}
{{--                        <h5 class="card-title" id="father"></h5>--}}
{{--                        <h5 class="card-title" id="desig"></h5>--}}
{{--                        <h5 class="card-title" id="campus"></h5>--}}

{{--                    </div>--}}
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
                                            <th>SNO</th>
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
                                            <th>Action</th>

                                        </tr>
                                        </thead>
                                        <tbody id="target">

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

@endsection

<?php
$startdate = date('Y/m/d', strtotime('-20 days'));
$prevous = date('Y-m-', strtotime("-1 months", strtotime($startdate))) . '-21';
$end = date('Y-m', strtotime("-0 months", strtotime($startdate))) . '-20';



$todate = date("dd-mm-yy");

//dd($todate);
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
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });
            $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass('btn btn-primary mr-1');
        });

        $(document).ready(function () {
            {{--$(".singledate1").datepicker({--}}
            {{--    dateFormat: 'dd-mm-yy',--}}
            {{--}).datepicker("setDate", '<?=$prevous?>');--}}
            {{--$( ".singledate2" ).datepicker({ dateFormat: 'dd-mm-yy' }).datepicker("setDate", '<?=date("m-d-Y")?>');--}}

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

                var _token = $('meta[name="csrf-token"]').attr('content');

                $('#example23').DataTable().destroy();

                $("#loadingIcon").show();

                $.ajax({
                    url: "{{url('/payroll-check-post')}}",
                    method: "POST",
                    data: {_token:_token, singledate1:singledate1, singledate2:singledate2},
                    success: function (result) {
                        $("#target").html(result)


                        $('#example23').DataTable({
                            responsive: false,
                            dom: 'Bfrtip',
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



        function updatePayrollRow(id,key){
            var total_worked_days_present = $('#total_worked_days_present_'+key).val();
            var total_worked_days = $('#total_worked_days_'+key).val();
            var day_absent = $('#day_absent_'+key).val();
            var extra_days = $('#extra_days_'+key).val();
            var total_leave_applied = $('#total_leave_applied_'+key).val();
            var total_working_days = $('#total_working_days_'+key).val();
            var day_off = $('#day_off_'+key).val();
            var holiday = $('#holiday_'+key).val();
            var casual_leave = $('#casual_leave_'+key).val();
            var earned_leave = $('#earned_leave_'+key).val();
            var leave_wop = $('#leave_wop_'+key).val();
            var study_leave_wop = $('#study_leave_wop_'+key).val();
            var maternity_leave_wop = $('#maternity_leave_wop_'+key).val();
            var duty_leave = $('#duty_leave_'+key).val();
            var pending_leaves = $('#pending_leaves_'+key).val();
            var total_days = $('#total_days_'+key).val();
            var gross_salary = $('#gross_salary_'+key).val();
            var per_day_salary = $('#per_day_salary_'+key).val();
            var ded_days = $('#ded_days_'+key).val();
            var deduction = $('#deduction_'+key).val();

            var singledate1 = $('.singledate1').val();
            var singledate2 = $('.singledate2').val();

            var _token = $('meta[name="csrf-token"]').attr('content');

            $("#loadingIcon").show();

            $.ajax({

                url: "{{url('/payroll-check-post-update')}}",
                method: "POST",
                data:{_token:_token,
                    total_worked_days_present:total_worked_days_present,
                    total_worked_days:total_worked_days,
                    day_absent:day_absent,
                    extra_days:extra_days,
                    total_leave_applied:total_leave_applied,
                    total_working_days:total_working_days,
                    day_off:day_off,
                    holiday:holiday,
                    casual_leave:casual_leave,
                    earned_leave:earned_leave,
                    leave_wop:leave_wop,
                    study_leave_wop:study_leave_wop,
                    maternity_leave_wop:maternity_leave_wop,
                    duty_leave:duty_leave,
                    pending_leaves:pending_leaves,
                    total_days:total_days,
                    gross_salary:gross_salary,
                    per_day_salary:per_day_salary,
                    ded_days:ded_days,
                    deduction:deduction,
                    rowid:id,
                    singledate1:singledate1,
                    singledate2:singledate2},
                success: function (result) {


                        Swal.fire("Updated!",
                            "Your data has been updated.", "success");


                    $("#target").html(result);

                    $("#loadingIcon").hide();
                }
            });
        }



    </script>

@endsection
