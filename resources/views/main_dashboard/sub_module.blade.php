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
    <title>Dashboard</title>
    <!-- This page CSS -->
    <!-- Custom CSS -->
    <link href="{{asset('public/assets/dist/css/style.min.css')}}" rel="stylesheet">
    <!-- This page CSS -->
    <link rel="stylesheet" type="text/css" href="{{asset('public/assets/node_modules/datatables.net-bs4/css/dataTables.bootstrap4.css')}}">
    <link href="{{asset('public/assets/node_modules/morrisjs/morris.css')}}" rel="stylesheet">
    <link href="{{asset('public/assets/node_modules/c3-master/c3.min.css')}}" rel="stylesheet">
    <link href="{{asset('public/dist/css/pages/dashboard1.css')}}" rel="stylesheet">

    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
    <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
    <![endif]-->

    <style>
        .order-card {
            color: #fff;
        }

        .bg-c-blue {
            background: linear-gradient(45deg,#4099ff,#73b4ff);
        }

        .bg-c-green {
            background: linear-gradient(45deg,#2ed8b6,#59e0c5);
        }

        .bg-c-yellow {
            background: linear-gradient(45deg,#FFB64D,#ffcb80);
        }

        .bg-c-pink {
            background: linear-gradient(45deg,#FF5370,#ff869a);
        }


        .card {
            border-radius: 5px;
            -webkit-box-shadow: 0 1px 2.94px 0.06px rgba(4,26,55,0.16);
            box-shadow: 0 1px 2.94px 0.06px rgba(4,26,55,0.16);
            border: none;
            margin-bottom: 30px;
            -webkit-transition: all 0.3s ease-in-out;
            transition: all 0.3s ease-in-out;
        }

        .card .card-block {
            padding: 25px;
        }

        .order-card i {
            font-size: 26px;
        }

        .f-left {
            float: left;
        }

        .f-right {
            float: right;
        }
    </style>

</head>
<body class="skin-default fixed-layout">
<!-- ============================================================== -->
<!-- Preloader - style you can find in spinners.css -->
<!-- ============================================================== -->
<div class="preloader">
    <div class="loader">
        <div class="loader__figure"></div>
        <p class="loader__label">Elite admin</p>
    </div>
</div>
<!-- ============================================================== -->
<!-- Main wrapper - style you can find in pages.scss -->
<!-- ============================================================== -->
<div id="main-wrapper">
    <!-- ============================================================== -->
    <!-- Topbar header - style you can find in pages.scss -->
    <!-- ============================================================== -->
    <header class="topbar" style="background-color: #008000;">
        <nav class="navbar top-navbar navbar-expand-md navbar-dark">
            <!-- ============================================================== -->
            <!-- Logo -->
            <!-- ============================================================== -->
            <div class="navbar-header">
                <a class="navbar-brand" href="index.html">
                    <!-- Logo icon --><b>
                        <!--You can put here icon as well // <i class="wi wi-sunset"></i> //-->
                        <!-- Dark Logo icon -->
                        <img src="{{asset('public/assets/images/logo-icon.png')}}" alt="homepage" class="dark-logo" />
                        <!-- Light Logo icon -->
                        <img src="{{asset('public/assets/images/logo-light-icon.png')}}" alt="homepage" class="light-logo" />
                    </b>
                    <!--End Logo icon -->
                    <!-- Logo text --><span>
                            <!-- dark Logo text -->
                            <img src="{{asset('public/assets/images/logo-text.png')}}" alt="homepage" class="dark-logo" />
                        <!-- Light Logo text -->
                        <img src="{{asset('public/assets/images/logo-light-text.png')}}" class="light-logo" alt="homepage" /></span>
                </a>
            </div>
            <!-- ============================================================== -->
            <!-- End Logo -->
            <!-- ============================================================== -->
            <div class="navbar-collapse">
                <!-- ============================================================== -->
                <!-- toggle and nav items -->
                <!-- ============================================================== -->
                <ul class="navbar-nav mr-auto">
                    <!-- This is  -->
                    {{--                    <li class="nav-item"> <a class="nav-link nav-toggler d-block d-md-none waves-effect waves-dark" href="javascript:void(0)"><i class="ti-menu"></i></a> </li>--}}
                    {{--                    <li class="nav-item"> <a class="nav-link sidebartoggler d-none d-lg-block d-md-block waves-effect waves-dark" href="javascript:void(0)"><i class="icon-menu"></i></a> </li>--}}
                    <!-- ============================================================== -->
                    <!-- Search -->
                    <!-- ============================================================== -->
                    {{--                    <li class="nav-item">--}}
                    {{--                        <form class="app-search d-none d-md-block d-lg-block">--}}
                    {{--                            <input type="text" class="form-control" placeholder="Search & enter">--}}
                    {{--                        </form>--}}
                    {{--                    </li>--}}
                </ul>
                <!-- ============================================================== -->
                <!-- User profile and search -->
                <!-- ============================================================== -->
                <ul class="navbar-nav my-lg-0">

                    <li class="nav-item dropdown mega-dropdown"> <a class="nav-link dropdown-toggle waves-effect waves-dark" href="" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="ti-layout-width-default"></i></a>
                        <div class="dropdown-menu animated bounceInDown">
                            <ul class="mega-dropdown-menu row">
                                <li class="col-lg-3 col-xlg-2 m-b-30">
                                    <h4 class="m-b-20">CAROUSEL</h4>
                                    <!-- CAROUSEL -->
                                    <div id="carouselExampleControls" class="carousel slide" data-ride="carousel">
                                        <div class="carousel-inner" role="listbox">
                                            <div class="carousel-item active">
                                                <div class="container"> <img class="d-block img-fluid" src="../assets/images/big/img1.jpg" alt="First slide"></div>
                                            </div>
                                            <div class="carousel-item">
                                                <div class="container"><img class="d-block img-fluid" src="../assets/images/big/img2.jpg" alt="Second slide"></div>
                                            </div>
                                            <div class="carousel-item">
                                                <div class="container"><img class="d-block img-fluid" src="../assets/images/big/img3.jpg" alt="Third slide"></div>
                                            </div>
                                        </div>
                                        <a class="carousel-control-prev" href="#carouselExampleControls" role="button" data-slide="prev"> <span class="carousel-control-prev-icon" aria-hidden="true"></span> <span class="sr-only">Previous</span> </a>
                                        <a class="carousel-control-next" href="#carouselExampleControls" role="button" data-slide="next"> <span class="carousel-control-next-icon" aria-hidden="true"></span> <span class="sr-only">Next</span> </a>
                                    </div>
                                    <!-- End CAROUSEL -->
                                </li>
                                {{--                                <li class="col-lg-3 m-b-30">--}}
                                {{--                                    <h4 class="m-b-20">ACCORDION</h4>--}}
                                {{--                                    <!-- Accordian -->--}}
                                {{--                                    <div id="accordion" class="nav-accordion" role="tablist" aria-multiselectable="true">--}}
                                {{--                                        <div class="card">--}}
                                {{--                                            <div class="card-header" role="tab" id="headingOne">--}}
                                {{--                                                <h5 class="mb-0">--}}
                                {{--                                                    <a data-toggle="collapse" data-parent="#accordion" href="#collapseOne" aria-expanded="true" aria-controls="collapseOne">--}}
                                {{--                                                        Collapsible Group Item #1--}}
                                {{--                                                    </a>--}}
                                {{--                                                </h5> </div>--}}
                                {{--                                            <div id="collapseOne" class="collapse show" role="tabpanel" aria-labelledby="headingOne">--}}
                                {{--                                                <div class="card-body"> Anim pariatur cliche reprehenderit, enim eiusmod high. </div>--}}
                                {{--                                            </div>--}}
                                {{--                                        </div>--}}
                                {{--                                        <div class="card">--}}
                                {{--                                            <div class="card-header" role="tab" id="headingTwo">--}}
                                {{--                                                <h5 class="mb-0">--}}
                                {{--                                                    <a class="collapsed" data-toggle="collapse" data-parent="#accordion" href="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">--}}
                                {{--                                                        Collapsible Group Item #2--}}
                                {{--                                                    </a>--}}
                                {{--                                                </h5> </div>--}}
                                {{--                                            <div id="collapseTwo" class="collapse" role="tabpanel" aria-labelledby="headingTwo">--}}
                                {{--                                                <div class="card-body"> Anim pariatur cliche reprehenderit, enim eiusmod high life accusamus terry richardson ad squid. </div>--}}
                                {{--                                            </div>--}}
                                {{--                                        </div>--}}
                                {{--                                        <div class="card">--}}
                                {{--                                            <div class="card-header" role="tab" id="headingThree">--}}
                                {{--                                                <h5 class="mb-0">--}}
                                {{--                                                    <a class="collapsed" data-toggle="collapse" data-parent="#accordion" href="#collapseThree" aria-expanded="false" aria-controls="collapseThree">--}}
                                {{--                                                        Collapsible Group Item #3--}}
                                {{--                                                    </a>--}}
                                {{--                                                </h5> </div>--}}
                                {{--                                            <div id="collapseThree" class="collapse" role="tabpanel" aria-labelledby="headingThree">--}}
                                {{--                                                <div class="card-body"> Anim pariatur cliche reprehenderit, enim eiusmod high life accusamus terry richardson ad squid. </div>--}}
                                {{--                                            </div>--}}
                                {{--                                        </div>--}}
                                {{--                                    </div>--}}
                                {{--                                </li>--}}
                                {{--                                <li class="col-lg-3  m-b-30">--}}
                                {{--                                    <h4 class="m-b-20">CONTACT US</h4>--}}
                                {{--                                    <!-- Contact -->--}}
                                {{--                                    <form>--}}
                                {{--                                        <div class="form-group">--}}
                                {{--                                            <input type="text" class="form-control" id="exampleInputname1" placeholder="Enter Name"> </div>--}}
                                {{--                                        <div class="form-group">--}}
                                {{--                                            <input type="email" class="form-control" placeholder="Enter email"> </div>--}}
                                {{--                                        <div class="form-group">--}}
                                {{--                                            <textarea class="form-control" id="exampleTextarea" rows="3" placeholder="Message"></textarea>--}}
                                {{--                                        </div>--}}
                                {{--                                        <button type="submit" class="btn btn-info">Submit</button>--}}
                                {{--                                    </form>--}}
                                {{--                                </li>--}}
                                <li class="col-lg-3 col-xlg-4 m-b-30">
                                    <h4 class="m-b-20">List style</h4>
                                    <!-- List style -->
                                    <ul class="list-style-none">
                                        <li><a href="javascript:void(0)"><i class="fa fa-check text-success"></i> You can give link</a></li>
                                        <li><a href="javascript:void(0)"><i class="fa fa-check text-success"></i> Give link</a></li>
                                        <li><a href="javascript:void(0)"><i class="fa fa-check text-success"></i> Another Give link</a></li>
                                        <li><a href="javascript:void(0)"><i class="fa fa-check text-success"></i> Forth link</a></li>
                                        <li><a href="javascript:void(0)"><i class="fa fa-check text-success"></i> Another fifth link</a></li>
                                    </ul>
                                </li>
                            </ul>
                        </div>
                    </li>
                    <!-- ============================================================== -->
                    <!-- End mega menu -->
                    <!-- ============================================================== -->
                    <li class="nav-item right-side-toggle"> <a class="nav-link  waves-effect waves-light" href="javascript:void(0)"><i class="ti-settings"></i></a></li>
                </ul>
            </div>
        </nav>
    </header>
    <!-- ============================================================== -->
    <!-- End Topbar header -->
    <!-- ============================================================== -->
    <!-- ============================================================== -->
    <!-- Left Sidebar - style you can find in sidebar.scss  -->
    <!-- ============================================================== -->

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
            <!-- ============================================================== -->
            <!-- Bread crumb and right sidebar toggle -->
            <!-- ============================================================== -->
            <div class="row page-titles">
                <div class="col-md-5 align-self-center">
                    <h4 class="text-themecolor">Dashboard</h4>
                </div>
                <div class="col-md-7 align-self-center text-right">
                    <div class="d-flex justify-content-end align-items-center">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="javascript:void(0)">Home</a></li>
                            <li class="breadcrumb-item active">Dashboard</li>
                        </ol>
                    </div>
                </div>
            </div>
            <!-- ============================================================== -->
            <!-- End Bread crumb and right sidebar toggle -->
            <!-- ============================================================== -->
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <ul id="webticker-5">
                                <li><i class="cc BTC"></i><span class="text-info"> Welcome to hamdard university dashboard </span><span class="text-warning">.</span></li>
                                {{--                                <li><i class="cc ETH"></i><span class="text-info"> ETH </span><span class="text-warning"> $1.2792</span></li>--}}
                                {{--                                <li><i class="cc GAME"></i><span class="text-info"> GAME </span><span class="text-warning"> $11.039232</span></li>--}}
                                {{--                                <li><i class="cc LBC"></i> <span class="text-info"> LBC </span><span class="text-warning"> $0.588418</span></li>--}}
                                {{--                                <li><i class="cc NEO"></i><span class="text-info"> NEO </span><span class="text-warning"> $161.511</span></li>--}}
                                {{--                                <li><i class="cc STEEM"></i><span class="text-info"> STE </span><span class="text-warning"> $0.551955</span></li>--}}
                                {{--                                <li><i class="cc LTC"></i><span class="text-info"> LIT </span><span class="text-warning"> $177.80</span></li>--}}
                                {{--                                <li><i class="cc NOTE"></i><span class="text-info"> NOTE </span><span class="text-warning"> $13.399</span></li>--}}
                                {{--                                <li><i class="cc MINT"></i><span class="text-info"> MINT </span><span class="text-warning"> $0.880694</span></li>--}}
                                {{--                                <li><i class="cc IOTA"></i><span class="text-info"> IOT </span><span class="text-warning"> $2.555</span></li>--}}
                                {{--                                <li><i class="cc DASH"></i><span class="text-info"> DAS </span><span class="text-warning"> $769.22</span></li>--}}
                            </ul>
                        </div>
                    </div>
                </div>
            </div>





            <div class="row">

                @if (Auth::user()->admin_user == 'Y')
                    @php
                        $module_list = DB::select("select responsibility,module_id from all_Rights
                 where child_page_no is null and module_id is not null and module_id != 100 and module_id != 10000
                 order by module_id");
                    @endphp
                    @if ($module_list)
                        {{--                        <div class="container">--}}
                        {{--                            <div class="row">--}}
                        {{--                                @foreach ($module_list as $key=>$menu)--}}
                        {{--                                    <div class="col-md-4 col-xl-3">--}}
                        {{--                                        <div class="card bg-c-blue order-card">--}}
                        {{--                                            <div class="card-block">--}}
                        {{--                                                <h6 class="m-b-20 text-center font-weight-bold">{{ $menu->responsibility }}</h6>--}}
                        {{--                                                <h2 class="text-right"><i class="fa fa-cart-plus f-left"></i><span>486</span></h2>--}}
                        {{--            --}}{{--                                                <p class="m-b-0">Completed Orders<span class="f-right">351</span></p>--}}
                        {{--                                            </div>--}}
                        {{--                                        </div>--}}
                        {{--                                    </div>--}}
                        {{--                            <!-- Column -->--}}
                        {{--            --}}{{--                    <div class="col-lg-3 col-md-6">--}}
                        {{--            --}}{{--                        <div class="card" style="background-color: #008000a8;border-radius: 25px;">--}}
                        {{--            --}}{{--                            <div class="card-body" >--}}
                        {{--            --}}{{--                                <h1 class="card-title" style="text-align: center;">  {{ $menu->responsibility }}</h1>--}}
                        {{--            --}}{{--                                <a href="#" style="background-color: #008000d6;">View More <i class="fa fa-arrow-circle-right" aria-hidden="true"></i>--}}
                        {{--            --}}{{--                                </a>--}}
                        {{--            --}}{{--                            </div>--}}
                        {{--            --}}{{--                        </div>--}}
                        {{--            --}}{{--                    </div>--}}

                        {{--                                @endforeach--}}
                        {{--                            </div>--}}
                        {{--                        </div>--}}

                        <div class="container">
                            <div class="row">
                                @foreach ($module_list as $key=>$menu)
                                    @php
                                        $bgClasses = ['bg-c-green'];
                                        $randomClass = $bgClasses[array_rand($bgClasses)];
                                    @endphp
                                    <div class="col-md-4 col-xl-3">
                                        <div class="card order-card {{ $randomClass }}">
                                            <div class="card-block">
                                                <h6 class="m-0 text-left font-weight-bold d-flex align-items-center" style="gap: 10px;">
                                                    <i class="fas fa-tachometer-alt"></i> {{ $menu->responsibility }}
                                                </h6>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>




                        {{--                        <div class="container">--}}
                        {{--                                <div class="row">--}}
                        {{--                                    <div class="col-md-4 col-xl-3">--}}
                        {{--                                        <div class="card bg-c-blue order-card">--}}
                        {{--                                            <div class="card-block">--}}
                        {{--                                                <h6 class="m-b-20">Orders Received</h6>--}}
                        {{--                                                <h2 class="text-right"><i class="fa fa-cart-plus f-left"></i><span>486</span></h2>--}}
                        {{--                                                <p class="m-b-0">Completed Orders<span class="f-right">351</span></p>--}}
                        {{--                                            </div>--}}
                        {{--                                        </div>--}}
                        {{--                                    </div>--}}

                        {{--                                    <div class="col-md-4 col-xl-3">--}}
                        {{--                                        <div class="card bg-c-green order-card">--}}
                        {{--                                            <div class="card-block">--}}
                        {{--                                                <h6 class="m-b-20">Orders Received</h6>--}}
                        {{--                                                <h2 class="text-right"><i class="fa fa-rocket f-left"></i><span>486</span></h2>--}}
                        {{--                                                <p class="m-b-0">Completed Orders<span class="f-right">351</span></p>--}}
                        {{--                                            </div>--}}
                        {{--                                        </div>--}}
                        {{--                                    </div>--}}

                        {{--                                    <div class="col-md-4 col-xl-3">--}}
                        {{--                                        <div class="card bg-c-yellow order-card">--}}
                        {{--                                            <div class="card-block">--}}
                        {{--                                                <h6 class="m-b-20">Orders Received</h6>--}}
                        {{--                                                <h2 class="text-right"><i class="fa fa-refresh f-left"></i><span>486</span></h2>--}}
                        {{--                                                <p class="m-b-0">Completed Orders<span class="f-right">351</span></p>--}}
                        {{--                                            </div>--}}
                        {{--                                        </div>--}}
                        {{--                                    </div>--}}

                        {{--                                    <div class="col-md-4 col-xl-3">--}}
                        {{--                                        <div class="card bg-c-pink order-card">--}}
                        {{--                                            <div class="card-block">--}}
                        {{--                                                <h6 class="m-b-20">Orders Received</h6>--}}
                        {{--                                                <h2 class="text-right"><i class="fa fa-credit-card f-left"></i><span>486</span></h2>--}}
                        {{--                                                <p class="m-b-0">Completed Orders<span class="f-right">351</span></p>--}}
                        {{--                                            </div>--}}
                        {{--                                        </div>--}}
                        {{--                                    </div>--}}
                        {{--                                </div>--}}
                        {{--                            </div>--}}

                        {{-- </ul> --}}
                    @endif
                @else
                    @php

                        $register_already_list1 = DB::select(
                            "select
                            ROWIDTOCHAR(rowid) as row_id,
                            emp_id,
                            entry_user,
                            (select responsibility from all_rights where page_no=a.page_no)
                            responsibility,
                            page_no,
                            view_right,
                            insert_right,
                            update_right,
                            delete_right,
                            role_id
                            from employee_rights a
                            where emp_id='" .
                                Auth::user()->emp_id .
                                "'
                            order by page_no",
                        );

                        $register_already_list2 = DB::select(
                            "select
                            ROWIDTOCHAR(rowid) as row_id,
                            emp_id,
                            entry_user,
                            (select responsibility from all_rights where page_no=a.page_no) responsibility,
                            page_no,
                            view_right,
                            insert_right,
                            update_right,
                            delete_right,
                            role_id,
                            (select name from aclon_roles where id=a.role_id) role_name
                            from aclon_role_rights a
                            where role_id='" .
                                Auth::user()->role_id .
                                "'
                            order by page_no",
                        );

                        $result1 = [];
                        $result2 = [];

                        foreach ($register_already_list1 as $key => $value) {
                            $result1[] = $value->page_no;
                        }
                        // $result1[]=100;

                        foreach ($register_already_list2 as $key => $value) {
                            $result2[] = $value->page_no;
                        }

                        $employee_rights_list = array_unique(array_merge($result1, $result2));

                        $unique_numbers = [];
                        foreach ($employee_rights_list as $key => $item) {
                            $module_list = DB::table('all_rights')
                                ->where('page_no', $item)
                                ->first();

                            if (!in_array($module_list->module_id, $unique_numbers)) {
                                $unique_numbers[] = $module_list->module_id;
                            }
                        }

                        $get_final_menu_list = DB::table('all_rights')
                            ->whereIn('page_no', $unique_numbers)
                            ->where('module_id','!=',100)
                            ->whereNull('child_page_no')
                            ->get();

                        // var_dump($unique_numbers);

                    @endphp

                    @foreach ($get_final_menu_list as $menu)

                        <div class="col-lg-3 col-md-6">
                            <div class="card" style="background-color: #008000a8;">
                                <div class="card-body" >
                                    <h1 class="card-title" style="text-align: center;">  {{ $menu->responsibility }}</h1>

                                </div>
                            </div>
                        </div>

                    @endforeach
                @endif

            </div>






        </div>

    </div>

    <!-- ============================================================== -->
    <!-- footer -->
    <!-- ============================================================== -->

    <footer class="footer">
        © 2020 Eliteadmin by themedesigner.in
    </footer>
    <!-- ============================================================== -->
    <!-- End footer -->
    <!-- ============================================================== -->
</div>

<!-- ============================================================== -->
<!-- All Jquery -->
<!-- ============================================================== -->
<script src="{{asset('public/assets/node_modules/jquery/jquery-3.2.1.min.js')}}"></script>
<!-- Bootstrap popper Core JavaScript -->
<script src="{{asset('public/assets/node_modules/popper/popper.min.js')}}"></script>
<script src="{{asset('public/assets/node_modules/bootstrap/dist/js/bootstrap.min.js')}}"></script>
<!-- slimscrollbar scrollbar JavaScript -->
<script src="{{asset('public/assets/dist/js/perfect-scrollbar.jquery.min.js')}}"></script>
<!--Wave Effects -->
<script src="{{asset('public/assets/dist/js/waves.js')}}"></script>
<!--Menu sidebar -->
<script src="{{asset('public/assets/dist/js/sidebarmenu.js')}}"></script>
<!--Custom JavaScript -->
<script src="{{asset('public/assets/dist/js/custom.min.js')}}"></script>
<!-- ============================================================== -->
<!-- This page plugins -->
<!-- ============================================================== -->
<!--morris JavaScript -->
<script src="{{asset('public/assets/node_modules/raphael/raphael-min.js')}}"></script>
<script src="{{asset('public/assets/node_modules/morrisjs/morris.min.js')}}"></script>
<script src="{{asset('public/assets/node_modules/jquery-sparkline/jquery.sparkline.min.js')}}"></script>
<!-- Popup message jquery -->
<script src="{{asset('public/assets/node_modules/d3/d3.min.js')}}"></script>
<script src="{{asset('public/assets/node_modules/c3-master/c3.min.js')}}"></script>
<!-- Chart JS -->
<script src="{{asset('public/dist/js/dashboard1.js')}}"></script>
<!-- datatable -->
<script src="{{asset('public/assets/node_modules/datatables.net/js/jquery.dataTables.min.js')}}"></script>
<!-- Tickers -->
<script src="{{asset('public/assets/dist/js/jquery.webticker.min.js')}}"></script>
<script src="{{asset('public/assets/dist/js/fastclick.js')}}"></script>
<script src="{{asset('public/assets/dist/js/web-ticker.js')}}"></script>
<script type="text/javascript">
    $(function() {
        $('#cc-table').DataTable({
            "displayLength": 10
        });
        $("#live").perfectScrollbar();
        $("#task1").perfectScrollbar();
        $("#task2").perfectScrollbar();
        $("#task3").perfectScrollbar();
    });
</script>
</body>
</html>
