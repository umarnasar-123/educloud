<?php

namespace App\Http\Controllers\Examination\ExamSchedule;

use Session;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use App\Models\Academia\AdmissionInquiry;
use App\Models\Examination\ExamtimetableHeader;

class TimeTableController extends Controller
{
    public function create(Request $request)
    {
        $offers = [];
        $table = [];
        $timetablereports_lab = [];
        $timetablereports_theory = [];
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
        $searchFacultyTerm = "";
        $searchOfferType = "";
        $searchProjectTerm = "";

        return view('examination.exam_schedule.time_table.index', [
            'offers' => $offers,
            'offer_type' => $offer_type,
            'project' => $project,
            'faculty' => $faculty,
            'table' => $table,
            'searchFacultyTerm' => $searchFacultyTerm,
            'searchOfferType' => $searchOfferType,
            'searchProjectTerm' => $searchProjectTerm,
            'timetablereports_lab' => $timetablereports_lab,
            'timetablereports_theory' => $timetablereports_theory,
        ]);
    }

    public function result(Request $request)
    {
        $offers = DB::select("
        select
        EXAM_ID,
        EXAM_TYPE,
        PROJECT_ID,
        FACULTY_ID,
        OFFER_IDS,
        INCLUDE_LAB_COURSES,
        NO_OF_SESSIONS,
        TOTAL_SEATS,
        ENTRY_USER,
        ENTRY_DATE,
        (select emp_name from employees where emp_id=a.entry_user) as Schedule_by,
        'Adjust' as Adjust,
        'Exam Date' as Exam_Date,
        'Room Plan' as Room_Plan,
        'Report' as Reports,
        Status_For_Student
        from EXAMTIMETABLE_HEADER a
        where project_id='" . $request->project . "'
        and   faculty_id='" . $request->faculty . "'
        and   offer_type='" . $request->offer . "'
        --and   (entry_user=:app_user or 'Y'=(select admin_user from employees where emp_id=:app_user))
        order by exam_id desc
                ");

        $table = DB::select("
        select offer_id,
        offer_type,
        REG_START_DATE,
        REG_END_DATE,
        EVALUATION_DATE,
        ACTIVITY_END_DATE,
        project_id,
        (select project from projects where project_id=a.project_id) Project,
        program_id,
        (select program_name from programs where program_id=a.program_id) program
        from course_offering a
        where project_id='" . $request->project . "'
        and   program_id in (select program_id from programs where faculty_id='" . $request->faculty . "'
        and department_id in (select department_id from departments))
        and   offer_type='" . $request->offer . "'
        order by offer_id
        ");

        $table = DB::table('course_offering as a')
            ->join('projects as p', 'a.project_id', '=', 'p.project_id')
            ->join('programs as pr', 'a.program_id', '=', 'pr.program_id')
            ->select(
                'a.offer_id',
                'a.offer_type',
                'a.REG_START_DATE',
                'a.REG_END_DATE',
                'a.EVALUATION_DATE',
                'a.ACTIVITY_END_DATE',
                'a.project_id',
                'p.project as Project',
                'a.program_id',
                'pr.program_name as program'
            )
            ->where('a.project_id', $request->project)
            ->where('a.offer_type', $request->offer)
            ->where('pr.faculty_id', $request->faculty)
            ->orderBy('a.offer_id')
            ->get();

        // $table = DB::select("
        // select offer_id,
        // offer_type,
        // REG_START_DATE,
        // REG_END_DATE,
        // EVALUATION_DATE,
        // ACTIVITY_END_DATE,
        // project_id,
        // (select project from projects where project_id=a.project_id) Project,
        // program_id,
        // (select program_name from programs where program_id=a.program_id) program
        // from course_offering a
        // where project_id='" . $request->project . "'
        // and   program_id in (select program_id from programs where faculty_id='" . $request->faculty . "'
        // and department_id in (select department_id from departments))
        // and   offer_type='" . $request->offer . "'
        // order by offer_id
        // ");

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
        $activity = DB::select("select distinct activity a,activity b from ONLINE_PAPER_SUBMISSION_SCHEDULE");
        $searchFacultyTerm = $request->input('faculty');
        $searchProjectTerm = $request->input('project');
        $searchOfferType = $request->input('offer');

        $timetablereports_lab = DB::table('course_offering_detail as cod')
            ->join('courses as c', 'c.course_id', '=', 'cod.course_id')
            ->join('employees as emp', 'cod.emp_id', '=', 'emp.emp_id')
            ->join('course_offering as co', 'cod.offer_id', '=', 'co.offer_id')
            ->join('programs as p', 'co.program_id', '=', 'p.program_id')
            ->where('co.offer_type', $request->offer)
            ->where('co.project_id',  $request->project)
            ->where('p.faculty_id',  $request->faculty)
            ->where('p.program_status', 'Active')
            ->where('c.thy_or_lab', 'Lab')
            ->orderBy('c.course_title')
            ->select([
                'emp.emp_id',
                'cod.OFFER_NO',
                'c.course_code',
                'c.course_title',
                'c.course_id',
                'emp.emp_name',
                'c.thy_or_lab',
                'cod.section',
                DB::raw("'Download' as Download")
            ])
            ->get();

        $timetablereports_theory = DB::table('course_offering_detail as cod')
            ->join('courses as c', 'c.course_id', '=', 'cod.course_id')
            ->join('employees as emp', 'cod.emp_id', '=', 'emp.emp_id')
            ->join('course_offering as co', 'cod.offer_id', '=', 'co.offer_id')
            ->join('programs as p', 'co.program_id', '=', 'p.program_id')
            ->where('co.offer_type', $request->offer)
            ->where('co.project_id',  $request->project)
            ->where('p.faculty_id',  $request->faculty)
            ->where('p.program_status', 'Active')
            ->where('c.thy_or_lab', 'Theory')
            ->orderBy('c.course_title')
            ->select([
                'emp.emp_id',
                'cod.OFFER_NO',
                'c.course_code',
                'c.course_title',
                'c.course_id',
                'emp.emp_name',
                'c.thy_or_lab',
                'cod.section',
                DB::raw("'Download' as Download")
            ])
            ->get();

        return view('examination.exam_schedule.time_table.index', [
            'offers' => $offers,
            'offer_type' => $offer_type,
            'project' => $project,
            'faculty' => $faculty,
            'activity' => $activity,
            'table' => $table,
            'searchFacultyTerm' => $searchFacultyTerm,
            'searchProjectTerm' => $searchProjectTerm,
            'searchOfferType' => $searchOfferType,
            'timetablereports_lab' => $timetablereports_lab,
            'timetablereports_theory' => $timetablereports_theory,
        ]);
    }

    public function examDateReport($exam_id)
    {
        $query = "
            SELECT 
                a.exam_id,
                e.exam_type AS Exam,
                a.session_no,
                a.exam_Date,
                TO_CHAR(a.exam_Date, 'Day') AS Day,
                a.exam_time
            FROM examtimetable a
            JOIN examtimetable_header e ON a.exam_id = e.exam_id
            WHERE a.exam_id = :exam_id
            GROUP BY a.exam_id, e.exam_type, a.session_no, a.exam_Date, a.exam_time
            ORDER BY a.exam_id, a.session_no, a.exam_Date
        ";

        $examData = DB::select($query, ['exam_id' => $exam_id]);



        // ---------------------------------------------------------------- //


        $results = DB::table('examtimetable as a')
            ->select(
                'exam_date',
                DB::raw('(
            select count(distinct student_id) 
            from student_course_Reg_report 
            where offer_no in (
                select offer_no 
                from examtimetable 
                where exam_id = a.exam_id and exam_date = a.exam_date
            )
        ) as Total_Stds'),

                DB::raw('(
            select count(student_id) 
            from student_course_Reg_report 
            where offer_no in (
                select offer_no 
                from examtimetable 
                where exam_id = a.exam_id and exam_date = a.exam_date
            )
        ) - (
            select count(distinct student_id) 
            from student_course_Reg_report 
            where offer_no in (
                select offer_no 
                from examtimetable 
                where exam_id = a.exam_id and exam_date = a.exam_date
            )
            having count(distinct student_id) >= 2
        ) as Two_Papers_In_Day')
            )
            ->where('exam_id', $exam_id)
            ->groupBy('exam_id', 'exam_date')
            ->orderBy('exam_date')
            ->get();


        // ---------------------------------------------------------------- //



        $noOfSessions = DB::table('examtimetable_header')
            ->where('exam_id', $exam_id)
            ->value('no_of_sessions');

        if ($noOfSessions !== null) {
            $examTable = [];

            for ($session_no = 0; $session_no <= $noOfSessions; $session_no++) {
                $vTotal = DB::table('student_course_reg_report as a')
                    ->join('examtimetable as b', 'a.offer_no', '=', 'b.offer_no')
                    ->where('b.exam_id', $exam_id)
                    ->where('b.session_no', $session_no)
                    ->whereNull('b.exam_date')
                    ->groupBy('a.student_id')
                    ->havingRaw('COUNT(*) >= 2')
                    ->selectRaw('COUNT(*) / 2 as v_Total')
                    ->value('v_Total');

                $examTable[] = [
                    'session_no_2' => $session_no,
                    'total_conflicts' => $vTotal ?? 0
                ];
            }
        } else {
            $examTable = [];
        }


        // ---------------------------------------------------------------- //



        $students = DB::table('student_course_registeration as a')
            ->join('examtimetable as b', 'a.offer_no', '=', 'b.offer_no')
            ->join('students_enrollment as se', 'a.student_id', '=', 'se.student_id')
            ->join('students_enrollment_report as ser', 'a.student_id', '=', 'ser.student_id')
            ->join('programs as p', 'ser.program_id', '=', 'p.program_id')
            ->select(
                'a.student_id',
                'se.student_name as Student_Name',
                'p.program_short_name as Program',
                DB::raw('COUNT(*) as No_Of_Papers'),
                'b.session_no',
                'b.exam_date',
                'b.exam_time'
            )
            ->where('b.exam_id', $exam_id)
            ->groupBy('a.student_id', 'b.session_no', 'b.exam_date', 'b.exam_time', 'se.student_name', 'p.program_short_name')
            ->havingRaw('COUNT(*) >= 2')
            ->orderBy('b.exam_date')
            ->orderBy('b.exam_time')
            ->orderBy('b.session_no')
            ->get();

        return view('examination\exam_schedule\time_table\exam_date', compact('exam_id', 'examData', 'results', 'students', 'examTable'));
    }

    function examStudentClash($examId, $examDate)
    {
        $clash = collect(DB::select("
            SELECT scrr1.STUDENT_ID
            FROM student_course_Reg_report scrr1
            JOIN examtimetable b ON scrr1.OFFER_NO = b.OFFER_NO
            WHERE scrr1.STUDENT_ID IN (
                SELECT scrr.STUDENT_ID
                FROM student_course_Reg_report scrr
                JOIN examtimetable a ON scrr.OFFER_NO = a.OFFER_NO
                WHERE a.exam_id = ?
                AND a.EXAM_DATE = ?
                GROUP BY scrr.STUDENT_ID
                HAVING COUNT(scrr.STUDENT_ID) >= 2
            )
            AND b.exam_id = ?
            AND b.EXAM_DATE = ?
            GROUP BY scrr1.STUDENT_ID
        ", [$examId, $examDate, $examId, $examDate]));


        return view('examination/exam_schedule/time_table/exam_student_clash', compact('clash', 'examDate', 'examId'));
    }

    public function examTimeTableInner($exam_id)
    {
        $examTimetable = DB::table('EXAMTIMETABLE as a')
            ->select(DB::raw(
                'ROWIDTOCHAR(a.ROWID) as row_id, 
                a.exam_id
                ,mcc.class_code
                ,a.session_no
                ,a.offer_no
                ,a.course_id
                ,a.course_title
                ,a.exam_date
                ,a.entry_user
                ,a.exam_time
                ,a.program_id
                ,a.emp_id
                ,a.room_no
                ,a.admitcard_flag'
            ))
            ->leftJoin('course_offering_detail as cod', 'cod.offer_no', '=', 'a.offer_no')
            ->leftJoin('main_class_codes as mcc', function ($join) {
                $join->on('mcc.class_code_id', '=', 'cod.class_code_id')
                    ->on('mcc.semester_id', '=', 'cod.semester_id');
            })
            ->where('a.exam_id', $exam_id)
            ->orderBy('a.session_no')
            ->get();

        // dd($examTimetable);

        return view('examination\exam_schedule\time_table\exam_timetable_inner', compact('exam_id', 'examTimetable'));
    }

    public function examTimeTableInnerEdit($exam_id, $session_no, $offer_no)
    {
        $rows = DB::table('examtimetable as a')
            ->select(DB::raw(
                'ROWIDTOCHAR(a.ROWID) as row_id, 
            a.exam_id
            ,a.session_no
            ,a.offer_no
            ,a.course_id
            ,a.course_title
            ,a.exam_date
            ,a.entry_user
            ,a.exam_time
            ,a.program_id
            ,a.emp_id
            ,a.room_no
            ,a.admitcard_flag'
            ))
            ->where('exam_id', $exam_id)->where('session_no', $session_no)->where('offer_no', $offer_no)
            ->first();

        $employees = DB::Table('employees')->where('emp_status', 'Active')->get();

        return view('examination\exam_schedule\time_table\exam_timetable_inner_edit', compact('exam_id', 'rows', 'employees'));
    }

    public function examTimeTableInnerCreate($exam_id)
    {
        $examtimetable = DB::table('all_offerings')->get();
        return view('examination\exam_schedule\time_table\exam_timetable_inner_create', compact('exam_id', 'examtimetable'));
    }

    public function examTimeTableInnerCreateSubmit(Request $request)
    {
        // dd($request->all());
        DB::table('examtimetable')->insert([
            'exam_id' => $request->exam_id,
            'session_no' => $request->session_no,
            'offer_no' => $request->offer_no,
            'course_id' => $request->course_id,
            'course_title' => $request->course_title,
            'exam_date' => $request->exam_date,
            'exam_time' => $request->exam_time,
            'room_no' => $request->room_no,
            'entry_user' => auth()->user()->emp_id,
        ]);

        return response()->json([
            'success' => true,
            'message' => "Exam Room {$request->exam_id} Scheduled Successfully."
        ]);
    }

    public function examTimeTableInnerEditSave(Request $request)
    {
        $request->validate([
            // 'exam_date' => 'required',
            'exam_time' => 'required',
            // 'room_no' => 'required',
        ]);

        try {
            $rowId = DB::table('examtimetable as a')
                ->select(DB::raw("ROWIDTOCHAR(a.ROWID) as row_id"))
                // ->where('a.row_id', $request->row_id)
                ->where('a.exam_id', $request->exam_id)
                ->where('a.session_no', $request->session_no)
                ->where('a.offer_no', $request->offer_no)
                ->first();

            if ($rowId) {
                DB::table('examtimetable')
                    ->whereRaw("ROWIDTOCHAR(ROWID) = ?", [$rowId->row_id])
                    ->update([
                        'exam_date' => isset($request->exam_date) ? Carbon::parse($request->exam_date)->format('Y-m-d') : null,
                        'exam_time' => $request->exam_time,
                        'emp_id' => $request->employees,
                        'update_user' => auth()->user()->emp_id,
                        'room_no' => $request->room_no
                    ]);
            }
            return response()->json(['success' => true, 'message' => 'Exam Time Table Saved Successfully!']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Failed To Save Data!']);
        }
    }

    function examFindSessions(Request $request)
    {
        try {
            $examId = $request->exam_id;
            $offerNo = $request->offer_no;

            if (!empty($offerNo)) {
                // Fetch NO_OF_SESSIONS from the database
                $noOfSessions = DB::table('examtimetable_header')
                    ->where('exam_id', $examId)
                    ->value('NO_OF_SESSIONS');

                if ($noOfSessions !== null) {
                    // Calling the Oracle function
                    $result = DB::select("SELECT adjust_timetable(?, ?, ?) AS result FROM dual", [
                        $examId,
                        $offerNo,
                        $noOfSessions
                    ]);
                    // dd($noOfSessions);
                    return response()->json(['status' => 'success', 'data' => $result]);
                }
            }

            return response()->json(['status' => 'error', 'message' => 'No Sessions Found']);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => 'Something Went Wrong', 'error' => $e->getMessage()]);
        }
    }

    public function examAdjustReport($exam_id)
    {
        $same_courses = DB::table('examtimetablesametitle')
            ->select('exam_id', 'course_title', DB::raw('COUNT(*) as count'))
            ->where('exam_id', $exam_id)
            ->groupBy('exam_id', 'program_id', 'course_title')
            ->havingRaw('COUNT(*) >= 2')
            ->orderBy('exam_id')
            ->orderBy('course_title')
            ->get();

        $diff_courses = DB::table('examtimetablesametitle2')
            ->select('exam_id', 'course_title', DB::raw('COUNT(*) as count'))
            ->where('exam_id', $exam_id)
            ->groupBy('exam_id', 'course_title')
            ->havingRaw('COUNT(*) >= 2')
            ->orderBy('exam_id')
            ->orderBy('course_title')
            ->get();

        $offer_id =  DB::table('examtimetable_header')
            ->where('exam_id', $exam_id)
            ->pluck('offer_ids');

        $lab_courses = DB::table('examtimetable_header')
            ->where('exam_id', $exam_id)
            ->value('include_lab_courses');

        $offer_id = DB::table('examtimetable_header')
            ->where('exam_id', $exam_id)
            ->pluck('offer_ids')
            ->first();

        $offer_id_array = explode(',', $offer_id);

        $miss_offers = DB::table('course_offering_detail as a')
            ->select(
                'a.offer_no',
                'a.course_id',
                DB::raw('(SELECT COUNT(*) FROM student_course_registeration WHERE offer_no = a.offer_no) AS Total_Stds'),
                DB::raw('(SELECT course_title FROM courses WHERE course_id = a.course_id) AS Course_title')
            )
            ->whereIn('a.offer_id', $offer_id_array) // Use the exploded array
            ->where(function ($query) use ($lab_courses) {
                if ($lab_courses == 'No') {
                    $query->whereIn('a.course_id', function ($subQuery) {
                        $subQuery->select('course_id')
                            ->from('courses')
                            ->where(function ($q) {
                                $q->where('thy_or_lab', 'Theory')
                                    ->orWhereNull('thy_or_lab');
                            });
                    });
                }
            })
            ->whereNotIn('a.offer_no', function ($subQuery) use ($exam_id) {
                $subQuery->select('offer_no')
                    ->from('examtimetable')
                    ->where('exam_id', $exam_id);
            })
            ->orderBy('course_title')
            ->get();


        // dd('same_courses' ,$same_courses, 'diff_courses', $diff_courses, 'offer_id', $offer_id, 'lab_courses', $lab_courses,
        //  'offer_id' , $offer_id, 'offer_id_array', $offer_id_array, 'miss_offers', $miss_offers);

        return view('examination\exam_schedule\time_table\exam_adjust', compact('exam_id', 'same_courses', 'diff_courses', 'miss_offers'));
    }

    public function examRoomPlanReport(Request $request, $exam_id)
    {
        $room_plan = DB::table('examtimetable as a')
            ->select(
                'a.exam_id',
                DB::raw('(SELECT exam_type FROM examtimetable_header WHERE exam_id = a.exam_id) AS Exam'),
                'a.session_no',
                'a.exam_Date',
                DB::raw("TO_CHAR(a.exam_Date, 'Day') AS Day"),
                'a.exam_time'
            )
            ->where('a.exam_id', $exam_id)
            ->groupBy('a.exam_id', 'a.session_no', 'a.exam_Date', 'a.exam_time')
            ->orderBy('a.exam_id')
            ->orderBy('a.session_no')
            ->orderBy('a.exam_Date')
            ->get();

        $session_numbers = $room_plan->pluck('session_no')->toArray();

        $already_room_plans = DB::table('EXAMTIMETABLE as a')
            ->join('student_course_reg_report as b', 'a.offer_no', '=', 'b.offer_no')
            ->select([
                'a.OFFER_NO',
                'a.SESSION_nO',
                'a.COURSE_ID',
                'a.COURSE_TITLE',
                'b.student_exam_room',
                DB::raw('COUNT(*) as total_stds'),
                DB::raw("'Reset Room' as Reset_Room")
            ])
            ->where('a.exam_id', $exam_id)
            ->where('a.session_no', $session_numbers)
            ->whereNotNull('b.student_exam_room')
            ->groupBy('a.OFFER_NO', 'a.SESSION_nO', 'a.COURSE_ID', 'a.COURSE_TITLE', 'b.student_exam_room')
            ->orderBy('b.student_exam_room')
            ->orderBy('a.COURSE_TITLE')
            ->orderBy('a.OFFER_NO')
            ->get();

        $reaming_offer_no = DB::table('EXAMTIMETABLE as a')
            ->select([
                'a.OFFER_NO',
                'a.SESSION_NO',
                'a.COURSE_ID',
                'a.COURSE_TITLE',
                DB::raw('(SELECT COUNT(*) FROM student_course_Reg_report WHERE offer_no = a.offer_no) AS Reg_Stds'),
                DB::raw('(SELECT COUNT(*) FROM student_course_Reg_report WHERE offer_no = a.offer_no AND student_exam_room IS NULL) AS Rem_Stds')
            ])
            ->where('a.exam_id', $exam_id)
            ->where('a.session_no', $session_numbers)
            ->whereRaw('(SELECT COUNT(*) FROM student_course_Reg_report WHERE offer_no = a.offer_no AND student_exam_room IS NULL) > 0')
            ->orderBy('a.COURSE_TITLE')
            ->orderBy('a.OFFER_NO')
            ->get();

        if ($request->ajax()) {
            Log::info('AJAX Request Received:', $request->all());

            $session_no = $request->session_no ?? null;

            if ($session_no === null) {
                return response()->json(['error' => 'session_no not received!'], 400);
            }

            $already_room_plans = DB::table('EXAMTIMETABLE as a')
                ->join('student_course_reg_report as b', 'a.offer_no', '=', 'b.offer_no')
                ->select([
                    'a.OFFER_NO',
                    'a.SESSION_nO',
                    'a.COURSE_ID',
                    'a.COURSE_TITLE',
                    'b.student_exam_room',
                    DB::raw('COUNT(*) as total_stds'),
                    DB::raw("'Reset Room' as Reset_Room")
                ])
                ->where('a.exam_id', $exam_id)
                ->where('a.session_no', $session_no)
                ->whereNotNull('b.student_exam_room')
                ->groupBy('a.OFFER_NO', 'a.SESSION_nO', 'a.COURSE_ID', 'a.COURSE_TITLE', 'b.student_exam_room')
                ->orderBy('b.student_exam_room')
                ->orderBy('a.COURSE_TITLE')
                ->orderBy('a.OFFER_NO')
                ->get();

            $reaming_offer_no = DB::table('EXAMTIMETABLE as a')
                ->select([
                    'a.OFFER_NO',
                    'a.SESSION_NO',
                    'a.COURSE_ID',
                    'a.COURSE_TITLE',
                    DB::raw('(SELECT COUNT(*) FROM student_course_Reg_report WHERE offer_no = a.offer_no) AS Reg_Stds'),
                    DB::raw('(SELECT COUNT(*) FROM student_course_Reg_report WHERE offer_no = a.offer_no AND student_exam_room IS NULL) AS Rem_Stds')
                ])
                ->where('a.exam_id', $exam_id)
                ->where('a.session_no', $session_no)
                ->whereRaw('(SELECT COUNT(*) FROM student_course_Reg_report WHERE offer_no = a.offer_no AND student_exam_room IS NULL) > 0')
                ->orderBy('a.COURSE_TITLE')
                ->orderBy('a.OFFER_NO')
                ->get();

            return view('examination.exam_schedule.time_table.exam_render', compact('exam_id', 'room_plan', 'already_room_plans', 'reaming_offer_no'))->render();
        }

        return view('examination\exam_schedule\time_table\exam_room_plan', compact('exam_id', 'room_plan', 'already_room_plans', 'reaming_offer_no'));
    }


    public function examRoomPlanReset(Request $request, $offer_no)
    {
        // dd($request->all());
        $exam_id = $request->exam_id;
        $session_no = $request->session_no;

        DB::table('student_course_registeration')
            ->where('offer_no', $offer_no)
            ->where('student_exam_room', $request->room)
            ->update(['student_exam_room' => null]);

        $already_room_plans = DB::table('EXAMTIMETABLE as a')
            ->join('student_course_reg_report as b', 'a.offer_no', '=', 'b.offer_no')
            ->select([
                'a.OFFER_NO',
                'a.SESSION_nO',
                'a.COURSE_ID',
                'a.COURSE_TITLE',
                'b.student_exam_room',
                DB::raw('COUNT(*) as total_stds'),
                DB::raw("'Reset Room' as Reset_Room")
            ])
            ->where('a.exam_id', $exam_id)
            ->where('a.session_no', $session_no)
            ->whereNotNull('b.student_exam_room')
            ->groupBy('a.OFFER_NO', 'a.SESSION_nO', 'a.COURSE_ID', 'a.COURSE_TITLE', 'b.student_exam_room')
            ->orderBy('b.student_exam_room')
            ->orderBy('a.COURSE_TITLE')
            ->orderBy('a.OFFER_NO')
            ->get();

        $reaming_offer_no = DB::table('EXAMTIMETABLE as a')
            ->select([
                'a.OFFER_NO',
                'a.SESSION_NO',
                'a.COURSE_ID',
                'a.COURSE_TITLE',
                DB::raw('(SELECT COUNT(*) FROM student_course_Reg_report WHERE offer_no = a.offer_no) AS Reg_Stds'),
                DB::raw('(SELECT COUNT(*) FROM student_course_Reg_report WHERE offer_no = a.offer_no AND student_exam_room IS NULL) AS Rem_Stds')
            ])
            ->where('a.exam_id', $exam_id)
            ->where('a.session_no', $session_no)
            ->whereRaw('(SELECT COUNT(*) FROM student_course_Reg_report WHERE offer_no = a.offer_no AND student_exam_room IS NULL) > 0')
            ->orderBy('a.COURSE_TITLE')
            ->orderBy('a.OFFER_NO')
            ->get();

        return response()->json([
            'message' => 'Exam Room Reset Successfully.',
            'html' => view('examination.exam_schedule.time_table.exam_render', compact('exam_id', 'already_room_plans', 'reaming_offer_no'))->render()
        ]);
    }


    public function examRoomPlanResetSelected(Request $request)
    {
        dd($request->all());
        $offer_no = $request->offer_no;
        $room = $request->room;
        $exam_id = $request->exam_id;
        $session_no = $request->session_no;

        // Reset student room
        DB::table('student_course_registeration')
            ->where('offer_no', $offer_no)
            ->where('student_exam_room', $room)
            ->update(['student_exam_room' => null]);

        $already_room_plans = DB::table('EXAMTIMETABLE as a')
            ->join('student_course_reg_report as b', 'a.offer_no', '=', 'b.offer_no')
            ->select([
                'a.OFFER_NO',
                'a.SESSION_nO',
                'a.COURSE_ID',
                'a.COURSE_TITLE',
                'b.student_exam_room',
                DB::raw('COUNT(*) as total_stds'),
                DB::raw("'Reset Room' as Reset_Room")
            ])
            ->where('a.exam_id', $exam_id)
            ->where('a.session_no', $session_no)
            ->whereNotNull('b.student_exam_room')
            ->groupBy('a.OFFER_NO', 'a.SESSION_nO', 'a.COURSE_ID', 'a.COURSE_TITLE', 'b.student_exam_room')
            ->orderBy('b.student_exam_room')
            ->orderBy('a.COURSE_TITLE')
            ->orderBy('a.OFFER_NO')
            ->get();

        $reaming_offer_no = DB::table('EXAMTIMETABLE as a')
            ->select([
                'a.OFFER_NO',
                'a.SESSION_NO',
                'a.COURSE_ID',
                'a.COURSE_TITLE',
                DB::raw('(SELECT COUNT(*) FROM student_course_Reg_report WHERE offer_no = a.offer_no) AS Reg_Stds'),
                DB::raw('(SELECT COUNT(*) FROM student_course_Reg_report WHERE offer_no = a.offer_no AND student_exam_room IS NULL) AS Rem_Stds')
            ])
            ->where('a.exam_id', $exam_id)
            ->where('a.session_no', $session_no)
            ->whereRaw('(SELECT COUNT(*) FROM student_course_Reg_report WHERE offer_no = a.offer_no AND student_exam_room IS NULL) > 0')
            ->orderBy('a.COURSE_TITLE')
            ->orderBy('a.OFFER_NO')
            ->get();

        return response()->json([
            'message' => 'Exam Room Reset Successfully.',
            'html' => view('examination.exam_schedule.time_table.exam_render', compact('exam_id', 'already_room_plans', 'reaming_offer_no'))->render()
        ]);
    }


    // public function examAssignStudentRoom(Request $request)
    // {
    //     $offerNo =  $request->offer_no ?? null;
    //     $room = $request->student_exam_room ?? null;
    //     $noOfStudents = $request->no_of_students ?? null;
    //     DB::transaction(function () use ($offerNo, $room, $noOfStudents) {
    //         $students = DB::table('student_course_registeration as a')
    //             ->leftjoin('students_enrollment as b', 'a.student_id', '=', 'b.student_id')
    //             ->where('a.offer_no', $offerNo)
    //             ->whereNull('a.student_exam_room')
    //             ->orderBy(DB::raw('upper(b.student_name)'))
    //             ->select('a.student_id', 'a.offer_no')
    //             ->limit($noOfStudents)
    //             ->get();

    //         foreach ($students as $student) {
    //             DB::table('student_course_registeration')->where('student_id', $student->student_id)
    //                 ->where('offer_no', $student->offer_no)
    //                 ->update([
    //                     'student_exam_room' => $room
    //                     // ,'entry_user' => auth()->user()->emp_id
    //                 ]);
    //         }
    //     });

    //     return response()->json(['message' => 'Assign Student Exam Room Successfully.']);
    // }


    public function examAssignStudentRoom(Request $request)
    {
        $offerNo =  $request->offer_no ?? null;
        $room = $request->student_exam_room ?? null;
        $noOfStudents = $request->no_of_students ?? null;
        $exam_id = $request->exam_id ?? null;
        $session_no = $request->session_no ?? null;

        DB::transaction(function () use ($offerNo, $room, $noOfStudents) {
            $students = DB::table('student_course_registeration as a')
                ->leftjoin('students_enrollment as b', 'a.student_id', '=', 'b.student_id')
                ->where('a.offer_no', $offerNo)
                ->whereNull('a.student_exam_room')
                ->orderBy(DB::raw('upper(b.student_name)'))
                ->select('a.student_id', 'a.offer_no')
                ->limit($noOfStudents)
                ->get();

            foreach ($students as $student) {
                DB::table('student_course_registeration')->where('student_id', $student->student_id)
                    ->where('offer_no', $student->offer_no)
                    ->update([
                        'student_exam_room' => $room
                    ]);
            }
        });

        // Updated Query for Already Assigned Rooms
        $already_room_plans = DB::table('EXAMTIMETABLE as a')
            ->join('student_course_reg_report as b', 'a.offer_no', '=', 'b.offer_no')
            ->select([
                'a.OFFER_NO',
                'a.SESSION_nO',
                'a.COURSE_ID',
                'a.COURSE_TITLE',
                'b.student_exam_room',
                DB::raw('COUNT(*) as total_stds'),
                DB::raw("'Reset Room' as Reset_Room")
            ])
            ->where('a.exam_id', $exam_id)
            ->where('a.session_no', $session_no)
            ->whereNotNull('b.student_exam_room')
            ->groupBy('a.OFFER_NO', 'a.SESSION_nO', 'a.COURSE_ID', 'a.COURSE_TITLE', 'b.student_exam_room')
            ->orderBy('b.student_exam_room')
            ->orderBy('a.COURSE_TITLE')
            ->orderBy('a.OFFER_NO')
            ->get();

        // Query for Remaining Offers
        $reaming_offer_no = DB::table('EXAMTIMETABLE as a')
            ->select([
                'a.OFFER_NO',
                'a.SESSION_NO',
                'a.COURSE_ID',
                'a.COURSE_TITLE',
                DB::raw('(SELECT COUNT(*) FROM student_course_Reg_report WHERE offer_no = a.offer_no) AS Reg_Stds'),
                DB::raw('(SELECT COUNT(*) FROM student_course_Reg_report WHERE offer_no = a.offer_no AND student_exam_room IS NULL) AS Rem_Stds')
            ])
            ->where('a.exam_id', $exam_id)
            ->where('a.session_no', $session_no)
            ->whereRaw('(SELECT COUNT(*) FROM student_course_Reg_report WHERE offer_no = a.offer_no AND student_exam_room IS NULL) > 0')
            ->orderBy('a.COURSE_TITLE')
            ->orderBy('a.OFFER_NO')
            ->get();

        // Render View
        return response()->json([
            'message' => 'Assign Student Exam Room Successfully.',
            'html' => view('examination.exam_schedule.time_table.exam_render', compact('exam_id', 'already_room_plans', 'reaming_offer_no'))->render()
        ]);
    }


    public function examReport($exam_id)
    {
        return view('examination\exam_schedule\time_table\exam_report', compact('exam_id'));
    }


    public function examReportTeacherWise($exam_id)
    {
        // $report = DB::table('COURSE_OFFERING_DETAIL as a')
        //     ->leftJoin('examtimetable as b', 'a.offer_no', '=', 'b.offer_no')
        //     ->leftJoin('semesters as s', 's.semester_id', '=', 'a.semester_id')
        //     ->leftJoin('course_offering as co', 'co.offer_id', '=', 'a.offer_id')
        //     ->leftJoin('courses as c', 'c.course_id', '=', 'a.course_id')
        //     ->leftJoin('employees as e', 'e.emp_id', '=', 'a.emp_id')
        //     ->select(['a.emp_id', DB::raw('INITCAP(e.emp_name) as teacher', 'e.designation_id')])
        //     ->where('b.exam_id', $exam_id)
        //     ->whereExists(function ($query) {
        //         $query
        //             ->select(DB::raw(1))
        //             ->from('courses')
        //             ->whereColumn('courses.course_id', 'a.course_id')
        //             ->where(function ($q) {
        //                 $q->where('thy_or_lab', 'Theory')->orWhereNull('thy_or_lab');
        //             });
        //     })
        //     ->groupBy('a.emp_id', 'e.emp_name', 'e.designation_id')
        //     ->orderBy('e.emp_name', 'asc')
        //     ->get();

        // $data = [
        //     'exam_id' => $exam_id,
        //     'report' => $report
        // ];

        $report = DB::table('COURSE_OFFERING_DETAIL as a')
            ->leftJoin('examtimetable as b', 'a.offer_no', '=', 'b.offer_no')
            ->leftJoin('semesters as s', 's.semester_id', '=', 'a.semester_id')
            ->leftJoin('course_offering as co', 'co.offer_id', '=', 'a.offer_id')
            ->leftJoin('courses as c', 'c.course_id', '=', 'a.course_id')
            ->leftJoin('employees as e', 'e.emp_id', '=', 'a.emp_id')
            ->select([
                'a.emp_id',
                DB::raw('INITCAP(e.emp_name) as teacher'), // Teacher name in INITCAP
                'e.designation_id' // Include designation_id separately
            ])
            ->where('b.exam_id', $exam_id)
            ->whereExists(function ($query) {
                $query
                    ->select(DB::raw(1))
                    ->from('courses')
                    ->whereColumn('courses.course_id', 'a.course_id')
                    ->where(function ($q) {
                        $q->where('thy_or_lab', 'Theory')->orWhereNull('thy_or_lab');
                    });
            })
            ->groupBy('a.emp_id', 'e.emp_name', 'e.designation_id')
            ->orderBy('e.emp_name', 'asc')
            ->get();

        $data = [
            'exam_id' => $exam_id,
            'report' => $report
        ];

        $pdf = \Barryvdh\DomPDF\Facade\PDF::loadView('examination\exam_schedule\time_table\report\teacher_wise_pdf', $data)
            ->setPaper('a4', 'portrait')
            ->setOption('isHtml5ParserEnabled', true)
            ->setOption('isPhpEnabled', true);

        $pdf->render();
        $canvas = $pdf->getDomPDF()->getCanvas();
        $canvas->page_text(520, 18, "Page {PAGE_NUM} of {PAGE_COUNT}", null, 10, array(0, 0, 0));

        // $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('examination\exam_schedule\time_table\report\teacher_wise_pdf', $data)->setPaper('a4', 'landscape');

        return $pdf->stream('Offered Courses Exam Timetable Teacher Wise.pdf');
        // return view('examination\exam_schedule\time_table\report\teacher_wise', compact('exam_id', 'report'));
    }

    public function examTimetTableLabReport($emp_id, $course_id, $offer_no)
    {
        $reports = $results = DB::table('student_attendance as a')
            ->select([
                DB::raw("(
                SELECT faculty FROM faculties 
                WHERE faculty_id = (
                    SELECT faculty_id FROM programs 
                    WHERE program_id = (
                        SELECT program_id FROM course_offering 
                        WHERE offer_id = a.offer_id
                    )
                )
            ) AS faculty"),
                DB::raw("(
                SELECT CASE 
                    WHEN thy_or_lab = 'Lab' THEN 'Practical' 
                    ELSE thy_or_lab 
                END FROM courses 
                WHERE course_id = a.course_id
            ) AS course_type"),
                DB::raw("(
                SELECT offer_type FROM course_offering 
                WHERE offer_id = a.offer_id
            ) AS offer_type"),
                DB::raw("(
                SELECT emp_name FROM employees 
                WHERE emp_id = a.emp_id
            ) AS emp_name"),
                DB::raw("(
                SELECT course_title FROM courses 
                WHERE course_id = a.course_id
            ) AS course"),
                DB::raw("(
                SELECT program_short_name FROM programs 
                WHERE program_id = (
                    SELECT program_id FROM course_offering 
                    WHERE offer_id = a.offer_id
                )
            ) AS program_name"),
                'student_id',
                DB::raw("(
                SELECT student_name FROM students_enrollment 
                WHERE student_id = a.student_id
            ) AS student_name"),
                DB::raw("(
                SELECT gr_no FROM students_enrollment 
                WHERE student_id = a.student_id
            ) AS grno"),
                'course_id',
                'offer_no',
                DB::raw("CEIL((
                100 - (
                    (COUNT(CASE WHEN attendance_status = 'A' THEN 1 END) / COUNT(attendance_status)) * 100
                )
            )) || '%' AS per"),
                DB::raw('NULL AS practical_signature'),
                DB::raw('NULL AS viva_signature')
            ])
            ->where('emp_id', $emp_id)
            ->where('offer_no', $offer_no)
            ->where('course_id', $course_id)
            ->groupBy('emp_id', 'student_id', 'course_id', 'offer_no', 'a.offer_id')
            ->orderBy('student_name')
            ->get();

        $data = [
            'reports' => $reports
        ];

        $pdf = \Barryvdh\DomPDF\Facade\PDF::loadView('examination.exam_schedule.time_table.report.exam_timetable_lab_attendance_sheet_pdf', $data)
            ->setPaper('a4', 'portrait')
            ->setOption('isHtml5ParserEnabled', true)
            ->setOption('isPhpEnabled', true);

        $pdf->render();
        $canvas = $pdf->getDomPDF()->getCanvas();
        $canvas->page_text(520, 18, "Page {PAGE_NUM} of {PAGE_COUNT}", null, 10, array(0, 0, 0));

        return $pdf->stream('Attendance Sheet.pdf');
    }


    public function examTimetTableTheoryReport($emp_id, $course_id, $offer_no)
    {
        // $reports = $results = DB::table('student_attendance as a')
        //     ->select([
        //         DB::raw("(
        //         SELECT faculty FROM faculties 
        //         WHERE faculty_id = (
        //             SELECT faculty_id FROM programs 
        //             WHERE program_id = (
        //                 SELECT program_id FROM course_offering 
        //                 WHERE offer_id = a.offer_id
        //             )
        //         )
        //     ) AS faculty"),
        //         DB::raw("(
        //         SELECT CASE 
        //             WHEN thy_or_lab = 'Theory' THEN 'Practical' 
        //             ELSE thy_or_lab 
        //         END FROM courses 
        //         WHERE course_id = a.course_id
        //     ) AS course_type"),
        //         DB::raw("(
        //         SELECT offer_type FROM course_offering 
        //         WHERE offer_id = a.offer_id
        //     ) AS offer_type"),
        //         DB::raw("(
        //         SELECT emp_name FROM employees 
        //         WHERE emp_id = a.emp_id
        //     ) AS emp_name"),
        //         DB::raw("(
        //         SELECT course_title FROM courses 
        //         WHERE course_id = a.course_id
        //     ) AS course"),
        //         DB::raw("(
        //         SELECT program_short_name FROM programs 
        //         WHERE program_id = (
        //             SELECT program_id FROM course_offering 
        //             WHERE offer_id = a.offer_id
        //         )
        //     ) AS program_name"),
        //         'student_id',
        //         DB::raw("(
        //         SELECT student_name FROM students_enrollment 
        //         WHERE student_id = a.student_id
        //     ) AS student_name"),
        //         DB::raw("(
        //         SELECT gr_no FROM students_enrollment 
        //         WHERE student_id = a.student_id
        //     ) AS grno"),
        //         'course_id',
        //         'offer_no',
        //         DB::raw("CEIL((
        //         100 - (
        //             (COUNT(CASE WHEN attendance_status = 'A' THEN 1 END) / COUNT(attendance_status)) * 100
        //         )
        //     )) || '%' AS per"),
        //         DB::raw('NULL AS practical_signature'),
        //         DB::raw('NULL AS viva_signature')
        //     ])
        //     ->where('emp_id', $emp_id)
        //     ->where('offer_no', $offer_no)
        //     ->where('course_id', $course_id)
        //     ->groupBy('emp_id', 'student_id', 'course_id', 'offer_no', 'a.offer_id')
        //     ->orderBy('student_name')
        //     ->get();

        // $reports = $results = DB::table('student_attendance as a')
        //     ->select([
        //         DB::raw("(
        //     SELECT faculty FROM faculties 
        //     WHERE faculty_id = (
        //         SELECT faculty_id FROM programs 
        //         WHERE program_id = (
        //             SELECT program_id FROM course_offering 
        //             WHERE offer_id = a.offer_id
        //         )
        //     )
        // ) AS faculty"),
        //         DB::raw("(
        //     SELECT CASE 
        //         WHEN thy_or_lab = 'Lab' THEN 'Practical' 
        //         ELSE thy_or_lab 
        //     END FROM courses 
        //     WHERE course_id = a.course_id
        // ) AS course_type"),
        //         DB::raw("(
        //     SELECT offer_type FROM course_offering 
        //     WHERE offer_id = a.offer_id
        // ) AS offer_type"),
        //         DB::raw("(
        //     SELECT emp_name FROM employees 
        //     WHERE emp_id = a.emp_id
        // ) AS emp_name"),
        //         DB::raw("(
        //     SELECT course_title FROM courses 
        //     WHERE course_id = a.course_id
        // ) AS course"),
        //         DB::raw("(
        //     SELECT program_short_name FROM programs 
        //     WHERE program_id = (
        //         SELECT program_id FROM course_offering 
        //         WHERE offer_id = a.offer_id
        //     )
        // ) AS program_name"),
        //         'a.student_id',
        //         DB::raw("(
        //     SELECT student_name FROM students_enrollment 
        //     WHERE student_id = a.student_id
        // ) AS student_name"),
        //         DB::raw("(
        //     SELECT gr_no FROM students_enrollment 
        //     WHERE student_id = a.student_id
        // ) AS grno"),
        //         'a.course_id',
        //         'a.offer_no',
        //         DB::raw("CEIL(( 
        //     100 - (
        //         (COUNT(CASE WHEN attendance_status = 'A' THEN 1 END) / COUNT(attendance_status)) * 100
        //     )
        // )) || '%' AS per"),
        //         DB::raw('NULL AS practical_signature'),
        //         DB::raw('NULL AS viva_signature'),
        //         'scr.student_exam_room' // student_exam_room column from student_course_registeration
        //     ])
        //     ->join('student_course_registeration as scr', 'a.offer_no', '=', 'scr.offer_no') // Joining with student_course_registeration
        //     ->where('a.emp_id', $emp_id)
        //     ->where('a.offer_no', $offer_no)
        //     ->where('a.course_id', $course_id)
        //     ->groupBy('a.emp_id', 'a.student_id', 'a.course_id', 'a.offer_no', 'a.offer_id', 'scr.student_exam_room')
        //     ->orderBy('student_name')
        //     ->get();

        $reports = DB::table('student_attendance as a')
            ->join('student_course_registeration as scr', function ($join) {
                $join->on('a.student_id', '=', 'scr.student_id')
                    ->on('a.course_id', '=', 'scr.course_id');
            })
            ->leftJoin('students_enrollment as se', 'a.student_id', '=', 'se.student_id')
            ->select([
                'scr.student_exam_room',
                'a.student_id',
                'se.student_name',
                'se.gr_no as grno',
                DB::raw("CEIL((100 - (
            (COUNT(CASE WHEN attendance_status = 'A' THEN 1 END) / COUNT(attendance_status)) * 100
        ))) || '%' AS per")
            ])
            ->where('a.emp_id', $emp_id)
            ->where('a.offer_no', $offer_no)
            ->where('a.course_id', $course_id)
            ->groupBy('scr.student_exam_room', 'a.student_id', 'se.student_name', 'se.gr_no')
            ->orderBy('scr.student_exam_room')
            ->orderBy('se.student_name')
            ->get()
            ->groupBy('student_exam_room');

        $report_data = DB::table('all_offerings')->where('offer_no', $offer_no)->first();

        $data = [
            'reports' => $reports,
            'report_data' => $report_data
        ];

        // dd($data);

        $pdf = \Barryvdh\DomPDF\Facade\PDF::loadView('examination.exam_schedule.time_table.report.exam_timetable_theory_attendance_sheet_pdf', $data)
            ->setPaper('a4', 'portrait')
            ->setOption('isHtml5ParserEnabled', true)
            ->setOption('isPhpEnabled', true);

        $pdf->render();
        $canvas = $pdf->getDomPDF()->getCanvas();
        $canvas->page_text(520, 18, "Page {PAGE_NUM} of {PAGE_COUNT}", null, 10, array(0, 0, 0));

        return $pdf->stream('Attendance Sheet.pdf');
    }


