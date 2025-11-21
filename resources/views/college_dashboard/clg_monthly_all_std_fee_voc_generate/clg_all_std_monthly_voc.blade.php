@extends('layout.main')
@section('title', 'Generate All Student Fee Voucher')

<style>
    .card {
        border: 1px solid #00c282;
        font: message-box;
        box-shadow: 0 0 5px #00c282;
    }
</style>

@section('main')

    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="container-fluid" style="background: white;margin-top: -10px;">
        <div class="row page-titles">
            <div class="col-md-5 align-self-center">
                <h4 class="text-themecolor">@yield('title')</h4>
            </div>
            <div class="col-md-7 align-self-center text-right">
                <div class="d-flex justify-content-end align-items-center">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item active">@yield('title')</li>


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
                        {{-- <button type="button" class="btn btn-primary float-right" style="margin:0.5em;"><a href="{{url('create_patient_treatment')}}/{{$searchpatient}}" type="button" class="btn btn-primary float-right">Add New Treatment</a></button> --}}
                        {{-- &nbsp;&nbsp; <button type="button" class="btn btn-primary float-right" style="margin:0.5em;"><a href="{{url('create_visit')}}/{{$searchpatient}}" type="button" class="btn btn-primary float-right">Add New Visit</a></button> --}}
                        <h4 class="card-title">@yield('title')</h4>
                        
                        <form action="{{ url('/clg_monthly_std_all_fee_vouchers_generate_post') }}" method="post">
                            @csrf
                            <div class="row">

                                <div class="col-md-2">
                                    <label>Class:</label>
                                    <div class='input-group mb-3'>
                                        <select name="class" class="form-control" required>
                                            <option value="">Select Class</option>
                                            <option value="1">1st Year</option>
                                            <option value="2">2nd Year</option>
                                        </select>
                                    </div>
                                    @if ($errors->first('class'))
                                        <div class="text-danger">{{ $errors->first('class') }}</div>
                                    @endif
                                </div>

                                <div class="col-md-2">
                                    <label>For Month:</label>
                                    <div class='input-group mb-3'>
                                        <input type="month" class="form-control" name="searchmonth" required
                                            id="searchmonth">
                                    </div>
                                    @if ($errors->first('searchmonth'))
                                        <div class="text-danger">{{ $errors->first('searchmonth') }}</div>
                                    @endif
                                </div>

                                <div class="col-md-2">
                                    <div class='input-group' style="margin-top: 30px;">
                                        {{--                                        <input type="hidden" name="summerizeReport" value="summerizeReport"> --}}
                                        <button type="submit" id="btn_loading" name="submit"
                                            class="btn btn-info mb-2 d-lg-block m-l-15"
                                            onClick="alert('Are you sure to generate all students vouchers')">
                                            <i class="fa fa-plus-circle pr-2"></i>Generate All Student Fee Voucher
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

    {{--    <div class="col-lg-12"> --}}
    {{--        <div class="card"> --}}
    {{--            <div class="card-body"> --}}
    {{--                <div class="row"> --}}
    {{--                    <div class="col-md-12"> --}}
    {{--                        <div class="card"> --}}
    {{--                            <div class="row"> --}}
    {{--                                <div class="col-12"> --}}
    {{--                                    @if (session()->has('success')) --}}
    {{--                                        <div class="alert alert-success"> --}}
    {{--                                            {{ session()->get('success') }} --}}
    {{--                                        </div> --}}
    {{--                                    @endif --}}

    {{--                                    @if (session()->has('errors')) --}}
    {{--                                        <div class="alert alert-danger"> --}}
    {{--                                            {{ session()->get('errors') }} --}}
    {{--                                        </div> --}}
    {{--                                    @endif --}}
    {{--                                </div> --}}
    {{--                            </div> --}}

    {{--                            <div class="card-body"> --}}
    {{--                                <h4 class="card-title"></h4> --}}
    {{--                                <h6 class="card-subtitle"></h6> --}}
    {{--                                <div class="table-responsive m-t-40"> --}}
    {{--                                    <h1>Applied Package</h1> --}}
    {{--                                    <form action="{{url('save_std_attendance')}}" method="POST"> --}}
    {{--                                        @csrf --}}
    {{--                                        --}}{{--                                        <input type="hidden" name="searchpatient" value="{{$searchpatient}}"> --}}
    {{--                                        --}}{{--                                        <input type="hidden" name="searchedclass" value="{{$searchedclass}}"> --}}
    {{--                                        <table id="example23" --}}
    {{--                                               class="display nowrap table table-hover table-striped table-bordered" --}}
    {{--                                               cellspacing="0" width="100%"> --}}
    {{--                                            <thead> --}}

    {{--                                            @if ($errors->first('leave_start')) --}}
    {{--                                                <div class="text-danger"> --}}
    {{--                                                    {{ $errors->first('leave_start') }} --}}
    {{--                                                </div> --}}
    {{--                                    @endif --}}
    {{--                                </div> --}}
    {{--                            </div> --}}
    {{--                            <tr> --}}
    {{--                                <th>Month</th> --}}
    {{--                                <th>Current Active Stds </th> --}}
    {{--                                <th>Apply On Students</th> --}}
    {{--                            </tr> --}}
    {{--                            </thead> --}}

    {{--                            <tbody> --}}


    {{--                            --}}{{--                            @foreach ($apply_package as $key => $row) --}}
    {{--                            --}}{{--                                <tr> --}}
    {{--                            --}}{{--                                    <td>{{\Carbon\Carbon::parse($row->month)->format('j F, Y')}}</td> --}}
    {{--                            --}}{{--                                    <td>{{ $row->apply_on_students }}</td> --}}
    {{--                            --}}{{--                                    <td>{{ $row->current_active_stds }}</td> --}}
    {{--                            --}}{{--                                </tr> --}}
    {{--                            --}}{{--                            @endforeach --}}
    {{--                            --}}{{--                                                        @endif --}}

    {{--                            </tbody> --}}

    {{--                            </table> --}}
    {{--                            --}}{{--                                        <input type="submit" class="form-group btn btn-primary" value="Save Attendance"> --}}
    {{--                            </form> --}}
    {{--                        </div> --}}

    {{--                        --}}{{-- ************************************Cancel Treatments************************************************************************** --}}
    {{--                        --}}{{--                        *******************************Partials Payments****************************************************** --}}


    {{--                        --}}{{--                       ************************************************************************ --}}
    {{--                    </div> --}}

    {{--                </div> --}}

    {{--            </div> --}}

    {{--        </div> --}}
    {{--    </div> --}}
    </div>
    </div>

    </div>

    </div>

    </div>

    </div>
    </div>
    </div>
    </div>
    {{--    ***************************************************************************************************** --}}
