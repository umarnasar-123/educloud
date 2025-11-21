<?php

namespace App\Http\Controllers\Hostel;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class HostelApplyLatePackageController extends Controller
{
    //
    public  function index()
    {
        // $apply_package=DB::select("select max(month) as month,count(distinct student_id) Apply_On_Students,
        // (select count(distinct student_id) from students_enrollment where transport_status='Active') as Current_Active_stds
        // from student_transport_fee
        // group by month
        // order by month desc"); ,['apply_package'=>$apply_package]
        return view('hostel.apply_hostel_late_fee');
    }
    public function hostel_apply_late_package(Request $request)
    {
        ini_set('max_execution_time', 600);
        $validator = Validator::make($request->all(), [
            'searchmonth' => 'required',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        } else {
            $data = [];
            //        dd($current_date,$due_date);
                $userinfo = $request->session()->get('userinfo');
                $rs = DB::table('students_enrollment')
                    // ->whereNotNull('hostel_project_id')
                    // ->whereNotNull('hostel_id')
                    ->where('hostel_status', 'Active')
                    ->join('main_class_codes', 'students_enrollment.class_code_id', '=', 'main_class_codes.class_code_id')
                    ->select('students_enrollment.student_id', 'main_class_codes.semester_id')
                    ->get();
                // dd($rs);

                foreach ($rs as $j) {

                    $v_amount = DB::select("select nvl(sum(dr),0)-nvl(sum(cr),0) as balance
                    from student_hostel_ledger1
                    where student_id='" . $j->student_id . "'");
                    // dd($v_amount);
                    if ($v_amount[0]->balance > 0) {

                            DB::table('student_extra_hostel_fee')->insert([
                                'student_id' => $j->student_id,
                                'semester_id' => $j->semester_id,
                                'transaction_date' => date('Y-m-d'),
                                'detail_account_id' => 2766,
                                'narration' => 'Late Fee Of' . ' ' . date('F-Y', strtotime($request->searchmonth)),
                                'dr' => '500',
                                'entry_user' => $userinfo->emp_id,
                                'entry_date' => date('Y-m-d')
                            ]);
                            
                            
                            // $data[]=[
                            //     'student_id' => $j->student_id,
                            //     'semester_id' => $j->semester_id,
                            //     'transaction_date' => date('Y-m-d'),
                            //     'detail_account_id' => 2766,
                            //     'narration' => 'Late Fee Of' . ' ' . date('F-Y',strtotime($request->searchmonth)),
                            //     'dr' => '500',
                            //     'entry_user' => $userinfo->emp_id,
                            //     'entry_date' => date('Y-m-d')
                            // ];
                    }
                }
        }

        // dd($data);
        ini_set('max_execution_time', 120);
        return redirect()->back()->with('success', 'Hostel Late Fee Applied successfully');
    }
}
