<?php

namespace App\Http\Controllers\Accounts\FinanceManagement;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Models\Accounts\Finance\HeadOfBudgetAccount;
use App\Models\Accounts\Finance\BudgetAccountType;
use App\Models\Accounts\Finance\BudgetAccountTypeToHeadOfAccount;
use App\Models\Accounts\Finance\BudgetGroupAccount;
use App\Models\Accounts\Finance\BudgetGroupAcoountToBudgetHeadAndAccountType;
use App\Models\Accounts\Finance\SubGlAccountsToBudgetGroupAccounts;
use Illuminate\Validation\Rule;
use Redirect;
class financebudgetingController extends Controller
{
//////////////      HEAD OF BUDGET ACCOUNT        \\\\\\\\\\\\\\\\

    public function headofbudgetingaccountCreate()
    {
        $data_acc=DB::table('acc_head_of_budget_accounts')->where('status','Active')->orderby('id','DESC')->get();
        return view('accounts.finance.budgeting_struc.head_of_budget_acc.create',compact('data_acc'));
    }

    public function headofbudgetingaccountList()
    {
        $data_acc=DB::table('acc_head_of_budget_accounts')->where('status','Active')->orderby('id','DESC')->get();
        return view('accounts.finance.budgeting_struc.head_of_budget_acc.list',compact('data_acc'));
    }


    public function headofbudgetingaccountStore(Request $request)
    {
        // Validation
        $validator = Validator::make($request->all(), [
            'assign_company' => 'required',
            'head_budget_acc_code' => 'required',
            'head_budget_acc' => 'required'
        ],
        [
           'assign_company.required'=>'This Field is Required',
           'head_budget_acc_code.required'=>'This Field is Required',
           'head_budget_acc.required'=>'This Field is Required'
        ]);

        // Return the message
        if($validator->fails()){
            return Redirect::back()->withErrors($validator);
        }

        $userprofile = $request->session()->get('userinfo');

        $data=$request->all();

        $save_data = HeadOfBudgetAccount::create(
            [
                'assign_company' => strtoupper($data['assign_company']),
                'head_budget_acc_code' => strtoupper($data['head_budget_acc_code']),
                'head_budget_acc' => strtoupper($data['head_budget_acc']),
                'created_by' => $userprofile->emp_id,
            ]
        );

        return redirect('/acc/headofbudgetingaccount/create')->with('success', 'Record Added Successfully');
    }


    public function headofbudgetingaccountEdit(Request $request)
    {

      $input= $request->all();
      $id=base64_decode($input['id']);

      $data = DB::table('acc_head_of_budget_accounts')->select('*')->where('id',$id)->first();

      return view("accounts.finance.budgeting_struc.head_of_budget_acc.edit")->with(['data'=>$data]);

  }


    public function headofbudgetingaccountUpdate(Request $request)
    {
          // Validation
        $validator = Validator::make($request->all(), [
            'assign_company' => 'required',
            // 'head_budget_acc_code' => 'required',
            'head_budget_acc' => 'required'
        ],
        [
           'assign_company.required'=>'This Field is Required',
        //    'head_budget_acc_code.required'=>'This Field is Required',
           'head_budget_acc.required'=>'This Field is Required'
        ]);

        // Return the message
        if($validator->fails()){
            return Redirect::back()->withErrors($validator);
        }

        $input= $request->all();
        $id=base64_decode($input['id']);
        $userprofile = $request->session()->get('userinfo');

        $edit_data=HeadOfBudgetAccount::find($id);
        $edit_data->assign_company=strtoupper($input['assign_company']);
        // $edit_data->head_budget_acc_code=strtoupper($input['head_budget_acc_code']);
        $edit_data->head_budget_acc=strtoupper($input['head_budget_acc']);
        $edit_data->updated_by=$userprofile->emp_id;
        if (!isset($input['status'])) {
            $edit_data->status="Not Active";
            }else {
            $edit_data->status="Active";
            }
        $edit_data->save();

        return redirect('/acc/headofbudgetingaccount/list')->with('success', 'Record Updated Successfully');

    }


    public function getcompanytitlebyid_forheadofbudgetingaccount(Request $request)
    {
        $input=$request->all();
        $company_code=strtoupper($input['company_code']);
        $head_budget_acc_code=strtoupper($input['head_budget_acc_code']);
        $head_budget_acc=strtoupper($input['head_budget_acc']);
        $get_company_title=DB::select("select * from acc_companies where company_code='".$company_code."'");
        if ($get_company_title) {
             $company_title=$get_company_title[0]->company_name;
         } else {
            $company_title="";
         }

        //  check duplicate
        $check_duplicate=DB::select("select * from acc_head_of_budget_accounts where assign_company='".$company_code."' and head_budget_acc_code='".$head_budget_acc_code."' and head_budget_acc='".$head_budget_acc."'");
        $check_duplicate_1=DB::select("select * from acc_head_of_budget_accounts where head_budget_acc_code='".$head_budget_acc_code."'");
        $check_duplicate_2=DB::select("select * from acc_head_of_budget_accounts where head_budget_acc='".$head_budget_acc."'");
        if ($check_duplicate || $check_duplicate_1 || $check_duplicate_2) {
            $duplicate_error=1;
        } else {
            $duplicate_error=0;
        }
        //  check duplicate

        $output = ['response' =>
                 [
                 'company_title'     => $company_title,
                 'duplicate_error'     => $duplicate_error
                 ],
             ];


         return response()->json($output);
     }

     public function checkduplicate_forheadofbudgetingaccount(Request $request)
     {
         $input=$request->all();
         $company_code=strtoupper($input['company_code']);
         $head_budget_acc_code=strtoupper($input['head_budget_acc_code']);
         $head_budget_acc=strtoupper($input['head_budget_acc']);

        //  check duplicate
        $check_duplicate=DB::select("select * from acc_head_of_budget_accounts where assign_company='".$company_code."' and head_budget_acc_code='".$head_budget_acc_code."' and head_budget_acc='".$head_budget_acc."'");
        $check_duplicate_1=DB::select("select * from acc_head_of_budget_accounts where head_budget_acc_code='".$head_budget_acc_code."'");
        $check_duplicate_2=DB::select("select * from acc_head_of_budget_accounts where head_budget_acc='".$head_budget_acc."'");
        if ($check_duplicate || $check_duplicate_1 || $check_duplicate_2) {
            $duplicate_error=1;
        } else {
            $duplicate_error=0;
        }
        //  check duplicate

        $output = ['response' =>
                 [
                 'duplicate_error'     => $duplicate_error,
                 ],
             ];
          return response()->json($output);
      }

//////////////      BUDGET ACCOUNT TYPE        \\\\\\\\\\\\\\\\


public function budgetaccounttypeCreate()
{
    $data_acc = DB::table('acc_budget_account_type')
    ->join('acc_head_of_budget_accounts', 'acc_budget_account_type.head_budget_acc_code', '=', 'acc_head_of_budget_accounts.head_budget_acc_code')
    ->where('acc_budget_account_type.status', 'Active')
    ->orderBy('acc_budget_account_type.id', 'DESC')
    ->select('acc_budget_account_type.*','acc_head_of_budget_accounts.head_budget_acc')
    ->get();
    return view('accounts.finance.budgeting_struc.budget_acc_type.create', compact('data_acc'));
}

public function budgetaccounttypeStore(Request $request)
{
    // Validation
    $validator = Validator::make($request->all(), [
        'assign_company' => 'required',
        'head_budget_acc_code' => 'required',
        'budget_acc_type_code' => 'required',
        'budget_acc_type' => 'required'
    ],
    [
       'assign_company.required'=>'This Field is Required',
       'head_budget_acc_code.required'=>'This Field is Required',
       'budget_acc_type_code.required'=>'This Field is Required',
       'budget_acc_type.required'=>'This Field is Required'
    ]);

    // Return the message
    if($validator->fails()){
        return Redirect::back()->withErrors($validator);
    }

    $userprofile = $request->session()->get('userinfo');

    $data=$request->all();

    $save_data = BudgetAccountType::create(
        [
            'assign_company' => strtoupper($data['assign_company']),
            'head_budget_acc_code' => strtoupper($data['head_budget_acc_code']),
            'budget_acc_type_code' => strtoupper($data['budget_acc_type_code']),
            'budget_acc_type' => strtoupper($data['budget_acc_type']),
            'created_by' => $userprofile->emp_id,
        ]
    );

    return redirect('/acc/budgetaccounttype/create')->with('success', 'Record Added Successfully');
}


public function budgetaccounttypeList()
{
    $data_acc= DB::table('acc_budget_account_type')
    ->join('acc_head_of_budget_accounts', 'acc_budget_account_type.head_budget_acc_code', '=', 'acc_head_of_budget_accounts.head_budget_acc_code')
    ->where('acc_budget_account_type.status', 'Active')
    ->orderBy('acc_budget_account_type.id', 'DESC')
    ->select('acc_budget_account_type.*','acc_head_of_budget_accounts.head_budget_acc')
    ->get();
    return view('accounts.finance.budgeting_struc.budget_acc_type.list',compact('data_acc'));
}

public function budgetaccounttypeEdit(Request $request)
{

  $input= $request->all();
  $id=base64_decode($input['id']);

  $data = DB::table('acc_budget_account_type')->select('*')->where('id',$id)->first();

  return view("accounts.finance.budgeting_struc.budget_acc_type.edit")->with(['data'=>$data]);

}


public function budgetaccounttypeUpdate(Request $request)
{
      // Validation
    $validator = Validator::make($request->all(), [
        'assign_company' => 'required',
        'head_budget_acc_code' => 'required',
        // 'budget_acc_type_code' => 'required',
        'budget_acc_type' => 'required'
    ],
    [
       'assign_company.required'=>'This Field is Required',
       'head_budget_acc_code.required'=>'This Field is Required',
    //    'budget_acc_type_code.required'=>'This Field is Required',
       'budget_acc_type.required'=>'This Field is Required'
    ]);

    // Return the message
    if($validator->fails()){
        return Redirect::back()->withErrors($validator);
    }

    $input= $request->all();
    $id=base64_decode($input['id']);
    $userprofile = $request->session()->get('userinfo');

    $edit_data=BudgetAccountType::find($id);
    $edit_data->assign_company=strtoupper($input['assign_company']);
    $edit_data->head_budget_acc_code=strtoupper($input['head_budget_acc_code']);
    // $edit_data->budget_acc_type_code=strtoupper($input['budget_acc_type_code']);
    $edit_data->budget_acc_type=strtoupper($input['budget_acc_type']);
    $edit_data->updated_by=$userprofile->emp_id;
    if (!isset($input['status'])) {
        $edit_data->status="Not Active";
        }else {
        $edit_data->status="Active";
        }
    $edit_data->save();

    return redirect('/acc/budgetaccounttype/list')->with('success', 'Record Updated Successfully');

}

public function getcompanytitlebyid_forbudgetaccounttype(Request $request)
{
    $input=$request->all();
    $company_code=strtoupper($input['company_code']);
    $head_budget_acc=strtoupper($input['head_budget_acc']);
    $budget_acc_type_code=strtoupper($input['budget_acc_type_code']);
    $budget_acc_type=strtoupper($input['budget_acc_type']);
    $get_company_title=DB::select("select * from acc_companies where company_code='".$company_code."'");
    if ($get_company_title) {
         $company_title=$get_company_title[0]->company_name;
     } else {
        $company_title="";
     }

     //GET Head Of Budget Account
     $head_of_budget_acc_dropdown_data=DB::table('acc_head_of_budget_accounts')->select('*')->where('assign_company',$company_code)->where('status', 'Active')->get();

     $head_of_budget_acc_dropdown = '';
     $head_of_budget_acc_dropdown .= '<option value="">Select</option>';
     foreach ( $head_of_budget_acc_dropdown_data as $row ){
         $head_of_budget_acc_dropdown .= '<option value="'.$row->head_budget_acc_code.'">'.$row->head_budget_acc.' - ('.$row->head_budget_acc_code.')</option>';
     }
    //GET Head Of Budget Account

    //  check duplicate
    $check_duplicate=DB::select("select * from acc_budget_account_type where assign_company='".$company_code."' and head_budget_acc_code='".$head_budget_acc."' and budget_acc_type_code='".$budget_acc_type_code."' and budget_acc_type='".$budget_acc_type."'");
    $check_duplicate_1=DB::select("select * from acc_budget_account_type where budget_acc_type_code='".$budget_acc_type_code."'");
    $check_duplicate_2=DB::select("select * from acc_budget_account_type where budget_acc_type='".$budget_acc_type."'");
    if ($check_duplicate || $check_duplicate_1 || $check_duplicate_2) {
        $duplicate_error=1;
    } else {
        $duplicate_error=0;
    }
    //  check duplicate

    $output = ['response' =>
             [
             'company_title'     => $company_title,
             'head_of_budget_acc_dropdown' => $head_of_budget_acc_dropdown,
             'duplicate_error'     => $duplicate_error
             ],
         ];


     return response()->json($output);
 }

