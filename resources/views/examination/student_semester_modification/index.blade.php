@extends('layout.main')
@section('title','Student Semester Modification')

@section('main')


    <style>

        .modal-dialog{

            width : 100% !important;

        }
        .custom-margin-btn {
    margin-top: 0px !important;
    margin-bottom: 14px !important;
}


    </style>
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->

    {{--********************************new one *******************************************--}}
    {{--****************************************new one************************************************************************                                --}}
    {{--    <div class="container-fluid">--}}
    <div class="container-fluid" style="background: white;margin-top: -10px;">
        <div class="row page-titles">
            <div class="col-md-5 align-self-center">
                <h4 class="text-themecolor" style="color: darkgreen;" ><b>Student Semester Modification</b></h4>
            </div>
            <div class="col-md-7 align-self-center text-right">
                <div class="d-flex justify-content-end align-items-center">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item active">Student Semester Modification</li>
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

    <div class="row" style="margin-top: 0.5rem;">
        <div class="col-12">
            <div class="card" style="background-color: green">
                <div class="card-body" style="background: white; border-radius: 90px">
                    <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%">
                        <tbody>
                        {{--                        <tr style="border-bottom: 1px solid #CCC;">--}}
                        {{--                            <td>--}}
                        {{--                                <h4 class="card-title heading-blue">Student E-Grade Exam Entry--}}

                        {{--                                </h4>--}}

                        {{--                            </td>--}}
                        {{--                        </tr>--}}
                        <tr style=>
                            <td>
                                <h4 class="card-title heading-blue">Search Student for Exam Modification
                                </h4>
                           
                            </td>
                        </tr>
                        </tbody>
                    </table>
                    {{-- Student Info Form--}}
                    <form action="{{route('student-semester-modification-result')}}" method="get">
                        @csrf
                        <div class="row" style="margin-top: 22px;">
                            <div class="col-md-3">
                                <div class="form-group searchstudentclass">
                                    <input type="text" class="form-control inquiry_id_check keyupupperinput"
                                           id="search_student" name="searchstudents" placeholder="Search Student by ID"
                                           value="{{ isset($student_id) ? $student_id : '' }}" autocomplete="off" pattern="^[0-9-( )]+$">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <button type="submit" name="submitbtn" value="submitbtn" class="btn btn-primary"
                                >Search</button>
                            </div>

                        </div>
                    </form>
                    {{-- Student Info Form--}}

                    {{-- Student Info --}}
                    @if($data != null)
                        <div class="t-Body-title" id="t_Body_title" style="top: 88px;">
                            <div class="t-TabsRegion t-TabsRegion-mod--pill apex-tabs-region js-apex-region"
                                 id="R1570039132247568055">
                                <table width="100%">
                                    <tbody>
                                    <tr>
                                        <td style="width:10%;">
                                            @php
                                                if (isset($student_id)) {
                                                    $student_picture = DB::table('students_pictures')
                                                        ->where('student_id', $student_id)
                                                        ->first();
                                                }
                                            @endphp
                                            @if (isset($student_picture))
                                                <img src="data:image/png;base64,{{ chunk_split(base64_encode($student_picture->pic)) }}"
                                                     height="100" width="100"
                                                     style="border: 4px solid #CCC;-webkit-border-radius: 50%;">
                                            @else
                                                <img style="border: 4px solid #CCC; -moz-border-radius: 4px; -webkit-border-radius: 4px;"
                                                     src="http://cms.hamdard.edu.pk:8080/apex/r/erasoft/700/files/static/v40/blankpic.png"
                                                     height="85" width="85" alt="Student picture is missing"
                                                     title="Pic">
                                            @endif
                                        </td>
                                        <td>
                                            <table>
                                                <tbody>
                                                <tr>
                                                    <td>
                                                        <div align="left" style="color:darkblue; font-size:25px;">
                                                            @if (isset($data->student_name))
                                                                <b>{{ $data->student_name }} S/O
                                                                    {{ $data->father_name }}</b>
                                                        </div>
                                                        @endif
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td style="color:maroon;padding:0px;">
                                                        @php
                                                            if (isset($data->class_code_id)) {
                                                                $get_class_code_data = DB::table('main_class_codes')
                                                                    ->where('class_code_id', $data->class_code_id)
                                                                    ->first();

                                                                if (isset($get_class_code_data)) {
                                                                    $class_code_id = $get_class_code_data->class_code_id;
                                                                    $class_code = $get_class_code_data->class_code;
                                                                    $semester_id = $get_class_code_data->semester_id;
                                                                    $project_id = $get_class_code_data->project_id;
                                                                } else {
                                                                    $class_code = '';
                                                                    $semester_id = '';
                                                                    $class_code_id = '';
                                                                }
                                                                $get_semester = DB::table('semesters')
                                                                    ->where('semester_id', $semester_id)
                                                                    ->first();
                                                                $get_project = DB::table('projects')
                                                                    ->where('project_id', $project_id)
                                                                    ->first();
                                                            }
                                                        @endphp
                                                        <div align="left">
                                                            <b>{{ isset($class_code) ? $class_code : '' }}
                                                                @if (isset($get_semester))
                                                                    ({{ $get_semester->semester_name }})
                                                                @endif

                                                                @php
                                                                    $get_faculty = DB::table('all_student_active_vl')
                                                                        ->where('student_id', $student_id)
                                                                        ->first();
                                                                    if (isset($get_faculty)) {
                                                                        $faculty_id = $get_faculty->faculty_id;
                                                                        $get_faculty_data = DB::table('faculties')
                                                                            ->where('faculty_id', $faculty_id)
                                                                            ->first();
                                                                        $faculty_name = $get_faculty_data->faculty;
                                                                    } else {
                                                                        $faculty_name = '';
                                                                    }

                                                                @endphp

                                                                - {{ isset($class_code_id) ? $class_code_id : '' }} -
                                                                {{ isset($get_project->project) ? $get_project->project : '' }}
                                                                - {{ $faculty_name }}
                                                            </b>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td style="color:maroon;padding:0px;">
                                                        <div align="left">
                                                            <b>{{ isset($data->admission_status) ? $data->admission_status : '' }}
                                                                ({{ isset($data->status) ? $data->status : '' }})
                                                                Hostel
                                                                ({{ isset($data->hostel_status) ? $data->hostel_status : '' }}
                                                                {{ isset($data->hostel_dropped_date) ? date('d-M-Y', strtotime($data->hostel_dropped_date)) : '' }})
                                                                Transport
                                                                ({{ isset($data->transport_status) ? $data->transport_status : '' }}
                                                                {{ isset($data->transport_dropped_date) ? date('d-M-Y', strtotime($data->transport_dropped_date)) : '' }})</b>
                                                        </div>
                                                    </td>
                                                </tr>
                                                </tbody>
                                            </table>
                                        </td>
                                    </tr>
                                    </tbody>
                                </table>

                                <div class="t-TabsRegion-items" style="min-height: 0px;">
                                    <div class="apex-rds-slider">
                                        <div class="apex-rds-hover left" style="display: none;"><a> <span
                                                    class="a-Icon icon-left-chevron"></span> </a></div>
                                        <div class="apex-rds-hover right" style="display: none;"><a> <span
                                                    class="a-Icon icon-right-chevron"></span> </a></div>
                                    </div>
                                    <ul class="t-Tabs t-Tabs--pill a-Tabs" role="tablist"
                                        style="white-space: nowrap; overflow-x: hidden;"></ul>

                                </div>
                            </div>
                        </div>
                        {{-- Student Info --}}
                    @endif
                </div>
            </div>
        </div>
    </div>
    {{-- No Record Error Message --}}
    @if (isset($show_all_view))
        @if ($show_all_view == false && $search_message == false)
            <div class="nostdrecord">
                Student Not Found
            </div>
        @endif
    @endif

    <div class="row">
        <div class="col-md-9">
            @foreach($semester as $sem)
                <div class="card">
                    <div class="card-body" style="background-color: white;">
                        <h3 class="card-title">Semester Wise Result</h3>
                        
                        {{-- <div class="col-md-2 float-right">
                            <button 
                                class="btn btn-danger" 
                                type="button" 
                                data-toggle="modal" 
                                data-target="#extrahostelfeepkgModal">
                                <i class="fa fa-plus-circle"></i> Add New Exam
                            </button>
                        </div> --}}
                        
                        <div class="table-responsive mt-4">
                            <table 
                                id="example23" 
                                class="display nowrap table datatable table-hover table-striped table-bordered" 
                                cellspacing="0" 
                                width="100%">

                                
                                <thead class="thead-dark">
                              
                                    <tr>
                                        <th colspan="10" class="text-center bg-primary text-white">
                                            Semester: {{ $sem->semester }}
                                        </th>
                                    </tr>
                                    <tr>
                                        <th>Course ID</th>
                                        <th>CCode</th>
                                        <th>Course Title</th>
                                        <th>CrHrs</th>
                                        <th>Obt Marks</th>
                                        <th>Total Marks</th>
                                        <th>Grade</th>
                                        <th>GPA</th>
                                        <th>Edit</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($dataset as $row)
                                        @if($sem->semester == $row->semester)
                                            <tr>
                                                <td>{{$row->course_id}}</td>
                                                <td>{{$row->course_code}}</td>
                                                <td>{{$row->course_title}}</td>
                                                <td>{{$row->credit_hrs}}</td>
                                                <td>{{$row->obtained_marks}}</td>
                                                <td>{{$row->total_marks}}</td>
                                                <td>{{$row->grade}}</td>
                                                <td>{{$row->gpa}}</td>
                                                <td>
                                                    <form action="{{ route('edit-semester-modification-result') }}" method="GET" target="_blank">
                                                        @csrf
                                                        <input type="hidden" name="student_id" value="{{ $student_id }}">
                                                        <input type="hidden" name="course_id" value="{{ $row->course_id }}">
                                                        <button type="submit" class="btn btn-warning btn-sm">
                                                            <i class="fa fa-edit"></i> Edit
                                                        </button>
                                                    </form>
                                                </td>
                                                
                                            </tr>
                                        @endif
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="col-md-3">
            @if (isset($show_all_view))
            @if ($show_all_view == true)
            <div class="card">
                <div class="card-body" style="background-color: white;">
                    <h3 class="card-title">Semester Wise GPA</h3>
                    
                    {{-- <div class="col-md-2 float-right">
                        <button 
                            class="btn btn-danger" 
                            type="button" 
                            data-toggle="modal" 
                            data-target="#extrahostelfeepkgModal">
                            <i class="fa fa-plus-circle"></i> Add New Exam
                        </button>
                    </div> --}}
                    
                    <div class="table-responsive mt-4">
                        <table 
                            id="example24" 
                            class="display nowrap table table-hover table-striped table-bordered" 
                            cellspacing="0" 
                            width="100%">

                            
                            <thead class="thead-dark">
                                <tr>
                                    <th>Semester</th>
                                    <th>CrHrs</th>
                                    <th>Semester GPA / Per %</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($semester_wise_cgpa as $row)
                              
                                        <tr>
                                            <td>{{$row->semester}}</td>
                                            <td>{{$row->credit_hrs}}</td>
                                            <td>{{$row->semester_gpa}}</td>
                                        </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            @endif
            @endif

        </div>
    </div>


    {{--************Qualification Model************************************************************--}}
    {{-- <div class="modal fade" id="extrahostelfeepkgModal" tabindex="-1" role="dialog" aria-labelledby="extrahostelfeepkgModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="extrahostelfeepkgModalLabel">Add Exam Data (Course Wise)</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form action="{{ url('add/new/exam/data') }}" method="POST">
                        @csrf
                        <input type="hidden" name="student_id" value="{{ $student_id }}">
    
                        <div class="table-responsive">
                            <table id="tblSaleInvoice" class="table table-striped table-bordered text-center">
                                <thead>
                                    <tr>
                                        <th style="width: 3px;">
                                            <a id="btnAddGrid" title="Add" class="btn btn-success btn-sm" href="javascript:void(0);">Add</a>
                                        </th>
                                        <th style="min-width: 150px;">Course Title</th>
                                        <th style="min-width: 150px;">Offer Type</th>
                                        <th style="min-width: 150px;">Semester ID</th>
                                        <th style="min-width: 150px;">Entry Date</th>
                                        <th style="min-width: 150px;">Exam Date</th>
                                        <th style="min-width: 150px;">Entry User</th>
                                        <th style="min-width: 120px;">Obtained Marks</th>
                                        <th style="min-width: 120px;">Total Marks</th>
                                        <th style="width: 3px;">
                                            <a id="btnAddGrid" title="Add" class="btn btn-success btn-sm" href="javascript:void(0);">Add</a>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr id="grid_row_1" data-row_id="1">
                                        <td>
                                            <a onclick="removeRow(this);" title="Remove" class="btn btn-danger btn-sm" href="javascript:void(0);">Remove</a>
                                        </td>
                                        <td>
                                            <select class="form-control custom-select" required id="course_id_1" name="student_detail[1][course_id]">
                                                <option value="" selected>Select Course</option>
                                                @foreach($courses as $course)
                                                    <option value="{{ $course->course_id }}">{{ $course->course_title }}</option>
                                                @endforeach
                                            </select>
                                        </td>
                                        <td>
                                            <input type="text" class="form-control" name="student_detail[1][offer_type]" id="offer_type_1">
                                        </td>
                                        <td>
                                            <select class="form-control custom-select" required id="semester_id_1" name="student_detail[1][semester_id]">
                                                <option value="" selected>Select Semester</option>
                                                @foreach($semester as $sem)
                                                    <option value="{{ $sem->semester_id }}">{{ $sem->semester }}</option>
                                                @endforeach
                                            </select>
                                        </td>
                                        <td>
                                            <input type="date" class="form-control" name="student_detail[1][entry_date]" id="entry_date_1">
                                        </td>
                                        <td>
                                            <input type="date" class="form-control" name="student_detail[1][exam_date]" id="exam_date_1">
                                        </td>
                                        <td>
                                            <input type="text" class="form-control" readonly name="student_detail[1][entry_user]" id="entry_user_1" value="{{ $id_emp }}">
                                        </td>
                                        <td>
                                            <input type="number" class="form-control" name="student_detail[1][written_test_obt]" id="written_test_obt_1">
                                        </td>
                                        <td>
                                            <input type="number" class="form-control" name="student_detail[1][written_test]" id="written_test_1">
                                        </td>
                                        <td>
                                            <a onclick="removeRow(this);" title="Remove" class="btn btn-danger btn-sm" href="javascript:void(0);">Remove</a>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
    
                        <div class="text-right mt-3">
                            <button type="submit" id="btn_loading" name="submit" class="btn btn-primary">
                                <i class="fa fa-plus-circle"></i> Submit
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div> --}}
    
    {{--*****************************************************************************--}}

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

        // MAterial Date picker
        $('#mdate').bootstrapMaterialDatePicker({weekStart: 0, time: false});
        $('#date-format').bootstrapMaterialDatePicker({format: 'dddd DD MMMM YYYY - HH:mm'});
        $('#min-date').bootstrapMaterialDatePicker({format: 'DD/MM/YYYY HH:mm', minDate: new Date()});

        $(document).ready(function () {

            $('#btn_search_name_1').addClass('custom-margin-btn');

            // responsive table
            $('.datatable').each(function () {
                $(this).DataTable({
                responsive: true,
                dom: 'Bfrtip',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });
        });
            $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass('btn btn-primary mr-1');

            $('#example24').each(function () {
    $(this).DataTable({
        responsive: false,
        dom: 'rtip'
    });

        });

        });

       
        $(document).ready(function () {
            {{--$(".singledate1").datepicker({--}}
            {{--    dateFormat: 'dd-mm-yy',--}}


            {{--}).datepicker("setDate", '<?=$prevous?>');--}}

            {{--$( ".singledate2" ).datepicker({ dateFormat: 'dd-mm-yy' }).datepicker("setDate", '<?=date("d-m-Y")?>');--}}

            $('.singledate1').daterangepicker({

                singleDatePicker: true,
                showDropdowns: true,
                dateFormat: 'mm/dd/yy'

            });


            $('.singledate2').daterangepicker({

                singleDatePicker: true,
                showDropdowns: true
            });


            $('.clockpicker').clockpicker({
                donetext: 'Done',


            }).find('input').change(function () {
                console.log(this.value);
            });

        });


        // $("#btn_loading").on('click',function (){
        //
        //     alert('loading');
        //     $("#summarize_loding").submit();
        //     $("#loading_2").show();
        //
        // })

    </script>
    <script>

        $(document).ready(function () {

            $('.modalbtnstyle').click(function (e) {

                e.preventDefault();

                var offer_no=$(this).attr('data-id');

                var student_id=$('#search_student').val();


                $.ajax({

                    url: "{{ route('studentcenter-studentexam-obe-detail') }}",

                    type: "GET",

                    data: {

                        offer_no: offer_no,

                        student_id: student_id

                    },

                    success: function(data) {

                        $('.attendance_detail_body').empty().append(data.obe_detail_list);

                        $('#AttendancedetailModal').modal('show');

                    }

                })


            });

        });

    </script>
    <script>
        var $grid_row = size = jQuery('#tbl_posts >tbody >tr').length + 2;

        $(document).on('click', '#btnAddGrid', function () {
            $html = '';
            $html += '<tr id="grid_row_' + $grid_row + '" data-row_id="' + $grid_row + '">';
            $html += '<td><a onclick="removeRow(this);" title="Remove" class="btn btn-xs btn-danger" href="javascript:void(0);">Remove</a></td>';
            $html += '</td>';
            $html += '<td style="min-width: 150px;">';
            $html += '<div class="">';
            $html += '<select style="min-width: 150px;" onchange="GetFee(this);" class="form-control" id="course_id_' + $grid_row + '"  data-row_id="' + $grid_row + '"    name="student_detail[' + $grid_row + '][course_id]" required>';
            $html += '<option></option>';
{{--            @foreach($qualif as $qualifs)--}}
{{--            // });--}}
{{--            @endforeach--}}
            @foreach($courses as $accounts)
            {{--<option value="{{$accounts->course_id}}">{{$accounts->course_title}}</option>--}}
            {{--                                                        <option value="{{$accounts->qualification_id}}" {{($accounts->qualification_id == $qualification->qualification_id) ? 'Selected' : ''}}>{{$accounts->qualification}}</option>--}}
                $html += '<option value="{{$accounts->course_id}}">{{$accounts->course_title}} </option>';

            @endforeach


                $html += '</select>';
            $html += '</div>';
            $html += '</td>';
            // $html += '<td>';
            // $html += '<input  style="min-width: 100px;" type="text" class="form-control fPDecimal" name="student_detail[' + $grid_row + '][qualifications]" id="qualifications_' + $grid_row + '" value="" />';
            // $html += '</td>';
            $html += '<td>';
            $html += '<input  style="min-width: 100px;" type="text" class="form-control fPDecimal" name="student_detail[' + $grid_row + '][offer_type]" id="offer_type_' + $grid_row + '" value="" />';
            $html += '</td>';


            $html += '<td style="min-width: 150px;">';
            $html += '<div class="">';
            $html += '<select style="min-width: 150px;" onchange="GetFee(this);" class="form-control" id="semester_id_' + $grid_row + '"  data-row_id="' + $grid_row + '"    name="student_detail[' + $grid_row + '][semester_id]" required>';
            $html += '<option></option>';
{{--            @foreach($subject as $accounts)--}}
{{--            // });--}}
{{--            @endforeach--}}

            @foreach($semester as $accounts)

            {{--<option value="{{$accounts->semester_id}}">{{$accounts->semester}}</option>--}}
            {{--                                                        <option value="{{$accounts->sub_id}}" {{($accounts->sub_id == $qualification->sub_id) ? 'Selected' : ''}}>{{$accounts->sub_name}}</option>--}}
                $html += '<option value="{{$accounts->semester_id}}">{{$accounts->semester}} </option>';

            @endforeach
            $html += '</select>';
            $html += '</div>';
            $html += '</td>';
            $html += '<td>';
            $html += '<input  style="min-width: 100px;" type="date" class="form-control fPDecimal" name="student_detail[' + $grid_row + '][entry_date]" id="entry_date_' + $grid_row + '" value="" />';
            $html += '</td>';
            // $html += '<td>';
            // $html += '<input  style="min-width: 100px;" type="number" class="form-control fPDecimal" name="student_detail[' + $grid_row + '][per]" id="per_' + $grid_row + '" value="" />';
            // $html += '</td>';
            $html += '<td>';
            $html += '<input  style="min-width: 100px;" type="date" class="form-control fPDecimal" name="student_detail[' + $grid_row + '][exam_date]" id="exam_date_' + $grid_row + '" value="" />';
            $html += '</td>';
            $html += '<td>';
            $html += '<input  style="min-width: 100px;" type="text" class="form-control fPDecimal" name="student_detail[' + $grid_row + '][entry_user]" id="entry_user_' + $grid_row + '" value="" />';
            $html += '</td>';
            $html += '<td>';
            $html += '<input  style="min-width: 100px;" type="number" class="form-control fPDecimal" name="student_detail[' + $grid_row + '][written_test_obt]" id="written_test_obt_' + $grid_row + '" value="" />';
            $html += '</td>';
            $html += '<td>';
            $html += '<input  style="min-width: 100px;" type="text" class="form-control fPDecimal" name="student_detail[' + $grid_row + '][written_test]" id="written_test_' + $grid_row + '" value="" />';
            $html += '</td>';

            // $html += '<td>';
            // $html += '<input  style="min-width: 100px;" type="text" class="form-control fPDecimal" name="student_detail[' + $grid_row + '][from_month]" id="from_month_' + $grid_row + '" value="" />';
            // $html += '</td>';

            $html += '<td><a onclick="removeRow(this);" title="Remove" class="btn btn-xs btn-danger" href="javascript:void(0);">Remove</a></td>';
            $html += '</tr>';

            $('#tblSaleInvoice tbody').append($html);
            // setFieldFormat();
            // $('#student_work_' + $grid_row).select2({width: 'resolve'});
            $grid_row++;
        });

        function removeRow($obj) {
            //console.log($obj);
            var $row_id = $($obj).parent().parent().data('row_id');
            $('#grid_row_' + $row_id).remove();
            // calculateTotal();
        }
    </script>
@endsection
