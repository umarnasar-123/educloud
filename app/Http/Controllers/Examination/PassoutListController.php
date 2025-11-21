<?php

namespace App\Http\Controllers\Examination;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Session;

class PassoutListController extends Controller
{
    public function index(Request $request)
    {
        //*************************************************************
        //        select project,project_id
        //from projects
        //where project_id in (select project_id from table(populate_projects(:app_user)))
        //order by project_id
        //*************************************************************
        //        select faculty,faculty_id
        //from faculties
        //where faculty_id in (select faculty_id from table(populate_faculties(:app_user)))
        //order by faculty
        //*************************************************************
        //select Program_short_name,program_id
        //from programs
        //where faculty_id=:p2222_faculty_id
        //order by 1
        //*************************************************************
        //        SELECT class_code||'  ('||(select semester_name from semesters where semester_id=a.semester_id)||')' as Class_code,class_code_id
        //from main_class_codes a
        //where project_id=:p2222_project_id
        //        and   program_id=:p2222_program_id
        //order by semester_id,class_code_id desc
        $userprofile = $request->session()->get('userinfo');
        //dd($userprofile);
        $employee_id = $userprofile->emp_id;
        $offer_type = DB::select('select year a,year b from offer_types order by to_number(substr(year,-4)) desc,sno');
        $project = DB::select("select project,project_id from projects where project_id in
                                              (select project_id from table(populate_projects('" . $employee_id . "'))) order by project_id");

        $faculty = DB::select("select faculty as faculty,faculty_id from faculties
                                     where faculty_id in (select faculty_id from table(populate_faculties('" . $employee_id . "')))
                                     order by faculty");
        $program = [];
        $result_sheet = [];
        return view('examination.passout.passout_list', [
            'offer_type' => $offer_type, 'project' => $project,
            'faculty' => $faculty, 'program' => $program, 'result_sheet' => $result_sheet
        ]);
    }

    //Ajax Calls
    public function getfacultyprg(Request $request)
    {
        $userprofile = $request->session()->get('userinfo');
        //        dd($request);
        $employee_id = $userprofile->emp_id;
        $search_data = DB::select("select program_short_name,program_name,program_id from programs where
                                                       faculty_id='" . $request->faculty_id . "'");
        $output = [
            'response' => [
                'code' => 200,
                'data' => $search_data
            ]
        ];
        return response()->json($output);
    }
}
