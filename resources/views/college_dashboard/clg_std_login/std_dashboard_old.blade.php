@extends('layout.stdmain')
@section('title','College Dashboard')

@section('main')



</div>

<div class="row">
    <div class="col-lg-3 col-md-9 col-sm-6">
        <div class="white-box text-center" data-aos="fade-down"
             data-aos-easing="linear" data-aos-duration="2000"><img
                style=" margin-top: 45px;height: 291px;"
                class="dashboard_img"
                src="{{ @getimagesize (url('/public/profile_images/'.$user_profile->emp_id.'.jpg')) ? (url('/public/profile_images/'.$user_profile->emp_id.'.jpg')) : (asset('/public/profile_images/avatar.png'))}}"
                class="img-responsive">
        </div>
    </div>
    <div class="col-lg-9 col-md-9 col-sm-6 empinfo">

        <h3 class="box-title m-t-40">Personal Information</h3>
        <div class="table-responsive">
            <table class="table" data-aos="zoom-out-up" data-aos-easing="ease-out-cubic"
                   data-aos-duration="2000">
                <tbody>
                <tr>
                    <td width="390">Student Name :</td>
                    <td> {{$std->name}} </td>
                </tr>
                <tr>
                    <td>Gr-Code :</td>
                    <td> {{$std->gr_no}} </td>
                </tr>
                <tr>
                    <td>Enrollment Date :</td>
                    <!-- <td>  date'd M Y',strtotime$user_profile->initial_joining_date </td> -->
                    <td> {{ date('d M Y',strtotime($std->created_at))}} </td>
                </tr>
                <tr>
                    <td>Program :</td>
                    <td> {{$clg_program->name}} </td>
                </tr>
                <tr>
                    <td>Class :</td>
                    <td> {{$clg_class->class}} </td>
                </tr>
                <tr>
                    <td>Date Of Birth :</td>
                    <!-- <td>  -->
                    <!-- $user_profile->nic | -->
                    <!-- <div class=" label label-table label-danger">Expire Date :</div> -->
                    <td> {{ date('d M Y',strtotime($std->dob))}} </td>
                    <!-- </td> -->
                </tr>

                {{--                    <tr>--}}
                    {{--                        <td>Address :</td>--}}
                    {{--                        <!-- <td>  $user_profile->current_address </td> -->--}}
                    {{--                    </tr>--}}
                {{--                    <tr>--}}

                    {{--                        <td>COVID19 Vaccination:</td>--}}
                    {{--                        <td>--}}
                        {{--                            <div class=" label label-table label-danger">Not Vaccinated</div>--}}
                        {{--                        </td>--}}
                    {{--                        <td>COVID19 Vaccination:</td>--}}
                    {{--                        <td>--}}
                        {{--                            <div class=" label label-table label-warning">Pending</div>--}}
                        {{--                        </td>--}}
                    {{--                        <td>COVID19 Vaccination :</td>--}}
                    {{--                        <td>--}}
                        {{--                            <div class=" label label-table label-success">Vaccinated</div>--}}
                        {{--                        </td>--}}
                    {{--                    </tr>--}}

                </tbody>
            </table>
        </div>

    </div>
</div>

{{--    ****************************Attendance*************************************************--}}

<div class="row">
    <div class="col-lg-12">
        <div class="card border-primary">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card border-primary">


                            <div class="card-body">
                                <h4 class="card-title"></h4>
                                <h6 class="card-subtitle"></h6>
                                <div class="table-responsive m-t-40">
                                    <h1 style="text-align: center">ATTENDANCE STATUS</h1>
                                    <form action="{{url('save_std_attendance')}}" method="POST">
                                        @csrf
                                        <table id="example23"
                                               class="display nowrap table table-hover table-striped table-bordered"
                                               cellspacing="0" width="100%">
                                            <thead>

                                            <tr>
                                                <th>Gr-no </th>
                                                <th> Name</th>
                                                <th>Date  </th>
                                                <th> Status</th>
                                            </tr>
                                            </thead>

                                            <tbody>

                                            @foreach($clg_attendance as $key => $clg_attendances)

                                            <tr>
                                                <td>{{ $std->gr_no }}</td>
                                                <td>{{ $std->name }}</td>
                                                <td>{{ $clg_attendances->attendance_date }}</td>
                                                <td>{{ $clg_attendances->attendance }}</td>
                                            </tr>
                                            @endforeach

                                            </tbody>



                                            {{--                                                                                            </tbody>--}}


                                        </table>
                                        {{--                                        <input type="submit" class="form-group btn btn-primary" value="Save Attendance">--}}
                                    </form>
                                </div>
                            </div>



                        </div>


                    </div>

                </div>
            </div>
        </div>
    </div>
