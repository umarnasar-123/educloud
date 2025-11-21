<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <!-- Tell the browser to be responsive to screen width -->
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <meta name="description" content="">
    <meta name="author" content="">
    <!-- Favicon icon -->
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('public/assets/images/favicon.png') }}">
    <title>Hamdard University Student Verification</title>
    <!-- This page CSS -->
    <!-- chartist CSS -->

    <link rel="stylesheet" type="text/css"
          href="{{ asset('public/assets/node_modules/datatables.net-bs4/css/dataTables.bootstrap4.css') }}">
    <link rel="stylesheet" type="text/css"
          href="{{ asset('public/assets/node_modules/datatables.net-bs4/css/responsive.dataTables.min.css') }}">


    <link href="{{ asset('public/assets/css/style.css') }}" rel="stylesheet">


    <!-- Custom CSS -->
    <link href="{{ asset('public/assets/dist/css/style.min.css') }}" rel="stylesheet">



    <link rel="stylesheet" href="//code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">

</head>

<body class="skin-default fixed-layout">
<!-- ============================================================== -->
<!-- Preloader - style you can find in spinners.css -->
<!-- ============================================================== -->
<div class="preloader">
    <div class="loader">
        <div class="loader__figure"></div>
        <p class="loader__label">Hamdard University Student Verification Portal</p>
    </div>
</div>

<style>
    header {
        background: green;
        height: 50px;
    }

    .std_data {
        display: flex;
        flex-wrap: wrap;
        gap: 30px;
        justify-content: center;
    }

    .std_data .inner {
        flex-grow: 1;
        flex-basis: 100px;
    }

    .std_data .left h4 {
        font-weight: 600;
        font-size: 15px;
        line-height: 26px;
    }

    .std_data .right h5 {
        font-size: 14px;
        line-height: 26px;
    }

    @media screen and (max-width:600px) {

        .std_data {
            display: flex !important;
            flex-wrap: nowrap !important;
            width: 100% !important;
        }

        .col-8.pt-5.pb-5.bg-white {
            width: 100% !important;
            flex: 0 0 100% !important;
            max-width: 100% !important;
            margin: 0px !important;
        }

        .container {
            padding: 0 !important;
            margin: 0px !important;
        }

        .std_data .left h4 {
            font-size: 11px !important;
        }

        .std_data .right h5 {
            font-size: 12px !important;
        }

        .row.w-100.justify-content-center.pt-5.pb-5 {
            margin-left: -2px !important;
        }

    }

</style>

<header></header>

<div id="main-wrapper">

    <div class="container">

        <div class="row w-100 justify-content-center pt-5 pb-5">
            <div class="col-8 pt-5 pb-5 bg-white">

                <h3 class="text-center mb-5 font-weight-bold">Hamdard University Student Verification</h3>

                <div class="std_data">
                    <div class="left">
{{--                        <h4>S.No</h4>--}}
                        <h4>Student Id</h4>
                        <h4>Enrollment No</h4>
                        <h4>Student Name</h4>
                        <h4>Father Name</h4>
                        <h4>Date of Birth</h4>
                        <h4>CNIC</h4>
                        <h4>Program</h4>
                        <h4>Student Status</h4>
                        <h4>Class Status</h4>
                        <h4>Transport Status</h4>
                        <h4>Hostel Status</h4>
                        <h4>Transport Dues</h4>
                        <h4>Hostel Dues</h4>
                        <h4>Fee Dues</h4>
                        <h4>Campus</h4>
                        <h4>Faculty</h4>
                        <h4>Department</h4>
                        <h4>Semester</h4>
                        <h4>Verification Status</h4>
                    </div>

                    <div class="right">
                        @foreach($data as $key => $val)

{{--                            <h5>{{++$key}}</h5>--}}

                            @if($val->student_id!=null)
                                <h5><span class="badge badge-success">{{isset($val->student_id)?$val->student_id:'-'}}</span></h5>
                            @else
                                <h5><span class="badge badge-danger">Not Available</span></h5>
                            @endif

