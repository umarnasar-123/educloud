<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\ModelHasPermission;
use App\Models\WebMenu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Spatie\Permission\Models\Permission;

class AssignRightsToUsersController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {

        return view('grant.assign_rights_to_users.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request)
    {

        //$user_permissions   =ModelHasPermission::where('emp_id',$request->permission_emp_id)->get();
        $modules = WebMenu::where('child_page_no', null)->orderBy('page_no')->get();
        $permissions_html = "";

        if ($request->permission_emp_id && is_null($request->permission_module_id)) {
            $emp_id = $request->permission_emp_id;
            $employee = Employee::where('emp_id', $emp_id)->with('department', 'designation', 'project')->first();
            $employee_module_permissions = $employee->permissions->where('type', 'module')->pluck('module_id')->toArray();
            $employee_module_permissions = array_unique($employee_module_permissions);
            $employee_permissions_array = $employee->permissions->where('type', 'module')->pluck('id')->toArray();

            $permission_index = 1;
            foreach ($employee_module_permissions as $key => $emp_permission) {

                try {

                    $module_id = $emp_permission;
                    $menu = WebMenu::find($module_id);
                    $modules_list = Permission::where('module_id', $module_id)->where('name', $menu->slug . '-list')->first();
                    $modules_create = Permission::where('module_id', $module_id)->where('name', $menu->slug . '-create')->first();
                    $modules_edit = Permission::where('module_id', $module_id)->where('name', $menu->slug . '-edit')->first();
                    $modules_delete = Permission::where('module_id', $module_id)->where('name', $menu->slug . '-delete')->first();

                    $permissions_html .= "<tr>";
                    $permissions_html .= "<td><input type='checkbox' class='all_check' name='module[]' id='module_array_$permission_index' onclick='check_row($permission_index)' value='$module_id'></td>";
                    $permissions_html .= "<td>$menu->responsibility</td>";
                    $permissions_html .= "<td style='text-align: center;'><input type='checkbox' class='all_check' id='module_array_list_$permission_index' name='module_array[list][]' " . $this->check_permission($modules_list->id, $employee_permissions_array) . " data-name='$modules_list->name' value='$modules_list->id'></td>";
                    $permissions_html .= "<td style='text-align: center;'><input type='checkbox' class='all_check' id='module_array_insert_$permission_index' name='module_array[insert][]' " . $this->check_permission($modules_create->id, $employee_permissions_array) . "  data-name='$modules_create->name' value='$modules_create->id'></td>";
                    $permissions_html .= "<td style='text-align: center;'><input type='checkbox' class='all_check' id='module_array_update_$permission_index' name='module_array[update][]' " . $this->check_permission($modules_edit->id, $employee_permissions_array) . "  data-name='$modules_edit->name' value='$modules_edit->id'></td>";
                    $permissions_html .= "<td style='text-align: center;'><input type='checkbox' class='all_check' id='module_array_delete_$permission_index' name='module_array[delete][]' " . $this->check_permission($modules_delete->id, $employee_permissions_array) . "  data-name='$modules_delete->name' value='$modules_delete->id'></td>";
                    $permissions_html .= "</tr>";
                    $permission_index++;
                } catch (\Throwable $exception) {

                    dd($exception);

                    return false;
                }
            }

            //$user_permissions   =ModelHasPermission::where('emp_id',$request->permission_emp_id)->get();

            return view('grant.assign_rights_to_users.create-form')
                ->with([
                    'modules' => $modules,
                    'employee' => $employee,
                    'permissions_html' => $permissions_html
                ]);
        }


        return view('grant.assign_rights_to_users.create-form')->with(['modules' => $modules, 'permissions_html' => $permissions_html]);
    }

    public function check_permission($modules_list, $employee_permissions_array)
    {

        if (in_array($modules_list, $employee_permissions_array)) {
            return "checked";
        } else {
            return "";
        }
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
            'emp_id_permission' => 'required',
        ]);
        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        } else {

            $emp_id = $request->emp_id_permission;
            $employee = Employee::where('emp_id', $emp_id)->with('department', 'designation')->first();
            $input = $request->all();
            if (isset($input['module_array'])) {
                $array_keys = array_keys($input['module_array']);
                $permissions_ids = [];
                foreach ($array_keys as $key => $value) {
                    foreach ($input['module_array'][$value] as $key => $permission_id) {

                        $permission = Permission::findById($permission_id); //get permission of selected module
                        $permission_main_menu_id = Permission::where('module_id', $permission->main_module_id)->pluck('id')->first(); //get main menu permission of selected module
                        $permissionsub_menu_id = Permission::where('module_id', $permission->sub_module_id)->pluck('id')->first(); //get sub menu permission of selected module

                        $permissions_ids[] = $permission_main_menu_id;
                        $permissions_ids[] = $permissionsub_menu_id;
                        $permissions_ids[] = $permission_id;
                    }
                }

                $sync_permissions = array_unique($permissions_ids);
                $employee->syncPermissions($sync_permissions);
            } else {
                $employee->syncPermissions([]);
            }

            return redirect()->back()->with('success', 'Roles Assigned successfully');
        }
    }

    public function getUserPermissions(Request $request)
    {
        if ($request->permission_emp_id && is_null($request->permission_module_id)) {

            $emp_id = $request->permission_emp_id;
            $employee = Employee::where('emp_id', $emp_id)->with('department', 'designation', 'project')->first();
            $modules = WebMenu::where('child_page_no', null)->orderBy('page_no')->get();
            $permissions_html = "";
            $employee_module_permissions = $employee->permissions->where('type', 'module')->pluck('module_id', 'name')->toArray();
            $employee_module_permissions = array_unique($employee_module_permissions);
            $employee_permissions_array = $employee->permissions->where('type', 'module')->pluck('id')->toArray();

            $permission_index = 1;
            foreach ($employee_module_permissions as $key => $emp_permission) {
                try {
                    $module_id = $emp_permission;
                    $menu = WebMenu::find($module_id);
                    $modules_list = Permission::where('module_id', $module_id)->where('name', $menu->slug . '-list')->first();
                    $modules_edit = Permission::where('module_id', $module_id)->where('name', $menu->slug . '-edit')->first();
                    $modules_create = Permission::where('module_id', $module_id)->where('name', $menu->slug . '-create')->first();
                    $modules_delete = Permission::where('module_id', $module_id)->where('name', $menu->slug . '-delete')->first();
                    $permissions_html .= "<tr>";
                    $permissions_html .= "<td><input type='checkbox' class='all_check' name='module[]' id='module_array_$permission_index' onclick='check_row($permission_index)'  value='$module_id'></td>";
                    $permissions_html .= "<td>$menu->responsibility</td>";
                    $permissions_html .= "<td style='text-align: center;'><input type='checkbox' class='all_check' id='module_array_list_$permission_index' name='module_array[list][]' " . $this->check_permission($modules_list->id, $employee_permissions_array) . " data-name='$modules_list->name' value='$modules_list->id'></td>";
                    $permissions_html .= "<td style='text-align: center;'><input type='checkbox' class='all_check' id='module_array_insert_$permission_index' name='module_array[insert][]' " . $this->check_permission($modules_create->id, $employee_permissions_array) . "  data-name='$modules_create->name' value='$modules_create->id'></td>";
                    $permissions_html .= "<td style='text-align: center;'><input type='checkbox' class='all_check' id='module_array_update_$permission_index' name='module_array[update][]' " . $this->check_permission($modules_edit->id, $employee_permissions_array) . "  data-name='$modules_edit->name' value='$modules_edit->id'></td>";
                    $permissions_html .= "<td style='text-align: center;'><input type='checkbox' class='all_check' id='module_array_delete_$permission_index' name='module_array[delete][]' " . $this->check_permission($modules_delete->id, $employee_permissions_array) . "  data-name='$modules_delete->name' value='$modules_delete->id'></td>";
                    $permissions_html .= "</tr>";
                    $permission_index++;
                } catch (\Throwable $exception) {

                    dd($exception);

                    return false;
                }
            }

            return view('grant.assign_rights_to_users.create-form')
                ->with([
                    'modules' => $modules,
                    'employee' => $employee,
                    'permissions_html' => $permissions_html
                ]);
            return \Redirect::route('assign.rights.to.user.create', ['emp_id' => $emp_id])->with([
                'modules' => $modules,
                'employee' => $employee
            ]);
        }

        if ($request->permission_emp_id && !is_null($request->permission_module_id)) {
            $emp_id = $request->emp_id;
            $employee = Employee::where('emp_id', $emp_id)->with('department', 'designation')->first();
        }
    }

    /**
     *get module
     **/
    public function getModule(Request $request)
    {

        $html = "<option value=''>Select Sub Modules</option>";

        if (!is_null($request->moduleId)) {

            $menu_id = $request->menu_id;
            $moduleId = $request->moduleId;
            $modules = WebMenu::where('module_id', $moduleId)
                ->where('description', 'Sub Module')
                ->where('page_no', '!=', $menu_id)
                ->orderBy('page_no')
                ->get();

            foreach ($modules as $key => $module) {
                if ($request->has('sub_module_id') && $module->page_no == $request->sub_module_id) {
                    $html .= "<option value='$module->page_no' selected='true'>$module->responsibility</option>";
                } else {
                    $html .= "<option value='$module->page_no'>$module->responsibility</option>";
                }
            }

            return response()->json([
                'html' => $html,
                'status' => true,
                'code' => 201,
            ]);
        }
        return response()->json([
            'html' => $html,
            'status' => false,
            'code' => 400,
        ]);
    }

    /**
     *get sub module
     **/
    public function getSubModule(Request $request)
    {
        $html = "";

        if (!is_null($request->sub_module_id)) {

            $sub_module_id = $request->sub_module_id;
            $modules = WebMenu::where('child_page_no', $sub_module_id)->where('description', null)->orderBy('page_no')->get();

            foreach ($modules as $key => $module) {

                $html .= "<tr>";
                $html .= "<td style='text-align: center;'><a class='btn btn-outline-success pl-5 pr-5 btn-xs' href='javascript:void(0)' data-id='$module->page_no' data-name='$module->responsibility' onclick='assignPermissionsToUser(this)'>Add</a></td>";
                $html .= "<td>$module->responsibility</td>";
                $html .= "</tr>";
            }

            return response()->json([
                'html' => $html,
                'status' => true,
                'code' => 201,
            ]);
        }
        return response()->json([
            'html' => $html,
            'status' => false,
            'code' => 400,
        ]);
    }

    /**
     *assign module permissions to user
     **/
    public function assignPermissionsToUser(Request $request)
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();
        if (!is_null($request->module_data)) {
            $emp_id = $request->permission_emp_id;
            $main_module_id = $request->module_id;
            $sub_module_id = $request->sub_module_id;
            $module_id = $request->module_data;
            //dd($emp_id);
            $employee = Employee::where('emp_id', $emp_id)->with('department', 'designation')->first();
            //            dd($employee);
            $main_module_permission = Permission::where('module_id', $main_module_id)->pluck('id')->toArray();
            $sub_module_permission = Permission::where('module_id', $sub_module_id)->pluck('id')->toArray();

            $modules_permissions = Permission::where('module_id', $module_id)->pluck('id')->toArray();
            //            dd($main_module_permission,$sub_module_permission,$modules_permissions);
            $employee_permissions_exisist = $employee->permissions->pluck('id')->toArray();
            $syncPermissions = array_merge($main_module_permission, $sub_module_permission, $modules_permissions, $employee_permissions_exisist);
            //            dd($syncPermissions);
            $employee->syncPermissions($syncPermissions);
            return response()->json([
                'MSG' => "Permissions Synced",
                'emp_id' => $emp_id,
                'main_module_id' => $main_module_id,
                'sub_module_id' => $sub_module_id,
                'status' => true,
                'code' => 201,
            ]);
        }
        return response()->json([
            'MSG' => "Error ",
            'status' => false,
            'code' => 400,
        ]);
    }
}
