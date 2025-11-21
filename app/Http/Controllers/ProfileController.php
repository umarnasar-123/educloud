<?php

namespace App\Http\Controllers;

use App\Http\Requests\ImageRequest;
use App\Http\Requests\passwordPost;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function index()
    {
        return view('profile.my_profile');
    }

    public function image(ImageRequest $request)
    {
        $user   = Session::get('userinfo');
        //dd($user);
        $emp_code = $user->emp_id;
        //dd($emp_code=$user->emp_code);
        $file            = $request->file('image');
        //        $file_extension  = $file->getClientOriginalExtension();
        $filename        = $emp_code . '.jpg';
        $destinationPath = public_path('/profile_images');
        $file->move($destinationPath, $filename);


        return redirect('/my/profile');
    }

    // public function updatePassword(passwordPost $request)
    // {
    //     $user   =  Auth::user();
    //     $emp_code = $user->emp_id;
    //     $input = $request->all();

    //     $old_password = md5($input['old_password']);
    //     $new_password = md5($input['password']);

    //     if (count($old_password_check) > 0) {

    //         $update_password = DB::statement(" update employees a set a.web_password =  '" . $new_password . "' where a.emp_id ='$emp_code' ");
    //         session()->flush('userinfo');
    //         return redirect()->to('/');
    //     } else {
    //         return redirect('/my/profile')->withErrors(['Enter your correct old password!']);
    //     }
    //     return redirect()->back()->with('message', 'Password Update Successfully!');
    // }

    public function updatePassword(Request $request)
    {
        $user = Auth::user();
        $emp_code = $user->emp_id;

        $request->validate([
            'old_password' => 'required|min:3',
            'password' => 'required|min:6',
            'c_password' => 'required|same:password',
        ]);

        $oldPassword = md5($request->old_password);
        $newPassword = md5($request->password);

        // Check old password from DB
        $check = DB::table('employees')
            ->where('emp_id', $emp_code)
            ->where('web_password', $oldPassword)
            ->first();

        if ($check) {
            // Update password
            DB::table('employees')
                ->where('emp_id', $emp_code)
                ->update(['web_password' => $newPassword]);

            session()->flush(); // logout user
            return redirect('/')->with('message', 'Password updated successfully. Please login again.');
        } else {
            return redirect()->back()->withErrors(['old_password' => 'Incorrect old password!']);
        }
    }



    public function passwordPost(PasswordPost $request)
    {
        $input = $request->all();
        $new_password = $input['password'];
        //dd($new_password=$input['password']);
        $user   = Session::get('user_pro');
        $old_password_check = DB::select("select * from hmis_menu_user_setup a where a.emp_code='" . strtoupper($user->emp_code) . "' and
        toolkit.decrypt(a.USER_PASSWARD) = '" . strtoupper($input['old_password']) . "'
        and a.valid_upto >= trunc(sysdate)");
        if (count($old_password_check) > 0) {

            $update_password = DB::statement(" update HMIS_MENU_USER_SETUP set USER_PASSWARD = toolkit.encrypt('" . strtoupper($new_password) . "') where emp_code ='$user->emp_code' ");
        } else {
            return redirect('/profile')->withErrors(['Enter your correct old password!']);
        }
        return redirect()->back()->with('message', 'Password Update Successfully!');
        //return redirect('/profile');

    }

    public function searchEmpProfile()
    {
        $emp = DB::table('employees')->select('emp_id', 'emp_name')->get();

        return view('profile.search_emp_profile')->with(['emp' => $emp]);
    }


    public function fetchEmpProfile(Request $request)
    {
        $empId = $request->input('searchemp');

        if (!$empId) {
            return response()->json(['error' => 'Employee ID is required'], 400);
        }

        // Fetch employee data with additional details from joined tables
        $employee = DB::table('employees as e')
            ->where('e.emp_id', $empId)
            ->select('e.*', 'd.department_short_name as dept_name', 'f.faculty as faculty_name', 'p.project', 'desig.designation')
            ->leftJoin('departments as d', 'e.department_id', '=', 'd.department_id')
            ->leftJoin('faculties as f', 'e.faculty_id', '=', 'f.faculty_id')
            ->leftJoin('projects as p', 'e.project_id', '=', 'p.project_id')
            ->leftJoin('emp_designation as desig', 'e.designation_id', '=', 'desig.designation_id')
            ->first();

        // dd($employee);

        if (!$employee) {
            return response()->json(['error' => 'Employee not found'], 404);
        }

        // Prepare data to return
        $data = [
            'emp_id' => $employee->emp_id,
            'emp_name' => $employee->emp_name,
            'father_name' => $employee->father_name,
            'appointment_date' => $employee->appointment_date,
            'currect_address' => $employee->current_address,
            'emp_status' => $employee->emp_status,
            'project' => $employee->project,
            'faculty_name' => $employee->faculty_name,
            'dept_name' => $employee->dept_name,
            'dob' => $employee->dob,
            'designation' => $employee->designation,
            'cell_no' => $employee->cell_no,
        ];

        return response()->json(['data' => $data]);
    }
}
