<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
// use Barryvdh\DomPDF\Facade\Pdf;

class InvertoryController extends Controller
{
    //Inventory Setup

    //Inventory Warehouse

    public function warehouseCreate()
    {
        $warehouses = DB::table('warehouses')->select('*')->orderByDesc('warehouse_id')->get();
        return view('accounts.finance.inventory_setup.warehouse.create', compact('warehouses'));

    }

    public function warehouseAjax()
    {
        $warehouses = DB::table('warehouses')->select('*')->orderByDesc('warehouse_id')->get();
        return response()->json(['warehouses' => $warehouses]);
    }


    public function warehouseStore(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'warehouse_name' => 'required|unique:warehouses,warehouse_name|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()->toArray()
            ]);
        }


        try {
            DB::beginTransaction();

            $h_id = DB::table('warehouses')->insertGetId([
                'warehouse_id' => DB::table('warehouses')->max('warehouse_id') + 1 ?? 1,
                'warehouse_name' => $request->warehouse_name,
                'created_at' => now(),
                'created_by' => Auth::user()->emp_id,
            ], 'WAREHOUSE_ID');

            DB::commit();

            $warehouses = DB::table('warehouses')->select('*')->get();

            return response()->json([
                'status' => true,
                'message' => 'Successfully Warehouses Created',
                'inventory' => $warehouses
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ]);
        }
    }
    public function warehouseEdit($warehouse_id)
    {
        $warehouse = DB::table('warehouses')->where('warehouse_id', $warehouse_id)->first();

        if (!$warehouse) {
            return response()->json([
                'status' => false,
                'message' => 'Warehouse not found'
            ]);
        }

        return response()->json([
            'status' => true,
            'warehouse' => $warehouse
        ]);
    }
    public function warehouseUpdate(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'warehouse_name' => 'required|max:255|unique:warehouses,warehouse_name,' . $request->warehouse_id . ',warehouse_id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()->toArray()
            ]);
        }

        try {
            DB::table('warehouses')
                ->where('warehouse_id', $request->warehouse_id)
                ->update([
                    'warehouse_name' => $request->warehouse_name,
                    'updated_at' => now(),
                    'updated_by' => Auth::user()->emp_id
                ]);

            return response()->json([
                'status' => true,
                'message' => 'Warehouse updated successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ]);
        }
    }

    //PRODUCTS
    public function ProductsCreate()
    {

        $cat_list = DB::select('select product_category,product_category_id from product_category');
        $sub_cat_list = DB::select(' select * from product_sub_category');
        $products = DB::table('products as a')
            ->leftJoin('product_category as b', 'a.PRODUCT_CATEGORY_ID', '=', 'b.PRODUCT_CATEGORY_ID')
            ->leftJoin('product_sub_category as c', 'a.PRODUCT_SUB_CATEGORY_ID', '=', 'c.PRODUCT_SUB_CATEGORY_ID')
            ->select('a.*', 'b.product_category', 'c.product_sub_category')
            ->orderByDesc('PRODUCT_ID')
            ->get();

        // dd($products);

        return view('accounts.finance.inventory_setup.products.create', compact('cat_list', 'sub_cat_list', 'products'));

    }

    public function ProductsAjax()
    {
        $products = DB::table('products as a')
            ->leftJoin('product_category as b', 'a.PRODUCT_CATEGORY_ID', '=', 'b.PRODUCT_CATEGORY_ID')
            ->leftJoin('product_sub_category as c', 'a.PRODUCT_SUB_CATEGORY_ID', '=', 'c.PRODUCT_SUB_CATEGORY_ID')
            ->select('a.*', 'b.product_category', 'c.product_sub_category')
            ->orderByDesc('PRODUCT_ID')
            ->get();

        return response()->json(['products' => $products]);
    }
    public function ProductsStore(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'product_category_id' => 'required',
            'product_sub_category_id' => 'required',
            'product_name' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()->toArray()
            ]);
        }

        try {
            DB::beginTransaction();

            // Insert product data and get the inserted product ID
            $h_id = DB::table('products')->insertGetId([
                'product_id' => DB::table('products')->max('product_id') + 1 ?? 1,
                'product_category_id' => $request->product_category_id,
                'product_sub_category_id' => $request->product_sub_category_id,
                'product_name' => $request->product_name,
                'created_at' => now(),
                'created_by' => Auth::user()->emp_id,
                'status' => 'Active',
            ], 'product_id');

            DB::commit();

            $products = DB::table('products')->select('*')->get();

            return response()->json([
                'status' => true,
                'message' => 'Successfully Product Created',
                'products' => $products
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ]);
        }
    }

    public function productEdit($product_id)
    {
        $product = DB::table('products')->where('product_id', $product_id)->first();

        if (!$product) {
            return response()->json([
                'status' => false,
                'message' => 'Product not found'
            ]);
        }

        // Fetch subcategories
        $subCategories = DB::table('product_sub_category')
            ->select('product_sub_category_id', 'product_sub_category');

        if (!empty($product->product_sub_category_id)) {
            $subCategories->where('product_category_id', $product->product_category_id);
        }

        $subCategories = $subCategories->get();

        // Generate subcategory dropdown
        $subCatDropdown = '<option value="">------ Select Sub Category ------</option>';
        foreach ($subCategories as $subCategory) {
            $selected = ($product->product_sub_category_id == $subCategory->product_sub_category_id) ? 'selected' : '';
            $subCatDropdown .= '<option value="' . $subCategory->product_sub_category_id . '" ' . $selected . '>' . $subCategory->product_sub_category . '</option>';
        }

        return response()->json([
            'status' => true,
            'product' => $product,
            'subCatDropdown' => $subCatDropdown
        ]);
    }

    public function productUpdate(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'product_id' => 'required|exists:products,product_id',
            'product_category_id' => 'required',
            'product_sub_category_id' => 'required',
            'product_name' => 'required|max:255|unique:products,product_name,' . $request->product_id . ',product_id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()->toArray()
            ]);
        }

        try {
            DB::table('products')
                ->where('product_id', $request->product_id)
                ->update([
                    'product_category_id' => $request->product_category_id,
                    'product_sub_category_id' => $request->product_sub_category_id,
                    'product_name' => $request->product_name,
                    'updated_at' => now(),
                    'updated_by' => Auth::user()->emp_id
                ]);

            return response()->json([
                'status' => true,
                'message' => 'Product Updated Successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ]);
        }
    }

    //PURCHASE INVOICE

    public function purchaseInvoiceAjax(Request $request)
    {

        $purchaseVouchers = DB::table('purchase_voucher as a')
            ->select(
                'a.purchase_id',
                'a.invoice_no',
                'a.received_by',
                'a.narration',
                'a.transaction_date',
                'a.entry_user',
                'a.supplier_id',
                DB::raw("(SELECT detail_account_title FROM detail_chart_of_accounts WHERE detail_account_id = a.supplier_id) as Supplier"),
                DB::raw("(SELECT warehouse_name FROM warehouses WHERE warehouse_id = a.warehouse_id) as Warehouse"),
                DB::raw("(SELECT ROUND(SUM(qty * purchase_price), 2) FROM purchase WHERE purchase_id = a.purchase_id) as Grand_Amount"),
                'p.project_id',
                'p.project'
            )
            ->leftJoin('projects as p', 'p.project_id', '=', 'a.project_id')
            ->orderByDesc('a.purchase_id')
            ->get();
        return response()->json(['purchaseVouchers' => $purchaseVouchers]);

    }



    public function deletePurchase(Request $request)
    {
        $purchaseId = $request->purchase_id;

        $purchaseExists = DB::table('purchase')->where('purchase_id', $purchaseId)->exists();

        if ($purchaseExists) {
            DB::table('purchase')->where('purchase_id', $purchaseId)->delete();
        }

        $deleted = DB::table('purchase_voucher')->where('purchase_id', $purchaseId)->delete();

        if ($deleted) {
            return response()->json([
                'status' => 'success',
                'message' => 'Purchase Invoice deleted successfully.'
            ]);
        } else {
            return response()->json([
                'status' => 'error',
                'message' => 'No records found for this Purchase ID.'
            ]);
        }
    }





    public function purchaseInvoice(Request $request)
    {

        $app_user = Auth::user()->emp_id;
        $warehouses = DB::table('warehouses')
            ->whereIn('warehouse_id', function ($query) use ($app_user) {
                $query->select('warehouse_id')
                    ->from('warehouse_accessible_to_user')
                    ->where('emp_id', $app_user);
            })
            ->orderBy('warehouse_id')
            ->get();
        $projects = DB::table('projects')->get();


        $max_id = DB::table('purchase_voucher')->max('purchase_id');


        $fromDate = $request->from_date;
        $toDate = $request->to_date;
        $purchaseId = $request->purchase_id;

        $query = DB::table('purchase_voucher as a')
            ->select(
                'a.purchase_id',
                'a.invoice_no',
                'a.received_by',
                'a.narration',
                'a.transaction_date',
                'a.entry_user',
                'a.supplier_id',
                DB::raw("(SELECT detail_account_title FROM detail_chart_of_accounts WHERE detail_account_id = a.supplier_id) as Supplier"),
                DB::raw("(SELECT warehouse_name FROM warehouses WHERE warehouse_id = a.warehouse_id) as Warehouse"),
                DB::raw("(SELECT ROUND(SUM(qty * purchase_price), 2) FROM purchase WHERE purchase_id = a.purchase_id) as Grand_Amount"),
                'p.project_id',
                'p.project'
            )
            ->leftJoin('projects as p', 'p.project_id', '=', 'a.project_id');

        if ($fromDate && $toDate) {
            $query->whereBetween('a.transaction_date', [$fromDate, $toDate]);
        } elseif ($fromDate) {
            $query->where('a.transaction_date', '>=', $fromDate);
        } elseif ($toDate) {
            $query->where('a.transaction_date', '<=', $toDate);
        }

        if ($purchaseId) {
            $query->where('a.purchase_id', $purchaseId);
        }

        $purchaseVouchers = $query->orderByDesc('a.purchase_id')->get();

        $products = DB::table('products')
            ->select('product_id', 'product_name')
            ->whereNotNull('product_name')
            ->get();


        return view('accounts.finance.inventory_invoices.purchase_invoice.create', compact('products', 'purchaseVouchers', 'warehouses', 'projects', 'max_id'));

    }

    public function getProductsForPurchaseInvoice(Request $request)
{
    $search = strtoupper($request->input('search'));

    $products = DB::table('products')
        ->where(DB::raw('UPPER(product_name)'), 'LIKE', "%{$search}%") 
        ->select('product_id', 'product_name')
        ->limit(10) 
        ->get();

        // dd($products);

    return response()->json($products);
}

    public function storePurchaseInvoice(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'purchase_date' => 'required',
            'invoice_no' => 'required',
            'project_id' => 'required',
            'warehouse_id' => 'required',
            'received_by' => 'required',
            'narration' => 'nullable',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()->toArray()
            ]);
        }
        $purchaseId = (DB::table('purchase_voucher')->max('purchase_id') ?? 0) + 1;
        try {
            DB::beginTransaction();
            $invoiceId = DB::table('purchase_voucher')->insert([
                'purchase_id' => $purchaseId,
                'transaction_date' => $request->purchase_date,
                'project_id' => $request->project_id,
                'warehouse_id' => $request->warehouse_id,
                'received_by' => $request->received_by,
                'narration' => $request->narration,
                'entry_user' => Auth::user()->emp_id,
                'entry_time' => now()->format('H:i:s'),
            ]);


            DB::commit();

            return response()->json([
                'status' => true,
                'message' => 'Purchase Invoice Created Successfully',
                'purchaseId' => $purchaseId
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ]);
        }
    }


    // Helper method to generate unique barcode
    private function generateUniqueBarcode($purchaseId, $productId)
    {
        $firstNumber = $this->generateRandomNumber();
        $lastNumber = $this->generateRandomNumber();
        return $firstNumber . '-' . $lastNumber;
    }

    private function generateRandomNumber()
    {
        return rand(100, 999);
    }

    public function fetchProducts(Request $request)
    {
        // Debugging request, you can remove this later

        // Fetch products for the given purchase ID
        $products = DB::table('purchase as p')
            ->leftJoin('products as pr', 'p.product_id', '=', 'pr.product_id')
            ->where('p.purchase_id', $request->purchaseId)
            ->select(
                'p.sno',
                'pr.product_name as product',
                'p.description',
                'p.purchase_id',
                'p.product_id',
                'p.barcode_id',
                'p.purchase_price',
                'p.qty',
                DB::raw('p.purchase_price * p.qty as net_amt')
            )
            ->get();
        // dd($products); 

        return response()->json(['data' => $products]);
    }

    public function updatePurchaseInvoiceProducts(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'purchase_id' => 'required',
            'product_id' => 'required',
            'description' => 'nullable',
            'quantity' => 'required',
            'purchase_price' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'message' => 'Validation failed']);
        }

        try {

            $updated = DB::table('purchase')
                ->where('purchase_id', $request->purchase_id)
                ->where('product_id', $request->product_id)
                ->update([
                    'description' => $request->description,
                    'qty' => $request->quantity,
                    'purchase_price' => $request->purchase_price,
                ]);


            if ($updated) {
                return response()->json(['status' => true, 'message' => 'Product updated successfully']);
            } else {
                return response()->json(['status' => false, 'message' => 'No changes detected or record not found']);
            }
        } catch (\Exception $e) {
            \Log::error('Error updating product: ' . $e->getMessage());

            return response()->json(['status' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
    }


    public function deleteProducts(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'purchase_id' => 'required',
            'product_ids' => 'required',
            'product_qty' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => $validator->errors()->first(),
            ], 400);
        }
