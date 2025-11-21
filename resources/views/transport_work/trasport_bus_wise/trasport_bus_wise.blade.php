@extends('layout.main')
@section('title','Buswise Collection ')

@section('main')

    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="container-fluid" style="background: white;margin-top: -10px;">
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">Buswise Collection </h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                    <li class="breadcrumb-item active">Buswise Collection >


                </ol>
            </div>
        </div>
    </div>
    </div>
    <br>
    <div class="col-lg-12">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title heading-blue">Bus Wise Monthly Collection Report</h4>
                <h6 style="color: maroon;"  class="card-subtitle">
                    This reports provides list of students currently enrolled in the bus.
                    <span>Note: This is an interactive report. User can extract various kinds of information based on the requirement.</span></h6>
                <div class="row">
                    <div class="col-md-12">
                        {{--                        <button type="button" class="btn btn-primary float-right" style="margin:0.5em;"><a href="{{url('create_patient_treatment')}}/{{$searchpatient}}" type="button" class="btn btn-primary float-right">Add New Treatment</a></button>--}}
                        {{--                        &nbsp;&nbsp; <button type="button" class="btn btn-primary float-right" style="margin:0.5em;"><a href="{{url('create_visit')}}/{{$searchpatient}}" type="button" class="btn btn-primary float-right">Add New Visit</a></button>--}}
{{--                        <h4 class="card-title">Search Student</h4>--}}
                        <form action="{{url('get_buswise_collection')}}" method="get">
                            @csrf
                            <div class="row">


                                <div class="col-md-2">
                                    <label>To date:</label>
                                    <div class='input-group mb-3'>
                                        <input type="date" class="form-control" name="searchstodate" id="searchstodate">

                                        {{--                                        <input type="hidden" class="form-control" name="transaction_id" id="" value="{{ $posts[0]->transaction_id }}"  readonly>--}}
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <label>From date:</label>
                                    <div class='input-group mb-3'>
                                        <input type="date" class="form-control" name="searchsfromdate" id="searchsfromdate">

                                        {{--                                        <input type="hidden" class="form-control" name="transaction_id" id="" value="{{ $posts[0]->transaction_id }}"  readonly>--}}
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
                                <button style="margin-left: 81.5rem;margin-bottom: 0.5rem;" type="button" id="export_button" class="btn btn-success btn-sm">Export</button>
                                <div class="table-responsive m-t-40">
                                    <h1>Student Information</h1>
                                    <form action="{{url('save_std_attendance')}}" method="POST">
                                        @csrf
                                        {{--                                        <input type="hidden" name="searchpatient" value="{{$searchpatient}}">--}}
                                        {{--                                        <input type="hidden" name="searchedclass" value="{{$searchedclass}}">--}}
                                        <table id="employee_data"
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
                                <th>Std Id</th>
                                <th>Student Name  </th>
                                <th>Studen Cell No</th>
                                <th>Father Cell No</th>
                                <th>Transport Name</th>
                                <th>Transport Station</th>
                                <th>Fee Amount</th>
                                <th>Transport Status</th>
                            </tr>
                            </thead>

                            <tbody>


                            @foreach( $get_active_student as $key => $val )
                                <tr>
                                    <td>{{$val->student_id}}</td>
                                    <td>{{$val->std_name}}</td>
                                    <td>{{$val->student_cell_no}}</td>
                                    <td>{{$val->father_cell_no}}</td>
                                    <td>{{$val->transport_name}}</td>
                                    <td>{{$val->transport_station}}</td>
                                    <td>{{$val->fee_amount}}</td>
                                    <td>{{$val->transport_status}}</td>
                                </tr>
                            @endforeach
                            </tbody>
                            </table>
                            </form>
                        </div>
                    </div>

                </div>

            </div>

        </div>
    </div>
    </div>
    </div>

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
    <script type="text/javascript" src="https://unpkg.com/xlsx@0.15.1/dist/xlsx.full.min.js"></script>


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
        function html_table_to_excel(type)
        {
            var data = document.getElementById('employee_data');

            var file = XLSX.utils.table_to_book(data, {sheet: "sheet1"});

            XLSX.write(file, { bookType: type, bookSST: true, type: 'base64' });

            XLSX.writeFile(file, 'Student Degree Wise.' + type);
        }


        const export_button = document.getElementById('export_button');

        export_button.addEventListener('click', () =>  {
            html_table_to_excel('xlsx');
        });
    </script>

@endsection
