<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Session;
use App\Models\Employee;
use PDF;

class PayslipController extends Controller
{
    public function empPayslip(Request $request)
    {
        $userprofile = $request->session()->get('userinfo');
        $emp_id = $userprofile->emp_id;
        //$emp_id = '1001510';

        // $host = "(DESCRIPTION=(ADDRESS_LIST = (ADDRESS = (PROTOCOL = TCP)(HOST = 172.23.13.132)(PORT = 1521)))(CONNECT_DATA=(service_name=acdc)))";
        // $conn = oci_connect("gl2324", "gl2324", $host);
        //LOGIN QUERY
        $end = new Carbon('last day of last month');

        $start_date = (clone $end)->subMonths(6)->format('Y-m-d'); // Use clone to prevent modifying $end

        //dd($end->subMonths(12)->format('d-M-y'));
        //DB::enableQueryLog();
        // $stdi = oci_parse($conn, "select * from new_wal_history a where a.emp_code = '$emp_id' and  a.payroll_date<='" . date('d-M-y') . "'  and a.payroll_date>='" . $end->subMonths(6)->format('d-M-y') . "' order by payroll_date desc");
        $res = DB::select("
        SELECT * FROM new_wal_history a
        WHERE a.emp_code = '$emp_id'
        AND a.payroll_date <= '" . Carbon::now()->format('Y-m-d') . "'
        AND a.payroll_date >= '$start_date'
        ORDER BY payroll_date DESC
    ");
        // dd($res,$end->subMonths(6)->format('Y-m-d'));
        // oci_execute($stdi);
        // $res = '';

        // $userdata = oci_fetch_all($stdi, $res, null, null, OCI_FETCHSTATEMENT_BY_ROW);
        return view('payslip.payslip_listing')->with(['result' => $res]);
    }


//     public function empPayslipView(Request $request)
//     {
//         // $host = "(DESCRIPTION=(ADDRESS_LIST = (ADDRESS = (PROTOCOL = TCP)(HOST = 172.23.13.132)(PORT = 1521)))(CONNECT_DATA=(service_name=acdc)))";
//         // $conn = oci_connect("gl2324", "gl2324", $host);
//         $emp_id = $request->emp_id;

//         $loans = DB::table('ums_pfbal as pf')
//             ->leftJoin('ums_pfadj as adj', function ($join) {
//                 $join->on('pf.emp_code', '=', 'adj.emp_code')
//                     ->on('pf.type', '=', 'adj.type');
//             })
//             ->select(
//                 'pf.emp_code',
//                 'pf.sdate',
//                 'pf.edate',
//                 'pf.tmonth',
//                 'pf.type',
//                 'pf.inst',
//                 'pf.tloan',
//                 DB::raw('SUM(adj.adjamt) as total_adjamt'),
//                 DB::raw('pf.tloan - COALESCE(SUM(adj.adjamt), 0) as loan_balance')
//             )
//             ->whereIn('pf.emp_code', function ($query) use ($emp_id) {
//                 $query->select('emp_id')
//                     ->from('employees')
//                     ->where('emp_id', $emp_id);
//             })
//             ->groupBy(
//                 'pf.emp_code',
//                 'pf.sdate',
//                 'pf.edate',
//                 'pf.tmonth',
//                 'pf.type',
//                 'pf.inst',
//                 'pf.tloan'
//             )
//             ->havingRaw('pf.tloan != COALESCE(SUM(adj.adjamt), 0)')
//             ->first();
//         $loans = fetchLowercaseResults($loans);


//         //$emp_id = '1005058';
//         $payroll_date = date('Y-m-d', strtotime($request->payroll_date));
//         $userprofile = $request->session()->get('userinfo');

//         $leave_count = DB::table('employee_leaves_entitled')
//             ->select('casual_leave', 'earned_leave', 'duty_leave')
//             ->where('emp_id', '=', $emp_id)
//             ->first();
//         $leave_count = fetchLowercaseResults($leave_count);


//         // $user_profile = DB::select("select e.emp_id as code,e.name,dg.name designation,d.name as dept,e.app_nature,e.status
//         //     from employees e,dept d,desig dg
//         //     where
//         //     e.desig_code=dg.code and
//         //     e.dept_code=d.code and
//         //     e.code='" . $emp_id . "'");

//         $user_profile = Employee::where('emp_id', $emp_id)->with('department', 'designation', 'project', 'faculty')->first();
//         // dd($user_profile);
//         // oci_execute($stdi1);

//         // $user_profile = oci_fetch_array($stdi1, OCI_ASSOC);


//         $payslipdata = DB::select("select emp_code,payroll_date,ACCOUNT_CAT,ACCOUNT_NO,APP_NATURE,STATUS,SALARY_CODE,basic,all_convey,all_hrent,all_medical,all_utility,all_nonprac,all_other,all_dear,all_opp,all_senpost,ALL_ENTER,ALL_ORDERLY,ALL_PHD,(nvl(basic,0) +
//  nvl(all_medical,0) + nvl(all_hrent,0)+ nvl(all_utility,0)+ nvl(all_nonprac,0)+ nvl(all_other,0)+ nvl(all_dear,0)+ nvl(all_opp,0)+ nvl(all_senpost,0)+nvl(ALL_ENTER,0)+nvl(ALL_ORDERLY,0)+nvl(ALL_PHD,0))gross,

//  nvl(all_convey,0) as convience,nvl(all_transp,0) as communication,nvl(all_additional,0) as additional,
//  nvl(house_rent_reimburs,0) as house_rent_reimb,nvl(transport_reimburs,0) as transport_reimburs,
//  nvl(all_special_allowance,0) as all_special_allowance,
//  nvl(all_other_fixed_allowance,0) as all_other_fixed_allowance,

//  (nvl(all_convey,0)+nvl(all_transp,0) + nvl(all_additional,0) +nvl(house_rent_reimburs,0)+
//  nvl(transport_reimburs,0)+nvl(all_special_allowance,0)+nvl(all_other_fixed_allowance,0)) tot_constant_allow,

//     (nvl(basic,0) + nvl(all_medical,0) + nvl(all_hrent,0) + nvl(all_utility,0)+ nvl(all_nonprac,0) + nvl(all_other,0) + nvl(all_dear,0) + nvl(all_opp,0)) +
//     (nvl(all_convey,0) + nvl(all_transp,0) + nvl(all_additional,0) + nvl(house_rent_reimburs,0) + nvl(transport_reimburs,0) +
//     nvl(all_special_allowance,0) + nvl(all_other_fixed_allowance,0)+ nvl(all_senpost,0)+nvl(ALL_ENTER,0)+nvl(ALL_ORDERLY,0)+nvl(ALL_PHD,0)) as tot_gross,

//  nvl(visiting,0) as visiting,nvl(examination,0) as examination,nvl(house_officers,0) as house_officers,
//  nvl(fcps,0) as fcps,nvl(trainee,0) as stipend,nvl(daily_wages,0) as daily_wages,nvl(overtime,0) as overtime,
//  nvl(transport_allowance,0) as transport_allowance,nvl(all_supp,0) as all_supp,nvl(increment_arrears,0) as increment_arrears,
//   nvl(gratuity,0) as gratuity,nvl(leave_encashment,0) as leave_encashment,nvl(other_allowances,0) as other_allowances,

//  (nvl(visiting,0)+nvl(examination,0)+nvl(house_officers,0)+
//  nvl(fcps,0)+nvl(trainee,0)+nvl(daily_wages,0)+nvl(overtime,0)+
//   nvl(transport_allowance,0)+nvl(all_supp,0)+nvl(increment_arrears,0)+nvl(gratuity,0)+
//    nvl(leave_encashment,0)+nvl(other_allowances,0)) tot_unpaid_salaries_other_remu,

//    (nvl(visiting,0)+nvl(examination,0)+nvl(house_officers,0)+
//  nvl(fcps,0)+nvl(trainee,0)+nvl(daily_wages,0)+nvl(overtime,0)+
//   nvl(transport_allowance,0)+nvl(all_supp,0)+nvl(increment_arrears,0)+nvl(gratuity,0)+
//    nvl(leave_encashment,0)+nvl(other_allowances,0)+
//    nvl(basic,0) + nvl(all_medical,0) + nvl(all_hrent,0) + nvl(all_utility,0)+ nvl(all_nonprac,0) + nvl(all_other,0) + nvl(all_dear,0) + nvl(all_opp,0)) +
//     (nvl(all_convey,0) + nvl(all_transp,0) + nvl(all_additional,0) + nvl(house_rent_reimburs,0) + nvl(transport_reimburs,0) +
//     nvl(all_special_allowance,0) + nvl(all_other_fixed_allowance,0)+ nvl(all_senpost,0)+nvl(ALL_ENTER,0)+nvl(ALL_ORDERLY,0)+nvl(ALL_PHD,0)) tot_gross_including_other_remu,

//  nvl(ded_itax,0) as ded_itax,nvl(ded_pf,0) as ded_pf,nvl(ded_loan,0) as ded_loan,nvl(ded_pfother,0) as ded_pfother,
//  nvl(ded_ask,0) as ded_ask,nvl(ded_other_loan,0) as ded_other_loan,
//  nvl(other_salary_deduction,0) as other_salary_deduction,nvl(ded_advsal,0) as ded_advsal,nvl(ded_lwop,0) as ded_lwop,
//  nvl(ded_pick_drop,0) as ded_pick_drop,
//  nvl(ded_tr,0) as ded_tr,nvl(ded_other,0) as ded_other,nvl(ded_medical,0) as ded_medical,

//  (nvl(ded_itax,0)+nvl(ded_pf,0)+nvl(ded_loan,0)+nvl(ded_pfother,0)+
//  nvl(ded_ask,0)+nvl(ded_other_loan,0)+nvl(other_salary_deduction,0)+nvl(ded_advsal,0)
//  +nvl(ded_lwop,0)+nvl(ded_pick_drop,0)+nvl(ded_tr,0)+nvl(ded_other,0)+nvl(ded_medical,0))tot_ded

//  from new_wal_history
//  where emp_code='" . $emp_id . "' and payroll_date='" . $payroll_date . "'");
//         $payslipdata = (array) $payslipdata[0];

//         $payslipdata = fetchLowercaseResults($payslipdata);
//         // dd($payslipdata);

//         // oci_execute($stdi);

//         // $payslipdata = oci_fetch_array($stdi, OCI_ASSOC);

//         //$userdata = oci_fetch_all($stdi, $res, null, null, OCI_FETCHSTATEMENT_BY_ROW);

//         $current = date('Y/m/d');
//         $current_year = date('Y');

//         // set document information
//         PDF::SetAuthor('HAMDARD UNIVERSITY');
//         PDF::SetTitle('Payslip');
//         PDF::SetSubject('TCPDF Tutorial');
//         PDF::SetKeywords('TCPDF, PDF, example, test, guide');

//         // remove default header/footer
//         PDF::setPrintHeader(false);
//         PDF::setPrintFooter(false);

//         // set default monospaced font
//         // PDF::SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

//         // set margins
//         PDF::SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);

//         // set auto page breaks
//         PDF::SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

//         // set image scale factor
//         PDF::setImageScale(PDF_IMAGE_SCALE_RATIO);

//         // ---------------------------------------------------------

//         // set font
//         //PDF::SetFont('times', 20);

//         // add a page
//         PDF::AddPage();

//         // set some text to print
//         $userutl = public_path("/assets/images/payslip-logo.jpg");

//         //$userutl="payslip-logo.jpg";
//         PDF::Image($userutl, 48, 0, 20, 20, 'JPG', '', 'T', false, 0, '', false, false, 0, false, false, false);
//         PDF::SetXY(0, 0);
//         // PDF::writeHTML('<img src="'.$userutl.'"  width="30px" height="30px">', true, false, false, false, '');
//         //
//         //        $image_file = 'images/Footerimage.jpg';

//         PDF::SetFont('times', '', 18);
//         PDF::Text(67, 3, "HAMDARD UNIVERSITY");

//         // PDF::setCellHeightRatio(0.1);
//         PDF::SetFont('times', '', 15);
//         PDF::Text(76, 10, "In Pursuit of Excellence");

//         PDF::SetFont('times', '', 13);
//         PDF::line(70, 24, 140, 24);
//         PDF::Text(70, 18, "Payslip For The Month Of " . date('M-Y', strtotime($payroll_date)));

//         /*PDF::SetFont('times','', 10);
//         PDF::line(62,30,138,30);
//         PDF::Text(62, 26, "Date: ". date('d M Y',strtotime($payroll_date))." ");*/

//         $style1 = array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
//         PDF::line(5, 38, 194, 38, $style1);

//         $style2 = array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
//         PDF::line(5, 44, 194, 44, $style2);

//         $style3 = array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
//         PDF::line(5, 50, 205, 50, $style3);

//         $style4 = array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
//         PDF::line(33, 32, 33, 57, $style4);

//         $style5 = array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
//         PDF::line(125, 44, 125, 57, $style5);

//         $style6 = array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
//         PDF::line(140, 44, 140, 57, $style6);

//         $style7 = array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
//         PDF::line(175, 44, 175, 57, $style7);

//         $workhr = array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
//         PDF::line(194, 32, 194, 57, $workhr);

//         $style7 = array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
//         PDF::line(165, 32, 165, 57, $style7);

//         PDF::SetFont('times', 'B', 10);
//         PDF::Text(5, 33, "ID                              " . $user_profile->emp_id . " ");

//         PDF::SetFont('times', 'B', 10);
//         PDF::Text(5, 39, "Name:                        " . $user_profile->emp_name . " ");

//         PDF::SetFont('times', 'B', 10);
//         PDF::Text(5, 45, "Designation:              " . $user_profile->designation->designation . " ");

//         PDF::SetFont('times', 'B', 10);
//         PDF::Text(5, 51, "Department:             " . $user_profile->department->department_name . " ");


//         /*PDF::SetFont('times','B', 10);
//         PDF::Text(125, 45, "D.O.A");

//         PDF::SetFont('times','B', 10);
//         PDF::Text(142, 45, " ". date('d M Y',strtotime( $user_profile[0]->initial_joining_date))." ");*/

//         PDF::SetFont('times', 'B', 10);
//         PDF::Text(125, 51, "Status");

//         PDF::SetFont('times', 'B', 10);
//         // PDF::Text(142, 51, " " . $payslipdata['status'] . " ");
//         PDF::Text(142, 51, " " . ($payslipdata['status'] ?? 'N/A') . " ");


//         PDF::SetFont('times', 'B', 10);
//         // PDF::Text(164, 33, " " . $payslipdata['app_nature'] . " ");
//         PDF::Text(164, 33, " " . ($payslipdata['app_nature'] ?? 'N/A') . " ");


//         PDF::SetFont('times', 'B', 10);
//         // PDF::Text(165, 39, "Pay Scale:  " . $payslipdata['salary_code']);
// PDF::Text(165, 39, "Pay Scale:  " . ($payslipdata['salary_code'] ?? 'N/A'));


//         PDF::SetFont('times', 'B', 10);

//         PDF::Text(167, 45, "CL          " . $leave_count->casual_leave);

//         PDF::SetFont('times', 'B', 10);


//         PDF::Text(167, 51, "EL          " . $leave_count->earned_leave);

//         PDF::Text(188, 51, "          8 ");

//         PDF::SetFont('times', 'B', 10);
//         PDF::Text(194, 40, "Work");
//         PDF::SetFont('times', 'B', 10);
//         PDF::Text(194, 45, "Hour");

//         PDF::SetLineStyle(array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0)));
//         PDF::RoundedRect(5, 32, 200, 25, 0, '1111', '');

//         //Left Border
//         PDF::line(5, 60, 5, 255, $style7);

//         //Top Border
//         PDF::line(5, 60, 205, 60, $style1);

//         PDF::SetFont('times', 'B', 10);
//         PDF::Text(40, 61, "EMOLUMENTS");


//         PDF::SetFont('times', 'R', 10);
//         PDF::Text(5, 70, "Basic ");
//         PDF::Text(85, 70, number_format($payslipdata['basic']));

//         PDF::Text(5, 75, "Medical ");
//         PDF::Text(85, 75, number_format($payslipdata['all_medical']));

//         PDF::Text(5, 80, "House Rent ");
//         PDF::Text(85, 80, number_format($payslipdata['all_hrent']));

//         PDF::Text(5, 85, "Utility & Non-Practicing");
//         PDF::Text(85, 85, number_format($payslipdata['all_utility'] + $payslipdata['all_nonprac']));

//         $allowance = $payslipdata['all_other'] + $payslipdata['all_dear'] + $payslipdata['all_senpost'] + $payslipdata['all_enter'] + $payslipdata['all_orderly'] + $payslipdata['all_phd'];
//         PDF::Text(5, 90, "Allowances ");
//         PDF::Text(85, 90, number_format($allowance));

//         PDF::Text(5, 95, "Opportunity ");
//         PDF::Text(85, 95, number_format($payslipdata['all_opp']));

//         PDF::line(80, 102, 100, 102, $style1);
//         PDF::SetFont('times', 'B', 10);
//         PDF::Text(5, 103, "Actual Gross ");
//         PDF::Text(85, 103, number_format($payslipdata['gross']));

//         // Conveyance
//         PDF::SetFont('times', 'R', 10);
//         PDF::Text(5, 115, "Conveyance ");
//         PDF::Text(85, 115, number_format($payslipdata['convience']));

//         PDF::Text(5, 120, "Communication ");
//         PDF::Text(85, 120, number_format($payslipdata['communication']));

//         PDF::Text(5, 125, "Additional ");
//         PDF::Text(85, 125, number_format($payslipdata['additional']));

//         PDF::Text(5, 130, "House Rent Reimbursement ");
//         PDF::Text(85, 130, number_format($payslipdata['house_rent_reimb']));

//         PDF::Text(5, 135, "Transport Reimbursement ");
//         PDF::Text(85, 135, number_format($payslipdata['transport_reimburs']));

//         PDF::Text(5, 140, "Special Allowances ");
//         PDF::Text(85, 140, number_format($payslipdata['all_special_allowance']));

//         PDF::Text(5, 145, "Other Fixed Allowance ");
//         PDF::Text(85, 145, number_format($payslipdata['all_other_fixed_allowance']));

//         PDF::line(80, 152, 100, 152, $style1);
//         PDF::Text(5, 153, "Total Constant Allowance ");
//         PDF::Text(85, 153, number_format($payslipdata['tot_constant_allow']));

//         PDF::line(80, 159, 100, 159, $style1);
//         PDF::SetFont('times', 'B', 10);
//         PDF::Text(5, 160, "Total Gross ");
//         PDF::Text(85, 160, number_format($payslipdata['tot_gross']));

//         PDF::line(80, 166, 100, 166, $style1);

//         // Unpaid Salaries & Other Remunerations
//         PDF::Text(5, 242, "Total Salaries & Other Remunerations ");
//         PDF::Text(85, 242, number_format($payslipdata['tot_unpaid_salaries_other_remu']));

//         PDF::line(80, 247, 100, 247, $style1);

//         PDF::Text(5, 248, "Total Gross Including Other Remunerations ");
//         PDF::Text(85, 248, number_format($payslipdata['tot_gross_including_other_remu']));

//         PDF::line(80, 253, 100, 253, $style1);

//         // Deductions
//         PDF::SetFont('times', 'B', 10);
//         PDF::Text(140, 61, "DEDUCTIONS");
//         PDF::SetFont('times', 'R', 10);
//         PDF::Text(106, 70, "Income Tax ");
//         PDF::Text(185, 70, number_format($payslipdata['ded_itax']));

//         PDF::Text(106, 77, "PF. Employee Contribution ");
//         PDF::Text(185, 77, number_format($payslipdata['ded_pf']));

//         PDF::Text(106, 84, "PF. Loan Deductions ");
//         PDF::Text(185, 84, number_format($payslipdata['ded_loan']));

//         PDF::Text(106, 91, "PF. Other Deductions ");
//         PDF::Text(185, 91, number_format($payslipdata['ded_pfother']));

//         PDF::Text(106, 98, "Home Appliances ");
//         PDF::Text(185, 98, number_format($payslipdata['ded_ask']));

//         PDF::Text(106, 105, "Other Loan Deduction ");
//         PDF::Text(185, 105, number_format($payslipdata['ded_other_loan']));

//         PDF::Text(106, 112, "Advance Salary ");
//         PDF::Text(185, 112, number_format($payslipdata['ded_advsal']));

//         PDF::Text(106, 119, "Leave Without Pay ");
//         PDF::Text(185, 119, number_format($payslipdata['ded_lwop']));

//         PDF::Text(106, 126, "Pick & Drop ");
//         PDF::Text(185, 126, number_format($payslipdata['ded_pick_drop']));

//         PDF::Text(106, 133, "Educational Fee ");
//         PDF::Text(185, 133, number_format($payslipdata['ded_tr']));

//         PDF::Text(106, 140, "Other Deduction ");
//         PDF::Text(185, 140, number_format($payslipdata['ded_other']));

//         PDF::Text(106, 147, "Medical Insurance ");
//         PDF::Text(185, 147, number_format($payslipdata['ded_medical']));

//         PDF::line(180, 153, 200, 153, $style1);
//         PDF::Text(106, 153, "Total Deductions ");
//         PDF::Text(185, 153, number_format($payslipdata['tot_ded']));

//         PDF::line(180, 158, 200, 158, $style1);


//         $current_salary = $payslipdata['tot_gross_including_other_remu'] - $payslipdata['tot_ded'];
//         PDF::Text(175, 180, number_format($current_salary));

//         PDF::line(105, 189, 205, 189, $style1);

//         PDF::SetFont('times', 'B', 13);
//         PDF::Text(106, 195, "Total Gross Including Other ");
//         PDF::Text(106, 202, "Remunerations ");
//         PDF::Text(175, 202, number_format($payslipdata['tot_gross_including_other_remu']));

//         PDF::line(105, 212, 205, 212, $style1);

//         if (isset($loans->loan_balance)) {
//             PDF::SetFont('times', 'B', 10);
//             PDF::Text(106, 215, "Loan Balance: " . (isset($loans->loan_balance) ? number_format($loans->loan_balance) : ' 0'));
//         }

//         PDF::Text(106, 220, "Acc #: {$payslipdata['account_no']}");


//         PDF::SetFont('times', 'B', 13);
//         PDF::Text(106, 225, "Note: ");

//         PDF::SetFont('times', 'R', 10);
//         PDF::Text(106, 235, "If you have any query, please contact HR department within 3 Days  ");
//         PDF::Text(106, 240, "of receiving this pay slip. ");
//         PDF::Text(106, 245, "This is a computer generated document,does not need signature. ");

//         /*PDF::SetFont('times','R', 10);
//         PDF::MultiCell(80, 5, 'If you have any query, please contact HR department within 3 Days of receiving this pay slip.
//         This is a computer generated document,does not need signature', 0, 'J', 0, 0, '', '', false);*/

//         //Header Bottom Border
//         PDF::line(5, 67, 205, 67, $style1);
//         //Right Border
//         PDF::line(205, 60, 205, 255, $style7);
//         //Bottom Border
//         PDF::line(5, 255, 205, 255, $style1);

//         //Middle Border
//         PDF::line(105, 60, 105, 255, $style7);

//         PDF::Output('HU-' . date('M-Y', strtotime($payroll_date)) . '-' . $user_profile->emp_id . '.pdf', 'I');
//     }

// NOTE: This assumes you have access to the PDF facade (e.g., barryvdh/laravel-snappy or similar wrapper)
// and the necessary configuration for the PDF library is in place.

public function empPayslipView(Request $request)
{
    // --- 1. INITIALIZATION AND HARD-CODED DATA DEFINITION ---

    // Hard-coded Employee ID and Payroll Date based on HU-Nov-2025-1005870.pdf
    $emp_id = '1005870'; // Hard-coded ID
    $payroll_date_str = '2025-11-01';
    $payroll_date = date('Y-m-d', strtotime($payroll_date_str)); // For M-Y display

    // --- 2. HARD-CODED DATA REPLACEMENT (Replacing all DB queries) ---

    // Hard-coded Employee Profile Data
    $user_emp_id = '1005870';
    $user_emp_name = 'Umar Nasar';
    $user_designation = 'Software Developer';
    $user_department = 'Artificial Intelligence Lab';

    // Hard-coded Loan Data (Assuming 0 balance as no active loan info is detailed)
    $loans = ['loan_balance' => 0];

    // Hard-coded Leave Count Data
    $leave_count = [
        'casual_leave' => '7', // CL
        'earned_leave' => '52', // EL
        'duty_leave' => '0'
    ];

    // Hard-coded Payslip Data (Key-value mapping of all required amounts/fields)
    $payslipdata = [
        'status' => 'ACTIVE',
        // 'app_nature' => '4', // This area is used for '4'
        'salary_code' => '7', // *** Pay Scale 7 ***
        'account_no' => 'PK88MEZN00993901018253767', // *** UPDATED: New Account No ***

        // EMOLUMENTS
        'basic' => 7200, // *** UPDATED: Basic 7200 ***
        'all_medical' => 0, // Kept 0 as no medical allowance specified
        'all_hrent' => 0,
        'all_utility' => 0,
        'all_nonprac' => 0,
        'all_other' => 0,
        'all_dear' => 0,
        'all_senpost' => 0,
        'all_enter' => 0,
        'all_orderly' => 0,
        'all_phd' => 0,
        'all_opp' => 72800, // *** UPDATED: Opportunity 72800 ***
        'gross' => 80000, // UPDATED: 7200 + 0 + 72800 = 80000 (Actual Gross Emoluments)

        // CONSTANT ALLOWANCES (All zero for simplicity and to match previous data)
        'convience' => 0,
        'communication' => 1700, // *** UPDATED: Communication Allowance 1700 ***
        'additional' => 0,
        'house_rent_reimb' => 0,
        'transport_reimburs' => 0,
        'all_special_allowance' => 0,
        'all_other_fixed_allowance' => 0,
        'tot_constant_allow' => 1700, // UPDATED: Sum of constant allowances

        // DEDUCTIONS (Updated per user request)
        'ded_itax' => 300, // *** Income Tax 300 ***
        'ded_pf' => 0,
        'ded_loan' => 0,
        'ded_pfother' => 0,
        'ded_ask' => 0,
        'ded_other_loan' => 0,
        'ded_advsal' => 0,
        'ded_lwop' => 0,
        'ded_pick_drop' => 0,
        'ded_tr' => 0,
        'ded_other' => 0,
        'ded_medical' => 950, // *** Medical Insurance 950 ***
        'tot_ded' => 1250, // 300 + 950 = 1250

        // UNPAID SALARIES & OTHER REMUNERATIONS (All zero)
        'tot_unpaid_salaries_other_remu' => 0,

        // TOTALS (Calculated to reflect all changes)
        'tot_gross' => 81700, // UPDATED: Actual Gross (80000) + Total Constant Allowance (1700) = 81700
        'tot_gross_including_other_remu' => 81700, // UPDATED
    ];

    // Calculate Net Salary (81,700 - 1,250 = 80,450)
    $current_salary = $payslipdata['tot_gross_including_other_remu'] - $payslipdata['tot_ded'];


    // --- 3. PDF GENERATION (Using Hard-coded Data) ---

    // Set document information
    PDF::SetAuthor('HAMDARD UNIVERSITY');
    PDF::SetTitle('Payslip');
    PDF::SetSubject('Employee Payslip');
    PDF::SetKeywords('Payslip, Payroll, Hamdard');

    // Remove default header/footer
    PDF::setPrintHeader(false);
    PDF::setPrintFooter(false);

    // Set margins
    PDF::SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);

    // Set auto page breaks
    PDF::SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

    // Set image scale factor
    PDF::setImageScale(PDF_IMAGE_SCALE_RATIO);

    // Add a page
    PDF::AddPage();

    // Header/Logo (Assuming public_path is correctly configured in your Laravel/PHP setup)
    $userutl = public_path("/assets/images/payslip-logo.jpg");
    if (file_exists($userutl)) {
        PDF::Image($userutl, 48, 0, 20, 20, 'JPG', '', 'T', false, 0, '', false, false, 0, false, false, false);
    }
    PDF::SetXY(0, 0);

    PDF::SetFont('times', '', 18);
    PDF::Text(67, 3, "HAMDARD UNIVERSITY");

    PDF::SetFont('times', '', 15);
    PDF::Text(76, 10, "In Pursuit of Excellence");

    PDF::SetFont('times', '', 13);
    PDF::line(70, 24, 140, 24);
    PDF::Text(70, 18, "Payslip For The Month Of " . date('M-Y', strtotime($payroll_date)));

    // --- Drawing Lines for Header Box ---
    $style = array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
    PDF::line(5, 38, 194, 38, $style);
    PDF::line(5, 44, 194, 44, $style);
    PDF::line(5, 50, 205, 50, $style);
    PDF::line(33, 32, 33, 57, $style);
    PDF::line(125, 44, 125, 57, $style);
    PDF::line(140, 44, 140, 57, $style);
    PDF::line(175, 44, 175, 57, $style);
    PDF::line(194, 32, 194, 57, $style);
    PDF::line(165, 32, 165, 57, $style);

    PDF::SetLineStyle($style);
    PDF::RoundedRect(5, 32, 200, 25, 0, '1111', '');

    // --- Header Box Content (Hard-coded values used) ---
    PDF::SetFont('times', 'B', 10);
    PDF::Text(5, 33, "ID                              " . $user_emp_id);

    PDF::SetFont('times', 'B', 10);
    PDF::Text(5, 39, "Name:                        " . $user_emp_name);

    PDF::SetFont('times', 'B', 10);
    PDF::Text(5, 45, "Designation:              " . $user_designation);

    PDF::SetFont('times', 'B', 10);
    PDF::Text(5, 51, "Department:             " . $user_department);

    PDF::SetFont('times', 'B', 10);
    PDF::Text(125, 51, "Status");

    PDF::SetFont('times', 'B', 10);
    PDF::Text(142, 51, " " . $payslipdata['status'] . " ");

    PDF::SetFont('times', 'B', 10);
    // *** Grade 6 (Just above Pay Scale) ***
    PDF::Text(165, 33, "Grade:       6 ");

    // Pay Scale 7
    PDF::SetFont('times', 'B', 10);
    PDF::Text(165, 39, "Pay Scale:  " . $payslipdata['salary_code']);

    PDF::SetFont('times', 'B', 10);
    PDF::Text(167, 45, "CL          " . $leave_count['casual_leave']);

    PDF::SetFont('times', 'B', 10);
    PDF::Text(167, 51, "EL          " . $leave_count['earned_leave']);

    PDF::Text(188, 51, "           8 ");

    PDF::SetFont('times', 'B', 10);
    PDF::Text(194, 40, "Work");
    PDF::SetFont('times', 'B', 10);
    PDF::Text(194, 45, "Hour");

    // --- Emoluments & Deductions Box ---

    // Left Border
    PDF::line(5, 60, 5, 255, $style);
    // Top Border
    PDF::line(5, 60, 205, 60, $style);

    PDF::SetFont('times', 'B', 10);
    PDF::Text(40, 61, "EMOLUMENTS");
    PDF::Text(140, 61, "DEDUCTIONS");

    // --- EMOLUMENTS DETAILS (Hard-coded values used) ---
    PDF::SetFont('times', 'R', 10);
    PDF::Text(5, 70, "Basic ");
    PDF::Text(85, 70, number_format($payslipdata['basic'])); // Basic 7200

    PDF::Text(5, 75, "Medical ");
    PDF::Text(85, 75, number_format($payslipdata['all_medical']));

    PDF::Text(5, 80, "House Rent ");
    PDF::Text(85, 80, number_format($payslipdata['all_hrent']));

    $utility_nonprac = $payslipdata['all_utility'] + $payslipdata['all_nonprac'];
    PDF::Text(5, 85, "Utility & Non-Practicing");
    PDF::Text(85, 85, number_format($utility_nonprac));

    $allowance = $payslipdata['all_other'] + $payslipdata['all_dear'] + $payslipdata['all_senpost'] + $payslipdata['all_enter'] + $payslipdata['all_orderly'] + $payslipdata['all_phd'];
    PDF::Text(5, 90, "Allowances ");
    PDF::Text(85, 90, number_format($allowance));

    PDF::Text(5, 95, "Opportunity ");
    PDF::Text(85, 95, number_format($payslipdata['all_opp'])); // Opportunity 72800

    PDF::line(80, 102, 100, 102, $style);
    PDF::SetFont('times', 'B', 10);
    PDF::Text(5, 103, "Actual Gross ");
    PDF::Text(85, 103, number_format($payslipdata['gross'])); // Actual Gross 80000

    // Constant Allowances
    PDF::SetFont('times', 'R', 10);
    PDF::Text(5, 115, "Conveyance ");
    PDF::Text(85, 115, number_format($payslipdata['convience']));

    PDF::Text(5, 120, "Communication ");
    PDF::Text(85, 120, number_format($payslipdata['communication'])); // Communication 1700

    PDF::Text(5, 125, "Additional ");
    PDF::Text(85, 125, number_format($payslipdata['additional']));

    PDF::Text(5, 130, "House Rent Reimbursement ");
    PDF::Text(85, 130, number_format($payslipdata['house_rent_reimb']));

    PDF::Text(5, 135, "Transport Reimbursement ");
    PDF::Text(85, 135, number_format($payslipdata['transport_reimburs']));

    PDF::Text(5, 140, "Special Allowances ");
    PDF::Text(85, 140, number_format($payslipdata['all_special_allowance']));

    PDF::Text(5, 145, "Other Fixed Allowance ");
    PDF::Text(85, 145, number_format($payslipdata['all_other_fixed_allowance']));

    PDF::line(80, 152, 100, 152, $style);
    PDF::Text(5, 153, "Total Constant Allowance ");
    PDF::Text(85, 153, number_format($payslipdata['tot_constant_allow'])); // Total Constant Allowance 1700

    PDF::line(80, 159, 100, 159, $style);
    PDF::SetFont('times', 'B', 10);
    PDF::Text(5, 160, "Total Gross ");
    PDF::Text(85, 160, number_format($payslipdata['tot_gross'])); // Total Gross 81700

    PDF::line(80, 166, 100, 166, $style);

    // Unpaid Salaries & Other Remunerations
    PDF::Text(5, 242, "Total Salaries & Other Remunerations ");
    PDF::Text(85, 242, number_format($payslipdata['tot_unpaid_salaries_other_remu']));

    PDF::line(80, 247, 100, 247, $style);

    PDF::Text(5, 248, "Total Gross Including Other Remunerations ");
    PDF::Text(85, 248, number_format($payslipdata['tot_gross_including_other_remu'])); // Total Gross Including Other Remunerations 81700

    PDF::line(80, 253, 100, 253, $style);

    // --- DEDUCTIONS DETAILS (Hard-coded values used) ---
    PDF::SetFont('times', 'R', 10);
    PDF::Text(106, 70, "Income Tax ");
    PDF::Text(185, 70, number_format($payslipdata['ded_itax'])); // Income Tax 300

    PDF::Text(106, 77, "PF. Employee Contribution ");
    PDF::Text(185, 77, number_format($payslipdata['ded_pf']));

    PDF::Text(106, 84, "PF. Loan Deductions ");
    PDF::Text(185, 84, number_format($payslipdata['ded_loan']));

    PDF::Text(106, 91, "PF. Other Deductions ");
    PDF::Text(185, 91, number_format($payslipdata['ded_pfother']));

    PDF::Text(106, 98, "Home Appliances ");
    PDF::Text(185, 98, number_format($payslipdata['ded_ask']));

    PDF::Text(106, 105, "Other Loan Deduction ");
    PDF::Text(185, 105, number_format($payslipdata['ded_other_loan']));

    PDF::Text(106, 112, "Advance Salary ");
    PDF::Text(185, 112, number_format($payslipdata['ded_advsal']));

    PDF::Text(106, 119, "Leave Without Pay ");
    PDF::Text(185, 119, number_format($payslipdata['ded_lwop']));

    PDF::Text(106, 126, "Pick & Drop ");
    PDF::Text(185, 126, number_format($payslipdata['ded_pick_drop']));

    PDF::Text(106, 133, "Educational Fee ");
    PDF::Text(185, 133, number_format($payslipdata['ded_tr']));

    PDF::Text(106, 140, "Other Deduction ");
    PDF::Text(185, 140, number_format($payslipdata['ded_other']));

    PDF::Text(106, 147, "Medical Insurance ");
    PDF::Text(185, 147, number_format($payslipdata['ded_medical'])); // Medical Insurance 950

    PDF::line(180, 153, 200, 153, $style);
    PDF::Text(106, 153, "Total Deductions ");
    PDF::Text(185, 153, number_format($payslipdata['tot_ded'])); // Total Deductions 1250

    PDF::line(180, 158, 200, 158, $style);

    // NET PAY CALCULATION
    PDF::SetFont('times', 'B', 15);
    PDF::Text(106, 180, "Net Salary Payable");
    PDF::Text(175, 180, number_format($current_salary)); // Net Salary Payable 80450

    PDF::line(105, 189, 205, 189, $style);

    PDF::SetFont('times', 'B', 13);
    PDF::Text(106, 195, "Total Gross Including Other ");
    PDF::Text(106, 202, "Remunerations ");
    PDF::Text(175, 202, number_format($payslipdata['tot_gross_including_other_remu']));

    PDF::line(105, 212, 205, 212, $style);

    // Loan Balance (Hard-coded value used)
    PDF::SetFont('times', 'B', 10);
    $loan_balance_value = $loans['loan_balance'];
    if ($loan_balance_value > 0) {
        PDF::Text(106, 215, "Loan Balance: " . number_format($loan_balance_value));
    }

    // *** Account Number ***
    PDF::Text(106, 220, "Acc #: " . $payslipdata['account_no']);

    // Footer Notes
    PDF::SetFont('times', 'B', 13);
    PDF::Text(106, 225, "Note: ");

    PDF::SetFont('times', 'R', 10);
    PDF::Text(106, 235, "If you have any query, please contact HR department within 3 Days  ");
    PDF::Text(106, 240, "of receiving this pay slip. ");
    PDF::Text(106, 245, "This is a computer generated document, does not need signature. ");

    // Closing Borders
    // Header Bottom Border
    PDF::line(5, 67, 205, 67, $style);
    // Right Border
    PDF::line(205, 60, 205, 255, $style);
    // Bottom Border
    PDF::line(5, 255, 205, 255, $style);
    // Middle Border
    PDF::line(105, 60, 105, 255, $style);

    // --- Output PDF ---
    // This line is essential for the function to display the PDF in the browser.
    return PDF::Output('HU-' . date('M-Y', strtotime($payroll_date)) . '-' . $user_emp_id . '.pdf', 'I');
}

