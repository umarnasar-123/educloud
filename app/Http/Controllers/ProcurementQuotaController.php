<?php

namespace App\Http\Controllers;

use App\Models\ProcurementQuota;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProcurementQuotaController extends Controller
{
    public function indentQuotaDept()
    {

        //        $prec_quota = DB::select("select * from  WEB_WAREHOUSE_INDENT_ASSIGNED_QUOTAS left join DEPARTMENTS  on DEPARTMENTS.DEPARTMENT_ID = WEB_WAREHOUSE_INDENT_ASSIGNED_QUOTAS.DEPT_ID");
        $departments = DB::select("select DISTINCT WEB_WAREHOUSE_INDENT_ASSIGNED_QUOTAS.DEPT_ID, DEPARTMENTS.DEPARTMENT_ID, DEPARTMENT_NAME from  WEB_WAREHOUSE_INDENT_ASSIGNED_QUOTAS left join DEPARTMENTS  on DEPARTMENTS.DEPARTMENT_ID = WEB_WAREHOUSE_INDENT_ASSIGNED_QUOTAS.DEPT_ID");
        //        dd($departments);
        return view("procurement_quota.indent_list", ['departments' => $departments]);
    }

    public function create()
    {

        $departments = DB::select("select * from  DEPARTMENTS WHERE  DEPARTMENT_ID NOT IN (SELECT DEPT_ID FROM WEB_WAREHOUSE_INDENT_ASSIGNED_QUOTAS )");
        //        $productCategory=DB::select("select * from  product_category");
        //        $products=DB::select("select * from  products LEFT JOIN product_category on products.product_category_id = product_category.product_category_id");
        $products = DB::select("SELECT wp.*,wpc.CATEGORY_NAME, wpc.ID as wp_id FROM WAREHOUSE_ADD_PRODUCTS wp LEFT JOIN WEB_WAREHOUSE_PRODUCT_CATEGORIES wpc ON wp.CATEGORY_ID = wpc.ID");
        //        dd($products->category_name);

        return view("procurement_quota.indent_form", ['departments' => $departments, 'products' => $products]);
    }

    public function store(Request $request)
    {

        $input = $request->all();
        // $key = 0;
        foreach ($input['indent_req_details'] as $key => $req_details_item) {

            // dd($key);

            $id = ProcurementQuota::latest('id')->first();
            if (isset($id) == null) {
                // $id = 1;
                $ids = $key;
            } else {
                $ids = $id->id + 1;
            }
            // dd($id);
            // $ids = $id->id + 1;
            //            dd($ids);
            $quota = ProcurementQuota::create(
                [
                    'id' => $ids,
                    'dept_id' => $request->department_id,
                    'product_id' => $req_details_item['product_id'],
                    'allowed_qty' => $req_details_item['allowed_qty'],
                    'status' => 'active'
                ]
            );

            //            $values = array();
            //            DB::table('WEB_WAREHOUSE_INDENT_ASSIGNED_QUOTA')->insert($values);

        }
        //        return $quota;
        //        indent/quota/list/add
        return  redirect()->to('/indent/quota/list');
    }

    public function view($id)
    {
        $products = DB::table('DEPARTMENTS')->where('DEPARTMENT_ID', $id)
            ->leftJoin('WEB_WAREHOUSE_INDENT_ASSIGNED_QUOTAS', 'WEB_WAREHOUSE_INDENT_ASSIGNED_QUOTAS.DEPT_ID', '=', 'DEPARTMENTS.DEPARTMENT_ID')
            ->leftJoin('WAREHOUSE_ADD_PRODUCTS', 'WAREHOUSE_ADD_PRODUCTS.ID', '=', 'WEB_WAREHOUSE_INDENT_ASSIGNED_QUOTAS.PRODUCT_ID')
            ->get();
        return view("procurement_quota.indent_form_view", ['products' => $products]);
    }

    public function edit($id)
    {
        $departments = DB::select("select * from  DEPARTMENTS WHERE  DEPARTMENT_ID = " . $id . " ");
        //        dd($departments[0]->department_id, $departments[0]->department_name);
        //        dd();
        $products = DB::select("SELECT wp.*,wpc.CATEGORY_NAME, wpc.ID as wp_id FROM WAREHOUSE_ADD_PRODUCTS wp LEFT JOIN WEB_WAREHOUSE_PRODUCT_CATEGORIES wpc ON wp.CATEGORY_ID = wpc.ID WHERE  wp.ID NOT IN (SELECT PRODUCT_ID FROM WEB_WAREHOUSE_INDENT_ASSIGNED_QUOTAS WHERE DEPT_ID = " . $id . " )  ");
        $insertedProduct = DB::select("SELECT wp.*, wpc.DEPT_ID as dpt_id, wpc.PRODUCT_ID as prod_id, wpc.ALLOWED_QTY FROM WAREHOUSE_ADD_PRODUCTS wp LEFT JOIN WEB_WAREHOUSE_INDENT_ASSIGNED_QUOTAS wpc ON wp.ID = wpc.PRODUCT_ID WHERE wpc.DEPT_ID = " . $id . " ");
        //        WEB_WAREHOUSE_INDENT_ASSIGNED_QUOTAS
        //        dd($insertedProduct);
        //        WHERE  DEPARTMENT_ID NOT IN (SELECT DEPT_ID FROM WEB_WAREHOUSE_INDENT_ASSIGNED_QUOTAS )
        return view("procurement_quota.indent_form_edit", ['insertedProduct' => $insertedProduct, 'products' => $products, 'departments' => $departments]);
    }

    public function update(Request $request)
    {
        $input = $request->all();
        //        dd($input['prod'][0]['dept_id']);

        foreach ($input['prod'] as $item) {
            //            dd($item);
            $update = DB::table('WEB_WAREHOUSE_INDENT_ASSIGNED_QUOTAS')
                ->where('dept_id', $item['dept_id'])
                ->where('product_id', $item['product_id'])
                ->update(['allowed_qty' => $item['allowed_qty']]);
        }

        //        $update = DB::table('WEB_WAREHOUSE_INDENT_ASSIGNED_QUOTAS')
        //            ->where('id', 3)
        //            ->where('id', 3)
        //            ->where('id', 3)
        //            ->update(['title' => "Updated Title"]);

        return  redirect()->to('/indent/quota/edit/' . $input['prod'][0]['dept_id']);
    }
}
