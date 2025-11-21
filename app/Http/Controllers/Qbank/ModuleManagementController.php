<?php

namespace App\Http\Controllers\Qbank;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;


class ModuleManagementController extends Controller
{
    public function index()
    {
        $modules = DB::table('qb_modules')
            ->leftJoin('faculties', 'faculties.faculty_id', '=', 'qb_modules.faculty_id')
            ->leftJoin('programs', 'programs.program_id', '=', 'qb_modules.program_id')
            ->select('qb_modules.*', 'faculties.faculty_short_name', 'faculties.faculty_id as fac_id', 'programs.program_id as pr_id', 'programs.program_short_name')
            ->orderBy('qb_modules.id', 'desc')
            ->get();
        //            dd($modules);
        return view('qbank.modules.modules_list', ['modules' => $modules]);
    }

    public function create()
    {

        $programs = DB::table('programs')->get();
        //        dd($programs);

        //        dd($course_offering);
        return view('qbank.modules.create_module', ['programs' => $programs]);
    }

    public function store(Request $request)
    {

        // dd($request->all());
        $program = DB::table('programs')->where('program_id', '=', $request->program_id)->first();

        $values = array(
            "faculty_id" => $program->faculty_id,
            "program_id" => $request->program_id,
            "module_name" => $request->module_name,
            "module_short_name" => $request->module_short_name,
            "year" => $request->year,
            "max_questions" => $request->max_questions,
            'status' =>  ($request->status == 'Active') ? 1 : (($request->status == 'Deactive') ? 0 : ''),
            "created_at" => Carbon::now(),
            "updated_at" => Carbon::now()
        );
        $data =   DB::table('qb_modules')->insert($values);
        return redirect()->route('modules-index')->with('success', 'Module Created Successfully');
    }

    public function edit($id)
    {
        $programs = DB::table('programs')->get();

        $course_offering = DB::table('active_offerings')
            ->join('courses', 'courses.course_id', '=', 'active_offerings.course_id')
            // ->where('COURSE_OFFERING_DETAIL.emp_id', '!=', null)
            ->distinct('active_offerings.course_id')
            ->select('active_offerings.course_id', 'active_offerings.course_title','courses.course_code')
            ->get();
            //    dd(count($course_offering));
        $module = DB::table('qb_modules')
            ->where('id', '=', $id)
            ->first();
        //            dd($modules);
        $subjects = DB::table('qb_subjects')
            ->leftJoin('courses', 'courses.course_id', '=', 'qb_subjects.course_id')
            ->leftJoin('qb_sub_subjects', 'qb_sub_subjects.id', '=', 'qb_subjects.sub_course_id')
            ->where('module_id', '=', $id)
            ->select('qb_subjects.*', 'courses.course_id as cour_id', 'courses.course_title', 'qb_sub_subjects.id as qb_ss_id', 'qb_sub_subjects.sub_subject_name')
            ->get();
        //        dd($subjects);
        return view('qbank.modules.edit_module', ['subjects' => $subjects, 'programs' => $programs, 'module' => $module, 'course_offering' => $course_offering,]);
    }

    public function update(Request $request, $id)
    {
        $program = DB::table('programs')->where('program_id', '=', $request->program_id)->first();


        $values = array(
            "faculty_id" => $program->faculty_id,
            "program_id" => $request->program_id,
            "module_name" => $request->module_name,
            "module_short_name" => $request->module_short_name,
            "year" => $request->year,
            "max_questions" => $request->max_questions,
            'status' =>  ($request->status == 'Active') ? 1 : (($request->status == 'Deactive') ? 0 : ''),
            "updated_at" => Carbon::now()
        );
        $data = DB::table('qb_modules')
            ->where('id', '=', $id)
            ->limit(1)
            ->update($values);
        return redirect()->route('modules-index')->with('success', 'Module Updated Successfully');
    }

    public function addSubject(Request $request, $id)
    {
        $arrayOfEngineeringProgramIds = [7, 1, 187, 184, 188, 169, 189, 129, 121, 240, 94, 3, 245];
        $sub_course_id = isset($request->sub_course_id) && $request->sub_course_id ? $request->sub_course_id : '';
        $module = DB::table('qb_modules')->where('id', '=', $id)->first();

        $values = array(
            "module_id" => $id,
            "course_id" => (in_array($module->program_id, $arrayOfEngineeringProgramIds)) ? 0000000 : $request->course_id,
            "ques_qty" => $request->ques_qty,
            "sub_course_id" => $sub_course_id,
            "created_at" => Carbon::now(),
            "updated_at" => Carbon::now(),
            'clo_column' =>  (in_array($module->program_id, $arrayOfEngineeringProgramIds)) ? $request->course_id : null,
        );
        $data =   DB::table('qb_subjects')->insert($values);
        return redirect()->back()->with('success', 'Subject Added Successfully');
    }

    public function editSubject($mod_id, $sub_id)
    {
        $course_offering = DB::table('COURSE_OFFERING_DETAIL')
            ->leftJoin('courses', 'courses.course_id', '=', 'COURSE_OFFERING_DETAIL.course_id')
            ->where('COURSE_OFFERING_DETAIL.emp_id', '!=', null)
            ->distinct('COURSE_OFFERING_DETAIL.course_id')
            ->select('courses.course_id', 'courses.course_title')
            ->get();
        $subject = DB::table('qb_subjects')
            ->where('id', '=', $sub_id)
            ->first();
        //dd($subject);
        $module = DB::table('qb_modules')
            ->where('id', '=', $mod_id)
            ->first();
        // dd($module->program_id);
        //            dd($modules);
        $subjects = DB::table('qb_subjects')
            ->leftJoin('courses', 'courses.course_id', '=', 'qb_subjects.course_id')
            ->where('module_id', '=', $sub_id)
            ->select('qb_subjects.*', 'courses.course_id as cour_id', 'courses.course_title')
            ->get();

        //        dd($subjects);
        return view('qbank.modules.edit_subject', ['module' => $module, 'subjects' => $subjects, 'subject' => $subject, 'mod_id' => $mod_id, 'course_offering' => $course_offering,]);
    }

