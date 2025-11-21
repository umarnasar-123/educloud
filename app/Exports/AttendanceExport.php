<?php

namespace App\Exports;

use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;

class AttendanceExport implements FromCollection, WithHeadings, WithEvents
{
    protected $from_date;
    protected $to_date;
    protected $semester_id;

    public function __construct($from_date, $to_date, $semester_id)
    {
        $this->from_date = $from_date;
        $this->to_date = $to_date;
        $this->semester_id = $semester_id;
    }

    public function collection()
    {
        return collect(DB::table('student_attendance')
            ->select(
                'student_attendance.student_id',
                'students_enrollment.student_name',
                'students_enrollment.father_name',
                'active_offerings.semester_id',
                'programs.program_short_name',
                'courses.course_id',
                'courses.course_title',
                'student_attendance.offer_no',
                DB::raw("COUNT(CASE WHEN student_attendance.attendance_status = 'P' THEN 1 END) AS total_present"),
                DB::raw("COUNT(CASE WHEN student_attendance.attendance_status = 'A' THEN 1 END) AS total_absent"), // Default to 0
                DB::raw("COUNT(CASE WHEN student_attendance.attendance_status = null THEN 1 END) AS present_absent_total"), // Default to 0 for manual entry
                DB::raw('0 AS attendance_percentage') // Default to 0
            )
            ->leftJoin('courses', 'student_attendance.course_id', '=', 'courses.course_id')
            ->leftJoin('active_offerings', 'active_offerings.course_id', '=', 'student_attendance.course_id')
            ->leftJoin('students_enrollment', 'student_attendance.student_id', '=', 'students_enrollment.student_id')
            ->leftJoin('programs', 'active_offerings.program_id', '=', 'programs.program_id')
            ->where('active_offerings.program_id', 14)
            ->where('active_offerings.semester_id', $this->semester_id)
            ->whereBetween('student_attendance.attendance_date', [$this->from_date, $this->to_date])
            ->groupBy('student_attendance.student_id', 'students_enrollment.student_name', 'students_enrollment.father_name', 'courses.course_id', 'courses.course_title', 'student_attendance.offer_no', 'active_offerings.semester_id', 'programs.program_short_name')
            ->orderBy('students_enrollment.student_name')
            ->get());
    }

    public function headings(): array
    {
        return [
            'Student ID',
            'Student Name',
            'Father Name',
            'Semester ID',
            'Program Short Name',
            'Course ID',
            'Course Title',
            'Offer No',
            'Total Present',
            'Total Absent',
            'Present/Absent Total',
            'Attendance Percentage',
            'Student Summary', // New heading for summary
        ];
    }
    

    public function registerEvents(): array
{
    return [
        AfterSheet::class => function(AfterSheet $event) {
            $highestRow = $event->sheet->getHighestRow();
            $students = []; // To keep track of students

            // Set formulas for Total Absent and Attendance Percentage
            for ($row = 2; $row <= $highestRow; $row++) {
                // Total Absent
                $event->sheet->getDelegate()->getCell('J' . $row)->setValue('=IF(K' . $row . '="", 0, K' . $row . '-I' . $row . ')');

                // Attendance Percentage - update formula to include total classes
                $event->sheet->getDelegate()->getCell('L' . $row)->setValue('=IF(M' . $row . '="", 0, IF(M' . $row . '=0, 0, (I' . $row . '/M' . $row . ')*100))');

                // Track unique student IDs for summary
                $studentId = $event->sheet->getDelegate()->getCell('A' . $row)->getValue(); // Assuming Student ID is in column A
                $present = $event->sheet->getDelegate()->getCell('I' . $row)->getValue();
                $presentAbsentTotal = $event->sheet->getDelegate()->getCell('K' . $row)->getValue();

                if (!isset($students[$studentId])) {
                    $students[$studentId] = ['total_present' => 0, 'present_absent_total' => 0];
                }

                // Accumulate totals
                $students[$studentId]['total_present'] += $present;
                $students[$studentId]['present_absent_total'] += $presentAbsentTotal;
            }

            // Add summary rows at the end
            $currentRow = $highestRow + 2; // Add a gap before the summary rows
            foreach ($students as $studentId => $data) {
                // Set Student Summary
                $event->sheet->getDelegate()->getCell('A' . $currentRow)->setValue($studentId); // Student ID
                $event->sheet->getDelegate()->getCell('M' . $currentRow)->setValue($data['total_present']); // Total Present for the student
                
                // Here you can manually input the total classes for the student
                $totalClassesCell = 'N' . $currentRow; // Assume total classes is in column N
                $event->sheet->getDelegate()->getCell($totalClassesCell)->setValue(0); // Set initial value for Total Classes (can be manually updated later)

                // Attendance Percentage Calculation
                $event->sheet->getDelegate()->getCell('O' . $currentRow)->setValue('=IF(' . $totalClassesCell . '=0, 0, (' . 'M' . $currentRow . '/' . $totalClassesCell . ')*100)'); // Percentage

                // Increment row for next student
                $currentRow++;
            }
        },
    ];
}

    
    
}
