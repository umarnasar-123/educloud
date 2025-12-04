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
use TCPDF;
use Illuminate\Support\Facades\Crypt;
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


//     public function studentHostelReportspdf(Request $request)
//     {
//         $user   = Session::get('userinfo');
//         $emp_id = $user->emp_id;

//         $v_hostel_project_id = $request->input('v_hostel_project_id');
//         $v_faculty_id = $request->input('v_faculty_id', 0); // default 0
//         $v_hostel_id = $request->input('v_hostel_id', 0); // default 0
//         $v_transaction_date = date('Y-m-d', strtotime($request->input('v_transaction_date')));

//         // Build query
// // $query = "
// //     SELECT
// //         a.student_id,
// //         se.hostel_id AS Hostel_ID,
// //         h.hostel_name AS Hostel,
// //         se.student_name AS Student_name,
// //         se.hostel_block_no AS Hostel_Block_No,
// //         se.hostel_room_no AS Hostel_Room_No,
// //         se.gr_no AS Gr_no,
// //         f.faculty_short_name AS Student_Faculty,
// //         se.father_name AS Father_name,
// //         se.class_code_id AS Class_Code_ID,
// //         se.student_cell_no AS Student_cell_no,
// //         se.father_cell_no AS Father_cell_no,
// //         IFNULL(SUM(a.dr), 0) - IFNULL(SUM(a.cr), 0) AS balance
// //     FROM student_hostel_ledger a
// //     LEFT JOIN students_enrollment se
// //         ON a.student_id = se.student_id
// //     LEFT JOIN hostel h
// //         ON se.hostel_id = h.hostel_id
// //     LEFT JOIN students_enrollment_report ser
// //         ON a.student_id = ser.student_id
// //     LEFT JOIN faculties f
// //         ON ser.faculty_id = f.faculty_id
// //     WHERE a.student_id IN (
// //         SELECT student_id
// //         FROM (
// //             SELECT a.student_id
// //             FROM student_hostel_ledger a
// //             WHERE a.transaction_date <= ?
// //             GROUP BY a.student_id
// //             HAVING IFNULL(SUM(a.dr),0) - IFNULL(SUM(a.cr),0) > 0
// //         ) AS t_sub
// //     )
// //     AND a.student_id IN (
// //         SELECT student_id
// //         FROM students_enrollment_report
// //         WHERE hostel_project_id = ?
// //           AND hostel_status = 'Active'
// //           AND (? = 0 OR faculty_id = ?)
// //           AND (? = 0 OR hostel_id = ?)
// //     )
// //     GROUP BY
// //         a.student_id, se.hostel_id, h.hostel_name, se.student_name,
// //         se.hostel_block_no, se.hostel_room_no, se.gr_no,
// //         f.faculty_short_name, se.father_name, se.class_code_id,
// //         se.student_cell_no, se.father_cell_no
// //     ORDER BY se.student_name ASC
// // ";


// //         $students = DB::select($query, [
// //             $v_transaction_date,
// //             $v_hostel_project_id,
// //             $v_faculty_id,
// //             $v_faculty_id,
// //             $v_hostel_id,
// //             $v_hostel_id
// //         ]);


// $students = DB::table('student_hostel_ledger', 'a')
//     // Select Columns
//     ->selectRaw("
//         a.student_id,
//         se.hostel_id AS Hostel_ID,
//         h.hostel_name AS Hostel,
//         se.student_name AS Student_name,
//         se.hostel_block_no AS Hostel_Block_No,
//         se.hostel_room_no AS Hostel_Room_No,
//         se.gr_no AS Gr_no,
//         f.faculty_short_name AS Student_Faculty,
//         se.father_name AS Father_name,
//         se.class_code_id AS Class_Code_ID,
//         se.student_cell_no AS Student_cell_no,
//         se.father_cell_no AS Father_cell_no,
//         IFNULL(SUM(a.dr), 0) - IFNULL(SUM(a.cr), 0) AS balance
//     ")
//     // Joins
//     ->leftJoin('students_enrollment as se', 'a.student_id', '=', 'se.student_id')
//     ->leftJoin('hostel as h', 'se.hostel_id', '=', 'h.hostel_id')
//     ->leftJoin('students_enrollment_report as ser', 'a.student_id', '=', 'ser.student_id')
//     ->leftJoin('faculties as f', 'ser.faculty_id', '=', 'f.faculty_id')

