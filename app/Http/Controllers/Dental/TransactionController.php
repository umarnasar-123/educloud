<?php

namespace App\Http\Controllers\Dental;

use App\Http\Controllers\Controller;
use App\Models\Dental\Department;
use App\Models\Dental\HospitalPatient;
use App\Models\Dental\HospitalPatientTreatment;
use App\Models\Dental\HospitalTreatmentsList;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use PDF;

class TransactionController extends Controller
{
    public  function  index()
    {
        //        $posts[0]=[];
        $posts = [];
        //        $visit=[];
        $searchtransaction = '';
        $departments = HospitalTreatmentsList::all();

        return view('dental.dental_transaction.transactions', ['posts' => $posts, 'searchtransaction' => $searchtransaction, 'departments' => $departments]);
    }

    public function getTransaction(Request $request)
    {
        // Get the search value from the request
        //        $classes = HospitalPatient::all();
        //        $programs = ClgProgram::all();
        $searchtransaction = $request->input('searchtransactions');
        $departments = HospitalTreatmentsList::all();
        $posts = DB::select("select
TRANSACTION_ID,
TRANSACTION_DATE,
TREATMENT_ID,
(select treatment_name from hospital_treatments_list where treatment_id=a.treatment_id) as Treatment,
PATIENT_ID,
PATIENT_VISIT_ID,
NARRATION,
DEPARTMENT_ID,
DOCTOR_ID,
ENTRY_DATE,
ENTRY_USER,
RATE_TYPE,
QTY,
AMOUNT,
DISCOUNT,
nvl((QTY*AMOUNT),0) as Total,
nvl((QTY*AMOUNT),0)-NVL(DISCOUNT,0) AS Net,
PAID,
(nvl((QTY*AMOUNT),0)-NVL(DISCOUNT,0))-nvl(PAID,0) As Balance,
--nvl((QTY*(AMOUNT-NVL(DISCOUNT,0))),0)-nvl(PAID,0) AS Balance,
STATUS,
STATUS_CHANGE_BY
from HOSPITAL_PATIENT_TREATMENTS a
where transaction_id = '" . $searchtransaction . "'
and status='Paid'
order by transaction_Date desc,transaction_id desc");

        //$doctor= DB::select("select a.emp_name, b.doctor_id
        //from employees a
        //inner join hospital_patients b on a.emp_id = b.doctor_id
        //where b.patient_id = '1313621';");

        return view('dental.dental_transaction.transactions', ['posts' => $posts, 'searchtransaction' => $searchtransaction, 'departments' => $departments]);
    }

    public  function  update(Request $request)
    {
        $patient = HospitalPatientTreatment::where('transaction_id', $request->transaction_id)->first();
        $patient->patient_id  = $request->patient_id;
        $patient->patient_visit_id  = $request->patient_visit_id;
        $patient->transaction_id  = $request->transaction_id;
        $patient->transaction_date  = $request->transaction_date;
        $patient->treatment_id  = $request->treatment_id;
        $patient->narration  = $request->narration;
        $patient->department_id  = $request->department_id;
        $patient->doctor_id  = $request->doctor_id;
        $patient->entry_date  = $request->entry_date;
        $patient->entry_user  = $request->entry_user;
        $patient->rate_type  = $request->rate_type;
        $patient->qty  = $request->qty;
        $patient->amount  = $request->amount;
        $patient->discount  = $request->discount;
        $patient->paid  = $request->paid;
        $patient->status  = $request->status;
        $patient->status_change_by  = $request->status_change_by;
        $patient->return_amount  = $request->return_amount;

        $patient->update();
        return redirect()->back()->with('success', 'Transaction Updated Successfully');
    }

    public function delete(Request $request)
    {
        $patient = HospitalPatientTreatment::where('transaction_id', $request->transaction_id)
            ->where('patient_id', $request->patient_id)->delete();
    }

    public  function getTransactionReport(Request $request, $id)
    {
        //        $std= ClgStudent::find($id);
        $patient = HospitalPatientTreatment::where('transaction_id', $id)->first();
        $std = DB::select("select
TRANSACTION_ID,
TRANSACTION_DATE,
TREATMENT_ID,
(select treatment_name from hospital_treatments_list where treatment_id=a.treatment_id) as Treatment,
(select name from hospital_patients where patient_id ='" . $patient->patient_id . "') as Patient_Name,
(select cell_no from hospital_patients where patient_id ='" . $patient->patient_id . "') as Patient_NO,
PATIENT_ID,
PATIENT_VISIT_ID,
NARRATION,
DEPARTMENT_ID,
DOCTOR_ID,
ENTRY_DATE,
ENTRY_USER,
RATE_TYPE,
QTY,
AMOUNT,
DISCOUNT,
nvl((QTY*AMOUNT),0) as Total,
nvl((QTY*AMOUNT),0)-NVL(DISCOUNT,0) AS Net,
PAID,
(nvl((QTY*AMOUNT),0)-NVL(DISCOUNT,0))-nvl(PAID,0) As Balance,
--nvl((QTY*(AMOUNT-NVL(DISCOUNT,0))),0)-nvl(PAID,0) AS Balance,
STATUS,
STATUS_CHANGE_BY
from HOSPITAL_PATIENT_TREATMENTS a
--where patient_visit_id=:p7120_v_patient_visit_id
where transaction_id='" . $patient->transaction_id . "'

order by transaction_Date desc,transaction_id desc");
//dd($std);
        if($std[0]->treatment=='Registration'){
            $doctor = DB::select("select a.emp_name, b.doctor_id
from employees a
inner join HOSPITAL_PATIENTS b on a.emp_id = b.doctor_id
where b.patient_id ='" . $patient->patient_id . "' ");
        }else{
            $doctor = DB::select("select a.emp_name, b.doctor_id
from employees a
inner join HOSPITAL_PATIENT_TREATMENTS b on a.emp_id = b.doctor_id
where b.patient_id ='" . $patient->patient_id . "' and transaction_id='" . $patient->transaction_id . "'");
        }


//dd($doctor);
        //        $doctor2 = '';
        //        if($doctor == null){
        //            $doctor = '--';
        //        }
        //        else {
        //
        //            $doctor[0]->emp_name = $doctor2;
        //        }

        $userprofile = $request->session()->get('userinfo');

        PDF::reset();
        //        PDF::SetCreator(PDF_CREATOR);
        PDF::SetAuthor('HAMDARD UNIVERSITY Dental Hospital');
        PDF::SetTitle(' Payment Slip');
        PDF::SetSubject('HUDH');
        PDF::SetKeywords('TCPDF, PDF, example, test, guide');

        // remove default header/footer
        PDF::setPrintHeader(false);
        PDF::setPrintFooter(false);

        // set margins
        PDF::SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);

        // set auto page breaks
        PDF::SetAutoPageBreak(FALSE, PDF_MARGIN_BOTTOM);

        // set image scale factor
        PDF::setImageScale(PDF_IMAGE_SCALE_RATIO);
        // set font
        PDF::AddPage();
        PDF::SetFont('helvetica', 'B', 10);

        $logo = url("/public/assets/images/logo-icon-----1212.png");
        PDF::Image($logo, -5, 2, 35, 30, 'PNG', '', 'T', false, 0, '', false, false, 0, false, false, false);
        //
        // get the current page break margin
        $bMargin = PDF::getBreakMargin();

        $auto_page_break = PDF::getAutoPageBreak();

        PDF::SetAutoPageBreak(false, 0);
        PDF::SetAutoPageBreak($auto_page_break, $bMargin);
        PDF::setPageMark();

        PDF::SetFont('helvetica', 'B', 10);
        PDF::Text(2, 4, "HAMDARD UNIVERSITY DENTAL HOSPITAL");
        //

        PDF::SetFont('helvetica', '', 10);
        PDF::Text(22, 8, "Plot No ST-2, Block 'L'");
        PDF::Text(23, 12, "Near 2K Bus Stop");
        PDF::Text(23, 16, "North Nazimabad, Karachi.");
        PDF::Text(23, 20, "Phone: 36648111, 36647356.");

        PDF::SetFont('helvetica', 10);
        //        PDF::Text(87, 18, "STUDENT REPORT");

        PDF::SetFont('helvetica', 'B', 10);
        //        PDF::Text(4, 18, "Acc# : ");
        //        PDF::Text(4, 25, "PERSONAL INFORMATON : ");
        $style7 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
        PDF::line(5, 30, 70, 30, $style7);
        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(4, 32, "RECEIPT DATE :    " . date('d-M-Y',strtotime($std[0]->transaction_date)));
        PDF::Text(4, 37, "RECEIPT NO : ");
        PDF::Text(4, 42, "PATIENT ID : ");
        PDF::Text(4, 47, "NAME : ");
        PDF::Text(4, 52, "CELL NO  : ");
        PDF::Text(4, 57, "RATE TYPE  : ");
        PDF::Text(4, 62, "DOCTOR NAME  : ");
        PDF::Text(4, 67, "TREATMENT NAME : ");

        PDF::SetFont('helvetica', 'R', 9);

        PDF::Text(32, 37, '' . $std[0]->transaction_id);
        PDF::Text(32, 42, '' . $std[0]->patient_id);
        PDF::Text(32, 47, '' . $std[0]->patient_name);
        PDF::Text(32, 52, '' . $std[0]->patient_no);
        PDF::Text(32, 57, '' . $std[0]->rate_type);
        if ($doctor == null) {
            PDF::Text(32, 62, '--');
        } else {
            PDF::Text(32, 62, '' . $doctor[0]->emp_name);
        }
        PDF::Text(36, 67, '' . $std[0]->treatment);
        PDF::SetFont('helvetica', 'B', 10);
        PDF::Text(4, 74, "Payment Detail : ");
        //
        $designation = '';
        $designationN = '';

        $designation = '<table border="1" cellpadding="3">

    <tr style="font-size: 10px;">
     <td><strong>Quantity</strong></td>
      <td><strong>Net</strong></td>
        <td><strong>Paid</strong></td>

      </tr>';

        $i = 0;
        $test = 0;
        //        foreach( $clg_std_fees as $od )
        //        {
        //            $test+=$std->amount;
        $designation .= '<tr style="font-size: 10px;">
                        <td>' . $std[0]->qty . '</td>
                        <td>' . $std[0]->net . '</td>
                        <td>' . $std[0]->paid . '</td>

                    </tr>';;
        $i++;

        //        }

        $designation .= '</table>';

        PDF::writeHTMLCell(60, 60, 4, 82, $designation, 0, 0, 0, true, '', true);
        PDF::SetFont('helvetica', 'B', 10);
        PDF::Text(4, 97, "Balance : ");
        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(25, 97, '' . $std[0]->balance);

        PDF::SetFont('helvetica', 'B', 10);
        PDF::Text(4, 104, "By : ");
        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(11, 104, '' . $userprofile->emp_name);

        PDF::Output('Sale Tax Invoice - SL-IN-.pdf', 'I');
    }
}