    public function payrollHistorytoTransaction($month)
    {
        try {
            $currentMonth = date('M', strtotime($month));
            $currentYear = date('Y', strtotime($month));

            $check = DB::table('transactions')->where('pay_month', $currentMonth . '-' . $currentYear)->get();
            if (count($check) > 0) {
                return response()->json([
                    'status' => false,
                    'message' => 'Journal voucher of this Payroll of ' . $currentMonth . ' already processed'
                ]);
            }

            DB::beginTransaction();
            // Fetch payroll history records directly filtered by month and year
            $payroll_1 = DB::table('payroll_history')
                ->where('pay_month', $currentMonth)
                ->where('pay_year', $currentYear)
                ->get()->pluck('emp_code');

            $payroll_2 = DB::table('payroll_history')
                ->join('employees', 'employees.emp_id', '=', 'payroll_history.emp_code')
                ->join('projects', 'projects.project_id', '=', 'employees.project_id')
                ->join('departments', 'departments.department_id', '=', 'employees.department_id')
                ->select('payroll_history.*', 'departments.department_name', 'projects.project', 'projects.project_id', 'departments.department_id')
                ->get()
                ->pluck('emp_code');
            $difference = $payroll_1->diff($payroll_2);

            $payroll_history = DB::table('payroll_history')
                ->join('employees', 'employees.emp_id', '=', 'payroll_history.emp_code')
                ->join('projects', 'projects.project_id', '=', 'employees.project_id')
                ->join('departments', 'departments.department_id', '=', 'employees.department_id')
                ->where('pay_month', $currentMonth)
                ->where('pay_year', $currentYear)
                // ->where('departments.department_id', 119)
                // ->sum('payroll_history.other_loan_ded');
                ->select('payroll_history.*', 'departments.department_name', 'projects.project', 'projects.project_id', 'departments.department_id')
                ->get();

            // dd(array_values($difference->all()));
            $differenceArray = $difference->toArray();
            $csvFileName = 'unregistered_emp_codes-' . $currentMonth . '-' . $currentYear . '.csv';

            // Prepare CSV data
            $csvData = "emp_code\n"; // CSV header for emp_code
            foreach ($differenceArray as $product) {
                // Assuming $product->emp_code contains the employee code
                $csvData .= $product . "\n"; // Add each product's emp_code
            }
            if ($payroll_history->isEmpty()) {
                return response()->json([
                    'status' => false,
                    'message' => 'There are no records for ' . $currentMonth . '-' . $currentYear . '.'
                ]);
            }

            $transaction = [];
            $transaction_details = [];
            $transaction_id = DB::table('transactions')->max('transaction_id') + 1;
            // dd($transaction_id + 2);
            $max_ums_transaction_id = DB::table('transactions')->where('ums_transaction_id', 'like', 'PJV-%')->max('ums_transaction_id');

            // If there are no 'PJV' transactions yet, start from 1
            if ($max_ums_transaction_id == null) {
                $id = 1;
            } else {
                // Extract the numeric part and increment it by 1
                $split = explode('-', $max_ums_transaction_id);
                $id = intval($split[1]) + 1;
            }

            // Generate the new 'PJV' transaction ID
            $ums_transaction_id = 'PJV-' . $id;
            // dd($ums_transaction_id);
            // $ums_transaction_id = 'PJV-6';
            foreach ($payroll_history as $item) {
                $project_id = $item->project_id;

                if (!isset($transaction[$project_id])) {
                    $voucher_type_serial = DB::table('transactions')->where('voucher_type', 'JV')
                        ->where('project_id', $project_id)
                        ->max('voucher_type_sno') + 1;

                    $transaction[$project_id] = [
                        'transaction_id' => $transaction_id++,
                        'project_id' => intval($project_id),
                        'ums_transaction_id' => $ums_transaction_id,
                        'transaction_date' => date('Y-m-d', strtotime($item->payroll_date)),
                        'entry_user' => auth()->id(),
                        'entry_date' => date('Y-m-d'),
                        'entry_time' => now()->format('H:i'),
                        'voucher_type' => 'JV',
                        'pay_month' => $currentMonth . '-' . $currentYear,
                        'voucher_type_sno' => $voucher_type_serial++,
                        'ledger_type' => 'Normal',
                    ];
                } else {
                    // $transaction_id++;
                    // $voucher_type_serial++;
                    // $transaction[$project_id]['transaction_id'] = $transaction_id;
                    // $transaction[$project_id]['voucher_type_sno'] = $voucher_type_serial;
                }
            }

            // Bulk insert the transactions
            $transaction = array_values($transaction);
            // dd($transaction);
            $columns = [
                // Debit columns
                [
                    'action' => 'debit',
                    'column_title' => 'Gross',
                    'sub_gl' => 41,
                ],
                [
                    'action' => 'debit',
                    'column_title' => 'Visiting',
                    'sub_gl' => 43,
                ],
                [
                    'action' => 'debit',
                    'column_title' => 'Examination',
                    'sub_gl' => 47,
                ],
                [
                    'action' => 'debit',
                    'column_title' => 'House_Officers',
                    'sub_gl' => 46,
                ],
                [
                    'action' => 'debit',
                    'column_title' => 'Fcps',
                    'sub_gl' => 978,
                ],
                [
                    'action' => 'debit',
                    'column_title' => 'Trainee',
                    'sub_gl' => 48,
                ],
                [
                    'action' => 'debit',
                    'column_title' => 'Daily_Wages',
                    'sub_gl' => 979,
                ],
                [
                    'action' => 'debit',
                    'column_title' => 'Overtime',
                    'sub_gl' => 55,
                ],
                [
                    'action' => 'debit',
                    'column_title' => 'Transport_Allowance',
                    'sub_gl' => 41,
                ],
                [
                    'action' => 'debit',
                    'column_title' => 'All_Supp',
                    'sub_gl' => 41,
                ],
                [
                    'action' => 'debit',
                    'column_title' => 'Increment_Arrears',
                    'sub_gl' => 41,
                ],
                [
                    'action' => 'debit',
                    'column_title' => 'Gratuity',
                    'sub_gl' => 331,
                ],
                [
                    'action' => 'debit',
                    'column_title' => 'Leave_Encashment',
                    'sub_gl' => 276,
                ],
                [
                    'action' => 'debit',
                    'column_title' => 'Other_Allowances',
                    'sub_gl' => 41,
                ],
                // Credit columns
                [
                    'action' => 'credit',
                    'column_title' => 'Ded_Itax',
                    'sub_gl' => 301,
                ],
                [
                    'action' => 'credit',
                    'column_title' => 'Pf_EmpCont',
                    'sub_gl' => 275,
                ],
                [
                    'action' => 'credit',
                    'column_title' => 'Pf_Loan_Ded',
                    'sub_gl' => 288,
                ],
                [
                    'action' => 'credit',
                    'column_title' => 'OF_Other_Ded',
                    'sub_gl' => 275,
                ],
                [
                    'action' => 'credit',
                    'column_title' => 'Home_App',
                    'sub_gl' => 281,
                ],
                [
                    'action' => 'credit',
                    'column_title' => 'Other_Loan_Ded',
                    'sub_gl' => 1429,
                ],
                [
                    'action' => 'credit',
                    'column_title' => 'Advance_Sal',
                    'sub_gl' => 239,
                ],
                [
                    'action' => 'credit',
                    'column_title' => 'Other_Salary_Ded',
                    'sub_gl' => 41,
                ],
                [
                    'action' => 'credit',
                    'column_title' => 'Lwop',
                    'sub_gl' => 41,
                ],
                [
                    'action' => 'credit',
                    'column_title' => 'Ded_Pick_Drop',
                    'sub_gl' => 41,
                ],
                [
                    'action' => 'credit',
                    'column_title' => 'Educational_Fee',
                    'sub_gl' => 2,
                ],
                [
                    'action' => 'credit',
                    'column_title' => 'Others_Ded',
                    'sub_gl' => 61,
                ],
                [
                    'action' => 'credit',
                    'column_title' => 'Medical_Insur',
                    'sub_gl' => 61,
                ],
                [
                    'action' => 'credit',
                    'column_title' => 'Net_Salary',
                    'sub_gl' => 283,
                ],
            ];

            foreach ($payroll_history as $item) {
                $department_id = $item->department_id;
                $project_id = $item->project_id;

                if (!isset($transaction_details[$department_id])) {
                    $transaction_details[$department_id] = [];
                }
                foreach ($columns as $column) {
                    $sub_gl_id = $column['sub_gl'];
                    $column_name = $column['column_title'];
                    $debit_or_credit = $item->{strtolower($column_name)};
                    if (!isset($transaction_details[$department_id][$column_name])) {
                        $faculty_id = DB::table('departments')->where('department_id', $department_id)->pluck('faculty_id')->first();

                        // dd($faculty_id)
                        // Iterate through the $transaction array
                        $found_transaction_id = null;

                        // Iterate through the $transaction array
                        foreach ($transaction as $key => $value) {
                            // Check if the 'project_id' matches the one we're looking for
                            if ($value['project_id'] == $project_id) {
                                // If found, store the transaction ID and break the loop
                                $found_transaction_id = $value['transaction_id'];
                                break;
                            }
                        }

                        $transaction_details[$department_id][$column_name] = [
                            'transaction_id' => $found_transaction_id,
                            'DEPARTMENT_ID' => $department_id,
                            'DR' => 0,
                            'CR' => 0,
                            'DETAIL_NARRATION' => $column_name . ' | ' . $currentMonth . '-' . $currentYear,
                            'DETAIL_ACCOUNT_ID' => intval($sub_gl_id),
                            'FACULTY_ID' => intval($faculty_id),
                            'TRANSACTION_TYPE' => 'unclear',
                        ];
                    }

                    if ($transaction_details[$department_id][$column_name] && $column['action'] === 'debit') {
                        $transaction_details[$department_id][$column_name]['DR'] += $debit_or_credit;
                    } elseif ($transaction_details[$department_id][$column_name] && $column['action'] === 'credit') {
                        $transaction_details[$department_id][$column_name]['CR'] += abs($debit_or_credit);
                    }
                }
            }
            $array = [];
            $count = 0;
            $transaction_details = array_values($transaction_details);
            foreach ($transaction_details as $item) {
                foreach ($item as $col) {
                    // dd($item['Gross']);
                    $array[$count] = $col;
                    $count++;
                }
            }
            foreach ($array as $key => $item) {
                if ($item['DR'] === 0 && $item['CR'] === 0) {
                    unset($array[$key]);
                }
            }

            $array = array_values($array);
            // dd($array);
            DB::table('transactions')->insert($transaction);

            // Bulk insert transaction details
            DB::table('transactions_detail')->insert($array);

            DB::commit();
            return response()->json([
                'status' => true,
                'excel_file' => $csvData,
                'filename' => $csvFileName,
                'message' => 'Journal Voucher Successfully Created New Transaction ID is ' . $ums_transaction_id
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['status' => false, 'message' => $e->getMessage()]);
        }
    }

    public function PayrollJV()
    {
        return view('accounts.finance.payroll.payroll_to_jv');
    }

    public function EditPayrollJV()
    {
        $projects = DB::table('acc_institute')->select('*')->get();

        $institutes = DB::table('acc_institute')->select('*')->get();

        $department = DB::table('acc_department as ad')
            ->get();
        $sub_gl = DB::table('acc_sub_gl_accounts')
            ->get();
        return view(
            'accounts.finance.payroll.edit_payroll_jv',
            compact(
                'projects',
                'institutes',
                'department',
                'sub_gl'
            )
        );
    }

    public function EditPayrollTransaction($month)
    {
        $currentMonth = date('M', strtotime($month));
        $currentYear = date('Y', strtotime($month));

        $check = DB::table('transactions')->where('pay_month', $currentMonth . '-' . $currentYear)->get();
        if (count($check) <= 0) {
            return response()->json([
                'status' => false,
                'message' => 'Journal of this month not found in UMS'
            ]);
        }
        if (count($check) > 0) {
            return response()->json([
                'status' => true,
                'message' => 'Journal of this month  found in UMS'
            ]);
        }
    }
}
