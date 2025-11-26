<?php

namespace App\Http\Controllers\StudentCenter;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Students\StudentEnrollment;
use App\Models\StudentCenter\BalanceLimitPermission;
use App\Traits\SearchStudentSessionData;
use View;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;


class StudentGrantPermissionController extends Controller
{
    use SearchStudentSessionData;
    public function allow_l_grade()
    {
        return view('student_center.grant_permission.allow_l_grade');
    }

    public function allow_w_grade()
    {
        return view('student_center.grant_permission.allow_w_grade');
    }
    //////////////////////////********Balance Limit Permission****************************///////////////////////
    public function balanceLimitView()
    {
        $blnc_view = [];
        //    $data=[];
        $data = "";
        $std_id = "";
        $student_id = "";
        //    $blnc_view="";
        $existing_limit = [];
        $search_message = true;
        if (isset($request->submitbtn)) {
            // dd($request);
            $search_message = false;
            $student_id = $request->search_student;
            // $data=StudentEnrollment::where('student_id',$student_id)->first();
            $emp_id = Auth::user()->emp_id;
            $data = DB::table('students_enrollment_report')
                // ->whereIn('project_id', function ($query) use ($emp_id) {
                //     $query->select('project_id')
                //         ->from(DB::raw("table(populate_projects('$emp_id'))"));
                // })
                // ->whereIn('faculty_id', function ($query) use ($emp_id) {
                //     $query->select('faculty_id')
                //         ->from(DB::raw("table(populate_faculties('$emp_id'))"));
                // })
                ->where('student_id', $student_id)
                ->first();
$data = fetchLowercaseResults($data);

        }
        if ($data != "") {
            $show_all_view = true;
        } else {
            $show_all_view = false;
        }
        return view('student_center.grant_permission.balance_limit_permission', compact('data', 'student_id', 'show_all_view', 'search_message', 'blnc_view', 'existing_limit', 'std_id'));
    }
    public function balanceStudentDatan(Request $request)
    {
        $student_id = $request->input('search_student');
        $aalow_reason = $request->input('alllow_reason');
        //        $std_id=$request->session()->get('student_id');
        $offer_type = $request->input('type1');
        //        $student_id="";
        //    $blnc_view="";
        $data = "";
        $existing_limit = [];
        $search_message = true;
        if (isset($request->submitbtn)) {
            // dd($request);
            $search_message = false;
            $student_id = $student_id;
            // $data=StudentEnrollment::where('student_id',$student_id)->first();
            $emp_id = Auth::user()->emp_id;
            $data = DB::table('students_enrollment_report')

                ->where('student_id', $student_id)
                ->first();
$data = fetchLowercaseResults($data);

        }
        if ($data != "") {
            $show_all_view = true;
        } else {
            $show_all_view = false;
        }

       $blnc_view = DB::select("
    SELECT CONCAT('Fall-', YEAR(CURDATE()) - 1) AS type1,
           CONCAT('Fall-', YEAR(CURDATE()) - 1) AS type2
    UNION ALL
    SELECT CONCAT('Spring-', YEAR(CURDATE())) AS type1,
           CONCAT('Spring-', YEAR(CURDATE())) AS type2
    UNION ALL
    SELECT CONCAT('Summer-', YEAR(CURDATE())) AS type1,
           CONCAT('Summer-', YEAR(CURDATE())) AS type2
    UNION ALL
    SELECT CONCAT('Fall-', YEAR(CURDATE())) AS type1,
           CONCAT('Fall-', YEAR(CURDATE())) AS type2
");


$blnc_view = fetchLowercaseResults($blnc_view);

        // $existing_limit = DB::select("select a.student_id,initcap(student_name) as student_name,
        // (select project from projects where project_id=a.project_id) as Project,
        // (select nvl(faculty_short_name,Faculty) from faculties where faculty_id=a.faculty_id) as Faculty,
        // (select Department_Name from departments where department_id=a.department_id) as Department,
        // (select nvl(program_short_name,Program_name) from programs where program_id=a.program_id) as Program,
        // status,
        // class_code,
        // b.offer_type,
        // b.allow_reason,
        // b.allow_date,
        // b.entry_user,
        // (select emp_name from employees where emp_id=b.entry_user) as Allow_By,
        // (select sum(credit_hrs) from student_course_Reg_report where student_id=a.student_id and offer_type=b.offer_type) as Reg_CrHrs,
        // case
        //   when (select nvl(sum(credit_hrs),0) from student_course_Reg_report where student_id=a.student_id and offer_type=b.offer_type)>0 then
        //           null
        //   else
        //          'X'
        // end Remove
        // from students_enrollment_report a,balance_limit_permission b
        // where a.student_id=b.student_id
        // and a.student_id='" . $student_id . "'
        // order by b.allow_date desc");

        $existing_limit = DB::select("
    SELECT
        a.student_id,
        CONCAT(UCASE(LEFT(a.student_name, 1)), LCASE(SUBSTRING(a.student_name, 2))) AS student_name,
        (SELECT project FROM projects WHERE project_id = a.project_id) AS Project,
        (SELECT COALESCE(faculty_short_name, Faculty) FROM faculties WHERE faculty_id = a.faculty_id) AS Faculty,
        (SELECT Department_Name FROM departments WHERE department_id = a.department_id) AS Department,
        (SELECT COALESCE(program_short_name, Program_name) FROM programs WHERE program_id = a.program_id) AS Program,
        a.status,
        a.class_code,
        b.offer_type,
        b.allow_reason,
        b.allow_date,
        b.entry_user,
        (SELECT emp_name FROM employees WHERE emp_id = b.entry_user) AS Allow_By,
        (SELECT SUM(credit_hrs) FROM student_course_Reg_report WHERE student_id = a.student_id AND offer_type = b.offer_type) AS Reg_CrHrs,
        CASE
            WHEN (SELECT COALESCE(SUM(credit_hrs), 0) FROM student_course_Reg_report WHERE student_id = a.student_id AND offer_type = b.offer_type) > 0
            THEN NULL
            ELSE 'X'
        END AS Remove
    FROM students_enrollment_report a
    INNER JOIN balance_limit_permission b ON a.student_id = b.student_id
    WHERE a.student_id = ?
    ORDER BY b.allow_date DESC
", [$student_id]);


$existing_limit = fetchLowercaseResults($existing_limit);

        return view(
            'student_center.grant_permission.balance_limit_permission',
            compact('data', 'student_id', 'show_all_view', 'search_message', 'blnc_view', 'existing_limit')
        );
    }
    public  function balanceLimitPermission(Request $request)
    {
        //        dd($request);

        Session::put('student_id', $request->student_id);
        //        dd($std_id);
        $print_vcno = [];

        $student_id = $request->session()->get('student_id');
        //    dd($request->student_id);
        $emp_id = $request->session()->get('userinfo');
        $data = "";
        //    $student_id="";
        //    $blnc_view="";
        $existing_limit = [];
        $search_message = true;
        if (isset($request->submitbtn)) {
            // dd($request);
            $search_message = false;
            $student_id = $student_id;
            // $data=StudentEnrollment::where('student_id',$student_id)->first();
            $emp_id = Auth::user()->emp_id;
            $data = DB::table('students_enrollment_report')
                ->where('student_id', $student_id)
                ->first();
            $data = fetchLowercaseResults($data);

        }
        if ($data != "") {
            $show_all_view = true;
        } else {
            $show_all_view = false;
        }

       $blnc_view = DB::select("
    SELECT CONCAT('Fall-', YEAR(CURDATE()) - 1) AS type1,
           CONCAT('Fall-', YEAR(CURDATE()) - 1) AS type2
    UNION ALL
    SELECT CONCAT('Spring-', YEAR(CURDATE())) AS type1,
           CONCAT('Spring-', YEAR(CURDATE())) AS type2
    UNION ALL
    SELECT CONCAT('Summer-', YEAR(CURDATE())) AS type1,
           CONCAT('Summer-', YEAR(CURDATE())) AS type2
    UNION ALL
    SELECT CONCAT('Fall-', YEAR(CURDATE())) AS type1,
           CONCAT('Fall-', YEAR(CURDATE())) AS type2
");
            $blnc_view = fetchLowercaseResults($blnc_view);

        //    $std_id="";
        if ($student_id !== null && $request->alllow_reason !== null && $request->type1 !== null) {
            //       $limit= BalanceLimitPermission::create([
            //                'Student_Id' => $request->std_id,
            //                'Offer_type' => $request->type1,
            //                'Allow_Reason' => $request->alllow_reason ,
            //                'Allow_Date' => date('d-M-y'),
            //                'Entry_User' => $emp_id
            //            ]);
            //        dd($emp_id->emp_id);
            //        $today_date =  date('d-M-y');
            $today_date = Carbon::now();
            $limit = DB::insert(" insert into balance_limit_permission (student_Id,offer_type,allow_reason,allow_date,entry_user)
         values('" . $student_id . "','" . $request->type1 . "','" . $request->alllow_reason . "'
         ,'" . $today_date . "','" . $emp_id . "')");
            //        dd($limit);
        }
        //    $std_id=$request->std_id;
        //dd($student_id);
        $offer_type = $request->type1;
        //    dd($offer_type);
        // $existing_limit = DB::select("select a.student_id,initcap(student_name) as student_name,
        // (select project from projects where project_id=a.project_id) as Project,
        // (select nvl(faculty_short_name,Faculty) from faculties where faculty_id=a.faculty_id) as Faculty,
        // (select Department_Name from departments where department_id=a.department_id) as Department,
        // (select nvl(program_short_name,Program_name) from programs where program_id=a.program_id) as Program,
        // status,
        // class_code,
        // b.offer_type,
        // b.allow_reason,
        // b.allow_date,
        // b.entry_user,
        // (select emp_name from employees where emp_id=b.entry_user) as Allow_By,
        // (select sum(credit_hrs) from student_course_Reg_report where student_id=a.student_id and offer_type=b.offer_type) as Reg_CrHrs,
        // case
        //   when (select nvl(sum(credit_hrs),0) from student_course_Reg_report where student_id=a.student_id and offer_type=b.offer_type)>0 then
        //           null
        //   else
        //          'X'
        // end Remove
        // from students_enrollment_report a,balance_limit_permission b
        // where a.student_id=b.student_id
        // and a.student_id='" . $student_id . "'
        // order by b.allow_date desc");

        $existing_limit = DB::select("
    SELECT
        a.student_id,
        CONCAT(UCASE(LEFT(a.student_name, 1)), LCASE(SUBSTRING(a.student_name, 2))) AS student_name,
        (SELECT project FROM projects WHERE project_id = a.project_id) AS Project,
        (SELECT COALESCE(faculty_short_name, Faculty) FROM faculties WHERE faculty_id = a.faculty_id) AS Faculty,
        (SELECT Department_Name FROM departments WHERE department_id = a.department_id) AS Department,
        (SELECT COALESCE(program_short_name, Program_name) FROM programs WHERE program_id = a.program_id) AS Program,
        a.status,
        a.class_code,
        b.offer_type,
        b.allow_reason,
        b.allow_date,
        b.entry_user,
        (SELECT emp_name FROM employees WHERE emp_id = b.entry_user) AS Allow_By,
        (SELECT SUM(credit_hrs) FROM student_course_Reg_report WHERE student_id = a.student_id AND offer_type = b.offer_type) AS Reg_CrHrs,
        CASE
            WHEN (SELECT COALESCE(SUM(credit_hrs), 0) FROM student_course_Reg_report WHERE student_id = a.student_id AND offer_type = b.offer_type) > 0
            THEN NULL
            ELSE 'X'
        END AS Remove
    FROM students_enrollment_report a
    INNER JOIN balance_limit_permission b ON a.student_id = b.student_id
    WHERE a.student_id = ?
    ORDER BY b.allow_date DESC
", [$student_id]);

        //    dd($existing_limit);
        //    return view('student_center.grant_permission.balance_limit_permission',['blnc_view'=>$blnc_view
        //        ,'data'=>$data,'std_id'=>$std_id,'existing_limit'=>$existing_limit,'offer_type'=>$offer_type])->with('success','Successfully Inserted');
        return redirect()->back()->with('success', 'Successfully Inserted');
    }
    public function deleteBalanceLimitPermission(Request $request)
    {
        //dd($request);
        //    $std_id="";
        $std_id = $request->session()->get('student_id');
        if ($request->student_id !== null  && $request->offer_no !== null) {
            //       $limit= BalanceLimitPermission::create([
            //                'Student_Id' => $request->std_id,
            //                'Offer_type' => $request->type1,
            //                'Allow_Reason' => $request->alllow_reason ,
            //                'Allow_Date' => date('d-M-y'),
            //                'Entry_User' => $emp_id
            //            ]);
            //        dd($emp_id->emp_id);
            //        $today_date =  date('d-M-y');
            $today_date = Carbon::now();
            $limit = DB::delete(" delete from balance_Limit_Permission
        where student_id='" . $request->student_id . "' and offer_type='" . $request->offer_no . "'");
        }
        return redirect()->back()->with('success', 'Successfully Deleted');
    }
    //////////////////////////********Pre Requisite Limit Permission****************************///////////////////////

    public  function prereqLimitPermissionView()
    {
        $blnc_view = [];
        //    $data=[];
        $data = "";
        $std_id = "";
        $student_id = "";
        //    $blnc_view="";
        $existing_limit = [];
        $search_message = true;
        if (isset($request->submitbtn)) {
            // dd($request);
            $search_message = false;
            $student_id = $request->search_student;
            // $data=StudentEnrollment::where('student_id',$student_id)->first();
            $emp_id = Auth::user()->emp_id;
            $data = DB::table('students_enrollment_report')

                ->where('student_id', $student_id)
                ->first();
$data = fetchLowercaseResults($data);

        }
        if ($data != "") {
            $show_all_view = true;
        } else {
            $show_all_view = false;
        }
        return view('student_center.grant_permission.prereq_limit_permission', compact('data', 'student_id', 'show_all_view', 'search_message', 'blnc_view', 'existing_limit', 'std_id'));
    }
    public function prereqLimitByOfferNo(Request $request)
    {
        $this->SearchStudentRequestSession($request);
        $submitbtn = session('submitbtn'); // 'submitbtn' ki value retrieve karna
        $searchStudent = session('search_student');
        $student_id = isset($request->search_student) ? $request->search_student : $searchStudent;
        //    $student_id=$request->session()->get('student_id');
        $aalow_reason = $request->input('alllow_reason');
        $offer_type = $request->input('type1');
        //    dd($std_id);
        $data = "";
        //    $student_id="";
        $search_message = true;
        $existing_limit = "";
        $SubmitBtn = isset($request->submitbtn) ? $request->submitbtn : $submitbtn;
        if (isset( $SubmitBtn)) {
            // dd($request);
            $search_message = false;
            $student_id = $student_id;
            // $data=StudentEnrollment::where('student_id',$student_id)->first();
            $emp_id = Auth::user()->emp_id;
            $data = DB::table('students_enrollment_report')

                ->where('student_id', $student_id)
                ->first();

$data = fetchLowercaseResults($data);

        }
        if ($data != "") {
            $show_all_view = true;
        } else {
            $show_all_view = false;
        }
        //    $data = DB::select("select student_name, father_name, a.student_id, gender, b.student_id picstdid,
        //    case
        //     when gender='Male' then
        //          student_name||' S/O '||father_name
        //     else
        //          student_name||' D/O '||father_name
        //     end name_display,
        //    admission_Status, status,
        //    case
        //      when hostel_status='Active' then
        //           hostel_status
        //       else
        //           hostel_status||' '||hostel_dropped_date
        //    end hostel_status,
        //    case
        //      when transport_status='Active' then
        //           transport_Status
        //       else
        //           transport_status||' '||transport_dropped_date
        //    end transport_status,
        //    class_code||' ('||semester||') - '||class_code_id||' - '||project||' - '||faculty as class
        //     from students_enrollment_report a, students_pictures b
        //     where a.student_id=b.student_id(+)
        //     and a.student_id='" . $std_id . "'");

            $blnc_view = DB::select("
    SELECT CONCAT('Fall-', YEAR(CURDATE()) - 1) AS type1,
           CONCAT('Fall-', YEAR(CURDATE()) - 1) AS type2
    UNION ALL
    SELECT CONCAT('Spring-', YEAR(CURDATE())) AS type1,
           CONCAT('Spring-', YEAR(CURDATE())) AS type2
    UNION ALL
    SELECT CONCAT('Summer-', YEAR(CURDATE())) AS type1,
           CONCAT('Summer-', YEAR(CURDATE())) AS type2
    UNION ALL
    SELECT CONCAT('Fall-', YEAR(CURDATE())) AS type1,
           CONCAT('Fall-', YEAR(CURDATE())) AS type2
");

$blnc_view = fetchLowercaseResults($blnc_view);

        // $existing_limit = DB::select("
        // select a.student_id,initcap(student_name) as student_name,
        // (select project from projects where project_id=a.project_id) as Project,
        // (select nvl(faculty_short_name,Faculty) from faculties where faculty_id=a.faculty_id) as Faculty,
        // (select Department_Name from departments where department_id=a.department_id) as Department,
        // (select nvl(program_short_name,Program_name) from programs where program_id=a.program_id) as Program,
        // status,
        // class_code,
        // b.offer_type,
        // b.allow_reason,
        // b.allow_date,
        // b.entry_user,
        // (select emp_name from employees where emp_id=b.entry_user) as Allow_By,
        // (select sum(credit_hrs) from student_course_Reg_report where student_id=a.student_id and offer_type=b.offer_type) as Reg_CrHrs,
        // case
        //   when (select nvl(sum(credit_hrs),0) from student_course_Reg_report where student_id=a.student_id and offer_type=b.offer_type)>0 then
        //           null

        //   else
        //          'X'
        // end Remove
        // from students_enrollment_report a,prereq_limit_permission b
        // where a.student_id=b.student_id
        // and a.student_id='" . $student_id . "'
        // order by b.allow_date desc");

       $existing_limit = DB::select("
    SELECT 
        a.student_id,
        CONCAT(UCASE(LEFT(a.student_name, 1)), LCASE(SUBSTRING(a.student_name, 2))) AS student_name,

        (SELECT project FROM projects WHERE project_id = a.project_id) AS project,

        (SELECT COALESCE(faculty_short_name, faculty) 
         FROM faculties 
         WHERE faculty_id = a.faculty_id) AS faculty,

        (SELECT department_name 
         FROM departments 
         WHERE department_id = a.department_id) AS department,

        (SELECT COALESCE(program_short_name, program_name) 
         FROM programs 
         WHERE program_id = a.program_id) AS program,

        a.status,
        a.class_code,

        b.offer_type,
        b.allow_reason,
        b.allow_date,
        b.entry_user,

        (SELECT emp_name FROM employees WHERE emp_id = b.entry_user) AS allow_by,

        (SELECT SUM(credit_hrs) 
         FROM student_course_reg_report 
         WHERE student_id = a.student_id 
           AND offer_type = b.offer_type) AS reg_crhrs,

        CASE 
            WHEN (SELECT COALESCE(SUM(credit_hrs), 0)
                  FROM student_course_reg_report 
                  WHERE student_id = a.student_id 
                    AND offer_type = b.offer_type) > 0
            THEN NULL
            ELSE 'X'
        END AS remove_flag

    FROM students_enrollment_report a
    JOIN prereq_limit_permission b 
        ON a.student_id = b.student_id

    WHERE a.student_id = '" . $student_id . "'
    ORDER BY b.allow_date DESC
");




$existing_limit = fetchLowercaseResults($existing_limit);

        //    dd($existing_limit);
        return view(
            'student_center.grant_permission.prereq_limit_permission',
            compact('data', 'student_id', 'show_all_view', 'search_message', 'blnc_view', 'existing_limit')
        );
    }


    public function form(Request $request)
    {
        $exam = null;
        $student_id=$request->student_id;
        $offer_no=$request->offer_no;
        if ($request->isMethod('post')) {
            $request->validate([
                'student_id' => 'required',
                'offer_no' => 'required',
            ]);

            $exam = DB::table('students_exams')
                ->where('student_id', $request->student_id)
                ->where('offer_no', $request->offer_no)
                ->first();

            if (!$exam) {
                return back()->with('error', 'Record not found')->withInput();
            }
        }

        return view('student_center.grant_permission.form', compact('exam','student_id','offer_no'));
    }

    public function update(Request $request, $student_id, $offer_no)
    {
        $request->validate([
            'WRITTEN_TEST' => 'nullable|numeric',
            'WRITTEN_TEST_OBT' => 'nullable|numeric',
            'OTHER_GRADE' => 'nullable|string|max:255',
        ]);

        DB::table('students_exams')
            ->where('student_id', $student_id)
            ->where('offer_no', $offer_no)
            ->update([
                'written_test' => $request->written_test,
                'written_test_obt' => $request->written_test_obt,
                'other_grade' => $request->other_grade,
            ]);

             // Handle table not existing
    try {
        DB::table('students_exams_watch')
            ->where('student_id', $student_id)
            ->where('new_offer_no', $offer_no)
            ->delete();
    } catch (QueryException $e) {
        if (str_contains($e->getMessage(), 'ORA-00942') || str_contains($e->getMessage(), 'base table or view not found')) {
            // Table does not exist, silently ignore or log
            Log::warning('Table sessional_exams_log does not exist.');
        } else {
            // Rethrow if it's a different error
            throw $e;
        }
    }

    try {
        DB::table('old_emp_bk')
            ->where('student_id', $student_id)
            ->where('new_offer_no', $offer_no)
            ->delete();
    } catch (QueryException $e) {
        if (str_contains($e->getMessage(), 'ORA-00942') || str_contains($e->getMessage(), 'base table or view not found')) {
            // Table does not exist, silently ignore or log
            Log::warning('Table sessional_exams_log does not exist.');
        } else {
            // Rethrow if it's a different error
            throw $e;
        }
    }

        return redirect()->route('students-grantpermission.form')->with('success', 'Record updated successfully');
    }


    public function prereqLimitPermission(Request $request)
    {
        $emp_id = $request->session()->get('userinfo');
        $student_id = $request->session()->get('student_id');
        $data = "";
        //    $student_id="";
        $search_message = true;
        $existing_limit = "";
        if (isset($request->submitbtn)) {
            // dd($request);
            $search_message = false;
            $student_id = $student_id;
            // $data=StudentEnrollment::where('student_id',$student_id)->first();
            $emp_id = Auth::user()->emp_id;
            $data = DB::table('students_enrollment_report')
                ->where('student_id', $student_id)
                ->first();

$data = fetchLowercaseResults($data);

        }
        if ($data != "") {
            $show_all_view = true;
        } else {
            $show_all_view = false;
        }

    $blnc_view = DB::select("
    SELECT CONCAT('Fall-', YEAR(CURDATE()) - 1) AS type1,
           CONCAT('Fall-', YEAR(CURDATE()) - 1) AS type2
    UNION ALL
    SELECT CONCAT('Spring-', YEAR(CURDATE())) AS type1,
           CONCAT('Spring-', YEAR(CURDATE())) AS type2
    UNION ALL
    SELECT CONCAT('Summer-', YEAR(CURDATE())) AS type1,
           CONCAT('Summer-', YEAR(CURDATE())) AS type2
    UNION ALL
    SELECT CONCAT('Fall-', YEAR(CURDATE())) AS type1,
           CONCAT('Fall-', YEAR(CURDATE())) AS type2
");

$blnc_view = fetchLowercaseResults($blnc_view);

        //    $std_id="";
        if ($student_id !== null && $request->alllow_reason !== null && $request->type1 !== null) {
            //       $limit= BalanceLimitPermission::create([
            //                'Student_Id' => $request->std_id,
            //                'Offer_type' => $request->type1,
            //                'Allow_Reason' => $request->alllow_reason ,
            //                'Allow_Date' => date('d-M-y'),
            //                'Entry_User' => $emp_id
            //            ]);
            //        dd($emp_id->emp_id);
            //        $today_date =  date('d-M-y');
            $today_date = Carbon::now();
            $limit = DB::insert(" insert into preReq_Limit_Permission (Student_Id,Offer_type,Allow_Reason,Allow_Date,Entry_User)
         values('" . $student_id . "','" . $request->type1 . "','" . $request->alllow_reason . "'
         ,'" . $today_date . "','" . $emp_id . "')");
        }
        //    dd($limit);
    //     $existing_limit = DB::select("select a.student_id,initcap(student_name) as student_name,
    // (select project from projects where project_id=a.project_id) as Project,
    // (select nvl(faculty_short_name,Faculty) from faculties where faculty_id=a.faculty_id) as Faculty,
    // (select Department_Name from departments where department_id=a.department_id) as Department,
    // (select nvl(program_short_name,Program_name) from programs where program_id=a.program_id) as Program,
    // status,
    // class_code,
    // b.offer_type,
    // b.allow_reason,
    // b.allow_date,
    // b.entry_user,
    // (select emp_name from employees where emp_id=b.entry_user) as Allow_By,
    // (select sum(credit_hrs) from student_course_Reg_report where student_id=a.student_id and offer_type=b.offer_type) as Reg_CrHrs,
    // case
    //   when (select nvl(sum(credit_hrs),0) from student_course_Reg_report where student_id=a.student_id and offer_type=b.offer_type)>0 then
    //           null

    //   else
    //          'X'
    // end Remove
    // from students_enrollment_report a,prereq_limit_permission b
    // where a.student_id=b.student_id
    // and a.student_id='" . $student_id . "'
    // order by b.allow_date desc");

    $existing_limit = DB::table('students_enrollment_report as a')
    ->join('prereq_limit_permission as b', 'a.student_id', '=', 'b.student_id')
    ->select(
        'a.student_id',
        DB::raw('CONCAT(UCASE(LEFT(a.student_name,1)), LCASE(SUBSTRING(a.student_name,2))) as student_name'),
        DB::raw('(SELECT project FROM projects WHERE project_id = a.project_id) as project'),
        DB::raw('(SELECT COALESCE(faculty_short_name, faculty) FROM faculties WHERE faculty_id = a.faculty_id) as faculty'),
        DB::raw('(SELECT department_name FROM departments WHERE department_id = a.department_id) as department'),
        DB::raw('(SELECT COALESCE(program_short_name, program_name) FROM programs WHERE program_id = a.program_id) as program'),
        'a.status',
        'a.class_code',
        'b.offer_type',
        'b.allow_reason',
        'b.allow_date',
        'b.entry_user',
        DB::raw('(SELECT emp_name FROM employees WHERE emp_id = b.entry_user) as allow_by'),
        DB::raw('(SELECT SUM(credit_hrs) FROM student_course_reg_report WHERE student_id = a.student_id AND offer_type = b.offer_type) as reg_crhrs'),
        DB::raw("(CASE WHEN (SELECT COALESCE(SUM(credit_hrs),0) FROM student_course_reg_report WHERE student_id = a.student_id AND offer_type = b.offer_type) > 0 THEN NULL ELSE 'X' END) as remove")
    )
    ->where('a.student_id', $student_id)
    ->orderBy('b.allow_date', 'desc')
    ->get();


        //    dd($existing_limit);
        //    return view('student_center.grant_permission.balance_limit_permission',['blnc_view'=>$blnc_view
        //        ,'data'=>$data,'std_id'=>$std_id,'existing_limit'=>$existing_limit]);

        //    dd($limit);


        //    dd($existing_limit);
        //    return view('student_center.grant_permission.balance_limit_permission',['blnc_view'=>$blnc_view
        //        ,'data'=>$data,'std_id'=>$std_id,'existing_limit'=>$existing_limit]);
        //    return redirect()->back()->with('success','Successfully Inserted');
        return redirect()->back()->with('success', 'Successfully Inserted');
    }
    //**********************Time Clash Limit Permission************************************************************
    public function timeClashLimitView()
    {
        $blnc_view = [];
        //    $data=[];
        $data = "";
        $std_id = "";
        $student_id = "";
        //    $blnc_view="";
        $existing_limit = [];
        $search_message = true;
        if (isset($request->submitbtn)) {
            // dd($request);
            $search_message = false;
            $student_id = $request->search_student;
            // $data=StudentEnrollment::where('student_id',$student_id)->first();
            $emp_id = Auth::user()->emp_id;
            $data = DB::table('students_enrollment_report')

                ->where('student_id', $student_id)
                ->first();
            $data = fetchLowercaseResults($data);

        }
        if ($data != "") {
            $show_all_view = true;
        } else {
            $show_all_view = false;
        }
        return view('student_center.grant_permission.time_clash_limit_permission', compact('data', 'student_id', 'show_all_view', 'search_message', 'blnc_view', 'existing_limit', 'std_id'));
        //        return view('student_center.grant_permission.time_clash_limit_permission',['blnc_view'=>$blnc_view,'data'=>$data]);
    }
    public function timeClasByOfferNo(Request $request)
    {
        $student_id = $request->input('search_student');
        //    $std_id=$request->session()->get('student_id');
        $aalow_reason = $request->input('alllow_reason');
        $offer_type = $request->input('type1');
        $data = "";
        //    $student_id="";
        $search_message = true;
        $existing_limit = "";
        if (isset($request->submitbtn)) {
            // dd($request);
            $search_message = false;
            $student_id = $student_id;
            // $data=StudentEnrollment::where('student_id',$student_id)->first();
            $emp_id = Auth::user()->emp_id;
            $data = DB::table('students_enrollment_report')

                ->where('student_id', $student_id)
                ->first();
            $data = fetchLowercaseResults($data);

        }
        if ($data != "") {
            $show_all_view = true;
        } else {
            $show_all_view = false;
        }

      $blnc_view = DB::select("
    SELECT CONCAT('Fall-', YEAR(CURDATE()) - 1) AS type1, CONCAT('Fall-', YEAR(CURDATE()) - 1) AS type2
    UNION ALL
    SELECT CONCAT('Spring-', YEAR(CURDATE())), CONCAT('Spring-', YEAR(CURDATE()))
    UNION ALL
    SELECT CONCAT('Summer-', YEAR(CURDATE())), CONCAT('Summer-', YEAR(CURDATE()))
    UNION ALL
    SELECT CONCAT('Fall-', YEAR(CURDATE())), CONCAT('Fall-', YEAR(CURDATE()))
");
            $blnc_view = fetchLowercaseResults($blnc_view);

       $existing_limit = DB::select("
    SELECT 
        a.student_id,
        CONCAT(UCASE(LEFT(a.student_name,1)), SUBSTRING(a.student_name,2)) AS student_name,

        (SELECT project FROM projects WHERE project_id = a.project_id) AS Project,

        (SELECT IFNULL(faculty_short_name, Faculty) 
         FROM faculties WHERE faculty_id = a.faculty_id) AS Faculty,

        (SELECT Department_Name 
         FROM departments WHERE department_id = a.department_id) AS Department,

        (SELECT IFNULL(program_short_name, Program_name) 
         FROM programs WHERE program_id = a.program_id) AS Program,

        a.status,
        a.class_code,

        b.offer_type,
        b.allow_reason,
        b.allow_date,
        b.entry_user,

        (SELECT emp_name FROM employees WHERE emp_id = b.entry_user) AS Allow_By,

        (SELECT SUM(credit_hrs) 
         FROM student_course_reg_report 
         WHERE student_id = a.student_id 
         AND offer_type = b.offer_type) AS Reg_CrHrs,

        CASE 
            WHEN (SELECT IFNULL(SUM(credit_hrs),0) 
                  FROM student_course_reg_report 
                  WHERE student_id = a.student_id 
                  AND offer_type = b.offer_type) > 0 
                THEN NULL
            ELSE 'X'
        END AS Remove

    FROM students_enrollment_report a
    JOIN clash_limit_permission b ON a.student_id = b.student_id

    WHERE a.student_id = '$student_id'

    ORDER BY b.allow_date
");
            $existing_limit = fetchLowercaseResults($existing_limit);

        //    dd($existing_limit);
        return view(
            'student_center.grant_permission.time_clash_limit_permission',
            compact('data', 'student_id', 'show_all_view', 'search_message', 'blnc_view', 'existing_limit', 'existing_limit', 'blnc_view')
        );
    }


    public function voucherview()
    {
        return view('student_center.grant_permission.voucherview');
    }


    public function voucherSearch(Request $request)
    {
        $student_id = $request->input('student_id');
        $offer_no = $request->input('offer_no');
        $emp_id = $request->input('emp_id');
        $project_id = $request->input('project_id');



            $tabulation = DB::select("select
    student_id,
offer_no,
activity_rowid,
sessional_exam_id,
(select exam_title from sessional_exam_types where sessional_exam_id=a.sessional_exam_id) as Exam,
sub_activity,
obtained_marks,
total_marks,
course_id,
exam_date,
offer_no_sno
from SESSIONAL_EXAMS A
where offer_no='$offer_no'
and student_id='$student_id'
and '$offer_no' is not null and '$student_id' is not null
and offer_no=(select offer_no from course_offering_detail where offer_no=a.offer_no and result_status='Posted')
order by sessional_exam_id
");

            // dd($tabulation);

            $html = '<form method="post" action="'.url('/studentcenter/voucher/view/update').'" enctype="multipart/form-data">
<table border="1" cellspacing="10" cellpadding="10" width="100%">';
            $html .= csrf_field();
            $html .= '<thead>
        <tr>
            <th style="background-color: #ccc;">S.No</th>
            <th style="background-color: #ccc;">Exam</th>
            <th style="background-color: #ccc;">Activity</th>
            <th style="background-color: #ccc;">Total Marks</th>
            <th style="background-color: #ccc;">Obtained Marks</th>
        </tr>
    </thead>';

            $html .= '<tbody>';

            $sno = 1; // Serial number initialization
            $tMarks = 0;
            $oMarks = 0;

            foreach ($tabulation as $key => $item) {
                $html .= '<tr>
                        <th>' . $sno . '
                        <input type="hidden" name="marks[' . $key . '][course_id]" value="' . $item->course_id . '">
                        <input type="hidden" name="marks[' . $key . '][exam_date]" value="' . date('y-M-d', strtotime($item->exam_date)) . '">
                        <input type="hidden" name="marks[' . $key . '][activity_rowid]" value="' . $item->activity_rowid . '">
                        <input type="hidden" name="marks[' . $key . '][offer_no_sno]" value="' . $item->offer_no_sno . '">
                        <input type="hidden" name="marks[' . $key . '][old_obtain_marks]" value="' . $item->obtained_marks . '">
                        </th>
                        <th>' . $item->exam . ' <input type="hidden" name="marks[' . $key . '][sessional_exam_id]" value="' . $item->sessional_exam_id . '"></th>
                        <th>' . $item->sub_activity . '</th>
                        <th>' . $item->total_marks . ' <input type="hidden" name="marks[' . $key . '][total_marks]" value="' . $item->total_marks . '"></th>
                        <th><input type="number" step="any" name="marks[' . $key . '][obtain_marks]" class="obtain-mark" onblur="validateMarks(this, ' . $item->obtained_marks . ')" value="' . $item->obtained_marks . '"> </th>
                    </tr>';

                $tMarks += $item->total_marks;
                $oMarks += $item->obtained_marks;
                $sno++;
            }

            $html .= '<tr>
                        <th></th>
                        <th></th>
                        <th></th>
                        <th><strong>' . $tMarks . '</strong></th>
                        <th><strong>' . $oMarks . '</strong></th>
                    </tr>';


            $html .= '</tbody></table>
                        <input type="hidden" name="offer_no" value="' . $tabulation[0]->offer_no . '">
                        <input type="hidden" name="student_id" value="' . $tabulation[0]->student_id . '">
                        <button type="submit" class="btn btn-success mt-2">Update</button></form>';


        return $html;
    }
//<input type="hidden" name="total_obtn_marks" value="' . $oMarks . '">

public function voucherUpdate(Request $request)
{
    $emp_id = $request->input('userinfo')->emp_id;
    $offer_no = $request->input('offer_no');
    $student_id = $request->input('student_id');

    $totalMarks = 0;
    foreach ($request->marks as $row) {
        $obtained_marks = $row['obtain_marks'];
        $student_id_2 = $student_id;
        $offer_no_2 = $offer_no;
        $course_id_2 = $row['course_id'];
        $activity_rowid = $row['activity_rowid'];

        $totalMarks += $obtained_marks;

        DB::statement("UPDATE sessional_exams
                       SET obtained_marks = '$obtained_marks'
                       WHERE student_id = '$student_id_2'
                       AND offer_no = '$offer_no_2'
                       AND course_id = '$course_id_2'
                       AND activity_rowid = '$activity_rowid'");
    }

    // Handle table not existing
    try {
        DB::table('sessional_exams_log')
            ->where('student_id', $student_id_2)
            ->where('offer_no', $offer_no_2)
            ->delete();
    } catch (QueryException $e) {
        if (str_contains($e->getMessage(), 'ORA-00942') || str_contains($e->getMessage(), 'base table or view not found')) {
            // Table does not exist, silently ignore or log
            Log::warning('Table sessional_exams_log does not exist.');
        } else {
            // Rethrow if it's a different error
            throw $e;
        }
    }

    return redirect('/studentcenter/voucher/view')->with(['status' => 'success']);
}


    public function timeClasLimitInsert(Request $request)
    {
        $emp_id = $request->session()->get('userinfo');
        $student_id = $request->session()->get('student_id');
        $data = "";
        //    $student_id="";
        $search_message = true;
        $existing_limit = "";
        if (isset($request->submitbtn)) {
            // dd($request);
            $search_message = false;
            $student_id = $student_id;
            // $data=StudentEnrollment::where('student_id',$student_id)->first();
            $emp_id = Auth::user()->emp_id;
            $data = DB::table('students_enrollment_report')

                ->where('student_id', $student_id)
                ->first();

            $data = fetchLowercaseResults($data);

        }
        if ($data != "") {
            $show_all_view = true;
        } else {
            $show_all_view = false;
        }

       $blnc_view = DB::select("
    SELECT CONCAT('Fall-', YEAR(CURDATE()) - 1) AS type1, CONCAT('Fall-', YEAR(CURDATE()) - 1) AS type2
    UNION ALL
    SELECT CONCAT('Spring-', YEAR(CURDATE())), CONCAT('Spring-', YEAR(CURDATE()))
    UNION ALL
    SELECT CONCAT('Summer-', YEAR(CURDATE())), CONCAT('Summer-', YEAR(CURDATE()))
    UNION ALL
    SELECT CONCAT('Fall-', YEAR(CURDATE())), CONCAT('Fall-', YEAR(CURDATE()))
");

            $blnc_view = fetchLowercaseResults($blnc_view);


        //    $std_id="";
        if ($student_id !== null && $request->alllow_reason !== null && $request->type1 !== null) {
            //       $limit= BalanceLimitPermission::create([
            //                'Student_Id' => $request->std_id,
            //                'Offer_type' => $request->type1,
            //                'Allow_Reason' => $request->alllow_reason ,
            //                'Allow_Date' => date('d-M-y'),
            //                'Entry_User' => $emp_id
            //            ]);
            //        dd($emp_id->emp_id);
            $today_date =  date('d-M-y');
            $mytime = Carbon::now();
            $limit = DB::insert(" insert into clash_Limit_Permission (Student_Id,Offer_type,Allow_Reason,Allow_Date,Entry_User)
         values('" . $student_id . "','" . $request->type1 . "','" . $request->alllow_reason . "'
         ,'" . $mytime . "','" . $emp_id . "')");
        }
        //    dd($limit);
      $existing_limit = DB::select("
    SELECT 
        a.student_id,
        CONCAT(UCASE(LEFT(a.student_name,1)), SUBSTRING(a.student_name,2)) AS student_name,

        (SELECT project FROM projects WHERE project_id = a.project_id) AS Project,

        (SELECT IFNULL(faculty_short_name, Faculty) 
         FROM faculties WHERE faculty_id = a.faculty_id) AS Faculty,

        (SELECT Department_Name 
         FROM departments WHERE department_id = a.department_id) AS Department,

        (SELECT IFNULL(program_short_name, Program_name) 
         FROM programs WHERE program_id = a.program_id) AS Program,

        a.status,
        a.class_code,

        b.offer_type,
        b.allow_reason,
        b.allow_date,
        b.entry_user,

        (SELECT emp_name FROM employees WHERE emp_id = b.entry_user) AS Allow_By,

        (SELECT SUM(credit_hrs) 
         FROM student_course_reg_report 
         WHERE student_id = a.student_id 
         AND offer_type = b.offer_type) AS Reg_CrHrs,

        CASE 
            WHEN (SELECT IFNULL(SUM(credit_hrs),0) 
                  FROM student_course_reg_report 
                  WHERE student_id = a.student_id 
                  AND offer_type = b.offer_type) > 0 
                THEN NULL
            ELSE 'X'
        END AS Remove

    FROM students_enrollment_report a
    JOIN clash_limit_permission b ON a.student_id = b.student_id

    WHERE a.student_id = '$student_id'

    ORDER BY b.allow_date
");

            $existing_limit = fetchLowercaseResults($existing_limit);


        return redirect()->back()->with('success', 'Successfully Inserted');
    }
    //*********************Free Student Semester***********************////////////////////////////
    public function freezeStudentSemesterView()
    {
        $blnc_view = [];
        //    $data=[];
        $data = "";
        $std_id = "";
        $student_id = "";
        //    $blnc_view="";
        $existing_limit = [];
        $search_message = true;
        if (isset($request->submitbtn)) {
            // dd($request);
            $search_message = false;
            $student_id = $request->search_student;
            // $data=StudentEnrollment::where('student_id',$student_id)->first();
            $emp_id = Auth::user()->emp_id;
            $data = DB::table('students_enrollment_report')

                ->where('student_id', $student_id)
                ->first();
$data = fetchLowercaseResults($data);

        }
        if ($data != "") {
            $show_all_view = true;
        } else {
            $show_all_view = false;
        }
        return view('student_center.grant_permission.freeze_student_semester', compact('data', 'student_id', 'show_all_view', 'search_message', 'blnc_view', 'existing_limit', 'std_id'));
    }
    public function freezeSemesterByOfferNo(Request $request)
    {
        $this->SearchStudentRequestSession($request);
        $submitbtn = session('submitbtn'); // 'submitbtn' ki value retrieve karna
        $searchStudent = session('search_student');

        $student_id = isset($request->search_student) ? $request->search_student : $searchStudent;
        //    $std_id=$request->session()->get('student_id');
        $aalow_reason = $request->input('alllow_reason');
        $offer_type = $request->input('type1');
        $data = "";
        //    $student_id="";
        //        dd($student_id);
        $search_message = true;
        $existing_limit = "";
        $SubmitBtn = isset($request->submitbtn) ? $request->submitbtn : $submitbtn;
        if (isset( $SubmitBtn)) {
            // dd($request);
            $search_message = false;
            $student_id = isset($request->search_student) ? $request->search_student : $searchStudent;
            // $data=StudentEnrollment::where('student_id',$student_id)->first();
            $emp_id = Auth::user()->emp_id;
            $data = DB::table('students_enrollment_report')

                ->where('student_id', $student_id)
                ->first();
$data = fetchLowercaseResults($data);

        }
        if ($data != "") {
            $show_all_view = true;
        } else {
            $show_all_view = false;
        }

     $blnc_view = DB::select("
    SELECT CONCAT('Fall-', YEAR(CURDATE()) - 1) AS type1, CONCAT('Fall-', YEAR(CURDATE()) - 1) AS type2
    UNION ALL
    SELECT CONCAT('Spring-', YEAR(CURDATE())), CONCAT('Spring-', YEAR(CURDATE()))
    UNION ALL
    SELECT CONCAT('Summer-', YEAR(CURDATE())), CONCAT('Summer-', YEAR(CURDATE()))
    UNION ALL
    SELECT CONCAT('Fall-', YEAR(CURDATE())), CONCAT('Fall-', YEAR(CURDATE()))
");
$blnc_view = fetchLowercaseResults($blnc_view);


$existing_limit = DB::select("
    SELECT 
        a.student_id,
        CONCAT(UCASE(LEFT(a.student_name, 1)), LCASE(SUBSTRING(a.student_name, 2))) AS student_name,
        
        (SELECT project FROM projects WHERE project_id = a.project_id) AS project,
        (SELECT IFNULL(faculty_short_name, faculty) FROM faculties WHERE faculty_id = a.faculty_id) AS faculty,
        (SELECT department_name FROM departments WHERE department_id = a.department_id) AS department,
        (SELECT IFNULL(program_short_name, program_name) FROM programs WHERE program_id = a.program_id) AS program,

        a.status,
        a.class_code,
        
        b.offer_type,
        b.freeze_reason,
        b.entry_user,
        b.entry_date AS allow_date,

        (SELECT emp_name FROM employees WHERE emp_id = b.entry_user) AS allow_by,

        (SELECT SUM(credit_hrs) FROM student_course_reg_report 
            WHERE student_id = a.student_id AND offer_type = b.offer_type
        ) AS reg_crhrs,

        'X' AS remove

    FROM students_enrollment_report a
    INNER JOIN freeze_semester_students b ON a.student_id = b.student_id
    WHERE a.student_id = '" . $student_id . "'
    ORDER BY student_name DESC
");
$existing_limit = fetchLowercaseResults($existing_limit);

        //    dd($existing_limit);
        return view('student_center.grant_permission.freeze_student_semester', compact('data', 'student_id', 'show_all_view', 'search_message', 'blnc_view', 'existing_limit', 'existing_limit', 'blnc_view'));
    }

    public function checkExistingLimit(Request $request) {
        $student_id = $request->student_id;
        $offer_type = $request->offer_type;

        $existing_limit = DB::table('student_course_registeration as a')
        ->select([
            DB::raw("(SELECT co.offer_type FROM course_offering co WHERE co.offer_id = a.base_offer_id) AS offer_type")
        ])
        ->where('a.student_id', $student_id)
        ->whereRaw("(SELECT co.offer_type FROM course_offering co WHERE co.offer_id = a.base_offer_id) = ?", [$offer_type])
        ->get();

$existing_limit = fetchLowercaseResults($existing_limit);



        return response()->json(['exists' => count($existing_limit) > 0]);
    }

    public function FreezeSemesterInsert(Request $request)
    {
        //        dd($request);
        $emp_id = $request->session()->get('userinfo');
        //        dd($emp_id->emp_id);
        //        $student_id=$request->session()->get('student_id');
        $emp_id = Auth::user()->emp_id;
        //        dd($emp_id);
        $data = "";
        $student_id = $request->student_id;
        $search_message = true;
        $existing_limit = "";
        if (isset($request->submitbtn)) {
            // dd($request);
            $search_message = false;
            $student_id = $student_id;
            // $data=StudentEnrollment::where('student_id',$student_id)->first();
            $emp_id = Auth::user()->emp_id;
            //            dd($emp_id);
            $data = DB::table('students_enrollment_report')

                ->where('student_id', $student_id)
                ->first();
        }
        if ($data != "") {
            $show_all_view = true;
        } else {
            $show_all_view = false;
        }
  $blnc_view = DB::select("
    SELECT CONCAT('Fall-', YEAR(CURDATE()) - 1) AS type1, CONCAT('Fall-', YEAR(CURDATE()) - 1) AS type2
    UNION ALL
    SELECT CONCAT('Spring-', YEAR(CURDATE())), CONCAT('Spring-', YEAR(CURDATE()))
    UNION ALL
    SELECT CONCAT('Summer-', YEAR(CURDATE())), CONCAT('Summer-', YEAR(CURDATE()))
    UNION ALL
    SELECT CONCAT('Fall-', YEAR(CURDATE())), CONCAT('Fall-', YEAR(CURDATE()))
");
$blnc_view = fetchLowercaseResults($blnc_view);



        //    $std_id="";
        if ($student_id !== null && $request->alllow_reason !== null && $request->type1 !== null) {
            //       $limit= BalanceLimitPermission::create([
            //                'Student_Id' => $request->std_id,
            //                'Offer_type' => $request->type1,
            //                'Allow_Reason' => $request->alllow_reason ,
            //                'Allow_Date' => date('d-M-y'),
            //                'Entry_User' => $emp_id
            //            ]);
            //        dd($emp_id->emp_id);
            $today_date =  date('d-M-y');
            $mytime = Carbon::now();
            //            $limit=DB::insert(" insert into freeze_semester_students (student_id,offer_type,freeze_reason,entry_user)
            //         values('".$student_id."','".$request->type1."','".$request->alllow_reason."' ,'".$emp_id->emp_id."' ) ");

            $TESTSTS = DB::table('freeze_semester_students')->insert([
                'student_id' => $student_id,
                'offer_type' => $request->type1,
                'freeze_reason' => $request->alllow_reason,
                'entry_user' => $emp_id,
                'entry_date' => date('Y-m-d H:i:s')
            ]);

$existing_limit = DB::select("
    SELECT 
        a.student_id,
        CONCAT(UCASE(LEFT(a.student_name, 1)), LCASE(SUBSTRING(a.student_name, 2))) AS student_name,
        
        (SELECT project FROM projects WHERE project_id = a.project_id) AS project,
        (SELECT IFNULL(faculty_short_name, faculty) FROM faculties WHERE faculty_id = a.faculty_id) AS faculty,
        (SELECT department_name FROM departments WHERE department_id = a.department_id) AS department,
        (SELECT IFNULL(program_short_name, program_name) FROM programs WHERE program_id = a.program_id) AS program,

        a.status,
        a.class_code,
        
        b.offer_type,
        b.freeze_reason,
        b.entry_user,
        b.entry_date AS allow_date,

        (SELECT emp_name FROM employees WHERE emp_id = b.entry_user) AS allow_by,

        (SELECT SUM(credit_hrs) FROM student_course_reg_report 
            WHERE student_id = a.student_id AND offer_type = b.offer_type
        ) AS reg_crhrs,

        'X' AS remove

    FROM students_enrollment_report a
    INNER JOIN freeze_semester_students b ON a.student_id = b.student_id
    WHERE a.student_id = '" . $student_id . "'
    ORDER BY student_name DESC
");
$existing_limit = fetchLowercaseResults($existing_limit);
            //        dd($existing_limit);
            return redirect()->back()->with('success', 'Successfully Inserted');
        }
    }
    public  function deletePreRequisite(Request $request)
    {
        //        dd($request);
        $student_id = $request->session()->get('student_id');

        if ($student_id !== null  && $request->offer_no !== null) {
            //       $limit= BalanceLimitPermission::create([
            //                'Student_Id' => $request->std_id,
            //                'Offer_type' => $request->type1,
            //                'Allow_Reason' => $request->alllow_reason ,
            //                'Allow_Date' => date('d-M-y'),
            //                'Entry_User' => $emp_id
            //            ]);
            //        dd($emp_id->emp_id);
            //        $today_date =  date('d-M-y');
            $today_date = Carbon::now();
            $limit = DB::delete(" delete from preReq_Limit_Permission
        where student_id='" . $student_id . "' and offer_type='" . $request->offer_no . "'");
            //return redirect('studentcenter/grantpermission/pre_byofferno')->with('success','Deleted Successfully');

            return redirect()->back()->with('success', 'Successfully Deleted');
        }
    }
    public function deleteCashLimit(Request $request)
    {
        //        dd($request);
        $student_id = $request->session()->get('student_id');
        //dd($std_id);
        //    $std_id=$request->std_id;
        //    dd($std_id);
        if ($student_id !== null  && $request->offer_no !== null) {
            //       $limit= BalanceLimitPermission::create([
            //                'Student_Id' => $request->std_id,
            //                'Offer_type' => $request->type1,
            //                'Allow_Reason' => $request->alllow_reason ,
            //                'Allow_Date' => date('d-M-y'),
            //                'Entry_User' => $emp_id
            //            ]);
            //        dd($emp_id->emp_id);
            //        $today_date =  date('d-M-y');
            $today_date = Carbon::now();
            $limit = DB::delete(" delete from clash_Limit_Permission
        where student_id='" . $student_id . "' and offer_type='" . $request->offer_no . "'");
            //        return redirect('studentcenter/grantpermission/timelimit_offerno')->with('success','Deleted Successfully');
            return redirect()->back()->with('success', 'Successfully Deleted');
        }
    }
    public function deletdeleteFreezeSemestere(Request $request)
    {
        //      dd($request->student_id);

        //        $student_id=$request->session()->get('student_id');
        //dd($student_id);
        $student_id = $request->student_id;
        if ($student_id !== null  && $request->offer_no !== null) {
            //       $limit= BalanceLimitPermission::create([
            //                'Student_Id' => $request->std_id,
            //                'Offer_type' => $request->type1,
            //                'Allow_Reason' => $request->alllow_reason ,
            //                'Allow_Date' => date('d-M-y'),
            //                'Entry_User' => $emp_id
            //            ]);
            //        dd($emp_id->emp_id);
            //        $today_date =  date('d-M-y');
            $today_date = Carbon::now();
            $limit = DB::delete(" delete from freeze_semester_Students
        where student_id='" . $student_id . "' and offer_type='" . $request->offer_no . "'");
            //            return redirect('studentcenter/grantpermission/freeze_semester_offerno')->with('success','Deleted Successfully');
            return redirect()->back()->with('success', 'Successfully Deleted');
        }
    }
    //    public function allowIGrade(){
    //        $blnc_view=[];
    //        $assigned_i_grade=[];
    //        $data=[];
    //        $offer_type=[];
    //        $without_igrade_course=[];
    //        return view('student_center.grant_permission.allow_l_grade',['blnc_view'=>$blnc_view,'data'=>$data
    //            ,'offer_type'=>$offer_type,'without_igrade_course'=>$without_igrade_course,'assigned_i_grade'=>$assigned_i_grade]);
    //    }

    public function allowIGrade()
    {
        $blnc_view = [];
        $assigned_i_grade = [];
        $std_id = "";
        $data = "";
        $student_id = "";
        $offer_type = [];
        $without_igrade_course = [];
        $search_message = true;
        if (isset($request->submitbtn)) {
            // dd($request);
            $search_message = false;
            $student_id = $request->search_student;
            // $data=StudentEnrollment::where('student_id',$student_id)->first();
            $emp_id = Auth::user()->emp_id;
            $data = DB::table('students_enrollment_report')

                ->where('student_id', $student_id)
                ->first();

$data = fetchLowercaseResults($data);

        }
        if ($data != "") {
            $show_all_view = true;
        } else {
            $show_all_view = false;
        }
        return view('student_center.grant_permission.allow_l_grade', compact(
            'data',
            'student_id',
            'show_all_view',
            'search_message',
            'blnc_view',
            'assigned_i_grade',
            'without_igrade_course',
            'std_id'
        ));
    }
    public function allowIGradeListing(Request $request)
    {
        $this->SearchStudentRequestSession($request);
        $submitbtn = session('submitbtn'); // 'submitbtn' ki value retrieve karna
        $searchStudent = session('search_student');
        //        dd($request);
        $student_id = isset($request->search_student) ? $request->search_student : $searchStudent;

        $data = "";
        //        $student_id="";
        $offer_type = [];
        $without_igrade_course = [];
        $search_message = true;
        $SubmitBtn = isset($request->submitbtn) ? $request->submitbtn : $submitbtn;
        if (isset( $SubmitBtn)) {
            // dd($request);
            $search_message = false;
            $student_id = isset($request->search_student) ? $request->search_student : $searchStudent;
            // $data=StudentEnrollment::where('student_id',$student_id)->first();
            $emp_id = Auth::user()->emp_id;
            $data = DB::table('students_enrollment_report')

                ->where('student_id', $student_id)
                ->first();

$data = fetchLowercaseResults($data);

        }
        if ($data != "") {
            $show_all_view = true;
        } else {
            $show_all_view = false;
        }
       $without_igrade_course = DB::select("
    SELECT
        a.course_id,
        a.student_id,
        a.offer_id,
        a.base_offer_id,

        (SELECT offer_type FROM course_offering WHERE offer_id = a.base_offer_id) AS offer_type,

        (SELECT course_title FROM courses WHERE course_id = a.course_id) AS course_title,

        (SELECT credit_hrs FROM courses WHERE course_id = a.course_id) AS credit_hrs,

        (SELECT emp_id FROM course_offering_detail WHERE offer_no = a.offer_no LIMIT 1) AS emp_id,

        (SELECT emp_name FROM employees WHERE emp_id = 
            (SELECT emp_id FROM course_offering_detail WHERE offer_no = a.offer_no LIMIT 1)
        ) AS lecturer,

        a.offer_no,

        (SELECT result_status FROM active_offerings WHERE offer_no = a.offer_no) AS posting_status,

        (SELECT per FROM individual_std_attendance_per
            WHERE student_id = a.student_id AND offer_no = a.offer_no
        ) AS attend_percentage

    FROM student_course_registeration a
    WHERE a.student_id = '$student_id'
      AND a.base_offer_id IN (SELECT offer_id FROM active_offerings)
      AND a.offer_no NOT IN (
            SELECT offer_no FROM i_grade_semester_students WHERE student_id = '$student_id'
      )
    ORDER BY a.base_offer_id DESC, course_title
");
$without_igrade_course = fetchLowercaseResults($without_igrade_course);

        //        dd($without_igrade_course);
       $assigned_i_grade = DB::select("
    SELECT
        a.student_id,
        a.offer_no,

        (SELECT course_title FROM courses
            WHERE course_id = (
                SELECT course_id FROM course_offering_detail WHERE offer_no = a.offer_no LIMIT 1
            )
        ) AS course_title,

        a.offer_type,
        a.entry_user,

        (SELECT emp_name FROM employees WHERE emp_id = a.entry_user) AS entry_user_display,

        'X' AS del

    FROM i_grade_semester_students a
    WHERE a.student_id = '$student_id'
    ORDER BY a.apply_date DESC, a.offer_type
");
$assigned_i_grade = fetchLowercaseResults($assigned_i_grade);
        return view('student_center.grant_permission.allow_l_grade', ['data' => $data, 'without_igrade_course' => $without_igrade_course, 'assigned_i_grade' => $assigned_i_grade, 'student_id' => $student_id]);
    }
    public function allowWGrade()
    {
        $assigned_w_grade = [];
        $blnc_view = [];
        $without_wgrade = [];
        $blnc_view = [];
        $std_id = "";
        $data = "";
        $student_id = "";
        $offer_type = [];
        $search_message = true;
        if (isset($request->submitbtn)) {
            // dd($request);
            $search_message = false;
            $student_id = $request->search_student;
            // $data=StudentEnrollment::where('student_id',$student_id)->first();
            $emp_id = Auth::user()->emp_id;
            $data = DB::table('students_enrollment_report')

                ->where('student_id', $student_id)
                ->first();

$data = fetchLowercaseResults($data);

        }
        if ($data != "") {
            $show_all_view = true;
        } else {
            $show_all_view = false;
        }
        return view('student_center.grant_permission.allow_w_grade', compact(
            'data',
            'student_id',
            'show_all_view',
            'search_message',
            'blnc_view',
            'assigned_w_grade',
            'without_wgrade',
            'std_id'
        ));
    }
    public function alloWGradeList(Request $request)
    {
        $this->SearchStudentRequestSession($request);
        $submitbtn = session('submitbtn'); // 'submitbtn' ki value retrieve karna
        $searchStudent = session('search_student');

        $student_id = isset($request->search_student) ? $request->search_student : $searchStudent;
        $data = "";
        //        $student_id="";
        $offer_type = [];
        $without_igrade_course = [];
        $search_message = true;
        $SubmitBtn = isset($request->submitbtn) ? $request->submitbtn : $submitbtn;
        if (isset( $SubmitBtn)) {
            // dd($request);
            $search_message = false;
            $student_id = isset($request->search_student) ? $request->search_student : $searchStudent;
            // $data=StudentEnrollment::where('student_id',$student_id)->first();
            $emp_id = Auth::user()->emp_id;
            $data = DB::table('students_enrollment_report')

                ->where('student_id', $student_id)
                ->first();
$data = fetchLowercaseResults($data);

        }
        if ($data != "") {
            $show_all_view = true;
        } else {
            $show_all_view = false;
        }

      $without_wgrade = DB::select("
    SELECT 
        course_id,
        student_id,
        offer_id,
        base_offer_id,
        (SELECT offer_type FROM course_offering WHERE offer_id = a.base_offer_id) AS offer_type,
        (SELECT course_title FROM courses WHERE course_id = a.course_id) AS course_title,
        (SELECT credit_hrs FROM courses WHERE course_id = a.course_id) AS credit_hrs,
        (SELECT emp_id FROM course_offering_detail WHERE offer_no = a.offer_no) AS emp_id,
        (SELECT emp_name FROM employees 
            WHERE emp_id = (SELECT emp_id FROM course_offering_detail WHERE offer_no = a.offer_no)
        ) AS lecturer,
        offer_no,
        (SELECT result_status FROM active_offerings WHERE offer_no = a.offer_no) AS posting_status,
        (SELECT per FROM individual_std_attendance_per 
            WHERE student_id = a.student_id AND offer_no = a.offer_no
        ) AS attend_percentage
    FROM student_course_registeration a
    WHERE student_id = ?
      AND base_offer_id IN (SELECT offer_id FROM active_offerings)
      AND offer_no NOT IN (
            SELECT offer_no 
            FROM w_grade_semester_students 
            WHERE student_id = ?
      )
    ORDER BY base_offer_id DESC, course_title
", [
    (string) $student_id,
    (string) $student_id
]);

$without_wgrade = fetchLowercaseResults($without_wgrade);

        //        dd($without_wgrade);
       $assigned_w_grade = DB::select("
    SELECT 
        student_id,
        offer_no,
        (SELECT course_title FROM courses 
            WHERE course_id = (
                SELECT course_id FROM course_offering_detail WHERE offer_no = a.offer_no
            )
        ) AS course_title,
        offer_type,
        entry_user,
        (SELECT emp_name FROM employees WHERE emp_id = a.entry_user) AS entry_user_display,
        'X' AS del
    FROM w_grade_semester_students a
    WHERE student_id = ?
    ORDER BY apply_date DESC, offer_type
", [
    $student_id
]);
$assigned_w_grade = fetchLowercaseResults($assigned_w_grade);

        //        dd($assigned_w_grade);
        return view(
            'student_center.grant_permission.allow_w_grade',
            compact('student_id', 'data', 'without_wgrade', 'assigned_w_grade')
        );
    }
    public function alloWGradeAdd(Request $request, $offer_no)
    {
        //        dd($request);
        $employee = $request->session()->get('userinfo');
        $today_date =  date('Y-m-d');
        $data = "";
        $student_id = $request->student_id;
        //        $student_id="";
        $offer_type = [];
        $without_igrade_course = [];
        $search_message = true;
        if (isset($request->submitbtn)) {
            // dd($request);
            $search_message = false;
            $student_id = $student_id;
            // $data=StudentEnrollment::where('student_id',$student_id)->first();
            $emp_id = Auth::user()->emp_id;
            $data = DB::table('students_enrollment_report')

                ->where('student_id', $student_id)
                ->first();
$data = fetchLowercaseResults($data);

        }
        if ($data != "") {
            $show_all_view = true;
        } else {
            $show_all_view = false;
        }
        $TESTSTS  = DB::insert(
            'INSERT INTO w_grade_semester_students (student_id,offer_type,offer_no,apply_date,entry_user)
            VALUES (?, ?, ?, ?, ?)',
            [
                $request->student_id,
                $request->offer_type,
                $request->offer_no,
                $today_date,
                $employee->emp_id,
            ]
        );
      
       $without_wgrade = DB::select("
    SELECT 
        course_id,
        student_id,
        offer_id,
        base_offer_id,
        (SELECT offer_type FROM course_offering WHERE offer_id = a.base_offer_id) AS offer_type,
        (SELECT INITCAP(course_title) FROM courses WHERE course_id = a.course_id) AS course_title,
        (SELECT credit_hrs FROM courses WHERE course_id = a.course_id) AS credit_hrs,
        (SELECT emp_id FROM course_offering_detail WHERE offer_no = a.offer_no) AS emp_id,
        (SELECT INITCAP(emp_name) FROM employees 
            WHERE emp_id = (SELECT emp_id FROM course_offering_detail WHERE offer_no = a.offer_no)
        ) AS lecturer,
        offer_no,
        (SELECT result_status FROM active_offerings WHERE offer_no = a.offer_no) AS posting_status,
        (SELECT per FROM individual_std_attendance_per 
            WHERE student_id = a.student_id AND offer_no = a.offer_no
        ) AS attend_percentage
    FROM student_course_registeration a
    WHERE student_id = ?
      AND base_offer_id IN (SELECT offer_id FROM active_offerings)
      AND offer_no NOT IN (
            SELECT offer_no 
            FROM w_grade_semester_students 
            WHERE student_id = ?
      )
    ORDER BY base_ofvar_name: fer_id DESC, course_title
", [
    $student_id,
    $student_id
]);
$without_wgrade = fetchLowercaseResults($without_wgrade);

        //        dd($without_wgrade);
       $assigned_w_grade = DB::select("
    SELECT 
        student_id,
        offer_no,
        (SELECT course_title FROM courses 
            WHERE course_id = (
                SELECT course_id FROM course_offering_detail WHERE offer_no = a.offer_no
            )
        ) AS course_title,
        offer_type,
        entry_user,
        (SELECT emp_name FROM employees WHERE emp_id = a.entry_user) AS entry_user_display,
        'X' AS del
    FROM w_grade_semester_students a
    WHERE student_id = ?
    ORDER BY apply_date DESC, offer_type
", [
    $student_id
]);
$assigned_w_grade = fetchLowercaseResults($assigned_w_grade);

        //        return view('student_center.grant_permission.allow_w_grade',
        //            compact('student_id','data','without_wgrade','assigned_w_grade'))->with('success','Added Successfully');
        return redirect()->back()->with('success', 'Successfully Added');
    }
    public  function allowWGradeDelete(Request $request)
    {
        //        dd($request);
        DB::table('w_grade_semester_students')->where('student_id', $request->student_id)->where('offer_no', $request->offer_no)->delete();
        return redirect()->back()->with('success', 'Successfully Deleted');
    }
    public  function allowIGradeDelete(Request $request)
    {
        //        dd($request);
        DB::table('i_grade_semester_students')->where('student_id', $request->student_id)->where('offer_no', $request->offer_no)->delete();
        return redirect()->back()->with('success', 'Successfully Deleted');
    }
    public function allowIGradeAdd(Request $request, $offer_no)
    {
        //        dd($request);
        $employee = $request->session()->get('userinfo');
        $today_date =  date('Y-m-d');
        $data = "";
        $student_id = $request->student_id;
        //        $student_id="";
        $offer_type = [];
        $without_igrade_course = [];
        $search_message = true;
        if (isset($request->submitbtn)) {
            // dd($request);
            $search_message = false;
            $student_id = $student_id;
            // $data=StudentEnrollment::where('student_id',$student_id)->first();
            $emp_id = Auth::user()->emp_id;
            $data = DB::table('students_enrollment_report')

                ->where('student_id', $student_id)
                ->first();

$data = fetchLowercaseResults($data);

        }
        if ($data != "") {
            $show_all_view = true;
        } else {
            $show_all_view = false;
        }
        $TESTSTS  = DB::insert(
            'INSERT INTO i_grade_semester_students (student_id,offer_type,offer_no,apply_date,entry_user)
            VALUES (?, ?, ?, ?, ?)',
            [
                $request->student_id,
                $request->offer_type,
                $request->offer_no,
                $today_date,
                $employee->emp_id,
            ]
        );
       $without_igrade_course = DB::select("
    SELECT
        a.course_id,
        a.student_id,
        a.offer_id,
        a.base_offer_id,

        (SELECT offer_type FROM course_offering WHERE offer_id = a.base_offer_id) AS offer_type,

        (SELECT course_title FROM courses WHERE course_id = a.course_id) AS course_title,

        (SELECT credit_hrs FROM courses WHERE course_id = a.course_id) AS credit_hrs,

        (SELECT emp_id FROM course_offering_detail WHERE offer_no = a.offer_no LIMIT 1) AS emp_id,

        (SELECT emp_name FROM employees WHERE emp_id = 
            (SELECT emp_id FROM course_offering_detail WHERE offer_no = a.offer_no LIMIT 1)
        ) AS lecturer,

        a.offer_no,

        (SELECT result_status FROM active_offerings WHERE offer_no = a.offer_no) AS posting_status,

        (SELECT per FROM individual_std_attendance_per
            WHERE student_id = a.student_id AND offer_no = a.offer_no
        ) AS attend_percentage

    FROM student_course_registeration a
    WHERE a.student_id = '$student_id'
      AND a.base_offer_id IN (SELECT offer_id FROM active_offerings)
      AND a.offer_no NOT IN (
            SELECT offer_no FROM i_grade_semester_students WHERE student_id = '$student_id'
      )
    ORDER BY a.base_offer_id DESC, course_title
");
$without_igrade_course = fetchLowercaseResults($without_igrade_course);

        //        dd($without_igrade_course);
       $assigned_i_grade = DB::select("
    SELECT
        a.student_id,
        a.offer_no,

        (SELECT course_title FROM courses
            WHERE course_id = (
                SELECT course_id FROM course_offering_detail WHERE offer_no = a.offer_no LIMIT 1
            )
        ) AS course_title,

        a.offer_type,
        a.entry_user,

        (SELECT emp_name FROM employees WHERE emp_id = a.entry_user) AS entry_user_display,

        'X' AS del

    FROM i_grade_semester_students a
    WHERE a.student_id = '$student_id'
    ORDER BY a.apply_date DESC, a.offer_type
");
$assigned_i_grade = fetchLowercaseResults($assigned_i_grade);

        //        dd($assigned_i_grade);
        //        return view('student_center.grant_permission.allow_l_grade',['data'=>$data,'without_igrade_course'=>$without_igrade_course,'assigned_i_grade'=>$assigned_i_grade,'student_id'=>$student_id]);
        return redirect()->back()->with('success', 'Successfully Added');
    }
}
