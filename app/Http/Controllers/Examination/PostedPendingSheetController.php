<?php

namespace App\Http\Controllers\Examination;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Session;

class PostedPendingSheetController extends Controller
{
    public function index()
    {
        $query_result = [];
        return view(
            'examination.posted_sheet_to_pending_status.posted_sheet_to_pending_status',
            ['query_result' => $query_result]
        );
    }

    public function result(Request $request)
    {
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

        nvl(Result_status,'Pending') as Result_Status,

        case
        when    Result_status='Completed'  then
            'Change to Pending'
        else
            null
        end change_Retult_Status,
                                        case
                            when    Result_status='Submitted'  then
            'Submitted to pending'
        else
            null
        end submitted_to_pending,
        offer_type
        from all_offerings a
        where
        offer_no='" . $request->searchofferno . "'
                    ");
        } else {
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

        nvl(Result_status,'Pending') as Result_Status,

        case
        when    Result_status='Completed'  then
            'Change to Pending'
        else
            null
        end change_Retult_Status,
                        case
                            when    Result_status='Submitted'  then
            'Submitted to pending'
        else
            null
        end submitted_to_pending,
        offer_type
        from all_offerings a
        where
        emp_id='" . $request->searchempid . "'
            ");
        }
        // dd($query_result);
        return view(
            'examination.posted_sheet_to_pending_status.posted_sheet_to_pending_status',
            ['query_result' => $query_result]
        );
    }

    public function postedSheetPending(Request $request)
    {
        //   dd($request->offer_no);
        //dd($request->course_id);
        $ofertype = Session::get('ofer_type');
        //        dd($ofertype);
        $user   = Session::get('userinfo');
        $emp_code = $user->emp_id;
        //            dd($ofer);
        DB::statement("
    update course_offering_detail set result_Status=''
   where  offer_no='" . $request->offer_no . "'

");
        // dd('stop');
        DB::delete("delete from submitted_exam where course_id='" . $request->course_id . "' and offer_no='" . $request->offer_no . "'");
        //return redirect('/exam/result/submission')->with('message', 'Status Change Successfully!');
        return redirect('/posted_sheet_to/pending/status')->with('message', 'Status Change Successfully!');
    }
}
