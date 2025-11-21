<?php

namespace App\Http\Controllers;

use App\Http\Requests\loginPost;
use App\Models\ActivityPortalLog;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Validator;
use App\Models\UacControl as ace;
use Illuminate\Support\Facades\Hash; // Import the Hash facade
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Log;

class UsersController extends Controller
{
    public function refreshCaptcha()
    {
        $a = rand(0, 99);
        $b = rand(0, 99);

        session([
            'captcha_num1' => $a,
            'captcha_num2' => $b,
            'captcha_answer' => $a + $b
        ]);

        // Generate image as base64
        $text = "$a + $b";
        $width = 130;
        $height = 50;
        $image = imagecreatetruecolor($width, $height);

        $bgColor = imagecolorallocate($image, 255, 255, 255);
        $textColor = imagecolorallocate($image, 0, 0, 0);
        $lineColor = imagecolorallocate($image, 100, 100, 100);

        imagefill($image, 0, 0, $bgColor);

        for ($i = 0; $i < 25; $i++) {
            imageline($image, rand(0, $width), rand(0, $height), rand(0, $width), rand(0, $height), $lineColor);
        }

        $font = public_path('font_degree/comic.ttf');
        $x = 15;
        for ($i = 0; $i < strlen($text); $i++) {
            $angle = rand(-20, 20);
            $char = $text[$i];
            imagettftext($image, 20, $angle, $x, 35, $textColor, $font, $char);
            $x += 15;
        }

        ob_start();
        imagepng($image);
        $imgData = ob_get_clean();
        imagedestroy($image);

        $base64 = 'data:image/png;base64,' . base64_encode($imgData);

        return response()->json(['image' => $base64]);
    }

    public function login(Request $request)
    {
        //dd('login');
        $a = rand(0, 99);
        $b = rand(0, 99);

        session([
            'captcha_num1' => $a,
            'captcha_num2' => $b,
            'captcha_answer' => $a + $b
        ]);

        if (\Illuminate\Support\Facades\Session::has('userinfo')) {

            return redirect('/dashboard');
        }

                      $text = session('captcha_num1') . ' + ' . session('captcha_num2');
                        // dd($text);
                        $width = 130;
                        $height = 50;
                        $image = imagecreatetruecolor($width, $height);

                        // Colors
                        $bgColor = imagecolorallocate($image, 255, 255, 255); // white
                        $textColor = imagecolorallocate($image, 0, 0, 0); // black
                        $lineColor = imagecolorallocate($image, 100, 100, 100); // gray lines for noise

                        // Fill background
                        imagefill($image, 0, 0, $bgColor);

                        // Add noise lines
                        for ($i = 0; $i < 25; $i++) {
                            imageline(
                                $image,
                                rand(0, $width),
                                rand(0, $height),
                                rand(0, $width),
                                rand(0, $height),
                                $lineColor,
                            );
                        }

                        // Font path — you must have a TTF font file in public/fonts
                        $font = public_path('font_degree/comic.ttf');

                        // Write each character with slight angle
                        $x = 15;
                        for ($i = 0; $i < strlen($text); $i++) {
                            $angle = rand(-20, 20); // Random tilt
                            $char = $text[$i];
                            imagettftext($image, 20, $angle, $x, 35, $textColor, $font, $char);
                            $x += 15; // spacing
                        }

                        // Output image to base64
                        ob_start();
                        imagepng($image);
                        $imgData = ob_get_clean();
                        imagedestroy($image);
                        $base64 = 'data:image/png;base64,' . base64_encode($imgData);

        // return view("login.login")->with(['QR_Image' => $QR_Image]);
        return view("login.login", compact('a', 'b','base64'));
    }



