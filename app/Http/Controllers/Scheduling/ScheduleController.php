<?php

namespace App\Http\Controllers\Scheduling;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\StdCourseReg;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use PDF;
use Spatie\Permission\Models\Role;
use Session;
use DateTime;

class ScheduleController extends Controller
{

public function semesterTimeTable(){
    $offer_type = DB::select("select year a,year b
from offer_types
order by to_number(substr(year,-4)) desc,sno");
     $project = DB::select("select project,project_id
from projects
where project_id in (select project_id from table(populate_projects(:app_user)))
order by project_id");
     $faculty = DB::select("select faculty,faculty_id
from faculties
where faculty_id in (select faculty_id from table(populate_faculties(:app_user)))
order by faculty");

$department = DB::select("select department_name,department_id
from departments
where faculty_id=:p1860_SEARCH_faculty_id
order by 1");

$program = DB::select("select program_short_name,program_id
from programs
where department_id=:p1860_SEARCH_department_id
order by 1");

$semester = DB::select("select semester_name,semester_id
from semesters
where semester_id in (select semester_id from program_Semesters where program_id=:p1860_search_program_id)
order by 1
");

     return view('scheduling.print_teacher_timetable.print_teacher_timetable', [
       'offer_type' => $offer_type,
        'project' => $project, 'faculty' => $faculty, 'department' => $department,'program' => $program,'semester'=>$semester
    ]);
}

    public function creditHoursLimit()
    {
        $crl = DB::table('COURSE_REG_LIMITS')->select('*')->get();

        return view("scheduling.registration_limit.credit_hour_limit")->with(['crl' => $crl]);
    }

    public function saveCreditHoursLimit(Request $request)
    {
        $Undergraduate = $request->input('program')[0];
        $Graduate = $request->input('program')[1];
        $Post_Graduate = $request->input('program')[2];

        DB::statement("update COURSE_REG_LIMITS set CRHRS_LIMIT = '$Undergraduate' where PROGRAM_TYPE = 'Undergraduate' ");
        DB::statement("update COURSE_REG_LIMITS set CRHRS_LIMIT = '$Graduate' where PROGRAM_TYPE = 'Graduate' ");
        DB::statement("update COURSE_REG_LIMITS set CRHRS_LIMIT = '$Post_Graduate' where PROGRAM_TYPE = 'Post-Graduate' ");

        return redirect('/credit/hours/limit')->with(['status' => 'Credit hours updated successfully']);
    }

    public function courseCreditHoursLimit()
    {
        //        $crl = DB::table('COURSE_REG_CREDIT_HR')->select('*')->get();
        return view("scheduling.registration_limit.course_credit_hour_limit");
    }

    public function saveCourseCreditHoursLimit(Request $request)
    {
        $values = array(
            'program_type' => $request->program_type,
            'program_id' => $request->program_id,
            'semester_id' => $request->semester_id,
            'credit_hr' => $request->credit_hr,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        );

        $inserted = DB::table('COURSE_REG_CREDIT_HR')->insertGetId($values);
        $html = '';
        $item = DB::table('COURSE_REG_CREDIT_HR')
            ->leftJoin('programs', 'programs.program_id', '=', 'COURSE_REG_CREDIT_HR.program_id')
            ->leftJoin('semesters', 'semesters.semester_id', '=', 'COURSE_REG_CREDIT_HR.semester_id')
            ->where('id', '=', $inserted)
            ->select('COURSE_REG_CREDIT_HR.*', 'programs.program_id as pr_id', 'programs.program_short_name', 'semesters.semester_id as sem_id', 'semesters.semester_name')
            ->first();

        $html .= '<tr>';

        $html .= '<td>';
        $html .= '<button style="background-color: unset; color: red;border: 1px solid red;border-radius: 30px;padding: 3px 10px" onclick="deleteCrHr(' . $item->id . ')">x</button>';
        $html .= '</td>';

        $html .= '<td>';
        $html .= $item->program_type;
        $html .= '</td>';

        $html .= '<td>';
        $html .= $item->program_short_name;
        $html .= '</td>';

        $html .= '<td>';
        $html .= $item->semester_name;
        $html .= '</td>';

        $html .= '<td>';
        $html .= '<input class="form-control" value="' . $item->credit_hr . '" onchange = "updateCr(' . $item->id . ', this.value)" />';
        $html .= '</td>';

        $html .= '</tr>';

        return ($html);
    }

    public function updateCourseCreditHoursLimit(Request $request)
    {
        $values = array(
            'credit_hr' => $request->credit_hr
        );

        $data = DB::table('COURSE_REG_CREDIT_HR')->where('id', '=', $request->id)->update($values);

        return $data;
    }

    public function deleteCourseCreditHoursLimit(Request $request)
    {
        $data = DB::table('COURSE_REG_CREDIT_HR')->where('id', $request['id'])->delete();

        return $data;
    }


    public function getPrograms(Request $request)
    {
        $programs = DB::table('programs')->where('program_type', '=', $request->program_type)->get();
        return response()->json($programs);
    }


    public function getProgramSemester(Request $request)
    {
        $program_id = $request->program_id; // Store the program_id for better readability

        $existingSemesters = DB::table('COURSE_REG_CREDIT_HR')
            ->where('program_id', '=', $program_id)
            ->pluck('semester_id');

        $program_semester = DB::table('program_semesters')
            ->leftJoin('semesters', 'semesters.semester_id', '=', 'program_semesters.semester_id')
            ->whereNotIn('semesters.semester_id', $existingSemesters)
            ->where('program_semesters.program_id', '=', $program_id)
            ->get();

        return response()->json($program_semester);
    }


    public function getAllSemesters(Request $request)
    {
        $program_id = $request->program_id; // Store the program_id for better readability
        $program_semester = DB::table('COURSE_REG_CREDIT_HR')
            ->leftJoin('programs', 'programs.program_id', '=', 'COURSE_REG_CREDIT_HR.program_id')
            ->leftJoin('semesters', 'semesters.semester_id', '=', 'COURSE_REG_CREDIT_HR.semester_id')
            ->where('COURSE_REG_CREDIT_HR.program_id', '=', $program_id)
            ->select('COURSE_REG_CREDIT_HR.*', 'programs.program_id as pr_id', 'programs.program_short_name', 'semesters.semester_id as sem_id', 'semesters.semester_name')
            ->orderBy('COURSE_REG_CREDIT_HR.semester_id', 'asc')
            ->get();
        $html = '';

        foreach ($program_semester as $key => $item) {
            $html .= '<tr>';

            $html .= '<td>';
            $html .= '<button style="background-color: unset; color: red;border: 1px solid red;border-radius: 30px;padding: 3px 10px" onclick="deleteCrHr(' . $item->id . ')">x</button>';
            $html .= '</td>';

            $html .= '<td>';
            $html .= $item->program_type;
            $html .= '</td>';

            $html .= '<td>';
            $html .= $item->program_short_name;
            $html .= '</td>';

            $html .= '<td>';
            $html .= $item->semester_name;
            $html .= '</td>';

            $html .= '<td>';
            $html .= '<input class="form-control" value="' . $item->credit_hr . '" onchange = "updateCr(' . $item->id . ',this.value)" />';
            $html .= '</td>';
            $html .= '</tr>';
        }

        return $html;
    }


    public function balanceLimit()
    {
        $crl = DB::table('COURSE_REG_LIMITS')->select('*')->get();

        return view("scheduling.registration_limit.balance_limit")->with(['crl' => $crl]);
    }


    public function saveBalanceLimit(Request $request)
    {
        $Undergraduate = $request->input('program')[0];
        $Graduate = $request->input('program')[1];
        $Post_Graduate = $request->input('program')[2];

        DB::statement("update COURSE_REG_LIMITS set BALANCE_LIMIT = '$Undergraduate' where PROGRAM_TYPE = 'Undergraduate' ");
        DB::statement("update COURSE_REG_LIMITS set BALANCE_LIMIT = '$Graduate' where PROGRAM_TYPE = 'Graduate' ");
        DB::statement("update COURSE_REG_LIMITS set BALANCE_LIMIT = '$Post_Graduate' where PROGRAM_TYPE = 'Post-Graduate' ");

        return redirect('/balance/limit')->with(['status' => 'Balance limit updated successfully']);
    }

    public function cgpaLimit()
    {
        $crl = DB::table('CGPA_REG_LIMITS')->select('*')->get();
        $project = DB::table('projects')->select('*')->where('project_status', 'Active')->get();
        $faculty = DB::table('faculties')->select('*')->get();

        return view("scheduling.registration_limit.cgpa_limit")->with(['crl' => $crl, 'project' => $project, 'faculty' => $faculty]);
    }

    public function saveCgpaLimit(Request $request)
    {
        $project_id = $request->input('project_id');
        $faculty_id = $request->input('faculty_id');
        $cgpa = $request->input('cgpa');

        DB::statement("update CGPA_REG_LIMITS set CGPA_LESS_THAN = '$cgpa[0]' where PROJECT_ID = '1' and FACULTY_ID = '1' ");
        DB::statement("update CGPA_REG_LIMITS set CGPA_LESS_THAN = '$cgpa[1]' where PROJECT_ID = '3' and FACULTY_ID = '2' ");
        DB::statement("update CGPA_REG_LIMITS set CGPA_LESS_THAN = '$cgpa[2]' where PROJECT_ID = '4' and FACULTY_ID = '1' ");
        DB::statement("update CGPA_REG_LIMITS set CGPA_LESS_THAN = '$cgpa[3]' where PROJECT_ID = '4' and FACULTY_ID = '2' ");
        DB::statement("update CGPA_REG_LIMITS set CGPA_LESS_THAN = '$cgpa[4]' where PROJECT_ID = '1' and FACULTY_ID = '2' ");

        return redirect('/cgpa/limit')->with(['status' => 'CGPA limit updated successfully']);
    }


    public function upcomingCourses()
    {
        $projects = DB::table('projects')->select('*')->where('enable_flag', 'Y')->get();
        $faculties = DB::table('faculties')->select('*')->where('enable_flag', 'Y')->get();

        return view("scheduling.offering_courses.upcoming_courses")->with(['projects' => $projects, 'faculties' => $faculties]);
    }

    public function upcomingCoursesProgram(Request $request)
    {
        $id = $request->input('id');
        $programs = DB::table('programs')->select('*')->where('faculty_id', $id)->orderBy('program_name')->get();

        $pro = '<option value="">Choose a Program</option>';
        foreach ($programs as $p) {
            $pro .= '<option value="' . $p->program_id . '">' . $p->program_short_name . '</option>';
        }

        return $pro;
    }

    public function saveUpcomingCoursesProgram(Request $request)
    {
        $project = $request->input('project');
        $faculty = $request->input('faculty');
        $program = $request->input('program');
        $projects = DB::table('projects')->select('*')->where('enable_flag', 'Y')->get();
        $faculties = DB::table('faculties')->select('*')->where('enable_flag', 'Y')->get();

        $current = DB::select("select
        semester_id,
        (select semester_name from semesters where semester_id=a.semester_id) as Semester
        from class_code_Semester_courses a
        where (class_code_id,semester_id) in (select class_code_id,Semester_id from main_class_codes where program_id='$program'
        and project_id='$project'  and class_status='Running')
        group by semester_id order by to_number(semester_id)");

        $resultCurrent = '';

        foreach ($current as $row) {
            $resultCurrent .= '<thead>
                                <tr>
                                    <th>Class Code</th>
                                    <th>Course</th>
                                    <th>Cr Hrs</th>
                                    <th>Current Students</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr>
                            <td colspan="4" style="font-weight: bold">' . $row->semester . '</td>
                        </tr>';

            $sql = DB::select("select class_code_id,
            (select class_code from main_class_codes where class_code_id=a.class_code_id) as Class_Code,
            semester_id,
            (select semester_name from semesters where semester_id=a.semester_id) as Semester,
            course_id,
            (select course_title from courses where course_id=a.course_id) as Course,
            (select credit_hrs from courses where course_id=a.course_id) as Cr_hrs,
            (select count(*) from students_enrollment_report where class_code_id=a.class_code_id and status='Active') Current_Students,
            --(select count(*) from students_fail_exams where course_id=a.course_id) as All_Fail,
            Null as All_Fail
            from class_code_Semester_courses a
            where (class_code_id,semester_id) in (select class_code_id,Semester_id from main_class_codes where program_id='$program'
            and project_id='$project'  and class_status='Running')
            and semester_id = '$row->semester_id'
            order by to_number(semester_id)");

            foreach ($sql as $r) {
                $resultCurrent .= '<tr>
                            <td>' . $r->class_code . '</td>
                            <td>' . $r->course . '</td>
                            <td>' . $r->cr_hrs . '</td>
                            <td>' . $r->current_students . '</td>
                        </tr>';
            }

            $resultCurrent .= '</tbody>';
        }

        $upcoming = DB::select("select
        semester_id,
        (select semester_name from semesters where semester_id=a.semester_id) as Semester

        from class_code_Semester_courses a
        where (class_code_id,semester_id) in (select class_code_id,Semester_id+1 from main_class_codes where program_id='$program'
        and project_id='$project'  and class_status='Running')
        group by semester_id
        order by to_number(semester_id)");

        $resultUpcoming = '';

        foreach ($upcoming as $upc) {
            $resultUpcoming .= '<thead>
                                <tr>
                                    <th>Class Code</th>
                                    <th>Course</th>
                                    <th>Cr Hrs</th>
                                    <th>Current Students</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr>
                                    <td colspan="4" style="font-weight: bold">' . $upc->semester . '</td>
                                </tr>';

            $sqlUpcoming = DB::select("select class_code_id,
            (select class_code from main_class_codes where class_code_id=a.class_code_id) as Class_Code,
            semester_id,
            (select semester_name from semesters where semester_id=a.semester_id) as Semester,
            course_id,
            (select course_title from courses where course_id=a.course_id) as Course,
            (select credit_hrs from courses where course_id=a.course_id) as Cr_hrs,
            (select count(*) from students_enrollment_report where class_code_id=a.class_code_id and status='Active') Current_Students,
            --(select count(*) from students_fail_exams where course_id=a.course_id) as All_Fail
            null as All_Fail
            from class_code_Semester_courses a
            where (class_code_id,semester_id) in (select class_code_id,Semester_id+1 from main_class_codes where program_id='$program'
            and project_id='$project'  and class_status='Running')
            and semester_id = '$upc->semester_id'
            order by to_number(semester_id)");

            foreach ($sqlUpcoming as $su) {
                $resultUpcoming .= '<tr>
                                        <td>' . $su->class_code . '</td>
                                        <td>' . $su->course . '</td>
                                        <td>' . $su->cr_hrs . '</td>
                                        <td>' . $su->current_students . '</td>
                                    </tr>';
            }

            $resultUpcoming .= '</tbody>';
        }

        $array = array(
            'resultCurrent' =>  $resultCurrent,
            'resultUpcoming' =>  $resultUpcoming
        );

        return $array;

        //return view("scheduling.offering_courses.upcoming_courses")->with(['projects'=>$projects, 'faculties'=>$faculties, 'result'=>$result]);
    }

    public function offeringCourses()
    {
        $offer_type = DB::select("select year a,year b from offer_types order by to_number(substr(year,-5)) desc,sno");

        $emp_id = Auth::user()->emp_id;
        $projects_list = DB::select("select project,project_id from projects where project_id in (select project_id from table(populate_projects('$emp_id')))
                                    order by project_id");

        $faculty = DB::select("select faculty,faculty_id from faculties where faculty_id in (select faculty_id from table(populate_faculties('$emp_id')))
                                order by faculty_id");
        $offered_list = [];
        $offer_id = "";
        $r_project_id = "";
        $r_offer_type = "";
        $r_faculty = "";
        $r_dept = "";

        return view("scheduling.offering_courses.offering_courses")->with([
            'projects' => $projects_list,
            'faculties' => $faculty,
            'offer_type' => $offer_type,
            'offered_list' => $offered_list,
            'offer_id' => $offer_id,
            'r_project_id' => $r_project_id,
            'r_offer_type' => $r_offer_type,
            'r_faculty' => $r_faculty,
            'r_dept' => $r_dept
        ]);
    }


    public function getOfferedCoursees(Request $request)
    {
        $r_project_id = $request->project;
        $r_offer_type = $request->offer_type;
        $r_faculty = $request->faculty;
        $r_dept = $request->dept;
        $offered_list = DB::table('course_offering as a')
            ->select([
                'a.offer_id',
                'a.offer_type',
                'a.project_id',
                DB::raw('(select project from projects where project_id = a.project_id) as project'),
                'a.program_id',
                DB::raw("(select nvl(program_short_name, program_name) from programs where program_id = a.program_id) as program"),
                DB::raw("'Offer ID = ' || a.offer_id || ' ( ' || (select program_name from programs where program_id = a.program_id) || ' )' as narration"),
                'a.reg_start_date',
                'a.reg_end_date',
                'a.add_and_drop_date',
                'a.activity_end_date',
                'a.evaluation_date',
                DB::raw("
                CASE
                    WHEN sysdate < a.activity_end_date THEN 'Active'
                    ELSE 'Closed'
                END as status
            "),
            ])
            ->where('a.offer_type', $r_offer_type)
            ->where('a.project_id', $r_project_id)
            ->whereIn('a.program_id', function ($query) use ($r_faculty) {
                $query->select('program_id')
                    ->from('programs')
                    ->where('faculty_id', $r_faculty);
            })
            // ->whereIn('a.program_id', function ($query) use ($r_dept) {
            //     $query->select('program_id')
            //         ->from('programs')
            //         ->where(function ($query) use ($r_dept) {
            //             if ($r_dept) {
            //                 $query->where('department_id', $r_dept);
            //             } else {
            //                 // $query->whereNull('department_id');
            //             }
            //         });
            // })
            ->orderByDesc('a.offer_id')
            ->get();

        $offer_type = DB::select("select year a,year b from offer_types order by to_number(substr(year,-5)) desc,sno");

        $emp_id = Auth::user()->emp_id;
        $projects_list = DB::select("select project,project_id from projects where project_id in (select project_id from table(populate_projects('$emp_id')))
                                    order by project_id");

        $faculty = DB::select("select faculty,faculty_id from faculties where faculty_id in (select faculty_id from table(populate_faculties('$emp_id')))
                                order by faculty_id");
        $offer_id = '';

        return view("scheduling.offering_courses.offering_courses")->with([
            'projects' => $projects_list,
            'faculties' => $faculty,
            'offer_type' => $offer_type,
            'offered_list' => $offered_list,
            'offer_id' => $offer_id,
            'r_project_id' => $r_project_id,
            'r_offer_type' => $r_offer_type,
            'r_faculty' => $r_faculty,
            'r_dept' => $r_dept
        ]);
    }


    public function offeringCoursesDept(Request $request)
    {
        $id = $request->input('id');
        $project = $request->input('project');
        $data = DB::select("
        select nvl(program_short_name,program_name) program_name, program_id from programs where program_status='Active'
          and (program_id in (
              select program_id from Programs_accessible_in_Project where project_id = ?
          ) and faculty_id = ?)
        order by upper(program_name)
    ", [$project, $id]);

        $program = '<option value="">Choose a Program</option>';
        foreach ($data as $prog) {
            $program .= '<option value="' . $prog->program_id . '">' . $prog->program_name . '</option>';
        }

        $programs = DB::select("
        select department_name, department_id
        from departments
        where faculty_id = ?
        order by 1
    ", [$id]);

        $pro = '<option value="">Choose A Department</option>';
        foreach ($programs as $p) {
            $pro .= '<option value="' . $p->department_id . '">' . $p->department_name . '</option>';
        }

        return response()->json([
            'programs' => $program,
            'departments' => $pro
        ]);
    }

    public function saveOfferingCourses(Request $request)
    {
        $offer_type = $request->input('offer_type');
        $project = $request->input('project');
        $faculty = $request->input('faculty');
        $dept = $request->input('dept');

        $query = DB::select("select ROWIDTOCHAR(rowid) id,offer_id,
        offer_type,
        project_id,
        (select project from projects where project_id=a.project_id) Project,
        program_id,
        (select nvl(program_short_name,program_name) from programs where program_id=a.program_id) program,
        'Offer ID = '||offer_id|| ' ( '||(select program_name from programs where program_id=a.program_id)||' )' as narration,
        reg_start_date,
        reg_end_Date,
        add_and_drop_Date,
        activity_end_date,
        evaluation_date,
        case
        when sysdate<activity_end_Date then
            'Active'
        else
            'Closed'
        end Status
        from course_offering a
        where offer_type='$offer_type'
        and project_id='$project'
        and program_id in (select program_id from programs where faculty_id='$faculty')
        and program_id in (select program_id from programs
                        where (department_id='$dept' or '$dept' is null)
                        )
        order by offer_id desc");

        $result = '';

        foreach ($query as $su) {
            $result .= '<tr>
                            <td><a href="/offered/program/statistics/' . $su->offer_id . '" class="btn btn-warning mr-2">' . $su->offer_id . '</a></td>
                            <td>' . $su->program . '</td>
                            <td>' . $su->offer_type . '</td>
                            <td>' . date('d-M-y', strtotime($su->reg_start_date)) . '</td>
                            <td>' . date('d-M-y', strtotime($su->add_and_drop_date)) . '</td>
                            <td>' . date('d-M-y', strtotime($su->reg_end_date)) . '</td>
                            <td>' . date('d-M-y', strtotime($su->evaluation_date)) . '</td>
                            <td>' . date('d-M-y', strtotime($su->activity_end_date)) . '</td>
                            <td><a href="{{url(' / edit / offer / program / ')}}' . $su->offer_id . '" class="btn btn-success mr-2">Edit</a></td>
                        </tr>';
        }

        return $result;
    }

    public function offerNewProgram(Request $request)
    {
        $offer_type = DB::select("select to_char('Spring-'||to_number(to_char(sysdate,'YYYY')-3)) type1,to_char('Spring-'||to_number(to_char(sysdate,'YYYY')-3)) type2 from dual
        union all
        select to_char('Fall-'||to_number(to_char(sysdate,'YYYY')-1)) type1,to_char('Fall-'||to_number(to_char(sysdate,'YYYY')-1)) type2 from dual
        union all
        select to_char('Summer-'||to_number(to_char(sysdate,'YYYY')-1)) type1,to_char('Summer-'||to_number(to_char(sysdate,'YYYY')-1)) type2 from dual
        union all
        select 'Spring-'||to_char(sysdate,'YYYY') type1,'Spring-'||to_char(sysdate,'YYYY') type2 from dual
        union all
        select 'Summer-'||to_char(sysdate,'YYYY'),'Summer-'||to_char(sysdate,'YYYY') from dual
        union all
        select 'Fall-'||to_char(sysdate,'YYYY'),'Fall-'||to_char(sysdate,'YYYY') from dual");

        $emp_id = Auth::user()->emp_id;
        $projects_list = DB::select("select project,project_id from projects where project_id in (select project_id from table(populate_projects('$emp_id')))
                                    order by project_id");

        $faculty = DB::select("select faculty,faculty_id from faculties where faculty_id in (select faculty_id from table(populate_faculties('$emp_id')))
                                order by faculty_id");

        $project_id = $request->project_id;
        $faculty_id = $request->faculty_id;
        $offer_typee = $request->offer_id;

        return view("scheduling.offering_courses.offering_new_courses")->with([
            'projects' => $projects_list,
            'faculties' => $faculty,
            'offer_type' => $offer_type,
            'project_id' => $project_id,
            'faculty_id' => $faculty_id,
            'offer_typee' => $offer_typee
        ]);
    }

    public function offerProgram(Request $request)
    {
        // $dept = $request->input('dept');
        $faculty = $request->input('faculty');
        $project = $request->input('project');
        $data = [];
        //     if ($dept != null) {
        //         $data = DB::select("select nvl(program_short_name,program_name) program_name,program_id
        // from programs
        // where program_status='Active'
        // and  (program_id in (select program_id from Programs_accessible_in_Project where project_id='$project')
        //        and faculty_id='$faculty'
        //      )
        // order by upper(program_name)");
        //     } else {
        $data = DB::select("select nvl(program_short_name,program_name) program_name,program_id from programs where program_status='Active'
                            and (program_id in (select program_id from Programs_accessible_in_Project where project_id='$project')
                            and faculty_id='$faculty'
                            )
                        order by upper(program_name)");
        // }

        return response()->json($data);
    }

    public function saveOfferProgram(Request $request)
    {
        $getLastId = DB::table('course_offering')
            ->select('offer_id')
            ->orderBy('offer_id', 'desc')
            ->first();
        $reg_start_date = date('Y-m-d', strtotime($request->rsd));
        $reg_end_date = date('Y-m-d', strtotime($request->red));
        $add_drop_date = date('Y-m-d', strtotime($request->addate));
        $evaluaution_date = date('Y-m-d', strtotime($request->ed));
        $activity_end_date = date('Y-m-d', strtotime($request->aed));
        $faculty_id = $request->faculty_id;
        $offer_typee = $request->offer_typee;
        $project_id = $request->project_id;
        $newId = $getLastId->offer_id + 1;
        $post['OFFER_ID'] = $newId;
        $post['OFFER_TYPE'] = $request->input('offer_type');
        $post['PROJECT_ID'] = $request->input('project');
        $post['PROGRAM_ID'] = $request->input('program');
        $post['REG_START_DATE'] = $reg_start_date;
        $post['REG_END_DATE'] = $reg_end_date;
        $post['ADD_AND_DROP_DATE'] = $add_drop_date;
        $post['EVALUATION_DATE'] = $evaluaution_date;
        $post['ACTIVITY_END_DATE'] = $activity_end_date;
        $post['SUMMER_REG_RESTRICTION'] = $request->input('srr');
        $post['SUMMER_CRHR_LIMIT'] = $request->input('chl');
        $post['SUMMER_PER_CRHR_FEE'] = $request->input('pchf');
        $post['SUMMER_PER_PAPER_FEE'] = $request->input('pcf');
        $post['SUMMER_PER_PAPER_LAB'] = $request->input('pclf');
        $post['ENTRY_USER'] = $request->userinfo->emp_id;

        DB::table('course_offering')->insert($post);

        // return redirect('/offer/new/program')->with('status', 'Program created successfully');
        return redirect('/get/offered/courses?offer_type=' . $offer_typee . '&project=' . $project_id . '&faculty=' . $faculty_id . '&dept=')->with('status', 'Program Added successfully');
    }

    public function editOfferProgram(Request $request, $id)
    {
        $id = $request->id;
        $ids = intval($id);
        //        $c_id=DB::select("select 8");
        $c_id = DB::table('course_offering')
            ->join('projects', 'projects.project_id', '=', 'course_offering.project_id')
            ->join('programs', 'programs.program_id', '=', 'course_offering.program_id')
            ->join('employees', 'employees.emp_id', '=', 'course_offering.entry_user')
            ->select('course_offering.*', 'projects.project', 'programs.program_short_name', 'employees.emp_name')
            ->where('course_offering.offer_id', $ids)
            ->first();

        $d_id = DB::select("select department_id from programs where
        program_id= '" . $c_id->program_id . "' ");

        //        $getCourse=[];
        $dep_id = $d_id[0]->department_id;
        if ($d_id[0]->department_id != null) {
            $getCourse = DB::table('course_offering')
                ->join('projects', 'projects.project_id', '=', 'course_offering.project_id')
                ->join('programs', 'programs.program_id', '=', 'course_offering.program_id')
                ->join('departments', 'departments.department_id', '=', 'programs.department_id')
                ->join('faculties', 'faculties.faculty_id', '=', 'programs.faculty_id')
                ->join('employees', 'employees.emp_id', '=', 'course_offering.entry_user')
                ->select('course_offering.*', 'projects.project', 'programs.program_short_name', 'departments.department_name', 'faculties.faculty', 'employees.emp_name')
                ->where('course_offering.offer_id', $ids)
                ->first();
        } else {
            $getCourse = DB::table('course_offering')
                ->join('projects', 'projects.project_id', '=', 'course_offering.project_id')
                ->join('programs', 'programs.program_id', '=', 'course_offering.program_id')
                //                ->join('departments', 'departments.department_id', '=', 'programs.department_id')
                ->join('faculties', 'faculties.faculty_id', '=', 'programs.faculty_id')
                ->join('employees', 'employees.emp_id', '=', 'course_offering.entry_user')
                ->select('course_offering.*', 'projects.project', 'programs.program_short_name', 'faculties.faculty', 'employees.emp_name')
                ->where('course_offering.offer_id', $ids)
                ->first();
        }
        //    }

        $offer_id = $ids;
        $project_id = $request->project_id;
        $program_id = $request->program_id;
        $faculty_id = $request->faculty_id;
        $offer_typee = $request->offer_id;

        return view("scheduling.offering_courses.edit_offering_courses")->with([
            'getCourse' => $getCourse,
            'offer_id' => $offer_id,
            'dep_id' => $dep_id,
            'project_id' => $project_id,
            'program_id' => $program_id,
            'faculty_id' => $faculty_id,
            'offer_typee' => $offer_typee
        ]);
    }


    public function deleteOfferProgram($offer_id)
    {
        $getRecord = DB::table('course_offering')
            ->where('offer_id', $offer_id)
            ->delete();

        return redirect('/get/offered/courses')->with('errors', 'Deleted Successfullty');
    }

    public function updateOfferProgram(Request $request)
    {
        $rowId = $request->offer_id;

        $getRecord = DB::table('course_offering')
            ->select('*')
            ->where('offer_id', $rowId)
            ->first();

        $project_id = $request->project_id;
        // $program_id=$request->program_id;
        $faculty_id = $request->faculty_id;
        $offer_typee = $request->offer_typee;
        $reg_start_date = date('Y-m-d', strtotime($request->rsd));
        $reg_end_date = date('Y-m-d', strtotime($request->red));
        $add_drop_date = date('Y-m-d', strtotime($request->addate));
        $evaluaution_date = date('Y-m-d', strtotime($request->ed));
        $activity_end_date = date('Y-m-d', strtotime($request->aed));

        if (!empty($getRecord)) {
            $post['REG_START_DATE'] = $reg_start_date;
            $post['REG_END_DATE'] = $reg_end_date;
            $post['ADD_AND_DROP_DATE'] = $add_drop_date;
            $post['EVALUATION_DATE'] = $evaluaution_date;
            $post['ACTIVITY_END_DATE'] = $activity_end_date;
            $post['SUMMER_PER_CRHR_FEE'] = $request->input('pchf');
            $post['SUMMER_PER_PAPER_FEE'] = $request->input('pcf');
            $post['SUMMER_PER_PAPER_LAB'] = $request->input('pclf');

            DB::table('course_offering')->where('offer_id', $rowId)->update($post);

            // return redirect('/offering/courses')->with('status', 'Program updated successfully');
            return redirect('/get/offered/courses?offer_type=' . $offer_typee . '&project=' . $project_id . '&faculty=' . $faculty_id . '&dept=')->with('status', 'Program updated successfully');
        }

        return redirect('/edit/offer/program/' . $rowId)->with('errors', 'No record found');
    }

    public function offeredProgramStatistics(Request $request)
    {
        $offerId = $request->offer_id;

        $getHeader = DB::select("SELECT
                            co.offer_id,
                            co.offer_type,
                            co.project_id,
                            co.program_id,
                            (SELECT project FROM projects WHERE project_id = co.project_id) AS Project,
                            (
                                SELECT program_name || ' - ' || NVL(program_short_name, program_name)
                                FROM programs
                                WHERE program_id = co.program_id
                            ) AS program,
                            (
                                SELECT faculty_id
                                FROM programs
                                WHERE program_id = co.program_id
                            ) AS faculty_id
                        FROM
                            course_offering co
                        WHERE
                            co.offer_id = '$offerId'
                    ");

        $getOfferedCourses = DB::select("select
        ROWIDTOCHAR(ROWID) as id,
        OFFER_NO,
        OFFER_ID,
        COURSE_ID,
        SECTION,
        CLASS_STATUS,
        FOR_SUPPLY,
        FOR_PROGRAM_ONLY,
        (SELECT COURSE_TITLE FROM COURSES WHERE COURSE_ID=A.COURSE_ID) COURSE,
        (SELECT COURSE_code FROM COURSES WHERE COURSE_ID=A.COURSE_ID) COURSE_code,
        (select credit_hrs from courses where course_id=a.course_id) as Credit_Hrs,
        semester_id,
        (SELECT SEMESTER_NAME FROM SEMESTERS WHERE SEMESTER_ID=A.SEMESTER_ID) Semester,
        emp_id,
        (select emp_name from employees where emp_id=a.emp_id) Teacher,
        (select designation from employee_current_designation where emp_id=a.emp_id) Designation,
        EMP_ID2,
        MAX_CAPACITY,
        (select count(*) from student_course_reg_report where offer_no=a.offer_no)||'/'||
        (select count(*) from students_enrollment_report where status='Active' and class_code_id=a.class_code_id) as Reg_Stds
        from COURSE_OFFERING_DETAIL A
        where offer_id='$offerId'
        order by A.semester_id,A.section,course,A.course_id");

        $getOfferedCoursesDetails = DB::select("select
        a.offer_id,
        a.offer_no,
        a.emp_id,
        a.course_id,
        a.max_capacity,
        a.class_status,
        a.class_Code_id,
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
        (select count(*) from student_course_reg_report where offer_no=a.offer_no) as Reg
        from   course_offering_detail a,course_offering_timetable b
        where a.offer_no=b.offer_no(+)
        and offer_id='$offerId'
        group by a.offer_id,a.offer_no,a.emp_id,a.emp_id2,a.course_id,a.max_capacity,a.semester_id,a.section,a.class_code_id,a.class_Status
        order by a.semester_id,a.class_Code_id,a.section,course,a.course_id");

        $getSemesterWiseStrength = DB::select("select class_code_id,
        class_code,
        (select semester_id from main_class_codes where class_code_id=a.class_code_id) Semester_ID,
        (select semester_name from semesters where semester_id=(select semester_id from main_class_codes where class_code_id=a.class_code_id)) Semester,
        count(decode(status,'Active',1,null)) Active,
        count(decode(status,'Active',null,1)) NonActive,
        count(*) total
        from students_enrollment_report a
        where project_id=(select project_id from course_offering where offer_id='$offerId')
        and program_id=(select program_id from course_offering where offer_id='$offerId')
        and class_code_id in (Select class_code_id from main_class_codes where class_status='Running')
        group by class_code_id,class_code
        order by semester_id");

        $sectionDropDown = array(
            'A' => 'A',
            'B' => 'B',
            'C' => 'C',
            'D' => 'D',
            'E' => 'E',
            'F' => 'F',
            'G' => 'G',
            'H' => 'H',
            'I' => 'I',
            'J' => 'J',
            'A1' => 'A1',
            'A2' => 'A2',
            'B1' => 'B1',
            'B2' => 'B2',
            'C1' => 'C1',
            'C2' => 'C2',
            'D1' => 'D1',
            'D2' => 'D2'
        );
        $duplicate_batch = DB::select("select distinct
        (select class_code from main_class_codes where class_code_id=a.class_code_id) as Class_code,class_code_id
        from course_offering_detail a where offer_id='" . $offerId . "'
        order by class_code");

        $duplicate_semester = DB::select("select semester_name,semester_id from semesters where semester_id<>-1
        and semester_id in (select semester_id from program_SEMESTERS where program_id='" . $request->program_id . "')
        order by sno");

        $batch_id = DB::select("select class_code,class_code_id
        from main_class_codes
        where project_id='" . $request->project_id . "'
        and program_id='" . $request->program_id . "'
        and class_status='Running' order by class_code");

        //        dd($emp_id[0]->emp_id);
        $prg_proj_id = DB::select(" select project_id,program_id,offer_type from course_offering where offer_id='" . $offerId . "'");
        $teachers = DB::select("select emp_name||'-'||emp_id as Name,emp_id from employees a
where emp_status='Active'
and category in ('Teaching','Teaching Other')
and(  (project_id='" . $prg_proj_id[0]->project_id . "'
        and  faculty_id in (select faculty_id from programs where program_id='" . $prg_proj_id[0]->program_id . "')
       )
   or
       ( project_id='" . $prg_proj_id[0]->project_id . "'
        and emp_id in (select emp_id from emp_in_multiple_faculty
        where faculty_id in (select faculty_id from programs where program_id='" . $prg_proj_id[0]->program_id . "'))
       )

      or
       ( emp_id in (select emp_id from emp_in_multiple_project)
         and ( faculty_id in (select faculty_id from programs where program_id='" . $prg_proj_id[0]->program_id . "')
               or emp_id in (select emp_id from emp_in_multiple_faculty
               where faculty_id in (select faculty_id from programs where program_id='" . $prg_proj_id[0]->program_id . "'))
             )
       )

   )");

        $all_emp_data = DB::select("select * from employees where emp_status='Active' order by emp_name ASC");

        return view("scheduling.offering_courses.offered_program_statistics")
            ->with([
                'getOfferedCourses' => $getOfferedCourses,
                'getHeader' => $getHeader[0],
                'section' => $sectionDropDown,
                'getOfferedCoursesDetails' => $getOfferedCoursesDetails,
                'getSemesterWiseStrength' => $getSemesterWiseStrength,
                'duplicate_batch' => $duplicate_batch,
                'batch_id' => $batch_id,
                'duplicate_semester' => $duplicate_semester,
                'offerId' => $offerId,
                'teachers' => $teachers,
                'all_emp_data' => $all_emp_data
            ]);
    }


    function batch_course_add($projectId, $programId, $offerId)
    {
        // Initialize variables
        $offerNo = DB::table('course_offering_detail')
            ->max('offer_no') ?? 0;

        // Get the main class codes
        $mainClassCodes = DB::table('main_class_codes')
            ->select('class_code_id', 'semester_id')
            ->where('project_id', $projectId)
            ->where('program_id', $programId)
            ->where('class_status', 'Running')
            ->where('semester_id', '>=', 1)
            ->orderBy('semester_id')
            ->get();

        foreach ($mainClassCodes as $classCode) {
            // Fetch courses for each class code and semester
            $courses = DB::table('class_code_semester_courses')
                ->select('course_id')
                ->where('class_code_id', $classCode->class_code_id)
                ->where('semester_id', $classCode->semester_id)
                ->get();

            foreach ($courses as $course) {
                // Check if the course already exists for the given semester
                $found = DB::table('course_offering_detail')
                    ->where('offer_id', $offerId)
                    ->where('semester_id', $classCode->semester_id)
                    ->where('course_id', $course->course_id)
                    ->count();

                if ($found == 0) {
                    // Increment offer number and insert a new record
                    $offerNo++;
                    DB::table('course_offering_detail')->insert([
                        'offer_id' => $offerId,
                        'offer_no' => $offerNo,
                        'course_id' => $course->course_id,
                        'semester_id' => $classCode->semester_id,
                        'class_code_id' => $classCode->class_code_id,
                        'MAX_CAPACITY' => 100,
                        'class_Status' => 'Running',
                    ]);
                }
            }
        }

        return back()->with('success', 'Refreshed Batch-Wise Successfully');
    }


    public function auto_register_courses(Request $request)
    {
        $searchSemesterId = $request->input('semester_id');
        $offerId = $request->input('offer_id');
        $get_user = session()->get('userinfo');
        $appUser = $get_user->emp_id;

        //     $dataToInsert = DB::table('course_offering')
        // ->join('course_offering_detail', 'course_offering.offer_id', '=', 'course_offering_detail.offer_id')
        // ->join('students_enrollment_report', function ($join) {
        //     $join->on('course_offering_detail.class_code_id', '=', 'students_enrollment_report.class_code_id')
        //         ->on('course_offering_detail.section', '=', 'students_enrollment_report.section');
        // })
        // ->leftJoin('student_course_registeration', function ($join) {
        //     $join->on('students_enrollment_report.student_id', '=', 'student_course_registeration.student_id')
        //         ->where('student_course_registeration.offer_no', '=', DB::raw('course_offering_detail.offer_no'));
        // })
        // ->join('courses', 'course_offering_detail.course_id', '=', 'courses.course_id')
        // ->select([
        //     'students_enrollment_report.student_id',
        //     'course_offering_detail.offer_no',
        //     'course_offering.offer_id',
        //     'course_offering_detail.class_code_id',
        //     'course_offering_detail.semester_id',
        //     'course_offering_detail.course_id',
        //     DB::raw('CASE WHEN per_crhr_fee > 0 THEN per_crhr_fee * courses.credit_hrs ELSE per_paper_fee END as amount')
        // ])
        // ->where('course_offering.offer_id', '=', $offerId)
        // ->where('students_enrollment_report.status', '=', 'Active')
        // ->whereIn('students_enrollment_report.class_code_id', function ($subquery) use ($searchSemesterId) {
        //     $subquery->select('class_code_id')
        //         ->from('main_class_codes')
        //         ->where('semester_id', $searchSemesterId);
        // })
        // ->whereRaw('students_enrollment_report.class_code_id = course_offering_detail.class_code_id')
        // ->where(function ($subquery) {
        //     $subquery->whereRaw('students_enrollment_report.section = course_offering_detail.section')
        //         ->orWhereNull('course_offering_detail.section');
        // })
        // ->whereNotIn('student_id', function ($subquery) {
        //     $subquery->select('student_id')
        //         ->from('student_course_registeration')
        //         ->where('offer_no', '=', DB::raw('course_offering_detail.offer_no'));
        // })->get();

        $dataToInsert = DB::table('course_offering')
        ->select(
            'student_id',
            'offer_no',
            'course_offering.offer_id',
            'course_offering.offer_id',
            'course_offering_detail.class_code_id',
            'course_offering_detail.semester_id',
            'course_id',
            'course_id',
            DB::raw("decode(sign(per_crhr_fee), 1, per_crhr_fee * (select credit_hrs from courses where course_id = course_offering_detail.course_id), per_paper_fee) as amount")
        )
        ->join('course_offering_detail', 'course_offering.offer_id', '=', 'course_offering_detail.offer_id')
        ->join('students_enrollment_report', 'students_enrollment_report.class_code_id', '=', 'course_offering_detail.class_code_id')
        ->where('course_offering.offer_id', '=', $offerId)
        ->where('students_enrollment_report.status', '=', 'Active')
        ->whereIn('students_enrollment_report.class_code_id', function ($query) use ($searchSemesterId) {
            $query->select('class_code_id')
                ->from('main_class_codes')
                ->where('semester_id', '=', $searchSemesterId);
        })
        ->where(function ($query) {
            $query->whereColumn('students_enrollment_report.section', '=', 'course_offering_detail.section')
                ->orWhereNull('course_offering_detail.section');
        })
        ->whereNotIn('student_id', function ($query) {
            $query->select('student_id')
                ->from('student_course_registeration')
                ->whereColumn('offer_no', '=', 'course_offering_detail.offer_no');
        })
        ->get();

        // dd($dataToInsert);
        // $insertData = [];
        // foreach ($dataToInsert as $row) {
        //     $insertData[] = [
        //         'student_id' => $row->student_id,
        //         'offer_no' => $row->offer_no,
        //         'trans_date' => date('Y-m-d'), // Current date and time
        //         'entry_user' => $appUser,
        //         'offer_id' => $row->offer_id,
        //         'base_offer_id' => $row->offer_id,
        //         'class_code_id' => $row->class_code_id,
        //         'semester_id' => $row->semester_id,
        //         'course_id' => $row->course_id,
        //         'base_course_id' => $row->course_id,
        //         'reg_type' => 'Auto',
        //         'detail_account_id' => 2,
        //         'amount' => $row->amount,
        //     ];

        //     if (!empty($insertData)) {
        //         DB::table('student_course_registeration')->insert($insertData);
        //         $insertData = [];
        //     }
        // }

        foreach ($dataToInsert as $row) {

            DB::table('student_course_registeration')->insert([
                'student_id' => $row->student_id,
                'offer_no' => $row->offer_no,
                'trans_date' => date('Y-m-d'), // Current date and time
                'entry_user' => $appUser,
                'offer_id' => $row->offer_id,
                'base_offer_id' => $row->offer_id,
                'class_code_id' => $row->class_code_id,
                'semester_id' => $row->semester_id,
                'course_id' => $row->course_id,
                'base_course_id' => $row->course_id,
                'reg_type' => 'Auto',
                'detail_account_id' => 2,
                'amount' => $row->amount,
            ]);
        }

        return back()->with('success', 'Courses Auto-Registered Successfully');
    }


    public function deleteSelected(Request $request)
    {
        // foreach ($request['offer_no'] as $item) {
        //     $dataCheck = DB::table('exam_hierarchy')
        //         ->select('*')
        //         ->where('offer_no', $item)
        //         ->count();

        //     if ($dataCheck == 0) {
        //         return redirect()->back()->with('errors', 'Please define exam hierarchy');
        //     }
        // }

        // dd($request, $request['offer_no'] );

        $selectedProgramIds = $request->input('selectedOfferNumberss', []);
        $data = [];
        if (isset($request->update)) {

            if (!empty($selectedProgramIds)) {

                foreach ($request->selectedOfferNumberss as $key => $value) {
                    // dd($value);
                    // $data[]=DB::table('course_offering_detail')->where('ROWID', $value)->first();
                    // $data[]=[
                    //     'SECTION' => $request->section[$key],
                    // 'CLASS_STATUS' => $request->cStatus[$key],
                    // 'MAX_CAPACITY' => $request->max_cap[$key],
                    // 'emp_id' => $request->id_teacher[$key]
                    // ];
                    DB::table('course_offering_detail')->where('ROWID', $value)->update([
                        // Add fields you want to update here
                        'SECTION' => $request->section[$key],
                        'CLASS_STATUS' => $request->cStatus[$key],
                        'MAX_CAPACITY' => $request->max_cap[$key],
                        'emp_id' => $request->id_teacher[$key]
                    ]);
                }

                return redirect()->back()->with('success', 'Selected Offered Courses updated successfully');
            } else {
                return redirect()->back()->with('errors', 'No records selected for update');
            }
        } else {
            if (!empty($selectedProgramIds)) {
                foreach ($request->selectedOfferNumberss as $key => $value) {

                    // DB::table('course_offering_detail')->whereIn('ROWID', $value)->delete();
                    $data[] = DB::table('course_offering_detail')->where('ROWID', $value)->delete();
                }
                // dd($data);
                return redirect()->back()->with('success', 'Selected Offered Course deleted successfully');
            } else {
                return redirect()->back()->with('error', 'No programs selected for deletion');
            }
        }
    }


    public function updateOfferedProgramStatistics(Request $request)
    {
        $rowId = $request->input('rowid');
        $post['SECTION'] = $request->input('section');
        $post['CLASS_STATUS'] = $request->input('cStatus');
        $post['MAX_CAPACITY'] = $request->input('max_cap');

        $getRecord = DB::table('COURSE_OFFERING_DETAIL')
            ->select('*')
            ->where('ROWID', $rowId)
            ->first();

        DB::table('COURSE_OFFERING_DETAIL')->where('ROWID', $rowId)->update($post);

        return redirect()->back()->with('success', 'Updated Succesfully');
    }


    public function getCourseBysemester(Request $request)
    {
        $id = $request->input('sem_id');
        $programs = DB::select("select course_title||' ('||courses.course_id||' )' as course_title,courses.course_id as c_id
        from courses,class_code_Semester_courses where courses.course_id=class_code_semester_courses.course_id
        and class_code_id='" . $request->batch_id . "'
        and semester_id='" . $request->sem_id . "'");

        $pro = '<option value="">Choose a Course</option>';
        foreach ($programs as $p) {
            $pro .= '<option value="' . $p->c_id . '">' . $p->course_title . '</option>';
        }

        return $pro;
    }


    public function studentInCourses(Request $request)
    {
        $offer_no = $request->input('offer_no');

        $result = DB::select("select ROW_NUMBER() Over (Order by b.student_name) As sno,a.offer_no,b.student_id,b.student_name,
        a.class_code,
        (select nvl(program_short_name,program_name) from programs where program_id=b.program_id) program,
        (select section from course_offering_detail where offer_no='$offer_no') section,
        (SELECT COURSE_TITLE FROM COURSES WHERE COURSE_ID=A.COURSE_ID) COURSE,
        amount
        from student_course_reg_report a,students_enrollment_report b
        where a.student_id=b.student_id
        and a.offer_no='$offer_no'
        order by b.student_name,program");

        $course_title = $result[0]->course;
        return response()->json([
            'result_data' => $result,
            'course_title' => $course_title
        ]);
    }


    public function addBatchcourses(Request $request)
    {
        try {
            // $oofer_no = DB::select("SELECT NVL(MAX(offer_no), 0) AS v_offer_no FROM course_offering_detail");
            // $max_offer_no = $oofer_no[0]->v_offer_no + 1;
            // dd($request);
            $offerId = $request->offer_id;
            // $offerNo = $max_offer_no;
            $courseId = $request->sem_courses;
            $classCodeId = $request->batch_id;
            $semesterId = $request->add_in_sem;

            // Loop through the selected courses
            foreach ($request->sem_courses as $courseId) {
                // Dynamically fetch the current maximum offer_no
                $oofer_no = DB::select("SELECT NVL(MAX(offer_no), 0) AS v_offer_no FROM course_offering_detail");
                $current_offer_no = $oofer_no[0]->v_offer_no + 1;

                // Insert the course into the database
                DB::insert(
                    'INSERT INTO course_offering_detail (offer_id, offer_no, course_id, class_code_id, semester_id, MAX_CAPACITY, class_status)
                 VALUES (?, ?, ?, ?, ?, 100, \'Running\')',
                    [$offerId, $current_offer_no, $courseId, $classCodeId, $semesterId]
                );
            }

            // DB::insert('INSERT INTO course_offering_detail (offer_id, offer_no, course_id, class_code_id, semester_id, MAX_CAPACITY, class_status) VALUES (?, ?, ?, ?, ?, 100, \'Running\')', [$offerId, $offerNo, $courseId, $classCodeId, $semesterId]);

            return redirect()->back()->with('success', 'Added Successfully');
        } catch (\Exception $e) {
            // Log the error for debugging
            dd('Error adding batch course: ' . $e->getMessage());
            //            return redirect()->back()->with('error', 'An error occurred while adding the course.');
        }
    }

    public function addWholeSemesterCourses(Request $request)
    {
        try {
            // Get the maximum offer number
            $maxOfferNoResult = DB::table('course_offering_detail')->max('offer_no');
            $maxOfferNo = $maxOfferNoResult ? $maxOfferNoResult + 1 : 1;

            // Check if you are adding a duplicate course or duplicating a whole semester
            if ($request->action === 'add_course') {
                $p1620_v_offer_id = $request->offer_id;
                $v_offer_no = $maxOfferNo;
                $i_course_id = $request->course_id;
                $p1620_duplicate_in_batch = $request->duplicate_batch;
                $p1620_duplicate_semester_id = $request->duplicate_semester;

                DB::table('course_offering_detail')->insert([
                    'offer_id' => $p1620_v_offer_id,
                    'offer_no' => $v_offer_no,
                    'course_id' => $i_course_id,
                    'class_code_id' => $p1620_duplicate_in_batch,
                    'semester_id' => $p1620_duplicate_semester_id,
                    'class_status' => 'Running',
                    'max_capacity' => 100,
                ]);
            } elseif ($request->action === 'duplicate_course') {
                $data = [];

                // $courseIds = DB::table('course_offering_detail')

                //     ->where('offer_id', $request->offer_id)

                //     ->pluck('course_id');

                $courses = DB::table('class_code_semester_courses')
                    ->select('course_id')
                    ->where('class_code_id', $request->duplicate_batch)
                    ->where('semester_id', $request->duplicate_semester)
                    ->get();

                foreach ($courses as $course) {
                    $p1620_v_offer_id = $request->offer_id;
                    $p1620_duplicate_in_batch = $request->duplicate_batch;
                    $p1620_duplicate_semester_id = $request->duplicate_semester;

                    $maxOfferNoResult = DB::table('course_offering_detail')->max('offer_no');
                    $v_offer_no = $maxOfferNoResult ? $maxOfferNoResult + 1 : 1;

                    DB::table('course_offering_detail')->insert([
                        'offer_id' => $p1620_v_offer_id,
                        'offer_no' => $v_offer_no,
                        'course_id' => $course->course_id,
                        'class_code_id' => $p1620_duplicate_in_batch,
                        'semester_id' => $p1620_duplicate_semester_id,
                        'class_status' => 'Running',
                        'max_capacity' => 100
                    ]);

                    //    $data[]=[
                    //         'offer_id' => $p1620_v_offer_id,
                    //         'offer_no' => $v_offer_no,
                    //         'course_id' => $i_course_id,
                    //         'class_code_id' => $p1620_duplicate_in_batch,
                    //         'semester_id' => $p1620_duplicate_semester_id,
                    //         'class_status' => 'Running',
                    //     ];
                }
            }
        } catch (\Exception $e) {
            // Log the error for debugging
            dd('Error adding batch course: ' . $e->getMessage());
        }

        return redirect()->back()->with('success', 'Added Successfully');
    }


    public function findOfferedCourses()
    {
        $offer_type = DB::select("select year a,year b from offer_types order by to_number(substr(year,-5)) asc,sno");

        $emp_id = Auth::user()->emp_id;
        $projects_list = DB::select("select project,project_id from projects where project_id in (select project_id from table(populate_projects('$emp_id')))
                                    order by project_id");

        $faculty = DB::select("select faculty,faculty_id from faculties where faculty_id in (select faculty_id from table(populate_faculties('$emp_id')))
                                order by faculty_id");

        return view("scheduling.offering_courses.find_offered_courses")->with(['projects' => $projects_list, 'faculties' => $faculty, 'offer_type' => $offer_type]);
    }

    public function searchOfferedCourses(Request $request)
    {
        $offerType = $request->input('offer_type');
        $facultyId = $request->input('faculty');
        $projectId = $request->input('project');
        $courseSearch = $request->input('find_course');

        //         $findOfferedCourses = DB::select("select
        //    a.offer_id,
        //    (select program_short_name from programs where program_id=(select program_id from course_offering where offer_id=a.offer_id)) Program,
        //    a.offer_no,
        //    a.emp_id,
        //    a.course_id,
        //    a.max_capacity,
        //    a.section,
        //    nvl((select count(*) from student_course_registeration where offer_no=a.offer_no),0) as Reg_Stds,
        //    nvl(a.max_capacity,0)-nvl((select count(*) from student_course_registeration where offer_no=a.offer_no),0) as RSeats,
        //    (select initcap(course_title) from courses where course_id=a.course_id) course,
        //    (SELECT COURSE_code FROM COURSES WHERE COURSE_ID=A.COURSE_ID) COURSE_code,
        //    (select credit_hrs from courses where course_id=a.course_id) as CrHrs,
        //    (select initcap(emp_name) from employees where emp_id=a.emp_id) Teacher,
        //    a.SEMESTER_ID,
        //    (SELECT SEMESTER_NAME FROM SEMESTERS WHERE SEMESTER_ID=A.SEMESTER_ID) Semester,
        //    rtrim (xmlagg (xmlelement (e, substr(day,1,3)||'('||session_ids||')' || ',')).extract ('//text()'), ',') TimeTable
        // from   course_offering_detail a,course_offering_timetable b
        // where a.offer_no=b.offer_no(+)
        // and a.offer_id in (select offer_id from course_offering  where project_id='$project' and offer_Type='$offer_type'
        //                    and program_id in (select program_id from programs where faculty_id='$faculty')
        //                    --and sysdate<activity_end_Date
        //                   )
        // and (instr(upper((select course_title from courses where course_id=a.course_id)),upper('$find_course'))>0
        //      or instr(upper((a.offer_no)),upper('$find_course'))>0
        //      )
        // and '$offer_type' is not null
        // and '$project' is not null
        // and '$faculty' is not null

        // group by a.offer_id,a.offer_no,a.emp_id,a.course_id,a.max_capacity,a.semester_id,a.section
        // order by program,a.semester_id,a.course_id");

        $findOfferedCourses = DB::table('course_offering_detail as a')
            ->leftJoin('course_offering_timetable as b', 'a.offer_no', '=', 'b.offer_no')
            ->select(
                'a.offer_id',
                DB::raw('(SELECT program_short_name FROM programs WHERE program_id = (SELECT program_id FROM course_offering WHERE offer_id = a.offer_id)) AS program'),
                'a.offer_no',
                'a.emp_id',
                'a.course_id',
                'a.max_capacity',
                'a.section',
                DB::raw('NVL((SELECT COUNT(*) FROM student_course_registeration WHERE offer_no = a.offer_no), 0) AS Reg_Stds'),
                DB::raw('NVL(a.max_capacity, 0) - NVL((SELECT COUNT(*) FROM student_course_registeration WHERE offer_no = a.offer_no), 0) AS RSeats'),
                DB::raw('(SELECT INITCAP(course_title) FROM courses WHERE course_id = a.course_id) AS course'),
                DB::raw('(SELECT COURSE_code FROM COURSES WHERE COURSE_ID = A.COURSE_ID) AS COURSE_code'),
                DB::raw('(SELECT credit_hrs FROM courses WHERE course_id = a.course_id) AS CrHrs'),
                DB::raw('(SELECT INITCAP(emp_name) FROM employees WHERE emp_id = a.emp_id) AS Teacher'),
                'a.SEMESTER_ID',
                DB::raw('(SELECT SEMESTER_NAME FROM SEMESTERS WHERE SEMESTER_ID = A.SEMESTER_ID) AS Semester'),
                DB::raw('RTRIM(XMLAGG(XMLELEMENT(e, SUBSTR(day, 1, 3) || \'(\' || session_ids || \')\' || \',\')).extract(\'//text()\'), \',\') AS TimeTable')
            )
            ->whereIn('a.offer_id', function ($query) use ($projectId, $offerType, $facultyId) {
                $query->select('offer_id')
                    ->from('course_offering')
                    ->where('project_id', $projectId)
                    ->where('offer_Type', $offerType)
                    ->whereIn('program_id', function ($query) use ($facultyId) {
                        $query->select('program_id')
                            ->from('programs')
                            ->where('faculty_id', $facultyId);
                    });
            })
            ->where(function ($query) use ($courseSearch) {
                $query->whereRaw('INSTR(UPPER((SELECT course_title FROM courses WHERE course_id = a.course_id)), UPPER(?)) > 0', [$courseSearch])
                    ->orWhereRaw('INSTR(UPPER((a.offer_no)), UPPER(?)) > 0', [$courseSearch]);
            })
            ->groupBy('a.offer_id', 'a.offer_no', 'a.emp_id', 'a.course_id', 'a.max_capacity', 'a.semester_id', 'a.section')
            ->orderByRaw('program')
            ->orderBy('a.semester_id')
            ->orderBy('a.course_id')
            ->get();

        $record = '';
        $lastSemesterAndClassCode = null;

        foreach ($findOfferedCourses as $programName) {

            $semesterAndClassCode = $programName->program;

            if ($semesterAndClassCode !== $lastSemesterAndClassCode) {
                $record .= '<thead>
                            <tr>
                                <th>Semester</th>
                                <th>Course ID</th>
                                <th>Course Code</th>
                                <th>Course</th>
                                <th>CrHrs</th>
                                <th>Teacher</th>
                                <th>Offer ID</th>
                                <th>Offer No</th>
                                <th>Section</th>
                                <th>Capacity</th>
                                <th>Reg Stds</th>
                                <th>Rseats</th>
                                <th>Timetable</th>
                            </tr>
                            </thead>
                            <tr>
                                <td colspan="13" style="font-weight:700;background-color: white;width:100%; ">' . $semesterAndClassCode . '</td>
                            </tr>';

                foreach ($findOfferedCourses as $foc) {
                    if ($foc->program == $semesterAndClassCode) {
                        $record .= '<tr style="background-color: white;">
                                    <th>' . $foc->semester . '</th>
                                    <th>' . $foc->course_id . '</th>
                                    <th>' . $foc->course_code . '</th>
                                    <th>' . $foc->course . '</th>
                                    <th>' . $foc->crhrs . '</th>
                                    <th>' . $foc->teacher . '</th>
                                    <th>' . $foc->offer_id . '</th>
                                    <th>' . $foc->offer_no . '</th>
                                    <th>' . $foc->section . '</th>
                                    <th>' . $foc->max_capacity . '</th>
                                    <th>
                                    <a href="javascript:" class="btn btn-success mr-2 reg_stds btn-sm" data-toggle="modal" data-target=".bs-example-modal-lg" data-offer-no="' . $foc->offer_no . '">
                                    ' . $foc->reg_stds . '
                                    </a>
                                    </th>
                                    <th>' . $foc->rseats . '</th>
                                    <th>' . $foc->timetable . '</th>
                                </tr>';
                    }
                }
            }

            // Update the last displayed value
            $lastSemesterAndClassCode = $semesterAndClassCode;
        }

        return $record;
        // return response()->json($record);
    }


    public function findClashInOfferNo(Request $request)
    {
        $offer_no = $request->input('offer_no');

        $data = '';

        if (!empty($offer_no)) {

            $getOfferNo = DB::select("select * from offer_no_and_timetable where offer_no = '$offer_no'");
            $getRegStd = DB::select("select count(*) AS reg_std from student_course_registeration where offer_no = '$offer_no'");

            $project_id = $getOfferNo[0]->project_id;
            $faculty_id = $getOfferNo[0]->faculty_id;
            $offer_type = $getOfferNo[0]->offer_type;
            $course_title = $getOfferNo[0]->course_title;
            $teacher = $getOfferNo[0]->teacher;
            $reg_std = $getRegStd[0]->reg_std;

            $data = DB::select("select a.offer_no,b.day,b.time,b.session_ids,b.room,
            (select course_title from courses where course_id=a.course_id) as Course_title,
            (select emp_name from employees where emp_id in (select emp_id from course_offering_detail where offer_no=a.offer_no)) as Teacher,
            (select count(*) from student_course_registeration where offer_no=a.offer_no and student_id in (select student_id from student_course_registeration where offer_no='$offer_no')) Clash_Stds
            from student_course_Registeration a,course_offering_timetable b
            where a.offer_no=b.offer_no
            and student_id in (select student_id from student_course_Registeration where offer_no='$offer_no')
            and a.offer_no in (select offer_no from offer_no_and_timetable where project_id='$project_id' and faculty_id='$faculty_id' and offer_type='$offer_type')
            and a.offer_no<>'$offer_no'
            group by a.offer_no,a.course_id,b.day,b.time,b.session_ids,b.room
            order by to_number(decode(b.day,'Monday',1,'Tuesday',2,'Wednesday',3,'Thursday',4,'Friday',5,'Saturday',6,'Sunday',7)),b.session_ids");
        } else {
            $data = '';
            $course_title = '';
            $teacher = '';
            $reg_std = '';
        }

        return view("scheduling.offering_courses.find_clash_in_offer_no")
            ->with([
                'record' => $data,
                'course_title' => $course_title,
                'teacher' => $teacher,
                'reg_std' => $reg_std,
                'offer_no' => $offer_no
            ]);
    }


    public function scheduleMakeupClass(Request $request)
    {
        $offer_no = $request->input('offer_no');

        if (!empty($offer_no)) {

            $data = DB::select("select
            a.project_id,
            b.class_date,
            to_Char(class_date,'Day') as Day,
            b.time,
            b.room,
            b.session_ids as session_id,
            a.offer_type,
            a.course_id,
            (select course_title from courses where course_id=a.course_id) as course_title,
            a.emp_id,
            a.Teacher,
            a.offer_id,
            a.offer_no,
            (select count(*) from student_attendance where attendance_Date=b.class_date and offer_no=b.offer_no and occurance=2) as Posted,
            'Print' Print_Sheet,
            case
            when (select count(*) from student_attendance where attendance_Date=b.class_date and offer_no=b.offer_no and occurance=2)=0 then
                'X'
            else
                null
            end Remove
            from all_offerings a,makeup_classes_timetable b
            where a.offer_no=b.offer_no
            and  a.offer_no='$offer_no'
            order by class_date desc,teacher,course_title");
        } else {
            $data = '';
        }

        return view("scheduling.class_monitoring.schedule_makeup_class")->with(['offer_no' => $offer_no, 'data' => $data]);
    }


    public function addMakeupClass(Request $request)
    {
        $post['class_date'] = date('d-M-y', strtotime($request->input('class_date')));
        $post['time'] = $request->input('class_time');
        $post['room'] = $request->input('class_room');
        $post['session_ids'] = $request->input('class_session');
        $post['offer_no'] = $request->input('class_offer_no');

        DB::table('makeup_classes_timetable')->insert($post);

        return redirect('/schedule/makeup/class')->with('status', 'Makeup Class Created Successfully');
    }

    public function printMonitoringSheet()
    {
        $offer_type = DB::select("select year a,year b from offer_types order by to_number(substr(year,-5)) desc,sno");

        $emp_id = Auth::user()->emp_id;
        $projects_list = DB::select("select project,project_id from projects where project_id in (select project_id from table(populate_projects('$emp_id')))
                                    order by project_id");

        $faculty = DB::select("select faculty,faculty_id from faculties where faculty_id in (select faculty_id from table(populate_faculties('$emp_id')))
                                order by faculty_id");

        return view("scheduling.class_monitoring.print_monitoring_sheet")->with(['offer_type' => $offer_type, 'projects' => $projects_list, 'faculties' => $faculty]);
    }

    public function showMonitoringSheet(Request $request)
    {
        $offer_type = $request->input('offer_type');
        $project = $request->input('project');
        $faculty = $request->input('faculty');
        $day = date('Y-m-d', strtotime($request->input('day')));
        $dept = $request->input('dept');

        $query = DB::select("select course_title,emp_id,teacher,room,time,day,offer_type,type,project_id,class_status,
        'Print' print_att_sheet
        from offer_no_and_timetable a
        where offer_type='$offer_type'
        and project_id='$project'
        and faculty_id='$faculty'
        and (    (upper(day)=upper(trim(to_char(to_date('$day'),'Day'))) and type='Regular' and class_Date is null)
            or  (class_date=to_date('$day') and type='Makeup' and class_date is not null)
            )
        --and department_id in (select department_id from table(populate_departments('')))
        --and (department_id='$ dept' or '$ dept' is null)
        group by course_title,emp_id,teacher,room,time,day,offer_type,type,project_id,class_status
        order by day,replace(replace(time,':',null),'-'),course_title");

        $result = '';

        foreach ($query as $su) {
            $result .= '<tr>
                            <td class="text-nowrap">' . $su->time . '</td>
                            <td class="text-nowrap">' . $su->course_title . '</td>
                            <td class="text-nowrap">' . $su->teacher . '</td>
                            <td class="text-nowrap"><span class="roomBadge">' . $su->room . '</span></td>
                            <td class="text-nowrap">' . $su->day . '</td>
                            <td class="text-nowrap"><span class="badge badge-cyan">' . $su->type . '</span></td>
                            <td class="text-nowrap"><span class="badge badge-success">' . $su->class_status . '</span></td>
                            <td class="text-nowrap">
                                <a target="_blank"  href="' . url('/print/monitoring/sheet/pdf-report/' . base64_encode($su->emp_id ? $su->emp_id : 0) . '/' . base64_encode($project) . '/' . base64_encode($offer_type)) . '/' . base64_encode($day) . '/' . base64_encode($su->time) . '/' . base64_encode($su->type) . '/' . base64_encode($faculty) . '/' . base64_encode($su->room ? $su->room : 0) . '" class="btn btn-clr">
                                    ' . htmlspecialchars($su->print_att_sheet) . '
                                </a>
                            </td>
                        </tr>';
        }

        return $result;
    }


    public function printReportPdfMonitoringSheet($teacher, $project, $offer_type, $day, $time, $type, $faculty, $room)
    {

        $emp_id =     base64_decode($teacher) == '0'  ? null : base64_decode($teacher);
        $project =     base64_decode($project);
        $offer_type   =     base64_decode($offer_type);
        $day   =     base64_decode($day);
        $time   =     base64_decode($time);
        $type   =     base64_decode($type);
        $faculty   =     base64_decode($faculty);
        $room   =     base64_decode($room);


        $project_name = DB::select("select project from projects where project_id = '$project'");


        //         $list = DB::select("
        //     SELECT
        //         student_id,
        //         a.course_id,
        //          c.course_code || ' (' || c.course_title || ')' AS course_info,
        //         a.emp_id,
        //         INITCAP(a.teacher) AS teacher,
        //         day,
        //         time,
        //         room,
        //         a.offer_id,
        //         a.offer_type,
        //         base_offer_id,
        //         a.offer_no,
        //         CASE
        //             WHEN b.type = 'Regular' THEN b.type
        //             ELSE b.type || b.session_ids
        //         END AS type,
        //         REPLACE(REPLACE(time, ':', NULL), '-', NULL) AS Time_sort
        //     FROM student_course_Reg_report a
        //     JOIN Offer_No_and_Timetable b ON a.offer_no = b.offer_no
        //     JOIN courses c ON a.course_id = c.course_id
        //     WHERE
        //         (a.emp_id = :emp_id OR :emp_id IS NULL)
        //         AND time = :time
        //         AND day = TRIM(TO_CHAR(TO_DATE(:day, 'YYYY-MM-DD'), 'Day'))
        //         AND (
        //             (UPPER(day) = UPPER(TRIM(TO_CHAR(TO_DATE(:day, 'YYYY-MM-DD'), 'Day')))
        //             AND type = :type
        //             AND class_date IS NULL)
        //             OR
        //             (class_date = TO_DATE(:day, 'YYYY-MM-DD')
        //             AND type = 'Makeup'
        //             AND class_date IS NOT NULL)
        //         )
        //         AND a.offer_no IN (
        //             SELECT offer_no
        //             FROM active_offerings
        //         )
        //         AND b.offer_no IN (
        //             SELECT offer_no
        //             FROM course_offering
        //             JOIN course_offering_detail
        //             ON course_offering.offer_id = course_offering_detail.offer_id
        //             WHERE project_id = :project
        //             AND offer_type = :offer_type
        //         )
        // ", [
        //     'emp_id' => $emp_id,
        //     'time' => $time,
        //     'day' => $day,
        //     'type' => $type,
        //     'project' => $project,
        //     'offer_type' => $offer_type
        // ]);

        $offer_numbers = DB::select("
                    SELECT DISTINCT a.offer_no
                    FROM student_course_Reg_report a
                    JOIN Offer_No_and_Timetable b ON a.offer_no = b.offer_no
                    WHERE
                        (a.emp_id = :emp_id OR :emp_id IS NULL)
                        AND time = :time
                        AND day = TRIM(TO_CHAR(TO_DATE(:day, 'YYYY-MM-DD'), 'Day'))
                        AND (
                            (UPPER(day) = UPPER(TRIM(TO_CHAR(TO_DATE(:day, 'YYYY-MM-DD'), 'Day')))
                            AND b.type = :type
                            AND class_date IS NULL)
                            OR
                            (class_date = TO_DATE(:day, 'YYYY-MM-DD')
                            AND b.type = 'Makeup'
                            AND class_date IS NOT NULL)
                        )
                        AND a.offer_no IN (
                            SELECT offer_no
                            FROM active_offerings
                        )
                        AND b.offer_no IN (
                            SELECT offer_no
                            FROM course_offering
                            JOIN course_offering_detail
                            ON course_offering.offer_id = course_offering_detail.offer_id
                            WHERE project_id = :project
                            AND offer_type = :offer_type
                        )
                ", [
            'emp_id' => $emp_id,
            'time' => $time,
            'day' => $day,
            'type' => $type,
            'project' => $project,
            'offer_type' => $offer_type
        ]);


        //dd($emp_id, $project, $offer_type, $day, $time, $type, $faculty, $room, $offer_numbers);
        $offer_numbers_array = array_map(function ($obj) {
            return $obj->offer_no;
        }, $offer_numbers);
        $offer_no_and_timetable_info = DB::table('offer_no_and_timetable')
            ->where('time', $time)
            // ->where('day', $day)
            ->where('type', $type)
            ->where('project_id', $project)
            // ->where('offer_type', $offer_type)
            ->where('room', $room)

            ->whereIn('offer_no', $offer_numbers_array)
            //    ->orderBy('student_name')
            ->get();
        //dd($offer_no_and_timetable_info);
        // ========================================== pdf start options ======================================

        //############ Permitir ver imagenes si falla ################################
        $contxt = stream_context_create([
            'ssl' => [
                'verify_peer' => FALSE,
                'verify_peer_name' => FALSE,
                'allow_self_signed' => TRUE,
            ]
        ]);

        // $path_img_favicon = base64_encode(file_get_contents(url('/public/assets/images/favicon-pdf.png')));
        // $path_img_logo = base64_encode(file_get_contents('http://ums.hamdard.edu.pk/public/assets/images/logo-icon.png'));

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::setOptions(['isHTML5ParserEnabled' => true, 'isRemoteEnabled' => true, 'isPhpEnabled' => true, 'defaultFont' => 'sans-serif']);
        $pdf->getDomPDF()->setHttpContext($contxt);
        //#################################################################################
        //    dd($data);

        $report_data = [
            'offer_no_and_timetable_info' => $offer_no_and_timetable_info
        ];


        $pdf->loadView('scheduling.class_monitoring.pdf-reports.print-monitoring-sheet-report-pdf', ['offer_no_and_timetable_info' => $offer_no_and_timetable_info, 'day' =>  $day, 'project' => $project_name[0]]);

        //$pdf->loadView('scheduling.class_monitoring.pdf-reports.print-monitoring-sheet-report-pdf', ['offer_no_and_timetable_info' => $offer_no_and_timetable_info, 'day' =>  $day, 'project' => $project_name[0]]);
        // return  view('scheduling.class_monitoring.pdf-reports.print-monitoring-sheet-report-pdf', ['offer_no_and_timetable_info' => $offer_no_and_timetable_info, 'day' =>  $day]);
        // dd($view->render());
        $fecha = date('d/m/Y');

        return $pdf->stream("Print Monitoring Sheet & Classes Attendance Sheet-" . $fecha . ".pdf");
    }


    public function printMonitoringSheetReport(Request $request)
    {
        dd($request->all());

        $offer_no = $request->offer_no;
        $course_id = $request->course_id;
        $program_detail = DB::table('all_offerings')
            ->where('all_offerings.offer_no', $offer_no)
            ->where('all_offerings.course_id', $course_id)
            ->where('all_offerings.offer_type', $request->offer_type)

            ->first();

        $program_detail = DB::table('all_offerings as ao')
            ->leftJoin('projects as pr', 'pr.project_id', '=', 'ao.project_id')
            ->leftJoin('faculties as f', 'f.faculty_id', '=', 'ao.faculty_id')
            ->leftJoin('programs as p', 'p.program_id', '=', 'ao.program_id')
            ->select('ao.*', 'f.faculty', 'p.program_name', 'pr.project')
            ->where('ao.offer_no', $offer_no)
            ->first();


        $course_name = DB::table('courses')
            ->select(DB::raw("course_code || ' ' || course_title as v_title, total_marks as v_total_marks"))
            ->where('course_id', function ($query) use ($offer_no) {
                $query->select('course_id')
                    ->from('course_offering_detail')
                    ->where('offer_no', $offer_no);
            })->first();

        $offer_types = $request->offer_type;
        $faculty = $program_detail->faculty;
        $course_title = $course_name->v_title;
        $lecturer = $program_detail->teacher;
        $project = $program_detail->project;
        $program = $program_detail->program_name;

        $html = '';

        $data = [
            'pcv' => $html,
            'programs' => $program_detail
        ];
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('examination.templates.obe_marks', $data)->setPaper('a4', 'landscape');
        return $pdf->stream('NonOBE.pdf');

        /*if ($unique_student_ids != null) {


            $data = [
                'pcv' => $html,
                'programs' => $program_detail
            ];
            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('examination.templates.obe_marks', $data)->setPaper('a4', 'landscape');
            return $pdf->stream('NonOBE.pdf');

        } else {
            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('examination.templates.not_found_result')->setPaper('a4', 'landscape');

            return $pdf->stream('NonOBE.pdf');
        }*/
    }

    public function saveMonitoringSheet()
    {
        $emp_id = Auth::user()->emp_id;
        $offer_type = DB::select("select year a,year b from offer_types order by to_number(substr(year,-5)) desc,sno");

        $projects_list = DB::select("select project,project_id from projects
                                    where project_id in (select project_id from table(populate_projects('$emp_id')))
                                    order by project_id");

        $faculty = DB::select("select faculty,faculty_id from faculties
                                where faculty_id in (select faculty_id from table(populate_faculties('$emp_id')))
                                order by faculty_id");

        return view("scheduling.class_monitoring.save_monitoring_sheet")->with(['offer_type' => $offer_type, 'projects' => $projects_list, 'faculties' => $faculty]);
    }

    public function showSavedMonitoringSheet(Request $request)
    {
        // dd($request->all());
        $offer_type = $request->input('offer_type');
        $project = $request->input('project');
        $faculty = $request->input('faculty');
        $day = date('d-M-y', strtotime($request->input('day')));
        $pro_type = $request->input('pro_type');
        $dept = $request->input('dept');

        $query = DB::select("select
        ROWIDTOCHAR(ROWID) as id,
        OFFER_NO,
        COURSE_ID,
        (select course_title from courses where course_id=a.course_id) as Course_Title,
        SEMESTER_ID,
        PROJECT_ID,
        FACULTY_ID,
        DEPARTMENT_ID,
        PROGRAM_ID,
        PROGRAM_TYPE,
        OFFER_TYPE,
        TIMINGS,
        EMP_ID,
        (select emp_name from employees where emp_id=a.emp_id) as Teacher,
        ROOM_NO,
        ATTEND_DATE,
        to_char(to_date(attend_date),'Day') as Day,
        CLASS_TYPE,
        STATUS,
        REASON,
        case
        when status='A' then
        'No'
        else
        received_in_edp
        end received_in_edp,
        case
        when status='A' then
            'red'
        when status='O' then
            'blue'
        else
            'black'
        end the_color
        from SAVED_MONITORING_SHEET a
        where offer_type='$offer_type'
        and project_id='$project'
        and faculty_id='$faculty'
        and to_date(attend_Date)=to_Date('$day')
        and program_type='$pro_type'
        --and department_id in (select department_id from table(populate_departments(:app_user)))
        and (department_id='$dept' or '$dept' is null)
        and '$offer_type' is not null
        and '$project' is not null
        and '$faculty' is not null
        and '$day' is not null
        and '$pro_type' is not null
        order by replace(replace(timings,':',null),'-'),COURSE_TITLE");

        dd($query);

        $result = '';

        foreach ($query as $su) {
            $result .= '<tr>
                            <td>' . $su->timings . '</td>
                            <td>' . $su->course_title . '</td>
                            <td>' . $su->teacher . '</td>
                            <td>' . $su->room_no . '</td>
                            <td>' . $su->class_type . '</td>
                            <td>' . $su->offer_no . '</td>
                            <td>' . $su->status . '</td>
                            <td>' . $su->reason . '</td>
                            <td>' . $su->received_in_edp . '</td>
                        </tr>';
        }

        return $result;
    }

    public function teacherMonitoringSheet()
    {
        $offer_type = DB::select("select year a,year b from offer_types order by to_number(substr(year,-5)) desc,sno");

        $emp_id = Auth::user()->emp_id;
        $projects_list = DB::select("select project,project_id from projects
                                    where project_id in (select project_id from table(populate_projects('$emp_id')))
                                    order by project_id");

        $faculty = DB::select("select faculty,faculty_id from faculties
                                where faculty_id in (select faculty_id from table(populate_faculties('$emp_id')))
                                order by faculty_id");

        return view("scheduling.class_monitoring.teacher_monitoring_sheet")->with(['offer_type' => $offer_type, 'projects' => $projects_list, 'faculties' => $faculty]);
    }

    public function showTeacherMonitoringSheet(Request $request)
    {
        $emp_id = $request->input('emp_id');
        $offer_type = $request->input('offer_type');
        $faculty = $request->input('faculty');
        $project = $request->input('project');
        $dept = $request->input('dept');

        $logged_in_user = Auth::user()->emp_id;

        /*$findOfferedCourses = DB::select("select  a.offer_no,a.COURSE_TITLE,a.EMP_ID,
a.teacher||' ('||(select designation from employee_current_designation where emp_id=a.emp_id)||')' as LECTURER,
(select program_short_name from programs where program_id=a.program_id) Program,
(select faculty from faculties where faculty_id=a.faculty_id) as faculty,
a.credit_hrs,
'Attendance Sheet' Print,
'Student Attendance' Print_A_P,
listagg ( substr(day,1,3)||'('||session_ids||')', ', ') WITHIN GROUP(ORDER BY day) Session_ID,
listagg ( substr(day,1,3)||'('||time||')', ', ') WITHIN GROUP(ORDER BY day) Timetable
from all_offerings a,course_offering_timetable b
where a.offer_no=b.offer_no(+) and
 (a.emp_id = '$emp_id' OR '$emp_id' IS NULL)
        AND (offer_type = '$offer_type' OR '$offer_type' IS NULL)
        AND (project_id = '$project' OR '$project' IS NULL)
        AND (faculty_id = '$faculty' OR '$faculty' IS NULL)
group by a.offer_no,a.course_title,a.emp_id,a.teacher,program_id,a.credit_hrs,faculty_id
order by COURSE_TITLE,a.faculty_id");*/

        $findOfferedCourses = DB::select("select  a.offer_no,a.COURSE_TITLE,a.EMP_ID,
a.teacher||' ('||(select designation from employee_current_designation where emp_id=a.emp_id)||')' as LECTURER,
(select program_short_name from programs where program_id=a.program_id) Program,
(select faculty from faculties where faculty_id=a.faculty_id) as faculty,
a.credit_hrs,
'Attendance Sheet' Print,
'Student Attendance' Print_A_P,
listagg ( substr(day,1,3)||'('||session_ids||')', ', ') WITHIN GROUP(ORDER BY day) Session_ID,
listagg ( substr(day,1,3)||'('||time||')', ', ') WITHIN GROUP(ORDER BY day) Timetable
from all_offerings a,course_offering_timetable b
where a.offer_no=b.offer_no(+)
and (a.emp_id = '$emp_id' OR '$emp_id' IS NULL)
and  offer_type='$offer_type'
and project_id='$project'
and faculty_id='$faculty'
--and (department_id=:p1840_search_department_id or :p1840_search_department_id is null)
group by a.offer_no,a.course_title,a.emp_id,a.teacher,program_id,a.credit_hrs,faculty_id
order by nvl(teacher,'Z'),COURSE_TITLE,timetable");

        /*and (department_id in (select department_id from table(populate_departments('$logged_in_user'))) or department_id is null)
and (department_id='$dept' or '$dept' is null)*/
        $record = '<thead>
                            <tr>
                                <th>Course Title</th>
                                <th>Credit Hrs</th>
                                <th>Faculty</th>
                                <th>Program Name</th>
                                <th>Offer No</th>
                                <th>Session ID</th>
                                <th>Timetable</th>
                                <th>Print A P</th>
                            </tr>
                            </thead>
                            <tbody>';
        $lastSemesterAndClassCode = null;

        foreach ($findOfferedCourses as $programName) {

            $semesterAndClassCode = $programName->lecturer;

            if ($semesterAndClassCode !== $lastSemesterAndClassCode) {
                $record .= '<tr>
                                <td colspan="8" style="font-weight:700">' . $semesterAndClassCode . '</td>
                            </tr>';

                foreach ($findOfferedCourses as $foc) {
                    if ($foc->lecturer == $semesterAndClassCode) {
                        $record .= '<tr>
                                    <td>' . $foc->course_title . '</td>
                                    <td>' . $foc->credit_hrs . '</td>
                                    <td>' . $foc->faculty . '</td>
                                    <td>' . $foc->program . '</td>
                                    <td>' . $foc->offer_no . '</td>
                                    <td>' . $foc->session_id . '</td>
                                    <td>' . $foc->timetable . '</td>
                                    <td>' . '<a class="btn btn-dark mr-2 btn-sm" href="' . url('/') . '/teacher/monitoring/sheet/std_att/' . $foc->offer_no . '" target="_blank">' . $foc->print_a_p . '</td>
                                </tr>';
                    }
                }
            }

            // Update the last displayed value
            $lastSemesterAndClassCode = $semesterAndClassCode;
        }

        $record .= '</tbody>';

        return $record;
    }

    /*public function teacherMonitoringSheetStdAtt(Request $request)
    {
        $offer_no = $request->offer_no;

        // Fetch the attendance data from the database
        $attendanceData = DB::select("
    SELECT
        a.student_id,
        (SELECT initcap(student_name) FROM students_enrollment WHERE student_id = a.student_id) AS Student_name,
        TO_CHAR(b.attendance_Date, 'DDMM') AS Day,
        to_number(to_char(b.attendance_Date,'YYMMDD')) as for_order,
        a.course_id,
         a.offer_type,
         a.course_title,
         a.emp_id,
         a.teacher as lecturer,
         a.offer_no,
         a.offer_id,
        NVL(b.attendance_status, 'M') AS attendance_status,
        b.occurance,
    b.sessions,
 (select project from projects where project_id=(select project_id from all_offerings where offer_no=a.offer_no)) project,
 (select Faculty from faculties where faculty_id=(select faculty_id from all_offerings where offer_no=a.offer_no)) Faculty,
 (select department_name from departments where department_id=(select department_id from all_offerings where offer_no=a.offer_no)) as Department
    FROM
        student_course_Reg_report a
    LEFT JOIN
        student_attendance b ON a.offer_no = b.offer_no AND a.student_id = b.student_id
    WHERE
        a.offer_no = '$offer_no'
    ORDER BY
        b.attendance_Date");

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
                $groupedData[$studentId]['attendance'][$day] = $attendanceStatus;
                $days[$day] = $day; // Collect unique days
                $sessions[$day] = $session; // Collect sessions for each day
            }


            // Sort the days
            //sort($days);

            // Generate the attendance report
            $report = [];
            foreach ($groupedData as $studentId => $data) {
                $attendance = isset($data['attendance']) ? $data['attendance'] : [];

                $row = [
                    'student_id' => $studentId,
                    'student_name' => $data['student_name']
                ];

                foreach ($days as $day) {
                    $attendanceStatus = isset($attendance[$day]) ? $attendance[$day] : 'M';

                    $row[$day] = $attendanceStatus;
                }

                $report[] = $row;
            }

            $totalSessionCount = 0;
            $record = '';

            // Display the attendance report
            $record .= '<table cellpadding="3" border="1" style="font-size: 9px">';
            $record .= '<tr>
                        <th colspan="3" width="260"><strong>Day <br>Month</strong></th>';
            foreach ($days as $day) {
                $record .= '<th width="20" align="center">' . $day . '</th>';
            }
            $record .= '    <th align="center"><strong style="color: #ff0033;">A</strong></th>
                        <th align="center"><strong>P</strong></th>
                        <th align="center" width="30"><strong>Att%</strong></th>
                    </tr>
                    <tr>
                        <th colspan="3"><strong>Sessions</strong></th>';
            foreach ($days as $day) {
                $totalSessionCount += $sessions[$day];
                $record .= '<th align="center">' . $sessions[$day] . '</th>';
            }
            $record .= '    <th colspan="2"></th>
                        <th align="center">' . $totalSessionCount . '</th>
                  </tr>
                  <tr>
                      <th width="30"><strong>Sno</strong></th>
                      <th align="center" width="70"><strong>Student ID</strong></th>
                      <th colspan="100%" align="left"><strong>Student Name</strong></th>';
            $record .= '</tr>';
            $i = 1;

            foreach ($report as $row) {
                $record .= '<tr>';
                $record .= '<td align="center">' . $i . '</td>';
                $record .= '<td align="center">' . $row['student_id'] . '</td>';
                $record .= '<td width="160">' . $row['student_name'] . '</td>';


                $countP = 0;
                $countA = 0;
                $attSession = 0;
                $totalSession = 0;
                foreach ($days as $day) {
                    $attendanceStatus = $row[$day];

                    if ($attendanceStatus == "P") {
                        $countP += 1;
                        $attSession += $sessions[$day];
                        $totalSession += $sessions[$day];
                    } elseif ($attendanceStatus == "A") {
                        $countA += 1;
                        $totalSession += $sessions[$day];
                    }

                    if ($attendanceStatus == "P") {
                        $record .= '<td>' . $attendanceStatus . '</td>';
                    } elseif ($attendanceStatus == "A") {
                        $record .= '<td style="color: #ff0033;">' . $attendanceStatus . '</td>';
                    } elseif ($attendanceStatus == "M") {
                        $record .= '<td style="color: orangered;">' . $attendanceStatus . '</td>';
                    }
                }
                $record .= '<td align="center" style="color: #ff0033;">' . $countA . '</td>
                  <td align="center">' . $countP . '</td>
                  <td align="center">';
                if ($countA != 0 || $countP != 0) {
                    $record .= ceil($attSession / $totalSession * 100);
                }
                $record .= '</td>
                  </tr>';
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

    public function teacherMonitoringSheetStdAtt(Request $request)
    {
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

                                            $attendPer = DB::table('individual_std_attendance_per')
                                                ->select('per')
                                                ->where('student_id', $attendance->student_id)
                                                ->where('offer_no', $attendance->offer_no)
                                                ->first();

                                            $tage = ($percentage[$unique_id]['P'] / ($percentage[$unique_id]['P'] + $percentage[$unique_id]['A'])) * 100;
                                            //$percentage[$unique_id]['per'] = round($tage);
                                            $percentage[$unique_id]['per'] = $attendPer->per;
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

    public function enterStudentAttendance()
    {
        return view("scheduling.class_monitoring.enter_student_attendance");
    }

    public function showEnterStudentAttendance(Request $request)
    {
        $att_date = $request->input('att_date');
        $offer_no = $request->input('offer_no');
        $occurrence = $request->input('occurrence');
        $sessions = $request->input('sessions');


        $user   = Session::get('userinfo');
        $emp_id = $user->emp_id;

        $vldte_first = DB::table('all_offerings')
            ->select('*')
            ->where('offer_no', $offer_no)
            ->first();

        // dd($vldte_first);
        if (!isset($vldte_first->offer_type) || $vldte_first->offer_type != "Spring-2025" && $vldte_first->faculty_id == "5") {
            // return back()->with('errors', 'Invalid Offer No');
            $edit_attendance_status = false;
            $record = '<tbody><tr></tr></tbody>';

            return response()->json([
                'success' => true,
                'attend_status_btn' => $edit_attendance_status,
                'data' => $record
            ]);
        }


        // Continue processing

        // Trial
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
            // dd($student_bulk_data);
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
                ->where('attendance_date', '=', date('Y-m-d', strtotime($att_date)))
                ->where('occurance', $occurrence)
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
            and ((upper(day)=upper('" . date('l', strtotime($att_date)) . "') and type='Regular' and class_Date is null)
                or  (" . $occurrence . "=2)
                or  (" . $occurrence . "=3))");

            // if (!empty($check_attendance_insert[0]->v_time)) {
            // NEW CONDITION End
            $edit_attendance_status = false;
            if (sizeof($result) == 0) {
                // dd($result);
                $edit_attendance_status = true;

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
                                $requestDate = date('Y-m-d', strtotime($att_date));
                                if ($attendanceDate !== $requestDate && $result->semester_id != "1") {
                                    DB::table('student_attendance')->insert([
                                        'STUDENT_ID' => $result->student_id,
                                        'offer_id' => $result->offer_id,
                                        'offer_no' => $result->offer_no,
                                        'COURSE_ID' => $result->course_id,
                                        'BASE_COURSE_ID' => $result->base_course_id,
                                        'EMP_ID' => $result->emp_id,
                                        'attendance_date' => date('Y-m-d', strtotime($insatt->attendance_date)),
                                        'entry_user' => $emp_id,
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
                        'entry_date' => date('Y-m-d'),
                        'entry_user' => $emp_id,
                        'ATTENDANCE_DATE' => date('Y-m-d', strtotime($att_date)),
                        'occurance' => $occurrence,
                        'from_time' => $max_time,
                        'to_time' => $max_time,
                        'sessions' => $sessions,
                        'ATTENDANCE_STATUS' => 'A', // You may want to define a default value
                        // 'ROOM_ID' => $request->room,
                        // Add other fields as necessary
                    ]);
                    // dd('aa',$result->student_id);
                }
            }
            // NEW CONDITION Start
            // } else {
            //     return back()->with('errors', 'Timetable Not Match');
            // }
            // NEW CONDITION End

            DB::commit();

            //        dd($result);

            /*return view('examination.online_paper.record_attendance', ['course_title' => $course_title,'result' => $result,
                'dates'=>$request->atten_date,'offer_no'=>$request->offer_no,'occurance' => $request->occurance]);*/
        } catch (Exception $e) {
            DB::rollBack();
        }
        // Trial
        // Trial
        // $query = DB::select("select
        // ROWIDTOCHAR(ROWID) as id,
        // STUDENT_ID,
        // OFFER_NO,
        // SESSIONS,
        // OCCURANCE,
        // (select program_short_name from programs where program_id=(select program_id from course_offering where offer_id=a.offer_id)) Program,
        // (select initcap(student_name) from students_enrollment where student_id=a.student_id) as student_name,
        // (select gr_no from students_enrollment where student_id=a.student_id) as Gr_No,
        // COURSE_ID,
        // (select course_title from courses where course_id=a.course_id) as course_title,
        // ATTENDANCE_DATE,
        // EMP_ID,
        // ENTRY_USER,
        // entry_Date,
        // entry_Date as entry_date_Display,
        // update_date,
        // update_user,
        // ATTENDANCE_STATUS,
        // ATTENDANCE_STATUS ATTENDANCE_STATUS_DISPLAY,
        // case when attendance_Status='P' then 'black'
        //      when attendance_status='A' then 'red'
        // end the_color
        // from STUDENT_ATTENDANCE a
        // where  (offer_no='$offer_no' and '$offer_no' is not null)
        // and    (attendance_date='$att_date' and '$att_date' is not null)
        // and    (occurance='$occurrence' and '$occurrence' is not null)");

        $attendance_date = date('Y-m-d', strtotime($att_date));

        $query = DB::table('student_attendance as a') // Using alias 'a'
            ->join('students_enrollment_report as s', 's.student_id', '=', 'a.student_id') // Joining with students_enrollment_report
            ->where([
                'a.OFFER_NO' => $offer_no,
                'a.ATTENDANCE_DATE' => $attendance_date,
                'a.OCCURANCE' => $occurrence,
                'a.SESSIONS' => $sessions
            ])
            ->select('a.*', 's.student_name') // Selecting all fields from student_attendance + student_name
            ->orderBy('s.student_name', 'asc') // Ordering by student_name
            ->get();


        $record = '
            <tbody>
                <tr>
                    <td style="font-weight: 700">Date: ' . date('d-M-y', strtotime($att_date)) . '</td>
                    <td style="font-weight: 700">Course title: ' . $course_title->course_title . '</td>
                    <td>
                        <input type="hidden" name="offer_no" value="' . $offer_no . '">
                        <input type="hidden" name="att_date" value="' . $att_date . '">
                        <input type="hidden" name="sessions" value="' . $sessions . '">
                        <input type="hidden" name="occur" value="' . $occurrence . '">
                    </td>
                </tr>
                <tr style="background-color: black; color: white; font-weight: 600; font-size: 21px;">
                    <th>Student ID</th>
                    <th>Student Name</th>
                    <th>Occurrence</th>
                    <th>Sessions / Hrs</th>
                    <th>Status</th>
                </tr>
            </tbody>';

        foreach ($query as $key => $row) {

            $student_name = DB::table('students_enrollment')
                ->where('student_id', $row->student_id)
                ->pluck('student_name')
                ->first(); // Since pluck returns a collection, get the first value


            $record .= '<tr>
                            <td>' . $row->student_id . '</td>
                            <td>' . $student_name . '</td>
                            <td>' . $row->occurance . '</td>
                            <td>' . $row->sessions . '</td>';

            // $edit_attendance_status=true
            if ($edit_attendance_status == true) {
                $record .= '<td>
                                <select name="att_status[' . $row->student_id . '][attendance]" class="form-control custom-select">
                                     <option value="P" ' . ($row->attendance_status == "P" ? 'selected' : '') . '>P</option>
                                     <option value="A" ' . ($row->attendance_status == "A" ? 'selected' : '') . '>A</option>
                                 </select>
                             </td>';
            } else {
                $record .= '<td>' . $row->attendance_status . '</td>';
            }

            $record .= '</tr>';
        }

        $record .= '</tbody>';
        // dd($record);
        return response()->json([
            'success' => true,
            'attend_status_btn' => $edit_attendance_status,
            'data' => $record
        ]);
    }


    public function updateEnterStudentAttendance(Request $request)
    {

        // dd($request->all());
        $offer_no = $request->input('offer_no');
        $att_date = $request->input('att_date');
        $occur = $request->input('occur');
        $sessions = $request->input('sessions');
        $att_status = $request->input('att_status');

        // foreach ($att_status as $key => $row) {

        //     $query = DB::select("select
        //         STUDENT_ID,
        //         OFFER_NO,
        //         SESSIONS,
        //         OCCURANCE,
        //         ATTENDANCE_DATE,
        //         update_date,
        //         update_user,
        //         ATTENDANCE_STATUS,
        //         ATTENDANCE_STATUS ATTENDANCE_STATUS_DISPLAY,
        //         case when attendance_Status='P' then 'black'
        //              when attendance_status='A' then 'red'
        //         end the_color
        //         from STUDENT_ATTENDANCE a
        //         where  (offer_no='$offer_no' and '$offer_no' is not null)
        //         and    (attendance_date='$att_date' and '$att_date' is not null)
        //         and    (occurance='$occur' and '$occur' is not null)
        //         and    (student_id='$key' and '$key' is not null)");

        //     dd($query, 'check');
        // }

        foreach ($att_status as $student_id => $attendance_data) {
            $attendance_status = $attendance_data['attendance'];

            DB::table('student_attendance')
                ->where('student_id', $student_id)
                ->where('offer_no', request('offer_no'))
                ->where('attendance_date', request('att_date'))
                ->where('sessions', request('sessions'))
                ->where('occurance', request('occur'))
                ->update([
                    'attendance_status' => $attendance_status,
                ]);
        }
        return redirect()->back()->with('success', ' Updated Successfully');
    }

    public function teacherLoad()
    {
        $offer_type = DB::select("select year a,year b from offer_types order by to_number(substr(year,-4)) desc,sno");

        $emp_id = Auth::user()->emp_id;
        $projects_list = DB::select("select project,project_id from projects
                                    where project_id in (select project_id from table(populate_projects('$emp_id')))
                                    order by project_id");

        $faculty = DB::select("select faculty,faculty_id from faculties
                                where faculty_id in (select faculty_id from table(populate_faculties('$emp_id')))
                                order by faculty_id");

        return view("scheduling.class_monitoring.teacher_load")
            ->with(['offer_type' => $offer_type, 'projects' => $projects_list, 'faculties' => $faculty]);
    }

    public function showTeacherLoad(Request $request)
    {
        $offer_type = $request->input('offer_type');
        $project = $request->input('project');
        $faculty = $request->input('faculty');
        $dept = $request->input('dept');

        $logged_in_user = Auth::user()->emp_id;

        $query = DB::select("select  EMP_ID,sum(Hrs) Hrs,designation,category,teacher as LECTURER
        from teaching_load where  offer_type='$offer_type' and project_id='$project' and faculty_id='$faculty'
        and emp_id in (select emp_id from employees where department_id in (select department_id from table(populate_departments('$logged_in_user')))
        and (department_id='$dept' or '$dept' is null)) group by emp_id,teacher,designation,category order by category,nvl(teacher,'Z')");

        $record = '';
        $last_cat_name = null;
        $total = 0;
        foreach ($query as $row) {

            $current_cat_name = $row->category;

            if ($current_cat_name !== $last_cat_name) {

                $record .= '<thead>
                        <tr>
                            <th>Teacher</th>
                            <th>Designation</th>
                            <th>Hrs</th>
                        </tr>
                    </thead>

                    <tr>
                        <td colspan="3" style="font-weight: 700">Category: ' . $current_cat_name . '</td>
                    </tr>';

                foreach ($query as $rec) {
                    if ($rec->category == $current_cat_name) {
                        $total += $rec->hrs;
                        $record .= '<tr>
                                        <td>' . $rec->lecturer . '</td>
                                        <td>' . $rec->designation . '</td>
                                        <td>' . $rec->hrs . '</td>
                                    </tr>';
                    }
                }
                $record .= '<tr style="background-color: #ccc;">
                                        <td>Total</td>
                                        <td> </td>
                                        <td><strong>' . $total . '</strong></td>
                                    </tr>';
            }

            // Update the last displayed value
            $last_cat_name = $current_cat_name;
        }

        return $record;
    }

    public function addTimeTable(Request $request)
    {
        $offer_no = $request->input('offer_no');
        $offerId = $request->input('offer_id');

        $courseToSearch = DB::select("select
(SELECT COURSE_TITLE FROM COURSES WHERE COURSE_ID=A.course_id)||' ('||section||')' COURSE_Title,
OFFER_NO from COURSE_OFFERING_DETAIL A where offer_id=nvl('$offerId',0) order by semester_id,course_title");

        $item = '';
        foreach ($courseToSearch as $cts) {
            $item .= '<option value="' . $cts->offer_no . '"';
            if ($cts->offer_no == $offer_no) {
                $item .= 'selected';
            } else {
                $item .= '';
            }
            $item .= '>' . $cts->course_title . '</option>';
        }

        $query = DB::select("select offer_no,time,day,room,session_ids,ROWIDTOCHAR(ROWID) as id,'X' as Del
        from course_offering_timetable where offer_no='$offer_no'");

        $result = '<div class="col-md-12" ><div class="table-responsive mt-3">
                        <table id="content" class="table color-table primary-table">
                            <thead>
                                <tr align="center">
                                    <th>Offer No</th>
                                    <th>Time</th>
                                    <th>Day</th>
                                    <th>Room</th>
                                    <th>Session IDs</th>
                                   <th colspan="2">Delete</th>
                                </tr>
                            </thead>
                            <tbody>';

        foreach ($query as $row) {
            $result .= '<tr align="center" class="timetable-row-' . $row->id . '">
                            <td>' . $row->offer_no . '</td>
                            <td class="editable" style="width: 200px;" data-type="text" name="time">' . $row->time . '</td>
                            <td class="selectable" style="width: 150px;" data-type="select" name="day">' . $row->day . '</td>
                            <td class="editable" data-type="text" style="width: 150px;" name="room">' . $row->room . '</td>
                            <td class="editable" data-type="text" style="width: 150px;" name="session_ids">' . $row->session_ids . '</td>
                            <input type="hidden" name="offer_no" class="offer_no" value="' . $row->offer_no . '">
                            <input type="hidden" name="timeTableId" class="timeTableId" value="' . $row->id . '">
                            <td><button type="button" class="btn btn-danger btn-sm deleteTimetable">Delete</button></td>
                        </tr>';
        }

        $result .= '        </tbody>
                        </table>
                    </div>
                    </div>';

        return array($item, $result);
    }


    public function saveTimeTable(Request $request)
    {
        $post['offer_no'] = $request->input('offer_no');
        $post['time'] = $request->input('time');
        $post['day'] = $request->input('day');
        $post['room'] = $request->input('room');
        $post['session_ids'] = $request->input('session');
        // $post['del'] = 'X';

        DB::table('course_offering_timetable')->insert($post);

        $query = DB::select("select offer_no,time,day,room,session_ids,ROWIDTOCHAR(ROWID) as id,'X' as Del
        from course_offering_timetable where offer_no='" . $post['offer_no'] . "'");

        $result = '<div class="col-md-12" ><div class="table-responsive mt-3">
                        <table id="content" class="table color-table primary-table">
                            <thead>
                                <tr align="center">
                                    <th>Offer No</th>
                                    <th>Time</th>
                                    <th>Day</th>
                                    <th>Room</th>
                                    <th>Session IDs</th>
                                   <th colspan="2">Delete</th>
                                </tr>
                            </thead>
                            <tbody>';

        foreach ($query as $row) {
            $result .= '<tr align="center" class="timetable-row-' . $row->id . '">
                            <td>' . $row->offer_no . '</td>
                                    <td class="editable" style="width: 200px;" data-type="text" name="time">' . $row->time . '</td>
                                    <td class="selectable" style="width: 150px;" data-type="select" name="day">' . $row->day . '</td>
                                    <td class="editable" data-type="text" style="width: 150px;" name="room">' . $row->room . '</td>
                                <td class="editable" data-type="text" style="width: 150px;" name="session_ids">' . $row->session_ids . '</td>
                                <input type="hidden"  name="offer_no" class="offer_no" value="' . $row->offer_no . '">
                                <input type="hidden" name="timeTableId" class="timeTableId" value="' . $row->id . '">
                                <td><button type="button" class="btn btn-danger btn-sm deleteTimetable">Delete</button></td>
                        </tr>';
        }


        $result .= '        </tbody>
                        </table>
                    </div>
                    </div>';

        return $result;
    }

    public function deleteAssignedTimetable(Request $request)
    {
        // dd($request->all());
        if (isset($request->id)) {
            $value = $request->id;

            $data = DB::table('course_offering_timetable')->where('ROWID', $value)->delete();
            // dd($data);
            return response()->json();
            // return redirect()->back()->with('success', ' Deleted Successfully');
        }
    }

    public function editAssignedTimetable(Request $request)
    {
        $id = $request->id;
        $field = $request->field;
        $value = $request->value;

        // Validate the field name to prevent SQL injection and ensure the field is allowed to be updated
        $allowedFields = ['time', 'room', 'session_ids', 'day'];

        // dd($field, $allowedFields);
        if (in_array($field, $allowedFields)) {
            // Use query builder to update the specific field in the table
            $updateResult = DB::table('course_offering_timetable')
                ->where('ROWID', $id)
                ->update([$field => $value]);

            // Check if the update was successful
            if ($updateResult) {
                return response()->json(['status' => true, 'success' => ' Deleted Successfully']);
            }
        }

        return response()->json(['success' => false], 404);
    }


    public function examTimeTable()
    {
        $offer_type = DB::select("
    select to_char('Summer-'||to_number(to_char(sysdate,'YYYY')-2)) type1,to_char('Summer-'||to_number(to_char(sysdate,'YYYY')-2)) type2 from dual
    union all
    select to_char('Spring-'||to_number(to_char(sysdate,'YYYY')-2)) type1,to_char('Spring-'||to_number(to_char(sysdate,'YYYY')-2)) type2 from dual
    union all
    select to_char('Fall-'||to_number(to_char(sysdate,'YYYY')-2)) type1,to_char('Fall-'||to_number(to_char(sysdate,'YYYY')-2)) type2 from dual
    union all

    select to_char('Summer-'||to_number(to_char(sysdate,'YYYY')-1)) type1,to_char('Summer-'||to_number(to_char(sysdate,'YYYY')-1)) type2 from dual
    union all
    select to_char('Spring-'||to_number(to_char(sysdate,'YYYY')-1)) type1,to_char('Spring-'||to_number(to_char(sysdate,'YYYY')-1)) type2 from dual
    union all
    select to_char('Fall-'||to_number(to_char(sysdate,'YYYY')-1)) type1,to_char('Fall-'||to_number(to_char(sysdate,'YYYY')-1)) type2 from dual
    union all
    select 'Spring-'||to_char(sysdate,'YYYY') type1,'Spring-'||to_char(sysdate,'YYYY') type2 from dual
    union all
    select 'Summer-'||to_char(sysdate,'YYYY'),'Summer-'||to_char(sysdate,'YYYY') from dual
    union all
    select 'Fall-'||to_char(sysdate,'YYYY'),'Fall-'||to_char(sysdate,'YYYY') from dual
    union all
    select to_char('Spring-'||to_number(to_char(sysdate,'YYYY')+1)),to_char('Spring-'||to_number(to_char(sysdate,'YYYY')+1)) from dual
    union all
    select to_char('Summer-'||to_number(to_char(sysdate,'YYYY')+1)),to_char('Summer-'||to_number(to_char(sysdate,'YYYY')+1)) from dual
    union all
    select to_char('Fall-'||to_number(to_char(sysdate,'YYYY')+1)),to_char('Fall-'||to_number(to_char(sysdate,'YYYY')+1)) from dual");
        $projects = DB::table('projects')->select('*')->where('enable_flag', 'Y')->get();
        $faculties = DB::table('faculties')->select('*')->where('enable_flag', 'Y')->get();

        return view("scheduling.exam_timetable.exam_timetable")->with(['projects' => $projects, 'faculties' => $faculties, 'offer_type' => $offer_type]);
    }


    public function saveExamTimeTable(Request $request)
    {
        $offer_type = DB::select("
        select to_char('Summer-'||to_number(to_char(sysdate,'YYYY')-2)) type1,to_char('Summer-'||to_number(to_char(sysdate,'YYYY')-2)) type2 from dual
        union all
        select to_char('Spring-'||to_number(to_char(sysdate,'YYYY')-2)) type1,to_char('Spring-'||to_number(to_char(sysdate,'YYYY')-2)) type2 from dual
        union all
        select to_char('Fall-'||to_number(to_char(sysdate,'YYYY')-2)) type1,to_char('Fall-'||to_number(to_char(sysdate,'YYYY')-2)) type2 from dual
        union all

        select to_char('Summer-'||to_number(to_char(sysdate,'YYYY')-1)) type1,to_char('Summer-'||to_number(to_char(sysdate,'YYYY')-1)) type2 from dual
        union all
        select to_char('Spring-'||to_number(to_char(sysdate,'YYYY')-1)) type1,to_char('Spring-'||to_number(to_char(sysdate,'YYYY')-1)) type2 from dual
        union all
        select to_char('Fall-'||to_number(to_char(sysdate,'YYYY')-1)) type1,to_char('Fall-'||to_number(to_char(sysdate,'YYYY')-1)) type2 from dual
        union all
        select 'Spring-'||to_char(sysdate,'YYYY') type1,'Spring-'||to_char(sysdate,'YYYY') type2 from dual
        union all
        select 'Summer-'||to_char(sysdate,'YYYY'),'Summer-'||to_char(sysdate,'YYYY') from dual
        union all
        select 'Fall-'||to_char(sysdate,'YYYY'),'Fall-'||to_char(sysdate,'YYYY') from dual
        union all
        select to_char('Spring-'||to_number(to_char(sysdate,'YYYY')+1)),to_char('Spring-'||to_number(to_char(sysdate,'YYYY')+1)) from dual
        union all
        select to_char('Summer-'||to_number(to_char(sysdate,'YYYY')+1)),to_char('Summer-'||to_number(to_char(sysdate,'YYYY')+1)) from dual
        union all
        select to_char('Fall-'||to_number(to_char(sysdate,'YYYY')+1)),to_char('Fall-'||to_number(to_char(sysdate,'YYYY')+1)) from dual");

        $projects = DB::table('projects')->select('*')->where('enable_flag', 'Y')->get();
        $faculties = DB::table('faculties')->select('*')->where('enable_flag', 'Y')->get();

        //Selected Values
        $offer_types = $request->input('offer_type');
        $project = $request->input('project');
        $faculty = $request->input('faculty');

        $labAttendance = DB::select("select emp.emp_id, cod.OFFER_NO, c.course_code, c.COURSE_TITLE, c.course_id,
            emp.emp_name,
            c.thy_or_lab, cod.section, 'Download' as Download
        from course_offering_detail cod, courses c, employees emp
        where   offer_id in (
        select offer_id from course_offering
        where OFFER_TYPE = '$offer_types' and project_id = '$project'
        and program_id in (select program_id from programs where faculty_id = '$faculty'
                                and PROGRAM_STATUS = 'Active')
        )
        and c.COURSE_ID = cod.COURSE_ID and cod.emp_id = emp.emp_id
        and c.thy_or_lab = 'Lab' order by c.COURSE_TITLE");

        $perPage = 10; // Number of items per page
        $page = request()->get('page', 1); // Get the current page number from the query string

        $labAttendancePaginated = new LengthAwarePaginator(
            array_slice($labAttendance, ($page - 1) * $perPage, $perPage, true),
            count($labAttendance),
            $perPage,
            $page,
            ['path' => url()->current()]
        );

        $examTimetable = DB::select("select ROWIDTOCHAR(ROWID) id,
        EXAM_ID,
        EXAM_TYPE,
        PROJECT_ID,
        FACULTY_ID,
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
        from EXAMTIMETABLE_HEADER a where project_id='$project' and faculty_id='$faculty'
        and offer_type='$offer_types' order by exam_id desc");

        $offerIds = DB::select("select offer_id,
        offer_type,
        REG_START_DATE,
        REG_END_DATE,
        EVALUATION_DATE,
        ACTIVITY_END_DATE,
        project_id,
        (select project from projects where project_id=a.project_id) Project,
        program_id,
        (select program_name from programs where program_id=a.program_id) program from course_offering a where project_id='$project'
        and program_id in (select program_id from programs where faculty_id='$faculty') and offer_type='$offer_types'
        order by offer_id
        ");

        return view("scheduling.exam_timetable.exam_timetable")->with([
            'projects' => $projects,
            'faculties' => $faculties,
            'offer_type' => $offer_type,
            'labAttendance' => $labAttendancePaginated,
            'examTimetable' => $examTimetable,
            'offerIds' => $offerIds,
            'project' => $project,
            'faculty' => $faculty,
            'offer_types' => $offer_types
        ]);
    }


    public function labAttendance(Request $request)
    {
        $offer_types = $request->input('offer_types');
        $project = $request->input('project_id');
        $faculty = $request->input('faculty_id');

        $faculties = DB::table('faculties')->select('faculty')->where('faculty_id', $faculty)->first();

        $labAttendance = DB::select("select emp.emp_id, cod.OFFER_NO, c.course_code, c.COURSE_TITLE, c.course_id,
        emp.emp_name,c.thy_or_lab, cod.section
        from course_offering_detail cod, courses c, employees emp
        where offer_id in (
        select offer_id from course_offering where OFFER_TYPE = '$offer_types' and project_id = '$project'
        and program_id in (select program_id from programs where faculty_id = '$faculty' and PROGRAM_STATUS = 'Active')
        )
        and   c.COURSE_ID = cod.COURSE_ID and cod.emp_id = emp.emp_id and c.thy_or_lab = 'Lab' order by c.COURSE_TITLE");

        // set document information
        PDF::SetAuthor('HAMDARD UNIVERSITY');
        PDF::SetTitle('Lab Instructor Detail ' . $offer_types);
        PDF::SetSubject('Employee Profile');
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
        PDF::Text(2, 3, "Date: " . date('d-M-y'));

        $logo = public_path("/assets/images/hu_emp_profile.jpg");

        PDF::Image($logo, 45, 1, 15, 15, 'JPG', '', 'T', false, 0, '', false, false, 0, false, false, false);

        // get the current page break margin
        $bMargin = PDF::getBreakMargin();

        $auto_page_break = PDF::getAutoPageBreak();

        PDF::SetAutoPageBreak(false, 0);

        $img_file = public_path("/assets/images/logo-hu-20.jpg");

        //PDF::Image($img_file, 25, 70, 150, 150, 'PNG', '', 'T', false, 300, '', false, false, 0);
        PDF::Image($img_file, 18, 90, 170, 170, '', '', 'T', false, 0, '', false, false, 0, false, false, false);

        PDF::SetAutoPageBreak($auto_page_break, $bMargin);

        PDF::setPageMark();

        PDF::SetFont('helvetica', 'B', 23);
        PDF::Text(58, 3, "HAMDARD UNIVERSITY");

        PDF::SetFont('helvetica', '', 10);
        PDF::Text(68, 13, $faculties->faculty);


        PDF::SetFont('helvetica', '', 10);
        PDF::Text(80, 18, "Lab Instructor Detail " . $offer_types);

        $designation = '';

        $designation = '<table border="1" cellpadding="3">
    <tr style="font-size: 10px;">
     <td><strong>Emp Id</strong></td>
      <td><strong>Offer No</strong></td>
      <td><strong>Course Code</strong></td>
      <td><strong>Course Title</strong></td>
      <td><strong>Course Id</strong></td>
      <td><strong>Emp Name</strong></td>
      <td><strong>Thy Or Lab</strong></td>
      <td><strong>Section</strong></td>
      </tr>';

        foreach ($labAttendance as $od) {

            $designation .= '<tr style="font-size: 10px;">
                                <td>' . $od->emp_id . '</td>
                                <td>' . $od->offer_no . '</td>
                                <td>' . $od->course_code . '</td>
                                <td>' . $od->course_title . '</td>
                                <td>' . $od->course_id . '</td>
                                <td>' . $od->emp_name . '</td>
                                <td>' . $od->thy_or_lab . '</td>
                                <td>' . $od->section . '</td>
                            </tr>';
        }

        $designation .= '</table>';


        PDF::writeHTMLCell(200, 85, 5, 25, $designation, 0, 0, 0, true, '', true);
        //PDF::writeHTMLCell($w, $h, $x, $y, $html='', $border=0, $ln=0, $fill=0, $reseth=true, $align='', $autopadding=true)

        // ---------------------------------------------------------

        //Close and output PDF document
        PDF::Output('Lab Instructor Detail ' . $offer_types . '.pdf', 'I');

        //============================================================+
        // END OF FILE
        //============================================================+
    }


    public function labStudentAttendance(Request $request)
    {
        $emp_id = $request->id;
        $offer_no = $request->offer_no;
        $course_id = $request->course_id;


        $labStudentAttendance = DB::select("SELECT   (SELECT faculty
            FROM faculties
           WHERE faculty_id =
                    (SELECT faculty_id
                       FROM programs
                      WHERE program_id =
                                       (SELECT program_id
                                          FROM course_offering
                                         WHERE offer_id = a.offer_id)))
                                                                      faculty,
         (SELECT DECODE (thy_or_lab,
                         'Lab', 'Practical',
                         thy_or_lab
                        )
            FROM courses
           WHERE course_id = a.course_id) course_type,
         (SELECT offer_type
            FROM course_offering
           WHERE offer_id = a.offer_id) offer_type,
         (SELECT emp_name
            FROM employees
           WHERE emp_id = a.emp_id) emp_name,
         (SELECT course_title
            FROM courses
           WHERE course_id = a.course_id) course,
         (SELECT program_short_name
            FROM programs
           WHERE program_id = (SELECT program_id
                                 FROM course_offering
                                WHERE offer_id = a.offer_id)) program_name,
         student_id, (SELECT student_name
                        FROM students_enrollment
                       WHERE student_id = a.student_id) student_name,
         (SELECT gr_no
            FROM students_enrollment
           WHERE student_id = a.student_id) grno, course_id, offer_no,
            CEIL ((SELECT (  100
                           -   (  COUNT (DECODE (attendance_status,
                                                 'A', 1,
                                                 NULL
                                                )
                                        )
                                / COUNT (attendance_status)
                               )
                             * 100
                          )
                     FROM student_attendance
                    WHERE student_id = a.student_id
                      AND offer_no = a.offer_no
                      AND emp_id = a.emp_id
                      AND course_id = a.course_id)
                 )
         || '%' AS per,
         NULL AS practical_signature, NULL AS viva_signature
    FROM student_attendance a
   WHERE emp_id = '$emp_id' AND offer_no = '$offer_no'
         AND course_id = '$course_id'
GROUP BY emp_id, student_id, course_id, offer_no, a.offer_id
ORDER BY student_id");


        // set document information
        PDF::SetAuthor('HAMDARD UNIVERSITY');
        PDF::SetTitle('Attendance Sheet - ' . $labStudentAttendance[0]->course_type . ' ' . $labStudentAttendance[0]->offer_type);
        PDF::SetSubject('Employee Profile');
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

        // ---------------------------------------------------------

        // set font
        //PDF::SetFont('times', 20);


        // add a page
        PDF::AddPage();
        //PDF::writeHTML();

        // set some text to print


        $image = public_path("/hr_emp_official_image/avatar.png");

        $img_base64_encoded = 'data:image/png;base64,' . base64_encode(file_get_contents($image));
        $imageContent = file_get_contents($img_base64_encoded);
        $path = tempnam(sys_get_temp_dir(), 'prefix');

        file_put_contents($path, $imageContent);

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(2, 3, "Date: " . date('d-M-y'));


        $logo = public_path("/assets/images/hu_emp_profile.jpg");


        PDF::Image($logo, 45, 1, 15, 15, 'JPG', '', 'T', false, 0, '', false, false, 0, false, false, false);

        // get the current page break margin
        $bMargin = PDF::getBreakMargin();

        $auto_page_break = PDF::getAutoPageBreak();

        PDF::SetAutoPageBreak(true, 0);


        $img_file = public_path("/assets/images/logo-hu-20.jpg");

        //PDF::Image($img_file, 25, 70, 150, 150, 'PNG', '', 'T', false, 300, '', false, false, 0);
        PDF::Image($img_file, 18, 90, 170, 170, '', '', 'T', false, 0, '', false, false, 0, false, false, false);

        PDF::SetAutoPageBreak($auto_page_break, $bMargin);

        PDF::setPageMark();


        PDF::SetFont('helvetica', 'B', 23);
        PDF::Text(58, 3, "HAMDARD UNIVERSITY");


        PDF::SetFont('helvetica', '', 10);
        PDF::Text(68, 13, $labStudentAttendance[0]->faculty);


        PDF::SetFont('helvetica', '', 10);
        PDF::Text(75, 18, 'Attendance Sheet - ' . $labStudentAttendance[0]->course_type . ' ' . $labStudentAttendance[0]->offer_type);


        PDF::SetFont('helvetica', 'B', 9);
        PDF::Text(5, 25, 'Instructor:');


        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(25, 25, $labStudentAttendance[0]->emp_name);


        PDF::SetFont('helvetica', 'B', 9);
        PDF::Text(5, 30, 'Course:');


        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(25, 30, $labStudentAttendance[0]->course);


        PDF::SetFont('helvetica', 'B', 9);
        PDF::Text(5, 35, 'Program:');


        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(25, 35, $labStudentAttendance[0]->program_name);


        PDF::SetFont('helvetica', 'B', 9);
        PDF::Text(5, 40, 'Offer No:');


        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(25, 40, $labStudentAttendance[0]->offer_no);

        $section = '';
        $autoHeight = '';

        $section = '<table border="1" cellpadding="3">
<tr style="text-align: center">
<td colspan="5"></td>
<td style="background-color: lightgrey"><strong>Practical Date</strong></td>
<td style="background-color: lightgrey"><strong>Viva Date</strong></td>
</tr>
    <tr style="font-size: 10px; background-color: darkgray; text-align: center">
     <td width="5%"><strong>S.No.</strong></td>
      <td width="10%"><strong>Student Id</strong></td>
      <td width="40%"><strong>Student Name</strong></td>
      <td width="7%"><strong>Grno</strong></td>
      <td width="9.4%"><strong>Attnd%</strong></td>
      <td width="14.3%"><strong>Practical Signature</strong></td>
      <td width="14.3%"><strong>Viva Signature</strong></td>
      </tr>';

        $i = 1;
        foreach ($labStudentAttendance as $key => $od) {
            $autoHeight = $i + 20;
            $section .= '<tr style="font-size: 10px; text-align: center">
                                <td>' . $i . '</td>
                                <td>' . $od->student_id . '</td>
                                <td>' . $od->student_name . '</td>
                                <td>' . $od->grno . '</td>
                                <td>' . $od->per . '</td>
                                <td>' . $od->practical_signature . '</td>
                                <td>' . $od->viva_signature . '</td>
                            </tr>';
            $i++;
        }

        $section .= '</table>';

        if ($autoHeight > 3) {
            $newCount = 200 + $autoHeight;
        } else {
            $newCount = 200;
        }

        PDF::writeHTMLCell(200, 85, 5, 45, $section, 0, 0, 0, true, '', true);
        //PDF::writeHTMLCell($w, $h, $x, $y, $html='', $border=0, $ln=0, $fill=0, $reseth=true, $align='', $autopadding=true)


        PDF::SetFont('helvetica', 'B', 9);
        PDF::Text(20, $autoHeight, 'Practical');


        PDF::SetFont('helvetica', 'B', 9);
        PDF::Text(170, $autoHeight, 'Viva');


        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(10, 257, 'Total Present:');

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(30, 257, '_________');


        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(155, 257, 'Total Present:');

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(175, 257, '_________');


        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(10, 265, 'Total Absent:');

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(30, 265, '_________');


        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(155, 265, 'Total Absent:');

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(175, 265, '_________');

        // ---------------------------------------------------------

        //Close and output PDF document
        PDF::Output('Attendance Sheet - ' . $labStudentAttendance[0]->course_type . ' ' . $labStudentAttendance[0]->offer_type . '.pdf', 'I');

        //============================================================+
        // END OF FILE
        //============================================================+
    }

    public function editExamTimeTable(Request $request)
    {
        $exam_id = $request->exam_id;

        $getExam = DB::table("EXAMTIMETABLE_HEADER")->select('*')->where('exam_id', $exam_id)->first();

        return view("scheduling.exam_timetable.edit_exam_timetable")->with(['getExam' => $getExam]);
    }


    public function updateExamTimeTable(Request $request)
    {
        $post['EXAM_ID'] = $request->input('exam_id');
        $post['EXAM_TYPE'] = $request->input('exam_type');
        $post['NO_OF_SESSIONS'] = $request->input('no_of_sessions');
        $post['TOTAL_SEATS'] = $request->input('total_seats');
        $post['STATUS_FOR_STUDENT'] = $request->input('status_for_student');

        DB::table('EXAMTIMETABLE_HEADER')
            ->where('EXAM_ID', $post['EXAM_ID'])  // find your user by their email
            ->limit(1)  // optional - to ensure only one record is updated.
            ->update($post);

        return redirect('/edit/' . $post['EXAM_ID'])->with('status', 'Record updated successfully');
    }


    public function editSpecificExam(Request $request)
    {
        $exam_id = $request->exam_id;

        $specificExam = DB::select("select ROWIDTOCHAR(ROWID) id,
        EXAM_ID,
        SESSION_NO,
        OFFER_NO,
        COURSE_ID,
        COURSE_TITLE,
        EXAM_DATE,
        ENTRY_USER,
        EXAM_TIME,
        PROGRAM_ID,
        EMP_ID,
        ROOM_NO,
        (select cod.SECTION from COURSE_OFFERING_DETAIL cod where cod.OFFER_NO = A.OFFER_NO) Section,
        (select mcc.CLASS_CODE from main_class_codes mcc where mcc.CLASS_CODE_ID in (select cod.CLASS_CODE_ID
        from COURSE_OFFERING_DETAIL cod where cod.OFFER_NO = A.OFFER_NO) and mcc.SEMESTER_ID in (select cod.SEMESTER_ID
        from COURSE_OFFERING_DETAIL cod where cod.OFFER_NO = A.OFFER_NO)) Offer_Batch
        from EXAMTIMETABLE A WHERE A.EXAM_ID='$exam_id' order by SESSION_NO");

        return view("scheduling.exam_timetable.specific_exam_timetable")->with(['specificExam' => $specificExam]);
    }


    public function viewSpecificExam(Request $request)
    {
        $row_id = $request->row_id;

        $viewSpecificExam = DB::select("select ROWIDTOCHAR(ROWID) id,
        EXAM_ID,
        SESSION_NO,
        OFFER_NO,
        COURSE_ID,
        COURSE_TITLE,
        EXAM_DATE,
        ENTRY_USER,
        EXAM_TIME,
        PROGRAM_ID,
        EMP_ID,
        ROOM_NO,
        (select cod.SECTION from COURSE_OFFERING_DETAIL cod where cod.OFFER_NO = A.OFFER_NO) Section,
        (select mcc.CLASS_CODE from main_class_codes mcc
        where mcc.CLASS_CODE_ID in (select cod.CLASS_CODE_ID from COURSE_OFFERING_DETAIL cod where cod.OFFER_NO = A.OFFER_NO)
        and mcc.SEMESTER_ID in (select cod.SEMESTER_ID from COURSE_OFFERING_DETAIL cod where cod.OFFER_NO = A.OFFER_NO)) Offer_Batch
        from EXAMTIMETABLE A WHERE rowid='$row_id' order by SESSION_NO");

        return view("scheduling.exam_timetable.view_specific_exam_timetable")->with(['viewSpecificExam' => $viewSpecificExam[0]]);
    }


    public function updateSpecificExam(Request $request)
    {
        $row_id = $request->input('row_id');
        $post['SESSION_NO'] = $request->input('session_no');
        $post['OFFER_NO'] = $request->input('offer_no');
        $post['COURSE_ID'] = $request->input('course_id');
        $post['COURSE_TITLE'] = $request->input('course_title');
        $post['EXAM_DATE'] = $request->input('exam_date');
        $post['EXAM_TIME'] = $request->input('exam_time');
        $post['EMP_ID'] = $request->input('emp_id');
        $post['ROOM_NO'] = $request->input('room_no');

        DB::table('EXAMTIMETABLE')
            ->where('rowid', $row_id)  // find your user by their email
            ->limit(1)  // optional - to ensure only one record is updated.
            ->update($post);

        return redirect('/view/specific/exam/' . $row_id)->with('status', 'Record updated successfully');
    }


    public function examDate(Request $request)
    {
        $exam_id = $request->exam_id;

        $getExamDate = DB::table("EXAMTIMETABLE")
            ->select('*')
            ->where('exam_id', $exam_id)
            ->orderBy('session_no', 'ASC')
            ->get();

        $moreThanOne = DB::select("select exam_date,exam_id,
        (select count(distinct student_id) from student_course_Reg_report
        where offer_no in (select offer_no from examtimetable where exam_id=a.exam_id and exam_date=a.exam_Date)
        ) as Total_Stds,

        (select count(student_id) from student_course_Reg_report
        where offer_no in (select offer_no from examtimetable where exam_id=a.exam_id and exam_date=a.exam_Date)
        )
        -
        (select count(distinct student_id) from student_course_Reg_report
        where offer_no in (select offer_no from examtimetable where exam_id=a.exam_id and exam_date=a.exam_Date)
        having count(distinct student_id)>=2
        ) as Two_Papers_In_Day

        from examtimetable a
        where exam_id='$exam_id'
        group by exam_id,exam_date
        order by exam_date,exam_id");

        return view("scheduling.exam_timetable.edit_exam_date")->with(['getExamDate' => $getExamDate, 'moreThanOne' => $moreThanOne]);
    }


    public function roomPlan(Request $request)
    {
        $exam_id = $request->exam_id;

        $getExamDate = DB::table("EXAMTIMETABLE")
            ->select('*')
            ->where('exam_id', $exam_id)
            ->orderBy('session_no', 'ASC')
            ->get();

        return view("scheduling.exam_timetable.room_plan")->with(['getExamDate' => $getExamDate]);
    }


    public function remainingOfferNo(Request $request)
    {

        $session_no = $request->input('session_no');
        $exam_id = $request->input('exam_id');

        $resultCurrent = '';
        $resultRoomPlan = '';
        $array = '';

        $remainingOfferNo = DB::select("select
        OFFER_NO,
        SESSION_nO,
        COURSE_ID,
        COURSE_TITLE,
        (select count(*) from student_course_Reg_report  where offer_no=a.offer_no) Reg_Stds,
        (select count(*) from student_course_Reg_report  where offer_no=a.offer_no and student_exam_room is null) Rem_Stds
        from EXAMTIMETABLE a
        where exam_id='$exam_id'
        and session_no='$session_no'
        and (select count(*) from student_course_Reg_report  where offer_no=a.offer_no and student_exam_room is null)>0
        order by course_title,offer_no");

        foreach ($remainingOfferNo as $ron) {
            $resultCurrent .= '<tr>
                                    <td>' . $ron->session_no . '</td>
                                    <td>' . $ron->offer_no . '</td>
                                    <td>' . $ron->course_title . '</td>
                                    <td>' . $ron->reg_stds . '</td>
                                    <td>' . $ron->rem_stds . '</td>
                                </tr>';
        }

        $alreadyRoomPlan = DB::select("select
        a.OFFER_NO,
        a.SESSION_nO,
        a.COURSE_ID,
        a.COURSE_TITLE,
        b.student_exam_room,
        count(*) Total_Stds,
        'Reset Room' as Reset_Room
        from EXAMTIMETABLE a,student_course_reg_report b
        where a.offer_no=b.offer_no
        and  a.exam_id='$exam_id'
        and  a.session_no='$session_no'
        and  b.student_exam_room is not null
        group by a.offer_no,a.session_no,a.course_id,a.course_title,b.student_exam_room
        order by student_exam_room,a.course_title,a.offer_no");

        foreach ($alreadyRoomPlan as $arp) {
            $resultRoomPlan .= '<tr>
                                    <td>' . $arp->session_no . '</td>
                                    <td>' . $arp->offer_no . '</td>
                                    <td>' . $arp->course_title . '</td>
                                    <td>' . $arp->total_stds . '</td>
                                    <td>' . $arp->reset_room . '</td>
                                </tr>';
        }

        $array = array(
            "resultCurrent" => $resultCurrent,
            "resultRoomPlan" => $resultRoomPlan,
            "studentExamRoom" => $alreadyRoomPlan[0]->student_exam_room
        );

        return $array;
    }


    public function examBatchReport(Request $request)
    {
        $offer_id = $request->offer_id;

        return view("scheduling.exam_timetable.exam_batch_report")->with(['offer_id' => $offer_id]);
    }


    public function examBatches(Request $request)
    {
        $offer_id = $request->input('offer_id');

        $batches = DB::select("select class_code_id,
        (select class_code from main_class_codes where class_code_id=a.class_code_id) as Class_Code,
        count(distinct student_id) as Reg_Stds from student_course_reg_report a where base_offer_id='$offer_id'
        group by class_code_id order by class_code_id");

        $records = '';

        foreach ($batches as $bch) {
            $records  .= '<tr>
                    <td>' . $bch->class_code_id . '</td>
                    <td>' . $bch->class_code . '</td>
                    <td>' . $bch->reg_stds . '</td>
                </tr>';
        }

        return $records;
    }


    public function examAttendanceSheetWithPicture(Request $request)
    {
        $session_no = $request->input('session_no');
        $exam_id = $request->input('exam_id');
        $project_id = $request->input('project_id');
        $faculty_id = $request->input('faculty_id');
        $offer_type = $request->input('offer_type');
        $with_picture = 1;

        $project = DB::table('projects')->select('*')->where('project_id', $project_id)->first();

        $examTimeTableQuery = DB::select("SELECT et.exam_id, et.session_no, et.offer_no, et.course_id, et.course_title, et.exam_date, et.entry_user, et.exam_time, et.program_id, et.emp_id, et.admitcard_flag,
    (SELECT NVL(MAX(student_exam_Room), '-') FROM student_course_registeration WHERE offer_no = et.offer_no) AS room
FROM examtimetable et WHERE et.exam_id = '$exam_id' AND et.session_no = '$session_no'");

        $section = '';

        foreach ($examTimeTableQuery as $index =>  $item) {

            $examTimeTableSchedule = DB::select("select ROWIDTOCHAR(ROWID) id,
            EXAM_ID,
            EXAM_TYPE,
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

            $section .= '<div class="header">HAMDARD UNIVERSITY</div>
            <div class="header">' . $project->project . '</div>
            <div class="header">' . $examTimeTableSchedule[0]->faculty . '</div>
            <div class="header">Attendance Sheet - ' . $examTimeTableSchedule[0]->exam_type . '</div>';

            $courseCode = DB::select("select emp.emp_id, cod.OFFER_NO, c.course_code, c.COURSE_TITLE, c.course_id,
            emp.emp_name, c.thy_or_lab, cod.section
            from course_offering_detail cod, courses c, employees emp
            where   offer_id in (
            select offer_id from course_offering where OFFER_TYPE = '$offer_type'
            and project_id = '$project_id'
            and program_id in (select program_id from programs where faculty_id = '$faculty_id'
            and PROGRAM_STATUS = 'Active')
            )
            and   c.COURSE_ID = cod.COURSE_ID
            and cod.emp_id = emp.emp_id
            and offer_no='$item->offer_no'");

            // set some text to print
            if ($item->exam_date != '') {
                $exam_date = date('d-M-Y', strtotime($item->exam_date));
            } else {
                $exam_date = '';
            }

            $studentWithPictures = DB::select("select student_id,
                (select student_name from students_enrollment where student_id=a.student_id) as student_name,
            b.exam_date Exam_Date,
            b.exam_time  Exam_Time,
            (select nvl(student_exam_Room,'-') from student_course_registeration where student_id=a.student_id and offer_no=a.offer_no) as   Room_No,
            a.course_id,
            b.course_title,
            a.emp_id,
            a.offer_no,
            a.offer_id,
            case
                when '$with_picture' in (1,3) then
                        (select pic from students_pictures where student_id=a.student_id)
                else null
            end as picture from student_plus_teacher_schedule a,examtimetable b
            where a.offer_no=b.offer_no
            and b.exam_id='$item->exam_id'
            and b.session_no='$item->session_no'
            and ( a.offer_no='$item->offer_no' or nvl('$item->offer_no',0)=0)
            order by student_name asc");

            $section .= '<table style="font-size: 12px;">
                            <tr>
                                <td style="border: none; font-weight: bold">Subject:</td>
                                <td style="border: none;" colspan="5">' . $courseCode[0]->course_code . ' ' . $courseCode[0]->course_title . '</td>
                                <td style="border: none; font-weight: bold">Program:</td>
                                <td style="border: none;">program name</td>
                            </tr>
                            <tr>
                                <td style="border: none; font-weight: bold">Lecturer:</td>
                                <td style="border: none;">' . $courseCode[0]->emp_name . '</td>

                                <td style="border: none; font-weight: bold">Room:</td>
                                <td style="border: none;">' . $item->room . '</td>

                                <td style="border: none; font-weight: bold">Date:</td>
                                <td style="border: none;">' . $exam_date . '</td>

                                <td style="border: none; font-weight: bold">Time:</td>
                                <td style="border: none;">' . $item->exam_time . '</td>
                            </tr>
                        </table>';

            $section .= '<table border="1" cellpadding="3">
    <tr style="font-size: 12px; background-color: darkgray;">
     <td width="5%"><strong>S.No.</strong></td>
      <td width="13%"><strong>Student Id</strong></td>
      <td width="30%"><strong>Student Name</strong></td>
      <td width="7%"><strong>Grno</strong></td>
      <td width="10%"><strong>Answer Sheet No</strong></td>
      <td width="10%"><strong>B Copies No(s)</strong></td>
      <td width="25%"><strong>Student Signature</strong></td>
      </tr>';

            $i = 1;
            foreach ($studentWithPictures as $key => $od) {

                if (!empty($od->picture)) {
                    $image = 'data:image/jpeg;base64,' . base64_encode($od->picture);
                } else {
                    $image = public_path('/assets/images/avatar.png'); // Fallback image
                }

                $section .= '<tr style="font-size: 12px; text-align: center;">
                                <td>' . $i . '</td>
                                <td>' . $od->student_id . '</td>
                                <td style="text-align: left">' . $od->student_name . '</td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td style="text-align: right">
                                    <img src="' . $image . '" width="60" height="60">
                                </td>
                            </tr>';
                $i++;
            }

            $section .= '</table>';

            $section .= '<table class="footer" style="font-size: 12px">
    <tr>
        <td style="border: none;">_____________________</td>
        <td style="border: none;">_____________________</td>
        <td style="border: none;">_____________________</td>
        <td style="border: none;">Present_____________</td>
    </tr>
    <tr>
        <td style="border: none;">Invigilator`s Name & Sign</td>
        <td style="border: none;">Supporting Staff`s Name & Sign</td>
        <td style="border: none;">Chief Invigilator`s Name & Sign</td>
        <td style="border: none;">Absent_____________</td>
    </tr>
</table><div style="page-break-inside:avoid;page-break-after:always"></div>';
        } //Foreach

        $data = [
            'section' => $section
        ];
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('examination.templates.exam_attendance_with_picture', $data)->setPaper('a4', 'portrait');
        return $pdf->stream('exam_attendance_with_picture.pdf');
    }


    public function examAttendanceSheetWithoutPicture(Request $request)
    {
        $session_no = $request->input('session_no');
        $exam_id = $request->input('exam_id');
        $project_id = $request->input('project_id');
        $faculty_id = $request->input('faculty_id');
        $offer_type = $request->input('offer_type');
        $with_picture = 2;

        $project = DB::table('projects')->select('*')->where('project_id', $project_id)->first();

        $examTimeTableQuery = DB::select("SELECT et.exam_id, et.session_no, et.offer_no, et.course_id, et.course_title, et.exam_date, et.entry_user, et.exam_time, et.program_id, et.emp_id, et.admitcard_flag,
        (SELECT NVL(MAX(student_exam_Room), '-') FROM student_course_registeration WHERE offer_no = et.offer_no) AS room
        FROM examtimetable et WHERE et.exam_id = '$exam_id' AND et.session_no = '$session_no'");

        foreach ($examTimeTableQuery as $item) {

            $examTimeTableSchedule = DB::select("select ROWIDTOCHAR(ROWID) id,
            EXAM_ID,
            EXAM_TYPE,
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

            $courseCode = DB::select("select emp.emp_id, cod.OFFER_NO, c.course_code, c.COURSE_TITLE, c.course_id,
            emp.emp_name, c.thy_or_lab, cod.section from course_offering_detail cod, courses c, employees emp
        where   offer_id in (
        select offer_id from course_offering where OFFER_TYPE = '$offer_type'
        and project_id = '$project_id' and program_id in (select program_id from programs where faculty_id = '$faculty_id' and PROGRAM_STATUS = 'Active')
        )
        and   c.COURSE_ID = cod.COURSE_ID and cod.emp_id = emp.emp_id and offer_no='$item->offer_no'");

            // set document information
            PDF::SetAuthor('HAMDARD UNIVERSITY');
            PDF::SetTitle('Attendance Sheet - ' . $examTimeTableSchedule[0]->exam_type);
            PDF::SetSubject('Employee Profile');
            PDF::SetKeywords('TCPDF, PDF, example, test, guide');

            // remove default header/footer
            PDF::setPrintHeader(false);
            PDF::setPrintFooter(false);

            // set default monospaced font
            // PDF::SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

            // set margins
            PDF::SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);

            // set auto page breaks
            PDF::SetAutoPageBreak(FALSE, PDF_MARGIN_BOTTOM);

            // set image scale factor
            PDF::setImageScale(PDF_IMAGE_SCALE_RATIO);

            // ---------------------------------------------------------

            // set font
            //PDF::SetFont('times', 20);

            // add a page
            PDF::AddPage();

            // set some text to print
            if ($item->exam_date != '') {
                $exam_date = date('d-M-Y', strtotime($item->exam_date));
            } else {
                $exam_date = '';
            }

            PDF::SetFont('helvetica', 'R', 9);
            PDF::Text(2, 3, "Date: " . date('d-M-y'));

            $logo = public_path("/assets/images/hu_emp_profile.jpg");

            PDF::Image($logo, 45, 1, 15, 15, 'JPG', '', 'T', false, 0, '', false, false, 0, false, false, false);

            // get the current page break margin
            $bMargin = PDF::getBreakMargin();

            $auto_page_break = PDF::getAutoPageBreak();

            PDF::SetAutoPageBreak(true, 10);

            $img_file = public_path("/assets/images/logo-hu-20.jpg");

            //PDF::Image($img_file, 25, 70, 150, 150, 'PNG', '', 'T', false, 300, '', false, false, 0);
            PDF::Image($img_file, 18, 90, 170, 170, '', '', 'T', false, 0, '', false, false, 0, false, false, false);

            PDF::SetAutoPageBreak($auto_page_break, $bMargin);

            PDF::setPageMark();

            PDF::SetFont('helvetica', 'B', 23);
            PDF::Text(58, 3, "HAMDARD UNIVERSITY");

            PDF::SetFont('helvetica', '', 10);
            PDF::Text(68, 13, $examTimeTableSchedule[0]->faculty);

            PDF::SetFont('helvetica', '', 10);
            PDF::Text(75, 18, 'Attendance Sheet - ' . $examTimeTableSchedule[0]->exam_type);

            PDF::SetFont('helvetica', 'B', 9);
            PDF::Text(5, 25, 'Lecturer:');

            PDF::SetFont('helvetica', 'R', 9);
            PDF::Text(25, 25, $courseCode[0]->emp_name);

            PDF::SetFont('helvetica', 'B', 9);
            PDF::Text(5, 30, 'Subject:');

            PDF::SetFont('helvetica', 'R', 9);
            PDF::Text(25, 30, $courseCode[0]->course_code . ' ' . $courseCode[0]->course_title);

            PDF::SetFont('helvetica', 'B', 9);
            PDF::Text(5, 35, 'Program:');

            PDF::SetFont('helvetica', 'R', 9);
            PDF::Text(25, 35, 'program name');

            PDF::SetFont('helvetica', 'B', 9);
            PDF::Text(5, 40, 'Offer No:');

            PDF::SetFont('helvetica', 'R', 9);
            PDF::Text(25, 40, $courseCode[0]->offer_no);

            PDF::SetFont('helvetica', 'B', 9);
            PDF::Text(150, 25, 'Room:');

            PDF::SetFont('helvetica', 'R', 9);
            PDF::Text(170, 25, $item->room);

            PDF::SetFont('helvetica', 'B', 9);
            PDF::Text(150, 30, 'Date:');

            PDF::SetFont('helvetica', 'R', 9);
            PDF::Text(170, 30, $exam_date);

            PDF::SetFont('helvetica', 'B', 9);
            PDF::Text(150, 35, 'Time:');

            PDF::SetFont('helvetica', 'R', 9);
            PDF::Text(170, 35, $item->exam_time);

            PDF::SetFont('helvetica', 'B', 9);
            PDF::Text(150, 40, 'Campus:');

            PDF::SetFont('helvetica', 'R', 9);
            PDF::Text(170, 40, $project->project);

            $studentWithPictures = DB::select("select student_id,
                (select student_name from students_enrollment where student_id=a.student_id) as student_name,
            b.exam_date Exam_Date,
            b.exam_time  Exam_Time,
            (select nvl(student_exam_Room,'-') from student_course_registeration where student_id=a.student_id and offer_no=a.offer_no) as   Room_No,
            a.course_id,
            b.course_title,
            a.emp_id,
            a.offer_no,
            a.offer_id,
            case
                when '$with_picture' in (1,3) then
                        (select pic from students_pictures where student_id=a.student_id)
                else null
            end as picture
            from student_plus_teacher_schedule a,examtimetable b
            where a.offer_no=b.offer_no
            and     b.exam_id='$item->exam_id'
            and    b.session_no='$item->session_no'
            and     ( a.offer_no='$item->offer_no' or nvl('$item->offer_no',0)=0)
            order by student_name asc");

            $section = '';
            $autoHeight = '';

            $section = '<table border="1" cellpadding="3">
            <tr style="font-size: 12px; background-color: darkgray;">
            <td width="5%"><strong>S.No.</strong></td>
            <td width="10%"><strong>Student Id</strong></td>
            <td width="30%"><strong>Student Name</strong></td>
            <td width="7%"><strong>Grno</strong></td>
            <td width="13%"><strong>Answer Sheet No</strong></td>
            <td width="14.3%"><strong>B Copies No(s)</strong></td>
            <td width="20%"><strong>Student Signature</strong></td>
            </tr>';

            $i = 1;

            foreach ($studentWithPictures as $key => $od) {
                $autoHeight = $i + 20;
                $section .= '<tr style="font-size: 12px; text-align: center">
                                <td>' . $i . '</td>
                                <td>' . $od->student_id . '</td>
                                <td>' . $od->student_name . '</td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                            </tr>';
                $i++;
            }

            $section .= '</table>';

            if ($autoHeight > 3) {
                $newCount = 200 + $autoHeight;
            } else {
                $newCount = 200;
            }

            PDF::writeHTMLCell(200, 85, 5, 45, $section, 0, 0, 0, true, '', true);
            //PDF::writeHTMLCell($w, $h, $x, $y, $html='', $border=0, $ln=0, $fill=0, $reseth=true, $align='', $autopadding=true)

            PDF::SetFont('helvetica', 'R', 9);
            PDF::Text(170, 250, 'Present:');

            PDF::SetFont('helvetica', 'R', 9);
            PDF::Text(185, 250, '_____');

            PDF::SetFont('helvetica', 'R', 9);
            PDF::Text(170, 255, 'Absent');

            PDF::SetFont('helvetica', 'R', 9);
            PDF::Text(185, 255, '_____');

            PDF::SetFont('helvetica', 'R', 9);
            PDF::Text(5, 255, '____________________');

            PDF::SetFont('helvetica', 'R', 9);
            PDF::Text(5, 260, 'Invigilator`s Name & Sign');

            PDF::SetFont('helvetica', 'R', 9);
            PDF::Text(58, 255, '__________________________');

            PDF::SetFont('helvetica', 'R', 9);
            PDF::Text(58, 260, 'Supporting Staff`s Name & Sign');

            PDF::SetFont('helvetica', 'R', 9);
            PDF::Text(120, 255, '_________________________');

            PDF::SetFont('helvetica', 'R', 9);
            PDF::Text(120, 260, 'Chief Invigilator`s Name & Sign');
        } //Foreach

        // ---------------------------------------------------------

        //Close and output PDF document
        PDF::Output('Attendance Sheet.pdf', 'I');

        //============================================================+
        // END OF FILE
        //============================================================+
    }


    public function examSeatingPlanSinglePage(Request $request)
    {
        $session_no = $request->input('session_no');
        $exam_id = $request->input('exam_id');
        $project_id = $request->input('project_id');
        $faculty_id = $request->input('faculty_id');
        $offer_type = $request->input('offer_type');
        $with_picture = 2;

        $project = DB::table('projects')->select('*')->where('project_id', $project_id)->first();

        $examTimeTableQuery = DB::select("SELECT et.exam_id, et.session_no, et.offer_no, et.course_id, et.course_title, et.exam_date, et.entry_user, et.exam_time, et.program_id, et.emp_id, et.admitcard_flag,
    (SELECT NVL(MAX(student_exam_Room), '-') FROM student_course_registeration WHERE offer_no = et.offer_no) AS room
    FROM examtimetable et WHERE et.exam_id = '$exam_id' AND et.session_no = '$session_no'");

        foreach ($examTimeTableQuery as $item) {

            $examTimeTableSchedule = DB::select("select ROWIDTOCHAR(ROWID) id,
            EXAM_ID,
            EXAM_TYPE,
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
            and faculty_id='$faculty_id'
            and offer_type='$offer_type'
            and exam_id='$exam_id'");

            $courseCode = DB::select("select emp.emp_id, cod.OFFER_NO, c.course_code, c.COURSE_TITLE, c.course_id,
            emp.emp_name,c.thy_or_lab, cod.section from course_offering_detail cod, courses c, employees emp
            where  offer_id in (
            select offer_id from course_offering where OFFER_TYPE = '$offer_type'
            and project_id = '$project_id' and program_id in (select program_id from programs where faculty_id = '$faculty_id'
            and PROGRAM_STATUS = 'Active')
            )
            and   c.COURSE_ID = cod.COURSE_ID
            and cod.emp_id = emp.emp_id
            and offer_no='$item->offer_no'");

            // set document information
            PDF::SetAuthor('HAMDARD UNIVERSITY');
            PDF::SetTitle('Classroom Seating Arrangement - ' . $examTimeTableSchedule[0]->exam_type);
            PDF::SetSubject('Employee Profile');
            PDF::SetKeywords('TCPDF, PDF, example, test, guide');

            // remove default header/footer
            PDF::setPrintHeader(false);
            PDF::setPrintFooter(false);

            // set default monospaced font
            // PDF::SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

            // set margins
            PDF::SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);

            // set auto page breaks
            PDF::SetAutoPageBreak(FALSE, PDF_MARGIN_BOTTOM);

            // set image scale factor
            PDF::setImageScale(PDF_IMAGE_SCALE_RATIO);

            // ---------------------------------------------------------

            // set font
            //PDF::SetFont('times', 20);


            // add a page
            PDF::AddPage();

            // set some text to print
            if ($item->exam_date != '') {
                $exam_date = date('d-M-Y', strtotime($item->exam_date));
            } else {
                $exam_date = '';
            }

            PDF::SetFont('helvetica', 'R', 9);
            PDF::Text(2, 3, "Date: " . date('d-M-y'));

            $logo = public_path("/assets/images/hu_emp_profile.jpg");

            PDF::Image($logo, 45, 1, 15, 15, 'JPG', '', 'T', false, 0, '', false, false, 0, false, false, false);

            // get the current page break margin
            $bMargin = PDF::getBreakMargin();

            $auto_page_break = PDF::getAutoPageBreak();

            PDF::SetAutoPageBreak(true, 10);

            $img_file = public_path("/assets/images/logo-hu-20.jpg");

            //PDF::Image($img_file, 25, 70, 150, 150, 'PNG', '', 'T', false, 300, '', false, false, 0);
            PDF::Image($img_file, 18, 90, 170, 170, '', '', 'T', false, 0, '', false, false, 0, false, false, false);

            PDF::SetAutoPageBreak($auto_page_break, $bMargin);

            PDF::setPageMark();

            PDF::SetFont('helvetica', 'B', 23);
            PDF::Text(58, 3, "HAMDARD UNIVERSITY");

            PDF::SetFont('helvetica', '', 10);
            PDF::Text(93, 13, $project->project);

            PDF::SetFont('helvetica', '', 10);
            PDF::Text(68, 17, $examTimeTableSchedule[0]->faculty);

            PDF::SetFont('helvetica', '', 10);
            PDF::Text(63, 21, 'Classroom Seating Arrangement - ' . $examTimeTableSchedule[0]->exam_type);

            PDF::SetFont('helvetica', 'B', 9);
            PDF::Text(5, 30, 'Room:');

            PDF::SetFont('helvetica', 'R', 9);
            PDF::Text(25, 30, $item->room);

            PDF::SetFont('helvetica', 'B', 9);
            PDF::Text(70, 30, 'Date:');

            PDF::SetFont('helvetica', 'R', 9);
            PDF::Text(90, 30, $exam_date);

            PDF::SetFont('helvetica', 'B', 9);
            PDF::Text(150, 30, 'Time:');


            PDF::SetFont('helvetica', 'R', 9);
            PDF::Text(170, 30, $item->exam_time);

            $studentWithPictures = DB::select("select student_id,
                (select student_name from students_enrollment where student_id=a.student_id) as student_name,
            b.exam_date Exam_Date, b.exam_time  Exam_Time,
            (select nvl(student_exam_Room,'-') from student_course_registeration where student_id=a.student_id and offer_no=a.offer_no) as   Room_No,
            a.course_id,
            b.course_title,
            a.emp_id,
            a.offer_no,
            a.offer_id,
            case
                when '$with_picture' in (1,3) then
                        (select pic from students_pictures where student_id=a.student_id)
                else null
            end as picture
            from student_plus_teacher_schedule a,examtimetable b
            where a.offer_no=b.offer_no
            and b.exam_id='$item->exam_id'
            and b.session_no='$item->session_no'
            and ( a.offer_no='$item->offer_no' or nvl('$item->offer_no',0)=0)
            order by student_name asc");

            $section = '';
            $autoHeight = '';

            $section = '<table border="1" cellpadding="3">
            <tr style="font-size: 12px; background-color: darkgray;">
            <td width="6%"><strong>S.No.</strong></td>
            <td width="10%"><strong>Student Id</strong></td>
            <td width="40%"><strong>Student Name</strong></td>
            <td width="7%"><strong>Gr No</strong></td>
            <td width="37%"><strong>Course Title</strong></td>
            </tr>';

            $i = 1;

            foreach ($studentWithPictures as $key => $od) {
                $autoHeight = $i + 20;
                $section .= '<tr style="font-size: 12px; ">
                                <td align="center"  >' . $i . '</td>
                                <td align="center" >' . $od->student_id . '</td>
                                <td>' . $od->student_name . '</td>
                                <td></td>
                                <td>' . $od->course_title . '</td>
                            </tr>';
                $i++;
            }

            $section .= '</table>';

            if ($autoHeight > 3) {
                $newCount = 200 + $autoHeight;
            } else {
                $newCount = 200;
            }

            PDF::writeHTMLCell(200, 85, 5, 35, $section, 0, 0, 0, true, '', true);
            //PDF::writeHTMLCell($w, $h, $x, $y, $html='', $border=0, $ln=0, $fill=0, $reseth=true, $align='', $autopadding=true)

        } //Foreach

        // ---------------------------------------------------------

        //Close and output PDF document
        PDF::Output('Attendance Sheet.pdf', 'I');

        //============================================================+
        // END OF FILE
        //============================================================+
    }


    public function examSeatingPlanContinuePagesHcmd(Request $request)
    {
        $session_no = $request->input('session_no');
        $exam_id = $request->input('exam_id');
        $project_id = $request->input('project_id');
        $faculty_id = $request->input('faculty_id');
        $offer_type = $request->input('offer_type');
        $with_picture = 2;

        $project = DB::table('projects')->select('*')->where('project_id', $project_id)->first();

        $examTimeTableQuery = DB::select("SELECT et.exam_id, et.session_no, et.offer_no, et.course_id, et.course_title, et.exam_date, et.entry_user, et.exam_time, et.program_id, et.emp_id, et.admitcard_flag,
        (SELECT NVL(MAX(student_exam_Room), '-') FROM student_course_registeration WHERE offer_no = et.offer_no) AS room
        FROM examtimetable et WHERE et.exam_id = '$exam_id' AND et.session_no = '$session_no'");

        foreach ($examTimeTableQuery as $item) {

            $examTimeTableSchedule = DB::select("select ROWIDTOCHAR(ROWID) id,
            EXAM_ID,
            EXAM_TYPE,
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

            $courseCode = DB::select("select emp.emp_id, cod.OFFER_NO, c.course_code, c.COURSE_TITLE, c.course_id,
            emp.emp_name, c.thy_or_lab, cod.section from course_offering_detail cod, courses c, employees emp
            where   offer_id in (
            select offer_id from course_offering where OFFER_TYPE = '$offer_type' and project_id = '$project_id'
            and program_id in (select program_id from programs where faculty_id = '$faculty_id' and PROGRAM_STATUS = 'Active')
            )
            and   c.COURSE_ID = cod.COURSE_ID and cod.emp_id = emp.emp_id and offer_no='$item->offer_no'");

            // set document information
            PDF::SetAuthor('HAMDARD UNIVERSITY');
            PDF::SetTitle('Classroom Seating Arrangement - ' . $examTimeTableSchedule[0]->exam_type);
            PDF::SetSubject('Employee Profile');
            PDF::SetKeywords('TCPDF, PDF, example, test, guide');

            // remove default header/footer
            PDF::setPrintHeader(false);
            PDF::setPrintFooter(false);

            // set default monospaced font
            // PDF::SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

            // set margins
            PDF::SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);

            // set auto page breaks
            PDF::SetAutoPageBreak(FALSE, PDF_MARGIN_BOTTOM);

            // set image scale factor
            PDF::setImageScale(PDF_IMAGE_SCALE_RATIO);

            // ---------------------------------------------------------

            // set font
            //PDF::SetFont('times', 20);


            // add a page
            PDF::AddPage();

            // set some text to print
            if ($item->exam_date != '') {
                $exam_date = date('d-M-Y', strtotime($item->exam_date));
            } else {
                $exam_date = '';
            }

            PDF::SetFont('helvetica', 'R', 9);
            PDF::Text(2, 3, "Date: " . date('d-M-y'));

            $logo = public_path("/assets/images/hu_emp_profile.jpg");

            PDF::Image($logo, 45, 1, 15, 15, 'JPG', '', 'T', false, 0, '', false, false, 0, false, false, false);

            // get the current page break margin
            $bMargin = PDF::getBreakMargin();

            $auto_page_break = PDF::getAutoPageBreak();

            PDF::SetAutoPageBreak(true, 10);

            $img_file = public_path("/assets/images/logo-hu-20.jpg");

            //PDF::Image($img_file, 25, 70, 150, 150, 'PNG', '', 'T', false, 300, '', false, false, 0);
            PDF::Image($img_file, 18, 90, 170, 170, '', '', 'T', false, 0, '', false, false, 0, false, false, false);

            PDF::SetAutoPageBreak($auto_page_break, $bMargin);

            PDF::setPageMark();

            PDF::SetFont('helvetica', 'B', 23);
            PDF::Text(58, 3, "HAMDARD UNIVERSITY");

            PDF::SetFont('helvetica', '', 10);
            PDF::Text(93, 13, $project->project);

            PDF::SetFont('helvetica', '', 10);
            PDF::Text(68, 17, $examTimeTableSchedule[0]->faculty);

            PDF::SetFont('helvetica', '', 10);
            PDF::Text(63, 21, 'Classroom Seating Arrangement - ' . $examTimeTableSchedule[0]->exam_type);

            PDF::SetFont('helvetica', 'B', 9);
            PDF::Text(5, 30, 'Room:');

            PDF::SetFont('helvetica', 'R', 9);
            PDF::Text(25, 30, $item->room);

            PDF::SetFont('helvetica', 'B', 9);
            PDF::Text(5, 35, 'Course Title:');

            PDF::SetFont('helvetica', 'R', 9);
            PDF::Text(25, 35, $item->course_title);

            PDF::SetFont('helvetica', 'B', 9);
            PDF::Text(150, 35, 'Date:');


            PDF::SetFont('helvetica', 'R', 9);
            PDF::Text(170, 35, $exam_date);

            PDF::SetFont('helvetica', 'B', 9);
            PDF::Text(150, 30, 'Time:');


            PDF::SetFont('helvetica', 'R', 9);
            PDF::Text(170, 30, $item->exam_time);

            $studentWithPictures = DB::select("select student_id,
                (select student_name from students_enrollment where student_id=a.student_id) as student_name,
                (select reg_no from students_enrollment where student_id=a.student_id) as enrollment,
            b.exam_date Exam_Date,
            b.exam_time  Exam_Time,
            (select nvl(student_exam_Room,'-') from student_course_registeration where student_id=a.student_id and offer_no=a.offer_no) as   Room_No,
            a.course_id,
            b.course_title,
            a.emp_id,
            a.offer_no,
            a.offer_id,
            case
                when '$with_picture' in (1,3) then
                        (select pic from students_pictures where student_id=a.student_id)
                else null
            end as picture
            from student_plus_teacher_schedule a,examtimetable b
            where a.offer_no=b.offer_no
            and     b.exam_id='$item->exam_id'
            and    b.session_no='$item->session_no'
            and     ( a.offer_no='$item->offer_no' or nvl('$item->offer_no',0)=0)
            order by student_name asc");

            $section = '';
            $autoHeight = '';

            $section = '<table border="1" cellpadding="3">
            <tr style="font-size: 12px; background-color: darkgray;">
            <td width="6%"><strong>S.No.</strong></td>
            <td width="10%"><strong>Student Id</strong></td>
            <td width="10%"><strong>Enrl. No</strong></td>
            <td width="10%"><strong>Seat. No</strong></td>
            <td width="34%"><strong>Student Name</strong></td>
            <td width="30%"><strong>Signature</strong></td>
            </tr>';

            $i = 1;

            foreach ($studentWithPictures as $key => $od) {
                $autoHeight = $i + 20;
                $section .= '<tr style="font-size: 12px; ">
                                <td align="center"  >' . $i . '</td>
                                <td align="center" >' . $od->student_id . '</td>
                                <td align="center" >' . $od->enrollment . '</td>
                                <td align="center" ></td>
                                <td>' . $od->student_name . '</td>
                                <td></td>
                            </tr>';
                $i++;
            }

            $section .= '</table>';

            if ($autoHeight > 3) {
                $newCount = 200 + $autoHeight;
            } else {
                $newCount = 200;
            }

            PDF::writeHTMLCell(200, 85, 5, 40, $section, 0, 0, 0, true, '', true);
            //PDF::writeHTMLCell($w, $h, $x, $y, $html='', $border=0, $ln=0, $fill=0, $reseth=true, $align='', $autopadding=true)

        } //Foreach

        // ---------------------------------------------------------

        //Close and output PDF document
        PDF::Output('Attendance Sheet.pdf', 'I');

        //============================================================+
        // END OF FILE
        //============================================================+
    }


    public function printExamTimetableDateWise(Request $request)
    {
        $session_no = $request->input('session_no');
        $exam_id = $request->input('exam_id');
        $project_id = $request->input('project_id');
        $faculty_id = $request->input('faculty_id');
        $offer_type = $request->input('offer_type');
        $with_picture = 2;

        $project = DB::table("projects")->select('*')->where('project_id', $project_id)->first();

        $examTimeTableQuery = DB::select("
        SELECT
            b.exam_date,
            TO_CHAR(b.exam_date, 'Day') AS Exam_Day,
            b.exam_time,
            b.session_no,
            a.offer_id,
            a.semester_id,
            s.semester_name AS Semester,
            co.program_id AS Program_id,
            co.project_id AS Project_id,
            a.course_id,
            c.course_code AS Course_Code,
            c.credit_hrs AS Credit_Hrs,
            c.course_title AS Course_Title,
            a.emp_id,
            a.offer_no,
            a.section,
            INITCAP(e.emp_name) AS Teacher
        FROM COURSE_OFFERING_DETAIL a
        LEFT JOIN examtimetable b ON a.offer_no = b.offer_no
        LEFT JOIN semesters s ON a.semester_id = s.semester_id
        LEFT JOIN course_offering co ON a.offer_id = co.offer_id
        LEFT JOIN courses c ON a.course_id = c.course_id
        LEFT JOIN employees e ON a.emp_id = e.emp_id
        WHERE
            b.exam_id = ?
            AND (c.thy_or_lab = 'Theory' OR c.thy_or_lab IS NULL)
        ORDER BY
            b.exam_date
    ", [$exam_id]);


        // Secure parameter binding
        // dd($examTimeTableQuery);
        // Execute the query and retrieve the result set
        //         $examTimeTableQuery = DB::select("SELECT
        //     exam_date,
        //     TO_CHAR(exam_date, 'Day') AS Exam_Day,
        //     exam_time,
        //     session_no,
        //     offer_id,
        //     semester_id,
        //     Semester,
        //     Program_id,
        //     Program_name,
        //     Project_id,
        //     course_id,
        //     Course_Code,
        //     Credit_Hrs,
        //     Course_Title,
        //     emp_id,
        //     offer_no,
        //     section,
        //     Teacher,
        //     total_std,
        //     (
        //         SELECT LISTAGG(student_exam_room, ', ') WITHIN GROUP (ORDER BY student_exam_room)
        //         FROM (
        //             SELECT DISTINCT student_exam_room
        //             FROM student_course_registeration
        //             WHERE offer_no = a.offer_no
        //         )
        //     ) AS room_list
        // FROM
        //     (
        //         SELECT
        //             b.exam_date,
        //             b.exam_time,
        //             b.session_no,
        //             a.offer_id,
        //             a.semester_id,
        //             s.semester_name AS Semester,
        //             co.program_id AS Program_id,
        //             p.program_short_name AS Program_name,
        //             co.project_id AS Project_id,
        //             a.course_id,
        //             c.course_code AS Course_Code,
        //             c.credit_hrs AS Credit_Hrs,
        //             c.course_title AS Course_Title,
        //             a.emp_id,
        //             a.offer_no,
        //             a.section,
        //             INITCAP(e.emp_name) AS Teacher,
        //             COUNT(scr.student_id) AS total_std
        //         FROM
        //             COURSE_OFFERING_DETAIL a
        //             LEFT JOIN examtimetable b ON a.offer_no = b.offer_no
        //             LEFT JOIN course_offering co ON a.offer_id = co.offer_id
        //             LEFT JOIN programs p ON co.program_id = p.program_id
        //             LEFT JOIN semesters s ON a.semester_id = s.semester_id
        //             LEFT JOIN courses c ON a.course_id = c.course_id
        //             LEFT JOIN employees e ON a.emp_id = e.emp_id
        //             LEFT JOIN student_course_registeration scr ON a.offer_no = scr.offer_no
        //         WHERE
        //             b.exam_id = '$exam_id'
        //             AND a.course_id IN (SELECT course_id FROM courses WHERE thy_or_lab = 'Theory' OR thy_or_lab IS NULL)
        //             --AND a.course_id IN (SELECT course_id FROM courses)
        //             AND b.exam_date is not null
        //         GROUP BY
        //             b.exam_date,
        //             b.exam_time,
        //             b.session_no,
        //             a.offer_id,
        //             a.semester_id,
        //             s.semester_name,
        //             co.program_id,
        //             p.program_short_name,
        //             co.project_id,
        //             a.course_id,
        //             c.course_code,
        //             c.credit_hrs,
        //             c.course_title,
        //             a.emp_id,
        //             a.offer_no,
        //             a.section,
        //             e.emp_name
        //     ) a
        // ORDER BY
        //     exam_date, exam_time, Course_Title ASC
        // ");

        // set document information
        PDF::SetAuthor('HAMDARD UNIVERSITY');
        PDF::SetTitle('Offered Courses Exam Timetable Date Wise');
        PDF::SetSubject('Employee Profile');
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

        // Set Font
        //PDF::SetFont('times', 20);

        // add a page
        PDF::AddPage();

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(2, 3, "Date: " . date('d-M-y'));

        $logo = public_path("/assets/images/hu_emp_profile.jpg");

        PDF::Image($logo, 85, 1, 15, 15, 'JPG', '', 'T', false, 0, '', false, false, 0, false, false, false);

        // get the current page break margin
        $bMargin = PDF::getBreakMargin();

        $auto_page_break = PDF::getAutoPageBreak();

        PDF::SetAutoPageBreak('', 10);

        $img_file = public_path("/assets/images/logo-hu-20.jpg");

        //PDF::Image($img_file, 25, 70, 150, 150, 'PNG', '', 'T', false, 300, '', false, false, 0);
        PDF::Image($img_file, 58, 30, 170, 170, '', '', 'T', false, 0, '', false, false, 0, false, false, false);

        PDF::SetAutoPageBreak($auto_page_break, $bMargin);

        PDF::setPageMark();

        PDF::SetFont('helvetica', 'B', 23);
        PDF::Text(98, 3, "HAMDARD UNIVERSITY");

        PDF::SetFont('helvetica', '', 10);
        PDF::Text(120, 12, $project->project);

        PDF::SetFont('helvetica', '', 10);
        PDF::Text(137, 16, $offer_type);

        PDF::SetFont('helvetica', '', 10);
        PDF::Text(109, 20, 'Offered Courses Exam Timetable Date Wise');

        $total_std = 0;

        $section = '';
        $newCount = 0;
        $pageNumber = 0;

        $sessionData = [];

        foreach ($examTimeTableQuery as $row) {
            // $exam_date = date('d-M-Y', strtotime($row->exam_date));
            $exam_date = isset($row->exam_date) ? $row->exam_date : null;

            // Standardized date format
            $exam_time = isset($row->exam_time) ? $row->exam_time : null;
            $session_no = isset($row->session_no) ? $row->session_no : null;

            // dd($row->exam_date);
            // Grouping by exam_date, exam_time, and session_no
            $sessionData[$exam_date][$exam_time][$session_no][] = $row;
        }
        // dd($examTimeTableQuery);
        $section = '';

        foreach ($sessionData as $exam_date => $examTimes) {
            foreach ($examTimes as $exam_time => $sessions) {
                foreach ($sessions as $session_no => $table) {
                    $session_total_stds = 0;
                    // $formatted_exam_date = isset($exam_date) ? date('d-M-Y', strtotime($exam_date)) : '';
                    $formatted_exam_date = !empty($exam_date) ? date('d-M-Y', strtotime($exam_date)) : '';

                    $section .= '<table border="0" cellpadding="3">
            <tr>
                <td><strong>Session No:</strong></td>
                <td>' . $session_no . '</td>
                <td width="64%"></td>
                <td><strong>Exam Time:</strong></td>
                <td>' . $exam_time . '</td>
            </tr>
            <tr>
                <td><strong>Exam Day:</strong></td>
               <td>' . (isset($exam_date) ? date('l', strtotime($exam_date)) : '') . '</td>
                <td></td>
                <td><strong>Exam Date:</strong></td>
                <td>' . $formatted_exam_date . '</td>
            </tr>
            </table>

            <table border="1" cellpadding="3">
            <tr style="font-size: 10px; background-color: darkgray;">
                <td width="4%" align="center"><strong>S.No</strong></td>
                <td width="45%"><strong>Course Name</strong></td>
                <td width="4%" align="center"><strong>Cr Hrs</strong></td>
                <td width="7%" align="center"><strong>Offer No</strong></td>
                <td width="25%" align="center"><strong>Room No</strong></td>
                <td width="24%"><strong>Teacher Name</strong></td>
                <td width="8%" align="center"><strong>Semester Name</strong></td>
                <td width="7%" align="center"><strong>Current Stds</strong></td>
                <td width="20%"><strong>Program Name</strong></td>
            </tr>';

                    $i = 1;
                    foreach ($table as $row) {

                        // Fetch room numbers and total students in each room
                        // $roomNo = DB::select("SELECT STUDENT_EXAM_ROOM, COUNT(*) AS TOTAL FROM STUDENT_COURSE_REGISTERATION WHERE OFFER_NO = ? GROUP BY STUDENT_EXAM_ROOM", [$row->offer_no]);

                        // foreach ($roomNo as $room) {
                        //     $section .= $room->student_exam_room . '(' . $room->total . ') ';
                        // }

                        $rooms = DB::table('STUDENT_COURSE_REGISTERATION')
                            ->select('student_exam_room', DB::raw('COUNT(*) as total_students'))
                            ->where('offer_no', $row->offer_no)
                            ->groupBy('student_exam_room')
                            ->get();

                        $output = '';

                        foreach ($rooms as $room) {
                            // If any student_exam_room is NULL, set output to 'NULL' and break the loop
                            if (is_null($room->student_exam_room)) {
                                $output = null;
                                break;
                            }

                            $output .= "{$room->student_exam_room} - ( {$room->total_students} ), ";
                        }

                        // If output is not NULL and not empty, trim the last comma
                        if ($output !== null) {
                            $output = rtrim($output, ', ');
                        }

                        // Print the final output

                        // Fetch total students and program info
                        $total_std = DB::table('student_course_registeration')->where('offer_no', $row->offer_no)->count();
                        $get_program_info = DB::table('programs')->where('program_id', $row->program_id)->first();
                        $session_total_stds += $total_std;

                        $section .= '<tr style="font-size: 10px;">
                <td align="center">' . $i . '</td>
                <td>' . $row->course_title . '</td>
                <td align="center">' . $row->credit_hrs . '</td>
                <td align="center">' . $row->offer_no . '</td>
                <td class="w-25" align="center">' . $output . '</td>
                <td>' . $row->teacher . '</td>
                <td align="center">' . $row->semester . '</td>
                <td align="center">' . $total_std . '</td>
                <td>' . ($get_program_info->program_short_name ?? 'N/A') . '</td>
                </tr>';
                        $i++;
                    }

                    $section .= '<tr style="font-size: 10px;">
                <td align="center"></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td align="center">' . $session_total_stds . '</td>
            </tr>';

                    $section .= '</table><br><br>';
                }
            }
        }

        /*if($i == 1){
            $newCount = 25;
        } else {
            $newCount = $newCount + 42;
        }*/

        PDF::SetXY(5, 25);
        //PDF::writeHTML($section, true, false, false, false, '');
        PDF::writeHTMLCell(200, 85, 5, 25, $section, 0, 0, 0, true, '', true);
        //PDF::writeHTMLCell($w, $h, $x, $y, $html='', $border=0, $ln=0, $fill=0, $reseth=true, $align='', $autopadding=true)

        // ---------------------------------------------------------

        //Close and output PDF document
        PDF::Output('Exam Timetable Date Wise.pdf', 'I');

        //============================================================+
        // END OF FILE
        //============================================================+
    }



    public function printExamTimetableTeacherWise(Request $request)
    {
        $session_no = $request->input('session_no');
        $exam_id = $request->input('exam_id');
        $project_id = $request->input('project_id');
        $faculty_id = $request->input('faculty_id');
        $offer_type = $request->input('offer_type');
        $with_picture = 2;

        $project = DB::table("projects")->select('*')->where('project_id', $project_id)->first();

        // Execute the query and retrieve the result set
        $examTimeTableQuery = DB::select("SELECT
            b.exam_date,
            TO_CHAR(b.exam_date, 'Day') AS Exam_Day,
            b.exam_time,
            b.session_no,
            a.offer_id,
            a.semester_id,
            (SELECT semester_name FROM semesters WHERE semester_id = a.semester_id) AS Semester,
            (SELECT program_id FROM course_offering WHERE offer_id = a.offer_id) AS Program_id,
            (SELECT program_short_name FROM programs where program_id = (SELECT program_id FROM course_offering WHERE offer_id = a.offer_id) ) AS program_name,
            (SELECT project_id FROM course_offering WHERE offer_id = a.offer_id) AS Project_id,
            a.course_id,
            (SELECT course_code FROM courses WHERE course_id = a.course_id) AS Course_Code,
            (SELECT credit_hrs FROM courses WHERE course_id = a.course_id) AS Credit_Hrs,
            (SELECT course_title FROM courses WHERE course_id = a.course_id) AS Course_Title,
            a.emp_id,
            a.offer_no,
            a.section,
            (SELECT INITCAP(emp_name) FROM employees WHERE emp_id = a.emp_id) AS Teacher,
            (SELECT COUNT(student_id) FROM student_course_registeration WHERE offer_no = a.offer_no) AS total_std
        FROM
            COURSE_OFFERING_DETAIL a
        LEFT JOIN examtimetable b ON a.offer_no = b.offer_no
        WHERE
            b.exam_id = '$exam_id'
            --AND a.course_id IN (SELECT course_id FROM courses WHERE thy_or_lab = 'Theory' OR thy_or_lab IS NULL)
            AND a.course_id IN (SELECT course_id FROM courses)
        ORDER BY
            Teacher
");

        //dd($examTimeTableQuery);

        // set document information
        PDF::SetAuthor('HAMDARD UNIVERSITY');
        PDF::SetTitle('Offered Courses Exam Timetable Date Wise');
        PDF::SetSubject('Employee Profile');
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

        // ---------------------------------------------------------

        // set font
        //PDF::SetFont('times', 20);

        // add a page
        PDF::AddPage();

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(2, 3, "Date: " . date('d-M-y'));

        $logo = public_path("/assets/images/hu_emp_profile.jpg");

        PDF::Image($logo, 45, 1, 15, 15, 'JPG', '', 'T', false, 0, '', false, false, 0, false, false, false);

        // get the current page break margin
        $bMargin = PDF::getBreakMargin();

        $auto_page_break = PDF::getAutoPageBreak();

        PDF::SetAutoPageBreak('', 10);

        $img_file = public_path("/assets/images/logo-hu-20.jpg");

        //PDF::Image($img_file, 25, 70, 150, 150, 'PNG', '', 'T', false, 300, '', false, false, 0);
        PDF::Image($img_file, 18, 90, 170, 170, '', '', 'T', false, 0, '', false, false, 0, false, false, false);

        PDF::SetAutoPageBreak($auto_page_break, $bMargin);

        PDF::setPageMark();

        PDF::SetFont('helvetica', 'B', 23);
        PDF::Text(58, 3, "HAMDARD UNIVERSITY");

        PDF::SetFont('helvetica', '', 10);
        PDF::Text(93, 12, $project->project);

        PDF::SetFont('helvetica', '', 10);
        PDF::Text(97, 16, $offer_type);

        PDF::SetFont('helvetica', '', 10);
        PDF::Text(70, 20, 'Offered Courses Exam Timetable Date Wise');

        $section = '';
        $newCount = 0;
        $pageNumber = 0;

        // Create an empty array to hold the separate tables
        $teachers = [];

        // Iterate over the result set
        foreach ($examTimeTableQuery as $record) {
            $teacher = $record->teacher;

            // Create a new array for each teacher if it doesn't exist
            if (!isset($teachers[$teacher])) {
                $teachers[$teacher] = [];
            }

            // Add the record to the corresponding teacher's array
            $teachers[$teacher][] = $record;
        }

        // Iterate over the tables and display the records
        foreach ($teachers as $teacher => $records) {

            $section .= '<table border="0" cellpadding="3">
        <tr>
            <td ><strong>Teacher Name:</strong></td>
            <td colspan="3">' . $teacher . '</td>
            <td></td>
        </tr>
        </table>

            <table border="1" cellpadding="3">
                    <tr style="font-size: 10px; background-color: darkgray;">
                        <td width="10%" align="center"><strong>Exam Date</strong></td>
                        <td width="9%" align="center"><strong>Exam Day</strong></td>
                        <td width="9%" align="center"><strong>Exam Time</strong></td>
                        <td width="20%"><strong>Course Name</strong></td>
                        <td width="7%" align="center"><strong>Cr Hrs</strong></td>
                        <td width="7%" align="center"><strong>Offer No</strong></td>
                        <td width="7%" align="center"><strong>Section Name</strong></td>
                        <td width="8%" align="center"><strong>Semester Name</strong></td>
                        <td width="8%" align="center"><strong>Current Stds</strong></td>
                        <td width="15%"><strong>Program Name</strong></td>
                    </tr>';

            $i = 1;
            // Display table rows
            foreach ($records as $record) {

                if ($record->exam_date != '') {
                    $exam_date = date('d-M-Y', strtotime($record->exam_date));
                } else {
                    $exam_date = '';
                }

                $section .= '<tr style="font-size: 10px;">
                            <td align="center">' . $exam_date . '</td>
                            <td align="center">' . $record->exam_day . '</td>
                            <td align="center">' . $record->exam_time . '</td>
                            <td>' . $record->course_title . '</td>
                            <td align="center">' . $record->credit_hrs . '</td>
                            <td align="center">' . $record->offer_no . '</td>
                            <td align="center">' . $record->section . '</td>
                            <td align="center">' . $record->semester . '</td>
                            <td align="center">' . $record->total_std . '</td>
                            <td>' . $record->program_name . '</td>
                         </tr>';

                $i++;
            }

            $section .= '</table><br><br>';
        } //Foreach

        /*if($i == 1){
            $newCount = 25;
        } else {
            $newCount = $newCount + 42;
        }*/

        PDF::SetXY(5, 25);
        //PDF::writeHTML($section, true, false, false, false, '');
        PDF::writeHTMLCell(200, 85, 5, 25, $section, 0, 0, 0, true, '', true);
        //PDF::writeHTMLCell($w, $h, $x, $y, $html='', $border=0, $ln=0, $fill=0, $reseth=true, $align='', $autopadding=true)

        // ---------------------------------------------------------

        //Close and output PDF document
        PDF::Output('Attendance Sheet.pdf', 'I');

        //============================================================+
        // END OF FILE
        //============================================================+
    }


    public function facultyWiseTeacherSession()
    {
        $faculties = DB::table('faculties')->select('faculty_id', 'faculty')->get();

        $offer_type = DB::select("
        select to_char('Summer-'||to_number(to_char(sysdate,'YYYY')-2)) type1,to_char('Summer-'||to_number(to_char(sysdate,'YYYY')-2)) type2 from dual
        union all
        select to_char('Spring-'||to_number(to_char(sysdate,'YYYY')-2)) type1,to_char('Spring-'||to_number(to_char(sysdate,'YYYY')-2)) type2 from dual
        union all
        select to_char('Fall-'||to_number(to_char(sysdate,'YYYY')-2)) type1,to_char('Fall-'||to_number(to_char(sysdate,'YYYY')-2)) type2 from dual
        union all

        select to_char('Summer-'||to_number(to_char(sysdate,'YYYY')-1)) type1,to_char('Summer-'||to_number(to_char(sysdate,'YYYY')-1)) type2 from dual
        union all
        select to_char('Spring-'||to_number(to_char(sysdate,'YYYY')-1)) type1,to_char('Spring-'||to_number(to_char(sysdate,'YYYY')-1)) type2 from dual
        union all
        select to_char('Fall-'||to_number(to_char(sysdate,'YYYY')-1)) type1,to_char('Fall-'||to_number(to_char(sysdate,'YYYY')-1)) type2 from dual
        union all
        select 'Spring-'||to_char(sysdate,'YYYY') type1,'Spring-'||to_char(sysdate,'YYYY') type2 from dual
        union all
        select 'Summer-'||to_char(sysdate,'YYYY'),'Summer-'||to_char(sysdate,'YYYY') from dual
        union all
        select 'Fall-'||to_char(sysdate,'YYYY'),'Fall-'||to_char(sysdate,'YYYY') from dual
        union all
        select to_char('Spring-'||to_number(to_char(sysdate,'YYYY')+1)),to_char('Spring-'||to_number(to_char(sysdate,'YYYY')+1)) from dual
        union all
        select to_char('Summer-'||to_number(to_char(sysdate,'YYYY')+1)),to_char('Summer-'||to_number(to_char(sysdate,'YYYY')+1)) from dual
        union all
        select to_char('Fall-'||to_number(to_char(sysdate,'YYYY')+1)),to_char('Fall-'||to_number(to_char(sysdate,'YYYY')+1)) from dual");

        return view("scheduling.faculty_wise_teacher_session.faculty_wise_session")->with(['faculty' => $faculties, 'offer_type' => $offer_type]);
    }


    public function facultyWiseTeacherSessionReport(Request $request)
    {
        $faculties = $request->input('faculties');
        $offerType = $request->input('offerType');

        //$getFaculty = DB::select("select faculty_id,program_id,offer_id,offer_type,offer_no,course_id,course_title,emp_id,teacher from all_offerings where faculty_id = '$faculties' and offer_type = '$offerType' ");

        /*$results = DB::select("SELECT emp_name, course_title, offer_no, attendance_date, total_sessions, row_count, program_short_name
    FROM (
      SELECT e.emp_name, c.course_title, sa.offer_no, sa.attendance_date,
             COUNT(*) OVER (PARTITION BY sa.offer_no, sa.attendance_date) AS total_sessions,
             COUNT(*) OVER (PARTITION BY sa.offer_no) AS row_count,
             p.program_short_name,
             ROW_NUMBER() OVER (PARTITION BY sa.offer_no ORDER BY sa.attendance_date DESC) AS row_num
      FROM student_attendance sa
      JOIN courses c ON sa.course_id = c.course_id
      JOIN employees e ON sa.emp_id = e.emp_id
      JOIN all_offerings ao ON sa.offer_no = ao.offer_no
      JOIN programs p ON ao.program_id = p.program_id
      WHERE ao.faculty_id = '$faculties' -- Replace with your desired faculty ID
        AND ao.offer_type = '$offerType' -- Replace with your desired offer type
    ) subquery
    WHERE row_num = 1
    ORDER BY attendance_date ASC");*/ // Replace with your desired faculty ID and offer type

        $results = DB::select("SELECT subquery.emp_name, subquery.course_title, subquery.offer_no, subquery.attendance_date, subquery.total_sessions, count_subquery.row_count, subquery.program_id, p.program_short_name
        FROM (
        SELECT e.emp_name, c.course_title, sa.offer_no, sa.attendance_date,
                COUNT(*) OVER (PARTITION BY sa.offer_no, sa.attendance_date) AS total_sessions,
                ROW_NUMBER() OVER (PARTITION BY sa.offer_no ORDER BY sa.attendance_date DESC) AS row_num,
                ao.program_id
        FROM student_attendance sa
        JOIN courses c ON sa.course_id = c.course_id
        JOIN employees e ON sa.emp_id = e.emp_id
        JOIN all_offerings ao ON sa.offer_no = ao.offer_no
        WHERE ao.faculty_id = '$faculties' -- Replace 'your_faculty_id' with the actual value
            AND ao.offer_type = '$offerType' -- Replace 'your_offer_type' with the actual value
        ) subquery
        JOIN (
        SELECT sa.offer_no, COUNT(DISTINCT sa.attendance_date) AS row_count
        FROM student_attendance sa
        GROUP BY sa.offer_no
        ) count_subquery ON subquery.offer_no = count_subquery.offer_no
        JOIN programs p ON subquery.program_id = p.program_id
        GROUP BY subquery.emp_name, subquery.course_title, subquery.offer_no, subquery.attendance_date, subquery.total_sessions, count_subquery.row_count, subquery.program_id, p.program_short_name");

        $table = '<table class="table color-table primary-table" style="font-size: 12px;">
                    <thead>
                        <tr>
                            <th>Teacher</th>
                            <th>Course Title</th>
                            <th>Program Short Name</th>
                            <th align="center">Offer No</th>
                            <th align="center">No of Session Entered CMS Record</th>
                            <th>Attendance Date</th>
                        </tr>
                    </thead>
                    <tbody>';

        foreach ($results as $result) {
            $table .= '<tr>
            <td>' . $result->emp_name . '</td>
            <td>' . $result->course_title . '</td>
            <td>' . $result->program_short_name . '</td>
            <td align="center">' . $result->offer_no . '</td>
            <td align="center">' . $result->row_count . '</td>
            <td>' . date('l, F d, Y', strtotime($result->attendance_date)) . '</td>
        </tr>';
        }

        $table .= '</tbody>
        </table>';

        return $table;
    }


    public function examEmpHierarchyCreate(Request $request)
    {
        // DB::table('exam_hierarchy')
        //     ->where('emp_id',$request->hierarchy[1]['emp_id'])
        //     ->where('offerId')
        //     ->delete();

        $pageUrl = $request->input('pageUrl');
        $offerId = $request->input('offerId');
        $offerNo = $request->input('offerNo');
        $emp_id = $request->hierarchy[1]['emp_id'];

        foreach ($request->hierarchy as $row) {

            $post['emp_id'] = $row['emp_id'];
            $post['level_id'] = $row['level_id'];
            $post['level_no'] = $row['level_no'];
            $post['created_at'] = date('Y-m-d');

            DB::insert("insert into exam_hierarchy (id,emp_id,level_id,level_no,created_at,offer_id,offer_no)
                      values (LEAVE_HIERARCHY_FOREGIN_KEY.nextval, '" . $post['emp_id'] . "', '" . $post['level_id'] . "',
                       '" . $post['level_no'] . "','" . $post['created_at'] . "', '" . $offerId . "', '" . $offerNo . "' )");
        }

        $query = DB::table('course_offering_detail')
            ->where('offer_no', $offerNo)
            ->where('offer_id', $offerId)
            ->limit(1)
            ->update(['emp_id' => $emp_id]);

        return redirect($pageUrl)->with('success', 'Exam Hierarchy Created successfully');
    }
}
