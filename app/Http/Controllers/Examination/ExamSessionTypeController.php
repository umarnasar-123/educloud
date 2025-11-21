<?php

namespace App\Http\Controllers\Examination;

use App\Models\Examination\SessionalExamType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class ExamSessionTypeController extends Controller
{
    public function index()
    {
        $session_types = DB::select("select
sno,
SESSIONAL_EXAM_ID,
EXAM_TITLE,
total_marks
from SESSIONAL_EXAM_TYPES");
        //        dd($session_types[0]->sessional_exam_id);
        //dd($session_types);
        return view('examination.session_type.session_type_list', ['session_types' => $session_types]);
    }
    public function create()
    {
        return view('examination.session_type.create_session');
    }
    public function store(Request $request)
    {
        //        dd($request->exam_title);
        $sessional_exam_id = SessionalExamType::latest('sessional_exam_id')->first();
        //        dd($sessional_exam_id);
        $data = DB::select("SELECT MAX(sno) as ss_no FROM SESSIONAL_EXAM_TYPES");
        //        dd($data[0]->ss_no);
        $t_id = $data[0]->ss_no + 1;
        //        dd($t_id);
        $sessionn = $sessional_exam_id->sessional_exam_id + 1;
        //        dd($sessionn);
        $session = SessionalExamType::create([
            'sno' => $t_id,
            'sessional_exam_id' => $sessionn,
            'exam_title' => $request->exam_title,
            'total_marks' => $request->total_marks
        ]);
        //        dd($session);
        return redirect()->back()->with('success', 'Successfuly Added New Session');
    }
}
