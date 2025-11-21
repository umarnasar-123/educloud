@extends('layout.main')
@section('title','Attendance Sheet')

@section('main')
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">Attendance Sheet</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Dashboard</a></li>
                    <li class="breadcrumb-item active">Attendance Sheet</li>

                </ol>
            </div>
        </div>
    </div>

    <div class="col-lg-12">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-9">
                        <h4 class="card-title">Search Attendance</h4>
                        <h6 class="card-subtitle">Search Month</h6>
                        <form method="POST">
                            @csrf
                            <div class="row">
                                <div class="col-md-4">
                                    <label>Start Date:</label>
                                    <div class='input-group mb-3'>
                                        <input type='text' class="form-control singledate1" name="start_date" id="start_date"/>
                                        <div class="input-group-append">
                                        <span class="input-group-text">
                                            <span class="ti-calendar"></span>
                                        </span>
                                        </div>
                                        @if( $errors->first('leave_start') )
                                            <div class="text-danger">
                                                {{ $errors->first('leave_start') }}
                                            </div>
                                        @endif
                                    </div>
                                </div>
                                {{--<div class="col-md-4">
                                    <label>End Date:</label>
                                    <div class='input-group mb-3'>
                                        <input type='text' class="form-control singledate2" name="end_date" id="end_date"/>
                                        <div class="input-group-append">
                                        <span class="input-group-text">
                                            <span class="ti-calendar"></span>
                                        </span>
                                        </div>
                                        @if( $errors->first('leave_end') )
                                            <div class="text-danger">
                                                {{ $errors->first('leave_end') }}
                                            </div>
                                        @endif
                                    </div>
                                </div>--}}
                                <div class="col-md-4">
                                    <label>Project:</label>
                                    <select id="project" name="project" class="form-control custom-select" required>
                                        <option value="">Choose a Project</option>
                                        @foreach ( $records as $cat )
                                        <option value="{{ $cat->project_id }}">{{ $cat->project }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-4">
                                    <div class='input-group' style="margin-top: 30px;">
                                        <button type="button" id="submitBtn" class="btn btn-info mb-2 d-lg-block m-l-15">Search
                                        </button>
                                    </div>
                                </div>

                            </div>
                        </form>
                    </div>


                </div> <!-- Row Ends -->

            </div>
        </div>
    </div>


    <div class="row">
        <div class="col-md-12">

            <div class="card">

                <div class="card-body">
                    <h4 class="card-title"></h4>
                    <h6 class="card-subtitle"></h6>
                    <div class="table-responsive m-t-40">
                        <table id="example23"
                               class="display nowrap table table-hover table-striped table-bordered"
                               cellspacing="0" width="100%">
                            <thead>
                            <tr>
                                <th>Employee ID</th>
                                <th>Employee Name</th>
                                <th>Campus</th>
                                <th>Faculty</th>
                                <th>Attend Date</th>
                                <th>Time In</th>
                                <th>Time Out</th>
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

@endsection

<?php
$startdate= date('Y/m/d', strtotime('-20 days'));
$prevous = date('Y-m-', strtotime("-1 months", strtotime($startdate))) . '-21';
$end= date('Y-m', strtotime("-0 months", strtotime($startdate))) . '-20';

$todate=date("dd-mm-yy");

?>
@section('script')
    <script src="{{asset('public/assets/node_modules/datatables.net/js/jquery.dataTables.min.js')}}"></script>
    <script src="{{asset('public/assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js')}}"></script>

    <script src="{{asset('/public/assets/node_modules/bootstrap/dist/js/bootstrap.min.js')}}"></script>

    <!-- Date range Plugin JavaScript -->
    <script src="{{asset('public/assets/node_modules/timepicker/bootstrap-timepicker.min.js')}}"></script>
    <script src="{{asset('public/assets/node_modules/bootstrap-daterangepicker/daterangepicker.js')}}"></script>
    <script>


        $(document).ready(function () {

            $('.singledate1').daterangepicker({

                singleDatePicker: true,
                showDropdowns: true,
                dateFormat: 'dd-mm-yy'

            });


            $('.singledate2').daterangepicker({

                singleDatePicker: true,
                showDropdowns: true
            });


        });
    </script>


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

        $("#submitBtn").click(function (){
            var start_date = $("#start_date").val();
            //var end_date = $("#end_date").val();
            var project = $("#project").val();

            if(project == ''){
                alert("Please choose project");
                return false;
            }

            var _token = $('meta[name="csrf-token"]').attr('content');


            $('#example23').dataTable().fnClearTable();
            $('#example23').dataTable().fnDestroy();


            $('#submitBtn').prop('disabled', true);

            $("#content").html('<p style="text-align: center"><img src="<?php echo e(asset('/public/loading_icon/Loading_2.gif')); ?>" width="50" ></p>');

            //Ajax Request
            $.ajax({
                url: "{{ route('all-emp-attendance-submit') }}",
                type: "POST",
                data: {_token:_token,
                    start_date:start_date,
                    project:project},
                success: function (data) {

                    $("#content").html(data);

                    $('#submitBtn').prop('disabled', false);


                        // responsive table

                        $('#example23').DataTable({
                            responsive: true,
                            dom: 'Bfrtip',
                            order: true,
                            buttons: [
                                'copy', 'csv', 'excel', 'pdf', 'print'
                            ]
                        });
                        $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass('btn btn-primary mr-1');

                }
            });
            //Ajax Request
        });
    </script>


@endsection
