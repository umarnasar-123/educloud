<?php

namespace App\Http\Controllers\Transport;

use App\Http\Controllers\Controller;
use App\Models\Transports\Transport;
use App\Models\Transports\TransportStation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class TransportDropController extends Controller
{
    //

    public function edit($id){
//        dd($id);
$student_id=$id;
        $student_data=DB::select("select student_id,student_name,program_short_name,semester,class_code as class,current_address,student_cell_no,
       transport_station_id,transport_id,transport_status
from students_enrollment_report
where student_id = '" . $id . "'");
        //        dd($student_data[0]->transport_id);
        $transports = Transport::all();
        //        dd($transport[0]->transport_name);
        //        dd($transports);
        $transport_stations = TransportStation::all();
        //        dd($transport_stations);
        $ledgers = DB::select("select
rownum,
transaction_Date,transaction_id,narration,
semester_id,
(select semester_name from semesters where semester_id=a.semester_id) as class,
detail_account_id,
(select detail_account_title from detail_chart_of_accounts
 where detail_account_id=a.detail_account_id) as account,
dr,
cr,
sum(nvl(dr,0)-nvl(cr,0)) over (order by rownum,transaction_date,transaction_id,semester_id,detail_account_id,narration,dr,cr) as balance
from student_transport_ledger a
where student_id='" . $id . "'
order by 1,transaction_Date,transaction_id,semester_id,detail_account_id,narration,dr,cr");

        return view('transport_work.transport_register_student.droped_student_reason',compact('student_id','student_data','transports','transport_stations','ledgers'));
    }
    public function update(Request $request){
        $userprofile = session()->get('userinfo');
            $student=DB::table('students_enrollment')
                ->where('student_id',$request->student_id)
                ->update([
                    // 'transport_id' => $request->transport_id,
                    // 'transport_station_id' => $request->transport_station_id,
                    //'transport_admission_date' => $request->transport_admission_date,
                    'transport_status' => 'Left',
                    'transport_dropped_date'=>$request->transport_dropped_date,
                    'transport_dropped_reason'=>$request->transport_dropped_reason,
                    'update_user' => $userprofile->emp_id,
                    'update_date'=>date('Y-m-d')
                ]);
            return redirect()->back()->with('success','Successfully Student Transport Dropped');
    }
}
