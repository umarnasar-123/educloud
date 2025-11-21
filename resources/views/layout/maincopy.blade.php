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
    <title>@yield('title')</title>
    <!-- This page CSS -->
    <!-- chartist CSS -->
    <link href="{{ asset('public/assets/node_modules/morrisjs/morris.css') }}" rel="stylesheet">
    <link rel="stylesheet" type="text/css"
        href="{{ asset('public/assets/node_modules/datatables.net-bs4/css/dataTables.bootstrap4.css') }}">
    <link rel="stylesheet" type="text/css"
        href="{{ asset('public/assets/node_modules/datatables.net-bs4/css/responsive.dataTables.min.css') }}">

    <link href="{{ asset('public/assets/node_modules/wizard/steps.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('public/assets/node_modules/html5-editor/bootstrap-wysihtml5.css') }}" />
    <link href="{{ asset('public/assets/css/style.css') }}" rel="stylesheet">
    <link href="{{ asset('public/assets/dist/css/pages/form-icheck.css') }}" rel="stylesheet">
    <link href="{{ asset('public/assets/node_modules/icheck/skins/all.css') }}" rel="stylesheet">
    <link href="{{ asset('public/assets/node_modules/bootstrap-daterangepicker/daterangepicker.css') }}"
        rel="stylesheet">
    <link href="{{ asset('public/assets/node_modules/bootstrap-datepicker/bootstrap-datepicker.min.css') }}"
        rel="stylesheet" type="text/css" />
    <link href="{{ asset('public/assets/node_modules/clockpicker/dist/jquery-clockpicker.min.css') }}"
        rel="stylesheet">
    <link href="{{ asset('public/assets/node_modules/sweetalert2/dist/sweetalert2.min.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
    <!--Toaster Popup message CSS -->
    <link href="{{ asset('public/assets/node_modules/toast-master/css/jquery.toast.css') }}" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="{{ asset('public/assets/dist/css/style.min.css') }}" rel="stylesheet">
    <link href="{{ asset('public/assets/node_modules/select2/dist/css/select2.css') }}" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('public/assets/node_modules/dropify/dist/css/dropify.min.css') }}">

    <!-- Popup CSS -->
    <link href="{{ asset('public/assets/node_modules/Magnific-Popup-master/dist/magnific-popup.css') }}"
        rel="stylesheet">

    <link href="{{ asset('public/assets/dist/css/pages/user-card.css') }}" rel="stylesheet">

    <link href="{{ asset('public/assets/dist/css/pages/ribbon-page.css') }}" rel="stylesheet">


    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">

    <link rel="stylesheet" href="//code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
    <!-- Other head elements -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">

    <link href="{{ asset('public/assets/node_modules/dropzone-master/dist/dropzone.css') }}" rel="stylesheet" type="text/css" />

    <!-- Dashboard 1 Page CSS -->
    {{--    <link href="{{asset('public/assets/dist/css/pages/dashboard1.css')}}" rel="stylesheet"> --}}
    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>-->
    <!--    <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>-->
    <!--[endif]-->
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

        .more-text {
            display: none;
        }

        .more-text-inside {
            display: none;
        }

        span.btnreadmore_dataTb {
            text-wrap: wrap;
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


        @media screen and (max-width:600px) {
            nav.navbar.navbar-expand-lg.navbar-dark.bg-dark {
                position: fixed;
                top: 23px;
                z-index: 999;
                background: transparent !important;
                left: 0px !important;
                padding: 0px !important;
                width: 100%;
            }

            ul.navbar-nav.mr-auto {
                display: flex;
                align-items: center;
            }

            ul.navbar-nav.mr-auto li.nav-item:first-child {
                opacity: 0;
            }

            div#main_nav {
                background: #000;
                padding: 0px 10px;
                margin-top: 17px;
            }

            nav.navbar.navbar-expand-lg.navbar-dark.bg-dark button.navbar-toggler {
                padding: 0 !important;
                border: 0px !important;
                margin-left: 80px;
            }
        }

        .multiple-modals .modal.show {
            display: block !important;
        }

        /* .modal-content {
                width: max-content !important;

            } */

        table.table.table-active {
            height: 330px !important;
            display: block;
            overflow: scroll;
        }

        .modal-dialog.modal-xl {
            margin: 0 auto;
            /* width: 100% !important; */
        }
        .modal-content {
    /* background-color: white; */
    width: calc(100% - 40px) !important; /* Full width minus left and right margins */
    max-height: calc(100vh - 20px) !important; /* Full height minus top and bottom margins */
    overflow-y: auto !important;
        }
    </style>
    @yield('style')

