<?php

namespace App\Http\Controllers\Accounts;

use App\Http\Controllers\Controller;
use App\Http\Requests\MainAccHeadPost;
use App\Http\Requests\SubAccHeadPost;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ChartofaccController extends Controller
{

    public function chartOfAccList(){

        $main_acc=DB::select("select main_account_id,main_account_title,main_account_type,opening_flag from main_chart_of_accounts  ");
        return view('accounts.chart_of_acc.main_acc_heads.chart_of_acc')->with(['main_acc'=>$main_acc]);
    }


    public function subChartOfAccList(Request $request){
        $input=$request->all();
        $main_acc_id=$input['mainAccId'];
        $sub_acc=DB::select("select main_account_id,sub_account_id,sub_account_title from
                                                            sub_chart_of_accounts where main_account_id='".$main_acc_id."' order by sub_account_title");
        $html='<option>--Select your Sub Account--</option>';
        foreach ($sub_acc as $key => $val){
            $html .= "<option value='$val->sub_account_id'>$val->sub_account_title</option>";
        }

        return response()->json([
            'html' => $html,
            'status' => true,
            'code' => 201,
        ]);

    }

      public function subChartOfAccDetails(Request $request){
          $input=$request->all();

          $sub_acc_details=DB::select("select sub_account_id,detail_account_id,detail_account_title,manual_detail_account_id,
            account_status from detail_chart_of_accounts where sub_account_id='".$input['subAccId']."' order by detail_account_title");


          $html='';
          $i=1;
          foreach ($sub_acc_details as $key => $val){
              $html .= " <tr>
                                <td>$i</td>
                                <td>$val->detail_account_id</td>
                                <td>$val->manual_detail_account_id</td>
                                <td>$val->detail_account_title</td>
                                <td>$val->account_status</td>
                            </tr>";
              $i++;
          }

          return response()->json([
              'html' => $html,
              'status' => true,
              'code' => 201,
          ]);

      }
      public function addModifyMainHeads(){

          $main_acc=DB::select("select main_account_id,main_account_title,main_account_type,opening_flag from main_chart_of_accounts  ");

        return view('accounts.chart_of_acc.main_acc_heads.add_modify_main_acc_heads')->with(['main_acc'=>$main_acc]);
      }


      public function addModifyMainHeadsPost(MainAccHeadPost $request){
        $input=$request->all();

          $main_id=DB::select("select max(main_account_id) id from main_chart_of_accounts ");
          $id= $main_id[0]->id+1;
        $flag="Y";

        $insert=DB::insert("insert into main_chart_of_accounts (main_account_id,main_account_title,main_account_type,opening_flag)
                values('".$id."','".$input['main_acc_title']."','".$input['main_account']."','".$flag."')");
        return redirect('/add/modify/main/heads');
      }

      public function addModifySubHeads(){
        $sub_acc=DB::select(" select s.main_account_id,m.main_account_title,s.sub_account_id,s.sub_account_title from  sub_chart_of_accounts s,main_chart_of_accounts  m where

                    s.main_account_id=m.main_account_id");
          $main_acc=DB::select("select main_account_id,main_account_title,main_account_type,opening_flag from main_chart_of_accounts  ");
       // dd($sub_acc);
        //dd($sub_acc);
        return view("accounts.chart_of_acc.sub_acc_heads.add_modify_sub_acc_heads")->with(['sub_acc'=>$sub_acc,'main_acc'=>$main_acc]);

      }

      public function addModifySubHeadsPost(SubAccHeadPost $request){

        $input=$request->all();
          //dd($input);
          $sub_id=DB::select("select max(sub_account_id) id from sub_chart_of_accounts ");
          $id= $sub_id[0]->id+1;
          $insert=DB::insert("insert into sub_chart_of_accounts (main_account_id,sub_account_id,sub_account_title)
                values('".$input['main_account_id']."','".$id."','".$input['sub_acc_title']."')");

        return redirect('/add/modify/sub/heads');
      }

      public  function mapIsBsList(){

            $map_master=DB::select("select * from map_master order by group_title");

        return view("accounts.map_is_bs.map_is_bs_list")->with(['map_master'=>$map_master]);

      }

      public function ListOperatingUnit(){

          $unit = DB::table('projects')->select('*')->where('enable_flag','Y')->get();

          return view("accounts.dimension.operating_unit_list")->with(['operating_unit'=>$unit]);
      }

      public function createOperatingUnit(){

          return view("accounts.dimension.operating_unit_form");

      }

      public function saveOperatingUnit(Request $request){

        $post['company_code'] = $request->input('company_code');
        $post['company_name'] = $request->input('company_name');
        $post['project'] = $request->input('unit_name');
        $post['project_short_name'] = $request->input('project_short_name');
        $post['phone_no'] = $request->input('phone_no');
        $post['fax_no'] = $request->input('fax');
        $post['web'] = $request->input('web');
        $post['email'] = $request->input('email');
        $post['address'] = $request->input('address');

        DB::table('projects')->insert($post);

        return redirect('/list/ounit/');
      }

      public function editOperatingUnit(Request $request){
          $recId = $request->id;

          $project = DB::table('projects')->select('*')->where('project_id',$recId)->first();

          return view("accounts.dimension.operating_unit_edit")->with(['project'=>$project]);

      }

      public function updateOperatingUnit(Request $request){
          $recId = $request->input('id');

          $post['company_code'] = $request->input('company_code');
          $post['company_name'] = $request->input('company_name');
          $post['project'] = $request->input('unit_name');
          $post['project_short_name'] = $request->input('project_short_name');
          $post['phone_no'] = $request->input('phone_no');
          $post['fax_no'] = $request->input('fax');
          $post['web'] = $request->input('web');
          $post['email'] = $request->input('email');
          $post['address'] = $request->input('address');

          DB::table('acc_operating_units')->where('project_id', $recId)->update($post);

          return redirect('/list/ounit/');
      }

    public function ListFaculty(){
        dd('aa');
        $faculties = DB::table('faculties')->select('*')->get();

        return view("accounts.dimension.faculties_list")->with(['faculties'=>$faculties]);
    }


    public  function createFaculty(){
        $id = DB::select("select max(faculty_id) id from faculties");
        //dd($id);
        $id= $id[0]->id+1;
        return view("accounts.dimension.faculties_create")->with('id',$id);
    }


    public function createFacultyPost(Request $request){
        $input=$request->all();
        //dd($input);
        $userprofile = $request->session()->get('userinfo');
        $emp_id=$userprofile->emp_id;
        $created_at=date("Y-m-d h:i:s");
        $id=$input['faculty_id'];
        $enable_flag='Y';
        $academic_flag='Y';
        $insert_data=DB::insert("insert into faculties (faculty_id,faculty,faculty_short_name,enable_flag,company_code,company_name,academic_flag,created_date,created_by)
                                    values('". $id."','". $input['faculty_name']."','". strtoupper($input['faculty_short_name'])."','".$enable_flag."','".$input['company_code']."','".$input['company_name']."','".$academic_flag."',TO_DATE('".$created_at."','YYYY-MM-DD HH24:MI:SS'),'".$emp_id."')");
        //dd($input);
        return redirect('/list/faculty');

    }


    public function editFaculty(Request $request){
        $input=$request->all();
        $id=base64_decode($input['id']);
        $edit_data=DB::select("select * from faculties where faculty_id='".$id."'");
        //dd($edit_data);
        return view("accounts.dimension.faculties_edit")->with(['edit_data'=>$edit_data[0]]);
    }


    public function editFacultyPost(Request $request){

        $input=$request->all();
         //dd($input);
        $userprofile = $request->session()->get('userinfo');
        $emp_id=$userprofile->emp_id;
        $updated_at=date("Y-m-d h:i:s");
        $id=$input['faculty_id'];

        $data_update= DB::statement("update faculties set faculty='".$input['faculty_name']."',faculty_short_name='".strtoupper($input['faculty_short_name'])."',company_code='".$input['company_code']."',company_name='".$input['company_name']."',
        enable_flag='".$input['enable_flag']."',academic_flag='".$input['academic_flag']."',updated_by='".$emp_id."',updated_at='".$updated_at."' where  faculty_id='".$id."' ");
        return redirect('/list/faculty');

    }





    public function organizationsList(){

        $organizations = DB::table('organization')->select('*')->get();

        return view("accounts.dimension.organizations")->with(['organizations'=>$organizations]);
    }

    public function organizationForm(){

        return view("accounts.dimension.organization_form");
    }

    public function saveOrganization(Request $request){

        $select = DB::table('organization')->select('id')->orderByDesc('id')->first();

        $rowId = $select->id + 1;

        $post['organization'] = $request->oName;
        $post['org_title'] = $request->oTitle;
        $post['org_code'] = $request->codes;
        $post['org_status'] = $request->status;
        $post['created_at'] = date('d-M-y');
        $post['created_by'] = $request->userinfo->emp_id;
        $post['id'] = $rowId;

        DB::table('organization')->insert($post);

        return redirect('/organizations/list')->with('status', 'The organization added successfully');

    }

    public function organizationEditForm(Request $request){

        $rowId = request()->id;

        $query = DB::table('organization')->select('*')->where('id',$rowId)->first();

        return view("accounts.dimension.organization_edit_form")->with(['record'=>$query]);

    }

    public function organizationUpdate(Request $request){

        $post['organization'] = $request->oName;
        $post['org_title'] = $request->oTitle;
        $post['org_code'] = $request->codes;
        $post['org_status'] = $request->status;
        $post['updated_at'] = date('d-M-y');
        $post['updated_by'] = $request->userinfo->emp_id;
        $recordId = $request->recordId;

        DB::table('organization')
            ->where('id', $recordId)
            ->update($post);

        return redirect('/organizations/list')->with('status', 'The organization update successfully');

    }

    public function instituteList(){
        $institute = DB::table('faculty_institutes')->select('*')->get();

        return view("accounts.dimension.institute")->with(['institute'=>$institute]);
    }


    public function createInstitute(){
        $company_code=DB::select("select * from acc_companies");

        return view("accounts.dimension.institute_create")->with(['company_code'=>$company_code]);
    }


    public function createInstitutePost(Request $request){

        $post['company_code'] = $request->input('company_code');
        $post['company_name'] = $request->input('company_name');
        $post['project_code'] = $request->input('project_code');
        $post['project_name'] = $request->input('project_name');
        $post['faculty_name'] = $request->input('faculty_name');
        $post['faculty_code'] = $request->input('faculty_code');
        $post['institute_code'] = $request->input('institute_code');
        $post['institute_name'] = $request->input('institute_name');

        DB::table('acc_institute')->insert($post);

        return redirect('/list/institutes');

    }


    public function editInstitute(Request $request){
        $input=$request->all();
        $id=base64_decode($input['id']);

        $company_code=DB::select("select * from acc_companies");

        $edit_data = DB::table('acc_institute')->select('*')->where('id',$id)->first();

        return view("accounts.dimension.institute_edit")->with(['edit_data'=>$edit_data,'company_code'=>$company_code]);
    }

    public function editInstitutePost(Request $request){

        $recId = $request->input('id');

        $post['company_code'] = $request->input('company_code');
        $post['company_name'] = $request->input('company_name');
        $post['project_code'] = $request->input('project_code');
        $post['project_name'] = $request->input('project_name');
        $post['faculty_name'] = $request->input('faculty_name');
        $post['faculty_code'] = $request->input('faculty_code');
        $post['institute_code'] = $request->input('institute_code');
        $post['institute_name'] = $request->input('institute_name');

        DB::table('acc_institute')->where('id', $recId)->update($post);

        return redirect('/list/institutes');

    }

    public function deptList(){
        $dept = DB::table('departments')->select('*')->get();
        
        return view("accounts.dimension.departments")->with(['dept'=>$dept]);
    }

    public function createDept(){
        $dept=DB::select("select * from departments");

        return view("accounts.dimension.department_create")->with(['dept'=>$dept]);
    }


    public function receviableControllAcc(){

            //$rec_con_acc=DB::select("select * from detail_chart_of_accounts ");
            $rec_con_acc=DB::select("
            select
            detail_account_id,
            (select detail_account_title from detail_chart_of_accounts where detail_Account_id=a.detail_account_id) as Account_Title,
            'X' as Remove
            from control_accounts a
            order by account_title");
       // dd($rec_con_acc);
        return view("accounts.acc_definition.receivable_control_acc.receivable_control_acc")->with(['rec_con_acc'=>$rec_con_acc]);
    }


}
