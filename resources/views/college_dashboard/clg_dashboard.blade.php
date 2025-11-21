@extends('layout.main')
@section('title','HR Dashboard')

@section('main')



    <div class="row mt-2">

        <div class="col-lg-6 col-md-12">
            <div class="row">
                <!-- Column -->
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Class Wise Employees</h5>



                            <div id="morris-donut-chart" class="ecomm-donute"></div>
                            <ul class="list-inline m-t-30 text-center mb-1 d-flex">
                                <li class="list-inline-item p-r-20">
                                    <h5 class="text-muted"><i class="fa fa-circle" style="color: #fb9678;"></i> First Year
                                    </h5>
                                    <h4 class="m-b-0">{{$dashboard_gender_count[0]->firstyear}}</h4>
{{--                                    <h4>{{ $students_1 }}</h4>--}}
                                </li>
                                <li class="list-inline-item p-r-20">
                                    <h5 class="text-muted"><i class="fa fa-circle" style="color: #01c0c8;"></i> Second Year
                                    </h5>
                                    <h4 class="m-b-0">{{$dashboard_gender_count[0]->secondyear}}</h4>
{{--                                    <h4>{{ $students_1 }}</h4>--}}
                                </li>
                                <li class="list-inline-item">
                                    <h5 class="text-muted"><i class="fa fa-circle" style="color: #4F5467;"></i> Total
                                        Students</h5>
                                    <h4 class="m-b-0">{{$dashboard_gender_count[0]->total}}</h4>
{{--                                    <h4>{{ $students_1 }}</h4>--}}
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
                            <h5 class="card-title">Total Programs</h5>
                            <div id="morris-donut-chart4" class="ecomm-donute"></div>
                            <ul class="list-inline m-t-30 text-center mb-1 d-flex">

                                <li class="list-inline-item">
                                    <h5 class="text-muted"><i class="fa fa-circle" style="color: #4F5467;"></i> Total
                                        Programs</h5>
                                    <h4 class="m-b-0">{{$programs}}</h4>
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
                            <h5 class="card-title">Program Wise Students</h5>
                            <div id="morris-donut-chart3" class="ecomm-donute"></div>
                            <ul class="list-inline m-t-30 text-center mb-1 d-flex">
                                <li class="list-inline-item p-r-20">
                                    <h5 class="text-muted"><i class="fa fa-circle" style="color: #29a329;"></i>Pre-Engineering
                                    </h5>
                                    <h4 class="m-b-0">{{$dashboard_program_count[0]->preengineering }}</h4>
                                </li>
                                <li class="list-inline-item p-r-20">
                                    <h5 class="text-muted"><i class="fa fa-circle" style="color: #DC143C;"></i>Pre-Medical
                                        </h5>
                                    <h4 class="m-b-0">{{$dashboard_program_count[0]->premedical }}</h4>
                                </li>
                                <li class="list-inline-item">
                                    <h5 class="text-muted"><i class="fa fa-circle" style="color: #F1C40F;"></i>Computer
                                    </h5>
                                    <h4 class="m-b-0">{{$dashboard_program_count[0]->computer}}</h4>
                                </li>
                                <li class="list-inline-item">
                                    <h5 class="text-muted"><i class="fa fa-circle" style="color: saddlebrown;"></i>Commerce
                                    </h5>
                                    <h4 class="m-b-0">{{$dashboard_program_count[0]->commerce }}</h4>
                                </li>
                                <li class="list-inline-item">
                                    <h5 class="text-muted"><i class="fa fa-circle" style="color: #4F5467;"></i> Total Students</h5>
                                    <h4 class="m-b-0">{{$dashboard_program_count[0]->total}}</h4>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <!-- Column -->
                <!-- Column -->
            </div>
        </div>
{{--    </div>--}}
{{--        <div class="col-lg-6 col-md-12">--}}
{{--            <div class="row">--}}
{{--                <!-- Column -->--}}
{{--                <div class="col-md-12">--}}
{{--                    <div class="card">--}}
{{--                        <div class="card-body">--}}
{{--                            <h5 class="card-title">COVID19 Vaccine Status</h5>--}}
{{--                            <div id="morris-donut-chart3" class="ecomm-donute"></div>--}}
{{--                            <ul class="list-inline m-t-30 text-center mb-1 d-flex">--}}
{{--                                <li class="list-inline-item p-r-20">--}}
{{--                                    <h5 class="text-muted"><i class="fa fa-circle" style="color: #29a329;"></i>Vaccinated--}}
{{--                                    </h5>--}}
{{--                                    <h4 class="m-b-0">{{$covid19_vaccine->vaccinated}}</h4>--}}
{{--                                </li>--}}
{{--                                <li class="list-inline-item p-r-20">--}}
{{--                                    <h5 class="text-muted"><i class="fa fa-circle" style="color: #DC143C;"></i>Not--}}
{{--                                        Vaccinated</h5>--}}
{{--                                    <h4 class="m-b-0">{{$covid19_vaccine->not_vaccinated}}</h4>--}}
{{--                                </li>--}}
{{--                                <li class="list-inline-item">--}}
{{--                                    <h5 class="text-muted"><i class="fa fa-circle" style="color: #F1C40F;"></i>Pending--}}
{{--                                    </h5>--}}
{{--                                    <h4 class="m-b-0">{{$covid19_vaccine->pending}}</h4>--}}
{{--                                </li>--}}
{{--                                <li class="list-inline-item">--}}
{{--                                    <h5 class="text-muted"><i class="fa fa-circle" style="color: saddlebrown;"></i>Total--}}
{{--                                    </h5>--}}
{{--                                    <h4 class="m-b-0">{{$covid19_vaccine->total}}</h4>--}}
{{--                                </li>--}}
{{--                            </ul>--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--                <!-- Column -->--}}
{{--                <!-- Column -->--}}
{{--            </div>--}}
{{--        </div>--}}
{{--    </div>--}}
    <div class="col-md-12">


