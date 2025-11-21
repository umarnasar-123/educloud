@extends('layout.main')

@section('title','Online Admission Programs')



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

    </style>

    <div class="container-fluid" style="background: white;margin-top: -10px;">

        <div class="row page-titles">

            <div class="col-md-5 align-self-center">

                <h4 class="text-themecolor" style="color: darkgreen;" >Online Admission Programs</h4>

            </div>

            <div class="col-md-7 align-self-center text-right">

                <div class="d-flex justify-content-end align-items-center">

                    <ol class="breadcrumb">

                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>

                        <li class="breadcrumb-item active">Online Admission Programs</li>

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

                        <h3>Online Admission Programs</h3>

                        <h6 style="color: #d22b67;">This page is used to assign programs that will be visible to student to apply online.</h6>

                        {{--                        <h6 class="card-title">Select Faculty</h6>--}}

                        <form action="{{url('/acdemia/onlineadmission/settings/online-admissions-program')}}" method="get">

                            @csrf

                            <div class="row">



                                <div class="col-md-2">

                                    <label>Project</label>

                                    <select class="form-control"  name="project" id="sort-item">

                                        <option value=""></option>

                                        @foreach($project as $project_1)

                                            <option value="{{$project_1->project_id}}" @if($project_1->project_id==$project_id) selected @endif>{{$project_1->project}}</option>

                                        @endforeach

                                    </select>

                                </div>

                                <div class="col-md-2">

                                    <label>Faculty</label>

                                    <select class="form-control"  name="faculty" id="sort-item1">

                                        <option value="" selected></option>

                                        @foreach($faculty as $faculty_id_1)

                                            <option value="{{$faculty_id_1->faculty_id}}" @if($faculty_id_1->faculty_id==$faculty_id) selected @endif>{{$faculty_id_1->faculty}}</option>

                                        @endforeach

                                    </select>

                                </div>

                                <div class="col-md-2">

                                    <label>Offer Type</label>

                                    <select class="form-control"  name="offertype" id="sort-item1">

                                        {{--                                        <option value="">-- ALL --</option>--}}

                                        @foreach($offer_type as $offer_type_1)

                                            <option value="{{$offer_type_1->offer_type_display}}" @if($offer_type_1->offer_type_display==$offer_type1) selected @endif>{{$offer_type_1->offer_type_display}}</option>

                                        @endforeach

                                    </select>

                                </div>

                                <div class="col-md-4">

                                    <div class='input-group' style="margin-top: 31px;">

                                        {{--                                        <input type="hidden" name="summerizeReport" value="summerizeReport">--}}

                                        <button type="submit" id="btn_loading" name="submit" class="btn btn-info mb-2 d-lg-block m-l-15">

                                            <i class="fa fa-plus-circle"></i>Search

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

    <div class="row">

        <!-- ***************************************************************** -->

        <div class="col-md-6">



            <div class="card">



                <div class="card-body">

                    <h4 class="card-title"></h4>

                    <h6 class="card-subtitle"></h6>

                    <h4 class="card-title">Online Admission Not Assigned Programs</h4>

                    {{--                    <h5 style="color: #d22b67;">This page is used to view Admissions in Batches on the bases of Faculty, Programs, Campus etc.--}}

                    </h5>

                    <hr>



{{--                    <form action="{{url('acdemia/onlineadmission/settings/store-online-admissions-program')}}" method='Post'>--}}