    public function examReportDateWise($exam_id)
    {
        $report = DB::table('COURSE_OFFERING_DETAIL as a')
            ->leftJoin('examtimetable as b', 'a.offer_no', '=', 'b.offer_no')
            ->leftJoin('semesters as s', 'a.semester_id', '=', 's.semester_id')
            ->leftJoin('course_offering as co', 'a.offer_id', '=', 'co.offer_id')
            ->leftJoin('courses as c', 'a.course_id', '=', 'c.course_id')
            ->leftJoin('employees as e', 'a.emp_id', '=', 'e.emp_id')
            ->select([
                'b.exam_date',
                DB::raw("TO_CHAR(b.exam_date, 'Day') as Exam_Day"),
                'b.exam_time',
                'b.session_no',
                'a.offer_id',
                'a.semester_id',
                's.semester_name as Semester',
                'co.program_id as Program_id',
                'co.project_id as Project_id',
                'a.course_id',
                'c.course_code as Course_Code',
                'c.credit_hrs as Credit_Hrs',
                'c.course_title as Course_Title',
                'a.emp_id',
                'a.offer_no',
                'a.section',
                DB::raw("INITCAP(e.emp_name) as Teacher")
            ])
            ->where('b.exam_id', $exam_id)
            ->whereIn('a.course_id', function ($query) {
                $query->select('course_id')
                    ->from('courses')
                    ->where('thy_or_lab', 'Theory')
                    ->orWhereNull('thy_or_lab');
            })
            ->groupBy([
                'b.exam_date',
                'b.exam_time',
                'b.session_no',
                'a.offer_id',
                'a.semester_id',
                's.semester_name',
                'co.program_id',
                'co.project_id',
                'a.course_id',
                'c.course_code',
                'c.credit_hrs',
                'c.course_title',
                'a.emp_id',
                'a.offer_no',
                'a.section',
                'e.emp_name'
            ])
            ->orderBy('b.session_no', 'asc')
            ->get();

        $data = [
            'exam_id' => $exam_id,
            'report' => $report
        ];

        $pdf = \Barryvdh\DomPDF\Facade\PDF::loadView('examination\exam_schedule\time_table\report\date_wise_pdf', $data)
            ->setPaper('a4', 'portrait')
            ->setOption('isHtml5ParserEnabled', true)
            ->setOption('isPhpEnabled', true);

        $pdf->render();
        $canvas = $pdf->getDomPDF()->getCanvas();
        $canvas->page_text(520, 18, "Page {PAGE_NUM} of {PAGE_COUNT}", null, 10, array(0, 0, 0));

        // $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('examination\exam_schedule\time_table\report\date_wise_pdf', $data)->setPaper('a4', 'landscape');

        return $pdf->stream('Offered Courses Exam Timetable Date Wise.pdf');
        // return view('examination\exam_schedule\time_table\report\teacher_wise', compact('exam_id', 'report'));
    }

