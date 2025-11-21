@extends('layout.main')
@section('title',' Offered Courses Result')

@section('main')
    <div class="container-fluid" style="background: white;margin-top: -10px;">
        <div class="row page-titles">
            <div class="col-md-5 align-self-center">
                <h4 class="text-themecolor" style="color: darkgreen;" ><b> Offered Courses Result</b></h4>
            </div>
            <div class="col-md-7 align-self-center text-right">
                <div class="d-flex justify-content-end align-items-center">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item active"> Offered Courses Result</li>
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
                        <h4 class="card-title"> Offered Courses Result</h4>
                        <h6 style="color: #9a0c02;">This page is used to view and print different types of Examination Result.

                        </h6>
                        <hr>
                        <form id="" class="validation-wizard wizard-circle" method="get" enctype="multipart/form-data">
                            @csrf
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="exampleInputEmail1">Session / Semester / Offer Type</label>
                                        <select class="custom-select form-control" required id="offer_btn" name="offer_type">

                                            <option value="">--- Choose ---</option>
                                            @foreach($offer_type as $offer)
                                                <option value="{{$offer->a}}" {{(request('offer_type')==$offer->a) ? 'selected' : ''}} >{{$offer->a}}</option>
                                            @endforeach
                                        </select>
                                        {{--                                    <input type="text" style="min-width: 300px;" class="form-control" name="treatment_name" id="treatment_name' + "/>--}}
                                        <div id="searchError" class="alert-danger"></div>

                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="exampleInputEmail1">Project</label>
                                        <select class="custom-select form-control" required id="project_id" name="project_id">

                                            <option value="">--- Choose ---</option>
                                            @foreach($project as $key => $project)
                                                <option value="{{$project->project_id}}" {{(request('project_id')==$project->project_id) ? 'selected' : ''}} >{{$project->project}}</option>
                                            @endforeach
                                        </select>
                                        {{--                                    <input type="text" style="min-width: 300px;" class="form-control" name="treatment_name" id="treatment_name' + "/>--}}
                                        <div id="searchError" class="alert-danger"></div>

                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="exampleInputEmail1">Faculty </label>
                                        <select class="custom-select form-control" onchange="getDept();" required name="faculty_id" id="faculty_id">
                                            {{--                                    <select class="custom-select form-control" name="faculty_id" id="faculty_id">--}}

                                            <option value="">--- Choose ---</option>
                                            @foreach($faculty as $key => $faculties)
                                                <option value="{{$faculties->faculty_id}}" {{(request('faculty_id')==$faculties->faculty_id) ? 'selected' : ''}} >{{$faculties->faculty}}</option>
                                            @endforeach


                                        </select>
                                        {{--                                    <input type="text" style="min-width: 300px;" class="form-control" name="treatment_name" id="treatment_name' + "/>--}}
                                        <div id="searchError" class="alert-danger"></div>
                                    </div>
                                </div>
                                {{--<div class="col-md-3">
                                    <div class="form-group">
                                        <label for="exampleInputEmail1">Department</label>
                                        <select class="custom-select form-control " onchange="getPrograms();" name="department" id="department">
                                            <option value="">- Select -</option>

                                        </select>
                                    </div>
                                </div>--}}
                                {{--<div class="col-md-3">
                                    <div class="form-group">
                                        <label for="exampleInputEmail1">Program</label>
                                        <select class="custom-select form-control " onchange="getBatch();" name="program" id="program">
                                            <option value="">- Select -</option>

                                        </select>
                                    </div>
                                </div>--}}
                                {{--<div class="col-md-3">
                                    <div class="form-group">
                                        <label for="exampleInputEmail1">Batches</label>
                                        <select class="custom-select form-control " onchange="getexamcourse();"  name="batch" id="batch">
                                            <option value="">- Select -</option>

                                        </select>
                                    </div>
                                </div>--}}
                                <div class="col-md-4">
                                    <input style="margin-top: 1.8rem;" type="submit" value="Search" class="btn btn-success">
                                </div>
                            </div>
                        </form>
<br><br><br>
                            <div class="row">
                                <div class="col-md-4"></div>
                                <div class="col-md-4">
{{--                                    <center>--}}
                                        <h5 style="text-align: center;">Available Reports</h5>
{{--                                    </center>--}}
                                </div>
                            </div>
                            <hr>
                            <div class="row">
                                                                <div class="col-md-3">
                                                                <div class="form-group">
                                                                    <form method="get" action="{{route('offered_courses_result_summary')}}" target="_blank" onsubmit="return checkReqField()">
                                                                        @csrf
                                                                        <input type="hidden" name="offer_type" value="{{request('offer_type')}}">
                                                                        <input type="hidden" name="project_id" value="{{request('project_id')}}">
                                                                        <input type="hidden" name="faculty_id" value="{{request('faculty_id')}}">
                                                                    <button style="color: white;height: 58px;" type="submit" id="offered_courses_result_summary" class="form-control btn btn-success">1- Offered Courses Result Summary</button>
                                                                    </form>
                                                                </div>
                                                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <form method="get" action="{{route('offered_courses_result_details')}}" target="_blank" onsubmit="return checkReqField()">
                                            @csrf
                                            <input type="hidden" name="offer_type" value="{{request('offer_type')}}">
                                            <input type="hidden" name="project_id" value="{{request('project_id')}}">
                                            <input type="hidden" name="faculty_id" value="{{request('faculty_id')}}">
                                        <button style="color: white;height: 58px;" type="submit" id="offered_courses_result_detail" class="form-control btn btn-success">2- Offered Courses Result Detail</button>
                                        </form>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <form method="get" action="{{route('offered_courses_grades_courses')}}" target="_blank" onsubmit="return checkReqField()">
                                            @csrf
                                            <input type="hidden" name="offer_type" value="{{request('offer_type')}}">
                                            <input type="hidden" name="project_id" value="{{request('project_id')}}">
                                            <input type="hidden" name="faculty_id" value="{{request('faculty_id')}}">
                                        <button style="color: white;height: 58px;" type="submit" id="offered_courses_grades" class="form-control btn btn-success">3- Offered Courses Grades In Courses</button>
                                        </form>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <form method="get" action="{{route('offered_courses_result_passing_percentage')}}" target="_blank" onsubmit="return checkReqField()">
                                            @csrf
                                            <input type="hidden" name="offer_type" value="{{request('offer_type')}}">
                                            <input type="hidden" name="project_id" value="{{request('project_id')}}">
                                            <input type="hidden" name="faculty_id" value="{{request('faculty_id')}}">
                                        <button style="color: white;height: 58px;" type="submit" id="offered_courses_passing" class="form-control btn btn-success">4- Offered Courses Result Passing Percentage</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <br>
                            <br>