{{--                        @csrf--}}





                        <div class="table-responsive">

                            <table id=""

                                   class="display nowrap table table-hover table-striped table-bordered"

                                   cellspacing="0" width="50%" height="50%">

                                <thead>

                                <tr>



                                    <th>Sno</th>

                                    <th>Programs not yet added for Online Admission Inquiry</th>



                                </tr>

                                </thead>

                                <tbody>



                                <form action="{{url('acdemia/onlineadmission/settings/store-online-admissions-program1')}}" method="post" enctype='multipart/form-data'>
                                    @csrf

                                @foreach ($programs as $row )

                                        <tr>

                                            {{--                                            <td><input type="submit" name="applicant_id" style="background-color:#fb9678; color: whitesmoke;height: 45px;width:65px; " class="btn btn-circle" value="{{ $row->applicant_id }}"></td>--}}

                                            <!-- <td style="height: 5px;"> -->


                                            <td style="text-align:center;"><input style="text-align:center;"  type="checkbox" name="doc[]" value="{{$row->program_id}}" />&nbsp;</td>

                                            <td>{{$row->pogram}}</td>

                                            <input type="hidden" name="faculty_id" style="background-color:#fb9678; color: whitesmoke " class="btn btn-circle"  value="{{$faculty_id}}">

                                            <input type="hidden" name="project_id" style="background-color:#fb9678; color: whitesmoke " class="btn btn-circle"  value="{{$project_id}}">

                                            <input type="hidden" name="offer_type1" style="background-color:#fb9678; color: whitesmoke " class="btn btn-circle"  value="{{$offer_type1}}">

                                            <input type="hidden" name="program_id" style="background-color:#fb9678; color: whitesmoke " class="btn btn-circle"  value="{{$row->program_id}}">

                                        </tr>

                                    @endforeach
                                    <div class="row">
                                        <div class="col-md-9"></div>
                                        <div class="form-group col-md-3">
                                            <input type="submit" name="submit" class="btn btn-primary" value="Apply Changes">
                                        </div>
                                    </div>

                                </form>


                                </tbody>

                            </table>

                            {{--                            {{ $query->links() }}--}}

                        </div>

                </div>



            </div>









        </div>

        <!-- ************************************************ -->



        <!-- ***************************************************************** -->

        <div class="col-md-6">



            <div class="card">



                <div class="card-body">

                    <h4 class="card-title"></h4>

                    <h6 class="card-subtitle"></h6>

                    <h4 class="card-title">Online Admission Assigned Programs</h4>

                    {{--                    <h5 style="color: #d22b67;">This page is used to view Admissions in Batches on the bases of Faculty, Programs, Campus etc.--}}

                    </h5>

                    <hr>



{{--                    <form action="{{url('acdemia/onlineadmission/settings/store-online-admissions-program')}}" method='Post'>--}}

{{--                        @csrf--}}





                        <div class="table-responsive">

                            <table id=""

                                   class="display nowrap table table-hover table-striped table-bordered"

                                   cellspacing="0" width="50%" height="50%">

                                <thead>

                                <tr>



                                    <th>Sno</th>

                                    <th>Programs not yet added for Online Admission Inquiry</th>
                                    <th>Delete</th>



                                </tr>

                                </thead>

                                <tbody>



                                <form action="{{url('acdemia/onlineadmission/settings/delete-online-admissions-program1')}}" mehod="get">
                                    @csrf
                                @foreach ($assigned_program as $row )

                                        <tr>

                                            {{--                                            <td><input type="submit" name="applicant_id" style="background-color:#fb9678; color: whitesmoke;height: 45px;width:65px; " class="btn btn-circle" value="{{ $row->applicant_id }}"></td>--}}

                                            <!-- <td style="height: 5px;"> -->


                                            <td style="text-align:center;"><input style="text-align:center;"  type="checkbox" name="doc[]" value="{{$row->program_id}}" />&nbsp;</td>

                                            <td>{{$row->program_name}}</td>
{{--                                            <td><input type="submit" name="submit" value="Delete"></td>--}}
{{--                                                <a href="{{url('acdemia/onlineadmission/settings/delete-online-admissions-program1')}}/{{$row->program_id}}">Delete</a></td>--}}


                                            <input type="hidden" name="offer_type1" style="background-color:#fb9678; color: whitesmoke " class="btn btn-circle"  value="{{$offer_type1}}">
                                            <input type="hidden" name="faculty_id" style="background-color:#fb9678; color: whitesmoke " class="btn btn-circle"  value="{{$faculty_id}}">

                                            <input type="hidden" name="project_id" style="background-color:#fb9678; color: whitesmoke " class="btn btn-circle"  value="{{$project_id}}">

                                            <input type="hidden" name="program_id" style="background-color:#fb9678; color: whitesmoke " class="btn btn-circle"  value="{{$row->program_id}}">

                                        </tr>

                                    @endforeach
                                    <div class="row">
                                        <div class="col-md-10"></div>
                                    <div class="form-group col-md-2">
                                        <input type="submit" name="submit" class="btn btn-primary" value="Delete">
                                    </div>
                                    </div>
                                </form>
{{----}}
                                </tbody>

                            </table>

                            {{--                            {{ $query->links() }}--}}

                        </div>

                </div>



            </div>









        </div>

        <!-- ************************************************ -->

    </div>



    <!-- {{--************Qualification Model************************************************************--}} -->



    {{--*****************************************************************************--}}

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

        $(document).ready(function() {

            // responsive table



            $('#example25').DataTable({

                responsive: true,

                // paging:true,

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



            $('#example23').DataTable({

                responsive: true,

                // paging:true,

                dom: 'Bfrtip',

                buttons: [

                    'copy', 'csv', 'excel', 'pdf', 'print'

                ]

            });

            $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass('btn btn-primary mr-1');

        });

    </script>


@endsection
