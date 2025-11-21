<?php

namespace App\Http\Controllers\Convocation;

use App\Http\Controllers\Controller;
use App\Models\College\ClgStdSibling;
use App\Models\College\ClgStudent;
use App\Models\College\ClgProgram;
use App\Models\College\ClgClass;
use App\Models\College\ClgStudentAttendance;
use App\Models\College\ClgStudentFee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use NumberFormatter;
use PDF;
use Illuminate\Support\Facades\Session;

class ConvocationController extends Controller
{
    public function studentLogin()
    {
        return view('convocation.student_login');
    }

    public function StudentLoginCheck(Request $request)
    {
        //dd($request);
        try{
            $input = $request->only('student_id', 'password');
            $user = $input['student_id'];
//                $pass = $input['password'];
            $not_allow_islamabad=DB::select("select project_id from students_enrollment_report where student_id='".$input['student_id']."'");
            //dd($not_allow_islamabad);
            if($not_allow_islamabad[0]->project_id=='4'){
            //if($not_allow_islamabad[0]->project_id!='4'){
                $husis_password_hash_get=DB::select("select custom_hash('".$input['student_id']."','".$input['password']."') as lv_hashpassword from dual");
                $husis_password=$husis_password_hash_get[0]->lv_hashpassword;
                //$userdata = DB::select("select * from students_enrollment_report a where a.student_id='".$user."' and a.status='Alumni'  and a.convocation_id='29' and a.password = '".$husis_password. "'");
                $userdata_status_check = DB::select("select * from students_enrollment_report a where a.student_id='".$user."' and  a.convocation_id='29' and a.password = '".$husis_password. "' ");

                //FOR SPECIFIC STUDENT ALLOW
                //$userdata_status_check = DB::select("select * from students_enrollment_report a where a.student_id='".$user."' and  a.convocation_id='29' and a.password = '".$husis_password. "' and student_id in ('185-2020','70-2020')");

                //dd($userdata_status_check);


//portal closed condition

//                if($userdata_status_check[0]->status=='Active' || $userdata_status_check[0]->status=='Alimuni'){
//                    return redirect()->route('convocation-login')->withErrors(['message' => 'The portal is closed, Contact the examination office !']);
//
//                }


                $userdata = DB::select("select * from students_enrollment_report a where a.student_id='".$user."' and a.status='Alumni'  and a.convocation_id='29' and a.password = '".$husis_password. "' ");

                //$userdata = DB::select("select * from students_enrollment_report a where a.student_id='".$user."' and a.status='Alumni'  and a.convocation_id='29' and a.password = '".$husis_password. "' and student_id in ('185-2020','70-2020') ");

                //$userdata = DB::select("select * from students_enrollment a where a.student_id='".$user."' and a.status='Alumni' and a.convocation_id='28' and a.password = '".$husis_password. "'");
                //dd($userdata);

//                $userdata = DB::select("select * from students_enrollment a where a.student_id='" . $user . "' and ( a.web_password = '" . $pass . "' OR a.master_password = '" . $pass . "' )  ");

                if (isset($userdata) && is_array($userdata) && count($userdata) > 0) {

                    $std_id = $userdata[0]->student_id;

                    $std_profile_session = DB::select("select student_name,project_id,student_id,father_name,reg_no,admission_date,
       admission_status,student_cell_no,student_email,student_nic,permanent_address,current_address,dob,gender,religion,
       marital_status from students_enrollment_report where student_id='" . $std_id . "' ");
                    //dd($std_profile_session);
                    if (count($std_profile_session) <= 0) {
                        //                dd('Student Status Not Active');
                        return redirect()->route('login')->withErrors(['message' => 'Student Status Not Active!']);
                    }
                    //            dd('Login Success');
                    $request->session()->put(['userdata' => $userdata]);
                    //            return redirect()->route('/convocation/user');
//                    return view('convocation.student_dashboard', ['userdata' => $userdata]);
                    return redirect('convocation/dashboard');


                } else {
                    //            dd('Login failed Invalid Credentials');
                    return redirect()->route('convocation-login')->withErrors(['message' => 'Your status is Active to fill this form student status should be Alumni']);
                }
            }else{

                // return redirect()->route('convocation-login')->withErrors(['message' => 'Invalid credentials!']);
                return redirect()->route('convocation-login')->withErrors(['message' => 'Convocation portal closed']);


            }

        } catch (\Exception $e) {
            \Log::error('Student login error: ' . $e->getMessage());
            return redirect()->route('convocation-login')->withErrors(['message' => 'The portal is closed, Contact the examination office !']);
        }


    }

    public function convocation_dashboard(Request $request)
    {
        $userdata_1 = session()->get('userdata');
//        dd($userdata);
        $userdata = DB::select("select * from students_enrollment_report a where a.student_id='".$userdata_1[0]->student_id."'");

        return view('convocation.student_dashboard', ['userdata' => $userdata]);
    }

    public function convocationdashboard(Request $request)
    {
        $userprofile = $request->session()->get('userdata');

    }

    public function guest_add(Request $request)
    {
        //dd($request);
        $userprofile = $request->session()->get('userdata');
        //dd($userprofile[0]->project_id);

        // Validation
        $validator = Validator::make($request->all(), [
            'convo_voucher_bank_id' => 'required',
        ],
            [

                'transaction_mode.required'=>'This Field is Required',
                'convo_voucher_bank_id.required'=>'This Field is Required',
            ]);

        // Return the message
        if($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }
        if ($request['s_name'] == null) {
            DB::statement("update students_enrollment set
            con_fsub_date='" . date('Y-m-d') . "',convocation='" . $request->transaction_mode . "' where student_id='" . $userprofile[0]->student_id . "' ");
            return redirect()->back()->with('success', 'Information Saved Successfully');
        } else {
            $v_amount = 20000;
            //$fee_narration = '27th Convocation Fee';
              $fee_narration = 'Degree Awarding Ceremony 2025';
            $v_semester_id = DB::table('main_class_codes')
                ->where('class_code_id', DB::table('students_enrollment')
                    ->where('student_id', $userprofile[0]->student_id)
                    ->value('class_code_id'))
                ->value('semester_id');
            DB::table('student_extra_fee')->insert([
                'student_id' => $userprofile[0]->student_id,
                'semester_id' => $v_semester_id,
                'transaction_date' => date('Y-m-d'),
                'detail_account_id' => 13,
                'narration' => $fee_narration,
                'dr' => $v_amount,
                'entry_date' => date('Y-m-d'),
                'entry_user' => 0
            ]);

//  // -------Generate the voucher now
            $student_info = DB::table('students_enrollment_report')->where('student_id', $userprofile[0]->student_id)->first();

            $v_c_no = DB::select('select voucher_no20.nextval from dual');
            $v_voucher_no = $v_c_no[0]->nextval . '' . date('y');

            DB::table('student_bank_voucher_detail')->insert([
                'student_id' => $userprofile[0]->student_id,
                'project_id' => $student_info->project_id,
                'class_code_id' => $student_info->class_code_id,
                'voucher_no' => $v_voucher_no,
                'bank_id' => $request->convo_voucher_bank_id,
                'entry_date' => date('Y-m-d'),
                'issue_Date' => date('Y-m-d'),
                'due_date' => '2025-04-20',
                'sno' => 1,
                'detail_account_id' => 13,
                'amount' => $v_amount,
                'entry_user' => 0,
                'general_remarks' => $fee_narration,
                'status' => 'Pending',
                'ledger_type' => 'Fee Related',
                'payment_method' => 'Voucher'
            ]);

            $student_language_certificate = DB::table('student_guest')->insert([
                'student_id' => $request['std_id'],
                'guest_name' => $request['s_name'],
                'guest_nic' => $request['s_nic'],
                'guest_relation' => $request['s_rel'],
                'guest_name_2' => $request['s_name_2'],
                'guest_nic_2' => $request['s_nic_2'],
                'guest_relation_2' => $request['s_rel_2'],
                'convo' => $request->convo,
                'project_id' => $userprofile[0]->project_id,
                'created_at' => date('Y-m-d')

            ]);

//dd($request['student_detail']);
//                        foreach ($request['student_detail'] as $key => $value) {
//                                $student_language_certificate = DB::table('student_guest')->insert([
//                                        'student_id' => $request['std_id'],
//                                        'guest_name' => $value['s_name'],
//                                        'guest_nic' => $value['s_nic'],
//                                        'guest_relation' => $value['s_rel'],
//                                        'convo' =>$request->convo,
//                                        'project_id' =>$userprofile[0]->project_id,
//                                        'created_at' => date('Y-m-d')
//
//                                ]);
//                        }
            //CONVOCATION_ID CON_FSUB_DATE CON_ATTEND
            //        DB::table('students_enrollment')->update([
            //            'convocation_id' => '27',
            //            'con_fsub_date' => date('d-M-y'),
            //            'con_attend' => $request->transaction_mode
            //        ])->where('student_id',$request['std_id']);
            DB::statement("update students_enrollment set
        con_fsub_date='" . date('Y-m-d') . "',convocation='" . $request->transaction_mode . "' where  student_id='" . $userprofile[0]->student_id . "' ");
            return redirect()->back()->with('success', 'Information Saved Successfully');
        }

    }

    public function ConvocationCountDashboard()
    {

//            //dd('sdsdsds');
//            $std_convocation_yes_fest = DB::table('students_enrollment as a')
//                ->join('students_enrollment_report as b', 'a.student_id', '=', 'b.student_id')
//                ->where('a.convocation', 'Yes')
//                ->where('a.convocation_id', '28')
//                ->where('b.project_id', '!=',4)
//                ->where('b.faculty_id', 1)
//                ->count('a.student_id');
//
//            $std_convocation_fest_tot = DB::table('students_enrollment as a')
//                ->join('students_enrollment_report as b', 'a.student_id', '=', 'b.student_id')
//
//                ->where('a.convocation_id', '28')
//                ->where('b.project_id', '!=',4)
//                ->where('b.faculty_id', 1)
//                ->count('a.student_id');
//            //dd($std_convocation_fest_tot);
//
//            $std_convocation_yes_fms = DB::table('students_enrollment as a')
//                ->join('students_enrollment_report as b', 'a.student_id', '=', 'b.student_id')
//                ->where('a.convocation', 'Yes')
//                ->where('a.convocation_id', '28')
//                ->where('b.project_id', '!=',4)
//                ->where('b.faculty_id', 2)
//                ->count('a.student_id');
//
//            $std_convocation_fms_tot = DB::table('students_enrollment as a')
//                ->join('students_enrollment_report as b', 'a.student_id', '=', 'b.student_id')
//
//                ->where('a.convocation_id', '28')
//                ->where('b.project_id', '!=',4)
//                ->where('b.faculty_id', 2)
//                ->count('a.student_id');
//
//            $std_convocation_yes_fem = DB::table('students_enrollment as a')
//                ->join('students_enrollment_report as b', 'a.student_id', '=', 'b.student_id')
//                ->where('a.convocation', 'Yes')
//                ->where('a.convocation_id', '28')
//                ->where('b.project_id', '!=',4)
//                ->where('b.faculty_id', 3)
//                ->count('a.student_id');
//
//            $std_convocation_fem_tot = DB::table('students_enrollment as a')
//                ->join('students_enrollment_report as b', 'a.student_id', '=', 'b.student_id')
//
//                ->where('a.convocation_id', '28')
//                ->where('b.project_id', '!=',4)
//                ->where('b.faculty_id', 3)
//                ->count('a.student_id');
//
//            $std_convocation_yes_fol = DB::table('students_enrollment as a')
//                ->join('students_enrollment_report as b', 'a.student_id', '=', 'b.student_id')
//                ->where('a.convocation', 'Yes')
//                ->where('a.convocation_id', '28')
//                ->where('b.project_id', '!=',4)
//                ->where('b.faculty_id', 7)
//                ->count('a.student_id');
//
//            $std_convocation_fol_tot = DB::table('students_enrollment as a')
//                ->join('students_enrollment_report as b', 'a.student_id', '=', 'b.student_id')
//
//                ->where('a.convocation_id', '28')
//                ->where('b.project_id', '!=',4)
//                ->where('b.faculty_id', 7)
//                ->count('a.student_id');
//
//
//            $std_convocation_yes_fssh = DB::table('students_enrollment as a')
//                ->join('students_enrollment_report as b', 'a.student_id', '=', 'b.student_id')
//                ->where('a.convocation', 'Yes')
//                ->where('a.convocation_id', '28')
//                ->where('b.project_id', '!=',4)
//                ->where('b.faculty_id', 6)
//                ->count('a.student_id');
//
//            $std_convocation_fssh_tot = DB::table('students_enrollment as a')
//                ->join('students_enrollment_report as b', 'a.student_id', '=', 'b.student_id')
//
//                ->where('a.convocation_id', '28')
//                ->where('b.project_id', '!=',4)
//                ->where('b.faculty_id', 6)
//                ->count('a.student_id');
//
//            $std_convocation_yes_fop = DB::table('students_enrollment as a')
//                ->join('students_enrollment_report as b', 'a.student_id', '=', 'b.student_id')
//                ->where('a.convocation', 'Yes')
//                ->where('a.convocation_id', '28')
//                ->where('b.project_id', '!=',4)
//                ->where('b.faculty_id', 4)
//                ->count('a.student_id');
//
//            $std_convocation_fop_tot = DB::table('students_enrollment as a')
//                ->join('students_enrollment_report as b', 'a.student_id', '=', 'b.student_id')
//
//                ->where('a.convocation_id', '28')
//                ->where('b.project_id', '!=',4)
//                ->where('b.faculty_id', 4)
//                ->count('a.student_id');
////dd($std_convocation_fop_tot);
//            $std_convocation_yes_fhms = DB::table('students_enrollment as a')
//                ->join('students_enrollment_report as b', 'a.student_id', '=', 'b.student_id')
//                ->where('a.convocation', 'Yes')
//                ->where('a.convocation_id', '28')
//                ->where('b.project_id', '!=',4)
//                ->where('b.faculty_id', 5)
//                ->count('a.student_id');
//
//            $std_convocation_fhms_tot = DB::table('students_enrollment as a')
//                ->join('students_enrollment_report as b', 'a.student_id', '=', 'b.student_id')
//
//                ->where('a.convocation_id', '28')
//                ->where('b.project_id', '!=',4)
//                ->where('b.faculty_id', 5)
//                ->count('a.student_id');
//
//
//            //dd($std_convocation_yes_fest);
//
//                $std_convocation_yes = DB::table('students_enrollment as a')
//                        ->join('students_enrollment_report as b', 'a.student_id', '=', 'b.student_id')
//                        ->where('a.convocation', 'Yes')
//                        ->where('a.convocation_id', '28')
//                        ->where('b.project_id', '!=',4)
//                        ->count('a.student_id');
//                //            DB::table('students_enrollment')
//                //            ->where('convocation', 'Yes')
//                //            ->count('student_id');
//                $std_convocation_no = DB::table('students_enrollment')
//                        ->where('convocation', 'No')
//                        ->where('convocation_id', '28')
//                        ->count('student_id');
//
////            $std_convocation_all = DB::table('students_enrollment')
////                ->where('convocation_id', '28')
////                ->count('student_id');
//
//
//
//            $std_convocation_all = DB::table('students_enrollment as a')
//                ->join('students_enrollment_report as b', 'a.student_id', '=', 'b.student_id')
//                ->where('a.convocation_id', '28')
//                ->where('b.project_id', '!=',4)
//                ->count('a.student_id');
//
//
//
//
//                $student_data = DB::table('student_guest as a')
//                        ->join('students_enrollment as b', 'a.student_id', '=', 'b.student_id')
//                        ->join('students_enrollment_report as c', 'a.student_id', '=', 'c.student_id')
//                        ->select('b.student_name', 'a.student_id', 'a.guest_name', 'a.guest_relation','b.con_fsub_date','b.convocation_id','c.faculty_short_name','c.project','c.reg_no','b.convocation','c.student_nic','a.guest_nic')
//                        ->where('c.project_id', '!=',4)
//                        ->where('b.convocation_id', 28)
//                        ->orderBy('b.student_name','asc')
//                        ->get();
        //dd($student_data);


        //            DB::table('student_guest as a')
        //            ->join('students_enrollment as b', 'a.student_id', '=', 'b.student_id')
        //            ->select('b.student_name', 'a.student_id', 'a.guest_name', 'a.guest_relation')
        //            ->get();
        //        dd($std_convocation_yes,$std_convocation_no,$student_data);
//                return view('convocation.convocation_statistics', [
//                        'std_convocation_yes' => $std_convocation_yes,
//                        'std_convocation_no' => $std_convocation_no,
//                        'std_convocation_all' => $std_convocation_all,
//                    'student_data' => $student_data,
//                    'std_convocation_yes_fest'=>$std_convocation_yes_fest,
//                    'std_convocation_fest_tot'=>$std_convocation_fest_tot,
//                    'std_convocation_yes_fms'=>$std_convocation_yes_fms,
//                    'std_convocation_fms_tot'=>$std_convocation_fms_tot,
//                    'std_convocation_yes_fem'=>$std_convocation_yes_fem,
//                    'std_convocation_fem_tot'=>$std_convocation_fem_tot,
//                    'std_convocation_yes_fol'=>$std_convocation_yes_fol,
//                    'std_convocation_fol_tot'=>$std_convocation_fol_tot,
//                    'std_convocation_yes_fssh'=>$std_convocation_yes_fssh,
//                    'std_convocation_fssh_tot'=>$std_convocation_fssh_tot,
//                    'std_convocation_yes_fop'=>$std_convocation_yes_fop,
//                    'std_convocation_fop_tot'=>$std_convocation_fop_tot,
//                    'std_convocation_yes_fhms'=>$std_convocation_yes_fhms,
//                    'std_convocation_fhms_tot'=>$std_convocation_fhms_tot
//                ]);
        $convo_id='';
        $project_id='';
        $std_convocation_fest_tot ='0';
        $std_convocation_yes_fest ='0';
        $std_convocation_fms_tot  ='0';
        $std_convocation_yes_fms   ='0';
        $std_convocation_fem_tot    ='0';
        $std_convocation_yes_fem     ='0';
        $std_convocation_fol_tot      ='0';
        $std_convocation_yes_fol       ='0';
        $std_convocation_fssh_tot       ='0';
        $std_convocation_yes_fssh ='0';
        $std_convocation_fop_tot ='0';
        $std_convocation_yes_fop  ='0';
        $std_convocation_yes_fhms   ='0';
        $std_convocation_all    ='0';
        $student_data     ='';
        return view('convocation.convocation_statistics')->with(['convo_id'=>$convo_id,'project_id'=>$project_id,
            'std_convocation_fest_tot'=>$std_convocation_fest_tot,'std_convocation_yes_fest'=>$std_convocation_yes_fest,
            'std_convocation_fms_tot'=>$std_convocation_fms_tot,'std_convocation_yes_fms'=>$std_convocation_yes_fms,
            'std_convocation_fem_tot'=>$std_convocation_fem_tot,'std_convocation_yes_fem'=>$std_convocation_yes_fem,
            'std_convocation_fol_tot'=>$std_convocation_fol_tot,'std_convocation_yes_fol'=>$std_convocation_yes_fol,
            'std_convocation_fssh_tot'=>$std_convocation_fssh_tot,'std_convocation_yes_fssh'=>$std_convocation_yes_fssh,
            'std_convocation_fop_tot'=>$std_convocation_fop_tot,'std_convocation_yes_fop'=>$std_convocation_yes_fop,
            'std_convocation_yes_fhms'=>$std_convocation_yes_fhms,'std_convocation_all'=>$std_convocation_all,'student_data'=>$student_data ]);
    }


    public function totalStdConvoListKarachi(Request $request){
//$input=$request->all();

        if($request->id==0){
            $student_data_only_karachi = DB::table('students_enrollment_report')
                //->join('students_enrollment as b', 'a.student_id', '=', 'b.student_id')
                // ->join('students_enrollment_report as c', 'a.student_id', '=', 'c.student_id')
                ->select('student_id','reg_no','student_name','father_name','gender','status','convocation_id','project','faculty_short_name','program_short_name')
                ->where('project_id', '!=',4)
                ->where('convocation_id', 29)
                ->orderBy('student_name','asc')
                ->get();
        }else{

            $student_data_only_karachi = DB::table('students_enrollment_report')
                //->join('students_enrollment as b', 'a.student_id', '=', 'b.student_id')
                // ->join('students_enrollment_report as c', 'a.student_id', '=', 'c.student_id')
                ->select('student_id','reg_no','student_name','father_name','gender','status','convocation_id','project','faculty_short_name','program_short_name')
                ->where('project_id', '=',4)
                ->where('convocation_id', 29)
                ->orderBy('student_name','asc')
                ->get();

        }

        return view('convocation.total_std_attend_convo_list_karachi')->with(['student_data_only_karachi'=>$student_data_only_karachi]);
    }

    public function convoProjectWise(Request $request){
        $input=$request->all();

        $project_id=$input['project_id'];
        $convo_id=$input['convo_id'];

        //dd($project_id);

        if($project_id==0) {
            $project_name='Karachi';
            $std_convocation_yes_fest = DB::table('students_enrollment as a')
                ->join('students_enrollment_report as b', 'a.student_id', '=', 'b.student_id')
                ->where('a.convocation', 'Yes')
                ->where('a.convocation_id', $convo_id)
                ->where('b.project_id', '!=', 4)
                ->where('b.faculty_id', 1)
                ->where('b.convocation_id', 29)
                ->count('a.student_id');

            $std_convocation_fest_tot = DB::table('students_enrollment as a')
                ->join('students_enrollment_report as b', 'a.student_id', '=', 'b.student_id')
                ->where('a.convocation_id', $convo_id)
                ->where('b.project_id', '!=', 4)
                ->where('b.faculty_id', 1)
                ->where('b.convocation_id', 29)
                ->count('a.student_id');
            //dd($std_convocation_fest_tot);

            $std_convocation_yes_fms = DB::table('students_enrollment as a')
                ->join('students_enrollment_report as b', 'a.student_id', '=', 'b.student_id')
                ->where('a.convocation', 'Yes')
                ->where('a.convocation_id', $convo_id)
                ->where('b.project_id', '!=', 4)
                ->where('b.faculty_id', 2)
                ->where('b.convocation_id', 29)
                ->count('a.student_id');

            $std_convocation_fms_tot = DB::table('students_enrollment as a')
                ->join('students_enrollment_report as b', 'a.student_id', '=', 'b.student_id')
                ->where('a.convocation_id', $convo_id)
                ->where('b.project_id', '!=', 4)
                ->where('b.faculty_id', 2)
                ->where('b.convocation_id', 29)
                ->count('a.student_id');

            $std_convocation_yes_fem = DB::table('students_enrollment as a')
                ->join('students_enrollment_report as b', 'a.student_id', '=', 'b.student_id')
                ->where('a.convocation', 'Yes')
                ->where('a.convocation_id', $convo_id)
                ->where('b.project_id', '!=', 4)
                ->where('b.faculty_id', 3)
                ->where('b.convocation_id', 29)
                ->count('a.student_id');

            $std_convocation_fem_tot = DB::table('students_enrollment as a')
                ->join('students_enrollment_report as b', 'a.student_id', '=', 'b.student_id')
                ->where('a.convocation_id', $convo_id)
                ->where('b.project_id', '!=', 4)
                ->where('b.faculty_id', 3)
                ->where('b.convocation_id', 29)
                ->count('a.student_id');

            $std_convocation_yes_fol = DB::table('students_enrollment as a')
                ->join('students_enrollment_report as b', 'a.student_id', '=', 'b.student_id')
                ->where('a.convocation', 'Yes')
                ->where('a.convocation_id', $convo_id)
                ->where('b.project_id', '!=', 4)
                ->where('b.faculty_id', 7)
                ->where('b.convocation_id', 29)
                ->count('a.student_id');

            $std_convocation_fol_tot = DB::table('students_enrollment as a')
                ->join('students_enrollment_report as b', 'a.student_id', '=', 'b.student_id')
                ->where('a.convocation_id', $convo_id)
                ->where('b.project_id', '!=', 4)
                ->where('b.faculty_id', 7)
                ->count('a.student_id');


            $std_convocation_yes_fssh = DB::table('students_enrollment as a')
                ->join('students_enrollment_report as b', 'a.student_id', '=', 'b.student_id')
                ->where('a.convocation', 'Yes')
                ->where('a.convocation_id', $convo_id)
                ->where('b.project_id', '!=', 4)
                ->where('b.faculty_id', 6)
                ->where('b.convocation_id', 29)
                ->count('a.student_id');

            $std_convocation_fssh_tot = DB::table('students_enrollment as a')
                ->join('students_enrollment_report as b', 'a.student_id', '=', 'b.student_id')
                ->where('a.convocation_id', $convo_id)
                ->where('b.project_id', '!=', 4)
                ->where('b.faculty_id', 6)
                ->where('b.convocation_id', 29)
                ->count('a.student_id');

            $std_convocation_yes_fop = DB::table('students_enrollment as a')
                ->join('students_enrollment_report as b', 'a.student_id', '=', 'b.student_id')
                ->where('a.convocation', 'Yes')
                ->where('a.convocation_id', $convo_id)
                ->where('b.project_id', '!=', 4)
                ->where('b.faculty_id', 4)
                ->where('b.convocation_id', 29)
                ->count('a.student_id');

            $std_convocation_fop_tot = DB::table('students_enrollment as a')
                ->join('students_enrollment_report as b', 'a.student_id', '=', 'b.student_id')
                ->where('a.convocation_id', $convo_id)
                ->where('b.project_id', '!=', 4)
                ->where('b.faculty_id', 4)
                ->where('b.convocation_id', 29)
                ->count('a.student_id');
//dd($std_convocation_fop_tot);
            $std_convocation_yes_fhms = DB::table('students_enrollment as a')
                ->join('students_enrollment_report as b', 'a.student_id', '=', 'b.student_id')
                ->where('a.convocation', 'Yes')
                ->where('a.convocation_id', $convo_id)
                ->where('b.project_id', '!=', 4)
                ->where('b.faculty_id', 5)
                ->where('b.convocation_id', 29)
                ->count('a.student_id');

            $std_convocation_fhms_tot = DB::table('students_enrollment as a')
                ->join('students_enrollment_report as b', 'a.student_id', '=', 'b.student_id')
                ->where('a.convocation_id', $convo_id)
                ->where('b.project_id', '!=', 4)
                ->where('b.faculty_id', 5)
                ->where('b.convocation_id', 29)
                ->count('a.student_id');


            //dd($std_convocation_yes_fest);

            $std_convocation_yes = DB::table('students_enrollment as a')
                ->join('students_enrollment_report as b', 'a.student_id', '=', 'b.student_id')
                ->where('a.convocation', 'Yes')
                ->where('a.convocation_id', $convo_id)
                ->where('b.project_id', '!=', 4)
                ->where('b.convocation_id', 29)
                ->count('a.student_id');
            //            DB::table('students_enrollment')
            //            ->where('convocation', 'Yes')
            //            ->count('student_id');


            $std_convocation_no = DB::table('students_enrollment as a')
                ->join('students_enrollment_report as b', 'a.student_id', '=', 'b.student_id')
                ->where('a.convocation', 'No')
                ->where('a.convocation_id', $convo_id)
                ->where('b.project_id', '!=', 4)
                ->where('b.convocation_id', 29)
                ->count('a.student_id');
            //dd($std_convocation_no);
//
//                $std_convocation_no = DB::table('students_enrollment')
//
//                    ->where('convocation', 'No')
//                    //->where('project_id', '!=', 4)
//                    ->where('convocation_id', $convo_id)
//                    ->count('student_id');
//dd($std_convocation_no);

//            $std_convocation_all = DB::table('students_enrollment')
//                ->where('convocation_id', '28')
//                ->count('student_id');


            $std_convocation_all = DB::table('students_enrollment as a')
                ->join('students_enrollment_report as b', 'a.student_id', '=', 'b.student_id')
                ->where('a.convocation_id', $convo_id)
                ->where('b.project_id', '!=', 4)
                ->where('b.convocation_id', 29)
                ->count('a.student_id');


            $student_data = DB::table('student_guest as a')
                ->join('students_enrollment as b', 'a.student_id', '=', 'b.student_id')
                ->join('students_enrollment_report as c', 'a.student_id', '=', 'c.student_id')
                ->select('b.student_name', 'a.student_id', 'a.guest_name', 'a.guest_relation', 'b.con_fsub_date', 'b.convocation_id', 'c.faculty_short_name', 'c.project', 'c.reg_no', 'b.convocation', 'c.student_nic', 'a.guest_nic', 'a.guest_nic_2', 'a.guest_relation_2', 'a.guest_name_2')
                ->where('c.project_id', '!=', 4)
                ->where('b.convocation_id', $convo_id)
                ->where('b.convocation_id', 29)
                ->orderBy('b.student_name', 'asc')
                ->get();

            //dd($student_data);


        }else{
            $project_name='Islamabad';

            $std_convocation_yes_fest = DB::table('students_enrollment as a')
                ->join('students_enrollment_report as b', 'a.student_id', '=', 'b.student_id')
                ->where('a.convocation', 'Yes')
                ->where('a.convocation_id', $convo_id)
                ->where('b.project_id', '=', 4)
                ->where('b.faculty_id', 1)
                ->where('b.convocation_id', 29)
                ->count('a.student_id');

            $std_convocation_fest_tot = DB::table('students_enrollment as a')
                ->join('students_enrollment_report as b', 'a.student_id', '=', 'b.student_id')
                ->where('a.convocation_id', $convo_id)
                ->where('b.project_id', '=', 4)
                ->where('b.faculty_id', 1)
                ->where('b.convocation_id', 29)
                ->count('a.student_id');
            //dd($std_convocation_fest_tot);

            $std_convocation_yes_fms = DB::table('students_enrollment as a')
                ->join('students_enrollment_report as b', 'a.student_id', '=', 'b.student_id')
                ->where('a.convocation', 'Yes')
                ->where('a.convocation_id', $convo_id)
                ->where('b.project_id', '=', 4)
                ->where('b.faculty_id', 2)
                ->where('b.convocation_id', 29)
                ->count('a.student_id');

            $std_convocation_fms_tot = DB::table('students_enrollment as a')
                ->join('students_enrollment_report as b', 'a.student_id', '=', 'b.student_id')
                ->where('a.convocation_id', $convo_id)
                ->where('b.project_id', '=', 4)
                ->where('b.faculty_id', 2)
                ->where('b.convocation_id', 29)
                ->count('a.student_id');

            $std_convocation_yes_fem = DB::table('students_enrollment as a')
                ->join('students_enrollment_report as b', 'a.student_id', '=', 'b.student_id')
                ->where('a.convocation', 'Yes')
                ->where('a.convocation_id', $convo_id)
                ->where('b.project_id', '=', 4)
                ->where('b.faculty_id', 3)
                ->where('b.convocation_id', 29)
                ->count('a.student_id');

            $std_convocation_fem_tot = DB::table('students_enrollment as a')
                ->join('students_enrollment_report as b', 'a.student_id', '=', 'b.student_id')
                ->where('a.convocation_id', $convo_id)
                ->where('b.project_id', '=', 4)
                ->where('b.faculty_id', 3)
                ->where('b.convocation_id', 29)
                ->count('a.student_id');

            $std_convocation_yes_fol = DB::table('students_enrollment as a')
                ->join('students_enrollment_report as b', 'a.student_id', '=', 'b.student_id')
                ->where('a.convocation', 'Yes')
                ->where('a.convocation_id', $convo_id)
                ->where('b.project_id', '=', 4)
                ->where('b.faculty_id', 7)
                ->where('b.convocation_id', 29)
                ->count('a.student_id');

            $std_convocation_fol_tot = DB::table('students_enrollment as a')
                ->join('students_enrollment_report as b', 'a.student_id', '=', 'b.student_id')
                ->where('a.convocation_id', $convo_id)
                ->where('b.project_id', '=', 4)
                ->where('b.faculty_id', 7)
                ->where('b.convocation_id', 29)
                ->count('a.student_id');


            $std_convocation_yes_fssh = DB::table('students_enrollment as a')
                ->join('students_enrollment_report as b', 'a.student_id', '=', 'b.student_id')
                ->where('a.convocation', 'Yes')
                ->where('a.convocation_id', $convo_id)
                ->where('b.project_id', '=', 4)
                ->where('b.faculty_id', 6)
                ->where('b.convocation_id', 29)
                ->count('a.student_id');

            $std_convocation_fssh_tot = DB::table('students_enrollment as a')
                ->join('students_enrollment_report as b', 'a.student_id', '=', 'b.student_id')
                ->where('a.convocation_id', $convo_id)
                ->where('b.project_id', '=', 4)
                ->where('b.faculty_id', 6)
                ->where('b.convocation_id', 29)
                ->count('a.student_id');

            $std_convocation_yes_fop = DB::table('students_enrollment as a')
                ->join('students_enrollment_report as b', 'a.student_id', '=', 'b.student_id')
                ->where('a.convocation', 'Yes')
                ->where('a.convocation_id', $convo_id)
                ->where('b.project_id', '=', 4)
                ->where('b.faculty_id', 4)
                ->where('b.convocation_id', 29)
                ->count('a.student_id');

            $std_convocation_fop_tot = DB::table('students_enrollment as a')
                ->join('students_enrollment_report as b', 'a.student_id', '=', 'b.student_id')
                ->where('a.convocation_id', $convo_id)
                ->where('b.project_id', '=', 4)
                ->where('b.faculty_id', 4)
                ->where('b.convocation_id', 29)
                ->count('a.student_id');
//dd($std_convocation_fop_tot);
            $std_convocation_yes_fhms = DB::table('students_enrollment as a')
                ->join('students_enrollment_report as b', 'a.student_id', '=', 'b.student_id')
                ->where('a.convocation', 'Yes')
                ->where('a.convocation_id', $convo_id)
                ->where('b.project_id', '=', 4)
                ->where('b.faculty_id', 5)
                ->where('b.convocation_id', 29)
                ->count('a.student_id');

            $std_convocation_fhms_tot = DB::table('students_enrollment as a')
                ->join('students_enrollment_report as b', 'a.student_id', '=', 'b.student_id')
                ->where('a.convocation_id', $convo_id)
                ->where('b.project_id', '=', 4)
                ->where('b.faculty_id', 5)
                ->where('b.convocation_id', 29)
                ->count('a.student_id');


            //dd($std_convocation_yes_fest);

            $std_convocation_yes = DB::table('students_enrollment as a')
                ->join('students_enrollment_report as b', 'a.student_id', '=', 'b.student_id')
                ->where('a.convocation', 'Yes')
                ->where('a.convocation_id', $convo_id)
                ->where('b.project_id', '=', 4)
                ->where('b.convocation_id', 29)
                ->count('a.student_id');



            $std_convocation_no = DB::table('students_enrollment as a')
                ->join('students_enrollment_report as b', 'a.student_id', '=', 'b.student_id')
                ->where('a.convocation', 'No')
                ->where('a.convocation_id', $convo_id)
                ->where('b.project_id', '=', 4)
                ->where('b.convocation_id', 29)
                ->count('a.student_id');
            //            DB::table('students_enrollment')
            //            ->where('convocation', 'Yes')
            //            ->count('student_id');
//                $std_convocation_no = DB::table('students_enrollment')
//                    ->where('convocation', 'No')
//                    ->where('project_id', '=', 4)
//                    ->where('convocation_id', $convo_id)
//                    ->count('student_id');
            //dd($std_convocation_no);
//            $std_convocation_all = DB::table('students_enrollment')
//                ->where('convocation_id', '28')
//                ->count('student_id');


            $std_convocation_all = DB::table('students_enrollment as a')
                ->join('students_enrollment_report as b', 'a.student_id', '=', 'b.student_id')
                ->where('a.convocation_id', $convo_id)
                ->where('b.project_id', '=', 4)
                ->where('b.convocation_id', 29)
                ->count('a.student_id');


            $student_data = DB::table('student_guest as a')
                ->join('students_enrollment as b', 'a.student_id', '=', 'b.student_id')
                ->join('students_enrollment_report as c', 'a.student_id', '=', 'c.student_id')
                ->select('b.student_name', 'a.student_id', 'a.guest_name', 'a.guest_relation', 'b.con_fsub_date', 'b.convocation_id', 'c.faculty_short_name', 'c.project', 'c.reg_no', 'b.convocation', 'c.student_nic', 'a.guest_nic', 'a.guest_nic_2', 'a.guest_relation_2', 'a.guest_name_2')
                ->where('c.project_id', '=', 4)
                ->where('b.convocation_id', 29)
                ->where('b.convocation_id', $convo_id)
                ->orderBy('b.student_name', 'asc')
                ->get();


        }

        return view('convocation.convocation_statistics', [
            'std_convocation_yes' => $std_convocation_yes,
            'std_convocation_no' => $std_convocation_no,
            'std_convocation_all' => $std_convocation_all,
            'student_data' => $student_data,
            'std_convocation_yes_fest'=>$std_convocation_yes_fest,
            'std_convocation_fest_tot'=>$std_convocation_fest_tot,
            'std_convocation_yes_fms'=>$std_convocation_yes_fms,
            'std_convocation_fms_tot'=>$std_convocation_fms_tot,
            'std_convocation_yes_fem'=>$std_convocation_yes_fem,
            'std_convocation_fem_tot'=>$std_convocation_fem_tot,
            'std_convocation_yes_fol'=>$std_convocation_yes_fol,
            'std_convocation_fol_tot'=>$std_convocation_fol_tot,
            'std_convocation_yes_fssh'=>$std_convocation_yes_fssh,
            'std_convocation_fssh_tot'=>$std_convocation_fssh_tot,
            'std_convocation_yes_fop'=>$std_convocation_yes_fop,
            'std_convocation_fop_tot'=>$std_convocation_fop_tot,
            'std_convocation_yes_fhms'=>$std_convocation_yes_fhms,
            'std_convocation_fhms_tot'=>$std_convocation_fhms_tot,
            'project_name'=>$project_name,
            'project_id'=>$project_id,
            'convo_id'=>$convo_id
        ]);

    }

    public function ConvocationReport()
    {
        $query_report = [];
        $depart_id = '';
        $project_id = [];
        $faculty_id = [];
        $faculties = DB::select("select faculty_id,faculty from faculties ");
        $project = DB::select("select project_id,project from projects");
        return view('convocation.convocation_report', [
            'query_report' => $query_report, 'faculties' => $faculties,
            'project' => $project, 'depart_id' => $depart_id
        ]);
    }

    public function ConvocationReportPosition()
    {
        $query_report = [];
        $depart_id = '';
        $project_id = [];
        $faculty_id = [];
        $faculties = DB::select("select faculty_id,faculty from faculties ");
        $convocation_year = DB::select("select CONVOCATION_YEAR, CONVOCATION_ID from STUDENT_CONVOCATION order by 1");
        $project = DB::select("select  project_id , project from  projects   where PROJECT_ID in (1,4 ,3)");
        return view('convocation.convocation_report_position', [
            'query_report' => $query_report, 'faculties' => $faculties,
            'project' => $project, 'depart_id' => $depart_id, 'convocation_year' => $convocation_year
        ]);
    }

    public function ConvocationReportPositionResult(Request $request)
    {
        // Get the search value from the request
        $faculties = DB::select("select faculty_id,faculty from faculties ");
        $project = DB::select("select project_id,project from projects");
        $convocation_year = DB::select("select CONVOCATION_YEAR, CONVOCATION_ID from STUDENT_CONVOCATION order by 1");
        $convo_id = $request->convo_id;
        $project_id = $request->project_id;
        $faculty_id = $request->faculty_id;
        $program_id = $request->depart_id;

        $request->session()->put(['convo_id' => $convo_id]);
        $request->session()->put(['projectid' => $project_id]);
        $request->session()->put(['facultyid' => $faculty_id]);
        $request->session()->put(['programid' => $program_id]);

        //DB::enableQueryLog();

        if ($faculty_id == null) {

            //            $query_report=DB::select("SELECT a.student_id, a.student_name, a.father_name, a.program, a.gr_no,b.guest_name,c.reg_no
            //FROM STUDENTS_ENROLLMENT_REPORT a
            //INNER JOIN student_guest b ON b.student_id = a.student_id
            //INNER JOIN students_enrollment c ON c.student_id = a.student_id
            //WHERE a.project_id = '".$project_id."'
            // ");
            $query_report = DB::select("

select  pg.PROGRAM_NAME  , se.STUDENT_ID , se.STUDENT_NAME , se.FATHER_NAME, se.REG_NO , se.SCROLL_STATUS
,     (select  to_char(max(entry_date),'dd-MON-RRRR') from  students_exams where student_id = se.student_id ) POSTING_DATE
, ( select cgpa
                from cgpa_students_excluding_f
                where student_id = se.student_id ) CGPA
    from
        students_enrollment_report se
        , main_class_codes mcc
        , programs pg
     where
            se.CLASS_CODE_ID = mcc.CLASS_CODE_ID
    and     mcc.PROGRAM_ID = pg.PROGRAM_ID
and     (se.PROJECT_ID =  '" . $project_id . "')
    and     se.CONVOCATION_ID = '" . $convo_id . "'
order by pg.PROGRAM_NAME  , se.STUDENT_ID , se.STUDENT_NAME , se.FATHER_NAME, se.REG_NO , se.SCROLL_STATUS,  CGPA

 ");
        } else {
            $query_report = DB::select("


select  pg.PROGRAM_NAME  , se.STUDENT_ID , se.STUDENT_NAME , se.FATHER_NAME, se.REG_NO , se.SCROLL_STATUS
,     (select  to_char(max(entry_date),'dd-MON-RRRR') from  students_exams where student_id = se.student_id ) POSTING_DATE
, ( select cgpa
                from cgpa_students_excluding_f
                where student_id = se.student_id ) CGPA
    from
        students_enrollment_report se
        , main_class_codes mcc
        , programs pg
     where
            se.CLASS_CODE_ID = mcc.CLASS_CODE_ID
    and     mcc.PROGRAM_ID = pg.PROGRAM_ID
    and     (se.FACULTY_ID = '" . $faculty_id . "')
and     (se.PROJECT_ID =  '" . $project_id . "')
    and     se.CONVOCATION_ID = '" . $convo_id . "'
    and se.PROGRAM_ID = '" . $program_id . "'
order by pg.PROGRAM_NAME  , se.STUDENT_ID , se.STUDENT_NAME , se.FATHER_NAME, se.REG_NO , se.SCROLL_STATUS,  CGPA
 ");
        }
        //dd(DB::getQueryLog());
        // Search in the title and body columns from the posts table
        return view('convocation.convocation_report_position', [
            'query_report' => $query_report, 'faculties' => $faculties,
            'project' => $project, 'convocation_year' => $convocation_year
        ]);
    }

    public function ConvocationReportResult(Request $request)
    {
        // Get the search value from the request
        $faculties = DB::select("select faculty_id,faculty from faculties ");
        $project = DB::select("select project_id,project from projects");
        $depart_id = $request->depart_id;
        $project_id = $request->project_id;
        $faculty_id = $request->faculty_id;

        $request->session()->put(['departid' => $depart_id]);
        $request->session()->put(['projectid' => $project_id]);
        $request->session()->put(['facultyid' => $faculty_id]);

        //DB::enableQueryLog();

        if ($faculty_id == null & $depart_id == "0") {

            //            $query_report=DB::select("SELECT a.student_id, a.student_name, a.father_name, a.program, a.gr_no,b.guest_name,c.reg_no
            //FROM STUDENTS_ENROLLMENT_REPORT a
            //INNER JOIN student_guest b ON b.student_id = a.student_id
            //INNER JOIN students_enrollment c ON c.student_id = a.student_id
            //WHERE a.project_id = '".$project_id."'
            // ");
            $query_report = DB::select("
SELECT a.student_id, a.student_name, a.father_name, a.program, a.gr_no,
LISTAGG(b.guest_name, ', ') WITHIN GROUP (ORDER BY b.guest_name) as guest_name,c.reg_no
FROM STUDENTS_ENROLLMENT_REPORT a
INNER JOIN student_guest b ON b.student_id = a.student_id
INNER JOIN students_enrollment c ON c.student_id = a.student_id
WHERE a.project_id = '" . $project_id . "'
group by a.student_id, a.student_name, a.father_name, a.program, a.gr_no,c.reg_no
 ");
        } elseif ($depart_id == "0") {
            //            $query_report=DB::select("SELECT a.student_id, a.student_name, a.father_name, a.gr_no, a.program, b.guest_name,c.reg_no
            //FROM STUDENTS_ENROLLMENT_REPORT a
            //INNER JOIN student_guest b ON b.student_id = a.student_id
            //INNER JOIN students_enrollment c ON c.student_id = a.student_id
            //WHERE a.project_id = '".$project_id."' and a.faculty_id = '".$faculty_id."'
            // ");
            $query_report = DB::select("
SELECT a.student_id, a.student_name, a.father_name, a.gr_no, a.program,
LISTAGG(b.guest_name, ', ') WITHIN GROUP (ORDER BY b.guest_name) as guest_name,c.reg_no
FROM STUDENTS_ENROLLMENT_REPORT a
INNER JOIN student_guest b ON b.student_id = a.student_id
INNER JOIN students_enrollment c ON c.student_id = a.student_id
WHERE a.project_id = '" . $project_id . "' and a.faculty_id = '" . $faculty_id . "'
group by a.student_id, a.student_name, a.father_name, a.program, a.gr_no,c.reg_no
 ");
        } else {
            //            $query_report=DB::select("
            //SELECT a.student_id, a.student_name, a.gr_no, a.father_name, a.program , b.guest_name,c.reg_no
            //FROM STUDENTS_ENROLLMENT_REPORT a
            //INNER JOIN student_guest b ON b.student_id = a.student_id
            //INNER JOIN students_enrollment c ON c.student_id = a.student_id
            //WHERE a.project_id = '".$project_id."' and a.faculty_id = '".$faculty_id."'
            //and a.program_id = '".$depart_id."'
            // ");
            $query_report = DB::select("
SELECT a.student_id, a.student_name, a.gr_no, a.father_name, a.program ,
LISTAGG(b.guest_name, ', ') WITHIN GROUP (ORDER BY b.guest_name) as guest_name,c.reg_no
FROM STUDENTS_ENROLLMENT_REPORT a
INNER JOIN student_guest b ON b.student_id = a.student_id
INNER JOIN students_enrollment c ON c.student_id = a.student_id
WHERE a.project_id = '" . $project_id . "' and a.faculty_id = '" . $faculty_id . "'
and a.program_id = '" . $depart_id . "'
group by a.student_id, a.student_name, a.father_name, a.program, a.gr_no,c.reg_no
 ");
        }
        // var_dump($raw);
        // dd($raw);
        //dd(DB::getQueryLog());
        // Search in the title and body columns from the posts table
        return view('convocation.convocation_report', [
            'query_report' => $query_report, 'faculties' => $faculties,
            'project' => $project, 'depart_id' => $depart_id
        ]);
    }

    public function getprogramm(Request $request)
    {
        $input = $request->all();
        // dd($input['depart_id']);
        $search_data = DB::select("select program_id,program_name from programs where faculty_id = '" . $input['faculty_id'] . "'");
        $output = [
            'response' => [
                'code' => 200,
                'data' => $search_data
            ]
        ];
        return response()->json($output);
    }

    public function convocation_card(Request $request)
    {
        //        $emp_id = '1005400';
        $userprofile = $request->session()->get('userdata');

        $conv = DB::table('students_enrollment')
            ->select('*')
            ->where('student_id', $userprofile[0]->student_id)
            ->first();
        //dd($conv);
        $conv_guest = DB::table('student_guest')
            ->select('*')
            ->where('student_id', $userprofile[0]->student_id)
            ->where('convo', 29)
            ->first();

        // set document information
        PDF::SetAuthor('HAMDARD UNIVERSITY');
        PDF::SetTitle($conv->student_name . ' Form');
        PDF::SetSubject('Convocation Form');
        PDF::SetKeywords('TCPDF, PDF, example, test, guide');

        // remove default header/footer
        PDF::setPrintHeader(false);
        PDF::setPrintFooter(false);

        // set default monospaced font
        // PDF::SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

        // set margins
        PDF::SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);

        // set auto page breaks
        PDF::SetAutoPageBreak(FALSE, PDF_MARGIN_BOTTOM);

        // set image scale factor
        PDF::setImageScale(PDF_IMAGE_SCALE_RATIO);

        // ---------------------------------------------------------

        // set font
        // add a page
        PDF::AddPage();

        // set some text to print

//                $image = '';
//                $image_blob = \Illuminate\Support\Facades\DB::table('students_pictures')
//                        ->where('student_id', $userprofile[0]->student_id)
//                        ->first();
//dd($image_blob);

        isset($image_blob) ? $image = $image_blob->pic : '';

        $image_blob = DB::table('students_pictures')
            ->where('student_id', $userprofile[0]->student_id)
            ->first();
        if (isset($image_blob)) {
            $std_pic = $image_blob->pic;
        } else {
            $std_pic = "";
        }

        PDF::SetFont('times', 'B', 13);

        //        $image = $image_blob;
//                $img_base64_encoded = 'data:image/jpg;base64,' . chunk_split(base64_encode(isset($image) ? $image : ''));
//                $imageContent = file_get_contents($img_base64_encoded);
//                $path = tempnam(sys_get_temp_dir(), 'prefix');

//                file_put_contents($path, $imageContent);

        //        PDF::SetFont('helvetica','R', 9);
        //        PDF::Text(2, 8, "Date: ".date('d-M-y'));

        //        $logo= url("/public/assets/images/hu_emp_profile.jpg");
        //        PDF::Image($logo, 45, 1, 15, 15, 'JPG', '', 'T', false, 0, '', false, false, 0, false, false, false);

        // get the current page break margin
        $bMargin = PDF::getBreakMargin();

        $auto_page_break = PDF::getAutoPageBreak();

        PDF::SetAutoPageBreak(false, 0);

        // $img_file = url("/public/assets/images/logo-hu-20.jpg");
        //$img_file ='http://ums.hamdard.edu.pk/public/assets/images/logo-hu-20.jpg';
        $img_file =public_path("/assets/images/logo-hu-20.jpg");

        //PDF::Image($img_file, 25, 70, 150, 150, 'PNG', '', 'T', false, 300, '', false, false, 0);
        PDF::Image($img_file, 18, 40, 170, 170, '', '', 'T', false, 0, '', false, false, 0, false, false, false);

        PDF::SetAutoPageBreak($auto_page_break, $bMargin);
        //dd($img_file);
        PDF::setPageMark();

        //PDF::Rect(0, 0, PDF::getPageWidth(),    PDF::getPageHeight(), 'DF', "",  array(220, 220, 200));
        PDF::Rect(0, 28, PDF::getPageWidth(),   51, 'DF', "",  array(209, 226, 216));
        // $logo1 = url("/public/assets/images/degree.png");
        //$logo1='http://ums.hamdard.edu.pk/public/assets/images/degree.png';
        $logo1 =public_path("/assets/images/degree.png");
        //dd($logo1);
        PDF::Image($logo1, 60, 1, 88, 13.6, 'PNG', '', 'T', false, 0, '', false, false, 0, false, false, false);
        //PDF::SetFont('helvetica', 'B', 23);
        //PDF::Text(65, 15, "Convocation 26th , 2024");

        //$text = "27<sup>th</sup> Convocation 2025";
        $text = "Degree Awarding Ceremony 2025";

// Set font size and style for the superscript
        PDF::SetFont('helvetica', 'B', 18);

// Set position (x, y coordinates) for the text
        PDF::SetXY(65, 15);

// Output HTML-like content using writeHTML
        PDF::writeHTML($text, true, false, false, false, '');

        // PDF::setCellHeightRatio(0.1);
        PDF::SetFont('helvetica', '', 19);
        //        PDF::Text(73, 11, "In Pursuit of Excellence");


        //        PDF::SetFont('helvetica','C', 12);
        //        //PDF::line(85,25,125,25);
        //        PDF::Text(88, 20, "Student Details");


        $style7 = array('width' => 0.2, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(229, 229, 229));
        PDF::line(250, 28, 250, 28, $style7);

        PDF::SetFont('helvetica', 'B', 18);
        //        PDF::Text(50, 30, $emp->emp_name);
        PDF::Text(5, 30, $conv->student_name);
        PDF::SetFont('helvetica', 'R', 12);
        PDF::Text(5, 46, "SP ID:  " . $conv->student_id);

        PDF::Text(65, 46, 'Reg No :  ' . $conv->reg_no);

//                PDF::SetFont('helvetica', 'R', 12);
//                PDF::Text(5, 41.5, "Student Roll No: " . $conv->roll_no);

        PDF::SetFont('helvetica', 'R', 11);
        PDF::Text(5, 52, "Date of Birth:  " . date('d-M-Y', strtotime($conv->dob)));

        //        PDF::SetFont('helvetica','I', 10);
        //        PDF::Text(12, 48, "(Verified ".$emp->emp_status.")");

        //$cell ='http://ums.hamdard.edu.pk/public/assets/images/phone-icn.jpg';
        $cell =public_path("/assets/images/phone-icn.jpg");
        //dd($cell);
        PDF::Image($cell, 5, 63, 5, 5, '', '', 'T', false, 0, '', false, false, 0, false, false, false);

        PDF::SetFont('helvetica', 'R', 12);
        PDF::Text(12, 63, $conv->student_cell_no . " ");

        //$mail = 'htt://ums.hamdard.edu.pk/public/assets/images/mail-icn.jpg';
        $mail =public_path("/assets/images/mail-icn.jpg");
        //dd($mail);
        PDF::Image($mail, 65, 63, 5, 5, '', '', 'T', false, 0, '', false, false, 0, false, false, false);

        PDF::SetFont('helvetica', 'R', 12);
        PDF::Text(72, 63, $conv->student_email);

        //$locationIcon = 'http://ums.hamdard.edu.pk/public/assets/images/location-icn.jpg';
        $locationIcon =public_path("/assets/images/location-icn.jpg");
        PDF::Image($locationIcon, 5, 70, 5, 5, '', '', 'T', false, 0, '', false, false, 0, false, false, false);
//dd($locationIcon);
        PDF::SetFont('helvetica', 'R', 12);
        PDF::Text(12, 70, $conv->current_address);

//            PDF::MultiCell(200, 70, , 0, 'L', 0, 1, 10, 60, true, 0, false, true, 0);
        PDF::SetFont('helvetica', 'R', 12);
//                PDF::Text(5, 70, 'Student Registeration :' . $conv->reg_no);
//                PDF::Text(65, 37, 'Father Cell No :' . $conv->father_cell_no);
        //                PDF::Text(65, 41, 'Admission Date :' . $conv->admission_date);
        PDF::Text(5, 40, 'Father Name :  '. $conv->father_name);
        PDF::Ln(4);

        PDF::StartTransform();
        /*   $image = '';
     //if ($val->ticket_owner_type == 'Student'  ){
         $image_blob = \Illuminate\Support\Facades\DB::table('students_pictures')
             ->where('student_id',$val->student_id)
             ->first();

         isset($image_blob) ? $image = $image_blob->pic : '';
         ?>
     <td><img src="data:image/jpg;base64,{{ chunk_split(base64_encode(isset($image) ? $image : '')) }}"></td>
*/
        // set clipping mask
        // PDF::StarPolygon(180, 40, 22, 90, 3, 0, 1, 'CNZ');
        // PDF::Image('@' . $std_pic, 158, 18, 44, 44, '', '', '', false, 300, '', false, false, 0, false, false, false);

        PDF::Image($std_pic, 158, 18, 44, 44, 'JPG', '', '', true, 72);
        PDF::StopTransform();
        PDF::Ln(6);
        PDF::SetFont('helvetica', 'C', 12);

        $designation = '<table border="1" cellpadding="5">
<tr>
<td colspan="3" style="font-size: 22px; width: 700px; font-weight: bold;">Guest Details</td>
</tr>
    <tr style="font-size: 14px;">
     <td style="width: 300px"><strong>Guest Name</strong></td>
      <td style="width: 200px"><strong>Guest NIC</strong></td>
      <td style="width: 200px"><strong>Relation With Guest</strong></td>
      </tr>';



        $designation .= '<tr style="font-size: 14px;">
                <td>' . ucfirst($conv_guest->guest_name) . '</td>
                <td>' .$conv_guest->guest_nic . '</td>
                <td>' . ucfirst($conv_guest->guest_relation) . '</td>
                </tr>';

        $designation .= '<tr style="font-size: 14px;">
                <td>' .ucfirst($conv_guest->guest_name_2) . '</td>
                <td>' .$conv_guest->guest_nic_2 . '</td>
                <td>' . ucfirst($conv_guest->guest_relation_2) . '</td>
                </tr>';



        $designation .= '</table>';

        PDF::writeHTMLCell(150, 75, 4, 85, $designation, 0, 0, 0, true, '', true);

        //        PDF::Ln(25);
        //
        //        PDF::SetLineStyle(array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'SOLID' => 4, 'color' => array(0, 0, 0)));
        //        PDF::SetFillColor(255,255,255);
        //        PDF::SetTextColor(0,0,0);
        //        $text="DUMMY";
        //
        //        PDF::Cell(50, 20, $text, 1, 1, 'L', 0, 0);


        PDF::SetFont('helvetica', 'B', 14);
        PDF::Text(10, 130, "Note:");
        PDF::SetFont('helvetica', 'R', 11);

        PDF::Text(8, 140, "1.Applicants are required to attached photocopies of the following along with Degree Awarding Ceremony 2025 form.");
        //        PDF::Text(10, 130, "1.Applicants are required to attached photocopies of the following along with convocation form.");
        PDF::Text(15, 146, "•	Matriculation Certificate");
        PDF::Text(15, 152, "•	Computerized National Identity Card (CNIC) of applicant & guest");
        PDF::Text(15, 158, "•	Enrollment Card");
        PDF::Text(15, 164, "•	Clearance Certificate");
        PDF::Text(15, 170, "•	Final Transcript");
        PDF::Text(15, 176, "•	Two passport size photographs (blue background).");
        PDF::Text(10, 182, "2. Duly filled form with payment receipt can be submitted at Hamdard University (Islamabad Campus). ");
        //PDF::Text(10, 182, "2. Duly filled form with payment receipt can be submitted at Hamdard University (Main Campus). ");
        //        PDF::Text(15, 155, "• Hamdard University (Main Campus, City Campus & Islamabad Campus)");
        //        PDF::Text(15, 159, "• Hamdard University Hospitals (Naimat Begum, Dental & Taj Medical Complex)");
        //        PDF::Text(15, 155, "• Hamdard University (Islamabad Campus)");
        //        PDF::Text(10, 164, "3. Payment of Rs. 10,000/-, voucher can be submitted at any branch of UBL or online account");
        //        PDF::Text(15, 168.5, "• Title of Account:		Hamdard University");
        //        PDF::Text(15, 172, "•	Bank Name:			United Bank Limited");
        //        PDF::Text(15, 175, "•	Branch:				City Branch Karachi");
        //        PDF::Text(15, 178, "•	Branch Code:			0605");
        //        PDF::Text(15, 181, "•	A/C No.				88300266");
        //        PDF::Text(15, 184, "•	IBAN No.			PK72UNIL011060588300266");
        //        PDF::Text(15, 187, "•	Swift Code:			UNILPKKA");
        PDF::Text(10, 188, "3. The academic costumes, gown and invitation cards will be distributed ONLY on the Rehearsal day ");
        PDF::Text(14, 194, "Pak China Friendship Center, Islamabad.");
        PDF::Text(10, 200, "4. For collection of academic costumes, gown and invitation cards, original enrollment card is COMPULSORY.");
        PDF::Text(10, 206, "5. It is mandatory to attend the rehearsal and also filling graduate form for all graduating students.");
        PDF::Text(10, 212, "6. Providing wrong information in the degree awarding ceremony 2025 form would lead to removing of ");
        PDF::Text(14, 217, "name from Degree list/scroll.");
        PDF::Text(10, 222, "7. Only blood relative guest is allowed, guest below 18 years of age is not allowed.");

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(10, 230, "Hamdard University");
        PDF::Text(10, 233, "Islamabad Campus");
        PDF::Text(10, 236, "04 Park Link Road, Chak Shazad,");
        PDF::Text(10, 239, "Islamabad Pakistan");
        PDF::Text(10, 242, "UAN:(021)-111-102-030");
        PDF::Text(10, 245, "Phone:051 8840000");
        PDF::Text(10, 248, "Email:info@hamdard.edu.pk");


//        PDF::SetFont('helvetica', 'R', 9);
//        PDF::Text(85, 230, "Hamdard University");
//        PDF::Text(85, 233, "City Campus");
//        PDF::Text(85, 236, "159-P,Block 3,P.E.C.H.S");
//        PDF::Text(85, 239, "Kashmir Road,Pakistan");
//        PDF::Text(85, 242, "UAN:(021)-111-102-030");
//        PDF::Text(85, 245, "Phone:021 34381415-021 3455977");
//        PDF::Text(85, 248, "Email:info@hamdard.edu.pk");
//
//
//
//        PDF::SetFont('helvetica', 'R', 9);
//        PDF::Text(150, 230, "Hamdard University");
//        PDF::Text(150, 233, "North Campus");
//        PDF::Text(150, 236, "Plot No. 5C-6 Block 'F' N.N Building A");
//        PDF::Text(150, 239, "Karachi Pakistan");
//        PDF::Text(150, 242, "UAN:(021)-111-102-030");
//        PDF::Text(150, 245, "Phone:021 3644");
//        PDF::Text(150, 248, "Email:info@hamdard.edu.pk");



        PDF::SetFont('helvetica', 'R', 10);
        PDF::Text(10, 270, "Print Date: " . date('d-M-y'));

        PDF::Text(130, 270, "Student Sign: ______________________");
        // ---------------------------------------------------------

        //Close and output PDF document
        PDF::Output('HU-'.$conv->student_id.'Convocation-form.pdf', 'I');

        //============================================================+
        // END OF FILE
        //============================================================+
    }
    public  function convocation_report(Request $request)
    {
        $departid = $request->session()->get('departid');
        $projectid = $request->session()->get('projectid');
        $facultyid = $request->session()->get('facultyid');
        $faculties = DB::select("select faculty_id,faculty from faculties where faculty_id = '" . $facultyid . "' ");
        $project = DB::select("select project_id,project from projects where project_id = '" . $projectid . "' ");
        $program = DB::select("select program_id,program_name from programs where program_id = '" . $departid . "' ");

        if ($facultyid == null & $departid == "0") {

            //            $query_report=DB::select("SELECT a.student_id, a.student_name, a.father_name, a.program, a.gr_no,b.guest_name,c.reg_no
            //FROM STUDENTS_ENROLLMENT_REPORT a
            //INNER JOIN student_guest b ON b.student_id = a.student_id
            //INNER JOIN students_enrollment c ON c.student_id = a.student_id
            //WHERE a.project_id = '".$project_id."'
            // ");
            $query_report = DB::select("
SELECT a.student_id, a.student_name, a.father_name, a.program, a.gr_no,
LISTAGG(b.guest_name, ', ') WITHIN GROUP (ORDER BY b.guest_name) as guest_name,c.reg_no,
LISTAGG(b.guest_nic, ', ') WITHIN GROUP (ORDER BY b.guest_nic) as guest_cnic
FROM STUDENTS_ENROLLMENT_REPORT a
INNER JOIN student_guest b ON b.student_id = a.student_id
INNER JOIN students_enrollment c ON c.student_id = a.student_id
WHERE a.project_id = '" . $projectid . "'
group by a.student_id, a.student_name, a.father_name, a.program, a.gr_no,c.reg_no
 ");
            //            dd($query_report);
        } elseif ($departid == "0") {
            //            $query_report=DB::select("SELECT a.student_id, a.student_name, a.father_name, a.gr_no, a.program, b.guest_name,c.reg_no
            //FROM STUDENTS_ENROLLMENT_REPORT a
            //INNER JOIN student_guest b ON b.student_id = a.student_id
            //INNER JOIN students_enrollment c ON c.student_id = a.student_id
            //WHERE a.project_id = '".$project_id."' and a.faculty_id = '".$faculty_id."'
            // ");
            $query_report = DB::select("
SELECT a.student_id, a.student_name, a.father_name, a.gr_no, a.program,
LISTAGG(b.guest_name, ', ') WITHIN GROUP (ORDER BY b.guest_name) as guest_name,c.reg_no,
LISTAGG(b.guest_nic, ', ') WITHIN GROUP (ORDER BY b.guest_nic) as guest_cnic
FROM STUDENTS_ENROLLMENT_REPORT a
INNER JOIN student_guest b ON b.student_id = a.student_id
INNER JOIN students_enrollment c ON c.student_id = a.student_id
WHERE a.project_id = '" . $projectid . "' and a.faculty_id = '" . $facultyid . "'
group by a.student_id, a.student_name, a.father_name, a.program, a.gr_no,c.reg_no
 ");
        } else {
            //            $query_report=DB::select("
            //SELECT a.student_id, a.student_name, a.gr_no, a.father_name, a.program , b.guest_name,c.reg_no
            //FROM STUDENTS_ENROLLMENT_REPORT a
            //INNER JOIN student_guest b ON b.student_id = a.student_id
            //INNER JOIN students_enrollment c ON c.student_id = a.student_id
            //WHERE a.project_id = '".$project_id."' and a.faculty_id = '".$faculty_id."'
            //and a.program_id = '".$depart_id."'
            // ");
            $query_report = DB::select("
SELECT a.student_id, a.student_name, a.gr_no, a.father_name, a.program ,
LISTAGG(b.guest_name, ', ') WITHIN GROUP (ORDER BY b.guest_name) as guest_name,c.reg_no,
LISTAGG(b.guest_nic, ', ') WITHIN GROUP (ORDER BY b.guest_nic) as guest_cnic
FROM STUDENTS_ENROLLMENT_REPORT a
INNER JOIN student_guest b ON b.student_id = a.student_id
INNER JOIN students_enrollment c ON c.student_id = a.student_id
WHERE a.project_id = '" . $projectid . "' and a.faculty_id = '" . $facultyid . "'
and a.program_id = '" . $departid . "'
group by a.student_id, a.student_name, a.father_name, a.program, a.gr_no,c.reg_no
 ");
        }

        //        dd($faculties[0]->faculty,$project[0]->project,$program[0]->program_name);
        \Illuminate\Support\Facades\Config::set('tcpdf.page_orientation', 'L');
        PDF::reset();
        //        PDF::SetCreator(PDF_CREATOR);

        //****************SET HEADER***************8**************************

        PDF::setHeaderCallback(function ($pdf) {
            $departid = Session::get('departid');
            $projectid = Session::get('projectid');
            $facultyid = Session::get('facultyid');
            $faculties = DB::select("select faculty_id,faculty from faculties where faculty_id = '" . $facultyid . "' ");
            $project = DB::select("select project_id,project from projects where project_id = '" . $projectid . "' ");
            $program = DB::select("select program_id,program_name from programs where program_id = '" . $departid . "' ");
            //            dd($program);
            //            $pdf->SetAutoPageBreak(true, 0);

            // Set font
            $pdf->SetFont('helvetica', 'B', 10);
            // Title
            $logo = url("/public/assets/images/favicon.png");
            $pdf->Image($logo, -2, -4, 30, 28, 'PNG', '', 'T', false, 10, '', false, false, 10, false, false, false);
            //            $pdf->Cell(25, 6, 'Something new right here!!!', 0, false, 'C', 0, '', 0, false, false, false);
            PDF::SetFont('helvetica', 'B', 12);
            $pdf->Text(23, 4, "HAMDARD UNIVERSITY");
            //
            // PDF::setCellHeightRatio(0.1);
            $pdf->SetFont('helvetica', 'R', 9);
            if ($project != null) {
                $pdf->Text(23, 9, $project[0]->project);
            }

            $pdf->SetFont('helvetica', 'R', 9);
            if ($faculties != null) {
                $pdf->Text(23, 13, $faculties[0]->faculty);
            }
            $pdf->SetFont('helvetica', 'R', 9);

            if ($program != null) {
                $pdf->Text(23, 17, $program[0]->program_name);
            }
            //            PDF::SetFont('helvetica', 'R', 8);
            ////            PDF::Text(120, 1, "HAMDARD UNIVERSITY");



            $pdf->SetY(-500);
            $pdf->SetFont('helvetica', 'I', 8);

            PDF::Cell(517, 1, 'Page ' . $pdf->getAliasNumPage() . '/' . $pdf->getAliasNbPages(), 0, false, 'C', 0, '', 0, false, 'T', 'M');
        });

        PDF::SetAuthor('HAMDARD UNIVERSITY');
        PDF::SetTitle('Convocation Report');
        PDF::SetSubject('Convocation Report');
        PDF::SetKeywords('TCPDF, PDF, example, test, guide');

        // set margins
        PDF::SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);

        // set auto page breaks
        // set image scale factor
        PDF::setImageScale(PDF_IMAGE_SCALE_RATIO);
        // set font
        PDF::AddPage();
        //        PDF::setPrintHeader(true);
        PDF::SetFont('helvetica', 'B', 10);


        // get the current page break margin
        $bMargin = PDF::getBreakMargin();
        $dates = date('Y-m-d', time());
        //        dd(date('Y-m-d', strtotime('+7 days)));
        $auto_page_break = PDF::getAutoPageBreak();
        PDF::SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

        $designation = '';
        $designationN = '';

        $designation = '<table border="1" cellpadding="3">

        <tr style="font-size: 12px;font-weight: bolder;height: 100px;font-style: italic;">
            <td style="font-size: 12px;font-weight: bolder;height: 30px;background-color: #2C3E50;color: white;text-align: center;width: 35px;"><strong>S.No</strong></td>
     <td style="font-size: 12px;font-weight: bolder;height: 30px;background-color: #2C3E50;color: white;text-align: center;width: 59px;"><strong>CMS Id</strong></td>
      <td style="font-size: 12px;font-weight: bolder;height: 30px;background-color: #2C3E50;color: white;text-align: center;width: 155px;"><strong>Student Name</strong></td>
      <td style="font-size: 12px;font-weight: bolder;height: 30px;background-color: #2C3E50;color: white;text-align: center;width: 155px;"><strong>Father Name</strong></td>
      <td style="font-size: 12px;font-weight: bolder;height: 30px;background-color: #2C3E50;color: white;text-align: center;width: 100px;"><strong>Enrollment No</strong></td>
      <td style="font-size: 12px;font-weight: bolder;height: 30px;background-color: #2C3E50;color: white;text-align: center;width: 250px;"><strong>Guest Name</strong></td>
  <td style="font-size: 12px;font-weight: bolder;height: 30px;background-color: #2C3E50;color: white;"><strong>Guest CNIC</strong></td>

          </tr>';

        $i = 0;
        $test = 0;

        foreach ($query_report as $key => $val) {
            //            $test += $od->amount;
            $designation .= '<tr style="font-size: 10px;padding: 1rem;text-align: center;">

                            <td style="width: 35px;">' . ++$key . '</td>
                            <td style="width: 59px;">' . $val->student_id . '</td>
                             <td style="width: 155px;">' . $val->student_name . '</td>
                                                                                   <td style="width: 155px;">' . $val->father_name  . '</td>
                                                      <td style="width: 100px;">' . $val->reg_no . '</td>
                                                        <td style="width: 250px;">' . $val->guest_name . '</td>

                            <td>' . $val->guest_cnic . '</td>
                        </tr>';
            $i++;
        }
        $designation .= '</table>';

        PDF::writeHTMLCell(185, 125, 28, 32, $designation, 0, 0, 0, true, '', true);

        //        ****************************************************************************


        //        ***********************************************************************

        PDF::Output('Convocation Report.pdf', 'I');
    }
    public  function convocation_position_report(Request $request)
    {
        $convo_id = $request->session()->get('convo_id');
        $projectid = $request->session()->get('projectid');
        $facultyid = $request->session()->get('facultyid');
        $programid = $request->session()->get('programid');
        $faculties = DB::select("select faculty_id,faculty from faculties where faculty_id = '" . $facultyid . "' ");
        $project = DB::select("select project_id,project from projects where project_id = '" . $projectid . "' ");
        $program = DB::select("select CONVOCATION_YEAR from STUDENT_CONVOCATION where CONVOCATION_ID = '" . $convo_id . "' ");

        if ($facultyid == null) {

            //            $query_report=DB::select("SELECT a.student_id, a.student_name, a.father_name, a.program, a.gr_no,b.guest_name,c.reg_no
            //FROM STUDENTS_ENROLLMENT_REPORT a
            //INNER JOIN student_guest b ON b.student_id = a.student_id
            //INNER JOIN students_enrollment c ON c.student_id = a.student_id
            //WHERE a.project_id = '".$project_id."'
            // ");
            $query_report = DB::select("

select  pg.PROGRAM_NAME  , se.STUDENT_ID , se.STUDENT_NAME , se.FATHER_NAME, se.REG_NO , se.SCROLL_STATUS
,     (select  to_char(max(entry_date),'dd-MON-RRRR') from  students_exams where student_id = se.student_id ) POSTING_DATE
, ( select cgpa
                from cgpa_students_excluding_f
                where student_id = se.student_id ) CGPA
    from
        students_enrollment_report se
        , main_class_codes mcc
        , programs pg
     where
            se.CLASS_CODE_ID = mcc.CLASS_CODE_ID
    and     mcc.PROGRAM_ID = pg.PROGRAM_ID
and     (se.PROJECT_ID =  '" . $projectid . "')
    and     se.CONVOCATION_ID = '" . $convo_id . "'
order by pg.PROGRAM_NAME  , se.STUDENT_ID , se.STUDENT_NAME , se.FATHER_NAME, se.REG_NO , se.SCROLL_STATUS,  CGPA

 ");
        } else {
            $query_report = DB::select("

select  pg.PROGRAM_NAME  , se.STUDENT_ID , se.STUDENT_NAME , se.FATHER_NAME, se.REG_NO , se.SCROLL_STATUS
,     (select  to_char(max(entry_date),'dd-MON-RRRR') from  students_exams where student_id = se.student_id ) POSTING_DATE
, ( select cgpa
                from cgpa_students_excluding_f
                where student_id = se.student_id ) CGPA
    from
        students_enrollment_report se
        , main_class_codes mcc
        , programs pg
     where
            se.CLASS_CODE_ID = mcc.CLASS_CODE_ID
    and     mcc.PROGRAM_ID = pg.PROGRAM_ID
    and     (se.FACULTY_ID = '" . $facultyid . "')
and     (se.PROJECT_ID =  '" . $projectid . "')
    and     se.CONVOCATION_ID = '" . $convo_id . "'
    and se.PROGRAM_ID = '" . $programid . "'
order by pg.PROGRAM_NAME  , se.STUDENT_ID , se.STUDENT_NAME , se.FATHER_NAME, se.REG_NO , se.SCROLL_STATUS,  CGPA
 ");
        }

        //        dd($faculties[0]->faculty,$project[0]->project,$program[0]->program_name);
        \Illuminate\Support\Facades\Config::set('tcpdf.page_orientation', 'L');
        PDF::reset();
        //        PDF::SetCreator(PDF_CREATOR);

        //****************SET HEADER***************8**************************

        PDF::setHeaderCallback(function ($pdf) {
            $convo_id = Session::get('convo_id');
            $projectid = Session::get('projectid');
            $facultyid = Session::get('facultyid');
            $programid = Session::get('programid');
            $faculties = DB::select("select faculty_id,faculty from faculties where faculty_id = '" . $facultyid . "' ");
            $project = DB::select("select project_id,project from projects where project_id = '" . $projectid . "' ");
            $program = DB::select("select convocation_year from STUDENT_CONVOCATION where CONVOCATION_ID = '" . $convo_id . "' ");
            $program_id = DB::select("select program_id,program_name from programs where program_id = '" . $programid . "'");
            //            dd($program);
            //            $pdf->SetAutoPageBreak(true, 0);
            //            DB::select("select program_id,program_name from programs where faculty_id = '".$input['faculty_id']."'");

            // Set font
            $pdf->SetFont('helvetica', 'B', 10);
            // Title
            $logo = url("/public/assets/images/favicon.png");
            $pdf->Image($logo, -2, -4, 30, 28, 'PNG', '', 'T', false, 10, '', false, false, 10, false, false, false);
            //            $pdf->Cell(25, 6, 'Something new right here!!!', 0, false, 'C', 0, '', 0, false, false, false);
            PDF::SetFont('helvetica', 'B', 12);
            $pdf->Text(23, 4, "HAMDARD UNIVERSITY");
            //
            // PDF::setCellHeightRatio(0.1);
            $pdf->SetFont('helvetica', 'R', 9);
            if ($project != null) {
                $pdf->Text(23, 9, $project[0]->project);
            }

            $pdf->SetFont('helvetica', 'R', 9);
            if ($faculties != null) {
                $pdf->Text(23, 13, $faculties[0]->faculty);
            }
            $pdf->SetFont('helvetica', 'R', 9);

            if ($program != null) {
                $pdf->Text(23, 17, $program[0]->convocation_year);
            }
            if ($program_id != null) {
                $pdf->Text(23, 21, $program_id[0]->program_name);
            }
            //            PDF::SetFont('helvetica', 'R', 8);
            ////            PDF::Text(120, 1, "HAMDARD UNIVERSITY");

            $pdf->SetY(-500);
            $pdf->SetFont('helvetica', 'I', 8);

            PDF::Cell(517, 1, 'Page ' . $pdf->getAliasNumPage() . '/' . $pdf->getAliasNbPages(), 0, false, 'C', 0, '', 0, false, 'T', 'M');
        });

        PDF::SetAuthor('HAMDARD UNIVERSITY');
        PDF::SetTitle('Convocation Report');
        PDF::SetSubject('Convocation Report');
        PDF::SetKeywords('TCPDF, PDF, example, test, guide');

        // set margins
        PDF::SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);

        // set auto page breaks
        // set image scale factor
        PDF::setImageScale(PDF_IMAGE_SCALE_RATIO);
        // set font
        PDF::AddPage();
        //        PDF::setPrintHeader(true);
        PDF::SetFont('helvetica', 'B', 10);

        // get the current page break margin
        $bMargin = PDF::getBreakMargin();
        $dates = date('Y-m-d', time());
        //        dd(date('Y-m-d', strtotime('+7 days)));
        $auto_page_break = PDF::getAutoPageBreak();
        PDF::SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

        $designation = '';
        $designationN = '';

        $designation = '<table border="1" cellpadding="3">

        <tr style="font-size: 12px;font-weight: bolder;height: 100px;font-style: italic;">
            <td style="font-size: 12px;font-weight: bolder;height: 30px;background-color: #2C3E50;color: white;text-align: center;width: 35px;"><strong>S.No</strong></td>
     <td style="font-size: 12px;font-weight: bolder;height: 30px;background-color: #2C3E50;color: white;text-align: center;width: 59px;"><strong>CMS Id</strong></td>
     <td style="font-size: 12px;font-weight: bolder;height: 30px;background-color: #2C3E50;color: white;text-align: center;width: 100px;"><strong>Enrollment No</strong></td>
      <td style="font-size: 12px;font-weight: bolder;height: 30px;background-color: #2C3E50;color: white;text-align: center;width: 185px;"><strong>Student Name</strong></td>
      <td style="font-size: 12px;font-weight: bolder;height: 30px;background-color: #2C3E50;color: white;text-align: center;width: 185px;"><strong>Father Name</strong></td>

      <td style="font-size: 12px;font-weight: bolder;height: 30px;background-color: #2C3E50;color: white;text-align: center;width: 110px;"><strong>Scroll Status</strong></td>
      <td style="font-size: 12px;font-weight: bolder;height: 30px;background-color: #2C3E50;color: white;text-align: center;width: 60px;"><strong>CGPA</strong></td>

          </tr>';

        $i = 0;
        $test = 0;

        foreach ($query_report as $key => $val) {
            //            $test += $od->amount;
            $designation .= '<tr style="font-size: 10px;padding: 1rem;text-align: center;">

                            <td style="width: 35px;">' . ++$key . '</td>
                            <td style="width: 59px;">' . $val->student_id . '</td>
                            <td style="width: 100px;">' . $val->reg_no . '</td>
                             <td style="width: 185px;">' . $val->student_name . '</td>
                                                                                   <td style="width: 185px;">' . $val->father_name  . '</td>

                                                        <td style="width: 110px;">' . $val->scroll_status . '</td>

                            <td style="width: 60px;">' . $val->cgpa . '</td>
                        </tr>';
            $i++;
        }
        $designation .= '</table>';

        PDF::writeHTMLCell(185, 125, 39, 32, $designation, 0, 0, 0, true, '', true);

        //        ****************************************************************************


        //        ***********************************************************************

        PDF::Output('Convocation Report Position.pdf', 'I');
    }





    public function convo_req_vouchers_show($id,$type)
    {
//        dd($type);
        $id=decrypt($id);
        \Illuminate\Support\Facades\Config::set('tcpdf.page_orientation', 'L');
        $get_student_id=DB::table('student_bank_voucher_detail')->where('voucher_no',$id)->first();
        $student_id=$get_student_id->student_id;
        $student_in = DB::select("select * from students_enrollment_report where student_id = '" . $student_id . "'");
        $userinfo = session()->get('std_info');
        $payment = DB::select("select * from student_bank_voucher_detail where voucher_no ='".$id."'
        and student_id ='" . $student_id . "'");
        //dd($payment[0]->status);
        $voucher_detail_get=DB::table('student_bank_voucher_detail')->where('voucher_no',$id)->get();
        $stamp_bank='';
        $stamp_office='';
        $stamp_student_file='';
        $stamp_student='';
        if($payment[0]->status=='Posted'){
//    $stamp = "http://ums.hamdard.edu.pk/public/paid_stamp.jpg";
            $stamp_bank = "http://ums.hamdard.edu.pk/public/paid_stamp.jpg";
            $stamp_office = "http://ums.hamdard.edu.pk/public/paid_stamp.jpg";
            $stamp_student_file = "http://ums.hamdard.edu.pk/public/paid_stamp.jpg";
            $stamp_student = "http://ums.hamdard.edu.pk/public/paid_stamp.jpg";
        }


        PDF::reset();
        PDF::SetAuthor('HAMDARD UNIVERSITY');
        PDF::SetTitle('Student '.$type.' Voucher');
        PDF::SetSubject('Student '.$type.' Voucher');
        PDF::SetKeywords('TCPDF, PDF, example, test, guide');

        // remove default header/footer
        PDF::setPrintHeader(false);
        PDF::setPrintFooter(false);

        // set default monospaced font
        // PDF::SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

        // set margins
        PDF::SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);
        // set auto page breaks
        PDF::SetAutoPageBreak(FALSE, PDF_MARGIN_BOTTOM);
        // set image scale factor
        PDF::setImageScale(PDF_IMAGE_SCALE_RATIO);
        // set font
        PDF::AddPage();
        PDF::SetFont('helvetica', 'B', 8);
        PDF::Text(55, 2, "Bank Copy");
        $logo = "http://ums.hamdard.edu.pk/public/assets/images/logo-hu-20.jpg";
        PDF::Image($logo, -1, 0, 22, 22, 'JPG', '', 'T', false, 0, '', false, false, 0, false, false, false);
        PDF::Image($stamp_bank, 20, 90, 40, 40, 'JPG', '', 'T', false, 0, '', false, false, 0, false, false, false);
        PDF::Image($stamp_office, 90, 90, 40, 40, 'JPG', '', 'T', false, 0, '', false, false, 0, false, false, false);
        PDF::Image($stamp_student_file, 170, 90, 40, 40, 'JPG', '', 'T', false, 0, '', false, false, 0, false, false, false);
        PDF::Image($stamp_student, 240, 90, 40, 40, 'JPG', '', 'T', false, 0, '', false, false, 0, false, false, false);

        // get the current page break margin
        $bMargin = PDF::getBreakMargin();
        $dates = date('Y-m-d', time());
        $auto_page_break = PDF::getAutoPageBreak();

        PDF::SetAutoPageBreak(false, 0);
        PDF::SetAutoPageBreak($auto_page_break, $bMargin);
        PDF::setPageMark();

        PDF::SetFont('helvetica', 'B', 9.5);
        PDF::Text(244, 9, "HAMDARD  UNIVERSITY");
        PDF::SetFont('helvetica', '', 7.5);
        PDF::Text(244, 13, "IN PURSUIT OF EXCELLENCE");
        PDF::Text(244, 17, '' . $student_in[0]->project_short_name .' ('. $student_in[0]->faculty_short_name . ') - FV');
        PDF::SetFont('helvetica', 'B', 9.5);
        PDF::Text(18, 9, "HAMDARD  UNIVERSITY");
        PDF::SetFont('helvetica', '', 7.5);
        PDF::Text(18, 13, "IN PURSUIT OF EXCELLENCE");
        PDF::Text(18, 17, '' . $student_in[0]->project_short_name .' ('. $student_in[0]->faculty_short_name . ') - FV');
        PDF::SetFont('helvetica', 'B', 9.5);
        PDF::Text(93, 9, "HAMDARD  UNIVERSITY");
        PDF::SetFont('helvetica', '', 7.5);
        PDF::Text(93, 13, "IN PURSUIT OF EXCELLENCE");
        PDF::Text(93, 17, '' . $student_in[0]->project_short_name .' ('. $student_in[0]->faculty_short_name . ') - FV');
        PDF::SetFont('helvetica', 'B', 9.5);
        PDF::Text(168, 9, "HAMDARD  UNIVERSITY");
        PDF::SetFont('helvetica', '', 7.5);
        PDF::Text(168, 13, "IN PURSUIT OF EXCELLENCE");
        PDF::Text(168, 17, '' . $student_in[0]->project_short_name .' ('. $student_in[0]->faculty_short_name . ') - FV');

        PDF::SetFont('helvetica', 'R', 8);
        PDF::Text(1, 24, "Acc# : ");
        PDF::Text(1, 33, "PV No : ");

        PDF::Text(20, 40, "Issued Date : " . date('d-M-Y', strtotime($payment[0]->issue_date)));
        PDF::Text(20, 44, "Due Date     : " . date('d-M-Y', strtotime($payment[0]->due_date)));

        if(isset($payment[0]->bank_id))
        {
            $get_acc_no=DB::table('detail_chart_of_accounts')->where('detail_account_id',$payment[0]->bank_id)->first();
            if ($get_acc_no) {
                $acc_no=$get_acc_no->account_no;
                $branch_name=$get_acc_no->branch_name;
            } else {
                $acc_no="";
                $branch_name="";
            }
        }

        PDF::SetFont('helvetica', 'B', 8);
        PDF::Text(18, 24, '' .$acc_no);
        PDF::Text(18, 28, '' .$branch_name);
        PDF::Text(18, 33, '' . $payment[0]->voucher_no);
        PDF::SetFont('helvetica', 'R', 8);
        PDF::Text(1, 50, "Payment Method:");
        PDF::Text(25, 50, '' . $payment[0]->payment_method);

        if ($payment[0]->general_remarks != null) {
            PDF::Text(1, 55, "General");
            PDF::Text(1, 58, "Remarks:  ");
            // Trial
            $x = 18;
            $y = 55;
            $maxWidth = 24;
            $maxHeight = 3;
            // Get the original text
            $text = $payment[0]->general_remarks;
            // Perform word wrapping
            $wrappedText = wordwrap($text, $maxWidth, "\n", true);
            // Split the wrapped text into an array of lines
            $lines = explode("\n", $wrappedText);
            // Output each line using Text() method with adjusted position
            foreach ($lines as $index => $line) {
                $lineY = $y + ($index * $maxHeight);
                PDF::Text($x, $lineY, $line);
            }
            // Trial
        }

        PDF::SetFont('helvetica', 'R', 8);
        PDF::Text(1, 75, "Batch : ");
        PDF::Text(1, 80, "Std-ID  : ");
        PDF::Text(1, 85, "Name  : ");

        PDF::Text(18, 75, '' . $student_in[0]->class_code);
        PDF::Text(18, 80, '' . $student_in[0]->student_id);
        PDF::Text(18, 85, '' . $student_in[0]->student_name);

        $designation = '';
        $designationN = '';

        $designation = '<table border="1" cellpadding="3">

        <tr style="font-size: 12px;background-color: #ECEFF1;">
         <td style="border: 1px solid black;width:205px;"><strong>Description</strong></td>
         <td style="border: 1px solid black;width:52px;"><strong>Amount</strong></td>
        </tr>';

        $i = 0;
        $test = 0;
        foreach ($voucher_detail_get as $od) {
            if (isset($od->detail_account_id)) {
                $get_acc_title=DB::table('detail_chart_of_accounts')->where('detail_account_id',$od->detail_account_id)->first();
                $acc_title=$get_acc_title->detail_account_title;
            } else {
                $acc_title="";
            }

            $designation .= '<tr style="font-size: 10px;" >
            <td >' . $acc_title . '</td>
            <td>' . number_format($od->amount) . '</td>
            </tr>';
            $test += $od->amount;
            $i++;
        }
        $amountInWords = ucwords((new NumberFormatter('en_IN', NumberFormatter::SPELLOUT))->format($test));
        // dd($amountInWords);
        $designation .= "<tr><th style='font-weight:bold;font-size:8px' colspan='8' align='center'><b>Total Amount</b></th>
<th style='font-weight:bold;font-size:8px' colspan='' align='center'><b>".number_format($test)."</b></th></tr>";
        $designation .= '<tr >
<th style="font-weight:bold;font-size:9px;border-left: 1px solid black;border-bottom: 1px solid black;width: 100px;" align="center " > <b>Amount In Words</b> </th><th style="font-weight:bold;font-size:9px;border-right: 1px solid black;border-bottom: 1px solid black;width: 157px;" align="right">'.$amountInWords.'</th></tr>';
        $designation .= '</table>';
        PDF::writeHTMLCell(75, 75, 1, 90, $designation, 0, 0, 0, true, '', true);
        PDF::SetFont('helvetica', 'R', 8);
        $style7 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
        PDF::line(5, 194, 28, 194, $style7);
        $style8 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
        PDF::line(70, 194, 46, 194, $style8);
        PDF::SetFont('helvetica', 'B', 8);
        PDF::Text(5, 195, "Cashier's  Sign  ");
        PDF::Text(45, 195, "Depositor's  Sign ");
        PDF::SetFont('helvetica', 'R', 8);
        PDF::Text(5, 200, '' . "By  " . $student_in[0]->student_name);

        $style7 = array('width' => 0.2, 'cap' => 'round','dash' => '2,2,2,2','phase' => 0, 'color' => array(0,0,0));
        PDF::line(75.5, 0, 95, 100004, $style7);

        //Close and output PDF document

        // ***************************************************************
        PDF::SetFont('helvetica', 'B', 8);
        PDF::Text(130, 2, "Office Copy");
        $logo = "http://ums.hamdard.edu.pk/public/assets/images/logo-hu-20.jpg";
        PDF::Image($logo, 72, 0, 22, 22, 'JPG', '', 'T', false, 0, '', false, false, 0, false, false, false);
        // get the current page break margin
        $bMargin = PDF::getBreakMargin();
        $auto_page_break = PDF::getAutoPageBreak();
        PDF::SetAutoPageBreak(false, 0);
        PDF::SetAutoPageBreak($auto_page_break, $bMargin);
        PDF::setPageMark();
        PDF::SetFont('helvetica', 'B', 8);
        PDF::SetFont('helvetica', '', 8);
        PDF::SetFont('helvetica', 'R', 8);
        PDF::Text(76, 24, "Acc# : ");
        PDF::Text(76, 33, "PV No : ");

        PDF::SetFont('helvetica', 'R', 8);
        PDF::Text(98, 40, "Issued Date : " . date('d-M-Y',strtotime($payment[0]->issue_date)));
        PDF::Text(98, 44, "Due Date     : " . date('d-M-Y', strtotime($payment[0]->due_date)));
        PDF::SetFont('helvetica', 'B', 8);
        PDF::Text(95, 24, '' .$acc_no);
        PDF::Text(95, 28, '' .$branch_name);
        PDF::Text(95, 33, '' . $payment[0]->voucher_no);
        PDF::SetFont('helvetica', 'R', 8);
        PDF::SetFont('helvetica', 'R', 8);
//        *****************Payment Method*******************************************
        PDF::SetFont('helvetica', 'R', 8);
        PDF::Text(76, 50, "Payment Method:");
        PDF::Text(99, 50, '' . $payment[0]->payment_method);

        if ($payment[0]->general_remarks != null) {
            PDF::Text(76, 55, "General");
            PDF::Text(76, 58, "Remarks: ");
            // Trial
            $x = 93;
            $y = 55;
            $maxWidth = 24;
            $maxHeight = 3;
            // Get the original text
            $text = $payment[0]->general_remarks;
            // Perform word wrapping
            $wrappedText = wordwrap($text, $maxWidth, "\n", true);
            // Split the wrapped text into an array of lines
            $lines = explode("\n", $wrappedText);
            // Output each line using Text() method with adjusted position
            foreach ($lines as $index => $line) {
                $lineY = $y + ($index * $maxHeight);
                PDF::Text($x, $lineY, $line);
            }
            // Trial
        }
//        *************************************************
        PDF::SetFont('helvetica', 'R', 8);
        PDF::Text(76, 75, "Batch  : ");
        PDF::Text(76, 80, "Std-ID  : ");
        PDF::Text(76, 85, "Name  : ");
        PDF::SetFont('helvetica', 'R', 8);
        PDF::Text(93, 75, '' . $student_in[0]->class_code);
        PDF::Text(93, 80, '' . $student_in[0]->student_id);
        PDF::Text(93, 85, '' . $student_in[0]->student_name);
        $designation = '';
        $designationN = '';
        $designation = '<table border="1" cellpadding="3">
    <tr style="font-size: 12px;background-color: #ECEFF1;">
    <td style="border: 1px solid black;width:205px;"><strong>Description</strong></td>
    <td style="border: 1px solid black;width:52px;"><strong>Amount</strong></td>
    </tr>';
        $i = 0;
        $test2 = 0;
        foreach ($voucher_detail_get as $od) {
            if (isset($od->detail_account_id)) {
                $get_acc_title=DB::table('detail_chart_of_accounts')->where('detail_account_id',$od->detail_account_id)->first();
                $acc_title=$get_acc_title->detail_account_title;
            } else {
                $acc_title="";
            }
            $test2 += $od->amount;
            $designation .= '<tr style="font-size: 10px;" >
            <td >' . $acc_title . '</td>
            <td>' . number_format($od->amount) . '</td>
                        </tr>';
            $i++;
        }
        $designation .= "<tr><th style='font-weight:bold;font-size:8px' colspan='8' align='center'><b>Total Amount</b></th>
<th style='font-weight:bold;font-size:8px' colspan='8' align='center'><b>".number_format($test2)."</b></th></tr>";
        $designation .= '<tr >
<th style="font-weight:bold;font-size:9px;border-left: 1px solid black;border-bottom: 1px solid black;width: 100px;" align="center " > <b>Amount In Words</b> </th><th style="font-weight:bold;font-size:9px;border-right: 1px solid black;border-bottom: 1px solid black;width: 157px;" align="right">'.$amountInWords.'</th></tr>';
        $designation .= '</table>';
        PDF::writeHTMLCell(75, 75, 76, 90, $designation, 0, 0, 0, true, '', true);

        PDF::SetFont('helvetica', 'R', 8);
        $style9 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
        PDF::line(77, 194, 106, 194, $style9);
        $style10 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
        PDF::line(120, 194, 145, 194, $style10);

        PDF::SetFont('helvetica', 'B', 8);
        PDF::Text(76, 195, "Cashier's  Sign  ");

        PDF::SetFont('helvetica', 'B', 8);
        PDF::Text(120, 195, "Depositor's  Sign ");
//
        PDF::SetFont('helvetica', 'R', 8);
        PDF::Text(76, 200, '' . "By  " . $student_in[0]->student_name);

        $style7 =array('width' => 0.2, 'cap' => 'round','dash' => '2,2,2,2','phase' => 0, 'color' => array(0,0,0));
        PDF::line(150.5, 0, 150, 9000, $style7);
        // ***************************************************************
        // ***************************************************************
        PDF::SetFont('helvetica', 'B', 8);
        PDF::Text(205, 2, "Student File ");
        $logo = "http://ums.hamdard.edu.pk/public/assets/images/logo-hu-20.jpg";
        PDF::Image($logo, 147, 0, 22, 22, 'JPG', '', 'T', false, 0, '', false, false, 0, false, false, false);
        // get the current page break margin
        $bMargin = PDF::getBreakMargin();

        $auto_page_break = PDF::getAutoPageBreak();

        PDF::SetAutoPageBreak(false, 0);
        PDF::SetAutoPageBreak($auto_page_break, $bMargin);
        PDF::setPageMark();
        PDF::SetFont('helvetica', 'B', 8);
        PDF::SetFont('helvetica', '', 8);
        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(151, 24, "Acc# : ");
        PDF::Text(151, 33, "PV No : ");
//        ********************************************************************

        PDF::SetFont('helvetica', 'R', 8);
        PDF::Text(178, 40, "Issued Date : " . date('d-M-Y', strtotime($payment[0]->issue_date)));
        PDF::Text(178, 44, "Due Date     : " . date('d-M-Y', strtotime($payment[0]->due_date)));
        PDF::SetFont('helvetica', 'B', 8);
        PDF::Text(175, 24, '' .$acc_no);
        PDF::Text(175, 28, '' .$branch_name);
        PDF::Text(175, 33, '' . $payment[0]->voucher_no);


        PDF::SetFont('helvetica', 'R', 8);
        PDF::SetFont('helvetica', 'R', 8);
        PDF::Text(151, 50, "Payment Method: ");
        PDF::Text(174, 50, '' . $payment[0]->payment_method);

        if ($payment[0]->general_remarks != null) {
            PDF::Text(151, 55, "General");
            PDF::Text(151, 58, "Remarks:  ");
            // Trial
            $x = 166;
            $y = 55;
            $maxWidth = 24;
            $maxHeight = 3;
            // Get the original text
            $text = $payment[0]->general_remarks;
            // Perform word wrapping
            $wrappedText = wordwrap($text, $maxWidth, "\n", true);
            // Split the wrapped text into an array of lines
            $lines = explode("\n", $wrappedText);
            // Output each line using Text() method with adjusted position
            foreach ($lines as $index => $line) {
                $lineY = $y + ($index * $maxHeight);
                PDF::Text($x, $lineY, $line);
            }
            // Trial
        }
        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(151, 75, "Batch  : ");
        PDF::Text(151, 80, "Std-ID  : ");
        PDF::Text(151, 85, "Name  : ");

        PDF::SetFont('helvetica', 'R', 8);
        PDF::Text(166, 75, '' . $student_in[0]->class_code);
        PDF::Text(166, 80, '' . $student_in[0]->student_id);
        PDF::Text(166, 85, '' . $student_in[0]->student_name);
//        *********************************************************
        $designation = '';
        $designationN = '';

        $designation = '<table border="1" cellpadding="3">

    <tr style="font-size: 12px;background-color: #ECEFF1;">
    <td style="border: 1px solid black;width:205px;"><strong>Description</strong></td>
    <td style="border: 1px solid black;width:52px;"><strong>Amount</strong></td>

    </tr>';
        $i = 0;
        $test2 = 0;
        foreach ($voucher_detail_get as $od) {
            if (isset($od->detail_account_id)) {
                $get_acc_title=DB::table('detail_chart_of_accounts')->where('detail_account_id',$od->detail_account_id)->first();
                $acc_title=$get_acc_title->detail_account_title;
            } else {
                $acc_title="";
            }
            $test2 += $od->amount;
            $designation .= '<tr style="font-size: 10px;" >
            <td >' . $acc_title . '</td>
            <td>' . number_format($od->amount) . '</td>
                        </tr>';
            $i++;
        }
        $designation .= "<tr><th style='font-weight:bold;font-size:8px' colspan='8' align='center'><b>Total Amount</b></th>
<th style='font-weight:bold;font-size:8px' colspan='8' align='center'><b>".number_format($test2)."</b></th></tr>";
        $designation .= '<tr >
<th style="font-weight:bold;font-size:9px;border-left: 1px solid black;border-bottom: 1px solid black;width: 100px;" align="center " > <b>Amount In Words</b> </th><th style="font-weight:bold;font-size:9px;border-right: 1px solid black;border-bottom: 1px solid black;width: 157px;" align="right">'.$amountInWords.'</th></tr>';
        $designation .= '</table>';
        PDF::writeHTMLCell(75, 75, 150.5, 90, $designation, 0, 0, 0, true, '', true);
        PDF::SetFont('helvetica','R', 8);
        $style22 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0,0,0));
        PDF::line(153,194,182,194,$style22);
        $style27 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0,0,0));
        PDF::line(225,194,192,194,$style27);
        PDF::SetFont('helvetica','B', 8);
        PDF::Text(151, 195, "Cashier's  Sign  ");
        PDF::SetFont('helvetica','B', 8);
        PDF::Text(192, 195, "Depositor's  Sign ");
        PDF::SetFont('helvetica','R', 8);
        PDF::Text(151, 200,''. "By  ".$student_in[0]->student_name);
        $style7 = array('width' => 0.1, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0,0,0));
        PDF::SetFont('helvetica','B', 8);

        PDF::Text(272, 2, "Student Copy");
        $logo= "http://ums.hamdard.edu.pk/public/assets/images/logo-hu-20.jpg";
        PDF::Image($logo, 223, 0, 22, 22, 'JPG', '', 'T', false, 0, '', false, false, 0, false, false, false);
        // get the current page break margin
        $bMargin = PDF::getBreakMargin();
        $auto_page_break = PDF::getAutoPageBreak();
        PDF::SetAutoPageBreak(false, 0);
        PDF::SetAutoPageBreak($auto_page_break, $bMargin);
        PDF::setPageMark();
        PDF::SetFont('helvetica', 'B', 8);
        PDF::SetFont('helvetica', '', 8);
        PDF::SetFont('helvetica','R', 8);
        PDF::Text(226, 24, "Acc# : ");
        PDF::Text(226, 33, "PV No : ");
        PDF::SetFont('helvetica','R', 8);
        PDF::Text(241, 40, "Issued Date : ". date('d-M-Y', strtotime($payment[0]->issue_date)));
        PDF::Text(241, 44, "Due Date     : ". date('d-M-Y', strtotime($payment[0]->due_date)));
        PDF::SetFont('helvetica','B', 8);
        PDF::Text(241, 24, '' .$acc_no);
        PDF::Text(241, 28, '' .$branch_name);
        PDF::Text(241, 33, '' . $payment[0]->voucher_no);
        PDF::SetFont('helvetica','R', 8);

//        *****************Payment Method*******************************************
        PDF::SetFont('helvetica','R', 8);
        PDF::Text(226, 50, "Payment Method: ");
        PDF::Text(249, 50, ''.$payment[0]->payment_method);

        if ($payment[0]->general_remarks != null){
            PDF::Text(226, 55, "General");
            PDF::Text(226, 58, "Remarks:  ");
            // Trial
            $x = 242;
            $y = 55;
            $maxWidth = 24;
            $maxHeight = 3;
            // Get the original text
            $text = $payment[0]->general_remarks;
            // Perform word wrapping
            $wrappedText = wordwrap($text, $maxWidth, "\n", true);
            // Split the wrapped text into an array of lines
            $lines = explode("\n", $wrappedText);
            // Output each line using Text() method with adjusted position
            foreach ($lines as $index => $line) {
                $lineY = $y + ($index * $maxHeight);
                PDF::Text($x, $lineY, $line);
            }
            // Trial
        }
        PDF::SetFont('helvetica','R', 8);
        PDF::Text(226, 75, "Batch : ");
        PDF::Text(226, 80, "Std-ID  : ");
        PDF::Text(226, 85, "Name  : ");

        PDF::SetFont('helvetica','R', 8);
        PDF::Text(242, 75,''.$student_in[0]->class_code);
        PDF::Text(242, 80,''.$student_in[0]->student_id);
        PDF::Text(242, 85,''.$student_in[0]->student_name);

        $designation = '';
        $designationN = '';
        $designation ='<table border="1" cellpadding="3">
    <tr style="font-size: 12px;background-color: #ECEFF1;">
    <td style="border: 1px solid black;width:195px;" ><strong>Description</strong></td>
    <td style="border: 1px solid black;width:52px;" ><strong>Amount</strong></td>
    </tr>';

        $i = 0;
        $test4=0;
        foreach ($voucher_detail_get as $od) {
            if (isset($od->detail_account_id)) {
                $get_acc_title=DB::table('detail_chart_of_accounts')->where('detail_account_id',$od->detail_account_id)->first();
                $acc_title=$get_acc_title->detail_account_title;
            } else {
                $acc_title="";
            }

            $test4 += $od->amount;
            $designation .= '<tr style="font-size: 10px;">
        <td >' . $acc_title . '</td>
        <td>' . number_format($od->amount) . '</td>
                        </tr>';
            $i++;
        }

        $designation .= "<tr><th style='font-weight:bold;font-size:8px' colspan='8' align='center'><b>Total Amount</b></th>
<th style='font-weight:bold;font-size:8px' colspan='8' align='center'><b>".number_format($test4)."</b></th></tr>";
        $designation .= '<tr>
<th style="font-weight:bold;font-size:9px;border-left: 1px solid black;border-bottom: 1px solid black;width: 100px;" align="center " > <b>Amount In Words</b> </th><th style="font-weight:bold;font-size:9px;border-right: 1px solid black;border-bottom: 1px solid black;width: 152px;" align="right">'.$amountInWords.'</th></tr>';
        $designation .= '</table>';
        PDF::writeHTMLCell(75, 75, 225, 90, $designation, 0, 0, 0, true, '', true);
        PDF::SetFont('helvetica','R', 8);
        $style28 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0,0,0));
        PDF::line(226,194,255,194,$style28);
        $style16 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0,0,0));
        PDF::line(264,194,295,194,$style16);
        PDF::SetFont('helvetica','B', 8);
        PDF::Text(226, 195, "Cashier's  Sign  ");
        PDF::SetFont('helvetica','B', 8);
        PDF::Text(264, 195, "Depositor's  Sign ");
        PDF::SetFont('helvetica','R', 8);
        PDF::Text(226, 200,''. "By  ".$student_in[0]->student_name);
        $style7 = array('width' => 0.2, 'cap' => 'round','dash' => '2,2,2,2','phase' => 0, 'color' => array(0,0,0));
        PDF::line(225,0,225,15000,$style7);
        PDF::Output('Student Fee Voucher.pdf', 'I');

    }



    public function successPage(){
        $OrderId=$_GET['OrderId'];
        //dd($OrderId);

        $voucherNo =$OrderId;
        //dd($voucherNo);
        $pendingVoucherDetails = DB::table('student_bank_voucher_detail')

            ->select('project_id', 'student_id', 'bank_id', 'ledger_type', 'general_remarks')

            ->where('voucher_no', $voucherNo)

            ->where('status', 'Pending')

            ->distinct()

            ->first();



        $check_Voucherposted = DB::table('transactions')->where('issued_voucher_no', $voucherNo)->first();

        // dd($pendingVoucherDetails,$check_Voucherposted,$request);



        if (!$pendingVoucherDetails) {

            // Handle the case when the pending voucher details are not found

            return back()->with('error','Pending voucher not found.');

        }elseif (isset($check_Voucherposted)) {

            return back()->with('error','Voucher Already Posted.');

        }else {

            $vProjectId = $pendingVoucherDetails->project_id;

            $vStudentId = $pendingVoucherDetails->student_id;

//        $vBankId = $pendingVoucherDetails->bank_id;
            $vBankId = 210;

            $vLedgerType = $pendingVoucherDetails->ledger_type;

            $vGeneralRemarks = $pendingVoucherDetails->general_remarks;



            // Posting the voucher

            $vTransactionId = DB::table('transactions')->max('transaction_id') + 1;

            //  $request->merge(['p3190_v_transaction_id' => $vTransactionId]);



            if (!is_null($vStudentId)) {

                $vClassCodeId = DB::table('students_enrollment')

                    ->where('student_id', $vStudentId)

                    ->value('class_code_id');



                $vSemId = DB::table('main_class_codes')

                    ->where('class_code_id', $vClassCodeId)

                    ->value('semester_id');

            }



            $vNarration = 'Received Issued Voucher No ' . $voucherNo . ' ' . $vGeneralRemarks;

            $currentDate = date('Y-m-d');

            $previousDate = date('Y-m-d', strtotime($currentDate . ' -1 day'));

            // Inserting into transactions table

            DB::table('transactions')->insert([

                'project_id' => $vProjectId,

                'transaction_id' => $vTransactionId,

                'transaction_date' => $previousDate,

                'voucher_type' => 'BR',

                'entry_user' => '1005211',

                'entry_time' => date('h:i'),

                'transaction_narration' => $vNarration,

                'student_id' => $vStudentId,

                'ledger_type' => $vLedgerType,

                'entry_date' => date('Y-m-d'),

                'issued_voucher_no' => $voucherNo

            ]);



            // Inserting into transactions_detail for credit entries

            $creditEntries = DB::table('student_bank_voucher_detail')

                ->select('sno', DB::raw($vTransactionId . ' as transaction_id'), 'student_id', DB::raw($vSemId . ' as semester_id'), DB::raw('NULL as emp_id'), DB::raw("'" . $vNarration . "' as detail_narration"), 'detail_account_id', 'amount as cr')

                ->where('voucher_no', $voucherNo)

                ->where('amount', '>', 0)

                ->get();



            if ($creditEntries->isNotEmpty()) {

                foreach ($creditEntries as $creditEntry) {

                    DB::table('transactions_detail')->insert([

                        'sno' => $creditEntry->sno,

                        'transaction_id' => $creditEntry->transaction_id,

                        'student_id' => $creditEntry->student_id,

                        'semester_id' => $creditEntry->semester_id,

                        'emp_id' => null,

                        'detail_narration' => $creditEntry->detail_narration,

                        'detail_account_id' => $creditEntry->detail_account_id,

                        'cr' => $creditEntry->cr

                    ]);

                }

            }



            $vSno = DB::table('student_bank_voucher_detail')

                    ->where('voucher_no', $voucherNo)

                    ->where('amount', '>', 0)

                    ->max('sno') + 1;



            $debitEntries = DB::table('student_bank_voucher_detail')

                ->select(DB::raw($vSno . ' as sno'), DB::raw($vTransactionId . ' as transaction_id'), DB::raw("'" . $vNarration . "' as detail_narration"), DB::raw("'" . $vBankId . "' as detail_account_id"), DB::raw('SUM(amount) as dr'))

                ->where('voucher_no', $voucherNo)

                ->where('amount', '>', 0)

                ->get();



            if ($debitEntries->isNotEmpty()) {

                foreach ($debitEntries as $debitEntry) {

                    DB::table('transactions_detail')->insert([

                        'sno' => $debitEntry->sno,

                        'transaction_id' => $debitEntry->transaction_id,

                        'detail_narration' => $debitEntry->detail_narration,

                        'detail_account_id' => $debitEntry->detail_account_id,

                        'dr' => $debitEntry->dr

                    ]);

                }

            }

            // Update the student voucher entry status to 'Posted'

            DB::table('student_bank_voucher_detail')

                ->where('voucher_no', $voucherNo)

                ->update(['status' => 'Posted']);


//        session()->flash('success','Voucher posted successfully.');

        }



        return view("convocation.success_page");
    }



    public function convoStatisticsCMS(){

        return view("convocation.convo_statistics_cms");
    }

}

