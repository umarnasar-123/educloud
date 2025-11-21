@extends('layout.main')
@section('title','Collection Report')

@section('main')

    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Document</title>

    </head>
    <body>

    </body>
    </html>



    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">Collection detail</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('get_ptient_detail')}}">Patient Dashboard</a></li>
                    <li class="breadcrumb-item active">Collection detail</li>


                </ol>
            </div>
        </div>
    </div>

    <div class="col-lg-12">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-12">
                        <button type="button" class="btn btn-primary float-right"><a href="{{url('dental_create_hospital_treatment')}}" type="button" class="btn btn-primary float-right">Add New Treatment</a></button>
                        <h4 class="card-title">Patient detail</h4>
                        <form action="{{url('get_date')}}" method="get">
                            <div class="row">



                                <div class="col-md-4">
                                    <label>From Date:</label>
                                    <div class='input-group mb-3'>
                                        <input type="date" class="form-control" name="searchfromdates" id="searchfromdates">


                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <label>To Date:</label>
                                    <div class='input-group mb-3'>
                                        <input type="date" class="form-control" name="searchtodates" id="searchtodates">


                                    </div>
                                </div>

                            </div>
                            <div class="row">

                                <div class="col-md-4">
                                    <div class='input-group' style="margin-top: 30px;">
                                        {{--                                        <input type="hidden" name="summerizeReport" value="summerizeReport">--}}
                                        <button type="submit" id="btn_loading" name="submit" class="btn btn-info mb-2 d-lg-block m-l-15">
                                            <i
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

    <div class="col-lg-12">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="row">
                                <div class="col-12">
                                    @if(session()->has('success'))
                                        <div class="alert alert-success">
                                            {{ session()->get('success') }}
                                        </div>
                                    @endif

                                    @if(session()->has('errors'))
                                        <div class="alert alert-danger">
                                            {{ session()->get('errors') }}
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <div class="card-body">
                                <h4 class="card-title"></h4>
                                <h6 class="card-subtitle"></h6>
                                <div class="table-responsive m-t-40">

                                    <form action="{{url('save_std_attendance')}}" method="POST">
                                        @csrf
                                        {{--                                        <input type="hidden" name="searchpatient" value="{{$searchpatient}}">--}}
                                        {{--                                        <input type="hidden" name="searchedclass" value="{{$searchedclass}}">--}}
                                        <div class="form-group">
                                            <span><label class="float-right">{{$vall}}</label>&nbsp;&nbsp;&nbsp;&nbsp;</span>

                                            <label style="" class="float-right"><b>Total Paid Amount :</b></label>
                                            {{--                                <input type="text " readonly class="" value="{{$vall}}">--}}

                                        </div>
                                        <h3>Collection Summary</h3>
                                        <table id="example23"
                                               class="display nowrap table table-hover table-striped table-bordered"
                                               cellspacing="0" width="100%">
                                            <thead>

                                            @if( $errors->first('leave_start') )
                                                <div class="text-danger">
                                                    {{ $errors->first('leave_start') }}
                                                </div>
                                    @endif
                                </div>
                            </div>

                            <tr>

                                <th>Rate Type  </th>
                                <th>Qty	 </th>
                                <th>Date</th>
                                <th>Total Amount </th>
                                <th>Discount </th>
                                <th>Net</th>
                                <th>Paid  </th>
                                <th>Balance </th>
                            </tr>
                            </thead>

                            <tbody>


                            @foreach( $collection as $key => $val )
                                <tr>

                                    <td>{{ $val->rate_type }}</td>
                                    <td>{{ $val->qty }}</td>
                                    <td>{{ date('d-M-Y',strtotime($val->transaction_date ))}}</td>
                                    <td>{{ $val->total_amount }}</td>
                                    <td>{{ $val->discount }}</td>
                                    <td>{{ $val->net }}</td>
                                    <td>{{ $val->paid }}</td>
                                    <td>{{ $val->balance }}</td>

                                </tr>
                            @endforeach
                            {{--@end    if--}}


                            </tbody>


                            </table>


                            <br><br>
                            <div class="form-group">
                                <span><label class="float-right">{{$vall4}}</label>&nbsp;&nbsp;&nbsp;&nbsp;</span>

                                <label style="" class="float-right"><b>Total Collection Detail Amount :</b></label>
                                {{--                                <input type="text " readonly class="" value="{{$vall}}">--}}

                            </div>
                            <h1>Collection Detail</h1>
                            <table id="example231"
                                   class="display nowrap table table-hover table-striped table-bordered"
                                   cellspacing="0" width="100%">
                                <thead>

                                @if( $errors->first('leave_start') )
                                    <div class="text-danger">
                                        {{ $errors->first('leave_start') }}
                                    </div>
                            @endif
                        </div>
                    </div>
                    <tr>
                        <th>Transaction ID   </th>
                        <th>Entry By  </th>
                        <th>Patient Id	 </th>
                        <th>Treatment </th>
                        <th>Doctor Name</th>
                        <th>Qty	 </th>
                        <th>Date	 </th>
                        <th>Amount</th>
                        <th>Total  </th>
                        <th>Discount </th>
                        <th>Net </th>
                        <th>Paid </th>
                        <th>Balance </th>
                    </tr>
                    </thead>

                    <tbody>


                    @foreach( $collection_details as $key => $val )
                        <tr>
                            <td>{{ $val->transaction_id }}</td>
                            <td>{{ $val->entry_by == null ? $val->entry_by_registeration : $val->entry_by}}</td>
                            <td>{{$val->patient_id}}</td>
                            <td>{{ $val->treatment }}</td>
                            <td>{{ $val->doctor_name }}</td>
                            <td>{{ $val->qty }}</td>
                            <td>{{ date('d-M-Y',strtotime($val->transaction_date)) }}</td>
                            <td>{{ $val->total_amount }}</td>
                            <td>{{ $val->total_amount }}</td>
                            <td>{{ $val->discount }}</td>
                            <td>{{ $val->net }}</td>
                            <td>{{ $val->paid }}</td>
                            <td>{{ $val->balance }}</td>
                        </tr>
                    @endforeach
                    {{--@endif--}}


                    </tbody>


                    </table>


                    <br><br>
                    <div class="form-group">
                        <span><label class="float-right">{{$vall6}}</label>&nbsp;&nbsp;&nbsp;&nbsp;</span>

                        <label style="" class="float-right"><b>Total Other Expense Amount :</b></label>
                        {{--                                <input type="text " readonly class="" value="{{$vall}}">--}}

                    </div>
                    <h1>Daily Other Expense </h1>
                    <table id="example238"
                           class="display nowrap table table-hover table-striped table-bordered"
                           cellspacing="0" width="100%">
                        <thead>

                        @if( $errors->first('leave_start') )
                            <div class="text-danger">
                                {{ $errors->first('leave_start') }}
                            </div>
                    @endif
                </div>
            </div>
            <tr>
                <th>Expense Name</th>
                <th>Expense Description   </th>
                <th>Expense Amount	 </th>
                <th>Transaction Date </th>
                <th>Transaction status	 </th>

            </tr>
            </thead>

            <tbody>


            @foreach( $other_expenses as $key => $val )
                <tr>
                    <td>{{ $val->expense_name }}</td>
                    <td>{{ $val->expense_description }}</td>
                    <td>{{ $val->expense_amount }}</td>
                    <td>{{ $val->transaction_date }}</td>
                    <td>{{ $val->ttransaction_status }}</td>

                </tr>
            @endforeach
            {{--@endif--}}


            </tbody>


            </table>

            {{--                            <input type="submit" class="form-group btn btn-primary" value="Save Attendance">--}}
            </form>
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
                responsive: true,
                dom: 'Bfrtip',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });
            $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass('btn btn-primary mr-1');
        });
        $(document).ready(function () {
            // responsive table

            $('#example231').DataTable({
                responsive: true,
                dom: 'Bfrtip',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });
            $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass('btn btn-primary mr-1');
        });
        $(document).ready(function () {
            // responsive table

            $('#example238').DataTable({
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
