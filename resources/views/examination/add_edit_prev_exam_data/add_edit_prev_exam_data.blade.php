@extends('layout.main')
@section('title','Enter Previous Exam Data Batch Wise')

@section('main')

    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="container-fluid" style="background: white;margin-top: -10px;">
        <div class="row page-titles">
            <div class="col-md-5 align-self-center">
                <h4 class="text-themecolor" style="color: #008000;font-size:14px;" ><b>Enter Previous Exam Data Batch Wise</b></h4>
            </div>
            <div class="col-md-7 align-self-center text-right">
                <div class="d-flex justify-content-end align-items-center">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item active">Enter Previous Exam Data Batch Wise</li>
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
                        <h4 style="color: #008000;" class="card-title">Enter Previous Exam Data Batch Wise
                        </h4>
                        <hr>
                        <h6 style="color: #9a0c02;" class="card-subtitle">This page is used to add / modify previous batches exam data before computerization.
                          <br>  Recent entry in one day time period is available for updation and deletion.
                        </h6>
                        <hr>
                        <form action="{{url('/add/edit/result')}}" id="" class="validation-wizard wizard-circle" method="post" enctype="multipart/form-data">
                            @csrf
                            <div class="row">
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
                                        <select class="custom-select form-control" onchange="getDept();" name="faculty_id" id="faculty_id">

                                            <option value="">--- Choose ---</option>
                                            @foreach($faculty as $key => $faculties)
                                                <option value="{{$faculties->faculty_id}}">{{$faculties->faculty}}</option>
                                            @endforeach


                                        </select>
                                        {{--                                    <input type="text" style="min-width: 300px;" class="form-control" name="treatment_name" id="treatment_name' + "/>--}}
                                        <div id="searchError" class="alert-danger"></div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="exampleInputEmail1">Department</label>
                                        <select class="custom-select form-control " onchange="getPrg();" name="department" id="department">
                                            <option value="">- Select -</option>

                                        </select>
                                    </div>
                                </div>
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
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="exampleInputEmail1">Courses</label>
                                        <select class="custom-select form-control "  name="course" id="course">
                                            <option value="">- Select -</option>

                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class='input-group' style="margin-top: 30px;">
                                        {{--                                        <input type="hidden" name="summerizeReport" value="summerizeReport">--}}
                                        <button type="submit" id="btn_loading" name="submit" class="btn btn-info mb-2 d-lg-block m-l-15">
                                            <i
                                                class="fa fa-plus-circle"></i>Search
                                        </button>
                                    </div>
                                </div>
                            </div>




                        </form>
                    </div>

                    </div>

                </div>

            </div>
        </div>
    </div>

    <div class="col-lg-12">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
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

                            <div class="card-body">
                                {{--                                <h4 style="color: #008000;" class="card-title">Posted Sheet To Pending Status</h4>--}}
                                <hr>

                                <div class="table-responsive m-t-40">
                                    <h3>Teacher Classes Schedule</h3>
                                    <form action="{{route('add-previous-exam-data')}}" method="POST">
                                        @csrf
                                        {{--                                        <input type="hidden" name="searchpatient" value="{{$searchpatient}}">--}}
                                        {{--                                        <input type="hidden" name="searchedclass" value="{{$searchedclass}}">--}}
                                        <table id="example23"
                                               class="display nowrap table table-hover table-striped table-bordered"
                                               cellspacing="0" width="100%">
                                            <div class="form-group">
                                                <input type="submit" name="submit" style="margin-left: 77.5rem;color: white;background: #FB9678;" class="btn " value="Apply  Changes">
                                            </div>
                                <thead>
                                <tr>
                                    <th>Student Id</th>
                                    <th>Student Name</th>
                                    <th>Offer No</th>
                                    <th>Offer Type</th>
                                    <th>Course Id</th>
                                    <th>Entry User</th>
                                    <th>Entry Date</th>
                                    <th>Exam Date</th>
                                    <th>Obtained Marks</th>
                                    <th>Total</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($queries as $key => $result_sheets)
                                    <tr>
                                        <td><input type="text" name="student_id" class="form-control"  value="{{$result_sheets->student_id}}">  </td>
                                        <td><input type="text" name="student_name"  class="form-control" value="{{$result_sheets->student_name}}">  </td>
                                        <td><input type="text" name="offer_no"  class="form-control" value="{{$result_sheets->offer_no}}">  </td>
                                        <td><input type="text" name="offer_type" class="form-control"  value="{{$result_sheets->offer_type}}">  </td>
                                        <td><input type="text" name="course_id"  class="form-control" value="{{$result_sheets->course_id}}">  </td>
                                        <td><input type="text" name="entry_user"  class="form-control" value="{{$result_sheets->entry_user}}">  </td>
                                        <td><input type="text" name="entry_date" class="form-control"  value="{{$result_sheets->entry_date}}">  </td>
                                        <td><input type="text" name="exam_date"  class="form-control" value="{{$result_sheets->exam_date}}"></td>
{{--                                        <td><a target="_blank" href="{{url('/printt/obe/sheet')}}">OBE Sheet</a></td>--}}
                                        <td><input type="text" name="written_test_obt"  class="form-control" value=" {{$result_sheets->written_test_obt}}"> </td>
                                        <td><input type="text" name="written_test" class="form-control"  value="{{$result_sheets->written_test}}">  </td>

                                    </tr>
                                @endforeach




                                </tbody>


                            </table>
                            {{--                                        <input type="submit" class="form-group btn btn-primary" value="Save Attendance">--}}
                                    </form>

                                </div>

                        </div>


                        {{--                        *******************************Partials Payments******************************************************--}}




                        {{--                       ************************************************************************--}}
                    </div>

                </div>

            </div>

        </div>
    </div>
    </div>
    </div>

