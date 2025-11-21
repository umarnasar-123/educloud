@extends('layout.main')
@section('title','Attendance Sheet')

@section('main')
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">Attendance Sheet</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Dashboard</a></li>
                    <li class="breadcrumb-item active">Attendance Sheet</li>

                </ol>
            </div>
        </div>
    </div>
    {{--    <div class="card">--}}
    {{--        <div class="card-body">--}}
    {{--            <h4 class="card-title">Attendance Sheet</h4>--}}
    {{--            <h6 class="card-subtitle">Data table example</h6>--}}
    {{--            <div class="table-responsive m-t-40">--}}
    {{--                <table id="myTable" class="table table-bordered table-striped">--}}
    {{--                    <thead>--}}
    {{--                    <tr>--}}
    {{--                        <th>S.No</th>--}}
    {{--                        <th>Emp ID</th>--}}
    {{--                        <th>Name</th>--}}
    {{--                        <th>Designation</th>--}}
    {{--                        <th>Department</th>--}}
    {{--                        <th>Start Date</th>--}}
    {{--                        <th>End Date</th>--}}
    {{--                        <th>Leave Type</th>--}}
    {{--                        <th>No of Leaves</th>--}}


    {{--                    </tr>--}}
    {{--                    </thead>--}}
    {{--                    <tbody>--}}


    {{--                        @foreach($attendance_sheet as $key => $val)--}}
    {{--               <tr>--}}
    {{--                        <td>1</td>--}}
    {{--                        <td>1005211</td>--}}
    {{--                        <td>syed m waleed</td>--}}
    {{--                        <td>Team Lead</td>--}}
    {{--                        <td>Systems</td>--}}
    {{--                        <td>25-06-2022</td>--}}
    {{--                        <td>27-06-2022</td>--}}
    {{--                        <td>Casual</td>--}}
    {{--                        <td>3</td>--}}
    {{--                        <td>24-06-2022</td>--}}
    {{--                        <td>Due to fever</td>--}}
    {{--                        <td><div class=" label label-table label-success">Approved</div></td>--}}
    {{--                        <td>Kindly approve</td>--}}
    {{--                        <td><div class=" label label-table label-success">Approved</div></td>--}}
    {{--                        <td>Kindly approve</td>--}}
    {{--                        <td><div class=" label label-table label-success">Approved</div></td>--}}
    {{--                        <td>Kindly approve</td>--}}
    {{--                        <td>waleed</td>--}}
    {{--                        <td>waleed</td>--}}
    {{--                    </tr>--}}

    {{--@endforeach--}}




    {{--                    </tbody>--}}
    {{--                </table>--}}
    {{--            </div>--}}
    {{--        </div>--}}
    {{--    </div>--}}



    <div class="col-lg-12">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-9">
                        <h4 class="card-title">Search Attendance</h4>
                        <h6 class="card-subtitle">Search Month</h6>
                        <form method="POST" action="{{route('attendance-Sheet-naimat-begum-post')}}">
                            {{--                            <form method="POST" action="{{route('search-attendance-post')}}">--}}
                            @csrf
                            {{--                            <input type="hidden" name="id" value="{{$id}}">--}}
                            <div class="row">
                                <div class="col-md-4">
                                    <label>Start Date:</label>
                                    <div class='input-group mb-3'>
                                        <input type='text' class="form-control singledate1" required name="start_date"/>
                                        <div class="input-group-append">
                                        <span class="input-group-text">
                                            <span class="ti-calendar"></span>
                                        </span>
                                        </div>
                                        @if( $errors->first('leave_start') )
                                            <div class="text-danger">
                                                {{ $errors->first('leave_start') }}
                                            </div>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <label>End Date:</label>
                                    <div class='input-group mb-3'>
                                        <input type='text' class="form-control singledate2" required name="end_date"/>
                                        <div class="input-group-append">
                                        <span class="input-group-text">
                                            <span class="ti-calendar"></span>
                                        </span>
                                        </div>
                                        @if( $errors->first('leave_end') )
                                            <div class="text-danger">
                                                {{ $errors->first('leave_end') }}
                                            </div>
                                        @endif
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class='input-group' style="margin-top: 30px;">
                                        <button type="submit" class="btn btn-info mb-2 d-lg-block m-l-15"><i
                                                class="fa fa-plus-circle"></i>Search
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
                console.log(this.value);
            });

        });





    </script>


@endsection
