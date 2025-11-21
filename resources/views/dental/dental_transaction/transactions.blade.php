@extends('layout.main')
@section('title','Student Attendance')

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
        <style>
            .modal-content {
                position: relative;
                display: flex;
                flex-direction: column;
                width: 170%;
                pointer-events: auto;
                background-color: #fff;
                background-clip: padding-box;
                border: 1px solid rgba(0,0,0,.2);
                border-radius: 0.3rem;
                outline: 0;
            }
        </style>
    </head>
    <body>

    </body>
    </html>



    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">Patient detail</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('clg_dashboard')}}">College Dashboard</a></li>
                    <li class="breadcrumb-item active">Patient detail</li>


                </ol>
            </div>
        </div>
    </div>

    <div class="col-lg-12">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-12">
{{--                        <button type="button" class="btn btn-primary float-right"><a href="{{url('dental_create_hospital_treatment')}}" type="button" class="btn btn-primary float-right">Add New Treatment</a></button>--}}
                        <h4 class="card-title">Transaction detail</h4>
                        <form action="{{url('get_transaction_detail')}}" method="get">
                            <div class="row">



                                <div class="col-md-4">
                                    <label>Transaction Id:</label>
                                    <div class='input-group mb-3'>
                                        <input type="text" class="form-control" name="searchtransactions" id="searchtransactions">

{{--                                        <input type="hidden" class="form-control" name="transaction_id" id="" value="{{ $posts[0]->transaction_id }}"  readonly>--}}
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
                                    <h1>Paid Treatments</h1>
                                &nbsp;    <button class="btn btn-primary float-right"><a href="{{url('delete_transaction_detail')}}" type="button" class="btn btn-primary float-right">delete</a></button>
                                    <form action="{{url('update_transaction_detail')}}" method="POST">
                                        @csrf

                                        {{--                                        <input type="hidden" name="searchedclass" value="{{$searchedclass}}">--}}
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
                                <th>transaction id </th>
                                <th>transaction date</th>
                                <th>treatment </th>
                                <th>rate_type </th>
                                <th>qty </th>
                                <th>amount</th>
                                <th>total </th>
                                <th>discount </th>
                                <th>net </th>
                                <th>paid </th>
                                <th>balance </th>
                            </tr>
                            </thead>

                            <tbody>


                            @foreach( $posts as $key => $val )
                                <tr>
{{--                                    <input type="hidden" name="transverse" value="{{$posts[0]->transaction_id}}">--}}
                                    <input type="hidden" class="form-control" name="searchtransactions" id="searchtransactions">
                                    <td><input type="hidden" class="form-control" name="transaction_id" id="" value="{{ $val->transaction_id }}"  readonly><a href="{{url('get_transaction_report')}}/{{$val->transaction_id}}" target="_blank">{{ $val->transaction_id }}</a></td>
                                    <td><input type="text" class="form-control" name="transaction_date" id="" value="{{ $val->transaction_date }}" readonly></td>
                                    <td>
{{--                                        <input type="text" class="form-control" name="treatment" id="" value="{{ $val->treatment }}"></td>--}}
                                    <select class=" custom-select form-control " id="treatment" name="doctor_id"
                                            required>
                                        <option value="0">- Select -</option>
                                    @foreach($departments as $department)
                                     <option value="{{$department->treatment_id}}"> {{$department->treatment_name}}
                                      </option>
                                       @endforeach

                                    </select>
                                    <td>
{{--                                        <input type="text" class="form-control" name="rate_type" id="" value="{{ $val->rate_type }}">--}}
                                        <select class=" custom-select form-control " id="" name="rate_type"
                                                required>


                                            <option value="Regular">Regular</option>
                                            <option value="Fast Track">Fast Track</option>
                                            <option value="Executive">Executive</option>
                                        </select>
                                    </td>
                                    <td><input type="text" class="form-control" name="qty" id="" value="{{ $val->qty }}"></td>
                                    <td><input type="text" class="form-control" name="amount" id="" value="{{ $val->amount }}" readonly></td>
                                    <td><input type="text" class="form-control" name="t_amount" id="" value="{{ $val->amount }}" readonly></td>
                                    <td><input type="text" class="form-control" name="discount" id="" value="{{ $val->discount }}"></td>
                                    <td><input type="text" class="form-control" name="net" id="" value="{{ $val->net }}" readonly></td>
                                    <td><input type="text" class="form-control" name="paid" id="" value="{{ $val->paid }}"></td>
                                    <td><input type="text" class="form-control" name="balance" id="" value="{{ $val->balance }}" readonly></td>
                                    <input type="hidden" class="form-control" name="patient_id" id="" value="{{ $val->patient_id }}">
                                    <input type="hidden" class="form-control" name="patient_visit_id" id="" value="{{ $val->patient_visit_id }}">
                                    <input type="hidden" class="form-control" name="narration" id="" value="{{ $val->narration }}">
                                    <input type="hidden" class="form-control" name="department_id" id="" value="{{ $val->department_id }}">
                                    <input type="hidden" class="form-control" name="entry_date" id="" value="{{ $val->entry_date }}">
                                    <input type="hidden" class="form-control" name="entry_user" id="" value="{{ $val->entry_user }}">
                                    <input type="hidden" class="form-control" name="status" id="" value="{{ $val->status }}">
                                    <input type="hidden" class="form-control" name="status_change_by" id="" value="{{ $val->status_change_by }}">
{{--                                    <input type="hidden" class="form-control" name="return_amount" id="" value="{{ $val->return_amount == null ? '' : $val->return_amount}}">--}}
                                </tr>
                            @endforeach
                            {{--@endif--}}


                            </tbody>


                            </table>
                            <input type="submit" class="form-group btn btn-primary" value="Apply Changes">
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