</head>

<body class="horizontal-nav skin-megna fixed-layout">
    <!-- ============================================================== -->
    <!-- Preloader - style you can find in spinners.css -->
    <!-- ============================================================== -->
    <div id="loader" class="loader-container2">
        <div class="loader2"></div>
    </div>
    <div class="preloader">
        <div class="loader">
            <div class="loader__figure"></div>
            <p class="loader__label">Hamdard UMS</p>
        </div>
    </div>
    <!-- ============================================================== -->
    <!-- Main wrapper - style you can find in pages.scss -->
    <!-- ============================================================== -->
    <div id="main-wrapper">
        <!-- ============================================================== -->
        <!-- Topbar header - style you can find in pages.scss -->
        <!-- ============================================================== -->
        @include('components.header')

        <!-- ============================================================== -->
        <!-- End Topbar header -->
        <!-- ============================================================== -->
        <!-- ============================================================== -->
        <!-- Left Sidebar - style you can find in sidebar.scss  -->
        <!-- ============================================================== -->
        @include('components.sidebar')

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
                <input type="hidden" id="current_page_route_name" class="current_page_route_name"
                    value="{{ Route::currentRouteName() }}">
                <!-- Your other HTML content here -->


                @php
                    use Illuminate\Support\Str;
                    $currentUrl = request()->url();
                @endphp

                @if (Str::contains($currentUrl, 'studentcenter'))
                    <button type="button" class="btn btn-primary" id="btn_search_name_1" style="margin-top: 22px;">Main
                        Search</button>
                @endif

                <!-- Your other HTML content here -->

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

        <!-- sample modal content NOTICE POPUP -->
        {{-- <div class="modal-container multiple-modals"> --}}
        <div id="page_rights_modal" class="modal bs-example-modal-lg" tabindex="-1" role="dialog"
            aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
            <div class="modal-dialog modal-xl">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">Page Access Rights
                        </h4>
                        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                    </div>

                    <div class="modal-body">
                        <div class="container-fluid p-0">
                            <div class="row heading-blue">
                                <h5>Users having Access Rights on Page</h5>
                            </div>
                            <div style="text-align:justify;color:maroon">
                                This page is used to show the users having access rights on the selected page, and you
                                can
                                remove page access right if not needed.<br><br>
                            </div>

                            <table class="table table-active">
                                <thead>
                                    <tr>
                                        <th>Picture</th>
                                        <th>Emp Id</th>
                                        <th>Employee</th>
                                        <th>Project</th>
                                        <th>Faculty</th>
                                        <th>Designation</th>
                                        <th>Assign By</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody id="page_rights_tbody">

                                </tbody>
                                <thead>
                                    <tr>
                                        <th>Role</th>
                                        <th></th>
                                        <th></th>
                                        <th></th>
                                        <th></th>
                                        <th></th>
                                        <th></th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody id="page_rights_role_tbody">

                                </tbody>
                            </table>
                        </div>

                    </div>

                </div>
            </div>
        </div>
        {{-- </div> --}}

        <!-- sample modal content NOTICE POPUP -->
        <div id="role_employees_modal" class="modal bs-example-modal-lg" tabindex="-1" role="dialog"
            aria-labelledby="role_employees_modalLabel" aria-hidden="true" style="display: none;">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header" style="background: green; color: white;">
                        <h4 class="modal-title">Role Employees
                        </h4>
                        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                    </div>

                    <div class="modal-body" style="background: #ebe7e7;">
                        <div class="container-fluid p-0">
                            <div class="row heading-blue">
                                <h5>Users having Access Rights on Page</h5>
                            </div>
                            <div style="text-align:justify;color:maroon">
                                This page is used to show the users having access rights on the selected page, and you
                                can
                                remove page access right if not needed.<br><br>
                            </div>

                            <table class="table table-active">
                                <thead>
                                    <tr>
                                        <th>Picture</th>
                                        <th>Emp Id</th>
                                        <th>Employee</th>
                                        <th>Project</th>
                                        <th>Faculty</th>
                                        <th>Designation</th>
                                        <th>Assign By</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody id="role_employees_tbody">

                                </tbody>
                            </table>
                        </div>

                    </div>

                </div>
            </div>
        </div>
        <!-- ============================================================== -->
        <!-- End footer -->
        <!-- ============================================================== -->
    </div>
    <!-- ============================================================== -->
    <!-- End Wrapper -->
    <!-- ============================================================== -->

    <div class="modal bs-example-modal-lg modal_student_search" tabindex="-1" role="dialog"
        aria-labelledby="myLargeModalLabel" aria-hidden="true" style="display: none;">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="myLargeModalLabel"><b>Student Search ..........</b></h4>
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                </div>

                <div class="modal-body">
                    <h4>Student Searching</h4>
                    <p style="color:#800000">This page is used to search students for related task, and you can search
                        only those students for which you have grant access.</p>

                    <div class="row">
                        <a target="_blank" href="{{ route('all-student-data-search') }}"
                            class="btn btn-primary all_student_report">Student Report</a>
                        {{--                    <button class="btn btn-primary">Reset</button> --}}

                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="control-label">Search Student by name,Class Code,ID</label>
                                <input type="text" id="code_id_name" name="code_id_name" class="form-control"
                                    placeholder="Search Student by name,Class Code,ID">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="control-label">Search Student by Father Name</label>
                                <input type="text" id="f_name" class="form-control"
                                    placeholder="Search Student by Father Name">
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="wfirstName2">Student Status </label>
                                <select class="custom-select form-control" id="status" name="country_status">
                                    <option value="" selected="selected">All</option>
                                    <option value="Active">Active</option>
                                    <option value="Non_Active">Non Active</option>

                                </select>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="m-t-25">
                                <button class="btn btn-primary" id="filter_stud">Search</button>
                            </div>
                        </div>
                    </div>
                </div>

                <div id="studentsContainer">

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-danger waves-effect text-left"
                        data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <!-- ============================================================== -->
    <!-- All Jquery -->
    <!-- ============================================================== -->
    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
    <script>
        AOS.init();
    </script>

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
{{--    <link href="{{ asset('public/assets/node_modules/select2/dist/js/select2.css') }}" rel="stylesheet">--}}
    <script src="{{ asset('public/assets/node_modules/select2/dist/js/select2.js') }}"></script>
    <script src="{{ asset('public/assets/js/app.js') }}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <script src="//unpkg.com/alpinejs" defer></script>
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
    <script src="{{asset('public/js/sweetalert.js')}}"></script>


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



        $(function() {
            $('#chat, #msg, #comment, #todo').perfectScrollbar();
            $('.select2').select2({
                width: 'resolve'
            });
        });



        $(document).ready(function() {
            $.toast({
                heading: 'sdssdsddddddddd',
                text: 'Use the predefined ones, or specify a custom position object.',
                position: 'top-right',
                loaderBg: '#ff6849',
                icon: 'info',
                hideAfter: 3500,
                stack: 6
            });

            $(".btnreadmore_dataTb").hide();

            $(".btnreadmoreTb").click(function() {

                var readmorebtn = $(this).text();
                if (readmorebtn == 'Read more') {
                    $(this).parent().find('span').show();
                    $(this).text('Read less');
                } else {
                    $(this).parent().find('span').hide();
                    $(this).text('Read more');

                }

            });
        });

        /*document.addEventListener('contextmenu', event => event.preventDefault());

         document.onkeydown = function(e) {
             if(event.keyCode == 123) {
                 return false;
             }
             if(e.ctrlKey && e.shiftKey && e.keyCode == 'I'.charCodeAt(0)) {
                 return false;
             }
             if(e.ctrlKey && e.shiftKey && e.keyCode == 'C'.charCodeAt(0)) {
                 return false;
             }
             if(e.ctrlKey && e.shiftKey && e.keyCode == 'J'.charCodeAt(0)) {
                 return false;
             }
             if(e.ctrlKey && e.keyCode == 'U'.charCodeAt(0)) {
                 return false;
             }
         }*/
        var CSRF_TOKEN = $('meta[name="csrf-token"]').attr('content');
        //  Trial Start

        // $("#get_right").click(function () {
        //     var table = $('#rights_to_user_by_permission').DataTable({
        //         processing: true,

        //         serverSide: true,

        //         responsive: true,

        //         ajax: {
        //             url: '/get_page_permission_session'
        //         },
        //         columns: [
        //             {data: 'emp_id', name: 'emp_id'},
        //             {data: 'picture', name: 'picture '},
        //             {data: 'emp_name', name: 'emp_name'},
        //             {data: 'project', name: 'project'},
        //             {data: 'designation', name: 'designation'},
        //             {data: 'action', name: 'action'},

        //         ]
        //     });

        //     $('#permiision-modal').modal('toggle');

        //     /*     $.ajax({
        //              type: "GET",
        //              url: '/get_page_permission_session',
        //              data: {_token: CSRF_TOKEN},
        //              success: function (response) {
        //                  $('#rights_to_user_by_permission').html(response.html);
        //                  $('#permiision-modal').modal('toggle');
        //              }
        //          });*/

        // });




        //  Trial End

        $("#hr_notify").click(function() {
            var html = '';
            $.ajax({
                type: "GET",
                url: '{{ route('notification') }}',
                data: $(this).serialize(),
                success: function(response) {
                    console.log(response);
                    //  var jsonData = JSON.parse(response.data);
                    var html = '';
                    $.each(response.response.data, function(i, v) {
                        console.log(v.note_time)

                        html += '<a href="{{ route('all-notification') }}">';
                        html +=
                            '<div class="btn btn-success btn-circle"><i class="ti-calendar"></i></div>';
                        html += ' <div class="mail-contnet">';
                        html += ' <h5>' + v.title + '</h5> <span class="">' + v.description +
                            '</span> <span class="time">' + moment(v.note_time).format(
                                'MMMM Do YYYY, h:mm:ss a') + '</span>  </div></a>';
                    })
                    $('.message-noti').html(html);
                }
            });

        });

        $(document).ready(function() {

            $('#loginform').submit(function(e) {
                e.preventDefault();
                $.ajax({
                    type: "POST",
                    url: 'login.php',
                    data: $(this).serialize(),
                    success: function(response) {
                        var jsonData = JSON.parse(response);

                        // user is logged in successfully in the back-end
                        // let's redirect
                        if (jsonData.success == "1") {
                            location.href = 'my_profile.php';
                        } else {
                            alert('Invalid Credentials!');
                        }
                    }
                });
            });
        });

        function revokepermission(emp_id, permission_id) {
            swal('Any fool can use a computer')

            if (emp_id != "" && permission_id != "") {

                swal({
                        title: "Are you sure?",
                        text: "Once deleted, user will not be able to view this page!",
                        icon: "warning",
                        buttons: true,
                        dangerMode: true,
                    })
                    .then((willDelete) => {
                        if (willDelete) {

                            $.ajax({
                                type: "POST",
                                url: '/revole/permission',
                                data: {
                                    _token: CSRF_TOKEN,
                                    "emp_id": emp_id,
                                    "permission_id": permission_id
                                },
                                success: function(response) {
                                    console.log(response.status)
                                    if (response.status) {
                                        swal(response.msg, {
                                            icon: "success",
                                        });
                                        $('#permiision-modal').modal('toggle');
                                    }

                                }
                            });
                        } else {
                            swal(response.msg);
                        }
                    });


            }

        }
    </script>


    @yield('script')
