<?php

namespace App\Http\Controllers;

use Auth;
use Carbon\Carbon;
use DB;
use Illuminate\Http\Request;

class MedalAwardController extends Controller
{
    //

    public function index($id)
    {
        $data = DB::table('medal_awards')
        ->where('medal_awards.id',$id)
        ->join('students_enrollment','students_enrollment.student_id','=','medal_awards.student_id')
        ->first();

        $list = DB::table('medal_award_documents')
        ->where('medal_award_documents.award_id',   $id)
        ->join('medal_award_domains','medal_award_domains.id','=','medal_award_documents.achievement_type')
        ->select('medal_award_documents.*','medal_award_domains.domain_title')
        ->get();
        return view('oric.medalaward',compact('data','list'));
    }

    public function list()
    {
        
        $list = DB::table('medal_awards')
        ->join('students_enrollment','students_enrollment.student_id','=','medal_awards.student_id')
        ->join('students_enrollment_report','students_enrollment_report.student_id','=','medal_awards.student_id')
        ->select('medal_awards.*','students_enrollment.student_name','students_enrollment_report.project','students_enrollment_report.faculty','students_enrollment_report.program')
        ->get();
        return view('oric.medallist',compact('list'));
    }
    public function submitAchievement(Request $request)
    {
        try {
            // dd( $request->all());
            DB::beginTransaction();
            // Fetch CGPA values
          
            if($request->skills > 30 || $request->interview > 10 )
            {
                return response()->json([
                    'status' => false,
                    'msg' => 'value cannot be more the total marks'
                ]);
            }

            $check = DB::table('medal_award_scores')->where('marks_by',Auth::user()->emp_id)->where('award_id',$request->award_id)->first();
            if(isset($check))
            {
                return response()->json([
                    'status' => false,
                    'msg' => 'You have already entered the marks'
                ]);
            }

            // dd( $request->all());

           
                # code...
                DB::table('medal_award_scores')->insert([
                   'award_id' => $request->award_id,
                   'interview_marks' => $request->interview,
                   'skill_marks' => $request->skills,
                   'marks_by' => Auth::user()->emp_id,
                   'created_at' => Carbon::now()
                ]);
            
            // Update Achievement Marks
          
    
            DB::commit();
    
            return response()->json([
                'status' => true,
                'data' => Auth::user()->emp_name,
                'msg' => 'marks uploaded successfully!',
            ]);
    
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => false,
                'msg' => 'Something went wrong! ' . $e->getMessage()
            ]);
        }
    }
    
}
