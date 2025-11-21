<?php

namespace App\Http\Controllers\Hostel;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Students\StudentEnrollment;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class ApplyMonthlyPackageController extends Controller
{
    //
    public function index()
    {
        return view('hostel.monthly_package.apply_monthly_package');
    }
    public function MonthlyApplyPackage(Request $request)
{
    // Get user info from the session
    $userinfo = session()->get('userinfo');

    // Retrieve all students with hostel enrollment
    $enrollments = DB::table('students_enrollment')
        ->whereNotNull('hostel_id')
        ->where('hostel_status', 'Active')
        ->get();

    if (isset($request->searchmonth)) {
        // Process the request
        $for_month = date('Y-m-d', strtotime($request->searchmonth . '-01'));
        foreach ($enrollments as $enrollment) {
            // Fetch the student's package details
            $package = DB::table('student_hostel_monthly_package')
                ->where('student_id', $enrollment->student_id)
                ->first();

            // Fetch the class code details
            $class_code = DB::table('main_class_codes')
                ->where('class_code_id', $enrollment->class_code_id)
                ->first();

            // Ensure package and class_code exist
            if ($package && $class_code) {
                DB::table('student_hostel_fee')->insert([
                    'student_id' => $enrollment->student_id,
                    'semester_id' => $class_code->semester_id,
                    'for_month' => $for_month,
                    'installment_no' => 1, // Adjust this dynamically if needed
                    'month' => $for_month,
                    'detail_account_id' => $package->detail_account_id,
                    'amount' => $package->amount,
                    'entry_user' => $userinfo->emp_id,
                    'entry_date' => date('Y-m-d'),
                    'remarks' => 'Hostel Fee Of ' . date('F', strtotime($request->searchmonth))
                ]);
            }
        }
    }

    return redirect()->back()->with('success', 'Hostel Monthly Package Applied successfully');
}

}