</div>


</div>


</div>




{{--    ****************************FEE STATUS*************************************************--}}

<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">


                            <div class="card-body">
                                <h4 class="card-title"></h4>
                                <h6 class="card-subtitle"></h6>
                                <div class="table-responsive m-t-40">
                                    <h1 style="text-align: center">FEE STATUS</h1>
                                    <form action="{{url('save_std_attendance')}}" method="POST">
                                        @csrf
                                        <table id="example25"
                                               class="display nowrap table table-hover table-striped table-bordered"
                                               cellspacing="0" width="100%">
                                            <thead>

                                            <tr>
                                                <th>Gr-no </th>
                                                {{--                                                    <th> Name</th>--}}
                                                <th>Month  </th>
                                                <th>Amount  </th>
                                                <th> Status</th>
                                            </tr>
                                            </thead>

                                            @foreach($clg_std_fees as $key => $clg_std_fee)
                                            <tbody>

                                            <tr>
                                                <td>{{ $clg_std_fee->id }}</td>
                                                {{--                                                        <td>{{ $clg_std_fee->std_id }}</td>--}}
                                                <td>{{ $clg_std_fee->month }}</td>
                                                <td>{{ $clg_std_fee->amount }}</td>
                                                {{--                                                        <td>{{ $clg_std_fee->name }}</td>--}}

                                                <td><a href="{{url('clg_std_fee_pdf')}}/{{$clg_std_fee->id}}" class="btn btn-primary">Print</a></td>
                                                {{--                                                        <a href="{{url('clg_fee_detail_edit')}}/{{$clg_std_fee->id}}">Edit</a></td>--}}
                                            </tr>


                                            </tbody>
                                            @endforeach



                                            </tbody>


                                        </table>
                                        {{--                                        <input type="submit" class="form-group btn btn-primary" value="Save Attendance">--}}
                                    </form>
                                </div>
                            </div>

                        </div>


                    </div>

                </div>
            </div>
        </div>
    </div>
</div>


{{--    ********************************************************************************--}}

