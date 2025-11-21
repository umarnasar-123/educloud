<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\ModelHasPermission;
use App\Models\WebMenu;
use App\Models\WebMenusView;
use App\Models\WebWarehouseAddProductStock;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;
use Yajra\DataTables\Facades\DataTables;

class MenuBuilderController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {

        $menu_data = WebMenu::orderBy('page_no', 'ASC')->get();

        return view('grant.menu_builder.index')->with(['menu_data' => $menu_data]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $modules = WebMenu::where('child_page_no', null)->orderBy('page_no')->get();

        return view('grant.menu_builder.create-form')->with(['modules' => $modules]);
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
            'name' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        } else {
            $last_menu_id = WebMenu::max('page_no');

            /*main menu*/
            if (is_null($request->module_id) && is_null($request->sub_module_id)) {

                $web_menu = WebMenu::insert([
                    'page_no' => $last_menu_id + 1,
                    'responsibility' => $request->name,
                    'description' => "Module",
                    'module_id' => $last_menu_id + 1,
                    'slug' => $request->slug,
                    'url' => $request->url,
                    'class' => $request->class,
                    'icon' => $request->icon,
                    'menu_order' => $request->menu_order,
                    'is_menu' => $request->is_menu
                ]);

                $permission_list = Permission::where('name', $request->name . "-list")->get();
                if ($permission_list->count() == 0) {

                    $Permission = Permission::create(
                        [
                            'name' => $request->slug . "-list",
                            'module_id' => $last_menu_id + 1,
                            'type' => 'main'
                        ]
                    );
                }
            } /*sub menu*/ elseif (!is_null($request->module_id) && is_null($request->sub_module_id)) {

                $web_menu = WebMenu::insert([
                    'page_no' => $last_menu_id + 1,
                    'responsibility' => $request->name,
                    'description' => 'Sub Module',
                    'child_page_no' => $request->module_id,
                    'module_id' => $request->module_id,
                    'slug' => $request->slug,
                    'url' => $request->url,
                    'class' => $request->class,
                    'icon' => $request->icon,
                    'menu_order' => $request->menu_order,
                    'is_menu' => $request->is_menu
                ]);

                $permission_list = Permission::where('name', $request->name . "-list")->get();
                if ($permission_list->count() == 0) {

                    $Permission = Permission::create(
                        [
                            'name' => $request->slug . "-list",
                            'module_id' => $last_menu_id + 1,
                            'type' => 'sub'
                        ]
                    );
                }
            } /*module*/ elseif (!is_null($request->module_id) && !is_null($request->sub_module_id)) {

                $web_menu = WebMenu::insert([
                    'page_no' => $last_menu_id + 1,
                    'responsibility' => $request->name,
                    'child_page_no' => $request->sub_module_id,
                    'module_id' => $request->module_id,
                    'slug' => $request->slug,
                    'url' => $request->url,
                    'class' => $request->class,
                    'icon' => $request->icon,
                    'menu_order' => $request->menu_order,
                    'is_menu' => $request->is_menu
                ]);


                $permission_list = Permission::where('name', $request->name . "-list")->get();
                if ($permission_list->count() == 0) {

                    $Permission = Permission::create(
                        [
                            'name' => $request->slug . "-list",
                            'type' => 'module',
                            'module_id' => $last_menu_id + 1,
                            'sub_module_id' => $request->sub_module_id,
                            'main_module_id' => $request->module_id
                        ]
                    );
                }

                $permission_create = Permission::where('name', $request->name . "-create")->get();
                if ($permission_create->count() == 0) {

                    $Permission = Permission::create(
                        [
                            'name' => $request->slug . "-create",
                            'type' => 'module',
                            'module_id' => $last_menu_id + 1,
                            'sub_module_id' => $request->sub_module_id,
                            'main_module_id' => $request->module_id
                        ]
                    );
                }

                $permission_edit = Permission::where('name', $request->name . "-edit")->get();
                if ($permission_edit->count() == 0) {

                    $Permission = Permission::create(
                        [
                            'name' => $request->slug . "-edit",
                            'type' => 'module',
                            'module_id' => $last_menu_id + 1,
                            'sub_module_id' => $request->sub_module_id,
                            'main_module_id' => $request->module_id
                        ]
                    );
                }

                $permission_delete = Permission::where('name', $request->name . "-delete")->get();
                if ($permission_delete->count() == 0) {

                    $Permission = Permission::create(
                        [
                            'name' => $request->slug . "-delete",
                            'type' => 'module',
                            'module_id' => $last_menu_id + 1,
                            'sub_module_id' => $request->sub_module_id,
                            'main_module_id' => $request->module_id
                        ]
                    );
                }
            }

            return redirect()->back()->with('success', "Menu Added Successfully");
        }
    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $menu = WebMenu::where('page_no', $id)->with('modulePermission')->first();
        $main = 0;
        $sub = 0;

