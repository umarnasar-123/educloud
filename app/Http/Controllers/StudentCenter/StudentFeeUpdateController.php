<?php

namespace App\Http\Controllers\StudentCenter;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Students\StudentEnrollment;
use Session;
use Auth;
use View;
use PDF;
use Carbon\Carbon;

class StudentFeeUpdateController extends Controller
{
    public function update_all_std_fee()
    {
        $data = "";
        $semester = "";
        $student_id = "";
        return view('student_center.update_all_std_fee.update_all_std_fee', compact('data', 'student_id', 'semester'));
    }

    public function update_all_std_fee_getlist(Request $request)
    {
        // dd($request);

        $class_code = $request->input('class_code');
        $semester_1 = $request->input('semester_1');
        $semester_2 = $request->input('semester_2');
        $fee_per = $request->input('fee_per');

        $logged_in_user = Auth::user()->emp_id;

        $student_fee_list = DB::table('student_semester_fee')
            ->join('students_enrollment_report', 'student_semester_fee.student_id', '=', 'students_enrollment_report.student_id')
            ->join('semesters', 'student_semester_fee.semester_id', '=', 'semesters.semester_id')
            ->where('students_enrollment_report.class_code_id', $class_code)
            ->where('students_enrollment_report.status', 'Active')
            ->where('student_semester_fee.detail_account_id', '2')
            ->where(function ($query) use ($semester_1, $semester_2) {
                $query->where('student_semester_fee.semester_id', $semester_1)
                    ->orWhere('student_semester_fee.semester_id', $semester_2);
            })
            ->select('students_enrollment_report.*', 'student_semester_fee.*', 'semesters.semester_name')
            ->orderBy('student_semester_fee.student_id', 'asc')
            ->orderBy('student_semester_fee.semester_id', 'asc')
            ->get();
        // ->where('student_semester_fee.semester_id',$semester_1)
        // ->orwhere('student_semester_fee.semester_id',$semester_2)

        $data = [];
        foreach ($student_fee_list as $item) {
            $new_semester_amount_c = $item->amount * $fee_per / 100;
            $new_semester_amount = $new_semester_amount_c + $item->amount;
            $roundedValue = (int) round($new_semester_amount);
            $data[] = [
                'student_id' => $item->student_id,
                'student_name' => $item->student_name,
                'semester_name' => $item->semester_name,
                'old_semester_amount' => $item->amount,
                'new_semester_amount' => $roundedValue
            ];
        }
        // dd($data,$student_fee_list);

        $btnforupdatefeepkg = '';
        $btnforupdatefeepkg .= '<form id="update-fee-form" method="GET" action="' . route('update-all-std-fee-package-update') . '">';
        $btnforupdatefeepkg .= '<input type="hidden" name="class_code" value="' . $class_code . '">';
        $btnforupdatefeepkg .= '<input type="hidden" name="semester_1" value="' . $semester_1 . '">';
        $btnforupdatefeepkg .= '<input type="hidden" name="semester_2" value="' . $semester_2 . '">';
        $btnforupdatefeepkg .= '<input type="hidden" name="fee_per" value="' . $fee_per . '">';
        $btnforupdatefeepkg .= '<button type="submit" class="btn btn-primary">Update Fee Package</button>';
        $btnforupdatefeepkg .= '</form>';

        if ($data == null) {
            $btnforupdatefeepkg = '';
        }

        return response()->json([
            'student_data' => $data,
            'btnforupdatefeepkg' => $btnforupdatefeepkg,
        ]);
    }



