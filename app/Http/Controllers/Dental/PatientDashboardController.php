<?php

namespace App\Http\Controllers\Dental;

use App\Http\Controllers\Controller;
//use App\Models\Department;
use App\Models\College\ClgFeeStructure;
use App\Models\Dental\HospitalPatientTreatment;
use App\Models\Employee;
use Carbon\Carbon;
use App\Models\Dental\HospitalPatientVisit;
use Illuminate\Support\Facades\DB;
use App\Models\College\ClgClass;
use App\Models\College\ClgProgram;
use App\Models\College\ClgStudent;
use App\Models\Dental\HospitalPatient;
use App\Models\Dental\Department;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Redirect;
use Yajra\DataTables\Facades\DataTables;


class PatientDashboardController extends Controller
{
    public function getPatient(Request $request)
    {
        // Get the search value from the request
        //        $classes = HospitalPatient::all();
        //        $programs = ClgProgram::all();
        $searchpatient = $request->input('searchpatients');
        //        $searchprogram = $request->input('searchprogram');
        //        dd($request-/>patient_id);
        //        dd($searchpatient);

        //        Session::forget('patient_id');
        //        Session::put('patient_id', $searchpatient);
        // Search in the title and body columns from the posts table
        //        $posts = HospitalPatient::where('patient_id', $request->patient_id)->get();
        //        dd($posts);
        // dd($posts[0]->time_in);
        // Return the search view with the resluts compacted
        // $diff = $posts[0]->time_in->diff($posts[0]->time_out);
        // dd($diff);
        //        dd($searchpatient);

        $departments = [];
        $visit = [];
        $partials = [];
        $unpaids = [];
        $cancel = [];
        $posts = [];

        $patient = HospitalPatient::where('cell_no', $request->input('patient_no'))->first();
        //        dd($patient->patient_id);
        //        $posts=DB::select("select
        //TRANSACTION_ID,
        //TRANSACTION_DATE,
        //TREATMENT_ID,
        //(select treatment_name from hospital_treatments_list where treatment_id=a.treatment_id) as Treatment,
        //PATIENT_ID,
        //PATIENT_VISIT_ID,
        //NARRATION,
        //DEPARTMENT_ID,
        //DOCTOR_ID,
        //ENTRY_DATE,
        //ENTRY_USER,
        //RATE_TYPE,
        //QTY,
        //AMOUNT,
        //DISCOUNT,
        //nvl((QTY*AMOUNT),0) as Total,
        //nvl((QTY*AMOUNT),0)-NVL(DISCOUNT,0) AS Net,
        //PAID,
        //(nvl((QTY*AMOUNT),0)-NVL(DISCOUNT,0))-nvl(PAID,0) As Balance,
        //--nvl((QTY*(AMOUNT-NVL(DISCOUNT,0))),0)-nvl(PAID,0) AS Balance,
        //STATUS,
        //STATUS_CHANGE_BY
        //from HOSPITAL_PATIENT_TREATMENTS a
        //where patient_id = '" .$searchpatient. "'
        //and status='Paid'
        //order by transaction_Date desc,transaction_id desc");
        //        dd($posts);

        if ($request->input('searchpatients')) {
            //        $visit=DB::select("select
            // VISIT_DATE||' ('||(select emp_name from employees where emp_id=a.doctor_id)||')' as search_title,
            // (select department_name from departments where department_id=a.department_id) as search_desc,
            // 'Diagnosis' as label_01,diagnosis as value_01,
            // 'Time' as label_02,time as value_02,
            // 'Visit ID' as label_03,patient_visit_id as value_03,
            // 'Edit' as label_04,case when visit_Date>=to_Date(sysdate) then 'Edit' else null end value_04,
            //PATIENT_VISIT_ID,
            //PATIENT_VISIT_ID AS PATIENT_VISIT_ID_HIDDEN,
            //DOCTOR_ID,
            //(select emp_name from employees where emp_id=a.doctor_id) as doctor,
            //DEPARTMENT_ID,
            //(select department_name from departments where department_id=a.department_id) as Department,
            //DIAGNOSIS,
            //rate_type,
            //SHIFT,TIME,
            //case
            // when visit_Date>=to_Date(sysdate) then
            //      'Edit'
            //else
            //      null
            //end edit,
            //case
            // when visit_Date=to_Date(sysdate) then
            //      'blue'
            //else
            //      'black'
            //end the_color
            //  from HOSPITAL_PATIENT_VISITS a
            //where patient_id='" .$searchpatient. "'
            //--and to_date(visit_date)>to_date(sysdate)
            //order by visit_date desc
            //");


            $visit = DB::select("select
(select name from hospital_patients where patient_id = '" . $searchpatient . "') as patient_name,
(select fname from hospital_patients where patient_id = '" . $searchpatient . "') as father,
(select cell_no from hospital_patients where patient_id = '" . $searchpatient . "') as cell_no,
 VISIT_DATE||' ('||(select emp_name from employees where emp_id=a.doctor_id)||')' as search_title,
 (select department_name from departments where department_id=a.department_id) as search_desc,
 'Diagnosis' as label_01,diagnosis as value_01,
 'Time' as label_02,time as value_02,
 'Visit ID' as label_03,patient_visit_id as value_03,
 'Edit' as label_04,case when visit_Date>=to_Date(sysdate) then 'Edit' else null end value_04,
PATIENT_VISIT_ID,
PATIENT_VISIT_ID AS PATIENT_VISIT_ID_HIDDEN,
DOCTOR_ID,
(select emp_name from employees where emp_id=a.doctor_id) as doctor,
DEPARTMENT_ID,
(select department_name from departments where department_id=a.department_id) as Department,
DIAGNOSIS,
rate_type,
SHIFT,TIME,
case
 when visit_Date>=to_Date(sysdate) then
      'Edit'
else
      null
end edit,
case
 when visit_Date=to_Date(sysdate) then
      'blue'
else
      'black'
end the_color
  from HOSPITAL_PATIENT_VISITS a
where patient_id='" . $searchpatient . "'
--and to_date(visit_date)>to_date(sysdate)
order by visit_date desc
");
            // dd($visit);
            //            $visit=DB::select("select * from HOSPITAL_PATIENT_TREATMENTS where patient_id = '".$searchpatient."'
            //and status = 'partial' order by transaction_id desc");
            //            $paid_treatments=DB::select("select * from HOSPITAL_PATIENT_TREATMENTS where patient_id = '".$patient_id->patient_id."'
            //and status = 'partial' order by transaction_id desc");
            $partials = DB::select("select a.*,b.TREATMENT_NAME from HOSPITAL_PATIENT_TREATMENTS a inner join hospital_treatments_list b
on a.TREATMENT_ID = b.TREATMENT_ID where a.patient_id = '" . $searchpatient . "' and a.status = 'partial' order by a.transaction_id desc");
            //        dd($partials);
            $unpaids = DB::select("select a.*,b.TREATMENT_NAME from HOSPITAL_PATIENT_TREATMENTS a inner join hospital_treatments_list b
on a.TREATMENT_ID = b.TREATMENT_ID where a.patient_id = '" . $searchpatient . "' and a.status = 'unpaid' order by a.transaction_id desc");
            $cancel = DB::select("select a.*,b.TREATMENT_NAME from HOSPITAL_PATIENT_TREATMENTS a inner join hospital_treatments_list b
on a.TREATMENT_ID = b.TREATMENT_ID where a.patient_id = '" . $searchpatient . "' and a.status = 'cancel' order by a.transaction_id desc");

            //            $posts = DB::select("select a.*,b.TREATMENT_NAME from HOSPITAL_PATIENT_TREATMENTS a inner join hospital_treatments_list b
//on a.TREATMENT_ID = b.TREATMENT_ID where a.patient_id = '" . $searchpatient . "' and a.status = 'Paid' order by a.transaction_id desc");
            $posts = DB::select("
    SELECT
        a.*,
        b.TREATMENT_NAME,
        (SELECT emp_name FROM employees WHERE emp_id = a.doctor_id) AS doctor_name
    FROM
        HOSPITAL_PATIENT_TREATMENTS a
    INNER JOIN
        hospital_treatments_list b
    ON
        a.TREATMENT_ID = b.TREATMENT_ID
    WHERE
        a.patient_id = ? AND a.status = 'Paid'
    ORDER BY
        a.transaction_id DESC
", [$searchpatient]);
        } else if ($request->input('patient_no')) {
            $patient_id = HospitalPatient::where('cell_no', $request->input('patient_no'))->first();

            $visit = DB::select("select
(select name from hospital_patients where patient_id = '" . $patient_id->patient_id . "') as patient_name,
(select fname from hospital_patients where patient_id = '" . $patient_id->patient_id . "') as father,
(select cell_no from hospital_patients where patient_id = '" . $searchpatient . "') as cell_no,
 VISIT_DATE||' ('||(select emp_name from employees where emp_id=a.doctor_id)||')' as search_title,
 (select department_name from departments where department_id=a.department_id) as search_desc,
 'Diagnosis' as label_01,diagnosis as value_01,
 'Time' as label_02,time as value_02,
 'Visit ID' as label_03,patient_visit_id as value_03,
 'Edit' as label_04,case when visit_Date>=to_Date(sysdate) then 'Edit' else null end value_04,
PATIENT_VISIT_ID,
PATIENT_VISIT_ID AS PATIENT_VISIT_ID_HIDDEN,
DOCTOR_ID,
(select emp_name from employees where emp_id=a.doctor_id) as doctor,
DEPARTMENT_ID,
(select department_name from departments where department_id=a.department_id) as Department,
DIAGNOSIS,
rate_type,
SHIFT,TIME,
case
 when visit_Date>=to_Date(sysdate) then
      'Edit'
else
      null
end edit,
case
 when visit_Date=to_Date(sysdate) then
      'blue'
else
      'black'
end the_color
  from HOSPITAL_PATIENT_VISITS a
where patient_id='" . $patient_id->patient_id . "'
--and to_date(visit_date)>to_date(sysdate)
order by visit_date desc
");
            //dd($visit);
            //            $paid_treatments=DB::select("select * from HOSPITAL_PATIENT_TREATMENTS where patient_id = '".$patient_id->patient_id."'
            //and status = 'partial' order by transaction_id desc");
            $partials = DB::select("select a.*,b.TREATMENT_NAME from HOSPITAL_PATIENT_TREATMENTS a inner join hospital_treatments_list b
on a.TREATMENT_ID = b.TREATMENT_ID where a.patient_id = '" . $searchpatient . "' and a.status = 'partial' order by a.transaction_id desc");
            //        dd($partials);
            $unpaids = DB::select("select a.*,b.TREATMENT_NAME from HOSPITAL_PATIENT_TREATMENTS a inner join hospital_treatments_list b
on a.TREATMENT_ID = b.TREATMENT_ID where a.patient_id = '" . $searchpatient . "' and a.status = 'unpaid' order by a.transaction_id desc");
            $cancel = DB::select("select a.*,b.TREATMENT_NAME from HOSPITAL_PATIENT_TREATMENTS a inner join hospital_treatments_list b
on a.TREATMENT_ID = b.TREATMENT_ID where a.patient_id = '" . $searchpatient . "' and a.status = 'cancel' order by a.transaction_id desc");
            //            $posts = DB::select("select a.*,b.TREATMENT_NAME from HOSPITAL_PATIENT_TREATMENTS a inner join hospital_treatments_list b
//on a.TREATMENT_ID = b.TREATMENT_ID where a.patient_id = '" . $searchpatient . "' and a.status = 'Paid' order by a.transaction_id desc");
            $posts = DB::select("
    SELECT
        a.*,
        b.TREATMENT_NAME,
        (SELECT emp_name FROM employees WHERE emp_id = a.doctor_id) AS doctor_name
    FROM
        HOSPITAL_PATIENT_TREATMENTS a
    INNER JOIN
        hospital_treatments_list b
    ON
        a.TREATMENT_ID = b.TREATMENT_ID
    WHERE
        a.patient_id = ? AND a.status = 'Paid'
    ORDER BY
        a.transaction_id DESC
", [$searchpatient]);
        }


        $all_active_emp = DB::select("select emp_name,emp_id from employees where emp_status='Active'
        order by emp_name");

        $treatments = DB::select(" select treatment_name,treatment_id from hospital_treatments_list
order by treatment_name");

        //$hospital_patients = HospitalPatient::where('patient_id', $ids)->first();

        return view('dental.patient_dashboard.patient_dashboard', [
            'posts' => $posts,
            'searchpatient' => $searchpatient,
            'visit' => $visit,
            'departments' => $departments,
            'partials' => $partials,
            'unpaids' => $unpaids,
            'cancel' => $cancel,
            'all_active_emp' => $all_active_emp,
            'treatments' => $treatments
        ]);
    }


    public function getPatientWaqar(Request $request)
    {

        $searchpatient = $request->input('searchpatients');

        $departments = [];
        $visit = [];
        $partials = [];
        $unpaids = [];
        $cancel = [];
        $posts = [];

        $patient = HospitalPatient::where('cell_no', $request->input('patient_no'))->first();






        if ($request->input('searchpatients')) {

            $visit = DB::select("select
(select name from hospital_patients where patient_id = '" . $searchpatient . "') as patient_name,
(select fname from hospital_patients where patient_id = '" . $searchpatient . "') as father,
(select cell_no from hospital_patients where patient_id = '" . $searchpatient . "') as cell_no,
 VISIT_DATE||' ('||(select emp_name from employees where emp_id=a.doctor_id)||')' as search_title,
 (select department_name from departments where department_id=a.department_id) as search_desc,
 'Diagnosis' as label_01,diagnosis as value_01,
 'Time' as label_02,time as value_02,
 'Visit ID' as label_03,patient_visit_id as value_03,
 'Edit' as label_04,case when visit_Date>=to_Date(sysdate) then 'Edit' else null end value_04,
PATIENT_VISIT_ID,
PATIENT_VISIT_ID AS PATIENT_VISIT_ID_HIDDEN,
DOCTOR_ID,
(select emp_name from employees where emp_id=a.doctor_id) as doctor,
DEPARTMENT_ID,
(select department_name from departments where department_id=a.department_id) as Department,
DIAGNOSIS,
rate_type,
SHIFT,TIME,
case
 when visit_Date>=to_Date(sysdate) then
      'Edit'
else
      null
end edit,
case
 when visit_Date=to_Date(sysdate) then
      'blue'
else
      'black'
end the_color
  from HOSPITAL_PATIENT_VISITS a
where patient_id='" . $searchpatient . "'
--and to_date(visit_date)>to_date(sysdate)
order by visit_date desc
");

            $partials = DB::select("select a.*,b.TREATMENT_NAME from HOSPITAL_PATIENT_TREATMENTS a inner join hospital_treatments_list b
on a.TREATMENT_ID = b.TREATMENT_ID where a.patient_id = '" . $searchpatient . "' and a.status = 'partial' order by a.transaction_id desc");

            $unpaids = DB::select("select a.*,b.TREATMENT_NAME from HOSPITAL_PATIENT_TREATMENTS a inner join hospital_treatments_list b
on a.TREATMENT_ID = b.TREATMENT_ID where a.patient_id = '" . $searchpatient . "' and a.status = 'unpaid' order by a.transaction_id desc");
            $cancel = DB::select("select a.*,b.TREATMENT_NAME from HOSPITAL_PATIENT_TREATMENTS a inner join hospital_treatments_list b
on a.TREATMENT_ID = b.TREATMENT_ID where a.patient_id = '" . $searchpatient . "' and a.status = 'cancel' order by a.transaction_id desc");
            //        $posts = DB::select("select a.*,b.TREATMENT_NAME from HOSPITAL_PATIENT_TREATMENTS a inner join hospital_treatments_list b
//on a.TREATMENT_ID = b.TREATMENT_ID where a.patient_id = '" . $searchpatient . "' and a.status = 'Paid' order by a.transaction_id desc");
            $posts = DB::select("
    SELECT
        a.*,
        b.TREATMENT_NAME,
        (SELECT emp_name FROM employees WHERE emp_id = a.doctor_id) AS doctor_name
    FROM
        HOSPITAL_PATIENT_TREATMENTS a
    INNER JOIN
        hospital_treatments_list b
    ON
        a.TREATMENT_ID = b.TREATMENT_ID
    WHERE
        a.patient_id = ? AND a.status = 'Paid'
    ORDER BY
        a.transaction_id DESC
", [$searchpatient]);

        } else if ($request->input('patient_no')) {

            $patient_id = HospitalPatient::where('cell_no', $request->input('patient_no'))->first();

            $visit = DB::select("select
(select name from hospital_patients where patient_id = '" . $patient_id->patient_id . "') as patient_name,
(select fname from hospital_patients where patient_id = '" . $patient_id->patient_id . "') as father,
(select cell_no from hospital_patients where patient_id = '" . $searchpatient . "') as cell_no,
 VISIT_DATE||' ('||(select emp_name from employees where emp_id=a.doctor_id)||')' as search_title,
 (select department_name from departments where department_id=a.department_id) as search_desc,
 'Diagnosis' as label_01,diagnosis as value_01,
 'Time' as label_02,time as value_02,
 'Visit ID' as label_03,patient_visit_id as value_03,
 'Edit' as label_04,case when visit_Date>=to_Date(sysdate) then 'Edit' else null end value_04,
PATIENT_VISIT_ID,
PATIENT_VISIT_ID AS PATIENT_VISIT_ID_HIDDEN,
DOCTOR_ID,
(select emp_name from employees where emp_id=a.doctor_id) as doctor,
DEPARTMENT_ID,
(select department_name from departments where department_id=a.department_id) as Department,
DIAGNOSIS,
rate_type,
SHIFT,TIME,
case
 when visit_Date>=to_Date(sysdate) then
      'Edit'
else
      null
end edit,
case
 when visit_Date=to_Date(sysdate) then
      'blue'
else
      'black'
end the_color
  from HOSPITAL_PATIENT_VISITS a
where patient_id='" . $patient_id->patient_id . "'
--and to_date(visit_date)>to_date(sysdate)
order by visit_date desc
");


            $partials = DB::select("select a.*,b.TREATMENT_NAME from HOSPITAL_PATIENT_TREATMENTS a inner join hospital_treatments_list b
on a.TREATMENT_ID = b.TREATMENT_ID where a.patient_id = '" . $searchpatient . "' and a.status = 'partial' order by a.transaction_id desc");

            $unpaids = DB::select("select a.*,b.TREATMENT_NAME from HOSPITAL_PATIENT_TREATMENTS a inner join hospital_treatments_list b
on a.TREATMENT_ID = b.TREATMENT_ID where a.patient_id = '" . $searchpatient . "' and a.status = 'unpaid' order by a.transaction_id desc");
            $cancel = DB::select("select a.*,b.TREATMENT_NAME from HOSPITAL_PATIENT_TREATMENTS a inner join hospital_treatments_list b
on a.TREATMENT_ID = b.TREATMENT_ID where a.patient_id = '" . $searchpatient . "' and a.status = 'cancel' order by a.transaction_id desc");
            $posts = DB::select("
    SELECT
        a.*,
        b.TREATMENT_NAME,
        (SELECT emp_name FROM employees WHERE emp_id = a.doctor_id) AS doctor_name
    FROM
        HOSPITAL_PATIENT_TREATMENTS a
    INNER JOIN
        hospital_treatments_list b
    ON
        a.TREATMENT_ID = b.TREATMENT_ID
    WHERE
        a.patient_id = ? AND a.status = 'Paid'
    ORDER BY
        a.transaction_id DESC
", [$searchpatient]);
            dd($posts);
            //$posts = DB::select("select a.*,b.TREATMENT_NAME from HOSPITAL_PATIENT_TREATMENTS a inner join hospital_treatments_list b
//on a.TREATMENT_ID = b.TREATMENT_ID where a.patient_id = '" . $searchpatient . "' and a.status = 'Paid' order by a.transaction_id desc");
        }

        /*Waqar Work*/
        $waqarResponsePaidTreatment = '';
        foreach ($posts as $key => $val) {

            $balance = $val->qty * $val->amount - $val->discount - $val->paid;

            $waqarResponsePaidTreatment .= '<tr>
                                                <td style="font-weight: 500;">
                                                    <a href="' . url("get_transaction_report") . '/' . $val->transaction_id . '" target="_blank" >' . $val->transaction_id . '</a>
                                                </td>
                                                <td style="font-weight: 500;">' . $val->transaction_date . '</td>
                                                <td style="font-weight: 500;">' . $val->treatment_name . '</td>
                                                <td style="font-weight: 500;">' . $val->doctor_name . '</td>
                                                <td style="font-weight: 500;">' . $val->rate_type . '</td>
                                                <td style="font-weight: 500;">' . $val->qty . '</td>
                                                <td style="font-weight: 500;">' . $val->amount . '</td>
                                                <td style="font-weight: 500;">' . $val->discount . '</td>
                                                <td style="font-weight: 500;">' . $balance . '</td>
                                                <td style="font-weight: 500;">' . $val->paid . '</td>
                                                <td style="font-weight: 500;">' . $val->status . '</td>
                                            </tr>';
        }

        $waqarResponsePartialTreatment = '';
        foreach ($partials as $key => $val) {
            $cal_w = $val->qty * $val->amount - $val->discount - $val->paid;

            $waqarResponsePartialTreatment .= '<tr>
                                <td>
                                    <a href="' . url("get_transaction_report") . '/' . $val->transaction_id . '" target="_blank" >' . $val->transaction_id . '</a>
                                </td>
                                <td>' . $val->transaction_date . '</td>
                                <td>' . $val->treatment_name . '</td>
                                <td>' . $val->patient_id . '</td>
                                <td>' . $val->rate_type . '</td>
                                <td>' . $val->qty . '</td>
                                <td>' . $cal_w . '</td>
                                <td>' . $val->paid . '</td>
                                <td>' . $val->status . '</td>
                                <td style="text-align: center" ><a href="' . url("edit_treatment") . '/' . $val->transaction_id . '" type="button" class="btn btn-primary " style="align-content: center; text-align: center;"> Cancel </a> &nbsp;&nbsp;
                                    <a href="' . url("partial_treatment_payment") . '/' . $val->transaction_id . '" type="button" class="btn btn-primary " style="align-content: center; text-align: center;"> Edit </a></td>
                            </tr>';
        }


        $waqarResponseUnpaidTreatment = '';
        foreach ($unpaids as $key => $val) {
            $waqarResponseUnpaidTreatment .= '<tr>
                                                <td>
                                                    <a href="' . url("get_transaction_report") . '/' . $val->transaction_id . '" target="_blank" >' . $val->transaction_id . '</a>
                                                </td>
                                                <td>
                                                    <input type="text" name="transaction_date"   readonly class="form-control"  value="' . $val->transaction_date . '"></td>
                                                <td>
                                                    <input type="text" name="patient_id"    readonly class="form-control" value="' . $val->patient_id . '"></td>
                                                <input type="hidden" name="transaction_id" value="' . $val->transaction_id . '">
                                                <td>
                                                    <input type="text" name="rate_type"   readonly class="form-control"  value="' . $val->rate_type . '"></td>
                                                <td>
                                                    <input type="text" name="qty"   readonly class="form-control"  value="' . $val->qty . '"></td>
                                                <td>
                                                    <input type="text" name="paid"    readonly class="form-control" value="' . $val->paid . '"></td>
                                                <td>
                                                    <input type="text" name="amount"   readonly class="form-control"  value="' . $val->amount . '"></td>
                                                <td>
                                                    <input type="text" name="status"   readonly class="form-control"  value="' . $val->status . '"></td>
                                                <td style="text-align: center" ><a href="' . url("edit_treatment") . '/' . $val->transaction_id . '" type="button" class="btn btn-primary " style="align-content: center; text-align: center;"> Cancel </a> &nbsp;&nbsp;
                                                    <a href="' . url("partial_treatment_payment") . '/' . $val->transaction_id . '" type="button" class="btn btn-primary " style="align-content: center; text-align: center;"> Edit </a>
                                                    <a href="' . url("pay_now") . '/' . $val->transaction_id . '" type="button" class="btn btn-primary " style="align-content: center; text-align: center;">Pay Now </a>
                                                </td>
                                            </tr>';
        }

        $waqarResponseCancelTreatment = '';
        foreach ($cancel as $key => $val) {
            $waqarResponseCancelTreatment .= '<tr>
                                                    <td>
                                                      <b>  <a href="' . url("get_transaction_report") . '/' . $val->transaction_id . '" target="_blank" >' . $val->transaction_id . '</a></b>
                                                    </td>
                                                    <td>' . $val->transaction_date . '</td>
                                                    <td>' . $val->patient_id . '</td>
                                                    <td>' . $val->rate_type . '</td>
                                                    <td>' . $val->qty . '</td>
                                                    <td>' . $val->paid . '</td>
                                                    <td>' . $val->return_amount . '</td>
                                                    <td>' . $val->status . '</td>
                                                </tr>';
        }
        /*Waqar Work*/

        $html = '<h3>Patient Visit Schedule</h3>';
        foreach ($visit as $key => $val) {
            $html .= '<h4 style="font-weight: 900;">' . $val->patient_name . '--(' . $val->father . ')</h4>
                    <h4 style="font-weight: 900;">' . $val->search_title . '</h4>
                    <h4 style="font-weight: 900;">' . $val->cell_no . '</h4>
                    <h4 style="font-weight: 900;">' . $val->label_01 . '</h4>
                    <h4 style="font-weight: 900;">' . $val->label_02 . '</h4>
                    <h4 style="font-weight: 900;">Visit ID: ' . $val->value_03 . '</h4>';
        }

        return array($waqarResponsePaidTreatment, $waqarResponsePartialTreatment, $waqarResponseUnpaidTreatment, $waqarResponseCancelTreatment, $html);

    }


    public function index()
    {
        //        $data=HospitalPatient::skip(10)->take(10)->get();
        //        $data=HospitalPatient::all();
        $posts = [];
        $visit = [];
        $searchpatient = '';
        $departments = Department::all();


        return view('dental.patient_dashboard.patient_dashboard', ['posts' => $posts, 'searchpatient' => $searchpatient, 'visit' => $visit, 'departments' => $departments]);
    }

    public function createTreatment($id)
    {
        // dd('stop');
        $departments = [];
        $ids = $id;
        $searchpatient = $ids;
        $visit = DB::select("select
(select name from hospital_patients where patient_id = '" . $ids . "') as patient_name,
(select cell_no from hospital_patients where patient_id = '" . $searchpatient . "') as cell_no,
 VISIT_DATE||' ('||(select emp_name from employees where emp_id=a.doctor_id)||')' as search_title,
 (select department_name from departments where department_id=a.department_id) as search_desc,
 'Diagnosis' as label_01,diagnosis as value_01,
 'Time' as label_02,time as value_02,
 'Visit ID' as label_03,patient_visit_id as value_03,
 'Edit' as label_04,case when visit_Date>=to_Date(sysdate) then 'Edit' else null end value_04,
PATIENT_VISIT_ID,
PATIENT_VISIT_ID AS PATIENT_VISIT_ID_HIDDEN,
DOCTOR_ID,
(select emp_name from employees where emp_id=a.doctor_id) as doctor,
DEPARTMENT_ID,
(select department_name from departments where department_id=a.department_id) as Department,
DIAGNOSIS,
rate_type,
SHIFT,TIME,
case
 when visit_Date>=to_Date(sysdate) then
      'Edit'
else
      null
end edit,
case
 when visit_Date=to_Date(sysdate) then
      'blue'
else
      'black'
end the_color
  from HOSPITAL_PATIENT_VISITS a
where patient_id='" . $ids . "'
--and to_date(visit_date)>to_date(sysdate)
order by visit_date desc
");
        $partials = DB::select("select a.*,b.TREATMENT_NAME from HOSPITAL_PATIENT_TREATMENTS a inner join hospital_treatments_list b
on a.TREATMENT_ID = b.TREATMENT_ID where a.patient_id = '" . $ids . "' and a.status = 'partial' order by a.transaction_id desc");
        //        dd($partials);
        $unpaids = DB::select("select a.*,b.TREATMENT_NAME from HOSPITAL_PATIENT_TREATMENTS a inner join hospital_treatments_list b
on a.TREATMENT_ID = b.TREATMENT_ID where a.patient_id = '" . $ids . "' and a.status = 'unpaid' order by a.transaction_id desc");
        $cancel = DB::select("select a.*,b.TREATMENT_NAME from HOSPITAL_PATIENT_TREATMENTS a inner join hospital_treatments_list b
on a.TREATMENT_ID = b.TREATMENT_ID where a.patient_id = '" . $ids . "' and a.status = 'cancel' order by a.transaction_id desc");
        $posts = DB::select("select a.*,b.TREATMENT_NAME from HOSPITAL_PATIENT_TREATMENTS a inner join hospital_treatments_list b
on a.TREATMENT_ID = b.TREATMENT_ID where a.patient_id = '" . $ids . "' and a.status = 'Paid' order by a.transaction_id desc");

        $hospital_patients = HospitalPatient::where('patient_id', $ids)->first();
        $treatments = DB::select(" select treatment_name,treatment_id from hospital_treatments_list
order by treatment_name");
        $all_active_emp = DB::select("select emp_name,emp_id from employees where emp_status='Active'
        order by emp_name");
        return view('dental.patient_dashboard.create_new_treatment', [
            'treatments' => $treatments,
            'ids' => $ids,
            'hospital_patients' => $hospital_patients,
            'posts' => $posts,
            'searchpatient' => $searchpatient,
            'visit' => $visit,
            'departments' => $departments,
            'partials' => $partials,
            'unpaids' => $unpaids,
            'cancel' => $cancel,
            'all_active_emp' => $all_active_emp
        ]);
    }

    public function storeTreatment(Request $request)
    {
        //dd($request->doctor_name);
        $userprofile = $request->session()->get('userinfo');
        $todayDate = Carbon::now()->format('Y-m-d');

        //GET EMPLOYEE CODE
        //        $data = HospitalPatientTreatment::latest('transaction_id')->first();
        $data = DB::select('select max(transaction_id) as trns_id from hospital_patient_treatments');
        $tesla = $data[0]->trns_id + 1;
        $validator = Validator::make($request->all(), [
            //            'name' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            //dd("error");
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        } else {

            $dob = Carbon::parse($request->treatment_date)->format('Y-m-d');
            $status = '';
            if ($request->balance > '0') {
                $status = "partial";
            } elseif ($request->balance == '0') {
                $status = "Paid";
            } elseif ($request->paid == '0') {
                $status = "unpaid";
            } else {
                $status = "unpaid";
            }
            $visit = DB::select("select max(patient_visit_id) as latest_visit_id from hospital_patient_visits where patient_id='" . $request->patient_id . "'");

            $dental_hospital_patient = HospitalPatientTreatment::create(
                [
                    'patient_id' => $request->patient_id,
                    'patient_visit_id' => $visit[0]->latest_visit_id,
                    'transaction_id' => $tesla,
                    'transaction_date' => $dob,
                    'treatment_id' => $request->treatment_ids,
                    'narration' => null,
                    'department_id' => $request->department_id,
                    'doctor_id' => $request->doctor_name,
                    'entry_date' => $dob,
                    'entry_user' => $userprofile->emp_id,
                    'rate_type' => $request->sel_user,
                    'qty' => $request->qty,
                    'amount' => $request->amount,
                    'discount' => $request->discount,
                    'paid' => $request->paid,
                    'status' => $status,
                    'status_change_by' => null,
                    'return_amount' => '0',
                    'cancel_reason' => null,
                ]
            );

            $return_msg = 'Patient Treatment Created Successfully';

            return $return_msg;
            //return redirect()->back()->with('success', 'Patient Treatment Created Successfully');
        }
    }

    public function getTreamenttAmount(Request $request)
    {
        $input = $request->all();
        $search_data = DB::select("select * from hospital_treatments_list where treatment_id='" . $input['treatment_id'] . "'");
        //        $search_data=ClgFeeStructure::find($input['fee_id']);
        $output = [
            'response' => [
                'code' => 200,
                'data' => $search_data
            ]
        ];
        return response()->json($output);
    }
    public function edit(Request $request, $id)
    {
        $patients = HospitalPatientTreatment::where('transaction_id', $id)->first();
        $doctors = DB::select("select a.emp_name, b.doctor_id
from employees a
inner join hospital_patients b on a.emp_id = b.doctor_id
where b.patient_id ='" . $patients->patient_id . "'");
        return view('dental.patient_dashboard.edit_patient_treatment', ['patients' => $patients, 'doctors' => $doctors]);
    }

    //    *************************************************************************************************

    public function Cancel(Request $request)
    {
        $userprofile = $request->session()->get('userinfo');
        $patient = DB::table('hospital_patient_treatments')
            ->where('transaction_id', $request->transaction_id)
            ->update([
                'return_amount' => $request->return_amount,
                'status' => 'cancel',
                'status_change_by' => $userprofile->emp_id,
                'cancel_reason' => $request->cancel_reason
            ]);
        //        $userprofile = $request->session()->get('userinfo');
        return redirect()->back()->with('success', 'treatment Canceled Successfully');
    }

    //**********************************************************************************************************
    public function update(Request $request)
    {
        $userprofile = $request->session()->get('userinfo');
        if ($request->balance < 0) {
            $status = "partial";
        } elseif ($request->balance == 0) {
            $status = "Paid";
        } else {
            $status = "unpaid";
        }

        $patient = DB::table('hospital_patient_treatments')
            ->where('transaction_id', $request->transaction_id)
            ->update([
                'paid' => $request->balance,
                'status' => $status,
                'status_change_by' => $userprofile->emp_id
            ]);
        //        $userprofile = $request->session()->get('userinfo');

        return redirect()->back()->with('success', 'treatment Updated Successfully');
    }
    public function PartialTreatment(Request $request, $id)
    {
        $patients = HospitalPatientTreatment::where('transaction_id', $id)->first();
        $doctors = DB::select("select a.emp_name, b.doctor_id
from employees a
inner join hospital_patients b on a.emp_id = b.doctor_id
where b.patient_id ='" . $patients->patient_id . "'");

        return view('dental.patient_dashboard.partial_treatment', ['patients' => $patients, 'doctors' => $doctors]);
    }

    public function createVisit(Request $request, $id)
    {
        $ids = $id;
        $hospital_patients = HospitalPatient::where('patient_id', $ids)->first();
        $treatments = DB::select(" select treatment_name,treatment_id from hospital_treatments_list
        order by treatment_name");
        $data = HospitalPatient::latest('patient_id')->first();
        $tesla = $data->patient_id + 1;
        $doctors = Employee::all();
        $departments = DB::select("select department_name,department_id
        from departments where faculty_id=5 and institute_id=15
        order by department_id");
        $userprofile = $request->session()->get('userinfo');
        $date = $todayDate = Carbon::now();
        return view('dental.patient_dashboard.create_patient_visit', ['treatments' => $treatments, 'ids' => $ids, 'hospital_patients' => $hospital_patients, 'data' => $data, 'tesla' => $tesla, 'doctors' => $doctors, 'departments' => $departments, 'userprofile' => $userprofile, 'date' => $date]);
    }

    public function updateVisit(Request $request)
    {
        $userprofile = $request->session()->get('userinfo');
        $patient = DB::table('hospital_patient_treatments')
            ->where('transaction_id', $request->transaction_id)
            ->update([
                'return_amount' => $request->return_amount,
                'status' => 'cancel',
                'status_change_by' => $userprofile->emp_id,
                'cancel_reason' => $request->cancel_reason
            ]);
        //        $userprofile = $request->session()->get('userinfo');
        return redirect()->back()->with('success', 'treatment Canceled Successfully');
    }

    public function storeVisit(Request $request)
    {
        $userprofile = $request->session()->get('userinfo');
        $todayDate = Carbon::now()->format('Y-m-d');

        //GET EMPLOYEE CODE
        $data = HospitalPatientVisit::where('patient_id', $request->patient_id)->latest('patient_visit_id')->first();
        //        $tesla = $data->patient_visit_id + 1;
        $tesla = $data->patient_visit_id;
        $newAdmNo = ++$tesla;
        $validator = Validator::make($request->all(), [
            //            'name' => 'required|string|max:255',
        ]);
        //dd($data->patient_visit_id);
        if ($validator->fails()) {
            dd("error");
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        } else {

            $dob = Carbon::parse($request->visitt_date)->format('d-M-y');

            $dental_hospital_patient = HospitalPatientVisit::create(
                [
                    'patient_visit_id' => $newAdmNo,
                    'patient_id' => $request->patient_id,
                    'visit_date' => $dob,
                    'visit_type' => 'Fresh',
                    'rate_type' => $request->rate_type,
                    'diagnosis' => $request->diagnosis,
                    'department_id' => $request->department_id,
                    'doctor_id' => $request->doctor_id,
                    'shift' => $request->shift,
                    'time' => $request->time,
                    'patient_health_history' => 'null',
                    'medicine_used' => 'null',
                    'entry_date' => $dob,
                    'entry_user' => $userprofile->emp_id,
                    'discharge_advice' => 'null',
                    'discharge_date' => $dob,
                    'discharge_by' => '1313622'
                ]
            );

            return redirect()->back()->with('success', 'Patient Visit Created Successfully');
        }
    }

    public function payNow(Request $request, $id)
    {
        $userprofile = $request->session()->get('userinfo');
        $updated_data = HospitalPatientTreatment::select('*')->where('transaction_id', $id)->first();
        $patient = DB::table('hospital_patient_treatments')
            ->where('transaction_id', $id)
            ->update([
                'paid' => $updated_data->amount,
                'status' => 'Paid',
                'status_change_by' => $userprofile->emp_id,
                //                'cancel_reason' => $request->cancel_reason
            ]);
        //        $userprofile = $request->session()->get('userinfo');
        return redirect()->back()->with('success', 'Paid Successfully');
    }

    public function search_old_patient()
    {
        $patient_result = [];
        return view('dental.old_patient.old_patient', ['patient_result' => $patient_result]);
    }
    public function search_old_patient_result(Request $request)
    {
        $patient_result = DB::select("select * from hospital_patients where cell_no = '" . $request->patient_no . "'");
        return view('dental.old_patient.old_patient', ['patient_result' => $patient_result]);
    }


    //////////////////////////       PATIENT MEDICAL HISTORY FROM        \\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\

    public function patientMedicalHistoryForm(Request $request)
    {
        $record_no = DB::table('DENTAL_PATIENT_PROFILE')->max('record_no') ?? 0;
        $record_no += 1;

        // $doctors = DB::table('employees as a')
        // ->leftJoin('hospital_patients as b', 'a.emp_id', '=', 'b.doctor_id')
        // ->select('a.emp_name', 'b.doctor_id')
        // ->where('a.emp_status', 'Active') 
        // ->where('a.department_id', '".$input['department_id']."') 
        // ->groupBy('a.emp_name', 'b.doctor_id') 
        // ->orderBy('a.emp_name', 'ASC') 
        // ->get();

        // $departments = DB::table('departments as d')
        // ->leftJoin('hospital_patients as b', 'd.department_id', '=', 'b.department_id')
        // ->select('d.department_name', 'b.department_id')
        // ->groupBy('d.department_name', 'b.department_id') 
        // ->orderBy('d.department_name', 'ASC') 
        // ->get();

        $departments = DB::select("select department_name,department_id,department_short_name
        from departments where faculty_id=5 and institute_id=15
        order by department_id");
        $get_patient = DB::table('hospital_patients')
            ->select('patient_id', DB::raw('MIN(name) as name'))
            ->groupBy('patient_id')
            ->get();
        $doc = DB::table('employees as a')
            ->leftJoin('hospital_patients as b', 'a.emp_id', '=', 'b.doctor_id')
            ->select('a.emp_id', 'a.emp_name') // Ensure correct column order
            ->where('a.emp_status', 'Active')
            ->orderBy('a.emp_name', 'ASC')
            ->distinct()
            ->get();


        // dd($doc);


        return view('dental.patient_medical_history.create', compact('record_no', 'get_patient', 'departments', 'doc'));
    }

    public function getPatients(Request $request)
    {
            $search = $request->input('q'); 

        $patients = DB::table('dental_patient_profile')
        ->select('record_no', DB::raw('MIN(TRIM(patient_name)) as patient_name'))
        ->groupBy('record_no')
        ->when($search, function ($query, $search) {
            $search = trim(strtolower($search)); 
    
            return $query->where(function ($subQuery) use ($search) {
                $subQuery->whereRaw("LOWER(TRIM(patient_name)) LIKE ?", ["%$search%"])
                    ->orWhere('record_no', 'like', "%$search%");
            });
        })
        ->limit(50) 
        ->get();
    

        return response()->json($patients ?: []);
    }



    public function check_patientduplication(Request $request)
    {
        $cnic_no = str_replace(['-', '_'], '', $request->cnic_no); 
        $exists = DB::table('hospital_patients')
            ->whereRaw("REPLACE(REPLACE(nic_no, '-', ''), '_', '') = ?", [$cnic_no]) 
            ->exists();
        // dd( $exists);


        return response()->json(['duplicate_error' => $exists ? 1 : 0]);
    }





    public function getDoctor(Request $request)
    {
        try {

            $search_data = DB::table('employees as a')
                ->leftJoin('hospital_patients as b', 'a.emp_id', '=', 'b.doctor_id')
                ->select('a.emp_name', 'a.emp_id')
                ->where('a.emp_status', 'Active')
                ->where('a.department_id', $request->input('department_id'))
                ->orderBy('a.emp_name', 'ASC')
                ->distinct('a.emp_id')
                ->get();

            if ($search_data->isEmpty()) {
                return response()->json([
                    'response' => [
                        'code' => 404,
                        'message' => 'No doctors found for the selected department.',
                        'data' => [],
                    ],
                ]);
            }

            return response()->json([
                'response' => [
                    'code' => 200,
                    'message' => 'Doctors retrieved successfully.',
                    'data' => $search_data,
                ],
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'response' => [
                    'code' => 422,
                    'message' => 'Validation error.',
                    'errors' => $e->errors(),
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'response' => [
                    'code' => 500,
                    'message' => 'An unexpected error occurred.',
                    'error' => $e->getMessage(),
                ],
            ]);
        }
    }


    public function patientMedicalHistoryList(Request $request)
    {
        if ($request->ajax()) {
            $query = DB::table('DENTAL_PATIENT_PROFILE')
                ->select(
                    'record_no',
                    'date',
                    'patient_name',
                    'gender',
                    'marital_status',
                    'age',
                    'no_of_children',
                    'educational_status',
                    'referred_by',
                    'contact_no',
                    'cnic_no',
                    'occupation',
                    'address'
                )
                ->orderByDesc('record_no'); 
    
            return DataTables::of($query)
                ->addIndexColumn()
                ->make(true);
        }
    
        return view('dental.patient_medical_history.list');
    }
    



    public function patientMedicalHistoryStore(Request $request)
    {

        // dd($request->all());

        try {

            $validator = Validator::make(
                $request->all(),
                [
                    'record_no' => 'required',
                    'patient_name' => 'required',
                ],
                [
                    'record_no.required' => 'This Field is Required',
                    'patient_name.required' => 'This Field is Required',
                ]
            );


            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }

            $record_no = DB::table('DENTAL_PATIENT_PROFILE')->max('record_no') ?? 0;
            $record_no += 1;

            $id = DB::table('DENTAL_PATIENT_PROFILE')->max('id') ?? 0;
            $id += 1;

            $hospital_patient = [
                'name' => $request->input('patient_name') ?: null,
                'old_no' => $request->input('old_no') ?: null,
                'fname' => $request->input('father_name') ? $request->input('father_name') : ($request->input('husband_name') ? $request->input('husband_name') : null),
                'gender' => $request->input('gender') ?: null,
                'nic_no' => $request->input('cnic_no') ?: null,
                'dob' => $request->input('dob') ?: null,
                'cell_no' => $request->input('patient_cell_no') ?: null,
                'phone_no' => $request->input('contact_no') ?: null,
                'address' => $request->input('address') ?: null,
                'department_id' => $request->input('department_id') ?: null,
                'doctor_id' => $request->input('doctor_id') ?: null,
                'shift' => $request->input('shift') ?: null,
                'time' => $request->input('time') ?: null,
                'rate_type' => $request->input('rate_type') ?: null,
            ];

            $dental_patient_profile = [
                'date' => $request->input('date') ?: null,
                'patient_name' => $request->input('patient_name') ?: null,
                'old_no' => $request->input('old_no') ?: null,
                'father_name' => $request->input('father_name') ? $request->input('father_name') : ($request->input('husband_name') ? $request->input('husband_name') : null),
                'gender' => $request->input('gender') ?: null,
                'marital_status' => $request->input('marital_status') ?: null,
                'age' => $request->input('age') ?: null,
                'no_of_children' => $request->input('no_of_children') ?: null,
                'educational_status' => $request->input('educational_status') ?: null,
                'referred_by' => $request->input('referred_by') ?: null,
                'contact_no' => $request->input('contact_no') ?: null,
                'cnic_no' => $request->input('cnic_no') ?: null,
                'occupation' => $request->input('occupation') ?: null,
                'address' => $request->input('address') ?: null,
                'age_unit' => $request->input('age_unit') ?: null,
                'dob' => $request->input('dob') ?: null,
                'patient_cell_no' => $request->input('patient_cell_no') ?: null,
                'department_id' => $request->input('department_id') ?: null,
                'doctor_id' => $request->input('doctor_id') ?: null,
                'shift' => $request->input('shift') ?: null,
                'time' => $request->input('time') ?: null,
                'rate_type' => $request->input('rate_type') ?: null,
                'presenting_complaints' => $request->input('presenting_complaints') ?: null,
                'allergies' => $request->input('allergies') ?: null,
                'hospitalization_details' => $request->input('hospitalization_details') ?: null,
                'medications' => $request->input('medications') ?: null,
                'family_medical_history' => $request->input('family_medical_history') ?: null,
                'gutka_duration' => $request->input('gutka_duration') ?: null,
                'gutka_frequency' => $request->input('gutka_frequency') ?: null,
                'smoking_duration' => $request->input('smoking_duration') ?: null,
                'smoking_frequency' => $request->input('smoking_frequency') ?: null,
                'tobacco_duration' => $request->input('tobacco_duration') ?: null,
                'tobacco_frequency' => $request->input('tobacco_frequency') ?: null,
                'chalia_duration' => $request->input('chalia_duration') ?: null,
                'chalia_frequency' => $request->input('chalia_frequency') ?: null,
                'naswar_duration' => $request->input('naswar_duration') ?: null,
                'naswar_frequency' => $request->input('naswar_frequency') ?: null,
                'alcohol_duration' => $request->input('alcohol_duration') ?: null,
                'alcohol_frequency' => $request->input('alcohol_frequency') ?: null,
                'pan_duration' => $request->input('pan_duration') ?: null,
                'pan_frequency' => $request->input('pan_frequency') ?: null,
                'pulse' => $request->input('pulse') ?: null,
                'bp' => $request->input('bp') ?: null,
                'respiratory_rate' => $request->input('respiratory_rate') ?: null,
                'temperature' => $request->input('temperature') ?: null,
                'osf_description' => $request->input('osf_description') ?: null,
                'ou_description' => $request->input('ou_description') ?: null,
                'wp_description' => $request->input('wp_description') ?: null,
                'name' => $request->input('name') ?: null,
                'reg_no' => $request->input('reg_no') ?: null,
                'restoration_18' => $request->input('restoration_18') ?: null,
                'restoration_17' => $request->input('restoration_17') ?: null,
                'restoration_16' => $request->input('restoration_16') ?: null,
                'restoration_15' => $request->input('restoration_15') ?: null,
                'restoration_14' => $request->input('restoration_14') ?: null,
                'restoration_13' => $request->input('restoration_13') ?: null,
                'restoration_12' => $request->input('restoration_12') ?: null,
                'restoration_11' => $request->input('restoration_11') ?: null,
                'restoration_21' => $request->input('restoration_21') ?: null,
                'restoration_22' => $request->input('restoration_22') ?: null,
                'restoration_23' => $request->input('restoration_23') ?: null,
                'restoration_24' => $request->input('restoration_24') ?: null,
                'restoration_25' => $request->input('restoration_25') ?: null,
                'restoration_26' => $request->input('restoration_26') ?: null,
                'restoration_27' => $request->input('restoration_27') ?: null,
                'restoration_28' => $request->input('restoration_28') ?: null,
                'dental_decay_18' => $request->input('dental_decay_18') ?: null,
                'dental_decay_17' => $request->input('dental_decay_17') ?: null,
                'dental_decay_16' => $request->input('dental_decay_16') ?: null,
                'dental_decay_15' => $request->input('dental_decay_15') ?: null,
                'dental_decay_14' => $request->input('dental_decay_14') ?: null,
                'dental_decay_13' => $request->input('dental_decay_13') ?: null,
                'dental_decay_12' => $request->input('dental_decay_12') ?: null,
                'dental_decay_11' => $request->input('dental_decay_11') ?: null,
                'dental_decay_21' => $request->input('dental_decay_21') ?: null,
                'dental_decay_22' => $request->input('dental_decay_22') ?: null,
                'dental_decay_23' => $request->input('dental_decay_23') ?: null,
                'dental_decay_24' => $request->input('dental_decay_24') ?: null,
                'dental_decay_25' => $request->input('dental_decay_25') ?: null,
                'dental_decay_26' => $request->input('dental_decay_26') ?: null,
                'dental_decay_27' => $request->input('dental_decay_27') ?: null,
                'dental_decay_28' => $request->input('dental_decay_28') ?: null,
                'dental_decay_48' => $request->input('dental_decay_48') ?: null,
                'dental_decay_47' => $request->input('dental_decay_47') ?: null,
                'dental_decay_46' => $request->input('dental_decay_46') ?: null,
                'dental_decay_45' => $request->input('dental_decay_45') ?: null,
                'dental_decay_44' => $request->input('dental_decay_44') ?: null,
                'dental_decay_43' => $request->input('dental_decay_43') ?: null,
                'dental_decay_42' => $request->input('dental_decay_42') ?: null,
                'dental_decay_41' => $request->input('dental_decay_41') ?: null,
                'dental_decay_31' => $request->input('dental_decay_31') ?: null,
                'dental_decay_32' => $request->input('dental_decay_32') ?: null,
                'dental_decay_33' => $request->input('dental_decay_33') ?: null,
                'dental_decay_34' => $request->input('dental_decay_34') ?: null,
                'dental_decay_35' => $request->input('dental_decay_35') ?: null,
                'dental_decay_36' => $request->input('dental_decay_36') ?: null,
                'dental_decay_37' => $request->input('dental_decay_37') ?: null,
                'dental_decay_38' => $request->input('dental_decay_38') ?: null,
                'restoration_48' => $request->input('restoration_48') ?: null,
                'restoration_47' => $request->input('restoration_47') ?: null,
                'restoration_46' => $request->input('restoration_46') ?: null,
                'restoration_45' => $request->input('restoration_45') ?: null,
                'restoration_44' => $request->input('restoration_44') ?: null,
                'restoration_43' => $request->input('restoration_43') ?: null,
                'restoration_42' => $request->input('restoration_42') ?: null,
                'restoration_41' => $request->input('restoration_41') ?: null,
                'restoration_31' => $request->input('restoration_31') ?: null,
                'restoration_32' => $request->input('restoration_32') ?: null,
                'restoration_33' => $request->input('restoration_33') ?: null,
                'restoration_34' => $request->input('restoration_34') ?: null,
                'restoration_35' => $request->input('restoration_35') ?: null,
                'restoration_36' => $request->input('restoration_36') ?: null,
                'restoration_37' => $request->input('restoration_37') ?: null,
                'restoration_38' => $request->input('restoration_38') ?: null,
                'restoration_55' => $request->input('restoration_55') ?: null,
                'restoration_54' => $request->input('restoration_54') ?: null,
                'restoration_53' => $request->input('restoration_53') ?: null,
                'restoration_52' => $request->input('restoration_52') ?: null,
                'restoration_51' => $request->input('restoration_51') ?: null,
                'restoration_61' => $request->input('restoration_61') ?: null,
                'restoration_62' => $request->input('restoration_62') ?: null,
                'restoration_63' => $request->input('restoration_63') ?: null,
                'restoration_64' => $request->input('restoration_64') ?: null,
                'restoration_65' => $request->input('restoration_65') ?: null,
                'dental_decay_55' => $request->input('dental_decay_55') ?: null,
                'dental_decay_54' => $request->input('dental_decay_54') ?: null,
                'dental_decay_53' => $request->input('dental_decay_53') ?: null,
                'dental_decay_52' => $request->input('dental_decay_52') ?: null,
                'dental_decay_51' => $request->input('dental_decay_51') ?: null,
                'dental_decay_61' => $request->input('dental_decay_61') ?: null,
                'dental_decay_62' => $request->input('dental_decay_62') ?: null,
                'dental_decay_63' => $request->input('dental_decay_63') ?: null,
                'dental_decay_64' => $request->input('dental_decay_64') ?: null,
                'dental_decay_65' => $request->input('dental_decay_65') ?: null,
                'dental_decay_85' => $request->input('dental_decay_85') ?: null,
                'dental_decay_84' => $request->input('dental_decay_84') ?: null,
                'dental_decay_83' => $request->input('dental_decay_83') ?: null,
                'dental_decay_82' => $request->input('dental_decay_82') ?: null,
                'dental_decay_81' => $request->input('dental_decay_81') ?: null,
                'dental_decay_71' => $request->input('dental_decay_71') ?: null,
                'dental_decay_72' => $request->input('dental_decay_72') ?: null,
                'dental_decay_73' => $request->input('dental_decay_73') ?: null,
                'dental_decay_74' => $request->input('dental_decay_74') ?: null,
                'dental_decay_75' => $request->input('dental_decay_75') ?: null,
                'restoration_85' => $request->input('restoration_85') ?: null,
                'restoration_84' => $request->input('restoration_84') ?: null,
                'restoration_83' => $request->input('restoration_83') ?: null,
                'restoration_82' => $request->input('restoration_82') ?: null,
                'restoration_81' => $request->input('restoration_81') ?: null,
                'restoration_71' => $request->input('restoration_71') ?: null,
                'restoration_72' => $request->input('restoration_72') ?: null,
                'restoration_73' => $request->input('restoration_73') ?: null,
                'restoration_74' => $request->input('restoration_74') ?: null,
                'restoration_75' => $request->input('restoration_75') ?: null,
                'cpitn_17_16' => $request->input('cpitn_17_16') ?: null,
                'cpitn_11' => $request->input('cpitn_11') ?: null,
                'cpitn_26_27' => $request->input('cpitn_26_27') ?: null,
                'cpitn_47_46' => $request->input('cpitn_47_46') ?: null,
                'cpitn_31' => $request->input('cpitn_31') ?: null,
                'cpitn_36_37' => $request->input('cpitn_36_37') ?: null,

                'restorative_flag' => isset($request->restorative_flag) ? '1' : '0',
                'oral_surgery_flag' => isset($request->oral_surgery_flag) ? '1' : '0',
                'crown_bridge_flag' => isset($request->crown_bridge_flag) ? '1' : '0',
                'periodontology_flag' => isset($request->periodontology_flag) ? '1' : '0',
                'prosthodontic_flag' => isset($request->prosthodontic_flag) ? '1' : '0',
                'orthodontics_flag' => isset($request->orthodontics_flag) ? '1' : '0',

                'shortness_of_breath' => isset($request->shortness_of_breath) ? '1' : '0',
                'racing_or_irregular_heartbeat' => isset($request->racing_or_irregular_heartbeat) ? '1' : '0',
                'swollen_ankles' => isset($request->swollen_ankles) ? '1' : '0',
                'chest_pain_or_angina' => isset($request->chest_pain_or_angina) ? '1' : '0',
                'high_blood_pressure' => isset($request->high_blood_pressure) ? '1' : '0',
                'bleeding_disorders' => isset($request->bleeding_disorders) ? '1' : '0',
                'hepatitis_b_or_c' => isset($request->hepatitis_b_or_c) ? '1' : '0',
                'reflux_or_heart_burn' => isset($request->reflux_or_heart_burn) ? '1' : '0',
                'indigestion' => isset($request->indigestion) ? '1' : '0',
                'nausea_or_vomiting' => isset($request->nausea_or_vomiting) ? '1' : '0',
                'bowel_problems' => isset($request->bowel_problems) ? '1' : '0',
                'jaundice' => isset($request->jaundice) ? '1' : '0',
                'kidney' => isset($request->kidney) ? '1' : '0',
                'prostate' => isset($request->prostate) ? '1' : '0',
                'pregnancy' => isset($request->pregnancy) ? '1' : '0',
                'nursing' => isset($request->nursing) ? '1' : '0',
                'fainting_or_dizzy' => isset($request->fainting_or_dizzy) ? '1' : '0',
                'spells' => isset($request->spells) ? '1' : '0',
                'epilepsy_or_seizures' => isset($request->epilepsy_or_seizures) ? '1' : '0',
                'neuralgia' => isset($request->neuralgia) ? '1' : '0',
                'stroke_or_tia' => isset($request->stroke_or_tia) ? '1' : '0',
                'coughing_spells' => isset($request->coughing_spells) ? '1' : '0',
                'asthma' => isset($request->asthma) ? '1' : '0',
                'tuberculosis' => isset($request->tuberculosis) ? '1' : '0',
                'chronic_obstructive_airway_disease' => isset($request->chronic_obstructive_airway_disease) ? '1' : '0',
                'diabetes' => isset($request->diabetes) ? '1' : '0',
                'thyroid_disorders' => isset($request->thyroid_disorders) ? '1' : '0',
                'adrenal_insufficiency' => isset($request->adrenal_insufficiency) ? '1' : '0',
                'others' => isset($request->others) ? '1' : '0',

                'oral_submucous_fibrosis_flag' => isset($request->oral_submucous_fibrosis_flag) ? '1' : '0',
                'oral_ulceration_flag' => isset($request->oral_ulceration_flag) ? '1' : '0',
                'white_patches_flag' => isset($request->white_patches_flag) ? '1' : '0',

            ];

            DB::beginTransaction();

            if (!empty($request->input('patient_id'))) {
                $hospital_patient['updated_by'] = Auth::user()->emp_id;
                $hospital_patient['updated_at'] = now();

                DB::table('hospital_patients')->where('patient_id', $request->patient_id)->update($hospital_patient);
            } else {
                $hospital_patient['patient_id'] = !empty($request->input('patient_id')) ? $request->input('patient_id') : $record_no;

                $hospital_patient['entry_user'] = Auth::user()->emp_id;
                $hospital_patient['entry_date'] = now();
                $hospital_patient['dpp_flag'] = 'Y';

                DB::table('hospital_patients')->insert($hospital_patient);
            }

            if (!empty($request->input('patient_id'))) {
                $dental_patient_profile['updated_by'] = Auth::user()->emp_id;
                $dental_patient_profile['updated_at'] = Carbon::now();
                DB::table('dental_patient_profile')->where('record_no', $request->patient_id)->update($dental_patient_profile);
            } else {
                $dental_patient_profile['id'] = $id;
                $dental_patient_profile['record_no'] = $record_no;
                $dental_patient_profile['created_by'] = Auth::user()->emp_id;
                $dental_patient_profile['created_at'] = Carbon::now();
                DB::table('dental_patient_profile')->insert($dental_patient_profile);
            }

            if ($request->has('health_condition') && is_array($request->health_condition)) {

                $filteredproduct = array_filter($request->health_condition, function ($row) {
                    return count(array_filter($row)) > 0;
                });

                $id_dphc = DB::table('dental_patient_health_condition')->max('id') ?? 0;
                $id_dphc += 1;

                $exists_in_dphc = DB::table('dental_patient_health_condition')
                    ->where('record_no', $request->patient_id)
                    ->exists();

                if (!empty($request->input('patient_id')) && !empty($request->dpp_flag) && $exists_in_dphc == true) {
                    DB::table('dental_patient_health_condition')
                        ->where('record_no', $request->patient_id)
                        ->delete();
                }
                foreach ($filteredproduct as $index => $row) {
                    $data = [
                        'name_of_drug' => $row['name_of_drug'],
                        'for_what_condition' => $row['for_what_condition'],
                        'dose_and_frequency_of_use' => $row['dose_and_frequency_of_use'],
                    ];

                    if (!empty($request->input('patient_id'))) {
                        $data += [
                            'id' => $id_dphc,
                            'record_no' => $request->patient_id,
                            'patient_name' => $request->input('patient_name'),
                        ];
                        $insertedtableData = DB::table('dental_patient_health_condition')->insert($data);

                    } else {

                        $data += [
                            'id' => $id_dphc,
                            'record_no' => $record_no,
                            'patient_name' => $request->input('patient_name'),
                        ];
                        $insertedtableData = DB::table('dental_patient_health_condition')->insert($data);
                    }


                    if (!$insertedtableData) {
                        throw new \Exception('Failed to insert row ' . ($index + 1));
                    }
                    $id_dphc++;

                }

            }

            DB::commit();
            if (empty($request->input('patient_id'))) {

            $responseData = [
                'status' => true,
                'message' => 'Patient Profile Created Successfully',
            ];
        }else{
            $responseData = [
                'status' => true,
                'message' => 'Patient Profile Update Successfully',
            ];
        }
            
            if (empty($request->input('patient_id'))) {
                $responseData['patient_id'] = $request->record_no;
            }
            
            return response()->json($responseData);
            
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'status' => false,
                'message' => 'An unexpected error occurred: ' . $e->getMessage()
            ], 500);
        }


    }



}
