@extends('layout.main')
@section('title', 'Add Extra Transport Fee Package')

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
            padding: 10px 4px;
            font-size: 0.7rem;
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
            font-size: 0.8rem;
            line-height: 1.6rem;
            padding: 0.1rem 0.6rem;
            font-weight: 500;
        }

        .t-Button:hover {
            text-decoration: underline;
        }

        Button:focus {
            outline: 0 !important;
        }

        .modalbtnstyle,
        .addrowbtn,
        .applychangesbtn,
        .closebtn {
            background: white;
            color: #006ed0;
            border: none;
            font-weight: 600;
            font-size: 0.8rem;
            line-height: 1.6rem;
            padding: 0.8rem 1.2rem;
        }

        .modalbtnstyle:hover {
            text-decoration: underline;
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
        }

        /* Style the buttons inside the tab */
        .tab button {
            background-color: inherit;
            float: left;
            border: none;
            outline: none;
            cursor: pointer;
            padding: 3px 22px;
            transition: 0.3s;
            font-size: 14px;
        }

        /* Change background color of buttons on hover */
        .tab button:hover {
            color: #0076df;
        }

        /* Create an active/current tablink class */
        .tab button.active {
            border-bottom: 2px solid #006ed0;
            background-color: transparent;
            color: #006ed0;
            box-shadow: 0 0 0 1px #0076df inset;
        }

        .tab button.active2 {
            border: none;
            border-bottom: 2px solid #006ed0;
            background-color: transparent;
            color: #006ed0;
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
            width: 98%;
            margin-left: 14px;
            /* margin-bottom: 22px;
            margin-top: 16px; */
        }

        .t-Button--danger {
            color: #f44336 !important;
        }
        .toptableexam{
            margin-top: 16px;
        }
        .secondtableexam{
            margin-bottom: 22px;
        }
    </style>
    <?php
    use Carbon\Carbon;

    ?>
    <div class="container-fluid" style="background-color: white;margin-top: -10px;">
        <div class="row page-titles">
            <div class="col-md-5 align-self-center">
                <h4 class="text-themecolor">Add Extra Transport Fee Package</h4>
            </div>
            <div class="col-md-7 align-self-center text-right">
                <div class="d-flex justify-content-end align-items-center">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{route('issuing-transport-vouchers')}}">Search Student</a></li>
                        <li class="breadcrumb-item active">Add Extra Transport Fee Package</li>
                    </ol>
                    {{--                    <button type="button" class="btn btn-info d-none d-lg-block m-l-15"><i class="fa fa-plus-circle"></i> Create New</button>--}}
                </div>
            </div>
        </div>
    </div>
    {{--********************************new one *******************************************--}}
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
    {{--****************************************new one************************************************************************                                --}}
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body" style="background: #eeeeee;">
                    <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%">
                        <tbody>
                        <tr style="border-bottom: 1px solid #CCC;">
                            <td>
                                <h4 class="card-title heading-blue">Add Extra Transport Fee Package

                                </h4>
                                <span style="text-align: justify;color: maroon;margin-top: -5px;">This page is used to issue a bank voucher to student against his/her outstanding transport fee. You can also issue a voucher in advance.</span>
                            </td>
                        </tr>
                        </tbody>
                    </table>
{{--                     Student Info Form--}}
{{--                                        <form action="{{route('manual-exam-list')}}" method="GET">--}}
{{--                                            <div class="row" style="margin-top: 22px;">--}}
{{--                                                <div class="col-md-3">--}}
{{--                                                    <div class="form-group searchstudentclass">--}}
{{--                                                        <input type="text" class="form-control inquiry_id_check keyupupperinput"--}}
{{--                                                               id="search_student" name="searchstudents" placeholder="Search Student by ID"--}}
{{--                                                               value="{{ isset($student_id) ? $student_id : '' }}" autocomplete="off" pattern="^[0-9-( )]+$">--}}
{{--                                                    </div>--}}
{{--                                                </div>--}}
{{--                                                <div class="col-md-2">--}}
{{--                                                    <button type="submit" name="submitbtn" value="submitbtn" class="btn btn-primary"--}}
{{--                                                    >Search</button>--}}
{{--                                                </div>--}}

{{--                                            </div>--}}
{{--                                        </form>--}}
{{--                     Student Info Form--}}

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
                                                                <b>{{ $data->student_name }} S/D O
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
                                                                @else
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

    {{--                    <h4 class="text-themecolor heading-blue">Student Manual Exam Entry</h4>--}}
    {{--                    <span style="text-align: justify;color: maroon;margin-top: -5px;">This page is used to add student marks--}}
    {{--                        without Offer No. You can not update or delete previous records.<br>--}}
    {{--                        Recent entry in one day time period is available for updation and deletion.<br></span>--}}





{{--  ***********************Body**********************************************************************--}}



{{--************************************************************************************************--}}

