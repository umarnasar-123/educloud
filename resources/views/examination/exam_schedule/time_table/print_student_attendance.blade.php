@extends('layout.main')
@section('title', 'Print Student Attendance')

<style>
    .card {
        border: 1px solid #00c282;
        font: message-box;
        box-shadow: 0 0 5px #00c282;
    }

    .offerBadge {
        float: left !important;
        color: #fff !important;
        background: #f5821e !important;
        padding: 4px 20px 4px 4px !important;
        margin-top: 0px !important;
        position: relative !important;
        font-size: 14px;
    }

    .offerBadge:after {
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
</style>

@section('main')

    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->

    <div class="container-fluid" style="background: white;margin-top: -10px;">
        <div class="row page-titles">
            <div class="col-md-5 align-self-center">
                <h4 class="text-themecolor" style="color: darkgreen;"><b>@yield('title')</b></h4>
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

    <div class="row">

        <div class="col-12">

            <div class="card">
                <div class="card-body" style="background: white;">
                    <!-- <h4 class="card-title">Search Studente</h4> -->

                    <form action="{{ route('time-table-result') }}" id="" class="validation-wizard wizard-circle"
                        method="get" enctype="multipart/form-data">
                        @csrf

                        <div class="row">

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Offer Type</label>
                                    <select class="custom-select select2 form-control" required id="offer_btn"
                                        name="offer">
                                        <option value="">--- Choose Offer Type ---</option>
                                        @foreach ($offer_type as $offer)
                                            <option value="{{ $offer->type1 }}"
                                                @if ($searchOfferType == $offer->type1) seelcted @endif>{{ $offer->type1 }}
                                            </option>
                                            {{-- <option value="{{ $offer->type1 }}"
                                                @if ($searchOfferType == $offer->type1) seelcted @endif>{{ $offer->type1 }}
                                            </option> --}}
                                        @endforeach
                                    </select>
                                    {{-- <input type="text" style="min-width: 300px;" class="form-control" name="treatment_name" id="treatment_name' + "/> --}}
                                    <div id="searchError" class="alert-danger"></div>

                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Project </label>
                                    <select class="custom-select select2 form-control" required name="project"
                                        id="project_id">
                                        <option value="">--- Choose Project ---</option>
                                        @foreach ($project as $projects)
                                            <option value="{{ $projects->project_id }}"
                                                @if ($searchProjectTerm == $projects->project_id) selectd @endif>{{ $projects->project }}
                                            </option>
                                        @endforeach
                                    </select>
                                    {{-- <input type="text" style="min-width: 300px;" class="form-control" name="treatment_name" id="treatment_name' + "/> --}}
                                    <div id="searchError" class="alert-danger"></div>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Faculty</label>
                                    <select class="custom-select select2 form-control" required name="faculty"
                                        id="faculty_id">
                                        <option value="">--- Select Faculty ---</option>
                                        @foreach ($faculty as $faculty)
                                            <option value="{{ $faculty->faculty_id }}"
                                                @if ($searchFacultyTerm == $faculty->faculty_id) selected @endif>{{ $faculty->faculty }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Department</label>
                                    <select class="custom-select select2 form-control" required name="department_id"
                                        id="department_id">
                                        <option value="">--- Select Department ---</option>
                                        @foreach ($departments as $department)
                                            <option value="{{ $department->department_id }}"
                                                @if ($searchFacultyTerm == $department->department_id) selected @endif>
                                                {{ $department->department_id }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-2" style="margin-top: 1.5rem;">
                                <input type="submit" value="Search" name="submit" class="btn btn-clr">
                            </div>
                            
                        </div>
                    </form>
                </div>

                <div class="card-body" style="background: white;">
                    <div class="table-responsive">
                        <h3 class="card-title">Available Reports</h3>
                    </div>
                    <div class="report">
                        <a href="">1- Student Attendance Sample 1</a>
                        <a href="">1- Student Attendance Sample 2</a>
                        <a href="">1- Student Attendance Sample 3</a>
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
            $('#example23').DataTable({
                responsive: false,
                dom: 'Bfrtip',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });

            $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass(
                'btn btn-primary mr-1');
        });

        $(document).ready(function() {
            $('#courseReport').DataTable({
                responsive: false,
                dom: 'Bfrtip',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });

            $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass(
                'btn btn-primary mr-1');
        });


        $(document).ready(function() {
            $('#example24').DataTable({
                responsive: false,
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