{{--                            <div class="row">--}}
{{--                                <div class="col-md-3">--}}
{{--                                    <div class="form-group">--}}
{{--                                        <center>--}}

{{--                                            <button type="submit" class="form-control btn btn-success">Submit</button>--}}
{{--                                        </center>--}}
{{--                                    </div>--}}
{{--                                </div>--}}
{{--                                <div class="col-md-3">--}}
{{--                                    <div class="form-group">--}}
{{--                                        <center>--}}

{{--                                            --}}{{--                                    <button type="submit" class="form-control btn btn-primary">Submit</button>--}}
{{--                                            <a href="{{route('offered-courses-pdf')}}" class="form-control btn btn-success"> Generate PDF </a>--}}
{{--                                        </center>--}}
{{--                                    </div>--}}
{{--                                </div>--}}

{{--                            </div>--}}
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


                    </div>

                </div>

            </div>
        </div>
    </div>


    </div>


@endsection


@section('script')


    <script>
        window.onload = function() {
            var selItem = sessionStorage.getItem("SelItem");
            $('#sort-item').val(selItem);
        }
        $('#sort-item').change(function() {
            var selVal = $(this).val();
            sessionStorage.setItem("SelItem", selVal);
        });

        function checkReqField(){
            var offer_btn = $("#offer_btn").val();
            var project_id = $("#project_id").val();
            var faculty_id = $("#faculty_id").val();

            if(offer_btn==''){
                alert('Please select Offer Type');
                return false;
            }

            if(project_id==''){
                alert('Please select Project');
                return false;
            }

            if(faculty_id==''){
                alert('Please select Faculty');
                return false;
            }

        }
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
            let department = $('#department').val();
            $option = '<option selected disabled>-- Select Module --</option>';
            $.ajax({
                type: "POST",
                url: '{{route('get-courses-program')}}',
                // data: {offer_btn: offer_btn,project_id: project_id,faculty_id: faculty_id},
                data: {project_id:project_id,department:department,faculty_id:faculty_id},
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
                url: '{{route('get-batch-percentage')}}',
                // data: {offer_btn: offer_btn,project_id: project_id,faculty_id: faculty_id},
                data: {project_id:project_id,program:program},
                success: function (response) {
                    var html = '';
                    console.log(response);
                    // console.log(response.data.data.emp_id);
                    $("#batch").empty();
                    $("#batch").append("<option value='0'>- select -</option>");
                    $.each(response.response.data, function (i, v) {
                        // console.log(out.offer_id);
                        // console.log(v.program_id);
                        console.log(html);
                        $("#batch").append("<option value='"+v.class_code_id+"'>"+v.class_code+"</option>");
                    })
                }
            });
        }
        function getDept() {
            // console.log();
            $('#department').html('');
            // let offer_btn = $('#offer_btn').val();
            // let project_id = $('#project_id').val();
            // let program = $('#program').val();
            let faculty_id = $('#faculty_id').val();
            // console.log(program);
            // console.log(project_id);
            $option = '<option selected disabled>-- Select Module --</option>';
            $.ajax({
                type: "POST",
                url: '{{route('get-courses-department')}}',
                // data: {offer_btn: offer_btn,project_id: project_id,faculty_id: faculty_id},
                data: {faculty_id:faculty_id},
                success: function (response) {
                    var html = '';
                    console.log(response);
                    // console.log(response.data.data.emp_id);
                    $("#department").empty();
                    $("#department").append("<option value='0'>- select -</option>");
                    $.each(response.response.data, function (i, v) {
                        // console.log(out.offer_id);
                        // console.log(v.program_id);
                        console.log(html);
                        $("#department").append("<option value='"+v.department_id+"'>"+v.department_name+"</option>");
                    })
                }
            });
        }



        /*$("#offered_courses_result_summary").on('click',function (){

            var offer_btn = $("#offer_btn").val();
            var project_id = $("#project_id").val();
            var faculty_id = $("#faculty_id").val();
            var _token = $('meta[name="csrf-token"]').attr('content');

            $.ajax({
                url: "{{route('hod-emp-official-leaves')}}",
                type: "POST",
                data: {_token:_token,
                    sdate:sdate,
                    edate:edate},
                success: function (data) {
                    $("#content").html(data);
                }
            });
        });*/

    </script>

@endsection
