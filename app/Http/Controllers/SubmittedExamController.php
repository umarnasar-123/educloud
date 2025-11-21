<?php

namespace App\Http\Controllers;


use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use PDF;
use App\Http\Controllers\HrAllLeavesController;
class SubmittedExamController extends Controller
{
    public function examList(Request $request)
    {

        $userprofile = $request->session()->get('userinfo');
        $emp_id = $userprofile->emp_id;

        //$check_authority = DB::select('select * from LEAVE_HIERARCHY where LEVEL_ID =' . $emp_id .' and emp_id!='. $emp_id );
        $check_authority = DB::table('exam_hierarchy as eh')
            ->join('submitted_exam as se', 'se.emp_id', '=', 'eh.emp_id')
            ->select('eh.emp_id', 'eh.level_id', 'eh.level_no', 'se.emp_id', 'se.id')
            ->where('eh.level_id', '=', $emp_id)
            ->where('eh.emp_id', '!=', $emp_id)
            ->orderByDesc('se.id')
            ->get();

        //dd($check_authority);

        /*$courseDetails = DB::table('active_offerings')
            ->select('*')
            ->where('emp_id', $check_authority[0]->emp_id)
            ->where('result_status', 'Submitted')
            ->get();*/

        if (!empty($check_authority)) {

            $hod_team_leaves_level = collect([]);
            $status = "P";
            for ($level_no = 1; $level_no <= 5; $level_no++) {

                $hod_team_leaves_level = $hod_team_leaves_level->merge($this->getPendingExamsToHod($emp_id, $level_no, $status)); // Contains foo and bar.
            }
            $hod_team_leaves_level = DB::table('submitted_exam as se')
                ->join('employees as e', 'se.emp_id', '=', 'e.emp_id')
                ->join('projects as p', 'p.project_id', '=', 'e.project_id')
                ->join('emp_designation as ed', 'e.designation_id', '=', 'ed.designation_id')
                ->join('active_offerings as ao', 'ao.offer_no', '=', 'se.offer_no')
                ->select('se.*', 'ao.*','p.*','e.*','ed.*')
                ->where('se.status','Submitted')
                ->get();
                 //dd($hod_team_leaves_level);
            $filtered_results = [];

            foreach ($hod_team_leaves_level as $item) {

                $level1 = [];
                $level2 = [];
                $level3 = [];
                $level4 = [];
                $level5 = [];
                if($item->level1 == 'P') {
                    $level1 = DB::table('exam_hierarchy as eh')
                        ->join('employees as e', 'eh.level_id', '=', 'e.emp_id')
                        ->where('eh.offer_no', $item->offer_no)
                        ->where('eh.offer_id', $item->offer_id)
                        ->where('eh.level_no', 1)
//                        ->where('eh.level_id', $emp_id)
                        ->select('eh.*','e.emp_name')
                        ->first();

                }
                if($item->level1 == 'A' )
                {
                    $level2 = DB::table('exam_hierarchy as eh')
                        ->join('employees as e', 'eh.level_id', '=', 'e.emp_id')
                        ->where('eh.offer_no', $item->offer_no)
                        ->where('eh.offer_id', $item->offer_id)
                        ->where('eh.level_no', 2)
//                        ->where('eh.level_id', $emp_id)
                        ->select('eh.*','e.emp_name')
                        ->first();
                }

                if($item->level2 == 'A') {
                    $level3 = DB::table('exam_hierarchy as eh')
                        ->join('employees as e', 'eh.level_id', '=', 'e.emp_id')
                        ->where('eh.offer_no', $item->offer_no)
                        ->where('eh.offer_id', $item->offer_id)
                        ->where('eh.level_no', 3)
//                        ->where('eh.level_id', $emp_id)
                        ->select('eh.*','e.emp_name')
                        ->first();
                }
                if($item->level3 == 'A') {
                    $level4 = DB::table('exam_hierarchy as eh')
                        ->join('employees as e', 'eh.level_id', '=', 'e.emp_id')
                        ->where('eh.offer_no', $item->offer_no)
                        ->where('eh.offer_id', $item->offer_id)
                        ->where('eh.level_no', 4)
//                        ->where('eh.level_id', $emp_id)
                        ->select('eh.*','e.emp_name')
                        ->first();
                }
                if($item->level4 == 'A') {
                    $level5 = DB::table('exam_hierarchy as eh')
                        ->join('employees as e', 'eh.level_id', '=', 'e.emp_id')
                        ->where('eh.offer_no', $item->offer_no)
                        ->where('eh.offer_id', $item->offer_id)
                        ->where('eh.level_no', 5)
//                        ->where('eh.level_id', $emp_id)
                        ->select('eh.*','e.emp_name')
                        ->first();
                }

//                    dd(Auth::user()->emp_id);
                if (
                    isset($level1->level_id) && $level1->level_id == Auth::user()->emp_id ||  isset($level2->level_id) && $level2->level_id == Auth::user()->emp_id
                ) {
                    $hr_leve_controller = new HrAllLeavesController();
                    $item->level_1_auth   = $hr_leve_controller->get_exam_approval_authority($item->emp_id,1,$item->offer_no,$item->offer_id);
                    $item->level_2_auth   = $hr_leve_controller->get_exam_approval_authority($item->emp_id,2,$item->offer_no,$item->offer_id);
                    $item->level_3_auth   = $hr_leve_controller->get_exam_approval_authority($item->emp_id,3,$item->offer_no,$item->offer_id);
                    $item->level_4_auth   = $hr_leve_controller->get_exam_approval_authority($item->emp_id,4,$item->offer_no,$item->offer_id);
                    $item->level_5_auth   = $hr_leve_controller->get_exam_approval_authority($item->emp_id,5,$item->offer_no,$item->offer_id);
                    $filtered_results[] = $item;
                }
            }

            //dd($filtered_results);

//            dd($hod_team_leaves_level);
//            return $hod_team_leaves_level;

            //$hod_team_leaves_level = $hod_team_leaves_level->unique();
            return view('hod_pages.submitted_exam_approval.submitted_exam_approval_list')->with('hod_team_leaves', $filtered_results);
        } else {
            return view('error_page.error_404');
        }
    }

