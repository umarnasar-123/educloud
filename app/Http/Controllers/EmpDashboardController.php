<?php

namespace App\Http\Controllers;

use App\Models\ActivityPortalLog;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use PDF;
use Carbon\Carbon;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Http;
use App\Http\Controllers\Qbank\KyobResultManagementController;
use PragmaRX\Google2FAQRCode\Google2FA;
use PragmaRX\Google2FA\Google2FA as BaseGoogle2FA;
use App\Models\UqFLg;
use App\Models\UqrList;


class EmpDashboardController extends Controller
{

    public function index(Request $request)
    {
        $input = $request->only('id');

        $userprofile = $request->session()->get('userinfo');
        //GET EMPLOYEE CODE
        if (isset($input['id'])) {
            $emp_id = base64_decode($input['id']);
        } else {
            $emp_id = $userprofile->emp_id;
        }

        $startdate = date('Y/m/d', strtotime('-0 days'));
        $prevous = date('Y-m', strtotime("-1 months", strtotime($startdate))) . '-21';
        if (date('d') > 20) {
            $prevous = date('Y-m', strtotime("-0 months", strtotime($startdate))) . '-21';
        }
        $current = date('Y/m/d');

        $user_profile = DB::select("

        SELECT emp.emp_id, emp.project_id, emp.emp_name, emp.father_name, emp.appointment_date, emp.gross_salary,

        emp.account_no, emp.payment_mode, emp.grade, emp.house_phone_no, emp.office_phone_no, emp.cell_no, emp.nic, emp.machine_id,

        emp.permanent_address, emp.current_address, emp.dob, emp.gender, emp.religion, emp.marital_status, emp.emp_status,

        emp.admin_user, emp.probation_date, emp.nic_expiry_date, emp.institute, emp.initial_joining_date, emp.profile_status,

        emp.official_email, emp.personal_email, emp.payscale, emp.type, emp.category, emp.hod AS hod_id, emp2.emp_name AS hod,

        dept.department_name, COALESCE(desig.designation, '') AS designation, ap_nat.appointment_nature, p.project

        FROM employees emp

        INNER JOIN departments dept ON dept.department_id = emp.department_id

        LEFT JOIN emp_designation desig ON desig.designation_id = emp.designation_id

        LEFT JOIN employees emp2 ON emp2.emp_id = emp.hod

        INNER JOIN appointment_nature ap_nat ON emp.APPOINTMENT_NATURE_ID = ap_nat.APPOINTMENT_NATURE_ID

        INNER JOIN projects p ON emp.project_id = p.project_id

        WHERE emp.emp_id = '" . $emp_id . "'
    ");

        foreach ($user_profile as $profile) {

            if ($profile->designation === null) {
                $profile->designation = '';
            }

            if ($profile->hod === null) {
                $profile->hod = '';
            }
        }

         if (config('database.default') === 'oracle') {

        /*$daily_att_dashboard = DB::select("select emp_id,attend_date,time_in,time_out,current_time_in,current_time_out,extra_hrs,short_hrs,casual_leave,earned_leave,maternity_leave_wp,hajj_leave,
        study_leave_wp,study_leave_wop,leave_wop,attendance_status
        from employee_attendance_status
        where emp_id='" . $emp_id . "' and attend_date between '$prevous' and '$current' order by attend_date desc");*/
        $daily_att_dashboard = DB::table('employee_attendance_status as eas')
            ->leftJoin('holiday as h', 'eas.attend_date', '=', 'h.holiday_date') // Changed to leftJoin
            ->select(
                'eas.emp_id',
                'eas.attend_date',
                'eas.time_in',
                'eas.time_out',
                'eas.current_time_in',
                'eas.current_time_out',
                'eas.extra_hrs',
                'eas.short_hrs',
                'eas.casual_leave',
                'eas.earned_leave',
                'eas.maternity_leave_wp',
                'eas.hajj_leave',
                'eas.study_leave_wp',
                'eas.study_leave_wop',
                'eas.leave_wop',
                'eas.attendance_status',
                'h.holiday_for'
            )
            ->where('eas.emp_id', $emp_id)
            ->whereBetween('eas.attend_date', [
                DB::raw("TO_DATE('$prevous', 'YYYY-MM-DD')"),
                DB::raw("TO_DATE('$current', 'YYYY-MM-DD')")
            ])->get();

         }else{
  $daily_att_dashboard = DB::table('employee_attendance_status as eas')
            ->leftJoin('holiday as h', 'eas.attend_date', '=', 'h.holiday_date')
            ->select(
                'eas.emp_id',
                'eas.attend_date',
                'eas.time_in',
                'eas.time_out',
                'eas.current_time_in',
                'eas.current_time_out',
                'eas.extra_hrs',
                'eas.short_hrs',
                'eas.casual_leave',
                'eas.earned_leave',
                'eas.maternity_leave_wp',
                'eas.hajj_leave',
                'eas.study_leave_wp',
                'eas.study_leave_wop',
                'eas.leave_wop',
                'eas.attendance_status',
                'h.holiday_for'
            )
            ->where('eas.emp_id', $emp_id)
            ->whereBetween('eas.attend_date', [$prevous, $current]) // CORRECTED LINE
            ->orderBy('eas.attend_date', 'ASC')
            ->get();
         }






        $headline = DB::select("select s_no,description,status from hr_headline where status='Y'");

        $last_notification = DB::select("select * from hr_notification where s_no=(select max(s_no) from hr_notification)");

        if (!empty($last_notification)) {
            $permission = DB::select("select * from hr_notification_permission where id='" . $last_notification[0]->s_no . "' and emp_id='" . $emp_id . "' and is_read=0 ");
            $last_notification = $last_notification[0];
        } else {
            $permission = [];
        }

        if (count($permission) > 0) {
            $per = 1;
        } else {
            $per = 0;
        }

        $vaccine = DB::table('emp_vaccination')->select('*')->where('emp_id', $emp_id)->count();

        $lastYear = (date('Y-m-d', strtotime(Carbon::now('Asia/Karachi')->endOfYear()->subYear(1))));

        $emp_casual_leaves = DB::table('employee_leaves')
            ->select('*')
            ->where(['emp_id' => $emp_id])
            ->where('leave_category', '=', 8)
            ->where('leave_type', '=', 'Normal')
            ->where('status', '=', 'Approved')
            ->where('end_date', '>', $lastYear)
            ->sum('total_days');

        $emp_short_leaves = DB::table('employee_leaves')
            ->select('*')
            ->where(['emp_id' => $emp_id])
            ->where('leave_category', '=', 8)
            ->where('leave_type', '=', 'Short')
            ->where('status', '=', 'Approved')
            ->where('end_date', '>', $lastYear)
            ->sum('total_days');

        $leave_cal_casual = $emp_casual_leaves * 1;
        $leave_cal_short = $emp_short_leaves * 0.5;
        $availed_casual_leaves = $leave_cal_casual + $leave_cal_short;

        $emp_earned_leaves = DB::table('employee_leaves')
            ->select('*')
            ->where(['emp_id' => $emp_id])
            ->where('leave_category', '=', 6)
            ->where('status', '=', 'Approved')
            ->where('end_date', '>', $lastYear)
            ->sum('total_days');

        $emp_duty_leaves = DB::table('employee_leaves')
            ->select('*')
            ->where(['emp_id' => $emp_id])
            ->where('leave_category', '=', 14)
            ->where('status', '=', 'Approved')
            ->where('end_date', '>', $lastYear)
            ->sum('total_days');

        //Compensatory Leaves
        $emp_compensatory_leaves = DB::table('employee_leaves')
            ->select('*')
            ->where(['emp_id' => $emp_id])
            ->where('leave_category', '=', 17)
            ->where('status', '=', 'Approved')
            ->where('end_date', '>', $lastYear)
            ->sum('total_days');

        $emp_leaves_balance = DB::table('employee_leaves_entitled')
            ->select('*')
            ->where(['emp_id' => $emp_id])
            ->first();

        if ($emp_leaves_balance == null) {
            $emp_leave_default = 0;
            $emp_earned_leave_default = 0;
            $emp_duty_leave_default = 0;
            $emp_compensatory_leave_default = 0;
        } else {
            $emp_leave_default = $emp_leaves_balance->casual_leave;
            $emp_earned_leave_default = $emp_leaves_balance->earned_leave;
            $emp_duty_leave_default = $emp_leaves_balance->duty_leave;
            $emp_compensatory_leave_default = $emp_leaves_balance->compensatory_leave;
        }

        /*if($emp_leaves_balance == null){
            $emp_earned_leave_default = 0;
        } else {
            $emp_earned_leave_default = $emp_leaves_balance->earned_leave;
        }*/

        $total_casual_leaves = $emp_leave_default + $availed_casual_leaves;
        //$total_casual_leaves = $emp_leave_default;
        $total_earned_leaves = $emp_earned_leave_default + $emp_earned_leaves;
        $total_duty_leaves = $emp_duty_leave_default + $emp_duty_leaves;
        $total_compensatory_leaves = $emp_compensatory_leave_default + $emp_compensatory_leaves;

        $emp_pending_earned_leaves = DB::table('employee_leaves')
            ->select('*')
            ->where(['emp_id' => $emp_id])
            ->where(['LEAVE_CATEGORY' => 6])
            ->where(['status' => 'Pending'])
            ->where('end_date', '>', $lastYear)
            ->sum('total_days');

        $emp_pending_casual_leaves = DB::table('employee_leaves')
            ->select('*')
            ->where(['emp_id' => $emp_id])
            ->where(['LEAVE_CATEGORY' => 8])
            ->where(['status' => 'Pending'])
            ->where('end_date', '>', $lastYear)
            ->sum('total_days');

        $emp_pending_duty_leaves = DB::table('employee_leaves')
            ->select('*')
            ->where(['emp_id' => $emp_id])
            ->where(['LEAVE_CATEGORY' => 14])
            ->where(['status' => 'Pending'])
            ->where('end_date', '>', $lastYear)
            ->sum('total_days');

        $emp_pending_compensatory_leaves = DB::table('employee_leaves')
            ->select('*')
            ->where(['emp_id' => $emp_id])
            ->where(['LEAVE_CATEGORY' => 17])
            ->where(['status' => 'Pending'])
            ->where('end_date', '>', $lastYear)
            ->sum('total_days');

        //Teacher link condition (online exam submission tab)

         if (config('database.default') === 'oracle') {
               $online_paper_tab = DB::select(" select count(*) as v_total from Online_Paper_Submission_Schedule o
                where sysdate between submission_start_from_date and submission_due_date+1
               /* and (project_id in (select project_id from employees where emp_id=:app_user) or project_id is null)
                and (faculty_id in (select faculty_id from employees where emp_id=:app_user) or faculty_id is null);*/
               and '" . $emp_id . "' in (select emp_id from active_offerings where project_id = o.project_id and faculty_id = o.faculty_id and offer_type=o.offer_type )");
         }else{

$sql_query = "
    SELECT count(*) AS v_total
    FROM Online_Paper_Submission_Schedule o
    WHERE
        CURDATE() BETWEEN o.submission_start_from_date
        AND DATE_ADD(o.submission_due_date, INTERVAL 1 DAY)
    /* -- The following lines are commented out in your original query, but shown here for completeness
    AND (
        o.project_id IN (SELECT project_id FROM employees WHERE emp_id = :app_user)
        OR o.project_id IS NULL
    )
    AND (
        o.faculty_id IN (SELECT faculty_id FROM employees WHERE emp_id = :app_user)
        OR o.faculty_id IS NULL
    );
    */
    AND '" . $emp_id . "' IN (
        SELECT emp_id
        FROM all_offerings
        WHERE project_id = o.project_id
          AND faculty_id = o.faculty_id
          AND offer_type = o.offer_type
    )
";

        $online_paper_tab = DB::select($sql_query);
         }

        // $online_paper_tab = DB::select(" select count(*) as v_total from Online_Paper_Submission_Schedule o

        //  where sysdate between submission_start_from_date and submission_due_date+1

        // /* and (project_id in (select project_id from employees where emp_id=:app_user) or project_id is null)

        //  and (faculty_id in (select faculty_id from employees where emp_id=:app_user) or faculty_id is null);*/

        // and '" . $emp_id . "' in (select emp_id from all_offerings where project_id = o.project_id and faculty_id = o.faculty_id and offer_type=o.offer_type )");






        // dd($online_paper_tab);

        $localIP = $_SERVER["REMOTE_ADDR"];
        // Get the client's IP address
        $clientIP = $request->ip();

        $date_t = date("Y-m-d H:i:s");

        // Perform a reverse DNS lookup to get the hostname
        $clientIP = gethostbyaddr($clientIP);

        $department_name = str_replace(array("'", "\"", "&quot;"), "", htmlspecialchars($userprofile->department_name));


        $current_designation = DB::select("select * from employees_other_designation eod, emp_designation ed
         where eod.designation_id = ed.designation_id AND eod.emp_id = '$userprofile->emp_id' AND eod.current_status = 'Y' ");

        if (empty($current_designation)) {
            $current_designation[0] = '';
        }

        $log = DB::insert("insert into emp_login_log (EMP_ID,DESIG,DEPT,FACULTY,PROJECT,date_time,IP,SYS_NAME)
VALUES ('$userprofile->emp_id','$userprofile->designation','$department_name','$userprofile->faculty_short_name','$userprofile->project','$date_t','$localIP','$clientIP')");
        return view("emp_dashboard.emp_dashboard")->with([
            'user_profile' => $user_profile[0],
            'daily_att_dashboard' => $daily_att_dashboard,
            'headline' => $headline,
            'last_notification' => $last_notification,
            'permission' => $per,
            'vaccine' => $vaccine,
            'emp_casual_leaves' => $emp_casual_leaves,
            'emp_earned_leaves' => $emp_earned_leaves,
            'emp_leaves_balance' => $emp_leaves_balance,
            'emp_pending_earned_leaves' => $emp_pending_earned_leaves,
            'emp_pending_casual_leaves' => $emp_pending_casual_leaves,
            'total_casual_leaves' => $total_casual_leaves,
            'total_earned_leaves' => $total_earned_leaves,
            'emp_duty_leaves' => $emp_duty_leaves,
            'emp_pending_duty_leaves' => $emp_pending_duty_leaves,
            'total_duty_leaves' => $total_duty_leaves,
            'online_paper_tab' => $online_paper_tab,
            'emp_compensatory_leaves' => $emp_compensatory_leaves,
            'total_compensatory_leaves' => $total_compensatory_leaves,
            'emp_pending_compensatory_leaves' => $emp_pending_compensatory_leaves,
            'current_designation' => $current_designation[0]
        ]);
    }

    public function createEmp(Request $request)
    {

        $name_title = DB::table('name_title')->select('*')->get();

        $blood_group = DB::table('blood_groups')->select('*')->get();

        $province = DB::table('province')->select('*')->get();

        $city = DB::table('city')->select('*')->orderBy('city', 'ASC')->get();

        $nationality = DB::table('nationality')->select('*')->get();

        $projects = DB::table('projects')->select('*')->orderBy('project', 'ASC')->get();

        $faculties = DB::table('faculties')->select('*')->orderBy('faculty', 'ASC')->get();

        $faculty_institute = DB::table('faculty_institutes')->select('*')->orderBy('institute_name', 'ASC')->get();

        //$departments = DB::table('departments')->select('*')->orderBy('department_name', 'ASC')->get();
        $departments = DB::table('acc_department')->select('*')->orderBy('department_name', 'ASC')->get();

        $qualification = DB::table('emp_qualification')->select('*')->orderBy('qualification', 'ASC')->get();

        $subject = DB::table('emp_qualification_subject')->select('*')->orderBy('sub_name', 'ASC')->get();

        $bank = DB::table('bank')->select('*')->get();

        $category = array(
            'Teaching' => 'Teaching',
            'Non Teaching' => 'Non Teaching',
            'Teaching Other' => 'Teaching Other',
            'Non Teaching Other' => 'Non Teaching Other'
        );

        $payment_mode = array(
            'Cheque' => 'Cheque',
            'Online' => 'Online',
            'Cash' => 'Cash'
        );

        $appointment_nature = DB::table('appointment_nature')->select('*')->orderBy('appointment_nature', 'ASC')->get();

        $designation = DB::table('emp_designation')->select('*')->orderBy('designation', 'ASC')->get();

        $employees = DB::table('employees')->select('*')->orderBy('emp_name', 'ASC')->get();


        return view("emp_dashboard.emp_registration")->with([
            'nTitle' => $name_title,
            'bGroup' => $blood_group,
            'province' => $province,
            'city' => $city,
            'nationality' => $nationality,
            'projects' => $projects,
            'faculties' => $faculties,
            'faculty_institute' => $faculty_institute,
            'departments' => $departments,
            'qualification' => $qualification,
            'subject' => $subject,
            'bank' => $bank,
            'category' => $category,
            'appointment_nature' => $appointment_nature,
            'payment_mode' => $payment_mode,
            'designation' => $designation,
            'employees' => $employees
        ]);
    }
    public function getProjectAndFaculty(Request $request)
    {
        $project_id = DB::table('acc_institute')->where('institute_code', $request->ins_code)->pluck('project_code')->first();
        $faculty_id = DB::table('acc_institute')->where('institute_code', $request->ins_code)->pluck('faculty_code')->first();
        $departments = DB::table('acc_department')->where('faculty_code', $faculty_id)->get();

        $faculties = DB::table('acc_faculties')->get();
        $projects = DB::table('acc_institute')->get();

        return response()->json([

            'projects' => $projects,
            'project_id' => $project_id,
            'faculty_id' => $faculty_id,
            'departments' => $departments,
            'faculties' => $faculties,

        ]);
    }
    public function edtEmp(Request $request)
    {

        $name_title = DB::table('name_title')->select('*')->get();

        $blood_group = DB::table('blood_groups')->select('*')->get();

        $province = DB::table('province')->select('*')->get();

        $city = DB::table('city')->select('*')->orderBy('city', 'ASC')->get();

        $nationality = DB::table('nationality')->select('*')->get();

        $projects = DB::table('projects')->select('*')->orderBy('project', 'ASC')->get();

        $faculties = DB::table('faculties')->select('*')->orderBy('faculty', 'ASC')->get();

        $faculty_institute = DB::table('faculty_institutes')->select('*')->orderBy('institute_name', 'ASC')->get();

        $departments = DB::table('departments')->orderBy('department_name', 'ASC')->get();

        $qualification = DB::table('emp_qualification')->select('*')->orderBy('qualification', 'ASC')->get();

        $subject = DB::table('emp_qualification_subject')->select('*')->orderBy('sub_name', 'ASC')->get();

        $bank = DB::table('bank')->select('*')->get();

        $category = array(
            'Teaching' => 'Teaching',
            'Non Teaching' => 'Non Teaching',
            'Teaching Other' => 'Teaching Other',
            'Non Teaching Other' => 'Non Teaching Other'
        );

        $payment_mode = array(
            'Cheque' => 'Cheque',
            'Online' => 'Online',
            'Cash' => 'Cash'
        );

        $appointment_nature = DB::table('appointment_nature')->select('*')->orderBy('appointment_nature', 'ASC')->get();

        $designation = DB::table('emp_designation')->select('*')->orderBy('designation', 'ASC')->get();

        $employees = DB::table('employees')->select('*')->orderBy('emp_name', 'ASC')->get();


        $employee = "";
        if (isset($request->search)) {
            $employee = Employee::where('emp_id', $request->search)->first();
        }
        // dd($departments);
        //$empp = DB::table('employees')->where('emp_status', 'Active')->get();
        $empp = DB::table('employees as e')
            ->leftJoin('emp_designation as a', 'a.designation_id', '=', 'e.designation_id') // Join with projects table
            ->leftJoin('departments as d', 'd.department_id', '=', 'e.department_id') // Join with projects table

            ->join('appointment_nature as an', 'e.appointment_nature_id', '=', 'an.appointment_nature_id') // Changed to leftJoin
            ->select('e.emp_id', 'e.emp_name', 'a.designation', 'd.department_name', 'an.shortcode')
            ->orderBy('e.emp_name', 'ASC')
            ->get();


        return view("emp_dashboard.emp_edit_profile", compact('employee', 'empp'))->with([
            'nTitle' => $name_title,
            'bGroup' => $blood_group,
            'province' => $province,
            'city' => $city,
            'nationality' => $nationality,
            'projects' => $projects,
            'faculties' => $faculties,
            'faculty_institute' => $faculty_institute,
            'departments' => $departments,
            'qualification' => $qualification,
            'subject' => $subject,
            'bank' => $bank,
            'category' => $category,
            'appointment_nature' => $appointment_nature,
            'payment_mode' => $payment_mode,
            'designation' => $designation,
            'employees' => $employees
        ]);
    }
    //////////////////     FOR Moodle     \\\\\\\\\\\\\\\\\\\\\\\\
    private $kyobMoodleBaseUrl;
    private $lmsMoodleBaseUrl;
    private $kyobtoken;
    private $lmstoken;

    public function __construct()
    {
        $this->kyobMoodleBaseUrl = 'https://kyob.hamdard.edu.pk/webservice/rest/server.php';
        $this->lmsMoodleBaseUrl = 'https://lms.hamdard.edu.pk/webservice/rest/server.php';
        $this->kyobtoken = '6190fdf7edc19e38726ea42b43e17745';
        $this->lmstoken = '408f411e448a1fa7305f52e31a9ad6ac';
    }


    /////////////////////////////////////////////////////////////////////////////////


    public function saveEmp(Request $request)
    {

        $req = $request->all();
        // dd($req);
        // dd($request->type);
        if (in_array($request->appointment_nature_id, ['7', '9', '6'])) {
            $emp_id = DB::table('employees')->where('appointment_nature_id', $request->appointment_nature_id)->where('EMP_ID', 'not like', '100%')->latest('EMP_ID')->first();
            // dd($emp_id);
        } else {
            $emp_id = DB::table('employees')->latest('EMP_ID')->first();
        }

        // Check if $emp_id is not null before accessing its properties
        if ($emp_id) {
            $id = $emp_id->emp_id + 1;
        } else {
            $id = 1;
        }


        //////////////////     For Moodle     \\\\\\\\\\\\\\\\\\\\\\\\

        // if ($request->type === "Visiting" || $request->category === "Teaching Other" || $request->category === "Teaching") {

        //     $functionName = 'core_user_create_users';

        //     $user = [
        //         'username' => strval($id),
        //         'password' => $request->password,
        //         'firstname' => strval($id),
        //         'lastname' => $request->emp_name,
        //         'email' => $id . '@hamdard.edu.pk',
        //         'auth' => 'manual',
        //         'idnumber' => strval($id),
        //         'lang' => 'en',
        //         'timezone' => 'Asia/Karachi',
        //         'city' => 'Karachi',
        //         'country' => 'PK',
        //         'mailformat' => 1,
        //     ];

        //     $kyobParams = [
        //         'wstoken' => $this->kyobtoken,
        //         'wsfunction' => $functionName,
        //         'moodlewsrestformat' => 'json',
        //         'users' => [$user],
        //     ];

        //     $kyobResponse = $this->createEmpInMoodle($this->kyobMoodleBaseUrl, $kyobParams);

        //     if (isset($kyobResponse['error'])) {
        //         return response()->json([
        //             'error' => 'Error creating user in KYOB Moodle.',
        //             'message' => $kyobResponse['error'],
        //         ], 500);
        //     }


        //     $lmsParams = [
        //         'wstoken' => $this->lmstoken,
        //         'wsfunction' => $functionName,
        //         'moodlewsrestformat' => 'json',
        //         'users' => [$user],
        //     ];

        //     $lmsResponse = $this->createEmpInMoodle($this->lmsMoodleBaseUrl, $lmsParams);

        //     if (isset($lmsResponse['error'])) {
        //         return response()->json([
        //             'error' => 'Error creating user in LMS Moodle.',
        //             'message' => $lmsResponse['error'],
        //         ], 500);
        //     }

        //     \Log::info('Moodle user created successfully in both systems.', [
        //         'kyob_user_id' => $kyobResponse[0]['id'],
        //         'lms_user_id' => $lmsResponse[0]['id'],
        //     ]);

        //     $request->merge(['kyob_id' => $kyobResponse[0]['id']]);
        //     $request->merge(['lms_id' => $lmsResponse[0]['id']]);

        //     // return response()->json([
        //     //     'success' => true,
        //     //     'message' => 'User created successfully in both Moodle instances.',
        //     //     'kyob_user_id' => $kyobResponse[0]['id'],
        //     //     'lms_user_id' => $lmsResponse[0]['id'],
        //     // ]);
        // }

        /////////////////////////////////////////////////////////////////////////////////


        // dd($request->all());


        DB::table('emp_payroll_information')
            ->insert([
                'emp_id' => $id,
                'basic_salary' => null,
                'non_practising' => null,
                'special_pay' => null,
                'medical' => null,
                'orderly' => null,
                'phd' => null,
                'house_rent' => null,
                'entertainment' => null,
                'dearness' => null,
                'utility' => null,
                'senior_post' => null,
                'opportunity' => null,
                'conveyance' => null,
                'comm_allow' => null,
                'additional' => null,
                'house_rentreimburs' => null,
                'transport_reimburs' => null,
                'special_allow' => null,
                'otfixed_allow' => null,
                'mphil' => null,
                'pf_status' => null,
                'pf' => null,
                'medical_insurance' => null,
                'gross_pay' => $request->gross_salary,
                'actual_gross' => null,
            ]);

        $get_appointment_nature = DB::table('appointment_nature')->where('appointment_nature_id', $request->appointment_nature_id)->first();

        DB::table('gl_emp_info_payroll')->insert([
            'emp_id' => $id,
            'cnic' => $request->emp_cnic,
            // 'ntn_no' => $request->input('ntn_no'),
            'phone' => $request->emp_cell_no,
            'email' => $request->official_email,
            'app_nature' => $get_appointment_nature->appointment_nature,
            'address' => $request->p_address,
            // 'bank_name' => $request->input('bank_name'),
            // 'account_no' => $request->input('account_no'),
            // 'account_type' => $request->input('account_type'),
        ]);
        //dd($request);



        $date = $request->dob;
        $newDate = date('Y-m-d', strtotime($date . ' + 60 years'));

        if ($request->emp_picture != null) {
            $request->validate([
                'image' => 'image|mimes:jpg|max:2048',
            ]);

            $imageName = $request->emp_id . '.' . $request->emp_picture->extension();

            $request->emp_picture->move(public_path('hr_emp_official_image'), $imageName);
            $request->emp_picture->move(public_path('profile_images'), $imageName);
        }

        if (isset($request->interest_bearing)) {
            $post['INTEREST'] = 'Y';
        } elseif (isset($request->non_interest_bearing)) {
            $post['INTEREST'] = '';
        }




        $post['EMP_ID'] = $id;
        $post['NAME_TITLE_ID'] = $request->name_title;
        $post['EMP_NAME'] = $request->emp_name;
        $post['FATHER_NAME'] = $request->fatherName;
        $post['DOB'] = $request->dob;
        $post['NIC'] = $request->emp_cnic;
        $post['NIC_EXPIRY_DATE'] = $request->cnic_exp_date;
        $post['RELIGION'] = $request->religion;
        $post['CELL_NO'] = $request->emp_cell_no;
        $post['HOUSE_PHONE_NO'] = $request->house_phone;
        $post['OFFICIAL_EMAIL'] = $request->official_email;
        $post['PERSONAL_EMAIL'] = $request->personal_email;
        $post['GENDER'] = $request->gender;
        $post['MARITAL_STATUS'] = $request->m_status;
        $post['BLOOD_GROUP_ID'] = $request->blood_group;
        $post['MACHINE_ID'] = $id;
        $post['APPOINTMENT_DATE'] = $request->appointment_date;
        $post['CONFIRMATION_DATE'] = $request->confirmation_date;
        $post['RETIREMENT_DATE'] = $newDate;
        $post['EMP_STATUS'] = $request->emp_status;
        $post['UMS_INSTITUTE'] = $request->institute_id;
        // if ($request->type === "Visiting" || $request->category === "Teaching Other" || $request->category === "Teaching") {
        //     $post['kyob_id'] = $request->kyob_id;
        //     $post['lms_id'] = $request->lms_id;
        // }


        $post['WORKING_STATUS'] = $request->working_status;
        $post['CATEGORY'] = $request->category;
        $post['MEDICAL_POLICY'] = $request->medical_policy;
        $post['HOD'] = $request->hod;
        $post['GROSS_SALARY'] = $request->gross_salary;
        $post['PROJECT_ID'] = $request->campus;
        $post['GRADE'] = $request->grade;
        $post['PAYSCALE'] = $request->payscale;
        $post['PROVINCE_ID'] = $request->province;
        $post['CITY_ID'] = $request->city;
        $post['NATIONALITY_ID'] = $request->nationality;
        $post['PERMANENT_ADDRESS'] = $request->p_address;
        $post['CURRENT_ADDRESS'] = $request->c_address;

        $post['FACULTY_ID'] = $request->faculty;
        //$post['INSTITUTE_ID'] = $request->institute_id; //check
        $post['DEPARTMENT_ID'] = $request->department;
        $post['QUALIFICATION_ID'] = $request->qualification;
        $post['SUB_ID'] = $request->subject;
        $post['INSTITUTE'] = $request->institute;
        $post['GPA_PERCENTAGE'] = $request->gpa;
        $post['PLAIN_PASSWORD'] = $request->password;
        $post['WEB_PASSWORD'] = md5($request->password);
        $post['INITIAL_JOINING_DATE'] = $request->initial_joining_date;
        $post['TYPE'] = $request->type;
        $post['APPOINTMENT_NATURE_ID'] = $request->appointment_nature_id;
        $post['FROM_DATE'] = $request->from_date;
        $post['TO_DATE'] = $request->to_date;
        $post['DESIGNATION_ID'] = $request->designation_id;
        $post['VACCINE'] = "P";
        $post['WEB_ACCESS'] = "Y";
        $post['MASTER_PASSWORD'] = '';


        //  dd($post);

        //$post['CONTRACT_START'] = $request->contract_start;
        //$post['CONTRACT_END'] = $request->contract_end;
        //$post['INCREMENT_DUE_DATE'] = $request->increment_due_date;

        //dd($request,$post);

        /*



        */

        /*
        $post['LEAVING_DATE'] = $request->leaving_date;
        $post['LEAVING_REASON'] = $request->leaving_reason;


        $post['ACCOUNT_NO'] = $request->account_no;

        $post['PAYMENT_MODE'] = $request->payment_mode;

        $post['TRANSPORT_FACILITY'] = $request->transport;

        */

        /*
        $post['PF_TYPE'] = $request->pf_type;
        $post['ACCOUNT_TYPE'] = $request->account_type;
        $post['BANK_TITLE'] = $request->bank_title;
        $post['BRANCH_CODE'] = $request->branch_code;

        $post['last_qualification'] = $request->last_qualification;
        */

        /*$to = Carbon::createFromFormat('Y-m-d', $request->end_date);
        $from = Carbon::createFromFormat('Y-m-d', $request->start_date);
        $diff_in_days = $to->diffInDays($from) + 1;*/



        //Employee Leaves Entitiled
        $date = Carbon::now('Asia/Karachi');

        $startOfYear = $date->copy()->startOfYear();
        $endOfYear = $date->copy()->endOfYear();

        $diff_in_days = $endOfYear->diffInMonths($date) + 1;

        if ($post['CATEGORY'] == "Non Teaching") {
            $leavesStatus = $diff_in_days * 2;
        } elseif ($post['CATEGORY'] == "Teaching") {
            $leavesStatus = $diff_in_days;
        }



        try {
            DB::beginTransaction();

            DB::table('employees')->insert($post);


            $dean = DB::table('deans')->select('emp_id')
                ->where('project_id', $post['PROJECT_ID'])
                ->where('faculty_id', $post['FACULTY_ID'])
                ->first();

            if ($dean != null) {
                $oricHierarchy = array(
                    [
                        'emp_id' => $id,
                        'level_id' => $post['HOD'],
                        'level_no' => '1'
                    ],
                    [
                        'emp_id' => $id,
                        'level_id' => $dean->emp_id,
                        'level_no' => '2'
                    ],
                    [
                        'emp_id' => $id,
                        'level_id' => '1004155',
                        'level_no' => '3'
                    ],
                    [
                        'emp_id' => $id,
                        'level_id' => '1004155',
                        'level_no' => '4'
                    ]
                );

                DB::table("oric_approval_hierarchy")->insert($oricHierarchy);
            }

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
        }

        $leaveEntitled['EMP_ID'] = $id;
        $leaveEntitled['LEAVE_FROM_DATE'] = $date;
        $leaveEntitled['LEAVE_TO_DATE'] = $endOfYear;
        $leaveEntitled['CASUAL_LEAVE'] = $diff_in_days;
        //$leaveEntitled['EARNED_LEAVE'] = $diff_in_days;
        $leaveEntitled['EARNED_LEAVE'] = '0';
        $leaveEntitled['VACATION'] = 'No';


        try {
            DB::beginTransaction();

            DB::table('employee_leaves_entitled')->insert($leaveEntitled);

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
        }



        try {
            DB::beginTransaction();

            if ($post['PROJECT_ID'] == 5 || $post['PROJECT_ID'] == 6 || $post['PROJECT_ID'] == 8) {
                $timing = array(
                    ['SNO' => 1, 'DAY_NAME' => "Monday", 'TIME_IN' => "09:00", 'TIME_OUT' => "14:00", 'EMP_ID' => $post['EMP_ID']],
                    ['SNO' => 2, 'DAY_NAME' => "Tuesday", 'TIME_IN' => "09:00", 'TIME_OUT' => "14:00", 'EMP_ID' => $post['EMP_ID']],
                    ['SNO' => 3, 'DAY_NAME' => "Wednesday", 'TIME_IN' => "09:00", 'TIME_OUT' => "14:00", 'EMP_ID' => $post['EMP_ID']],
                    ['SNO' => 4, 'DAY_NAME' => "Thursday", 'TIME_IN' => "09:00", 'TIME_OUT' => "14:00", 'EMP_ID' => $post['EMP_ID']],
                    ['SNO' => 5, 'DAY_NAME' => "Friday", 'TIME_IN' => "09:00", 'TIME_OUT' => "13:00", 'EMP_ID' => $post['EMP_ID']],
                    ['SNO' => 6, 'DAY_NAME' => "Saturday", 'TIME_IN' => "09:00", 'TIME_OUT' => "14:00", 'EMP_ID' => $post['EMP_ID']],
                    ['SNO' => 7, 'DAY_NAME' => "Sunday", 'TIME_IN' => "00:00", 'TIME_OUT' => "00:00", 'EMP_ID' => $post['EMP_ID']]
                );
            } else {
                $timing = array(
                    ['SNO' => 1, 'DAY_NAME' => "Monday", 'TIME_IN' => "08:00", 'TIME_OUT' => "16:00", 'EMP_ID' => $post['EMP_ID']],
                    ['SNO' => 2, 'DAY_NAME' => "Tuesday", 'TIME_IN' => "08:00", 'TIME_OUT' => "16:00", 'EMP_ID' => $post['EMP_ID']],
                    ['SNO' => 3, 'DAY_NAME' => "Wednesday", 'TIME_IN' => "08:00", 'TIME_OUT' => "16:00", 'EMP_ID' => $post['EMP_ID']],
                    ['SNO' => 4, 'DAY_NAME' => "Thursday", 'TIME_IN' => "08:00", 'TIME_OUT' => "16:00", 'EMP_ID' => $post['EMP_ID']],
                    ['SNO' => 5, 'DAY_NAME' => "Friday", 'TIME_IN' => "08:00", 'TIME_OUT' => "16:00", 'EMP_ID' => $post['EMP_ID']],
                    ['SNO' => 6, 'DAY_NAME' => "Saturday", 'TIME_IN' => "00:00", 'TIME_OUT' => "00:00", 'EMP_ID' => $post['EMP_ID']],
                    ['SNO' => 7, 'DAY_NAME' => "Sunday", 'TIME_IN' => "00:00", 'TIME_OUT' => "00:00", 'EMP_ID' => $post['EMP_ID']]
                );
            }

            foreach ($timing as $time) {
                DB::insert("INSERT INTO employees_timings (SNO, DAY_NAME, TIME_IN, TIME_OUT, EMP_ID) VALUES ('" . $time['SNO'] . "', '" . $time['DAY_NAME'] . "', '" . $time['TIME_IN'] . "', '" . $time['TIME_OUT'] . "', '" . $time['EMP_ID'] . "')");
            }

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
        }



        /*add general employee role*/
        // Reset cached roles and permissions
        /*app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();
        $employee = Employee::where('emp_id', $post['EMP_ID'])->where('emp_status', 'Active')->first();
        $role   = Role::where('name', 'General Employee')->with('permissions')->first();
        $employee->syncPermissions($role->permissions);

        DB::statement("update employees set roles_name='$role->name' where emp_id='$employee->emp_id'");*/
        /*end add general employee role*/


        //return redirect('/create/employee')->with('status', 'Employee created successfully');
        return redirect('/edit/employee/' . $id)->with('status', 'Employee created successfully');
    }

    private function createEmpInMoodle($moodleBaseUrl, $params)
    {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $moodleBaseUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($params));
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

        $response = curl_exec($ch);

        if (curl_errno($ch)) {
            return ['error' => 'cURL error: ' . curl_error($ch)];
        }

        curl_close($ch);

        return json_decode($response, true);
    }

    public function editEmp(Request $request)
    {

        $user_id = $request->route('id');

        $name_title = DB::table('name_title')->select('*')->get();

        $blood_group = DB::table('blood_groups')->select('*')->get();

        $province = DB::table('province')->select('*')->get();

        $city = DB::table('city')->select('*')->orderBy('city', 'ASC')->get();

        $nationality = DB::table('nationality')->select('*')->get();

        $projects = DB::table('projects')->select('*')->orderBy('project', 'ASC')->get();

        $faculties = DB::table('faculties')->select('*')->orderBy('faculty', 'ASC')->get();

        $faculty_institute = DB::table('faculty_institutes')->select('*')->orderBy('institute_name', 'ASC')->get();

        $departments = DB::table('departments')->select('*')->orderBy('department_name', 'ASC')->get();

        $qualification = DB::table('emp_qualification')->select('*')->orderBy('qualification', 'ASC')->get();


        $subject = DB::table('emp_qualification_subject')->select('*')->orderBy('sub_name', 'ASC')->get();

        //$emp = DB::table('employees')->select('*')->where('EMP_ID','1004851')->first();
        $emp = DB::table('employees')
            ->select('employees.*')
            ->where(['EMP_ID' => $user_id])
            ->first();

        $employee = Employee::where('emp_id', $user_id)->with('department', 'designation', 'project', 'faculty')->first();

        $current_designation = DB::select("select * from employees_other_designation eod, emp_designation ed
         where eod.designation_id = ed.designation_id AND eod.emp_id = '$user_id' AND eod.current_status = 'Y' ");

        //dd($current_designation[0]->designation);

        if (isset($employee->father_name)) {
            if ($employee->gender == "Female" && $employee->marital_status == "Married") {
                $e_status = 'W/O';
            } elseif ($employee->gender == "Female") {
                $e_status = 'D/O';
            } else {
                $e_status = 'S/O';
            }
        } else {
            $e_status = '';
            $father_name = '';
        }
        // dd($employee);
        //$empp = DB::table('employees')->where('emp_status', 'Active')->get();
        $empp = DB::table('employees as e')->select('e.emp_id', 'e.emp_name', 'a.designation', 'd.department_name')
            ->leftJoin('emp_designation as a', 'a.designation_id', '=', 'e.designation_id') // Join with projects table
            ->leftJoin('departments as d', 'd.department_id', '=', 'e.department_id') // Join with projects table
            ->where('e.emp_status', 'Active')
            ->orderBy('e.emp_name', 'ASC')
            ->get();


        if ($emp->grade == '') {
            $emp->grade = 1;
        } else {
            $emp->grade = $emp->grade;
        }

        if ($emp->payscale == '') {
            $emp->payscale = 1;
        } else {
            $emp->payscale = $emp->payscale;
        }
        //dd($empp);

        $emp_appointment = DB::table('employees')
            ->join('appointment_nature', 'appointment_nature.appointment_nature_id', '=', 'employees.appointment_nature_id')
            ->select('appointment_nature.appointment_nature')
            ->where(['employees.EMP_ID' => $user_id])
            ->get();
        //        dd($emp_appointment);
        $empDepartment = DB::table('departments')->select('*')->where('department_id', '=', $emp->department_id)->first();
        $empDesignation = DB::table('emp_designation')->select('*')->where('designation_id', '=', $emp->designation_id)->first();
        $empFaculty = DB::table('faculties')->select('*')->where('faculty_id', '=', $emp->faculty_id)->first();
        $empCampus = DB::table('projects')->select('*')->where('project_id', '=', $emp->project_id)->first();
        $emp_status = array('Active', 'Resign', 'Left', 'Release', 'Retire', 'Terminated', 'Death');

        $bank = DB::table('bank')->select('*')->get();
        //dd($last_qualification);
        $category = array(
            'Teaching' => 'Teaching',
            'Non Teaching' => 'Non Teaching',
            'Teaching Other' => 'Teaching Other',
            'Non Teaching Other' => 'Non Teaching Other'
        );

        $payment_mode = array(
            'Cheque' => 'Cheque',
            'Online' => 'Online',
            'Cash' => 'Cash'
        );

        $last_qualification = array(
            'middle' => 'middle',
            'matric' => 'matric',
            'intermediate' => 'intermediate',
            'graduation' => 'graduation',
            'master' => 'master',
            'mphil' => 'mphil',
            'phd' => 'phd'
        );


        $appointment_nature = DB::table('appointment_nature')->select('*')->orderBy('appointment_nature', 'ASC')->get();

        $designation = DB::table('emp_designation')->select('*')->orderBy('designation', 'ASC')->get();

        $employees = DB::table('employees')->select('*')->orderBy('emp_name', 'ASC')->get();

        $leaving_type = DB::table('emp_leaving_type')->select('*')->orderBy('leaving_type', 'ASC')->get();


        $other_designation = DB::table('employees_other_designation')
            ->select('*')
            ->join('emp_designation', 'employees_other_designation.designation_id', '=', 'emp_designation.designation_id')
            ->join('projects', 'employees_other_designation.project_id', '=', 'projects.project_id')
            ->join('faculties', 'employees_other_designation.faculty_id', '=', 'faculties.faculty_id')
            ->leftJoin('departments', 'employees_other_designation.department_id', '=', 'departments.department_id')
            ->where('emp_id', '=', $user_id)
            ->get();

        $qualification_detail = DB::table('employees_qualification_detail')
            ->select('*')
            ->join('emp_qualification', 'employees_qualification_detail.qualification_id', '=', 'emp_qualification.qualification_id')
            ->join('emp_qualification_subject', 'employees_qualification_detail.sub_id', '=', 'emp_qualification_subject.sub_id')
            ->where('emp_id', '=', $user_id)
            ->get();

        $experience_detail = DB::table('employees_experience_detail')
            ->select('*')
            ->where('emp_id', '=', $user_id)
            ->get();

        $research_detail = DB::table('employees_research_detail')
            ->select('*')
            ->where('emp_id', '=', $user_id)
            ->get();

        $award_detail = DB::table('honors_award')
            ->select('*')
            ->where('emp_id', '=', $user_id)
            ->get();

        //DB::connection()->enableQueryLog();
        $salary = DB::table('grade_basic_salary')
            ->select('*')
            ->where('grade', '=', $emp->grade)
            ->where('payscale', '=', $emp->payscale)
            ->where('job_type', '=', $emp->category)
            ->where('project_id', '=', $emp->project_id)
            ->first();
        //dd(DB::getQueryLog());

        $salary_allowance = DB::table('grade_allowances')
            ->select('*')
            ->join('emp_allowance', 'grade_allowances.allowance_id', '=', 'emp_allowance.allowance_id')
            ->where('grade_allowances.grade', '=', $emp->grade)
            ->where('grade_allowances.job_type', '=', $emp->category)
            ->where('grade_allowances.project_id', '=', $emp->project_id)
            ->where('emp_allowance.allowance_type', '=', 'Basic and Allowances')
            ->where('emp_allowance.allowance_name', '!=', "PHD")
            ->get();
        //dd($salary_allowance);
        $salary_allowance_phd = DB::table('grade_allowances')
            ->select('*')
            ->join('emp_allowance', 'grade_allowances.allowance_id', '=', 'emp_allowance.allowance_id')
            ->where('grade_allowances.grade', '=', $emp->grade)
            ->where('grade_allowances.job_type', '=', $emp->category)
            ->where('grade_allowances.project_id', '=', $emp->project_id)
            ->where('emp_allowance.allowance_name', '=', "PHD")
            ->first();

        $constant_allowance = DB::table('employees_allowance')
            ->select('*')
            ->join('emp_allowance', 'employees_allowance.allowance_id', '=', 'emp_allowance.allowance_id')
            ->where('employees_allowance.emp_id', '=', $user_id)
            ->where('emp_allowance.allowance_type', '=', 'Constant Allowances')
            ->get();



        $cAllowanceTotal = 0;
        foreach ($constant_allowance as $ca) {
            $cAllowanceTotal += $ca->amount;
        }

        $deduction = DB::table('employees_deduction')
            ->select('*')
            ->join('emp_deduction', 'employees_deduction.deduction_id', '=', 'emp_deduction.deduction_id')
            ->where('employees_deduction.emp_id', '=', $user_id)
            ->where('emp_deduction.deduction_type', '=', 'Fixed')
            ->get();

        $deductionTotal = 0;
        foreach ($deduction as $deduct) {
            $deductionTotal += $deduct->net_amount;
        }

        $emp_allowance = DB::table('emp_allowance')
            ->select('*')
            ->where('allowance_type', '=', 'Constant Allowances')
            ->get();

        $totalSalary = 0;
        $perAmount = 0;
        foreach ($salary_allowance as $sa) {

            if ($sa->amount == null) {
                $perAmount += isset($salary->basic_salary) ? $salary->basic_salary : 0.00 / 100 * $sa->per;
                $totalSalary += $sa->amount + $perAmount;
            } else {
                $totalSalary += $sa->amount;
            }
        }

        $emp_dependent = DB::table('emp_dependent')
            ->select('*')
            ->where('emp_id', '=', $user_id)
            ->get();

        /*$emp_vaccination = DB::table('emp_vaccination')
            ->select('*')
            ->where('emp_id', '=', $user_id)
            ->get();*/

        $emp_vaccination = DB::select("select emp_id, emp_dose_no, emp_dose_name, emp_dose_date, updated_by
from emp_vaccination
where emp_id = '$user_id'");


        $membership = DB::select(" select
                                   id, sno, title, institute, data_awarded, valid_till, emp_id
                                  from employee_memberships where emp_id = '" . $user_id . "' ");


        $supervision = DB::select(" select
                                   id, sno, title, institute, date_supervised, student_type, emp_id
                                  from supervision_of_students where emp_id = '" . $user_id . "' ");


        $activity = DB::select(" select
                                   id, sno, title, institute, start_date, end_date, emp_id
                                  from service_activity where emp_id = '" . $user_id . "' ");


        $interest = DB::select(" select
                                  id, para, emp_id
                                  from brief_state where emp_id = '" . $user_id . "' ");


        $rgc = DB::select(" select
                                 id, sno, title, institute, start_date, amount_awarded, emp_id
                                  from research_grants_contracts where emp_id = '" . $user_id . "' ");


        $accomplishments = DB::select(" select
                                   id, sno, title, institute, date_of_accomplishment, emp_id
                                  from other_research_accomplishments where emp_id = '" . $user_id . "' ");


        $presentation = DB::select(" select
                                   id, sno, title, institute, date_presented, emp_id
                                  from professional_presentations where emp_id = '" . $user_id . "' ");

        $emp_document = DB::select("select * from employee_profile where emp_id = '" . $user_id . "' ");


        return view("emp_dashboard.emp_edit_registration", compact('empp', 'employee', 'e_status'))->with([
            'nTitle' => $name_title,
            'bGroup' => $blood_group,
            'province' => $province,
            'city' => $city,
            'nationality' => $nationality,
            'projects' => $projects,
            'faculties' => $faculties,
            'faculty_institute' => $faculty_institute,
            'departments' => $departments,
            'qualification' => $qualification,
            'subject' => $subject,
            'emp' => $emp,
            'emp_status' => $emp_status,
            'appointment_nature' => $appointment_nature,
            'bank' => $bank,
            'category' => $category,
            'payment_mode' => $payment_mode,
            'other_designation' => $other_designation,
            'qualification_detail' => $qualification_detail,
            'experience_detail' => $experience_detail,
            'research_detail' => $research_detail,
            'award_detail' => $award_detail,
            'salary' => $salary,
            'salary_allowance' => $salary_allowance,
            'totalSalary' => $totalSalary,
            'salary_allowance_phd' => $salary_allowance_phd,
            'constant_allowance' => $constant_allowance,
            'cAllowanceTotal' => $cAllowanceTotal,
            'deduction' => $deduction,
            'deductionTotal' => $deductionTotal,
            'emp_allowance' => $emp_allowance,
            'emp_dependent' => $emp_dependent,
            'emp_vaccination' => $emp_vaccination,
            'designation' => $designation,
            'employees' => $employees,
            'last_qualification' => $last_qualification,
            'empDepartment' => $empDepartment,
            'empFaculty' => $empFaculty,
            'empCampus' => $empCampus,
            'leaving_type' => $leaving_type,
            'empDesignation' => $empDesignation,
            'emp_appointment' => $emp_appointment[0],
            'membership' => $membership,
            'supervision' => $supervision,
            'activity' => $activity,
            'interest' => $interest,
            'rgc' => $rgc,
            'accomplishments' => $accomplishments,
            'presentation' => $presentation,
            'emp_document' => $emp_document,
            'current_designation' => $current_designation[0]
        ]);
    }


    public function courseRequest(Request $request)
    {
        $userprofile = $request->session()->get('userinfo');
        $active_offerings = DB::table("active_offerings ")->select('course_title', 'course_id', 'offer_no')->get();
        $employees = DB::table("employees ")->select('emp_name', 'emp_id')->where('emp_status', 'Active')->get();

        return view('examination.online_paper.course_request')->with(['active_offerings' => $active_offerings, 'employees' => $employees, 'user_profile' => $userprofile]);
    }

    public function courseRequestListing(Request $request)
    {
        $userprofile = $request->session()->get('userinfo');
        $emp_id = $userprofile->emp_id;

        $user_request = DB::table('course_approval_req')
            ->select('*')
            ->where(['emp_id' => $emp_id])->get();

        return view("examination.online_paper.course_request_listing")->with(['user_request' => $user_request]);
    }

    public function courseRequestPDF(Request $request)
    {

        dd($request);
    }

    public function courseRequestSubmit(Request $request)
    {

        $emp_id = $request->input('user_id');
        $username = $request->input('username');
        $course_name = $request->input('course_name');
        $c = explode(' - ', $course_name);
        $course = $c[0];
        $course_id = $c[1];
        $offer_no = $c[2];

        $emp_app_id = $request->input('emp_app_id');
        $e = explode(' - ', $emp_app_id);
        $emp_app_name = $e[0];
        $emp_approval_id = $e[1];

        $level1_status = 'Pending';
        $date = date('Y-m-d');

        DB::insert("insert into course_approval_req (emp_id,name,course_name,course_id,offer_no,level1_emp_id,level1_status,created_at)
            values ('" . $emp_id . "','" . $username . "','" . $course . "','" . $course_id . "','" . $offer_no . "',
            '" . $emp_approval_id . "','" . $level1_status . "','" . $date . "')");

        return redirect('/emp/course/req/list')->with('status', 'Request generated successfully');
    }

    public function courseReqSelfList(Request $request)
    {
        $userprofile = $request->session()->get('userinfo');
        $emp_id = $userprofile->emp_id;

        $data = DB::select("select * from course_approval_req where emp_id='" . $emp_id . "' ");

        return view('examination.online_paper.course_req_self_listing')->with(['data' => $data]);
    }


    public function courseRequestApprovalListing(Request $request)
    {
        $userprofile = $request->session()->get('userinfo');
        $emp_id = $userprofile->emp_id;

        $employees = DB::table("employees ")->select('emp_name', 'emp_id')->where('emp_status', 'Active')->get();

        /*$user_request=DB::select("SELECT ROWIDTOCHAR(ROWID) id,emp_id,name,course_name,course_id,offer_no,per_hr_rate,created_at,
               level1_emp_id,level1_app_date,level1_status,level2_emp_id,level2_app_date,level2_status,level3_emp_id,level3_app_date,
        level3_status,level4_emp_id,level4_app_date,level4_status,level5_emp_id,level5_app_date,level5_status,level1_updated_by,
        level1_updated_at,level2_updated_by,level2_updated_at,level3_updated_by,level3_updated_at
        FROM course_approval_req
        WHERE
        level1_emp_id = '".$emp_id."' OR
        level2_emp_id = '".$emp_id."' OR
        level3_emp_id = '".$emp_id."' OR
        level4_emp_id = '".$emp_id."' OR
        level5_emp_id = '".$emp_id."' OR
        level1_status = 'Pending' AND
        level2_status = 'Pending' AND
        level3_status = 'Pending' AND
        level4_status = 'Pending' AND
        level5_status = 'Pending'");*/


        $user_request = DB::table('course_approval_req as car')
            ->select(
                DB::raw('ROWIDTOCHAR(car.ROWID) as id'),
                'car.emp_id',
                'car.name',
                'car.course_name',
                'car.course_id',
                'car.offer_no',
                'car.per_hr_rate',
                'car.created_at',
                'car.level1_emp_id',
                'car.level1_app_date',
                'car.level1_status',
                'car.level2_emp_id',
                'car.level2_app_date',
                'car.level2_status',
                'car.level3_emp_id',
                'car.level3_app_date',
                'car.level3_status',
                'car.level4_emp_id',
                'car.level4_app_date',
                'car.level4_status',
                'car.level5_emp_id',
                'car.level5_app_date',
                'car.level5_status',
                'car.level1_updated_by',
                'car.level1_updated_at',
                'car.level2_updated_by',
                'car.level2_updated_at',
                'car.level3_updated_by',
                'car.level3_updated_at'
            )
            ->where(function ($query) use ($emp_id) {
                $query->where('car.level1_emp_id', $emp_id)
                    ->where('car.level1_status', 'Pending')
                    ->orWhere(function ($query) use ($emp_id) {
                        $query->where('car.level2_emp_id', $emp_id)
                            ->where('car.level2_status', 'Pending');
                    })
                    ->orWhere(function ($query) use ($emp_id) {
                        $query->where('car.level3_emp_id', $emp_id)
                            ->where('car.level3_status', 'Pending');
                    })
                    ->orWhere(function ($query) use ($emp_id) {
                        $query->where('car.level4_emp_id', $emp_id)
                            ->where('car.level4_status', 'Pending');
                    })
                    ->orWhere(function ($query) use ($emp_id) {
                        $query->where('car.level5_emp_id', $emp_id)
                            ->where('car.level5_status', 'Pending');
                    });
            })
            ->get();

        return view("examination.online_paper.course_request_approval_listing")->with(['user_request' => $user_request, 'employees' => $employees]);
    }

    public function courseReqPost(Request $request)
    {

        if (!empty($request->further_id)) {
            $e = explode(' - ', $request->further_id);
            $emp_app_name = $e[0];
            $further_emp_id = $e[1];
            //$emp_approval_id = $e[1];
        } else {
            $emp_app_name = '';
            $further_emp_id = '';
        }

        $date = date('Y-m-d');

        $data = DB::select("select * from course_approval_req where rowid='" . $request->id . "'");

        if ($data[0]->level1_status == 'Pending') {

            if ($request->course_status != 'Rejected') {
                $data_update = DB::statement("update course_approval_req
                set
                    per_hr_rate='$request->per_hr_rate',
                    level1_app_date='$date',
                    level1_status='$request->course_status',
                    level2_emp_id='$further_emp_id',
                    level2_status='Pending'
                where
                    rowid='" . $request->id . "'");
            } else {
                $data_update = DB::statement("update course_approval_req
                set
                    per_hr_rate='$request->per_hr_rate',
                    level1_app_date='$date',
                    level1_status='$request->course_status'
                where
                    rowid='" . $request->id . "'");
            }
        }

        if ($data[0]->level2_status == 'Pending') {

            if ($request->course_status != 'Rejected') {
                $data_update = DB::statement("update course_approval_req
                set
                    per_hr_rate='$request->per_hr_rate',
                    level2_app_date='$date',
                    level2_status='$request->course_status',
                    level3_emp_id='$further_emp_id',
                    level3_status='Pending'
                where
                    rowid='" . $request->id . "'");
            } else {
                $data_update = DB::statement("update course_approval_req
                set
                    per_hr_rate='$request->per_hr_rate',
                    level2_app_date='$date',
                    level2_status='$request->course_status'
                where
                    rowid='" . $request->id . "'");
            }
        }

        if ($data[0]->level3_status == 'Pending') {

            if ($request->course_status != 'Rejected') {
                $data_update = DB::statement("update course_approval_req
                set
                    per_hr_rate='$request->per_hr_rate',
                    level3_app_date='$date',
                    level3_status='$request->course_status',
                    level4_emp_id='$further_emp_id',
                    level4_status='Pending'
                where
                    rowid='" . $request->id . "'");
            } else {
                $data_update = DB::statement("update course_approval_req
                set
                    per_hr_rate='$request->per_hr_rate',
                    level3_app_date='$date',
                    level3_status='$request->course_status'
                where
                    rowid='" . $request->id . "'");
            }
        }

        if ($data[0]->level4_status == 'Pending') {
            $data_update = DB::statement("update course_approval_req
            set
                per_hr_rate='$request->per_hr_rate',
                level4_app_date='$date',
                level4_status='$request->course_status'
            where
                rowid='" . $request->id . "'");
        }

        return redirect('/emp/course/request/approval/listing')->with('status', 'Request generated successfully');
    }


    public function getEmpCity(Request $request)
    {
        $id = $request->input('province_id');
        $province = DB::select("select city_id,city
                    from city
                    where province_id='$id'
                    order by city_id asc");

        $pro = '<option value="">Choose a City</option>';
        foreach ($province as $p) {
            $pro .= '<option value="' . $p->city_id . '">' . $p->city . '</option>';
        }

        return $pro;
    }


    public function updateEmp(Request $request)
    {
        $loggedInUser = $request->userinfo->emp_id;
        $date = $request->dob;
        $newDate = date('Y-m-d', strtotime($date . ' + 60 years'));

        if ($request->emp_picture != null) {
            $request->validate([
                'emp_picture' => 'image|mimes:jpg,jpeg,png|max:2048',
            ]);

            $imageName = $request->emp_id . '.' . $request->emp_picture->extension();

            $request->emp_picture->move(public_path('hr_emp_official_image'), $imageName);
            //$request->emp_picture->move(public_path('profile_images'), $imageName);
            copy(public_path('hr_emp_official_image') . '/' . $imageName, public_path('profile_images') . '/' . $imageName);
        }


        if (isset($request->department)) {
            //$post['EMP_ID'] = $request->emp_id;
            $post['NAME_TITLE_ID'] = $request->name_title;
            $post['EMP_NAME'] = $request->emp_name;
            $post['FATHER_NAME'] = $request->fatherName;
            $post['DOB'] = $request->dob;
            $post['NIC'] = $request->emp_cnic;
            $post['NIC_EXPIRY_DATE'] = $request->cnic_exp_date;
            $post['RELIGION'] = $request->religion;
            $post['CELL_NO'] = $request->emp_cell_no;
            $post['HOUSE_PHONE_NO'] = $request->house_phone;
            $post['OFFICIAL_EMAIL'] = $request->official_email;
            $post['PERSONAL_EMAIL'] = $request->personal_email;
            $post['GENDER'] = $request->gender;
            $post['MARITAL_STATUS'] = $request->m_status;
            $post['BLOOD_GROUP_ID'] = $request->blood_group;
            //$post['MACHINE_ID'] = $request->machine_id;
            $post['APPOINTMENT_DATE'] = $request->appointment_date;
            $post['CONFIRMATION_DATE'] = $request->confirmation_date;
            $post['RETIREMENT_DATE'] = $newDate;
            $post['EMP_STATUS'] = $request->emp_status;
            //$post['CONTRACT_START'] = $request->contract_start;
            //$post['CONTRACT_END'] = $request->contract_end;
            //$post['INCREMENT_DUE_DATE'] = $request->increment_due_date;
            $post['WORKING_STATUS'] = $request->working_status;
            $post['LEAVING_DATE'] = $request->leaving_date;
            $post['LEAVING_REASON'] = $request->leaving_reason;
            $post['MEDICAL_POLICY'] = $request->medical_policy;
            $post['HOD'] = $request->hod;
            $post['ACCOUNT_NO'] = $request->account_no;
            $post['GROSS_SALARY'] = $request->gross_salary;
            $post['PAYMENT_MODE'] = $request->payment_mode;
            $post['GRADE'] = $request->grade;
            $post['PAYSCALE'] = $request->payscale;
            $post['TRANSPORT_FACILITY'] = $request->transport;
            $post['PROVINCE_ID'] = $request->province;
            $post['CITY_ID'] = $request->city;
            $post['NATIONALITY_ID'] = $request->nationality;
            $post['PERMANENT_ADDRESS'] = $request->p_address;
            $post['CURRENT_ADDRESS'] = $request->c_address;
            $post['PROJECT_ID'] = $request->campus;
            $post['FACULTY_ID'] = $request->faculty;
            $post['INSTITUTE_ID'] = $request->institute_id;
            $post['DEPARTMENT_ID'] = $request->department;
            $post['QUALIFICATION_ID'] = $request->qualification;
            $post['SUB_ID'] = $request->subject;
            $post['INSTITUTE'] = $request->institute;
            $post['GPA_PERCENTAGE'] = $request->gpa;
            $post['CATEGORY'] = $request->category;
            $post['TYPE'] = $request->type;
            $post['APPOINTMENT_NATURE_ID'] = $request->appointment_nature_id;
            $post['INITIAL_JOINING_DATE'] = $request->initial_joining_date;
            $post['FROM_DATE'] = $request->from_date;
            $post['TO_DATE'] = $request->to_date;
            $post['PF_TYPE'] = $request->pf_type;
            $post['ACCOUNT_TYPE'] = $request->account_type;
            $post['BANK_TITLE'] = $request->bank_title;
            $post['BRANCH_CODE'] = $request->branch_code;
            $post['DESIGNATION_ID'] = $request->designation_id;
            $post['leaving_type_id'] = $request->leaving_type_id;
            $post['last_qualification'] = $request->last_qualification;
            $post['nic_life_time'] = $request->nic_life_time;
            //$post['VACCINE'] = "P";

            //$request->emp_id
        } else {
            //$post['EMP_ID'] = $request->emp_id;
            $post['NAME_TITLE_ID'] = $request->name_title;
            $post['EMP_NAME'] = $request->emp_name;
            $post['FATHER_NAME'] = $request->fatherName;
            $post['DOB'] = $request->dob;
            $post['NIC'] = $request->emp_cnic;
            $post['NIC_EXPIRY_DATE'] = $request->cnic_exp_date;
            $post['RELIGION'] = $request->religion;
            $post['CELL_NO'] = $request->emp_cell_no;
            $post['HOUSE_PHONE_NO'] = $request->house_phone;
            $post['OFFICIAL_EMAIL'] = $request->official_email;
            $post['PERSONAL_EMAIL'] = $request->personal_email;
            $post['GENDER'] = $request->gender;
            $post['MARITAL_STATUS'] = $request->m_status;
            $post['BLOOD_GROUP_ID'] = $request->blood_group;
            //$post['MACHINE_ID'] = $request->machine_id;
            $post['APPOINTMENT_DATE'] = $request->appointment_date;
            $post['CONFIRMATION_DATE'] = $request->confirmation_date;
            $post['RETIREMENT_DATE'] = $newDate;
            $post['EMP_STATUS'] = $request->emp_status;
            //$post['CONTRACT_START'] = $request->contract_start;
            //$post['CONTRACT_END'] = $request->contract_end;
            //$post['INCREMENT_DUE_DATE'] = $request->increment_due_date;
            $post['WORKING_STATUS'] = $request->working_status;
            $post['LEAVING_DATE'] = $request->leaving_date;
            $post['LEAVING_REASON'] = $request->leaving_reason;
            $post['MEDICAL_POLICY'] = $request->medical_policy;
            $post['HOD'] = $request->hod;
            $post['ACCOUNT_NO'] = $request->account_no;
            $post['GROSS_SALARY'] = $request->gross_salary;
            $post['PAYMENT_MODE'] = $request->payment_mode;
            $post['GRADE'] = $request->grade;
            $post['PAYSCALE'] = $request->payscale;
            $post['TRANSPORT_FACILITY'] = $request->transport;
            $post['PROVINCE_ID'] = $request->province;
            $post['CITY_ID'] = $request->city;
            $post['NATIONALITY_ID'] = $request->nationality;
            $post['PERMANENT_ADDRESS'] = $request->p_address;
            $post['CURRENT_ADDRESS'] = $request->c_address;
            $post['PROJECT_ID'] = $request->campus;
            $post['FACULTY_ID'] = $request->faculty;
            //$post['INSTITUTE_ID'] = $request->institute_id;
            //$post['DEPARTMENT_ID'] = $request->department;
            $post['QUALIFICATION_ID'] = $request->qualification;
            $post['SUB_ID'] = $request->subject;
            $post['INSTITUTE'] = $request->institute;
            $post['GPA_PERCENTAGE'] = $request->gpa;
            $post['CATEGORY'] = $request->category;
            $post['TYPE'] = $request->type;
            $post['APPOINTMENT_NATURE_ID'] = $request->appointment_nature_id;
            $post['INITIAL_JOINING_DATE'] = $request->initial_joining_date;
            $post['FROM_DATE'] = $request->from_date;
            $post['TO_DATE'] = $request->to_date;
            $post['PF_TYPE'] = $request->pf_type;
            $post['ACCOUNT_TYPE'] = $request->account_type;
            $post['BANK_TITLE'] = $request->bank_title;
            $post['BRANCH_CODE'] = $request->branch_code;
            $post['DESIGNATION_ID'] = $request->designation_id;
            $post['leaving_type_id'] = $request->leaving_type_id;
            $post['last_qualification'] = $request->last_qualification;
            $post['nic_life_time'] = $request->nic_life_time;
            //$post['VACCINE'] = "P";

            //$request->emp_id
        }

        if (isset($request->interest_bearing)) {
            $post['INTEREST'] = 'Y';
        } elseif (isset($request->non_interest_bearing)) {
            $post['INTEREST'] = '';
        }

        if (isset($request->emp_status)) {

            try {
                DB::beginTransaction();

                $emp_status = DB::table('EMP_DROP_AND_ACTIVATE_HISTORY')
                    ->select('*')
                    ->where('emp_id', $request->emp_id)
                    ->orderBy('trans_date', 'desc')
                    ->first();

                if ($emp_status == null && $request->emp_status != 'Active') {
                    DB::table('EMP_DROP_AND_ACTIVATE_HISTORY')->insert(
                        ['emp_id' => $request->emp_id, 'trans_date' => date('Y-M-d', strtotime($request->leaving_date)), 'reason' => $request->leaving_reason, 'status' => $request->emp_status, 'entry_user' => $loggedInUser, 'leaving_type_id' => $request->leaving_type_id]
                    );
                } elseif ($emp_status != null && $emp_status->status != $request->emp_status) {
                    DB::table('EMP_DROP_AND_ACTIVATE_HISTORY')->insert(
                        ['emp_id' => $request->emp_id, 'trans_date' => date('Y-M-d', strtotime($request->leaving_date)), 'reason' => $request->leaving_reason, 'status' => $request->emp_status, 'entry_user' => $loggedInUser, 'leaving_type_id' => $request->leaving_type_id]
                    );
                }

                DB::commit();
            } catch (\Exception $e) {
                DB::rollBack();

                return redirect('/edit/employee/' . $request->emp_id)->with('errors', 'There is an error updating employee');
            }
        }


        try {
            DB::beginTransaction();

            DB::table('employees')->where('emp_id', $request->emp_id)->update($post);

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();

            return redirect('/edit/employee/' . $request->emp_id)->with('errors', 'There is an error updating employee');
        }


        return redirect('/edit/employee/' . $request->emp_id)->with('status', 'Employee updated successfully');
    }

    public function searchEmp(Request $request)
    {
        $query = $request->get('search');
        if (is_numeric($query)) {
            $filterResult = DB::table('employees')->where('emp_id', '=', $query)->get();
            if (count($filterResult) != 0) {
                return redirect('/edit/employee/' . $query);
            } else {
                return redirect('/create/employee/')->with('errors', 'No record found against ' . $query . ' ID.');
            }
        } else {
            $emp_name = ucfirst($query);
            $filterResult = DB::table('employees')
                ->select('*')
                ->leftJoin('emp_designation', 'employees.designation_id', '=', 'emp_designation.designation_id')
                ->where('emp_name', 'like', '%' . $emp_name . '%')
                ->get();

            return view("emp_dashboard.emp_search_results")->with(['search_records' => $filterResult]);
        }

        //return redirect('/edit/employee/'. $filterResult->emp_id);
    }

    public function designationEmp(Request $request)
    {
        $type = $request->get('desigtype');
        $emp_desig = DB::table('emp_designation')->select('designation_id', 'designation', 'designation_type')->where('designation_type', '=', $type)->get();
        $box = '';

        foreach ($emp_desig as $ed) {
            $box .= '<option value="' . $ed->designation_id . '">' . $ed->designation . '</option>';
        }

        return $box;
    }

    public function addDesignationEmp(Request $request)
    {
        $post['EMP_ID'] = $request->get('add_emp_desig_emp_id');
        $post['DESIGNATION_ID'] = $request->get('desig');
        $post['CREATED_BY'] = $request->session()->get('userinfo')->emp_id;
        $post['CREATED_DATE'] = date('y-M-d');
        $post['JOINING_DATE'] = $request->get('add_emp_desig_join_date');
        $post['PAYSCALE'] = $request->get('add_emp_desig_payscale');
        $post['LAST_WORKING_DATE'] = $request->get('add_emp_desig_last_date');
        $post['INITIAL_STATUS'] = $request->get('add_emp_desig_initial_status');
        $post['CURRENT_STATUS'] = $request->get('add_emp_desig_current_status');
        $post['DEPARTMENT_ID'] = $request->get('add_emp_desig_department');
        $post['PROJECT_ID'] = $request->get('add_emp_desig_project');
        $post['FACULTY_ID'] = $request->get('add_emp_desig_faculty');
        $post['DESIGNATION_TYPE'] = $request->get('designation_type');

        DB::table('employees_other_designation')->insert($post);

        $other_designation = DB::table('employees_other_designation')
            ->select('*')
            ->join('emp_designation', 'employees_other_designation.designation_id', '=', 'emp_designation.designation_id')
            ->join('projects', 'employees_other_designation.project_id', '=', 'projects.project_id')
            ->join('faculties', 'employees_other_designation.faculty_id', '=', 'faculties.faculty_id')
            ->join('departments', 'employees_other_designation.department_id', '=', 'departments.department_id')
            ->where('emp_id', '=', $post['EMP_ID'])
            ->get();

        $record = '';
        $ldate = '';
        $key = 0;

        foreach ($other_designation as $od):
            if ($od->last_working_date != null) {
                $ldate = date('d-M-y', strtotime($od->last_working_date));
            } else {
                $ldate = '';
            }
            $record .= "<tr>
                            <td id=\"desig_" . $key . "\" class=\"title\">" . $od->designation . "</td>
                            <td id=\"dt_" . $key . "\">" . $od->designation_type . "</td>
                            <td id=\"p_" . $key . "\">" . $od->project . "</td>
                            <td id=\"f_" . $key . "\">" . $od->faculty . "</td>
                            <td id=\"dn_" . $key . "\">" . $od->department_name . "</td>
                            <td id=\"jd_" . $key . "\">" . date('d-M-y', strtotime($od->joining_date)) . "</td>
                            <td id=\"lwd_" . $key . "\">" . $ldate . "</td>
                            <td id=\"ps_" . $key . "\">" . $od->payscale . "</td>
                            <td id=\"is_" . $key . "\">" . $od->initial_status . "</td>
                            <td id=\"cs_" . $key . "\">" . $od->current_status . "</td>
                            <td>
                                 <a href=\"javascript:\" onclick=\"editOtherDesig(" . $key . ", " . $od->designation_id . ");\">
                                    Edit
                                 </a>
                                  &nbsp; | &nbsp;
                                            <a href=\"javascript:\"
                                               onclick=\"deleteOtherDesig(" . $key . "," . $od->designation_id . "," . $post['EMP_ID'] . ");\">Delete</a>
                            </td>
                        </tr>";
            $key++;
        endforeach;
        return $record;
    }

    public function updateDesignationEmp(Request $request)
    {
        $post['EMP_ID'] = $request->get('add_emp_desig_emp_id');
        $post['UPDATED_BY'] = $request->session()->get('userinfo')->emp_id;
        $post['LAST_WORKING_DATE'] = $request->get('update_emp_desig_last_date');
        $post['INITIAL_STATUS'] = $request->get('update_emp_desig_initial_status');
        $post['CURRENT_STATUS'] = $request->get('update_emp_desig_current_status');
        $post['DESIGNATION_TYPE'] = $request->get('update_designation_type');
        $post['DESIGNATION_ID'] = $request->get('update_desig');
        $post['PROJECT_ID'] = $request->get('update_emp_desig_project');
        $post['FACULTY_ID'] = $request->get('update_emp_desig_faculty');
        $post['DEPARTMENT_ID'] = $request->get('update_emp_desig_department');
        $post['JOINING_DATE'] = $request->get('update_emp_desig_join_date');
        $post['PAYSCALE'] = $request->get('update_emp_desig_payscale');
        $ddi = $request->get('ddi');

        DB::table('employees_other_designation')
            ->where('emp_id', $post['EMP_ID'])
            ->where('designation_id', $ddi)
            ->update($post);

        $other_designation = DB::table('employees_other_designation')
            ->select('*')
            ->join('emp_designation', 'employees_other_designation.designation_id', '=', 'emp_designation.designation_id')
            ->join('projects', 'employees_other_designation.project_id', '=', 'projects.project_id')
            ->join('faculties', 'employees_other_designation.faculty_id', '=', 'faculties.faculty_id')
            ->join('departments', 'employees_other_designation.department_id', '=', 'departments.department_id')
            ->where('emp_id', '=', $post['EMP_ID'])
            ->get();

        $record = '';
        $ldate = '';
        $key = 0;

        foreach ($other_designation as $od):
            if ($od->last_working_date != null) {
                $ldate = date('d-M-y', strtotime($od->last_working_date));
            } else {
                $ldate = '';
            }
            $record .= "<tr>
                            <td class=\"title\"><span id=\"desig_" . $key . "\" style=\"display: none\">" . $od->designation_id . "</span>" . $od->designation . "</td>
                            <td id=\"dt_" . $key . "\">" . $od->designation_type . "</td>
                            <td><span id=\"p_" . $key . "\" style=\"display: none\">" . $od->project_id . "</span>" . $od->project . "</td>
                            <td><span id=\"f_" . $key . "\" style=\"display: none\">" . $od->faculty_id . "</span>" . $od->faculty . "</td>
                            <td><span id=\"dn_" . $key . "\" style=\"display: none\">" . $od->department_id . "</span>" . $od->department_name . "</td>
                            <td id=\"jd_" . $key . "\">" . date('d-M-y', strtotime($od->joining_date)) . "</td>
                            <td id=\"lwd_" . $key . "\">" . $ldate . "</td>
                            <td id=\"ps_" . $key . "\">" . $od->payscale . "</td>
                            <td id=\"is_" . $key . "\">" . $od->initial_status . "</td>
                            <td id=\"cs_" . $key . "\">" . $od->current_status . "</td>
                            <td>
                                 <a href=\"javascript:\" onclick=\"editOtherDesig(" . $key . ", " . $od->designation_id . ");\">
                                    Edit
                                 </a>
                            </td>
                        </tr>";
            $key++;
        endforeach;
        return $record;
    }


    public function updateMembershipEmp(Request $request)
    {
        $post['EMP_ID'] = $request->get('add_memberships_emp_id');
        $post['TITLE'] = $request->get('update_mTitle');
        $post['INSTITUTE'] = $request->get('update_mInstitute');
        $post['DATA_AWARDED'] = $request->get('update_mDawarded');
        $post['VALID_TILL'] = $request->get('update_mValid');
        $ddi = $request->get('ddi');

        $statement = DB::statement("update employee_memberships
                        set title = '" . $post['TITLE'] . "',
                        institute = '" . $post['INSTITUTE'] . "',
                        data_awarded = '" . $post['DATA_AWARDED'] . "',
                        valid_till = '" . $post['VALID_TILL'] . "'
                         where ROWIDTOCHAR(ROWID) = '" . $ddi . "' and emp_id = '" . $post['EMP_ID'] . "' ");


        $membership = DB::select(" select
                                   ROWIDTOCHAR(ROWID) as id, sno, title, institute, data_awarded, valid_till, emp_id
                                  from employee_memberships where emp_id = '" . $post['EMP_ID'] . "' ");

        $record = '';
        $ldate = '';


        foreach ($membership as $key => $od):
            if ($od->valid_till != null) {
                $ldate = date('d-M-y', strtotime($od->valid_till));
            } else {
                $ldate = '';
            }
            $record .= "<tr>
                            <td id=\"mTitle_" . $key . "\" class=\"title\">" . $od->title . "</td>
                            <td id=\"mInstitute_" . $key . "\">" . $od->institute . "</td>
                            <td id=\"mDawarded_" . $key . "\">" . date('d-M-y', strtotime($od->data_awarded)) . "</td>
                            <td id=\"mValid_" . $key . "\">" . $ldate . "</td>
                            <td>
                                 <a href=\"javascript:\" onclick=\"editMembership('" . $key . "', '" . $od->id . "');\">
                                    Edit
                                 </a>
                            </td>
                        </tr>";

        endforeach;
        return $record;
    }


    public function updateSupervisionEmp(Request $request)
    {
        $post['EMP_ID'] = $request->get('add_supervision_emp_id');
        $post['TITLE'] = $request->get('update_sTitle');
        $post['INSTITUTE'] = $request->get('update_sInstitute');
        $post['DATE_SUPERVISED'] = $request->get('update_sDsupervised');
        $post['STUDENT_TYPE'] = $request->get('update_sStype');
        $ddi = $request->get('ddi');

        $statement = DB::statement("update supervision_of_students
                        set title = '" . $post['TITLE'] . "',
                        institute = '" . $post['INSTITUTE'] . "',
                        date_supervised = '" . $post['DATE_SUPERVISED'] . "',
                        student_type = '" . $post['STUDENT_TYPE'] . "'
                         where ROWIDTOCHAR(ROWID) = '" . $ddi . "' and emp_id = '" . $post['EMP_ID'] . "' ");


        $supervision = DB::select(" select
                                   ROWIDTOCHAR(ROWID) as id, sno, title, institute, date_supervised, student_type, emp_id
                                  from supervision_of_students where emp_id = '" . $post['EMP_ID'] . "' ");

        $record = '';
        $ldate = '';


        foreach ($supervision as $key => $od):
            if ($od->date_supervised != null) {
                $ldate = date('d-M-y', strtotime($od->date_supervised));
            } else {
                $ldate = '';
            }
            $record .= "<tr>
                            <td id=\"sTitle_" . $key . "\" class=\"title\">" . $od->title . "</td>
                            <td id=\"sInstitute_" . $key . "\">" . $od->institute . "</td>
                            <td id=\"sDsupervised_" . $key . "\">" . $ldate . "</td>
                            <td id=\"sStype_" . $key . "\">" . $od->student_type . "</td>
                            <td>
                                 <a href=\"javascript:\" onclick=\"editSupervision('" . $key . "', '" . $od->id . "');\">
                                    Edit
                                 </a>
                            </td>
                        </tr>";

        endforeach;
        return $record;
    }


    public function updateActivityEmp(Request $request)
    {
        $post['EMP_ID'] = $request->get('add_activity_emp_id');
        $post['TITLE'] = $request->get('update_aTitle');
        $post['INSTITUTE'] = $request->get('update_aInstitute');
        $post['START_DATE'] = $request->get('update_aSdate');
        $post['END_DATE'] = $request->get('update_aEdate');
        $ddi = $request->get('ddi');

        $statement = DB::statement("update service_activity
                        set title = '" . $post['TITLE'] . "',
                        institute = '" . $post['INSTITUTE'] . "',
                        start_date = '" . $post['START_DATE'] . "',
                        end_date = '" . $post['END_DATE'] . "'
                         where ROWIDTOCHAR(ROWID) = '" . $ddi . "' and emp_id = '" . $post['EMP_ID'] . "' ");


        $activity = DB::select(" select
                                   ROWIDTOCHAR(ROWID) as id, sno, title, institute, start_date, end_date, emp_id
                                  from service_activity where emp_id = '" . $post['EMP_ID'] . "' ");

        $record = '';
        $ldate = '';


        foreach ($activity as $key => $od):
            if ($od->start_date != null) {
                $ldate = date('d-M-y', strtotime($od->start_date));
            } else {
                $ldate = '';
            }
            if ($od->end_date != null) {
                $eDate = date('d-M-y', strtotime($od->end_date));
            } else {
                $eDate = '';
            }
            $record .= "<tr>
                            <td id=\"aTitle_" . $key . "\" class=\"title\">" . $od->title . "</td>
                            <td id=\"aInstitute_" . $key . "\">" . $od->institute . "</td>
                            <td id=\"aSdate_" . $key . "\">" . $ldate . "</td>
                            <td id=\"aEdate_" . $key . "\">" . $eDate . "</td>
                            <td>
                                 <a href=\"javascript:\" onclick=\"editActivity('" . $key . "', '" . $od->id . "');\">
                                    Edit
                                 </a>
                            </td>
                        </tr>";

        endforeach;
        return $record;
    }


    public function updateInterestEmp(Request $request)
    {
        $post['EMP_ID'] = $request->get('add_interest_emp_id');
        $post['PARA'] = $request->get('update_iPara');
        $ddi = $request->get('ddi');

        $statement = DB::statement("update brief_state
                        set para = '" . $post['PARA'] . "'
                         where ROWIDTOCHAR(ROWID) = '" . $ddi . "' and emp_id = '" . $post['EMP_ID'] . "' ");


        $interest = DB::select(" select
                                   ROWIDTOCHAR(ROWID) as id, para, emp_id
                                  from brief_state where emp_id = '" . $post['EMP_ID'] . "' ");

        $record = '';
        $ldate = '';


        foreach ($interest as $key => $od):

            $record .= "<tr>
                            <td id=\"iPara_" . $key . "\" class=\"title\">" . $od->para . "</td>
                            <td>
                                 <a href=\"javascript:\" onclick=\"editActivity('" . $key . "', '" . $od->id . "');\">
                                    Edit
                                 </a>
                            </td>
                        </tr>";

        endforeach;
        return $record;
    }


    public function updateRgcEmp(Request $request)
    {
        $post['EMP_ID'] = $request->get('add_rgc_emp_id');
        $post['TITLE'] = $request->get('update_rgcTitle');
        $post['INSTITUTE'] = $request->get('update_rgcInstitute');
        $post['START_DATE'] = $request->get('update_rgcSdate');
        $post['AMOUNT_AWARDED'] = $request->get('update_rgcAawarded');
        $ddi = $request->get('ddi');

        $statement = DB::statement("update research_grants_contracts
                        set title = '" . $post['TITLE'] . "',
                        institute = '" . $post['INSTITUTE'] . "',
                        start_date = '" . $post['START_DATE'] . "',
                        amount_awarded = '" . $post['AMOUNT_AWARDED'] . "'
                         where ROWIDTOCHAR(ROWID) = '" . $ddi . "' and emp_id = '" . $post['EMP_ID'] . "' ");


        $activity = DB::select(" select
                                   ROWIDTOCHAR(ROWID) as id, sno, title, institute, start_date, amount_awarded, emp_id
                                  from research_grants_contracts where emp_id = '" . $post['EMP_ID'] . "' ");

        $record = '';
        $ldate = '';


        foreach ($activity as $key => $od):
            if ($od->start_date != null) {
                $ldate = date('d-M-y', strtotime($od->start_date));
            } else {
                $ldate = '';
            }

            $record .= "<tr>
                            <td id=\"rgcTitle_" . $key . "\" class=\"title\">" . $od->title . "</td>
                            <td id=\"rgcInstitute_" . $key . "\">" . $od->institute . "</td>
                            <td id=\"rgcSdate_" . $key . "\">" . $ldate . "</td>
                            <td id=\"rgcAawarded_" . $key . "\">" . $od->amount_awarded . "</td>
                            <td>
                                 <a href=\"javascript:\" onclick=\"editRgc('" . $key . "', '" . $od->id . "');\">
                                    Edit
                                 </a>
                            </td>
                        </tr>";

        endforeach;
        return $record;
    }


    public function updateAccomplishmentEmp(Request $request)
    {
        $post['EMP_ID'] = $request->get('add_accomplishments_emp_id');
        $post['TITLE'] = $request->get('update_accomplishmentsTitle');
        $post['INSTITUTE'] = $request->get('update_accomplishmentsInstitute');
        $post['DATE_OF_ACCOMPLISHMENT'] = $request->get('update_accomplishmentsDate');
        $ddi = $request->get('ddi');

        $statement = DB::statement("update other_research_accomplishments
                        set title = '" . $post['TITLE'] . "',
                        institute = '" . $post['INSTITUTE'] . "',
                        date_of_accomplishment = '" . $post['DATE_OF_ACCOMPLISHMENT'] . "'
                         where ROWIDTOCHAR(ROWID) = '" . $ddi . "' and emp_id = '" . $post['EMP_ID'] . "' ");


        $accomplishment = DB::select(" select
                                   ROWIDTOCHAR(ROWID) as id, sno, title, institute, date_of_accomplishment, emp_id
                                  from other_research_accomplishments where emp_id = '" . $post['EMP_ID'] . "' ");

        $record = '';
        $ldate = '';


        foreach ($accomplishment as $key => $od):
            if ($od->date_of_accomplishment != null) {
                $ldate = date('d-M-y', strtotime($od->date_of_accomplishment));
            } else {
                $ldate = '';
            }

            $record .= "<tr>
                            <td id=\"accomplishmentsTitle_" . $key . "\" class=\"title\">" . $od->title . "</td>
                            <td id=\"accomplishmentsInstitute_" . $key . "\">" . $od->institute . "</td>
                            <td id=\"accomplishmentsDate_" . $key . "\">" . $ldate . "</td>
                            <td>
                                 <a href=\"javascript:\" onclick=\"editAccomplishments('" . $key . "', '" . $od->id . "');\">
                                    Edit
                                 </a>
                            </td>
                        </tr>";

        endforeach;
        return $record;
    }


    public function updatePresentationEmp(Request $request)
    {
        $post['EMP_ID'] = $request->get('add_presentation_emp_id');
        $post['TITLE'] = $request->get('update_presentationTitle');
        $post['INSTITUTE'] = $request->get('update_presentationInstitute');
        $post['DATE_PRESENTED'] = $request->get('update_presentationDate');
        $ddi = $request->get('ddi');

        $statement = DB::statement("update professional_presentations
                        set title = '" . $post['TITLE'] . "',
                        institute = '" . $post['INSTITUTE'] . "',
                        date_presented = '" . $post['DATE_PRESENTED'] . "'
                         where ROWIDTOCHAR(ROWID) = '" . $ddi . "' and emp_id = '" . $post['EMP_ID'] . "' ");


        $presentation = DB::select(" select
                                   ROWIDTOCHAR(ROWID) as id, sno, title, institute, date_presented, emp_id
                                  from professional_presentations where emp_id = '" . $post['EMP_ID'] . "' ");

        $record = '';
        $ldate = '';


        foreach ($presentation as $key => $od):
            if ($od->date_presented != null) {
                $ldate = date('d-M-y', strtotime($od->date_presented));
            } else {
                $ldate = '';
            }

            $record .= "<tr>
                            <td id=\"accomplishmentsTitle_" . $key . "\" class=\"title\">" . $od->title . "</td>
                            <td id=\"accomplishmentsInstitute_" . $key . "\">" . $od->institute . "</td>
                            <td id=\"accomplishmentsDate_" . $key . "\">" . $ldate . "</td>
                            <td>
                                 <a href=\"javascript:\" onclick=\"editPresentation('" . $key . "', '" . $od->id . "');\">
                                    Edit
                                 </a>
                            </td>
                        </tr>";

        endforeach;
        return $record;
    }



    public function addQualificationEmp(Request $request)
    {
        $post['EMP_ID'] = $request->get('add_emp_qualification_emp_id');
        $post['INSTITUTE'] = $request->get('add_emp_qualification_institute');
        $post['PERIOD'] = $request->get('add_emp_qualification_period');
        $post['QUALIFICATION_ID'] = $request->get('add_emp_qualification');
        $post['SUB_ID'] = $request->get('add_emp_qualification_subject');
        $post['GPA_PERCENTAGE'] = $request->get('add_emp_qualification_gpa');
        $post['TOTAL_YEARS'] = $request->get('add_emp_qualification_total_year');
        $post['OTHER_SUB'] = $request->get('add_emp_qualification_other_subject');
        $post['CREATED_BY'] = $request->session()->get('userinfo')->emp_id;

        DB::table('employees_qualification_detail')->insert($post);

        $qualification_detail = DB::table('employees_qualification_detail')
            ->select('*')
            ->join('emp_qualification', 'employees_qualification_detail.qualification_id', '=', 'emp_qualification.qualification_id')
            ->join('emp_qualification_subject', 'employees_qualification_detail.sub_id', '=', 'emp_qualification_subject.sub_id')
            ->where('emp_id', '=', $post['EMP_ID'])
            ->get();

        $record = '';

        foreach ($qualification_detail as $qd):
            $record .= "<tr>
                            <td class=\"title\">" . $qd->qualification . "</td>
                            <td>" . $qd->sub_name . ' ' . $qd->other_sub . "</td>
                            <td>" . $qd->institute . "</td>
                            <td>" . $qd->period . "</td>
                            <td>" . $qd->total_years . "</td>
                            <td>" . $qd->gpa_percentage . "</td>
                        </tr>";
        endforeach;
        return $record;
    }


    public function addExperienceEmp(Request $request)
    {
        $post['EMP_ID'] = $request->get('add_emp_experience_emp_id');
        $post['INSTITUTE'] = $request->get('add_emp_experience_institute');
        $post['FROM_DATE'] = $request->get('add_emp_experience_from_date');
        $post['TO_DATE'] = $request->get('add_emp_experience_to_date');
        $post['NATURE_OF_WORK'] = $request->get('add_emp_experience_nature_of_work');
        $post['POSITION_HELD'] = $request->get('add_emp_experience_position_held');
        $post['REASON_FOR_LEAVING'] = $request->get('add_emp_experience_reason');
        $post['CREATED_BY'] = $request->session()->get('userinfo')->emp_id;

        DB::table('employees_experience_detail')->insert($post);

        $experience_detail = DB::table('employees_experience_detail')
            ->select('*')
            ->where('emp_id', '=', $post['EMP_ID'])
            ->get();

        $record = '';
        $ldate = '';

        foreach ($experience_detail as $ed):
            if ($ed->to_date != null) {
                $ldate = date('d-M-y', strtotime($ed->to_date));
            } else {
                $ldate = '';
            }
            $record .= "<tr>
                            <td class=\"title\">" . $ed->institute . "</td>
                            <td>" . date('d-M-y', strtotime($ed->from_date)) . "</td>
                            <td>" . $ldate . "</td>
                            <td>" . $ed->nature_of_work . "</td>
                            <td>" . $ed->position_held . "</td>
                        </tr>";
        endforeach;
        return $record;
    }

    public function addResearchEmp(Request $request)
    {
        $post['EMP_ID'] = $request->get('add_emp_research_emp_id');
        $post['TITLE'] = $request->get('add_emp_research_title');
        $post['MEDIUM_NAME'] = $request->get('add_emp_research_medium');
        $post['IL'] = $request->get('add_emp_research_il');
        $post['HEC_RECOGNIZED'] = $request->get('add_emp_research_hec');
        $post['IMPACT_FACTOR'] = $request->get('add_emp_research_factor');
        $post['PUBLISH_DATE'] = $request->get('add_emp_research_date');
        $post['AUTHOR_NUMBER'] = $request->get('add_emp_research_an');
        //$post['CREATED_BY'] = $request->session()->get('userinfo')->emp_id;

        DB::table('employees_research_detail')->insert($post);

        $research_detail = DB::table('employees_research_detail')
            ->select('*')
            ->where('emp_id', '=', $post['EMP_ID'])
            ->get();

        $record = '';
        $ldate = '';

        foreach ($research_detail as $rd):
            $record .= "<tr>
                            <td class=\"title\">" . $rd->title . "</td>
                            <td>" . $rd->medium_name . "</td>
                            <td>" . $rd->il . "</td>
                            <td>" . $rd->hec_recognized . "</td>
                            <td>" . $rd->impact_factor . "</td>
                            <td>" . date('d-M-y', strtotime($rd->publish_date)) . "</td>
                            <td>" . $rd->author_number . "</td>
                        </tr>";
        endforeach;
        return $record;
    }

    public function addAwardEmp(Request $request)
    {
        $post['EMP_ID'] = $request->get('add_emp_award_emp_id');
        $post['TITLE'] = $request->get('add_emp_award_title');
        $post['INSTITUTE'] = $request->get('add_emp_award_institute');
        $post['DATE_AWARDED'] = $request->get('add_emp_award_date');
        $post['VALID_TILL'] = $request->get('add_emp_award_valid');
        //$post['CREATED_BY'] = $request->session()->get('userinfo')->emp_id;

        DB::table('honors_award')->insert($post);

        $award_detail = DB::table('honors_award')
            ->select('*')
            ->where('emp_id', '=', $post['EMP_ID'])
            ->get();

        $record = '';
        $ldate = '';

        foreach ($award_detail as $ad):
            if ($ad->valid_till != null) {
                $ldate = date('d-M-y', strtotime($ad->valid_till));
            } else {
                $ldate = '';
            }
            $record .= "<tr>
                            <td class=\"title\">" . $ad->title . "</td>
                            <td>" . $ad->institute . "</td>
                            <td>" . date('d-M-y', strtotime($ad->date_awarded)) . "</td>
                            <td>" . $ldate . "</td>
                        </tr>";
        endforeach;
        return $record;
    }

    public function addAllowanceEmp(Request $request)
    {
        $post['EMP_ID'] = $request->get('add_emp_award_emp_id');
        $post['ISSUE_DATE'] = $request->get('add_emp_constant_date');
        $post['ALLOWANCE_ID'] = $request->get('add_emp_constant_allowance');
        $post['AMOUNT'] = $request->get('add_emp_constant_amount');
        $post['NET_AMOUNT'] = $request->get('add_emp_constant_amount');
        $post['GROSS_FLAG'] = 'N';

        DB::table('employees_allowance')->insert($post);

        $constant_allowance = DB::table('employees_allowance')
            ->select('*')
            ->join('emp_allowance', 'employees_allowance.allowance_id', '=', 'emp_allowance.allowance_id')
            ->where('employees_allowance.emp_id', '=', $post['EMP_ID'])
            ->where('emp_allowance.allowance_type', '=', 'Constant Allowances')
            ->get();

        $record = '';
        $ldate = '';

        foreach ($constant_allowance as $ad):
            if ($ad->per != null) {
                $per = $ad->per;
            } else {
                $per = '';
            }
            $record .= "<tr>
                            <td>" . $ad->allowance_name . "</td>
                            <td>" . date('d-M-y', strtotime($ad->issue_date)) . "</td>
                            <td>" . number_format($ad->amount, 2) . "</td>
                            <td>" . $per . "</td>
                            <td>" . number_format($ad->net_amount, 2) . "</td>
                            <td>
                                <a href='javascript:' onclick='deleteAllowance('" . $post['EMP_ID'] . "', '" . $post['ALLOWANCE_ID'] . "');'>Delete</a>
                            </td>
                        </tr>";
        endforeach;
        return $record;
    }

    public function deleteEmpAllowance(Request $request)
    {
        $empId = $request->get('empId');
        $aId = $request->get('aId');

        DB::table('employees_allowance')
            ->where('allowance_id', '=', $aId)
            ->where('emp_id', '=', $empId)
            ->delete();
    }

    public function addEmpDeduction(Request $request)
    {
        $post['EMP_ID'] = $request->get('add_emp_award_emp_id');
        $post['DEDUCTION_ID'] = $request->get('add_emp_deduction');
        $post['PER'] = $request->get('add_emp_deduction_per');
        //$post['NET_AMOUNT'] = $request->get('add_emp_deduction_amount');
        $post['GROSS_FLAG'] = 'Y';
        $net_amount = floatval(str_replace(',', '', $request->get('add_emp_deduction_amount')));
        $percentage = floatval(str_replace('%', '', $post['PER']));

        $ded_amount = $net_amount / 100 * $percentage;

        $post['NET_AMOUNT'] = $ded_amount;

        //dd($ded_amount, $request);

        DB::table('employees_deduction')->insert($post);

        $deduction = DB::table('employees_deduction')
            ->select('*')
            ->join('emp_deduction', 'employees_deduction.deduction_id', '=', 'emp_deduction.deduction_id')
            ->where('employees_deduction.emp_id', '=', $post['EMP_ID'])
            ->where('emp_deduction.deduction_type', '=', 'Fixed')
            ->get();

        $record = '';
        $ldate = '';

        foreach ($deduction as $ad):
            if ($ad->per != null) {
                $per = $ad->per;
            } else {
                $per = '';
            }
            $record .= "<tr>
                            <td>" . $ad->deduction_name . "</td>
                            <td>" . number_format($ad->amount, 2) . "</td>
                            <td>" . $per . "</td>
                            <td>" . number_format($ad->net_amount, 2) . "</td>
                            <td>
                                <a href='javascript:' onclick='deleteDeduction('" . $post['EMP_ID'] . "', '" . $post['DEDUCTION_ID'] . "');'>Delete</a>
                            </td>
                        </tr>";
        endforeach;
        return $record;
    }

    public function deleteEmpDeduction(Request $request)
    {
        $empId = $request->get('empId');
        $dId = $request->get('dId');

        DB::table('employees_deduction')
            ->where('deduction_id', '=', $dId)
            ->where('emp_id', '=', $empId)
            ->delete();
    }


    public function deleteEmpOtherDesignation(Request $request)
    {
        $empId = $request->get('empId');
        $desigId = $request->get('desigId');

        DB::table('employees_other_designation')
            ->where('designation_id', '=', $desigId)
            ->where('emp_id', '=', $empId)
            ->delete();
    }

    public function addDependentEmp(Request $request)
    {
        $post['EMP_ID'] = $request->get('add_emp_dependent_emp_id');
        $post['DEPENDENT_NAME'] = $request->get('add_emp_dependent_name');
        $post['DEPENDENT_DOB'] = $request->get('add_emp_dependent_dob');
        $post['DEPENDENT_GENDER'] = $request->get('add_emp_dependent_gender');
        $post['DEPENDENT_RELATION'] = $request->get('add_emp_dependent_relation');

        DB::table('emp_dependent')->insert($post);

        $emp_dependent = DB::table('emp_dependent')
            ->select('*')
            ->where('emp_id', '=', $post['EMP_ID'])
            ->get();

        $record = '';
        foreach ($emp_dependent as $ed):
            $record .= "<tr>
                            <td>" . $ed->dependent_name . "</td>
                            <td>" . date('d-M-y', strtotime($ed->dependent_dob)) . "</td>
                            <td>" . $ed->dependent_gender . "</td>
                            <td>" . $ed->dependent_relation . "</td>
                        </tr>";
        endforeach;
        return $record;
    }

    public function addVaccineEmp(Request $request)
    {
        $post['EMP_ID'] = $request->get('add_emp_dose_emp_id');
        $post['EMP_DOSE_NO'] = $request->get('add_emp_dose');
        $post['EMP_DOSE_NAME'] = $request->get('add_emp_dose_name');
        $post['EMP_DOSE_DATE'] = $request->get('add_emp_dose_date');

        DB::table('emp_vaccination')->insert($post);

        $emp_vaccination = DB::table('emp_vaccination')
            ->select('*')
            ->where('emp_id', '=', $post['EMP_ID'])
            ->get();

        $record = '';
        foreach ($emp_vaccination as $ev):
            $record .= "<tr>
                            <td>" . $ev->emp_dose_no . "</td>
                            <td>" . $ev->emp_dose_name . "</td>
                            <td>" . date('d-M-y', strtotime($ev->emp_dose_date)) . "</td>
                        </tr>";
        endforeach;
        return $record;
    }

    public function getEmpInstitute(Request $request)
    {
        $faculty_id = $request->get('faculty_id');

        $faculty_institute = DB::table('faculty_institutes')
            ->select('*')
            ->where('faculty_id', '=', $faculty_id)
            ->orderBy('institute_name', 'ASC')
            ->get();

        $record = '';
        $record .= '<option value="">--- Choose ---</option>';
        foreach ($faculty_institute as $fi):
            $record .= '<option value="' . $fi->institute_id . '">' . $fi->institute_name . '</option>';
        endforeach;


        $programs = DB::select("select department_name,department_id
                    from departments
                    where faculty_id='$faculty_id'
                    order by 1");

        $pro = '<option value="">Choose a Dept</option>';
        foreach ($programs as $p) {
            $pro .= '<option value="' . $p->department_id . '">' . $p->department_name . '</option>';
        }


        return array($record, $pro);
    }


    public function tcEmpProfile(Request $request)
    {

        $emp_id = $request->get('emp_id');

        $emp = DB::table('employees')
            ->select('*')
            ->join('faculties', 'employees.faculty_id', '=', 'faculties.faculty_id')
            ->join('departments', 'employees.department_id', '=', 'departments.department_id')
            ->leftJoin('emp_designation', 'employees.designation_id', '=', 'emp_designation.designation_id')
            ->where('EMP_ID', '=', $emp_id)
            ->first();

        $other_designation = DB::table('employees_other_designation')
            ->select('*')
            ->join('emp_designation', 'employees_other_designation.designation_id', '=', 'emp_designation.designation_id')
            ->join('projects', 'employees_other_designation.project_id', '=', 'projects.project_id')
            ->join('faculties', 'employees_other_designation.faculty_id', '=', 'faculties.faculty_id')
            ->join('departments', 'employees_other_designation.department_id', '=', 'departments.department_id')
            ->where('emp_id', '=', $emp_id)
            ->get();

        $qualification_detail = DB::table('employees_qualification_detail')
            ->select('*')
            ->join('emp_qualification', 'employees_qualification_detail.qualification_id', '=', 'emp_qualification.qualification_id')
            ->join('emp_qualification_subject', 'employees_qualification_detail.sub_id', '=', 'emp_qualification_subject.sub_id')
            ->where('emp_id', '=', $emp_id)
            ->get();

        $experience_detail = DB::table('employees_experience_detail')
            ->select('*')
            ->where('emp_id', '=', $emp_id)
            ->get();

        $research_detail = DB::table('employees_research_detail')
            ->select('*')
            ->where('emp_id', '=', $emp_id)
            ->get();

        // $award_detail = DB::table('honors_award')
        //     ->select('*')
        //     ->where('emp_id','=',$user_id)
        //     ->get();


        //dd($emp);

        // set document information
        PDF::SetAuthor('HAMDARD UNIVERSITY');
        PDF::SetTitle($emp->emp_name . ' Profile');
        PDF::SetSubject('Employee Profile');
        PDF::SetKeywords('TCPDF, PDF, example, test, guide');

        // remove default header/footer
        PDF::setPrintHeader(false);
        PDF::setPrintFooter(false);

        // set default monospaced font
        // PDF::SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

        // set margins
        PDF::SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);

        // set auto page breaks
        PDF::SetAutoPageBreak(FALSE, PDF_MARGIN_BOTTOM);

        // set image scale factor
        PDF::setImageScale(PDF_IMAGE_SCALE_RATIO);

        // ---------------------------------------------------------

        // set font
        //PDF::SetFont('times', 20);

        // add a page
        PDF::AddPage();

        // set some text to print

        //$image = url("/public/hr_emp_official_image/1002590.jpg");
        //$image = url("/public/hr_emp_official_image/".$emp->emp_id.".jpg");


        $image = public_path("/hr_emp_official_image/avatar.png");



        /*if( file_exists($image) ){
            $image = url("/public/hr_emp_official_image/".$emp->emp_id.".jpg");
        } else {
            $image = url("/public/hr_emp_official_image/avatar.png");
        }*/

        $img_base64_encoded = 'data:image/png;base64,' . base64_encode(file_get_contents($image));
        $imageContent = file_get_contents($img_base64_encoded);
        $path = tempnam(sys_get_temp_dir(), 'prefix');

        file_put_contents($path, $imageContent);


        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(2, 3, "Emp No: HU/EP/" . $emp->emp_id);
        PDF::Text(2, 8, "Date: " . date('d-M-y'));

        $logo = public_path("/assets/images/hu_emp_profile.jpg");

        PDF::Image($logo, 45, 1, 15, 15, 'JPG', '', 'T', false, 0, '', false, false, 0, false, false, false);

        // get the current page break margin
        $bMargin = PDF::getBreakMargin();

        $auto_page_break = PDF::getAutoPageBreak();

        PDF::SetAutoPageBreak(false, 0);


        $img_file = public_path("/assets/images/logo-hu-20.jpg");

        //PDF::Image($img_file, 25, 70, 150, 150, 'PNG', '', 'T', false, 300, '', false, false, 0);
        PDF::Image($img_file, 18, 90, 170, 170, '', '', 'T', false, 0, '', false, false, 0, false, false, false);

        PDF::SetAutoPageBreak($auto_page_break, $bMargin);

        PDF::setPageMark();

        //PDF::Rect(0, 0, PDF::getPageWidth(),    PDF::getPageHeight(), 'DF', "",  array(220, 220, 200));
        PDF::Rect(0, 28, PDF::getPageWidth(), 49, 'DF', "", array(209, 226, 216));

        PDF::SetFont('helvetica', 'B', 23);
        PDF::Text(58, 3, "HAMDARD UNIVERSITY");

        // PDF::setCellHeightRatio(0.1);
        PDF::SetFont('helvetica', '', 19);
        PDF::Text(73, 11, "In Pursuit of Excellence");


        PDF::SetFont('helvetica', '', 12);
        //PDF::line(85,25,125,25);
        PDF::Text(88, 20, "Employee Profile");


        $style7 = array('width' => 0.2, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(229, 229, 229));
        PDF::line(0, 28, 210, 28, $style7);

        PDF::SetFont('helvetica', 'B', 20);
        PDF::Text(5, 30, $emp->emp_name);

        if ($emp->designation != '') {
            PDF::SetFont('helvetica', 'R', 12);
            PDF::Text(5, 39, $emp->designation);
        } else {
            PDF::SetFont('helvetica', 'R', 12);
            PDF::Text(5, 39, "Designation");
        }

        PDF::SetFont('helvetica', 'R', 11);
        PDF::Text(5, 44, "Born on " . date('d-M-y', strtotime($emp->dob)));

        //        PDF::SetFont('helvetica','I', 10);
        //        PDF::Text(12, 48, "(Verified ".$emp->emp_status.")");

        $cell = public_path("/assets/images/phone-icn.jpg");


        PDF::Image($cell, 5, 54, 5, 5, '', '', 'T', false, 0, '', false, false, 0, false, false, false);

        PDF::SetFont('helvetica', 'R', 12);
        PDF::Text(10, 54, $emp->cell_no . ", ");

        PDF::SetFont('helvetica', 'R', 12);
        PDF::Text(40, 54, $emp->house_phone_no);

        $mail = public_path("/assets/images/mail-icn.jpg");

        PDF::Image($mail, 5, 60, 5, 5, '', '', 'T', false, 0, '', false, false, 0, false, false, false);

        PDF::SetFont('helvetica', 'R', 12);
        PDF::Text(10, 60, $emp->official_email);

        $locationIcon = public_path("/assets/images/location-icn.jpg");


        PDF::Image($locationIcon, 5, 66, 5, 5, '', '', 'T', false, 0, '', false, false, 0, false, false, false);

        PDF::SetFont('helvetica', 'R', 12);
        PDF::MultiCell(200, 65, $emp->current_address, 0, 'L', 0, 1, 10, 66, true, 0, false, true, 0);
        PDF::Ln(4);

        PDF::StartTransform();
        // set clipping mask
        PDF::StarPolygon(180, 37, 22, 90, 3, 0, 1, 'CNZ');
        PDF::Image($image, 158, 15, 44, 44, 'JPG', '', '', true, 72);
        PDF::StopTransform();

        $verifiedIcon = public_path("/assets/images/verified.jpg");


        //PDF::Image($verifiedIcon, 5, 66, 5, 5, '', '', 'T', false, 0, '', false, false, 0, false, false, false);

        PDF::StartTransform();
        // set clipping mask
        //        PDF::StarPolygon(140, 50, 13, 80, 3, 0, 1, 'CNZ');
        //        PDF::Image($verifiedIcon, 125, 35, 30, 30, 'JPG', '', '', true, 72);
        //        PDF::StopTransform();

        $style7 = array('width' => 0.2, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(229, 229, 229));
        PDF::line(0, 77, 210, 77, $style7);

        PDF::SetFont('helvetica', 'B', 15);
        PDF::Text(5, 85, "Faculty");

        /*$style7 = array('width' => 0.2, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0,0,0));
        PDF::line(6,92,24,92,$style7);*/

        PDF::SetFont('helvetica', 'R', 10);
        //PDF::Text(5, 93, $emp->faculty);
        PDF::MultiCell(55, 6, $emp->faculty, 0, 'L', 0, 1, 5, 93, true);

        PDF::SetFont('helvetica', 'B', 15);
        PDF::MultiCell(55, 85, "Department", 0, 'C', 0, 1, 83, 85, true);
        //PDF::Text(90, 85, "Department");

        //        $style8 = array('width' => 0.2, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0,0,0));
        //        PDF::line(90,100,24,100,$style8);

        PDF::SetFont('helvetica', 'R', 10);
        PDF::MultiCell(55, 6, $emp->department_name, 0, 'C', 0, 1, 83, 93, true);
        PDF::Ln(4);

        PDF::SetFont('helvetica', 'B', 15);
        PDF::Text(170, 85, "Gross Pay");

        PDF::SetFont('helvetica', 'R', 15);
        PDF::Text(175, 91, isset($emp->gross_salary) ? $emp->gross_salary : 0);

        $designation = '';
        $designationN = '';

        $designation = '<table border="1" cellpadding="3">
<tr>
<td colspan="7" style="font-size: 18px; font-weight: bold;">Designation History</td>
</tr>
    <tr style="font-size: 10px;">
     <td><strong>Designation</strong></td>
      <td><strong>Campus</strong></td>
      <td><strong>Faculty</strong></td>
      <td><strong>Joining Date</strong></td>
      <td><strong>Pay Scale</strong></td>
      <td><strong>Initial Status</strong></td>
      <td><strong>Current Status</strong></td>
      </tr>';
        $i = 0;
        foreach ($other_designation as $od) {
            $designationN = $i + 20;
            $designation .= '<tr style="font-size: 10px;">
                                <td>' . $od->designation . '</td>
                                <td>' . $od->project . '</td>
                                <td>' . $od->faculty . '</td>
                                <td>' . date('d-M-y', strtotime($od->joining_date)) . '</td>
                                <td>' . $od->payscale . '</td>
                                <td>' . $od->initial_status . '</td>
                                <td>' . $od->current_status . '</td>
                            </tr>';
            $i++;
        }

        $designation .= '</table>';

        if ($designationN > 3) {
            $designationNum = 140 + $designationN;
        } else {
            $designationNum = 140;
        }


        // print a block of text using Write()
        //PDF::Write(5, $payslip, '', 0, 'C', true, 0, false, false, 0);
        //PDF::writeHTML($payslip, true, false, false, false, '');
        //PDF::SetXY(60, 85);
        //PDF::writeHTML($payslip, true, false, false, false, '');
        PDF::writeHTMLCell(200, 85, 5, 110, $designation, 0, 0, 0, true, '', true);
        //PDF::writeHTMLCell($w, $h, $x, $y, $html='', $border=0, $ln=0, $fill=0, $reseth=true, $align='', $autopadding=true)

        $qualification = '';
        $qualificationN = '';

        $qualification = '<table border="1" cellpadding="3">
                            <tr>
                            <td colspan="6" style="font-size: 18px; font-weight: bold;">Qualification Detail</td>
                            </tr>
                                <tr style="font-size: 10px;">
                                <td><strong>Qualification</strong></td>
                                <td><strong>Subject</strong></td>
                                <td><strong>Institute</strong></td>
                                <td><strong>Period In Year</strong></td>
                                <td><strong>Total Years</strong></td>
                                <td><strong>GPA Per</strong></td>
                                </tr>';
        $q = 0;
        foreach ($qualification_detail as $qd) {
            $qualificationN = $q + 20;
            $qualification .= '<tr style="font-size: 10px;">
                                <td>' . $qd->qualification . '</td>
                                <td>' . $qd->sub_name . ' ' . $qd->other_sub . '</td>
                                <td>' . $qd->institute . '</td>
                                <td>' . $qd->period . '</td>
                                <td>' . $qd->total_years . '</td>
                                <td>' . $qd->gpa_percentage . '</td>
                                </tr>';
            $q++;
        }

        $qualification .= '</table>';

        if ($qualificationN > 3) {
            $qualificationNum = 300 + $qualificationN;
        } else {
            $qualificationNum = 200;
        }


        PDF::writeHTMLCell(200, 85, 5, $designationNum, $qualification, 0, 0, 0, true, '', true);
        //PDF::writeHTMLCell($w, $h, $x, $y, $html='', $border=0, $ln=0, $fill=0, $reseth=true, $align='', $autopadding=true)


        PDF::SetFont('helvetica', 'R', 10);
        PDF::MultiCell(200, 65, "Note: This is a system generated employee's profile, for internal use only in Hamdard University", 0, 'C', 0, 1, 10, 280, true, 0, false, true, 0);


        PDF::AddPage();

        // get the current page break margin
        $bMargin = PDF::getBreakMargin();

        $auto_page_break = PDF::getAutoPageBreak();

        PDF::SetAutoPageBreak(false, 0);

        $img_file = public_path("/assets/images/logo-hu-20.jpg");


        PDF::Image($img_file, 25, 70, 150, 150, '', '', 'T', false, 0, '', false, false, 0, false, false, false);

        PDF::SetAutoPageBreak($auto_page_break, $bMargin);

        PDF::setPageMark();


        $experience = '';
        $experienceN = '';

        $experience = '<table border="1" cellpadding="3">
<tr>
<td colspan="5" style="font-size: 18px; font-weight: bold;">Experience Detail</td>
</tr>
    <tr style="font-size: 10px;">
    <td><strong>From Date</strong></td>
    <td><strong>To Date</strong></td>
    <td><strong>Institute</strong></td>
    <td><strong>Nature of Work</strong></td>
    <td><strong>Position held</strong></td>
      </tr>';

        $e = 0;
        foreach ($experience_detail as $ed) {
            if ($ed->to_date != null) {
                $to_date = date('d-M-y', strtotime($ed->to_date));
            } else {

                $to_date = date('d-M-y');
                //dd($to_date);
            }


            $experienceN = $e + 20;
            $experience .= '<tr style="font-size: 10px;">
                                <td>' . $ed->institute . '</td>
                                <td>' . date('d-M-y', strtotime($ed->from_date)) . '</td>
                                <td>' . $to_date . '</td>
                                <td>' . $ed->nature_of_work . '</td>
                                <td>' . $ed->position_held . '</td>
                                </tr>';
            $e++;
        }

        $experience .= '</table>';

        if ($experienceN > 3) {
            $experienceNum = 250 + $experienceN;
        } else {
            $experienceNum = 250;
        }


        PDF::writeHTMLCell(200, 85, 5, 10, $experience, 0, 0, 0, true, '', true);
        //PDF::writeHTMLCell($w, $h, $x, $y, $html='', $border=0, $ln=0, $fill=0, $reseth=true, $align='', $autopadding=true)
        PDF::SetFont('helvetica', 'R', 10);
        PDF::MultiCell(200, 65, "Note: This is a system generated employee's profile, for internal use only in Hamdard University", 0, 'C', 0, 1, 10, 280, true, 0, false, true, 0);



        PDF::AddPage();
        $research = '';
        $researchN = '';

        $research = '<table border="1" cellpadding="3">
<tr>
<td colspan="4" style="font-size: 18px; font-weight: bold;">Research & Publications</td>
</tr>
    <tr style="font-size: 10px;">
     <td><strong>Title</strong></td>
      <td><strong>Medium / Journal</strong></td>
      <td><strong>Impact Factor</strong></td>
      <td><strong>Publish Date</strong></td>
      </tr>';

        $r = 0;
        foreach ($research_detail as $rd) {
            $experienceN = $r + 20;
            $research .= '<tr style="font-size: 10px;">
                            <td>' . $rd->title . '</td>
                            <td>' . $rd->medium_name . '</td>
                            <td>' . $rd->impact_factor . '</td>
                            <td>' . date('d-M-y', strtotime($rd->publish_date)) . '</td>
                            </tr>';
            $r++;
        }

        $research .= '</table>';


        PDF::writeHTMLCell(200, 85, 5, 10, $research, 0, 0, 0, true, '', true);
        //PDF::writeHTMLCell($w, $h, $x, $y, $html='', $border=0, $ln=0, $fill=0, $reseth=true, $align='', $autopadding=true)


        PDF::SetFont('helvetica', 'R', 10);
        PDF::MultiCell(200, 65, "Note: This is a system generated employee's profile, for internal use only in Hamdard University", 0, 'C', 0, 1, 10, 280, true, 0, false, true, 0);



        // ---------------------------------------------------------

        //Close and output PDF document
        PDF::Output('HU-employee-profile.pdf', 'I');

        //============================================================+
        // END OF FILE
        //============================================================+


    }


    public function EmpBreakdownProfile(Request $request)
    {

        $emp_id = $request->get('emp_id');

        $emp = DB::table('employees')
            ->select('*')
            ->join('faculties', 'employees.faculty_id', '=', 'faculties.faculty_id')
            ->join('departments', 'employees.department_id', '=', 'departments.department_id')
            ->join('name_title', 'employees.name_title_id', '=', 'name_title.name_title_id')
            ->leftJoin('blood_groups', 'employees.blood_group_id', '=', 'blood_groups.blood_group_id')
            ->leftJoin('province', 'employees.province_id', '=', 'province.province_id')
            ->leftJoin('city', 'employees.city_id', '=', 'city.city_id')
            ->leftJoin('emp_designation', 'employees.designation_id', '=', 'emp_designation.designation_id')
            ->where('EMP_ID', '=', $emp_id)
            ->first();

        if ($emp->grade == '') {
            $emp->grade = 1;
        } else {
            $emp->grade = $emp->grade;
        }

        if ($emp->payscale == '') {
            $emp->payscale = 1;
        } else {
            $emp->payscale = $emp->payscale;
        }


        $other_designation = DB::table('employees_other_designation')
            ->select('*')
            ->join('emp_designation', 'employees_other_designation.designation_id', '=', 'emp_designation.designation_id')
            ->join('projects', 'employees_other_designation.project_id', '=', 'projects.project_id')
            ->join('faculties', 'employees_other_designation.faculty_id', '=', 'faculties.faculty_id')
            ->join('departments', 'employees_other_designation.department_id', '=', 'departments.department_id')
            ->where('emp_id', '=', $emp_id)
            ->get();

        $qualification_detail = DB::table('employees_qualification_detail')
            ->select('*')
            ->join('emp_qualification', 'employees_qualification_detail.qualification_id', '=', 'emp_qualification.qualification_id')
            ->join('emp_qualification_subject', 'employees_qualification_detail.sub_id', '=', 'emp_qualification_subject.sub_id')
            ->where('emp_id', '=', $emp_id)
            ->get();

        //SALARY DETAILS
        $salary = DB::table('grade_basic_salary')
            ->select('*')
            ->where('grade', '=', $emp->grade)
            ->where('payscale', '=', $emp->payscale)
            ->where('job_type', '=', $emp->category)
            ->where('project_id', '=', $emp->project_id)
            ->first();


        $salary_allowance = DB::table('grade_allowances')
            ->select('*')
            ->join('emp_allowance', 'grade_allowances.allowance_id', '=', 'emp_allowance.allowance_id')
            ->where('grade_allowances.grade', '=', $emp->grade)
            ->where('grade_allowances.job_type', '=', $emp->category)
            ->where('grade_allowances.project_id', '=', $emp->project_id)
            ->where('emp_allowance.allowance_name', '!=', "PHD")
            ->get();

        $salary_allowance_phd = DB::table('grade_allowances')
            ->select('*')
            ->join('emp_allowance', 'grade_allowances.allowance_id', '=', 'emp_allowance.allowance_id')
            ->where('grade_allowances.grade', '=', $emp->grade)
            ->where('grade_allowances.job_type', '=', $emp->category)
            ->where('grade_allowances.project_id', '=', $emp->project_id)
            ->where('emp_allowance.allowance_name', '=', "PHD")
            ->first();

        $constant_allowance = DB::table('employees_allowance')
            ->select('*')
            ->join('emp_allowance', 'employees_allowance.allowance_id', '=', 'emp_allowance.allowance_id')
            ->where('employees_allowance.emp_id', '=', $emp_id)
            ->where('emp_allowance.allowance_type', '=', 'Constant Allowances')
            ->get();

        $cAllowanceTotal = 0;
        foreach ($constant_allowance as $ca) {
            $cAllowanceTotal += $ca->amount;
        }

        $deduction = DB::table('employees_deduction')
            ->select('*')
            ->join('emp_deduction', 'employees_deduction.deduction_id', '=', 'emp_deduction.deduction_id')
            ->where('employees_deduction.emp_id', '=', $emp_id)
            ->where('emp_deduction.deduction_type', '=', 'Fixed')
            ->get();

        $deductionTotal = 0;
        foreach ($deduction as $deduct) {
            $deductionTotal += $deduct->net_amount;
        }

        $emp_allowance = DB::table('emp_allowance')
            ->select('*')
            ->where('allowance_type', '=', 'Constant Allowances')
            ->get();

        $totalSalary = 0;
        $perAmount = 0;
        foreach ($salary_allowance as $sa) {

            if ($sa->amount == null) {
                $perAmount += isset($salary->basic_salary) ? $salary->basic_salary : 0.00 / 100 * $sa->per;
                $totalSalary += $sa->amount + $perAmount;
            } else {
                $totalSalary += $sa->amount;
            }
        }
        //SALARY DETAILS


        // set document information
        PDF::SetAuthor('HAMDARD UNIVERSITY');
        PDF::SetTitle($emp->emp_name . ' Profile');
        PDF::SetSubject('Employee Profile');
        PDF::SetKeywords('TCPDF, PDF, example, test, guide');

        // remove default header/footer
        PDF::setPrintHeader(false);
        PDF::setPrintFooter(false);

        // set default monospaced font
        // PDF::SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

        // set margins
        PDF::SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);

        // set auto page breaks
        PDF::SetAutoPageBreak(FALSE, PDF_MARGIN_BOTTOM);

        // set image scale factor
        PDF::setImageScale(PDF_IMAGE_SCALE_RATIO);

        // ---------------------------------------------------------

        // set font
        //PDF::SetFont('times', 20);

        // add a page
        PDF::AddPage();

        // set some text to print

        //$image = url("/public/hr_emp_official_image/1002590.jpg");
        //$image = url("/public/hr_emp_official_image/".$emp->emp_id.".jpg");


        $image = public_path("/hr_emp_official_image/avatar.png");


        /* $img_base64_encoded = 'data:image/png;base64,' . base64_encode(file_get_contents($image));
        $imageContent = file_get_contents($img_base64_encoded);
        $path = tempnam(sys_get_temp_dir(), 'prefix');

        file_put_contents($path, $imageContent);*/

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(2, 3, "Emp No: HU/SPR/" . $emp->emp_id);
        PDF::Text(2, 8, "Date: " . date('d-M-y'));


        $logo = public_path("/assets/images/hu_emp_profile.jpg");


        PDF::Image($logo, 45, 1, 15, 15, 'JPG', '', 'T', false, 0, '', false, false, 0, false, false, false);

        // get the current page break margin
        $bMargin = PDF::getBreakMargin();

        $auto_page_break = PDF::getAutoPageBreak();

        PDF::SetAutoPageBreak(false, 0);


        $img_file = public_path("/assets/images/logo-hu-20.jpg");

        //PDF::Image($img_file, 25, 70, 150, 150, 'PNG', '', 'T', false, 300, '', false, false, 0);
        PDF::Image($img_file, 18, 90, 170, 170, '', '', 'T', false, 0, '', false, false, 0, false, false, false);

        PDF::SetAutoPageBreak($auto_page_break, $bMargin);

        PDF::setPageMark();

        //PDF::Rect(0, 0, PDF::getPageWidth(),    PDF::getPageHeight(), 'DF', "",  array(220, 220, 200));
        PDF::Rect(0, 28, PDF::getPageWidth(), 49, 'DF', "", array(209, 226, 216));

        PDF::SetFont('helvetica', 'B', 23);
        PDF::Text(58, 3, "HAMDARD UNIVERSITY");

        // PDF::setCellHeightRatio(0.1);
        PDF::SetFont('helvetica', '', 19);
        PDF::Text(73, 11, "In Pursuit of Excellence");


        PDF::SetFont('helvetica', '', 12);
        //PDF::line(85,25,125,25);
        PDF::Text(80, 20, "Salary Processing Report");


        $style7 = array('width' => 0.2, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(229, 229, 229));
        PDF::line(0, 28, 210, 28, $style7);

        PDF::SetFont('helvetica', 'B', 20);
        PDF::Text(5, 30, $emp->name_title . $emp->emp_name . "- (" . $emp->emp_id . ")");

        if ($emp->designation != '') {
            PDF::SetFont('helvetica', 'R', 12);
            PDF::Text(5, 39, $emp->designation);
        } else {
            PDF::SetFont('helvetica', 'R', 12);
            PDF::Text(5, 39, "Designation");
        }

        PDF::SetFont('helvetica', 'R', 11);
        PDF::Text(5, 44, "DOB : " . date('d-M-y', strtotime($emp->dob)));


        $cell = public_path("/assets/images/phone-icn.jpg");


        PDF::Image($cell, 5, 54, 5, 5, '', '', 'T', false, 0, '', false, false, 0, false, false, false);

        PDF::SetFont('helvetica', 'R', 12);
        PDF::Text(10, 54, $emp->cell_no . ", ");

        PDF::SetFont('helvetica', 'R', 12);
        PDF::Text(40, 54, $emp->house_phone_no);


        $mail = public_path("/assets/images/mail-icn.jpg");

        PDF::Image($mail, 5, 60, 5, 5, '', '', 'T', false, 0, '', false, false, 0, false, false, false);

        PDF::SetFont('helvetica', 'R', 12);
        PDF::Text(10, 60, $emp->official_email);

        $locationIcon = public_path("/assets/images/location-icn.jpg");

        PDF::Image($locationIcon, 5, 66, 5, 5, '', '', 'T', false, 0, '', false, false, 0, false, false, false);

        PDF::SetFont('helvetica', 'R', 12);
        PDF::MultiCell(200, 65, $emp->current_address, 0, 'L', 0, 1, 10, 66, true, 0, false, true, 0);
        PDF::Ln(4);

        /*PDF::StartTransform();
        // set clipping mask
        PDF::StarPolygon(180, 37, 22, 90, 3, 0, 1, 'CNZ');
        PDF::Image($image, 158, 15, 44, 44, 'JPG', '', '', true, 72);
        PDF::StopTransform();*/


        $verifiedIcon = public_path("/assets/images/verified.jpg");


        //PDF::Image($verifiedIcon, 5, 66, 5, 5, '', '', 'T', false, 0, '', false, false, 0, false, false, false);

        PDF::StartTransform();
        // set clipping mask
        //        PDF::StarPolygon(140, 50, 13, 80, 3, 0, 1, 'CNZ');
        //        PDF::Image($verifiedIcon, 125, 35, 30, 30, 'JPG', '', '', true, 72);
        //        PDF::StopTransform();

        $style7 = array('width' => 0.2, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(229, 229, 229));
        PDF::line(0, 77, 210, 77, $style7);

        PDF::SetFont('helvetica', 'B', 15);
        PDF::Text(5, 78, "Father Name");

        PDF::SetFont('helvetica', 'R', 10);
        //PDF::Text(5, 93, $emp->faculty);
        PDF::MultiCell(55, 5, $emp->father_name, 0, 'L', 0, 1, 5, 86, true);

        PDF::SetFont('helvetica', 'B', 15);
        PDF::MultiCell(55, 78, "CNIC", 0, 'C', 0, 1, 50, 79, true);

        PDF::SetFont('helvetica', 'R', 10);
        PDF::MultiCell(55, 6, $emp->nic, 0, 'C', 0, 1, 53, 86, true);
        PDF::Ln(4);

        PDF::SetFont('helvetica', 'B', 15);
        PDF::Text(105, 78, "CNIC Expiry Date");

        PDF::SetFont('helvetica', 'R', 10);
        PDF::Text(115, 86, date('d-M-y', strtotime($emp->nic_expiry_date)));

        PDF::SetFont('helvetica', 'B', 15);
        PDF::Text(160, 78, "Machine ID");

        PDF::SetFont('helvetica', 'R', 10);
        PDF::Text(165, 85, $emp->machine_id);
        //PDF::Text(170, 85, isset($emp->gross_salary)?$emp->gross_salary:0);

        $style7 = array('width' => 0.2, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
        PDF::line(0, 91, 210, 91, $style7);

        PDF::SetFont('helvetica', 'B', 15);
        PDF::Text(5, 91, "Faculty");

        PDF::SetFont('helvetica', 'R', 10);
        //PDF::Text(5, 93, $emp->faculty);
        PDF::MultiCell(70, 9, $emp->faculty, 0, 'L', 0, 1, 5, 98, true);

        PDF::SetFont('helvetica', 'B', 15);
        PDF::MultiCell(55, 101, "Department", 0, 'C', 0, 1, 83, 92, true);
        //PDF::Text(90, 85, "Department");

        PDF::SetFont('helvetica', 'R', 10);
        PDF::MultiCell(55, 6, $emp->department_name, 0, 'C', 0, 1, 83, 99, true);
        PDF::Ln(4);

        PDF::SetFont('helvetica', 'B', 15);
        PDF::Text(137, 92, "Religion");

        PDF::SetFont('helvetica', 'R', 10);
        //PDF::Text(5, 93, $emp->faculty);
        PDF::MultiCell(70, 9, $emp->religion, 0, 'L', 0, 1, 142, 99, true);

        PDF::SetFont('helvetica', 'B', 15);
        PDF::MultiCell(55, 121, "Marital Status", 0, 'C', 0, 1, 155, 92, true);

        PDF::SetFont('helvetica', 'R', 10);
        PDF::MultiCell(55, 6, $emp->marital_status, 0, 'C', 0, 1, 155, 99, true);
        PDF::Ln(4);

        $style7 = array('width' => 0.2, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
        PDF::line(0, 108, 210, 108, $style7);

        PDF::SetFont('helvetica', 'B', 15);
        PDF::Text(5, 109, "Blood Group");

        PDF::SetFont('helvetica', 'R', 10);
        PDF::Text(17, 115, $emp->blood_group);

        PDF::SetFont('helvetica', 'B', 15);
        PDF::Text(43, 109, "Province");

        PDF::SetFont('helvetica', 'R', 10);
        PDF::MultiCell(105, 135, $emp->province, 0, 'L', 0, 1, 48, 115, true);

        PDF::SetFont('helvetica', 'B', 15);
        PDF::MultiCell(55, 138, "City", 0, 'C', 0, 1, 53, 109, true);

        PDF::SetFont('helvetica', 'R', 10);
        PDF::MultiCell(55, 6, $emp->city, 0, 'C', 0, 1, 53, 115, true);
        PDF::Ln(4);

        PDF::SetFont('helvetica', 'B', 15);
        PDF::MultiCell(55, 138, "City", 0, 'C', 0, 1, 53, 109, true);

        PDF::SetFont('helvetica', 'R', 10);
        PDF::MultiCell(55, 6, $emp->city, 0, 'C', 0, 1, 53, 115, true);
        PDF::Ln(4);

        $style7 = array('width' => 0.2, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
        PDF::line(0, 122, 210, 122, $style7);

        PDF::SetFont('helvetica', 'B', 15);
        PDF::MultiCell(23, 5, "PF Type", 0, 'C', 0, 1, 5, 123, true);

        PDF::SetFont('helvetica', 'R', 10);
        PDF::MultiCell(35, 6, $emp->pf_type, 0, 'C', 0, 1, 1, 130, true);
        PDF::Ln(4);

        PDF::SetFont('helvetica', 'B', 15);
        PDF::MultiCell(55, 5, "Transport Facility", 0, 'C', 0, 1, 25, 123, true);

        PDF::SetFont('helvetica', 'R', 10);
        PDF::MultiCell(25, 138, $emp->transport_facility, 0, 'C', 0, 1, 35, 130, true);
        PDF::Ln(4);

        PDF::SetFont('helvetica', 'B', 15);
        PDF::MultiCell(55, 5, "Grade", 0, 'C', 0, 1, 60, 123, true);

        PDF::SetFont('helvetica', 'R', 10);
        PDF::MultiCell(55, 6, $emp->grade, 0, 'C', 0, 1, 60, 130, true);
        PDF::Ln(4);

        PDF::SetFont('helvetica', 'B', 15);
        PDF::MultiCell(55, 5, "Payscale", 0, 'C', 0, 1, 83, 123, true);

        PDF::SetFont('helvetica', 'R', 10);
        PDF::MultiCell(55, 6, $emp->payscale, 0, 'C', 0, 1, 83, 130, true);
        PDF::Ln(4);

        PDF::SetFont('helvetica', 'B', 15);
        PDF::MultiCell(55, 5, "Gross Salary", 0, 'C', 0, 1, 115, 123, true);

        PDF::SetFont('helvetica', 'R', 10);
        PDF::MultiCell(55, 6, $emp->gross_salary, 0, 'C', 0, 1, 115, 130, true);
        PDF::Ln(4);

        PDF::SetFont('helvetica', 'B', 15);
        PDF::MultiCell(55, 5, "Payment Mode", 0, 'C', 0, 1, 153, 123, true);

        PDF::SetFont('helvetica', 'R', 10);
        PDF::MultiCell(55, 6, $emp->payment_mode, 0, 'C', 0, 1, 150, 130, true);
        PDF::Ln(4);
        $style7 = array('width' => 0.2, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
        PDF::line(0, 136, 210, 136, $style7);

        PDF::SetFont('helvetica', 'B', 15);
        PDF::MultiCell(44, 5, "Account Type", 0, 'C', 0, 1, 2, 136, true);

        PDF::SetFont('helvetica', 'R', 10);
        PDF::MultiCell(55, 6, $emp->account_type, 0, 'C', 0, 1, 1, 143, true);
        PDF::Ln(4);

        PDF::SetFont('helvetica', 'B', 15);
        PDF::MultiCell(55, 5, "Bank", 0, 'C', 0, 1, 35, 136, true);

        PDF::SetFont('helvetica', 'R', 10);
        PDF::MultiCell(25, 138, $emp->bank_title, 0, 'C', 0, 1, 51, 143, true);
        PDF::Ln(4);

        PDF::SetFont('helvetica', 'B', 15);
        PDF::MultiCell(55, 5, "Branch Code", 0, 'C', 0, 1, 80, 136, true);

        PDF::SetFont('helvetica', 'R', 10);
        PDF::MultiCell(55, 6, $emp->branch_code, 0, 'C', 0, 1, 79, 143, true);
        PDF::Ln(4);

        PDF::SetFont('helvetica', 'B', 15);
        PDF::MultiCell(55, 5, "Account NO", 0, 'C', 0, 1, 135, 136, true);

        PDF::SetFont('helvetica', 'R', 10);
        PDF::MultiCell(55, 6, $emp->account_no, 0, 'C', 0, 1, 135, 143, true);
        PDF::Ln(4);

        $designation = '';
        $designationN = '';

        $designation = '<table border="1" cellpadding="3">
<tr>
<td colspan="7" style="font-size: 18px; font-weight: bold;">Designation History</td>
</tr>
    <tr style="font-size: 10px;">
     <td><strong>Designation</strong></td>
      <td><strong>Campus</strong></td>
      <td><strong>Faculty</strong></td>
      <td><strong>Joining Date</strong></td>
      <td><strong>Pay Scale</strong></td>
      <td><strong>Initial Status</strong></td>
      <td><strong>Current Status</strong></td>
      </tr>';
        $i = 0;
        foreach ($other_designation as $od) {
            $designationN = $i + 20;
            $designation .= '<tr style="font-size: 10px;">
                                <td>' . $od->designation . '</td>
                                <td>' . $od->project . '</td>
                                <td>' . $od->faculty . '</td>
                                <td>' . date('d-M-y', strtotime($od->joining_date)) . '</td>
                                <td>' . $od->payscale . '</td>
                                <td>' . $od->initial_status . '</td>
                                <td>' . $od->current_status . '</td>
                            </tr>';
            $i++;
        }

        $designation .= '</table>';

        if ($designationN > 3) {
            $designationNum = 175 + $designationN;
        } else {
            $designationNum = 175;
        }


        // print a block of text using Write()
        //PDF::Write(5, $payslip, '', 0, 'C', true, 0, false, false, 0);
        //PDF::writeHTML($payslip, true, false, false, false, '');
        //PDF::SetXY(60, 85);
        //PDF::writeHTML($payslip, true, false, false, false, '');
        PDF::writeHTMLCell(200, 85, 5, 155, $designation, 0, 0, 0, true, '', true);
        //PDF::writeHTMLCell($w, $h, $x, $y, $html='', $border=0, $ln=0, $fill=0, $reseth=true, $align='', $autopadding=true)

        $qualification = '';
        $qualificationN = '';

        $qualification = '<table border="1" cellpadding="3">
                            <tr>
                            <td colspan="6" style="font-size: 18px; font-weight: bold;">Qualification Detail</td>
                            </tr>
                                <tr style="font-size: 10px;">
                                <td><strong>Qualification</strong></td>
                                <td><strong>Subject</strong></td>
                                <td><strong>Institute</strong></td>
                                <td><strong>Period In Year</strong></td>
                                <td><strong>Total Years</strong></td>
                                <td><strong>GPA Per</strong></td>
                                </tr>';
        $q = 0;
        foreach ($qualification_detail as $qd) {
            $qualificationN = $q + 20;
            $qualification .= '<tr style="font-size: 10px;">
                                <td>' . $qd->qualification . '</td>
                                <td>' . $qd->sub_name . ' ' . $qd->other_sub . '</td>
                                <td>' . $qd->institute . '</td>
                                <td>' . $qd->period . '</td>
                                <td>' . $qd->total_years . '</td>
                                <td>' . $qd->gpa_percentage . '</td>
                                </tr>';
            $q++;
        }

        $qualification .= '</table>';

        if ($qualificationN > 3) {
            $qualificationNum = 200 + $qualificationN;
        } else {
            $qualificationNum = 200;
        }


        PDF::writeHTMLCell(200, 85, 5, $designationNum, $qualification, 0, 0, 0, true, '', true);
        //PDF::writeHTMLCell($w, $h, $x, $y, $html='', $border=0, $ln=0, $fill=0, $reseth=true, $align='', $autopadding=true)






        PDF::SetFont('helvetica', 'R', 10);
        PDF::MultiCell(200, 65, "Note: This is a system generated salary processing report, for internal use only in Hamdard University", 0, 'C', 0, 1, 10, 280, true, 0, false, true, 0);


        PDF::AddPage();

        // get the current page break margin
        $bMargin = PDF::getBreakMargin();

        $auto_page_break = PDF::getAutoPageBreak();

        PDF::SetAutoPageBreak(false, 0);

        $img_file = public_path("/assets/images/logo-hu-20.jpg");

        PDF::Image($img_file, 25, 70, 150, 150, '', '', 'T', false, 0, '', false, false, 0, false, false, false);

        PDF::SetAutoPageBreak($auto_page_break, $bMargin);

        PDF::setPageMark();
        $breakdown = '';
        $breakdownN = '';
        $allowances = 0;

        $breakdown = '<table border="1" cellpadding="3">
                            <tr>
                            <td colspan="5" style="font-size: 18px; font-weight: bold;">Salary Information -------------' . $emp->name_title . $emp->emp_name . '---' . $emp->emp_id . '</td>
                            </tr>
                                <tr style="font-size: 10px;">
                                <td><strong>Allowance</strong></td>
                                <td><strong>Issue Date</strong></td>
                                <td><strong>Amount</strong></td>
                                <td><strong>Percentage</strong></td>
                                <td><strong>Net Amount</strong></td>
                                </tr>
                                <tr style="font-size: 10px;">
                                    <td>BASIC SALARY</td>
                                    <td></td>
                                    <td>';

        if (isset($salary->basic_salary)) {
            $breakdown .= number_format($salary->basic_salary, 2);
        } else {
            $breakdown .= '0.00';
        }

        $breakdown .= '</td>
                                    <td></td>
                                    <td>';

        if (isset($salary->basic_salary)) {
            $breakdown .= number_format($salary->basic_salary, 2);
        } else {
            $breakdown .= '0.00';
        }

        $breakdown .= '</td>
                                </tr>';
        $b = 0;
        foreach ($salary_allowance as $sa) {
            if (isset($salary->basic_salary)) {
                $allowances += $salary->basic_salary / 100 * $sa->per;
            }

            $breakdownN = $q + 20;
            if ($sa->allowance_name === 'NON PRACTICING' && $emp->faculty_id == 5 || $emp->faculty_id == 3) {
                $breakdown .= '<tr style="font-size: 10px;">
                                <td>' . $sa->allowance_name . '</td>
                                <td></td>
                                <td>' . number_format($sa->amount, 2) . '</td>
                                <td>' . $sa->per . '</td>';
                if ($sa->amount == null) {
                    $breakdown .= '<td>' . number_format(round(isset($salary->basic_salary) ? $salary->basic_salary / 100 * $sa->per : ''), 2) . '</td>';
                } else {
                    $breakdown .= '<td>' . number_format(round($sa->amount), 2) . '</td>';
                }

                $breakdown .= '</tr>';
            } elseif ($sa->allowance_name != 'NON PRACTICING') {
                $breakdown .= '<tr style="font-size: 10px;">
                                <td>' . $sa->allowance_name . '</td>
                                <td></td>
                                <td>' . number_format($sa->amount, 2) . '</td>
                                <td>' . $sa->per . '</td>';
                if ($sa->amount == null) {
                    $breakdown .= '<td>' . number_format(round(isset($salary->basic_salary) ? $salary->basic_salary / 100 * $sa->per : ''), 2) . '</td>';
                } else {
                    $breakdown .= '<td>' . number_format(round($sa->amount), 2) . '</td>';
                }

                $breakdown .= '</tr>';
            }
            $b++;
        } //foreach

        if ($emp->name_title_id == 2 || $emp->name_title_id == 3 || $emp->name_title_id == 4 || $emp->name_title_id == 9) {

            $breakdown .= ' <tr style="font-size: 10px;">
                                    <td>PHD</td>
                                    <td></td>
                                    <td>' . number_format($salary_allowance_phd->amount, 2) . '</td>
                                    <td></td>
                                    <td>' . number_format($salary_allowance_phd->amount, 2) . '</td>
                                </tr>';
        }

        $breakdown .= '      <tr style="font-size: 10px;">
                                <td>OPPORTUNITY COST</td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td>' . number_format($emp->gross_salary - $allowances - $salary->basic_salary, 2) . '</td>
                            </tr>
                            <tr style="font-size: 10px;">
                                <td style="font-weight: 700;">Total</td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td style="font-weight: 700;">' . number_format($emp->gross_salary, 2) . '</td>
                            </tr>';

        $breakdown .= '</table>';

        if ($breakdownN > 3) {
            $breakdownNum = 80 + $breakdownN;
        } else {
            $breakdownNum = 80;
        }


        PDF::writeHTMLCell(200, 85, 5, 10, $breakdown, 0, 0, 0, true, '', true);
        //PDF::writeHTMLCell($w, $h, $x, $y, $html='', $border=0, $ln=0, $fill=0, $reseth=true, $align='', $autopadding=true)


        $cAllowance = '';
        $cAllowanceN = '';

        $cAllowance = '<table border="1" cellpadding="3">
<tr>
<td colspan="5" style="font-size: 18px; font-weight: bold;">Constant Allowances</td>
</tr>
    <tr style="font-size: 10px;">
     <td><strong>Allowance</strong></td>
      <td><strong>Issue Date</strong></td>
      <td><strong>Amount</strong></td>
      <td><strong>Per</strong></td>
      <td><strong>Net Amount</strong></td>
      </tr>';
        $i = 0;
        foreach ($constant_allowance as $ca) {
            $cAllowanceN = $i + 20;
            $cAllowance .= '<tr style="font-size: 10px;">
                                <td>' . $ca->allowance_name . '</td>
                                <td>' . date('d-M-y', strtotime($ca->issue_date)) . '</td>
                                <td>' . number_format($ca->amount, 2) . '</td>
                                <td>' . ($ca->per != null) ? $ca->per : "" . '</td>
                                <td>' . number_format($ca->net_amount, 2) . '</td>
                            </tr>';
            $i++;
        }

        $cAllowance .= '<tr style="font-size: 10px;">
                        <td style="font-weight: 700;">Total</td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td style="font-weight: 700;">' . number_format($cAllowanceTotal, 2) . '</td>
                        </tr>
                        <tr style="font-size: 10px;">
                            <td style="font-weight: 700;">Grand Total</td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td style="font-weight: 700;">' . number_format($cAllowanceTotal + $emp->gross_salary, 2) . '</td>
                        </tr>
                        </table>';

        if ($cAllowanceN > 3) {
            $cAllowanceNum = 150 + $cAllowanceN;
        } else {
            $cAllowanceNum = 150;
        }


        PDF::writeHTMLCell(200, 85, 5, $breakdownNum, $cAllowance, 0, 0, 0, true, '', true);


        $deducted = '';
        $deductedN = '';

        $deducted = '<table border="1" cellpadding="3">
                            <tr>
                            <td colspan="4" style="font-size: 18px; font-weight: bold;">Deductions</td>
                            </tr>
                                <tr style="font-size: 10px;">
                                <td><strong>Deduction</strong></td>
                                <td><strong>Amount</strong></td>
                                <td><strong>Per</strong></td>
                                <td><strong>Net Amount</strong></td>
                                </tr>';
        $q = 0;
        foreach ($deduction as $deduct) {
            $deductedN = $q + 10;
            $deducted .= '<tr style="font-size: 10px;">
                                <td>' . $deduct->deduction_name . '</td>
                                <td></td>
                                <td>' . $deduct->per . '</td>
                                <td>' . number_format(round($deduct->net_amount), 2) . '</td>
                                </tr>';
            $q++;
        }

        $deducted .= '<tr>
                        <td style="font-weight: 700;">Total</td>
                        <td></td>
                        <td></td>
                        <td style="font-weight: 700;">' . number_format(round($deductionTotal), 2) . '</td>
                    </tr>
                    </table>';

        if ($deductedN > 3) {
            $deductedNum = 70 + $deductedN;
        } else {
            $deductedNum = 70;
        }


        PDF::writeHTMLCell(200, 85, 5, $cAllowanceNum, $deducted, 0, 0, 0, true, '', true);


        PDF::SetFont('helvetica', 'R', 10);
        PDF::MultiCell(200, 65, "Note: This is a system generated salary processing report, for internal use only in Hamdard University", 0, 'C', 0, 1, 10, 280, true, 0, false, true, 0);



        // ---------------------------------------------------------

        //Close and output PDF document
        PDF::Output('HU-employee-profile.pdf', 'I');

        //============================================================+
        // END OF FILE
        //============================================================+


    }

    //search emp report
    public function tcEmpSearchProfileReport(Request $request)
    {

        $emp_id = $request->route('id');

        $emp = DB::table('employees')
            ->select('*')
            ->join('faculties', 'employees.faculty_id', '=', 'faculties.faculty_id')
            ->join('departments', 'employees.department_id', '=', 'departments.department_id')
            ->leftJoin('designations_all', 'employees.designation_id', '=', 'designations_all.designation_id')
            ->where('EMP_ID', '=', $emp_id)
            ->first();

        //dd($emp);

        $other_designation = DB::table('employees_other_designation')
            ->select('*')
            ->join('emp_designation', 'employees_other_designation.designation_id', '=', 'emp_designation.designation_id')
            ->join('projects', 'employees_other_designation.project_id', '=', 'projects.project_id')
            ->join('faculties', 'employees_other_designation.faculty_id', '=', 'faculties.faculty_id')
            ->leftJoin('departments', 'employees_other_designation.department_id', '=', 'departments.department_id')
            ->where('emp_id', '=', $emp_id)
            ->get();

        $qualification_detail = DB::table('employees_qualification_detail')
            ->select('*')
            ->join('emp_qualification', 'employees_qualification_detail.qualification_id', '=', 'emp_qualification.qualification_id')
            ->join('emp_qualification_subject', 'employees_qualification_detail.sub_id', '=', 'emp_qualification_subject.sub_id')
            ->where('emp_id', '=', $emp_id)
            ->get();

        $experience_detail = DB::table('employees_experience_detail')
            ->select('*')
            ->where('emp_id', '=', $emp_id)
            ->get();

        $research_detail = DB::table('employees_research_detail')
            ->select('*')
            ->where('emp_id', '=', $emp_id)
            ->get();

        // $award_detail = DB::table('honors_award')
        //     ->select('*')
        //     ->where('emp_id','=',$user_id)
        //     ->get();


        //dd($emp);

        // set document information
        PDF::SetAuthor('HAMDARD UNIVERSITY');
        PDF::SetTitle($emp->emp_name . ' Profile');
        PDF::SetSubject('Employee Profile');
        PDF::SetKeywords('TCPDF, PDF, example, test, guide');

        // remove default header/footer
        PDF::setPrintHeader(false);
        PDF::setPrintFooter(false);

        // set default monospaced font
        // PDF::SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

        // set margins
        PDF::SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);

        // set auto page breaks
        PDF::SetAutoPageBreak(FALSE, PDF_MARGIN_BOTTOM);

        // set image scale factor
        PDF::setImageScale(PDF_IMAGE_SCALE_RATIO);

        // ---------------------------------------------------------

        // set font
        //PDF::SetFont('times', 20);

        // add a page
        PDF::AddPage();

        // set some text to print

        //$image = url("/public/hr_emp_official_image/1002590.jpg");
        //$image = url("/public/hr_emp_official_image/".$emp->emp_id.".jpg");


        $image = public_path("/hr_emp_official_image/avatar.png");



        /*if( file_exists($image) ){
            $image = url("/public/hr_emp_official_image/".$emp->emp_id.".jpg");
        } else {
            $image = url("/public/hr_emp_official_image/avatar.png");
        }*/

        $img_base64_encoded = 'data:image/png;base64,' . base64_encode(file_get_contents($image));
        $imageContent = file_get_contents($img_base64_encoded);
        $path = tempnam(sys_get_temp_dir(), 'prefix');

        file_put_contents($path, $imageContent);

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(2, 3, "Emp No: HU/EP/" . $emp->emp_id);
        PDF::Text(2, 8, "Date: " . date('d-M-y'));


        $logo = public_path("/assets/images/hu_emp_profile.jpg");

        PDF::Image($logo, 45, 1, 15, 15, 'JPG', '', 'T', false, 0, '', false, false, 0, false, false, false);

        // get the current page break margin
        $bMargin = PDF::getBreakMargin();

        $auto_page_break = PDF::getAutoPageBreak();

        PDF::SetAutoPageBreak(false, 0);


        $img_file = public_path("/assets/images/logo-hu-20.jpg");

        //PDF::Image($img_file, 25, 70, 150, 150, 'PNG', '', 'T', false, 300, '', false, false, 0);
        PDF::Image($img_file, 18, 90, 170, 170, '', '', 'T', false, 0, '', false, false, 0, false, false, false);

        PDF::SetAutoPageBreak($auto_page_break, $bMargin);

        PDF::setPageMark();

        //PDF::Rect(0, 0, PDF::getPageWidth(),    PDF::getPageHeight(), 'DF', "",  array(220, 220, 200));
        PDF::Rect(0, 28, PDF::getPageWidth(), 49, 'DF', "", array(209, 226, 216));

        PDF::SetFont('helvetica', 'B', 23);
        PDF::Text(58, 3, "HAMDARD UNIVERSITY");

        // PDF::setCellHeightRatio(0.1);
        PDF::SetFont('helvetica', '', 19);
        PDF::Text(73, 11, "In Pursuit of Excellence");


        PDF::SetFont('helvetica', '', 12);
        //PDF::line(85,25,125,25);
        PDF::Text(88, 20, "Employee Profile");


        $style7 = array('width' => 0.2, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(229, 229, 229));
        PDF::line(0, 28, 210, 28, $style7);

        PDF::SetFont('helvetica', 'B', 20);
        PDF::Text(5, 30, $emp->emp_name);

        if ($emp->designation != '') {
            PDF::SetFont('helvetica', 'I', 12);
            PDF::Text(5, 39, $emp->designation);
        } else {
            PDF::SetFont('helvetica', 'I', 12);
            PDF::Text(5, 39, "Designation");
        }

        PDF::SetFont('helvetica', 'R', 11);
        PDF::Text(5, 44, "Born on " . date('d-M-y', strtotime($emp->dob)));

        //        PDF::SetFont('helvetica','I', 10);
        //        PDF::Text(12, 48, "(Verified ".$emp->emp_status.")");

        $cell = public_path("/assets/images/phone-icn.jpg");


        PDF::Image($cell, 5, 54, 5, 5, '', '', 'T', false, 0, '', false, false, 0, false, false, false);

        PDF::SetFont('helvetica', 'R', 12);
        PDF::Text(10, 54, $emp->cell_no . ", ");

        PDF::SetFont('helvetica', 'R', 12);
        PDF::Text(40, 54, $emp->house_phone_no);

        $mail = public_path("/assets/images/mail-icn.jpg");


        PDF::Image($mail, 5, 60, 5, 5, '', '', 'T', false, 0, '', false, false, 0, false, false, false);

        PDF::SetFont('helvetica', 'R', 12);
        PDF::Text(10, 60, $emp->official_email);


        $locationIcon = public_path("/assets/images/location-icn.jpg");

        PDF::Image($locationIcon, 5, 66, 5, 5, '', '', 'T', false, 0, '', false, false, 0, false, false, false);

        PDF::SetFont('helvetica', 'R', 12);
        PDF::MultiCell(200, 65, $emp->current_address, 0, 'L', 0, 1, 10, 66, true, 0, false, true, 0);
        PDF::Ln(4);

        PDF::StartTransform();
        // set clipping mask
        PDF::StarPolygon(180, 37, 22, 90, 3, 0, 1, 'CNZ');
        PDF::Image($image, 158, 15, 44, 44, 'JPG', '', '', true, 72);
        PDF::StopTransform();


        $verifiedIcon = public_path("/assets/images/verified.jpg");


        //PDF::Image($verifiedIcon, 5, 66, 5, 5, '', '', 'T', false, 0, '', false, false, 0, false, false, false);

        PDF::StartTransform();
        // set clipping mask
        PDF::StarPolygon(140, 50, 13, 80, 3, 0, 1, 'CNZ');
        PDF::Image($verifiedIcon, 125, 35, 30, 30, 'JPG', '', '', true, 72);
        PDF::StopTransform();

        $style7 = array('width' => 0.2, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(229, 229, 229));
        PDF::line(0, 77, 210, 77, $style7);

        PDF::SetFont('helvetica', 'B', 15);
        PDF::Text(5, 85, "Faculty");

        /*$style7 = array('width' => 0.2, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0,0,0));
        PDF::line(6,92,24,92,$style7);*/

        PDF::SetFont('helvetica', 'R', 10);
        //PDF::Text(5, 93, $emp->faculty);
        PDF::MultiCell(55, 6, $emp->faculty, 0, 'L', 0, 1, 5, 93, true);

        PDF::SetFont('helvetica', 'B', 15);
        PDF::MultiCell(55, 85, "Department", 0, 'C', 0, 1, 83, 85, true);
        //PDF::Text(90, 85, "Department");

        //        $style8 = array('width' => 0.2, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0,0,0));
        //        PDF::line(90,100,24,100,$style8);

        PDF::SetFont('helvetica', 'R', 10);
        PDF::MultiCell(55, 6, $emp->department_name, 0, 'C', 0, 1, 83, 93, true);
        PDF::Ln(4);

        PDF::SetFont('helvetica', 'B', 15);
        PDF::Text(170, 85, "Gross Pay");

        PDF::SetFont('helvetica', 'R', 15);
        PDF::Text(175, 91, $emp->gross_salary);

        $designation = '';
        $designationN = '';

        $designation = '<table border="1" cellpadding="3">
<tr>
<td colspan="7" style="font-size: 18px; font-weight: bold;">Designation History</td>
</tr>
    <tr style="font-size: 10px;">
     <td><strong>Designation</strong></td>
      <td><strong>Campus</strong></td>
      <td><strong>Faculty</strong></td>
      <td><strong>Joining Date</strong></td>
      <td><strong>Pay Scale</strong></td>
      <td><strong>Initial Status</strong></td>
      <td><strong>Current Status</strong></td>
      </tr>';
        $i = 0;
        foreach ($other_designation as $od) {
            $designationN = $i + 20;
            $designation .= '<tr style="font-size: 10px;">
                                <td>' . $od->designation . '</td>
                                <td>' . $od->project . '</td>
                                <td>' . $od->faculty . '</td>
                                <td>' . date('d-M-y', strtotime($od->joining_date)) . '</td>
                                <td>' . $od->payscale . '</td>
                                <td>' . $od->initial_status . '</td>
                                <td>' . $od->current_status . '</td>
                            </tr>';
            $i++;
        }

        $designation .= '</table>';

        if ($designationN > 3) {
            $designationNum = 140 + $designationN;
        } else {
            $designationNum = 140;
        }


        // print a block of text using Write()
        //PDF::Write(5, $payslip, '', 0, 'C', true, 0, false, false, 0);
        //PDF::writeHTML($payslip, true, false, false, false, '');
        //PDF::SetXY(60, 85);
        //PDF::writeHTML($payslip, true, false, false, false, '');
        PDF::writeHTMLCell(200, 85, 5, 110, $designation, 0, 0, 0, true, '', true);
        //PDF::writeHTMLCell($w, $h, $x, $y, $html='', $border=0, $ln=0, $fill=0, $reseth=true, $align='', $autopadding=true)

        $qualification = '';
        $qualificationN = '';

        $qualification = '<table border="1" cellpadding="3">
                            <tr>
                            <td colspan="6" style="font-size: 18px; font-weight: bold;">Qualification Detail</td>
                            </tr>
                                <tr style="font-size: 10px;">
                                <td><strong>Qualification</strong></td>
                                <td><strong>Subject</strong></td>
                                <td><strong>Institute</strong></td>
                                <td><strong>Period In Year</strong></td>
                                <td><strong>Total Years</strong></td>
                                <td><strong>GPA Per</strong></td>
                                </tr>';
        $q = 0;
        foreach ($qualification_detail as $qd) {
            $qualificationN = $q + 20;
            $qualification .= '<tr style="font-size: 10px;">
                                <td>' . $qd->qualification . '</td>
                                <td>' . $qd->sub_name . ' ' . $qd->other_sub . '</td>
                                <td>' . $qd->institute . '</td>
                                <td>' . $qd->period . '</td>
                                <td>' . $qd->total_years . '</td>
                                <td>' . $qd->gpa_percentage . '</td>
                                </tr>';
            $q++;
        }

        $qualification .= '</table>';

        if ($qualificationN > 3) {
            $qualificationNum = 200 + $qualificationN;
        } else {
            $qualificationNum = 200;
        }


        PDF::writeHTMLCell(200, 85, 5, $designationNum, $qualification, 0, 0, 0, true, '', true);
        //PDF::writeHTMLCell($w, $h, $x, $y, $html='', $border=0, $ln=0, $fill=0, $reseth=true, $align='', $autopadding=true)

        $experience = '';
        $experienceN = '';

        $experience = '<table border="1" cellpadding="3">
<tr>
<td colspan="5" style="font-size: 18px; font-weight: bold;">Experience Detail</td>
</tr>
    <tr style="font-size: 10px;">
    <td><strong>From Date</strong></td>
    <td><strong>To Date</strong></td>
    <td><strong>Institute</strong></td>
    <td><strong>Nature of Work</strong></td>
    <td><strong>Position held</strong></td>
      </tr>';

        $e = 0;
        foreach ($experience_detail as $ed) {
            if ($ed->to_date != null) {
                $to_date = date('d-M-y', strtotime($ed->to_date));
            }


            $experienceN = $e + 20;
            $experience .= '<tr style="font-size: 10px;">
                                <td>' . $ed->institute . '</td>
                                <td>' . date('d-M-y', strtotime($ed->from_date)) . '</td>
                                <td>' . $to_date . '</td>
                                <td>' . $ed->nature_of_work . '</td>
                                <td>' . $ed->position_held . '</td>
                                </tr>';
            $e++;
        }

        $experience .= '</table>';

        if ($experienceN > 3) {
            $experienceNum = 250 + $experienceN;
        } else {
            $experienceNum = 250;
        }


        PDF::writeHTMLCell(200, 85, 5, $qualificationNum, $experience, 0, 0, 0, true, '', true);
        //PDF::writeHTMLCell($w, $h, $x, $y, $html='', $border=0, $ln=0, $fill=0, $reseth=true, $align='', $autopadding=true)


        PDF::SetFont('helvetica', 'R', 10);
        PDF::MultiCell(200, 65, "Note: This is a system generated employee's profile, for internal use only in Hamdard University", 0, 'C', 0, 1, 10, 280, true, 0, false, true, 0);


        PDF::AddPage();

        // get the current page break margin
        $bMargin = PDF::getBreakMargin();

        $auto_page_break = PDF::getAutoPageBreak();

        PDF::SetAutoPageBreak(false, 0);


        $img_file = public_path("/assets/images/logo-hu-20.jpg");


        PDF::Image($img_file, 25, 70, 150, 150, '', '', 'T', false, 0, '', false, false, 0, false, false, false);

        PDF::SetAutoPageBreak($auto_page_break, $bMargin);

        PDF::setPageMark();


        $research = '';
        $researchN = '';

        $research = '<table border="1" cellpadding="3">
<tr>
<td colspan="4" style="font-size: 18px; font-weight: bold;">Research & Publications</td>
</tr>
    <tr style="font-size: 10px;">
     <td><strong>Title</strong></td>
      <td><strong>Medium / Journal</strong></td>
      <td><strong>Impact Factor</strong></td>
      <td><strong>Publish Date</strong></td>
      </tr>';

        $r = 0;
        foreach ($research_detail as $rd) {
            $experienceN = $r + 20;
            $research .= '<tr style="font-size: 10px;">
                            <td>' . $rd->title . '</td>
                            <td>' . $rd->medium_name . '</td>
                            <td>' . $rd->impact_factor . '</td>
                            <td>' . date('d-M-y', strtotime($rd->publish_date)) . '</td>
                            </tr>';
            $r++;
        }

        $research .= '</table>';


        PDF::writeHTMLCell(200, 85, 5, 10, $research, 0, 0, 0, true, '', true);
        //PDF::writeHTMLCell($w, $h, $x, $y, $html='', $border=0, $ln=0, $fill=0, $reseth=true, $align='', $autopadding=true)


        PDF::SetFont('helvetica', 'R', 10);
        PDF::MultiCell(200, 65, "Note: This is a system generated employee's profile, for internal use only in Hamdard University", 0, 'C', 0, 1, 10, 280, true, 0, false, true, 0);



        // ---------------------------------------------------------

        //Close and output PDF document
        PDF::Output('HU-employee-profile.pdf', 'I');

        //============================================================+
        // END OF FILE
        //============================================================+


    }


    public function tcEmpHec(Request $request)
    {

        $emp_id = $request->get('emp_id');

        $emp = DB::table('employees')
            ->select('*')
            ->join('faculties', 'employees.faculty_id', '=', 'faculties.faculty_id')
            ->join('departments', 'employees.department_id', '=', 'departments.department_id')
            ->leftJoin('emp_designation', 'employees.designation_id', '=', 'emp_designation.designation_id')
            ->where('EMP_ID', '=', $emp_id)
            ->first();

        $experience_detail = DB::table('employees_experience_detail')
            ->select('*')
            ->where('emp_id', '=', $emp_id)
            ->get();

        $award_detail = DB::table('honors_award')
            ->select('*')
            ->where('emp_id', '=', $emp_id)
            ->get();



        $qualification_detail = DB::table('employees_qualification_detail')
            ->select('*')
            ->join('emp_qualification', 'employees_qualification_detail.qualification_id', '=', 'emp_qualification.qualification_id')
            ->join('emp_qualification_subject', 'employees_qualification_detail.sub_id', '=', 'emp_qualification_subject.sub_id')
            ->where('emp_id', '=', $emp_id)
            ->get();



        $research_detail = DB::table('employees_research_detail')
            ->select('*')
            ->where('emp_id', '=', $emp_id)
            ->get();




        //dd($award_detail);

        // set document information
        PDF::SetAuthor('HAMDARD UNIVERSITY');
        PDF::SetTitle($emp->emp_name . ' HEC Profile');
        PDF::SetSubject('Employee HEC Profile');
        PDF::SetKeywords('TCPDF, PDF, example, test, guide');

        // remove default header/footer
        PDF::setPrintHeader(false);
        PDF::setPrintFooter(false);

        // set default monospaced font
        // PDF::SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

        // set margins
        PDF::SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);

        // set auto page breaks
        PDF::SetAutoPageBreak(FALSE, PDF_MARGIN_BOTTOM);

        // set image scale factor
        PDF::setImageScale(PDF_IMAGE_SCALE_RATIO);

        // ---------------------------------------------------------

        // set font
        //PDF::SetFont('times', 20);

        // add a page
        PDF::AddPage();

        // set some text to print

        //$image = url("/public/hr_emp_official_image/".$emp->emp_id.".jpg");

        $image = public_path("/hr_emp_official_image/avatar.png");


        //
        //        if( file_exists($image) ){
        //            $image = url("/public/hr_emp_official_image/".$emp->emp_id.".jpg");
        //        } else {
        //            $image = url("/public/hr_emp_official_image/avatar.png");
        //        }

        $img_base64_encoded = 'data:image/png;base64,' . base64_encode(file_get_contents($image));
        $imageContent = file_get_contents($img_base64_encoded);
        $path = tempnam(sys_get_temp_dir(), 'prefix');

        file_put_contents($path, $imageContent);

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(2, 3, "Emp No: HU/HECP/" . $emp->emp_id);
        PDF::Text(2, 8, "Date: " . date('d-M-y'));


        $logo = public_path("/assets/images/hu_emp_profile.jpg");

        PDF::Image($logo, 45, 1, 15, 15, 'JPG', '', 'T', false, 0, '', false, false, 0, false, false, false);

        // get the current page break margin
        $bMargin = PDF::getBreakMargin();

        $auto_page_break = PDF::getAutoPageBreak();

        PDF::SetAutoPageBreak(false, 0);

        $img_file = public_path("/assets/images/logo-hu-20.jpg");


        //PDF::Image($img_file, 25, 70, 150, 150, 'PNG', '', 'T', false, 300, '', false, false, 0);
        PDF::Image($img_file, 18, 90, 170, 170, '', '', 'T', false, 0, '', false, false, 0, false, false, false);

        PDF::SetAutoPageBreak($auto_page_break, $bMargin);

        PDF::setPageMark();

        //PDF::Rect(0, 0, PDF::getPageWidth(),    PDF::getPageHeight(), 'DF', "",  array(220, 220, 200));
        PDF::Rect(0, 28, PDF::getPageWidth(), 49, 'DF', "", array(209, 226, 216));

        PDF::SetFont('helvetica', 'B', 23);
        PDF::Text(58, 3, "HAMDARD UNIVERSITY");

        // PDF::setCellHeightRatio(0.1);
        PDF::SetFont('helvetica', '', 19);
        PDF::Text(73, 11, "In Pursuit of Excellence");


        PDF::SetFont('helvetica', '', 12);
        //PDF::line(85,25,125,25);
        PDF::Text(88, 20, "Employee HEC Profile");


        $style7 = array('width' => 0.2, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(229, 229, 229));
        PDF::line(0, 28, 210, 28, $style7);

        PDF::SetFont('helvetica', 'B', 20);
        PDF::Text(5, 30, $emp->emp_name);

        if ($emp->designation != '') {
            PDF::SetFont('helvetica', 'I', 12);
            PDF::Text(5, 39, $emp->designation);
        } else {
            PDF::SetFont('helvetica', 'I', 12);
            PDF::Text(5, 39, "Designation");
        }

        PDF::SetFont('helvetica', 'R', 11);
        PDF::Text(5, 44, "Born on " . date('d-M-y', strtotime($emp->dob)));

        $cell = public_path("/assets/images/phone-icn.jpg");

        PDF::Image($cell, 5, 53, 5, 5, '', '', 'T', false, 0, '', false, false, 0, false, false, false);

        PDF::SetFont('helvetica', 'R', 12);
        PDF::Text(10, 53, $emp->cell_no . ", ");

        PDF::SetFont('helvetica', 'R', 12);
        PDF::Text(40, 53, $emp->house_phone_no);


        $mail = public_path("/assets/images/mail-icn.jpg");


        PDF::Image($mail, 5, 59, 5, 5, '', '', 'T', false, 0, '', false, false, 0, false, false, false);

        PDF::SetFont('helvetica', 'R', 12);
        PDF::Text(10, 59, $emp->official_email);

        $locationIcon = public_path("/assets/images/location-icn.jpg");


        PDF::Image($locationIcon, 5, 65, 5, 5, '', '', 'T', false, 0, '', false, false, 0, false, false, false);

        PDF::SetFont('helvetica', 'R', 12);
        PDF::MultiCell(200, 65, $emp->current_address, 0, 'L', 0, 1, 10, 65, true, 0, false, true, 0);
        PDF::Ln(4);

        PDF::StartTransform();
        // set clipping mask
        PDF::StarPolygon(180, 37, 22, 90, 3, 0, 1, 'CNZ');
        PDF::Image($image, 158, 15, 44, 44, 'JPG', '', '', true, 72);
        PDF::StopTransform();

        $style7 = array('width' => 0.2, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(229, 229, 229));
        PDF::line(0, 77, 210, 77, $style7);

        PDF::SetFont('helvetica', 'B', 15);
        PDF::Text(5, 85, "Faculty");

        PDF::SetFont('helvetica', 'R', 10);
        //PDF::Text(5, 93, $emp->faculty);
        PDF::MultiCell(55, 6, $emp->faculty, 0, 'L', 0, 1, 5, 93, true);

        PDF::SetFont('helvetica', 'B', 15);
        PDF::MultiCell(55, 85, "Department", 0, 'R', 0, 1, 150, 85, true);
        //PDF::Text(90, 85, "Department");

        PDF::SetFont('helvetica', 'R', 10);
        PDF::MultiCell(55, 6, $emp->department_name, 0, 'R', 0, 1, 150, 93, true);
        PDF::Ln(4);

        // PDF::SetFont('helvetica','B', 15);
        // PDF::Text(170, 85, "Gross Pay");

        // PDF::SetFont('helvetica','R', 15);
        // PDF::Text(175, 91, $emp->gross_salary);

        $experience = '';
        $experienceN = '';
        $e = 0;

        $experience = '<table border="1" cellpadding="3">
                        <tr style="font-size: 10px;">
                            <td width="175"><strong>EXPERIENCE</strong></td>
                            <td><strong>From Date</strong></td>
                            <td><strong>To Date</strong></td>
                            <td><strong>Institute</strong></td>
                            <td><strong>Nature of Work</strong></td>
                            <td><strong>Postion held</strong></td>
                        </tr>';

        foreach ($experience_detail as $ed) {
            if ($ed->to_date != null) {
                $to_date = date('d-M-y', strtotime($ed->to_date));
            } else {
                $to_date = '';
            }


            $experienceN = $e + 20;
            $experience .= '<tr style="font-size: 10px;">
                                <td></td>
                                <td>' . date('d-M-y', strtotime($ed->from_date)) . '</td>
                                <td>' . $to_date . '</td>
                                <td>' . $ed->institute . '</td>
                                <td>' . $ed->nature_of_work . '</td>
                                <td>' . $ed->position_held . '</td>
                                </tr>';
            $e++;
        }

        $experience .= '</table>';

        if ($experienceN > 3) {
            $experienceNum = 140 + $experienceN;
        } else {
            $experienceNum = 140;
        }


        PDF::writeHTMLCell(181, 85, 5, 105, $experience, 0, 0, 0, true, '', true);
        //PDF::writeHTMLCell($w, $h, $x, $y, $html='', $border=0, $ln=0, $fill=0, $reseth=true, $align='', $autopadding=true)







        PDF::SetFont('helvetica', 'R', 9);
        PDF::MultiCell(200, 65, "Note: This is a system generated employee's profile, for internal use only in Hamdard University", 0, 'C', 0, 1, 10, 285, true, 0, false, true, 0);


        //PAGE NO. 2


        PDF::AddPage();

        // get the current page break margin
        $bMargin = PDF::getBreakMargin();

        $auto_page_break = PDF::getAutoPageBreak();

        PDF::SetAutoPageBreak(false, 0);

        $img_file = public_path("/assets/images/logo-hu-20.jpg");


        PDF::Image($img_file, 25, 70, 150, 150, '', '', 'T', false, 0, '', false, false, 0, false, false, false);

        PDF::SetAutoPageBreak($auto_page_break, $bMargin);

        PDF::setPageMark();




        $award = '';
        $awardN = '';

        $award = '<table border="1" cellpadding="3">
                    <tr style="font-size: 10px;">
                        <td width="175"><strong>HONORS AND AWARDS</strong></td>
                        <td><strong>Title</strong></td>
                        <td><strong>Institute</strong></td>
                        <td><strong>Date</strong></td>
                        <td><strong>Valid Till</strong></td>
                    </tr>';
        $a = 0;

        if (count($award_detail) == 0) {
            $award .= '<tr style="font-size: 10px;">
                                    <td></td>
                                    <td colspan="4" align="center">No record found</td>
                                    </tr>';
        } else {

            foreach ($award_detail as $ad) {
                if ($ad->valid_till != null) {
                    $to_date = date('d-M-y', strtotime($ad->valid_till));
                } else {
                    $to_date = '';
                }


                if (isset($ad->date_awarded)) {
                    $formatted_date = date('d-M-y', strtotime($ad->date_awarded));
                } else {
                    $formatted_date = date('d-M-y');
                }


                $awardN = $a + 20;
                $award .= '<tr style="font-size: 10px;">
                                    <td></td>
                                    <td>' . $ad->title . '</td>
                                    <td>' . $ad->institute . '</td>
                                     <td>' . $formatted_date . '</td>
                                    <td>' . $to_date . '</td>
                                    </tr>';
                $a++;
            }
        }


        $award .= '</table>';

        if ($awardN > 3) {
            $awardNum = 120 + $awardN;
        } else {
            $awardNum = 120;
        }


        PDF::writeHTMLCell(188, 85, 5, 10, $award, 0, 0, 0, true, '', true);
        //PDF::writeHTMLCell($w, $h, $x, $y, $html='', $border=0, $ln=0, $fill=0, $reseth=true, $align='', $autopadding=true)

        $membership = '';
        $membershipN = '';

        $membership = '<table border="1" cellpadding="3">
                        <tr style="font-size: 10px;">
                            <td width="175"><strong>MEMBERSHIPS</strong></td>
                            <td><strong>Title</strong></td>
                            <td><strong>Institute</strong></td>
                            <td><strong>Date</strong></td>
                            <td><strong>Status</strong></td>
                        </tr>';


        $membership .= '<tr style="font-size: 10px;">
                        <td></td>
                        <td colspan="4" align="center">No record found</td>
                        </tr>';


        $membership .= '</table>';

        if ($membershipN > 3) {
            $membershipNum = 90 + $membershipN;
        } else {
            $membershipNum = 90;
        }


        PDF::writeHTMLCell(188, 85, 5, $awardNum, $membership, 0, 0, 0, true, '', true);
        //PDF::writeHTMLCell($w, $h, $x, $y, $html='', $border=0, $ln=0, $fill=0, $reseth=true, $align='', $autopadding=true)


        $postdoc = '';
        $postdocN = '';

        $postdoc = '<table border="1" cellpadding="3">
                        <tr style="font-size: 10px;">
                            <td width="175"><strong>GRADUATE STUDENTS/POSTDOCS/UNDERGRADUATE</strong></td>
                            <td><strong>Title</strong></td>
                            <td><strong>Institute</strong></td>
                            <td><strong>Date</strong></td>
                            <td><strong>Status</strong></td>
                        </tr>';


        $postdoc .= '<tr style="font-size: 10px;">
                        <td></td>
                        <td colspan="4" align="center">No record found</td>
                        </tr>';


        $postdoc .= '</table>';

        if ($postdocN > 3) {
            $postdocNum = 110 + $postdocN;
        } else {
            $postdocNum = 110;
        }


        PDF::writeHTMLCell(188, 85, 5, $membershipNum, $postdoc, 0, 0, 0, true, '', true);
        //PDF::writeHTMLCell($w, $h, $x, $y, $html='', $border=0, $ln=0, $fill=0, $reseth=true, $align='', $autopadding=true)


        $honor = '';
        $honorN = '';

        $honor = '<table border="1" cellpadding="3">
                    <tr style="font-size: 10px;">
                        <td width="175"><strong>HONOR STUDENTS</strong></td>
                        <td><strong>Title</strong></td>
                        <td><strong>Institute</strong></td>
                        <td><strong>Date</strong></td>
                        <td><strong>Status</strong></td>
                    </tr>';

        $honor .= '<tr style="font-size: 10px;">
                    <td></td>
                    <td colspan="4" align="center">No record found</td>
                    </tr>';

        $honor .= '</table>';


        PDF::writeHTMLCell(188, 85, 5, 180, $honor, 0, 0, 0, true, '', true);
        //PDF::writeHTMLCell($w, $h, $x, $y, $html='', $border=0, $ln=0, $fill=0, $reseth=true, $align='', $autopadding=true)


        $serviceActivity = '';
        $serviceActivityN = '';

        $serviceActivity = '<table border="1" cellpadding="3">
                            <tr style="font-size: 10px;">
                                <td width="175"><strong>SERVICE ACTIVITY</strong></td>
                                <td><strong>29-JUN-22</strong></td>
                            </tr>';

        $serviceActivity .= '</table>';


        PDF::writeHTMLCell(300, 85, 5, 220, $serviceActivity, 0, 0, 0, true, '', true);
        //PDF::writeHTMLCell($w, $h, $x, $y, $html='', $border=0, $ln=0, $fill=0, $reseth=true, $align='', $autopadding=true)


        $statement = '';
        $statementN = '';

        $statement = '<table border="1" cellpadding="3">
                            <tr style="font-size: 10px;">
                                <td width="175"><strong>BREIF STATEMENT OF RESEARCH INTEREST</strong></td>
                                <td><strong>Default</strong></td>
                            </tr>';

        $statement .= '</table>';


        PDF::writeHTMLCell(300, 85, 5, 250, $statement, 0, 0, 0, true, '', true);
        //PDF::writeHTMLCell($w, $h, $x, $y, $html='', $border=0, $ln=0, $fill=0, $reseth=true, $align='', $autopadding=true)




        PDF::AddPage();

        // get the current page break margin
        $bMargin = PDF::getBreakMargin();

        $auto_page_break = PDF::getAutoPageBreak();

        PDF::SetAutoPageBreak(false, 0);


        $img_file = public_path("/assets/images/logo-hu-20.jpg");

        PDF::Image($img_file, 25, 70, 150, 150, '', '', 'T', false, 0, '', false, false, 0, false, false, false);

        PDF::SetAutoPageBreak($auto_page_break, $bMargin);

        PDF::setPageMark();


        $research = '';
        $researchN = '';

        $research = '<table border="1" cellpadding="3">
                    <tr style="font-size: 10px;">
                        <td width="175"><strong>PUBLICATIONS</strong></td>
                        <td><strong>Title</strong></td>
                        <td><strong>Medium / Journal</strong></td>
                        <td><strong>Impact Factor</strong></td>
                        <td><strong>Publish Date</strong></td>
                    </tr>';

        $r = 0;
        foreach ($research_detail as $rd) {
            $experienceN = $r + 20;
            $research .= '<tr style="font-size: 8px;">
                            <td></td>
                            <td>' . $rd->title . '</td>
                            <td>' . $rd->medium_name . '</td>
                            <td>' . $rd->impact_factor . '</td>
                            <td>' . date('d-M-y', strtotime($rd->publish_date)) . '</td>
                        </tr>';
            $r++;
        }

        $research .= '</table>';


        PDF::writeHTMLCell(188, 85, 5, 10, $research, 0, 0, 0, true, '', true);
        //PDF::writeHTMLCell($w, $h, $x, $y, $html='', $border=0, $ln=0, $fill=0, $reseth=true, $align='', $autopadding=true)


        PDF::AddPage();

        // get the current page break margin
        $bMargin = PDF::getBreakMargin();

        $auto_page_break = PDF::getAutoPageBreak();

        PDF::SetAutoPageBreak(false, 0);

        $img_file = public_path("/assets/images/logo-hu-20.jpg");

        PDF::Image($img_file, 25, 70, 150, 150, '', '', 'T', false, 0, '', false, false, 0, false, false, false);

        PDF::SetAutoPageBreak($auto_page_break, $bMargin);

        PDF::setPageMark();

        $grants = '';
        $grantsN = '';

        $grants = '<table border="1" cellpadding="3">
                            <tr style="font-size: 10px;">
                                <td width="175"><strong>RESEARCH GRANTS AND</strong></td>
                                <td><strong>Title</strong></td>
                                <td><strong>Date</strong></td>
                                <td><strong>Total Awarded Amount</strong></td>
                                <td><strong>Status</strong></td>
                            </tr>';

        $grants .= '<tr style="font-size: 10px;">
                    <td></td>
                    <td colspan="4" align="center">No record found</td>
                    </tr>';

        $grants .= '</table>';


        PDF::writeHTMLCell(188, 85, 5, 10, $grants, 0, 0, 0, true, '', true);
        //PDF::writeHTMLCell($w, $h, $x, $y, $html='', $border=0, $ln=0, $fill=0, $reseth=true, $align='', $autopadding=true)


        $presentation = '';
        $presentationN = '';

        $presentation = '<table border="1" cellpadding="3">
                            <tr style="font-size: 10px;">
                                <td width="175"><strong>SELECTED PROFESSIONAL PRESENTATIONS</strong></td>
                                <td><strong>Title</strong></td>
                                <td><strong>Date</strong></td>
                            </tr>';

        $presentation .= '<tr style="font-size: 10px;">
                    <td></td>
                    <td colspan="2" align="center">No record found</td>
                    </tr>';

        $presentation .= '</table>';


        PDF::writeHTMLCell(225, 85, 5, 110, $presentation, 0, 0, 0, true, '', true);
        //PDF::writeHTMLCell($w, $h, $x, $y, $html='', $border=0, $ln=0, $fill=0, $reseth=true, $align='', $autopadding=true)


        PDF::SetFont('helvetica', 'R', 9);
        PDF::MultiCell(200, 65, "Note: This is a system generated employee's profile, for internal use only in Hamdard University", 0, 'C', 0, 1, 10, 285, true, 0, false, true, 0);


        // ---------------------------------------------------------

        //Close and output PDF document
        PDF::Output('HU-employee-HEC-profile.pdf', 'I');

        //============================================================+
        // END OF FILE
        //============================================================+


    }


    public function activationProfile(Request $request)
    {

        //Waqar
        $emp_id = $request->input('emp_id');
        //$emp_id = '1005845';

        $emp = DB::table('employees')
            ->select('*')
            ->join('faculties', 'employees.faculty_id', '=', 'faculties.faculty_id')
            ->join('departments', 'employees.department_id', '=', 'departments.department_id')
            ->leftJoin('emp_designation', 'employees.designation_id', '=', 'emp_designation.designation_id')
            ->where('EMP_ID', '=', $emp_id)
            ->first();

        // dd($emp );
        $leaveHierarchy = DB::table('leave_hierarchy')
            ->select('leave_hierarchy.*', 'employees.emp_name', 'emp_designation.designation')
            ->leftJoin('employees', 'employees.emp_id', '=', 'leave_hierarchy.level_id')
            ->leftJoin('emp_designation', 'emp_designation.designation_id', '=', 'employees.designation_id')
            ->where('leave_hierarchy.emp_id', $emp_id)
            ->orderBy('level_no', 'asc')
            ->get()->toArray();

        // dd($leaveHierarchy);
        if (!empty($leaveHierarchy)) {
            // dd(1);
            $hierarchyTable = '<table border="1" cellpadding="5">
            <tr align="center">';

            foreach ($leaveHierarchy as $row) {
                $hierarchyTable .= '<td><strong>' . $row->level_no . '</strong></td>';
            }

            $hierarchyTable .= '</tr><tr align="center">';

            foreach ($leaveHierarchy as $row) {

                if ($row->emp_name == 'Fatima') {
                    $empName = 'HR';
                } else {
                    $empName = $row->emp_name;
                }

                $hierarchyTable .= '<td>' . $empName . '</td>';
            }

            $hierarchyTable .= '    </tr>
        </table>';
        }

        // set document information
        PDF::SetAuthor('HAMDARD UNIVERSITY');
        PDF::SetTitle($emp->emp_name . ' Profile');
        PDF::SetSubject('Employee Profile');
        PDF::SetKeywords('TCPDF, PDF, example, test, guide');

        // remove default header/footer
        PDF::setPrintHeader(false);
        PDF::setPrintFooter(false);

        // set default monospaced font
        // PDF::SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

        // set margins
        PDF::SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);

        // set auto page breaks
        PDF::SetAutoPageBreak(FALSE, PDF_MARGIN_BOTTOM);

        // set image scale factor
        PDF::setImageScale(PDF_IMAGE_SCALE_RATIO);

        // ---------------------------------------------------------

        // set font
        //PDF::SetFont('times', 20);

        // add a page
        PDF::AddPage();

        // set some text to print

        //$image = url("/public/hr_emp_official_image/1002590.jpg");
        //$image = url("/public/hr_emp_official_image/".$emp->emp_id.".jpg");


        $image = public_path("/hr_emp_official_image/avatar.png");



        /*if( file_exists($image) ){
            $image = url("/public/hr_emp_official_image/".$emp->emp_id.".jpg");
        } else {
            $image = url("/public/hr_emp_official_image/avatar.png");
        }*/

        $img_base64_encoded = 'data:image/png;base64,' . base64_encode(file_get_contents($image));
        $imageContent = file_get_contents($img_base64_encoded);
        $path = tempnam(sys_get_temp_dir(), 'prefix');

        file_put_contents($path, $imageContent);

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(2, 3, "Emp No: HU/EP/" . $emp->emp_id);
        PDF::Text(2, 8, "Date: " . date('d-M-y'));


        $logo = public_path("/assets/images/hu_emp_profile.jpg");

        PDF::Image($logo, 45, 1, 15, 15, 'JPG', '', 'T', false, 0, '', false, false, 0, false, false, false);

        // get the current page break margin
        $bMargin = PDF::getBreakMargin();

        $auto_page_break = PDF::getAutoPageBreak();

        PDF::SetAutoPageBreak(false, 0);


        $img_file = public_path("/assets/images/logo-hu-20.jpg");


        //PDF::Image($img_file, 25, 70, 150, 150, 'PNG', '', 'T', false, 300, '', false, false, 0);
        PDF::Image($img_file, 18, 90, 170, 170, '', '', 'T', false, 0, '', false, false, 0, false, false, false);

        PDF::SetAutoPageBreak($auto_page_break, $bMargin);

        PDF::setPageMark();

        //PDF::Rect(0, 0, PDF::getPageWidth(),    PDF::getPageHeight(), 'DF', "",  array(220, 220, 200));
        PDF::Rect(0, 28, PDF::getPageWidth(), 49, 'DF', "", array(209, 226, 216));

        PDF::SetFont('helvetica', 'B', 23);
        PDF::Text(58, 3, "HAMDARD UNIVERSITY");

        // PDF::setCellHeightRatio(0.1);
        PDF::SetFont('helvetica', '', 19);
        PDF::Text(73, 11, "In Pursuit of Excellence");


        PDF::SetFont('helvetica', '', 12);
        //PDF::line(85,25,125,25);
        PDF::Text(88, 20, "Employee Profile");


        $style7 = array('width' => 0.2, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(229, 229, 229));
        PDF::line(0, 28, 210, 28, $style7);

        PDF::SetFont('helvetica', 'B', 20);
        PDF::Text(5, 30, $emp->emp_name . ' - ' . '(' . $emp->emp_id . ')');

        if ($emp->designation != '') {
            PDF::SetFont('helvetica', 'R', 12);
            PDF::Text(5, 39, $emp->designation);
        } else {
            PDF::SetFont('helvetica', 'R', 12);
            PDF::Text(5, 39, "Designation");
        }

        PDF::SetFont('helvetica', 'R', 11);
        PDF::Text(5, 44, "Born on " . date('d-M-y', strtotime($emp->dob)));

        //        PDF::SetFont('helvetica','I', 10);
        //        PDF::Text(12, 48, "(Verified ".$emp->emp_status.")");

        $cell = public_path("/assets/images/phone-icn.jpg");


        PDF::Image($cell, 5, 54, 5, 5, '', '', 'T', false, 0, '', false, false, 0, false, false, false);

        PDF::SetFont('helvetica', 'R', 12);
        PDF::Text(10, 54, $emp->cell_no . ", ");

        PDF::SetFont('helvetica', 'R', 12);
        PDF::Text(40, 54, $emp->house_phone_no);

        $mail = public_path("/assets/images/mail-icn.jpg");

        PDF::Image($mail, 5, 60, 5, 5, '', '', 'T', false, 0, '', false, false, 0, false, false, false);

        PDF::SetFont('helvetica', 'R', 12);
        PDF::Text(10, 60, $emp->official_email);

        $locationIcon = public_path("/assets/images/location-icn.jpg");

        PDF::Image($locationIcon, 5, 66, 5, 5, '', '', 'T', false, 0, '', false, false, 0, false, false, false);

        PDF::SetFont('helvetica', 'R', 12);
        PDF::MultiCell(140, 65, $emp->current_address, 0, 'L', 0, 1, 10, 66, true, 0, false, true, 0);
        PDF::Ln(2);

        PDF::StartTransform();
        // set clipping mask
        PDF::StarPolygon(180, 37, 22, 90, 3, 0, 1, 'CNZ');
        PDF::Image($image, 158, 15, 44, 44, 'JPG', '', '', true, 72);
        PDF::StopTransform();


        PDF::SetFont('helvetica', 'R', 11);
        PDF::Text(158, 66, "Joning Date: " . date('d-M-y', strtotime($emp->initial_joining_date)));

        $verifiedIcon = public_path("/assets/images/verified.jpg");

        //PDF::Image($verifiedIcon, 5, 66, 5, 5, '', '', 'T', false, 0, '', false, false, 0, false, false, false);

        PDF::StartTransform();
        // set clipping mask
        //        PDF::StarPolygon(140, 50, 13, 80, 3, 0, 1, 'CNZ');
        //        PDF::Image($verifiedIcon, 125, 35, 30, 30, 'JPG', '', '', true, 72);
        //        PDF::StopTransform();

        $style7 = array('width' => 0.2, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(229, 229, 229));
        PDF::line(0, 77, 210, 77, $style7);

        PDF::SetFont('helvetica', 'B', 15);
        PDF::Text(5, 85, "Faculty");

        PDF::SetFont('helvetica', 'R', 10);
        //PDF::Text(5, 93, $emp->faculty);
        PDF::MultiCell(55, 6, $emp->faculty, 0, 'L', 0, 1, 5, 93, true);

        PDF::SetFont('helvetica', 'B', 15);
        PDF::MultiCell(55, 85, "Department", 0, 'C', 0, 1, 83, 85, true);
        //PDF::Text(90, 85, "Department");

        PDF::SetFont('helvetica', 'R', 10);
        PDF::MultiCell(55, 6, $emp->department_name, 0, 'C', 0, 1, 83, 93, true);
        PDF::Ln(4);

        PDF::SetFont('helvetica', 'B', 15);
        PDF::Text(176, 85, "Emp ID");

        PDF::SetFont('helvetica', 'R', 14);
        PDF::Text(175, 91.4, $emp->emp_id);

        PDF::SetFont('helvetica', 'B', 9);
        PDF::Text(167.5, 98, "Password: ");

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(184, 98, $emp->plain_password);
        if (!empty($leaveHierarchy)) {

            PDF::SetFont('helvetica', 'B', 15);
            PDF::Text(5, 120, "Reporting Hierarchy");
        }


        $style7 = array('width' => 0.2, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
        PDF::line(5, 198, 50, 198, $style7);

        PDF::SetFont('helvetica', 'B', 15);
        PDF::Text(5, 200, "Human Resource");

        PDF::SetFont('helvetica', 'R', 10);
        PDF::MultiCell(55, 6, '(signature)', 0, 'L', 0, 1, 15, 205, true);


        $style8 = array('width' => 0.2, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
        PDF::line(92, 198, 129, 198, $style8);

        PDF::SetFont('helvetica', 'B', 15);
        PDF::MultiCell(55, 85, "Network Dept.", 0, 'C', 0, 1, 83, 200, true);

        PDF::SetFont('helvetica', 'R', 10);
        PDF::MultiCell(55, 6, '(signature)', 0, 'C', 0, 1, 83, 205, true);
        PDF::Ln(4);


        $style8 = array('width' => 0.2, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
        PDF::line(168, 198, 200, 198, $style8);

        PDF::SetFont('helvetica', 'B', 15);
        PDF::Text(175, 200, "AI Lab");

        PDF::SetFont('helvetica', 'R', 10);
        PDF::Text(175, 205, '(signature)');

        if (!empty($leaveHierarchy)) {


            PDF::writeHTMLCell(200, 85, 5, 128, $hierarchyTable, 0, 0, 0, true, '', true);
        }

        PDF::SetFont('helvetica', 'B', 10);
        PDF::Text(5, 155, 'UMS URL: https://ums.hamdard.edu.pk');


        // PDF::SetFont('helvetica', 'B', 10);
        // PDF::Text(5, 160, 'CMS URL: http://cms.hamdard.edu.pk');


        PDF::SetFont('helvetica', 'R', 10);
        PDF::MultiCell(200, 65, "Note: This is a system generated employee's profile, for internal use only in Hamdard University", 0, 'C', 0, 1, 10, 280, true, 0, false, true, 0);



        // ---------------------------------------------------------

        //Close and output PDF document
        PDF::Output('HU-employee-basic-profile.pdf', 'D');
        //PDF::Output('HU-employee-basic-profile.pdf', 'I');

        //============================================================+
        // END OF FILE
        //============================================================+
        //Waqar
    }


    public function addMembershipEmp(Request $request)
    {
        $post['EMP_ID'] = $request->get('add_memberships_emp_id');
        $post['TITLE'] = $request->get('add_memberships_title');
        $post['INSTITUTE'] = $request->get('add_memberships_institute');
        $post['DATA_AWARDED'] = $request->get('add_memberships_date_awarded');
        $post['VALID_TILL'] = $request->get('add_memberships_valid_till');

        DB::table('employee_memberships')->insert($post);

        $membership = DB::select(" select
                                   ROWIDTOCHAR(ROWID) as id, sno, title, institute, data_awarded, valid_till, emp_id
                                  from employee_memberships where emp_id = '" . $post['EMP_ID'] . "' ");

        $record = '';
        $ldate = '';

        foreach ($membership as $key => $od):
            if ($od->valid_till != null) {
                $ldate = date('d-M-y', strtotime($od->valid_till));
            } else {
                $ldate = '';
            }
            $record .= "<tr>
                            <td id=\"mTitle_" . $key . "\" class=\"title\">" . $od->title . "</td>
                            <td id=\"mInstitute_" . $key . "\">" . $od->institute . "</td>
                            <td id=\"mDawarded_" . $key . "\">" . date('d-M-y', strtotime($od->data_awarded)) . "</td>
                            <td id=\"mValid_" . $key . "\">" . $ldate . "</td>
                            <td>
                                 <a href=\"javascript:\" onclick=\"editMembership('" . $key . "', '" . $od->id . "');\">
                                    Edit
                                 </a>
                            </td>
                        </tr>";

        endforeach;
        return $record;
    }

    public function addSupervisionEmp(Request $request)
    {
        $post['EMP_ID'] = $request->get('add_supervision_emp_id');
        $post['TITLE'] = $request->get('add_supervision_title');
        $post['INSTITUTE'] = $request->get('add_supervision_institute');
        $post['DATE_SUPERVISED'] = $request->get('add_supervision_date_supervised');
        $post['STUDENT_TYPE'] = $request->get('add_supervision_type');

        DB::table('supervision_of_students')->insert($post);

        $supervision = DB::select(" select
                                   ROWIDTOCHAR(ROWID) as id, sno, title, institute, date_supervised, student_type, emp_id
                                  from supervision_of_students where emp_id = '" . $post['EMP_ID'] . "' ");

        $record = '';
        $ldate = '';

        foreach ($supervision as $key => $od):
            if ($od->date_supervised != null) {
                $ldate = date('d-M-y', strtotime($od->date_supervised));
            } else {
                $ldate = '';
            }
            $record .= "<tr>
                            <td id=\"sTitle_" . $key . "\" class=\"title\">" . $od->title . "</td>
                            <td id=\"sInstitute_" . $key . "\">" . $od->institute . "</td>
                            <td id=\"sDsupervised_" . $key . "\">" . $ldate . "</td>
                            <td id=\"sStype_" . $key . "\">" . $od->student_type . "</td>
                            <td>
                                 <a href=\"javascript:\" onclick=\"editSupervision('" . $key . "', '" . $od->id . "');\">
                                    Edit
                                 </a>
                            </td>
                        </tr>";

        endforeach;
        return $record;
    }

    public function addActivityEmp(Request $request)
    {
        $post['EMP_ID'] = $request->get('add_activity_emp_id');
        $post['TITLE'] = $request->get('add_activity_title');
        $post['INSTITUTE'] = $request->get('add_activity_institute');
        $post['START_DATE'] = $request->get('add_activity_start_date');
        $post['END_DATE'] = $request->get('add_activity_end_date');

        DB::table('service_activity')->insert($post);

        $activity = DB::select(" select
                                   ROWIDTOCHAR(ROWID) as id, sno, title, institute, start_date, end_date, emp_id
                                  from service_activity where emp_id = '" . $post['EMP_ID'] . "' ");

        $record = '';
        $ldate = '';

        foreach ($activity as $key => $od):
            if ($od->start_date != null) {
                $ldate = date('d-M-y', strtotime($od->start_date));
            } else {
                $ldate = '';
            }

            if ($od->end_date != null) {
                $eDate = date('d-M-y', strtotime($od->end_date));
            } else {
                $eDate = '';
            }
            $record .= "<tr>
                            <td id=\"aTitle_" . $key . "\" class=\"title\">" . $od->title . "</td>
                            <td id=\"aInstitute_" . $key . "\">" . $od->institute . "</td>
                            <td id=\"aSdate_" . $key . "\">" . $ldate . "</td>
                            <td id=\"aEdate_" . $key . "\">" . $eDate . "</td>
                            <td>
                                 <a href=\"javascript:\" onclick=\"editActivity('" . $key . "', '" . $od->id . "');\">
                                    Edit
                                 </a>
                            </td>
                        </tr>";

        endforeach;
        return $record;
    }


    public function addInterestEmp(Request $request)
    {
        $post['EMP_ID'] = $request->get('add_interest_emp_id');
        $post['PARA'] = $request->get('add_interest_para');

        $interest = DB::select(" select
                                   ROWIDTOCHAR(ROWID) as id, para, emp_id
                                  from brief_state where emp_id = '" . $post['EMP_ID'] . "' ");

        if (count($interest) < 1) {
            DB::table('brief_state')->insert($post);

            $record = '';
            $ldate = '';

            foreach ($interest as $key => $od):

                $record .= "<tr>
                            <td id=\"iPara_" . $key . "\" class=\"title\">" . $od->para . "</td>
                            <td>
                                 <a href=\"javascript:\" onclick=\"editInterest('" . $key . "', '" . $od->id . "');\">
                                    Edit
                                 </a>
                            </td>
                        </tr>";

            endforeach;
            return $record;
        } else {
            return "No Data";
        }
    }


    public function addRgcEmp(Request $request)
    {
        $post['EMP_ID'] = $request->get('add_rgc_emp_id');
        $post['TITLE'] = $request->get('add_rgc_title');
        $post['INSTITUTE'] = $request->get('add_rgc_institute');
        $post['START_DATE'] = $request->get('add_rgc_start_date');
        $post['AMOUNT_AWARDED'] = $request->get('add_rgc_amount_awarded');

        DB::table('research_grants_contracts')->insert($post);

        $rgc = DB::select(" select
                                   ROWIDTOCHAR(ROWID) as id, sno, title, institute, start_date, amount_awarded, emp_id
                                  from research_grants_contracts where emp_id = '" . $post['EMP_ID'] . "' ");

        $record = '';
        $ldate = '';

        foreach ($rgc as $key => $od):
            if ($od->start_date != null) {
                $ldate = date('d-M-y', strtotime($od->start_date));
            } else {
                $ldate = '';
            }

            $record .= "<tr>
                            <td id=\"rgcTitle_" . $key . "\" class=\"title\">" . $od->title . "</td>
                            <td id=\"rgcInstitute_" . $key . "\">" . $od->institute . "</td>
                            <td id=\"rgcSdate_" . $key . "\">" . $ldate . "</td>
                            <td id=\"rgcAawarded_" . $key . "\">" . $od->amount_awarded . "</td>
                            <td>
                                 <a href=\"javascript:\" onclick=\"editRgc('" . $key . "', '" . $od->id . "');\">
                                    Edit
                                 </a>
                            </td>
                        </tr>";

        endforeach;
        return $record;
    }


    public function addAccomplishmentEmp(Request $request)
    {
        $post['EMP_ID'] = $request->get('add_accomplishments_emp_id');
        $post['TITLE'] = $request->get('add_accomplishments_title');
        $post['INSTITUTE'] = $request->get('add_accomplishments_institute');
        $post['DATE_OF_ACCOMPLISHMENT'] = $request->get('add_accomplishments_date');

        DB::table('other_research_accomplishments')->insert($post);

        $accomplishment = DB::select(" select
                                   ROWIDTOCHAR(ROWID) as id, sno, title, institute, date_of_accomplishment, emp_id
                                  from other_research_accomplishments where emp_id = '" . $post['EMP_ID'] . "' ");

        $record = '';
        $ldate = '';

        foreach ($accomplishment as $key => $od):
            if ($od->date_of_accomplishment != null) {
                $ldate = date('d-M-y', strtotime($od->date_of_accomplishment));
            } else {
                $ldate = '';
            }

            $record .= "<tr>
                            <td id=\"accomplishmentsTitle_" . $key . "\" class=\"title\">" . $od->title . "</td>
                            <td id=\"accomplishmentsInstitute_" . $key . "\">" . $od->institute . "</td>
                            <td id=\"accomplishmentsDate_" . $key . "\">" . $ldate . "</td>
                            <td>
                                 <a href=\"javascript:\" onclick=\"editAccomplishments('" . $key . "', '" . $od->id . "');\">
                                    Edit
                                 </a>
                            </td>
                        </tr>";

        endforeach;
        return $record;
    }


    public function addPresentationEmp(Request $request)
    {
        $post['EMP_ID'] = $request->get('add_presentation_emp_id');
        $post['TITLE'] = $request->get('add_presentation_title');
        $post['INSTITUTE'] = $request->get('add_presentation_institute');
        $post['DATE_PRESENTED'] = $request->get('add_presentation_date');

        DB::table('professional_presentations')->insert($post);

        $presentation = DB::select(" select
                                   ROWIDTOCHAR(ROWID) as id, sno, title, institute, date_presented, emp_id
                                  from professional_presentations where emp_id = '" . $post['EMP_ID'] . "' ");

        $record = '';
        $ldate = '';

        foreach ($presentation as $key => $od):
            if ($od->date_presented != null) {
                $ldate = date('d-M-y', strtotime($od->date_presented));
            } else {
                $ldate = '';
            }

            $record .= "<tr>
                            <td id=\"presentationTitle_" . $key . "\" class=\"title\">" . $od->title . "</td>
                            <td id=\"presentationInstitute_" . $key . "\">" . $od->institute . "</td>
                            <td id=\"presentationDate_" . $key . "\">" . $ldate . "</td>
                            <td>
                                 <a href=\"javascript:\" onclick=\"editPresentation('" . $key . "', '" . $od->id . "');\">
                                    Edit
                                 </a>
                            </td>
                        </tr>";

        endforeach;
        return $record;
    }


    public function editEmpProfile(Request $request)
    {
        $user_id = $request->session()->get('userinfo')->emp_id;

        $profile_status = DB::table('employees')->select('profile_status')->where('emp_id', $user_id)->first();


        $name_title = DB::table('name_title')->select('*')->get();

        $blood_group = DB::table('blood_groups')->select('*')->get();

        $province = DB::table('province')->select('*')->get();

        $city = DB::table('city')->select('*')->orderBy('city', 'ASC')->get();

        $nationality = DB::table('nationality')->select('*')->get();

        $projects = DB::table('projects')->select('*')->orderBy('project', 'ASC')->get();

        $faculties = DB::table('faculties')->select('*')->orderBy('faculty', 'ASC')->get();

        $faculty_institute = DB::table('faculty_institutes')->select('*')->orderBy('institute_name', 'ASC')->get();

        $departments = DB::table('departments')->select('*')->orderBy('department_name', 'ASC')->get();

        $qualification = DB::table('emp_qualification')->select('*')->orderBy('qualification', 'ASC')->get();


        $subject = DB::table('emp_qualification_subject')->select('*')->orderBy('sub_name', 'ASC')->get();

        //$emp = DB::table('employees')->select('*')->where('EMP_ID','1004851')->first();
        $emp = DB::table('employees')
            ->select('employees.*')
            ->where(['EMP_ID' => $user_id])
            ->first();

        if ($emp->grade == '') {
            $emp->grade = 1;
        } else {
            $emp->grade = $emp->grade;
        }

        if ($emp->payscale == '') {
            $emp->payscale = 1;
        } else {
            $emp->payscale = $emp->payscale;
        }


        $emp_appointment = DB::table('employees')
            ->join('appointment_nature', 'appointment_nature.appointment_nature_id', '=', 'employees.appointment_nature_id')
            ->select('appointment_nature.appointment_nature')
            ->where(['employees.EMP_ID' => $user_id])
            ->get();
        //dd($emp_appointment[0]->appointment_nature);
        $empDepartment = DB::table('departments')->select('*')->where('department_id', '=', $emp->department_id)->first();
        $empDesignation = DB::table('emp_designation')->select('*')->where('designation_id', '=', $emp->designation_id)->first();
        $empFaculty = DB::table('faculties')->select('*')->where('faculty_id', '=', $emp->faculty_id)->first();
        $empCampus = DB::table('projects')->select('*')->where('project_id', '=', $emp->project_id)->first();

        $emp_status = array('Active', 'Resign', 'Left', 'Release', 'Retire', 'Terminated', 'Death');

        $bank = DB::table('bank')->select('*')->get();
        //dd($last_qualification);
        $category = array(
            'Teaching' => 'Teaching',
            'Non Teaching' => 'Non Teaching',
            'Teaching Other' => 'Teaching Other',
            'Non Teaching Other' => 'Non Teaching Other'
        );

        $payment_mode = array(
            'Cheque' => 'Cheque',
            'Online' => 'Online',
            'Cash' => 'Cash'
        );

        $last_qualification = array(
            'middle' => 'middle',
            'matric' => 'matric',
            'intermediate' => 'intermediate',
            'graduation' => 'graduation',
            'master' => 'master',
            'mphil' => 'mphil',
            'phd' => 'phd'
        );


        $appointment_nature = DB::table('appointment_nature')->select('*')->orderBy('appointment_nature', 'ASC')->get();

        $designation = DB::table('emp_designation')->select('*')->orderBy('designation', 'ASC')->get();

        $employees = DB::table('employees')->select('*')->orderBy('emp_name', 'ASC')->get();

        $leaving_type = DB::table('emp_leaving_type')->select('*')->orderBy('leaving_type', 'ASC')->get();

        $other_designation = DB::table('employees_other_designation')
            ->select('*')
            ->join('emp_designation', 'employees_other_designation.designation_id', '=', 'emp_designation.designation_id')
            ->join('projects', 'employees_other_designation.project_id', '=', 'projects.project_id')
            ->join('faculties', 'employees_other_designation.faculty_id', '=', 'faculties.faculty_id')
            ->leftJoin('departments', 'employees_other_designation.department_id', '=', 'departments.department_id')
            ->where('emp_id', '=', $user_id)
            ->get();


        $qualification_detail = DB::table('employees_qualification_detail')
            ->select('*')
            ->join('emp_qualification', 'employees_qualification_detail.qualification_id', '=', 'emp_qualification.qualification_id')
            ->join('emp_qualification_subject', 'employees_qualification_detail.sub_id', '=', 'emp_qualification_subject.sub_id')
            ->where('emp_id', '=', $user_id)
            ->get();

        $experience_detail = DB::table('employees_experience_detail')
            ->select('*')
            ->where('emp_id', '=', $user_id)
            ->get();

        $research_detail = DB::table('employees_research_detail')
            ->select('*')
            ->where('emp_id', '=', $user_id)
            ->get();

        $award_detail = DB::table('honors_award')
            ->select('*')
            ->where('emp_id', '=', $user_id)
            ->get();

        //DB::connection()->enableQueryLog();
        $salary = DB::table('grade_basic_salary')
            ->select('*')
            ->where('grade', '=', $emp->grade)
            ->where('payscale', '=', $emp->payscale)
            ->where('job_type', '=', $emp->category)
            ->where('project_id', '=', $emp->project_id)
            ->first();
        //dd(DB::getQueryLog());

        $salary_allowance = DB::table('grade_allowances')
            ->select('*')
            ->join('emp_allowance', 'grade_allowances.allowance_id', '=', 'emp_allowance.allowance_id')
            ->where('grade_allowances.grade', '=', $emp->grade)
            ->where('grade_allowances.job_type', '=', $emp->category)
            ->where('grade_allowances.project_id', '=', $emp->project_id)
            ->where('emp_allowance.allowance_name', '!=', "PHD")
            ->get();

        $salary_allowance_phd = DB::table('grade_allowances')
            ->select('*')
            ->join('emp_allowance', 'grade_allowances.allowance_id', '=', 'emp_allowance.allowance_id')
            ->where('grade_allowances.grade', '=', $emp->grade)
            ->where('grade_allowances.job_type', '=', $emp->category)
            ->where('grade_allowances.project_id', '=', $emp->project_id)
            ->where('emp_allowance.allowance_name', '=', "PHD")
            ->first();

        $constant_allowance = DB::table('employees_allowance')
            ->select('*')
            ->join('emp_allowance', 'employees_allowance.allowance_id', '=', 'emp_allowance.allowance_id')
            ->where('employees_allowance.emp_id', '=', $user_id)
            ->where('emp_allowance.allowance_type', '=', 'Constant Allowances')
            ->get();

        $cAllowanceTotal = 0;
        foreach ($constant_allowance as $ca) {
            $cAllowanceTotal += $ca->amount;
        }

        $deduction = DB::table('employees_deduction')
            ->select('*')
            ->join('emp_deduction', 'employees_deduction.deduction_id', '=', 'emp_deduction.deduction_id')
            ->where('employees_deduction.emp_id', '=', $user_id)
            ->where('emp_deduction.deduction_type', '=', 'Fixed')
            ->get();

        $deductionTotal = 0;
        foreach ($deduction as $deduct) {
            $deductionTotal += $deduct->net_amount;
        }

        $emp_allowance = DB::table('emp_allowance')
            ->select('*')
            ->where('allowance_type', '=', 'Constant Allowances')
            ->get();

        $totalSalary = 0;
        $perAmount = 0;
        foreach ($salary_allowance as $sa) {

            if ($sa->amount == null) {
                $perAmount += isset($salary->basic_salary) ? $salary->basic_salary : 0.00 / 100 * $sa->per;
                $totalSalary += $sa->amount + $perAmount;
            } else {
                $totalSalary += $sa->amount;
            }
        }

        $emp_dependent = DB::table('emp_dependent')
            ->select('*')
            ->where('emp_id', '=', $user_id)
            ->get();

        $emp_vaccination = DB::table('emp_vaccination')
            ->select('*')
            ->where('emp_id', '=', $user_id)
            ->get();


        $membership = DB::select(" select
                                   ROWIDTOCHAR(ROWID) as id, sno, title, institute, data_awarded, valid_till, emp_id
                                  from employee_memberships where emp_id = '" . $user_id . "' ");


        $supervision = DB::select(" select
                                   ROWIDTOCHAR(ROWID) as id, sno, title, institute, date_supervised, student_type, emp_id
                                  from supervision_of_students where emp_id = '" . $user_id . "' ");


        $activity = DB::select(" select
                                   ROWIDTOCHAR(ROWID) as id, sno, title, institute, start_date, end_date, emp_id
                                  from service_activity where emp_id = '" . $user_id . "' ");


        $interest = DB::select(" select
                                   ROWIDTOCHAR(ROWID) as id, para, emp_id
                                  from brief_state where emp_id = '" . $user_id . "' ");


        $rgc = DB::select(" select
                                   ROWIDTOCHAR(ROWID) as id, sno, title, institute, start_date, amount_awarded, emp_id
                                  from research_grants_contracts where emp_id = '" . $user_id . "' ");


        $accomplishments = DB::select(" select
                                   ROWIDTOCHAR(ROWID) as id, sno, title, institute, date_of_accomplishment, emp_id
                                  from other_research_accomplishments where emp_id = '" . $user_id . "' ");


        $presentation = DB::select(" select
                                   ROWIDTOCHAR(ROWID) as id, sno, title, institute, date_presented, emp_id
                                  from professional_presentations where emp_id = '" . $user_id . "' ");


        return view("emp_dashboard.emp_profile")->with([
            'nTitle' => $name_title,
            'bGroup' => $blood_group,
            'province' => $province,
            'city' => $city,
            'nationality' => $nationality,
            'projects' => $projects,
            'faculties' => $faculties,
            'faculty_institute' => $faculty_institute,
            'departments' => $departments,
            'qualification' => $qualification,
            'subject' => $subject,
            'emp' => $emp,
            'emp_status' => $emp_status,
            'appointment_nature' => $appointment_nature,
            'bank' => $bank,
            'category' => $category,
            'payment_mode' => $payment_mode,
            'other_designation' => $other_designation,
            'qualification_detail' => $qualification_detail,
            'experience_detail' => $experience_detail,
            'research_detail' => $research_detail,
            'award_detail' => $award_detail,
            'salary' => $salary,
            'salary_allowance' => $salary_allowance,
            'totalSalary' => $totalSalary,
            'salary_allowance_phd' => $salary_allowance_phd,
            'constant_allowance' => $constant_allowance,
            'cAllowanceTotal' => $cAllowanceTotal,
            'deduction' => $deduction,
            'deductionTotal' => $deductionTotal,
            'emp_allowance' => $emp_allowance,
            'emp_dependent' => $emp_dependent,
            'emp_vaccination' => $emp_vaccination,
            'designation' => $designation,
            'employees' => $employees,
            'last_qualification' => $last_qualification,
            'empDepartment' => $empDepartment,
            'empFaculty' => $empFaculty,
            'empCampus' => $empCampus,
            'leaving_type' => $leaving_type,
            'empDesignation' => $empDesignation,
            'emp_appointment' => $emp_appointment[0],
            'membership' => $membership,
            'supervision' => $supervision,
            'activity' => $activity,
            'interest' => $interest,
            'rgc' => $rgc,
            'accomplishments' => $accomplishments,
            'presentation' => $presentation,
            'profile_status' => $profile_status
        ]);
    }


    public function updateEmpProfile(Request $request)
    {

        $post['NIC_EXPIRY_DATE'] = $request->cnic_exp_date;
        $post['RELIGION'] = $request->religion;
        $post['CELL_NO'] = $request->emp_cell_no;
        $post['HOUSE_PHONE_NO'] = $request->house_phone;
        $post['OFFICIAL_EMAIL'] = $request->official_email;
        $post['PERSONAL_EMAIL'] = $request->personal_email;
        $post['GENDER'] = $request->gender;
        $post['MARITAL_STATUS'] = $request->m_status;
        $post['BLOOD_GROUP_ID'] = $request->blood_group;
        $post['PROVINCE_ID'] = $request->province;
        $post['CITY_ID'] = $request->city;
        $post['NATIONALITY_ID'] = $request->nationality;
        $post['PERMANENT_ADDRESS'] = $request->p_address;
        $post['CURRENT_ADDRESS'] = $request->c_address;
        $post['PROJECT_ID'] = $request->campus;
        $post['FACULTY_ID'] = $request->faculty;
        $post['INSTITUTE_ID'] = $request->institute_id;
        $post['DEPARTMENT_ID'] = $request->department;

        DB::table('employees')->where('emp_id', $request->emp_id)->update($post);

        return redirect('/edit/employee/' . $request->emp_id)->with('status', 'Employee updated successfully');
    }


    public function lockEmpProfile(Request $request)
    {
        $user_id = $request->session()->get('userinfo')->emp_id;
        $post['PROFILE_STATUS'] = 'Locked';

        DB::table('employees')->where('emp_id', $user_id)->update($post);

        echo 'Profile updated successfully';
    }


    public function empContractExpire(Request $request)
    {

        /*try {

        } catch (\Exception $e) {
            dd($e->getMessage()); // Output any error message
        }*/

        $query = DB::select("SELECT e.emp_id, e.emp_name, e.from_date, e.to_date, e.emp_status, p.project
                    FROM employees e
                    JOIN projects p ON p.project_id = e.project_id
                    WHERE e.emp_status = 'Active'
                    AND to_date <= to_date(sysdate)");

        return view("emp_dashboard.contract_expired_listing")->with(['data' => $query]);
    }


    public function empCnicExpire(Request $request)
    {
        $query = DB::select("SELECT e.emp_id, e.emp_name, e.nic_expiry_date, e.emp_status, p.project
                    FROM employees e
                    JOIN projects p ON p.project_id = e.project_id
                    WHERE e.emp_status = 'Active'
                    AND nic_expiry_date <= sysdate");

        return view("emp_dashboard.nic_expired_listing")->with(['data' => $query]);
    }



    public function updateEmpVaccine(Request $request)
    {
        $post['EMP_ID'] = $request->get('add_emp_dose_emp_id');
        $post['UPDATED_BY'] = $request->session()->get('userinfo')->emp_id;
        $post['EMP_DOSE_NO'] = $request->get('update_emp_dose');
        $post['EMP_DOSE_NAME'] = $request->get('update_emp_dose_name');
        $post['EMP_DOSE_DATE'] = $request->get('update_emp_dose_date');
        $update_emp_rowid = $request->get('update_emp_rowid');

        $user_id = $post['EMP_ID'];

        /* try {
            DB::table('emp_vaccination')
                ->where('emp_id', $post['EMP_ID'])
                ->where('rowid', $update_emp_rowid)
                ->update([
                    'EMP_ID' => $post['EMP_ID'],
                    'UPDATED_BY' => $post['UPDATED_BY'],
                    'EMP_DOSE_NO' => $post['EMP_DOSE_NO'],
                    'EMP_DOSE_NAME' => $post['EMP_DOSE_NAME'],
                    'EMP_DOSE_DATE' => '01-JAN-22',
                ]);
        } catch (\Exception $e) {
            dd($e->getMessage()); // Output any error message
        }*/


        $emp_vaccination = DB::select("select id, emp_id, emp_dose_no, emp_dose_name, emp_dose_date, updated_by
from emp_vaccination
where emp_id = '$user_id'");

        $record = '';
        $key = 0;

        foreach ($emp_vaccination as $od):

            $record .= "<tr>
                            <td class=\"title\" id=\"dose_no_" . $key . "\">" . $od->emp_dose_no . "</td>
                            <td id=\"dose_name_" . $key . "\">" . $od->emp_dose_name . "</td>
                            <td id=\"dose_date_" . $key . "\">" . date('d-M-y', strtotime($od->emp_dose_date)) . "</td>
                            <td>
                                 <a href=\"javascript:\" onclick=\"editVaccination(" . $key . ", '" . $od->emp_dose_no . "', '" . $od->id . "');\">
                                    Edit
                                 </a>
                                 &nbsp; | &nbsp;
                                 <a href=\"javascript:\" onclick=\"deleteVaccination(" . $key . ", '" . $od->emp_dose_no . "', " . $od->emp_id . ", '" . $od->id . "');\">
                                    Delete
                                 </a>
                            </td>
                        </tr>";
            $key++;
        endforeach;
        return $record;
    }


    public function uploadEmpProfileImage(Request $request)
    {

        $request->validate([
            'image_file' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048', // Adjust validation rules as needed
        ]);

        $emp_id = $request->get('emp_id');

        $filename = $request->file('image_file')->getClientOriginalName();
        //$filename = uniqid() . '_' . $filename;
        $filename = $emp_id . '.' . $request->file('image_file')->getClientOriginalExtension();

        $destinationPath = public_path('/profile_images');
        $request->file('image_file')->move($destinationPath, $filename);

        return response()->json([
            'success' => true,
            'message' => 'Image uploaded successfully!',
            'filename' => $filename, // Include relevant data in the response
        ]);
    }



    public function uploadEmpProfileDocument(Request $request)
    {

        $request->validate([
            'add_emp_document_upload' => 'required|mimes:jpeg,docx,jpg,pdf|max:2048', // Adjust validation rules as needed
        ]);

        $emp_id = $request->get('add_emp_document_emp_id');

        $filename = $request->file('add_emp_document_upload')->getClientOriginalName();
        //$filename = uniqid() . '_' . $filename;
        $filename = $emp_id . '_' . uniqid() . '.' . $request->file('add_emp_document_upload')->getClientOriginalExtension();

        $destinationPath = public_path('/hr_emp_document/' . $emp_id . '/');
        $request->file('add_emp_document_upload')->move($destinationPath, $filename);

        DB::table('employee_profile')
            ->insert(['emp_id' => $emp_id, 'name' => $filename]);


        $emp_document = DB::select("select * from employee_profile where emp_id = '$emp_id'");

        $record = '';
        $key = 0;

        foreach ($emp_document as $od):

            $fileUrl = url('/public/hr_emp_document/' . $od->emp_id . '/' . $od->name);

            $record .= "<tr>
                            <td>" . $od->name . "</td>
                            <td>
                                <a href=\"" . $fileUrl . "\" target=\"_blank\">
                                    Download
                                </a>
                            </td>
                            <td>
                                 <a href=\"javascript:\" onclick=\"deleteDocument(" . $od->emp_id . ", '" . $od->name . "');\">
                                    Delete
                                 </a>
                            </td>
                        </tr>";
            $key++;
        endforeach;

        return response()->json([
            'success' => true,
            'message' => 'Document uploaded successfully!',
            'filename' => $filename, // Include relevant data in the response
            'data' => $record
        ]);
    }


    public function convocation2024()
    {

        // set document information
        PDF::SetAuthor('HAMDARD UNIVERSITY');
        PDF::SetTitle('Convocation2024');
        PDF::SetSubject('TCPDF Tutorial');
        PDF::SetKeywords('TCPDF, PDF, example, test, guide');

        // remove default header/footer
        PDF::setPrintHeader(false);
        PDF::setPrintFooter(false);

        // set margins
        PDF::SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);

        // set auto page breaks
        PDF::SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

        // set image scale factor
        PDF::setImageScale(PDF_IMAGE_SCALE_RATIO);

        // add a page
        PDF::AddPage();

        $style = array(
            'border' => 0,
            'vpadding' => 'auto',
            'hpadding' => 'auto',
            'fgcolor' => array(0, 0, 0),
            'bgcolor' => false, //array(255,255,255)
            'module_width' => 1, // width of a single module in points
            'module_height' => 1 // height of a single module in points
        );
        $code = 'https://hamdard.edu.pk/convocation2024';
        PDF::write2DBarcode($code, 'QRCODE,Q', 10, 10, 50, 50, $style, 'N');

        PDF::Output('HU-convocation2024.pdf', 'I');
    }


    public function familyDetailsList(Request $request)
    {
        $user_id = $request->session()->get('userinfo')->emp_id;
        $details = DB::select("select * from employee_family_details where emp_id='" . $user_id . "'");
        //$check=DB::select("select * from employee_family_details where emp_id='".$user_id."'");
        return view('emp_dashboard.family_details_list')->with(['details' => $details]);
    }

    public function familyDetailsListForm()
    {

        return view('emp_dashboard.family_detail_form');
    }

    public function familyDetailsListFormSubmit(Request $request)
    {

        // dd($request->all());
        $rules = [
            'adv.*.relation' => 'required|filled',
            'adv.*.name' => 'required|filled',
            'adv.*.dob_date' => 'required|filled',
            //  'adv.*.cnic' => 'required|filled',
        ];
        $sn_no = DB::table('employee_family_details')->max('s_no');
        $sn_no = $sn_no + 1;
        $customMessages = [
            'adv.*.relation.required' => 'Relation is required in row :row.',
            'adv.*.name.required' => 'Name is required in row :row.',
            'adv.*.dob_date.required' => 'DOB is required in row :row.',
            //  'adv.*.cnic.required' => 'Cnic/B-Form is required in row :row.',
        ];
        $validator = Validator::make($request->all(), $rules, $customMessages);

        if ($validator->fails()) {
            $errors = $validator->errors();
            $rowErrors = [];

            foreach ($errors->keys() as $key) {
                $row = explode('.', $key);
                $rowIndex = count($row) > 1 ? $row[1] + 1 : null;
                $rowErrors[$key] = str_replace(':row', $rowIndex, $errors->first($key));
            }

            return response()->json([
                'status' => false,
                'message' => $validator->errors()->all()
            ]);
        }
        // dd($request->all());

        $userprofile = $request->session()->get('userinfo');
        //dd($userprofile->emp_id);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => $validator->errors()->all()
            ]);
        }

        try {
            DB::beginTransaction();

            if ($request->has('adv') && is_array($request->adv)) {

                foreach ($request->adv as $index => $row) {
                    $tableData = [
                        's_no' => $sn_no,
                        'emp_id' => $userprofile->emp_id,
                        'name' => $row['name'],
                        'dob' => $row['dob_date'],
                        'relation' => $row['relation'],
                        // 'cnic_b_form' => $row['cnic'],
                        'age' => $row['age'],
                        "created_at" => Carbon::now(),
                        "updated_at" => Carbon::now()

                    ];
                    $sn_no++;
                    // dd($tableData);
                    $insertedtableData = DB::table('employee_family_details')->insert($tableData);
                    if (!$insertedtableData) {
                        throw new \Exception('Failed to insert row ' . ($index + 1));
                    }
                }
            }

            DB::commit();
            return response()->json([
                'status' => true,
                'message' => 'Information Saved Successfully!'

            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            $error = [
                'message' => 'unexpected Exception'
            ];

            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),

            ]);
        }
    }


    public function hrFamilyDetailsList()
    {
        $hr_details = DB::select("select emp_id,name,relation,dob,cnic_b_form,created_at from employee_family_details order by emp_id");
        return view("emp_dashboard.hr_emp_family_insurance")->with(['hr_details' => $hr_details]);
    }


    public function uqfg_register()
    {
        // dd(1);
        $user = Auth::user();
        $emp_ids = UqrList::where('status', '1')->pluck('emp_id')->toArray();



        if ($user->category == 'Non Teaching' && !in_array($user->emp_id, $emp_ids)) {
            abort(403);
        }
        $inactive = UqFLg::where('emp_id', Auth::user()->emp_id)->where('status', '0')->first();
        if ($inactive) {
            return view('acl_old_new.access_denied_qb');
        }

        $exists = UqFLg::where('emp_id', Auth::user()->emp_id)->where('status', '1')->first();

        if (!$exists) {
            $google2fa = new Google2FA();
            $secret = $google2fa->generateSecretKey();

            // Save secret in session temporarily
            session(['google2fa_secret' => $secret]);

            $qrCodeUrl = $google2fa->getQRCodeInline(
                'login-UMS' . Carbon::now(),
                Auth::user()->emp_name ?? Auth::user()->official_email,
                $secret
            );

            return view('uqfg.register', compact('qrCodeUrl', 'secret'));
        } else {

            return redirect()->route('uqfg.verify');
        }
    }

    public function uqfg_storeSecret(Request $request)
    {


        $user = Auth::user();
        $inactive = UqFLg::where('emp_id', Auth::user()->emp_id)->where('status', '0')->first();
        if ($inactive) {
            return view('acl_old_new.access_denied_qb');
        }
        $emp_ids = UqrList::where('status', '1')->pluck('emp_id')->toArray();

        if ($user->category == 'Non Teaching' && !in_array($user->emp_id, $emp_ids)) {
            abort(403);
        }
        $exists = UqFLg::where('emp_id', $user->emp_id)->where('status', '1')->first();

        if (!$exists) {

            $google2fa = new Google2FA();
            $isValid = $google2fa->verifyKey($request->secret, $request->otp, 2);

            if (!$isValid) {
                return redirect()->back()->withErrors(['error' => 'OTP invalid Please try again.']);
            } else {


                UqFLg::create([
                    'emp_id' => $user->emp_id,
                    'faculty_id' => $user->faculty_id,
                    'project_id' => $user->project_id,
                    'google2fa_secret' => $request->secret,
                    'status' => '1',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                    'DNWCLUE_VERIFIED_AT' => Carbon::now(),
                ]);
            }
            return redirect()->route('uqfg.verify');
        } else {

            return redirect()->route('uqfg.verify');
        }
    }

    public function uqfg_showVerifyForm()
    {
        $inactive = UqFLg::where('emp_id', Auth::user()->emp_id)->where('status', '0')->first();
        if ($inactive) {
            return view('acl_old_new.access_denied_qb');
        }
        $user = Auth::user();
        $secretRecord =  UqFLg::where('emp_id', $user->emp_id)->where('status', '1')->first();
        // dd($secretRecord);
        if (!$secretRecord) {
            return redirect()->route('uqfg.get.register');
        }
        $emp_ids = UqrList::where('status', '1')->pluck('emp_id')->toArray();

        if ($user->category == 'Non Teaching' && !in_array($user->emp_id, $emp_ids)) {
            abort(403);
        }

        return view('uqfg.verify');
    }

    public function uqfg_verifyCode(Request $request)
    {
        // dd($request->all());
        $inactive = UqFLg::where('emp_id', Auth::user()->emp_id)->where('status', '0')->first();
        if ($inactive) {
            return view('acl_old_new.access_denied_qb');
        }
        $user = Auth::user();
        $secretRecord =  UqFLg::where('emp_id', $user->emp_id)->where('status', '1')->first();
        // dd($secretRecord);
        if (!$secretRecord) {
            return redirect()->route('uqfg.get.register');
        }

        $request->validate(['otp' => 'required']);
        $google2fa = new Google2FA();


        $getKey = UqFLg::where('emp_id', $user->emp_id)->where('status', '1')->first();
        $valid = $google2fa->verifyKey($getKey->google2fa_secret, $request->otp, 2);
        //    dd($valid);
        if ($valid) {
            session(['2fa_passed' => true]);
            return redirect('/dashboard');
        } else {
            return redirect()->back()->withErrors(['error' => 'OTP invalid Please try again.']);
        }
    }
} //End of file
