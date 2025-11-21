<?php

namespace App\Http\Services;

use Illuminate\Http\Request;
use Carbon\Carbon;
use Elibyy\TCPDF\Facades\TCPDF;
use App\Models\{
    ClearanceEmployee,
    ClearanceQuestion,
    ClearanceHierarchy,
    Employee,
    Department
};

use DB,Str;

class ClearanceService
{

    public function getLevelsAuth($emp_id, $level)
    {
        $res = ClearanceHierarchy::with('employees_to')->where('emp_id',$emp_id)->where('level_no',$level)->first();
    
        if (!empty($res)) {
            return $res->employees_to->emp_name;

        } else {
            return "NA";
        }
    }

    public function getHodLevelStatus($emp_id, $level,$status = "P") {
      
      
        if ($level != 1) {
            
            $previous_level = "ce.level" . ($level - 1);
            $current_level = "ce.level" . $level;

            return  DB::table('CLEARANCE_EMPLOYEES as ce')
                    ->join('CLEARANCE_HIERARCHIES as ch', 'ce.emp_id', '=', 'ch.emp_id')
                    ->join('employees as e', 'ce.emp_id', '=', 'e.emp_id')
                    ->select('ce.id','ce.emp_id','ce.father_name', 
                        'ce.level1', 'ce.level1_remarks', 'ce.level1_approval_date',
                        'ce.level2', 'ce.level2_remarks', 'ce.level2_approval_date',
                        'ce.level3', 'ce.level3_remarks', 'ce.level3_approval_date',
                        'ce.level4', 'ce.level4_remarks', 'ce.level4_approval_date', 
                        'ce.level5', 'ce.level5_remarks', 'ce.level5_approval_date',
                        'ce.level6', 'ce.level6_remarks', 'ce.level6_approval_date', 
                        'ce.level7', 'ce.level7_remarks', 'ce.level7_approval_date',
                        'ce.level8', 'ce.level8_remarks', 'ce.level8_approval_date', 
                        'ce.level9', 'ce.level9_remarks', 'ce.level9_approval_date',
                        'ce.level10', 'ce.level10_remarks', 'ce.level10_approval_date',
                        'e.emp_name',
                        'ch.emp_id', 'ch.level_id', 'ch.level_no')
                    ->where('ch.level_id', '=', $emp_id)
                    ->where($previous_level, '=', "A")
                    ->where($current_level, '=', $status)
                    ->where('ch.level_no', '=', $level)
                    ->get();
                  
        }
        else if($level == 1) {

            $current_level = "ce.level" . $level;
            $hod_team_level_1 = collect([]);
            $hod_team_level = DB::table('CLEARANCE_EMPLOYEES as ce')
                            ->join('CLEARANCE_HIERARCHIES as ch', 'ce.emp_id', '=', 'ch.emp_id')
                            ->join('employees as e', 'ce.emp_id', '=', 'e.emp_id')
                            ->select('ce.id','ce.emp_id','ce.father_name', 
                                'ce.level1', 'ce.level1_remarks', 'ce.level1_approval_date',
                                'ce.level2', 'ce.level2_remarks', 'ce.level2_approval_date',
                                'ce.level3', 'ce.level3_remarks', 'ce.level3_approval_date',
                                'ce.level4', 'ce.level4_remarks', 'ce.level4_approval_date', 
                                'ce.level5', 'ce.level5_remarks', 'ce.level5_approval_date',
                                'ce.level6', 'ce.level6_remarks', 'ce.level6_approval_date', 
                                'ce.level7', 'ce.level7_remarks', 'ce.level7_approval_date',
                                'ce.level8', 'ce.level8_remarks', 'ce.level8_approval_date', 
                                'ce.level9', 'ce.level9_remarks', 'ce.level9_approval_date',
                                'ce.level10', 'ce.level10_remarks', 'ce.level10_approval_date',
                                'e.emp_name',
                                'ch.emp_id', 'ch.level_id', 'ch.level_no')
                            ->where('ch.level_id', '=', $emp_id)
                            ->where($current_level, '=', $status)
                            ->where('ch.level_no', '=', $level)
                            ->get();
                           
            foreach ($hod_team_level as $key => $value)
                if($value->level_no == 1)
                    $hod_team_level_1[$key]=$value;

            return $hod_team_level_1;

        }
    }