{{--        <div class="row">--}}
{{--            <div class="col-lg-6 col-md-12">--}}
{{--                <div class="row">--}}
{{--                    <!-- Column -->--}}
{{--                    <div class="col-md-12">--}}
{{--                        <div class="card">--}}
{{--                            <div class="card-body">--}}
{{--                                <h5 class="card-title">Total Programs</h5>--}}
{{--                                <div id="morris-donut-chart4" class="ecomm-donute"></div>--}}
{{--                                <ul class="list-inline m-t-30 text-center mb-1 d-flex">--}}

{{--                                    <li class="list-inline-item">--}}
{{--                                        <h5 class="text-muted"><i class="fa fa-circle" style="color: #4F5467;"></i> Total--}}
{{--                                            Programs</h5>--}}
{{--                                        <h4 class="m-b-0">{{$programs}}</h4>--}}
{{--                                    </li>--}}
{{--                                </ul>--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                    <!-- Column -->--}}
{{--                    <!-- Column -->--}}
{{--                </div>--}}
{{--            </div>--}}







{{--            --}}{{--            <div class="col-lg-6 col-md-12">--}}
{{--            --}}{{--                <div class="row">--}}
{{--            --}}{{--                    <!-- Column -->--}}
{{--            --}}{{--                    <div class="col-md-12">--}}
{{--            --}}{{--                        <div class="card">--}}
{{--            --}}{{--                            <div class="card-body">--}}
{{--            --}}{{--                                <h5 class="card-title">Qualification Wise Employees(UNDER CONSTRUCTION)</h5>--}}
{{--            --}}{{--                                <div id="morris-donut-chart5" class="ecomm-donute"></div>--}}
{{--            --}}{{--                                <ul class="list-inline m-t-30 text-center mb-1">--}}
{{--            --}}{{--                                    <li class="list-inline-item p-r-20">--}}
{{--            --}}{{--                                        <h5 class="text-muted"><i class="fa fa-circle" style="color: #fb9678;"></i>Middle--}}
{{--            --}}{{--                                        </h5>--}}
{{--            --}}{{--                                        <h4 class="m-b-0">{{$qualification_wise->middle}}</h4>--}}
{{--            --}}{{--                                    </li>--}}
{{--            --}}{{--                                    <li class="list-inline-item p-r-20">--}}
{{--            --}}{{--                                        <h5 class="text-muted"><i class="fa fa-circle" style="color: #01c0c8;"></i>matric--}}
{{--            --}}{{--                                        </h5>--}}
{{--            --}}{{--                                        <h4 class="m-b-0">{{$qualification_wise->matric}}</h4>--}}
{{--            --}}{{--                                    </li>--}}
{{--            --}}{{--                                    <li class="list-inline-item">--}}
{{--            --}}{{--                                        <h5 class="text-muted"><i class="fa fa-circle" style="color: #4F5467;"></i>inter--}}
{{--            --}}{{--                                        </h5>--}}
{{--            --}}{{--                                        <h4 class="m-b-0">{{$qualification_wise->inter}}</h4>--}}
{{--            --}}{{--                                    </li>--}}
{{--            --}}{{--                                    </li>--}}
{{--            --}}{{--                                    <li class="list-inline-item">--}}
{{--            --}}{{--                                        <h5 class="text-muted"><i class="fa fa-circle" style="color: #b5651d;"></i>O levels--}}
{{--            --}}{{--                                        </h5>--}}
{{--            --}}{{--                                        <h4 class="m-b-0">{{$qualification_wise->olevels}}</h4>--}}
{{--            --}}{{--                                    </li>--}}
{{--            --}}{{--                                    <li class="list-inline-item">--}}
{{--            --}}{{--                                        <h5 class="text-muted"><i class="fa fa-circle" style="color: greenyellow;"></i>A levels--}}
{{--            --}}{{--                                        </h5>--}}
{{--            --}}{{--                                        <h4 class="m-b-0">{{$qualification_wise->alevels}}</h4>--}}
{{--            --}}{{--                                    </li>--}}
{{--            --}}{{--                                    <li class="list-inline-item">--}}
{{--            --}}{{--                                        <h5 class="text-muted"><i class="fa fa-circle" style="color: greenyellow;"></i>BA--}}
{{--            --}}{{--                                        </h5>--}}
{{--            --}}{{--                                        <h4 class="m-b-0">{{$qualification_wise->ba}}</h4>--}}
{{--            --}}{{--                                    </li>--}}
{{--            --}}{{--                                    <li class="list-inline-item">--}}
{{--            --}}{{--                                        <h5 class="text-muted"><i class="fa fa-circle" style="color: greenyellow;"></i>B.Com--}}
{{--            --}}{{--                                        </h5>--}}
{{--            --}}{{--                                        <h4 class="m-b-0">{{$qualification_wise->bcom}}</h4>--}}
{{--            --}}{{--                                    </li>--}}
{{--            --}}{{--                                    <li class="list-inline-item">--}}
{{--            --}}{{--                                        <h5 class="text-muted"><i class="fa fa-circle" style="color: greenyellow;"></i>BSC--}}
{{--            --}}{{--                                        </h5>--}}
{{--            --}}{{--                                        <h4 class="m-b-0">{{$qualification_wise->bsc}}</h4>--}}
{{--            --}}{{--                                    </li>--}}
{{--            --}}{{--                                    <li class="list-inline-item">--}}
{{--            --}}{{--                                        <h5 class="text-muted"><i class="fa fa-circle" style="color: greenyellow;"></i>BBA--}}
{{--            --}}{{--                                        </h5>--}}
{{--            --}}{{--                                        <h4 class="m-b-0">{{$qualification_wise->bba}}</h4>--}}
{{--            --}}{{--                                    </li>--}}
{{--            --}}{{--                                    <li class="list-inline-item">--}}
{{--            --}}{{--                                        <h5 class="text-muted"><i class="fa fa-circle" style="color: greenyellow;"></i>BS--}}
{{--            --}}{{--                                        </h5>--}}
{{--            --}}{{--                                        <h4 class="m-b-0">{{$qualification_wise->bs}}</h4>--}}
{{--            --}}{{--                                    </li>--}}
{{--            --}}{{--                                    <li class="list-inline-item">--}}
{{--            --}}{{--                                        <h5 class="text-muted"><i class="fa fa-circle" style="color: greenyellow;"></i>BE--}}
{{--            --}}{{--                                        </h5>--}}
{{--            --}}{{--                                        <h4 class="m-b-0">{{$qualification_wise->be}}</h4>--}}
{{--            --}}{{--                                    </li>--}}
{{--            --}}{{--                                    <li class="list-inline-item">--}}
{{--            --}}{{--                                        <h5 class="text-muted"><i class="fa fa-circle" style="color: greenyellow;"></i>BSCN--}}
{{--            --}}{{--                                        </h5>--}}
{{--            --}}{{--                                        <h4 class="m-b-0">{{$qualification_wise->bscn}}</h4>--}}
{{--            --}}{{--                                    </li>--}}
{{--            --}}{{--                                    <li class="list-inline-item">--}}
{{--            --}}{{--                                        <h5 class="text-muted"><i class="fa fa-circle" style="color: greenyellow;"></i>MA--}}
{{--            --}}{{--                                        </h5>--}}
{{--            --}}{{--                                        <h4 class="m-b-0">{{$qualification_wise->ma}}</h4>--}}
{{--            --}}{{--                                    </li>--}}
{{--            --}}{{--                                    <li class="list-inline-item">--}}
{{--            --}}{{--                                        <h5 class="text-muted"><i class="fa fa-circle" style="color: greenyellow;"></i>M Com--}}
{{--            --}}{{--                                        </h5>--}}
{{--            --}}{{--                                        <h4 class="m-b-0">{{$qualification_wise->mcom}}</h4>--}}
{{--            --}}{{--                                    </li>--}}
{{--            --}}{{--                                    <li class="list-inline-item">--}}
{{--            --}}{{--                                        <h5 class="text-muted"><i class="fa fa-circle" style="color: greenyellow;"></i>MSC--}}
{{--            --}}{{--                                        </h5>--}}
{{--            --}}{{--                                        <h4 class="m-b-0">{{$qualification_wise->msc}}</h4>--}}
{{--            --}}{{--                                    </li>--}}
{{--            --}}{{--                                    <li class="list-inline-item">--}}
{{--            --}}{{--                                        <h5 class="text-muted"><i class="fa fa-circle" style="color: greenyellow;"></i>MBA--}}
{{--            --}}{{--                                        </h5>--}}
{{--            --}}{{--                                        <h4 class="m-b-0">{{$qualification_wise->mba}}</h4>--}}
{{--            --}}{{--                                    </li>--}}
{{--            --}}{{--                                    <li class="list-inline-item">--}}
{{--            --}}{{--                                        <h5 class="text-muted"><i class="fa fa-circle" style="color: greenyellow;"></i>MBBS--}}
{{--            --}}{{--                                        </h5>--}}
{{--            --}}{{--                                        <h4 class="m-b-0">{{$qualification_wise->mbbs}}</h4>--}}
{{--            --}}{{--                                    </li>--}}
{{--            --}}{{--                                    <li class="list-inline-item">--}}
{{--            --}}{{--                                        <h5 class="text-muted"><i class="fa fa-circle" style="color: greenyellow;"></i>MCPS--}}
{{--            --}}{{--                                        </h5>--}}
{{--            --}}{{--                                        <h4 class="m-b-0">{{$qualification_wise->mcps}}</h4>--}}
{{--            --}}{{--                                    </li>--}}
{{--            --}}{{--                                    <li class="list-inline-item">--}}
{{--            --}}{{--                                        <h5 class="text-muted"><i class="fa fa-circle" style="color: greenyellow;"></i>FCPS I--}}
{{--            --}}{{--                                        </h5>--}}
{{--            --}}{{--                                        <h4 class="m-b-0">{{$qualification_wise->fcpsi}}</h4>--}}
{{--            --}}{{--                                    </li>--}}
{{--            --}}{{--                                    <li class="list-inline-item">--}}
{{--            --}}{{--                                        <h5 class="text-muted"><i class="fa fa-circle" style="color: greenyellow;"></i>FCPS--}}
{{--            --}}{{--                                        </h5>--}}
{{--            --}}{{--                                        <h4 class="m-b-0">{{$qualification_wise->fcps}}</h4>--}}
{{--            --}}{{--                                    </li>--}}
{{--            --}}{{--                                    <li class="list-inline-item">--}}
{{--            --}}{{--                                        <h5 class="text-muted"><i class="fa fa-circle" style="color: greenyellow;"></i>MRCP--}}
{{--            --}}{{--                                        </h5>--}}
{{--            --}}{{--                                        <h4 class="m-b-0">{{$qualification_wise->mrcp}}</h4>--}}
{{--            --}}{{--                                    </li>--}}
{{--            --}}{{--                                </ul>--}}
{{--            --}}{{--                            </div>--}}
{{--            --}}{{--                        </div>--}}
{{--            --}}{{--                    </div>--}}
{{--            --}}{{--                    <!-- Column -->--}}
{{--            --}}{{--                    <!-- Column -->--}}
{{--            --}}{{--                </div>--}}
{{--            --}}{{--            </div>--}}
{{--        </div>--}}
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

