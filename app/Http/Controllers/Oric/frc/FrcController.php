<?php

namespace App\Http\Controllers\Oric\frc;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreOricNewSubmissionPost;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FrcController extends Controller
{
    public function frcSubmission()
    {

        $project = DB::select("select * from projects where enable_flag='Y'");
        $desig = DB::select(" select * from emp_designation");
        $department = DB::select(" select * from DEPARTMENTS");
        $facility = DB::select(" select * from faculties");

        return view('oric.frc.frc_form')->with(['project' => $project, 'desig' => $desig, 'department' => $department, 'facility' => $facility]);
    }

    public function frcNewSubmissionPost(StoreOricNewSubmissionPost $request)
    {
        $input = $request->all();
        //dd($input);

        $area = strip_tags($input['area']);
        $employee_id = $input['emp_id'];

        $start = (!is_null($input['start_date']) ? date("d/m/Y", strtotime($input['start_date'])) : null);

        $venue_name = (!is_null($input['venue_name'])) ? $input['venue_name'] : null;

        $end = (!is_null($input['end_date']) ? date("d/m/Y", strtotime($input['end_date'])) : null);
        //  dd($end);
        $created_date = date("Y-m-d h:i:s");

        $mytime = \Carbon\Carbon::now();
        $current_date = $mytime->format('n-d-Y');
        $current_time = $mytime->format('n/d/Y H-i-s A');

        $files = [];
        if (isset($input['file'])) {
            foreach ($input['file'] as $file) {
//                $file = $request->file('file');
                $file_extension = $file->extension();
                $filename = str_replace(' ', '_', $current_date . time() . rand(1, 999) . '-' . $employee_id . '.' . $file_extension);
                $destinationPath = public_path('/frc_data/frc_proposal_submission');
                //dd($destinationPath);
                $file->move($destinationPath, $filename);
                $files[] = $filename;
            }

        } else {
            $filename = '';
            $file_extension = '';

        }
        if (!empty($files)) {

            $filepath = $file->filename = json_encode($files);
        } else {

            $filepath = '';
        }

        // dd($files);

        $type_character = $input['type_character'];

        $project_name = strip_tags(str_replace(array("'", "\"", "&quot;"), "", htmlspecialchars($input['project'])));
        $title = strip_tags(str_replace(array("'", "\"", "&quot;"), "", htmlspecialchars($input['title'])));
        $journal = strip_tags(str_replace(array("'", "\"", "&quot;"), "", htmlspecialchars($input['journal_name'])));
        $summary = str_replace(array("'", "\"", "&quot;"), "", htmlspecialchars($area));
        $insert = DB::insert("insert into frc_new_submission (EMP_ID,EMP_NAME,EMP_DESG,EMP_DEPT,FACULTY,PROJECT,
                                 RESEARCH_TYPE,TITLE,FUND_REQ,START_DATE,END_DATE,SUMMARY,CREATED_AT,FILE_PATH,ID,JOURNAL_NAME,VENUE,TYPE_CHARACTER,FACULTIES_SHORT_CODE) values
            ('" . $input['emp_id'] . "','" . $input['emp_name'] . "','" . $input['designation'] . "','" . $input['dept'] . "','" . $input['faculty'] . "',
            '" . $project_name . "','" . $input['research_type'] . "','" . $title . "','" . $input['fund_request_amt'] . "',
            TO_DATE('" . $start . "','dd/mm/yyyy'), TO_DATE('" . $end . "','dd/mm/yyyy'),'" . $summary . "','$created_date','$filepath',
            FRC_SUBMISSION_SEQ.NEXTVAL,'" . $journal . "','" . $venue_name . "', '" . $type_character . "','" . $input['faculties_code'] . "')");

        return redirect('/frc/new/submission');
    }