@endsection

<?php
$startdate = date('Y/m/d', strtotime('-20 days'));
$prevous = date('Y-m-', strtotime("-1 months", strtotime($startdate))) . '-21';
$end = date('Y-m', strtotime("-0 months", strtotime($startdate))) . '-20';



$todate = date("dd-mm-yy");

//dd($todate);
?>
@section('script')
    <script src="{{asset('public/assets/node_modules/datatables.net/js/jquery.dataTables.min.js')}}"></script>
    <script src="{{asset('public/assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js')}}"></script>
    <script src="{{asset('/public/assets/node_modules/popper/popper.min.js')}}"></script>
    <script src="{{asset('/public/assets/node_modules/bootstrap/dist/js/bootstrap.min.js')}}"></script>


    <script src="{{asset('public/assets/node_modules/popper/popper.min.js')}}"></script>
    <script src="{{asset('public/assets/node_modules/bootstrap/dist/js/bootstrap.min.js')}}"></script>
    <script src="{{asset('public/assets/node_modules/clockpicker/dist/jquery-clockpicker.min.js')}}"></script>

    <script src="{{asset('public/assets/node_modules/icheck/icheck.min.js')}}"></script>
    <script src="{{asset('public/assets/node_modules/icheck/icheck.init.js')}}"></script>

    <script src="{{asset('public/assets/node_modules/moment/moment.js')}}"></script>
    <script
        src="{{asset('public/assets/node_modules/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js')}}"></script>
    <!-- Clock Plugin JavaScript -->
    <script src="{{asset('public/assets/node_modules/clockpicker/dist/jquery-clockpicker.min.js')}}"></script>

    <!-- Date Picker Plugin JavaScript -->
    <script src="{{asset('public/assets/node_modules/bootstrap-datepicker/bootstrap-datepicker.min.js')}}"></script>
    <!-- Date range Plugin JavaScript -->
    <script src="{{asset('public/assets/node_modules/timepicker/bootstrap-timepicker.min.js')}}"></script>
    <script src="{{asset('public/assets/node_modules/bootstrap-daterangepicker/daterangepicker.js')}}"></script>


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
                beforeSend: function () {
                    // $('#partner_id').before('<i id="loader" class="fa fa-refresh fa-spin"></i>');
                    // program-div
                    $('#loader').show();


                },
                complete: function () {



                },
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

        // $('#sel_user').on('change',function(){
        //
        //     var amount = $("#sel_user ").find(":selected").attr('data-num');
        //
        //     $("#amount").val(amount);
        //
        // })
        //
        // $('#search-button').on('change',function(){
        //
        //     $("#amount").val('');
        //
        // })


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
                order:[0,'desc'],
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });
            $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass('btn btn-primary mr-1');
        });
    </script>


@endsection
