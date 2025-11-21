@extends('layout.main')
@section('title','HR Dashboard')

@section('main')

    <?php

    $project_id=$_GET['id'];

    ?>
    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Main Campus</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">

                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                    <li class="breadcrumb-item active"><a href="{{route('hr-dashboard')}}">Hr Dashboard</a> </li>

                </ol>
            </div>
        </div>
    </div>
    <div class="row m-t-15">
        <!-- Column -->


            <div class="col-lg-3 col-md-6">
                <div class="card">
                    <a href="{{route('hr-campus-emp-join')}}?id={{$project_id}}">
                        <div class="card-body">

                            <div class="d-flex no-block">
                                <div class="round align-self-center round-success"><i class="ti-user"></i></div>
                                <div class="m-l-10 align-self-center"><h3 class="m-b-0">{{$this_month_join->total_emp}}</h3>
                                    <h5 class="text-muted m-b-0"><b>This Month Join</b></h5>
                                </div>
                            </div>

                        </div>
                    </a>
                </div>
            </div>


                <div class="col-lg-3 col-md-6">
                    <div class="card">
                        <a href="#">
                            <div class="card-body">
                                <div class="d-flex no-block">
                                    <div class="round align-self-center round-info"><i class="ti-user"></i></div>
                                    <div class="m-l-10 align-self-center">
                                        <h3 class="m-b-0">{{$this_month_left->total_emp}}</h3>
                                        <h5 class="text-muted m-b-0">This Month Left</h5></div>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex no-block">
                                <div class="round align-self-center round-danger"><i class="icon-wallet"></i></div>
                                <div class="m-l-10 align-self-center">
                                    <h3 class="m-b-0">1212</h3>
                                    <h5 class="text-muted m-b-0">OT Amount Last Month</h5></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex no-block">
                                <div class="round align-self-center round-success"><i class="icon-wallet"></i></div>
                                <div class="m-l-10 align-self-center">
                                    <h3 class="m-b-0">3323</h3>
                                    <h5 class="text-muted m-b-0">Locum Amount Last Month</h5></div>
                            </div>
                        </div>
                    </div>
                </div>

    </div>

    {{--    <div class="row m-t-15">--}}
    {{--        <!-- Column -->--}}
    {{--        <div class="col-lg-3 col-md-6">--}}
    {{--            <div class="card">--}}
    {{--                <a href="javascript:0">--}}
    {{--                    <div class="card-body">--}}

    {{--                        <div class="d-flex no-block">--}}
    {{--                            <div class="round align-self-center round-success"><i class="icon-wallet"></i></div>--}}
    {{--                            <div class="m-l-10 align-self-center">--}}
    {{--                                <h3 class="m-b-0">232323</h3>--}}
    {{--                                <h5 class="text-muted m-b-0">Last Month Gross Salary</h5>--}}
    {{--                            </div>--}}
    {{--                        </div>--}}

    {{--                    </div>--}}
    {{--                </a>--}}
    {{--            </div>--}}
    {{--        </div>--}}
    {{--        <!-- Column -->--}}
    {{--        <!-- Column -->--}}
    {{--        <div class="col-lg-3 col-md-6">--}}
    {{--            <div class="card">--}}
    {{--                <a href="#">--}}
    {{--                    <div class="card-body">--}}
    {{--                        <div class="d-flex no-block">--}}
    {{--                            <div class="round align-self-center round-info"><i class="icon-wallet"></i></div>--}}
    {{--                            <div class="m-l-10 align-self-center">--}}
    {{--                                <h3 class="m-b-0">232323</h3>--}}
    {{--                                <h5 class="text-muted m-b-0">Last Day Sale Cafetaria</h5></div>--}}
    {{--                        </div>--}}
    {{--                    </div>--}}
    {{--                </a>--}}
    {{--            </div>--}}
    {{--        </div>--}}
    {{--        <!-- Column -->--}}
    {{--        <!-- Column -->--}}
    {{--        <div class="col-lg-3 col-md-6">--}}
    {{--            <div class="card">--}}
    {{--                <div class="card-body">--}}
    {{--                    <div class="d-flex no-block">--}}
    {{--                        <div class="round align-self-center round-danger"><i class="icon-wallet"></i></div>--}}
    {{--                        <div class="m-l-10 align-self-center">--}}
    {{--                            <h3 class="m-b-0">3232323</h3>--}}
    {{--                            <h5 class="text-muted m-b-0">TEST</h5></div>--}}
    {{--                    </div>--}}
    {{--                </div>--}}
    {{--            </div>--}}
    {{--        </div>--}}
    {{--        <!-- Column -->--}}
    {{--        <!-- Column -->--}}
    {{--        <div class="col-lg-3 col-md-6">--}}
    {{--            <div class="card">--}}
    {{--                <div class="card-body">--}}
    {{--                    <div class="d-flex no-block">--}}
    {{--                        <div class="round align-self-center round-success"><i class="ti-user"></i></div>--}}
    {{--                        <div class="m-l-10 align-self-center">--}}
    {{--                            <h3 class="m-b-0">3332</h3>--}}
    {{--                            <h5 class="text-muted m-b-0">TEST</h5></div>--}}
    {{--                    </div>--}}
    {{--                </div>--}}
    {{--            </div>--}}
    {{--        </div>--}}
    {{--        <!-- Column -->--}}
    {{--    </div>--}}
    <div class="row mt-2">
        <!-- Column -->
        {{--        <div class="col-lg-8 col-md-12">--}}
        {{--            <div class="card">--}}
        {{--                <div class="card-body">--}}
        {{--                    <div class="d-flex m-b-40 align-items-center no-block">--}}
        {{--                        <h5 class="card-title ">PRODUCT SALES</h5>--}}
        {{--                        <div class="ml-auto">--}}
        {{--                            <ul class="list-inline font-12">--}}
        {{--                                <li><i class="fa fa-circle text-cyan"></i> Iphone</li>--}}
        {{--                                <li><i class="fa fa-circle text-primary"></i> IMac</li>--}}
        {{--                            </ul>--}}
        {{--                        </div>--}}
        {{--                    </div>--}}
        {{--                    <div id="morris-area-chart2" style="height: 400px;"></div>--}}
        {{--                </div>--}}
        {{--            </div>--}}
        {{--        </div>--}}
        <!-- Column -->
        <div class="col-lg-6 col-md-12">
            <div class="row">
                <!-- Column -->
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Main Campus</h5>
                            <h5 class="card-title">Gender Wise Employees</h5>
                            <div id="morris-donut-chart" class="ecomm-donute"></div>
                            <ul class="list-inline m-t-30 text-center mb-1 d-flex">
                                <li class="list-inline-item p-r-20">
                                    <h5 class="text-muted"><i class="fa fa-circle" style="color: #fb9678;"></i> Male
                                    </h5>
                                    <h4 class="m-b-0">{{$dashboard_gender_count->male}}</h4>
                                </li>
                                <li class="list-inline-item p-r-20">
                                    <h5 class="text-muted"><i class="fa fa-circle" style="color: #01c0c8;"></i> Female
                                    </h5>
                                    <h4 class="m-b-0">{{$dashboard_gender_count->female}}</h4>
                                </li>
                                <li class="list-inline-item">
                                    <h5 class="text-muted"><i class="fa fa-circle" style="color: #4F5467;"></i> Total
                                        Employees</h5>
                                    <h4 class="m-b-0">{{$dashboard_gender_count->total}}</h4>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <!-- Column -->
                <!-- Column -->
            </div>
        </div>
        <div class="col-lg-6 col-md-12">
            <div class="row">
                <!-- Column -->
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Main Campus</h5>
                            <h5 class="card-title">Age Wise Employees</h5>
                            <div id="morris-donut-chart1" class="ecomm-donute"></div>
                            <ul class="list-inline m-t-30 text-center mb-1 d-flex">
                                <li class="list-inline-item p-r-20">
                                    <h5 class="text-muted"><i class="fa fa-circle" style="color: #fb9678;"></i> 18-30
                                    </h5>
                                    <h4 class="m-b-0">1111</h4>
                                </li>
                                <li class="list-inline-item p-r-20">
                                    <h5 class="text-muted"><i class="fa fa-circle" style="color: #01c0c8;"></i> 31-40
                                    </h5>
                                    <h4 class="m-b-0">223</h4>
                                </li>
                                <li class="list-inline-item">
                                    <h5 class="text-muted"><i class="fa fa-circle" style="color: #4F5467;"></i> 41-50
                                    </h5>
                                    <h4 class="m-b-0">113</h4>
                                </li>
                                </li>
                                <li class="list-inline-item">
                                    <h5 class="text-muted"><i class="fa fa-circle" style="color: #b5651d;"></i> 51-60
                                    </h5>
                                    <h4 class="m-b-0">332</h4>
                                </li>
                                <li class="list-inline-item">
                                    <h5 class="text-muted"><i class="fa fa-circle" style="color: #DC143C;"></i> 61-above
                                    </h5>
                                    <h4 class="m-b-0">332</h4>
                                </li>
                                <li class="list-inline-item">
                                    <h5 class="text-muted"><i class="fa fa-circle" style="color: green;"></i>Total
                                    </h5>
                                    <h4 class="m-b-0">23444</h4>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <!-- Column -->
                <!-- Column -->
            </div>
        </div>

    </div>
    <div class="row">
        <div class="col-lg-6 col-md-12">
            <div class="row">
                <!-- Column -->
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Category Wise Status</h5>
                            <div id="morris-donut-chart2" class="ecomm-donute"></div>
                            <ul class="list-inline m-t-30 text-center mb-1 ">
                                <li class="list-inline-item p-r-20">
                                    <h5 class="text-muted"><i class="fa fa-circle" style="color: #29a329;"></i>Confirm
                                    </h5>
                                    <h4 class="m-b-0">{{$emp_status_count->confirm}}</h4>
                                </li>
                                <li class="list-inline-item p-r-20">
                                    <h5 class="text-muted"><i class="fa fa-circle" style="color: #b5651d;"></i>Contract
                                    </h5>
                                    <h4 class="m-b-0">{{$emp_status_count->contract}}</h4>
                                </li>
                                <li class="list-inline-item">
                                    <h5 class="text-muted"><i class="fa fa-circle" style="color: #4F5467;"></i>Probation
                                    </h5>
                                    <h4 class="m-b-0">{{$emp_status_count->probation}}</h4>
                                </li>

                                <li class="list-inline-item">
                                    <h5 class="text-muted"><i class="fa fa-circle" style="color: #ff33cc;"></i>Adhoc
                                    </h5>
                                    <h4 class="m-b-0">{{$emp_status_count->adhoc}}</h4>
                                </li>
                                <li class="list-inline-item">
                                    <h5 class="text-muted"><i class="fa fa-circle" style="color: #FFC0CB;"></i>Adjunct
                                    </h5>
                                    <h4 class="m-b-0">{{$emp_status_count->adjunct}}</h4>
                                </li>
                                <li class="list-inline-item">
                                    <h5 class="text-muted"><i class="fa fa-circle" style="color: #fb9678;"></i>House Officer
                                    </h5>
                                    <h4 class="m-b-0">{{$emp_status_count->house_officer}}</h4>
                                </li>
                                <li class="list-inline-item">
                                    <h5 class="text-muted"><i class="fa fa-circle" style="color: #F1C40F;"></i>FCPS Trainee

                                    </h5>
                                    <h4 class="m-b-0">{{$emp_status_count->fcps_trainee}}</h4>
                                </li>
                                <li class="list-inline-item">
                                    <h5 class="text-muted"><i class="fa fa-circle" style="color: #F1C40F;"></i>Management Trainee

                                    </h5>
                                    <h4 class="m-b-0">{{$emp_status_count->management_trainee}}</h4>
                                </li>
                                <li class="list-inline-item">
                                    <h5 class="text-muted"><i class="fa fa-circle" style="color: #F1C40F;"></i>Daily Wages

                                    </h5>
                                    <h4 class="m-b-0">{{$emp_status_count->daily_wages}}</h4>
                                </li>
                                <li class="list-inline-item">
                                    <h5 class="text-muted"><i class="fa fa-circle" style="color: #F1C40F;"></i>Visiting teacher

                                    </h5>
                                    <h4 class="m-b-0">{{$emp_status_count->visiting_teacher}}</h4>
                                </li>

                                <li class="list-inline-item">
                                    <h5 class="text-muted"><i class="fa fa-circle" style="color: #F1C40F;"></i>Visiting Consultant

                                    </h5>
                                    <h4 class="m-b-0">{{$emp_status_count->visiting_consultant}}</h4>
                                </li>

                                <li class="list-inline-item">
                                    <h5 class="text-muted"><i class="fa fa-circle" style="color: red;"></i>Total

                                    </h5>
                                    <h4 class="m-b-0">{{$emp_status_count->total}}</h4>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <!-- Column -->
                <!-- Column -->
            </div>
        </div>


        <div class="col-lg-6 col-md-12">
            <div class="row">
                <!-- Column -->
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Main Campus</h5>
                            <h5 class="card-title">COVID19 Vaccine Status</h5>
                            <div id="morris-donut-chart3" class="ecomm-donute"></div>
                            <ul class="list-inline m-t-30 text-center mb-1 d-flex">
                                <li class="list-inline-item p-r-20">
                                    <h5 class="text-muted"><i class="fa fa-circle" style="color: #29a329;"></i>Vaccinated
                                    </h5>
                                    <h4 class="m-b-0">{{$covid19_vaccine->vaccinated}}</h4>
                                </li>
                                <li class="list-inline-item p-r-20">
                                    <h5 class="text-muted"><i class="fa fa-circle" style="color: #DC143C;"></i>Not
                                        Vaccinated</h5>
                                    <h4 class="m-b-0">{{$covid19_vaccine->not_vaccinated}}</h4>
                                </li>
                                <li class="list-inline-item">
                                    <h5 class="text-muted"><i class="fa fa-circle" style="color: #F1C40F;"></i>Pending
                                    </h5>
                                    <h4 class="m-b-0">{{$covid19_vaccine->pending}}</h4>
                                </li>
                                <li class="list-inline-item">
                                    <h5 class="text-muted"><i class="fa fa-circle" style="color: saddlebrown;"></i>Total
                                    </h5>
                                    <h4 class="m-b-0">{{$covid19_vaccine->total}}</h4>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <!-- Column -->
                <!-- Column -->
            </div>
        </div>
    </div>
    <div class="col-md-12">
        <div class="row">
            <div class="col-lg-6 col-md-12">
                <div class="row">
                    <!-- Column -->
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">Main Campus</h5>
                                <h5 class="card-title">Religion Wise Employees</h5>
                                <div id="morris-donut-chart4" class="ecomm-donute"></div>
                                <ul class="list-inline m-t-30 text-center mb-1 d-flex">
                                    <li class="list-inline-item p-r-20">
                                        <h5 class="text-muted"><i class="fa fa-circle" style="color: #fb9678;"></i>Muslims
                                        </h5>
                                        <h4 class="m-b-0">{{$religion_wise->islam}}</h4>
                                    </li>
                                    <li class="list-inline-item p-r-20">
                                        <h5 class="text-muted"><i class="fa fa-circle" style="color: #01c0c8;"></i>Christians
                                        </h5>
                                        <h4 class="m-b-0">{{$religion_wise->christian}}</h4>
                                    </li>
                                    <li class="list-inline-item">
                                        <h5 class="text-muted"><i class="fa fa-circle" style="color: #4F5467;"></i>Hindus
                                        </h5>
                                        <h4 class="m-b-0">{{$religion_wise->hindu}}</h4>
                                    </li>
                                    </li>
                                    <li class="list-inline-item">
                                        <h5 class="text-muted"><i class="fa fa-circle" style="color: #b5651d;"></i>Others
                                        </h5>
                                        <h4 class="m-b-0">{{$religion_wise->parsi}}</h4>
                                    </li>
                                    <li class="list-inline-item">
                                        <h5 class="text-muted"><i class="fa fa-circle" style="color: greenyellow;"></i>Total
                                        </h5>
                                        <h4 class="m-b-0">{{$religion_wise->total}}</h4>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <!-- Column -->
                    <!-- Column -->
                </div>
            </div>







            {{--            <div class="col-lg-6 col-md-12">--}}
            {{--                <div class="row">--}}
            {{--                    <!-- Column -->--}}
            {{--                    <div class="col-md-12">--}}
            {{--                        <div class="card">--}}
            {{--                            <div class="card-body">--}}
            {{--                                <h5 class="card-title">Qualification Wise Employees(UNDER CONSTRUCTION)</h5>--}}
            {{--                                <div id="morris-donut-chart5" class="ecomm-donute"></div>--}}
            {{--                                <ul class="list-inline m-t-30 text-center mb-1">--}}
            {{--                                    <li class="list-inline-item p-r-20">--}}
            {{--                                        <h5 class="text-muted"><i class="fa fa-circle" style="color: #fb9678;"></i>Middle--}}
            {{--                                        </h5>--}}
            {{--                                        <h4 class="m-b-0">{{$qualification_wise->middle}}</h4>--}}
            {{--                                    </li>--}}
            {{--                                    <li class="list-inline-item p-r-20">--}}
            {{--                                        <h5 class="text-muted"><i class="fa fa-circle" style="color: #01c0c8;"></i>matric--}}
            {{--                                        </h5>--}}
            {{--                                        <h4 class="m-b-0">{{$qualification_wise->matric}}</h4>--}}
            {{--                                    </li>--}}
            {{--                                    <li class="list-inline-item">--}}
            {{--                                        <h5 class="text-muted"><i class="fa fa-circle" style="color: #4F5467;"></i>inter--}}
            {{--                                        </h5>--}}
            {{--                                        <h4 class="m-b-0">{{$qualification_wise->inter}}</h4>--}}
            {{--                                    </li>--}}
            {{--                                    </li>--}}
            {{--                                    <li class="list-inline-item">--}}
            {{--                                        <h5 class="text-muted"><i class="fa fa-circle" style="color: #b5651d;"></i>O levels--}}
            {{--                                        </h5>--}}
            {{--                                        <h4 class="m-b-0">{{$qualification_wise->olevels}}</h4>--}}
            {{--                                    </li>--}}
            {{--                                    <li class="list-inline-item">--}}
            {{--                                        <h5 class="text-muted"><i class="fa fa-circle" style="color: greenyellow;"></i>A levels--}}
            {{--                                        </h5>--}}
            {{--                                        <h4 class="m-b-0">{{$qualification_wise->alevels}}</h4>--}}
            {{--                                    </li>--}}
            {{--                                    <li class="list-inline-item">--}}
            {{--                                        <h5 class="text-muted"><i class="fa fa-circle" style="color: greenyellow;"></i>BA--}}
            {{--                                        </h5>--}}
            {{--                                        <h4 class="m-b-0">{{$qualification_wise->ba}}</h4>--}}
            {{--                                    </li>--}}
            {{--                                    <li class="list-inline-item">--}}
            {{--                                        <h5 class="text-muted"><i class="fa fa-circle" style="color: greenyellow;"></i>B.Com--}}
            {{--                                        </h5>--}}
            {{--                                        <h4 class="m-b-0">{{$qualification_wise->bcom}}</h4>--}}
            {{--                                    </li>--}}
            {{--                                    <li class="list-inline-item">--}}
            {{--                                        <h5 class="text-muted"><i class="fa fa-circle" style="color: greenyellow;"></i>BSC--}}
            {{--                                        </h5>--}}
            {{--                                        <h4 class="m-b-0">{{$qualification_wise->bsc}}</h4>--}}
            {{--                                    </li>--}}
            {{--                                    <li class="list-inline-item">--}}
            {{--                                        <h5 class="text-muted"><i class="fa fa-circle" style="color: greenyellow;"></i>BBA--}}
            {{--                                        </h5>--}}
            {{--                                        <h4 class="m-b-0">{{$qualification_wise->bba}}</h4>--}}
            {{--                                    </li>--}}
            {{--                                    <li class="list-inline-item">--}}
            {{--                                        <h5 class="text-muted"><i class="fa fa-circle" style="color: greenyellow;"></i>BS--}}
            {{--                                        </h5>--}}
            {{--                                        <h4 class="m-b-0">{{$qualification_wise->bs}}</h4>--}}
            {{--                                    </li>--}}
            {{--                                    <li class="list-inline-item">--}}
            {{--                                        <h5 class="text-muted"><i class="fa fa-circle" style="color: greenyellow;"></i>BE--}}
            {{--                                        </h5>--}}
            {{--                                        <h4 class="m-b-0">{{$qualification_wise->be}}</h4>--}}
            {{--                                    </li>--}}
            {{--                                    <li class="list-inline-item">--}}
            {{--                                        <h5 class="text-muted"><i class="fa fa-circle" style="color: greenyellow;"></i>BSCN--}}
            {{--                                        </h5>--}}
            {{--                                        <h4 class="m-b-0">{{$qualification_wise->bscn}}</h4>--}}
            {{--                                    </li>--}}
            {{--                                    <li class="list-inline-item">--}}
            {{--                                        <h5 class="text-muted"><i class="fa fa-circle" style="color: greenyellow;"></i>MA--}}
            {{--                                        </h5>--}}
            {{--                                        <h4 class="m-b-0">{{$qualification_wise->ma}}</h4>--}}
            {{--                                    </li>--}}
            {{--                                    <li class="list-inline-item">--}}
            {{--                                        <h5 class="text-muted"><i class="fa fa-circle" style="color: greenyellow;"></i>M Com--}}
            {{--                                        </h5>--}}
            {{--                                        <h4 class="m-b-0">{{$qualification_wise->mcom}}</h4>--}}
            {{--                                    </li>--}}
            {{--                                    <li class="list-inline-item">--}}
            {{--                                        <h5 class="text-muted"><i class="fa fa-circle" style="color: greenyellow;"></i>MSC--}}
            {{--                                        </h5>--}}
            {{--                                        <h4 class="m-b-0">{{$qualification_wise->msc}}</h4>--}}
            {{--                                    </li>--}}
            {{--                                    <li class="list-inline-item">--}}
            {{--                                        <h5 class="text-muted"><i class="fa fa-circle" style="color: greenyellow;"></i>MBA--}}
            {{--                                        </h5>--}}
            {{--                                        <h4 class="m-b-0">{{$qualification_wise->mba}}</h4>--}}
            {{--                                    </li>--}}
            {{--                                    <li class="list-inline-item">--}}
            {{--                                        <h5 class="text-muted"><i class="fa fa-circle" style="color: greenyellow;"></i>MBBS--}}
            {{--                                        </h5>--}}
            {{--                                        <h4 class="m-b-0">{{$qualification_wise->mbbs}}</h4>--}}
            {{--                                    </li>--}}
            {{--                                    <li class="list-inline-item">--}}
            {{--                                        <h5 class="text-muted"><i class="fa fa-circle" style="color: greenyellow;"></i>MCPS--}}
            {{--                                        </h5>--}}
            {{--                                        <h4 class="m-b-0">{{$qualification_wise->mcps}}</h4>--}}
            {{--                                    </li>--}}
            {{--                                    <li class="list-inline-item">--}}
            {{--                                        <h5 class="text-muted"><i class="fa fa-circle" style="color: greenyellow;"></i>FCPS I--}}
            {{--                                        </h5>--}}
            {{--                                        <h4 class="m-b-0">{{$qualification_wise->fcpsi}}</h4>--}}
            {{--                                    </li>--}}
            {{--                                    <li class="list-inline-item">--}}
            {{--                                        <h5 class="text-muted"><i class="fa fa-circle" style="color: greenyellow;"></i>FCPS--}}
            {{--                                        </h5>--}}
            {{--                                        <h4 class="m-b-0">{{$qualification_wise->fcps}}</h4>--}}
            {{--                                    </li>--}}
            {{--                                    <li class="list-inline-item">--}}
            {{--                                        <h5 class="text-muted"><i class="fa fa-circle" style="color: greenyellow;"></i>MRCP--}}
            {{--                                        </h5>--}}
            {{--                                        <h4 class="m-b-0">{{$qualification_wise->mrcp}}</h4>--}}
            {{--                                    </li>--}}
            {{--                                </ul>--}}
            {{--                            </div>--}}
            {{--                        </div>--}}
            {{--                    </div>--}}
            {{--                    <!-- Column -->--}}
            {{--                    <!-- Column -->--}}
            {{--                </div>--}}
            {{--            </div>--}}
        </div>
    </div>
    {{--    <div class="card">--}}
    {{--        <div class="card-body">--}}
    {{--            <h4 class="card-title">Qualification (Testing)</h4>--}}
    {{--                        <h6 class="card-subtitle">Last 4 Months</h6>--}}
    {{--            <div class="table-responsive m-t-40">--}}
    {{--                <table id="myTable" class="table table-bordered table-striped color-table warning-table">--}}
    {{--                    <thead>--}}
    {{--                    <tr>--}}
    {{--                        <th>Middle</th>--}}
    {{--                        <th>Matric</th>--}}
    {{--                        <th>Inter</th>--}}
    {{--                        <th>O-Levels</th>--}}
    {{--                        <th>A-Levels</th>--}}
    {{--                        <th>BA</th>--}}
    {{--                        <th>B.Com</th>--}}
    {{--                        <th>BSC</th>--}}
    {{--                        <th>BBA</th>--}}
    {{--                        <th>BS</th>--}}
    {{--                        <th>BE</th>--}}


    {{--                    </tr>--}}
    {{--                    </thead>--}}
    {{--                    <tbody>--}}

    {{--                        <tr>--}}
    {{--                           <td>{{$qualification_wise->middle}}</td>--}}
    {{--                           <td>{{$qualification_wise->matric}}</td>--}}

    {{--                            <td>{{$qualification_wise->inter}}</td>--}}
    {{--                            <td>{{$qualification_wise->olevels}}</td>--}}
    {{--                            <td>{{$qualification_wise->alevels}}</td>--}}
    {{--                            <td>{{$qualification_wise->ba}}</td>--}}
    {{--                            <td>{{$qualification_wise->bcom}}</td>--}}
    {{--                            <td>{{$qualification_wise->bsc}}</td>--}}
    {{--                            <td>{{$qualification_wise->bba}}</td>--}}
    {{--                            <td>{{$qualification_wise->bs}}</td>--}}
    {{--                            <td>{{$qualification_wise->be}}</td>--}}

    {{--                        </tr>--}}

    {{--                    </tbody>--}}
    {{--                </table>--}}
    {{--                <table id="myTable" class="table table-bordered table-striped color-table warning-table">--}}
    {{--                    <thead>--}}
    {{--                    <tr>--}}
    {{--                        <th>BSCN</th>--}}
    {{--                        <th>MA</th>--}}
    {{--                        <th>M.Com</th>--}}
    {{--                        <th>MSC</th>--}}
    {{--                        <th>MBA</th>--}}
    {{--                        <th>MBBS</th>--}}
    {{--                        <th>MCPS</th>--}}
    {{--                        <th>FCPS-I</th>--}}
    {{--                        <th>MRCP</th>--}}
    {{--                        <th>Total</th>--}}

    {{--                    </tr>--}}
    {{--                    </thead>--}}
    {{--                    <tbody>--}}

    {{--                    <tr>--}}
    {{--                        <td>{{$qualification_wise->bscn}}</td>--}}
    {{--                        <td>{{$qualification_wise->ma}}</td>--}}
    {{--                        <td>{{$qualification_wise->mcom}}</td>--}}

    {{--                        <td>{{$qualification_wise->msc}}</td>--}}
    {{--                        <td>{{$qualification_wise->mba}}</td>--}}
    {{--                        <td>{{$qualification_wise->mbbs}}</td>--}}
    {{--                        <td>{{$qualification_wise->mcps}}</td>--}}
    {{--                        <td>{{$qualification_wise->fcpsi}}</td>--}}
    {{--                        <td>{{$qualification_wise->mrcp}}</td>--}}
    {{--                        <td>{{$qualification_wise->total}}</td>--}}
    {{--                    </tr>--}}

    {{--                    </tbody>--}}
    {{--                </table>--}}
    {{--            </div>--}}
    {{--        </div>--}}
    {{--    </div>--}}

