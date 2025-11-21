<style>
    .navbar-collapse {
        background: #333f4f;
    }

    .icon-menu:before {
        color: #fff;
    }

    ul#sidebarnav>li>a {
        background: #333f4f;
        color: #fff;
    }

    ul#sidebarnav>li>a i.ti-layout-media-right-alt,
    ul#sidebarnav>li>a::after {
        color: #fff !important;
        border-color: #fff !important;
    }

    .ps>.ps__scrollbar-y-rail>.ps__scrollbar-y {
        display: none;
    }

    .collapse.in li.ib-hr {
        background: #00008b26;
    }

    .collapse.in li.ib-hr a {
        color: #000;
        border-color: #000;
    }

    .collapse.in li.ib-hr a::after {
        color: #000;
        border-color: #000;
        top: 50%;
        width: 5px !important;
        height: 5px !important;
    }


    .collapse.in li.ib-hr:not(:last-child) {
        margin-bottom: 5px;
    }

    .collapse.in li.ib-hr a {
        font-size: 12px;
    }

    ul.collapse.in {
        padding-left: 15px !important;
    }

    .last_li {
        background: transparent !important;
    }

    .last_li:not(:last-child) {
        border-bottom: 1px solid #fff;
    }

    ul.collapse.last_ul.in {
        padding-left: 15px !important;
    }

    aside.left-sidebar,
    .navbar-header {
        background: #f8f8f8 !important;
    }

    ul.collapse.in {
        padding: 0px !important;
    }

    ul.collapse.last_ul.in {
        padding-left: 15px !important;
    }

    aside.left-sidebar,
    .navbar-header {
        background: #f8f8f8 !important;
    }

    ul.collapse.in {
        padding: 0px !important;
    }

    ul.navbar-nav.mr-auto {
        position: relative;
        width: 100%;
    }

    ul.navbar-nav.mr-auto::after {
        content: "HAMDARD BUSINESS APPLICATIONS SYSTEM";
        text-align: center;
        color: #fff !important;
        top: 50% !important;
        position: absolute;
        left: 0;
        right: 0;
        display: block;
        margin: 0 auto;
        transform: translateY(-50%);
        font-size: 25px;
        font-weight: 500;
    }

    /* .dt-buttons .dt-button,
    td.no-export a,
    .page-item.active .page-link {
        background: #333f4f !important;
        border-color: #333f4f !important;
    } */

    .dt-buttons {
        margin-left: 10px !important;
    }

    .dataTables_scrollHeadInner {
        padding-right: 0;
    }

    .dataTables_scrollBody::-webkit-scrollbar {
        width: 8px;
    }

    .dataTables_scrollBody::-webkit-scrollbar-thumb {
        background: #b30000 !important;
        border-radius: 10px;
    }

    .dataTables_scrollBody::-webkit-scrollbar-thumb:hover {
        background: #b30000 !important;
    }

    .mini-sidebar .sidebar-nav #sidebarnav>li:hover>a {
        background: #333f4f !important;
    }

    .dataTables_scrollBody::-webkit-scrollbar:horizontal {
        height: 8px;
    }

    .btn-success {
        color: #fff;
        background-color: #000000;
        border-color: #000000;
    }

    .btn-success.focus,
    .btn-success:focus,
    .btn-success:hover {
        background-color: #333f4f;
        border-color: #333f4f;
        color: #fff;
    }

    button.dt-button:hover {
        background: black !important;
        border-color: #000000 !important;
    }

    .no-export a:hover {
        background: black !important;
        border-color: #000000 !important;
    }

    .topbar .top-navbar {
        min-height: 50px !important;
        padding: 0 !important;
        align-items: normal !important;
        height: 0 !important;
    }
    @media (max-width: 767px) {
    ul.navbar-nav.mr-auto::after {
        font-size: 15px;
    }
}
</style>

<header class="topbar main-color">
    <nav class="navbar top-navbar navbar-expand-md navbar-dark">
        <!-- ============================================================== -->
        <!-- Logo -->
        <!-- ============================================================== -->
        {{-- <div class="navbar-header">
            <a class="navbar-brand" href="{{ url('/') }}">
                <!-- Logo icon --><b>
                    <!--You can put here icon as well // <i class="wi wi-sunset"></i> //-->
                    <!-- Dark Logo icon -->
                    <img src="{{ asset('/public/finance_assets/assets/images/logo-icon.png') }}" alt="homepage"
                        class="dark-logo" />
                    <!-- Light Logo icon -->
                    <img src="{{ asset('/public/finance_assets/assets/images/logo-icon.png') }}" alt="homepage"
                        class="light-logo" />
                </b>
                <!--End Logo icon -->
                <!-- Logo text --><span>
                    <!-- dark Logo text -->
                    
                    <!-- Light Logo text -->
                    <img src="{{ asset('/public/finance_assets/assets/images/logo-light-text.png') }}"
                        class="light-logo" alt="homepage" /></span> </a>
        </div> --}}
        <!-- ============================================================== -->
        <!-- End Logo -->
        <!-- ============================================================== -->
        <div class="navbar-collapse">
        <a style="margin: " href="{{route('dashboard')}}" style class="btn btn-success">Dashboard</a>

            <!-- ============================================================== -->
            <!-- toggle and nav items -->
            <!-- ============================================================== -->
            <ul class="navbar-nav mr-auto">
                <!-- This is  -->
                <li class="nav-item"> <a class="nav-link nav-toggler d-block d-md-none waves-effect waves-dark"
                        href="javascript:void(0)"><i class="ti-menu"></i></a> </li>
                <li class="nav-item"> <a
                        class="nav-link sidebartoggler d-none d-lg-block d-md-block waves-effect waves-dark"
                        href="javascript:void(0)"><i class="icon-menu"></i></a> </li>

            </ul>

            <!-- ============================================================== -->
            <!-- User profile and search -->
            <!-- ============================================================== -->

        </div>

       
    </nav>
</header>