 public function getaccounttitlebyid_forbudgetaccounttype(Request $request)
 {
    $input=$request->all();
    $company_code=strtoupper($input['company_code']);
    $head_budget_acc=strtoupper($input['head_budget_acc']);
    $budget_acc_type_code=strtoupper($input['budget_acc_type_code']);
    $budget_acc_type=strtoupper($input['budget_acc_type']);
     $get_head_budget_acc_title=DB::select("select * from acc_head_of_budget_accounts where head_budget_acc_code='".$head_budget_acc."'");
     if ($get_head_budget_acc_title) {
          $head_budget_acc_title=$get_head_budget_acc_title[0]->head_budget_acc;
      } else {
         $head_budget_acc_title="";
      }
   //  check duplicate
   $check_duplicate=DB::select("select * from acc_budget_account_type where assign_company='".$company_code."' and head_budget_acc_code='".$head_budget_acc."' and budget_acc_type_code='".$budget_acc_type_code."' and budget_acc_type='".$budget_acc_type."'");
   $check_duplicate_1=DB::select("select * from acc_budget_account_type where budget_acc_type_code='".$budget_acc_type_code."'");
   $check_duplicate_2=DB::select("select * from acc_budget_account_type where budget_acc_type='".$budget_acc_type."'");
   if ($check_duplicate || $check_duplicate_1 || $check_duplicate_2) {
       $duplicate_error=1;
   } else {
       $duplicate_error=0;
   }
   //  check duplicate

    $output = ['response' =>
             [
             'head_budget_acc_title'     => $head_budget_acc_title,
             'duplicate_error'     => $duplicate_error,
             ],
         ];
      return response()->json($output);
  }

