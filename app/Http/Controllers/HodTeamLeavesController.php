<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HodTeamLeavesController extends Controller
{
    public function hodTeamLeaveList(Request $request)
    {
        $userprofile = $request->session()->get('userinfo');
        $emp_id = $userprofile->emp_id;

        //$check_authority = DB::select('select * from LEAVE_HIERARCHY where LEVEL_ID =' . $emp_id .' and emp_id!='. $emp_id );
        $check_authority = DB::table('leave_hierarchy as lh')
            ->join('employee_leaves as el', 'el.emp_id', '=', 'lh.emp_id')
            ->select('lh.emp_id', 'lh.level_id', 'lh.level_no', 'el.emp_id', 'el.id')
            ->where('lh.level_id', '=', $emp_id)
            ->where('lh.emp_id', '!=', $emp_id)
            ->orderByDesc('el.id')
            ->get();

        if (!empty($check_authority)) {

            $hod_team_leaves_level = collect([]);
            $status = "P";
            for ($level_no = 1; $level_no <= 5; $level_no++) {

                $hod_team_leaves_level = $hod_team_leaves_level->merge($this->getPendingLeavesToHod($emp_id, $level_no, $status)); // Contains foo and bar.
            }
            /*exit;
            foreach ($check_authority as $key => $value) {
                $hod_team_leaves_level = $hod_team_leaves_level->merge($this->getPendingLeavesToHod($emp_id, $value->level_no)); // Contains foo and bar.
            }*/

            //$hod_team_leaves_level = $hod_team_leaves_level->unique();
            return view('hod_pages.hod_leave_approval.hod_leave_approval_list')->with('hod_team_leaves', $hod_team_leaves_level);
        } else {
            return view('error_page.error_404');
        }
    }

    public function getPendingLeavesToHod($emp_id, $level, $status = "P")
    {

        if ($level != 1) {
            $previous_level = "el.level" . ($level - 1);
            $current_level = "el.level" . $level;

            $hod_team_leaves_level = DB::table('employee_leaves as el')
                ->join('hr_leaves as hl', 'el.leave_category', '=', 'hl.leave_id')
                ->join('employees as e', 'el.emp_id', '=', 'e.emp_id')
                ->join('projects as p', 'p.project_id', '=', 'e.project_id')
                ->join('emp_designation as ed', 'e.designation_id', '=', 'ed.designation_id')
                ->join('departments as dept', 'e.department_id', '=', 'dept.department_id')
                ->join('leave_hierarchy as lh', 'el.emp_id', '=', 'lh.emp_id')
                ->select(
                    'el.id',
                    'el.leave_type',
                    'el.leave_category',
                    'el.emp_id',
                    'el.total_days',
                    'el.start_date',
                    'el.end_date',
                    'el.reason',
                    'el.status',
                    'el.created_at',
                    'el.department_id',
                    'el.level1',
                    'el.level1_remarks',
                    'el.level1_approval_date',
                    'el.level2',
                    'el.level2_remarks',
                    'el.level2_approval_date',
                    'el.level3',
                    'el.level3_remarks',
                    'el.level3_approval_date',
                    'el.level4',
                    'el.level4_remarks',
                    'el.level4_approval_date',
                    'el.level5',
                    'el.level5_remarks',
                    'el.level5_approval_date',
                    'el.level6',
                    'el.level6_remarks',
                    'el.level6_approval_date',
                    'el.level7',
                    'el.level7_remarks',
                    'el.level7_approval_date',
                    'el.level8',
                    'el.level8_remarks',
                    'el.level8_approval_date',
                    'el.level9',
                    'el.level9_remarks',
                    'el.level9_approval_date',
                    'el.level10',
                    'el.level10_remarks',
                    'el.level10_approval_date',
                    'el.od_files',
                    'hl.leave_id',
                    'hl.leave_name',
                    'e.emp_id',
                    'e.emp_name',
                    'e.designation_id',
                    'p.project',
                    'ed.designation_id',
                    'ed.designation',
                    'dept.department_name as department',
                    'dept.department_id',
                    'lh.emp_id',
                    'lh.level_id',
                    'lh.level_no'
                )
                ->where('lh.level_id', '=', $emp_id)
                ->where($previous_level, '=', "A")
                ->where($current_level, '=', $status)
                ->where('lh.level_no', '=', $level)
                ->get();

            return $hod_team_leaves_level;
        } else if ($level == 1) {

            $current_level = "el.level" . $level;
            $hod_team_leaves_level_1 = collect([]);
            $hod_team_leaves_level = DB::table('employee_leaves as el')
                ->join('hr_leaves as hl', 'el.leave_category', '=', 'hl.leave_id')
                ->join('employees as e', 'el.emp_id', '=', 'e.emp_id')
                ->join('projects as p', 'p.project_id', '=', 'e.project_id')
                ->join('emp_designation as ed', 'e.designation_id', '=', 'ed.designation_id')
                ->join('leave_hierarchy as lh', 'el.emp_id', '=', 'lh.emp_id')
                ->select(
                    'el.id',
                    'el.leave_type',
                    'el.leave_category',
                    'el.emp_id',
                    'el.total_days',
                    'el.start_date',
                    'el.end_date',
                    'el.reason',
                    'el.status',
                    'el.created_at',
                    'el.department_id',
                    'el.level1',
                    'el.level1_remarks',
                    'el.level1_approval_date',
                    'el.level2',
                    'el.level2_remarks',
                    'el.level2_approval_date',
                    'el.level3',
                    'el.level3_remarks',
                    'el.level3_approval_date',
                    'el.level4',
                    'el.level4_remarks',
                    'el.level4_approval_date',
                    'el.level5',
                    'el.level5_remarks',
                    'el.level5_approval_date',
                    'el.level6',
                    'el.level6_remarks',
                    'el.level6_approval_date',
                    'el.level7',
                    'el.level7_remarks',
                    'el.level7_approval_date',
                    'el.level8',
                    'el.level8_remarks',
                    'el.level8_approval_date',
                    'el.level9',
                    'el.level9_remarks',
                    'el.level9_approval_date',
                    'el.level10',
                    'el.level10_remarks',
                    'el.level10_approval_date',
                    'el.od_files',
                    'hl.leave_id',
                    'hl.leave_name',
                    'e.emp_id',
                    'e.emp_name',
                    'e.designation_id',
                    'p.project',
                    'ed.designation_id',
                    'ed.designation',
                    'lh.emp_id',
                    'lh.level_id',
                    'lh.level_no'
                )
                ->where('lh.level_id', '=', $emp_id)
                ->where($current_level, '=', $status)
                ->where('lh.level_no', '=', $level)
                ->get();

            foreach ($hod_team_leaves_level as $key => $value) {
                if ($value->level_no == 1) {
                    $hod_team_leaves_level_1[$key] = $value;
                }
            }
            return $hod_team_leaves_level_1;
        }
    }


    public function hodTeamLeaveStatusUpdate(Request $request)
    {
        $post['id'] = $request->get('leave_id');
        $userId = $request->get('user_id');

        $checkStatusLevel1 = DB::table('employee_leaves')
            ->select('emp_id', 'total_days', 'leave_category', 'level1', 'level2', 'level3', 'level4', 'level5', 'level6', 'level7', 'level8', 'level9', 'level10')
            ->where('id', '=', $post['id'])
            ->first();

        $emp_hierarchy_level = DB::table('leave_hierarchy')
            ->select('*')
            ->where('emp_id', '=', $checkStatusLevel1->emp_id)
            ->count();

        //dd($checkStatusLevel1);

        if ($checkStatusLevel1->level1 == "P") {
            $level_no = 1;
            $post['LEVEL1'] = $request->get('leaveStatus');

            if ($request->get('leaveStatus') == "R") {
                $post['STATUS'] = 'Reject';
            }

            $remarks = $request->get('leaveRemarks');
            if ($remarks == null) {
                $post['LEVEL1_REMARKS'] = 'N/A';
            } else {
                $post['LEVEL1_REMARKS'] = $remarks;
            }
            $post['LEVEL1_APPROVAL_DATE'] = date('Y-m-d');

            $query = DB::table('employee_leaves')
                ->where('id', $post['id'])
                ->update($post);

            if ($query) {
                $record = "Leave status updated successfully";
            } else {
                $record = "Error updating leave status";
            }

            //To Check The Employee Final Hierarchy Level
            $check_leave_status = DB::table('employee_leaves as el')
                ->join('hr_leaves as hl', 'el.leave_category', '=', 'hl.leave_id')
                ->select('*')
                ->where('id', $post['id'])
                ->first();

            if ($level_no == $emp_hierarchy_level) {
                $checkCurrentStatusLevel = DB::table('employee_leaves')
                    ->select('emp_id', 'total_days', 'leave_category', 'level1', 'level2', 'level3', 'level4', 'level5', 'level6', 'level7', 'level8', 'level9', 'level10')
                    ->where('id', '=', $post['id'])
                    ->first();

                if ($checkCurrentStatusLevel->level1 == "R") {
                    DB::table('employee_leaves')
                        ->where('id', $post['id'])
                        ->update(['status' => 'Reject']);
                }

                if ($checkCurrentStatusLevel->level1 == "A") {

                    if ($check_leave_status->leave_category == 8) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,casual_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 6) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,earned_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 11) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,study_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 12) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,study_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 2) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,maternity_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 3) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,hajj_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 1) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,study_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 14) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,official_duty_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 17) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,compensatory_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    }

                    DB::table('employee_leaves')
                        ->where('id', $post['id'])
                        ->update(['status' => 'Approved']);

                    if ($checkCurrentStatusLevel->leave_category == 8) {

                        $checkLeaveBalanceCasual = DB::table('employee_leaves_entitled')
                            ->select('*')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->first();

                        $leaveCountCasual = $checkLeaveBalanceCasual->casual_leave - $checkStatusLevel1->total_days;

                        DB::table('employee_leaves_entitled')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->update(['casual_leave' => $leaveCountCasual]);
                    } elseif ($checkCurrentStatusLevel->leave_category == 6) {

                        $checkLeaveBalanceEarned = DB::table('employee_leaves_entitled')
                            ->select('*')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->first();

                        $leaveCountEarned = $checkLeaveBalanceEarned->earned_leave - $checkStatusLevel1->total_days;

                        DB::table('employee_leaves_entitled')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->update(['earned_leave' => $leaveCountEarned]);
                    } elseif ($checkCurrentStatusLevel->leave_category == 14) {

                        $checkLeaveBalanceEarned = DB::table('employee_leaves_entitled')
                            ->select('*')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->first();

                        $leaveCountEarned = $checkLeaveBalanceEarned->duty_leave - $checkStatusLevel1->total_days;

                        DB::table('employee_leaves_entitled')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->update(['duty_leave' => $leaveCountEarned]);
                    } elseif ($checkCurrentStatusLevel->leave_category == 17) {

                        $checkLeaveBalanceEarned = DB::table('employee_leaves_entitled')
                            ->select('*')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->first();

                        $leaveCountCompensatory = $checkLeaveBalanceEarned->compensatory_leave - $checkStatusLevel1->total_days;

                        DB::table('employee_leaves_entitled')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->update(['compensatory_leave' => $leaveCountCompensatory]);
                    }
                }
            }
            if ($query) {
                $record = "Leave status updated successfully";
            } else {
                $record = "Error updating leave status";
            }

            //return $record;
            return redirect('/hod/team/leaves')->with('status', $record);
        } elseif ($checkStatusLevel1->level2 == "P") {
            $level_no = 2;
            $post['LEVEL2'] = $request->get('leaveStatus');

            if ($request->get('leaveStatus') == "R") {
                $post['STATUS'] = 'Reject';
            }

            $remarks = $request->get('leaveRemarks');
            if ($remarks == null) {
                $post['LEVEL2_REMARKS'] = 'N/A';
            } else {
                $post['LEVEL2_REMARKS'] = $remarks;
            }
            $post['LEVEL2_APPROVAL_DATE'] = date('Y-m-d');

            $query = DB::table('employee_leaves')
                ->where('id', $post['id'])
                ->update($post);

            //To Check The Employee Final Hierarchy Level
            $check_leave_status = DB::table('employee_leaves')
                ->select('*')
                ->where('id', $post['id'])
                ->first();

            if ($level_no == $emp_hierarchy_level) {

                $checkCurrentStatusLevel = DB::table('employee_leaves')
                    ->select('emp_id', 'total_days', 'leave_category', 'level1', 'level2', 'level3', 'level4', 'level5', 'level6', 'level7', 'level8', 'level9', 'level10')
                    ->where('id', '=', $post['id'])
                    ->first();

                if ($checkCurrentStatusLevel->level2 == "R") {
                    DB::table('employee_leaves')
                        ->where('id', $post['id'])
                        ->update(['status' => 'Reject']);
                }

                if ($checkCurrentStatusLevel->level2 == "A") {

                    if ($check_leave_status->leave_category == 8) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,casual_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 6) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,earned_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 11) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,study_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 12) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,study_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 2) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,maternity_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 3) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,hajj_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 1) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,study_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 14) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,official_duty_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 17) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,compensatory_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    }

                    DB::table('employee_leaves')
                        ->where('id', $post['id'])
                        ->update(['status' => 'Approved']);

                    if ($checkCurrentStatusLevel->leave_category == 8) {

                        $checkLeaveBalanceCasual = DB::table('employee_leaves_entitled')
                            ->select('*')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->first();

                        $leaveCountCasual = $checkLeaveBalanceCasual->casual_leave - $checkStatusLevel1->total_days;

                        DB::table('employee_leaves_entitled')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->update(['casual_leave' => $leaveCountCasual]);
                    } elseif ($checkCurrentStatusLevel->leave_category == 6) {

                        $checkLeaveBalanceEarned = DB::table('employee_leaves_entitled')
                            ->select('*')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->first();

                        $leaveCountEarned = $checkLeaveBalanceEarned->earned_leave - $checkStatusLevel1->total_days;

                        DB::table('employee_leaves_entitled')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->update(['earned_leave' => $leaveCountEarned]);
                    } elseif ($checkCurrentStatusLevel->leave_category == 14) {

                        $checkLeaveBalanceEarned = DB::table('employee_leaves_entitled')
                            ->select('*')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->first();

                        $leaveCountEarned = $checkLeaveBalanceEarned->duty_leave - $checkStatusLevel1->total_days;

                        DB::table('employee_leaves_entitled')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->update(['duty_leave' => $leaveCountEarned]);
                    } elseif ($checkCurrentStatusLevel->leave_category == 17) {

                        $checkLeaveBalanceEarned = DB::table('employee_leaves_entitled')
                            ->select('*')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->first();

                        $leaveCountCompensatory = $checkLeaveBalanceEarned->compensatory_leave - $checkStatusLevel1->total_days;

                        DB::table('employee_leaves_entitled')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->update(['compensatory_leave' => $leaveCountCompensatory]);
                    }
                }
            }

            if ($query) {
                $record = "Leave status updated successfully";
            } else {
                $record = "Error updating leave status";
            }

            //return $record;
            return redirect('/hod/team/leaves')->with('status', $record);
        } elseif ($checkStatusLevel1->level3 == "P") {
            $level_no = 3;
            $post['LEVEL3'] = $request->get('leaveStatus');

            if ($request->get('leaveStatus') == "R") {
                $post['STATUS'] = 'Reject';
            }

            $remarks = $request->get('leaveRemarks');
            if ($remarks == null) {
                $post['LEVEL3_REMARKS'] = 'N/A';
            } else {
                $post['LEVEL3_REMARKS'] = $remarks;
            }
            $post['LEVEL3_APPROVAL_DATE'] = date('Y-m-d');

            $query = DB::table('employee_leaves')
                ->where('id', $post['id'])
                ->update($post);

            //To Check The Employee Final Hierarchy Level
            $check_leave_status = DB::table('employee_leaves')
                ->select('*')
                ->where('id', $post['id'])
                ->first();

            if ($level_no == $emp_hierarchy_level) {

                $checkCurrentStatusLevel = DB::table('employee_leaves')
                    ->select('emp_id', 'total_days', 'leave_category', 'level1', 'level2', 'level3', 'level4', 'level5', 'level6', 'level7', 'level8', 'level9', 'level10')
                    ->where('id', '=', $post['id'])
                    ->first();

                if ($checkCurrentStatusLevel->level3 == "R") {
                    DB::table('employee_leaves')
                        ->where('id', $post['id'])
                        ->update(['status' => 'Reject']);
                }

                if ($checkCurrentStatusLevel->level3 == "A") {

                    if ($check_leave_status->leave_category == 8) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,casual_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 6) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,earned_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 11) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,study_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 12) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,study_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 2) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,maternity_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 3) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,hajj_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 1) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,study_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 14) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,official_duty_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 17) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,compensatory_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    }

                    DB::table('employee_leaves')
                        ->where('id', $post['id'])
                        ->update(['status' => 'Approved']);

                    if ($checkCurrentStatusLevel->leave_category == 8) {

                        $checkLeaveBalanceCasual = DB::table('employee_leaves_entitled')
                            ->select('*')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->first();

                        $leaveCountCasual = $checkLeaveBalanceCasual->casual_leave - $checkStatusLevel1->total_days;

                        DB::table('employee_leaves_entitled')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->update(['casual_leave' => $leaveCountCasual]);
                    } elseif ($checkCurrentStatusLevel->leave_category == 6) {

                        $checkLeaveBalanceEarned = DB::table('employee_leaves_entitled')
                            ->select('*')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->first();

                        $leaveCountEarned = $checkLeaveBalanceEarned->earned_leave - $checkStatusLevel1->total_days;

                        DB::table('employee_leaves_entitled')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->update(['earned_leave' => $leaveCountEarned]);
                    } elseif ($checkCurrentStatusLevel->leave_category == 14) {

                        $checkLeaveBalanceEarned = DB::table('employee_leaves_entitled')
                            ->select('*')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->first();

                        $leaveCountEarned = $checkLeaveBalanceEarned->duty_leave - $checkStatusLevel1->total_days;

                        DB::table('employee_leaves_entitled')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->update(['duty_leave' => $leaveCountEarned]);
                    } elseif ($checkCurrentStatusLevel->leave_category == 17) {

                        $checkLeaveBalanceEarned = DB::table('employee_leaves_entitled')
                            ->select('*')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->first();

                        $leaveCountCompensatory = $checkLeaveBalanceEarned->compensatory_leave - $checkStatusLevel1->total_days;

                        DB::table('employee_leaves_entitled')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->update(['compensatory_leave' => $leaveCountCompensatory]);
                    }
                }
            }

            if ($query) {
                $record = "Leave status updated successfully";
            } else {
                $record = "Error updating leave status";
            }

            //return $record;
            return redirect('/hod/team/leaves')->with('status', $record);
        } elseif ($checkStatusLevel1->level4 == "P") {
            $level_no = 4;
            $post['LEVEL4'] = $request->get('leaveStatus');

            if ($request->get('leaveStatus') == "R") {
                $post['STATUS'] = 'Reject';
            }

            $remarks = $request->get('leaveRemarks');
            if ($remarks == null) {
                $post['LEVEL4_REMARKS'] = 'N/A';
            } else {
                $post['LEVEL4_REMARKS'] = $remarks;
            }
            $post['LEVEL4_APPROVAL_DATE'] = date('Y-m-d');

            $query = DB::table('employee_leaves')
                ->where('id', $post['id'])
                ->update($post);

            //To Check The Employee Final Hierarchy Level
            $check_leave_status = DB::table('employee_leaves')
                ->select('*')
                ->where('id', $post['id'])
                ->first();

            if ($level_no == $emp_hierarchy_level) {

                $checkCurrentStatusLevel = DB::table('employee_leaves')
                    ->select('emp_id', 'total_days', 'leave_category', 'level1', 'level2', 'level3', 'level4', 'level5', 'level6', 'level7', 'level8', 'level9', 'level10')
                    ->where('id', '=', $post['id'])
                    ->first();

                if ($checkCurrentStatusLevel->level4 == "R") {
                    DB::table('employee_leaves')
                        ->where('id', $post['id'])
                        ->update(['status' => 'Reject']);
                }

                if ($checkCurrentStatusLevel->level4 == "A") {

                    if ($check_leave_status->leave_category == 8) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,casual_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 6) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,earned_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 11) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,study_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 12) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,study_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 2) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,maternity_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 3) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,hajj_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 1) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,study_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 14) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,official_duty_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 17) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,compensatory_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    }

                    DB::table('employee_leaves')
                        ->where('id', $post['id'])
                        ->update(['status' => 'Approved']);

                    if ($checkCurrentStatusLevel->leave_category == 8) {

                        $checkLeaveBalanceCasual = DB::table('employee_leaves_entitled')
                            ->select('*')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->first();

                        $leaveCountCasual = $checkLeaveBalanceCasual->casual_leave - $checkStatusLevel1->total_days;

                        DB::table('employee_leaves_entitled')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->update(['casual_leave' => $leaveCountCasual]);
                    } elseif ($checkCurrentStatusLevel->leave_category == 6) {

                        $checkLeaveBalanceEarned = DB::table('employee_leaves_entitled')
                            ->select('*')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->first();

                        $leaveCountEarned = $checkLeaveBalanceEarned->earned_leave - $checkStatusLevel1->total_days;

                        DB::table('employee_leaves_entitled')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->update(['earned_leave' => $leaveCountEarned]);
                    } elseif ($checkCurrentStatusLevel->leave_category == 14) {

                        $checkLeaveBalanceEarned = DB::table('employee_leaves_entitled')
                            ->select('*')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->first();

                        $leaveCountEarned = $checkLeaveBalanceEarned->duty_leave - $checkStatusLevel1->total_days;

                        DB::table('employee_leaves_entitled')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->update(['duty_leave' => $leaveCountEarned]);
                    } elseif ($checkCurrentStatusLevel->leave_category == 17) {

                        $checkLeaveBalanceEarned = DB::table('employee_leaves_entitled')
                            ->select('*')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->first();

                        $leaveCountCompensatory = $checkLeaveBalanceEarned->compensatory_leave - $checkStatusLevel1->total_days;

                        DB::table('employee_leaves_entitled')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->update(['compensatory_leave' => $leaveCountCompensatory]);
                    }
                }
            }

            if ($query) {
                $record = "Leave status updated successfully";
            } else {
                $record = "Error updating leave status";
            }

            //return $record;
            return redirect('/hod/team/leaves')->with('status', $record);
        } elseif ($checkStatusLevel1->level5 == "P") {
            $level_no = 5;
            $post['LEVEL5'] = $request->get('leaveStatus');

            if ($request->get('leaveStatus') == "R") {
                $post['STATUS'] = 'Reject';
            }

            $remarks = $request->get('leaveRemarks');
            if ($remarks == null) {
                $post['LEVEL5_REMARKS'] = 'N/A';
            } else {
                $post['LEVEL5_REMARKS'] = $remarks;
            }
            $post['LEVEL5_APPROVAL_DATE'] = date('Y-m-d');

            $query = DB::table('employee_leaves')
                ->where('id', $post['id'])
                ->update($post);

            //To Check The Employee Final Hierarchy Level
            $check_leave_status = DB::table('employee_leaves')
                ->select('*')
                ->where('id', $post['id'])
                ->first();

            if ($level_no == $emp_hierarchy_level) {

                $checkCurrentStatusLevel = DB::table('employee_leaves')
                    ->select('emp_id', 'total_days', 'leave_category', 'level1', 'level2', 'level3', 'level4', 'level5', 'level6', 'level7', 'level8', 'level9', 'level10')
                    ->where('id', '=', $post['id'])
                    ->first();

                if ($checkCurrentStatusLevel->level5 == "R") {
                    DB::table('employee_leaves')
                        ->where('id', $post['id'])
                        ->update(['status' => 'Reject']);
                }

                if ($checkCurrentStatusLevel->level5 == "A") {

                    if ($check_leave_status->leave_category == 8) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,casual_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 6) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,earned_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 11) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,study_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 12) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,study_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 2) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,maternity_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 3) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,hajj_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 1) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,study_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 14) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,official_duty_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 17) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,compensatory_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    }

                    DB::table('employee_leaves')
                        ->where('id', $post['id'])
                        ->update(['status' => 'Approved']);

                    if ($checkCurrentStatusLevel->leave_category == 8) {

                        $checkLeaveBalanceCasual = DB::table('employee_leaves_entitled')
                            ->select('*')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->first();

                        $leaveCountCasual = $checkLeaveBalanceCasual->casual_leave - $checkStatusLevel1->total_days;

                        DB::table('employee_leaves_entitled')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->update(['casual_leave' => $leaveCountCasual]);
                    } elseif ($checkCurrentStatusLevel->leave_category == 6) {

                        $checkLeaveBalanceEarned = DB::table('employee_leaves_entitled')
                            ->select('*')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->first();

                        $leaveCountEarned = $checkLeaveBalanceEarned->earned_leave - $checkStatusLevel1->total_days;

                        DB::table('employee_leaves_entitled')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->update(['earned_leave' => $leaveCountEarned]);
                    } elseif ($checkCurrentStatusLevel->leave_category == 14) {

                        $checkLeaveBalanceEarned = DB::table('employee_leaves_entitled')
                            ->select('*')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->first();

                        $leaveCountEarned = $checkLeaveBalanceEarned->duty_leave - $checkStatusLevel1->total_days;

                        DB::table('employee_leaves_entitled')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->update(['duty_leave' => $leaveCountEarned]);
                    } elseif ($checkCurrentStatusLevel->leave_category == 17) {

                        $checkLeaveBalanceEarned = DB::table('employee_leaves_entitled')
                            ->select('*')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->first();

                        $leaveCountCompensatory = $checkLeaveBalanceEarned->compensatory_leave - $checkStatusLevel1->total_days;

                        DB::table('employee_leaves_entitled')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->update(['compensatory_leave' => $leaveCountCompensatory]);
                    }
                }
            }

            if ($query) {
                $record = "Leave status updated successfully";
            } else {
                $record = "Error updating leave status";
            }

            //return $record;
            return redirect('/hod/team/leaves')->with('status', $record);
        } elseif ($checkStatusLevel1->level6 == "P") {
            $level_no = 6;
            $post['LEVEL6'] = $request->get('leaveStatus');

            if ($request->get('leaveStatus') == "R") {
                $post['STATUS'] = 'Reject';
            }

            $remarks = $request->get('leaveRemarks');
            if ($remarks == null) {
                $post['LEVEL6_REMARKS'] = 'N/A';
            } else {
                $post['LEVEL6_REMARKS'] = $remarks;
            }
            $post['LEVEL6_APPROVAL_DATE'] = date('Y-m-d');

            $query = DB::table('employee_leaves')
                ->where('id', $post['id'])
                ->update($post);

            //To Check The Employee Final Hierarchy Level
            $check_leave_status = DB::table('employee_leaves')
                ->select('*')
                ->where('id', $post['id'])
                ->first();

            if ($level_no == $emp_hierarchy_level) {

                $checkCurrentStatusLevel = DB::table('employee_leaves')
                    ->select('emp_id', 'total_days', 'leave_category', 'level1', 'level2', 'level3', 'level4', 'level5', 'level6', 'level7', 'level8', 'level9', 'level10')
                    ->where('id', '=', $post['id'])
                    ->first();

                if ($checkCurrentStatusLevel->level6 == "R") {
                    DB::table('employee_leaves')
                        ->where('id', $post['id'])
                        ->update(['status' => 'Reject']);
                }

                if ($checkCurrentStatusLevel->level6 == "A") {

                    if ($check_leave_status->leave_category == 8) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,casual_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 6) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,earned_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 11) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,study_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 12) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,study_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 2) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,maternity_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 3) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,hajj_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 1) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,study_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 14) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,official_duty_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 17) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,compensatory_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    }

                    DB::table('employee_leaves')
                        ->where('id', $post['id'])
                        ->update(['status' => 'Approved']);

                    if ($checkCurrentStatusLevel->leave_category == 8) {

                        $checkLeaveBalanceCasual = DB::table('employee_leaves_entitled')
                            ->select('*')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->first();

                        $leaveCountCasual = $checkLeaveBalanceCasual->casual_leave - $checkStatusLevel1->total_days;

                        DB::table('employee_leaves_entitled')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->update(['casual_leave' => $leaveCountCasual]);
                    } elseif ($checkCurrentStatusLevel->leave_category == 6) {

                        $checkLeaveBalanceEarned = DB::table('employee_leaves_entitled')
                            ->select('*')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->first();

                        $leaveCountEarned = $checkLeaveBalanceEarned->earned_leave - $checkStatusLevel1->total_days;

                        DB::table('employee_leaves_entitled')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->update(['earned_leave' => $leaveCountEarned]);
                    } elseif ($checkCurrentStatusLevel->leave_category == 14) {

                        $checkLeaveBalanceEarned = DB::table('employee_leaves_entitled')
                            ->select('*')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->first();

                        $leaveCountEarned = $checkLeaveBalanceEarned->duty_leave - $checkStatusLevel1->total_days;

                        DB::table('employee_leaves_entitled')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->update(['duty_leave' => $leaveCountEarned]);
                    } elseif ($checkCurrentStatusLevel->leave_category == 17) {

                        $checkLeaveBalanceEarned = DB::table('employee_leaves_entitled')
                            ->select('*')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->first();

                        $leaveCountCompensatory = $checkLeaveBalanceEarned->compensatory_leave - $checkStatusLevel1->total_days;

                        DB::table('employee_leaves_entitled')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->update(['compensatory_leave' => $leaveCountCompensatory]);
                    }
                }
            }

            if ($query) {
                $record = "Leave status updated successfully";
            } else {
                $record = "Error updating leave status";
            }

            //return $record;
            return redirect('/hod/team/leaves')->with('status', $record);
        } elseif ($checkStatusLevel1->level7 == "P") {
            $level_no = 7;
            $post['LEVEL7'] = $request->get('leaveStatus');

            if ($request->get('leaveStatus') == "R") {
                $post['STATUS'] = 'Reject';
            }

            $remarks = $request->get('leaveRemarks');
            if ($remarks == null) {
                $post['LEVEL7_REMARKS'] = 'N/A';
            } else {
                $post['LEVEL7_REMARKS'] = $remarks;
            }
            $post['LEVEL7_APPROVAL_DATE'] = date('Y-m-d');

            $query = DB::table('employee_leaves')
                ->where('id', $post['id'])
                ->update($post);

            //To Check The Employee Final Hierarchy Level
            $check_leave_status = DB::table('employee_leaves')
                ->select('*')
                ->where('id', $post['id'])
                ->first();

            if ($level_no == $emp_hierarchy_level) {

                $checkCurrentStatusLevel = DB::table('employee_leaves')
                    ->select('emp_id', 'total_days', 'leave_category', 'level1', 'level2', 'level3', 'level4', 'level5', 'level6', 'level7', 'level8', 'level9', 'level10')
                    ->where('id', '=', $post['id'])
                    ->first();

                if ($checkCurrentStatusLevel->level7 == "R") {
                    DB::table('employee_leaves')
                        ->where('id', $post['id'])
                        ->update(['status' => 'Reject']);
                }

                if ($checkCurrentStatusLevel->level7 == "A") {

                    if ($check_leave_status->leave_category == 8) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,casual_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 6) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,earned_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 11) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,study_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 12) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,study_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 2) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,maternity_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 3) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,hajj_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 1) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,study_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 14) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,official_duty_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 17) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,compensatory_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    }

                    DB::table('employee_leaves')
                        ->where('id', $post['id'])
                        ->update(['status' => 'Approved']);

                    if ($checkCurrentStatusLevel->leave_category == 8) {

                        $checkLeaveBalanceCasual = DB::table('employee_leaves_entitled')
                            ->select('*')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->first();

                        $leaveCountCasual = $checkLeaveBalanceCasual->casual_leave - $checkStatusLevel1->total_days;

                        DB::table('employee_leaves_entitled')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->update(['casual_leave' => $leaveCountCasual]);
                    } elseif ($checkCurrentStatusLevel->leave_category == 6) {

                        $checkLeaveBalanceEarned = DB::table('employee_leaves_entitled')
                            ->select('*')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->first();

                        $leaveCountEarned = $checkLeaveBalanceEarned->earned_leave - $checkStatusLevel1->total_days;

                        DB::table('employee_leaves_entitled')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->update(['earned_leave' => $leaveCountEarned]);
                    } elseif ($checkCurrentStatusLevel->leave_category == 14) {

                        $checkLeaveBalanceEarned = DB::table('employee_leaves_entitled')
                            ->select('*')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->first();

                        $leaveCountEarned = $checkLeaveBalanceEarned->duty_leave - $checkStatusLevel1->total_days;

                        DB::table('employee_leaves_entitled')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->update(['duty_leave' => $leaveCountEarned]);
                    } elseif ($checkCurrentStatusLevel->leave_category == 17) {

                        $checkLeaveBalanceEarned = DB::table('employee_leaves_entitled')
                            ->select('*')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->first();

                        $leaveCountCompensatory = $checkLeaveBalanceEarned->compensatory_leave - $checkStatusLevel1->total_days;

                        DB::table('employee_leaves_entitled')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->update(['compensatory_leave' => $leaveCountCompensatory]);
                    }
                }
            }

            if ($query) {
                $record = "Leave status updated successfully";
            } else {
                $record = "Error updating leave status";
            }

            //return $record;
            return redirect('/hod/team/leaves')->with('status', $record);
        } elseif ($checkStatusLevel1->level8 == "P") {
            $level_no = 8;
            $post['LEVEL8'] = $request->get('leaveStatus');

            if ($request->get('leaveStatus') == "R") {
                $post['STATUS'] = 'Reject';
            }

            $remarks = $request->get('leaveRemarks');
            if ($remarks == null) {
                $post['LEVEL8_REMARKS'] = 'N/A';
            } else {
                $post['LEVEL8_REMARKS'] = $remarks;
            }
            $post['LEVEL8_APPROVAL_DATE'] = date('Y-m-d');

            $query = DB::table('employee_leaves')
                ->where('id', $post['id'])
                ->update($post);

            //To Check The Employee Final Hierarchy Level
            $check_leave_status = DB::table('employee_leaves')
                ->select('*')
                ->where('id', $post['id'])
                ->first();

            if ($level_no == $emp_hierarchy_level) {

                $checkCurrentStatusLevel = DB::table('employee_leaves')
                    ->select('emp_id', 'total_days', 'leave_category', 'level1', 'level2', 'level3', 'level4', 'level5', 'level6', 'level7', 'level8', 'level9', 'level10')
                    ->where('id', '=', $post['id'])
                    ->first();

                if ($checkCurrentStatusLevel->level8 == "R") {
                    DB::table('employee_leaves')
                        ->where('id', $post['id'])
                        ->update(['status' => 'Reject']);
                }

                if ($checkCurrentStatusLevel->level8 == "A") {

                    if ($check_leave_status->leave_category == 8) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,casual_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 6) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,earned_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 11) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,study_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 12) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,study_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 2) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,maternity_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 3) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,hajj_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 1) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,study_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 14) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,official_duty_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 17) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,compensatory_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    }

                    DB::table('employee_leaves')
                        ->where('id', $post['id'])
                        ->update(['status' => 'Approved']);

                    if ($checkCurrentStatusLevel->leave_category == 8) {

                        $checkLeaveBalanceCasual = DB::table('employee_leaves_entitled')
                            ->select('*')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->first();

                        $leaveCountCasual = $checkLeaveBalanceCasual->casual_leave - $checkStatusLevel1->total_days;

                        DB::table('employee_leaves_entitled')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->update(['casual_leave' => $leaveCountCasual]);
                    } elseif ($checkCurrentStatusLevel->leave_category == 6) {

                        $checkLeaveBalanceEarned = DB::table('employee_leaves_entitled')
                            ->select('*')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->first();

                        $leaveCountEarned = $checkLeaveBalanceEarned->earned_leave - $checkStatusLevel1->total_days;

                        DB::table('employee_leaves_entitled')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->update(['earned_leave' => $leaveCountEarned]);
                    } elseif ($checkCurrentStatusLevel->leave_category == 14) {

                        $checkLeaveBalanceEarned = DB::table('employee_leaves_entitled')
                            ->select('*')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->first();

                        $leaveCountEarned = $checkLeaveBalanceEarned->duty_leave - $checkStatusLevel1->total_days;

                        DB::table('employee_leaves_entitled')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->update(['duty_leave' => $leaveCountEarned]);
                    } elseif ($checkCurrentStatusLevel->leave_category == 17) {

                        $checkLeaveBalanceEarned = DB::table('employee_leaves_entitled')
                            ->select('*')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->first();

                        $leaveCountCompensatory = $checkLeaveBalanceEarned->compensatory_leave - $checkStatusLevel1->total_days;

                        DB::table('employee_leaves_entitled')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->update(['compensatory_leave' => $leaveCountCompensatory]);
                    }
                }
            }

            if ($query) {
                $record = "Leave status updated successfully";
            } else {
                $record = "Error updating leave status";
            }

            //return $record;
            return redirect('/hod/team/leaves')->with('status', $record);
        } elseif ($checkStatusLevel1->level9 == "P") {
            $level_no = 9;
            $post['LEVEL9'] = $request->get('leaveStatus');

            if ($request->get('leaveStatus') == "R") {
                $post['STATUS'] = 'Reject';
            }

            $remarks = $request->get('leaveRemarks');
            if ($remarks == null) {
                $post['LEVEL9_REMARKS'] = 'N/A';
            } else {
                $post['LEVEL9_REMARKS'] = $remarks;
            }
            $post['LEVEL9_APPROVAL_DATE'] = date('Y-m-d');

            $query = DB::table('employee_leaves')
                ->where('id', $post['id'])
                ->update($post);

            //To Check The Employee Final Hierarchy Level
            $check_leave_status = DB::table('employee_leaves')
                ->select('*')
                ->where('id', $post['id'])
                ->first();

            if ($level_no == $emp_hierarchy_level) {

                $checkCurrentStatusLevel = DB::table('employee_leaves')
                    ->select('emp_id', 'total_days', 'leave_category', 'level1', 'level2', 'level3', 'level4', 'level5', 'level6', 'level7', 'level8', 'level9', 'level10')
                    ->where('id', '=', $post['id'])
                    ->first();

                if ($checkCurrentStatusLevel->level9 == "R") {
                    DB::table('employee_leaves')
                        ->where('id', $post['id'])
                        ->update(['status' => 'Reject']);
                }

                if ($checkCurrentStatusLevel->level9 == "A") {

                    if ($check_leave_status->leave_category == 8) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,casual_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 6) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,earned_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 11) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,study_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 12) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,study_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 2) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,maternity_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 3) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,hajj_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 1) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,study_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 14) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,official_duty_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 17) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,compensatory_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    }

                    DB::table('employee_leaves')
                        ->where('id', $post['id'])
                        ->update(['status' => 'Approved']);

                    if ($checkCurrentStatusLevel->leave_category == 8) {

                        $checkLeaveBalanceCasual = DB::table('employee_leaves_entitled')
                            ->select('*')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->first();

                        $leaveCountCasual = $checkLeaveBalanceCasual->casual_leave - $checkStatusLevel1->total_days;

                        DB::table('employee_leaves_entitled')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->update(['casual_leave' => $leaveCountCasual]);
                    } elseif ($checkCurrentStatusLevel->leave_category == 6) {

                        $checkLeaveBalanceEarned = DB::table('employee_leaves_entitled')
                            ->select('*')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->first();

                        $leaveCountEarned = $checkLeaveBalanceEarned->earned_leave - $checkStatusLevel1->total_days;

                        DB::table('employee_leaves_entitled')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->update(['earned_leave' => $leaveCountEarned]);
                    } elseif ($checkCurrentStatusLevel->leave_category == 14) {

                        $checkLeaveBalanceEarned = DB::table('employee_leaves_entitled')
                            ->select('*')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->first();

                        $leaveCountEarned = $checkLeaveBalanceEarned->duty_leave - $checkStatusLevel1->total_days;

                        DB::table('employee_leaves_entitled')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->update(['duty_leave' => $leaveCountEarned]);
                    } elseif ($checkCurrentStatusLevel->leave_category == 17) {

                        $checkLeaveBalanceEarned = DB::table('employee_leaves_entitled')
                            ->select('*')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->first();

                        $leaveCountCompensatory = $checkLeaveBalanceEarned->compensatory_leave - $checkStatusLevel1->total_days;

                        DB::table('employee_leaves_entitled')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->update(['compensatory_leave' => $leaveCountCompensatory]);
                    }
                }
            }

            if ($query) {
                $record = "Leave status updated successfully";
            } else {
                $record = "Error updating leave status";
            }

            //return $record;
            return redirect('/hod/team/leaves')->with('status', $record);
        } elseif ($checkStatusLevel1->level10 == "P") {
            $level_no = 10;
            $post['LEVEL10'] = $request->get('leaveStatus');

            if ($request->get('leaveStatus') == "R") {
                $post['STATUS'] = 'Reject';
            }

            $remarks = $request->get('leaveRemarks');
            if ($remarks == null) {
                $post['LEVEL10_REMARKS'] = 'N/A';
            } else {
                $post['LEVEL10_REMARKS'] = $remarks;
            }
            $post['LEVEL10_APPROVAL_DATE'] = date('Y-m-d');

            $query = DB::table('employee_leaves')
                ->where('id', $post['id'])
                ->update($post);

            //To Check The Employee Final Hierarchy Level
            $check_leave_status = DB::table('employee_leaves')
                ->select('*')
                ->where('id', $post['id'])
                ->first();

            if ($level_no == $emp_hierarchy_level) {

                $checkCurrentStatusLevel = DB::table('employee_leaves')
                    ->select('emp_id', 'total_days', 'leave_category', 'level1', 'level2', 'level3', 'level4', 'level5', 'level6', 'level7', 'level8', 'level9', 'level10')
                    ->where('id', '=', $post['id'])
                    ->first();

                if ($checkCurrentStatusLevel->level10 == "R") {
                    DB::table('employee_leaves')
                        ->where('id', $post['id'])
                        ->update(['status' => 'Reject']);
                }

                if ($checkCurrentStatusLevel->level10 == "A") {

                    if ($check_leave_status->leave_category == 8) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,casual_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 6) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,earned_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 11) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,study_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 12) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,study_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 2) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,maternity_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 3) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,hajj_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 1) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,study_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 14) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,official_duty_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 17) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,compensatory_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    }

                    DB::table('employee_leaves')
                        ->where('id', $post['id'])
                        ->update(['status' => 'Approved']);

                    if ($checkCurrentStatusLevel->leave_category == 8) {

                        $checkLeaveBalanceCasual = DB::table('employee_leaves_entitled')
                            ->select('*')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->first();

                        $leaveCountCasual = $checkLeaveBalanceCasual->casual_leave - $checkStatusLevel1->total_days;

                        DB::table('employee_leaves_entitled')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->update(['casual_leave' => $leaveCountCasual]);
                    } elseif ($checkCurrentStatusLevel->leave_category == 6) {

                        $checkLeaveBalanceEarned = DB::table('employee_leaves_entitled')
                            ->select('*')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->first();

                        $leaveCountEarned = $checkLeaveBalanceEarned->earned_leave - $checkStatusLevel1->total_days;

                        DB::table('employee_leaves_entitled')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->update(['earned_leave' => $leaveCountEarned]);
                    } elseif ($checkCurrentStatusLevel->leave_category == 14) {

                        $checkLeaveBalanceEarned = DB::table('employee_leaves_entitled')
                            ->select('*')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->first();

                        $leaveCountEarned = $checkLeaveBalanceEarned->duty_leave - $checkStatusLevel1->total_days;

                        DB::table('employee_leaves_entitled')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->update(['duty_leave' => $leaveCountEarned]);
                    } elseif ($checkCurrentStatusLevel->leave_category == 17) {

                        $checkLeaveBalanceEarned = DB::table('employee_leaves_entitled')
                            ->select('*')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->first();

                        $leaveCountCompensatory = $checkLeaveBalanceEarned->compensatory_leave - $checkStatusLevel1->total_days;

                        DB::table('employee_leaves_entitled')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->update(['compensatory_leave' => $leaveCountCompensatory]);
                    }
                }
            }

            if ($query) {
                $record = "Leave status updated successfully";
            } else {
                $record = "Error updating leave status";
            }

            //return $record;
            return redirect('/hod/team/leaves')->with('status', $record);
        }
    }

    public function hodTeamLeaveStatusUpdateAjax(Request $request)
    {
        $post['id'] = $request->get('leave_id');
        $userId = $request->get('user_id');

        $checkStatusLevel1 = DB::table('employee_leaves')
            ->select('emp_id', 'total_days', 'leave_category', 'level1', 'level2', 'level3', 'level4', 'level5', 'level6', 'level7', 'level8', 'level9', 'level10')
            ->where('id', '=', $post['id'])
            ->first();

        $emp_hierarchy_level = DB::table('leave_hierarchy')
            ->select('*')
            ->where('emp_id', '=', $checkStatusLevel1->emp_id)
            ->count();


        if ($checkStatusLevel1->level1 == "P") {
            $level_no = 1;
            $post['LEVEL1'] = $request->get('leaveStatus');

            if ($request->get('leaveStatus') == "R") {
                $post['STATUS'] = 'Reject';
            }

            $remarks = $request->get('leaveRemarks');
            if ($remarks == null) {
                $post['LEVEL1_REMARKS'] = 'N/A';
            } else {
                $post['LEVEL1_REMARKS'] = $remarks;
            }
            $post['LEVEL1_APPROVAL_DATE'] = date('Y-m-d');

            $query = DB::table('employee_leaves')
                ->where('id', $post['id'])
                ->update($post);

            //To Check The Employee Final Hierarchy Level
            $check_leave_status = DB::table('employee_leaves as el')
                ->join('hr_leaves as hl', 'el.leave_category', '=', 'hl.leave_id')
                ->select('*')
                ->where('id', $post['id'])
                ->first();

            if ($level_no == $emp_hierarchy_level) {

                $checkCurrentStatusLevel = DB::table('employee_leaves')
                    ->select('emp_id', 'total_days', 'leave_category', 'level1', 'level2', 'level3', 'level4', 'level5', 'level6', 'level7', 'level8', 'level9', 'level10')
                    ->where('id', '=', $post['id'])
                    ->first();

                if ($checkCurrentStatusLevel->level1 == "R") {
                    DB::table('employee_leaves')
                        ->where('id', $post['id'])
                        ->update(['status' => 'Reject']);
                }

                if ($checkCurrentStatusLevel->level1 == "A") {

                    if ($check_leave_status->leave_category == 8) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,casual_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 6) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,earned_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 11) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,study_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 12) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,study_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 2) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,maternity_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 3) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,hajj_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 1) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,study_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 14) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,official_duty_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 17) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,compensatory_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    }

                    DB::table('employee_leaves')
                        ->where('id', $post['id'])
                        ->update(['status' => 'Approved']);

                    if ($checkCurrentStatusLevel->leave_category == 8) {

                        $checkLeaveBalanceCasual = DB::table('employee_leaves_entitled')
                            ->select('*')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->first();

                        $leaveCountCasual = $checkLeaveBalanceCasual->casual_leave - $checkStatusLevel1->total_days;

                        DB::table('employee_leaves_entitled')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->update(['casual_leave' => $leaveCountCasual]);
                    } elseif ($checkCurrentStatusLevel->leave_category == 6) {

                        $checkLeaveBalanceEarned = DB::table('employee_leaves_entitled')
                            ->select('*')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->first();

                        $leaveCountEarned = $checkLeaveBalanceEarned->earned_leave - $checkStatusLevel1->total_days;

                        DB::table('employee_leaves_entitled')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->update(['earned_leave' => $leaveCountEarned]);
                    } elseif ($checkCurrentStatusLevel->leave_category == 14) {

                        $checkLeaveBalanceDuty = DB::table('employee_leaves_entitled')
                            ->select('*')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->first();

                        $leaveCountDuty = $checkLeaveBalanceDuty->duty_leave - $checkStatusLevel1->total_days;

                        DB::table('employee_leaves_entitled')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->update(['duty_leave' => $leaveCountDuty]);
                    } elseif ($checkCurrentStatusLevel->leave_category == 17) {

                        $checkLeaveBalanceEarned = DB::table('employee_leaves_entitled')
                            ->select('*')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->first();

                        $leaveCountCompensatory = $checkLeaveBalanceEarned->compensatory_leave - $checkStatusLevel1->total_days;

                        DB::table('employee_leaves_entitled')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->update(['compensatory_leave' => $leaveCountCompensatory]);
                    }
                }
            }

            $check_authority = DB::select('select * from LEAVE_HIERARCHY where LEVEL_ID =' . $userId . ' and emp_id!=' . $userId);

            if (!empty($check_authority)) {
                $check_authority = $check_authority[0];
                $level = intval($check_authority->level_no);

                if ($level != 1) {
                    $previous_level = "el.level" . ($level - 1);
                    $current_level = "el.level" . $level;


                    $hod_team_leaves_level = DB::table('employee_leaves as el')
                        ->join('hr_leaves as hl', 'el.leave_category', '=', 'hl.leave_id')
                        ->join('employees as e', 'el.emp_id', '=', 'e.emp_id')
                        ->join('emp_designation as ed', 'e.designation_id', '=', 'ed.designation_id')
                        ->join('departments as dept', 'e.department_id', '=', 'dept.department_id')
                        ->join('leave_hierarchy as lh', 'el.emp_id', '=', 'lh.emp_id')
                        ->select(
                            'el.id',
                            'el.leave_type',
                            'el.leave_category',
                            'el.emp_id',
                            'el.total_days',
                            'el.start_date',
                            'el.end_date',
                            'el.reason',
                            'el.status',
                            'el.created_at',
                            'el.department_id',
                            'el.level1',
                            'el.level1_remarks',
                            'el.level1_approval_date',
                            'el.level2',
                            'el.level2_remarks',
                            'el.level2_approval_date',
                            'el.level3',
                            'el.level3_remarks',
                            'el.level3_approval_date',
                            'el.level4',
                            'el.level4_remarks',
                            'el.level4_approval_date',
                            'el.level5',
                            'el.level5_remarks',
                            'el.level5_approval_date',
                            'el.level6',
                            'el.level6_remarks',
                            'el.level6_approval_date',
                            'el.level7',
                            'el.level7_remarks',
                            'el.level7_approval_date',
                            'el.level8',
                            'el.level8_remarks',
                            'el.level8_approval_date',
                            'el.level9',
                            'el.level9_remarks',
                            'el.level9_approval_date',
                            'el.level10',
                            'el.level10_remarks',
                            'el.level10_approval_date',
                            'hl.leave_id',
                            'hl.leave_name',
                            'e.emp_id',
                            'e.emp_name',
                            'e.designation_id',
                            'ed.designation_id',
                            'ed.designation',
                            'dept.department_name as department',
                            'dept.department_id',
                            'lh.emp_id',
                            'lh.level_id',
                            'lh.level_no'
                        )
                        ->where('lh.level_id', '=', $userId)
                        ->where($current_level, '=', "P")
                        ->where($previous_level, '=', "A")
                        ->get();

                    $record = '';
                    foreach ($hod_team_leaves_level as $key => $val) :
                        $record .= '<tr>
                                                <td>' . ++$key . '</td>
                                                <td>' . $val->id . '</td>
                                                <td>' . $val->emp_id . '</td>
                                                <td>' . $val->emp_name . '</td>
                                                <td>' . $val->designation . '</td>
                                                <td>' . $val->department . '</td>
                                                <td>' . date('d-M-Y', strtotime($val->start_date)) . '</td>
                                                <td>' . date('d-M-Y', strtotime($val->end_date)) . '</td>
                                                <td>' . $val->leave_type . '</td>
                                                <td>' . $val->total_days . '</td>
                                                <td>' . date('d-M-Y', strtotime($val->created_at)) . '</td>
                                                <td>' . $val->reason . '</td>

                                                <td><div class=" label label-table label-success">Approved</div></td>
                                                <td>' . $val->level1_remarks . '</td>
                                                <td><div class=" label label-table label-success">Approved</div></td>
                                                <td>' . $val->level2_remarks . '</td>
                                                <td><div class=" label label-table label-success">Approved</div></td>
                                                <td>' . $val->level3_remarks . '</td>
                                                <td><div class=" label label-table label-success">Approved</div></td>
                                                <td>' . $val->level4_remarks . '</td>
                                                <td><div class=" label label-table label-success">Approved</div></td>
                                                <td>' . $val->level5_remarks . '</td>
                                                <td><div class=" label label-table label-success">Approved</div></td>
                                                <td>' . $val->level6_remarks . '</td>
                                                <td>
                                                    <button data-toggle="modal" data-target="#responsive-modal" data-id="' . $val->id . '" class="btn waves-effect waves-light btn-success model_img img-responsive" onclick="approvalForm(' . $val->id . ');">Action</button>
                                                </td>

                                            </tr>';
                    endforeach;

                    return $record;
                }
            }

            /*if ($query) {
                $record = "Leave status updated successfully";
            } else {
                $record = "Error updating leave status";
            }*/

            //return $record;
            //return redirect('/hod/team/leaves')->with('status', $record);
        } elseif ($checkStatusLevel1->level2 == "P") {
            $level_no = 2;
            $post['LEVEL2'] = $request->get('leaveStatus');

            if ($request->get('leaveStatus') == "R") {
                $post['STATUS'] = 'Reject';
            }

            $remarks = $request->get('leaveRemarks');
            if ($remarks == null) {
                $post['LEVEL2_REMARKS'] = 'N/A';
            } else {
                $post['LEVEL2_REMARKS'] = $remarks;
            }
            $post['LEVEL2_APPROVAL_DATE'] = date('Y-m-d');

            $query = DB::table('employee_leaves')
                ->where('id', $post['id'])
                ->update($post);

            //To Check The Employee Final Hierarchy Level
            $check_leave_status = DB::table('employee_leaves')
                ->select('*')
                ->where('id', $post['id'])
                ->first();

            if ($level_no == $emp_hierarchy_level) {

                $checkCurrentStatusLevel = DB::table('employee_leaves')
                    ->select('emp_id', 'total_days', 'leave_category', 'level1', 'level2', 'level3', 'level4', 'level5', 'level6', 'level7', 'level8', 'level9', 'level10')
                    ->where('id', '=', $post['id'])
                    ->first();

                if ($checkCurrentStatusLevel->level2 == "R") {
                    DB::table('employee_leaves')
                        ->where('id', $post['id'])
                        ->update(['status' => 'Reject']);
                }

                if ($checkCurrentStatusLevel->level2 == "A") {

                    if ($check_leave_status->leave_category == 8) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,casual_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 6) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,earned_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 11) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,study_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 12) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,study_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 2) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,maternity_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 3) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,hajj_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 1) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,study_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 14) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,official_duty_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 17) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,compensatory_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    }

                    DB::table('employee_leaves')
                        ->where('id', $post['id'])
                        ->update(['status' => 'Approved']);

                    if ($checkCurrentStatusLevel->leave_category == 8) {

                        $checkLeaveBalanceCasual = DB::table('employee_leaves_entitled')
                            ->select('*')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->first();

                        $leaveCountCasual = $checkLeaveBalanceCasual->casual_leave - $checkStatusLevel1->total_days;

                        DB::table('employee_leaves_entitled')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->update(['casual_leave' => $leaveCountCasual]);
                    } elseif ($checkCurrentStatusLevel->leave_category == 6) {

                        $checkLeaveBalanceEarned = DB::table('employee_leaves_entitled')
                            ->select('*')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->first();

                        $leaveCountEarned = $checkLeaveBalanceEarned->earned_leave - $checkStatusLevel1->total_days;

                        DB::table('employee_leaves_entitled')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->update(['earned_leave' => $leaveCountEarned]);
                    } elseif ($checkCurrentStatusLevel->leave_category == 14) {

                        $checkLeaveBalanceDuty = DB::table('employee_leaves_entitled')
                            ->select('*')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->first();

                        $leaveCountDuty = $checkLeaveBalanceDuty->duty_leave - $checkStatusLevel1->total_days;

                        DB::table('employee_leaves_entitled')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->update(['duty_leave' => $leaveCountDuty]);
                    } elseif ($checkCurrentStatusLevel->leave_category == 17) {

                        $checkLeaveBalanceEarned = DB::table('employee_leaves_entitled')
                            ->select('*')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->first();

                        $leaveCountCompensatory = $checkLeaveBalanceEarned->compensatory_leave - $checkStatusLevel1->total_days;

                        DB::table('employee_leaves_entitled')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->update(['compensatory_leave' => $leaveCountCompensatory]);
                    }
                }
            }

            $check_authority = DB::select('select * from LEAVE_HIERARCHY where LEVEL_ID =' . $userId . ' and emp_id!=' . $userId);

            if (!empty($check_authority)) {
                $check_authority = $check_authority[0];
                $level = intval($check_authority->level_no);

                if ($level != 1) {
                    $previous_level = "el.level" . ($level - 1);
                    $current_level = "el.level" . $level;


                    $hod_team_leaves_level = DB::table('employee_leaves as el')
                        ->join('hr_leaves as hl', 'el.leave_category', '=', 'hl.leave_id')
                        ->join('employees as e', 'el.emp_id', '=', 'e.emp_id')
                        ->join('emp_designation as ed', 'e.designation_id', '=', 'ed.designation_id')
                        ->join('departments as dept', 'e.department_id', '=', 'dept.department_id')
                        ->join('leave_hierarchy as lh', 'el.emp_id', '=', 'lh.emp_id')
                        ->select(
                            'el.id',
                            'el.leave_type',
                            'el.leave_category',
                            'el.emp_id',
                            'el.total_days',
                            'el.start_date',
                            'el.end_date',
                            'el.reason',
                            'el.status',
                            'el.created_at',
                            'el.department_id',
                            'el.level1',
                            'el.level1_remarks',
                            'el.level1_approval_date',
                            'el.level2',
                            'el.level2_remarks',
                            'el.level2_approval_date',
                            'el.level3',
                            'el.level3_remarks',
                            'el.level3_approval_date',
                            'el.level4',
                            'el.level4_remarks',
                            'el.level4_approval_date',
                            'el.level5',
                            'el.level5_remarks',
                            'el.level5_approval_date',
                            'el.level6',
                            'el.level6_remarks',
                            'el.level6_approval_date',
                            'el.level7',
                            'el.level7_remarks',
                            'el.level7_approval_date',
                            'el.level8',
                            'el.level8_remarks',
                            'el.level8_approval_date',
                            'el.level9',
                            'el.level9_remarks',
                            'el.level9_approval_date',
                            'el.level10',
                            'el.level10_remarks',
                            'el.level10_approval_date',
                            'hl.leave_id',
                            'hl.leave_name',
                            'e.emp_id',
                            'e.emp_name',
                            'e.designation_id',
                            'ed.designation_id',
                            'ed.designation',
                            'dept.department_name as department',
                            'dept.department_id',
                            'lh.emp_id',
                            'lh.level_id',
                            'lh.level_no'
                        )
                        ->where('lh.level_id', '=', $userId)
                        ->where($current_level, '=', "P")
                        ->where($previous_level, '=', "A")
                        ->get();

                    $record = '';
                    foreach ($hod_team_leaves_level as $key => $val) :
                        $record .= '<tr>
                                                <td>' . ++$key . '</td>
                                                <td>' . $val->id . '</td>
                                                <td>' . $val->emp_id . '</td>
                                                <td>' . $val->emp_name . '</td>
                                                <td>' . $val->designation . '</td>
                                                <td>' . $val->department . '</td>
                                                <td>' . date('d-M-Y', strtotime($val->start_date)) . '</td>
                                                <td>' . date('d-M-Y', strtotime($val->end_date)) . '</td>
                                                <td>' . $val->leave_type . '</td>
                                                <td>' . $val->total_days . '</td>
                                                <td>' . date('d-M-Y', strtotime($val->created_at)) . '</td>
                                                <td>' . $val->reason . '</td>

                                                <td><div class=" label label-table label-success">Approved</div></td>
                                                <td>' . $val->level1_remarks . '</td>
                                                <td><div class=" label label-table label-success">Approved</div></td>
                                                <td>' . $val->level2_remarks . '</td>
                                                <td><div class=" label label-table label-success">Approved</div></td>
                                                <td>' . $val->level3_remarks . '</td>
                                                <td><div class=" label label-table label-success">Approved</div></td>
                                                <td>' . $val->level4_remarks . '</td>
                                                <td><div class=" label label-table label-success">Approved</div></td>
                                                <td>' . $val->level5_remarks . '</td>
                                                <td><div class=" label label-table label-success">Approved</div></td>
                                                <td>' . $val->level6_remarks . '</td>
                                                <td>
                                                    <button data-toggle="modal" data-target="#responsive-modal" data-id="' . $val->id . '" class="btn waves-effect waves-light btn-success model_img img-responsive" onclick="approvalForm(' . $val->id . ');">Action</button>
                                                </td>

                                            </tr>';
                    endforeach;

                    return $record;
                }
            }
        } elseif ($checkStatusLevel1->level3 == "P") {
            $level_no = 3;
            $post['LEVEL3'] = $request->get('leaveStatus');

            if ($request->get('leaveStatus') == "R") {
                $post['STATUS'] = 'Reject';
            }

            $remarks = $request->get('leaveRemarks');
            if ($remarks == null) {
                $post['LEVEL3_REMARKS'] = 'N/A';
            } else {
                $post['LEVEL3_REMARKS'] = $remarks;
            }
            $post['LEVEL3_APPROVAL_DATE'] = date('Y-m-d');

            $query = DB::table('employee_leaves')
                ->where('id', $post['id'])
                ->update($post);

            //To Check The Employee Final Hierarchy Level
            $check_leave_status = DB::table('employee_leaves')
                ->select('*')
                ->where('id', $post['id'])
                ->first();

            if ($level_no == $emp_hierarchy_level) {

                $checkCurrentStatusLevel = DB::table('employee_leaves')
                    ->select('emp_id', 'total_days', 'leave_category', 'level1', 'level2', 'level3', 'level4', 'level5', 'level6', 'level7', 'level8', 'level9', 'level10')
                    ->where('id', '=', $post['id'])
                    ->first();

                if ($checkCurrentStatusLevel->level3 == "R") {
                    DB::table('employee_leaves')
                        ->where('id', $post['id'])
                        ->update(['status' => 'Reject']);
                }

                if ($checkCurrentStatusLevel->level3 == "A") {

                    if ($check_leave_status->leave_category == 8) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,casual_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 6) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,earned_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 11) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,study_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 12) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,study_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 2) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,maternity_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 3) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,hajj_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 1) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,study_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 14) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,official_duty_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 17) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,compensatory_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    }

                    DB::table('employee_leaves')
                        ->where('id', $post['id'])
                        ->update(['status' => 'Approved']);

                    if ($checkCurrentStatusLevel->leave_category == 8) {

                        $checkLeaveBalanceCasual = DB::table('employee_leaves_entitled')
                            ->select('*')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->first();

                        $leaveCountCasual = $checkLeaveBalanceCasual->casual_leave - $checkStatusLevel1->total_days;

                        DB::table('employee_leaves_entitled')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->update(['casual_leave' => $leaveCountCasual]);
                    } elseif ($checkCurrentStatusLevel->leave_category == 6) {

                        $checkLeaveBalanceEarned = DB::table('employee_leaves_entitled')
                            ->select('*')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->first();

                        $leaveCountEarned = $checkLeaveBalanceEarned->earned_leave - $checkStatusLevel1->total_days;

                        DB::table('employee_leaves_entitled')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->update(['earned_leave' => $leaveCountEarned]);
                    } elseif ($checkCurrentStatusLevel->leave_category == 14) {

                        $checkLeaveBalanceDuty = DB::table('employee_leaves_entitled')
                            ->select('*')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->first();

                        $leaveCountDuty = $checkLeaveBalanceDuty->duty_leave - $checkStatusLevel1->total_days;

                        DB::table('employee_leaves_entitled')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->update(['duty_leave' => $leaveCountDuty]);
                    } elseif ($checkCurrentStatusLevel->leave_category == 17) {

                        $checkLeaveBalanceEarned = DB::table('employee_leaves_entitled')
                            ->select('*')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->first();

                        $leaveCountCompensatory = $checkLeaveBalanceEarned->compensatory_leave - $checkStatusLevel1->total_days;

                        DB::table('employee_leaves_entitled')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->update(['compensatory_leave' => $leaveCountCompensatory]);
                    }
                }
            }

            $check_authority = DB::select('select * from LEAVE_HIERARCHY where LEVEL_ID =' . $userId . ' and emp_id!=' . $userId);

            if (!empty($check_authority)) {
                $check_authority = $check_authority[0];
                $level = intval($check_authority->level_no);

                if ($level != 1) {
                    $previous_level = "el.level" . ($level - 1);
                    $current_level = "el.level" . $level;


                    $hod_team_leaves_level = DB::table('employee_leaves as el')
                        ->join('hr_leaves as hl', 'el.leave_category', '=', 'hl.leave_id')
                        ->join('employees as e', 'el.emp_id', '=', 'e.emp_id')
                        ->join('emp_designation as ed', 'e.designation_id', '=', 'ed.designation_id')
                        ->join('departments as dept', 'e.department_id', '=', 'dept.department_id')
                        ->join('leave_hierarchy as lh', 'el.emp_id', '=', 'lh.emp_id')
                        ->select(
                            'el.id',
                            'el.leave_type',
                            'el.leave_category',
                            'el.emp_id',
                            'el.total_days',
                            'el.start_date',
                            'el.end_date',
                            'el.reason',
                            'el.status',
                            'el.created_at',
                            'el.department_id',
                            'el.level1',
                            'el.level1_remarks',
                            'el.level1_approval_date',
                            'el.level2',
                            'el.level2_remarks',
                            'el.level2_approval_date',
                            'el.level3',
                            'el.level3_remarks',
                            'el.level3_approval_date',
                            'el.level4',
                            'el.level4_remarks',
                            'el.level4_approval_date',
                            'el.level5',
                            'el.level5_remarks',
                            'el.level5_approval_date',
                            'el.level6',
                            'el.level6_remarks',
                            'el.level6_approval_date',
                            'el.level7',
                            'el.level7_remarks',
                            'el.level7_approval_date',
                            'el.level8',
                            'el.level8_remarks',
                            'el.level8_approval_date',
                            'el.level9',
                            'el.level9_remarks',
                            'el.level9_approval_date',
                            'el.level10',
                            'el.level10_remarks',
                            'el.level10_approval_date',
                            'hl.leave_id',
                            'hl.leave_name',
                            'e.emp_id',
                            'e.emp_name',
                            'e.designation_id',
                            'ed.designation_id',
                            'ed.designation',
                            'dept.department_name as department',
                            'dept.department_id',
                            'lh.emp_id',
                            'lh.level_id',
                            'lh.level_no'
                        )
                        ->where('lh.level_id', '=', $userId)
                        ->where($current_level, '=', "P")
                        ->where($previous_level, '=', "A")
                        ->get();

                    $record = '';
                    foreach ($hod_team_leaves_level as $key => $val) :
                        $record .= '<tr>
                                                <td>' . ++$key . '</td>
                                                <td>' . $val->id . '</td>
                                                <td>' . $val->emp_id . '</td>
                                                <td>' . $val->emp_name . '</td>
                                                <td>' . $val->designation . '</td>
                                                <td>' . $val->department . '</td>
                                                <td>' . date('d-M-Y', strtotime($val->start_date)) . '</td>
                                                <td>' . date('d-M-Y', strtotime($val->end_date)) . '</td>
                                                <td>' . $val->leave_type . '</td>
                                                <td>' . $val->total_days . '</td>
                                                <td>' . date('d-M-Y', strtotime($val->created_at)) . '</td>
                                                <td>' . $val->reason . '</td>

                                                <td><div class=" label label-table label-success">Approved</div></td>
                                                <td>' . $val->level1_remarks . '</td>
                                                <td><div class=" label label-table label-success">Approved</div></td>
                                                <td>' . $val->level2_remarks . '</td>
                                                <td><div class=" label label-table label-success">Approved</div></td>
                                                <td>' . $val->level3_remarks . '</td>
                                                <td><div class=" label label-table label-success">Approved</div></td>
                                                <td>' . $val->level4_remarks . '</td>
                                                <td><div class=" label label-table label-success">Approved</div></td>
                                                <td>' . $val->level5_remarks . '</td>
                                                <td><div class=" label label-table label-success">Approved</div></td>
                                                <td>' . $val->level6_remarks . '</td>
                                                <td>
                                                    <button data-toggle="modal" data-target="#responsive-modal" data-id="' . $val->id . '" class="btn waves-effect waves-light btn-success model_img img-responsive" onclick="approvalForm(' . $val->id . ');">Action</button>
                                                </td>

                                            </tr>';
                    endforeach;

                    return $record;
                }
            }
        } elseif ($checkStatusLevel1->level4 == "P") {
            $level_no = 4;
            $post['LEVEL4'] = $request->get('leaveStatus');

            if ($request->get('leaveStatus') == "R") {
                $post['STATUS'] = 'Reject';
            }

            $remarks = $request->get('leaveRemarks');
            if ($remarks == null) {
                $post['LEVEL4_REMARKS'] = 'N/A';
            } else {
                $post['LEVEL4_REMARKS'] = $remarks;
            }
            $post['LEVEL4_APPROVAL_DATE'] = date('Y-m-d');

            $query = DB::table('employee_leaves')
                ->where('id', $post['id'])
                ->update($post);

            //To Check The Employee Final Hierarchy Level
            $check_leave_status = DB::table('employee_leaves')
                ->select('*')
                ->where('id', $post['id'])
                ->first();

            if ($level_no == $emp_hierarchy_level) {

                $checkCurrentStatusLevel = DB::table('employee_leaves')
                    ->select('emp_id', 'total_days', 'leave_category', 'level1', 'level2', 'level3', 'level4', 'level5', 'level6', 'level7', 'level8', 'level9', 'level10')
                    ->where('id', '=', $post['id'])
                    ->first();

                if ($checkCurrentStatusLevel->level4 == "R") {
                    DB::table('employee_leaves')
                        ->where('id', $post['id'])
                        ->update(['status' => 'Reject']);
                }

                if ($checkCurrentStatusLevel->level4 == "A") {

                    if ($check_leave_status->leave_category == 8) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,casual_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 6) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,earned_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 11) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,study_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 12) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,study_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 2) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,maternity_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 3) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,hajj_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 1) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,study_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 14) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,official_duty_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 17) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,compensatory_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    }

                    DB::table('employee_leaves')
                        ->where('id', $post['id'])
                        ->update(['status' => 'Approved']);

                    if ($checkCurrentStatusLevel->leave_category == 8) {

                        $checkLeaveBalanceCasual = DB::table('employee_leaves_entitled')
                            ->select('*')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->first();

                        $leaveCountCasual = $checkLeaveBalanceCasual->casual_leave - $checkStatusLevel1->total_days;

                        DB::table('employee_leaves_entitled')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->update(['casual_leave' => $leaveCountCasual]);
                    } elseif ($checkCurrentStatusLevel->leave_category == 6) {

                        $checkLeaveBalanceEarned = DB::table('employee_leaves_entitled')
                            ->select('*')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->first();

                        $leaveCountEarned = $checkLeaveBalanceEarned->earned_leave - $checkStatusLevel1->total_days;

                        DB::table('employee_leaves_entitled')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->update(['earned_leave' => $leaveCountEarned]);
                    } elseif ($checkCurrentStatusLevel->leave_category == 14) {

                        $checkLeaveBalanceDuty = DB::table('employee_leaves_entitled')
                            ->select('*')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->first();

                        $leaveCountDuty = $checkLeaveBalanceDuty->duty_leave - $checkStatusLevel1->total_days;

                        DB::table('employee_leaves_entitled')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->update(['duty_leave' => $leaveCountDuty]);
                    } elseif ($checkCurrentStatusLevel->leave_category == 17) {

                        $checkLeaveBalanceEarned = DB::table('employee_leaves_entitled')
                            ->select('*')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->first();

                        $leaveCountCompensatory = $checkLeaveBalanceEarned->compensatory_leave - $checkStatusLevel1->total_days;

                        DB::table('employee_leaves_entitled')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->update(['compensatory_leave' => $leaveCountCompensatory]);
                    }
                }
            }

            $check_authority = DB::select('select * from LEAVE_HIERARCHY where LEVEL_ID =' . $userId . ' and emp_id!=' . $userId);

            if (!empty($check_authority)) {
                $check_authority = $check_authority[0];
                $level = intval($check_authority->level_no);

                if ($level != 1) {
                    $previous_level = "el.level" . ($level - 1);
                    $current_level = "el.level" . $level;


                    $hod_team_leaves_level = DB::table('employee_leaves as el')
                        ->join('hr_leaves as hl', 'el.leave_category', '=', 'hl.leave_id')
                        ->join('employees as e', 'el.emp_id', '=', 'e.emp_id')
                        ->join('emp_designation as ed', 'e.designation_id', '=', 'ed.designation_id')
                        ->join('departments as dept', 'e.department_id', '=', 'dept.department_id')
                        ->join('leave_hierarchy as lh', 'el.emp_id', '=', 'lh.emp_id')
                        ->select(
                            'el.id',
                            'el.leave_type',
                            'el.leave_category',
                            'el.emp_id',
                            'el.total_days',
                            'el.start_date',
                            'el.end_date',
                            'el.reason',
                            'el.status',
                            'el.created_at',
                            'el.department_id',
                            'el.level1',
                            'el.level1_remarks',
                            'el.level1_approval_date',
                            'el.level2',
                            'el.level2_remarks',
                            'el.level2_approval_date',
                            'el.level3',
                            'el.level3_remarks',
                            'el.level3_approval_date',
                            'el.level4',
                            'el.level4_remarks',
                            'el.level4_approval_date',
                            'el.level5',
                            'el.level5_remarks',
                            'el.level5_approval_date',
                            'el.level6',
                            'el.level6_remarks',
                            'el.level6_approval_date',
                            'el.level7',
                            'el.level7_remarks',
                            'el.level7_approval_date',
                            'el.level8',
                            'el.level8_remarks',
                            'el.level8_approval_date',
                            'el.level9',
                            'el.level9_remarks',
                            'el.level9_approval_date',
                            'el.level10',
                            'el.level10_remarks',
                            'el.level10_approval_date',
                            'hl.leave_id',
                            'hl.leave_name',
                            'e.emp_id',
                            'e.emp_name',
                            'e.designation_id',
                            'ed.designation_id',
                            'ed.designation',
                            'dept.department_name as department',
                            'dept.department_id',
                            'lh.emp_id',
                            'lh.level_id',
                            'lh.level_no'
                        )
                        ->where('lh.level_id', '=', $userId)
                        ->where($current_level, '=', "P")
                        ->where($previous_level, '=', "A")
                        ->get();

                    $record = '';
                    foreach ($hod_team_leaves_level as $key => $val) :
                        $record .= '<tr>
                                                <td>' . ++$key . '</td>
                                                <td>' . $val->id . '</td>
                                                <td>' . $val->emp_id . '</td>
                                                <td>' . $val->emp_name . '</td>
                                                <td>' . $val->designation . '</td>
                                                <td>' . $val->department . '</td>
                                                <td>' . date('d-M-Y', strtotime($val->start_date)) . '</td>
                                                <td>' . date('d-M-Y', strtotime($val->end_date)) . '</td>
                                                <td>' . $val->leave_type . '</td>
                                                <td>' . $val->total_days . '</td>
                                                <td>' . date('d-M-Y', strtotime($val->created_at)) . '</td>
                                                <td>' . $val->reason . '</td>

                                                <td><div class=" label label-table label-success">Approved</div></td>
                                                <td>' . $val->level1_remarks . '</td>
                                                <td><div class=" label label-table label-success">Approved</div></td>
                                                <td>' . $val->level2_remarks . '</td>
                                                <td><div class=" label label-table label-success">Approved</div></td>
                                                <td>' . $val->level3_remarks . '</td>
                                                <td><div class=" label label-table label-success">Approved</div></td>
                                                <td>' . $val->level4_remarks . '</td>
                                                <td><div class=" label label-table label-success">Approved</div></td>
                                                <td>' . $val->level5_remarks . '</td>
                                                <td><div class=" label label-table label-success">Approved</div></td>
                                                <td>' . $val->level6_remarks . '</td>
                                                <td>
                                                    <button data-toggle="modal" data-target="#responsive-modal" data-id="' . $val->id . '" class="btn waves-effect waves-light btn-success model_img img-responsive" onclick="approvalForm(' . $val->id . ');">Action</button>
                                                </td>

                                            </tr>';
                    endforeach;

                    return $record;
                }
            }
        } elseif ($checkStatusLevel1->level5 == "P") {

            $level_no = 5;
            $post['LEVEL5'] = $request->get('leaveStatus');

            if ($request->get('leaveStatus') == "R") {
                $post['STATUS'] = 'Reject';
            }

            $remarks = $request->get('leaveRemarks');
            if ($remarks == null) {
                $post['LEVEL5_REMARKS'] = 'N/A';
            } else {
                $post['LEVEL5_REMARKS'] = $remarks;
            }
            $post['LEVEL5_APPROVAL_DATE'] = date('Y-m-d');

            $query = DB::table('employee_leaves')
                ->where('id', $post['id'])
                ->update($post);

            //To Check The Employee Final Hierarchy Level
            $check_leave_status = DB::table('employee_leaves')
                ->select('*')
                ->where('id', $post['id'])
                ->first();

            if ($level_no == $emp_hierarchy_level) {

                $checkCurrentStatusLevel = DB::table('employee_leaves')
                    ->select('emp_id', 'total_days', 'leave_category', 'level1', 'level2', 'level3', 'level4', 'level5', 'level6', 'level7', 'level8', 'level9', 'level10')
                    ->where('id', '=', $post['id'])
                    ->first();

                if ($checkCurrentStatusLevel->level5 == "R") {
                    DB::table('employee_leaves')
                        ->where('id', $post['id'])
                        ->update(['status' => 'Reject']);
                }

                if ($checkCurrentStatusLevel->level5 == "A") {

                    if ($check_leave_status->leave_category == 8) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,casual_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 6) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,earned_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 11) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,study_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 12) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,study_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 2) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,maternity_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 3) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,hajj_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 1) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,study_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 14) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,official_duty_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 17) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,compensatory_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    }

                    DB::table('employee_leaves')
                        ->where('id', $post['id'])
                        ->update(['status' => 'Approved']);

                    if ($checkCurrentStatusLevel->leave_category == 8) {

                        $checkLeaveBalanceCasual = DB::table('employee_leaves_entitled')
                            ->select('*')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->first();

                        $leaveCountCasual = $checkLeaveBalanceCasual->casual_leave - $checkStatusLevel1->total_days;

                        DB::table('employee_leaves_entitled')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->update(['casual_leave' => $leaveCountCasual]);
                    } elseif ($checkCurrentStatusLevel->leave_category == 6) {

                        $checkLeaveBalanceEarned = DB::table('employee_leaves_entitled')
                            ->select('*')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->first();

                        $leaveCountEarned = $checkLeaveBalanceEarned->earned_leave - $checkStatusLevel1->total_days;

                        DB::table('employee_leaves_entitled')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->update(['earned_leave' => $leaveCountEarned]);
                    } elseif ($checkCurrentStatusLevel->leave_category == 14) {

                        $checkLeaveBalanceDuty = DB::table('employee_leaves_entitled')
                            ->select('*')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->first();

                        $leaveCountDuty = $checkLeaveBalanceDuty->duty_leave - $checkStatusLevel1->total_days;

                        DB::table('employee_leaves_entitled')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->update(['duty_leave' => $leaveCountDuty]);
                    } elseif ($checkCurrentStatusLevel->leave_category == 17) {

                        $checkLeaveBalanceEarned = DB::table('employee_leaves_entitled')
                            ->select('*')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->first();

                        $leaveCountCompensatory = $checkLeaveBalanceEarned->compensatory_leave - $checkStatusLevel1->total_days;

                        DB::table('employee_leaves_entitled')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->update(['compensatory_leave' => $leaveCountCompensatory]);
                    }
                }
            }

            $check_authority = DB::select('select * from LEAVE_HIERARCHY where LEVEL_ID =' . $userId . ' and emp_id!=' . $userId);

            if (!empty($check_authority)) {
                $check_authority = $check_authority[0];
                $level = intval($check_authority->level_no);

                if ($level != 1) {
                    $previous_level = "el.level" . ($level - 1);
                    $current_level = "el.level" . $level;


                    $hod_team_leaves_level = DB::table('employee_leaves as el')
                        ->join('hr_leaves as hl', 'el.leave_category', '=', 'hl.leave_id')
                        ->join('employees as e', 'el.emp_id', '=', 'e.emp_id')
                        ->join('emp_designation as ed', 'e.designation_id', '=', 'ed.designation_id')
                        ->join('departments as dept', 'e.department_id', '=', 'dept.department_id')
                        ->join('leave_hierarchy as lh', 'el.emp_id', '=', 'lh.emp_id')
                        ->select(
                            'el.id',
                            'el.leave_type',
                            'el.leave_category',
                            'el.emp_id',
                            'el.total_days',
                            'el.start_date',
                            'el.end_date',
                            'el.reason',
                            'el.status',
                            'el.created_at',
                            'el.department_id',
                            'el.level1',
                            'el.level1_remarks',
                            'el.level1_approval_date',
                            'el.level2',
                            'el.level2_remarks',
                            'el.level2_approval_date',
                            'el.level3',
                            'el.level3_remarks',
                            'el.level3_approval_date',
                            'el.level4',
                            'el.level4_remarks',
                            'el.level4_approval_date',
                            'el.level5',
                            'el.level5_remarks',
                            'el.level5_approval_date',
                            'el.level6',
                            'el.level6_remarks',
                            'el.level6_approval_date',
                            'el.level7',
                            'el.level7_remarks',
                            'el.level7_approval_date',
                            'el.level8',
                            'el.level8_remarks',
                            'el.level8_approval_date',
                            'el.level9',
                            'el.level9_remarks',
                            'el.level9_approval_date',
                            'el.level10',
                            'el.level10_remarks',
                            'el.level10_approval_date',
                            'hl.leave_id',
                            'hl.leave_name',
                            'e.emp_id',
                            'e.emp_name',
                            'e.designation_id',
                            'ed.designation_id',
                            'ed.designation',
                            'dept.department_name as department',
                            'dept.department_id',
                            'lh.emp_id',
                            'lh.level_id',
                            'lh.level_no'
                        )
                        ->where('lh.level_id', '=', $userId)
                        ->where($current_level, '=', "P")
                        ->where($previous_level, '=', "A")
                        ->get();
                    //dd($hod_team_leaves_level);
                    $record = '';
                    foreach ($hod_team_leaves_level as $key => $val) :
                        $record .= '<tr>
                                                <td>' . ++$key . '</td>
                                                <td>' . $val->id . '</td>
                                                <td>' . $val->emp_id . '</td>
                                                <td>' . $val->emp_name . '</td>
                                                <td>' . $val->designation . '</td>
                                                <td>' . $val->department . '</td>
                                                <td>' . date('d-M-Y', strtotime($val->start_date)) . '</td>
                                                <td>' . date('d-M-Y', strtotime($val->end_date)) . '</td>
                                                <td>' . $val->leave_type . '</td>
                                                <td>' . $val->total_days . '</td>
                                                <td>' . date('d-M-Y', strtotime($val->created_at)) . '</td>
                                                <td>' . $val->reason . '</td>

                                                <td><div class=" label label-table label-success">Approved</div></td>
                                                <td>' . $val->level1_remarks . '</td>
                                                <td><div class=" label label-table label-success">Approved</div></td>
                                                <td>' . $val->level2_remarks . '</td>
                                                <td><div class=" label label-table label-success">Approved</div></td>
                                                <td>' . $val->level3_remarks . '</td>
                                                <td><div class=" label label-table label-success">Approved</div></td>
                                                <td>' . $val->level4_remarks . '</td>
                                                <td><div class=" label label-table label-success">Approved</div></td>
                                                <td>' . $val->level5_remarks . '</td>
                                                <td><div class=" label label-table label-success">Approved</div></td>
                                                <td>' . $val->level6_remarks . '</td>
                                                <td>
                                                    <button data-toggle="modal" data-target="#responsive-modal" data-id="' . $val->id . '" class="btn waves-effect waves-light btn-success model_img img-responsive" onclick="approvalForm(' . $val->id . ');">Action</button>
                                                </td>

                                            </tr>';
                    endforeach;

                    return $record;
                }
            }
        } elseif ($checkStatusLevel1->level6 == "P") {
            $level_no = 6;
            $post['LEVEL6'] = $request->get('leaveStatus');

            if ($request->get('leaveStatus') == "R") {
                $post['STATUS'] = 'Reject';
            }

            $remarks = $request->get('leaveRemarks');
            if ($remarks == null) {
                $post['LEVEL6_REMARKS'] = 'N/A';
            } else {
                $post['LEVEL6_REMARKS'] = $remarks;
            }
            $post['LEVEL6_APPROVAL_DATE'] = date('Y-m-d');

            $query = DB::table('employee_leaves')
                ->where('id', $post['id'])
                ->update($post);

            //To Check The Employee Final Hierarchy Level
            $check_leave_status = DB::table('employee_leaves')
                ->select('*')
                ->where('id', $post['id'])
                ->first();

            if ($level_no == $emp_hierarchy_level) {

                $checkCurrentStatusLevel = DB::table('employee_leaves')
                    ->select('emp_id', 'total_days', 'leave_category', 'level1', 'level2', 'level3', 'level4', 'level5', 'level6', 'level7', 'level8', 'level9', 'level10')
                    ->where('id', '=', $post['id'])
                    ->first();

                if ($checkCurrentStatusLevel->level6 == "R") {
                    DB::table('employee_leaves')
                        ->where('id', $post['id'])
                        ->update(['status' => 'Reject']);
                }

                if ($checkCurrentStatusLevel->level6 == "A") {

                    if ($check_leave_status->leave_category == 8) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,casual_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 6) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,earned_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 11) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,study_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 12) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,study_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 2) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,maternity_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 3) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,hajj_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 1) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,study_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 14) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,official_duty_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 17) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,compensatory_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    }

                    DB::table('employee_leaves')
                        ->where('id', $post['id'])
                        ->update(['status' => 'Approved']);

                    if ($checkCurrentStatusLevel->leave_category == 8) {

                        $checkLeaveBalanceCasual = DB::table('employee_leaves_entitled')
                            ->select('*')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->first();

                        $leaveCountCasual = $checkLeaveBalanceCasual->casual_leave - $checkStatusLevel1->total_days;

                        DB::table('employee_leaves_entitled')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->update(['casual_leave' => $leaveCountCasual]);
                    } elseif ($checkCurrentStatusLevel->leave_category == 6) {

                        $checkLeaveBalanceEarned = DB::table('employee_leaves_entitled')
                            ->select('*')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->first();

                        $leaveCountEarned = $checkLeaveBalanceEarned->earned_leave - $checkStatusLevel1->total_days;

                        DB::table('employee_leaves_entitled')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->update(['earned_leave' => $leaveCountEarned]);
                    } elseif ($checkCurrentStatusLevel->leave_category == 14) {

                        $checkLeaveBalanceDuty = DB::table('employee_leaves_entitled')
                            ->select('*')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->first();

                        $leaveCountDuty = $checkLeaveBalanceDuty->duty_leave - $checkStatusLevel1->total_days;

                        DB::table('employee_leaves_entitled')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->update(['duty_leave' => $leaveCountDuty]);
                    } elseif ($checkCurrentStatusLevel->leave_category == 17) {

                        $checkLeaveBalanceEarned = DB::table('employee_leaves_entitled')
                            ->select('*')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->first();

                        $leaveCountCompensatory = $checkLeaveBalanceEarned->compensatory_leave - $checkStatusLevel1->total_days;

                        DB::table('employee_leaves_entitled')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->update(['compensatory_leave' => $leaveCountCompensatory]);
                    }
                }
            }

            $check_authority = DB::select('select * from LEAVE_HIERARCHY where LEVEL_ID =' . $userId . ' and emp_id!=' . $userId);

            if (!empty($check_authority)) {
                $check_authority = $check_authority[0];
                $level = intval($check_authority->level_no);

                if ($level != 1) {
                    $previous_level = "el.level" . ($level - 1);
                    $current_level = "el.level" . $level;


                    $hod_team_leaves_level = DB::table('employee_leaves as el')
                        ->join('hr_leaves as hl', 'el.leave_category', '=', 'hl.leave_id')
                        ->join('employees as e', 'el.emp_id', '=', 'e.emp_id')
                        ->join('emp_designation as ed', 'e.designation_id', '=', 'ed.designation_id')
                        ->join('departments as dept', 'e.department_id', '=', 'dept.department_id')
                        ->join('leave_hierarchy as lh', 'el.emp_id', '=', 'lh.emp_id')
                        ->select(
                            'el.id',
                            'el.leave_type',
                            'el.leave_category',
                            'el.emp_id',
                            'el.total_days',
                            'el.start_date',
                            'el.end_date',
                            'el.reason',
                            'el.status',
                            'el.created_at',
                            'el.department_id',
                            'el.level1',
                            'el.level1_remarks',
                            'el.level1_approval_date',
                            'el.level2',
                            'el.level2_remarks',
                            'el.level2_approval_date',
                            'el.level3',
                            'el.level3_remarks',
                            'el.level3_approval_date',
                            'el.level4',
                            'el.level4_remarks',
                            'el.level4_approval_date',
                            'el.level5',
                            'el.level5_remarks',
                            'el.level5_approval_date',
                            'el.level6',
                            'el.level6_remarks',
                            'el.level6_approval_date',
                            'el.level7',
                            'el.level7_remarks',
                            'el.level7_approval_date',
                            'el.level8',
                            'el.level8_remarks',
                            'el.level8_approval_date',
                            'el.level9',
                            'el.level9_remarks',
                            'el.level9_approval_date',
                            'el.level10',
                            'el.level10_remarks',
                            'el.level10_approval_date',
                            'hl.leave_id',
                            'hl.leave_name',
                            'e.emp_id',
                            'e.emp_name',
                            'e.designation_id',
                            'ed.designation_id',
                            'ed.designation',
                            'dept.department_name as department',
                            'dept.department_id',
                            'lh.emp_id',
                            'lh.level_id',
                            'lh.level_no'
                        )
                        ->where('lh.level_id', '=', $userId)
                        ->where($current_level, '=', "P")
                        ->where($previous_level, '=', "A")
                        ->get();

                    $record = '';
                    foreach ($hod_team_leaves_level as $key => $val) :
                        $record .= '<tr>
                                                <td>' . ++$key . '</td>
                                                <td>' . $val->id . '</td>
                                                <td>' . $val->emp_id . '</td>
                                                <td>' . $val->emp_name . '</td>
                                                <td>' . $val->designation . '</td>
                                                <td>' . $val->department . '</td>
                                                <td>' . date('d-M-Y', strtotime($val->start_date)) . '</td>
                                                <td>' . date('d-M-Y', strtotime($val->end_date)) . '</td>
                                                <td>' . $val->leave_type . '</td>
                                                <td>' . $val->total_days . '</td>
                                                <td>' . date('d-M-Y', strtotime($val->created_at)) . '</td>
                                                <td>' . $val->reason . '</td>

                                                <td><div class=" label label-table label-success">Approved</div></td>
                                                <td>' . $val->level1_remarks . '</td>
                                                <td><div class=" label label-table label-success">Approved</div></td>
                                                <td>' . $val->level2_remarks . '</td>
                                                <td><div class=" label label-table label-success">Approved</div></td>
                                                <td>' . $val->level3_remarks . '</td>
                                                <td><div class=" label label-table label-success">Approved</div></td>
                                                <td>' . $val->level4_remarks . '</td>
                                                <td><div class=" label label-table label-success">Approved</div></td>
                                                <td>' . $val->level5_remarks . '</td>
                                                <td><div class=" label label-table label-success">Approved</div></td>
                                                <td>' . $val->level6_remarks . '</td>
                                                <td>
                                                    <button data-toggle="modal" data-target="#responsive-modal" data-id="' . $val->id . '" class="btn waves-effect waves-light btn-success model_img img-responsive" onclick="approvalForm(' . $val->id . ');">Action</button>
                                                </td>

                                            </tr>';
                    endforeach;

                    return $record;
                }
            }
        } elseif ($checkStatusLevel1->level7 == "P") {
            $level_no = 7;
            $post['LEVEL7'] = $request->get('leaveStatus');

            if ($request->get('leaveStatus') == "R") {
                $post['STATUS'] = 'Reject';
            }

            $remarks = $request->get('leaveRemarks');
            if ($remarks == null) {
                $post['LEVEL7_REMARKS'] = 'N/A';
            } else {
                $post['LEVEL7_REMARKS'] = $remarks;
            }
            $post['LEVEL7_APPROVAL_DATE'] = date('Y-m-d');

            $query = DB::table('employee_leaves')
                ->where('id', $post['id'])
                ->update($post);

            //To Check The Employee Final Hierarchy Level
            $check_leave_status = DB::table('employee_leaves')
                ->select('*')
                ->where('id', $post['id'])
                ->first();

            if ($level_no == $emp_hierarchy_level) {

                $checkCurrentStatusLevel = DB::table('employee_leaves')
                    ->select('emp_id', 'total_days', 'leave_category', 'level1', 'level2', 'level3', 'level4', 'level5', 'level6', 'level7', 'level8', 'level9', 'level10')
                    ->where('id', '=', $post['id'])
                    ->first();

                if ($checkCurrentStatusLevel->level7 == "R") {
                    DB::table('employee_leaves')
                        ->where('id', $post['id'])
                        ->update(['status' => 'Reject']);
                }

                if ($checkCurrentStatusLevel->level7 == "A") {

                    if ($check_leave_status->leave_category == 8) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,casual_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 6) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,earned_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 11) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,study_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 12) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,study_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 2) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,maternity_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 3) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,hajj_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 1) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,study_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 14) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,official_duty_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 17) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,compensatory_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    }

                    DB::table('employee_leaves')
                        ->where('id', $post['id'])
                        ->update(['status' => 'Approved']);

                    if ($checkCurrentStatusLevel->leave_category == 8) {

                        $checkLeaveBalanceCasual = DB::table('employee_leaves_entitled')
                            ->select('*')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->first();

                        $leaveCountCasual = $checkLeaveBalanceCasual->casual_leave - $checkStatusLevel1->total_days;

                        DB::table('employee_leaves_entitled')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->update(['casual_leave' => $leaveCountCasual]);
                    } elseif ($checkCurrentStatusLevel->leave_category == 6) {

                        $checkLeaveBalanceEarned = DB::table('employee_leaves_entitled')
                            ->select('*')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->first();

                        $leaveCountEarned = $checkLeaveBalanceEarned->earned_leave - $checkStatusLevel1->total_days;

                        DB::table('employee_leaves_entitled')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->update(['earned_leave' => $leaveCountEarned]);
                    } elseif ($checkCurrentStatusLevel->leave_category == 14) {

                        $checkLeaveBalanceDuty = DB::table('employee_leaves_entitled')
                            ->select('*')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->first();

                        $leaveCountDuty = $checkLeaveBalanceDuty->duty_leave - $checkStatusLevel1->total_days;

                        DB::table('employee_leaves_entitled')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->update(['duty_leave' => $leaveCountDuty]);
                    } elseif ($checkCurrentStatusLevel->leave_category == 17) {

                        $checkLeaveBalanceEarned = DB::table('employee_leaves_entitled')
                            ->select('*')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->first();

                        $leaveCountCompensatory = $checkLeaveBalanceEarned->compensatory_leave - $checkStatusLevel1->total_days;

                        DB::table('employee_leaves_entitled')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->update(['compensatory_leave' => $leaveCountCompensatory]);
                    }
                }
            }

            $check_authority = DB::select('select * from LEAVE_HIERARCHY where LEVEL_ID =' . $userId . ' and emp_id!=' . $userId);

            if (!empty($check_authority)) {
                $check_authority = $check_authority[0];
                $level = intval($check_authority->level_no);

                if ($level != 1) {
                    $previous_level = "el.level" . ($level - 1);
                    $current_level = "el.level" . $level;


                    $hod_team_leaves_level = DB::table('employee_leaves as el')
                        ->join('hr_leaves as hl', 'el.leave_category', '=', 'hl.leave_id')
                        ->join('employees as e', 'el.emp_id', '=', 'e.emp_id')
                        ->join('emp_designation as ed', 'e.designation_id', '=', 'ed.designation_id')
                        ->join('departments as dept', 'e.department_id', '=', 'dept.department_id')
                        ->join('leave_hierarchy as lh', 'el.emp_id', '=', 'lh.emp_id')
                        ->select(
                            'el.id',
                            'el.leave_type',
                            'el.leave_category',
                            'el.emp_id',
                            'el.total_days',
                            'el.start_date',
                            'el.end_date',
                            'el.reason',
                            'el.status',
                            'el.created_at',
                            'el.department_id',
                            'el.level1',
                            'el.level1_remarks',
                            'el.level1_approval_date',
                            'el.level2',
                            'el.level2_remarks',
                            'el.level2_approval_date',
                            'el.level3',
                            'el.level3_remarks',
                            'el.level3_approval_date',
                            'el.level4',
                            'el.level4_remarks',
                            'el.level4_approval_date',
                            'el.level5',
                            'el.level5_remarks',
                            'el.level5_approval_date',
                            'el.level6',
                            'el.level6_remarks',
                            'el.level6_approval_date',
                            'el.level7',
                            'el.level7_remarks',
                            'el.level7_approval_date',
                            'el.level8',
                            'el.level8_remarks',
                            'el.level8_approval_date',
                            'el.level9',
                            'el.level9_remarks',
                            'el.level9_approval_date',
                            'el.level10',
                            'el.level10_remarks',
                            'el.level10_approval_date',
                            'hl.leave_id',
                            'hl.leave_name',
                            'e.emp_id',
                            'e.emp_name',
                            'e.designation_id',
                            'ed.designation_id',
                            'ed.designation',
                            'dept.department_name as department',
                            'dept.department_id',
                            'lh.emp_id',
                            'lh.level_id',
                            'lh.level_no'
                        )
                        ->where('lh.level_id', '=', $userId)
                        ->where($current_level, '=', "P")
                        ->where($previous_level, '=', "A")
                        ->get();

                    $record = '';
                    foreach ($hod_team_leaves_level as $key => $val) :
                        $record .= '<tr>
                                                <td>' . ++$key . '</td>
                                                <td>' . $val->id . '</td>
                                                <td>' . $val->emp_id . '</td>
                                                <td>' . $val->emp_name . '</td>
                                                <td>' . $val->designation . '</td>
                                                <td>' . $val->department . '</td>
                                                <td>' . date('d-M-Y', strtotime($val->start_date)) . '</td>
                                                <td>' . date('d-M-Y', strtotime($val->end_date)) . '</td>
                                                <td>' . $val->leave_type . '</td>
                                                <td>' . $val->total_days . '</td>
                                                <td>' . date('d-M-Y', strtotime($val->created_at)) . '</td>
                                                <td>' . $val->reason . '</td>

                                                <td><div class=" label label-table label-success">Approved</div></td>
                                                <td>' . $val->level1_remarks . '</td>
                                                <td><div class=" label label-table label-success">Approved</div></td>
                                                <td>' . $val->level2_remarks . '</td>
                                                <td><div class=" label label-table label-success">Approved</div></td>
                                                <td>' . $val->level3_remarks . '</td>
                                                <td><div class=" label label-table label-success">Approved</div></td>
                                                <td>' . $val->level4_remarks . '</td>
                                                <td><div class=" label label-table label-success">Approved</div></td>
                                                <td>' . $val->level5_remarks . '</td>
                                                <td><div class=" label label-table label-success">Approved</div></td>
                                                <td>' . $val->level6_remarks . '</td>
                                                <td>
                                                    <button data-toggle="modal" data-target="#responsive-modal" data-id="' . $val->id . '" class="btn waves-effect waves-light btn-success model_img img-responsive" onclick="approvalForm(' . $val->id . ');">Action</button>
                                                </td>

                                            </tr>';
                    endforeach;

                    return $record;
                }
            }
        } elseif ($checkStatusLevel1->level8 == "P") {
            $level_no = 8;
            $post['LEVEL8'] = $request->get('leaveStatus');

            if ($request->get('leaveStatus') == "R") {
                $post['STATUS'] = 'Reject';
            }

            $remarks = $request->get('leaveRemarks');
            if ($remarks == null) {
                $post['LEVEL8_REMARKS'] = 'N/A';
            } else {
                $post['LEVEL8_REMARKS'] = $remarks;
            }
            $post['LEVEL8_APPROVAL_DATE'] = date('Y-m-d');

            $query = DB::table('employee_leaves')
                ->where('id', $post['id'])
                ->update($post);

            //To Check The Employee Final Hierarchy Level
            $check_leave_status = DB::table('employee_leaves')
                ->select('*')
                ->where('id', $post['id'])
                ->first();

            if ($level_no == $emp_hierarchy_level) {

                $checkCurrentStatusLevel = DB::table('employee_leaves')
                    ->select('emp_id', 'total_days', 'leave_category', 'level1', 'level2', 'level3', 'level4', 'level5', 'level6', 'level7', 'level8', 'level9', 'level10')
                    ->where('id', '=', $post['id'])
                    ->first();

                if ($checkCurrentStatusLevel->level8 == "R") {
                    DB::table('employee_leaves')
                        ->where('id', $post['id'])
                        ->update(['status' => 'Reject']);
                }

                if ($checkCurrentStatusLevel->level8 == "A") {

                    if ($check_leave_status->leave_category == 8) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,casual_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 6) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,earned_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 11) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,study_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 12) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,study_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 2) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,maternity_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 3) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,hajj_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 1) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,study_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 14) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,official_duty_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 17) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,compensatory_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    }

                    DB::table('employee_leaves')
                        ->where('id', $post['id'])
                        ->update(['status' => 'Approved']);

                    if ($checkCurrentStatusLevel->leave_category == 8) {

                        $checkLeaveBalanceCasual = DB::table('employee_leaves_entitled')
                            ->select('*')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->first();

                        $leaveCountCasual = $checkLeaveBalanceCasual->casual_leave - $checkStatusLevel1->total_days;

                        DB::table('employee_leaves_entitled')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->update(['casual_leave' => $leaveCountCasual]);
                    } elseif ($checkCurrentStatusLevel->leave_category == 6) {

                        $checkLeaveBalanceEarned = DB::table('employee_leaves_entitled')
                            ->select('*')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->first();

                        $leaveCountEarned = $checkLeaveBalanceEarned->earned_leave - $checkStatusLevel1->total_days;

                        DB::table('employee_leaves_entitled')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->update(['earned_leave' => $leaveCountEarned]);
                    } elseif ($checkCurrentStatusLevel->leave_category == 14) {

                        $checkLeaveBalanceDuty = DB::table('employee_leaves_entitled')
                            ->select('*')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->first();

                        $leaveCountDuty = $checkLeaveBalanceDuty->duty_leave - $checkStatusLevel1->total_days;

                        DB::table('employee_leaves_entitled')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->update(['duty_leave' => $leaveCountDuty]);
                    } elseif ($checkCurrentStatusLevel->leave_category == 17) {

                        $checkLeaveBalanceEarned = DB::table('employee_leaves_entitled')
                            ->select('*')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->first();

                        $leaveCountCompensatory = $checkLeaveBalanceEarned->compensatory_leave - $checkStatusLevel1->total_days;

                        DB::table('employee_leaves_entitled')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->update(['compensatory_leave' => $leaveCountCompensatory]);
                    }
                }
            }

            $check_authority = DB::select('select * from LEAVE_HIERARCHY where LEVEL_ID =' . $userId . ' and emp_id!=' . $userId);

            if (!empty($check_authority)) {
                $check_authority = $check_authority[0];
                $level = intval($check_authority->level_no);

                if ($level != 1) {
                    $previous_level = "el.level" . ($level - 1);
                    $current_level = "el.level" . $level;


                    $hod_team_leaves_level = DB::table('employee_leaves as el')
                        ->join('hr_leaves as hl', 'el.leave_category', '=', 'hl.leave_id')
                        ->join('employees as e', 'el.emp_id', '=', 'e.emp_id')
                        ->join('emp_designation as ed', 'e.designation_id', '=', 'ed.designation_id')
                        ->join('departments as dept', 'e.department_id', '=', 'dept.department_id')
                        ->join('leave_hierarchy as lh', 'el.emp_id', '=', 'lh.emp_id')
                        ->select(
                            'el.id',
                            'el.leave_type',
                            'el.leave_category',
                            'el.emp_id',
                            'el.total_days',
                            'el.start_date',
                            'el.end_date',
                            'el.reason',
                            'el.status',
                            'el.created_at',
                            'el.department_id',
                            'el.level1',
                            'el.level1_remarks',
                            'el.level1_approval_date',
                            'el.level2',
                            'el.level2_remarks',
                            'el.level2_approval_date',
                            'el.level3',
                            'el.level3_remarks',
                            'el.level3_approval_date',
                            'el.level4',
                            'el.level4_remarks',
                            'el.level4_approval_date',
                            'el.level5',
                            'el.level5_remarks',
                            'el.level5_approval_date',
                            'el.level6',
                            'el.level6_remarks',
                            'el.level6_approval_date',
                            'el.level7',
                            'el.level7_remarks',
                            'el.level7_approval_date',
                            'el.level8',
                            'el.level8_remarks',
                            'el.level8_approval_date',
                            'el.level9',
                            'el.level9_remarks',
                            'el.level9_approval_date',
                            'el.level10',
                            'el.level10_remarks',
                            'el.level10_approval_date',
                            'hl.leave_id',
                            'hl.leave_name',
                            'e.emp_id',
                            'e.emp_name',
                            'e.designation_id',
                            'ed.designation_id',
                            'ed.designation',
                            'dept.department_name as department',
                            'dept.department_id',
                            'lh.emp_id',
                            'lh.level_id',
                            'lh.level_no'
                        )
                        ->where('lh.level_id', '=', $userId)
                        ->where($current_level, '=', "P")
                        ->where($previous_level, '=', "A")
                        ->get();

                    $record = '';
                    foreach ($hod_team_leaves_level as $key => $val) :
                        $record .= '<tr>
                                                <td>' . ++$key . '</td>
                                                <td>' . $val->id . '</td>
                                                <td>' . $val->emp_id . '</td>
                                                <td>' . $val->emp_name . '</td>
                                                <td>' . $val->designation . '</td>
                                                <td>' . $val->department . '</td>
                                                <td>' . date('d-M-Y', strtotime($val->start_date)) . '</td>
                                                <td>' . date('d-M-Y', strtotime($val->end_date)) . '</td>
                                                <td>' . $val->leave_type . '</td>
                                                <td>' . $val->total_days . '</td>
                                                <td>' . date('d-M-Y', strtotime($val->created_at)) . '</td>
                                                <td>' . $val->reason . '</td>

                                                <td><div class=" label label-table label-success">Approved</div></td>
                                                <td>' . $val->level1_remarks . '</td>
                                                <td><div class=" label label-table label-success">Approved</div></td>
                                                <td>' . $val->level2_remarks . '</td>
                                                <td><div class=" label label-table label-success">Approved</div></td>
                                                <td>' . $val->level3_remarks . '</td>
                                                <td><div class=" label label-table label-success">Approved</div></td>
                                                <td>' . $val->level4_remarks . '</td>
                                                <td><div class=" label label-table label-success">Approved</div></td>
                                                <td>' . $val->level5_remarks . '</td>
                                                <td><div class=" label label-table label-success">Approved</div></td>
                                                <td>' . $val->level6_remarks . '</td>
                                                <td>
                                                    <button data-toggle="modal" data-target="#responsive-modal" data-id="' . $val->id . '" class="btn waves-effect waves-light btn-success model_img img-responsive" onclick="approvalForm(' . $val->id . ');">Action</button>
                                                </td>

                                            </tr>';
                    endforeach;

                    return $record;
                }
            }
        } elseif ($checkStatusLevel1->level9 == "P") {
            $level_no = 9;
            $post['LEVEL9'] = $request->get('leaveStatus');

            if ($request->get('leaveStatus') == "R") {
                $post['STATUS'] = 'Reject';
            }

            $remarks = $request->get('leaveRemarks');
            if ($remarks == null) {
                $post['LEVEL9_REMARKS'] = 'N/A';
            } else {
                $post['LEVEL9_REMARKS'] = $remarks;
            }
            $post['LEVEL9_APPROVAL_DATE'] = date('Y-m-d');

            $query = DB::table('employee_leaves')
                ->where('id', $post['id'])
                ->update($post);

            //To Check The Employee Final Hierarchy Level
            $check_leave_status = DB::table('employee_leaves')
                ->select('*')
                ->where('id', $post['id'])
                ->first();

            if ($level_no == $emp_hierarchy_level) {

                $checkCurrentStatusLevel = DB::table('employee_leaves')
                    ->select('emp_id', 'total_days', 'leave_category', 'level1', 'level2', 'level3', 'level4', 'level5', 'level6', 'level7', 'level8', 'level9', 'level10')
                    ->where('id', '=', $post['id'])
                    ->first();

                if ($checkCurrentStatusLevel->level9 == "R") {
                    DB::table('employee_leaves')
                        ->where('id', $post['id'])
                        ->update(['status' => 'Reject']);
                }

                if ($checkCurrentStatusLevel->level9 == "A") {

                    if ($check_leave_status->leave_category == 8) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,casual_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 6) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,earned_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 11) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,study_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 12) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,study_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 2) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,maternity_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 3) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,hajj_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 1) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,study_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 14) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,official_duty_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 17) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,compensatory_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    }

                    DB::table('employee_leaves')
                        ->where('id', $post['id'])
                        ->update(['status' => 'Approved']);

                    if ($checkCurrentStatusLevel->leave_category == 8) {

                        $checkLeaveBalanceCasual = DB::table('employee_leaves_entitled')
                            ->select('*')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->first();

                        $leaveCountCasual = $checkLeaveBalanceCasual->casual_leave - $checkStatusLevel1->total_days;

                        DB::table('employee_leaves_entitled')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->update(['casual_leave' => $leaveCountCasual]);
                    } elseif ($checkCurrentStatusLevel->leave_category == 6) {

                        $checkLeaveBalanceEarned = DB::table('employee_leaves_entitled')
                            ->select('*')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->first();

                        $leaveCountEarned = $checkLeaveBalanceEarned->earned_leave - $checkStatusLevel1->total_days;

                        DB::table('employee_leaves_entitled')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->update(['earned_leave' => $leaveCountEarned]);
                    } elseif ($checkCurrentStatusLevel->leave_category == 14) {

                        $checkLeaveBalanceDuty = DB::table('employee_leaves_entitled')
                            ->select('*')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->first();

                        $leaveCountDuty = $checkLeaveBalanceDuty->duty_leave - $checkStatusLevel1->total_days;

                        DB::table('employee_leaves_entitled')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->update(['duty_leave' => $leaveCountDuty]);
                    } elseif ($checkCurrentStatusLevel->leave_category == 17) {

                        $checkLeaveBalanceEarned = DB::table('employee_leaves_entitled')
                            ->select('*')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->first();

                        $leaveCountCompensatory = $checkLeaveBalanceEarned->compensatory_leave - $checkStatusLevel1->total_days;

                        DB::table('employee_leaves_entitled')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->update(['compensatory_leave' => $leaveCountCompensatory]);
                    }
                }
            }

            $check_authority = DB::select('select * from LEAVE_HIERARCHY where LEVEL_ID =' . $userId . ' and emp_id!=' . $userId);

            if (!empty($check_authority)) {
                $check_authority = $check_authority[0];
                $level = intval($check_authority->level_no);

                if ($level != 1) {
                    $previous_level = "el.level" . ($level - 1);
                    $current_level = "el.level" . $level;


                    $hod_team_leaves_level = DB::table('employee_leaves as el')
                        ->join('hr_leaves as hl', 'el.leave_category', '=', 'hl.leave_id')
                        ->join('employees as e', 'el.emp_id', '=', 'e.emp_id')
                        ->join('emp_designation as ed', 'e.designation_id', '=', 'ed.designation_id')
                        ->join('departments as dept', 'e.department_id', '=', 'dept.department_id')
                        ->join('leave_hierarchy as lh', 'el.emp_id', '=', 'lh.emp_id')
                        ->select(
                            'el.id',
                            'el.leave_type',
                            'el.leave_category',
                            'el.emp_id',
                            'el.total_days',
                            'el.start_date',
                            'el.end_date',
                            'el.reason',
                            'el.status',
                            'el.created_at',
                            'el.department_id',
                            'el.level1',
                            'el.level1_remarks',
                            'el.level1_approval_date',
                            'el.level2',
                            'el.level2_remarks',
                            'el.level2_approval_date',
                            'el.level3',
                            'el.level3_remarks',
                            'el.level3_approval_date',
                            'el.level4',
                            'el.level4_remarks',
                            'el.level4_approval_date',
                            'el.level5',
                            'el.level5_remarks',
                            'el.level5_approval_date',
                            'el.level6',
                            'el.level6_remarks',
                            'el.level6_approval_date',
                            'el.level7',
                            'el.level7_remarks',
                            'el.level7_approval_date',
                            'el.level8',
                            'el.level8_remarks',
                            'el.level8_approval_date',
                            'el.level9',
                            'el.level9_remarks',
                            'el.level9_approval_date',
                            'el.level10',
                            'el.level10_remarks',
                            'el.level10_approval_date',
                            'hl.leave_id',
                            'hl.leave_name',
                            'e.emp_id',
                            'e.emp_name',
                            'e.designation_id',
                            'ed.designation_id',
                            'ed.designation',
                            'dept.department_name as department',
                            'dept.department_id',
                            'lh.emp_id',
                            'lh.level_id',
                            'lh.level_no'
                        )
                        ->where('lh.level_id', '=', $userId)
                        ->where($current_level, '=', "P")
                        ->where($previous_level, '=', "A")
                        ->get();

                    $record = '';
                    foreach ($hod_team_leaves_level as $key => $val) :
                        $record .= '<tr>
                                                <td>' . ++$key . '</td>
                                                <td>' . $val->id . '</td>
                                                <td>' . $val->emp_id . '</td>
                                                <td>' . $val->emp_name . '</td>
                                                <td>' . $val->designation . '</td>
                                                <td>' . $val->department . '</td>
                                                <td>' . date('d-M-Y', strtotime($val->start_date)) . '</td>
                                                <td>' . date('d-M-Y', strtotime($val->end_date)) . '</td>
                                                <td>' . $val->leave_type . '</td>
                                                <td>' . $val->total_days . '</td>
                                                <td>' . date('d-M-Y', strtotime($val->created_at)) . '</td>
                                                <td>' . $val->reason . '</td>

                                                <td><div class=" label label-table label-success">Approved</div></td>
                                                <td>' . $val->level1_remarks . '</td>
                                                <td><div class=" label label-table label-success">Approved</div></td>
                                                <td>' . $val->level2_remarks . '</td>
                                                <td><div class=" label label-table label-success">Approved</div></td>
                                                <td>' . $val->level3_remarks . '</td>
                                                <td><div class=" label label-table label-success">Approved</div></td>
                                                <td>' . $val->level4_remarks . '</td>
                                                <td><div class=" label label-table label-success">Approved</div></td>
                                                <td>' . $val->level5_remarks . '</td>
                                                <td><div class=" label label-table label-success">Approved</div></td>
                                                <td>' . $val->level6_remarks . '</td>
                                                <td>
                                                    <button data-toggle="modal" data-target="#responsive-modal" data-id="' . $val->id . '" class="btn waves-effect waves-light btn-success model_img img-responsive" onclick="approvalForm(' . $val->id . ');">Action</button>
                                                </td>

                                            </tr>';
                    endforeach;

                    return $record;
                }
            }
        } elseif ($checkStatusLevel1->level10 == "P") {
            $level_no = 10;
            $post['LEVEL10'] = $request->get('leaveStatus');

            if ($request->get('leaveStatus') == "R") {
                $post['STATUS'] = 'Reject';
            }

            $remarks = $request->get('leaveRemarks');
            if ($remarks == null) {
                $post['LEVEL10_REMARKS'] = 'N/A';
            } else {
                $post['LEVEL10_REMARKS'] = $remarks;
            }
            $post['LEVEL10_APPROVAL_DATE'] = date('Y-m-d');

            $query = DB::table('employee_leaves')
                ->where('id', $post['id'])
                ->update($post);

            //To Check The Employee Final Hierarchy Level
            $check_leave_status = DB::table('employee_leaves')
                ->select('*')
                ->where('id', $post['id'])
                ->first();

            if ($level_no == $emp_hierarchy_level) {

                $checkCurrentStatusLevel = DB::table('employee_leaves')
                    ->select('emp_id', 'total_days', 'leave_category', 'level1', 'level2', 'level3', 'level4', 'level5', 'level6', 'level7', 'level8', 'level9', 'level10')
                    ->where('id', '=', $post['id'])
                    ->first();

                if ($checkCurrentStatusLevel->level10 == "R") {
                    DB::table('employee_leaves')
                        ->where('id', $post['id'])
                        ->update(['status' => 'Reject']);
                }

                if ($checkCurrentStatusLevel->level10 == "A") {

                    if ($check_leave_status->leave_category == 8) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,casual_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 6) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,earned_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 11) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,study_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 12) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,study_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 2) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,maternity_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 3) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,hajj_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 1) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,study_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 14) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,official_duty_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 17) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,compensatory_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    }

                    DB::table('employee_leaves')
                        ->where('id', $post['id'])
                        ->update(['status' => 'Approved']);

                    if ($checkCurrentStatusLevel->leave_category == 8) {

                        $checkLeaveBalanceCasual = DB::table('employee_leaves_entitled')
                            ->select('*')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->first();

                        $leaveCountCasual = $checkLeaveBalanceCasual->casual_leave - $checkStatusLevel1->total_days;

                        DB::table('employee_leaves_entitled')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->update(['casual_leave' => $leaveCountCasual]);
                    } elseif ($checkCurrentStatusLevel->leave_category == 6) {

                        $checkLeaveBalanceEarned = DB::table('employee_leaves_entitled')
                            ->select('*')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->first();

                        $leaveCountEarned = $checkLeaveBalanceEarned->earned_leave - $checkStatusLevel1->total_days;

                        DB::table('employee_leaves_entitled')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->update(['earned_leave' => $leaveCountEarned]);
                    } elseif ($checkCurrentStatusLevel->leave_category == 14) {

                        $checkLeaveBalanceDuty = DB::table('employee_leaves_entitled')
                            ->select('*')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->first();

                        $leaveCountDuty = $checkLeaveBalanceDuty->duty_leave - $checkStatusLevel1->total_days;

                        DB::table('employee_leaves_entitled')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->update(['duty_leave' => $leaveCountDuty]);
                    } elseif ($checkCurrentStatusLevel->leave_category == 17) {

                        $checkLeaveBalanceEarned = DB::table('employee_leaves_entitled')
                            ->select('*')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->first();

                        $leaveCountCompensatory = $checkLeaveBalanceEarned->compensatory_leave - $checkStatusLevel1->total_days;

                        DB::table('employee_leaves_entitled')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->update(['compensatory_leave' => $leaveCountCompensatory]);
                    }
                }
            }

            $check_authority = DB::select('select * from LEAVE_HIERARCHY where LEVEL_ID =' . $userId . ' and emp_id!=' . $userId);

            if (!empty($check_authority)) {
                $check_authority = $check_authority[0];
                $level = intval($check_authority->level_no);

                if ($level != 1) {
                    $previous_level = "el.level" . ($level - 1);
                    $current_level = "el.level" . $level;


                    $hod_team_leaves_level = DB::table('employee_leaves as el')
                        ->join('hr_leaves as hl', 'el.leave_category', '=', 'hl.leave_id')
                        ->join('employees as e', 'el.emp_id', '=', 'e.emp_id')
                        ->join('emp_designation as ed', 'e.designation_id', '=', 'ed.designation_id')
                        ->join('departments as dept', 'e.department_id', '=', 'dept.department_id')
                        ->join('leave_hierarchy as lh', 'el.emp_id', '=', 'lh.emp_id')
                        ->select(
                            'el.id',
                            'el.leave_type',
                            'el.leave_category',
                            'el.emp_id',
                            'el.total_days',
                            'el.start_date',
                            'el.end_date',
                            'el.reason',
                            'el.status',
                            'el.created_at',
                            'el.department_id',
                            'el.level1',
                            'el.level1_remarks',
                            'el.level1_approval_date',
                            'el.level2',
                            'el.level2_remarks',
                            'el.level2_approval_date',
                            'el.level3',
                            'el.level3_remarks',
                            'el.level3_approval_date',
                            'el.level4',
                            'el.level4_remarks',
                            'el.level4_approval_date',
                            'el.level5',
                            'el.level5_remarks',
                            'el.level5_approval_date',
                            'el.level6',
                            'el.level6_remarks',
                            'el.level6_approval_date',
                            'el.level7',
                            'el.level7_remarks',
                            'el.level7_approval_date',
                            'el.level8',
                            'el.level8_remarks',
                            'el.level8_approval_date',
                            'el.level9',
                            'el.level9_remarks',
                            'el.level9_approval_date',
                            'el.level10',
                            'el.level10_remarks',
                            'el.level10_approval_date',
                            'hl.leave_id',
                            'hl.leave_name',
                            'e.emp_id',
                            'e.emp_name',
                            'e.designation_id',
                            'ed.designation_id',
                            'ed.designation',
                            'dept.department_name as department',
                            'dept.department_id',
                            'lh.emp_id',
                            'lh.level_id',
                            'lh.level_no'
                        )
                        ->where('lh.level_id', '=', $userId)
                        ->where($current_level, '=', "P")
                        ->where($previous_level, '=', "A")
                        ->get();

                    $record = '';
                    foreach ($hod_team_leaves_level as $key => $val) :
                        $record .= '<tr>
                                                <td>' . ++$key . '</td>
                                                <td>' . $val->id . '</td>
                                                <td>' . $val->emp_id . '</td>
                                                <td>' . $val->emp_name . '</td>
                                                <td>' . $val->designation . '</td>
                                                <td>' . $val->department . '</td>
                                                <td>' . date('d-M-Y', strtotime($val->start_date)) . '</td>
                                                <td>' . date('d-M-Y', strtotime($val->end_date)) . '</td>
                                                <td>' . $val->leave_type . '</td>
                                                <td>' . $val->total_days . '</td>
                                                <td>' . date('d-M-Y', strtotime($val->created_at)) . '</td>
                                                <td>' . $val->reason . '</td>

                                                <td><div class=" label label-table label-success">Approved</div></td>
                                                <td>' . $val->level1_remarks . '</td>
                                                <td><div class=" label label-table label-success">Approved</div></td>
                                                <td>' . $val->level2_remarks . '</td>
                                                <td><div class=" label label-table label-success">Approved</div></td>
                                                <td>' . $val->level3_remarks . '</td>
                                                <td><div class=" label label-table label-success">Approved</div></td>
                                                <td>' . $val->level4_remarks . '</td>
                                                <td><div class=" label label-table label-success">Approved</div></td>
                                                <td>' . $val->level5_remarks . '</td>
                                                <td><div class=" label label-table label-success">Approved</div></td>
                                                <td>' . $val->level6_remarks . '</td>
                                                <td>
                                                    <button data-toggle="modal" data-target="#responsive-modal" data-id="' . $val->id . '" class="btn waves-effect waves-light btn-success model_img img-responsive" onclick="approvalForm(' . $val->id . ');">Action</button>
                                                </td>

                                            </tr>';
                    endforeach;

                    return $record;
                }
            }
        }
    }

    public function hodTeamSelfLeaveStatusUpdateAjax(Request $request)
    {
        $post['id'] = $request->get('leave_id2');
        $userId = $request->get('user_id2');

        $checkStatusLevel1 = DB::table('employee_leaves')
            ->select('emp_id', 'total_days', 'leave_category', 'level1', 'level2', 'level3', 'level4', 'level5', 'level6', 'level7', 'level8', 'level9', 'level10')
            ->where('id', '=', $post['id'])
            ->first();

        $emp_hierarchy_level = DB::table('leave_hierarchy')
            ->select('*')
            ->where('emp_id', '=', $checkStatusLevel1->emp_id)
            ->count();

        //dd($checkStatusLevel1);

        if ($checkStatusLevel1->level1 == "P") {
            $level_no = 1;
            $post['LEVEL1'] = $request->get('leaveStatus2');

            if ($request->get('leaveStatus2') == "R") {
                $post['STATUS'] = 'Reject';
            }

            $remarks = $request->get('leaveRemarks2');
            if ($remarks == null) {
                $post['LEVEL1_REMARKS'] = 'N/A';
            } else {
                $post['LEVEL1_REMARKS'] = $remarks;
            }
            $post['LEVEL1_APPROVAL_DATE'] = date('Y-m-d');

            $query = DB::table('employee_leaves')
                ->where('id', $post['id'])
                ->update($post);


            //To Check The Employee Final Hierarchy Level
            $check_leave_status = DB::table('employee_leaves as el')
                ->join('hr_leaves as hl', 'el.leave_category', '=', 'hl.leave_id')
                ->select('*')
                ->where('id', $post['id'])
                ->first();

            if ($level_no == $emp_hierarchy_level) {

                $checkCurrentStatusLevel = DB::table('employee_leaves')
                    ->select('emp_id', 'total_days', 'leave_category', 'level1', 'level2', 'level3', 'level4', 'level5', 'level6', 'level7', 'level8', 'level9', 'level10')
                    ->where('id', '=', $post['id'])
                    ->first();

                if ($checkCurrentStatusLevel->level1 == "R") {
                    DB::table('employee_leaves')
                        ->where('id', $post['id'])
                        ->update(['status' => 'Reject']);
                }

                if ($checkCurrentStatusLevel->level1 == "A") {

                    if ($check_leave_status->leave_category == 8) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,casual_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 6) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,earned_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 11) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,study_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 12) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,study_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 2) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,maternity_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 3) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,hajj_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 1) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,study_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 14) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,official_duty_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 17) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,compensatory_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    }

                    DB::table('employee_leaves')
                        ->where('id', $post['id'])
                        ->update(['status' => 'Approved']);

                    if ($checkCurrentStatusLevel->leave_category == 8) {

                        $checkLeaveBalanceCasual = DB::table('employee_leaves_entitled')
                            ->select('*')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->first();

                        $leaveCountCasual = $checkLeaveBalanceCasual->casual_leave - $checkStatusLevel1->total_days;

                        DB::table('employee_leaves_entitled')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->update(['casual_leave' => $leaveCountCasual]);
                    } elseif ($checkCurrentStatusLevel->leave_category == 6) {

                        $checkLeaveBalanceEarned = DB::table('employee_leaves_entitled')
                            ->select('*')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->first();

                        $leaveCountEarned = $checkLeaveBalanceEarned->earned_leave - $checkStatusLevel1->total_days;

                        DB::table('employee_leaves_entitled')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->update(['earned_leave' => $leaveCountEarned]);
                    } elseif ($checkCurrentStatusLevel->leave_category == 14) {

                        $checkLeaveBalanceDuty = DB::table('employee_leaves_entitled')
                            ->select('*')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->first();

                        $leaveCountDuty = $checkLeaveBalanceDuty->duty_leave - $checkStatusLevel1->total_days;

                        DB::table('employee_leaves_entitled')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->update(['duty_leave' => $leaveCountDuty]);
                    } elseif ($checkCurrentStatusLevel->leave_category == 17) {

                        $checkLeaveBalanceEarned = DB::table('employee_leaves_entitled')
                            ->select('*')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->first();

                        $leaveCountCompensatory = $checkLeaveBalanceEarned->compensatory_leave - $checkStatusLevel1->total_days;

                        DB::table('employee_leaves_entitled')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->update(['compensatory_leave' => $leaveCountCompensatory]);
                    }
                }
            }


            $check_authority = DB::select('select * from LEAVE_HIERARCHY where LEVEL_ID =' . $userId . ' and emp_id==' . $userId);

            if (!empty($check_authority)) {
                $check_authority = $check_authority[0];
                $level = intval($check_authority->level_no);

                if ($level != 1) {
                    $previous_level = "el.level" . ($level - 1);
                    $current_level = "el.level" . $level;

                    $hod_team_leaves_level = DB::table('employee_leaves as el')
                        ->join('hr_leaves as hl', 'el.leave_category', '=', 'hl.leave_id')
                        ->join('employees as e', 'el.emp_id', '=', 'e.emp_id')
                        ->join('emp_designation as ed', 'e.designation_id', '=', 'ed.designation_id')
                        ->join('departments as dept', 'e.department_id', '=', 'dept.department_id')
                        ->join('leave_hierarchy as lh', 'el.emp_id', '=', 'lh.emp_id')
                        ->select(
                            'el.id',
                            'el.leave_type',
                            'el.leave_category',
                            'el.emp_id',
                            'el.total_days',
                            'el.start_date',
                            'el.end_date',
                            'el.reason',
                            'el.status',
                            'el.created_at',
                            'el.department_id',
                            'el.level1',
                            'el.level1_remarks',
                            'el.level1_approval_date',
                            'el.level2',
                            'el.level2_remarks',
                            'el.level2_approval_date',
                            'el.level3',
                            'el.level3_remarks',
                            'el.level3_approval_date',
                            'el.level4',
                            'el.level4_remarks',
                            'el.level4_approval_date',
                            'el.level5',
                            'el.level5_remarks',
                            'el.level5_approval_date',
                            'el.level6',
                            'el.level6_remarks',
                            'el.level6_approval_date',
                            'el.level7',
                            'el.level7_remarks',
                            'el.level7_approval_date',
                            'el.level8',
                            'el.level8_remarks',
                            'el.level8_approval_date',
                            'el.level9',
                            'el.level9_remarks',
                            'el.level9_approval_date',
                            'el.level10',
                            'el.level10_remarks',
                            'el.level10_approval_date',
                            'hl.leave_id',
                            'hl.leave_name',
                            'e.emp_id',
                            'e.emp_name',
                            'e.designation_id',
                            'ed.designation_id',
                            'ed.designation',
                            'dept.department_name as department',
                            'dept.department_id',
                            'lh.emp_id',
                            'lh.level_id',
                            'lh.level_no'
                        )
                        ->where('lh.level_id', '=', $userId)
                        ->where($current_level, '=', "P")
                        ->where($previous_level, '=', "A")
                        ->get();

                    $record = '';
                    foreach ($hod_team_leaves_level as $key => $val) :
                        $record .= '<tr>
                                                <td>' . ++$key . '</td>
                                                <td>' . $val->id . '</td>
                                                <td>' . $val->emp_id . '</td>
                                                <td>' . $val->emp_name . '</td>
                                                <td>' . $val->designation . '</td>
                                                <td>' . $val->department . '</td>
                                                <td>' . date('d-M-Y', strtotime($val->start_date)) . '</td>
                                                <td>' . date('d-M-Y', strtotime($val->end_date)) . '</td>
                                                <td>' . $val->leave_type . '</td>
                                                <td>' . $val->total_days . '</td>
                                                <td>' . date('d-M-Y', strtotime($val->created_at)) . '</td>
                                                <td>' . $val->reason . '</td>

                                                <td><div class=" label label-table label-success">Approved</div></td>
                                                <td>' . $val->level1_remarks . '</td>
                                                <td><div class=" label label-table label-success">Approved</div></td>
                                                <td>' . $val->level2_remarks . '</td>
                                                <td><div class=" label label-table label-success">Approved</div></td>
                                                <td>' . $val->level3_remarks . '</td>
                                                <td><div class=" label label-table label-success">Approved</div></td>
                                                <td>' . $val->level4_remarks . '</td>
                                                <td><div class=" label label-table label-success">Approved</div></td>
                                                <td>' . $val->level5_remarks . '</td>
                                                <td><div class=" label label-table label-success">Approved</div></td>
                                                <td>' . $val->level6_remarks . '</td>
                                                <td>
                                                    <button data-toggle="modal" data-target="#responsive-modal" data-id="' . $val->id . '" class="btn waves-effect waves-light btn-success model_img img-responsive" onclick="approvalForm(' . $val->id . ');">Action</button>
                                                </td>

                                            </tr>';
                    endforeach;

                    return $record;
                }
            }
        } elseif ($checkStatusLevel1->level2 == "P") {
            $level_no = 2;
            $post['LEVEL2'] = $request->get('leaveStatus2');

            if ($request->get('leaveStatus2') == "R") {
                $post['STATUS'] = 'Reject';
            }

            $remarks = $request->get('leaveRemarks2');
            if ($remarks == null) {
                $post['LEVEL2_REMARKS'] = 'N/A';
            } else {
                $post['LEVEL2_REMARKS'] = $remarks;
            }
            $post['LEVEL2_APPROVAL_DATE'] = date('Y-m-d');

            $query = DB::table('employee_leaves')
                ->where('id', $post['id'])
                ->update($post);


            //To Check The Employee Final Hierarchy Level
            $check_leave_status = DB::table('employee_leaves')
                ->select('*')
                ->where('id', $post['id'])
                ->first();

            if ($level_no == $emp_hierarchy_level) {

                $checkCurrentStatusLevel = DB::table('employee_leaves')
                    ->select('emp_id', 'total_days', 'leave_category', 'level1', 'level2', 'level3', 'level4', 'level5', 'level6', 'level7', 'level8', 'level9', 'level10')
                    ->where('id', '=', $post['id'])
                    ->first();

                if ($checkCurrentStatusLevel->level2 == "R") {
                    DB::table('employee_leaves')
                        ->where('id', $post['id'])
                        ->update(['status' => 'Reject']);
                }

                if ($checkCurrentStatusLevel->level2 == "A") {

                    if ($check_leave_status->leave_category == 8) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,casual_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 6) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,earned_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 11) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,study_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 12) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,study_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 2) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,maternity_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 3) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,hajj_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 1) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,study_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 14) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,official_duty_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 17) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,compensatory_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    }

                    DB::table('employee_leaves')
                        ->where('id', $post['id'])
                        ->update(['status' => 'Approved']);

                    if ($checkCurrentStatusLevel->leave_category == 8) {

                        $checkLeaveBalanceCasual = DB::table('employee_leaves_entitled')
                            ->select('*')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->first();

                        $leaveCountCasual = $checkLeaveBalanceCasual->casual_leave - $checkStatusLevel1->total_days;

                        DB::table('employee_leaves_entitled')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->update(['casual_leave' => $leaveCountCasual]);
                    } elseif ($checkCurrentStatusLevel->leave_category == 6) {

                        $checkLeaveBalanceEarned = DB::table('employee_leaves_entitled')
                            ->select('*')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->first();

                        $leaveCountEarned = $checkLeaveBalanceEarned->earned_leave - $checkStatusLevel1->total_days;

                        DB::table('employee_leaves_entitled')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->update(['earned_leave' => $leaveCountEarned]);
                    } elseif ($checkCurrentStatusLevel->leave_category == 14) {

                        $checkLeaveBalanceDuty = DB::table('employee_leaves_entitled')
                            ->select('*')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->first();

                        $leaveCountDuty = $checkLeaveBalanceDuty->duty_leave - $checkStatusLevel1->total_days;

                        DB::table('employee_leaves_entitled')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->update(['duty_leave' => $leaveCountDuty]);
                    } elseif ($checkCurrentStatusLevel->leave_category == 17) {

                        $checkLeaveBalanceEarned = DB::table('employee_leaves_entitled')
                            ->select('*')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->first();

                        $leaveCountCompensatory = $checkLeaveBalanceEarned->compensatory_leave - $checkStatusLevel1->total_days;

                        DB::table('employee_leaves_entitled')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->update(['compensatory_leave' => $leaveCountCompensatory]);
                    }
                }
            }


            $check_authority = DB::select('select * from LEAVE_HIERARCHY where LEVEL_ID =' . $userId . ' and emp_id==' . $userId);

            if (!empty($check_authority)) {
                $check_authority = $check_authority[0];
                $level = intval($check_authority->level_no);

                if ($level != 1) {
                    $previous_level = "el.level" . ($level - 1);
                    $current_level = "el.level" . $level;


                    $hod_team_leaves_level = DB::table('employee_leaves as el')
                        ->join('hr_leaves as hl', 'el.leave_category', '=', 'hl.leave_id')
                        ->join('employees as e', 'el.emp_id', '=', 'e.emp_id')
                        ->join('emp_designation as ed', 'e.designation_id', '=', 'ed.designation_id')
                        ->join('departments as dept', 'e.department_id', '=', 'dept.department_id')
                        ->join('leave_hierarchy as lh', 'el.emp_id', '=', 'lh.emp_id')
                        ->select(
                            'el.id',
                            'el.leave_type',
                            'el.leave_category',
                            'el.emp_id',
                            'el.total_days',
                            'el.start_date',
                            'el.end_date',
                            'el.reason',
                            'el.status',
                            'el.created_at',
                            'el.department_id',
                            'el.level1',
                            'el.level1_remarks',
                            'el.level1_approval_date',
                            'el.level2',
                            'el.level2_remarks',
                            'el.level2_approval_date',
                            'el.level3',
                            'el.level3_remarks',
                            'el.level3_approval_date',
                            'el.level4',
                            'el.level4_remarks',
                            'el.level4_approval_date',
                            'el.level5',
                            'el.level5_remarks',
                            'el.level5_approval_date',
                            'el.level6',
                            'el.level6_remarks',
                            'el.level6_approval_date',
                            'el.level7',
                            'el.level7_remarks',
                            'el.level7_approval_date',
                            'el.level8',
                            'el.level8_remarks',
                            'el.level8_approval_date',
                            'el.level9',
                            'el.level9_remarks',
                            'el.level9_approval_date',
                            'el.level10',
                            'el.level10_remarks',
                            'el.level10_approval_date',
                            'hl.leave_id',
                            'hl.leave_name',
                            'e.emp_id',
                            'e.emp_name',
                            'e.designation_id',
                            'ed.designation_id',
                            'ed.designation',
                            'dept.department_name as department',
                            'dept.department_id',
                            'lh.emp_id',
                            'lh.level_id',
                            'lh.level_no'
                        )
                        ->where('lh.level_id', '=', $userId)
                        ->where($current_level, '=', "P")
                        ->where($previous_level, '=', "A")
                        ->get();

                    $record = '';
                    foreach ($hod_team_leaves_level as $key => $val) :
                        $record .= '<tr>
                                                <td>' . ++$key . '</td>
                                                <td>' . $val->id . '</td>
                                                <td>' . $val->emp_id . '</td>
                                                <td>' . $val->emp_name . '</td>
                                                <td>' . $val->designation . '</td>
                                                <td>' . $val->department . '</td>
                                                <td>' . date('d-M-Y', strtotime($val->start_date)) . '</td>
                                                <td>' . date('d-M-Y', strtotime($val->end_date)) . '</td>
                                                <td>' . $val->leave_type . '</td>
                                                <td>' . $val->total_days . '</td>
                                                <td>' . date('d-M-Y', strtotime($val->created_at)) . '</td>
                                                <td>' . $val->reason . '</td>

                                                <td><div class=" label label-table label-success">Approved</div></td>
                                                <td>' . $val->level1_remarks . '</td>
                                                <td><div class=" label label-table label-success">Approved</div></td>
                                                <td>' . $val->level2_remarks . '</td>
                                                <td><div class=" label label-table label-success">Approved</div></td>
                                                <td>' . $val->level3_remarks . '</td>
                                                <td><div class=" label label-table label-success">Approved</div></td>
                                                <td>' . $val->level4_remarks . '</td>
                                                <td><div class=" label label-table label-success">Approved</div></td>
                                                <td>' . $val->level5_remarks . '</td>
                                                <td><div class=" label label-table label-success">Approved</div></td>
                                                <td>' . $val->level6_remarks . '</td>
                                                <td>
                                                    <button data-toggle="modal" data-target="#responsive-modal" data-id="' . $val->id . '" class="btn waves-effect waves-light btn-success model_img img-responsive" onclick="approvalForm(' . $val->id . ');">Action</button>
                                                </td>

                                            </tr>';
                    endforeach;

                    return $record;
                }
            }
        } elseif ($checkStatusLevel1->level3 == "P") {
            $level_no = 3;
            $post['LEVEL3'] = $request->get('leaveStatus2');

            if ($request->get('leaveStatus2') == "R") {
                $post['STATUS'] = 'Reject';
            }

            $remarks = $request->get('leaveRemarks2');
            if ($remarks == null) {
                $post['LEVEL3_REMARKS'] = 'N/A';
            } else {
                $post['LEVEL3_REMARKS'] = $remarks;
            }
            $post['LEVEL3_APPROVAL_DATE'] = date('Y-m-d');

            $query = DB::table('employee_leaves')
                ->where('id', $post['id'])
                ->update($post);


            //To Check The Employee Final Hierarchy Level
            $check_leave_status = DB::table('employee_leaves')
                ->select('*')
                ->where('id', $post['id'])
                ->first();

            if ($level_no == $emp_hierarchy_level) {

                $checkCurrentStatusLevel = DB::table('employee_leaves')
                    ->select('emp_id', 'total_days', 'leave_category', 'level1', 'level2', 'level3', 'level4', 'level5', 'level6', 'level7', 'level8', 'level9', 'level10')
                    ->where('id', '=', $post['id'])
                    ->first();

                if ($checkCurrentStatusLevel->level3 == "R") {
                    DB::table('employee_leaves')
                        ->where('id', $post['id'])
                        ->update(['status' => 'Reject']);
                }

                if ($checkCurrentStatusLevel->level3 == "A") {

                    if ($check_leave_status->leave_category == 8) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,casual_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 6) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,earned_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 11) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,study_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 12) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,study_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 2) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,maternity_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 3) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,hajj_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 1) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,study_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 14) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,official_duty_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 17) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,compensatory_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    }

                    DB::table('employee_leaves')
                        ->where('id', $post['id'])
                        ->update(['status' => 'Approved']);

                    if ($checkCurrentStatusLevel->leave_category == 8) {

                        $checkLeaveBalanceCasual = DB::table('employee_leaves_entitled')
                            ->select('*')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->first();

                        $leaveCountCasual = $checkLeaveBalanceCasual->casual_leave - $checkStatusLevel1->total_days;

                        DB::table('employee_leaves_entitled')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->update(['casual_leave' => $leaveCountCasual]);
                    } elseif ($checkCurrentStatusLevel->leave_category == 6) {

                        $checkLeaveBalanceEarned = DB::table('employee_leaves_entitled')
                            ->select('*')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->first();

                        $leaveCountEarned = $checkLeaveBalanceEarned->earned_leave - $checkStatusLevel1->total_days;

                        DB::table('employee_leaves_entitled')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->update(['earned_leave' => $leaveCountEarned]);
                    } elseif ($checkCurrentStatusLevel->leave_category == 14) {

                        $checkLeaveBalanceDuty = DB::table('employee_leaves_entitled')
                            ->select('*')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->first();

                        $leaveCountDuty = $checkLeaveBalanceDuty->duty_leave - $checkStatusLevel1->total_days;

                        DB::table('employee_leaves_entitled')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->update(['duty_leave' => $leaveCountDuty]);
                    } elseif ($checkCurrentStatusLevel->leave_category == 17) {

                        $checkLeaveBalanceEarned = DB::table('employee_leaves_entitled')
                            ->select('*')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->first();

                        $leaveCountCompensatory = $checkLeaveBalanceEarned->compensatory_leave - $checkStatusLevel1->total_days;

                        DB::table('employee_leaves_entitled')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->update(['compensatory_leave' => $leaveCountCompensatory]);
                    }
                }
            }


            $check_authority = DB::select('select * from LEAVE_HIERARCHY where LEVEL_ID =' . $userId . ' and emp_id==' . $userId);

            if (!empty($check_authority)) {
                $check_authority = $check_authority[0];
                $level = intval($check_authority->level_no);

                if ($level != 1) {
                    $previous_level = "el.level" . ($level - 1);
                    $current_level = "el.level" . $level;


                    $hod_team_leaves_level = DB::table('employee_leaves as el')
                        ->join('hr_leaves as hl', 'el.leave_category', '=', 'hl.leave_id')
                        ->join('employees as e', 'el.emp_id', '=', 'e.emp_id')
                        ->join('emp_designation as ed', 'e.designation_id', '=', 'ed.designation_id')
                        ->join('departments as dept', 'e.department_id', '=', 'dept.department_id')
                        ->join('leave_hierarchy as lh', 'el.emp_id', '=', 'lh.emp_id')
                        ->select(
                            'el.id',
                            'el.leave_type',
                            'el.leave_category',
                            'el.emp_id',
                            'el.total_days',
                            'el.start_date',
                            'el.end_date',
                            'el.reason',
                            'el.status',
                            'el.created_at',
                            'el.department_id',
                            'el.level1',
                            'el.level1_remarks',
                            'el.level1_approval_date',
                            'el.level2',
                            'el.level2_remarks',
                            'el.level2_approval_date',
                            'el.level3',
                            'el.level3_remarks',
                            'el.level3_approval_date',
                            'el.level4',
                            'el.level4_remarks',
                            'el.level4_approval_date',
                            'el.level5',
                            'el.level5_remarks',
                            'el.level5_approval_date',
                            'el.level6',
                            'el.level6_remarks',
                            'el.level6_approval_date',
                            'el.level7',
                            'el.level7_remarks',
                            'el.level7_approval_date',
                            'el.level8',
                            'el.level8_remarks',
                            'el.level8_approval_date',
                            'el.level9',
                            'el.level9_remarks',
                            'el.level9_approval_date',
                            'el.level10',
                            'el.level10_remarks',
                            'el.level10_approval_date',
                            'hl.leave_id',
                            'hl.leave_name',
                            'e.emp_id',
                            'e.emp_name',
                            'e.designation_id',
                            'ed.designation_id',
                            'ed.designation',
                            'dept.department_name as department',
                            'dept.department_id',
                            'lh.emp_id',
                            'lh.level_id',
                            'lh.level_no'
                        )
                        ->where('lh.level_id', '=', $userId)
                        ->where($current_level, '=', "P")
                        ->where($previous_level, '=', "A")
                        ->get();

                    $record = '';
                    foreach ($hod_team_leaves_level as $key => $val) :
                        $record .= '<tr>
                                                <td>' . ++$key . '</td>
                                                <td>' . $val->id . '</td>
                                                <td>' . $val->emp_id . '</td>
                                                <td>' . $val->emp_name . '</td>
                                                <td>' . $val->designation . '</td>
                                                <td>' . $val->department . '</td>
                                                <td>' . date('d-M-Y', strtotime($val->start_date)) . '</td>
                                                <td>' . date('d-M-Y', strtotime($val->end_date)) . '</td>
                                                <td>' . $val->leave_type . '</td>
                                                <td>' . $val->total_days . '</td>
                                                <td>' . date('d-M-Y', strtotime($val->created_at)) . '</td>
                                                <td>' . $val->reason . '</td>

                                                <td><div class=" label label-table label-success">Approved</div></td>
                                                <td>' . $val->level1_remarks . '</td>
                                                <td><div class=" label label-table label-success">Approved</div></td>
                                                <td>' . $val->level2_remarks . '</td>
                                                <td><div class=" label label-table label-success">Approved</div></td>
                                                <td>' . $val->level3_remarks . '</td>
                                                <td><div class=" label label-table label-success">Approved</div></td>
                                                <td>' . $val->level4_remarks . '</td>
                                                <td><div class=" label label-table label-success">Approved</div></td>
                                                <td>' . $val->level5_remarks . '</td>
                                                <td><div class=" label label-table label-success">Approved</div></td>
                                                <td>' . $val->level6_remarks . '</td>
                                                <td>
                                                    <button data-toggle="modal" data-target="#responsive-modal" data-id="' . $val->id . '" class="btn waves-effect waves-light btn-success model_img img-responsive" onclick="approvalForm(' . $val->id . ');">Action</button>
                                                </td>

                                            </tr>';
                    endforeach;

                    return $record;
                }
            }
        } elseif ($checkStatusLevel1->level4 == "P") {
            $level_no = 4;
            $post['LEVEL4'] = $request->get('leaveStatus2');

            if ($request->get('leaveStatus2') == "R") {
                $post['STATUS'] = 'Reject';
            }

            $remarks = $request->get('leaveRemarks2');
            if ($remarks == null) {
                $post['LEVEL4_REMARKS'] = 'N/A';
            } else {
                $post['LEVEL4_REMARKS'] = $remarks;
            }
            $post['LEVEL4_APPROVAL_DATE'] = date('Y-m-d');

            $query = DB::table('employee_leaves')
                ->where('id', $post['id'])
                ->update($post);


            //To Check The Employee Final Hierarchy Level
            $check_leave_status = DB::table('employee_leaves')
                ->select('*')
                ->where('id', $post['id'])
                ->first();

            if ($level_no == $emp_hierarchy_level) {

                $checkCurrentStatusLevel = DB::table('employee_leaves')
                    ->select('emp_id', 'total_days', 'leave_category', 'level1', 'level2', 'level3', 'level4', 'level5', 'level6', 'level7', 'level8', 'level9', 'level10')
                    ->where('id', '=', $post['id'])
                    ->first();

                if ($checkCurrentStatusLevel->level4 == "R") {
                    DB::table('employee_leaves')
                        ->where('id', $post['id'])
                        ->update(['status' => 'Reject']);
                }

                if ($checkCurrentStatusLevel->level4 == "A") {

                    if ($check_leave_status->leave_category == 8) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,casual_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 6) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,earned_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 11) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,study_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 12) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,study_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 2) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,maternity_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 3) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,hajj_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 1) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,study_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 14) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,official_duty_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 17) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,compensatory_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    }

                    DB::table('employee_leaves')
                        ->where('id', $post['id'])
                        ->update(['status' => 'Approved']);

                    if ($checkCurrentStatusLevel->leave_category == 8) {

                        $checkLeaveBalanceCasual = DB::table('employee_leaves_entitled')
                            ->select('*')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->first();

                        $leaveCountCasual = $checkLeaveBalanceCasual->casual_leave - $checkStatusLevel1->total_days;

                        DB::table('employee_leaves_entitled')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->update(['casual_leave' => $leaveCountCasual]);
                    } elseif ($checkCurrentStatusLevel->leave_category == 6) {

                        $checkLeaveBalanceEarned = DB::table('employee_leaves_entitled')
                            ->select('*')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->first();

                        $leaveCountEarned = $checkLeaveBalanceEarned->earned_leave - $checkStatusLevel1->total_days;

                        DB::table('employee_leaves_entitled')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->update(['earned_leave' => $leaveCountEarned]);
                    } elseif ($checkCurrentStatusLevel->leave_category == 14) {

                        $checkLeaveBalanceDuty = DB::table('employee_leaves_entitled')
                            ->select('*')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->first();

                        $leaveCountDuty = $checkLeaveBalanceDuty->duty_leave - $checkStatusLevel1->total_days;

                        DB::table('employee_leaves_entitled')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->update(['duty_leave' => $leaveCountDuty]);
                    } elseif ($checkCurrentStatusLevel->leave_category == 17) {

                        $checkLeaveBalanceEarned = DB::table('employee_leaves_entitled')
                            ->select('*')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->first();

                        $leaveCountCompensatory = $checkLeaveBalanceEarned->compensatory_leave - $checkStatusLevel1->total_days;

                        DB::table('employee_leaves_entitled')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->update(['compensatory_leave' => $leaveCountCompensatory]);
                    }
                }
            }


            $check_authority = DB::select('select * from LEAVE_HIERARCHY where LEVEL_ID =' . $userId . ' and emp_id==' . $userId);

            if (!empty($check_authority)) {
                $check_authority = $check_authority[0];
                $level = intval($check_authority->level_no);

                if ($level != 1) {
                    $previous_level = "el.level" . ($level - 1);
                    $current_level = "el.level" . $level;


                    $hod_team_leaves_level = DB::table('employee_leaves as el')
                        ->join('hr_leaves as hl', 'el.leave_category', '=', 'hl.leave_id')
                        ->join('employees as e', 'el.emp_id', '=', 'e.emp_id')
                        ->join('emp_designation as ed', 'e.designation_id', '=', 'ed.designation_id')
                        ->join('departments as dept', 'e.department_id', '=', 'dept.department_id')
                        ->join('leave_hierarchy as lh', 'el.emp_id', '=', 'lh.emp_id')
                        ->select(
                            'el.id',
                            'el.leave_type',
                            'el.leave_category',
                            'el.emp_id',
                            'el.total_days',
                            'el.start_date',
                            'el.end_date',
                            'el.reason',
                            'el.status',
                            'el.created_at',
                            'el.department_id',
                            'el.level1',
                            'el.level1_remarks',
                            'el.level1_approval_date',
                            'el.level2',
                            'el.level2_remarks',
                            'el.level2_approval_date',
                            'el.level3',
                            'el.level3_remarks',
                            'el.level3_approval_date',
                            'el.level4',
                            'el.level4_remarks',
                            'el.level4_approval_date',
                            'el.level5',
                            'el.level5_remarks',
                            'el.level5_approval_date',
                            'el.level6',
                            'el.level6_remarks',
                            'el.level6_approval_date',
                            'el.level7',
                            'el.level7_remarks',
                            'el.level7_approval_date',
                            'el.level8',
                            'el.level8_remarks',
                            'el.level8_approval_date',
                            'el.level9',
                            'el.level9_remarks',
                            'el.level9_approval_date',
                            'el.level10',
                            'el.level10_remarks',
                            'el.level10_approval_date',
                            'hl.leave_id',
                            'hl.leave_name',
                            'e.emp_id',
                            'e.emp_name',
                            'e.designation_id',
                            'ed.designation_id',
                            'ed.designation',
                            'dept.department_name as department',
                            'dept.department_id',
                            'lh.emp_id',
                            'lh.level_id',
                            'lh.level_no'
                        )
                        ->where('lh.level_id', '=', $userId)
                        ->where($current_level, '=', "P")
                        ->where($previous_level, '=', "A")
                        ->get();

                    $record = '';
                    foreach ($hod_team_leaves_level as $key => $val) :
                        $record .= '<tr>
                                                <td>' . ++$key . '</td>
                                                <td>' . $val->id . '</td>
                                                <td>' . $val->emp_id . '</td>
                                                <td>' . $val->emp_name . '</td>
                                                <td>' . $val->designation . '</td>
                                                <td>' . $val->department . '</td>
                                                <td>' . date('d-M-Y', strtotime($val->start_date)) . '</td>
                                                <td>' . date('d-M-Y', strtotime($val->end_date)) . '</td>
                                                <td>' . $val->leave_type . '</td>
                                                <td>' . $val->total_days . '</td>
                                                <td>' . date('d-M-Y', strtotime($val->created_at)) . '</td>
                                                <td>' . $val->reason . '</td>

                                                <td><div class=" label label-table label-success">Approved</div></td>
                                                <td>' . $val->level1_remarks . '</td>
                                                <td><div class=" label label-table label-success">Approved</div></td>
                                                <td>' . $val->level2_remarks . '</td>
                                                <td><div class=" label label-table label-success">Approved</div></td>
                                                <td>' . $val->level3_remarks . '</td>
                                                <td><div class=" label label-table label-success">Approved</div></td>
                                                <td>' . $val->level4_remarks . '</td>
                                                <td><div class=" label label-table label-success">Approved</div></td>
                                                <td>' . $val->level5_remarks . '</td>
                                                <td><div class=" label label-table label-success">Approved</div></td>
                                                <td>' . $val->level6_remarks . '</td>
                                                <td>
                                                    <button data-toggle="modal" data-target="#responsive-modal" data-id="' . $val->id . '" class="btn waves-effect waves-light btn-success model_img img-responsive" onclick="approvalForm(' . $val->id . ');">Action</button>
                                                </td>

                                            </tr>';
                    endforeach;

                    return $record;
                }
            }
        } elseif ($checkStatusLevel1->level5 == "P") {
            $level_no = 5;
            $post['LEVEL5'] = $request->get('leaveStatus2');

            if ($request->get('leaveStatus2') == "R") {
                $post['STATUS'] = 'Reject';
            }

            $remarks = $request->get('leaveRemarks2');
            if ($remarks == null) {
                $post['LEVEL5_REMARKS'] = 'N/A';
            } else {
                $post['LEVEL5_REMARKS'] = $remarks;
            }
            $post['LEVEL5_APPROVAL_DATE'] = date('Y-m-d');

            $query = DB::table('employee_leaves')
                ->where('id', $post['id'])
                ->update($post);


            //To Check The Employee Final Hierarchy Level
            $check_leave_status = DB::table('employee_leaves')
                ->select('*')
                ->where('id', $post['id'])
                ->first();

            if ($level_no == $emp_hierarchy_level) {

                $checkCurrentStatusLevel = DB::table('employee_leaves')
                    ->select('emp_id', 'total_days', 'leave_category', 'level1', 'level2', 'level3', 'level4', 'level5', 'level6', 'level7', 'level8', 'level9', 'level10')
                    ->where('id', '=', $post['id'])
                    ->first();

                if ($checkCurrentStatusLevel->level5 == "R") {
                    DB::table('employee_leaves')
                        ->where('id', $post['id'])
                        ->update(['status' => 'Reject']);
                }

                if ($checkCurrentStatusLevel->level5 == "A") {

                    if ($check_leave_status->leave_category == 8) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,casual_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 6) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,earned_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 11) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,study_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 12) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,study_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 2) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,maternity_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 3) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,hajj_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 1) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,study_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 14) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,official_duty_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 17) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,compensatory_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    }

                    DB::table('employee_leaves')
                        ->where('id', $post['id'])
                        ->update(['status' => 'Approved']);

                    if ($checkCurrentStatusLevel->leave_category == 8) {

                        $checkLeaveBalanceCasual = DB::table('employee_leaves_entitled')
                            ->select('*')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->first();

                        $leaveCountCasual = $checkLeaveBalanceCasual->casual_leave - $checkStatusLevel1->total_days;

                        DB::table('employee_leaves_entitled')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->update(['casual_leave' => $leaveCountCasual]);
                    } elseif ($checkCurrentStatusLevel->leave_category == 6) {

                        $checkLeaveBalanceEarned = DB::table('employee_leaves_entitled')
                            ->select('*')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->first();

                        $leaveCountEarned = $checkLeaveBalanceEarned->earned_leave - $checkStatusLevel1->total_days;

                        DB::table('employee_leaves_entitled')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->update(['earned_leave' => $leaveCountEarned]);
                    } elseif ($checkCurrentStatusLevel->leave_category == 14) {

                        $checkLeaveBalanceDuty = DB::table('employee_leaves_entitled')
                            ->select('*')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->first();

                        $leaveCountDuty = $checkLeaveBalanceDuty->duty_leave - $checkStatusLevel1->total_days;

                        DB::table('employee_leaves_entitled')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->update(['duty_leave' => $leaveCountDuty]);
                    } elseif ($checkCurrentStatusLevel->leave_category == 17) {

                        $checkLeaveBalanceEarned = DB::table('employee_leaves_entitled')
                            ->select('*')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->first();

                        $leaveCountCompensatory = $checkLeaveBalanceEarned->compensatory_leave - $checkStatusLevel1->total_days;

                        DB::table('employee_leaves_entitled')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->update(['compensatory_leave' => $leaveCountCompensatory]);
                    }
                }
            }


            $check_authority = DB::select('select * from LEAVE_HIERARCHY where LEVEL_ID =' . $userId . ' and emp_id==' . $userId);

            if (!empty($check_authority)) {
                $check_authority = $check_authority[0];
                $level = intval($check_authority->level_no);

                if ($level != 1) {
                    $previous_level = "el.level" . ($level - 1);
                    $current_level = "el.level" . $level;


                    $hod_team_leaves_level = DB::table('employee_leaves as el')
                        ->join('hr_leaves as hl', 'el.leave_category', '=', 'hl.leave_id')
                        ->join('employees as e', 'el.emp_id', '=', 'e.emp_id')
                        ->join('emp_designation as ed', 'e.designation_id', '=', 'ed.designation_id')
                        ->join('departments as dept', 'e.department_id', '=', 'dept.department_id')
                        ->join('leave_hierarchy as lh', 'el.emp_id', '=', 'lh.emp_id')
                        ->select(
                            'el.id',
                            'el.leave_type',
                            'el.leave_category',
                            'el.emp_id',
                            'el.total_days',
                            'el.start_date',
                            'el.end_date',
                            'el.reason',
                            'el.status',
                            'el.created_at',
                            'el.department_id',
                            'el.level1',
                            'el.level1_remarks',
                            'el.level1_approval_date',
                            'el.level2',
                            'el.level2_remarks',
                            'el.level2_approval_date',
                            'el.level3',
                            'el.level3_remarks',
                            'el.level3_approval_date',
                            'el.level4',
                            'el.level4_remarks',
                            'el.level4_approval_date',
                            'el.level5',
                            'el.level5_remarks',
                            'el.level5_approval_date',
                            'el.level6',
                            'el.level6_remarks',
                            'el.level6_approval_date',
                            'el.level7',
                            'el.level7_remarks',
                            'el.level7_approval_date',
                            'el.level8',
                            'el.level8_remarks',
                            'el.level8_approval_date',
                            'el.level9',
                            'el.level9_remarks',
                            'el.level9_approval_date',
                            'el.level10',
                            'el.level10_remarks',
                            'el.level10_approval_date',
                            'hl.leave_id',
                            'hl.leave_name',
                            'e.emp_id',
                            'e.emp_name',
                            'e.designation_id',
                            'ed.designation_id',
                            'ed.designation',
                            'dept.department_name as department',
                            'dept.department_id',
                            'lh.emp_id',
                            'lh.level_id',
                            'lh.level_no'
                        )
                        ->where('lh.level_id', '=', $userId)
                        ->where($current_level, '=', "P")
                        ->where($previous_level, '=', "A")
                        ->get();

                    $record = '';
                    foreach ($hod_team_leaves_level as $key => $val) :
                        $record .= '<tr>
                                                <td>' . ++$key . '</td>
                                                <td>' . $val->id . '</td>
                                                <td>' . $val->emp_id . '</td>
                                                <td>' . $val->emp_name . '</td>
                                                <td>' . $val->designation . '</td>
                                                <td>' . $val->department . '</td>
                                                <td>' . date('d-M-Y', strtotime($val->start_date)) . '</td>
                                                <td>' . date('d-M-Y', strtotime($val->end_date)) . '</td>
                                                <td>' . $val->leave_type . '</td>
                                                <td>' . $val->total_days . '</td>
                                                <td>' . date('d-M-Y', strtotime($val->created_at)) . '</td>
                                                <td>' . $val->reason . '</td>

                                                <td><div class=" label label-table label-success">Approved</div></td>
                                                <td>' . $val->level1_remarks . '</td>
                                                <td><div class=" label label-table label-success">Approved</div></td>
                                                <td>' . $val->level2_remarks . '</td>
                                                <td><div class=" label label-table label-success">Approved</div></td>
                                                <td>' . $val->level3_remarks . '</td>
                                                <td><div class=" label label-table label-success">Approved</div></td>
                                                <td>' . $val->level4_remarks . '</td>
                                                <td><div class=" label label-table label-success">Approved</div></td>
                                                <td>' . $val->level5_remarks . '</td>
                                                <td><div class=" label label-table label-success">Approved</div></td>
                                                <td>' . $val->level6_remarks . '</td>
                                                <td>
                                                    <button data-toggle="modal" data-target="#responsive-modal" data-id="' . $val->id . '" class="btn waves-effect waves-light btn-success model_img img-responsive" onclick="approvalForm(' . $val->id . ');">Action</button>
                                                </td>

                                            </tr>';
                    endforeach;

                    return $record;
                }
            }
        } elseif ($checkStatusLevel1->level6 == "P") {
            $level_no = 6;
            $post['LEVEL6'] = $request->get('leaveStatus2');

            if ($request->get('leaveStatus2') == "R") {
                $post['STATUS'] = 'Reject';
            }

            $remarks = $request->get('leaveRemarks2');
            if ($remarks == null) {
                $post['LEVEL6_REMARKS'] = 'N/A';
            } else {
                $post['LEVEL6_REMARKS'] = $remarks;
            }
            $post['LEVEL6_APPROVAL_DATE'] = date('Y-m-d');

            $query = DB::table('employee_leaves')
                ->where('id', $post['id'])
                ->update($post);

            //To Check The Employee Final Hierarchy Level
            $check_leave_status = DB::table('employee_leaves')
                ->select('*')
                ->where('id', $post['id'])
                ->first();

            if ($level_no == $emp_hierarchy_level) {

                $checkCurrentStatusLevel = DB::table('employee_leaves')
                    ->select('emp_id', 'total_days', 'leave_category', 'level1', 'level2', 'level3', 'level4', 'level5', 'level6', 'level7', 'level8', 'level9', 'level10')
                    ->where('id', '=', $post['id'])
                    ->first();

                if ($checkCurrentStatusLevel->level6 == "R") {
                    DB::table('employee_leaves')
                        ->where('id', $post['id'])
                        ->update(['status' => 'Reject']);
                }

                if ($checkCurrentStatusLevel->level6 == "A") {

                    if ($check_leave_status->leave_category == 8) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,casual_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 6) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,earned_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 11) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,study_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 12) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,study_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 2) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,maternity_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 3) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,hajj_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 1) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,study_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 14) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,official_duty_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 17) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,compensatory_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    }

                    DB::table('employee_leaves')
                        ->where('id', $post['id'])
                        ->update(['status' => 'Approved']);

                    if ($checkCurrentStatusLevel->leave_category == 8) {

                        $checkLeaveBalanceCasual = DB::table('employee_leaves_entitled')
                            ->select('*')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->first();

                        $leaveCountCasual = $checkLeaveBalanceCasual->casual_leave - $checkStatusLevel1->total_days;

                        DB::table('employee_leaves_entitled')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->update(['casual_leave' => $leaveCountCasual]);
                    } elseif ($checkCurrentStatusLevel->leave_category == 6) {

                        $checkLeaveBalanceEarned = DB::table('employee_leaves_entitled')
                            ->select('*')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->first();

                        $leaveCountEarned = $checkLeaveBalanceEarned->earned_leave - $checkStatusLevel1->total_days;

                        DB::table('employee_leaves_entitled')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->update(['earned_leave' => $leaveCountEarned]);
                    } elseif ($checkCurrentStatusLevel->leave_category == 14) {

                        $checkLeaveBalanceDuty = DB::table('employee_leaves_entitled')
                            ->select('*')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->first();

                        $leaveCountDuty = $checkLeaveBalanceDuty->duty_leave - $checkStatusLevel1->total_days;

                        DB::table('employee_leaves_entitled')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->update(['duty_leave' => $leaveCountDuty]);
                    } elseif ($checkCurrentStatusLevel->leave_category == 17) {

                        $checkLeaveBalanceEarned = DB::table('employee_leaves_entitled')
                            ->select('*')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->first();

                        $leaveCountCompensatory = $checkLeaveBalanceEarned->compensatory_leave - $checkStatusLevel1->total_days;

                        DB::table('employee_leaves_entitled')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->update(['compensatory_leave' => $leaveCountCompensatory]);
                    }
                }
            }

            $check_authority = DB::select('select * from LEAVE_HIERARCHY where LEVEL_ID =' . $userId . ' and emp_id==' . $userId);

            if (!empty($check_authority)) {
                $check_authority = $check_authority[0];
                $level = intval($check_authority->level_no);

                if ($level != 1) {
                    $previous_level = "el.level" . ($level - 1);
                    $current_level = "el.level" . $level;


                    $hod_team_leaves_level = DB::table('employee_leaves as el')
                        ->join('hr_leaves as hl', 'el.leave_category', '=', 'hl.leave_id')
                        ->join('employees as e', 'el.emp_id', '=', 'e.emp_id')
                        ->join('emp_designation as ed', 'e.designation_id', '=', 'ed.designation_id')
                        ->join('departments as dept', 'e.department_id', '=', 'dept.department_id')
                        ->join('leave_hierarchy as lh', 'el.emp_id', '=', 'lh.emp_id')
                        ->select(
                            'el.id',
                            'el.leave_type',
                            'el.leave_category',
                            'el.emp_id',
                            'el.total_days',
                            'el.start_date',
                            'el.end_date',
                            'el.reason',
                            'el.status',
                            'el.created_at',
                            'el.department_id',
                            'el.level1',
                            'el.level1_remarks',
                            'el.level1_approval_date',
                            'el.level2',
                            'el.level2_remarks',
                            'el.level2_approval_date',
                            'el.level3',
                            'el.level3_remarks',
                            'el.level3_approval_date',
                            'el.level4',
                            'el.level4_remarks',
                            'el.level4_approval_date',
                            'el.level5',
                            'el.level5_remarks',
                            'el.level5_approval_date',
                            'el.level6',
                            'el.level6_remarks',
                            'el.level6_approval_date',
                            'el.level7',
                            'el.level7_remarks',
                            'el.level7_approval_date',
                            'el.level8',
                            'el.level8_remarks',
                            'el.level8_approval_date',
                            'el.level9',
                            'el.level9_remarks',
                            'el.level9_approval_date',
                            'el.level10',
                            'el.level10_remarks',
                            'el.level10_approval_date',
                            'hl.leave_id',
                            'hl.leave_name',
                            'e.emp_id',
                            'e.emp_name',
                            'e.designation_id',
                            'ed.designation_id',
                            'ed.designation',
                            'dept.department_name as department',
                            'dept.department_id',
                            'lh.emp_id',
                            'lh.level_id',
                            'lh.level_no'
                        )
                        ->where('lh.level_id', '=', $userId)
                        ->where($current_level, '=', "P")
                        ->where($previous_level, '=', "A")
                        ->get();

                    $record = '';
                    foreach ($hod_team_leaves_level as $key => $val) :
                        $record .= '<tr>
                                                <td>' . ++$key . '</td>
                                                <td>' . $val->id . '</td>
                                                <td>' . $val->emp_id . '</td>
                                                <td>' . $val->emp_name . '</td>
                                                <td>' . $val->designation . '</td>
                                                <td>' . $val->department . '</td>
                                                <td>' . date('d-M-Y', strtotime($val->start_date)) . '</td>
                                                <td>' . date('d-M-Y', strtotime($val->end_date)) . '</td>
                                                <td>' . $val->leave_type . '</td>
                                                <td>' . $val->total_days . '</td>
                                                <td>' . date('d-M-Y', strtotime($val->created_at)) . '</td>
                                                <td>' . $val->reason . '</td>

                                                <td><div class=" label label-table label-success">Approved</div></td>
                                                <td>' . $val->level1_remarks . '</td>
                                                <td><div class=" label label-table label-success">Approved</div></td>
                                                <td>' . $val->level2_remarks . '</td>
                                                <td><div class=" label label-table label-success">Approved</div></td>
                                                <td>' . $val->level3_remarks . '</td>
                                                <td><div class=" label label-table label-success">Approved</div></td>
                                                <td>' . $val->level4_remarks . '</td>
                                                <td><div class=" label label-table label-success">Approved</div></td>
                                                <td>' . $val->level5_remarks . '</td>
                                                <td><div class=" label label-table label-success">Approved</div></td>
                                                <td>' . $val->level6_remarks . '</td>
                                                <td>
                                                    <button data-toggle="modal" data-target="#responsive-modal" data-id="' . $val->id . '" class="btn waves-effect waves-light btn-success model_img img-responsive" onclick="approvalForm(' . $val->id . ');">Action</button>
                                                </td>

                                            </tr>';
                    endforeach;

                    return $record;
                }
            }
        } elseif ($checkStatusLevel1->level7 == "P") {
            $level_no = 7;
            $post['LEVEL7'] = $request->get('leaveStatus2');

            if ($request->get('leaveStatus2') == "R") {
                $post['STATUS'] = 'Reject';
            }

            $remarks = $request->get('leaveRemarks2');
            if ($remarks == null) {
                $post['LEVEL7_REMARKS'] = 'N/A';
            } else {
                $post['LEVEL7_REMARKS'] = $remarks;
            }
            $post['LEVEL7_APPROVAL_DATE'] = date('Y-m-d');

            $query = DB::table('employee_leaves')
                ->where('id', $post['id'])
                ->update($post);


            //To Check The Employee Final Hierarchy Level
            $check_leave_status = DB::table('employee_leaves')
                ->select('*')
                ->where('id', $post['id'])
                ->first();

            if ($level_no == $emp_hierarchy_level) {

                $checkCurrentStatusLevel = DB::table('employee_leaves')
                    ->select('emp_id', 'total_days', 'leave_category', 'level1', 'level2', 'level3', 'level4', 'level5', 'level6', 'level7', 'level8', 'level9', 'level10')
                    ->where('id', '=', $post['id'])
                    ->first();

                if ($checkCurrentStatusLevel->level7 == "R") {
                    DB::table('employee_leaves')
                        ->where('id', $post['id'])
                        ->update(['status' => 'Reject']);
                }

                if ($checkCurrentStatusLevel->level7 == "A") {

                    if ($check_leave_status->leave_category == 8) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,casual_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 6) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,earned_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 11) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,study_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 12) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,study_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 2) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,maternity_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 3) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,hajj_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 1) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,study_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 14) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,official_duty_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 17) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,compensatory_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    }

                    DB::table('employee_leaves')
                        ->where('id', $post['id'])
                        ->update(['status' => 'Approved']);

                    if ($checkCurrentStatusLevel->leave_category == 8) {

                        $checkLeaveBalanceCasual = DB::table('employee_leaves_entitled')
                            ->select('*')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->first();

                        $leaveCountCasual = $checkLeaveBalanceCasual->casual_leave - $checkStatusLevel1->total_days;

                        DB::table('employee_leaves_entitled')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->update(['casual_leave' => $leaveCountCasual]);
                    } elseif ($checkCurrentStatusLevel->leave_category == 6) {

                        $checkLeaveBalanceEarned = DB::table('employee_leaves_entitled')
                            ->select('*')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->first();

                        $leaveCountEarned = $checkLeaveBalanceEarned->earned_leave - $checkStatusLevel1->total_days;

                        DB::table('employee_leaves_entitled')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->update(['earned_leave' => $leaveCountEarned]);
                    } elseif ($checkCurrentStatusLevel->leave_category == 14) {

                        $checkLeaveBalanceDuty = DB::table('employee_leaves_entitled')
                            ->select('*')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->first();

                        $leaveCountDuty = $checkLeaveBalanceDuty->duty_leave - $checkStatusLevel1->total_days;

                        DB::table('employee_leaves_entitled')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->update(['duty_leave' => $leaveCountDuty]);
                    } elseif ($checkCurrentStatusLevel->leave_category == 17) {

                        $checkLeaveBalanceEarned = DB::table('employee_leaves_entitled')
                            ->select('*')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->first();

                        $leaveCountCompensatory = $checkLeaveBalanceEarned->compensatory_leave - $checkStatusLevel1->total_days;

                        DB::table('employee_leaves_entitled')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->update(['compensatory_leave' => $leaveCountCompensatory]);
                    }
                }
            }


            $check_authority = DB::select('select * from LEAVE_HIERARCHY where LEVEL_ID =' . $userId . ' and emp_id==' . $userId);

            if (!empty($check_authority)) {
                $check_authority = $check_authority[0];
                $level = intval($check_authority->level_no);

                if ($level != 1) {
                    $previous_level = "el.level" . ($level - 1);
                    $current_level = "el.level" . $level;


                    $hod_team_leaves_level = DB::table('employee_leaves as el')
                        ->join('hr_leaves as hl', 'el.leave_category', '=', 'hl.leave_id')
                        ->join('employees as e', 'el.emp_id', '=', 'e.emp_id')
                        ->join('emp_designation as ed', 'e.designation_id', '=', 'ed.designation_id')
                        ->join('departments as dept', 'e.department_id', '=', 'dept.department_id')
                        ->join('leave_hierarchy as lh', 'el.emp_id', '=', 'lh.emp_id')
                        ->select(
                            'el.id',
                            'el.leave_type',
                            'el.leave_category',
                            'el.emp_id',
                            'el.total_days',
                            'el.start_date',
                            'el.end_date',
                            'el.reason',
                            'el.status',
                            'el.created_at',
                            'el.department_id',
                            'el.level1',
                            'el.level1_remarks',
                            'el.level1_approval_date',
                            'el.level2',
                            'el.level2_remarks',
                            'el.level2_approval_date',
                            'el.level3',
                            'el.level3_remarks',
                            'el.level3_approval_date',
                            'el.level4',
                            'el.level4_remarks',
                            'el.level4_approval_date',
                            'el.level5',
                            'el.level5_remarks',
                            'el.level5_approval_date',
                            'el.level6',
                            'el.level6_remarks',
                            'el.level6_approval_date',
                            'el.level7',
                            'el.level7_remarks',
                            'el.level7_approval_date',
                            'el.level8',
                            'el.level8_remarks',
                            'el.level8_approval_date',
                            'el.level9',
                            'el.level9_remarks',
                            'el.level9_approval_date',
                            'el.level10',
                            'el.level10_remarks',
                            'el.level10_approval_date',
                            'hl.leave_id',
                            'hl.leave_name',
                            'e.emp_id',
                            'e.emp_name',
                            'e.designation_id',
                            'ed.designation_id',
                            'ed.designation',
                            'dept.department_name as department',
                            'dept.department_id',
                            'lh.emp_id',
                            'lh.level_id',
                            'lh.level_no'
                        )
                        ->where('lh.level_id', '=', $userId)
                        ->where($current_level, '=', "P")
                        ->where($previous_level, '=', "A")
                        ->get();

                    $record = '';
                    foreach ($hod_team_leaves_level as $key => $val) :
                        $record .= '<tr>
                                                <td>' . ++$key . '</td>
                                                <td>' . $val->id . '</td>
                                                <td>' . $val->emp_id . '</td>
                                                <td>' . $val->emp_name . '</td>
                                                <td>' . $val->designation . '</td>
                                                <td>' . $val->department . '</td>
                                                <td>' . date('d-M-Y', strtotime($val->start_date)) . '</td>
                                                <td>' . date('d-M-Y', strtotime($val->end_date)) . '</td>
                                                <td>' . $val->leave_type . '</td>
                                                <td>' . $val->total_days . '</td>
                                                <td>' . date('d-M-Y', strtotime($val->created_at)) . '</td>
                                                <td>' . $val->reason . '</td>

                                                <td><div class=" label label-table label-success">Approved</div></td>
                                                <td>' . $val->level1_remarks . '</td>
                                                <td><div class=" label label-table label-success">Approved</div></td>
                                                <td>' . $val->level2_remarks . '</td>
                                                <td><div class=" label label-table label-success">Approved</div></td>
                                                <td>' . $val->level3_remarks . '</td>
                                                <td><div class=" label label-table label-success">Approved</div></td>
                                                <td>' . $val->level4_remarks . '</td>
                                                <td><div class=" label label-table label-success">Approved</div></td>
                                                <td>' . $val->level5_remarks . '</td>
                                                <td><div class=" label label-table label-success">Approved</div></td>
                                                <td>' . $val->level6_remarks . '</td>
                                                <td>
                                                    <button data-toggle="modal" data-target="#responsive-modal" data-id="' . $val->id . '" class="btn waves-effect waves-light btn-success model_img img-responsive" onclick="approvalForm(' . $val->id . ');">Action</button>
                                                </td>

                                            </tr>';
                    endforeach;

                    return $record;
                }
            }
        } elseif ($checkStatusLevel1->level8 == "P") {
            $level_no = 8;
            $post['LEVEL8'] = $request->get('leaveStatus2');

            if ($request->get('leaveStatus2') == "R") {
                $post['STATUS'] = 'Reject';
            }

            $remarks = $request->get('leaveRemarks2');
            if ($remarks == null) {
                $post['LEVEL8_REMARKS'] = 'N/A';
            } else {
                $post['LEVEL8_REMARKS'] = $remarks;
            }
            $post['LEVEL8_APPROVAL_DATE'] = date('Y-m-d');

            $query = DB::table('employee_leaves')
                ->where('id', $post['id'])
                ->update($post);


            //To Check The Employee Final Hierarchy Level
            $check_leave_status = DB::table('employee_leaves')
                ->select('*')
                ->where('id', $post['id'])
                ->first();

            if ($level_no == $emp_hierarchy_level) {

                $checkCurrentStatusLevel = DB::table('employee_leaves')
                    ->select('emp_id', 'total_days', 'leave_category', 'level1', 'level2', 'level3', 'level4', 'level5', 'level6', 'level7', 'level8', 'level9', 'level10')
                    ->where('id', '=', $post['id'])
                    ->first();

                if ($checkCurrentStatusLevel->level8 == "R") {
                    DB::table('employee_leaves')
                        ->where('id', $post['id'])
                        ->update(['status' => 'Reject']);
                }

                if ($checkCurrentStatusLevel->level8 == "A") {

                    if ($check_leave_status->leave_category == 8) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,casual_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 6) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,earned_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 11) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,study_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 12) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,study_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 2) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,maternity_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 3) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,hajj_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 1) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,study_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 14) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,official_duty_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 17) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,compensatory_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    }

                    DB::table('employee_leaves')
                        ->where('id', $post['id'])
                        ->update(['status' => 'Approved']);

                    if ($checkCurrentStatusLevel->leave_category == 8) {

                        $checkLeaveBalanceCasual = DB::table('employee_leaves_entitled')
                            ->select('*')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->first();

                        $leaveCountCasual = $checkLeaveBalanceCasual->casual_leave - $checkStatusLevel1->total_days;

                        DB::table('employee_leaves_entitled')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->update(['casual_leave' => $leaveCountCasual]);
                    } elseif ($checkCurrentStatusLevel->leave_category == 6) {

                        $checkLeaveBalanceEarned = DB::table('employee_leaves_entitled')
                            ->select('*')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->first();

                        $leaveCountEarned = $checkLeaveBalanceEarned->earned_leave - $checkStatusLevel1->total_days;

                        DB::table('employee_leaves_entitled')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->update(['earned_leave' => $leaveCountEarned]);
                    } elseif ($checkCurrentStatusLevel->leave_category == 14) {

                        $checkLeaveBalanceDuty = DB::table('employee_leaves_entitled')
                            ->select('*')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->first();

                        $leaveCountDuty = $checkLeaveBalanceDuty->duty_leave - $checkStatusLevel1->total_days;

                        DB::table('employee_leaves_entitled')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->update(['duty_leave' => $leaveCountDuty]);
                    } elseif ($checkCurrentStatusLevel->leave_category == 17) {

                        $checkLeaveBalanceEarned = DB::table('employee_leaves_entitled')
                            ->select('*')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->first();

                        $leaveCountCompensatory = $checkLeaveBalanceEarned->compensatory_leave - $checkStatusLevel1->total_days;

                        DB::table('employee_leaves_entitled')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->update(['compensatory_leave' => $leaveCountCompensatory]);
                    }
                }
            }


            $check_authority = DB::select('select * from LEAVE_HIERARCHY where LEVEL_ID =' . $userId . ' and emp_id==' . $userId);

            if (!empty($check_authority)) {
                $check_authority = $check_authority[0];
                $level = intval($check_authority->level_no);

                if ($level != 1) {
                    $previous_level = "el.level" . ($level - 1);
                    $current_level = "el.level" . $level;


                    $hod_team_leaves_level = DB::table('employee_leaves as el')
                        ->join('hr_leaves as hl', 'el.leave_category', '=', 'hl.leave_id')
                        ->join('employees as e', 'el.emp_id', '=', 'e.emp_id')
                        ->join('emp_designation as ed', 'e.designation_id', '=', 'ed.designation_id')
                        ->join('departments as dept', 'e.department_id', '=', 'dept.department_id')
                        ->join('leave_hierarchy as lh', 'el.emp_id', '=', 'lh.emp_id')
                        ->select(
                            'el.id',
                            'el.leave_type',
                            'el.leave_category',
                            'el.emp_id',
                            'el.total_days',
                            'el.start_date',
                            'el.end_date',
                            'el.reason',
                            'el.status',
                            'el.created_at',
                            'el.department_id',
                            'el.level1',
                            'el.level1_remarks',
                            'el.level1_approval_date',
                            'el.level2',
                            'el.level2_remarks',
                            'el.level2_approval_date',
                            'el.level3',
                            'el.level3_remarks',
                            'el.level3_approval_date',
                            'el.level4',
                            'el.level4_remarks',
                            'el.level4_approval_date',
                            'el.level5',
                            'el.level5_remarks',
                            'el.level5_approval_date',
                            'el.level6',
                            'el.level6_remarks',
                            'el.level6_approval_date',
                            'el.level7',
                            'el.level7_remarks',
                            'el.level7_approval_date',
                            'el.level8',
                            'el.level8_remarks',
                            'el.level8_approval_date',
                            'el.level9',
                            'el.level9_remarks',
                            'el.level9_approval_date',
                            'el.level10',
                            'el.level10_remarks',
                            'el.level10_approval_date',
                            'hl.leave_id',
                            'hl.leave_name',
                            'e.emp_id',
                            'e.emp_name',
                            'e.designation_id',
                            'ed.designation_id',
                            'ed.designation',
                            'dept.department_name as department',
                            'dept.department_id',
                            'lh.emp_id',
                            'lh.level_id',
                            'lh.level_no'
                        )
                        ->where('lh.level_id', '=', $userId)
                        ->where($current_level, '=', "P")
                        ->where($previous_level, '=', "A")
                        ->get();

                    $record = '';
                    foreach ($hod_team_leaves_level as $key => $val) :
                        $record .= '<tr>
                                                <td>' . ++$key . '</td>
                                                <td>' . $val->id . '</td>
                                                <td>' . $val->emp_id . '</td>
                                                <td>' . $val->emp_name . '</td>
                                                <td>' . $val->designation . '</td>
                                                <td>' . $val->department . '</td>
                                                <td>' . date('d-M-Y', strtotime($val->start_date)) . '</td>
                                                <td>' . date('d-M-Y', strtotime($val->end_date)) . '</td>
                                                <td>' . $val->leave_type . '</td>
                                                <td>' . $val->total_days . '</td>
                                                <td>' . date('d-M-Y', strtotime($val->created_at)) . '</td>
                                                <td>' . $val->reason . '</td>

                                                <td><div class=" label label-table label-success">Approved</div></td>
                                                <td>' . $val->level1_remarks . '</td>
                                                <td><div class=" label label-table label-success">Approved</div></td>
                                                <td>' . $val->level2_remarks . '</td>
                                                <td><div class=" label label-table label-success">Approved</div></td>
                                                <td>' . $val->level3_remarks . '</td>
                                                <td><div class=" label label-table label-success">Approved</div></td>
                                                <td>' . $val->level4_remarks . '</td>
                                                <td><div class=" label label-table label-success">Approved</div></td>
                                                <td>' . $val->level5_remarks . '</td>
                                                <td><div class=" label label-table label-success">Approved</div></td>
                                                <td>' . $val->level6_remarks . '</td>
                                                <td>
                                                    <button data-toggle="modal" data-target="#responsive-modal" data-id="' . $val->id . '" class="btn waves-effect waves-light btn-success model_img img-responsive" onclick="approvalForm(' . $val->id . ');">Action</button>
                                                </td>

                                            </tr>';
                    endforeach;

                    return $record;
                }
            }
        } elseif ($checkStatusLevel1->level9 == "P") {
            $level_no = 9;
            $post['LEVEL9'] = $request->get('leaveStatus2');

            if ($request->get('leaveStatus2') == "R") {
                $post['STATUS'] = 'Reject';
            }

            $remarks = $request->get('leaveRemarks2');
            if ($remarks == null) {
                $post['LEVEL9_REMARKS'] = 'N/A';
            } else {
                $post['LEVEL9_REMARKS'] = $remarks;
            }
            $post['LEVEL9_APPROVAL_DATE'] = date('Y-m-d');

            $query = DB::table('employee_leaves')
                ->where('id', $post['id'])
                ->update($post);


            //To Check The Employee Final Hierarchy Level
            $check_leave_status = DB::table('employee_leaves')
                ->select('*')
                ->where('id', $post['id'])
                ->first();

            if ($level_no == $emp_hierarchy_level) {

                $checkCurrentStatusLevel = DB::table('employee_leaves')
                    ->select('emp_id', 'total_days', 'leave_category', 'level1', 'level2', 'level3', 'level4', 'level5', 'level6', 'level7', 'level8', 'level9', 'level10')
                    ->where('id', '=', $post['id'])
                    ->first();

                if ($checkCurrentStatusLevel->level9 == "R") {
                    DB::table('employee_leaves')
                        ->where('id', $post['id'])
                        ->update(['status' => 'Reject']);
                }

                if ($checkCurrentStatusLevel->level9 == "A") {

                    if ($check_leave_status->leave_category == 8) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,casual_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 6) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,earned_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 11) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,study_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 12) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,study_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 2) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,maternity_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 3) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,hajj_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 1) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,study_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 14) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,official_duty_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 17) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,compensatory_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    }

                    DB::table('employee_leaves')
                        ->where('id', $post['id'])
                        ->update(['status' => 'Approved']);

                    if ($checkCurrentStatusLevel->leave_category == 8) {

                        $checkLeaveBalanceCasual = DB::table('employee_leaves_entitled')
                            ->select('*')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->first();

                        $leaveCountCasual = $checkLeaveBalanceCasual->casual_leave - $checkStatusLevel1->total_days;

                        DB::table('employee_leaves_entitled')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->update(['casual_leave' => $leaveCountCasual]);
                    } elseif ($checkCurrentStatusLevel->leave_category == 6) {

                        $checkLeaveBalanceEarned = DB::table('employee_leaves_entitled')
                            ->select('*')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->first();

                        $leaveCountEarned = $checkLeaveBalanceEarned->earned_leave - $checkStatusLevel1->total_days;

                        DB::table('employee_leaves_entitled')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->update(['earned_leave' => $leaveCountEarned]);
                    } elseif ($checkCurrentStatusLevel->leave_category == 14) {

                        $checkLeaveBalanceDuty = DB::table('employee_leaves_entitled')
                            ->select('*')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->first();

                        $leaveCountDuty = $checkLeaveBalanceDuty->duty_leave - $checkStatusLevel1->total_days;

                        DB::table('employee_leaves_entitled')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->update(['duty_leave' => $leaveCountDuty]);
                    } elseif ($checkCurrentStatusLevel->leave_category == 17) {

                        $checkLeaveBalanceEarned = DB::table('employee_leaves_entitled')
                            ->select('*')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->first();

                        $leaveCountCompensatory = $checkLeaveBalanceEarned->compensatory_leave - $checkStatusLevel1->total_days;

                        DB::table('employee_leaves_entitled')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->update(['compensatory_leave' => $leaveCountCompensatory]);
                    }
                }
            }


            $check_authority = DB::select('select * from LEAVE_HIERARCHY where LEVEL_ID =' . $userId . ' and emp_id==' . $userId);

            if (!empty($check_authority)) {
                $check_authority = $check_authority[0];
                $level = intval($check_authority->level_no);

                if ($level != 1) {
                    $previous_level = "el.level" . ($level - 1);
                    $current_level = "el.level" . $level;


                    $hod_team_leaves_level = DB::table('employee_leaves as el')
                        ->join('hr_leaves as hl', 'el.leave_category', '=', 'hl.leave_id')
                        ->join('employees as e', 'el.emp_id', '=', 'e.emp_id')
                        ->join('emp_designation as ed', 'e.designation_id', '=', 'ed.designation_id')
                        ->join('departments as dept', 'e.department_id', '=', 'dept.department_id')
                        ->join('leave_hierarchy as lh', 'el.emp_id', '=', 'lh.emp_id')
                        ->select(
                            'el.id',
                            'el.leave_type',
                            'el.leave_category',
                            'el.emp_id',
                            'el.total_days',
                            'el.start_date',
                            'el.end_date',
                            'el.reason',
                            'el.status',
                            'el.created_at',
                            'el.department_id',
                            'el.level1',
                            'el.level1_remarks',
                            'el.level1_approval_date',
                            'el.level2',
                            'el.level2_remarks',
                            'el.level2_approval_date',
                            'el.level3',
                            'el.level3_remarks',
                            'el.level3_approval_date',
                            'el.level4',
                            'el.level4_remarks',
                            'el.level4_approval_date',
                            'el.level5',
                            'el.level5_remarks',
                            'el.level5_approval_date',
                            'el.level6',
                            'el.level6_remarks',
                            'el.level6_approval_date',
                            'el.level7',
                            'el.level7_remarks',
                            'el.level7_approval_date',
                            'el.level8',
                            'el.level8_remarks',
                            'el.level8_approval_date',
                            'el.level9',
                            'el.level9_remarks',
                            'el.level9_approval_date',
                            'el.level10',
                            'el.level10_remarks',
                            'el.level10_approval_date',
                            'hl.leave_id',
                            'hl.leave_name',
                            'e.emp_id',
                            'e.emp_name',
                            'e.designation_id',
                            'ed.designation_id',
                            'ed.designation',
                            'dept.department_name as department',
                            'dept.department_id',
                            'lh.emp_id',
                            'lh.level_id',
                            'lh.level_no'
                        )
                        ->where('lh.level_id', '=', $userId)
                        ->where($current_level, '=', "P")
                        ->where($previous_level, '=', "A")
                        ->get();

                    $record = '';
                    foreach ($hod_team_leaves_level as $key => $val) :
                        $record .= '<tr>
                                                <td>' . ++$key . '</td>
                                                <td>' . $val->id . '</td>
                                                <td>' . $val->emp_id . '</td>
                                                <td>' . $val->emp_name . '</td>
                                                <td>' . $val->designation . '</td>
                                                <td>' . $val->department . '</td>
                                                <td>' . date('d-M-Y', strtotime($val->start_date)) . '</td>
                                                <td>' . date('d-M-Y', strtotime($val->end_date)) . '</td>
                                                <td>' . $val->leave_type . '</td>
                                                <td>' . $val->total_days . '</td>
                                                <td>' . date('d-M-Y', strtotime($val->created_at)) . '</td>
                                                <td>' . $val->reason . '</td>

                                                <td><div class=" label label-table label-success">Approved</div></td>
                                                <td>' . $val->level1_remarks . '</td>
                                                <td><div class=" label label-table label-success">Approved</div></td>
                                                <td>' . $val->level2_remarks . '</td>
                                                <td><div class=" label label-table label-success">Approved</div></td>
                                                <td>' . $val->level3_remarks . '</td>
                                                <td><div class=" label label-table label-success">Approved</div></td>
                                                <td>' . $val->level4_remarks . '</td>
                                                <td><div class=" label label-table label-success">Approved</div></td>
                                                <td>' . $val->level5_remarks . '</td>
                                                <td><div class=" label label-table label-success">Approved</div></td>
                                                <td>' . $val->level6_remarks . '</td>
                                                <td>
                                                    <button data-toggle="modal" data-target="#responsive-modal" data-id="' . $val->id . '" class="btn waves-effect waves-light btn-success model_img img-responsive" onclick="approvalForm(' . $val->id . ');">Action</button>
                                                </td>

                                            </tr>';
                    endforeach;

                    return $record;
                }
            }
        } elseif ($checkStatusLevel1->level10 == "P") {
            $level_no = 10;
            $post['LEVEL10'] = $request->get('leaveStatus2');

            if ($request->get('leaveStatus2') == "R") {
                $post['STATUS'] = 'Reject';
            }

            $remarks = $request->get('leaveRemarks2');
            if ($remarks == null) {
                $post['LEVEL10_REMARKS'] = 'N/A';
            } else {
                $post['LEVEL10_REMARKS'] = $remarks;
            }
            $post['LEVEL10_APPROVAL_DATE'] = date('Y-m-d');

            $query = DB::table('employee_leaves')
                ->where('id', $post['id'])
                ->update($post);


            //To Check The Employee Final Hierarchy Level
            $check_leave_status = DB::table('employee_leaves')
                ->select('*')
                ->where('id', $post['id'])
                ->first();

            //update employee leave status after HR approval

            if ($level_no == $emp_hierarchy_level) {

                $checkCurrentStatusLevel = DB::table('employee_leaves')
                    ->select('emp_id', 'total_days', 'leave_category', 'level1', 'level2', 'level3', 'level4', 'level5', 'level6', 'level7', 'level8', 'level9', 'level10')
                    ->where('id', '=', $post['id'])
                    ->first();

                if ($checkCurrentStatusLevel->level10 == "R") {
                    DB::table('employee_leaves')
                        ->where('id', $post['id'])
                        ->update(['status' => 'Reject']);
                }

                if ($checkCurrentStatusLevel->level10 == "A") {

                    if ($check_leave_status->leave_category == 8) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,casual_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 6) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,earned_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 11) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,study_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 12) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,study_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 2) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,maternity_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 3) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,hajj_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 1) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,study_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 14) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,official_duty_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    } elseif ($check_leave_status->leave_category == 17) {
                        DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,compensatory_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                    }

                    DB::table('employee_leaves')
                        ->where('id', $post['id'])
                        ->update(['status' => 'Approved']);

                    if ($checkCurrentStatusLevel->leave_category == 8) {

                        $checkLeaveBalanceCasual = DB::table('employee_leaves_entitled')
                            ->select('*')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->first();

                        $leaveCountCasual = $checkLeaveBalanceCasual->casual_leave - $checkStatusLevel1->total_days;

                        DB::table('employee_leaves_entitled')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->update(['casual_leave' => $leaveCountCasual]);
                    } elseif ($checkCurrentStatusLevel->leave_category == 6) {

                        $checkLeaveBalanceEarned = DB::table('employee_leaves_entitled')
                            ->select('*')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->first();

                        $leaveCountEarned = $checkLeaveBalanceEarned->earned_leave - $checkStatusLevel1->total_days;

                        DB::table('employee_leaves_entitled')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->update(['earned_leave' => $leaveCountEarned]);
                    } elseif ($checkCurrentStatusLevel->leave_category == 14) {

                        $checkLeaveBalanceDuty = DB::table('employee_leaves_entitled')
                            ->select('*')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->first();

                        $leaveCountDuty = $checkLeaveBalanceDuty->duty_leave - $checkStatusLevel1->total_days;

                        DB::table('employee_leaves_entitled')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->update(['duty_leave' => $leaveCountDuty]);
                    } elseif ($checkCurrentStatusLevel->leave_category == 17) {

                        $checkLeaveBalanceEarned = DB::table('employee_leaves_entitled')
                            ->select('*')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->first();

                        $leaveCountCompensatory = $checkLeaveBalanceEarned->compensatory_leave - $checkStatusLevel1->total_days;

                        DB::table('employee_leaves_entitled')
                            ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                            ->update(['compensatory_leave' => $leaveCountCompensatory]);
                    }
                }
            }


            $check_authority = DB::select('select * from LEAVE_HIERARCHY where LEVEL_ID =' . $userId . ' and emp_id==' . $userId);

            if (!empty($check_authority)) {
                $check_authority = $check_authority[0];
                $level = intval($check_authority->level_no);

                if ($level != 1) {
                    $previous_level = "el.level" . ($level - 1);
                    $current_level = "el.level" . $level;


                    $hod_team_leaves_level = DB::table('employee_leaves as el')
                        ->join('hr_leaves as hl', 'el.leave_category', '=', 'hl.leave_id')
                        ->join('employees as e', 'el.emp_id', '=', 'e.emp_id')
                        ->join('emp_designation as ed', 'e.designation_id', '=', 'ed.designation_id')
                        ->join('departments as dept', 'e.department_id', '=', 'dept.department_id')
                        ->join('leave_hierarchy as lh', 'el.emp_id', '=', 'lh.emp_id')
                        ->select(
                            'el.id',
                            'el.leave_type',
                            'el.leave_category',
                            'el.emp_id',
                            'el.total_days',
                            'el.start_date',
                            'el.end_date',
                            'el.reason',
                            'el.status',
                            'el.created_at',
                            'el.department_id',
                            'el.level1',
                            'el.level1_remarks',
                            'el.level1_approval_date',
                            'el.level2',
                            'el.level2_remarks',
                            'el.level2_approval_date',
                            'el.level3',
                            'el.level3_remarks',
                            'el.level3_approval_date',
                            'el.level4',
                            'el.level4_remarks',
                            'el.level4_approval_date',
                            'el.level5',
                            'el.level5_remarks',
                            'el.level5_approval_date',
                            'el.level6',
                            'el.level6_remarks',
                            'el.level6_approval_date',
                            'el.level7',
                            'el.level7_remarks',
                            'el.level7_approval_date',
                            'el.level8',
                            'el.level8_remarks',
                            'el.level8_approval_date',
                            'el.level9',
                            'el.level9_remarks',
                            'el.level9_approval_date',
                            'el.level10',
                            'el.level10_remarks',
                            'el.level10_approval_date',
                            'hl.leave_id',
                            'hl.leave_name',
                            'e.emp_id',
                            'e.emp_name',
                            'e.designation_id',
                            'ed.designation_id',
                            'ed.designation',
                            'dept.department_name as department',
                            'dept.department_id',
                            'lh.emp_id',
                            'lh.level_id',
                            'lh.level_no'
                        )
                        ->where('lh.level_id', '=', $userId)
                        ->where($current_level, '=', "P")
                        ->where($previous_level, '=', "A")
                        ->get();

                    $record = '';
                    foreach ($hod_team_leaves_level as $key => $val) :
                        $record .= '<tr>
                                                <td>' . ++$key . '</td>
                                                <td>' . $val->id . '</td>
                                                <td>' . $val->emp_id . '</td>
                                                <td>' . $val->emp_name . '</td>
                                                <td>' . $val->designation . '</td>
                                                <td>' . $val->department . '</td>
                                                <td>' . date('d-M-Y', strtotime($val->start_date)) . '</td>
                                                <td>' . date('d-M-Y', strtotime($val->end_date)) . '</td>
                                                <td>' . $val->leave_type . '</td>
                                                <td>' . $val->total_days . '</td>
                                                <td>' . date('d-M-Y', strtotime($val->created_at)) . '</td>
                                                <td>' . $val->reason . '</td>

                                                <td><div class=" label label-table label-success">Approved</div></td>
                                                <td>' . $val->level1_remarks . '</td>
                                                <td><div class=" label label-table label-success">Approved</div></td>
                                                <td>' . $val->level2_remarks . '</td>
                                                <td><div class=" label label-table label-success">Approved</div></td>
                                                <td>' . $val->level3_remarks . '</td>
                                                <td><div class=" label label-table label-success">Approved</div></td>
                                                <td>' . $val->level4_remarks . '</td>
                                                <td><div class=" label label-table label-success">Approved</div></td>
                                                <td>' . $val->level5_remarks . '</td>
                                                <td><div class=" label label-table label-success">Approved</div></td>
                                                <td>' . $val->level6_remarks . '</td>
                                                <td>
                                                    <button data-toggle="modal" data-target="#responsive-modal" data-id="' . $val->id . '" class="btn waves-effect waves-light btn-success model_img img-responsive" onclick="approvalForm(' . $val->id . ');">Action</button>
                                                </td>

                                            </tr>';
                    endforeach;

                    return $record;
                }
            }
        }
    }


    public function hodTeamApprovedLeaveList(Request $request)
    {

        $userprofile = $request->session()->get('userinfo');
        $emp_id = $userprofile->emp_id;

        //$check_authority = DB::select('select * from LEAVE_HIERARCHY where LEVEL_ID =' . $emp_id .' and emp_id!='. $emp_id );
        $check_authority = DB::table('leave_hierarchy as lh')
            ->join('employee_leaves as el', 'el.emp_id', '=', 'lh.emp_id')
            ->select('lh.emp_id', 'lh.level_id', 'lh.level_no', 'el.emp_id', 'el.id')
            ->where('lh.level_id', '=', $emp_id)
            ->where('lh.emp_id', '!=', $emp_id)
            ->orderByDesc('el.id')
            ->get();

        if (!empty($check_authority)) {

            $hod_team_leaves_level = collect([]);
            $status = "A";
            for ($level_no = 1; $level_no <= 5; $level_no++) {

                $hod_team_leaves_level = $hod_team_leaves_level->merge($this->getPendingLeavesToHod($emp_id, $level_no, $status)); // Contains foo and bar.
            }


            //$hod_team_leaves_level = $hod_team_leaves_level->unique();
            return view('hod_pages.hod_leave_approval.hod_approved_leave_list')->with('hod_team_leaves', $hod_team_leaves_level);
        } else {
            return view('error_page.error_404');
        }
    }

    public function hodTeamRejectedLeaveList(Request $request)
    {

        $userprofile = $request->session()->get('userinfo');
        $emp_id = $userprofile->emp_id;

        //$check_authority = DB::select('select * from LEAVE_HIERARCHY where LEVEL_ID =' . $emp_id .' and emp_id!='. $emp_id );
        $check_authority = DB::table('leave_hierarchy as lh')
            ->join('employee_leaves as el', 'el.emp_id', '=', 'lh.emp_id')
            ->select('lh.emp_id', 'lh.level_id', 'lh.level_no', 'el.emp_id', 'el.id')
            ->where('lh.level_id', '=', $emp_id)
            ->where('lh.emp_id', '!=', $emp_id)
            ->orderByDesc('el.id')
            ->get();

        if (!empty($check_authority)) {

            $hod_team_leaves_level = collect([]);
            $status = "R";
            for ($level_no = 1; $level_no <= 5; $level_no++) {

                $hod_team_leaves_level = $hod_team_leaves_level->merge($this->getPendingLeavesToHod($emp_id, $level_no, $status)); // Contains foo and bar.
            }


            //$hod_team_leaves_level = $hod_team_leaves_level->unique();
            return view('hod_pages.hod_leave_approval.hod_rejected_leave_list')->with('hod_team_leaves', $hod_team_leaves_level);
        } else {
            return view('error_page.error_404');
        }
    }


    public function hodAllEmpLeaveslisting(Request $request)
    {
        /*$userprofile = $request->session()->get('userinfo');
        $emp_id = $userprofile->emp_id;*/

        $emp = DB::table('employees')->select('*')->where('emp_status', 'Active')->get();

        $emp_id = $request->input('emp_id');

        if ($emp_id != null) {

            $query = 'select "EL"."ID", "EL"."LEAVE_TYPE", "EL"."LEAVE_CATEGORY", "EL"."EMP_ID", "EL"."TOTAL_DAYS", "EL"."START_DATE", "EL"."END_DATE", "EL"."REASON", "EL"."STATUS", "EL"."CREATED_AT",
"EL"."DEPARTMENT_ID", "EL"."LEVEL1", "EL"."LEVEL1_REMARKS", "EL"."LEVEL1_APPROVAL_DATE", "EL"."LEVEL2", "EL"."LEVEL2_REMARKS", "EL"."LEVEL2_APPROVAL_DATE", "EL"."LEVEL3",
"EL"."LEVEL3_REMARKS", "EL"."LEVEL3_APPROVAL_DATE", "EL"."LEVEL4", "EL"."LEVEL4_REMARKS", "EL"."LEVEL4_APPROVAL_DATE", "EL"."LEVEL5", "EL"."LEVEL5_REMARKS", "EL"."LEVEL5_APPROVAL_DATE",
"EL"."LEVEL6", "EL"."LEVEL6_REMARKS", "EL"."LEVEL6_APPROVAL_DATE", "EL"."LEVEL7", "EL"."LEVEL7_REMARKS", "EL"."LEVEL7_APPROVAL_DATE", "EL"."LEVEL8", "EL"."LEVEL8_REMARKS",
"EL"."LEVEL8_APPROVAL_DATE", "EL"."LEVEL9", "EL"."LEVEL9_REMARKS", "EL"."LEVEL9_APPROVAL_DATE", "EL"."LEVEL10", "EL"."LEVEL10_REMARKS", "EL"."LEVEL10_APPROVAL_DATE", "EL"."OD_FILES",
"HL"."LEAVE_ID", "HL"."LEAVE_NAME", "E"."EMP_ID", "E"."EMP_NAME", "E"."DESIGNATION_ID", "ED"."DESIGNATION_ID", "ED"."DESIGNATION", "DEPT"."DEPARTMENT_NAME" as "DEPARTMENT",
"DEPT"."DEPARTMENT_ID" from "EMPLOYEE_LEAVES" el
inner join "HR_LEAVES" hl on "EL"."LEAVE_CATEGORY" = "HL"."LEAVE_ID"
inner join "EMPLOYEES" e on "EL"."EMP_ID" = "E"."EMP_ID"
inner join "EMP_DESIGNATION" ed on "E"."DESIGNATION_ID" = "ED"."DESIGNATION_ID"
inner join "DEPARTMENTS" dept on "E"."DEPARTMENT_ID" = "DEPT"."DEPARTMENT_ID"
WHERE el.emp_id = ' . $emp_id . ' ';
            $hod_all_leaves_level = DB::select($query);

            return view('hod_pages.hod_leave_approval.hod_all_emp_leaves_listing')->with(['hod_all_leaves_level' => $hod_all_leaves_level, 'emp' => $emp]);
        } else {

            $hod_all_leaves_level = '';

            return view('hod_pages.hod_leave_approval.hod_all_emp_leaves_listing')->with(['hod_all_leaves_level' => $hod_all_leaves_level, 'emp' => $emp]);
        }
    }

    public function hodTeamLeaveDelete(Request $request)
    {
        $leave_id = $request->get('leaveId');

        $getEmpLeave = DB::table('employee_leaves')->select('*')->where('id', '=', $leave_id)->first();

        $emp_id = $getEmpLeave->emp_id;
        $leave_category = $getEmpLeave->leave_category;
        $leave_type = $getEmpLeave->leave_type;
        $total_days = $getEmpLeave->total_days;
        $status = $getEmpLeave->status;

        if ($status == 'Approved') {

            if ($leave_category == 8 || $leave_category == 14) {

                $getCasualBalance = DB::table('employee_leaves_entitled')
                    ->select('emp_id', 'casual_leave')
                    ->where('emp_id', '=', $emp_id)
                    ->first();

                $newCasualBalance = $getCasualBalance->casual_leave + $total_days;

                DB::table('employee_leaves_entitled')
                    ->where('emp_id', '=', $emp_id)
                    ->update(['casual_leave' => $newCasualBalance]);

                DB::table('employee_leaves_availed')
                    ->where('leave_id', '=', $leave_id)
                    ->delete();

                DB::table('employee_leaves')
                    ->where('id', '=', $leave_id)
                    ->delete();
            } elseif ($leave_category == 6) {

                $getEarnedBalance = DB::table('employee_leaves_entitled')
                    ->select('emp_id', 'earned_leave')
                    ->where('emp_id', '=', $emp_id)
                    ->first();

                $newEarnedBalance = $getEarnedBalance->earned_leave + $total_days;

                DB::table('employee_leaves_entitled')
                    ->where('emp_id', '=', $emp_id)
                    ->update(['earned_leave' => $newEarnedBalance]);

                DB::table('employee_leaves_availed')
                    ->where('leave_id', '=', $leave_id)
                    ->delete();

                DB::table('employee_leaves')
                    ->where('id', '=', $leave_id)
                    ->delete();
            }
        } else {

            DB::table('employee_leaves')
                ->where('id', '=', $leave_id)
                ->delete();
        }

        echo "done";
    }

    public function allEmpOfficialLeaveslisting()
    {
        $user_official_leaves = DB::table('employee_leaves')
            ->join('employees', 'employee_leaves.emp_id', '=', 'employees.emp_id')
            ->select(
                'employee_leaves.emp_id',
                'employees.emp_name',
                DB::raw('SUM(employee_leaves.total_days) as total_days_count')
            )
            ->where('employee_leaves.leave_category', 14)
            ->groupBy('employees.emp_name', 'employee_leaves.emp_id')
            ->get();

        // dd($user_official_leaves);

        return view("emp_leave.official_leave_listing")->with(['user_official_leaves' => $user_official_leaves]);
    }

    public function empOfficialLeaveslisting(Request $request)
    {

        $sdate = $request->input('sdate');
        $edate = $request->input('edate');

        $user_official_leaves = DB::table('employee_leaves')
            ->join('employees', 'employee_leaves.emp_id', '=', 'employees.emp_id')
            ->select(
                'employee_leaves.emp_id',
                'employees.emp_name',
                'employee_leaves.status',
                'employee_leaves.applied_at',
                'employee_leaves.start_date',
                'employee_leaves.end_date'
            )
            ->where('employee_leaves.leave_category', 14)
            ->whereBetween('employee_leaves.applied_at', [$sdate, $edate])
            ->get();

        $result = '';
        foreach ($user_official_leaves as $row) {
            $result .= '<tr>
                            <td>' . $row->emp_id . '</td>
                            <td>' . $row->emp_name . '</td>
                            <td>' . date("d-M-y", strtotime($row->applied_at)) . '</td>
                            <td>' . date("d-M-y", strtotime($row->start_date)) . '</td>
                            <td>' . date("d-M-y", strtotime($row->end_date)) . '</td>
                            <td>' . $row->status . '</td>
                        </tr>';
        }

        return $result;
    }


    public function EmpOfficialLeavesAllowed()
    {
        $user_official_leaves = DB::table('employees')
            ->join('employee_leaves_entitled', 'employee_leaves_entitled.emp_id', '=', 'employees.emp_id')
            ->select(
                'employees.emp_id',
                'employees.emp_name',
                'employee_leaves_entitled.duty_leave'
            )
            ->where('employees.emp_status', '=', 'Active')
            ->get();

        return view("emp_leave.emp_official_leave_allowed")->with(['user_official_leaves' => $user_official_leaves]);
    }


    public function empOfficialLeavesSubmit(Request $request)
    {
        $emp_id_value = $request->input('emp_id_value');
        $duty_leave_value = $request->input('duty_leave_value');

        DB::table('employee_leaves_entitled')->where('emp_id', $emp_id_value)->update(['duty_leave'=>$duty_leave_value]);

        return "Record updated successfully.";
    }


    public function hodApproveAllLeaves(Request $request)
    {
        $input = $request->input;

        if(empty($input)){
            return redirect('/hod/team/leaves')->with('errors', 'Please select leave first');
        }
//dd($input);

        /*try {
            DB::beginTransaction();*/

        foreach ($input as $item){

            //dd($item);

            $post['id'] = $item['leave_id'];
            //$post['id'] = $request->get('leave_id');
            //$userId = $request->get('user_id');

            $checkStatusLevel1 = DB::table('employee_leaves')
                ->select('emp_id', 'total_days', 'leave_category', 'level1', 'level2', 'level3', 'level4', 'level5', 'level6', 'level7', 'level8', 'level9', 'level10')
                ->where('id', '=', $post['id'])
                ->first();
            //dd($checkStatusLevel1);
            $emp_hierarchy_level = DB::table('leave_hierarchy')
                ->select('*')
                ->where('emp_id', '=', $checkStatusLevel1->emp_id)
                ->count();

            if ($checkStatusLevel1->level1 == "P") {
                $level_no = 1;
                $post['LEVEL1'] = $request->get('leaveStatus');

                if ($request->get('leaveStatus') == "R") {
                    $post['STATUS'] = 'Reject';
                }

                $remarks = $request->get('leaveRemarks');
                if ($remarks == null) {
                    $post['LEVEL1_REMARKS'] = 'N/A';
                } else {
                    $post['LEVEL1_REMARKS'] = $remarks;
                }
                $post['LEVEL1_APPROVAL_DATE'] = date('Y-m-d');
//dd('Level1 Update');
                $query = DB::table('employee_leaves')
                    ->where('id', $post['id'])
                    ->update($post);

                if ($query) {
                    $record = "Leave status updated successfully";
                } else {
                    $record = "Error updating leave status";
                }

                //To Check The Employee Final Hierarchy Level
                $check_leave_status = DB::table('employee_leaves as el')
                    ->join('hr_leaves as hl', 'el.leave_category', '=', 'hl.leave_id')
                    ->select('*')
                    ->where('id', $post['id'])
                    ->first();

                if ($level_no == $emp_hierarchy_level) {
                    $checkCurrentStatusLevel = DB::table('employee_leaves')
                        ->select('emp_id', 'total_days', 'leave_category', 'level1', 'level2', 'level3', 'level4', 'level5', 'level6', 'level7', 'level8', 'level9', 'level10')
                        ->where('id', '=', $post['id'])
                        ->first();

                    if ($checkCurrentStatusLevel->level1 == "R") {
                        DB::table('employee_leaves')
                            ->where('id', $post['id'])
                            ->update(['status' => 'Reject']);
                    }

                    if ($checkCurrentStatusLevel->level1 == "A") {

                        if ($check_leave_status->leave_category == 8) {
                            DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,casual_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                        } elseif ($check_leave_status->leave_category == 6) {
                            DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,earned_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                        } elseif ($check_leave_status->leave_category == 11) {
                            DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,study_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                        } elseif ($check_leave_status->leave_category == 12) {
                            DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,study_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                        } elseif ($check_leave_status->leave_category == 2) {
                            DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,maternity_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                        } elseif ($check_leave_status->leave_category == 3) {
                            DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,hajj_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                        } elseif ($check_leave_status->leave_category == 1) {
                            DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,study_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                        } elseif ($check_leave_status->leave_category == 14) {
                            DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,official_duty_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                        } elseif ($check_leave_status->leave_category == 17) {
                            DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,compensatory_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                        }

                        DB::table('employee_leaves')
                            ->where('id', $post['id'])
                            ->update(['status' => 'Approved']);

                        if ($checkCurrentStatusLevel->leave_category == 8) {

                            $checkLeaveBalanceCasual = DB::table('employee_leaves_entitled')
                                ->select('*')
                                ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                                ->first();

                            $leaveCountCasual = $checkLeaveBalanceCasual->casual_leave - $checkStatusLevel1->total_days;

                            DB::table('employee_leaves_entitled')
                                ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                                ->update(['casual_leave' => $leaveCountCasual]);
                        } elseif ($checkCurrentStatusLevel->leave_category == 6) {

                            $checkLeaveBalanceEarned = DB::table('employee_leaves_entitled')
                                ->select('*')
                                ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                                ->first();

                            $leaveCountEarned = $checkLeaveBalanceEarned->earned_leave - $checkStatusLevel1->total_days;

                            DB::table('employee_leaves_entitled')
                                ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                                ->update(['earned_leave' => $leaveCountEarned]);
                        } elseif ($checkCurrentStatusLevel->leave_category == 14) {

                            $checkLeaveBalanceEarned = DB::table('employee_leaves_entitled')
                                ->select('*')
                                ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                                ->first();

                            $leaveCountEarned = $checkLeaveBalanceEarned->duty_leave - $checkStatusLevel1->total_days;

                            DB::table('employee_leaves_entitled')
                                ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                                ->update(['duty_leave' => $leaveCountEarned]);
                        } elseif ($checkCurrentStatusLevel->leave_category == 17) {

                            $checkLeaveBalanceEarned = DB::table('employee_leaves_entitled')
                                ->select('*')
                                ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                                ->first();

                            $leaveCountCompensatory = $checkLeaveBalanceEarned->compensatory_leave - $checkStatusLevel1->total_days;

                            DB::table('employee_leaves_entitled')
                                ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                                ->update(['compensatory_leave' => $leaveCountCompensatory]);
                        }
                    }
                }
                if ($query) {
                    $record = "Leave status updated successfully";
                } else {
                    $record = "Error updating leave status";
                }

                //return $record;
                //return redirect('/hod/team/leaves')->with('status', $record);
            } elseif ($checkStatusLevel1->level2 == "P") {
                $level_no = 2;
                $post['LEVEL2'] = $request->get('leaveStatus');

                if ($request->get('leaveStatus') == "R") {
                    $post['STATUS'] = 'Reject';
                }

                $remarks = $request->get('leaveRemarks');
                if ($remarks == null) {
                    $post['LEVEL2_REMARKS'] = 'N/A';
                } else {
                    $post['LEVEL2_REMARKS'] = $remarks;
                }
                $post['LEVEL2_APPROVAL_DATE'] = date('Y-m-d');
//dd('Level2 Update');
                $query = DB::table('employee_leaves')
                    ->where('id', $post['id'])
                    ->update($post);

                //To Check The Employee Final Hierarchy Level
                $check_leave_status = DB::table('employee_leaves')
                    ->select('*')
                    ->where('id', $post['id'])
                    ->first();

                if ($level_no == $emp_hierarchy_level) {

                    $checkCurrentStatusLevel = DB::table('employee_leaves')
                        ->select('emp_id', 'total_days', 'leave_category', 'level1', 'level2', 'level3', 'level4', 'level5', 'level6', 'level7', 'level8', 'level9', 'level10')
                        ->where('id', '=', $post['id'])
                        ->first();

                    if ($checkCurrentStatusLevel->level2 == "R") {
                        DB::table('employee_leaves')
                            ->where('id', $post['id'])
                            ->update(['status' => 'Reject']);
                    }

                    if ($checkCurrentStatusLevel->level2 == "A") {

                        if ($check_leave_status->leave_category == 8) {
                            DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,casual_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                        } elseif ($check_leave_status->leave_category == 6) {
                            DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,earned_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                        } elseif ($check_leave_status->leave_category == 11) {
                            DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,study_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                        } elseif ($check_leave_status->leave_category == 12) {
                            DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,study_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                        } elseif ($check_leave_status->leave_category == 2) {
                            DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,maternity_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                        } elseif ($check_leave_status->leave_category == 3) {
                            DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,hajj_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                        } elseif ($check_leave_status->leave_category == 1) {
                            DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,study_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                        } elseif ($check_leave_status->leave_category == 14) {
                            DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,official_duty_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                        } elseif ($check_leave_status->leave_category == 17) {
                            DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,compensatory_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                        }

                        DB::table('employee_leaves')
                            ->where('id', $post['id'])
                            ->update(['status' => 'Approved']);

                        if ($checkCurrentStatusLevel->leave_category == 8) {

                            $checkLeaveBalanceCasual = DB::table('employee_leaves_entitled')
                                ->select('*')
                                ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                                ->first();

                            $leaveCountCasual = $checkLeaveBalanceCasual->casual_leave - $checkStatusLevel1->total_days;

                            DB::table('employee_leaves_entitled')
                                ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                                ->update(['casual_leave' => $leaveCountCasual]);
                        } elseif ($checkCurrentStatusLevel->leave_category == 6) {

                            $checkLeaveBalanceEarned = DB::table('employee_leaves_entitled')
                                ->select('*')
                                ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                                ->first();

                            $leaveCountEarned = $checkLeaveBalanceEarned->earned_leave - $checkStatusLevel1->total_days;

                            DB::table('employee_leaves_entitled')
                                ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                                ->update(['earned_leave' => $leaveCountEarned]);
                        } elseif ($checkCurrentStatusLevel->leave_category == 14) {

                            $checkLeaveBalanceEarned = DB::table('employee_leaves_entitled')
                                ->select('*')
                                ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                                ->first();

                            $leaveCountEarned = $checkLeaveBalanceEarned->duty_leave - $checkStatusLevel1->total_days;

                            DB::table('employee_leaves_entitled')
                                ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                                ->update(['duty_leave' => $leaveCountEarned]);
                        } elseif ($checkCurrentStatusLevel->leave_category == 17) {

                            $checkLeaveBalanceEarned = DB::table('employee_leaves_entitled')
                                ->select('*')
                                ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                                ->first();

                            $leaveCountCompensatory = $checkLeaveBalanceEarned->compensatory_leave - $checkStatusLevel1->total_days;

                            DB::table('employee_leaves_entitled')
                                ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                                ->update(['compensatory_leave' => $leaveCountCompensatory]);
                        }
                    }
                }

                if ($query) {
                    $record = "Leave status updated successfully";
                } else {
                    $record = "Error updating leave status";
                }

                //return $record;
                //return redirect('/hod/team/leaves')->with('status', $record);
            } elseif ($checkStatusLevel1->level3 == "P") {
                $level_no = 3;
                $post['Level3'] = $request->get('leaveStatus');

                if ($request->get('leaveStatus') == "R") {
                    $post['status'] = 'Reject';
                }

                $remarks = $request->get('leaveRemarks');
                if ($remarks == null) {
                    $post['level3_remarks'] = 'N/A';
                } else {
                    $post['level3_remarks'] = $remarks;
                }

                $post['level3_approval_date'] = date('Y-m-d');
//dd('Level3 Update');
                $query = DB::table('employee_leaves')
                    ->where('id', $post['id'])
                    ->update($post);

                //To Check The Employee Final Hierarchy Level
                $check_leave_status = DB::table('employee_leaves')
                    ->select('*')
                    ->where('id', $post['id'])
                    ->first();



                if ($level_no == $emp_hierarchy_level) {

                    $checkCurrentStatusLevel = DB::table('employee_leaves')
                        ->select('emp_id', 'total_days', 'leave_category', 'level1', 'level2', 'level3', 'level4', 'level5', 'level6', 'level7', 'level8', 'level9', 'level10')
                        ->where('id', '=', $post['id'])
                        ->first();

                    if ($checkCurrentStatusLevel->level3 == "R") {
                        DB::table('employee_leaves')
                            ->where('id', $post['id'])
                            ->update(['status' => 'Reject']);
                    }

                    if ($checkCurrentStatusLevel->level3 == "A") {

                        if ($check_leave_status->leave_category == 8) {
                            DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,casual_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                        } elseif ($check_leave_status->leave_category == 6) {
                            DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,earned_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                        } elseif ($check_leave_status->leave_category == 11) {
                            DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,study_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                        } elseif ($check_leave_status->leave_category == 12) {
                            DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,study_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                        } elseif ($check_leave_status->leave_category == 2) {
                            DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,maternity_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                        } elseif ($check_leave_status->leave_category == 3) {
                            DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,hajj_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                        } elseif ($check_leave_status->leave_category == 1) {
                            DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,study_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                        } elseif ($check_leave_status->leave_category == 14) {
                            DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,official_duty_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                        } elseif ($check_leave_status->leave_category == 17) {
                            DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,compensatory_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                        }

                        DB::table('employee_leaves')
                            ->where('id', $post['id'])
                            ->update(['status' => 'Approved']);

                        if ($checkCurrentStatusLevel->leave_category == 8) {

                            $checkLeaveBalanceCasual = DB::table('employee_leaves_entitled')
                                ->select('*')
                                ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                                ->first();

                            $leaveCountCasual = $checkLeaveBalanceCasual->casual_leave - $checkStatusLevel1->total_days;

                            DB::table('employee_leaves_entitled')
                                ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                                ->update(['casual_leave' => $leaveCountCasual]);
                        } elseif ($checkCurrentStatusLevel->leave_category == 6) {

                            $checkLeaveBalanceEarned = DB::table('employee_leaves_entitled')
                                ->select('*')
                                ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                                ->first();

                            $leaveCountEarned = $checkLeaveBalanceEarned->earned_leave - $checkStatusLevel1->total_days;

                            DB::table('employee_leaves_entitled')
                                ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                                ->update(['earned_leave' => $leaveCountEarned]);
                        } elseif ($checkCurrentStatusLevel->leave_category == 14) {

                            $checkLeaveBalanceEarned = DB::table('employee_leaves_entitled')
                                ->select('*')
                                ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                                ->first();

                            $leaveCountEarned = $checkLeaveBalanceEarned->duty_leave - $checkStatusLevel1->total_days;

                            DB::table('employee_leaves_entitled')
                                ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                                ->update(['duty_leave' => $leaveCountEarned]);
                        } elseif ($checkCurrentStatusLevel->leave_category == 17) {

                            $checkLeaveBalanceEarned = DB::table('employee_leaves_entitled')
                                ->select('*')
                                ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                                ->first();

                            $leaveCountCompensatory = $checkLeaveBalanceEarned->compensatory_leave - $checkStatusLevel1->total_days;

                            DB::table('employee_leaves_entitled')
                                ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                                ->update(['compensatory_leave' => $leaveCountCompensatory]);
                        }
                    }
                }

                if ($query) {
                    $record = "Leave status updated successfully";
                } else {
                    $record = "Error updating leave status";
                }

                //return $record;
                //return redirect('/hod/team/leaves')->with('status', $record);
            } elseif ($checkStatusLevel1->level4 == "P") {
                $level_no = 4;
                $post['LEVEL4'] = $request->get('leaveStatus');

                if ($request->get('leaveStatus') == "R") {
                    $post['STATUS'] = 'Reject';
                }

                $remarks = $request->get('leaveRemarks');
                if ($remarks == null) {
                    $post['LEVEL4_REMARKS'] = 'N/A';
                } else {
                    $post['LEVEL4_REMARKS'] = $remarks;
                }
                $post['LEVEL4_APPROVAL_DATE'] = date('Y-m-d');
//dd('Level4 Update');
                $query = DB::table('employee_leaves')
                    ->where('id', $post['id'])
                    ->update($post);

                //To Check The Employee Final Hierarchy Level
                $check_leave_status = DB::table('employee_leaves')
                    ->select('*')
                    ->where('id', $post['id'])
                    ->first();

                if ($level_no == $emp_hierarchy_level) {

                    $checkCurrentStatusLevel = DB::table('employee_leaves')
                        ->select('emp_id', 'total_days', 'leave_category', 'level1', 'level2', 'level3', 'level4', 'level5', 'level6', 'level7', 'level8', 'level9', 'level10')
                        ->where('id', '=', $post['id'])
                        ->first();

                    if ($checkCurrentStatusLevel->level4 == "R") {
                        DB::table('employee_leaves')
                            ->where('id', $post['id'])
                            ->update(['status' => 'Reject']);
                    }

                    if ($checkCurrentStatusLevel->level4 == "A") {

                        if ($check_leave_status->leave_category == 8) {
                            DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,casual_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                        } elseif ($check_leave_status->leave_category == 6) {
                            DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,earned_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                        } elseif ($check_leave_status->leave_category == 11) {
                            DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,study_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                        } elseif ($check_leave_status->leave_category == 12) {
                            DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,study_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                        } elseif ($check_leave_status->leave_category == 2) {
                            DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,maternity_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                        } elseif ($check_leave_status->leave_category == 3) {
                            DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,hajj_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                        } elseif ($check_leave_status->leave_category == 1) {
                            DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,study_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                        } elseif ($check_leave_status->leave_category == 14) {
                            DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,official_duty_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                        } elseif ($check_leave_status->leave_category == 17) {
                            DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,compensatory_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                        }

                        DB::table('employee_leaves')
                            ->where('id', $post['id'])
                            ->update(['status' => 'Approved']);

                        if ($checkCurrentStatusLevel->leave_category == 8) {

                            $checkLeaveBalanceCasual = DB::table('employee_leaves_entitled')
                                ->select('*')
                                ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                                ->first();

                            $leaveCountCasual = $checkLeaveBalanceCasual->casual_leave - $checkStatusLevel1->total_days;

                            DB::table('employee_leaves_entitled')
                                ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                                ->update(['casual_leave' => $leaveCountCasual]);
                        } elseif ($checkCurrentStatusLevel->leave_category == 6) {

                            $checkLeaveBalanceEarned = DB::table('employee_leaves_entitled')
                                ->select('*')
                                ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                                ->first();

                            $leaveCountEarned = $checkLeaveBalanceEarned->earned_leave - $checkStatusLevel1->total_days;

                            DB::table('employee_leaves_entitled')
                                ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                                ->update(['earned_leave' => $leaveCountEarned]);
                        } elseif ($checkCurrentStatusLevel->leave_category == 14) {

                            $checkLeaveBalanceEarned = DB::table('employee_leaves_entitled')
                                ->select('*')
                                ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                                ->first();

                            $leaveCountEarned = $checkLeaveBalanceEarned->duty_leave - $checkStatusLevel1->total_days;

                            DB::table('employee_leaves_entitled')
                                ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                                ->update(['duty_leave' => $leaveCountEarned]);
                        } elseif ($checkCurrentStatusLevel->leave_category == 17) {

                            $checkLeaveBalanceEarned = DB::table('employee_leaves_entitled')
                                ->select('*')
                                ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                                ->first();

                            $leaveCountCompensatory = $checkLeaveBalanceEarned->compensatory_leave - $checkStatusLevel1->total_days;

                            DB::table('employee_leaves_entitled')
                                ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                                ->update(['compensatory_leave' => $leaveCountCompensatory]);
                        }
                    }
                }

                if ($query) {
                    $record = "Leave status updated successfully";
                } else {
                    $record = "Error updating leave status";
                }

                //return $record;
                //return redirect('/hod/team/leaves')->with('status', $record);
            } elseif ($checkStatusLevel1->level5 == "P") {
                $level_no = 5;
                $post['LEVEL5'] = $request->get('leaveStatus');

                if ($request->get('leaveStatus') == "R") {
                    $post['STATUS'] = 'Reject';
                }

                $remarks = $request->get('leaveRemarks');
                if ($remarks == null) {
                    $post['LEVEL5_REMARKS'] = 'N/A';
                } else {
                    $post['LEVEL5_REMARKS'] = $remarks;
                }
                $post['LEVEL5_APPROVAL_DATE'] = date('Y-m-d');
//dd('Level5 Update');
                $query = DB::table('employee_leaves')
                    ->where('id', $post['id'])
                    ->update($post);

                //To Check The Employee Final Hierarchy Level
                $check_leave_status = DB::table('employee_leaves')
                    ->select('*')
                    ->where('id', $post['id'])
                    ->first();

                if ($level_no == $emp_hierarchy_level) {

                    $checkCurrentStatusLevel = DB::table('employee_leaves')
                        ->select('emp_id', 'total_days', 'leave_category', 'level1', 'level2', 'level3', 'level4', 'level5', 'level6', 'level7', 'level8', 'level9', 'level10')
                        ->where('id', '=', $post['id'])
                        ->first();

                    if ($checkCurrentStatusLevel->level5 == "R") {
                        DB::table('employee_leaves')
                            ->where('id', $post['id'])
                            ->update(['status' => 'Reject']);
                    }

                    if ($checkCurrentStatusLevel->level5 == "A") {

                        if ($check_leave_status->leave_category == 8) {
                            DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,casual_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                        } elseif ($check_leave_status->leave_category == 6) {
                            DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,earned_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                        } elseif ($check_leave_status->leave_category == 11) {
                            DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,study_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                        } elseif ($check_leave_status->leave_category == 12) {
                            DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,study_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                        } elseif ($check_leave_status->leave_category == 2) {
                            DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,maternity_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                        } elseif ($check_leave_status->leave_category == 3) {
                            DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,hajj_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                        } elseif ($check_leave_status->leave_category == 1) {
                            DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,study_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                        } elseif ($check_leave_status->leave_category == 14) {
                            DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,official_duty_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                        } elseif ($check_leave_status->leave_category == 17) {
                            DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,compensatory_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                        }

                        DB::table('employee_leaves')
                            ->where('id', $post['id'])
                            ->update(['status' => 'Approved']);

                        if ($checkCurrentStatusLevel->leave_category == 8) {

                            $checkLeaveBalanceCasual = DB::table('employee_leaves_entitled')
                                ->select('*')
                                ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                                ->first();

                            $leaveCountCasual = $checkLeaveBalanceCasual->casual_leave - $checkStatusLevel1->total_days;

                            DB::table('employee_leaves_entitled')
                                ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                                ->update(['casual_leave' => $leaveCountCasual]);
                        } elseif ($checkCurrentStatusLevel->leave_category == 6) {

                            $checkLeaveBalanceEarned = DB::table('employee_leaves_entitled')
                                ->select('*')
                                ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                                ->first();

                            $leaveCountEarned = $checkLeaveBalanceEarned->earned_leave - $checkStatusLevel1->total_days;

                            DB::table('employee_leaves_entitled')
                                ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                                ->update(['earned_leave' => $leaveCountEarned]);
                        } elseif ($checkCurrentStatusLevel->leave_category == 14) {

                            $checkLeaveBalanceEarned = DB::table('employee_leaves_entitled')
                                ->select('*')
                                ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                                ->first();

                            $leaveCountEarned = $checkLeaveBalanceEarned->duty_leave - $checkStatusLevel1->total_days;

                            DB::table('employee_leaves_entitled')
                                ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                                ->update(['duty_leave' => $leaveCountEarned]);
                        } elseif ($checkCurrentStatusLevel->leave_category == 17) {

                            $checkLeaveBalanceEarned = DB::table('employee_leaves_entitled')
                                ->select('*')
                                ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                                ->first();

                            $leaveCountCompensatory = $checkLeaveBalanceEarned->compensatory_leave - $checkStatusLevel1->total_days;

                            DB::table('employee_leaves_entitled')
                                ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                                ->update(['compensatory_leave' => $leaveCountCompensatory]);
                        }
                    }
                }

                if ($query) {
                    $record = "Leave status updated successfully";
                } else {
                    $record = "Error updating leave status";
                }

                //return $record;
                //return redirect('/hod/team/leaves')->with('status', $record);
            } elseif ($checkStatusLevel1->level6 == "P") {
                $level_no = 6;
                $post['LEVEL6'] = $request->get('leaveStatus');

                if ($request->get('leaveStatus') == "R") {
                    $post['STATUS'] = 'Reject';
                }

                $remarks = $request->get('leaveRemarks');
                if ($remarks == null) {
                    $post['LEVEL6_REMARKS'] = 'N/A';
                } else {
                    $post['LEVEL6_REMARKS'] = $remarks;
                }
                $post['LEVEL6_APPROVAL_DATE'] = date('Y-m-d');
//dd('Level6 Update');
                $query = DB::table('employee_leaves')
                    ->where('id', $post['id'])
                    ->update($post);

                //To Check The Employee Final Hierarchy Level
                $check_leave_status = DB::table('employee_leaves')
                    ->select('*')
                    ->where('id', $post['id'])
                    ->first();

                if ($level_no == $emp_hierarchy_level) {

                    $checkCurrentStatusLevel = DB::table('employee_leaves')
                        ->select('emp_id', 'total_days', 'leave_category', 'level1', 'level2', 'level3', 'level4', 'level5', 'level6', 'level7', 'level8', 'level9', 'level10')
                        ->where('id', '=', $post['id'])
                        ->first();

                    if ($checkCurrentStatusLevel->level6 == "R") {
                        DB::table('employee_leaves')
                            ->where('id', $post['id'])
                            ->update(['status' => 'Reject']);
                    }

                    if ($checkCurrentStatusLevel->level6 == "A") {

                        if ($check_leave_status->leave_category == 8) {
                            DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,casual_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                        } elseif ($check_leave_status->leave_category == 6) {
                            DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,earned_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                        } elseif ($check_leave_status->leave_category == 11) {
                            DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,study_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                        } elseif ($check_leave_status->leave_category == 12) {
                            DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,study_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                        } elseif ($check_leave_status->leave_category == 2) {
                            DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,maternity_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                        } elseif ($check_leave_status->leave_category == 3) {
                            DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,hajj_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                        } elseif ($check_leave_status->leave_category == 1) {
                            DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,study_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                        } elseif ($check_leave_status->leave_category == 14) {
                            DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,official_duty_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                        } elseif ($check_leave_status->leave_category == 17) {
                            DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,compensatory_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                        }

                        DB::table('employee_leaves')
                            ->where('id', $post['id'])
                            ->update(['status' => 'Approved']);

                        if ($checkCurrentStatusLevel->leave_category == 8) {

                            $checkLeaveBalanceCasual = DB::table('employee_leaves_entitled')
                                ->select('*')
                                ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                                ->first();

                            $leaveCountCasual = $checkLeaveBalanceCasual->casual_leave - $checkStatusLevel1->total_days;

                            DB::table('employee_leaves_entitled')
                                ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                                ->update(['casual_leave' => $leaveCountCasual]);
                        } elseif ($checkCurrentStatusLevel->leave_category == 6) {

                            $checkLeaveBalanceEarned = DB::table('employee_leaves_entitled')
                                ->select('*')
                                ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                                ->first();

                            $leaveCountEarned = $checkLeaveBalanceEarned->earned_leave - $checkStatusLevel1->total_days;

                            DB::table('employee_leaves_entitled')
                                ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                                ->update(['earned_leave' => $leaveCountEarned]);
                        } elseif ($checkCurrentStatusLevel->leave_category == 14) {

                            $checkLeaveBalanceEarned = DB::table('employee_leaves_entitled')
                                ->select('*')
                                ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                                ->first();

                            $leaveCountEarned = $checkLeaveBalanceEarned->duty_leave - $checkStatusLevel1->total_days;

                            DB::table('employee_leaves_entitled')
                                ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                                ->update(['duty_leave' => $leaveCountEarned]);
                        } elseif ($checkCurrentStatusLevel->leave_category == 17) {

                            $checkLeaveBalanceEarned = DB::table('employee_leaves_entitled')
                                ->select('*')
                                ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                                ->first();

                            $leaveCountCompensatory = $checkLeaveBalanceEarned->compensatory_leave - $checkStatusLevel1->total_days;

                            DB::table('employee_leaves_entitled')
                                ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                                ->update(['compensatory_leave' => $leaveCountCompensatory]);
                        }
                    }
                }

                if ($query) {
                    $record = "Leave status updated successfully";
                } else {
                    $record = "Error updating leave status";
                }

                //return $record;
                //return redirect('/hod/team/leaves')->with('status', $record);
            } elseif ($checkStatusLevel1->level7 == "P") {
                $level_no = 7;
                $post['LEVEL7'] = $request->get('leaveStatus');

                if ($request->get('leaveStatus') == "R") {
                    $post['STATUS'] = 'Reject';
                }

                $remarks = $request->get('leaveRemarks');
                if ($remarks == null) {
                    $post['LEVEL7_REMARKS'] = 'N/A';
                } else {
                    $post['LEVEL7_REMARKS'] = $remarks;
                }
                $post['LEVEL7_APPROVAL_DATE'] = date('Y-m-d');

                $query = DB::table('employee_leaves')
                    ->where('id', $post['id'])
                    ->update($post);

                //To Check The Employee Final Hierarchy Level
                $check_leave_status = DB::table('employee_leaves')
                    ->select('*')
                    ->where('id', $post['id'])
                    ->first();

                if ($level_no == $emp_hierarchy_level) {

                    $checkCurrentStatusLevel = DB::table('employee_leaves')
                        ->select('emp_id', 'total_days', 'leave_category', 'level1', 'level2', 'level3', 'level4', 'level5', 'level6', 'level7', 'level8', 'level9', 'level10')
                        ->where('id', '=', $post['id'])
                        ->first();

                    if ($checkCurrentStatusLevel->level7 == "R") {
                        DB::table('employee_leaves')
                            ->where('id', $post['id'])
                            ->update(['status' => 'Reject']);
                    }

                    if ($checkCurrentStatusLevel->level7 == "A") {

                        if ($check_leave_status->leave_category == 8) {
                            DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,casual_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                        } elseif ($check_leave_status->leave_category == 6) {
                            DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,earned_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                        } elseif ($check_leave_status->leave_category == 11) {
                            DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,study_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                        } elseif ($check_leave_status->leave_category == 12) {
                            DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,study_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                        } elseif ($check_leave_status->leave_category == 2) {
                            DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,maternity_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                        } elseif ($check_leave_status->leave_category == 3) {
                            DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,hajj_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                        } elseif ($check_leave_status->leave_category == 1) {
                            DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,study_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                        } elseif ($check_leave_status->leave_category == 14) {
                            DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,official_duty_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                        } elseif ($check_leave_status->leave_category == 17) {
                            DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,compensatory_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                        }

                        DB::table('employee_leaves')
                            ->where('id', $post['id'])
                            ->update(['status' => 'Approved']);

                        if ($checkCurrentStatusLevel->leave_category == 8) {

                            $checkLeaveBalanceCasual = DB::table('employee_leaves_entitled')
                                ->select('*')
                                ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                                ->first();

                            $leaveCountCasual = $checkLeaveBalanceCasual->casual_leave - $checkStatusLevel1->total_days;

                            DB::table('employee_leaves_entitled')
                                ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                                ->update(['casual_leave' => $leaveCountCasual]);
                        } elseif ($checkCurrentStatusLevel->leave_category == 6) {

                            $checkLeaveBalanceEarned = DB::table('employee_leaves_entitled')
                                ->select('*')
                                ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                                ->first();

                            $leaveCountEarned = $checkLeaveBalanceEarned->earned_leave - $checkStatusLevel1->total_days;

                            DB::table('employee_leaves_entitled')
                                ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                                ->update(['earned_leave' => $leaveCountEarned]);
                        } elseif ($checkCurrentStatusLevel->leave_category == 14) {

                            $checkLeaveBalanceEarned = DB::table('employee_leaves_entitled')
                                ->select('*')
                                ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                                ->first();

                            $leaveCountEarned = $checkLeaveBalanceEarned->duty_leave - $checkStatusLevel1->total_days;

                            DB::table('employee_leaves_entitled')
                                ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                                ->update(['duty_leave' => $leaveCountEarned]);
                        } elseif ($checkCurrentStatusLevel->leave_category == 17) {

                            $checkLeaveBalanceEarned = DB::table('employee_leaves_entitled')
                                ->select('*')
                                ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                                ->first();

                            $leaveCountCompensatory = $checkLeaveBalanceEarned->compensatory_leave - $checkStatusLevel1->total_days;

                            DB::table('employee_leaves_entitled')
                                ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                                ->update(['compensatory_leave' => $leaveCountCompensatory]);
                        }
                    }
                }

                if ($query) {
                    $record = "Leave status updated successfully";
                } else {
                    $record = "Error updating leave status";
                }

                //return $record;
                //return redirect('/hod/team/leaves')->with('status', $record);
            } elseif ($checkStatusLevel1->level8 == "P") {
                $level_no = 8;
                $post['LEVEL8'] = $request->get('leaveStatus');

                if ($request->get('leaveStatus') == "R") {
                    $post['STATUS'] = 'Reject';
                }

                $remarks = $request->get('leaveRemarks');
                if ($remarks == null) {
                    $post['LEVEL8_REMARKS'] = 'N/A';
                } else {
                    $post['LEVEL8_REMARKS'] = $remarks;
                }
                $post['LEVEL8_APPROVAL_DATE'] = date('Y-m-d');

                $query = DB::table('employee_leaves')
                    ->where('id', $post['id'])
                    ->update($post);

                //To Check The Employee Final Hierarchy Level
                $check_leave_status = DB::table('employee_leaves')
                    ->select('*')
                    ->where('id', $post['id'])
                    ->first();

                if ($level_no == $emp_hierarchy_level) {

                    $checkCurrentStatusLevel = DB::table('employee_leaves')
                        ->select('emp_id', 'total_days', 'leave_category', 'level1', 'level2', 'level3', 'level4', 'level5', 'level6', 'level7', 'level8', 'level9', 'level10')
                        ->where('id', '=', $post['id'])
                        ->first();

                    if ($checkCurrentStatusLevel->level8 == "R") {
                        DB::table('employee_leaves')
                            ->where('id', $post['id'])
                            ->update(['status' => 'Reject']);
                    }

                    if ($checkCurrentStatusLevel->level8 == "A") {

                        if ($check_leave_status->leave_category == 8) {
                            DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,casual_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                        } elseif ($check_leave_status->leave_category == 6) {
                            DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,earned_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                        } elseif ($check_leave_status->leave_category == 11) {
                            DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,study_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                        } elseif ($check_leave_status->leave_category == 12) {
                            DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,study_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                        } elseif ($check_leave_status->leave_category == 2) {
                            DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,maternity_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                        } elseif ($check_leave_status->leave_category == 3) {
                            DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,hajj_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                        } elseif ($check_leave_status->leave_category == 1) {
                            DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,study_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                        } elseif ($check_leave_status->leave_category == 14) {
                            DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,official_duty_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                        } elseif ($check_leave_status->leave_category == 17) {
                            DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,compensatory_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                        }

                        DB::table('employee_leaves')
                            ->where('id', $post['id'])
                            ->update(['status' => 'Approved']);

                        if ($checkCurrentStatusLevel->leave_category == 8) {

                            $checkLeaveBalanceCasual = DB::table('employee_leaves_entitled')
                                ->select('*')
                                ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                                ->first();

                            $leaveCountCasual = $checkLeaveBalanceCasual->casual_leave - $checkStatusLevel1->total_days;

                            DB::table('employee_leaves_entitled')
                                ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                                ->update(['casual_leave' => $leaveCountCasual]);
                        } elseif ($checkCurrentStatusLevel->leave_category == 6) {

                            $checkLeaveBalanceEarned = DB::table('employee_leaves_entitled')
                                ->select('*')
                                ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                                ->first();

                            $leaveCountEarned = $checkLeaveBalanceEarned->earned_leave - $checkStatusLevel1->total_days;

                            DB::table('employee_leaves_entitled')
                                ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                                ->update(['earned_leave' => $leaveCountEarned]);
                        } elseif ($checkCurrentStatusLevel->leave_category == 14) {

                            $checkLeaveBalanceEarned = DB::table('employee_leaves_entitled')
                                ->select('*')
                                ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                                ->first();

                            $leaveCountEarned = $checkLeaveBalanceEarned->duty_leave - $checkStatusLevel1->total_days;

                            DB::table('employee_leaves_entitled')
                                ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                                ->update(['duty_leave' => $leaveCountEarned]);
                        } elseif ($checkCurrentStatusLevel->leave_category == 17) {

                            $checkLeaveBalanceEarned = DB::table('employee_leaves_entitled')
                                ->select('*')
                                ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                                ->first();

                            $leaveCountCompensatory = $checkLeaveBalanceEarned->compensatory_leave - $checkStatusLevel1->total_days;

                            DB::table('employee_leaves_entitled')
                                ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                                ->update(['compensatory_leave' => $leaveCountCompensatory]);
                        }
                    }
                }

                if ($query) {
                    $record = "Leave status updated successfully";
                } else {
                    $record = "Error updating leave status";
                }

                //return $record;
                //return redirect('/hod/team/leaves')->with('status', $record);
            } elseif ($checkStatusLevel1->level9 == "P") {
                $level_no = 9;
                $post['LEVEL9'] = $request->get('leaveStatus');

                if ($request->get('leaveStatus') == "R") {
                    $post['STATUS'] = 'Reject';
                }

                $remarks = $request->get('leaveRemarks');
                if ($remarks == null) {
                    $post['LEVEL9_REMARKS'] = 'N/A';
                } else {
                    $post['LEVEL9_REMARKS'] = $remarks;
                }
                $post['LEVEL9_APPROVAL_DATE'] = date('Y-m-d');

                $query = DB::table('employee_leaves')
                    ->where('id', $post['id'])
                    ->update($post);

                //To Check The Employee Final Hierarchy Level
                $check_leave_status = DB::table('employee_leaves')
                    ->select('*')
                    ->where('id', $post['id'])
                    ->first();

                if ($level_no == $emp_hierarchy_level) {

                    $checkCurrentStatusLevel = DB::table('employee_leaves')
                        ->select('emp_id', 'total_days', 'leave_category', 'level1', 'level2', 'level3', 'level4', 'level5', 'level6', 'level7', 'level8', 'level9', 'level10')
                        ->where('id', '=', $post['id'])
                        ->first();

                    if ($checkCurrentStatusLevel->level9 == "R") {
                        DB::table('employee_leaves')
                            ->where('id', $post['id'])
                            ->update(['status' => 'Reject']);
                    }

                    if ($checkCurrentStatusLevel->level9 == "A") {

                        if ($check_leave_status->leave_category == 8) {
                            DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,casual_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                        } elseif ($check_leave_status->leave_category == 6) {
                            DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,earned_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                        } elseif ($check_leave_status->leave_category == 11) {
                            DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,study_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                        } elseif ($check_leave_status->leave_category == 12) {
                            DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,study_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                        } elseif ($check_leave_status->leave_category == 2) {
                            DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,maternity_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                        } elseif ($check_leave_status->leave_category == 3) {
                            DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,hajj_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                        } elseif ($check_leave_status->leave_category == 1) {
                            DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,study_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                        } elseif ($check_leave_status->leave_category == 14) {
                            DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,official_duty_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                        } elseif ($check_leave_status->leave_category == 17) {
                            DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,compensatory_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                        }

                        DB::table('employee_leaves')
                            ->where('id', $post['id'])
                            ->update(['status' => 'Approved']);

                        if ($checkCurrentStatusLevel->leave_category == 8) {

                            $checkLeaveBalanceCasual = DB::table('employee_leaves_entitled')
                                ->select('*')
                                ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                                ->first();

                            $leaveCountCasual = $checkLeaveBalanceCasual->casual_leave - $checkStatusLevel1->total_days;

                            DB::table('employee_leaves_entitled')
                                ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                                ->update(['casual_leave' => $leaveCountCasual]);
                        } elseif ($checkCurrentStatusLevel->leave_category == 6) {

                            $checkLeaveBalanceEarned = DB::table('employee_leaves_entitled')
                                ->select('*')
                                ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                                ->first();

                            $leaveCountEarned = $checkLeaveBalanceEarned->earned_leave - $checkStatusLevel1->total_days;

                            DB::table('employee_leaves_entitled')
                                ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                                ->update(['earned_leave' => $leaveCountEarned]);
                        } elseif ($checkCurrentStatusLevel->leave_category == 14) {

                            $checkLeaveBalanceEarned = DB::table('employee_leaves_entitled')
                                ->select('*')
                                ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                                ->first();

                            $leaveCountEarned = $checkLeaveBalanceEarned->duty_leave - $checkStatusLevel1->total_days;

                            DB::table('employee_leaves_entitled')
                                ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                                ->update(['duty_leave' => $leaveCountEarned]);
                        } elseif ($checkCurrentStatusLevel->leave_category == 17) {

                            $checkLeaveBalanceEarned = DB::table('employee_leaves_entitled')
                                ->select('*')
                                ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                                ->first();

                            $leaveCountCompensatory = $checkLeaveBalanceEarned->compensatory_leave - $checkStatusLevel1->total_days;

                            DB::table('employee_leaves_entitled')
                                ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                                ->update(['compensatory_leave' => $leaveCountCompensatory]);
                        }
                    }
                }

                if ($query) {
                    $record = "Leave status updated successfully";
                } else {
                    $record = "Error updating leave status";
                }

                //return $record;
                //return redirect('/hod/team/leaves')->with('status', $record);
            } elseif ($checkStatusLevel1->level10 == "P") {
                $level_no = 10;
                $post['LEVEL10'] = $request->get('leaveStatus');

                if ($request->get('leaveStatus') == "R") {
                    $post['STATUS'] = 'Reject';
                }

                $remarks = $request->get('leaveRemarks');
                if ($remarks == null) {
                    $post['LEVEL10_REMARKS'] = 'N/A';
                } else {
                    $post['LEVEL10_REMARKS'] = $remarks;
                }
                $post['LEVEL10_APPROVAL_DATE'] = date('Y-m-d');

                $query = DB::table('employee_leaves')
                    ->where('id', $post['id'])
                    ->update($post);

                //To Check The Employee Final Hierarchy Level
                $check_leave_status = DB::table('employee_leaves')
                    ->select('*')
                    ->where('id', $post['id'])
                    ->first();

                if ($level_no == $emp_hierarchy_level) {

                    $checkCurrentStatusLevel = DB::table('employee_leaves')
                        ->select('emp_id', 'total_days', 'leave_category', 'level1', 'level2', 'level3', 'level4', 'level5', 'level6', 'level7', 'level8', 'level9', 'level10')
                        ->where('id', '=', $post['id'])
                        ->first();

                    if ($checkCurrentStatusLevel->level10 == "R") {
                        DB::table('employee_leaves')
                            ->where('id', $post['id'])
                            ->update(['status' => 'Reject']);
                    }

                    if ($checkCurrentStatusLevel->level10 == "A") {

                        if ($check_leave_status->leave_category == 8) {
                            DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,casual_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                        } elseif ($check_leave_status->leave_category == 6) {
                            DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,earned_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                        } elseif ($check_leave_status->leave_category == 11) {
                            DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,study_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                        } elseif ($check_leave_status->leave_category == 12) {
                            DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,study_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                        } elseif ($check_leave_status->leave_category == 2) {
                            DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,maternity_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                        } elseif ($check_leave_status->leave_category == 3) {
                            DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,hajj_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                        } elseif ($check_leave_status->leave_category == 1) {
                            DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,study_leave_wp,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                        } elseif ($check_leave_status->leave_category == 14) {
                            DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,official_duty_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                        } elseif ($check_leave_status->leave_category == 17) {
                            DB::insert("insert into employee_leaves_availed (emp_id,leave_from_date,leave_to_date,compensatory_leave,remarks,leave_status,leave_id)
                      values ('" . $check_leave_status->emp_id . "', '" . $check_leave_status->start_date . "','" . $check_leave_status->end_date . "','" . $check_leave_status->total_days . "','" . $check_leave_status->reason . "','Approved','" . $check_leave_status->id . "')");
                        }

                        DB::table('employee_leaves')
                            ->where('id', $post['id'])
                            ->update(['status' => 'Approved']);

                        if ($checkCurrentStatusLevel->leave_category == 8) {

                            $checkLeaveBalanceCasual = DB::table('employee_leaves_entitled')
                                ->select('*')
                                ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                                ->first();

                            $leaveCountCasual = $checkLeaveBalanceCasual->casual_leave - $checkStatusLevel1->total_days;

                            DB::table('employee_leaves_entitled')
                                ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                                ->update(['casual_leave' => $leaveCountCasual]);
                        } elseif ($checkCurrentStatusLevel->leave_category == 6) {

                            $checkLeaveBalanceEarned = DB::table('employee_leaves_entitled')
                                ->select('*')
                                ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                                ->first();

                            $leaveCountEarned = $checkLeaveBalanceEarned->earned_leave - $checkStatusLevel1->total_days;

                            DB::table('employee_leaves_entitled')
                                ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                                ->update(['earned_leave' => $leaveCountEarned]);
                        } elseif ($checkCurrentStatusLevel->leave_category == 14) {

                            $checkLeaveBalanceEarned = DB::table('employee_leaves_entitled')
                                ->select('*')
                                ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                                ->first();

                            $leaveCountEarned = $checkLeaveBalanceEarned->duty_leave - $checkStatusLevel1->total_days;

                            DB::table('employee_leaves_entitled')
                                ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                                ->update(['duty_leave' => $leaveCountEarned]);
                        } elseif ($checkCurrentStatusLevel->leave_category == 17) {

                            $checkLeaveBalanceEarned = DB::table('employee_leaves_entitled')
                                ->select('*')
                                ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                                ->first();

                            $leaveCountCompensatory = $checkLeaveBalanceEarned->compensatory_leave - $checkStatusLevel1->total_days;

                            DB::table('employee_leaves_entitled')
                                ->where('emp_id', '=', $checkCurrentStatusLevel->emp_id)
                                ->update(['compensatory_leave' => $leaveCountCompensatory]);
                        }
                    }
                }

                if ($query) {
                    $record = "Leave status updated successfully";
                } else {
                    $record = "Error updating leave status";
                }

                //return $record;
                //return redirect('/hod/team/leaves')->with('status', $record);
            }


        }//Foreach ends


            //DB::commit();

            return redirect('/hod/team/leaves')->with('status', $record);

        /*} catch (\Exception $e) {
            DB::rollBack();
            $error = [
                'message' => 'unexpected Exception'
            ];

            return redirect()
                ->back()
                ->withInput()
                ->with('errors',$error);
        }*/



    }




}
