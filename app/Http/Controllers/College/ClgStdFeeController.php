<?php

namespace App\Http\Controllers\College;

use PDF;
use Session;
use App\Models\User;
use Illuminate\Http\Request;
use App\Models\College\ClgClass;
use App\Models\College\ClgProgram;
use App\Models\College\ClgStdType;
use App\Models\College\ClgStudent;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\College\ClgStudentFee;
use App\Models\College\ClgFeeStructure;
use Illuminate\Support\Facades\Validator;
use App\Models\College\ClgStudentOutstanding;

class ClgStdFeeController extends Controller
{
    public  function index()
    {
        $students = DB::select('select DISTINCT clg_students.name,clg_students.gender as gender,clg_students.id as id,
                clg_students.LAST_SCH_ATTENDED as LAST_SCH_ATTENDED from clg_student_fees inner join  clg_students on clg_student_fees.std_id = clg_students.id');

        return view("college_dashboard.clg_student_fee.clg_std_fee_list", ['students' => $students]);
    }

    public function  create(Request $request)
    {
        $search_data = DB::select("select percentage from clg_std_types where id='" . $request['std_type'] . "'");
        $fees = ClgFeeStructure::all();
        $std_types = ClgStdType::with('student')->get();
        $classes = ClgClass::all();
        $programs = ClgProgram::all();
        $students = [];

        return view("college_dashboard.clg_student_fee.clg_std_fee_create", ['fees' => $fees, 'std_types' => $std_types, 'students' => $students, 'classes' => $classes, 'programs' => $programs]);
    }

    public  function store(Request $request)
    {
        $balance_query = ClgStudentOutstanding::where('std_id', $request->std_id)->get()->sum('balance_amount');
        $validator = Validator::make($request->all(), []);
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        } else {
            $voucher_no = DB::table('clg_student_outstandings')->max('voucher_no') + 1;
            $total_amount = $request->total_amount + $balance_query;
            $clg_std_fee = ClgStudentFee::create([
                'voucher_no' => $voucher_no,
                'std_id' => $request->std_id,
                'amount' => $total_amount,
                'total_amount' => $request->total_amount,
            ]);

            foreach ($request['student_detail'] as $key => $value) {
                ClgStudentOutstanding::create([
                    'voucher_no' => $voucher_no,
                    'std_id' => $request->std_id,
                    'TOTAL_OUTSTANDING' => $value['total_fee'],
                    'FEE_HEAD_ID' => $value['fee_id'],
                    'MONTH' => $value['month'],
                    'NARRATION' => $value['narration']
                ]);
            }

            return redirect()->back()->with('success', 'Fee Stucdent Submitted Successfully');
        }
    }

    public  function storerecurring(Request $request)
    {
        $query = ClgStudent::where('program_id', $request->program_id)
            ->where('class', $request->class_id)->where('std_type', $request->std_type_id)->get();

        $validator = Validator::make($request->all(), []);
        if ($validator->fails()) {
            //                     dd("error");
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        } else {
            foreach ($query as $key => $post) {
                foreach ($request['student_detail'] as $key => $value) {
                    $balance_query = ClgStudentOutstanding::where('std_id', $request->std_id)->get()->sum('balance_amount');
                    $total_amount = $value['total_fee'] + $balance_query;
                    $clg_std_fee = ClgStudentFee::create([
                        'std_id' => $post->id,
                        'month' => $value['month'],
                        'fee_id' => $value['fee_id'],
                        'amount' => $total_amount,
                        'total_amount' => $request->total_amount,
                    ]);
                    ClgStudentOutstanding::create([
                        'std_id' => $post->id,
                        'TOTAL_OUTSTANDING' => $request->total_amount,
                        'FEE_HEAD_ID' => $value['fee_id']
                    ]);
                }
            }

            return redirect()->back()->with('success', 'All Fee Vouchers Created Successfully');
        }
    }

    public function edit($id)
    {
        $students = ClgStudent::all();
        $fees = ClgFeeStructure::all();
        $clg_fees = ClgStudentFee::findorfail($id);

        return view("college_dashboard.clg_student_fee.clg_std_fee_edit", ['fees' => $fees, 'students' => $students, 'clg_fees' => $clg_fees]);
    }

    public  function update(Request $request)
    {
        $validator = Validator::make($request->all(), []);
        if ($validator->fails()) {
            dd("error");
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        } else {

            foreach ($request['student_detail'] as $key => $value) {
                if (isset($value['id'])) {
                    $clg_fee = ClgStudentFee::findorfail($value['id']);
                    $clg_fee->std_id = $request->std_id;
                    $clg_fee->month =   $value['month'];
                    $clg_fee->fee_id =   $value['fee_id'];
                    $clg_fee->amount = $value['amount'];
                    $test = $clg_fee->update();
                } else {
                    $clg_std_fee = ClgStudentFee::create([
                        'std_id' => $request->std_id,
                        'month' => $value['month'],
                        'fee_id' => $value['fee_id'],
                        'amount' => $value['amount'],
                        'total_amount' => $request->total_amount,
                    ]);
                }
            }
            return redirect()->back()->with('success', 'Fee Structure Created Successfully');
        }
    }

    public function recurringfees(Request $request)
    {
        $students = ClgStudent::all();
        $fees = ClgFeeStructure::all();
        $std_types = ClgStdType::all();
        $program = ClgProgram::all();
        $class = ClgClass::all();

        return view("college_dashboard.clg_student_fee.clg_reecurring_fee", ['program' => $program, 'class' => $class, 'fees' => $fees, 'students' => $students, 'std_types' => $std_types]);
    }

