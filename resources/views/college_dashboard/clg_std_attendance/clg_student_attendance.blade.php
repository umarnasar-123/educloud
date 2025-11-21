@extends('layout.main')
@section('title', 'Student Attendance')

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
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">@yield('title')</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('clg_dashboard') }}">College Dashboard</a></li>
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
                        <form action="{{ url('get_class_student') }}" method="get">
                            <div class="row">

                                <div class="col-md-4">
                                    <label>Class:</label>
                                    <div class='input-group mb-3'>
                                        <select class=" custom-select form-control " id="" name="searchemp"
                                            required>
                                            <option value="">---------- Choose Class ----------</option>
                                            @foreach ($classes as $class)
                                                <option value="{{ $class->id }}"> {{ $class->class }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <label>Program:</label>
                                    <div class='input-group mb-3'>
                                        <select class=" custom-select form-control " id="" name="searchprogram"
                                            required>
                                            <option value="">---------- Choose Program ----------</option>
                                            @foreach ($programs as $program)
                                                <option value="{{ $program->id }}"> {{ $program->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="row">

                                <div class="col-md-4">
                                    <div class='input-group' style="margin-top: 30px;">
                                        {{-- <input type="hidden" name="summerizeReport" value="summerizeReport"> --}}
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
                            <div class="row">
                                <div class="col-12">
                                    @if (session()->has('success'))
                                        <div class="alert alert-success">
                                            {{ session()->get('success') }}
                                        </div>
                                    @endif

                                    @if (session()->has('errors'))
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
                                    <form action="{{ url('save_std_attendance') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="searchedprogram" value="{{ $searchedprogram }}">
                                        <input type="hidden" name="searchedclass" value="{{ $searchedclass }}">
                                        <table id="example23"
                                            class="display nowrap table table-hover table-striped table-bordered"
                                            cellspacing="0" width="100%">
                                            <thead>
                                                <div class="col-md-4">

                                                    <label>Attendance Date:</label>
                                                    <div class='input-group mb-3'>
                                                        <input type="date" class="form-control" name="attendance_date"
                                                            id="">
                                                        <!-- <input type='text' class="form-control singledate1" name="attendance_date"/> -->
                                                        <div class="input-group-append">
                                                            <span class="input-group-text">
                                                                <span class="ti-calendar"></span>
                                                            </span>
                                                        </div>
                                                        @if ($errors->first('leave_start'))
                                                            <div class="text-danger">
                                                                {{ $errors->first('leave_start') }}
                                                            </div>
                                                        @endif
                                                    </div>
                                                </div>
                                                <tr>
                                                    <th>Student Id</th>
                                                    <th>Name</th>
                                                    <th>Program</th>
                                                    <th>Class</th>
                                                    <th>Student Type</th>
                                                    <th>Status</th>
                                                </tr>
                                            </thead>

                                            <tbody>

                                                @if (count($posts))
                                                    @foreach ($posts as $key => $val)
                                                        <tr>
                                                            <td>{{ $val->id }}</td>
                                                            <input type="hidden" name="std_id[]"
                                                                value="{{ $val->id }}">
                                                            <td>{{ $val->name }}</td>
                                                            <td>
                                                                @if ($val->program_id == '1')
                                                                    <button class='btn btn-success'>Pre-Engineering</button>
                                                                @elseif($val->program_id == '2')
                                                                    <button class="btn btn-primary">Pre-Medical</button>
                                                                @elseif($val->program_id == '3')
                                                                    <button class="btn btn-primary">Computer</button>
                                                                @else
                                                                    <button class="btn btn-warning">Commerce</button>
                                                                @endif
                                                            </td>
                                                            <td>{{ $val->class == '1' ? 'First Year' : 'Second Year' }}
                                                            </td>
                                                            <td>{{ $val->std_type }}</td>
                                                            <td>
                                                                <select class=" custom-select form-control " id=""
                                                                    name="attendance[]" required>

                                                                    <option value="">--- Choose ---</option>
                                                                    <option value="P" selected>Present</option>
                                                                    <option value="A">Absent</option>
                                                                    <option value="leave">Leave</option>
                                                                    <option value="late">Late</option>
                                                                </select>

                                                                {{--                                                <div class="col-lg-2"></div> --}}
                                                                {{--                                                <div class="col-lg-2"> --}}
                                                                {{--                                                    <input class="form-check-input" type="radio" value="p" name="attendance"> --}}
                                                                {{--                                                    <label class="form-check-label" for="flexRadioDefault1"> --}}
                                                                {{--                                                        P --}}
                                                                {{--                                                    </label> --}}
                                                                {{--                                                </div> --}}
                                                                {{--                                                <div class="col-lg-2"> --}}
                                                                {{--                                                    <input class="form-check-input" type="radio" value="a" name="attendance" > --}}
                                                                {{--                                                    <label class="form-check-label" for="flexRadioDefault2"> --}}
                                                                {{--                                                        A --}}
                                                                {{--                                                    </label> --}}
                                                                {{--                                                </div> --}}
                                                                {{--                                                <div class="col-lg-3"> --}}
                                                                {{--                                                    <input class="form-check-input" type="radio" value="leave" name="attendance" > --}}
                                                                {{--                                                    <label class="form-check-label" for="flexRadioDefault3"> --}}
                                                                {{--                                                        Leave --}}
                                                                {{--                                                    </label> --}}
                                                                {{--                                                </div> --}}
                                                                {{--                                            <div class="col-lg-3"> --}}
                                                                {{--                                                <input class="form-check-input" type="radio" value="late" name="attendance" > --}}
                                                                {{--                                                <label class="form-check-label" for="flexRadioDefault3"> --}}
                                                                {{--                                                    Late --}}
                                                                {{--                                                </label> --}}
                                                                {{--                                            </div> --}}

                                                            </td>
                                                            {{--                                            --}}
                                                            {{--                                            <select class=" custom-select form-control " id="" name="attendance[]" required> --}}

                                                            {{--                                                <option value="">--- Choose ---</option> --}}
                                                            {{--                                                <option value="P" selected>P</option> --}}
                                                            {{--                                                 <option value="A">A</option> --}}

                                                            {{--                                            </select> --}}
                                                            {{--                                       --}}

                                                        </tr>
                                                    @endforeach
                                                @endif


                                            </tbody>


                                        </table>
                                        <input type="submit" class="form-group btn btn-primary" value="Save Attendance">
                                    </form>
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
