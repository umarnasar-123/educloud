<?php

namespace App\Http\Controllers\Transport;

use App\Http\Controllers\Controller;
//use http\Env\Request;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class BusWiseMonthlyController extends Controller
{
    //
    public function index()
    {
        $get_active_student = [];
        return view('transport_work.trasport_bus_wise.trasport_bus_wise', ['get_active_student' => $get_active_student]);
    }
    public function getBuswiseCollection(Request $request)
    {
        //        dd($request);
        $searchtodate = $request->input('searchstodate');
        $searchfromdate = $request->input('searchsfromdate');
        if ($searchtodate == null && $searchfromdate == null) {

            $get_active_student = DB::select("Select DISTINCT(a.Student_id),
        initcap(se.Student_name) as std_name,
        initcap(se.Father_name) as fname,
        se.gr_no,
        mcc.CLASS_CODE,
        se.student_Cell_no,
        se.father_Cell_no,
        T.transport_name,
        initcap(TS.transport_station) as transport_station,
        TS.FEE_AMOUNT,
        F.faculty_short_name,
        se.TRANSPORT_STATUS
        --nvl(sum(a.dr),0) Receivable,
        --nvl(sum(a.cr),0) Received
        /*case when
        nvl(sum(a.dr),0)-nvl(sum(cr),0) > 0 then
        nvl(sum(a.dr),0)-nvl(sum(cr),0)
        end Outstanding_Fee,
        case when
        nvl(sum(a.dr),0)-nvl(sum(cr),0) < 0 then
        nvl(sum(a.cr),0)-nvl(sum(dr),0)
        end Advance_Fee,
        nvl(sum(a.dr),0)-nvl(sum(a.cr),0) as balance*/
        from student_transport_ledger a, students_enrollment se, transports t, transport_station TS, students_enrollment_report SER, faculties F, main_class_codes mcc
        where a.STUDENT_ID = se.STUDENT_ID
        AND SE.TRANSPORT_ID = T.TRANSPORT_ID
        AND SE.TRANSPORT_STATION_ID = TS.TRANSPORT_STATION_ID
        AND SER.STUDENT_ID = A.STUDENT_ID
        AND SER.FACULTY_ID = F.FACULTY_ID
        and a.class_code_id = mcc.class_code_id
        --and t.transport_id='1'
        --AND SER.TRANSPORT_ADMISSION_DATE Between to_date ('01/01/16',
        --'mm/dd/yy') and to_date ('06/28/22', 'mm/dd/yy')
        --AND A.TRANSACTION_DATE BETWEEN to_date ('" . $searchtodate . "') and to_date ('" . $searchfromdate . "')
        --and (ser.transport_status = :P85_STATUS or :P85_STATUS is null)
        and (ser.transport_status = 'Active') and t.transport_name not in ('HUH-01','HUH-02','HUH-03','HU-32-A')");
            //        dd($get_active_student);
        } else {
            $get_active_student = DB::select("Select DISTINCT(a.Student_id),
        initcap(se.Student_name) as std_name,
        initcap(se.Father_name) as fname,
        se.gr_no,
        mcc.CLASS_CODE,
        se.student_Cell_no,
        se.father_Cell_no,
        T.transport_name,
        initcap(TS.transport_station) as transport_station,
        TS.FEE_AMOUNT,
        F.faculty_short_name,
        se.TRANSPORT_STATUS
        --nvl(sum(a.dr),0) Receivable,
        --nvl(sum(a.cr),0) Received
        /*case when
        nvl(sum(a.dr),0)-nvl(sum(cr),0) > 0 then
        nvl(sum(a.dr),0)-nvl(sum(cr),0)
        end Outstanding_Fee,
        case when
        nvl(sum(a.dr),0)-nvl(sum(cr),0) < 0 then
        nvl(sum(a.cr),0)-nvl(sum(dr),0)
        end Advance_Fee,
        nvl(sum(a.dr),0)-nvl(sum(a.cr),0) as balance*/
        from student_transport_ledger a, students_enrollment se, transports t, transport_station TS, students_enrollment_report SER, faculties F, main_class_codes mcc
        where a.STUDENT_ID = se.STUDENT_ID
        AND SE.TRANSPORT_ID = T.TRANSPORT_ID
        AND SE.TRANSPORT_STATION_ID = TS.TRANSPORT_STATION_ID
        AND SER.STUDENT_ID = A.STUDENT_ID
        AND SER.FACULTY_ID = F.FACULTY_ID
        and a.class_code_id = mcc.class_code_id
        --and t.transport_id='1'
        --AND SER.TRANSPORT_ADMISSION_DATE Between to_date ('01/01/16',
        --'mm/dd/yy') and to_date ('06/28/22', 'mm/dd/yy')
        AND A.TRANSACTION_DATE BETWEEN to_date ('" . $searchtodate . "') and to_date ('" . $searchfromdate . "')
        --and (ser.transport_status = :P85_STATUS or :P85_STATUS is null)
        and (ser.transport_status = 'Active') and t.transport_name not in ('HUH-01','HUH-02','HUH-03','HU-32-A')");
            //        dd($get_active_student);
        }
        return view('transport_work.trasport_bus_wise.trasport_bus_wise', ['get_active_student' => $get_active_student]);
    }
}