    public function  getFeeDetails($id)
    {
        $userRights = User::userhaspermission(10308);
        $get_student_data = DB::table('clg_students')->where('id', $id)->first();
        $clg_std_fees = [];
        $clg_std_fees = DB::select("select DISTINCT clg_student_outstandings.voucher_no
        from clg_student_outstandings
        where clg_student_outstandings.std_id ='" . $id . "' order by clg_student_outstandings.voucher_no desc");

        $pending_balance_list = DB::select("select distinct voucher_no,total_outstanding,receive_outstanding
            from clg_student_outstandings a
            where std_id='$id' order by voucher_no");
        $p_balance_total = 0;
        $receive_outstanding_total = 0;
        $total_outstanding_total = 0;

        foreach ($clg_std_fees as $key => $value) {
            $total_outstanding_total += DB::table('clg_student_outstandings')->where('voucher_no', $value->voucher_no)->sum('total_outstanding');
            $data = DB::table('clg_student_outstandings')->where('voucher_no', $value->voucher_no)->first();
            $receive_outstanding_total += $data->receive_outstanding;
        }

        $p_balance_total = $total_outstanding_total - $receive_outstanding_total;
        return view("college_dashboard.clg_student_fee.clg_fee_detail", compact('p_balance_total', 'clg_std_fees', 'get_student_data', 'userRights'));
    }

    public function Voucherdelete($id)
    {
        $voucherdelete = DB::table('clg_student_outstandings')->where('voucher_no', $id)->update(['total_outstanding' => '0']);
        $voucherdelete = DB::table('clg_student_fees')->where('voucher_no', $id)->update(['total_amount' => '0', 'amount' => '0']);
        return back()->with('status', 'Voucher Cancel Successfully');
    }

    public function getFeeDetailsedit($voucher_no)
    {
        $clg_std_fees = DB::select("select clg_student_outstandings.id,clg_student_outstandings.std_id,clg_student_outstandings.fee_head_id
          ,clg_student_outstandings.total_outstanding,clg_fee_structures.name
          from clg_student_outstandings inner join clg_fee_structures on
          clg_student_outstandings.fee_head_id = clg_fee_structures.id
          where clg_student_outstandings.voucher_no = '" . $voucher_no . "'");

        $v_total_amount = DB::table('clg_student_outstandings')->where('voucher_no', $voucher_no)->sum('total_outstanding');
        $clg_std_feess = DB::table('clg_student_outstandings')->where('voucher_no', $voucher_no)->first();

        Session::put('ide', $voucher_no);
        // dd($clg_std_feess);
        //   print_r($clg_std_fees);die;
        return view("college_dashboard.clg_student_fee.clg_fee_detail_edit", compact('v_total_amount', 'clg_std_feess'));
    }

    public function  getFeeDetailseditstore(Request $request)
    {
        $ide = Session::get('ide');
        $vouchers = ClgStudentOutstanding::where('std_id', $request->std_id)
            ->where('voucher_no', $request->voucher_no)
            ->get();

        foreach ($vouchers as $stance) {
            $stance->receive_outstanding = $request->amount_rec;
            if ($request->amount_rec == $request->v_total_amount) {
                $stance->balance_amount = '0';
                $stance->status = 'Y';
                $stance->rec_date = date('Y-M-d');
            }
            if ($request->amount_rec < $request->v_total_amount) {
                $balance = $request->v_total_amount - $request->amount_rec;
                $stance->balance_amount = $balance;
                $stance->status = 'N';
                $stance->rec_date = date('Y-M-d');
            }
            $stance->save();
        }

        return redirect('clg_fee_details/' . $request->std_id . '')->with('success', 'Fee Structure Created Successfully');
    }

    //    ****************Ajax Rewquest Functions *****************************

    public function getStudent(Request $request)
    {
        $input = $request->all();
        $search_data = ClgStudent::with('std_types')->find($input['std_id']);

        $output = [
            'response' => [
                'code' => 200,
                'data' => $search_data
            ]
        ];
        return response()->json($output);
    }

    public function getpercenttype(Request $request)
    {
        $input = $request->all();
        $search_data = ClgStdType::where('id', $input['std_type_id'])->first();

        $output = [
            'response' => [
                'code' => 200,
                'data' => $search_data
            ]
        ];
        return response()->json($output);
    }

    public function getAmount(Request $request)
    {
        $input = $request->all();
        $search_data = ClgFeeStructure::find($input['fee_id']);
        $output = [
            'response' => [
                'code' => 200,
                'data' => $search_data
            ]
        ];
        return response()->json($output);
    }

    public function getPercentage(Request $request)
    {
        $input = $request->all();
        $search_data = DB::select("select percentage from clg_std_types where id='" . $input['std_type'] . "'");
        $output = [
            'response' => [
                'code' => 200,
                'data' => $search_data
            ]
        ];

        return response()->json($output);
    }

    //    ********************************************************************
    //     public  function  feePdf(Request $request){

    //         $months=['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
    //         // set document information
    //         \Illuminate\Support\Facades\Config::set('tcpdf.page_orientation', 'L');
    //         $fee=ClgStudentOutstanding::find($request->voucher_no);
    //         $std_id=ClgStudent::where('id',$fee->std_id)->get();
    //         $class=ClgClass::where('id',$std_id[0]->class)->get();
    // //        $clg_std_fees = DB::select("select DISTINCT clg_student_outstandings.id,
    // //clg_student_outstandings.std_id,clg_student_outstandings.total_outstanding,clg_fee_structures.name,
    // //clg_student_outstandings.created_at,clg_student_outstandings.receive_outstanding,clg_student_outstandings.balance_amount
    // //from clg_student_outstandings
    // //inner join clg_fee_structures on clg_student_outstandings.fee_head_id = clg_fee_structures.id
    // //where clg_student_outstandings.std_id ='850' order by clg_student_outstandings.id,
    // //clg_student_outstandings.std_id,clg_student_outstandings.total_outstanding,clg_fee_structures.name
    // //,clg_student_outstandings.receive_outstanding");

    //         $clg_std_fees = DB::select("  SELECT DISTINCT
    //     clg_student_outstandings.id,
    //     clg_student_outstandings.std_id,
    //     clg_student_outstandings.total_outstanding,
    //     clg_fee_structures.name,
    //     TO_CHAR(clg_student_outstandings.created_at, 'YYYY-MM') AS created_at,
    //     clg_student_outstandings.receive_outstanding,
    //     clg_student_outstandings.balance_amount
    // FROM clg_student_outstandings
    // INNER JOIN clg_fee_structures ON clg_student_outstandings.fee_head_id = clg_fee_structures.id
    // WHERE clg_student_outstandings.std_id ='850'
    // ORDER BY created_at, clg_student_outstandings.id,
    //     clg_student_outstandings.std_id,
    //     clg_student_outstandings.total_outstanding,
    //     clg_fee_structures.name,
    //     clg_student_outstandings.receive_outstanding");

    // //dd(date('M',strtotime($clg_std_fees[0]->created_at)));


    // //        $clg_std_fees = DB::select("select clg_student_outstandings.id,clg_student_outstandings.balance_amount,clg_student_outstandings.std_id,clg_student_outstandings.total_outstanding,clg_fee_structures.name
    // //    from clg_student_outstandings inner join clg_fee_structures on
    // //    clg_student_outstandings.fee_head_id = clg_fee_structures.id where clg_student_outstandings.id = '".$request->id."'");
    //         //dd($clg_std_fees);
    //         $random_number='';
    //         $pv_no=$random_number.rand(1,99999999);

    //         PDF::reset();
    //         //        PDF::SetCreator(PDF_CREATOR);
    //         PDF::SetAuthor('HAMDARD UNIVERSITY');
    //         PDF::SetTitle(' Profile');
    //         PDF::SetSubject('Employee Profile');
    //         PDF::SetKeywords('TCPDF, PDF, example, test, guide');

    //         // remove default header/footer
    //         PDF::setPrintHeader(false);
    //         PDF::setPrintFooter(false);

    //         // set default monospaced font
    //         // PDF::SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

    //         // set margins
    //         PDF::SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);

    //         // set auto page breaks
    //         PDF::SetAutoPageBreak(FALSE, PDF_MARGIN_BOTTOM);

    //         // set image scale factor
    //         PDF::setImageScale(PDF_IMAGE_SCALE_RATIO);
    //         // set font
    //         PDF::AddPage();
    //         PDF::SetFont('helvetica','B', 10);
    //         PDF::Text(55, 2, "Bank Copy");
    //         //        PDF::SetFont('helvetica','R', 9);

    //         //        PDF::Text(2, 3, "Emp No: HU/EP/".$clg_std_fee[0]->std_id);
    //         //        PDF::Text(2, 8, "Date: ".date('d-M-y'));

    //         $logo= url("/public/assets/images/clg.png");
    //         PDF::Image($logo, 2, 3, 17, 15, 'PNG', '', 'T', false, 0, '', false, false, 0, false, false, false);

    //         // get the current page break margin
    //         $bMargin = PDF::getBreakMargin();
    //         $dates = date_format($fee->created_at,"Y-m-d");
    //         $auto_page_break = PDF::getAutoPageBreak();

    //         PDF::SetAutoPageBreak(false, 0);

    //         PDF::SetAutoPageBreak($auto_page_break, $bMargin);

    //         PDF::setPageMark();

    //         PDF::SetFont('helvetica','B', 8);
    //         PDF::Text(15, 7, "HAMDARD INTERMEDIATE COLLEGE");
    //         //
    //         // PDF::setCellHeightRatio(0.1);
    //         PDF::SetFont('helvetica','', 8);
    //         PDF::Text(16, 10, "HAMDARD UNIVERSITY");

    //         PDF::SetFont('helvetica','R', 9);
    //         PDF::Text(4, 18, "Acc title :  ");
    //         PDF::Text(4, 24, "Acc# : ");
    //         PDF::Text(4, 33, "PV No : ");

    //         PDF::SetFont('helvetica','R', 9);
    //         PDF::Text(18, 43, "Issued Date : ". date_format($fee->created_at,"Y-M-d"));
    //         //    PDF::Text(18, 40, "Due Date : ");
    //         PDF::Text(18, 48, "Due Date     : ". date('Y-m-d', strtotime('+7 days')));

    //         PDF::SetFont('helvetica','R', 9);
    //         PDF::Text(18, 18, 'Handard University Karachi');
    //         PDF::Text(18, 24, '01310102804485');
    //         PDF::Text(18, 28, '(Meezan Bank)');
    //         PDF::Text(18, 33, ''.$pv_no);

    //         PDF::SetFont('helvetica','R', 9);
    //         //    PDF::Text(4, 52, "Payment Method : ");

    //         PDF::SetFont('helvetica','R', 9);
    //         PDF::Text(4, 54, "Narration :  ");
    //         PDF::Text(4, 58, "Month : ");
    //         PDF::Text(4, 62, "Class : ");
    //         PDF::Text(4, 67, "Gr-No : ");
    //         PDF::Text(4, 72, "Name  : ");

    //         PDF::SetFont('helvetica','R', 9);
    //         if($fee->narration == null)
    //         {
    //             PDF::Text(18, 54, ' -- ');
    //         }
    //         else{
    //         PDF::Text(18, 54, ' '.$fee->narration);
    //         }
    //         if($fee->month == null)
    //         {
    //             PDF::Text(18, 58, ' -- ');
    //         }
    //         else {
    //             PDF::Text(18, 58, ' ' . $fee->month);
    //         }
    //         PDF::Text(18, 62, ' '.$class[0]->class);
    //         PDF::Text(18, 67, ' '.$std_id[0]->gr_no);
    //         PDF::Text(18, 72, ' '.$std_id[0]->name);

    //         $designation = '';
    //         $designationN = '';

    //         $designation ='<table border="1" cellpadding="3">

    //         <tr style="font-size: 10px;">
    //          <td><strong>Description</strong></td>
    //           <td><strong>Amount</strong></td>

    //           </tr>';
    // //        foreach ($clg_std_fees as $val){
    // //            print_r(date('M',strtotime($val->created_at)).'<br>');
    // //
    // //        }
    // //        exit;

    //         $i = 0;
    //         $test=0;
    // $month=date('M',strtotime($clg_std_fees[0]->created_at));
    // //dd($month);
    //         foreach( $clg_std_fees as $od )
    //         {
    //             if(date('M',strtotime($od->created_at))==$month){
    //             $test+=$od->total_outstanding;
    //             $designation .= '<tr style="font-size: 10px;">
    //                             <td>'.$od->name.'</td>
    //                             <td>'.$od->total_outstanding.'</td>

    //                         </tr>';


    //             $i++;
    //             }
    //            // dd($designation);
    //         }
    //         $designation .= "<tr><th style='font-weight:bold;font-size:12px' colspan='8' align='center'>Total Amount</th>
    // <th style='font-weight:bold;font-size:12px' colspan='8' align='center'>$test</th></tr>";

    // //dd($clg_std_fees);

    //         $designation .= "<tr><th style='font-weight:bold;font-size:12px' colspan='8' align='center'>Remaning Amount</th>
    // <th style='font-weight:bold;font-size:12px' colspan='8' align='center'> ".$clg_std_fees[0]->balance_amount." </th></tr>";
    //         $designation .='</table>';

    //         PDF::writeHTMLCell(75, 75, 4, 78, $designation, 0, 0, 0, true, '', true);

    //         $style7 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0,0,0));
    //         PDF::line(5,139,28,139,$style7);
    //         $style8 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0,0,0));
    //         PDF::line(70,139,46,139,$style8);

    //         PDF::SetFont('helvetica','R', 9);
    //         PDF::Text(5, 141, "Cashier's  Sign  ");

    //         PDF::SetFont('helvetica','R', 9);
    //         PDF::Text(45, 141, "Depositor's  Sign ");

    //         PDF::SetFont('helvetica','R', 9);
    //         PDF::Text(5, 155, "Comment Box__________________ ");

    //         PDF::SetFont('helvetica','R', 9);
    //         PDF::Text(5, 165, "By AI Department ");

    //         $style7 = array('width' => 0.1, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0,0,0));
    //         PDF::line(80,0,45,100005,$style7);

    //         //Close and output PDF document

    //         // ***************************************************************
    //         PDF::SetFont('helvetica','B', 10);
    //         PDF::Text(130, 2, "Office Copy");
    //         //        PDF::SetFont('helvetica','R', 9);

    //         //        PDF::Text(2, 3, "Emp No: HU/EP/".$clg_std_fee[0]->std_id);
    //         //        PDF::Text(2, 8, "Date: ".date('d-M-y'));

    //         $logo= url("/public/assets/images/clg.png");
    //         PDF::Image($logo, 81, 4, 17, 15, 'PNG', '', 'T', false, 0, '', false, false, 0, false, false, false);

    //         // get the current page break margin
    //         $bMargin = PDF::getBreakMargin();

    //         $auto_page_break = PDF::getAutoPageBreak();

    //         PDF::SetAutoPageBreak(false, 0);
    //         PDF::SetAutoPageBreak($auto_page_break, $bMargin);

    //         PDF::setPageMark();

    //         PDF::SetFont('helvetica','B', 8);
    //         PDF::Text(93, 7, "HAMDARD INTERMEDIATE COLLEGE");
    //         //
    //         // PDF::setCellHeightRatio(0.1);
    //         PDF::SetFont('helvetica','', 8);
    //         PDF::Text(95, 10, "HAMDARD UNIVERSITY");

    //         PDF::SetFont('helvetica','R', 9);
    //         PDF::Text(83, 18, "Acc title :  ");
    //         PDF::Text(83, 24, "Acc# : ");
    //         PDF::Text(83, 33, "PV No : ");
    //         PDF::SetFont('helvetica','R', 9);
    //         PDF::Text(95, 43, "Issued Date : ". date_format($fee->created_at,"Y-m-d"));
    //         PDF::Text(95, 48, "Due Date     : ". date('Y-m-d', strtotime('+7 days')));

    //         PDF::SetFont('helvetica','R', 9);
    //         PDF::Text(95, 18, 'Hamdard University Karachi');
    //         PDF::Text(95, 24, '01310102804485');
    //         PDF::Text(95, 28, '(Meezan Bank)');
    //         //    PDF::Text(94, 40, "Due Date : ");
    //         PDF::Text(95, 33, ''.$pv_no);
    //         PDF::SetFont('helvetica','R', 9);

    //         PDF::SetFont('helvetica','R', 9);
    //         PDF::Text(83, 54, "Narration : ");
    //         PDF::Text(83, 58, "Month : ");
    //         PDF::Text(83, 62, "Class : ");
    //         PDF::Text(83, 67, "Gr-No : ");
    //         PDF::Text(83, 72, "Name  : ");

    //         PDF::SetFont('helvetica','R', 9);
    //         if($fee->narration == null)
    //         {
    //             PDF::Text(95, 54, ' -- ');
    //         }
    //         else{
    //             PDF::Text(95, 54, '  '.$fee->narration);
    //         }
    //         if($fee->month == null)
    //         {
    //             PDF::Text(95, 58, ' -- ');
    //         }
    //         else {
    //             PDF::Text(95, 58, ' ' . $fee->month);
    //         }
    //         PDF::Text(95, 62, ''.$class[0]->class);
    //         PDF::Text(95, 67, ''.$std_id[0]->gr_no);
    //         PDF::Text(95, 72, ''.$std_id[0]->name);

    //         $designation = '';
    //         $designationN = '';

    //         $designation ='<table border="1" cellpadding="3">

    //     <tr style="font-size: 10px;">
    //     <td><strong>Description</strong></td>
    //     <td><strong>Amount</strong></td>


    //     </tr>';
    //         $i = 0;
    //         foreach( $clg_std_fees as $od )
    //         {

    //             $designation .= '<tr style="font-size: 10px;">
    //                             <td>'.$od->name.'</td>
    //                             <td>'.$od->total_outstanding.'</td>

    //                         </tr>';
    //             $i++;
    //         }
    //         $designation .= "<tr><th style='font-weight:bold;font-size:12px' colspan='8' align='center'>Total Amount</th>
    // <th style='font-weight:bold;font-size:12px' colspan='8' align='center'>$test</th></tr>";
    //         $designation .= "<tr><th style='font-weight:bold;font-size:12px' colspan='8' align='center'>Remaning Amount</th>
    // <th style='font-weight:bold;font-size:12px' colspan='8' align='center'> ".$clg_std_fees[0]->balance_amount." </th></tr>";
    //         $designation .='</table>';
    //         PDF::writeHTMLCell(75, 75, 83, 78, $designation, 0, 0, 0, true, '', true);

    //         $style9 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0,0,0));
    //         PDF::line(84,139,106,139,$style9);
    //         $style10 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0,0,0));
    //         PDF::line(152,139,130,139,$style10);

    //         PDF::SetFont('helvetica','R', 9);
    //         PDF::Text(83, 141, "Cashier's  Sign  ");

    //         PDF::SetFont('helvetica','R', 9);
    //         PDF::Text(129, 141, "Depositor's  Sign ");

    //         PDF::SetFont('helvetica','R', 9);
    //         PDF::Text(83, 155, "Comment Box__________________ ");

    //         PDF::SetFont('helvetica','R', 9);
    //         PDF::Text(83, 165, "By AI Department ");



    //         $style7 = array('width' => 0.1, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0,0,0));
    //         PDF::line(160,0,45,100006,$style7);
    //         // ****************100099***********************************************
    //         // ***************************************************************
    //         PDF::SetFont('helvetica','B', 10);
    //         PDF::Text(205, 2, "Student File ");
    //         $logo= url("/public/assets/images/clg.png");
    //         PDF::Image($logo, 159, 4, 15, 15, 'JPG', '', 'T', false, 0, '', false, false, 0, false, false, false);

    //         // get the current page break margin
    //         $bMargin = PDF::getBreakMargin();

    //         $auto_page_break = PDF::getAutoPageBreak();

    //         PDF::SetAutoPageBreak(false, 0);


    //         PDF::SetAutoPageBreak($auto_page_break, $bMargin);

    //         PDF::setPageMark();


    //         PDF::SetFont('helvetica','B', 8);
    //         PDF::Text(170, 7, "HAMDARD INTERMEDIATE COLLEGE");
    //         //
    //         // PDF::setCellHeightRatio(0.1);
    //         PDF::SetFont('helvetica','', 8);
    //         PDF::Text(171, 10, "HAMDARD UNIVERSITY");

    //         PDF::SetFont('helvetica','R', 9);
    //         PDF::Text(163, 18, "Acc title :  ");
    //         PDF::Text(163, 24, "Acc# : ");
    //         PDF::Text(163, 33, "PV No : ");

    //         PDF::SetFont('helvetica','R', 9);
    //         PDF::Text(175, 43, "Issued Date : ". date_format($fee->created_at,"Y-m-d"));
    //         //    PDF::Text(18, 40, "Due Date : ");
    //         PDF::Text(175, 48, "Due Date     : ". date('Y-m-d', strtotime('+7 days')));

    //         PDF::SetFont('helvetica','R', 9);
    //         PDF::Text(175, 18, 'Handard University Karachi');
    //         PDF::Text(175, 24, '01310102804485');
    //         PDF::Text(175, 28, '(Meezan Bank)');
    //         //    PDF::Text(172, 40, "Due Date : ");
    //         PDF::Text(175, 33, ''.$pv_no);

    //         PDF::SetFont('helvetica','R', 9);
    //         //    PDF::Text(163, 52, "Payment Method : ");

    //         PDF::SetFont('helvetica','R', 9);
    //         PDF::Text(163, 54, "Narration : ");
    //         PDF::Text(163, 58, "Month : ");
    //         PDF::Text(163, 62, "Class : ");
    //         PDF::Text(163, 67, "Gr-No : ");
    //         PDF::Text(163, 72, "Name  : ");

    //         PDF::SetFont('helvetica','R', 9);
    //         if($fee->narration == null)
    //         {
    //             PDF::Text(175, 54, ' -- ');
    //         }
    //         else{
    //             PDF::Text(175, 54, '  '.$fee->narration);
    //         }
    //         if($fee->month == null)
    //         {
    //             PDF::Text(175, 58, ' -- ');
    //         }
    //         else {
    //             PDF::Text(175, 58, ' ' . $fee->month);
    //         }
    //         PDF::Text(175, 62, ''.$class[0]->class);
    //         PDF::Text(175, 67, ''.$std_id[0]->gr_no);
    //         PDF::Text(175, 72,''.$std_id[0]->name);

    //         $designation = '';
    //         $designationN = '';

    //         $designation ='<table border="1" cellpadding="3">

    //     <tr style="font-size: 10px;">
    //     <td><strong>Description</strong></td>
    //     <td><strong>Amount</strong></td>

    //     </tr>';
    //         $i = 0;
    //         foreach( $clg_std_fees as $od )
    //         {
    //             $designation .= '<tr style="font-size: 10px;">
    //                             <td>'.$od->name.'</td>
    //                             <td>'.$od->total_outstanding.'</td>

    //                         </tr>';
    //             $i++;
    //         }
    //         $designation .= "<tr><th style='font-weight:bold;font-size:12px' colspan='8' align='center'>Total Amount</th>
    // <th style='font-weight:bold;font-size:12px' colspan='8' align='center'>$test</th></tr>";
    // //      dd($clg_std_fees);
    // //        foreach( $clg_std_fees as $od ) {
    //         if($clg_std_fees[0]->balance_amount == 0){
    //             $designation .= "<tr class='d-none' ><th style='font-weight:bold;font-size:12px' colspan='8' align='center' class='d-none'>Remaning Amount</th>
    // <th style='font-weight:bold;font-size:12px' colspan='8' align='center' class='d-none'> ".$clg_std_fees[0]->balance_amount."</th></tr>";
    //         }
    //         else{
    //             $designation .= "<tr><th style='font-weight:bold;font-size:12px' colspan='8' align='center'>Remaning Amount</th>
    // <th style='font-weight:bold;font-size:12px' colspan='8' align='center' > ".$clg_std_fees[0]->balance_amount."</th></tr>";
    //         }
    //         $designation .='</table>';
    //         PDF::writeHTMLCell(65, 55, 163, 78, $designation, 0, 0, 0, true, '', true);
    //         $style22 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0,0,0));
    //         PDF::line(180,139,162,139,$style22);
    //         $style27 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0,0,0));
    //         PDF::line(225,139,200,139,$style27);

    //         PDF::SetFont('helvetica','R', 9);
    //         PDF::Text(163, 141, "Cashier's  Sign  ");

    //         PDF::SetFont('helvetica','R', 9);
    //         PDF::Text(200, 141, "Depositor's  Sign ");

    //         PDF::SetFont('helvetica','R', 9);
    //         PDF::Text(163, 155, "Comment Box__________________ ");

    //         PDF::SetFont('helvetica','R', 9);
    //         PDF::Text(163, 165, "By AI Department ");


    //         $style7 = array('width' => 0.1, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0,0,0));
    //         // ***************************************************************
    //         // ***************************************************************
    //         PDF::SetFont('helvetica','B', 10);
    //         PDF::Text(272, 2, "Student Copy");

    //         $logo= url("/public/assets/images/clg.png");
    //         PDF::Image($logo, 228, 4, 15, 15, 'JPG', '', 'T', false, 0, '', false, false, 0, false, false, false);

    //         // get the current page break margin
    //         $bMargin = PDF::getBreakMargin();

    //         $auto_page_break = PDF::getAutoPageBreak();

    //         PDF::SetAutoPageBreak(false, 0);


    //         PDF::SetAutoPageBreak($auto_page_break, $bMargin);

    //         PDF::setPageMark();

    //         PDF::SetFont('helvetica','B', 8);
    //         PDF::Text(239, 7, "HAMDARD INTERMEDIAIE COLLEGE");
    //         //
    //         // PDF::setCellHeightRatio(0.1);
    //         PDF::SetFont('helvetica','', 8);
    //         PDF::Text(240, 10, "HAMDARD UNIVERSITY");

    //         PDF::SetFont('helvetica','R', 9);
    //         PDF::Text(232, 18, "Acc title :  ");
    //         PDF::Text(232, 24, "Acc# : ");
    //         PDF::Text(232, 33, "PV No : ");

    //         PDF::SetFont('helvetica','R', 9);
    //         PDF::Text(245, 43, "Issued Date : ". date_format($fee->created_at,"Y-m-d"));
    //         //    PDF::Text(18, 40, "Due Date : ");
    //         PDF::Text(245, 48, "Due Date     : ". date('Y-m-d', strtotime('+7 days')));

    //         PDF::SetFont('helvetica','R', 9);
    //         PDF::Text(245, 18, 'Handard University Karachi');
    //         PDF::Text(245, 24, '01310102804485');
    //         PDF::Text(245, 28, '(Meezan Bank)');
    //         //    PDF::Text(238, 40, "Due Date : ");
    //         PDF::Text(245, 33, ''.$pv_no);
    //         PDF::SetFont('helvetica','R', 9);
    //         //    PDF::Text(232, 52, "Payment Method : ");

    //         PDF::SetFont('helvetica','R', 9);
    //         PDF::Text(232, 54, "Narration : ");
    //         PDF::Text(232, 58, "Month : ");
    //         PDF::Text(232, 62, "Class : ");
    //         PDF::Text(232, 67, "Gr-No : ");
    //         PDF::Text(232, 72, "Name  : ");

    //         PDF::SetFont('helvetica','R', 9);
    //         if($fee->narration == null)
    //         {
    //             PDF::Text(245, 54, ' -- ');
    //         }
    //         else{
    //             PDF::Text(245, 54, '  '.$fee->narration);
    //         }
    //         if($fee->month == null)
    //         {
    //             PDF::Text(245, 58, ' -- ');
    //         }
    //         else {
    //             PDF::Text(245, 58, ' ' . $fee->month);
    //         }
    //         PDF::Text(245, 62,''.$class[0]->class);
    //         PDF::Text(245, 67,''.$std_id[0]->gr_no);
    //         PDF::Text(245, 72,''.$std_id[0]->name);

    //         $designation = '';
    //         $designationN = '';

    //         $designation ='<table border="1" cellpadding="3">

    //     <tr style="font-size: 10px;">
    //     <td><strong>Description</strong></td>
    //     <td><strong>Amount</strong></td>

    //     </tr>';

    //         $i = 0;
    //         foreach( $clg_std_fees as $od )
    //         {
    //             $designation .= '<tr style="font-size: 10px;">
    //                             <td>'.$od->name.'</td>
    //                             <td>'.$od->total_outstanding.'</td>

    //                         </tr>';
    //             $i++;
    //         }
    // //        dd($clg_std_fees[0]->balance);
    //         $designation .= "<tr><th style='font-weight:bold;font-size:12px' colspan='8' align='center'>Total Amount</th>
    // <th style='font-weight:bold;font-size:12px' colspan='8' align='center'>$test</th></tr>";
    //         $designation .= "<tr><th style='font-weight:bold;font-size:12px' colspan='8' align='center'>Remaning Amount</th>
    // <th style='font-weight:bold;font-size:12px' colspan='8' align='center'> ".$clg_std_fees[0]->balance_amount." </th></tr>";
    //         $designation .='</table>';
    //         PDF::writeHTMLCell(65, 55, 232, 78, $designation, 0, 0, 0, true, '', true);
    //         $style28 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0,0,0));
    //         PDF::line(233,139,255,139,$style28);
    //         $style16 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0,0,0));
    //         PDF::line(270,139,295,139,$style16);

    //         PDF::SetFont('helvetica','R', 9);
    //         PDF::Text(232, 141, "Cashier's  Sign  ");

    //         PDF::SetFont('helvetica','R', 9);
    //         PDF::Text(270, 141, "Depositor's  Sign ");

    //         PDF::SetFont('helvetica','R', 9);
    //         PDF::Text(232, 155, "Comment Box__________________ ");

    //         PDF::SetFont('helvetica','R', 9);
    //         PDF::Text(232, 165, "By AI Department ");


    //         $style7 = array('width' => 0.1, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0,0,0));
    //         PDF::line(230.9,0,45,100006,$style7);
    //         // ***************************************************************
    //         PDF::Output('College Student.pdf', 'I');

    //     }

    public  function  feePdf(Request $request)
    {
        // set document information

        \Illuminate\Support\Facades\Config::set('tcpdf.page_orientation', 'L');

        $fee = DB::table('clg_student_outstandings')->where('voucher_no', $request->voucher_no)->get();
        $std_id = ClgStudent::where('id', $fee[0]->std_id)->get();
        $class = ClgClass::where('id', $std_id[0]->class)->get();
        $clg_std_fees = DB::select("select clg_student_outstandings.voucher_no,clg_student_outstandings.balance_amount,clg_student_outstandings.std_id,clg_student_outstandings.total_outstanding,clg_fee_structures.name,clg_student_outstandings.month

from clg_student_outstandings inner join clg_fee_structures on

clg_student_outstandings.fee_head_id = clg_fee_structures.id where clg_student_outstandings.voucher_no = '" . $request->voucher_no . "'");

        $pv_no = $clg_std_fees[0]->voucher_no;
        if (isset($clg_std_fees[0]->month)) {
            $f_month = $clg_std_fees[0]->month;
        } else {
            $f_month = '----';
        }

        PDF::reset();
        PDF::SetAuthor('HAMDARD UNIVERSITY');
        PDF::SetTitle(' College Student Voucher');
        PDF::SetSubject('Employee Profile');
        PDF::SetKeywords('TCPDF, PDF, example, test, guide');
        PDF::setPrintHeader(false);
        PDF::setPrintFooter(false);
        PDF::SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);
        PDF::SetAutoPageBreak(FALSE, PDF_MARGIN_BOTTOM);
        // set image scale factor
        PDF::setImageScale(PDF_IMAGE_SCALE_RATIO);
        // set font
        PDF::AddPage();
        PDF::SetFont('helvetica', 'B', 10);
        PDF::Text(55, 2, "Bank Copy");

        $logo = public_path("/assets/images/clg.png");

        PDF::Image($logo, 2, 3, 17, 15, 'PNG', '', 'T', false, 0, '', false, false, 0, false, false, false);
        $bMargin = PDF::getBreakMargin();
        $dates = date('Y-m-d', strtotime($fee[0]->created_at));
        $auto_page_break = PDF::getAutoPageBreak();
        PDF::SetAutoPageBreak(false, 0);
        PDF::SetAutoPageBreak($auto_page_break, $bMargin);
        PDF::setPageMark();
        PDF::SetFont('helvetica', 'B', 8);
        PDF::Text(15, 7, "HAMDARD INTERMEDIATE COLLEGE");
        PDF::SetFont('helvetica', '', 8);
        PDF::Text(16, 10, "HAMDARD UNIVERSITY");
        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(4, 18, "Acc title :  ");
        PDF::Text(4, 24, "Acc# : ");
        PDF::Text(4, 33, "PV No : ");
        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(18, 43, "Issued Date : " . date('Y-m-d', strtotime($fee[0]->created_at)));
        PDF::Text(18, 48, "Due Date     : " . date('Y-m-d', strtotime('+30 days')));
        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(18, 18, 'Hamdard University Karachi');
        PDF::Text(18, 24, '01310102804485');
        PDF::Text(18, 28, '(Meezan Bank)');
        PDF::Text(18, 33, '' . $pv_no);
        PDF::SetFont('helvetica', 'R', 9);
        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(4, 54, "Narration :  ");
        PDF::Text(4, 58, "Month : ");
        PDF::Text(4, 62, "Class : ");
        PDF::Text(4, 67, "Gr-No : ");
        PDF::Text(4, 72, "Name  : ");
        PDF::SetFont('helvetica', 'B', 9);

        if ($fee[0]->narration == null) {
            PDF::Text(18, 54, ' -- ');
        } else {
            PDF::Text(18, 54, ' ' . $fee[0]->narration);
        }

        PDF::Text(18, 58, ' ' . $f_month);
        PDF::SetFont('helvetica', 'R', 9);

        PDF::Text(18, 62, ' ' . $class[0]->class);
        PDF::Text(18, 67, ' ' . $std_id[0]->gr_no);
        PDF::Text(18, 72, ' ' . $std_id[0]->name);
        $designation = '';
        $designationN = '';
        $designation = '<table border="1" cellpadding="3">
    <tr style="font-size: 10px;">
     <td><strong>Description</strong></td>
      <td><strong>Amount</strong></td>
      </tr>';
        $i = 0;
        $test = 0;
        foreach ($clg_std_fees as $od) {
            $test += $od->total_outstanding;
            $designation .= '<tr style="font-size: 10px;">
                        <td>' . $od->name . '</td>
                        <td>' . $od->total_outstanding . '</td>
                    </tr>';
            $i++;
        }

        $designation .= "<tr><th style='font-weight:bold;font-size:12px' colspan='8' align='center'>Total Amount</th>
<th style='font-weight:bold;font-size:12px' colspan='8' align='center'>$test</th></tr>";

        $designation .= "<tr><th style='font-weight:bold;font-size:12px' colspan='8' align='center'>Remaning Amount</th>
<th style='font-weight:bold;font-size:12px' colspan='8' align='center'> " . $clg_std_fees[0]->balance_amount . " </th></tr>";
        $designation .= '</table>';

        PDF::writeHTMLCell(75, 75, 4, 78, $designation, 0, 0, 0, true, '', true);

        $style7 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));

        PDF::line(5, 139, 28, 139, $style7);

        $style8 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
        PDF::line(70, 139, 46, 139, $style8);
        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(5, 141, "Cashier's  Sign  ");
        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(45, 141, "Depositor's  Sign ");
        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(5, 155, "Comment Box__________________ ");
        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(5, 165, "By AI Department ");
        $style7 = array('width' => 0.1, 'cap' => 'butt', 'join' => 'miter', 'dash' => 3, 'color' => array(0, 0, 0));
        PDF::line(81, 0, 81, 209, $style7);
        PDF::SetFont('helvetica', 'B', 10);
        PDF::Text(130, 2, "Office Copy");

        $logo = public_path("/assets/images/clg.png");

        PDF::Image($logo, 81, 4, 17, 15, 'PNG', '', 'T', false, 0, '', false, false, 0, false, false, false);
        $bMargin = PDF::getBreakMargin();
        $auto_page_break = PDF::getAutoPageBreak();
        PDF::SetAutoPageBreak(false, 0);

        PDF::SetAutoPageBreak($auto_page_break, $bMargin);
        PDF::setPageMark();
        PDF::SetFont('helvetica', 'B', 8);
        PDF::Text(93, 7, "HAMDARD INTERMEDIATE COLLEGE");
        PDF::SetFont('helvetica', '', 8);

        PDF::Text(95, 10, "HAMDARD UNIVERSITY");

        PDF::SetFont('helvetica', 'R', 9);

        PDF::Text(83, 18, "Acc title :  ");

        PDF::Text(83, 24, "Acc# : ");

        PDF::Text(83, 33, "PV No : ");

        PDF::SetFont('helvetica', 'R', 9);

        PDF::Text(95, 43, "Issued Date : " . date('Y-m-d', strtotime($fee[0]->created_at)));

        PDF::Text(95, 48, "Due Date     : " . date('Y-m-d', strtotime('+30 days')));

        PDF::SetFont('helvetica', 'R', 9);

        PDF::Text(95, 18, 'Hamdard University Karachi');

        PDF::Text(95, 24, '01310102804485');

        PDF::Text(95, 28, '(Meezan Bank)');

        //    PDF::Text(94, 40, "Due Date : ");

        PDF::Text(95, 33, '' . $pv_no);

        PDF::SetFont('helvetica', 'R', 9);

        PDF::SetFont('helvetica', 'R', 9);

        PDF::Text(83, 54, "Narration : ");

        PDF::Text(83, 58, "Month : ");

        PDF::Text(83, 62, "Class : ");

        PDF::Text(83, 67, "Gr-No : ");

        PDF::Text(83, 72, "Name  : ");

        PDF::SetFont('helvetica', 'B', 9);

        if ($fee[0]->narration == null) {

            PDF::Text(97, 54, ' -- ');
        } else {

            PDF::Text(95, 54, '  ' . $fee[0]->narration);
        }

        PDF::Text(95, 58, ' ' . $f_month);
        PDF::SetFont('helvetica', 'R', 9);

        PDF::Text(95, 62, '' . $class[0]->class);

        PDF::Text(95, 67, '' . $std_id[0]->gr_no);

        PDF::Text(95, 72, '' . $std_id[0]->name);

        $designation = '';

        $designationN = '';

        $designation = '<table border="1" cellpadding="3">


<tr style="font-size: 10px;">

<td><strong>Description</strong></td>

<td><strong>Amount</strong></td>


</tr>';

        $i = 0;

        foreach ($clg_std_fees as $od) {

            $designation .= '<tr style="font-size: 10px;">

                        <td>' . $od->name . '</td>

                        <td>' . $od->total_outstanding . '</td>

                    </tr>';

            $i++;
        }

        $designation .= "<tr><th style='font-weight:bold;font-size:12px' colspan='8' align='center'>Total Amount</th>

<th style='font-weight:bold;font-size:12px' colspan='8' align='center'>$test</th></tr>";

        $designation .= "<tr><th style='font-weight:bold;font-size:12px' colspan='8' align='center'>Remaning Amount</th>

<th style='font-weight:bold;font-size:12px' colspan='8' align='center'> " . $clg_std_fees[0]->balance_amount . " </th></tr>";

        $designation .= '</table>';

        PDF::writeHTMLCell(75, 75, 83, 78, $designation, 0, 0, 0, true, '', true);

        $style9 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));