</body>

{{-- <script>

    setTimeout(function() {

        jQuery( "ul#sidebarnav li ul.collapse li.ib-hr" ).click(function() {
            if(jQuery('li.ib-hr ul.collapse.in li.ib-hr:has(> ul li)')) {

                    jQuery('li.ib-hr ul.collapse.in li.ib-hr a').removeClass('has-arrow');

                }
        });

    }, 5000);

</script> --}}

{{--
<script type="text/javascript">
    /// some script

    // jquery ready start
    $(document).ready(function() {
        // jQuery code

        //////////////////////// Prevent closing from click inside dropdown
        $(document).on('click', '.dropdown-menu2', function(e) {
            e.stopPropagation();
            // alert("The paragraph was clicked.");
        });

        $('ul.navbar-nav li a a').click();

        // $("ul.navbar-nav li a").click(function(){
        //     alert("The paragraph was clicked.");
        // });

        // make it as accordion for smaller screens
        // if ($(window).width() < 992) {
            $('.dropdown-menu2 a').click(function(e) {
                e.preventDefault();
                if ($(this).next('.submenu2').length) {
                    $(this).next('.submenu2').toggle();
                }
                $('.dropdown2').on('hide.bs.dropdown2', function() {
                    $(this).find('.submenu2').hide();
                })
            });
        // }

    }); // jquery end
</script> --}}


