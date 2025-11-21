@extends('layout.main')
@section('title', 'Active and Non Active Employees')

@section('main')

    <style>
        .requiredstarcolor {
            color: red;
        }

        .buttondisabled {
            pointer-events: none;
            cursor: default;
        }

        .heading-blue {
            margin-bottom: 0.5rem;
            font-weight: 300;
            color: inherit;
        }

        .wizard-content .wizard>.steps .step {
            background-color: #eee;
            color: #787676;
            display: inline-block;
            position: absolute;
            top: 0;
            left: 50%;
            margin-left: -24px;
            z-index: 10;
            text-align: center;
        }

        .modalbtnstyle,
        .addrowbtn,
        .applychangesbtn,
        .closebtn {
            background: white;
            color: #2962ff;
            border: none;
        }

        .modalbtnstyle:hover {
            text-decoration: underline;
        }

        .addrowbtn:hover,
        .applychangesbtn:hover,
        .closebtn:hover {
            background-color: #fff;
            box-shadow: 0 0 0 1px rgb(0 0 0 / 15%) inset;
        }

        .modal-content {
            position: relative;
            display: flex;
            flex-direction: column;
            width: 1359px;
            pointer-events: auto;
            background-color: #fff;
            background-clip: padding-box;
            border: 1px solid rgba(0, 0, 0, .2);
            border-radius: 0.3rem;
            outline: 0;
        }

        .modal {
            padding-right: 870px !important;
        }

        .t-Report-cell,
        .t-Report-colHead {
            border: 1px solid #e6e6e6;
            padding: 8px 12px;
            font-size: 0.8rem;
        }

        .t-Report-colHead {
            border: 1px solid #e6e6e6;
            font-weight: 500;
            /* padding: 8px 52px; */
        }

        .t-Report-colHead2 {
            border: 1px solid #e6e6e6;
            padding: 8px 14px;
            font-weight: 500;
        }

        .t-Button {
            background-color: transparent;
            border: none;
            color: #0076df;
            font-size: 0.8;
            line-height: 1.6rem;
            padding: 0.1rem 0.6rem;
            font-weight: 500;
        }

        .t-Button:hover {
            box-shadow: 0 0 0 1px rgb(0 0 0 / 15%) inset;
            color: #0076df;
            z-index: 100;
            outline: 0 !important;
            border: none;
        }

        Button:focus {
            outline: 0 !important;
        }

        /* .select2-container{
                                        width: 250px !important;
                                    } */
        .t-Button--danger {
            color: #f44336 !important;
        }

        .selectlist {
            -webkit-appearance: none;
            width: 795px;
            -moz-appearance: none;
            border: none;
            text-indent: 0.1rem;
            background-image: url(data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSI0MDAiIGhlaWdodD0iMjAwIiB2aWV3Qm94PSItOTkuNSAwLjUgNDAwIDIwMCIgZW5hYmxlLWJhY2tncm91bmQ9Im5ldyAtOTkuNSAwLjUgNDAwIDIwMCI+PHBhdGggZmlsbD0iIzQ0NCIgZD0iTTE1Ni4yNSA3My43YzAgMS42LS42MTIgMy4yLTEuODI1IDQuNDI1bC01NC40MjUgNTQuNDI1LTU0LjQyNS01NC40MjVjLTIuNDM4LTIuNDM4LTIuNDM4LTYuNCAwLTguODM3czYuNC0yLjQzOCA4LjgzNyAwbDQ1LjU4OCA0NS41NzQgNDUuNTc1LTQ1LjU3NWMyLjQzOC0yLjQzOCA2LjM5OS0yLjQzOCA4LjgzNyAwIDEuMjI2IDEuMjI2IDEuODM4IDIuODI1IDEuODM4IDQuNDEzeiIvPjwvc3ZnPg==);
            background-repeat: no-repeat;
            background-position: 100% 50%;
            background-size: 3.2rem 1.6rem;
            padding-right: 8.2rem;
            color: #202020;
            background-color: #f9f9f9;
            border-color: #c9c4c4 !important;
        }

        /* Style the tab */
        .tab {
            overflow: hidden;
            /* border: 1px solid #ccc; */
            background-color: #f1f1f1;
        }

        /* Style the buttons inside the tab */
        .tab button {
            background-color: inherit;
            float: left;
            border: none;
            outline: none;
            cursor: pointer;
            padding: 3px 22px;
            transition: 0.3s;
            font-size: 14px;
        }

        /* Change background color of buttons on hover */
        .tab button:hover {
            color: #0076df;
        }

        /* Create an active/current tablink class */
        .tab button.active {
            border-bottom: 2px solid #006ed0;
            background-color: transparent;
            color: #006ed0;
            box-shadow: 0 0 0 1px #0076df inset;
        }

        .tab button.active2 {
            border: none;
            border-bottom: 2px solid #006ed0;
            background-color: transparent;
            color: #006ed0;
        }

        /* Style the tab content */
        .tabcontent {
            display: none;
            padding: 6px 12px;
            border: 1px solid #ccc;
            border-top: none;
        }

        .t-Region-headerItems--title h2 {
            border-bottom-right-radius: 0 !important;
            border-bottom-left-radius: 0 !important;
            border-bottom: 1px solid rgba(0, 0, 0, .075);
            width: 100%;
            font-size: 1.0rem;
            font-weight: 500;
            line-height: 2.4rem;
            display: flex;
            align-items: center;
        }

        table {
            width: 100%;
        }

        .color-table.primary-table thead th {
            background-color: #008000 !important;
            color: #fff;
        }

        .ptlabel {
            font-weight: 400;
        }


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

        .emp_list_tbl {
            display: none;
        }
    </style>
    <div id="loader" class="loader-container2">
        <div class="loader2"></div>
    </div>

    <div class="container-fluid" style="background: white;margin-top: -10px;">
        <div class="row page-titles">
            <div class="col-md-5 align-self-center">
                <h4 class="text-themecolor">Active and Non Active Employees</h4>
            </div>
            <div class="col-md-7 align-self-center text-right">
                <div class="d-flex justify-content-end align-items-center">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item active">Active and Non Active Employees</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="card profiledata">
        <div class="card-body" style="background: white">
            <h4 class="text-themecolor heading-blue">Active and Non Active Employees List</h4>
            <span style="text-align: justify;color: maroon;margin-top: -5px;">This page is used to show the Active and Non
                Active Employees List.</span>
            <div class="row">
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="wlastName2" class="ptlabel">Project / Campus</label>
                        @php
                            $emp_id = Auth::user()->emp_id;
                            $projects_list = DB::select("select project,project_id
                            from projects
                            where project_id in (select project_id from table(populate_projects('$emp_id')))
                            order by project_id");
                        @endphp
                        <select class="form-control project_check oncupperinput" id="emp_project" name="search">
                            <option value="">Select</option>
                            @foreach ($projects_list as $item)
                                <option value="{{ $item->project_id }}">{{ $item->project }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="wlastName2" class="ptlabel">Faculty</label>
                        @php
                            $emp_id = Auth::user()->emp_id;
                            $faculty_list = DB::select("select faculty,faculty_id
                            from faculties
                            where faculty_id in (select faculty_id from table(populate_faculties('$emp_id')))
                            order by faculty");
                        @endphp
                        <select class="form-control faculty_c" id="emp_faculty" name="search">
                            <option value="">Select</option>
                            @foreach ($faculty_list as $item)
                                <option value="{{ $item->faculty_id }}">{{ $item->faculty }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-md-5">
                    <div class="form-group">
                        <label for="wlastName2" class="ptlabel">Dept</label>
                        <select class="form-control deptlist_s oncupperinput" id="emp_dept" name="search">
                            <option value="">Select</option>
                        </select>
                    </div>
                </div>

                <div class="col-md-1">
                    <div class="form-group">
                        <label for="wlastName2" class="ptlabel">Status</label>
                        <select class="form-control project_check oncupperinput" id="emp_status" name="search">
                            <option value="">All</option>
                            <option value="Active">Active</option>
                            <option value="Non Active">Non Active</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="tab">
                <button class="tablinks active2" onclick="openCity(event, 'employee_list_tab')">Emplyees List</button>
                <button class="tablinks" onclick="openCity(event, 'profile_comp_status_per_tab')">Profile Completion Status
                    Permanent</button>
                <button class="tablinks" onclick="openCity(event, 'profile_comp_status_visiting_tab')">Profile Completion
                    Status Visiting</button>
            </div>

            <div id="employee_list_tab" class="tabcontent">
                <div class="card">
                    <div class="card-body" style="background: white">
                        <h4 class="card-title">Employees List</h4>
                        <hr>
                        <div class="row">

                            <!-- Add a table element to your view to display the data -->
                            <table id="employeeTable"
                                class="display nowrap table table-hover table-striped table-bordered emp_list_tbl"
                                style="width:100%">
                                <thead>
                                    <!-- Define your table header columns here -->
                                    <tr>
                                        <th>Employee ID</th>
                                        <th>Machine Id</th>
                                        <th>Emp Name</th>
                                        <th>Qualification</th>
                                        <th>Profile Status</th>
                                        <th>Academic<br>Designation</th>
                                        <th>Departmental<br>Designation</th>
                                        <th>Additional Charge<br>Designation</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!-- Data will be populated here -->
                                </tbody>
                            </table>
                            {{-- <div class="col-12">
                                @if ($mid != null)
                                <div class="table-responsive">
                                <table class="table color-table primary-table">
                                    @foreach ($offer as $offers)
                                    <thead>
                                        <tr style="color: #ffffff;background: #2b2b2b;font-weight: 500;">

                                            <td colspan="12">{{$offers->offer_type}}</td>
                                        </tr>
                                    </thead>
                                    <thead>
                                        <tr>
                                        <th>ExID</th>
                                        <th>Course Title</th>
                                        <th>TE</th>
                                        <th>CE</th>
                                        <th>Exam Day</th>
                                        <th>Exam Time</th>
                                        <th>Exam Date</th>
                                        <th>Room</th>
                                        <th>Mid</th>
                                        <th>Issue</th>
                                        <th>Issue By</th>
                                        <th>Print</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach ($mid as $val)
                                        @if ($offers->offer_type == $val->offer_type)
                                        <tr>
                                            <td>{{$val->exam_id}}</td>
                                            <td>{{$val->course_title}}</td>
                                            <td>{{$val->te}}</td>
                                            <td>{{$val->ce}}</td>
                                            <td>{{$val->exam_day}}</td>
                                            <td>{{$val->exam_time}}</td>
                                            <td>{{isset($val->exam_date)?date('d-M-Y',strtotime($val->exam_date)):'-'}}</td>
                                            <td>{{$val->exam_room}}</td>
                                            <td>{{$val->mid}}</td>
                                            <td>
                                                @if ($val->issue != null)
                                                <a href="{{ url('/studentcenter/studentexam/midterm-admitcard/issue') .'/'.encrypt($val->base_offer_id) .'/'.encrypt($student_id) }}">{{$val->issue}}</a>
                                                @endif
                                            </td>
                                            <td>{{$val->mid_admitcard_user}}</td>
                                            <td>
                                                @if ($val->prints != null)
                                                <a href="{{ url('/studentcenter/studentexam/midterm/admitcart/pdf') .'/'.encrypt($val->base_offer_id) .'/'.encrypt($val->exam_id) .'/'.encrypt($student_id) }}" target="_blank">{{$val->prints}}</a>
                                                @endif
                                            </td>
                                        </tr>
                                        @endif
                                       @endforeach
                                    @endforeach
                                    </tbody>
                                </table>
                                </div>
                                   @else
                                <span style="padding: 21px;color: red;font-weight: 600;">Note: Sorry! no previous registered courses found against your account</span>
                                   @endif
                            </div> --}}
                        </div>
                        <!-- row -->
                    </div>
                </div>
            </div>

            <div id="profile_comp_status_per_tab" class="tabcontent">
                <div class="card">
                    <div class="card-body" style="background: white">
                        <h4 class="card-title">Profile Completion Status Permanent</h4>
                        <hr>
                        <div class="row">
                            <div class="col-12">
                                @php
                                    $profile_completion_status_permanent_project_list = DB::select("select project_id,
                                    (select project from projects where project_id=a.project_id)
as project
                                    from employees a
                                    where emp_status='Active'
                                    and Category in ('Teaching','Non Teaching')
                                    group by project_id
                                    order by project_id");
                                @endphp
                                @if ($profile_completion_status_permanent_project_list != null)
                                    <div class="table-responsive">
                                        <table class="table color-table primary-table">
                                            @php
                                                $grand_total_emp = 0;
                                                $grand_completed_emp = 0;
                                                $grand_uncompleted_emp = 0;
                                            @endphp
                                            @foreach ($profile_completion_status_permanent_project_list as $item)
                                                <thead>
                                                    <tr style="color: #ffffff;background: #2b2b2b;font-weight: 500;">

                                                        <td colspan="12">{{ $item->project }}</td>
                                                    </tr>
                                                </thead>
                                                <thead>
                                                    <tr>
                                                        <th>Faculty</th>
                                                        <th style="text-align: right;">Total Employees</th>
                                                        <th style="text-align: right;">Completed</th>
                                                        <th style="text-align: right;">Uncompleted</th>
                                                    </tr>
                                                </thead>

                                                <tbody>
                                                    @php
                                                        $profile_completion_status_permanent_list = DB::select(
                                                            "select project_id,faculty_id,
                                    (select project from projects where project_id=a.project_id)
as project,
                                    (select faculty from faculties where faculty_id=a.faculty_id) as faculty,
                                    count(*) as total_employees,
                                    sum(decode(profile_status,'Locked',1,0)) as completed,
                                    count(*)-nvl(sum(decode(profile_status,'Locked',1,0)),0) as uncompleted
                                    from employees a
                                    where emp_status='Active' and project_id='" .
                                                                $item->project_id .
                                                                "'
                                    and Category in ('Teaching','Non Teaching')
                                    group by project_id,faculty_id
                                    order by project_id,faculty_id",
                                                        );
                                                    @endphp


                                                    @php
                                                        $total_emp = 0;
                                                        $completed_emp = 0;
                                                        $uncompleted_emp = 0;
                                                    @endphp
                                                    @foreach ($profile_completion_status_permanent_list as $val)
                                                        <tr>
                                                            <td style="font-weight: 400;">{{ $val->faculty }}</td>
                                                            <td style="text-align: right;font-weight: 400;">
                                                                {{ $val->total_employees }}</td>
                                                            <td style="text-align: right;font-weight: 400;">
                                                                {{ $val->completed }}</td>
                                                            <td style="text-align: right;font-weight: 400;">
                                                                {{ $val->uncompleted }}</td>
                                                        </tr>

                                                        @php
                                                            $total_emp += $val->total_employees;
                                                            $completed_emp += $val->completed;
                                                            $uncompleted_emp += $val->uncompleted;
                                                        @endphp
                                                    @endforeach

                                                    <tr style="font-weight: 700">
                                                        <td>Project Total: </td>
                                                        <td style="text-align: right;">{{ $total_emp }}</td>
                                                        <td style="text-align: right;">{{ $completed_emp }}</td>
                                                        <td style="text-align: right;">{{ $uncompleted_emp }}</td>
                                                    </tr>


                                                    @php
                                                        $grand_total_emp += $total_emp;
                                                        $grand_completed_emp += $completed_emp;
                                                        $grand_uncompleted_emp += $uncompleted_emp;
                                                    @endphp
                                            @endforeach


                                            <tr style="font-weight: 700">
                                                <td>Report Total:</td>
                                                <td style="text-align: right;">{{ $grand_total_emp }}</td>
                                                <td style="text-align: right;">{{ $grand_completed_emp }}</td>
                                                <td style="text-align: right;">{{ $grand_uncompleted_emp }}</td>
                                            </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                @else
                                @endif
                            </div>
                        </div>
                        <!-- row -->
                    </div>
                </div>
            </div>


            <div id="profile_comp_status_visiting_tab" class="tabcontent">
                <div class="card">
                    <div class="card-body" style="background: white">
                        <h4 class="card-title">Profile Completion Status Visiting</h4>
                        <hr>
                        <div class="row">
                            <div class="col-12">
                                @php
                                    $profile_completion_status_permanent_project_list = DB::select("select project_id,
                                   (select project from projects where project_id=a.project_id)
as project
                                   from employees a
                                   where emp_status='Active'
                                   and category in ('Teaching Other','Non Teaching Other')
                                   group by project_id
                                   order by project_id");
                                @endphp
                                @if ($profile_completion_status_permanent_project_list != null)
                                    <div class="table-responsive">
                                        <table class="table color-table primary-table">
                                            @php
                                                $grand_total_emp = 0;
                                                $grand_completed_emp = 0;
                                                $grand_uncompleted_emp = 0;
                                            @endphp
                                            @foreach ($profile_completion_status_permanent_project_list as $item)
                                                <thead>
                                                    <tr style="color: #ffffff;background: #2b2b2b;font-weight: 500;">

                                                        <td colspan="12">{{ $item->project }}</td>
                                                    </tr>
                                                </thead>
                                                <thead>
                                                    <tr>
                                                        <th>Faculty</th>
                                                        <th style="text-align: right;">Total Employees</th>
                                                        <th style="text-align: right;">Completed</th>
                                                        <th style="text-align: right;">Uncompleted</th>
                                                    </tr>
                                                </thead>

                                                <tbody>
                                                    @php
                                                        $profile_completion_status_permanent_list = DB::select(
                                                            "select project_id,faculty_id,
                                   (select project from projects where project_id=a.project_id)
as project,
                                   (select faculty from faculties where faculty_id=a.faculty_id) as faculty,
                                   count(*) as total_employees,
                                   sum(decode(profile_status,'Locked',1,0)) as completed,
                                   count(*)-nvl(sum(decode(profile_status,'Locked',1,0)),0) as uncompleted
                                   from employees a
                                   where emp_status='Active' and project_id='" .
                                                                $item->project_id .
                                                                "'
                                   and category in ('Teaching Other','Non Teaching Other')
                                   group by project_id,faculty_id
                                   order by project_id,faculty_id",
                                                        );
                                                    @endphp


                                                    @php
                                                        $total_emp = 0;
                                                        $completed_emp = 0;
                                                        $uncompleted_emp = 0;
                                                    @endphp
                                                    @foreach ($profile_completion_status_permanent_list as $val)
                                                        <tr>
                                                            <td style="font-weight: 400;">{{ $val->faculty }}</td>
                                                            <td style="text-align: right;font-weight: 400;">
                                                                {{ $val->total_employees }}</td>
                                                            <td style="text-align: right;font-weight: 400;">
                                                                {{ $val->completed }}</td>
                                                            <td style="text-align: right;font-weight: 400;">
                                                                {{ $val->uncompleted }}</td>
                                                        </tr>

                                                        @php
                                                            $total_emp += $val->total_employees;
                                                            $completed_emp += $val->completed;
                                                            $uncompleted_emp += $val->uncompleted;
                                                        @endphp
                                                    @endforeach

                                                    <tr style="font-weight: 700">
                                                        <td>Project Total: </td>
                                                        <td style="text-align: right;">{{ $total_emp }}</td>
                                                        <td style="text-align: right;">{{ $completed_emp }}</td>
                                                        <td style="text-align: right;">{{ $uncompleted_emp }}</td>
                                                    </tr>


                                                    @php
                                                        $grand_total_emp += $total_emp;
                                                        $grand_completed_emp += $completed_emp;
                                                        $grand_uncompleted_emp += $uncompleted_emp;
                                                    @endphp
                                            @endforeach


                                            <tr style="font-weight: 700">
                                                <td>Report Total:</td>
                                                <td style="text-align: right;">{{ $grand_total_emp }}</td>
                                                <td style="text-align: right;">{{ $grand_completed_emp }}</td>
                                                <td style="text-align: right;">{{ $grand_uncompleted_emp }}</td>
                                            </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                @else
                                @endif
                            </div>
                        </div>
                        <!-- row -->
                    </div>
                </div>
            </div>

        </div>
    </div>
    {{--    </div> --}}
@endsection


@section('script')
    <script src="{{ asset('public/assets/node_modules/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js') }}"></script>

    <!-- start - This is for export functionality only -->
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.flash.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.print.min.js"></script>
    <!-- end - This is for export functionality only -->

    <script>
        $('#employee_list_tab').show();

        function openCity(evt, cityName) {
            var i, tabcontent, tablinks;
            tabcontent = document.getElementsByClassName("tabcontent");
            for (i = 0; i < tabcontent.length; i++) {
                tabcontent[i].style.display = "none";
            }
            tablinks = document.getElementsByClassName("tablinks");
            for (i = 0; i < tablinks.length; i++) {
                tablinks[i].className = tablinks[i].className.replace(" active2", "");
                tablinks[i].className = tablinks[i].className.replace(" active", "");
            }
            document.getElementById(cityName).style.display = "block";
            evt.currentTarget.className += " active";
        }


        $(document).ready(function() {

            $('.faculty_c').on('change', function(e) {
                var faculty_id = $(this).val();
                $.ajax({
                    url: "{{ route('hr-emp-active-nonactive-emp-getdeptbyprojectid') }}",
                    type: "GET",
                    data: {
                        faculty_id: faculty_id
                    },
                    success: function(data) {
                        $('.deptlist_s').empty();
                        $('.deptlist_s').append('<option value="">Select</option>');
                        $.each(data.dept_list, function(index, dept) {
                            $('.deptlist_s').append('<option value="' + dept
                                .department_id + '">' + dept.department_name +
                                '</option>');
                        })

                        filterdata_foremp_list();
                    }
                })
            });


            $('.oncupperinput').on('change', function(e) {
                filterdata_foremp_list();
            });


            function filterdata_foremp_list() {

                $("#loader").show();
                var project_id = $('#emp_project').val();
                var faculty_id = $('#emp_faculty').val();
                var status = $('#emp_status').val();
                var department_id = $('#emp_dept').val();
                $.ajax({
                    url: "{{ route('hr-emp-get-filter-emp-list') }}",
                    type: "GET",
                    data: {
                        faculty_id: faculty_id,
                        project_id: project_id,
                        status: status,
                        department_id: department_id
                    },
                    success: function(data) {
                        // Check if DataTable is already initialized
                        if ($.fn.DataTable.isDataTable('#employeeTable')) {
                            // If DataTable is already initialized, destroy it
                            $('#employeeTable').DataTable().destroy();
                        }
                        // Initialize the DataTable with the received data
                        $('#employeeTable').DataTable({
                            data: data.emp_data,
                            columns: [{
                                    data: 'emp_id'
                                },
                                {
                                    data: 'machine_id'
                                },
                                {
                                    data: 'emp_name'
                                },
                                {
                                    data: 'qualification'
                                },
                                {
                                    data: 'profile_status'
                                },
                                {
                                    data: 'academic_designation'
                                },
                                {
                                    data: 'departmental_designation'
                                },
                                {
                                    data: 'additional_designation'
                                }
                            ],
                            dom: 'Bfrtip', // Show buttons - B: buttons, f: filter, r: processing, t: table, i: information, p: pagination
                            buttons: [
                                'excel', 'print'
                            ]
                        });

                        $("#loader").hide();
                        $(".emp_list_tbl").show();

                    }
                })
            }
        });
    </script>

@endsection
