<?php

namespace App\Http\Controllers\Examination;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Session;

class MultipleExamPostingController extends Controller
{
    public function index()
    {
        $result_sheet = [];
        $offer_type = DB::select('select year a,year b from offer_types order by to_number(substr(year,-4)) desc,sno');
        $project = DB::select('select project,project_id from projects order by project_id');
        $faculty = DB::select('select faculty,faculty_id from faculties order by faculty');
        $program = DB::select("select (select program_short_name from programs where program_id=a.program_id) as program,
                                offer_id from course_offering A where project_id='1' and program_id in (select program_id from programs where faculty_id='1')
                                and offer_type='Summer-2020' order by upper(program)");
        return view('examination.multiple_exam_posting.multiple_exam_posting', [
            'offer_type' => $offer_type,
            'project' => $project,
            'faculty' => $faculty,
            'program' => $program,
            'result_sheet' => $result_sheet
        ]);
    }

    public function getMulptipleExamPosting(Request $request)
    {
        Session::put('ofer_type', $request->offer_type);
        $offer_type = DB::select('select year a,year b from offer_types order by to_number(substr(year,-4)) desc,sno');
        $project = DB::select('select project,project_id from projects order by project_id');
        $faculty = DB::select('select faculty,faculty_id from faculties order by faculty');
        $program = DB::select("select (select program_short_name from programs where program_id=a.program_id) as program,
        offer_id from course_offering A where project_id='1' and program_id in (select program_id from programs where faculty_id='1')
        and offer_type='Summer-2020' order by upper(program)");

        $result_sheet = DB::select("select
        course_id,
        (select course_title from courses where course_id=a.course_id) as course_title,
        emp_id,
        Teacher,
        offer_id,
        a.offer_no,
        total_marks,
        Result_status,
        'OBE Sheet' Print_Sheet,
        'Non OBE Sheet' Print_Sheet2,
        case
        when  Result_Status='Completed' then
                'Post Me'
        else
                null
        end Post_Me,
        case
            when result_status='Completed' then
                'blue'
            else
                'black'
        end the_color
        from all_offerings a
        where offer_id='" . $request->program . "'");

        return view('examination.multiple_exam_posting.multiple_exam_posting', [
            'offer_type' => $offer_type,
            'project' => $project,
            'faculty' => $faculty,
            'program' => $program,
            'result_sheet' => $result_sheet
        ]);
    }

    public function multiplePosting(Request $request)
    {

        $ofertype = Session::get('ofer_type');
        //dd($ofertype);
        $user   = Session::get('userinfo');
        $emp_code = $user->emp_id;

        $all_offer_no=DB::table('all_offerings')->select('offer_no','result_status')
            ->where('result_status','Completed')
            ->whereIn('offer_no',$request->offerno)->get();

        foreach ($all_offer_no as $oferr) {
            $ofer=$oferr->offer_no;

            DB::statement("
            insert into students_exams(roll_no,STUDENT_ID,CLASS_CODE_id,SEMESTER_ID,offer_no,offer_type,COURSE_ID,EMP_ID,entry_date,entry_user,EXAM_DATE,WRITTEN_TEST,WRITTEN_TEST_OBT,other_Grade)
            select max(roll_no),
            student_id,
            (select class_code_id from students_enrollment where student_id=a.student_id),
            (select semester_id from main_class_codes where class_code_id=(select class_code_id from students_enrollment where student_id=a.student_id)),
            offer_no,
            '" . $ofertype . "',
            (select nvl(base_course_id,course_id) from student_course_reg_report where offer_no=a.offer_no and student_id=a.student_id) as course_id,
            max(emp_id),
            sysdate,
            '" . $emp_code . "',
            sysdate,
            sum(total_marks),
            round(sum(obtained_marks)),
            case
            when (select count(*) from I_Grade_Semester_students where offer_no=a.offer_no and student_id=a.student_id)>0 then
                'I'
            when (select count(*) from w_Grade_Semester_students where offer_no=a.offer_no and student_id=a.student_id)>0 then
                'W'
            end other_grade
            from sessional_exams a
            where offer_no='" . $ofer . "'
            group by student_id,offer_no,course_id

        ");
            DB::update("update course_offering_detail set result_status='Posted' where offer_no='" . $ofer . "'");
        }
        return redirect('/mutiple/exam/posting')->with('success', 'All Exam Posted Successfully!');
    }
}