        PDF::line(84, 139, 106, 139, $style9);

        $style10 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));

        PDF::line(152, 139, 130, 139, $style10);

        PDF::SetFont('helvetica', 'R', 9);

        PDF::Text(83, 141, "Cashier's  Sign  ");

        PDF::SetFont('helvetica', 'R', 9);

        PDF::Text(129, 141, "Depositor's  Sign ");

        PDF::SetFont('helvetica', 'R', 9);

        PDF::Text(83, 155, "Comment Box__________________ ");

        PDF::SetFont('helvetica', 'R', 9);

        PDF::Text(83, 165, "By AI Department ");

        $style7 = array('width' => 0.1, 'cap' => 'butt', 'join' => 'miter', 'dash' => 3, 'color' => array(0, 0, 0));

        PDF::line(160, 0, 160, 209, $style7);

        // ****************100099***********************************************

        // ***************************************************************

        PDF::SetFont('helvetica', 'B', 10);

        PDF::Text(205, 2, "Student File ");

        $logo = public_path("/assets/images/clg.png");


        PDF::Image($logo, 159, 4, 15, 15, 'JPG', '', 'T', false, 0, '', false, false, 0, false, false, false);

        // get the current page break margin

        $bMargin = PDF::getBreakMargin();

        $auto_page_break = PDF::getAutoPageBreak();

        PDF::SetAutoPageBreak(false, 0);

        PDF::SetAutoPageBreak($auto_page_break, $bMargin);

        PDF::setPageMark();

        PDF::SetFont('helvetica', 'B', 8);

        PDF::Text(170, 7, "HAMDARD INTERMEDIATE COLLEGE");

        //

        // PDF::setCellHeightRatio(0.1);

        PDF::SetFont('helvetica', '', 8);

        PDF::Text(171, 10, "HAMDARD UNIVERSITY");

        PDF::SetFont('helvetica', 'R', 9);

        PDF::Text(163, 18, "Acc title :  ");

        PDF::Text(163, 24, "Acc# : ");

        PDF::Text(163, 33, "PV No : ");

        PDF::SetFont('helvetica', 'R', 9);

        PDF::Text(175, 43, "Issued Date : " . date('Y-m-d', strtotime($fee[0]->created_at)));

        //    PDF::Text(18, 40, "Due Date : ");

        PDF::Text(175, 48, "Due Date     : " . date('Y-m-d', strtotime('+30 days')));

        PDF::SetFont('helvetica', 'R', 9);

        PDF::Text(175, 18, 'Hamdard University Karachi');

        PDF::Text(175, 24, '01310102804485');

        PDF::Text(175, 28, '(Meezan Bank)');

        //    PDF::Text(172, 40, "Due Date : ");

        PDF::Text(175, 33, '' . $pv_no);

        PDF::SetFont('helvetica', 'R', 9);

        //    PDF::Text(163, 52, "Payment Method : ");

        PDF::SetFont('helvetica', 'R', 9);

        PDF::Text(163, 54, "Narration : ");

        PDF::Text(163, 58, "Month : ");

        PDF::Text(163, 62, "Class : ");

        PDF::Text(163, 67, "Gr-No : ");

        PDF::Text(163, 72, "Name  : ");

        PDF::SetFont('helvetica', 'B', 9);

        if ($fee[0]->narration == null) {

            PDF::Text(177, 54, ' -- ');
        } else {

            PDF::Text(175, 54, '  ' . $fee[0]->narration);
        }

        PDF::Text(175, 58, ' ' . $f_month);

        PDF::SetFont('helvetica', 'R', 9);

        PDF::Text(175, 62, '' . $class[0]->class);

        PDF::Text(175, 67, '' . $std_id[0]->gr_no);

        PDF::Text(175, 72, '' . $std_id[0]->name);

        $designation = '';

        $designationN = '';

        $designation = '<table border="1" cellpadding="3">


