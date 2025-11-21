@extends('layout.main')
@section('title',' Papers Passing Percentage in a Year')

@section('main')
    <div class="container-fluid" style="background: white;margin-top: -10px;">
        <div class="row page-titles">
            <div class="col-md-5 align-self-center">
                <h4 class="text-themecolor" style="color: darkgreen;" ><b> Papers Passing Percentage in a Year</b></h4>
            </div>
            <div class="col-md-7 align-self-center text-right">
                <div class="d-flex justify-content-end align-items-center">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item active"> Papers Passing Percentage in a Year</li>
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
                        <h4 class="card-title"> Papers Passing Percenate in a Year</h4>
                        <h6 style="color: #9a0c02;">This page is used to find the number of paper pass and fail in a given year for promotion purpose.
                        </h6>
                        <hr>
                        <form action="{{url('/passing/percentage/list')}}" id="" class="validation-wizard wizard-circle" method="get" enctype="multipart/form-data">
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
                                {{--<div class="col-md-2">
                                    <div class="form-group">
                                        <label for="exampleInputEmail1">Program</label>
                                        <select class="custom-select form-control " required onchange="getBatch();" name="program" id="program">
                                            <option value="0">- Select -</option>

                                        </select>
                                    </div>
                                </div>--}}
                                {{--<div class="col-md-2">
                                    <div class="form-group">
                                        <label for="exampleInputEmail1">Batches</label>
                                        <select class="custom-select form-control" required id="batches" name="batches">

                                            <option value="">--- Choose ---</option>
                                            --}}{{--                                            @foreach($offer_type as $offer)--}}{{--
                                            --}}{{--                                                <option value="{{$offer->a}}">{{$offer->a}}</option>--}}{{--
                                            --}}{{--                                            @endforeach--}}{{--
                                        </select>
                                        --}}{{--                                    <input type="text" style="min-width: 300px;" class="form-control" name="treatment_name" id="treatment_name' + "/>--}}{{--
                                        <div id="searchError" class="alert-danger"></div>

                                    </div>
                                </div>--}}
                                <div class="col-md-2">
                                    <div class="form-group">
                                    <label for="exampleInputEmail1">Offer Type</label>
                                    <input type="text" name="year" class="form-control">
                                    </div>
                                </div>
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

            <div class="card">

                <div class="card-body">
                    <h4 class="card-title">Student List

                    </h4>
                    <h6 class="card-subtitle"></h6>
                    <div class="table-responsive m-t-40">
                        <form action="{{route('exam-posting-completed')}}" id="" class="validation-wizard wizard-circle" method="post" enctype="multipart/form-data">
                            @csrf
                            <table id="example23"
                                   class="display nowrap table table-hover table-striped table-bordered"
                                   cellspacing="0" width="100%">
                                <thead>
                                <tr>
{{--                                    <th>Course Title</th>--}}
{{--                                    <th>Teacher</th>--}}
                                    <th>Student Id</th>
                                    <th>Student Name</th>
                                    <th>Total Courses</th>
                                    <th>Total Pass</th>
                                    <th>Total Fail</th>
                                    <th>Per</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($paper_list as $key => $result_sheets)
                                    <tr>
{{--                                        <td>{{$result_sheets->course_title}}</td>--}}
{{--                                                                <td>{{$result_sheets->}}</td>--}}
                                        <td>{{$result_sheets->student_id}}</td>
                                        <td>{{$result_sheets->student_name}}
                                        <td>{{$result_sheets->total_courses}}</td>

{{--                                        <td><a target="_blank" href="{{url('/printt/obe/sheet')}}">OBE Sheet</a></td>--}}
                                        <td>{{$result_sheets->total_pass}}</td>
                                        <td>{{$result_sheets->total_fail}}</td>
                                        <td>{{$result_sheets->per}}</td>

{{--                                        <input type="hidden" name="offerno[]" value="{{$result_sheets->offer_no}}">--}}
                                    </tr>

                                @endforeach




                                </tbody>
                            </table>
{{--                            <div class="form-group" ><input style="margin-left:83rem;" type="submit" class="btn btn-success" value="Post All">--}}
                            </div>
                        </form>
                    </div>
                </div>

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
                url: '{{route('get-batch-percentage')}}',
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
@endsection
