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
    <title>Hamdard University Degree Verification</title>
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
        <p class="loader__label">Hamdard University Degree Verification Portal</p>
    </div>
</div>

<div id="main-wrapper">
    <style>
        .ver_con {
            position: relative;
        }

        .ver_con::before {
            content: "";
            width: 100%;
            height: 60px;
            position: absolute;
            top: 0;
            background: #008000;
            left: 0;
        }

        @media screen and (max-width: 600px){
            .ver_con .row {margin-top: 170px;}
        }
    </style>

{{--    <header class="topbar" style="position: absolute;top: 0px;">--}}
{{--        <nav class="navbar top-navbar navbar-expand-md navbar-dark">--}}

{{--        </nav>--}}
{{--    </header>--}}

    <div class="">



        <div class="container-fluid justify-content-center d-flex align-items-center ver_con" style="height: 100vh">
            @if ($errors->any())--}}
                    <div class="alert alert-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            <div class="row w-100">
                <div class="col-12">

                    <div class="card pt-4">
                        <h1 class="text-center">Hamdard University Verification</h1>
                        <div class="card-body">
{{--                            <h4 class="card-title">Faqs with accordion</h4>--}}
{{--                            <h6 class="card-subtitle">add class<code>minimal-faq</code> to accordion for clean faq</h6>--}}
                            <div class="table-responsive m-t-40">
                                <table id="example23"
                                       class="display nowrap table table-hover table-striped table-bordered"
                                       cellspacing="0" width="100%">
                                    <thead>
                                    <tr>
                                        <th>S.No</th>
                                        <th>ENROLLMENT NO</th>
                                        <th>STUDENT NAME</th>
                                        <th>FATHER NAME</th>
                                        <th>DOB</th>
                                        <th>LAST EXAM YEAR</th>
                                        <th>PROGRAM</th>
                                        <th>STATUS</th>

                                    </tr>
                                    </thead>
                                    <tbody>

                                    @foreach($data as $key => $val)
                                        <tr>
                                            <td>{{++$key}}</td>
                                            <td>{{$val->enrollment_no}}</td>
                                            <td>{{$val->student_name}}</td>
                                            <td>{{$val->father_name}}</td>
                                            <td>{{date('F d, Y',strtotime($val->dob))}}</td>
                                            <td>{{$val->last_exam}}</td>
                                            <td>{{$val->program}}</td>
                                            <td><span class="badge badge-success">Verified</span></td>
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


    <footer class="footer" style="position: fixed !important;     bottom: 0px;">
        Powered by Systems Directorate UMS Hamdard © 2022 - {{date('Y')}} Hamdard.
    </footer>

</div>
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