{{--                            @if($val->enrollment_no>0)--}}
{{--                                <h5><span class="badge badge-success">{{isset($val->enrollment_no)?$val->enrollment_no:'-'}}</span></h5>--}}
{{--                            @else--}}
{{--                                <h5><span class="badge badge-danger">Not Available</span></h5>--}}
{{--                            @endif--}}

                            <h5>{{isset($val->enrollment_no)?$val->enrollment_no:'-'}}</h5>
                            <h5><span class="badge badge-success">{{isset($val->student_name)?$val->student_name:'-'}}</span></h5>
                            <h5><span class="badge badge-success">{{isset($val->father_name)?$val->father_name:'-'}}</span></h5>


                            <h5><span class="badge badge-success">{{date('F d, Y',strtotime($val->dob))}}</span></h5>
                            <h5><span class="badge badge-success">{{isset($val->student_nic)?$val->student_nic:'-'}}</span></h5>
                            <h5><span class="badge badge-success">{{isset($val->program)?$val->program:'-'}}</span></h5>


                            @if($val->status=="Active")
                                <h5><span class="badge badge-success">{{isset($val->status)?$val->status:'-'}}</span></h5>
                            @else
                                <h5><span class="badge badge-danger">Not Active</span></h5>
                            @endif

                            @if($val->class_status=="Running")
                                <h5><span class="badge badge-success">{{isset($val->class_status)?$val->class_status:'-'}}</span></h5>
                            @else
                                <h5><span class="badge badge-danger">Not Active</span></h5>
                            @endif

                            @if($val->transport_status=="Active")
                                <h5><span class="badge badge-success">{{isset($val->transport_status)?$val->transport_status:'-'}}</span></h5>
                            @else
                                <h5><span class="badge badge-danger">Not Active</span></h5>
                            @endif


                            @if($val->hostel_status=="Active")
                                <h5><span class="badge badge-success">{{isset($val->hostel_status)?$val->hostel_status:'-'}}</span></h5>
                            @else
                                <h5><span class="badge badge-danger">Not Active</span></h5>
                            @endif

                            @if($val->transport>0)
                                <h5><span class="badge badge-danger">RS {{$val->transport}}</span></h5>
                            @else
                                <h5><span class="badge badge-success">No Dues</span></h5>
                            @endif

                            @if($val->hostel>0)
                                <h5><span class="badge badge-danger">RS {{$val->hostel}}</span></h5>
                            @else
                                <h5><span class="badge badge-success">No Dues</span></h5>
                            @endif


                            @if($val->balance>0)
                                <h5><span class="badge badge-danger">RS {{$val->hostel}}</span></h5>
                            @else
                                <h5><span class="badge badge-success">No Dues</span></h5>
                            @endif



                            <h5><span class="badge badge-success">{{isset($val->project_short_name)?$val->project_short_name:'-'}}</span></h5>
                            <h5><span class="badge badge-success">{{isset($val->faculty_short_name)?$val->faculty_short_name:'-'}}</span></h5>
                            <h5><span class="badge badge-success">{{isset($val->department_short_name)?$val->department_short_name:'-'}}</span></h5>
                            <h5><span class="badge badge-success">{{isset($val->semester)?$val->semester:'-'}}</span></h5>
                            <h5><span class="badge badge-success">Verified</span></h5>

                        @endforeach
                    </div>

                </div>

            </div>
        </div>

    </div>

</div>

<footer class="footer">
    Powered by Systems Directorate UMS Hamdard © 2022 - {{date('Y')}} Hamdard.
</footer>
<!-- ============================================================== -->
<!-- End Wrapper -->
<!-- ============================================================== -->
<!-- ============================================================== -->
<!-- All Jquery -->
<!-- ============================================================== -->



<script src="{{ asset('public/assets/node_modules/jquery/jquery-3.2.1.min.js') }}"></script>
<!-- Bootstrap popper Core JavaScript -->
<script src="{{ asset('public/assets/node_modules/popper/popper.min.js') }}"></script>
<script src="{{ asset('public/assets/node_modules/bootstrap/dist/js/bootstrap.min.js') }}"></script>
<!-- slimscrollbar scrollbar JavaScript -->
<script src="{{ asset('public/assets/dist/js/perfect-scrollbar.jquery.min.js') }}"></script>
<!--Wave Effects -->
<script src="{{ asset('public/assets/dist/js/waves.js') }}"></script>
<!--Menu sidebar -->
<script src="{{ asset('public/assets/dist/js/sidebarmenu.js') }}"></script>
<!--Custom JavaScript -->
<script src="{{ asset('public/assets/dist/js/custom.min.js') }}"></script>
<!-- ============================================================== -->
<!-- This page plugins -->
<!-- ============================================================== -->
<!--morris JavaScript -->
<script src="{{ asset('public/assets/node_modules/raphael/raphael-min.js') }}"></script>
<script src="{{ asset('public/assets/node_modules/morrisjs/morris.min.js') }}"></script>
<script src="{{ asset('public/assets/node_modules/jquery-sparkline/jquery.sparkline.min.js') }}"></script>
<link rel="stylesheet" href="{{ asset('public/assets/node_modules/html5-editor/bootstrap-wysihtml5.css') }}" />
<!-- Popup message jquery -->
<script src="{{ asset('public/assets/node_modules/toast-master/js/jquery.toast.js') }}"></script>
<script src="{{ asset('public/assets/moment.js') }}"></script>
<script src="{{ asset('public/assets/moment-with-locales.js') }}"></script>
<script src="{{ asset('public/assets/node_modules/moment/moment.js') }}"></script>
<!-- Chart JS -->
<script src="{{ asset('public/assets/dist/js/dashboard1.js') }}"></script>
<script src="{{ asset('public/assets/node_modules/toast-master/js/jquery.toast.js') }}"></script>
<script src="{{ asset('public/assets/dist/js/jquery.webticker.min.js') }}"></script>
<script src="{{ asset('public/assets/dist/js/fastclick.js') }}"></script>
<script src="{{ asset('public/assets/dist/js/web-ticker.js') }}"></script>
<script src="{{ asset('public/assets/node_modules/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('public/assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js') }}"></script>
<link href="{{ asset('public/assets/node_modules/select2/dist/js/select2.css') }}" rel="stylesheet">
<script src="{{ asset('public/assets/node_modules/select2/dist/js/select2.js') }}"></script>
<script src="{{ asset('public/assets/js/app.js') }}"></script>

