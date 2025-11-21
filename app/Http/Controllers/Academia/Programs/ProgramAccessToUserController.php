<?php

namespace App\Http\Controllers\Academia\Programs;

use App\Http\Controllers\Controller;
use App\Models\ProgramAccessToProject;
use Carbon\Carbon;
use http\Env\Response;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProgramAccessToUserController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $users = DB::table('EMPLOYEES')->get();

        $programs = DB::table('PROGRAMS')
//            ->leftJoin('PROGRAMS_ACCESSIBLE_IN_PROJECT', 'PROGRAMS_ACCESSIBLE_IN_PROJECT.PROGRAM_ID', '=','PROGRAMS.PROGRAM_ID')
////            ->leftJoin('PROGRAMS', 'PROGRAMS.PROGRAM_ID', '=','PROGRAMS_ACCESSIBLE_IN_PROJECT.PROGRAM_ID')
//            ->where('PROGRAMS_ACCESSIBLE_IN_PROJECT.PROJECT_ID', '!=', 1)
//            ->select('PROGRAMS.*', 'PROGRAMS_ACCESSIBLE_IN_PROJECT.PROJECT_ID AS PR_ID','PROGRAMS_ACCESSIBLE_IN_PROJECT.PROGRAM_ID AS PROG_ID')
            ->get();

//        $programs = DB::select("select PROGRAMS.*, PROGRAMS_ACCESSIBLE_IN_PROJECT.PROGRAM_ID AS PR_ID,PROGRAMS_ACCESSIBLE_IN_PROJECT.PROJECT_ID AS PROJ_ID from  PROGRAMS LEFT JOIN PROGRAMS_ACCESSIBLE_IN_PROJECT ON PROGRAMS_ACCESSIBLE_IN_PROJECT.PROGRAM_ID = PROGRAMS.PROGRAM_ID WHERE PROGRAMS_ACCESSIBLE_IN_PROJECT.PROJECT_ID = 1 AND PROGRAMS.PROGRAM_ID NOT IN (SELECT PROGRAM_ID FROM PROGRAMS_ACCESSIBLE_IN_PROJECT)  ");
//
//        dd($users[0]);



