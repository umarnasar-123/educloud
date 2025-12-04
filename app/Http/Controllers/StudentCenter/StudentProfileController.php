<?php

namespace App\Http\Controllers\StudentCenter;

use App\Exports\allStudentsExport;
use App\Http\Controllers\Controller;
use App\Models\StudentProfile\StudentProfile;
use App\Models\Students\StudentAcademicDetail;
use App\Models\Students\StudentEnrollment;
use App\Models\Students\StudentEnrollmentReport;
use App\Models\User;
use App\Traits\SearchStudentSessionData;
use Auth;
use Carbon\Carbon;

use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Image;
use Log;
use Maatwebsite\Excel\Facades\Excel;
use PDF;
use Redirect;
use Session;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\URL;
use Barryvdh\DomPDF\Facade\Pdf as Dompdf;
use SimpleSoftwareIO\QrCode\Facades\QrCode;



class StudentProfileController extends Controller
{
    use SearchStudentSessionData;

    public function profile_view(Request $request)
    {
        // session()->flush();

        $this->SearchStudentRequestSession($request);
        $submitbtn = session('submitbtn'); // 'submitbtn' ki value retrieve karna
        $searchStudent = session('search_student');
        // dd($submitbtn,$searchStudent);
        $edit_std_info = false;

        $data = "";
        $student_id = "";
        $search_message = true;
        $emp_id = Auth::user()->emp_id;
        $SubmitBtn = isset($request->submitbtn) ? $request->submitbtn : $submitbtn;
        if (isset($SubmitBtn)) {
            // dd($request);
            $search_message = false;
            $student_id = isset($request->search_student) ? $request->search_student : $searchStudent;

            // $data=StudentEnrollment::where('student_id',$student_id)->first();
            // ->whereIn('program_id', function ($query) use ($emp_id) {
            //     $query->select('program_id')
            //         ->from(DB::raw("table(populate_programs('$emp_id'))"));
            // })

            $data = DB::table('students_enrollment_report')
                // ->whereIn('project_id', function ($query) use ($emp_id) {
                //     $query->select('project_id')
                //         ->from(DB::raw("table(populate_projects('$emp_id'))"));
                // })
                // ->whereIn('faculty_id', function ($query) use ($emp_id) {
                //     $query->select('faculty_id')
                //         ->from(DB::raw("table(populate_faculties('$emp_id'))"));
                // })
                ->where('student_id', $student_id)
                ->orwhere('reg_no', $student_id)
                ->first();
            $data = fetchLowercaseResults($data);
            // dd($data);
            $check_right_for_alumni = User::userhaspermission(10169);
            if ($check_right_for_alumni == true) {
                $edit_std_info = true;
            } elseif (isset($data->status)) {
                if ($data->status != "Alumni") {
                    $edit_std_info = true;
                }
            } else {
                $edit_std_info = false;
            }
        }

        if ($data != "") {
            $show_all_view = true;
        } else {
            $show_all_view = false;
        }

        return view('student_center.profile.view', compact(
            'data',
            'student_id',
            'show_all_view',
            'search_message',
            'edit_std_info'
        ));
    }


    public function allStdDataSearchscreen(Request $request)
    {
        $projects = DB::table('projects')->distinct()->pluck('project')->toArray();
        $faculties = DB::table('faculties')->distinct()->pluck('faculty_short_name')->toArray();

        $projects = fetchLowercaseResults($projects);
        $faculties = fetchLowercaseResults($faculties);



        return view('student_center.all_std_record.all_student_record', compact('projects', 'faculties'));
    }


    public function getColumnFilters()
    {
        $columns = [
            'student_id',
            'student_name',
            'father_name',
            'class_code',
            'project',
            'faculty',
            'program',
            'status',
            'student_email',
            'student_cell_no',
            'permanent_address',
            'reg_no',
            'section',
            'dob',
            'admission_date',
            'gender',
            'nationality',
            'student_nic',
            'father_nic',
            'guardian_nic',
            'year',
            'class_offer_type'
        ];

        $uniqueValues = [];
        foreach ($columns as $column) {
            $uniqueValues[$column] = DB::table('students_enrollment_report')
                ->whereNotNull($column)
                ->distinct()
                ->pluck($column)
                ->toArray();
        }

        // Return JSON response in the format that matches the column index for each dropdown
        return response()->json($uniqueValues);
    }




    public function allStdDataSearch(Request $request)
    {
        Log::info($request->all()); // Log the request data for debugging

        $emp_id = Auth::user()->emp_id;

        // Prepare the search panes data
        $searchPanesData = [
            'project' => DB::table('projects')->distinct()->pluck('project'),
            'faculty' => DB::table('faculties')->distinct()->pluck('faculty_short_name'),
            'program' => DB::table('programs')->distinct()->pluck('program_short_name'),
            'status' => DB::table('students_enrollment_report')->distinct()->pluck('status')
        ];

        $query = DB::table('students_enrollment_report as a')
            ->leftJoin('projects as p', 'a.project_id', '=', 'p.project_id')
            ->leftJoin('faculties as f', 'a.faculty_id', '=', 'f.faculty_id')
            ->leftJoin('programs as pr', 'a.program_id', '=', 'pr.program_id')
            ->leftJoin('student_convocation as sc', 'a.convocation_id', '=', 'sc.convocation_id')
            ->select(
                'a.student_id',
                'a.student_name',
                'a.father_name',
                'a.student_email',
                'a.student_cell_no',
                'a.section',
                'a.dob',
                'a.admission_date',
                'a.gender',
                'a.nationality',
                'a.father_nic',
                'a.guardian_nic',
                'a.class_offer_type',
                'a.reg_no',
                'a.year',
                'a.class_code',
                'sc.convocation_year',
                'a.permanent_address',
                'a.student_nic',
                'p.project',
                'f.faculty_short_name as faculty',
                'pr.program_short_name as program',
                'a.status'
            );
        //dd($query);

        // ->whereIn('student_id', function ($query) {
        //     $query->select('student_id')
        //         ->from('student_ledger_withbalance')
        //         ->where('balance', '!=', 0);
        // });

        // Handle filtering

        // $searchValue = $request->search['value'] ?? '';
        // // dd($searchValue);
        // if ($searchValue) {
        //     $query->where(function ($q) use ($searchValue) {
        //         $q->where('student_name', 'LIKE', "%$searchValue%")
        //             ->orWhere('father_name', 'LIKE', "%$searchValue%");
        //     });
        // }

        $columns = [
            'a.student_id',
            'a.student_name',
            'a.father_name',
            'a.class_code',
            'p.project',
            'f.faculty_short_name',
            'pr.program_short_name',
            'a.status',
            'sc.convocation_year',
            'a.student_email',
            'a.student_cell_no',
            'a.permanent_address',
            'a.reg_no',
            'a.section',
            'a.dob',
            'a.admission_date',
            'a.gender',
            'a.nationality',
            'a.student_nic',
            'a.father_nic',
            'a.guardian_nic',
            'a.year',
            'a.class_offer_type'
        ];


        $columnMap = [
            'student_id' => 'a.student_id',
            'reg_no' => 'a.reg_no',
            'student_name' => 'a.student_name',
            'father_name' => 'a.father_name',
            'class_code' => 'a.class_code',
            'project' => 'p.project',
            'faculty' => 'f.faculty_short_name',
            'program' => 'pr.program_short_name',
            'status' => 'a.status',
        ];

        foreach ($request->columns as $column) {
            $col = $column['data'];
            $searchValue = $column['search']['value'] ?? null;

            if (!empty($searchValue) && isset($columnMap[$col])) {
                $cleanSearchValue = strtolower(str_replace(' ', '', $searchValue));

                $query->whereRaw(
                    "LOWER(REPLACE({$columnMap[$col]}, ' ', '')) LIKE ?",
                    ["%{$cleanSearchValue}%"]
                );
            }
        }



        // foreach ($columns as $index => $column) {
        //     $columnFilterValue = $request->input("columns.$index.search.value");
        //     // dd($request->all());
        //     if (!empty($columnFilterValue)) {
        //         $query->whereRaw("LOWER($column) LIKE ?", ['%' . strtolower($columnFilterValue) . '%']);
        //     }
        // }



        if (isset($request->searchPanes)) {
            if (isset($request->searchPanes['project']) && is_array($request->searchPanes['project'])) {
                $query->whereIn('project', $request->searchPanes['project']);
            }
            if (isset($request->searchPanes['faculty']) && is_array($request->searchPanes['faculty'])) {
                $query->whereIn('faculty', $request->searchPanes['faculty']);
            }
            if (isset($request->searchPanes['program']) && is_array($request->searchPanes['program'])) {
                $query->whereIn('program_short_name', $request->searchPanes['program']);
            }
            if (isset($request->searchPanes['status']) && is_array($request->searchPanes['status'])) {
                $query->whereIn('status', $request->searchPanes['status']);
            }
        }
        // Ordering
        $orderColumn = $request->order[0]['column'] ?? 1;
        $orderDir = $request->order[0]['dir'] ?? 'asc';

        $query->orderBy($columns[$orderColumn], $orderDir);

        // Get total count
        $totalData = $query->count();

        // Pagination
        $data = $query->offset($request->start ?? 0)->limit($request->length ?? 10)
            ->get();
        //   $array = [
        //     "draw" => intval($request->draw ?? 0),
        //     "recordsTotal" => $totalData,
        //     "recordsFiltered" => $totalData,
        //     "data" => $data,
        //     "searchPanes" => $searchPanesData
        // ]
        // ;

        return response()->json([
            "draw" => intval($request->draw ?? 0),
            "recordsTotal" => $totalData,
            "recordsFiltered" => $totalData,
            "data" => $data,
            "projects" => $searchPanesData['project'],
            "searchPanes" => [
                "project" => $searchPanesData['project'],
                // "faculty" => $searchPanesData['faculty'],
                // "program" => $searchPanesData['program'],
                // "status" => $searchPanesData['status']
            ]
        ]);
    }

