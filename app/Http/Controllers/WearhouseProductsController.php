<?php

namespace App\Http\Controllers;

use App\Models\WarehouseAddProduct;
use App\Models\WebWarehouseAddProductStock;
use App\Models\WebWarehouseAddProductVendor;
use App\Models\WebWarehouseIndentRequestItem;
use App\Models\WebWarehouseProductCategory;
use App\Models\WebWarehouseProductSubCategory;
use App\Models\WebWarehouseProductUnits;
use Carbon\Carbon;
use GuzzleHttp\Promise\Create;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class WearhouseProductsController extends Controller
{
    public function addProductFormView()
    {

        $products = WarehouseAddProduct::all();
        $product_code = intval($products->max('id')) + 1;
        $products_categories = WebWarehouseProductCategory::all();
        $products_sub_categories = WebWarehouseProductSubCategory::all();
        $products_units = WebWarehouseProductUnits::all();

        return view('wearhouse_admin.ad_product_add')
            ->with([
                'product_code' => "00" . $product_code,
                'products_categories' => $products_categories,
                'products_sub_categories' => $products_sub_categories,
                'products_units' => $products_units,
            ]);
    }

    public function productList()
    {
        $vendors_list = WebWarehouseAddProductVendor::all();
        $admin_product_list = WarehouseAddProduct::with(['category', 'sub_category', 'sub_category', 'units'])->get();
        return view('wearhouse_admin.ad_product_list')
            ->with([
                'admin_product_list' => $admin_product_list,
                'vendors_list'        =>  $vendors_list
            ]);
    }

    public function store(Request $request)
    {

        $product_code = $request->product_code;
        //$sequence = DB::getSequence();
        //$lastInsertId = $sequence->currentValue('WEARHOUSE_ADD_PRODUCTS_NO');
        $add_product = WarehouseAddProduct::create(
            [
                "PRODUCT_CODE" => $product_code,
                "CATEGORY_ID" => $request->category_id,
                "SUB_CATEGORY_ID" => $request->sub_category_id,
                "UNIT" => $request->unit_id,
                "QUANTITY" => $request->qty,
                "PURCHASE_PRICE" => $request->purchase_price,
                "PRODUCT_DESC" => $request->product_desc,
                "PRODUCT_BAR_CODE" => $product_code,
                "PRODUCT_NAME" => $request->product_name,
                "PRODUCT_IMAGE" => "dummy.png",
                "STATUS" => "Y",
                // "PRODUCT_UPDATED_BY_USER"  =>  $product_code,
                "PRODUCT_TYPE" => $product_code,
            ]
        );

        if ($request->file('product_image')) {
            $file = $request->file('product_image');
            $filename = $product_code . "." . $request->product_image->extension();
            $file->move(public_path('public/assets/images/ware_house/items'), $filename);
            $add_product->product_image = $filename;
            $add_product->save();
        }
        return redirect()->back()->with('success', 'Product Created successfully');
    }

    public function edit(Request $request)
    {
        $ID = $request->id;
        $product = WarehouseAddProduct::with('stock')->find($ID);
        $product_code = $product->product_code;
        $products_categories = WebWarehouseProductCategory::all();
        $products_sub_categories = WebWarehouseProductSubCategory::all();
        $products_units = WebWarehouseProductUnits::all();
        $stock  = $product->stock->sum('qty');
        return view('wearhouse_admin.ad_product_edit')
            ->with([
                'product' => $product,
                'stock' => $stock,
                'product_code' => $product_code,
                'products_categories' => $products_categories,
                'products_sub_categories' => $products_sub_categories,
                'products_units' => $products_units,
            ]);
    }

    public function update($id, Request $request)
    {
        $product = WarehouseAddProduct::find($id);

        $product_code             = $product->product_code;
        $product->product_name    = $request->product_name;
        $product->category_id     = $request->category_id;
        $product->sub_category_id = $request->sub_category_id;
        $product->quantity             = $request->qty;
        $product->purchase_price  = $request->purchase_price;
        $product->unit            = $request->unit_id;
        $product->product_desc    = $request->product_desc;

        if ($request->file('product_image')) {
            $file = $request->file('product_image');
            $filename = $product_code . "." . $request->product_image->extension();
            $file->move(public_path('public/assets/images/ware_house/items'), $filename);
            $product->product_image = $filename;
        }
        $product->save();
        /* $product_stock    =WebWarehouseAddProductStock::where('product_id',$product->id);

        $product_stock= WebWarehouseAddProductStock::create( [
            'product_id'   => $id,
            'cost'   => $request->purchase_price,
            'qty'   => $request->qty,
            'stock'   => "IN",
        ]);*/

        return redirect()->back()->with('success', 'Product Updated successfully');
    }

    public function product_stock_add(Request $request)
    {
        $input  = $request->all();
        $product_stock = WebWarehouseAddProductStock::create([
            'vendor_id' => $input['modal_vendor_id'],
            'product_id' => $input['modalProductId'],
            'qty' => +$input['modal_stock'],
            'stock' => "IN",
        ]);
        return redirect()->back()->with('success', 'Stock Added successfully');
    }

    public function getProductById(Request $request)
    {

        $product_id = $request->product_id;
        //        dd($product_id);
        $product = DB::select("SELECT wp.*,wpu.UNIT_NAME,wpc.CATEGORY_NAME FROM  WAREHOUSE_ADD_PRODUCTS wp ,WEB_WAREHOUSE_PRODUCT_UNITS wpu,WEB_WAREHOUSE_PRODUCT_CATEGORIES wpc
                                     WHERE wp.UNIT=wpu.ID(+) AND wp.CATEGORY_ID=wpc.ID(+) AND wp.ID=$product_id");
        $stock   = WebWarehouseAddProductStock::where('product_id', $product_id)->sum('qty');
        $session = session()->all();
        $dept_id = $session['userinfo']->department_id;
        $assignedQuota = DB::table('WEB_WAREHOUSE_INDENT_ASSIGNED_QUOTAS')->where("product_id", "=", $product_id)->get();
        //        dd($assignedQuota);
        //        $reqItem = WebWarehouseIndentRequestItem::latest('id')->where('product_id', '=', $product_id)->first();
        $d1 = strval(date('Y-M-01'));
        $d2 = date('Y-M-t');
        //        dd($product_id);
        $checklaststatus = WebWarehouseIndentRequestItem::where('product_id', '=', $product_id)
            ->where('ind_date', '>=', $d1)
            ->where('ind_date', '<=', $d2)
            ->where('dept_id', '=', $dept_id)
            ->orderBy('ID', 'desc')
            ->first();
        //        $id = $reqItem->id;

        $lastId = '';
        //        dd($checklaststatus);
        if (isset($reqItem->id) && $reqItem->id) {
            $lastId = $reqItem->id;
            //            $checklaststatus = WebWarehouseIndentRequestItem::where('ID', '>=', $reqItem->id)
            //                ->where('ind_date', '>=', $d1)
            //                ->where('ind_date', '<=', $d2)
            //                ->where('dept_id', '=', $dept_id)
            //                ->orderBy('ID', 'asc')
            //                ->first();
            //            $checklaststatus = DB::select("SELECT * FROM WEB_WAREHOUSE_INDENT_REQUEST_ITEMS where ID = ".$lastId." and  ind_date <= ".$d1." and  ind_date >= ".$d2." and DEPT_ID = ".$dept_id." and ROWNUM = 1  ORDER BY ID DESC");
        }

        //        dd($checklaststatus);
        //         $checklaststatus = DB::select("SELECT * FROM WEB_WAREHOUSE_INDENT_REQUEST_ITEMS where ID = ".$lastId." and DEPT_ID = ".$dept_id." and ROWNUM = 1  ORDER BY ID DESC");

        //        $d1 = strval(date('Y-M-01'));
        //        $d2= date('Y-M-t');

        $issued_qty = WebWarehouseIndentRequestItem::where('ind_date', '>=', $d1)
            ->where('ind_date', '<=', $d2)
            ->where('dept_id', '=', $dept_id)
            ->where('product_id', '=', $product_id)
            ->get();
        //        $d = DB::enableQueryLog();
        $issuedQtySum = 0;
        $remQtySum = 0;
        for ($i = 0; $i < count($issued_qty); $i++) {
            $issuedQtySum += $issued_qty[$i]->issued_qty;
            //            $remQtySum += $issued_qty[$i]->remaining_qty;
        }
        $assignQuota = 0;
        if (isset($assignedQuota[0]->allowed_qty) && $assignedQuota[0]->allowed_qty) {
            $assignQuota = $assignedQuota[0]->allowed_qty;
        }
        $lastStatus = '';
        if (isset($checklaststatus->status) && $checklaststatus->status) {
            $lastStatus = $checklaststatus->status;
        }
        //        dd($checklaststatus->status);
        if ($product) {

            $json = array(
                'success' => true,
                'product' => $product[0],
                'stock' => $stock,
                'availedQtySum' => $issuedQtySum,
                'issuedQtySum' => $assignQuota,
                'remQtySum' => $issuedQtySum,
                'laststatus' => $lastStatus,
            );
        } else {
            $json = array(
                'success' => false,
                'post' => $request->input,
                'error' => "error_invalid_product"
            );
        }

        echo json_encode($json);
        exit;
    }

    public function getProductByCode(Request $request)
    {

        $product_code = $request->product_code;

        $product = DB::select("SELECT wp.*,wpu.UNIT_NAME,wpc.CATEGORY_NAME FROM  WAREHOUSE_ADD_PRODUCTS wp ,WEB_WAREHOUSE_PRODUCT_UNITS wpu,WEB_WAREHOUSE_PRODUCT_CATEGORIES wpc
                                    WHERE wp.UNIT=wpu.ID(+) AND wp.CATEGORY_ID=wpc.ID(+) AND wp.PRODUCT_CODE=$product_code");
        $stock   = WebWarehouseAddProductStock::where('product_id', $product[0]->id)->sum('qty');

        if ($product) {
            $filter = array(
                'product_id' => $product[0]->id,
            );

            $json = array(
                'success' => true,
                'product' => $product[0],
                'stock' => $stock,
            );
        } else {
            $json = array(
                'success' => false,
                'error' => "error invalid product"
            );
        }

        echo json_encode($json);
        exit;
    }

    public function QSProduct()
    {
        $html = '';
        //$html .= '<div class="table-responsive">';
        $html .= '  <table id="QSDataTable" class="table table-bordered  table-sm " style="text-align: center;">';
        $html .= '      <thead>';
        $html .= '      <tr>';
        $html .= '          <th class="text-center">Action</th>';
        $html .= '          <th class="text-center">Item Code</th>';
        $html .= '          <th class="text-center">Item Name</th>';
        $html .= '          <th class="text-center">Category Name</th>';
        $html .= '          <th class="text-center">Unit</th>';
        $html .= '          <th class="text-center">Image</th>';
        $html .= '      </tr>';
        $html .= '      </thead>';
        $html .= '      <tbody>';
        $html .= '      </tbody>';
        $html .= '  </table>';
        //$html .= '</div>';

        $json = array(
            'success' => true,
            'title' => 'Products',
            'html' => $html
        );

        echo json_encode($json);
        exit;
    }

    public function QuickSearchProduct(Request $request)
    {
        $products = DB::select("SELECT wp.*,wpu.UNIT_NAME,wpc.CATEGORY_NAME FROM  WAREHOUSE_ADD_PRODUCTS wp ,WEB_WAREHOUSE_PRODUCT_UNITS wpu,WEB_WAREHOUSE_PRODUCT_CATEGORIES wpc
                                    WHERE wp.UNIT=wpu.ID(+) AND wp.CATEGORY_ID=wpc.ID(+)");
        return DataTables::of($products)
            ->addIndexColumn()
            ->addColumn('action', function ($product) {
                $stock   = WebWarehouseAddProductStock::where('product_id', $product->id)->sum('qty');

                $data = array(
                    'product_id' => $product->id,
                    'category_name' => $product->category_name,
                    'product_name' => $product->product_name,
                    'product_code' => $product->product_code,
                    'stock' => $stock,
                    'unit' => ($product->unit_name != null) ? $product->unit_name : "NA",
                );

                if (isset($_GET['callback']) && $_GET['callback'] != '') {
                    $strAction = '<button type="button" class="btn btn-success btn-xs" onclick="' . $_GET['callback'] . '(this);"';
                } else {
                    $strAction = '<button type="button" class="btn btn-success btn-xs" onclick="setProductInformation(this);"';
                }
                $strAction .= 'data-element="' . $_GET['element'] . '" ';
                $strAction .= 'data-field="' . $_GET['field'] . '" ';
                foreach ($data as $c => $v) {
                    $strAction .= 'data-' . $c . '="' . $v . '" ';
                }
                if ($product->product_image != "dummy.png" && $product->product_image != null) {
                    $img    = $product->product_image;
                } else {
                    $img    = 'dummy.png';
                }
                $strAction .= 'data-img="' . $img . '" ';
                $strAction .= '>Add</button>';
                return $strAction;
            })
            ->editColumn('PRODUCT_CODE', function ($product) {
                return "<span>" . $product->product_code . "</span>";
            })
            ->editColumn('PRODUCT_NAME', function ($product) {
                return "<span>" . $product->product_name . "</span>";
            })
            ->addColumn('UNIT', function ($product) {
                if ($product->unit_name != null) {
                    $unit = "<span>" . $product->unit_name . "</span>";
                } else {
                    $unit = "NA";
                }
                return $unit;
            })
            ->addColumn('CATEGORY_NAME', function ($product) {
                return "<span>" . $product->category_name . "</span>";
            })
            ->addColumn('IMG', function ($product) {
                if ($product->product_image != "dummy.png" && $product->product_image != null) {
                    $img    = '<img src="../public/assets/images/ware_house/items/' . $product->product_image . '" width="80">';
                } else {
                    $img    = '<img src="../public/assets/images/ware_house/items/dummy.png" width="80"}}" alt="iMac" width="80">';
                }
                return $img;
            })
            ->escapeColumns([])
            ->rawColumns(['unit', 'action', 'IMG', 'CATEGORY_NAME'])
            ->make(true);
    }
}