// dd($request->all());
        $saleIds = $request->purchase_id;
        $productIds = $request->product_ids;
        $productQty = $request->product_qty;

        DB::beginTransaction();
        try {
            $deletedRows = DB::table('purchase')
                ->whereIn('purchase_id', $saleIds)
                ->whereIn('product_id', $productIds)
                ->whereIn('qty', $productQty)
                ->delete();

            if ($deletedRows > 0) {
                DB::commit();

                return response()->json([
                    'status' => 'success',
                    'message' => 'Products deleted successfully.',
                    'deleted_rows' => $deletedRows,
                ]);
            } else {
                DB::rollBack();
                return response()->json([
                    'status' => 'error',
                    'message' => 'No products found to delete.',
                ], 404);
            }
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => 'error',
                'message' => 'An error occurred while deleting the products: ' . $e->getMessage(),
            ], 500);
        }
    }



    public function storePurchaseInvoiceProducts(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'purchase_id' => 'required',
            'product_id' => 'required',
            'description' => 'nullable',
            'quantity' => 'required',
            'purchase_price' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'message' => 'Validation failed']);
        }

        try {

            $insert = DB::table('purchase')
                ->where('purchase_id', $request->purchase_id)
                ->where('product_id', $request->product_id)
                ->update([
                    'description' => $request->description,
                    'qty' => $request->quantity,
                    'purchase_price' => $request->purchase_price,
                ]);

                $sno = DB::table('purchase')->where('purchase_id', $request->purchase_id)->max('sno');
                $sno = $sno !== null ? $sno + 1 : 1;

                $barcodeId = DB::table('purchase')->where('product_id', $request->product_id)->get('barcode_id');
                // dd($barcodeId);



                $maxBarcodeId = collect($barcodeId)
                    ->pluck('barcode_id')
                    ->sortByDesc(function ($barcode) {
                        return (int) explode('-', $barcode)[1];
                    })
                    ->first();
// dd($maxBarcodeId);
                list($prefix, $number) = explode('-', $maxBarcodeId);

                $newBarcodeId = $prefix . '-' . ($number + 1);

                $insert = DB::table('purchase')
                ->where('purchase_id', $request->purchase_id)
                ->insert([
                    'sno' => $sno,
                    'purchase_id' => $request->purchase_id,
                    'product_id' => $request->product_id,
                    'description' => $request->description,
                    'barcode_id' => $newBarcodeId,
                    'qty' => $request->quantity,
                    'purchase_price' => $request->purchase_price,
                ]);

            if ($insert) {
                return response()->json(['status' => true, 'message' => 'Product added successfully']);
            } else {
                return response()->json(['status' => false, 'message' => 'Product not inserted']);
            }
        } catch (\Exception $e) {
            \Log::error('Error inserting product: ' . $e->getMessage());

            return response()->json(['status' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
    }

    //SALE INVOICE

    public function saleInvoiceAjax(Request $request)
    {

        $saleVouchers = DB::table('sale_voucher as a')
            ->select(
                'a.sale_id',
                'a.invoice_no',
                'a.received_by',
                'a.transaction_date',
                'a.entry_user',
                'a.narration',
                DB::raw("(SELECT department_name FROM departments WHERE department_id = a.department_id) as Department"),
                DB::raw("(SELECT warehouse_name FROM warehouses WHERE warehouse_id = a.warehouse_id) as Warehouse"),
                DB::raw("(SELECT ROUND(SUM(qty * sale_price), 2) FROM sale WHERE sale_id = a.sale_id) as Grand_Amount"),
                'project'
            )
            ->leftJoin('projects as p', 'p.project_id', '=', 'a.project_id')
            ->orderByDesc('a.sale_id')->get();

        return response()->json(['saleVouchers' => $saleVouchers]);

    }
    public function saleInvoice(Request $request)
    {

        $app_user = Auth::user()->emp_id;

        $projects = DB::select("
        SELECT project, project_id
        FROM projects
        WHERE project_id IN (
            SELECT project_id FROM table(populate_projects(?))
        )
        ORDER BY project_id
    ", [$app_user]);

        $departments = DB::select("
    SELECT department_name, department_id
    FROM departments
    WHERE department_id IN (
        SELECT department_id FROM departments_accessible_in_sale
        WHERE emp_id = ?
    )
    ORDER BY department_id
", [$app_user]);


        // dd($departments);

        $warehouses = DB::table('warehouses')
            ->whereIn('warehouse_id', function ($query) use ($app_user) {
                $query->select('warehouse_id')
                    ->from('warehouse_accessible_to_user')
                    ->where('emp_id', $app_user);
            })
            ->orderBy('warehouse_id')
            ->get();

        // Get input filters from the request
        $fromDate = $request->from_date;
        $toDate = $request->to_date;
        $saleId = $request->sale_id;

        $query = DB::table('sale_voucher as a')
            ->select(
                'a.sale_id',
                'a.invoice_no',
                'a.received_by',
                'a.transaction_date',
                'a.entry_user',
                'a.narration',
                DB::raw("(SELECT department_name FROM departments WHERE department_id = a.department_id) as Department"),
                DB::raw("(SELECT warehouse_name FROM warehouses WHERE warehouse_id = a.warehouse_id) as Warehouse"),
                DB::raw("(SELECT ROUND(SUM(qty * sale_price), 2) FROM sale WHERE sale_id = a.sale_id) as Grand_Amount"),
                'project'
            )->leftJoin('projects as p', 'p.project_id', '=', 'a.project_id');

        if ($fromDate && $toDate) {
            $query->whereBetween('a.transaction_date', [$fromDate, $toDate]);
        } elseif ($fromDate) {
            $query->where('a.transaction_date', '>=', $fromDate);
        } elseif ($toDate) {
            $query->where('a.transaction_date', '<=', $toDate);
        }

        if ($saleId) {
            $query->where('a.sale_id', $saleId);
        }

        $saleVouchers = $query->orderByDesc('a.sale_id')->get()->toArray();

        // $products = DB::table('products')
//     ->select('product_id', 'product_name')
//     ->whereNotNull('product_name') 
//     ->get();


        // $products = DB::select("
//     SELECT 
//         product_name,
//         description,
//         barcode_id,
//         qty
//     FROM products
//     JOIN stock ON products.product_id = stock.product_id
//     WHERE qty > 0
//     ORDER BY product_name
// ");



        // dd($products);
        return view('accounts.finance.inventory_invoices.sale_invoice.create', compact('saleVouchers', 'warehouses', 'projects', 'departments'));

    }
    public function getProducts(Request $request)
    {
        $search = $request->input('search');

        $query = "
        SELECT 
            products.product_id AS id,
            product_name,
            description,
            barcode_id,
            qty
        FROM products
        JOIN stock ON products.product_id = stock.product_id
        WHERE qty > 0
        AND stock.warehouse_id = 2
    ";
    if (!empty($search)) {
        $query .= " AND (LOWER(product_name) LIKE LOWER(?) OR LOWER(description) LIKE LOWER(?) OR barcode_id LIKE ?)";
        $searchTerm = "%".strtolower($search)."%";
        $products = DB::select($query, [$searchTerm, $searchTerm, $searchTerm]);
    } else {
        $query .= " ORDER BY product_name LIMIT 10";
        $products = DB::select($query);
    }

        return response()->json($products);
    }


    public function fetchProductsForSale(Request $request)
    {
        // dd($request->saleId);

        $sales = DB::table('sale as a')
            ->select(
                'a.SNO',
                'a.BARCODE_ID',
                'a.SALE_ID',
                'a.PRODUCT_ID',
                DB::raw('(SELECT product_name FROM products WHERE product_id = a.product_id) AS Product'),
                'a.BARCODE_ID AS BC',
                DB::raw('(SELECT Description FROM purchase WHERE barcode_id = a.barcode_id) AS Description'),
                'a.QTY',
                'a.QTY AS qty_display',
                'a.SALE_PRICE',
                'a.SALE_PRICE AS sale_price_display',
                DB::raw('a.SALE_PRICE * COALESCE(a.QTY, 1) AS net')
            )
            ->where('a.SALE_ID', $request->saleId)
            ->get();

        // dd($sales); 

        return response()->json(['data' => $sales]);
    }


    public function deleteSaleInvoice(Request $request)
    {
        $saleId = $request->sale_id;

        $purchaseExists = DB::table('sale')->where('sale_id', $saleId)->exists();

        if ($purchaseExists) {
            DB::table('sale')->where('sale_id', $saleId)->delete();
        }

        $deleted = DB::table('sale_voucher')->where('sale_id', $saleId)->delete();

        if ($deleted) {
            return response()->json([
                'status' => 'success',
                'message' => 'Sale Invoice deleted successfully.'
            ]);
        } else {
            return response()->json([
                'status' => 'error',
                'message' => 'No records found for this Sale ID.'
            ]);
        }
    }


    public function storeSaleInvoiceProducts(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'sale_id' => 'required',
            'product_id' => 'required',
            'quantity' => 'required|numeric',
        ]);
        if ($validator->fails()) {
            return response()->json(['status' => false, 'message' => 'Validation failed']);
        }

        $saleId = $request->input('sale_id');
        $productInput = $request->input('product_id');
        $prodId = $request->input('prod_id');
        $qty = $request->input('quantity');

        try {
            if (strpos($productInput, '(') !== false && strpos($productInput, ')') !== false && $qty > 0) {
                $product = str_replace(' ', '', $productInput);
                preg_match_all('/\((.*?)\)/', $product, $matches);

                $barcodeId = DB::table('purchase')->where('product_id', $prodId)->get('barcode_id');
                // dd($barcodeId);



                $maxBarcodeId = collect($barcodeId)
                    ->pluck('barcode_id')
                    ->sortByDesc(function ($barcode) {
                        return (int) explode('-', $barcode)[1];
                    })
                    ->first();

                list($prefix, $number) = explode('-', $maxBarcodeId);

                $newBarcodeId = $prefix . '-' . ($number + 1);


                $productQty = $matches[1][1];

                $updatedSalePrice = isset($matches[1][2]) ? $matches[1][2] : null;

                $productId = substr($barcodeId, 0, strpos($barcodeId, '-'));
                if ($qty <= $productQty) {

                    $sno = DB::table('sale')->where('sale_id', $saleId)->max('sno');
                    $sno = $sno !== null ? $sno + 1 : 1;

                    $salePrice = DB::table('purchase')->where('barcode_id', $maxBarcodeId)->value('purchase_price');
                    if ($salePrice === null) {
                        $salePrice = 0;
                    }
                    // dd($sno,$saleId,$prodId,$maxBarcodeId,$qty,$salePrice);

                    DB::table('sale')->insert([
                        'sno' => $sno,
                        'sale_id' => $saleId,
                        'product_id' => $prodId,
                        'barcode_id' => $maxBarcodeId,
                        'qty' => $qty,
                        'sale_price' => $salePrice
                    ]);

                    $request->merge(['product_id' => null, 'quantity' => null]);

                    return response()->json(['status' => true, 'message' => 'Product added successfully']);
                } else {
                    return response()->json([
                        'status' => false,
                        'message' => 'Error: Invalid quantity: Required quantity exceeds available stock.'
                    ], 400);
                }


            } else {
                throw new \Exception("Invalid input: Missing required fields.");
            }
        } catch (\Exception $e) {
            return response()->json(['status' => false, 'message' => 'Error: ' . $e->getMessage()], 400);
        }
    }


    public function deleteSelectedProducts(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'sale_id' => 'required',
            'product_ids' => 'required',
            'product_qty' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => $validator->errors()->first(),
            ], 400);
        }

        $saleIds = $request->sale_id;
        $productIds = $request->product_ids;
        $productQty = $request->product_qty;

        DB::beginTransaction();
        try {
            $deletedRows = DB::table('sale')
                ->whereIn('sale_id', $saleIds)
                ->whereIn('product_id', $productIds)
                ->whereIn('qty', $productQty)
                ->delete();

            if ($deletedRows > 0) {
                DB::commit();

                return response()->json([
                    'status' => 'success',
                    'message' => 'Products deleted successfully.',
                    'deleted_rows' => $deletedRows,
                ]);
            } else {
                DB::rollBack();
                return response()->json([
                    'status' => 'error',
                    'message' => 'No products found to delete.',
                ], 404);
            }
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => 'error',
                'message' => 'An error occurred while deleting the products: ' . $e->getMessage(),
            ], 500);
        }
    }



    public function storeSaleInvoice(Request $request)
    {
        // dd(1);
        $validator = Validator::make($request->all(), [
            'sale_date' => 'required',
            // 'invoice_no' => 'required',
            'project_id' => 'required',
            'department_id' => 'required',
            'warehouse_id' => 'required',
            'received_by' => 'required',
            'narration' => 'nullable',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()->toArray()
            ]);
        }
        $saleId = DB::table('sale_voucher')->max('sale_id') ?? 0;
        $saleId = $saleId + 1;

        try {
            DB::beginTransaction();
            $invoiceId = DB::table('sale_voucher')->insert([
                'sale_id' => $saleId,
                'transaction_date' => $request->sale_date,
                'invoice_no' => $request->invoice_no,
                'project_id' => $request->project_id,
                'department_id' => $request->department_id,
                'warehouse_id' => $request->warehouse_id,
                'received_by' => $request->received_by,
                'narration' => $request->narration,
                'entry_user' => Auth::user()->emp_id,
                'entry_time' => now()->format('H:i:s'),
            ]);


            DB::commit();

            return response()->json([
                'status' => true,
                'message' => 'Sale Invoice Created Successfully',
                'saleId' => $saleId
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ]);
        }
    }

    public function purchaseInvoicePdf($id)
    {
        // Fetch purchase invoice details
        $purchase = DB::table('purchase_voucher')
            ->leftJoin('projects', 'projects.project_id', '=', 'purchase_voucher.project_id')
            ->leftJoin('warehouses', 'warehouses.warehouse_id', '=', 'purchase_voucher.warehouse_id')
            ->leftJoin('employees', 'employees.emp_id', '=', 'purchase_voucher.entry_user')
            ->where('purchase_voucher.purchase_id', $id)
            ->select([
                'purchase_voucher.purchase_id',
                'purchase_voucher.transaction_date',
                'purchase_voucher.invoice_no',
                'purchase_voucher.entry_user',
                'purchase_voucher.entry_time',
                'projects.project AS project',
                'warehouses.warehouse_name AS warehouse',
                'employees.emp_name AS entry_user_name'
            ])
            ->first();

        if ($purchase) {
            // Formatting transaction date and time
            $purchase->transaction_date = \Carbon\Carbon::parse($purchase->transaction_date)->format('d-M-y');
            $purchase->entry_time = \Carbon\Carbon::createFromFormat('H:i:s', $purchase->entry_time)->format('h:i A');
            $purchase->purchase_created = "{$purchase->transaction_date} {$purchase->entry_time}";

            // Printed details
            $purchase->printed_on = \Carbon\Carbon::now()->format('d-M-Y h:i A');
            $purchase->printed_by_id = Auth::id();
            $purchase->printed_by_name = Auth::user()->emp_name;
        }

        // Fetch purchase products
        $products = DB::table('purchase')
            ->where('purchase.purchase_id', $id)
            ->select([
                'purchase.product_id',
                DB::raw('(SELECT product_name FROM products WHERE product_id = purchase.product_id) AS product'),
                'purchase.description',
                'purchase.purchase_price',
                'purchase.qty',
                DB::raw('(purchase.purchase_price * purchase.qty) AS net_amount')
            ])
            ->orderBy('product')
            ->get();

        // Calculate grand total
        $products->grand_total = $products->sum('net_amount');

        // Assign products to purchase details
        $purchase->products = $products;

        // Check if purchase data exists
        if (!$purchase) {
            return abort(404, 'Purchase Invoice not found.');
        }

        // Pass data to PDF
        $data = [
            'purchase' => $purchase
        ];
        // dd($data);
        // Generate PDF
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('accounts.finance.inventory_invoices.purchase_invoice.pdf', $data)
            ->setPaper('a4', 'portrait');

        return $pdf->stream('purchase_invoice.pdf');
    }


    public function saleInvoicePdf($id)
    {
        $sales = DB::table('sale_voucher')
            ->leftJoin('projects', 'projects.project_id', '=', 'sale_voucher.project_id')
            ->leftJoin('warehouses', 'warehouses.warehouse_id', '=', 'sale_voucher.warehouse_id')
            ->leftJoin('departments', 'departments.department_id', '=', 'sale_voucher.department_id')
            ->leftJoin('employees', 'employees.emp_id', '=', 'sale_voucher.entry_user')
            ->where('sale_voucher.sale_id', $id)
            ->select([
                'sale_voucher.sale_id',
                'sale_voucher.transaction_date',
                'sale_voucher.invoice_no',
                'sale_voucher.entry_user',
                'sale_voucher.entry_time',
                'projects.project',
                'warehouses.warehouse_name AS warehouse',
                'departments.department_name AS department',
                'employees.emp_name AS entry_user_name'
            ])
            ->first();

        if ($sales) {
            $sales->transaction_date = \Carbon\Carbon::parse($sales->transaction_date)->format('d-M-y');

            $sales->entry_time = \Carbon\Carbon::createFromFormat('H:i:s', $sales->entry_time)->format('h:i A');

            $sales->sale_created = "{$sales->transaction_date} {$sales->entry_time}";

            $sales->printed_on = \Carbon\Carbon::now()->format('d-M-Y h:i A');

            $sales->printed_by_id = Auth::id();
            $sales->printed_by_name = Auth::user()->emp_name;
        }

        $products = DB::table('sale')
            ->where('sale.sale_id', $id)
            ->select([
                'sale.product_id',
                DB::raw('(SELECT product_name FROM products WHERE product_id = sale.product_id) AS product'),
                DB::raw('(SELECT Description FROM purchase WHERE barcode_id = sale.barcode_id) AS description'),
                'sale.sale_price',
                'sale.qty',
                DB::raw('(sale.sale_price * sale.qty) AS net_amount')
            ])
            ->orderByRaw('LOWER(product) ASC')
            ->get();
        $products->grand_total = $products->sum('net_amount');

        $sales->products = $products;


        if (!$sales) {
            return abort(404, 'Sale Invoice not found.');
        }


        $data = [
            'sale' => $sales

        ];
// dd($data);
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('accounts.finance.inventory_invoices.sale_invoice.pdf', $data)->setPaper('a4', 'portrait');

        return $pdf->stream('sale_invoice.pdf');
    }


    public function stockSummary(Request $request)
    {

        $empId = Auth::user()->emp_id;
        // $empId = 11053;
        if (isset($request->submitbtn)) {

            $to_date = $request->input('to_date');


            $stockSummary = DB::table('stock as a')
            ->select(
                'a.product_id',
                DB::raw('(SELECT product_name FROM products WHERE product_id = a.product_id) AS Product'),
                DB::raw('(SELECT product_category FROM product_category WHERE product_category_id = 
                (SELECT product_category_id FROM products WHERE product_id = a.product_id)) AS Category'),
                DB::raw('(SELECT product_sub_category FROM product_sub_category WHERE product_sub_category_id = 
                (SELECT product_sub_category_id FROM products WHERE product_id = a.product_id)) AS Sub_Category'),
                DB::raw('(SELECT warehouse_name FROM warehouses WHERE warehouse_id = a.warehouse_id) AS Warehouse'),
                DB::raw('SUM(qty) AS Qty'),
                DB::raw('SUM(qty * purchase_price) AS net_amount')
            )
            ->where('qty', '>', 0)
            ->when($to_date, function ($query) use ($to_date) {
                $query->where(DB::raw("TRUNC(a.transaction_date)"), '<=', $to_date);
            })
            ->whereIn('a.warehouse_id', function ($query) use ($empId) {
                $query->select('warehouse_id')
                    ->from('warehouse_accessible_to_user')
                    ->where('emp_id', $empId);
            })
            ->groupBy('a.product_id', 'a.warehouse_id')
            ->orderBy('Category')
            ->orderBy('Product')
            ->get();

        $stockdetailwise = DB::table('stock as a')
            ->select(
                'a.product_id',
                DB::raw('(SELECT product_name FROM products WHERE product_id = a.product_id) AS Product'),
                'a.Description',
                'a.barcode_id',
                'a.purchase_id',
                DB::raw('(SELECT product_category FROM product_category WHERE product_category_id = 
                (SELECT product_category_id FROM products WHERE product_id = a.product_id)) AS Category'),
                DB::raw('(SELECT product_sub_category FROM product_sub_category WHERE product_sub_category_id = 
                (SELECT product_sub_category_id FROM products WHERE product_id = a.product_id)) AS Sub_Category'),
                DB::raw('(SELECT warehouse_name FROM warehouses WHERE warehouse_id = a.warehouse_id) AS Warehouse'),
                'a.qty',
                'a.purchase_price',
                DB::raw('(a.qty * a.purchase_price) AS net_amount')
            )
            ->where('a.qty', '>', 0)
            ->whereIn('a.warehouse_id', function ($query) use ($empId) {
                $query->select('warehouse_id')
                    ->from('warehouse_accessible_to_user')
                    ->where('emp_id', $empId);
            })
            ->orderBy('Category')
            ->orderBy('Product')
            ->get();
        }else{
        $stockSummary = DB::table('stock as a')
            ->select(
                'a.product_id',
                DB::raw('(SELECT product_name FROM products WHERE product_id = a.product_id) AS Product'),
                DB::raw('(SELECT product_category FROM product_category WHERE product_category_id = 
                (SELECT product_category_id FROM products WHERE product_id = a.product_id)) AS Category'),
                DB::raw('(SELECT product_sub_category FROM product_sub_category WHERE product_sub_category_id = 
                (SELECT product_sub_category_id FROM products WHERE product_id = a.product_id)) AS Sub_Category'),
                DB::raw('(SELECT warehouse_name FROM warehouses WHERE warehouse_id = a.warehouse_id) AS Warehouse'),
                DB::raw('SUM(qty) AS Qty'),
                DB::raw('SUM(qty * purchase_price) AS net_amount')
            )
            ->where('qty', '>', 0)
            ->whereIn('a.warehouse_id', function ($query) use ($empId) {
                $query->select('warehouse_id')
                    ->from('warehouse_accessible_to_user')
                    ->where('emp_id', $empId);
            })
            ->groupBy('a.product_id', 'a.warehouse_id')
            ->orderBy('Category')
            ->orderBy('Product')
            ->get();

        $stockdetailwise = DB::table('stock as a')
            ->select(
                'a.product_id',
                DB::raw('(SELECT product_name FROM products WHERE product_id = a.product_id) AS Product'),
                'a.Description',
                'a.barcode_id',
                'a.purchase_id',
                DB::raw('(SELECT product_category FROM product_category WHERE product_category_id = 
                (SELECT product_category_id FROM products WHERE product_id = a.product_id)) AS Category'),
                DB::raw('(SELECT product_sub_category FROM product_sub_category WHERE product_sub_category_id = 
                (SELECT product_sub_category_id FROM products WHERE product_id = a.product_id)) AS Sub_Category'),
                DB::raw('(SELECT warehouse_name FROM warehouses WHERE warehouse_id = a.warehouse_id) AS Warehouse'),
                'a.qty',
                'a.purchase_price',
                DB::raw('(a.qty * a.purchase_price) AS net_amount')
            )
            ->where('a.qty', '>', 0)
            ->whereIn('a.warehouse_id', function ($query) use ($empId) {
                $query->select('warehouse_id')
                    ->from('warehouse_accessible_to_user')
                    ->where('emp_id', $empId);
            })
            ->orderBy('Category')
            ->orderBy('Product')
            ->get();

        }
        // dd($stockdetailwise);

        return view('accounts.finance.inventory_invoices.stock.report', compact('stockSummary', 'stockdetailwise'));

    }


    public function headForm()
    {
        $companies = DB::table('acc_companies')->select('*')->get();
        $inventory = DB::table('acc_head_of_inventory')->select('*')->get();
        return view('accounts.finance.inventory.head_of_inventory', compact('companies', 'inventory'));
    }
    public function headStore(Request $request)
    {
        // dd($request->all());
        try {
            DB::beginTransaction();

            $curent_time = date("Y-m-d");
            $h_id = DB::table('acc_head_of_inventory')->insertGetId([
                'head_code' => $request->head_code,
                'head_name' => $request->head_title,
                'company_code' => $request->assign_company,
                'created_at' => $curent_time,
                'updated_at' => $curent_time
            ]);
            DB::commit();
            $inventory = DB::table('acc_head_of_inventory')->select('*')->get();

            return response()->json([
                'status' => true,
                'message' => 'succesfully Head of Inventory created',
                'inventory' => $inventory
            ]);
        } catch (\Exception $e) {
            return [
                'status' => false,
                'message' => $e->getMessage()
            ];
        }
    }
    public function groupForm()
    {
        $companies = DB::table('acc_companies')->select('*')->get();
        $inventory = DB::table('acc_group_of_inventory as agi')
            ->join('acc_head_of_inventory as ahi', 'ahi.head_code', '=', 'agi.head_code')
            ->select('agi.*', 'ahi.head_name')->get();
        return view('accounts.finance.inventory.group_of_inventory', compact('companies', 'inventory'));
    }
    public function groupStore(Request $request)
    {
        // dd($request->all());
        try {
            DB::beginTransaction();

            $curent_time = date("Y-m-d");
            $g_id = DB::table('acc_group_of_inventory')->insertGetId([
                'head_code' => $request->assign_head,
                'group_code' => $request->group_code,
                'group_name' => $request->group_title,
                'company_code' => $request->assign_company,
                'created_at' => $curent_time,
                'updated_at' => $curent_time
            ]);
            DB::commit();
            $inventory = DB::table('acc_group_of_inventory as agi')
                ->join('acc_head_of_inventory as ahi', 'ahi.head_code', '=', 'agi.head_code')
                ->select('agi.*', 'ahi.head_name')->get();

            return response()->json([
                'status' => true,
                'message' => 'succesfully Group of Inventory created',
                'inventory' => $inventory
            ]);
        } catch (\Exception $e) {
            return [
                'status' => false,
                'message' => $e->getMessage()
            ];
        }
    }

    public function typeForm()
    {
        $companies = DB::table('acc_companies')->select('*')->get();
        $inventory = DB::table('acc_type_of_inventory as agi')
            ->join('acc_head_of_inventory as ahi', 'ahi.head_code', '=', 'agi.head_code')
            ->select('agi.*', 'ahi.head_name')->get();
        return view('accounts.finance.inventory.inventory_type', compact('companies', 'inventory'));
    }
    public function typeStore(Request $request)
    {
        // dd($request->all());
        try {
            DB::beginTransaction();

            $curent_time = date("Y-m-d");
            $g_id = DB::table('acc_type_of_inventory')->insertGetId([
                'head_code' => $request->assign_head,
                'group_code' => $request->assign_group,
                'type_code' => $request->type_code,
                'type_name' => $request->type_title,
                'company_code' => $request->assign_company,
                'created_at' => $curent_time,
                'updated_at' => $curent_time
            ]);
            DB::commit();
            $inventory = DB::table('acc_type_of_inventory as agi')
                ->join('acc_head_of_inventory as ahi', 'ahi.head_code', '=', 'agi.head_code')
                ->select('agi.*', 'ahi.head_name')->get();

            return response()->json([
                'status' => true,
                'message' => 'succesfully Type of Inventory created',
                'inventory' => $inventory
            ]);
        } catch (\Exception $e) {
            return [
                'status' => false,
                'message' => $e->getMessage()
            ];
        }
    }

    public function storeRequisitionForm()
    {
        try {

            $companies = DB::table('acc_companies')->select('*')->get();
            $projects = DB::table('acc_institute')->select('*')->get();
            $institutes = DB::table('acc_institute')->select('*')->get();
            $inventory_type = DB::table('acc_type_of_inventory')->select('*')->get();
            $department = DB::table('acc_department as ad')->join('acc_institute as ai', 'ai.faculty_code', '=', 'ad.faculty_code')
                ->select('ad.*', 'ai.institute_code', 'ai.institute_name')
                ->get();
            $items = DB::table('acc_items')
                ->leftJoin('acc_sub_gl_accounts', 'acc_items.SUB_GL_ACC_CODE', '=', 'acc_sub_gl_accounts.SUB_GL_ACC_CODE')
                ->leftJoin('acc_budget_group_accounts', 'acc_sub_gl_accounts.GROUP_ACC_BUDGETING', '=', 'acc_budget_group_accounts.budget_group_acc_code')
                ->leftJoin('acc_measurement_of_unit', 'acc_measurement_of_unit.measurement_of_unit_code', '=', 'acc_items.measurement_of_unit_code')
                ->where('inventory_flag', 'Y')
                // ->select('acc_items.item_code', 'acc_items.item' , 'budget_group_acc_code','measurement_of_unit_code','status', 'measurement_of_unit')
                ->get();
            // dd($items);
            return view(
                'accounts.finance.inventory.store_requisition',
                compact(
                    'companies',
                    'projects',
                    'institutes',
                    'department',
                    'items',
                    'inventory_type'
                )
            );
        } catch (\Exception $e) {
            return response()->json('exception/error');
        }
    }

    public function storeRequisitionStore(Request $request)
    {
        // dd($request->all());
        $all = DB::table('acc_store_requisition')->where('sr_no', $request->sr_no)->get();
        // dd($all);
        if (count($all) > 0) {
            return response()->json([
                'status' => false,
                'message' => 'please refresh your entire page - Internet Connection Error'
            ]);
        }
        $formattedDate = date('Y-m-d', strtotime($request->date));

        $curent_time = date("Y-m-d");

        $sr_no = $request->sr_no;
        $rules = [
            "date" => 'required',
            'assign_company' => 'required',
            'assign_project' => 'required',
            'items' => 'required',
            'assign_type' => 'required'
            // 'items.*.items_code' => 'required',
            // 'items.*.department_id' => 'required',
        ];

        $messages = [
            'pcv_no.required' => 'The pcv_no field is not generated.',
            'budget_year.required' => 'The budget year field is required.',
            'date.required' => 'The date field is required.',
            'assign_company.required' => 'The company field is required.',
            'assign_project.required' => 'The project field is required.',
            'assign_faculty.required' => 'The faculty field is required.',
            'items.required' => 'The items field is required.',
            'assign_budget_type.required' => 'The assign budget type field is required.',
        ];

        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            // dd($validator->errors()->all());


            return response()->json([
                'status' => false,
                'message' => $validator->errors()->all()
            ]);
        }
        // dd($request->all());

        try {
            DB::beginTransaction();


            $pcv_id = DB::table('acc_store_requisition')->insertGetId([
                'sr_no' => $sr_no,
                'type_code' => $request->assign_type,
                'requisition_date' => $formattedDate,
                'company_code' => $request->assign_company,
                'project_code' => $request->assign_project,
                'institute_code' => $request->assign_institute,
                'description' => $request->description,
                'items' => count($request->items),
                'created_by' => Auth()->id(),
                'created_at' => $curent_time,
                'updated_at' => $curent_time
            ]);

            foreach ($request->items as $index => $item) {

                if (isset($item['items_code'])) {
                    $title = DB::table('acc_items')->where('item_code', '=', $item['items_code'])->pluck('item')->first();

                    DB::table('acc_store_requisition_items')->insert([
                        'sr_id' => $pcv_id,
                        'department_code' => $item['department_id'],
                        'item_code' => $item['items_code'],
                        'requested_qty' => $item['requested_qty'],
                        'remarks' => $item['remarks'],
                        'created_at' => $curent_time,
                        'updated_at' => $curent_time
                    ]);
                }
            }

            DB::commit();
            return response()->json([
                'status' => true,
                'message' => 'succesfully Store Requisition created'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            $error = [
                'message' => 'unexpected Exception'
            ];

            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ]);
        }
    }

    public function storeRequisitionPrint($id)
    {
        // dd($id);
        // dd(Auth::user()->emp_id);

        $sr = DB::table('acc_store_requisition as sr')
            ->select('sr.*', 'i.institute_name', 'c.company_name', 'i.project_name')
            ->where('sr.sr_no', $id)
            ->join('acc_institute as i', 'i.institute_code', 'sr.institute_code')
            ->join('acc_companies as c', 'c.company_code', 'sr.company_code')
            ->get();

        foreach ($sr as $key => $item) {
            $items = DB::table('acc_store_requisition_items as pi')
                ->select('pi.*', 'ac.department_name', 'i.item', 'i.measurement_of_unit_code')
                ->join('acc_store_requisition as p', 'p.id', '=', 'pi.sr_id')
                ->join('acc_items as i', 'i.item_code', 'pi.item_code')
                ->join('acc_department as ac', 'ac.department_code', 'pi.department_code')
                ->where('pi.sr_id', $item->id)
                ->get();

            // Convert the $items collection to an array and assign it to a new property
            $sr[$key]->items = $items->toArray();
        }
        $sr[0]->emp_name = Auth::user()->emp_name;
        $sr[0]->emp_id = Auth::user()->emp_id;

        // dd($pcv);
        $data = [
            'sr' => $sr[0]
        ];

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('accounts.finance.templates.store_requisition', $data)->setPaper('a4', 'landscape');
        // dd(1);
        return $pdf->stream('sr.pdf');
        // dd($pcv[0]);
    }

    public function storeRequisitionDetail(Request $request)
    {
        // dd(1);
        $sr_no = $request->sr_no;
        $sr = DB::table('acc_store_requisition ')
            ->where('sr_no', $sr_no)->get();
        $projects = DB::table('acc_institute')->select('*')->get();
        $companies = DB::table('acc_companies')->get();
        $institutes = DB::table('acc_institute')->select('*')->get();
        $inventory_type = DB::table('acc_type_of_inventory')->get();
        foreach ($sr as $key => $item) {
            $items = DB::table('acc_store_requisition_items')
                ->join('acc_department', 'acc_department.department_code', '=', 'acc_store_requisition_items.department_code')
                ->join('acc_items', 'acc_items.item_code', '=', 'acc_store_requisition_items.item_code')
                ->select('acc_store_requisition_items.*', 'acc_department.department_name', 'acc_items.item', 'acc_items.MEASUREMENT_OF_UNIT_CODE as unit')
                ->where('sr_id', $item->id)->get();

            $sr[$key]->items = $items->toArray();
        }

        foreach ($sr[0]->items as $key => $item) {
            // dd($item);
            // $item->item_code =7170;
            $total_item = DB::table('acc_items')

                ->where('acc_items.item_code', $item->item_code)
                ->sum('qty');

            $total_qty = DB::table('goods_received_note_voucher')
                ->where('goods_received_note_voucher.item_code', $item->item_code)
                ->sum('received_qty');

            $issue_qty = DB::table('acc_item_issuance_from_grn')
                ->where('acc_item_issuance_from_grn.item_code', $item->item_code)
                ->sum('issue_qty');
            // dd($issue_qty);

            $available_qty = $total_item + ($total_qty - $issue_qty);
            $item->available_qty = $available_qty;
        }


        return response()->json([
            'status' => true,
            'data' => $sr[0],
            'companies' => $companies,
            'projects' => $projects,
            'institutes' => $institutes,
            'inventory_type' => $inventory_type
        ]);
    }
    public function itemIssuance()
    {
        try {

            $sr = DB::table('acc_store_requisition')->where('is_active', 1)->get();

            // dd($items);

            return view(
                'accounts.finance.inventory.item_issuance',
                compact(
                    'sr',
                )
            );
        } catch (\Exception $e) {
            return response()->json('exception/error');
        }
    }

    public function getDataFromGRN(Request $request)
    {
        $array = array_values(array_filter($request->data));
        $grn_row = [];

        foreach ($array as $index => $item) {
            // Fetch the quantity from acc_items
            $itemDetails = DB::table('acc_items')
                ->where('item_code', $item['item_code'])
                ->select('qty')
                ->first();

            if (!$itemDetails) {
                continue; // Skip if item not found
            }

            $availableQty = $itemDetails->qty;
            $qtyRequested = $item['issued_qty'];
            $qtyRemaining = $qtyRequested;
            $data = [];

            // Check if the available quantity in acc_items is enough
            if ($qtyRequested > 0) {
                $qtyToIssueFromAccItems = min($availableQty, $qtyRequested);
                if ($qtyToIssueFromAccItems > 0) {
                    $data[] = [
                        'grn' => '',
                        'issue_qty' => $qtyToIssueFromAccItems,
                        'department_name' => DB::table('acc_department')->where('department_code', 80023)->pluck('department_name')->first(),
                        'department_code' => 80023,
                        'item_code' => $item['item_code'],
                        'item_name' => DB::table('acc_items')->where('item_code', $item['item_code'])->pluck('item')->first(),
                        'unit' => DB::table('acc_items')->where('item_code', $item['item_code'])->pluck('measurement_of_unit_code')->first(),
                        'price_per_unit' => 0,
                        'Total' => 0 // Price info is not available from acc_items
                    ];
                }


                $qtyRemaining -= $qtyToIssueFromAccItems;
            }
            // If there's remaining quantity to fetch from GRN
            if ($qtyRemaining > 0) {

                $GRN = DB::table('goods_received_note_voucher')
                    ->join('acc_department', 'acc_department.department_code', '=', 'goods_received_note_voucher.department_id')
                    ->join('acc_items', 'acc_items.item_code', '=', 'goods_received_note_voucher.item_code')
                    ->join('goods_received_note', 'goods_received_note.id', '=', 'goods_received_note_voucher.grn_id')
                    ->where('goods_received_note_voucher.item_code', $item['item_code'])
                    // ->where('goods_received_note_voucher.project_id', $item['project_code'])
                    ->select('goods_received_note_voucher.*', 'goods_received_note.delivery_date as date_of_delivery', 'goods_received_note.grn_no', 'acc_department.department_name', 'acc_items.item', 'acc_items.MEASUREMENT_OF_UNIT_CODE as unit')
                    ->orderBy('goods_received_note.delivery_date', 'asc')
                    ->orderBy('goods_received_note.grn_no', 'asc')

                    ->get();
                // dd($GRN);

                foreach ($GRN as $grnItem) {
                    if ($qtyRemaining <= 0) {
                        break; // If the requested quantity is fulfilled, exit loop
                    }

                    $qtyToIssue = min($grnItem->received_qty, $qtyRemaining);

                    if (array_key_exists($grnItem->grn_no, $data)) {
                        $data[$grnItem->grn_no]['issue_qty'] += $qtyToIssue;
                        $data[$grnItem->grn_no]['price_per_unit'] = ($data[$grnItem->grn_no]['price_per_unit'] + $grnItem->unit_price_after_discount) / 2;
                        $data[$grnItem->grn_no]['Total'] = $data[$grnItem->grn_no]['price_per_unit'] * $data[$grnItem->grn_no]['issue_qty'];
                    } else {
                        $data[$grnItem->grn_no] = [
                            'grn' => $grnItem->grn_no,
                            'issue_qty' => $qtyToIssue,
                            'department_name' => $grnItem->department_name,
                            'department_code' => $grnItem->department_id,
                            'item_code' => $grnItem->item_code,
                            'item_name' => $grnItem->item,
                            'unit' => $grnItem->unit,
                            'price_per_unit' => $grnItem->unit_price_after_discount,
                            'Total' => $qtyToIssue * $grnItem->unit_price_after_discount
                        ];
                    }

                    $qtyRemaining -= $qtyToIssue;
                }
            }

            $grn_row[$index] = array_values($data);
        }

        return response()->json([
            'success' => true,
            'data' => array_filter($grn_row)
        ]);
    }




    public function itemIssuancenStore(Request $request)
    {
        $issueDate = date('Y-m-d', strtotime($request->date));
        $curent_time = date("Y-m-d");

        $iiv_no = $request->iiv_no;
        $rules = [
            "assign_type" => 'required',
            'assign_company' => 'required',
            'grn' => 'required',
            'items' => 'required',
            'emp_name' => 'required',

        ];

        $messages = [
            'pcv_no.required' => 'The pcv_no field is not generated.',
            'budget_year.required' => 'The budget year field is required.',
            'emp_name.required' => 'Select the reciever name ',
            'assign_company.required' => 'The company field is required.',
            'assign_type.required' => 'The Inventory type field is required.',
            'assign_faculty.required' => 'The faculty field is required.',
            'items.required' => 'The items field is required.',
            'grn.required' => 'The grn data field is required.',
        ];

        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => $validator->errors()->all()
            ]);
        }

        try {
            DB::beginTransaction();
            $userprofile = $request->session()->get('userinfo');
            DB::table('acc_store_requisition')->where('sr_no', $request->assign_sr)->update([
                'is_active' => 0
            ]);
            $iiv_id = DB::table('acc_item_issuance')->insertGetId([
                'iiv_no' => $iiv_no,
                'sr_no' => $request->assign_sr,
                'issue_date' => $issueDate,
                'recieved_by' => $request->emp_name,
                'company_code' => $request->assign_company,
                'project_code' => $request->assign_project,
                'institute_code' => $request->assign_institute,
                'type_code' => $request->assign_type,
                'description' => $request->description,
                'created_by' => $userprofile->emp_id,
                'created_at' => $curent_time,
                'updated_at' => $curent_time
            ]);

            foreach ($request->items as $index => $item) {

                if (isset($item['items_code'])) {
                    DB::table('acc_item_issuance_detail')->insert([
                        'iiv_id' => $iiv_id,
                        'department_code' => $item['department_id'],
                        'item_code' => $item['items_code'],
                        'requested_qty' => $item['request'],
                        'rejected_qty' => $item['rejected_qty'],
                        'remarks' => $item['remarks'],
                        'issue_qty' => $item['issue_qty'],
                        'created_at' => $curent_time,
                        'updated_at' => $curent_time
                    ]);
                }
            }

            foreach ($request->grn as $index => $item) {

                if (isset($item['items_code'])) {
                    DB::table('acc_item_issuance_from_grn')->insert([
                        'iiv_id' => $iiv_id,
                        'department_code' => $item['department_code'],
                        'item_code' => $item['items_code'],
                        'PER_UNIT_PRICE' => $item['price_per_unit'],
                        'TOTAL' => $item['Total'],
                        'grn_no' => $item['grn'],
                        'remarks' => $item['remarks'],
                        'issue_qty' => $item['issue_qty'],
                        'created_at' => $curent_time,
                        'updated_at' => $curent_time
                    ]);
                    if (isset($item['grn'])) {
                        $grn = DB::table('goods_received_note_voucher')
                            ->join('goods_received_note', 'goods_received_note.id', '=', 'goods_received_note_voucher.grn_id')
                            ->where('goods_received_note_voucher.UNIT_PRICE_AFTER_DISCOUNT', $item['price_per_unit'])
                            ->where('goods_received_note_voucher.department_id', $item['department_code'])
                            ->where('goods_received_note_voucher.ITEM_CODE', $item['items_code'])
                            ->where('goods_received_note.grn_no', $item['grn'])
                            ->pluck('goods_received_note_voucher.id')
                            ->first();
                        // dd( $grn);
                        DB::table('goods_received_note_voucher')->where('id', $grn)->update([
                            'qty_issued' => $item['issue_qty']
                        ]);
                    } else {
                        $total = DB::table('acc_items')->where('item_code', $item['items_code'])->pluck('qty')->first();
                        if ($total < $item['issue_qty']) {
                            return response()->json([
                                'status' => false,
                                'message' => 'Unexpected Error'
                            ]);
                        } else {
                            DB::table('acc_items')->where('item_code', $item['items_code'])->update([
                                'qty' => $total - $item['issue_qty']
                            ]);
                        }
                    }

                }
            }

            DB::commit();
            return response()->json([
                'status' => true,
                'message' => 'succesfully item issuance created'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            $error = [
                'message' => 'unexpected Exception'
            ];

            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ]);
        }
    }


    public function itemIssuancenPrint($id)
    {
        $iiv = DB::table('acc_item_issuance as iiv')
            ->select('iiv.*', 'i.institute_name', 'c.company_name', 'i.project_name')
            ->where('iiv.iiv_no', $id)
            ->join('acc_institute as i', 'i.institute_code', 'iiv.institute_code')
            ->join('acc_companies as c', 'c.company_code', 'iiv.company_code')
            ->get();

        foreach ($iiv as $key => $item) {
            $items = DB::table('acc_item_issuance_from_grn as grn')
                ->join('acc_department as ac', 'ac.department_code', 'grn.department_code')
                ->join('acc_items as ai', 'ai.item_code', 'grn.item_code')
                ->select('grn.*', 'ac.department_name', 'ai.*')
                ->where('grn.iiv_id', $item->id)
                ->get();

            // Convert the $items collection to an array and assign it to a new property
            $iiv[$key]->items = $items->toArray();

        }
        //    dd($iiv);
        $iiv[0]->emp_id = $iiv[0]->created_by;
        $iiv[0]->emp_name = DB::table('employees')->where('emp_id', $iiv[0]->emp_id)->pluck('emp_name')->first();

        $data = [
            'iiv' => $iiv[0]
        ];

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('accounts.finance.templates.item_issuance', $data)->setPaper('a4', 'landscape');

        return $pdf->stream('IIV.pdf');
    }

}
