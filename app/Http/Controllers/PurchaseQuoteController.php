<?php

namespace App\Http\Controllers;

use App\Imports\ActiveTaxPayerListFBRIncomeTaxImport;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use Validator;
use App\Helpers\EmailHelper;
use Log;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Schema;
class PurchaseQuoteController extends Controller
{
    //
    function purchase_dashboard()
    {
        $data_institutes = DB::table('financial_advice')
        ->join('financial_advice_detail', 'financial_advice_detail.fa_id', '=', 'financial_advice.id')
        ->select(
            'financial_advice_detail.project_id as label', // Institute ID as label
            DB::raw('SUM(financial_advice_detail.qty * financial_advice_detail.qty_price) as y') // Total spend
        )
        ->groupBy('financial_advice_detail.project_id')
        ->get();
        // dd($data_institutes);

          $data_group_items = DB::table('financial_advice')
        ->join('financial_advice_detail', 'financial_advice_detail.fa_id', '=', 'financial_advice.id')
        ->join('acc_items', 'acc_items.item_code', '=', 'financial_advice_detail.item_code')
        ->join('acc_group_of_items', 'acc_group_of_items.group_of_item_code', '=', 'acc_items.group_of_item_code')
        ->select(
            'acc_group_of_items.group_of_item as label',
            DB::raw('SUM(financial_advice_detail.qty * financial_advice_detail.qty_price) as y')
        )
        ->groupBy('acc_group_of_items.group_of_item')
        ->get();


        $data_vendor = DB::table('financial_advice')
        ->join('acc_vendor_profile','acc_vendor_profile.id','=','financial_advice.vendor_id')
        ->join('financial_advice_detail', 'financial_advice_detail.fa_id', '=', 'financial_advice.id')
        ->select(
            'acc_vendor_profile.vendor_company_name as label', // Institute ID as label
            DB::raw('SUM(financial_advice_detail.qty * financial_advice_detail.qty_price) as y') // Total spend
        )
        ->groupBy('acc_vendor_profile.vendor_company_name')
        ->get();
        $data_group_items = $data_group_items->map(function ($item) {
            // Generate random RGB values for shades of green transitioning to black
            $red = mt_rand(0, 30); // Low red component (dark shades, close to black)
            $green = mt_rand(30, 150); // Moderate to light green component (transitioning from dark to light)
            $blue = mt_rand(0, 30); // Low blue component (dark shades)

            // Convert RGB values to a hex color
            $color = sprintf('#%02X%02X%02X', $red, $green, $blue);

            return [
                'label' => $item->label,
                'y' => (float) $item->y, // Store as raw number
                'y_formatted' => number_format((float) $item->y, 0, '.', ','), // Formatted value for display
                'color' => $color // Dark green to black color
            ];
        });

        $lastSixMonthsSpending = DB::table('financial_advice')
        ->join('financial_advice_detail', 'financial_advice_detail.fa_id', '=', 'financial_advice.id')
        ->select(
            DB::raw("TO_CHAR(financial_advice.created_at, 'YYYY-MM') as month"), // Format Year-Month
            DB::raw('SUM(financial_advice_detail.qty * financial_advice_detail.qty_price) as total_spending')
        )
        ->where('financial_advice.created_at', '>=', Carbon::now()->subMonths(6)) // Filter last 6 months
        ->groupBy(DB::raw("TO_CHAR(financial_advice.created_at, 'YYYY-MM')")) // Group by formatted date
        ->orderBy('month', 'asc')
        ->get();

    // Calculate total amount for all institutes
    $totalAmount = $data_institutes->sum('y');

    // Convert spend to percentages
    // $data_institutes = $data_institutes->map(function ($item) use ($totalAmount) {
    //     $item->y = round(($item->y / $totalAmount) * 100, 2); // Calculate percentage
    //     return $item;
    // });

    // return view('chart', ['dataPoints' => $data_institutes]);

       return view('accounts.finance.purchase_management_system.dashboard.index',compact('data_institutes','data_group_items','data_vendor','lastSixMonthsSpending'));
    }

    public function rfqVendor(Request $request)
    {
        try {
            $rfq = DB::table('request_for_quotation as rfq')
                ->join('acc_companies as ac', 'ac.company_code', '=', 'rfq.company_code')
                ->select('*')
                ->orderBy('rfq.rfq_no', 'desc')
                ->get();

            // $rfqv_no = DB::table('request_for_quotation_by_vendor')->max('rfqv_no');
            // $rfqv_no = $rfqv_no + 1;

            $companies = DB::table('acc_companies')->select('*')->get();
            // dd($companies);
            $glaccounts = DB::table('acc_gl_accounts')->where('status', 'Active')->get();
            return view('accounts.finance.purchase_management_system.request_for_quotation_vendor', compact('rfq', 'companies', 'glaccounts'));
        } catch (\Exception $e) {
            return response()->json('exception/error');
        }

    }

    public function rfqVendorDelete($id, $rfq)
    {
        // dd($id);

        $check_po = DB::table('purchase_order_items')->where('rfq_no', $rfq)->first();
        $check_cs = DB::table('purchase_comparative_statement')->where('rfq_no', $rfq)->first();
        if(isset(  $check_cs))
        {
            $status = DB::table('signing_form')->where('form_type','cs')->where('form_no',$check_cs->cs_no)->first();

        }
        //  dd( $check_cs );
        if (isset($check_po)) {
            return response()->json([
                'status' => false,
                'msg' => 'Cannot delete purchase order of this rfq is already created'
            ]);
        }
        else if(isset($status->status ) && $status->status == 'approved')
        {
            return response()->json([
                'status' => false,
                'msg' => 'Cannot delete you director approved this quotation in comparative'
            ]);
        }
         else {
            try {
                DB::beginTransaction();

                $check = DB::table('accounts_log')->insert([
                    'ID' => DB::table('accounts_log')->max('id') + 1,
                    'action_by' => auth()->user()->emp_id,
                    'type' => 'rfqv',
                    'no' => $id,
                    'created_at' => date('y-m-d'),
                    'updated_at' => date('y-m-d'),
                    'action' => 'delete',

                ]);

                $check = DB::table('request_for_quotation_by_vendor')->where('rfqv_no', $id)->where('rfq_no', $rfq)->delete();
                // dd($check);
                DB::commit();

                return response()->json([
                    'status' => true,
                    'msg' => 'Delete rfqv no ' . $id . ' of rfq no ' . $rfq . ' successfully '
                ]);


            } catch (\Exception $e) {
                DB::rollBack();
                $error = [
                    'message' => 'Unexpected Exception'
                ];

                return response()->json([
                    'status' => false,
                    'message' => $e->getMessage()
                ]);
            }
        }


    }

    public function RequestQuotationDetail(Request $request)
    {
        try {
            $rfq = DB::table('request_for_quotation')->where('rfq_no', $request->rfq_no)->get();
            $aggregatedItems = [];
            $check = DB::table('purchase_order_items')->where('rfq_no', $request->rfq_no)->get();
            // dd(count($check));
            if (count($check) > 0) {
                return response()->json([
                    'status' => false,
                    'message' => 'You cannot fetch Quotation because Purchase Order is  created'
                ]);
            }
            foreach ($rfq as $item) {
                $items = DB::table('request_for_quotation_item')->where('rfq_id', $item->id)->get();
                $item->items = $items;
                foreach ($items as $rfqItem) {
                    $itemName = DB::table('acc_items')->where('item_code',$rfqItem->item_code)->pluck('item')->first();
                    $itemCode = $rfqItem->item_code;
                    $unit = DB::table('acc_items')->where('item_code', $itemCode)->pluck('measurement_of_unit_code')->first();
                    $requiredQty = (float) $rfqItem->required_qty;

                    if (isset($aggregatedItems[$itemCode])) {
                        // If item already exists in the aggregated array, add its quantity
                        $aggregatedItems[$itemCode]['quantity'] += $requiredQty;
                    } else {
                        // If item doesn't exist, initialize its quantity
                        $aggregatedItems[$itemCode] = [
                            'item_code' => $itemCode,
                            'item_name' => $itemName,
                            'quantity' => $requiredQty,
                            'unit' => $unit
                        ];
                    }
                }


            }
            //    array_values($aggregatedItems);
            // dd($aggregatedItems);
            return response()->json([
                'status' => true,
                'items' => $aggregatedItems,
                'data' => $rfq[0]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'unexcepted exception'

            ]);
        }
    }

    public function submitVendorQuotation(Request $request)
    {
        //    dd($request->all());
        $status = '';
        $message = '';
        $rules = [
            "check_assign_vendor" => 'required',
            "p_terms" => 'required',

            'items.*.unit_price' => 'required',
            'file' => 'required',

        ];

        $messages = [
            'check_assign_vendor.required' => 'Please Select Vendor.',
            'items.*.unit_price.required' => 'Please add unit price.',
            'file.required' => 'Document is required ',
        ];


        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            //    dd($validator->errors());
            return response()->json([
                'status' => false,
                'message' => $validator->errors()->first()
            ]);
        }

        $check = DB::table('request_for_quotation_by_vendor')
            ->where('rfq_no', $request->input('rfq_no'))
            ->where('vendor_id', $request->check_assign_vendor)
            ->first();

        // dd($check);
        if (isset($check)) {
            return response()->json([
                'status' => false,
                'message' => 'Quotation for this vendor is already created'
            ]);
        }

        // dd(1);
        $userprofile = $request->session()->get('userinfo');

        if ($request->has('submit_type')) {
            if ($request->submit_type === 'save') {
                $status = 'Active';
                $message = 'Saved';
            } elseif ($request->submit_type === 'save_as_draft') {
                $status = 'Draft';
                $message = 'Saved as Draft';
            }
        }

        if ($request->hasFile('file')) {
            $file = $request->file('file');

            $ext = $file->getClientOriginalExtension();
            $filename = time() . '.' . $ext;
            // dd($filename);

            $file->move(public_path() . '/vendor/quotations/', $filename);
        }
        $formData = [
            'request_date' => $request->input('date') ? Carbon::parse($request->input('date'))->format('Y-m-d') : null,
            'rfqv_no' => $request->input('rfqv_no') ?: null,
            'rfq_no' => $request->input('rfq_no') ?: null,
            'company_code' => $request->input('check_assign_company') ?: null,
            'gl_acc_code' => $request->input('check_assign_gl') ?: null,
            'vendor_id' => $request->input('check_assign_vendor') ?: null,
            'discount' => $request->input('special_discount') ?: null,
            'before_total_amount' => $request->input('total_amount_vendor') ?: null,
            'total_amount' => $request->input('total_amount_vendor1') ?: null,
            'status' => 'Active',
            'vendor_file' => $filename,
            'created_by' => $userprofile->emp_id,
            'created_at' => date('Y-m-d'),
            'updated_at' => date('Y-m-d'),
            'payment_terms' => $request->p_terms,


        ];

        if ($request->submit_type !== 'save_as_draft') {
            $formData['rfq_no'] = $request->input('rfq_no') ?: '';
        }