    public function examDateUpdate(Request $request)
    {
        // dd($request->all());
        $data = DB::table('examtimetable')
            ->where('exam_id', $request->exam_id)
            // ->where('offer_no', $request->offer_no)
            ->where('session_no', $request->session_no)
            ->first();

        if ($data) {
            $updated = DB::table('examtimetable')
                ->where('exam_id', $request->exam_id)
                // ->where('offer_no', $request->offer_no)
                ->where('session_no', $request->session_no)
                ->update([
                    'exam_date' => $request->exam_date,
                    'exam_time' => $request->exam_time,
                    'update_user' => auth()->user()->emp_id
                ]);
        } else {
            $updated = DB::table('examtimetable')
                ->where('exam_id', $request->exam_id)
                // ->where('offer_no', $request->offer_no)
                ->where('session_no', $request->session_no)
                ->update([
                    'exam_date' => $request->exam_date,
                    'exam_time' => $request->exam_time,
                    'update_user' => auth()->user()->emp_id
                ]);
            // dd('Record Not Found', $request);
        }

        return response()->json(['success' => true, 'message' => 'Exam Date Updated Successfully.']);
    }


    public function examPrintStudentAttendance(Request $request)
    {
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

        $user   = Session::get('userinfo');
        $emp_id = $user->emp_id;

        $faculty = DB::select("select faculty,faculty_id from faculties where faculty_id in (select faculty_id from table(populate_faculties('$emp_id'))) order by faculty_id");
        $departments = DB::select("select department_name,department_id from departments where('faculty_id', $faculty->faculty_id) order by department_id");
        $project = DB::select("select project,project_id from projects where project_id in (select project_id from table(populate_projects('$emp_id'))) order by project_id");
        $programs = DB::select("select program_name,program_id from programs order by program_id");

        $searchFacultyTerm = $request->input('faculty');
        $searchProjectTerm = $request->input('project');
        $searchOfferType = $request->input('offer');

        return view('examination\exam_schedule\time_table\print_student_attendance', [
            'offer_type' => $offer_type,
            'project' => $project,
            'faculty' => $faculty,
            'departments' => $departments,
            'programs' => $programs,
            'searchFacultyTerm' => $searchFacultyTerm,
            'searchProjectTerm' => $searchProjectTerm,
            'searchOfferType' => $searchOfferType,
        ]);
    }


