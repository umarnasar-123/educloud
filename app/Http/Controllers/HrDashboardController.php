<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HrDashboardController extends Controller
{
    public function HrDashboard()
    {
        $projects = DB::select("select * from projects where enable_flag='Y' ");
        //dd($projects);
        $dashboard_gender_count = DB::select("select count(case when GENDER in ('Male','Female') then GENDER end) as Total ,
                                     count(case when GENDER= 'Male' then GENDER end) as Male ,
                                     count(case when GENDER= 'Female' then GENDER end) as Female
                                    from employees Where emp_status ='Active' ");


        $religion_wise = DB::select("   select Count(DECODE(religion,'Parsi','Parsi'))Parsi,
                Count(DECODE(religion,'Christian','Christian '))Christian ,
                Count(DECODE(religion,'Islam','Islam'))Islam,
                Count(DECODE(religion,'Hindu','Hindu'))Hindu,
                Count(religion)Total
                from employees
                where
                emp_status='Active'");

        $covid19_vaccine = DB::select("  select Count(Decode(emp.VACCINE,'Y',0))Vaccinated,
                Count(Decode(emp.VACCINE,'N',0))Not_Vaccinated,
                Count(Decode(emp.VACCINE,'P',0))PENDING,
                Count(emp.VACCINE)TOTAL
                from
               employees emp
                where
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
                emp_status='Active' ");
        //dd($emp_status_count);

        return view('hr_dashboard.hr_dashboard')->with([
            'projects' => $projects, 'dashboard_gender_count' => $dashboard_gender_count[0], 'religion_wise' => $religion_wise[0], 'covid19_vaccine' => $covid19_vaccine[0], 'emp_status_count' => $emp_status_count[0]
        ]);
    }

    public function genderWise(Request $request)
    {
        $input = $request->all();
        //dd($input);
        $gender_wise = DB::select("select emp_id,emp_name,gender,grade,department_name department,cell_no,nic
        from
        EMPLOYEES HE,DEPARTMENTS DE
        where
        HE.department_id=DE.department_id(+)
          and
       EMP_STATUS='Active' and gender='" . $input['id'] . "'  order by department_name");
        //dd($gender_wise);
        return view('hr_dashboard.hr_gender_wise_details')->with(['gender_wise' => $gender_wise]);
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
       EMP_STATUS='Active' and religion='" . $input['id'] . "' order by department_name");
        // dd($religion_wise);
        return view('hr_dashboard.hr_religion_wise')->with(['religion_wise' => $religion_wise]);
    }


    public  function vaccineStatusWise(Request $request)
    {
        $input = $request->all();
        //dd($input);
        $vaccine_status = DB::select("   select emp_id,emp_name,gender,grade,desg.designation,department_name department,cell_no,nic,vaccine
        from
        EMPLOYEES HE,DEPARTMENTS DE,emp_designation desg
        where
        HE.department_id=DE.department_id(+) and
        HE.designation_id=desg.designation_id
          and
       EMP_STATUS='Active' and vaccine='" . $input['type'] . "'  order by department_name");
        //dd($vaccine_status);

        return view('hr_dashboard.hr_vaccine_wise')->with(['vaccine_status' => $vaccine_status]);
    }

    public function sandwich(Request $request)
    {



        return view('hr_dashboard.sandwich');
    }
}