//        dd(count($projects));
        return view('academia.programs.program_access_to_users', ['users' => $users, 'programs' => $programs]);
    }

    public function getProgramsByUser(Request $request) {
//        dd($request->project_id);
        $programs = DB::table('EMPLOYEES')
            ->leftJoin('PROGRAMS_ACCESSIBLE_TO_USER', 'PROGRAMS_ACCESSIBLE_TO_USER.EMP_ID', '=','EMPLOYEES.EMP_ID')
            ->leftJoin('PROGRAMS', 'PROGRAMS.PROGRAM_ID', '=','PROGRAMS_ACCESSIBLE_TO_USER.PROGRAM_ID')
            ->where('EMPLOYEES.EMP_ID', '=', $request->emp_id)
            ->select('EMPLOYEES.*', 'PROGRAMS_ACCESSIBLE_TO_USER.EMP_ID AS E_ID','PROGRAMS_ACCESSIBLE_TO_USER.PROGRAM_ID AS PROG_ID', 'PROGRAMS.PROGRAM_ID AS P_ID', 'PROGRAMS.PROGRAM_NAME')
            ->get();
//        dd(($programs));
        return json_encode($programs);
//        dd(count($programs));
    }
    public function addProgramToUser(Request $request) {
//        dd($request);
        $program = DB::table('PROGRAMS_ACCESSIBLE_TO_USER')
            ->where('EMP_ID', '=', $request->emp_id)
            ->where('PROGRAM_ID', '=', $request->program_id)
            ->get();
        if (count($program) === 0) {
//

            $id = DB::table('PROGRAMS_ACCESSIBLE_TO_USER')->insert([
                'EMP_ID' =>  $request->emp_id,
                'PROGRAM_ID' =>  $request->program_id,
            ]);
            return $id;
//            dd($id);
        }
        else {
            return 0;
        }
//        dd(count($program));
    }

    public function deleteUserAssignedProgram(Request $request) {
//        dd($request);

        $delete = DB::table('PROGRAMS_ACCESSIBLE_TO_USER')
            ->where('EMP_ID', $request->emp_id)
            ->where('PROGRAM_ID', $request->prog_id)
            ->delete();

        return $delete;

    }

    public function studentRecord(Request $request) {

        if (isset($request->year) && $request->year) {
            $date = new Carbon( $request->date );

            $student_count =  DB::select("select  project,  faculty,  program,count(Student_id) as std_count from STUDENTS_ENROLLMENT_REPORT
WHERE student_id like '%-$request->year' and CLASS_CODE_ID in (select CLASS_CODE_ID from MAIN_CLASS_CODES where year = '$request->year' and sessions = '$request->std_session') and status = 'Active'
GROUP BY  program ,project, faculty
ORDER BY project, faculty, program");

            $student_count_faculty =  DB::select("select   faculty,count(Student_id) as std_count from STUDENTS_ENROLLMENT_REPORT
WHERE student_id like '%-$request->year' and CLASS_CODE_ID in (select CLASS_CODE_ID from MAIN_CLASS_CODES where year = '$request->year' and sessions = '$request->std_session') and status = 'Active'
GROUP BY  faculty
ORDER BY  faculty");

            $student_count_project =  DB::select("select  project,count(Student_id) as std_count from STUDENTS_ENROLLMENT_REPORT
WHERE student_id like '%-$request->year' and CLASS_CODE_ID in (select CLASS_CODE_ID from MAIN_CLASS_CODES where year = '$request->year' and sessions = '$request->std_session') and status = 'Active'
GROUP BY project
ORDER BY project");

//            dd($student_count_faculty);
//            $sum = 0;
//            foreach ($student_count as $item) {
//                $sum += $item->std_count;
////                print_r($sum);
//            }
//            echo $sum;
//            exit();
            return view('academia.programs.admit-student', ['student_count' => $student_count, 'student_count_faculty'=>$student_count_faculty, 'student_count_project'=>$student_count_project]);
        }else {
            return view('academia.programs.admit-student');
        }
    }

    public function compareStudentRecord(Request $request) {

        if (isset($request->search['to']) && $request->search['to']) {

           $year_to = $request->search['to']['to_year'];
//           dd($year_to);
           $sessionto = $request->search['to']['to_session'];

           $year_from = $request->search['from']['from_year'];
           $sessionfrom = $request->search['from']['from_session'];

            $student_count =  DB::select("SELECT PROJECT, faculty, PROGRAM,
COUNT(CASE WHEN status = 'Active' AND MAIN_CLASS_CODES.SESSIONS = '$sessionfrom' AND MAIN_CLASS_CODES.YEAR= '$year_from' THEN Student_id END) AS res1,
COUNT(CASE WHEN status = 'Active' AND MAIN_CLASS_CODES.SESSIONS = '$sessionto' AND MAIN_CLASS_CODES.YEAR ='$year_to' THEN Student_id END) AS res2,
COUNT(Student_id) AS Total_count
FROM STUDENTS_ENROLLMENT_REPORT
JOIN MAIN_CLASS_CODES ON STUDENTS_ENROLLMENT_REPORT.CLASS_CODE_ID = MAIN_CLASS_CODES.CLASS_CODE_ID
WHERE (student_id LIKE '%-$year_from' OR student_id LIKE '%-$year_to')
AND MAIN_CLASS_CODES.SESSIONS IN ('$sessionfrom', '$sessionto')
GROUP BY PROGRAM, PROJECT, faculty
ORDER BY PROJECT, faculty,PROGRAM");

            $student_count_faculty =  DB::select("select   faculty,count(Student_id) as std_count from STUDENTS_ENROLLMENT_REPORT
WHERE student_id like '%-$year_from' and CLASS_CODE_ID in (select CLASS_CODE_ID from MAIN_CLASS_CODES where year = '$year_from' and sessions = '$sessionfrom') and status = 'Active'
GROUP BY  faculty
ORDER BY  faculty");

            $student_count_to =  DB::select("select  project,  faculty,  program,count(Student_id) as std_count from STUDENTS_ENROLLMENT_REPORT
WHERE student_id like '%-$year_to' and CLASS_CODE_ID in (select CLASS_CODE_ID from MAIN_CLASS_CODES where year = '$year_to' and sessions = '$sessionto') and status = 'Active'
GROUP BY  program ,project, faculty
ORDER BY project, faculty, program");


//            dd($student_count);

            return view('academia.programs.compare-admit-student', ['student_count'=>$student_count, 'student_count_faculty'=>$student_count_faculty]);

        }
        else {
            return view('academia.programs.compare-admit-student');

        }

//        if (isset($request->search) && $request->search) {
//
//            $student_count =  DB::select("select  project,  faculty,  program,count(Student_id) as std_count from STUDENTS_ENROLLMENT_REPORT
//WHERE student_id like '%-$request->year' and CLASS_CODE_ID in (select CLASS_CODE_ID from MAIN_CLASS_CODES where year = '$request->year' and sessions = '$request->std_session') and status = 'Active'
//GROUP BY  program ,project, faculty
//ORDER BY project, faculty, program");
//
//            $student_count_faculty =  DB::select("select   faculty,count(Student_id) as std_count from STUDENTS_ENROLLMENT_REPORT
//WHERE student_id like '%-$request->year' and CLASS_CODE_ID in (select CLASS_CODE_ID from MAIN_CLASS_CODES where year = '$request->year' and sessions = '$request->std_session') and status = 'Active'
//GROUP BY  faculty
//ORDER BY  faculty");
//
//            $student_count_project =  DB::select("select  project,count(Student_id) as std_count from STUDENTS_ENROLLMENT_REPORT
//WHERE student_id like '%-$request->year' and CLASS_CODE_ID in (select CLASS_CODE_ID from MAIN_CLASS_CODES where year = '$request->year' and sessions = '$request->std_session') and status = 'Active'
//GROUP BY project
//ORDER BY project");
//
////            dd($student_count_faculty);
////            $sum = 0;
////            foreach ($student_count as $item) {
////                $sum += $item->std_count;
//////                print_r($sum);
////            }
////            echo $sum;
////            exit();
//            return view('academia.programs.admit-student', ['student_count' => $student_count, 'student_count_faculty'=>$student_count_faculty, 'student_count_project'=>$student_count_project]);
//        }else {
//            return view('academia.programs.compare-admit-student');
//        }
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
