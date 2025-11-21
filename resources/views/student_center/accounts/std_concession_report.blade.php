@extends('layout.main')
@section('title', 'Student Concession')

<style>
    .facultyBadge {
        color: #fff !important;
        background: #f5821e !important;
        padding: 0px 20px 0px 4px !important;
        margin-top: 0px !important;
        position: relative !important;
    }

    .facultyBadge:after {
        content: '';
        width: 0;
        height: 0;
        top: 0;
        position: absolute;
        right: 0;
        border-right: 13px solid #fff;
        border-top: 13px solid transparent;
        border-bottom: 13px solid transparent;
    }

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
            <h4 class="text-themecolor">Student Concession</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active">Student Concession</li>

                </ol>
            </div>
        </div>
    </div>
    {{--    <div class="card"> --}}
    {{--        <div class="card-body"> --}}
    {{--            <h4 class="card-title">Attendance Sheet</h4> --}}
    {{--            <h6 class="card-subtitle">Data table example</h6> --}}
    {{--            <div class="table-responsive m-t-40"> --}}
    {{--                <table id="myTable" class="table table-bordered table-striped"> --}}
    {{--                    <thead> --}}
    {{--                    <tr> --}}
    {{--                        <th>S.No</th> --}}
    {{--                        <th>Emp ID</th> --}}
    {{--                        <th>Name</th> --}}
    {{--                        <th>Designation</th> --}}
    {{--                        <th>Department</th> --}}
    {{--                        <th>Start Date</th> --}}
    {{--                        <th>End Date</th> --}}
    {{--                        <th>Leave Type</th> --}}
    {{--                        <th>No of Leaves</th> --}}


    {{--                    </tr> --}}
    {{--                    </thead> --}}
    {{--                    <tbody> --}}


    {{--                        @foreach ($attendance_sheet as $key => $val) --}}
    {{--               <tr> --}}
    {{--                        <td>1</td> --}}
    {{--                        <td>1005211</td> --}}
    {{--                        <td>syed m waleed</td> --}}
    {{--                        <td>Team Lead</td> --}}
    {{--                        <td>Systems</td> --}}
    {{--                        <td>25-06-2022</td> --}}
    {{--                        <td>27-06-2022</td> --}}
    {{--                        <td>Casual</td> --}}
    {{--                        <td>3</td> --}}
    {{--                        <td>24-06-2022</td> --}}
    {{--                        <td>Due to fever</td> --}}
    {{--                        <td><div class=" label label-table label-success">Approved</div></td> --}}
    {{--                        <td>Kindly approve</td> --}}
    {{--                        <td><div class=" label label-table label-success">Approved</div></td> --}}
    {{--                        <td>Kindly approve</td> --}}
    {{--                        <td><div class=" label label-table label-success">Approved</div></td> --}}
    {{--                        <td>Kindly approve</td> --}}
    {{--                        <td>waleed</td> --}}
    {{--                        <td>waleed</td> --}}
    {{--                    </tr> --}}

    {{-- @endforeach --}}

    {{--                    </tbody> --}}
    {{--                </table> --}}
    {{--            </div> --}}
    {{--        </div> --}}
    {{--    </div> --}}

    <div class="col-lg-12">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-9">
                        <h4 class="card-title">Student Concession</h4>
                        <h6 class="card-subtitle">Search Month</h6>
                        <form method="POST" target="_blank" action="{{ route('std-concession-report-post') }}">
                            {{--                            <form method="POST" action="{{route('search-attendance-post')}}"> --}}
                            @csrf
                            {{--                            <input type="hidden" name="id" value="{{$id}}"> --}}
                            <div class="row">
                                <div class="col-md-4">
                                    <label>Start Date:</label>
                                    <div class='input-group mb-3'>
                                        <input type='text' class="form-control singledate1" name="start_date" />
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

                                <div class="col-md-4">
                                    <label>End Date:</label>
                                    <div class='input-group mb-3'>
                                        <input type='text' class="form-control singledate2" name="end_date" />
                                        <div class="input-group-append">
                                            <span class="input-group-text">
                                                <span class="ti-calendar"></span>
                                            </span>
                                        </div>
                                        @if ($errors->first('leave_end'))
                                            <div class="text-danger">
                                                {{ $errors->first('leave_end') }}
                                            </div>
                                        @endif
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class='input-group' style="margin-top: 30px;">
                                        <button type="submit" class="btn btn-clr mb-2 d-lg-block m-l-15">
                                            Search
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

    @if (isset($concession_data))
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Concession Sheet</h4>
                <div class="table-responsive m-t-40">
                    <table id="example23" class="table table-bordered table-striped">
                        <thead class="bg-success text-white">
                            <tr>
                                <th class="text-nowrap">S.No</th>
                                <th class="text-nowrap">Student ID</th>
                                <th class="text-nowrap">Name</th>
                                <th class="text-nowrap">Package Date</th>
                                <th class="text-nowrap">Sem Name</th>
                                <th class="text-nowrap">Head Title</th>
                                <th class="text-nowrap">Concession Type</th>
                                <th class="text-nowrap">Narration</th>
                                <th class="text-nowrap">CR</th>
                                {{--                            <th>Entry User</th> --}}
                                <th class="text-nowrap">Con Percent</th>
                                <th class="text-nowrap">Transaction ID</th>
                                <th class="text-nowrap">Emp</th>
                                <th class="text-nowrap">Sibling</th>
                                <th class="text-nowrap">Offer Type</th>
                                <th class="text-nowrap">Concession Date</th>
                                <th class="text-nowrap">Campus</th>
                                <th class="text-nowrap">Faculty</th>
                                <th class="text-nowrap">Program</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($concession_data as $key => $val)
                                <tr>
                                    <td class="text-nowrap">{{ ++$key }}</td>
                                    <td class="text-nowrap"><span class="badge badge-cyan">{{ $val->student_id }}</span>
                                    </td>
                                    <td class="text-nowrap">{{ $val->name }}</td>
                                    <td class="text-nowrap">{{ date('d-M-Y', strtotime($val->pkg_date)) }}</td>
                                    <td class="text-nowrap">{{ $val->sem_name }}</td>
                                    <td class="text-nowrap">{{ $val->title }}</td>
                                    <td class="text-nowrap">{{ $val->concession_type }}</td>
                                    <td class="text-nowrap">{{ $val->narration }}</td>
                                    <td class="text-nowrap">{{ $val->cr }}</td>
                                    {{--                            <td>{{$val->entry_user}}</td> --}}
                                    <td class="text-nowrap">{{ $val->con_percent }}</td>
                                    <td class="text-nowrap"><span
                                            class="badge badge-success">{{ $val->transaction_id }}</span></td>
                                    <td class="text-nowrap">{{ $val->employees_id }}</td>
                                    <td class="text-nowrap">{{ $val->sibling_id }}</td>
                                    <td class="text-nowrap">{{ $val->offer_type }}</td>
                                    <td class="text-nowrap">{{ date('d-M-Y', strtotime($val->con_date)) }}</td>
                                    <td class="text-nowrap">{{ $val->campus }}</td>
                                    <td class="text-nowrap"><span class="facultyBadge">{{ $val->faculty }}</span></td>
                                    <td class="text-nowrap">{{ $val->program }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @else
    @endif

@endsection


<?php
$startdate = date('Y/m/d', strtotime('-20 days'));
$prevous = date('Y-m-', strtotime('-1 months', strtotime($startdate))) . '-21';
$end = date('Y-m', strtotime('-0 months', strtotime($startdate))) . '-20';

$todate = date('dd-mm-yy');

?>
@section('script')
    <script src="{{ asset('public/assets/node_modules/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('/public/assets/node_modules/bootstrap/dist/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/popper/popper.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/bootstrap/dist/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/clockpicker/dist/jquery-clockpicker.min.js') }}"></script>

    <!-- start - This is for export functionality only -->
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.flash.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.print.min.js"></script>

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

        $(document).ready(function() {
            $('#example23').DataTable({
                dom: 'Bfrtip',
                order: [
                    [0, 'asc']
                ],
                responsive: true,
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });

            $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass(
                'btn btn-primary mr-1');
        });
    </script>


@endsection