@section('script')


{{--    ************************************************************--}}


{{--    *******************************************************--}}












    <script>
        $(function () {

            // Morris donut chart
            //Gender Wise EMPLOYEES
            Morris.Donut({
                element: 'morris-donut-chart',
                data: [{
                    label: "firstyear",
                    value: {{$dashboard_gender_count[0]->firstyear}},
                }, {
                    label: "secondyear",
                    value: {{$dashboard_gender_count[0]->secondyear}}
                }],
                resize: true,
                colors: ['#fb9678', '#01c0c8', '#4F5467']
            }).on('click', function (i, row) {
                if (row.label == "firstyear") {
                    window.location = 'firstyear'
                } else if (row.label == "secondyear") {
                    window.location = 'secondyear'
                }
                console.log(row.label);
            });

        });
        //RELIGION WISE EMPLOYEES
        Morris.Donut({
            element: 'morris-donut-chart4',
            data: [{
                label: " Programs",
                value: {{$programs}},
            }
            {{--, {--}}
            {{--    label: "secondyear",--}}
            {{--    value: {{$dashboard_gender_count[0]->secondyear}}--}}
            {{--}--}}
            ],
            resize: true,
            colors: ['#fb9678', '#01c0c8', '#4F5467', '#b5651d']
        }).on('click', function (i, row) {
            // Do your actions
            // Example:
            //displayData(i, row);
            if (row.label == " Programs") {
                window.location = 'firstyear'
            }
            // else if (row.label == "secondyear") {
            //     window.location = 'secondyear'
            // }
            console.log(row.label);
            //  alert(i, row);
        });
        //COVID19 Vaccine ststus
        Morris.Donut({
            element: 'morris-donut-chart3',
            data: [{
                label: "preengineering",
                value: {{$dashboard_program_count[0]->preengineering }}


            },
                {
                    label: "premedical",
                    value: {{$dashboard_program_count[0]->premedical }}

                },
                {
                    label: "computer",
                    value: {{$dashboard_program_count[0]->computer }}

                },
                {
                    label: "commerce",
                    value: {{$dashboard_program_count[0]->commerce }}

                }],
            resize: true,
            colors: ['#29a329', '#DC143C', '#F1C40F','saddlebrown']


        }).on('click', function (i, row) {
            // Do your actions
            // Example:
            //displayData(i, row);
            if (row.label == "preengineering") {
                window.location = 'preengineering'
            } else if (row.label == "premedical") {
                window.location = 'premedical'
            }
            else if (row.label == "computer") {
                window.location = 'computer'
            }else {
                window.location = 'commerce'

            }
            console.log(row.label);
            //  alert(i, row);
        });

        //AGE WISE EMPLOYEES
        {{--Morris.Donut({--}}
        {{--    element: 'morris-donut-chart1',--}}
        {{--    data: [{--}}
        {{--        label: "Age 18-30",--}}
        {{--        value: 22,--}}

        {{--    }, {--}}
        {{--        label: "Age 31-40",--}}
        {{--        value: 22,--}}
        {{--    }, {--}}
        {{--        label: "Age 41-50",--}}
        {{--        value: 333--}}
        {{--    }, {--}}
        {{--        label: "Age 51-60",--}}
        {{--        value: 43--}}
        {{--    },--}}
        {{--        {--}}
        {{--            label: "Age 61-Above",--}}
        {{--            value: 34,--}}
        {{--        }],--}}
        {{--    resize: true,--}}
        {{--    colors: ['#fb9678', '#01c0c8', '#4F5467', '#b5651d','#DC143C']--}}
        {{--}).on('click', function (i, row) {--}}
        {{--    // Do your actions--}}
        {{--    // Example:--}}
        {{--    //displayData(i, row);--}}
        {{--    if (row.label == "Age 18-30") {--}}
        {{--        window.location = '?from=18&to=30'--}}
        {{--    } else if (row.label == "Age 31-40") {--}}
        {{--        window.location = '?from=31&to=40'--}}
        {{--    } else if(row.label == "Age 41-50"){--}}
        {{--        window.location = '?from=41&to=50'--}}
        {{--    }--}}
        {{--    else if(row.label == "Age 51-60"){--}}
        {{--        window.location = '?from=51&to=60'--}}

        {{--    }--}}
        {{--    else if(row.label == "Age 61-Above") {--}}
        {{--        window.location = '?from=61&to=70'--}}
        {{--    }--}}
        {{--    console.log(row.label);--}}
        {{--    //  alert(i, row);--}}
        {{--});--}}

        {{--//Category WISE EMPLOYEES--}}
        {{--Morris.Donut({--}}
        {{--    element: 'morris-donut-chart2',--}}
        {{--    data: [{--}}
        {{--        label: "Confirm",--}}
        {{--        value:  {{$students_1}},--}}

        {{--    },--}}
        {{--        {--}}
        {{--            label: "Contract",--}}
        {{--            value:  {{$students_1}},--}}

        {{--        },--}}
        {{--        {--}}
        {{--            label: "Probation",--}}
        {{--            value:  {{$students_1}},--}}
        {{--        },--}}
        {{--        {--}}
        {{--            label: "Adhoc",--}}
        {{--            value:  {{$students_1}},--}}
        {{--        },--}}
        {{--        {--}}
        {{--            label: "Adjunct",--}}
        {{--            value:  {{$students_1}},--}}
        {{--        },--}}

        {{--    ],--}}
        {{--    resize: true,--}}
        {{--    colors: ['#29a329', '#b5651d','#4F5467','#ff33cc', '#FFC0CB','#fb9678','#F1C40F','#F1C40F','#F1C40F','#F1C40F','#F1C40F']--}}


        {{--}).on('click', function (i, row) {--}}
        {{--    // Do your actions--}}
        {{--    // Example:--}}
        {{--    //displayData(i, row);--}}
        {{--    if (row.label == "Share Basis") {--}}
        {{--        window.location = '?id=0002'--}}
        {{--    } else if (row.label == "Payroll") {--}}
        {{--        window.location = '?id=0009'--}}
        {{--    } else if(row.label == "Internee"){--}}
        {{--        window.location = '?id=0007'--}}

        {{--    }--}}
        {{--    else if(row.label == "Out Source"){--}}
        {{--        window.location = '?id=0006'--}}

        {{--    }--}}
        {{--    else if(row.label == "Retention"){--}}
        {{--        window.location = '?id=0003'--}}

        {{--    }--}}
        {{--    else if(row.label == "Locum"){--}}
        {{--        window.location = '?id=0004'--}}

        {{--    }else{--}}
        {{--        window.location = '?id=0010'--}}
        {{--    }--}}
        {{--    console.log(row.label);--}}
        {{--    //  alert(i, row);--}}
        {{--});--}}


    </script>

@endsection
{{--            @endsection--}}