    public function examApprovedList(Request  $request){

        $userprofile = $request->session()->get('userinfo');
        $emp_id = $userprofile->emp_id;

        //$check_authority = DB::select('select * from LEAVE_HIERARCHY where LEVEL_ID =' . $emp_id .' and emp_id!='. $emp_id );
        $check_authority = DB::table('exam_hierarchy as eh')
            ->join('submitted_exam as se', 'se.emp_id', '=', 'eh.emp_id')
            ->select('eh.emp_id', 'eh.level_id', 'eh.level_no', 'se.emp_id', 'se.id')
            ->where('eh.level_id', '=', $emp_id)
            ->where('eh.emp_id', '!=', $emp_id)
            ->orderByDesc('se.id')
            ->get();

        //dd($check_authority);

        /*$courseDetails = DB::table('active_offerings')
            ->select('*')
            ->where('emp_id', $check_authority[0]->emp_id)
            ->where('result_status', 'Submitted')
            ->get();*/

        if (!empty($check_authority)) {

            $hod_team_leaves_level = collect([]);
            $status = "A";
            for ($level_no = 1; $level_no <= 5; $level_no++) {

                $hod_team_leaves_level = $hod_team_leaves_level->merge($this->getPendingExamsToHod($emp_id, $level_no, $status)); // Contains foo and bar.
            }

            $hod_team_leaves_level = DB::table('submitted_exam as se')
                ->join('employees as e', 'se.emp_id', '=', 'e.emp_id')
                ->join('projects as p', 'p.project_id', '=', 'e.project_id')
                ->join('emp_designation as ed', 'e.designation_id', '=', 'ed.designation_id')
                ->join('active_offerings as ao', 'ao.offer_no', '=', 'se.offer_no')
                ->select('se.*', 'ao.*','p.*','e.*','ed.*')
                ->where('se.status','Submitted')
                ->where('se.level1','A')
                ->get();
//            dd($hod_team_leaves_level);
            $filtered_results = [];

            foreach ($hod_team_leaves_level as $item) {

                $level1 = [];
                $level2 = [];
                $level3 = [];
                $level4 = [];
                $level5 = [];
                if($item->level1 == 'A') {
                    $level1 = DB::table('exam_hierarchy as eh')
                        ->join('employees as e', 'eh.level_id', '=', 'e.emp_id')
                        ->where('eh.offer_no', $item->offer_no)
                        ->where('eh.offer_id', $item->offer_id)
                        ->where('eh.level_no', 1)
                        ->where('eh.level_id', $emp_id)
                        ->select('eh.*','e.emp_name')
                        ->first();

                }
                if($item->level1 == 'A' )
                {
                    $level2 = DB::table('exam_hierarchy as eh')
                        ->join('employees as e', 'eh.level_id', '=', 'e.emp_id')
                        ->where('eh.offer_no', $item->offer_no)
                        ->where('eh.offer_id', $item->offer_id)
                        ->where('eh.level_no', 2)
                        ->where('eh.level_id', $emp_id)
                        ->select('eh.*','e.emp_name')
                        ->first();
                }

                if($item->level2 == 'A') {
                    $level3 = DB::table('exam_hierarchy as eh')
                        ->join('employees as e', 'eh.level_id', '=', 'e.emp_id')
                        ->where('eh.offer_no', $item->offer_no)
                        ->where('eh.offer_id', $item->offer_id)
                        ->where('eh.level_no', 3)
                        ->where('eh.level_id', $emp_id)
                        ->select('eh.*','e.emp_name')
                        ->first();
                }
                if($item->level3 == 'A') {
                    $level4 = DB::table('exam_hierarchy as eh')
                        ->join('employees as e', 'eh.level_id', '=', 'e.emp_id')
                        ->where('eh.offer_no', $item->offer_no)
                        ->where('eh.offer_id', $item->offer_id)
                        ->where('eh.level_no', 4)
                        ->where('eh.level_id', $emp_id)
                        ->select('eh.*','e.emp_name')
                        ->first();
                }
                if($item->level4 == 'A') {
                    $level5 = DB::table('exam_hierarchy as eh')
                        ->join('employees as e', 'eh.level_id', '=', 'e.emp_id')
                        ->where('eh.offer_no', $item->offer_no)
                        ->where('eh.offer_id', $item->offer_id)
                        ->where('eh.level_no', 5)
                        ->where('eh.level_id', $emp_id)
                        ->select('eh.*','e.emp_name')
                        ->first();
                }

//                    dd(Auth::user()->emp_id);
                if (
                    isset($level1->level_id) && $level1->level_id == Auth::user()->emp_id ||  isset($level2->level_id) && $level2->level_id == Auth::user()->emp_id
                ) {
                    $hr_leve_controller = new HrAllLeavesController();
                    $item->level_1_auth   = $hr_leve_controller->get_exam_approval_authority($item->emp_id,1,$item->offer_no,$item->offer_id);
                    $item->level_2_auth   = $hr_leve_controller->get_exam_approval_authority($item->emp_id,2,$item->offer_no,$item->offer_id);
                    $item->level_3_auth   = $hr_leve_controller->get_exam_approval_authority($item->emp_id,3,$item->offer_no,$item->offer_id);
                    $item->level_4_auth   = $hr_leve_controller->get_exam_approval_authority($item->emp_id,4,$item->offer_no,$item->offer_id);
                    $item->level_5_auth   = $hr_leve_controller->get_exam_approval_authority($item->emp_id,5,$item->offer_no,$item->offer_id);
                    $filtered_results[] = $item;
                }
            }

//            dd($filtered_results);

//            dd($hod_team_leaves_level);
//            return $hod_team_leaves_level;

            //$hod_team_leaves_level = $hod_team_leaves_level->unique();
            return view('hod_pages.submitted_exam_approval.result_approved_list')->with('hod_team_leaves', $filtered_results);
        } else {
            return view('error_page.error_404');
        }
    }


    public function getPendingExamsToHod($emp_id, $level, $status = "P")
    {
        $hod_team_leaves_level = DB::table('submitted_exam as se')
            ->join('employees as e', 'se.emp_id', '=', 'e.emp_id')
            ->join('projects as p', 'p.project_id', '=', 'e.project_id')

            ->join('emp_designation as ed', 'e.designation_id', '=', 'ed.designation_id')
//                ->join('exam_hierarchy as eh', 'se.emp_id', '=', 'eh.emp_id')
            ->join('active_offerings as ao', 'ao.offer_no', '=', 'se.offer_no')
            ->where('e.emp_id',Auth::user()->emp_id)
//                ->select('ao.offer_no')
            ->get();
//            dd($hod_team_leaves_level);
        return $hod_team_leaves_level;

        if ($level != 1) {
            $previous_level = "se.level" . ($level - 1);
            $current_level = "se.level" . $level;
            $hod_team_leaves_level = DB::table('submitted_exam as se')
                ->join('employees as e', 'se.emp_id', '=', 'e.emp_id')
                ->join('projects as p', 'p.project_id', '=', 'e.project_id')

                ->join('emp_designation as ed', 'e.designation_id', '=', 'ed.designation_id')
//                ->join('exam_hierarchy as eh', 'se.emp_id', '=', 'eh.emp_id')
                ->join('active_offerings as ao', 'ao.offer_no', '=', 'se.offer_no')
                ->where('e.emp_id',Auth::user()->emp_id)
//                ->select('ao.offer_no')
                ->get();
//            $hod_team_leaves_level = DB::table('submitted_exam as se')
//                ->join('employees as e', 'se.emp_id', '=', 'e.emp_id')
//                ->join('projects as p', 'p.project_id', '=', 'e.project_id')
//                ->join('emp_designation as ed', 'e.designation_id', '=', 'ed.designation_id')
//                ->join('exam_hierarchy as eh', 'se.emp_id', '=', 'eh.emp_id')
//                ->join('active_offerings as ao', 'ao.offer_no', '=', 'se.offer_no')
//                ->select(
//                    'se.id',
//                    'se.emp_id',
//                    'se.submit_date',
//                    'se.status',
//                    'se.level1',
//                    'se.level1_remarks',
//                    'se.level1_approval_date',
//                    'se.level2',
//                    'se.level2_remarks',
//                    'se.level2_approval_date',
//                    'se.level3',
//                    'se.level3_remarks',
//                    'se.level3_approval_date',
//                    'se.level4',
//                    'se.level4_remarks',
//                    'se.level4_approval_date',
//                    'se.level5',
//                    'se.level5_remarks',
//                    'se.level5_approval_date',
//                    'e.emp_id',
//                    'e.emp_name',
//                    'e.designation_id',
//                    'p.project',
//                    'ed.designation_id',
//                    'ed.designation',
//                    'eh.emp_id',
//                    'eh.level_id',
//                    'eh.level_no',
//                    'ao.offer_no',
//                    'ao.offer_id',
//                    'ao.course_id',
//                    'ao.offer_type',
//                    'ao.course_title'
//                )
//                ->distinct()
//                ->where('eh.level_id', '=', $emp_id)
//                ->where($previous_level, '=', "A")
//                ->where($current_level, '=', $status)
//                //->where('se.status', '=', 'Submitted')
//                ->where('eh.level_no', '=', $level)
//                //->where('ao.result_status', '=', 'Submitted')
//                //->orderBy('se.submit_date')
//                ->get();


            return $hod_team_leaves_level;
        } else if ($level == 1) {

            $current_level = "se.level" . $level;
            $hod_team_leaves_level_1 = collect([]);

            //DB::enableQueryLog();
            $hod_team_leaves_level = DB::table('submitted_exam as se')
                ->join('employees as e', 'se.emp_id', '=', 'e.emp_id')
                ->join('projects as p', 'p.project_id', '=', 'e.project_id')

                ->join('emp_designation as ed', 'e.designation_id', '=', 'ed.designation_id')
//                ->join('exam_hierarchy as eh', 'se.emp_id', '=', 'eh.emp_id')
                ->join('active_offerings as ao', 'ao.offer_no', '=', 'se.offer_no')
                ->where('e.emp_id',Auth::user()->emp_id)
//                ->select('ao.offer_no')
                ->get();
//              dd($hod_team_leaves_level);
//            foreach ($hod_team_leaves_level as $level)
//            {
//                $data = DB::table('exam_hierarchy')
//                    ->where('emp_id',$level->emp_id)
//                    ->where('offer_no',$level->offer_no)
//                    ->where('offer_id',$level->offer_id)
//                    ->get();
//                dd($data);
//            }
//            $hod_team_leaves_level = DB::table('submitted_exam as se')
//                ->join('employees as e', 'se.emp_id', '=', 'e.emp_id')
//                ->join('projects as p', 'p.project_id', '=', 'e.project_id')
//                ->join('emp_designation as ed', 'e.designation_id', '=', 'ed.designation_id')
//                ->join('exam_hierarchy as eh', 'se.emp_id', '=', 'eh.emp_id')
////                ->join('active_offerings as ao', 'ao.offer_no', '=', 'se.offer_no')
//                ->select(
//                    'se.id',
//                    'se.emp_id',
//                    'se.submit_date',
//                    'se.status',
//                    'se.level1',
//                    'se.level1_remarks',
//                    'se.level1_approval_date',
//                    'se.level2',
//                    'se.level2_remarks',
//                    'se.level2_approval_date',
//                    'se.level3',
//                    'se.level3_remarks',
//                    'se.level3_approval_date',
//                    'se.level4',
//                    'se.level4_remarks',
//                    'se.level4_approval_date',
//                    'se.level5',
//                    'se.level5_remarks',
//                    'se.level5_approval_date',
//                    'e.emp_id',
//                    'e.emp_name',
//                    'e.designation_id',
//                    'p.project',
//                    'ed.designation_id',
//                    'ed.designation',
//                    'eh.emp_id',
//                    'eh.level_id',
//                    'eh.level_no',
////                    'ao.offer_no',
////                    'ao.offer_id',
////                    'ao.course_id',
////                    'ao.offer_type',
////                    'ao.course_title'
//                )
//                //->distinct()
////                ->where('eh.level_id', '=', $emp_id)
//                ->where($current_level, '=', $status)
//                //->where('se.status', '=', 'Submitted')
////                ->where('eh.level_no', '=', $level)
//                //->where('ao.result_status', '=', 'Submitted')
//                //->orderBy('se.submit_date')
//                ->get();
            //dd(DB::getQueryLog());

//            dd($hod_team_leaves_level);

//            foreach ($hod_team_leaves_level as $key => $value) {
//                if ($value->level_no == 1) {
//                    $hod_team_leaves_level_1[$key] = $value;
//                }
//            }
            return $hod_team_leaves_level;
        }
    }