@endsection

<?php
$startdate = date('Y/m/d', strtotime('-20 days'));
$prevous = date('Y-m-', strtotime('-1 months', strtotime($startdate))) . '-21';
$end = date('Y-m', strtotime('-0 months', strtotime($startdate))) . '-20';

$todate = date('dd-mm-yy');

//dd($todate);

?>
@section('script')
    <script src="{{ asset('public/assets/node_modules/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('/public/assets/node_modules/popper/popper.min.js') }}"></script>
    <script src="{{ asset('/public/assets/node_modules/bootstrap/dist/js/bootstrap.min.js') }}"></script>


    <script src="{{ asset('public/assets/node_modules/popper/popper.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/bootstrap/dist/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/clockpicker/dist/jquery-clockpicker.min.js') }}"></script>

    <script src="{{ asset('public/assets/node_modules/icheck/icheck.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/icheck/icheck.init.js') }}"></script>

    <script src="{{ asset('public/assets/node_modules/moment/moment.js') }}"></script>
    <script
        src="{{ asset('public/assets/node_modules/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js') }}">
    </script>
    <!-- Clock Plugin JavaScript -->
    <script src="{{ asset('public/assets/node_modules/clockpicker/dist/jquery-clockpicker.min.js') }}"></script>

    <!-- Date Picker Plugin JavaScript -->
    <script src="{{ asset('public/assets/node_modules/bootstrap-datepicker/bootstrap-datepicker.min.js') }}"></script>
    <!-- Date range Plugin JavaScript -->
    <script src="{{ asset('public/assets/node_modules/timepicker/bootstrap-timepicker.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/bootstrap-daterangepicker/daterangepicker.js') }}"></script>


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
        function myFunction() {
            document.getElementById("demo").innerHTML = "Hello World";
        }

        // MAterial Date picker
        $('#mdate').bootstrapMaterialDatePicker({
            weekStart: 0,
            time: false
        });
        $('#date-format').bootstrapMaterialDatePicker({
            format: 'dddd DD MMMM YYYY - HH:mm'
        });
        $('#min-date').bootstrapMaterialDatePicker({
            format: 'DD/MM/YYYY HH:mm',
            minDate: new Date()
        });

        $(document).ready(function() {
            // responsive table

            $('#example23').DataTable({
                responsive: true,
                dom: 'Bfrtip',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });
            $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass(
                'btn btn-primary mr-1');
        });

        $(document).ready(function() {
            {{-- $(".singledate1").datepicker({ --}}
            {{--    dateFormat: 'dd-mm-yy', --}}


            {{-- }).datepicker("setDate", '<?= $prevous ?>'); --}}

            {{-- $( ".singledate2" ).datepicker({ dateFormat: 'dd-mm-yy' }).datepicker("setDate", '<?= date('d-m-Y') ?>'); --}}

            // $('.singledate1').daterangepicker({
            //
            //     singleDatePicker: true,
            //     showDropdowns: true,
            //     dateFormat: 'mm/yy'
            //
            // });
            //
            //
            // $('.singledate2').daterangepicker({
            //
            //     singleDatePicker: true,
            //     showDropdowns: true
            // });


            $('.clockpicker').clockpicker({
                donetext: 'Done',


            }).find('input').change(function() {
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