    public function frcNewSubmissionList(Request $request)
    {

        $userprofile = $request->session()->get('userinfo');
        $emp_id = $userprofile->emp_id;
        $summary_details = DB::select("select id,emp_id,emp_name,emp_desg,emp_dept,faculty,project,research_type,title
       ,journal_name,fund_req,start_date,end_date,summary,venue,sub_committee_remarks,sub_committee_approval,main_committee_remarks,
       main_committee_approval,created_at,file_path,level1,level1_remarks,level1_approval_date,
       level2,level2_remarks,level2_approval_date
       ,type_character from frc_new_submission where emp_id='" . $emp_id . "' order by id desc");
//dd($summary_details);
        return view('oric.frc.frc_submission_details')->with(['summary_details' => $summary_details]);
    }


    public function frcApproval(Request $request){

        $userprofile = $request->session()->get('userinfo');
        $emp_id = $userprofile->emp_id;

        $check_authority = DB::table('oric_approval_hierarchy as oah')
            ->join('frc_new_submission as ons', 'ons.emp_id', '=', 'oah.emp_id')
            ->select('oah.emp_id', 'oah.level_id', 'oah.level_no', 'ons.emp_id', 'ons.id')
            ->where('oah.level_id', '=', $emp_id)
            ->where('oah.emp_id', '!=', $emp_id)
            ->orderByDesc('ons.id')
            ->get();
        //dd($check_authority);
        if (!empty($check_authority)) {

            $hod_team_leaves_level = collect([]);
            $status = "P";
            for ($level_no = 1; $level_no <= 4; $level_no++) {

                $hod_team_leaves_level = $hod_team_leaves_level->merge($this->getPendingLeavesToHod($emp_id, $level_no, $status)); // Contains foo and bar.
            }
            // dd($hod_team_leaves_level);
            return view('oric.frc.frc_approval_hierarchy')->with('hod_team_leaves', $hod_team_leaves_level);


        } else {
            return view('error_page.error_404');
        }
    }




    public function get_approval_authority($emp_id, $level)
    {
        $sql = "select authority from oric_approval_hierarchy_view
                where emp_id=$emp_id and level_no=$level";

        $sql = DB::select($sql);

        if (!empty($sql)) {
            return $sql[0]->authority;

        } else {
            return "NA";
        }
    }

    public function getPendingLeavesToHod($emp_id, $level, $status = "P")
    {
//dd($level);
        if ($level != 1) {
            $previous_level = "ons.level" . ($level - 1);
            $current_level = "ons.level" . $level;

            $hod_team_leaves_level = DB::table('frc_new_submission as ons')
                ->join('oric_approval_hierarchy as oah', 'ons.emp_id', '=', 'oah.emp_id')
                ->select('ons.id', 'ons.emp_id', 'ons.emp_name', 'ons.emp_desg', 'ons.emp_dept', 'ons.faculty',
                    'ons.project', 'ons.research_type', 'ons.title', 'ons.venue', 'ons.fund_req', 'ons.start_date', 'ons.end_date',
                    'ons.summary', 'ons.file_path', 'ons.journal_name', 'ons.type_character',
                    'ons.level1', 'ons.level1_remarks', 'ons.level1_approval_date',
                    'ons.level2', 'ons.level2_remarks', 'ons.level2_approval_date',
                    'ons.level3', 'ons.level3_remarks', 'ons.level3_approval_date',
                    'ons.level4', 'ons.level4_remarks', 'ons.level4_approval_date'
                )
                ->where('oah.level_id', '=', $emp_id)
                ->where($previous_level, '=', "A")
                ->where('oah.level_no', '=', $level)
                ->where('ons.level4', '=', 'P')
//                ->where('oah.level_no', '=', $current_level)
                ->get();

            return $hod_team_leaves_level;
        } else if ($level == 1) {

            //$current_level = "oah.level" . $level;
            $hod_team_leaves_level_1 = collect([]);
            $hod_team_leaves_level = DB::table('frc_new_submission as ons')
                ->join('oric_approval_hierarchy as oah', 'ons.emp_id', '=', 'oah.emp_id')
                ->select('ons.id', 'ons.emp_id', 'ons.emp_name', 'ons.emp_desg', 'ons.emp_dept', 'ons.faculty',
                    'ons.project', 'ons.research_type', 'ons.title', 'ons.venue', 'ons.fund_req', 'ons.start_date', 'ons.end_date',
                    'ons.summary', 'ons.file_path',
                    'ons.level1', 'ons.level1_remarks', 'ons.level1_approval_date',
                    'ons.level2', 'ons.level2_remarks', 'ons.level2_approval_date',
                    'ons.level3', 'ons.level3_remarks', 'ons.level3_approval_date',
                    'ons.level4', 'ons.level4_remarks', 'ons.level4_approval_date'
                    , 'oah.level_no')
                ->where('oah.level_id', '=', $emp_id)
                ->where('oah.level_no', '=', $level)
                //->where('oah.level_no', '=', $current_level)
                ->get();
            foreach ($hod_team_leaves_level as $key => $value) {
                if ($value->level_no == 1) {
                    $hod_team_leaves_level_1[$key] = $value;
                }
            }
            return $hod_team_leaves_level_1;

        }
    }


    public function frcApprovalStatusUpdate(Request $request)
    {
        $input = $request->all();
//                $record = '';

        $userId = $input['emp_id'];
        $id = $input['id'];
        $status = $input['status'];
//                dd($status);
        $remarks = $input['remarks'];
//                dd($input,$userId,$id,$status,$remarks);

        $checkStatusLevel1 = DB::table('frc_new_submission')
            ->select('emp_id', 'level1', 'level2', 'level3', 'level4')
            ->where('id', '=', $id)
            ->first();
//                dd($checkStatusLevel1);
        $emp_hierarchy_level = DB::table('oric_approval_hierarchy')
            ->select('*')
            ->where('emp_id', '=', $userId)
            ->count();


        if ($checkStatusLevel1->level1 == "P") {
            $level_no = 1;
//                    dd('ytes');
            $post['LEVEL1'] = $status;

            if ($status == "R") {
                $post['STATUS'] = 'R';
            }


            if ($remarks == null) {
                $post['LEVEL1_REMARKS'] = 'N/A';
            } else {
                $post['LEVEL1_REMARKS'] = $remarks;
            }
            $post['LEVEL1_APPROVAL_DATE'] = date('Y-m-d');

            $query = DB::table('frc_new_submission')
                ->where('id', $id)
                ->update($post);

            if ($query) {
                $record = "Status updated successfully";
            } else {
                $record = "Error updating status";
            }
//                    dd($record);
            //return $record;
//                    return redirect('/oric/approval')->with('status', $record);


            if ($level_no == $emp_hierarchy_level) {
                $checkCurrentStatusLevel = DB::table('frc_new_submission')
                    ->select('emp_id', 'level1', 'level2', 'level3', 'level4')
                    ->where('id', '=', $id)
                    ->first();

                if ($checkCurrentStatusLevel->level1 == "R") {
                    DB::table('frc_new_submission')
                        ->where('id', $id)
                        ->update(['status' => 'R']);
                }


            }
            if ($query) {
                $record = "Status updated successfully";
            } else {
                $record = "Error updating status";
            }
//                    dd($record);
            //return $record;
            return redirect('/frc/approval')->with('status', $record);
        } elseif ($checkStatusLevel1->level2 == "P") {
//                    dd($checkStatusLevel1->level2);
            $level_no = 2;
//                    dd($level_no);
            $post['LEVEL2'] = $status;
//                    dd($post);
            if ($status == "R") {
                $post['STATUS'] = 'R';
            }
//                    dd($post['STATUS']);

            if ($remarks == null) {
                $post['LEVEL2_REMARKS'] = 'N/A';
            } else {
                $post['LEVEL2_REMARKS'] = $remarks;
            }
//                    dd($post);
            $post['LEVEL2_APPROVAL_DATE'] = date('Y-m-d');
//                    dd($post);
            $query = DB::table('frc_new_submission')
                ->where('id', $id)
                ->update($post);
            if ($query) {
                $record = "Status updated successfully";
            } else {
                $record = "Error updating status";
            }
//                        dd($record);
            //return $record;
            return redirect('/frc/approval')->with('status', $record);
            //To Check The Employee Final Hierarchy Level
            $check_leave_status = DB::table('frc_new_submission')
                ->select('*')
                ->where('id', $id)
                ->first();

            if ($level_no == $emp_hierarchy_level) {

                $checkCurrentStatusLevel = DB::table('frc_new_submission')
                    ->select('emp_id', 'level1', 'level2', 'level3')
                    ->where('id', '=', $id)
                    ->first();

                if ($checkCurrentStatusLevel->level2 == "R") {
                    DB::table('frc_new_submission')
                        ->where('id', $id)
                        ->update(['status' => 'R']);
                }

                if ($query) {
                    $record = "Status updated successfully";
                } else {
                    $record = "Error updating status";
                }
//                        dd($record);
                //return $record;
                return redirect('/frc/approval')->with('status', $record);
            }
        }
//        elseif ($checkStatusLevel1->level3 == "P") {
//            $level_no = 3;
//            $post['LEVEL3'] = $status;
//
//            if ($status == "R") {
//                $post['STATUS'] = 'R';
//            }
//
//            if ($remarks == null) {
//                $post['LEVEL3_REMARKS'] = 'N/A';
//            } else {
//                $post['LEVEL3_REMARKS'] = $remarks;
//            }
//            $post['LEVEL3_APPROVAL_DATE'] = date('Y-m-d');
//
//            $query = DB::table('frc_new_submission')
//                ->where('id', $id)
//                ->update($post);
//            if ($query) {
//                $record = "Status updated successfully";
//            } else {
//                $record = "Error updating status";
//            }
//
//            //return $record;
//            return redirect('/frc/approval')->with('status', $record);
//
//            //To Check The Employee Final Hierarchy Level
//            $check_leave_status = DB::table('frc_new_submission')
//                ->select('*')
//                ->where('id', $id)
//                ->first();
//
//            if ($level_no == $emp_hierarchy_level) {
//
//                $checkCurrentStatusLevel = DB::table('frc_new_submission')
//                    ->select('emp_id', 'level1', 'level2', 'level3')
//                    ->where('id', '=', $id)
//                    ->first();
//
//                if ($checkCurrentStatusLevel->level3 == "R") {
//                    DB::table('frc_new_submission')
//                        ->where('id', $id)
//                        ->update(['status' => 'R']);
//                }
//
//
//            }
//
//            if ($query) {
//                $record = "Status updated successfully";
//            } else {
//                $record = "Error updating status";
//            }
//
//            //return $record;
//            return redirect('/frc/approval')->with('status', $record);
//
//        } elseif ($checkStatusLevel1->level4 == "P") {
////                    dd($checkStatusLevel1->level2);
//            $level_no = 2;
////                    dd($level_no);
//            $post['LEVEL4'] = $status;
////                    dd($post);
//            if ($status == "R") {
//                $post['STATUS'] = 'R';
//            }
////                    dd($post['STATUS']);
//
//            if ($remarks == null) {
//                $post['LEVEL4_REMARKS'] = 'N/A';
//            } else {
//                $post['LEVEL4_REMARKS'] = $remarks;
//            }
////                    dd($post);
//            $post['LEVEL4_APPROVAL_DATE'] = date('Y-m-d');
////                    dd($post);
//            $query = DB::table('frc_new_submission')
//                ->where('id', $id)
//                ->update($post);
//            if ($query) {
//                $record = "Status updated successfully";
//            } else {
//                $record = "Error updating status";
//            }
////                        dd($record);
//            //return $record;
//            return redirect('/frc/approval')->with('status', $record);
//            //To Check The Employee Final Hierarchy Level
//            $check_leave_status = DB::table('frc_new_submission')
//                ->select('*')
//                ->where('id', $id)
//                ->first();
//
//            if ($level_no == $emp_hierarchy_level) {
//
//                $checkCurrentStatusLevel = DB::table('frc_new_submission')
//                    ->select('emp_id', 'level1', 'level2', 'level3')
//                    ->where('id', '=', $id)
//                    ->first();
//
//                if ($checkCurrentStatusLevel->level4 == "R") {
//                    DB::table('frc_new_submission')
//                        ->where('id', $id)
//                        ->update(['status' => 'R']);
//                }
//
//                if ($query) {
//                    $record = "Status updated successfully";
//                } else {
//                    $record = "Error updating status";
//                }
////                        dd($record);
//                //return $record;
//                return redirect('/frc/approval')->with('status', $record);
//            }
//        }

    }

}