    public function addNewTiemTable(Request $request)
    {
        $searchFacultyTerm = $request->faculty_id;
        $searchProjectTerm = $request->project_d;
        $searchOfferType = $request->offer_type_id;
        $exxam_id = DB::select("select nvl(max(exam_id),0)+1 as v_exam_id from examtimetable_header");
        $examid = $exxam_id[0]->v_exam_id;

        return view(
            'examination.exam_schedule.time_table.new_exam_timetable',
            [
                'examid' => $examid,
                'searchProjectTerm' => $searchProjectTerm,
                'searchOfferType' => $searchOfferType,
                'searchFacultyTerm' => $searchFacultyTerm
            ]
        );
    }

    public function storeNewExamHeader(Request $request)
    {
        $entry_date = Carbon::now()->format('Y-m-d');
        $entry_user = auth()->user()->emp_id;

        $exxam_id = DB::select("select nvl(max(exam_id),0)+1 as v_exam_id from examtimetable_header");
        $examId = $exxam_id[0]->v_exam_id;

        $add = DB::table('examtimetable_header')->insert([
            'exam_id' => $examId,
            'exam_type' => $request->exam_name,
            'mid_final' => $request->mid_final,
            'offer_ids' => $request->offer_ids,
            'project_id' => $request->project_id,
            'faculty_id' => $request->faculty_id,
            'no_of_sessions' => $request->no_of_session,
            'total_seats' => $request->total_seats,
            'include_lab_courses' => $request->include_lab_courses,
            'status_for_student' => $request->status_for_student,
            'offer_type' => $request->offer_type_id,
            'entry_user' =>  $entry_user,
            'entry_date' => $entry_date,
        ]);

        // $select = DB::table('active_offerings')->where('offer_id', $request->offer_id)->get();

        try {
            DB::beginTransaction();

            // Convert offer IDs into an array
            // $offerIdsArray = $request->offer_ids;
            $offerIdsArray = explode(',', $request->offer_ids);
            $includeLabCourses = $request->include_lab_courses;
            $noOfSessions = (int) $request->no_of_session; // Total number of sessions
            $repeatSession = $noOfSessions; // Each session is repeated 'noOfSessions' times

            // Fetch Course Details
            $courseOfferings = DB::table('course_offering_detail')
                ->whereIn('offer_id', $offerIdsArray)
                ->where(function ($query) use ($includeLabCourses) {
                    if ($includeLabCourses === 'No') {
                        $query->whereIn('course_id', function ($subquery) {
                            $subquery->select('course_id')
                                ->from('courses')
                                ->where(function ($q) {
                                    $q->where('thy_or_lab', 'Theory')->orWhereNull('thy_or_lab');
                                });
                        });
                    }
                })
                ->whereNotIn('offer_no', function ($subquery) use ($examId) {
                    $subquery->select('offer_no')->from('examtimetable')->where('exam_id', $examId);
                })
                ->get();

            $data = [];
            $totalRecords = count($courseOfferings);
            $sessionNo = 1;
            $sessionLimit = $request->no_of_session;
            $count = 0;

            if ($totalRecords < $sessionLimit) {
                // Assign unique session numbers if records are fewer than 15
                foreach ($courseOfferings as $key => $courseOffering) {
                    $courseTitle = DB::table('courses')->where('course_id', $courseOffering->course_id)->value('course_title');
                    $programId = DB::table('course_offering')->where('offer_id', $courseOffering->offer_id)->value('program_id');

                    DB::table('examtimetable')->insert([
                        'exam_id' => $examId,
                        'session_no' => $key + 1, // Unique session_no for each record
                        'offer_no' => $courseOffering->offer_no,
                        'course_id' => $courseOffering->course_id,
                        'course_title' => $courseTitle,
                        'exam_Date' => null,
                        'entry_user' => $entry_user,
                        'exam_time' => null,
                        'program_id' => $programId,
                        'emp_id' => $courseOffering->emp_id,
                        'room_no' => null,
                        'admitcard_flag' => 'Y',
                    ]);

                    // $data[] = [
                    //     'exam_id' => $examId,
                    //     'session_no' => $key + 1, // Unique session_no for each record
                    //     'offer_no' => $courseOffering->offer_no,
                    //     'course_id' => $courseOffering->course_id,
                    //     'course_title' => $courseTitle,
                    //     'exam_Date' => null,
                    //     'entry_user' => $entry_user,
                    //     'exam_time' => null,
                    //     'program_id' => $programId,
                    //     'emp_id' => $courseOffering->emp_id,
                    //     'room_no' => null,
                    //     'admitcard_flag' => 'Y',
                    // ];
                }
            } else {
                // If records are 15 or more, repeat session_no up to 15 times
                $count = 0;

                foreach ($courseOfferings as $key => $courseOffering) {
                    $courseTitle = DB::table('courses')->where('course_id', $courseOffering->course_id)->value('course_title');
                    $programId = DB::table('course_offering')->where('offer_id', $courseOffering->offer_id)->value('program_id');

                    if ($count >= $sessionLimit) {
                        $sessionNo++;
                        $count = 0;

                        if ($sessionNo > $sessionLimit) {
                            return redirect()->back()->with('errors', 'Please increase $sessionLimit. The number of sessions required exceeds the current limit.');
                        }
                    }

                    DB::table('examtimetable')->insert([
                        'exam_id' => $examId,
                        'session_no' => $sessionNo,
                        'offer_no' => $courseOffering->offer_no,
                        'course_id' => $courseOffering->course_id,
                        'course_title' => $courseTitle,
                        'exam_Date' => null,
                        'entry_user' => $entry_user,
                        'exam_time' => null,
                        'program_id' => $programId,
                        'emp_id' => $courseOffering->emp_id,
                        'room_no' => null,
                        'admitcard_flag' => 'Y',
                    ]);
                    // $data[] = [
                    //     'exam_id' => $examId,
                    //     'session_no' => $sessionNo,
                    //     'offer_no' => $courseOffering->offer_no,
                    //     'course_id' => $courseOffering->course_id,
                    //     'course_title' => $courseTitle,
                    //     'exam_Date' => null,
                    //     'entry_user' => $entry_user,
                    //     'exam_time' => null,
                    //     'program_id' => $programId,
                    //     'emp_id' => $courseOffering->emp_id,
                    //     'room_no' => null,
                    //     'admitcard_flag' => 'Y',
                    // ];

                    $count++;
                }
            }

            DB::commit();
            return redirect()->back()->with('success', 'Successfully Added New Exam Timetable Header');
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }


    public function editExamHeader(Request $request)
    {
        $edit_record = DB::select("select * from examtimetable_header where exam_id= '" . $request->exam_id . "'");
        return view('examination.exam_schedule.time_table.edit_exam_timetable', compact('edit_record'));
    }


    public function deleteExamHeader(Request $request)
    {
        $delete_header = DB::table('examtimetable_header')->where('exam_id', $request->exam_id)->first();

        if ($delete_header) {
            $child = DB::table('examtimetable')->where('exam_id', $delete_header->exam_id)->delete();
            $parent = DB::table('examtimetable_header')->where('exam_id', $request->exam_id)->delete();

            return response()->json(['success' => true, 'message' => "Exam {$request->exam_id} Deleted Successfully"]);
        }

        return response()->json(['success' => false, 'message' => 'Exam ID Not Found']);
    }

    public function deleteExamHeaderChild(Request $request)
    {
        $delete_header = DB::table('examtimetable_header')->where('exam_id', $request->exam_id)->first();

        if ($delete_header) {
            $child = DB::table('examtimetable')->where('exam_id', $delete_header->exam_id)->delete();

            return response()->json(['success' => true, 'message' => 'Exam Deleted Successfully']);
        }

        return response()->json(['success' => false, 'message' => 'Exam Not Found']);
    }


    public function updateExamHeader(Request $request)
    {
        // dd($request->all());
        $update = ExamtimetableHeader::where('exam_id', $request->exam_id) // Assuming $id is the ID of the record you want to update
            ->update([
                // 'student_email' => $request->student_email,
                'exam_type' => $request->exam_name,
                'mid_final' => $request->mid_final,
                'no_of_sessions' => $request->no_of_sessions,
                'total_seats' => $request->total_seats,
                'status_for_student' => $request->status_for_student,
            ]);

        return redirect('/timetable/result?_token=AWr5snXx0S8FaPPHLcwNeA1bgpAvlYAwrZ2TPtmS&offer=' . $request->offer_type_id . '&project=' . $request->project_id . '&faculty=' . $request->faculty_id . '&submit=Search')->with('success', 'Student Status Updated Successfully');
    }


    public function transferOffer(Request $request)
    {
        // Validate input
        $request->validate([
            'offer_no'   => 'required|integer',
            'session_no' => 'required|integer',
        ]);

        $transferOfferNo = $request->offer_no;
        $transferSessionNo = $request->session_no;
        $examId = $request->exam_id;

        try {
            DB::beginTransaction();

            // Fetch total seats
            $v_total_seats = DB::table('examtimetable_header')
                ->where('exam_id', $examId)
                ->value('total_Seats');

            // Count students in the current session
            $v_total_stds1 = DB::table('student_course_reg_report')
                ->whereIn('offer_no', function ($query) use ($examId, $transferSessionNo) {
                    $query->select('offer_no')
                        ->from('examtimetable')
                        ->where('exam_id', $examId)
                        ->where('session_no', $transferSessionNo);
                })
                ->count();

            // Count students in the transfer offer
            $v_total_stds2 = DB::table('student_course_reg_report')
                ->where('offer_no', $transferOfferNo)
                ->count();

            // Check if transfer is possible
            $v_found = DB::table('student_course_reg_report')
                ->where('offer_no', $transferOfferNo)
                ->whereIn('student_id', function ($query) use ($examId, $transferSessionNo) {
                    $query->selectRaw('DISTINCT student_id')
                        ->from('student_course_reg_report')
                        ->whereIn('offer_no', function ($subQuery) use ($examId, $transferSessionNo) {
                            $subQuery->selectRaw('DISTINCT offer_no')
                                ->from('examtimetable')
                                ->where('exam_id', $examId)
                                ->where('session_no', $transferSessionNo);
                        });
                })
                ->count();

            if ($v_found == 0 && ($v_total_stds1 + $v_total_stds2) <= $v_total_seats) {
                // Get exam details
                $examDetails = DB::table('examtimetable')
                    ->where('session_no', $transferSessionNo)
                    ->where('exam_id', $examId)
                    ->selectRaw('MAX(exam_date) as exam_date, MAX(exam_time) as exam_time, MAX(room_no) as room_no')
                    ->first();

                // Update exam timetable
                DB::table('examtimetable')
                    ->where('offer_no', $transferOfferNo)
                    ->where('exam_id', $examId)
                    ->update([
                        'session_no' => $transferSessionNo,
                        'exam_date'  => $examDetails->exam_date,
                        'exam_time'  => $examDetails->exam_time,
                        'room_no'    => $examDetails->room_no,
                    ]);
            } else {
                return redirect()->back()->with('errors', 'Session Already Exist In This Offer')->withInput();
            }

            DB::commit();

            return redirect()->back()->with('success', 'Transfer Successfully');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Transfer Failed: ' . $e->getMessage());
        }
    }
}