    public function update_all_std_fee_update(Request $request)
    {
        // dd($request);

        $class_code = $request->input('class_code');
        $semester_1 = $request->input('semester_1');
        $semester_2 = $request->input('semester_2');
        $fee_per = $request->input('fee_per');

        $student_fee_list = DB::table('student_semester_fee')
            ->join('students_enrollment_report', 'student_semester_fee.student_id', '=', 'students_enrollment_report.student_id')
            ->join('semesters', 'student_semester_fee.semester_id', '=', 'semesters.semester_id')
            ->where('students_enrollment_report.class_code_id', $class_code)
            ->where('students_enrollment_report.status', 'Active')
            ->where('student_semester_fee.detail_account_id', '2')
            ->where(function ($query) use ($semester_1, $semester_2) {
                $query->where('student_semester_fee.semester_id', $semester_1)
                    ->orWhere('student_semester_fee.semester_id', $semester_2);
            })
            ->select('students_enrollment_report.*', 'student_semester_fee.*', 'semesters.semester_name')
            ->orderBy('student_semester_fee.student_id', 'asc')
            ->orderBy('student_semester_fee.semester_id', 'asc')
            ->get();
        // ->where('student_semester_fee.semester_id',$semester_1)
        // ->orwhere('student_semester_fee.semester_id',$semester_2)

        $data = [];
        foreach ($student_fee_list as $item) {
            $new_semester_amount_c = $item->amount * $fee_per / 100;
            $new_semester_amount = $new_semester_amount_c + $item->amount;
            $roundedValue = (int) round($new_semester_amount);
            // $data[]=DB::table('student_semester_fee')->where('student_id',$item->student_id)
            // ->where('semester_id',$item->semester_id)
            // ->where('detail_account_id','2')->first();


            $data[] = DB::table('student_semester_fee')->where('student_id', $item->student_id)
                ->where('semester_id', $item->semester_id)
                ->where('detail_account_id', '2')->update([
                    'amount' => $roundedValue
                ]);
        }

        // dd($data,$student_fee_list);

        return back()->with('status', 'Student Fee Package Updated Successfully');
    }


    // Crhr Fee Update

    public function update_all_std_crhr_fee()
    {
        $data = "";
        $semester = "";
        $student_id = "";
        return view('student_center.update_all_std_fee.update_all_std_crhr_fee', compact('data', 'student_id', 'semester'));
    }

    public function update_all_std_crhr_fee_getlist(Request $request)
    {
        // dd($request);
        $class_code = $request->input('class_code');
        $fee_per = $request->input('fee_per');

        $logged_in_user = Auth::user()->emp_id;

        $student_crhr_fee_list = DB::table('students_enrollment_report')
            ->where('class_code_id', $class_code)
            ->where('status', 'Active')
            ->orderBy('student_id', 'asc')
            ->get();
$student_crhr_fee_list = fetchLowercaseResults($student_crhr_fee_list);

        $data = [];
        foreach ($student_crhr_fee_list as $item) {
            $new_crhr_amount_c = $item->per_crhr_fee * $fee_per / 100;
            $new_crhr_amount = $new_crhr_amount_c + $item->per_crhr_fee;
            $roundedValue_crhr_amount = (int) round($new_crhr_amount);

            $new_perpaper_amount_c = $item->per_paper_fee * $fee_per / 100;
            $new_perpaper_amount = $new_perpaper_amount_c + $item->per_paper_fee;
            $roundedValue_perpaper_amount = (int) round($new_perpaper_amount);
            $data[] = [
                'student_id' => $item->student_id,
                'student_name' => $item->student_name,
                'old_per_crhr_fee' => $item->per_crhr_fee,
                'new_per_crhr_fee' => $roundedValue_crhr_amount,
                'old_per_paper_fee' => $item->per_paper_fee,
                'new_per_paper_fee' => $roundedValue_perpaper_amount
            ];
        }
        // dd($data,$student_fee_list);

        $btnforupdatefeepkg = '';
        $btnforupdatefeepkg .= '<form id="update-fee-form" method="GET" action="' . route('update-all-std-crhr-fee-package-update') . '">';
        $btnforupdatefeepkg .= '<input type="hidden" name="class_code" value="' . $class_code . '">';
        $btnforupdatefeepkg .= '<input type="hidden" name="fee_per" value="' . $fee_per . '">';
        $btnforupdatefeepkg .= '<button type="submit" class="btn btn-primary">Update Crhr Fee Package</button>';
        $btnforupdatefeepkg .= '</form>';

        if ($data == null) {
            $btnforupdatefeepkg = '';
        }

        return response()->json([
            'student_data' => $data,
            'btnforupdatefeepkg' => $btnforupdatefeepkg,
        ]);
    }