        if ($menu->page_no == $menu->module_id) {
            $main = 1;
        }

        if ($menu->child_page_no == $menu->module_id) {
            $sub = 1;
        }

        $modules = WebMenu::where('child_page_no', null)->orderBy('page_no')->get();
        $sub_modules = WebMenu::where('module_id', $menu->module_id)->where('description', 'Sub Module')->orderBy('page_no')->get();
        return view('grant.menu_builder.update-form', compact('menu', 'modules', 'sub_modules', 'main', 'sub'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $menu = WebMenu::where('page_no', $request->page_no)->first();

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator->errors())->withInput();
        } else {
            /*main menu*/
            if (is_null($request->module_id) && is_null($request->sub_module_id)) {

                $menu->child_page_no = null;
                $menu->module_id = $menu->page_no;
                $menu->description = "Module";

                /*update permission*/
                /*if($menu->description == ""){

                }else{
                    $permission_list = Permission::where('name',$menu->slug.'-list')->first();
                    $permission_list->name = $request->slug . "-list";
                    $permission_list->save();
                }*/
            } /*sub menu*/ elseif (!is_null($request->module_id) && is_null($request->sub_module_id)) {
                $menu->child_page_no = $request->module_id;
                $menu->module_id = $request->module_id;
                $menu->description = "Sub Module";

                /*update permission*/
                /*if($menu->description == ""){

                }else{
                    $permission_list = Permission::where('name',$menu->slug.'-list')->first();
                    $permission_list->name = $request->slug . "-list";
                    $permission_list->module_id  = $request->page_no;
                    $permission_list->save();
                }*/
            } /*module*/ elseif (!is_null($request->module_id) && !is_null($request->sub_module_id)) {
                $menu->child_page_no = $request->sub_module_id;
                $menu->module_id = $request->module_id;
                $menu->description = "";

                /*update permission*/
                if ($menu->description != "") {
                } else if ($menu->description == "") {
                    /* $permission_list = Permission::where('name', $menu->slug . "-list")->where('module_id', $menu->page_no)->first();
                    $permission_create = Permission::where('name', $menu->slug . "-create")->where('module_id', $menu->page_no)->first();
                    $permission_edit = Permission::where('name', $menu->slug . "-edit")->where('module_id', $menu->page_no)->first();
                    $permission_delete = Permission::where('name', $menu->slug . "-delete")->where('module_id', $menu->page_no)->first();*/

                    /*update $permission_list*/
                    /*$permission_list->name = $request->slug . "-list";
                    $permission_list->sub_module_id = $request->sub_module_id;
                    $permission_list->main_module_id = $request->module_id;
                    $permission_list->save();*/

                    /*update $permission_create*/
                    /*$permission_create->name = $request->slug . "-create";
                    $permission_create->sub_module_id = $request->sub_module_id;
                    $permission_create->main_module_id = $request->module_id;
                    $permission_create->save();*/

                    /*update $permission_edit*/
                    /* $permission_edit->name = $request->slug . "-edit";
                    $permission_edit->sub_module_id = $request->sub_module_id;
                    $permission_edit->main_module_id = $request->module_id;
                    $permission_edit->save();*/

                    /*update $permission_delete*/
                    /*$permission_delete->name = $request->slug . "-delete";
                    $permission_delete->sub_module_id = $request->sub_module_id;
                    $permission_delete->main_module_id = $request->module_id;
                    $permission_delete->save();*/
                }
            } else {
            }
            /*update menu*/

            $menu->menu_order = $request->menu_order;
            $menu->responsibility = $request->name;
            $menu->slug = $request->slug;
            $menu->url = $request->url;
            $menu->class = $request->class;
            $menu->icon = $request->icon;
            $menu->is_menu = $request->is_menu;
            $menu->save();
        }

