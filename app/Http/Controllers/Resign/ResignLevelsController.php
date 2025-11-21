<?php

namespace App\Http\Controllers\Resign;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\{
    Resignation,
    Employee,
    LeaveHierarchy
};
use DB;

class ResignLevelsController extends Controller
{
    public function resignListLevels(Request $request)
    {
        $check_authority = DB::table('leave_hierarchy as lh')
            ->join('resignations as er', 'er.emp_id', '=', 'lh.emp_id')
            ->select('lh.emp_id', 'lh.level_id', 'lh.level_no', 'er.emp_id', 'er.id')
            ->where('lh.emp_id', '=', auth()->id())
            ->where('lh.level_id', '!=', auth()->id())
            ->orderByDesc('er.id')
            ->get();

        if (!empty($check_authority)) {

            $resign_level = collect([]);

            $status = "P";

            for ($level_no = 1; $level_no <= 5; $level_no++) {

                $resign_level = $resign_level->merge($this->getPendingResign(auth()->id(), $level_no, $status)); // Contains foo and bar.
            }
            return view('resignation.approvals.resign_approval_list')->with('resign_level', $resign_level);
        } else {

            return view('error_page.error_404');
        }
    }

    public function getPendingResign($emp_id, $level, $status = "P")
    {

        if ($level != 1) {

            $previous_level = "er.level" . ($level - 1);
            $current_level = "er.level" . $level;

            return  DB::table('resignations as er')
                ->join('leave_hierarchy as lh', 'er.emp_id', '=', 'lh.emp_id')
                ->join('employees as e', 'er.emp_id', '=', 'e.emp_id')
                ->select(
                    'er.id',
                    'er.emp_id',
                    'er.reason',
                    'er.level1',
                    'er.level1_remarks',
                    'er.level1_approval_date',
                    'er.level2',
                    'er.level2_remarks',
                    'er.level2_approval_date',
                    'er.level3',
                    'er.level3_remarks',
                    'er.level3_approval_date',
                    'er.level4',
                    'er.level4_remarks',
                    'er.level4_approval_date',
                    'er.level5',
                    'er.level5_remarks',
                    'er.level5_approval_date',
                    'er.level6',
                    'er.level6_remarks',
                    'er.level6_approval_date',
                    'er.level7',
                    'er.level7_remarks',
                    'er.level7_approval_date',
                    'er.level8',
                    'er.level8_remarks',
                    'er.level8_approval_date',
                    'er.level9',
                    'er.level9_remarks',
                    'er.level9_approval_date',
                    'er.level10',
                    'er.level10_remarks',
                    'er.level10_approval_date',
                    'er.attachment',
                    'e.emp_name',
                    'lh.emp_id',
                    'lh.level_id',
                    'lh.level_no'
                )
                ->where('lh.level_id', '=', $emp_id)
                ->where($previous_level, '=', "A")
                ->where($current_level, '=', $status)
                ->where('lh.level_no', '=', $level)
                ->get();
        } else if ($level == 1) {

            $current_level = "er.level" . $level;
            $hod_team_level_1 = collect([]);
            $hod_team_level = DB::table('resignations as er')
                ->join('leave_hierarchy as lh', 'er.emp_id', '=', 'lh.emp_id')
                ->join('employees as e', 'er.emp_id', '=', 'e.emp_id')
                ->select(
                    'er.id',
                    'er.emp_id',
                    'er.reason',
                    'er.level1',
                    'er.level1_remarks',
                    'er.level1_approval_date',
                    'er.level2',
                    'er.level2_remarks',
                    'er.level2_approval_date',
                    'er.level3',
                    'er.level3_remarks',
                    'er.level3_approval_date',
                    'er.level4',
                    'er.level4_remarks',
                    'er.level4_approval_date',
                    'er.level5',
                    'er.level5_remarks',
                    'er.level5_approval_date',
                    'er.level6',
                    'er.level6_remarks',
                    'er.level6_approval_date',
                    'er.level7',
                    'er.level7_remarks',
                    'er.level7_approval_date',
                    'er.level8',
                    'er.level8_remarks',
                    'er.level8_approval_date',
                    'er.level9',
                    'er.level9_remarks',
                    'er.level9_approval_date',
                    'er.level10',
                    'er.level10_remarks',
                    'er.level10_approval_date',
                    'er.attachment',
                    'e.emp_name',
                    'lh.emp_id',
                    'lh.level_id',
                    'lh.level_no'
                )
                ->where('lh.level_id', '=', $emp_id)
                ->where($current_level, '=', $status)
                ->where('lh.level_no', '=', $level)
                ->get();

            foreach ($hod_team_level as $key => $value)
                if ($value->level_no == 1)
                    $hod_team_level_1[$key] = $value;

            return $hod_team_level_1;
        }
    }

