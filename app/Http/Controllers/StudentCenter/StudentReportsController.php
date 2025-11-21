<?php

namespace App\Http\Controllers\StudentCenter;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Students\StudentEnrollment;
use App\Models\Students\StudentEnrollmentReport;
use App\Models\Students\StudentAcademicDetail;
use Illuminate\Support\Facades\Validator;
use Session;
use App\Traits\SearchStudentSessionData;
use Auth;
use Image;
use Redirect;
use PDF;
use Carbon\Carbon;

class StudentReportsController extends Controller
{

    public function studentHostelReports(Request $request)
    {

        $hostel_project_id = DB::table('projects')->orderby('project_id', 'asc')->get();
        $faculty_id = DB::table('faculties')->get();
        $hostel_id = DB::table('hostel')->get();

        $hostel_project_id = fetchLowercaseResults($hostel_project_id);
        $faculty_id = fetchLowercaseResults($faculty_id);
        $hostel_id = fetchLowercaseResults($hostel_id);

        return view('student_center.reports.hostel_receivable', compact('hostel_project_id', 'faculty_id', 'hostel_id'));
    }


    public function studentHostelReportspdf(Request $request)
    {
        $user   = Session::get('userinfo');
        $emp_id = $user->emp_id;

        $v_hostel_project_id = $request->input('v_hostel_project_id');
        $v_faculty_id = $request->input('v_faculty_id', 0); // default 0
        $v_hostel_id = $request->input('v_hostel_id', 0); // default 0
        $v_transaction_date = date('Y-m-d', strtotime($request->input('v_transaction_date')));

        // Build query
        $query = "
        SELECT
            a.student_id,
            se.hostel_id AS Hostel_ID,
            h.hostel_name AS Hostel,
            se.student_name AS Student_name,
            se.hostel_block_no AS Hostel_Block_No,
            se.hostel_room_no AS Hostel_Room_No,
            se.gr_no AS Gr_no,
            f.faculty_short_name AS Student_Faculty,
            se.father_name AS Father_name,
            se.class_code_id AS Class_Code_ID,
            se.student_cell_no AS Student_cell_no,
            se.father_cell_no AS Father_cell_no,
            IFNULL(SUM(a.dr), 0) - IFNULL(SUM(a.cr), 0) AS balance
        FROM student_hostel_ledger a
        LEFT JOIN students_enrollment se ON a.student_id = se.student_id
        LEFT JOIN hostel h ON se.hostel_id = h.hostel_id
        LEFT JOIN students_enrollment_report ser ON a.student_id = ser.student_id
        LEFT JOIN faculties f ON ser.faculty_id = f.faculty_id
        WHERE a.student_id IN (
            SELECT student_id FROM (
                SELECT a.student_id
                FROM student_hostel_ledger a
                WHERE a.transaction_date <= ?
                GROUP BY a.student_id
                HAVING IFNULL(SUM(a.dr),0) - IFNULL(SUM(a.cr),0) > 0
            ) AS t_sub
        )
        AND a.student_id IN (
            SELECT student_id
            FROM students_enrollment_report
            WHERE hostel_project_id = ?
            AND hostel_status = 'Active'
            AND (? = 0 OR faculty_id = ?)
            AND (? = 0 OR hostel_id = ?)
        )
        GROUP BY a.student_id, se.hostel_id, h.hostel_name, se.student_name, se.hostel_block_no,
                 se.hostel_room_no, se.gr_no, f.faculty_short_name, se.father_name,
                 se.class_code_id, se.student_cell_no, se.father_cell_no
        ORDER BY se.student_name ASC
    ";

        $students = DB::select($query, [
            $v_transaction_date,
            $v_hostel_project_id,
            $v_faculty_id,
            $v_faculty_id,
            $v_hostel_id,
            $v_hostel_id
        ]);

        $data = [
            'students' => $students,
            'faculty_id' => $v_faculty_id,
            'hostel_id' => $v_hostel_id,
            'hostel_project_id' => $v_hostel_project_id,
        ];

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('student_center.reports.hostel_receivable_reports', $data)
            ->setPaper('a4', 'landscape');

        return $pdf->stream('hostel_receivable_reports.pdf');
    }


