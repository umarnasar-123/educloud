<?php

namespace App\Http\Controllers\Academia\Batches\BatchDefinition;

use App\Http\Controllers\Controller;
use App\Models\ProgramAccessToProject;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class BatchDefinitionController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        // isset($request->class_code_id) && $request->class_code_id ? $class_code_id = $request->class_code_id : $class_code_id = '';
        // isset($request->class_code) && $request->class_code ? $class_code = $request->class_code : $class_code = '';
        // isset($request->program_short_name) && $request->program_short_name ? $program_short_name = $request->program_short_name : $program_short_name = '';
        // isset($request->semester_id) && $request->semester_id ? $semester_name = $request->semester_id : $semester_name = '';
        // isset($request->credit_hrs) && $request->credit_hrs ? $credit_hrs = $request->credit_hrs : $credit_hrs = '';
        // $credit_hrs == -1 ? $credit_hrs = 0 : $credit_hrs;
        // isset($request->project_id) && $request->project_id ? $project_id = $request->project_id : $project_id = '';
        // isset($request->faculty_id) && $request->faculty_id ? $faculty_id = $request->faculty_id : $faculty_id = '';
        // isset($request->year) && $request->year ? $year = $request->year : $year = '';
        // isset($request->sessions) && $request->sessions ? $sessions = $request->sessions : $sessions = '';
        // isset($request->program_type) && $request->program_type ? $program_type = $request->program_type : $program_type = '';
        // isset($request->class_status) && $request->class_status ? $class_status = $request->class_status : $class_status = '';

        // $batches = DB::table('main_class_codes')
        //     ->join('programs', 'programs.program_id', '=', 'main_class_codes.program_id')
        //     ->join('projects', 'projects.project_id', '=', 'main_class_codes.project_id')
        //     ->join('faculties', 'faculties.faculty_id', '=', 'programs.faculty_id')
        //     ->join('semesters', 'semesters.semester_id', '=', 'main_class_codes.semester_id')
        //     ->when($class_code_id, function ($query, $class_code_id) {
        //         return $query->where('main_class_codes.class_code_id', '=', $class_code_id);
        //     })
        //     ->when($class_code, function ($query, $class_code) {
        //         return $query->where('main_class_codes.class_code', '=', $class_code);
        //     })
        //     ->when($program_short_name, function ($query, $program_short_name) {
        //         return $query->where('programs.program_short_name', 'like', '%' . $program_short_name . '%');
        //     })
        //     ->when($semester_name, function ($query, $semester_name) {
        //         return $query->where('main_class_codes.semester_id', '=', $semester_name);
        //     })
        //     ->when($credit_hrs, function ($query, $credit_hrs) {
        //         return $query->where('main_class_codes.credit_hrs', '=', $credit_hrs);
        //     })
        //     ->when($project_id, function ($query, $project_id) {
        //         return $query->where('main_class_codes.project_id', '=', $project_id);
        //     })
        //     ->when($faculty_id, function ($query, $faculty_id) {
        //         return $query->where('faculties.faculty_id', '=', $faculty_id);
        //     })
        //     ->when($year, function ($query, $year) {
        //         return $query->where('main_class_codes.year', '=', $year);
        //     })
        //     ->when($sessions, function ($query, $sessions) {
        //         return $query->where('main_class_codes.sessions', '=', $sessions);
        //     })
        //     ->when($program_type, function ($query, $program_type) {
        //         return $query->where('programs.program_type','=', $program_type);
        //     })
        //     ->when($class_status, function ($query, $class_status) {
        //         return $query->where('main_class_codes.class_status', '=', $class_status);
        //     })
        //     ->select('main_class_codes.*', 'programs.program_id as pr_id', 'programs.program_short_name','programs.program_type', 'semesters.semester_id as sem_id', 'semesters.semester_name', 'faculties.faculty_id as fac_id', 'faculties.faculty_short_name', 'projects.project_id as proj_id', 'projects.project_short_name')
        //     ->orderBy('main_class_codes.class_code_id', 'desc')
        //     ->paginate(10);
