<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <!-- Tell the browser to be responsive to screen width -->
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">
    <!-- Favicon icon -->
    <link rel="icon" type="image/png" sizes="16x16" href="{{asset('public/assets/images/favicon.png')}}">
    <title>Hamdard UMS</title>

    <!-- page css -->
    <link href="{{asset('public/assets/dist/css/pages/login-clg.css')}}" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="{{asset('public/assets/dist/css/clg-style.css')}}" rel="stylesheet">


    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
    <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
    <![endif]-->
</head>

<style>
    .form-material .form-control, .form-material .form-control.focus, .form-material .form-control:focus {
        background-image: linear-gradient(#008000,#008000),linear-gradient(#e9ecef,#e9ecef);

    }


    .text-primary {
        color: #008000!important;
    }



</style>

<body>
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
<section id="wrapper" class="login-register login-sidebar " style="background-image:url({{('public/assets/images/background/login-register.jpeg')}});
 ">
    <div class="login-box card">
        <div class="card-body">
            @if(Session::has('errors'))
                <div class="alert alert-danger">
                    {{Session::get('errors')->first()}}
                </div>
            @endif
            <form method="POST" action="{{route('convocation-login-attempt')}}"  class="form-horizontal form-material text-center" id="loginform" >
                @CSRF
                <a href="javascript:void(0)" class="db">
                    <img src="{{asset('public/assets/images/logo-icon.png')}}" alt="Home"/><br/><img
                        src="{{asset('public/assets/images/logo-text.png')}}" alt="Home"/></a>
{{--                <h3 style="color: #105B2F;font-weight: bolder;margin-top: 2px;">26<sup>th</sup>--}}
{{--                Convocation <?php echo date('Y'); ?>--}}
{{--                </h3>--}}

                <h3 style="color: #105B2F;font-weight: bolder;margin-top: 2px;">Degree Awarding Ceremony 2025</h3>
{{--                <h3 style="color: #105B2F;font-weight: bolder;margin-top: 2px;">27<sup>th </sup>Convocation 2025</h3>--}}
{{--                <h3 style="color: #105B2F;font-weight: bolder;">--}}
{{--                    Dear student, Registration has been closed. In case you missed the registration for any reason please contact During office hours.--}}

{{--                </h3>--}}
                <div class="form-group m-t-27">
                    <div class="col-xs-12">
                        <input class="form-control" name="student_id"  type="text" required="" autocomplete="" placeholder="Student ID">
                    </div>
                </div>
                <div class="form-group">
                    <div class="col-xs-12">
                        <input class="form-control" name="password" type="password" required="" placeholder="Password">
                    </div>
                </div>
                <div class="form-group row">
                    <div class="col-md-12">
                        <div class="d-flex no-block align-items-center">
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" class="custom-control-input" id="customCheck1" name="remember" value="1">
{{--                                <label class="custom-control-label" for="customCheck1">Remember me</label>--}}
                            </div>

                        </div>
                    </div>
                </div>
                <div class="form-group text-center m-t-20">
                    <div class="col-xs-12">
                        <button style="background-color: #105B2F;" class="btn btn-info btn-lg btn-block text-uppercase btn-rounded"  style="background-color: #009bbe;" type="submit">Log In</button>
                    </div>
                </div>

            </form>
            <div>
{{--                <p>Dear student, Registration has been closed. In case you missed the registration for any reason please contact--}}
{{--                    During office hours.<br>--}}
{{--                    <br>--}}<br><br>
                    <b>Support:<br>
                        Examination@hamdard.edu.pk<br><br>

                        Powered by A.I Lab Hamdard University
                       </b>
                </p>
            </div>
        </div>
    </div>

</section>
<!-- ============================================================== -->
<!-- End Wrapper -->
<!-- ============================================================== -->
<!-- ============================================================== -->
<!-- All Jquery -->
<!-- ============================================================== -->
<script src="{{asset('public/assets/node_modules/jquery/jquery-3.2.1.min.js')}}"></script>
<!-- Bootstrap tether Core JavaScript -->
<script src="{{asset('public/assets/node_modules/popper/popper.min.js')}}"></script>
<script src="{{asset('public/assets/node_modules/bootstrap/dist/js/bootstrap.min.js')}}"></script>
<!--Custom JavaScript -->
<script type="text/javascript">
    $(function() {
        $(".preloader").fadeOut();
    });
    $(function() {
        $('[data-toggle="tooltip"]').tooltip()
    });
    // ==============================================================
    // Login and Recover Password
    // ==============================================================
    $('#to-recover').on("click", function() {
        // $("#loginform").slideDown();
        // $("#recoverform").fadeIn();
    });
</script>

</body>

</html>