</body>

</html>



{{--@extends('layout.main')--}}
{{--@section('title','Verified Data')--}}

{{--@section('main')--}}

{{--    <div class="row page-titles">--}}
{{--        <div class="col-md-6 align-self-center">--}}
{{--            <h4 class="text-themecolor">Verified Data</h4>--}}
{{--        </div>--}}
{{--        <div class="col-md-6 align-self-center text-right">--}}
{{--            <div class="d-flex justify-content-end align-items-center">--}}

{{--            </div>--}}
{{--        </div>--}}
{{--    </div>--}}
{{--    @if ($errors->any())--}}
{{--        <div class="alert alert-danger">--}}
{{--            <ul>--}}
{{--                @foreach ($errors->all() as $error)--}}
{{--                    <li>{{ $error }}</li>--}}
{{--                @endforeach--}}
{{--            </ul>--}}
{{--        </div>--}}
{{--    @endif--}}
{{--    <div class="row">--}}
{{--        <div class="col-md-12">--}}

{{--            <div class="card">--}}

{{--                <div class="card-body">--}}
{{--                    <h4 class="card-title"></h4>--}}
{{--                    <h6 class="card-subtitle"></h6>--}}
{{--                    <div class="table-responsive m-t-40">--}}
{{--                        <table id="example23"--}}
{{--                               class="display nowrap table table-hover table-striped table-bordered"--}}
{{--                               cellspacing="0" width="100%">--}}
{{--                            <thead>--}}
{{--                            <tr>--}}
{{--                                <th>S.No</th>--}}
{{--                                <th>ENROLLMENT NO</th>--}}
{{--                                <th>STUDENT NAME</th>--}}
{{--                                <th>FATHER NAME</th>--}}
{{--                                <th>DOB</th>--}}
{{--                                <th>LAST EXAM YEAR</th>--}}
{{--                                <th>PROGRAM</th>--}}
{{--                                <th>STATUS</th>--}}



{{--                            </tr>--}}
{{--                            </thead>--}}
{{--                            <tbody>--}}

{{--                            @foreach($data as $key => $val)--}}
{{--                                <tr>--}}
{{--                                    <td>{{++$key}}</td>--}}
{{--                                    <td>{{$val->enrollment_no}}</td>--}}
{{--                                    <td>{{$val->student_name}}</td>--}}
{{--                                    <td>{{$val->father_name}}</td>--}}
{{--                                    <td>{{$val->dob}}</td>--}}
{{--                                    <td>{{$val->last_exam}}</td>--}}
{{--                                    <td>{{$val->program}}</td>--}}
{{--                                    <td>Verified</td>--}}
{{--                                </tr>--}}

{{--                            @endforeach--}}
{{--                            </tbody>--}}
{{--                        </table>--}}
{{--                    </div>--}}
{{--                </div>--}}

{{--            </div>--}}




{{--        </div>--}}

{{--    </div>--}}


{{--@endsection--}}


{{--@section('script')--}}
{{--    <script src="{{ asset('public/assets/node_modules/datatables.net/js/jquery.dataTables.min.js') }}"></script>--}}
{{--    <script src="{{ asset('public/assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js') }}"></script>--}}

{{--    <!-- start - This is for export functionality only -->--}}
{{--    <script src="https://cdn.datatables.net/buttons/1.5.1/js/dataTables.buttons.min.js"></script>--}}
{{--    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.flash.min.js"></script>--}}
{{--    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>--}}
{{--    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/pdfmake.min.js"></script>--}}
{{--    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/vfs_fonts.js"></script>--}}
{{--    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.html5.min.js"></script>--}}
{{--    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.print.min.js"></script>--}}
{{--    <!-- end - This is for export functionality only -->--}}

{{--    <script>--}}
{{--        $(document).ready(function() {--}}
{{--            // responsive table--}}

{{--            $('#example23').DataTable({--}}
{{--                responsive: true,--}}
{{--                dom: 'Bfrtip',--}}
{{--                order: true,--}}
{{--                // buttons: [--}}
{{--                //     'copy', 'csv', 'excel', 'pdf', 'print'--}}
{{--                // ]--}}
{{--            });--}}
{{--            $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass('btn btn-primary mr-1');--}}
{{--        });--}}
{{--    </script>--}}
{{--@endsection--}}