<script type="text/javascript">
    /// some script

    // jquery ready start
    $(document).ready(function() {
        $(document).on('click', '.dropdown-menu', function(e) {
            e.stopPropagation();
        });
        $('.dropdown-menu a').click(function(e) {
            var submenu = $(this).next('.submenu');
            if (submenu.length) {
                e.preventDefault();
                submenu.toggle();
            }
            $('.dropdown').on('hide.bs.dropdown', function() {
                $(this).find('.submenu').hide();
            })
        });


    }); // jquery end
</script>


{{-- GET RIGHTS  --}}

<script>
    $(document).ready(function() {
        $('#get_right_aclon').click(function(e) {
            e.preventDefault();
            $("#loader").show();
            var current_page_route_name = $('#current_page_route_name').val();
            $.ajax({
                url: "{{ route('page-rights-get') }}",
                type: "GET",
                data: {
                    current_page_route_name: current_page_route_name
                },
                success: function(data) {
                    $('#page_rights_tbody').empty().append(data.page_rights_append_row);
                    $('#page_rights_role_tbody').empty().append(data
                        .page_rights_role_tbody);
                    $('#page_rights_modal').modal('show');
                    $("#loader").hide();

                }
            })
            // alert(id);
        });
    });

    $(document).on('click', '.page_rights_delete', function() {
        var emp_id = $(this).attr('data-emp_id');
        var page_no = $(this).attr('data-page_no');
        // Perform AJAX request to delete the selected items
        $.ajax({
            url: "{{ url('/page/rights/delete') }}",
            type: "GET",
            data: {
                'page_no': page_no,
                'emp_id': emp_id
            },
            success: function(response) {
                if (response.success) {
                    // Perform any necessary actions on success
                    // (e.g., remove the deleted items from the UI)
                    toastr.options = {
                        "showDuration": "300",
                        "hideDuration": "6000",
                        "timeOut": "9000",
                    }
                    toastr.error('Deleted Successfully.');
                    $('#page_rights_delete' + emp_id).remove();
                }
                if (response.error) {
                    toastr.options = {
                        "showDuration": "300",
                        "hideDuration": "6000",
                        "timeOut": "9000",
                    }
                    toastr.error(
                        'Page number not provided. Please provide a valid page number before delete rights.'
                    );
                }
            }
        });
    });



    $(document).on('click', '.page_rights_role_delete', function() {
        var role_id = $(this).attr('data-role_id');
        var page_no = $(this).attr('data-page_no_role');
        // Perform AJAX request to delete the selected items
        $.ajax({
            url: "{{ url('/page/rights/role/delete') }}",
            type: "GET",
            data: {
                'page_no': page_no,
                'role_id': role_id
            },
            success: function(response) {
                if (response.success) {
                    // Perform any necessary actions on success
                    // (e.g., remove the deleted items from the UI)
                    toastr.options = {
                        "showDuration": "300",
                        "hideDuration": "6000",
                        "timeOut": "9000",
                    }
                    toastr.error('Deleted Successfully.');
                    $('#page_rights_role_delete' + role_id).remove();
                }
                if (response.error) {
                    toastr.options = {
                        "showDuration": "300",
                        "hideDuration": "6000",
                        "timeOut": "9000",
                    }
                    toastr.error(
                        'Page number not provided. Please provide a valid page number before delete rights.'
                    );
                }
            }
        });
    });

    // get_role_user
    $(document).on('click', '.get_role_user', function() {
        var role_id = $(this).attr('data-role_id');
        $("#loader").show();

        // Perform AJAX request to delete the selected items
        $.ajax({
            url: "{{ url('/page/rights/get/role/user') }}",
            type: "GET",
            data: {
                'role_id': role_id
            },
            success: function(data) {
                // role_employees_append_row
                $('#role_employees_tbody').empty().append(data.role_employees_append_row);
                $('#role_employees_modal').modal('show');
                $("#loader").hide();
            }
        });
    });












    // ====================================================



    $("#btn_search_name_1").on('click', function() {
        $('.modal_student_search').modal('show');
    })
    $("#btn_search_name_2").on('click', function() {
        $('.modal_student_search').modal('show');
    })

    $("#btn_search_name_2").on('click', function() {
        $('.modal_student_search').modal('show');
    })



    $('#filter_stud').on('click', function(e) {
        // Trigger the initial search on page load or when the search inputs change.
        fetchStudentsall();

    })


    function fetchStudentsall(page = 1) {

        $.ajax({
            url: "{{ route('student-search-name-code-id') }}",
            type: "GET",
            data: {

                data: $('#code_id_name').val(), // Assuming you have an input field with the id "searchInput".
                status: $('#status').val(), // Assuming you have an input field with the id "statusInput".
                f_name: $('#f_name').val(), // Assuming you have an input field with the id "fnameInput".
                pageroute: $("#search_student").closest("form").attr("action"),
                page: page,
                //pageroute:$('.current_page_route_name').val()

            },
            success: function(response) {
                $('#studentsContainer').html(response);
            }
        });
    }


    // Set up event delegation for pagination links.
    $(document).on('click', '#studentsContainer .pagination a', function(e) {
        e.preventDefault();
        let page = $(this).attr('href').split('page=')[1];
        fetchStudentsall(page);
    });
</script>

</html>