    public function update_all_std_crhr_fee_update(Request $request)
    {

        // dd($request);
        $class_code = $request->input('class_code');
        $fee_per = $request->input('fee_per');

        $logged_in_user = Auth::user()->emp_id;

        $student_crhr_fee_list = DB::table('students_enrollment_report')
            ->where('class_code_id', $class_code)
            ->where('status', 'Active')
            ->orderBy('student_id', 'asc')
            ->get();
        $data = [];
        foreach ($student_crhr_fee_list as $item) {
            $new_crhr_amount_c = $item->per_crhr_fee * $fee_per / 100;
            $new_crhr_amount = $new_crhr_amount_c + $item->per_crhr_fee;
            $roundedValue_crhr_amount = (int) round($new_crhr_amount);

            $new_perpaper_amount_c = $item->per_paper_fee * $fee_per / 100;
            $new_perpaper_amount = $new_perpaper_amount_c + $item->per_paper_fee;
            $roundedValue_perpaper_amount = (int) round($new_perpaper_amount);

            // $data[]=DB::table('students_enrollment')->where('student_id',$item->student_id)->first();


            $data[] = DB::table('students_enrollment')->where('student_id', $item->student_id)
                ->update([
                    'per_crhr_fee' => $roundedValue_crhr_amount,
                    'per_paper_fee' => $roundedValue_perpaper_amount,
                ]);
        }

        // dd($data,$student_crhr_fee_list);

        return back()->with('status', 'Student Crhr Fee Updated Successfully');
    }

    // Per Crhr Fee Not Reflect 
    public function per_crhr_all_std_fee()
    {
        $data = "";
        $semester = "";
        $student_id = "";
        return view('student_center.update_all_std_fee.per_crhr_all_std_fee', compact('data', 'student_id', 'semester'));
    }

    public function per_crhr_all_std_fee_update(Request $request)
    {

        $class_code = $request->input('class_code');
        $offer_type = $request->input('offer_type_1');
        $per_crhr_fee = $request->input('per_crhr_fee');
        $req_type = $request->input('req_type_1');
       
        $lockFinancialYearForm = DB::table('lock_packages_and_transactions')->select('*')->first();
        $lock_year_date = date('Y-m-d', strtotime($lockFinancialYearForm->lock_date));
        $today = Carbon::today();
        $cutoffDate = ($today->gt(Carbon::create($today->year, 6, 30)))
            ? Carbon::create($today->year, 6, 30)
            : Carbon::create($today->year - 1, 6, 30);

        $cutoffDate_1 = $cutoffDate->format('Y-m-d');
        // dd($request);

        $logged_in_user = Auth::user()->emp_id;

        $results = DB::select("SELECT
        a.*,(select credit_hrs from courses where course_id=a.course_id) as crhrs
     FROM STUDENT_COURSE_REGISTERATION a
     WHERE
         (SELECT offer_type FROM course_offering WHERE offer_id = a.base_offer_id) = '".$offer_type."'
         and (select class_code_id from students_enrollment_report where student_id=a.student_id) IN (
            '".$class_code."'
         )");


    // dd($results);


    // $data=[];

    $amount_enter=$per_crhr_fee;
    foreach ($results as $key => $value) {
        // $amount_enter=0;
        if ($req_type=="1") {
            $v_new_amount=$amount_enter * $value->crhrs;
        } else {
            $v_new_amount=$amount_enter;
        }
        

        // $data['info'][$key]='Student ID: ' . $value->student_id .' Old Amount: ' . $value->amount.' New Amount: ' . round($v_new_amount);
        // $data['other'][$key]=DB::table('STUDENT_COURSE_REGISTERATION')->where(['offer_no'=>$value->offer_no,'student_id'=>$value->student_id])->first();

        // Update the amount column in the STUDENT_COURSE_REGISTERATION table
        
        //  ->where(['offer_no' => $value->offer_no, 'student_id' => $value->student_id])
     DB::table('STUDENT_COURSE_REGISTERATION')
     ->where('offer_no', $value->offer_no)
     ->where('student_id', $value->student_id)
     ->where('trans_date', '>', $cutoffDate_1)
     ->where('trans_date', '>', $lock_year_date)
     ->update(['amount' => $v_new_amount]);

    }

    // dd($data);

if ($req_type=="1") {
    $std_data= DB::table('students_enrollment')->where('class_code_id', $class_code)
        ->update([
            'per_crhr_fee' => $per_crhr_fee,
            'per_paper_fee' => 0
        ]);
} else {
    $std_data= DB::table('students_enrollment')->where('class_code_id', $class_code)
    ->update([
        'per_crhr_fee' => 0,
        'per_paper_fee' => $per_crhr_fee
    ]);
}

        

        // dd($data,$student_crhr_fee_list);

        return back()->with('status', 'Student Crhr Fee Updated Successfully');
    }
}