    public function examStatusUpdate(Request $request)
    {
        //dd($request);
        $post['id'] = $request->get('leave_id');

        $checkStatusLevel1 = DB::table('submitted_exam')
            ->select('emp_id', 'level1', 'level2', 'level3', 'level4', 'level5', 'offer_no', 'offer_id')
            ->where('id', '=', $post['id'])
            ->first();

        $emp_hierarchy_level = DB::table('exam_hierarchy')
            ->select('*')
            ->where('emp_id', '=', $checkStatusLevel1->emp_id)
            ->where('offer_no', '=', $checkStatusLevel1->offer_no)
            ->count();

        if ($checkStatusLevel1->level1 == "P") {
            $level_no = 1;
            $post['LEVEL1'] = $request->get('leaveStatus');

            if ($request->get('leaveStatus') == "US") {
                $post['STATUS'] = 'Un Submit';
                $co_detail['result_status'] = '';
            }

            if ($request->get('leaveStatus') == "A") {
                $co_detail['result_status'] = 'Submitted';
            }

            $remarks = $request->get('leaveRemarks');
            if ($remarks == null) {
                $post['LEVEL1_REMARKS'] = 'N/A';
            } else {
                $post['LEVEL1_REMARKS'] = $remarks;
            }
            $post['LEVEL1_APPROVAL_DATE'] = date('Y-m-d');

            $query = DB::table('submitted_exam')
                ->where('id', $post['id'])
                ->update($post);

            DB::table('course_offering_detail')
                ->where('offer_no', $checkStatusLevel1->offer_no)
                ->where('offer_id', $checkStatusLevel1->offer_id)
                ->update($co_detail);

            if ($query) {
                $record = "Status updated successfully";
            } else {
                $record = "Error updating status";
            }

            //To Check The Employee Final Hierarchy Level
            if ($level_no == $emp_hierarchy_level) {
                $checkCurrentStatusLevel = DB::table('submitted_exam')
                    ->select('emp_id', 'level1', 'level2', 'level3', 'level4', 'level5', 'offer_no', 'offer_id')
                    ->where('id', '=', $post['id'])
                    ->first();

                $submitted_exam = DB::table('submitted_exam')
                    ->where('id', $post['id'])
                    ->first();

                if ($checkCurrentStatusLevel->level1 == "US") {
                    DB::table('submitted_exam')
                        ->where('id', $post['id'])
                        ->update(['status' => 'Un Submit']);

                    DB::table('course_offering_detail')
                        ->where('offer_no', $submitted_exam->offer_no)
                        ->where('offer_id', $submitted_exam->offer_id)
                        ->update(['result_status' => '']);
                }

                if ($checkCurrentStatusLevel->level1 == "A") {
                    DB::table('submitted_exam')
                        ->where('id', $post['id'])
                        ->update(['status' => 'Submitted']);

                    DB::table('course_offering_detail')
                        ->where('offer_no', $submitted_exam->offer_no)
                        ->where('offer_id', $submitted_exam->offer_id)
                        ->update(['result_status' => 'Submitted']);
                }
            }
            if ($query) {
                $record = "Result status updated successfully";
            } else {
                $record = "Error updating result status";
            }

            //return $record;
            return redirect('/submitted/exam')->with('status', $record);
        } elseif ($checkStatusLevel1->level2 == "P") {
            $level_no = 2;
            $post['LEVEL2'] = $request->get('leaveStatus');

            if ($request->get('leaveStatus') == "US") {
                $post['STATUS'] = 'Un Submit';
                $co_detail['result_status'] = '';
            }

            if ($request->get('leaveStatus') == "A") {
                $co_detail['result_status'] = 'Completed';
            }

            $remarks = $request->get('leaveRemarks');
            if ($remarks == null) {
                $post['LEVEL2_REMARKS'] = 'N/A';
            } else {
                $post['LEVEL2_REMARKS'] = $remarks;
            }
            $post['LEVEL2_APPROVAL_DATE'] = date('Y-m-d');

            $query = DB::table('submitted_exam')
                ->where('id', $post['id'])
                ->update($post);

            DB::table('course_offering_detail')
                ->where('offer_no', $checkStatusLevel1->offer_no)
                ->where('offer_id', $checkStatusLevel1->offer_id)
                ->update($co_detail);

            //To Check The Employee Final Hierarchy Level
            if ($level_no == $emp_hierarchy_level) {

                $checkCurrentStatusLevel = DB::table('submitted_exam')
                    ->select('emp_id', 'level1', 'level2', 'level3', 'level4', 'level5', 'offer_no', 'offer_id')
                    ->where('id', '=', $post['id'])
                    ->first();

                $submitted_exam = DB::table('submitted_exam')
                    ->where('id', $post['id'])
                    ->first();

                if ($checkCurrentStatusLevel->level2 == "US") {
                    DB::table('submitted_exam')
                        ->where('id', $post['id'])
                        ->update(['status' => 'Un Submit']);

                    DB::table('course_offering_detail')
                        ->where('offer_no', $submitted_exam->offer_no)
                        ->where('offer_id', $submitted_exam->offer_id)
                        ->update(['result_status' => '']);
                }

                if ($checkCurrentStatusLevel->level2 == "A") {
                    DB::table('submitted_exam')
                        ->where('id', $post['id'])
                        ->update(['status' => 'Completed']);

                    DB::table('course_offering_detail')
                        ->where('offer_no', $submitted_exam->offer_no)
                        ->where('offer_id', $submitted_exam->offer_id)
                        ->update(['result_status' => 'Completed']);
                }
            }

            if ($query) {
                $record = "Result status updated successfully";
            } else {
                $record = "Error updating result status";
            }

            //return $record;
            return redirect('/submitted/exam')->with('status', $record);
        } elseif ($checkStatusLevel1->level3 == "P") {
            $level_no = 3;
            $post['LEVEL3'] = $request->get('leaveStatus');

            if ($request->get('leaveStatus') == "US") {
                $post['STATUS'] = 'Un Submit';
            }

            $remarks = $request->get('leaveRemarks');
            if ($remarks == null) {
                $post['LEVEL3_REMARKS'] = 'N/A';
            } else {
                $post['LEVEL3_REMARKS'] = $remarks;
            }
            $post['LEVEL3_APPROVAL_DATE'] = date('Y-m-d');

            $query = DB::table('submitted_exam')
                ->where('id', $post['id'])
                ->update($post);

            //To Check The Employee Final Hierarchy Level
            if ($level_no == $emp_hierarchy_level) {

                $checkCurrentStatusLevel = DB::table('submitted_exam')
                    ->select('emp_id', 'level1', 'level2', 'level3', 'level4', 'level5', 'offer_no', 'offer_id')
                    ->where('id', '=', $post['id'])
                    ->first();

                $submitted_exam = DB::table('submitted_exam')
                    ->where('id', $post['id'])
                    ->first();

                if ($checkCurrentStatusLevel->level3 == "US") {
                    DB::table('submitted_exam')
                        ->where('id', $post['id'])
                        ->update(['status' => 'Un Submit']);

                    DB::table('course_offering_detail')
                        ->where('offer_no', $submitted_exam->offer_no)
                        ->update(['result_status' => 'Un Submit']);
                }

                if ($checkCurrentStatusLevel->level3 == "A") {
                    DB::table('submitted_exam')
                        ->where('id', $post['id'])
                        ->update(['status' => 'Completed']);

                    DB::table('course_offering_detail')
                        ->where('offer_no', $submitted_exam->offer_no)
                        ->update(['result_status' => 'Completed']);
                }
            }

            if ($query) {
                $record = "Result status updated successfully";
            } else {
                $record = "Error updating result status";
            }

            //return $record;
            return redirect('/submitted/exam')->with('status', $record);
        } elseif ($checkStatusLevel1->level4 == "P") {
            $level_no = 4;
            $post['LEVEL4'] = $request->get('leaveStatus');

            if ($request->get('leaveStatus') == "US") {
                $post['STATUS'] = 'Un Submit';
            }

            $remarks = $request->get('leaveRemarks');
            if ($remarks == null) {
                $post['LEVEL4_REMARKS'] = 'N/A';
            } else {
                $post['LEVEL4_REMARKS'] = $remarks;
            }
            $post['LEVEL4_APPROVAL_DATE'] = date('Y-m-d');

            $query = DB::table('submitted_exam')
                ->where('id', $post['id'])
                ->update($post);

            //To Check The Employee Final Hierarchy Level
            if ($level_no == $emp_hierarchy_level) {

                $checkCurrentStatusLevel = DB::table('submitted_exam')
                    ->select('emp_id', 'level1', 'level2', 'level3', 'level4', 'level5', 'offer_no', 'offer_id')
                    ->where('id', '=', $post['id'])
                    ->first();

                $submitted_exam = DB::table('submitted_exam')
                    ->where('id', $post['id'])
                    ->first();

                if ($checkCurrentStatusLevel->level4 == "US") {
                    DB::table('submitted_exam')
                        ->where('id', $post['id'])
                        ->update(['status' => 'Un Submit']);

                    DB::table('course_offering_detail')
                        ->where('offer_no', $submitted_exam->offer_no)
                        ->update(['result_status' => 'Un Submit']);
                }

                if ($checkCurrentStatusLevel->level4 == "A") {
                    DB::table('submitted_exam')
                        ->where('id', $post['id'])
                        ->update(['status' => 'Completed']);

                    DB::table('course_offering_detail')
                        ->where('offer_no', $submitted_exam->offer_no)
                        ->update(['result_status' => 'Completed']);
                }
            }

            if ($query) {
                $record = "Result status updated successfully";
            } else {
                $record = "Error updating result status";
            }

            //return $record;
            return redirect('/submitted/exam')->with('status', $record);
        } elseif ($checkStatusLevel1->level5 == "P") {
            $level_no = 5;
            $post['LEVEL5'] = $request->get('leaveStatus');

            if ($request->get('leaveStatus') == "US") {
                $post['STATUS'] = 'Un Submit';
            }

            $remarks = $request->get('leaveRemarks');
            if ($remarks == null) {
                $post['LEVEL5_REMARKS'] = 'N/A';
            } else {
                $post['LEVEL5_REMARKS'] = $remarks;
            }
            $post['LEVEL5_APPROVAL_DATE'] = date('Y-m-d');

            $query = DB::table('submitted_exam')
                ->where('id', $post['id'])
                ->update($post);

            //To Check The Employee Final Hierarchy Level
            if ($level_no == $emp_hierarchy_level) {

                $checkCurrentStatusLevel = DB::table('submitted_exam')
                    ->select('emp_id', 'level1', 'level2', 'level3', 'level4', 'level5', 'offer_no', 'offer_id')
                    ->where('id', '=', $post['id'])
                    ->first();

                $submitted_exam = DB::table('submitted_exam')
                    ->where('id', $post['id'])
                    ->first();

                if ($checkCurrentStatusLevel->level5 == "US") {
                    DB::table('submitted_exam')
                        ->where('id', $post['id'])
                        ->update(['status' => 'Un Submit']);

                    DB::table('course_offering_detail')
                        ->where('offer_no', $submitted_exam->offer_no)
                        ->update(['result_status' => 'Un Submit']);
                }

                if ($checkCurrentStatusLevel->level5 == "A") {
                    DB::table('submitted_exam')
                        ->where('id', $post['id'])
                        ->update(['status' => 'Completed']);

                    DB::table('course_offering_detail')
                        ->where('offer_no', $submitted_exam->offer_no)
                        ->update(['result_status' => 'Completed']);
                }
            }

            if ($query) {
                $record = "Result status updated successfully";
            } else {
                $record = "Error updating result status";
            }

            //return $record;
            return redirect('/submitted/exam')->with('status', $record);
        }
    }



