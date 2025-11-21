<?php

namespace App\Http\Controllers\Dental;

use App\Http\Controllers\Controller;
use App\Models\Dental\HospitalOtherExpense;
use App\Models\Dental\HospitalClosingRecord;
use App\Models\Dental\HospitalPatientTreatment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use PDF;

class HospitalClosingRecordController extends Controller
{
    public  function  create(Request $request)
    {
        $record = HospitalClosingRecord::all();
        $userprofile = $request->session()->get('userinfo');
        return view("dental.hospital_closing_record.hospital_closing_record", ['userprofile' => $userprofile, 'record' => $record]);
    }

    public  function  store(Request $request)
    {
        $userprofile = $request->session()->get('userinfo');
        $validator = Validator::make($request->all(), []);
        if ($validator->fails()) {
            dd("error");
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        } else {
            $hospital_closing_record = HospitalClosingRecord::create(
                [
                    'c_one' => $request->c_one,
                    'c_two' => $request->c_two,
                    'c_five' => $request->c_five,
                    'n_ten' => $request->n_ten,
                    'n_twenty' => $request->n_twenty,
                    'n_fifty' => $request->n_fifty,
                    'n_seventy_five' => $request->n_seventy_five,
                    'n_hundred' => $request->n_hundred,
                    'n_five_hundred' => $request->n_five_hundred,
                    'n_thousand' => $request->n_thousand,
                    'n_five_thousand' => $request->n_five_thousand,
                    'closing_date' => $request->closing_date,
                    'closing_sum' => $request->closing_sum,
                    'entry_user' => $userprofile->emp_name
                ]
            );
        }
        return redirect()->back()->with('success', 'Closing Record Created Successfully');
    }

    public  function getDentalReport($id)
    {
        //        $std= ClgStudent::find($id);

        //        dd($request);
        //        dd($id);
        $patient = HospitalClosingRecord::where('id', $id)->first();
        //        dd($patient);

        //        dd($std);
        //        dd($doctor);
        //        $doctor2 = '';
        //        if($doctor == null){
        //            $doctor = '--';
        //        }
        //        else {
        //
        //            $doctor[0]->emp_name = $doctor2;
        //        }
        //        dd($doctor[0]);
        //        $userprofile = $request->session()->get('userinfo');
        //        dd($userprofile);
        PDF::reset();
        //        PDF::SetCreator(PDF_CREATOR);
        PDF::SetAuthor('HAMDARD UNIVERSITY Dental Hospital');
        PDF::SetTitle(' Profile');
        PDF::SetSubject('Daily Closing Report');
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
        PDF::Text(4, 33, "Closing Date : ");
        PDF::Text(4, 38, "Closing Amount : ");
        PDF::Text(4, 44, "Entry By : ");
        PDF::Text(4, 50, "One Coin : ");
        PDF::Text(4, 56, "Two Coin : ");
        PDF::Text(4, 61, "Five Coin  : ");
        PDF::Text(4, 65, "Note Ten  : ");
        PDF::Text(4, 69, "Note Twenty : ");
        PDF::Text(4, 73, "Note fifty : ");
        PDF::Text(4, 77, "Note Seventy Five : ");
        PDF::Text(4, 81, "Note Hundred : ");
        PDF::Text(4, 85, "Note Five Hundred : ");
        PDF::Text(4, 89, "Note One Thousand : ");
        PDF::Text(4, 93, "Note Five Thousand : ");

        PDF::SetFont('helvetica', 'R', 9);

        PDF::Text(32, 33, '' . $patient->closing_date);
        PDF::Text(32, 38, '' . $patient->closing_sum);
        PDF::Text(32, 44, '' . $patient->entry_user);
        PDF::Text(32, 50, '' . $patient->c_one);
        PDF::Text(32, 56, '' . $patient->c_two);
        PDF::Text(32, 61, '' . $patient->c_five);
        PDF::Text(32, 65, '' . $patient->n_ten);
        PDF::Text(32, 69, '' . $patient->n_twenty);
        PDF::Text(32, 73, '' . $patient->n_fifty);
        PDF::Text(32, 77, '' . $patient->n_seventy_five);
        PDF::Text(32, 81, '' . $patient->n_hundred);
        PDF::Text(35, 85, '' . $patient->n_five_hundred);
        PDF::Text(35, 89, '' . $patient->n_thousand);
        PDF::Text(35, 93, '' . $patient->n_five_hundred);

        PDF::Output('Dental Daily Closing', 'I');
    }
}
