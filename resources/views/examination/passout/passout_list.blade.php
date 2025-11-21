<?php
// <?php
use Carbon\Carbon;
?>
@extends('layout.main')
@section('title','Add or Edit Previous Exam')

@section('main')
    <style>
        .radios {
            display: flex;
            gap: 10px;
            justify-content: center;
            align-items: center;
        }
        .radios label {
            display: flex;
            gap: 6px;
        }
    </style>

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Passout List Students</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">

                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>

                    <li class="breadcrumb-item">Passout List Students</li>

                </ol>
            </div>
        </div>
    </div>

    <div class="row">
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

    <div class="row">
        <img id="loader" src="{{url('/public/assets/images/loader_gif.gif')}}" alt="">

        <div class="col-12">

            <div class="card">
                <div class="card-body" style="background: #cccccc9c;">
                    <!-- <h4 class="card-title">Search Studente</h4> -->

                    <form action="{{route('offered-courses-result')}}" id="" class="validation-wizard wizard-circle" method="post" enctype="multipart/form-data">
                        @csrf

                        <div class="row">
{{--                            <div class="col-md-3">--}}
{{--                                <div class="form-group">--}}
{{--                                    <label for="exampleInputEmail1">Session / Semester / Offer Type</label>--}}
{{--                                    <select class="custom-select form-control" required id="offer_btn" name="offer_type">--}}

{{--                                        <option value="">--- Choose ---</option>--}}
{{--                                        @foreach($offer_type as $offer)--}}
{{--                                            <option value="{{$offer->a}}">{{$offer->a}}</option>--}}
{{--                                        @endforeach--}}
{{--                                    </select>--}}
{{--                                    --}}{{--                                    <input type="text" style="min-width: 300px;" class="form-control" name="treatment_name" id="treatment_name' + "/>--}}
{{--                                    <div id="searchError" class="alert-danger"></div>--}}

{{--                                </div>--}}
{{--                            </div>--}}
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Project</label>
                                    <select class="custom-select form-control" required id="project_id" name="project_id">

                                        <option value="">--- Choose ---</option>
                                        @foreach($project as $key => $project)
                                            <option value="{{$project->project_id}}">{{$project->project}}</option>
                                        @endforeach
                                    </select>
                                    {{--                                    <input type="text" style="min-width: 300px;" class="form-control" name="treatment_name" id="treatment_name' + "/>--}}
                                    <div id="searchError" class="alert-danger"></div>

                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Faculty </label>
                                    <select class="custom-select form-control" onchange="getFclty();" required name="faculty_id" id="faculty_id">
                                        {{--                                    <select class="custom-select form-control" name="faculty_id" id="faculty_id">--}}

                                        <option value="">--- Choose ---</option>
                                        @foreach($faculty as $key => $faculties)
                                            <option value="{{$faculties->faculty_id}}">{{$faculties->faculty}}</option>
                                        @endforeach


                                    </select>
                                    {{--                                    <input type="text" style="min-width: 300px;" class="form-control" name="treatment_name" id="treatment_name' + "/>--}}
                                    <div id="searchError" class="alert-danger"></div>
                                </div>
                            </div>
{{--                            <div class="col-md-3">--}}
{{--                                <div class="form-group">--}}
{{--                                    <label for="exampleInputEmail1">Department</label>--}}
{{--                                    <select class="custom-select form-control " onchange="getPrg();" name="department" id="department">--}}
{{--                                        <option value="">- Select -</option>--}}

