@extends('layout.main')
@section('title','Offered Program Statistics')

@section('main')
<style>
    .modal-lg,
    .modal-xl {
        max-width: 1289px;
    }
    input.select2-search__field {
    width: 100% !important;
}

span.select2.select2-container.select2-container--default.select2-container--focus.select2-container--open.select2-container--above {
    width: 310px !important;
}

span.select2.select2-container.select2-container--default.select2-container--focus.select2-container--below {
    width: 310px !important;!i;!;
}

li.select2-search.select2-search--inline {
    width: 100%;
}

.select2-container {
    width: 310px !important;    
}

ul.select2-selection__rendered .select2-selection__choice {
    background: #000 !important;
    padding: 5px !important;
}


.select2-results__option {
  padding-right: 20px;
  vertical-align: middle;
}
.select2-results__option:before {
  content: "";
  display: inline-block;
  position: relative;
  height: 20px;
  width: 20px;
  border: 2px solid #e9e9e9;
  border-radius: 4px;
  background-color: #fff;
  margin-right: 20px;
  vertical-align: middle;
}
.select2-results__option[aria-selected=true]:before {
  font-family:fontAwesome;
  content: "\f00c";
  color: #fff;
  background-color: #f77750;
  border: 0;
  display: inline-block;
  padding-left: 3px;
}
.select2-container--default .select2-results__option[aria-selected=true] {
	background-color: #fff;
}
.select2-container--default .select2-results__option--highlighted[aria-selected] {
	background-color: #eaeaeb;
	color: #272727;
}
.select2-container--default .select2-selection--multiple {
	margin-bottom: 10px;
}
.select2-container--default.select2-container--open.select2-container--below .select2-selection--multiple {
	border-radius: 4px;
}
.select2-container--default.select2-container--focus .select2-selection--multiple {
	border-color: #f77750;
	border-width: 2px;
}
.select2-container--default .select2-selection--multiple {
	border-width: 2px;
}
.select2-container--open .select2-dropdown--below {
	
	border-radius: 6px;
	box-shadow: 0 0 10px rgba(0,0,0,0.5);

}
.select2-selection .select2-selection--multiple:after {
	content: 'hhghgh';
}
/* select with icons badges single*/
.select-icon .select2-selection__placeholder .badge {
	display: none;
}
.select-icon .placeholder {
	display: none;
}
.select-icon .select2-results__option:before,
.select-icon .select2-results__option[aria-selected=true]:before {
	display: none !important;
	/* content: "" !important; */
}
.select-icon  .select2-search--dropdown {
	display: none;
}
    

span.select2 .selection>span {
    height: unset !important;
}

span.select2-dropdown.select2-dropdown--above {
    width: 468px !important;
}

span.select2-selection.select2-selection--multiple {
    width: 450px !important;
}

th {
    background-color: black !important;
}

td {
    font-size: 16px;
    font-weight: 700;
}
</style>


<div class="container-fluid" style="background: white;margin-top: -10px;">
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor" style="color: darkgreen;"><b>Offered Program Statistics</b></h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('offering-courses') }}">Offering Courses
                        </a></li>
                    <li class="breadcrumb-item active">Offered Program Statistics</li>
                </ol>
            </div>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-12">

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
    <div class="col-md-12">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">{{$getHeader->program}}</h4>
                <h4 class="card-subtitle">{{$getHeader->offer_type}} <code>{{$getHeader->project}}</code> Offer Id: {{ $offerId}}</h4>
            </div>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-2 offset-10 text-right">
                        <a href="{{ url('/get/offered/courses?offer_type='.$getHeader->offer_type.'&project='.$getHeader->project_id.'&faculty='.$getHeader->faculty_id.'&dept=') }}" class="btn btn-secondary">Exit</a>
                    </div>
                </div>
                <ul class="nav nav-tabs customtab2" role="tablist">
                    <li class="nav-item"> <a class="nav-link active" data-toggle="tab" href="#OfferedCourses" role="tab"
                            aria-selected="true"><span class="hidden-sm-up"></span> <span class="hidden-xs-down">Offered
                                Courses</span></a> </li>
                    <li class="nav-item"> <a class="nav-link" data-toggle="tab" href="#OfferedCoursesDetail" role="tab"
                            aria-selected="false"><span class="hidden-sm-up"></span> <span
                                class="hidden-xs-down">Offered Courses Detail</span></a> </li>
                    <li class="nav-item"> <a class="nav-link" data-toggle="tab" href="#SemesterWiseStrength" role="tab"
                            aria-selected="false"><span class="hidden-sm-up"></span> <span
                                class="hidden-xs-down">Semester Wise Strength</span></a> </li>
                    <li class="nav-item"> <a class="nav-link" data-toggle="tab" href="#AddElectiveCourses" role="tab"
                            aria-selected="false"><span class="hidden-sm-up"></span> <span class="hidden-xs-down">Add
                                Elective Courses</span></a> </li>
                    <li class="nav-item"> <a class="nav-link" data-toggle="tab" href="#AddorDuplicateCourse" role="tab"
                            aria-selected="false"><span class="hidden-sm-up"></span> <span class="hidden-xs-down">Add or
                                Duplicate Course</span></a> </li>
                </ul>

                <div class="tab-content">
                    <div class="tab-pane active" id="OfferedCourses" role="tabpanel">
                        <div class="p-20">
                            <h3>Offered Courses</h3>
                            @if(empty($getOfferedCourses))
