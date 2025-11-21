@extends('layout.main')
@section('title', 'Student Equivalancy Course Registration')

@section('main')
    <style>
        .myheadingclass {
            font-weight: 600;
            color: #e46a76;
        }

        .heading-blue2 {
            padding-bottom: 5px;
            margin-bottom: 5px;
            color: #c30101;
            font-size: 18px;
            font-weight: bold;
        }

        button:hover {
            text-shadow: none;
            background-color: transparent;
            box-shadow: none;
        }

        .modal-dialog {
            max-width: 500px;
            margin: 35px 382px;
        }

        .modal-content {
            width: 800px;
        }

        .tabcontent {
            display: none;
            padding: 6px 12px;
            border: 1px solid #ccc;
            border-top: none;
        }

        table thead tr th{
            font-size: 13px;
        }

        table tbody tr td{
            font-size: 12px;
        }
        .bestSellerRgt{
  float:left;
  color:#fff;
  background:#f5821e;
  /* padding:4px 30px 3px 10px; */
  /* margin-top:5px; */
  font-size: 10px;
  padding:0px 20px 0px 4px;
  margin-top:0px;
  position:relative;
}
.bestSellerRgt:after{
  content:'';
  width:0;
  height:0;
  top:0;
  position:absolute;
  right:0;
  border-right:13px solid #fff;
  border-top:13px solid transparent;
  border-bottom:13px solid transparent;
}

@import url('https://fonts.googleapis.com/css2?family=Red+Hat+Display:wght@700&display=swap');
 :root {
	 font-family: 'Red Hat Display', sans-serif;
	 --color-foreground: #03a9f3;
	 --color-background: #fdfdfd;
}

 .c-xray {
	 color: var(--color-foreground);
	 position: relative;
	 display: inline-flex;
}
 .c-xray:before {
	 content: attr(data-value);
	 color: var(--color-background);
	 background-color: var(--color-foreground);
	 text-align: center;
	 position: absolute;
	 height: 100%;
	 width: 100%;
	 left: 0;
	 top: 0;
	 animation: xRay 2s ease-in-out forwards infinite;
}
 @keyframes xRay {
	 0% {
		 clip-path: polygon(0 0, 0 100%, 0 100%, 0 0);
	}
	 50% {
		 clip-path: polygon(100% 0, 100% 100%, 0 100%, 0 0);
	}
	 100% {
		 clip-path: polygon(100% 0, 100% 100%, 100% 100%, 100% 0);
	}
}
    </style>
    <div class="container-fluid">
        <div class="row page-titles">
            <div class="col-md-5 align-self-center">
                <h4 class="text-themecolor">Student Equivalancy Course Registration</h4>
            </div>
            <div class="col-md-7 align-self-center text-right">
                <div class="d-flex justify-content-end align-items-center">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item active">Student Equivalancy Course Registration</li>
                    </ol>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">Student Equivalancy Course Registration</h4>
                        <hr>
                        <div class="row">
                            <div class="col-md-1 offset-11 text-right"><a href="{{ url('/studentcenter/course/registration?search_student=') }}{{ isset($student_id) ? $student_id : '' }}&submitbtn=submitbtn" class="btn btn-danger">Back</a></div>

                            <div class="col-md-12">
                               @if (session()->has('success_message'))
                               <div class="alert alert-success alert-dismissible fade show" role="alert">
                                {{ session()->get('success_message') }}
                                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                  </button>
                              </div>
                               @endif

                               @if (session()->has('error_message'))
                                  <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                    {{ session()->get('error_message') }}
                                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                      </button>
                                  </div>
                               @endif
                                
                               {{-- Student Info --}}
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
                                                                    @php
                                                                    // Fetch course offering info
$course_offering_info = DB::table('course_offering')
->where('project_id', $data->project_id)
->where('program_id', $data->program_id)
->orderby('offer_id', 'desc')
->first();

