<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StdCourseReg extends Model
{
    use HasFactory;

    protected $table = "student_course_Reg_report";

    public function getBulkData($offer_no)
    {
        return self::select('student_course_Reg_report.student_id','student_course_Reg_report.offer_id',
            'student_course_Reg_report.offer_no','student_course_Reg_report.course_id','student_course_Reg_report.amount','student_course_Reg_report.semester_id',
            'student_course_Reg_report.base_course_id','student_course_Reg_report.emp_id','students_enrollment.student_name')
                ->join('students_enrollment', 'student_course_Reg_report.student_id', '=', 'students_enrollment.student_id')
            ->where('student_course_Reg_report.offer_no',$offer_no)
            ->orderBy('students_enrollment.student_name', 'asc')
            ->get();
    }
}
