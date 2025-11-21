<?php

namespace App\Http\Controllers\ProcurementUser;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\WarehouseAddProduct;
use App\Models\WebWarehouseAddProductStock;
use App\Models\WebWarehouseIndentRequestItem;
use App\Models\WEBWAREHOUSEINDENTREQUEST;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use PDF;

class ProcurementUserController extends Controller
{
    public function indentList()
    {
        $indent_requests = WEBWAREHOUSEINDENTREQUEST::with(['items', 'employee', 'department'])
            ->where("WEB_WAREHOUSE_INDENT_REQUESTS.emp_id", "=", Auth::id())
            ->leftJoin('EMPLOYEES', 'EMPLOYEES.EMP_ID', '=', 'WEB_WAREHOUSE_INDENT_REQUESTS.APPROVED_BY')
            ->orderBy('ind_date')
            ->select('WEB_WAREHOUSE_INDENT_REQUESTS.*', 'EMPLOYEES.EMP_ID as AP_EMP_ID', 'EMPLOYEES.EMP_NAME as AP_EMP_NAME')
            ->get();
        //        echo '<pre>';
        //        dd($indent_requests);
        //        exit;
        return view('procurement.procurementuser.indent_list')->with(['indent_requests' => $indent_requests]);
    }

    public function indentFormView()
    {
        $products = DB::select("SELECT * FROM WAREHOUSE_ADD_PRODUCTS");
        //        $products = DB::select("SELECT wp.*, wpc.PRODUCT_ID as wp_id FROM WEB_WAREHOUSE_INDENT_ASSIGNED_QUOTAS wpc  LEFT JOIN  WAREHOUSE_ADD_PRODUCTS wp ON wp.ID = wpc.PRODUCT_ID");
        //dd($products);
        $user = Auth::user();
        //        dd($user->emp_id);
        $employees = DB::table('employees')->where('EMP_STATUS', 'Active')->where('emp_id', '=', $user->emp_id)->get();
        $departments = DB::table('DEPARTMENTS')->where("department_id", "=", $employees[0]->department_id)->get();
        //         $employees = DB::table('employees')->where('EMP_STATUS', 'Active')->get();
        //        $departments = DB::table('DEPARTMENTS')->get();

        $d1 = strval(date('Y-M-01'));
        $d2 = date('Y-M-t');

        // $issued_qty = WebWarehouseIndentRequestItem::where('ind_date', '>=', $d1)
        //     ->leftjoin('WEB_WAREHOUSE_INDENT_ASSIGNED_QUOTAS', 'WEB_WAREHOUSE_INDENT_ASSIGNED_QUOTAS.PRODUCT_ID', '=', '')
        //     ->where('ind_date', '<=', $d2)
        //     ->where('dept_id', '=', $departments[0]->department_id)
        //     ->where('product_id', '=', 42)
        //     ->get();

        $quota = DB::table('WEB_WAREHOUSE_INDENT_ASSIGNED_QUOTAS')
            ->leftJoin('WAREHOUSE_ADD_PRODUCTS', 'WAREHOUSE_ADD_PRODUCTS.PRODUCT_CODE', '=', 'WEB_WAREHOUSE_INDENT_ASSIGNED_QUOTAS.PRODUCT_ID')
            ->where('DEPT_ID', $employees[0]->department_id)->get();

        // $d1 = strval(date('Y-M-01'));
        //            // $d2= date('Y-M-t');
        //            // // dd($quota);
        //
        //
        //            // foreach($quota as $key=>$item) {
        //            //     // dd($item->allowed_qty);
        //            // $issued_qty = WebWarehouseIndentRequestItem::where('ind_date', '>=', $d1)
        //            // ->where('ind_date', '<=', $d2)
        //            // ->where('dept_id', '=', $departments[0]->department_id)
        //            // ->where('product_id', '=', $item->product_id)
        //            // ->sum('issued_qty');
        //            // $obj[] = $issued_qty;
        //            // $remain = $item->allowed_qty - $issued_qty;
        //            // // dd($remain);
        //            // }
        //            // $d = $obj ;
        //            // $element = array('key1'=>'value1');
        //
        //            // dd($remain);
        //            // exit;
        //    //    dd($obj);

        return view('procurement.procurementuser.indent_form')->with(['products' => $products, 'employees' => $employees, 'departments' => $departments, 'quota' => $quota]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'department_id' => 'required|string|max:255',
            'emp_id' => 'required',
        ]);
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        } else {

            $input = $request->all();
            $mydate = date('Y-m-d');
            $sequence = DB::getSequence();
            //            dd($sequence);
            $insert_request = DB::insert("insert into WEB_WAREHOUSE_INDENT_REQUESTS (ID,EMP_ID,DEPT_ID,EMP_NAME,IND_DATE,STAGE,STATUS)
                            values(WEB_WAREHOUSE_INDENT_REQUEST_NO.NEXTVAL,'" . $request->emp_id . "','" . $request->department_id . "','man', TO_DATE('" . $mydate . "', 'YYYY-MM-DD HH24:MI:SS'),'Working','InProccess')");

            if ($insert_request) {
                $lastInsertId = $sequence->lastInsertId('WEB_WAREHOUSE_INDENT_REQUEST_NO');

                //                $insert_request = DB::insert("insert into WEB_WAREHOUSE_INDENT_REQUESTS_LOG (ID,EMP_ID,INDENT_ID,STATUS)
                //                            values(WEB_WAREHOUSE_INDENT_REQUEST_NO.NEXTVAL,'" . $request->emp_id . "','" . $lastInsertId . "', 'Pending')");

                $indent_request = WEBWAREHOUSEINDENTREQUEST::find($lastInsertId);
                $is_complete = 0; //completed flag
                $items_count = count($input['indent_req_details']); //items count
                foreach ($input['indent_req_details'] as $req_details_item) {

                    $get_lst_rec = DB::table('WEB_WAREHOUSE_INDENT_PURCHASE_ITEMS')->latest()->first();

                    $get_lst_rec === null ? $get_lst_rec = 1 : $get_lst_rec->id++;
                    //                    dd($get_lst_rec->id);

                    if ($req_details_item['product_code'] === null) {
                        $values = array(
                            'ID' => $get_lst_rec->id,
                            'INDENT_ID' => $lastInsertId,
                            'PRODUCT_NAME' => $req_details_item['product_id'],
                            'PRODUCT_DESCRIPTION' => '',
                            'R_QTY' => $req_details_item['qty'],
                            'P_QTY' => '',
                            'STATUS' => 'working',
                            'spe cs' => $req_details_item['specs'],
                            'other_details' => $req_details_item['other_details'],
                            'CREATED_AT' => Carbon::now(),
                            'UPDATED_AT' => Carbon::now(),
                            'EMP_ID' => $input['emp_id'],
                        );
                        DB::table('WEB_WAREHOUSE_INDENT_PURCHASE_ITEMS')->insert($values);
                    } else {
                        $insert_request_item = DB::insert("INSERT INTO WEB_WAREHOUSE_INDENT_REQUEST_ITEMS
                        (EMP_ID, DEPT_ID, EMP_NAME, IND_DATE, INDENT_ID, PRODUCT_ID, PRODUCT_CODE, QTY, REMAINING_QTY, STATUS, ISSUED_QTY, specs, other_details)
                        VALUES (" . $input['emp_id'] . "," . $input['department_id'] . ", 'man', TO_DATE('" . $mydate . "', 'YYYY-MM-DD HH24:MI:SS'), " . $lastInsertId . ", " . $req_details_item['product_id'] . ", " . $req_details_item['product_code'] . "," . $req_details_item['qty'] . "," . $req_details_item['qty'] . ", 'working'," . 0 . ",'" . $req_details_item['specs'] . "','" . $req_details_item['other_details'] . "')");
                    }
                }

                if ($items_count != $is_complete && $is_complete != 0) { /*InProccess */
                    $indent_request->status = "InProccess";
                    $indent_request->stage = "Partial";
                } elseif ($items_count == $is_complete) {  /*Completed */
                    $indent_request->status = "Completed";
                    $indent_request->stage = "Dispatched";
                } else if ($is_complete == 0) {   /*Pending */
                    $indent_request->status = "Pending";
                    $indent_request->stage = "Pending";
                }

                $indent_request->save();

                return redirect()->route('indent-list-user')->with('success', 'Indent Created successfully');
            }
        }
    }

    public function printPdf(Request $request, $id)
    {
        $input = $request->all();
        $indent_requests = WebWarehouseIndentRequest::with(['employee', 'items', 'department', 'items.product'])->where('id', $id)->first();

        // set document information
        PDF::SetAuthor('Ibrahim Soomro');
        PDF::SetTitle('Cash Payment Voucher');
        PDF::SetSubject('Cash Payment Voucher');

        PDF::SetMargins(10, 8, 10);
        PDF::SetHeaderMargin(2);
        PDF::SetFooterMargin(2);
        PDF::SetFont('helvetica', 'B', 10);
        PDF::AddPage();
        PDF::SetFillColor(255, 255, 255);
        PDF::SetTextColor(0, 0, 0);
        PDF::SetFont('helvetica', 'B', 20);
        PDF::Cell(0, 8, "Hamdard University Karachi", 0, false, 'C', 1, '', 0, false, 'M', 'M');
        PDF::Ln(8);
        PDF::SetFont('helvetica', 'B', 14);
        PDF::Cell(0, 4, "Recquisition Slip", 0, false, 'C', 0, '', 0, false, 'M', 'M');
        PDF::SetFont('helvetica', '', 11);
        PDF::Ln(10);
        PDF::Cell(67, 7, 'Faculty / Department:' . $indent_requests->department->department_name, 0, false, 'L', 0, '', 0, false, 'M', 'M');
        PDF::Cell(120, 7, "IND-NO : " . $indent_requests->id, 0, false, 'R', 0, '', 0, false, 'M', 'M');
        PDF::Ln(7);
        PDF::Cell(15, 7, 'Date:', 0, false, 'L', 0, '', 0, false, 'M', 'M');
        PDF::Cell(80, 7, $indent_requests->ind_date, 0, false, 'L', 0, '', 0, false, 'M', 'M');
        PDF::Cell(95, 7, "Employee : " . $indent_requests->employee->emp_name, 0, false, 'R', 0, '', 0, false, 'M', 'M');
        PDF::Ln(10);
        PDF::SetFont('helvetica', '', 9);
        PDF::Cell(10, 7, 'S No', 1, false, 'C', 0, '', 0, false, 'M', 'M');
        PDF::Cell(60, 7, 'Item With Specification', 1, false, 'C', 1, '', 0, false, 'M', 'M');
        PDF::Cell(20, 7, 'QTY', 1, false, 'C', 1, '', 0, false, 'M', 'M');
        PDF::Cell(20, 7, 'Issued', 1, false, 'C', 1, '', 0, false, 'M', 'M');
        PDF::Cell(20, 7, 'Rate', 1, false, 'C', 1, '', 0, false, 'M', 'M');
        PDF::Cell(30, 7, 'Amount', 1, false, 'C', 1, '', 0, false, 'M', 'M');
        PDF::Cell(30, 7, 'Budget Position', 1, false, 'C', 1, '', 0, false, 'M', 'M');
        $sr = 0;
        PDF::Ln(0);
        $NetAmount = 0;
        PDF::SetFont('helvetica', '', 10);

        foreach ($indent_requests->items as $key => $item) {
            PDF::Ln(7);
            PDF::Cell(10, 7, $item->id, 1, false, 'L', 0, '', 0, false, 'M', 'M');
            PDF::Cell(60, 7, ucfirst($item->product->product_name), 1, false, 'L', 0, '', 0, false, 'M', 'M');
            PDF::Cell(20, 7, $item->qty, 1, false, 'C', 0, '', 0, false, 'M', 'M');
            PDF::Cell(20, 7, $item->issued_qty, 1, false, 'C', 0, '', 0, false, 'M', 'M');
            PDF::Cell(20, 7, "", 1, false, 'L', 0, '', 0, false, 'M', 'M');
            PDF::Cell(30, 7, "", 1, false, 'L', 0, '', 0, false, 'M', 'M');
            PDF::Cell(30, 7, "", 1, false, 'L', 0, '', 0, false, 'M', 'M');
        }
        PDF::Ln(7);
        PDF::Cell(10, 7, "", 0, false, 'L', 0, '', 0, false, 'M', 'M');
        PDF::Cell(60, 7, "", 0, false, 'L', 0, '', 0, false, 'M', 'M');
        PDF::Cell(20, 7, "", 0, false, 'C', 0, '', 0, false, 'M', 'M');
        PDF::Cell(20, 7, "", 0, false, 'C', 0, '', 0, false, 'M', 'M');
        PDF::Cell(20, 7, "Total", 0, false, 'C', 0, '', 0, false, 'M', 'M');
        PDF::Cell(30, 7, "", 1, false, 'L', 0, '', 0, false, 'M', 'M');
        PDF::Cell(30, 7, "", 0, false, 'L', 0, '', 0, false, 'M', 'M');


        PDF::Ln(7);
        PDF::Cell(70, 7, '', 0, false, 'R', 0, '', 0, false, 'M', 'M');
        //        PDF::Cell(90, 7, 'Current Balance', 1, false, 'R', 0, '', 0, false, 'M', 'M');
        //        PDF::Cell(30, 7, 122, 1, false, 'R', 0, '', 0, false, 'M', 'M');


        PDF::SetFont('helvetica', '', 10);
        PDF::Ln(10);
        PDF::Cell(5, 7, '', 0, false, 'L', 0, '', 0, false, 'M', 'M');
        PDF::Cell(50, 7, "", 'B', false, 'L', 0, '', 0, false, 'M', 'M');
        PDF::Cell(15, 7, '', 0, false, 'L', 0, '', 0, false, 'M', 'M');
        PDF::Cell(50, 7, "", 'B', false, 'L', 0, '', 0, false, 'M', 'M');
        PDF::Cell(15, 7, '', 0, false, 'L', 0, '', 0, false, 'M', 'M');
        PDF::Cell(50, 7, "", 'B', false, 'L', 0, '', 0, false, 'M', 'M');
        PDF::Ln(10);
        PDF::Cell(20, 7, '', 0, false, 'L', 0, '', 0, false, 'M', 'M');
        PDF::Cell(15, 7, 'Signature: ', 0, false, 'L', 0, '', 0, false, 'M', 'M');
        PDF::Cell(34, 7, '', 0, false, 'L', 0, '', 0, false, 'M', 'M');
        PDF::Cell(15, 7, 'Recipient Signature: ', 0, false, 'L', 0, '', 0, false, 'M', 'M');
        PDF::Cell(50, 7, '', 0, false, 'L', 0, '', 0, false, 'M', 'M');
        PDF::Cell(15, 7, 'Store Manager: ', 0, false, 'L', 0, '', 0, false, 'M', 'M');
        PDF::Ln(10);
        PDF::Cell(20, 7, '', 0, false, 'L', 0, '', 0, false, 'M', 'M');
        PDF::Cell(20, 7, 'Dean / Director / Principal /HOD: ', 0, false, 'C', 0, '', 0, false, 'M', 'M');
        PDF::Cell(29, 7, '', 0, false, 'L', 0, '', 0, false, 'M', 'M');
        PDF::Cell(10, 7, 'Name _____________________ ', 0, false, 'L', 0, '', 0, false, 'M', 'M');
        PDF::Ln(10);
        PDF::Cell(20, 7, '', 0, false, 'L', 0, '', 0, false, 'M', 'M');
        PDF::Cell(20, 7, '(Vested With Financial Powers) ', 0, false, 'C', 0, '', 0, false, 'M', 'M');
        PDF::Cell(29, 7, '', 0, false, 'L', 0, '', 0, false, 'M', 'M');
        PDF::Cell(10, 7, 'Designation ________________ ', 0, false, 'L', 0, '', 0, false, 'M', 'M');


        //        PDF::SetFillColor(255,255,255);
        //        PDF::ln(10);
        //        PDF::Cell(20, 7, 'Remarks : ', 0, false, 'L', 0, '', 0, false, 'M', 'M');
        //        PDF::MultiCell(160, 15, "Asd", 1, 'L', 1, 0, '', '', true, 0, false, true, 40, 'T');
        //Close and output PDF document
        PDF::Output('Opening Contribution Slip:' . date('YmdHis') . '.pdf', 'I');
    }

    public function Number2Words($number)
    {
        $hyphen = '-';
        $conjunction = ' And ';
        $separator = '  ';
        $negative = 'negative ';
        $decimal = ' point ';
        $dictionary = array(
            0 => 'Zero',
            1 => 'One',
            2 => 'Two',
            3 => 'Three',
            4 => 'Four',
            5 => 'Five',
            6 => 'Six',
            7 => 'Seven',
            8 => 'Eight',
            9 => 'Nine',
            10 => 'Ten',
            11 => 'Eleven',
            12 => 'Twelve',
            13 => 'Thirteen',
            14 => 'Fourteen',
            15 => 'Fifteen',
            16 => 'Sixteen',
            17 => 'Seventeen',
            18 => 'Eighteen',
            19 => 'Nineteen',
            20 => 'Twenty',
            30 => 'Thirty',
            40 => 'Fourty',
            50 => 'Fifty',
            60 => 'Sixty',
            70 => 'Seventy',
            80 => 'Eighty',
            90 => 'Ninety',
            100 => 'Hundred',
            1000 => 'Thousand',
            1000000 => 'Million',
            1000000000 => 'Billion',
            1000000000000 => 'Trillion',
            1000000000000000 => 'Quadrillion',
            1000000000000000000 => 'Quintillion'
        );

        if (!is_numeric($number)) {
            return false;
        }

        if (($number >= 0 && (int)$number < 0) || (int)$number < 0 - PHP_INT_MAX) {
            // overflow
            trigger_error(
                'convert_number_to_words only accepts numbers between -' . PHP_INT_MAX . ' and ' . PHP_INT_MAX,
                E_USER_WARNING
            );
            return false;
        }

        if ($number < 0) {
            return $negative . $this->Number2Words(abs($number));
        }

        $string = $fraction = null;

        if (strpos($number, '.') !== false) {
            list($number, $fraction) = explode('.', $number);
        }

        switch (true) {
            case $number < 21:
                $string = $dictionary[$number];
                break;
            case $number < 100:
                $tens = ((int)($number / 10)) * 10;
                $units = $number % 10;
                $string = $dictionary[$tens];
                if ($units) {
                    $string .= $hyphen . $dictionary[$units];
                }
                break;
            case $number < 1000:
                $hundreds = $number / 100;
                $remainder = $number % 100;
                $string = $dictionary[$hundreds] . ' ' . $dictionary[100];
                if ($remainder) {
                    $string .= $conjunction . $this->Number2Words($remainder);
                }
                break;
            default:
                $baseUnit = pow(1000, floor(log($number, 1000)));
                $numBaseUnits = (int)($number / $baseUnit);
                $remainder = $number % $baseUnit;
                $string = $this->Number2Words($numBaseUnits) . ' ' . $dictionary[$baseUnit];
                if ($remainder) {
                    $string .= $remainder < 100 ? $conjunction : $separator;
                    $string .= $this->Number2Words($remainder);
                }
                break;
        }

        if (null !== $fraction && is_numeric($fraction)) {
            $string .= $decimal;
            $words = array();
            foreach (str_split((string)$fraction) as $number) {
                $words[] = $dictionary[$number];
            }
            $string .= implode(' ', $words);
        }

        return $string;
    }

    public function getAssignedQuota($dept_id)
    {
        $quota = DB::table('WEB_WAREHOUSE_INDENT_ASSIGNED_QUOTAS')
            ->leftJoin('WAREHOUSE_ADD_PRODUCTS', 'WAREHOUSE_ADD_PRODUCTS.PRODUCT_CODE', '=', 'WEB_WAREHOUSE_INDENT_ASSIGNED_QUOTAS.PRODUCT_ID')
            ->where('DEPT_ID', $dept_id)->get();
        return json_encode($quota);
    }
}
