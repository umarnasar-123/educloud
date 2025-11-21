<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreNameTitlesPost;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HrEmployeeManagementController extends Controller
{
    public function titleList()
    {

        $emp_titles = DB::select("select nt.name_title_id,nt.name_title,count(emp.emp_id) id  from employees emp,name_title nt
  where  emp.name_title_id=nt.name_title_id and emp_status='Active' group by nt.name_title,emp.name_title_id,nt.name_title_id");
        // dd($emp_titles);
        //$emp_titles=DB::select("select name_title_id,name_title from name_title order by name_title");

        return view("hr_emp_management.hr_emp_name_titles.hr_emp_name_titles_list")->with(['emp_titles' => $emp_titles]);
    }

    public function titleAdd()
    {

        $emp_titles = DB::select("select max(name_title_id) id from name_title ");
        $id = $emp_titles[0]->id + 1;
        return view("hr_emp_management.hr_emp_name_titles.hr_emp_add_titles")->with(['id' => $id]);
    }

    public function titleAddPost(StoreNameTitlesPost $request)
    {

        $input = $request->all();
        //dd($input);
        $userprofile = $request->session()->get('userinfo');
        $emp_id = $userprofile->emp_id;
        $created_date = date("Y-m-d h:i:s");
        $insert_titles = DB::insert("insert into name_title (name_title_id,name_title,created_at,created_by)
        values ('" . $input['name_title_id'] . "','" . $input['name_title'] . "','" . $created_date . "','" . $emp_id . "')");
        return redirect('/hr/emp/management/title/list');
    }

    public function titleEdit(Request $request)
    {
        $input = $request->all();

        $edit_data = DB::select("select name_title_id,name_title from name_title where name_title_id='" . $input['id'] . "'");

        return view("hr_emp_management.hr_emp_name_titles.hr_emp_edit_titles")->with(['edit_data' => $edit_data[0]]);
    }

    public function titleUpdatePost(StoreNameTitlesPost $request)
    {
        $input = $request->all();

        $userprofile = $request->session()->get('userinfo');
        $emp_id = $userprofile->emp_id;
        $updated_date = date("Y-m-d h:i:s");
        $update_titles = DB::statement("update name_title set name_title='" . $input['name_title'] . "',
        updated_at='" . $updated_date . "',updated_by='" . $emp_id . "' where  name_title_id='" . $input['name_title_id'] . "'");
        return redirect('/hr/emp/management/title/list');
    }


    //APPOINTMENT TITLES
    public function appointmentList()
    {

        $emp_appointment_nature = DB::select("select APPOINTMENT_NATURE_ID,APPOINTMENT_NATURE from appointment_nature order by APPOINTMENT_NATURE");
        //dd($emp_appointment_nature);
        return view("hr_emp_management.hr_emp_appointment.hr_emp_appointment_list")->with(['emp_appointment_nature' => $emp_appointment_nature]);
    }

    //HR EMP JOB OFFER LIST
    public  function jobOfferList()
    {

        $emp_job_offer_list = DB::select("select job_letter_id,ref_no,letter_type,date_job_offer,date_appointment_offer,
       emp_name,gender,nic,cell_no,personal_email,permanent_address,category,project_id,faculty_id,institute_id,
       department_id,designation_id,grade,payscale,salary,letter_status,created_at from job_offer_letter ");
        //dd($emp_job_offer_list);
        return view("hr_emp_management.hr_emp_job_offer.hr_emp_job_offer_list")->with(['emp_job_offer_list' => $emp_job_offer_list]);
    }
    public function jobOfferAdd()
    {

        return view("hr_emp_management.hr_emp_job_offer.hr_emp_job_add");
    }


    public function active_nonactive_emp_list()
    {

        return view("hr_emp_management.active_nonactive_emp_list");
    }

    public function get_dept_by_projectid(Request $request)
    {
        $faculty_id = $request->faculty_id;
        $dept_list = DB::select("select department_name,department_id
        from departments
        where faculty_id='" . $faculty_id . "'
        order by 1");

        return response()->json([
            'dept_list' => $dept_list
        ]);
    }


    public function get_filter_emp_list(Request $request)
    {
        $faculty_id = $request->faculty_id;
        $project_id = $request->project_id;
        $status = $request->status;
        $department_id = $request->department_id;
        $emp_data = DB::select("select
        emp_id,
        profile_status,
        emp_name,
        father_name,
        project_id,
        machine_id,
        HOUSE_PHONE_NO,
        OFFICE_PHONE_NO,
        FAX_NO,
        CELL_NO,
        official_EMAIL,
        personal_email,
        category,
        NIC,
        nic_expiry_date,
        PERMANENT_ADDRESS,
        CURRENT_ADDRESS,
        DOB,
        trunc(TRUNC(MONTHS_BETWEEN(SYSDATE, dob))/12) as age,
        GENDER,
        grade,
        payscale,
        RELIGION,
        (select project_short_name from projects where project_id=a.project_id) as project,
        (select faculty_Short_name from faculties where faculty_id=a.faculty_id) Faculty,
        (select department_name from departments where department_id=a.department_id) Department,
        (select blood_group from blood_groups where blood_group_id=a.blood_group_id) blood_group,
        (select APPOINTMENT_nature from appointment_nature where appointment_nature_id=a.appointment_nature_id) Appointment_nature,
        from_date,
        to_date,
        (select listagg(designation,',') WITHIN GROUP (ORDER BY designation)
         from emp_designation
         where designation_id in (select designation_id from employees_other_designation where emp_id=a.emp_id and designation_type='Academic'
                                  and current_status='Y'
                                  and last_working_date is null)
        ) academic_designation,
        (select listagg(designation,',') WITHIN GROUP (ORDER BY designation)
         from emp_designation
         where designation_id in (select designation_id from employees_other_designation where emp_id=a.emp_id and designation_type='Departmental'
                                  and current_status='Y'
                                  and last_working_date is null)
        ) departmental_designation,
        (select listagg(designation,',') WITHIN GROUP (ORDER BY designation)
         from emp_designation
         where designation_id in (select designation_id from employees_other_designation where emp_id=a.emp_id and designation_type='Additional Charge'
                                  and current_status='Y'
                                  and last_working_date is null)
        ) additional_designation,
        Appointment_date,
        deactivation_Date,
        DEACTIVATION_REASON,
        (select qualification from emp_qualification where qualification_id=a.qualification_id) qualification,
        (select sub_name from emp_qualification_subject where sub_id=a.sub_id) Subjects,
        Institute,
        EMP_STATUS
        from employees a
        where
        project_id='" . $project_id . "' AND '" . $project_id . "' is not null
        and   (faculty_id='" . $faculty_id . "' or '" . $faculty_id . "' is null)
        and   (department_id='" . $department_id . "' or '" . $department_id . "' is null)
        and   (emp_status='" . $status . "' or '" . $status . "' is null)");
        return response()->json([
            'emp_data' => $emp_data
        ]);
    }
    public function employeeMutipleCampus()
    {
        $user_profile = [];
        $emp_id = "";
        $programs = [];
        $project_list = DB::select("select project,project_id
from projects");
        return view('hr_emp_management.employe_mutiple_campus.index', compact('user_profile', 'emp_id', 'programs', 'project_list'));
    }
    public function getEmpMultipleCampus(Request $request)
    {
        //        dd($request);
        $emp_id = $request->searchstudents;
        //        dd($emp_id);


        //        $startdate= date('Y/m/d', strtotime('-0 days'));
        //        $prevous = date('Y-m', strtotime("-1 months", strtotime($startdate))) . '-21';
        //        if(date('d')>20){
        //            $prevous = date('Y-m', strtotime("-0 months", strtotime($startdate))) . '-21';
        //        }
        //        $current = date('Y/m/d');


        $user_profile = DB::select("select emp.emp_id,emp.project_id,emp.emp_name,emp.father_name,emp.appointment_date,emp.gross_salary,
            emp.account_no,emp.payment_mode,emp.grade,emp.house_phone_no,emp.office_phone_no,emp.cell_no,emp.nic,emp.machine_id,emp.permanent_address,
            emp.current_address,emp.dob,emp.gender,emp.religion,emp.marital_status,emp.emp_status,emp.admin_user,emp.probation_date,emp.nic_expiry_date,
            emp.institute,emp.initial_joining_date,emp.profile_status,emp.official_email,emp.personal_email,emp.payscale,emp.type,emp.category,emp.hod,
            emp.report_to,emp.confirmation_date,emp.vaccine,
            dept.department_name,desig.designation,emp2.emp_name hod,ap_nat.appointment_nature
            from employees emp,departments dept,emp_designation desig,employees emp2,appointment_nature ap_nat
            where
            dept.department_id=emp.department_id
            and desig.designation_id=emp.designation_id
            and emp2.emp_id=emp.hod
            and emp.APPOINTMENT_NATURE_ID=ap_nat.APPOINTMENT_NATURE_ID
            and emp.emp_id='" . $emp_id . "'");
            //    dd($user_profile);
        $programs = DB::select("select
        emp_id,
        offer_type,
        project_id,
        (select project from projects where project_id=a.project_id) as project
        from emp_in_multiple_project a
        where emp_id='" . $emp_id . "'
        order by project_id
        ");
        $project_list = DB::select("select project,project_id
from projects where project_status='Active'");
        //            dd($project);
        return view('hr_emp_management.employe_mutiple_campus.index', compact('user_profile', 'emp_id', 'programs', 'project_list'));
    }

    public function destroy($emp_id, $project_id)
    {
    $program = DB::table('emp_in_multiple_project')->where('emp_id',$emp_id)->where('project_id',$project_id)->delete(); // Fetch the program by ID
        // dd($program);
    return back()->with('success','Program deleted successfully');
}

public function destroy_2($emp_id, $faculty_id)
    {
    $program = DB::table('emp_in_multiple_faculty')->where('emp_id',$emp_id)->where('faculty_id',$faculty_id)->delete(); // Fetch the program by ID
        // dd($program);
    return back()->with('success','Program deleted successfully');
}

    public function storeMultipleemployee(Request $request)
    {
        //        dd($request);
        $insert_titles = DB::insert("insert into emp_in_multiple_project (emp_id,project_id,offer_type)
        values ('" . $request->emp_id . "','" . $request->project_id . "','" . $request->offer_type . "')");
        return redirect()->back()->with('success', 'Added Successfully');
    }
    public function employeeMutipleFaculty()
    {
        $user_profile = [];
        $emp_id = "";
        $programs = [];
        $project_list1 = DB::select("select project,project_id from projects");
        $faculty_list = DB::select("select faculty,faculty_id from faculties where enable_flag='Y'");
        return view('hr_emp_management.employee_multple_faculty.index', compact('user_profile', 'emp_id', 'programs', 'project_list1','faculty_list'));
    }
    public function getEmpMultipleCampusFaculty(Request $request)
    {
        //        dd($request);
        $emp_id = $request->searchstudents;
        //        dd($emp_id);


        //        $startdate= date('Y/m/d', strtotime('-0 days'));
        //        $prevous = date('Y-m', strtotime("-1 months", strtotime($startdate))) . '-21';
        //        if(date('d')>20){
        //            $prevous = date('Y-m', strtotime("-0 months", strtotime($startdate))) . '-21';
        //        }
        //        $current = date('Y/m/d');


//        $user_profile = DB::select("select emp.emp_id,emp.project_id,emp.emp_name,emp.father_name,emp.appointment_date,emp.gross_salary,
//            emp.account_no,emp.payment_mode,emp.grade,emp.house_phone_no,emp.office_phone_no,emp.cell_no,emp.nic,emp.machine_id,emp.permanent_address,
//            emp.current_address,emp.dob,emp.gender,emp.religion,emp.marital_status,emp.emp_status,emp.admin_user,emp.probation_date,emp.nic_expiry_date,
//            emp.institute,emp.initial_joining_date,emp.profile_status,emp.official_email,emp.personal_email,emp.payscale,emp.type,emp.category,emp.hod,
//            emp.report_to,emp.confirmation_date,emp.vaccine,
//            dept.department_name,desig.designation,emp2.emp_name hod,ap_nat.appointment_nature
//            from employees emp,departments dept,emp_designation desig,employees emp2,appointment_nature ap_nat
//            where
//            dept.department_id=emp.department_id
//            and desig.designation_id=emp.designation_id
//            and emp2.emp_id=emp.hod
//            and emp.APPOINTMENT_NATURE_ID=ap_nat.APPOINTMENT_NATURE_ID
//            and emp.emp_id='" . $emp_id . "'");

        $user_profile = DB::select("SELECT
    emp.emp_id, emp.project_id, emp.emp_name, emp.father_name, emp.appointment_date, emp.gross_salary,
    emp.account_no, emp.payment_mode, emp.grade, emp.house_phone_no, emp.office_phone_no, emp.cell_no,
    emp.nic, emp.machine_id, emp.permanent_address, emp.current_address, emp.dob, emp.gender, emp.religion,
    emp.marital_status, emp.emp_status, emp.admin_user, emp.probation_date, emp.nic_expiry_date,
    emp.institute, emp.initial_joining_date, emp.profile_status, emp.official_email, emp.personal_email,
    emp.payscale, emp.type, emp.category, emp.hod, emp.report_to, emp.confirmation_date, emp.vaccine,
    dept.department_name, desig.designation, emp2.emp_name AS hod, ap_nat.appointment_nature
FROM employees emp
LEFT JOIN departments dept ON dept.department_id = emp.department_id
LEFT JOIN emp_designation desig ON desig.designation_id = emp.designation_id
LEFT JOIN employees emp2 ON emp2.emp_id = emp.hod
LEFT JOIN appointment_nature ap_nat ON emp.APPOINTMENT_NATURE_ID = ap_nat.APPOINTMENT_NATURE_ID
WHERE emp.emp_id = '" . $emp_id . "'");
                //dd($user_profile);
        $programs = DB::select("select
emp_id,
faculty_id,
offer_type,
(select nvl(FACULTY_SHORT_NAME,faculty) from faculties where faculty_id=a.faculty_id) as faculty
from emp_in_multiple_faculty a
where emp_id='" . $emp_id . "'
order by faculty_id
        ");
        $faculty_list = DB::select("select faculty,faculty_id from faculties where enable_flag='Y'");
        //            dd($project);
        return view('hr_emp_management.employee_multple_faculty.index', compact('user_profile', 'emp_id', 'programs', 'faculty_list'));
    }
    public function storeMultipleemployeeFaculty(Request $request)
    {
        // dd($request);
        $insert_titles = DB::insert("insert into emp_in_multiple_faculty (emp_id,faculty_id,offer_type)
        values ('" . $request->emp_id . "','" . $request->faculty_id . "','" . $request->offer_type . "')");
        return redirect()->back()->with('success', 'Added Successfully');
    }
}
