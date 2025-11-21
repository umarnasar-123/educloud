<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;


class AssignRoleController  extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {

        $employees  =   Employee::where('emp_status', 'Active')->get();
        return view('grant.assign_roles.index', compact('employees'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $employees = Employee::where('emp_status', 'Active')->get();
        $roles = Role::select(['name', 'id'])->get();
        $permissions = Permission::select(['name', 'id'])->get();

        return view('grant.assign_roles.create-form', compact('roles', 'permissions', 'employees'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $id =   $request->emp_id;
        $user = Employee::findorfail($request->emp_id);

        // dd($request);
        $validator = Validator::make($request->all(), [
            'emp_id' => 'required',
            'roles' => 'required',
        ]);
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        } else {
            app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();
            $roles = $request['roles']; //Retrieving the roles field
            $permissions = $request['permissions']; //Retrieving the permissions field
            //$user->assignRole($roles);  //figure this later
            //Checking if a role was selected
            $role_string    = "";
            if (!empty($roles)) {

                foreach ($roles as $role) {
                    $sql    = "INSERT INTO MODEL_HAS_ROLES (ROLE_ID, MODEL_TYPE, EMP_ID) VALUES ('$role', 'App\Models\Employee', '$id')";
                    //DB::insert($sql);
                    $role_model = Role::findById($role);
                    $role_string .= $role_model->name . ',';
                }

                $user->syncPermissions($permissions);
                //$user->givePermissionTo($permissions); //assigning permissions to the user
            }
            $role = rtrim($role_string, ',');

            DB::statement("update employees set roles_name='$role' where emp_id='$id'");

            return redirect()->back()->with('success', 'Roles Assigned successfully');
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
        $user = Employee::where('emp_id', $id)->with('permissions')->first();
        $employees = Employee::where('emp_status', '=', 'Active')->get();
        $roles = Role::select(['name', 'id'])->get();
        $permissions = Permission::select(['name', 'id'])->get();
        $user_roles = array();
        $user_permissions = array();
        $extra_permissions = array();
        if (!is_null($user->roles_name)) {

            $role_names_array = explode(',', $user->roles_name);
            $roles_user = Role::whereIn('name', $role_names_array)->with('permissions')->get();
            foreach ($roles_user as $role) {

                array_push($user_roles, $role->id);

                foreach ($role->permissions as $permission) {
                    array_push($user_permissions, $permission->id);
                }
            }
        }
        foreach ($user->permissions as $permission) {
            array_push($extra_permissions, $permission->id);
        }
        $user_permissions = array_unique($user_permissions);

        $extra_permissions = array_diff($extra_permissions, $user_permissions);
        return view('grant.assign_roles.update-form', compact('employees', 'roles', 'user', 'user_roles', 'user_permissions', 'permissions', 'extra_permissions'));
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
        $user = Employee::where('emp_id', $id)->first();
        $validator = Validator::make($request->all(), [
            'emp_id' => 'required',
            'roles' => 'required'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        } else {
            $roles = $request['roles']; //Retrieving the roles field
            $permissions = $request['permissions']; //Retrieving the roles field
            //Checking if a role was selected
            $role_string    = "";
            if (!empty($roles)) {

                foreach ($roles as $role) {
                    $sql    = "INSERT INTO MODEL_HAS_ROLES (ROLE_ID, MODEL_TYPE, EMP_ID) VALUES ('$role', 'App\Models\Employee', '$id')";
                    //DB::insert($sql);
                    $role_model = Role::findById($role);
                    $role_string .= $role_model->name . ',';
                }

                $user->syncPermissions($permissions);
                //$user->givePermissionTo($permissions); //assigning permissions to the user
            }
            $role = rtrim($role_string, ',');

            DB::statement("update employees set roles_name='$role' where emp_id='$id'");

            return redirect()->back()->with('success', 'User created successfully');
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


    public function getRolePermission(Request $request)
    {
        $permissions = Permission::select(['name', 'id'])->get();
        $html = "";
        if (!empty($request->roleId)) {
            $roles = Role::with([
                'permissions' => function ($query) {
                    return $query->select(['name', 'id']);
                }
            ])->whereIn('id', $request->roleId)->get();
            $roles_permissions = array();

            foreach ($roles as $role) {
                foreach ($role->permissions as $permission) {
                    array_push($roles_permissions, $permission->id);
                }
            }
            $roles_permissions = array_unique($roles_permissions);

            //dd($request->roleId);
            //      dd($roles  );
            if (!empty($roles_permissions)) {
                foreach ($permissions as $permission) {
                    $isChecked = in_array($permission->id, $roles_permissions) ? 'checked ' : '';
                    //                    $isChecked =  in_array($permission->id, $roles_permissions) ? 'checked disabled="true"' :   '';
                    $isRead = in_array($permission->id, $roles_permissions) ? 'opacity: 0.5;' : '';
                    $html .= '<div class="col-md-3">';
                    $html .= '<div class="col">';
                    $html .= '<div class="vs-checkbox-con vs-checkbox-primary">';
                    $html .= '<input type="checkbox" name="permissions[]" value="' . $permission->id . '" ' . $isChecked . '  >';
                    $html .= '<span class="vs-checkbox">';
                    $html .= '<span class="vs-checkbox--check" >';
                    $html .= '<i class="vs-icon feather icon-check"></i>';
                    $html .= '</span>';
                    $html .= '</span>';
                    $html .= '<span class="">' . ucfirst($permission->name) . '</span>';
                    $html .= '</div>';
                    $html .= '</div> <hr>';
                    $html .= '</div>';
                }
            } else {
                foreach ($permissions as $permission) {
                    $html .= '<div class="col-md-3">';
                    $html .= '<div class="col">';
                    $html .= '<div class="vs-checkbox-con vs-checkbox-primary">';
                    $html .= '<input type="checkbox"   name="permissions[]"  value="' . $permission->id . '"  >';
                    $html .= '<span class="vs-checkbox">';
                    $html .= '<span class="vs-checkbox--check">';
                    $html .= '<i class="vs-icon feather icon-check"></i>';
                    $html .= '</span>';
                    $html .= '</span>';
                    $html .= '<span class="">' . ucfirst($permission->name) . '</span>';
                    $html .= '</div>';
                    $html .= '</div> <hr>';
                    $html .= '</div>';
                }
            }
        } else {
            foreach ($permissions as $permission) {
                $html .= '<div class="col-md-3">';
                $html .= '<div class="col">';
                $html .= '<div class="vs-checkbox-con vs-checkbox-primary">';
                $html .= '<input type="checkbox"   name="permissions[]"  value="' . $permission->id . '"  >';
                $html .= '<span class="vs-checkbox">';
                $html .= '<span class="vs-checkbox--check">';
                $html .= '<i class="vs-icon feather icon-check"></i>';
                $html .= '</span>';
                $html .= '</span>';
                $html .= '<span class="">' . ucfirst($permission->name) . '</span>';
                $html .= '</div>';
                $html .= '</div> <hr>';
                $html .= '</div>';
            }
        }


        return response()->json(array('html' => $html), 200);
    }
}
