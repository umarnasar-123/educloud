@extends('layout.main')
@section('title',' Edit E-Grade Exam Data')

@section('main')

    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->



    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">Edit E-Grade Exam Data</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                    <li class="breadcrumb-item active">Edit E-Grade Exam Data</li>


                </ol>
            </div>
        </div>
    </div>


    {{--********************************new one *******************************************--}}
    {{--****************************************new one************************************************************************                                --}}
    {{--    <div class="container-fluid">--}}

    <div class="row" style="margin-top: 0.5rem;">
        <div class="col-12">
            <div class="card">
                <div class="card-body" style="background: #eeeeee;">
                    <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%">
                        <tbody>
                        <tr style="border-bottom: 1px solid #CCC;">
                            <td>
                                <h4 class="card-title heading-blue">Search Student
                                </h4>
                                {{--                                <span style="text-align: justify;color: maroon;margin-top: -5px;">View Student Attendance</span>--}}
                            </td>
                        </tr>
                        </tbody>
                    </table>
                    {{-- Student Info Form--}}
                    <form action="{{route('egrade-exam-result')}}" method="get">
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
    {{--                                *******************************************************************--}}

    {{--        *******************************************************--}}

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
                                <h4 class="card-title"></h4>
                                <h6 class="card-subtitle"></h6>
                                <div class="table-responsive m-t-40">
                                    <h1>  Add/Edit Exam Data (Course Wise)</h1>
                                    <form action="{{url('save_std_attendance')}}" method="POST">
                                        @csrf
                                        {{--                                        <input type="hidden" name="searchpatient" value="{{$searchpatient}}">--}}
                                        <div class="col-md-2 float-right">
                                            <a href="{{route('enter-egrade-exam')}}" class="btn btn-success  d-lg-block m-l-15">
                                                <i class="fa fa-plus-circle"></i> Add New</a>
                                        </div>
                                        {{--                                        <input type="hidden" name="searchedclass" value="{{$searchedclass}}">--}}
                                        <table id="example23"
                                               class="display nowrap table table-hover table-striped table-bordered"
                                               cellspacing="0" width="100%">
                                            <thead>

                                            @if( $errors->first('leave_start') )
                                                <div class="text-danger">
                                                    {{ $errors->first('leave_start') }}
                                                </div>
                                    @endif
                                </div>
                            </div>
                            <tr>
                                <th>Semester</th>
                                <th>Course ID</th>
                                <th>CCode</th>
                                <th>Course Title</th>
                                <th>CrHrs</th>
                                <th>Obt Marks</th>
                                <th>Total Marks</th>
                                <th>Grade</th>
                                <th>Edit</th>
                                <th>Occurrence</th>
                            </tr>
                            </thead>

                            <tbody>
                            @foreach($dataset as $key => $row)
                                <tr>
                                    <td>{{$row->semester}}</td>
                                    <td>{{$row->course_id}}</td>
                                    <td>{{$row->course_code}}</td>
                                    <td>{{$row->course_title}}</td>
                                    <td>{{$row->credit_hrs}}</td>
                                    <td>{{$row->obtained_marks}}</td>
                                    <td>{{$row->total_marks}}</td>
                                    <td>{{$row->grade}}</td>
                                    <td>{{$row->edit}}</td>
                                    <td>{{$row->occurrence}}</td>
                                </tr>
                            @endforeach
{{--          Semester	Course ID	CCode	Course Title	CrHrs	Obt Marks	Total Marks	Grade	GPA	Edit	Occurrence                  --}}
{{--  +"semester_id": null
    +"semester": null
    +"course_id": null
    +"course_code": null
    +"course_title": null
    +"credit_hrs": null
    +"obtained_marks": null
    +"total_marks": null
    +"grade": "E"
    +"gpa": null
    +"grade_point": null
    +"edit": "Edit"
    +"occurrence": "0"--}}
                            {{--                            @foreach( $transport as $key => $row )--}}
                            {{--                                <tr>--}}
                            {{--                                    <td>{{\Carbon\Carbon::parse($row->transaction_date)->format('j F, Y')}}</td>--}}
                            {{--                                    <td>{{ $row->transaction_id }}</td>--}}
                            {{--                                    <td>{{ $row->class }}</td>--}}
                            {{--                                    <td>{{ $row->account }}</td>--}}
                            {{--                                    <td>{{ $row->narration }}</td>--}}
                            {{--                                    <td>{{ $row->dr }}</td>--}}
                            {{--                                    <td>{{ $row->cr }}</td>--}}
                            {{--                                    <td>{{ $row->balance }}</td>--}}
                            {{--                                </tr>--}}
                            {{--                            @endforeach--}}
                            {{--@endif--}}


                            </tbody>


                            </table>
                            {{--                                        <input type="submit" class="form-group btn btn-primary" value="Save Attendance">--}}
                            </form>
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

        // MAterial Date picker
        $('#mdate').bootstrapMaterialDatePicker({weekStart: 0, time: false});
        $('#date-format').bootstrapMaterialDatePicker({format: 'dddd DD MMMM YYYY - HH:mm'});
        $('#min-date').bootstrapMaterialDatePicker({format: 'DD/MM/YYYY HH:mm', minDate: new Date()});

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

@endsection
