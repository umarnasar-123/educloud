<?php

namespace App\Http\Controllers;

//use App\User;
use Illuminate\Http\Request;
use Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Validator;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use stdClass;
use Yajra\DataTables\Facades\DataTables;
use Carbon\Carbon;

class RoleController extends Controller
{
    public function __construct()
    {
        //      $this->middleware('permission:role-list|role-create|role-edit|role-delete', ['only' => ['index', 'show']]);
        //      $this->middleware('permission:role-create', ['only' => ['create', 'store']]);
        //      $this->middleware('permission:role-edit', ['only' => ['edit', 'update']]);
        //      $this->middleware('permission:role-delete', ['only' => ['destroy']]);
        //    $this->authorizeResource(Role::class);
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $roles  =   Role::all();
        return view('grant.roles.index', compact('roles'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $Permissions = Permission::whereNotNull('module_id')->orderBy('module_id')->get();
        //        $Permissions = Permission::all();
        //        $breadcrumbs = [
        //            ['link' => "/", 'name' => "Dashboard"],
        //            ['link' => route('role.index'), 'name' => "Roles"],
        //            ['name' => "Role"]
        //        ];
        return view('grant.roles.create-form', compact('Permissions'));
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
            'permissions' => 'required'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        } else {
            app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();
            $permissions = $request->permissions; //Retrieving the permissions field
            //Checking if a permissions was selected
            if (!empty($permissions)) {
                $role = Role::create(['name' => $request->name]);
                $role->givePermissionTo($permissions);
            }

            return redirect()->back()->with('success', 'Role created successfully');
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $roles = Role::findorfail($id);
        $Permissions = Permission::select(['name', 'id'])->whereNotNull('module_id')->orderBy('module_id')->get();
        //        $Permissions = Permission::select(['name', 'id'])->get();

        $roles_permissions = array();

        foreach ($roles->permissions as $permission) {
            array_push($roles_permissions, $permission->id);
        }

        return view('grant.roles.update-form', compact('roles', 'roles_permissions', 'Permissions'));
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
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();
        $Role = Role::findorfail($id);
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'permissions' => 'required'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        } else {

            $permissions = $request->permissions; //Retrieving the permissions field
            //Checking if a permissions was selected
            if (!empty($permissions)) {
                $Role->name = $request->name;
                $Role->syncPermissions($permissions);
                $Role->save();
            }

            return redirect()->back()->with('success', 'Role Updated successfully');
        }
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