//     // WHERE Clause 1: Student must have an outstanding balance up to the cut-off date
//     ->whereIn('a.student_id', function ($query) use ($v_transaction_date) {
//         $query->select('t_sub.student_id')
//             ->fromSub(function ($sub) use ($v_transaction_date) {
//                 $sub->select('a.student_id')
//                     ->from('student_hostel_ledger as a')
//                     ->where('a.transaction_date', '<=', $v_transaction_date)
//                     ->groupBy('a.student_id')
//                     ->havingRaw('IFNULL(SUM(a.dr), 0) - IFNULL(SUM(a.cr), 0) > 0');
//             }, 't_sub');
//     })

//     // WHERE Clause 2: Student must meet enrollment criteria
//     ->whereIn('a.student_id', function ($query) use ($v_hostel_project_id, $v_faculty_id, $v_hostel_id) {
//         $query->select('student_id')
//             ->from('students_enrollment_report')
//             ->where('hostel_project_id', $v_hostel_project_id)
//             ->where('hostel_status', 'Active')

//             // Optional Faculty Filter
//             ->when($v_faculty_id !== 0, function ($q) use ($v_faculty_id) {
//                 return $q->where('faculty_id', $v_faculty_id);
//             })

//             // Optional Hostel Filter
//             ->when($v_hostel_id !== 0, function ($q) use ($v_hostel_id) {
//                 return $q->where('hostel_id', $v_hostel_id);
//             });
//     })

//     // Grouping
//     ->groupBy(
//         'a.student_id',
//         'se.hostel_id',
//         'h.hostel_name',
//         'se.student_name',
//         'se.hostel_block_no',
//         'se.hostel_room_no',
//         'se.gr_no',
//         'f.faculty_short_name',
//         'se.father_name',
//         'se.class_code_id',
//         'se.student_cell_no',
//         'se.father_cell_no'
//     )
//     ->orderBy('se.student_name', 'ASC')
//     ->get();

//         // dd($students);
//             $students = fetchLowercaseResults($students);


//         $data = [
//             'students' => $students,
//             'faculty_id' => $v_faculty_id,
//             'hostel_id' => $v_hostel_id,
//             'hostel_project_id' => $v_hostel_project_id,
//         ];

//         $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('student_center.reports.hostel_receivable_reports', $data)->setPaper('a4', 'landscape');

//         return $pdf->stream('hostel_receivable_reports.pdf');
//     }

/**
 * Generates a PDF report for Hostel Receivables.
 *
 * @param Request $request
 * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
 */
