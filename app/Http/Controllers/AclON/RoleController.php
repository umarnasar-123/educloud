<?php

namespace App\Http\Controllers\AclON;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Session;
use Auth;
use View;
use Carbon\Carbon;

class RoleController extends Controller
{
    public function index()
    {
        $roles = DB::table('aclon_roles')->get();
        // dd($roles);
        return view('acl_old_new.roles.index', compact('roles'));
    }

    public function store_role(Request $request)
    {
        // Validate the request data
        $check_duplicate_name=DB::table('aclon_roles')->where('name',strtoupper($request->input('name')))->first();
        if ($check_duplicate_name) {
            return back()->with('errors','Duplicate Error');
        }

        DB::table('aclon_roles')->insert([
            'name' => strtoupper($request->input('name')),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('roles.index');
    }

    public function update(Request $request, $id)
    {
        // Validate the request data
        $check_duplicate_name=DB::table('aclon_roles')->where('name',strtoupper($request->input('name')))->first();
        if ($check_duplicate_name) {
            return back()->with('errors','Duplicate Error');
        }
        DB::table('aclon_roles')->where('id', $id)->update([
            'name' => $request->input('name'),
            'updated_at' => now(),
        ]);

        return redirect()->route('roles.index');
    }

    public function destroy($id)
    {
        $role_rights_data_check=DB::select("select count(*) as v_found from aclon_role_rights where role_id='".$id."'");
        if ($role_rights_data_check[0]->v_found>=1) {
            // return back()->with('errors','First Delete Role Rights.');
            return response()->json(['error' => 'First Delete Role Rights.']);

        }
        // dd($role_rights_data_check);
        DB::table('aclon_roles')->where('id', $id)->delete();

        return response()->json(['message' => 'Role deleted successfully']);
    }

    // Permission 
    public function showAssignPermissions($role)
    {
        $role_id=$role;
        $role=DB::table('aclon_roles')->where('id',$role_id)->first();
        $permissions = DB::select("select responsibility,module_id from all_Rights
        where child_page_no is null and module_id is not null
        order by module_id");
        return view('acl_old_new.assign_rights.create', compact('role', 'permissions'));
    }

    public function store(Request $request)
    {
        $userprofile = session()->get('userinfo');  
        if ($request->page_no != null) {
            // dd($request->page_no,$request->role_id);
            $data=DB::table('aclon_role_rights')->insert(
                [
                    'role_id' => $request->role_id,
                    'page_no' => $request->page_no,
                    'view_right' => 'Y',
                    'insert_right' => 'Y',
                    'update_right' => 'Y',
                    'delete_right' => 'Y',
                    'entry_user' => $userprofile->emp_id
                 ]);
        }
        else {
            return response()->json(['error' => true]);
        }

        // GET DATA FOR ALREADY REGISTER 
        $register_already_list=DB::select("select 
        ROWIDTOCHAR(rowid) as row_id,
        emp_id,
        entry_user,
        (select responsibility from all_rights where page_no=a.page_no) responsibility,
        page_no,
        view_right,
        insert_right,
        update_right,
        delete_right,
        role_id,
        (select name from aclon_roles where id=a.role_id) role_name
        from aclon_role_rights a
        where role_id='".$request->role_id."'
        order by page_no");
        $itemRow="";
        foreach ($register_already_list as $key => $value) {
            
            if ($value->insert_right=='Y') {
                $insert_check="checked";
            }            
            else {
                $insert_check="";
            }

            if ($value->update_right=='Y') {
                $update_check="checked";
            }            
            else {
                $update_check="";
            }

            if ($value->delete_right=='Y') {
                $delete_check="checked";
            }            
            else {
                $delete_check="";
            }

            $itemRow.='<tr>';
            $itemRow.='<input type="hidden" name="page_no[]" class="pagenocheckbox" value="'.$value->page_no.'">';
            $itemRow.='<td><input type="checkbox" class="delete-checkbox checkSingle" value="'.$value->page_no.'"></td>';
            $itemRow.='<td style="font-weight:400;">'. $value->responsibility .'</td>';
            $itemRow.='<td>'. $value->role_name .'</td>';
            $itemRow.='<td><input type="checkbox" class="insertcheckbox" name="insert_right[]" '.$insert_check.' value="Y"></td>';
            $itemRow.='<td><input type="checkbox" class="updatecheckbox" name="update_right[]" '.$update_check.' value="Y"></td>';
            $itemRow.='<td><input type="checkbox" class="deletecheckbox" name="delete_right[]" '.$delete_check.' value="Y"></td>';
            $itemRow.='</tr>';
        }
        // return back()->with('status','You have been assigned new rights.');
        return response()->json(['success' => true, 'itemRow' => $itemRow]);
    }


    public function delete(Request $request)
    {
        $userprofile = session()->get('userinfo');  
        $selectedItems = $request->input('selectedItems');
        
        if ($selectedItems != null) {
            // $data=DB::table('aclon_role_rights')->where('role_id',$request->role_id)->whereIn('page_no',$selectedItems)->get();
            // dd($request->selectedItems,$request->role_id,$data);
            $data=DB::table('aclon_role_rights')->where('role_id',$request->role_id)->whereIn('page_no',$selectedItems)->delete();
            
        }
        else {
            return response()->json(['error' => true]);
        }

        // GET MODULE DATA 
        $get_module_list=DB::select("select responsibility,module_id from all_Rights
        where child_page_no is null and module_id is not null
        order by module_id");
        $module_list = '';
        $module_list .= '<option value="">Select Module</option>';
        foreach ( $get_module_list as $row ){
            $module_list .= '<option value="'.$row->module_id.'">'.$row->responsibility.'</option>';
        } 
        // GET MODULE DATA 
       
        return response()->json(['success' => true,'module_list' => $module_list]);
    }

    public function update_checkboxes(Request $request)
    {
        $insertRight = $request->input('insertitem');
        $updateRight = $request->input('updateitem');
        $deleteRight = $request->input('deleteitem');
        $page_no = $request->input('pagenoitem');
        $role_id = $request->input('role_id');
        // dd($page_no,$role_id,$insertRight,$updateRight);
        if ($page_no != null) { 
        // $testarr=[];
        for($i=0; $i < sizeof($page_no); $i++){
            if ($insertRight[$i] != 'null') {
                $insertRight_answer=$insertRight[$i];
            }else {
                $insertRight_answer=null;
            }

            if ($updateRight[$i] != 'null') {
                $updateRight_answer=$updateRight[$i];
            }else {
                $updateRight_answer=null;
            }

            if ($deleteRight[$i] != 'null') {
                $deleteRight_answer=$deleteRight[$i];
            }else {
                $deleteRight_answer=null;
            }
            // $testarr[]=DB::select("select * from aclon_role_rights where role_id='".$role_id."' and page_no='".$page_no[$i]."' ");
            $record = DB::statement("update aclon_role_rights set insert_right='".$insertRight_answer."' , update_right='".$updateRight_answer."' , delete_right='".$deleteRight_answer."' where role_id='".$role_id."' and page_no='".$page_no[$i]."' ");
        }

        // dd($testarr);
    }
    else {
        return response()->json(['error' => true]);
    }
    // Return a response (optional)
    return response()->json(['success' => true]);
    }

    public function get_submudle_by_module_id(Request $request)
    {
        $input=$request->all();
        $module_id=strtoupper($input['module_id']);

        $get_submodule_list = DB::table('all_rights')->select('*')->where(['module_id'=>$module_id,'description'=>'Sub Module'])->orderby('page_no','asc')->get();
        $sub_module_dropdown = '';
        $sub_module_dropdown .= '<option value="">Select Sub Module</option>';
        foreach ( $get_submodule_list as $row ){
            $sub_module_dropdown .= '<option value="'.$row->page_no.'">'.$row->responsibility.'</option>';
        } 
        if ($get_submodule_list) {
            $code   = 200;
            $output = ['response' =>
                [
                    'code'     => $code,
                    'sub_module_dropdown'     => $sub_module_dropdown,
                ],
            ];
        } else {
            $code   = 201;
            $output = ['response' =>
                [
                    'code'     => $code,
                    'messages' => "Data not found",
                ],
            ];
        }

        return response()->json($output, $code);
    }

    public function get_permisson_by_pageno(Request $request)
    {
        $input=$request->all();
        $page_no=strtoupper($input['page_no']);
        $role_id=strtoupper($input['role_id']);
        $get_permission_list = DB::select("select responsibility,page_no,'Add' as add_right
        from all_rights a
        ---where module_id=:p9590_module_id 
        where child_page_no='".$page_no."'
        and description is null
        and page_no not in (select page_no from aclon_role_rights where role_id='".$role_id."')
        order by child_page_no,page_no");
        $permission_dropdown = '';
        // '.$row->page_no.'
        // $permission_dropdown .= '<td><a href="'.url('/acl/oldnew/assign-rights-to-user/store').'/'.encrypt($row->page_no).'/'.encrypt($emp_id).'" class="btn btn-outline-info">'.$row->add_right.'</a></td>';
        foreach ( $get_permission_list as $row ){
            $permission_dropdown .= '<tr>';
            $permission_dropdown .= '<td><Button data-pageno="'.$row->page_no.'" data-role_id="'.$role_id.'" class="btn btn-info assignpermission">'.$row->add_right.'</Button></td>';
            // $permission_dropdown .= '<td><input type="date" name="role_end_date" class="role_end_date" id="role_end_date_'.$row->page_no.'"></td>';
            $permission_dropdown .= '<td style="font-weight:400;">'.$row->responsibility.'</td>';
            $permission_dropdown .= '</tr>';
        } 
        if ($get_permission_list) {
            $code   = 200;
            $output = ['response' =>
                [
                    'code'     => $code,
                    'permission_dropdown'     => $permission_dropdown,
                ],
            ];
        } else {
            $code   = 201;
            $output = ['response' =>
                [
                    'code'     => $code,
                    'messages' => "Data not found",
                ],
            ];
        }

        return response()->json($output, $code);
    }

    // Create Rights 
    public function create_rights(Request $request)
    {
        // dd($request->route()->getName());
        return view('acl_old_new.add_rights_menu');
    }

    
    public function list_rights()
    {
        // dd($request->route()->getName());
        $data_list=DB::table('all_rights')->get();
        return view('acl_old_new.rights_menu_list',compact('data_list'));
    }
    public function module_rights_store(Request $request)
    {
        $last_page_no=DB::select("select max(page_no) as page_no from all_rights");
        $page_no=$last_page_no[0]->page_no+1;
        // dd($last_page_no,$last_page_no[0]->page_no+1,$page_no,$request);
        $data=DB::table('all_rights')->insert(
            [
                'page_no' => $page_no,
                'responsibility' => $request->responsibility,
                'main_screen_view_ums' => 'S',
                'icon_name' => $request->icon_name,
                'assign_status' => 'Public',
                'description' => 'Module',
                'in_up_del_applicable' => 'N',
                'module_id' => $page_no
             ]);
        return back()->with('success','Added Successfully');
    }

    public function sub_module_rights_store(Request $request)
    {
        $last_page_no=DB::select("select max(page_no) as page_no from all_rights");
        $page_no=$last_page_no[0]->page_no+1;
        // dd($last_page_no,$last_page_no[0]->page_no+1,$page_no,$request);
        $data=DB::table('all_rights')->insert(
            [
                'page_no' => $page_no,
                'responsibility' => $request->responsibility,
                'main_screen_view_ums' => 'S',
                'icon_name' => $request->icon_name,
                'assign_status' => 'Public',
                'description' => 'Sub Module',
                'in_up_del_applicable' => 'N',
                'module_id' => $request->module_id,
                'child_page_no' => $request->module_id,
             ]);
        
        return back()->with('success','Added Successfully');
        
    }

    public function inner_sub_module_rights_store(Request $request)
    {
        $last_page_no=DB::select("select max(page_no) as page_no from all_rights");
        $page_no=$last_page_no[0]->page_no+1;
        // dd($last_page_no,$last_page_no[0]->page_no+1,$page_no,$request);
        $data=DB::table('all_rights')->insert(
            [
                'page_no' => $page_no,
                'responsibility' => $request->responsibility,
                'main_screen_view_ums' => 'S',
                'icon_name' => $request->icon_name,
                'assign_status' => 'Public',
                'description' => 'Sub Module',
                'in_up_del_applicable' => 'N',
                'module_id' => $request->module_id,
                'child_page_no' => $request->sub_module_id,
             ]);
        
        return back()->with('success','Added Successfully');
        
    }

    public function url_module_rights_store(Request $request)
    {
        $last_page_no=DB::select("select max(page_no) as page_no from all_rights");
        $page_no=$last_page_no[0]->page_no+1;
        // dd($last_page_no,$last_page_no[0]->page_no+1,$page_no,$request);
        $data=DB::table('all_rights')->insert(
            [
                'page_no' => $page_no,
                'responsibility' => $request->responsibility,
                'main_screen_view_ums' => $request->main_screen_view,
                'icon_name' => $request->icon_name,
                'assign_status' => 'Prohibited',
                // 'description' => 'Sub Module',
                'in_up_del_applicable' => $request->main_screen_view,
                'module_id' => $request->module_id,
                'child_page_no' => $request->sub_module_id,
                'url' => $request->url,
             ]);

        return back()->with('success','Added Successfully');
        
    }

    
    public function edit_rights($id)
    {
        $page_no=decrypt($id);
        // dd($request->route()->getName());
        $data=DB::table('all_rights')->where('page_no',$page_no)->first();
        // dd($data);
        return view('acl_old_new.edit_rights_menu',compact('data'));
    }

    
    public function update_rights(Request $request)
    {
        $page_no=decrypt($request->page_no);
        // dd($page_no);
        // dd($last_page_no,$last_page_no[0]->page_no+1,$page_no,$request);
        $data=DB::table('all_rights')->where('page_no',$page_no)->update(
            [
                'responsibility' => $request->responsibility,
                'main_screen_view_ums' => $request->main_screen_view,
                'icon_name' => $request->icon_name,
                'in_up_del_applicable' => $request->main_screen_view,
                'module_id' => $request->module_id,
                'child_page_no' => $request->sub_module_id,
                'url' => $request->url
             ]);

        return back()->with('success','Updated Successfully');
        
    }
}