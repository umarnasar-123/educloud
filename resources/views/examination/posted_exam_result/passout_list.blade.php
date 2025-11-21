@extends('layout.main')
@section('title',' This page is used to view and download Passout List.')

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
                <h4 class="text-themecolor" style="color: darkgreen;" ><b> This page is used to view and download Passout List.</b></h4>
            </div>
            <div class="col-md-7 align-self-center text-right">
                <div class="d-flex justify-content-end align-items-center">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item active"> This page is used to view and download Passout List.</li>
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
                        <h4 class="card-title"> This page is used to view and download Passout List.</h4>
                        <h6 style="color: #9a0c02;">This page is used to view and download Passout List.

                        </h6>
                        <hr>
                        <form action="{{url('/passing/list')}}" id="" class="validation-wizard wizard-circle" method="get" enctype="multipart/form-data">
                            @csrf
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="exampleInputEmail1">Project </label>
                                        <select class="custom-select form-control" required name="project_id" id="project_id">

                                            <option value="">--- Choose ---</option>
                                            @foreach($project as $projects)
                                                <option value="{{$projects->project_id}}">{{$projects->project}}</option>
                                            @endforeach

                                        </select>
                                        {{--                                    <input type="text" style="min-width: 300px;" class="form-control" name="treatment_name" id="treatment_name' + "/>--}}
                                        <div id="searchError" class="alert-danger"></div>
                                    </div>
                                </div>


                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="exampleInputEmail1">Faculty</label>
                                        <select class="custom-select form-control " required onchange="getPrograms();" name="faculty_id" id="faculty_id">
                                            <option value="0">- Select -</option>
                                            @foreach($faculty as $faculty)
                                                <option value="{{$faculty->faculty_id}}">{{$faculty->faculty}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="exampleInputEmail1">Program</label>
                                        <select class="custom-select form-control " required onchange="getBatch();" name="program" id="program">
                                            <option value="0">- Select -</option>

                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="exampleInputEmail1">Batches</label>
                                        <select class="custom-select form-control" required id="batches" name="batches">

                                            <option value="">--- Choose ---</option>
                                            {{--                                            @foreach($offer_type as $offer)--}}
                                            {{--                                                <option value="{{$offer->a}}">{{$offer->a}}</option>--}}
                                            {{--                                            @endforeach--}}
                                        </select>
                                        {{--                                    <input type="text" style="min-width: 300px;" class="form-control" name="treatment_name" id="treatment_name' + "/>--}}
                                        <div id="searchError" class="alert-danger"></div>

                                    </div>
                                </div>
{{--                                <div class="col-md-2">--}}
{{--                                    <div class="form-group">--}}
{{--                                        <label for="exampleInputEmail1">Year</label>--}}
{{--                                        <input type="text" name="year" class="form-control">--}}
{{--                                    </div>--}}
{{--                                </div>--}}
                                <div class="col-md-4">
                                    <input type="submit" value="Search" class="btn btn-success">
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
        <div class="col-md-12">

{{--            *************************************************************--}}
            <div class="card profiledata">
                <div class="card-body" style="background: white">
{{--                    <h4 class="card-title"> Online Admissions Forms</h4>--}}
{{--                    <h6 style="color: #d22b67;"  class="card-subtitle">This page is used to manage all admissions inquiries.</h6>--}}
                    <div class="tab">
                        <button class="tablinks active2" onclick="openCity(event, 'midterm_admitcard_tab')">Passout List
                        </button>
                        <button class="tablinks" onclick="openCity(event, 'change_password')">Not yet Passout List
                        </button>
                    </div>


                    <div id="midterm_admitcard_tab" class="tabcontent">
                        <div class="card">
                            <div class="card-body" style="background: white">
                                <h4 class="card-title">Passout List
                                </h4>
                                <hr>
                                <div class="row">
{{--                                    <button style="margin-left: 81.5rem;margin-bottom: 0.5rem;" type="button" id="export_button_faculty" class="btn btn-success btn-sm">Export</button>--}}
                                    <div class="col-12">
                                        {{--                                @if ($time_wise != null)--}}
{{--                                        <div class="table-responsive">--}}
                                            <div class="table-responsive">
                                                <table style=" width: 100%;" class="table color-table primary-table" id="example23">

{{--                                                    <thead>--}}
{{--                                                    <tr style="color: #ffffff;background: #2b2b2b;font-weight: 500;">--}}
{{--                                                        --}}{{--                                                        <td colspan="12">{{$projects->project}}</td>--}}
{{--                                                    </tr>--}}
{{--                                                    </thead>--}}

                                                    <thead>
                                                    <tr>
                                                        <th>Student Id</th>
                                                        <th>Reg  No</th>
                                                        <th>Studentme</th>
                                                        <th>Fatherame</th>
                                                        <th>Cell No</th>
                                                        <th>Min  CrHrs</th>
                                                        <th>Pass CrHrs</th>
                                                        <th>Exam Date</th>
                                                        <th>No of Subjects</th>
                                                        <th>Obtained Marks</th>
                                                        <th>Total Marks</th>
                                                        <th>CGPA</th>
                                                    </tr>
                                                    </thead>

                                                    <tbody>
{{--                                                    @foreach($admissioan_id as $row)--}}

                                                            @foreach($passout_list as $val)
                                                                <tr>
{{--                                                                    <form action="{{url('acdemia/onlineadmission/edit-admiission-form-list')}}" method="post">--}}
{{--                                                                        @csrf--}}
                                                                        <td>{{$val->student_id}}</td>
                                                                        <td>{{$val->reg_no}}</td>
                                                                        <td>{{$val->name}}</td>
                                                                        <td>{{$val->fname}}</td>
                                                                        <td>{{$val->cell_no}}</td>
                                                                        <td>{{$val->min_credit_hrs}}</td>
                                                                        <td>{{$val->pass_credit_hrs}}</td>
                                                                        <td>{{date('Y-m-d',strtotime($val->exam_date))}}</td>
                                                                        <td>{{$val->no_of_subjects}}</td>
                                                                        <td>{{$val->obtained_marks}}</td>
                                                                        <td>{{$val->total_marks}}</td>
                                                                        <td>{{$val->cgpa}}</td>
{{--                                                                    </form>--}}
                                                                </tr>
                                                    @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                            {{--                                                                    @else--}}
                                            {{--                                                                        <span style="padding: 21px;color: red;font-weight: 600;">Note: Sorry! no previous registered courses found against your account</span>--}}
                                            {{--                                                                    @endif--}}
{{--                                        </div>--}}
                                    </div>
                                    <!-- row -->
                                </div>
                            </div>
                        </div>
                    </div>
                    <div id="change_password" class="tabcontent">
                        <div class="card">
                            <div class="card-body" style="background: white">
                                <h4 class="card-title">Not yet Passout List</h4>
                                <hr>
                                <div class="row">
{{--                                    <button style="margin-left: 81.5rem;margin-bottom: 0.5rem;" type="button" id="export_button" class="btn btn-success btn-sm">Export</button>--}}
                                    <div class="col-12">
                                        {{--                                @if ($time_wise != null)--}}
{{--                                        <div class="table-responsive">--}}
                                            <div class="table-responsive">
                                                <table style=" width: 100%;" class="table color-table primary-table" id="example24">

{{--                                                    <thead>--}}
{{--                                                    <tr style="color: #ffffff;background: #2b2b2b;font-weight: 500;">--}}
{{--                                                        --}}{{--                                                        <td colspan="12">{{$projects->project}}</td>--}}
{{--                                                    </tr>--}}
{{--                                                    </thead>--}}

                                                    <thead>
                                                    <tr>
                                                        <th>Student Id</th>
                                                        <th>Reg  No</th>
                                                        <th>Studentme</th>
                                                        <th>Fatherame</th>
                                                        <th>Cell No</th>
                                                        <th>Min  CrHrs</th>
                                                        <th>Pass CrHrs</th>
                                                        <th>Exam Date</th>
                                                        <th>No of Subjects</th>
                                                        <th>Obtained Marks</th>
                                                        <th>Total Marks</th>
                                                        <th>CGPA</th>
                                                    </tr>
                                                    </thead>

                                                    <tbody>
                                                    {{--                                                    @foreach($admissioan_id as $row)--}}

                                                    @foreach($not_yet_passout as $val)
                                                        <tr>
{{--                                                            <form action="{{url('acdemia/onlineadmission/edit-admiission-form-list')}}" method="post">--}}
{{--                                                                @csrf--}}
                                                                <td>{{$val->student_id}}</td>
                                                                <td>{{$val->reg_no}}</td>
                                                                <td>{{$val->name}}</td>
                                                                <td>{{$val->fname}}</td>
                                                                <td>{{$val->cell_no}}</td>
                                                                <td>{{$val->min_credit_hrs}}</td>
                                                                <td>{{$val->pass_credit_hrs}}</td>
                                                                <td>{{date('Y-m-d',strtotime($val->exam_date))}}</td>
                                                                <td>{{$val->no_of_subjects}}</td>
                                                                <td>{{$val->obtained_marks}}</td>
                                                                <td>{{$val->total_marks}}</td>
                                                                <td>{{$val->cgpa}}</td>
{{--                                                            </form>--}}
                                                        </tr>
                                                    @endforeach
                                                    </tbody>
                                                </table>
{{--                                            </div>--}}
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
                </div>
            </div>
{{--            ******************************************************************--}}
        </div>




    </div>

    </div>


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
    <script type="text/javascript" src="https://unpkg.com/xlsx@0.15.1/dist/xlsx.full.min.js"></script>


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

    <script>
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        function getPrograms() {
            // console.log();
            $('#program').html('');
            // let offer_btn = $('#offer_btn').val();
            let project_id = $('#project_id').val();
            let faculty_id = $('#faculty_id').val();
// console.log(faculty_id);
// console.log(project_id);
            $option = '<option selected disabled>-- Select Module --</option>';
            $.ajax({
                type: "POST",
                url: '{{route('get-program-percentage')}}',
                // data: {offer_btn: offer_btn,project_id: project_id,faculty_id: faculty_id},
                data: {faculty_id:faculty_id},
                success: function (response) {
                    var html = '';
                    // console.log(html);
                    // console.log(response.data.data.emp_id);
                    $("#program").empty();
                    $("#program").append("<option value='0'>- select -</option>");
                    $.each(response.response.data, function (i, v) {
                        // console.log(out.offer_id);
                        // console.log(v.program_id);
                        // console.log(html);
                        $("#program").append("<option value='"+v.program_id+"'>"+v.program_short_name+"</option>");
                    })
                }
            });
        }
        function getBatch() {
            // console.log();
            $('#batches').html('');
            // let offer_btn = $('#offer_btn').val();
            let project_id = $('#project_id').val();
            let program = $('#program').val();
            console.log(program);
            console.log(project_id);
            $option = '<option selected disabled>-- Select Module --</option>';
            $.ajax({
                type: "POST",
                url: '{{route('get-passing-batch')}}',
                // data: {offer_btn: offer_btn,project_id: project_id,faculty_id: faculty_id},
                data: {project_id:project_id,program:program},
                success: function (response) {
                    var html = '';
                    console.log(response);
                    // console.log(response.data.data.emp_id);
                    $("#batches").empty();
                    $("#batches").append("<option value='0'>- select -</option>");
                    $.each(response.response.data, function (i, v) {
                        // console.log(out.offer_id);
                        // console.log(v.program_id);
                        console.log(html);
                        $("#batches").append("<option value='"+v.class_code_id+"'>"+v.class_code+"</option>");
                    })
                }
            });
        }


    </script>
    <script>

        $(document).ready(function () {
            // responsive table

            $('#example24').DataTable({
                responsive: true,
                dom: 'Bfrtip',
                order:[0,'desc'],
                // paging:false,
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

            $('#example23').DataTable({
                responsive: true,
                dom: 'Bfrtip',
                order:[0,'desc'],
                // paging:false,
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

        function html_table_to_excel(type)
        {
            var data = document.getElementById('example24');

            var file = XLSX.utils.table_to_book(data, {sheet: "sheet1"});

            XLSX.write(file, { bookType: type, bookSST: true, type: 'base64' });

            XLSX.writeFile(file, 'Not Yet Passout List.' + type);
        }


        const export_button = document.getElementById('export_button');

        export_button.addEventListener('click', () =>  {
            html_table_to_excel('xlsx');
        });



        function html_table_to_excel4(type)
        {
            var data = document.getElementById('example23');

            var file = XLSX.utils.table_to_book(data, {sheet: "sheet1"});

            XLSX.write(file, { bookType: type, bookSST: true, type: 'base64' });

            XLSX.writeFile(file, 'Passout List.' + type);
        }


        const export_button4 = document.getElementById('export_button_faculty');

        export_button4.addEventListener('click', () =>  {
            html_table_to_excel4('xlsx');
        });

    </script>
@endsection