        try {
            DB::beginTransaction();

            if ($request->has('items') && is_array($request->items)) {

                $insertedId = DB::table('request_for_quotation_by_vendor')->insertGetId($formData);
                array_values($request->items);
                foreach ($request->items as $index => $row) {
                    // DB::table('request_for_quotation')->where('rfq_no', $request->rfq_no)->update([
                    //     'status' => 'Inactive'
                    // ]);
                    $id = DB::table('request_for_quotation_by_vendor_items')->max('id');
                    $id = $id + 1;

                    $tableData = [
                        'id' => $id,
                        'rfqv_id' => $insertedId,
                        'item_code' => $row['items_code'],
                        'brand' => $row['brand'],
                        'required_qty' => $row['required_qty'],
                        'unit_price' => $row['unit_price'],
                        'total_price' => $row['total_price'],
                        'before_unit_price' => $row['before_unit_price'],
                        'sst' => $row['sst'],
                        'before_total_price' => $row['before_total_price'],
                        'item_specification' => $row['item_specification'],
                        'delivery_location' => $row['delivery_location'],
                    ];
                    // dd(  $tableData);
                    $insertedtableData = DB::table('request_for_quotation_by_vendor_items')->insert($tableData);
                    if (!$insertedtableData) {
                        throw new \Exception('Failed to insert row ' . ($index + 1));
                    }
                }
            }

            DB::commit();
            return response()->json([
                'status' => true,
                'message' => 'Quote Submitted by Vendor'
            ]);
        } catch (\Exception $e) {
            report($e);
            DB::rollBack();
            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ]);
        }
    }

    public function VendorQuotationPrint($id)
    {
        $rfqv = DB::table('request_for_quotation_by_vendor as rfqv')
            ->select('rfqv.*', 'i.vendor_company_name', 'c.company_name', )
            ->where('rfqv.id', $id)
            ->join('acc_vendor_profile as i', 'i.id', 'rfqv.vendor_id')
            ->join('acc_companies as c', 'c.company_code', 'rfqv.company_code')
            ->get();
        // dd($rfqv);
        foreach ($rfqv as $key => $item) {
            $items = DB::table('request_for_quotation_by_vendor_items as rfqvi')
                ->join('acc_items as ai', 'ai.item_code', 'rfqvi.item_code')
                ->select('rfqvi.*', 'ai.*')
                ->where('rfqvi.rfqv_id', $item->id)
                ->get();

            // Convert the $items collection to an array and assign it to a new property
            $rfqv[$key]->items = $items->toArray();

        }
        //    dd($rfqv);
        $rfqv[0]->emp_id = $rfqv[0]->created_by;
        $rfqv[0]->emp_name = DB::table('employees')->where('emp_id', $rfqv[0]->emp_id)->pluck('emp_name')->first();

        $data = [
            'rfqv' => $rfqv[0]
        ];

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('accounts.finance.templates.request_for_quotation_by_vendor', $data)->setPaper('a4', 'landscape');

        return $pdf->stream('RFQV.pdf');
    }

    public function ComparativeStatement()
    {
        try {
            $rfq = DB::table('request_for_quotation as rfq')
                ->select('*')
                ->where('rfq.status', 'Active')

                ->orderBy('rfq.rfq_no', 'desc')
                ->get();

            return view('accounts.finance.purchase_management_system.comparative_statement', compact('rfq'));
        } catch (\Exception $e) {
            return response()->json('exception/error');
        }
    }


    public function ComparativeStatementDetail(Request $request)
    {
        // dd($request->all());

        $validVendors = DB::table('request_for_quotation_by_vendor_items as rfqvi')
            // ->join('request_for_quotation_by_vendor' . 'request_for_quotation_by_vendor.rfqv_no', '=', 'rfqvi.rfqv_id')
            ->select('rfqvi.rfqv_id')
            // ->where('rfqvi.rfq_no', $request->rfq_no)
            ->groupBy('rfqvi.rfqv_id')
            ->havingRaw('MIN(rfqvi.unit_price) > -1');
        $no_of_col = DB::table('request_for_quotation_by_vendor as rfqv')
            ->joinSub($validVendors, 'valid_vendors', function ($join) {
                $join->on('rfqv.id', '=', 'valid_vendors.rfqv_id');
            })
            ->join('acc_vendor_profile', 'acc_vendor_profile.id', '=', 'rfqv.vendor_id')
            ->where('rfqv.rfq_no', $request->rfq_no)
            ->select('rfqv.*', 'acc_vendor_profile.vendor_company_name')
            ->orderBy('rfqv.total_amount', 'asc')
            ->distinct()
            ->take($request->no_of_vendor)
            ->get();


        foreach ($no_of_col as $item) {
            $company_name = DB::table('acc_companies')->where('company_code', $item->company_code)->pluck('company_name')->first();
            $gl_acc = DB::table('acc_gl_accounts')->where('gl_acc_code', $item->gl_acc_code)->pluck('gl_acc')->first();
            $item->company_name = $company_name;
            $item->gl_acc = $gl_acc;
        }

        //    dd($no_of_col );
        if (count($no_of_col) <= 0) {

            return response()->json([
                'status' => false,
                'message' => 'Vendor didnot submit any quotation again this RFQ'
            ]);
        }
        $no_of_rows = DB::table('request_for_quotation_item as rfqi')
            ->leftJoin('acc_institute ai', 'ai.institute_code', '=', 'rfqi.institute_id')
            ->leftJoin('acc_items ais', 'ais.item_code', '=', 'rfqi.item_code')
            ->leftJoin('acc_department ad', 'ad.department_code', '=', 'rfqi.department_id')
            ->leftJoin('request_for_quotation as rfq', 'rfq.id', '=', 'rfqi.rfq_id')
            ->where('rfq.rfq_no', $request->rfq_no)
            ->select('rfqi.*', 'ai.institute_name', 'ad.department_name', 'ai.project_name', 'ais.measurement_of_unit_code')
            ->get();
        // dd($no_of_rows);
        $prices = [];
        foreach ($no_of_col as $key => $item) {

            foreach ($no_of_rows as $index => $value) {
                $price = DB::table('request_for_quotation_by_vendor_items as rfqvi')
                    ->join('request_for_quotation_by_vendor as rfqv', 'rfqv.id', '=', 'rfqvi.rfqv_id')
                    ->where('rfqvi.item_code', $value->item_code)
                    ->where('rfqv.rfq_no', $request->rfq_no)
                    ->where('rfqv.vendor_id', $item->vendor_id)
                    ->pluck('unit_price')
                    ->first();

                // Ensure unit_price is an array and store the prices
                if (!isset($value->unit_price)) {
                    $value->unit_price = [];
                }
                $value->unit_price[] = ['vendor_id' => $item->vendor_id, 'price' => $price, 'color' => null, 'status' => 'rejected', 'checked' => ''];
            }
        }

        // Determine the lowest price for each item and set the color
        foreach ($no_of_rows as $index => $value) {
            $prices = array_column($value->unit_price, 'price');
            $filteredPrices = array_filter($prices, function ($value) {
                return $value != 0;
            });

            // Find the minimum value from the filtered array
            $lowestPrice = !empty($filteredPrices) ? min($filteredPrices) : null;
            // dd($lowestPrice);

            foreach ($value->unit_price as &$priceEntry) {
                if ($priceEntry['price'] == $lowestPrice) {
                    $priceEntry['color'] = '#9ef99e';
                    $priceEntry['status'] = 'approved';
                    $priceEntry['checked'] = 'Checked';

                }
            }
            unset($priceEntry); // Unset reference to avoid bugs
        }

        // dd($no_of_col);

        return response()->json([
            'status' => true,
            'col' => $no_of_col,
            'row' => $no_of_rows
        ]);



    }

    public function ComparativeStatementStore(Request $request)
    {
        // dd($request->all());

        // try {
        if ($request->compare_type == 'lowest_total') {

            DB::beginTransaction();
            $id_ven = DB::table('purchase_comparative_statement_vendors')->max('id');

            $curent_time = date("Y-m-d");
            $userprofile = $request->session()->get('userinfo');
            $count1 = 0;
            foreach ($request->check_status as $item) {
                if ($item == 'approved') {
                    $count1++;
                }
            }
            if ($count1 <= 0) {
                return response()->json([
                    'status' => false,
                    'message' => 'atleast one vendor should approve'
                ]);
            } else {

                $comparative_statement = [
                    'id' => $request->cs_no,
                    'cs_no' => $request->cs_no,
                    'rfq_no' => $request->rfq_no,
                    'description' => $request->description,
                    'no_of_vendors' => $request->no_of_vendors,
                    'gl_acc_code' => $request->expense_code,
                    'payment_term' => $request->p_terms,

                    'company_code' => $request->company_code,
                    'compare_type' => $request->compare_type,
                    'created_by' => $userprofile->emp_id,
                    'created_at' => $curent_time,
                    'updated_at' => $curent_time,
                ];

                $id = DB::table('purchase_comparative_statement')->insertGetId($comparative_statement);
                for ($j = 0; $j < count($request->vendor); $j++) {

                    for ($i = 0; $i < count($request->item_code); $i++) {
                        $id_ven = $id_ven + 1;

                        if (floatval($request->total_qty[$i]) > 0) {
                            $unit_price = $request->total_price[$i][$j] / $request->total_qty[$i];
                        } else {
                            $unit_price = 0;
                        }
                        // dd($request->department[$i]);
                              if(!isset($request->department[$i]) || $request->department[$i] =='null' )
                              {
                                return response()->json([
                                    'status' => false,
                                    'message' => 'Department is not select by user please check the indent'
                                ]);
                              }
                        $comparative_statement_vendors = [
                            'id' => $id_ven,
                            'cs_id' => $id,
                            'department_id' => $request->department[$i],
                            'item_code' => $request->item_code[$i],
                            'vendor_id' => $request->vendor[$j],
                            'rejected_qty' => $request->rejected_qty[$i],
                            'required_qty' => $request->required_qty[$i],
                            'rfqv_id' => $request->rfqv[$j],
                            'total_qty' => $request->total_qty[$i],
                            'all_total' => $request->all_total[$j],
                            'total' => $request->total[$j],
                            'unit_price' => $unit_price,
                            'discount' => $request->discount[$j],
                            'cs_status' => $request->check_status[$j],
                            'created_at' => $curent_time,
                            'updated_at' => $curent_time
                        ];
                        DB::table('purchase_comparative_statement_vendors')->insert($comparative_statement_vendors);


                    }
                }
                // dd($comparative_statement_vendors);
                $csNo = DB::table('purchase_comparative_statement')->max('cs_no') + 1;




                // dd($signingAssignments);

                $preparerEmpId = Auth::user()->emp_id;
                if (isset($preparerEmpId)) {
                    EmailHelper::sendCsEmail($preparerEmpId, $csNo, 1);
                }
                $max = DB::table('signing')->where('form_type', 'cs')->max('step');
                $id = DB::table('signing_form')->max('id');
                for ($i = 0; $i < $max; $i++) {
                    DB::table('signing_form')->insert(
                        [
                            'id' => $id + $i + 1,
                            'form_type' => 'cs',
                            'form_no' => $request->cs_no,
                            'step' => $i + 1,
                            'status' => $i == 0 ? 'pending' : 'wait',
                            'created_at' => date('Y-m-d'),
                            'updated_at' => date('Y-m-d'),
                        ]
                    );
                }

                DB::commit();
                return response()->json([
                    'status' => true,
                    'message' => 'Succesfully Comparative Statement Created'
                ]);
            }

        } else if ($request->compare_type == 'item_wise') {
            // dd($request->all());
            // dd($request->select_status_child);
            // dd(1);

            $approvedCount = 0;

            // Loop through the main array and count "approved" values
            foreach ($request->select_status_child as $row) {
                // Count how many "approved" are in this row
                $approvedCount += count(array_filter($row, function ($value) {
                    return $value === "approved";
                }));
            }

            if ($approvedCount > count($request->item_code)) {
                return response()->json([
                    'status' => false,
                    'message' => 'You have selected single item by two vendor'
                ]);
            }
            // dd( $approvedCount);
            DB::beginTransaction();
            $id_ven = DB::table('purchase_comparative_statement_vendors')->max('id');
            $curent_time = date("Y-m-d");
            $userprofile = $request->session()->get('userinfo');
            $count1 = 0;
            $comparative_statement = [
                'id' => $request->cs_no,
                'cs_no' => $request->cs_no,
                'rfq_no' => $request->rfq_no,
                'description' => $request->description,
                'no_of_vendors' => $request->no_of_vendors,
                'gl_acc_code' => $request->expense_code,
                'company_code' => $request->company_code,
                'compare_type' => $request->compare_type,
                'created_by' => $userprofile->emp_id,
                'created_at' => $curent_time,
                'updated_at' => $curent_time,
            ];
            $id = DB::table('purchase_comparative_statement')->insertGetId($comparative_statement);

            for ($j = 0; $j < count($request->vendor); $j++) {

                for ($i = 0; $i < count($request->item_code); $i++) {
                    $id_ven = $id_ven + 1;
                    if ($request->select_status_child[$i][$j] == 'approved') {
                        if (floatval($request->total_qty[$i]) > 0) {
                            $unit_price = $request->total_price[$i][$j] / $request->total_qty[$i];
                        } else {
                            $unit_price = 0;
                        }
                    } else {
                        $unit_price = 0; // Or another default value if needed
                    }
                    // dd( $request->total_price[$i][$j]);
                    $comparative_statement_vendors = [
                        'id' => $id_ven,
                        'cs_id' => $id,
                        'department_id' => $request->department[$i],
                        'item_code' => $request->item_code[$i],
                        'vendor_id' => $request->vendor[$j],
                        'rejected_qty' => $request->rejected_qty[$i],
                        'required_qty' => $request->required_qty[$i],
                        'total_qty' => $request->total_qty[$i],
                        'rfqv_id' => $request->rfqv[$j],
                        'all_total' => $request->all_total[$j],
                        'total' => $request->total[$j],
                        'unit_price' => $unit_price,
                        'discount' => $request->discount[$j],
                        'cs_status' => $request->select_status_child[$i][$j],
                        'created_at' => $curent_time,
                        'updated_at' => $curent_time
                    ];
                    // dd($comparative_statement_vendors);
                    DB::table('purchase_comparative_statement_vendors')->insert($comparative_statement_vendors);



                }


            }
            $max = DB::table('signing')->where('form_type', 'cs')->max('step');
            $id = DB::table('signing_form')->max('id');
            for ($i = 0; $i < $max; $i++) {
                DB::table('signing_form')->insert(
                    [
                        'id' => $id + $i + 1,
                        'form_type' => 'cs',
                        'form_no' => $request->cs_no,
                        'step' => $i + 1,
                        'status' => $i == 0 ? 'pending' : 'wait',
                        'created_at' => date('Y-m-d'),
                        'updated_at' => date('Y-m-d'),

                    ]
                );
            }
            DB::commit();
            return response()->json([
                'status' => true,
                'message' => 'Succesfully Comparative Statement Created'
            ]);

        }

    }
    //     } catch (\Exception $e) {
    //         DB::rollBack();
    //         $error = [
    //             'message' => 'Unexpected Exception'
    //         ];

    //         return response()->json([
    //             'status' => false,
    //             'message' => $e->getMessage()
    //         ]);
    //     }
    // }

    public function ComparativeStatementPrint($id)
    {
        // dd(1);
        $cs = DB::table('purchase_comparative_statement')
            ->where('cs_no', $id)->first();
        $datetime = Carbon::parse($cs->created_at);

        // Format the Carbon instance to extract the date part
        $cs_sign_6 = DB::table('signing_form')
        ->where('form_type','cs')
        ->where('form_no',$id)
        ->where('step',6)->first();
        $heading = 0;
        if($cs_sign_6->status == 'approved')
        {
            $heading = 1;
        }

        $date = $datetime->toDateString();
        $cs->time = $date;
        if ($cs->compare_type == 'lowest_total') {

            $vendors = DB::table('purchase_comparative_statement_vendors')
                ->where('cs_id', $cs->id)
                ->select('vendor_id', 'cs_status')
                ->orderBy('cs_status', 'asc')
                ->groupBy('vendor_id', 'cs_status')
                ->get();

            foreach ($vendors as $index => $item) {
                $company = DB::table('acc_vendor_profile')->where('id', $item->vendor_id)->select('vendor_company_name','ntn_number','owner_cnic_number','sst_number')->first();
                $item->vendor_company_name = $company->vendor_company_name;
                $item->ntn_number = $company->ntn_number;
                $item->owner_cnic_number = $company->owner_cnic_number;
                $item->sst_number = $company->sst_number;
                $rfqv_id = DB::table('purchase_comparative_statement_vendors')
                ->where('vendor_id',$item->vendor_id)
                ->where('cs_id',$id)
                ->pluck('rfqv_id')
                ->first();
                $item->payment_terms = DB::table('request_for_quotation_by_vendor')->where('rfqv_no',$rfqv_id)
                ->where('rfq_no',$cs->rfq_no)->pluck('payment_terms')->first();
            }


            //    dd($cs);
            $col = $vendors;
            $rows = [];

            // $cs_row = DB::table('purchase_comparative_statement_vendors as pcs_vendors')
            //     ->join('purchase_comparative_statement as pcs', 'pcs.CS_NO', '=', 'pcs_vendors.CS_ID')
            //     ->join('request_for_quotation as rfq', 'pcs.RFQ_NO', '=', 'rfq.RFQ_NO')
            //     ->join('request_for_quotation_item as rfq_item', 'rfq_item.RFQ_ID', '=', 'rfq.ID')
            //     ->where('pcs_vendors.CS_ID', $cs->id)
            //     ->where('pcs_vendors.CS_STATUS', 'approved')


            //     ->orderBy('rfq_item.ITEM_CODE', 'asc')
            //     ->select(
            //         'pcs_vendors.CS_ID',  // selecting only the necessary columns
            //         'pcs_vendors.CS_STATUS',
            //         'pcs_vendors.rejected_qty',
            //         'pcs_vendors.vendor_id',
            //         'pcs.CS_NO',
            //         'rfq.RFQ_NO',
            //         'rfq_item.ITEM_CODE', // fully qualified column names
            //         'rfq_item.BRAND',
            //         'rfq_item.ITEM_SPECIFICATION',
            //         'rfq_item.department_id',
            //         'rfq_item.required_qty'
            //     )
            //     ->distinct()
            //     ->get();
            $cs_id = $cs->id; // Assuming $cs is an object and has an id property
        // dd($cs->rfq_no);
    //     SELECT DISTINCT
    //     rfq.rfq_no,
    //     rfq_item.item_code,
    //     rfq_item.department_id,
    //     rfq_item.item_specification,
    //     rfq_item.brand,    rfq_item.required_qty,

    //     pcs_vendors.cs_id,
    //     pcs_vendors.cs_status,
    //     pcs_vendors.discount,

    //     pcs_vendors.rejected_qty -- Include the rejected_qty field
    // FROM
    //     request_for_quotation rfq
    // LEFT JOIN
    //     request_for_quotation_item rfq_item
    //     ON rfq_item.rfq_id = rfq.id
    // LEFT JOIN
    //     purchase_comparative_statement pcs
    //     ON pcs.rfq_no = rfq.rfq_no
    // LEFT JOIN
    //     purchase_comparative_statement_vendors pcs_vendors
    //     ON pcs_vendors.cs_id = pcs.cs_no
    //     AND pcs_vendors.item_code = rfq_item.item_code -- Ensure item_code matches
    //     AND pcs_vendors.department_id = rfq_item.department_id -- Ensure department_id matches
    // WHERE
    //     pcs_vendors.cs_id = ?
    //     AND pcs_vendors.cs_status = 'approved'
        $cs_row = DB::select("
        SELECT
            rfq.rfq_no,
            rfq_item.item_code,
            rfq_item.department_id,
            rfq_item.item_specification,
            rfq_item.brand,
            rfq_item.required_qty
        FROM
            request_for_quotation rfq
        LEFT JOIN
            request_for_quotation_item rfq_item
            ON rfq_item.rfq_id = rfq.id
        WHERE
            rfq.rfq_no = ?
    ", [$cs->rfq_no]);

    // dd($cs_row);


            // foreach ($cs_row as $key => $value) {


            //     $value->item_specification = DB::table('request_for_quotation_item')
            //         ->where('rfq_id', $value->rfq_id)
            //         ->where('department_id', $value->department_id)
            //         ->where('item_code', $value->item_code)->pluck('item_specification')->first();
            //     $value->brand = DB::table('request_for_quotation_item')
            //         ->where('rfq_id', $value->rfq_id)
            //         ->where('department_id', $value->department_id)
            //         ->where('item_code', $value->item_code)->pluck('brand')->first();
            //     $value->department_id = DB::table('request_for_quotation_item')
            //         ->where('rfq_id', $value->rfq_id)
            //         // ->where('department_id', $value->department_id)
            //         ->where('item_code', $value->item_code)->pluck('department_id')->first();

            // }
            // dd($cs_row);

            $key = 0;
            $id_repeat = 0;
            //  dd($cs_row);
            foreach ($cs_row as $count => $item) {
                // dd($item);

                // dd(  $id);
                $rfqv = DB::table('request_for_quotation_by_vendor')
                    ->join('request_for_quotation_by_vendor_items', 'request_for_quotation_by_vendor_items.rfqv_id', '=', 'request_for_quotation_by_vendor.id')
                    ->join('request_for_quotation', 'request_for_quotation.rfq_no', '=', 'request_for_quotation_by_vendor.rfq_no')
                    ->join('request_for_quotation_item', 'request_for_quotation_item.rfq_id', '=', 'request_for_quotation.id')
                    ->where('request_for_quotation_by_vendor.rfq_no', $cs->rfq_no)
                    // ->where('request_for_quotation_by_vendor.vendor_id', $item->vendor_id)
                    // ->where('request_for_quotation_by_vendor.rfqv_no', $item->rfqv_id)
                    ->where('request_for_quotation_item.department_id', $item->department_id)
                    ->where('request_for_quotation_by_vendor_items.item_code', $item->item_code)
                    ->orderBy('request_for_quotation_item.item_code', 'asc')

                    ->first();
                // dd($rfqv);

                // $brand = DB::table('request_for_quotation')
                //     ->join('request_for_quotation_item', 'request_for_quotation_item.rfq_id', '=', 'request_for_quotation.id')
                //     // ->where('department_id',$item->department_id)
                //     ->where('request_for_quotation_item.id', $id + $key)
                //     ->orWhere('item_code', $item->item_code)
                //     ->where('request_for_quotation_item.department_id', $item->department_id)
                //     ->where('rfq_no', $cs->rfq_no)
                //     ->first();
                $rjt = DB::table('purchase_comparative_statement_vendors')
                ->where('cs_id',$cs_id)
                ->where('item_code',$item->item_code)
                ->where('id','!=', $id_repeat)
                ->where('department_id',$item->department_id)
                ->select('rejected_qty','id')
                ->first();

                if($item->required_qty - ((int)$rjt->rejected_qty) == 0)
                {
                    $id_repeat = $rjt->id;

                }
                if($item->required_qty - ((int)$rjt->rejected_qty) != 0)
                {

                $rows[$key]['sno'] = $key + 1;
                // $rows[$key]['vendor_id'] = $item->vendor_id;
                $rows[$key]['rfq_no'] = $cs->rfq_no;
                $rows[$key]['faculty'] = DB::table('acc_department')->where('department_code', $item->department_id)->pluck('faculty_code')->first();
                $rows[$key]['department'] = DB::table('acc_department')->where('department_code', $item->department_id)->pluck('department_name')->first();
                $rows[$key]['item_code'] = $item->item_code;
                $rows[$key]['item_name'] = DB::table('acc_items')->where('item_code', $item->item_code)->pluck('item')->first();
                $rows[$key]['brand'] = isset($item->brand) ? $item->brand : null;
                $rows[$key]['unit'] = DB::table('acc_items')->where('item_code', $item->item_code)->pluck('measurement_of_unit_code')->first();
                $rows[$key]['rejected_qty'] = $rjt->rejected_qty;
                $rows[$key]['required_qty'] = $item->required_qty;
                $rows[$key]['total_qty'] = $item->required_qty - ((int)$rjt->rejected_qty);
                $rows[$key]['item_specification'] = isset($item->item_specification) ? $item->item_specification : null;


                //    $rows[$key]['all_total'] = $rfqv->all_total;

            //  dd(56798);

                foreach ($vendors as $new => $value) {
                //   dd($vendors);
                    $rfqv_new = $results = DB::select(
                        DB::raw('
                            SELECT *
                            FROM request_for_quotation_by_vendor
                            JOIN request_for_quotation_by_vendor_items
                            ON request_for_quotation_by_vendor_items.rfqv_id = request_for_quotation_by_vendor.id
                            WHERE request_for_quotation_by_vendor.rfq_no = :rfq_no
                            AND request_for_quotation_by_vendor.vendor_id = :vendor_id
                            AND request_for_quotation_by_vendor_items.item_code = :item_code
                        '),
                        [
                            'rfq_no' => $item->rfq_no,
                            'vendor_id' => $value->vendor_id,
                            // 'rfqv_no' => $item->rfqv_id,
                            'item_code' => $item->item_code
                        ]
                    );



                        // dd($rfqv_new );
                   $rows[$key]['discount'][$new] = isset($rfqv_new[0]->discount) ? $rfqv_new[0]->discount : 0;

                    $rows[$key]['unit_price'][$new] = $rfqv_new[0]->unit_price;
                    $rows[$key]['total'][$new] = intval($rfqv_new[0]->unit_price) * intval($rows[$key]['total_qty']);
                    // $rows[$key]['discount'][$new] = $rfqv_new->discount;
                    // $rows[$key]['discount'][$new] =isset($item->discount) ? $item->discount : 0;


                }
            }
                $key++;

            }
            $rows = array_values($rows);
            // dd($rows);f
            $cs->emp_id = $cs->created_by;
            $cs->emp_name = DB::table('employees')->where('emp_id', $cs->emp_id)->pluck('emp_name')->first();
            $uniqueSigningSteps = DB::table('signing')
                ->select('step', DB::raw('MAX(id) as id'), DB::raw('MAX(form_type) as form_type'), DB::raw('MAX(sign_name) as sign_name')) // Adjust columns as necessary
                ->where('form_type', '=', 'cs')
                ->groupBy('step')
                ->orderBy('step', 'asc')
                ->get();
            foreach ($uniqueSigningSteps as $step) {
                $status = DB::table('signing_form')
                    ->where('form_type', 'cs')
                    ->where('form_no', $cs->cs_no)
                    ->where('step', $step->step)
                    ->first();
                // dd($status );

                if ($status->status == 'pending' || $status->status == 'wait') {
                    $step->image = null;
                    $step->emp_name = null;
                    $step->status = $status->status;
                    $step->time = null;
                    $step->remarks = null;

                } else {
                    $status = DB::table('signing_form')
                        ->join('employees', 'employees.emp_id', '=', 'signing_form.sign_by')
                        // ->join('signing_image', 'signing_image.emp_id', '=', 'employees.emp_id')
                        ->where('form_type', 'cs')
                        ->where('form_no', $cs->cs_no)
                        ->where('step', $step->step)
                        ->first();
                    // dd($status);
                    // $step->image = $status->image_url ? $status->image_url : null;
                    $step->emp_name = isset($status->emp_name) ? $status->emp_name : null;
                    $step->status = isset($status->status) ? $status->status : null;
                    $step->remarks = isset($status->remarks) ? $status->remarks : null;

                    $datetime = Carbon::parse($status->updated_at);

                    // Format the Carbon instance to extract the date part
                    $date = $datetime->toDateString();

                    $step->time = isset($status->updated_at) ? $date : null;



                }
            }

            // dd($rows);
            $data = [
                'cs' => $cs,
                'col' => $col,
                'heading' => $heading,
                'rows' => $rows,
                'signing' => $uniqueSigningSteps
            ];

            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('accounts.finance.templates.comparative_statement', $data)->setPaper('a4', 'landscape');

            return $pdf->stream('cs.pdf');
        } else {
            $vendors = DB::table('purchase_comparative_statement_vendors')
                ->where('cs_id', $cs->id)
                ->select('vendor_id')
                ->orderBy('vendor_id', 'asc')
                ->groupBy('vendor_id')
                ->get();


            foreach ($vendors as $item) {
                $company = DB::table('acc_vendor_profile')->where('id', $item->vendor_id)->pluck('vendor_company_name')->first();

                $item->vendor_company_name = $company;
                $rfqv_id = DB::table('purchase_comparative_statement_vendors')
                ->where('vendor_id',$item->vendor_id)
                ->where('cs_id',$id)
                ->pluck('rfqv_id')
                ->first();
                $item->payment_terms = DB::table('request_for_quotation_by_vendor')->where('rfqv_no',$rfqv_id)
                ->where('rfq_no',$cs->rfq_no)->pluck('payment_terms')->first();
            }
            //    dd($cs);
            $col = $vendors;
            // dd($col);
            $rows = [];

            $cs_row = DB::table('purchase_comparative_statement_vendors')
                ->join('acc_items', 'acc_items.item_code', '=', 'purchase_comparative_statement_vendors.item_code')
                ->join('acc_department', 'acc_department.department_code', '=', 'purchase_comparative_statement_vendors.department_id')
                ->where('cs_id', $cs->id)
                ->orderBy('vendor_id', 'asc')
                ->where('cs_status', 'approved')
                ->get();
            //    dd($cs_row);
            $key = 0;
            // dd(1);
            foreach ($vendors as $index => $value) {
                foreach ($cs_row as $count => $item) {
                    //    dd($item);
                    $item->total_price[$count] = 0;
                    $unit_price = DB::table('purchase_comparative_statement_vendors')
                    ->where('cs_id', $item->cs_id)
                    ->where('department_id', $item->department_id)
                    ->where('item_code', $item->item_code)
                    ->orderBy('vendor_id', 'asc')
                    ->groupBy('cs_id', 'department_id', 'item_code', 'vendor_id', 'unit_price')
                    ->pluck('unit_price')
                    ->toArray();


                        // if($count == 2)
                        // {
                        //     dd($unit_price);
                        // }

                    $rfqv = DB::table('request_for_quotation_by_vendor')
                        ->join('request_for_quotation_by_vendor_items', 'request_for_quotation_by_vendor_items.rfqv_id', '=', 'request_for_quotation_by_vendor.id')
                        ->join('request_for_quotation', 'request_for_quotation.rfq_no', '=', 'request_for_quotation_by_vendor.rfq_no')
                        ->join('request_for_quotation_item', 'request_for_quotation_item.rfq_id', '=', 'request_for_quotation.id')
                        ->where('request_for_quotation_by_vendor.rfq_no', $cs->rfq_no)
                        ->where('request_for_quotation_by_vendor.vendor_id', $item->vendor_id)
                        ->where('request_for_quotation_item.department_id', $item->department_id)
                        ->where('request_for_quotation_item.required_qty', $item->required_qty)

                        ->where('request_for_quotation_item.item_code', $item->item_code)
                        ->first();


                    // dd($rfqv);
                    $item->per_item_total = $unit_price;
                    $discount = DB::table('purchase_comparative_statement_vendors')->where('vendor_id', $value->vendor_id)->where('cs_id', $item->cs_id)->pluck('discount')->first();
                    //   dd($discount);
                    $value->discount = $discount;
                    $item->institute = $rfqv->institute_id;
                    $item->item_specs = $rfqv->item_specification;
                    $item->brand = $rfqv->brand;


                    //    dd($col_row);
                }


            }
            $rows = $cs_row;
            // dd($rows);
            $cs->emp_id = $cs->created_by;
            $cs->emp_name = DB::table('employees')->where('emp_id', $cs->emp_id)->pluck('emp_name')->first();
            $uniqueSigningSteps = DB::table('signing')
                ->select('step', DB::raw('MAX(id) as id'), DB::raw('MAX(form_type) as form_type'), DB::raw('MAX(sign_name) as sign_name')) // Adjust columns as necessary
                ->where('form_type', '=', 'cs')
                ->groupBy('step')
                ->orderBy('step', 'asc')
                ->get();

            foreach ($uniqueSigningSteps as $step) {
                $status = DB::table('signing_form')
                    ->where('form_type', 'cs')
                    ->where('form_no', $cs->cs_no)
                    ->where('step', $step->step)
                    ->first();
                // dd($status );

                if ($status->status == 'pending' || $status->status == 'wait') {
                    $step->image = null;
                    $step->emp_name = null;
                    $step->status = $status->status;
                    $step->time = null;
                    $step->remarks = null;

                } else {
                    $status = DB::table('signing_form')
                        ->join('employees', 'employees.emp_id', '=', 'signing_form.sign_by')
                        // ->join('signing_image', 'signing_image.emp_id', '=', 'employees.emp_id')
                        ->where('form_type', 'cs')
                        ->where('form_no', $cs->cs_no)
                        ->where('step', $step->step)
                        ->first();
                    // $step->image = $status->image_url ? $status->image_url : null;
                    $step->emp_name = $status->emp_name ? $status->emp_name : null;
                    $step->status = $status->status ? $status->status : null;
                    $step->remarks = isset($status->remarks) ? $status->remarks : null;

                    $datetime = Carbon::parse($status->updated_at);

                    // Format the Carbon instance to extract the date part
                    $date = $datetime->toDateString();

                    $step->time = isset($status->updated_at) ? $date : null;


                }
            }
            // dd($rows);
            $data = [
                'cs' => $cs,
                'col' => $col,
                'rows' => $rows,
                'heading' => $heading,
                'signing' => $uniqueSigningSteps

            ];

            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('accounts.finance.templates.comparative_statement_item', $data)->setPaper('a4', 'landscape');

            return $pdf->stream('cs.pdf');
        }

    }

    public function ComparativeStatementApproval(Request $request)
    {
        $emp_id = Auth::user()->emp_id;
        $selectedStatuses = $request->input('search_status', ['pending']); // Default to 'pending' if no status is selected

        $results = DB::select("
            SELECT DISTINCT
                pc.*,
                emp.emp_name AS current_step_emp_name,
                sf.status AS current_step_status,
                sf.form_no,
                sf.step,
                sf.status AS current_status,
                CASE
                    WHEN sf.step > 1 THEN COALESCE(
                        (
                            SELECT emp2.emp_name
                            FROM signing_form sf2
                            JOIN signing s2 ON sf2.form_type = s2.form_type AND sf2.step = s2.step
                            JOIN signing_assign sa2 ON s2.id = sa2.signing_id
                            JOIN employees emp2 ON sa2.emp_id = emp2.emp_id
                            WHERE sf2.form_no = sf.form_no AND sf2.step = sf.step - 1 AND sf2.form_type = 'cs' AND s2.form_type = 'cs'
                            ORDER BY sf2.step DESC
                            FETCH FIRST ROW ONLY
                        ),
                        'N/A'
                    )
                    ELSE 'N/A'
                END AS previous_step_emp_name,
                CASE
                    WHEN sf.step > 1 THEN COALESCE(
                        (
                            SELECT sf2.status
                            FROM signing_form sf2
                            WHERE sf2.form_no = sf.form_no AND sf2.step = sf.step - 1
                            ORDER BY sf2.step DESC
                            FETCH FIRST ROW ONLY
                        ),
                        'N/A'
                    )
                    ELSE 'N/A'
                END AS previous_step_status
            FROM purchase_comparative_statement pc
            JOIN signing_form sf ON pc.cs_no = sf.form_no
            JOIN signing s ON sf.form_type = s.form_type AND sf.step = s.step
            JOIN signing_assign sa ON s.id = sa.signing_id
            JOIN employees emp ON sa.emp_id = emp.emp_id
            WHERE sa.emp_id = $emp_id
              AND sf.status IN ('" . implode("','", $selectedStatuses) . "')
              AND sf.form_type = 'cs'
        ");

        foreach ($results as $key => $value) {
            $string = '';
            $faculties = DB::table('request_for_quotation')
                ->join('request_for_quotation_item', 'request_for_quotation.id', '=', 'request_for_quotation_item.rfq_id')
                ->where('rfq_no', $value->rfq_no)
                ->select('request_for_quotation_item.faculty_id')
                ->groupBy('request_for_quotation_item.faculty_id')
                ->get()->toArray();

            foreach ($faculties as $key => $value1) {
                $string .= $value1->faculty_id;
                if ($key != 0) {
                    $string .= ' - ';
                }
            }
            $value->faculty = $string;
        }

        return view('accounts.finance.purchase_management_system.approval_comparative_statement', compact('results', 'selectedStatuses'));
    }


    function ComparativeStatementStepApprove($id, $step)
    {
        // dd($cs->all());
        $signing = DB::table('signing_form')->where('form_type', 'cs')->where('form_no', $id)->where('step', $step)->pluck('status')->first();
        $cs = DB::table('purchase_comparative_statement')
            ->join('acc_companies', 'acc_companies.company_code', '=', 'purchase_comparative_statement.company_code')
            ->join('acc_gl_accounts', 'acc_gl_accounts.gl_acc_code', '=', 'purchase_comparative_statement.gl_acc_code')
            ->where('cs_no', $id)
            ->first();

        if ($cs->compare_type == 'lowest_total') {

            $vendors = DB::table('purchase_comparative_statement_vendors')
                ->where('cs_id', $cs->cs_no)
                ->select('vendor_id', 'cs_status')
                ->orderBy('cs_status', 'asc')
                ->groupBy('vendor_id', 'cs_status')
                ->get();

            foreach ($vendors as $item) {
                $company = DB::table('acc_vendor_profile')->where('id', $item->vendor_id)->pluck('vendor_company_name')->first();
                $item->vendor_company_name = $company;
            }
            //    dd($cs);
            $col = $vendors;

            $rows = [];

            $cs_row = DB::select("
            select purchase_comparative_statement_vendors.* , request_for_quotation.id as rfq_id , purchase_comparative_statement.rfq_no from purchase_comparative_statement_vendors
         join purchase_comparative_statement on purchase_comparative_statement_vendors.cs_id = purchase_comparative_statement.cs_no
         join request_for_quotation on request_for_quotation.rfq_no = purchase_comparative_statement.rfq_no
         where cs_id = ? and cs_status = 'approved' and total_qty > 0
         ", [$cs->cs_no]);


                     foreach ($cs_row as $key => $value) {


                         $value->item_specification = DB::table('request_for_quotation_item')
                             ->where('rfq_id', $value->rfq_id)
                             ->where('department_id', $value->department_id)
                             ->where('item_code', $value->item_code)->pluck('item_specification')->first();
                         $value->brand = DB::table('request_for_quotation_item')
                             ->where('rfq_id', $value->rfq_id)
                             ->where('department_id', $value->department_id)
                             ->where('item_code', $value->item_code)->pluck('brand')->first();
                         $value->department_id = DB::table('request_for_quotation_item')
                             ->where('rfq_id', $value->rfq_id)
                             // ->where('department_id', $value->department_id)
                             ->where('item_code', $value->item_code)->pluck('department_id')->first();

                     }
                     // dd($cs_row);

                     $key = 0;
                     //  dd($cs_row);
                     foreach ($cs_row as $count => $item) {
                         // dd($item);

                         // dd(  $id);
                         $rfqv = DB::table('request_for_quotation_by_vendor')
                             ->join('request_for_quotation_by_vendor_items', 'request_for_quotation_by_vendor_items.rfqv_id', '=', 'request_for_quotation_by_vendor.id')
                             ->join('request_for_quotation', 'request_for_quotation.rfq_no', '=', 'request_for_quotation_by_vendor.rfq_no')
                             ->join('request_for_quotation_item', 'request_for_quotation_item.rfq_id', '=', 'request_for_quotation.id')
                             ->where('request_for_quotation_by_vendor.rfq_no', $cs->rfq_no)
                             ->where('request_for_quotation_by_vendor.vendor_id', $item->vendor_id)
                             // ->where('request_for_quotation_by_vendor.rfqv_no', $item->rfqv_id)
                             ->where('request_for_quotation_item.department_id', $item->department_id)
                             ->where('request_for_quotation_by_vendor_items.item_code', $item->item_code)
                             ->orderBy('request_for_quotation_item.item_code', 'asc')

                             ->first();
                         // dd($rfqv);

                         // $brand = DB::table('request_for_quotation')
                         //     ->join('request_for_quotation_item', 'request_for_quotation_item.rfq_id', '=', 'request_for_quotation.id')
                         //     // ->where('department_id',$item->department_id)
                         //     ->where('request_for_quotation_item.id', $id + $key)
                         //     ->orWhere('item_code', $item->item_code)
                         //     ->where('request_for_quotation_item.department_id', $item->department_id)
                         //     ->where('rfq_no', $cs->rfq_no)
                         //     ->first();
                         //   dd($brand);
                         $rows[$key]['sno'] = $key + 1;
                         $rows[$key]['vendor_id'] = $item->vendor_id;
                         $rows[$key]['rfq_no'] = $cs->rfq_no;
                         $rows[$key]['faculty'] = DB::table('acc_department')->where('department_code', $item->department_id)->pluck('faculty_code')->first();
                         $rows[$key]['department'] = DB::table('acc_department')->where('department_code', $item->department_id)->pluck('department_name')->first();
                         $rows[$key]['item_code'] = $item->item_code;
                         $rows[$key]['item_name'] = DB::table('acc_items')->where('item_code', $item->item_code)->pluck('item')->first();
                         $rows[$key]['brand'] = isset($item->brand) ? $item->brand : null;
                         $rows[$key]['unit'] = DB::table('acc_items')->where('item_code', $item->item_code)->pluck('measurement_of_unit_code')->first();
                         $rows[$key]['rejected_qty'] = $item->rejected_qty;
                         $rows[$key]['required_qty'] = $item->required_qty;
                         $rows[$key]['total_qty'] = $item->required_qty - $rows[$key]['rejected_qty'];
                         $rows[$key]['item_specification'] = isset($item->item_specification) ? $item->item_specification : null;
                         $rows[$key]['discount'] = isset($item->discount) ? $item->discount : 0;

                         //    $rows[$key]['all_total'] = $rfqv->all_total;


                         foreach ($vendors as $new => $value) {
                             $rfqv_new = DB::table('request_for_quotation_by_vendor')
                                 ->join('request_for_quotation_by_vendor_items', 'request_for_quotation_by_vendor_items.rfqv_id', '=', 'request_for_quotation_by_vendor.id')
                                 ->join('request_for_quotation', 'request_for_quotation.rfq_no', '=', 'request_for_quotation_by_vendor.rfq_no')
                                 ->join('request_for_quotation_item', 'request_for_quotation_item.rfq_id', '=', 'request_for_quotation.id')
                                 ->where('request_for_quotation_by_vendor.rfq_no', $cs->rfq_no)
                                 ->where('request_for_quotation_by_vendor.vendor_id', $value->vendor_id)
                                 ->where('request_for_quotation_item.department_id', $item->department_id)
                                 ->where('request_for_quotation_by_vendor_items.item_code', $item->item_code)
                                 ->first();
                             $rows[$key]['unit_price'][$new] = $rfqv_new->unit_price;
                             $rows[$key]['total'][$new] = intval($rfqv_new->unit_price) * intval($rows[$key]['total_qty']);
                             // $rows[$key]['discount'][$new] = $rfqv_new->discount;
                             // $rows[$key]['discount'][$new] =isset($item->discount) ? $item->discount : 0;


                         }

                         $key++;

                     }
            $cs->emp_id = $cs->created_by;
            $cs->emp_name = DB::table('employees')->where('emp_id', $cs->emp_id)->pluck('emp_name')->first();
            //    dd($rows);
            $data = [
                'cs' => $cs,
                'col' => $col,
                'rows' => $rows
            ];

        } else {
            $vendors = DB::table('purchase_comparative_statement_vendors')
                ->where('cs_id', $cs->cs_no)
                // ->where('cs_status', 'approved')
                ->select('vendor_id', 'rfqv_id')
                ->orderBy('vendor_id', 'asc')
                ->groupBy('vendor_id', 'rfqv_id')
                ->get();


            foreach ($vendors as $item) {
                $company = DB::table('acc_vendor_profile')->where('id', $item->vendor_id)->pluck('vendor_company_name')->first();

                $item->vendor_company_name = $company;
            }
            //    dd($cs);
            $col = $vendors;
            // dd($col);
            $rows = [];

            $cs_row = DB::table('purchase_comparative_statement_vendors')
                ->join('acc_items', 'acc_items.item_code', '=', 'purchase_comparative_statement_vendors.item_code')
                ->join('acc_department', 'acc_department.department_code', '=', 'purchase_comparative_statement_vendors.department_id')
                ->where('cs_id', $cs->cs_no)
                ->orderBy('vendor_id', 'asc')
                ->where('cs_status', 'approved')
                ->get();
            //    dd($cs_row);
            $key = 0;
            // dd(1);

            foreach ($vendors as $index => $value) {
                foreach ($cs_row as $count => $item) {
                    //  dd($cs_row);
                    $item->total_price[$count] = 0;

                    $status = DB::table('purchase_comparative_statement_vendors')
                        ->where('cs_id', $item->cs_id)
                        ->where('department_id', $item->department_id)
                        ->where('item_code', $item->item_code)
                        ->orderBy('vendor_id', 'asc')
                        ->pluck('cs_status')
                        ->toArray();

                    $price = DB::table('request_for_quotation_by_vendor_items as rfqvi')
                        ->join('request_for_quotation_by_vendor as rfqv', 'rfqv.id', '=', 'rfqvi.rfqv_id')
                        ->where('rfqvi.item_code', $item->item_code)
                        ->where('rfqv.rfq_no', $cs->rfq_no)
                        ->where('rfqv.rfqv_no', $value->rfqv_id)
                        ->orderBy('rfqv.vendor_id', 'asc')
                        ->pluck('unit_price')
                        ->first();
                    $item->per_item_total[$index] = $price;

                    // Ensure unit_price is an array and store the prices


                    // dd($cs->rfq_no);
                    $rfqv = DB::table('request_for_quotation_by_vendor')
                        ->join('request_for_quotation_by_vendor_items', 'request_for_quotation_by_vendor_items.rfqv_id', '=', 'request_for_quotation_by_vendor.id')
                        ->join('request_for_quotation', 'request_for_quotation.rfq_no', '=', 'request_for_quotation_by_vendor.rfq_no')
                        ->join('request_for_quotation_item', 'request_for_quotation_item.rfq_id', '=', 'request_for_quotation.id')
                        ->where('request_for_quotation_by_vendor.rfq_no', $cs->rfq_no)
                        // ->where('request_for_quotation_by_vendor.vendor_id', $item->vendor_id)
                        // ->where('request_for_quotation_item.department_id', $item->department_id)
                        // ->where('request_for_quotation_by_vendor_items.item_code', $item->item_code)
                        ->first();

                    // dd($price);
                    // dd($rfqv);
                    $item->status = $status;
                    $discount = DB::table('purchase_comparative_statement_vendors')->where('vendor_id', $value->vendor_id)->where('cs_id', $item->cs_id)->pluck('discount')->first();
                    //   dd($discount);
                    $value->discount = $discount;
                    $item->institute = $rfqv->institute_id;

                    //    dd($col_row);


                }
            }
            $rows = $cs_row;
            // dd($rows);
            $cs->emp_id = $cs->created_by;
            $cs->emp_name = DB::table('employees')->where('emp_id', $cs->emp_id)->pluck('emp_name')->first();

            $data = [
                'cs' => $cs,
                'col' => $col,
                'rows' => $rows
            ];


        }
        // dd($data);

        return view('accounts.finance.purchase_management_system.approve_step_cs', compact('cs', 'col', 'rows', 'step', 'signing'));
    }
    public function CSStepApproveAction($id, $step, $action, $remark)
    {
        $remark = urldecode($remark);
        $max_step = DB::table('signing')->where('form_type', 'cs')->max('step');
        $userId = Auth::user()->emp_id;
        $updateData = [
            'sign_by' => $userId,
            'remarks' => $remark,
            'updated_at' => now()
        ];

        DB::beginTransaction();

        try {
            if ($action == 'revert') {
                DB::table('signing_form')
                    ->where('form_type', 'cs')
                    ->where('form_no', $id)
                    ->where('step', $step)
                    ->update(array_merge($updateData, ['status' => 'revert']));

                DB::table('signing_form')
                    ->where('form_type', 'cs')
                    ->where('form_no', $id)
                    ->where('step', $step - 1)
                    ->update(['sign_by' => null, 'status' => 'pending', 'updated_at' => now()]);
            } elseif ($action == 'hold') {
                DB::table('signing_form')
                    ->where('form_type', 'cs')
                    ->where('form_no', $id)
                    ->where('step', $step)
                    ->update(array_merge($updateData, ['status' => 'hold']));
            } else {
                if ($step == $max_step) {
                    DB::table('signing_form')
                        ->where('form_type', 'cs')
                        ->where('form_no', $id)
                        ->where('step', $step)
                        ->update(array_merge($updateData, ['status' => $action]));
                } elseif ($step < $max_step) {
                    if ($action == 'approved') {
                        DB::table('signing_form')
                            ->where('form_type', 'cs')
                            ->where('form_no', $id)
                            ->where('step', $step + 1)
                            ->update(['status' => 'pending', 'updated_at' => now()]);
                    }
                    DB::table('signing_form')
                        ->where('form_type', 'cs')
                        ->where('form_no', $id)
                        ->where('step', $step)
                        ->update(array_merge($updateData, ['status' => $action]));
                }
            }

            DB::table('accounts_log')->insert([
                'id' => DB::table('accounts_log')->max('id') + 1,
                'action_by' => (string) $userId,
                'type' => 'cs',
                'no' => $id,
                'created_at' => now(),
                'updated_at' => now(),
                'action' => $action,
                'step' => $step,
                'remarks' => $remark
            ]);

            DB::commit();

            return redirect()->route('ComparativeStatementApproval');
        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Error in CSStepApproveAction: ' . $e->getMessage());

            return redirect()->route('ComparativeStatementApproval')->withErrors('Error occurred: ' . $e->getMessage());
        }
    }





    public function ReportsPurchase()
    {
        return view('accounts.finance.purchase_management_system.reports');
    }

    public function ReportsAccounts()
    {
        return view('accounts.revenue.reports');
    }

    public function indent_close()
    {
        return view('accounts.finance.purchase_management_system.close_indent');
    }
public function ItemLedger(Request $request)
{
    $request->validate([
        'item_code' => 'required',
        'from_date' => 'nullable|date',
        'to_date' => 'nullable|date|after_or_equal:from_date'
    ]);

    $itemCode = $request->item_code;
    $fromDate = $request->from_date;
    $toDate = $request->to_date;

    $query = DB::table('item_stock_history')
        ->select(
            'id',
            'item_code',
            'item',
            'received_qty',
            'issue_qty',
            // keep entry_date as actual date type
            'entry_date',
            'tag',
            'balance',
            DB::raw("TO_CHAR(created_at, 'DD-MON-YYYY') AS created_at")
        )
        ->where('item_code', $itemCode)
        ->when($fromDate, function ($q) use ($fromDate) {
            $q->whereRaw("entry_date >= TO_DATE(?, 'YYYY-MM-DD')", [$fromDate]);
        })
        ->when($toDate, function ($q) use ($toDate) {
            $q->whereRaw("entry_date <= TO_DATE(?, 'YYYY-MM-DD')", [$toDate]);
        })
        // ->orderBy('entry_date', 'asc') // now works as it's a DATE field
        ->orderBy('id', 'asc') // secondary sort
        ->get();
        if($query[0]->tag == 'OPENING STOCK')
        {
$opening =    $query[0]->balance +     $query[0]->issue_qty -  $query[0]->received_qty;
        }
        else{
        $opening =    $query[0]->balance +     $query[0]->issue_qty -  $query[0]->received_qty;

        }
        // ->map(function ($item) {
        //     // Format the date *after* sorting, not in query
        //     $item->entry_date = date('d-M-Y', strtotime($item->entry_date));
        //     return $item;
        // });

    return response()->json([
        'query' => $query,
        'status' => true,
        'opening' => $opening
    ]);
}



    public function printCard($id)
    {
        // Fetch data for the card, e.g., from a database
        $data = [
            'name' => 'Tofa',
            'faculty' => 'Faculty of Pharmacy',
            'avatar' => asset('public/assets/bgcard.png'),
            'logo' => asset('public/assets/Hamdard-University-Karachi.jpg'),
            'footerLogo' => asset('public/assets/logo.png'),
        ];

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('accounts.finance.templates.card', $data);
$pdf->setPaper([0, 0, 2.125 * 72,3.375 * 72 ], 'portrait');
        return $pdf->stream('card.pdf');
        return view('accounts.finance.templates.card', compact('data'));
    }
    public function vendor_statement(Request $request)
    {

        $from_date = date('Y-m-d H:i:s', strtotime(str_replace('/', '-', $request->from_date)));
        $to_date = date('Y-m-d H:i:s', strtotime(str_replace('/', '-', $request->to_date)));

        $po = DB::table('financial_advice')
        ->join('acc_vendor_profile', 'acc_vendor_profile.id', '=', 'financial_advice.vendor_id')
        ->join('financial_advice_detail', 'financial_advice_detail.fa_id', '=', 'financial_advice.id')

        ->select(
            'acc_vendor_profile.vendor_company_name',
            DB::raw('SUM(financial_advice_detail.qty * financial_advice_detail.qty_price) as total_amount')
        )
        ->where('financial_advice_detail.qty_price','!=',0)
        ->whereBetween('financial_advice.posting_date', [$from_date,$to_date])
        ->groupBy('acc_vendor_profile.vendor_company_name')
        ->orderBy('total_amount', 'desc')

        ->get();


        $data = [
            'po' => $po
        ];

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('accounts.finance.templates.report9', $data)->setPaper('a4', 'landscape');

        return $pdf->stream('vendor_statement.pdf');
    }
    public function ReportsPurchaseGenerate(Request $request)
    {

        // dd($request->all());
        if ($request->report_no == 2) {
            $list = [];
            $lois = DB::table('letter_of_indent as loi')
                ->leftJoin('request_for_purchase_loi as loip', 'loip.loi_no', '=', 'loi.loi_no')
                ->leftJoin('request_for_purchase as pr', 'pr.id', '=', 'loip.ref_id')
                ->leftJoin('request_for_quotation_item as rfqi', 'rfqi.rfp_no', '=', 'pr.rfp_no')
                ->leftJoin('request_for_quotation as rfq', 'rfq.id', '=', 'rfqi.rfq_id')
                ->leftJoin('purchase_comparative_statement as cs', 'cs.rfq_no', '=', 'rfq.rfq_no')
                ->leftJoin('purchase_order_items as poi', 'poi.cs_no', '=', 'cs.cs_no')
                ->leftJoin('purchase_order po', 'poi.po_id', '=', 'po.id')
                ->where('admin_approval', 'Approved')
                ->select('loi.loi_no', 'loi.updated_at', 'pr.rfp_no', 'cs.cs_no', 'rfq.rfq_no', 'po.po_no')
                ->distinct()
                ->get();

            if ($request->report_no == 1) {
                $all_loi = DB::table('letter_of_indent')->where('admin_approval', 'Approved')->get();

                foreach ($all_loi as $key => $value) {
                    $list[$value->loi_no] = [
                        'loi_no' => $value->loi_no,
                        // 'status' => 'pending',
                        'rfp_no' => 0,
                        'po_no' => 0,
                        'cs_no' => 0,
                        'rfq_no' => 0

                    ];
                }
            }
            //    dd($lois);

            foreach ($lois as $key => $value) {
                $list[$value->loi_no] = [
                    'loi_no' => $value->loi_no,
                    // 'status' => 'generated',
                    'po_no' => $value->po_no,

                    'rfp_no' => $value->rfp_no,
                    'cs_no' => $value->cs_no,
                    'rfq_no' => $value->rfq_no
                ];
            }
            array_multisort($list);
            $data = [
                'list' => $list,
                'no' => $request->report_no
            ];

            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('accounts.finance.templates.loi_status_report', $data)->setPaper('a4', 'landscape');

            return $pdf->stream('loiiiis.pdf');



        } else if ($request->report_no == 3) {
            $list = DB::select("WITH rfp_details AS (
    SELECT
        rfp_loi.loi_no,
        COUNT(rfp.id) AS RFP_Item_Count,
        MAX(rfp.rfp_no) AS RFP_No,
        MAX(rfp.status) AS RFP_Form_Status,
        MAX(rfp.POSTING_DATE) AS Rfp_Posting_Date
    FROM
        request_for_purchase_loi rfp_loi
    LEFT JOIN
        request_for_purchase rfp ON rfp_loi.ref_id = rfp.id
    GROUP BY
        rfp_loi.loi_no
),
rfp_requisition_details AS (
    SELECT
        sr.rfp_no,
        CASE
            WHEN COUNT(sr.rfp_no) > 0 THEN 'Created'
            ELSE 'Not Created'
        END AS Rfp_SR_Status,
        MAX(sr.sr_no) AS RFP_SR_NO
    FROM
        acc_store_requisition sr
    WHERE
        sr.type = 'RFP'
    GROUP BY
        sr.rfp_no
),
rfq_details AS (
    SELECT
        rfp.rfp_no,
        COUNT(rfq.id) AS RFQ_Item_Count,
        MAX(rfq.rfq_no) AS RFQ_No,
        MAX(rfq.created_at) AS RFQ_Posting_Date,
        MAX(rfq.status) AS RFQ_Status
    FROM
        request_for_quotation_item rfq_item
    LEFT JOIN
        request_for_quotation rfq ON rfq_item.rfq_id = rfq.id
    LEFT JOIN
        request_for_purchase rfp ON rfq_item.rfp_no = rfp.rfp_no
    GROUP BY
        rfp.rfp_no
),
rfq_vendor_details AS (
    SELECT
        rfq.rfq_no,
        CASE
            WHEN COUNT(rfqv.rfq_no) > 0 THEN 'Created'
            ELSE 'Not Created'
        END AS Rfqv_Status,
        COUNT(rfqv.rfqv_no) AS RFQV_No_Count,
        LISTAGG(rfqv.status, ', ') WITHIN GROUP (ORDER BY rfqv.rfqv_no) AS Rfqv_form_status,
        LISTAGG(rfqv.vendor_id, ', ') WITHIN GROUP (ORDER BY rfqv.rfqv_no) AS Quotation_To_Vendor,
        LISTAGG(rfqv.REQUEST_DATE, ', ') WITHIN GROUP (ORDER BY rfqv.rfqv_no) AS RFQV_Posting_Date,
        LISTAGG(rfqv.rfqv_no, ', ') WITHIN GROUP (ORDER BY rfqv.rfqv_no) AS RFQV_No
    FROM
        request_for_quotation_by_vendor rfqv
    LEFT JOIN
        request_for_quotation rfq ON rfq.rfq_no = rfqv.rfq_no
    GROUP BY
        rfq.rfq_no
),
cs_details AS (
    SELECT
        pcs.rfq_no,
        CASE
            WHEN COUNT(pcs.rfq_no) > 0 THEN 'Created'
            ELSE 'Not Created'
        END AS Cs_Status,
        MAX(pcs.cs_no) AS Cs_No,
        MAX(pcs.created_at) AS CS_Posting_Date,
        MAX(pcs.created_by) AS CS_Prepared_By,
        MAX(pcs.status) AS Cs_form_status,
        MAX(pcs.compare_type) AS Compare_Type,
        MAX(pcs_vendors.vendor_id) AS Cs_Approved_Vendor,
        MAX(pcs_vendors.rfqv_id) AS Approved_RFQV_No
    FROM
        purchase_comparative_statement pcs
    LEFT JOIN
        purchase_comparative_statement_vendors pcs_vendors ON pcs.id = pcs_vendors.cs_id
    WHERE
        pcs_vendors.cs_status = 'approved'
    GROUP BY
        pcs.rfq_no
)
--approval_steps AS (
--    SELECT
--        sf.form_no AS LOI_Number,
--        sf.step AS Approval_Step,
--        sf.status AS Step_Status
--    FROM
--        signing_form sf
--    WHERE
--        sf.form_type = 'cs'
--)
SELECT
    sf.form_no AS LOI_Number,
    loi.created_at AS LOI_Posting_date,
    COUNT(lp.loi_id) AS Item_Count,
    sf.status AS HOD_Approval_Status,
    sf.updated_at AS HOD_Approval_Date,
    sf.sign_by AS HOD_ID,
    loi.admin_approval AS Admin_Approval_Status,
    loi.faculty_id AS faculty_id,
    lp.updated_at AS Admin_Approval_Date,
    SUM(CASE WHEN lp.admin_approval_status_code = 'APPD' THEN 1 ELSE 0 END) AS Approved_Item_Count,
    CASE
        WHEN COUNT(sr.loi_no) > 0 THEN 'Created'
        ELSE 'Not Created'
    END AS Loi_Sr_Status,
    MAX(sr.sr_no) AS SR_NO,
    CASE
        WHEN rfp_details.RFP_No IS NOT NULL THEN 'Created'
        ELSE 'Not Created'
    END AS Rfp_Status,
    rfp_details.RFP_No,
    rfp_details.Rfp_Posting_Date,
    rfp_details.RFP_Form_Status,
    COALESCE(rfp_details.RFP_Item_Count, 0) AS RFP_Item_Count,
    COALESCE(rfp_requisition_details.Rfp_SR_Status, 'Not Created') AS Rfp_SR_Status,
    rfp_requisition_details.RFP_SR_NO,
    CASE
        WHEN rfp_details.RFP_No IS NOT NULL AND rfq_details.RFQ_No IS NOT NULL THEN 'Created'
        ELSE 'Not Created'
    END AS Rfq_Status,
    rfq_details.RFQ_No,
    rfq_details.RFQ_Posting_Date,
    rfq_details.RFQ_Status AS rfq_form_status,
    COALESCE(rfq_details.RFQ_Item_Count, 0) AS RFQ_Item_Count,
    COALESCE(rfq_vendor_details.Rfqv_Status, 'Not Created') AS Rfqv_Status,
    rfq_vendor_details.RFQV_No_Count,
    rfq_vendor_details.RFQV_No,
    rfq_vendor_details.RFQV_Posting_Date,
    rfq_vendor_details.Quotation_To_Vendor,
    rfq_vendor_details.Rfqv_form_status,
    COALESCE(cs_details.Cs_Status, 'Not Created') AS Cs_Status,
    cs_details.Cs_No,
    cs_details.CS_Posting_Date,
    cs_details.Cs_form_status AS Cs_Form_Status,
    cs_details.Compare_Type,
    cs_details.Cs_Approved_Vendor,
    cs_details.Approved_RFQV_No,
    cs_details.CS_Prepared_By,
 CASE
        WHEN cs_details.Cs_Status = 'Created' THEN
            (SELECT LISTAGG(step.status, ', ') WITHIN GROUP (ORDER BY step.step)
             FROM signing_form step
             WHERE step.form_type = 'cs'
               AND step.form_no = cs_details.Cs_No)
        ELSE NULL
    END AS Approval_Steps,
    CASE
        WHEN cs_details.Cs_Status = 'Created' THEN
            (SELECT LISTAGG(step.updated_at, ', ') WITHIN GROUP (ORDER BY step.step)
             FROM signing_form step
             WHERE step.form_type = 'cs'
               AND step.form_no = cs_details.Cs_No)
        ELSE NULL
    END AS Approval_Step_Dates
FROM
    signing_form sf
JOIN
    letter_of_indent loi ON sf.form_no = loi.loi_no
LEFT JOIN
    letter_of_indent_products lp ON loi.id = lp.loi_id
LEFT JOIN
    acc_store_requisition sr ON sr.loi_no = sf.form_no AND sr.type = 'LOI'
LEFT JOIN
    rfp_details ON loi.loi_no = rfp_details.loi_no
LEFT JOIN
    rfp_requisition_details ON rfp_details.RFP_No = rfp_requisition_details.rfp_no
LEFT JOIN
    rfq_details ON rfp_details.RFP_No = rfq_details.rfp_no
LEFT JOIN
    rfq_vendor_details ON rfq_details.RFQ_No = rfq_vendor_details.rfq_no
LEFT JOIN
    cs_details ON rfq_details.RFQ_No = cs_details.rfq_no
WHERE
    sf.form_type = 'loi'
    -- AND sf.form_no = '25'
GROUP BY
    sf.form_no, loi.created_at, sf.status, sf.updated_at, loi.faculty_id, sf.sign_by, loi.admin_approval, lp.updated_at,
    rfp_details.RFP_No, rfp_details.Rfp_Posting_Date, rfp_details.RFP_Form_Status, rfp_details.RFP_Item_Count,
    rfp_requisition_details.Rfp_SR_Status, rfp_requisition_details.RFP_SR_NO, rfq_details.RFQ_No,
    rfq_details.RFQ_Status, rfq_details.RFQ_Posting_Date, rfq_details.RFQ_Item_Count,
    rfq_vendor_details.Rfqv_Status, rfq_vendor_details.RFQV_No_Count, rfq_vendor_details.Rfqv_form_status,
    rfq_vendor_details.Quotation_To_Vendor, rfq_vendor_details.RFQV_Posting_Date, rfq_vendor_details.RFQV_No,
    cs_details.Cs_Status, cs_details.Cs_No, cs_details.CS_Posting_Date,cs_details.Cs_form_status, cs_details.Compare_Type,
    cs_details.Cs_Approved_Vendor,
    cs_details.Approved_RFQV_No,cs_details.CS_Prepared_By

ORDER BY
LOI_Number ASC

    ");
            // dd($list);
            $no = $request->report_no;

            return view('accounts.finance.purchase_management_system.letter_of_indent.loi_report2', compact('list', 'no'));
            // $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('accounts.finance.templates.loi_status_report2', $data)->setPaper('a4', 'landscape');

            // return $pdf->stream('loi_status.pdf');

        } else if ($request->report_no == 4) {
            $list = DB::select(DB::raw("
            SELECT DISTINCT
                loi.loi_no, lois.item_code, lois.required_qty as loi_qty, acci.item, accd.department_name,
                accd.faculty_code, loi.created_at as loi_date, pr.rfp_no, pr.created_at as pr_date,
                loip.total_qty as purchase_qty, loip.issue_qty as store_issue_qty,
                rfq.rfq_no, rfqi.brand as rfq_brand, rfqi.item_specification as rfq_specification,
                rfq.created_at as rfq_date, rfqi.required_qty as rfq_qty,
                cs.cs_no, cs.created_at as cs_date, cs.created_by as cs_by,
                po.po_no, po.created_at as po_date, vp.vendor_company_name
            FROM letter_of_indent_products as lois
            LEFT JOIN letter_of_indent as loi ON loi.id = lois.loi_id
            LEFT JOIN acc_items as acci ON lois.item_code = acci.item_code
            LEFT JOIN acc_department as accd ON lois.department_id = accd.department_code
            LEFT JOIN request_for_purchase_loi as loip ON loip.loi_no = loi.loi_no
            LEFT JOIN request_for_purchase as pr ON pr.id = loip.ref_id
            LEFT JOIN request_for_quotation_item as rfqi ON rfqi.rfp_no = pr.rfp_no
            LEFT JOIN request_for_quotation as rfq ON rfq.id = rfqi.rfq_id
            LEFT JOIN purchase_comparative_statement as cs ON cs.rfq_no = rfq.rfq_no
            LEFT JOIN purchase_order_items as poi ON poi.cs_no = cs.cs_no
            LEFT JOIN purchase_order po ON poi.po_id = po.id
            LEFT JOIN acc_vendor_profile vp ON vp.id = po.vendor_id
            WHERE admin_approval = 'Approved'
            ORDER BY loi.loi_no ASC
        "));
            dd($list);
            $no = $request->report_no;
            return view('accounts.finance.purchase_management_system.letter_of_indent.loi_report3', compact('list', 'no'));
        } else if ($request->report_no == 5) {
            $list = DB::select('
            WITH received AS (
    SELECT item_code, SUM(received_qty) AS total_received
    FROM goods_received_note_voucher
    GROUP BY item_code
),
issued AS (
    SELECT item_code, SUM(issue_qty) AS total_issued
    FROM acc_item_issuance_detail
    GROUP BY item_code
),
total_qty AS (
    SELECT item_code, SUM(qty) AS total_qty
    FROM acc_items
    GROUP BY item_code
)
SELECT
    ai.item_code,
    ai.item,
    agi.group_of_item,
    NVL(tq.total_qty, 0) + NVL(r.total_received, 0) - NVL(i.total_issued, 0) AS available_qty
FROM
    acc_items ai
LEFT JOIN
    received r ON ai.item_code = r.item_code
LEFT JOIN
    issued i ON ai.item_code = i.item_code
LEFT JOIN
    total_qty tq ON ai.item_code = tq.item_code
  LEFT JOIN acc_group_of_items agi
ON TO_NUMBER(agi.group_of_item_code) = TO_NUMBER(ai.group_of_item_code)
WHERE
    NVL(tq.total_qty, 0) + NVL(r.total_received, 0) - NVL(i.total_issued, 0) > 0
ORDER BY ai.item asc
    ');


            $data = [
                'list' => $list,

            ];
            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('accounts.finance.templates.item_stock', $data)->setPaper('a4', 'landscape');

            return $pdf->stream('item_stock.pdf');
        } else if ($request->report_no == 6) {
            $items = DB::table('acc_items')
                // ->where('inventory_flag', 'Y')
                ->orderBy('item', 'asc')
                ->get();

            // dd($items);
            $no = $request->report_no;

            return view('accounts.finance.purchase_management_system.letter_of_indent.loi_report4', compact('items', 'no'));
        } else if ($request->report_no == 7) {
            $data = DB::table('purchase_order')
            ->leftJoin('acc_vendor_profile', 'purchase_order.vendor_id', '=', 'acc_vendor_profile.id')

                ->leftJoin('financial_advice_detail', 'financial_advice_detail.po_no', '=', 'purchase_order.po_no')
                ->leftJoin('financial_advice', 'financial_advice_detail.fa_id', '=', 'financial_advice.id')
                ->leftJoin('request_for_advance_paymt_item', 'request_for_advance_paymt_item.po_no', '=', 'purchase_order.po_no')
                ->leftJoin('request_for_advance_payment', 'request_for_advance_payment.id', '=', 'request_for_advance_paymt_item.rapv_id')
                ->select('purchase_order.po_no','acc_vendor_profile.vendor_company_name' , 'financial_advice_detail.grn_no' ,'purchase_order.po_date as po_date', 'financial_advice.fa_no', 'financial_advice.created_at as fa_date', 'request_for_advance_payment.rapv_no', 'request_for_advance_payment.posting_date as rapv_date')
                ->distinct()
                ->orderBy('purchase_order.po_no', 'ASC')
                ->get();

            $structuredData = [];
            $grn = '';
            foreach ($data as $key => $item) {
                $poNo = $item->po_no;
                if(isset($item->grn_no))
                {
                     $item->grn_date = DB::table('goods_received_note')->where('grn_no',$item->grn_no)->pluck('posting_date')->first();
                }

                if (!isset($structuredData[$poNo])) {

                    $structuredData[$poNo] = [
                        'po' => $poNo,
                        'po_amount' => DB::table('purchase_order_items')
                            ->where('po_id', $poNo)
                            ->sum(DB::raw('required_qty * unit_price')),

                        'fa' => [],
                        'rapv' => [],
                        'po_date' => $item->po_date,
                        'fa_date' => $item->fa_date,
                        'rapv_date' => $item->rapv_date,
                        'grn_date' => isset($item->grn_date) ? $item->grn_date : '',
                        'vendor_company_name' => $item->vendor_company_name
                    ];

                }






                if (!empty($item->fa_no)) {
                    $structuredData[$poNo]['fa'][] = $item->fa_no;
                }
                if (!empty($item->rapv_no)) {
                    $structuredData[$poNo]['rapv'][] = $item->rapv_no;
                }
                if (isset($item->grn_no)) {
                    $structuredData[$poNo]['grn_no'][] = $item->grn_no;
                }
                // $structuredData[$poNo]['grn_no'] = $grn;

            }

            foreach ($structuredData as $poNo => $values) {
                $structuredData[$poNo]['fa'] = array_unique($values['fa']);
                $structuredData[$poNo]['rapv'] = array_unique($values['rapv']);
            }

            foreach ($structuredData as $key => $value) {
                $inv = 0;
                $jv = 0;

                foreach ($value['fa'] as $key1 => $val) {
                    $inv_id = DB::table('acc_transactions_detail')
                        ->join('acc_vendor_profile', 'acc_vendor_profile.id', '=', 'acc_transactions_detail.sub_gl_acc_code')

                        ->where('fa_no', $val)
                        ->pluck('transaction_id')->first();

                    $inv += DB::table('acc_transactions_detail')
                        ->join('acc_vendor_profile', 'acc_vendor_profile.id', '=', 'acc_transactions_detail.sub_gl_acc_code')

                        ->where('transaction_id', $inv_id)
                        ->sum('credit_amount');
                    $inv_detail = DB::table('acc_transactions_detail')
                        ->where('fa_no', $val)
                        ->pluck('transaction_id')->first();
                    $payment = DB::table('acc_transactions_detail')
                        ->where('voucher_no', $inv_detail)
                        ->pluck('transaction_id')->first();
                    $invoice_total = DB::table('acc_transactions_detail')
                        ->join('acc_vendor_profile', 'acc_vendor_profile.id', '=', 'acc_transactions_detail.sub_gl_acc_code')
                        ->where('voucher_no', $inv_detail)
                        ->sum('credit_amount');

                    $inv_payment_date = DB::table('acc_transactions')->where('transaction_id', $payment)->select('payment_date')->first();

                }
                foreach ($value['rapv'] as $key2 => $val) {

                    $jv += DB::table('acc_transactions_detail')
                        ->where('rapv_no', $val)
                        ->sum('debit_amount');
                    $adv_detail = DB::table('acc_transactions_detail')
                        ->where('rapv_no', $val)
                        ->pluck('transaction_id')->first();
                    $adv_payment = DB::table('acc_transactions_detail')
                        ->where('voucher_no', $adv_detail)
                        ->pluck('transaction_id')->first();
                    $advance_total = DB::table('request_for_advance_payment')
                        ->where('rapv_no', $val)
                        ->pluck('advance_amount')->first();
                    $adv_payment_date = DB::table('acc_transactions')->where('transaction_id', $adv_payment)->select('payment_date', 'recieving_date')->first();

                }
                //  dd($inv);
                $structuredData[$value['po']]['advance'] = $jv;
                $structuredData[$value['po']]['adv_payment_date'] = isset($adv_payment_date->payment_date) ? 'TRANSFERED' : "";
                $structuredData[$value['po']]['advance_amount'] = isset($advance_total) ? $advance_total : 0;
                $structuredData[$value['po']]['inv_t_id'] = isset($payment) ? $payment : '';


                $structuredData[$value['po']]['invoice'] = $inv;
                $structuredData[$value['po']]['inv_payment_date'] = isset($inv_payment_date->payment_date) ? 'TRANSFERED' : $structuredData[$value['po']]['adv_payment_date'] =='TRANSFERED' ? '': "PENDING";
                $structuredData[$value['po']]['invoice_amount'] = isset($invoice_total) ? $invoice_total : 0;
                $structuredData[$value['po']]['adv_t_id'] = isset($adv_payment) ? $adv_payment : '';
                // if($value['po'] == 4)
                // {
                //     dd( floatval( $structuredData[$value['po']]['advance_amount']) );

                // }
                if (
                    floatval( $structuredData[$value['po']]['advance_amount']) == floatval($structuredData[$value['po']]['po_amount']) // Amounts match
                 ) {
                     $structuredData[$value['po']]['inv_payment_date'] = 'TRANSFERRED';
                 }
                 elseif (isset($inv_payment_date->payment_date))
                 {
                    $structuredData[$value['po']]['inv_payment_date'] = 'TRANSFERRED';

                 }
                  else {
                     $structuredData[$value['po']]['inv_payment_date'] = 'PENDING';
                 }
                $adv_payment_date = '';
                $inv_payment_date = '';
                $invoice_total = 0;
                $advance_total = 0;

                // dd($structuredData);
                # code...
            }
            // dd($structuredData);
            // $structuredData = array_values($structuredData)
            return view('accounts.finance.purchase_management_system.letter_of_indent.loi_report5', compact('structuredData'));

        } else if ($request->report_no == 8) {
            $grn = DB::table('purchase_order as po')
    ->leftJoin('acc_vendor_profile as ven', 'ven.id', '=', 'po.vendor_id')
    ->leftJoin('purchase_order_items as poi', 'po.po_no', '=', 'poi.po_id')
    ->leftJoin('goods_received_note_voucher as grn', 'po.po_no', '=', 'grn.po_no')
    ->leftJoin('acc_items', 'acc_items.item_code', '=', 'poi.item_code')
    ->select(
        'ven.vendor_company_name',
        'po.po_no as po_no',
        'po.po_date',
        'poi.item_code',
        'poi.required_qty',
        'acc_items.item',
        'grn.measurement_of_unit_code',
        DB::raw("'Pending' as status")
    )
    ->whereNotExists(function ($query) {
        $query->select(DB::raw(1))
            ->from('goods_received_note_voucher as grn_sub')
            ->whereColumn('grn_sub.item_code', 'poi.item_code');
    })
    ->where(function ($query) {
        $query->whereNull('grn.received_qty')
            ->orWhere('grn.received_qty', '<=', 0);
    })
    ->distinct()
    ->get();





            // dd( $grn);
            return view('accounts.finance.purchase_management_system.letter_of_indent.loi_report6', compact('grn'));


            // return $pdf->stream('item_stock.pdf');
        } else if ($request->report_no == 9) {
            $PO = DB::table('purchase_order_items as po')
                ->join('purchase_order as pov', 'pov.id', '=', 'po.po_id')
                ->join('acc_vendor_profile as vp', 'vp.id', '=', 'pov.vendor_id')

                ->join('acc_items as ai', 'po.item_code', '=', 'ai.item_code')
                ->join('acc_department as dp', 'dp.department_code', '=', 'po.department_id')
                ->select('po.po_id', 'pov.remarks', 'vp.vendor_company_name', 'po.item_code', 'ai.item', 'po.required_qty', 'po.unit_price')
                ->orderBy(DB::raw('TO_NUMBER(po_id)'), 'asc')
                ->get();

            return view('accounts.finance.purchase_management_system.letter_of_indent.loi_report7', compact('PO'));


        }else if ($request->report_no == 10)
        {

            return view('accounts.finance.purchase_management_system.letter_of_indent.loi_report9');

        }else if($request->report_no ==11)
        {
            $query = DB::select("SELECT * from PENDING_CS order by rfq_date desc");



 return view('accounts.finance.purchase_management_system.letter_of_indent.loi_report10',compact('query'));

        }else if($request->report_no == 12)
        {
            // dd(1);
            $grn = DB::table('purchase_order as po')
    ->Join('acc_vendor_profile as ven', 'ven.id', '=', 'po.vendor_id')
    ->Join('goods_received_note_voucher as grn', 'po.po_no', '=', 'grn.po_no')
    ->Join('goods_received_note as gr', 'gr.id', '=', 'grn.grn_id')
    ->leftJoin('financial_advice_detail as fa', 'fa.grn_no', '=', 'gr.grn_no')
    ->leftJoin('acc_items', 'acc_items.item_code', '=', 'grn.item_code')
    ->select(
        'ven.vendor_company_name',
        'po.po_no as po_no',
        'gr.grn_no',
        'gr.posting_date',
        'grn.item_code',
        'grn.received_qty',
        'acc_items.item',
        'grn.measurement_of_unit_code',
        DB::raw("'Pending' as status")
    )
    ->whereNotExists(function ($query) {
        $query->select(DB::raw(1))
            ->from('financial_advice_detail as fa_sub')
            ->whereColumn('fa_sub.item_code', 'grn.item_code');
    })
    ->where(function ($query) {
        $query->whereNull('fa.qty')
            ->orWhere('fa.qty', '<=', 0);
    })
    ->orderBy('gr.grn_no' , 'asc')
    ->distinct()
    ->get();

    return view('accounts.finance.purchase_management_system.letter_of_indent.loi_report12', compact('grn'));
    // dd($grn);
        } else if ($request->report_no == 15) {
            $query = DB::select("SELECT
            loi.loi_no,
            loi.project_id,
            loi.institute_id,
            loi.faculty_id,
dep.department_name,


            loi.created_at  as rfq_date,
                loip.*
            FROM
                letter_of_indent_products loip
            JOIN
                letter_of_indent loi ON loip.loi_id = loi.id
            LEFT JOIN
                acc_items item ON item.item_code = loip.item_code
                 LEFT JOIN
                acc_department dep ON dep.department_code = loip.department_id
            LEFT JOIN
                request_for_purchase_loi rfqi ON rfqi.loi_no = loi.loi_no
            WHERE
                rfqi.loi_no IS NULL and loi.admin_approval = 'Approved' order by loi.loi_no desc ");

    return view('accounts.finance.purchase_management_system.letter_of_indent.loi_report_store', compact('query'));

                // dd($query);
  }

        else{
            dd(1);
        }

        // dd($list);
        // return view('accounts.finance.purchase_management_system.reports');
    }


    public function loiApprovalHod()
    {
        $list = DB::table('letter_of_indent as loi')
            ->join('loi_hierarchy as ah', 'loi.created_by', '=', 'ah.emp_id')
            ->join('signing_form as sf', 'loi.loi_no', '=', 'sf.form_no')
            // ->join('acc_sub_gl_accounts as sub', 'sub.SUB_GL_ACC_CODE', '=', 'loi.GL_ACC_ID')
            ->join('employees as emp', 'emp.emp_id', '=', 'ah.level_id')
            // ->where('loi.admin_approval', 'Wait')
            ->where('sf.form_type', 'loi')
            // ->where('sf.status', 'pending')
            // ->where('ah.level_id', Auth::user()->emp_id)
            ->where('ah.level_id', Auth::user()->emp_id)
            // ->where('loi.level_id', Auth::user()->emp_id)
            ->orderBy('loi.loi_no', 'desc')
            ->select(
                'loi.loi_no',
                'loi.created_by',
                'loi.created_at',

                'loi.date',
                'loi.institute_id',
                'loi.project_id',
                'loi.company_code',
                'loi.admin_approval',
                'loi.admin_revert_reason',
                'loi.admin_revert_at',
                'loi.admin_revert_by',
                'ah.level_id',
                'emp.emp_id',
                'sf.status as signing_status',
                'sf.step',
                'sf.sign_by'
            )
            ->distinct()
            ->get();

        // dd($list);
        return view('accounts.finance.purchase_management_system.letter_of_indent.hod_listing', compact('list'));

    }

    public function querybulider(Request $request)
{
    if (in_array(Auth::user()->emp_id, [ '1005152','1005211'])) {
        return view('accounts.finance.vf.induction');
    } else {
        abort(403, 'Unauthorized action.');
    }
}


    public function getAllTables()
    {

        $tables = Schema::getConnection()->getDoctrineSchemaManager()->listTableNames();
        return response()->json(['tables' => $tables]);
    }
    public function execute(Request $request)
    {
        $query = $request->input('sql');
        $queryType = strtoupper($request->input('type'));

        try {
            if (!in_array($queryType, ['SELECT', 'INSERT', 'UPDATE', 'DELETE'])) {
                return response()->json(['success' => false, 'error' => 'Invalid query type.']);
            }

            if ($queryType === 'SELECT') {
                $result = DB::select(DB::raw($query));
                return response()->json(['success' => true, 'data' => $result]);
            }

            // For INSERT, UPDATE, DELETE — use statement()
            DB::statement(DB::raw($query));
            return response()->json(['success' => true, 'data' => []]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error executing query: ' . $e->getMessage()
            ]);
        }
    }





    public function loiHierarchyApproval(Request $request)
    {
        $item = $request->item;
        $action = $request->action;
        $remark = $request->hod_approval_reason; // Get remarks
        $max_step = DB::table('signing')->where('form_type', 'loi')->max('step');

        foreach ($item as $val) {
            DB::table('signing_form')
                ->where('form_type', 'loi')
                ->where('form_no', $val['value'])
                ->where('step', 1)
                ->update([
                    'status' => $action,
                    'sign_by' => Auth::user()->emp_id,
                    'updated_at' => date('Y-m-d')
                ]);

            DB::table('letter_of_indent')
                ->where('loi_no', $val['value'])
                ->update([
                    'hod_approval_reason' => $remark, // Store the remarks
                    'hod_approval_by' => Auth::user()->emp_id,
                    'hod_approval_at' => date('Y-m-d')
                ]);

            if ($action == 'approved') {
                DB::table('letter_of_indent')->where('loi_no', $val['value'])->update([
                    'admin_approval' => 'Pending'
                ]);
            }
        }

        return response()->json(['message' => 'Action processed successfully.']);
    }



    public function excelimport(Request $request)
    {
        // Validate the uploaded file
        return view('accounts.finance.store.excel');
    }
    public function import(Request $request)
    {
        // Validate the uploaded file
        $request->validate([
            'file' => 'required|file|mimes:xlsx',
        ]);

        $file = $request->file('file');

        // Import the file
        Excel::import(new ActiveTaxPayerListFBRIncomeTaxImport, $file);

        return redirect()->back()->with('success', 'Data imported successfully.');
    }
}

