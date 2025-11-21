<?php

namespace App\Http\Controllers\Examination;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EditEGradeExamDataController extends Controller
{
    public function index()
    {
        return view('examination.edit_egrade_exam_data.edit_egrade_exam_data');
    }

    public function create()
    {
        //        $searchstudent=[];
        $data = DB::select("select course_title,course_id from courses
where course_id in (select course_id from class_code_Semester_courses where class_Code_id=
(select class_code_id from students_enrollment where student_id='277-2017'))
order by course_title");
        return view('examination.edit_egrade_exam_data.create', ['data' => $data]);
    }

    public function getEgradeExamData(Request $request)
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
