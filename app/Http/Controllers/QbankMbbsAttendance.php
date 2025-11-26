<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\AttendanceExport;

class QbankMbbsAttendance extends Controller
{
    public function index(Request $request)
    {
        // dd('aa');




        // $data=DB::table('student_attendance')
        // ->select(
        //     'student_attendance.student_id',
        //     'students_enrollment.student_name',
        //     'students_enrollment.father_name',
        //     'active_offerings.semester_id',
        //     'programs.program_short_name',
        //     'courses.course_id',
        //     'courses.course_title',
        //     'student_attendance.offer_no',
        //     DB::raw("COUNT(CASE WHEN student_attendance.attendance_status = 'P' THEN 1 END) AS total_present"),
        //     DB::raw("COUNT(CASE WHEN student_attendance.attendance_status = 'A' THEN 1 END) AS total_absent"), // Default to 0
        //     DB::raw("COUNT(CASE WHEN student_attendance.attendance_status = null THEN 1 END) AS present_absent_total"), // Default to 0 for manual entry
        //     DB::raw('0 AS attendance_percentage') // Default to 0
        // )
        // ->leftJoin('courses', 'student_attendance.course_id', '=', 'courses.course_id')
        // ->leftJoin('active_offerings', 'active_offerings.course_id', '=', 'student_attendance.course_id')
        // ->leftJoin('students_enrollment', 'student_attendance.student_id', '=', 'students_enrollment.student_id')
        // ->leftJoin('programs', 'active_offerings.program_id', '=', 'programs.program_id')
        // ->where('active_offerings.program_id', 14)
        // ->where('active_offerings.semester_id', 12)
        // ->whereBetween('student_attendance.attendance_date', ['2024-01-01', '2024-10-30'])
        // ->groupBy('student_attendance.student_id', 'students_enrollment.student_name', 'students_enrollment.father_name', 'courses.course_id', 'courses.course_title', 'student_attendance.offer_no', 'active_offerings.semester_id', 'programs.program_short_name')
        // ->orderBy('students_enrollment.student_name')
        // ->get();
        // dd($get_missing_attendance_dates);

        // dd('aa');
        $semesters = DB::table('semesters')->where('semester_name', 'like', '%MBBS%')->get();
$semesters = fetchLowercaseResults($semesters);

        return view('qbank.attendance.mbbs_attendance', compact('semesters'));
    }

    public function export(Request $request)
    {
        $validated = $request->validate([
            'from_date' => 'required|date',
            'to_date' => 'required|date',
            'semester_id' => 'required|integer',
        ]);

        return Excel::download(new AttendanceExport($validated['from_date'], $validated['to_date'], $validated['semester_id']), 'attendance_report.xlsx');
    }

}