public function studentHostelReportspdf (Request $request) {
    // --- 1. SETUP & INPUT VALIDATION ---
    $user = Session::get('userinfo');
    $login_username = $user->emp_name ?? 'N/A';
    $emp_id = $user->emp_id;

    // These lines will correctly capture the parameters from the URL query string:
    $v_hostel_project_id = $request->input('v_hostel_project_id');
    $v_faculty_id = $request->input('v_faculty_id', 0); // default 0 if not provided
    $v_hostel_id = $request->input('v_hostel_id', 0); // default 0 if not provided
    $v_transaction_date = date('Y-m-d', strtotime($request->input('v_transaction_date')));

    // 2. Fetch Basic Data (University, Project, Hostel, Faculty Names)
    $university = DB::table('universities')->select('name', 'logo')->where('id', 1)->first();
    if (function_exists('fetchLowercaseResults')) {
        $university = fetchLowercaseResults($university);
    }

    $project_name = DB::table('projects')->where('project_id',$v_hostel_project_id)->value('project');
    $hostel_name = DB::table('hostel')->where('hostel_id',$v_hostel_id)->value('hostel_name');
    $faculty_name = DB::table('faculties')->where('faculty_id',$v_faculty_id)->value('faculty');

    // Define Logo Path and Colors
    $logo = public_path($university->logo ?? '');
    $corporate_blue = [39, 93, 138];
    $light_gray = [240, 240, 240];

    // 3. Data Queries: Fetching Students with Outstanding Balance (Receivable Summary)
    $merged_data = collect();
    $students = collect();
    if (isset($v_hostel_project_id, $v_faculty_id, $v_hostel_id, $v_transaction_date)) {

        $students = DB::table('student_hostel_ledger', 'a')
            // Select Columns
            ->selectRaw("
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
            ")
            // Joins
            ->leftJoin('students_enrollment as se', 'a.student_id', '=', 'se.student_id')
            ->leftJoin('hostel as h', 'se.hostel_id', '=', 'h.hostel_id')
            ->leftJoin('students_enrollment_report as ser', 'a.student_id', '=', 'ser.student_id')
            ->leftJoin('faculties as f', 'ser.faculty_id', '=', 'f.faculty_id')

            // WHERE Clause 1: Student must have an outstanding balance up to the cut-off date
            ->whereIn('a.student_id', function ($query) use ($v_transaction_date) {
                $query->select('t_sub.student_id')
                    ->fromSub(function ($sub) use ($v_transaction_date) {
                        $sub->select('a.student_id')
                            ->from('student_hostel_ledger as a')
                            ->where('a.transaction_date', '<=', $v_transaction_date)
                            ->groupBy('a.student_id')
                            ->havingRaw('IFNULL(SUM(a.dr), 0) - IFNULL(SUM(a.cr), 0) > 0');
                    }, 't_sub');
            })

            // WHERE Clause 2: Student must meet enrollment criteria
            ->whereIn('a.student_id', function ($query) use ($v_hostel_project_id, $v_faculty_id, $v_hostel_id) {
                $query->select('student_id')
                    ->from('students_enrollment_report')
                    ->where('hostel_project_id', $v_hostel_project_id)
                    ->where('hostel_status', 'Active')

                    // Optional Faculty Filter
                    ->when($v_faculty_id !== 0, function ($q) use ($v_faculty_id) {
                        return $q->where('faculty_id', $v_faculty_id);
                    })

                    // Optional Hostel Filter
                    ->when($v_hostel_id !== 0, function ($q) use ($v_hostel_id) {
                        return $q->where('hostel_id', $v_hostel_id);
                    });
            })

            // Grouping (MUST match all selected columns EXCEPT the aggregate 'balance')
            ->groupBy(
                'a.student_id',
                'se.hostel_id',
                'h.hostel_name',
                'se.student_name',
                'se.hostel_block_no',
                'se.hostel_room_no',
                'se.gr_no',
                'f.faculty_short_name',
                'se.father_name',
                'se.class_code_id',
                'se.student_cell_no',
                'se.father_cell_no'
            )
            ->orderBy('se.student_name', 'ASC')
            ->get();
    }

    if (function_exists('fetchLowercaseResults')) {
        $merged_data = fetchLowercaseResults($students);
    }
    
    // =========================================================
    // ✨ PROFESSIONAL DATA CHECK AND HANDLING
    // =========================================================
    if ($merged_data->isEmpty()) {
        // Construct a professional and informative error message
        $filter_details = "
            <ul>
                <li><strong>Project:</strong> " . ($project_name ?? 'N/A') . "</li>
                <li><strong>Hostel:</strong> " . ($hostel_name ?? 'All Hostels') . "</li>
                <li><strong>Faculty:</strong> " . ($faculty_name ?? 'All Faculties') . "</li>
                <li><strong>As of Date:</strong> " . date('d-M-Y', strtotime($v_transaction_date)) . "</li>
            </ul>
        ";
        
        $error_message = "
            <p><strong>We apologize, but the Hostel Receivable Report could not be generated.</strong></p>
            <p>The system found **no student records with an outstanding balance** matching the criteria you provided.</p>
            <p><strong>Selected Filters:</strong></p>
            {$filter_details}
            <p>Please adjust your filters (Project, Hostel, Faculty, or As-of-Date) and attempt to generate the report again.</p>
        ";

        // Return a professional redirect back to the previous page with an error message
        return redirect()->back()->with('error', $error_message);
    }
    // =========================================================

    // =========================================================
    // TCPDF INSTANTIATION USING ANONYMOUS CLASS
    // =========================================================

    $pdf = new class(
        'P',
        'mm',
        'A4',
        true,
        'UTF-8',
        null,
        false,
        false,
        $login_username, // Passed for use in Header/Footer
        $logo,
        $university,
        $corporate_blue,
        $light_gray,
        $project_name, // Passed
        $hostel_name,  // Passed
        $faculty_name, // Passed
        $v_transaction_date // Passed
    ) extends TCPDF {
        protected $loginUsername;
        protected $logo;
        protected $university;
        protected $corporateBlue;
        protected $lightGray;
        protected $projectName;
        protected $hostelName;
        protected $facultyName;
        protected $transactionDate;

        public function __construct(
            $orientation = 'P',
            $unit = 'mm',
            $format = 'A4',
            $unicode = true,
            $encoding = 'UTF-8',
            $encryption = null,
            $diskcache = false,
            $tcpdf_HREF = false,
            $login_username = '',
            $logo = '',
            $university = null,
            $corporate_blue = [],
            $light_gray = [],
            $project_name = '',
            $hostel_name = '',
            $faculty_name = '',
            $v_transaction_date = ''
        ) {
            parent::__construct($orientation, $unit, $format, $unicode, $encoding, $encryption, $diskcache, $tcpdf_HREF);

            $this->loginUsername = $login_username;
            $this->logo = $logo;
            $this->university = $university;
            $this->corporateBlue = $corporate_blue;
            $this->lightGray = $light_gray;
            $this->projectName = $project_name;
            $this->hostelName = $hostel_name;
            $this->facultyName = $faculty_name;
            $this->transactionDate = $v_transaction_date;
        }

        // -----------------------------------------------------------------------

        public function Header()
        {
            $login_username = $this->loginUsername;
            $logo = $this->logo;
            $university = $this->university;
            $corporate_blue = $this->corporateBlue;
            $project_name = $this->projectName;
            $hostel_name = $this->hostelName;
            $faculty_name = $this->facultyName;
            $transaction_date = $this->transactionDate;


            $margin_left = 5;
            $margin_right = 5;
            $page_width = 210;
            $writable_width = $page_width - $margin_left - $margin_right;
            $header_line_y = 35;

            // 1. LEFT SIDE: Logo & University Name
            if (file_exists($logo)) {
                $this->Image($logo, $margin_left, 8, 20, 20, '', '', 'T', false, 300, '', false, false, 0, false, false, false);
            }
            $this->SetY(8);
            $this->SetX(33);

            // University Name
            $this->SetTextColor($corporate_blue[0], $corporate_blue[1], $corporate_blue[2]);
            $this->SetFont('times', 'B', 18);
            $this->Cell(0, 0, strtoupper($university->name ?? 'UNIVERSITY NAME'), 0, 1, 'L', 0, '', 0);

            // Campus / Project
            $this->SetTextColor(0, 0, 0);
            $this->SetFont('helvetica', '', 10);
            $this->SetX(33);
            $this->Cell(0, 5, $project_name ?? '', 0, 1, 'L', 0, '', 0);

            // Faculty & Program
            $this->SetFont('times', 'I', 10);
            $this->SetX(33);
            $this->Cell(0, 5, ($faculty_name ?? ''), 0, 1, 'L', 0, '', 0);

            $this->SetX($margin_left);

            // 2. RIGHT SIDE: Meta Info
            $this->SetFont('helvetica', '', 8);
            $this->SetTextColor(85, 85, 85);

            $meta_html = '
            <div style="text-align:right;">
                <strong>Page:</strong> ' . $this->getAliasNumPage() . ' of ' . $this->getAliasNbPages() . '<br>
                <strong>User:</strong> ' . strtoupper($login_username) . '
            </div>';
            $this->writeHTMLCell(50, 0, $page_width - 50 - $margin_right, 8, $meta_html, 0, 1, 0, true, 'R', true);

            // 3. MAIN HEADER SEPARATOR
            $this->SetLineStyle(['width' => 0.6, 'color' => $corporate_blue]);
            $this->Line($margin_left, $header_line_y, $page_width - $margin_right, $header_line_y);

            // 4. REPORT TITLE & DATE
            $this->SetY($header_line_y + 1.5);
            $this->SetFont('helvetica', 'B', 14);
            $this->SetTextColor(0, 0, 0);
            $this->Cell(0, 5, ($hostel_name ?? 'Hostel') . ' Receivable Report', 0, 1, 'C', 0, '', 0);

            // Add Cut-off Date
            $this->SetFont('helvetica', 'I', 10);
            $this->Cell(0, 5, 'As of Date: ' . date('d-M-Y', strtotime($transaction_date)), 0, 1, 'C', 0, '', 0);
            $this->Ln(2);

            // ** TABLE HEADER: MODIFIED FOR USER REQUEST **
            // New: [S.No (10), Student ID (20), Student Name (45), Father Name (55), Hostel (30), Block/Room (20), Outstanding Balance (20)] -> Total 200mm
            $col_widths = [10, 20, 45, 55, 30, 20, 20];
            $col_names = ["S.No", "Student ID", "Student Name", "Father Name", "Hostel", "Block/Room", "Outstanding Balance"];
            $col_aligns = ["C", "C", "L", "L", "L", "C", "R"];

            $header_border_style = [
                'B' => ['width' => 0.6, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => $corporate_blue],
                'T' => ['width' => 0.6, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => $corporate_blue]
            ];

            $this->SetFillColor($corporate_blue[0], $corporate_blue[1], $corporate_blue[2]);
            $this->SetTextColor(255, 255, 255);
            $this->SetFont('helvetica', 'B', 8);
            $start_x = $margin_left;

            $y_header_start = $this->GetY();

            foreach ($col_widths as $key => $w) {
                $this->MultiCell($w, 7, $col_names[$key], $header_border_style, $col_aligns[$key], 1, 0, $start_x, $y_header_start, true, 0, false, true, 7, 'M', true);
                $start_x += $w;
            }
            $this->Ln(7);

            $this->SetTextColor(0, 0, 0);
            $this->SetFillColor(255, 255, 255);
        }

        public function Footer()
        {
            $page_width = 210;
            $margin_left = 5;
            $writable_width = $page_width - ($margin_left * 2);

            // Footer Message & Generated On Time
            $this->SetY(-8);
            $this->SetFont('helvetica', 'I', 6);
            $this->SetTextColor(100, 100, 100);
            $this->Cell(0, 0, 'Report Generated Successfully on: ' . date('d-M-Y h:i A') . ' | This is a system generated report and does not require a physical stamp or signature.', 0, 0, 'C');
        }

        public function PublicCheckPageBreak($h = 0, $y = '', $addpage = true)
        {
            return $this->checkPageBreak($h, $y, $addpage);
        }
    };
    // --- End Anonymous Class Definition ---

    // *** PDF METADATA & SETUP ***
    $pdf->SetAuthor($university->name ?? 'University');
    $pdf->SetTitle(($hostel_name ?? 'N/A'). ' Receivable Report');
    $pdf->SetSubject(($hostel_name ?? 'N/A'). ' Receivable Report');

    // Set Left and Right Margins (Top margin adjusted to accommodate the larger header)
    $pdf->SetMargins(5, 60, 5); // Reduced top margin from 76 to 60 (check your header height and adjust if needed)
    $pdf->SetAutoPageBreak(TRUE, 15); // Auto page break to 15mm from bottom
    $pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

    $pdf->AddPage();

    // =========================================================
    // MAIN TABLE BODY
    // =========================================================

    // ** COLUMN WIDTHS (Matching Header) **
    // [S.No (10), Student ID (20), Student Name (45), Father Name (55), Hostel (30), Block/Room (20), Balance (20)] -> Total 200mm
    $w1 = 10; // S.No
    $w2 = 20; // Student ID
    $w3 = 45; // Student Name (Increased from 40)
    $w7 = 55; // Father Name (Increased from 30)
    $w4 = 30; // Hostel (Original index 3)
    $w5 = 20; // Block/Room (Original index 4)
    // $w6 (Faculty) is removed
    $w8 = 20; // Outstanding Balance (Original index 7)

    $margin_left = 5;

    // Border style for data rows
    $data_border_style = [
        'T' => ['width' => 0.1, 'color' => [150, 150, 150]],
        'B' => ['width' => 0.2, 'color' => [100, 100, 100]], // Slightly thicker bottom border
        'L' => ['width' => 0.1, 'color' => [150, 150, 150]],
        'R' => ['width' => 0.1, 'color' => [150, 150, 150]]
    ];

    // Loop Variables
    $grand_total_receivable = 0;
    $row_count = 0;

    // Set Font for Data Rows
    $pdf->SetFont('helvetica', '', 8);

    foreach ($merged_data as $item) {
        $row_count++;

        $fill_color = ($row_count % 2 == 0) ? $light_gray : [255, 255, 255];
        $fill = ($row_count % 2 == 0) ? 1 : 0;
        $pdf->SetFillColor($fill_color[0], $fill_color[1], $fill_color[2]);

        // The 'balance' is the outstanding amount calculated in the SQL query
        $outstanding_balance = (float)($item->balance ?? 0);
        $grand_total_receivable += $outstanding_balance;

        // Prepare Student Data (assuming fetchLowercaseResults converts keys to lowercase)
        $student_id = $item->student_id ?? 'N/A';
        $student_name = $item->student_name ?? 'N/A';
        $hostel_name_val = $item->hostel ?? 'N/A';
        $block_room = ($item->hostel_block_no ?? '') . '/' . ($item->hostel_room_no ?? '');
        $faculty = $item->student_faculty ?? 'N/A';
        $father_name = $item->father_name ?? 'N/A';
        $balance_text = number_format($outstanding_balance, 2); // Format balance with 2 decimals

        // --- Calculate Row Height ---
        $pdf->SetFont('helvetica', '', 8);
        // Check for wrapping on Student Name and Father's Name using the new widths
        $name_height = $pdf->getStringHeight($w3 - 1, $student_name, false, true, '', 0);
        $father_height = $pdf->getStringHeight($w7 - 1, $father_name, false, true, '', 0);
        $row_height = max(6, $name_height, $father_height) + 1;

        // Check for page break using the public wrapper
        $pdf->PublicCheckPageBreak($row_height);

        $x = $margin_left;
        $y_start = $pdf->GetY();

        // 1. S.No (w1=10)
        $pdf->MultiCell($w1, $row_height, $row_count, $data_border_style, 'C', $fill, 0, $x, $y_start, true, 0, false, true, $row_height, 'M');
        $x += $w1;

        // 2. Student ID (w2=20)
        $pdf->MultiCell($w2, $row_height, $student_id, $data_border_style, 'C', $fill, 0, $x, $y_start, true, 0, false, true, $row_height, 'M');
        $x += $w2;

        // 3. Student Name (w3=45)
        $pdf->MultiCell($w3, $row_height, $student_name, $data_border_style, 'L', $fill, 0, $x, $y_start, true, 0, false, true, $row_height, 'M');
        $x += $w3;

        // 4. Father Name (w7=55) - MOVED & RESIZED
        $pdf->MultiCell($w7, $row_height, $father_name, $data_border_style, 'L', $fill, 0, $x, $y_start, true, 0, false, true, $row_height, 'M');
        $x += $w7;

        // 5. Hostel (w4=30)
        $pdf->MultiCell($w4, $row_height, $hostel_name_val, $data_border_style, 'L', $fill, 0, $x, $y_start, true, 0, false, true, $row_height, 'M');
        $x += $w4;

        // 6. Block/Room (w5=20)
        $pdf->MultiCell($w5, $row_height, $block_room, $data_border_style, 'C', $fill, 0, $x, $y_start, true, 0, false, true, $row_height, 'M');
        $x += $w5;

        // 7. Outstanding Balance (w8=20)
        $pdf->SetFont('helvetica', 'B', 8);
        // Since the query filters for > 0, the balance is always 'Dr' (Debit/Receivable)
        $pdf->MultiCell($w8, $row_height, $balance_text . ' Dr', $data_border_style, 'R', $fill, 1, $x, $y_start, true, 0, false, true, $row_height, 'M');
        $pdf->SetFont('helvetica', '', 8);
    }

    // --- GRAND TOTAL ROW (Corrected) ---
    $total_row_height = 7;
    $y_start = $pdf->GetY();

    $total_fill_color = [220, 220, 220];
    // Colspan width = Sum of W1 to W5 and W7 (10 + 20 + 45 + 55 + 30 + 20 = 180)
    $colspan_width = $w1 + $w2 + $w3 + $w7 + $w4 + $w5;

    $pdf->SetFillColor($total_fill_color[0], $total_fill_color[1], $total_fill_color[2]);
    $pdf->SetFont('helvetica', 'B', 9);
    $pdf->SetTextColor(0, 0, 0);

    $x = $margin_left;
    $line_height = $total_row_height;

    // 1. Colspan (GRAND TOTAL:) - Align left
    $pdf->MultiCell($colspan_width, $line_height, 'GRAND TOTAL:', 1, 'L', 1, 0, $x, $y_start, true, 0, false, true, $line_height, 'M');
    $x += $colspan_width;

    // 2. Final Total Receivable - Use $w8 (20mm)
    $final_balance_text = number_format($grand_total_receivable, 2) . ' Dr';
    $pdf->MultiCell($w8, $line_height, $final_balance_text, 1, 'R', 1, 1, $x, $y_start, true, 0, false, true, $line_height, 'M');

    // Draw a manual bottom line across the entire Grand Total row
    $pdf->SetLineStyle(['width' => 0.5, 'color' => [0, 0, 0]]);
    $pdf->Line($margin_left, $y_start + $line_height, $margin_left + $colspan_width + $w8, $y_start + $line_height);


    // Output PDF
    $pdf->Output(($hostel_name ?? 'N/A'). ' Receivable Report'.'.pdf', 'I');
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
