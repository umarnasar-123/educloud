@extends('layout.main')
@section('title','Summarized Employees Detail Report')

@section('main')

    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">Summarized Employees Detail Report</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Dashboard</a></li>
                    <li class="breadcrumb-item active">Attendance Sheet</li>

                </ol>
            </div>
        </div>
    </div>

    <div class="col-lg-12">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-12">
                        <h4 class="card-title">Summarized Employees Detail Report</h4>
                        <h6 class="card-subtitle">Search Month</h6>
                        <form method="GET" action="">
                            {{--                            <form method="POST" action="{{route('search-attendance-post')}}">--}}
                            {{--                            <input type="hidden" name="id" value="{{$id}}">--}}
                            <div class="row">
                                <div class="col-md-3">
                                    <label>Start Date:</label>
                                    <div class='input-group mb-3'>
                                        <input type='text' class="form-control singledate1" name="start_date"/>
                                        <div class="input-group-append">
                                        <span class="input-group-text">
                                            <span class="ti-calendar"></span>
                                        </span>
                                        </div>
                                        @if( $errors->first('leave_start') )
                                            <div class="text-danger">
                                                {{ $errors->first('leave_start') }}
                                            </div>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <label>End Date:</label>
                                    <div class='input-group mb-3'>
                                        <input type='text' class="form-control singledate2" name="end_date"/>
                                        <div class="input-group-append">
                                        <span class="input-group-text">
                                            <span class="ti-calendar"></span>
                                        </span>
                                        </div>
                                        @if( $errors->first('leave_end') )
                                            <div class="text-danger">
                                                {{ $errors->first('leave_end') }}
                                            </div>
                                        @endif
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <label>Project:</label>
                                    <div class='input-group mb-3'>
                                        <select class="custom-select form-control required" id="project" name="project">
                                            <option value="">--- Choose ---</option>
                                            @foreach ( $projects as $campus )
                                                <option
                                                    value="{{ $campus->project_id }}">{{ $campus->project }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <label>Faculty:</label>
                                    <div class='input-group mb-3'>
                                        <select class=" custom-select form-control required" id="faculty"
                                                name="faculty">
                                            <option value="">--- Choose ---</option>
                                            @foreach ( $faculties as $fac )
                                                <option value="{{ $fac->faculty_id }}">{{ $fac->faculty }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                            </div>

                            <div class="row">

                                <div class="col-md-4">
                                    <label>Department:</label>
                                    <div class='input-group mb-3'>
                                        <select class=" custom-select form-control " id="" name="department">
                                            <option value="">--- Choose ---</option>
                                            @foreach ( $departments as $depart )
                                                <option
                                                    value="{{ $depart->department_id }}">{{ $depart->department_name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <label>Leave Type:</label>
                                    <div class='input-group mb-3'>
                                        <select class=" custom-select form-control " id="" name="leave_type">
                                            <option value="">--- Choose ---
                                            <option value="8">Casual</option>
                                            <option value="2">Earned</option>
{{--                                            @foreach ( $departments as $depart )--}}
{{--                                                <option--}}
{{--                                                    value="{{ $depart->department_id }}">{{ $depart->department_name }}</option>--}}
{{--                                            @endforeach--}}
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class='input-group' style="margin-top: 30px;">
                                        {{--                                        <input type="hidden" name="summerizeReport" value="summerizeReport">--}}
                                        <button type="submit" name="submit" class="btn btn-info mb-2 d-lg-block m-l-15">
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

    <div class="col-lg-12">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-12">

                        <div class="card">

                            <div class="card-body">
                                <h4 class="card-title"></h4>
                                <h6 class="card-subtitle"></h6>
                                <div class="table-responsive m-t-40">
                                    <table id="example23"
                                           class="display nowrap table table-hover table-striped table-bordered"
                                           cellspacing="0" width="100%">
                                        <thead>
                                        <tr>
                                            <th>Emp ID</th>
                                            <th>Emp Name</th>
                                            {{--<th>Designation</th>
                                            <th>Department</th>
                                            <th>Institute</th>
                                            <th>Faculty</th>
                                            <th>Campus</th>--}}
                                            <th>Days Present</th>
                                            <th>Days Absent</th>
                                            <th>Days Off</th>
                                            <th>Holiday</th>
                                            <th>Casual Leaves</th>
                                            <th>Earned Leaves</th>
                                            <th>Short Leaves</th>
                                            <th>Leaves WOP</th>
                                            <th>Study Leave WP</th>
                                            <th>Study Leave WOP</th>
                                            <th>Maternity Leave WP</th>
                                            <th>Maternity Leave WOP</th>
                                            <th>Pending Leaves</th>
                                            <th>Extra Days</th>
                                            <th>Duty Leave</th>
                                            <th>Total Days</th>
                                            <th>Exemption</th>
                                        </tr>
                                        </thead>
                                        <tbody>

                                        <?php


                                        if(isset($_GET['faculty']) && $_GET['department'] == '' && $_GET['leave_type'] == ''){

                                        $emp = DB::table('employees')
                                            ->select('emp_id', 'emp_name', 'emp_status', 'att_exemption')
                                            ->where('PROJECT_ID', '=', $_GET['project'])
                                            ->where('FACULTY_ID', '=', $_GET['faculty'])
                                            ->where('emp_status', '=', 'Active')
                                            ->where('type', '!=', 'Visiting')
                                            ->orderByDesc('emp_id')
                                        ->chunk(1, function ($emp) {
                                        foreach ($emp as $row) {

                                        $emp_id = $row->emp_id;

                                        //$startdate = \Carbon\Carbon::parse(request()->get('start_date'))->format('Y-M-d');
                                        $startdate = date('Y-m-d', strtotime(request()->get('start_date')));
                                        $end = date('Y-m-d', strtotime(request()->get('end_date')));
                                            //$end = \Carbon\Carbon::parse(request()->get('end_date'))->format('Y-M-d');

                                        $otherEnd = date('Y-m-d', strtotime('+1 day', strtotime(request()->get('end_date'))));

                                        $diff = strtotime($end) - strtotime($startdate);
                                        $total_days = $diff / 86400 + 1;
                                        //DB::enableQueryLog();

                                        $getAttendRecords = DB::select(
                                            "select emp_id,emp_name,emp_status,project_id,faculty_id,type,att_exemption,
                           (select count(attendance_status) from employee_attendance_status Where
                           emp_id ='" . $emp_id . "'
                          and attendance_status='Present'
                          and  current_time_in is not null

                          and attendance_status != 'Day Off'
                            and Attend_Date between '$startdate' and '$end') present,

                            (select count(attendance_status) from employee_attendance_status Where
                                   emp_id ='" . $emp_id . "' and  attendance_status='Absent' and
                                  Attend_Date between '$startdate' and '$end') absent,

                            (select count(attendance_status) from employee_attendance_status Where
                                   emp_id ='" . $emp_id . "' and  attendance_status='Day Off' and
                                  Attend_Date between '$startdate' and '$end') day_off,

                            (select count(attendance_status) from employee_attendance_status Where
                                   emp_id ='" . $emp_id . "' and  attendance_status='Holiday' and
                                  Attend_Date between '$startdate' and '$end') holiday,

                            (select count(attendance_status) from employee_attendance_status Where
                                   emp_id ='" . $emp_id . "' and  attendance_status='Casual Leave' and
                                  Attend_Date between '$startdate' and '$end') casual,

                            (select count(attendance_status) from employee_attendance_status Where
                                   emp_id ='" . $emp_id . "' and  attendance_status='Earned Leave' and
                                  Attend_Date between '$startdate' and '$end') earned,

                            (select count(attendance_status) from employee_attendance_status Where
                                   emp_id ='" . $emp_id . "' and  attendance_status='Short Leave' and
                                  Attend_Date between '$startdate' and '$end') short,

                            (select count(attendance_status) from employee_attendance_status Where
                                   emp_id ='" . $emp_id . "' and  attendance_status='Leave WOP' and
                                  Attend_Date between '$startdate' and '$end') leaveWOP,

                            (select count(attendance_status) from employee_attendance_status Where
                                   emp_id ='" . $emp_id . "' and  attendance_status='STUDY LEAVE' and
                                  Attend_Date between '$startdate' and '$end') studyLeaveWP,

                            (select count(attendance_status) from employee_attendance_status Where
                                   emp_id ='" . $emp_id . "' and  attendance_status='Study Leave WOP' and
                                  Attend_Date between '$startdate' and '$end') studyLeaveWOP,

                            (select count(attendance_status) from employee_attendance_status Where
                                   emp_id ='" . $emp_id . "' and  attendance_status='MATERNITY_LEAVE' and
                                  Attend_Date between '$startdate' and '$end') maternityLeaveWP,

                            (select count(attendance_status) from employee_attendance_status Where
                                   emp_id ='" . $emp_id . "' and  attendance_status='Maternity Leave WOP' and
                                  Attend_Date between '$startdate' and '$end') maternityLeaveWOP,

                             (select sum(total_days) AS pending_leaves from employee_leaves Where
                                   emp_id ='" . $emp_id . "' and status='Pending' and
                                  applied_at between '$startdate' and '$otherEnd') pending_leaves,

                                    (select count(extra_days) AS extra_days from employee_attendance_status Where
                                    emp_id ='" . $emp_id . "' and attendance_status='Extra_days' and
                                    Attend_Date between '$startdate' and '$end') extra_days,

                                    (select count(official_duty_leave) from employee_attendance_status Where
                                     emp_id ='" . $emp_id . "' and  attendance_status='OFFICIAL DUTY LEAVE' and
                                    Attend_Date between '$startdate' and '$end') official_duty_leave

                       from employees
                       where
                   emp_id='" . $emp_id . "'
                   and project_id = '" . $_GET['project'] . "'
                   and faculty_id = '" . $_GET['faculty'] . "'
                   and emp_status='Active'
                   and type != 'Visiting' "
                                        );

                                            $absent = DB::select(" select * from employee_attendance_status Where
                                    emp_id ='".$emp_id."' and
                                   Attend_Date between '$startdate' and '$end'");

                                            $absentDayss = 0;
                                            $absentDays = 0;
                                            $holidaySub = 0;

                                            $absentCount = DB::select(" select count(attendance_status) absent  from employee_attendance_status Where
                                    emp_id ='".$emp_id."' and  attendance_status='Absent' and
                                   Attend_Date between '$startdate' and '$end'");

                                            foreach ($absent as $rows){

                                                if($rows->attendance_status == 'Holiday'){

                                                    /*$absentCount = DB::select(" select count(attendance_status) absent  from employee_attendance_status Where
                                                                        emp_id ='".$emp_id."' and  attendance_status='Absent' and
                                                                       Attend_Date between '$prevous' and '$end'");*/

                                                    $prevDate = date('Y-m-d', strtotime("-1 day", strtotime($rows->attend_date)) );
                                                    $preDateChk=DB::table('employee_attendance_status')
                                                        ->select('emp_id','attend_date','attendance_status')
                                                        ->where('emp_id', $emp_id)
                                                        ->where('attend_date', $prevDate)
                                                        ->first();

                                                    $nextDate = date('Y-m-d', strtotime("+1 day", strtotime($rows->attend_date)) );
                                                    $nextDateChk=DB::table('employee_attendance_status')
                                                        ->select('emp_id','attend_date','attendance_status')
                                                        ->where('emp_id', $emp_id)
                                                        ->where('attend_date', $nextDate)
                                                        ->first();

                                                    /*$currentDate = date('Y-m-d', strtotime($rows->attend_date));*/

                                                    if(!empty($preDateChk)) {

                                                        if ($preDateChk->attendance_status == 'Absent' && $nextDateChk->attendance_status == 'Absent') {
                                                            $absentDayss = 1;
                                                            $holidaySub = 1;
                                                        }
                                                        /*else {
                                                            $absentDayss = 0;
                                                        }*/
                                                    }

                                                } else {
                                                    $absentDays = $absentCount[0]->absent + $absentDayss;
                                                }


                                            }

                                           // echo $absent;

                                        ?>

                                        @if( $row->att_exemption == 'Y' )
                                            <tr style="background-color: yellow">
                                            <td>{{$row->emp_id}}</td>
                                            <td>{{$row->emp_name}}</td>
                                            <td>{{$getAttendRecords[0]->present}}</td>
{{--                                            <td>{{$getAttendRecords[0]->absent}}</td>--}}
                                            <td>{{$absentDays}}</td>
                                            <td>{{$getAttendRecords[0]->day_off}}</td>
                                            <td>{{$getAttendRecords[0]->holiday - $holidaySub}}</td>
                                            <td>{{$getAttendRecords[0]->casual}}</td>
                                            <td>{{$getAttendRecords[0]->earned}}</td>
                                            <td>{{$getAttendRecords[0]->short}}</td>
                                            <td>{{$getAttendRecords[0]->leavewop}}</td>
                                            <td>{{$getAttendRecords[0]->studyleavewp}}</td>
                                            <td>{{$getAttendRecords[0]->studyleavewop}}</td>
                                            <td>{{$getAttendRecords[0]->maternityleavewp}}</td>
                                            <td>{{$getAttendRecords[0]->maternityleavewop}}</td>
                                            <td>{{$getAttendRecords[0]->pending_leaves}}</td>
                                            <td>{{$getAttendRecords[0]->extra_days}}</td>
                                            <td>{{$getAttendRecords[0]->official_duty_leave}}</td>
                                            <td>{{$total_days}}</td>
                                                <td>{{$getAttendRecords[0]->att_exemption}}</td>

                                        </tr>
                                        @else
                                            <tr>
                                                <td>{{$row->emp_id}}</td>
                                                <td>{{$row->emp_name}}</td>
                                                <td>{{$getAttendRecords[0]->present}}</td>
{{--                                                <td>{{$getAttendRecords[0]->absent}}</td>--}}
                                                <td>{{$absentDays}}</td>
                                                <td>{{$getAttendRecords[0]->day_off}}</td>
                                                <td>{{$getAttendRecords[0]->holiday - $holidaySub}}</td>
                                                <td>{{$getAttendRecords[0]->casual}}</td>
                                                <td>{{$getAttendRecords[0]->earned}}</td>
                                                <td>{{$getAttendRecords[0]->short}}</td>
                                                <td>{{$getAttendRecords[0]->leavewop}}</td>
                                                <td>{{$getAttendRecords[0]->studyleavewp}}</td>
                                                <td>{{$getAttendRecords[0]->studyleavewop}}</td>
                                                <td>{{$getAttendRecords[0]->maternityleavewp}}</td>
                                                <td>{{$getAttendRecords[0]->maternityleavewop}}</td>
                                                <td>{{$getAttendRecords[0]->pending_leaves}}</td>
                                                <td>{{$getAttendRecords[0]->extra_days}}</td>
                                                <td>{{$getAttendRecords[0]->official_duty_leave}}</td>
                                                <td>{{$total_days}}</td>
                                                <td>{{$getAttendRecords[0]->att_exemption}}</td>
                                            </tr>
                                        @endif

                                        <?php
                                        }
                                        });
                                        }

                                        elseif(isset($_GET['department']) && $_GET['leave_type'] == ''){

//echo 'dept';

                                        $emp = DB::table('employees')
                                            ->select('emp_id', 'emp_name', 'emp_status', 'att_exemption')
                                            ->where('PROJECT_ID', '=', $_GET['project'])
                                            ->where('FACULTY_ID', '=', $_GET['faculty'])
                                            ->where('emp_status', '=', 'Active')
                                            ->where('type', '!=', 'Visiting')
                                            ->where('DEPARTMENT_ID', '=', $_GET['department'])
                                            ->orderByDesc('emp_id')
                                        ->chunk(1, function ($emp) {
                                        foreach ($emp as $row) {

                                            $emp_id = $row->emp_id;
                                            //$startdate = \Carbon\Carbon::parse(request()->get('start_date'))->format('Y-M-d');
                                            $startdate = date('Y-m-d', strtotime(request()->get('start_date')));
                                            $end = date('Y-m-d', strtotime(request()->get('end_date')));
                                            //$end = \Carbon\Carbon::parse(request()->get('end_date'))->format('Y-M-d');

                                            $otherEnd = date('Y-m-d', strtotime('+1 day', strtotime(request()->get('end_date'))));

                                            $diff = strtotime($end) - strtotime($startdate);
                                            $total_days = $diff / 86400 + 1;
                                            //DB::enableQueryLog();

                                            $getAttendRecords = DB::select(
                                                "select emp_id,emp_name,emp_status,project_id,faculty_id,type,att_exemption,
                           (select count(attendance_status) from employee_attendance_status Where
                           emp_id ='" . $emp_id . "'
                          and attendance_status='Present'
                          and  current_time_in is not null

                          and attendance_status != 'Day Off'
                            and Attend_Date between '$startdate' and '$end') present,

                            (select count(attendance_status) from employee_attendance_status Where
                                   emp_id ='" . $emp_id . "' and  attendance_status='Absent' and
                                  Attend_Date between '$startdate' and '$end') absent,

                            (select count(attendance_status) from employee_attendance_status Where
                                   emp_id ='" . $emp_id . "' and  attendance_status='Day Off' and
                                  Attend_Date between '$startdate' and '$end') day_off,

                            (select count(attendance_status) from employee_attendance_status Where
                                   emp_id ='" . $emp_id . "' and  attendance_status='Holiday' and
                                  Attend_Date between '$startdate' and '$end') holiday,

                            (select count(attendance_status) from employee_attendance_status Where
                                   emp_id ='" . $emp_id . "' and  attendance_status='Casual Leave' and
                                  Attend_Date between '$startdate' and '$end') casual,

                            (select count(attendance_status) from employee_attendance_status Where
                                   emp_id ='" . $emp_id . "' and  attendance_status='Earned Leave' and
                                  Attend_Date between '$startdate' and '$end') earned,

                            (select count(attendance_status) from employee_attendance_status Where
                                   emp_id ='" . $emp_id . "' and  attendance_status='Short Leave' and
                                  Attend_Date between '$startdate' and '$end') short,

                            (select count(attendance_status) from employee_attendance_status Where
                                   emp_id ='" . $emp_id . "' and  attendance_status='Leave WOP' and
                                  Attend_Date between '$startdate' and '$end') leaveWOP,

                            (select count(attendance_status) from employee_attendance_status Where
                                   emp_id ='" . $emp_id . "' and  attendance_status='STUDY LEAVE' and
                                  Attend_Date between '$startdate' and '$end') studyLeaveWP,

                            (select count(attendance_status) from employee_attendance_status Where
                                   emp_id ='" . $emp_id . "' and  attendance_status='Study Leave WOP' and
                                  Attend_Date between '$startdate' and '$end') studyLeaveWOP,

                            (select count(attendance_status) from employee_attendance_status Where
                                   emp_id ='" . $emp_id . "' and  attendance_status='MATERNITY_LEAVE' and
                                  Attend_Date between '$startdate' and '$end') maternityLeaveWP,

                            (select count(attendance_status) from employee_attendance_status Where
                                   emp_id ='" . $emp_id . "' and  attendance_status='Maternity Leave WOP' and
                                  Attend_Date between '$startdate' and '$end') maternityLeaveWOP,

                             (select sum(total_days) AS pending_leaves from employee_leaves Where
                                   emp_id ='" . $emp_id . "' and status='Pending' and
                                  applied_at between '$startdate' and '$otherEnd') pending_leaves,

                                    (select count(extra_days) AS extra_days from employee_attendance_status Where
                                    emp_id ='" . $emp_id . "' and attendance_status='Extra_days' and
                                    Attend_Date between '$startdate' and '$end') extra_days,

                                    (select count(official_duty_leave) from employee_attendance_status Where
                                     emp_id ='" . $emp_id . "' and  attendance_status='OFFICIAL DUTY LEAVE' and
                                    Attend_Date between '$startdate' and '$end') official_duty_leave

                       from employees
                       where
                   emp_id='" . $emp_id . "'
                   and project_id = '" . $_GET['project'] . "'
                   and faculty_id = '" . $_GET['faculty'] . "'
                   and emp_status='Active'
                   and type != 'Visiting' "
                                            );


                                            $absent = DB::select(" select * from employee_attendance_status Where
                                    emp_id ='".$emp_id."' and
                                   Attend_Date between '$startdate' and '$end'");

                                            $absentDayss = 0;
                                            $absentDays = 0;
                                            $holidaySub = 0;

                                            $absentCount = DB::select(" select count(attendance_status) absent  from employee_attendance_status Where
                                    emp_id ='".$emp_id."' and  attendance_status='Absent' and
                                   Attend_Date between '$startdate' and '$end'");

                                            foreach ($absent as $rows){

                                                if($rows->attendance_status == 'Holiday'){

                                                    /*$absentCount = DB::select(" select count(attendance_status) absent  from employee_attendance_status Where
                                                                        emp_id ='".$emp_id."' and  attendance_status='Absent' and
                                                                       Attend_Date between '$prevous' and '$end'");*/

                                                    $prevDate = date('Y-m-d', strtotime("-1 day", strtotime($rows->attend_date)) );
                                                    $preDateChk=DB::table('employee_attendance_status')
                                                        ->select('emp_id','attend_date','attendance_status')
                                                        ->where('emp_id', $emp_id)
                                                        ->where('attend_date', $prevDate)
                                                        ->first();

                                                    $nextDate = date('Y-m-d', strtotime("+1 day", strtotime($rows->attend_date)) );
                                                    $nextDateChk=DB::table('employee_attendance_status')
                                                        ->select('emp_id','attend_date','attendance_status')
                                                        ->where('emp_id', $emp_id)
                                                        ->where('attend_date', $nextDate)
                                                        ->first();

                                                    /*$currentDate = date('Y-m-d', strtotime($rows->attend_date));*/


                                                    if(!empty($preDateChk)) {

                                                        if ($preDateChk->attendance_status == 'Absent' && $nextDateChk->attendance_status == 'Absent') {
                                                            //$absentDays = $absentCount[0]->absent + 1;
                                                            $absentDayss = 1;
                                                            $holidaySub = 1;
                                                        }
                                                        /*else {
                                                            //$absentDays = $absentCount[0]->absent;
                                                            $absentDayss = 0;
                                                        }*/

                                                    }

                                                } else {
                                                    $absentDays = $absentCount[0]->absent + $absentDayss;
                                                }
                                            }

                                            //echo $absentDays;

                                            ?>

                                        @if( $row->att_exemption == 'Y' )
                                            <tr style="background-color: yellow">
                                                <td>{{$row->emp_id}}</td>
                                                <td>{{$row->emp_name}}</td>
                                                <td>{{$getAttendRecords[0]->present}}</td>
{{--                                                <td>{{$getAttendRecords[0]->absent}}</td>--}}
                                                <td>{{$absentDays}}</td>
                                                <td>{{$getAttendRecords[0]->day_off}}</td>
                                                <td>{{$getAttendRecords[0]->holiday - $holidaySub}}</td>
                                                <td>{{$getAttendRecords[0]->casual}}</td>
                                                <td>{{$getAttendRecords[0]->earned}}</td>
                                                <td>{{$getAttendRecords[0]->short}}</td>
                                                <td>{{$getAttendRecords[0]->leavewop}}</td>
                                                <td>{{$getAttendRecords[0]->studyleavewp}}</td>
                                                <td>{{$getAttendRecords[0]->studyleavewop}}</td>
                                                <td>{{$getAttendRecords[0]->maternityleavewp}}</td>
                                                <td>{{$getAttendRecords[0]->maternityleavewop}}</td>
                                                <td>{{$getAttendRecords[0]->pending_leaves}}</td>
                                                <td>{{$getAttendRecords[0]->extra_days}}</td>
                                                <td>{{$getAttendRecords[0]->official_duty_leave}}</td>
                                                <td>{{$total_days}}</td>
                                                <td>{{$getAttendRecords[0]->att_exemption}}</td>

                                            </tr>
                                        @else
                                            <tr>
                                                <td>{{$row->emp_id}}</td>
                                                <td>{{$row->emp_name}}</td>
                                                <td>{{$getAttendRecords[0]->present}}</td>
{{--                                                <td>{{$getAttendRecords[0]->absent}}</td>--}}
                                                <td>{{$absentDays}}</td>
                                                <td>{{$getAttendRecords[0]->day_off}}</td>
                                                <td>{{$getAttendRecords[0]->holiday - $holidaySub}}</td>
                                                <td>{{$getAttendRecords[0]->casual}}</td>
                                                <td>{{$getAttendRecords[0]->earned}}</td>
                                                <td>{{$getAttendRecords[0]->short}}</td>
                                                <td>{{$getAttendRecords[0]->leavewop}}</td>
                                                <td>{{$getAttendRecords[0]->studyleavewp}}</td>
                                                <td>{{$getAttendRecords[0]->studyleavewop}}</td>
                                                <td>{{$getAttendRecords[0]->maternityleavewp}}</td>
                                                <td>{{$getAttendRecords[0]->maternityleavewop}}</td>
                                                <td>{{$getAttendRecords[0]->pending_leaves}}</td>
                                                <td>{{$getAttendRecords[0]->extra_days}}</td>
                                                <td>{{$getAttendRecords[0]->official_duty_leave}}</td>
                                                <td>{{$total_days}}</td>
                                                <td>{{$getAttendRecords[0]->att_exemption}}</td>
                                            </tr>
                                        @endif

                                            <?php
                                        }
                                        });
                                        }


                                        elseif(isset($_GET['leave_type'])){

                                        $emp = DB::table('employees')
                                            ->join('employee_leaves', 'employees.emp_id', '=', 'employee_leaves.emp_id')
                                            ->join('hr_leaves', 'employee_leaves.leave_category', '=', 'hr_leaves.leave_id')
                                            ->select('employees.emp_id', 'employees.emp_name', 'employees.emp_status', 'employees.att_exemption')
                                            ->where('employees.PROJECT_ID', '=', $_GET['project'])
                                            ->where('employees.FACULTY_ID', '=', $_GET['faculty'])
                                            ->where('employees.emp_status', '=', 'Active')
                                            ->where('employees.type', '!=', 'Visiting')
                                            ->where('hr_leaves.leave_id', '=', $_GET['leave_type'])
                                            ->orderByDesc('employees.emp_id')
                                        ->chunk(1, function ($emp) {
                                        foreach ($emp as $row) {

                                            $emp_id = $row->emp_id;
                                            //$startdate = \Carbon\Carbon::parse(request()->get('start_date'))->format('Y-M-d');
                                            $startdate = date('Y-m-d', strtotime(request()->get('start_date')));
                                            $end = date('Y-m-d', strtotime(request()->get('end_date')));
                                            //$end = \Carbon\Carbon::parse(request()->get('end_date'))->format('Y-M-d');

                                            $otherEnd = date('Y-m-d', strtotime('+1 day', strtotime(request()->get('end_date'))));

                                            $diff = strtotime($end) - strtotime($startdate);
                                            $total_days = $diff / 86400 + 1;
                                            //DB::enableQueryLog();

                                            $getAttendRecords = DB::select(
                                                "select emp_id,emp_name,emp_status,project_id,faculty_id,type,att_exemption,
                           (select count(attendance_status) from employee_attendance_status Where
                           emp_id ='" . $emp_id . "'
                          and attendance_status='Present'
                          and  current_time_in is not null

                          and attendance_status != 'Day Off'
                            and Attend_Date between '$startdate' and '$end') present,

                            (select count(attendance_status) from employee_attendance_status Where
                                   emp_id ='" . $emp_id . "' and  attendance_status='Absent' and
                                  Attend_Date between '$startdate' and '$end') absent,

                            (select count(attendance_status) from employee_attendance_status Where
                                   emp_id ='" . $emp_id . "' and  attendance_status='Day Off' and
                                  Attend_Date between '$startdate' and '$end') day_off,

                            (select count(attendance_status) from employee_attendance_status Where
                                   emp_id ='" . $emp_id . "' and  attendance_status='Holiday' and
                                  Attend_Date between '$startdate' and '$end') holiday,

                            (select count(attendance_status) from employee_attendance_status Where
                                   emp_id ='" . $emp_id . "' and  attendance_status='Casual Leave' and
                                  Attend_Date between '$startdate' and '$end') casual,

                            (select count(attendance_status) from employee_attendance_status Where
                                   emp_id ='" . $emp_id . "' and  attendance_status='Earned Leave' and
                                  Attend_Date between '$startdate' and '$end') earned,

                            (select count(attendance_status) from employee_attendance_status Where
                                   emp_id ='" . $emp_id . "' and  attendance_status='Short Leave' and
                                  Attend_Date between '$startdate' and '$end') short,

                            (select count(attendance_status) from employee_attendance_status Where
                                   emp_id ='" . $emp_id . "' and  attendance_status='Leave WOP' and
                                  Attend_Date between '$startdate' and '$end') leaveWOP,

                            (select count(attendance_status) from employee_attendance_status Where
                                   emp_id ='" . $emp_id . "' and  attendance_status='STUDY LEAVE' and
                                  Attend_Date between '$startdate' and '$end') studyLeaveWP,

                            (select count(attendance_status) from employee_attendance_status Where
                                   emp_id ='" . $emp_id . "' and  attendance_status='Study Leave WOP' and
                                  Attend_Date between '$startdate' and '$end') studyLeaveWOP,

                            (select count(attendance_status) from employee_attendance_status Where
                                   emp_id ='" . $emp_id . "' and  attendance_status='MATERNITY_LEAVE' and
                                  Attend_Date between '$startdate' and '$end') maternityLeaveWP,

                            (select count(attendance_status) from employee_attendance_status Where
                                   emp_id ='" . $emp_id . "' and  attendance_status='Maternity Leave WOP' and
                                  Attend_Date between '$startdate' and '$end') maternityLeaveWOP,

                             (select sum(total_days) AS pending_leaves from employee_leaves Where
                                   emp_id ='" . $emp_id . "' and status='Pending' and
                                  applied_at between '$startdate' and '$otherEnd') pending_leaves,

                                    (select count(extra_days) AS extra_days from employee_attendance_status Where
                                    emp_id ='" . $emp_id . "' and attendance_status='Extra_days' and
                                    Attend_Date between '$startdate' and '$end') extra_days,

                                    (select count(official_duty_leave) from employee_attendance_status Where
                                     emp_id ='" . $emp_id . "' and  attendance_status='OFFICIAL DUTY LEAVE' and
                                    Attend_Date between '$startdate' and '$end') official_duty_leave

                       from employees
                       where
                   emp_id='" . $emp_id . "'
                   and project_id = '" . $_GET['project'] . "'
                   and faculty_id = '" . $_GET['faculty'] . "'
                   and emp_status='Active'
                   and type != 'Visiting' "
                                            );


                                            $absent = DB::select(" select * from employee_attendance_status Where
                                    emp_id ='".$emp_id."' and
                                   Attend_Date between '$startdate' and '$end'");

                                            $absentDayss = 0;
                                            $absentDays = 0;
                                            $holidaySub = 0;

                                            $absentCount = DB::select(" select count(attendance_status) absent  from employee_attendance_status Where
                                    emp_id ='".$emp_id."' and  attendance_status='Absent' and
                                   Attend_Date between '$startdate' and '$end'");

                                            foreach ($absent as $rows){

                                                if($rows->attendance_status == 'Holiday'){

                                                    /*$absentCount = DB::select(" select count(attendance_status) absent  from employee_attendance_status Where
                                                                        emp_id ='".$emp_id."' and  attendance_status='Absent' and
                                                                       Attend_Date between '$prevous' and '$end'");*/

                                                    $prevDate = date('Y-m-d', strtotime("-1 day", strtotime($rows->attend_date)) );
                                                    $preDateChk=DB::table('employee_attendance_status')
                                                        ->select('emp_id','attend_date','attendance_status')
                                                        ->where('emp_id', $emp_id)
                                                        ->where('attend_date', $prevDate)
                                                        ->first();

                                                    $nextDate = date('Y-m-d', strtotime("+1 day", strtotime($rows->attend_date)) );
                                                    $nextDateChk=DB::table('employee_attendance_status')
                                                        ->select('emp_id','attend_date','attendance_status')
                                                        ->where('emp_id', $emp_id)
                                                        ->where('attend_date', $nextDate)
                                                        ->first();

                                                    /*$currentDate = date('Y-m-d', strtotime($rows->attend_date));*/

                                                    if(!empty($preDateChk)) {

                                                        if ($preDateChk->attendance_status == 'Absent' && $nextDateChk->attendance_status == 'Absent') {
                                                            //$absentDays = $absentCount[0]->absent + 1;
                                                            $absentDayss = 1;
                                                            $holidaySub = 1;
                                                        }
                                                        /*else {
                                                            //$absentDays = $absentCount[0]->absent;
                                                            $absentDayss = 0;
                                                        }*/

                                                    }

                                                } else {
                                                    $absentDays = $absentCount[0]->absent + $absentDayss;
                                                }
                                            }

                                            //echo $absentDays;

                                            ?>

                                        @if( $row->att_exemption == 'Y' )
                                            <tr style="background-color: yellow">
                                                <td>{{$row->emp_id}}</td>
                                                <td>{{$row->emp_name}}</td>
                                                <td>{{$getAttendRecords[0]->present}}</td>
{{--                                                <td>{{$getAttendRecords[0]->absent}}</td>--}}
                                                <td>{{$absentDays}}</td>
                                                <td>{{$getAttendRecords[0]->day_off}}</td>
                                                <td>{{$getAttendRecords[0]->holiday - $holidaySub}}</td>
                                                <td>{{$getAttendRecords[0]->casual}}</td>
                                                <td>{{$getAttendRecords[0]->earned}}</td>
                                                <td>{{$getAttendRecords[0]->short}}</td>
                                                <td>{{$getAttendRecords[0]->leavewop}}</td>
                                                <td>{{$getAttendRecords[0]->studyleavewp}}</td>
                                                <td>{{$getAttendRecords[0]->studyleavewop}}</td>
                                                <td>{{$getAttendRecords[0]->maternityleavewp}}</td>
                                                <td>{{$getAttendRecords[0]->maternityleavewop}}</td>
                                                <td>{{$getAttendRecords[0]->pending_leaves}}</td>
                                                <td>{{$getAttendRecords[0]->extra_days}}</td>
                                                <td>{{$getAttendRecords[0]->official_duty_leave}}</td>
                                                <td>{{$total_days}}</td>
                                                <td>{{$getAttendRecords[0]->att_exemption}}</td>

                                            </tr>
                                        @else
                                            <tr>
                                                <td>{{$row->emp_id}}</td>
                                                <td>{{$row->emp_name}}</td>
                                                <td>{{$getAttendRecords[0]->present}}</td>
{{--                                                <td>{{$getAttendRecords[0]->absent}}</td>--}}
                                                <td>{{$absentDays}}</td>
                                                <td>{{$getAttendRecords[0]->day_off}}</td>
                                                <td>{{$getAttendRecords[0]->holiday - $holidaySub}}</td>
                                                <td>{{$getAttendRecords[0]->casual}}</td>
                                                <td>{{$getAttendRecords[0]->earned}}</td>
                                                <td>{{$getAttendRecords[0]->short}}</td>
                                                <td>{{$getAttendRecords[0]->leavewop}}</td>
                                                <td>{{$getAttendRecords[0]->studyleavewp}}</td>
                                                <td>{{$getAttendRecords[0]->studyleavewop}}</td>
                                                <td>{{$getAttendRecords[0]->maternityleavewp}}</td>
                                                <td>{{$getAttendRecords[0]->maternityleavewop}}</td>
                                                <td>{{$getAttendRecords[0]->pending_leaves}}</td>
                                                <td>{{$getAttendRecords[0]->extra_days}}</td>
                                                <td>{{$getAttendRecords[0]->official_duty_leave}}</td>
                                                <td>{{$total_days}}</td>
                                                <td>{{$getAttendRecords[0]->att_exemption}}</td>
                                            </tr>
                                        @endif

                                            <?php
                                        }
                                        });
                                        }

                                        ?>




                                        </tbody>
                                    </table>
                                </div>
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

@endsection
