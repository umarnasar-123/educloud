<?php

namespace App\Http\Controllers\Examination;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EditCourseWiseExamDataController extends Controller
{
    public function index()
    {
        return view('examination.edit_coursewise_exam_data.edit_coursewise_exam_data');
    }

    public function create()
    {
        return view('examination.edit_coursewise_exam_data.create');
    }

    public function getCouseWiseExamData(Request $request)
    {
        $searchstudent = $request->input('searchstdid');
        $data = DB::select("select student_name, father_name, a.student_id, gender, b.student_id picstdid,
    case
     when gender='Male' then
          student_name||' S/O '||father_name
     else
          student_name||' D/O '||father_name
     end name_display,
    admission_Status, status,
    case
      when hostel_status='Active' then
           hostel_status
       else
           hostel_status||' '||hostel_dropped_date
    end hostel_status,
    case
      when transport_status='Check' then
           transport_Status
       else
           transport_status||' '||transport_dropped_date
    end transport_status,
    class_code||' ('||semester||') - '||class_code_id||' - '||project||' - '||faculty as class
     from students_enrollment_report a, students_pictures b
     where a.student_id=b.student_id(+)
     and a.student_id='" . $request->searchstdid . "'");
        return view('examination.edit_egrade_exam_data.edit_egrade_exam_data', ['data' => $data, 'searchstudent' => $searchstudent]);
    }
}
