<?php

namespace App\Http\Controllers\College;

use App\Http\Controllers\Controller;
use App\Models\College\ClgStudent;
use App\Models\College\ClgProgram;
use App\Models\College\ClgClass;
use App\Models\College\ClgStudentAttendance;
use App\Models\College\ClgStudentFee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Session;

class ClgStudentLoginController extends Controller
{
    public function stdLogin()
    {
        if (\Illuminate\Support\Facades\Session::has('userinfo')) {
            return redirect('/college_dashboard');
        }
        return view('college_dashboard.clg_std_login.std_login');
    }

    public function stdAttemptLogin(Request $request)
    {
        $input = $request->only('gr_no', 'password');
        $user = $input['gr_no'];
        $pass = md5($input['password']);
        $std = ClgStudent::where('gr_no', $input['gr_no'])->first();

        if (empty($std)) {
            return redirect('/college')->with(['error' => 'Invalid Login Credential']);
        }

        if ($user == $std->gr_no && $pass == $std->web_password) {

            $clg_program = ClgProgram::where('id', $std->program_id)->first();
            $clg_class = ClgClass::where('id', $std->class)->first();
            //$clg_fees= ClgStudentFee::where('std_id',$std->id)->groupBy('month')->get();

            $clg_fees = DB::table('clg_students')
                ->select('*')
                ->join('clg_student_fees', function ($join) {
                    $join->on('clg_students.id', '=', 'clg_student_fees.std_id')->groupBy('clg_student_fees.month');
                })->get();

            $clg_attendance = ClgStudentAttendance::where('std_id', $std->id)->get();

            $clg_std_fees = DB::select("select clg_student_fees.month, clg_student_fees.id,clg_student_fees.std_id,clg_student_fees.amount
       from clg_student_fees inner join clg_fee_structures on
clg_student_fees.fee_id = clg_fee_structures.id where clg_student_fees.std_id = '" . $std->id . "' ");

            $request->session()->put(['userinfo' => $std]);

            //return view('college_dashboard.clg_std_login.std_dashboard',['std' => $std, 'clg_program' => $clg_program , 'clg_class' => $clg_class, 'clg_attendance' => $clg_attendance, 'clg_std_fees' => $clg_std_fees]);

            return redirect('/college_dashboard');
        }

        //return view('college_dashboard.clg_std_login.std_login');
        return redirect('/college');
    }

    public function collegeDashboard(Request $request)
    {
        $userData = $request->session()->get('userinfo');
        return view('college_dashboard.clg_std_login.std_dashboard');
    }
}
