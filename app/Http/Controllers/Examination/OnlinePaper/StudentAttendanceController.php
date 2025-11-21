<?php

namespace App\Http\Controllers\Examination\OnlinePaper;

use App\Http\Controllers\Controller;
use App\Models\StdCourseReg;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Session;
use PDF;
use Carbon\Carbon;
use DateTime;

class StudentAttendanceController extends Controller
{
    public function index(Request $request)
    {
        $user = Session::get('userinfo');
        $offer_type = DB::table('teacher_fall_types')->select('offer_type')->first();
        $emp_code = $user->emp_id;
        $summary = DB::select("
        SELECT
            COUNT(DISTINCT CONCAT(ATTENDANCE_DATE, OFFER_NO)) AS total_classes,
            SUM(CASE WHEN ATTENDANCE_STATUS = 'P' THEN 1 ELSE 0 END) AS total_present,
            SUM(CASE WHEN ATTENDANCE_STATUS = 'A' THEN 1 ELSE 0 END) AS total_absent,
            SUM(CASE WHEN ATTENDANCE_STATUS = 'L' THEN 1 ELSE 0 END) AS total_late,
            COUNT(*) AS total_marked
        FROM student_attendance
        WHERE EMP_ID = ?
    ", [$emp_code]);




        $courseWiseSummary = DB::select("
    SELECT
        sa.OFFER_NO,
        ao.course_id,
        (SELECT course_title FROM courses WHERE course_id = ao.course_id) AS course_title,
        ao.offer_type,
        COUNT(DISTINCT sa.ATTENDANCE_DATE) AS total_classes,
        SUM(CASE WHEN sa.ATTENDANCE_STATUS = 'P' THEN 1 ELSE 0 END) AS total_present,
        SUM(CASE WHEN sa.ATTENDANCE_STATUS = 'A' THEN 1 ELSE 0 END) AS total_absent,
        SUM(CASE WHEN sa.ATTENDANCE_STATUS = 'L' THEN 1 ELSE 0 END) AS total_late,
        COUNT(*) AS total_marked,
        ROUND(SUM(CASE WHEN sa.ATTENDANCE_STATUS = 'P' THEN 1 ELSE 0 END) * 100.0 / COUNT(*), 2) AS attendance_percentage
    FROM student_attendance sa
    JOIN all_offerings ao ON ao.offer_no = sa.offer_no
    JOIN course_offering_detail cod ON cod.offer_no = sa.offer_no
    JOIN course_offering co ON co.offer_id = cod.offer_id
    WHERE sa.EMP_ID = ?
      AND co.activity_end_date >= NOW() -- **CORRECTION: SYSDATE replaced with NOW()**
    GROUP BY sa.OFFER_NO, ao.course_id, ao.offer_type
    ORDER BY course_title
", [$emp_code]);


        // dd($courseWiseSummary);
        $totalMinutes = DB::table('student_attendance')
            ->selectRaw("
        SUM(
            TIMESTAMPDIFF(MINUTE,
                STR_TO_DATE(SUBSTRING(FROM_TIME, 1, LOCATE(' - ', FROM_TIME) - 1), '%H:%i'),
                STR_TO_DATE(SUBSTRING(FROM_TIME, LOCATE(' - ', FROM_TIME) + 3), '%H:%i')
            )
        ) AS total_minutes
    ")
            ->where('EMP_ID', $emp_code)
            ->value('total_minutes');
        $totalMinutes = $totalMinutes ?? 0;


        $attendanceChart = DB::select("
        SELECT
            ATTENDANCE_DATE, 'IW' AS week_no,
            ROUND(SUM(CASE WHEN ATTENDANCE_STATUS = 'P' THEN 1 ELSE 0 END) * 100 / COUNT(*), 2) AS percentage
        FROM student_attendance
        WHERE EMP_ID = ?
        AND ATTENDANCE_DATE >= NOW() - 42
        GROUP BY ATTENDANCE_DATE, 'IW'
        ORDER BY week_no
    ", [$emp_code]);

        $pending_actions = 0;

        $result = DB::table('all_offerings as a')
            ->select(
                'a.course_id',
                'a.offer_id',
                DB::raw('(select course_title from courses where course_id = a.course_id) as course_title'),
                'Teacher',
                'a.offer_no',
                'a.credit_Hrs as CrHrs',
                DB::raw('(select program_short_name from programs where program_id = a.program_id) as Program'),
                DB::raw("'Print' as Print"),
                'offer_type'
            )
            //->where('offer_type', '=', $offer_type->offer_type)
            ->where('offer_type', '=', 'Spring-2022')
            ->where('emp_id', '=', $emp_code)
            ->orderBy('course_title')
            ->orderByDesc('a.offer_id')
            ->get();
        $current_schedule = DB::select("
            select
            a.course_id,
            a.course_title,
            a.emp_id,
            a.Teacher,
            a.type,
            day,
            time,
            a.offer_id,
            a.offer_no,
            b.credit_Hrs as CrHrs,
            (select program_short_name from programs where program_id=a.program_id) Program,
            'Add / Edit' Add_Exam,
            'Print' Print,
            a.offer_type
            from Offer_No_and_Timetable a,active_offerings b
            where a.offer_no=b.offer_no
            and a.emp_id='" . $emp_code . "'
            order by day,a.course_title,a.offer_id desc
        ");

        $offer_type = DB::select("select
            a.offer_type
            from Offer_No_and_Timetable a,active_offerings b
            where a.offer_no=b.offer_no
            and a.emp_id='" . $emp_code . "'
            order by day,a.course_title,a.offer_id desc");

        return view('examination.online_paper.student_attenddance', [
            'result' => $result,
            'current_schedule' => $current_schedule,
            'offer_type' => $offer_type,
            'summary' => $summary[0],
            'pending_actions' => $pending_actions,
            'courseWiseSummary' => $courseWiseSummary,
            'attendanceChart' => $attendanceChart,
            'total_hours' => floor($totalMinutes / 60) . ' hr ' . ($totalMinutes % 60) . ' min'
        ]);
    }


    public function newAttendance(Request $request)
    {

        $course_title = DB::table('active_offerings')
            ->select('course_title', 'offer_id', 'offer_no', 'emp_id', 'project_id', 'semester_id', 'faculty_id', 'program_id', 'department_id', 'offer_type', 'course_id')
            ->where('offer_no', $request->offer_no)
            ->first();

        //$room=DB::select("select * from course_offering_timetable where offer_no='".$request->offer_no."'");
        //$room=DB::select("select * from student_class_wifi where faculty_id='".$course_title->faculty_id."'");
        $room = DB::select("select * from student_class_wifi");

        $result = DB::select("select
            offer_no,
            attendance_date,
            case
            when occurance=1 then
            'Regular'
            when occurance=2 then
            'Regular1 / Makeup1'
            when occurance=3 then
            'Regular2 / Makeup2'
            when occurance=4 then
            'Regular3 / Makeup3'
            when occurance=4 then
            'Regular4 / Makeup4'
            End Occurance,
            occurance as occurance_pass,
            sessions,
            --case
            --when attendance_date>=to_date(to_date(sysdate)-170) and attendance_date<=to_date(sysdate) or :app_user=1004897 then
            --when attendance_date>=to_date(to_date(sysdate)-2) and attendance_date<=to_date(sysdate) then
              --  'Edit'
            --else
              --  null
            --End
               null as Edit
            from student_attendance_sessions1 a
            where offer_no='" . $request->offer_no . "'
            order by attendance_Date desc");

        $openProject = DB::table('openattproject')->select('project_id')->get();
        $openFaculty = DB::table('openattfaculty')->select('faculty_id')->get();
        $openOfferType = DB::table('openattoffertype')->select('offer_type')->get();
        $openIndividual = DB::table('openattindividual')->select('emp_id')->get();


        return view('examination.online_paper.enter_std_attendance', [
            'course_title' => $course_title,
            'result' => $result,
            'userid' => $request->userinfo->emp_id,
            'room' => $room,
            'openProject' => $openProject,
            'openFaculty' => $openFaculty,
            'openOfferType' => $openOfferType,
            'openIndividual' => $openIndividual
        ]);
    }

    public function recordAttendance(Request $request)
    {

        $offer_no = decrypt($request->offer_no);

        try {
            DB::beginTransaction();

            $course_title = DB::table('active_offerings')
                ->select('course_title', 'offer_no', 'offer_id', 'emp_id', 'course_id', 'project_id', 'faculty_id')
                ->where('offer_no', $offer_no)
                ->first();

            // if ($course_title->project_id==1 && $course_title->faculty_id==4) {
            //     return back()->with('errors', 'Sorry, you cannot mark attendance. Attendance marking is currently locked.');
            // }

            $student_bulk_data = StdCourseReg::getBulkData($offer_no);
            $max_time = DB::table('Offer_No_and_Timetable')
                ->where('offer_no', $offer_no)
                ->max('time');

            $result = DB::table('STUDENT_ATTENDANCE')
                ->select(
                    DB::raw('ROWIDTOCHAR(ROWID) as row_id'),
                    'STUDENT_ID',
                    DB::raw('(SELECT INITCAP(student_name) FROM students_enrollment WHERE student_id = STUDENT_ATTENDANCE.student_id) AS student_name'),
                    'ATTENDANCE_DATE',
                    'OFFER_NO',
                    'SESSIONS',
                    'OCCURANCE',
                    'ATTENDANCE_STATUS',
                    'BALANCE_AMT'
                )
                ->where('offer_no', $offer_no)
                ->where('attendance_date', '=', $request->atten_date)
                ->where('occurance', $request->occurance)
                ->orderBy('student_name', 'asc')
                ->get();

            // NEW CONDITION Start
            //    $check_attendance_insert=DB::select("select max(time) as v_time from Offer_No_and_Timetable
            //    where offer_no='".$request->offer_no."'
            //    and ((upper(day)=upper('".date('l',strtotime($request->atten_date))."') and type='Regular' and class_Date is null)
            //        or  (class_date='".date('Y-m-d',strtotime($request->atten_date))."' and type='Makeup' and class_date is not null and session_ids=1 and ".$request->occurance."=2)
            //        or  (class_date='".date('Y-m-d',strtotime($request->atten_date))."' and type='Makeup' and class_date is not null and session_ids=2 and ".$request->occurance."=3))");


            $check_attendance_insert = DB::select("select max(time) as v_time from Offer_No_and_Timetable
            where offer_no='" . $offer_no . "'
            and ((upper(day)=upper('" . date('l', strtotime($request->atten_date)) . "') and type='Regular' and class_Date is null)
                or  (" . $request->occurance . "=2)
                or  (" . $request->occurance . "=3))");


            if (!empty($check_attendance_insert[0]->v_time)) {
                // NEW CONDITION End

                if (sizeof($result) == 0) {

                    foreach ($student_bulk_data as $key => $result) {

                        $get_missing_attendance_dates = DB::table('student_attendance as sa')
                            ->select('sa.attendance_date', 'sa.sessions', 'sa.occurance')
                            ->where('sa.offer_no', $offer_no)
                            ->whereNotExists(function ($query) use ($request, $result) {
                                $query->select(DB::raw(1))
                                    ->from('student_attendance as sa2')
                                    ->where('sa2.offer_no', DB::raw('sa.offer_no'))
                                    ->where('sa2.student_id', $result->student_id)
                                    ->where('sa2.attendance_date', DB::raw('sa.attendance_date'))
                                    ->where('sa2.sessions', DB::raw('sa.sessions'))
                                    ->where('sa2.occurance', DB::raw('sa.occurance'));
                            })
                            ->groupBy('sa.attendance_date', 'sa.sessions', 'sa.occurance')
                            ->get();


                        // dd($get_missing_attendance_dates);
                        if (!empty($get_missing_attendance_dates)) {
                            foreach ($get_missing_attendance_dates as $insatt) {
                                try {
                                    $attendanceDate = date('Y-m-d', strtotime($insatt->attendance_date));
                                    $requestDate = date('Y-m-d', strtotime($request->atten_date));
                                    if ($attendanceDate !== $requestDate && $result->semester_id != "1") {
                                        DB::table('student_attendance')->insert([
                                            'STUDENT_ID' => $result->student_id,
                                            'offer_id' => $result->offer_id,
                                            'offer_no' => $result->offer_no,
                                            'COURSE_ID' => $result->course_id,
                                            'BASE_COURSE_ID' => $result->base_course_id,
                                            'EMP_ID' => $result->emp_id,
                                            'attendance_date' => date('Y-m-d', strtotime($insatt->attendance_date)),
                                            'entry_user' => $request->userinfo->emp_id,
                                            'occurance' => $insatt->occurance,
                                            'sessions' => $insatt->sessions,
                                            'ATTENDANCE_STATUS' => 'A'
                                        ]);
                                    }
                                    // dd($get_missing_attendance_dates);
                                } catch (\Exception $e) {
                                    // Log or print the error message
                                    \Log::error('Insert failed: ' . $e->getMessage());
                                    dd($e->getMessage()); // or handle it according to your application logic
                                }
                            }
                        }
                        // NEW 1
                        DB::table('student_attendance')->insert([
                            'STUDENT_ID' => $result->student_id,
                            'offer_id' => $result->offer_id,
                            'offer_no' => $result->offer_no,
                            'COURSE_ID' => $result->course_id,
                            'BASE_COURSE_ID' => $result->base_course_id,
                            'EMP_ID' => $result->emp_id,
                            'entry_date' => $request->atten_date,
                            'entry_user' => $request->userinfo->emp_id,
                            'ATTENDANCE_DATE' => $request->atten_date,
                            'occurance' => $request->occurance,
                            'from_time' => $max_time,
                            'to_time' => $max_time,
                            'sessions' => $request->sessions,
                            'ATTENDANCE_STATUS' => '', // You may want to define a default value
                            'ROOM_ID' => $request->room,
                            // Add other fields as necessary
                        ]);
                        // dd('aa',$result->student_id);
                    }
                }
                // NEW CONDITION Start
            } else {
                return back()->with('errors', 'Timetable Not Match');
            }
            // NEW CONDITION End

            DB::commit();

            //        dd($result);

            /*return view('examination.online_paper.record_attendance', ['course_title' => $course_title,'result' => $result,
                'dates'=>$request->atten_date,'offer_no'=>$request->offer_no,'occurance' => $request->occurance]);*/

            return redirect('/edit/record/attendance/' . encrypt($offer_no) . '/' . encrypt($request->atten_date) . '/' . encrypt($request->occurance));
        } catch (Exception $e) {
            DB::rollBack();


            return redirect()->back()->with('errors', 'Check Your Internet Connection!');
        }
    }

    public function recordAttendanceBarcode(Request $request)
    {
        //dd($request);
        $input = $request->all();
        $offer_id = $input['offer_id'];
        $offer_no = $input['offer_no'];
        $course_id = $input['course_id'];
        $teacher_id = $input['teacher_id'];
        $occurance = $input['occurance'];
        $session = $input['session'];
        $room_id = $input['room_name'];

        $rooms = DB::select("select * from student_class_wifi where room_id='" . $room_id . "'");
        //dd($rooms[0]->ssid_name);

        $current_schedule = DB::select("
        select
a.course_id,
a.course_title,
a.emp_id,
a.Teacher,
a.type,
day,
time,
a.offer_id,
a.offer_no,
(select program_short_name from programs where program_id=a.program_id) Program,
a.offer_type
from Offer_No_and_Timetable a
where a.offer_no='" . $offer_no . "'
and a.emp_id='" . $teacher_id . "'
order by day,a.course_title,a.offer_id desc
        ");
        if ($room_id != null) {
            // set document information
            PDF::SetAuthor('HAMDARD UNIVERSITY');
            PDF::SetTitle('Class Attendance');
            PDF::SetSubject('TCPDF Tutorial');
            PDF::SetKeywords('TCPDF, PDF, example, test, guide');

            // remove default header/footer
            PDF::setPrintHeader(false);
            PDF::setPrintFooter(false);

            // set margins
            PDF::SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);

            // set auto page breaks
            PDF::SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

            // set image scale factor
            PDF::setImageScale(PDF_IMAGE_SCALE_RATIO);

            // add a page
            PDF::AddPage();

            $style = array(
                'border' => 0,
                'vpadding' => 'auto',
                'hpadding' => 'auto',
                'fgcolor' => array(0, 0, 0),
                'bgcolor' => false, //array(255,255,255)
                'module_width' => 1, // width of a single module in points
                'module_height' => 1 // height of a single module in points
            );
            $code = $offer_id . '-' . $offer_no . '-' . $course_id . '-' . $teacher_id . '-' . $current_schedule[0]->time . '-' . $occurance . '-' . $session . '-' . $room_id . '-' . $rooms[0]->ip_address . '-' . $rooms[0]->ssid_name;
            PDF::write2DBarcode($code, 'QRCODE,Q', 10, 10, 250, 250, $style, 'N');
        } else {
            // set document information
            PDF::SetAuthor('HAMDARD UNIVERSITY');
            PDF::SetTitle('Class Attendance');
            PDF::SetSubject('TCPDF Tutorial');
            PDF::SetKeywords('TCPDF, PDF, example, test, guide');

            // remove default header/footer
            PDF::setPrintHeader(false);
            PDF::setPrintFooter(false);

            // set margins
            PDF::SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);

            // set auto page breaks
            PDF::SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

            // set image scale factor
            PDF::setImageScale(PDF_IMAGE_SCALE_RATIO);

            // add a page
            PDF::AddPage();

            $style = array(
                'border' => 0,
                'vpadding' => 'auto',
                'hpadding' => 'auto',
                'fgcolor' => array(0, 0, 0),
                'bgcolor' => false, //array(255,255,255)
                'module_width' => 1, // width of a single module in points
                'module_height' => 1 // height of a single module in points
            );
            $code = $offer_id . '-' . $offer_no . '-' . $course_id . '-' . $teacher_id . '-' . $current_schedule[0]->time . '-' . $occurance . '-' . $session;
            PDF::write2DBarcode($code, 'QRCODE,Q', 10, 10, 250, 250, $style, 'N');
        }

        PDF::Output('HU.pdf', 'I');
    }

    public function editRecordAttendance()
    {
        $current_date = date('Y-m-d');
        $offer_no = decrypt(request('offer_no'));
        $attend_date = decrypt(request('atten_date'));
        $occurance = decrypt(request('occurance'));
        $attend_date_check = date("Y-M-d", strtotime($attend_date));
        //dd($attend_date_check);
        //
        //
        //        $check=DB::select("select attendance_date,offer_no from student_attendance where attendance_date='$attend_date_check' and offer_no='$offer_no' ");
        //       // dd($check);
        //        if(count($check)>0){
        //            return redirect('/');
        //        }

        $course_title = DB::table('active_offerings')
            ->select('course_title', 'course_id', 'offer_id', 'offer_no', 'emp_id')
            ->where('offer_no', $offer_no)
            ->first();

        $student_bulk_data = StdCourseReg::getBulkData($offer_no);

        $max_time = DB::table('Offer_No_and_Timetable')
            ->where('offer_no', $offer_no)
            ->max('time');

        $result = DB::table('STUDENT_ATTENDANCE')
            ->select(
                DB::raw('ROWIDTOCHAR(ROWID) as row_id'),
                'STUDENT_ID',
                DB::raw('(SELECT INITCAP(student_name) FROM students_enrollment WHERE student_id = STUDENT_ATTENDANCE.student_id) AS student_name'),
                'ATTENDANCE_DATE',
                'OFFER_NO',
                'SESSIONS',
                'OCCURANCE',
                'ATTENDANCE_STATUS',
                'BALANCE_AMT',
                'ROOM_ID'
            )
            ->where('offer_no', $offer_no)
            ->where('attendance_date', '=', $attend_date)
            ->where('occurance', $occurance)
            ->orderBy('student_name', 'asc')
            ->get();


        if (count($result) == 0) {
            return redirect()->back()->with(['errors' => 'No students registered in this course']);
        }

        return view('examination.online_paper.record_attendance', [
            'course_title' => $course_title,
            'result' => $result,
            'dates' => $attend_date,
            'offer_no' => $offer_no,
            'occurance' => $occurance
        ]);
    }
    //    public function updateBulkData(Request $request)
    //    {
    //        // Retrieve the bulk data from the request
    //        $bulkData = $request->input('bulk_data');
    //
    //        // Perform the bulk updates
    //        DB::transaction(function () use ($bulkData) {
    //            foreach ($bulkData as $data) {
    //                $rowid = $data['rowid'];
    //                $newData = $data['new_data'];
    //
    //                DB::table('your_table_name')
    //                    ->whereRaw("ROWID = '$rowid'")
    //                    ->update(['column_name' => $newData]);
    //            }
    //        });
    //
    //        // Redirect back to the previous page
    //        return redirect()->back()->with('success', 'Bulk data updated successfully');
    //    }
    //AJAX Calls

    public function updateattendance(Request $request)
    {
        $rowid = $request->input('rowId');
        $attendance = $request->input('project');
        // Perform the update operation for the specific row using the provided rowid and attendance value
        try {
            // Assuming your attendance table is named "student_attendance"
            // Use the rowid and attendance value to update the attendance in the database
            //            DB::table('student_attendance')
            //                ->whereRaw("ROWIDTOCHAR(ROWID) = '$rowid'")
            //                ->update(['attendance_status' => $attendance]);

            $result = DB::statement("UPDATE student_attendance
          SET attendance_status = '" . $attendance . "'
          WHERE ROWID = '" . $rowid . "'");
            //       dd($result);
            // Return a success response
            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            // Return an error response
            return response()->json(['success' => false, 'message' => 'Failed to update attendance.']);
        }
    }

    public function absentStudents(Request $request)
    {

        $query_result =  DB::table('student_attendance')

            ->where('offer_no', $request->offer_no)
            ->where('attendance_Date', $request->dates)
            ->where('occurance', $request->occurance)
            ->update(['attendance_status' => 'A']);

        $result = DB::table('STUDENT_ATTENDANCE')
            ->select(
                'ATTENDANCE_STATUS',
            )
            ->where('offer_no', $request->offer_no)
            ->where('attendance_date', '=', $request->dates)
            ->where('occurance', $request->occurance)
            ->get();
        $search_data = DB::select("select (select program_short_name from programs where program_id=a.program_id) as program,
            offer_id from course_offering A where project_id='" . $request->project_id . "' and program_id in (select program_id from programs where faculty_id='" . $request->faculty_id . "')
            and offer_type='" . $request->offer_btn . "' order by upper(program)");

        $output = [
            'response' => [
                'code' => 200,
                'data' => $result
            ]
        ];
        return response()->json($output);
    }

    public function presentStudents(Request $request)
    {

        $query_result =  DB::table('student_attendance')

            ->where('offer_no', $request->offer_no)
            ->where('attendance_Date', $request->dates)
            ->where('occurance', $request->occurance)
            ->update(['attendance_status' => 'P']);

        $result = DB::table('STUDENT_ATTENDANCE')
            ->select(
                'ATTENDANCE_STATUS',
            )
            ->where('offer_no', $request->offer_no)
            ->where('attendance_date', '=', $request->dates)
            ->where('occurance', $request->occurance)
            ->get();

        $search_data = DB::select("select (select program_short_name from programs where program_id=a.program_id) as program,
        offer_id from course_offering A where project_id='" . $request->project_id . "' and program_id in (select program_id from programs where faculty_id='" . $request->faculty_id . "')
        and offer_type='" . $request->offer_btn . "' order by upper(program)");

        $output = [
            'response' => [
                'code' => 200,
                'data' => $result
            ]
        ];
        return response()->json($output);
    }

    public function deleteStudents(Request $request)
    {
        $query_result = DB::table('student_attendance')
            ->where('offer_no', $request->offer_no)
            ->where('attendance_Date', $request->dates)
            ->where('occurance', $request->occurance)
            ->where('emp_id', $request->emp_id)
            ->delete();

        $result = DB::table('STUDENT_ATTENDANCE')
            ->select(
                'ATTENDANCE_STATUS',
            )
            ->where('offer_no', $request->offer_no)
            ->where('attendance_date', '=', $request->dates)
            ->where('occurance', $request->occurance)
            ->get();

        $output = [
            'response' => [
                'code' => 200,
                'data' => $result
            ]
        ];
        return response()->json($output);
    }



    public function stdAttAbsentPresent(Request $request)
    {
        /*$user = Session::get('userinfo');
        $emp_id = $user->emp_id;
        $offer_no = $request->offer_no;
        // dd( $offer_no );
        $program_detail = DB::table('all_offerings')
            // ->join('departments','departments.department_id','=','all_offerings.department_id')
            ->join('projects', 'projects.project_id', '=', 'all_offerings.project_id')
            ->join('faculties', 'faculties.faculty_id', '=', 'all_offerings.faculty_id')
            ->join('faculties', 'faculties.faculty_id', '=', 'all_offerings.faculty_id')
            ->join('courses', 'courses.course_id', '=', 'all_offerings.course_id')
            ->select('all_offerings.*', 'projects.project', 'faculties.faculty', 'courses.course_code')
            ->where('all_offerings.offer_no', $offer_no)
            ->first();
        // dd($program_detail);
        $offer_type = DB::table('all_offerings')->where('offer_no', $offer_no)->pluck('offer_type')->first();
        //  dd( $year);
        // $offer_type  ='Spring-2025';
        list($season, $year) = explode('-', $offer_type);
        $year = (int) $year; // Convert year to integer

        // Check the condition
        if ($year >= 2025 || ($year == 2024 && $season == 'Fall')) {
            $response = true;
        } else {
            $response = false;
        }
        // dd($response);
        $attendanceData = DB::select("select
        a.student_id,
        (select initcap(student_name) from students_enrollment where student_id=a.student_id) as Student_name,
        to_char(b.attendance_Date,'DDMM') as Day,
        to_number(to_char(b.attendance_Date,'YYMMDD')) as for_order,
        a.course_id,
        a.offer_type,

        a.course_title,
        a.emp_id,
        a.teacher as lecturer,
        a.offer_no,
        a.offer_id,
        nvl(b.attendance_status,'-') as attendance_status,
        b.occurance,
        b.sessions,
        (select project from projects where project_id=(select project_id from all_offerings where offer_no=a.offer_no)) project,
        (select Faculty from faculties where faculty_id=(select faculty_id from all_offerings where offer_no=a.offer_no)) Faculty,
        (select department_name from departments where department_id=(select department_id from all_offerings where offer_no=a.offer_no)) as Department
        from student_course_Reg_report a,student_attendance b
        where a.offer_no=b.offer_no
        and a.student_id=b.student_id
        and a.offer_no='$offer_no'
         order by for_order,Student_name ASC");

        $headingData = DB::select("   SELECT
           b.occurance,
           TO_CHAR(b.attendance_Date, 'DDMM') AS Day,
           b.sessions
       FROM
           student_course_Reg_report a
       JOIN
           student_attendance b ON a.offer_no = b.offer_no
       WHERE
           a.offer_no = '$offer_no'
       GROUP BY
           b.occurance,b.attendance_Date, b.sessions
           order by b.attendance_Date");

        $sessions = DB::table('student_attendance')
            ->select(DB::raw("TO_CHAR(attendance_Date, 'DDMM') AS Day"), 'occurance', 'sessions')
            ->join('students_enrollment', 'students_enrollment.student_id', '=', 'student_attendance.student_id')
            ->where('offer_no', '=', $offer_no)
            ->groupBy('occurance', 'attendance_Date', 'offer_no', 'sessions')
            ->orderBy('attendance_Date')
            ->get()
            ->toArray();

        $unique_student_ids = array_values(array_unique(array_column($attendanceData, "student_id")));

        if (!empty($unique_student_ids)) {


            $no_of_rows = count($unique_student_ids);
            // $unique_days = array_values(array_unique(array_column($attendanceData, "day")));
            $unique_days = array_column($sessions, "day");
            $occurance = array_column($sessions, "occurance");
            $session = array_column($sessions, "sessions");
            $percentage = [];

            // dd($occurance);
            $no_of_cols = count($unique_days);
            $ranges_rows = array_chunk(range(0, $no_of_rows - 1), 30);
            $ranges_cols = array_chunk(range(0, $no_of_cols - 1), 38);
            // dd($ranges_rows);
            // dd($ranges_rows);
            $html = '';
            $count = 0;
            $attend = '';
            for ($i = 0; $i < count($ranges_rows); $i++) {


                for ($j = 0; $j < count($ranges_cols); $j++) {
                    $html .= '<table class="table-container"><thead><tr><th style="font-size:12px !important; ">SNO</th><th style="font-size:12px !important; ">Student ID</th>';
                    $html .= "<th style='font-size:12px !important;text-align:left !important'>Student Name</th>";
                    for ($k = 0; $k < count($ranges_cols[$j]); $k++) {
                        $unique_day = substr($unique_days[$ranges_cols[$j][$k]], 0, 2); // Extracting first 2 digits
                        $unique_month = substr($unique_days[$ranges_cols[$j][$k]], 2, 2); // Extracting last 2 digits
                        $html .= '<th>' . $unique_day . '<br>' . $unique_month . ' <br>' . $session[$ranges_cols[$j][$k]] . '</th>';
                    }
                    $total = 0; // Initialize a variable to store the total sum

                    for ($k = 0; $k < count($ranges_cols[$j]); $k++) {
                        // Convert the value to float and add it to the total
                        $total += floatval($session[$ranges_cols[$j][$k]]);
                    }

                    $html .= '<th style="padding-top:22px !important;">' . $total . '</th>';

                    $html .= '</tr></thead>';
                    for ($l = 0; $l < count($ranges_rows[$i]); $l++) {

                        $unique_id = $unique_student_ids[$ranges_rows[$i][$l]];
                        // dd($unique_id);
                        $sno = $ranges_rows[$i][$l] + 1;
                        $student_name = DB::table('students_enrollment')->where('student_id', $unique_id)->pluck('student_name')->first();
                        $html .= "<tbody><tr><td style='font-size:12px !important; '>" . $sno . "</td><td style='font-size:12px !important;;font-weight:500 '>" . $unique_id . "</td>";
                        $html .= "<td style='font-size:12px !important;text-align:left !important;font-weight:500 '>" . $student_name . "</td>";

                        if (!isset($percentage[$unique_id])) {
                            $percentage[$unique_id] = ['A' => 0, 'P' => 0, 'total' => 0, 'per' => 0, 'id' => $unique_id, 'name' => $student_name];
                        }

                        for ($k = 0; $k < count($ranges_cols[$j]); $k++) {

                            $days = $unique_days[$ranges_cols[$j][$k]];
                            $occurances = $occurance[$ranges_cols[$j][$k]];
                            $session_s = $session[$ranges_cols[$j][$k]];

                            $date = DateTime::createFromFormat('dm', $days);
                            $days_1 = strtoupper($date->format('m-d'));
                            // dd($days_1);

                            // $db = DB::table('student_attendance')
                            //     ->where('attendance_date', 'LIKE', '%' . $days_1 . '%')
                            //     ->where('offer_no', $offer_no)
                            //     ->where('occurance', $occurances)
                            //     ->where('sessions', $session_s)
                            //     ->where('student_id', $unique_id)
                            //     ->first();

                            // dd($db);
                            // if (!$db) {
                            //     $html .= '<td></td>';

                            // } else {
                            //     foreach ($attendanceData as $index => $attendance) {
                            //         // dd($attendance);

                            //         if ($attendance->day === $days && $attendance->student_id === $unique_id && $attendance->occurance === $occurances && $attendance->sessions === $session_s) {
                            //             $attend = $attendance->attendance_status;
                            //             if ($attend === 'A') {

                            //                 $var = $percentage[$unique_id]['A'];
                            //                 $percentage[$unique_id]['A'] += 1;
                            //                 // dd($percentage[$unique_id]['A']);
                            //             } else  if ( $attend === 'P') {
                            //                 $var = $percentage[$unique_id]['P'];
                            //                 // dd($var);
                            //                 $percentage[$unique_id]['P'] += 1;
                            //             }

                            //             $total = $percentage[$unique_id]['total'];
                            //             $percentage[$unique_id]['total'] += 1;
                            //             $records= DB::table('individual_std_attendance_per')
                            //             ->where('offer_no',$offer_no)
                            //             ->where('student_id',$unique_id)
                            //             ->first();
                            //             $percentage[$unique_id]['per'] = $records->per;
                            //             $font_color = ($attend === 'A') ? 'red' : 'black'; // Set font color to red if attendance is 'A', otherwise black
                            //             $html .= '<td style="color: ' . $font_color . ';font-size:10px">' . $attend . '</td>';
                            //         }

                            //     }
                            // }
                            // if ($response) {


                            //     if (!$db) {
                            //         $html .= '<td style="color:red;font-size:10px"> </td>';
                            //         // $percentage[$unique_id]['A'] += 1;
                            //         // $percentage[$unique_id]['total'] += 1;

                            //     } else {
                            //         foreach ($attendanceData as $index => $attendance) {
                            //             // dd($attendance);

                            //             if ($attendance->day === $days && $attendance->student_id === $unique_id && $attendance->occurance === $occurances && $attendance->sessions === $session_s) {
                            //                 $attend = $attendance->attendance_status;
                            //                 if ($attend === 'A') {

                            //                     $var = $percentage[$unique_id]['A'];
                            //                     $percentage[$unique_id]['A'] += 1;
                            //                     // dd($percentage[$unique_id]['A']);
                            //                 } else if ($attend === 'P') {
                            //                     $var = $percentage[$unique_id]['P'];
                            //                     // dd($var);
                            //                     $percentage[$unique_id]['P'] += 1;
                            //                 }

                            //                 $total = $percentage[$unique_id]['total'];
                            //                 $percentage[$unique_id]['total'] += 1;
                            //                 $records = DB::table('individual_std_attendance_per')
                            //                     ->where('offer_no', $offer_no)
                            //                     ->where('student_id', $unique_id)
                            //                     ->first();
                            //                 $percentage[$unique_id]['per'] = $records->per;
                            //                 $font_color = ($attend === 'A') ? 'red' : 'black'; // Set font color to red if attendance is 'A', otherwise black
                            //                 $html .= '<td style="color: ' . $font_color . ';font-size:10px">' . $attend . '</td>';
                            //             }

                            //         }
                            //     }

                            // } else {
                            // if (!$db) {
                            //     $html .= '<td></td>';

                            // } else {
                            foreach ($attendanceData as $index => $attendance) {
                                // dd($attendance);

                                if ($attendance->day === $days && $attendance->student_id === $unique_id && $attendance->occurance === $occurances && $attendance->sessions === $session_s) {
                                    $attend = $attendance->attendance_status;
                                    if ($attend === 'A') {

                                        $var = $percentage[$unique_id]['A'];
                                        $percentage[$unique_id]['A'] += 1;
                                        // dd($percentage[$unique_id]['A']);
                                    } else if ($attend === 'P') {
                                        $var = $percentage[$unique_id]['P'];
                                        // dd($var);
                                        $percentage[$unique_id]['P'] += 1;
                                    }

                                    $total = $percentage[$unique_id]['total'];
                                    $percentage[$unique_id]['total'] += 1;
                                    $records = DB::table('individual_std_attendance_per')
                                        ->where('offer_no', $offer_no)
                                        ->where('student_id', $unique_id)
                                        ->first();
                                    $percentage[$unique_id]['per'] = $records->per;
                                    $font_color = ($attend === 'A') ? 'red' : 'black'; // Set font color to red if attendance is 'A', otherwise black
                                    $html .= '<td style="color: ' . $font_color . ';font-size:10px">' . $attend . '</td>';
                                }
                            }
                            // }
                            // }

                            $count = $k;
                        }
                        $html .= '</tr>';
                        // dd($html);
                    }
                    $html .= '</tbody></table>';
                    // if ($i != count($ranges_rows) - 1) {
                    $html .= '<div style="page-break-inside:avoid;page-break-after:always"></div>';

                    // }


                }
            }


            // dd($percentage);
            $data = [
                'pcv' => $html,
                'percentage' => $percentage,
                'programs' => $program_detail
            ];
            // dd($percentage);
            // dd(1);
            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('examination.templates.absent_present', $data)->setPaper('a4', 'landscape');


            return $pdf->stream('attendance.pdf');
        } else {

            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('examination.templates.not_found')->setPaper('a4', 'landscape');

            return $pdf->stream('attendance.pdf');
        }*/

        $user   = Session::get('userinfo');
        $emp_id = $user->emp_id;
        $offer_no = $request->offer_no;
        // dd( $offer_no );

        $program_detail = DB::table('all_offerings')
            // ->join('departments','departments.department_id','=','all_offerings.department_id')
            ->join('projects', 'projects.project_id', '=', 'all_offerings.project_id')
            ->join('faculties', 'faculties.faculty_id', '=', 'all_offerings.faculty_id')
            ->join('faculties', 'faculties.faculty_id', '=', 'all_offerings.faculty_id')
            ->join('courses', 'courses.course_id', '=', 'all_offerings.course_id')
            ->select('all_offerings.*', 'projects.project', 'faculties.faculty', 'courses.course_code')
            ->where('all_offerings.offer_no', $offer_no)
            ->first();
        // dd($program_detail);

        $attendanceData = DB::select("select
        a.student_id,
        (select initcap(student_name) from students_enrollment where student_id=a.student_id) as Student_name,
        to_char(b.attendance_Date,'DDMM') as Day,
        to_number(to_char(b.attendance_Date,'YYMMDD')) as for_order,
        a.course_id,
        a.offer_type,
        a.course_title,
        a.emp_id,
        a.teacher as lecturer,
        a.offer_no,
        a.offer_id,
        nvl(b.attendance_status,'-') as attendance_status,
        b.occurance,
        b.sessions,
        (select project from projects where project_id=(select project_id from all_offerings where offer_no=a.offer_no)) project,
        (select Faculty from faculties where faculty_id=(select faculty_id from all_offerings where offer_no=a.offer_no)) Faculty,
        (select department_name from departments where department_id=(select department_id from all_offerings where offer_no=a.offer_no)) as Department
        from student_course_Reg_report a,student_attendance b
        where a.offer_no=b.offer_no
        and a.student_id=b.student_id
        and a.offer_no='$offer_no'
         order by for_order,Student_name ASC");

        $headingData = DB::select("   SELECT
           b.occurance,
           TO_CHAR(b.attendance_Date, 'DDMM') AS Day,
           b.sessions
       FROM
           student_course_Reg_report a
       JOIN
           student_attendance b ON a.offer_no = b.offer_no
       WHERE
           a.offer_no = '$offer_no'
       GROUP BY
           b.occurance,b.attendance_Date, b.sessions
           order by b.attendance_Date");

        $sessions = DB::table('student_attendance')
            ->select(DB::raw("TO_CHAR(attendance_Date, 'DDMM') AS Day"), 'occurance', 'sessions')
            ->join('students_enrollment', 'students_enrollment.student_id', '=', 'student_attendance.student_id')
            ->where('offer_no', '=', $offer_no)
            ->groupBy('occurance', 'attendance_Date', 'offer_no', 'sessions')
            ->orderBy('attendance_Date')
            ->get()
            ->toArray();

        $unique_student_ids = array_values(array_unique(array_column($attendanceData, "student_id")));

        if (!empty($unique_student_ids)) {

            $no_of_rows = count($unique_student_ids);
            // $unique_days = array_values(array_unique(array_column($attendanceData, "day")));
            $unique_days = array_column($sessions, "day");
            $occurance = array_column($sessions, "occurance");
            $session = array_column($sessions, "sessions");
            $percentage = [];

            // dd($occurance);
            $no_of_cols = count($unique_days);
            $ranges_rows = array_chunk(range(0, $no_of_rows - 1), 30);
            $ranges_cols = array_chunk(range(0, $no_of_cols - 1), 38);
            // dd($ranges_rows);
            // dd($ranges_rows);
            $html = '';
            $count = 0;
            $attend = '';
            for ($i = 0; $i < count($ranges_rows); $i++) {


                for ($j = 0; $j < count($ranges_cols); $j++) {
                    $html .= '<table class="table-container"><thead><tr><th style="font-size:12px !important; ">SNO</th><th style="font-size:12px !important; ">Student ID</th>';
                    $html .= "<th style='font-size:12px !important;text-align:left !important'>Student Name</th>";
                    for ($k = 0; $k < count($ranges_cols[$j]); $k++) {
                        $unique_day = substr($unique_days[$ranges_cols[$j][$k]], 0, 2); // Extracting first 2 digits
                        $unique_month = substr($unique_days[$ranges_cols[$j][$k]], 2, 2); // Extracting last 2 digits
                        $html .= '<th>' . $unique_day . '<br>' . $unique_month . ' <br>' . $session[$ranges_cols[$j][$k]] . '</th>';
                    }
                    $total = 0; // Initialize a variable to store the total sum

                    for ($k = 0; $k < count($ranges_cols[$j]); $k++) {
                        // Convert the value to float and add it to the total
                        $total += floatval($session[$ranges_cols[$j][$k]]);
                    }

                    $html .= '<th style="padding-top:22px !important;">' . $total . '</th>';
                    $html .= '</tr></thead>';
                    for ($l = 0; $l < count($ranges_rows[$i]); $l++) {

                        $unique_id = $unique_student_ids[$ranges_rows[$i][$l]];
                        // dd($unique_id);
                        $sno = $ranges_rows[$i][$l] + 1;
                        $student_name = DB::table('students_enrollment')->where('student_id', $unique_id)->pluck('student_name')->first();
                        $html .= "<tbody><tr><td style='font-size:12px !important; '>" . $sno . "</td><td style='font-size:12px !important;;font-weight:500 '>" . $unique_id . "</td>";
                        $html .= "<td style='font-size:12px !important;text-align:left !important;font-weight:500 '>" . $student_name . "</td>";


                        if (!isset($percentage[$unique_id])) {
                            $percentage[$unique_id] = ['A' => 0, 'P' => 0, 'total' => 0, 'per' => 0, 'id' => $unique_id, 'name' => $student_name];
                        }

                        for ($k = 0; $k < count($ranges_cols[$j]); $k++) {

                            $days = $unique_days[$ranges_cols[$j][$k]];
                            $occurances = $occurance[$ranges_cols[$j][$k]];
                            $session_s = $session[$ranges_cols[$j][$k]];

                            $date = DateTime::createFromFormat('dm', $days);
                            $days_1 = strtoupper($date->format('m-d'));
                            // dd($days_1);

                            $db = DB::table('student_attendance')
                                ->where('attendance_date', 'LIKE', '%' . $days_1 . '%')
                                ->where('offer_no', $offer_no)
                                ->where('occurance', $occurances)
                                ->where('sessions', $session_s)
                                ->where('student_id', $unique_id)
                                ->first();

                            // dd($db);
                            if (!$db) {
                                $html .= '<td></td>';
                            } else {
                                foreach ($attendanceData as $attendance) {
                                    // dd($attendance);

                                    if ($attendance->day === $days && $attendance->student_id === $unique_id && $attendance->occurance === $occurances && $attendance->sessions === $session_s) {
                                        $attend = $attendance->attendance_status;
                                        if ($attend === 'A') {

                                            $var = $percentage[$unique_id]['A'];
                                            $percentage[$unique_id]['A'] = $var + 1;
                                            // dd($percentage[$unique_id]['A']);
                                        } else  if ($attend === 'P') {
                                            $var = $percentage[$unique_id]['P'];
                                            $percentage[$unique_id]['P'] = $var + 1;
                                        }
                                        $total = $percentage[$unique_id]['total'];
                                        $percentage[$unique_id]['total'] = $total + 1;
                                        if (($percentage[$unique_id]['P'] + $percentage[$unique_id]['A']) !== 0) {
                                            $tage = ($percentage[$unique_id]['P'] / ($percentage[$unique_id]['P'] + $percentage[$unique_id]['A'])) * 100;
                                            $percentage[$unique_id]['per'] = round($tage);
                                        }
                                        $font_color = ($attend === 'A') ? 'red' : 'black'; // Set font color to red if attendance is 'A', otherwise black
                                        $html .= '<td style="color: ' . $font_color . ';font-size:10px">' . $attend . '</td>';
                                    }
                                }
                            }
                            $count = $k;
                        }
                        $html .= '</tr>';
                        // dd($html);
                    }
                    $html .= '</tbody></table>';
                    // if ($i != count($ranges_rows) - 1) {
                    $html .= '<div style="page-break-inside:avoid;page-break-after:always"></div>';

                    // }

                }
            }
            // dd($html);
            $data = [
                'pcv' => $html,
                'percentage' => $percentage,
                'programs' => $program_detail
            ];
            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('examination.templates.absent_present', $data)->setPaper('a4', 'landscape');


            return $pdf->stream('attendance.pdf');
        } else {

            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('examination.templates.not_found')->setPaper('a4', 'landscape');

            return $pdf->stream('attendance.pdf');
        }
    }


    //             } //For Bracket Close

    // //        $record .= '</table>';

    // //        $record2= '</table>';
    // //
    // ////
    // ////            //Table End Here
    // ////
    // //            PDF::writeHTMLCell(300, 120, 2, 30, $record2, 0, 0, 0, true, '', true);



    //             // ---------------------------------------------------------

    //             //Close and output PDF document

    //             PDF::Output('Student Attendance.pdf', 'I');

    //             //============================================================+
    //             // END OF FILE
    //             //============================================================+


    //         } else {

    //             // set document information


    //             // ---------------------------------------------------------

    //             // set font


    //             // set some text to print

    //             $image = public_path("/hr_emp_official_image/avatar.png");


    //             $img_base64_encoded = 'data:image/png;base64,' . base64_encode(file_get_contents($image));


    //             file_put_contents($path, $imageContent);

    //             PDF::SetFont('helvetica', 'R', 9);


    //             PDF::Image($logo, 85, 1, 15, 15, 'JPG', '', 'T', false, 0, '', false, false, 0, false, false, false);

    //             // get the current page break margin
    //             $bMargin = PDF::getBreakMargin();

    //             $auto_page_break = PDF::getAutoPageBreak();

    //             PDF::SetAutoPageBreak(false, 0);

    //             $img_file = public_path("/assets/images/logo-hu-20.jpg");

    //             //PDF::Image($img_file, 25, 70, 150, 150, 'PNG', '', 'T', false, 300, '', false, false, 0);
    //             PDF::Image($img_file, 60, 35, 170, 170, '', '', 'T', false, 0, '', false, false, 0, false, false, false);

    //             PDF::SetAutoPageBreak($auto_page_break, $bMargin);

    //             PDF::setPageMark();


    //             PDF::SetFont('helvetica', 'B', 23);
    //             PDF::Text(98, 3, "HAMDARD UNIVERSITY");


    //             $text = "No Record Found";

    //             PDF::SetFont('helvetica', 'R', 12);
    //             //PDF::Text(10, 50, $text);
    //             PDF::SetXY(50, 50);
    //             PDF::Cell(200, 10, $text, 1, 0, 'C', false);

    //             PDF::Output('Student Attendance.pdf', 'I');
    //         }
    //     }


    public function studentAttendanceDetailReport(Request $request)
    {



        $user = Session::get('userinfo');

        $emp_id = $user->emp_id;
        $offer_type = $request->offer_type;
        $class_date = $request->class_date;
        $class_day = $request->class_day;
        $time = $request->time;
        $offer_no = $request->offer_no;
        $course_title = $request->course_title;
        $course_type = $request->type;

        //dd($user->emp_id, $course_title, $time, $class_date, $offer_no, $user->project_id, $offer_type, $class_day);

        $departments = DB::select("select department_id, department_name
                                from departments
                                where department_id in (select department_id from  table(populate_departments('$emp_id')))
                                order by department_id");

        /*$attendanceData = DB::select(" select student_id,a.course_id,a.emp_id,initcap(a.teacher) teacher,day,time,room,
            a.offer_id,a.offer_type,base_offer_id,a.offer_no,
            CASE WHEN b.type = 'Regular' THEN b.type || b.session_ids ELSE b.type END AS type,
            (select e.student_name from students_enrollment e where e.student_id=a.student_id)as student_name,
            REPLACE(REPLACE(time, ':', ''), '-', '') AS Time_sort
            from student_course_reg_report a, offer_no_and_timetable b
            where  a.offer_no=b.offer_no
            and (a.emp_id='".$user->emp_id."' or '".$user->emp_id."' is null)
            and (a.course_title='".$course_title."' or '".$course_title."' is null)
            and time='".$time."'
            and ((upper(day)=upper(trim(to_char(to_date('Monday'),'Day'))) and type='Regular' and day is null)
            or  (day=to_date('Monday') and type='Makeup' and day is not null))
            and (a.offer_no in (select offer_no from active_offerings)  or (a.offer_no='".$offer_no."' and '".$offer_no."' is not null))
            and b.offer_no in
            (select offer_no from course_offering,course_offering_detail where course_offering.offer_id=course_offering_detail.offer_id
            and project_id='".$user->project_id."'

            and offer_type='".$offer_type."') order by student_name asc");*/

        $attendanceData = DB::select("select a.student_id,
            a.course_id,
            a.emp_id,
            initcap(a.teacher) AS teacher,
            a.offer_id,
            a.offer_type,
            a.base_offer_id,
            a.offer_no,
            a.project_id,
            a.faculty_id,
            a.program_id,
            e.student_name
            from
                student_course_Reg_report a
            LEFT JOIN
                students_enrollment e ON e.student_id = a.student_id
            where
                a.offer_no = '$offer_no'
            order by
                e.student_name");

        $pro = DB::select("SELECT PROJECT FROM PROJECTS   WHERE PROJECT_ID =  (SELECT PROJECT_ID FROM COURSE_OFFERING   WHERE OFFER_ID = '" . $attendanceData[0]->offer_id . "'   )");

        $faculty_name = DB::select(" SELECT FACULTY FROM FACULTIES   WHERE FACULTY_ID =  (SELECT FACULTY_ID FROM PROGRAMS   WHERE PROGRAM_ID =  (SELECT PROGRAM_ID FROM COURSE_OFFERING   WHERE OFFER_ID = '" . $attendanceData[0]->offer_id . "') )");
        $prog = DB::select(" SELECT PROGRAM_SHORT_NAME FROM PROGRAMS   WHERE PROGRAM_ID =  (SELECT PROGRAM_ID FROM COURSE_OFFERING   WHERE OFFER_ID =  '" . $attendanceData[0]->offer_id . "'   )");
        $course_name = DB::select("SELECT course_code,course_title FROM COURSES   WHERE course_id='" . $attendanceData[0]->course_id . "' ");

        $header = DB::select("select room, REPLACE(REPLACE(b.time, ':', ''), '-', '') AS Time_sort
        from
        Offer_No_and_Timetable b where offer_no = '" . $attendanceData[0]->offer_no . "' and time = '" . $time . "' and day = '" . $class_day . "'");

        /*$st = explode(" ", $header[0]->time_sort);
        $f_time = substr($st[0], 0, 2);
        $l_time = substr($st[2], 0, 2);
        $time1 = strtotime($f_time . ':00');
        $time2 = strtotime($l_time . ':00');
        $difference = round(abs($time2 - $time1) / 3600, 0);

        $final_time = substr($difference, 0, 1);*/

        if (!empty($attendanceData)) {

            // set document information
            PDF::SetAuthor('HAMDARD UNIVERSITY');
            PDF::SetTitle('Student Attendance-' . $attendanceData[0]->offer_type);
            PDF::SetSubject('Student Attendance');
            PDF::SetKeywords('TCPDF, PDF, example, test, guide');

            // remove default header/footer
            PDF::setPrintHeader(false);
            PDF::setPrintFooter(false);

            // set default monospaced font
            // PDF::SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

            // set margins
            PDF::SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);

            // set auto page breaks
            PDF::SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

            // set image scale factor
            PDF::setImageScale(PDF_IMAGE_SCALE_RATIO);

            // Set the page orientation to landscape
            PDF::SetPageOrientation('P');

            // ---------------------------------------------------------

            // set font
            //PDF::SetFont('times', 20);

            // add a page
            PDF::AddPage();

            // set some text to print

            $image = public_path("/hr_emp_official_image/avatar.png");

            $img_base64_encoded = 'data:image/png;base64,' . base64_encode(file_get_contents($image));
            $imageContent = file_get_contents($img_base64_encoded);
            $path = tempnam(sys_get_temp_dir(), 'prefix');

            file_put_contents($path, $imageContent);

            PDF::SetFont('helvetica', 'R', 9);
            PDF::Text(2, 8, "Date: ");

            PDF::SetFont('helvetica', 'R', 9);
            PDF::Text(22, 8, date('d-M-y'));

            $logo = public_path("/assets/images/hu_emp_profile.jpg");

            PDF::Image($logo, 48, 1, 15, 15, 'JPG', '', 'T', false, 0, '', false, false, 0, false, false, false);

            // get the current page break margin
            $bMargin = PDF::getBreakMargin();

            $auto_page_break = PDF::getAutoPageBreak();

            PDF::SetAutoPageBreak(false, 0);

            $img_file = public_path("/assets/images/logo-hu-20.jpg");

            //PDF::Image($img_file, 25, 70, 150, 150, 'PNG', '', 'T', false, 300, '', false, false, 0);
            PDF::Image($img_file, 13, 35, 170, 170, '', '', 'T', false, 0, '', false, false, 0, false, false, false);

            PDF::SetAutoPageBreak($auto_page_break, $bMargin);

            PDF::setPageMark();

            PDF::SetFont('helvetica', 'B', 23);
            PDF::Text(60, 3, "HAMDARD UNIVERSITY");

            PDF::SetFont('helvetica', '', 10);
            PDF::Text(85, 13, $pro[0]->project);

            PDF::SetFont('helvetica', '', 10);
            PDF::Text(85, 18, $faculty_name[0]->faculty);

            PDF::SetFont('helvetica', 'B', 10);
            PDF::Text(2, 25, "Topic Covered:");

            PDF::SetFont('helvetica', 'R', 7);
            PDF::Text(2, 16, 'From the Desk of');

            PDF::SetFont('helvetica', 'B', 9);
            PDF::Text(24, 15, $attendanceData[0]->teacher);

            PDF::SetFont('helvetica', 'R', 9);
            PDF::Text(90, 25, "Offer No: ");

            PDF::SetFont('helvetica', 'B', 9);
            PDF::Text(105, 25, $attendanceData[0]->offer_no);

            PDF::SetFont('helvetica', 'R', 9);
            PDF::Text(90, 30, "Program: ");

            PDF::SetFont('helvetica', 'B', 9);
            PDF::Text(105, 30, $prog[0]->program_short_name);

            PDF::SetFont('helvetica', 'R', 9);
            PDF::Text(90, 35, "Time: ");

            PDF::SetFont('helvetica', 'B', 9);
            PDF::Text(105, 35, $time);

            PDF::SetFont('helvetica', 'R', 9);
            PDF::Text(90, 40, "Type: ");

            PDF::SetFont('helvetica', 'B', 9);
            PDF::Text(105, 40, $attendanceData[0]->offer_type);

            PDF::SetFont('helvetica', 'R', 9);
            PDF::Text(140, 25, "Day: ");

            PDF::SetFont('helvetica', 'B', 9);
            PDF::Text(150, 25, $class_day);

            PDF::SetFont('helvetica', 'R', 9);
            PDF::Text(140, 30, "Room: ");

            PDF::SetFont('helvetica', 'B', 9);
            PDF::Text(150, 30, $header[0]->room);

            PDF::SetFont('helvetica', 'R', 9);
            PDF::Text(140, 35, "Hour: ");

            PDF::SetFont('helvetica', 'B', 9);
            //PDF::Text(150, 35, $final_time);

            PDF::SetFont('helvetica', 'B', 12);
            PDF::Text(30, 52, $course_name[0]->course_code);

            PDF::SetFont('helvetica', 'B', 12);
            PDF::Text(50, 52, $course_name[0]->course_title);

            PDF::SetFont('helvetica', 'B', 12);
            PDF::Text(130, 52, 'BY');

            PDF::SetFont('helvetica', 'B', 12);
            PDF::Text(140, 52, $attendanceData[0]->teacher);

            // Display the attendance report
            $record = '<table cellpadding="3" border="1" style="font-size: 11px;" width="720">
                            <tr>
                                <td width="50"><strong>S.No</strong></td>
                                <td><strong>Student Id</strong></td>
                                <td><strong>Gr No</strong></td>
                                <td><strong>Student Name</strong></td>
                                <td><strong>P/A</strong></td>
                            </tr>';
            $i = 1;

            foreach ($attendanceData as $row) {
                $record .= '<tr>
                                <td>' . $i . '</td>
                                <td>' . $row->student_id . '</td>
                                <td></td>
                                <td>' . $row->student_name . '</td>
                                <td></td>
                            </tr>';
                $i++;
            }

            $record .= '</table>';

            /*echo $record;
            exit;*/

            PDF::writeHTMLCell(300, 120, 2, 60, $record, 0, 0, 0, true, '', true);
            //PDF::writeHTMLCell($w, $h, $x, $y, $html='', $border=0, $ln=0, $fill=0, $reseth=true, $align='', $autopadding=true)

            // ---------------------------------------------------------

            //Close and output PDF document
            PDF::Output('Student Attendance.pdf', 'I');

            //============================================================+
            // END OF FILE
            //============================================================+

        } else {

            // set document information
            PDF::SetAuthor('HAMDARD UNIVERSITY');
            PDF::SetTitle('Student Attendance');
            PDF::SetSubject('Student Attendance');
            PDF::SetKeywords('TCPDF, PDF, example, test, guide');

            // remove default header/footer
            PDF::setPrintHeader(false);
            PDF::setPrintFooter(false);

            // set default monospaced font
            // PDF::SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

            // set margins
            PDF::SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);

            // set auto page breaks
            PDF::SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

            // set image scale factor
            PDF::setImageScale(PDF_IMAGE_SCALE_RATIO);

            // Set the page orientation to landscape
            PDF::SetPageOrientation('L');

            // ---------------------------------------------------------

            // set font
            //PDF::SetFont('times', 20);

            // add a page
            PDF::AddPage();

            // set some text to print

            $image = public_path("/hr_emp_official_image/avatar.png");


            $img_base64_encoded = 'data:image/png;base64,' . base64_encode(file_get_contents($image));
            $imageContent = file_get_contents($img_base64_encoded);
            $path = tempnam(sys_get_temp_dir(), 'prefix');

            file_put_contents($path, $imageContent);

            PDF::SetFont('helvetica', 'R', 9);
            PDF::Text(2, 3, "Date: ");

            PDF::SetFont('helvetica', 'R', 9);
            PDF::Text(22, 3, date('d-M-y'));

            $logo = public_path("/assets/images/hu_emp_profile.jpg");

            PDF::Image($logo, 85, 1, 15, 15, 'JPG', '', 'T', false, 0, '', false, false, 0, false, false, false);

            // get the current page break margin
            $bMargin = PDF::getBreakMargin();

            $auto_page_break = PDF::getAutoPageBreak();

            PDF::SetAutoPageBreak(false, 0);

            $img_file = public_path("/assets/images/logo-hu-20.jpg");

            //PDF::Image($img_file, 25, 70, 150, 150, 'PNG', '', 'T', false, 300, '', false, false, 0);
            PDF::Image($img_file, 60, 35, 170, 170, '', '', 'T', false, 0, '', false, false, 0, false, false, false);

            PDF::SetAutoPageBreak($auto_page_break, $bMargin);

            PDF::setPageMark();

            PDF::SetFont('helvetica', 'B', 23);
            PDF::Text(98, 3, "HAMDARD UNIVERSITY");

            $text = "No Record Found";

            PDF::SetFont('helvetica', 'R', 12);
            //PDF::Text(10, 50, $text);
            PDF::SetXY(50, 50);
            PDF::Cell(200, 10, $text, 1, 0, 'C', false);

            PDF::Output('Student Attendance.pdf', 'I');
        }
    }

    public function studentAttendanceDetailReportWeekly(Request $request)
    {

        $user   = Session::get('userinfo');

        $emp_id = $user->emp_id;
        $offer_no = $request->offer_no;

        $program_detail = DB::table('all_offerings')
            // ->join('departments','departments.department_id','=','all_offerings.department_id')
            ->join('projects', 'projects.project_id', '=', 'all_offerings.project_id')
            ->join('faculties', 'faculties.faculty_id', '=', 'all_offerings.faculty_id')
            ->join('faculties', 'faculties.faculty_id', '=', 'all_offerings.faculty_id')
            ->join('courses', 'courses.course_id', '=', 'all_offerings.course_id')
            ->select('all_offerings.*', 'projects.project', 'faculties.faculty', 'courses.course_code')
            ->where('all_offerings.offer_no', $offer_no)
            ->first();

        $attendanceData = DB::select("select
        a.student_id,
        (select initcap(student_name) from students_enrollment where student_id=a.student_id) as Student_name,
        to_char(b.attendance_Date,'DDMM') as Day,
        to_number(to_char(b.attendance_Date,'YYMMDD')) as for_order,
        a.course_id,
        a.offer_type,
        a.course_title,
        a.emp_id,
        a.teacher as lecturer,
        a.offer_no,
        a.offer_id,
        nvl(b.attendance_status,'-') as attendance_status,
        b.occurance,
        b.sessions,
        (select project from projects where project_id=(select project_id from all_offerings where offer_no=a.offer_no)) project,
        (select Faculty from faculties where faculty_id=(select faculty_id from all_offerings where offer_no=a.offer_no)) Faculty,
        (select department_name from departments where department_id=(select department_id from all_offerings where offer_no=a.offer_no)) as Department
        from student_course_Reg_report a,student_attendance b
        where a.offer_no=b.offer_no
        and a.student_id=b.student_id
        and a.offer_no='$offer_no'
         order by for_order,Student_name ASC");

        $headingData = DB::select("   SELECT
           b.occurance,
           TO_CHAR(b.attendance_Date, 'DDMM') AS Day,
           b.sessions
            FROM
                student_course_Reg_report a
            JOIN
                student_attendance b ON a.offer_no = b.offer_no
            WHERE
                a.offer_no = '$offer_no'
            GROUP BY
           b.occurance,b.attendance_Date, b.sessions
           order by b.attendance_Date");

        $sessions = DB::table('student_attendance')
            ->select(DB::raw("TO_CHAR(attendance_Date, 'DDMM') AS Day"), 'occurance', 'sessions')
            ->join('students_enrollment', 'students_enrollment.student_id', '=', 'student_attendance.student_id')
            ->where('offer_no', '=', $offer_no)
            ->groupBy('occurance', 'attendance_Date', 'offer_no', 'sessions')
            ->orderBy('attendance_Date')
            ->get()
            ->toArray();

        $unique_student_ids = array_values(array_unique(array_column($attendanceData, "student_id")));

        if (!empty($unique_student_ids)) {


            $no_of_rows = count($unique_student_ids);
            // $unique_days = array_values(array_unique(array_column($attendanceData, "day")));
            $unique_days = array_column($sessions, "day");
            $occurance = array_column($sessions, "occurance");
            $session = array_column($sessions, "sessions");
            $percentage = [];

            $no_of_cols = count($unique_days);
            $ranges_rows = array_chunk(range(0, $no_of_rows - 1), 30);
            $ranges_cols = array_chunk(range(0, $no_of_cols - 1), 38);
            $html = '';
            $count = 0;
            $attend = '';

            for ($i = 0; $i < count($ranges_rows); $i++) {

                for ($j = 0; $j < count($ranges_cols); $j++) {
                    $html .= '<table class="table-container"><thead><tr><th style="font-size:12px !important; ">SNO</th><th style="font-size:12px !important; ">Student ID</th>';
                    $html .= "<th style='font-size:12px !important;text-align:left !important'>Student Name</th>";
                    for ($k = 0; $k < count($ranges_cols[$j]); $k++) {
                        $unique_day = substr($unique_days[$ranges_cols[$j][$k]], 0, 2); // Extracting first 2 digits
                        $unique_month = substr($unique_days[$ranges_cols[$j][$k]], 2, 2); // Extracting last 2 digits
                        $html .= '<th>' . $unique_day . '<br>' . $unique_month . ' <br>' . $session[$ranges_cols[$j][$k]] . '</th>';
                    }

                    $html .= '</tr></thead>';
                    for ($l = 0; $l < count($ranges_rows[$i]); $l++) {

                        $unique_id = $unique_student_ids[$ranges_rows[$i][$l]];
                        $sno = $ranges_rows[$i][$l] + 1;
                        $student_name = DB::table('students_enrollment')->where('student_id', $unique_id)->pluck('student_name')->first();
                        $html .= "<tbody><tr><td style='font-size:12px !important; '>" . $sno . "</td><td style='font-size:12px !important;;font-weight:500 '>" . $unique_id . "</td>";
                        $html .= "<td style='font-size:12px !important;text-align:left !important;font-weight:500 '>" . $student_name . "</td>";
                        if (!isset($percentage[$unique_id])) {
                            $percentage[$unique_id] = ['A' => 0, 'P' => 0, 'total' => 0, 'per' => 0, 'id' => $unique_id, 'name' => $student_name];
                        }

                        for ($k = 0; $k < count($ranges_cols[$j]); $k++) {

                            $days = $unique_days[$ranges_cols[$j][$k]];
                            $occurances = $occurance[$ranges_cols[$j][$k]];
                            $session_s = $session[$ranges_cols[$j][$k]];

                            $date = DateTime::createFromFormat('dm', $days);
                            $days_1 = strtoupper($date->format('m-d'));

                            $db = DB::table('student_attendance')
                                ->where('attendance_date', 'LIKE', '%' . $days_1 . '%')
                                ->where('offer_no', $offer_no)
                                ->where('occurance', $occurances)
                                ->where('sessions', $session_s)
                                ->where('student_id', $unique_id)
                                ->first();

                            if (!$db) {
                                $html .= '<td></td>';
                            } else {
                                foreach ($attendanceData as $attendance) {

                                    if ($attendance->day === $days && $attendance->student_id === $unique_id && $attendance->occurance === $occurances && $attendance->sessions === $session_s) {
                                        $attend = $attendance->attendance_status;

                                        if ($attend === 'A') {

                                            $var = $percentage[$unique_id]['A'];
                                            $percentage[$unique_id]['A'] = $var + 1;

                                            // dd($percentage[$unique_id]['A']);
                                        } else if ($attend === 'P') {

                                            $var = $percentage[$unique_id]['P'];
                                            $percentage[$unique_id]['P'] = $var + 1;
                                        }
                                        $total = $percentage[$unique_id]['total'];
                                        $percentage[$unique_id]['total'] = $total + 1;

                                        if (($percentage[$unique_id]['P'] + $percentage[$unique_id]['A']) !== 0) {
                                            $tage = ($percentage[$unique_id]['P'] / ($percentage[$unique_id]['P'] + $percentage[$unique_id]['A'])) * 100;
                                            $percentage[$unique_id]['per'] = round($tage);
                                        }
                                        $font_color = ($attend === 'A') ? 'red' : 'black'; // Set font color to red if attendance is 'A', otherwise black
                                        $html .= '<td style="color: ' . $font_color . ';font-size:10px">' . $attend . '</td>';
                                    }
                                }
                            }
                            $count = $k;
                        }
                        $html .= '</tr>';
                    }
                    $html .= '</tbody></table>';
                    // if ($i != count($ranges_rows) - 1) {
                    $html .= '<div style="page-break-inside:avoid;page-break-after:always"></div>';
                    // }
                }
            }

            $data = [
                'pcv' => $html,
                'percentage' => $percentage,
                'programs' => $program_detail
            ];

            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('examination.templates.absent_present', $data)->setPaper('a4', 'landscape');

            return $pdf->stream('attendance.pdf');
        } else {

            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('examination.templates.not_found')->setPaper('a4', 'landscape');

            return $pdf->stream('attendance.pdf');
        }
    }

    /*public function studentAttendanceDetailReportWeekly(Request $request)
    {
        $offer_no = $request->offer_no;


        $attendanceData = DB::select("select
        a.student_id,
        (select initcap(student_name) from students_enrollment where student_id=a.student_id) as Student_name,
        to_char(b.attendance_Date,'DDMM') as Day,
        to_number(to_char(b.attendance_Date,'YYMMDD')) as for_order,
        a.course_id,
        a.offer_type,
        a.course_title,
        a.emp_id,
        a.teacher as lecturer,
        a.offer_no,
        a.offer_id,
        nvl(b.attendance_status,'-') as attendance_status,
        b.occurance,
        b.sessions,
        (select project from projects where project_id=(select project_id from all_offerings where offer_no=a.offer_no)) project,
        (select Faculty from faculties where faculty_id=(select faculty_id from all_offerings where offer_no=a.offer_no)) Faculty,
        (select department_name from departments where department_id=(select department_id from all_offerings where offer_no=a.offer_no)) as Department
        from student_course_Reg_report a,student_attendance b
        where a.offer_no=b.offer_no
        and a.student_id=b.student_id
        and a.offer_no='$offer_no'
        order by for_order,Student_name ASC");

        $headingData = DB::select("SELECT
    b.occurance,
    TO_CHAR(b.attendance_Date, 'DDMM') AS Day,
    b.sessions
FROM
    student_course_Reg_report a
JOIN
    student_attendance b ON a.offer_no = b.offer_no
WHERE
    a.offer_no = '$offer_no'
GROUP BY
    b.occurance,b.attendance_Date, b.sessions
    order by b.attendance_Date");

        if (!empty($attendanceData)) {

            $offer_types = $attendanceData[0]->offer_type;
            $faculty = $attendanceData[0]->faculty;
            $course_title = $attendanceData[0]->course_title;
            $lecturer = $attendanceData[0]->lecturer;
            $project = $attendanceData[0]->project;
            $department = $attendanceData[0]->department;

            // set document information
            PDF::SetAuthor('HAMDARD UNIVERSITY');
            PDF::SetTitle('Student Attendance Percentage -' . $offer_types);
            PDF::SetSubject('Student Attendance Percentage');
            PDF::SetKeywords('TCPDF, PDF, example, test, guide');

            // remove default header/footer
            PDF::setPrintHeader(false);
            PDF::setPrintFooter(false);

            // set default monospaced font
            // PDF::SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

            // set margins
            PDF::SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);

            // set auto page breaks
            PDF::SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

            // set image scale factor
            PDF::setImageScale(PDF_IMAGE_SCALE_RATIO);

            // Set the page orientation to landscape
            PDF::SetPageOrientation('L');

            // ---------------------------------------------------------

            // set font
            //PDF::SetFont('times', 20);

            // add a page
            PDF::AddPage();

            // set some text to print

            $image = public_path("/hr_emp_official_image/avatar.png");

            $img_base64_encoded = 'data:image/png;base64,' . base64_encode(file_get_contents($image));
            $imageContent = file_get_contents($img_base64_encoded);
            $path = tempnam(sys_get_temp_dir(), 'prefix');

            file_put_contents($path, $imageContent);

            PDF::SetFont('helvetica', 'R', 9);
            PDF::Text(2, 3, "Date: ");

            PDF::SetFont('helvetica', 'R', 9);
            PDF::Text(22, 3, date('d-M-y'));

            PDF::SetFont('helvetica', 'R', 9);
            PDF::Text(2, 8, "Offer No: ");

            PDF::SetFont('helvetica', 'B', 9);
            PDF::Text(22, 8, $offer_no);

            PDF::SetFont('helvetica', 'R', 9);
            PDF::Text(2, 13, "Campus");

            PDF::SetFont('helvetica', 'B', 9);
            PDF::Text(22, 13, $project);

            PDF::SetFont('helvetica', 'R', 9);
            PDF::Text(2, 18, "Department");

            PDF::SetFont('helvetica', 'B', 9);
            PDF::Text(22, 18, $department);

            PDF::SetFont('helvetica', 'B', 9);
            PDF::Text(210, 6, $course_title);

            PDF::SetFont('helvetica', 'R', 9);
            PDF::Text(240, 11, 'By');

            PDF::SetFont('helvetica', 'B', 9);
            PDF::Text(230, 16, $lecturer);

            $logo = public_path("/assets/images/hu_emp_profile.jpg");

            PDF::Image($logo, 85, 1, 15, 15, 'JPG', '', 'T', false, 0, '', false, false, 0, false, false, false);

            // get the current page break margin
            $bMargin = PDF::getBreakMargin();

            $auto_page_break = PDF::getAutoPageBreak();

            PDF::SetAutoPageBreak(false, 0);

            $img_file = public_path("/assets/images/logo-hu-20.jpg");

            //PDF::Image($img_file, 25, 70, 150, 150, 'PNG', '', 'T', false, 300, '', false, false, 0);
            PDF::Image($img_file, 60, 35, 170, 170, '', '', 'T', false, 0, '', false, false, 0, false, false, false);

            PDF::SetAutoPageBreak($auto_page_break, $bMargin);

            PDF::setPageMark();

            PDF::SetFont('helvetica', 'B', 23);
            PDF::Text(98, 3, "HAMDARD UNIVERSITY");

            PDF::SetFont('helvetica', '', 10);
            PDF::Text(108, 13, $faculty);

            PDF::SetFont('helvetica', '', 10);
            PDF::Text(110, 18, "Student Attendance Percentage - " . $offer_types);

            // Group the attendance data by student
            $groupedData = [];
            $days = [];
            $sessions = [];

            foreach ($attendanceData as $row) {
                $studentId = $row->student_id;
                $day = $row->day;
                $attendanceStatus = $row->attendance_status;
                $session = $row->sessions;

                $groupedData[$studentId]['student_name'] = $row->student_name;

                if (!isset($groupedData[$studentId]['attendance'][$day])) {
                    $groupedData[$studentId]['attendance'][$day] = [];
                    $groupedData[$studentId]['session'][$day] = [];
                }

                $groupedData[$studentId]['attendance'][$day][] = $attendanceStatus;

                $groupedData[$studentId]['session'][$day][] = $session;

                if (!isset($days[$day][$row->occurance])) {
                    $days[$day][$row->occurance] = $day;
                    $sessions[$day][$row->occurance] = $session;
                }
                // else {
                //                    //$sessions[$day] = $session; // Update session count for existing day
                //                    //$groupedData[$studentId]['attendance'][$day] = $attendanceStatus;
                //                }
            }

            // Sort the days
            //sort($days);

            // Generate the attendance report
            //            $report = [];
            $dayCount = [];
            $sessionCount = [];

            foreach ($groupedData as $studentId => $data) {

                $attendance = isset($data['attendance']) ? $data['attendance'] : [];
                $sessionAttend = isset($data['session']) ? $data['session'] : [];

                $row = [
                    'student_id' => $studentId,
                    'student_name' => $data['student_name']
                ];

                $report[] = $row;
            }

            $totalSessionCount = 0;
            $record = '';

            // Display the attendance report
            $record .= '<table cellpadding="3" border="1" style="font-size: 9px">';
            $record .= '<tr>
                        <th colspan="3" width="180"><strong>Day <br>Month</strong></th>';

            $heading_c = [];
            foreach ($headingData as $itemh) {
                $record .= '<th width="20" align="center">' . $itemh->day . '</th>';
                $heading_c[] = $itemh->day;
            }
            $record .= '    <th align="center" width="30"><strong style="color: #ff0033;">A</strong></th>
                        <th align="center" width="30"><strong>P</strong></th>
                        <th align="center" width="30"><strong>Att%</strong></th>
                    </tr>
                    <tr>
                        <th colspan="3"><strong>Sessions</strong></th>';

            foreach ($headingData as $itemhs) {
                $totalSessionCount += $itemhs->sessions;
                $record .= '<th align="center">' . $itemhs->sessions . '</th>';
            }
            $record .= '    <th colspan="2"></th>
                        <th align="center">' . $totalSessionCount . '</th>
                  </tr>
                  <tr>
                      <th width="20"><strong>Sno</strong></th>
                      <th align="center" width="50"><strong>Student ID</strong></th>
                      <th colspan="100%" align="left"><strong>Student Name</strong></th>';
            $record .= '</tr>';
            $i = 1;

            $std_data = DB::select("SELECT
    a.student_id,
    c.student_name
 FROM student_course_Reg_report a
 JOIN student_attendance b ON a.offer_no = b.offer_no AND a.student_id = b.student_id
 JOIN students_enrollment_report c ON a.student_id = c.student_id
 WHERE a.offer_no = '$offer_no'
 GROUP BY a.student_id, c.student_name
 ORDER BY c.student_name ASC");


            $headingData = DB::select("   SELECT
    b.occurance,
    b.attendance_Date AS Day,
    b.sessions
FROM
    student_course_Reg_report a
JOIN
    student_attendance b ON a.offer_no = b.offer_no
WHERE
    a.offer_no = '$offer_no'
GROUP BY
    b.occurance,b.attendance_Date, b.sessions
    order by b.attendance_Date");

            foreach ($std_data as $row) {
                $n_std_id = $row->student_id;
                $record .= '<tr>';
                $record .= '<td align="center">' . $i . '</td>';
                $record .= '<td align="center">' . $row->student_id . '</td>';
                $record .= '<td width="110">' . $row->student_name . '</td>';

                $countP = 0;
                $countA = 0;
                $attSession = 0;
                $totalSession = 0;

                foreach ($headingData as $headget) {
                    $days = DB::select("SELECT
    b.sessions,
    b.attendance_Date AS day,
    COALESCE(b.attendance_status, '-') AS attendance_status
 FROM student_course_Reg_report a
 JOIN student_attendance b ON a.offer_no = b.offer_no AND a.student_id = b.student_id
 WHERE a.offer_no = '$offer_no' AND a.student_id = '$n_std_id' AND TRUNC(b.attendance_Date) = '" . date('Y-m-d', strtotime($headget->day)) . "' AND b.occurance = '$headget->occurance'
 ORDER BY b.attendance_Date");

                    if ($days != null) {
                        foreach ($days as $key => $day) {
                            $attendanceStatus = $day->attendance_status;

                            if ($attendanceStatus == "P") {
                                $countP += 1;
                                $attSession += $day->sessions;
                                $totalSession += $day->sessions;
                            } elseif ($attendanceStatus == "A") {
                                $countA += 1;
                                $totalSession += $day->sessions;
                            }

                            if ($attendanceStatus == "P") {
                                $record .= '<td>' . $attendanceStatus . '</td>';
                            } elseif ($attendanceStatus == "A") {
                                $record .= '<td style="color: #ff0033;">' . $attendanceStatus . '</td>';
                            } else {
                                $record .= '<td></td>';
                            }
                        }
                    } else {
                        //                        $countA += 1;
                        $record .= '<td style="color: orangered;"> </td>';
                    }
                    //                    Trial

                }
                $record .= '<td align="center" style="color: #ff0033;">' . $countA . '</td>
                  <td align="center">' . $countP . '</td>
                  <td align="center">' . ceil($attSession / $totalSession * 100) . '</td>
                  </tr>';

//                $record .= '</tr><td align="center">' . ceil($attSession / $totalSessionCount * 100) . '</td>';

                $i++;
            }
            $record .= '</table>';

            //echo $record;
            //exit;

            PDF::writeHTMLCell(294, 85, 2, 25, $record, 0, 0, 0, true, '', true);
            //PDF::writeHTMLCell($w, $h, $x, $y, $html='', $border=0, $ln=0, $fill=0, $reseth=true, $align='', $autopadding=true)


            // ---------------------------------------------------------

            //Close and output PDF document
            PDF::Output('Student Attendance Percentage ' . $offer_types . '.pdf', 'I');

            //============================================================+
            // END OF FILE
            //============================================================+

        } else {

            // set document information
            PDF::SetAuthor('HAMDARD UNIVERSITY');
            PDF::SetTitle('Student Attendance Percentage');
            PDF::SetSubject('Student Attendance Percentage');
            PDF::SetKeywords('TCPDF, PDF, example, test, guide');

            // remove default header/footer
            PDF::setPrintHeader(false);
            PDF::setPrintFooter(false);

            // set default monospaced font
            // PDF::SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

            // set margins
            PDF::SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);

            // set auto page breaks
            PDF::SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

            // set image scale factor
            PDF::setImageScale(PDF_IMAGE_SCALE_RATIO);

            // Set the page orientation to landscape
            PDF::SetPageOrientation('L');

            // ---------------------------------------------------------

            // set font
            //PDF::SetFont('times', 20);

            // add a page
            PDF::AddPage();

            // set some text to print

            $image = public_path("/hr_emp_official_image/avatar.png");

            $img_base64_encoded = 'data:image/png;base64,' . base64_encode(file_get_contents($image));
            $imageContent = file_get_contents($img_base64_encoded);
            $path = tempnam(sys_get_temp_dir(), 'prefix');

            file_put_contents($path, $imageContent);

            PDF::SetFont('helvetica', 'R', 9);
            PDF::Text(2, 3, "Date: ");

            PDF::SetFont('helvetica', 'R', 9);
            PDF::Text(22, 3, date('d-M-y'));

            $logo = public_path("/assets/images/hu_emp_profile.jpg");

            PDF::Image($logo, 85, 1, 15, 15, 'JPG', '', 'T', false, 0, '', false, false, 0, false, false, false);

            // get the current page break margin
            $bMargin = PDF::getBreakMargin();

            $auto_page_break = PDF::getAutoPageBreak();

            PDF::SetAutoPageBreak(false, 0);

            $img_file = public_path("/assets/images/logo-hu-20.jpg");

            //PDF::Image($img_file, 25, 70, 150, 150, 'PNG', '', 'T', false, 300, '', false, false, 0);
            PDF::Image($img_file, 60, 35, 170, 170, '', '', 'T', false, 0, '', false, false, 0, false, false, false);

            PDF::SetAutoPageBreak($auto_page_break, $bMargin);

            PDF::setPageMark();

            PDF::SetFont('helvetica', 'B', 23);
            PDF::Text(98, 3, "HAMDARD UNIVERSITY");

            $text = "No Record Found";

            PDF::SetFont('helvetica', 'R', 12);
            //PDF::Text(10, 50, $text);
            PDF::SetXY(50, 50);
            PDF::Cell(200, 10, $text, 1, 0, 'C', false);

            PDF::Output('Student Attendance Percentage.pdf', 'I');
        }
    }*/


    public function mark_student_attendance(Request $request)
    {
        try {
            DB::beginTransaction();
            //$rowid = $request->rowId;
            $attendance = $request->attendance;

            /*DB::statement("UPDATE student_attendance
              SET attendance_status = '".$row['att']."'
              WHERE ROWID = '".$row['rowId']."' AND attendance_date = '".$row['att_date']."' AND offer_no = '".$row['offer_no']."' ");*/

            foreach ($attendance as $row) {
                DB::statement("UPDATE student_attendance
          SET attendance_status = '" . $row['att'] . "'
          WHERE ROWID = '" . $row['rowId'] . "' AND offer_no = '" . $row['offer_no'] . "' ");
            }
            DB::commit();

            return redirect('enter/student/attendances')->with(['success' => 'Attendance record successfully']);
        } catch (\Exception $e) {
            DB::rollBack();

            return redirect('enter/student/attendances')->with(['errors' => 'Attendance update failed!']);
        }
    }
    public function testAttendanceReport()
    {

        $user = Session::get('userinfo');
        $emp_id = $user->emp_id;
        //$offer_no = $request->offer_no;
        $offer_no = '37210';


        $attendanceData = DB::select("select
 a.student_id,
 (select initcap(student_name) from students_enrollment where student_id=a.student_id) as Student_name,
 to_char(b.attendance_Date,'DDMM') as Day,
 to_number(to_char(b.attendance_Date,'YYMMDD')) as for_order,
 a.course_id,
 a.offer_type,
 a.course_title,
 a.emp_id,
 a.teacher as lecturer,
 a.offer_no,
 a.offer_id,
 nvl(b.attendance_status,'-') as attendance_status,
 b.occurance,
 b.sessions,
 (select project from projects where project_id=(select project_id from all_offerings where offer_no=a.offer_no)) project,
 (select Faculty from faculties where faculty_id=(select faculty_id from all_offerings where offer_no=a.offer_no)) Faculty,
 (select department_name from departments where department_id=(select department_id from all_offerings where offer_no=a.offer_no)) as Department
 from student_course_Reg_report a,student_attendance b
 where a.offer_no=b.offer_no
 and a.student_id=b.student_id
 and a.offer_no='$offer_no'
  order by for_order,Student_name ASC");

        //dd($attendanceData);

        $headingData = DB::select("   SELECT
    b.occurance,
    TO_CHAR(b.attendance_Date, 'DDMM') AS Day,
    b.sessions
FROM
    student_course_Reg_report a
JOIN
    student_attendance b ON a.offer_no = b.offer_no
WHERE
    a.offer_no = '$offer_no'
GROUP BY
    b.occurance,b.attendance_Date, b.sessions
    order by b.attendance_Date");
        //        dd($headingData);


        // Group the attendance data by student
        $groupedData = [];
        $days = [];
        $sessions = [];


        foreach ($attendanceData as $row) {
            $studentId = $row->student_id;
            $day = $row->day;
            $attendanceStatus = $row->attendance_status;
            $session = $row->sessions;

            $groupedData[$studentId]['student_name'] = $row->student_name;

            if (!isset($groupedData[$studentId]['attendance'][$day])) {
                $groupedData[$studentId]['attendance'][$day] = [];
                $groupedData[$studentId]['session'][$day] = [];
            }

            $groupedData[$studentId]['attendance'][$day][] = $attendanceStatus;

            $groupedData[$studentId]['session'][$day][] = $session;


            if (!isset($days[$day][$row->occurance])) {
                $days[$day][$row->occurance] = $day;
                $sessions[$day][$row->occurance] = $session;
            }
        }


        dd($groupedData);




        //$pdf = \Barryvdh\DomPDF\Facade\Pdf::loadHTML($record)->setPaper('a4', 'landscape');
        //$pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('accounts.finance.templates.test_attendance', $data)->setPaper('a4', 'landscape');

        //return $pdf->download('pcv.pdf');
    }


    public function attendanceOpen(Request $request)
    {
        $project = DB::table('OPENATTPROJECT')
            ->join('projects', 'OPENATTPROJECT.PROJECT_ID', '=', 'projects.PROJECT_ID')
            ->select(
                'OPENATTPROJECT.ID',
                'OPENATTPROJECT.ENTRY_BY',
                'OPENATTPROJECT.PROJECT_ID',
                'OPENATTPROJECT.CREATED_AT',
                'OPENATTPROJECT.NO_OF_DAYS',
                'projects.PROJECT'
            )
            ->get();

        $faculty = DB::table('OPENATTFACULTY')
            ->join('faculties', 'OPENATTFACULTY.faculty_id', '=', 'faculties.faculty_id')
            ->select(
                'OPENATTFACULTY.ID',
                'OPENATTFACULTY.ENTRY_BY',
                'OPENATTFACULTY.faculty_id',
                'OPENATTFACULTY.CREATED_AT',
                'OPENATTFACULTY.NO_OF_DAYS',
                'faculties.faculty'
            )
            ->get();

        $offerType = DB::table('OPENATTOFFERTYPE')
            ->join('faculties', 'OPENATTOFFERTYPE.faculty_id', '=', 'faculties.faculty_id')
            ->select(
                'OPENATTOFFERTYPE.ID',
                'OPENATTOFFERTYPE.ENTRY_BY',
                'OPENATTOFFERTYPE.offer_type',
                'OPENATTOFFERTYPE.CREATED_AT',
                'OPENATTOFFERTYPE.NO_OF_DAYS',
                'OPENATTOFFERTYPE.faculty_id',
                'faculties.faculty'
            )
            ->get();

        $individual = DB::table('OPENATTINDIVIDUAL')
            ->join('employees', 'OPENATTINDIVIDUAL.emp_id', '=', 'employees.emp_id')
            ->select(
                'OPENATTINDIVIDUAL.ID',
                'OPENATTINDIVIDUAL.ENTRY_BY',
                'OPENATTINDIVIDUAL.emp_id',
                'OPENATTINDIVIDUAL.CREATED_AT',
                'OPENATTINDIVIDUAL.NO_OF_DAYS',
                'employees.emp_name'
            )
            ->get();

        return view('examination.online_paper.attendance_open')->with([
            'project' => $project,
            'faculty' => $faculty,
            'offerType' => $offerType,
            'individual' => $individual
        ]);
    }


    public function attendanceOpenProject(Request $request)
    {
        $project = DB::table('projects')->select('project_id', 'project')->where('project_status', 'Active')->get();
        return view('examination.online_paper.project_form')->with(['project' => $project]);
    }


    public function attendanceOpenProjectSave(Request $request)
    {
        $user = Session::get('userinfo');
        $emp_id = $user->emp_id;

        $no_of_days = $request->no_of_days;
        $data = $request->projectAllow;
        $create_date = date('Y-m-d');

        foreach ($data as $item) {
            DB::table('openattproject')->insert(['entry_by' => $emp_id, 'project_id' => $item, 'created_at' => $create_date, 'no_of_days' => $no_of_days]);
        }

        return redirect('/attendance/open')->with(['success' => 'Record added successfully']);
    }


    public function attendanceOpenFaculty(Request $request)
    {
        $faculty = DB::table('faculties')->select('faculty_id', 'faculty')->where('enable_flag', 'Y')->get();
        return view('examination.online_paper.faculty_form')->with(['faculty' => $faculty]);
    }


    public function attendanceOpenFacultySave(Request $request)
    {
        $user = Session::get('userinfo');
        $emp_id = $user->emp_id;

        $no_of_days = $request->no_of_days;
        $data = $request->facultyAllow;
        $create_date = date('Y-m-d');

        foreach ($data as $item) {
            DB::table('OPENATTFACULTY')->insert(['entry_by' => $emp_id, 'faculty_id' => $item, 'created_at' => $create_date, 'no_of_days' => $no_of_days]);
        }

        return redirect('/attendance/open')->with(['success' => 'Record added successfully']);
    }


    public function attendanceOpenOfferType(Request $request)
    {
        $offerType = DB::table('all_offerings')
            ->select('OFFER_TYPE')
            ->distinct('OFFER_TYPE')
            ->get();

        $faculty = DB::table('faculties')->select('faculty_id', 'faculty')->where('enable_flag', 'Y')->get();

        return view('examination.online_paper.offer_type_form')->with(['offerType' => $offerType, 'faculty' => $faculty]);
    }


    public function attendanceOpenOfferTypeSave(Request $request)
    {
        $user = Session::get('userinfo');
        $emp_id = $user->emp_id;

        $no_of_days = $request->no_of_days;
        $data['record']['offer_type'] = $request->offerTypeAllow['offerType'];
        $data['record']['faculty_id'] = $request->offerTypeAllow['faculty'];
        $create_date = date('Y-m-d');


        foreach ($data as $item) {
            DB::table('OPENATTOFFERTYPE')->insert(['entry_by' => $emp_id, 'OFFER_TYPE' => $item['offer_type'], 'created_at' => $create_date, 'no_of_days' => $no_of_days, 'faculty_id' => $item['faculty_id']]);
        }

        return redirect('/attendance/open')->with(['success' => 'Record added successfully']);
    }


    public function attendanceOpenIndividual(Request $request)
    {
        $employees = DB::table('employees')->select('emp_id', 'emp_name')->where('emp_status', 'Active')->get();
        return view('examination.online_paper.individual_form')->with(['employees' => $employees]);
    }


    public function attendanceOpenIndividualSave(Request $request)
    {
        $user = Session::get('userinfo');
        $emp_id = $user->emp_id;

        $no_of_days = $request->no_of_days;
        $data = $request->employeeAllow;
        $create_date = date('Y-m-d');

        foreach ($data as $item) {
            DB::table('OPENATTINDIVIDUAL')->insert(['entry_by' => $emp_id, 'EMP_ID' => $item, 'created_at' => $create_date, 'no_of_days' => $no_of_days]);
        }

        return redirect('/attendance/open')->with(['success' => 'Record added successfully']);
    }
}