{{--                                    </select>--}}
{{--                                </div>--}}
{{--                            </div>--}}
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Program</label>
                                    <select class="custom-select form-control " onchange="getexambatch();" name="programs" id="programs">
                                        <option value="">- Select -</option>

                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Batches</label>
                                    <select class="custom-select form-control " onchange="getexamcourse();"  name="batch" id="batch">
                                        <option value="">- Select -</option>

                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <center>

                                        <button type="submit" class="form-control btn btn-success">Submit</button>
                                    </center>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <center>

                                        {{--                                    <button type="submit" class="form-control btn btn-primary">Submit</button>--}}
                                        <a href="{{route('offered-courses-pdf')}}" class="form-control btn btn-success"> Generate PDF </a>
                                    </center>
                                </div>
                            </div>
                        </div>
                </div>
            </div>


        </div>

        </form>

    </div>
    <div class="row-md-12" style="background-color: white;">
        <h4>Course Schedule</h4>
        <hr>
        <div class="table-responsive m-t-40">
            <table id="example23"
                   class="display nowrap table table-hover table-striped table-bordered"
                   cellspacing="0" width="100%">
                <thead>
                <tr>
                    <th>S.No.</th>
                    <th>Student ID</th>
                    <th>Student Gr No</th>
                    <th>Student Name</th>
                    <th>No. Of Subj</th>
                    <th>No. Of CrHrs</th>
                    <th>No. Of Pass</th>
                    <th>No. Of Fail</th>
                    <th>Std GPA</th>
                    <th>Sem GPA</th>
                    <th>Program</th>
                </tr>
                </thead>
                <tbody>
                @if (count($result_sheet))
                    @foreach ( $result_sheet as $key => $val )
                        <tr>
                            <td>{{ ++$key  }}</td>
                            <td>{{$val->student_id}}</td>
                            <td>{{$val->gr_no}}</td>
                            <td>{{$val->student_name  }}</td>
                            <td>{{$val->no_of_subjects != null ? $val->no_of_subjects : ' --' }}</td>
                            <td>{{$val->no_of_credit_hrs != null ? $val->no_of_credit_hrs : ' --'}}</td>
                            <td>{{$val->no_of_pass_subjects != null ? $val->no_of_pass_subjects : ' --'}}</td>
                            <td>{{$val->no_of_fail_subjects != null ? $val->no_of_fail_subjects : ' --'}}</td>
                            <td>{{$val->cgpa != null ? $val->cgpa : ' --'}}</td>
                            <td>{{$val->gpa != null ? $val->gpa : ' --'}}</td>
                            <td>{{$val->program != null ? $val->program : ' --'}}</td>
                        </tr>
                    @endforeach
                @else
                    <div>
                        <h2>No Data Found</h2>
                    </div>
                @endif

                </tbody>
            </table>
        </div>
    </div>

