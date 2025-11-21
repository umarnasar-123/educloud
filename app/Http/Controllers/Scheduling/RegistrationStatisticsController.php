<?php

namespace App\Http\Controllers\Scheduling;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;


class RegistrationStatisticsController extends Controller
{

    public function totalRegisteredStudent()
    {
        $emp_id = Auth::user()->emp_id;
        $offer_type_input = "";
        $project_id_input = "";
        $faculty_id_input = "";
        $studentsWithBalances = "";
        $studentsWithoutOutstanding = "";
        $studentsWithOutstanding = "";
        $offer_type = DB::select('select distinct initcap(co.OFFER_TYPE) D, co.OFFER_TYPE R from course_offering co order by co.OFFER_TYPE');

        $projects_list = DB::select("
    SELECT INITCAP(pro.PROJECT) AS project, pro.PROJECT_ID 
    FROM projects pro 
    ORDER BY pro.PROJECT_ID
");

        $faculty = DB::select("select initcap(fac.FACULTY) D, fac.FACULTY_ID R from faculties fac where upper(fac.FACULTY) not like upper('%Administration%') order by fac.FACULTY_ID");
        // dd($faculty);

        return view("scheduling.total_registered_students.list", [
            'offer_type' => $offer_type,
            'offer_type_input' => $offer_type_input,
            'project_id_input' => $project_id_input,
            'faculty_id_input' => $faculty_id_input,
            'projects_list' => $projects_list,
            'faculty' => $faculty,
            'studentsWithBalances' => $studentsWithBalances,
            'studentsWithoutOutstanding' => $studentsWithoutOutstanding,
            'studentsWithOutstanding' => $studentsWithOutstanding
        ]);
    }

    public function getProgramForTotalRegisteredStudent(Request $request)
    {
        $facultyId = $request->input('faculty_id');
        $projectId = $request->input('project_id');
        $offerType = $request->input('offer_btn');

        $programs = DB::table('programs as p')
            ->join('course_offering as co', 'p.program_id', '=', 'co.program_id')
            ->select(DB::raw('INITCAP(p.program_name) as program_name'), 'p.program_id')
            ->when(!empty($facultyId), function ($query) use ($facultyId) {
                return $query->where('p.faculty_id', $facultyId);
            })
            ->when(!empty($projectId), function ($query) use ($projectId) {
                return $query->where('co.project_id', $projectId);
            })
            ->when(!empty($offerType), function ($query) use ($offerType) {
                return $query->where('co.offer_type', $offerType);
            })
            ->distinct()
            ->get();

        $prog = '<option value="">--- Choose a Program ---</option>';
        foreach ($programs as $d) {
            $prog .= '<option value="' . $d->program_id . '">' . $d->program_name . '</option>';
        }

        return response()->json($prog);
    }


    public function totalRegisteredStudentPost(Request $request)
    {
        $input = $request->all();
        $offer_type_input = $input['offer_type'];
        $project_id_input = $input['project_id'];
        $faculty_id_input = $input['faculty_id'];
        $program_id_input = $input['program_id'];

        $emp_id = Auth::user()->emp_id;

        $offer_type = DB::select('select distinct initcap(co.OFFER_TYPE) D, co.OFFER_TYPE R from course_offering co order by co.OFFER_TYPE');

        $projects_list = DB::select("
            SELECT INITCAP(pro.PROJECT) AS project, pro.PROJECT_ID 
            FROM projects pro 
            ORDER BY pro.PROJECT_ID
        ");

        $faculty = DB::select("select initcap(fac.FACULTY) D, fac.FACULTY_ID R from faculties fac where upper(fac.FACULTY) not like upper('%Administration%') order by fac.FACULTY_ID");

        $studentsWithBalances = DB::select("
                SELECT 
                    scrr.student_id,
                    se.STUDENT_NAME,
                    se.GR_NO,
                    se.REG_NO,
                    scrr.CLASS_CODE,
                    (SELECT s.SEMESTER_NAME FROM semesters s WHERE s.SEMESTER_ID = scrr.semester_id) AS Semester,
                    scrr.offer_type,
                    COUNT(scrr.OFFER_NO) AS Registerd_courses,
                    (
                        SELECT NVL(SUM(sl.dr), 0) - NVL(SUM(sl.cr), 0)
                        FROM student_ledger sl 
                        WHERE sl.STUDENT_ID = scrr.STUDENT_ID
                    ) AS Balance,
                    MAX(scrr.TRANS_DATE) AS Max_Registration_Date,
                    co.REG_END_DATE,
                    CASE 
                        WHEN (
                            SELECT NVL(SUM(sl.dr), 0) - NVL(SUM(sl.cr), 0)
                            FROM student_ledger sl 
                            WHERE sl.STUDENT_ID = scrr.STUDENT_ID
                        ) > 0 THEN 'With Outstanding'
                        ELSE 'Without Outstanding'
                    END AS balance_status
                FROM 
                    student_course_reg_report scrr
                JOIN 
                    students_enrollment se ON scrr.STUDENT_ID = se.STUDENT_ID
                JOIN 
                    course_offering co ON scrr.OFFER_ID = co.OFFER_ID
                WHERE 
                    scrr.PROJECT_ID = :project_id
                    AND scrr.OFFER_TYPE = :offer_type
                    AND (:faculty_id IS NULL OR scrr.FACULTY_ID = :faculty_id)
                    AND (:program_id IS NULL OR scrr.PROGRAM_ID = :program_id)
                GROUP BY 
                    scrr.student_id,
                    scrr.semester_id,
                    se.STUDENT_NAME,
                    se.GR_NO,
                    se.REG_NO,
                    scrr.CLASS_CODE,
                    scrr.offer_type,
                    co.REG_END_DATE
                ORDER BY 
                    se.STUDENT_NAME
            ", [
            'project_id' => $project_id_input,
            'offer_type' => $offer_type_input,
            'faculty_id' => $faculty_id_input,
            'program_id' => $program_id_input,
        ]);


        $studentsWithOutstanding = collect($studentsWithBalances)->where('balance_status', 'With Outstanding');
        $studentsWithoutOutstanding = collect($studentsWithBalances)->where('balance_status', 'Without Outstanding');



        return view("scheduling.total_registered_students.list")->with([
            'offer_type' => $offer_type,
            'projects_list' => $projects_list,
            'faculty' => $faculty,
            'studentsWithBalances' => $studentsWithBalances,
            'studentsWithOutstanding' => $studentsWithOutstanding,
            'studentsWithoutOutstanding' => $studentsWithoutOutstanding,
            'project_id_input' => $project_id_input,
            'faculty_id_input' => $faculty_id_input,
            'program_id_input' => $program_id_input,
            'offer_type_input' => $offer_type_input
        ]);
    }


    public function registeredUnregisteredStudents()
    {

        $emp_id = Auth::user()->emp_id;

        $offer_type = DB::select('select year a,year b from offer_types order by to_number(substr(year,-4)) desc,sno');

        $projects_list = DB::select("select project,project_id from projects
                                    where project_id in (select project_id from table(populate_projects('$emp_id')))
                                    order by project_id");

        $faculty = DB::select("select faculty,faculty_id from faculties
                                where faculty_id in (select faculty_id from table(populate_faculties('$emp_id')))
                                order by faculty_id");

        $reports = [
            'registered_student_courses_detail' => 'Registered Student Courses Detail',
            'registered_courses' => 'Registered Courses Detail',
            'teacher_wise_timetable' => 'Offered Courses Timetable Teacher wise',
            'semester_balance' => 'Registered Student Course Semester Balance wise Report',
        ];

        return view("scheduling.registred_unregistred_std.index")->with([
            'offer_type' => $offer_type,
            'projects_list' => $projects_list,
            'faculty' => $faculty,
            'reports' => $reports
        ]);
    }

    public function registeredUnregisteredStudentsPost(Request $request)
    {
        $input = $request->all();
        $offer_type_ID = $input['offer_type_id'];
        $projectId = $input['project_id'];
        $facultyId = $input['faculty_id'];
        $projectId = intval($projectId);
        $facultyId = intval($facultyId);
        $offerType = addslashes($offer_type_ID); // To escape any single quotes


        // dd($offer_type_ID,$projectId,$facultyId);
        $results = DB::select("
    SELECT  
      Project_id,
      offer_id,
      Program_id,
      (SELECT program_name FROM programs WHERE program_id = a.program_id) AS Program,
      offer_type,
      reg_start_date,
      reg_end_Date,
      Activity_end_date,

      (SELECT COUNT(*) 
       FROM students_enrollment_report 
       WHERE status = 'Active' 
         AND program_id = a.program_id  
         AND project_id = {$projectId}
      ) AS Total_Stds,

      (SELECT COUNT(DISTINCT student_id) 
       FROM student_course_registeration 
       WHERE base_offer_id = a.offer_id
      ) AS Enrolled,

      (
        (SELECT COUNT(*) 
         FROM students_enrollment_report 
         WHERE status = 'Active' 
           AND program_id = a.program_id  
           AND project_id = {$projectId}
        ) 
        - 
        (SELECT COUNT(DISTINCT student_id) 
         FROM student_course_registeration 
         WHERE base_offer_id = a.offer_id
        )
      ) AS Difference,

      'DropUnReg' AS Drop_UnReg,

      (SELECT ROWIDTOCHAR(rowid) 
       FROM offer_sms_email_settings 
       WHERE offer_type = 'Registered and Unregistered'
       AND ROWNUM = 1
      ) AS pass_rowid,

      NULL AS SMS_Email

    FROM course_offering a

    WHERE project_id = {$projectId}
      AND program_id IN (
        SELECT program_id 
        FROM programs 
        WHERE faculty_id = {$facultyId}
      )
      AND offer_type = '{$offerType}'

    GROUP BY 
      Project_id, 
      offer_id, 
      offer_type, 
      Program_id, 
      reg_start_date, 
      reg_end_Date, 
      Activity_end_date

    ORDER BY offer_id DESC
");


        // dd($results);
        $unreg_std_list = '';
        $total_stds_sum = 0;
        $enrolled_sum = 0;
        $difference_sum = 0;

        if (count($results) > 0) {
            foreach ($results as $row) {
                $total_stds_sum += (int) $row->total_stds;
                $enrolled_sum += (int) $row->enrolled;
                $difference_sum += (int) $row->difference;

                $unreg_std_list .= '<tr>';
                $unreg_std_list .= '<td>' . $row->offer_id . '</td>';
                $unreg_std_list .= '<td>' . $row->program . '</td>';
                $unreg_std_list .= '<td>' . $row->offer_type . '</td>';
                $unreg_std_list .= '<td>' . date('d-M-Y', strtotime($row->reg_start_date)) . '</td>';
                $unreg_std_list .= '<td>' . date('d-M-Y', strtotime($row->reg_end_date)) . '</td>';
                $unreg_std_list .= '<td>' . date('d-M-Y', strtotime($row->activity_end_date)) . '</td>';
                $unreg_std_list .= '<td>' . $row->total_stds . '</td>';
                $unreg_std_list .= '<td>' . $row->enrolled . '</td>';
                $unreg_std_list .= '<td>' . $row->difference . '</td>';
                $unreg_std_list .= '</tr>';
            }
        } else {
            $unreg_std_list = '<tr><td colspan="9" class="text-center text-danger">No Data Found</td></tr>';
        }

        return response()->json([
            'unreg_std_list' => $unreg_std_list,
            'total_stds_sum' => $total_stds_sum,
            'enrolled_sum' => $enrolled_sum,
            'difference_sum' => $difference_sum
        ]);




    }

    public function registeredUnregisteredStudentsReports(Request $request)
    {

        $request->validate([
            'type' => 'required|string',
            'offer_type' => 'required',
            'project_id' => 'required',
            'faculty_id' => 'required',
        ]);

        $type = $request->type;
        $offer_type = $request->offer_type;
        $project_id = $request->project_id;
        $faculty_id = $request->faculty_id;

        if (!$type || !$offer_type || !$project_id || !$faculty_id) {
            return back()->with('error', 'Missing required fields.');
        }

        $dateTime = date('D d M Y (h:i A)');
        $userutl = 'https://ums.hamdard.edu.pk/public/assets/images/favicon.png';
        $headers = @get_headers($userutl);
        if (!$headers || strpos($headers[0], '404') !== false) {
            $userutl = 'http://localhost/public/assets/images/favicon.png';
        }

        $faculty = DB::table('faculties')
            ->where('FACULTY_ID', $faculty_id)
            ->first('faculty');
        $project = DB::table('projects')
            ->where('project_id', $project_id)
            ->first('project');

        $project = is_object($project) ? $project->project : $project;
        $faculty = is_object($faculty) ? $faculty->faculty : $faculty;

        switch ($type) {
            case 'registered_student_courses_detail':

                $registered_student_courses_detail = DB::select("
                        SELECT 
                            se.STUDENT_ID, 
                            se.GR_NO, 
                            se.REG_NO, 
                            se.STUDENT_NAME, 
                            p.PROGRAM_NAME, 
                            mcc.CLASS_CODE, 
                            COUNT(scr.COURSE_ID) AS COURSE_COUNT, 
                            SUM(c.CREDIT_HRS) AS CREDIT_HRS, 
                            f.FACULTY, 
                            pj.PROJECT
                        FROM 
                            students_enrollment se
                        JOIN 
                            student_course_registeration scr ON se.STUDENT_ID = scr.STUDENT_ID
                        JOIN 
                            main_class_codes mcc ON se.CLASS_CODE_ID = mcc.CLASS_CODE_ID
                        JOIN 
                            courses c ON scr.COURSE_ID = c.COURSE_ID
                        JOIN 
                            programs p ON mcc.PROGRAM_ID = p.PROGRAM_ID
                        JOIN 
                            faculties f ON p.FACULTY_ID = f.FACULTY_ID
                        JOIN 
                            projects pj ON mcc.PROJECT_ID = pj.PROJECT_ID
                        WHERE 
                            se.STATUS = 'Active'
                            AND scr.OFFER_ID IN (
                                SELECT OFFER_ID 
                                FROM course_offering 
                                WHERE offer_type = :offer_type
                            )
                            AND (:faculty_id IS NULL OR f.FACULTY_ID = :faculty_id)
                            AND (:project_id IS NULL OR pj.PROJECT_ID = :project_id)
                        GROUP BY 
                            se.STUDENT_ID, 
                            se.GR_NO, 
                            se.REG_NO, 
                            se.STUDENT_NAME, 
                            p.PROGRAM_NAME, 
                            mcc.CLASS_CODE, 
                            f.FACULTY, 
                            pj.PROJECT
                    ", [
                    'offer_type' => $offer_type,
                    'faculty_id' => $faculty_id,
                    'project_id' => $project_id
                ]);

                $groupedSudentCoursesDetail = collect($registered_student_courses_detail)->groupBy(function ($item) {
                    return $item->program_name . '|' . $item->class_code;
                });

                $data = [
                    'groupedSudentCoursesDetail' => $groupedSudentCoursesDetail,
                    'dateTime' => $dateTime,
                    'faculty' => $faculty,
                    'project' => $project,
                    'userutl' => $userutl
                ];

                $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('scheduling.registred_unregistred_std.reports.registered_student_courses_detail', $data)
                    ->setPaper('A4', 'portrait')
                    ->setOption('isHtml5ParserEnabled', true)
                    ->setOption('isPhpEnabled', true);

                $pdf->render();
                $canvas = $pdf->getDomPDF()->getCanvas();
                $canvas->page_text(520, 820, "Page {PAGE_NUM} of {PAGE_COUNT}", null, 10, array(0, 0, 0));

                return $pdf->stream('registered_student_courses_detail.pdf');



            case 'registered_courses':

                $registered_courses = DB::select(<<<SQL
                        SELECT 
                            offer_no,
                            course_id,
                            (SELECT course_code FROM courses WHERE course_id = a.course_id) AS Course_Code,
                            (SELECT course_title FROM courses WHERE course_id = a.course_id) AS Course_Title,
                            (SELECT emp_name FROM employees WHERE emp_id = a.emp_id) AS Teacher,
                            (SELECT faculty_id FROM courses WHERE course_id = a.course_id) AS faculty_id,
                            (SELECT COUNT(student_id) FROM student_course_registeration WHERE offer_no = a.offer_no) AS Total_Registered,
                            CASE
                                WHEN (SELECT COUNT(student_id) FROM student_course_registeration WHERE offer_no = a.offer_no) > 0 THEN
                                    'Registered Courses'
                                ELSE
                                    'Un Registered Courses'
                            END AS Status,
                            a.emp_id,
                            pg.program_name
                        FROM 
                            course_offering_detail a
                            JOIN course_offering co ON a.offer_id = co.offer_id
                            JOIN programs pg ON co.program_id = pg.program_id
                        WHERE 
                            co.project_id = :project_id
                            AND co.offer_type = :offer_type
                            AND pg.faculty_id = :faculty_id
                        GROUP BY 
                            offer_no, 
                            course_id, 
                            a.emp_id, 
                            pg.program_name
                    SQL,
                    [
                        'project_id' => $project_id,
                        'offer_type' => $offer_type,
                        'faculty_id' => $faculty_id
                    ]
                );

                $groupedRegisteredCourses = collect($registered_courses)->groupBy(function ($item) {
                    return $item->program_name;
                });

                $data = [
                    'groupedRegisteredCourses' => $groupedRegisteredCourses,
                    'dateTime' => $dateTime,
                    'faculty' => $faculty,
                    'project' => $project,
                    'userutl' => $userutl
                ];

                $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('scheduling.registred_unregistred_std.reports.registered_courses_detail', $data)
                    ->setPaper('A4', 'portrait')
                    ->setOption('isHtml5ParserEnabled', true)
                    ->setOption('isPhpEnabled', true);

                $pdf->render();
                $canvas = $pdf->getDomPDF()->getCanvas();
                $canvas->page_text(520, 820, "Page {PAGE_NUM} of {PAGE_COUNT}", null, 10, array(0, 0, 0));

                return $pdf->stream('registered_courses_detail.pdf');

            case 'teacher_wise_timetable':


                $teacher_wise_timetable = DB::select(
                    "SELECT 
                        (SELECT emp_name FROM employees WHERE emp_id = a.emp_id) AS employee_name,
                        a.offer_no,
                        a.offer_id,
                        a.course_id,
                        (SELECT course_code FROM courses WHERE course_id = a.course_id) AS course_code,
                        (SELECT course_title FROM courses WHERE course_id = a.course_id) AS course_title,
                        (
                            SELECT COUNT(DISTINCT student_id)
                            FROM student_course_registeration
                            WHERE offer_no = a.offer_no
                        ) AS reg_students,
                        p.program_name,
                        t.*
                    FROM 
                        course_offering_detail a
                    LEFT JOIN 
                        course_offering_timetable t ON a.offer_no = t.offer_no
                    JOIN 
                        course_offering co ON a.offer_id = co.offer_id
                    JOIN 
                        programs p ON co.program_id = p.program_id
                    WHERE 
                        co.project_id = :v_project_id
                        AND p.faculty_id = :v_faculty_id
                        AND co.offer_type = :v_offer_type",
                    [
                        'v_project_id' => $project_id,
                        'v_faculty_id' => $faculty_id,
                        'v_offer_type' => $offer_type,
                    ]
                );

                            
                $groupedTeacherWiseTimetable = collect($teacher_wise_timetable)->groupBy(function ($item) {
                    return $item->program_name . '|' . $item->class_code;
                });

                $data = [
                    'groupedTeacherWiseTimetable' => $groupedTeacherWiseTimetable,
                    'dateTime' => $dateTime,
                    'faculty' => $faculty,
                    'project' => $project,
                    'userutl' => $userutl
                ];

                $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('scheduling.registred_unregistred_std.reports.offered_courses_timetable_teacher_wise', $data)
                    ->setPaper('A4', 'portrait')
                    ->setOption('isHtml5ParserEnabled', true)
                    ->setOption('isPhpEnabled', true);

                $pdf->render();
                $canvas = $pdf->getDomPDF()->getCanvas();
                $canvas->page_text(520, 820, "Page {PAGE_NUM} of {PAGE_COUNT}", null, 10, array(0, 0, 0));

                return $pdf->stream('offered_courses_timetable_teacher_wise.pdf');

            case 'semester_balance':


            default:
                return redirect()->back()->with('error', 'Invalid Report Type');
        }
    }


    // public function registeredUnregisteredStudentsReports(Request $request)
    // {
    //     dd($request->all());

    // }



    public function activeStudentList()
    {
        $data = DB::select("select student_id,student_name,STUDENT_CELL_NO from students_enrollment where status='Active' order by student_id asc");
        //        $result = DB::table('students_enrollment')
        //            ->select('student_id', 'student_name', 'STUDENT_CELL_NO')
        //            ->where('status', 'Active')
        //            ->orderBy('student_id', 'asc')
        //            ->get();

        // Count total number of student_id records
        $totalStudents = DB::table('students_enrollment')
            ->where('status', 'Active')
            ->count();

        // Output the results
        return view("scheduling.registration_statistics.registration_statistics")->with(['data' => $data, 'totalStudents' => $totalStudents]);
    }

    public function firstSemAutoReg()
    {
        $result_sheet = [];

        $emp_id = Auth::user()->emp_id;

        $projects_list = DB::select("select project,project_id from projects
                                    where project_id in (select project_id from table(populate_projects('$emp_id')))
                                    order by project_id");

        $faculty = DB::select("select faculty,faculty_id from faculties
                                where faculty_id in (select faculty_id from table(populate_faculties('$emp_id')))
                                order by faculty_id");

        // $offer_type = DB::select('select year a,year b from offer_types order by to_number(substr(year,-4)) desc,sno');

        //$project = DB::select('select project,project_id from projects order by project_id');
        //$faculty = DB::select('select faculty,faculty_id from faculties order by faculty');

        return view("scheduling.registration_statistics.first_sem_auto_reg", [
            'projects_list' => $projects_list,
            'faculty' => $faculty,
            'result_sheet' => $result_sheet
        ]);
    }


    public function getprogram(Request $request)
    {
        $input = $request->all();

        $programs = DB::select("select program_name,program_id from programs where faculty_id='" . $input['faculty_id'] . "'
            order by 1");

        $pro = '<option value="0">Choose a Program</option>';
        foreach ($programs as $p) {
            $pro .= '<option value="' . $p->program_id . '">' . $p->program_name . '</option>';
        }

        return $pro;
    }

    public function getOfferType(Request $request)
    {
        $input = $request->all();

        $offer_type = DB::select("select distinct offer_type,offer_id from all_offerings
                                    where offer_id in (select max(offer_id) from all_offerings
                                    where program_id='" . $input['programs_id'] . "'
                                    and project_id='" . $input['project_id'] . "'
                                    )");

        $offer = '<option value="0">Choose Offer Type</option>';
        foreach ($offer_type as $o) {
            $offer .= '<option value="' . $o->offer_id . '">' . $o->offer_type . '</option>';
        }

        return $offer;
    }

    public function getOfferTypePostListData(Request $request)
    {
        $input = $request->all();

        $list_data = DB::select("select
        a.offer_id,
        (select program_name from programs where program_id=(select program_id from course_offering where offer_id=a.offer_id)) Program,
        a.offer_no,
        a.emp_id,
        a.course_id,
        a.max_capacity,
        a.class_Code_id,
        (select count(*) from students_enrollment_Report where class_code_id=a.class_code_id and status='Active') Active_Stds,
        a.section,
        (select initcap(course_title) from courses where course_id=a.course_id) course,
        (SELECT COURSE_code FROM COURSES WHERE COURSE_ID=A.COURSE_ID) COURSE_code,
        (select credit_hrs from courses where course_id=a.course_id) as CrHrs,
        (select initcap(emp_name) from employees where emp_id=a.emp_id) Teacher,
        (select initcap(emp_name) from employees where emp_id=a.emp_id2) Thy_Teacher,
        a.SEMESTER_ID,
        (SELECT SEMESTER_NAME FROM SEMESTERS WHERE SEMESTER_ID=A.SEMESTER_ID) Semester,
        (SELECT SEMESTER_NAME FROM SEMESTERS WHERE SEMESTER_ID=A.SEMESTER_ID)||' ('||
        (select class_code from main_class_codes where class_code_id=a.class_code_id)
        ||')' as Semester_and_Class_Code,
        rtrim (xmlagg (xmlelement (e, substr(day,1,3)||'('||session_ids||')' || ',')).extract ('//text()'), ',') TimeTable,
        (select count(*) from student_course_reg_report
            where offer_no=a.offer_no
            and student_id in (select student_id from students_enrollment_report where class_code_id=a.class_code_id) and nvl(section,'0')=nvl(a.section,'0')
        ) as Batch_Reg,

        (select count(*) from student_course_reg_report where offer_no=a.offer_no) as Total_Reg
        from   course_offering_detail a,course_offering_timetable b
        where a.offer_no=b.offer_no(+)
        and   semester_id=1
        and   offer_id='" . $input['offer_id'] . "'
        group by a.offer_id,a.offer_no,a.emp_id,a.emp_id2,a.course_id,a.max_capacity,a.semester_id,a.section,a.class_code_id
        order by program,a.offer_id,a.semester_id,a.section,course,a.course_id
        ");
        //        $pro = '<option value="0">Choose a Program</option>';
        $data = '';
        //        $data .= '<tr><th>'.$list_data[0]->program.'</th>';
        //        $data .= '</tr>';
        foreach ($list_data as $val) {

            $data .= '<tr><td>' . $val->offer_id . '</td>';
            $data .= '<td>' . $val->semester_and_class_code . '</td>';
            $data .= '<td>' . $val->section . '</td>';
            $data .= '<td>' . $val->class_code_id . '</td>';
            $data .= '<td>' . $val->course_id . '</td>';
            $data .= '<td>' . $val->course_code . '</td>';
            $data .= '<td>' . $val->course . '</td>';
            $data .= '<td>' . $val->crhrs . '</td>';
            $data .= '<td>' . $val->teacher . '</td>';
            $data .= '<td>' . $val->timetable . '</td>';
            $data .= '<td>' . $val->max_capacity . '</td>';
            $data .= '<td>' . $val->active_stds . '</td>';
            $data .= '<td>' . $val->batch_reg . '</td>';
            $data .= '<td>' . $val->total_reg . '</td></tr>';
        }

        return $data;
    }

    public function regStdList()
    {
        $emp_id = Auth::user()->emp_id;
        $offer_type_input = "";
        $project_id_input = "";
        $faculty_id_input = "";
        $offer_type = DB::select('select year a,year b from offer_types order by to_number(substr(year,-4)) desc,sno');

        $projects_list = DB::select("select project,project_id from projects
                                    where project_id in (select project_id from table(populate_projects('$emp_id')))
                                    order by project_id");

        $faculty = DB::select("select faculty,faculty_id from faculties
                                where faculty_id in (select faculty_id from table(populate_faculties('$emp_id')))
                                order by faculty_id");


        return view("scheduling.registration_statistics.registered_std", [
            'offer_type' => $offer_type,
            'offer_type_input' => $offer_type_input,
            'project_id_input' => $project_id_input,
            'faculty_id_input' => $faculty_id_input,
            'projects_list' => $projects_list,
            'faculty' => $faculty
        ]);
    }

    public function regStd_courseList()
    {
        $emp_id = Auth::user()->emp_id;

        $offer_type = DB::select('select year a,year b from offer_types order by to_number(substr(year,-4)) desc,sno');

        $projects_list = DB::select("select project,project_id from projects
                                    where project_id in (select project_id from table(populate_projects('$emp_id')))
                                    order by project_id");

        $faculty = DB::select("select faculty,faculty_id from faculties
                                where faculty_id in (select faculty_id from table(populate_faculties('$emp_id')))
                                order by faculty_id");


        return view("scheduling.registration_statistics.registered_std_courses", [
            'offer_type' => $offer_type,
            'projects_list' => $projects_list,
            'faculty' => $faculty
        ]);
    }

    public function regStdListData_coursesPost(Request $request)
    {
        $input = $request->all();
        $offer_type_input = $input['offer_type'];
        $project_id_input = $input['project_id'];
        $faculty_id_input = $input['faculty_id'];
        $dept_id_input = $input['dept'];

        $emp_id = Auth::user()->emp_id;

        $offer_type = DB::select('select year a,year b from offer_types order by to_number(substr(year,-4)) desc,sno');

        $projects_list = DB::select("select project,project_id from projects
                                    where project_id in (select project_id from table(populate_projects('$emp_id')))
                                    order by project_id");

        $faculty = DB::select("select faculty,faculty_id from faculties
                                where faculty_id in (select faculty_id from table(populate_faculties('$emp_id')))
                                order by faculty_id");
        $reg_data = DB::select("select
            a.offer_id,
            a.offer_type,
            a.project_id,
            c.father_name,
            c.dob,
            c.reg_no,
            c.admission_date,
            (select project from projects where project_id=a.project_id) Project,
            a.program_id,
            (select nvl(program_short_name,program_name) from programs where program_id=a.program_id) program,
            b.student_id,
            c.STUDENT_CELL_NO, -- extra field
            (select student_name from students_enrollment where student_id=b.student_id) as Student_Name,
            (select class_code_id from students_enrollment_Report where student_id=b.student_id) as Class_code_id,
            (select class_code from students_enrollment_Report where student_id=b.student_id) as Class_code
            from all_offerings a,student_course_Registeration b, students_enrollment c
            where a.offer_id=b.base_offer_id
            and b.student_id=c.student_id -- extra condition
            and a.offer_type='" . $offer_type_input . "'
            and a.project_id='" . $project_id_input . "'
            and (a.faculty_id='" . $faculty_id_input . "' or '" . $faculty_id_input . "' is null)
            and (a.department_id='" . $dept_id_input . "' or '" . $dept_id_input . "' is null)
            --group by a.offer_id,a.offer_type,a.project_id,a.program_id,b.student_id,c.STUDENT_CELL_NO
            order by a.offer_id,class_code_id desc,student_name");

        return view("scheduling.registration_statistics.registered_std")->with([
            'offer_type' => $offer_type,
            'projects_list' => $projects_list,
            'faculty' => $faculty,
            'reg_data' => $reg_data,
            'project_id_input' => $project_id_input,
            'faculty_id_input' => $faculty_id_input,
            'dept_id_input' => $dept_id_input,
            'offer_type_input' => $offer_type_input
        ]);
    }

    public function regStdListPost(Request $request)
    {
        $input = $request->all();
        //dd($input);

        $dept = DB::select("select department_name,department_id from departments where faculty_id='" . $input['faculty_id'] . "'
                        order by 1");

        $depart = '<option value="">Choose a Department</option>';
        foreach ($dept as $d) {
            $depart .= '<option value="' . $d->department_id . '">' . $d->department_name . '</option>';
        }
        return $depart;
    }

    public function regStdListDataPost(Request $request)
    {
        $input = $request->all();
        $offer_type_input = $input['offer_type'];
        $project_id_input = $input['project_id'];
        $faculty_id_input = $input['faculty_id'];
        $dept_id_input = $input['dept'];

        $emp_id = Auth::user()->emp_id;

        $offer_type = DB::select('select year a,year b from offer_types order by to_number(substr(year,-4)) desc,sno');

        $projects_list = DB::select("select project,project_id from projects
                                    where project_id in (select project_id from table(populate_projects('$emp_id')))
                                    order by project_id");

        $faculty = DB::select("select faculty,faculty_id from faculties
                            where faculty_id in (select faculty_id from table(populate_faculties('$emp_id')))
                            order by faculty_id");
        $reg_data = DB::select("select
            a.offer_id,
            a.offer_type,
            a.project_id,
            c.father_name,
            c.dob,
            c.reg_no,
            c.admission_date,
            (select project from projects where project_id=a.project_id) Project,
            a.program_id,
            (select nvl(program_short_name,program_name) from programs where program_id=a.program_id) program,
            b.student_id,
            c.STUDENT_CELL_NO, -- extra field
            (select student_name from students_enrollment where student_id=b.student_id) as Student_Name,
            (select class_code_id from students_enrollment_Report where student_id=b.student_id) as Class_code_id,
            (select class_code from students_enrollment_Report where student_id=b.student_id) as Class_code
            from all_offerings a,student_course_Registeration b, students_enrollment c
            where a.offer_id=b.base_offer_id
            and b.student_id=c.student_id -- extra condition
            and a.offer_type='" . $offer_type_input . "'
            and a.project_id='" . $project_id_input . "'
            and (a.faculty_id='" . $faculty_id_input . "' or '" . $faculty_id_input . "' is null)
            and (a.department_id='" . $dept_id_input . "' or '" . $dept_id_input . "' is null)
            group by a.offer_id,a.offer_type,a.project_id,a.program_id,b.student_id,c.STUDENT_CELL_NO,c.father_name,c.dob,c.reg_no, c.admission_date
            order by a.offer_id,class_code_id desc,student_name");

        //dd($reg_data);

        return view("scheduling.registration_statistics.registered_std")->with([
            'offer_type' => $offer_type,
            'projects_list' => $projects_list,
            'faculty' => $faculty,
            'reg_data' => $reg_data,
            'project_id_input' => $project_id_input,
            'faculty_id_input' => $faculty_id_input,
            'dept_id_input' => $dept_id_input,
            'offer_type_input' => $offer_type_input
        ]);
    }

    public function activeOrDropoutStudentList(Request $request)
    {
        if ($request->sel_year) {
            $year = $request->sel_year;
            $nextYear = $year + 1;
            $faculty_id = $request->faculty_id;

            $data = DB::select("SELECT STATUS, SUM(total_records) AS total_enrollment
            FROM (
            SELECT STATUS, COUNT(*) AS total_records
            FROM STUDENTS_ENROLLMENT_REPORT
            WHERE STUDENTS_ENROLLMENT_REPORT.FACULTY_ID = $faculty_id AND CLASS_CODE_ID IN (
                SELECT CLASS_CODE_ID
                FROM MAIN_CLASS_CODES
                WHERE YEAR = $year AND SESSIONS = 'Fall'
            )
            AND student_id LIKE '%-$year'
            GROUP BY STATUS

            UNION

            SELECT STATUS, COUNT(*) AS total_records
            FROM STUDENTS_ENROLLMENT_REPORT
            WHERE STUDENTS_ENROLLMENT_REPORT.FACULTY_ID = $faculty_id AND CLASS_CODE_ID IN (
                SELECT CLASS_CODE_ID
                FROM MAIN_CLASS_CODES
                WHERE YEAR = $nextYear AND SESSIONS = 'Spring'
            )
            AND student_id LIKE '%-$nextYear'
            GROUP BY STATUS
            )
            GROUP BY STATUS");
            return view("scheduling.active_or_dropout.active_or_dropout")->with(['data' => $data]);
        }

        return view("scheduling.active_or_dropout.active_or_dropout");
    }

    public function regStdSummary(Request $request)
    {
        $emp_id = Auth::user()->emp_id;

        $offer_type = DB::select('select year a,year b from offer_types order by to_number(substr(year,-4)) desc,sno');

        $projects_list = DB::select("select project,project_id from projects
                                    where project_id in (select project_id from table(populate_projects('$emp_id')))
                                    order by project_id");

        $faculty = DB::select("select faculty,faculty_id from faculties
                                where faculty_id in (select faculty_id from table(populate_faculties('$emp_id')))
                                order by faculty_id");

        return view("scheduling.registration_statistics.regi_std_summary_prg_wise")->with([
            'offer_type' => $offer_type,
            'projects_list' => $projects_list,
            'faculty' => $faculty
        ]);
    }

    public function regStdSummaryPost(Request $request)
    {
        $input = $request->all();
        $offer_type = $input['offer_type_id'];
        $project_id = $input['project_id'];
        $faculty_id = $input['faculty_id'];
        // dd($input['offer_type_id']);

        $std_project = DB::select("select
            distinct a.project_id,
            --a.offer_type
            (select project from projects where project_id=a.project_id) Project
            from all_offerings a,student_course_Registeration b
            where a.offer_id=b.base_offer_id
            and a.offer_type='" . $offer_type . "'
            and (a.project_id='" . $project_id . "' or '" . $project_id . "' is null)
            and (a.faculty_id='" . $faculty_id . "' or '" . $faculty_id . "' is null)
           -- and (a.department_id=:p1725_search_Department_id or :p1725_search_department_id is null)
            group by a.project_id
            order by a.project_id");

        $data = '';
        $grand_total = 0;

        foreach ($std_project as $val1) {

            $std_faculty = DB::select("select
            distinct a.faculty_id,
            --a.offer_type
            (select faculty from faculties where faculty_id=a.faculty_id) faculty
            from all_offerings a,student_course_Registeration b
            where a.offer_id=b.base_offer_id
            and a.offer_type='" . $offer_type . "'
            and (a.project_id='" . $val1->project_id . "' or '" . $val1->project_id . "' is null)
            and (a.faculty_id='" . $faculty_id . "' or '" . $faculty_id . "' is null)
           -- and (a.department_id=:p1725_search_Department_id or :p1725_search_department_id is null)
            group by a.faculty_id
            order by a.faculty_id");
            $data .= '<tr style="background: #228000a6">';
            $data .= '<td colspan="3" style="font-weight: 700;">' . $val1->project . '</td>';
            $data .= '</tr>';
            foreach ($std_faculty as $val_fac) {
                $faculty_tot = 0;

                $data .= '<tr style="background: #228000a6">';
                $data .= '<td colspan="3" style="font-weight: 700;">' . $val_fac->faculty . '</td>';
                $data .= '</tr>';

                $std_summary = DB::select("select
            a.offer_type,
            a.project_id,
            (select project from projects where project_id=a.project_id) Project,
            a.faculty_id,
            (select faculty from faculties where faculty_id=a.faculty_id) Faculty,
            a.program_id,
            (select program_name from programs where program_id=a.program_id) program,
            --a.department_id,
            --(select department_name from departments where department_id=a.department_id) deparment,
            Count(distinct student_id) Total_Students
            from all_offerings a,student_course_Registeration b
            where a.offer_id=b.base_offer_id
            and a.offer_type='" . $offer_type . "'
            and (a.project_id='" . $val1->project_id . "' or '" . $val1->project_id . "' is null)
            and (a.faculty_id='" . $val_fac->faculty_id . "' or '" . $val_fac->faculty_id . "' is null)
           -- and (a.department_id=:p1725_search_Department_id or :p1725_search_department_id is null)
            --and  a.semester_id in (select max(semester_id),max(program_id) from program_semesters where program_id=a.program_id)
            group by a.offer_type,a.project_id,a.faculty_id,a.program_id
            order by a.project_id,a.faculty_id,total_students desc,a.program_id");
                foreach ($std_summary as $val) {
                    $data .= '<tr>';
                    $data .= '<td>' . $val->faculty . '</td>';
                    $grand_total += $val->total_students;
                    $faculty_tot += $val->total_students;
                    $data .= '<td>' . $val->total_students . '</td>';
                    $data .= '<td style="font-size: 10px;">' . $val->program . '</td>';
                    $data .= '</tr>';
                }
                //dd($tot);
                $data .= '<tr style="background: #59a8acbf">';
                $data .= '<td style="font-weight: 700;">Faculty Total</td>';
                $data .= '<td style="font-weight: 700;">' . $faculty_tot . '</td>';
                $data .= '<td></td>';
                $data .= '</tr>';
            }
        }
        $data .= '<tr style="background: #228000a6">';
        $data .= '<td style="font-weight: 700;">Grand Total</td>';
        $data .= '<td style="font-weight: 700;">' . $grand_total . '</td>';
        $data .= '<td></td>';
        $data .= '</tr>';

        $last_sem = DB::select("select
        a.offer_type,
        a.project_id,
        (select project from projects where project_id=a.project_id) Project,
        a.faculty_id,
        (select faculty from faculties where faculty_id=a.faculty_id) Faculty,
        a.program_id,
        (select program_name from programs where program_id=a.program_id) program,
        --a.department_id,
        --(select department_name from departments where department_id=a.department_id) deparment,
        Count(distinct student_id) Total_Students
        from all_offerings a,student_course_Registeration b
        where a.offer_id=b.base_offer_id
        and a.offer_type='" . $offer_type . "'
        and (a.project_id='" . $project_id . "' or '" . $project_id . "' is null)
        and (a.faculty_id='" . $faculty_id . "' or '" . $faculty_id . "' is null)
        --and (a.department_id=p1725_search_Department_id or p1725_search_Department_id is null)
        --and  a.semester_id in (select max(semester_id),max(program_id) from program_semesters where program_id=a.program_id)
        group by a.offer_type,a.project_id,a.faculty_id,a.program_id
        --group by a.offer_type,a.project_id,a.faculty_id,a.department_id
        --order by a.project_id,a.faculty_id,total_students desc,a.department_id
        order by a.project_id,a.faculty_id,total_students desc,a.program_id");

        $last_sem_std = '';
        foreach ($last_sem as $val_last) {
            $last_sem_std .= '<tr style="background: black">';
            $last_sem_std .= ' <td style="color: #ffffff;font-weight: 700;">Total Student</td>';
            $last_sem_std .= '</tr>';
            $last_sem_std .= '<tr>';
            $last_sem_std .= '<td style="font-weight: 700;color: #1A53F0">' . $val_last->faculty . '.(' . $val_last->program . ')' . '</td>';
            $last_sem_std .= '</tr>';
            $last_sem_std .= '<tr>';
            $last_sem_std .= '<td class="text-center" style="font-weight: 700;">' . $val_last->total_students . '</td>';
            $last_sem_std .= '</tr>';
        }
        return response()->json([
            'data' => $data,
            'last_sem_std' => $last_sem_std

        ]);
    }

    public function unRegStd()
    {
        $emp_id = Auth::user()->emp_id;

        $offer_type = DB::select('select year a,year b from offer_types order by to_number(substr(year,-4)) desc,sno');

        $projects_list = DB::select("select project,project_id from projects
                                    where project_id in (select project_id from table(populate_projects('$emp_id')))
                                    order by project_id");

        $faculty = DB::select("select faculty,faculty_id from faculties
                                where faculty_id in (select faculty_id from table(populate_faculties('$emp_id')))
                                order by faculty_id");

        return view("scheduling.registration_statistics.unreg_student_list")->with([
            'offer_type' => $offer_type,
            'projects_list' => $projects_list,
            'faculty' => $faculty
        ]);
    }

    public function unRegStdListDeptPost(Request $request)
    {
        $input = $request->all();
        //dd($input['faculty_id']);

        $dept = DB::select("select department_name,department_id from departments where faculty_id='" . $input['faculty_id'] . "'
                             order by 1");

        $depart = '<option value="">Choose Department</option>';
        foreach ($dept as $d) {
            $depart .= '<option value="' . $d->department_id . '">' . $d->department_name . '</option>';
        }
        return $depart;
    }

    public function offerProgramPost(Request $request)
    {
        $input = $request->all();

        $project_ID = $input['project_id'];
        $offer_type_ID = $input['offer_type_id'];

        $offered_prg = DB::select("select
                         (select program_name from programs where program_id=a.program_id) as program,
                        offer_id from course_offering a where project_id='" . $project_ID . "'
                        and offer_type='" . $offer_type_ID . "'
                        --and  program_id in (select program_id from programs where department_id=:p1730_search_department_id)
                        order by 1");

        $offer_program = '<option value="">Choose Offered Programs</option>';
        foreach ($offered_prg as $d) {
            $offer_program .= '<option value="' . $d->offer_id . '">' . $d->program . '</option>';
        }
        return $offer_program;
    }

    public function unRegStdPost(Request $request)
    {
        $input = $request->all();

        $offer_type_ID = $input['offer_type_id'];
        $project_ID = $input['project_id'];
        $prg_id = $input['offer_prog_id'];

        $unreg_student_list = DB::select("select  student_id,
            student_name,
            case
            when (select count(*) from freeze_semester_students where student_id=a.student_id and offer_type='" . $offer_type_ID . "')>=1 then
            'Freeze'
            else
            null
            end Freeze_Status,
            gr_no,
            house_phone_no,
            (select class_code from main_class_codes where class_code_id=a.class_code_id) Class_Code,
            (select semester_name from semesters where semester_id=(select semester_id from main_class_codes where class_code_id=a.class_code_id)) Sem,
            student_Cell_no
            from students_enrollment a
            where status='Active'
            and class_code_id in (select class_code_id from main_class_codes
            where class_status='Running'
            and project_id='" . $project_ID . "'
            and program_id in (select program_id from course_offering where offer_id='" . $prg_id . "')
            )
            and student_id not in (select distinct student_id from student_course_registeration
            where offer_no in (select offer_no from course_offering_detail where offer_id='" . $prg_id . "')
            )
            order by sem,class_code,student_name");

        $unreg_summary = DB::select("select
            (select class_code from main_class_codes where class_code_id=a.class_code_id) Class_Code,
            (select semester_name from semesters where semester_id=(select semester_id from main_class_codes where class_code_id=a.class_code_id)) Sem,
            (select count(*) from students_enrollment_report where status='Active' and class_code_id=a.class_code_id) as Active_in_Bath,
            (select count(*) from students_enrollment_report where status='Active' and class_code_id=a.class_code_id) - count(*)  as Registered,
            count(*) as UnRegistered
            from students_enrollment a
            where status='Active'
            and class_code_id in (select class_code_id from main_class_codes
            where class_status='Running'
            and project_id='" . $project_ID . "'
            and program_id in (select program_id from course_offering where offer_id='" . $prg_id . "')
            )
            and student_id not in (select distinct student_id from student_course_registeration
            where offer_no in (select offer_no from course_offering_detail where offer_id='" . $prg_id . "')
            )
            group by class_code_id
            order by sem,class_code");

        // dd($unreg_student_list);

        $unreg_std_list = '';
        $lastSemesterAndClassCode = null;
        foreach ($unreg_student_list as $val_unreg) {
            $semesterAndClassCode = $val_unreg->sem;
            if ($semesterAndClassCode !== $lastSemesterAndClassCode) {
                $unreg_std_list .= '<tr>
                                <td colspan="6" style="font-weight:700"><span class="semesterBadge">' . $semesterAndClassCode . '</span></td>
                            </tr>';
                foreach ($unreg_student_list as $val_unreg) {
                    if ($val_unreg->sem == $semesterAndClassCode) {
                        $unreg_std_list .= '<tr>';
                        $unreg_std_list .= '<td>' . $val_unreg->class_code . '</td>';
                        $unreg_std_list .= '<td><span class="badge badge-success">' . $val_unreg->student_id . '</span></td>';
                        $unreg_std_list .= '<td>' . $val_unreg->student_name . '</td>';
                        $unreg_std_list .= '<td><span class="badge badge-danger">' . $val_unreg->freeze_status . '</span></td>';
                        $unreg_std_list .= '<td><a href="tel:{{ $val_unreg->student_cell_no }}">' . $val_unreg->student_cell_no . '</a></td>';
                        $unreg_std_list .= '<td><a href="tel:{{ $val_unreg->house_phone_no }}">' . $val_unreg->house_phone_no . '</a></td>';
                        $unreg_std_list .= '</tr>';
                    }
                }
            }
            $lastSemesterAndClassCode = $semesterAndClassCode;
        }

        $act_in_bath_sum = 0;
        $active_bat_tot = 0;
        $reg_sum = 0;
        $reg_tot = 0;
        $unreg_tot = 0;
        $unreg_sum = 0;
        $unreg_summary_list = '';

        foreach ($unreg_summary as $val_unreg_sum) {
            $unreg_summary_list .= '<tr>';
            $unreg_summary_list .= '<td><span class="semesterBadge">' . $val_unreg_sum->sem . '</span></td>';
            $unreg_summary_list .= '<td>' . $val_unreg_sum->class_code . '</td>';

            $active_bat_tot = $act_in_bath_sum += $val_unreg_sum->active_in_bath;
            $unreg_summary_list .= '<td>' . $val_unreg_sum->active_in_bath . '</td>';

            $reg_tot = $reg_sum += $val_unreg_sum->registered;
            $unreg_summary_list .= '<td>' . $val_unreg_sum->registered . '</td>';

            $unreg_tot = $unreg_sum += $val_unreg_sum->unregistered;
            $unreg_summary_list .= '<td>' . $val_unreg_sum->unregistered . '</td>';

            $unreg_summary_list .= '</tr>';
        }

        $unreg_summary_list .= '<tr class="bg-success text-white">';
        $unreg_summary_list .= '<td style="font-weight: 700;">Total</td>';
        $unreg_summary_list .= '<td></td>';
        $unreg_summary_list .= '<td style="font-weight: 700;">' . $active_bat_tot . '</td>';
        $unreg_summary_list .= '<td style="font-weight: 700;">' . $reg_tot . '</td>';
        $unreg_summary_list .= '<td style="font-weight: 700;">' . $unreg_tot . '</td>';
        $unreg_summary_list .= '</tr>';

        return response()->json([
            'unreg_std_list' => $unreg_std_list,
            'unreg_summary_list' => $unreg_summary_list,

        ]);
    }
}