<tr style="font-size: 10px;">

<td><strong>Description</strong></td>

<td><strong>Amount</strong></td>

</tr>';

        $i = 0;

        foreach ($clg_std_fees as $od) {

            $designation .= '<tr style="font-size: 10px;">

                        <td>' . $od->name . '</td>

                        <td>' . $od->total_outstanding . '</td>



                    </tr>';

            $i++;
        }

        $designation .= "<tr><th style='font-weight:bold;font-size:12px' colspan='8' align='center'>Total Amount</th>

<th style='font-weight:bold;font-size:12px' colspan='8' align='center'>$test</th></tr>";

        //        foreach( $clg_std_fees as $od ) {

        if ($clg_std_fees[0]->balance_amount == 0) {

            $designation .= "<tr class='d-none' ><th style='font-weight:bold;font-size:12px' colspan='8' align='center' class='d-none'>Remaning Amount</th>

<th style='font-weight:bold;font-size:12px' colspan='8' align='center' class='d-none'> " . $clg_std_fees[0]->balance_amount . "</th></tr>";
        } else {

            $designation .= "<tr><th style='font-weight:bold;font-size:12px' colspan='8' align='center'>Remaning Amount</th>

<th style='font-weight:bold;font-size:12px' colspan='8' align='center' > " . $clg_std_fees[0]->balance_amount . "</th></tr>";
        }

        $designation .= '</table>';

        PDF::writeHTMLCell(65, 55, 163, 78, $designation, 0, 0, 0, true, '', true);

        $style22 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));

        PDF::line(180, 139, 162, 139, $style22);

        $style27 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));

        PDF::line(225, 139, 200, 139, $style27);

        PDF::SetFont('helvetica', 'R', 9);

        PDF::Text(163, 141, "Cashier's  Sign  ");

        PDF::SetFont('helvetica', 'R', 9);

        PDF::Text(200, 141, "Depositor's  Sign ");

        PDF::SetFont('helvetica', 'R', 9);

        PDF::Text(163, 155, "Comment Box__________________ ");

        PDF::SetFont('helvetica', 'R', 9);

        PDF::Text(163, 165, "By AI Department ");

        $style7 = array('width' => 0.1, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));

        // ***************************************************************

        // ***************************************************************

        PDF::SetFont('helvetica', 'B', 10);

        PDF::Text(272, 2, "Student Copy");

        $logo = public_path("/assets/images/clg.png");

        PDF::Image($logo, 228, 4, 15, 15, 'JPG', '', 'T', false, 0, '', false, false, 0, false, false, false);

        // get the current page break margin

        $bMargin = PDF::getBreakMargin();

        $auto_page_break = PDF::getAutoPageBreak();

        PDF::SetAutoPageBreak(false, 0);

        PDF::SetAutoPageBreak($auto_page_break, $bMargin);

        PDF::setPageMark();

        PDF::SetFont('helvetica', 'B', 8);

        PDF::Text(239, 7, "HAMDARD INTERMEDIAIE COLLEGE");

        //

        // PDF::setCellHeightRatio(0.1);

        PDF::SetFont('helvetica', '', 8);

        PDF::Text(240, 10, "HAMDARD UNIVERSITY");

        PDF::SetFont('helvetica', 'R', 9);

        PDF::Text(232, 18, "Acc title :  ");

        PDF::Text(232, 24, "Acc# : ");

        PDF::Text(232, 33, "PV No : ");

        PDF::SetFont('helvetica', 'R', 9);

        PDF::Text(245, 43, "Issued Date : " . date('Y-m-d', strtotime($fee[0]->created_at)));

        //    PDF::Text(18, 40, "Due Date : ");

        PDF::Text(245, 48, "Due Date     : " . date('Y-m-d', strtotime('+30 days')));

        PDF::SetFont('helvetica', 'R', 9);

        PDF::Text(245, 18, 'Hamdard University Karachi');

        PDF::Text(245, 24, '01310102804485');

        PDF::Text(245, 28, '(Meezan Bank)');

        //    PDF::Text(238, 40, "Due Date : ");

        PDF::Text(245, 33, '' . $pv_no);

        PDF::SetFont('helvetica', 'R', 9);

        //    PDF::Text(232, 52, "Payment Method : ");

        PDF::SetFont('helvetica', 'R', 9);

        PDF::Text(232, 54, "Narration : ");

        PDF::Text(232, 58, "Month : ");

        PDF::Text(232, 62, "Class : ");

        PDF::Text(232, 67, "Gr-No : ");

        PDF::Text(232, 72, "Name  : ");

        PDF::SetFont('helvetica', 'B', 9);

        if ($fee[0]->narration == null) {

            PDF::Text(246, 54, ' -- ');
        } else {

            PDF::Text(245, 54, '  ' . $fee[0]->narration);
        }

        PDF::Text(245, 58, '' . $f_month);

        PDF::SetFont('helvetica', 'R', 9);

        PDF::Text(245, 62, '' . $class[0]->class);

        PDF::Text(245, 67, '' . $std_id[0]->gr_no);

        PDF::Text(245, 72, '' . $std_id[0]->name);

        $designation = '';

        $designationN = '';

        $designation = '<table border="1" cellpadding="3">


