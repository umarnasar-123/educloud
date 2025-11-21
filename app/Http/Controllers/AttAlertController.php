<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AttAlertController extends Controller
{
    public function AttAlert()
    {
        $type = "xml";
        $id = "rchhamdarduni";
        $pass = "cfqlh85%OO";
        $lang = "English";
        $mask = "HU Alerts";

        $currentDate = date('Y-m-d');

        /*$att=DB::select("select
e.emp_id, e.emp_name, e.cell_no, e.emp_status, p.project, d.department_name, de.designation, ea.current_time_in, ea.attendance_status, ea.attend_date
from
employees e,
departments d,
emp_designation de,
employee_attendance_status ea,
projects p
where
e.emp_status='Active'
and d.department_id=e.department_id
and de.designation_id=e.designation_id
and ea.emp_id=e.emp_id
and ea.attend_date='".$currentDate."'
and p.project_id=e.project_id
and e.cell_no is not null
");*/

        $att = DB::select("select
e.emp_id, e.emp_name, e.cell_no, e.emp_status, p.project, d.department_name, de.designation, ea.current_time_in, ea.attendance_status, ea.attend_date
from
employees e,
departments d,
emp_designation de,
employee_attendance_status ea,
projects p
where
e.emp_status='Active'
  and ea.attendance_status='Absent'
  --and ea.attendance_status='Present'
and d.department_id=e.department_id
and de.designation_id=e.designation_id
and ea.emp_id=e.emp_id
and ea.attend_date='" . $currentDate . "'
and p.project_id=e.project_id
and e.cell_no is not null
--and ea.emp_id=1005152


");
        // dd($att);

        // Data for text message

        foreach ($att as $row) {

            $cellNo = "92" . substr($row->cell_no, 1);

            $to = $cellNo;

            //        $message = 'Dear '.$row->emp_name.','. "\r\n" .
            //            'empID: '.$row->emp_id. "\r\n" .
            //            'Campus: '.$row->project. "\r\n" .
            //            'Time In: '.$row->current_time_in. "AM \r\n" .
            //            'Date: '.date('d-M-Y',strtotime($row->attend_date)). "\r\n" .
            //            'Attendance Status: '.$row->attendance_status;
            //
            //PRESENT
            $message = 'Respected ' . $row->emp_name . ',' . "\r\n" . 'Your attendance has been recorded today at ' . $row->current_time_in;

            //ABSENT
            // $message = 'Respected '.$row->emp_name.','. "\r\n" .'Your attendance has not been recorded today';

            $message = urlencode($message);   // Prepare data for POST request

            $data = "id=" . $id . "&pass=" . $pass . "&msg=" . $message . "&to=" . $to . "&lang=" . $lang . "&mask=" . $mask . "&type=" . $type;
            // Send the POST request with cURL
            $ch = curl_init('http://www.outreach.pk/api/sendsms.php/sendsms/url');
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            $result = curl_exec($ch);
            //This is the result from Outreach
            curl_close($ch);
        }
    }
}
