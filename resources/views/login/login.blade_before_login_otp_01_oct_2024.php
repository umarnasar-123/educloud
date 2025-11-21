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
<section id="wrapper" class="login-register login-sidebar"
         style="background-image:url({{('public/assets/images/background/login-register.jpeg')}});">
    <div class="login-box card">
        <div class="card-body">
            @if(Session::has('errors'))
                <div class="alert alert-danger">
                    {{Session::get('errors')->first()}}
                </div>
            @endif
                @if (session()->has('message'))
                    <div class="alert alert-success success-message">
                        {{ session()->get('message') }}
                    </div>
                @endif

            <form method="post" action="{{route('attempt_Login')}}" class="form-horizontal form-material text-center"
                  id="loginform">
                @CSRF
                <a href="javascript:void(0)" class="db"><img src="{{asset('public/assets/images/logo-icon.png')}}" alt="Home"/><br/><img
                        src="{{asset('public/assets/images/logo-text.png')}}" alt="Home"/></a>
                <div class="form-group m-t-40">
                    <div class="col-xs-12">
                        <input class="form-control" name="emp_id" type="number" required="" autocomplete=""
                               placeholder="Employee ID">
                    </div>
                </div>
                <div class="form-group">
                    <div class="col-xs-12">
                        <input class="form-control" name="password" type="password" required="" placeholder="Password" id="myInput">
                    </div>
                </div>
                <div class="form-group row">
                    <div class="col-md-12">
                        <div class="d-flex no-block align-items-center">
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" onclick="myFunction()">
                                <label>Show Password</label>
                            </div>

                        </div>
                    </div>
                </div>
                <div class="form-group text-center m-t-20">
                    <div class="col-xs-12">
                        <button class="btn btn-info btn-lg btn-block text-uppercase btn-rounded"
                                style="background-color: #008000;" type="submit">Log In
                        </button>
                    </div>
                </div>

            </form>
            <div>
                <a href="{{url('/')}}/mobile_apk/hu_app.apk" target="_blank">
                    <img style="width:20%;display: block;margin: 0px auto 10px auto;"  src="{{asset('public/assets/images/mob_img/img.jpeg')}}">
                </a>
                <p style="font-weight: 500;">Now you can check your daily attendance and apply for leave through our Android app.</p>

                <p>For any query please feel free to contact at following email addresses.<br><br>
                    <b>Support:<br>
                        ums@hamdard.edu.pk<br><br>
                        I
                        CTO A.I<br>
                        Syed Sami Ur Rahman<br>
                        syed.sami@hamdard.edu.pk</b>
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

    function myFunction() {
        var x = document.getElementById("myInput");
        if (x.type === "password") {
            x.type = "text";
        } else {
            x.type = "password";
        }
    }
</script>

</body>

</html>