        return redirect()->back()->with('succes', 'Updated Menu');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }

    public function set_page_permission_session(Request $request)
    {
        \Session::put('permission', $request->permission);
        echo "session created";
    }

    public function get_page_permission_session()
    {

        $users = Employee::whereHas('emp_permission', function ($query) {
            $permission = \Session::get('permission');
            $permission_id = Permission::where('name', $permission)->pluck('id')->first();
            return $query->where('permission_id', '=', $permission_id);
        })->get();

        /* $html = "";
        foreach ($users as $key => $user) {
            $img = 'http://ums.hamdard.edu.pk/public/profile_images/' . $user->emp_id . '.jpg';
            $html .= "<tr>";
            $html .= "<td>";
            $html .= $user->emp_id;
            $html .= "</td>";
            $html .= "<td>";
            $html .= '<img style="border: 4px solid #CCC; -moz-border-radius: 4px; -webkit-border-radius: 4px;"
                            src="' . $img . '"
                            height="85" width="85" alt="Employee picture is missing"
                            title="Pic" id="emp_picture">';
            $html .= "</td>";
            $html .= "<td>";
            $html .= $user->emp_name;
            $html .= "</td>";
            $html .= "<td>";
            if ($user->project()->exists()){
                $html .= $user->project->project;
            }
            $html .= "</td>";
            $html .= "<td>";
            if ($user->designation()->exists()){
                $html .= $user->designation->designation;
            }
            $html .= "</td>";
            $html .= "<td>";
            $html .= "<button class='btn btn-outline-danger' onclick='revokepermission($user->emp_id,$permission_id)'>Remove</button>";
            $html .= "</td>";
            $html .= "</tr>";
        }*/

        return DataTables::of($users)
            ->addIndexColumn()
            ->addColumn('action', function ($user) {
                $permission = \Session::get('permission');
                $permission_id = Permission::where('name', $permission)->pluck('id')->first();

                $html = "<button class='btn btn-outline-danger' onclick='revokepermission($user->emp_id,$permission_id)'>Remove</button>";
                return $html;
            })
            ->addColumn('project', function ($user) {
                if ($user->project()->exists()) {
                    $project = $user->project->project;
                } else {
                    $project = "NA";
                }
                return $project;
            })
            ->addColumn('designation', function ($user) {
                if ($user->designation()->exists()) {
                    $designation = $user->designation->designation;
                } else {
                    $designation = "NA";
                }
                return $designation;
            })
            ->addColumn('picture', function ($user) {
                $img = 'http://ums.hamdard.edu.pk/public/profile_images/' . $user->emp_id . '.jpg';
                $img = '<img style="border: 4px solid #CCC; -moz-border-radius: 4px; -webkit-border-radius: 4px;"
                            src="' . $img . '"
                            height="85" width="85" alt="Employee picture is missing"
                            title="Pic" id="emp_picture">';
                return $img;
            })
            ->escapeColumns([])
            ->rawColumns(['unit', 'action', 'picture'])
            ->make(true);

        /*return response()->json([
            'html' => $html,
            'users' => $users,
            'permission' => $permission,
            'code' => 200,
            'status' => TRUE
        ]);*/
    }

    public function revole_permission(Request $request)
    {
        if (!is_null($request->emp_id) && !is_null($request->permission_id)) {
            $emp_id = $request->emp_id;
            $employee   = Employee::find($emp_id);
            $permission_id = $request->permission_id;
            $emp_permission = ModelHasPermission::where('emp_id', $emp_id)->where('permission_id', $permission_id)->first();
            //$emp_permission->delete();
            $employee->revokePermissionTo($permission_id);
            return response()->json([
                'msg' => "Permission Removed Succesfully",
                'code' => 200,
                'status' => TRUE
            ]);
        }

        return response()->json([
            'msg' => "Permission Could Not Be Removed",
            'code' => 400,
            'status' => False
        ]);
    }
}