    public function resignStatusUpdate(Request $request)
    {

        $post       = [];
        $status     = $request->resign_status;
        $remarks    = $request->resign_remarks;
        $post['id'] = $request->resign_id;

        $checkLevel = Resignation::select('id', 'emp_id', 'level1', 'level2', 'level3', 'level4', 'level5', 'level6', 'level7', 'level8', 'level9', 'level10')
            ->where('id', $post['id'])
            ->first();

        $emp_hierarchy_level = DB::table('leave_hierarchy')
            ->select('*')
            ->where('emp_id', '=', $checkLevel->emp_id)
            ->count();

        if ($checkLevel->level1 == "P") {

            $level_no = 1;
            $post['level1'] = $status;

            if ($remarks == null)  $post['level1_remarks'] = 'N/A';
            else  $post['level1_remarks'] = $remarks;

            $post['level1_approval_date'] = now()->toDateString();

            $query = Resignation::findOrFail($post['id'])->update($post);

            if ($status == 'R') {

                Employee::findOrFail($checkLevel->emp_id)->update(['resign_status' => false]);
            }

            $check_authority = DB::select('select * from LEAVE_HIERARCHY where LEVEL_ID =' . auth()->id() . ' and emp_id !=' . auth()->id());

            if (!empty($check_authority)) {

                $check_authority = $check_authority[0];
                $level = intval($check_authority->level_no);

                if ($level != 1) {

                    $previous_level = "er.level" . ($level - 1);
                    $current_level  = "er.level" . $level;
                    $leaves_level   = DB::table('resignations as er')
                        ->join('leave_hierarchy as lh', 'er.emp_id', '=', 'lh.emp_id')
                        ->join('employees as e', 'er.emp_id', '=', 'e.emp_id')
                        ->select(
                            'er.id',
                            'er.emp_id',
                            'er.reason',
                            'er.level1',
                            'er.level1_remarks',
                            'er.level1_approval_date',
                            'er.level2',
                            'er.level2_remarks',
                            'er.level2_approval_date',
                            'er.level3',
                            'er.level3_remarks',
                            'er.level3_approval_date',
                            'er.level4',
                            'er.level4_remarks',
                            'er.level4_approval_date',
                            'er.level5',
                            'er.level5_remarks',
                            'er.level5_approval_date',
                            'er.level6',
                            'er.level6_remarks',
                            'er.level6_approval_date',
                            'er.level7',
                            'er.level7_remarks',
                            'er.level7_approval_date',
                            'er.level8',
                            'er.level8_remarks',
                            'er.level8_approval_date',
                            'er.level9',
                            'er.level9_remarks',
                            'er.level9_approval_date',
                            'er.level10',
                            'er.level10_remarks',
                            'er.level10_approval_date',
                            'er.attachment',
                            'e.emp_name',
                            'lh.emp_id',
                            'lh.level_id',
                            'lh.level_no'
                        )
                        ->where('lh.level_id', auth()->id())
                        ->where($current_level, "P")
                        ->where($previous_level, "A")
                        ->get();

                    $record = '';
                    foreach ($leaves_level as $key => $val) :
                        $record .= '<tr>
                                        <td>' . ++$key . '</td>
                                        <td>' . $val->id . '</td>
                                        <td>' . $val->emp_id . '</td>
                                        <td>' . $val->emp_name . '</td>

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
                                            <button data-toggle="modal" data-target="#responsive-modal" class="btn btn-action waves-effect waves-light btn-success model_img img-responsive" data-resign-id="' . $val->id . '">Action</button>
                                        </td>
                                    </tr>';
                    endforeach;
                }
                return  back()->with(['success' => 'Resignation Status updated successfully.']);
            }
        } else if ($checkLevel->level2 == "P") {

            $level_no = 2;
            $post['level2'] = $status;

            if ($remarks == null)  $post['level2_remarks'] = 'N/A';
            else  $post['level2_remarks'] = $remarks;

            $post['level2_approval_date'] = now()->toDateString();

            $query = Resignation::findOrFail($post['id'])->update($post);

            if ($status == 'R') {

                Employee::findOrFail($checkLevel->emp_id)->update(['resign_status' => false]);
            }

            $check_authority = DB::select('select * from LEAVE_HIERARCHY where level_id =' . auth()->id() . ' and emp_id !=' . auth()->id());

            if (!empty($check_authority)) {

                $check_authority = $check_authority[0];
                $level = intval($check_authority->level_no);

                if ($level != 1) {

                    $previous_level = "er.level" . ($level - 1);
                    $current_level  = "er.level" . $level;
                    $leaves_level   = DB::table('resignations as er')
                        ->join('leave_hierarchy as lh', 'er.emp_id', '=', 'lh.emp_id')
                        ->join('employees as e', 'er.emp_id', '=', 'e.emp_id')
                        ->select(
                            'er.id',
                            'er.emp_id',
                            'er.reason',
                            'er.level1',
                            'er.level1_remarks',
                            'er.level1_approval_date',
                            'er.level2',
                            'er.level2_remarks',
                            'er.level2_approval_date',
                            'er.level3',
                            'er.level3_remarks',
                            'er.level3_approval_date',
                            'er.level4',
                            'er.level4_remarks',
                            'er.level4_approval_date',
                            'er.level5',
                            'er.level5_remarks',
                            'er.level5_approval_date',
                            'er.level6',
                            'er.level6_remarks',
                            'er.level6_approval_date',
                            'er.level7',
                            'er.level7_remarks',
                            'er.level7_approval_date',
                            'er.level8',
                            'er.level8_remarks',
                            'er.level8_approval_date',
                            'er.level9',
                            'er.level9_remarks',
                            'er.level9_approval_date',
                            'er.level10',
                            'er.level10_remarks',
                            'er.level10_approval_date',
                            'er.attachment',
                            'e.emp_name',
                            'lh.emp_id',
                            'lh.level_id',
                            'lh.level_no'
                        )
                        ->where('lh.level_id', auth()->id())
                        ->where($current_level, "P")
                        ->where($previous_level, "A")
                        ->get();

                    $record = '';
                    foreach ($leaves_level as $key => $val) :
                        $record .= '<tr>
                                        <td>' . ++$key . '</td>
                                        <td>' . $val->id . '</td>
                                        <td>' . $val->emp_id . '</td>
                                        <td>' . $val->emp_name . '</td>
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
                                            <button data-toggle="modal" data-target="#responsive-modal" class="btn btn-action waves-effect waves-light btn-success model_img img-responsive" data-resign-id="' . $val->id . '">Action</button>
                                        </td>
                                    </tr>';
                    endforeach;
                }
            }
            return  back()->with(['success' => 'Resignation status updated successfully.']);
        } else if ($checkLevel->level3 == "P") {

            $level_no = 3;
            $post['level3'] = $status;

            if ($remarks == null)  $post['level3_remarks'] = 'N/A';
            else  $post['level3_remarks'] = $remarks;

            $post['level3_approval_date'] = now()->toDateString();

            $query = Resignation::findOrFail($post['id'])->update($post);

            if ($status == 'R') {

                Employee::findOrFail($checkLevel->emp_id)->update(['resign_status' => false]);
            }

            $check_authority = DB::select('select * from LEAVE_HIERARCHY where level_id =' . auth()->id() . ' and emp_id !=' . auth()->id());

            if (!empty($check_authority)) {

                $check_authority = $check_authority[0];
                $level = intval($check_authority->level_no);

                if ($level != 1) {

                    $previous_level = "er.level" . ($level - 1);
                    $current_level  = "er.level" . $level;
                    $leaves_level   = DB::table('resignations as er')
                        ->join('leave_hierarchy as lh', 'er.emp_id', '=', 'lh.emp_id')
                        ->join('employees as e', 'er.emp_id', '=', 'e.emp_id')
                        ->select(
                            'er.id',
                            'er.emp_id',
                            'er.reason',
                            'er.level1',
                            'er.level1_remarks',
                            'er.level1_approval_date',
                            'er.level2',
                            'er.level2_remarks',
                            'er.level2_approval_date',
                            'er.level3',
                            'er.level3_remarks',
                            'er.level3_approval_date',
                            'er.level4',
                            'er.level4_remarks',
                            'er.level4_approval_date',
                            'er.level5',
                            'er.level5_remarks',
                            'er.level5_approval_date',
                            'er.level6',
                            'er.level6_remarks',
                            'er.level6_approval_date',
                            'er.level7',
                            'er.level7_remarks',
                            'er.level7_approval_date',
                            'er.level8',
                            'er.level8_remarks',
                            'er.level8_approval_date',
                            'er.level9',
                            'er.level9_remarks',
                            'er.level9_approval_date',
                            'er.level10',
                            'er.level10_remarks',
                            'er.level10_approval_date',
                            'er.attachment',
                            'e.emp_name',
                            'lh.emp_id',
                            'lh.level_id',
                            'lh.level_no'
                        )
                        ->where('lh.level_id', auth()->id())
                        ->where($current_level, "P")
                        ->where($previous_level, "A")
                        ->get();

                    $record = '';
                    foreach ($leaves_level as $key => $val) :
                        $record .= '<tr>
                                        <td>' . ++$key . '</td>
                                        <td>' . $val->id . '</td>
                                        <td>' . $val->emp_id . '</td>
                                        <td>' . $val->emp_name . '</td>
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
                                            <button data-toggle="modal" data-target="#responsive-modal" class="btn btn-action waves-effect waves-light btn-success model_img img-responsive" data-resign-id="' . $val->id . '">Action</button>
                                        </td>
                                    </tr>';
                    endforeach;
                }
            }
            return  back()->with(['success' => 'Resignation status updated successfully.']);
        } else if ($checkLevel->level4 == "P") {

            $level_no = 4;
            $post['level4'] = $status;

            if ($remarks == null)  $post['level4_remarks'] = 'N/A';
            else  $post['level4_remarks'] = $remarks;

            $post['level4_approval_date'] = now()->toDateString();

            $query = Resignation::findOrFail($post['id'])->update($post);

            if ($status == 'R') {

                Employee::findOrFail($checkLevel->emp_id)->update(['resign_status' => false]);
            }

            $check_authority = DB::select('select * from LEAVE_HIERARCHY where level_id =' . auth()->id() . ' and emp_id !=' . auth()->id());

            if (!empty($check_authority)) {

                $check_authority = $check_authority[0];
                $level = intval($check_authority->level_no);

                if ($level != 1) {

                    $previous_level = "er.level" . ($level - 1);
                    $current_level  = "er.level" . $level;
                    $leaves_level   = DB::table('resignations as er')
                        ->join('leave_hierarchy as lh', 'er.emp_id', '=', 'lh.emp_id')
                        ->join('employees as e', 'er.emp_id', '=', 'e.emp_id')
                        ->select(
                            'er.id',
                            'er.emp_id',
                            'er.reason',
                            'er.level1',
                            'er.level1_remarks',
                            'er.level1_approval_date',
                            'er.level2',
                            'er.level2_remarks',
                            'er.level2_approval_date',
                            'er.level3',
                            'er.level3_remarks',
                            'er.level3_approval_date',
                            'er.level4',
                            'er.level4_remarks',
                            'er.level4_approval_date',
                            'er.level5',
                            'er.level5_remarks',
                            'er.level5_approval_date',
                            'er.level6',
                            'er.level6_remarks',
                            'er.level6_approval_date',
                            'er.level7',
                            'er.level7_remarks',
                            'er.level7_approval_date',
                            'er.level8',
                            'er.level8_remarks',
                            'er.level8_approval_date',
                            'er.level9',
                            'er.level9_remarks',
                            'er.level9_approval_date',
                            'er.level10',
                            'er.level10_remarks',
                            'er.level10_approval_date',
                            'er.attachment',
                            'e.emp_name',
                            'lh.emp_id',
                            'lh.level_id',
                            'lh.level_no'
                        )
                        ->where('lh.level_id', auth()->id())
                        ->where($current_level, "P")
                        ->where($previous_level, "A")
                        ->get();

                    $record = '';
                    foreach ($leaves_level as $key => $val) :
                        $record .= '<tr>
                                        <td>' . ++$key . '</td>
                                        <td>' . $val->id . '</td>
                                        <td>' . $val->emp_id . '</td>
                                        <td>' . $val->emp_name . '</td>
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
                                            <button data-toggle="modal" data-target="#responsive-modal" class="btn btn-action waves-effect waves-light btn-success model_img img-responsive" data-resign-id="' . $val->id . '">Action</button>
                                        </td>
                                    </tr>';
                    endforeach;
                }
            }
            return  back()->with(['success' => 'Resignation status updated successfully.']);
        }
    }

