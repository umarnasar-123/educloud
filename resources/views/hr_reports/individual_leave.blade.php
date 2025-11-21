@extends('layout.main')
@section('title','Individual Employee Leave Management')

@section('main')
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">Individual Employee Leave Management</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Dashboard</a></li>
                    <li class="breadcrumb-item active">Employee Leave Management</li>

                </ol>
            </div>
        </div>
    </div>

    <div class="col-lg-12">
        <div class="card">
            <div class="card-body" style="margin-top: -5px;">
                <div class="row">
                    <div class="col-md-12">
                        <h4 class="card-title">Search Employee</h4>
{{--                        <h6 class="card-subtitle">Search Month</h6>--}}
                        <form method="POST" action="{{route('individual-leaves')}}">
                            @csrf
                            <div class="row">
                                <div class="col-md-8" >


                                    @if (isset($employee))
                                        <div style="width: 100%;">
                                            <div style="width: 12%; float: left; margin-right: 1%;">
                                                <img style="border: 2px solid #CCC; border-radius: 8px;"
                                                     src="{{ @getimagesize(url('/public/profile_images/' . $employee->emp_id . '.jpg')) ? url('/public/profile_images/' . $employee->emp_id . '.jpg') : asset('/public/profile_images/avatar.png') }}"
                                                     class="img-fluid">
                                            </div>
                                            <div style="overflow: hidden;">
                                                <div class="d-flex align-items-center">
                                                    <div style="color: rgb(0 128 0); font-size: 25px; font-weight: 600;">
                                                        {{ $employee->emp_name ? $employee->emp_name . ' ' : '' }}
                                                        {{ $e_status }}

                                                        {{   (isset($employee->father_name) ?
                                                            str_replace(['w/o', 'W/o', 'wife of', 'W/O', 'S/O', 'D/O', 'D/o'], '', $employee->father_name) : '')}}
                                                    </div>
                                                </div>
                                                <div style="color: rgb(0 128 0);font-weight: 400;">
                                                    <b style="font-size: 16px;">{{ '(' . $employee->emp_id . ')' }}</b>
                                                </div>
                                                <div style="font-weight: 400; color: black;">
                                                    <b style="font-size: 15px;">
                                                        {{ isset($employee->designation->designation) ? $employee->designation->designation : '' }} {{(isset($employee->designation) ? '-' : '' )}}
                                                        @if (isset($employee->emp_status))
                                                            {{ (isset($employee->emp_status) ? '(' :'' ) . $employee->emp_status . (isset($employee->emp_status) ? ')' :'' ) }}
                                                        @endif
                                                    </b>
                                                </div>
                                                <div style="font-weight: 400; color: black; padding: 0px;">
                                                    <b style="font-size: 15px;">
                                                        {{ $employee->project ? $employee->project->project . (isset($employee->faculty->faculty_short_name) ? ' -' :'' ) .(isset($employee->faculty->faculty_short_name) ? '(' :'' ) . (isset($employee->faculty->faculty_short_name) ? $employee->faculty->faculty_short_name :'' ) . (isset($employee->faculty->faculty_short_name) ? ')' :'' ).(isset($employee->department->department_name) ? '-' : '' ) : '' }}
                                                        @if (isset($employee->department->department_name))
                                                            {{ $employee->department->department_name }}
                                                        @endif
                                                    </b>
                                                </div>
                                            </div>
                                        </div>
                                    @endif

                                </div>
                                <div class="col-md-4">
                                    <label>Choose Employee:</label>
                                    <div class='input-group mb-3'>
                                        <select id="emp" name="emp_id" class="form-control custom-select select2" required>
                                            <option value="">Choose Employee</option>
                                            @foreach ( $employees as $emp )
                                                <option value="{{ $emp->emp_id }}" @if(isset($input['emp_id'])){{ ($emp->emp_id == $input['emp_id']) ? 'selected' : '' }}@endif>{{ $emp->emp_name }} - ({{$emp->project_short_name}}) - ({{$emp->emp_id}})</option>
                                            @endforeach
                                        </select>
                                        <input type="hidden" name="individualLeave" value="individualLeave">
                                        <button type="submit" class="btn btn-info d-lg-block"><i
                                                class="fa fa-plus-circle" style="margin-left: -2px;"></i>Search
                                        </button>
                                    </div>
                                </div>



                            </div>
                        </form>
                    </div>
                    {{--<div class="col-md-4">

                        <a  href="{{route('attendance-Sheet-Last-Month')}}" target="_blank" class="btn btn-info d-none d-lg-block m-l-15"><i class="fa fa-plus-circle"></i>Last Month Attendance Sheet</a>


                    </div>--}}


                </div>

            </div>
        </div>
    </div>
    @if(isset($leaveBalance->casual_leave))
    <div class="col-lg-12">
        <div class="card">
            <div class="card-body p-b-0">
                <h4 class="card-title">Employee Leave Management</h4>
                {{--                <h6 class="card-subtitle">Use default tab with class <code>customtab</code></h6> </div>--}}
                <!-- Nav tabs -->

                <ul class="nav nav-tabs customtab" role="tablist">
                    <li class="nav-item"> <a class="nav-link active" data-toggle="tab" href="#LeavesBalance" role="tab"><span class="hidden-sm-up"><i class="ti-home"></i></span> <span class="hidden-xs-down">Leave Balance</span></a> </li>
                    <li class="nav-item"> <a class="nav-link" data-toggle="tab" href="#LeaveDetail" role="tab"><span class="hidden-sm-up"><i class="ti-user"></i></span> <span class="hidden-xs-down">Leave Detail</span></a> </li>
                    <li class="nav-item"> <a class="nav-link" data-toggle="tab" href="#OtherLeaves" role="tab"><span class="hidden-sm-up"><i class="ti-email"></i></span> <span class="hidden-xs-down">Other Leave</span></a> </li>
                    <li class="nav-item"> <a class="nav-link" data-toggle="tab" href="#RejectedLeaves" role="tab"><span class="hidden-sm-up"><i class="ti-email"></i></span> <span class="hidden-xs-down">Rejected Leave</span></a> </li>
                    <li class="nav-item"> <a class="nav-link" data-toggle="tab" href="#LeaveHistory" role="tab"><span class="hidden-sm-up"><i class="ti-email"></i></span> <span class="hidden-xs-down">Leave History</span></a> </li>
                </ul>
                <!-- Tab panes -->
                <div class="tab-content">
                    <div class="tab-pane active" id="LeavesBalance" role="tabpanel">
                        <div class="p-20">
                            <h3>Leave Balance</h3>
                            <p>
                            <table class="table color-bordered-table success-bordered-table">
                                <thead>
                                <tr>
                                    <th>Casual Leave</th>
                                    <th>Earned Leave</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr>
                                    <td>@if(isset($leaveBalance->casual_leave)){{$leaveBalance->casual_leave}}@endif</td>
                                    <td>@if(isset($leaveBalance->earned_leave)){{$leaveBalance->earned_leave}}@endif</td>
                                </tr>
                                </tbody>
                            </table>
                            </p>
                        </div>
                    </div>
                    <div class="tab-pane  p-20" id="LeaveDetail" role="tabpanel">
                        <div class="p-20">
                            <h3>Leave Detail</h3>
                            <p>
                            <table class="table color-bordered-table success-bordered-table">
                                <thead>
                                <tr>
                                    <th>Year</th>
                                    <th>Casual Leave Entitled</th>
                                    <th>Earned Leave Entitled</th>
                                    <th>Casual Leave Availed</th>
                                    <th>Earned Leave Availed</th>
                                    <th>Leave Adjustment</th>
                                    <th>L.Entitlement</th>
                                    <th>L.Availed</th>
                                </tr>
                                </thead>
                                <tbody>

                                @foreach($leaveHistory as $lh)
                                    <tr>
                                        <td>{{$lh[0]->yr}}</td>
                                        <td>{{array_sum(array_column($lh, 'casual_leave_entitled'))}}</td>
                                        <td>{{array_sum(array_column($lh, 'earned_leave_entitled'))}}</td>
                                        <td>{{array_sum(array_column($lh, 'casual_leave_availed'))}}</td>
                                        <td>{{array_sum(array_column($lh, 'earned_leave_availed'))}}</td>
                                        <td>{{array_sum(array_column($lh, 'leave_adjustment'))}}</td>
                                        <td></td>
                                        <td><a href="{{url('/individual/leaves/'.$emp_id.'/'.$lh[0]->yr)}}" target="_blank" class="btn btn-warning  d-sm-block m-l-15" class="model_img img-responsive">View</a></td>
                                    </tr>
                                @endforeach

                                {{--@foreach($leaveDetail as $row)
                                <tr>
                                    <td>{{$row->yr}}</td>
                                    <td></td>
                                    <td></td>
                                    <td>{{$row->casual}}</td>
                                    <td>{{$row->earned}}</td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                </tr>
                                @endforeach--}}

                                </tbody>
                            </table>
                            </p>
                        </div>
                    </div>
                    <div class="tab-pane p-20" id="OtherLeaves" role="tabpanel">
                        <div class="p-20">
                            <h3>Other Leave</h3>
                            <p>
                            <table class="table color-bordered-table success-bordered-table">
                                <thead>
                                <tr>
                                    <th>LeaveFromDate</th>
                                    <th>LeaveToDate</th>
                                    <th>Maternity LWP</th>
                                    <th>Maternity LWOP</th>
                                    <th>Study LWP</th>
                                    <th>Study LWOP</th>
                                    <th>Leave LWOP</th>
                                    <th>Hajj Leave</th>
                                    <th>Leave Encashment</th>
                                    <th>Sabbatical Leave</th>
                                    <th>Iddat Leave</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($otherLeaves as $ol)
                                    @if( $ol->maternity_leave_wp != null || $ol->maternity_leave_wop != null || $ol->study_leave_wp != null || $ol->study_leave_wop != null || $ol->leave_without_pay != null || $ol->hajj_leave != null || $ol->leave_encashment != null || $ol->sabbatical_leave != null || $ol->iddat_leave != null )
                                <tr>
                                    <td>{{date('d-M-y',strtotime($ol->leave_from_date))}}</td>
                                    <td>{{date('d-M-y',strtotime($ol->leave_to_date))}}</td>
                                    <td>{{$ol->maternity_leave_wp}}</td>
                                    <td>{{$ol->maternity_leave_wop}}</td>
                                    <td>{{$ol->study_leave_wp}}</td>
                                    <td>{{$ol->study_leave_wop}}</td>
                                    <td>{{$ol->leave_without_pay}}</td>
                                    <td>{{$ol->hajj_leave}}</td>
                                    <td>{{$ol->leave_encashment}}</td>
                                    <td>{{$ol->sabbatical_leave}}</td>
                                    <td>{{$ol->iddat_leave}}</td>
                                </tr>
                                    @endif
                                @endforeach
                                </tbody>
                            </table>
                            </p>
                        </div>
                    </div>
                    <div class="tab-pane p-20" id="RejectedLeaves" role="tabpanel">
                        <div class="p-20">
                            <h3>Rejected Leave</h3>
                            <p>
                                No Data Found
                            </p>
                        </div>
                    </div>
                    <div class="tab-pane p-20" id="LeaveHistory" role="tabpanel">
                        <div class="p-20">
                            <h3>Leave History</h3>
                            <p>
                            <table class="table color-bordered-table success-bordered-table">
                                <thead>
                                <tr>
                                    <th>Year</th>
                                    <th>Casual Leave Entitled</th>
                                    <th>Earned Leave Entitled</th>
                                    <th>Casual Leave Availed</th>
                                    <th>Earned Leave Availed</th>
                                    <th>Leave Adjustment</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($leaveHistory as $lh)
                                    <tr>
                                    <td>{{$lh[0]->yr}}</td>
                                    <td>{{array_sum(array_column($lh, 'casual_leave_entitled'))}}</td>
                                    <td>{{array_sum(array_column($lh, 'earned_leave_entitled'))}}</td>
                                    <td>{{array_sum(array_column($lh, 'casual_leave_availed'))}}</td>
                                    <td>{{array_sum(array_column($lh, 'earned_leave_availed'))}}</td>
                                    <td>{{array_sum(array_column($lh, 'leave_adjustment'))}}</td>
                                </tr>
                                @endforeach
                                </tbody>
                            </table>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @endif

@endsection
{{--@section('script')--}}

{{--    <script src="{{asset('public/assets/node_modules/datatables.net/js/jquery.dataTables.min.js')}}"></script>--}}
{{--    <script src="{{asset('public/assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js')}}"></script>--}}
{{--    <script> $('#myTable').DataTable({--}}
{{--            responsive: true,--}}
{{--            //scrollX: true--}}
{{--        });</script>--}}

{{--@endsection--}}

<?php
$startdate= date('Y/m/d', strtotime('-20 days'));
$prevous = date('Y-m-', strtotime("-1 months", strtotime($startdate))) . '-21';
$end= date('Y-m', strtotime("-0 months", strtotime($startdate))) . '-20';



$todate=date("dd-mm-yy");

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
    <script>

        // MAterial Date picker
        $('#mdate').bootstrapMaterialDatePicker({weekStart: 0, time: false});
        $('#date-format').bootstrapMaterialDatePicker({format: 'dddd DD MMMM YYYY - HH:mm'});
        $('#min-date').bootstrapMaterialDatePicker({format: 'DD/MM/YYYY HH:mm', minDate: new Date()});


function checkLeaves(year, empId){
    $("#dataYear").val(year);
}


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
                console.log(this.value);
            });

        });





    </script>


@endsection
