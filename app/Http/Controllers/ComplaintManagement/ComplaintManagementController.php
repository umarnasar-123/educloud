<?php

namespace App\Http\Controllers\ComplaintManagement;

use App\Http\Controllers\Controller;
use App\Models\ComplaintType;
use App\Models\EmpDefaultTiming;
use Exception;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\AllTicketsExport;
use App\Models\Employee;
use App\Models\TicketInformation;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Helpers\NotificationHelper;
class ComplaintManagementController extends Controller
{
    public function complaintType()
    {

        $complaint_type = DB::select("select complaint_type_id,complaint_category,complaint_type,status,complaint_for,
            (select count(*) from complaint_agents where complaint_type_id=a.complaint_type_id) No_of_Agents,
            (select count(*) from Complaint_Approval_Authorities where complaint_type_id=a.complaint_type_id) No_of_approval_authorities
            from complaint_types a order by complaint_type");

        return view("complaint_management.complaint_type.complaint_type_list")->with(['complaint_type' => $complaint_type]);
    }

    public function complaintTypeCreate()
    {
        $data = ComplaintType::latest('complaint_type_id')->first();
        $tesla = $data->complaint_type_id + 1;

        return view("complaint_management.complaint_type.complaint_type_create")->with(['tesla' => $tesla]);
    }

    public function store(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'comp_type_id' => 'required|string|max:255',
            'comp_type_name' => 'required|string|max:255',
            'cmplnt_ctgry' => 'required|string|max:255',
            'complaint_for' => 'required|string|max:255',
        ]);
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        } else {
            $clg_program = ComplaintType::create(
                [
                    'complaint_type_id' => $request->comp_type_id,
                    'complaint_type' => $request->comp_type_name,
                    'complaint_for' => $request->complaint_for,
                    'complaint_category' => $request->cmplnt_ctgry,
                    'status' => 'On',
                ]
            );

            return redirect()->back()->with('success', 'Complaint Type Created Successfully');
        }
    }

    public function complaintTypeEdit(Request $request)
    {
        $input = $request->all();
        $id = base64_decode($input['id']);
        $complaint_type_edit = DB::select("select * from complaint_types where complaint_type_id='" . $id . "'");
        return view("complaint_management.complaint_type.complaint_type_edit")->with(['complaint_type_edit' => $complaint_type_edit[0]]);
    }

    public function complaintTypeEditPost(Request $request)
    {
        $program = ComplaintType::findorfail($request->comp_type_id);

        $validator = Validator::make($request->all(), [
            'comp_type_name' => 'required|string',

        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        } else {

            $program->complaint_type = $request->comp_type_name;
            $program->complaint_for = $request->complaint_for;
            $program->complaint_category = $request->cmplnt_ctgry;
            $program->save();

            return redirect()->back()->with('success', 'Timing Updated successfully');
        }
    }

    public function complaintAgentList()
    {
        $complaint_type = DB::select("select * from complaint_types  order by complaint_type_id");

        return view("complaint_management.complaint_agents.complaint_agents_list")->with(['complaint_type' => $complaint_type]);
    }

    public function complaintAgentListAjax(Request $request)
    {
        $input = $request->all();

        $data = DB::select("select ROWIDTOCHAR(rowid) as id,complaint_type_id,agent_id,
            (select emp_name from employees where emp_id=a.agent_id) as Agent_Name,
            (select designation from employee_current_designation  where emp_id=a.agent_id) as Agent_Designation,
            (select project from projects where project_id=(select project_id from employees where emp_id=a.agent_id)) as Agent_Campus,
            (select faculty from faculties where faculty_id=(select faculty_id from employees where emp_id=a.agent_id)) as Agent_Faculty,
            (select Department_name from departments where department_id=(select department_id from employees where emp_id=a.agent_id)) as Agent_Department,
            (select emp_status from employees where emp_id=a.agent_id) as Agent_Status
            from complaint_agents a
            where complaint_type_id='" . $input['subAccId'] . "' ");

        $html = '';
        foreach ($data as $key => $val) {

            $html .= "<tr>";

            $html .= "<td>" . ++$key . "</td>";
            $html .= "  <td>" . $val->agent_id . "</td>";
            $html .= "<td>" . $val->agent_name . "</td>";
            $html .= "<td>" . $val->agent_designation . "</td>";
            $html .= "<td>" . $val->agent_campus . "</td>";
            $html .= "<td>" . $val->agent_faculty . "</td>";
            $html .= "<td>" . $val->agent_department . "</td>";
            $html .= "<td>" . $val->agent_status . "</td>";
            $html .= "<td><a href=";
            $html .= url('/complaint/agent/edit/' . base64_encode($val->id));
            $html .= " class='btn btn-primary'>Edit</a></td>";
            $html .= "</tr>";
        }

        return response()->json([
            'html' => $html,
            'status' => true,
            'code' => 201,
        ]);
    }

    public function complaintAgentEdit(Request $request)
    {
        $input = $request->all();
        dd(base64_decode($request->id));
        return view("complaint_management.complaint_agents.complaint_agents_edit");
    }

    //Complaint Approval Authorities
    public function complaintApprovalAuthorities()
    {
        $complaint_type = DB::select("select * from complaint_types  order by complaint_type_id");
        return view("complaint_management.complaint_approval_auth.complaint_approval_authorities")->with(['complaint_type' => $complaint_type]);
    }

    public function complaintApprovalAuthoritiesAjax(Request $request)
    {
        $input = $request->all();

        $data = DB::select("select ROWIDTOCHAR(rowid) as id,complaint_type_id,agent_id,
        (select emp_name from employees where emp_id=a.agent_id) as Agent_Name,
        (select designation from employee_current_designation  where emp_id=a.agent_id) as Agent_Designation,
        (select project from projects where project_id=(select project_id from employees where emp_id=a.agent_id)) as Agent_Campus,
        (select faculty from faculties where faculty_id=(select faculty_id from employees where emp_id=a.agent_id)) as Agent_Faculty,
        (select Department_name from departments where department_id=(select department_id from employees where emp_id=a.agent_id)) as Agent_Department,
        (select emp_status from employees where emp_id=a.agent_id) as Agent_Status
        from Complaint_Approval_Authorities a
        where complaint_type_id='" . $input['subAccId'] . "'");

        $html = '';
        foreach ($data as $key => $val) {

            $html .= "<tr>";

            $html .= "<td>" . ++$key . "</td>";
            $html .= "  <td>" . $val->agent_id . "</td>";
            $html .= "<td>" . $val->agent_name . "</td>";
            $html .= "<td>" . $val->agent_designation . "</td>";
            $html .= "<td>" . $val->agent_campus . "</td>";
            $html .= "<td>" . $val->agent_faculty . "</td>";
            $html .= "<td>" . $val->agent_department . "</td>";
            $html .= "<td>" . $val->agent_status . "</td>";
            $html .= "<td><a href=";
            $html .= url('/complaint/agent/edit/' . base64_encode($val->id));
            $html .= " class='btn btn-primary'>Edit</a></td>";
            $html .= "</tr>";
        }

        return response()->json([
            'html' => $html,
            'status' => true,
            'code' => 201,
        ]);
    }

    public function createComplainAgent()
    {
        $type = ComplaintType::get();
        $employee = Employee::get();

        //        echo '<pre>';
        //        foreach ($employee as $item) {
        //            print_r($item);
        //        }
        //        exit();

        return view('complaint_management.complaint_agents.complaint_agent_creates')->with(['type' => $type, 'employee' => $employee]);
    }

    public function storeComplainAgent(Request $request)
    {

        $values = array('COMPLAINT_TYPE_ID' => $request->complaint_category_id, 'AGENT_ID' => $request->emp_id);
        DB::table('COMPLAINT_AGENTS')->insert($values);
        return redirect()->route('complaint-agent-list')->with('success', 'Agent Created Successfully');
    }

    public function complaintsStatistics()
    {
        //            $complaint_list=DB::select("select * from ticket_information_View where ticket_status='Pending'  order by ticket_date desc,ticket_no desc");

        $get_user_type = DB::table('complaint_agents')
            ->where('agent_id', auth()->user()->emp_id)
            ->pluck('complaint_type_id') // Fetch only the 'complaint_type_id' as an array
            ->toArray();


        //     $complaint_list = DB::table('ticket_information_view')
        //         ->where('ticket_status', '!=', 'Closed')
        //         ->when(!empty($get_user_type), function ($query) use ($get_user_type) {
        //     return $query->whereIn('complaint_type_id', $get_user_type);
        // })
        //         //                ->where('ticket_no', '=', 2495)
        //         //                ->orderBy('ticket_date', 'desc')
        //         ->orderBy('ticket_no', 'desc')
        //         ->paginate(10);


        $complaint_list = DB::table('ticket_information_view')
            ->whereIn('ticket_no', function ($query) use ($get_user_type) {
                $query->select('ticket_no')
                    ->from('ticket_information')
                    ->when(!empty($get_user_type), function ($query) use ($get_user_type) {
                        return $query->whereIn('complaint_type_id', $get_user_type);
                    })
                    ->where('ticket_status', '!=', 'Closed')
                    ->where('ticket_no', '>', '3665');
            })
            ->orderBy('ticket_no', 'desc')
            ->paginate(10);
        // dd($complaint_list);

        //           $date = date('Y-m-d', strtotime($complaint_list[3]->ticket_date));


        //        $diff = now()->diffInDays(Carbon::parse($date));

        //        dd($complaint_list);

        return view("complaint_management.view_complaints_statistics.complaints_statistics")
            ->with(['complaint_list' => $complaint_list]);
    }

    public function searchComplian(Request $request)
    {
        $complaint_list = DB::table('ticket_information_View')
            ->where('ticket_status', '=', 'Pending')
            //                ->where('ticket_no', '=', $request->keyword)
            ->where('ticket_no', 'like', '%' . $request->keyword . '%')
            ->orWhere('ticket_owner_id', 'like', '%' . $request->keyword . '%')

            //                ->orderBy('ticket_date', 'desc')
            ->orderBy('ticket_no', 'desc')
            ->paginate(10);

        //           $date = date('Y-m-d', strtotime($complaint_list[3]->ticket_date));


        //        $diff = now()->diffInDays(Carbon::parse($date));

        //        dd($complaint_list);

        return view("complaint_management.view_complaints_statistics.complaints_statistics")
            ->with(['complaint_list' => $complaint_list]);
    }

    public function gettypes(Request $request)
    {
        $search_data = DB::table('complaint_types')->where('complaint_category', $request->complaint_category)->get();
        $output = [
            'response' => [
                'code' => 200,
                'data' => $search_data
            ]
        ];
        return response()->json($output);
    }

    public function getActionHistory(Request $request)
    {
        $ticket_history = DB::table('TICKET_PROCESSING')
            ->leftJoin('EMPLOYEES', 'EMPLOYEES.EMP_ID', '=', 'TICKET_PROCESSING.AGENT_ID')
            ->where('ticket_no', '=', $request->ticket_no)
            ->get();
        return json_encode($ticket_history);
    }

    public function resolveRequest(Request $request)
    {
        $todayDate = Carbon::now()->format('d-M-y');

        $currentTime = Carbon::now()->format('H:i');
        //
        $values = array(

            'ticket_no' => $request->ticket_no,
            'processing_type' => 'Resolved',
            'processing_date' => $todayDate,
            'processing_time' => $currentTime,
            'description' => $request->description,
            'agent_id' => Auth::user()->emp_id,
            'action_by' => 'Agent',
            'approval_agent_id' => $request->agents,
        );
        $data = DB::table('TICKET_PROCESSING')->insert($values);
        //        $data = DB::insert('insert into TICKET_PROCESSING ("ticket_no", "processing_type","processing_date","processing_time","description","agent_id","action_by","approval_agent_id" ) values  ("'.$request->agents.'", "Approval Request", "'.$todayDate.'","'.$currentTime.'", "'.$request->description.'", "'.Auth::user()->emp_id.'","Agent","'.$request->agents.'" ' );

        if ($data == true) {
            return redirect()->route('complaints-statistics')->with('success', 'Request Approve Successfully');
        }
    }

    public function approveRequest(Request $request)
    {
        $todayDate = Carbon::now()->format('d-M-y');

        $currentTime = Carbon::now()->format('H:i');
        //
        $values = array(

            'ticket_no' => $request->ticket_no,
            'processing_type' => 'Approval Request',
            'processing_date' => $todayDate,
            'processing_time' => $currentTime,
            'description' => $request->description,
            'agent_id' => Auth::user()->emp_id,
            'action_by' => 'Agent',
            'approval_agent_id' => $request->agents,
        );
        $data = DB::table('TICKET_PROCESSING')->insert($values);
        //        $data = DB::insert('insert into TICKET_PROCESSING ("ticket_no", "processing_type","processing_date","processing_time","description","agent_id","action_by","approval_agent_id" ) values  ("'.$request->agents.'", "Approval Request", "'.$todayDate.'","'.$currentTime.'", "'.$request->description.'", "'.Auth::user()->emp_id.'","Agent","'.$request->agents.'" ' );

        if ($data == true) {
            return redirect()->route('complaints-statistics')->with('success', 'Request Approve Successfully');
        }
        //        return redirect()->route('complaint-agent-list')->with('success', 'Agent Created Successfully');

        //        dd($request->agents, $request->ticket_no, $request->description,$todayDate, $currentTime);
    }

    public function complaint_list()
    {
        $tickets = DB::table('TICKET_INFORMATION')
            ->leftJoin('EMPLOYEES', 'EMPLOYEES.EMP_ID', '=', 'TICKET_INFORMATION.TICKET_OWNER_ID')
            ->where('ticket_owner_id', '=', Auth::user()->emp_id)
            ->get();
        return view('complaint_management.complaint_create.complaint_list')->with(['tickets' => $tickets]);
    }

    public function userComphistory($id)
    {
        $tickets = DB::table('TICKET_INFORMATION')
            ->where('ticket_no', '=', $id)
            ->get();

        $ticket_history = DB::table('TICKET_PROCESSING')
            ->where('ticket_no', '=', $id)
            ->leftJoin('EMPLOYEES', 'EMPLOYEES.EMP_ID', '=', 'TICKET_PROCESSING.AGENT_ID')

            ->orderBy('processing_date', 'desc')
            ->orderBy('processing_time', 'desc')

            ->get();
        return view('complaint_management.complaint_create.complaint_history')->with(['ticket_history' => $ticket_history, 'tickets' => $tickets]);
    }

    public function userMesg(Request $request)
    {
        $todayDate = Carbon::now()->format('d-M-y');

        $currentTime = Carbon::now()->format('H:i');
        //
        $values = array(

            'ticket_no' => $request->ticket_no,
            'processing_type' => 'User Message',
            'processing_date' => $todayDate,
            'processing_time' => $currentTime,
            'description' => $request->description,
            'agent_id' => Auth::user()->emp_id,
            'action_by' => 'User',
            'approval_agent_id' => '',
        );
        $data = DB::table('TICKET_PROCESSING')->insert($values);
        //        $data = DB::insert('insert into TICKET_PROCESSING ("ticket_no", "processing_type","processing_date","processing_time","description","agent_id","action_by","approval_agent_id" ) values  ("'.$request->agents.'", "Approval Request", "'.$todayDate.'","'.$currentTime.'", "'.$request->description.'", "'.Auth::user()->emp_id.'","Agent","'.$request->agents.'" ' );

        if ($data == true) {
            return redirect()->route('user-complain-history', $request->ticket_no)->with('success', 'Request Approve Successfully');
        }
    }

    public function getCampusName(Request $request)
    {
        $data = '';
        if ($request->ticket_owner_type == 'Employee') {

            $data = DB::table('employees')
                ->leftJoin('projects', 'projects.project_id', '=', 'employees.project_id')
                ->where('emp_id', '=', $request->ticket_owner_id)->get();
        } else {
            $data = DB::table('students_enrollment_vl')
                ->leftJoin('projects', 'projects.project_id', '=', 'students_enrollment_vl.campus_id')
                ->where('CODE', '=', $request->ticket_owner_id)->get();
        }

        return json_encode($data);
    }

    public function getAgents(Request $request)
    {
        $data = DB::table('COMPLAINT_APPROVAL_AUTHORITIES')
            ->leftJoin('EMPLOYEES', 'EMPLOYEES.EMP_ID', '=', 'COMPLAINT_APPROVAL_AUTHORITIES.AGENT_ID')
            ->where('COMPLAINT_TYPE_ID', '=', $request->complaint_type_id)->get();
        return json_encode($data);
    }

    public function complaint_create(Request $request)
    {
        $type = ComplaintType::distinct()->get('complaint_category');
        $data = TicketInformation::latest('ticket_no')->first();
        $tesla = $data->ticket_no + 1;
        $tes = \Carbon\Carbon::now()->format('d-M-Y');
        return view('complaint_management.complaint_create.complaint_creates')->with(['tesla' => $tesla, 'type' => $type]);
    }

    public function complaint_create_store(Request $request)
    {
        //'ticket_no','complaint_type_id','ticket_date','subject',
        //        'description','ticket_owner_type','ticket_owner_id','ticket_priority','channel',
        //        'ticket_status','ticket_process','closed_by_agent','closed_on_date','ticket_time','email','cell_no'
        $userprofile = $request->session()->get('userinfo');
        $emp_id = $userprofile->emp_id;

        TicketInformation::create([
            'ticket_no' => $request->ticket_no,
            'complaint_type_id' => '1',
            'ticket_date' => \Carbon\Carbon::now()->format('Y-M-d'),
            'subject' => $request->complaint_type,
            'description' => $request->comment,
            'ticket_owner_type' => 'Employee',
            'ticket_owner_id' => $emp_id,
            'ticket_priority' => $request->complaint_piriority,
            'channel' => 'ums',
            'ticket_status' => 'pending',
        ]);

        return redirect()->back()->with('success', 'Complaint Type Created Successfully');
    }



    public function complaint_listing(Request $request)
    {
    }


    public function complaint_transfer_store(Request $request)
    {
        //  dd($request->all());

        $todayDate = Carbon::now()->format('d-M-y');

        $currentTime = Carbon::now()->format('H:i');
        //
        $values = array(

            'ticket_no' => $request->transfer_ticket_no,
            'processing_type' => 'Task',
            'processing_date' => $todayDate,
            'processing_time' => $currentTime,
            'description' => $request->transfer_description,
            'agent_id' => Auth::user()->emp_id,
            'action_by' => 'Agent',
            'approval_agent_id' => null,
            'complaint_type_id' => $request->complaint_type_id
        );


        $data = DB::table('TICKET_PROCESSING')->insert($values);



        $data = DB::table('ticket_information')->where('ticket_no', $request->transfer_ticket_no)->update([
            'complaint_type_id' => $request->complaint_type_id,
            'ticket_status' => 'Pending',
            'ticket_process' => null,
        ]);
        return redirect()->back()->with('success', 'Complaint Transfer Successfully');
    }

    public function complaint_transfer_chat_store(Request $request)
    {
        //  dd($request->all());
        $todayDate = Carbon::now()->format('y-m-d');

        $currentTime = Carbon::now()->format('H:i');
        if ($request->type == 'Transfer_to_Department') {

            if (!isset($request->issue)) {
                return response()->json([
                    'error' => 'Select the issue',
                    'status' => false
                ]);
            }
            //   dd(isset($request->issue));

            $values = array(

                'ticket_no' => $request->ticket_no,
                'processing_type' => 'Task',
                'processing_date' => $todayDate,
                'processing_time' => $currentTime,
                'description' => $request->message,
                'agent_id' => Auth::user()->emp_id,
                'action_by' => 'Agent',
                'approval_agent_id' => null,
                'complaint_type_id' => $request->issue,
                'ums_status' => $request->type
            );
            $name = Auth::user()->emp_name;
            //  
            $html = "
      
          
          <div style='color:grey;text-align:center'>
             " . $name . " transfered  ticket to  ( " . $request->category . " ) at ($currentTime)
          </div>
     
      ";
            if (isset($request->message)) {
                $html .= "
     
         
         <div style='color:red;text-align:center'>
            $request->message
         </div>
    
     ";
            }
            $complain_emp = DB::table('complaint_approval_authorities')->where('complaint_type_id', $request->issue)->get();
            //   dd($complain_emp);

            foreach ($complain_emp as $key => $value) {
                # code...
                NotificationHelper::notification(
                    1,
                    1,
                    $value->agent_id,
                    'medium',
                    'Ticket Transfered from SFC',
                    "Ticket Transfered from student facilation center",
                    Auth::user()->emp_id
                );
            }

            // dd($html);
            $data = DB::table('TICKET_PROCESSING')->insert($values);

            $data = DB::table('ticket_information')->where('ticket_no', $request->transfer_ticket_no)->update([
                'complaint_type_id' => $request->complaint_type_id,
                'ticket_status' => 'Pending',
                'ticket_process' => 'Task',
                'transfer_complaint_id' => $request->issue
            ]);
            return response()->json([
                'html' => $html,
                'status' => true
            ]);

        } else if ($request->type == 'Send') {
            if (isset($request->message)) {
                $values = array(

                    'ticket_no' => $request->ticket_no,
                    'processing_type' => 'Task',
                    'processing_date' => $todayDate,
                    'processing_time' => $currentTime,
                    'description' => $request->message,
                    'agent_id' => Auth::user()->emp_id,
                    'action_by' => 'Agent',
                    'approval_agent_id' => null,
                    'complaint_type_id' => $request->issue,
                    'ums_status' => $request->type
                );
                $name = Auth::user()->emp_name;
                $img = 'https://ums.hamdard.edu.pk/public/profile_images/' . Auth::user()->emp_id . '.jpg';
                $html = '
        <div class="msg right-msg">
            <div class="msg-img" style="background-image: url(' . $img . ')">
            </div>
    
            <div class="msg-bubble">
                <div class="msg-info">
                    <div class="msg-info-name">
                        ' . $name . '
                    </div>
                    <div class="msg-info-time"> ' . $currentTime . '</div>
                </div>
    
                <div class="msg-text">
                    ' . $request->message . '
                </div>
            </div>
        </div>
    ';
                $data = DB::table('TICKET_PROCESSING')->insert($values);

                $data = DB::table('ticket_information')->where('ticket_no', $request->transfer_ticket_no)->update([
                    'complaint_type_id' => $request->complaint_type_id,
                    'ticket_status' => 'Pending',
                    // 'ticket_process' => 'Task',
                ]);
                return response()->json([
                    'html' => $html,
                    'status' => true
                ]);
            } else {
                return response()->json([

                    'status' => false
                ]);
            }

        } else if ($request->type == 'Approval Request') {
            if (isset($request->approve_emp)) {


                $values = array(

                    'ticket_no' => $request->ticket_no,
                    'processing_type' => 'Approval Request',
                    'processing_date' => $todayDate,
                    'processing_time' => $currentTime,
                    'description' => $request->message,
                    'agent_id' => Auth::user()->emp_id,
                    'action_by' => 'Agent',
                    'approval_agent_id' => $request->approve_emp,
                    // 'complaint_type_id' => $request->issue,
                    'ums_status' => $request->type
                );
                $name = Auth::user()->emp_name;
                $name1 = DB::table('employees')->where('emp_id', $request->approve_emp)->pluck('emp_name')->first();
                NotificationHelper::notification(
                    1,
                    1,
                    $request->approve_emp,
                    'medium',
                    'Approval Request',
                    $name . ' Need Approval for ticket no# ' . $request->ticket_no,
                    Auth::user()->emp_id
                );

                $html = "
      
          
          <div style='color:red;text-align:center'>
             " . $name . " ask approval for this  ticket from  <b> ( " . $name1 . " ) </b> at ($currentTime)
          </div>
     
      ";
                if (isset($request->message)) {
                    $html .= "
      
          
          <div style='color:red;text-align:center'>
             $request->message
          </div>
     
      ";
                }

                $data = DB::table('TICKET_PROCESSING')->insert($values);

                $data = DB::table('ticket_information')->where('ticket_no', $request->transfer_ticket_no)->update([
                    'complaint_type_id' => $request->complaint_type_id,
                    'ticket_status' => 'Pending',
                    'ticket_process' => 'Approval Request',
                    // 'approval_id' => $request->approve_emp,
                ]);
                return response()->json([
                    'html' => $html,
                    'status' => true
                ]);
            }
        } else if ($request->type == 'Transfer_to_Employee') {
            $values = array(

                'ticket_no' => $request->ticket_no,
                'processing_type' => 'Task',
                'processing_date' => $todayDate,
                'processing_time' => $currentTime,
                'description' => $request->message,
                'agent_id' => Auth::user()->emp_id,
                'action_by' => 'Agent',
                'assign_to' => $request->transfer_emp,
                // 'complaint_type_id' => $request->issue,
                'ums_status' => $request->type
            );
            $name = Auth::user()->emp_name;
            $name1 = DB::table('employees')->where('emp_id', $request->transfer_emp)->pluck('emp_name')->first();
            NotificationHelper::notification(
                1,
                1,
                $request->transfer_emp,
                'medium',
                'Ticket Recieved',
                'Direct ticket transfer from ' . $name,
                Auth::user()->emp_id
            );
            $html = "
      
          
          <div style='color:grey;text-align:center'>
             " . $name . " transfered ticket to  <strong> ( " . $name1 . " ) </strong> at ($currentTime)
          </div>
     
      ";
            if (isset($request->message)) {
                $html .= "
      
          
          <div style='color:grey;text-align:center'>
             $request->message
          </div>
     
      ";
            }

            $data = DB::table('TICKET_PROCESSING')->insert($values);

            $data = DB::table('ticket_information')->where('ticket_no', $request->transfer_ticket_no)->update([
                'complaint_type_id' => $request->complaint_type_id,
                'ticket_status' => 'Pending',
                'ticket_process' => 'Task',
                // 'approval_id' => $request->approve_emp,
            ]);
            return response()->json([
                'html' => $html,
                'status' => true
            ]);
        } else if ($request->type == 'Resolved') {
            $values = array(

                'ticket_no' => $request->ticket_no,
                'processing_type' => 'Resolved',
                'processing_date' => $todayDate,
                'processing_time' => $currentTime,
                'description' => $request->message,
                'agent_id' => Auth::user()->emp_id,
                'action_by' => 'Agent',
                // 'assign_to' => $request->transfer_emp,
                // 'complaint_type_id' => $request->issue,
                'ums_status' => $request->type
            );
            $name = Auth::user()->emp_name;
            // $name1 = DB::table('employees')->where('emp_id',$request->transfer_emp)->pluck('emp_name')->first();

            $html = "
      
          
          <div style='color:white;text-align:center ; background-color:green; padding;5px '>
           Issue is resolved by   " . $name . "
          </div>
     
      ";
            if (isset($request->message)) {
                $html .= "
      
          
          <div style='color:grey;text-align:center'>
             $request->message
          </div>
     
      ";
            }

            $data = DB::table('TICKET_PROCESSING')->insert($values);

            $data = DB::table('ticket_information')->where('ticket_no', $request->transfer_ticket_no)->update([
                'complaint_type_id' => $request->complaint_type_id,
                'ticket_status' => 'Closed',
                'ticket_process' => 'Resolved',
                // 'approval_id' => $request->approve_emp,
            ]);
            return response()->json([
                'html' => $html,
                'status' => true
            ]);
        } else if ($request->type == 'Approve') {
            $check = DB::table('ticket_processing')->where('ticket_no', $request->ticket_no)->where('approval_agent_id', Auth::user()->emp_id)->first();
            // dd($check);
            if (isset($check)) {


                $values = array(

                    'ticket_no' => $request->ticket_no,
                    'processing_type' => 'Approve',
                    'processing_date' => $todayDate,
                    'processing_time' => $currentTime,
                    'description' => $request->message,
                    'agent_id' => Auth::user()->emp_id,
                    'action_by' => 'Agent',
                    'ums_status' => $request->type
                );
                $name = Auth::user()->emp_name;
                // $name1 = DB::table('employees')->where('emp_id',$request->transfer_emp)->pluck('emp_name')->first();

                $html = "
      
          
          <div style='color:green;text-align:center'>
            Request Approved by " . $name . "
          </div>
     
      ";
                if (isset($request->message)) {
                    $html .= "
      
          
          <div style='color:green;text-align:center'>
             ($request->message)
          </div>
     
      ";
                }

                $data = DB::table('TICKET_PROCESSING')->insert($values);

                $data = DB::table('ticket_information')->where('ticket_no', $request->transfer_ticket_no)->update([
                    'complaint_type_id' => $request->complaint_type_id,
                    'ticket_status' => 'Pending',
                    'ticket_process' => 'Approve',
                    // 'approval_id' => $request->approve_emp,
                ]);
                return response()->json([
                    'html' => $html,
                    'status' => true
                ]);
            } else {
                return response()->json([
                    'error' => 'You cannot approve',
                    'status' => false
                ]);
            }
        }

        //




    }

   public function transfer(Request $request)
{
    $todayDate = Carbon::now()->format('Y-m-d');
    $currentTime = Carbon::now()->format('H:i');

    // dd($todayDate );
    try {
        DB::beginTransaction();

        foreach ($request->ticket_nos as $key => $ticket_no) {
            $values = [
                'ticket_no'        => $ticket_no, // use $ticket_no here, not $request->ticket_no
                'processing_type'  => 'Task',
                'processing_date'  => $todayDate,
                'processing_time'  => $currentTime,
                'description'      => $request->message,
                'agent_id'         => Auth::user()->emp_id,
                'action_by'        => 'Agent',
                'assign_to'        => $request->emp_id,
                'ums_status'       => 'Transfer_to_Employee',
            ];

            // Send notification
            NotificationHelper::notification(
                1,
                1,
                $request->emp_id,
                'medium',
                'Ticket Received',
                'Direct ticket transfer from ' . Auth::user()->emp_name,
                Auth::user()->emp_id
            );

            // Insert into TICKET_PROCESSING
            DB::table('TICKET_PROCESSING')->insert($values);

            // Update ticket status
            DB::table('ticket_information')
                ->where('ticket_no', $ticket_no)
                ->update([
                    'complaint_type_id' => 52,
                    'ticket_status'     => 'Pending',
                    'ticket_process'    => 'Task',
                ]);
        }

        DB::commit();

        return response()->json([
            'success' => true
        ]);
    } catch (Exception $e) {
        DB::rollBack();

        return response()->json([
            'success'  => false,
            'message' => 'Transfer failed: ' . $e->getMessage(),
        ], 500);
    }
}
    public function exportAllTickets()
    {
        // Get base tickets
        $tickets = DB::table('ticket_information')
            ->join('students_enrollment', 'students_enrollment.student_id', '=', 'ticket_information.ticket_owner_id')
            ->join('students_enrollment_report', 'students_enrollment_report.student_id', '=', 'students_enrollment.student_id')
            ->where('ticket_information.ticket_owner_type', 'Student')
            ->select(
                'ticket_information.ticket_no',
                'students_enrollment.student_id',
                'students_enrollment.student_name',
                'ticket_information.description',
                'students_enrollment_report.department',
                'ticket_information.ticket_date',
                'ticket_information.ticket_time',
                'ticket_information.ticket_status'
            )
            ->distinct()
            ->get();

        $finalTickets = [];

        foreach ($tickets as $ticket) {
            $status = $ticket->ticket_status;

            if ($status == 'Closed') {
                $ticket_status = 'Resolved';
            } else {
                $progress = DB::table('ticket_processing')
                    ->where('ticket_no', $ticket->ticket_no)
                    ->where(function ($query) {
                        $query->whereNotNull('complaint_type_id')
                            ->orWhereNotNull('assign_to');
                    })
                    ->exists();

                $ticket_status = $progress ? 'In-Progress' : 'Pending';
            }

            $finalTickets[] = [
                'ticket_no' => $ticket->ticket_no,

                'student_id' => $ticket->student_id,
                'student_name' => $ticket->student_name,
                'description' => $ticket->description,
                'department' => $ticket->department,
                'ticket_date' => $ticket->ticket_date,
                'ticket_time' => $ticket->ticket_time,
                'ticket_status' => $ticket_status,
            ];
        }

        return Excel::download(new AllTicketsExport($finalTickets), 'all_tickets.xlsx');
    }
    public function complaint_tickets()
    {
        $tickets = DB::table('ticket_information')
            ->join('students_enrollment', 'students_enrollment.student_id', '=', 'ticket_information.ticket_owner_id')

            ->join('students_enrollment_report', 'students_enrollment_report.student_id', '=', 'students_enrollment.student_id')
            ->where('ticket_owner_type', 'Student')
            ->whereIn('ticket_status', ['Pending', 'Open'])
            ->orderBy('ticket_date', 'Desc')
            ->select('ticket_information.*', 'students_enrollment.student_id', 'students_enrollment.student_name', 'students_enrollment_report.class_code', 'students_enrollment_report.department')
            ->get();

        $resolved_tickets = DB::table('ticket_information')
            ->join('students_enrollment', 'students_enrollment.student_id', '=', 'ticket_information.ticket_owner_id')
            ->where('ticket_information.ticket_owner_type', 'Student')
            ->where('ticket_information.ticket_status', 'Closed')
            ->orderBy('ticket_information.ticket_date', 'Desc')
            ->get();

        foreach ($resolved_tickets as $key => $value) {
            $value->processing_date = DB::table('ticket_processing')
                ->where('ticket_no', $value->ticket_no)
                ->where('processing_type', 'Resolved')
                ->pluck('processing_date')
                ->first();
        }

        // Sort the tickets by processing_date
        $sorted_tickets = $resolved_tickets->sortBy(function ($ticket) {
            return $ticket->processing_date;
        });

        // Convert the sorted collection back to an array if necessary
        $resolved_tickets = $sorted_tickets->values()->all();


        $pending_tickets = [];
        $progress_tickets = [];

        foreach ($tickets as $key => $value) {

            $check = DB::table('ticket_processing')
                ->where('ticket_no', $value->ticket_no)
                ->where(function ($query) {
                    $query->whereNotNull('complaint_type_id')
                        ->orWhereNotNull('assign_to');
                })
                ->first();

            if ($check) {

                $progress_tickets[$key]['ticket_no'] = $value->ticket_no;
                $progress_tickets[$key]['student_id'] = $value->student_id;
                $progress_tickets[$key]['student_name'] = $value->student_name;
                $progress_tickets[$key]['description'] = $value->description;
                $progress_tickets[$key]['department'] = $value->department;
                $progress_tickets[$key]['class_code'] = $value->class_code;
                $progress_tickets[$key]['ticket_date'] = $value->ticket_date;
                $progress_tickets[$key]['ticket_time'] = $value->ticket_time;
                $progress_tickets[$key]['t_ticket_date'] = $check->processing_date;
                $progress_tickets[$key]['t_ticket_time'] = $check->processing_time;
                $progress_tickets[$key]['ticket_priority'] = $value->ticket_priority;
                $progress_tickets[$key]['assign_to'] = isset($check->assign_to) ? DB::table('employees')->where('emp_id', $check->assign_to)->pluck('emp_name')->first() : null;

                if (isset($check->complaint_type_id)) {
                    $query = DB::table('complaint_types')
                        ->where('complaint_type_id', $check->complaint_type_id)
                        ->select('complaint_category')->get();

                    $category = '';

                    foreach ($query as $key1 => $value1) {
                        if (isset($value1->complaint_category)) {
                            $complaint[$key1] = $value1->complaint_category;
                        }
                        # code...
                    }

                    $progress_tickets[$key]['complaint_category'] = implode(',', $complaint);


                }
                // $progress_tickets[$key]['complaint_category'] = $value->complaint_category;
            } else {
                $pending_tickets[$key]['ticket_no'] = $value->ticket_no;
                $pending_tickets[$key]['student_id'] = $value->student_id;
                $pending_tickets[$key]['student_name'] = $value->student_name;
                $pending_tickets[$key]['description'] = $value->description;
                $pending_tickets[$key]['department'] = $value->department;
                $pending_tickets[$key]['class_code'] = $value->class_code;
                $pending_tickets[$key]['ticket_date'] = $value->ticket_date;
                $pending_tickets[$key]['ticket_time'] = $value->ticket_time;
                $pending_tickets[$key]['ticket_priority'] = $value->ticket_priority;

                // $pending_tickets[$key]['complaint_category'] = $value->complaint_category;
            }
            # code...
        }
        usort($progress_tickets, function ($a, $b) {
            return strtotime($b['t_ticket_date']) <=> strtotime($a['t_ticket_date']);
        });
        //  dd( $progress_tickets);
        // dd()
        // dd()
        return view('ticket.list', compact('pending_tickets', 'resolved_tickets', 'progress_tickets'));
    }

    public function complaint_tickets_agent()
    {
        $tickets = DB::table('ticket_information')
            ->join('students_enrollment', 'students_enrollment.student_id', '=', 'ticket_information.ticket_owner_id')
            ->join('ticket_processing', 'ticket_processing.ticket_no', '=', 'ticket_information.ticket_no')
            ->leftJoin('complaint_approval_authorities', 'complaint_approval_authorities.complaint_type_id', '=', 'ticket_processing.complaint_type_id')
            ->where('ticket_owner_type', 'Student')
            ->whereIn('ticket_status', ['Pending', 'Reopen'])

            ->where(function ($query) {
                $query->where(function ($subQuery) {
                    // Condition for "Transferred from SFC"
                    $subQuery->where('complaint_approval_authorities.agent_id', Auth::user()->emp_id);
                })->orWhere(function ($subQuery) {
                    // Condition for "Direct transfer to you"
                    $subQuery->where('ticket_processing.assign_to', Auth::user()->emp_id);
                });
            })
            ->where('ticket_processing.processing_type', 'Task')
            ->select(
                'ticket_information.*',
                'ticket_processing.agent_id',
                'ticket_processing.processing_date',

                'students_enrollment.student_name',
                'students_enrollment.student_id',
                DB::raw("CASE 
        WHEN ticket_processing.agent_id = " . Auth::user()->emp_id . " THEN 'Transferred from'
                    WHEN complaint_approval_authorities.agent_id = " . Auth::user()->emp_id . " THEN 'Transferred from SFC'
                    
                    WHEN ticket_processing.assign_to = " . Auth::user()->emp_id . " THEN 'Direct Transferred'
                    ELSE NULL
                 END AS ticket_sending_status")
            )
            ->orderBy('ticket_date', 'Desc')
            ->distinct()
            ->get();

        $pending_tickets = [];
        $in_progress_tickets = [];

        foreach ($tickets as $key => $value) {

            $check_transfer = DB::table('ticket_processing')
                ->where('ticket_no', $value->ticket_no)
                ->where('agent_id', Auth::user()->emp_id)
                ->where(function ($query) {
                    $query->where('ums_status', 'Transfer_to_Department')
                        ->orWhere('ums_status', 'Transfer_to_Employee');
                })
                ->get();
            // dd($check_transfer[0]->processing_date);

            if (isset($check_transfer[0]->processing_date)) {
                $in_progress_tickets[$key]['ticket_no'] = $value->ticket_no;
                $in_progress_tickets[$key]['student_id'] = $value->student_id;
                $in_progress_tickets[$key]['student_name'] = $value->student_name;
                $in_progress_tickets[$key]['description'] = $value->description;
                $in_progress_tickets[$key]['ticket_time'] = $value->ticket_time;
                $in_progress_tickets[$key]['ticket_date'] = $value->ticket_date;
                $processingDate = Carbon::parse($check_transfer[0]->processing_date);
                $formattedDate = $processingDate->format('d-M-y');
                $currentDate = Carbon::now();
                $formattedDate1 = $currentDate->format('d-M-y');
                // dd($value->ticket_no);
                // dd($formattedDate1);
                $parsedProcessingDate = Carbon::createFromFormat('d-M-y', $formattedDate);
                $parsedCurrentDate = Carbon::createFromFormat('d-M-y', $formattedDate1);

                // Calculate the difference in days
                $diffInDays = $parsedCurrentDate->diffInDays($parsedProcessingDate);
                // dd($diffInDays );    
                $in_progress_tickets[$key]['t_days'] = $diffInDays;
                $in_progress_tickets[$key]['transfer_date'] = $formattedDate;
                // dd( $in_progress_tickets[$key]['transfer_date']);
                if (isset($check_transfer[0]->assign_to)) {
                    $in_progress_tickets[$key]['transfer_to'] = DB::table('employees')->where('emp_id', $check_transfer[0]->assign_to)->pluck('emp_name')->first();


                } else {
                    // dd($check_transfer[0]);
                    $in_progress_tickets[$key]['transfer_to'] = DB::table('complaint_types')->where('complaint_type_id', $check_transfer[0]->complaint_type_id)->pluck('complaint_category')->first();

                }




            } else {
                $pending_tickets[$key]['ticket_no'] = $value->ticket_no;
                $pending_tickets[$key]['student_id'] = $value->student_id;
                $pending_tickets[$key]['student_name'] = $value->student_name;
                $pending_tickets[$key]['description'] = $value->description;
                $pending_tickets[$key]['ticket_time'] = $value->ticket_time;
                $pending_tickets[$key]['ticket_date'] = $value->ticket_date;
                $pending_tickets[$key]['ticket_sending_status'] = $value->ticket_sending_status;






                $processingDate = Carbon::parse($value->ticket_date);
                $currentDate = Carbon::now();
                $pending_tickets[$key]['delay_days'] = $currentDate->diffInDays($processingDate);

                if ($value->ticket_sending_status == 'Direct Transferred') {
                    $name = DB::table('employees')->where('emp_id', $value->agent_id)->pluck('emp_name')->first();
                    $pending_tickets[$key]['ticket_sending_status'] = $value->ticket_sending_status . ' from ' . $name;
                    # code...
                } elseif ($value->ticket_sending_status == 'Transferred from') {
                    $name = DB::table('employees')->where('emp_id', $value->agent_id)->pluck('emp_name')->first();
                    $pending_tickets[$key]['ticket_sending_status'] = $value->ticket_sending_status . ' ' . $name;
                }
            }



            # code...
        }

        // dd($pending_tickets);
        $resolved_tickets = DB::table('ticket_information')
            ->join('students_enrollment', 'students_enrollment.student_id', '=', 'ticket_information.ticket_owner_id')
            ->join('ticket_processing', 'ticket_processing.ticket_no', '=', 'ticket_information.ticket_no')
            ->leftJoin('complaint_approval_authorities', 'complaint_approval_authorities.complaint_type_id', '=', 'ticket_processing.complaint_type_id')
            ->where('ticket_owner_type', 'Student')
            ->where('ticket_status', 'Closed')
            ->where('ticket_processing.agent_id', Auth::user()->emp_id)
            // ->where('ticket_processing.processing_type', 'Resolved')
            ->select(
                'ticket_information.*',
                'ticket_processing.agent_id',

                'students_enrollment.student_name',
                'students_enrollment.student_id',

            )
            ->orderBy('ticket_date', 'Desc')
            ->distinct()
            ->get();

        $approve_tickets = DB::table('ticket_information')
            ->join('students_enrollment', 'students_enrollment.student_id', '=', 'ticket_information.ticket_owner_id')
            ->join('ticket_processing', 'ticket_processing.ticket_no', '=', 'ticket_information.ticket_no')
            ->leftJoin('complaint_approval_authorities', 'complaint_approval_authorities.complaint_type_id', '=', 'ticket_processing.complaint_type_id')
            ->where('ticket_owner_type', 'Student')
            ->where('ticket_status', 'Pending')
            ->where('ticket_processing.approval_agent_id', Auth::user()->emp_id)
            ->where('ticket_information.ticket_process', '!=', 'Approve')

            ->where('ticket_processing.processing_type', 'Approval Request')
            ->select(
                'ticket_information.*',
                'ticket_processing.agent_id',

                'students_enrollment.student_name',
                'students_enrollment.student_id',

            )
            ->orderBy('ticket_date', 'Desc')
            ->distinct()
            ->get();

        foreach ($approve_tickets as $key => $value) {

            $name = DB::table('employees')->where('emp_id', $value->agent_id)->pluck('emp_name')->first();
            $value->approval_request = 'Request from ' . $name;
            # code...
        }

        // dd($pending_tickets);
        // $resolved_tickets = DB::table('ticket_information')
        // ->join('students_enrollment','students_enrollment.student_id','=','ticket_information.ticket_owner_id')
        // ->where('ticket_owner_type', 'Student')

        // ->where('ticket_status', 'Closed')
        // ->orderBy('ticket_date','Desc')
        // ->get();
        // dd()
        return view('ticket.hod', compact('pending_tickets', 'in_progress_tickets', 'resolved_tickets', 'approve_tickets'));
    }


}