<a href="{{ url('/batch/course/add') }}/{{ $getHeader->project_id }}/{{ $getHeader->program_id }}/{{ $getHeader->offer_id }}" class="btn btn-clr">Referesh Batch Wise Courses</a>
    @endif
                            <div class="table-responsive">
                                <table class="table color-table primary-table" id="example23">
                                    <thead>
                                        <tr>
                                            <th><input type="checkbox" id="selectAllRows"></th>
                                            <th align="center">Semester</th>
                                            <th align="center">Section</th>
                                            <th align="center">Offer No</th>
                                            <th align="center">Course Id</th>
                                            <th align="center">Course Code</th>
                                            <th>Course Title</th>
                                            <th align="center">Cr Hrs</th>
                                            <th>Teacher</th>
                                            <th>Theory Teacher</th>
                                            <th align="center">Max Capacity</th>
                                            <th align="center">Class Status</th>
                                            <th align="center">Reg Stds</th>
                                            <th align="center">Levels</th>
                                        </tr>
                                    </thead>
                                    <tbody id="content1">
                                        <form method="POST" action="{{ route('delete-selected-course') }}">
                                            @csrf

                                            <div class="row">
                                                <div class="col-md-2 mb-2">
                                                    <label for="">Select Semester</label>
                                                    @php
                                                        $semester_data_list=DB::select("select semester_name,semester_id from semesters
                                                        where semester_id in (select distinct semester_id from course_offering_detail where offer_id='".$offerId."')
                                                        order by semester_name");
                                                    @endphp

                                                    <input type="hidden" id="auto_reg_offer_id" value="{{ $offerId }}">
                                                    <select id="semester_dropd" class="form-control">
                                                        <option value="">Select</option>
                                                        @foreach ($semester_data_list as $item)
                                                        <option value="{{ $item->semester_id }}">{{ $item->semester_name }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="col-md-3">
                                                  
                                            <button style="margin-left: 0.5rem;margin-bottom: 0.5rem;"
                                                class="btn btn-primary" type="submit" name="update"
                                                value="update">Update </button>

                                                @php
                                                    $auto_reg_btn_check=DB::select("select * from course_offering
                                                    where offer_id='".$offerId."'
                                                    and program_id in (select program_id from programs where COURSE_PLAN='Semester Base Plan')");

                                                if ($auto_reg_btn_check != null) {
                                                    $auto_reg_btn=true;
                                                } else {
                                                    $auto_reg_btn=false;
                                                }

                                                @endphp

                                                @if ($auto_reg_btn==true)
                                                <a href="javascript:void(0)" class="btn btn-danger" id="autoRegisterBtn" style="margin-left: 0.5rem;margin-bottom: 0.5rem;">Auto Register Students</a>
                                                @endif
                                                </div>
                                                <div class="col-md-5">

                                                </div>
                                                <div class="col-md-2 text-right">
                                                    <button name="delete"
                                                class="btn btn-danger" type="submit" value="delete" >Delete </button>
                                                </div>
                                            </div>

                                                @foreach( $getOfferedCourses as $key=>$row )
                                            <tr data-semester="{{ $row->semester_id }}">

                                                <td>
                                                    {{-- <input type="checkbox" name="selectedOfferNumberss[{{ $key }}]"
                                                        value="{{ $row->id }}"> --}}
                                                        <input type="checkbox" name="selectedOfferNumberss[{{ $key }}]"
                                                        value="{{ $row->id }}" id="checkbox_{{ $row->offer_no }}">

                                                </td>
                                                <td align="center">{{$row->semester}}</td>
                                                <td align="center">
                                                    <select id="section" name="section[{{ $key }}]" class="section">
                                                        <option value=""></option>
                                                        @foreach( $section as $value )
                                                        <option value="{{$value}}" {{($value==$row->section) ? "Selected" :
                                                            '' }}>{{$value}}</option>
                                                        @endforeach
                                                    </select>
                                                </td>
                                                <td align="center">{{$row->offer_no}}</td>
                                                <td align="center">{{$row->course_id}}</td>
                                                <td align="center">{{$row->course_code}}</td>
                                                <td>{{$row->course}}</td>
                                                <td align="center">{{$row->credit_hrs}}</td>
                                                <td align="" style="width: 100px;"><select
                                                        name="id_teacher[{{ $key }}]" class="select2 select_teacher"
                                                        id="teacher_{{$row->offer_no}}">
                                                        <option value="" selected >Select Teacher</option>

                                                        @foreach($teachers as $item)
                                                        <option value="{{$item->emp_id}}"  @if($item->emp_id ==
                                                            $row->emp_id) selected @endif>{{$item->name}}</option>
                                                        @endforeach
                                                    </select></td>
                                                <td align="center">-</td>
                                                <td align="center"><input type="text"
                                                        name="max_cap[{{ $key }}]" class="max_cap"
                                                        value="{{$row->max_capacity}}"></td>
                                                <td align="center">
                                                    <select id="cStatus" name="cStatus[{{ $key }}]"
                                                        class="cStatus">
                                                        <option value="Running">Running</option>
                                                        <option value="Completed">Completed</option>
                                                    </select>
                                                </td>
                                                <td align="center">
                                                    <a href="javascript:" class="btn btn-success mr-2 reg_stds btn-sm"
                                                        data-toggle="modal" data-target=".bs-example-modal-lg"
                                                        data-offer-no="{{$row->offer_no}}">
                                                        {{$row->reg_stds}}
                                                    </a>
                                                </td>
                                                <td>
                                                    <a href="javascript:" class="btn btn-success mr-2 level_btn btn-sm"
                                                       data-toggle="modal" data-target=".hierarchy_modal"
                                                       data-offer-no="{{$row->offer_no}}">
                                                        Add Level
                                                    </a>
                                                </td>
                                                {{-- <td> --}}
                                                    {{-- <form action="{{route('update-offered-program-statistics')}}"
                                                        method="post">
                                                        @csrf --}}
                                                        <input type="hidden" name="offer_no[{{ $key }}]" value="{{$row->offer_no}}">
                                                        <input type="hidden" name="offer_id[{{ $key }}]" value="{{$offerId}}">

                                                        <input name="row_id[{{ $key }}]" type="hidden" value="{{$row->id}}">
                                                        {{-- <input name="submit" type="submit" class="btn btn-primary"
                                                            value="Update">
                                                    </form> --}}
                                                {{-- </td> --}}
                                            </tr>
                                            @endforeach
                                        </form>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane p-20" id="OfferedCoursesDetail" role="tabpanel">

                        <h3>Offered Courses Detail</h3>
                        <div class="table-responsive">
                            <table class="table color-table primary-table" id="example24">


                                @php
                                $lastSemesterAndClassCode = null;


                                foreach ($getOfferedCoursesDetails as $offering) {
                                $semesterAndClassCode = $offering->semester_and_class_code;

                                // Check if the current value is different from the last value
                                if ($semesterAndClassCode !== $lastSemesterAndClassCode) {
                                echo '<thead>
                                    <tr>
                                        <th>Section</th>
                                        <th>Offer No</th>
                                        <th>Course ID</th>
                                        <th>Course Code</th>
                                        <th>Course</th>
                                        <th>Cr Hrs</th>
                                        <th>Teacher</th>
                                        <th>Theory Teacher</th>
                                        <th>Class Status</th>
                                        <th>Timetable</th>
                                        <th>Max Capacity</th>
                                        <th>Reg Stds</th>
                                    </tr>
                                </thead>
                                <tr>
                                    <td colspan="12" style="font-weight:700">'.$semesterAndClassCode.'</td>
                                </tr>';

                                foreach ($getOfferedCoursesDetails as $row) {
                                if($row->semester_and_class_code == $semesterAndClassCode) {
                                echo '<tr>
                                    <td>'.$row->section.'</td>
                                    <td>
                                        <a href="javascript:" class="btn btn-success mr-2 timetable-btn btn-sm"
                                            data-toggle="modal" data-target=".timetable"
                                            data-offer-no="'.$row->offer_no.'" data-offer-id="'.request('offer_id').'" style="background-color: black;font-size: 21px;">
                                            '.$row->offer_no.'
                                        </a>
                                    </td>
                                    <td>'.$row->course_id.'</td>
                                    <td>'.$row->course_code.'</td>
                                    <td>'.$row->course.'</td>
                                    <td>'.$row->crhrs.'</td>
                                    <td>'.$row->teacher.'</td>
                                    <td>'.$row->thy_teacher.'</td>
                                    <td>'.$row->class_status.'</td>
                                    <td>'.$row->timetable.'</td>
                                    <td>'.$row->max_capacity.'</td>
                                    <td>'.$row->reg.'</td>
                                </tr>';
                                }
                                }

                                }

                                // Update the last displayed value
                                $lastSemesterAndClassCode = $semesterAndClassCode;
                                }
                                @endphp

                            </table>
                        </div>

                    </div>
                    <div class="tab-pane p-20" id="SemesterWiseStrength" role="tabpanel">

                        <h3>Semester Wise Strength</h3>
                        <div class="table-responsive">
                            <table class="table color-table primary-table">
                                <thead>
                                    <tr>
                                        <th align="center">Semester</th>
                                        <th align="center">Batch ID</th>
                                        <th align="center">Batch/Class Code</th>
                                        <th align="center">Active</th>
                                        <th align="center">Nonactive</th>
                                        <th>Total</th>
                                    </tr>
                                </thead>
                                <tbody id="content3">
                                    @php
                                    $totalNonActive = 0;
                                    $totalActive = 0;
                                    $totalTotal = 0;
                                    @endphp
                                    @foreach( $getSemesterWiseStrength as $sws )
                                    <tr>
                                        <td>{{$sws->semester}}</td>
                                        <td>{{$sws->class_code_id}}</td>
                                        <td>{{$sws->class_code}}</td>
                                        <td>{{$sws->active}} @php $totalActive += $sws->active; @endphp</td>
                                        <td>{{$sws->nonactive}} @php $totalNonActive += $sws->nonactive; @endphp</td>
                                        <td>{{$sws->total}} @php $totalTotal += $sws->total; @endphp</td>
                                    </tr>
                                    @endforeach
                                    <tr>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td style="font-weight: 700">{{$totalActive}}</td>
                                        <td style="font-weight: 700">{{$totalNonActive}}</td>
                                        <td style="font-weight: 700">{{$totalTotal}}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                    </div>
                    <div class="tab-pane p-20" id="AddElectiveCourses" role="tabpanel">

                        <h3>Add Elective Courses</h3>

                        no data found

                    </div>
                    <div class="tab-pane p-20" id="AddorDuplicateCourse" role="tabpanel">

                        <div class="row">
                            <div style="border: solid 1px orange;" class="col-md-6">
                                <h3>Duplicate a Course</h3>
                                <hr>

                                <h4>Duplicate a Course Instructions:</h4>
                                <p>Suppose you have already schedule a course, but due the strength issue/Max Capacity
                                    in class, you want that the course is offer again with different timing for the same
                                    or different teacher follow the following steps</p>

                                <ol>
                                    <li>Enter the Course ID in the Course ID to Duplicate Box</li>
                                    <li>Enter the Semester</li>
                                    <li>Press the Add Course Now button</li>
                                    <li>3-You will be switched to Offered courses tab</li>
                                    <li>Set the teacher and time accordingly</li>
                                </ol>

                                <form action="{{url('add/whole/semester/courses')}}" class="form pt-3" method="post"
                                    enctype="multipart/form-data" action="">
                                    @CSRF
                                    <div class="row">
                                        <input type="hidden" name="offer_id" value="{{$offerId}}">
                                        <div class="col-md-4">
                                            <div class="form-group" id="">
                                                <label>Duplicate in Semester</label>
                                                <div class="input-group mb-3">
                                                    <select id="offer_type" name="duplicate_semester"
                                                        class="form-control custom-select" required>
                                                        <option></option>
                                                        @foreach($duplicate_semester as $duplicate_batchs)
                                                        <option value="{{$duplicate_batchs->semester_id}}">
                                                            {{$duplicate_batchs->semester_name}}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label class="control-label">Course ID to Duplicate</label>
                                                <input class="form-control" type="text" id="course_id" name="course_id">
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group" id="">
                                                <label>Duplicate In Batch / Class</label>
                                                <div class="input-group mb-3">
                                                    <select id="faculty" name="duplicate_batch"
                                                        class="form-control custom-select" required>
                                                        <option></option>
                                                        @foreach($duplicate_batch as $duplicate_batchs)
                                                        <option value="{{$duplicate_batchs->class_code_id}}">
                                                            {{$duplicate_batchs->class_code}}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                        </div>

                                    </div>

                                    <button id="addCourseBtn" name="action" type="submit"
                                    class="btn btn-success mr-2" value="add_course">Add Course Now</button>
                                <button id="duplicateCourseBtn" name="action" type="submit"
                                    class="btn btn-success mr-2" value="duplicate_course">Duplicate Whole Semester Courses</button>
                                
                                </form>

                            </div>

                            <div style="border: solid 1px orange;" class="col-md-6">
                                <h3>Add Batch Course</h3>
                                <hr>

                                <h4>Add a Batch Course Instructions:</h4>
                                <p>Suppose due to some reason your current schedule need offering of course from
                                    previous batches, then follow the following instructions</p>

                                <ol>
                                    <li>Select the batch from the batches list</li>
                                    <li>Select the semester from semester list</li>
                                    <li>Select the course from course list</li>
                                    <li>Press the Add course Now Button</li>
                                    <li>You will be switched to Offered courses tab</li>
                                    <li>Set the teacher and time accordingly</li>
                                </ol>

                                <form action="{{route('add-batch-courses')}}" class="form pt-3" method="post"
                                    enctype="multipart/form-data" action="">
                                    @CSRF
                                    <div class="row">
                                        <input type="hidden" name='offer_id' value="{{$offerId}}">
                                        <div class="col-md-6">
                                            <div class="form-group" id="">
                                                <label>Batch / Class</label>
                                                <select id="batch_id" name="batch_id" class="form-control custom-select"
                                                    required>
                                                    <option></option>
                                                    @foreach($batch_id as $duplicate_batchs)
                                                    <option value="{{$duplicate_batchs->class_code_id}}">
                                                        {{$duplicate_batchs->class_code}}</option>
                                                    @endforeach

                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="control-label">Add in Semester</label>
                                                <select id="add_in_sem" name="add_in_sem"
                                                    class="form-control custom-select" required>
                                                    <option></option>

                                                    @foreach($duplicate_semester as $duplicate_batchs)
                                                    <option value="{{$duplicate_batchs->semester_id}}">
                                                        {{$duplicate_batchs->semester_name}}</option>
                                                    @endforeach

                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-md-12">
                                            <div class="form-group" id="">
                                                <label>Course</label>
                                                <div class="input-group mb-3">
                                                    <select id="sem_courses" name="sem_courses[]"
                                                    class="js-select2 form-control" multiple="multiple" required>
                                                        <option value="">Choose a Course</option>

                                                    </select>
                                                </div>
                                            </div>
                                        </div>

                                    </div>

                                    <button id="submitBtn" type="submit" class="btn btn-success mr-2">Add Course
                                        Now</button>
                                </form>
                            </div>
                        </div>

                    </div>
                </div>


            </div>
        </div>
    </div>
</div>

<div class="modal bs-example-modal-lg" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel"
    aria-hidden="true" style="display: none;">
    <div class="modal-dialog modal-lg">


        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="myLargeModalLabel">Registered Student(s)</h4>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
            </div>

            <div class="modal-body">
                <table id="employeeTable"
                    class="display nowrap table table-hover table-striped table-bordered emp_list_tbl"
                    style="width:100%">
                    <!-- <div ></div> -->

                    <thead>
                        <!-- Define your table header columns here -->
                        <th id="tableHeading"></th>
                        <th id="tableHeading1"></th>

                        <tr>
                            <th>Sno</th>
                            {{-- <th >Offer No</th> --}}
                            <th>Student Id</th>
                            <th>Student Name</th>
                            <th>Class Code</th>
                            {{-- <th>Program</th> --}}
                            <th>Amount</th>
                            <th>Section</th>
                            {{-- <th>Course</th> --}}
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Data will be populated here -->
                    </tbody>
                </table>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger waves-effect text-left" data-dismiss="modal">Close</button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>





<div class="modal hierarchy_modal" role="dialog" aria-labelledby="myLargeModalLabel"
     aria-hidden="true" style="display: none;">
    <div class="modal-dialog modal-lg">

        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="myLargeModalLabel">Result Approval Hierarchy</h4>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
            </div>

            <form method="post" action="{{ route('exam-emp-hierarchy-create') }}">
            <div class="modal-body">
                <input type="hidden" name="pageUrl" value="{{Request::fullUrl()}}">
                <input type="hidden" name="offerId" value="{{request('offer_id')}}">
                <input type="hidden" id="offerNo" name="offerNo" value="">
                @CSRF
                <div class="row">
                    <div class="col-sm-4 nopadding">
                        <div class="form-group">
                            <input type="hidden" class="form-control required" value="" id="emp_name" name="hierarchy[1][emp_id]">
                            <input type="text" class="form-control required" value="" id="emp" name="">
                            {{--<select class="select2 custom-select form-control required" id="emp_name" name="hierarchy[1][emp_id]" style="width: 100%">
                                <option value="">--- Choose Employee Name ---</option>
                                @foreach( $all_emp_data as $emp )
                                    <option value="{{$emp->emp_id}}">{{$emp->emp_name}} - {{$emp->emp_id}}</option>
                                @endforeach
                            </select>--}}
                        </div>
                    </div>
                    <div class="col-sm-4 nopadding">
                        <div class="form-group">
                            <select class="select2 custom-select form-control required" id="" name="hierarchy[1][level_id]" style="width: 100%">
                                <option value="">--- Choose Report To ---</option>
                                @foreach( $all_emp_data as $emp )
                                    <option value="{{$emp->emp_id}}">{{$emp->emp_name}} - {{$emp->emp_id}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-sm-4 nopadding">
                        <div class="form-group">
                            <div class="input-group">
                                <input type="text" class="form-control required" value="1" name="hierarchy[1][level_no]" readonly>
                                {{--<select class="select2 custom-select form-control required" id="" name="hierarchy[1][level_no]" style="width: 90%">
                                    <option value="">--- Choose Hierarchy Level ---</option>
                                    <option value="1">1</option>
                                </select>--}}
                                <div class="input-group-append">
                                    <button class="btn btn-success" type="button" onclick="education_fields();"><i class="fa fa-plus"></i></button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div id="education_fields"></div>
                <button id="submitBtn" type="submit" class="btn btn-success mr-2">Submit</button>

            </div>
            </form>

            <div class="modal-footer">
                <button type="button" class="btn btn-danger waves-effect text-left" data-dismiss="modal">Close</button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>







<div class="modal timetable" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true"
    style="display: none;">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="myLargeModalLabel">AddTimeTable</h4>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group" id="">
                            <label>Course ID To Search</label>
                            <div class="input-group mb-3">
                                <select id="offer_no" name="offer_no" class="form-control custom-select">
                                    <option value="">Choose a Course</option>

                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group" id="">
                            <label>Time</label>
                            <div class="input-group mb-3">
                                <input class="form-control" type="text" name="time" id="time"
                                    placeholder="like 12:30 - 14:00">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group" id="">
                            <label>Day</label>
                            <div class="input-group mb-3">
                                <select id="day" name="day" class="form-control custom-select">
                                    <option value="">Choose a Day</option>
                                    <option value="Monday">Monday</option>
                                    <option value="Tuesday">Tuesday</option>
                                    <option value="Wednesday">Wednesday</option>
                                    <option value="Thursday">Thursday</option>
                                    <option value="Friday">Friday</option>
                                    <option value="Saturday">Saturday</option>
                                    <option value="Sunday">Sunday</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group" id="">
                            <label>Room</label>
                            <div class="input-group mb-3">
                                <input class="form-control" type="text" name="room" id="room">
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group" id="">
                            <label>Session IDs</label>
                            <div class="input-group mb-3">
                                <input class="form-control" type="text" name="session" id="session">
                            </div>
                        </div>
                    </div>
                </div>

                <button id="addTimeTableBtn" type="button" class="btn btn-success mr-2">Add Timetable</button>

                <div class="row timetable-body"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger waves-effect text-left" data-dismiss="modal">Close</button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>



@endsection


@section('script')
<script src="{{ asset('public/assets/node_modules/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('public/assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js') }}"></script>

<script src="{{ asset('public/assets/node_modules/sweetalert2/dist/sweetalert2.all.min.js') }}"></script>

<!-- start - This is for export functionality only -->
<script src="https://cdn.datatables.net/buttons/1.5.1/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.flash.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.print.min.js"></script>



<script>
    $("#add_in_sem").on('change', function () {
            var sem_id = this.value;
            var batch_id =$('#batch_id').val();
            var _token = $('meta[name="csrf-token"]').attr('content');

            $.ajax({
                url: "{{ route('get-course-by-semester') }}",
                type: "POST",
                data: {_token:_token,
                    sem_id:sem_id,batch_id:batch_id},
                success: function (data) {
                    console.log(data);
                    $("#sem_courses").html(data);
                }
            });
        });

        $("#faculty").on('change', function () {
            var id = this.value;
            var _token = $('meta[name="csrf-token"]').attr('content');

            $.ajax({
                url: "{{ route('offering-courses-dept') }}",
                type: "POST",
                data: {_token:_token,
                    id:id},
                success: function (data) {
                    $("#dept").html(data);
                }
            });
        });


        $(".reg_stds").on('click', function () {
    var offer_no = $(this).attr('data-offer-no');
    var _token = $('meta[name="csrf-token"]').attr('content');
    // var course = "data-offer-no"; // Replace this with the actual course title

    $.ajax({
        url: "{{ route('std-in-courses') }}",
        type: "POST",
        data: {
            _token: _token,
            offer_no: offer_no
        },
        success: function (data) {
            // Check if DataTable is already initialized
            if ($.fn.DataTable.isDataTable('#employeeTable')) {
                // If DataTable is already initialized, destroy it
                $('#employeeTable').DataTable().destroy();
            }

            // Set the offer_no and course as the headings of the table
            $('#tableHeading').text('Offer No: ' + offer_no);
            $('#tableHeading1').text('Course Title: ' + data.course_title);

            // Initialize the DataTable with the received data
            $('#employeeTable').DataTable({
                responsive: true,
            // order: [[1, 'desc']],
            paging:false,
            'lengthMenu': [[10, 25, 50,100, -1], [10, 25, 50,100, "All"]],
                data: data.result_data,
                columns: [
                    { data: 'sno' },
                    // { data: 'offer_no' },
                    { data: 'student_id' },
                    { data: 'student_name' },
                    { data: 'class_code' },
                    // { data: 'program' },
                    { data: 'amount' },
                    { data: 'section' },
                    // { data: 'course' }
                ],
                dom: 'Bfrtip',
                buttons: [
                    'excel', 'print'
                ]
            });
        }
    });
});






        $(".timetable-btn").on('click', function () {
            var offer_no = $(this).attr('data-offer-no');
            var offer_id = $(this).attr('data-offer-id');
            var _token = $('meta[name="csrf-token"]').attr('content');

            $(".timetable-body").html('<p style="text-align: center"><img src="{{asset('/public/loading_icon/Loading_2.gif')}}" width="50" ></p>');

            $.ajax({
                url: "{{ route('add-timetable') }}",
                type: "POST",
                data: {_token:_token,
                    offer_no:offer_no,
                    offer_id:offer_id},
                success: function (data) {
                    $("#offer_no").html(data[0]);
                    $(".timetable-body").html(data[1]);
                }
            });
        });


        $("#addTimeTableBtn").on('click', function () {
            var offer_no = $("#offer_no").val();
            var time = $("#time").val();
            var day = $("#day").val();
            var room = $("#room").val();
            var session = $("#session").val();
            var _token = $('meta[name="csrf-token"]').attr('content');

            $.ajax({
                url: "{{ route('save-timetable') }}",
                type: "POST",
                data: {_token:_token,
                    offer_no:offer_no,
                    time:time,
                    day:day,
                    room:room,
                    session:session},
                success: function (data) {
                    $(".timetable-body").html(data);
                }
            });
        });
        // $('#example23').DataTable({
        //     responsive: true,
        //     // order: [[1, 'desc']],
        // });

</script>

<script>
     $(document).ready(function () {

        // ================ delete option ==============
        $(document).on('click', '.deleteTimetable', function () {
                var row = $(this).closest('tr');
                var offer_no = row.find('.offer_no').val();
                var id = row.find('.timeTableId').val();

                var url = "{{ route('delete-timetable')}}";

            if (confirm("Are you sure you want to delete this item?")) {
                $.ajax({
                    url: url,
                    type: "GET",
                    data: {
                        "_token": "{{ csrf_token() }}",
                        offer_no: offer_no,
                        id :id

                    },
                    success: function(response) {
                        // Handle success, e.g., refresh the table or show a message
                        // Remove the row from the table
                        $('.timetable-row-' + id).remove();
                    },
                    error: function(xhr) {
                        // Handle error
                        alert("An error occurred while deleting the item.");
                    }
                });
            }
        });

         // ================ edit option ==============
         $(document).on('click', '.editTimetable', function () {
                var row = $(this).closest('tr');
                var offer_no = row.find('.offer_no').val();
                var id = row.find('.timeTableId').val();

                var url = "{{ route('edit-timetable')}}";

            if (confirm("Are you sure you want to delete this item?")) {
                $.ajax({
                    url: url,
                    type: "POST",
                    data: {
                        "_token": "{{ csrf_token() }}",
                        offer_no: offer_no,
                        id :id

                    },
                    success: function(response) {
                        // Handle success, e.g., refresh the table or show a message
                        // Remove the row from the table
                        $('.timetable-row-' + id).remove();
                    },
                    error: function(xhr) {
                        // Handle error
                        alert("An error occurred while deleting the item.");
                    }
                });
            }
        });

        // ==========================
        $(document).on('click', '.editable', function () {
            var currentElement = $(this);
            var originalValue = currentElement.text().trim();
            var inputType = currentElement.data('type');
            var fieldName = currentElement.attr('name');  // Get the field name from the 'name' attribute
            var timetableId = $(this).closest('tr').find('.timeTableId').val(); // Get timetable ID

            if (!currentElement.find('input').length) { // Prevent multiple input fields
                currentElement.html('<input type="' + inputType + '" value="' + originalValue + '" class="form-control">');
                currentElement.find('input').focus().blur(function() {
                    var newValue = $(this).val();
                    currentElement.text(newValue); // Update cell with new value
                    updateTimetableData(timetableId, fieldName, newValue); // Save data via AJAX
                });
            }
        });

    // For select cells
    $(document).on('click', '.selectable', function ()  {
        var currentElement = $(this);
        var originalValue = currentElement.text().trim();
        var fieldName = currentElement.attr('name');  // Get the field name from the 'name' attribute
        var timetableId = $(this).closest('tr').find('.timeTableId').val(); // Get timetable ID

        if (!currentElement.find('select').length) { // Prevent multiple select fields
            var options = '<option value="Monday">Monday</option>' +
                          '<option value="Tuesday">Tuesday</option>' +
                          '<option value="Wednesday">Wednesday</option>' +
                          '<option value="Thursday">Thursday</option>' +
                          '<option value="Friday">Friday</option>' +
                          '<option value="Saturday">Saturday</option>' +
                          '<option value="Sunday">Sunday</option>';

            // Create select element and append options
            var selectElement = $('<select class="form-control">' + options + '</select>');
            currentElement.html(selectElement);
            selectElement.val(originalValue).focus();

            // Listen for change event on the select element
            selectElement.change(function() {
                var newValue = $(this).val();
                currentElement.text(newValue); // Update cell with new value
                updateTimetableData(timetableId, fieldName, newValue); // Save data via AJAX
            });

            // Optionally, if you want to revert changes on blur
            selectElement.blur(function() {
                currentElement.text(originalValue); // Revert back to original value if blurred
            });
        }
    });

    function updateTimetableData(id, field, value) {
        console.log(id, 'assasd',field, value);

        var url = "{{ route('edit-timetable')}}";
        $.ajax({
            url: url,  // Your Laravel route
            method: 'POST',
            data: {
                _token: '{{ csrf_token() }}',  // CSRF token for security
                id: id,
                field: field,
                value: value
            },
            success: function(response) {
                console.log('Data updated successfully');
            },
            error: function(xhr, status, error) {
                console.error('Error updating data:', error);
            }
        });
    }
        // =====================
        $('#semester_dropd').change(function () {
            var selectedSemester = $(this).val();
            if (selectedSemester) {
                filterTableBySemester(selectedSemester);
            } else {
                // Show all rows if no semester selected
                $('#example23 tbody tr').show();
                // $('#example24 tbody tr').show();
            }
        });

        function filterTableBySemester(semesterId) {
            $('#example23 tbody tr').hide(); // Hide all rows
            // $('#example24 tbody tr').hide(); // Hide all rows
            $('#example23 tbody tr[data-semester="' + semesterId + '"]').show(); // Show matching rows         $('#example23 tbody tr').hide(); // Hide all rows
            // $('#example24 tbody tr[data-semester="' + semesterId + '"]').show(); // Show matching rows
        }


        $('#autoRegisterBtn').click(function () {
            var selectedSemester = $('#semester_dropd').val();
            var offerId = $('#auto_reg_offer_id').val();
            // alert(selectedSemester);
            if (!selectedSemester) {
                alert('Please select a semester.');
                return;
            }

            var url = "{{ route('offered-auto-register-courses') }}?semester_id=" + selectedSemester + "&offer_id=" + offerId;
            window.location.href = url;
        });
    });
    document.addEventListener("DOMContentLoaded", function () {
    const selectAllCheckbox = document.getElementById("selectAllRows");
    const rowCheckboxes = document.querySelectorAll("input[name^='selectedOfferNumberss']");

    selectAllCheckbox.addEventListener("change", function () {
        const isChecked = selectAllCheckbox.checked;

        rowCheckboxes.forEach(function (checkbox) {
            checkbox.checked = isChecked;
        });
    });
});




     var row = 1;

     function education_fields() {

         row++;

         var divtest = document.createElement("div");
         divtest.setAttribute("class", "form-group removeclass" + row);
         var rdiv = 'removeclass' + row;
         var _token = $('meta[name="csrf-token"]').attr('content');
         var empName = $('#emp_name').val();
         //divtest.innerHTML = '<div class="row"><div class="col-sm-3 nopadding"><div class="form-group"> <input type="text" class="form-control" id="Schoolname" name="Schoolname[]" value="" placeholder="School name"></div></div><div class="col-sm-3 nopadding"><div class="form-group"> <input type="text" class="form-control" id="Major" name="Major[]" value="" placeholder="Major"></div></div><div class="col-sm-3 nopadding"><div class="form-group"> <input type="text" class="form-control" id="Degree" name="Degree[]" value="" placeholder="Degree"></div></div><div class="col-sm-3 nopadding"><div class="form-group"><div class="input-group"> <select class="form-control" id="educationDate" name="educationDate[]"><option value="">Date</option><option value="2015">2015</option><option value="2016">2016</option><option value="2017">2017</option><option value="2018">2018</option> </select><div class="input-group-append"> <button class="btn btn-danger" type="button" onclick="remove_education_fields(' + room + ');"> <i class="fa fa-minus"></i> </button></div></div></div></div><div class="clear"></div></row>';

         //Ajax Request
         $.ajax({
             url: "{{ route('add-result-hierarchy-row') }}",
             type: "POST",
             data: {_token:_token,
                 row:row,
                 empName:empName},
             success: function (data) {
                 $("#education_fields").append(data);
                 $(".select2").select2();

             }
         });
         //Ajax Request

     }

     function remove_education_fields(rid) {
         $('.removeclass' + rid).remove();
     }


     $(".level_btn").on('click',function (){
         var offer_no = $(this).attr('data-offer-no');

         var teacher = $("#teacher_"+offer_no).val();


         if(teacher == ''){
             Swal.fire({
                 title: "Please Select Teacher First",
                 text: "I will close in 2 seconds.",
                 timer: 2000,
                 showConfirmButton: false
             });

             return false;
         } else {
             var teacherName = $("#teacher_"+offer_no).find('option:selected').text();
         }

         $("#offerNo").val(offer_no);
         $("#emp_name").val(teacher);
         $("#emp").val(teacherName);
     });


</script>


<script>
    // Select only the dropdowns with the 'select_teacher' class
    document.querySelectorAll('.select_teacher').forEach(function(selectElement) {

    // Use select2's custom event for change detection
    $(selectElement).on('select2:select', function(e) {

        console.log('Check select triggered for:', selectElement.id);

        // Find the corresponding key from the select id
        var key = selectElement.id.split('_')[1];  // teacher_{key}
        var checkbox = document.getElementById('checkbox_' + key);

        // Check the checkbox if the corresponding select box is changed
        if (checkbox) {
            checkbox.checked = true;
        } else {
            console.log('Checkbox not found for key:', key);
        }
    });
});


</script>

<script>
$(document).ready(function () {

	$(".js-select2").select2({
			closeOnSelect : false,
			placeholder : "Placeholder",
			allowHtml: true,
			allowClear: true,
			tags: true // создает новые опции на лету
		});
        
});
</script>




@endsection
