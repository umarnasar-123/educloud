<?php

namespace App\Http\Controllers\PurchaseRequest;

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

class PurchaseRequestController extends Controller
{
    public function index()
    {
        $purchase_request = DB::table('WEB_WAREHOUSE_INDENT_REQUESTS')
            ->leftJoin('employees', 'employees.emp_id', '=', 'WEB_WAREHOUSE_INDENT_REQUESTS.emp_id')
            ->leftJoin('DEPARTMENTS', 'DEPARTMENTS.DEPARTMENT_ID', '=', 'WEB_WAREHOUSE_INDENT_REQUESTS.dept_id')
            ->distinct('WEB_WAREHOUSE_INDENT_REQUESTS.INDENT_ID')
            ->where('STATUS', '=', 'Purchase Request')
            ->select('WEB_WAREHOUSE_INDENT_REQUESTS.*', 'employees.emp_name', 'employees.emp_id', 'DEPARTMENTS.DEPARTMENT_ID', 'DEPARTMENTS.DEPARTMENT_SHORT_NAME')
            ->get();
                //    dd($purchase_request);

        //        $purchase_request = DB::table('WEB_WAREHOUSE_INDENT_REQUESTS')
        //                dd($purchase_request);

        return view('purchase_requests.index', ['purchase_request' => $purchase_request]);
    }

    public function store(Request $request)
    {
        if (isset($request->other_request) && $request->other_request) {
            $values = array(
                'emp_id' => $request->emp_id,
                'dept_id' => '',
                'indent_id' => '',
                'indent_item_id' => $request->request_id,
                'product_id' => '',
                'product_code' => '',
                'req_status' => 0,
                'pr_qty' => $request->req_qty,
                "created_at" => Carbon::now(),
                "updated_at" =>  Carbon::now(),
                "product_name" =>  $request->product_name,
            );

            DB::table('WEB_WAREHOUSE_INDENT_REQUEST_ITEMS')
                ->where('ID', $request->request_item_id)
                ->limit(1)
                ->update(array(
                    'status' => 'Purchase Request'
                ));
            DB::table('WEB_WAREHOUSE_INDENT_REQUESTS')
                ->where('ID', $request->request_id)
                ->limit(1)
                ->update(array(
                    'status' => 'Purchase Request'
                ));

            $status =  DB::table('PURCHASE_REQUESTS_ITEMS')->insert($values);
            $request_status = array(
                'indent_id' => $request->request_id,
                'indent_item_id' => $request->request_item_id,
                'status' => 'Purchase Request',
                'approved_by' => Auth::user()->emp_id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            );
            DB::table('WEB_WAREHOUSE_INDENT_PURCHASE_ITEMS_STATUSES')->insert($request_status);
            return redirect()->back();
        } else {

            $indent = DB::table('WEB_WAREHOUSE_INDENT_REQUEST_ITEMS')->where('id', '=', $request->request_item_id)->first();

            //        dd($indent);
            $values = array(
                'emp_id' => $indent->emp_id,
                'dept_id' => $indent->dept_id,
                'indent_id' => $indent->indent_id,
                'indent_item_id' => $request->request_item_id,
                'product_id' => $indent->product_id,
                'product_code' => $indent->product_code,
                'req_status' => 0,
                'pr_qty' => $request->req_qty,
                'created_at' => Carbon::now(),
                'updated_at' =>  Carbon::now(),
            );

            DB::table('WEB_WAREHOUSE_INDENT_REQUEST_ITEMS')
                ->where('ID', $request->request_item_id)
                ->limit(1)
                ->update(array(
                    'status' => 'Purchase Request'
                ));
            DB::table('WEB_WAREHOUSE_INDENT_REQUESTS')
                ->where('ID', $request->request_id)
                ->limit(1)
                ->update(array(
                    'status' => 'Purchase Request'
                ));
            $status =  DB::table('PURCHASE_REQUESTS_ITEMS')->insert($values);
            $request_status = array(
                'indent_id' => $request->request_id,
                'indent_item_id' => $request->request_item_id,
                'status' => 'Purchase Request',
                'approved_by' => Auth::user()->emp_id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            );
            DB::table('WEB_WAREHOUSE_INDENT_PURCHASE_ITEMS_STATUSES')->insert($request_status);
            return redirect()->back();
        }
    }

