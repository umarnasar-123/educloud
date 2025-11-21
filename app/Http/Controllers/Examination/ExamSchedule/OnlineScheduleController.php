<?php

namespace App\Http\Controllers\Examination\ExamSchedule;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Session;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;
use Dompdf\Dompdf;
use Dompdf\Options;

class OnlineScheduleController extends Controller
{
    public function create(Request $request)
    {
        $offers = [];
        $table = [];
        $offer_type = DB::select("
       select to_char('Spring-'||to_number(to_char(sysdate,'YYYY')-3)) type1,to_char('Spring-'||to_number(to_char(sysdate,'YYYY')-3)) type2 from dual
union all
select to_char('Summer-'||to_number(to_char(sysdate,'YYYY')-3)) type1,to_char('Summer-'||to_number(to_char(sysdate,'YYYY')-3)) type2 from dual
union all
select to_char('Fall-'||to_number(to_char(sysdate,'YYYY')-3)) type1,to_char('Fall-'||to_number(to_char(sysdate,'YYYY')-3)) type2 from dual
union all
select to_char('Spring-'||to_number(to_char(sysdate,'YYYY')-2)) type1,to_char('Spring-'||to_number(to_char(sysdate,'YYYY')-2)) type2 from dual
union all
select to_char('Summer-'||to_number(to_char(sysdate,'YYYY')-2)) type1,to_char('Summer-'||to_number(to_char(sysdate,'YYYY')-2)) type2 from dual
union all
select to_char('Fall-'||to_number(to_char(sysdate,'YYYY')-2)) type1,to_char('Fall-'||to_number(to_char(sysdate,'YYYY')-2)) type2 from dual
union all
select to_char('Spring-'||to_number(to_char(sysdate,'YYYY')-1)) type1,to_char('Spring-'||to_number(to_char(sysdate,'YYYY')-1)) type2 from dual
union all
select to_char('Summer-'||to_number(to_char(sysdate,'YYYY')-1)) type1,to_char('Summer-'||to_number(to_char(sysdate,'YYYY')-1)) type2 from dual
union all
select to_char('Fall-'||to_number(to_char(sysdate,'YYYY')-1)) type1,to_char('Fall-'||to_number(to_char(sysdate,'YYYY')-1)) type2 from dual
union all
select to_char('Spring-'||to_number(to_char(sysdate,'YYYY'))) type1,to_char('Spring-'||to_number(to_char(sysdate,'YYYY'))) type2 from dual
union all
select to_char('Summer-'||to_number(to_char(sysdate,'YYYY'))) type1,to_char('Summer-'||to_number(to_char(sysdate,'YYYY'))) type2 from dual
union all
select to_char('Fall-'||to_number(to_char(sysdate,'YYYY'))) type1,to_char('Fall-'||to_number(to_char(sysdate,'YYYY'))) type2 from dual
       ");
        $project = DB::select("select project,project_id from projects order by project_id");
        $faculty = DB::select("select faculty,faculty_id from faculties order by faculty");

        return view('examination.exam_schedule.online_schedule.index', [
            'offers' => $offers,
            'offer_type' => $offer_type,
            'project' => $project,
            'faculty' => $faculty,
            'table' => $table
        ]);
    }

    public function result(Request $request)
    {
        $offers = DB::table('EXAMTIMETABLE_HEADER as a')
            ->select(
                'a.EXAM_ID',
                'a.EXAM_TYPE',
                'a.PROJECT_ID',
                'a.FACULTY_ID',
                'a.OFFER_IDS',
                'a.INCLUDE_LAB_COURSES',
                'a.NO_OF_SESSIONS',
                'a.TOTAL_SEATS',
                'a.ENTRY_USER',
                'a.ENTRY_DATE',
                DB::raw('(SELECT emp_name FROM employees WHERE emp_id = a.entry_user) as Schedule_by'),
                DB::raw("'Adjust' as Adjust"),
                DB::raw("'Exam Date' as Exam_Date"),
                DB::raw("'Room Plan' as Room_Plan"),
                DB::raw("'Report' as Reports"),
                'a.Status_For_Student'
            )
            ->where('a.PROJECT_ID', $request->project)
            ->where('a.FACULTY_ID', $request->faculty)
            ->where('a.OFFER_TYPE', $request->offer)
            ->orderByDesc('a.EXAM_ID')
            ->get();


        $table = DB::table('course_offering as a')
            ->select(
                'a.offer_id',
                'a.offer_type',
                'a.REG_START_DATE',
                'a.REG_END_DATE',
                'a.EVALUATION_DATE',
                'a.ACTIVITY_END_DATE',
                'a.project_id',
                DB::raw('(SELECT project FROM projects WHERE project_id = a.project_id) as Project'),
                'a.program_id',
                DB::raw('(SELECT program_name FROM programs WHERE program_id = a.program_id) as program')
            )
            ->where('a.project_id', $request->project)
            ->whereIn('a.program_id', function ($query) use ($request) {
                $query->select('program_id')
                    ->from('programs')
                    ->where('faculty_id', $request->faculty)
                    ->whereIn('department_id', function ($subQuery) {
                        $subQuery->select('department_id')
                            ->from('departments');
                    });
            })
            ->where('a.offer_type', $request->offer)
            ->orderBy('a.offer_id')
            ->get();

        $offer_type = DB::select("
    select to_char('Spring-'||to_number(to_char(sysdate,'YYYY')-3)) type1,to_char('Spring-'||to_number(to_char(sysdate,'YYYY')-3)) type2 from dual
union all
select to_char('Summer-'||to_number(to_char(sysdate,'YYYY')-3)) type1,to_char('Summer-'||to_number(to_char(sysdate,'YYYY')-3)) type2 from dual
union all
select to_char('Fall-'||to_number(to_char(sysdate,'YYYY')-3)) type1,to_char('Fall-'||to_number(to_char(sysdate,'YYYY')-3)) type2 from dual
union all
select to_char('Spring-'||to_number(to_char(sysdate,'YYYY')-2)) type1,to_char('Spring-'||to_number(to_char(sysdate,'YYYY')-2)) type2 from dual
union all
select to_char('Summer-'||to_number(to_char(sysdate,'YYYY')-2)) type1,to_char('Summer-'||to_number(to_char(sysdate,'YYYY')-2)) type2 from dual
union all
select to_char('Fall-'||to_number(to_char(sysdate,'YYYY')-2)) type1,to_char('Fall-'||to_number(to_char(sysdate,'YYYY')-2)) type2 from dual
union all
select to_char('Spring-'||to_number(to_char(sysdate,'YYYY')-1)) type1,to_char('Spring-'||to_number(to_char(sysdate,'YYYY')-1)) type2 from dual
union all
select to_char('Summer-'||to_number(to_char(sysdate,'YYYY')-1)) type1,to_char('Summer-'||to_number(to_char(sysdate,'YYYY')-1)) type2 from dual
union all
select to_char('Fall-'||to_number(to_char(sysdate,'YYYY')-1)) type1,to_char('Fall-'||to_number(to_char(sysdate,'YYYY')-1)) type2 from dual
union all
select to_char('Spring-'||to_number(to_char(sysdate,'YYYY'))) type1,to_char('Spring-'||to_number(to_char(sysdate,'YYYY'))) type2 from dual
union all
select to_char('Summer-'||to_number(to_char(sysdate,'YYYY'))) type1,to_char('Summer-'||to_number(to_char(sysdate,'YYYY'))) type2 from dual
union all
select to_char('Fall-'||to_number(to_char(sysdate,'YYYY'))) type1,to_char('Fall-'||to_number(to_char(sysdate,'YYYY'))) type2 from dual
    ");

        $project = DB::table('projects')
            ->select('project', 'project_id')
            ->orderBy('project_id')
            ->get();

        $faculty = DB::table('faculties')
            ->select('faculty', 'faculty_id')
            ->orderBy('faculty')
            ->get();

        $activity = DB::table('ONLINE_PAPER_SUBMISSION_SCHEDULE')
            ->distinct()
            ->select('activity as a', 'activity as b')
            ->get();

        return view('examination.exam_schedule.online_schedule.index', [
            'offers' => $offers,
            'offer_type' => $offer_type,
            'project' => $project,
            'faculty' => $faculty,
            'activity' => $activity,
            'table' => $table
        ]);
    }


    //     public function examAttendanceReport($exam_id,$session_no)

    //     {
    // // dd($exam_id,$session_no);
    //         $authUser = Auth::user()->emp_name ?? 'Guest'; 
    //         $currentDate = Carbon::now()->format('D d M Y (g:i A)'); 
    //         // dd($authUser,$currentDate);

    //         $header_data = DB::table('examtimetable_header as a')
    //         ->leftJoin('projects as p', 'a.project_id', '=', 'p.project_id')
    //         ->leftJoin('faculties as f', 'a.faculty_id', '=', 'f.faculty_id')
    //         ->where('a.exam_id', $exam_id)
    //         ->select([
    //             'p.project',
    //             'f.faculty',
    //             'a.exam_type',
    //         ])
    //         ->first();
    //         // dd($header_data);

    //         $offer_nos = DB::table('student_course_Reg_Report as a')
    //         ->join('examtimetable as b', 'a.offer_no', '=', 'b.offer_no')
    //         ->where('b.exam_id', $exam_id)
    //         ->where('b.session_no', $session_no)
    //         ->select('a.offer_no')
    //         ->groupBy('a.offer_no')
    //         ->orderBy('a.offer_no', 'ASC')
    //         ->get();

    //     $studentsByOfferNo = [];

    //     foreach ($offer_nos as $offer) {
    //         $students = DB::table('student_course_Reg_Report as a')
    //             ->join('examtimetable as b', 'a.offer_no', '=', 'b.offer_no')
    //             ->leftJoin('all_offerings as ao', 'ao.offer_no', '=', 'a.offer_no')
    //             ->leftJoin('semesters as s', 's.semester_id', '=', 'a.offerno_semester_id')
    //             ->leftJoin('projects as p', 'a.project_id', '=', 'p.project_id')
    //             ->leftJoin('faculties as f', 'a.faculty_id', '=', 'f.faculty_id')
    //             ->leftJoin('programs as prog', 'a.offerno_program_id', '=', 'prog.program_id')
    //             ->where('b.exam_id', $exam_id)
    //             ->where('b.session_no', $session_no)
    //             ->where('a.offer_no', $offer->offer_no)
    //             ->select([
    //                 'p.project',
    //                 'f.faculty',
    //                 'a.student_id',
    //                 'a.student_exam_room as Room_no',
    //                 'b.exam_date as Exam_Date',
    //                 'b.exam_time as Exam_Time',
    //                 'b.course_id',
    //                 'b.course_title',
    //                 'ao.teacher as lecturer',
    //                 's.semester_name as Semester',
    //                 'a.offer_no',
    //                 'a.offerno_program_id',
    //                 'prog.program_short_name as program_name',
    //                 'a.base_offer_id',
    //                 'a.MID_ADMITCARD_STATUS',
    //                 'a.FINAL_ADMITCARD_STATUS'
    //             ])
    //             ->orderBy('a.student_id', 'ASC')
    //             ->get()->toArray();

    //         $studentsByOfferNo[$offer->offer_no] = $students;
    //     }

    //     dd($studentsByOfferNo);

    //         $data = [
    //             'exam_details' => $students
    //         ];

    //         $pdf = Pdf::loadView('examination.exam_attendance_sheet', $data)->setPaper('a4', 'landscape');

    //         return $pdf->stream('exam_attendance_sheet.pdf');
    //     }



    public function examAttendanceReport(Request $request, $exam_id, $session_no)
    {
        $withPicture = $request->query('with_picture', 0);

        $header_data = DB::table('examtimetable_header as a')
            ->leftJoin('projects as p', 'a.project_id', '=', 'p.project_id')
            ->leftJoin('faculties as f', 'a.faculty_id', '=', 'f.faculty_id')
            ->where('a.exam_id', $exam_id)
            ->select([
                'a.project_id',
                'p.project',
                'a.faculty_id',
                'f.faculty',
                'a.exam_type',
                'a.offer_type',
            ])
            ->first();


        $project_id = $header_data->project_id;
        $faculty_id = $header_data->faculty_id;
        $faculty = $header_data->faculty;
        $project = $header_data->project;
        $exam_type = $header_data->exam_type;
        $offer_type = $header_data->offer_type;
        $with_picture = 1;

        $project = DB::table('projects')->select('*')->where('project_id', $project_id)->first();

        $examTimeTableQuery = DB::select("
SELECT 
    b.exam_date AS Exam_Date,
    b.exam_time AS Exam_Time,
    NVL(r.student_exam_Room, '-') AS student_exam_room,
    a.course_id,
    b.course_title,
    a.emp_id,
    a.offer_no,
    a.offer_no,
    a.offer_id
FROM student_plus_teacher_schedule a
JOIN examtimetable b ON a.offer_no = b.offer_no
JOIN student_course_registeration r ON a.offer_no = r.offer_no
LEFT JOIN (
    SELECT student_id, offer_no, NVL(student_exam_Room, '-') AS student_exam_Room
    FROM student_course_registeration
) r ON a.offer_no = r.offer_no
WHERE 
    b.exam_id = '$exam_id'
    AND b.session_no = '$session_no'
GROUP BY 
    b.exam_date, 
    b.exam_time, 
    a.offer_no, 
    a.course_id, 
    b.course_title, 
    a.emp_id, 
    a.offer_id, 
    r.student_exam_Room
ORDER BY
    a.offer_no,
    b.exam_date
");

        // dd($examTimeTableQuery);
        //     $examTimeTableQuery = DB::select("
        //     SELECT et.exam_id, et.session_no, et.offer_no, et.course_id, et.course_title, 
        //            et.exam_date, et.entry_user, et.exam_time, et.program_id, et.emp_id, 
        //            et.admitcard_flag, 
        //            COALESCE(MAX(scr.student_exam_room), '-') AS student_exam_room,
        //            COALESCE(s.semester_name, '-') AS semester_name
        //     FROM examtimetable et
        //     LEFT JOIN student_course_registeration scr ON scr.offer_no = et.offer_no
        //     LEFT JOIN semesters s ON scr.offerno_semester_id = s.semester_id
        //     WHERE et.exam_id = ? AND et.session_no = ?
        //     GROUP BY et.offer_no, et.exam_id, et.session_no, et.course_id, et.course_title, 
        //              et.exam_date, et.entry_user, et.exam_time, et.program_id, et.emp_id, 
        //              et.admitcard_flag, s.semester_name
        // ", [$exam_id, $session_no]);

        // dd($examTimeTableQuery); 
        $total_std = 0;
        $section = '';
        $totalPages = count($examTimeTableQuery);

        foreach ($examTimeTableQuery as $index =>  $item) {

            $offer_no_info = DB::table('all_offerings as a')
                ->leftJoin('semesters as s', 'a.semester_id', '=', 's.semester_id')
                ->leftJoin('programs as p', 'a.program_id', '=', 'p.program_id')
                ->where('a.offer_no', $item->offer_no)
                ->select('a.*', 's.semester_name', 'p.program_short_name')
                ->first();

            $currentPage = $index + 1;
            $examTimeTableSchedule = DB::select("select ROWIDTOCHAR(ROWID) id,
        EXAM_ID,
        EXAM_TYPE,
        offer_type,
        PROJECT_ID,
        FACULTY_ID,
        (select faculty from faculties where faculty_id=a.FACULTY_ID) as faculty,
        OFFER_IDS,
        INCLUDE_LAB_COURSES,
        NO_OF_SESSIONS,
        TOTAL_SEATS,
        ENTRY_USER,
        (select emp_name from employees where emp_id=a.entry_user) as Schedule_by,
        'Adjust' as Adjust,
        'Exam Date' as Exam_Date,
        'Room Plan' as Room_Plan,
        'Report' as Reports,
        Status_For_Student
        from EXAMTIMETABLE_HEADER a
        where project_id='$project_id'
        and   faculty_id='$faculty_id'
        and   offer_type='$offer_type'
        and exam_id='$exam_id'");

            $userutl = 'https://ums.hamdard.edu.pk/public/assets/images/favicon.png';
            $headers = @get_headers($userutl);
            if (!$headers || strpos($headers[0], '404') !== false) {
                $userutl = 'http://localhost/public/assets/images/favicon.png';
            }

            // $courseCode = DB::table('course_offering_detail as cod')
            //     ->leftJoin('courses as c', 'c.COURSE_ID', '=', 'cod.COURSE_ID')
            //     ->leftJoin('employees as emp', 'cod.emp_id', '=', 'emp.emp_id')
            //     ->leftJoin('course_offering as co', 'cod.offer_id', '=', 'co.offer_id')
            //     ->leftJoin('programs as p', 'co.program_id', '=', 'p.program_id')
            //     ->where('co.OFFER_TYPE', $offer_type)
            //     ->where('co.project_id', $project_id)
            //     ->where('p.faculty_id', $faculty_id)
            //     ->where('p.PROGRAM_STATUS', 'Active')
            //     ->where('cod.offer_no', $item->offer_no)
            //     ->select(
            //         'emp.emp_id',
            //         'cod.OFFER_NO',
            //         'c.course_code',
            //         'c.COURSE_TITLE',
            //         'c.course_id',
            //         'emp.emp_name',
            //         'c.thy_or_lab',
            //         'cod.section',
            //         'p.program_short_name'
            //     )
            //     ->get();

            if ($item->exam_date != '') {
                $exam_date = date('d-M-Y', strtotime($item->exam_date));
            } else {
                $exam_date = '';
            }

            $dateTime = date('D d M Y (h:i A)');
            $totalIterations = count($examTimeTableQuery);

if($item->student_exam_room == '-'){

            $studentWithPictures = DB::select("
            SELECT 
                a.student_id,
                (SELECT student_name FROM students_enrollment WHERE student_id = a.student_id) AS student_name,
                b.exam_date AS Exam_Date,
                b.exam_time AS Exam_Time,
                (SELECT NVL(student_exam_Room, '-') 
                 FROM student_course_registeration 
                 WHERE student_id = a.student_id AND offer_no = a.offer_no) AS Room_No,
                a.course_id,
                b.course_title,
                a.emp_id,
                a.offer_no,
                a.offer_id,
                r.FINAL_ADMITCARD_STATUS,
                r.MID_ADMITCARD_STATUS,
                CASE 
                    WHEN '$with_picture' IN (1, 3) THEN 
                        (SELECT pic FROM students_pictures WHERE student_id = a.student_id) 
                    ELSE NULL 
                END AS picture
            FROM student_plus_teacher_schedule a
             JOIN examtimetable b ON a.offer_no = b.offer_no
             JOIN student_course_registeration r ON a.student_id = r.student_id AND a.offer_no = r.offer_no
            WHERE 
                b.exam_id = '$exam_id'
                AND b.session_no = '$session_no'
                AND (a.offer_no = '$item->offer_no' OR '$item->offer_no' = '0')
            ORDER BY student_name ASC
        ");
        
}else{




            $studentWithPictures = DB::select("
        SELECT 
            a.student_id,
            (SELECT student_name FROM students_enrollment WHERE student_id = a.student_id) AS student_name,
            b.exam_date AS Exam_Date,
            b.exam_time AS Exam_Time,
            (SELECT NVL(student_exam_Room, '-') 
             FROM student_course_registeration 
             WHERE student_id = a.student_id AND offer_no = a.offer_no) AS Room_No,
            a.course_id,
            b.course_title,
            a.emp_id,
            a.offer_no,
            a.offer_id,
            r.FINAL_ADMITCARD_STATUS,
            r.MID_ADMITCARD_STATUS,
            CASE 
                WHEN '$with_picture' IN (1, 3) THEN 
                    (SELECT pic FROM students_pictures WHERE student_id = a.student_id) 
                ELSE NULL 
            END AS picture
        FROM student_plus_teacher_schedule a
         JOIN examtimetable b ON a.offer_no = b.offer_no
         JOIN student_course_registeration r ON a.student_id = r.student_id AND a.offer_no = r.offer_no
        WHERE 
            b.exam_id = '$exam_id'
            AND b.session_no = '$session_no'
   AND (a.offer_no = '$item->offer_no' OR NVL('$item->offer_no', 0) = 0)
            AND r.student_exam_room= '$item->student_exam_room'
        ORDER BY student_name ASC
    ");

}
            // dd($studentWithPictures);
            $section .= '
<table  cellpadding="0" cellspacing="0" style="border-collapse: collapse; width: 100%; font-family: Arial, sans-serif;">
<thead>

<tr>
<td style="border: none; text-align: left; padding: 0; white-space: nowrap; vertical-align: top;">
<div class="logo" style="width: 100px; height: auto; display: inline-block;">
  <img src="' . $userutl . '" style="max-width: 100%; height: auto;" />
</div>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
</td>

<td style="border: none; text-align: left; padding: 0; white-space: nowrap; vertical-align: top;" colspan="7">
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<div style="display: inline-block; margin-top: 16px;margin-bottom: -18px;">
  <strong style="font-size: 19px;">HAMDARD UNIVERSITY</strong><br>
  <p style="font-size: 14px; ">
    ' . $project->project . '<br>
    ' . $examTimeTableSchedule[0]->faculty . '
  </p>
</div>
</td>
<td colspan="2" style="text-align: left; border: none; white-space: nowrap; vertical-align: top;">
<div style="margin-top:26px;margin-left: 26px">

<p style="font-size: 13px; margin: 0;">' . $dateTime . '</p>
</div>
</td>
</tr>

<tr>

<td colspan="10" style="border: none; white-space: nowrap; width: 100%; text-align: left; overflow: hidden;">
<strong style="margin-left: -8px;">Exam Attendance Sheet - ' . $examTimeTableSchedule[0]->exam_type . ' ' . $examTimeTableSchedule[0]->offer_type . '</strong>
<span style="font-size: 13px; padding: 0; margin-left: -8px;">From the Desk of</span>
<span style="font-size: 14px; font-weight: bold; padding: 0; margin-left: -5px;">' . Auth::user()->emp_name . '</span>
</td>

</tr>

<tr style="margin:0px;padding:0px;"><td colspan="10" style="border: none;margin:0px;padding:0px;">
<div class="border"></div>
<div style="font-size: 11px;">
    Subject: <span style="font-weight: bold;">' . $item->course_title . '</span> | 
    Prg: <span style="font-weight: bold;">' . $offer_no_info->program_short_name . '</span> | 
    Off No: <span style="font-weight: bold;">' . $item->offer_no . '</span> 
   
      </div>
      <div style="font-size: 11px;">
    Sem: <span style="font-weight: bold;">' . $offer_no_info->semester_name . '</span> |
    Lecturer: <span style="font-weight: bold;">' . $offer_no_info->teacher . '</span> | 
    Room: <span style="font-weight: bold;">' . $item->student_exam_room . '</span> | 
    Date: <span style="font-weight: bold;">' . $exam_date . '</span> | 
    Time: <span style="font-weight: bold;">' . $item->exam_time . '    </span>
      </div>
</td></tr>
         
                     <tr style="font-size: 12px; background-color: #e1e1e2; text-align: center; font-weight: bold;">
                        <td style="width:5%; padding: 5px;text-align: center">S.No.</td>
                        <td style="width:12%; white-space: nowrap; padding: 5px;text-align: left">Student ID</td>
                        <td style="width:22%; padding: 5px;text-align: left">Student Name</td>
                        <td style="width:6%; padding: 5px;text-align: center">Att(%)</td>
                        <td style="width:3%; padding: 5px;text-align: center">Mid</td>
                        <td style="width:3%; padding: 5px;text-align: center">Final</td>
                        <td style="width:10%; padding: 5px;text-align: center; max-height: 2em; line-height: 1em; overflow: hidden; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical;">
                            Answer Sheet No(s)
                        </td>
                        <td style="width:6%; padding: 5px;text-align: center" colspan="2">Remarks (if any)</td>
                        <td style="width:23%; padding: 5px;text-align: center">Student Signature</td>
                    </tr>
                    </thead>';

                    

            $total_std = count($studentWithPictures);
            // dd($studentWithPictures);
            $section .= '';
            $section .= '<tbody>';
            $i = 1;
            $sno = 1;
            foreach ($studentWithPictures as $key => $od) {
                if ($withPicture == 1) {
                    if (!empty($od->picture)) {
                        $image = 'data:image/jpeg;base64,' . base64_encode($od->picture);
                    } else {
                        $image = public_path('/assets/images/avatar.png'); // Fallback image
                    }
                } else {
                    $image = "";
                }

                $std_info_1 = DB::table('students_enrollment_report')->where('student_id', $od->student_id)->first();

                $text_color_line_through = "";
                $text_color_line_through_text = "";
                if ($od->offer_no) {
                    $std_att = DB::table('individual_std_attendance_per')->where('student_id', $od->student_id)->where('offer_no', $od->offer_no)->first();
                    $get_req_att_per = DB::table('course_offering')->where('offer_id', $od->offer_id)->first();

                    if (isset($get_req_att_per)) {
                        $required_per = $get_req_att_per->req_attendance_per;
                    } else {
                        $required_per = null;
                    }

                    // dd($std_att,$get_req_att_per);
                    if (isset($std_att->per) && $required_per != null) {
                        if ($std_att->per >= $required_per || $std_info_1->faculty_id == 1 && $std_att->per >= 70 || strpos($std_info_1->class_code, 'TechDC') !== false && $std_att->per >= 60) {
                            $std_attendance = "Y";
                            $text_color_line_through = "";
                        } else {
                            $std_attendance = "N";
                            $text_color_line_through_text = "Not Allowed";

                            $text_color_line_through = "color:red;text-decoration: line-through;";
                        }
                        // dd(1);

                    } else {
                        $std_attendance = "Y";
                    }
                    if (($std_info_1->project_id == "10" && $std_info_1->program_id == "252" || $std_info_1->project_id == "10" && $std_info_1->program_id == "253" || $std_info_1->project_id == "10" && $std_info_1->program_id == "245")) {
                        $std_attendance = "Y";
                        $text_color_line_through = "";
                    }
                } else {
                    $std_attendance = "N";
                }
                $attendance_percentage = isset($std_att->per) ? $std_att->per . '%' : '0%';

                // Apply line-through styling if attendance is 0%
                if (!isset($std_att->per) || $std_att->per == 0) {
                    $text_color_line_through = "color:red;text-decoration: line-through;";
                }

                $section .= '<tr style="font-size: 12px; text-align: center;' . $text_color_line_through . '">
            <td style="text-align: center;">' . $sno . '</td>
            <td>' . $od->student_id . '</td>
            <td style="text-align: left">' . $od->student_name . '</td>
            <td>' . $attendance_percentage . '</td>
            <td>' . $od->mid_admitcard_status . '</td>
            <td>' . $od->final_admitcard_status . '</td>
            <td></td>
            <td colspan="2"></td>
           
            <td style="padding:0;margin:0;text-align: right;">
            ' . $text_color_line_through_text . '
                <img src="' . $image . '" width="60" height="60">
            </td>
        </tr>';

//                 if ($i % 10 == 0) {
//                     $section .= '
                            
// <tr>
//     <td style="border: none; font-size:10px; text-align: center;" colspan="2"> </td>
//     <td style="border: none; font-size:10px; text-align: center;" colspan="2"> </td>
//     <td style="border: none; font-size:10px; text-align: center;" colspan="4"> </td>
//     <td style="border: none; font-size:10px; text-align: center;" colspan="2"><br>Present_______________________</td>
// </tr>
// <tr>
//     <td style="border: none; font-size:10px; text-align: center;" colspan="2"> _____________________ <br>Invigilator`s Name & Sign</td>
//     <td style="border: none; font-size:10px; text-align: center;" colspan="2">__________________________ <br>Supporting Staff`s Name & Sign</td>
//     <td style="border: none; font-size:10px; text-align: center;" colspan="4">_________________________ <br>Chief Invigilator`s Name & Sign</td>
//     <td style="border: none; font-size:10px; text-align: center;" colspan="2">Absent_______________________</td>
// </tr>


//                         ';
//                     // $sno = 1;
//                 }


                // if ($i % 10 != 0) {
                    $sno++;
                // }
                $i++;
            }

            if ($total_std % 11 != 0) {
                $section .= '
<tr>
    <td style="border: none; font-size:10px; text-align: center;" colspan="2"> </td>
    <td style="border: none; font-size:10px; text-align: center;" colspan="2"> </td>
    <td style="border: none; font-size:10px; text-align: center;" colspan="4"> </td>
    <td style="border: none; font-size:10px; text-align: center;" colspan="2"><br>Present_______________________</td>
</tr>
<tr>
    <td style="border: none; font-size:10px; text-align: center;" colspan="2"> _____________________ <br>Invigilator`s Name & Sign</td>
    <td style="border: none; font-size:10px; text-align: center;" colspan="2">__________________________ <br>Supporting Staff`s Name & Sign</td>
    <td style="border: none; font-size:10px; text-align: center;" colspan="4">_________________________ <br>Chief Invigilator`s Name & Sign</td>
    <td style="border: none; font-size:10px; text-align: center;" colspan="2">Absent_______________________</td>
</tr>


';
                // $sno = 1;
            }

            $section .= '</tbody></table>';

            $section .= '
    <div style="page-break-inside:avoid;page-break-after:always"></div>
    
    ';
        } //Foreach

        $data = [
            'section' => $section
        ];
        // $pdf = PDF::setOptions(['isHTML5ParserEnabled' => true, 'isRemoteEnabled' => true, 'isPhpEnabled' => true]);
        // $pdf = Pdf::loadView('examination.templates.exam_attendance_sheet_with_picture', $data)->setPaper('A4', 'portrait');
        // $pdf->render();

        $pdf = PDF::loadView('examination.templates.exam_attendance_sheet_with_picture', $data)
            ->setPaper('a4', 'portrait')
            ->setOption('isHtml5ParserEnabled', true)
            ->setOption('isPhpEnabled', true);

        $pdf->render();
        $canvas = $pdf->getDomPDF()->getCanvas();
        $canvas->page_text(520, 18, "Page {PAGE_NUM} of {PAGE_COUNT}", null, 10, array(0, 0, 0));

        return $pdf->stream('exam_attendance_sheet_with_picture.pdf');
    }


    public function getSessionData(Request $request)
    {
        $exam_id = $request->exam_id;

        if (!$exam_id) {
            return response()->json(['error' => 'Invalid exam_id'], 400);
        }
        $sessions = DB::table('examtimetable')
            ->where('exam_id', $exam_id)
            ->get(['exam_date', 'exam_time', 'session_no']);

        $sessionsss = $sessions->map(function ($session) {
            $session->date_time = $session->exam_date . ' ' . $session->exam_time . ' (' . $session->session_no . ')';
            return $session;
        });

        $sessionsss = $sessionsss->unique('date_time');

        $sessionsss = $sessionsss->sortBy(['date_time', 'session_no']);

        $sessionsss = $sessionsss->values()->all();

        if (empty($sessionsss)) {
            return response()->json(['error' => 'No sessions found for this exam'], 404);
        }

        return response()->json(['sessions' => $sessionsss]);
    }
}
