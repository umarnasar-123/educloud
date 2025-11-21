<?php

namespace App\Http\Controllers\Examination;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class CompletedPendingSheetController extends Controller
{
    //
    public function index()
    {
        $query_result = [];
        return view(
            'examination.complete_pending_sheet_status.complete_pending_sheet_status',
            ['query_result' => $query_result]
        );
    }

    public function result(Request $request)
    {
        //        dd($request->searchempid);
        if ($request->searchempid == null) {
            $query_result =  DB::select("
            select
course_id,
(select course_title from courses where course_id=a.course_id) as course_title,
emp_id,
Teacher,
offer_id,
a.offer_no,
total_marks,
(select program_short_name from programs where program_id=a.program_id) Program,
nvl(Result_status,'Pending') Result_status,

case
 when   result_Status='Posted' then
      'Change to Pending'
else
      null
end change_Posting_Status,
offer_type
from all_offerings a
where
offer_no='" . $request->searchofferno . "'
            ");
        } else {
            $query_result =  DB::select(
                "select
course_id,
(select course_title from courses where course_id=a.course_id) as course_title,
emp_id,
Teacher,
offer_id,
a.offer_no,
total_marks,
(select program_short_name from programs where program_id=a.program_id) Program,
nvl(Result_status,'Pending') Result_status,

case
 when   result_Status='Posted' then
      'Change to Pending'
else
      null
end change_Posting_Status,
offer_type
from all_offerings a
where
emp_id='" . $request->searchempid . "'"

            );
        }
        //        dd($query_result);
        return view('examination.complete_pending_sheet_status.complete_pending_sheet_status', ['query_result' => $query_result]);
    }

    public function completedSheet(Request $request)
    {
        //        dd($request->offer_no);
        $offer_no = $request->offer_no;
        $ofertype = Session::get('ofer_type');
        //        dd($ofertype);
        $user   = Session::get('userinfo');
        $emp_code = $user->emp_id;
        //            dd($ofer);
        /*DB::statement("
    update course_offering_detail set result_Status='' where  offer_no='$offer_no'

   delete from students_exams
   where  offer_no=:p2050_v_offer_no_to_change
");*/

        DB::statement("UPDATE course_offering_detail SET result_Status='' WHERE offer_no = ?", [$offer_no]);

        DB::statement("DELETE FROM students_exams WHERE offer_no = ?", [$offer_no]);


        DB::table('POSTED_TO_PENDING_LOG')->insert(
            array('emp_id' => $emp_code, 'offer_no' => $offer_no, 'created_at' => date('Y-m-d'))
        );

        return redirect('/sheet_to/pending/status')->with('message', 'All Exam Posted Successfully!');
    }

    public function submittedToCompleted(){

        $pending=DB::select("select * from submitted_exam where status='Pending' ");
        return view("examination.submitted_to_completed")->with(['pending'=>$pending]);

    }

    public function submittedToCompletedPost(Request $request){

        $input=$request->all();

foreach ($input['input'] as $val){
$submitted_exam=DB::select("select * from submitted_exam where status='Submitted' and offer_no='".$val['offer_no']."' ");


if(!empty($submitted_exam)){

    $course_offering_detail=DB::statement(" update submitted_exam set status='Completed' where offer_no ='".$val['offer_no']."'
 and status='Submitted'");
}
    $course_offering_detail=DB::statement(" update course_offering_detail set result_status='Completed' where offer_no ='".$val['offer_no']."'
 and result_status='Submitted'");
}

        return redirect()->back()->with(['success'=>'Result Completed']);
    }

}
