<?php

namespace App\Http\Controllers\Examination\PostedExamManagement;

use App\Http\Controllers\Controller;
use App\Models\Examination\TemporaryNotShowingResult;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Session;
use App\Models\Examination\StudentsExamsWithheld;

class WithHeldStudentController extends Controller
{
    //
    public function create(Request $request)
    {
        $offer = DB::select(" select STUDENT_ID, OFFER_TYPE, REASON,OFFER_NO,
        (select student_name from students_enrollment_report where student_id=a.student_id) as Student_Name,
        (select father_name from students_enrollment_report where student_id=a.student_id) as Student_FName,
        (select project from projects where project_id=(select project_id from students_enrollment_report where student_id=a.student_id)) as Project,
        (select Program_short_name from programs where program_id=(select program_id from students_enrollment_report where student_id=a.student_id)) as Program,
        Entry_Date,
        entry_Date as entry_date_Display,
        entry_user,
        (select emp_name from employees where emp_id=a.entry_user) as Enter_By
        from STUDENTS_EXAMS_WITHHELD a order by 1 ");

        $offer_type = DB::select("select distinct offer_type as type1,offer_type as type2 from STUDENTS_EXAMS_WITHHELD
        union all
        select to_char('Fall-'||to_number(to_char(sysdate,'YYYY'))) type1,to_char('Fall-'||to_number(to_char(sysdate,'YYYY'))) type2 from dual
        union all
        select to_char('Spring-'||to_number(to_char(sysdate,'YYYY'))) type1,to_char('Spring-'||to_number(to_char(sysdate,'YYYY'))) type2  from dual
        --select 'Spring-'||to_char(sysdate,'YYYY') type1,'Spring-'||to_char(sysdate,'YYYY') type2 from dual
        union all
        select 'Summer-'||to_char(sysdate,'YYYY'),'Summer-'||to_char(sysdate,'YYYY') from dual
        union all
        select 'Fall-'||to_char(sysdate,'YYYY'),'Fall-'||to_char(sysdate,'YYYY') from dual");

        return view('examination.posted_exam.withheld_students.index', [
            'offer' => $offer, 'offer_type' => $offer_type
        ]);
    }
    public function addWitheheldResult(Request $request)
    {
        $offer_type = DB::select("select distinct offer_type as type1,offer_type as type2 from STUDENTS_EXAMS_WITHHELD
        union all
        select to_char('Fall-'||to_number(to_char(sysdate,'YYYY'))) type1,to_char('Fall-'||to_number(to_char(sysdate,'YYYY'))) type2 from dual
        union all
        select to_char('Spring-'||to_number(to_char(sysdate,'YYYY'))) type1,to_char('Spring-'||to_number(to_char(sysdate,'YYYY'))) type2  from dual
        --select 'Spring-'||to_char(sysdate,'YYYY') type1,'Spring-'||to_char(sysdate,'YYYY') type2 from dual
        union all
        select 'Summer-'||to_char(sysdate,'YYYY'),'Summer-'||to_char(sysdate,'YYYY') from dual
        union all
        select 'Fall-'||to_char(sysdate,'YYYY'),'Fall-'||to_char(sysdate,'YYYY') from dual");
        return view('examination.posted_exam.withheld_students.add_withheld_students', ['offer_type' => $offer_type]);
    }
    public function storeWithheldstudent(Request $request)
    {
        $emp_id = $request->session()->get('userinfo');
        $today_date =  date('y-M-d');

//        dd($request);
        $add = StudentsExamsWithheld::create([
            'student_id' => $request->student_id,
            'offer_type' => $request->offer_type,
            'entry_date' => $today_date,
            'entry_user' => $emp_id->emp_id,
            'reason' => $request->reason,
            'offer_no' => $request->offer_no,
        ]);
        return redirect('/withheld/students')->with('success', 'Successfully Added Withheld Record');
    }

    public function deleteWithHeld(Request $request)
    {
        StudentsExamsWithheld::where('offer_type', $request->offer_type)
            ->where('student_id', $request->student_id)
            ->delete();
        return redirect('/withheld/students')->with('success', 'Successfully Deleted Withheld Record');
    }

    public function updateWithheld(Request $request)
    {
        $update = StudentsExamsWithheld::where('offer_type', $request->offer_type1)
            ->where('student_id', $request->student_id1)
            ->update([
                'student_id' => $request->student_id,
                'offer_type' => $request->offer_types,
                'reason' => $request->reason
            ]);
        return redirect('/withheld/students')->with('success', 'Successfully Updated Withheld Record');
    }
}
