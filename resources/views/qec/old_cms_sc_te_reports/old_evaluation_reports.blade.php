@extends('layout.main')
@section('title','Evaluation Reports')

@section('main')
    <div class="container-fluid" style="background: white;margin-top: -10px;">
        <div class="row page-titles">
            <div class="col-md-5 align-self-center">
                <h4 class="text-themecolor" style="color: darkgreen;" ><b>Evaluation Reports</b></h4>
            </div>
            <div class="col-md-7 align-self-center text-right">
                <div class="d-flex justify-content-end align-items-center">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item active">Evaluation Reports</li>
                    </ol>
                    {{-- <a href="{{ route('offer-new-program') }}" class="btn btn-success  d-lg-block m-l-15">
                        <i class="fa fa-plus-circle"></i> Offer New Program</a> --}}
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-12">

            @if(session()->has('status'))
                <div class="alert alert-success">
                    {{ session()->get('status') }}
                </div>
            @endif

            @if(session()->has('errors'))
                <div class="alert alert-danger">
                    {{ session()->get('errors') }}
                </div>
            @endif
        </div>

    </div>
    <br>
    <div id="loadingIcon" style="position: fixed;padding: 0;margin: 0px auto;top: 0;left: 0;width: 100%;height: 100%;background: rgba(0, 0, 0, 0.5);z-index: 99; text-align: center; display: none">
        <img src="{{asset('/public/loading_icon/grey_style.gif')}}" width="10%" style="position: relative;top: 50%;-ms-transform: translateY(-50%);    transform: translateY(-50%);">
    </div>
    <div class="row">
        <div class="col-md-12">
            <div class="card">

                <div class="card-body p-b-0">
                    {{--                    <h4 class="card-title">Leave Apply Form</h4>--}}
                    <div class="tab-content">
                        <div class="tab-pane active" id="home7" role="tabpanel">
                            <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%">
                                <tbody>
                                <tr style="border-bottom: 1px solid #CCC;">
                                    <td>
                                        <h4 class="card-title ">Evaluation Reports
                                        </h4>
                                        <span style="text-align: justify;color: maroon;margin-top: -5px;">This page is used to download different types of PLO attainment reports at cohort level.</span>
                                    </td>
                                    {{--                                    <td>  <form action="{{route('offer-new-program')}}"  class="form pt-3" method="get" enctype="multipart/form-data" >--}}
                                    {{--                                            @CSRF--}}

                                    {{--                                            <input type="hidden" name="faculty_id" value="{{$r_faculty}}">--}}
                                    {{--                                            <input type="hidden" name="project_id" value="{{$r_project_id}}">--}}
                                    {{--                                            <input type="hidden" name="offer_id" value="{{$r_offer_type}}">--}}
                                    {{--                                            <input  type="submit" class="btn btn-success mr-2" value="Offer New Program">--}}
                                    {{--                                        </form>--}}
                                    {{--                                    </td>--}}
                                </tr>
                                </tbody>
                            </table>
                            <div class="p-20">

                                {{--                                //<form action="{{url('get/offered/courses')}}"  class="form pt-3" method="get" enctype="multipart/form-data" action="">--}}
                                {{--                                @CSRF--}}
                                <div class="row">



                                    <div class="col-md-3" >
                                        <div class="form-group">
                                            <label class="control-label">Project</label>
                                            <select id="project" name="project" class="form-control custom-select" required>
                                                <option value="">Choose a Project</option>
                                                @foreach ( $projects_list as $pro )
                                                    <option value="{{ $pro->project_id }}" @if(isset($r_project_id)) @if($r_project_id==$pro->project_id) selected @endif @endif>{{ $pro->project }}</option>
                                                @endforeach

                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-3" >
                                        <div class="form-group" id="">
                                            <label>Faculty</label>
                                            <div class="input-group mb-3">
                                                <select id="faculty" name="faculty" class="form-control custom-select" required>
                                                    <option value="">Choose a Faculty</option>
                                                    @foreach ( $faculty as $fac )
                                                        <option value="{{ $fac->faculty_id }}" @if(isset($r_faculty)) @if($r_faculty==$fac->faculty_id) selected @endif @endif>{{ $fac->faculty }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-2" >
                                        <div class="form-group" id="">
                                            <label>Offer Type</label>
                                            <select id="offer_type" name="offer_type" class="form-control custom-select select2" required>
                                                <option value="">Offer type</option>
                                            @foreach ( $offer_type as $ot )
                                                <option value="{{ $ot->a }}" @if(isset($r_offer_type)) @if($r_offer_type==$ot->a) selected @endif @endif data-name="{{ $ot->a }}">{{ $ot->a }}</option>
                                            @endforeach
                                            </select>
                                        </div>
                                    </div>




                                    <div class="col-md-3" >
                                        <div class="form-group" id="">
                                            <label>Program</label>
                                            <div class="input-group mb-3">
                                                <select id="prog" name="prog" class="form-control custom-select select2" >
                                                    <option value="">Choose a program</option>

                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3" >
                                        <div class="form-group" id="">
                                            <label>Program Type	</label>
                                            <div class="input-group mb-3">
                                                <select id="prog" name="prog" class="form-control custom-select" >
                                                    <option value="">Choose a program</option>
                                                    <option value="Intermediate">Intermediate</option>
                                                    <option value="Graduate">Graduate</option>
                                                    <option value="Post-Graduate">Post-Graduate</option>
                                                    <option value="Undergraduate">Undergraduate</option>

                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-1">
                                        <button style="margin-top: 1.8rem;" id="submitBtn" type="button" class="btn btn-success mr-2">Submit</button>
                                    </div>

                                </div>
                                {{--                                </form>--}}
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>

    <div class="row">
        {{--        <div class="col-12 m-t-30">--}}
        {{--            <h4 class="m-b-0">Card styles</h4>--}}
        {{--        </div>--}}
        <div class="col-md-4">
            <div class="card border-dark">
                <div class="card-header bg-dark">
                    <h4 class="m-b-0 text-white">Courses Evaluation Reports</h4></div>
                <div class="card-body">
                    <h3 class="card-title">1- <a href="javascript:" id="course_eva_program" target="_blank"> Course Evaluation Program Statistics</a></h3>
                    <h3 class="card-title">2- <a href="javascript:" id="student_eva_course" target="_blank">Course Evaluation Course statistics</a></h3>
                    <h3 class="card-title">3- <a href="javascript:" id="student_std_statistics" target="_blank">Course Evaluation Student Statistics</a></h3>
                    <h3 class="card-title">4- <a href="javascript:" id="student_eve_graph" target="_blank">Course Evaluation Graph</a></h3>

                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-info">
                <div class="card-header bg-info">
                    <h4 class="m-b-0 text-white">Teacher Evaluation Reports</h4></div>
                <div class="card-body">

                    <h3 class="card-title">1- <a href="javascript:" id="teacher_eva_program" target="_blank">Teacher Evaluation Program Statistics</a></h3>
                    <h3 class="card-title">2- <a href="javascript:">Teacher Evaluation Course statistics</a></h3>
                    <h3 class="card-title">3- <a href="javascript:" id="teacher_eva_student_statistic" target="_blank">Teacher Evaluation Student Statistics</a></h3>
                    <h3 class="card-title">4- <a href="javascript:">Teacher Evaluation Graph</a></h3>
                    <h3 class="card-title">5- <a href="javascript:">Teacher Courses Evaluation Graph</a></h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-primary">
                <div class="card-header bg-primary">
                    <h4 class="m-b-0 text-white">Evaluation Summary</h4></div>
                <div class="card-body">
                    <div class="card-body">

                        <h3 class="card-title">1- <a href="javascript:">Performa Evaluation Summary</a></h3>
                        <h3 class="card-title">2- <a href="javascript:" id="alumini_survey_report" target="_blank">Alumini Survey Report (Select Faculty)</a></h3>

                    </div>
                </div>
            </div>

        </div>

    </div>
    {{--    <div class="row">--}}
    {{--        <div class="col-md-12">--}}
    {{--            <div class="card">--}}
    {{--                <div class="card-body">--}}
    {{--                    <div class="table-responsive">--}}
    {{--                        <table id="table-body" class="table color-table primary-table">--}}
    {{--                            <thead>--}}
    {{--                            <tr><th>Sno</th>--}}
    {{--                                <th>Course Title</th>--}}
    {{--                                <th>Teacher</th>--}}
    {{--                                <th>CrHrs</th>--}}
    {{--                                <th>Offer No</th>--}}
    {{--                                <th>Result Status</th>--}}
    {{--                                <th>Print simple</th>--}}
    {{--                                <th>Print A4</th>--}}
    {{--                                <th>Print legal size</th>--}}
    {{--                                <th>Print CQI</th>--}}

    {{--                            </tr>--}}
    {{--                            </thead>--}}
    {{--                            <tbody id="content">--}}

    {{--                            </tbody>--}}

    {{--                        </table>--}}
    {{--                    </div>--}}
    {{--                </div>--}}
    {{--            </div>--}}
    {{--        </div>--}}
    {{--    </div>--}}


@endsection


@section('script')

    <script>
        $("#faculty").on('change', function () {
            var id = this.value;
            var _token = $('meta[name="csrf-token"]').attr('content');

            $.ajax({
                url: "{{ route('old-cms-evaluation-programAjax') }}",
                type: "POST",
                data: {_token:_token,
                    id:id},
                success: function (data) {
                    $("#prog").html(data);
                }
            });
        });


        {{--$("#dept").on('change', function () {--}}


        {{--    var dept_id = $("#dept").val();--}}

        {{--    var _token = $('meta[name="csrf-token"]').attr('content');--}}

        {{--    $.ajax({--}}
        {{--        url: "{{ route('offered-courses-program') }}",--}}
        {{--        type: "POST",--}}
        {{--        data: {_token:_token,--}}
        {{--            dept_id:dept_id},--}}
        {{--        success: function (data) {--}}
        {{--            $("#prog").html(data);--}}
        {{--        }--}}
        {{--    });--}}
        {{--});--}}


        $("#submitBtn").on('click', function () {

            var offer_type = $("#offer_type").val();
            var offer_type_name = $("#offer_type option:selected").attr('data-name');
            var project = $("#project").val();
            var faculty = $("#faculty").val();
            var prog = $("#prog").val();
            var _token = $('meta[name="csrf-token"]').attr('content');
            $("#loadingIcon").show();

            //alert(offer_type_name);

            var course_eva_program = '/evaluation/report/program/statistics/' + project + '/' + faculty  + '/' + offer_type + '/'+ prog;
            var student_eva_course = '/student/plo/attainment/reports/' + offer_type + '/' + project + '/' + faculty + '/' + prog;
            var student_std_statistics = '/student/course/eva/statistic/report/' + offer_type + '/' + project + '/' + faculty + '/'  + prog;
            //var student_eva_graph = '/student/plo/attainment/reports/' + offer_type + '/' + project + '/' + faculty + '/' + prog;
            var student_eve_graph = '/student/eva/graph/' + project + '/' + faculty + '/' + offer_type_name + '/' + prog;


            var teacher_eva_program = '/teacher/evaluation/report/program/statistics/' + project + '/' + faculty  + '/' + offer_type + '/'+ prog;
            var teacher_eva_student_statistic = '/teacher/evaluation/report/student/statistics/' + project + '/' + faculty  + '/' + offer_type + '/'+ prog;
            var alumini_survey_report = '/alumini/survey/report/' + project + '/' + faculty  + '/' + offer_type + '/'+ prog;

            $("#course_eva_program").attr('href', course_eva_program);
            $("#student_eva_course").attr('href', student_eva_course);
            $("#student_std_statistics").attr('href', student_std_statistics);
            $("#teacher_eva_program").attr('href', teacher_eva_program);
            $("#teacher_eva_student_statistic").attr('href', teacher_eva_student_statistic);
            $("#alumini_survey_report").attr('href', alumini_survey_report);
            //$("#student_eva_graph").attr('href', student_eva_graph);
            $("#student_eve_graph").attr('href', student_eve_graph);
            $("#loadingIcon").hide();

            {{--$.ajax({--}}
            {{--    url: "{{ route('offered-courses-attainment-sheet-data') }}",--}}
            {{--    type: "POST",--}}
            {{--    data: {_token:_token,--}}
            {{--        offer_type:offer_type,--}}
            {{--        project:project,--}}
            {{--        faculty:faculty,--}}
            {{--        dept:dept,--}}
            {{--        prog:prog},--}}
            {{--    success: function (data) {--}}
            {{--        $("#content").html(data);--}}
            {{--        $("#loadingIcon").hide();--}}
            {{--    }--}}
            {{--});--}}
        });

    </script>
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const tableBody = document.getElementById("table-body");
            const totalRowCountCell = document.getElementById("total-row-count");

            // Calculate and update the total row count
            function updateTotalRowCount() {
                const totalRows = tableBody.getElementsByTagName("tr").length - 2; // Excluding the last "Total Rows" row
                totalRowCountCell.textContent = "Total Rows: " + totalRows;
            }

            // Call the function initially to set the initial total row count
            updateTotalRowCount();
        });
    </script>
@endsection