    public function studentReceivableReports(Request $request)
    {
        $to_date = "";
        $from_date  = "";
        $searchFacultyTerm = "";
        $searchOfferType = "";
        $searchProjectTerm = "";

        $userprofile = $request->session()->get('userinfo');
        $emp_id = $userprofile->emp_id;

        $faculty = DB::select("select faculty,faculty_id from faculties order by faculty_id");

        $project = DB::select("select project,project_id from projects order by project_id");

        $offer_type = DB::select("select concat('Spring-', year(curdate()) - 3) as type1, concat('Spring-', year(curdate()) - 3) as type2
union all
select concat('Summer-', year(curdate()) - 3), concat('Summer-', year(curdate()) - 3)
union all
select concat('Fall-', year(curdate()) - 3), concat('Fall-', year(curdate()) - 3)
union all
select concat('Spring-', year(curdate()) - 2), concat('Spring-', year(curdate()) - 2)
union all
select concat('Summer-', year(curdate()) - 2), concat('Summer-', year(curdate()) - 2)
union all
select concat('Fall-', year(curdate()) - 2), concat('Fall-', year(curdate()) - 2)
union all
select concat('Spring-', year(curdate()) - 1), concat('Spring-', year(curdate()) - 1)
union all
select concat('Summer-', year(curdate()) - 1), concat('Summer-', year(curdate()) - 1)
union all
select concat('Fall-', year(curdate()) - 1), concat('Fall-', year(curdate()) - 1)
union all
select concat('Spring-', year(curdate())), concat('Spring-', year(curdate()))
union all
select concat('Summer-', year(curdate())), concat('Summer-', year(curdate()))
union all
select concat('Fall-', year(curdate())), concat('Fall-', year(curdate()));
            ");

        if (isset($request->submitbtn)) {
            $to_date = $request->to_date;
            $from_date  = $request->to_date;
        }

        return view('student_center.reports.student_receivable', compact('to_date', 'from_date', 'project', 'faculty', 'offer_type', 'searchFacultyTerm', 'searchOfferType', 'searchProjectTerm'));
    }

    //     public function studentReceivableReportspdf(Request $request)
    //     {
    //         // dd($request->all());
    //         $user   = Session::get('userinfo');
    //         $emp_id = $user->emp_id;

    //         $v_to_date = date('Y-m-d', strtotime($request->v_to_date));
    //         $v_from_date = date('Y-m-d', strtotime($request->v_from_date));
    //         // dd($v_to_date,$v_from_date,$request);
    //     //     $query = "
    //     //     SELECT LEDGER_CURRENCY, STUDENT_ID, STUDENT_NAME, CLASS_CODE, PROJECT, FACULTY, Previous, Applied, Received, Balance
    //     //     FROM (
    //     //         SELECT LEDGER_CURRENCY, STUDENT_ID, STUDENT_NAME, CLASS_CODE, PROJECT, FACULTY_SHORT_NAME AS FACULTY,
    //     //                SUM(NVL(PRE, 0)) AS Previous,
    //     //                SUM(NVL(APPLIED, 0)) AS Applied,
    //     //                SUM(NVL(RECEIVED, 0)) AS Received,
    //     //                (SUM(NVL(PRE, 0)) + SUM(NVL(APPLIED, 0))) - SUM(NVL(RECEIVED, 0)) AS Balance
    //     //         FROM (
    //     //             -- Previous Balance Calculation
    //     //             SELECT stl.LEDGER_CURRENCY, stl.CLASS_CODE, stl.STUDENT_ID, seo.STUDENT_NAME, po.PROJECT, fo.FACULTY_SHORT_NAME,
    //     //                    NVL(SUM(CASE 
    //     //                         WHEN :v_currency = 'All' THEN 
    //     //                             CASE 
    //     //                                 WHEN stl.ledger_currency = '$' THEN :v_exchange_Rate * dr
    //     //                                 ELSE dr 
    //     //                             END
    //     //                         WHEN :v_currency = '$' THEN :v_exchange_Rate * dr
    //     //                         ELSE dr 
    //     //                     END), 0)
    //     //                    - NVL(SUM(CASE 
    //     //                         WHEN :v_currency = 'All' THEN 
    //     //                             CASE 
    //     //                                 WHEN stl.ledger_currency = '$' THEN :v_exchange_Rate * cr
    //     //                                 ELSE cr 
    //     //                             END
    //     //                         WHEN :v_currency = '$' THEN :v_exchange_Rate * cr
    //     //                         ELSE cr 
    //     //                     END), 0) AS Pre,
    //     //                    0 AS APPLIED,
    //     //                    0 AS RECEIVED
    //     //             FROM student_ledger stl
    //     //             JOIN projects po ON stl.PROJECT_ID = po.PROJECT_ID
    //     //             JOIN faculties fo ON stl.FACULTY_ID = fo.FACULTY_ID
    //     //             JOIN students_enrollment seo ON stl.STUDENT_ID = seo.STUDENT_ID
    //     //             WHERE 
    //     //             stl.transaction_date < TO_DATE(:v_from_Date, 'YYYY-MM-DD')
    //     //             AND (stl.student_status = :v_student_status OR :v_student_status = 'All') 
    //     //             AND (po.project_id = :v_project_id OR :v_project_id IS NULL) 
    //     //             AND (fo.faculty_id = :v_faculty_id OR :v_faculty_id IS NULL) 
    //     //             AND (stl.PROGRAM_ID = :v_program_id OR :v_program_id IS NULL) 
    //     //             AND (stl.CLASS_CODE = :v_class_code OR :v_class_code IS NULL) 
    //     //             GROUP BY po.PROJECT, fo.FACULTY_SHORT_NAME, stl.CLASS_CODE, stl.STUDENT_ID, seo.STUDENT_NAME, stl.LEDGER_CURRENCY

    //     //             UNION ALL

    //     //             -- Current Applied and Received Transactions
    //     //             SELECT sl.LEDGER_CURRENCY, sl.CLASS_CODE, sl.STUDENT_ID, se.STUDENT_NAME,
    //     //                    (SELECT PROJECT FROM projects WHERE PROJECT_ID = sl.PROJECT_ID) AS Project,
    //     //                    (SELECT FACULTY_SHORT_NAME FROM faculties WHERE FACULTY_ID = sl.FACULTY_ID) AS Faculty,
    //     //                    0 AS Previous,
    //     //                    NVL(SUM(CASE 
    //     //                         WHEN :v_currency = 'All' THEN 
    //     //                             CASE 
    //     //                                 WHEN sl.ledger_currency = '$' THEN :v_exchange_Rate * sl.dr
    //     //                                 ELSE sl.dr 
    //     //                             END
    //     //                         WHEN :v_currency = '$' THEN :v_exchange_Rate * sl.dr
    //     //                         ELSE sl.dr 
    //     //                     END), 0) AS Applied,
    //     //                    NVL(SUM(CASE 
    //     //                         WHEN :v_currency = 'All' THEN 
    //     //                             CASE 
    //     //                                 WHEN sl.ledger_currency = '$' THEN :v_exchange_Rate * sl.cr
    //     //                                 ELSE sl.cr 
    //     //                             END
    //     //                         WHEN :v_currency = '$' THEN :v_exchange_Rate * sl.cr
    //     //                         ELSE sl.cr 
    //     //                     END), 0) AS Received
    //     //             FROM student_ledger sl
    //     //             JOIN students_enrollment se ON sl.STUDENT_ID = se.STUDENT_ID
    //     //             WHERE 
    //     //             (sl.faculty_id = :v_faculty_id OR :v_faculty_id IS NULL) 

    //     //             AND (sl.project_id = :v_project_id OR :v_project_id IS NULL) 
    //     //             AND (sl.PROGRAM_ID = :v_program_id OR :v_program_id IS NULL) 
    //     //             AND (sl.CLASS_CODE = :v_class_code OR :v_class_code IS NULL) 
    //     //             AND sl.transaction_date BETWEEN TO_DATE(:v_from_Date, 'YYYY-MM-DD') AND TO_DATE(:v_to_Date, 'YYYY-MM-DD')
    //     //             GROUP BY sl.PROJECT_ID, sl.FACULTY_ID, sl.CLASS_CODE, sl.STUDENT_ID, se.STUDENT_NAME, sl.LEDGER_CURRENCY
    //     //         )
    //     //         GROUP BY PROJECT, FACULTY_SHORT_NAME, STUDENT_ID, STUDENT_NAME, CLASS_CODE, LEDGER_CURRENCY
    //     //         ORDER BY CLASS_CODE, PROJECT
    //     //     )
    //     //     WHERE (:v_currency = 'All' OR LEDGER_CURRENCY = :v_currency)
    //     // ";

    //   $query = "
    // SELECT ledger_currency, student_id, student_name, class_code, project, faculty, Previous, Applied, Received, Balance
    // FROM (
    //     SELECT ledger_currency, student_id, student_name, class_code, project, faculty_short_name AS faculty,
    //            SUM(IFNULL(pre, 0)) AS Previous,
    //            SUM(IFNULL(applied, 0)) AS Applied,
    //            SUM(IFNULL(received, 0)) AS Received,
    //            (SUM(IFNULL(pre, 0)) + SUM(IFNULL(applied, 0))) - SUM(IFNULL(received, 0)) AS Balance
    //     FROM (
    //         -- Previous Balance Calculation
    //         SELECT stl.ledger_currency, stl.class_code, stl.student_id, seo.student_name, po.project, fo.faculty_short_name,
    //                IFNULL(SUM(
    //                     CASE 
    //                         WHEN ? = 'All' THEN 
    //                             CASE WHEN stl.ledger_currency = '$' THEN ? * stl.dr ELSE stl.dr END
    //                         WHEN ? = '$' THEN ? * stl.dr
    //                         ELSE stl.dr
    //                     END
    //                ), 0)
    //                - IFNULL(SUM(
    //                     CASE 
    //                         WHEN ? = 'All' THEN 
    //                             CASE WHEN stl.ledger_currency = '$' THEN ? * stl.cr ELSE stl.cr END
    //                         WHEN ? = '$' THEN ? * stl.cr
    //                         ELSE stl.cr
    //                     END
    //                ), 0) AS Pre,
    //                0 AS Applied,
    //                0 AS Received
    //         FROM student_ledger stl
    //         JOIN projects po ON stl.project_id = po.project_id
    //         JOIN faculties fo ON stl.faculty_id = fo.faculty_id
    //         JOIN students_enrollment seo ON stl.student_id = seo.student_id
    //         WHERE stl.transaction_date < ?
    //           AND (? = 'All' OR stl.student_status = ?)
    //           AND (? IS NULL OR po.project_id = ?)
    //           AND (? IS NULL OR fo.faculty_id = ?)
    //           AND (? IS NULL OR stl.program_id = ?)
    //           AND (? IS NULL OR stl.class_code = ?)
    //         GROUP BY po.project, fo.faculty_short_name, stl.class_code, stl.student_id, seo.student_name, stl.ledger_currency

    //         UNION ALL

    //         -- Current Applied and Received Transactions
    //         SELECT sl.ledger_currency, sl.class_code, sl.student_id, se.student_name,
    //                MAX(po.project) AS project,
    //                MAX(fo.faculty_short_name) AS faculty,
    //                0 AS Previous,
    //                IFNULL(SUM(
    //                     CASE 
    //                         WHEN ? = 'All' THEN 
    //                             CASE WHEN sl.ledger_currency = '$' THEN ? * sl.dr ELSE sl.dr END
    //                         WHEN ? = '$' THEN ? * sl.dr
    //                         ELSE sl.dr
    //                     END
    //                ), 0) AS Applied,
    //                IFNULL(SUM(
    //                     CASE 
    //                         WHEN ? = 'All' THEN 
    //                             CASE WHEN sl.ledger_currency = '$' THEN ? * sl.cr ELSE sl.cr END
    //                         WHEN ? = '$' THEN ? * sl.cr
    //                         ELSE sl.cr
    //                     END
    //                ), 0) AS Received
    //         FROM student_ledger sl
    //         JOIN students_enrollment se ON sl.student_id = se.student_id
    //         LEFT JOIN projects po ON sl.project_id = po.project_id
    //         LEFT JOIN faculties fo ON sl.faculty_id = fo.faculty_id
    //         WHERE (? IS NULL OR sl.faculty_id = ?)
    //           AND (? IS NULL OR sl.project_id = ?)
    //           AND (? IS NULL OR sl.program_id = ?)
    //           AND (? IS NULL OR sl.class_code = ?)
    //           AND sl.transaction_date BETWEEN ? AND ?
    //         GROUP BY sl.project_id, sl.faculty_id, sl.class_code, sl.student_id, se.student_name, sl.ledger_currency
    //     ) AS ledger_data
    //     GROUP BY project, faculty_short_name, student_id, student_name, class_code, ledger_currency
    //     ORDER BY class_code, project
    // ) AS final_data
    // WHERE (? = 'All' OR ledger_currency = ?)
    // ";


    //         // Get request parameters
    //         $parameters = request()->only([
    //             'v_currency',
    //             'v_exchange_rate',
    //             'v_from_date',
    //             'v_to_date',
    //             'v_class_code',
    //             'v_student_status',
    //             'v_project_id',
    //             'v_faculty_id',
    //             'v_program_id',
    //         ]);

    //         // Convert dates to correct format
    //         $parameters['v_from_date'] = isset($parameters['v_from_date']) ? Carbon::parse($parameters['v_from_date'])->format('Y-m-d') : null;
    //         $parameters['v_to_date'] = isset($parameters['v_to_date']) ? Carbon::parse($parameters['v_to_date'])->format('Y-m-d') : null;

    //         // Ensure exchange rate is numeric
    //         $parameters['v_exchange_rate'] = isset($parameters['v_exchange_rate']) ? floatval($parameters['v_exchange_rate']) : 1;

    //         // Handle NULL values for optional parameters
    //         $parameters['v_project_id'] = $parameters['v_project_id'] ?? null;
    //         $parameters['v_faculty_id'] = $parameters['v_faculty_id'] ?? null;
    //         $parameters['v_program_id'] = $parameters['v_program_id'] ?? null;
    //         $parameters['v_class_code'] = $parameters['v_class_code'] ?? null;
    //         $parameters['v_student_status'] = $parameters['v_student_status'] ?? 'All';
    //         $parameters['v_currency'] = $parameters['v_currency'] ?? 'All';

    //         $results = DB::select($query, $parameters);

    //         $data = [
    //             'results' => $results,
    //             'v_faculty_id' => $request->v_faculty_id,
    //             'v_project_id' => $request->v_project_id,
    //             'v_program_id' => $request->v_program_id,
    //             'v_from_date' => $v_from_date,
    //             'v_to_date' => $v_to_date,
    //         ];

    //         // dd($results);

    //         $pdf = \Barryvdh\DomPDF\Facade\PDF::loadView('student_center.reports.student_receivable_summary', $data)
    //             ->setPaper('a4', 'landscape')
    //             ->setOption('isHtml5ParserEnabled', true)
    //             ->setOption('isPhpEnabled', true);

    //         $pdf->render();
    //         $canvas = $pdf->getDomPDF()->getCanvas();
    //         $canvas->page_text(520, 18, "Page {PAGE_NUM} of {PAGE_COUNT}", null, 10, array(0, 0, 0));


    //         // $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('student_center.reports.student_receivable_summary', $data)->setPaper('a4', 'landscape');

    //         return $pdf->stream('student_receivable_summary.pdf');
    //     }


    public function studentReceivableReportspdf(Request $request)
    {
        $user   = Session::get('userinfo');
        $emp_id = $user->emp_id;

        $v_from_date = isset($request->v_from_date) ? Carbon::parse($request->v_from_date)->format('Y-m-d') : null;
        $v_to_date   = isset($request->v_to_date) ? Carbon::parse($request->v_to_date)->format('Y-m-d') : null;

        $v_currency      = $request->v_currency ?? 'All';
        $v_exchange_rate = isset($request->v_exchange_rate) ? floatval($request->v_exchange_rate) : 1;
        $v_class_code    = $request->v_class_code ?? null;
        $v_student_status = $request->v_student_status ?? 'All';
        $v_project_id    = $request->v_project_id ?? null;
        $v_faculty_id    = $request->v_faculty_id ?? null;
        $v_program_id    = $request->v_program_id ?? null;

        // Flattened binding array for ? placeholders
        $bindings = [
            // Previous Balance Calculation
            $v_currency,
            $v_exchange_rate,
            $v_currency,
            $v_exchange_rate,
            $v_currency,
            $v_exchange_rate,
            $v_currency,
            $v_exchange_rate,
            $v_from_date,
            $v_currency,
            $v_student_status,
            $v_project_id,
            $v_project_id,
            $v_faculty_id,
            $v_faculty_id,
            $v_program_id,
            $v_program_id,
            $v_class_code,
            $v_class_code,
            // Current Applied/Received
            $v_currency,
            $v_exchange_rate,
            $v_currency,
            $v_exchange_rate,
            $v_currency,
            $v_exchange_rate,
            $v_currency,
            $v_exchange_rate,
            $v_faculty_id,
            $v_faculty_id,
            $v_project_id,
            $v_project_id,
            $v_program_id,
            $v_program_id,
            $v_class_code,
            $v_class_code,
            $v_from_date,
            $v_to_date,
            // Final currency filter
            $v_currency,
            $v_currency
        ];

        $query = " 
    SELECT ledger_currency, student_id, student_name, class_code, project, faculty, Previous, Applied, Received, Balance
    FROM (
        SELECT ledger_currency, student_id, student_name, class_code, project, faculty_short_name AS faculty,
               SUM(IFNULL(pre,0)) AS Previous,
               SUM(IFNULL(applied,0)) AS Applied,
               SUM(IFNULL(received,0)) AS Received,
               (SUM(IFNULL(pre,0)) + SUM(IFNULL(applied,0))) - SUM(IFNULL(received,0)) AS Balance
        FROM (
            SELECT stl.ledger_currency, stl.class_code, stl.student_id, seo.student_name, po.project, fo.faculty_short_name,
                IFNULL(SUM(CASE WHEN ?='All' THEN CASE WHEN stl.ledger_currency='$' THEN ?*stl.dr ELSE stl.dr END WHEN ?='$' THEN ?*stl.dr ELSE stl.dr END),0)
                - IFNULL(SUM(CASE WHEN ?='All' THEN CASE WHEN stl.ledger_currency='$' THEN ?*stl.cr ELSE stl.cr END WHEN ?='$' THEN ?*stl.cr ELSE stl.cr END),0) AS pre,
                0 AS applied,
                0 AS received
            FROM student_ledger stl
            JOIN projects po ON stl.project_id = po.project_id
            JOIN faculties fo ON stl.faculty_id = fo.faculty_id
            JOIN students_enrollment seo ON stl.student_id = seo.student_id
            WHERE stl.transaction_date < ?
              AND (?='All' OR stl.student_status=?)
              AND (? IS NULL OR po.project_id=?)
              AND (? IS NULL OR fo.faculty_id=?)
              AND (? IS NULL OR stl.program_id=?)
              AND (? IS NULL OR stl.class_code=?)
            GROUP BY po.project, fo.faculty_short_name, stl.class_code, stl.student_id, seo.student_name, stl.ledger_currency

            UNION ALL

            SELECT sl.ledger_currency, sl.class_code, sl.student_id, se.student_name,
                   MAX(po.project) AS project,
                   MAX(fo.faculty_short_name) AS faculty,
                   0 AS previous,
                   IFNULL(SUM(CASE WHEN ?='All' THEN CASE WHEN sl.ledger_currency='$' THEN ?*sl.dr ELSE sl.dr END WHEN ?='$' THEN ?*sl.dr ELSE sl.dr END),0) AS applied,
                   IFNULL(SUM(CASE WHEN ?='All' THEN CASE WHEN sl.ledger_currency='$' THEN ?*sl.cr ELSE sl.cr END WHEN ?='$' THEN ?*sl.cr ELSE sl.cr END),0) AS received
            FROM student_ledger sl
            JOIN students_enrollment se ON sl.student_id = se.student_id
            LEFT JOIN projects po ON sl.project_id = po.project_id
            LEFT JOIN faculties fo ON sl.faculty_id = fo.faculty_id
            WHERE (? IS NULL OR sl.faculty_id=?)
              AND (? IS NULL OR sl.project_id=?)
              AND (? IS NULL OR sl.program_id=?)
              AND (? IS NULL OR sl.class_code=?)
              AND sl.transaction_date BETWEEN ? AND ?
            GROUP BY sl.project_id, sl.faculty_id, sl.class_code, sl.student_id, se.student_name, sl.ledger_currency
        ) AS ledger_data
        GROUP BY project, faculty_short_name, student_id, student_name, class_code, ledger_currency
        ORDER BY class_code, project
    ) AS final_data
    WHERE (?='All' OR ledger_currency=?)
    ";

        $results = DB::select($query, $bindings);
$results = fetchLowercaseResults($results);

// dd($results);
        $data = [
            'results' => $results,
            'v_faculty_id' => $v_faculty_id,
            'v_project_id' => $v_project_id,
            'v_program_id' => $v_program_id,
            'v_from_date' => $v_from_date,
            'v_to_date' => $v_to_date,
        ];

        $pdf = \Barryvdh\DomPDF\Facade\PDF::loadView('student_center.reports.student_receivable_summary', $data)
            ->setPaper('a4', 'landscape')
            ->setOption('isHtml5ParserEnabled', true)
            ->setOption('isPhpEnabled', true);

        $pdf->render();
        $canvas = $pdf->getDomPDF()->getCanvas();
        $canvas->page_text(520, 18, "Page {PAGE_NUM} of {PAGE_COUNT}", null, 10, [0, 0, 0]);

        return $pdf->stream('student_receivable_summary.pdf');
    }

    public function getstdprogram(Request $request)
    {
        $programs = DB::table('programs')
            ->where('faculty_id', $request->faculty_id)
            ->select('program_name', 'program_id')
            ->get();

        $output = [
            'response' => [
                'code' => 200,
                'data' => $programs
            ]
        ];
        return response()->json($output);
    }

    public function getstdclasscode(Request $request)
    {
        $facultyId = $request->faculty_id;
        $projectId = $request->project_id; // Fixed incorrect variable name
        $programId = $request->program_id; // Fixed incorrect variable name

        $class_codes = DB::table('main_class_codes')
            ->select('CLASS_CODE as class_code', 'CLASS_CODE_ID as class_code_id')
            ->whereIn('program_id', function ($query) use ($facultyId, $projectId) {
                $query->select('program_id')
                    ->from('programs')
                    ->where('faculty_id', $facultyId)
                    ->where('project_id', $projectId);
            })
            ->where('program_id', $programId) // Ensure direct filter works
            ->get();

        return response()->json([
            'response' => [
                'code' => 200,
                'data' => $class_codes
            ]
        ]);
    }
}
