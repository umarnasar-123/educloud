<?php

namespace App\Http\Controllers;

use App\Models\WebWarehouseAddProductVendor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class WebWarehouseAddProductVendorController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $vendors_list = WebWarehouseAddProductVendor::all();
        return view('wearhouse_vendor.vendor_list')->with(['vendors_list' => $vendors_list]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('wearhouse_vendor.vendor_add');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'vendor_name' => 'required|string|max:255',
            'phone' => 'required',
        ]);
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        } else {
            $add_vendor = WebWarehouseAddProductVendor::create(
                [
                    "vendor_name" => $request->vendor_name,
                    "phone" => $request->phone,
                    "email" => $request->email,
                    "address" => $request->address,
                    "STATUS" => "Y",
                ]
            );

            return redirect()->back()->with('success', 'Vendor Created successfully');
        }
    }

    /**
     * Display the specified resource.
     *
     * @param \App\Models\WebWarehouseAddProductVendor $webWarehouseAddProductVendor
     * @return \Illuminate\Http\Response
     */
    public function show(WebWarehouseAddProductVendor $webWarehouseAddProductVendor)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param \App\Models\WebWarehouseAddProductVendor $webWarehouseAddProductVendor
     * @return \Illuminate\Http\Response
     */
    public function edit(Request $request)
    {
        $vendor = WebWarehouseAddProductVendor::find($request->id);

        return view('wearhouse_vendor.vendor_edit')
            ->with([
                'vendor' => $vendor
            ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\WebWarehouseAddProductVendor $webWarehouseAddProductVendor
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, WebWarehouseAddProductVendor $webWarehouseAddProductVendor, $id)
    {
        $vendor = WebWarehouseAddProductVendor::find($id);
        $validator = Validator::make($request->all(), [
            'vendor_name' => 'required|string|max:255',
            'phone' => 'required',
        ]);
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        } else {
        }
        $vendor->vendor_name = $request->vendor_name;
        $vendor->phone = $request->phone;
        $vendor->email = $request->email;
        $vendor->address = $request->address;
        $vendor->save();


        return redirect()->back()->with('success', 'Vendor Updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param \App\Models\WebWarehouseAddProductVendor $webWarehouseAddProductVendor
     * @return \Illuminate\Http\Response
     */
    public function destroy(WebWarehouseAddProductVendor $webWarehouseAddProductVendor)
    {
        //
    }
}