    public function updateSubject(Request $request, $mod_id, $sub_id)
    {
        // dd($request->all());
        $arrayOfEngineeringProgramIds = [7, 1, 187, 184, 188, 169, 189, 129, 121, 240, 94, 3, 245];

        $module = DB::table('qb_modules')
            ->where('id', '=', $mod_id)
            ->first();
        $values = array(
            "course_id" => (in_array($module->program_id, $arrayOfEngineeringProgramIds)) ? 0000000 : $request->course_id,
            "ques_qty" => $request->ques_qty,
            "updated_at" => Carbon::now(),
            'clo_column' =>  (in_array($module->program_id, $arrayOfEngineeringProgramIds)) ? $request->course_id : null,

        );
        $data = DB::table('qb_subjects')
            ->where('id', '=', $sub_id)
            ->limit(1)
            ->update($values);
        return redirect()->route('modules-edit', $mod_id)->with('success', 'Module Updated Successfully');
    }

    public function fetchSubSubjects(Request $request)
    {
        $data = DB::table('qb_sub_subjects')->where('subject_id', '=', $request->subject_id)->get();
        //        $data = DB::table('qb_sub_subjects')
        //            ->leftJoin('qb_subjects', 'qb_subjects.course_id', '=','qb_sub_subjects.subject_id')
        //            ->leftJoin('courses', 'courses.course_id', '=','qb_subjects.course_id')
        //            ->select('qb_sub_subjects.*','qb_subjects.course_id as cour_id', 'courses.course_title')
        //            ->where('subject_id', '=', $request->subject_id)
        //            ->get();
        //        dd($data);
        return response()->json($data);
    }
    public function subjectMarks(Request $request)
    {
        $programs = DB::table('programs')->get();

        if (isset($request->module_id) && $request->module_id) {
            $subjects = DB::table('qb_subjects')
                ->leftJoin('courses', 'courses.course_id', '=', 'qb_subjects.course_id')
                ->leftJoin('qb_sub_subjects', 'qb_sub_subjects.id', '=', 'qb_subjects.sub_course_id')
                ->where('qb_subjects.module_id', '=', $request->module_id)
                ->select('qb_subjects.*', 'courses.course_id as cour_id', 'courses.course_title', 'qb_sub_subjects.id as sub_sub_id', 'qb_sub_subjects.sub_subject_name')
                ->distinct()
                ->get();

            return view('qbank.subjects_marks.index', ['programs' => $programs, 'subjects' => $subjects]);
        }

        $subjects = DB::table('qb_subjects')
            ->leftJoin('courses', 'courses.course_id', '=', 'qb_subjects.course_id')
            ->leftJoin('qb_sub_subjects', 'qb_sub_subjects.id', '=', 'qb_subjects.sub_course_id')
            ->where('qb_subjects.module_id', '=', $request->module_id)
            ->select('qb_subjects.*', 'courses.course_id as cour_id', 'courses.course_title', 'qb_sub_subjects.id as sub_sub_id', 'qb_sub_subjects.sub_subject_name')
            ->distinct()
            ->get();

        return view('qbank.subjects_marks.index', ['programs' => $programs,]);
    }

    public function subjectMarksAddOrEdit(Request $request)
    {
        $emp_id = Auth::user()->emp_id;
        // dd($request->all(),$emp_id);
        $requests = $request->data;
        // dd($request->module_id);

        foreach ($requests as $item) {
            if ($item['theory_marks'] != null && $item['ospe_marks'] != null && $item['ie_marks'] != null) {

                DB::table('qb_subject_marks')->updateOrInsert(
                    ['module_id' => $item['module_id'], 'subject_id' => $item['subject_id'], 'sub_subject_id' => $item['sub_subject_id'], 'program_id' => $item['program_id'], 'offer_no' => $item['offer_no']], // Search criteria using multiple unique columns
                    [
                        'module_id' => $item['module_id'],
                        'subject_id' => $item['subject_id'],
                        'sub_subject_id' => $item['sub_subject_id'],
                        'program_id' => $item['program_id'],
                         'offer_no' => $item['offer_no'],
                         'emp_id' => $emp_id,
                        'theory_marks' => $item['theory_marks'],
                        'ospe_marks' => $item['ospe_marks'],
                        'ie_marks' => $item['ie_marks'],
                        'total_marks' => $item['theory_marks'] + $item['ospe_marks'] + $item['ie_marks'],
                        'created_at' => Carbon::now(),
                        'updated_at' => Carbon::now(),
                    ] // Column and value pairs to insert or update
                );
            }
        }
        return redirect()->back();
    }

    public function getOfferNoByPorgramId(Request $request)
    {
        //        dd($request);
        $getOfferNO = DB::table('active_offerings')->where('program_id', '=', $request->program_id)->get();
        // dd($getOfferNO);
        return response()->json($getOfferNO);

    }
}
