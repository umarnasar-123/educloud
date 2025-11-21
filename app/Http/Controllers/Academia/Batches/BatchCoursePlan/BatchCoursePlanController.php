<?php

namespace App\Http\Controllers\Academia\Batches\BatchCoursePlan;

use App\Http\Controllers\Controller;
use App\Models\ProgramAccessToProject;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class BatchCoursePlanController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        //    dd($request);
        $project_id = "";
        $faculty_id = "";
        $class_code_name = "";
        $program_id = "";
        $semester_id11 = "";
        $class_code_id1 = "";
        $assigned_courses = [];
        $programs = [];
        $perPage = 50; // Adjust the number of rows per page as needed
        $c_code = DB::table('MAIN_CLASS_CODES')
            ->select('class_code_id', 'class_code')
            ->get();
        $emp_id = Auth::user()->emp_id;

        $courses = DB::table('courses as a')
            ->select('a.COURSE_ID', 'a.COURSE_CODE', 'a.COURSE_TITLE', 'a.CREDIT_HRS', 'a.total_marks', 'a.COURSE_TYPE')
            ->selectRaw("'PreReq' as Pre_Req")
            //            ->where('a.faculty_id', '=',$request->faculty_id)
            ->whereIn('a.faculty_id', function ($query) use ($emp_id) {
                $query->select('faculty_id')
                    ->fromRaw("table(populate_faculties($emp_id))");
            })
            ->get();

        $projects = DB::select("select project,project_id
                                            from projects
                                            where project_id in (select project_id from table(populate_projects('$emp_id')))
                                            order by project_id");

        $faculties = DB::select("select faculty_id,faculty
                                            from faculties
                                            where faculty_id in (select faculty_id from table(populate_faculties('$emp_id')))
                                            order by faculty_id");

        $sem_id = DB::select("select semesters.*, program_semesters.semester_id as pr_sem_id from semesters
                                            left join program_semesters on program_semesters.semester_id = semesters.semester_id
                                            where program_semesters.program_id = '$request->program_id'");
        // dd($faculties);
        $project_id = $request->project_id;
        $faculty_id = $request->faculty_id;
        $program_id = $request->program_id;
        $class_code_id1 = $request->class_code_id;
        if (isset($request->program_id)) {

            $programs = DB::select("
            select program_short_name,program_id
            from programs
            where faculty_id='$faculty_id'
            ---and department_id in (select department_id from table(populate_departments('$emp_id')))
            order by program_name
            ");

            if ($request->semester_id != null) {
                $assigned_courses = DB::table('CLASS_CODE_SEMESTER_COURSES as csc')
                    ->leftJoin('courses as crs', 'crs.course_id', '=', 'csc.course_id')
                    ->leftJoin('semesters as sem', 'sem.semester_id', '=', 'csc.semester_id')
                    ->where('csc.class_code_id', '=', $class_code_id1)
                    ->where('csc.semester_id', '=', $request->semester_id)
                    ->select(
                        'csc.*',
                        DB::raw("ROWIDTOCHAR(csc.ROWID) AS row_id"), // Use DB::raw for custom expressions
                        'crs.course_id as cr_id',
                        'crs.course_code',
                        'crs.course_title',
                        'crs.credit_hrs',
                        'sem.*',
                        'sem.semester_id as semester_id',
                        'sem.semester_name'
                    )
                    ->get();
            } else {
                $semester_id11 = "";

                $assigned_courses = DB::table('CLASS_CODE_SEMESTER_COURSES')
                    ->leftJoin('courses', 'courses.course_id', '=', 'CLASS_CODE_SEMESTER_COURSES.course_id')
                    ->leftJoin('semesters', 'semesters.semester_id', '=', 'CLASS_CODE_SEMESTER_COURSES.semester_id')
                    ->where('class_code_id', '=', $class_code_id1)
                    ->select(
                        'CLASS_CODE_SEMESTER_COURSES.*',
                        DB::raw("ROWIDTOCHAR(CLASS_CODE_SEMESTER_COURSES.ROWID) AS row_id"), // Use DB::raw for custom expressions
                        'courses.course_id as cr_id',
                        'courses.course_code',
                        'courses.course_title',
                        'courses.credit_hrs',
                        'semesters.*',
                        'semesters.semester_id as semester_id',
                        'semesters.semester_name'
                    )
                    ->get();
            }

        

            return view('academia.batches.batch_course_plan.index', [
                'faculties' => $faculties,
                'projects' => $projects,
                'courses' => $courses,
                'programs' => $programs,
                'assigned_courses' => $assigned_courses,
                'class_code_id1' => $class_code_id1,
                'project_id' => $project_id,
                'faculty_id' => $faculty_id,
                'program_id' => $program_id,
                'semester_id11' => $semester_id11,
                'c_code' => $c_code,
                'sem_id' => $sem_id
            ]);
        }


        if (isset($request->class_code_id_search)) {
            // dd('aa');
            $c_code_info = DB::table('MAIN_CLASS_CODES as mcc')
            ->join('programs as p', 'mcc.program_id', '=', 'p.program_id')
            ->join('faculties as f', 'p.faculty_id', '=', 'f.faculty_id')
            ->select('f.faculty_id', 'mcc.*')
            ->where('mcc.class_code_id', $request->class_code_id_search)
            ->first();

        $assigned_courses = DB::table('CLASS_CODE_SEMESTER_COURSES')
                ->leftJoin('courses', 'courses.course_id', '=', 'CLASS_CODE_SEMESTER_COURSES.course_id')
                ->leftJoin('semesters', 'semesters.semester_id', '=', 'CLASS_CODE_SEMESTER_COURSES.semester_id')
                ->where('class_code_id', '=', $request->class_code_id_search)
                ->select(
                    'CLASS_CODE_SEMESTER_COURSES.*',
                    DB::raw("ROWIDTOCHAR(CLASS_CODE_SEMESTER_COURSES.ROWID) AS row_id"), // Use DB::raw for custom expressions
                    'courses.course_id as cr_id',
                    'courses.course_code',
                    'courses.course_title',
                    'courses.credit_hrs',
                    'semesters.*',
                    'semesters.semester_id as semester_id',
                    'semesters.semester_name'
                )
                ->get();

                $programs = DB::select("
                select program_short_name,program_id
                from programs
                where faculty_id='$c_code_info->faculty_id'
                ---and department_id in (select department_id from table(populate_departments('$emp_id')))
                order by program_name
                ");

                $sem_id = DB::select("select semesters.*, program_semesters.semester_id as pr_sem_id from semesters
                                            left join program_semesters on program_semesters.semester_id = semesters.semester_id
                                            where program_semesters.program_id = '$c_code_info->program_id'");

                $project_id = $c_code_info->project_id;
                $faculty_id = $c_code_info->faculty_id;
                $class_code_name = $c_code_info->class_code;
                $program_id = $c_code_info->program_id;
                $class_code_id1 = $request->class_code_id_search;
        }

        return view('academia.batches.batch_course_plan.index', [
            'faculties' => $faculties,
            'projects' => $projects,
            'courses' => $courses,
            'programs' => $programs,
            'class_code_id1' => $class_code_id1,
            'project_id' => $project_id,
            'faculty_id' => $faculty_id,
            'program_id' => $program_id,
            'semester_id11' => $semester_id11,
            'class_code_name' => $class_code_name,
            'assigned_courses' => $assigned_courses,
            'c_code' => $c_code,
            'sem_id' => $sem_id
        ]);
    }

    public function store(Request $request)
    {
        $p720_project_id = $request->project_id;
        $p720_class_code_id = $request->class_code_id1;
        $p720_semesters = $request->semester_id11;
        $p720_course_id_to_add = $request->course_id1;
        // dd($p720_project_id,
        // $p720_class_code_id,
        // $p720_semesters,
        // $p720_course_id_to_add);

        if ($p720_class_code_id !== 0 && $p720_project_id !== 0 && $p720_semesters !== null) {
            $v_found = DB::table('class_code_Semester_courses')
                ->where('class_code_id', $p720_class_code_id)
                ->where('course_id', $p720_course_id_to_add)
                ->count();

            if ($p720_course_id_to_add !== null && $v_found === 0) {
                $dddd = DB::table('class_code_semester_courses')->insert([
                    'class_code_id' => $p720_class_code_id,
                    'semester_id' => $p720_semesters,
                    'course_id' => $p720_course_id_to_add,
                ]);

                $p720_course_id_to_add = null;
            }
        } else {
            $p280_course_id_to_add = null;
        }
        // $values = array(
        //     'class_code_id' => $request->class_code_id,
        //     'semester_id' => $request->semester_id,
        //     'course_id' => $request->course_id,

        // );
        // //          dd($values);
        // DB::table('CLASS_CODE_SEMESTER_COURSES')->insert($values);

        return redirect()->back()->with('success', 'Added Successfully');
    }

    public function edit($id)
    {
        $emp_id = Auth::user()->emp_id;

        $projects = DB::select("select project,project_id
                                from projects
                                where project_id in (select project_id from table(populate_projects('$emp_id')))
                                order by project_id");

        $faculties = DB::select("select faculty_id,faculty
                                from faculties
                                where faculty_id in (select faculty_id from table(populate_faculties('$emp_id')))
                                order by faculty_id");
        $programs = DB::select('select * from programs');

        $data = DB::table('MAIN_CLASS_CODES')->where('class_code_id', '=', $id)->first();

        return view('academia.batches.batch_definition.batch_edit', ['data' => $data, 'projects' => $projects, 'programs' => $programs]);
    }

    public function store_data(Request $request)
    {
        // dd($request);
        // Get the selected courses from the AJAX request
        $selectedCourses = $request->input('selected_courses');
        $classCodeId = $request->input('class_code_id');
        $semesterId = $request->input('semester_id');

        // Validate the inputs
        if (empty($selectedCourses)) {
            return response()->json(['success' => false, 'message' => 'No courses selected']);
        }
        try {
            foreach ($selectedCourses as $courseId) {
                DB::table('CLASS_CODE_SEMESTER_COURSES')->insert([
                    'course_id' => $courseId,
                    'class_code_id' => $classCodeId,
                    'semester_id' => $semesterId,
                ]);
            }

            return response()->json(['success' => true, 'message' => 'Courses saved successfully']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Error saving courses: ' . $e->getMessage()]);
        }

        // $values = array('semester_id' => $request->semester_id, 'class_code_id' => $request->class_code_id, 'course_id'=>$request->course_id);
        // DB::table('CLASS_CODE_SEMESTER_COURSES')->insert($values);
        // return redirect()->back();
    }
    public function update(Request $request, $id)
    {
        $values = array('semester_name' => $request->semester_name, 'sno' => $request->sno);
        DB::table('semesters')->where('semester_id', $id)->limit(1)->update($values);
        return redirect()->route('semester-list');
    }

    public function getDpt(Request $request)
    {

        $data = DB::select("select * from departments where faculty_id = '$request->faculty_id'
");
        return response()->json($data);
    }

    public function getPrgList(Request $request)
    {
        $data = DB::select("select * from programs");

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
        $data = DB::select("select semesters.*, program_semesters.semester_id as pr_sem_id from semesters
                            left join program_semesters on program_semesters.semester_id = semesters.semester_id
                            where program_semesters.program_id = '$request->program_id'");

        return response()->json($data);
    }

    public function dltBatchAssignedCourse(Request $request)
    {
        foreach ($request->selectedOfferNumberss as $key => $value) {

            $data[] = DB::table('CLASS_CODE_SEMESTER_COURSES')->where('ROWID', $value)->delete();
        }

        return redirect()->back()->with('success', 'Selected Assigned Course Deleted Successfully');
    }
}
