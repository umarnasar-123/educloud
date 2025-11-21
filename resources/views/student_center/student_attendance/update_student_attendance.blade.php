@extends('layout.main')
@section('title','Update Student Attendance')

@section('main')

    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->



        <div class="container-fluid" style="background-color: white;margin-top: -10px;">
            <div class="row page-titles">
                <div class="col-md-5 align-self-center">
                    <h4 class="text-themecolor">Change / Edit Individual Student Attendance</h4>
                </div>
                <div class="col-md-7 align-self-center text-right">
                    <div class="d-flex justify-content-end align-items-center">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                            <li class="breadcrumb-item active"><a href="{{url('studentcenter/studentattendance/edit')}}">Student Attendance</a>
                            <li class="breadcrumb-item active">Change / Edit Individual Student Attendance</li>
                        </ol>
                        {{--                    <button type="button" class="btn btn-info d-none d-lg-block m-l-15"><i class="fa fa-plus-circle"></i> Create New</button>--}}
                    </div>
                </div>
            </div>
        </div>


        <div class="row">
            <div class="col-12">
                @if(session()->has('success'))
{{--                    <div class="card card-body">--}}
                    <div class="alert alert-success">
                        {{ session()->get('success') }}
{{--                    </div>--}}
                    </div>
                @endif

                @if(session()->has('errors'))
{{--                        <div class="card card-body">--}}
                        <div class="alert alert-danger">
                        {{ session()->get('errors') }}
{{--                    </div>--}}
            </div>
                @endif
            </div>
        </div>


        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Change / Edit Individual Student Attendance</h4>
{{--                    <form action="{{url('studentcenter/studentattendance/edit')}}" method="post">--}}
{{--                        @csrf--}}

                    <div class="table-responsive">
                        @if($std_attendance != null)
                            <table class="table color-table primary-table">

                                <thead>
                                <tr>
{{--                                    <th>Check</th>--}}
                                    <th>S.No.</th>
                                    <th>Attend Date</th>
                                    <th>Day</th>
                                    <th>Enter By</th>
                                    <th>Hrs</th>
                                    <th>Status</th>
                                    <th colspan="2">Operations</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($std_attendance as $key => $val)
                                    <tr>

{{--                                        <td><input type="checkbox" name="r[]"></td>--}}
                                        <form action="{{url('studentcenter/update/studentattendance')}}" method="POST" enctype='multipart/form-data'>
                                            @csrf
                                        <td>{{++$key}}</td>
                                            <input type="hidden" name="sno" value="{{++$key}}">
                                        <td><input type="text" class="form-control" name="attendance_date" readonly value="{{\Carbon\Carbon::parse($val->attendance_date)->format('j F, Y')}}"></td>
                                        <td><input type="text" class="form-control" name="day_name" readonly value="{{$val->day_name}}"></td>
                                        <td><input type="text" class="form-control" name="enter_by" readonly value="{{$val->enter_by}}"></td>
                                        <td><input type="text" class="form-control" name="sessions" readonly value="{{$val->sessions}}"></td>


                                        <td>    <div class="form-group">
{{--                                                <label>Type</label>--}}
                                                <select class="form-control" name="attendance_type">
                                                    <option value="A" {{($val->attendance_status === 'A') ? 'Selected' : ''}}>A</option>
                                                    <option value="P" {{($val->attendance_status === 'P') ? 'Selected' : ''}}>P</option>
{{--                                                    <input type="text" class="form-control" name="" value="{{$val->attendance_status}}">--}}
                                                </select></div></td>


                                        <td>
                                                <input type="hidden" name="std_id" value="{{$std_id}}">
                                                <input type="hidden" name="offer_no" value="{{$offer_no}}">
                                            <input type="hidden" name="attendance_date" value="{{date('Y-m-d',strtotime($val->attendance_date))}}">
                                            <input type="submit" style="background-color: #fb9678" class="btn btn-flickr" name="submit" value="Update"> </td>
                                </form>
                                        <form action="{{url('studentcenter/delete/studentattendance')}}" method="get" enctype='multipart/form-data'>
                                            @csrf
                                            <input type="hidden" name="std_id" value="{{$std_id}}">
                                            <input type="hidden" name="offer_no" value="{{$offer_no}}">
                                            <input type="hidden" name="attendance_date" value="{{$val->attendance_date}}">
                                        <td><input type="submit" style="background-color: #fb9678" class="btn btn-flickr" value="Delete"> </td>
                                        </form>
                                    </tr>
                                @endforeach
                                @else
                                    <h6 style="color:red;">Data not found</h6>
                                @endif

                                </tbody>
                            </table>
{{--                            <input type="submit" class="form-group btn btn-primary" value="Apply Changes">--}}
{{--                            <input type="submit" class="form-group btn btn-primary" value="Delete">--}}
                    </div>
{{--                    </form>--}}
                </div>
            </div>
        </div>


        {{--    *****************************************************************************************************--}}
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
                        responsive: true,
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

                    {{--$( ".singledate2" ).datepicker({ dateFormat: 'dd-mm-yy' }).datepicker("setDate", '<?=date("d-m-Y")?>');--}}

                    $('.singledate1').daterangepicker({

                        singleDatePicker: true,
                        showDropdowns: true,
                        dateFormat: 'mm/dd/yy'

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


                // $("#btn_loading").on('click',function (){
                //
                //     alert('loading');
                //     $("#summarize_loding").submit();
                //     $("#loading_2").show();
                //
                // })

            </script>

@endsection
