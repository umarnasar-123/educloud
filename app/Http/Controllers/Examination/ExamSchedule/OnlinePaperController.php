<?php

namespace App\Http\Controllers\Examination\ExamSchedule;

use App\Http\Controllers\Controller;
use App\Models\Examination\ExamtimetableHeader;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Session;
use App\Models\Examination\OnlinePaperSubmissionSchedule;

class OnlinePaperController extends Controller
{
    public function create(Request $request)
    {
        /*$offers = DB::select("select ROWIDTOCHAR(ROWID) as row_id,
        (select project from projects where project_id=a.project_id) Project,
        (select faculty from faculties where faculty_id=a.faculty_id) Faculty,
        offer_type,activity,submission_start_from_date,submission_due_date
        from online_paper_submission_schedule a order by submission_due_date
        ");*/

        $offers = DB::select("SELECT ROWIDTOCHAR(ROWID) AS row_id,a.project_id,a.faculty_id,
       (SELECT project FROM projects WHERE project_id = a.project_id) AS Project,
       (SELECT faculty FROM faculties WHERE faculty_id = a.faculty_id) AS Faculty,
       offer_type,
       activity,
       submission_start_from_date,
       submission_due_date
  FROM online_paper_submission_schedule a
 WHERE TO_NUMBER(SUBSTR(offer_type, INSTR(offer_type, '-') + 1)) IN (
           EXTRACT(YEAR FROM SYSDATE),
           EXTRACT(YEAR FROM SYSDATE) - 1
       )
 ORDER BY
       CASE
           WHEN TO_NUMBER(SUBSTR(offer_type, INSTR(offer_type, '-') + 1)) = EXTRACT(YEAR FROM SYSDATE) THEN 1
           ELSE 2
       END,
       submission_due_date");

        $emp_id = $request->session()->get('userinfo');
        $project = DB::select("select project,project_id from projects
                                where project_id in (select project_id from table(populate_projects('" . $emp_id->emp_id . "')))
                                order by project_id
                                ");
        $faculty = DB::select("select faculty,faculty_id from faculties
                                where faculty_id in (select faculty_id from table(populate_faculties('" . $emp_id->emp_id . "')))
                                order by faculty");
        $offer_type = DB::select("select year a,year b from offer_types
                                order by to_number(substr(year,-4)) desc,sno");
        //        return view('examination.exam_schedule.online_paper.create',compact('project','faculty'
        //            ,'offer_type'));

        return view('examination.exam_schedule.online_paper.index', compact('offers', 'project', 'faculty', 'offer_type'));
    }

    public function addNewSchedule(Request $request)
    {
        $emp_id = $request->session()->get('userinfo');
        $project = DB::select("select project,project_id from projects
                                where project_id in (select project_id from table(populate_projects('" . $emp_id->emp_id . "')))
                                order by project_id
                                ");

        $faculty = DB::select("select faculty,faculty_id from faculties
                                where faculty_id in (select faculty_id from table(populate_faculties('" . $emp_id->emp_id . "')))
                                order by faculty");
        $offer_type = DB::select("select year a,year b from offer_types order by to_number(substr(year,-4)) desc,sno");

        return view('examination.exam_schedule.online_paper.create', compact(
            'project',
            'faculty',
            'offer_type'
        ));
    }

    public function updateSchedule(Request $request)
    {

        /*$request->validate([
            'row_id' => 'required|integer',
            'project_id' => 'required|string',
            'faculty_id' => 'required|string',
            'offer_type' => 'required|string',
            'activity' => 'required|string',
            'submission_start_from_date' => 'required|date',
            'submission_due_date' => 'required|date',
        ]);*/

        $row_id = $request->row_id;

        $data = [
            'submission_start_from_date' => date('Y-m-d', strtotime($request->submission_start_from_date)),
            'submission_due_date' => date('Y-m-d', strtotime($request->submission_due_date))];

        $offer = DB::table('online_paper_submission_schedule')->where('rowid',$row_id)->update($data);

        return response()->json(['success' => true, 'message' => 'Online Paper Submission Date Updated Successfully!']);


        /*if ($offer) {
            $offer->update([
                'project' => $request->project,
                'faculty' => $request->faculty,
                'offer_type' => $request->offer_type,
                'activity' => $request->activity,
                'submission_start_from_date' => $request->submission_start_from_date,
                'submission_due_date' => $request->submission_due_date,
            ]);

            return response()->json(['success' => true, 'message' => 'Online Paper Submission Date Updated Successfully!']);
        } else {
            return response()->json(['success' => false, 'message' => 'Online Paper Submission Date Not Found!'], 404);
        }*/
    }

    public function storeNewSchedule(Request  $request)
    {
        $from_date = date('Y-m-d', strtotime($request->from_date));
        $due_date = date('Y-m-d', strtotime($request->due_date));
//        $add = OnlinePaperSubmissionSchedule::create([
//            'project_id' => $request->project_id,
//            'faculty_id' => $request->faculty_id,
//            'offer_type' => $request->offer_type,
//            'activity' => $request->activity_id,
//            'submission_start_from_date' => $from_date,
//            'submission_due_date' => $due_date,
//        ]);
//

        DB::table('online_paper_submission_schedule')->insert([
            'project_id' => $request->project_id,
            'faculty_id' => $request->faculty_id,
            'offer_type' => $request->offer_type,
            'activity' => $request->activity_id,
            'submission_start_from_date' => $from_date,
            'submission_due_date' => $due_date,
        ]);

        return redirect('/onlinepaper/generate');
    }
}
