<?php

namespace App\Http\Controllers\Academia\Programs;

use App\Http\Controllers\Controller;
use App\Models\ProgramAccessToProject;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProgramController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $programs = DB::table('PROGRAMS as a')
            ->selectRaw('ROWIDTOCHAR(a.ROWID) as row_id, a.PROGRAM_ID, a.PROGRAM_NAME, a.DURATION_IN_YEARS, a.program_type, a.program_short_name, faculties.faculty_short_name as Faculty, a.MAPPING_ID, a.credit_hrs, a.degree_name, departments.department_name as Department, a.COURSE_PLAN, a.PROGRAM_STATUS, a.obe_implementation as OBE, a.Max_Duration_In_Years, a.Minimum_CGPA_to_obtain_degree')
            ->leftJoin('FACULTIES as faculties', 'faculties.FACULTY_ID', '=', 'a.FACULTY_ID')
            ->leftJoin('DEPARTMENTS as departments', 'departments.DEPARTMENT_ID', '=', 'a.DEPARTMENT_ID')
            ->orderBy('a.PROGRAM_ID', 'desc')
            ->get();

        return view('academia.programs.programs-list', ['programs' => $programs]);
    }

    public function create()
    {
        $faculties = DB::table('faculties')->select('faculty_id', 'faculty')->get();
        $dept = DB::table('departments')->select('department_id', 'department_name')->get();

        return view('academia.programs.program_create', ['faculties' => $faculties, 'dept' => $dept]);
    }

    public function store(Request $request)
    {
        $get_last_data = DB::table('programs')->orderBy('program_id', 'desc')->first();
        $get_last_data_id = $get_last_data->program_id;
        $get_last_id = ++$get_last_data_id;
        //        $sno = (int)$request->sno;

        $values = array(
            'program_id' => $get_last_id,
            'program_name' => $request->program_name,
            'program_short_name' => $request->program_short_name,
            'degree_name' => $request->degree_name,
            'faculty_id' => $request->faculty_id,
            'program_type' => $request->program_type,
            'duration_in_years' => $request->duration_in_years,
            'minimum_cgpa_to_obtain_degree' => $request->minimum_cgpa_to_obtain_degree,
            'credit_hrs' => $request->credit_hrs,
            'course_plan' => $request->course_plan,
            'program_status' => $request->program_status,
            'obe_implementation' => $request->obe_implementation,
            'mapping_id' => $request->mapping_id,
        );
        DB::table('programs')->insert($values);
        // $request->session()->put    ('message', 'Program created Successfully');
        return redirect()->route('program-list')->with('message', 'Program created Successfully');
        //        DB::insert('insert into semesters (semester_id,semester_name, sno) values (?, ?)', [$get_last_id,"'$request->semester_name'", $sno]);
    }

    public function edit($id)
    {
        $faculties = DB::table('faculties')->select('faculty_id', 'faculty')->get();
        $dept = DB::table('departments')->select('department_id', 'department_name')->get();
        $data = DB::table('programs')->where('program_id', '=', $id)->first();

        return view('academia.programs.program_edit', ['faculties' => $faculties, 'dept' => $dept, 'data' => $data]);
    }

    public function delete(Request $request, $id)
    {
        $delete = DB::table('programs')->where('program_id', $id)->delete();
        // $request->session()->put('message', 'Program deleted Successfully');
        return redirect()->route('program-list')->with('message', 'Program deleted Successfully');
    }

    public function update(Request $request, $id)
    {
        // dd($request->all());
        //dd($id,$request,$request->obe_implementation,$request->department_id,$request->program_id);
        $dept = DB::table('departments')->select('obe_type')->where('department_id', $request->department_id)->first();

        if (!$dept) {
            return back()->withInput()->withErrors(['department_id' => 'Please Select Department.']);
        }

        $values = array(
            'department_id' => $request->department_id,
            'program_name' => $request->program_name,
            'program_short_name' => $request->program_short_name,
            'degree_name' => $request->degree_name,
            'credit_hrs' => $request->credit_hrs,
            'duration_in_years' => $request->duration_in_years,
            'course_plan' => $request->course_plan,
            'program_status' => $request->program_status,
            'faculty_id' => $request->faculty_id,
            'mapping_id' => $request->mapping_id,
            'program_type' => $request->program_type,
            'obe_implementation' => $request->obe_implementation,
            'max_duration_in_years' => $request->max_duration_in_years,
            'minimum_cgpa_to_obtain_degree' => $request->minimum_cgpa_to_obtain_degree,
            'obe_type' => $dept->obe_type
        );

        DB::table('programs')->where('program_id', $id)->limit(1)->update($values);
        // $request->session()->put('message', 'Program edited Successfully');

        return redirect()->route('program-list')->with('message', 'Program Updated Successfully');
    }

    public function programNameReport(Request $request)
    {
        $query = DB::select("SELECT DISTINCT p.program_id, p.program_name, p.program_short_name, f.faculty, pro.project FROM programs p
                    JOIN faculties f ON p.faculty_id = f.faculty_id
                    JOIN programs_accessible_in_project pip ON p.program_id = pip.program_id
                    JOIN projects pro ON pip.project_id = pro.project_id");

        return view('academia.programs.program_name_report')->with(['record' => $query]);
    }
}
