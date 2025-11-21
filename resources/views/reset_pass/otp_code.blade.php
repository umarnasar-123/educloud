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
    <link href="{{asset('public/assets/dist/css/pages/login-register-lock.css')}}" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="{{asset('public/assets/dist/css/style.min.css')}}" rel="stylesheet">


    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
    <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
    <![endif]-->
</head>

<style>
    .form-material .form-control, .form-material .form-control.focus, .form-material .form-control:focus {
        background-image: linear-gradient(#008000, #008000), linear-gradient(#e9ecef, #e9ecef);

    }


    .text-primary {
        color: #008000 !important;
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

<section id="wrapper">
    <div class="login-register" style="background-image:url({{('/public/assets/images/background/login-register.jpeg')}});">
        <div class="login-box card">
            <div class="card-body">
                @if (session()->has('error'))
                    <div class="alert alert-danger error-message">
                        {{ session()->get('error') }}
                    </div>
                @endif

                @if (session()->has('success'))
                    <div class="alert alert-success success-message">
                        Password sent to your mobile number. Click <a href="{{ route('login') }}">here</a> to login.
                    </div>
                @endif
                    @if (session()->has('message'))
                        <div class="alert alert-success success-message">
                            {{ session()->get('message') }}
                        </div>
                    @endif
                <form class="form-horizontal form-material" method="post" id="loginform" action="{{route('reset-password-store')}}">
                    @csrf
{{--                    <input type="text" name="otp_12" value="{{ isset($otp) ?$otp: encrypt('') }}">--}}
                    <input type="hidden" name="otp" value="{{ isset($otp) ? encrypt($otp) : encrypt('') }}">
                    <input type="hidden" name="emp_id" value="{{ isset($emp_id) ? encrypt($emp_id) : encrypt('') }}">
                    <h3 class="box-title m-b-20">OTP CODE </h3>
                    <div class="form-group ">
                        <div class="col-xs-12">
                            <input class="form-control" name="otp_code" type="text" required="" placeholder="OTP Type Here">
                        </div>
                    </div>
                    @if( $errors->first('otp') )
                        <div class="alert text-danger">
                            {{ $errors->first('otp') }}
                        </div>
                    @endif


                    <div class="form-group text-center p-b-10">

                        <div class="col-xs-12">
                            <button class="btn btn-info btn-lg btn-block text-uppercase btn-rounded"
                                    style="background-color: #008000;" type="submit">Submit
                            </button>
                        </div>
                    </div>
                </form>
                    <h5 style="text-align: center;font-weight: 600;"><a style="color: black;" href="{{route('login')}}">Redirect Back</a></h5>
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
    $(function () {
        $(".preloader").fadeOut();
    });
    $(function () {
        $('[data-toggle="tooltip"]').tooltip()
    });
    // ==============================================================
    // Login and Recover Password
    // ==============================================================
    $('#to-recover').on("click", function () {
        $("#loginform").slideUp();
        $("#recoverform").fadeIn();
    });
</script>

</body>

</html>
