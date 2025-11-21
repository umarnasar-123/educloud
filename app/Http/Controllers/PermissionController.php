<?php

namespace App\Http\Controllers;

use Spatie\Permission\Models\Permission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;
use Carbon\Carbon;

class PermissionController extends Controller
{
    //  public function __construct()
    //  {
    //    $this->authorizeResource(Permission::class);
    //  }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $permissions    = \App\Models\Permission::with('module')->orderBy('module_id')->get();
        return view('grant.permissions.index', compact('permissions'));
    }

    public function create()
    {

        return view('grant.permissions.create-form');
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
            'name' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        } else {

            if (isset($request->make_all)) {

                $permission_list    = Permission::where('name', $request->name . "-list")->get();
                if ($permission_list->count() == 0) {

                    $Permission = Permission::create(
                        [
                            'name' => $request->name . "-list",
                        ]
                    );
                }

                $permission_create    = Permission::where('name', $request->name . "-create")->get();
                if ($permission_create->count() == 0) {

                    $Permission = Permission::create(
                        [
                            'name' => $request->name . "-create",
                        ]
                    );
                }

                $permission_edit    = Permission::where('name', $request->name . "-edit")->get();
                if ($permission_edit->count() == 0) {

                    $Permission = Permission::create(
                        [
                            'name' => $request->name . "-edit",
                        ]
                    );
                }

                $permission_delete    = Permission::where('name', $request->name . "-delete")->get();
                if ($permission_delete->count() == 0) {

                    $Permission = Permission::create(
                        [
                            'name' => $request->name . "-delete",
                        ]
                    );
                }
            } else {
                $permission_list    = Permission::where('name', $request->name . "-list")->get();
                if ($permission_list->count() == 0) {
                    $Permission = Permission::create(
                        [
                            'name' => $request->name . "-list",
                        ]
                    );
                }
            }


            return redirect()->back()->with('success', 'Permission created successfully');
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\cities  $cities
     * @return \Illuminate\Http\Response
     */
    public function show(cities $cities)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\cities  $cities
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $Permission = Permission::findorfail($id);
        return view('grant.permissions.update-form', compact('Permission'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\cities  $cities
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $Permission = Permission::findorfail($id);
        // dd(request(['name']));
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
        ]);


        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        } else {

            $Permission->name = $request->name;

            $Permission->save();
            return redirect()->back()->with('success', 'Permission Updated successfully');
        }
    }



    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\cities  $cities
     * @return \Illuminate\Http\Response
     */
    public function destroy(cities $cities)
    {
        //
    }
}
