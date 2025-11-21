<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HodTeamController extends Controller
{
    public function hodTeamList(Request $request)
    {

        $userprofile = $request->session()->get('userinfo');
        $emp_id = $userprofile->emp_id;
        $hod_my_team = DB::select("  select emp.emp_id,emp.project_id,emp.emp_name,emp.father_name,emp.appointment_date,emp.gross_salary,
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
            and emp.hod='" . $emp_id . "' order by gross_salary desc");
        //dd($hod_my_team);
        return view('hod_pages.hod_all_team_list.hod_all_team_list')->with(['hod_my_team' => $hod_my_team]);
    }
}