    public function resignListApproved()
    {

        $approve_lists = Resignation::with(['head_employees', 'levels_employees', 'employees' => fn ($q) => $q->where('open_clearance', false)])->select('*')->orderBy('id', 'desc')->get();
        return view('resignation.approvals.hr_resign_list', compact('approve_lists'));
    }

    public function hodApprovedAndRejectedResign(Request $request)
    {

        $data  = [];
        $levelStatus = array();
        $heading = '';
        $status = $request->get('status');

        if ($status == 'A') $heading = 'Approved';
        else $heading = 'Rejected';


        $result = DB::table('leave_hierarchy l')
            ->join('resignations r', 'l.emp_id', 'r.emp_id')
            ->join('employees e', 'l.emp_id', 'e.emp_id')
            ->where('level_id', auth()->id())
            // ->where('r.level'.$i,$status)
            ->get();

        if (count($result) > 0) {

            foreach ($result as $res) {

                if ($res->level_no == 1 && $res->level_id == auth()->id()) {

                    $data[] = $res;
                    array_push($levelStatus, $res->level1);
                } else if ($res->level_no == 2 && $res->level_id == auth()->id()) {

                    $data[] = $res;
                    array_push($levelStatus, $res->level2);
                } else if ($res->level_no == 3 && $res->level_id == auth()->id()) {

                    $data[] = $res;
                    array_push($levelStatus, $res->level3);
                } else if ($res->level_no == 4 && $res->level_id == auth()->id()) {

                    $data[] = $res;
                    array_push($levelStatus, $res->level4);
                } else if ($res->level_no == 5 && $res->level_id == auth()->id()) {

                    $data[] = $res;
                    array_push($levelStatus, $res->level5);
                }
            }

            // }
        }

        if ($status == 'A') return view('resignation.approvals.hod_resign_approved', compact('data', 'heading', 'levelStatus'));

        elseif ($status == 'R') return view('resignation.approvals.hod_resign_rejected', compact('data', 'heading', 'levelStatus'));
    }
}