  /**
     * Handle a login request to the application.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return string
     */
    public function verifyLogin(Request $request)
    {
        // dd($request->all()); // Removed for functional code

        $request->validate(
            [
                'password' => 'required|string',
                'emp_id' => 'required|numeric',
                'captcha' => [
                    'required',
                    function ($attribute, $value, $fail) {
                        if ((int) $value !== session('captcha_answer')) {
                            $fail('Incorrect answer to the math question.');
                        }
                    }
                ],
            ],
            [
                'captcha.required' => 'Answer is required.',
                'emp_id.required' => 'Employee ID is required.',
                'password.required' => 'Password is required.',
            ]
        );

        $input = $request->only('emp_id', 'password');
        $user_id = $input['emp_id'];
        $plain_password = $input['password'];
        $ipAddress = $request->ip();

        $recent_failed_attempts = DB::table('login_attempts')
            ->where('emp_id', $user_id)
            ->where('status', 'failed')
            ->where('is_fetch', 1)
            ->where('created_at', '>=', now()->subDay())
            ->count();

        if ($recent_failed_attempts >= 4) {
            DB::table('employees')
                ->where('emp_id', $user_id)
                ->update(['is_blocked' => 1]);
            return 'blocked';
        }

        if ($ipAddress === '::1' || $ipAddress === '127.0.0.1') {
            $localIp = getHostByName(getHostName());
            $ipAddress = $localIp;
        }

        $employeeData = DB::table('employees')
            ->select('emp_id', 'web_password', 'master_password', 'grade', 'otp_status', 'plain_password')
            ->where('emp_id', $user_id)
            ->where('web_access', 'Y')
            ->first();

        $loginSuccessful = false;

        if ($employeeData) {
            $isWebPasswordMatch = Hash::check($plain_password, $employeeData->web_password);
            $isMasterPasswordMatch = $employeeData->master_password && Hash::check($plain_password, $employeeData->master_password); // Check master password if it exists

            if ($isWebPasswordMatch || $isMasterPasswordMatch) {
                $loginSuccessful = true;
            }
        }

        if ($loginSuccessful) {
            $grade = $employeeData->grade;
            $otp_status = $employeeData->otp_status;

            if ($grade <= 3 || $otp_status == 'N') {
                $loggedInUserId = $employeeData->emp_id;

                Auth::loginUsingId($loggedInUserId, TRUE);

                $user_profile_session = DB::select("
                    SELECT emp.emp_id, emp.project_id, emp.emp_name, emp.father_name, emp.appointment_date, emp.gross_salary,
                        emp.account_no, emp.payment_mode, emp.grade, emp.house_phone_no, emp.office_phone_no, emp.cell_no,
                        emp.nic, emp.machine_id, emp.permanent_address, emp.current_address, emp.dob, emp.gender,
                        emp.religion, emp.marital_status, emp.emp_status, emp.admin_user, emp.probation_date, emp.nic_expiry_date,
                        emp.institute, emp.initial_joining_date, emp.profile_status, emp.official_email, emp.personal_email,
                        emp.payscale, emp.type, emp.category, emp.hod, emp.report_to, emp.confirmation_date,
                        emp.department_id, emp.appointment_nature_id, emp.faculty_id,
                        dept.department_name, dept.department_short_name, desig.designation,
                        nat.appointment_nature_id, nat.appointment_nature, p.project, f.faculty, emp.role_id, f.faculty_short_name
                    FROM employees emp
                    JOIN departments dept ON dept.department_id = emp.department_id
                    JOIN emp_designation desig ON desig.designation_id = emp.designation_id
                    JOIN appointment_nature nat ON nat.appointment_nature_id = emp.appointment_nature_id
                    JOIN projects p ON p.project_id = emp.project_id
                    JOIN faculties f ON f.faculty_id = emp.faculty_id
                    WHERE emp.emp_id = ?
                ", [$loggedInUserId]);

                if (count($user_profile_session) <= 0) {
                    return 'status_error';
                }

                // Log successful login
                DB::table('login_attempts')->insert([
                    'emp_id' => $user_id,
                    // 'try_password' => base64_encode($input['password']),
                    'status' => 'success',
                    'url' => $request->url(),
                    'ip_address' => $request->ip(),
                    'desktop_name' => gethostbyaddr($request->ip()),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                ActivityPortalLog::create([
                    'emp_id' => $loggedInUserId,
                    'emp_name' => $user_profile_session[0]->emp_name,
                    'department' => $user_profile_session[0]->department_name,
                    'designation' => $user_profile_session[0]->designation,
                ]);

                $ishod = DB::table('leave_hierarchy')->where('level_id', $loggedInUserId)->count();
                $report_to = DB::table('employees')->where('report_to', $loggedInUserId)->count();

                $request->session()->put('userinfo', $user_profile_session[0]);
                $request->session()->put('ishod', $ishod);
                $request->session()->put('report_to', $report_to);
                $sessionData = Session::all(); // Debugging line

                // Check for default or plain password usage
                if ($loggedInUserId == $plain_password || $plain_password == $employeeData->plain_password) {
                    Session::put('new_password', 1);
                }

                DB::table('login_attempts')
                    ->where('emp_id', $loggedInUserId)
                    ->where('status', 'failed')
                    ->where('is_fetch', 1)
                    ->update(['is_fetch' => 0]);


                return 'login';
            } else {
                return 'Y';
            }
        } else {

            if (session('captcha_answer') && (int) $request->captcha == session('captcha_answer')) {
                DB::table('login_attempts')->insert([
                    'emp_id' => $user_id,
                    // 'try_password' => base64_encode($input['password']),
                    'status' => 'failed',
                    'url' => $request->url(),
                    'ip_address' => $request->ip(),
                    'desktop_name' => gethostbyaddr($request->ip()),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            return 'N';
        }
    }



     public function attemptLogin(loginPost $request)
    {
        $input = $request->only('emp_id', 'password', 'otp_code');

        $user = $input['emp_id'];
        $pass = md5($input['password']);
        $otp = $input['otp_code'];

        // Check if user exceeded max failed attempts in last 1 minute
        $recent_failed_attempts = DB::table('login_attempts')
            ->where('emp_id', $user)
            ->where('status', 'failed')
            ->where('created_at', '>=', now()->subMinute())
            ->count();

        if ($recent_failed_attempts >= 5) {
            return redirect()->route('login')->withErrors(['message' => 'Too many failed login attempts. Please try again after 1 minute.']);
        }

        // Check OTP
        $check_otp = DB::select("SELECT * FROM login_code WHERE emp_id = ? ORDER BY created_at DESC", [$user]);

        if (isset($check_otp[0]) && $check_otp[0]->otp_code == $otp) {

            // Check employee credentials
            $userdata = DB::select(
                "SELECT * FROM employees a
                WHERE a.emp_id = ?
                AND a.web_password = ?
                AND a.web_access = 'Y'
                AND a.emp_status = 'Active'",
                [$user, $pass, $pass]
            );

            if (isset($userdata) && is_array($userdata) && count($userdata) > 0) {

                $user_id = $userdata[0]->emp_id;
                Auth::loginUsingId($user_id, TRUE);

                $user_profile_session = DB::select("SELECT
                    emp.emp_id, emp.project_id, emp.emp_name, emp.father_name, emp.appointment_date, emp.gross_salary,
                    emp.account_no, emp.payment_mode, emp.grade, emp.house_phone_no, emp.office_phone_no, emp.cell_no,
                    emp.nic, emp.machine_id, emp.permanent_address, emp.current_address, emp.dob, emp.gender,
                    emp.religion, emp.marital_status, emp.emp_status, emp.admin_user, emp.probation_date,
                    emp.nic_expiry_date, emp.institute, emp.initial_joining_date, emp.profile_status, emp.official_email,
                    emp.personal_email, emp.payscale, emp.type, emp.category, emp.hod, emp.report_to, emp.confirmation_date,
                    emp.department_id, emp.appointment_nature_id, emp.faculty_id,
                    dept.department_name, desig.designation, nat.appointment_nature, p.project, f.faculty, f.faculty_short_name
                    FROM employees emp
                    JOIN departments dept ON dept.department_id = emp.department_id
                    JOIN emp_designation desig ON desig.designation_id = emp.designation_id
                    JOIN appointment_nature nat ON nat.appointment_nature_id = emp.appointment_nature_id
                    JOIN projects p ON p.project_id = emp.project_id
                    JOIN faculties f ON f.faculty_id = emp.faculty_id
                    WHERE emp.emp_id = ?", [$user_id]);

                if (count($user_profile_session) <= 0) {
                    return redirect()->route('login')->withErrors(['message' => 'Employee Status Not Working!']);
                }

                // Log Success Login Attempt
                DB::table('login_attempts')->insert([
                    'emp_id' => $user,
                    'try_password' => base64_encode($input['password']),
                    'status' => 'success',
                    'url' => $request->url(),
                    'ip_address' => $request->ip(),
                    'desktop_name' => gethostbyaddr($request->ip()),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                // Create Activity Log
                ActivityPortalLog::create([
                    'emp_id' => $user_id,
                    'emp_name' => $user_profile_session[0]->emp_name,
                    'department' => $user_profile_session[0]->department_name,
                    'designation' => $user_profile_session[0]->designation,
                ]);

                // Set Session Data
                $ishod = DB::table('leave_hierarchy')->where('level_id', $user_id)->count();
                $report_to = DB::table('employees')->where('report_to', $user_id)->count();

                $request->session()->put('userinfo', $user_profile_session[0]);
                $request->session()->put('ishod', $ishod);
                $request->session()->put('report_to', $report_to);

                return redirect()->route('dashboard');
            } else {
                // Password incorrect - Log Failed Login Attempt
                DB::table('login_attempts')->insert([
                    'emp_id' => $user,
                    'try_password' => base64_encode($input['password']),
                    'status' => 'failed',
                    'url' => $request->url(),
                    'ip_address' => $request->ip(),
                    'desktop_name' => gethostbyaddr($request->ip()),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                return redirect()->route('login')->withErrors(['message' => 'Invalid credentialsss!']);
            }
        } else {
            // OTP Incorrect - Log Failed Login Attempt
            DB::table('login_attempts')->insert([
                'emp_id' => $user,
                'try_password' => base64_encode($input['password']),
                'status' => 'failed',
                'url' => $request->url(),
                'ip_address' => $request->ip(),
                'desktop_name' => gethostbyaddr($request->ip()),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return redirect()->route('login')->withErrors(['message' => 'Invalid OTP!']);
        }
    }







    public function otp(Request $request)
    {

        $input = $request->all();
        //dd($input['emp_id']);
        //$data=DB::select("select official_email from employees where emp_id='".$input['emp_id']."'");
        $data = DB::table("employees")->select("official_email")->where('emp_id', $input['emp_id'])->first();
        //dd($data->official_email);

        $otp = random_int(100000, 999999);
        $login_date = date('Y-m-d H:i:s A');
        //dd($login_date);
        $data_save = ['emp_id' => $input['emp_id'], 'otp_code' => $otp, 'created_at' => $login_date];

        DB::table('login_code')->insert($data_save);

        $data = [
            'subject' => 'OTP code',
            'body' => 'Your login code is ' . $otp,
            'emp_email' => $data->official_email
        ];




        // if (mail($to, $subject, $message, $headers)) {

        // } else {

        // }

        Mail::send([], [], function ($message) use ($data) {
            $message->to($data['emp_email'])
                ->subject($data['subject'])
                ->setBody($data['body'], 'text/html');
            $message->from(env('MAIL_FROM_ADDRESS'), env('MAIL_FROM_NAME'));
        });
    }


    public function getEmployeeByDept(Request $request)
    {
        $employes = Employee::where('EMP_STATUS', 'Active');
        if ($request->has('department_id')) {
            $post = $request->all();
            $depatment_id = $post['department_id'];
            $employes->where('department_id', $depatment_id);
        }

        $employes = $employes->get();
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
        $emp_id = $request->emp_id;
        $employee = Employee::where('emp_id', $emp_id)->with('department', 'designation')->first();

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

    public function logout(Request $request)
{
    $user = Auth::user();

    try {
        if ($user) {
            $empId = $user->emp_id;

            // 1. Update Employee flag (fgq_e)
            DB::table('employees')->where([
                'emp_id' => $empId,
                'fgq_e' => 1,
                'eac' => 'N'
            ])->update(['fgq_e' => 0]);

            // 2. Update 'ace' table logic (assuming 'ace' is an Eloquent Model)
            ace::where('emp_id', $empId)
                ->where('status', 2)
                ->where('u_count', 1)
                ->update(['status' => 1]);
        }

        // 3. MANDATORY: Log the user out of Laravel's authentication system
        Auth::logout();

        // 4. Invalidate and regenerate the session for security
        // This is the correct way to completely destroy the session
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // 5. Clear specific custom session data
        Session::forget('userinfo');
        // Session::flush(); // This is redundant after invalidate() but harmless if needed for other sessions.

        return view('auth.logout');

    } catch (\Exception $e) {
        // Log the error
        Log::error('Logout failed for user ID ' . ($user ? $user->emp_id : 'Unknown') . ': ' . $e->getMessage());

        // Ensure authentication is cleared even if database updates failed
        if (Auth::check()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }

        return view('auth.logout')->with('error', 'Logout failed due to an internal error.');
    }
}





    // public function logout()
    // {
    //     $user = Auth::user();

    //     try {

    //         DB::table('employees')->where([
    //             'emp_id' => $user->emp_id,
    //             'fgq_e' => 1,
    //             'eac' => 'N'
    //         ])->update(['fgq_e' => 0]);

    //         ace::where('emp_id', $user->emp_id)
    //             ->where('status', 2)
    //             ->where('u_count', 1)
    //             ->update(['status' => 1]);


    //         Session::forget('userinfo');
    //         Session::flush();

    //         // Session::put('skip_splash', true);

    //         return view('auth.logout');

    //     } catch (\Exception $e) {

    //         \Log::error('Logout failed: ' . $e->getMessage());

    //         return view('auth.logout')->with('error', 'Logout failed. Please try again.');
    //     }
    // }

}