<?php

namespace App\Http\Controllers;

use App\Http\Requests\loginPost;
use App\Models\ActivityPortalLog;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Validator;
use Session;


class UsersController extends Controller
{
    public function login(Request $request)
    {
        if (\Illuminate\Support\Facades\Session::has('userinfo')) {

            return redirect('/dashboard');
        }
        return view("login.login");
    }


    public function attemptLogin(loginPost $request)
    {
        $input = $request->only('emp_id', 'password');

        $user = $input['emp_id'];
        $pass = md5($input['password']);
        // dd($pass);
        //$remember = $input['remember'];
        //        dd($input);
        //        $userdata = DB::select("select * from employees a where a.emp_id='".$user."' and ( a.web_password = '".$pass. "' OR a.master_password = '".$pass. "' ) and a.web_access ='Y' and a.emp_status = 'Active' ");
        $userdata = DB::select("select * from employees a where a.emp_id='".$user."' and ( a.web_password = '".$pass. "' OR a.master_password = '".$pass. "' ) and a.web_access ='Y' ");
        //        var_dump($userdata);
        //        dd($userdata);

        //$userdata = DB::select("select * from employees a where a.emp_id='" . $user . "' and (a.web_password = '" . $pass . "') and a.web_access ='Y' and a.emp_status = 'Active' ");


        if (isset($userdata) && is_array($userdata) && count($userdata) > 0) {

            $user_id = $userdata[0]->emp_id;
            Auth::loginUsingId($userdata[0]->emp_id, TRUE); //force auth session
            //Auth::login($userdata[0], $remember);
            $user_profile_session = DB::select("select emp.emp_id,emp.project_id,emp.emp_name,emp.father_name,emp.appointment_date,emp.gross_salary,
            emp.account_no,emp.payment_mode,emp.grade,emp.house_phone_no,emp.office_phone_no,emp.cell_no,emp.nic,emp.machine_id,emp.permanent_address,
            emp.current_address,emp.dob,emp.gender,emp.religion,emp.marital_status,emp.emp_status,emp.admin_user,emp.probation_date,emp.nic_expiry_date,
            emp.institute,emp.initial_joining_date,emp.profile_status,emp.official_email,emp.personal_email,emp.payscale,emp.type,emp.category,emp.hod,
            emp.report_to,emp.confirmation_date,emp.department_id, emp.appointment_nature_id, emp.faculty_id,
            dept.department_name,desig.designation,
            nat.appointment_nature_id, nat.appointment_nature,p.project,f.faculty,emp.role_id,f.faculty_short_name
            from employees emp,departments dept,emp_designation desig, appointment_nature nat,projects p,faculties f
            where
            dept.department_id=emp.department_id
            and desig.designation_id=emp.designation_id
            and emp.appointment_nature_id=nat.appointment_nature_id
              and emp.project_id=p.project_id
              and emp.faculty_id=f.faculty_id
            and emp.emp_id='" . $user_id . "' ");
            //$userdata = DB::select("select * from employees a where a.emp_id='".$user_id."'");
            //$userdata= DB::table('employees')->select('*')->where(['emp_id'=>$user_id])->first();
            //dd($user_profile_session);
            if (count($user_profile_session) <= 0) {

                return redirect()->route('login')->withErrors(['message' => 'Employee Status Not Working!']);
            }

            $log_user = ActivityPortalLog::create(
                [
                    'emp_id' => $user_id,
                    'emp_name' => $user_profile_session[0]->emp_name,
                    'department' => $user_profile_session[0]->department_name,
                    'designation' => $user_profile_session[0]->designation,
                ]
            );

            $ishod = DB::table('leave_hierarchy')->where('level_id', '=', $user_id)->count();

            $report_to = DB::table('employees')->select('emp_name', 'emp_id', 'designation_id', 'department_id', 'report_to')
                ->where('report_to', '=', $user_id)
                ->count();

            $request->session()->put(['report_to' => $report_to]);

            $request->session()->put(['ishod' => $ishod]);

            $request->session()->put(['userinfo' => $user_profile_session[0]]);

            //dd($user_profile_session);

            //            if($user_profile_session[0]->designation=='Vice Chancellor' || $user_profile_session[0]->   designation=='Managing Trustee' ){
            //
            //                $request->session()->put(['super_admin'=> $user_profile_session]);
            //
            //                return redirect()->route('super-admin-dashboard');
            //            }
            return redirect()->route('dashboard');
        } else {
            return redirect()->route('login')->withErrors(['message' => 'Invalid credentials!']);
        }
    }


    public function getEmployeeByDept(Request $request)
    {
        $employes   = Employee::where('EMP_STATUS', 'Active');
        if ($request->has('department_id')) {
            $post = $request->all();
            $depatment_id = $post['department_id'];
            $employes->where('department_id', $depatment_id);
        }

        $employes   = $employes->get();
        $html = '<option value="">&nbsp;</option>';
        $arrPartners = array();

        foreach ($employes as $employe) {
            $html .= '<option value="' . $employe->emp_id . '">' . $employe->emp_name . ' -- ' . $employe->emp_id . '</option>';

            /*if($employe->emp_id == $employe_id) {
                $html .= '<option value="'.$employe->emp_id .'" selected="true">'.$employe->emp_name .'</option>';

            } else {
                $html .= '<option value="'.$employe['partner_id'].'">'.$employe['name'].'</option>';
            }*/
            $arrPartners[$employe->emp_id] = $employe;
        }
        $json = array(
            'success' => true,
            'html' => $html,
            'partners' => $arrPartners
        );
        echo json_encode($json);
        exit;
    }


    public function getEmployee(Request $request)
    {
        $emp_id =   $request->emp_id;
        $employee   = Employee::where('emp_id', $emp_id)->with('department', 'designation')->first();

        $json = array(
            'success' => true,
            'data' => $employee,
        );
        echo json_encode($json);
        exit;
    }


    public function resetPassword()
    {
        return view('reset_pass.reset_password');
    }
    public function resetPasswordPost(Request $request)
    {
        // Validation
        $validator = Validator::make(
            $request->all(),
            [
                'emp_id' => 'required',
            ],
            [
                'emp_id.required' => 'This Field is Required'
            ]
        );

        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $emp_id = $request->emp_id;

        // Validation For Student Phone Start
        $check_std_phone = DB::table('employees')->select('cell_no')->where('emp_id', $emp_id)->first();

        if (!isset($check_std_phone->cell_no)) {
            return back()->with('error', 'Sorry, your cell number is not available in our system. Please contact HR to update your cell number and reset your password.');
        }

        $pattern = '/^(\+92|92|0)(3\d{2}|4\d{1}|5\d{1}|6\d{1}|7\d{1}|8\d{1})\d{7}$/';
        if (!preg_match($pattern, $check_std_phone->cell_no)) {
            // The phone number is not valid
            return back()->with('error', 'Sorry, your cell number is not correct in our system. Please contact HR to update your cell number and reset your password.');
        }

        // Validation For Student Phone END

        $otp_num = rand(1000, 9999);
        $message2 = "Your OTP is ";

        //        dd($message);

        //        $curl = curl_init();
        //
        //        curl_setopt_array($curl, array(
        //            CURLOPT_URL => 'https://cbs.zong.com.pk/reachrestapi/home/SendQuickSMS',
        //            CURLOPT_RETURNTRANSFER => true,
        //            CURLOPT_ENCODING => '',
        //            CURLOPT_MAXREDIRS => 10,
        //            CURLOPT_TIMEOUT => 0,
        //            CURLOPT_FOLLOWLOCATION => true,
        //            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        //            CURLOPT_CUSTOMREQUEST => 'POST',
        //            CURLOPT_POSTFIELDS =>'{
        //   "loginId": "923192124102",
        //   "loginPassword": "abcD1234%%zz",
        //   "Destination": "923168621957",
        //   "Mask": "HU AI Lab",
        //   "Message": "'.$message2.' '.$otp_num.'",
        //   "UniCode": "0",
        //   "ShortCodePrefered": "n"
        //}',
        //            CURLOPT_HTTPHEADER => array(
        //                'Content-Type: application/json',
        //                'Cookie: BIGipServer~Project_6464807550b74e93989844d13ed8caaa~CBS-443=rd6o00000000000000000000ffffac15a663o443; TS01fbfa4b=01f7c6c54d9d83a3630b925d202ec3b3d63a3b7d3c8b6b627609166b5544add8de5762a19485a9370b4238267892f948ccef55884993e78ad8abc56a6684061f3ecb145e67'
        //            ),
        //        ));
        //
        //        $response = curl_exec($curl);
        //
        //        curl_close($curl);
        //        echo $response;
        //
        //
        //        exit;
        //dd($message);
        $cell = preg_replace('/^0/', '92', $check_std_phone->cell_no);
        //        dd($cell);
        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://cbs.zong.com.pk/reachrestapi/home/SendQuickSMS',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => '{
               "loginId": "923192124102",
               "loginPassword": "abcD1234%%zz",
               "Destination": "92363004612",
               "Mask": "HU AI Lab",
               "Message": "' . $message2 . ' ' . $otp_num . '",
               "UniCode": "0",
               "ShortCodePrefered": "n"
            }',
            CURLOPT_HTTPHEADER => array(
                'Content-Type: application/json',
                'Cookie: BIGipServer~Project_6464807550b74e93989844d13ed8caaa~CBS-443=rd6o00000000000000000000ffffac15a663o443; TS01fbfa4b=01f7c6c54daa34ddae4c7ce5ff6ce2f50e5c61656d33499567bebfc94b7c276f308e9d80f5303f2bbe34510ad864562200f9e36c986a393dcee9679fbc631bd8feebb5d8b3'
            ),
        ));

        $response = curl_exec($curl);

        curl_close($curl);

        // echo $response;
        //dd($response);

        // OTP CODE END

        return redirect('reset/password/verification/code/' . encrypt($emp_id) . '/' . encrypt($otp_num));
    }


    public function resetPasswordVerificationcode_id($id, $otp)
    {
        $emp_id = decrypt($id);
        $otp = decrypt($otp);
        return view('reset_pass.otp_code', compact('emp_id', 'otp'));
    }


    public function resetPasswordStore(Request $request)
    {
        // Validation
        $validator = Validator::make(
            $request->all(),
            [
                'emp_id' => 'required',
                'otp_code' => 'required',
                'otp' => 'required',
            ],
            [
                'emp_id.required' => 'This Field is Required',
                'otp_code.required' => 'This Field is Required',
                'otp.required' => 'This Field is Required',
            ]
        );

        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $emp_id = decrypt($request->emp_id);
        //Check Code
        if ($request->otp_code != decrypt($request->otp)) {
            return back()->with('error', 'OTP Not Match');
        }

        // Validation For Student Phone Start
        $check_std_phone = DB::table('employees')->select('cell_no')->where('emp_id', $emp_id)->first();
        if (!isset($check_std_phone->cell_no)) {
            return back()->with('error', 'Sorry, your cell number is not available in our system. Please contact HR to update your cell number and reset your password.');
        }

        $pattern = '/^(\+92|92|0)(3\d{2}|4\d{1}|5\d{1}|6\d{1}|7\d{1}|8\d{1})\d{7}$/';
        if (!preg_match($pattern, $check_std_phone->cell_no)) {
            // The phone number is not valid
            return back()->with('error', 'Sorry, your cell number is not correct in our system. Please contact HR to update your cell number and reset your password.');
        }

        // Validation For Student Phone END

        $password = rand(100000000, 999999999);
        // OTP CODE START

        $ShortCodePrefered = "n";

        $message = "Your Password is " . $password;
        $cell = preg_replace('/^0/', '92', $check_std_phone->cell_no);

        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://cbs.zong.com.pk/reachrestapi/home/SendQuickSMS',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => '{
               "loginId": "923192124102",
               "loginPassword": "abcD1234%%zz",
               "Destination": "' . $cell . '",
               "Mask": "HU AI Lab",
               "Message": "' . $message . '",
               "UniCode": "0",
               "ShortCodePrefered": "n"
            }',
            CURLOPT_HTTPHEADER => array(
                'Content-Type: application/json',
                'Cookie: BIGipServer~Project_6464807550b74e93989844d13ed8caaa~CBS-443=rd6o00000000000000000000ffffac15a663o443; TS01fbfa4b=01f7c6c54daa34ddae4c7ce5ff6ce2f50e5c61656d33499567bebfc94b7c276f308e9d80f5303f2bbe34510ad864562200f9e36c986a393dcee9679fbc631bd8feebb5d8b3'
            ),
        ));

        $response = curl_exec($curl);

        curl_close($curl);
        // echo $response;
        // OTP CODE END

        // Generate New Password
        //        $husis_password_hash=DB::select("select custom_hash('".$student_id."','".$password."') as lv_hashpassword from dual");
        //        $husis_password=$husis_password_hash[0]->lv_hashpassword;

        $new_password = md5($password);
        $datasave = DB::table('employees')->where('emp_id', $emp_id)->update([

            'web_password' => $new_password
        ]);

        //        return redirect('/')->with('message', 'Password Update Successfully!'.$password);
        return redirect('/')->with('message', 'Password Update Successfully!');
    }
}
