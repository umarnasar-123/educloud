<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class EmployeePayrollAttendanceController extends Controller
{
    public function EmployeePayrollAttendance()
    {
        return view('employee_payroll_attendance.employee_payroll_attendance');
    }

    // public function employeePayrollAttendanceRun(Request $request)
    // {
    //     $message = 'Employee Payroll Attendance Has Been Done';

    //     $request->validate([
    //         'from_date' => 'required|date',
    //         'to_date' => 'required|date|after_or_equal:from_date',
    //     ]);

    //     $fromDate = date('Y-m-d', strtotime($request->from_date));
    //     $toDate = date('Y-m-d', strtotime($request->to_date));

    //     $employeePayrollAttendanceDelete = DB::table('backup_employee_attendance_status')
    //         ->whereBetween('attend_date', [
    //             $fromDate,
    //             $toDate
    //         ])->delete();

    //     $employeePayrollAttendanceInsert = DB::table('backup_employee_attendance_status')
    //         ->insertUsing(
    //             [
    //                 'EMP_ID',
    //                 'ATTEND_DATE',
    //                 'TIME_IN',
    //                 'TIME_OUT',
    //                 'CURRENT_TIME_IN',
    //                 'CURRENT_TIME_OUT',
    //                 'UPDATED_BY',
    //                 'EXTRA_HRS',
    //                 'SHORT_HRS',
    //                 'CASUAL_LEAVE',
    //                 'EARNED_LEAVE',
    //                 'MATERNITY_LEAVE_WP',
    //                 'HAJJ_LEAVE',
    //                 'STUDY_LEAVE_WP',
    //                 'STUDY_LEAVE_WOP',
    //                 'LEAVE_WOP',
    //                 'OFFICIAL_DUTY_LEAVE',
    //                 'COMPENSATORY_LEAVE',
    //                 'EXTRA_DAYS',
    //                 'ATTENDANCE_STATUS'
    //             ],
    //             DB::table('employee_attendance_status')
    //                 ->select(
    //                     'EMP_ID',
    //                     'ATTEND_DATE',
    //                     'TIME_IN',
    //                     'TIME_OUT',
    //                     'CURRENT_TIME_IN',
    //                     'CURRENT_TIME_OUT',
    //                     'UPDATED_BY',
    //                     'EXTRA_HRS',
    //                     'SHORT_HRS',
    //                     'CASUAL_LEAVE',
    //                     'EARNED_LEAVE',
    //                     'MATERNITY_LEAVE_WP',
    //                     'HAJJ_LEAVE',
    //                     'STUDY_LEAVE_WP',
    //                     'STUDY_LEAVE_WOP',
    //                     'LEAVE_WOP',
    //                     'OFFICIAL_DUTY_LEAVE',
    //                     'COMPENSATORY_LEAVE',
    //                     'EXTRA_DAYS',
    //                     'ATTENDANCE_STATUS'
    //                 )
    //                 ->whereBetween('ATTEND_DATE', [$fromDate, $toDate])
    //         );
    //     return response()->json(['success' => true, 'message' => $message]);
    // }

    // public function employeePayrollAttendanceRun(Request $request)
    // {
    //     $request->validate([
    //         'from_date' => 'required|date',
    //         'to_date' => 'required|date|after_or_equal:from_date',
    //     ]);

    //     $fromDate = Carbon::parse($request->from_date)->format('Y-m-d');
    //     $toDate = Carbon::parse($request->to_date)->format('Y-m-d');

    //     $columns = [
    //         'EMP_ID',
    //         'ATTEND_DATE',
    //         'TIME_IN',
    //         'TIME_OUT',
    //         'CURRENT_TIME_IN',
    //         'CURRENT_TIME_OUT',
    //         'UPDATED_BY',
    //         'EXTRA_HRS',
    //         'SHORT_HRS',
    //         'CASUAL_LEAVE',
    //         'EARNED_LEAVE',
    //         'MATERNITY_LEAVE_WP',
    //         'HAJJ_LEAVE',
    //         'STUDY_LEAVE_WP',
    //         'STUDY_LEAVE_WOP',
    //         'LEAVE_WOP',
    //         'OFFICIAL_DUTY_LEAVE',
    //         'COMPENSATORY_LEAVE',
    //         'EXTRA_DAYS',
    //         'ATTENDANCE_STATUS'
    //     ];

    //     try {
    //         DB::transaction(function () use ($fromDate, $toDate, $columns) {
    //             DB::table('backup_employee_attendance_status')
    //                 ->whereBetween('attend_date', [$fromDate, $toDate])
    //                 ->delete();

    //             DB::table('backup_employee_attendance_status')
    //                 ->insertUsing(
    //                     $columns,
    //                     DB::table('employee_attendance_status')
    //                         ->select($columns)
    //                         ->whereBetween('ATTEND_DATE', [$fromDate, $toDate])
    //                 );
    //         });

    //         return response()->json(['success' => true, 'message' => 'Employee Payroll Attendance Has Been Done']);
    //     } catch (\Exception $e) {
    //         Log::error('Error in employeePayrollAttendanceRun: ' . $e->getMessage());
    //         return response()->json(['success' => false, 'message' => 'An error occurred while processing attendance'], 500);
    //     }
    // }

    public function employeePayrollAttendanceRun(Request $request)
    {
        $request->validate([
            'from_date' => 'required|date',
            'to_date' => 'required|date|after_or_equal:from_date',
        ]);

        $fromDate = Carbon::parse($request->from_date)->format('Y-m-d');
        $toDate = Carbon::parse($request->to_date)->format('Y-m-d');

        $columns = [
            'EMP_ID',
            'ATTEND_DATE',
            'TIME_IN',
            'TIME_OUT',
            'CURRENT_TIME_IN',
            'CURRENT_TIME_OUT',
            'UPDATED_BY',
            'EXTRA_HRS',
            'SHORT_HRS',
            'CASUAL_LEAVE',
            'EARNED_LEAVE',
            'MATERNITY_LEAVE_WP',
            'HAJJ_LEAVE',
            'STUDY_LEAVE_WP',
            'STUDY_LEAVE_WOP',
            'LEAVE_WOP',
            'OFFICIAL_DUTY_LEAVE',
            'COMPENSATORY_LEAVE',
            'EXTRA_DAYS',
            'ATTENDANCE_STATUS'
        ];

        try {
            DB::transaction(function () use ($fromDate, $toDate, $columns) {

                // Step 1: Delete backup records in the given date range
                DB::table('backup_employee_attendance_status')
                    ->whereBetween('attend_date', [$fromDate, $toDate])
                    ->delete();

                // Step 2: Insert fresh data from main table into backup
                DB::table('backup_employee_attendance_status')
                    ->insertUsing(
                        $columns,
                        DB::table('employee_attendance_status')
                            ->select($columns)
                            ->whereBetween('ATTEND_DATE', [$fromDate, $toDate])
                    );

                // Step 3: Remove duplicate records from main table after backup is created
                DB::statement("
                DELETE FROM employee_attendance_status a
                WHERE rowid < (
                    SELECT MAX(rowid)
                    FROM employee_attendance_status b
                    WHERE a.emp_id = b.emp_id
                      AND a.attend_date = b.attend_date
                )
                AND a.attend_date BETWEEN TO_DATE(?, 'YYYY-MM-DD') AND TO_DATE(?, 'YYYY-MM-DD')
            ", [$fromDate, $toDate]);
            });

            return response()->json(['success' => true, 'message' => 'Employee Payroll Attendance Has Been Done']);
        } catch (\Exception $e) {
            Log::error('Error in employeePayrollAttendanceRun: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'An error occurred while processing attendance'], 500);
        }
    }
}
