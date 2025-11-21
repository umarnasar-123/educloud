@extends('layout.main')
@section('title','Post Student Voucher')

@section('main')

    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="container-fluid" style="background-color: white;margin-top: -10px;">
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">Post Student Voucher</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home Student Voucher</a></li>
                    <li class="breadcrumb-item active">Search Studenti</li>
                </ol>
            </div>
        </div>
    </div>
</div>
    <br>
    <div class="col-lg-12">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-12">
                        {{--                        <button type="button" class="btn btn-primary float-right" style="margin:0.5em;"><a href="{{url('create_patient_treatment')}}/{{$searchpatient}}" type="button" class="btn btn-primary float-right">Add New Treatment</a></button>--}}
                        {{--                        &nbsp;&nbsp; <button type="button" class="btn btn-primary float-right" style="margin:0.5em;"><a href="{{url('create_visit')}}/{{$searchpatient}}" type="button" class="btn btn-primary float-right">Add New Visit</a></button>--}}
                        <h4 class="card-title">Post Student Voucher</h4>
                        <form action="{{url('post_transport_voucher')}}" method="get">
                            <div class="row">



                                <div class="col-md-2">
                                    <label>Voucher No:</label>
                                    <div class='input-group mb-3'>
                                        <input type="text" class="form-control" name="searchcoucher_no" id="searchcoucher_no">
                                    </div>
                                </div>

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
{{--                            <div class="row">--}}

{{--                                <div class="col-md-4">--}}
{{--                                    <div class='input-group' style="margin-top: 30px;">--}}
{{--                                        --}}{{--                                        <input type="hidden" name="summerizeReport" value="summerizeReport">--}}
{{--                                        <button type="submit" id="btn_loading" name="submit" class="btn btn-info mb-2 d-lg-block m-l-15">--}}
{{--                                            <i--}}
{{--                                                class="fa fa-plus-circle"></i>Search--}}
{{--                                        </button>--}}
{{--                                    </div>--}}
{{--                                </div>--}}

{{--                            </div>--}}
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
                                    <h1>Student Posted Voucher</h1>
                                    <form action="{{url('save_std_attendance')}}" method="POST">
                                        @csrf
                                        {{--                                        <input type="hidden" name="searchpatient" value="{{$searchpatient}}">--}}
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
                                <th>Transaction ID</th>
                                <th>Narration</th>
                                <th>Student ID </th>
                                <th>Account </th>
                                <th>Dr</th>
                                <th>Cr </th>
                            </tr>
                            </thead>

                            <tbody>


                            @foreach( $transaction_detail_id as $key => $row )
<tr>
                                <td>{{ $row->transaction_id }}</td>
                                <td>{{ $row->detail_narration }}</td>
                                <td>{{ $row->student_id }}</td>
                                <td>{{ $title }}</td>
                                <td>{{ $row->dr }}</td>
                                <td>{{ $row->cr }}</td>
</tr>
                            @endforeach
{{--                            @endif--}}


                            </tbody>


                            </table>
                            {{--                                        <input type="submit" class="form-group btn btn-primary" value="Save Attendance">--}}
                            </form>
                        </div>


        {{--************************************Cancel Treatments**************************************************************************--}}
        {{--                        *******************************Partials Payments******************************************************--}}




        {{--                       ************************************************************************--}}
    </div>

    </div>

    </div>

    </div>
    </div>
    </div>
    </div>
{{--*****************************SERACH VOUCHER HISTORY*******************************************************************--}}
    <div class="col-lg-12">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-12">
                        {{--                        <button type="button" class="btn btn-primary float-right" style="margin:0.5em;"><a href="{{url('create_patient_treatment')}}/{{$searchpatient}}" type="button" class="btn btn-primary float-right">Add New Treatment</a></button>--}}
                        {{--                        &nbsp;&nbsp; <button type="button" class="btn btn-primary float-right" style="margin:0.5em;"><a href="{{url('create_visit')}}/{{$searchpatient}}" type="button" class="btn btn-primary float-right">Add New Visit</a></button>--}}
                        <h4 class="card-title">Get Student Voucher History</h4>
                        <form action="{{url('get_std_voucher_history')}}" method="get">
                            <div class="row">



                                <div class="col-md-2">
                                    <label>Voucher No:</label>
                                    <div class='input-group mb-3'>
                                        <input type="number" class="form-control" required  name="searchcoucher_no4" id="searchcoucher_no4">
                                    </div>
                                </div>

                                <div class="col-md-2">
                                    <div class='input-group' style="margin-top: 30px;">
                                        {{--                                        <input type="hidden" name="summerizeReport" value="summerizeReport">--}}
                                        <button type="submit" id="btn_loading" name="submit" class="btn btn-info mb-2 d-lg-block m-l-15">
                                            <i
                                                class="fa fa-plus-circle"></i>Search
                                        </button>
                                    </div>
                                </div>


                            </div>
{{--                            <div class="row">--}}

{{--                                <div class="col-md-2">--}}
{{--                                    <div class='input-group' style="margin-top: 30px;">--}}
{{--                                        --}}{{--                                        <input type="hidden" name="summerizeReport" value="summerizeReport">--}}
{{--                                        <button type="submit" id="btn_loading" name="submit" class="btn btn-info mb-2 d-lg-block m-l-15">--}}
{{--                                            <i--}}
{{--                                                class="fa fa-plus-circle"></i>Search--}}
{{--                                        </button>--}}
{{--                                    </div>--}}
{{--                                </div>--}}

{{--                            </div>--}}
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
                                    <h1>Student  Voucher History</h1>
                                    <form action="{{url('save_std_attendance')}}" method="POST">
                                        @csrf
                                        {{--                                        <input type="hidden" name="searchpatient" value="{{$searchpatient}}">--}}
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
                                <th>Entry Date</th>
                                <th>Voucher No</th>
                                <th>Issue Date</th>
                                <th>Due Date </th>
                                <th>Student ID</th>
                                <th>Account </th>
                                <th>Status</th>
                                <th>Amount</th>
                                <th>Trans ID</th>
                                <th>Trans Date</th>
                            </tr>
                            </thead>

                            <tbody>


                            @foreach( $voucher_history as $key => $row )

                                <tr>
                                    <td>{{\Carbon\Carbon::parse($row->entry_date)->format('j F, Y')}}</td>
                                    <td>{{$row->voucher_no}}</td>
                                    <td>{{ \Carbon\Carbon::parse($row->issue_date)->format('j F, Y') }}</td>
                                    <td>{{ \Carbon\Carbon::parse($row->due_date)->format('j F, Y') }}</td>
                                    <td>{{ $row->student_id }}</td>
                                    <td>{{ $row->ledger_type }}</td>
                                    <td>{{ $row->status }}</td>
                                    <td>{{$row->amount}}</td>

{{--                                    <td>--</td>--}}

                                        <td>{{ $row->transaction_id ?? '--'}}</td>
                                    <td>{{ \Carbon\Carbon::parse($row->transaction_date)->format('j F, Y') ?? '--'}}</td>

{{--                                    <td>--</td>--}}

                                </tr>
                            @endforeach
                            {{--                            @endif--}}


                            </tbody>


                            </table>
                            {{--                                        <input type="submit" class="form-group btn btn-primary" value="Save Attendance">--}}
                            </form>
                        </div>


                        {{--************************************Cancel Treatments**************************************************************************--}}
                        {{--                        *******************************Partials Payments******************************************************--}}




                        {{--                       ************************************************************************--}}
                    </div>

                </div>

            </div>

        </div>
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
