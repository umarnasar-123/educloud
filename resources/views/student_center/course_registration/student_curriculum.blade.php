@extends('layout.main')
@section('title', 'Student Curriculum')

@section('main')
    <style>
        b {
            font-weight: 700;
        }

        .color-table.primary-table thead th {
            background-color: #008000;
            color: #fff;
        }

        .std-card {
            color: #01c0c8;
            font-size: 28px;
            font-weight: 400;
        }

        .std-name {
            color: maroon;
            padding: 0px;
            font-size: 16px;
        }
    </style>
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->

    <div class="container-fluid mt-2" style="background-color: white;margin-top: -10px;">
        <div class="row page-titles">
            <div class="col-md-5 align-self-center">
                <h4 class="text-themecolor">Student Curriculum / Approved Course Batch Plan</h4>
            </div>
            <div class="col-md-7 align-self-center text-right">
                <div class="d-flex justify-content-end align-items-center">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item active">Approved Batch Curriculum</li>
                    </ol>
                    {{--                    <button type="button" class="btn btn-info d-none d-lg-block m-l-15"><i class="fa fa-plus-circle"></i> Create New</button> --}}
                </div>
            </div>
        </div>
    </div>
    {{-- ************************olds*************************************** --}}

    {{--        *******************************************************/ --}}



    {{-- ****************************************new one************************************************************************                                --}}
    <div class="row" style="margin-top: 0.5rem;">
        <div class="col-12">
            <div class="card">
                <div class="card-body" style="background: #eeeeee;">
                    <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%">
                        <tbody>
                            <tr style="border-bottom: 1px solid #CCC;">
                                <td>
                                    <h4 class="card-title heading-blue">Student Curriculum
                                    </h4>
                                    <span style="text-align: justify;color: maroon;margin-top: -5px;">Approved Course Batch
                                        Plan</span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                    {{-- Student Info Form --}}
                    <form action="{{ url('studentcenter/student/curriculum_list') }}" method="GET">
                        <div class="row" style="margin-top: 22px;">
                            <div class="col-md-3">
                                <div class="form-group searchstudentclass">
                                    <input type="text" class="form-control inquiry_id_check keyupupperinput"
                                        id="search_student" name="search_student" placeholder="Search Student by ID"
                                        value="{{ isset($student_id) ? $student_id : '' }}" autocomplete="off"
                                        pattern="^[0-9-( )]+$">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <button type="submit" name="submitbtn" value="submitbtn"
                                    class="btn btn-clr">Search</button>
                            </div>

                        </div>
                    </form>
                    {{-- Student Info Form --}}

                    {{-- Student Info --}}
                    @if ($data != null)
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
                                                                <div class="std-card">
                                                                    @if (isset($data->student_name))
                                                                        <b>
                                                                            {{ $data->student_name }}
                                                                            @if ($data->gender == 'Male')
                                                                                S/O {{ $data->father_name }}
                                                                            @elseif($data->gender == 'Female')
                                                                                D/O {{ $data->father_name }}
                                                                            @endif
                                                                        </b>
                                                                    @endif
                                                                </div>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td class="std-name">
                                                                @php
                                                                    if (isset($data->class_code_id)) {
                                                                        $get_class_code_data = DB::table(
                                                                            'main_class_codes',
                                                                        )
                                                                            ->where(
                                                                                'class_code_id',
                                                                                $data->class_code_id,
                                                                            )
                                                                            ->first();

                                                                        if (isset($get_class_code_data)) {
                                                                            $class_code_id =
                                                                                $get_class_code_data->class_code_id;
                                                                            $class_code =
                                                                                $get_class_code_data->class_code;
                                                                            $semester_id =
                                                                                $get_class_code_data->semester_id;
                                                                            $project_id =
                                                                                $get_class_code_data->project_id;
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
                                                                        @else
                                                                        @endif

                                                                        @php
                                                                            $get_faculty = DB::table(
                                                                                'all_student_active_vl',
                                                                            )
                                                                                ->where('student_id', $student_id)
                                                                                ->first();
                                                                            if (isset($get_faculty)) {
                                                                                $faculty_id = $get_faculty->faculty_id;
                                                                                $get_faculty_data = DB::table(
                                                                                    'faculties',
                                                                                )
                                                                                    ->where('faculty_id', $faculty_id)
                                                                                    ->first();
                                                                                $faculty_name =
                                                                                    $get_faculty_data->faculty;
                                                                            } else {
                                                                                $faculty_name = '';
                                                                            }

                                                                        @endphp

                                                                        - {{ isset($class_code_id) ? $class_code_id : '' }}
                                                                        -
                                                                        {{ isset($get_project->project) ? $get_project->project : '' }}
                                                                        - {{ $faculty_name }}
                                                                    </b>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td class="std-name">
                                                                <div align="left">
                                                                    <b>{{ isset($data->admission_status) ? $data->admission_status : '' }}
                                                                        ({{ isset($data->status) ? $data->status : '' }})
                                                                        Hostel
                                                                        ({{ isset($data->hostel_status) ? $data->hostel_status : '' }}
                                                                        {{ isset($data->hostel_dropped_date) ? date('d-M-Y', strtotime($data->hostel_dropped_date)) : '' }})
                                                                        Transport
                                                                        ({{ isset($data->transport_status) ? $data->transport_status : '' }}
                                                                        {{ isset($data->transport_dropped_date) ? date('d-M-Y', strtotime($data->transport_dropped_date)) : '' }})</b>
                                                                    @php
                                                                        // Fetch course offering info
                                                                        $course_offering_info = DB::table(
                                                                            'course_offering',
                                                                        )
                                                                            ->where('project_id', $data->project_id)
                                                                            ->where('program_id', $data->program_id)
                                                                            ->orderby('offer_id', 'desc')
                                                                            ->first();

                                                                        // Check if offer_type exists in freeze_semester_students table
                                                                        $offer_type_exists = DB::table(
                                                                            'freeze_semester_students',
                                                                        )
                                                                            ->where(
                                                                                'offer_type',
                                                                                $course_offering_info->offer_type,
                                                                            )
                                                                            ->where('student_id', $data->student_id)
                                                                            ->exists();
                                                                    @endphp
                                                                    @if ($offer_type_exists)
                                                                        <br> <span
                                                                            style="color: red;font-weight: 600;">Freeze:
                                                                            ({{ $course_offering_info->offer_type }})</span>
                                                                    @endif
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>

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
    {{--                                ******************************************************************* --}}


    <div class="col-md-12">
        <div class="row">
            <div class="col-12">
                @if (session()->has('success'))
                    <div class="alert alert-success">
                        {{ session()->get('success') }}
                    </div>
                @endif

                @if (session()->has('errors'))
                    <div class="alert alert-danger">
                        {{ session()->get('errors') }}
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body" style="background-color: white;">
            <h4 class="card-title"></h4>
            <h6 class="card-subtitle"></h6>
            <div class="table-responsive m-t-40">
                <h3 class="card-title">Approved Batch Curriculum</h3>
                <form action="{{ url('save_std_attendance') }}" method="POST">
                    @csrf
                    <div class="table-responsive">
                        <table class="table primary-table">

                            <?php
                            $all_tot_marks = 0;
                            $all_cr = 0;
                            ?>

                            @if ($semester != null)
                                @foreach ($semester as $val)
                                    <thead class="bg-success text-white">
                                        <tr>
                                            <th>Course ID</th>
                                            <th>Course Code</th>
                                            <th>Course Title</th>
                                            <th>Cr-Hrs</th>
                                            <th>Total Marks</th>
                                            <th>Prerequisite</th>
                                        </tr>
                                    </thead>

                                    <tbody>

                                        <?php
                                        $count = 0;
                                        ?>
                                        <tr style="color: #2587be">
                                            <td><label><b>{{ $val->semester }}</b></label></td>
                                        </tr>
                                        <?php $count++; ?>

                                        <?php
                                        $tot_marks = 0;
                                        $cr = 0;
                                        ?>

                                        @foreach ($course_curriculm as $class_schedules)
                                            @if ($class_schedules->semester == $val->semester)
                                                <tr>
                                                    <td>{{ $class_schedules->course_id }}</td>
                                                    <td>{{ $class_schedules->course_code }}</td>
                                                    <td>{{ $class_schedules->course_title }}</td>
                                                    <?php $cr += $class_schedules->credit_hrs;
                                                    $all_cr += $class_schedules->credit_hrs;
                                                    ?>
                                                    <td>{{ $class_schedules->credit_hrs }}</td>
                                                    <?php
                                                    
                                                    $tot_marks += $class_schedules->total_marks;
                                                    $all_tot_marks += $class_schedules->total_marks;
                                                    
                                                    ?>

                                                    <td>{{ $class_schedules->total_marks }}</td>
                                                    <td>{{ $class_schedules->prereq }}</td>
                                                </tr>
                                            @endif
                                        @endforeach
                                        <tr class="bg-cyan text-white">
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td><b>{{ number_format($cr) }}</>
                                            </td>
                                            <td><b>{{ $tot_marks }}</b></td>
                                            <td></td>
                                        </tr>
                                @endforeach
                                <tr class="bg-dark text-white">
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td><b>{{ $all_cr }}</b></td>
                                    <td></td>
                                    <td></td>
                                </tr>

                                </tbody>
                            @else
                                <h6 style="color:red;">Data Not Found</h6>
                            @endif
                        </table>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-12">
        <div class="card" style="background-color: white;">
            <div class="card-body">
                <h4 class="card-title">Grading Criteria</h4>
                <div class="table-responsive">
                    @if ($grading_criteria != null)
                        <table class="table color-table primary-table">

                            <thead>
                                <tr>
                                    <th>Minimum Marks</th>
                                    <th>Maximum Marks</th>
                                    <th>Grade</th>
                                    <th>GPA</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($grading_criteria as $val)
                                    <tr>

                                        <td>{{ $val->min_grade }}</td>
                                        <td>{{ $val->max_grade }}</td>
                                        <td>{{ $val->grade }}</td>
                                        <td>{{ $val->gpa }}</td>
                                    </tr>
                                @endforeach
                            @else
                                <h6 style="color:red;">Data Not Found</h6>
                    @endif
                    </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{--    ***************************************************************************************************** --}}
@endsection

<?php
$startdate = date('Y/m/d', strtotime('-20 days'));
$prevous = date('Y-m-', strtotime('-1 months', strtotime($startdate))) . '-21';
$end = date('Y-m', strtotime('-0 months', strtotime($startdate))) . '-20';

$todate = date('dd-mm-yy');

?>
@section('script')
    <script src="{{ asset('public/assets/node_modules/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('/public/assets/node_modules/popper/popper.min.js') }}"></script>
    <script src="{{ asset('/public/assets/node_modules/bootstrap/dist/js/bootstrap.min.js') }}"></script>

    <script src="{{ asset('public/assets/node_modules/popper/popper.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/bootstrap/dist/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/clockpicker/dist/jquery-clockpicker.min.js') }}"></script>

    <script src="{{ asset('public/assets/node_modules/icheck/icheck.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/icheck/icheck.init.js') }}"></script>

    <script src="{{ asset('public/assets/node_modules/moment/moment.js') }}"></script>
    <script
        src="{{ asset('public/assets/node_modules/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js') }}">
    </script>
    <!-- Clock Plugin JavaScript -->
    <script src="{{ asset('public/assets/node_modules/clockpicker/dist/jquery-clockpicker.min.js') }}"></script>

    <!-- Date Picker Plugin JavaScript -->
    <script src="{{ asset('public/assets/node_modules/bootstrap-datepicker/bootstrap-datepicker.min.js') }}"></script>
    <!-- Date range Plugin JavaScript -->
    <script src="{{ asset('public/assets/node_modules/timepicker/bootstrap-timepicker.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/bootstrap-daterangepicker/daterangepicker.js') }}"></script>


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
        $('#mdate').bootstrapMaterialDatePicker({
            weekStart: 0,
            time: false
        });
        $('#date-format').bootstrapMaterialDatePicker({
            format: 'dddd DD MMMM YYYY - HH:mm'
        });
        $('#min-date').bootstrapMaterialDatePicker({
            format: 'DD/MM/YYYY HH:mm',
            minDate: new Date()
        });

        $(document).ready(function() {
            $('#example23').DataTable({
                responsive: true,
                dom: 'Bfrtip',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });
            $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass(
                'btn btn-primary mr-1');
        });

        $(document).ready(function() {
            {{-- $(".singledate1").datepicker({ --}}
            {{--    dateFormat: 'dd-mm-yy', --}}


            {{-- }).datepicker("setDate", '<?= $prevous ?>'); --}}

            {{-- $( ".singledate2" ).datepicker({ dateFormat: 'dd-mm-yy' }).datepicker("setDate", '<?= date('d-m-Y') ?>'); --}}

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

            }).find('input').change(function() {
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
