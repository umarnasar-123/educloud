<?php

namespace App\Http\Controllers\Scheduling;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;


class ClassMonitoringController extends Controller
{
    public function index()
    {
        $emp_id = Auth::user()->emp_id;
        $offer_type_input = "";
        $project_id_input = "";
        $faculty_id_input = "";
        $offer_type = DB::select('select year a,year b from offer_types order by to_number(substr(year,-4)) desc,sno');
        // dd($offer_type);
        $projects_list = DB::select("select project,project_id from projects
                                    where project_id in (select project_id from table(populate_projects('$emp_id')))
                                    order by project_id");

        $faculty = DB::select("select faculty,faculty_id from faculties
                                where faculty_id in (select faculty_id from table(populate_faculties('$emp_id')))
                                order by faculty_id");
        // dd($faculty);
        return view(
            'scheduling.class_monitoring.print_student_attendence',
            [
                'offer_type' => $offer_type,
                'offer_type_input' => $offer_type_input,
                'project_id_input' => $project_id_input,
                'faculty_id_input' => $faculty_id_input,
                'projects_list' => $projects_list,
                'faculty' => $faculty
            ]
        );
    }
    public function ajaxForProjInput(Request $request)
    {
        $input = $request->all();
        // dd($input['faculty_id']);

        $proj = DB::select("select project,project_id from projects where enable_flag='Y' order by 1");
        // dd($proj);

        $projec = '<option value=""> Choose a Project </option>';
        foreach ($proj as $p) {
            $projec .= '<option value="' . $p->project_id . '">' . $p->project . '</option>';
        }
        return $projec;
    }
    public function ajaxForDeptInput(Request $request)
    {
        $input = $request->all();
        // dd($input['faculty_id']);

        $dept = DB::select("select department_name,department_id from departments where faculty_id='" . $input['faculty_id'] . "'
                        order by 1");

        $depart = '<option value="">Choose a Department</option>';
        foreach ($dept as $d) {
            $depart .= '<option value="' . $d->department_id . '">' . $d->department_name . '</option>';
        }
        return $depart;
    }
    public function ajaxForPrgmInput(Request $request)
    {
        $input = $request->all();
        // dd($input['dept_id']);
        if (isset($input['passout'])) {
            // dd('1');
            $programs = DB::table('programs')
                ->select('program_short_name', 'program_id')
                ->where('faculty_id', $input['faculty_id'])
                ->orderBy('program_short_name')
                ->get();

            $program = '<option value="">Choose a Program</option>';
            foreach ($programs as $p) {
                $program .= '<option value="' . $p->program_id . '">' . $p->program_short_name . '</option>';
            }
            return $program;

        } else {
            // $program = DB::select("select program_name,program_id from programs where dep_id='" . $input['dept_id'] . "'
            //                 order by 1");
            $program = DB::select("select program_id,program_name from programs where department_id ='" . $input['dept_id'] . "' order by 1");
            // dd($program);
            $prog = '<option value="">Choose a Program</option>';
            foreach ($program as $p) {
                $prog .= '<option value="' . $p->program_id . '">' . $p->program_name . '</option>';
            }
            return $prog;
        }

    }
    public function ajaxForSemInput(Request $request)
    {
        $semester = DB::select("select semesters.*, program_semesters.semester_id as pr_sem_id from semesters
                                            left join program_semesters on program_semesters.semester_id = semesters.semester_id
                                            where program_semesters.program_id = '" . $request->program_id . "'");
        // dd($semester);
        $sem = '<option value="">Choose a Semester</option>';
        foreach ($semester as $s) {
            $sem .= '<option value="' . $s->semester_id . '">' . $s->semester_name . '</option>';
        }
        return $sem;
    }

    public function ajaxForSClassCodeInput(Request $request)
    {
        $classCodes = DB::table('main_class_codes as a')
        ->selectRaw("class_code || '  (' || (SELECT semester_name FROM semesters WHERE semester_id = a.semester_id) || ')' AS Class_code, class_code_id")
        ->where('project_id', $request->project_id)
        ->where('program_id', $request->program_id)
        ->orderBy('semester_id')
        ->orderByDesc('class_code_id')
        ->get();
    
        // dd($classCodes);
        $sem = '<option value="">Choose a Class Code</option>';
        foreach ($classCodes as $s) {
            $sem .= '<option value="' . $s->class_code_id . '">' . $s->class_code . '</option>';
        }
        return $sem;
    }



    public function prnStuDataPdf(Request $request)
    {
        $input = $request->all();
        // dd($input);
        $offer_type_input = $input['offer_type'];
        $project_id_input = $input['project_id'];
        $faculty_id_input = $input['faculty_id'];
        // $dept_id_input = $input['dept'];
        // $program_id_input = $input['program'];
        $dept_id_input = null;
        $program_id_input = null;
        $semester_id_input = $input['sem'];
        // dd($project_id_input, $faculty_id_input, $dept_id_input, $program_id_input, $offer_type_input);
        $emp = Auth::user();

        $project_name = DB::select("select project from projects where project_id='" . $project_id_input . "'");
        $faculty_name = DB::select("select faculty from faculties where faculty_id='" . $faculty_id_input . "'");
        $department_name = DB::select("select department_name from departments where department_id='" . $dept_id_input . "'");
        $program_name = DB::select("select program_name from programs where program_id='" . $program_id_input . "'");
        $semester_name = DB::select("select semester_name from semesters where semester_id='" . $semester_id_input . "'");
        $offer_type = DB::select('select year a,year b from offer_types order by to_number(substr(year,-4)) desc,sno');
        // dd($faculty_name, 'faculty_name');
        // $projects_list = DB::select("select project,project_id from projects
        //                             where project_id in (select project_id from table(populate_projects('$emp->emp_id')))
        //                             order by project_id");

        // $faculty = DB::select("select faculty,faculty_id from faculties
        //                     where faculty_id in (select faculty_id from table(populate_faculties('$emp->emp_id')))
        //                     order by faculty_id");
        // $reg_data = DB::select(
        //     "select
        //         a.offer_id,
        //         a.offer_type,
        //         a.project_id,
        //         (select project from projects where project_id=a.project_id) Project,
        //         a.program_id,
        //         (select nvl(program_short_name,program_name) from programs where program_id=a.program_id) program,
        //         b.student_id,
        //         c.STUDENT_CELL_NO, -- extra field
        //         (select student_name from students_enrollment where student_id=b.student_id) as Student_Name,
        //         (select class_code_id from students_enrollment_Report where student_id=b.student_id) as Class_code_id,
        //         (select class_code from students_enrollment_Report where student_id=b.student_id) as Class_code
        //         from all_offerings a,student_course_Registeration b, students_enrollment c
        //         where a.offer_id=b.base_offer_id
        //         and b.student_id=c.student_id -- extra condition
        //         and a.offer_type='" . $offer_type_input . "'
        //         and a.project_id='" . $project_id_input . "'
        //         and (a.faculty_id='" . $faculty_id_input . "' or '" . $faculty_id_input . "' is null)
        //         and (a.department_id='" . $dept_id_input . "' or '" . $dept_id_input . "' is null)
        //         group by a.offer_id,a.offer_type,a.project_id,a.program_id,b.student_id,c.STUDENT_CELL_NO
        //         order by a.offer_id,class_code_id desc,student_name"
        // );

        $indivStuAttenReport = DB::select("
                    SELECT 
                        Student_id,
                        (SELECT student_name FROM students_enrollment WHERE student_id = a.student_id) AS Student_name,
                        offer_no,
                        offer_id,
                        semester_id,
                        section,
                        (SELECT course_title FROM courses 
                        WHERE course_id = (SELECT course_id FROM course_offering_detail WHERE offer_no = a.offer_no)) AS Course_Title,
                        (SELECT emp_name FROM employees 
                        WHERE emp_id = (SELECT emp_id FROM course_offering_detail WHERE offer_no = a.offer_no)) AS Emp_name,
                        NVL(p, 0) + NVL(a, 0) AS total_hrs,
                        PER,
                        p ,
                        a

                    FROM individual_std_attendance_per a
                    WHERE project_id = :project_id
                    AND program_id IN (
                        SELECT program_id FROM programs
                        WHERE faculty_id = :faculty_id
                        AND (department_id = :department_id OR NVL(:department_id, 0) = 0)
                        AND (program_id = :program_id OR NVL(:program_id, 0) = 0)
                    )
                    AND offer_type = :offer_type
                    AND (PER < :per OR NVL(:per, 0) = 0)
                    ORDER BY Student_name ASC
                ", [
            'project_id' => $project_id_input,
            'faculty_id' => $faculty_id_input,
            'department_id' => $dept_id_input,
            'program_id' => null,
            'offer_type' => $offer_type_input,
            'per' => 0  // You can replace this with the required percentage filter
        ]);
        // dd($indivStuAttenReport);
        $formattedData = [];

        foreach ($indivStuAttenReport as $row) {
            $studentId = $row->student_id;

            if (!isset($formattedData[$studentId])) {
                $formattedData[$studentId] = [
                    "student_id" => $row->student_id,
                    "student_name" => $row->student_name,
                    "Total_courses" => 0,
                    "courses" => []
                ];
            }

            $formattedData[$studentId]["courses"][] = [
                "offer_no" => $row->offer_no,
                "course_title" => $row->course_title,
                "emp_name" => $row->emp_name,
                "total_hrs" => $row->total_hrs,
                "present_hrs" => $row->p,
                "absent_hrs" => $row->a,
                "per" => $row->per
            ];
            $formattedData[$studentId]["Total_courses"] = count($formattedData[$studentId]["courses"]);
        }

        $formattedData = array_values($formattedData);

        // dd($formattedData);
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('scheduling.class_monitoring.pdf-reports.print-student-attendence-sheet-pdf', [
            'offer_type' => $offer_type,
            'offer_type_input' => $offer_type_input,
            'project_name' => $project_name[0]->project,
            'faculty_name' => $faculty_name[0]->faculty,
            'department_name' => $department_name[0]->department_name ?? null,
            'program_name' => $program_name[0]->program_name ?? null,
            'semester_name' => $semester_name[0]->semester_name ?? null,
            'formattedData' => $formattedData,
            'emp' => $emp,

        ])->setPaper('a4', 'portrait');

        return $pdf->stream('Student-attendence-sheet.pdf');
    }
}