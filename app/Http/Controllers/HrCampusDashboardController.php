<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HrCampusDashboardController extends Controller
{
    public function hrChampusDashboard(Request $request)
    {
        $input = $request->all();
        $project_id = base64_decode($input['id']);
        //dd($project_id);

        $startdate = date('Y/m/d', strtotime('-0 days'));
        $prevous = date('Y-m', strtotime("-1 months", strtotime($startdate))) . '-21';
        if (date('d') > 20) {
            $prevous = date('Y-m', strtotime("-0 months", strtotime($startdate))) . '-21';
        }
        $current = date('Y/m/d');

        $dashboard_gender_count = DB::select("select count(case when GENDER in ('Male','Female') then GENDER end) as Total ,
                                     count(case when GENDER= 'Male' then GENDER end) as Male ,
                                     count(case when GENDER= 'Female' then GENDER end) as Female
                                    from employees Where project_id='" . $project_id . "' and emp_status ='Active' ");


        $religion_wise = DB::select("   select Count(DECODE(religion,'Parsi','Parsi'))Parsi,
                Count(DECODE(religion,'Christian','Christian '))Christian ,
                Count(DECODE(religion,'Islam','Islam'))Islam,
                Count(DECODE(religion,'Hindu','Hindu'))Hindu,
                Count(religion)Total
                from employees
                where
                    project_id='" . $project_id . "' and
                emp_status='Active'");

        $covid19_vaccine = DB::select("  select Count(Decode(emp.VACCINE,'Y',0))Vaccinated,
                Count(Decode(emp.VACCINE,'N',0))Not_Vaccinated,
                Count(Decode(emp.VACCINE,'P',0))PENDING,
                Count(emp.VACCINE)TOTAL
                from
               employees emp
                where
                    project_id='" . $project_id . "' and
                emp.EMP_STATUS='Active'");


        $emp_status_count = DB::select("     select Count(DECODE(appointment_nature_id,'1','Confirm'))Confirm,
                Count(DECODE(appointment_nature_id,'2','Contract'))Contract,
                Count(DECODE(appointment_nature_id,'3','Probation'))Probation,
                Count(DECODE(appointment_nature_id,'4','Adhoc'))Adhoc,
                Count(DECODE(appointment_nature_id,'5','Adjunct'))Adjunct,
                Count(DECODE(appointment_nature_id,'6','House Officer'))House_Officer,
                Count(DECODE(appointment_nature_id,'7','FCPS Trainee'))FCPS_Trainee,
                 Count(DECODE(appointment_nature_id,'8','Management Trainee'))Management_Trainee,
                  Count(DECODE(appointment_nature_id,'9','Daily Wages'))Daily_Wages,
                    Count(DECODE(appointment_nature_id,'10','Visiting Teacher'))Visiting_Teacher,
                      Count(DECODE(appointment_nature_id,'11','Visiting Consultant'))Visiting_Consultant,
                Count(DECODE(appointment_nature_id,'1','2','3','4','5','6','7','8','9','10','11'))Total
                from employees
                where
                      project_id='" . $project_id . "' and
                emp_status='Active' ");


        $this_month_join = DB::select("select count(*) as total_emp from employees where project_id='" . $project_id . "' and  emp_status='Active'
        and initial_joining_date between '" . $prevous . "' and '" . $current . "'");
        $this_month_left = DB::select("select count(*) as total_emp from employees where project_id=1 and emp_status='Left' and
                                                  leaving_date is not null and leaving_date between '" . $prevous . "' and '" . $current . "'");


        //dd($this_month_join);
        return view('hr_campus_dashboards.hr_campus_dashboards')->with([
            'dashboard_gender_count' => $dashboard_gender_count[0],
            'religion_wise' => $religion_wise[0], 'covid19_vaccine' => $covid19_vaccine[0], 'emp_status_count' => $emp_status_count[0],
            'this_month_join' => $this_month_join[0], 'this_month_left' => $this_month_left[0]
        ]);
    }


    public function genderWise(Request $request)
    {
        $input = $request->all();
        $projects_ids = base64_decode(base64_decode($input['projects']));
        $gender_wise = DB::select("select emp_id,emp_name,gender,grade,department_name department,cell_no,nic
        from
        EMPLOYEES HE,DEPARTMENTS DE
        where
        HE.department_id=DE.department_id(+)
          and
       EMP_STATUS='Active' and gender='" . base64_decode($input['id']) . "' and project_id='" . $projects_ids . "' order by department_name");
        //dd($gender_wise);
        return view('hr_campus_dashboards.hr_campus_gender_wise_details')->with(['gender_wise' => $gender_wise]);
    }
    public function religionWise(Request $request)
    {
        $input = $request->all();
        //dd($input);
        $religion_wise = DB::select(" select emp_id,emp_name,religion,gender,grade,department_name department,cell_no,nic
        from
        EMPLOYEES HE,DEPARTMENTS DE
        where
        HE.department_id=DE.department_id(+)
          and
       EMP_STATUS='Active' and religion='" . base64_decode($input['id']) . "' and project_id='" . base64_decode($input['project']) . "' order by department_name");
        // dd($religion_wise);
        return view('hr_campus_dashboards.hr_campus_religion_wise')->with(['religion_wise' => $religion_wise]);
    }
    public function vaccineStatus(Request $request)
    {
        $input = $request->all();

        //dd($input);
        $vaccine_status_details = DB::select("   select emp_id,emp_name,gender,grade,desg.designation,department_name department,cell_no,nic,vaccine
        from
        EMPLOYEES HE,DEPARTMENTS DE,emp_designation desg
        where
        HE.department_id=DE.department_id(+) and
        HE.designation_id=desg.designation_id
          and
       EMP_STATUS='Active' and vaccine='" . $input['type'] . "' and project_id='" . $input['project'] . "' order by department_name");

        //dd($vaccine_status_details);

        return view('hr_campus_dashboards.hr_vaccine_emp_details')->with(['vaccine_status_details' => $vaccine_status_details]);
    }

    public function joinEmpDetails(Request  $request)
    {
        $input = $request->all();

        $startdate = date('Y/m/d', strtotime('-0 days'));
        $prevous = date('Y-m', strtotime("-1 months", strtotime($startdate))) . '-21';
        if (date('d') > 20) {
            $prevous = date('Y-m', strtotime("-0 months", strtotime($startdate))) . '-21';
        }
        $current = date('Y/m/d');

        $initial_joining = DB::select("select HE.emp_id,HE.emp_name,HE.gender,HE.grade,desg.designation,department_name department,HE.cell_no,HE.nic,HE.initial_joining_date
        from employees HE,DEPARTMENTS DE,emp_designation desg
        where emp_status='Active'
          and HE.department_id=DE.department_id
           and HE.designation_id=desg.designation_id
          and project_id='1'
          and initial_joining_date between '" . $prevous . "' and '" . $current . "'");

        //dd($initial_joining);
        return view('hr_campus_dashboards.hr_campus_wise_initial_join')->with(['initial_joining' => $initial_joining]);
    }
}
