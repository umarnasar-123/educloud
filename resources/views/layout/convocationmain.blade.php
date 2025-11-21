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
    {{--    <link href="{{asset('public/assets/node_modules/toast-master/css/jquery.toast.css')}}" rel="stylesheet"> --}}
    <!-- Custom CSS -->
    <link href="{{ asset('public/assets/dist/css/style.min.css') }}" rel="stylesheet">
    <link href="{{ asset('public/assets/node_modules/select2/dist/css/select2.css') }}" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('public/assets/node_modules/dropify/dist/css/dropify.min.css') }}">

    <!-- Popup CSS -->
    <link href="{{ asset('public/assets/node_modules/Magnific-Popup-master/dist/magnific-popup.css') }}"
        rel="stylesheet">

    <link href="{{ asset('public/assets/dist/css/pages/user-card.css') }}" rel="stylesheet">

    <!-- Dashboard 1 Page CSS -->
    {{--    <link href="{{asset('public/assets/dist/css/pages/dashboard1.css')}}" rel="stylesheet"> --}}
    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]> -->
    <!--    <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>-->
    <!--    <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>-->
    <![endif]-->
</head>

<body class="horizontal-nav skin-megna fixed-layout">
<!-- ============================================================== -->
<!-- Preloader - style you can find in spinners.css -->
<!-- ============================================================== -->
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
    @include('components.convocationheader')

    <!-- ============================================================== -->
    <!-- End Topbar header -->
    <!-- ============================================================== -->
    <!-- ============================================================== -->
    <!-- Left Sidebar - style you can find in sidebar.scss  -->
    <!-- ============================================================== -->
    @include('components.convocationsidebar')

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

            @yield('convocationmain')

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
        © 2022 Hamdard.
    </footer>

    <!-- sample modal content NOTICE POPUP -->
    <div id="permiision-modal" class="modal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
         aria-hidden="true" style="display: none;">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Page Access Rights
                    </h4>
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                </div>

                <div class="modal-body">
                    <div class="container">
                        <div class="row heading-blue">
                            <h5>Users having Access Rights on Page</h5>
                        </div>
                        <div style="text-align:justify;color:maroon">
                            This page is used to show the users having access rights on the selected page, and you can
                            remove page access right if not needed.<br><br>
                        </div>

                        <table class="table table-active" id="rights_to_user_by_permission">
                            <thead>
                            <tr>
                                <th>Emp Id</th>
                                <th>Picture</th>
                                <th>Employee</th>
                                <th>Faculty</th>
                                <th>Designation</th>
                                <th>Action</th>
                            </tr>
                            </thead>
                            <tr>
                                <tbody>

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
<link rel="stylesheet" href="{{ asset('public/assets/node_modules/html5-editor/bootstrap-wysihtml5.css') }}"/>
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
<script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
<script>
    $(function() {
        $('#chat, #msg, #comment, #todo').perfectScrollbar();
        $('.select2').select2({
            width: 'resolve'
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

    // $("#get_right").click(function () {
    //     var table = $('#rights_to_user_by_permission').DataTable({
    //         processing: true,
    //
    //         serverSide: true,
    //
    //         responsive: true,
    //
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
    //
    //         ]
    //     });
    //
    //     $('#permiision-modal').modal('toggle');
    //
    //     /*     $.ajax({
    //              type: "GET",
    //              url: '/get_page_permission_session',
    //              data: {_token: CSRF_TOKEN},
    //              success: function (response) {
    //                  $('#rights_to_user_by_permission').html(response.html);
    //                  $('#permiision-modal').modal('toggle');
    //              }
    //          });*/
    //
    // });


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

<script>
    // $(document).ready(function () {
    //     alert('haha');
    //     if($('li.ib-hr ul.collapse.in li.ib-hr:has(> ul li)')) {
    //         alert('2');
    //         $('li.ib-hr ul.collapse.in li.ib-hr a').removeClass('has-arrow');
    //     }
    //
    // });

    setTimeout(function() {
        if ($('li.ib-hr ul.collapse.in li.ib-hr:has(> ul li)')) {
            $('li.ib-hr ul.collapse.in li.ib-hr a').removeClass('has-arrow');
        }
    }, 2000);
</script>
</html>
