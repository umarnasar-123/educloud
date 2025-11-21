<?php

namespace App\Http\Controllers\GatePass;

use App\Http\Controllers\Controller;
use App\Models\GatePass;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use PDF;

class GatePassController extends Controller
{
    public function GateEntryList()
    {
        $data = GatePass::all();
        return view("security.entry_list.list", ['data' => $data]);
    }

    public function GatePassInCreate()
    {
        $dept = DB::select("select * from departments order by department_name");
        return view('security.entry_form_in.entry_form_in')->with(['dept' => $dept]);
    }

    public function GatePassInCreatePost(Request $request)
    {
        $timein = Carbon::parse($request->time_in);
        $time12 = $timein->format('g:i:s A');
        $slip_date_time = date("d-M-Y h:i:sa");
        $dd = GatePass::create(
            [
                "NAME" => strtoupper($request->name),
                "MOBILE_NO" => $request->mobile,
                "DEPARTMENT_NAME" => $request->department_name,
                "CNIC" => $request->cnic,
                "TIME_IN" => $time12,
                "PURP_OF_VISIT" => $request->comment,
                "VEHICLE_NO" => strtoupper($request->vehicle_no),
                "ENTRY_DATE" => $slip_date_time,
                "CNIC_IMAGE" => $request->nic_image,
                "VEHICLE_IMAGE" => $request->vehicle_image

            ]
        );
        return redirect('/gate/entry/list')->with('success', 'Entry Create Successfully');
    }

    public function GatePassOut(Request $request)
    {
        return view('security.entry_form_in.entry_form_in');
    }

    public function edit(Request $request)
    {
        $gatepass  = GatePass::where('gatepass_id', $request->gatepass_id)->first();
        $time_out =   $current = date('h:i:s A');
        //        dd($gatepass->time_out);
        $gatepass->time_out = $time_out;
        $gatepass->save();
        return redirect()->back()->with('success', 'Time Out Successfully');
    }

    public function gateEntryPassPrint(Request $request)
    {
        $input = $request->all();
        $id = base64_decode($input['id']);

        $gate_pass_data = GatePass::where('gatepass_id', $id)->first();

        $name = strtoupper($gate_pass_data->name);

        // set document information
        PDF::SetAuthor('HAMDARD UNIVERSITY');
        PDF::SetTitle('Visitor Gate Pass');
        PDF::SetSubject('TCPDF Tutorial');
        PDF::SetKeywords('TCPDF, PDF, example, test, guide');

        // remove default header/footer
        PDF::setPrintHeader(false);
        PDF::setPrintFooter(false);

        // set default monospaced font
        // PDF::SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

        // set margins
        PDF::SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);

        // set auto page breaks
        PDF::SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

        // set image scale factor
        PDF::setImageScale(PDF_IMAGE_SCALE_RATIO);

        // ---------------------------------------------------------

        // set font
        //PDF::SetFont('times', 20);

        // add a page
        PDF::AddPage();

        // set some text to print

        $userutl = public_path("/assets/images/payslip-logo.jpg");

        //$userutl="payslip-logo.jpg";
        PDF::Image($userutl, 0, 0, 15, 15, 'JPG', '', 'T', false, 0, '', false, false, 0, false, false, false);
        PDF::SetXY(0, 0);
        // PDF::writeHTML('<img src="'.$userutl.'"  width="30px" height="30px">', true, false, false, false, '');
        //
        //        $image_file = 'images/Footerimage.jpg';

        PDF::SetFont('times', '', 11);
        PDF::Text(14, 3, "HAMDARD UNIVERSITY");

        // PDF::setCellHeightRatio(0.1);
        PDF::SetFont('times', '', 10);
        PDF::Text(16, 7,  "In Pursuit of Excellence");

        PDF::SetFont('times', '', 12);
        PDF::line(21, 18, 50, 18);
        PDF::Text(19, 13, "Visitor Gate Pass");

        PDF::SetFont('times', '', 10);
        PDF::Text(2, 20, "Gate Pass NO: 101010");

        PDF::SetFont('times', '', 10);
        PDF::Text(2, 25, "Date: " . $gate_pass_data->entry_date . " ");

        PDF::SetFont('times', '', 10);
        PDF::Text(2, 29, "Campus: Main Campus");

        PDF::SetFont('times', '', 12);
        PDF::line(21, 39, 53, 39);
        PDF::Text(19, 34, "Visitor Information");

        PDF::SetFont('times', '', 10);
        PDF::Text(2, 40, "Name: " . $name . " ");

        PDF::SetFont('times', '', 10);
        PDF::Text(2, 45, "CNIC: " . $gate_pass_data->cnic . " ");

        PDF::SetFont('times', '', 10);
        PDF::Text(2, 50, "Mobile NO:" . $gate_pass_data->mobile_no . " ");

        PDF::SetFont('times', '', 10);
        PDF::Text(2, 55, "Visiting Area: " . $gate_pass_data->department_name . " ");

        PDF::SetFont('times', '', 10);
        PDF::Text(2, 60, "Time IN:  " . $gate_pass_data->time_in . " ");

        PDF::SetFont('times', '', 10);
        PDF::Text(2, 65, "Vehicle NO: " . $gate_pass_data->vehicle_no . " ");

        PDF::line(0, 70, 62, 70);

        $style = array(
            'position' => '',
            'align' => 'C',
            'stretch' => false,
            'fitwidth' => true,
            'cellfitalign' => '',
            'border' => false,
            'hpadding' => 'auto',
            'vpadding' => 'auto',
            'fgcolor' => array(0, 0, 0),
            'bgcolor' => false, //array(255,255,255),
            'text' => false,
            'font' => 'helvetica',
            'fontsize' => 8,
            'stretchtext' => 4
        );

        PDF::write1DBarcode($gate_pass_data->cnic, 'C39', 0, 70, 62, 12, 0.4, $style, 'N');

        PDF::SetFont('times', '', 9);
        PDF::Text(3, 81, "Designed By: AI Lab Hamdard University");

        PDF::line(0, 86, 62, 86);

        PDF::Output('HU-' . $gate_pass_data->vehicle_no . '.pdf', 'I');
    }
}