//        $batches = DB::table('main_class_codes')
//            ->join('programs', 'programs.program_id', '=', 'main_class_codes.program_id')
//            ->join('projects', 'projects.project_id', '=', 'main_class_codes.project_id')
//            ->join('faculties', 'faculties.faculty_id', '=', 'programs.faculty_id')
//            ->join('semesters', 'semesters.semester_id', '=', 'main_class_codes.semester_id')
//            ->leftJoin('class_code_semester_courses', 'class_code_semester_courses.class_code_id', '=', 'main_class_codes.class_code_id')
//            ->leftJoin('COURSE_PREREQUISITE', 'class_code_semester_courses.course_id', '=', 'COURSE_PREREQUISITE.course_id')
//            ->leftJoin('courses', 'class_code_semester_courses.course_id', '=', 'courses.course_id')
//            ->select(
//                'main_class_codes.class_code_id',
//                'main_class_codes.program_id',
//                'main_class_codes.project_id',
//                'main_class_codes.semester_id',
//                'main_class_codes.class_code',  // Add class_code to SELECT
//                'main_class_codes.credit_hrs',  // Add class_code to SELECT
//                'main_class_codes.year',  // Add class_code to SELECT
//                'main_class_codes.sessions',  // Add class_code to SELECT
//                'main_class_codes.class_status',  // Add class_code to SELECT
//
//                // ... (add other non-aggregated columns)
//                'programs.program_id as pr_id',
//                'programs.program_short_name',
//                'programs.program_type',
//                'semesters.semester_id as sem_id',
//                'semesters.semester_name',
//                'faculties.faculty_id as fac_id',
//                'faculties.faculty_short_name',
//                'projects.project_id as proj_id',
//                'projects.project_short_name',
//                DB::raw('SUM(to_number(courses.credit_hrs)) as batch_credit_hrs')
//            )
//            ->groupBy(
//                'main_class_codes.class_code_id',
//                'main_class_codes.program_id',
//                'main_class_codes.project_id',
//                'main_class_codes.semester_id',
//                'main_class_codes.class_code',
//                'main_class_codes.credit_hrs',
//                'main_class_codes.year',
//                'main_class_codes.sessions',
//                'main_class_codes.class_status',  // Add class_code to SELECT
//                // Add class_code to SELECT
//                // Add class_code to SELECT
//                // Add class_code to SELECT
//                // Add class_code to GROUP BY
//                // ... (add other non-aggregated columns)
//                'programs.program_id',
//                'programs.program_short_name',
//                'programs.program_type',
//                'semesters.semester_id',
//                'semesters.semester_name',
//                'faculties.faculty_id',
//                'faculties.faculty_short_name',
//                'projects.project_id',
//                'projects.project_short_name'
//            )
//            ->orderBy('main_class_codes.class_code_id', 'desc')
//            ->get();

        $batches = DB::table('main_class_codes')
            ->join('programs', 'programs.program_id', '=', 'main_class_codes.program_id')
            ->join('projects', 'projects.project_id', '=', 'main_class_codes.project_id')
            ->join('faculties', 'faculties.faculty_id', '=', 'programs.faculty_id')
            ->join('semesters', 'semesters.semester_id', '=', 'main_class_codes.semester_id')
            ->leftJoin('class_code_semester_courses', 'class_code_semester_courses.class_code_id', '=', 'main_class_codes.class_code_id')
            ->leftJoin('COURSE_PREREQUISITE', 'class_code_semester_courses.course_id', '=', 'COURSE_PREREQUISITE.course_id')
            ->leftJoin('courses', 'class_code_semester_courses.course_id', '=', 'courses.course_id')
            ->select(
                'main_class_codes.class_code_id',
                'main_class_codes.program_id',
                'main_class_codes.project_id',
                'main_class_codes.semester_id',
                'main_class_codes.class_code',
                'main_class_codes.credit_hrs',
                'main_class_codes.year',
                'main_class_codes.sessions',
                'main_class_codes.class_status',
                'programs.program_id as pr_id',
                'programs.program_short_name',
                'programs.program_type',
                'semesters.semester_id as sem_id',
                'semesters.semester_name',
                'faculties.faculty_id as fac_id',
                'faculties.faculty_short_name',
                'projects.project_id as proj_id',
                'projects.project_short_name',
                DB::raw("SUM(CASE WHEN REGEXP_LIKE(courses.credit_hrs, '^[0-9]+$') THEN TO_NUMBER(courses.credit_hrs) ELSE 0 END) as batch_credit_hrs")
            )
            ->groupBy(
                'main_class_codes.class_code_id',
                'main_class_codes.program_id',
                'main_class_codes.project_id',
                'main_class_codes.semester_id',
                'main_class_codes.class_code',
                'main_class_codes.credit_hrs',
                'main_class_codes.year',
                'main_class_codes.sessions',
                'main_class_codes.class_status',
                'programs.program_id',
                'programs.program_short_name',
                'programs.program_type',
                'semesters.semester_id',
                'semesters.semester_name',
                'faculties.faculty_id',
                'faculties.faculty_short_name',
                'projects.project_id',
                'projects.project_short_name'
            )
            ->orderBy('main_class_codes.class_code_id', 'desc')
            ->get();

        return view('academia.batches.batch_definition.index', ['batches' => $batches]);
    }

    public function refreshCourses(Request $request)
    {
        $get_old_courses = DB::table('CLASS_CODE_SEMESTER_COURSES')->where('class_code_id', '=', $request->bactch_course_id)->get();
        $get_batch_semester = DB::table('main_class_codes')->where('class_code_id', '=', $request->class_code_id)->select('semester_id')->first();

        $class_code_id = $request->class_code_id;

        foreach ($get_old_courses as $item) {
            $values = array(
                'class_code_id' => $class_code_id,
                'semester_id' => $item->semester_id,
                'course_id' => $item->course_id
            );
            DB::table('CLASS_CODE_SEMESTER_COURSES')->insert($values);
        }


        return redirect()->back()->with('success', 'Added Successfully');
    }

    public function refreshGradeCriteria(Request $request)
    {
        $class_code_id = $request->class_code_id;  // Assign the value of :p710_rowid
        $p710ProjectId = $request->project_id;  // Assign the value of :p710_project_id
        $p710ProgramId = $request->program_id;  // Assign the value of :p710_program_id
        $p710GradesFromBatchId = $request->bactch_course_id;  // Assign the value of :p710_courses_from_batch_id

        $vClassCode = DB::table('main_class_codes')->where('class_code_id', '=', $class_code_id)->first();

        $vPreClassCode = DB::table('main_class_codes')->where('project_id', $p710ProjectId)
            ->where('program_id', $p710ProgramId)
            ->where('class_code_id', '<>', $vClassCode->class_code_id)
            ->max('class_code_id');

        if ($p710GradesFromBatchId !== null) {
            $classCodeGradeCriteria = DB::table('class_code_grade_crieteria')->where('class_code_id', $p710GradesFromBatchId)->get();
        } else {
            $classCodeGradeCriteria = DB::table('class_code_grade_crieteria')->where('class_code_id', $vPreClassCode)->get();
        }

        foreach ($classCodeGradeCriteria as $criteria) {
            DB::table('class_code_grade_crieteria')->insert([
                'class_code_id' => $vClassCode->class_code_id,
                'min_grade' => $criteria->min_grade,
                'max_grade' => $criteria->max_grade,
                'grade' => $criteria->grade,
                'gpa' => $criteria->gpa,
            ]);
        }

        // Set $p710GradesFromBatchId to null
        $p710GradesFromBatchId = null;
        return redirect()->back()->with('success', 'Added Successfully');
    }

    public function create()
    {
        //        $projects = DB::table('projects')->select('project_id', 'project')->get();
        $emp_id = Auth::user()->emp_id;
        //        dd(Auth::user()->emp_id);

        $projects = DB::select("select project,project_id from projects where project_id in (select project_id from table(populate_projects('$emp_id'))) order by project_id");

        $faculties = DB::select("select faculty_id,faculty from faculties where faculty_id in (select faculty_id from table(populate_faculties('$emp_id'))) order by faculty_id");

        $programs = DB::select('select * from programs');

        return view('academia.batches.batch_definition.batch_create', ['faculties' => $faculties, 'projects' => $projects, 'programs' => $programs]);
    }

    public function store(Request $request)
    {
        $last_record = DB::select("select nvl(max(CLASS_CODE_ID),0)+1 as  CLASS_CODE_ID from MAIN_CLASS_CODES");
        //            DB::table('MAIN_CLASS_CODES')->latest('CLASS_CODE_ID')->first();
        $last_record_id = $last_record[0]->class_code_id;

        $request->validate([
            'project_id' => 'required',
            'faculty_id' => 'required',
            'dept_id' => 'required',
            'program_id' => 'required',
            'semester_id' => 'required',
            'CLASS_CODE' => 'required',
            'BATCH_ENROLLMENT_DATE' => 'required',
            'BUDGETED_SEATS' => 'required',
            'CREDIT_HRS' => 'required',
            'CLASS_STATUS' => 'required',
            'SESSIONS' => 'required',
            'YEARS' => 'required',
        ]);

        //Check if class code already exists
        $check_class_code = DB::table('MAIN_CLASS_CODES')->where('CLASS_CODE', '=', $request->CLASS_CODE)->first();

        if ($check_class_code === null) {
            $values = array(
                'project_id' => $request->project_id,
                //                'faculty_id' => $request->faculty_id,
                'program_id' => $request->program_id,
                'semester_id' => $request->semester_id,
                'class_code_id' => $last_record_id,
                'CLASS_CODE' => $request->CLASS_CODE,
                'CLASS_STATUS' => $request->CLASS_STATUS,
                'CREDIT_HRS' => $request->CREDIT_HRS,
                'BATCH_ENROLLMENT_DATE' => $request->BATCH_ENROLLMENT_DATE,
                'YEAR' => $request->YEARS,
                'SESSIONS' => $request->SESSIONS,
                //                'faculty_id' => $request->faculty_id,
                //                'dept_id' => $request->dept_id,
                'BUDGETED_SEATS' => $request->BUDGETED_SEATS,
            );
            DB::table('MAIN_CLASS_CODES')->insert($values);
        } else {
            return redirect()->back()->withErrors(['match' => 'Class Code Already Exists']);
        }
        return redirect()->back()->with('success', 'Added Successfully');
    }

    public function edit(Request $request)
    {
        $emp_id = Auth::user()->emp_id;
        $faculty = $request->faculty;
        $row_id = $request->row_id;

        $projects = DB::select("select project,project_id from projects where project_id in (select project_id from table(populate_projects('$emp_id')))
                                order by project_id");

        $faculties = DB::select("select faculty_id,faculty from faculties where faculty_id in (select faculty_id from table(populate_faculties('$emp_id')))
                                order by faculty_id");

        $faculties_id = DB::select("select faculty_id,faculty from faculties where faculty_short_name ='" . $faculty . "'");
        $programs = DB::select('select * from programs');
        $data = DB::table('MAIN_CLASS_CODES')->where('class_code_id', '=', $request->c_c_id)->first();

        $fee_list = DB::select("select class_code_id,
        (select class_code from main_Class_codes where class_code_id=a.class_code_id) as Class_Code,
        SEMESTER_ID,
        (select semester_name from semesters where semester_id=a.semester_id) as Semester,
        INSTALLMENT_NO, MONTH, detail_account_id,
        (select detail_account_title from detail_chart_of_accounts where detail_account_id=a.detail_account_id) as Account_Name,
        Amount, Per_Course_Fee, Per_Crhr_Fee
        from CLASS_CODE_SEMESTER_FEE a where class_code_id='" . $request->c_c_id . "'
        order by semester_id,month,installment_no,detail_account_id");

        $fee_semester = DB::select("SELECT DISTINCT semester_id  FROM CLASS_CODE_SEMESTER_FEE WHERE class_code_id='" . $request->c_c_id . "' ");

        $batch_grade_criteria = DB::select("select ROWIDTOCHAR(rowid) as id,CLASS_CODE_ID,MIN_GRADE,MAX_GRADE,
        GRADE,GPA from CLASS_CODE_GRADE_CRIETERIA where class_code_id='" . $request->c_c_id . "'
        order by min_grade
        ");

        $c_code = $request->c_c_id;
        $department_id = DB::select("   select department_id as v_id from programs
        where program_id in (select program_id from main_class_codes where class_code_id='" . $c_code . "')");

        $d_id = $department_id[0]->v_id;
        $fac_id = DB::select("select faculty_id as v_id from programs
        where program_id in (select program_id from main_class_codes where class_code_id='" . $c_code . "')");

        $f_id = $fac_id[0]->v_id;

        $batch_wise = DB::select("
                SELECT a.semester_id,
                (SELECT semester_name FROM semesters WHERE semester_id = a.semester_id) AS Semester,
                a.course_id,
                (SELECT course_code FROM courses WHERE course_id = a.course_id) AS course_Code,
                (SELECT course_title FROM courses WHERE course_id = a.course_id) AS course_Title,
                (SELECT to_number(credit_hrs) FROM courses WHERE course_id = a.course_id) AS credit_hrs,
                (SELECT total_marks FROM courses WHERE course_id = a.course_id) AS total_marks,
                RTRIM (XMLAGG (XMLELEMENT (e, b.PREREQUISITE_COURSE_ID || ',')).EXTRACT ('//text()'), ',') AS PreReq
                FROM class_code_semester_courses a
                LEFT JOIN COURSE_PREREQUISITE b ON a.course_id = b.course_id
                WHERE a.class_code_id = '" . $request->c_c_id . "'
                GROUP BY a.semester_id, a.course_id
                ORDER BY a.semester_id ASC
            ");


        $semester = DB::table('class_code_semester_courses as sc')
            ->select('sc.semester_id as semester_id', 's.semester_name as semester_name')
            ->join('semesters as s', 's.semester_id', '=', 'sc.semester_id')
            // ->where('sc.class_code_id', $request->c_c_id)
            ->distinct()
            ->orderBy('sc.semester_id', 'asc')
            ->get();

        $semester_listing = DB::table('class_code_semester_courses as sc')
            ->select('sc.semester_id as semester_id', 's.semester_name as semester_name')
            ->join('semesters as s', 's.semester_id', '=', 'sc.semester_id')
            ->where('sc.class_code_id', $request->c_c_id)
            ->distinct()
            ->orderBy('sc.semester_id', 'asc')
            ->get();

        return view('academia.batches.batch_definition.batch_edit', [
            'data' => $data,
            'projects' => $projects,
            'programs' => $programs,
            'faculties' => $faculties,
            'faculty' => $faculty,
            'fee_list' => $fee_list,
            'batch_grade_criteria' => $batch_grade_criteria,
            'c_code' => $c_code,
            'batch_wise' => $batch_wise,
            'semester' => $semester,
            'semester_listing' => $semester_listing,
            'fee_semester' => $fee_semester,
            'faculties_id' => $faculties_id,
            'emp_id' => $emp_id,
            'd_id' => $d_id,
            'f_id' => $f_id,
            'row_id' => $row_id
        ]);
    }

    public function updateClassCode(Request $request)
    {
        $today_date = Carbon::now();
        $emp = $request->session()->get('userinfo');
        $entry_date = date('Y-m-d', strtotime($request->BATCH_ENROLLMENT_DATE));
        $update_semester = DB::statement("
    UPDATE main_class_codes
    SET project_id='{$request->project_id}',
        program_id='{$request->program_id}',
        class_code='{$request->class_code}',
        semester_id='{$request->semester_id}',
        class_status='{$request->CLASS_STATUS}',
        credit_hrs='{$request->CREDIT_HRS}',
        batch_enrollment_date='{$entry_date}',
        year='{$request->YEARS}',
        updated_by='{$emp->emp_id}',
        updated_date='{$today_date}',
        budgeted_seats='{$request->BUDGETED_SEATS}'
    WHERE class_code_id='{$request->class_code_id}'
");
        return redirect()->back()->with('success', 'Updated Successfully');
    }

    public function deleteGradeCriteria(Request $request)
    {
        DB::table('class_code_grade_crieteria')->where('class_code_id', $request->c_c_id)->delete();
        return redirect()->back()->with('success', 'Deleted Successfully');
    }

    public function update(Request $request, $id)
    {
        $values = array('semester_name' => $request->semester_name, 'sno' => $request->sno);
        DB::table('semesters')->where('semester_id', $id)->limit(1)->update($values);

        return redirect()->route('semester-list');
    }

    public function deleteUpdatedSelected(Request $request)
    {
        // dd($request);
        $data = [];
        if (isset($request->update)) {

            if (!empty($request->rowid)) {

                foreach ($request->rowid as $key => $value) {
                    // dd($value);
                    $data[] = DB::table('class_code_grade_crieteria')->where('ROWID', $value)->first();
                    // $data[]=[
                    //     'SECTION' => $request->section[$key],
                    // 'CLASS_STATUS' => $request->cStatus[$key],
                    // 'MAX_CAPACITY' => $request->max_cap[$key],
                    // 'emp_id' => $request->id_teacher[$key]
                    // ];

                    DB::table('class_code_grade_crieteria')->where('rowid', $value)->update([
                        // Add fields you want to update here
                        'min_grade' => $request->min_grade[$key],
                        'max_grade' => $request->max_grade[$key],
                        'grade' => $request->grade[$key],
                        'gpa' => $request->gpa[$key]
                    ]);
                }

                return redirect()->back()->with('success', 'Selected Offered Courses updated successfully');
            } else {

                return redirect()->back()->with('errors', 'No records selected for update');
            }
        } else {
            if (!empty($request->rowid)) {
                foreach ($request->rowid as $key => $value) {
                    // $data[]=DB::table('class_code_grade_crieteria')->where('ROWID', $value)->first();

                    // DB::table('class_code_grade_crieteria')->whereIn('ROWID', $value)->delete();
                    $data[] = DB::table('class_code_grade_crieteria')->where('ROWID', $value)->delete();
                }
                return redirect()->back()->with('success', 'Selected Offered Course deleted successfully');
            } else {
                return redirect()->back()->with('error', 'No programs selected for deletion');
            }
        }
    }

    public function addNewGadeCriteria(Request $request)
    {
        $add = DB::table('class_code_grade_crieteria')->insert([
            'class_code_id' => $request->class_code_id,
            'min_grade' => $request->min_grade,
            'max_grade' => $request->max_grade,
            'grade' => $request->grade,
            'gpa' => $request->gpa,
        ]);

        return redirect()->back()->with('success', 'Added New Grade Successfully');
    }

    public function updateBatchFrade(Request $request)
    {
        //    $values = array( 'min_grade' => $request->min_grade, 'max_grade' => $request->max_grade,'grade' => $request->grade, 'gpa' => $request->gpa);
        ////    dd($values);
        //    DB::table('class_code_grade_crieteria')->where('class_code_id', $request->class_code)->limit(1)->update($values);
        //    return redirect('')class_code_grade_crieteria
        //
        //    $update_semester = DB::statement("
        //    UPDATE class_code_grade_crieteria
        //    SET min_grade='{$request->min_grade}',
        //        max_grade='{$request->max_grade}',
        //        grade='{$request->grade}',
        //        gpa='{$request->gpa}'
        //    WHERE class_code_id='{$request->class_code}'");

        //
        //   $data= DB::table('class_code_grade_crieteria')
        //        ->where('rowid', $request->rowid)->first();
        //
        DB::table('class_code_grade_crieteria')
            ->where('rowid', $request->rowid)
            ->update([
                'min_grade' => $request->min_grade,
                'max_grade' => $request->max_grade,
                'grade' => $request->grade,
                'gpa' => $request->gpa
            ]);

        return back()->with('success', 'Updated Successfully');
        //    return redirect('/batch/definition/edit?_token=GAkkVRGcVgP2By6kwuQlQtNH5WWQceruQVWt5d4C&c_c_id='.$request->class_code.'&submit=submitbtn')->with('success','Updated Successfully');
        //        return redirect('/studentcenter/studentexam/e-grade-exam-entry-list?searchstudents='.$request->student_id.'&submitbtn=submitbtn')->with('success','Updated Successfully');
    }
    public function addBatchGrade(Request $request)
    {
        //    $v_class_code_id = 123; // Replace with the actual value for class_code_id

        // Create a new instance of the model and set the values

        $values = array(
            'min_grade' => $request->min_grade,
            'max_grade' => $request->max_grade,
            'grade' => $request->grade,
            'gpa' => $request->gpa,
            'class_code_id' => $request->class_code,
        );

        DB::table('class_code_grade_crieteria')->insert($values);
        return redirect()->back()->with('success', 'Added Successfully');
    }

    public function getDpt(Request $request)
    {

        $data = DB::select("select * from departments where faculty_id = '$request->faculty_id'");
        return response()->json($data);
    }

    public function getPrgList(Request $request)
    {
        //         $data = DB::select("
        //                                         select nvl(program_short_name,program_name) program_name,program_id
        // from programs
        // where faculty_id='$request->faculty_id'
        // ---and department_id in (select department_id from table(populate_departments('$emp_id')))
        // order by program_name
        //                                         ");
        //        $data = DB::select("select *
        //                                        from programs
        //
        //                                        where faculty_id = '$request->faculty_id' ");
        if (!isset($request->project_id)) {
            $data = DB::select("select program_name,programs.program_id, program_short_name from programs,programs_accessible_in_project
                                where programs.program_id=programs_accessible_in_project.program_id and faculty_id='$request->faculty_id'
                                order by programs.program_name");
        } else {
            $data = DB::select("select program_name,programs.program_id, program_short_name from programs,programs_accessible_in_project
                                where programs.program_id=programs_accessible_in_project.program_id and   project_id=to_number('$request->project_id')
                                and faculty_id='$request->faculty_id' order by programs.program_name");
        }

        return response()->json($data);
    }
    //    public function getPrgList(Request $request){
    //
    //        $data = DB::select("select *
    //                                        from programs
    //                                        where department_id = '$request->department_id'");
    //
    //        return response()->json($data);
    //    }

    public function getSemList(Request $request)
    {
        $data = DB::select("select semesters.semester_name,semesters.semester_id
        from semesters,program_semesters
        where semesters.semester_id=program_semesters.semester_id
        and program_id='$request->program_id'
        order by semester_id ");

        return response()->json($data);
    }

    public function getClassCode(Request $request)
    {
        $data = DB::select("select class_code,class_code_id
        from main_class_codes
        where project_id='$request->project_id'
        and program_id='$request->program_id'
        order by class_code");
        //  DB::table('MAIN_CLASS_CODES')->where('program_id', '=', $request->program_id)->get();

        return response()->json($data);
    }
}
