@extends('layout.main')
@section('title', 'Unpost Posted Result Sheet')

@section('main')

    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->

    <div class="container-fluid" style="background: white;margin-top: -10px;">
        <div class="row page-titles">
            <div class="col-md-5 align-self-center">
                <h4 class="text-themecolor" style="color: darkgreen;font-size:14px;">
                    Change Teacher's Completed Result Sheet Status to Pending Status
                </h4>
            </div>
            <div class="col-md-7 align-self-center text-right">
                <div class="d-flex justify-content-end align-items-center">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item active">Change Teacher's Completed Result Sheet Status to Pending Status
                        </li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="row" style="margin-top: 2rem;">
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

    <div class="col-lg-12">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-12">
                        {{--                        <button type="button" class="btn btn-primary float-right" style="margin:0.5em;"><a href="{{url('create_patient_treatment')}}/{{$searchpatient}}" type="button" class="btn btn-primary float-right">Add New Treatment</a></button> --}}
                        {{--                        &nbsp;&nbsp; <button type="button" class="btn btn-primary float-right" style="margin:0.5em;"><a href="{{url('create_visit')}}/{{$searchpatient}}" type="button" class="btn btn-primary float-right">Add New Visit</a></button> --}}
                        <h4 style="color: #008000;" class="card-title">Completed Sheet To Pending Status</h4>
                        <hr>
                        <h6 class="card-subtitle" style="color: #9a0c02;">This page is used to change the Teacher's
                            Completed Result Sheet again to Pending Status.<br>
                            You are going to change the status because teacher already completed the sheet and now want to
                            do some modification in the sheet on his/her request.<br>
                            If the Completed Result Sheet is already received in Examination Department then discard it and
                            demand for another signed completed result sheet.<br>
                            You can't change status if the result is already posted.</h6>
                        <hr>

                        <form action="{{ route('status-result') }}" method="post">
                            @csrf
                            <div class="row">

                                <div class="col-md-2">
                                    <label>Offer No:</label>
                                    <div class='input-group mb-3'>
                                        <input type="number" class="form-control" name="searchofferno" id="searchofferno">
                                    </div>
                                </div>

                                <div class="col-md-2">
                                    <label>Employee Id:</label>
                                    <div class='input-group mb-3'>
                                        <input type="number" class="form-control" name="searchempid" id="searchempid">
                                    </div>
                                </div>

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
                            {{--                            <div class="row"> --}}

                            {{--                                <div class="col-md-4"> --}}
                            {{--                                    <div class='input-group' style="margin-top: 30px;"> --}}
                            {{--                                        --}}{{--                                        <input type="hidden" name="summerizeReport" value="summerizeReport"> --}}
                            {{--                                        <button type="submit" id="btn_loading" name="submit" class="btn btn-info mb-2 d-lg-block m-l-15"> --}}
                            {{--                                            <i --}}
                            {{--                                                class="fa fa-plus-circle"></i>Search --}}
                            {{--                                        </button> --}}
                            {{--                                    </div> --}}
                            {{--                                </div> --}}

                            {{--                            </div> --}}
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

                        <h4 class="card-title"></h4>
                        {{--                                <h6 class="card-subtitle" style="color: #9a0c02;">This page is used to change the Teacher's Completed Result Sheet again to Pending Status.<br> --}}
                        {{--                                    You are going to change the status because teacher already completed the sheet and now want to do some modification in the sheet on his/her request.<br> --}}
                        {{--                                    If the Completed Result Sheet is already received in Examination Department then discard it and demand for another signed completed result sheet.<br> --}}
                        {{--                                    You can't change status if the result is already posted.</h6> --}}

                        <div class="table-responsive m-t-40">
                            <h3 class="card-title">Teacher Classes Schedule</h3>
                            <hr>
{{--                            <form action="{{ url('save_std_attendance') }}" method="POST">--}}
{{--                                @csrf--}}
                                {{--                                        <input type="hidden" name="searchpatient" value="{{$searchpatient}}"> --}}
                                {{--                                        <input type="hidden" name="searchedclass" value="{{$searchedclass}}"> --}}
                                <table id="example23" class="display nowrap table table-hover table-striped table-bordered"
                                    cellspacing="0" width="100%">
                                    <thead class="bg-success text-white">

                                        @if ($errors->first('leave_start'))
                                            <div class="text-danger">
                                                {{ $errors->first('leave_start') }}
                                            </div>
                                        @endif
                                        <tr>
                                            <th>S.No.</th>
                                            <th>Offer No.</th>
                                            <th>Course Title</th>
                                            <th>Program</th>
                                            <th>Teacher</th>
                                            <th>Result Status</th>
                                            <th>Change Result Status</th>
                                            <th>Submitted To Pending</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @foreach ($query_result as $key => $row)
                                            <tr>
                                                <td>{{ ++$key }}</td>
                                                <td><span class="badge badge-cyan">{{ $row->offer_no }}</span></td>
                                                <td>{{ $row->course_title }}</td>
                                                <td>{{ $row->program }}</td>
                                                <td>{{ $row->teacher }}</td>
                                                <td>{{ $row->result_status }}</td>
                                                @if ($row->change_retult_status == 'Change to Pending')
                                                    <form action="{{ route('posted-sheet-result') }}" method="post">
                                                        @csrf
                                                        <input type="hidden" name="offer_no" value="{{ $row->offer_no }}">
                                                        <input type="hidden" name="course_id"
                                                            value="{{ $row->course_id }}">
                                                        <td>
                                                            <input type="submit" value="Change to Pending"
                                                                class="btn btn-success">
                                                        </td>
                                                    </form>
                                                @else
                                                    <td>{{ $row->change_retult_status }}</td>
                                                @endif

                                                @if ($row->submitted_to_pending == 'Submitted to pending')
                                                    <form action="{{ route('posted-sheet-result') }}" method="post">
                                                        @csrf
                                                        <input type="hidden" name="offer_no" value="{{ $row->offer_no }}">
                                                        <input type="hidden" name="course_id"
                                                            value="{{ $row->course_id }}">
                                                        <td>
                                                            <input type="submit" value="Change to Pending"
                                                                class="btn btn-success">
                                                        </td>
                                                    </form>
                                                @else
                                                    <td>{{ $row->submitted_to_pending }}</td>
                                                @endif

                                            </tr>
                                        @endforeach
                                        {{-- @endif --}}

                                    </tbody>

                                </table>
{{--                            </form>--}}

                            {{--                                        <input type="submit" class="form-group btn btn-primary" value="Save Attendance"> --}}


                            {{--                        *******************************Partials Payments****************************************************** --}}

                            {{--                       ************************************************************************ --}}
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
