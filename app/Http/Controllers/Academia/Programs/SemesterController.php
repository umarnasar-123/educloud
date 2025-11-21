<?php

namespace App\Http\Controllers\Academia\Programs;

use App\Http\Controllers\Controller;
use App\Models\ProgramAccessToProject;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SemesterController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $semesters = DB::select('select ROWIDTOCHAR(ROWID) as row_id,semester_id,Semester_Name,sno
                                        from semesters a
                                        order by semester_id desc');

        return view('academia.programs.semester_list', ['semesters' => $semesters]);
    }

    public function create() {

        return view('academia.programs.semester_Create');
    }

    public function store(Request $request) {

        $get_last_data = DB::table('semesters')->orderBy('semester_id', 'desc')->first();
        $get_last_data_id = $get_last_data->semester_id;
        $get_last_id = ++$get_last_data_id;
        $sno = (int)$request->sno;
//        dd($sno, $get_last_id);

        $values = array('semester_id' => $get_last_id,'semester_name' => $request->semester_name, 'sno' => $sno);
        DB::table('semesters')->insert($values);

        return redirect()->route('semester-list');

//        DB::insert('insert into semesters (semester_id,semester_name, sno) values (?, ?)', [$get_last_id,"'$request->semester_name'", $sno]);

    }

    public function edit($id) {

        $data = DB::table('semesters')->where('semester_id', '=', $id)->first();
//        dd($data);
        return view('academia.programs.semester_edit', ['data' => $data]);
    }

    public function update(Request $request,$id) {
//        dd($request);
        $values = array('semester_name' => $request->semester_name, 'sno' => $request->sno);
        DB::table('semesters')->where('semester_id', $id)->limit(1)->update($values);
        return redirect()->route('semester-list');

//        dd('hi');
    }
    public function getmprg(Request $request){
        $userprofile = $request->session()->get('userinfo');
//        dd($request);
        $employee_id=$userprofile->emp_id;
        $search_data=DB::select("select program_name||' ('||program_short_name||')' as program_name,program_id
from programs
where faculty_id='".$request->faculty_id."'
and program_status='Active'
order by 1");
        $output = [
            'response' => [
                'code' => 200,
                'data'=>$search_data
            ]
        ];
        return response()->json($output);
    }

    public function semesterAccessProgram() {
        $faculties = DB::table('faculties')->select('faculty_id', 'faculty')->get();

        return view('academia.programs.semester_access_program', ['faculties' => $faculties]);
    }

    public function AssignedAndNotSemester(Request $request) {
//        dd();
        $AssignedSemester = DB::table('program_semesters')
            ->leftJoin('semesters', 'semesters.semester_id', '=', 'program_semesters.semester_id')
            ->where('program_semesters.program_id','=', $request[0])
            ->select('program_semesters.*','semesters.semester_id as sem_id', 'semesters.semester_name')
            ->get();

        $AssignedSemesterIds = DB::table('program_semesters')
            ->leftJoin('semesters', 'semesters.semester_id', '=', 'program_semesters.semester_id')
            ->where('program_semesters.program_id','=', $request[0])
            ->pluck('semesters.semester_id');

        $NotAssignedSemester = DB::table('semesters')
            ->whereNotIn('semester_id',$AssignedSemesterIds)
            ->get();

        $output = [
            'response' => [
                'code' => 200,
                'data'=>['AssignedSemester' =>$AssignedSemester, 'NotAssignedSemester' =>$NotAssignedSemester]
            ]
        ];
        return response()->json($output);

    }

    public function assignProgramSemester(Request $request) {
        $values = array('program_id' => $request->pr_id,'semester_id' => $request->sem_id);
        $insert =  DB::table('program_semesters')->insert($values);
        $output = [
            'response' => [
                'code' => 200,
                'data'=>['status' =>$insert]
            ]
        ];
        return response()->json($output);
    }

    public function deleteProgramSemester(Request $request) {

       $delete =  DB::table('program_semesters')
            ->where('program_id', '=', $request->pr_id)
            ->where('semester_id', '=', $request->sem_id)
           ->limit(1)
            ->delete();

        $output = [
            'response' => [
                'code' => 200,
                'data'=>['status' =>$delete]
            ]
        ];
        return response()->json($delete);
    }

}
