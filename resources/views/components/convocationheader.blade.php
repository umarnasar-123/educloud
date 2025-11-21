<header class="topbar main-color">
    <nav class="navbar top-navbar navbar-expand-md navbar-dark">
        <!-- ============================================================== -->
        <!-- Logo -->
        <!-- ============================================================== -->
        <div class="navbar-header">
            <a class="navbar-brand" href="{{ route('dashboard') }}">
                <!-- Logo icon --><b>
                    <!--You can put here icon as well // <i class="wi wi-sunset"></i> //-->
                    <!-- Dark Logo icon -->
                    <!-- <img src="{{ asset('public/assets/images/logo-icon111.png') }}" alt="homepage" class="dark-logo" /> -->
                    <!-- Light Logo icon -->
                    <img src="{{ asset('public/assets/images/logo-light-icon.png') }}" alt="homepage"
                        class="light-logo" />
                </b>
                <!--End Logo icon -->
                <!-- Logo text --><span class="hidden-sm-down">
                    <!-- dark Logo text -->
                    <img src="{{ asset('public/assets/images/logo-text.png') }}" alt="homepage" class="dark-logo" />
                    <!-- Light Logo text -->
                    <img src="{{ asset('public/assets/images/logo-light-text.png') }}" class="light-logo"
                        alt="homepage" /></span> </a>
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
                <li class="nav-item"> <a class="nav-link nav-toggler d-block d-md-none waves-effect waves-dark"
                        href="javascript:void(0)"><i class="ti-menu"></i></a> </li>
                <li class="nav-item"> <a class="nav-link sidebartoggler d-none waves-effect waves-dark"
                        href="javascript:void(0)"><i class="icon-menu"></i></a> </li>
            </ul>


            <ul class="navbar-nav my-lg-0">

                <!-- ============================================================== -->
                <!-- Comment -->
                <!-- ============================================================== -->
                <li class="nav-item dropdown">

                    <a class="nav-link dropdown-toggle waves-effect waves-dark" id="hr_notify" href=""
                        data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> <i class="ti-email"></i>
                        <div class="notify"> <span class="heartbit"></span> <span class="point"></span> </div>
                    </a>
                    <div class="dropdown-menu dropdown-menu-right mailbox animated bounceInDown">

                        <ul>
                            <li>
                                <div class="drop-title">Notifications</div>
                            </li>
                            <li>
                                <div class="message-center message-noti"></div>
                            </li>
                            <li>
                                <a class="nav-link text-center link" href="{{ route('all-notification') }}">
                                    <strong>Check all notifications</strong> <i class="fa fa-angle-right"></i> </a>
                            </li>
                        </ul>
                    </div>
                </li>
                <!-- ============================================================== -->
                <!-- End Comment -->
                <!-- ============================================================== -->
                <!-- ============================================================== -->
                <!-- Messages -->
                <!-- ============================================================== -->

                <!-- End mega menu -->
                <!-- ============================================================== -->
                <!-- ============================================================== -->
                <!-- User Profile -->
                <!-- ============================================================== -->
                <li class="nav-item dropdown u-pro">
                    <a class="nav-link dropdown-toggle waves-effect waves-dark profile-pic" href=""
                        data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><img
                            src="{{ @getimagesize(url('/public/profile_images/' . $userid . '.jpg')) ? url('/public/profile_images/' . $userid . '.jpg') : asset('/public/profile_images/avatar.png') }}"
                            alt="user" class=""> <span class="hidden-md-down">&nbsp;<i
                                class="fa fa-angle-down"></i></span> </a>
                    <div class="dropdown-menu dropdown-menu-right animated flipInY">
                        <!-- text-->
                        <a href="{{ route('my-profile') }}" class="dropdown-item"><i class="ti-user"></i> My Profile</a>
                        <!-- text-->
                        {{--                        <a href="javascript:void(0)" class="dropdown-item"><i class="ti-wallet"></i> My Balance</a> --}}
                        {{--                        --}}
                        {{--                        <a href="javascript:void(0)" class="dropdown-item"><i class="ti-email"></i> Inbox</a> --}}
                        {{--                       --}}
                        {{--                        <div class="dropdown-divider"></div> --}}
                        {{--                        --}}
                        {{--                        <a href="javascript:void(0)" class="dropdown-item"><i class="ti-settings"></i> Account Setting</a> --}}

                        {{--                        <div class="dropdown-divider"></div> --}}
                        <!-- text-->
                        <a href="{{ url('logoutdegreestudent') }}" class="dropdown-item"><i class="fa fa-power-off"></i>
                            Logout</a>
                        <!-- text-->
                    </div>
                </li>
                <!-- ============================================================== -->
                <!-- End User Profile -->
                <!-- ============================================================== -->
                {{--                <li class="nav-item right-side-toggle"> <a class="nav-link  waves-effect waves-light" href="javascript:void(0)"><i class="ti-settings"></i></a></li> --}}
            </ul>
        </div>
    </nav>
</header>
