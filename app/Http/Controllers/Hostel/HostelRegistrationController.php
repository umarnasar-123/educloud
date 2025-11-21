<?php

namespace App\Http\Controllers\Hostel;

use Auth;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use App\Models\Students\StudentEnrollment;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;
use Illuminate\Http\Request;

class HostelRegistrationController extends Controller
{
    //
    public function index()
    {
        $hostel = [];
        $data = [];
        return view('hostel.student_registration.student_hostel_registration', [
            'hostel' => $hostel, 'data' => $data
        ]);
    }
    public  function getHostelStatus(Request $request)
    {
        //        dd($request);
        $std_id = $request->input('searchstudents');
        $hostel = DB::select("select * from students_enrollment_report where student_id ='" . $std_id . "'");
        //        dd($hostel[0]->student_id);
        //        dd($hostel);
        $data = "";
        $student_id = $request->searchstudents;
        //    $student_id="";
        $search_message = true;
        //        $existing_limit="";
        if (isset($request->submitbtn)) {
            // dd($request);
            $search_message = false;
            $student_id = $student_id;
            // $data=StudentEnrollment::where('student_id',$student_id)->first();
            $emp_id = Auth::user()->emp_id;
            $data = DB::table('students_enrollment_report')
                ->whereIn('project_id', function ($query) use ($emp_id) {
                    $query->select('project_id')
                        ->from(DB::raw("table(populate_projects('$emp_id'))"));
                })
                ->whereIn('faculty_id', function ($query) use ($emp_id) {
                    $query->select('faculty_id')
                        ->from(DB::raw("table(populate_faculties('$emp_id'))"));
                })
                ->where('student_id', $student_id)
                ->first();
        }
        if ($data != "") {
            $show_all_view = true;
        } else {
            $show_all_view = false;
        }
        $transport = DB::select("select * from students_enrollment_report
        where student_id='" . $student_id . "'");
        return view('hostel.student_registration.student_hostel_registration', [
            'hostel' => $hostel, 'data' => $data, 'student_id' => $student_id
        ]);
    }
    public function create($id)
    {
        //        dd($id);
        $student_id = $id;
        $student_data = DB::select("select student_id,student_name,program_short_name,semester,hostel_status,hostel_id,class_code as class,current_address,student_cell_no
        from students_enrollment_report
        where student_id = '" . $id . "'");
        //        dd($student_data);
        $hostels_types = DB::select("select * from hostel");
        //        dd($hostels_types);
        $hostel_package = DB::select("select
--ROWID,
STUDENT_ID,
detail_account_id,
AMOUNT
from STUDENT_HOSTEL_MONTHLY_PACKAGE
where student_id='" . $id . "'");

//         $d_acc_title = DB::select("select detail_account_title from detail_chart_of_accounts
// where detail_account_id ='" . $hostel_package[0]->detail_account_id . "'");

        return view('hostel.student_registration.hostel_regisration', [
            'student_data' => $student_data, 'hostels_types' => $hostels_types, 'hostel_package' => $hostel_package, 'student_id' => $student_id
        ]);
    }

    
    public function hostel_student_fee_package(Request $request)
    {
        $userinfo = $request->session()->get('userinfo');
        if (is_array($request->detail_account_id) && count($request->detail_account_id) > 0) {
            // Loop through the detail_account_id array
            foreach ($request->detail_account_id as $key => $value) {
                DB::table('student_hostel_monthly_package')->updateOrInsert(
                    [
                        'student_id' => $request->student_id,
                        'detail_account_id' => $value
                    ],
                    [
                        'amount' => $request->amount[$key] ?? 0,  // Use 0 if amount is not set
                    ]
                );
            }
    
        } else {
            DB::table('student_hostel_monthly_package')->updateOrInsert(
                [
                    'student_id' => $request->student_id,
                    'detail_account_id' => $request->detail_account_id
                ],
                [
                    'amount' => $request->amount
                ]
            );
            
        }
        // dd($request);
        
        
        
           
        return redirect()->back()->with('success', 'Hostel Fee Package Updated Successfully');
    }

    public function store(Request $request)
    {
        $userinfo = $request->session()->get('userinfo');
        $student = DB::table('students_enrollment')
            ->where('student_id', $request->student_id)
            ->update([
                'hostel_id' => $request->hostel_id,
                'hostel_admission_date' => $request->hostel_admission_date,
                'hostel_status' => $request->hostel_status,
                'update_user' => $userinfo->emp_id,
                'hostel_project_id' => '1',
                'update_date' => date('Y-m-d')
            ]);

            $data = DB::table('std_hostel_drop_and_activate_history')->insert(
                [
                    'student_id' => $request->student_id,
                    // 'reason' => $request->hostel_dropped_reason,
                    'hostel_admission_date' => $request->hostel_admission_date,
                    'status' => $request->hostel_status,
                    'entry_user' => $userinfo->emp_id,
                    'entry_date' => date('Y-m-d'),
                ]
            );
        //            dd($student);
        return redirect()->back()->with('success', 'Student Registered Successfully');
    }
    public function dropView($id)
    {
        //            dd($id);
        $student_data = DB::select("select student_id,student_name,program_short_name,semester,class_code as class,current_address,student_cell_no,hostel_id,hostel_status
        from students_enrollment_report
        where student_id = '" . $id . "'");
        $hostels_types = DB::select("select * from hostel");
        return view('hostel.student_registration.drop_hostel', ['student_data' => $student_data, 'hostels_types' => $hostels_types]);
    }
    //    }
    public function dropHostel(Request $request)
    {
        // dd($request);
        $userinfo = $request->session()->get('userinfo');
        $student = DB::table('students_enrollment')
            ->where('student_id', $request->student_id)
            ->update([
                'hostel_status' => $request->hostel_status,
                'hostel_dropped_date' => $request->hostel_dropped_date,
                'hostel_dropped_reason' => $request->hostel_dropped_reason,
                'update_user' => $userinfo->emp_id,
                'update_date' => date('Y-m-d')
            ]);

            $data = DB::table('std_hostel_drop_and_activate_history')->insert(
                [
                    'student_id' => $request->student_id,
                    'reason' => $request->hostel_dropped_reason,
                    'hostel_dropped_date' => $request->hostel_dropped_date,
                    'status' => $request->hostel_status,
                    'entry_user' => $userinfo->emp_id,
                    'entry_date' => date('Y-m-d'),
                ]
            );
        return redirect()->back()->with('success', 'Dropped Student  Successfully');
    }
}