    public function edit($id)
    {
        $purchase_request = DB::table('PURCHASE_REQUESTS_ITEMS')
            ->leftJoin('WAREHOUSE_ADD_PRODUCTS', 'WAREHOUSE_ADD_PRODUCTS.id', '=', 'PURCHASE_REQUESTS_ITEMS.product_id')
            ->leftJoin('employees', 'employees.emp_id', '=', 'PURCHASE_REQUESTS_ITEMS.emp_id')
            ->leftJoin('DEPARTMENTS', 'DEPARTMENTS.DEPARTMENT_ID', '=', 'PURCHASE_REQUESTS_ITEMS.dept_id')
            ->select('PURCHASE_REQUESTS_ITEMS.*', 'WAREHOUSE_ADD_PRODUCTS.id as pr_id', 'WAREHOUSE_ADD_PRODUCTS.product_name as pr_name', 'employees.emp_name', 'employees.emp_id', 'DEPARTMENTS.DEPARTMENT_ID', 'DEPARTMENTS.DEPARTMENT_SHORT_NAME')
            ->where('PURCHASE_REQUESTS_ITEMS.indent_id', '=', $id)
            ->get();
        //        dd($purchase_request);
        $purchase_request_notes = DB::table('PURCHASE_REQUESTS_NOTES')
            ->leftJoin('employees', 'employees.emp_id', '=', 'PURCHASE_REQUESTS_NOTES.emp_id')
            ->select('PURCHASE_REQUESTS_NOTES.*', 'employees.emp_id as em_id', 'employees.emp_name')
            ->where('PURCHASE_REQUESTS_NOTES.pr_id', '=', $id)
            ->orderByDesc('PURCHASE_REQUESTS_NOTES.id')
            ->get();
        $vendor_quote_request = DB::table('VENDOR_QUOTE_REQUESTS')
            ->leftJoin('vendors', 'vendors.id', '=', 'VENDOR_QUOTE_REQUESTS.vendor_id')
            ->select('VENDOR_QUOTE_REQUESTS.*', 'vendors.id as ven_id', 'vendors.name', 'vendors.email',)
            ->where('VENDOR_QUOTE_REQUESTS.purchase_req_id', '=', $id)
            ->get();
        return view('purchase_requests.edit', ['purchase_request' => $purchase_request, 'purchase_request_notes' => $purchase_request_notes, 'vendor_quote_request' => $vendor_quote_request]);
    }

    public function noteStore(Request $request)
    {
        $user_id = Auth::user()->emp_id;
        $values = array(
            'pr_id' => $request->pr_id,
            'emp_id' => $user_id,
            'note' => $request->note,
        );
        $status =  DB::table('PURCHASE_REQUESTS_NOTES')->insert($values);
        return redirect()->back();
    }

    public function deanRecom(Request $request)
    {
        DB::table('VENDOR_QUOTE_REQUESTS')
            ->where('id', $request->id)
            ->limit(1)  //
            ->update(array('DEAN_REFERRAL' => 1, 'updated_at' => Carbon::now()));
        return redirect()->back();
    }

    public function pcApproval(Request $request)
    {
        foreach ($request->selectedValues as $item) {
            $v_quote =   DB::table('VENDOR_QUOTE_REQUESTS')->where('id', '=', $item)->first();
            $pr_item =   DB::table('PURCHASE_REQUESTS_ITEMS')->where('id', '=', $v_quote->purchase_req_id)->first();
            //dd($pr_item);
            $request_status = array(
                'indent_id' => $pr_item->indent_id,
                'indent_item_id' => $pr_item->id,
                'status' => 'Vendor Quote Approved',
                'approved_by' => Auth::user()->emp_id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            );
            DB::table('WEB_WAREHOUSE_INDENT_PURCHASE_ITEMS_STATUSES')->insert($request_status);

            DB::table('VENDOR_QUOTE_REQUESTS')
                ->where('id', $item)
                ->limit(1)  //
                ->update(array('PURCHASE_COMMITTEE_STATUS' => 1,  'updated_at' => Carbon::now()));
        }
        //
        //        DB::table('VENDOR_QUOTE_REQUESTS')
        //            ->where('id', $request->id)
        //            ->limit(1)  //
        //            ->update(array('PURCHASE_COMMITTEE_STATUS' => 1,  'updated_at' => Carbon::now()));
        return 1;
    }

    public function finApproval(Request $request)
    {
        DB::table('PURCHASE_REQUESTS_ITEMS')
            ->where('id', $request->id)
            ->limit(1)  //
            ->update(array('FINANCE_STATUS' => 1, 'FINANCE_APPROVED_AT' => Carbon::now()));
        return redirect()->back();
    }
    public function adminApprove(Request $request)
    {
        DB::table('PURCHASE_REQUESTS_ITEMS')
            ->where('id', $request->id)
            ->limit(1)  //
            ->update(array('ADMIN_APPROVAL' => 1));
        return redirect()->back();
    }

    public function purchaseApprove(Request $request)
    {
        foreach ($request->selectedValues as $item) {
            DB::table('VENDOR_QUOTE_REQUESTS')
                ->where('id', $item)
                ->limit(1)  //
                ->update(array('PURCHASE_STATUS' => 1, 'updated_at' => Carbon::now()));
        }
        return 1;
    }
}