<tr style="font-size: 10px;">

<td><strong>Description</strong></td>

<td><strong>Amount</strong></td>

</tr>';

        $i = 0;

        foreach ($clg_std_fees as $od) {

            $designation .= '<tr style="font-size: 10px;">

                        <td>' . $od->name . '</td>

                        <td>' . $od->total_outstanding . '</td>

                    </tr>';
            $i++;
        }

        //        dd($clg_std_fees[0]->balance);

        $designation .= "<tr><th style='font-weight:bold;font-size:12px' colspan='8' align='center'>Total Amount</th>

<th style='font-weight:bold;font-size:12px' colspan='8' align='center'>$test</th></tr>";

        $designation .= "<tr><th style='font-weight:bold;font-size:12px' colspan='8' align='center'>Remaning Amount</th>

<th style='font-weight:bold;font-size:12px' colspan='8' align='center'> " . $clg_std_fees[0]->balance_amount . " </th></tr>";

        $designation .= '</table>';

        PDF::writeHTMLCell(65, 55, 232, 78, $designation, 0, 0, 0, true, '', true);

        $style28 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));

        PDF::line(233, 139, 255, 139, $style28);

        $style16 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));

        PDF::line(270, 139, 295, 139, $style16);

        PDF::SetFont('helvetica', 'R', 9);

        PDF::Text(232, 141, "Cashier's  Sign  ");

        PDF::SetFont('helvetica', 'R', 9);

        PDF::Text(270, 141, "Depositor's  Sign ");

        PDF::SetFont('helvetica', 'R', 9);

        PDF::Text(232, 155, "Comment Box__________________ ");

        PDF::SetFont('helvetica', 'R', 9);

        PDF::Text(232, 165, "By AI Department ");

        $style7 = array('width' => 0.1, 'cap' => 'butt', 'join' => 'miter', 'dash' => 3, 'color' => array(0, 0, 0));

        PDF::line(229, 0, 229, 209, $style7);

        // ***************************************************************

        PDF::Output('College Student.pdf', 'I');
    }

    public function  printPdf($id)
    {
        $fee = ClgStudentFee::find(base64_decode($id));
        print_r($fee);
    }

    public function getStudentProgramWise(Request $request)
    {
        // Get the search value from the request
        $classes = ClgClass::all();
        $programs = ClgProgram::all();
        $searchclass = $request->input('searchemp');
        $searchprogram = $request->input('searchprogram');
        Session::forget('class');
        Session::put('class', $searchclass);
        // Search in the title and body columns from the posts table
        $students = ClgStudent::where('class', $searchclass)->where('program_id', $searchprogram)->get();

        $fees = ClgFeeStructure::all();
        $std_types = ClgStdType::with('student')->get();
        return view('college_dashboard.clg_student_fee.clg_std_fee_create', ['fees' => $fees, 'students' => $students, 'classes' => $classes, 'programs' => $programs, 'searchedprogram' => $searchprogram, 'searchedclass' => $searchclass]);
    }
}
