@extends('layout.main')
@section('title', 'College Fee Summarizes Reports')

<style>
    .card {
        border: 1px solid #00c282;
        font: message-box;
        box-shadow: 0 0 5px #00c282;
    }

    thead tr th {
        font-weight: 700 !important;
        font-size: 18px;
    }
</style>

@section('main')

    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">@yield('title')</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ url('/clg_std_create_fee') }}"
                            style="font-weight: 700;color:red;">Create Student Voucher</a></li>
                    <li class="breadcrumb-item active">@yield('title')</li>

                </ol>
            </div>
        </div>
    </div>

    <div class="col-lg-12">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-12">
                        <h4 class="card-title">@yield('title')</h4>
                        <h6 class="card-subtitle">Search Month</h6>
                        <form method="GET" action="{{ route('/college/report/search') }}" id="summarize_loding">
                            {{--                            <form method="POST" action="{{route('search-attendance-post')}}"> --}}
                            {{--                            <input type="hidden" name="id" value="{{$id}}"> --}}
                            <div class="row">
                                <div class="col-md-4">
                                    <label>Start Date:</label>
                                    <div class='input-group mb-3'>
                                        <input type='date' class="form-control" value="{{ $date_start }}"
                                            name="start_date" />
                                        <div class="input-group-append">

                                        </div>
                                        @if ($errors->first('leave_start'))
                                            <div class="text-danger">
                                                {{ $errors->first('leave_start') }}
                                            </div>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <label>End Date:</label>
                                    <div class='input-group mb-3'>
                                        <input type='date' class="form-control" value="{{ $date_end }}"
                                            name="end_date" />
                                        <div class="input-group-append">

                                        </div>
                                        @if ($errors->first('leave_start'))
                                            <div class="text-danger">
                                                {{ $errors->first('leave_start') }}
                                            </div>
                                        @endif
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <label>Class:</label>
                                    <div class='input-group mb-3'>
                                        <select class="custom-select form-control " id="project" name="class">
                                            <option value="">--- Choose ---</option>
                                            <option value="1"{{ $cls == '1' ? "selected='true'" : '' }}>First Year
                                            </option>
                                            <option value="2"{{ $cls == '2' ? "selected='true'" : '' }}>Second Year
                                            </option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <label>Program:</label>
                                    <div class='input-group mb-3'>
                                        <select class=" custom-select form-control " id="faculty" name="program">
                                            <option value="">--- Choose ---</option>
                                            @foreach ($program as $key => $programs)
                                                <option value="{{ $programs->id }}"
                                                    {{ $programs->id == $prgrm ? "selected='true'" : '' }}>
                                                    {{ $programs->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <label>Gr No:</label>
                                    <div class='input-group mb-3'>
                                        <input type="text" name="grno" placeholder="Gr No"
                                            value="{{ $gr }}" class="form-control">
                                    </div>
                                </div>
                            </div>
                            <div class="row">

                                <div class="col-md-4">
                                    <div class='input-group' style="margin-top: 30px;">
                                        {{--                                        <input type="hidden" name="summerizeReport" value="summerizeReport"> --}}
                                        <button type="submit" id="btn_loading" name="submit"
                                            class="btn btn-info mb-2 d-lg-block m-l-15">
                                            <i class="fa fa-plus-circle pr-2"></i>Search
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
                        {{--                <div id="loading_2" style="display: none;"><img src="{{asset('/public/loading_icon/Loading_2.gif')}}"> </div> --}}
                        <div class="card-body">
                            <h4 class="card-title"></h4>
                            <h6 class="card-subtitle"></h6>
                            <div class="table-responsive m-t-40">
                                <table id="example23" class="display nowrap table table-hover table-striped table-bordered"
                                    cellspacing="0" width="100%">
                                    <thead class="bg-success">
                                        <tr>
                                            <th>S.No.</th>
                                            <th>Student ID</th>
                                            <th>Student Name</th>
                                            <th>Student Class</th>
                                            <th>Fee Total Outstanding</th>
                                            <th>Fee Receive Outstanding</th>
                                            <th>Balance</th>
                                            <th>Fee Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($query as $key => $queries)
                                            <tr>
                                                <td>{{ ++$key }}</td>
                                                <td>{{ $queries->std_id }}</td>
                                                <td>{{ $queries->name }}</td>
                                                <td>{{ $queries->class == 1 ? 'First Year' : 'Second Year' }}</td>
                                                <td>{{ number_format($queries->total_outstanding) }}</td>
                                                {{-- <td>{{$queries->receive_outstanding == '' ? '0' : $queries->receive_outstanding}}</td> --}}
                                                <td>
                                                    @php
                                                        $clg_std_fees = DB::select(
                                                            "select DISTINCT clg_student_outstandings.voucher_no
                                                    from clg_student_outstandings
                                                    where clg_student_outstandings.std_id ='" .
                                                                $queries->std_id .
                                                                "' order by clg_student_outstandings.voucher_no desc",
                                                        );

                                                        $p_balance_total = 0;
                                                        $receive_outstanding_total = 0;
                                                        $total_outstanding_total = 0;
                                                        foreach ($clg_std_fees as $key => $value) {
                                                            $total_outstanding_total += DB::table(
                                                                'clg_student_outstandings',
                                                            )
                                                                ->where('voucher_no', $value->voucher_no)
                                                                ->sum('total_outstanding');
                                                            $data = DB::table('clg_student_outstandings')
                                                                ->where('voucher_no', $value->voucher_no)
                                                                ->first();
                                                            $receive_outstanding_total += $data->receive_outstanding;
                                                        }
                                                        $p_balance_total =
                                                            $total_outstanding_total - $receive_outstanding_total;
                                                    @endphp

                                                    {{ number_format($receive_outstanding_total) }}
                                                </td>
                                                <td>
                                                    {{ number_format($p_balance_total) }}
                                                </td>
                                                {{-- <td>{{$queries->difference == '' ? $queries->total_outstanding : $queries->difference}}</td> --}}
                                                <td>
                                                    @if ($p_balance_total > 0)
                                                        <button class='btn btn-danger'>Not Paid</button>
                                                    @else
                                                        <button class="btn btn-success">Paid</button>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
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
                paging: false,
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

            {{-- $( ".singledate2" ).datepicker({ dateFormat: 'dd-mm-yy' }).datepicker("setDate", '<?= date('m-d-Y') ?>'); --}}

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
