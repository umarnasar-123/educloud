<?php

namespace App\Http\Controllers\College;

use App\Http\Controllers\Controller;

//use App\Http\Controllers\Controller as Controller;
use App\Models\College\ClgProgram;
use App\Models\College\ClgStudent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Chart;

class ClgDashboardController extends Controller
{
    public function  clgDashboard()
    {
        $students = ClgStudent::all();
        $programs = ClgProgram::count('id');

        //        $program_name = ClgProgram::select('name')->where('status','Y')->get();
        //        **************************************working*******************************
        $dashboard_gender_count = DB::select("select count(case when CLASS in ('1','2') then CLASS end) as Total ,
                                     count(case when CLASS= '1' then CLASS end) as firstyear ,
                                     count(case when CLASS= '2' then CLASS end) as secondyear
                                    from clg_students Where status ='Y' ");

        //        ****************************workijngss*******************************************


        //  $search_data=DB::select(" name") from clg_programs where status = 'Y';
        //$user = DB::table('clg_programs')->select('name')->where('status', 'Y')->get();
        $dashboard_program_count = DB::select("select count(case when PROGRAM_ID in ('1','2','3','21') then PROGRAM_ID end) as Total ,
                                     count(case when PROGRAM_ID= '1' then PROGRAM_ID end) as PreEngineering ,
                                     count(case when PROGRAM_ID= '2' then PROGRAM_ID end) as PreMedical ,
                                     count(case when PROGRAM_ID= '3' then PROGRAM_ID end) as Computer ,
                                     count(case when PROGRAM_ID= '21' then PROGRAM_ID end) as COMMERCE
                                    from clg_students Where status ='Y' ");

        return view("college_dashboard.clg_dashboard", ['students' => $students, 'programs' => $programs, 'dashboard_gender_count' => $dashboard_gender_count, 'dashboard_program_count' => $dashboard_program_count]);
    }
}
