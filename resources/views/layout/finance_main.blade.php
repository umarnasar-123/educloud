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
    <title>UMS - @yield('title')</title>
    <!-- This page CSS -->
    <!-- chartist CSS -->
    <link href="{{ asset('/public/finance_assets/assets/node_modules/morrisjs/morris.css') }}" rel="stylesheet">
    <link rel="stylesheet" type="text/css"
        href="{{ asset('/public/assets/node_modules/datatables.net-bs4/css/dataTables.bootstrap4.css') }}">
    <link rel="stylesheet" type="text/css"
        href="{{ asset('/public/assets/node_modules/datatables.net-bs4/css/responsive.dataTables.min.css') }}">

    <link href="{{ asset('/public/finance_assets/assets/node_modules/wizard/steps.css') }}" rel="stylesheet">
    <link href="{{ asset('/public/finance_assets/assets/css/style.css') }}" rel="stylesheet">
    <link href="{{ asset('/public/finance_assets/assets/reports/style.css') }}" rel="stylesheet">

    <link href="{{ asset('/public/finance_assets/assets/dist/css/pages/form-icheck.css') }}" rel="stylesheet">
    <link href="{{ asset('/public/finance_assets/assets/node_modules/icheck/skins/all.css') }}" rel="stylesheet">
    <link
        href="{{ asset('/public/finance_assets/assets/node_modules/bootstrap-daterangepicker/daterangepicker.css') }}"
        rel="stylesheet">
    <link
        href="{{ asset('/public/finance_assets/assets/node_modules/bootstrap-datepicker/bootstrap-datepicker.min.css') }}"
        rel="stylesheet" type="text/css" />
    <link href="{{ asset('/public/finance_assets/assets/node_modules/clockpicker/dist/jquery-clockpicker.min.css') }}"
        rel="stylesheet">
    <link href="{{ asset('/public/finance_assets/assets/node_modules/sweetalert2/dist/sweetalert2.min.css') }}"
        rel="stylesheet">
    {{--    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css"/> --}}
    <!--Toaster Popup message CSS -->
    {{--        <link href="{{asset('public/assets/node_modules/toast-master/css/jquery.toast.css')}}" rel="stylesheet"> --}}
    <!-- Custom CSS -->
    <link href="{{ asset('/public/finance_assets/assets/dist/css/style.min.css') }}" rel="stylesheet">
    <link href="{{ asset('/public/finance_assets/assets/node_modules/select2/dist/css/select2.css') }}"
        rel="stylesheet">
    <link href="{{ asset('/public/finance_assets/assets/dist/css/pages/error-pages.css') }}" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.1/css/all.min.css"
      crossorigin="anonymous">
      <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs4.min.css" rel="stylesheet">




</head>

<body class="skin-default fixed-layout">
    <style>

        /* Increase the dropdown height */
        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 35px;
            position: absolute;
            top: 1px;
            right: 1px;
            width: 20px;
        }
        .expened-text{
            font-size: 15px !important;

        }
        .select2-container{
            font-size: 15px !important;

        }
        .select2-container--default .select2-selection--single .select2-selection__rendered {
    color: #000000;
    font-weight: 600;
    line-height: 36px;
}
      
        .select2-container .select2-selection--single {
            box-sizing: border-box;
            cursor: pointer;
            display: block;
            height: 37px;
            user-select: none;
            -webkit-user-select: none;
        }
        .select2-container {
           width: 150px


        }
        .expened-text{
    color: #000000;
    font-weight: 500;

        }
        .footer{
            background-color: #e4e9ec !important ;
            text-align: center;

        }
        .page-wrapper , .footer
        {
            margin-left: 46px !important;
        }
    </style>
    <!-- ============================================================== -->
    <!-- Preloader - style you can find in spinners.css -->
    <!-- ============================================================== -->
    <div class="preloader">
        <div class="loader">
            <div class="loader__figure"></div>
            <p class="loader__label">Hamdard Management</p>
        </div>
    </div>
    <!-- ============================================================== -->
    <!-- Main wrapper - style you can find in pages.scss -->
    <!-- ============================================================== -->
    <div id="main-wrapper">
        <!-- ============================================================== -->
        <!-- Topbar header - style you can find in pages.scss -->
        <!-- ============================================================== -->
        @include('components.finance.finance_header')
        <!-- ============================================================== -->
        <!-- End Topbar header -->
        <!-- ============================================================== -->
        <!-- ============================================================== -->
        <!-- Left Sidebar - style you can find in sidebar.scss  -->
        <!-- ============================================================== -->
        @include('components.finance.finance_sidebar')
        <!-- ============================================================== -->
        <!-- End Left Sidebar - style you can find in sidebar.scss  -->
        <!-- ============================================================== -->
        <!-- ============================================================== -->
        <!-- Page wrapper  -->
        <!-- ============================================================== -->
        <div class="page-wrapper">
            <!-- ============================================================== -->
            <!-- Container fluid  -->
            <!-- ============================================================== -->
            <div class="container-fluid">
                @yield('main')
            </div>
            <!-- ============================================================== -->
            <!-- End Container fluid  -->
            <!-- ============================================================== -->
        </div>
        <!-- ============================================================== -->
        <!-- End Page wrapper  -->
        <!-- ============================================================== -->
        <!-- ============================================================== -->
        <!-- footer -->
        <!-- ============================================================== -->
        <footer class="footer">
            <strong>Powered by Systems Directorate <a href="https://www.hamdard.edu.pk/" target="_blank">UMS
                    Hamdard</a></strong>
            © 2022 - {{ date('Y') }} Hamdard.
        </footer>
        <!-- ============================================================== -->
        <!-- End footer -->
        <!-- ============================================================== -->
    </div>
    <!-- ============================================================== -->
    <!-- End Wrapper -->
    <!-- ============================================================== -->
    <!-- ============================================================== -->
    <!-- All Jquery -->
    <!-- ============================================================== -->
    <script src="{{ asset('/public/finance_assets/assets/node_modules/jquery/jquery-3.2.1.min.js') }}"></script>
    <!-- Bootstrap popper Core JavaScript -->
    <script src="{{ asset('/public/finance_assets/assets/node_modules/popper/popper.min.js') }}"></script>
    <script src="{{ asset('/public/finance_assets/assets/node_modules/bootstrap/dist/js/bootstrap.min.js') }}"></script>
    <!-- slimscrollbar scrollbar JavaScript -->
    <script src="{{ asset('/public/finance_assets/assets/dist/js/perfect-scrollbar.jquery.min.js') }}"></script>
    <!--Wave Effects -->
    <script src="{{ asset('/public/finance_assets/assets/dist/js/waves.js') }}"></script>
    <!--Menu sidebar -->
    <script src="{{ asset('/public/finance_assets/assets/dist/js/sidebarmenu.js') }}"></script>
    <!--Custom JavaScript -->
    <script src="{{ asset('/public/finance_assets/assets/dist/js/custom.min.js') }}"></script>
    <!-- ============================================================== -->
    <!-- This page plugins -->
    <!-- ============================================================== -->
    <!--morris JavaScript -->
    <script src="{{ asset('/public/finance_assets/assets/node_modules/raphael/raphael-min.js') }}"></script>
    <script src="{{ asset('/public/finance_assets/assets/node_modules/morrisjs/morris.min.js') }}"></script>
    <script src="{{ asset('/public/finance_assets/assets/node_modules/jquery-sparkline/jquery.sparkline.min.js') }}">
    </script>
    <link rel="stylesheet"
        href="{{ asset('/public/finance_assets/assets/node_modules/html5-editor/bootstrap-wysihtml5.css') }}" />
    <!-- Popup message jquery -->
    <script src="{{ asset('/public/finance_assets/assets/moment.js') }}"></script>
    <script src="{{ asset('/public/finance_assets/assets/moment-with-locales.js') }}"></script>
    <script src="{{ asset('/public/finance_assets/assets/node_modules/moment/moment.js') }}"></script>
    <!-- Chart JS -->
    <script src="{{ asset('/public/finance_assets/assets/dist/js/dashboard1.js') }}"></script>
    {{-- <script src="{{asset('/finance_public/assets/public/assets/node_modules/toast-master/js/jquery.toast.js')}}"></script> --}}
    <script src="{{ asset('/public/finance_assets/assets/dist/js/jquery.webticker.min.js') }}"></script>
    <script src="{{ asset('/public/finance_assets/assets/dist/js/fastclick.js') }}"></script>
    <script src="{{ asset('/public/finance_assets/assets/dist/js/web-ticker.js') }}"></script>
    <script src="{{ asset('/public/assets/node_modules/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js') }}"></script>
    <link href="{{ asset('/public/finance_assets/assets/node_modules/select2/dist/js/select2.css') }}"
        rel="stylesheet">
    <script src="{{ asset('/public/finance_assets/assets/node_modules/select2/dist/js/select2.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous">
    </script>
    {{-- <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script> --}}
     {{-- <script src="{{asset('')}}"></script> --}}
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs4.min.js"></script>
    <script src="{{ asset('public/assets/swal-alert.js') }}"></script>
    @yield('script')

    <script>


//Inspect element block code

// let fnPressed = false;
// let ctrlPressed = false;
// let altPressed = false;

// function enableInspectMode() {
//     return fnPressed && ctrlPressed && altPressed;
// }

// function isLiveSite() {
//     return window.location.hostname.startsWith('ums.hamdard.edu.pk');
// }

// function isLocalhost() {
//     return window.location.hostname.startsWith('localhost');
// }

// if (isLiveSite()) {
//     document.addEventListener('contextmenu', function(event) {
//         if (!enableInspectMode()) {
//             event.preventDefault(); 
//         }
//     });

//     document.addEventListener('keydown', function(event) {
//         if (event.key === 'Control') ctrlPressed = true;
//         if (event.key === 'Alt') altPressed = true;

//         if (event.key === 'F12') {
//             if (!enableInspectMode()) {
//                 event.preventDefault(); 
//             }
//         }

//         if (
//             (event.ctrlKey && event.shiftKey && event.key === 'I') || 
//             (event.ctrlKey && event.shiftKey && event.key === 'J') || 
//             (event.ctrlKey && event.key === 'U') 
//         ) {
//             if (!enableInspectMode()) {
//                 event.preventDefault(); 
//             }
//         }
//     });

//     document.addEventListener('keyup', function(event) {
//         if (event.key === 'Control') ctrlPressed = false;
//         if (event.key === 'Alt') altPressed = false;
//     });

//     document.addEventListener('keydown', function(event) {
//         if (event.key === 'F12' && enableInspectMode()) {
//             fnPressed = true; 
//         }
//     });
// } else if (isLocalhost()) {
//     console.log('Inspect element is enabled on localhost.');
// }


///////////////////////////////////////////////////////////////////////////////////////




        $(document).ready(function() {
            // Initialize Select2
            $('.select2').select2();
        });
    </script>
</body>

</html>
