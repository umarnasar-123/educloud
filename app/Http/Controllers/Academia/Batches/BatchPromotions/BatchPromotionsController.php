<?php

namespace App\Http\Controllers\Academia\Batches\BatchPromotions;

use App\Http\Controllers\Controller;
use App\Models\ProgramAccessToProject;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class BatchPromotionsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {

//        select
//"ROWID",
//"PROJECT_ID",
//"PROGRAM_ID",
//"SEMESTER_ID",
//"CLASS_CODE_ID",
//"CLASS_CODE",
//"CLASS_STATUS",
//"CREDIT_HRS",
//"BATCH_ENROLLMENT_DATE",
//"YEAR",
//(select count(*) from students_enrollment where status='Active' and class_code_id=a.class_code_id) Strength
//from "MAIN_CLASS_CODES" a
//where project_id is not null
//    and project_id=:P750_PROJECT_id
//    and program_id=:P750_PROGRAM_ID
//    and class_status='Running'
//order by semester_id,class_code_id desc
//        dd('1');
// dd($request);

$emp_id = Auth::user()->emp_id;

$project_id="";
$faculty_id="";
$program_id="";
$programs=[];
$projects = DB::select("select project,project_id
from projects
where project_id in (select project_id from table(populate_projects('$emp_id')))
order by project_id");


                                        $faculties = DB::select("select faculty_id,faculty
                                        from faculties
                                        where faculty_id in (select faculty_id from table(populate_faculties('$emp_id')))
                                        order by faculty_id");
$project_id=$request->project_id;
$faculty_id=$request->faculty_id;
$program_id=$request->program_id;
        if (isset($request->program_id) && $request->program_id) {
        //    dd($request->program_id);

            $pr_sem = DB::table('semesters')
                ->leftJoin('program_semesters', 'program_semesters.semester_id', '=', 'semesters.semester_id')
                ->where('program_semesters.program_id', '=', $request->program_id)
                ->get();
//            dd($pr_sem);

$programs =DB::select("
select nvl(program_short_name,program_name) program_name,program_id
from programs
where faculty_id='$faculty_id'
---and department_id in (select department_id from table(populate_departments('$emp_id')))
order by program_name
");
// dd($programs);
            $batch_info = DB::select("select
                                ROWIDTOCHAR(ROWID),
                                PROJECT_ID,
                                PROGRAM_ID,
                                SEMESTER_ID,
                                CLASS_CODE_ID,
                                CLASS_CODE,
                                CLASS_STATUS,
                                CREDIT_HRS,
                                BATCH_ENROLLMENT_DATE,
                                YEAR,
                                (select count(*) from students_enrollment where status='Active' and class_code_id=a.class_code_id) Strength
                                from MAIN_CLASS_CODES a
                                where project_id is not null
                                and project_id='$request->project_id'
                                and program_id='$request->program_id'
                                and class_status='Running'
                                order by semester_id,class_code_id desc
                                ");

    //    dd($batch_info);

            return view('academia.batches.batch_promotion.index', ['faculties' =>$faculties,'programs' => $programs,'batch_info' => $batch_info
            , 'pr_sem' => $pr_sem,'projects'=>$projects , 'project_id'=>$project_id
            , 'faculty_id'=>$faculty_id
            , 'program_id'=>$program_id]);

        }


        return view('academia.batches.batch_promotion.index', ['faculties' =>$faculties,'programs' => $programs
        ,'projects'=>$projects
        , 'project_id'=>$project_id
        , 'faculty_id'=>$faculty_id
        , 'program_id'=>$program_id]);
    }
    public function getProFaculty(Request $request){
        // dd($request);
        $emp_id = Auth::user()->emp_id;
        $data = DB::select("select faculty,faculty_id
        from faculties
        where faculty_id in (select faculty_id from table(populate_faculties('$emp_id')))
        and '".$request->project_id."' is not null");
        // dd($data);
        return response()->json($data);
    }
    public function getPrgList(Request $request){
// dd($request);
        $data = DB::select("select *
                                        from programs

                                        where faculty_id = '$request->faculty_id' ");
// dd($data);
        return response()->json($data);
    }
    public function edit($id) {
        $emp_id = Auth::user()->emp_id;

        $grades = DB::select('select
            ROWIDTOCHAR(ROWID),
            "CLASS_CODE_ID",
            (select class_code from main_class_codes where class_code_id=a.class_code_id) as Class_code,
            "MIN_GRADE",
            "MAX_GRADE",
            "GRADE",
            "GPA"
            from "CLASS_CODE_GRADE_CRIETERIA" a
            where class_code_id='.$id.'
            order by min_grade');

//        dd($grades);
        return view('academia.batches.batch_grade_criteria.batch_grade_edit', [ 'grades'=>$grades]);
    }

    public function updateSemester(Request $request) {

        foreach ($request->data as $item) {
//            dd($item['class_code_id']);

            $data = DB::table('MAIN_CLASS_CODES')
            ->where('class_code_id', $item['class_code_id'])  // find your user by their email
            ->limit(1)  // optional - to ensure only one record is updated.
            ->update(array('semester_id' => $item['semester_id'], 'class_status' => $item['class_status']));
        }

        return redirect()->back()->with('success','Updated Successfully');
    }
  public function updateClassStatus(Request $request) {
//        dd($request);

      $data = DB::table('MAIN_CLASS_CODES')
          ->where('class_code_id', $request->class_code_id)  // find your user by their email
          ->limit(1)  // optional - to ensure only one record is updated.
          ->update(array('class_status' => $request->class_status));  // update the record in the DB.

      return response()->json($data);
    }

    public function update(Request $request,$id) {
//        dd($request->batch_grade);
        echo '<pre>';
        foreach ($request->batch_grade as $item) {

            $values = array(
                'class_code_id' => 3306,
                'min_grade' => 30,
                'max_grade' => 45,
                'grade' => 'M',
                'gpa' => 1.1,
            );
//            print_r($values);

            DB::table('CLASS_CODE_GRADE_CRIETERIA')->limit(1)->insert($values);
        }
        exit();
//        $values = array('semester_name' => $request->semester_name, 'sno' => $request->sno);
//        DB::table('semesters')->where('semester_id', $id)->limit(1)->update($values);
//        return redirect()->route('semester-list');

//        dd('hi');
    }




}
