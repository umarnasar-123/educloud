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

.courcesoffernostyle{
    font-size: 20px;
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
                                    @php
                                        $base_course_id_list=DB::select("select
(select course_title from courses where course_id=a.course_id) 
||'   CrHrs '||(select credit_hrs from courses where course_id=a.course_id) as course_Title,
course_id
from class_code_semester_courses a
where class_code_id=(select class_code_id from students_enrollment_report where student_id='".$std_id."')
/*and ( semester_id<=(select semester_id from students_enrollment_report where student_id='".$std_id."')
      or semester_id=50 
      or (semester_id>=1 and class_code_id in (select class_code_id from students_enrollment_report where faculty_id=6))
    ) 
and course_id not in (select course_id from students_pass_exams where student_id='".$std_id."')*/
and course_id in (select course_id from courses where total_marks=(select total_marks from courses where course_id='".$data_list[0]->course_id."'))
order by course_title");
// dd($base_course_id_list);
                                    @endphp
                            <form action="{{ route('studentcenter-course-registration-equivalency-store') }}" method="POST">
                                @csrf

                                <input type="hidden" name="student_id" value="{{ encrypt($std_id) }}">
                                <input type="hidden" name="offer_no" value="{{ encrypt($data_list[0]->offer_no) }}">
                                <input type="hidden" name="offer_id" value="{{ encrypt($data_list[0]->offer_id) }}">
                                <input type="hidden" name="to_course_id" value="{{ encrypt($data_list[0]->course_id) }}">
                                <input type="hidden" name="to_course" value="{{ encrypt($data_list[0]->course) }}">
                                <input type="hidden" name="offer_type" value="{{ isset($course_offering_info->offer_type) ? encrypt($course_offering_info->offer_type) : encrypt('') }}">
                            <div class="col-12">
                            <h4 class="card-title">Register Equivalency Course</h4>
                            <hr>
                            <div class="form-group">
                                <label for="">Base Course ID (Approved Curriculum)</label>
                               <select name="base_course_id" class="form-control" required>
                                <option value="">Select</option>
                                @forelse ($base_course_id_list as $item)
                                    <option value="{{ $item->course_id }}">{{ $item->course_title }}</option>
                                @empty
                                    
                                @endforelse
                               </select>
                                {{-- <input type="hidden" name="offer_id" value="{{ isset($course_offering_info->offer_id) ? $course_offering_info->offer_id : '' }}">
                                <input type="hidden" name="project_id" value="{{ $get_class_code_data->project_id  }}">
                                <input type="hidden" name="faculty_id" value="{{ $get_faculty->faculty_id  }}">
                                <input type="hidden" name="mapping_id" value="{{ $get_mapping_id->mapping_id }}">
                                <input type="hidden" name="offer_type" value="{{ isset($course_offering_info->offer_type) ? $course_offering_info->offer_type : '' }}"> --}}
                            </div>  
                            
                        </div>

                        <div class="col-12 courcesoffernostyle">
                            <strong>To Course ID:</strong> 
                                <span style="color: #1976d2"><b>{{ $data_list[0]->course_id }}</b></span>
                        </div>
                        <div class="col-12 courcesoffernostyle">
                            <strong>To Course:</strong> 
                                <span style="color: #1976d2"><b>{{ $data_list[0]->course }}</b></span>
                        </div>
                        <div class="col-12 courcesoffernostyle">
                            <strong>Offer No:</strong> 
                                <span style="color: #1976d2"><b>{{ $data_list[0]->offer_no }}</b></span>
                        </div>
                        <div class="col-12 text-right">
                           <a href="{{ url()->previous() }}" class="btn btn-dark">Exit</a>
                           {{-- <a href="{{ url('/') }}/studentcenter/equivalency/course/registration/store" class="btn btn-primary">Register Course Now</a> --}}
                            <button type="submit" class="btn btn-primary">Register Course Now</button>
                        </div>
                    </form>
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
            });
        </script>
    @endsection
