<?php

namespace App\Http\Controllers\Transport;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Support\Facades\Validator;

class TransportApplyPackage extends Controller
{
    //
    public function index()
    {

        return view('transport_work.transport_apply_package.apply_transport_package');
    }
    public function TransportApplyPackage(Request $request)
    {
        $userinfo = session()->get('userinfo');
        $v_for_month = null;
        $v_semester_id = null;
        $v_amount = null;

        $v_transport_fee_id = null;

        $rs = DB::table('students_enrollment')
            ->whereNotNull('transport_station_id')
            ->where('transport_status', 'Active')
            ->select('student_id', 'transport_station_id')
            ->get();
        //        dd($rs);

        $v_transport_fee_id = DB::table('account_general_settings')
            ->max('transport_fee_id');

        foreach ($rs as $j) {
            // $v_amount = DB::table('students_enrollment')
            //     ->where('student_id', $j->student_id)
            
            //     ->value('transport_fee');
            // if (!$v_amount) {
            $v_amount = DB::table('transport_station')
                ->where('transport_station_id', $j->transport_station_id)
                ->max('fee_amount');
            // }
            if ($request->searchmonth && $request->searchmonth && $v_amount) {
                $v_for_month = date('Y-m-d', strtotime($request->searchmonth . '-01'));
                $v_semester_id = DB::table('main_class_codes')
                    ->where('class_code_id', DB::table('students_enrollment')
                        ->where('student_id', $j->student_id)
                        ->value('class_code_id'))
                    ->value('semester_id');

                DB::table('student_transport_fee')->insert([
                    'student_id' => $j->student_id,
                    'semester_id' => $v_semester_id,
                    'for_month' => $v_for_month,
                    'installment_no' => 1,
                    'month' => $v_for_month,
                    'detail_account_id' => $v_transport_fee_id,
                    'amount' => $v_amount,
                    'entry_user' => $userinfo->emp_id,
                    'entry_date' => date('Y-m-d')
                ]);
            }
        }
        return redirect()->back()->with('success', 'Package Applied successfully');
    }
}