    public function exportAllStudent()
    {
        $emp_id = Auth::user()->emp_id;
        $std_list = DB::select("SELECT
        student_id,
        student_name,
        father_name,
        father_cell_no,
        student_email,
        student_cell_no,
        section,
        dob,
        admission_date,
        gender,
        nationality,
        father_nic,
        guardian_nic,
        reg_no,
        class_code,

        permanent_address,
        student_nic,
        (SELECT project FROM projects WHERE project_id = a.project_id) AS project,
        (SELECT NVL(faculty_short_name, faculty) FROM faculties WHERE faculty_id = a.faculty_id) AS Faculty,
        (SELECT NVL(program_short_name, program_name) FROM programs WHERE program_id = a.program_id) AS Program,
        status
        FROM
            students_enrollment_report a
        WHERE
            project_id IN (SELECT project_id FROM table(populate_projects('" . $emp_id . "')))
            AND faculty_id IN (SELECT faculty_id FROM table(populate_faculties('" . $emp_id . "')))
        ORDER BY
            UPPER(student_name)");

        //        $std_list = DB::select("
        //    SELECT *
        //    FROM (
        //        SELECT
        //            student_id,
        //            student_name,
        //            father_name,
        //            father_cell_no,
        //            student_email,
        //            student_cell_no,
        //            section,
        //            dob,
        //            admission_date,
        //            gender,
        //            nationality,
        //            father_nic,
        //            guardian_nic,
        //            reg_no,
        //            class_code,
        //            current_address,
        //            permanent_address,
        //            student_nic,
        //            (SELECT project FROM projects WHERE project_id = a.project_id) AS project,
        //            (SELECT NVL(faculty_short_name, faculty) FROM faculties WHERE faculty_id = a.faculty_id) AS Faculty,
        //            (SELECT NVL(program_short_name, program_name) FROM programs WHERE program_id = a.program_id) AS Program,
        //            status,
        //            CASE
        //                WHEN status = 'Active' THEN 'black'
        //                ELSE 'red'
        //            END AS the_color
        //        FROM students_enrollment_report a
        //        WHERE project_id IN (SELECT project_id FROM table(populate_projects('$emp_id')))
        //            AND faculty_id IN (SELECT faculty_id FROM table(populate_faculties('$emp_id')))
        //        ORDER BY UPPER(student_name)
        //    )
        //    WHERE ROWNUM <= 100
        //");
        $std_list_collection = collect($std_list);

        return Excel::download(new allStudentsExport($std_list_collection), 'all_student_data.xlsx');
    }

    public function nameCodeId(Request $request)
    {
        $input = $request->input('data');
        $status = $request->input('status');
        $f_name = $request->input('f_name');
        $pageroute = $request->input('pageroute');
        $userprofile = session()->get('userinfo');
        $emp_id = $userprofile->emp_id;
        // Your existing query here...
        // Keep the same query you provided but remove the 'order by' part as we will handle it with pagination.

        $students = DB::select("
            SELECT a.student_name AS card_title,
            a.student_id,
            a.father_name AS card_text,
            status,
            (SELECT project FROM projects WHERE project_id = a.project_id) || '(' || class_code || ')' AS card_subtext,
            CASE
            WHEN status <> 'Active' THEN 'red'
            ELSE 'black'
            END the_color
            FROM students_enrollment_report a
            WHERE ('$input' IS NOT NULL OR '$input' IS NOT NULL)
            AND (INSTR(UPPER(a.student_name), UPPER('$input')) > 0
           OR INSTR(UPPER(a.student_id), UPPER('$input')) > 0
           OR INSTR(UPPER(a.class_code), UPPER('$input')) > 0
           OR INSTR(UPPER(a.reg_no), UPPER('$input')) > 0
           OR INSTR(UPPER(a.student_cell_no), UPPER('$input')) > 0
           OR INSTR(UPPER(a.student_nic), UPPER('$input')) > 0
           OR '$input' IS NULL)
            AND (INSTR(UPPER(a.father_name), UPPER('$f_name')) > 0 OR '$f_name' IS NULL)
            AND (('$status' IS NULL OR '$status' = '' OR UPPER(a.status) = UPPER('$status')))
            AND project_id IN (SELECT project_id FROM table(populate_projects('$emp_id')))
            AND faculty_id IN (SELECT faculty_id FROM table(populate_faculties('$emp_id')))
");

        // Paginate the data
        $perPage = 10; // You can adjust this value to set the number of records per page.
        $currentPage = $request->input('page', 1);
        $pagedData = array_slice($students, ($currentPage - 1) * $perPage, $perPage);
        $students = new \Illuminate\Pagination\LengthAwarePaginator($pagedData, count($students), $perPage);
        $students->setPath(route('student-search-name-code-id')); // Adjust the route name accordingly.

        // Return the view with the paginated data
        return view('student_center.profile.ajax_response', ['students' => $students, 'pageroute' => $pageroute]);
    }

    public function nameCodeId_card(Request $request)
    {
        //dd($request->data);
        $input = $request->input('data');
        $userprofile = session()->get('userinfo');
        $emp_id = $userprofile->emp_id;

        // Your existing query here...
        // Keep the same query you provided but remove the 'order by' part as we will handle it with pagination.
        $data = DB::select("select project_id,faculty_id,program_id
        from students_enrollment_report where student_id='" . $request->data . "' ");
        $data = fetchLowercaseResults($data);

        // dd($data);
        //$student_id = $request->id;
        $student_id = $request->data;
        $project_id = $data[0]->project_id;
        $faculty_id = $data[0]->faculty_id;
        $program_id = $data[0]->program_id;
        //
        //        $student_id = '3215-2024';
        //        $project_id = '1';
        //        $faculty_id = '2';
        //        $program_id = '26';

        $student = DB::table('students_enrollment_report as a')
            ->select(
                'a.student_name as card_title',
                'a.student_id',
                'a.father_name as card_text',
                'a.status',
                DB::raw("CONCAT((
            SELECT project FROM projects WHERE project_id = a.project_id
        ), ' (', a.class_code, ')') AS card_subtext"),
                DB::raw(
                    "CASE WHEN a.status <> 'Active' THEN 'red' ELSE 'black' END AS the_color"
                )
            )
            ->whereRaw("INSTR(UPPER(a.student_id), UPPER(?)) > 0", [$input])
            ->first();
        $student = fetchLowercaseResults($student);

        // dd($student);

        $card_data = DB::select(
            "
    SELECT
        se.rfid,
        se.card_issued_status,
        se.card_dup_status,
        se.STUDENT_ID,
        se.REG_NO,
        UPPER(se.STUDENT_NAME) AS STUDENT_NAME,
        UPPER(se.FATHER_NAME) AS FATHER_NAME,
        UPPER(p.PROJECT) AS PROJECT,
        p.ADDRESS,
        pg.PROGRAM_SHORT_NAME,
        f.FACULTY,
        mcc.YEAR,
        UPPER(IFNULL(se.HOSTEL_STATUS, 'In Active')) AS HOSTEL_STATUS_BASE, -- Renamed to avoid conflict
        UPPER(IFNULL(se.TRANSPORT_STATUS, 'In Active')) AS TRANSPORT_STATUS_BASE, -- Renamed to avoid conflict

        -- SUBSTR() is replaced by SUBSTRING()
        SUBSTRING(STUDENT_NIC, 1, 1) AS N1,
        SUBSTRING(REPLACE(STUDENT_NIC, '-', ''), 2, 1) AS N2,
        SUBSTRING(REPLACE(STUDENT_NIC, '-', ''), 3, 1) AS N3,
        SUBSTRING(REPLACE(STUDENT_NIC, '-', ''), 4, 1) AS N4,
        SUBSTRING(REPLACE(STUDENT_NIC, '-', ''), 5, 1) AS N5,
        '-' AS N6,
        SUBSTRING(REPLACE(STUDENT_NIC, '-', ''), 6, 1) AS N7,
        SUBSTRING(REPLACE(STUDENT_NIC, '-', ''), 7, 1) AS N8,
        SUBSTRING(REPLACE(STUDENT_NIC, '-', ''), 8, 1) AS N9,
        SUBSTRING(REPLACE(STUDENT_NIC, '-', ''), 9, 1) AS N10,
        SUBSTRING(REPLACE(STUDENT_NIC, '-', ''), 10, 1) AS N11,
        SUBSTRING(REPLACE(STUDENT_NIC, '-', ''), 11, 1) AS N12,
        SUBSTRING(REPLACE(STUDENT_NIC, '-', ''), 12, 1) AS N13,
        SUBSTRING(REPLACE(STUDENT_NIC, '-', ''), 13, 1) AS N14,
        SUBSTRING(REPLACE(STUDENT_NIC, '-', ''), 14, 1) AS N15,
        se.STUDENT_CELL_NO,
        IFNULL(bg.BLOOD_GROUP, '------') AS BLOOD_GROUP, -- NVL() replaced by IFNULL()
        se.DOB,
        se.PERMANENT_ADDRESS,
        mcc.BATCH_ENROLLMENT_DATE AS PROGRAM_START_DATE,

        -- Oracle date math replaced by DATE_ADD()
        DATE_ADD(mcc.BATCH_ENROLLMENT_DATE, INTERVAL pg.DURATION_IN_YEARS YEAR) AS PROGRAM_END_DATE,

        se.ADMISSION_DATE,

        -- || replaced by CONCAT()
        CONCAT(se.STUDENT_ID, (
            SELECT class_code FROM main_class_codes WHERE class_code_id = se.class_code_id
        )) AS BAR_CODE,

        -- || and NVL() replaced by CONCAT() and IFNULL()
        CASE
            WHEN p.PROJECT_ID = 1 THEN CONCAT('HOSTEL STATUS: ', UPPER(IFNULL(se.HOSTEL_STATUS, '-----')))
            ELSE NULL
        END AS HOSTEL_STATUS,

        -- || and NVL() replaced by CONCAT() and IFNULL()
        CASE
            WHEN p.PROJECT_ID = 1 THEN CONCAT('TRANSPORT STATUS: ', UPPER(IFNULL(se.TRANSPORT_STATUS, '-----')))
            ELSE NULL
        END AS TRANSPORT_STATUS,

        se.GENDER
    FROM students_enrollment se
    JOIN main_class_codes mcc ON mcc.CLASS_CODE_ID = se.CLASS_CODE_ID
    JOIN programs pg ON pg.PROGRAM_ID = mcc.PROGRAM_ID
    JOIN faculties f ON pg.FACULTY_ID = f.FACULTY_ID
    JOIN projects p ON mcc.PROJECT_ID = p.PROJECT_ID
    LEFT JOIN blood_groups bg ON se.BLOOD_GROUP_ID = bg.BLOOD_GROUP_ID
    LEFT JOIN students_pictures sp ON sp.STUDENT_ID = se.STUDENT_ID
    WHERE se.STATUS = 'Active'
        -- Use secure parameter binding (?) for variables
        AND (se.STUDENT_ID = ? OR ? IS NULL)
        AND (p.PROJECT_ID = ? OR ? IS NULL)
        AND (f.FACULTY_ID = ? OR ? IS NULL)
        AND (pg.PROGRAM_ID = ? OR ? IS NULL)
    ",
            [
                $student_id,
                $student_id,
                $project_id,
                $project_id,
                $faculty_id,
                $faculty_id,
                $program_id,
                $program_id
            ]
        );
        $card_data = fetchLowercaseResults($card_data);


        //     $card_data = DB::select("
        //     SELECT
        //         --se.PIC,
        //              se.rfid,
        //         se.card_issued_status,
        //         se.card_dup_status,
        //        se.STUDENT_ID,
        //        se.REG_NO,
        //        UPPER(se.STUDENT_NAME) AS STUDENT_NAME,
        //        UPPER(se.FATHER_NAME) AS FATHER_NAME,
        //        UPPER(p.PROJECT) AS PROJECT,
        //        p.ADDRESS,
        //        pg.PROGRAM_SHORT_NAME,
        //        f.FACULTY,
        //        mcc.YEAR,
        //        UPPER(NVL(se.HOSTEL_STATUS, 'In Active')) AS HOSTEL_STATUS,
        //        UPPER(NVL(se.TRANSPORT_STATUS, 'In Active')) AS TRANSPORT_STATUS,
        //        SUBSTR(STUDENT_NIC, 1, 1) AS N1,
        //        SUBSTR(REPLACE(STUDENT_NIC, '-', ''), 2, 1) AS N2,
        //        SUBSTR(REPLACE(STUDENT_NIC, '-', ''), 3, 1) AS N3,
        //        SUBSTR(REPLACE(STUDENT_NIC, '-', ''), 4, 1) AS N4,
        //        SUBSTR(REPLACE(STUDENT_NIC, '-', ''), 5, 1) AS N5,
        //        '-' AS N6,
        //        SUBSTR(REPLACE(STUDENT_NIC, '-', ''), 6, 1) AS N7,
        //        SUBSTR(REPLACE(STUDENT_NIC, '-', ''), 7, 1) AS N8,
        //        SUBSTR(REPLACE(STUDENT_NIC, '-', ''), 8, 1) AS N9,
        //        SUBSTR(REPLACE(STUDENT_NIC, '-', ''), 9, 1) AS N10,
        //        SUBSTR(REPLACE(STUDENT_NIC, '-', ''), 10, 1) AS N11,
        //        SUBSTR(REPLACE(STUDENT_NIC, '-', ''), 11, 1) AS N12,
        //        SUBSTR(REPLACE(STUDENT_NIC, '-', ''), 12, 1) AS N13,
        //        '-' AS N14,
        //        SUBSTR(REPLACE(STUDENT_NIC, '-', ''), 13, 1) AS N15,
        //        se.STUDENT_CELL_NO,
        //        NVL(bg.BLOOD_GROUP, '------') AS BLOOD_GROUP,
        //        se.DOB,
        //        se.PERMANENT_ADDRESS,
        //        mcc.BATCH_ENROLLMENT_DATE AS PROGRAM_START_DATE,
        //        mcc.BATCH_ENROLLMENT_DATE + (pg.DURATION_IN_YEARS * 365) AS PROGRAM_END_DATE,
        //        se.ADMISSION_DATE,
        //        se.STUDENT_ID || (SELECT class_code
        //                          FROM main_class_codes
        //                          WHERE class_code_id = se.class_code_id) AS BAR_CODE,
        //        CASE
        //            WHEN p.PROJECT_ID = 1 THEN 'HOSTEL STATUS: ' || UPPER(NVL(se.HOSTEL_STATUS, '-----'))
        //            ELSE NULL
        //        END AS HOSTEL_STATUS,
        //        CASE
        //            WHEN p.PROJECT_ID = 1 THEN 'TRANSPORT STATUS: ' || UPPER(NVL(se.TRANSPORT_STATUS, '-----'))
        //            ELSE NULL
        //        END AS TRANSPORT_STATUS,
        //        se.GENDER
        // FROM students_enrollment se
        // JOIN main_class_codes mcc ON mcc.CLASS_CODE_ID = se.CLASS_CODE_ID
        // JOIN programs pg ON pg.PROGRAM_ID = mcc.PROGRAM_ID
        // JOIN faculties f ON pg.FACULTY_ID = f.FACULTY_ID
        // JOIN projects p ON mcc.PROJECT_ID = p.PROJECT_ID
        // LEFT JOIN blood_groups bg ON se.BLOOD_GROUP_ID = bg.BLOOD_GROUP_ID
        // LEFT JOIN students_pictures sp ON sp.STUDENT_ID = se.STUDENT_ID
        // WHERE se.STATUS = 'Active'
        //   AND (se.STUDENT_ID = '$student_id' OR '$student_id' IS NULL)
        //   AND (p.PROJECT_ID = '$project_id' OR '$project_id' IS NULL)
        //   AND (f.FACULTY_ID = '$faculty_id' OR '$faculty_id' IS NULL)
        //   AND (pg.PROGRAM_ID = '$program_id' OR '$program_id' IS NULL)
        //     ");

        // dd($card_data);
        // Return the view with the paginated data
        return view('student_center.profile.ajax_response_card', ['student' => $student, 'card_data' => $card_data[0]]);
    }


    public function profile_attachment_delete(Request $request)
    {
        $selectedItems = $request->input('selectedItems');
        $student_id = $request->input('student_id');
        if ($selectedItems != null) {

            // GET OLD ATTACHMENTS
            $student_attachment = [];
            $old_attachment = StudentEnrollment::where('student_id', $student_id)->first();
            if (isset($old_attachment->attachments)) {
                foreach (json_decode($old_attachment->attachments) as $key => $value) {
                    if (!in_array($value, $selectedItems)) {
                        $student_attachment[] = $value;
                    } else {
                        // If the $value is found in $selectedItems, remove its attachment and delete the file.
                        $attachment_path = public_path() . '/students/university/' . $student_id . '/' . $value;
                        if (file_exists($attachment_path)) {
                            unlink($attachment_path); // This will delete the file from the folder.
                        }
                    }
                }
            }
            // GET OLD ATTACHMENTS

            // Student Attachments Delete
            if (isset($student_attachment)) {
                $data = StudentEnrollment::where('student_id', $student_id)->update([
                    'attachments' => json_encode($student_attachment)
                ]);
            }
            // Student Attachments Delete
        } else {
            return response()->json(['error' => true]);
        }
        // dd($selectedItems,$student_id,$old_attachment,$student_attachment);

        return response()->json(['success' => true]);
    }

    public function profile_update(Request $request)
    {
        $userprofile = session()->get('userinfo');
        $emp_id = $userprofile->emp_id;
        $student_id = base64_decode($request->student_id);
        // GET OLD ATTACHMENTS
        $old_attachment = StudentEnrollment::where('student_id', $student_id)->first();
        $old_attachment = fetchLowercaseResults($old_attachment);

        // dd($old_attachment);
        if (isset($old_attachment->attachments)) {
            foreach (json_decode($old_attachment->attachments) as $key => $value) {
                $student_attachment[] = $value;
            }
        }

        if (isset($old_attachment->tax_attachments)) {
            foreach (json_decode($old_attachment->tax_attachments) as $key => $value) {
                $student_attachment_tax[] = $value;
            }
        }
        // GET OLD ATTACHMENTS

        if ($request->hasfile('student_documents')) {
            foreach ($request->file('student_documents') as $image) {
                // $ext=$image->getClientOriginalExtension();
                $file_extension = $image->extension();
                $filename = str_replace(' ', '_', date('Y-m-d') . rand(1, 999) . '-' . $student_id . '.' . $file_extension);
                $image->move(public_path() . '/students/university/' . $student_id . '/', $filename);
                $student_attachment[] = $filename;
            }
        }

        if ($request->hasfile('tax_student_documents')) {
            foreach ($request->file('tax_student_documents') as $image) {
                // $ext=$image->getClientOriginalExtension();
                $file_extension = $image->extension();
                $filename = str_replace(' ', '_', date('Y-m-d') . rand(1, 999) . '-' . $student_id . '.' . $file_extension);
                $image->move(public_path() . '/students/university/tax/' . $student_id . '/', $filename);
                $student_attachment_tax[] = $filename;
            }
        }

        $input = $request->all();
        $input = $request->except(['student_documents', 'tax_student_documents', 'userinfo', '_token']);
        $student_id = base64_decode($input['student_id']);
        // Student Enrollment Table START
        $input['student_id'] = $student_id;
        $input['update_date'] = date('Y-m-d');
        $input['update_user'] = $emp_id;
        $input['scroll_no'] = $request->input('scroll_no');

        if (isset($input['reg_no'])) {
            $input['entry_user_enrollment'] = $emp_id;
        }

        if (isset($input['admission_date'])) {
            $input['admission_date'] = date('Y-m-d', strtotime($input['admission_date']));
        } else {
            $input['admission_date'] = null;
        }

        // Student Attachments
        if (isset($student_attachment)) {
            $input['attachments'] = json_encode($student_attachment);
        }

        if (isset($student_attachment_tax)) {
            $input['tax_attachments'] = json_encode($student_attachment_tax);
        }

        // Student Attachments
        $data = StudentEnrollment::where('student_id', $student_id)->update($input);

        // Student Enrollment Table END
        return back()->with('status', 'Record Updated Successfully');
    }

    public function academic_details(Request $request)
    {
        $this->SearchStudentRequestSession($request);
        // dd($request);
        $input = $request->all();
        $student_id = base64_decode($input['id']);
        // $data = StudentEnrollment::where('student_id', $student_id)->first();
        $data = DB::table('students_enrollment_report')
            // ->whereIn('project_id', function ($query) use ($emp_id) {
            //     $query->select('project_id')
            //         ->from(DB::raw("table(populate_projects('$emp_id'))"));
            // })
            // ->whereIn('faculty_id', function ($query) use ($emp_id) {
            //     $query->select('faculty_id')
            //         ->from(DB::raw("table(populate_faculties('$emp_id'))"));
            // })
            ->where('student_id', $student_id)
            ->first();
        $academic_data = DB::table('student_academic_detail')->select('*')->where('student_id', $student_id)->orderby('sno', 'asc')->get();

        return view('student_center.profile.academic_details', compact('data', 'academic_data', 'student_id'));
    }

    public function academic_details_add_qualification_row_get()
    {
        $add = '';
        $eligibility_crieteria_list = DB::table('eligibility_crieteria')->get();

        $eligibility_crieteria_list_dropdown = '';

        $eligibility_crieteria_list_dropdown .= '<option value="">&nbsp;</option>';
        foreach ($eligibility_crieteria_list as $key => $item) {
            $eligibility_crieteria_list_dropdown .= '<option value="' . $item->eligibility_id . '">&nbsp;' . $item->eligibility . '</option>';
        }

        $add .= '<tr>';
        $add .= '<td class="t-Report-cell" align="center" headers="CHECK$01">';
        $add .=
            '<input type="checkbox" name="record2" value="1" class="u-TF-item u-TF-item--checkbox row-selector" id="f01_0001" autocomplete="off">';
        $add .= '</td>';
        $add .= '<td class="t-Report-cell" headers="MONTH">';
        $add .= '<input type="text" name="sno[]" id="" style="width: 40px;text-align: center;">';
        $add .= '</td>';
        $add .= '<td class="t-Report-cell" headers="SEMESTER_ID" align="center">';
        $add .=
            '<select name="eligibility_id[]" class="u-TF-item u-TF-item--select " id="" autocomplete="off">' . $eligibility_crieteria_list_dropdown . '</select>';
        $add .= '</td>';
        $add .= '<td class="t-Report-cell" align="center" headers="INSTALLMENT_NO">';
        $add .=
            '<input type="text" name="specialization[]" class="u-TF-item u-TF-item--text " style="text-align:center;" id="f05_0001" autocomplete="off">';
        $add .= '</td>';
        $add .= '<td class="t-Report-cell" align="center" headers="INSTALLMENT_NO">';
        $add .=
            '<input type="text" name="institute[]" class="u-TF-item u-TF-item--text " style="text-align:center;" id="f05_0001" autocomplete="off">';
        $add .= '</td>';
        $add .= '<td class="t-Report-cell" align="center" headers="INSTALLMENT_NO">';
        $add .=
            '<input type="text" name="board[]" class="u-TF-item u-TF-item--text " style="text-align:center;" id="f05_0001" autocomplete="off">';
        $add .= '</td>';
        $add .= '<td class="t-Report-cell" align="center" headers="INSTALLMENT_NO">';
        $add .=
            '<input type="text" name="exam_rollno[]" class="u-TF-item u-TF-item--text " style="text-align:center;width: 40px;" id="f05_0001" autocomplete="off">';
        $add .= '</td>';
        $add .= '<td class="t-Report-cell" align="center" headers="INSTALLMENT_NO">';
        $add .=
            '<input type="text" name="passing_year[]" class="u-TF-item u-TF-item--text " style="text-align:center;width: 40px;" id="f05_0001" autocomplete="off">';
        $add .= '</td>';
        $add .= '<td class="t-Report-cell" align="center" headers="AMOUNT">';
        $add .=
            '<select name="annual_supply[]" class="u-TF-item u-TF-item--select " id="f09_0001" autocomplete="off">';
        $add .= '<option value="Annual">Annual</option>';
        $add .= '<option value="Supply">Supply</option>';
        $add .= '<option value="" selected="selected"></option>';
        $add .= '</select>';
        $add .= '</td>';
        $add .= '<td class="t-Report-cell" align="center" headers="INSTALLMENT_NO">';
        $add .=
            '<input type="text" name="obtained_marks[]" class="u-TF-item u-TF-item--text " style="text-align:center;width: 40px;" id="f05_0001" autocomplete="off">';
        $add .= '</td>';
        $add .= '<td class="t-Report-cell" align="center" headers="INSTALLMENT_NO">';
        $add .=
            '<input type="text" name="total_marks[]" class="u-TF-item u-TF-item--text " style="text-align:center;width: 40px;" id="f05_0001" autocomplete="off">';
        $add .= '</td>';
        $add .=
            '<td class="t-Report-cell" align="center" headers="INSTALLMENT_NO"></td>';
        $add .= '<td class="t-Report-cell" align="center" headers="INSTALLMENT_NO">';
        $add .=
            '<input type="text" name="gpa[]" class="u-TF-item u-TF-item--text " style="text-align:center;width: 40px;" id="f05_0001" autocomplete="off">';
        $add .= '</td>';
        $add .= '</tr>';

        return response()->json([
            'append_row' => $add
        ]);
    }

    public function academic_details_store(Request $request)
    {
        $data = $request->all();
        $userprofile = session()->get('userinfo');
        $emp_id = $userprofile->emp_id;

        $pass_status_0 = StudentAcademicDetail::where('student_id', $data['student_id'])->update(['status' => 0]);

        foreach ($data['sno'] as $key => $sno) {
            StudentAcademicDetail::insert(
                [
                    'student_id' => $data['student_id'],
                    'sno' => $sno,
                    'institute' => $data['institute'][$key],
                    'eligibility_id' => $data['eligibility_id'][$key],
                    'exam_rollno' => $data['exam_rollno'][$key],
                    'passing_year' => $data['passing_year'][$key],
                    'obtained_marks' => $data['obtained_marks'][$key],
                    'total_marks' => $data['total_marks'][$key],
                    'gpa' => $data['gpa'][$key],
                    'specialization' => $data['specialization'][$key],
                    'board' => $data['board'][$key],
                    'entry_user' => $emp_id,
                    'annual_supply' => $data['annual_supply'][$key]
                ]
            );
        }
        $delete_status_0 = StudentAcademicDetail::where('student_id', $data['student_id'])->where('status', 0)->delete();

        return back()->with('status', 'Record Added Successfully');
    }

    public function profile_create(Request $request)
    {
        // Get Student Fee By Class Code id & Semester id

        // $get_std_feeses=DB::table('class_code_semester_fee')->where('class_code_id','3088')->get();
        // dd($get_std_feeses);

        // Get Student Fee By Class Code id & Semester id

        //Join Example
        // $leagues = DB::table('students_enrollment')
        // ->select('*')
        // ->join('main_class_codes', 'main_class_codes.class_code_id', '=', 'students_enrollment.class_code_id')
        // ->join('student_academic_detail', 'student_academic_detail.student_id', '=', 'students_enrollment.student_id')
        // ->join('student_bank_voucher_detail', 'student_bank_voucher_detail.student_id', '=', 'students_enrollment.student_id')
        // ->where('students_enrollment.student_id', '2100-2020')
        // ->get();
        // if ($leagues->isEmpty()) {
        //     $leagues="Empty";
        // }
        // dd($leagues);
        //Join Example
        $data = "";
        $search_iquiry_id = "";
        if (isset($request->search)) {
            $search_iquiry_id = $request->search;
            $data = DB::table('admission_inquiry')->where('inquiry_id', $request->search)->first();
        }

        $userprofile = session()->get('userinfo');
        $emp_id = $userprofile->emp_id;
        // $today_enroll_std = StudentEnrollment::where('entry_user', $emp_id)->where('entry_date', date('Y-m-d'))->orderby('student_id', 'DESC')->get();
        $today_enroll_std = DB::table('students_enrollment_report')->where('entry_user', $emp_id)->where('entry_date', date('Y-m-d'))->orderby('student_id', 'DESC')->get();
        $today_enroll_std = fetchLowercaseResults($today_enroll_std);

        return view('student_center.profile.create', compact('today_enroll_std', 'data', 'search_iquiry_id'));
    }

    public function profile_store(Request $request)
    {
        if ($request->class_code_id == null) {
            // dd(2);
            return back();
        }
        //  dd(1);
        $program = DB::table('main_class_codes')->where('class_code_id', $request->class_code_id)->first();
        $program = fetchLowercaseResults($program);

        $selected_program = DB::table('programs')->where('program_id', '=', $program->program_id)->first();
        $selected_program = fetchLowercaseResults($selected_program);

        $update_value = array(
            'program_id' => $program->program_id,
            'project_id' => $program->project_id,
            'faculty_id' => $selected_program->faculty_id
        );

        $update_inquiry_program = DB::table('admission_inquiry')->where('inquiry_id', $request->inquiry_id)
            ->update($update_value);

        //        dd($update_inquiry_program);
        // dd($request);
        // **Student ID**
        // $last=StudentEnrollment::where('student_id','3179-2022')->first();
        // $last=StudentEnrollment::where('student_id','55-2023')->first();
        // $last=StudentEnrollment::where('student_id','2775-2021')->first();
        // $last=StudentEnrollment::where('student_id','like','%-2023%')->orderby('entry_date','desc')->orderby('student_id','desc')->first();

        // $check_std_id_in_main_class_code=DB::table('main_class_codes')->where('class_code_id',$request->class_code_id)->first();
        $userprofile = session()->get('userinfo');
        $emp_id = $userprofile->emp_id;
        $password = '123456789';

        // $last_std_id = StudentEnrollment::where('student_id', 'like', '%-' . $request->year . '%')->orderby('entry_date', 'desc')->orderby('student_id', 'desc')->first();

        // if (isset($last_std_id)) {
        //     $get_last_std_id = $last_std_id->student_id;
        //     $student_id = explode("-", $get_last_std_id);
        //     $new_std_id = $student_id[0] + 1 . '-' . $request->year;
        // } else {
        //     $new_std_id = 1 . '-' . $request->year;
        // }
        $year = $request->year ?? Carbon::now()->format('Y');
        if (config('database.default') === 'oracle') {
            $roll = DB::table('students_enrollment')
                ->selectRaw("
            COALESCE(MAX(TO_NUMBER(SUBSTR(REPLACE(student_id, 'S', ''), 1, INSTR(REPLACE(student_id, 'S', '') || '-', '-') - 1))), 0) AS max_roll")
                ->whereRaw("SUBSTR(REPLACE(student_id, 'S', ''), -4) = ?", [$year])
                ->value('max_roll');
        } else {
            $roll = DB::table('students_enrollment')
                ->selectRaw("
        COALESCE(
            MAX(
                CAST(
                    SUBSTRING_INDEX(REPLACE(student_id, 'S', ''), '-', 1) AS UNSIGNED
                )
            ),
            0
        ) AS max_roll
    ")
                ->whereRaw("RIGHT(student_id, 4) = ?", [$year])
                ->value('max_roll');
        }

        if (config('database.default') === 'oracle') {

            $new_std_id = ($roll + 1) . '-' . $year;
            $husis_password_hash = DB::select("select custom_hash('" . $new_std_id . "','" . $password . "') as lv_hashpassword from dual");
            $husis_password = $husis_password_hash[0]->lv_hashpassword;
        } else {


            $currentDate = now()->format('m-d');

            $currentSemester = DB::table('semester_session')
                ->select('semester_name')
                ->whereRaw("? BETWEEN session_start_date AND session_end_date", [$currentDate])
                ->value('semester_name');



            $new_std_id = ($roll + 1) . '-' . $currentSemester . '-' . $year;

            $hashedPassword = Hash::make($password);
            $husis_password = $hashedPassword;
            // dd($husis_password);

        }



        $class_code = DB::table('main_class_codes')
            ->where('class_code_id', $request->class_code_id)
            ->first();
        $class_code = fetchLowercaseResults($class_code);


        // Retrieve semester ID and crhr_flag
        $semesterId = DB::table('semesters')->where('semester_id', $class_code->semester_id)->value('semester_id');
        $crhrFlag = DB::table('class_code_semester_fee')
            ->where('class_code_id', $request->class_code_id)
            ->orderBy('month', 'asc')
            ->value('crhr_flag');
        $crhrFlag = fetchLowercaseResults($crhrFlag);


        $perPaperFee = null;
        $perCrhrFee = null;

        if ($semesterId === 0) {
            $perPaperFee = DB::table('class_code_semester_fee')
                ->where([
                    ['semester_id', '=', 0],
                    ['installment_no', '=', 1],
                    ['class_code_id', '=', $request->class_code_id],
                ])
                ->orderBy('month', 'asc')
                ->value('per_course_fee');
        } elseif ($semesterId === 1 && is_null($crhrFlag)) {
            $perPaperFee = DB::table('class_code_semester_fee')
                ->where([
                    ['semester_id', '=', 1],
                    ['class_code_id', '=', $request->class_code_id],
                ])
                ->orderBy('month', 'asc')
                ->value('per_course_fee');
        } elseif ($semesterId === 1 && $crhrFlag === 'Y') {
            $perCrhrFee = DB::table('class_code_semester_fee')
                ->where([
                    ['semester_id', '=', 1],
                    ['crhr_flag', '=', 'Y'],
                    ['class_code_id', '=', $request->class_code_id],
                ])
                ->orderBy('month', 'asc')
                ->value('per_crhr_fee');
        }

        $data = $request->all();
        $data = $request->except(['userinfo', 'year', '_token']);
        $data['student_id'] = $new_std_id;
        $data['filer_non_filer'] = "Non ATL";
        $data['student_name'] = Str::upper($data['student_name']);
        $data['father_name'] = Str::upper($data['father_name']);
        $data['password'] = $husis_password;
        $data['per_paper_fee'] = $perPaperFee;
        $data['per_crhr_fee'] = $perCrhrFee;

        StudentEnrollment::insert($data);

        $created_date = date('Y-m-d');

        DB::table('std_profile_verification')->insert(
            [
                'student_id' => $new_std_id,
                'created_at' => $created_date
            ]
        );

        // Get Student Fee By Class Code id & Semester id
        // $get_std_feeses=DB::table('class_code_semester_fee')->where('class_code_id',$request->class_code_id)->get()->toArray();
        // foreach ($get_std_feeses as $key => $value) {
        //     DB::table('student_semester_fee')->insert(
        //         [
        //             'student_id'     => $data['student_id'],
        //             'semester_id'     => $value->semester_id,
        //             'installment_no'     => $value->installment_no,
        //             'month'     => $value->month,
        //             'detail_account_id'     => $value->detail_account_id,
        //             'amount'     => $value->amount,
        //             'entry_date'     => date('Y-m-d'),
        //             'entry_user'     => $emp_id
        //          ]
        //         );
        //     }
        // Get Student Fee By Class Code id & Semester id

        return redirect('studentcenter/profile/created-success?id=' . base64_encode($new_std_id) . '')->with('status', 'Student Added Successfully');
    }

    public function profile_created_success(Request $request)
    {
        // dd(base64_encode('2100-2020'));
        $userprofile = session()->get('userinfo');
        $emp_id = $userprofile->emp_id;
        $student_id = base64_decode($request->id);
        // dd($student_id);
        $data = DB::table('students_enrollment')->where('student_id', $student_id)->first();
        $data = fetchLowercaseResults($data);
        // $data=StudentEnrollment::where('student_id','283-2023')->first();
        $today_enroll_std = DB::table('students_enrollment_report')->where('entry_user', $emp_id)->where('entry_date', date('Y-m-d'))->orderby('student_id', 'DESC')->get();
        $today_enroll_std = fetchLowercaseResults($today_enroll_std);

        // dd($today_enroll_std);

        return view('student_center.profile.std_created_success', compact('data', 'student_id', 'today_enroll_std'));
    }

    //Ajax START
    public function get_program_by_projectid(Request $request)
    {
        $emp_id = Auth::user()->emp_id;
        $project_id = $request->project_id;
        $getprograms_id = DB::table('programs_accessible_in_project')->where('project_id', $project_id)->get();
        foreach ($getprograms_id as $key => $value) {
            $program_id[] = $value->program_id;
        }

        $programs_list = DB::table('programs')
            ->whereIn('program_id', $program_id)
            // ->whereIn('program_id', function ($query) use ($emp_id) {
            //     $query->select('program_id')
            //         ->from(DB::raw("table(populate_programs('$emp_id'))"));
            // })
            ->where('program_status', 'Active')
            ->orderby('program_short_name', 'ASC')->get();

        return response()->json([
            'programs_list' => $programs_list
        ]);
    }

    public function get_semesterclass_by_programid(Request $request)
    {
        $project_id = $request->project_id;
        $program_id = $request->program_id;
        // dd($project_id,$program_id);

        $semesters_list = DB::select('select semester_name as semester_name,semester_id as semester_id
        from semesters
        where semester_id in (select semester_id as semester_id from main_class_codes where program_id=' . $program_id . ')
        and  semester_id in (select semester_id as semester_id from semester_accessible_in_project where project_id=' . $project_id . ')
        order by semester_id');

        //Trial
        return response()->json([
            'semesters_list' => $semesters_list
        ]);
    }

    public function get_classcode_by_semesterclass(Request $request)
    {
        $project_id = $request->project_id;
        $program_id = $request->program_id;
        $semester_id = $request->semester_id;

        //Trial
        $classcodes_list = DB::select('select class_code,class_code_id
         from main_class_codes
         where project_id=' . $project_id . '
         and   program_id=' . $program_id . '
         and   semester_id=' . $semester_id . '
         and   class_code_id in (select distinct class_code_id from class_code_Semester_fee)
         order by class_code_id');

        //Trial
        return response()->json([
            'classcodes_list' => $classcodes_list
        ]);
    }

    //Ajax END

    //**Enrollment Form**

    public function std_enrollment_form(Request $request)
    {
        $this->SearchStudentRequestSession($request);
        $submitbtn = session('submitbtn'); // 'submitbtn' ki value retrieve karna
        $searchStudent = session('search_student');
        $download_btn = false;
        $data = "";
        $student_id = "";
        $search_message = true;
        $SubmitBtn = isset($request->submitbtn) ? $request->submitbtn : $submitbtn;

        if (isset($SubmitBtn)) {
            $search_message = false;
            $student_id = isset($request->search_student) ? $request->search_student : $searchStudent;
            // $data=StudentEnrollment::where('student_id',$student_id)->first();
            $emp_id = Auth::user()->emp_id;
            $data = DB::table('students_enrollment_report')
                // ->whereIn('project_id', function ($query) use ($emp_id) {
                //     $query->select('project_id')
                //         ->from(DB::raw("table(populate_projects('$emp_id'))"));
                // })
                // ->whereIn('faculty_id', function ($query) use ($emp_id) {
                //     $query->select('faculty_id')
                //         ->from(DB::raw("table(populate_faculties('$emp_id'))"));
                // })
                ->where('student_id', $student_id)
                ->first();
            $data = fetchLowercaseResults($data);

            $std_data = DB::table('students_enrollment_report')->where('student_id', $student_id)->first();
            $std_data = fetchLowercaseResults($std_data);

            $std_academic_data = DB::table('student_academic_detail')->where('student_id', $student_id)->count();

            $std_academic_data = fetchLowercaseResults($std_academic_data);

            // if (isset($std_data->admission_date) && $std_data->student_name != null && $std_data->father_name != null && $std_data->dob != null && $std_data->gender != null && $std_data->religion != null && $std_data->nationality != null && $std_data->permanent_address != null && $std_data->current_address != null && $std_data->student_cell_no != null && $std_data->student_email != null && $std_data->student_nic != null && $std_academic_data >= 2) {
            $download_btn = true;
            // } else {
            // $download_btn = false;
            // }
        }

        if ($data != "") {
            $show_all_view = true;
        } else {
            $show_all_view = false;
        }

        return view('student_center.profile.std_enrollment_form', compact('data', 'student_id', 'show_all_view', 'search_message', 'download_btn'));
    }

    public function std_enrollment_pdf($id)

    {

        $student_id = decrypt($id);

        \Illuminate\Support\Facades\Config::set('tcpdf.page_orientation', 'P');



        // --- 1. DATA FETCHING ---

        $data = DB::table('students_enrollment_report')->where('student_id', $student_id)->first();

        // Helper function assumed from your context

        if (function_exists('fetchLowercaseResults')) {

            $data = fetchLowercaseResults($data);
        }



        $image_blob = DB::table('students_pictures')->where('student_id', $student_id)->first();

        if (function_exists('fetchLowercaseResults')) {

            $image_blob = fetchLowercaseResults($image_blob);
        }

        $std_pic = isset($image_blob) ? $image_blob->pic : "";



        $university = DB::table('universities')->select('name', 'city', 'logo')->where('id', 1)->first();

        if (function_exists('fetchLowercaseResults')) {

            $university = fetchLowercaseResults($university);
        }

        $logo = public_path($university->logo);



        // --- 2. EXTEND TCPDF CLASS FOR CUSTOM FOOTER ---

        // We create an anonymous class extending TCPDF to handle the footer on every page

        $pdf = new class('P', 'mm', 'A4', true, 'UTF-8', false) extends \TCPDF {

            public $footer_ref; // To pass the ref number



            // Disable Header (we will draw it manually on page 1)

            public function Header() {}



            // Custom Footer

            public function Footer()
            {

                $this->SetY(-15);

                $this->SetFont('helvetica', 'I', 8);

                $this->SetTextColor(100, 100, 100);



                // Text requested by user

                $html = 'This document is system generated (Ref: ' . $this->footer_ref . '). Errors and omissions excepted.<br>Printed on: ' . date('d-M-Y H:i A');



                $this->writeHTMLCell(0, 0, '', '', $html, 0, 1, 0, true, 'C', true);
            }
        };



        // Pass the Reference Number (CMS ID or similar) to the footer

        $pdf->footer_ref = $data->student_id;



        // --- 3. TCPDF CONFIGURATION ---

        $pdf->SetTitle('Official Student Profile');

        $pdf->SetAuthor('University Registrar Office');

        $pdf->SetMargins(12, 12, 12);

        $pdf->SetAutoPageBreak(TRUE, 20); // Bottom margin for auto break

        $pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);



        // --- 4. STYLING ---

        // Professional color palette and CSS

        $style = '

    <style>

        table { border-collapse: collapse; width: 100%; border-spacing: 0; }

        .header-bg { background-color: #2c3e50; color: #ffffff; font-weight: bold; font-size: 10px; }

        .label-cell { background-color: #f8f9fa; color: #444; font-size: 9px; font-weight: bold; border: 1px solid #ddd; width: 20%; line-height: 1.6; }

        .data-cell { background-color: #ffffff; color: #000; font-size: 10px; border: 1px solid #ddd; width: 30%; line-height: 1.6; }

        .data-cell-full { background-color: #ffffff; color: #000; font-size: 10px; border: 1px solid #ddd; width: 80%; line-height: 1.6; }



        /* Academic Table Styles */

        .ac-head { background-color: #e9ecef; font-weight: bold; font-size: 9px; border: 1px solid #ced4da; text-align: center; }

        .ac-row { font-size: 9px; border: 1px solid #dee2e6; text-align: center; padding: 4px; }

    </style>';



        $pdf->AddPage();



        // --- 5. HEADER SECTION ---

        // Logo

        $pdf->Image($logo, 12, 10, 22, 22, 'PNG', '', 'T', false, 300, '', false, false, 0, false, false, false);



        // University Details

        $pdf->SetXY(38, 12);

        $pdf->SetFont('helvetica', 'B', 14);

        $pdf->Cell(100, 6, strtoupper($university->name), 0, 1, 'L');

        $pdf->SetXY(38, 18);

        $pdf->SetFont('helvetica', '', 9);

        $pdf->Cell(100, 5, strtoupper($university->city) . ' CAMPUS - REGISTRAR OFFICE', 0, 1, 'L');

        $pdf->SetXY(38, 24);

        $pdf->SetFont('helvetica', 'B', 11);

        $pdf->SetTextColor(44, 62, 80);

        $pdf->Cell(100, 5, 'STUDENT ENROLMENT FORM', 0, 1, 'L');

        $pdf->SetTextColor(0, 0, 0);



        // QR Code (Top Right)

        $qrData = 'CMS:' . $data->student_id . '|Reg:' . $data->reg_no;

        $styleQR = array('border' => false, 'padding' => 0, 'fgcolor' => array(0, 0, 0), 'bgcolor' => false);

        $pdf->write2DBarcode($qrData, 'QRCODE,H', 175, 10, 22, 22, $styleQR, 'N');



        $pdf->Ln(20); // Space after header



        // --- 6. TOP SECTION: PHOTO & PROGRAM INFO ---

        $year = explode('-', $data->student_id);



        // Logic to embed photo inside HTML table

        $photo_html = '';

        if ($std_pic) {

            // Base64 encode the image if it's a file path to embed strictly in HTML,

            // OR simply use an empty cell and overlay image later.

            // Here we use the overlay method for better layout control, but define the cell size.

            $photo_html = '<div style="height: 110px;"></div>';
        } else {

            $photo_html = '<br><br><br><br>PHOTO';
        }



        $top_section = '

    <table cellpadding="0" cellspacing="0" border="0">

        <tr>

            <td width="82%">

                <table cellpadding="5" border="0">

                    <tr class="header-bg">

                         <td colspan="4">A. ACADEMIC PROGRAM DETAILS</td>

                    </tr>

                    <tr>

                        <td class="label-cell">CMS ID</td>

                        <td class="data-cell"><strong>' . $data->student_id . '</strong></td>

                        <td class="label-cell">Enrolment No</td>

                        <td class="data-cell"><strong>' . $data->reg_no . '</strong></td>

                    </tr>

                    <tr>

                        <td class="label-cell">Faculty</td>

                        <td class="data-cell-full" colspan="3">' . $data->faculty . '</td>

                    </tr>

                    <tr>

                        <td class="label-cell">Degree Program</td>

                        <td class="data-cell">' . $data->program . '</td>

                        <td class="label-cell">Field / Batch</td>

                        <td class="data-cell">' . $data->program_short_name . ' / ' . $year[1] . '</td>

                    </tr>

                    <tr>

                         <td class="label-cell">Admission Date</td>

                        <td class="data-cell">' . date('d-M-Y', strtotime($data->admission_date)) . '</td>

                         <td class="label-cell">Session</td>

                        <td class="data-cell">Morning / Evening</td>

                    </tr>

                </table>

            </td>

            <td width="3%"></td>

            <td width="15%">

                <table border="1" cellpadding="0" cellspacing="0">

                    <tr>

                        <td align="center" style="height: 115px; background-color: #f0f0f0; color: #aaa; font-size: 9px;">

                            ' . $photo_html . '

                        </td>

                    </tr>

                </table>

            </td>

        </tr>

    </table>';



        $pdf->writeHTML($style . $top_section, true, false, true, false, '');



        // Place the image exactly over the placeholder if it exists

        if ($std_pic) {

            // X=172, Y=44 fits the table cell calculated above based on margin 12 + width percentages

            $pdf->Image('@' . $std_pic, 172.5, 52.1, 25.3, 32.3, '', '', '', false, 300, '', false, false, 0, false, false, false);
        }



        // --- 7. PERSONAL DETAILS ---

        $personal_html = '

    <br>

    <table cellpadding="5" border="0">

        <tr class="header-bg">

             <td colspan="4">B. PERSONAL INFORMATION</td>

        </tr>

        <tr>

            <td class="label-cell">Full Name</td>

            <td class="data-cell-full" colspan="3" style="font-size: 11px; text-transform: uppercase;">' . $data->student_name . '</td>

        </tr>

        <tr>

            <td class="label-cell">Father Name</td>

            <td class="data-cell-full" colspan="3" style="text-transform: uppercase;">' . $data->father_name . '</td>

        </tr>

        <tr>

            <td class="label-cell">Date of Birth</td>

            <td class="data-cell">' . date('d-M-Y', strtotime($data->dob)) . '</td>

            <td class="label-cell">Gender</td>

            <td class="data-cell">' . $data->gender . '</td>

        </tr>

        <tr>

            <td class="label-cell">CNIC / B-Form</td>

            <td class="data-cell">' . $data->student_nic . '</td>

            <td class="label-cell">Nationality</td>

            <td class="data-cell">' . $data->nationality . '</td>

        </tr>

        <tr>

            <td class="label-cell">Religion</td>

            <td class="data-cell-full" colspan="3">' . $data->religion . '</td>

        </tr>

    </table>';



        $pdf->writeHTML($style . $personal_html, true, false, true, false, '');



        // --- 8. CONTACT DETAILS ---

        $contact_html = '

    <br>

    <table cellpadding="5" border="0">

        <tr class="header-bg">

             <td colspan="4">C. CONTACT INFORMATION</td>

        </tr>

        <tr>

            <td class="label-cell">Present Address</td>

            <td class="data-cell-full" colspan="3">' . $data->current_address . '</td>

        </tr>

        <tr>

            <td class="label-cell">Permanent Address</td>

            <td class="data-cell-full" colspan="3">' . $data->permanent_address . '</td>

        </tr>

        <tr>

            <td class="label-cell">Phone / Mobile</td>

            <td class="data-cell">' . $data->student_cell_no . '</td>

            <td class="label-cell">Email Address</td>

            <td class="data-cell">' . $data->student_email . '</td>

        </tr>

    </table>';



        $pdf->writeHTML($style . $contact_html, true, false, true, false, '');



        // --- 9. ACADEMIC HISTORY ---

        $std_academic_detail = DB::table('student_academic_detail')

            ->where('student_id', $student_id)

            ->orderby('sno', 'asc')

            ->get();

        if (function_exists('fetchLowercaseResults')) $std_academic_detail = fetchLowercaseResults($std_academic_detail);



        $edu_html = '

    <br>

    <table cellpadding="4" cellspacing="0">

        <tr class="header-bg">

             <td colspan="5">D. ACADEMIC QUALIFICATIONS</td>

        </tr>

        <tr>

            <td width="8%" class="ac-head">SR</td>

            <td width="30%" class="ac-head">QUALIFICATION</td>

            <td width="42%" class="ac-head">BOARD / UNIVERSITY</td>

            <td width="10%" class="ac-head">YEAR</td>

            <td width="10%" class="ac-head">GRADE/%</td>

        </tr>';



        foreach ($std_academic_detail as $item) {

            $qualification = '';

            if (isset($item->eligibility_id)) {

                $q = DB::table('eligibility_crieteria')->where('eligibility_id', $item->eligibility_id)->first();

                if (function_exists('fetchLowercaseResults')) $q = fetchLowercaseResults($q);

                $qualification = $q ? $q->eligibility : '';
            }



            $std_per2 = $item->gpa;

            if ($item->obtained_marks != 0 && $item->total_marks != 0) {

                $std_per2 = number_format(($item->obtained_marks / $item->total_marks) * 100, 2) . '%';
            }



            $edu_html .= '

        <tr>

            <td class="ac-row">' . $item->sno . '</td>

            <td class="ac-row" style="text-align:left;">' . $qualification . '</td>

            <td class="ac-row" style="text-align:left;">' . $item->board . '</td>

            <td class="ac-row">' . $item->passing_year . '</td>

            <td class="ac-row">' . $std_per2 . '</td>

        </tr>';
        }

        $edu_html .= '</table>';



        $pdf->writeHTML($style . $edu_html, true, false, true, false, '');



        // --- 10. DECLARATION & SIGNATURES ---

        $sig_html = '

    <br><br>

    <div style="font-size: 9px; text-align: justify;">

    <strong>Declaration:</strong> I hereby certify that the information provided above is correct. I understand that any incorrect information may result in the cancellation of my enrolment/admission. I agree to abide by the rules and regulations of the University.

    </div>

    <br><br><br>

    <table cellpadding="0" border="0">

        <tr>

            <td width="5%"></td>

            <td width="25%" style="border-top: 1px solid #000; text-align: center; font-size: 9px; padding-top: 5px;">

                <strong>APPLICANT SIGNATURE</strong>

            </td>

            <td width="10%"></td>

            <td width="25%" style="border-top: 1px solid #000; text-align: center; font-size: 9px; padding-top: 5px;">

                <strong>AUTHORIZED OFFICER</strong>

            </td>

             <td width="10%"></td>

            <td width="25%" style="border-top: 1px solid #000; text-align: center; font-size: 9px; padding-top: 5px;">

                <strong>HEAD OF INSTITUTE</strong>

            </td>

        </tr>

    </table>';



        $pdf->writeHTML($sig_html, true, false, true, false, '');



        // --- PAGE 2: INSTRUCTIONS ---

        $pdf->AddPage();



        // Header for Page 2

        $pdf->SetFont('helvetica', 'B', 12);

        $pdf->Cell(0, 10, 'REGULATIONS & IMPORTANT INSTRUCTIONS', 0, 1, 'L');

        $pdf->Line(12, $pdf->GetY(), 198, $pdf->GetY());

        $pdf->Ln(5);



        $terms = '

    <style>

        li { padding-bottom: 5px; text-align: justify; font-size: 10px; color: #333; }

        strong { color: #000; }

    </style>

    <ol>

        <li><strong>Eligibility:</strong> No student shall be eligible to appear in any University examination unless they are officially enrolled with the University and have paid the necessary fees.</li>

        <br>

        <li><strong>Application Submission:</strong> Applications for enrolment must be submitted to the Registrar through the Head of the Institute within the first semester of the degree program.</li>

        <br>

        <li><strong>Cancellation:</strong> If a student fails to enroll within the stipulated period, their name shall be removed from the University rolls. Re-enrolment will require fresh application and fees.</li>

        <br>

        <li><strong>Enrolment Card:</strong> An Enrolment Card will be issued to every registered student. In case of loss or damage, a duplicate card may be issued upon payment of the prescribed fee.</li>

        <br>

        <li><strong>Examinations:</strong> The Enrolment Number must be quoted on all examination forms and official correspondence. Applications without this number will not be entertained.</li>

        <br>

        <li><strong>Documents Required:</strong>

            <ul>

                <li>Original Matriculation/O-Level Certificate.</li>

                <li>Four recent passport-sized photographs (1" x 1").</li>

                <li>Original Mark Sheets of prerequisite examinations.</li>

                <li>Migration Certificate (original) for students transferring from other Boards/Universities.</li>

                <li>Copy of CNIC or B-Form.</li>

            </ul>

        </li>

    </ol>';



        $pdf->writeHTML($style . $terms, true, false, true, false, '');



        // // Bottom Signature on Page 2

        // $pdf->SetY(-45); // Move to bottom

        // $pdf->SetFont('helvetica', 'B', 10);

        // $pdf->Cell(0, 5, '__________________________', 0, 1, 'R');

        // $pdf->Cell(0, 5, 'Signature of Candidate', 0, 1, 'R');



        // Bottom Signature on Page 2

        $pdf->SetY(-45);

        $pdf->SetFont('helvetica', 'B', 10);





        $pdf->Cell(0, 5, '__________________________', 0, 1, 'R');

        $pdf->Ln(3);

        $pdf->SetRightMargin(18);  // ← move left/right by adjusting this

        $pdf->Cell(0, 5, 'Signature of Candidate', 0, 1, 'R');







        // Output

        $pdf->Output('Enrolment_Form_' . $data->student_id . '.pdf', 'I');
    }


    // public function std_enrollment_pdf($id)
    // {
    //     $student_id = decrypt($id);
    //     \Illuminate\Support\Facades\Config::set('tcpdf.page_orientation', 'P');

    //     // --- 1. DATA FETCHING ---
    //     $data = DB::table('students_enrollment_report')->where('student_id', $student_id)->first();
    //     // Helper function assumed from your context
    //     if(function_exists('fetchLowercaseResults')) {
    //         $data = fetchLowercaseResults($data);
    //     }

    //     $image_blob = DB::table('students_pictures')->where('student_id', $student_id)->first();
    //     if(function_exists('fetchLowercaseResults')) {
    //         $image_blob = fetchLowercaseResults($image_blob);
    //     }
    //     $std_pic = isset($image_blob) ? $image_blob->pic : "";

    //     $university = DB::table('universities')->select('name', 'city', 'logo')->where('id', 1)->first();
    //     if(function_exists('fetchLowercaseResults')) {
    //         $university = fetchLowercaseResults($university);
    //     }
    //     $logo = public_path($university->logo);

    //     // --- 2. EXTEND TCPDF CLASS FOR CUSTOM FOOTER ---
    //     // We create an anonymous class extending TCPDF to handle the footer on every page
    //     $pdf = new class('P', 'mm', 'A4', true, 'UTF-8', false) extends \TCPDF {
    //         public $footer_ref; // To pass the ref number

    //         // Disable Header (we will draw it manually on page 1)
    //         public function Header() {}

    //         // Custom Footer
    //         public function Footer() {
    //             $this->SetY(-15);
    //             $this->SetFont('helvetica', 'I', 8);
    //             $this->SetTextColor(100, 100, 100);

    //             // Text requested by user
    //             $html = 'This document is system generated (Ref: ' . $this->footer_ref . '). Errors and omissions excepted.<br>Printed on: ' . date('d-M-Y H:i A');

    //             $this->writeHTMLCell(0, 0, '', '', $html, 0, 1, 0, true, 'C', true);
    //         }
    //     };

    //     // Pass the Reference Number (CMS ID or similar) to the footer
    //     $pdf->footer_ref = $data->student_id;

    //     // --- 3. TCPDF CONFIGURATION ---
    //     $pdf->SetTitle('Official Student Profile');
    //     $pdf->SetAuthor('University Registrar Office');
    //     $pdf->SetMargins(12, 12, 12);
    //     $pdf->SetAutoPageBreak(TRUE, 20); // Bottom margin for auto break
    //     $pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

    //     // --- 4. STYLING ---
    //     // Professional color palette and CSS
    //     $style = '
    //     <style>
    //         table { border-collapse: collapse; width: 100%; border-spacing: 0; }
    //         .header-bg { background-color: #2c3e50; color: #ffffff; font-weight: bold; font-size: 10px; }
    //         .label-cell { background-color: #f8f9fa; color: #444; font-size: 9px; font-weight: bold; border: 1px solid #ddd; width: 20%; line-height: 1.6; }
    //         .data-cell { background-color: #ffffff; color: #000; font-size: 10px; border: 1px solid #ddd; width: 30%; line-height: 1.6; }
    //         .data-cell-full { background-color: #ffffff; color: #000; font-size: 10px; border: 1px solid #ddd; width: 80%; line-height: 1.6; }

    //         /* Academic Table Styles */
    //         .ac-head { background-color: #e9ecef; font-weight: bold; font-size: 9px; border: 1px solid #ced4da; text-align: center; }
    //         .ac-row { font-size: 9px; border: 1px solid #dee2e6; text-align: center; padding: 4px; }
    //     </style>';

    //     $pdf->AddPage();

    //     // --- 5. HEADER SECTION ---
    //     // Logo
    //     $pdf->Image($logo, 12, 10, 22, 22, 'PNG', '', 'T', false, 300, '', false, false, 0, false, false, false);

    //     // University Details
    //     $pdf->SetXY(38, 12);
    //     $pdf->SetFont('helvetica', 'B', 14);
    //     $pdf->Cell(100, 6, strtoupper($university->name), 0, 1, 'L');
    //     $pdf->SetXY(38, 18);
    //     $pdf->SetFont('helvetica', '', 9);
    //     $pdf->Cell(100, 5, strtoupper($university->city) . ' CAMPUS - REGISTRAR OFFICE', 0, 1, 'L');
    //     $pdf->SetXY(38, 24);
    //     $pdf->SetFont('helvetica', 'B', 11);
    //     $pdf->SetTextColor(44, 62, 80);
    //     $pdf->Cell(100, 5, 'STUDENT ENROLMENT FORM', 0, 1, 'L');
    //     $pdf->SetTextColor(0, 0, 0);

    //     // QR Code (Top Right)
    //     $qrData = 'CMS:' . $data->student_id . '|Reg:' . $data->reg_no;
    //     $styleQR = array('border' => false, 'padding' => 0, 'fgcolor' => array(0,0,0), 'bgcolor' => false);
    //     $pdf->write2DBarcode($qrData, 'QRCODE,H', 175, 10, 22, 22, $styleQR, 'N');

    //     $pdf->Ln(20); // Space after header

    //     // --- 6. TOP SECTION: PHOTO & PROGRAM INFO ---
    //     $year = explode('-', $data->student_id);

    //     // Logic to embed photo inside HTML table
    //     $photo_html = '';
    //     if ($std_pic) {
    //         // Base64 encode the image if it's a file path to embed strictly in HTML,
    //         // OR simply use an empty cell and overlay image later.
    //         // Here we use the overlay method for better layout control, but define the cell size.
    //         $photo_html = '<div style="height: 110px;"></div>';
    //     } else {
    //         $photo_html = '<br><br><br><br>PHOTO';
    //     }

    //     $top_section = '
    //     <table cellpadding="0" cellspacing="0" border="0">
    //         <tr>
    //             <td width="82%">
    //                 <table cellpadding="5" border="0">
    //                     <tr class="header-bg">
    //                          <td colspan="4">A. ACADEMIC PROGRAM DETAILS</td>
    //                     </tr>
    //                     <tr>
    //                         <td class="label-cell">CMS ID</td>
    //                         <td class="data-cell"><strong>' . $data->student_id . '</strong></td>
    //                         <td class="label-cell">Enrolment No</td>
    //                         <td class="data-cell"><strong>' . $data->reg_no . '</strong></td>
    //                     </tr>
    //                     <tr>
    //                         <td class="label-cell">Faculty</td>
    //                         <td class="data-cell-full" colspan="3">' . $data->faculty . '</td>
    //                     </tr>
    //                     <tr>
    //                         <td class="label-cell">Degree Program</td>
    //                         <td class="data-cell">' . $data->program . '</td>
    //                         <td class="label-cell">Field / Batch</td>
    //                         <td class="data-cell">' . $data->program_short_name . ' / ' . $year[1] . '</td>
    //                     </tr>
    //                     <tr>
    //                          <td class="label-cell">Admission Date</td>
    //                         <td class="data-cell">' . date('d-M-Y', strtotime($data->admission_date)) . '</td>
    //                          <td class="label-cell">Session</td>
    //                         <td class="data-cell">Morning / Evening</td>
    //                     </tr>
    //                 </table>
    //             </td>
    //             <td width="3%"></td>
    //             <td width="15%">
    //                 <table border="1" cellpadding="0" cellspacing="0">
    //                     <tr>
    //                         <td align="center" style="height: 115px; background-color: #f0f0f0; color: #aaa; font-size: 9px;">
    //                             '.$photo_html.'
    //                         </td>
    //                     </tr>
    //                 </table>
    //             </td>
    //         </tr>
    //     </table>';

    //     $pdf->writeHTML($style . $top_section, true, false, true, false, '');

    //     // Place the image exactly over the placeholder if it exists
    //     if ($std_pic) {
    //         // X=172, Y=44 fits the table cell calculated above based on margin 12 + width percentages
    //         $pdf->Image('@' . $std_pic, 172.5, 52.1, 25.3, 32.3, '', '', '', false, 300, '', false, false, 0, false, false, false);
    //     }

    //     // --- 7. PERSONAL DETAILS ---
    //     $personal_html = '
    //     <br>
    //     <table cellpadding="5" border="0">
    //         <tr class="header-bg">
    //              <td colspan="4">B. PERSONAL INFORMATION</td>
    //         </tr>
    //         <tr>
    //             <td class="label-cell">Full Name</td>
    //             <td class="data-cell-full" colspan="3" style="font-size: 11px; text-transform: uppercase;">' . $data->student_name . '</td>
    //         </tr>
    //         <tr>
    //             <td class="label-cell">Father Name</td>
    //             <td class="data-cell-full" colspan="3" style="text-transform: uppercase;">' . $data->father_name . '</td>
    //         </tr>
    //         <tr>
    //             <td class="label-cell">Date of Birth</td>
    //             <td class="data-cell">' . date('d-M-Y', strtotime($data->dob)) . '</td>
    //             <td class="label-cell">Gender</td>
    //             <td class="data-cell">' . $data->gender . '</td>
    //         </tr>
    //         <tr>
    //             <td class="label-cell">CNIC / B-Form</td>
    //             <td class="data-cell">' . $data->student_nic . '</td>
    //             <td class="label-cell">Nationality</td>
    //             <td class="data-cell">' . $data->nationality . '</td>
    //         </tr>
    //         <tr>
    //             <td class="label-cell">Religion</td>
    //             <td class="data-cell-full" colspan="3">' . $data->religion . '</td>
    //         </tr>
    //     </table>';

    //     $pdf->writeHTML($style . $personal_html, true, false, true, false, '');

    //     // --- 8. CONTACT DETAILS ---
    //     $contact_html = '
    //     <br>
    //     <table cellpadding="5" border="0">
    //         <tr class="header-bg">
    //              <td colspan="4">C. CONTACT INFORMATION</td>
    //         </tr>
    //         <tr>
    //             <td class="label-cell">Present Address</td>
    //             <td class="data-cell-full" colspan="3">' . $data->current_address . '</td>
    //         </tr>
    //         <tr>
    //             <td class="label-cell">Permanent Address</td>
    //             <td class="data-cell-full" colspan="3">' . $data->permanent_address . '</td>
    //         </tr>
    //         <tr>
    //             <td class="label-cell">Phone / Mobile</td>
    //             <td class="data-cell">' . $data->student_cell_no . '</td>
    //             <td class="label-cell">Email Address</td>
    //             <td class="data-cell">' . $data->student_email . '</td>
    //         </tr>
    //     </table>';

    //     $pdf->writeHTML($style . $contact_html, true, false, true, false, '');

    //     // --- 9. ACADEMIC HISTORY ---
    //     $std_academic_detail = DB::table('student_academic_detail')
    //         ->where('student_id', $student_id)
    //         ->orderby('sno', 'asc')
    //         ->get();
    //     if(function_exists('fetchLowercaseResults')) $std_academic_detail = fetchLowercaseResults($std_academic_detail);

    //     $edu_html = '
    //     <br>
    //     <table cellpadding="4" cellspacing="0">
    //         <tr class="header-bg">
    //              <td colspan="5">D. ACADEMIC QUALIFICATIONS</td>
    //         </tr>
    //         <tr>
    //             <td width="8%" class="ac-head">SR</td>
    //             <td width="30%" class="ac-head">QUALIFICATION</td>
    //             <td width="42%" class="ac-head">BOARD / UNIVERSITY</td>
    //             <td width="10%" class="ac-head">YEAR</td>
    //             <td width="10%" class="ac-head">GRADE/%</td>
    //         </tr>';

    //     foreach ($std_academic_detail as $item) {
    //         $qualification = '';
    //         if (isset($item->eligibility_id)) {
    //              $q = DB::table('eligibility_crieteria')->where('eligibility_id', $item->eligibility_id)->first();
    //              if(function_exists('fetchLowercaseResults')) $q = fetchLowercaseResults($q);
    //              $qualification = $q ? $q->eligibility : '';
    //         }

    //         $std_per2 = $item->gpa;
    //         if ($item->obtained_marks != 0 && $item->total_marks != 0) {
    //             $std_per2 = number_format(($item->obtained_marks / $item->total_marks) * 100, 2) . '%';
    //         }

    //         $edu_html .= '
    //         <tr>
    //             <td class="ac-row">' . $item->sno . '</td>
    //             <td class="ac-row" style="text-align:left;">' . $qualification . '</td>
    //             <td class="ac-row" style="text-align:left;">' . $item->board . '</td>
    //             <td class="ac-row">' . $item->passing_year . '</td>
    //             <td class="ac-row">' . $std_per2 . '</td>
    //         </tr>';
    //     }
    //     $edu_html .= '</table>';

    //     $pdf->writeHTML($style . $edu_html, true, false, true, false, '');

    //     // --- 10. DECLARATION & SIGNATURES ---
    //     $sig_html = '
    //     <br><br>
    //     <div style="font-size: 9px; text-align: justify;">
    //     <strong>Declaration:</strong> I hereby certify that the information provided above is correct. I understand that any incorrect information may result in the cancellation of my enrolment/admission. I agree to abide by the rules and regulations of the University.
    //     </div>
    //     <br><br><br>
    //     <table cellpadding="0" border="0">
    //         <tr>
    //             <td width="5%"></td>
    //             <td width="25%" style="border-top: 1px solid #000; text-align: center; font-size: 9px; padding-top: 5px;">
    //                 <strong>APPLICANT SIGNATURE</strong>
    //             </td>
    //             <td width="10%"></td>
    //             <td width="25%" style="border-top: 1px solid #000; text-align: center; font-size: 9px; padding-top: 5px;">
    //                 <strong>AUTHORIZED OFFICER</strong>
    //             </td>
    //              <td width="10%"></td>
    //             <td width="25%" style="border-top: 1px solid #000; text-align: center; font-size: 9px; padding-top: 5px;">
    //                 <strong>HEAD OF INSTITUTE</strong>
    //             </td>
    //         </tr>
    //     </table>';

    //     $pdf->writeHTML($sig_html, true, false, true, false, '');

    //     // --- PAGE 2: INSTRUCTIONS ---
    //     $pdf->AddPage();

    //     // Header for Page 2
    //     $pdf->SetFont('helvetica', 'B', 12);
    //     $pdf->Cell(0, 10, 'REGULATIONS & IMPORTANT INSTRUCTIONS', 0, 1, 'L');
    //     $pdf->Line(12, $pdf->GetY(), 198, $pdf->GetY());
    //     $pdf->Ln(5);

    //     $terms = '
    //     <style>
    //         li { padding-bottom: 5px; text-align: justify; font-size: 10px; color: #333; }
    //         strong { color: #000; }
    //     </style>
    //     <ol>
    //         <li><strong>Eligibility:</strong> No student shall be eligible to appear in any University examination unless they are officially enrolled with the University and have paid the necessary fees.</li>
    //         <br>
    //         <li><strong>Application Submission:</strong> Applications for enrolment must be submitted to the Registrar through the Head of the Institute within the first semester of the degree program.</li>
    //         <br>
    //         <li><strong>Cancellation:</strong> If a student fails to enroll within the stipulated period, their name shall be removed from the University rolls. Re-enrolment will require fresh application and fees.</li>
    //         <br>
    //         <li><strong>Enrolment Card:</strong> An Enrolment Card will be issued to every registered student. In case of loss or damage, a duplicate card may be issued upon payment of the prescribed fee.</li>
    //         <br>
    //         <li><strong>Examinations:</strong> The Enrolment Number must be quoted on all examination forms and official correspondence. Applications without this number will not be entertained.</li>
    //         <br>
    //         <li><strong>Documents Required:</strong>
    //             <ul>
    //                 <li>Original Matriculation/O-Level Certificate.</li>
    //                 <li>Four recent passport-sized photographs (1" x 1").</li>
    //                 <li>Original Mark Sheets of prerequisite examinations.</li>
    //                 <li>Migration Certificate (original) for students transferring from other Boards/Universities.</li>
    //                 <li>Copy of CNIC or B-Form.</li>
    //             </ul>
    //         </li>
    //     </ol>';

    //     $pdf->writeHTML($style . $terms, true, false, true, false, '');

    //     // // Bottom Signature on Page 2
    //     // $pdf->SetY(-45); // Move to bottom
    //     // $pdf->SetFont('helvetica', 'B', 10);
    //     // $pdf->Cell(0, 5, '__________________________', 0, 1, 'R');
    //     // $pdf->Cell(0, 5, 'Signature of Candidate', 0, 1, 'R');

    //     // Bottom Signature on Page 2
    // $pdf->SetY(-45);
    // $pdf->SetFont('helvetica', 'B', 10);


    // $pdf->Cell(0, 5, '__________________________', 0, 1, 'R');
    // $pdf->Ln(3);
    // $pdf->SetRightMargin(18);  // ← move left/right by adjusting this
    // $pdf->Cell(0, 5, 'Signature of Candidate', 0, 1, 'R');



    //     // Output
    //     $pdf->Output('Enrolment_Form_' . $data->student_id . '.pdf', 'I');
    // }

    // OLD CODE OF STD ENROLLLMENT

    //     public function std_enrollment_pdf($id)
    //     {
    //         $student_id = decrypt($id);
    //         // set document information
    //         \Illuminate\Support\Facades\Config::set('tcpdf.page_orientation', 'P');

    //         //dd($payment[0]->payment_method);
    //         //        dd($student_id);
    //         $data = DB::table('students_enrollment_report')
    //             ->where('student_id', $student_id)
    //             ->first();
    //          $data = fetchLowercaseResults($data);

    //         $image_blob = DB::table('students_pictures')
    //             ->where('student_id', $student_id)
    //             ->first();
    //          $image_blob = fetchLowercaseResults($image_blob);


    //         if (isset($image_blob)) {

    //             $std_pic = $image_blob->pic;
    //         } else {

    //             $std_pic = "";
    //         }

    //         PDF::reset();
    //         //        PDF::SetCreator(PDF_CREATOR);
    //         // PDF::SetAuthor('HAMDARD UNIVERSITY');
    //         PDF::SetTitle(' Profile');
    //         // PDF::SetSubject('Employee Profile');
    //         PDF::SetKeywords('TCPDF, PDF, example, test, guide');

    //         // remove default header/footer
    //         PDF::setPrintHeader(false);
    //         PDF::setPrintFooter(false);

    //         // set margins
    //         PDF::SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT, PDF_MARGIN_BOTTOM);

    //         // set auto page breaks
    //         //        PDF::SetAutoPageBreak(FALSE, PDF_MARGIN_BOTTOM);

    //         // set image scale factor
    //         PDF::SetAutoPageBreak(TRUE, 25);

    //         PDF::setImageScale(PDF_IMAGE_SCALE_RATIO);
    //         // set font
    //         //        PDF::startPageGroup();
    //         //        PDF::AddPage();
    //         for ($i = 1; $i <= 2; $i++) {
    //             // Output your content for each page here

    //             // Output the page number
    //             PDF::SetY(-0); // Position from bottom
    //             //            PDF::Cell(380, 10, 'Page ' . PDF::getAliasNumPage() . ' of ' . PDF::getAliasNbPages(), 0, false, 'C');

    //             if ($i < 2) {
    //                 PDF::AddPage();
    //             }
    //         }

    //         // $university = DB::table('universities')->select('name', 'city')->where('id', 1)->first();
    //         //             $university = fetchLowercaseResults($university);

    //         // $logo = url("/public/assets/images/favicon.png");
    //         // PDF::Image($logo, 90, 0, 25, 25, 'PNG', '', 'T', false, 0, '', false, false, 0, false, false, false);
    //         $university = DB::table('universities')->select('name', 'city','logo')->where('id', 1)->first();
    //         $university = fetchLowercaseResults($university);
    //         $logo = public_path($university->logo);
    //         PDF::Image($logo, 90, 0, 25, 25, 'PNG', '', 'T', false, 0, '', false, false, 0, false, false, false);

    //         PDF::Image('@' . $std_pic, 181, 7, 25, 25, '', '', '', false, 300, '', false, false, 0, false, false, false);

    //         // get the current page break margin
    //         //        $bMargin = PDF::getBreakMargin();
    //         $dates = date('Y-m-d', time());
    //         //        dd(date('Y-m-d', strtotime('+7 days)));
    //         //        $auto_page_break = PDF::getAutoPageBreak();

    //         //        PDF::SetAutoPageBreak(false, 0);
    //         // $img_file = url("/public/assets/images/logo-hu-20.jpg");
    //         //PDF::Image($img_file, 25, 70, 150, 150, 'PNG', '', 'T', false, 300, '', false, false, 0);
    //         // PDF::Image($img_file, 18, 90, 170, 170, '', '', 'T', false, 0, '', false, false, 0, false, false, false);

    //         //        PDF::SetAutoPageBreak($auto_page_break, $bMargin);

    //         // set image scale factor
    //         //        PDF::setPageMark();

    //         //PDF::Rect(0, 0, PDF::getPageWidth(),    PDF::getPageHeight(), 'DF', "",  array(220, 220, 200));
    //         //        PDF::Rect(0, 28, PDF::getPageWidth(),   49, 'DF', "",  array(209, 226, 216));
    //             //  if (config('database.default') === 'mysql') {


    //             $universityTitle = $university->name . ' ' . $university->city;

    //                 PDF::SetFont('helvetica', 'B', 11);
    //                 PDF::Text(82, 24, $universityTitle);
    //                 PDF::Ln(5);
    //             // }
    //             // else{
    //                 // PDF::SetFont('helvetica', 'B', 11);
    //                 // PDF::Text(82, 24, "Hamdard  University Karachi");
    //             // }
    //         //    dd($general_voucher);
    //         // PDF::SetFont('helvetica', 'B', 11);
    //         // PDF::Text(82, 29, "ENROLMENT FORM");
    //         $designation = '<hr>';

    //                 // Set font and bold size
    //         PDF::SetFont('helvetica', 'B', 11);

    //         // Center "ENROLMENT FORM" horizontally
    //         PDF::SetXY(7, 29); // Move cursor to Y = 29
    //         PDF::Cell(0, 6, 'ENROLMENT FORM', 0, 1, 'C'); // (0 width => full page width), center aligned

    //         // Add a thin horizontal line just below the title
    //         PDF::SetLineWidth(0.3);
    //         PDF::Line(60, 35, 150, 35); // (x1, y1, x2, y2) adjust for your page width

    //         // PDF::writeHTMLCell(42, 91, 90, 34, $designation, 0, 0, 0, true, '5', true);

    //         PDF::SetFont('helvetica', 'R', 7.5);
    //         PDF::Text(4, 45, "(APPLICATION FOR ENROLMENT SUPPORTED BY THE NECESSARY CERTIFICATES MUST BE SUBMITTED TO THE REGISTRAR WITHIN 1ST SEMESTER OF)");
    //         PDF::SetFont('helvetica', 'R', 7.5);
    //         PDF::Text(4, 48, "(THE DEGREE PROGRAM IN THE CASE OF NORMAL ADMISSION AND 3 WEEKS IN THE CASE OF ADMISSION BY TRANSFER)");

    //         PDF::SetFont('helvetica', 'R', 9);
    //         PDF::Text(4, 55, "I may please be enrolled in the University. My particular are as follows:-");

    //         PDF::SetFont('helvetica', 'R', 8.5);
    //         PDF::Text(120, 36, "Date of Provisional Admission:");

    //         PDF::SetFont('helvetica', 'R', 8.5);
    //         PDF::Text(188, 36, '' . date('d-M-Y', strtotime($data->admission_date)));
    //         PDF::SetFont('helvetica', 'B', 10);

    //         PDF::Text(4, 36, 'CMS ID: ' . $data->student_id);

    //         PDF::SetFont('helvetica', 'R', 8.5);

    //         $designation1 = '<table border="0" cellpadding="3" style="border-collapse: collapse;">

    //         <tr style="font-size: 11px;">
    //          <td style="border: 1px solid black;width: 100px;"><strong>Faculty:</strong></td>
    //           <td style="border: 1px solid black;width:601px;">' . $data->faculty . '</td>

    //           </tr>';
    //         $year = explode('-', $data->student_id);
    //         $designation1 .= '</table>';
    //         PDF::writeHTMLCell(6, 5, 4, 60, $designation1, 0, 0, 0, true, '', true);

    //         $designation2 = '<table border="0" cellpadding="3" style="border-collapse: collapse;">

    //         <tr style="font-size: 11px;">
    //        <td style="border: 1px solid black;width: 110px;"><strong>Degree Program:</strong></td>
    //           <td style="border: 1px solid black;width:290px;">' . $data->program . '</td>
    //           <td style="border: 1px solid black;width: 45px;"><strong>Field:</strong></td>
    //           <td style="border: 1px solid black;width:160px;">' . $data->program_short_name . '</td>
    //           <td style="border: 1px solid black;width: 55px;"><strong>Batch:</strong></td>
    //           <td style="border: 1px solid black;width:40px;">' . $year[1] . '</td>
    //           </tr>';

    //         $designation2 .= '</table>';
    //         PDF::writeHTMLCell(6, 5, 4, 70, $designation2, 0, 0, 0, true, '', true);

    //         $designation3 = '<table border="0" cellpadding="3" style="border-collapse: collapse;">

    //         <tr style="font-size: 11px;">
    //             <td style="border: 1px solid black;width: 110px;"><strong>Name:</strong></td>
    //             <td style="border: 1px solid black;width:596px;">' . $data->student_name . '</td>
    //         </tr>';

    //         $designation3 .= '</table>';
    //         PDF::writeHTMLCell(6, 5, 4, 80, $designation3, 0, 0, 0, true, '', true);
    //         //        $year = explode('-', $data->student_id);
    //         //
    //         $designation4 = '<table border="0" cellpadding="3" style="border-collapse: collapse;">

    //         <tr style="font-size: 11px;">
    //             <td style="border: 1px solid black;width: 110px;"><strong>Father Name:</strong></td>
    //             <td style="border: 1px solid black;width:596px;">' . $data->father_name . '</td>
    //         </tr>';

    //         $designation4 .= '</table>';
    //         PDF::writeHTMLCell(6, 5, 4, 85.5, $designation4, 0, 0, 0, true, '', true);
    //         $designation6 = '<table border="0" cellpadding="3" style="border-collapse: collapse;">

    //         <tr style="font-size: 11px;">
    //          <td style="border: 1px solid black;width: 110px;"><strong>Date of Birth:</strong></td>
    //           <td style="border: 1px solid black;width:150px;">' . date('d-M-Y', strtotime($data->dob)) . '</td>
    //           <td style="border-bottom: none;width:140px;"></td>
    //           <td style="border: 1px solid black;width: 110px;"><strong> Gender:</strong></td>
    //           <td style="border: 1px solid black;width:196px;">' . $data->gender . '</td>
    //         </tr>';

    //         $designation6 .= '</table>';
    //         PDF::writeHTMLCell(6, 5, 4, 95, $designation6, 0, 0, 0, true, '', true);
    //         $designation8 = '<table border="0" cellpadding="3" style="border-collapse: collapse;">

    //         <tr style="font-size: 11px;">
    //          <td style="border: 1px solid black;width: 80px;"><strong>Religion:</strong></td>
    //           <td style="border: 1px solid black;width:100px;">' . $data->religion . '</td>
    //           <td style="border: 1px solid black;width: 80px;"><strong> Nationality:</strong></td>
    //           <td style="border: 1px solid black;width:140px;">' . $data->nationality . '</td>
    //           <td style="border: 1px solid black;width: 80px;"><strong>C.N.I.C:</strong></td>
    //           <td style="border: 1px solid black;width:226px;">' . $data->student_nic . '</td>
    //         </tr>';

    //         $designation8 .= '</table>';
    //         PDF::writeHTMLCell(6, 5, 4, 105, $designation8, 0, 0, 0, true, '', true);

    //         $designation10 = '<table border="0" cellpadding="3" style="border-collapse: collapse;">

    //         <tr style="font-size: 11px;">
    //          <td style="border: 1px solid black;width: 110px;"><strong>Present Address:</strong></td>
    //           <td style="border: 1px solid black;width:596px;">' . $data->current_address . '</td>
    //         </tr>';

    //         $designation10 .= '</table>';
    //         PDF::writeHTMLCell(6, 5, 4, 115, $designation10, 0, 0, 0, true, '', true);
    //         //        $year = explode('-', $data->student_id);
    //         //
    //         $designation13 = '<table border="0" cellpadding="3" style="border-collapse: collapse;">

    //         <tr style="font-size: 11px;">
    //          <td style="border: 1px solid black;width: 130px;"><strong>Permanent Address:</strong></td>
    //           <td style="border: 1px solid black;width:576px;">' . $data->permanent_address . '</td>
    //         </tr>';

    //         $designation13 .= '</table>';
    //         PDF::writeHTMLCell(6, 5, 4, 120.5, $designation13, 0, 0, 0, true, '', true);
    //         $designation16 = '<table border="0" cellpadding="3" style="border-collapse: collapse;">

    //         <tr style="font-size: 11px;">
    //        <td style="border: 1px solid black;width: 120px;"><strong>Phone / Cell:</strong></td>
    //         <td style="border: 1px solid black;width:254px;">' . $data->student_cell_no . '</td>
    //         <td style="border: 1px solid black;width: 72px;"><strong>Email:</strong></td>
    //          <td style="border: 1px solid black;width:260px;">' . $data->student_email . '</td>
    //           </tr>';
    //         $designation16 .= '</table>';

    //         PDF::writeHTMLCell(6, 5, 4, 126, $designation16, 0, 0, 0, true, '', true);

    //         $designation18 = '<table border="0" cellpadding="3" style="border-collapse: collapse;">

    //         <tr style="font-size: 12px;background-color: #ECEFF1;">
    //          <td style="border: 1px solid black;text-align:center;width: 30px;"><strong>Sno</strong></td>
    //           <td style="border: 1px solid black;text-align:center;width:220px;"><strong>Qualification</strong></td>
    //          <td style="border: 1px solid black;text-align:center;width: 230px;"><strong>Board / University</strong></td>
    //           <td style="border: 1px solid black;text-align:center;width:106px;"><strong>Year</strong></td>
    //             <td style="border: 1px solid black;text-align:center;width:120px;"><strong>Per / CGPA</strong></td>

    //           </tr>';


    //         $i = 0;
    //         $test = 0;
    //         $height_fordown = 142;
    //         $std_academic_detail = DB::table('student_academic_detail')
    //             ->where('student_id', $student_id)
    //             ->orderby('sno', 'asc')
    //             ->get();
    //        $std_academic_detail = fetchLowercaseResults($std_academic_detail);

    //         foreach ($std_academic_detail as $item) {

    //             $height_fordown += 6;
    //             if (isset($item->eligibility_id)) {
    //                 $get_qualification = DB::table('eligibility_crieteria')
    //                     ->where('eligibility_id', $item->eligibility_id)
    //                     ->first();
    //              $get_qualification = fetchLowercaseResults($get_qualification);

    //                 $qualification = $get_qualification->eligibility;
    //             } else {
    //                 $qualification = '';
    //             }

    //             if ($std_per = $item->obtained_marks != 0 && $item->total_marks != 0 ? ($item->obtained_marks / $item->total_marks) * 100 : null) {
    //                 $std_per = number_format($std_per, 2);
    //             }
    //             //            dd($std_per);
    //             if (isset($std_per)) {
    //                 $std_per2 = number_format($std_per, 2);
    //             } else {
    //                 $std_per2 = '';
    //             }

    //             if ($std_per2 == '') {
    //                 $std_per2 = $item->gpa;
    //             }
    //             //                $test += $od->amount;
    //             $designation18 .= '<tr style="font-size: 10px;" >
    //                         <td style="border: 1px solid black;text-align:center;" >' . $item->sno . '</td>
    //                         <td style="border: 1px solid black;text-align:center;">' . $qualification . '</td>
    //                          <td style="border: 1px solid black;text-align:center;">' . $item->board . '</td>
    //                           <td style="border: 1px solid black;text-align:center;">' . $item->passing_year . '</td>
    //                            <td style="border: 1px solid black;text-align:center;">' . $std_per2 . '</td>

    //                     </tr>';;
    //             $i++;
    //         }

    //         $designation18 .= '</table>';
    //         PDF::writeHTMLCell(6, 5, 4, 136, $designation18, 0, 0, 0, true, '', true);
    //         PDF::SetFont('helvetica', 'R', 9);
    //         PDF::Text(4, $height_fordown, "The above information is correct. I understand that submission of incorrect information may result in cancellation of my enrolment and / or");
    //         PDF::SetFont('helvetica', 'R', 9);
    //         PDF::Text(4, $height_fordown + 4, "admission.");
    //         $style27 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
    //         $designation = '<hr>';
    //         PDF::writeHTMLCell(38, 64, 165, $height_fordown + 13, $designation, 0, 0, 0, true, '5', true);
    //         // PDF::line(160, $height_fordown + 13, 90, $height_fordown + 13, $style27);
    //         PDF::SetFont('helvetica', 'B', 10);
    //         PDF::Text(165, $height_fordown + 13, "Applicant's Signature");
    //         // dd($height_fordown);
    //         PDF::SetFont('helvetica', 'B', 10);
    //         PDF::Text(84, $height_fordown + 14, "Certificate of Institute");
    //         $designation = '<hr>';
    //         PDF::writeHTMLCell(38, 64, 85, $height_fordown + 19, $designation, 0, 0, 0, true, '5', true);
    //         PDF::SetFont('helvetica', 'R', 9);
    //         PDF::Text(4, $height_fordown + 22, "It is certified that the above entries and attached documents have been checked and found correct and in order..");
    //         $style28 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
    //         PDF::line(5, $height_fordown + 39, 205, $height_fordown + 39, $style28);
    //         PDF::SetFont('helvetica', 'B', 10);
    //         PDF::Text(165, $height_fordown + 34, "Authorized Officer");
    //         PDF::SetFont('helvetica', 'B', 10);
    //         PDF::Text(4, $height_fordown + 34, "Checked & Signed with Date)");
    //         PDF::SetFont('helvetica', 'B', 10);
    //         PDF::SetFont('helvetica', 'B', 10);
    //         PDF::Text(78, $height_fordown + 40, "Approval of Head of the Institute");
    //         $designation32 = '<hr>';
    //         PDF::writeHTMLCell(58, 64, 78, $height_fordown + 45, $designation32, 0, 0, 0, true, '5', true);
    //         PDF::SetFont('helvetica', 'R', 9);
    //         PDF::Text(4, $height_fordown + 47, "Mr. / Ms. ______________________ s/o, d/o, Mr. _____________________ had provisionally admitted to _____________________");
    //         PDF::Text(4, $height_fordown + 52, "He/She bears good moral charater, now he/she has been approved for enrolment / regular admission.");
    //         $style27 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
    //         PDF::line(5, $height_fordown + 62, 205, $height_fordown + 62, $style27);
    //         PDF::SetFont('helvetica', 'B', 10);
    //         PDF::Text(165, $height_fordown + 57, "Head of the Institution");
    //         PDF::SetFont('helvetica', 'R', 9);
    //         PDF::Text(4, $height_fordown + 65, "On the basis of the information supplied by the applicant and verified by the Head of Institution the student stands for enrolment in Hamdard");
    //         PDF::SetFont('helvetica', 'R', 9);
    //         PDF::Text(4, $height_fordown + 69, "University. His / Her enrolment number is :-");
    //         $designation34 = '<table border="0" cellpadding="3" style="border-collapse: collapse;">

    //     <tr style="font-size: 11px;">
    //     <td style="border-left:1px solid black;text-align:right;border-right:none;margin-left:5rem;border-bottom:1px solid black;border-top:1px solid black;width: 120px;"><strong></strong></td>
    //    <td style="border-left:none;text-align:right;border-right:none;margin-left:5rem;border-bottom:1px solid black;border-top:1px solid black;width: 120px;"><strong>Enrolment No:</strong></td>
    //     <td style="border-right:none;border-left:none;border-bottom:1px solid black;border-top:1px solid black;width:200px;">' . $data->reg_no . '</td>
    //     <td style="border-right:none;border-left:none;text-align:right;width: 72px;border-bottom:1px solid black;border-top:1px solid black;"><strong>Year:</strong></td>
    //      <td style="border-right:1px solid black;border-left:none;width:200px;border-bottom:1px solid black;border-top:1px solid black;">' . $year[1] . '</td>

    //       </tr>';
    //         $designation34 .= '</table>';
    //         PDF::writeHTMLCell(6, 5, 4, $height_fordown + 74, $designation34, 0, 0, 0, true, '', true);
    //         PDF::SetFont('helvetica', 'B', 11);

    //         PDF::Text(148, 248, "(Academics)");

    //         PDF::SetFont('helvetica', 'B', 9);

    //         PDF::Text(148, 253, "DEPUTY REGISTRAR");
    //         $designation36 = '<hr>';
    //         PDF::writeHTMLCell(39, 66, 148, 267, $designation36, 0, 0, 0, true, '5', true);
    //         PDF::AddPage();
    //         PDF::SetFont('helvetica', 'R', 9);
    //         PDF::Text(6, 30, "1.  No student shall be eligible to appear at any University examinations unless he/she is enrolled with the University on ");
    //         PDF::SetFont('helvetica', 'R', 9);
    //         PDF::Text(11, 34, "payment of the necessary fee.");
    //         PDF::SetFont('helvetica', 'R', 9);
    //         PDF::Text(6, 40, "2.  Applications for enrolment on prescribed Form supported by the necessary certificates shall be submitted to the Deputy");
    //         PDF::SetFont('helvetica', 'R', 9);
    //         PDF::Text(11, 44, "Registrar through the Principal/Director of the college/institute, as the case may be, in first semester of the degree program.");
    //         PDF::SetFont('helvetica', 'R', 9);
    //         PDF::Text(6, 50, "3.  If a student remains unenrolled at the above period, his/her name shall be removed from the college or from the");
    //         PDF::SetFont('helvetica', 'R', 9);
    //         PDF::Text(11, 54, " University class, as the case may be, and shall not be re-enrolled unless he/she produces the necessary certificates ");
    //         PDF::SetFont('helvetica', 'R', 9);
    //         PDF::Text(11, 58, " required for enrolment and pays the fee.");
    //         PDF::SetFont('helvetica', 'R', 9);
    //         PDF::Text(6, 64, "4.  Each student shall receive an Enrolment Card giving his/her Enrolment number, if card is lost or destroyed, a duplicate copy");
    //         PDF::SetFont('helvetica', 'R', 9);
    //         PDF::Text(11, 68, "of it will be issued on payment of prescribed fee.");
    //         PDF::SetFont('helvetica', 'R', 9);
    //         PDF::Text(6, 74, "5.  No application for admission to a University examination or for any other purpose shall be received from an enrolled");
    //         PDF::SetFont('helvetica', 'R', 9);
    //         PDF::Text(11, 78, "student unless the Enrolment number is quoted in the application.");

    //         PDF::SetFont('helvetica', 'B', 15);

    //         PDF::Text(6, 15, "REGULATIONS");

    //         $designation36 = '<hr>';
    //         PDF::writeHTMLCell(41.5, 66, 6, 22, $designation36, 0, 0, 0, true, '5', true);
    //         PDF::SetFont('helvetica', 'B', 15);
    //         PDF::Text(65, 88, "IMPORTANT INSTRUCTIONS");
    //         $designation38 = '<hr>';
    //         PDF::writeHTMLCell(76, 66, 65, 94, $designation38, 0, 0, 0, true, '5', true);
    //         PDF::SetFont('helvetica', 'B', 15);
    //         PDF::Text(65, 88, "IMPORTANT INSTRUCTIONS");
    //         //        PDF::Cell(0, 10, 'This is the second page of group 2', 0, 0, 'L');
    //         //        PDF::PageNo();
    //         PDF::SetFont('helvetica', 'B', 8);
    //         PDF::Text(6, 96, "INCOMPLETE FORMS SHOULD NOT BE ENTERTAINED BY THE COLLEGES CONCERNED PROCEDURE FOR
    // SUBMISSION OF FORMS:");
    //         PDF::SetFont('helvetica', 'R', 9);
    //         PDF::Text(6, 105, "1.  No student shall be eligible to appear at any University examinations unless he/she is enrolled with the University on ");
    //         PDF::SetFont('helvetica', 'R', 9);
    //         PDF::Text(11, 109, "submitted by the candidates concerned in their respective college/schools/institute along with the prescribed fee. ");

    //         PDF::SetFont('helvetica', 'R', 9);
    //         PDF::Text(6, 117, "2.  After receipt and due scrutiny of this form by the college concerned, the forms will be signed by the prescribed College to");
    //         PDF::SetFont('helvetica', 'R', 9);
    //         PDF::Text(11, 121, " the University in advance. Signatures of unauthorized persons or signature stamps will not be accepted at all");
    //         PDF::SetFont('helvetica', 'B', 15);
    //         PDF::Text(65, 130, "DOCUMENTS TO BE SUBMITTED");
    //         $designation42 = '<hr>';
    //         PDF::writeHTMLCell(87, 66, 65, 136, $designation42, 0, 0, 0, true, '5', true);
    //         PDF::SetFont('helvetica', 'R', 9);
    //         PDF::Text(11, 140, "1.   Matric certificate or diploma certificate.(Original) ");
    //         PDF::SetFont('helvetica', 'R', 9);
    //         PDF::Text(11, 144, "2.  Four recent photographs of 1' X 1' size.");
    //         PDF::SetFont('helvetica', 'R', 9);
    //         PDF::Text(11, 148, "3.  Marks sheet of pre-requisite examinations. (Original)");
    //         PDF::SetFont('helvetica', 'R', 9);
    //         PDF::Text(11, 152, "4.  Migration certificate, issued by the University / Board for those students who are willing for admission on transfer basis from");
    //         PDF::SetFont('helvetica', 'R', 9);
    //         PDF::Text(16, 156, "other Universities / Boards. (Original)");
    //         PDF::SetFont('helvetica', 'R', 9);
    //         PDF::Text(11, 160, "5.  A copy of student's I.D. card or father's I.D. card, in case the student is less than 18 years of age. ");
    //         PDF::SetFont('helvetica', 'R', 9);
    //         PDF::Text(11, 164, "6.  Original documents will be returned after attestation of the copies by the respective heads of the institution. ");
    //         PDF::SetFont('helvetica', 'B', 10);
    //         PDF::Text(148, 185, "Signature of Candidate");
    //         $designation44 = '<hr>';
    //         PDF::writeHTMLCell(42, 66, 148, 189.5, $designation44, 0, 0, 0, true, '5', true);
    //         $designation47 = '<hr>';
    //         PDF::writeHTMLCell(34, 66, 153, 205, $designation47, 0, 0, 0, true, '5', true);
    //         PDF::SetFont('helvetica', 'B', 10);
    //         PDF::Text(163, 206, "Date");
    //         PDF::Output('Enrolment Form.pdf', 'I');
    //     }






    //Edit Student Picture
    public function edit_student_picture(Request $request)
    {
        $data = "";
        $student_id = "";
        $search_message = true;
        $this->SearchStudentRequestSession($request);
        $submitbtn = session('submitbtn'); // 'submitbtn' ki value retrieve karna
        $searchStudent = session('search_student');
        $SubmitBtn = isset($request->submitbtn) ? $request->submitbtn : $submitbtn;

        if (isset($SubmitBtn)) {
            // dd($request);
            $search_message = false;
            $student_id = isset($request->search_student) ? $request->search_student : $searchStudent;
            // $data=StudentEnrollment::where('student_id',$student_id)->first();
            $emp_id = Auth::user()->emp_id;
            $data = DB::table('students_enrollment_report')
                // ->whereIn('project_id', function ($query) use ($emp_id) {
                //     $query->select('project_id')
                //         ->from(DB::raw("table(populate_projects('$emp_id'))"));
                // })
                // ->whereIn('faculty_id', function ($query) use ($emp_id) {
                //     $query->select('faculty_id')
                //         ->from(DB::raw("table(populate_faculties('$emp_id'))"));
                // })
                ->where('student_id', $student_id)
                ->first();
            $data = fetchLowercaseResults($data);
        }

        if ($data != "") {
            $show_all_view = true;
        } else {
            $show_all_view = false;
        }

        return view('student_center.profile.edit_student_picture', compact('data', 'student_id', 'show_all_view', 'search_message'));
    }

    public function update_student_picture(Request $request)
    {
        // return "------------------";
        // Validation
        $validator = Validator::make(
            $request->all(),
            [
                'pic' => 'required|mimes:jpeg,jpg,png|max:16'

            ],
            [
                'pic.required' => 'This Field is Required'
            ]
        );

        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }


        $input = $request->all();
        $student_id = base64_decode($input['student_id']);
        $input['student_id'] = $student_id;
        $file = $request->file('pic');
        $fileSize = $file->getSize();


        $mime = $file->getMimeType();
        if (!in_array($mime, ['image/png', 'image/jpeg'])) {
            return back()->with('error', 'Only PNG and JPEG images are allowed.');
        }

        if ($fileSize > 16384) {
            return back()->with('error', 'The image size should be no more than 16KB.');
        }

        // $fileContent = file_get_contents($file->getRealPath());
        // $check_img_exist = DB::table('students_pictures')->where('student_id', $student_id)->first();
        // $check_img_exist = fetchLowercaseResults($check_img_exist);

        // $hexContent = bin2hex($fileContent);

        // if (isset($check_img_exist)) {

        //     if ($request->hasfile('pic')) {
        //         try {
        //             $data = DB::table('students_pictures')->where('student_id', $student_id)->update(
        //                 [
        //                     'pic' => $hexContent
        //                 ]
        //             );
        //         } catch (\Illuminate\Database\QueryException $e) {
        //             dd($e->getMessage());
        //         }
        //     }
        // } else {
        //     if ($request->hasfile('pic')) {

        //         try {
        //             $data = DB::table('students_pictures')->insert(
        //                 [
        //                     'student_id' => $input['student_id'],
        //                     'pic' => $hexContent
        //                 ]
        //             );
        //         } catch (\Illuminate\Database\QueryException $e) {
        //             dd($e->getMessage());
        //         }
        //     }
        // }

        $fileContent = file_get_contents($file->getRealPath());
        $check_img_exist = DB::table('students_pictures')->where('student_id', $student_id)->first();
        $check_img_exist = fetchLowercaseResults($check_img_exist);

        if (isset($check_img_exist)) {
            if ($request->hasfile('pic')) {
                try {
                    DB::table('students_pictures')->where('student_id', $student_id)->update([
                        'pic' => $fileContent
                    ]);
                } catch (\Illuminate\Database\QueryException $e) {
                    dd($e->getMessage());
                }
            }
        } else {
            if ($request->hasfile('pic')) {
                try {
                    DB::table('students_pictures')->insert([
                        'student_id' => $student_id,
                        'pic' => $fileContent
                    ]);
                } catch (\Illuminate\Database\QueryException $e) {
                    dd($e->getMessage());
                }
            }
        }


        return back()->with('status', 'Student Picture Updated Successfully');
    }


    public function deactivation(Request $request)
    {
        $this->SearchStudentRequestSession($request);
        $submitbtn = session('submitbtn'); // 'submitbtn' ki value retrieve karna
        $searchStudent = session('search_student');
        $data = "";
        $student_id = "";
        $search_message = true;
        $alumni_std_search_message = "";
        $edit_std_status = false;
        $SubmitBtn = isset($request->submitbtn) ? $request->submitbtn : $submitbtn;

        if (isset($SubmitBtn)) {
            $search_message = false;
            $student_id = isset($request->search_student) ? $request->search_student : $searchStudent;
            // $data=StudentEnrollment::where('student_id',$student_id)->first();
            $emp_id = Auth::user()->emp_id;
            $data = DB::table('students_enrollment_report')
                // ->whereIn('project_id', function ($query) use ($emp_id) {
                //     $query->select('project_id')
                //         ->from(DB::raw("table(populate_projects('$emp_id'))"));
                // })
                // ->whereIn('faculty_id', function ($query) use ($emp_id) {
                //     $query->select('faculty_id')
                //         ->from(DB::raw("table(populate_faculties('$emp_id'))"));
                // })
                ->where('student_id', $student_id)
                ->first();

            $data = fetchLowercaseResults($data);


            $check_right_for_alumni = User::userhaspermission(10170);

            if ($check_right_for_alumni == true) {
                $edit_std_status = true;
            } elseif ($data->status != "Alumni") {
                $edit_std_status = true;
            } else {
                $edit_std_status = false;
                // $data="";
                $alumni_std_search_message = "Sorry, you cannot change Alumni student status.";
            }
            $check_right_for_alumni = User::userhaspermission(10170);

            if ($check_right_for_alumni == true) {
                $edit_std_status = true;
            } elseif ($data->status != "Alumni") {
                $edit_std_status = true;
            } else {
                $edit_std_status = false;
                // $data="";
                $alumni_std_search_message = "Sorry, you cannot change Alumni student status.";
            }
        }
        if ($data != "") {
            $show_all_view = true;
        } else {
            $show_all_view = false;
        }

        return view('student_center.profile.deactivation', compact('data', 'student_id', 'show_all_view', 'search_message', 'edit_std_status', 'alumni_std_search_message'));
    }

    // Ajax
    public function get_sub_status_by_status(Request $request)
    {
        $status = $request->status;
        //Trial
        $substatus_list = DB::table('student_sub_status')->where('status', $status)->get();
        //Trial
        return response()->json([
            'substatus_list' => $substatus_list
        ]);
    }

    public function get_sub_status_by_status_foraddsubstatus(Request $request)
    {
        $status = $request->status;
        //Trial
        $substatus_list = DB::table('student_sub_status')->where('status', $status)->get();
        // dd($substatus_list[0]->status);
        if (isset($substatus_list)) {
            $substatus_list = $substatus_list;
        } else {
            $substatus_list = 0;
        }
        //Trial
        return response()->json([
            'substatus_list' => $substatus_list
        ]);
    }

    public function deactivation_substatus_store(Request $request)
    {
        // dd($request);

        $pass_active_0 = DB::table('student_sub_status')->where('status', $request->status)->update(['active' => 0]);
        foreach ($request->sub_status as $val) {
            $data = DB::table('student_sub_status')->insert(
                [
                    'status' => $request->status,
                    'sub_status' => $val
                ]
            );
        }
        // dd($check);

        $delete_active_0 = DB::table('student_sub_status')->where('status', $request->status)->where('active', 0)->delete();
        return back()->with('status', 'Sub Status Record Added Successfully');
    }

    // public function deactivation_store(Request $request)
    // {
    //     // dd($request);
    //     $userprofile = session()->get('userinfo');
    //     $emp_id = $userprofile->emp_id;

    //     $input = $request->all();
    //     $input = $request->except(['userinfo', '_token']);
    //     $student_id = base64_decode($input['student_id']);
    //     $input['student_id'] = $student_id;
    //     $input['update_date'] = date('Y-m-d');
    //     $input['update_user'] = $emp_id;
    //     $input['dropped_reason'] = null;

    //     // dd($input);
    //     $data = DB::table('students_enrollment')->where('student_id', $student_id)->update($input);
    //     $data = DB::table('students_enrollment_report')->where('student_id', $student_id)->update($input);


    //     $data = DB::table('std_drop_and_activate_history')->insert(
    //         [
    //             'student_id' => $student_id,
    //             'trans_date' => $request->dropped_date,
    //             'class_code_id' => $request->class_code_id,
    //             'reason' => $request->dropped_reason,
    //             'status' => $request->status,
    //             'entry_user' => $emp_id,
    //             'sub_status' => $request->sub_status
    //         ]
    //     );

    //     return back()->with('status', 'Record Added Successfully');
    // }


    public function deactivation_store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'student_id'     => 'required',
            'class_code_id'  => 'required',
            'status'         => 'required',
            'dropped_date'   => 'required|date',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $userProfile = session()->get('userinfo');
        $emp_id = $userProfile->emp_id ?? null;
        $student_id = base64_decode($request->input('student_id'));

        $updateData = $request->except(['userinfo', '_token', 'dropped_reason']);
        $updateData['student_id'] = $student_id;
        $updateData['update_date'] = now()->format('Y-m-d');
        $updateData['update_user'] = $emp_id;
        $updateData['dropped_reason'] = null;

        try {
            DB::beginTransaction();

            DB::table('students_enrollment')
                ->where('student_id', $student_id)
                ->update($updateData);

            $updateReportData = $updateData;
            unset($updateReportData['sub_status']);

            DB::table('students_enrollment_report')
                ->where('student_id', $student_id)
                ->update($updateReportData);

            DB::table('std_drop_and_activate_history')->insert([
                'student_id'    => $student_id,
                'trans_date'    => $request->input('dropped_date'),
                'class_code_id' => $request->input('class_code_id'),
                'reason'        => $request->input('dropped_reason'),
                'status'        => $request->input('status'),
                'entry_user'    => $emp_id,
                'sub_status'    => $request->input('sub_status')
            ]);

            DB::commit();

            return back()->with('status', 'Record Added Successfully');
        } catch (Exception $e) {
            DB::rollBack();
            Log::error('Deactivation Store Error:', [
                'student_id' => $student_id,
                'error' => $e->getMessage(),
            ]);
            return back()->with('error', 'Something went wrong while processing. Please try again.');
        }
    }



    public function transfer(Request $request)
    {
        $this->SearchStudentRequestSession($request);
        $submitbtn = session('submitbtn'); // 'submitbtn' ki value retrieve karna
        $searchStudent = session('search_student');
        $data = "";
        $student_id = "";
        $search_message = true;
        $SubmitBtn = isset($request->submitbtn) ? $request->submitbtn : $submitbtn;
        if (isset($SubmitBtn)) {
            // dd($request);
            $search_message = false;
            $student_id = isset($request->search_student) ? $request->search_student : $searchStudent;
            // $data=StudentEnrollment::where('student_id',$student_id)->first();
            $emp_id = Auth::user()->emp_id;
            $data = DB::table('students_enrollment_report')
                // ->whereIn('project_id', function ($query) use ($emp_id) {
                //     $query->select('project_id')
                //         ->from(DB::raw("table(populate_projects('$emp_id'))"));
                // })
                // ->whereIn('faculty_id', function ($query) use ($emp_id) {
                //     $query->select('faculty_id')
                //         ->from(DB::raw("table(populate_faculties('$emp_id'))"));
                // })
                ->where('student_id', $student_id)
                ->first();
            $data = fetchLowercaseResults($data);
        }
        if ($data != "") {
            $show_all_view = true;
        } else {
            $show_all_view = false;
        }
        // dd($data);
        return view('student_center.profile.transfer', compact('data', 'student_id', 'show_all_view', 'search_message'));
    }

    // public function transfer_store(Request $request)
    // {
    //     // Validation
    //     $validator = Validator::make(
    //         $request->all(),
    //         [
    //             'to_class_code_id' => 'required|numeric'

    //         ],
    //         [
    //             'to_class_code_id.required' => 'This Field is Required'
    //         ]
    //     );

    //     // Return the message
    //     if ($validator->fails()) {
    //         return Redirect::back()->withErrors($validator);
    //     }


    //     try {

    //         DB::beginTransaction();
    //         $userprofile = session()->get('userinfo');
    //         $emp_id = $userprofile->emp_id;
    //         // dd($emp_id);

    //         $student_id = base64_decode($request->student_id);

    //         $get_std_data = StudentEnrollment::where('student_id', $student_id)->first();
    //         $get_std_data = fetchLowercaseResults($get_std_data);


    //                     $from_class_code_data = DB::table('main_class_codes')->where('class_code_id', $get_std_data->class_code_id)->first();
    //         $from_class_code_data = fetchLowercaseResults($from_class_code_data);

    //                     // dd($request->to_class_code_id);;

    //                     $to_class_code_data = DB::table('main_class_codes')->where('class_code_id', $request->to_class_code_id)->first();
    //         $to_class_code_data = fetchLowercaseResults($to_class_code_data);

    //                     $from_semester = DB::table('semesters')->where('semester_id', $from_class_code_data->semester_id)->first();
    //         $from_semester = fetchLowercaseResults($from_semester);

    //                     $to_semester = DB::table('semesters')->where('semester_id', $to_class_code_data->semester_id)->first();
    //         $to_semester = fetchLowercaseResults($to_semester);

    //         // dd($to_semester);
    //         $data = DB::table('std_transfer_history')->insert(
    //             [
    //                 'student_id' => $student_id,
    //                 'trans_date' => date('Y-m-d'),
    //                 'from_class_code_id' => $from_class_code_data->class_code_id,
    //                 'from_semester' => $from_semester->semester_name,
    //                 'to_class_code_id' => $request->to_class_code_id,
    //                 'to_semester' => $to_semester->semester_name,
    //                 'entry_user' => $emp_id,
    //                 'transfer_reason' => $request->reason
    //             ]
    //         );

    //         $datasave = StudentEnrollment::where('student_id', $student_id)->update([
    //             'update_date' => date('Y-m-d'),
    //             'update_user' => $emp_id,
    //             'class_code_id' => $request->to_class_code_id
    //         ]);
    //         DB::commit();
    //         return back()->with('status', 'Record Added Successfully');
    //     } catch (\Exception $e) {
    //         DB::rollBack();
    //         //    dd(1);
    //         return back()->with('error', $e->getMessage());
    //     }
    // }

    public function transfer_store(Request $request)
    {
        // Step 1: Validation
        $validator = Validator::make($request->all(), [
            'to_class_code_id' => 'required|numeric',
        ], [
            'to_class_code_id.required' => 'This field is required.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        // Step 2: Prepare user info and student ID
        $userProfile = session()->get('userinfo');
        $emp_id = $userProfile->emp_id ?? null;
        $student_id = base64_decode($request->input('student_id'));

        try {
            // Step 3: Start DB Transaction
            DB::beginTransaction();

            // Step 4: Fetch current student enrollment
            $studentEnrollment = DB::table('students_enrollment')->where('student_id', $student_id)->first();
            if (!$studentEnrollment) {
                return back()->with('error', 'Student not found.');
            }
            $studentEnrollment = fetchLowercaseResults($studentEnrollment);

            // Step 5: Fetch From and To Class Codes
            $fromClass = DB::table('main_class_codes')
                ->where('class_code_id', $studentEnrollment->class_code_id)
                ->first();
            $fromClass = fetchLowercaseResults($fromClass);

            $toClass = DB::table('main_class_codes')
                ->where('class_code_id', $request->to_class_code_id)
                ->first();
            $toClass = fetchLowercaseResults($toClass);

            // Step 6: Fetch Semesters
            $fromSemester = DB::table('semesters')
                ->where('semester_id', $fromClass->semester_id)
                ->first();
            $fromSemester = fetchLowercaseResults($fromSemester);

            $toSemester = DB::table('semesters')
                ->where('semester_id', $toClass->semester_id)
                ->first();
            $toSemester = fetchLowercaseResults($toSemester);

            // Step 7: Insert into Transfer History
            DB::table('std_transfer_history')->insert([
                'student_id'        => $student_id,
                'trans_date'        => now()->format('Y-m-d'),
                'from_class_code_id' => $fromClass->class_code_id,
                'from_semester'     => $fromSemester->semester_name,
                'to_class_code_id'  => $toClass->class_code_id,
                'to_semester'       => $toSemester->semester_name,
                'entry_user'        => $emp_id,
                'transfer_reason'   => $request->input('reason')
            ]);


            DB::table('students_enrollment')
                ->where('student_id', $student_id)
                ->update([
                    'class_code_id' => $toClass->class_code_id,
                    'update_user'   => $emp_id,
                    'update_date'   => now()->format('Y-m-d'),
                ]);

            // Step 9: Commit Transaction
            DB::commit();

            return back()->with('status', 'Student transfer recorded successfully.');
        } catch (Exception $e) {
            DB::rollBack();
            Log::error('Student Transfer Error', [
                'student_id' => $student_id,
                'error' => $e->getMessage(),
            ]);

            return back()->with('error', 'An error occurred while processing the transfer.');
        }
    }

    public function issuingcard()
    {
        return view('student_center.profile.issuingcard');
    }

    public function issuingcard_store(Request $request)
    {
        // dd($request);

        return view('student_center.profile.issuingcard');
    }

    public function complete_profile_removal(Request $request)
    {
        $this->SearchStudentRequestSession($request);
        $submitbtn = session('submitbtn'); // 'submitbtn' ki value retrieve karna
        $searchStudent = session('search_student');
        $data = "";
        $student_id = "";
        $search_message = true;
        $SubmitBtn = isset($request->submitbtn) ? $request->submitbtn : $submitbtn;
        if (isset($SubmitBtn)) {
            // dd($request);
            $search_message = false;
            $student_id = isset($request->search_student) ? $request->search_student : $searchStudent;
            // $data=StudentEnrollment::where('student_id',$student_id)->first();
            $emp_id = Auth::user()->emp_id;
            $data = DB::table('students_enrollment_report')
                // ->whereIn('project_id', function ($query) use ($emp_id) {
                //     $query->select('project_id')
                //         ->from(DB::raw("table(populate_projects('$emp_id'))"));
                // })
                // ->whereIn('faculty_id', function ($query) use ($emp_id) {
                //     $query->select('faculty_id')
                //         ->from(DB::raw("table(populate_faculties('$emp_id'))"));
                // })
                ->where('student_id', $student_id)
                ->first();
            $data = fetchLowercaseResults($data);
        }
        if ($data != "") {
            $show_all_view = true;
        } else {
            $show_all_view = false;
        }

        return view('student_center.profile.profile_removal', compact('data', 'student_id', 'show_all_view', 'search_message'));
    }

    public function complete_profile_removal_store(Request $request)
    {
        return "We are sorry, but the removal action is currently unavailable and cannot be performed at this time.";
        // return back()->with('status','Record Deleted Successfully');
    }

    public function changeloginpassword(Request $request)
    {
        $this->SearchStudentRequestSession($request);
        $submitbtn = session('submitbtn'); // 'submitbtn' ki value retrieve karna
        $searchStudent = session('search_student');
        $data = "";
        $student_id = "";
        $search_message = true;
        $SubmitBtn = isset($request->submitbtn) ? $request->submitbtn : $submitbtn;
        if (isset($SubmitBtn)) {
            // dd($request);
            $search_message = false;
            $student_id = isset($request->search_student) ? $request->search_student : $searchStudent;
            // $data=StudentEnrollment::where('student_id',$student_id)->first();
            $emp_id = Auth::user()->emp_id;
            $data = DB::table('students_enrollment_report')
                // ->whereIn('project_id', function ($query) use ($emp_id) {
                //     $query->select('project_id')
                //         ->from(DB::raw("table(populate_projects('$emp_id'))"));
                // })
                // ->whereIn('faculty_id', function ($query) use ($emp_id) {
                //     $query->select('faculty_id')
                //         ->from(DB::raw("table(populate_faculties('$emp_id'))"));
                // })
                ->where('student_id', $student_id)
                ->first();
            $data = fetchLowercaseResults($data);
        }
        if ($data != "") {
            $show_all_view = true;
        } else {
            $show_all_view = false;
        }

        return view('student_center.profile.changeloginpassword', compact('data', 'student_id', 'show_all_view', 'search_message'));
    }

    // public function changeloginpassword_store(Request $request)
    // {
    //     // Validation
    //     $validator = Validator::make(
    //         $request->all(),
    //         [
    //             'web_password' => 'required'
    //         ],
    //         [
    //             'web_password.required' => 'This Field is Required'
    //         ]
    //     );

    //     // Return the message
    //     if ($validator->fails()) {
    //         return Redirect::back()->withErrors($validator);
    //     }
    //     $student_id = base64_decode($request->student_id);
    //     $userprofile = session()->get('userinfo');
    //     $emp_id = $userprofile->emp_id;
    //     // Generate New Password
    //     $husis_password_hash = DB::select("select custom_hash('" . $student_id . "','" . $request->web_password . "') as lv_hashpassword from dual");
    //     $husis_password = $husis_password_hash[0]->lv_hashpassword;
    //     // dd($husis_password);
    //     $datasave = StudentEnrollment::where('student_id', $student_id)->update([
    //         'update_date' => date('Y-m-d'),
    //         'update_user' => $emp_id,
    //         'password' => $husis_password
    //     ]);
    //     // dd('aa');

    //     return back()->with('status', 'Student Password Updated Successfully');
    // }


    public function changeloginpassword_store(Request $request)
    {
        // Step 1: Validate the input
        $validator = Validator::make($request->all(), [
            'web_password' => 'required|string|min:6', // optional: enforce min length
        ], [
            'web_password.required' => 'This field is required.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        // Step 2: Decode student ID and get current user info
        $student_id = base64_decode($request->input('student_id'));
        $userProfile = session()->get('userinfo');
        $emp_id = $userProfile->emp_id ?? null;

        try {
            // Step 3: Start DB transaction
            DB::beginTransaction();

            // Step 4: Hash the new password using Laravel's Hash facade
            $hashedPassword = Hash::make($request->input('web_password'));

            // Step 5: Update password in students_enrollment table using Query Builder
            $updated = DB::table('students_enrollment')
                ->where('student_id', $student_id)
                ->update([
                    'password'    => $hashedPassword,
                    'update_user' => $emp_id,
                    'update_date' => now()->format('Y-m-d'),
                ]);

            // Step 6: Commit the transaction
            DB::commit();

            return back()->with('status', 'Student password updated successfully.');
        } catch (\Exception $e) {
            // Rollback on error
            DB::rollBack();

            // Log the error for debugging
            \Log::error('Change Login Password Error', [
                'student_id' => $student_id,
                'error' => $e->getMessage(),
            ]);

            return back()->with('error', 'An error occurred while updating the password.');
        }
    }


    public function hostelmanagement(Request $request)
    {
        $this->SearchStudentRequestSession($request);
        $submitbtn = session('submitbtn'); // 'submitbtn' ki value retrieve karna
        $searchStudent = session('search_student');
        $data = "";
        $student_id = "";
        $search_message = true;

        $SubmitBtn = isset($request->submitbtn) ? $request->submitbtn : $submitbtn;
        if (isset($SubmitBtn)) {
            // dd($request);
            $search_message = false;
            $student_id = isset($request->search_student) ? $request->search_student : $searchStudent;
            // $data=StudentEnrollment::where('student_id',$student_id)->first();
            $emp_id = Auth::user()->emp_id;
            $data = DB::table('students_enrollment_report')
                // ->whereIn('project_id', function ($query) use ($emp_id) {
                //     $query->select('project_id')
                //         ->from(DB::raw("table(populate_projects('$emp_id'))"));
                // })
                // ->whereIn('faculty_id', function ($query) use ($emp_id) {
                //     $query->select('faculty_id')
                //         ->from(DB::raw("table(populate_faculties('$emp_id'))"));
                // })
                ->where('student_id', $student_id)
                ->first();
            $data = fetchLowercaseResults($data);
        }
        if ($data != "") {
            $show_all_view = true;
        } else {
            $show_all_view = false;
        }
        $detail_account_id = DB::select("select detail_account_title,detail_account_id
        from detail_chart_of_accounts
        where detail_account_id in (Select detail_account_id from accounts_accessible_in_fee)
        or detail_account_id in (select detail_account_id from coa_heads where MAIN_ACCOUNT_TYPE='Revenue' and sub_account_id<>9)
        order by detail_account_title");

        // dd($detail_account_id);

        $detail_account_id = fetchLowercaseResults($detail_account_id);

        $semester = DB::select("
    SELECT
        (SELECT semester_name
         FROM semesters
         WHERE semester_id = a.semester_id) AS Semester,
        GROUP_CONCAT(b.PREREQUISITE_COURSE_ID ORDER BY b.PREREQUISITE_COURSE_ID SEPARATOR ',') AS PreReq
    FROM class_code_semester_courses a
    LEFT JOIN COURSE_PREREQUISITE b ON a.course_id = b.course_id
    WHERE a.class_code_id = (
        SELECT class_code_id
        FROM students_enrollment
        WHERE student_id = ?
    )
    GROUP BY a.semester_id
", [$student_id]);


        $semester = fetchLowercaseResults($semester);

        $emp_id = $request->session()->get('userinfo');
        return view('student_center.profile.hostelmanagement')
            ->with([
                'student_id' => $student_id,
                'data' => $data,
                'show_all_view' => $show_all_view,
                'search_message' => $search_message,
                'detail_account_id' => $detail_account_id,
                'emp_id' => $emp_id,
                'semester' => $semester
            ]);
    }

    public function hostelmanagement_store(Request $request)
    {
        $userprofile = session()->get('userinfo');
        $emp_id = $userprofile->emp_id;

        $input = $request->all();
        $input = $request->except(['userinfo', '_token']);
        $student_id = base64_decode($input['student_id']);
        $input['student_id'] = $student_id;
        $input['update_date'] = date('Y-m-d');
        $input['update_user'] = $emp_id;

        // dd($input);
        $data = DB::table('students_enrollment')->where('student_id', $student_id)->update($input);

        return back()->with('status', 'Record Updated Successfully');
    }

    //Ajax
    public function get_roomno_by_hostelid(Request $request)
    {

        $hostel_id = $request->hostel_id;
        $room_list = DB::table('hostel_rooms')->where('hostel_id', $hostel_id)->orderby('room_no', 'ASC')->get();
        return response()->json([
            'room_list' => $room_list
        ]);
    }

    public function transportmanagement(Request $request)
    {
        $this->SearchStudentRequestSession($request);
        $submitbtn = session('submitbtn'); // 'submitbtn' ki value retrieve karna
        $searchStudent = session('search_student');
        $data = "";
        $student_id = "";
        $search_message = true;

        $SubmitBtn = isset($request->submitbtn) ? $request->submitbtn : $submitbtn;
        if (isset($SubmitBtn)) {
            // dd($request);
            $search_message = false;
            $student_id = isset($request->search_student) ? $request->search_student : $searchStudent;
            // $data=StudentEnrollment::where('student_id',$student_id)->first();
            $emp_id = Auth::user()->emp_id;
            $data = DB::table('students_enrollment_report')
                // ->whereIn('project_id', function ($query) use ($emp_id) {
                //     $query->select('project_id')
                //         ->from(DB::raw("table(populate_projects('$emp_id'))"));
                // })
                // ->whereIn('faculty_id', function ($query) use ($emp_id) {
                //     $query->select('faculty_id')
                //         ->from(DB::raw("table(populate_faculties('$emp_id'))"));
                // })
                ->where('student_id', $student_id)
                ->lowercase()
                ->first();
        }
        if ($data != "") {
            $show_all_view = true;
        } else {
            $show_all_view = false;
        }

        return view('student_center.profile.transport_management')
            ->with(['student_id' => $student_id, 'data' => $data, 'show_all_view' => $show_all_view, 'search_message' => $search_message]);
    }


    public function transportmanagement_store(Request $request)
    {
        $userprofile = session()->get('userinfo');
        $emp_id = $userprofile->emp_id;

        $input = $request->all();
        $input = $request->except(['userinfo', '_token']);
        $student_id = base64_decode($input['student_id']);
        $input['student_id'] = $student_id;
        $input['update_date'] = date('Y-m-d');
        $input['update_user'] = $emp_id;

        $data = DB::table('students_enrollment')->where('student_id', $student_id)->update($input);


        return back()->with('status', 'Record Updated Successfully');
    }

    public function manage_std_certificate(Request $request)
    {

        $this->SearchStudentRequestSession($request);
        $submitbtn = session('submitbtn'); // 'submitbtn' ki value retrieve karna
        $searchStudent = session('search_student');
        $data = "";
        $student_id = "";
        $search_message = true;
        $SubmitBtn = isset($request->submitbtn) ? $request->submitbtn : $submitbtn;
        if (isset($SubmitBtn)) {
            // dd($request);
            $search_message = false;
            $student_id = isset($request->search_student) ? $request->search_student : $searchStudent;
            // $data=StudentEnrollment::where('student_id',$student_id)->first();
            $emp_id = Auth::user()->emp_id;
            $data = DB::table('students_enrollment_report')
                // ->whereIn('project_id', function ($query) use ($emp_id) {
                //     $query->select('project_id')
                //         ->from(DB::raw("table(populate_projects('$emp_id'))"));
                // })
                // ->whereIn('faculty_id', function ($query) use ($emp_id) {
                //     $query->select('faculty_id')
                //         ->from(DB::raw("table(populate_faculties('$emp_id'))"));
                // })
                ->where('student_id', $student_id)
                ->first();
            $data = fetchLowercaseResults($data);
        }
        if ($data != "") {
            $show_all_view = true;
        } else {
            $show_all_view = false;
        }

        return view('student_center.profile.manage_std_certificate', compact('data', 'student_id', 'show_all_view', 'search_message'));
    }

    public function manage_std_certificate_store(Request $request)
    {
        $student_id = base64_decode($request->student_id);
        $userprofile = session()->get('userinfo');
        $emp_id = $userprofile->emp_id;
        // dd($student_id);
        $data = DB::table('issuing_student_certificate')->insert(
            [
                'student_id' => $student_id,
                'certificate_id' => $request->certificate_id,
                'issue_date' => date('Y-m-d'),
                'entry_user' => $emp_id
            ]
        );

        return back()->with('status', 'Record Added Successfully');
    }

    // public function manage_std_certificate_pdf($id, $certificate_name, $certificate_id)
    // {
    //     $student_id = decrypt($id);
    //     $certificate_id = decrypt($certificate_id);
    //     $certificate_name = decrypt($certificate_name);
    //     // dd(1);
    //     return view('pdf.manage_std_certificate_pdf', compact('student_id', 'certificate_name', 'certificate_id'));
    // }

    public function manage_std_certificate_pdf($id, $certificate_name, $certificate_id)
    {
        // --- 1. DECRYPT AND SANITIZE INPUTS ---
        $student_id = decrypt($id);
        $certificate_id = decrypt($certificate_id);
        $certificate_name = decrypt($certificate_name);

        // Define professional colors (Deep Navy and Maroon)
        $PRIMARY_COLOR_RGB = array(30, 30, 80); // Deep Navy Blue
        $SECONDARY_COLOR_RGB = array(200, 30, 30); // Maroon/Red

        // Define A4 dimensions (210x297 mm) and professional layout constants
        $PAGE_W = 210;
        $PAGE_H = 297;

        // Margins for main content (20mm)
        $MARGIN_LEFT = 20;
        $MARGIN_TOP = 20;
        $MARGIN_RIGHT_POS = $PAGE_W - $MARGIN_LEFT; // 190mm (Position of the right margin)
        $PAGE_WIDTH_INNER = $MARGIN_RIGHT_POS - $MARGIN_LEFT; // 170mm (Width of the content area)

        // Border Constants (to cover whole sides/corners)
        $OUTER_BORDER_MARGIN = 5; // 5mm from page edge
        $INNER_BORDER_MARGIN = 8; // 8mm from page edge

        // Picture constants
        $PIC_W = 25; // 25mm width
        $PIC_H = 32; // 32mm height
        $PIC_X = $MARGIN_RIGHT_POS - $PIC_W; // Top Right X position
        $PIC_Y = $MARGIN_TOP + 10; // Top Y position

        // --- 2. DATA FETCHING (Preserving provided logic) ---

        // 2.1 Fetch University Details
        $university = DB::table('universities')->select('name', 'city', 'logo')->where('id', 1)->first();
        if (function_exists('fetchLowercaseResults')) {
            $university = fetchLowercaseResults($university);
        }
        $logo = public_path($university->logo ?? 'default_logo.png');
        $university_name = isset($university->name) ? strtoupper($university->name) : 'GLOBAL ACADEMIC INSTITUTION';
        $university_city = isset($university->city) ? strtoupper($university->city) : 'INTERNATIONAL CAMPUS';

        // 2.2 Fetch Student Data (Master Record)
        $data = DB::table('students_enrollment_report')->where('student_id', $student_id)->first();
        if (function_exists('fetchLowercaseResults')) {
            $data = fetchLowercaseResults($data);
        }

        // 2.3 Fetch Student Picture (Re-introduced as requested by user)
        $image_blob = DB::table('students_pictures')->where('student_id', $student_id)->first();
        if (function_exists('fetchLowercaseResults')) {
            $image_blob = fetchLowercaseResults($image_blob);
        }
        $std_pic = isset($image_blob) ? $image_blob->pic : "";

        // 2.4 Fetch Academic Summary (Mocking for structural review)
        $crs_obt_num = (object)['total' => 1000, 'obt' => 800, 'hrs' => 120];
        // 2.5 Fetch CGPA (Mocking for structural review)
        $cgpa = '3.5';
        // 2.6 Fetch Passing Year (Mocking for structural review)
        $passing_year = '2025';
        // 2.7 Fetch Degree Name (Mocking for structural review)
        $degree_name = 'MASTER OF SCIENCE (SOFTWARE ENGINEERING)';


        // --- 3. TCPDF INITIALIZATION AND CONFIGURATION ---
        $pdf = new \TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

        // Set document information
        $pdf->SetCreator(PDF_CREATOR);
        $pdf->SetAuthor('University Controller of Examinations');
        $pdf->SetTitle($certificate_name);

        // Remove default header/footer
        $pdf->setPrintHeader(false);
        $pdf->setPrintFooter(false);

        // Set margins (20mm for clean look)
        $pdf->SetMargins($MARGIN_LEFT, $MARGIN_TOP, $MARGIN_LEFT); // Left, Top, Right (symmetric)
        // Set a small bottom margin to maximize space and ensure content fits on one page
        $pdf->SetAutoPageBreak(TRUE, 10);

        // Add a page
        $pdf->AddPage();

        // --- 4. PROFESSIONAL BORDER/FRAME (Full page coverage) ---

        // Outer Frame (Subtle Grey - Covers whole corners/page)
        $pdf->SetDrawColor(180, 180, 180);
        $pdf->SetLineWidth(0.5);
        $pdf->Rect($OUTER_BORDER_MARGIN, $OUTER_BORDER_MARGIN, $PAGE_W - (2 * $OUTER_BORDER_MARGIN), $PAGE_H - (2 * $OUTER_BORDER_MARGIN), 'D');

        // Inner Frame (University Color - Covers whole corners/page)
        $pdf->SetDrawColor($PRIMARY_COLOR_RGB[0], $PRIMARY_COLOR_RGB[1], $PRIMARY_COLOR_RGB[2]);
        $pdf->SetLineWidth(1);
        $pdf->Rect($INNER_BORDER_MARGIN, $INNER_BORDER_MARGIN, $PAGE_W - (2 * $INNER_BORDER_MARGIN), $PAGE_H - (2 * $INNER_BORDER_MARGIN), 'D');

        // --- 5. SUBTLE WATERMARK (University Logo) ---
        $pdf->SetAlpha(0.14); // 8% transparency
        $watermark_size = 100; // in mm
        $x_center = ($PAGE_W - $watermark_size) / 2;
        $y_center = ($PAGE_H - $watermark_size) / 2;
        // NOTE: Using the university logo for the watermark.
        $pdf->Image($logo, $x_center, $y_center, $watermark_size, $watermark_size, 'PNG', '', 'C', false, 72, '', false, false, 0, false, false, false);
        $pdf->SetAlpha(1); // Reset transparency

        // --- 6. STUDENT PICTURE (Top Right Side) ---
        if ($std_pic) {
            $pdf->SetAlpha(1); // Ensure picture is opaque
            $pdf->SetDrawColor(200, 200, 200); // Light border for picture
            $pdf->SetLineWidth(0.1);
            // Draw a light frame for professionalism
            $pdf->Rect($PIC_X - 1, $PIC_Y + 31, $PIC_W + 2, $PIC_H + 2, 'D');

            // Place the image exactly
            $pdf->Image('@' . $std_pic, $PIC_X, $PIC_Y + 32, $PIC_W, $PIC_H, '', '', 'T', false, 300, '', false, false, 0, false, false, false);
        }
        // $pdf->Ln(10);
        // Set cursor position after the picture block
        $pdf->SetY($MARGIN_TOP);

        // --- 7. HEADER SECTION (Logo removed, centered university details) ---
        $HEADER_Y_START = 20;

        // University Details (Center Block - uses full content width)
        $pdf->SetXY($MARGIN_LEFT, $HEADER_Y_START + 5);
        $pdf->SetFont('times', 'B', 18);
        $pdf->SetTextColor($PRIMARY_COLOR_RGB[0], $PRIMARY_COLOR_RGB[1], $PRIMARY_COLOR_RGB[2]);
        // Center alignment using full page width
        $pdf->Cell($PAGE_WIDTH_INNER, 8, $university_name, 0, 1, 'C'); // Title

        $pdf->SetX($MARGIN_LEFT);
        $pdf->SetFont('times', 'I', 11);
        $pdf->SetTextColor(80, 80, 80);
        $pdf->Cell($PAGE_WIDTH_INNER, 5, 'OFFICE OF THE CONTROLLER OF EXAMINATIONS', 0, 1, 'C'); // Subtitle

        $pdf->SetX($MARGIN_LEFT);
        $pdf->SetFont('times', '', 11);
        $pdf->Cell($PAGE_WIDTH_INNER, 5, $university_city . ' CAMPUS', 0, 1, 'C'); // Campus

        // 7.1 Separator Line (Dual-line effect)
        $LINE_Y = $pdf->GetY() + 4;
        $pdf->SetDrawColor($PRIMARY_COLOR_RGB[0], $PRIMARY_COLOR_RGB[1], $PRIMARY_COLOR_RGB[2]);
        $pdf->SetLineWidth(0.8);
        $pdf->Line($MARGIN_LEFT, $LINE_Y, $MARGIN_RIGHT_POS, $LINE_Y);
        $pdf->SetDrawColor(180, 180, 180);
        $pdf->SetLineWidth(0.3);
        $pdf->Line($MARGIN_LEFT, $LINE_Y + 1, $MARGIN_RIGHT_POS, $LINE_Y + 1);

        $pdf->SetY($LINE_Y + 4); // Move cursor down after lines

        // 7.2 Reference and Date (Fixed positions)
        $ref_no = 'EDUCLOUD/COE/' . date('y') . '/' . (isset($data->student_id) ? $data->student_id : 'XXXX-XXXX');
        $date = date('F d, Y');

        $pdf->SetFont('times', 'B', 10);
        $pdf->SetTextColor(50, 50, 50);

        // Left Alignment: Ref. No.
        $pdf->SetXY($MARGIN_LEFT, $pdf->GetY());
        $pdf->Cell($PAGE_WIDTH_INNER / 2, 5, 'Ref. No.: ' . $ref_no, 0, 0, 'L');

        // Right Alignment: Date
        $pdf->SetX($MARGIN_LEFT + $PAGE_WIDTH_INNER / 2); // Start halfway
        $pdf->Cell($PAGE_WIDTH_INNER / 2, 5, 'Date: ' . $date, 0, 1, 'R');
        $pdf->Ln(45);

        // --- 8. CERTIFICATE TITLE (Main Focus - Reduced Size as requested) ---
        $pdf->SetFont('times', 'B', 18); // Reduced from 20pt to 18pt
        $pdf->SetTextColor($SECONDARY_COLOR_RGB[0], $SECONDARY_COLOR_RGB[1], $SECONDARY_COLOR_RGB[2]);
        $pdf->Cell(0, 10, strtoupper($certificate_name), 0, 1, 'C');
        $pdf->SetDrawColor($SECONDARY_COLOR_RGB[0], $SECONDARY_COLOR_RGB[1], $SECONDARY_COLOR_RGB[2]);
        $pdf->SetLineWidth(1.0);
        // Draw underline precisely centered
        $TITLE_LINE_LENGTH = 80; // Slightly shorter underline for visual balance
        $TITLE_LINE_X = ($PAGE_W - $TITLE_LINE_LENGTH) / 2;
        $pdf->Line($TITLE_LINE_X, $pdf->GetY(), $TITLE_LINE_X + $TITLE_LINE_LENGTH, $pdf->GetY());
        $pdf->Ln(12);

        // --- 9. CERTIFICATION BODY (HTML for justified formatting - Reduced Size, Left Aligned) ---

        // Set default text style for the body
        $pdf->SetFont('times', '', 11); // Main text: 11pt (Reduced from 12pt)
        $pdf->SetTextColor(0, 0, 0);

        // HTML style definitions (bold parts reduced to 12pt)
        $bold_style = 'style="font-weight: bold; font-size: 12pt; color: #202020;"';
        // Line height reduced for compactness, text-indent removed for clean left-alignment
        $main_text_style = 'style="line-height: 18pt; font-size: 11pt;"';

        // Data formatting (using mock data from above if real data is missing)
        $student_name_formatted = '<span ' . $bold_style . '>' . (isset($data->student_name) ? ucwords($data->student_name) : 'SYED SAMI UR RAHMAN') . '</span>';
        $father_name_formatted = '<span ' . $bold_style . '>' . (isset($data->father_name) ? ucwords($data->father_name) : 'MUHAMMAD MATI UR RAHMAN') . '</span>';
        $reg_no_formatted = '<span ' . $bold_style . '>' . (isset($data->reg_no) ? $data->reg_no : '2886-2022') . '</span>';
        $degree_name_formatted = '<span ' . $bold_style . '>' . $degree_name . '</span>';
        $faculty_formatted = '<span ' . $bold_style . '>' . (isset($data->faculty) ? $data->faculty : 'Faculty of Engineering Sciences & Technology') . '</span>';
        $passing_year_formatted = '<span ' . $bold_style . '>' . $passing_year . '</span>';
        $university_in_body = '<span ' . $bold_style . '>' . ucwords(strtolower($university_name)) . '</span>';

        // Main text content assembly
        $certification_text = 'This is to certify that ' . $student_name_formatted . ', son/daughter of ' . $father_name_formatted . ', bearing Enrollment No. ' . $reg_no_formatted . ', ';

        if ($certificate_id == 6) { // Bonafide/Passing
            $certification_text .= 'was a bonafide student and has successfully passed the ';
        } else {
            $certification_text .= 'has successfully completed the requirements and passed the ';
        }

        $certification_text .= $degree_name_formatted . ' degree program from the ' . $faculty_formatted . ', of ' . $university_in_body . ', in the year ' . $passing_year_formatted;

        if ($certificate_id == 6) {
            $certification_text .= ' as a regular student.';
        } else {
            $certification_text .= '.';
        }

        // Additional Statement
        $additional_statement = '';
        if ($certificate_id == 4) { // English Proficiency
            $additional_statement = 'The medium of instructions and examinations at the university is <span ' . $bold_style . '>English</span>, recognized globally.';
        } elseif ($certificate_id == 2) { // Degree Under Process
            $additional_statement = 'This is a Provisional Certificate. The final degree of the candidate is currently <span ' . $bold_style . '>under process</span> and will be issued in due course upon completion of all formalities.';
        } elseif ($certificate_id == 7 || $certificate_id == 8) { // Academic Summary
            $percentage = ($crs_obt_num->total > 0) ? round(($crs_obt_num->obt / $crs_obt_num->total) * 100, 2) : 'N/A';
            $academic_summary = 'The student achieved a total of <span ' . $bold_style . '>' . $crs_obt_num->obt . '</span> marks out of <span ' . $bold_style . '>' . $crs_obt_num->total . '</span>, which is equivalent to <span ' . $bold_style . '>' . $percentage . '%</span>.';
            if ($certificate_id == 7) {
                $academic_summary = 'The student has successfully completed <span ' . $bold_style . '>' . $crs_obt_num->hrs . '</span> credit hours with a Cumulative Grade Point Average (CGPA) of <span ' . $bold_style . '>' . $cgpa . '</span> out of 4.00. ' . $academic_summary;
            }
            $additional_statement = $academic_summary;
        } elseif ($certificate_id != 6) { // NOC (Default case)
            $additional_statement = 'The University has <span ' . $bold_style . '>no objection</span> if he/she pursues higher education or takes admission in any other institute/university globally. This certificate is valid for six months from the date of issue.';
        }

        // Write main certification text (Left alignment - 'L')
        $pdf->SetX($MARGIN_LEFT);
        // Note: 'L' for left alignment in TCPDF Cell/HTMLCell
        $pdf->writeHTMLCell($PAGE_WIDTH_INNER, 0, '', $pdf->GetY(), '<p ' . $main_text_style . '>' . $certification_text . '</p>', 0, 1, 0, true, 'L', true);
        $pdf->Ln(5);

        // Write additional statement (if any)
        if (!empty($additional_statement)) {
            $pdf->SetX($MARGIN_LEFT);
            // Note: 'L' for left alignment in TCPDF Cell/HTMLCell
            $pdf->writeHTMLCell($PAGE_WIDTH_INNER, 0, '', $pdf->GetY(), '<p ' . $main_text_style . '>' . $additional_statement . '</p>', 0, 1, 0, true, 'L', true);
        }
        $pdf->Ln(20); // Add extra space before signatures for better vertical distribution

        // --- 10. AUTHORIZATION AND SIGNATURES (Aligned to mid-bottom) ---
        // Moved up to ensure space for the concise footer and single-page fit.
        $SIGNATURE_Y = 240;
        $COLUMN_WIDTH = $PAGE_WIDTH_INNER / 3.5;

        $pdf->SetY($SIGNATURE_Y);
        $pdf->SetFont('times', 'B', 11);
        $pdf->SetTextColor($PRIMARY_COLOR_RGB[0], $PRIMARY_COLOR_RGB[1], $PRIMARY_COLOR_RGB[2]);
        $pdf->SetLineWidth(0.8);
        $pdf->SetDrawColor(180, 180, 180);

        // Column 1: Verification Seal / Stamp (Left)
        $pdf->SetX($MARGIN_LEFT);
        $pdf->Cell($COLUMN_WIDTH, 5, '', 'T', 0, 'C'); // Top border for line
        $pdf->SetY($pdf->GetY() + 5);
        $pdf->SetX($MARGIN_LEFT);
        $pdf->Cell($COLUMN_WIDTH, 5, 'OFFICIAL SEAL / STAMP', 0, 0, 'C');

        // Column 2: Controller of Examinations (Right)
        $pdf->SetY($SIGNATURE_Y);
        $pdf->SetX($MARGIN_RIGHT_POS - $COLUMN_WIDTH);
        $pdf->Cell($COLUMN_WIDTH, 5, '', 'T', 0, 'C'); // Top border for line
        $pdf->SetY($pdf->GetY() + 5);
        $pdf->SetX($MARGIN_RIGHT_POS - $COLUMN_WIDTH);
        $pdf->Cell($COLUMN_WIDTH, 5, 'CONTROLLER OF EXAMINATIONS', 0, 1, 'C');

        // --- 11. SYSTEM GENERATED AUTHENTICATION (Centered Footer - No QR Code) ---
        $FOOTER_Y_START = 275; // Positioned near the bottom margin

        $pdf->SetY($FOOTER_Y_START);
        $pdf->SetFont('helvetica', 'I', 8);
        $pdf->SetTextColor(100, 100, 100);

        // Combined and Center Aligned Footer Text
        $footer_text = 'This document is system-generated and certified for global verification. | Generated on: ' . date('d-M-Y H:i:s');
        $pdf->Cell(0, 4, $footer_text, 0, 1, 'C'); // '0' for full width, 'C' for center alignment


        // --- 12. OUTPUT ---
        $pdf->Output(str_replace(' ', '_', $certificate_name) . '_' . $student_id . '.pdf', 'I');
    }
    public function studentProfileVerify()
    {
        $userprofile = session()->get('userinfo');
        $dept = $userprofile->department_name;

        $std_data = DB::table('students_enrollment_report as ser')
            ->join('std_profile_verification as spv', 'ser.student_id', '=', 'spv.student_id')
            ->select(
                'ser.student_id',
                'ser.student_name',
                'ser.father_name',
                'ser.student_nic',
                'ser.program_short_name',
                'ser.faculty_short_name',
                'spv.faculty_status',
                'spv.acad_status'
            )
            ->whereNull('ser.reg_no')
            ->get();

        $std_data = fetchLowercaseResults($std_data);

        return view('student_center.student_profile_verification.std_profile_verification')->with([
            'std_data' => $std_data,
            'dept' => $dept
        ]);
    }

    public function studentProfileVerifyFacultytatus(Request $request)
    {
        $input = $request->all();
        $userprofile = session()->get('userinfo');
        $emp_id = $userprofile->emp_id;
        $date = date('d-M-Y');

        $data_update = DB::update("UPDATE std_profile_verification
    SET faculty_user_id = '" . $emp_id . "', faculty_status = 'Approved', faculty_user_approval_date = '" . $date . "'
    WHERE student_id='" . $input['student_id'] . "' ");

        // Get updated data to verify
        $updated_data = DB::table('std_profile_verification')
            ->where('student_id', $input['student_id'])
            ->first();
        $updated_data = fetchLowercaseResults($updated_data);

        return (['message' => "Status update successfully !"]);
    }

    public function studentProfileVerifyAcadtatus(Request $request)
    {
        $input = $request->all();
        $userprofile = session()->get('userinfo');
        $emp_id = $userprofile->emp_id;
        $date = date('d-M-Y');

        $data_update = DB::update("UPDATE std_profile_verification
    SET acad_user_id = '" . $emp_id . "', acad_status = 'Approved',acad_user_approval_date = '" . $date . "'
    WHERE student_id='" . $input['student_id'] . "' ");

        // Get updated data to verify
        $updated_data = DB::table('std_profile_verification')
            ->where('student_id', $input['student_id'])
            ->first();
        $updated_data = fetchLowercaseResults($updated_data);

        return (['message' => "Status update successfully !"]);
    }

    public function stdCardList()
    {

        $card = DB::select("select STUDENTS_ENROLLMENT.STUDENT_ID as STUDENT_ID,
    STUDENTS_ENROLLMENT.CLASS_CODE_ID as CLASS_CODE_ID,
    STUDENTS_ENROLLMENT.STUDENT_NAME as STUDENT_NAME,
    STUDENTS_ENROLLMENT.FATHER_NAME as FATHER_NAME,
    STUDENTS_ENROLLMENT.ADMISSION_DATE as ADMISSION_DATE,
    STUDENTS_ENROLLMENT.STUDENT_CELL_NO as STUDENT_CELL_NO,
    STUDENTS_ENROLLMENT.CARD_DUP_STATUS as CARD_DUP_STATUS,
    STUDENTS_ENROLLMENT.CARD_ISSUED_STATUS as CARD_ISSUED_STATUS,
    STUDENTS_ENROLLMENT.RFID as RFID
 from STUDENTS_ENROLLMENT STUDENTS_ENROLLMENT
where CARD_ISSUED_STATUS = 'Y' ");

        dd($card);
        return view("student_center.student_id_card.student_id_card_list")->with(['card' => $card]);
    }


    public function stdCardSearch()
    {

        return view("student_center.student_id_card.student_card_search");
    }

    public function stdCardSearchPost(Request $request)
    {

        $input = $request->all();

        $data = DB::select("select project_id,faculty_id,program_id
        from students_enrollment_report where student_id='" . $input['search_std'] . "' ");
        // dd($data);
        $student_id = $input['search_std'];
        $project_id = $data[0]->project_id;
        $faculty_id = $data[0]->faculty_id;
        $program_id = $data[0]->program_id;

        //        $card_data = DB::select("
        //    SELECT
        //            --se.PIC,
        //           se.STUDENT_ID,
        //           se.REG_NO,
        //           UPPER(se.STUDENT_NAME) AS STUDENT_NAME,
        //           UPPER(se.FATHER_NAME) AS FATHER_NAME,
        //           UPPER(p.PROJECT) AS PROJECT,
        //           p.ADDRESS,
        //           pg.PROGRAM_SHORT_NAME,
        //           f.FACULTY,
        //           mcc.YEAR,
        //           UPPER(NVL(se.HOSTEL_STATUS, 'In Active')) AS HOSTEL_STATUS,
        //           UPPER(NVL(se.TRANSPORT_STATUS, 'In Active')) AS TRANSPORT_STATUS,
        //           SUBSTR(STUDENT_NIC, 1, 1) AS N1,
        //           SUBSTR(REPLACE(STUDENT_NIC, '-', ''), 2, 1) AS N2,
        //           SUBSTR(REPLACE(STUDENT_NIC, '-', ''), 3, 1) AS N3,
        //           SUBSTR(REPLACE(STUDENT_NIC, '-', ''), 4, 1) AS N4,
        //           SUBSTR(REPLACE(STUDENT_NIC, '-', ''), 5, 1) AS N5,
        //           '-' AS N6,
        //           SUBSTR(REPLACE(STUDENT_NIC, '-', ''), 6, 1) AS N7,
        //           SUBSTR(REPLACE(STUDENT_NIC, '-', ''), 7, 1) AS N8,
        //           SUBSTR(REPLACE(STUDENT_NIC, '-', ''), 8, 1) AS N9,
        //           SUBSTR(REPLACE(STUDENT_NIC, '-', ''), 9, 1) AS N10,
        //           SUBSTR(REPLACE(STUDENT_NIC, '-', ''), 10, 1) AS N11,
        //           SUBSTR(REPLACE(STUDENT_NIC, '-', ''), 11, 1) AS N12,
        //           SUBSTR(REPLACE(STUDENT_NIC, '-', ''), 12, 1) AS N13,
        //           '-' AS N14,
        //           SUBSTR(REPLACE(STUDENT_NIC, '-', ''), 13, 1) AS N15,
        //           se.STUDENT_CELL_NO,
        //           NVL(bg.BLOOD_GROUP, '------') AS BLOOD_GROUP,
        //           se.DOB,
        //           se.PERMANENT_ADDRESS,
        //           mcc.BATCH_ENROLLMENT_DATE AS PROGRAM_START_DATE,
        //           mcc.BATCH_ENROLLMENT_DATE + (pg.DURATION_IN_YEARS * 365) AS PROGRAM_END_DATE,
        //           se.ADMISSION_DATE,
        //           se.STUDENT_ID || (SELECT class_code
        //                             FROM main_class_codes
        //                             WHERE class_code_id = se.class_code_id) AS BAR_CODE,
        //           CASE
        //               WHEN p.PROJECT_ID = 1 THEN 'HOSTEL STATUS: ' || UPPER(NVL(se.HOSTEL_STATUS, '-----'))
        //               ELSE NULL
        //           END AS HOSTEL_STATUS,
        //           CASE
        //               WHEN p.PROJECT_ID = 1 THEN 'TRANSPORT STATUS: ' || UPPER(NVL(se.TRANSPORT_STATUS, '-----'))
        //               ELSE NULL
        //           END AS TRANSPORT_STATUS,
        //           se.GENDER
        //    FROM students_enrollment se
        //    JOIN main_class_codes mcc ON mcc.CLASS_CODE_ID = se.CLASS_CODE_ID
        //    JOIN programs pg ON pg.PROGRAM_ID = mcc.PROGRAM_ID
        //    JOIN faculties f ON pg.FACULTY_ID = f.FACULTY_ID
        //    JOIN projects p ON mcc.PROJECT_ID = p.PROJECT_ID
        //    LEFT JOIN blood_groups bg ON se.BLOOD_GROUP_ID = bg.BLOOD_GROUP_ID
        //    JOIN students_pictures sp ON sp.STUDENT_ID = se.STUDENT_ID
        //    WHERE se.STATUS = 'Active'
        //      AND (se.STUDENT_ID = '$student_id' OR '$student_id' IS NULL)
        //      AND (p.PROJECT_ID = '$project_id' OR '$project_id' IS NULL)
        //      AND (f.FACULTY_ID = '$faculty_id' OR '$faculty_id' IS NULL)
        //      AND (pg.PROGRAM_ID = '$program_id' OR '$program_id' IS NULL)
        //");




                        $card_data = DB::select("
                    SELECT
                    sp.pic,
                    se.rfid,
                            se.card_issued_status,
                            se.card_dup_status,
                    se.STUDENT_ID,
                    se.REG_NO,
                    UPPER(se.STUDENT_NAME) AS STUDENT_NAME,
                    UPPER(se.FATHER_NAME) AS FATHER_NAME,
                    UPPER(p.PROJECT) AS PROJECT,
                    p.ADDRESS,
                    pg.PROGRAM_SHORT_NAME,
                    f.FACULTY,
                    mcc.YEAR,
                    UPPER(NVL(se.HOSTEL_STATUS, 'In Active')) AS HOSTEL_STATUS,
                    UPPER(NVL(se.TRANSPORT_STATUS, 'In Active')) AS TRANSPORT_STATUS,
                    -- Extract NIC as needed
                    SUBSTR(REPLACE(se.STUDENT_NIC, '-', ''), 1, 5) || '-' ||
                    SUBSTR(REPLACE(se.STUDENT_NIC, '-', ''), 6, 7) || '-' ||
                    SUBSTR(REPLACE(se.STUDENT_NIC, '-', ''), 13, 1) AS STUDENT_NIC,
                    se.STUDENT_CELL_NO,
                    NVL(bg.BLOOD_GROUP, '------') AS BLOOD_GROUP,
                    se.DOB,
                    se.PERMANENT_ADDRESS,
                    mcc.BATCH_ENROLLMENT_DATE AS PROGRAM_START_DATE,
                    mcc.BATCH_ENROLLMENT_DATE + (pg.DURATION_IN_YEARS * 365) AS PROGRAM_END_DATE,
                    se.ADMISSION_DATE,
                    se.STUDENT_ID ||
                    (SELECT class_code FROM main_class_codes WHERE class_code_id = se.class_code_id) AS BAR_CODE,
                    se.GENDER
                FROM students_enrollment se
                JOIN main_class_codes mcc ON mcc.CLASS_CODE_ID = se.CLASS_CODE_ID
                JOIN programs pg ON pg.PROGRAM_ID = mcc.PROGRAM_ID
                JOIN faculties f ON pg.FACULTY_ID = f.FACULTY_ID
                JOIN projects p ON mcc.PROJECT_ID = p.PROJECT_ID
                LEFT JOIN blood_groups bg ON se.BLOOD_GROUP_ID = bg.BLOOD_GROUP_ID
                JOIN students_pictures sp ON sp.STUDENT_ID = se.STUDENT_ID
                WHERE se.STATUS = 'Active'
                AND (se.STUDENT_ID = '$student_id' OR '$student_id' IS NULL)
                AND (p.PROJECT_ID = '$project_id' OR '$project_id' IS NULL)
                AND (f.FACULTY_ID = '$faculty_id' OR '$faculty_id' IS NULL)
                AND (pg.PROGRAM_ID = '$program_id' OR '$program_id' IS NULL)

                ");


        //        $card_data = DB::select("
        //    SELECT
        //    se.STUDENT_ID,
        //    se.REG_NO,
        //    UPPER(se.STUDENT_NAME) AS STUDENT_NAME,
        //    UPPER(se.FATHER_NAME) AS FATHER_NAME,
        //    UPPER(p.PROJECT) AS PROJECT,
        //    p.ADDRESS,
        //    pg.PROGRAM_SHORT_NAME,
        //    f.FACULTY,
        //    mcc.YEAR,
        //    UPPER(NVL(se.HOSTEL_STATUS, 'In Active')) AS HOSTEL_STATUS,
        //    UPPER(NVL(se.TRANSPORT_STATUS, 'In Active')) AS TRANSPORT_STATUS,
        //    -- Extract NIC as needed
        //    SUBSTR(REPLACE(se.STUDENT_NIC, '-', ''), 1, 5) || '-' ||
        //    SUBSTR(REPLACE(se.STUDENT_NIC, '-', ''), 6, 7) || '-' ||
        //    SUBSTR(REPLACE(se.STUDENT_NIC, '-', ''), 13, 1) AS STUDENT_NIC,
        //    se.STUDENT_CELL_NO,
        //    NVL(bg.BLOOD_GROUP, '------') AS BLOOD_GROUP,
        //    se.DOB,
        //    se.PERMANENT_ADDRESS,
        //    mcc.BATCH_ENROLLMENT_DATE AS PROGRAM_START_DATE,
        //    mcc.BATCH_ENROLLMENT_DATE + (pg.DURATION_IN_YEARS * 365) AS PROGRAM_END_DATE,
        //    se.ADMISSION_DATE,
        //    se.STUDENT_ID ||
        //    (SELECT class_code FROM main_class_codes WHERE class_code_id = se.class_code_id) AS BAR_CODE,
        //    se.GENDER
        //FROM students_enrollment se
        //JOIN main_class_codes mcc ON mcc.CLASS_CODE_ID = se.CLASS_CODE_ID
        //JOIN programs pg ON pg.PROGRAM_ID = mcc.PROGRAM_ID
        //JOIN faculties f ON pg.FACULTY_ID = f.FACULTY_ID
        //JOIN projects p ON mcc.PROJECT_ID = p.PROJECT_ID
        //LEFT JOIN blood_groups bg ON se.BLOOD_GROUP_ID = bg.BLOOD_GROUP_ID
        //JOIN students_pictures sp ON sp.STUDENT_ID = se.STUDENT_ID
        //WHERE se.STATUS = 'Active'
        //  AND (se.STUDENT_ID = '$student_id' OR '$student_id' IS NULL)
        //  AND (p.PROJECT_ID = '$project_id' OR '$project_id' IS NULL)
        //  AND (f.FACULTY_ID = '$faculty_id' OR '$faculty_id' IS NULL)
        //  AND (pg.PROGRAM_ID = '$program_id' OR '$program_id' IS NULL)
        //
        //");
        //dd($card_data);

        $image_blob = DB::table('students_pictures')
            ->where('student_id', $card_data[0]->student_id)
            ->first();
        dd($image_blob);
        $imageData = base64_encode($image_blob->pic); // Convert to Base64
        //dd($imageData);
        return response()->json([
            'image' => 'data:image/jpeg;base64,' . $imageData,
            $card_data
        ]);
        //return json_encode($card_data);
        //return $card_data;
    }


    public function stdCardPostPrint(Request $request)
    {
        $input = $request->id;
        //dd($input);

        $data = DB::select("select project_id,faculty_id,program_id
        from students_enrollment_report where student_id='" . $request->id . "' ");

        $data = fetchLowercaseResults($data);


        //$student_id = $request->id;
        $student_id = $request->id;
        $project_id = $data[0]->project_id;
        $faculty_id = $data[0]->faculty_id;
        $program_id = $data[0]->program_id;

        //
        // DYNAMIC UNIVERSITY DATA FETCH (from ID=1)
        $university = DB::table('universities')->select('name', 'city', 'logo','address')->where('id', 1)->first();

        if (function_exists('fetchLowercaseResults')) {
            $university = fetchLowercaseResults($university);
        }

        // $logo variable is now only used to hold the file path for conversion
        $logo_path = public_path($university->logo ?? '');

        // DYNAMIC STUDENT CARD DATA FETCH
        $card_data = DB::select("
            SELECT
                se.rfid,
                se.card_issued_status,
                se.card_dup_status,
                se.STUDENT_ID,
                se.REG_NO,
                UPPER(se.STUDENT_NAME) AS STUDENT_NAME,
                UPPER(se.FATHER_NAME) AS FATHER_NAME,
                UPPER(p.PROJECT) AS PROJECT,
                p.ADDRESS, -- THIS IS THE DYNAMIC ADDRESS FIELD
                pg.PROGRAM_SHORT_NAME,
                f.FACULTY,
                mcc.YEAR,
                UPPER(IFNULL(se.HOSTEL_STATUS, 'INACTIVE')) AS HOSTEL_STATUS_BASE,
                UPPER(IFNULL(se.TRANSPORT_STATUS, 'INACTIVE')) AS TRANSPORT_STATUS_BASE,

                -- SUBSTR() is replaced by SUBSTRING()
                SUBSTRING(STUDENT_NIC, 1, 1) AS N1,
                SUBSTRING(REPLACE(STUDENT_NIC, '-', ''), 2, 1) AS N2,
                SUBSTRING(REPLACE(STUDENT_NIC, '-', ''), 3, 1) AS N3,
                SUBSTRING(REPLACE(STUDENT_NIC, '-', ''), 4, 1) AS N4,
                SUBSTRING(REPLACE(STUDENT_NIC, '-', ''), 5, 1) AS N5,
                '-' AS N6,
                SUBSTRING(REPLACE(STUDENT_NIC, '-', ''), 6, 1) AS N7,
                SUBSTRING(REPLACE(STUDENT_NIC, '-', ''), 7, 1) AS N8,
                SUBSTRING(REPLACE(STUDENT_NIC, '-', ''), 8, 1) AS N9,
                SUBSTRING(REPLACE(STUDENT_NIC, '-', ''), 9, 1) AS N10,
                SUBSTRING(REPLACE(STUDENT_NIC, '-', ''), 10, 1) AS N11,
                SUBSTRING(REPLACE(STUDENT_NIC, '-', ''), 11, 1) AS N12,
                SUBSTRING(REPLACE(STUDENT_NIC, '-', ''), 12, 1) AS N13,
                SUBSTRING(REPLACE(STUDENT_NIC, '-', ''), 13, 1) AS N14,
                SUBSTRING(REPLACE(STUDENT_NIC, '-', ''), 14, 1) AS N15,
                se.STUDENT_CELL_NO,
                IFNULL(bg.BLOOD_GROUP, 'N/A') AS BLOOD_GROUP, -- NVL() replaced by IFNULL()
                se.DOB,
                se.PERMANENT_ADDRESS,
                mcc.BATCH_ENROLLMENT_DATE AS PROGRAM_START_DATE,

                -- Oracle date math replaced by DATE_ADD()
                DATE_ADD(mcc.BATCH_ENROLLMENT_DATE, INTERVAL pg.DURATION_IN_YEARS YEAR) AS PROGRAM_END_DATE,

                se.ADMISSION_DATE,

                -- || replaced by CONCAT()
                CONCAT(se.STUDENT_ID, (
                    SELECT class_code FROM main_class_codes WHERE class_code_id = se.class_code_id
                )) AS BAR_CODE,

                -- || and NVL() replaced by CONCAT() and IFNULL()
                CASE
                    WHEN p.PROJECT_ID = 1 THEN CONCAT('HOSTEL STATUS: ', UPPER(IFNULL(se.HOSTEL_STATUS, '-----')))
                    ELSE NULL
                END AS HOSTEL_STATUS,

                -- || and NVL() replaced by CONCAT() and IFNULL()
                CASE
                    WHEN p.PROJECT_ID = 1 THEN CONCAT('TRANSPORT STATUS: ', UPPER(IFNULL(se.TRANSPORT_STATUS, '-----')))
                    ELSE NULL
                END AS TRANSPORT_STATUS,

                se.GENDER
            FROM students_enrollment se
            JOIN main_class_codes mcc ON mcc.CLASS_CODE_ID = se.CLASS_CODE_ID
            JOIN programs pg ON pg.PROGRAM_ID = mcc.PROGRAM_ID
            JOIN faculties f ON pg.FACULTY_ID = f.FACULTY_ID
            JOIN projects p ON mcc.PROJECT_ID = p.PROJECT_ID
            LEFT JOIN blood_groups bg ON se.BLOOD_GROUP_ID = bg.BLOOD_GROUP_ID
            LEFT JOIN students_pictures sp ON sp.STUDENT_ID = se.STUDENT_ID
            WHERE se.STATUS = 'Active'
                -- Use secure parameter binding (?) for variables
                AND (se.STUDENT_ID = ? OR ? IS NULL)
                AND (p.PROJECT_ID = ? OR ? IS NULL)
                AND (f.FACULTY_ID = ? OR ? IS NULL)
                AND (pg.PROGRAM_ID = ? OR ? IS NULL)
            ",
            [
                $student_id, $student_id,
                $project_id, $project_id,
                $faculty_id, $faculty_id,
                $program_id, $program_id
            ]
        );
        $card_data = fetchLowercaseResults($card_data);

        // DYNAMIC VARIABLE PREPARATION (New Block)
        $uni_name = strtoupper($university->name ?? 'UNIVERSITY NAME');
        $uni_address = $university->address ?? 'UNIVERSITY ADDRESS NOT FOUND';

        // Helper function to replicate the wide character spacing from the original HTML
        $formatUniversityName = function ($name) {
            // Removes spaces/hyphens and adds &nbsp; between every character for wide text effect
            $clean_name = str_replace([' ', '-', '_'], '', $name);
            return implode('&nbsp;', str_split($clean_name));
        };

        $uni_name_formatted = $formatUniversityName($uni_name);

        // Convert Logo to Base64 for reliable embedding in DomPDF
        $base64Logo = '';
        if (!empty($university->logo) && file_exists($logo_path)) {
            $type = pathinfo($logo_path, PATHINFO_EXTENSION);
            $data = file_get_contents($logo_path);
            // Use proper MIME type for embedding
            $mime_type = 'image/' . ($type == 'jpg' ? 'jpeg' : $type);
            $base64Logo = 'data:' . $mime_type . ';base64,' . base64_encode($data);
        }
        // END DYNAMIC VARIABLE PREPARATION

        // ... existing picture fetching and QR code generation code ...
        // Note: Removed redundant picture fetch for brevity in this example.

        $image_blob = DB::table('students_pictures')
            ->where('student_id', $student_id)
            ->first();
        $image_blob = fetchLowercaseResults($image_blob);

        if (isset($image_blob)) {
            $std_pic = $image_blob->pic;
        } else {
            $std_pic = "";
        }

        $style = array(
            'border' => 0,
            'vpadding' => 0,
            'hpadding' => 0,
            'fgcolor' => array(0, 0, 0),
            'bgcolor' => false,
            'module_width' => 0.5,
            'module_height' => 0.5
        );
        $qrcode = PDF::write2DBarcode('$code', 'QRCODE,Q', 10, 22, 35, 35, $style, 'N');

        $html = 'aa';
        $imagePath = public_path('/student_card/front_std_card.jpg');
        $imagePathback = public_path('/student_card/back_std_card.jpg');


        $studentIdEncrypted = encrypt($student_id);

        $qrCodeSvg = QrCode::format('svg')
            ->size(200)
            ->margin(0)
            ->generate(url('/card/verification/data/' . $studentIdEncrypted));

        $qrcodeBase64 = base64_encode($qrCodeSvg);


        // Fetching student's picture
        $image_blob = DB::table('students_pictures')->where('student_id', $student_id)->first();
        $image_blob = fetchLowercaseResults($image_blob);

        if ($image_blob) {
            // If image is found, convert it to base64
            $imageData = base64_encode($image_blob->pic);
            $base64Image2 = 'data:image/jpeg;base64,' . $imageData;
        } else {
            // Provide a default image or handle error if no image is found
            $base64Image2 = 'data:image/png;base64,' . base64_encode(file_get_contents('path/to/default-image.png'));
        }


        // Image ko base64 encode karein
        $imageData = base64_encode(file_get_contents($imagePath));
        $base64Image = 'data:image/png;base64,' . $imageData;

        $imageDataback = base64_encode(file_get_contents($imagePathback));
        $base64Imageback = 'data:image/png;base64,' . $imageDataback;

        $cnic = $card_data[0]->n1 . $card_data[0]->n2 . $card_data[0]->n3 . $card_data[0]->n4 . $card_data[0]->n5 . $card_data[0]->n6 . $card_data[0]->n7 . $card_data[0]->n8 . $card_data[0]->n9 . $card_data[0]->n10 . $card_data[0]->n11 . $card_data[0]->n12 . $card_data[0]->n13 . $card_data[0]->n14 . $card_data[0]->n15;

        // HTML content for ID card with custom size

        // MODIFIED HTML START
        $html = '

        <style>
    * {
        margin: 0;
        padding: 0;
    }

    /* Define card dimensions and force page break after the front card */
    .card_container {
        width: 2.125in; /* CR80 Standard Width */
        height: 3.375in; /* CR80 Standard Height */
        position: relative; /* Change from absolute to relative to keep things contained */
        display: block; /* Change from inline-flex to block for better page flow */
        overflow: hidden;
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: "Arial", sans-serif;
        color: #333; /* Dark Grey for text */
    }

    .card_front {
        /* Navy Blue Theme */
        border: 1px solid #003366;
        page-break-after: always; /* Force the back card onto a new page */
    }
    .card_back {
        border: 1px solid #003366;
    }

    /* --- Front Card Layout --- */
    .card_front .header {
        background-color: #003366; /* Navy Blue */
        height: 40px;
        padding: 5px;
        /* --- ALIGNMENT FIX: Use Flexbox for perfect centering --- */
        display: flex;
        align-items: center; /* Vertical Center */
        justify-content: center; /* Horizontal Center */
        /* ---------------------------------------------------- */
        text-align: center;
        position: relative;
        color: white;
        box-sizing: border-box;
    }
    .card_front .header img {
        /* Adjust size to fit header height */
        width: 30px;
        height: 30px;
        vertical-align: middle;
        margin-right: 15px;
    }
    .card_front .header span {
        font-size: 11px;
        font-weight: bold;
        vertical-align: middle;

        color: #FFCC00; /* Gold Accent */
        /* line-height and vertical-align removed, as Flexbox handles alignment */
    }

    .card_front .photo_area {
        position: absolute;
        top: 52px;
        left: 50%;
        transform: translateX(-50%);
        width: 70px;
        height: 70px;
        border: 3px solid #FFCC00; /* Gold Border */
        border-radius: 8px; /* Squared with slight roundness */
        overflow: hidden;
        background: #eee;
        z-index: 10;
    }
    .card_front .photo_area img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .card_front .content {
        margin-top: 80px; /* Space below photo */
        text-align: center;
        padding: 0 5px;
    }

    .card_front .name_block {
        background: #003366; /* Navy Background */
        color: #fff;
        padding: 4px 0;
        font-weight: 700;
        font-size: 12px;
        margin-bottom: 3px;
    }

    .card_front .faculty_block {
        background: #eee; /* Light Grey Background */
        color: #003366;
        padding: 2px 0;
        font-weight: 600;
        font-size: 8px;
        margin-bottom: 5px;
    }

    /* Table for details - clean, two-column layout */
    .detail_table {
        width: 95%;
        margin: 0 auto;
        border-collapse: collapse;
        text-align: left;
    }

    .detail_table tr {
        line-height: 1.1;
    }

    .detail_table tr td {
        font-size: 7.5px;
        padding: 1px 0;
        vertical-align: top;
    }

    .detail_table tr td:first-child {
        font-weight: bold;
        width: 35%;
        color: #003366; /* Navy Blue Label */
        text-transform: uppercase;
    }

    .detail_table tr td:last-child {
        width: 65%;
        font-weight: 600;
        color: #333;
    }

   .barcode_container {
            /* QR code moved up by adjusting margin-top */
            position: relative;
            margin: 3px auto; /* Reduced margin-top (from 10px) to move it up */
            width: 55px;
            height: 55px;
            padding: 2px;
            background: #fff;
            border: 1px solid #ccc;
            text-align: center;
        }

    .signature_container {
        position: absolute;
        bottom: 45px;
        right: 10px;
        text-align: center;
        width: 40%;
    }
    .signature_container img {
        width: 100%;
        height: 15px; /* Placeholder for signature line */
        border-bottom: 1px solid #000;
    }
    .signature_container p {
        font-size: 7px;
        margin-top: 1px;
        font-weight: bold;
        color: #555;
    }

    .card_front .footer_bar {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        height: 30px;
        background: #003366; /* Navy Blue */
        text-align: center;
        padding-top: 5px;
    }
    .card_front .footer_bar img {
        width: 60%;
        margin: 0 auto;
    }

    /* --- Back Card Layout --- */
    .card_back .top_bar {
        background-color: #003366; /* Navy Blue */
        color: white;
        text-align: center;
        padding: 5px 0;
        font-size: 10px;
        font-weight: bold;
    }

    .card_back .address_block {
        padding: 10px;
        text-align: center;
    }
    .card_back .address_block h3 {
        font-size: 9px;
        margin: 5px 0 2px 0;
        border-bottom: 1px solid #FFCC00; /* Gold Accent Line */
        padding-bottom: 2px;
        color: #003366; /* Navy Blue */
        font-weight: bold;
    }
    .card_back .address_block p {
        font-size: 7.5px;
        text-align: center;
        margin: 1px 0;
        line-height: 1.2;
    }

    .card_back .info_table {
        width: 90%;
        margin: 5px auto;
        border-collapse: collapse;
    }
    .card_back .info_table tr td {
        font-size: 8px;
        padding: 1px 0;
        text-align: center;
    }
    .card_back .info_table tr td:first-child {
        font-weight: bold;
        color: #003366;
    }
    .card_back .info_table tr td:last-child {
        color: #FFCC00;
        font-weight: bold;
    }

    .card_back .lost_info {
        position: absolute;
        bottom: 40px;
        left: 5%;
        width: 90%;
        text-align: center;
        padding: 5px 0;
        border: 1px dashed #FFCC00;
    }
    .card_back .lost_info h6 {
        font-size: 8px;
        font-weight: bold;
        color: #003366;
        text-transform: uppercase;
        margin-bottom: 2px;
    }
    .card_back .lost_info p {
        font-size: 6.5px;
        line-height: 1.1;
    }

    .card_back .footer_bar {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        height: 30px;
        background: #003366; /* Navy Blue */
        text-align: center;
        padding-top: 5px;
    }
    .card_back .footer_bar img {
        width: 60%;
        margin: 0 auto;
    }
</style>

            <div class="card_container card_front">
                <div class="header" style="text-align: center;">
                    <img src="' . $base64Logo . '" alt="Logo" style="height:45px;width:45px;"><span style="">' . $uni_name_formatted . '</span>
                </div>

                <div class="photo_area">
                    <img src="' . $base64Image2 . '" alt="Student Photo" />
                </div>

                <div class="content">
                    <div class="name_block">
                        ' . $card_data[0]->student_name . '
                    </div>
                    <div class="faculty_block">
                        ' . $card_data[0]->faculty . '
                    </div>

                    <table class="detail_table">
                        <tr>
                            <td>CMS ID:</td>
                            <td>' . $card_data[0]->student_id . '</td>
                        </tr>
                        <tr>
                            <td>CNIC:</td>
                            <td>' . $cnic . '</td>
                        </tr>
                        <tr>
                            <td>PROGRAM:</td>
                            <td>' . $card_data[0]->program_short_name . '</td>
                        </tr>
                        <tr>
                            <td>FATHER NAME:</td>
                            <td>' . $card_data[0]->father_name . '</td>
                        </tr>
                        <tr>
                            <td>CELL NO:</td>
                            <td>' . $card_data[0]->student_cell_no . '</td>
                        </tr>
                        <tr>
                            <td>VALIDITY:</td>
                            <td>' . date('M Y', strtotime($card_data[0]->program_start_date)) . ' - ' . date('M Y', strtotime($card_data[0]->program_end_date)) . '</td>
                        </tr>
                    </table>



                    <div class="signature_container">
                    ________
                        <p>Student Signature</p>
                    </div>

                </div>

                <div class="footer_bar">
                </div>
            </div>

            <div class="card_container card_back">
                <div class="top_bar">
                    ID CARD - TERMS & CONDITIONS
                </div>

                <div class="address_block">
                    <table class="info_table">
                        <tr>
                            <td>BLOOD GROUP:</td>
                            <td>' . $card_data[0]->blood_group . '</td>
                        </tr>
                        <tr>
                            <td>HOSTEL STATUS:</td>
                            <td>' . $card_data[0]->hostel_status_base . '</td>
                        </tr>
                        <tr>
                            <td>TRANSPORT:</td>
                            <td>' . $card_data[0]->transport_status_base . '</td>
                        </tr>
                    </table>

                    <h3>PERMANENT ADDRESS</h3>
                    <p>' . $card_data[0]->permanent_address . '</p>

                    <div class="address_block" style="padding: 5px 0; margin-top: 15px;">
                    _________
                        <h3 style="border-bottom: none; font-size: 9px; color: #333;">REGISTRAR</h3>
                    </div>

                      <div class="barcode_container" style="margin-bottom: 30px;">
    <img src="data:image/png;base64,' . $qrcodeBase64 . '" alt="QR Code" style="width: 100%; height: auto;">
</div>
                </div>


                <div class="lost_info">
                    <h6>In Case of Lost & Found</h6>
                    <p>This card is the property of  ' . $uni_name . '  and is non-transferable.
                        If found, please return it immediately to the University Administration Office.</p>
                    <p>' . $uni_address . '</p>
                </div>

                <div class="footer_bar">
                </div>
            </div>';
            // MODIFIED HTML END


        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadHTML($html);

        // Custom paper size for a standard CR80 ID card
        $pdf->setPaper([0, 0, 2.125 * 72, 3.4256 * 72], 'portrait');
        // 72 points per inch, so 2.125in x 3.4256in

        return $pdf->stream($card_data[0]->student_id . '.pdf');


    }

    // public function stdCardPostPrint(Request $request)
    // {
    //     $input = $request->id;
    //     //dd($input);

    //     $data = DB::select("select project_id,faculty_id,program_id
    //     from students_enrollment_report where student_id='" . $request->id . "' ");

    //     $data = fetchLowercaseResults($data);


    //     //$student_id = $request->id;
    //     $student_id = $request->id;
    //     $project_id = $data[0]->project_id;
    //     $faculty_id = $data[0]->faculty_id;
    //     $program_id = $data[0]->program_id;

    //     //        $student_id = '3215-2024';
    //     //        $project_id = '1';
    //     //        $faculty_id = '2';
    //     //        $program_id = '26';

    //             //

    //             $card_data = DB::select("
    //                 SELECT
    //                     se.rfid,
    //                     se.card_issued_status,
    //                     se.card_dup_status,
    //                     se.STUDENT_ID,
    //                     se.REG_NO,
    //                     UPPER(se.STUDENT_NAME) AS STUDENT_NAME,
    //                     UPPER(se.FATHER_NAME) AS FATHER_NAME,
    //                     UPPER(p.PROJECT) AS PROJECT,
    //                     p.ADDRESS,
    //                     pg.PROGRAM_SHORT_NAME,
    //                     f.FACULTY,
    //                     mcc.YEAR,
    //                     UPPER(IFNULL(se.HOSTEL_STATUS, 'In Active')) AS HOSTEL_STATUS_BASE, -- Renamed to avoid conflict
    //                     UPPER(IFNULL(se.TRANSPORT_STATUS, 'In Active')) AS TRANSPORT_STATUS_BASE, -- Renamed to avoid conflict

    //                     -- SUBSTR() is replaced by SUBSTRING()
    //                     SUBSTRING(STUDENT_NIC, 1, 1) AS N1,
    //                     SUBSTRING(REPLACE(STUDENT_NIC, '-', ''), 2, 1) AS N2,
    //                     SUBSTRING(REPLACE(STUDENT_NIC, '-', ''), 3, 1) AS N3,
    //                     SUBSTRING(REPLACE(STUDENT_NIC, '-', ''), 4, 1) AS N4,
    //                     SUBSTRING(REPLACE(STUDENT_NIC, '-', ''), 5, 1) AS N5,
    //                     '-' AS N6,
    //                     SUBSTRING(REPLACE(STUDENT_NIC, '-', ''), 6, 1) AS N7,
    //                     SUBSTRING(REPLACE(STUDENT_NIC, '-', ''), 7, 1) AS N8,
    //                     SUBSTRING(REPLACE(STUDENT_NIC, '-', ''), 8, 1) AS N9,
    //                     SUBSTRING(REPLACE(STUDENT_NIC, '-', ''), 9, 1) AS N10,
    //                     SUBSTRING(REPLACE(STUDENT_NIC, '-', ''), 10, 1) AS N11,
    //                     SUBSTRING(REPLACE(STUDENT_NIC, '-', ''), 11, 1) AS N12,
    //                     SUBSTRING(REPLACE(STUDENT_NIC, '-', ''), 12, 1) AS N13,
    //                     SUBSTRING(REPLACE(STUDENT_NIC, '-', ''), 13, 1) AS N14,
    //                     SUBSTRING(REPLACE(STUDENT_NIC, '-', ''), 14, 1) AS N15,
    //                     se.STUDENT_CELL_NO,
    //                     IFNULL(bg.BLOOD_GROUP, '------') AS BLOOD_GROUP, -- NVL() replaced by IFNULL()
    //                     se.DOB,
    //                     se.PERMANENT_ADDRESS,
    //                     mcc.BATCH_ENROLLMENT_DATE AS PROGRAM_START_DATE,

    //                     -- Oracle date math replaced by DATE_ADD()
    //                     DATE_ADD(mcc.BATCH_ENROLLMENT_DATE, INTERVAL pg.DURATION_IN_YEARS YEAR) AS PROGRAM_END_DATE,

    //                     se.ADMISSION_DATE,

    //                     -- || replaced by CONCAT()
    //                     CONCAT(se.STUDENT_ID, (
    //                         SELECT class_code FROM main_class_codes WHERE class_code_id = se.class_code_id
    //                     )) AS BAR_CODE,

    //                     -- || and NVL() replaced by CONCAT() and IFNULL()
    //                     CASE
    //                         WHEN p.PROJECT_ID = 1 THEN CONCAT('HOSTEL STATUS: ', UPPER(IFNULL(se.HOSTEL_STATUS, '-----')))
    //                         ELSE NULL
    //                     END AS HOSTEL_STATUS,

    //                     -- || and NVL() replaced by CONCAT() and IFNULL()
    //                     CASE
    //                         WHEN p.PROJECT_ID = 1 THEN CONCAT('TRANSPORT STATUS: ', UPPER(IFNULL(se.TRANSPORT_STATUS, '-----')))
    //                         ELSE NULL
    //                     END AS TRANSPORT_STATUS,

    //                     se.GENDER
    //                 FROM students_enrollment se
    //                 JOIN main_class_codes mcc ON mcc.CLASS_CODE_ID = se.CLASS_CODE_ID
    //                 JOIN programs pg ON pg.PROGRAM_ID = mcc.PROGRAM_ID
    //                 JOIN faculties f ON pg.FACULTY_ID = f.FACULTY_ID
    //                 JOIN projects p ON mcc.PROJECT_ID = p.PROJECT_ID
    //                 LEFT JOIN blood_groups bg ON se.BLOOD_GROUP_ID = bg.BLOOD_GROUP_ID
    //                 LEFT JOIN students_pictures sp ON sp.STUDENT_ID = se.STUDENT_ID
    //                 WHERE se.STATUS = 'Active'
    //                     -- Use secure parameter binding (?) for variables
    //                     AND (se.STUDENT_ID = ? OR ? IS NULL)
    //                     AND (p.PROJECT_ID = ? OR ? IS NULL)
    //                     AND (f.FACULTY_ID = ? OR ? IS NULL)
    //                     AND (pg.PROGRAM_ID = ? OR ? IS NULL)
    //                 ",
    //                 [
    //                     $student_id, $student_id,
    //                     $project_id, $project_id,
    //                     $faculty_id, $faculty_id,
    //                     $program_id, $program_id
    //                 ]
    //             );
    //             $card_data = fetchLowercaseResults($card_data);


    //                     $image_blob = DB::table('students_pictures')
    //                         ->where('student_id', $student_id)
    //                         ->first();
    //             $image_blob = fetchLowercaseResults($image_blob);

    //                 if (isset($image_blob)) {

    //                     $std_pic = $image_blob->pic;
    //                 } else {

    //                     $std_pic = "";
    //                 }

    //                 //dd($image_blob->pic);


    //                 $style = array(
    //                     'border' => 0,
    //                     'vpadding' => 0,
    //                     'hpadding' => 0,
    //                     'fgcolor' => array(0, 0, 0),
    //                     'bgcolor' => false, //array(255,255,255)
    //                     'module_width' => 0.5, // width of a single module in points
    //                     'module_height' => 0.5 // height of a single module in points
    //                 );
    //                 //$code = 'Enrollment No :' . $data[0]->enrollment_no . '- Student Name :' . $data[0]->student_name . '- Father Name :' . $data[0]->father_name . '- DOB :' . $data[0]->dob . '- Last Exam :' . $data[0]->last_exam . '- Program :' . $data[0]->program;
    //                 //    $code = url('/verification/data/'. $data_code[0]->url );
    //                 //$code = url('/verification/data/' . encrypt($card_data[0]->reg_no));
    //                 //dd($code);
    //                 $qrcode = PDF::write2DBarcode('$code', 'QRCODE,Q', 10, 22, 35, 35, $style, 'N');

    //                 $html = 'aa';
    //                 $imagePath = public_path('/student_card/front_std_card.jpg'); // Is path par image upload karein
    //                 $imagePathback = public_path('/student_card/back_std_card.jpg'); // Is path par image upload karein


    //                     $studentIdEncrypted = encrypt($student_id);

    //                     $qrCodeSvg = QrCode::format('svg')
    //                         ->size(200)
    //                         ->margin(0)
    //                         ->generate(url('/card/verification/data/' . $studentIdEncrypted));

    //                     $qrcodeBase64 = base64_encode($qrCodeSvg);



    //                 // Fetching student's picture
    //                 $image_blob = DB::table('students_pictures')->where('student_id', $student_id)->first();
    //                 $image_blob = fetchLowercaseResults($image_blob);

    //                 if ($image_blob) {
    //                     // If image is found, convert it to base64
    //                     $imageData = base64_encode($image_blob->pic);
    //                     $base64Image2 = 'data:image/jpeg;base64,' . $imageData; // Ensure the image type is correct (JPEG, PNG, etc.)
    //                 } else {
    //                     // Provide a default image or handle error if no image is found
    //                     $base64Image2 = 'data:image/png;base64,' . base64_encode(file_get_contents('path/to/default-image.png'));
    //                 }


    //                 // Image ko base64 encode karein
    //                 $imageData = base64_encode(file_get_contents($imagePath));
    //                 $base64Image = 'data:image/png;base64,' . $imageData;

    //                 $imageDataback = base64_encode(file_get_contents($imagePathback));
    //                 $base64Imageback = 'data:image/png;base64,' . $imageDataback;

    //                 $cnic = $card_data[0]->n1 . $card_data[0]->n2 . $card_data[0]->n3 . $card_data[0]->n4 . $card_data[0]->n5 . $card_data[0]->n6 . $card_data[0]->n7 . $card_data[0]->n8 . $card_data[0]->n9 . $card_data[0]->n10 . $card_data[0]->n11 . $card_data[0]->n12 . $card_data[0]->n13 . $card_data[0]->n14 . $card_data[0]->n15;
    //                 // HTML content for ID card with custom size

    //                 $bgImg = "http://localhost/public/student_card/bgcard.png";

    //                 $html = '<style>
    //                 * {
    //                     margin: 0;
    //                     padding: 0;
    //                 }

    //                 body {
    //                     margin-top: 0px;
    //                 }

    //                 .card {
    //                     height: 3.34in;
    //                     overflow: hidden;
    //                     /* Change from hidden to visible */
    //                     position: relative;
    //                     top: 3.5px;
    //                 }

    //                 .card::before {
    //                     content: "";
    //                     position: absolute;
    //                     width: 100%;
    //                     height: 500px;
    //                     background-color: #000;
    //                     z-index: 0;
    //                     top: 55px;
    //                     background-image: url("' . $bgImg . '");
    //                     background-repeat: no-repeat;
    //                     background-size: cover;
    //                 }

    //                 .card .top:before {
    //                     content: "";
    //                     position: absolute;
    //                     width: 140px;
    //                     height: 50px;
    //                     background: #018341;
    //                     left: -30px;
    //                     transform: rotate(25deg);
    //                     top: 26px;
    //                 }

    //                 .card .top:after {
    //                     content: "";
    //                     position: absolute;
    //                     width: 140px;
    //                     height: 50px;
    //                     background: #018341;
    //                     right: -20px;
    //                     transform: rotate(-25deg);
    //                     top: 30px;
    //                 }

    //                 .card .avtar {
    //                     width: 60px;
    //                     height: 60px;
    //                     background: #000;
    //                     position: absolute;
    //                     left: 0;
    //                     right: 0;
    //                     display: block;
    //                     margin: 0 auto;
    //                     border-radius: 50%;
    //                     top: 40px;
    //                     z-index: 5;
    //                 }

    //                 .drop {
    //                     display: none !important;
    //                     position: absolute;
    //                     padding: 0;
    //                     background-color: #fff;
    //                     margin: 0 auto;
    //                     width: 85px;
    //                     height: 75px;
    //                     border-radius: 0% 100% 100% 100%;
    //                     -webkit-transform: rotate(45deg);
    //                     left: -4px;
    //                     right: 0;
    //                     display: block;
    //                     margin: 0 auto;
    //                     top: 45px;
    //                     z-index: 1;
    //                 }

    //                 .card .content {
    //                     margin-top: 83px;
    //                     z-index: 2;
    //                     position: relative;
    //                 }

    //                 .card .content .name {
    //                     background: #018341;
    //                     text-align: center;
    //                     color: #fff;
    //                     padding: 5px;
    //                     font-weight: 600;
    //                     z-index: 2;
    //                 }

    //                 .card .content .name {
    //                     font-size: 12px;
    //                 }

    //                 .card .content .faculty_name {
    //                     background: #7ed957;
    //                     text-align: center;
    //                     color: #000;
    //                     padding: 5px;
    //                     font-weight: 600;
    //                     z-index: 2;
    //                 }

    //                 .card .content .faculty_name h6 {
    //                     font-size: 9px;
    //                 }

    //                 .card .footer {
    //                     background-color: #fff;
    //                     padding: 3px;
    //                     border-top: 2px solid #018341;
    //                     text-align: center;
    //                     position: absolute;
    //                     bottom: 1px;
    //                     left: 0px;
    //                     right: 0;
    //                     z-index: 999;
    //                 }

    //                 .card .footer img {
    //                     width: 55%;
    //                     z-index: 5;
    //                     position: relative;
    //                     margin: 0px auto 0 auto;
    //                 }

    //                 .detail_table {
    //                     margin: 4px 0px 0 8px;
    //                 }

    //                 .detail_table tr td {
    //                     font-size: 9px;
    //                     padding-bottom: 2px;
    //                     font-family: Roboto;
    //                 }

    //                 .detail_table tr td:nth-child(2) {
    //                     padding-left: 8px;
    //                 }

    //                 .card_bg {
    //                     background: #fff;
    //                     height: 850px;
    //                 }

    //                 .card_bg .top {
    //                     width: 204px;
    //                 }

    //                 .card_bg {
    //                     background-image: url("' . $bgImg . '");
    //                 }

    //                 .card_bg .footer {
    //                     border-top: 2px solid #018341;
    //                     margin-top: 10px;
    //                 }

    //                 .card_bg .footer img {
    //                     width: 55%;
    //                     z-index: 5;
    //                     position: relative;
    //                     padding: 5px 50px;
    //                     margin: 0 auto 0 auto;
    //                 }

    //                 .card_bg .content h3 {
    //                     text-align: center;
    //                     font-size:15px;
    //                     margin: 10px 0;
    //                 }

    //                 .card_bg .lost_det {
    //                     margin-top:35px ;
    //                 }

    //                 .card_bg .lost_det h3 {
    //                     text-align: center;
    //                     font-size:15px;
    //                     margin: 10px 0 5px 0;
    //                 }

    //                 .card_bg .lost_det h6 {
    //                     text-align: center;
    //                     font-size:10px;
    //                     text-transform: uppercase;
    //                     font-weight: 400;
    //                 }

    //                 .card_bg .lost_det p {
    //                     text-align: center;
    //                     font-size:9px;
    //                 }
    //                 /* Print styles */
    //                 /* @media print {

    //                     .card {

    //                         background-size: cover !important;
    //                         -webkit-print-color-adjust: exact !important;
    //                         print-color-adjust: exact !important;
    //                     }

    //                     .logo img,
    //                     .footer img {
    //                         width: 100%;
    //                         height: auto;
    //                     }

    //                     .avtar img {
    //                         visibility: visible;
    //                     }

    //                     .card {
    //                         width: 5in;
    //                         height: 5in;
    //                         overflow: hidden;
    //                     }

    //                     .card .content,
    //                     .top,
    //                     .footer {
    //                         color: #000;
    //                     }

    //                     .card .content .faculty_name {
    //                         background: #7ed957;
    //                     }
    //                 }*/
    //             </style>

    //         <div class="card" style="border-top: 3px solid #018341;">
    //                 <!-- Gradient boxes on the left -->
    //                 <div class="top" style="background-color: #fff; text-align: center;position: relative;padding-top: 10px;">
    //                     <div class="logo" style="z-index: 2">
    //                         <img src="http://localhost/public/student_card/Hamdard-University-Karachi.jpg" alt=""
    //                             style="width: 35px;z-index: 10;position: relative;margin-left: -3px;margin-top:-8px;">
    //                     </div>
    //                     <div class="drop"></div>

    //                     <div class="avtar">
    //                         <img src="' . $base64Image2 . '" height="75" width="75"  style=" -webkit-border-radius: 50%;border-radius:50px ;" />
    //                     </div>
    //                 </div>

    //                 <!-- Inner white rectangle -->
    //                 <div class="content">
    //                     <div class="name" style="background: #018341;">
    //                         <h4>' . $card_data[0]->student_name . '</h4>
    //                     </div>
    //                     <div class="faculty_name">
    //                         <h6>' . $card_data[0]->faculty . '</h6>
    //                     </div>
    //                 </div>


    //                 <table style="z-index: 9999;font-family: Roboto;postion:relative;"  class="detail_table">
    //                 <tr >
    //                 <td>SP ID:</td>
    //                 <td>' . $card_data[0]->student_id . '</td>
    //                 </tr>
    //                 <tr >
    //                 <td>CNIC:</td>
    //                 <td>' . $cnic . '</td>
    //                 </tr>
    //                 <tr >
    //                     <td>PROGRAM:</td>
    //                     <td>' . $card_data[0]->program_short_name . '</td>
    //                 </tr>
    //                 <tr >

    //                 <td>F.NAME:</td>
    //                     <td>' . $card_data[0]->father_name . '</td>
    //                 </tr>
    //             <tr >
    //                     <td>STD.CELL:</td>
    //                     <td>' . $card_data[0]->student_cell_no . '</td>
    //                 </tr>
    //                 <tr >
    //                     <td>TRANSPORT:</td>
    //                     <td>' . $card_data[0]->transport_status . '</td>
    //                 </tr>
    //                 <tr >
    //                     <td>HOSTEL:</td>
    //                     <td>' . $card_data[0]->hostel_status . '</td>
    //                 </tr>
    //                 <tr >
    //                     <td>E.ROLL:</td>
    //                     <td>' . $card_data[0]->reg_no . '</td>
    //                 </tr>


    // <div style="position: absolute; top: 225px; left: 135px;"> <img src="data:image/png;base64,' . $qrcodeBase64 . '" alt="QR Code" style="width: 65px; height: 65px;"> </div>
    //                 </table>



    //                 <!-- Gradient boxes on the right -->
    //                 <div class="footer">
    //                     <img src="http://localhost/public/student_card/logo.png" />
    //                 </div>
    //             </div>



    //             <div class="card_bg">
    //                 <img src="http://localhost/public/student_card/3.png" class="top"/>
    //                 <div class="content">
    //                     <p style="font-size: 10px;text-align:center;width:95%;margin: 0 auto -5 auto;"><span style="font-weight: 700">BLOOD GR :</span>' . $card_data[0]->blood_group . '</p>
    //                     <h3 style="font-size: 10px;">ADDRESS</h3>
    //                     <p style="font-size: 10px;text-align:center;width:95%;margin: -5 auto 0 auto;">' . $card_data[0]->permanent_address . '</p>
    //                 </div>

    //                 <div class="lost_det">
    //                             <img class="reg_sign" style="width:140px;position:absolute;left:40px;bottom:110px;" src="http://localhost/public/student_card/registrar_sign.png" />

    //                     <h3>Registrar</h3>
    //                     <h6>In Case of Lost & Found</h6>
    //                     <p>Hamdard University, Madinat al-Hikmah,</p>
    //                     <p>Hakim Mohammed Said Road,</p>
    //                     <p>Muhammad Bin Qasim Avenue, Karachi</p>
    //                 </div>


    //                 <div class="footer">
    //                     <img src="http://localhost/public/student_card/logo.png" />
    //                 </div>
    //             </div>';


    //                 $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadHTML($html);

    //                 // Custom paper size set karein
    //                 $pdf->setPaper([0, 0, 2.125 * 72, 3.4256 * 72], 'portrait');
    //                 //$pdf->setPaper([0, 0, 220, 330], 'portrait'); // Aapke custom size ke hisaab se

    //                 //        $data = [
    //                 //            'pcv' =>$card_data
    //                 //
    //                 //        ];

    //                 //$pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('student_center.student_id_card.id_card_pdf', $data)->setPaper([30, -30, 220, 301]);


    //           return $pdf->stream($card_data[0]->student_id . '.pdf');


    //     // PDF stream karein
    //     //return $pdf->stream('school-id-card.pdf');


    // }

    public function stdCardVerificationDataUrl(Request $request)
    {

        $enrollment_no = decrypt($request->enrollment_no);

        //    $data=DB::select("select * from student_verification_data where url='$enrollment_no' order by enrollment_no ");
        //$data = DB::select("select * from students_enrollment_report where student_id='1419-2024' order by student_id ");
        $data = DB::select("select
        a.*,
        (select nvl(sum(dr),0)-nvl(sum(cr),0) from student_ledger where student_id=a.student_id) as balance,
        (select nvl(sum(dr),0)-nvl(sum(cr),0) from student_hostel_ledger where student_id=a.student_id) as hostel,
        (select nvl(sum(dr),0)-nvl(sum(cr),0) from student_transport_ledger where student_id=a.student_id) as transport
        from students_enrollment_report a where student_id='$enrollment_no' ");
        //dd($data);
        return view('student_center.student_id_card.verification_student_card')->with(['data' => $data]);
    }

    //     public function stdCardRFIDPost(Request $request)
    //     {

    //         $input = $request->all();
    //         $userprofile = session()->get('userinfo');
    //         $emp_id = $userprofile->emp_id;
    //         //dd($input['duplicat_card_status']);
    //         $input['search_std_id'];
    //         //$id='3080-2022';
    //       $student_data = DB::table('students_enrollment')
    //     ->where('student_id', $input['search_std_id'])
    //     ->update([
    //         'rfid' => $input['rfid_num'],
    //         'card_issued_status' => $input['issued_status'],
    //         'card_dup_status' => $input['duplicat_card_status']
    //     ]);
    //         // Keep the same query you provided but remove the 'order by' part as we will handle it with pagination.
    //         $data = DB::select("select project_id,faculty_id,program_id
    //         from students_enrollment_report where student_id='" . $input['search_std_id'] . "' ");
    // $data = fetchLowercaseResults($data);

    //         //dd($data);
    //         //$student_id = $request->id;

    //         $student_id =  $input['search_std_id'];
    //         $project_id = $data[0]->project_id;
    //         $faculty_id = $data[0]->faculty_id;
    //         $program_id = $data[0]->program_id;

    //         //        $student_id = '3215-2024';
    //         //        $project_id = '1';
    //         //        $faculty_id = '2';
    //         //        $program_id = '26';

    //       $student = DB::table('students_enrollment_report as a')
    //     ->select(
    //         'a.student_name as card_title',
    //         'a.student_id',
    //         'a.father_name as card_text',
    //         'a.status',
    //         // Corrected for MySQL: Replaced '||' with CONCAT()
    //         DB::raw("CONCAT((
    //             SELECT project FROM projects WHERE project_id = a.project_id
    //         ), ' (', a.class_code, ')') AS card_subtext"),
    //         DB::raw(
    //             "CASE WHEN a.status <> 'Active' THEN 'red' ELSE 'black' END AS the_color"
    //         )
    //     )
    //     // The binding for whereRaw must be passed as an array
    //     ->whereRaw("INSTR(UPPER(a.student_id), UPPER(?)) > 0", [$student_id])
    //     ->first();
    //         dd($student);

    //     //     $card_data = DB::select("
    //     //     SELECT
    //     //         --se.PIC,
    //     //         se.rfid,
    //     //         se.card_issued_status,
    //     //         se.card_dup_status,
    //     //        se.STUDENT_ID,
    //     //        se.REG_NO,
    //     //        UPPER(se.STUDENT_NAME) AS STUDENT_NAME,
    //     //        UPPER(se.FATHER_NAME) AS FATHER_NAME,
    //     //        UPPER(p.PROJECT) AS PROJECT,
    //     //        p.ADDRESS,
    //     //        pg.PROGRAM_SHORT_NAME,
    //     //        f.FACULTY,
    //     //        mcc.YEAR,
    //     //        UPPER(NVL(se.HOSTEL_STATUS, 'In Active')) AS HOSTEL_STATUS,
    //     //        UPPER(NVL(se.TRANSPORT_STATUS, 'In Active')) AS TRANSPORT_STATUS,
    //     //        SUBSTR(STUDENT_NIC, 1, 1) AS N1,
    //     //        SUBSTR(REPLACE(STUDENT_NIC, '-', ''), 2, 1) AS N2,
    //     //        SUBSTR(REPLACE(STUDENT_NIC, '-', ''), 3, 1) AS N3,
    //     //        SUBSTR(REPLACE(STUDENT_NIC, '-', ''), 4, 1) AS N4,
    //     //        SUBSTR(REPLACE(STUDENT_NIC, '-', ''), 5, 1) AS N5,
    //     //        '-' AS N6,
    //     //        SUBSTR(REPLACE(STUDENT_NIC, '-', ''), 6, 1) AS N7,
    //     //        SUBSTR(REPLACE(STUDENT_NIC, '-', ''), 7, 1) AS N8,
    //     //        SUBSTR(REPLACE(STUDENT_NIC, '-', ''), 8, 1) AS N9,
    //     //        SUBSTR(REPLACE(STUDENT_NIC, '-', ''), 9, 1) AS N10,
    //     //        SUBSTR(REPLACE(STUDENT_NIC, '-', ''), 10, 1) AS N11,
    //     //        SUBSTR(REPLACE(STUDENT_NIC, '-', ''), 11, 1) AS N12,
    //     //        SUBSTR(REPLACE(STUDENT_NIC, '-', ''), 12, 1) AS N13,
    //     //        '-' AS N14,
    //     //        SUBSTR(REPLACE(STUDENT_NIC, '-', ''), 13, 1) AS N15,
    //     //        se.STUDENT_CELL_NO,
    //     //        NVL(bg.BLOOD_GROUP, '------') AS BLOOD_GROUP,
    //     //        se.DOB,
    //     //        se.PERMANENT_ADDRESS,
    //     //        mcc.BATCH_ENROLLMENT_DATE AS PROGRAM_START_DATE,
    //     //        mcc.BATCH_ENROLLMENT_DATE + (pg.DURATION_IN_YEARS * 365) AS PROGRAM_END_DATE,
    //     //        se.ADMISSION_DATE,
    //     //        se.STUDENT_ID || (SELECT class_code
    //     //                          FROM main_class_codes
    //     //                          WHERE class_code_id = se.class_code_id) AS BAR_CODE,
    //     //        CASE
    //     //            WHEN p.PROJECT_ID = 1 THEN 'HOSTEL STATUS: ' || UPPER(NVL(se.HOSTEL_STATUS, '-----'))
    //     //            ELSE NULL
    //     //        END AS HOSTEL_STATUS,
    //     //        CASE
    //     //            WHEN p.PROJECT_ID = 1 THEN 'TRANSPORT STATUS: ' || UPPER(NVL(se.TRANSPORT_STATUS, '-----'))
    //     //            ELSE NULL
    //     //        END AS TRANSPORT_STATUS,
    //     //        se.GENDER
    //     // FROM students_enrollment se
    //     // JOIN main_class_codes mcc ON mcc.CLASS_CODE_ID = se.CLASS_CODE_ID
    //     // JOIN programs pg ON pg.PROGRAM_ID = mcc.PROGRAM_ID
    //     // JOIN faculties f ON pg.FACULTY_ID = f.FACULTY_ID
    //     // JOIN projects p ON mcc.PROJECT_ID = p.PROJECT_ID
    //     // LEFT JOIN blood_groups bg ON se.BLOOD_GROUP_ID = bg.BLOOD_GROUP_ID
    //     // JOIN students_pictures sp ON sp.STUDENT_ID = se.STUDENT_ID
    //     // WHERE se.STATUS = 'Active'
    //     //   AND (se.STUDENT_ID = '$student_id' OR '$student_id' IS NULL)
    //     //   AND (p.PROJECT_ID = '$project_id' OR '$project_id' IS NULL)
    //     //   AND (f.FACULTY_ID = '$faculty_id' OR '$faculty_id' IS NULL)
    //     //   AND (pg.PROGRAM_ID = '$program_id' OR '$program_id' IS NULL)
    //     //     ");


    //     $card_data = DB::select("
    //     SELECT
    //         se.rfid,
    //         se.card_issued_status,
    //         se.card_dup_status,
    //         se.STUDENT_ID,
    //         se.REG_NO,
    //         UPPER(se.STUDENT_NAME) AS STUDENT_NAME,
    //         UPPER(se.FATHER_NAME) AS FATHER_NAME,
    //         UPPER(p.PROJECT) AS PROJECT,
    //         p.ADDRESS,
    //         pg.PROGRAM_SHORT_NAME,
    //         f.FACULTY,
    //         mcc.YEAR,
    //         UPPER(IFNULL(se.HOSTEL_STATUS, 'In Active')) AS HOSTEL_STATUS_BASE, -- Renamed to avoid conflict
    //         UPPER(IFNULL(se.TRANSPORT_STATUS, 'In Active')) AS TRANSPORT_STATUS_BASE, -- Renamed to avoid conflict

    //         -- SUBSTR() is replaced by SUBSTRING()
    //         SUBSTRING(STUDENT_NIC, 1, 1) AS N1,
    //         SUBSTRING(REPLACE(STUDENT_NIC, '-', ''), 2, 1) AS N2,
    //         SUBSTRING(REPLACE(STUDENT_NIC, '-', ''), 3, 1) AS N3,
    //         SUBSTRING(REPLACE(STUDENT_NIC, '-', ''), 4, 1) AS N4,
    //         SUBSTRING(REPLACE(STUDENT_NIC, '-', ''), 5, 1) AS N5,
    //         '-' AS N6,
    //         SUBSTRING(REPLACE(STUDENT_NIC, '-', ''), 6, 1) AS N7,
    //         SUBSTRING(REPLACE(STUDENT_NIC, '-', ''), 7, 1) AS N8,
    //         SUBSTRING(REPLACE(STUDENT_NIC, '-', ''), 8, 1) AS N9,
    //         SUBSTRING(REPLACE(STUDENT_NIC, '-', ''), 9, 1) AS N10,
    //         SUBSTRING(REPLACE(STUDENT_NIC, '-', ''), 10, 1) AS N11,
    //         SUBSTRING(REPLACE(STUDENT_NIC, '-', ''), 11, 1) AS N12,
    //         SUBSTRING(REPLACE(STUDENT_NIC, '-', ''), 12, 1) AS N13,
    //         SUBSTRING(REPLACE(STUDENT_NIC, '-', ''), 13, 1) AS N14,
    //         SUBSTRING(REPLACE(STUDENT_NIC, '-', ''), 14, 1) AS N15,
    //         se.STUDENT_CELL_NO,
    //         IFNULL(bg.BLOOD_GROUP, '------') AS BLOOD_GROUP, -- NVL() replaced by IFNULL()
    //         se.DOB,
    //         se.PERMANENT_ADDRESS,
    //         mcc.BATCH_ENROLLMENT_DATE AS PROGRAM_START_DATE,

    //         -- Oracle date math replaced by DATE_ADD()
    //         DATE_ADD(mcc.BATCH_ENROLLMENT_DATE, INTERVAL pg.DURATION_IN_YEARS YEAR) AS PROGRAM_END_DATE,

    //         se.ADMISSION_DATE,

    //         -- || replaced by CONCAT()
    //         CONCAT(se.STUDENT_ID, (
    //             SELECT class_code FROM main_class_codes WHERE class_code_id = se.class_code_id
    //         )) AS BAR_CODE,

    //         -- || and NVL() replaced by CONCAT() and IFNULL()
    //         CASE
    //             WHEN p.PROJECT_ID = 1 THEN CONCAT('HOSTEL STATUS: ', UPPER(IFNULL(se.HOSTEL_STATUS, '-----')))
    //             ELSE NULL
    //         END AS HOSTEL_STATUS,

    //         -- || and NVL() replaced by CONCAT() and IFNULL()
    //         CASE
    //             WHEN p.PROJECT_ID = 1 THEN CONCAT('TRANSPORT STATUS: ', UPPER(IFNULL(se.TRANSPORT_STATUS, '-----')))
    //             ELSE NULL
    //         END AS TRANSPORT_STATUS,

    //         se.GENDER
    //     FROM students_enrollment se
    //     JOIN main_class_codes mcc ON mcc.CLASS_CODE_ID = se.CLASS_CODE_ID
    //     JOIN programs pg ON pg.PROGRAM_ID = mcc.PROGRAM_ID
    //     JOIN faculties f ON pg.FACULTY_ID = f.FACULTY_ID
    //     JOIN projects p ON mcc.PROJECT_ID = p.PROJECT_ID
    //     LEFT JOIN blood_groups bg ON se.BLOOD_GROUP_ID = bg.BLOOD_GROUP_ID
    //     LEFT JOIN students_pictures sp ON sp.STUDENT_ID = se.STUDENT_ID
    //     WHERE se.STATUS = 'Active'
    //         -- Use secure parameter binding (?) for variables
    //         AND (se.STUDENT_ID = ? OR ? IS NULL)
    //         AND (p.PROJECT_ID = ? OR ? IS NULL)
    //         AND (f.FACULTY_ID = ? OR ? IS NULL)
    //         AND (pg.PROGRAM_ID = ? OR ? IS NULL)
    //     ",
    //     [
    //         $student_id, $student_id,
    //         $project_id, $project_id,
    //         $faculty_id, $faculty_id,
    //         $program_id, $program_id
    //     ]
    // );

    //         // Return the view with the paginated data
    //         return view('student_center.profile.ajax_response_card')->with(['student' => $student, 'card_data' => $card_data[0], 'message' => 'RFID Card Issue Status Duplicate Card Status Has been updated!']);
    //         //        return view('student_center.profile.ajax_response_card')->with(['message'=> 'RFID Card Issue Status, Duplicat Card Status Has been updated !']);

    //     }


    public function stdCardRFIDPost(Request $request)
    {
        // dd($request->all());
        $input = $request->all();
        $userprofile = session()->get('userinfo');
        $emp_id = $userprofile->emp_id;

        DB::beginTransaction();

        try {
            // ✅ Step 1: Update RFID and card status in students_enrollment
            DB::table('students_enrollment')
                ->where('student_id', $input['search_std_id'])
                ->update([
                    'rfid'               => $input['rfid_num'],
                    'card_issued_status' => $input['issued_status'],
                    'card_dup_status'    => $input['duplicat_card_status'],
                ]);

            // ✅ Step 2: Get related project, faculty, and program IDs
            $data = DB::select("
            SELECT project_id, faculty_id, program_id
            FROM students_enrollment_report
            WHERE student_id = ?
        ", [$input['search_std_id']]);

            $data = fetchLowercaseResults($data);
            // dd($data);
            if (empty($data)) {
                throw new \Exception("No student record found for ID: {$input['search_std_id']}");
            }

            $student_id = $input['search_std_id'];
            $project_id = $data[0]->project_id;
            $faculty_id = $data[0]->faculty_id;
            $program_id = $data[0]->program_id;

            // ✅ Step 3: Fetch student card summary info
            $student = DB::table('students_enrollment_report as a')
                ->select(
                    'a.student_name as card_title',
                    'a.student_id',
                    'a.father_name as card_text',
                    'a.status',
                    DB::raw("CONCAT((SELECT project FROM projects WHERE project_id = a.project_id), ' (', a.class_code, ')') AS card_subtext"),
                    DB::raw("CASE WHEN a.status <> 'Active' THEN 'red' ELSE 'black' END AS the_color")
                )
                ->whereRaw("INSTR(UPPER(a.student_id), UPPER(?)) > 0", [$student_id])
                ->first();
            $student = fetchLowercaseResults($student);

            if (!$student) {
                throw new \Exception("Student record not found for RFID update.");
            }

            // ✅ Step 4: Fetch full card data details
            $card_data = DB::select("
            SELECT
                se.rfid,
                se.card_issued_status,
                se.card_dup_status,
                se.STUDENT_ID,
                se.REG_NO,
                UPPER(se.STUDENT_NAME) AS STUDENT_NAME,
                UPPER(se.FATHER_NAME) AS FATHER_NAME,
                UPPER(p.PROJECT) AS PROJECT,
                p.ADDRESS,
                pg.PROGRAM_SHORT_NAME,
                f.FACULTY,
                mcc.YEAR,
                UPPER(IFNULL(se.HOSTEL_STATUS, 'In Active')) AS HOSTEL_STATUS_BASE,
                UPPER(IFNULL(se.TRANSPORT_STATUS, 'In Active')) AS TRANSPORT_STATUS_BASE,
                SUBSTRING(STUDENT_NIC, 1, 1) AS N1,
                SUBSTRING(REPLACE(STUDENT_NIC, '-', ''), 2, 1) AS N2,
                SUBSTRING(REPLACE(STUDENT_NIC, '-', ''), 3, 1) AS N3,
                SUBSTRING(REPLACE(STUDENT_NIC, '-', ''), 4, 1) AS N4,
                SUBSTRING(REPLACE(STUDENT_NIC, '-', ''), 5, 1) AS N5,
                '-' AS N6,
                SUBSTRING(REPLACE(STUDENT_NIC, '-', ''), 6, 1) AS N7,
                SUBSTRING(REPLACE(STUDENT_NIC, '-', ''), 7, 1) AS N8,
                SUBSTRING(REPLACE(STUDENT_NIC, '-', ''), 8, 1) AS N9,
                SUBSTRING(REPLACE(STUDENT_NIC, '-', ''), 9, 1) AS N10,
                SUBSTRING(REPLACE(STUDENT_NIC, '-', ''), 10, 1) AS N11,
                SUBSTRING(REPLACE(STUDENT_NIC, '-', ''), 11, 1) AS N12,
                SUBSTRING(REPLACE(STUDENT_NIC, '-', ''), 12, 1) AS N13,
                SUBSTRING(REPLACE(STUDENT_NIC, '-', ''), 13, 1) AS N14,
                SUBSTRING(REPLACE(STUDENT_NIC, '-', ''), 14, 1) AS N15,
                se.STUDENT_CELL_NO,
                IFNULL(bg.BLOOD_GROUP, '------') AS BLOOD_GROUP,
                se.DOB,
                se.PERMANENT_ADDRESS,
                mcc.BATCH_ENROLLMENT_DATE AS PROGRAM_START_DATE,
                DATE_ADD(mcc.BATCH_ENROLLMENT_DATE, INTERVAL pg.DURATION_IN_YEARS YEAR) AS PROGRAM_END_DATE,
                se.ADMISSION_DATE,
                CONCAT(se.STUDENT_ID, (SELECT class_code FROM main_class_codes WHERE class_code_id = se.class_code_id)) AS BAR_CODE,
                CASE
                    WHEN p.PROJECT_ID = 1 THEN CONCAT('HOSTEL STATUS: ', UPPER(IFNULL(se.HOSTEL_STATUS, '-----')))
                    ELSE NULL
                END AS HOSTEL_STATUS,
                CASE
                    WHEN p.PROJECT_ID = 1 THEN CONCAT('TRANSPORT STATUS: ', UPPER(IFNULL(se.TRANSPORT_STATUS, '-----')))
                    ELSE NULL
                END AS TRANSPORT_STATUS,
                se.GENDER
            FROM students_enrollment se
            JOIN main_class_codes mcc ON mcc.CLASS_CODE_ID = se.CLASS_CODE_ID
            JOIN programs pg ON pg.PROGRAM_ID = mcc.PROGRAM_ID
            JOIN faculties f ON pg.FACULTY_ID = f.FACULTY_ID
            JOIN projects p ON mcc.PROJECT_ID = p.PROJECT_ID
            LEFT JOIN blood_groups bg ON se.BLOOD_GROUP_ID = bg.BLOOD_GROUP_ID
            LEFT JOIN students_pictures sp ON sp.STUDENT_ID = se.STUDENT_ID
            WHERE se.STATUS = 'Active'
              AND (se.STUDENT_ID = ? OR ? IS NULL)
              AND (p.PROJECT_ID = ? OR ? IS NULL)
              AND (f.FACULTY_ID = ? OR ? IS NULL)
              AND (pg.PROGRAM_ID = ? OR ? IS NULL)
        ", [
                $student_id,
                $student_id,
                $project_id,
                $project_id,
                $faculty_id,
                $faculty_id,
                $program_id,
                $program_id,
            ]);
            $card_data = fetchLowercaseResults($card_data);

            if (empty($card_data)) {
                throw new \Exception("No card data found for student ID: {$student_id}");
            }

            DB::commit();

            return view('student_center.profile.ajax_response_card')->with([
                'student' => $student,
                'card_data' => $card_data[0],
                'message' => 'RFID Card Issue Status and Duplicate Card Status have been updated successfully!',
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('RFID Card Update Error: ' . $e->getMessage());

            return response()->json([
                'status' => 'error',
                'message' => 'Failed to update RFID card details: ' . $e->getMessage(),
            ], 500);
        }
    }
}
