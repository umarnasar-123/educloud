<!-- Sidebar scroll-->
<div class="scroll-sidebar">
    <!-- Sidebar navigation-->
    <nav class="sidebar-nav">
        <ul id="sidebarnav">
            {{--<li> <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><i class="icon-speedometer"></i><span class="hide-menu">Dashboard </span></a>
                <ul aria-expanded="false" class="collapse">
                    <li><a href="{{route('college_dashboard')}}"><i class="ti-user"></i> Dashboard</a></li>
                    <li><a href="{{url('logoutCollege')}}"><i class="fa fa-power-off"></i> Logout</a></li>
                </ul>
            </li>--}}

            <li>
                <a class="waves-effect waves-dark" href="{{route('college_dashboard')}}" aria-expanded="false">
                    <i class="far fa-circle text-success"></i><span class="hide-menu">Dashboard</span>
                </a>
            </li>

            <li><a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false">
                    <i class="ti-layout-media-right-alt"></i><span class="hide-menu">Evaluation </span></a>
                <ul aria-expanded="false" class="collapse">
                    <li><a href="{{route('college_course_evaluation')}}">Course Evaluation</a></li>
                    <li><a href="{{route('college_teacher_evaluation')}}">Teacher Evaluation</a></li>

                </ul>
            </li>

            <li>
                <a class="waves-effect waves-dark" href="{{url('logoutCollege')}}" aria-expanded="false">
                    <i class="far fa-circle text-danger"></i><span class="hide-menu">Log Out</span>
                </a>
            </li>

        </ul>
    </nav>
    <!-- End Sidebar navigation -->
</div>
<!-- End Sidebar scroll-->
