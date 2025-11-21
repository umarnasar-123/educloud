<?php

namespace App\Http\Controllers\Academia\Programs;

use App\Http\Controllers\Controller;
use App\Models\ProgramAccessToProject;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProgramAccessToProjectController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $projects = DB::table('projects')->get();
        $faculties = DB::table('faculties')->select('faculty_id', 'faculty')->get();
        $dept = DB::table('departments')->select('department_id', 'department_name')->get();
        //        $data = DB::table('programs')->where('program_id', '=', $id)->first();
        return view('academia.programs.programs_access_to_project', [
            'projects' => $projects
            ,
            'dept' => $dept,
            'faculties' => $faculties
        ]);
    }

    public function getProgramsByProject(Request $request)
    {
        //        dd($request->project_id);

        //        $data = DB::table('programs')->where('depatment_id', '=', $id)->first();
        $programs = DB::table('PROJECTS')
            ->leftJoin('PROGRAMS_ACCESSIBLE_IN_PROJECT', 'PROGRAMS_ACCESSIBLE_IN_PROJECT.PROJECT_ID', '=', 'PROJECTS.PROJECT_ID')
            ->leftJoin('PROGRAMS', 'PROGRAMS.PROGRAM_ID', '=', 'PROGRAMS_ACCESSIBLE_IN_PROJECT.PROGRAM_ID')
            ->where('PROJECTS.PROJECT_ID', '=', $request->project_id)
            ->select(
                'PROJECTS.*',
                'PROGRAMS_ACCESSIBLE_IN_PROJECT.PROJECT_ID AS PR_ID',
                'PROGRAMS_ACCESSIBLE_IN_PROJECT.PROGRAM_ID AS PROG_ID',
                'PROGRAMS.PROGRAM_ID AS P_ID',
                'PROGRAMS.PROGRAM_NAME'
            )
            ->orderBy('PROGRAMS.PROGRAM_NAME')
            ->get();
        //        dd(count($programs));
        return json_encode($programs);
        //        dd(count($programs));
    }
    public function getProgramByFaculty(Request $request)
    {
        //        dd($request);
        $programs = DB::table('programs')
            ->leftJoin('programs_accessible_in_project', 'programs_accessible_in_project.program_id', '=', 'programs.program_id')
            ->where('programs_accessible_in_project.project_id', '=', $request->project_id)
            //            ->where('programs.program_id', '=', 'programs_accessible_in_project.program_id')
            ->select('programs.*', 'programs_accessible_in_project.project_id', 'programs_accessible_in_project.program_id as prog_id')
            ->pluck('programs.program_id');
        //            ->get();

        $pr = DB::table('programs')
            ->whereNotIn('program_id', $programs)
            ->where('faculty_id', $request->faculty_id)
            ->orderBy('program_name') // Sort by program_name in alphabetical order
            ->get();

        // $pr = $programNames->pluck('program_name');

        // return response()->json($pr);


        return json_encode($pr);
    }

    public function getNotAssignedPrograms(Request $request)
    {
        $programs = DB::table('programs')
            ->leftJoin('programs_accessible_in_project', 'programs_accessible_in_project.program_id', '=', 'programs.program_id')
            ->where('programs_accessible_in_project.project_id', '=', $request->project_id)
            //            ->where('programs.program_id', '=', 'programs_accessible_in_project.program_id')
            ->select('programs.*', 'programs_accessible_in_project.project_id', 'programs_accessible_in_project.program_id as prog_id')
            ->pluck('programs.program_id');
        //            ->get();
        $pr = DB::table('programs')
            ->whereNotIn('program_id', $programs)
            ->orderBy('program_name')
            ->get();
        return json_encode($pr);
    }

    public function addProgram(Request $request)
    {
        //        dd($request);
        $program = DB::table('PROGRAMS_ACCESSIBLE_IN_PROJECT')
            ->where('PROJECT_ID', '=', $request->project_id)
            ->where('PROGRAM_ID', '=', $request->program_id)
            ->get();
        if (count($program) === 0) {
            //

            $id = DB::table('PROGRAMS_ACCESSIBLE_IN_PROJECT')->insert([
                'PROJECT_ID' => $request->project_id,
                'PROGRAM_ID' => $request->program_id,
            ]);
            return $id;
            //            dd($id);
        } else {
            return 0;
        }
        //        dd(count($program));
    }

    public function deleteAssignedProgram(Request $request)
    {
        //        dd($request);

        $delete = DB::table('PROGRAMS_ACCESSIBLE_IN_PROJECT')
            ->where('PROJECT_ID', $request->pr_id)
            ->where('PROGRAM_ID', $request->prog_id)
            ->delete();

        return $delete;

    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\ProgramAccessToProject  $programAccessToProject
     * @return \Illuminate\Http\Response
     */
    public function show(ProgramAccessToProjectController $programAccessToProject)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\ProgramAccessToProject  $programAccessToProject
     * @return \Illuminate\Http\Response
     */
    public function edit(ProgramAccessToProjectController $programAccessToProject)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\ProgramAccessToProject  $programAccessToProject
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, ProgramAccessToProjectController $programAccessToProject)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\ProgramAccessToProject  $programAccessToProject
     * @return \Illuminate\Http\Response
     */
    public function destroy(ProgramAccessToProjectController $programAccessToProject)
    {
        //
    }
}
