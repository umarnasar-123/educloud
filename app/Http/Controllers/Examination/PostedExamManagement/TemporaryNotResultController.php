<?php

namespace App\Http\Controllers\Examination\PostedExamManagement;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Examination\TemporaryNotShowingResult;
use Session;

class TemporaryNotResultController extends Controller
{
    public function create(Request $request)
    {
        $offer = DB::select("select to_char('Spring-'||to_number(to_char(sysdate,'YYYY')-1)) type1,
       to_char('Spring-'||to_number(to_char(sysdate,'YYYY')-1)) type2 from dual union all select
       to_char('Summer-'||to_number(to_char(sysdate,'YYYY')-1)) type1,
       to_char('Summer-'||to_number(to_char(sysdate,'YYYY')-1)) type2 from dual union all select
       to_char('Fall-'||to_number(to_char(sysdate,'YYYY')-1)) type1,
       to_char('Fall-'||to_number(to_char(sysdate,'YYYY')-1)) type2 from dual union all select
       'Spring-'||to_char(sysdate,'YYYY') type1,
       'Spring-'||to_char(sysdate,'YYYY') type2 from dual union all
       select 'Summer-'||to_char(sysdate,'YYYY'),
       'Summer-'||to_char(sysdate,'YYYY') from dual union all
       select 'Fall-'||to_char(sysdate,'YYYY'),'Fall-'||to_char(sysdate,'YYYY') from dual");
        $project = DB::select("select project,project_id from projects order by project_id");
        $faculty = DB::select("select faculty,faculty_id from faculties order by faculty_id");
        $dataset = DB::select(" select offer_type,project_id,faculty_id from TEMPORARY_NOT_SHOWING_RESULT
                                         order by project_id,faculty_id ");

        return view('examination.posted_exam.temp_not_res_show.index', [
            'offer' => $offer,
            'project' => $project, 'faculty' => $faculty, 'dataset' => $dataset
        ]);
    }

    public function addTemporaryShowingResult(Request $request)
    {
        $offer = DB::select("select to_char('Spring-'||to_number(to_char(sysdate,'YYYY')-1)) type1,
       to_char('Spring-'||to_number(to_char(sysdate,'YYYY')-1)) type2 from dual union all select
       to_char('Summer-'||to_number(to_char(sysdate,'YYYY')-1)) type1,
       to_char('Summer-'||to_number(to_char(sysdate,'YYYY')-1)) type2 from dual union all select
       to_char('Fall-'||to_number(to_char(sysdate,'YYYY')-1)) type1,
       to_char('Fall-'||to_number(to_char(sysdate,'YYYY')-1)) type2 from dual union all select
       'Spring-'||to_char(sysdate,'YYYY') type1,
       'Spring-'||to_char(sysdate,'YYYY') type2 from dual union all
       select 'Summer-'||to_char(sysdate,'YYYY'),
       'Summer-'||to_char(sysdate,'YYYY') from dual union all
       select 'Fall-'||to_char(sysdate,'YYYY'),'Fall-'||to_char(sysdate,'YYYY') from dual");
        $project = DB::select("select project,project_id from projects order by project_id");
        $faculty = DB::select("select faculty,faculty_id from faculties order by faculty_id");
        //
        return view('examination.posted_exam.temp_not_res_show.add_new_result', [
            'offer' => $offer,
            'project' => $project, 'faculty' => $faculty
        ]);
    }

    public function storeTemporaryResult(Request $request)
    {
        $add = TemporaryNotShowingResult::create([
            'offer_type' => $request->offer_types,
            'project_id' => $request->project_id,
            'faculty_id' => $request->faculty_id,
        ]);
        //                return redirect()->back()->with('success','Successfully Created');
        return redirect('/temp/not/show')->with('success', 'Added Successfully');
    }

    public function deleteTemporaryResult(Request $request)
    {
        TemporaryNotShowingResult::where('offer_type', $request->offer_type)
            ->where('project_id', $request->project_id)
            ->where('faculty_id', $request->faculty_id)
            ->delete();
        //                        return redirect()->back()->with('success','Successfully Deleted');
        return redirect('/temp/not/show')->with('success', 'Deleted Successfully');
    }

    public function updateTemporaryResult(Request $request)
    {
        $update = TemporaryNotShowingResult::where('offer_type', $request->offer_type1)
            ->where('project_id', $request->project_id1)
            ->where('faculty_id', $request->faculty_id1)
            ->update([
                'offer_type' => $request->offer_types,
                'project_id' => $request->project_id,
                'faculty_id' => $request->faculty_id,
            ]);
        return redirect('/temp/not/show')->with('success', 'Deleted Successfully');
    }
}