// Check if offer_type exists in freeze_semester_students table
$offer_type_exists = DB::table('freeze_semester_students')
->where('offer_type', $course_offering_info->offer_type)
->where('student_id', $data->student_id)
->exists();
                                                                            @endphp
                                                                            @if($offer_type_exists)
                                                                           <br> <span style="color: red;font-weight: 600;">Freeze: ({{ $course_offering_info->offer_type }})</span>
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
                            </div>
                            @php
                                $std_id = $student_id;
                                // GET Student Info
                                $std_info = DB::table('students_enrollment_report')
                                    ->where('student_id', $std_id)
                                    ->first();
                                // GET Course Offereing Detail
                                // $course_offering_info=DB::table('course_offering')->where('project_id',$std_info->project_id)->where('program_id',$std_info->program_id)->whereDate('reg_start_date','>',date('Y-m-d'))->orderby('offer_id','desc')->first();
                                $course_offering_info = DB::table('course_offering')
                                    ->where('project_id', $std_info->project_id)
                                    ->where('program_id', $std_info->program_id)
                                    ->orderby('offer_id', 'desc')
                                    ->first();
                                // dd($course_offering_info);
                                // Trial
                                $start_time = \Carbon\Carbon::now();
                                $finish_time = \Carbon\Carbon::parse($course_offering_info->reg_end_date);
                                $v_days = $start_time->diffInDays($finish_time, false)+2;
                                
                                // dd($v_days);
                                // Trial
                                $course_registeration_div_show=true;
                                
                            @endphp
                            <div class="col-md-7 text-right">
                                <div class="heading-blue2">

                                    @if (date('Y-m-d', strtotime($course_offering_info->reg_start_date)) > date('Y-m-d'))

                                        @php
                                            $start_time = \Carbon\Carbon::now();
                                            $finish_time = \Carbon\Carbon::parse($course_offering_info->reg_start_date);
                                            $v_days = $start_time->diffInDays($finish_time, false);
                                        @endphp

                                        COURSES REGISTRATION WILL START SOON
                                        '{{ $v_days }}' Days to go for New Courses Registration
                                    @else
                                        @if ($v_days > 0)
                                            COURSES REGISTRATION IS OPEN
                                            '{{ $v_days }}' Days Left to Register New Courses
                                        @else
                                        @php
                                            // $course_registeration_div_show=false;
                                        @endphp
                                            Sorry! Course Registration is Closed.
                                        @endif

                                    @endif

                                    {{-- Sorry! Course Registration is Closed. --}}
                                </div>
                            </div>
                            <div class="col-md-5 text-right"><button style="color: #1976d2;border: none;"
                                    data-toggle="modal" data-target="#course_reg_help_modal"><span
                                        class="t-Icon t-Icon--left fa fa-question-circle" aria-hidden="true"></span> Help / Guidelines</button></div>
                            <div class="col-md-5">
                                <div class="form-group">
                                    <span class="myheadingclass">Offer ID =
                                        {{ isset($course_offering_info->offer_id) ? $course_offering_info->offer_id : '' }}</span>
                                </div>
                            </div>
                            <div class="col-md-5">
                                <div class="form-group">
                                    <span class="myheadingclass">Offer Type =
                                        {{ isset($course_offering_info->offer_type) ? $course_offering_info->offer_type : '' }}</span>
                                </div>
                            </div>
                            <div class="col-md-2">
                                @php
                                    $get_mapping_id=DB::table('programs')->where('program_id',$std_info->program_id)->first();
                                @endphp
                                <span class="myheadingclass">Mapping ID = {{ $get_mapping_id->mapping_id }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <div class="@if($course_registeration_div_show==true) col-6 @else col-12 @endif">
                                <h4 class="card-title">Your Registered Courses</h4>
                                <form action="{{ url('/go/course/registration/delete') }}" method="POST">
                                    @csrf

                                    <input type="hidden" name="student_id" value="{{ isset($student_id) ? $student_id : '' }}">

                                    <div class="row">
                                        <div class="col-md-2">
                                            @if ($course_registeration_div_show==true)
                                            <button type="submit" class="btn btn-danger btn-sm mb-2">Delete</button>
                                            @endif
                                        </div>
                                    </div>
                                <div class="table-responsive ">
                                    <table class="table color-table primary-table">
                                        <thead>
                                            <tr>
                                                @if ($course_registeration_div_show==true)
                                                <th><input type="checkbox" id="selectAllregister_course"
                                                    name="selectAllregister_course"></th>
                                                @endif    
                                                <th>Course Title</th>
                                                <th>CrHrs</th>
                                                <th>Section</th>
                                                <th>Timetable</th>
                                                <th>Amount</th>
                                            </tr>
                                        </thead>

                                        <tbody>
                                            @php
                                                $std_register_courses = DB::table('STUDENT_COURSE_REGISTERATION')
                                                    ->where('student_id', $std_id)
                                                    ->where('offer_id', $course_offering_info->offer_id)
                                                    ->get();
                                                // dd($std_register_courses);
                                                $credit_h_total = 0;
                                                $amount_total = 0;
                                            @endphp

                                                @forelse ($std_register_courses as $key=>$item)
                                                <tr>
                                                    @if ($course_registeration_div_show==true)
                                                    <td> 
                                                        <label>
                                                            <input type="checkbox" name="checked_offer_id[{{ $key }}]" class="record2" value="{{ encrypt($item->offer_id) }}">
                                                        </label>
                                                                    <input type="hidden" name="course_id[{{ $key }}]" value="{{ encrypt($item->course_id) }}">
                                                                    <input type="hidden" name="offer_no[{{ $key }}]" value="{{ encrypt($item->offer_no) }}">
                                                    </td>
                                                    @endif
                                                    <td>
                                                        @php
                                                            $get_course_id = DB::table('course_offering_detail')
                                                                ->where('offer_no', $item->offer_no)
                                                                ->first();
                                                            $get_course_data = DB::table('courses')
                                                                ->where('course_id', $get_course_id->course_id)
                                                                ->first();
                                                        @endphp

                                                        {{ $get_course_data->course_title }}
                                                    </td>
                                                    <td> {{ $get_course_data->credit_hrs }}

                                                    </td>
                                                    <td>
                                                        {{ $get_course_id->section }}
                                                    </td>
                                                    <td>
                                                        @php
                                                            $get_timetable_data = DB::table('course_offering_timetable')
                                                                ->where('offer_no', $item->offer_no)
                                                                ->get();
                                                        @endphp
                                                        @foreach ($get_timetable_data as $data)
                                                            {{ date('D', strtotime($data->day)) }}
                                                            ({{ $data->session_ids }})
                                                            ,
                                                        @endforeach
                                                    </td>
                                                    <td>{{ number_format($item->amount) }}</td>
                                                    @php
                                                        $credit_h_total += $get_course_data->credit_hrs;
                                                        $amount_total += $item->amount;
                                                    @endphp
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="5" style="font-weight: 500">You did not registered any
                                                        course yet</td>
                                                </tr>
                                            @endforelse
                                            
                                            <tr style="font-weight: 600">
                                                @if ($course_registeration_div_show==true)
                                                <td></td>
                                                @endif
                                                <td></td>
                                                <td>{{ $credit_h_total != 0 ? $credit_h_total : '' }}</td>
                                                <td></td>
                                                <td></td>
                                                <td>{{ $amount_total != 0 ? number_format($amount_total) : '' }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </form>                                            
                            </div>

                            <div class="col-6">
                            <h4 class="card-title">Courses that Match</h4>
                            <hr>
                               <div class="form-group">
                                <form action="{{ url('/') }}/studentcenter/course/registration/go/equivalency/course/registration/{{ encrypt($std_id) }}" method="GET">
                                <label for="">Find Course</label>
                                <input type="text" name="find_course" class="form-control" value="{{ isset($find_course) ? $find_course : '' }}">
                                <input type="hidden" name="offer_id" value="{{ isset($course_offering_info->offer_id) ? $course_offering_info->offer_id : '' }}">
                                <input type="hidden" name="project_id" value="{{ $get_class_code_data->project_id  }}">
                                <input type="hidden" name="faculty_id" value="{{ $get_faculty->faculty_id  }}">
                                <input type="hidden" name="mapping_id" value="{{ $get_mapping_id->mapping_id }}">
                                <input type="hidden" name="offer_type" value="{{ isset($course_offering_info->offer_type) ? $course_offering_info->offer_type : '' }}">
                                </form>
                                </div>  
                                @if ($search_data_list != null)
                                <div class="table-responsive ">
                                    <table class="table color-table primary-table">
                                        <thead>
                                            <tr>
                                                <th>Offer No</th>
                                                <th>Course</th>
                                                <th>CrHrs</th>
                                                <th>Teacher</th>
                                                <th>Section</th>
                                                <th>Timetable</th>
                                            </tr>
                                        </thead>

                                        <tbody>
                                            
                                            
                                            @forelse ($search_data_list as $key=>$item)
                                                    <tr>
                                                        <td>
                                                            {{ $item->offer_no }}
                                                        </td>
                                                        <td>
                                                            <div class="bestSellerRgt">{{ $item->program }}</div>
                                                            <br>
                                                        <a href="#" class="course_title_click" data-id="{{ $course_offering_info->offer_id }}" style="color: #006ed0;">{{ $item->course }}</a>    
                                                        <form action="{{ url('/') }}/studentcenter/course/registration/go/equivalency/register/course/now/{{ encrypt($std_id) }}" method="GET" id="course_title_form{{ $course_offering_info->offer_id }}">
                                                            <input type="hidden" name="find_course" value="{{ $item->course }}">
                                                            <input type="hidden" name="offer_id" value="{{ isset($course_offering_info->offer_id) ? $course_offering_info->offer_id : '' }}">
                                                            <input type="hidden" name="project_id" value="{{ $get_class_code_data->project_id  }}">
                                                            <input type="hidden" name="faculty_id" value="{{ $get_faculty->faculty_id  }}">
                                                            <input type="hidden" name="mapping_id" value="{{ $get_mapping_id->mapping_id }}">
                                                            <input type="hidden" name="offer_type" value="{{ isset($course_offering_info->offer_type) ? $course_offering_info->offer_type : '' }}">
                                                            </form>
                                                        </td>
                                                        <td>{{ $item->crhrs }}</td>
                                                        <td>{{ $item->teacher }}</td>
                                                        <td>{{ $item->rseats }}</td>
                                                        <td>
                                                            {{ $item->timetable }}
                                                        </td>
                                                    </tr>

                                            @empty
                                            <tr>
                                                <td colspan="5"> No Record Found</td>
                                            </tr>
                                            @endforelse

                                        </tbody>
                                    </table>
                                </div>      
                                @else
                               
                                <tr>
                                    <td colspan="5"> No Record Found</td>
                                </tr>

                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <!-- Modal -->
        <div class="modal fade" id="course_reg_help_modal" tabindex="-1" role="dialog"
            aria-labelledby="course_reg_help_modalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="course_reg_help_modalLabel" style="font-weight: 600;">Help /
                            Guidelines
                        </h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div style="text-align:justify;color:maroon;font-size:12px;font-weight: 400;">
                            01- First 2-3 days of registration will allows the students to register their regular new
                            courses.<br>
                            02- In first 2-3 days student cannot register failure courses.<br>
                            03- In first 2-3 days the course mapping facility from other discipline will also be not
                            available.<br>
                            04- In first 2-3 days of registration regular pass students take benefit to register their new
                            regular courses on priority basis.<br>
                            05- After 2-3 days mapping and failure courses will show and every student can register courses
                            on
                            first come first serve basis.<br>
                            06- Student having cgpa less than 1.5 cannot register courses online<br>
                            07- Student having cgpa less than 1.5 needs to contact his/her HOD for course
                            registration.<br>
                            08- During add and drop period student can only drop two courses.<br>
                            09- Student cannot register course which Pre Requisite not yet clear.<br>
                            10- Student cannot register courses in same days and time slot.<br>
                            11- Student cannot register more credit hrs than the limit specified.<br>
                            12- Student Cannot register courses after registration end date.<br>
                            13- To Register courses select the check boxes in front of each course and press the "Register
                            Selected Courses Now" button
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>
    @endsection

    @section('script')
        <script>
            $('#class_schedules').show();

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

            $(document).ready(function () {
            $(':checkbox[name=selectAllregister_course]').click(function() {
            $('.record2').prop('checked', this.checked);
            });


            $('.course_title_click').click(function (e) { 
                e.preventDefault();
               var id=$(this).attr('data-id');
            //    alert(id);
               $('#course_title_form'+id).submit();
            });
            });
        </script>
    @endsection
