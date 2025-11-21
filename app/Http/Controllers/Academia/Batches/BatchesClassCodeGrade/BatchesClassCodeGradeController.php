<?php

namespace App\Http\Controllers\Academia\Batches\BatchesClassCodeGrade;

use App\Http\Controllers\Controller;
use App\Models\ProgramAccessToProject;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class BatchesClassCodeGradeController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {

//        $emp_id = Auth::user()->emp_id;
//        $batchGrade = DB::select('select ROWIDTOCHAR(ROWID),
//        "PROJECT_ID",
//        (SELECT nvl(project_short_name,PROJECT) FROM PROJECTS WHERE PROJECT_ID=A.PROJECT_ID) PROJECT,
//        "PROGRAM_ID",
//        (SELECT nvl(program_short_name,PROGRAM_NAME) FROM PROGRAMS WHERE PROGRAM_ID=A.PROGRAM_ID) PROGRAM,
//        (select nvl(FACULTY_SHORT_NAME,faculty) from faculties where faculty_id=(select faculty_id from programs where program_id=a.program_id)) as Faculty,
//        SEMESTER_ID,
//        (SELECT SEMESTER_NAME FROM SEMESTERS WHERE SEMESTER_ID=A.SEMESTER_ID) CLASS,
//        "CLASS_CODE_ID",
//        "CLASS_CODE",
//        credit_hrs,
//        "CLASS_STATUS"
//        from "MAIN_CLASS_CODES" A
//        where project_id in (select project_id from table(populate_projects('.$emp_id.')))
//        and program_id in (select program_id from departments where department_id in (select department_id from  table(populate_departments('.$emp_id.'))))
//        order by class_code_id desc');
//        dd(count($batchGrade));

        isset($request->class_code_id) && $request->class_code_id ? $class_code_id = $request->class_code_id : $class_code_id = '';
        isset($request->class_code) && $request->class_code ? $class_code = $request->class_code : $class_code = '';
        isset($request->program_short_name) && $request->program_short_name ? $program_short_name = $request->program_short_name : $program_short_name = '';
        isset($request->semester_id) && $request->semester_id ? $semester_name = $request->semester_id : $semester_name = '';
        isset($request->credit_hrs) && $request->credit_hrs ? $credit_hrs = $request->credit_hrs : $credit_hrs = '';
        $credit_hrs == -1 ? $credit_hrs = 0 : $credit_hrs;
        isset($request->project_id) && $request->project_id ? $project_id = $request->project_id : $project_id = '';
        isset($request->faculty_id) && $request->faculty_id ? $faculty_id = $request->faculty_id : $faculty_id = '';
        isset($request->year) && $request->year ? $year = $request->year : $year = '';
        isset($request->sessions) && $request->sessions ? $sessions = $request->sessions : $sessions = '';
        isset($request->program_type) && $request->program_type ? $program_type = $request->program_type : $program_type = '';
        isset($request->class_status) && $request->class_status ? $class_status = $request->class_status : $class_status = '';

        $batches = DB::table('main_class_codes')
            ->join('programs', 'programs.program_id', '=', 'main_class_codes.program_id')
            ->join('projects', 'projects.project_id', '=', 'main_class_codes.project_id')
            ->join('faculties', 'faculties.faculty_id', '=', 'programs.faculty_id')
            ->join('semesters', 'semesters.semester_id', '=', 'main_class_codes.semester_id')
            ->when($class_code_id, function ($query, $class_code_id) {
                return $query->where('main_class_codes.class_code_id', '=', $class_code_id);
            })
            ->when($class_code, function ($query, $class_code) {
                return $query->where('main_class_codes.class_code', '=', $class_code);
            })
            ->when($program_short_name, function ($query, $program_short_name) {
                return $query->where('programs.program_short_name', 'like', '%' . $program_short_name . '%');
            })
            ->when($semester_name, function ($query, $semester_name) {
                return $query->where('main_class_codes.semester_id', '=', $semester_name);
            })
            ->when($credit_hrs, function ($query, $credit_hrs) {
                return $query->where('main_class_codes.credit_hrs', '=', $credit_hrs);
            })
            ->when($project_id, function ($query, $project_id) {
                return $query->where('main_class_codes.project_id', '=', $project_id);
            })
            ->when($faculty_id, function ($query, $faculty_id) {
                return $query->where('faculties.faculty_id', '=', $faculty_id);
            })
            ->when($year, function ($query, $year) {
                return $query->where('main_class_codes.year', '=', $year);
            })
            ->when($sessions, function ($query, $sessions) {
                return $query->where('main_class_codes.sessions', '=', $sessions);
            })
            ->when($program_type, function ($query, $program_type) {
                return $query->where('programs.program_type','=', $program_type);
            })
            ->when($class_status, function ($query, $class_status) {
                return $query->where('main_class_codes.class_status', '=', $class_status);
            })
            ->select('main_class_codes.*', 'programs.program_id as pr_id', 'programs.program_short_name','programs.program_type', 'semesters.semester_id as sem_id', 'semesters.semester_name', 'faculties.faculty_id as fac_id', 'faculties.faculty_short_name', 'projects.project_id as proj_id', 'projects.project_short_name')
            ->orderBy('main_class_codes.class_code_id', 'desc')
            ->paginate(10);



        return view('academia.batches.batch_grade_criteria.index', ['batches' => $batches]);
    }



    public function edit($id) {
        // dd($id);
        $emp_id = Auth::user()->emp_id;

        $grades = DB::select('select
ROWIDTOCHAR(ROWID) as row_id,
"CLASS_CODE_ID",
(select class_code from main_class_codes where class_code_id=a.class_code_id) as Class_code,
"MIN_GRADE",
"MAX_GRADE",
"GRADE",
"GPA"
from "CLASS_CODE_GRADE_CRIETERIA" a
where class_code_id='.$id.'
order by min_grade');

    //    dd($grades);
$c_code=$id;
        return view('academia.batches.batch_grade_criteria.batch_grade_edit', [ 'grades'=>$grades,'c_code'=>$c_code]);
    }

    public function update(Request $request,$id) {
//        dd($request->batch_grade);
// dd($request);
        echo '<pre>';
        foreach ($request->batch_grade as $key=>$item) {

            // $values = array(
            //     'class_code_id' => 3306,
            //     'min_grade' => 30,
            //     'max_grade' => 45,
            //     'grade' => 'M',
            //     'gpa' => 1.1,
            // );
//            print_r($values);

            DB::table('CLASS_CODE_GRADE_CRIETERIA')->limit(1)->update($item);
        }
        exit();
//        $values = array('semester_name' => $request->semester_name, 'sno' => $request->sno);
//        DB::table('semesters')->where('semester_id', $id)->limit(1)->update($values);
//        return redirect()->route('semester-list');

//        dd('hi');
    }




}