{{--    *****************************************************************************************************--}}

    <div class="card card-body" style="margin-top: 1rem;background-color: white;">
        <h4 class="card-title"></h4>
        <h6 class="card-subtitle"></h6>



        {{--************************************Cancel Treatments**************************************************************************--}}
        <form action="{{url('studentcenter/vouchers/extra-transport-package-store')}}" method="POST">
            @csrf
            <div class="row" style="margin-top: 22px;">
                {{--                                <div class="col-md-3">--}}
                {{--                                    <div class="form-group searchstudentclass">--}}
                {{--                                        <input type="text" class="form-control inquiry_id_check keyupupperinput"--}}
                {{--                                               id="search_student" name="searchstudents" placeholder="Search Student by ID"--}}
                {{--                                               value="{{ isset($student_id) ? $student_id : '' }}" autocomplete="off" pattern="^[0-9-( )]+$">--}}
                {{--                                    </div>--}}
                {{--                                </div>--}}
                <?php
                $today_date = Carbon::now();
                ?>
                <input type="hidden" name="student_id" value="{{$student_id}}">


                <div class="col-md-2">
                    <label>Transaction Date</label>
{{--                    <div class="input-group">--}}
                        <input type="text" class="form-control "  name="transaction_date" value="{{$today_date}}">
{{--                        <div class="input-group-append">--}}
{{--                                        <span class="input-group-text">--}}
{{--                                            <span class="ti-calendar"></span>--}}
{{--                                        </span>--}}
{{--                        </div>--}}
{{--                    </div>--}}
                </div>

                <div class="col-md-1">
                    <div class="form-group">
                        <label>Semester</label>
                        {{--                                        <input type="text" class="form-control"  name="course_title" value="">--}}
                        <select class=" custom-select form-control " id="" name="semester" required>

                            {{--                                        <option value="">--- Choose ---</option>--}}
                            @foreach($semester as $class)
                                <?php
                                $semester_name = DB::select("select semester_name,semester_id from semesters where
                                semester_name='" .$class->semester."'")
                                ?>
                                @foreach ($semester_name as $key => $semesters)


                                <option value="{{$semesters->semester_id}}"> {{$semesters->semester_name}}
                                </option>
                            @endforeach
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label>Detail Account</label>
                        {{--                                        <input type="text" class="form-control"  name="course_title" value="">--}}
                        <select class=" custom-select form-control " id="" name="detail_account_id" required>

                            {{--                                        <option value="">--- Choose ---</option>--}}
                            @foreach($detail_account_title as $class)
                                <option value="{{$class->detail_account_id}}"> {{$class->detail_account_title}}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="form-group">
                        <label>Narration</label>
                        <input type="text" class="form-control"  name="narration" value="">
                    </div>
                </div>


                <div class="col-md-1">
                    <div class="form-group">
                        <label>Dr</label>
                        <input type="text" class="form-control"  name="dr" value="">
                    </div>
                </div>
                <div class="col-md-1">
                    <div class="form-group">
                        <label>Cr</label>
                        <input type="text" class="form-control"  name="cr" value="">
                    </div>
                </div>
                <div class="col-md-1">
                    <div class="form-group">
                        <label>Entry User</label>
                        <input type="text" class="form-control" readonly name="emp_id" value="{{$emp_id->emp_id}}">
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="form-group">
                    <label></label>
                    <button type="submit" name="submitbtn"  style="margin-top: 1.5rem;" value="submitbtn" class="btn btn-primary"
                    >Apply Changes</button>
                    </div>
                </div>

            </div>
        </form>

        {{--                        *******************************Partials Payments******************************************************--}}




        {{--                       ************************************************************************--}}
    </div>
{{--    *********************************************************************************************--}}


@endsection

@section('script')

    <script
        src="{{asset('public/assets/node_modules/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js')}}"></script>
    <!-- Clock Plugin JavaScript -->
    <script src="{{asset('public/assets/node_modules/clockpicker/dist/jquery-clockpicker.min.js')}}"></script>

    <!-- Date Picker Plugin JavaScript -->
    <script src="{{asset('public/assets/node_modules/bootstrap-datepicker/bootstrap-datepicker.min.js')}}"></script>
    <!-- Date range Plugin JavaScript -->
    <script src="{{asset('public/assets/node_modules/timepicker/bootstrap-timepicker.min.js')}}"></script>
    <script src="{{asset('public/assets/node_modules/bootstrap-daterangepicker/daterangepicker.js')}}"></script>
    <script>

        // MAterial Date picker
        $('#mdate').bootstrapMaterialDatePicker({weekStart: 0, time: false});
        $('#date-format').bootstrapMaterialDatePicker({format: 'dddd DD MMMM YYYY - HH:mm'});
        $('#min-date').bootstrapMaterialDatePicker({format: 'DD/MM/YYYY HH:mm', minDate: new Date()});


        $(document).ready(function () {
            {{--$(".singledate1").datepicker({--}}
            {{--    dateFormat: 'dd-mm-yy',--}}


            {{--}).datepicker("setDate", '<?=$prevous?>');--}}

            {{--$( ".singledate2" ).datepicker({ dateFormat: 'dd-mm-yy' }).datepicker("setDate", '<?=date("m-d-Y")?>');--}}

            $('.singledate1').daterangepicker({

                singleDatePicker: true,
                showDropdowns: true,
                dateFormat: 'dd-mm-yy'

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





    </script>
    </script>
@endsection