    public function getEachHodLevels($checkStatusLevel,$status,$post = array()) {
        
        if ($checkStatusLevel->level1 == "P") {
            
            $level_no = 1;
            ($status == 'R') ? $setStatus = 'Not Cleared' : $setStatus = 'Cleared'; 
            (!empty($post['remarks'])) ? $setRemark = $post['remarks'] : $setRemark = ''; 


            if($status == "R") $post['LEVEL1'] = $status;

            else  $post['LEVEL1'] = $status;

            $post['LEVEL1_APPROVAL_DATE'] = now()->toDateString();
            
            $data = ClearanceEmployee::findOrFail($post['id']);
           
            if ($data){

                $data->level1 = $post['LEVEL1'];
                $data->level1_remarks = $setRemark;
                $data->level1_approval_date = $post['LEVEL1_APPROVAL_DATE'];
                $data->save();
                $emp_hierarchy = ClearanceHierarchy::where('emp_id',$post['emp_id'])->where('level_id',$post['level_id'])->first();
                if($emp_hierarchy)$emp_hierarchy->status = $setStatus;
                $emp_hierarchy->save();
                return true;
            } 
            return false;
        } 
        else if ($checkStatusLevel->level2 == "P") {
            
            $level_no = 2;
            ($status == 'R') ? $setStatus = 'Not Cleared' : $setStatus = 'Cleared'; 
            (!empty($post['remarks'])) ? $setRemark = $post['remarks'] : $setRemark = ''; 

            if($status == "R") $post['LEVEL2'] = $status;

            else  $post['LEVEL2'] = $status;

            $post['LEVEL2_APPROVAL_DATE'] = now()->toDateString();
            
            $data = ClearanceEmployee::findOrFail($post['id']);
        
            if ($data){

                $data->level2 = $post['LEVEL2'];
                $data->level2_remarks = $setRemark;
                $data->level2_approval_date = $post['LEVEL2_APPROVAL_DATE'];
                $data->save();
                $emp_hierarchy = ClearanceHierarchy::where('emp_id',$post['emp_id'])->where('level_id',$post['level_id'])->first();
                if($emp_hierarchy)  $emp_hierarchy->status = $setStatus;
                $emp_hierarchy->save();
                return true;
            } 
            return false;
        } 
        else if ($checkStatusLevel->level3 == "P") {
            
            $level_no = 3;
            ($status == 'R') ? $setStatus = 'Not Cleared' : $setStatus = 'Cleared'; 
            (!empty($post['remarks'])) ? $setRemark = $post['remarks'] : $setRemark = ''; 

            if($status == "R") $post['LEVEL3'] = $status;

            else  $post['LEVEL3'] = $status;

            $post['LEVEL3_APPROVAL_DATE'] = now()->toDateString();
            
            $data = ClearanceEmployee::findOrFail($post['id']);
        
            if ($data){

                $data->level3 = $post['LEVEL3'];
                $data->level3_remarks = $setRemark;
                $data->level3_approval_date = $post['LEVEL3_APPROVAL_DATE'];
                $data->save();
                $emp_hierarchy = ClearanceHierarchy::where('emp_id',$post['emp_id'])->where('level_id',$post['level_id'])->first();
                if($emp_hierarchy)  $emp_hierarchy->status = $setStatus;
                $emp_hierarchy->save();
                return true;
            } 
            return false;
        } 
        else if ($checkStatusLevel->level4 == "P") {
            
            $level_no = 4;
            ($status == 'R') ? $setStatus = 'Not Cleared' : $setStatus = 'Cleared'; 
            (!empty($post['remarks'])) ? $setRemark = $post['remarks'] : $setRemark = ''; 

            if($status == "R") $post['LEVEL4'] = $status;

            else  $post['LEVEL4'] = $status;

            $post['LEVEL4_APPROVAL_DATE'] = now()->toDateString();
            
            $data = ClearanceEmployee::findOrFail($post['id']);
        
            if ($data){

                $data->level4 = $post['LEVEL4'];
                $data->level4_remarks = $setRemark;
                $data->level4_approval_date = $post['LEVEL4_APPROVAL_DATE'];
                $data->save();
                $emp_hierarchy = ClearanceHierarchy::where('emp_id',$post['emp_id'])->where('level_id',$post['level_id'])->first();
                if($emp_hierarchy)  $emp_hierarchy->status = $setStatus;
                $emp_hierarchy->save();
                return true;
            } 
            return false;
        } 
        else if ($checkStatusLevel->level5 == "P") {
            
            $level_no = 5;
            ($status == 'R') ? $setStatus = 'Not Cleared' : $setStatus = 'Cleared'; 
            (!empty($post['remarks'])) ? $setRemark = $post['remarks'] : $setRemark = ''; 

            if($status == "R") $post['LEVEL5'] = $status;

            else  $post['LEVEL5'] = $status;

            $post['LEVEL5_APPROVAL_DATE'] = now()->toDateString();
            
            $data = ClearanceEmployee::findOrFail($post['id']);
        
            if ($data){

                $data->level5 = $post['LEVEL5'];
                $data->level5_remarks = $setRemark;
                $data->level5_approval_date = $post['LEVEL5_APPROVAL_DATE'];
                $data->save();
                $emp_hierarchy = ClearanceHierarchy::where('emp_id',$post['emp_id'])->where('level_id',$post['level_id'])->first();
                if($emp_hierarchy)  $emp_hierarchy->status = $setStatus;
                $emp_hierarchy->save();
                return true;
            } 
            return false;
        } 
        else if ($checkStatusLevel->level6 == "P") {
            
            $level_no = 6;
            ($status == 'R') ? $setStatus = 'Not Cleared' : $setStatus = 'Cleared'; 
            (!empty($post['remarks'])) ? $setRemark = $post['remarks'] : $setRemark = ''; 

            if($status == "R") $post['LEVEL6'] = $status;

            else  $post['LEVEL6'] = $status;

            $post['LEVEL6_APPROVAL_DATE'] = now()->toDateString();
            
            $data = ClearanceEmployee::findOrFail($post['id']);
        
            if ($data){

                $data->level6 = $post['LEVEL6'];
                $data->level6_remarks = $setRemark;
                $data->level6_approval_date = $post['LEVEL6_APPROVAL_DATE'];
                $data->save();
                $emp_hierarchy = ClearanceHierarchy::where('emp_id',$post['emp_id'])->where('level_id',$post['level_id'])->first();
                if($emp_hierarchy)  $emp_hierarchy->status = $setStatus;
                $emp_hierarchy->save();
                return true;
            } 
            return false;
        } 
        else if ($checkStatusLevel->level7 == "P") {
            
            $level_no = 7;
            ($status == 'R') ? $setStatus = 'Not Cleared' : $setStatus = 'Cleared'; 
            (!empty($post['remarks'])) ? $setRemark = $post['remarks'] : $setRemark = ''; 

            if($status == "R") $post['LEVEL7'] = $status;

            else  $post['LEVEL7'] = $status;

            $post['LEVEL7_APPROVAL_DATE'] = now()->toDateString();
            
            $data = ClearanceEmployee::findOrFail($post['id']);
        
            if ($data){

                $data->level7 = $post['LEVEL7'];
                $data->level7_remarks = $setRemark;
                $data->level7_approval_date = $post['LEVEL7_APPROVAL_DATE'];
                $data->save();
                $emp_hierarchy = ClearanceHierarchy::where('emp_id',$post['emp_id'])->where('level_id',$post['level_id'])->first();
                if($emp_hierarchy)  $emp_hierarchy->status = $setStatus;
                $emp_hierarchy->save();
                return true;
            } 
            return false;
        } 
        else if ($checkStatusLevel->level8 == "P") {
            
            $level_no = 8;
            ($status == 'R') ? $setStatus = 'Not Cleared' : $setStatus = 'Cleared'; 
            (!empty($post['remarks'])) ? $setRemark = $post['remarks'] : $setRemark = ''; 

            if($status == "R") $post['LEVEL8'] = $status;

            else  $post['LEVEL8'] = $status;

            $post['LEVEL8_APPROVAL_DATE'] = now()->toDateString();
            
            $data = ClearanceEmployee::findOrFail($post['id']);
        
            if ($data){

                $data->level8 = $post['LEVEL8'];
                $data->level8_remarks = $setRemark;
                $data->level8_approval_date = $post['LEVEL8_APPROVAL_DATE'];
                $data->save();
                $emp_hierarchy = ClearanceHierarchy::where('emp_id',$post['emp_id'])->where('level_id',$post['level_id'])->first();
                if($emp_hierarchy)  $emp_hierarchy->status = $setStatus;
                $emp_hierarchy->save();
                return true;
            } 
            return false;
        } 
        else if ($checkStatusLevel->level9 == "P") {
            
            $level_no = 9;
            ($status == 'R') ? $setStatus = 'Not Cleared' : $setStatus = 'Cleared'; 
            (!empty($post['remarks'])) ? $setRemark = $post['remarks'] : $setRemark = ''; 

            if($status == "R") $post['LEVEL9'] = $status;

            else  $post['LEVEL9'] = $status;

            $post['LEVEL9_APPROVAL_DATE'] = now()->toDateString();
            
            $data = ClearanceEmployee::findOrFail($post['id']);
        
            if ($data){

                $data->level9 = $post['LEVEL9'];
                $data->level9_remarks = $setRemark;
                $data->level9_approval_date = $post['LEVEL9_APPROVAL_DATE'];
                $data->save();
                $emp_hierarchy = ClearanceHierarchy::where('emp_id',$post['emp_id'])->where('level_id',$post['level_id'])->first();
                if($emp_hierarchy)  $emp_hierarchy->status = $setStatus;
                $emp_hierarchy->save();
                return true;
            } 
            return false;
        } 
        else if ($checkStatusLevel->level10 == "P") {
            
            $level_no = 10;
            ($status == 'R') ? $setStatus = 'Not Cleared' : $setStatus = 'Cleared'; 
            (!empty($post['remarks'])) ? $setRemark = $post['remarks'] : $setRemark = ''; 

            if($status == "R") $post['LEVEL10'] = $status;

            else  $post['LEVEL10'] = $status;

            $post['LEVEL10_APPROVAL_DATE'] = now()->toDateString();
            
            $data = ClearanceEmployee::findOrFail($post['id']);
        
            if ($data){

                $data->level10 = $post['LEVEL10'];
                $data->level10_remarks = $setRemark;
                $data->level10_approval_date = $post['LEVEL10_APPROVAL_DATE'];
                $data->save();
                $emp_hierarchy = ClearanceHierarchy::where('emp_id',$post['emp_id'])->where('level_id',$post['level_id'])->first();
                if($emp_hierarchy)  $emp_hierarchy->status = $setStatus;
                $emp_hierarchy->save();
                return true;
            } 
            return false;
        } 
        
    }
}