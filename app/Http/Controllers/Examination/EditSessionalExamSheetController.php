<?php

namespace App\Http\Controllers\Examination;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class EditSessionalExamSheetController extends Controller
{
    public function index()
    {
        $posted_exam_list = [];
        return view('examination.edit_sessional_exam_sheet.edit_sessional_exam_sheet', ['posted_exam_list' => $posted_exam_list]);
        //        return view('examination.edit_sessional_exam_sheet.edit_sessional_exam_sheet');
    }
    public function editPostedSessionalExamList(Request $request)
    {
        $posted_exam_list = DB::select("select SESSIONAL_EXAM_ID,
        (select exam_title from sessional_exam_types where sessional_exam_id=a.sessional_exam_id) as Exam,
        SUB_ACTIVITY,
        obtained_marks,
        total_marks
        from SESSIONAL_EXAMS A
        where offer_no='" . $request->searchofferno . "'
        and student_id='" . $request->searchstdid . "'
        and '" . $request->searchofferno . "' is not null and '" . $request->searchstdid . "' is not null
        and offer_no=(select offer_no from course_offering_detail where offer_no=a.offer_no and result_status='Posted')
        order by sessional_exam_id
        ");
        //        dd($posted_exam_list);
        $posted = DB::select("select offer_no,written_Test_obt,written_Test
from students_exams a
where offer_no='" . $request->searchofferno . "'
and student_id='" . $request->searchstdid . "'
and '" . $request->searchofferno . "' is not null and '" . $request->searchstdid . "' is not null
and offer_no=(select offer_no from course_offering_detail where offer_no=a.offer_no and result_status='Posted')");
        return view('examination.edit_sessional_exam_sheet.edit_sessional_exam_sheet', [
            'posted_exam_list' => $posted_exam_list, 'posted' => $posted
        ]);
    }
}
