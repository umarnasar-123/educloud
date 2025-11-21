<?php

namespace App\Http\Controllers\Transport;

use App\Http\Controllers\Controller;
//use http\Env\Request;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ActiveStudentAddressController extends Controller
{
    //
    public function index()
    {
        $get_active_student = [];
        return view('transport_work.transport_active_student.transport_active_student', ['get_active_student' => $get_active_student]);
    }
    public function getStudentAddress(Request $request)
    {
        //        dd($request);
        $searchtodate = $request->input('searchstodate');
        $searchfromdate = $request->input('searchsfromdate');
        if ($searchtodate == null && $searchfromdate == null) {
            $get_active_student = DB::select(" Select DISTINCT(a.Student_id),
initcap(se.Student_name) as std_name,
initcap(se.Father_name) as f_name,
mcc.CLASS_CODE,
se.student_Cell_no,
se.father_Cell_no,
T.transport_name,
initcap(TS.transport_station) as t_station,
se.PERMANENT_ADDRESS,
se.CURRENT_ADDRESS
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
--AND A.TRANSACTION_DATE BETWEEN to_date ('') and to_date ()
--and (ser.transport_status = :P85_STATUS or :P85_STATUS is null)
and (ser.transport_status = 'Active')
    ");
            //        dd($get_active_student);
        } else {
            $get_active_student = DB::select(" Select DISTINCT(a.Student_id),
initcap(se.Student_name) as std_name,
initcap(se.Father_name) as f_name,
mcc.CLASS_CODE,
se.student_Cell_no,
se.father_Cell_no,
T.transport_name,
initcap(TS.transport_station) as t_station,
se.PERMANENT_ADDRESS,
se.CURRENT_ADDRESS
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
and (ser.transport_status = 'Active')
    ");
            //        dd($get_active_student);
        }
        return view('transport_work.transport_active_student.transport_active_student', ['get_active_student' => $get_active_student]);
    }

    public function get_defaulter_student(Request $request)
    {
        $get_student_list = DB::select("select student_id,
            (select transport_id from students_enrollment where student_id=a.student_id) transport_id,
            (select transport_name from transports where transport_id in (select transport_id from students_enrollment where student_id=a.student_id)) transport,
            (select initcap(transport_station) from transport_station where transport_station_id in (select transport_station_id from students_enrollment where student_id=a.student_id)) transport_station,
            (select initcap(Student_name)  from students_enrollment where student_id=a.student_id) student_name,
            (select gr_no  from students_enrollment where student_id=a.student_id) gr_no,
            (select faculty_short_name from faculties where faculty_id=(select faculty_id from students_enrollment_report where student_id=a.student_id)) student_faculty,
            (select initcap(Father_name)  from students_enrollment where student_id=a.student_id) father_name,
            (select class_code_id from students_enrollment where student_id=a.student_id) class_code_id,
            (select student_Cell_no  from students_enrollment where student_id=a.student_id) student_cell_no,
            (select father_Cell_no  from students_enrollment where student_id=a.student_id) father_cell_no,
            nvl(sum(dr),0)-nvl(sum(cr),0) as balance
            from student_transport_ledger a
            where student_id in (select student_id from students_enrollment_report where transport_status='Active') --  and (faculty_id=:v_faculty_id  or nvl(:v_faculty_id,0)=0)
                                                                                                                            --   and (transport_id=:v_transport_id  or nvl(:v_transport_id,0)=0)

            having nvl(sum(dr),0)-nvl(sum(cr),0)>15000
            group by student_id");

        return view('transport_work.transport_active_student.defaulter_student', ['get_student_list' => $get_student_list]);
    }
}