{{--    <div class="row mt-2">--}}

    {{--        <div class="col-lg-6 col-md-12">--}}
        {{--            <div class="row">--}}
            {{--                <!-- Column -->--}}
            {{--                <div class="col-md-12">--}}
                {{--                    <div class="card">--}}
                    {{--                        <div class="card-body">--}}
                        {{--                            <h5 class="card-title">Class Wise Employees</h5>--}}



                        {{--                            <div id="morris-donut-chart" class="ecomm-donute"></div>--}}
                        {{--                            <ul class="list-inline m-t-30 text-center mb-1 d-flex">--}}
                            {{--                                <li class="list-inline-item p-r-20">--}}
                                {{--                                    <h5 class="text-muted"><i class="fa fa-circle" style="color: #fb9678;"></i> First Year--}}
                                    {{--                                    </h5>--}}
                                {{--                                    --}}{{--                                        <h4 class="m-b-0">{{$dashboard_gender_count[0]->firstyear}}</h4>--}}
                                {{--                                    --}}{{--                                    <h4>{{ $students_1 }}</h4>--}}
                                {{--                                </li>--}}
                            {{--                                <li class="list-inline-item p-r-20">--}}
                                {{--                                    <h5 class="text-muted"><i class="fa fa-circle" style="color: #01c0c8;"></i> Second Year--}}
                                    {{--                                    </h5>--}}
                                {{--                                    --}}{{--                                        <h4 class="m-b-0">{{$dashboard_gender_count[0]->secondyear}}</h4>--}}
                                {{--                                    --}}{{--                                    <h4>{{ $students_1 }}</h4>--}}
                                {{--                                </li>--}}
                            {{--                                <li class="list-inline-item">--}}
                                {{--                                    <h5 class="text-muted"><i class="fa fa-circle" style="color: #4F5467;"></i> Total--}}
                                    {{--                                        Employees</h5>--}}
                                {{--                                    --}}{{--                                        <h4 class="m-b-0">{{$dashboard_gender_count[0]->total}}</h4>--}}
                                {{--                                    --}}{{--                                    <h4>{{ $students_1 }}</h4>--}}
                                {{--                                </li>--}}
                            {{--                            </ul>--}}
                        {{--                        </div>--}}
                    {{--                    </div>--}}
                {{--                </div>--}}
            {{--                <!-- Column -->--}}
            {{--                <!-- Column -->--}}
            {{--            </div>--}}
        {{--        </div>--}}
    {{--        <div class="col-lg-6 col-md-12">--}}
        {{--            <div class="row">--}}
            {{--                <!-- Column -->--}}
            {{--                <div class="col-md-12">--}}
                {{--                    <div class="card">--}}
                    {{--                        <div class="card-body">--}}
                        {{--                            <h5 class="card-title">Total Programs</h5>--}}
                        {{--                            <div id="morris-donut-chart4" class="ecomm-donute"></div>--}}
                        {{--                            <ul class="list-inline m-t-30 text-center mb-1 d-flex">--}}

                            {{--                                <li class="list-inline-item">--}}
                                {{--                                    <h5 class="text-muted"><i class="fa fa-circle" style="color: #4F5467;"></i> Total--}}
                                    {{--                                        Programs</h5>--}}
                                {{--                                    --}}{{--                                        <h4 class="m-b-0">{{$programs}}</h4>--}}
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
{{--    <div class="row">--}}

    {{--        <div class="col-lg-6 col-md-12">--}}
        {{--            <div class="row">--}}
            {{--                <!-- Column -->--}}
            {{--                <div class="col-md-12">--}}
                {{--                    <div class="card">--}}
                    {{--                        <div class="card-body">--}}
                        {{--                            <h5 class="card-title">Program Wise Students</h5>--}}
                        {{--                            <div id="morris-donut-chart3" class="ecomm-donute"></div>--}}
                        {{--                            <ul class="list-inline m-t-30 text-center mb-1 d-flex">--}}
                            {{--                                <li class="list-inline-item p-r-20">--}}
                                {{--                                    <h5 class="text-muted"><i class="fa fa-circle" style="color: #29a329;"></i>Pre-Engineering--}}
                                    {{--                                    </h5>--}}
                                {{--                                    --}}{{--                                        <h4 class="m-b-0">{{$dashboard_program_count[0]->preengineering }}</h4>--}}
                                {{--                                </li>--}}
                            {{--                                <li class="list-inline-item p-r-20">--}}
                                {{--                                    <h5 class="text-muted"><i class="fa fa-circle" style="color: #DC143C;"></i>Pre-Medical--}}
                                    {{--                                    </h5>--}}
                                {{--                                    --}}{{--                                        <h4 class="m-b-0">{{$dashboard_program_count[0]->premedical }}</h4>--}}
                                {{--                                </li>--}}
                            {{--                                <li class="list-inline-item">--}}
                                {{--                                    <h5 class="text-muted"><i class="fa fa-circle" style="color: #F1C40F;"></i>Computer--}}
                                    {{--                                    </h5>--}}
                                {{--                                    --}}{{--                                        <h4 class="m-b-0">{{$dashboard_program_count[0]->computer}}</h4>--}}
                                {{--                                </li>--}}
                            {{--                                <li class="list-inline-item">--}}
                                {{--                                    <h5 class="text-muted"><i class="fa fa-circle" style="color: saddlebrown;"></i>Commerce--}}
                                    {{--                                    </h5>--}}
                                {{--                                    --}}{{--                                        <h4 class="m-b-0">{{$dashboard_program_count[0]->commerce }}</h4>--}}
                                {{--                                </li>--}}
                            {{--                                <li class="list-inline-item">--}}
                                {{--                                    <h5 class="text-muted"><i class="fa fa-circle" style="color: #4F5467;"></i> Total Students</h5>--}}
                                {{--                                    --}}{{--                                        <h4 class="m-b-0">{{$dashboard_program_count[0]->total}}</h4>--}}
                                {{--                                </li>--}}
                            {{--                            </ul>--}}
                        {{--                        </div>--}}
                    {{--                    </div>--}}
                {{--                </div>--}}
            {{--                <!-- Column -->--}}
            {{--                <!-- Column -->--}}
            {{--            </div>--}}
        {{--        </div>--}}


    <div class="col-md-12">

    </div>


    @section('script')


    {{--    ************************************************************--}}

    <!-- start - This is for export functionality only -->
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.flash.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.print.min.js"></script>
    <!-- end - This is for export functionality only -->
    {{--    *******************************************************--}}




    <script>
        $(document).ready(function () {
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
        $(document).ready(function () {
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






    {{--                <script>--}}
        {{--                    $(function () {--}}

            {{--                        // Morris donut chart--}}
                {{--                        //Gender Wise EMPLOYEES--}}
                {{--                        Morris.Donut({--}}
                {{--                            element: 'morris-donut-chart',--}}
                {{--                            data: [{--}}
                    {{--                                label: "firstyear",--}}
                    {{--                                value: {{$dashboard_gender_count[0]->firstyear}},--}}
                    {{--                            }, {--}}
                    {{--                                label: "secondyear",--}}
                    {{--                                value: {{$dashboard_gender_count[0]->secondyear}}--}}
                    {{--                            }],--}}
                {{--                            resize: true,--}}
                {{--                            colors: ['#fb9678', '#01c0c8', '#4F5467']--}}
                {{--                        }).on('click', function (i, row) {--}}
                {{--                            if (row.label == "firstyear") {--}}
                    {{--                                window.location = 'firstyear'--}}
                    {{--                            } else if (row.label == "secondyear") {--}}
                    {{--                                window.location = 'secondyear'--}}
                    {{--                            }--}}
                {{--                            console.log(row.label);--}}
                {{--                        });--}}

                {{--                    });--}}
                {{--                    //RELIGION WISE EMPLOYEES--}}
                    {{--                    Morris.Donut({--}}
                    {{--                        element: 'morris-donut-chart4',--}}
                    {{--                        data: [{--}}
                        {{--                            label: " Programs",--}}
                        {{--                            value: {{$programs}},--}}
                        {{--                        }--}}
                    {{--                            --}}{{--, {--}}
                        {{--                            --}}{{--    label: "secondyear",--}}
                        {{--                            --}}{{--    value: {{$dashboard_gender_count[0]->secondyear}}--}}
                        {{--                            --}}{{--}--}}
                    {{--                        ],--}}
                    {{--                        resize: true,--}}
                    {{--                        colors: ['#fb9678', '#01c0c8', '#4F5467', '#b5651d']--}}
                    {{--                    }).on('click', function (i, row) {--}}
                    {{--                        // Do your actions--}}
                        {{--                        // Example:--}}
                        {{--                        //displayData(i, row);--}}
                        {{--                        if (row.label == " Programs") {--}}
                        {{--                            window.location = 'firstyear'--}}
                        {{--                        }--}}
                        {{--                        // else if (row.label == "secondyear") {--}}
                            {{--                        //     window.location = 'secondyear'--}}
                            {{--                        // }--}}
                            {{--                        console.log(row.label);--}}
                            {{--                        //  alert(i, row);--}}
                                {{--                    });--}}
                                {{--                    //COVID19 Vaccine ststus--}}
                                    {{--                    Morris.Donut({--}}
                                    {{--                        element: 'morris-donut-chart3',--}}
                                    {{--                        data: [{--}}
                                        {{--                            label: "preengineering",--}}
                                        {{--                            value: {{$dashboard_program_count[0]->preengineering }}--}}


                                        {{--                        },--}}
                                    {{--                            {--}}
                                        {{--                                label: "premedical",--}}
                                        {{--                                value: {{$dashboard_program_count[0]->premedical }}--}}

                                        {{--                            },--}}
                                    {{--                            {--}}
                                        {{--                                label: "computer",--}}
                                        {{--                                value: {{$dashboard_program_count[0]->computer }}--}}

                                        {{--                            },--}}
                                    {{--                            {--}}
                                        {{--                                label: "commerce",--}}
                                        {{--                                value: {{$dashboard_program_count[0]->commerce }}--}}

                                        {{--                            }],--}}
                                    {{--                        resize: true,--}}
                                    {{--                        colors: ['#29a329', '#DC143C', '#F1C40F','saddlebrown']--}}


                                    {{--                    }).on('click', function (i, row) {--}}
                                    {{--                        // Do your actions--}}
                                        {{--                        // Example:--}}
                                        {{--                        //displayData(i, row);--}}
                                        {{--                        if (row.label == "preengineering") {--}}
                                        {{--                            window.location = 'preengineering'--}}
                                        {{--                        } else if (row.label == "premedical") {--}}
                                        {{--                            window.location = 'premedical'--}}
                                        {{--                        }--}}
                                        {{--                        else if (row.label == "computer") {--}}
                                            {{--                            window.location = 'computer'--}}
                                            {{--                        }else {--}}
                                            {{--                            window.location = 'commerce'--}}

                                            {{--                        }--}}
                                        {{--                        console.log(row.label);--}}
                                        {{--                        //  alert(i, row);--}}
                                            {{--                    });--}}

                                            {{--                    --}}


                                            {{--                </script>--}}

    @endsection
    @endsection
