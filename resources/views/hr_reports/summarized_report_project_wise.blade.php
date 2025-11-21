@extends('layout.main')
@section('title', 'Summarized Employees Project Wise Report')

@section('main')

    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">Summarized Employees Project Wise Report</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active">Attendance Sheet</li>
                </ol>
            </div>
        </div>
    </div>

    <div id="loadingIcon"
        style="position: fixed;padding: 0;margin: 0px auto;top: 0;left: 0;width: 100%;height: 100%;background: rgba(0, 0, 0, 0.5);z-index: 99; text-align: center; display: none">
        <img src="{{ asset('/public/loading_icon/grey_style.gif') }}" width="10%"
            style="position: relative;top: 50%;-ms-transform: translateY(-50%);    transform: translateY(-50%);">
    </div>

    <div class="col-lg-12">

        <div class="alert alert-success" id="status" style="display: none;">
            {{ session()->get('status') }}
        </div>
        <div class="alert alert-success" id="error" style="display: none;">
            {{ session()->get('status') }}
        </div>

        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-12">
                        <h4 class="card-title">Summarized Employees Project Wise Report</h4>
                        <h6 class="card-subtitle">Search Month</h6>
                        <form id="">
                            {{--                            <form method="POST" action="{{route('search-attendance-post')}}"> --}}
                            {{--                            <input type="hidden" name="id" value="{{$id}}"> --}}
                            <div class="row">
                                <div class="col-md-2">
                                    <label>Start Date <var style="color: #ff0033;">(required)</var>:</label>
                                    <div class='input-group mb-3'>
                                        <input type='text' class="form-control singledate1" name="start_date"
                                            id="start_date" required />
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
                                <div class="col-md-2">
                                    <label>End Date <var style="color: #ff0033;">(required)</var>:</label>
                                    <div class='input-group mb-3'>
                                        <input type='text' class="form-control singledate2" name="end_date"
                                            id="end_date" required />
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

                                <div class="col-md-2">
                                    <label>Project <var style="color: #ff0033;">(required)</var>:</label>
                                    <div class='input-group mb-3'>
                                        <select class="custom-select form-control required" id="project" name="project"
                                            required>
                                            <option value="">--- Choose ---</option>
                                            @foreach ($projects as $campus)
                                                <option value="{{ $campus->project_id }}">{{ $campus->project }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                {{-- <div class="col-md-4 d-none">
                                    <label>Faculty <var style="color: #ff0033;">(required)</var>:</label>
                                    <div class='input-group mb-3'>
                                        <select class=" custom-select form-control" id="faculty"
                                                name="faculty">
                                            <option value="">--- Choose ---</option>
                                            @foreach ($faculties as $fac)
                                                <option value="{{ $fac->faculty_id }}">{{ $fac->faculty }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div> --}}
                                <div class="col-md-1">
                                    <div class="form-group">
                                        <label for="wdate2">LWOP Deduction:</label>
                                        <select class="custom-select form-control " id="lwop_deduction" name="lwop_deduction">
                                            <option value="no">No</option>
                                            <option value="yes">Yes</option>
                                        </select>
                                    </div>
                                </div>


                                <div class="col-md-2">
                                    <div class='input-group' style="margin-top: 30px;">
                                        {{--                                        <input type="hidden" name="summerizeReport" value="summerizeReport"> --}}
                                        <button type="button" id="btn_search" name="submit"
                                            class="btn btn-info mb-2 d-lg-block m-l-15">
                                            Search
                                        </button>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class='input-group' style="margin-top: 30px;">
                                        <textarea id="processDataInput" style="display: none"></textarea>
                                        <button type="button" id="processData" style="display: none !important"
                                            class="btn btn-warning mb-2 d-lg-block m-l-15">
                                            Process Data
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
                        <div class="card">

                            <div class="card-body">
                                <h4 class="card-title"></h4>
                                <h6 class="card-subtitle"></h6>
                                <div class="table-responsive m-t-40">
                                    {{-- <center><img id="loadingIcon" src="{{asset('/public/loading_icon/Loading_2.gif')}}" style="width:5%; display: none;"></center> --}}
                                    <table id="example23"
                                        class="display nowrap table table-hover table-striped table-bordered"
                                        cellspacing="0" width="100%">
                                        <thead>
                                            <tr>
                                                <th>Emp Code</th>
                                                <th>Salary Code</th>
                                                <th>Exemption</th>
                                                <th>Name Of Employees</th>
                                                <th>Designation</th>
                                                <th>Department</th>
                                                <th>Faculty Name</th>
                                                <th>Present</th>
                                                {{--                                            <th>Short Leaves</th> --}}
                                                <th>Total Worked Days</th>
                                                <th>Absent</th>
                                                <th>Extra Days</th>
                                                <th>Total Leaves Applied</th>
                                                <th>Total Working Days</th>
                                                <th>Days Off</th>
                                                <th>Holiday</th>
                                                <th>Casual Leaves</th>
                                                <th>Earned Leaves</th>
                                                <th>Leaves WOP</th>
                                                <th>Study Leave WOP</th>
                                                <th>Maternity Leave WOP</th>
                                                <th>Duty Leave</th>
                                                <th>Pending Leaves</th>
                                                <th>Days in a Month</th>
                                                <th>Deductions</th>
                                                <th>Rebate</th>
                                                <th>Tax Credit</th>
                                                <th>Working Hrs</th>
                                                <th>Extra Hrs</th>
                                                <th>Short Hrs</th>
                                                <th>Total Hrs Worked</th>
                                            </tr>
                                        </thead>
                                        <tbody id="content">

                                        </tbody>
                                    </table>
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
$prevous = date('Y-m-', strtotime('-1 months', strtotime($startdate))) . '-21';
$end = date('Y-m', strtotime('-0 months', strtotime($startdate))) . '-20';

$todate = date('dd-mm-yy');

//dd($todate);

?>
@section('script')
    <script src="{{ asset('public/assets/node_modules/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js') }}"></script>





    <script src="{{ asset('public/assets/node_modules/bootstrap-daterangepicker/daterangepicker.js') }}"></script>


    <!-- start - This is for export functionality only -->
    <script src="https://cdn.datatables.net/1.10.22/js/jquery.dataTables.min.js" type="text/javascript"></script>
    <script src="https://cdn.datatables.net/1.10.22/js/dataTables.bootstrap4.min.js" type="text/javascript"></script>
    <script src="https://cdn.datatables.net/buttons/1.6.5/js/dataTables.buttons.min.js" type="text/javascript"></script>
    <script src="https://cdn.datatables.net/buttons/1.6.5/js/buttons.flash.min.js" type="text/javascript"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js" type="text/javascript"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js" type="text/javascript"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js" type="text/javascript"></script>
    <script src="https://cdn.datatables.net/buttons/1.6.5/js/buttons.html5.min.js" type="text/javascript"></script>
    <script src="https://cdn.datatables.net/buttons/1.6.5/js/buttons.print.min.js" type="text/javascript"></script>
    <!-- end - This is for export functionality only -->


    <script>
        // MAterial Date picker
        /*$('#mdate').bootstrapMaterialDatePicker({weekStart: 0, time: false});
        $('#date-format').bootstrapMaterialDatePicker({format: 'dddd DD MMMM YYYY - HH:mm'});
        $('#min-date').bootstrapMaterialDatePicker({format: 'DD/MM/YYYY HH:mm', minDate: new Date()});*/





        $("#btn_search").on('click', function() {
    var project = $("#project").val();
    var start_date = $("#start_date").val();
    var end_date = $("#end_date").val();
    var appointment_nature = $("#appointment_nature").val();
    var _token = $('meta[name="csrf-token"]').attr('content');
    
    $("#loadingIcon").show();
    
    var dataTable = $('#example23').DataTable();
    dataTable.destroy(); // Destroy existing DataTable instance

    $.ajax({
        url: "{{ route('summarized-report-project-wise-ajax') }}",
        type: "POST",
        data: {
            _token: _token,
            start_date: start_date,
            project: project,
            end_date: end_date,
            appointment_nature: appointment_nature
        },
        success: function(response) {
            if (response.status === 'exists') {
                alert(response.message); // Show alert if record exists
                $("#loadingIcon").hide(); // Hide loading icon
            } else if (response.status === 'success') {
                // Process the data and display the table
                $("#content").html(response.data);
                $("#processDataInput").val(response.query);
                $("#processData").show();
                
                $('#example23').DataTable({
                    responsive: true,
                    dom: 'Bfrtip',
                    buttons: ['copy', 'csv', 'excel', 'pdf', 'print']
                });
                $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel')
                    .addClass('btn btn-primary mr-1');
                
                $("#loadingIcon").hide();
            }
        }
    });
});



        $("#processData").on('click', function() {

            const swalWithBootstrapButtons = Swal.mixin({
                customClass: {
                    confirmButton: 'btn btn-success',
                    cancelButton: 'mr-2 btn btn-danger'
                },
                buttonsStyling: false,
            })

            swalWithBootstrapButtons.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                type: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, post it!',
                cancelButtonText: 'No, cancel!',
                reverseButtons: true
            }).then((result) => {
                if (result.value) {

                    var _token = $('meta[name="csrf-token"]').attr('content');
                    var processData = $("#processDataInput").val();
                    var start_date = $("#start_date").val();
                    var end_date = $("#end_date").val();
                    var lwop_deduction = $("#lwop_deduction").val();
                    $("#loadingIcon").show();

                    $.ajax({
                        url: "{{ route('data-process-project-wise') }}",
                        type: "POST",
                        data: {
                            _token: _token,
                            start_date: start_date,
                            end_date: end_date,
                            processData: processData,
                            lwop_deduction: lwop_deduction
                        },
                        success: function(data) {
                            if (data == 'success') {
                                $("#error").hide();
                                $("#status").show();
                                $('#status').html('Data Process Successfully');

                                swalWithBootstrapButtons.fire(
                                    'Posted!',
                                    'Your data has been posted.',
                                    'success'
                                )

                            } else {
                                $("#status").hide();
                                $("#error").show();
                                $('#error').html('Error occurred');
                            }

                            $("#loadingIcon").hide();

                        }
                    });
                } else if (
                    // Read more about handling dismissals
                    result.dismiss === Swal.DismissReason.cancel
                ) {
                    swalWithBootstrapButtons.fire(
                        'Cancelled',
                        '',
                        'error'
                    )
                }
            })

        })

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
    </script>

@endsection