@endsection
<?php
    if(isset($_GET['id']) !==""){
        $id =$_GET['id'];
    }
    ?>
@section('script')
    <script>
        $(function () {

            $id ='{{$id}}';
            // Morris donut chart
            //Gender Wise EMPLOYEES
            Morris.Donut({
                element: 'morris-donut-chart',
                data: [{
                    label: "Male",
                    value: {{$dashboard_gender_count->male}},
                }, {
                    label: "Female",
                    value: {{$dashboard_gender_count->female}}
                }],
                resize: true,
                colors: ['#fb9678', '#01c0c8', '#4F5467']
            }).on('click', function (i, row) {
                if (row.label == "Male") {
                    window.location = '{{route('hr-campus-gender-wise')}}?id=<?=base64_encode('Male');?>&projects=<?= base64_encode($id); ?>'
                } else if (row.label == "Female") {
                    window.location = '{{route('hr-campus-gender-wise')}}?id=<?=base64_encode('Female');?>&projects=<?= base64_encode($id); ?>'
                }
                console.log(row.label);
            });

        });

        //AGE WISE EMPLOYEES
        Morris.Donut({
            element: 'morris-donut-chart1',
            data: [{
                label: "Age 18-30",
                value: 22,

            }, {
                label: "Age 31-40",
                value: 22,
            }, {
                label: "Age 41-50",
                value: 333
            }, {
                label: "Age 51-60",
                value: 43
            },
                {
                    label: "Age 61-Above",
                    value: 34,
                }],
            resize: true,
            colors: ['#fb9678', '#01c0c8', '#4F5467', '#b5651d','#DC143C']
        }).on('click', function (i, row) {
            // Do your actions
            // Example:
            //displayData(i, row);
            if (row.label == "Age 18-30") {
                window.location = '?from=18&to=30'
            } else if (row.label == "Age 31-40") {
                window.location = '?from=31&to=40'
            } else if(row.label == "Age 41-50"){
                window.location = '?from=41&to=50'
            }
            else if(row.label == "Age 51-60"){
                window.location = '?from=51&to=60'

            }
            else if(row.label == "Age 61-Above") {
                window.location = '?from=61&to=70'
            }
            console.log(row.label);
            //  alert(i, row);
        });

        //Category WISE EMPLOYEES
        Morris.Donut({
            element: 'morris-donut-chart2',
            data: [{
                label: "Confirm",
                value:  {{$emp_status_count->confirm}},

            },
                {
                    label: "Contract",
                    value:  {{$emp_status_count->contract}},

                },
                {
                    label: "Probation",
                    value:  {{$emp_status_count->probation}},
                },
                {
                    label: "Adhoc",
                    value:  {{$emp_status_count->adhoc}},
                },
                {
                    label: "Adjunct",
                    value:  {{$emp_status_count->adjunct}},
                },
                {
                    label: "House Officer",
                    value:  {{$emp_status_count->house_officer}},
                },
                {
                    label: "FCPS Trainee",
                    value:  {{$emp_status_count->fcps_trainee}},
                },
                {
                    label: "Management Trainee",
                    value:  {{$emp_status_count->management_trainee}},
                },
                {
                    label: "Daily Wages",
                    value:  {{$emp_status_count->daily_wages}},
                },
                {
                    label: "Visiting Teacher",
                    value:  {{$emp_status_count->visiting_teacher}},
                },
                {
                    label: "Visiting Consultant",
                    value:  {{$emp_status_count->visiting_consultant}}
                }
            ],
            resize: true,
            colors: ['#29a329', '#b5651d','#4F5467','#ff33cc', '#FFC0CB','#fb9678','#F1C40F','#F1C40F','#F1C40F','#F1C40F','#F1C40F']


        }).on('click', function (i, row) {
            // Do your actions
            // Example:
            //displayData(i, row);
            if (row.label == "Confirm") {
                window.location = '?id=1'
            } else if (row.label == "Contract") {
                window.location = '?id=2'
            } else if(row.label == "Probation"){
                window.location = '?id=3'

            }
            else if(row.label == "Adhoc"){
                window.location = '?id=4'

            }
            else if(row.label == "Adjunct"){
                window.location = '?id=5'

            }
            else if(row.label == "House Officer"){
                window.location = '?id=6'

            }
            else if(row.label == "FCPS Trainee"){
                window.location = '?id=7'

            } else if(row.label == "Management Trainee"){
                window.location = '?id=8'

            } else if(row.label == "Daily Wages"){
                window.location = '?id=9'

            }else if(row.label == "Visiting Teacher"){
                window.location = '?id=10'

            }
            else{
                window.location = '?id=0011'
            }
            console.log(row.label);
            //  alert(i, row);
        });

        //COVID19 Vaccine ststus
        Morris.Donut({
            element: 'morris-donut-chart3',
            data: [{
                label: "Vaccinated",
                value: {{$covid19_vaccine->vaccinated}}


            },
                {
                    label: "Not Vaccinated",
                    value: {{$covid19_vaccine->not_vaccinated}}

                },
                {
                    label: "Pending",
                    value: {{$covid19_vaccine->pending}}

                }],
            resize: true,
            colors: ['#29a329', '#DC143C', '#F1C40F']


        }).on('click', function (i, row) {
            // Do your actions
            // Example:
            //displayData(i, row);
            if (row.label == "Vaccinated") {
                window.location = '{{route('hr-campus-vaccine-status')}}?type=Y&project='+$id
            } else if (row.label == "Not Vaccinated") {
                window.location = '{{route('hr-campus-vaccine-status')}}?type=N&project='+$id
            } else {
                window.location = '{{route('hr-campus-vaccine-status')}}?type=P&project='+$id

            }
            console.log(row.label);
            //  alert(i, row);
        });


        //RELIGION WISE EMPLOYEES
        Morris.Donut({
            element: 'morris-donut-chart4',
            data: [{
                label: "Muslims",
                value: {{$religion_wise->islam}},

            }, {
                label: "Christians",
                value: {{$religion_wise->christian}},
            }, {
                label: "Hindus",
                value: {{$religion_wise->hindu}},
            }, {
                label: "Others",
                value:{{$religion_wise->parsi}}
            }],
            resize: true,
            colors: ['#fb9678', '#01c0c8', '#4F5467', '#b5651d']
        }).on('click', function (i, row) {
            // Do your actions
            // Example:
            //displayData(i, row);
            if (row.label == "Muslims") {
                window.location = '{{route('hr-campus-religion-wise')}}?id=<?=base64_encode('Islam'); ?>&project=<?=$id;?>'
            } else if (row.label == "Christians") {
                window.location = '{{route('hr-campus-religion-wise')}}?id=<?=base64_encode('Christian');?>&project=<?=$id;?>'
            }else if(row.label == "Hindus"){
                window.location = '{{route('hr-campus-religion-wise')}}?id=<?=base64_encode('Hindu');?>&project=<?=$id;?>'
            }else {
                window.location = '{{route('hr-campus-religion-wise')}}?id=<?=base64_encode('Parsi');?>&project=<?=$id;?>'
            }
            console.log(row.label);
            //  alert(i, row);
        });





        //QUALIFICATION WISE EMPLOYEES
        Morris.Donut({
            element: 'morris-donut-chart5',
            data: [{
                label: "Muslims",
                value:66,

            }, {
                label: "Christians",
                value: 55,
            }, {
                label: "Hindus",
                value: 44
            }, {
                label: "Others",
                value: 33
            }],
            resize: true,
            colors: ['#fb9678', '#01c0c8', '#4F5467', '#b5651d']
        }).on('click', function (i, row) {
            // Do your actions
            // Example:
            //displayData(i, row);
            if (row.label == "Muslims") {
                window.location = '33?id=0000'
            } else if (row.label == "Christians") {
                window.location = '33?id=0003'
            }else if(row.label == "Hindus"){
                window.location = '333?id=0001'
            }else {
                window.location = '33?id=0002'
            }
            console.log(row.label);
            //  alert(i, row);
        });

    </script>

@endsection
