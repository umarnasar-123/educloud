<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ACLController extends Controller
{
    public function getProjects(){

        $emp_id = Auth::user()->emp_id;
//        dd(Auth::user()->emp_id);

        $data = DB::select("select project,project_id
                                    from projects
                                    where project_id in (select project_id from table(populate_projects('$emp_id')))
                                    order by project_id");

        return response()->json($data);
    }

    public function getFaculties(){

        $emp_id = Auth::user()->emp_id;
//        dd(Auth::user()->emp_id);

        $data = DB::select("select faculty,faculty_id
                                    from faculties
                                    where faculty_id in (select faculty_id from table(populate_faculties('$emp_id')))
                                    order by faculty_id");
        return response()->json($data);
    }

    public function getPrograms(){

        $emp_id = Auth::user()->emp_id;
//        dd(Auth::user()->emp_id);

        $data = DB::select("select program_name,program_id
                                    from programs
                                    where program_id in (select program_id from table(populate_programs('$emp_id')))
                                    order by program_id");

        return response()->json($data);
    }


}
