@extends('layout.main')
@section('title', 'Apply Transport Late Fee')

@section('main')
<style>

.loader-container2 {
  display: none;
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background-color: rgba(0, 0, 0, 0.5);
  z-index: 9999;
}

.loader2 {
  position: absolute;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
  border: 4px solid #f3f3f3;
  border-top: 4px solid #3498db;
  border-radius: 50%;
  width: 40px;
  height: 40px;
  animation: spin 2s linear infinite;
}

@keyframes spin {
  0% {
    transform: rotate(0deg);
  }
  100% {
    transform: rotate(360deg);
  }
}
</style>

<div id="loader" class="loader-container2">
    <div class="loader2"></div>
  </div>
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="container-fluid" style="background: white;margin-top: -10px;">
        <div class="row page-titles">
            <div class="col-md-5 align-self-center">
                <h4 class="text-themecolor">Apply Transport Late Fee</h4>
            </div>
            <div class="col-md-7 align-self-center text-right">
                <div class="d-flex justify-content-end align-items-center">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item active">Apply Transport Late</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <br>
    <div class="col-lg-12">
        @if (session()->has('success'))
        <div class="alert alert-success">
            {{ session()->get('success') }}
        </div>
    @endif
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-12">

                        <h4 class="card-title">Apply Transport Late Fee<b> (1000 rupees will be charged)</b></h4>
                        <form action="{{ url('late_fee/store') }}" method="post" id="lateFeeForm">
                            @csrf
                            <div class="row">
                                <div class="col-md-2">
                                    <label>For Month:</label>
                                    <div class='input-group mb-3'>
                                        <input type="month" class="form-control" name="searchmonth" id="check_searchmonth" required
                                            id="searchmonth">
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <label> No Of Months:</label>
                                    <div class='input-group mb-3'>
                                        <input type="number" class="form-control" name="no_of_month" required
                                            id="no_of_month" value="1">
                                    </div>
                                    @if ($errors->first('no_of_month'))
                                        <div class="text-danger">
                                            {{ $errors->first('no_of_month') }}
                                        </div>
                                    @endif
                                </div>
                                <div class="col-md-4">
                                    <label>Select Faculty</label>

                                    <div class='input-group mb-3'>
                                        <select name="faculty_id" id="check_faculty_id" class="form-control select2">
                                            <option value="">Select</option>
                                            {{-- @foreach ($faculty_list_dropdown as $item)
                                                <option value="{{ $item->faculty_id }}">{{ $item->faculty }}</option>
                                            @endforeach --}}
                                        </select>
                                    </div>
                                    @if ($errors->first('faculty_id'))
                                        <div class="text-danger">
                                            {{ $errors->first('faculty_id') }}
                                        </div>
                                    @endif
                                </div>
                                <div class="col-md-4">
                                    <div class='input-group' style="margin-top: 30px;">
                                        <button type="submit" id="btn_loading" name="submit"
                                            class="btn btn-info mb-2 d-lg-block m-l-15">
                                            Apply Late Fee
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

    {{-- <div class="col-lg-12">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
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
                                    <h1>Applied Package</h1>
                                        <table id="example23"
                                            class="display nowrap table table-hover table-striped table-bordered"
                                            cellspacing="0" width="100%">
                                            <thead>

                                                @if ($errors->first('leave_start'))
                                                    <div class="text-danger">
                                                        {{ $errors->first('leave_start') }}
                                                    </div>
                                                @endif
                                </div>
                            </div>
                            <tr>
                                <th>Month</th>
                                <th>Current Active Stds </th>
                                <th>Apply On Students</th>
                            </tr>
                            </thead>

                            <tbody>
                                @foreach ($apply_package as $key => $row)
                                    <tr>
                                        <td>{{ \Carbon\Carbon::parse($row->month)->format('j F, Y') }}</td>
                                        <td>{{ $row->apply_on_students }}</td>
                                        <td>{{ $row->current_active_stds }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div> --}}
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
                order: [0, 'desc'],
                dom: 'Bfrtip',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });
            $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass(
                'btn btn-primary mr-1');
        });

        $(document).ready(function() {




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

$(document).ready(function () {
    $('#check_searchmonth').change(function (e) {
        e.preventDefault();
        month=$(this).val();

        $.ajax({
            type: "GET",
            url: "{{ url('/late_fee/getfaculty') }}",
            data: {
                    'month': month,
                },
            success: function (response) {
                $('#check_faculty_id').html(response.faculty_dropdown);
            }
        });
    });
});

    </script>

<script>
    document.getElementById("lateFeeForm").addEventListener("submit", function() {
        // Show the loader
        document.getElementById("loader").style.display = "block";
    });
</script>


@endsection