@endsection
@section('script')
    {{--            <script>--}}

    {{--                $(document).on('change', '#search-button', function () {--}}
    {{--                    $.ajax({--}}
    {{--                        type: "POST",--}}
    {{--                        url: '{{route("treatment_get")}}',--}}
    {{--                        data: {treatment_id:treatment_id},--}}
    {{--                        success: function (response) {--}}
    {{--                            var html = '';--}}
    {{--                            // console.log(html);--}}
    {{--                            // console.log(response.data.data.emp_id);--}}
    {{--                            $("#sel_user").empty();--}}
    {{--                            $("#sel_user").append("<option value='0'>- select -</option>");--}}
    {{--                            $.each(response.response.data, function (i, v) {--}}
    {{--                                console.log(v.department_id);--}}
    {{--                                console.log(html);--}}
    {{--                                $("#sel_user").append("<option value='"+v.department_id+"'>"+v.department_name+"</option>");--}}
    {{--                            })--}}
    {{--                        }--}}
    {{--                    });--}}
    {{--                });--}}


    {{--            </script>--}}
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
        $('#loader').hide();
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        function getDept() {
            // console.log();
            $('#program').html('');
            let faculty_id = $('#faculty_id').val();

            $option = '<option selected disabled>-- Select Module --</option>';
            $.ajax({
                type: "POST",
                url: '{{route('getexamdept')}}',
                data: {faculty_id: faculty_id},
                success: function (response) {
                    $('#loader').hide();
                    var html = '';
                    // console.log(html);
                    // console.log(response.data.data.emp_id);
                    $("#department").empty();
                    $("#department").append("<option value=''>- select -</option>");
                    $.each(response.response.data, function (i, v) {
                        console.log(v.offer_id);
                        console.log(html);
                        $("#department").append("<option value='"+v.department_id+"'>"+v.department_name+"</option>");
                    })
                }
            });
        }
        function getPrg() {
            // console.log();
            $('#program').html('');
            let department = $('#department').val();
            console.log(department);
            $option = '<option selected disabled>-- Select Module --</option>';
            $.ajax({
                type: "POST",
                url: '{{route('getexamprg')}}',
                data: {department: department},
                success: function (response) {
                    var html = '';
                    // console.log(html);
                    // console.log(response.data.data.emp_id);
                    $("#programs").empty();
                    $("#programs").append("<option value=''>- select -</option>");
                    $.each(response.response.data, function (i, v) {
                        console.log(v.program_id);
                        console.log(html);
                        $("#programs").append("<option value='"+v.program_id+"'>"+v.program_short_name+"</option>");
                    })
                }
            });
        }
        function getFclty() {
            // console.log();
            $('#programs').html('');
            let faculty_id = $('#programs').val();
            console.log(faculty_id);
            $option = '<option selected disabled>-- Select Module --</option>';
            $.ajax({
                type: "POST",
                url: '{{route('getfacultyprg')}}',
                data: {faculty_id: faculty_id},
                success: function (response) {
                    var html = '';
                    console.log(response);
                    // console.log(response.data.data.emp_id);
                    $("#programs").empty();
                    $("#programs").append("<option value=''>- select -</option>");
                    $.each(response.response.data, function (i, v) {
                        console.log(v.program_id);
                        console.log(html);
                        $("#programs").append("<option value='"+v.program_id+"'>"+v.program_short_name+"</option>");
                    })
                }
            });
        }
        function getexambatch() {
            // console.log();
            let program = $('#programs').val();
            let project_id = $('#project_id').val();
            // console.log(project_id);
            $option = '<option selected disabled>-- Select Module --</option>';
            $.ajax({
                type: "POST",
                url: '{{route('getexambatch')}}',
                data: {program: program,project_id: project_id},
                success: function (response) {
                    var html = '';
                    // console.log(html);
                    // console.log(response.data.data.emp_id);
                    $("#batch").empty();
                    $("#batch").append("<option value=''>- select -</option>");
                    $.each(response.response.data, function (i, v) {
                        console.log(v.program_id);
                        console.log(html);
                        $("#batch").append("<option value='"+v.class_code_id+"'>"+v.class_code+"</option>");
                    })
                }
            });
        }
        function getexamcourse() {
            // console.log();
            let batch = $('#batch').val();

            // console.log(project_id);\
            $.ajax({
                type: "POST",
                url: '{{route('getexamcourse')}}',
                data: {batch: batch},
                success: function (response) {
                    var html = '';
                    // console.log(html);
                    // console.log(response.data.data.emp_id);
                    $("#course").empty();
                    $("#course").append("<option value=''>- select -</option>");
                    $.each(response.response.data, function (i, v) {
                        console.log(v.program_id);
                        console.log(html);
                        $("#course").append("<option value='"+v.course_id+"'>"+v.course_title+"</option>");
                    })
                }
            });
        }
        function GetAmount($obj) {
            // console.log($obj.getAttribute('data-row_id'))
            // var row_id = $obj.getAttribute('data-row_id');
            var treatment_id  =$obj.value;
            console.log(treatment_id)
            $.ajax({
                type: "POST",
                url: '{{route("get_treatment_amount")}}',
                headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
                data: {treatment_id:treatment_id},
                success: function (response) {
                    $("#sel_user").empty();
                    $("#sel_user").append("<option value='0'>- select -</option>");
                    $.each(response.response.data, function (i,v) {
                        console.log(v);
                        console.log('Testing');
                        console.log(v.treatment_id);
                        $("#sel_user").append("<option value='Regular' data-num="+v.regular_rate+" >Regular Rate "+v.regular_rate+"</option>");
                        $("#sel_user").append("<option value='Executive' data-num="+v.executive_rate+">Executive Rate "+v.executive_rate+"</option>");
                        $("#sel_user").append("<option value='Fast Track' data-num="+v.fast_track_rate+">Fast Track Rate "+v.fast_track_rate+"</option>");
                        // $('#amount').val(v.regular_rate);
                        $('#rate').val(v.regular_rate);
                        $('#ratees').val(v.regular_rate);
                        $('#exeec').val(v.executive_rate);
                        $('#fasst').val(v.fasst);
                        // $('#rate').val(v.regular_rate);
                        $('#exec').val(v.fast_track_rate);
                        $('#fast').val(v.fast_track_rate);
                        // calculateRowTotal();

                    })

                    console.log(response.response.data.regular_rate);
                    console.log(response.response);
                }
            });
        }
    </script>
    <script>
        function calculateRateType($obj) {
            var amount = parseInt($('#ratees').val());
            // var percentage = parseInt($('#percentages_' ).val());
            console.log(amount);
            // var amounts =(amount * percentage)/100;
            // var total=amount - amounts;
            // var total_amount = parseFloat(total);
            $('#amount').val(amount);
            // $('#net').val(amount);
            // calculateTotal()
        }
        function calculateExecutiveRateType($obj) {
            var amount = parseInt($('#exeec').val());
            // var percentage = parseInt($('#percentages_' ).val());
            console.log(amount);
            // var amounts =(amount * percentage)/100;
            // var total=amount - amounts;
            // var total_amount = parseFloat(total);
            $('#amount').val(amount);
            // $('#net').val(amount);
            // calculateTotal()
        }
        function calculateFatRateType($obj) {
            var amount = parseInt($('#fasst').val());
            // var percentage = parseInt($('#percentages_' ).val());
            // console.log(amount);
            // var amounts =(amount * percentage)/100;
            // var total=amount - amounts;
            // var total_amount = parseFloat(total);
            $('#amount').val(amount);
            // $('#net').val(amount);
            // calculateTotal()
        }

        function calculateRowTotal($obj) {
            var amount = parseInt($('#t_amount').val());
            var percentage = parseInt($('#discount' ).val());
            var paid = parseInt($('#paid').val());
            console.log(paid);
            var amounts =(amount * percentage)/100;
            var total = amount - amounts;
            var remainings = total - paid;
            console.log(remainings);
            var total_amount = parseFloat(remainings);
            var t_amount= parseFloat(total);
            $('#net').val(t_amount);
            $('#balance').val(total_amount);
            // calculateTotal()

        }

        function calculateFatRateType($obj) {
            var amount = parseInt($('#fasst').val());
            // var percentage = parseInt($('#percentages_' ).val());
            // console.log(amount);
            // var amounts =(amount * percentage)/100;
            // var total=amount - amounts;
            // var total_amount = parseFloat(total);
            $('#amount').val(amount);

            // calculateTotal()
        }

        function calculateTotalAmount($obj) {
            var amount = parseInt($('#amount').val());
            var qty = parseInt($('#qty' ).val());
            // var paid = parseInt($('#paid').val());
            console.log(paid);
            var amounts =(amount * qty);
            // var total = amount - amounts;
            // var remainings = total - paid;
            // console.log(amounts);
            var total_amount = parseFloat(amounts);
            $('#t_amount').val(total_amount);
            // calculateTotal()
            // $('#net').val(total_amount);
        }
        $(document).ready(function () {
            // responsive table

            $('#example23').DataTable({
                responsive: true,
                dom: 'Bfrtip',
                order:[10,'asc'],
                paging: false,
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });
            $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass('btn btn-primary mr-1');
        });
    </script>
@endsection