  public function checkduplicate_forbudgetaccounttype(Request $request)
 {
    $input=$request->all();
    $company_code=strtoupper($input['company_code']);
    $head_budget_acc=strtoupper($input['head_budget_acc']);
    $budget_acc_type_code=strtoupper($input['budget_acc_type_code']);
    $budget_acc_type=strtoupper($input['budget_acc_type']);
     //  check duplicate
     $check_duplicate=DB::select("select * from acc_budget_account_type where assign_company='".$company_code."' and head_budget_acc_code='".$head_budget_acc."' and budget_acc_type_code='".$budget_acc_type_code."' and budget_acc_type='".$budget_acc_type."'");
     $check_duplicate_1=DB::select("select * from acc_budget_account_type where budget_acc_type_code='".$budget_acc_type_code."'");
     $check_duplicate_2=DB::select("select * from acc_budget_account_type where budget_acc_type='".$budget_acc_type."'");
     if ($check_duplicate || $check_duplicate_1 || $check_duplicate_2) {
         $duplicate_error=1;
     } else {
         $duplicate_error=0;
     }
     //  check duplicate

    $output = ['response' =>
             [
            //  'acc_title'     => $acc_title,
             'duplicate_error'     => $duplicate_error,
             ],
         ];
      return response()->json($output);
  }





//////////////      ASSIGN BUDGET ACCOUNT TYPE TO HEAD OF ACCOUNT, REPORT HEAD & CLASS        \\\\\\\\\\\\\\\\


public function budgetaccounttypetoheadofaccountCreate()
{
    // $data_acc=DB::table('acc_assign_budget_acc_type_head_acc')->where('status','Active')->orderby('id','DESC')->get();
    $data_list=DB::select("select assign_company,(select company_name from acc_companies where company_code=a.assign_company) as company_title,
    head_budget_acc_code,(select head_budget_acc from acc_head_of_budget_accounts where head_budget_acc_code=a.head_budget_acc_code) as head_acc_title,
    budget_acc_type_code,(select budget_acc_type from acc_budget_account_type where budget_acc_type_code=a.budget_acc_type_code) as budget_acc_title,
    created_at,status,id from acc_assign_budget_acc_type_head_acc a");
    return view('accounts.finance.budgeting_struc.budget_acc_type_to_head_of_acc.create',compact('data_list'));
}

public function budgetaccounttypetoheadofaccountList()
{
    // $data_acc=DB::table('acc_assign_budget_acc_type_head_acc')->where('status','Active')->orderby('id','DESC')->get();
    $data_list=DB::select("select assign_company,(select company_name from acc_companies where company_code=a.assign_company) as company_title,
    head_budget_acc_code,(select head_budget_acc from acc_head_of_budget_accounts where head_budget_acc_code=a.head_budget_acc_code) as head_acc_title,
    budget_acc_type_code,(select budget_acc_type from acc_budget_account_type where budget_acc_type_code=a.budget_acc_type_code) as budget_acc_title,
    created_at,status,id from acc_assign_budget_acc_type_head_acc a");
    return view('accounts.finance.budgeting_struc.budget_acc_type_to_head_of_acc.list',compact('data_list'));
}



public function budgetaccounttypetoheadofaccountStore(Request $request)
{
    // Validation
    $validator = Validator::make($request->all(), [
        'assign_company' => 'required',
        'head_budget_acc_code' => 'required',
        'budget_acc_type_code' => 'required'
    ],
    [
       'assign_company.required'=>'This Field is Required',
       'head_budget_acc_code.required'=>'This Field is Required',
       'budget_acc_type_code.required'=>'This Field is Required'
    ]);

    // Return the message
    if($validator->fails()){
        return Redirect::back()->withErrors($validator);
    }

    $userprofile = $request->session()->get('userinfo');

    $data=$request->all();

    $save_data = BudgetAccountTypeToHeadOfAccount::create(
        [
            'assign_company' => strtoupper($data['assign_company']),
            'head_budget_acc_code' => strtoupper($data['head_budget_acc_code']),
            'budget_acc_type_code' => strtoupper($data['budget_acc_type_code']),
            'created_by' => $userprofile->emp_id,
        ]
    );

    return redirect('/acc/budgetaccounttypetoheadofaccount/create')->with('success', 'Record Added Successfully');
}


public function budgetaccounttypetoheadofaccountEdit(Request $request)
{

  $input= $request->all();
  $id=base64_decode($input['id']);

  $data = DB::table('acc_assign_budget_acc_type_head_acc')->select('*')->where('id',$id)->first();

  return view("accounts.finance.budgeting_struc.budget_acc_type_to_head_of_acc.edit")->with(['data'=>$data]);

}


public function budgetaccounttypetoheadofaccountUpdate(Request $request)
{
      // Validation
    $validator = Validator::make($request->all(), [
        'assign_company' => 'required',
        'head_budget_acc_code' => 'required',
        'budget_acc_type_code' => 'required'
    ],
    [
        'assign_company.required'=>'This Field is Required',
        'head_budget_acc_code.required'=>'This Field is Required',
        'budget_acc_type_code.required'=>'This Field is Required'
    ]);

    // Return the message
    if($validator->fails()){
        return Redirect::back()->withErrors($validator);
    }

    $input= $request->all();
    $id=base64_decode($input['id']);
    $userprofile = $request->session()->get('userinfo');

    $edit_data=BudgetAccountTypeToHeadOfAccount::find($id);
    $edit_data->assign_company=strtoupper($input['assign_company']);
    $edit_data->head_budget_acc_code=strtoupper($input['head_budget_acc_code']);
    $edit_data->budget_acc_type_code=strtoupper($input['budget_acc_type_code']);
    $edit_data->updated_by=$userprofile->emp_id;
    if (!isset($input['status'])) {
        $edit_data->status="Not Active";
        }else {
        $edit_data->status="Active";
        }
    $edit_data->save();

    return redirect('/acc/budgetaccounttypetoheadofaccount/list')->with('success', 'Record Updated Successfully');

}


public function getcompanytitlebyid_forbudgetaccounttypetoheadofaccount(Request $request)
{
    // dd($request);
    $input=$request->all();
    $assign_company=strtoupper($input['assign_company']);
    $head_budget_acc_code=strtoupper($input['head_budget_acc_code']);
    $budget_acc_type_code=strtoupper($input['budget_acc_type_code']);
    $get_company_title=DB::select("select * from acc_companies where company_code='".$assign_company."'");
    if ($get_company_title) {
        $company_title=$get_company_title[0]->company_name;
        //Get Chart Of Account data by Company code

       // dd($chart_of_acc_data);
       $head_of_budget_account_list=DB::table('acc_head_of_budget_accounts')->where('assign_company',$assign_company)->where('status','Active')->get();
       $budget_account_type_list=DB::table('acc_budget_account_type')->where('assign_company',$assign_company)->where('status','Active')->get();

   //   Get Chart Of Account Title By Id
    } else {
       $company_title="";
       $head_of_budget_account_list="";
       $budget_account_type_list="";
    }

    //  check duplicate
    $check_duplicate=DB::select("select * from acc_assign_budget_acc_type_head_acc where assign_company='".$assign_company."' and head_budget_acc_code='".$head_budget_acc_code."' and budget_acc_type_code='".$budget_acc_type_code."'");
    if ($check_duplicate) {
        $duplicate_error=1;
    } else {
        $duplicate_error=0;
    }
    //  check duplicate

    $output = ['response' =>
             [
                'company_title'     => $company_title,
                'head_of_budget_account_list' =>$head_of_budget_account_list,
                'budget_account_type_list' => $budget_account_type_list,
                'duplicate_error'     => $duplicate_error
               //  'chartof_acc_title'     => $chartof_acc_title,
             ],
         ];


     return response()->json($output);
 }



 public function getbudgetheaddatabyid_forbudgetaccounttypetoheadofaccount(Request $request){

    $input=$request->all();
    $assign_company=strtoupper($input['assign_company']);
    $head_budget_acc_code=strtoupper($input['head_budget_acc_code']);
    $budget_acc_type_code=strtoupper($input['budget_acc_type_code']);
    $get_headofacc_title=DB::select("select * from acc_head_of_budget_accounts where head_budget_acc_code='".$head_budget_acc_code."'");
    if ($get_headofacc_title) {
        $headofacctype_title=$get_headofacc_title[0]->head_budget_acc;

 } else {
    $headofacctype_title="";
}
$check_duplicate=DB::select("select * from acc_assign_budget_acc_type_head_acc where assign_company='".$assign_company."' and head_budget_acc_code='".$head_budget_acc_code."' and budget_acc_type_code='".$budget_acc_type_code."'");


if ($check_duplicate) {
    $duplicate_error=1;
} else {
    $duplicate_error=0;
}
//  check duplicate

$output = ['response' =>
         [
            'headofacctype_title' =>  $headofacctype_title,
            'duplicate_error'     => $duplicate_error
         ],
     ];


 return response()->json($output);

 }


 public function getbudgetacctypedatabyid_forbudgetaccounttypetoheadofaccount(Request $request){

    $input=$request->all();
    $assign_company=strtoupper($input['assign_company']);
    $head_budget_acc_code=strtoupper($input['head_budget_acc_code']);
    $budget_acc_type_code=strtoupper($input['budget_acc_type_code']);
    $get_headofacctyp_title=DB::select("select * from acc_budget_account_type where budget_acc_type_code='".$budget_acc_type_code."'");
    if ($get_headofacctyp_title) {
        $headofacctype_title=$get_headofacctyp_title[0]->budget_acc_type;

 } else {
    $headofacctype_title="";
}
$check_duplicate=DB::select("select * from acc_assign_budget_acc_type_head_acc where assign_company='".$assign_company."' and head_budget_acc_code='".$head_budget_acc_code."' and budget_acc_type_code='".$budget_acc_type_code."'");


if ($check_duplicate) {
    $duplicate_error=1;
} else {
    $duplicate_error=0;
}
//  check duplicate

$output = ['response' =>
         [
            'headofacctype_title' =>  $headofacctype_title,
            'duplicate_error'     => $duplicate_error
         ],
     ];


 return response()->json($output);

 }






 public function checkduplicatedata_forbudgetaccounttypetoheadofaccount(Request $request)
 {
      $input=$request->all();
      $assign_company=strtoupper($input['assign_company']);
      $head_budget_acc_code=strtoupper($input['head_budget_acc_code']);
      $budget_acc_type_code=strtoupper($input['budget_acc_type_code']);
       //  check duplicate
       $check_duplicate=DB::select("select * from acc_assign_budget_acc_type_head_acc where assign_company='".$assign_company."' and head_budget_acc_code='".$head_budget_acc_code."' and budget_acc_type_code='".$budget_acc_type_code."'");


     if ($check_duplicate) {
         $duplicate_error=1;
     } else {
         $duplicate_error=0;
     }
     //  check duplicate

     $output = ['response' =>
              [
              'duplicate_error'     => $duplicate_error,
              ],
          ];
       return response()->json($output);
 }








//////////////      CREATE BUDGET GROUP ACCOUNTS        \\\\\\\\\\\\\\\\



public function budgetgroupaccountList()

{

    $data_acc=DB::table('acc_budget_group_accounts')->where('status','Active')->orderby('id','DESC')->get();

    $data_list=DB::select("select company,(select company_name from acc_companies where company_code=a.company) as company_title,

    report_head_title,(select define_head_title from acc_report_head_title where define_head_title_code=a.report_head_title) as report_title,

    report_class,(select define_class from acc_report_class where define_class_code=a.report_class) as report_class_title,

    particular_budget_head,(select particulars_class from acc_particulars_for_report_class where particulars_code=a.particular_budget_head) as particular_title,

    budget_head_acc_code,(select head_budget_acc from acc_head_of_budget_accounts where head_budget_acc_code=a.budget_head_acc_code) as head_acc_title,

    budget_acc_type_code,(select budget_acc_type from acc_budget_account_type where budget_acc_type_code=a.budget_acc_type_code) as budget_acc_title,

    budget_group_acc_code,(select budget_group_acc_code from acc_budget_group_accounts where budget_group_acc=a.budget_group_acc_code) as budget_group_acc_title,

    budget_group_acc,(select budget_group_acc from acc_budget_account_type where budget_acc_type_code=a.budget_group_acc) as budget_g_acc_title,

    created_at,status,id from acc_budget_group_accounts a");

    return view('accounts.finance.budgeting_struc.budget_group_acc.list',compact('data_list'));

}



public function budgetgroupaccountCreate()

{


    $data_list=DB::select("select company,(select company_name from acc_companies where company_code=a.company) as company_title,

    report_head_title,(select define_head_title from acc_report_head_title where define_head_title_code=a.report_head_title) as report_title,

    report_class,(select define_class from acc_report_class where define_class_code=a.report_class) as report_class_title,

    particular_budget_head,(select particulars_class from acc_particulars_for_report_class where particulars_code=a.particular_budget_head) as particular_title,

    budget_head_acc_code,(select head_budget_acc from acc_head_of_budget_accounts where head_budget_acc_code=a.budget_head_acc_code) as head_acc_title,

    budget_acc_type_code,(select budget_acc_type from acc_budget_account_type where budget_acc_type_code=a.budget_acc_type_code) as budget_acc_title,

    budget_group_acc_code,(select budget_group_acc_code from acc_budget_group_accounts where budget_group_acc=a.budget_group_acc_code) as budget_group_acc_title,

    budget_group_acc,(select budget_group_acc from acc_budget_account_type where budget_acc_type_code=a.budget_group_acc) as budget_g_acc_title,

    created_at,status,id from acc_budget_group_accounts a");

    return view('accounts.finance.budgeting_struc.budget_group_acc.create',compact('data_list'));

}

public function budgetgroupaccountStore(Request $request)
{

    // Validation
    $validator = Validator::make($request->all(), [
        'company' => 'required',
        'report_head_title' => 'required',
        'report_class' => 'required',
        'particular_budget_head' => 'required',
        'budget_head_acc_code' => 'required',
        'budget_acc_type_code' => 'required',
        'budget_group_acc_code' => 'required',
        'budget_group_acc' => 'required'
    ],
    [
       'company.required'=>'This Field is Required',
       'report_head_title.required'=>'This Field is Required',
       'report_class.required'=>'This Field is Required',
       'particular_budget_head.required'=>'This Field is Required',
       'budget_head_acc_code.required'=>'This Field is Required',
       'budget_acc_type_code.required'=>'This Field is Required',
       'budget_group_acc_code.required'=>'This Field is Required',
       'budget_group_acc.required'=>'This Field is Required'
    ]);

    // Return the message
    if($validator->fails()){
        return Redirect::back()->withErrors($validator);
    }

    $userprofile = $request->session()->get('userinfo');

    $data=$request->all();

    $save_data = BudgetGroupAccount::create(
        [
            'company' => strtoupper($data['company']),
            'report_head_title' => strtoupper($data['report_head_title']),
            'report_class' => strtoupper($data['report_class']),
            'particular_budget_head' => strtoupper($data['particular_budget_head']),
            'budget_head_acc_code' => strtoupper($data['budget_head_acc_code']),
            'budget_acc_type_code' => strtoupper($data['budget_acc_type_code']),
            'budget_group_acc_code' => strtoupper($data['budget_group_acc_code']),
            'budget_group_acc' => strtoupper($data['budget_group_acc']),
            'created_by' => $userprofile->emp_id
        ]
    );

    return redirect('/acc/budgetgroupaccount/create')->with('success', 'Record Added Successfully');
}



public function budgetgroupaccountEdit(Request $request)
{

  $input= $request->all();
  $id=base64_decode($input['id']);
  $data = DB::table('acc_budget_group_accounts')->select('*')->where('id',$id)->first();
  return view("accounts.finance.budgeting_struc.budget_group_acc.edit")->with(['data'=>$data]);
 }

public function budgetgroupaccountUpdate(Request $request)
{
    // Validation
    $validator = Validator::make($request->all(), [
        'company' => 'required',
        'report_head_title' => 'required',
        'report_class' => 'required',
        'particular_budget_head' => 'required',
        'budget_head_acc_code' => 'required',
        'budget_acc_type_code' => 'required',
        'budget_group_acc' => 'required'
    ],
    [
       'company.required'=>'This Field is Required',
       'report_head_title.required'=>'This Field is Required',
       'report_class.required'=>'This Field is Required',
       'particular_budget_head.required'=>'This Field is Required',
       'budget_head_acc_code.required'=>'This Field is Required',
       'budget_acc_type_code.required'=>'This Field is Required',
       'budget_group_acc.required'=>'This Field is Required'
    ]);

 // Return the message
 if($validator->fails()){
     return Redirect::back()->withErrors($validator);
 }

  $input= $request->all();
  $id=base64_decode($input['id']);
  $userprofile = $request->session()->get('userinfo');

  $edit_data=BudgetGroupAccount::find($id);
  $edit_data->company=strtoupper($input['company']);
  $edit_data->report_head_title=strtoupper($input['report_head_title']);
  $edit_data->report_class=strtoupper($input['report_class']);
  $edit_data->particular_budget_head=strtoupper($input['particular_budget_head']);
  $edit_data->budget_head_acc_code=strtoupper($input['budget_head_acc_code']);
  $edit_data->budget_acc_type_code=strtoupper($input['budget_acc_type_code']);
  $edit_data->budget_group_acc=strtoupper($input['budget_group_acc']);
  $edit_data->updated_by=$userprofile->emp_id;
  if (!isset($input['status'])) {
    $edit_data->status="Not Active";
    }else {
    $edit_data->status="Active";
    }
  $edit_data->save();

  return redirect('/acc/budgetgroupaccount/list')->with('success', 'Record Updated Successfully');

}


public function getcompanytitlebyid_forbudgetgroupaccount(Request $request)
{
    $input=$request->all();
    $company_code=strtoupper($input['company_code']);
    $report_head_title=strtoupper($input['report_head_title']);
    $report_class=strtoupper($input['report_class']);
    $particular_budget_head=strtoupper($input['particular_budget_head']);
    $budget_head_acc_code=strtoupper($input['budget_head_acc_code']);
    $budget_acc_type_code=strtoupper($input['budget_acc_type_code']);
    $budget_group_acc_code=strtoupper($input['budget_group_acc_code']);
    $budget_group_acc=strtoupper($input['budget_group_acc']);
    $get_company_title=DB::select("select * from acc_companies where company_code='".$company_code."'");
    if ($get_company_title) {
        $company_title=$get_company_title[0]->company_name;
        //Get Chart Of Account data by Company code

       // dd($chart_of_acc_data);
       $report_head_list=DB::table('acc_report_head_title')->where('assign_company',$company_code)->whereIn('define_head_title_code',['HUBG0001'])->where('status','Active')->get();
       $report_class_list=DB::table('acc_report_class')->where('assign_company',$company_code)->whereIn('define_class_code',['HUBGF0001','HUBGFA0001','HUBGP0001','HUBGPA0001','HUBGCE0001'])->where('status','Active')->get();
       $particulars_report_class_list=DB::table('acc_particulars_for_report_class')->where('company',$company_code)->whereIn('particulars_code',['HUBGPR0001'])->where('status','Active')->get();
       $head_of_budget_account_list=DB::table('acc_head_of_budget_accounts')->where('assign_company',$company_code)->where('status','Active')->get();
       $budget_account_type_list=DB::table('acc_budget_account_type')->where('assign_company',$company_code)->where('status','Active')->get();

   //   Get Chart Of Account Title By Id
    } else {
       $company_title="";
       $report_head_list="";
       $report_class_list="";
       $particulars_report_class_list="";
       $head_of_budget_account_list="";
       $budget_account_type_list="";
    }

    //  check duplicate
    $check_duplicate=DB::select("select * from acc_budget_group_accounts where company='".$company_code."' and report_head_title='".$report_head_title."' and report_class='".$report_class."' and particular_budget_head='".$particular_budget_head."' and budget_head_acc_code='".$budget_head_acc_code."' and budget_acc_type_code='".$budget_acc_type_code."' and budget_group_acc_code='".$budget_group_acc_code."' and budget_group_acc='".$budget_group_acc."'");
    if ($check_duplicate) {
        $duplicate_error=1;
    } else {
        $duplicate_error=0;
    }
    //  check duplicate

    $output = ['response' =>
             [
                'company_title'     => $company_title,
                'report_head_list' =>  $report_head_list,
                'report_class_list' => $report_class_list,
                'particulars_report_class_list' => $particulars_report_class_list,
                'head_of_budget_account_list' =>$head_of_budget_account_list,
                'budget_account_type_list' => $budget_account_type_list,
                'duplicate_error'     => $duplicate_error
               //  'chartof_acc_title'     => $chartof_acc_title,
             ],
         ];


     return response()->json($output);
 }


 public function getreportheadtitledatabyid_forbudgetgroupaccount(Request $request){

    $input=$request->all();
    $company_code=strtoupper($input['company_code']);
    $report_head_title=strtoupper($input['report_head_title']);
    $report_class=strtoupper($input['report_class']);
    $particular_budget_head=strtoupper($input['particular_budget_head']);
    $budget_head_acc_code=strtoupper($input['budget_head_acc_code']);
    $budget_acc_type_code=strtoupper($input['budget_acc_type_code']);
    $budget_group_acc_code=strtoupper($input['budget_group_acc_code']);
    $budget_group_acc=strtoupper($input['budget_group_acc']);
    $get_report_head_title=DB::select("select * from acc_report_head_title where define_head_title_code='".$report_head_title."'");
    if ($get_report_head_title) {
        $report_head_title=$get_report_head_title[0]->define_head_title;

 } else {
    $report_head_title="";
}
$check_duplicate=DB::select("select * from acc_budget_group_accounts where company='".$company_code."' and report_head_title='".$report_head_title."' and report_class='".$report_class."' and particular_budget_head='".$particular_budget_head."' and budget_head_acc_code='".$budget_head_acc_code."' and budget_acc_type_code='".$budget_acc_type_code."' and budget_group_acc_code='".$budget_group_acc_code."' and budget_group_acc='".$budget_group_acc."'");

if ($check_duplicate) {
    $duplicate_error=1;
} else {
    $duplicate_error=0;
}
//  check duplicate

$output = ['response' =>
         [
            'report_head_title' =>  $report_head_title,
            'duplicate_error'     => $duplicate_error
         ],
     ];


 return response()->json($output);

 }

 public function getreportclassdatabyid_forbudgetgroupaccount(Request $request){

    $input=$request->all();
    $company_code=strtoupper($input['company_code']);
    $report_head_title=strtoupper($input['report_head_title']);
    $report_class=strtoupper($input['report_class']);
    $particular_budget_head=strtoupper($input['particular_budget_head']);
    $budget_head_acc_code=strtoupper($input['budget_head_acc_code']);
    $budget_acc_type_code=strtoupper($input['budget_acc_type_code']);
    $budget_group_acc_code=strtoupper($input['budget_group_acc_code']);
    $budget_group_acc=strtoupper($input['budget_group_acc']);
    $get_report_class_title=DB::select("select * from acc_report_class where define_class_code='".$report_class."'");
    if ($get_report_class_title) {
        $report_class_title=$get_report_class_title[0]->define_class;

 } else {
    $report_class_title="";
}
$check_duplicate=DB::select("select * from acc_budget_group_accounts where company='".$company_code."' and report_head_title='".$report_head_title."' and report_class='".$report_class."' and particular_budget_head='".$particular_budget_head."' and budget_head_acc_code='".$budget_head_acc_code."' and budget_acc_type_code='".$budget_acc_type_code."' and budget_group_acc_code='".$budget_group_acc_code."' and budget_group_acc='".$budget_group_acc."'");

if ($check_duplicate) {
    $duplicate_error=1;
} else {
    $duplicate_error=0;
}
//  check duplicate

$output = ['response' =>
         [
            'report_class_title' =>  $report_class_title,
            'duplicate_error'     => $duplicate_error
         ],
     ];


 return response()->json($output);

 }


 public function getpheadaccdatabyid_forbudgetgroupaccount(Request $request){

    $input=$request->all();
    $company_code=strtoupper($input['company_code']);
    $report_head_title=strtoupper($input['report_head_title']);
    $report_class=strtoupper($input['report_class']);
    $particular_budget_head=strtoupper($input['particular_budget_head']);
    $budget_head_acc_code=strtoupper($input['budget_head_acc_code']);
    $budget_acc_type_code=strtoupper($input['budget_acc_type_code']);
    $budget_group_acc_code=strtoupper($input['budget_group_acc_code']);
    $budget_group_acc=strtoupper($input['budget_group_acc']);
    $get_p_head_acc_title=DB::select("select * from acc_particulars_for_report_class where particulars_code='".$particular_budget_head."'");
    if ($get_p_head_acc_title) {
        $p_head_acc_title=$get_p_head_acc_title[0]->particulars_class;

 } else {
    $p_head_acc_title="";
}
$check_duplicate=DB::select("select * from acc_budget_group_accounts where company='".$company_code."' and report_head_title='".$report_head_title."' and report_class='".$report_class."' and particular_budget_head='".$particular_budget_head."' and budget_head_acc_code='".$budget_head_acc_code."' and budget_acc_type_code='".$budget_acc_type_code."' and budget_group_acc_code='".$budget_group_acc_code."' and budget_group_acc='".$budget_group_acc."'");

if ($check_duplicate) {
    $duplicate_error=1;
} else {
    $duplicate_error=0;
}
//  check duplicate

$output = ['response' =>
         [
            'p_head_acc_title' =>  $p_head_acc_title,
            'duplicate_error'     => $duplicate_error
         ],
     ];


 return response()->json($output);

 }

 public function getbudgetheaddatabyid_forbudgetgroupaccount(Request $request){

    $input=$request->all();
    $company_code=strtoupper($input['company_code']);
    $report_head_title=strtoupper($input['report_head_title']);
    $report_class=strtoupper($input['report_class']);
    $particular_budget_head=strtoupper($input['particular_budget_head']);
    $budget_head_acc_code=strtoupper($input['budget_head_acc_code']);
    $budget_acc_type_code=strtoupper($input['budget_acc_type_code']);
    $budget_group_acc_code=strtoupper($input['budget_group_acc_code']);
    $budget_group_acc=strtoupper($input['budget_group_acc']);
    $get_headofacc_title=DB::select("select * from acc_head_of_budget_accounts where head_budget_acc_code='".$budget_head_acc_code."'");
    if ($get_headofacc_title) {
        $headofacc_title=$get_headofacc_title[0]->head_budget_acc;

 } else {
    $headofacc_title="";
}
$check_duplicate=DB::select("select * from acc_budget_group_accounts where company='".$company_code."' and report_head_title='".$report_head_title."' and report_class='".$report_class."' and particular_budget_head='".$particular_budget_head."' and budget_head_acc_code='".$budget_head_acc_code."' and budget_acc_type_code='".$budget_acc_type_code."' and budget_group_acc_code='".$budget_group_acc_code."' and budget_group_acc='".$budget_group_acc."'");

if ($check_duplicate) {
    $duplicate_error=1;
} else {
    $duplicate_error=0;
}
//  check duplicate

$output = ['response' =>
         [
            'headofacc_title' =>  $headofacc_title,
            'duplicate_error'     => $duplicate_error
         ],
     ];


 return response()->json($output);

 }


 public function getbudgetacctypedatabyid_forbudgetgroupaccount(Request $request){

    $input=$request->all();
    $company_code=strtoupper($input['company_code']);
    $report_head_title=strtoupper($input['report_head_title']);
    $report_class=strtoupper($input['report_class']);
    $particular_budget_head=strtoupper($input['particular_budget_head']);
    $budget_head_acc_code=strtoupper($input['budget_head_acc_code']);
    $budget_acc_type_code=strtoupper($input['budget_acc_type_code']);
    $budget_group_acc_code=strtoupper($input['budget_group_acc_code']);
    $budget_group_acc=strtoupper($input['budget_group_acc']);
    $get_headofacctyp_title=DB::select("select * from acc_budget_account_type where budget_acc_type_code='".$budget_acc_type_code."'");
    if ($get_headofacctyp_title) {
        $headofacctype_title=$get_headofacctyp_title[0]->budget_acc_type;

 } else {
    $headofacctype_title="";
}
$check_duplicate=DB::select("select * from acc_budget_group_accounts where company='".$company_code."' and report_head_title='".$report_head_title."' and report_class='".$report_class."' and particular_budget_head='".$particular_budget_head."' and budget_head_acc_code='".$budget_head_acc_code."' and budget_acc_type_code='".$budget_acc_type_code."' and budget_group_acc_code='".$budget_group_acc_code."' and budget_group_acc='".$budget_group_acc."'");

if ($check_duplicate) {
    $duplicate_error=1;
} else {
    $duplicate_error=0;
}
//  check duplicate

$output = ['response' =>
         [
            'headofacctype_title' =>  $headofacctype_title,
            'duplicate_error'     => $duplicate_error
         ],
     ];


 return response()->json($output);

 }

 public function checkduplicatedata_forbudgetgroupaccount(Request $request)
 {
      $input=$request->all();
      $company_code=strtoupper($input['company_code']);
      $report_head_title=strtoupper($input['report_head_title']);
      $report_class=strtoupper($input['report_class']);
      $particular_budget_head=strtoupper($input['particular_budget_head']);
      $budget_head_acc_code=strtoupper($input['budget_head_acc_code']);
      $budget_acc_type_code=strtoupper($input['budget_acc_type_code']);
      $budget_group_acc_code=strtoupper($input['budget_group_acc_code']);
      $budget_group_acc=strtoupper($input['budget_group_acc']);
       //  check duplicate
       $check_duplicate=DB::select("select * from acc_budget_group_accounts where company='".$company_code."' and report_head_title='".$report_head_title."' and report_class='".$report_class."' and particular_budget_head='".$particular_budget_head."' and budget_head_acc_code='".$budget_head_acc_code."' and budget_acc_type_code='".$budget_acc_type_code."' and budget_group_acc_code='".$budget_group_acc_code."' and budget_group_acc='".$budget_group_acc."'");
       $check_duplicate_1=DB::select("select * from acc_budget_group_accounts where budget_group_acc_code='".$budget_group_acc_code."'");
       $check_duplicate_2=DB::select("select * from acc_budget_group_accounts where budget_group_acc='".$budget_group_acc."'");
     if ($check_duplicate || $check_duplicate_1 || $check_duplicate_2) {
         $duplicate_error=1;
     } else {
         $duplicate_error=0;
     }
     //  check duplicate

     $output = ['response' =>
              [
              'duplicate_error'     => $duplicate_error,
              ],
          ];
       return response()->json($output);
 }






/////////////////////BUDGET GROUP ACCOUNT TO BUDGET HEAD & ACCOUNT TYPE


public function budgetgroupaccounttobudgetheadandaccounttypeList()

{

    $data_acc=DB::table('acc_assign_budget_group_acc_budget_head_acc_type')->where('status','Active')->orderby('id','DESC')->get();

    $data_list=DB::select("select company,(select company_name from acc_companies where company_code=a.company) as company_title,

    report_head_title,(select define_head_title from acc_report_head_title where define_head_title_code=a.report_head_title) as report_title,

    report_class,(select define_class from acc_report_class where define_class_code=a.report_class) as report_class_title,

    particular_budget_head,(select particulars_class from acc_particulars_for_report_class where particulars_code=a.particular_budget_head) as particular_title,

    budget_head_acc_code,(select head_budget_acc from acc_head_of_budget_accounts where head_budget_acc_code=a.budget_head_acc_code) as head_acc_title,

    budget_acc_type_code,(select budget_acc_type from acc_budget_account_type where budget_acc_type_code=a.budget_acc_type_code) as budget_acc_title,

    budget_group_acc_code,(select budget_group_acc from acc_budget_group_accounts where budget_group_acc_code=a.budget_group_acc_code) as budget_group_acc_title,

    created_at,status,id from acc_assign_budget_group_acc_budget_head_acc_type a");

    return view('accounts.finance.budgeting_struc.budget_group_acc_to_budget_head&acc_type.list',compact('data_list'));

}



public function budgetgroupaccounttobudgetheadandaccounttypeCreate()

{


        $data_list=DB::select("select company,(select company_name from acc_companies where company_code=a.company) as company_title,

        report_head_title,(select define_head_title from acc_report_head_title where define_head_title_code=a.report_head_title) as report_title,

        report_class,(select define_class from acc_report_class where define_class_code=a.report_class) as report_class_title,

        particular_budget_head,(select particulars_class from acc_particulars_for_report_class where particulars_code=a.particular_budget_head) as particular_title,

        budget_head_acc_code,(select head_budget_acc from acc_head_of_budget_accounts where head_budget_acc_code=a.budget_head_acc_code) as head_acc_title,

        budget_acc_type_code,(select budget_acc_type from acc_budget_account_type where budget_acc_type_code=a.budget_acc_type_code) as budget_acc_title,

        budget_group_acc_code,(select budget_group_acc from acc_budget_group_accounts where budget_group_acc_code=a.budget_group_acc_code) as budget_group_acc_title,

        created_at,status,id from acc_assign_budget_group_acc_budget_head_acc_type a");

        // dd($data_list);

    return view('accounts.finance.budgeting_struc.budget_group_acc_to_budget_head&acc_type.create',compact('data_list'));

}

public function budgetgroupaccounttobudgetheadandaccounttypeStore(Request $request)
{

    // Validation
    $validator = Validator::make($request->all(), [
        'company' => 'required',
        'report_head_title' => 'required',
        'report_class' => 'required',
        'particular_budget_head' => 'required',
        'budget_head_acc_code' => 'required',
        'budget_acc_type_code' => 'required',
        'budget_group_acc_code' => 'required',
    ],
    [
       'company.required'=>'This Field is Required',
       'report_head_title.required'=>'This Field is Required',
       'report_class.required'=>'This Field is Required',
       'particular_budget_head.required'=>'This Field is Required',
       'budget_head_acc_code.required'=>'This Field is Required',
       'budget_acc_type_code.required'=>'This Field is Required',
       'budget_group_acc_code.required'=>'This Field is Required',
    ]);

    // Return the message
    if($validator->fails()){
        return Redirect::back()->withErrors($validator);
    }

    $userprofile = $request->session()->get('userinfo');

    $data=$request->all();

    $save_data = BudgetGroupAcoountToBudgetHeadAndAccountType::create(
        [
            'company' => strtoupper($data['company']),
            'report_head_title' => strtoupper($data['report_head_title']),
            'report_class' => strtoupper($data['report_class']),
            'particular_budget_head' => strtoupper($data['particular_budget_head']),
            'budget_head_acc_code' => strtoupper($data['budget_head_acc_code']),
            'budget_acc_type_code' => strtoupper($data['budget_acc_type_code']),
            'budget_group_acc_code' => strtoupper($data['budget_group_acc_code']),
            'created_by' => $userprofile->emp_id
        ]
    );

    return redirect('/acc/budgetgroupaccounttobudgetheadandaccounttype/create')->with('success', 'Record Added Successfully');
}



public function budgetgroupaccounttobudgetheadandaccounttypeEdit(Request $request)
{

  $input= $request->all();
  $id=base64_decode($input['id']);
  $data = DB::table('acc_assign_budget_group_acc_budget_head_acc_type')->select('*')->where('id',$id)->first();
  return view("accounts.finance.budgeting_struc.budget_group_acc_to_budget_head&acc_type.edit")->with(['data'=>$data]);
 }

public function budgetgroupaccounttobudgetheadandaccounttypeUpdate(Request $request)
{
    // Validation
    $validator = Validator::make($request->all(), [
        'company' => 'required',
        'report_head_title' => 'required',
        'report_class' => 'required',
        'particular_budget_head' => 'required',
        'budget_head_acc_code' => 'required',
        'budget_acc_type_code' => 'required',
        'budget_group_acc_code' => 'required',
    ],
    [
       'company.required'=>'This Field is Required',
       'report_head_title.required'=>'This Field is Required',
       'report_class.required'=>'This Field is Required',
       'particular_budget_head.required'=>'This Field is Required',
       'budget_head_acc_code.required'=>'This Field is Required',
       'budget_acc_type_code.required'=>'This Field is Required',
       'budget_group_acc_code.required'=>'This Field is Required',
    ]);

 // Return the message
 if($validator->fails()){
     return Redirect::back()->withErrors($validator);
 }

  $input= $request->all();
  $id=base64_decode($input['id']);
  $userprofile = $request->session()->get('userinfo');

  $edit_data=BudgetGroupAcoountToBudgetHeadAndAccountType::find($id);
  $edit_data->company=strtoupper($input['company']);
  $edit_data->report_head_title=strtoupper($input['report_head_title']);
  $edit_data->report_class=strtoupper($input['report_class']);
  $edit_data->particular_budget_head=strtoupper($input['particular_budget_head']);
  $edit_data->budget_head_acc_code=strtoupper($input['budget_head_acc_code']);
  $edit_data->budget_acc_type_code=strtoupper($input['budget_acc_type_code']);
  $edit_data->budget_group_acc_code=strtoupper($input['budget_group_acc_code']);
  $edit_data->updated_by=$userprofile->emp_id;
  if (!isset($input['status'])) {
    $edit_data->status="Not Active";
    }else {
    $edit_data->status="Active";
    }
  $edit_data->save();

  return redirect('/acc/budgetgroupaccounttobudgetheadandaccounttype/list')->with('success', 'Record Updated Successfully');

}





public function getcompanytitlebyid_forbudgetgroupaccounttobudgetheadandaccounttype(Request $request)
{
    $input=$request->all();
    $company_code=strtoupper($input['company_code']);
    $report_head_title=strtoupper($input['report_head_title']);
    $report_class=strtoupper($input['report_class']);
    $particular_budget_head=strtoupper($input['particular_budget_head']);
    $budget_head_acc_code=strtoupper($input['budget_head_acc_code']);
    $budget_acc_type_code=strtoupper($input['budget_acc_type_code']);
    $budget_group_acc_code=strtoupper($input['budget_group_acc_code']);
    $get_company_title=DB::select("select * from acc_companies where company_code='".$company_code."'");
    if ($get_company_title) {
        $company_title=$get_company_title[0]->company_name;
        //Get Chart Of Account data by Company code

       // dd($chart_of_acc_data);
       $report_head_list=DB::table('acc_report_head_title')->where('assign_company',$company_code)->whereIn('define_head_title_code',['HUBG0001'])->where('status','Active')->get();
       $report_class_list=DB::table('acc_report_class')->where('assign_company',$company_code)->whereIn('define_class_code',['HUBGF0001','HUBGFA0001','HUBGP0001','HUBGPA0001','HUBGCE0001'])->where('status','Active')->get();
       $particulars_report_class_list=DB::table('acc_particulars_for_report_class')->where('company',$company_code)->whereIn('particulars_code',['HUBGPR0001'])->where('status','Active')->get();
       $head_of_budget_account_list=DB::table('acc_head_of_budget_accounts')->where('assign_company',$company_code)->where('status','Active')->get();
       $budget_account_type_list=DB::table('acc_budget_account_type')->where('assign_company',$company_code)->where('status','Active')->get();
       $budget_group_list=DB::table('acc_budget_group_accounts')->where('company',$company_code)->where('status','Active')->get();
   //   Get Chart Of Account Title By Id
    } else {
       $company_title="";
       $report_head_list="";
       $report_class_list="";
       $particulars_report_class_list="";
       $head_of_budget_account_list="";
       $budget_account_type_list="";
       $budget_group_list="";
    }

    //  check duplicate
    $check_duplicate=DB::select("select * from acc_assign_budget_group_acc_budget_head_acc_type where company='".$company_code."' and report_head_title='".$report_head_title."' and report_class='".$report_class."' and particular_budget_head='".$particular_budget_head."' and budget_head_acc_code='".$budget_head_acc_code."' and budget_acc_type_code='".$budget_acc_type_code."' and budget_group_acc_code='".$budget_group_acc_code."'");
    if ($check_duplicate) {
        $duplicate_error=1;
    } else {
        $duplicate_error=0;
    }
    //  check duplicate

    $output = ['response' =>
             [
                'company_title'     => $company_title,
                'report_head_list' =>  $report_head_list,
                'report_class_list' => $report_class_list,
                'particulars_report_class_list' => $particulars_report_class_list,
                'head_of_budget_account_list' =>$head_of_budget_account_list,
                'budget_account_type_list' => $budget_account_type_list,
                'budget_group_list' => $budget_group_list,
                'duplicate_error'     => $duplicate_error
               //  'chartof_acc_title'     => $chartof_acc_title,
             ],
         ];


     return response()->json($output);
 }


 public function getreportheadtitledatabyid_forbudgetgroupaccounttobudgetheadandaccounttype(Request $request){

    $input=$request->all();
    $company_code=strtoupper($input['company_code']);
    $report_head_title=strtoupper($input['report_head_title']);
    $report_class=strtoupper($input['report_class']);
    $particular_budget_head=strtoupper($input['particular_budget_head']);
    $budget_head_acc_code=strtoupper($input['budget_head_acc_code']);
    $budget_acc_type_code=strtoupper($input['budget_acc_type_code']);
    $budget_group_acc_code=strtoupper($input['budget_group_acc_code']);
    $get_report_head_title=DB::select("select * from acc_report_head_title where define_head_title_code='".$report_head_title."'");
    if ($get_report_head_title) {
        $report_head_title=$get_report_head_title[0]->define_head_title;

 } else {
    $report_head_title="";
}
$check_duplicate=DB::select("select * from acc_assign_budget_group_acc_budget_head_acc_type where company='".$company_code."' and report_head_title='".$report_head_title."' and report_class='".$report_class."' and particular_budget_head='".$particular_budget_head."' and budget_head_acc_code='".$budget_head_acc_code."' and budget_acc_type_code='".$budget_acc_type_code."' and budget_group_acc_code='".$budget_group_acc_code."'");

if ($check_duplicate) {
    $duplicate_error=1;
} else {
    $duplicate_error=0;
}
//  check duplicate

$output = ['response' =>
         [
            'report_head_title' =>  $report_head_title,
            'duplicate_error'     => $duplicate_error
         ],
     ];


 return response()->json($output);

 }

 public function getreportclassdatabyid_forbudgetgroupaccounttobudgetheadandaccounttype(Request $request){

    $input=$request->all();
    $company_code=strtoupper($input['company_code']);
    $report_head_title=strtoupper($input['report_head_title']);
    $report_class=strtoupper($input['report_class']);
    $particular_budget_head=strtoupper($input['particular_budget_head']);
    $budget_head_acc_code=strtoupper($input['budget_head_acc_code']);
    $budget_acc_type_code=strtoupper($input['budget_acc_type_code']);
    $budget_group_acc_code=strtoupper($input['budget_group_acc_code']);
    $get_report_class_title=DB::select("select * from acc_report_class where define_class_code='".$report_class."'");
    if ($get_report_class_title) {
        $report_class_title=$get_report_class_title[0]->define_class;

 } else {
    $report_class_title="";
}
$check_duplicate=DB::select("select * from acc_assign_budget_group_acc_budget_head_acc_type where company='".$company_code."' and report_head_title='".$report_head_title."' and report_class='".$report_class."' and particular_budget_head='".$particular_budget_head."' and budget_head_acc_code='".$budget_head_acc_code."' and budget_acc_type_code='".$budget_acc_type_code."' and budget_group_acc_code='".$budget_group_acc_code."'");

if ($check_duplicate) {
    $duplicate_error=1;
} else {
    $duplicate_error=0;
}
//  check duplicate

$output = ['response' =>
         [
            'report_class_title' =>  $report_class_title,
            'duplicate_error'     => $duplicate_error
         ],
     ];


 return response()->json($output);

 }


 public function getpheadaccdatabyid_forbudgetgroupaccounttobudgetheadandaccounttype(Request $request){

    $input=$request->all();
    $company_code=strtoupper($input['company_code']);
    $report_head_title=strtoupper($input['report_head_title']);
    $report_class=strtoupper($input['report_class']);
    $particular_budget_head=strtoupper($input['particular_budget_head']);
    $budget_head_acc_code=strtoupper($input['budget_head_acc_code']);
    $budget_acc_type_code=strtoupper($input['budget_acc_type_code']);
    $budget_group_acc_code=strtoupper($input['budget_group_acc_code']);
    $get_p_head_acc_title=DB::select("select * from acc_particulars_for_report_class where particulars_code='".$particular_budget_head."'");
    if ($get_p_head_acc_title) {
        $p_head_acc_title=$get_p_head_acc_title[0]->particulars_class;

 } else {
    $p_head_acc_title="";
}

$check_duplicate=DB::select("select * from acc_assign_budget_group_acc_budget_head_acc_type where company='".$company_code."' and report_head_title='".$report_head_title."' and report_class='".$report_class."' and particular_budget_head='".$particular_budget_head."' and budget_head_acc_code='".$budget_head_acc_code."' and budget_acc_type_code='".$budget_acc_type_code."' and budget_group_acc_code='".$budget_group_acc_code."'");

if ($check_duplicate) {
    $duplicate_error=1;
} else {
    $duplicate_error=0;
}
//  check duplicate

$output = ['response' =>
         [
            'p_head_acc_title' =>  $p_head_acc_title,
            'duplicate_error'     => $duplicate_error
         ],
     ];


 return response()->json($output);

 }

 public function getbudgetheaddatabyid_forbudgetgroupaccounttobudgetheadandaccounttype(Request $request){

    $input=$request->all();
    $company_code=strtoupper($input['company_code']);
    $report_head_title=strtoupper($input['report_head_title']);
    $report_class=strtoupper($input['report_class']);
    $particular_budget_head=strtoupper($input['particular_budget_head']);
    $budget_head_acc_code=strtoupper($input['budget_head_acc_code']);
    $budget_acc_type_code=strtoupper($input['budget_acc_type_code']);
    $budget_group_acc_code=strtoupper($input['budget_group_acc_code']);
    $get_headofacc_title=DB::select("select * from acc_head_of_budget_accounts where head_budget_acc_code='".$budget_head_acc_code."'");
    if ($get_headofacc_title) {
        $headofacctype_title=$get_headofacc_title[0]->head_budget_acc;

 } else {
    $headofacctype_title="";
}
$check_duplicate=DB::select("select * from acc_assign_budget_group_acc_budget_head_acc_type where company='".$company_code."' and report_head_title='".$report_head_title."' and report_class='".$report_class."' and particular_budget_head='".$particular_budget_head."' and budget_head_acc_code='".$budget_head_acc_code."' and budget_acc_type_code='".$budget_acc_type_code."' and budget_group_acc_code='".$budget_group_acc_code."'");

if ($check_duplicate) {
    $duplicate_error=1;
} else {
    $duplicate_error=0;
}
//  check duplicate

$output = ['response' =>
         [
            'headofacctype_title' =>  $headofacctype_title,
            'duplicate_error'     => $duplicate_error
         ],
     ];


 return response()->json($output);

 }


 public function getbudgetacctypedatabyid_forbudgetgroupaccounttobudgetheadandaccounttype(Request $request){

    $input=$request->all();
    $company_code=strtoupper($input['company_code']);
    $report_head_title=strtoupper($input['report_head_title']);
    $report_class=strtoupper($input['report_class']);
    $particular_budget_head=strtoupper($input['particular_budget_head']);
    $budget_head_acc_code=strtoupper($input['budget_head_acc_code']);
    $budget_acc_type_code=strtoupper($input['budget_acc_type_code']);
    $budget_group_acc_code=strtoupper($input['budget_group_acc_code']);
    $get_headofacctyp_title=DB::select("select * from acc_budget_account_type where budget_acc_type_code='".$budget_acc_type_code."'");
    if ($get_headofacctyp_title) {
        $headofacctype_title=$get_headofacctyp_title[0]->budget_acc_type;

 } else {
    $headofacctype_title="";
}
$check_duplicate=DB::select("select * from acc_assign_budget_group_acc_budget_head_acc_type where company='".$company_code."' and report_head_title='".$report_head_title."' and report_class='".$report_class."' and particular_budget_head='".$particular_budget_head."' and budget_head_acc_code='".$budget_head_acc_code."' and budget_acc_type_code='".$budget_acc_type_code."' and budget_group_acc_code='".$budget_group_acc_code."'");

if ($check_duplicate) {
    $duplicate_error=1;
} else {
    $duplicate_error=0;
}
//  check duplicate

$output = ['response' =>
         [
            'headofacctype_title' =>  $headofacctype_title,
            'duplicate_error'     => $duplicate_error
         ],
     ];


 return response()->json($output);

 }


 public function getbudgetgroupaccdatabyid_forbudgetgroupaccounttobudgetheadandaccounttype(Request $request){

    $input=$request->all();
    $company_code=strtoupper($input['company_code']);
    $report_head_title=strtoupper($input['report_head_title']);
    $report_class=strtoupper($input['report_class']);
    $particular_budget_head=strtoupper($input['particular_budget_head']);
    $budget_head_acc_code=strtoupper($input['budget_head_acc_code']);
    $budget_acc_type_code=strtoupper($input['budget_acc_type_code']);
    $budget_group_acc_code=strtoupper($input['budget_group_acc_code']);
    $get_groupacctype_title=DB::select("select * from acc_budget_group_accounts where budget_group_acc_code='".$budget_group_acc_code."'");
    if ($get_groupacctype_title) {
        $groupacctype_title=$get_groupacctype_title[0]->budget_group_acc;

 } else {
    $groupacctype_title="";
}
$check_duplicate=DB::select("select * from acc_assign_budget_group_acc_budget_head_acc_type where company='".$company_code."' and report_head_title='".$report_head_title."' and report_class='".$report_class."' and particular_budget_head='".$particular_budget_head."' and budget_head_acc_code='".$budget_head_acc_code."' and budget_acc_type_code='".$budget_acc_type_code."' and budget_group_acc_code='".$budget_group_acc_code."'");

if ($check_duplicate) {
    $duplicate_error=1;
} else {
    $duplicate_error=0;
}
//  check duplicate

$output = ['response' =>
         [
            'groupacctype_title' =>  $groupacctype_title,
            'duplicate_error'     => $duplicate_error
         ],
     ];


 return response()->json($output);

 }


 public function checkduplicatedata_forbudgetgroupaccounttobudgetheadandaccounttype(Request $request)
 {
      $input=$request->all();
      $company_code=strtoupper($input['company_code']);
      $report_head_title=strtoupper($input['report_head_title']);
      $report_class=strtoupper($input['report_class']);
      $particular_budget_head=strtoupper($input['particular_budget_head']);
      $budget_head_acc_code=strtoupper($input['budget_head_acc_code']);
      $budget_acc_type_code=strtoupper($input['budget_acc_type_code']);
      $budget_group_acc_code=strtoupper($input['budget_group_acc_code']);
       //  check duplicate
       $check_duplicate=DB::select("select * from acc_assign_budget_group_acc_budget_head_acc_type where company='".$company_code."' and report_head_title='".$report_head_title."' and report_class='".$report_class."' and particular_budget_head='".$particular_budget_head."' and budget_head_acc_code='".$budget_head_acc_code."' and budget_acc_type_code='".$budget_acc_type_code."' and budget_group_acc_code='".$budget_group_acc_code."'");
     if ($check_duplicate) {
         $duplicate_error=1;
     } else {
         $duplicate_error=0;
     }
     //  check duplicate

     $output = ['response' =>
              [
              'duplicate_error'     => $duplicate_error,
              ],
          ];
       return response()->json($output);
 }





//////////////////SUB GL ACCOUNTS TO BUDGET GROUP ACCOUNT




public function subglaccounttobudgetgroupaccountList()

{

    // dd('Testing');


    $data_list=DB::select("select company,(select company_name from acc_companies where company_code=a.company) as company_title,

    report_head_title,(select define_head_title from acc_report_head_title where define_head_title_code=a.report_head_title) as report_title,

    report_class,(select define_class from acc_report_class where define_class_code=a.report_class) as report_class_title,

    particular_budget_head,(select particulars_class from acc_particulars_for_report_class where particulars_code=a.particular_budget_head) as particular_title,

    budget_head_acc_code,(select head_budget_acc from acc_head_of_budget_accounts where head_budget_acc_code=a.budget_head_acc_code) as head_acc_title,

    budget_acc_type_code,(select budget_acc_type from acc_budget_account_type where budget_acc_type_code=a.budget_acc_type_code) as budget_acc_title,

    budget_group_acc_code,(select budget_group_acc from acc_budget_group_accounts where budget_group_acc_code=a.budget_group_acc_code) as budget_group_acc_title,

    sub_gl_acc_code,(select sub_gl_acc from acc_sub_gl_accounts where sub_gl_acc_code=a.sub_gl_acc_code) as sub_gl_acc_title,

    created_at,status,id from acc_assign_sub_gl_acc_budget_group_acc a");

    return view('accounts.finance.budgeting_struc.sub_gl_acc_to_budget_group_acc.list',compact('data_list'));

}



public function subglaccounttobudgetgroupaccountCreate()

{


    $data_list=DB::select("select company,(select company_name from acc_companies where company_code=a.company) as company_title,

    report_head_title,(select define_head_title from acc_report_head_title where define_head_title_code=a.report_head_title) as report_title,

    report_class,(select define_class from acc_report_class where define_class_code=a.report_class) as report_class_title,

    particular_budget_head,(select particulars_class from acc_particulars_for_report_class where particulars_code=a.particular_budget_head) as particular_title,

    budget_head_acc_code,(select head_budget_acc from acc_head_of_budget_accounts where head_budget_acc_code=a.budget_head_acc_code) as head_acc_title,

    budget_acc_type_code,(select budget_acc_type from acc_budget_account_type where budget_acc_type_code=a.budget_acc_type_code) as budget_acc_title,

    budget_group_acc_code,(select budget_group_acc from acc_budget_group_accounts where budget_group_acc_code=a.budget_group_acc_code) as budget_group_acc_title,

    sub_gl_acc_code,(select sub_gl_acc from acc_sub_gl_accounts where sub_gl_acc_code=a.sub_gl_acc_code) as sub_gl_acc_title,

    created_at,status,id from acc_assign_sub_gl_acc_budget_group_acc a");

    return view('accounts.finance.budgeting_struc.sub_gl_acc_to_budget_group_acc.create',compact('data_list'));

}

public function subglaccounttobudgetgroupaccountStore(Request $request)
{

    // Validation
    $validator = Validator::make($request->all(), [
        'company' => 'required',
        'report_head_title' => 'required',
        'report_class' => 'required',
        'particular_budget_head' => 'required',
        'budget_head_acc_code' => 'required',
        'budget_acc_type_code' => 'required',
        'budget_group_acc_code' => 'required',
        'sub_gl_acc_code' => 'required',
    ],
    [
       'company.required'=>'This Field is Required',
       'report_head_title.required'=>'This Field is Required',
       'report_class.required'=>'This Field is Required',
       'particular_budget_head.required'=>'This Field is Required',
       'budget_head_acc_code.required'=>'This Field is Required',
       'budget_acc_type_code.required'=>'This Field is Required',
       'budget_group_acc_code.required'=>'This Field is Required',
       'sub_gl_acc_code.required'=>'This Field is Required',
    ]);

    // Return the message
    if($validator->fails()){
        return Redirect::back()->withErrors($validator);
    }

    $userprofile = $request->session()->get('userinfo');

    $data=$request->all();

    $save_data = SubGlAccountsToBudgetGroupAccounts::create(
        [
            'company' => strtoupper($data['company']),
            'report_head_title' => strtoupper($data['report_head_title']),
            'report_class' => strtoupper($data['report_class']),
            'particular_budget_head' => strtoupper($data['particular_budget_head']),
            'budget_head_acc_code' => strtoupper($data['budget_head_acc_code']),
            'budget_acc_type_code' => strtoupper($data['budget_acc_type_code']),
            'budget_group_acc_code' => strtoupper($data['budget_group_acc_code']),
            'sub_gl_acc_code' => strtoupper($data['sub_gl_acc_code']),
            'created_by' => $userprofile->emp_id
        ]
    );

    return redirect('/acc/subglaccounttobudgetgroupaccount/create')->with('success', 'Record Added Successfully');
}



public function subglaccounttobudgetgroupaccountEdit(Request $request)
{

  $input= $request->all();
  $id=base64_decode($input['id']);
  $data = DB::table('acc_assign_sub_gl_acc_budget_group_acc')->select('*')->where('id',$id)->first();
  return view("accounts.finance.budgeting_struc.sub_gl_acc_to_budget_group_acc.edit")->with(['data'=>$data]);
 }

public function subglaccounttobudgetgroupaccountUpdate(Request $request)
{
    // Validation
    $validator = Validator::make($request->all(), [
        'company' => 'required',
        'report_head_title' => 'required',
        'report_class' => 'required',
        'particular_budget_head' => 'required',
        'budget_head_acc_code' => 'required',
        'budget_acc_type_code' => 'required',
        'budget_group_acc_code' => 'required',
        'sub_gl_acc_code' => 'required',
    ],
    [
       'company.required'=>'This Field is Required',
       'report_head_title.required'=>'This Field is Required',
       'report_class.required'=>'This Field is Required',
       'particular_budget_head.required'=>'This Field is Required',
       'budget_head_acc_code.required'=>'This Field is Required',
       'budget_acc_type_code.required'=>'This Field is Required',
       'budget_group_acc_code.required'=>'This Field is Required',
       'sub_gl_acc_code.required'=>'This Field is Required',
    ]);

 // Return the message
 if($validator->fails()){
     return Redirect::back()->withErrors($validator);
 }

  $input= $request->all();
  $id=base64_decode($input['id']);
  $userprofile = $request->session()->get('userinfo');

  $edit_data=SubGlAccountsToBudgetGroupAccounts::find($id);
  $edit_data->company=strtoupper($input['company']);
  $edit_data->report_head_title=strtoupper($input['report_head_title']);
  $edit_data->report_class=strtoupper($input['report_class']);
  $edit_data->particular_budget_head=strtoupper($input['particular_budget_head']);
  $edit_data->budget_head_acc_code=strtoupper($input['budget_head_acc_code']);
  $edit_data->budget_acc_type_code=strtoupper($input['budget_acc_type_code']);
  $edit_data->budget_group_acc_code=strtoupper($input['budget_group_acc_code']);
  $edit_data->sub_gl_acc_code=strtoupper($input['sub_gl_acc_code']);
  $edit_data->updated_by=$userprofile->emp_id;
  if (!isset($input['status'])) {
    $edit_data->status="Not Active";
    }else {
    $edit_data->status="Active";
    }
  $edit_data->save();

  return redirect('/acc/subglaccounttobudgetgroupaccount/list')->with('success', 'Record Updated Successfully');

}



public function getcompanytitlebyid_forsubglaccounttobudgetgroupaccount(Request $request)
{
    $input=$request->all();
    $company_code=strtoupper($input['company_code']);
    $report_head_title=strtoupper($input['report_head_title']);
    $report_class=strtoupper($input['report_class']);
    $particular_budget_head=strtoupper($input['particular_budget_head']);
    $budget_head_acc_code=strtoupper($input['budget_head_acc_code']);
    $budget_acc_type_code=strtoupper($input['budget_acc_type_code']);
    $budget_group_acc_code=strtoupper($input['budget_group_acc_code']);
    $sub_gl_acc_code=strtoupper($input['sub_gl_acc_code']);
    $get_company_title=DB::select("select * from acc_companies where company_code='".$company_code."'");
    if ($get_company_title) {
        $company_title=$get_company_title[0]->company_name;
        //Get Chart Of Account data by Company code

       // dd($chart_of_acc_data);
       $report_head_list=DB::table('acc_report_head_title')->where('assign_company',$company_code)->where('status','Active')->get();
       $report_class_list=DB::table('acc_report_class')->where('assign_company',$company_code)->where('status','Active')->get();
       $particulars_report_class_list=DB::table('acc_particulars_for_report_class')->where('company',$company_code)->where('status','Active')->get();
       $head_of_budget_account_list=DB::table('acc_head_of_budget_accounts')->where('assign_company',$company_code)->where('status','Active')->get();
       $budget_account_type_list=DB::table('acc_budget_account_type')->where('assign_company',$company_code)->where('status','Active')->get();
       $budget_group_list=DB::table('acc_budget_group_accounts')->where('company',$company_code)->where('status','Active')->get();
       $sub_gl_acc_list=DB::table('acc_sub_gl_accounts')->where('company',$company_code)->where('status','Active')->get();

   //   Get Chart Of Account Title By Id
    } else {
       $company_title="";
       $report_head_list="";
       $report_class_list="";
       $particulars_report_class_list="";
       $head_of_budget_account_list="";
       $budget_account_type_list="";
       $budget_group_list="";
       $sub_gl_acc_list="";
    }

    //  check duplicate
    $check_duplicate=DB::select("select * from acc_assign_sub_gl_acc_budget_group_acc where company='".$company_code."' and report_head_title='".$report_head_title."' and report_class='".$report_class."' and particular_budget_head='".$particular_budget_head."' and budget_head_acc_code='".$budget_head_acc_code."' and budget_acc_type_code='".$budget_acc_type_code."' and budget_group_acc_code='".$budget_group_acc_code."' and sub_gl_acc_code='".$sub_gl_acc_code."'");
    if ($check_duplicate) {
        $duplicate_error=1;
    } else {
        $duplicate_error=0;
    }
    //  check duplicate

    $output = ['response' =>
             [
                'company_title'     => $company_title,
                'report_head_list' =>  $report_head_list,
                'report_class_list' => $report_class_list,
                'particulars_report_class_list' => $particulars_report_class_list,
                'head_of_budget_account_list' =>$head_of_budget_account_list,
                'budget_account_type_list' => $budget_account_type_list,
                'budget_group_list' => $budget_group_list,
                'sub_gl_acc_list' => $sub_gl_acc_list,
                'duplicate_error'     => $duplicate_error
               //  'chartof_acc_title'     => $chartof_acc_title,
             ],
         ];


     return response()->json($output);
 }


 public function getreportheadtitledatabyid_forsubglaccounttobudgetgroupaccount(Request $request){

    $input=$request->all();
    $company_code=strtoupper($input['company_code']);
    $report_head_title=strtoupper($input['report_head_title']);
    $report_class=strtoupper($input['report_class']);
    $particular_budget_head=strtoupper($input['particular_budget_head']);
    $budget_head_acc_code=strtoupper($input['budget_head_acc_code']);
    $budget_acc_type_code=strtoupper($input['budget_acc_type_code']);
    $budget_group_acc_code=strtoupper($input['budget_group_acc_code']);
    $sub_gl_acc_code=strtoupper($input['sub_gl_acc_code']);
    $get_report_head_title=DB::select("select * from acc_report_head_title where define_head_title_code='".$report_head_title."'");
    if ($get_report_head_title) {
        $report_head_title=$get_report_head_title[0]->define_head_title;

 } else {
    $report_head_title="";
}
$check_duplicate=DB::select("select * from acc_assign_sub_gl_acc_budget_group_acc where company='".$company_code."' and report_head_title='".$report_head_title."' and report_class='".$report_class."' and particular_budget_head='".$particular_budget_head."' and budget_head_acc_code='".$budget_head_acc_code."' and budget_acc_type_code='".$budget_acc_type_code."' and budget_group_acc_code='".$budget_group_acc_code."' and sub_gl_acc_code='".$sub_gl_acc_code."'");

if ($check_duplicate) {
    $duplicate_error=1;
} else {
    $duplicate_error=0;
}
//  check duplicate

$output = ['response' =>
         [
            'report_head_title' =>  $report_head_title,
            'duplicate_error'     => $duplicate_error
         ],
     ];


 return response()->json($output);

 }

 public function getreportclassdatabyid_forsubglaccounttobudgetgroupaccount(Request $request){

    $input=$request->all();
    $company_code=strtoupper($input['company_code']);
    $report_head_title=strtoupper($input['report_head_title']);
    $report_class=strtoupper($input['report_class']);
    $particular_budget_head=strtoupper($input['particular_budget_head']);
    $budget_head_acc_code=strtoupper($input['budget_head_acc_code']);
    $budget_acc_type_code=strtoupper($input['budget_acc_type_code']);
    $budget_group_acc_code=strtoupper($input['budget_group_acc_code']);
    $sub_gl_acc_code=strtoupper($input['sub_gl_acc_code']);
    $get_report_class_title=DB::select("select * from acc_report_class where define_class_code='".$report_class."'");
    if ($get_report_class_title) {
        $report_class_title=$get_report_class_title[0]->define_class;

 } else {
    $report_class_title="";
}
$check_duplicate=DB::select("select * from acc_assign_sub_gl_acc_budget_group_acc where company='".$company_code."' and report_head_title='".$report_head_title."' and report_class='".$report_class."' and particular_budget_head='".$particular_budget_head."' and budget_head_acc_code='".$budget_head_acc_code."' and budget_acc_type_code='".$budget_acc_type_code."' and budget_group_acc_code='".$budget_group_acc_code."' and sub_gl_acc_code='".$sub_gl_acc_code."'");


if ($check_duplicate) {
    $duplicate_error=1;
} else {
    $duplicate_error=0;
}
//  check duplicate

$output = ['response' =>
         [
            'report_class_title' =>  $report_class_title,
            'duplicate_error'     => $duplicate_error
         ],
     ];


 return response()->json($output);

 }


 public function getpheadaccdatabyid_forsubglaccounttobudgetgroupaccount(Request $request){

    $input=$request->all();
    $company_code=strtoupper($input['company_code']);
    $report_head_title=strtoupper($input['report_head_title']);
    $report_class=strtoupper($input['report_class']);
    $particular_budget_head=strtoupper($input['particular_budget_head']);
    $budget_head_acc_code=strtoupper($input['budget_head_acc_code']);
    $budget_acc_type_code=strtoupper($input['budget_acc_type_code']);
    $budget_group_acc_code=strtoupper($input['budget_group_acc_code']);
    $sub_gl_acc_code=strtoupper($input['sub_gl_acc_code']);
    $get_p_head_acc_title=DB::select("select * from acc_particulars_for_report_class where particulars_code='".$particular_budget_head."'");
    if ($get_p_head_acc_title) {
        $p_head_acc_title=$get_p_head_acc_title[0]->particulars_class;

 } else {
    $p_head_acc_title="";
}

$check_duplicate=DB::select("select * from acc_assign_sub_gl_acc_budget_group_acc where company='".$company_code."' and report_head_title='".$report_head_title."' and report_class='".$report_class."' and particular_budget_head='".$particular_budget_head."' and budget_head_acc_code='".$budget_head_acc_code."' and budget_acc_type_code='".$budget_acc_type_code."' and budget_group_acc_code='".$budget_group_acc_code."' and sub_gl_acc_code='".$sub_gl_acc_code."'");

if ($check_duplicate) {
    $duplicate_error=1;
} else {
    $duplicate_error=0;
}
//  check duplicate

$output = ['response' =>
         [
            'p_head_acc_title' =>  $p_head_acc_title,
            'duplicate_error'     => $duplicate_error
         ],
     ];


 return response()->json($output);

 }

 public function getbudgetheaddatabyid_forsubglaccounttobudgetgroupaccount(Request $request){

    $input=$request->all();
    $company_code=strtoupper($input['company_code']);
    $report_head_title=strtoupper($input['report_head_title']);
    $report_class=strtoupper($input['report_class']);
    $particular_budget_head=strtoupper($input['particular_budget_head']);
    $budget_head_acc_code=strtoupper($input['budget_head_acc_code']);
    $budget_acc_type_code=strtoupper($input['budget_acc_type_code']);
    $budget_group_acc_code=strtoupper($input['budget_group_acc_code']);
    $sub_gl_acc_code=strtoupper($input['sub_gl_acc_code']);
    $get_headofacc_title=DB::select("select * from acc_head_of_budget_accounts where head_budget_acc_code='".$budget_head_acc_code."'");
    if ($get_headofacc_title) {
        $headofacctype_title=$get_headofacc_title[0]->head_budget_acc;

 } else {
    $headofacctype_title="";
}
$check_duplicate=DB::select("select * from acc_assign_sub_gl_acc_budget_group_acc where company='".$company_code."' and report_head_title='".$report_head_title."' and report_class='".$report_class."' and particular_budget_head='".$particular_budget_head."' and budget_head_acc_code='".$budget_head_acc_code."' and budget_acc_type_code='".$budget_acc_type_code."' and budget_group_acc_code='".$budget_group_acc_code."' and sub_gl_acc_code='".$sub_gl_acc_code."'");


if ($check_duplicate) {
    $duplicate_error=1;
} else {
    $duplicate_error=0;
}
//  check duplicate

$output = ['response' =>
         [
            'headofacctype_title' =>  $headofacctype_title,
            'duplicate_error'     => $duplicate_error
         ],
     ];


 return response()->json($output);

 }


 public function getbudgetacctypedatabyid_forsubglaccounttobudgetgroupaccount(Request $request){

    $input=$request->all();
    $company_code=strtoupper($input['company_code']);
    $report_head_title=strtoupper($input['report_head_title']);
    $report_class=strtoupper($input['report_class']);
    $particular_budget_head=strtoupper($input['particular_budget_head']);
    $budget_head_acc_code=strtoupper($input['budget_head_acc_code']);
    $budget_acc_type_code=strtoupper($input['budget_acc_type_code']);
    $budget_group_acc_code=strtoupper($input['budget_group_acc_code']);
    $sub_gl_acc_code=strtoupper($input['sub_gl_acc_code']);
    $get_headofacctyp_title=DB::select("select * from acc_budget_account_type where budget_acc_type_code='".$budget_acc_type_code."'");
    if ($get_headofacctyp_title) {
        $headofacctype_title=$get_headofacctyp_title[0]->budget_acc_type;

 } else {
    $headofacctype_title="";
}
$check_duplicate=DB::select("select * from acc_assign_sub_gl_acc_budget_group_acc where company='".$company_code."' and report_head_title='".$report_head_title."' and report_class='".$report_class."' and particular_budget_head='".$particular_budget_head."' and budget_head_acc_code='".$budget_head_acc_code."' and budget_acc_type_code='".$budget_acc_type_code."' and budget_group_acc_code='".$budget_group_acc_code."' and sub_gl_acc_code='".$sub_gl_acc_code."'");


if ($check_duplicate) {
    $duplicate_error=1;
} else {
    $duplicate_error=0;
}
//  check duplicate

$output = ['response' =>
         [
            'headofacctype_title' =>  $headofacctype_title,
            'duplicate_error'     => $duplicate_error
         ],
     ];


 return response()->json($output);

 }


 public function getbudgetgroupaccdatabyid_forsubglaccounttobudgetgroupaccount(Request $request){

    $input=$request->all();
    $company_code=strtoupper($input['company_code']);
    $report_head_title=strtoupper($input['report_head_title']);
    $report_class=strtoupper($input['report_class']);
    $particular_budget_head=strtoupper($input['particular_budget_head']);
    $budget_head_acc_code=strtoupper($input['budget_head_acc_code']);
    $budget_acc_type_code=strtoupper($input['budget_acc_type_code']);
    $budget_group_acc_code=strtoupper($input['budget_group_acc_code']);
    $sub_gl_acc_code=strtoupper($input['sub_gl_acc_code']);
    $get_groupacctype_title=DB::select("select * from acc_budget_group_accounts where budget_group_acc_code='".$budget_group_acc_code."'");
    if ($get_groupacctype_title) {
        $groupacctype_title=$get_groupacctype_title[0]->budget_group_acc;

 } else {
    $groupacctype_title="";
}
$check_duplicate=DB::select("select * from acc_assign_sub_gl_acc_budget_group_acc where company='".$company_code."' and report_head_title='".$report_head_title."' and report_class='".$report_class."' and particular_budget_head='".$particular_budget_head."' and budget_head_acc_code='".$budget_head_acc_code."' and budget_acc_type_code='".$budget_acc_type_code."' and budget_group_acc_code='".$budget_group_acc_code."' and sub_gl_acc_code='".$sub_gl_acc_code."'");


if ($check_duplicate) {
    $duplicate_error=1;
} else {
    $duplicate_error=0;
}
//  check duplicate

$output = ['response' =>
         [
            'groupacctype_title' =>  $groupacctype_title,
            'duplicate_error'     => $duplicate_error
         ],
     ];


 return response()->json($output);

 }


 public function getsubglaccdatabyid_forsubglaccounttobudgetgroupaccount(Request $request){

    $input=$request->all();
    $company_code=strtoupper($input['company_code']);
    $report_head_title=strtoupper($input['report_head_title']);
    $report_class=strtoupper($input['report_class']);
    $particular_budget_head=strtoupper($input['particular_budget_head']);
    $budget_head_acc_code=strtoupper($input['budget_head_acc_code']);
    $budget_acc_type_code=strtoupper($input['budget_acc_type_code']);
    $budget_group_acc_code=strtoupper($input['budget_group_acc_code']);
    $sub_gl_acc_code=strtoupper($input['sub_gl_acc_code']);
    $get_subgl_title=DB::select("select * from acc_sub_gl_accounts where sub_gl_acc_code='".$sub_gl_acc_code."'");
    if ($get_subgl_title) {
        $sub_gl_acc_title=$get_subgl_title[0]->sub_gl_acc;

 } else {
    $sub_gl_acc_title="";
}
$check_duplicate=DB::select("select * from acc_assign_sub_gl_acc_budget_group_acc where company='".$company_code."' and report_head_title='".$report_head_title."' and report_class='".$report_class."' and particular_budget_head='".$particular_budget_head."' and budget_head_acc_code='".$budget_head_acc_code."' and budget_acc_type_code='".$budget_acc_type_code."' and budget_group_acc_code='".$budget_group_acc_code."' and sub_gl_acc_code='".$sub_gl_acc_code."'");


if ($check_duplicate) {
    $duplicate_error=1;
} else {
    $duplicate_error=0;
}
//  check duplicate

$output = ['response' =>
         [
            'sub_gl_acc_title' =>  $sub_gl_acc_title,
            'duplicate_error'     => $duplicate_error
         ],
     ];


 return response()->json($output);

 }



 public function checkduplicatedata_forsubglaccounttobudgetgroupaccount(Request $request)
 {
      $input=$request->all();
      $company_code=strtoupper($input['company_code']);
      $report_head_title=strtoupper($input['report_head_title']);
      $report_class=strtoupper($input['report_class']);
      $particular_budget_head=strtoupper($input['particular_budget_head']);
      $budget_head_acc_code=strtoupper($input['budget_head_acc_code']);
      $budget_acc_type_code=strtoupper($input['budget_acc_type_code']);
      $budget_group_acc_code=strtoupper($input['budget_group_acc_code']);
      $sub_gl_acc_code=strtoupper($input['sub_gl_acc_code']);
       //  check duplicate
       $check_duplicate=DB::select("select * from acc_assign_sub_gl_acc_budget_group_acc where company='".$company_code."' and report_head_title='".$report_head_title."' and report_class='".$report_class."' and particular_budget_head='".$particular_budget_head."' and budget_head_acc_code='".$budget_head_acc_code."' and budget_acc_type_code='".$budget_acc_type_code."' and budget_group_acc_code='".$budget_group_acc_code."' and sub_gl_acc_code='".$sub_gl_acc_code."'");

     if ($check_duplicate) {
         $duplicate_error=1;
     } else {
         $duplicate_error=0;
     }
     //  check duplicate

     $output = ['response' =>
              [
              'duplicate_error'     => $duplicate_error,
              ],
          ];
       return response()->json($output);
 }

}