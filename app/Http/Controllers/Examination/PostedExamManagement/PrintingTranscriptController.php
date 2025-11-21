<?php

namespace App\Http\Controllers\Examination\PostedExamManagement;

use Auth;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PrintingTranscriptController extends Controller
{
    //
    public function printingTranscriptView(Request $request)
    {
        $data = "";
        $semester = "";
        $semester1 = [];
        $student_id = "";
        $cgpa = [];
        $cgpa_including = [];
        $offer_type = [];
        $degree_completion_status = [];
        $grading_criteria = [];
        $assm_gpa = [];
        return view('examination.posted_exam_result.printing_transcript', compact(
            'student_id',
            'semester',
            'data',
            'cgpa',
            'cgpa_including',
            'degree_completion_status',
            'offer_type',
            'grading_criteria',
            'semester1',
            'assm_gpa'
        ));
    }

    public function studentTranscriptData(Request $request)
    {
        $student_id = $request->input('searchstudents');
        $data = "";
        $search_message = true;
        if (isset($request->submitbtn)) {
            $search_message = false;
            $student_id = $request->searchstudents;
            // $data=StudentEnrollment::where('student_id',$student_id)->first();
            $emp_id = Auth::user()->emp_id;
            $data = DB::table('students_enrollment_report')
                ->whereIn('project_id', function ($query) use ($emp_id) {
                    $query->select('project_id')
                        ->from(DB::raw("table(populate_projects('$emp_id'))"));
                })
                ->whereIn('faculty_id', function ($query) use ($emp_id) {
                    $query->select('faculty_id')
                        ->from(DB::raw("table(populate_faculties('$emp_id'))"));
                })
                ->where('student_id', $student_id)
                ->first();
        }
        if ($data != "") {
            $show_all_view = true;
        } else {
            $show_all_view = false;
        }
        $offer_type = DB::select("select
        semester_id,a.offer_type
        from students_pass_and_fail_exams a
        where a.student_id='" . $student_id . "'
        and offer_type not in (select offer_type from temporary_not_showing_result
                             where (project_id,faculty_id) in (select project_id,faculty_id from students_Enrollment_report where student_id='" . $student_id . "'))
        order by semester_id ");
        $semester1 = DB::select("select
        distinct semester_id,
         (select semester_name from semesters where semester_id=a.semester_id) as Semester
        from students_pass_and_fail_exams a
        where a.student_id='" . $student_id . "'
        and offer_type not in (select offer_type from temporary_not_showing_result
                             where (project_id,faculty_id) in (select project_id,faculty_id from students_Enrollment_report where student_id='" . $student_id . "')
                            )
        order by semester_id");
        $std_admission_date = DB::select("select  batch_enrollment_Date as v_date from main_class_codes
        where class_code_id in (select class_Code_id from students_enrollment_report where student_id='" . $student_id . "')");
        //        dd($std_admission_date);
        //        dd($std_admission_date[0]->v_date);
        $admission_date = $std_admission_date[0]->v_date;
        $minimum_credit_hours = DB::select(" select  nvl(to_char(CREDIT_HRS), 'Not Set in Batch') as v_cr_hrs_needed from main_class_codes
        where class_code_id in (select class_Code_id from students_enrollment_report where student_id='" . $student_id . "')");
        //        dd($minimum_credit_hours);
        $m_crdt_hr = $minimum_credit_hours[0]->v_cr_hrs_needed;
        return view('examination.posted_exam_result.printing_transcript', compact(
            'student_id',
            'data',
            'semester1',
            'show_all_view',
            'offer_type',
            'admission_date',
            'm_crdt_hr'
        ));
        //            ,'semester','cgpa','cgpa_including','degree_completion_status','grading_criteria','assm_gpa'

    }
    public function updatePassingDate(Request $request)
    {
        $entry_date = date('Y-M-d', strtotime($request->passout_date));
        $value = DB::statement("
        UPDATE students_enrollment
        SET passout_date = '{$entry_date}'
        WHERE student_id = '{$request->student_iid}'");

        return redirect('/printing/transcript/data?searchstudents=' . $request->student_iid . '&submitbtn=submitbtn')->with('success', 'Updated Successfully');
    }
}
