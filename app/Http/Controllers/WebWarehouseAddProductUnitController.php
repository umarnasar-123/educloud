<?php

namespace App\Http\Controllers;

use App\Models\WebWarehouseProductUnits;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use DB;
use Yajra\DataTables\Facades\DataTables;
class WebWarehouseAddProductUnitController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */


    //  public function libraryBooksList(Request $request)
    //  {
    //     $data_list = DB::table('library_books_enrollment')
    //     ->select(
    //         'acc_no',
    //         'book_title',
    //         'sub_title',
    //         'authors',
    //         'subauthors',
    //         'classification_no',
    //         'eddition',
    //         'publish_year',
    //         'subject',
    //     )
    //     ->orderBy('acc_no', 'desc')
    //     ->get();

    //     // dd($data_list);
 
    //      return view('library.list', compact('data_list'));
    //  }


    
    public function libraryBooksList(Request $request)
    {
        if ($request->ajax()) {
            $query = DB::table('library_books_enrollment')
                ->selectRaw('
                    acc_no, book_title, sub_title, authors, subauthors, 
                    classification_no, eddition, publish_year, subject, purchase_price
                ')
                ->orderByDesc('acc_no');
    
            return DataTables::of($query)
                ->addIndexColumn()
                ->make(true);
        }
    
        return view('library.list'); 
    }
    
    
    


    public function index()
    {
        $units_list = WebWarehouseProductUnits::all();
        return view('wearhouse_unit.unit_list')->with(['units_list' => $units_list]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('wearhouse_unit.unit_add');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'unit_name' => 'required|string|max:255',
            'unit_symbol' => 'required',
        ]);
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        } else {
            $add_unit = WebWarehouseProductUnits::create(
                [
                    "unit_name" => $request->unit_name,
                    "unit_symbol" => $request->unit_symbol,
                    "STATUS" => "Y",
                ]
            );
        }


        return redirect()->back()->with('success', 'Unit Created successfully');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(Request $request)
    {
        $unit   = WebWarehouseProductUnits::find($request->id);
        return view('wearhouse_unit.unit_edit')
            ->with([
                'unit' => $unit
            ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $unit = WebWarehouseProductUnits::find($id);
        $validator = Validator::make($request->all(), [
            'unit_name' => 'required|string|max:255',
            'unit_symbol' => 'required',
        ]);
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        } else {
        }
        $unit->unit_name = $request->unit_name;
        $unit->unit_symbol = $request->unit_symbol;
        $unit->save();


        return redirect()->back()->with('success', 'Unit Updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
