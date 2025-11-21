<?php

namespace App\Http\Controllers;

use App\Mail\CnicExpiry;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class generalReportController extends Controller
{
    public function regStdProgramWise()
    {
        /*$emp_id = Auth::user()->emp_id;
        $projects_list=DB::select("select project,project_id
                                                            from projects
                                                            where project_id in (select project_id from table(populate_projects('$emp_id')))
                                                            order by project_id");*/

        $query = DB::select("SELECT p.program_name, COUNT(se.student_id) AS Student_Count, a.project, f.faculty, mcc.sessions, mcc.year
FROM students_enrollment se
JOIN main_class_codes mcc ON se.class_code_id = mcc.class_code_id
JOIN programs p ON mcc.program_id = p.program_id
JOIN projects a ON mcc.project_id = a.project_id
JOIN faculties f ON f.faculty_id = p.faculty_id
WHERE se.status = 'Active'
AND mcc.class_status = 'Running'
GROUP BY p.program_name,a.project,f.faculty,mcc.sessions,mcc.year
ORDER BY a.project");

        return view('general_report.reg_std_program_wise')->with(['record' => $query]);
    }

    /*public function regStdProgramWiseAjax(Request $request){
        $project = $request->input('project');

        $query = DB::select("SELECT p.program_name, COUNT(se.student_id) AS Student_Count, a.project
FROM students_enrollment se
JOIN main_class_codes mcc ON se.class_code_id = mcc.class_code_id
JOIN programs p ON mcc.program_id = p.program_id
JOIN projects a ON mcc.project_id = a.project_id
WHERE se.status = 'Active'
AND mcc.class_status = 'Running'
--AND mcc.project_id = '$project'
GROUP BY p.program_name,a.project");

        $table = '';
        $i = 1;
        $total_std = 0;
        foreach ($query as $row){
            $table .= '<tr>
                           <td>'.$i.'</td>
                           <td>'.$row->project.'</td>
                           <td>'.$row->program_name.'</td>
                           <td>'.$row->student_count.'</td>
                       </tr>';
            $i++;

            $total_std += $row->student_count;
        }
        $table .= '<tr style="font-weight: 600;">
                       <td colspan="3">Grand Total</td>
                       <td>'.$total_std.'</td>
                   </tr>';

        return $table;
    }*/


    public function companLeave(Request $request){
        $scriptDate =  Carbon::now('Asia/Karachi')->subDays(10)->format('Y-m-d');
        $sDate =  Carbon::now('Asia/Karachi')->subDays(10);
        $currentDate =  Carbon::now('Asia/Karachi')->format('Y-m-d');
        //$currentDate = '2024-02-03';
        $expire_date = $sDate->addMonths(3)->format('Y-m-d');

//dd('testing',$scriptDate,$sDate,$currentDate,$expire_date);
        $all_emp= DB::table('employees')->select('emp_id')
            ->where('emp_status','=','Active')
            ->get();


        foreach ($all_emp as $key => $val) {
            $emp_id = $val->emp_id;

            $checkDate = DB::table('employee_attendance_status')
                ->select('*')
                ->where('emp_id',$emp_id)
                ->where('attend_date',$scriptDate)
                ->first();

            if($checkDate !== null && $checkDate->attendance_status == 'Extra_days'){
                $startTime = Carbon::parse($checkDate->current_time_in);
                $finishTime = Carbon::parse($checkDate->current_time_out);

                $totalDuration = $finishTime->diffInHours($startTime);

                if($totalDuration >= 6){

                    try {
                        DB::beginTransaction();

                        $checkEntitledLeaves = DB::table('employee_leaves_entitled')
                            ->select('emp_id','compensatory_leave')
                            ->where('emp_id',$emp_id)->first();

                        $compensatory_leave = $checkEntitledLeaves->compensatory_leave + 1;

                        DB::table('employee_leaves_entitled')
                            ->where('emp_id', $emp_id)
                            ->update(['compensatory_leave' => $compensatory_leave]);

                        DB::table('compensatory_leave_logs')
                            ->insert(['emp_id'=>$emp_id,
                                'create_date'=>$scriptDate,
                                'expire_date'=>$expire_date,
                                'entry_date'=>$currentDate,
                                'check_expiry_status'=>'Alive']);

                        DB::commit();

                        echo "Success";

                    } catch (\Exception $e) {
                        DB::rollBack();

                        echo "Failed";

                    }

                }
            }

        }

    }


    public function companCheckExpiry(Request $request){
        $currentDate =  Carbon::now('Asia/Karachi')->format('Y-m-d');

        $checkExpiry = DB::table('compensatory_leave_logs')
            ->select('*')
            ->where('expire_date','=', $currentDate)
            ->whereNull('leave_status')
            ->get();

        //dd($checkExpiry,$currentDate);

        if($checkExpiry !== null){

            foreach ($checkExpiry as $key => $val) {

                $emp_id = $val->emp_id;

                $checkEntitledLeaves = DB::table('employee_leaves_entitled')
                    ->select('emp_id','compensatory_leave')
                    ->where('emp_id',$emp_id)->first();

                $newBalance = $checkEntitledLeaves->compensatory_leave - 1;

                try {
                    DB::beginTransaction();

                    DB::table('employee_leaves_entitled')
                        ->where('emp_id',$emp_id)
                        ->update(['compensatory_leave'=>$newBalance]);

                    DB::table('compensatory_leave_logs')
                        ->where('expire_date','=', $currentDate)
                        ->whereNull('leave_status')
                        ->update(['check_expiry_status'=>'Expired']);

                    DB::commit();

                } catch (\Exception $e) {
                    DB::rollBack();

                }

            }

        }


    }


    public function cnicExpiry(Request $request){

        $connection = fsockopen('smtp.gmail.com', 587, $errno, $errstr, 30); // Use port 587 for TLS

        if (!$connection) {
            echo "Error: $errstr ($errno)\n";
        } else {
            echo "Connected to smtp.gmail.com.\n";

            $query = DB::select("SELECT e.emp_id, e.emp_name, e.nic_expiry_date, e.emp_status, p.project
                    FROM employees e
                    JOIN projects p ON p.project_id = e.project_id
                    WHERE e.emp_status = 'Active'
                    AND nic_expiry_date <= to_date(sysdate)
                    ORDER BY project");

            //Mail::to('waqar.uddin@hamdard.edu.pk')->send(new CnicExpiry($query));
            //Mail::to('dr.hrm@hamdard.edu.pk')->send(new CnicExpiry($query));

            fclose($connection);
        }

    }


    public function contractExpiry(Request $request){

        $connection = fsockopen('smtp.gmail.com', 587, $errno, $errstr, 30); // Use port 587 for TLS

        if (!$connection) {
            echo "Error: $errstr ($errno)\n";
        } else {
            echo "Connected to smtp.gmail.com.\n";

            $query = DB::select("SELECT e.emp_id, e.emp_name, e.from_date, e.to_date, e.emp_status, p.project
                    FROM employees e
                    JOIN projects p ON p.project_id = e.project_id
                    WHERE e.emp_status = 'Active'
                    AND to_date <= to_date(sysdate)");

            Mail::to('waqar.uddin@hamdard.edu.pk')->send(new ContractExpiry($query));

            fclose($connection);
        }

    }


    public function att_api(){
        return view('welcome_test');
    }


    public function att_api_post(Request $request){

        $dates = date('Y/m/d', strtotime($request->input('Dates')));
        $dates_to = date('Y/m/d', strtotime($request->input('DatesTo')));

        // Step 1: Retrieve all active employees
        $activeEmployees = DB::table('employees')
            ->select('emp_id')
            ->where('salary_status', 'Active')
            ->get();

        // Step 2: Fetch attendance data from API
        $curl = curl_init();

        $payload = json_encode([
            "Dates" => $dates,
            "DatesTo" => $dates_to,
        ]);

        curl_setopt_array($curl, array(
            CURLOPT_URL => 'http://124.29.249.6:30073/API/Product/read.php?action=allempdaterange248',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => $payload,
            CURLOPT_HTTPHEADER => array(
                'Content-Type: application/json'
            ),
        ));

        $response = curl_exec($curl);
        $res = json_decode($response);
        curl_close($curl);

        // Group the API response by enrollid
        $groupedData = [];
        if (isset($res->data)) {
            foreach ($res->data as $item) {
                $enrollid = $item->enrollid;
                if (!isset($groupedData[$enrollid])) {
                    $groupedData[$enrollid] = [];
                }
                $groupedData[$enrollid][] = $item;
            }
        }

        // Step 3: Loop through all active employees and process attendance
        foreach ($activeEmployees as $employee) {
            $emp_id = $employee->emp_id;
            $currentDay = Carbon::now()->format('l'); // Get the current day name (e.g., "Monday")

            // Check if this employee has attendance in the API response
            if (isset($groupedData[$emp_id])) {
                $records = $groupedData[$emp_id];
                $firstRecord = reset($records); // Get the first attendance record
                $lastRecord = end($records);   // Get the last attendance record

                $att_date = Carbon::parse($firstRecord->arrive_time);
                $attend_date = $att_date->format('Y-m-d');
                $current_time_in = date('H:i', strtotime($firstRecord->arrive_time));
                $current_time_out = date('H:i', strtotime($lastRecord->arrive_time));
                $machine_id = $firstRecord->series;
            } else {
                // No attendance found for this employee
                $attend_date = $dates; // Use the requested date
                $current_time_in = null;
                $current_time_out = null;
                $machine_id = null;
            }

            // Get expected timings from `employees_timings` table
            $dr = DB::table('employees_timings')
                ->select('day_name', 'time_in', 'time_out', 'emp_id')
                ->where('emp_id', $emp_id)
                ->where('day_name', $currentDay)
                ->first();

            $record = [
                'attend_date' => $attend_date,
                'time_in' => $dr->time_in ?? '', // Use expected time_in or empty
                'time_out' => $dr->time_out ?? '', // Use expected time_out or empty
                'current_time_in' => $current_time_in ?? '', // Use actual time_in or empty
                'current_time_out' => $current_time_out ?? '', // Use actual time_out or empty
                'emp_id' => $emp_id,
                'machine_id' => $machine_id ?? '',
            ];

            // Step 4: Insert attendance record into the database
            DB::table('employees_attendance_auto')->insert($record);
        }


    }


    public function empRightsApproval(Request $request){

        $query = DB::select("select era.emp_id, e.emp_name, ed.designation, f.faculty, p.project, era.page_no, ar.responsibility
    from employee_rights_approval era, employees e, all_rights ar, emp_designation ed, faculties f, projects p
    where era.emp_id = e.emp_id and era.page_no = ar.page_no and e.designation_id = ed.designation_id and e.project_id = p.project_id
    and e.faculty_id = f.faculty_id and era.status = 'Pending'");

        return view('emp_rights_approval')->with(['data' => $query]);
    }


    public function empRightsApprovalRegistrar(Request $request)
    {
        $emp_id = $request->input('emp_id');
        $page_no = $request->input('page_no');
        $userprofile = session()->get('userinfo');

        $getData = DB::table('employee_rights_approval')
            ->where('emp_id', $emp_id)
            ->where('page_no', $page_no)
            ->first();

        $postData['emp_id'] = $getData->emp_id;
        $postData['page_no'] = $getData->page_no;
        $postData['view_right'] = $getData->view_right;
        $postData['insert_right'] = $getData->insert_right;
        $postData['update_right'] = $getData->update_right;
        $postData['delete_right'] = $getData->delete_right;
        $postData['sort_no'] = $getData->sort_no;
        $postData['short_name'] = $getData->short_name;
        $postData['bar_choice'] = $getData->bar_choice;
        $postData['entry_user'] = $getData->entry_user;
        $postData['role_id'] = $getData->role_id;
        $postData['cms_lock'] = $getData->cms_lock;

        DB::table('employee_rights')->insert($postData);

        $post['status'] = 'Approved';
        $post['approval_date'] = date('Y-m-d');

        DB::table('employee_rights_approval')
            ->where('emp_id', $emp_id)
            ->where('page_no', $page_no)
            ->update($post);

        DB::table('employee_rights_approval_log')->insert(
            [
                'emp_id' => $emp_id,
                'page_no' => $page_no,
                'view_right' => 'Y',
                'insert_right' => 'Y',
                'update_right' => 'Y',
                'delete_right' => 'Y',
                'cms_lock' => 1,
                'entry_user' => $userprofile->emp_id,
                'approved_by' => '1004736',
                'status' => 'Approved'
            ]
        );

        return 'Y';
    }


    public function setPageStatus(Request $request){

        $req = $request->all();

        $password = 'abc123';

        if (in_array($request->appointment_nature_id, ['7', '9', '6'])) {
            $emp_id = DB::table('employees')->where('appointment_nature_id', $request->appointment_nature_id)->where('EMP_ID', 'not like', '100%')->latest('EMP_ID')->first();
            // dd($emp_id);
        } else {
            $emp_id = DB::table('employees')->latest('EMP_ID')->first();
        }

        // Check if $emp_id is not null before accessing its properties
        if ($emp_id) {
            $id = $emp_id->emp_id + 1;
        } else {
            $id = 1;
        }


        $date = $request->dob;
        $newDate = date('Y-m-d', strtotime($date . ' + 60 years'));

        if ($request->emp_picture != null) {
            $request->validate([
                'image' => 'image|mimes:jpg|max:2048',
            ]);

            $imageName = $request->emp_id . '.' . $request->emp_picture->extension();

            $request->emp_picture->move(public_path('hr_emp_official_image'), $imageName);
            $request->emp_picture->move(public_path('profile_images'), $imageName);
        }

        if (isset($request->interest_bearing)) {
            $post['INTEREST'] = 'Y';
        } elseif (isset($request->non_interest_bearing)) {
            $post['INTEREST'] = '';
        }




        $post['EMP_ID'] = $id;
        $post['NAME_TITLE_ID'] = '6';
        $post['EMP_NAME'] = 'Raza';
        $post['FATHER_NAME'] = 'Abid';
        $post['DOB'] = '1992-01-15';
        $post['NIC'] = '42010167289885';
        $post['NIC_EXPIRY_DATE'] = '2028-12-15';
        $post['RELIGION'] = 'Islam';
        $post['CELL_NO'] = '00000';
        $post['HOUSE_PHONE_NO'] = '';
        $post['OFFICIAL_EMAIL'] = '';
        $post['PERSONAL_EMAIL'] = '';
        $post['GENDER'] = 'Male';
        $post['MARITAL_STATUS'] = 'Single';
        $post['BLOOD_GROUP_ID'] = '1';
        $post['MACHINE_ID'] = $id;
        $post['APPOINTMENT_DATE'] = '2025-04-15';
        $post['CONFIRMATION_DATE'] = '2025-04-15';
        $post['EMP_STATUS'] = 'Active';
        $post['ADMIN_USER'] = 'Y';
        $post['IS_ADMIN'] = 'Y';
        $post['UMS_INSTITUTE'] = 'ADMIN';
        $post['PASSWORD'] = '45439BCE577A8EFE18FC60447B14EADF';
        $post['SALARY_STATUS'] = 'Active';
        $post['OTP_STATUS'] = 'N';
        $post['GOOGLE_AUTH'] = 'N';


        $post['WORKING_STATUS'] = 'Working';
        $post['CATEGORY'] = 'Non Teaching';
        $post['MEDICAL_POLICY'] = 'Plan A';
        $post['HOD'] = '11213';
        $post['GROSS_SALARY'] = '60000';
        $post['PROJECT_ID'] = '1';
        $post['GRADE'] = '1';
        $post['PAYSCALE'] = '1';
        $post['PROVINCE_ID'] = '1';
        $post['CITY_ID'] = '20';
        $post['NATIONALITY_ID'] = '1';
        $post['PERMANENT_ADDRESS'] = '1';
        $post['CURRENT_ADDRESS'] = '1';

        $post['FACULTY_ID'] = '1';

        $post['DEPARTMENT_ID'] = '260';
        $post['QUALIFICATION_ID'] = '17';
        $post['SUB_ID'] = '74';
        $post['INSTITUTE'] = 'aa';
        $post['GPA_PERCENTAGE'] = '3';
        $post['WEB_PASSWORD'] = md5($password);
        $post['INITIAL_JOINING_DATE'] = '2025-04-15';
        $post['TYPE'] = 'Fulltime';
        $post['APPOINTMENT_NATURE_ID'] = '4';
        $post['FROM_DATE'] = '';
        $post['TO_DATE'] = '';
        $post['DESIGNATION_ID'] = '169';
        $post['VACCINE'] = "P";
        $post['WEB_ACCESS'] = "Y";
        $post['MASTER_PASSWORD'] = '0f61710d290af7816c60f2880e96d612';


        DB::table('employees')->insert($post);


        dd($post,$password);

    }


}