    public function printNonObeSheetResultApproval(Request $request)
    {

        $offer_no = $request->offer_no;
        $course_id = $request->course_id;
        $program_detail = DB::table('all_offerings')
            ->join('projects','projects.project_id','=','all_offerings.project_id')
            ->join('faculties','faculties.faculty_id','=','all_offerings.faculty_id')
            ->join('programs','programs.faculty_id','=','faculties.faculty_id')
            ->join('courses','courses.course_id','=','all_offerings.course_id')
            ->select('all_offerings.*','projects.project','faculties.faculty','courses.course_code','programs.program_name as program')
            ->where('all_offerings.offer_no', $offer_no)
            ->first();
//dd($program_detail );
        $active_offering = DB::table('all_offerings as ao')
            ->join('projects as pr', 'pr.project_id', '=', 'ao.project_id')
            ->join('faculties as f', 'f.faculty_id', '=', 'ao.faculty_id')
            ->join('programs as p', 'p.program_id', '=', 'ao.program_id')
            ->select('ao.*', 'f.faculty', 'p.program_name', 'pr.project')
            ->where('ao.offer_no', $offer_no)
            ->first();


        $course_name = DB::table('courses')
            ->select(DB::raw("course_code || ' ' || course_title as v_title, total_marks as v_total_marks"))
            ->where('course_id', function ($query) use ($offer_no) {
                $query->select('course_id')
                    ->from('course_offering_detail')
                    ->where('offer_no', $offer_no);
            })->first();

        $offer_types = $request->offer_type;
        $faculty = $active_offering->faculty;
        $course_title = $course_name->v_title;
        $lecturer = $active_offering->teacher;
        $project = $active_offering->project;
        $program = $active_offering->program_name;


        $absent = 0;
        $pass = 0;
        $fail = 0;
        $list = DB::select("
SELECT  sessional_exams.*, students_enrollment.student_name
FROM sessional_exams
JOIN students_enrollment ON students_enrollment.student_id = sessional_exams.student_id
WHERE offer_no = :offer_no
order by students_enrollment.student_name
",
            ['offer_no' => $offer_no]
        );

        $columns_of_sheet = DB::select("
        SELECT  sessional_exams_activities.sno,sessional_exams_activities.total_marks, sessional_exam_types.exam_title
        FROM sessional_exams_activities
        LEFT JOIN sessional_exam_types ON sessional_exam_types.sessional_exam_id = sessional_exams_activities.sessional_exam_id
WHERE sessional_exams_activities.offer_no = :offer_no ",
            ['offer_no' => $offer_no]
        );
//        dd($columns_of_sheet);

        foreach ($columns_of_sheet as $offer) {
            // dd($offer);
            $examDate = DB::table('sessional_exams')->where('offer_no', $offer_no)
                ->where('course_id', $course_id)
                ->where('offer_no_sno', $offer->sno)
                ->value('exam_date');
            $offer->exam_date = Carbon::parse($examDate)->format('d-M-Y');
            ;
        }
        // dd($nonObeSheet);

        $unique_student_ids = array_values(array_unique(array_column($list, "student_id")));
        // dd($unique_student_ids);
        foreach($columns_of_sheet as $index => $item)
        {
            $count = DB::table('sessional_exams')->where('offer_no',$offer_no)->where('offer_no_sno',$item->sno)->count();
            if($count <= 0)
            {
                unset($columns_of_sheet[$index]);
            }
        }
        array_values($columns_of_sheet);
        $no_of_rows = count($unique_student_ids);
        $ranges_rows = array_chunk(range(0, $no_of_rows - 1), 28);
        $ranges_cols = array_chunk(range(0, count($columns_of_sheet) - 1), 10);
//         dd($ranges_cols);
        $html = '';
        $marks = [];



        if($unique_student_ids != null){
            $getClassCode = $unique_student_ids[0];
            $classCodeCrieteria = DB::select("SELECT *
FROM CLASS_CODE_GRADE_CRIETERIA
WHERE
 CLASS_CODE_ID = (
    SELECT CLASS_CODE_ID
    FROM STUDENTS_ENROLLMENT
    WHERE STUDENT_ID = '$getClassCode'
)");
            $grades = [];
            $students_with_grade = [];
            foreach ($classCodeCrieteria as $gradeObject) {
                if (!in_array($gradeObject->grade, $grades)) {
                    $grades[] = $gradeObject->grade;
                    $students_with_grade[$gradeObject->grade] = 0;

                }
            }
            sort($grades);
            // dd($columns_of_sheet);
            usort($columns_of_sheet, function($a, $b) {
                return strtotime($a->exam_date) - strtotime($b->exam_date);
            });
            // dd($grades);
            // dd($classCodeCrieteria);
            for ($i = 0; $i < count($ranges_rows); $i++) {


                for ($j = 0; $j < count($ranges_cols); $j++) {
                    $html .= '<table class="table-container"><thead><tr><th style="font-size:11.5px !important; ">SNO</th><th style="font-size:11.5px !important; ">Student ID</th>';
                    $html .= "<th style='font-size:11.5px !important;;text-align:left !important'>Student Name</th><th style='font-size:11.5px !important;'>Seat No</th>";
                    // dd($html);
                    for ($k = 0; $k < count($ranges_cols[$j]); $k++) {
                        if($columns_of_sheet[$ranges_cols[$j][$k]])
                        {
                            $html .= '<th><span style="font-size:11.5px; font-weight:700;">' . $columns_of_sheet[$ranges_cols[$j][$k]]->exam_title . '</span><br><br><span>' . $columns_of_sheet[$ranges_cols[$j][$k]]->exam_date . '</span> <br><br><span style="font-size:11.5px; font-weight:700;">' . $columns_of_sheet[$ranges_cols[$j][$k]]->total_marks . '</span></th>';

                        }
                    }

                    for ($l = 0; $l < count($ranges_rows[$i]); $l++) {
                        $student_id = $unique_student_ids[$ranges_rows[$i][$l]];
                        $student_name = DB::table('students_enrollment')->where('student_id', $student_id)->pluck('student_name')->first();
                        $sno = $ranges_rows[$i][$l] + 1;
                        if (!isset($marks[$student_id])) {
                            // dd($student_id);
                            $marks[$student_id] = [
                                'total' => 0,
                                'obt' => 0
                            ];
                            // dd($marks);
                        }

                        $seat_no = DB::select("
                    SELECT ROUND(P + A) || '-' || P || '-' || per as seat FROM individual_std_attendance_per WHERE student_id = :student_id AND offer_no = :offer_no
                    ",
                            [
                                'offer_no' => $offer_no,
                                'student_id' => $student_id
                            ]
                        );
                        // dd($seat_no);
                        $html .= "<tbody><tr><td style='font-size:11.5px !important; '>" . $sno . "</td><td style='font-size:11.5px !important; '><b>" . $student_id . "</b></td>";
                        $html .= "<td style='font-size:11.5px !important;text-align:left !important '><b>" . $student_name . "</b></td>";
                        $html .= "<td style='font-size:11.5px !important; '>" . $seat_no[0]->seat . "</td>";

                        for ($k = 0; $k < count($ranges_cols[$j]); $k++) {
                            foreach ($list as $entry) {
                                if ($entry->student_id === $student_id && $entry->offer_no_sno === $columns_of_sheet[$ranges_cols[$j][$k]]->sno) {
                                    // dd($entry);
                                    if (isset($entry->obtained_marks)) {
                                        // dd($marks[$student_id]['total']);
                                        $obt = $marks[$student_id]['obt'];
                                        $marks[$student_id]['obt'] = $obt + $entry->obtained_marks;

                                        $html .= '<td style="font-size:11.5px; ">' . $entry->obtained_marks . '</td>';

                                    } else {
                                        $html .= '<td style="color:red ;font-size:11.5px;">A</td>';

                                    }
                                    $tot = $marks[$student_id]['total'];
                                    $marks[$student_id]['total'] = $tot + $entry->total_marks;

                                }

                            }
                        }

                    }
                    $html .= '</tr></tbody></table>';
                    $html .= '<div style="page-break-inside:avoid;page-break-after:always"></div>';


                }
            }

            for ($i = 0; $i < count($ranges_rows); $i++) {


                for ($j = 0; $j < 1; $j++) {
                    $html .= '<table class="table-container"><thead><tr><th style="font-size:11.5px !important;border-bottom:0px !important ">SNO</th><th style="font-size:11.5px !important;border-bottom:0px !important  ">Student ID</th>';
                    $html .= "<th style='font-size:11.5px !important;border-bottom:0px !important;text-align:left !important '>Student Name</th><th style='font-size:11.5px !important;border-bottom:0px !important '>Seat No</th><th style='font-size:11.5px !important;' colspan='5'>Exam Summary</th>";
                    $html .= "<tr><th style='font-size:11.5px !important;' colspan='4'></th>";
                    $html .= "<th style='font-size:11.5px !important;'>Obt</th><th style='font-size:11.5px !important;'>Total</th><th style='font-size:11.5px !important;'>Grd</th><th style='font-size:11.5px !important;'>GPA</th><th style='font-size:11.5px !important;'>RES</th><tr>";
                    // dd($html);


                    for ($l = 0; $l < count($ranges_rows[$i]); $l++) {
                        $student_id = $unique_student_ids[$ranges_rows[$i][$l]];
                        $student_name = DB::table('students_enrollment')->where('student_id', $student_id)->pluck('student_name')->first();
                        $sno = $ranges_rows[$i][$l] + 1;
                        $seat_no = DB::select("
                    SELECT ROUND(P + A) || '-' || P || '-' || per as seat FROM individual_std_attendance_per WHERE student_id = :student_id AND offer_no = :offer_no
                    ",
                            [
                                'offer_no' => $offer_no,
                                'student_id' => $student_id
                            ]
                        );
                        // dd($seat_no);
                        $html .= "<tbody><tr><td style='font-size:11.5px !important; '>" . $sno . "</td><td style='font-size:11.5px !important; '><b>" . $student_id . "</b></td>";
                        $html .= "<td style='font-size:11.5px !important;;text-align:left !important '><b>" . $student_name . "</b></td>";
                        $html .= "<td style='font-size:11.5px !important; '>" . $seat_no[0]->seat . "</td>";

                        $totalObtMarks = round($marks[$student_id]['obt']);
                        $totalMarks = round($marks[$student_id]['total']);
                        $gpa = DB::select("SELECT GPA,GRADE
        FROM CLASS_CODE_GRADE_CRIETERIA
        WHERE '$totalObtMarks'/'$totalMarks'*100 BETWEEN MIN_GRADE AND MAX_GRADE
        AND CLASS_CODE_ID = (
            SELECT CLASS_CODE_ID
            FROM STUDENTS_ENROLLMENT
            WHERE STUDENT_ID = '$student_id'
        )");
                        // dd($gpa);
                        $color = $gpa[0]->grade == 'F' ? 'red':'black';
                        $html .= "<td style='font-size:11.5px !important; 'style='font-size:11.5px !important;color:$color '>" . $totalObtMarks . "</td>";
                        $html .= "<td style='font-size:11.5px !important; font-weight: 700;'>" . $totalMarks . "</td>";
                        $students_with_grade[$gpa[0]->grade] += 1;

                        $html .= "<td style='font-size:11.5px !important;color:$color '>" . $gpa[0]->grade . "</td>";
                        // dd( $html);
                        $html .= "<td style='font-size:11.5px !important; '>" . $gpa[0]->gpa . "</td>";
                        if ($totalObtMarks == 0 || (isset($gpa[0]) && $gpa[0]->grade == 'F')) {
                            $fail += 1;
                            $html .= "<td style='font-size:11.5px !important; color:red'>Fail</td>";

                        } else {
                            $pass += 1;

                            $html .= "<td style='font-size:11.5px !important;color:green '>Pass</td>";

                        }


                    }
                    $html .= '</tr></tbody></table>';
                    $html .= '<div style="page-break-inside:avoid;page-break-after:always"></div>';

                }
            }
            ksort($students_with_grade);
            $getClassCode = $unique_student_ids[0];

            $classCodeCrieteria = DB::select("SELECT *
FROM CLASS_CODE_GRADE_CRIETERIA
WHERE
 CLASS_CODE_ID = (
    SELECT CLASS_CODE_ID
    FROM STUDENTS_ENROLLMENT
    WHERE STUDENT_ID = '$getClassCode'
)");
            //table
            $html .= '<div class="grid-container">
                    <div class="grid-item" style="width: 30%">
                    <h3 style="  text-decoration: underline;"> Result Statistics: </h3>
                        <p>Registered Students ' . count($unique_student_ids) . '</p>

                        <p>Absent In Final Exam 0</p>

                        <p>Fail Including
                            Absent Students ' . $fail . '</p>

                        <p>Fail Excluding
                            Absent Students 25</p>

                        <p>Pass Students ' . $pass . '</p>

                    </div>
                    <div class="grid-item" tyle="width: 70%">
                    <h3 style="width: 30% ;   text-decoration: underline;">  Grading Scheme:</h3>

                        <table class="table-container1" >
                            <thead>
                                <th>From</th>
                                <th>To</th>
                                <th>Grade</th>
                                <th>GPA</th>
                            </thead>
                            <tbody>';
            foreach ($classCodeCrieteria as $ccc) {

                $html .= '<tr>
                                                <td>' . $ccc->min_grade . '</td>
                                                <td>' . $ccc->max_grade . '</td>
                                                <td>' . $ccc->grade . '</td>
                                                <td>' . $ccc->gpa . '</td>
                                            </tr>';

            }
            $html .= '</tbody>
                        </table>
                    </div>
                </div>';



            $numStudents = array_values($students_with_grade);
            $maxCount = max($students_with_grade);
//        dd(count($students_with_grade));
            $height_chart = count($students_with_grade) * 40;
//        dd($height_chart);
            $html .= '<div class="chart" style="width:' . $height_chart . ' ">';
            $html .= '<h3 style="text-decoration: underline;"> Bar Graph: </h3>';
            $html .= '<div class="y-axis-label">Number of Students</div>'; // Add y-axis label

            // Loop through each grade and generate corresponding bar and label
            for ($i = 0; $i < count($grades); $i++) {
                $height = ($students_with_grade[$grades[$i]] / $maxCount) * 200; // Calculate bar height relative to the maximum count
                $left = 10 + $i * 50; // Set the horizontal position of the bar and label
                $lefts = $left + 15;
                $html .= '<div class="bar" style="height: ' .
                    $height .
                    'px; left: ' .
                    $left .
                    'px;">';

                // Check if the number of students is greater than zero
                if ($students_with_grade[$grades[$i]] > 0) {
                    $html .= $students_with_grade[$grades[$i]];
                }

                $html .= '</div>';
                $html .= '<div class="label" style="left: ' . $lefts . 'px;"><span style="text-align:center ">' . $grades[$i] . '</span></div>';
            }


            $html .= '</div>';
            $html .= '<div class="x-axis-title">Grades</div>';


            $data = [
                'pcv' => $html,
                'students' => $numStudents,
                'grades' => $grades,
                'programs' =>$program_detail

                // 'percentage' => $percentage
            ];
            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('examination.templates.obe_marks', $data)->setPaper('a4', 'landscape');
            return $pdf->stream('NonOBE.pdf');

        } else {
            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('examination.templates.not_found_result')->setPaper('a4', 'landscape');

            return $pdf->stream('NonOBE.pdf');
        }




exit;

        $offer_no = $request->offer_no;
        $course_id = $request->course_id;

        $active_offering = DB::table('active_offerings as ao')
            ->join('projects as pr', 'pr.project_id', '=', 'ao.project_id')
            ->join('faculties as f', 'f.faculty_id', '=', 'ao.faculty_id')
            ->join('programs as p', 'p.program_id', '=', 'ao.program_id')
            ->select('ao.*', 'f.faculty', 'p.program_name', 'pr.project')
            ->where('ao.offer_no', $offer_no)
            ->first();

        $course_name = DB::table('courses')
            ->select(DB::raw("course_code || ' ' || course_title as v_title, total_marks as v_total_marks"))
            ->where('course_id', function ($query) use ($offer_no) {
                $query->select('course_id')
                    ->from('course_offering_detail')
                    ->where('offer_no', $offer_no);
            })->first();

        //dd($course_name, $active_offering);

        $offer_types = $request->offer_type;
        $faculty = $active_offering->faculty;
        $course_title = $course_name->v_title;
        $lecturer = $active_offering->teacher;
        $project = $active_offering->project;
        $program = $active_offering->program_name;


        /*$nonObeSheet = DB::select("select student_id,
       (select student_name from students_enrollment where student_id=a.student_id) as student_name,
 (select roll_no from students_enrollment where student_id=a.student_id) as roll_no,
 (select gr_no from students_enrollment where student_id=a.student_id) as Gr_no,
 (select credit_hrs from courses where course_id=a.course_id) Credit_hrs,
 SESSIONAL_EXAM_ID,
 (select EXAM_TITLE from sessional_exam_types where sessional_exam_id=a.sessional_exam_id)||chr(10)||sub_activity Exam_Name,
 obtained_marks,
 total_marks,
 total_marks as  total_marks_for_sum,
 decode(sign(7-sessional_exam_id),1,obtained_marks,-1,obtained_marks) Mid,
 decode(sign(7-sessional_exam_id),1,total_marks,-1,total_marks) Mid_Total,
 decode(sign(7-sessional_exam_id),0,obtained_marks) Final,
 decode(sign(7-sessional_exam_id),0,total_marks) Final_Total,
 exam_date,
 (select nvl(Result_Status,'Pending') from course_offering_detail where offer_no=a.offer_no) as Result_Status,
 (select mid_attendance_status from student_course_Registeration where student_id=a.student_id and offer_no=a.offer_no) as mid_attendance_Status,
 (select final_attendance_status from student_course_Registeration where student_id=a.student_id and offer_no=a.offer_no) as Final_Attendance_Status,
 (select  round(P+A)||'-'||P||'-'||per from individual_std_attendance_per where student_id=a.student_id and offer_no=a.offer_no)  as  Attend_percentage
 from sessional_exams a
 where   offer_no = '$offer_no'
");*/

        $nonObeSheet = DB::select("SELECT
    student_id,
    (SELECT student_name FROM students_enrollment WHERE student_id = a.student_id) AS student_name,
    (SELECT roll_no FROM students_enrollment WHERE student_id = a.student_id) AS roll_no,
    (SELECT gr_no FROM students_enrollment WHERE student_id = a.student_id) AS Gr_no,
    (SELECT credit_hrs FROM courses WHERE course_id = a.course_id) AS Credit_hrs,
    SESSIONAL_EXAM_ID,
    (SELECT EXAM_TITLE FROM sessional_exam_types WHERE sessional_exam_id = a.sessional_exam_id) || chr(10) || sub_activity AS Exam_Name,
    obtained_marks,
    total_marks,
    total_marks AS total_marks_for_sum,
    DECODE(SIGN(7 - SESSIONAL_EXAM_ID), 1, obtained_marks, -1, obtained_marks) AS Mid,
    DECODE(SIGN(7 - SESSIONAL_EXAM_ID), 1, total_marks, -1, total_marks) AS Mid_Total,
    DECODE(SIGN(7 - SESSIONAL_EXAM_ID), 0, obtained_marks) AS Final,
    DECODE(SIGN(7 - SESSIONAL_EXAM_ID), 0, total_marks) AS Final_Total,
    exam_date,
    NVL((SELECT Result_Status FROM course_offering_detail WHERE offer_no = a.offer_no), 'Pending') AS Result_Status,
    (SELECT mid_attendance_status FROM student_course_Registeration WHERE student_id = a.student_id AND offer_no = a.offer_no) AS mid_attendance_Status,
    (SELECT final_attendance_status FROM student_course_Registeration WHERE student_id = a.student_id AND offer_no = a.offer_no) AS Final_Attendance_Status,
    (SELECT ROUND(P + A) || '-' || P || '-' || per FROM individual_std_attendance_per WHERE student_id = a.student_id AND offer_no = a.offer_no) AS Attend_percentage
FROM
    sessional_exams a
WHERE
    offer_no = '$offer_no'
ORDER BY
    student_name
");

        $result_status = DB::select("select nvl(Result_Status,'Pending')  as Result_Status from course_offering_detail where offer_no='$offer_no'");

        // Initialize an empty array to store aggregated data for each student
        $aggregatedData = [];

        // Process the fetched data to aggregate marks for each student
        foreach ($nonObeSheet as $row) {
            $studentId = $row->student_id; // Access property using object notation

            // If the student ID is not already in the aggregated data array, initialize it
            if (!isset($aggregatedData[$studentId])) {
                $aggregatedData[$studentId] = (object)[ // Create an object
                    'student_name' => $row->student_name,
                    'roll_no' => $row->roll_no,
                    'gr_no' => $row->gr_no,
                    'credit_hrs' => $row->credit_hrs,
                    'sessional_exam_id' => [],
                    'exam_name' => [],
                    'obtained_marks' => [],
                    'total_marks' => [],
                    'mid' => [],
                    'mid_total' => [],
                    'final' => [],
                    'final_total' => [],
                    'exam_date' => [],
                    'result_status' => [],
                    'mid_attendance_status' => [],
                    'final_attendance_status' => [],
                    'attend_percentage' => []
                ];
            }

            // Store the specific data for each sessional exam
            $aggregatedData[$studentId]->sessional_exam_id[] = $row->sessional_exam_id;
            $aggregatedData[$studentId]->exam_names[] = $row->exam_name;
            $aggregatedData[$studentId]->obtained_marks[] = $row->obtained_marks;
            $aggregatedData[$studentId]->total_marks[] = $row->total_marks;
            $aggregatedData[$studentId]->mid[] = $row->mid;
            $aggregatedData[$studentId]->mid_total[] = $row->mid_total;
            $aggregatedData[$studentId]->final[] = $row->final;
            $aggregatedData[$studentId]->final_total[] = $row->final_total;
            $aggregatedData[$studentId]->exam_date[] = $row->exam_date;
            $aggregatedData[$studentId]->result_status[] = $row->result_status;
            $aggregatedData[$studentId]->mid_attendance_status[] = $row->mid_attendance_status;
            $aggregatedData[$studentId]->final_attendance_status[] = $row->final_attendance_status;
            $aggregatedData[$studentId]->attend_percentage[] = $row->attend_percentage;

            $examDate = date('d-M-y', strtotime($row->exam_date));
        }

        // Calculate the total marks for each student
        foreach ($aggregatedData as $studentId => $data) {
            $aggregatedData[$studentId]->TotalMarks = array_sum($data->obtained_marks);
        }



        // set document information
        PDF::SetAuthor('HAMDARD UNIVERSITY');
        PDF::SetTitle('Semester Exam Sheet -' . $offer_types);
        PDF::SetSubject('Semester Exam Sheet');
        PDF::SetKeywords('TCPDF, PDF, example, test, guide');

        // remove default header/footer
        PDF::setPrintHeader(false);
        PDF::setPrintFooter(false);

        // set default monospaced font
        // PDF::SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

        // set margins
        PDF::SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);

        // set auto page breaks
        PDF::SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

        // set image scale factor
        PDF::setImageScale(PDF_IMAGE_SCALE_RATIO);

        // Set the page orientation to landscape
        PDF::SetPageOrientation('L');

        // ---------------------------------------------------------

        // set font
        //PDF::SetFont('times', 20);

        // add a page
        PDF::AddPage();

        // set some text to print

        /*$image = url("/public/hr_emp_official_image/avatar.png");

        $img_base64_encoded = 'data:image/png;base64,' . base64_encode(file_get_contents($image));
        $imageContent = file_get_contents($img_base64_encoded);
        $path = tempnam(sys_get_temp_dir(), 'prefix');

        file_put_contents($path, $imageContent);*/

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(2, 3, "Date: ");

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(23, 3, date('d-M-y'));

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(2, 8, "Offer No: ");

        PDF::SetFont('helvetica', 'B', 9);
        PDF::Text(23, 8, $offer_no);


        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(2, 13, "Campus");

        PDF::SetFont('helvetica', 'B', 9);
        PDF::Text(23, 13, $project);

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(2, 18, "Program");

        PDF::SetFont('helvetica', 'B', 9);
        PDF::Text(23, 18, $program);


        PDF::SetFont('helvetica', 'B', 9);
        PDF::Text('220%', 6, $course_title);

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text('240%', 11, 'By');

        PDF::SetFont('helvetica', 'B', 9);
        PDF::Text('232%', 16, $lecturer);

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(2, 23, "Result Status:");

        PDF::SetFont('helvetica', 'B', 9);
        PDF::Text(23, 23, $result_status[0]->result_status);


        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(2, 28, "Exam Date:");

        PDF::SetFont('helvetica', 'B', 9);
        PDF::Text(23, 28, isset($examDate));



        /*$logo = url("/public/assets/images/hu_emp_profile.jpg");
        PDF::Image($logo, 85, 1, 15, 15, 'JPG', '', 'T', false, 0, '', false, false, 0, false, false, false); Waqar image need to be fixed*/

        // get the current page break margin
        $bMargin = PDF::getBreakMargin();

        $auto_page_break = PDF::getAutoPageBreak();

        PDF::SetAutoPageBreak(false, 0);

        /*$img_file = url("/public/assets/images/logo-hu-20.jpg");
        //PDF::Image($img_file, 25, 70, 150, 150, 'PNG', '', 'T', false, 300, '', false, false, 0);
        PDF::Image($img_file, 60, 35, 170, 170, '', '', 'T', false, 0, '', false, false, 0, false, false, false); Waqar image need to be fixed*/

        PDF::SetAutoPageBreak($auto_page_break, $bMargin);

        PDF::setPageMark();


        PDF::SetFont('helvetica', 'B', 23);
        PDF::Text(98, 3, "HAMDARD UNIVERSITY");


        PDF::SetFont('helvetica', '', 10);
        PDF::Text(108, 13, $faculty);


        PDF::SetFont('helvetica', '', 10);
        PDF::Text(110, 18, "Semester Exam Sheet - " . $offer_types);


        $record = '<table border="1" cellspacing="0" cellpadding="2" style="font-size: 12px;">
                        <tr>
            <th width="2%"><strong>SNo</strong></th>
            <th width="5%"><strong>Student ID </strong></th>
            <th width="15%"><strong>Student Name</strong></th>
            <th width="6%"><strong>Seat No</strong></th>
            <th width="20%"><strong>Exam Names</strong></th>
            <th width="6%"><strong>Marks</strong></th>
            <td width="3%"><strong>Obt</strong></td>
            <td width="3%"><strong>Total</strong></td>
            <td width="3%"><strong>Grd</strong></td>
            <td width="3%"><strong>GPA</strong></td>
            <td width="3%"><strong>Res</strong></td>
        </tr>';

        $count = 1;
        foreach ($aggregatedData as $studentId => $data) {

            $record .= '<tr>
                <td>' . $count . '</td>
                <td>' . $studentId . '</td>
                <td>' . $data->student_name . '</td>
                <td>' . $data->attend_percentage[0] . '</td>
                <td>';
            $examNamesWithMarks = [];
            $obtMarks = 0;
            $totalMarks = 0;
            foreach ($data->exam_names as $index => $examName) {
                $examNamesWithMarks[] = "$examName ({$data->total_marks[$index]})";
                $obtMarks += round($data->obtained_marks[$index]);
                $totalMarks += round($data->total_marks[$index]);
            }
            $gpa = DB::select("SELECT GPA
FROM CLASS_CODE_GRADE_CRIETERIA
WHERE '$obtMarks'/'$totalMarks'*100 BETWEEN MIN_GRADE AND MAX_GRADE
AND CLASS_CODE_ID = (
    SELECT CLASS_CODE_ID
    FROM STUDENTS_ENROLLMENT
    WHERE STUDENT_ID = '$studentId'
)");

            $grade = DB::select("SELECT GRADE
FROM CLASS_CODE_GRADE_CRIETERIA
WHERE '$obtMarks'/'$totalMarks'*100 BETWEEN MIN_GRADE AND MAX_GRADE
AND CLASS_CODE_ID = (
    SELECT CLASS_CODE_ID
    FROM STUDENTS_ENROLLMENT
    WHERE STUDENT_ID = '$studentId'
)");

            if ($obtMarks == 0 || $grade[0]->grade == 'F') {
                $result = 'Fail';
            } else {
                $result = 'Pass';
            }

            $record .= implode(', ', $examNamesWithMarks);
            $record .= '</td>
                <td>' . implode(', ', $data->obtained_marks) . '</td>
                <td>' . $obtMarks . '</td>
                <td>' . $totalMarks . '</td>
                <td>' . $grade[0]->grade . '</td>
                <td>' . $gpa[0]->gpa . '</td>
                <td>' . $result . '</td>
            </tr>';
            $count++;
        }

        $record .= '            </table>';

        PDF::writeHTMLCell(420, 85, 2, 35, $record, 0, 0, 0, true, '', true);


        /* $midterm = '<table border="1" cellspacing="0" cellpadding="0" style="font-size: 10px; text-align: center;">
                         <tr>
                             <td width="10%"><strong>Midterm viva</strong></td>
                             <td width="10%"><strong>Final viva</strong></td>
                         </tr>
                         <tr>
                             <td width="10%"><strong>15-MAY-23</strong></td>
                             <td width="10%"><strong>07-AUG-23</strong></td>
                         </tr>
                         <tr>
                             <td width="10%">30</td>
                             <td width="10%">70</td>
                         </tr>
                         <tr>
                             <td width="10%">20</td>
                             <td width="10%">55</td>
                         </tr>
                     </table>';

         PDF::writeHTMLCell(210, 85, 192, 35, $midterm, 0, 0, 0, true, '', true);
         //   writeHTMLCell($w,  $h, $x,  $y, $html='', $border=0, $ln=0, $fill=0, $reseth=true, $align='', $autopadding=true)*/


        /*$exam_summary = '<table border="1" cellspacing="0" cellpadding="0" style="font-size: 12px; text-align: center;">
                        <tr>
                            <td width="10%"><strong>Exam Summary</strong></td>
                        </tr>
                        <tr>
                            <td><table border="1" width="100%" cellpadding="2">
                                    <tr>
                                        <td><strong>Obt</strong></td>
                                        <td><strong>Total</strong></td>
                                        <td><strong>Grd</strong></td>
                                        <td><strong>GPA</strong></td>
                                        <td><strong>Res</strong></td>
                                    </tr>
                                    <tr>
                                        <td>75</td>
                                        <td>100</td>
                                        <td>B+</td>
                                        <td>3.33</td>
                                        <td>Pass</td>
                                    </tr>
                                </table></td>
                        </tr>
                    </table>';

        PDF::writeHTMLCell(500, 85, 240, 35, $exam_summary, 0, 0, 0, true, '', true);
        //   writeHTMLCell($w,  $h, $x,  $y, $html='', $border=0, $ln=0, $fill=0, $reseth=true, $align='', $autopadding=true)*/


        // ---------------------------------------------------------

        //Close and output PDF document
        PDF::Output('Student Attendance Percentage ' . $offer_types . '.pdf', 'I');

        //============================================================+
        // END OF FILE
        //============================================================+
    }
}
