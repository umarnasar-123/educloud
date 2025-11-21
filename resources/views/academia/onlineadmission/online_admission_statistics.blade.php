@extends('layout.main')
@section('title', 'Online Admissions Statistics')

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
            width: 1359px !important;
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
            font-size: 0.8px;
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
            line-height: 4.5;
        }

        /* Style the buttons inside the tab */
        .tab button {
            background-color: inherit;
            float: left;
            border: none;
            outline: none;
            cursor: pointer;
            padding: 3px 13px;
            transition: 0.3s;
            font-size: 12px;
        }

        /* Change background color of buttons on hover */
        .tab button:hover {
            color: white;
            background-color: #fb9678;
        }

        /* Create an active/current tablink class */
        .tab button.active {
            border-bottom: 2px solid white;
            background-color: #fb9678;
            color: white;
            box-shadow: 0 0 0 1px #0076df inset;
        }

        .tab button.active2 {
            border: none;
            border-bottom: 2px solid white;
            background-color: #fb9678;
            color: white;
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

        .t-Body-title {
            display: none;
            background: white;
            padding-top: 10px;
            padding-bottom: 2px;
            margin-top: 12px;
        }

        .profiledata {
            /*display: none;*/
        }

        .nostdrecord {
            color: red;
            font-size: 15px;
            padding: 11px;
            margin-left: 44px;
        }
        .btn-circle {
            border-radius: 100%;
            width: 52px;
            height: 43px;
            padding: 1px;
        }

.student_detail_1 tr td {
    font-size: 15px !important;
    font-weight: 600 !important;
}
    </style>

    <div class="container-fluid" style="background: white;margin-top: -10px;">
        <div class="row page-titles">
            <div class="col-md-5 align-self-center">
                <h4 class="text-themecolor" style="color: darkgreen;" >Online Admissions Statistics</h4>
            </div>
            <div class="col-md-7 align-self-center text-right">
                <div class="d-flex justify-content-end align-items-center">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item active">Online Admissions Statistics</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <div class="row" style="margin-top: 2rem;">
        <div class="col-12">
            @if(session()->has('success'))
                <div class="alert alert-success">
                    {{ session()->get('success') }}
                </div>
            @endif

            @if(session()->has('errors'))
                <div class="alert alert-danger">
                    {{ session()->get('errors') }}
                </div>
            @endif
        </div>
    </div>
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-12">
                                    {{--                        <button type="button" class="btn btn-primary float-right" style="margin:0.5em;"><a href="{{url('create_patient_treatment')}}/{{$searchpatient}}" type="button" class="btn btn-primary float-right">Add New Treatment</a></button>--}}
                                    {{--                        &nbsp;&nbsp; <button type="button" class="btn btn-primary float-right" style="margin:0.5em;"><a href="{{url('create_visit')}}/{{$searchpatient}}" type="button" class="btn btn-primary float-right">Add New Visit</a></button>--}}
                                    <h4 class="card-title">Search Offer Type</h4>
                                    <h5 style="color: #d22b67;">This page is used to view Online Admission Statistics on the bases of Faculty, Programs, Campus, Day Wise and Follow-up Wise etc.</h5>
                                    <form action="{{url('acdemia/onlineadmission/admiission-statistics-list')}}" method="get">
                                        @csrf
                                        <div class="row">


                                            <div class="col-md-2">
{{--                                                <label>Student Id:</label>--}}
                                                <select class="form-control"  name="offer_type" id="sort-item">
                                                    <option value="">-- SELECT OFFER TYPE --</option>
                                                    @foreach($offer_type as $offer_types)
                                                        <option value="{{$offer_types->offer_type_display}}" >{{$offer_types->offer_type_display}}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col-md-4">
                                                <div class='input-group' style="margin-top: 5px;">
                                                    {{--                                        <input type="hidden" name="summerizeReport" value="summerizeReport">--}}
                                                    <button type="submit" id="btn_loading" name="submit" class="btn btn-info mb-2 d-lg-block m-l-15">
                                                        <i
                                                            class="fa fa-plus-circle"></i>Search
                                                    </button>
                                                </div>

                                            </div>
                                        </div>
                                        {{--                            <div class="row">--}}

                                        {{--                                <div class="col-md-4">--}}
                                        {{--                                    <div class='input-group' style="margin-top: 30px;">--}}
                                        {{--                                        --}}{{--                                        <input type="hidden" name="summerizeReport" value="summerizeReport">--}}
                                        {{--                                        <button type="submit" id="btn_loading" name="submit" class="btn btn-info mb-2 d-lg-block m-l-15">--}}
                                        {{--                                            <i--}}
                                        {{--                                                class="fa fa-plus-circle"></i>Search--}}
                                        {{--                                        </button>--}}
                                        {{--                                    </div>--}}
                                        {{--                                </div>--}}

                                        {{--                            </div>--}}
                                    </form>

                                </div>

                            </div>

                        </div>
                    </div>
                </div>






    <div class="card profiledata">
        <div class="card-body" style="background: white">
            <div class="tab">
                <button class="tablinks active2" onclick="openCity(event, 'midterm_admitcard_tab')">Faculty Wise Statistics</button>
                <button class="tablinks" onclick="openCity(event, 'degree_wise')">Degree Wise Statistics</button>
                <button class="tablinks" onclick="openCity(event, 'campus_wise')">Campus Wise Statistics</button>
                <button class="tablinks" onclick="openCity(event, 'hear_about_us')">How did you hear about us</button>
                <button class="tablinks" onclick="openCity(event, 'day_wise')">Day Wise applicants</button>
                <button class="tablinks" onclick="openCity(event, 'foolow_up')">Follow-Up Statistics </button>
                <button class="tablinks" onclick="openCity(event, 'time_wise')">Test Time Wise Statistics</button>
                <button class="tablinks" onclick="openCity(event, 'pending_vouchers')">Student With Pending Vouchers Statistics</button>
            </div>

            <div id="midterm_admitcard_tab" class="tabcontent">
                <div class="card">
                    <div class="card-body" style="background: white">
                        <h4 class="card-title">Faculty Wise Statistics</h4>
{{--                        <h5 style="color: #d22b67;">This page is used to view Online Admission Statistics on the bases of Faculty, Programs, Campus, Day Wise and Follow-up Wise etc.</h5>--}}
                        <hr>
                        <div class="row">
                            <button style="margin-left: 81.5rem;margin-bottom: 0.5rem;" type="button" id="export_button_faculty" class="btn btn-success btn-sm">Export</button>
                                <div class="col-12" id="faculty_wise">
{{--                                @if ($degree_wise != null)--}}
                                    {{--                                @if ($summary != null)--}}

                                @foreach($project as $projects)
                                    <?php
                                    $project1=DB::select("  select * from projects where project_id = '".$projects->project_id."'");
                                    ?>
                                    <div class="table-responsive">
                                        <table style="width: 100%;" class="table color-table primary-table" >
                                            @foreach($project1 as $project2)

                                                    <thead>
                                                    <tr style="color: #ffffff;background: #2b2b2b;font-weight: 500;">
                                                        <td colspan="12">{{$project2->project}}</td>
                                                    </tr>
                                                    </thead>
                                                    <thead>
                                                    <tr>
{{--                                                        <th>Faculty</th>--}}
                                                        <th>Faculty</th>
                                                        <th>Total</th>
                                                        <th>Paid</th>
                                                        <th> Paid%	</th>
                                                        <th>Unpaid</th>
                                                        <th>Admitted</th>
                                                    </tr>
                                                    </thead>

                                                    <tbody>
                                                    @php
                                                    $total_count=0;
                                                    $total_paid=0;
                                                    $total_unpaid=0;
                                                    $total_admitted=0;

                                                    @endphp
                                                    @foreach($faculty_wise as $val)
                                                        @if($project2->project == $val->project)
                                                            @php
                                                                $total_count+=$val->total;
                                                                $total_paid+=$val->paid;
                                                                $total_unpaid+=$val->unpaid;
                                                                $total_admitted+=$val->admitted;
                                                            @endphp
                                                            <tr>
                                                                <td>{{$val->faculty}}</td>
                                                                <td>{{$val->total}}</td>
                                                                <td>{{$val->paid}}</td>
                                                                <td>{{$val->per}}</td>
                                                                <td>{{$val->unpaid}}</td>
                                                                <td>{{$val->admitted}}</td>

                                                            </tr>
                                                        @endif
                                                    @endforeach
                                                    <tr>
                                                        <td></td>
                                                        <td style="background-color: #d0dae2;">{{ $total_count }}</td>
                                                        <td style="background-color: #d0dae2;">{{ $total_paid }}</td>
                                                        <td></td>
                                                        <td style="background-color: #d0dae2;">{{ $total_unpaid }}</td>
                                                        <td style="background-color: #d0dae2;">{{ $total_admitted }}</td>
                                                    </tr>
                                                    @endforeach
                                                    </tbody>
                                        </table>
                                    </div>
{{--                                @else--}}
{{--                                    <span style="padding: 21px;color: red;font-weight: 600;">Note: Sorry! no previous registered courses found against your account</span>--}}
{{--                                @endif--}}
                                @endforeach

                            </div>
                        </div>
                        <!-- row -->
                    </div>
                </div>
            </div>

            <div id="degree_wise" class="tabcontent">
                <div class="card">
                    <div class="card-body" style="background: white">
                        <h4 class="card-title">Degree Wise Statistics</h4>
                        <h5 style="color: #d22b67;">This page is used to view Online Admission Statistics on the bases of Faculty, Programs, Campus, Day Wise and Follow-up Wise etc.</h5>
                        <hr>
                        <div class="row">

                            <button style="margin-left: 81.5rem;margin-bottom: 0.5rem;" type="button" id="export_button" class="btn btn-success btn-sm">Export</button>
                            <div class="col-12">
{{--                                @if ($degree_wise != null)--}}
                                {{--                                @if ($summary != null)--}}
                                <div class="table-responsive">
                                    <table style="width: 100%;" class="table color-table primary-table" id="employee_data">
                                        @php

                                                    $grand_count=0;
                                                    $grand_paid=0;
                                                    $grand_unpaid=0;
                                                    $grand_admitted=0;

                                                            @endphp
                                        @foreach($project as $projects)
                                            <?php
                                            $project1=DB::select("  select * from projects where project_id = '".$projects->project_id."'");

                                            ?>
                                                <thead>
                                                <tr style="color: #ffffff;background: #2b2b2b;font-weight: 500;">
                                                    <td colspan="11">{{isset($project1[0]->project) ? $project1[0]->project : ''}}</td>
                                                    <td><button class="btn btn-clr modalbtnstylePaid_project" data-project_id="{{$projects->project_id}}" data-faculty_id="{{$projects->project_id}}">Paid Fee Student List</button></td>

                                                </tr>
                                                </thead>
                                            @php
                                                $faculty=DB::select("SELECT DISTINCT faculty_id FROM admission_inquiry_view
                                                WHERE offer_type = '".$offer_type1."' and project_id='".$projects->project_id."'");
                                            @endphp
                                                @foreach($faculty as $facultys)
                                                    <?php
                                                    $facultys1=DB::select(" select * from faculties where faculty_id='".$facultys->faculty_id."'");
                                                    ?>
                                                        <thead>
                                                        <tr style="color: #232020;background: #e2d7d7;font-weight: 500;">
                                                            <td colspan="7">{{isset($facultys1[0]->faculty)?$facultys1[0]->faculty:'-'}}</td>
                                                            <td><button class="btn btn-clr modalbtnstylePaid_faculty" data-project_id="{{$projects->project_id}}" data-faculty_id="{{$facultys->faculty_id}}">Paid Fee Student List</button></td>
                                                        </tr>
                                                        </thead>


                                        <thead>
                                        <tr>
{{--                                            <th>Faculty</th>--}}
                                            <th>Program</th>
                                            <th>Total</th>
                                            <th>Paid</th>
                                            <th>Paid%</th>
                                            <th>Unpaid</th>
                                            <th>Admitted</th>
                                            <th>Paid</th>
                                        </tr>
                                        </thead>

                                        <tbody>
                                        @php

                                            $degree_wise=\Illuminate\Support\Facades\DB::select("select
          program_id,project_id,'".$offer_type1."' as offer_type,
          (select distinct(project) from projects where project_id=a.project_id) as Project,
          (select distinct(faculty_short_name) from faculties where faculty_id=a.faculty_id) as Faculty,
          (select program_short_name from programs where program_id=a.program_id) as Program,
          (select program_name from programs where program_id=a.program_id) as Program,
          count(decode(test_Center,'Karachi',1)) Karachi,
          count(decode(test_Center,'Islamabad',1)) Islamabad,
          count(decode(test_Center,'Lahore',1)) Lahore,
          count(decode(test_Center,null,1)) No_Center,
          count(*) as Total,
          (select count(*) from students_enrollment_Report
           where class_code_id in (select class_code_id from main_class_codes
                                          Where (sessions=substr('".$offer_type1."',1,length('".$offer_type1."')-5) and year=substr('".$offer_type1."',-4))
                                          )
           and project_id=a.project_id and faculty_id=a.faculty_id and program_id=a.program_id and status='Active'
          ) Admitted,
          count(decode(voucher_status,'Paid Voucher',1)) as Paid,
          round(count(decode(voucher_status,'Paid Voucher',1))/count(*) * 100)||'%' as Per,
          count(*) - count(decode(voucher_status,'Paid Voucher',1)) as UnPaid
          from admission_inquiry_view a
          where offer_type='".$offer_type1."'
          and project_id in (select project_id from table(populate_projects('".$emp_id."')))
          and faculty_id in (select faculty_id from table(populate_faculties('".$emp_id."'))) and faculty_id='".$facultys->faculty_id."' and project_id='".$projects->project_id."'
          group by project_id,faculty_id,program_id
          order by project_id,faculty_id,program_id");





                                         $total_count=0;
                                         $total_paid=0;
                                         $total_unpaid=0;
                                         $total_admitted=0;


                                          /*echo '<pre>';
                                         print_r($degree_wise);
                                         echo '<br>';
                                         exit;*/

                                        @endphp

                                        @foreach($degree_wise as $val)
                                                @if($projects->project_id == $val->project_id)
                                                <tr>
{{--                                                <td>{{$val->faculty}}</td>--}}
                                                <td>{{$val->program}}</td>
                                                <td>{{$val->total}}</td>
                                                @php
                                                //echo '<pre>';
                                                  //  print_r($val);
                                                        $total_count+=$val->total;
                                                        $total_paid+=$val->paid;
                                                        $total_unpaid+=$val->unpaid;
                                                        $total_admitted+=$val->admitted;

                                                        $grand_count += $val->total;
                                                        $grand_paid += $val->paid;
                                                        $grand_unpaid += $val->unpaid;
                                                        $grand_admitted += $val->admitted;
                                                    @endphp

{{--                                                <td>{{$val->paid}}</td>--}}
                                                <td><a href="#"
                                                       class="modalbtnstylePaid btn btn-circle"
                                                       style="background-color:#fb9678; color: whitesmoke;"
                                                       data-project_id="{{$val->project_id}}"
                                                       data-program_id="{{$val->program_id}}"
                                                       data-id="{{$val->paid}}">
                                                        {{$val->paid}}
                                                    </a></td>
{{--                                                <td><input type="submit" name="admitted" value="{{$val->paid}}" data-project_id="{{$val->project_id}}" data-program_id="{{$val->program_id}}"--}}
{{--                                                           class="modalbtnstylePaid btn btn-circle " align="center"  style="background-color:#fb9678; color: whitesmoke " data-id="{{$val->paid}}" ></td>--}}
                                                <td>{{$val->per}}</td>
                                                <td>{{$val->unpaid}}</td>
                                                <td>  <a href="#"
                                                   class="modalbtnstyle btn btn-circle"
                                                   style="background-color:#fb9678; color: whitesmoke;"
                                                   data-project_id="{{$val->project_id}}"
                                                   data-program_id="{{$val->program_id}}"
                                                   data-id="{{$val->admitted}}">
                                                    {{$val->admitted}}
                                                </a></td>
{{--                                                <td>{{$val->admitted}}</td>--}}
{{--                                                <td><input type="submit" name="admitted" value="{{$val->admitted}}" data-project_id="{{$val->project_id}}" data-program_id="{{$val->program_id}}"--}}
{{--                                                           class="modalbtnstyle btn btn-circle " align="center"  style="background-color:#fb9678; color: whitesmoke " data-id="{{$val->admitted}}" ></td>--}}
                                                <td>


                                                        @php
                                                            $obe_detail_list_ww=DB::select("select student_id,

                                                            (select sum(cr) from DR_CR_TRANSACTIONS where student_id = a.student_id and SEMESTER_ID in ('1','11','0','16') ) as paid_fee

                                                            from students_enrollment_report a
                                                            where program_id='".$val->program_id."'
                                                            and class_code_id in (select class_code_id from main_class_codes
                                                                                          Where (sessions=substr('".$offer_type1."',1,length('".$offer_type1."')-5) and year=substr('".$offer_type1."',-4))
                                                                                        )
                                                            and project_id='".$val->project_id."'
                                                            and status='Active' and inquiry_id in (select inquiry_id from admission_inquiry where offer_type='" . $offer_type1 . "')
                                                            order by student_name");



                                                    $paid_std=0;
                                                    foreach ($obe_detail_list_ww as $key => $item){

                                                        if(!empty($item->paid_fee)){
                                                        $paid_std+=1;
                                                        }

                                                    }

                                                        @endphp

                                                    {{$paid_std}}

                                                </td>
                                            </tr>
                                            @endif

                                        @endforeach

                                        <tr>
                                            <td></td>
                                            <td style="background-color: #d0dae2;">{{$total_count }}</td>
                                            <td style="background-color: #d0dae2;">{{$total_paid }}</td>
                                            <td></td>
                                            <td style="background-color: #d0dae2;">{{$total_unpaid }}</td>
                                            <td  style="background-color: #d0dae2;">{{$total_admitted}}</td>
                                            <td style="background-color: #d0dae2;">Paid</td>
{{--                                            <td><input type="submit" name="admitted" value="{{$val->admitted}}" data-project_id="{{$val->project_id}}" data-program_id="{{$val->program_id}}"--}}
{{--                                                       class="modalbtnstyle btn btn-circle " align="center"  style="background-color:#fb9678; color: whitesmoke " data-id="{{$val->admitted}}" ></td>--}}
                                        </tr>

                                        @endforeach



                                        @endforeach

                                        <tr>
                                            <td></td>
                                            <td style="background-color: #008000a8;font-weight: 700;">{{$grand_count}}</td>
                                            <td style="background-color: #008000a8;font-weight: 700;">{{$grand_paid}}</td>
                                            <td></td>
                                            <td style="background-color: #008000a8;font-weight: 700;">{{$grand_unpaid}}</td>
                                            <td  style="background-color: #008000a8;font-weight: 700;">{{$grand_admitted}}</td>
                                            <td style="background-color: #008000a8;font-weight: 700;">grand Paid</td>
                                            {{--                                            <td><input type="submit" name="admitted" value="{{$val->admitted}}" data-project_id="{{$val->project_id}}" data-program_id="{{$val->program_id}}"--}}
                                            {{--                                                       class="modalbtnstyle btn btn-circle " align="center"  style="background-color:#fb9678; color: whitesmoke " data-id="{{$val->admitted}}" ></td>--}}
                                        </tr>
                                        </tbody>
                                    </table>
                                </div>
{{--                                @else--}}
{{--                                    <span style="padding: 21px;color: red;font-weight: 600;">Note: Sorry! no previous registered courses found against your account</span>--}}
{{--                                @endif--}}
                            </div>
                        </div>
                        <!-- row -->
                    </div>
                </div>
            </div>

            <div id="campus_wise" class="tabcontent">
                <div class="card">
                    <div class="card-body" style="background: white">
                        <h4 class="card-title">Campus Wise Statistics</h4>
                        <h5 style="color: #d22b67;">This page is used to view Online Admission Statistics on the bases of Faculty, Programs, Campus, Day Wise and Follow-up Wise etc.</h5>
                        <hr>
                        <div class="row">
{{--                            <button type="button" id="export_button" class="btn btn-success btn-sm">Export</button>--}}
                            <div class="col-12">
                                {{--                                @if ($plo_attainment_sem_wise != null)--}}
                                {{--                                @if ($summary != null)--}}
                                <div class="table-responsive">
                                    <table style="width: 100%;" class="table color-table primary-table" id="example28">
                                        {{--                                            @foreach($offer as $offers)--}}
                                        {{--                                                <thead>--}}
                                        {{--                                                <tr style="color: #ffffff;background: #2b2b2b;font-weight: 500;">--}}

                                        {{--                                                    <td colspan="12">{{$offers->offer_type}}</td>--}}
                                        {{--                                                </tr>--}}
                                        {{--                                                </thead>--}}
                                        <thead>
                                        <tr>
                                            <th>Campus</th>
                                            <th>Total</th>
                                            <th>Paid</th>
                                            <th>Paid%</th>
                                            <th>Unpaid</th>
                                            <th>Admitted</th>
                                        </tr>
                                        </thead>

                                        <tbody>
                                        <?php
                                        $total=0;
                                        $t_paid=0;
                                        $t_unpaid=0;
                                        $t_admitted=0;
                                        ?>
                                        @foreach($campus_wise as $val)
                                            <tr>
                                                <?php
                                                $total+=$val->total;
                                                $t_paid+=$val->paid;
                                                $t_unpaid+=$val->unpaid;
                                                $t_admitted+=$val->admitted;
                                                ?>
                                                <td>{{$val->project}}</td>
                                                <td>{{$val->total}}</td>
                                                <td>{{$val->paid}}</td>
                                                <td>{{$val->per}}</td>
                                                <td>{{$val->unpaid}}</td>
                                                <td>{{$val->admitted}}</td>

                                            </tr>
                                        @endforeach
                                        </tbody>
                                        <tr style="background-color: #eaeff3;">
                                            <td>Total</td>
                                            <td>{{$total}}</td>
                                            <td>{{$t_paid}}</td>
                                            <td></td>
                                            <td>{{$t_unpaid}}</td>
                                            <td>{{$t_admitted}}</td>
                                        </tr>
                                    </table>
                                </div>

                            </div>
                        </div>
                        <!-- row -->
                    </div>
                </div>
            </div>

            <div id="hear_about_us" class="tabcontent">
                <div class="card">
                    <div class="card-body" style="background: white">
                        <h4 class="card-title">How did hear about us</h4>
                        <h5 style="color: #d22b67;">This page is used to view Online Admission Statistics on the bases of Faculty, Programs, Campus, Day Wise and Follow-up Wise etc.</h5>
                        <hr>
                        <div class="row">
                            <div class="col-12">
                                {{--                                @if ($plo_attainment_sem_wise != null)--}}
                                {{--                                @if ($summary != null)--}}
                                <div class="table-responsive">
                                    <table style="width: 100%;" class="table color-table primary-table" id="example27">
                                        {{--                                            @foreach($offer as $offers)--}}
                                        {{--                                                <thead>--}}
                                        {{--                                                <tr style="color: #ffffff;background: #2b2b2b;font-weight: 500;">--}}

                                        {{--                                                    <td colspan="12">{{$offers->offer_type}}</td>--}}
                                        {{--                                                </tr>--}}
                                        {{--                                                </thead>--}}
                                        <thead>
                                        <tr>
                                            <th>Description</th>
                                            <th>Total</th>
                                        </tr>
                                        </thead>
                                        <?php
                                        $totals=0;
                                        ?>
                                        <tbody>
                                        @foreach($hear_about as $val)
                                            <tr>
                                                <td>{{$val->how_did_you_haus}}</td>
                                                <?php
                                                $totals+=$val->total;
                                                ?>
                                                <td>{{$val->total}}</td>

                                            </tr>
                                        @endforeach
                                        <tr style="background-color: #aaa;color: white;">

                                            <td>Total</td>
                                            <td>{{$totals}}</td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div>

                            </div>
                        </div>
                        <!-- row -->
                    </div>
                </div>
            </div>

            <div id="day_wise" class="tabcontent">
                <div class="card">
                    <div class="card-body" style="background: white">
                        <h4 class="card-title">Day Wise Applicants</h4>
                        <h5 style="color: #d22b67;">This page is used to view Online Admission Statistics on the bases of Faculty, Programs, Campus, Day Wise and Follow-up Wise etc.</h5>
                        <hr>
                        <div class="row">
                            <div class="col-12">
                                {{--                                @if ($plo_attainment_sem_wise != null)--}}
                                {{--                                @if ($summary != null)--}}
                                <div class="table-responsive">
                                    <table style="width: 100%;" class="table color-table primary-table" id="example26">
                                        {{--                                            @foreach($offer as $offers)--}}
                                        {{--                                                <thead>--}}
                                        {{--                                                <tr style="color: #ffffff;background: #2b2b2b;font-weight: 500;">--}}

                                        {{--                                                    <td colspan="12">{{$offers->offer_type}}</td>--}}
                                        {{--                                                </tr>--}}
                                        {{--                                                </thead>--}}
                                        <thead>
                                        <tr>
                                            <th>Inquiry Date</th>
                                            <th>Day</th>
                                            <th>Total</th>
                                            <th>Paid</th>
                                            <th>Paid%</th>
                                            <th>Unpaid</th>
                                        </tr>
                                        </thead>

                                        <tbody>
                                        @foreach($day_wise as $val)
                                            <tr>
                                                <td>{{$val->inquiry_date}}</td>
                                                <td>{{$val->day}}</td>
                                                <td>{{$val->total}}</td>
                                                <td>{{$val->paid}}</td>
                                                <td>{{$val->per}}</td>
                                                <td>{{$val->unpaid}}</td>

                                            </tr>
                                        @endforeach
                                        </tbody>
                                    </table>
                                </div>

                            </div>
                        </div>
                        <!-- row -->
                    </div>
                </div>
            </div>

            <div id="foolow_up" class="tabcontent">
                <div class="card">
                    <div class="card-body" style="background: white">
                        <h4 class="card-title">Follow-Up Statistics</h4>
                        <h5 style="color: #d22b67;">This page is used to view Online Admission Statistics on the bases of Faculty, Programs, Campus, Day Wise and Follow-up Wise etc.</h5>
                        <hr>
                        <div class="row">
                            <div class="col-12">
                                {{--                                @if ($plo_attainment_sem_wise != null)--}}
                                {{--                                @if ($summary != null)--}}
                                <div class="table-responsive">
                                    <table style="width: 100%;" class="table color-table primary-table" id="example25">
                                        {{--                                            @foreach($offer as $offers)--}}
                                        {{--                                                <thead>--}}
                                        {{--                                                <tr style="color: #ffffff;background: #2b2b2b;font-weight: 500;">--}}

                                        {{--                                                    <td colspan="12">{{$offers->offer_type}}</td>--}}
                                        {{--                                                </tr>--}}
                                        {{--                                                </thead>--}}
                                        <thead>
                                        <tr>
                                            <th>Voucher Status</th>
                                            <th>Total Applicants</th>
                                            <th>Follow-Up Applicants</th>
                                            <th>Difference</th>
                                        </tr>
                                        </thead>

                                        <tbody>
                                        <?php
                                        $t_applicants=0;
                                        $t_foloowup=0;
                                        $t_difference=0;
                                        ?>
                                        @foreach($follow_up as $val)

                                            <tr>
                                                <?php
                                                $t_applicants+=$val->total_applicants;
                                                $t_foloowup+=$val->followup_applicants;
                                                $t_difference+=$val->difference;
                                                ?>
                                                <td>{{$val->voucher_status}}</td>
                                                <td>{{$val->total_applicants}}</td>
                                                <td>{{$val->followup_applicants}}</td>
                                                <td>{{$val->difference}}</td>

                                            </tr>
                                        @endforeach

                                        </tbody>
                                        <tr style="background-color: #aaa;color: white;">
                                            <td>Total</td>
                                            <td>{{$t_applicants}}</td>
                                            <td>{{$t_foloowup}}</td>
                                            <td>{{$t_difference}}</td>
                                        </tr>
                                    </table>
                                </div>

                            </div>
                        </div>
                        <!-- row -->
                    </div>
                </div>
            </div>

            <div id="time_wise" class="tabcontent">
                <div class="card">
                    <div class="card-body" style="background: white">
                        <h4 class="card-title">Test Time Wise Statistics</h4>
                        <h5 style="color: #d22b67;">This page is used to view Online Admission Statistics on the bases of Faculty, Programs, Campus, Day Wise and Follow-up Wise etc.
                        </h5>
                        <hr>
                        <div class="row">
                            <div class="col-12">
{{--                                @if ($time_wise != null)--}}
                                    <div class="table-responsive">
                                    <div class="table-responsive">
                                    <table style=" width: 100%;" class="table color-table primary-table" id="example24">
                                        @foreach($project as $projects)
                                        <?php
                                        $project1=DB::select("  select * from projects where project_id = '".$projects->project_id."'");
                                        ?>
                                        <thead>
                                        <tr style="color: #ffffff;background: #2b2b2b;font-weight: 500;">
                                            <td colspan="12">{{isset($project1[0]->project) ? $project1[0]->project : ''}}</td>
                                        </tr>
                                        </thead>
                                        @php
                                            $faculty=DB::select("SELECT DISTINCT faculty_id FROM admission_inquiry_view
                                            WHERE offer_type = '".$offer_type1."' and project_id='".$projects->project_id."'");
                                        @endphp
                                        @foreach($faculty as $facultys)
                                            <?php
                                            $facultys1=DB::select(" select * from faculties where faculty_id='".$facultys->faculty_id."'");
                                            ?>
                                            <thead>
                                            <tr style="color: #232020;background: #e2d7d7;font-weight: 500;">
                                                <td colspan="8">{{isset($facultys1[0]->faculty)?$facultys1[0]->faculty:'-'}}</td>
                                            </tr>
                                            </thead>
                                              <thead>
                                        <tr>
{{--                                            <th>Faculty</th>--}}
                                            <th>Test Center</th>
                                            <th>Test Date</th>
                                            <th>Test Time</th>
                                            <th>Total</th>
                                        </tr>
                                        </thead>

                                        <tbody>
                                        @php
                                            $time_wise=DB::select("select
            project_id,
            (select project from projects where project_id=a.project_id) as Campus,
            faculty_id,
            (select faculty from faculties where faculty_id=a.faculty_id) as Faculty,
            (select max(test_Date) from test_date_and_timings where project_id=a.project_id and faculty_id=a.faculty_id and test_center=a.test_Center) as Test_Date,
            test_time,
            test_center,
            count(*) as Total
            from admission_inquiry_view a
            where voucher_status='Paid Voucher'
            and offer_type='".$offer_type1."'
            and project_id in (select project_id from table(populate_projects('".$emp_id."')))
            and faculty_id in (select faculty_id from table(populate_faculties('".$emp_id."')))
            group by project_id,faculty_id,test_time,test_center
            order by project_id,faculty_id,test_center,test_time");
                                            $total_count=0;
                                        @endphp
                                        @foreach($time_wise as $val)
                                            @if($projects->project_id == $val->project_id)

                                            <tr>

{{--                                                <td>{{$val->faculty}}</td>--}}
                                                <td>{{$val->test_center}}</td>
                                                <td>{{\Carbon\Carbon::parse($val->test_date)->format('j F, Y')}}</td>
                                                @php
                                                    $total_count+=$val->total;
                                                @endphp
                                                <td>{{$val->test_time}}</td>
                                                <td>{{$val->total}}</td>
                                            </tr>
                                            @endif
                                        @endforeach
                                        <tr>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td style="background-color: #d0dae2;">{{ $total_count }}</td>
                                        </tr>
                                        @endforeach
                                        @endforeach

                                        </tbody>
                                    </table>
                                </div>
{{--                                                                    @else--}}
{{--                                                                        <span style="padding: 21px;color: red;font-weight: 600;">Note: Sorry! no previous registered courses found against your account</span>--}}
{{--                                                                    @endif--}}
                            </div>
                        </div>
                        <!-- row -->
                    </div>
                </div>
            </div>
            </div>
            <div id="pending_vouchers" class="tabcontent">
                <div class="card">
                    <div class="card-body" style="background: white">
                        <h4 class="card-title">Student With Pending Vouchers Statistics</h4>
                        <h5 style="color: #d22b67;">This page is used to view Online Admission Statistics on the bases of Faculty, Programs, Campus, Day Wise and Follow-up Wise etc.</h5>
                        <hr>
                        <div class="row">
{{--                            <button type="button" id="export_button" class="btn btn-success btn-sm">Export</button>--}}
                            <div class="col-12">
                                {{--                                @if ($plo_attainment_sem_wise != null)--}}
                                {{--                                @if ($summary != null)--}}
                                <div class="table-responsive">
                                    <table style="width: 100%;" class="table color-table primary-table " id="example29">
                                        {{--                                            @foreach($offer as $offers)--}}
                                        {{--                                                <thead>--}}
                                        {{--                                                <tr style="color: #ffffff;background: #2b2b2b;font-weight: 500;">--}}

                                        {{--                                                    <td colspan="12">{{$offers->offer_type}}</td>--}}
                                        {{--                                                </tr>--}}
                                        {{--                                                </thead>--}}
                                        <thead>
                                        <tr>
                                            <th>Applicant Id</th>
                                            <th>Student Name</th>
                                            <th>Father Name</th>
                                            <th>Student Cell No</th>
                                            <th>Student Email</th>
                                            <th>Voucher No</th>
                                            <th>Voucher Status</th>
                                        </tr>
                                        </thead>

                                        <tbody>
                                                                                    @foreach($pending_vouchers as $val)
                                                                                        <tr>
                                                                                            <td>{{$val->applicant_id}}</td>
                                                                                            <td>{{$val->student_name}}</td>
                                                                                            <td>{{$val->father_name}}</td>
                                                                                            <td>{{$val->student_cell_no}}</td>
                                                                                            <td>{{$val->student_email}}</td>
                                                                                            <td>{{$val->voucher_no}}</td>
                                                                                            <td>{{$val->voucher_status}}</td>
                                                                                        </tr>
                                                                                    @endforeach
                                        </tbody>
                                    </table>
                                </div>

                            </div>
                        </div>
                        <!-- row -->
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
{{--        </div>--}}




    <div class="modal fade" id="AttendancedetailModal" tabindex="-1" role="dialog"
         aria-labelledby="extrahostelfeepkgModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="extrahostelfeepkgModalLabel">Admitted Students
                    </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" >

                    <div class="row">
                        <div class="col-12">


                            <button type="button" id="export_button_project123" class="btn btn-clr btn-md">Export</button>
                            <table class="attendance_detail_body">


                            </table>
                        </div>
                    </div>
                </div>
                {{-- <div class="modal-footer">
                <button type="button" class="addrowbtn delete-row">Delete Checked Row</button>
                <button type="button" class="addrowbtn add-row">Add Row</button>
                <div style="margin-left: 890px;">
                <button type="button" class="closebtn" data-dismiss="modal">Close</button>
                <button type="button" class="applychangesbtn">Apply changes</button>
            </div>
        </div> --}}
            </div>
        </div>
    </div>
{{--    *************************************************************************************--}}











@endsection


@section('script')

    @if (isset($show_all_view))
        @if ($show_all_view == true)
            <script>
                $('.t-Body-title').show();
                $('.profiledata').show();
            </script>
        @endif
    @endif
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
    <script type="text/javascript" src="https://unpkg.com/xlsx@0.15.1/dist/xlsx.full.min.js"></script>

    {{--    <!-- end - This is for export functionality only -->--}}

    <script>


        function html_table_to_excel(type)
        {
            var data = document.getElementById('employee_data');

            var file = XLSX.utils.table_to_book(data, {sheet: "sheet1"});

            XLSX.write(file, { bookType: type, bookSST: true, type: 'base64' });

            XLSX.writeFile(file, 'Student Degree Wise.' + type);
        }



        const export_button = document.getElementById('export_button');

        export_button.addEventListener('click', () =>  {
            html_table_to_excel('xlsx');
        });


        function html_table_to_excel_prjt123(type)
        {
            var data = document.getElementById('employee_data_project123');

            var file = XLSX.utils.table_to_book(data, {sheet: "sheet1"});

            XLSX.write(file, { bookType: type, bookSST: true, type: 'base64' });

            XLSX.writeFile(file, 'Student Degree Wise.' + type);
        }

        $(document).on('click', '#export_button_project123', function() {
    html_table_to_excel_prjt123('xlsx');
});


        function html_table_to_excel4(type)
        {
            var data = document.getElementById('faculty_wise');

            var file = XLSX.utils.table_to_book(data, {sheet: "sheet1"});

            XLSX.write(file, { bookType: type, bookSST: true, type: 'base64' });

            XLSX.writeFile(file, 'Student Faculty Wise.' + type);
        }


        const export_button4 = document.getElementById('export_button_faculty');

        export_button4.addEventListener('click', () =>  {
            html_table_to_excel4('xlsx');
        });


        $(document).ready(function() {
            // responsive table

            $('#example23').DataTable({
                responsive: true,
                dom: 'Bfrtip',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });
            $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass('btn btn-primary mr-1');
        });
    </script>

    <script>
        $(document).ready(function() {
            // responsive table

            $('#example24').DataTable({
                responsive: true,
                dom: 'Bfrtip',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });
            $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass('btn btn-primary mr-1');
        });
    </script>
    <script>
        $(document).ready(function() {
            // responsive table

            $('#example25').DataTable({
                responsive: true,
                dom: 'Bfrtip',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });
            $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass('btn btn-primary mr-1');
        });
    </script>
    <script>
        $(document).ready(function() {
            // responsive table

            $('#example26').DataTable({
                responsive: true,
                dom: 'Bfrtip',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });
            $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass('btn btn-primary mr-1');
        });
    </script>
    <script>
        $(document).ready(function() {
            // responsive table

            $('#example27').DataTable({
                responsive: true,
                dom: 'Bfrtip',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });
            $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass('btn btn-primary mr-1');
        });
    </script>
    <script>
        $(document).ready(function() {
            // responsive table

            $('#example28').DataTable({
                responsive: true,
                dom: 'Bfrtip',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });
            $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass('btn btn-primary mr-1');
        });
    </script>
    <script>
        $(document).ready(function() {
            // responsive table

            $('#example29').DataTable({
                responsive: true,
                dom: 'Bfrtip',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });
            $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass('btn btn-primary mr-1');
        });
    </script>
    <script>
        $(document).ready(function() {
            // responsive table

            $('#example30').DataTable({
                responsive: true,
                dom: 'Bfrtip',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });
            $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass('btn btn-primary mr-1');
        });
    </script>
    <script>
        $('#midterm_admitcard_tab').show();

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
    </script>
    <script>
        window.onload = function() {
            var selItem = sessionStorage.getItem("SelItem");
            $('#sort-item').val(selItem);
        }
        $('#sort-item').change(function() {
            var selVal = $(this).val();
            sessionStorage.setItem("SelItem", selVal);
        });
    </script>
    @if (isset($show_all_view))
        @if ($show_all_view == true)
            <script>
                $('.t-Body-title').show();
                $('.profiledata').show();
            </script>
        @endif
    @endif

    <script>

        $(document).ready(function () {

            $('.modalbtnstyle').click(function (e) {

                e.preventDefault();

                var admitted=$(this).attr('data-id');
                var project_id=$(this).attr('data-project_id');
                var program_id=$(this).attr('data-program_id');
                var offer_type=$('#sort-item').val();
                $.ajax({

                    url: "{{ route('admiission-students-against-program') }}",

                    type: "GET",

                    data: {

                        admitted: admitted,
                        project_id: project_id,
                        offer_type: offer_type,
                        program_id: program_id
                    },

                    success: function(data) {
                        $('.attendance_detail_body').empty().append(data.obe_detail_list);

                        //$("td:nth-child(7)").html(data.paid_std);
                        $('#AttendancedetailModal').modal('show');

                    }

                })


            });
            $('.modalbtnstylePaid').click(function (e) {

                e.preventDefault();

                var paid=$(this).attr('data-id');
                var project_id=$(this).attr('data-project_id');
                var program_id=$(this).attr('data-program_id');
                var offer_type=$('#sort-item').val();
                // console.log(paid);
                $.ajax({

                    url: "{{ route('admiission-students-against-program-paid') }}",

                    type: "GET",

                    data: {

                        paid: paid,
                        project_id: project_id,
                        offer_type: offer_type,
                        program_id: program_id
                    },

                    success: function(data) {


                        $('.attendance_detail_body').empty().append(data.obe_detail_list);

                        $('#AttendancedetailModal').modal('show');

                    }

                })


            });


            $('.modalbtnstylePaid_faculty').click(function (e) {

e.preventDefault();

var project_id=$(this).attr('data-project_id');
var faculty_id=$(this).attr('data-faculty_id');
var offer_type=$('#sort-item').val();
// console.log(paid);
$.ajax({

    url: "{{ route('admiission-students-against-program-paid-faculty') }}",

    type: "GET",

    data: {
        project_id: project_id,
        offer_type: offer_type,
        faculty_id: faculty_id
    },

    success: function(data) {


        $('.attendance_detail_body').empty().append(data.obe_detail_list);

        $('#AttendancedetailModal').modal('show');
        $('#export_button_project123').hide();

            $('.bodydatafaculty').DataTable({
                responsive: true,
    dom: 'Bfrtip',
    paging: false, // Disable pagination
    lengthChange: false, // Remove page length dropdown
    buttons: [
        'copy', 'csv', 'excel', 'pdf', 'print'
    ],
    autoWidth: false, // Disable DataTables auto-calculation of column width
    columnDefs: [
        { width: "20%", targets: "_all" } // Set 100% width for all columns
    ]
});

    }

})


});


$('.modalbtnstylePaid_project').click(function (e) {

e.preventDefault();

var project_id=$(this).attr('data-project_id');
var faculty_id=$(this).attr('data-faculty_id');
var offer_type=$('#sort-item').val();
// console.log(paid);
$.ajax({

    url: "{{ route('admiission-students-against-program-paid-project') }}",

    type: "GET",

    data: {
        project_id: project_id,
        offer_type: offer_type,
        faculty_id: faculty_id
    },

    success: function(data) {


        $('.attendance_detail_body').empty().append(data.obe_detail_list);

        $('#AttendancedetailModal').modal('show');

         // Destroy any existing DataTable instance on the table
         if ($.fn.DataTable.isDataTable('.bodydataproject')) {
                $('.bodydataproject').DataTable().clear().destroy();
            }

            $('.bodydataproject').DataTable({
                responsive: true,
    dom: 'Bfrtip',
    paging: false, // Disable pagination
    lengthChange: false, // Remove page length dropdown
    buttons: [
        'copy', 'csv', 'excel', 'pdf', 'print'
    ],
    autoWidth: false, // Disable DataTables auto-calculation of column width
    columnDefs: [
        { width: "20%", targets: "_all" } // Set 100% width for all columns
    ]
});

    }

})


});


        });

        document.getElementById("btn").addEventListener("click", () => {
            let table2excel = new Table2Excel();
            table2excel.export(document.querySelector("#Record"));
        });


    </script>
@endsection
