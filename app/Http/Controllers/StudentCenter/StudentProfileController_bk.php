<?php

namespace App\Http\Controllers\StudentCenter;

use App\Models\StudentProfile\StudentProfile;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Hash;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use App\Models\Students\StudentEnrollment;
use App\Models\Students\StudentEnrollmentReport;
use App\Models\Students\StudentAcademicDetail;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\allStudentsExport;
use Log;
use App\Models\User;
use App\Traits\SearchStudentSessionData;
use Session;
use Auth;
use PDF;
use Image;
use Redirect;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\Writer\PngWriter;

class StudentProfileController extends Controller
{
    use SearchStudentSessionData;

    public function profile_view(Request $request)
    {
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
                ->whereIn('project_id', function ($query) use ($emp_id) {
                    $query->select('project_id')
                        ->from(DB::raw("table(populate_projects('$emp_id'))"));
                })
                ->whereIn('faculty_id', function ($query) use ($emp_id) {
                    $query->select('faculty_id')
                        ->from(DB::raw("table(populate_faculties('$emp_id'))"));
                })
                ->where('student_id', $student_id)
                ->orwhere('reg_no', $student_id)
                ->first();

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
        return view('student_center.all_std_record.all_student_record', compact('projects', 'faculties'));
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

        // Start building the query
        $query = DB::table('students_enrollment_report as a')
            ->select(
                'student_id',
                'student_name',
                'father_name',
                'student_email',
                'student_cell_no',
                'section',
                'dob',
                'admission_date',
                'gender',
                'nationality',
                'father_nic',
                'guardian_nic',
                'class_offer_type',
                'reg_no',
                'year',
                'class_code',
                'current_address',
                'permanent_address',
                'student_nic',
                DB::raw("(SELECT project FROM projects WHERE project_id = a.project_id) AS project"),
                DB::raw("(SELECT NVL(faculty_short_name, faculty) FROM faculties WHERE faculty_id = a.faculty_id) AS Faculty"),
                DB::raw("(SELECT NVL(program_short_name, program_name) FROM programs WHERE program_id = a.program_id) AS Program"),
                'status'
            )
            ->whereIn('project_id', function ($query) use ($emp_id) {
                $query->select('project_id')->from(DB::raw("table(populate_projects('$emp_id'))"));
            })
            ->whereIn('faculty_id', function ($query) use ($emp_id) {
                $query->select('faculty_id')->from(DB::raw("table(populate_faculties('$emp_id'))"));
            });

        // Handle filtering
        $searchValue = $request->search['value'] ?? '';
        if ($searchValue) {
            $query->where(function ($q) use ($searchValue) {
                $q->where('student_name', 'LIKE', "%$searchValue%")
                    ->orWhere('father_name', 'LIKE', "%$searchValue%");
            });
        }

        // Column-specific filtering
        $columns = [
            'student_id',
            'student_name',
            'father_name',
            'class_code',
            'project',
            'faculty_short_name',
            'program_short_name',
            'status',
            'student_email',
            'student_cell_no',
            'current_address',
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

        foreach ($columns as $index => $column) {
            $columnFilterValue = $request->input("columns.$index.search.value");
            if (!empty($columnFilterValue)) {
                $query->where($column, 'LIKE', "%$columnFilterValue%");
            }
        }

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
        $data = $query->offset($request->start ?? 0)->limit($request->length ?? 10)->get();
        //   $array = [
        //     "draw" => intval($request->draw ?? 0),
        //     "recordsTotal" => $totalData,
        //     "recordsFiltered" => $totalData,
        //     "data" => $data,
        //     "searchPanes" => $searchPanesData
        // ]
        // ;
        // dd($data);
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
        current_address,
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
        $input = $request->all();
        $student_id = base64_decode($input['id']);
        $data = StudentEnrollment::where('student_id', $student_id)->first();
        $academic_data = DB::table('student_academic_detail')->select('*')->where('student_id', $student_id)->orderby('sno','asc')->get();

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
        $today_enroll_std = StudentEnrollment::where('entry_user', $emp_id)->where('entry_date', date('Y-m-d'))->orderby('student_id', 'DESC')->get();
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
        $update_value = array(
            'program_id' => $program->program_id,
            'project_id' => $program->project_id,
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
        $password = '12345';

        // $last_std_id = StudentEnrollment::where('student_id', 'like', '%-' . $request->year . '%')->orderby('entry_date', 'desc')->orderby('student_id', 'desc')->first();

        // if (isset($last_std_id)) {
        //     $get_last_std_id = $last_std_id->student_id;
        //     $student_id = explode("-", $get_last_std_id);
        //     $new_std_id = $student_id[0] + 1 . '-' . $request->year;
        // } else {
        //     $new_std_id = 1 . '-' . $request->year;
        // }
        $year = $request->year ?? Carbon::now()->format('Y');
        $roll = DB::table('students_enrollment')
            ->selectRaw("
            COALESCE(MAX(TO_NUMBER(SUBSTR(REPLACE(student_id, 'S', ''), 1, INSTR(REPLACE(student_id, 'S', '') || '-', '-') - 1))), 0) AS max_roll")
            ->whereRaw("SUBSTR(REPLACE(student_id, 'S', ''), -4) = ?", [$year])
            ->value('max_roll');

        $new_std_id = ($roll + 1) . '-' . $year;
        $husis_password_hash = DB::select("select custom_hash('" . $new_std_id . "','" . $password . "') as lv_hashpassword from dual");
        $husis_password = $husis_password_hash[0]->lv_hashpassword;
        $class_code = DB::table('main_class_codes')
            ->where('class_code_id', $request->class_code_id)
            ->first();

        // Retrieve semester ID and crhr_flag
        $semesterId = DB::table('semesters')->where('semester_id', $class_code->semester_id)->value('semester_id');
        $crhrFlag = DB::table('class_code_semester_fee')
            ->where('class_code_id', $request->class_code_id)
            ->orderBy('month', 'asc')
            ->value('crhr_flag');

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
        $data = StudentEnrollment::where('student_id', $student_id)->first();
        // $data=StudentEnrollment::where('student_id','283-2023')->first();
        $today_enroll_std = StudentEnrollment::where('entry_user', $emp_id)->where('entry_date', date('Y-m-d'))->orderby('student_id', 'DESC')->get();

        return view('student_center.profile.std_created_success', compact('data', 'today_enroll_std'));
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

        //Trial
        $semesters_list = DB::select('select semester_name,semester_id
        from semesters
        where semester_id in (select semester_id from main_class_codes where program_id=' . $program_id . ')
        and  semester_id in (select semester_id from semester_accessible_in_project where project_id=' . $project_id . ')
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
        $classcodes_list = DB::select('select class_code class_code,class_code_id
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
                ->whereIn('project_id', function ($query) use ($emp_id) {
                    $query->select('project_id')
                        ->from(DB::raw("table(populate_projects('$emp_id'))"));
                })
                ->whereIn('faculty_id', function ($query) use ($emp_id) {
                    $query->select('faculty_id')
                        ->from(DB::raw("table(populate_faculties('$emp_id'))"));
                })
                ->where('student_id', $student_id)
                ->first();
            $std_data = DB::table('students_enrollment_report')->where('student_id', $student_id)->first();
            $std_academic_data = DB::table('student_academic_detail')->where('student_id', $student_id)->count();
            if (isset($std_data->admission_date) && $std_data->student_name != null && $std_data->father_name != null && $std_data->dob != null && $std_data->gender != null && $std_data->religion != null && $std_data->nationality != null && $std_data->permanent_address != null && $std_data->current_address != null && $std_data->student_cell_no != null && $std_data->student_email != null && $std_data->student_nic != null && $std_academic_data >= 2) {
                $download_btn = true;
            } else {
                $download_btn = false;
            }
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
        // set document information
        \Illuminate\Support\Facades\Config::set('tcpdf.page_orientation', 'P');

        //dd($payment[0]->payment_method);
        //        dd($student_id);
        $data = DB::table('students_enrollment_report')
            ->where('student_id', $student_id)
            ->first();
        $image_blob = DB::table('students_pictures')
            ->where('student_id', $student_id)
            ->first();

        if (isset($image_blob)) {

            $std_pic = $image_blob->pic;
        } else {

            $std_pic = "";
        }

        PDF::reset();
        //        PDF::SetCreator(PDF_CREATOR);
        PDF::SetAuthor('HAMDARD UNIVERSITY');
        PDF::SetTitle(' Profile');
        PDF::SetSubject('Employee Profile');
        PDF::SetKeywords('TCPDF, PDF, example, test, guide');

        // remove default header/footer
        PDF::setPrintHeader(false);
        PDF::setPrintFooter(false);

        // set margins
        PDF::SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);

        // set auto page breaks
        //        PDF::SetAutoPageBreak(FALSE, PDF_MARGIN_BOTTOM);

        // set image scale factor
        PDF::SetAutoPageBreak(TRUE, 25);

        PDF::setImageScale(PDF_IMAGE_SCALE_RATIO);
        // set font
        //        PDF::startPageGroup();
        //        PDF::AddPage();
        for ($i = 1; $i <= 2; $i++) {
            // Output your content for each page here

            // Output the page number
            PDF::SetY(-0); // Position from bottom
            //            PDF::Cell(380, 10, 'Page ' . PDF::getAliasNumPage() . ' of ' . PDF::getAliasNbPages(), 0, false, 'C');

            if ($i < 2) {
                PDF::AddPage();
            }
        }
        $logo = url("/public/assets/images/favicon.png");
        PDF::Image($logo, 90, -6, 25, 25, 'PNG', '', 'T', false, 0, '', false, false, 0, false, false, false);
        PDF::Image('@' . $std_pic, 186, 7, 21, 27, '', '', '', false, 300, '', false, false, 0, false, false, false);

        // get the current page break margin
        //        $bMargin = PDF::getBreakMargin();
        $dates = date('Y-m-d', time());
        //        dd(date('Y-m-d', strtotime('+7 days)));
        //        $auto_page_break = PDF::getAutoPageBreak();

        //        PDF::SetAutoPageBreak(false, 0);
        // $img_file = url("/public/assets/images/logo-hu-20.jpg");
        //PDF::Image($img_file, 25, 70, 150, 150, 'PNG', '', 'T', false, 300, '', false, false, 0);
        // PDF::Image($img_file, 18, 90, 170, 170, '', '', 'T', false, 0, '', false, false, 0, false, false, false);

        //        PDF::SetAutoPageBreak($auto_page_break, $bMargin);

        // set image scale factor
        //        PDF::setPageMark();

        //PDF::Rect(0, 0, PDF::getPageWidth(),    PDF::getPageHeight(), 'DF', "",  array(220, 220, 200));
        //        PDF::Rect(0, 28, PDF::getPageWidth(),   49, 'DF', "",  array(209, 226, 216));

        PDF::SetFont('helvetica', 'B', 11);
        PDF::Text(82, 24, "Hamdard  University Karachi");
        //    dd($general_voucher);
        PDF::SetFont('helvetica', 'B', 11);
        PDF::Text(91, 29, "ENROLMENT FORM");
        $designation = '<hr>';
        PDF::writeHTMLCell(42, 91, 90, 34, $designation, 0, 0, 0, true, '5', true);

        PDF::SetFont('helvetica', 'R', 7.5);
        PDF::Text(4, 45, "(APPLICATION FOR ENROLMENT SUPPORTED BY THE NECESSARY CERTIFICATES MUST BE SUBMITTED TO THE REGISTRAR WITHIN 1ST SEMESTER OF)");
        PDF::SetFont('helvetica', 'R', 7.5);
        PDF::Text(4, 48, "(THE DEGREE PROGRAM IN THE CASE OF NORMAL ADMISSION AND 3 WEEKS IN THE CASE OF ADMISSION BY TRANSFER)");

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(4, 55, "I may please be enrolled in the University. My particular are as follows:-");

        PDF::SetFont('helvetica', 'R', 8.5);
        PDF::Text(120, 36, "Date of Provisional Admission:");

        PDF::SetFont('helvetica', 'R', 8.5);
        PDF::Text(188, 36, '' . date('d-M-Y', strtotime($data->admission_date)));
        PDF::SetFont('helvetica', 'B', 10);

        PDF::Text(4, 36, 'CMS ID: ' . $data->student_id);

        PDF::SetFont('helvetica', 'R', 8.5);

        $designation1 = '<table border="0" cellpadding="3" style="border-collapse: collapse;">

        <tr style="font-size: 11px;">
         <td style="border: 1px solid black;width: 100px;"><strong>Faculty:</strong></td>
          <td style="border: 1px solid black;width:601px;">' . $data->faculty . '</td>

          </tr>';
        $year = explode('-', $data->student_id);
        $designation1 .= '</table>';
        PDF::writeHTMLCell(6, 5, 4, 60, $designation1, 0, 0, 0, true, '', true);

        $designation2 = '<table border="0" cellpadding="3" style="border-collapse: collapse;">

        <tr style="font-size: 11px;">
       <td style="border: 1px solid black;width: 110px;"><strong>Degree Program:</strong></td>
          <td style="border: 1px solid black;width:290px;">' . $data->program . '</td>
          <td style="border: 1px solid black;width: 45px;"><strong>Field:</strong></td>
          <td style="border: 1px solid black;width:160px;">' . $data->program_short_name . '</td>
          <td style="border: 1px solid black;width: 55px;"><strong>Batch:</strong></td>
          <td style="border: 1px solid black;width:40px;">' . $year[1] . '</td>
          </tr>';

        $designation2 .= '</table>';
        PDF::writeHTMLCell(6, 5, 4, 70, $designation2, 0, 0, 0, true, '', true);

        $designation3 = '<table border="0" cellpadding="3" style="border-collapse: collapse;">

        <tr style="font-size: 11px;">
            <td style="border: 1px solid black;width: 110px;"><strong>Name:</strong></td>
            <td style="border: 1px solid black;width:596px;">' . $data->student_name . '</td>
        </tr>';

        $designation3 .= '</table>';
        PDF::writeHTMLCell(6, 5, 4, 80, $designation3, 0, 0, 0, true, '', true);
        //        $year = explode('-', $data->student_id);
        //
        $designation4 = '<table border="0" cellpadding="3" style="border-collapse: collapse;">

        <tr style="font-size: 11px;">
            <td style="border: 1px solid black;width: 110px;"><strong>Father Name:</strong></td>
            <td style="border: 1px solid black;width:596px;">' . $data->father_name . '</td>
        </tr>';

        $designation4 .= '</table>';
        PDF::writeHTMLCell(6, 5, 4, 85.5, $designation4, 0, 0, 0, true, '', true);
        $designation6 = '<table border="0" cellpadding="3" style="border-collapse: collapse;">

        <tr style="font-size: 11px;">
         <td style="border: 1px solid black;width: 110px;"><strong>Date of Birth:</strong></td>
          <td style="border: 1px solid black;width:150px;">' . date('d-M-Y', strtotime($data->dob)) . '</td>
          <td style="border-bottom: none;width:140px;"></td>
          <td style="border: 1px solid black;width: 110px;"><strong> Gender:</strong></td>
          <td style="border: 1px solid black;width:196px;">' . $data->gender . '</td>
        </tr>';

        $designation6 .= '</table>';
        PDF::writeHTMLCell(6, 5, 4, 95, $designation6, 0, 0, 0, true, '', true);
        $designation8 = '<table border="0" cellpadding="3" style="border-collapse: collapse;">

        <tr style="font-size: 11px;">
         <td style="border: 1px solid black;width: 80px;"><strong>Religion:</strong></td>
          <td style="border: 1px solid black;width:100px;">' . $data->religion . '</td>
          <td style="border: 1px solid black;width: 80px;"><strong> Nationality:</strong></td>
          <td style="border: 1px solid black;width:140px;">' . $data->nationality . '</td>
          <td style="border: 1px solid black;width: 80px;"><strong>C.N.I.C:</strong></td>
          <td style="border: 1px solid black;width:226px;">' . $data->student_nic . '</td>
        </tr>';

        $designation8 .= '</table>';
        PDF::writeHTMLCell(6, 5, 4, 105, $designation8, 0, 0, 0, true, '', true);

        $designation10 = '<table border="0" cellpadding="3" style="border-collapse: collapse;">

        <tr style="font-size: 11px;">
         <td style="border: 1px solid black;width: 110px;"><strong>Present Address:</strong></td>
          <td style="border: 1px solid black;width:596px;">' . $data->current_address . '</td>
        </tr>';

        $designation10 .= '</table>';
        PDF::writeHTMLCell(6, 5, 4, 115, $designation10, 0, 0, 0, true, '', true);
        //        $year = explode('-', $data->student_id);
        //
        $designation13 = '<table border="0" cellpadding="3" style="border-collapse: collapse;">

        <tr style="font-size: 11px;">
         <td style="border: 1px solid black;width: 130px;"><strong>Permanent Address:</strong></td>
          <td style="border: 1px solid black;width:576px;">' . $data->permanent_address . '</td>
        </tr>';

        $designation13 .= '</table>';
        PDF::writeHTMLCell(6, 5, 4, 120.5, $designation13, 0, 0, 0, true, '', true);
        $designation16 = '<table border="0" cellpadding="3" style="border-collapse: collapse;">

        <tr style="font-size: 11px;">
       <td style="border: 1px solid black;width: 120px;"><strong>Phone / Cell:</strong></td>
        <td style="border: 1px solid black;width:254px;">' . $data->student_cell_no . '</td>
        <td style="border: 1px solid black;width: 72px;"><strong>Email:</strong></td>
         <td style="border: 1px solid black;width:260px;">' . $data->student_email . '</td>
          </tr>';
        $designation16 .= '</table>';

        PDF::writeHTMLCell(6, 5, 4, 126, $designation16, 0, 0, 0, true, '', true);

        $designation18 = '<table border="0" cellpadding="3" style="border-collapse: collapse;">

        <tr style="font-size: 12px;background-color: #ECEFF1;">
         <td style="border: 1px solid black;text-align:center;width: 30px;"><strong>Sno</strong></td>
          <td style="border: 1px solid black;text-align:center;width:220px;"><strong>Qualification</strong></td>
         <td style="border: 1px solid black;text-align:center;width: 230px;"><strong>Board / University</strong></td>
          <td style="border: 1px solid black;text-align:center;width:106px;"><strong>Year</strong></td>
            <td style="border: 1px solid black;text-align:center;width:120px;"><strong>Per / CGPA</strong></td>

          </tr>';


        $i = 0;
        $test = 0;
        $height_fordown = 142;
        $std_academic_detail = DB::table('student_academic_detail')
            ->where('student_id', $student_id)
            ->orderby('sno','asc')
            ->get();
        foreach ($std_academic_detail as $item) {

            $height_fordown += 6;
            if (isset($item->eligibility_id)) {
                $get_qualification = DB::table('eligibility_crieteria')
                    ->where('eligibility_id', $item->eligibility_id)
                    ->first();
                $qualification = $get_qualification->eligibility;
            } else {
                $qualification = '';
            }

            if ($std_per = $item->obtained_marks != 0 && $item->total_marks != 0 ? ($item->obtained_marks / $item->total_marks) * 100 : null) {
                $std_per = number_format($std_per, 2);
            }
            //            dd($std_per);
            if (isset($std_per)) {
                $std_per2 = number_format($std_per, 2);
            } else {
                $std_per2 = '';
            }

            if ($std_per2 == '') {
                $std_per2 = $item->gpa;
            }
            //                $test += $od->amount;
            $designation18 .= '<tr style="font-size: 10px;" >
                        <td style="border: 1px solid black;text-align:center;" >' . $item->sno . '</td>
                        <td style="border: 1px solid black;text-align:center;">' . $qualification . '</td>
                         <td style="border: 1px solid black;text-align:center;">' . $item->board . '</td>
                          <td style="border: 1px solid black;text-align:center;">' . $item->passing_year . '</td>
                           <td style="border: 1px solid black;text-align:center;">' . $std_per2 . '</td>

                    </tr>';;
            $i++;
        }

        $designation18 .= '</table>';
        PDF::writeHTMLCell(6, 5, 4, 136, $designation18, 0, 0, 0, true, '', true);
        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(4, $height_fordown, "The above information is correct. I understand that submission of incorrect information may result in cancellation of my enrolment and / or");
        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(4, $height_fordown + 4, "admission.");
        $style27 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
        $designation = '<hr>';
        PDF::writeHTMLCell(38, 64, 165, $height_fordown + 13, $designation, 0, 0, 0, true, '5', true);
        // PDF::line(160, $height_fordown + 13, 90, $height_fordown + 13, $style27);
        PDF::SetFont('helvetica', 'B', 10);
        PDF::Text(165, $height_fordown + 13, "Applicant's Signature");
        // dd($height_fordown);
        PDF::SetFont('helvetica', 'B', 10);
        PDF::Text(84, $height_fordown + 14, "Certificate of Institute");
        $designation = '<hr>';
        PDF::writeHTMLCell(38, 64, 85, $height_fordown + 19, $designation, 0, 0, 0, true, '5', true);
        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(4, $height_fordown + 22, "It is certified that the above entries and attached documents have been checked and found correct and in order..");
        $style28 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
        PDF::line(5, $height_fordown + 39, 205, $height_fordown + 39, $style28);
        PDF::SetFont('helvetica', 'B', 10);
        PDF::Text(165, $height_fordown + 34, "Authorized Officer");
        PDF::SetFont('helvetica', 'B', 10);
        PDF::Text(4, $height_fordown + 34, "Checked & Signed with Date)");
        PDF::SetFont('helvetica', 'B', 10);
        PDF::SetFont('helvetica', 'B', 10);
        PDF::Text(78, $height_fordown + 40, "Approval of Head of the Institute");
        $designation32 = '<hr>';
        PDF::writeHTMLCell(58, 64, 78, $height_fordown + 45, $designation32, 0, 0, 0, true, '5', true);
        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(4, $height_fordown + 47, "Mr. / Ms. ______________________ s/o, d/o, Mr. _____________________ had provisionally admitted to _____________________");
        PDF::Text(4, $height_fordown + 52, "He/She bears good moral charater, now he/she has been approved for enrolment / regular admission.");
        $style27 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
        PDF::line(5, $height_fordown + 62, 205, $height_fordown + 62, $style27);
        PDF::SetFont('helvetica', 'B', 10);
        PDF::Text(165, $height_fordown + 57, "Head of the Institution");
        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(4, $height_fordown + 65, "On the basis of the information supplied by the applicant and verified by the Head of Institution the student stands for enrolment in Hamdard");
        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(4, $height_fordown + 69, "University. His / Her enrolment number is :-");
        $designation34 = '<table border="0" cellpadding="3" style="border-collapse: collapse;">

    <tr style="font-size: 11px;">
    <td style="border-left:1px solid black;text-align:right;border-right:none;margin-left:5rem;border-bottom:1px solid black;border-top:1px solid black;width: 120px;"><strong></strong></td>
   <td style="border-left:none;text-align:right;border-right:none;margin-left:5rem;border-bottom:1px solid black;border-top:1px solid black;width: 120px;"><strong>Enrolment No:</strong></td>
    <td style="border-right:none;border-left:none;border-bottom:1px solid black;border-top:1px solid black;width:200px;">' . $data->reg_no . '</td>
    <td style="border-right:none;border-left:none;text-align:right;width: 72px;border-bottom:1px solid black;border-top:1px solid black;"><strong>Year:</strong></td>
     <td style="border-right:1px solid black;border-left:none;width:200px;border-bottom:1px solid black;border-top:1px solid black;">' . $year[1] . '</td>

      </tr>';
        $designation34 .= '</table>';
        PDF::writeHTMLCell(6, 5, 4, $height_fordown + 74, $designation34, 0, 0, 0, true, '', true);
        PDF::SetFont('helvetica', 'B', 11);
        PDF::Text(4, $height_fordown + 97, "(Academics)");
        PDF::SetFont('helvetica', 'B', 9);
        PDF::Text(4, $height_fordown + 92, "DEPUTY REGISTRAR");
        $designation36 = '<hr>';
        PDF::writeHTMLCell(39, 66, 4, $height_fordown + 97, $designation36, 0, 0, 0, true, '5', true);
        PDF::AddPage();
        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(6, 30, "1.  No student shall be eligible to appear at any University examinations unless he/she is enrolled with the University on ");
        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(11, 34, "payment of the necessary fee.");
        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(6, 40, "2.  Applications for enrolment on prescribed Form supported by the necessary certificates shall be submitted to the Deputy");
        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(11, 44, "Registrar through the Principal/Director of the college/institute, as the case may be, in first semester of the degree program.");
        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(6, 50, "3.  If a student remains unenrolled at the above period, his/her name shall be removed from the college or from the");
        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(11, 54, " University class, as the case may be, and shall not be re-enrolled unless he/she produces the necessary certificates ");
        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(11, 58, " required for enrolment and pays the fee.");
        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(6, 64, "4.  Each student shall receive an Enrolment Card giving his/her Enrolment number, if card is lost or destroyed, a duplicate copy");
        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(11, 68, "of it will be issued on payment of prescribed fee.");
        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(6, 74, "5.  No application for admission to a University examination or for any other purpose shall be received from an enrolled");
        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(11, 78, "student unless the Enrolment number is quoted in the application.");

        PDF::SetFont('helvetica', 'B', 15);
        PDF::Text(80, 15, "REGULATIONS");
        $designation36 = '<hr>';
        PDF::writeHTMLCell(41.5, 66, 80, 21, $designation36, 0, 0, 0, true, '5', true);
        PDF::SetFont('helvetica', 'B', 15);
        PDF::Text(65, 88, "IMPORTANT INSTRUCTIONS");
        $designation38 = '<hr>';
        PDF::writeHTMLCell(76, 66, 65, 94, $designation38, 0, 0, 0, true, '5', true);
        PDF::SetFont('helvetica', 'B', 15);
        PDF::Text(65, 88, "IMPORTANT INSTRUCTIONS");
        //        PDF::Cell(0, 10, 'This is the second page of group 2', 0, 0, 'L');
        //        PDF::PageNo();
        PDF::SetFont('helvetica', 'B', 8);
        PDF::Text(6, 96, "INCOMPLETE FORMS SHOULD NOT BE ENTERTAINED BY THE COLLEGES CONCERNED PROCEDURE FOR
        SUBMISSION OF FORMS:");
        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(6, 105, "1.  No student shall be eligible to appear at any University examinations unless he/she is enrolled with the University on ");
        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(11, 109, "submitted by the candidates concerned in their respective college/schools/institute along with the prescribed fee. ");

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(6, 117, "2.  After receipt and due scrutiny of this form by the college concerned, the forms will be signed by the prescribed College to");
        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(11, 121, " the University in advance. Signatures of unauthorized persons or signature stamps will not be accepted at all");
        PDF::SetFont('helvetica', 'B', 15);
        PDF::Text(65, 130, "DOCUMENTS TO BE SUBMITTED");

        $designation42 = '<hr>';
        PDF::writeHTMLCell(87, 66, 65, 136, $designation42, 0, 0, 0, true, '5', true);
        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(11, 140, "1.   Matric certificate or diploma certificate.(Original) ");
        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(11, 144, "2.  Four recent photographs of 1' X 1' size.");
        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(11, 148, "3.  Marks sheet of pre-requisite examinations. (Original)");
        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(11, 152, "4.  Migration certificate, issued by the University / Board for those students who are willing for admission on transfer basis from");
        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(16, 156, "other Universities / Boards. (Original)");
        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(11, 160, "5.  A copy of student's I.D. card or father's I.D. card, in case the student is less than 18 years of age. ");
        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(11, 164, "6.  Original documents will be returned after attestation of the copies by the respective heads of the institution. ");
        PDF::SetFont('helvetica', 'B', 10);
        PDF::Text(148, 185, "Signature of Candidate");
        $designation44 = '<hr>';
        PDF::writeHTMLCell(42, 66, 148, 189.5, $designation44, 0, 0, 0, true, '5', true);
        $designation47 = '<hr>';
        PDF::writeHTMLCell(34, 66, 153, 205, $designation47, 0, 0, 0, true, '5', true);
        PDF::SetFont('helvetica', 'B', 10);
        PDF::Text(163, 206, "Date");
        PDF::Output('Enrolment Form.pdf', 'I');
    }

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
                ->whereIn('project_id', function ($query) use ($emp_id) {
                    $query->select('project_id')
                        ->from(DB::raw("table(populate_projects('$emp_id'))"));
                })
                ->whereIn('faculty_id', function ($query) use ($emp_id) {
                    $query->select('faculty_id')
                        ->from(DB::raw("table(populate_faculties('$emp_id'))"));
                })
                ->where('student_id', $student_id)
                ->first();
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
                'pic' => 'required'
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

        if ($fileSize > 16384) {
            return back()->with('error', 'The image size should be no more than 16KB.');
        }

        $fileContent = file_get_contents($file->getRealPath());
        $check_img_exist = DB::table('students_pictures')->where('student_id', $student_id)->first();
        $hexContent = bin2hex($fileContent);

        if (isset($check_img_exist)) {

            if ($request->hasfile('pic')) {
                try {
                    $data = DB::table('students_pictures')->where('student_id', $student_id)->update(
                        [
                            'pic' => $hexContent
                        ]
                    );
                } catch (\Illuminate\Database\QueryException $e) {
                    dd($e->getMessage());
                }
            }
        } else {
            if ($request->hasfile('pic')) {

                try {
                    $data = DB::table('students_pictures')->insert(
                        [
                            'student_id' => $input['student_id'],
                            'pic' => $hexContent
                        ]
                    );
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
                ->whereIn('project_id', function ($query) use ($emp_id) {
                    $query->select('project_id')
                        ->from(DB::raw("table(populate_projects('$emp_id'))"));
                })
                ->whereIn('faculty_id', function ($query) use ($emp_id) {
                    $query->select('faculty_id')
                        ->from(DB::raw("table(populate_faculties('$emp_id'))"));
                })
                ->where('student_id', $student_id)
                ->first();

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

    public function deactivation_store(Request $request)
    {
        // dd($request);
        $userprofile = session()->get('userinfo');
        $emp_id = $userprofile->emp_id;

        $input = $request->all();
        $input = $request->except(['userinfo', '_token']);
        $student_id = base64_decode($input['student_id']);
        $input['student_id'] = $student_id;
        $input['update_date'] = date('Y-m-d');
        $input['update_user'] = $emp_id;

        // dd($input);
        $data = StudentEnrollment::where('student_id', $student_id)->update($input);
        $data = DB::table('std_drop_and_activate_history')->insert(
            [
                'student_id' => $student_id,
                'trans_date' => $request->dropped_date,
                'class_code_id' => $request->class_code_id,
                'reason' => $request->dropped_reason,
                'status' => $request->status,
                'entry_user' => $emp_id,
                'sub_status' => $request->sub_status
            ]
        );

        return back()->with('status', 'Record Added Successfully');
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
                ->whereIn('project_id', function ($query) use ($emp_id) {
                    $query->select('project_id')
                        ->from(DB::raw("table(populate_projects('$emp_id'))"));
                })
                ->whereIn('faculty_id', function ($query) use ($emp_id) {
                    $query->select('faculty_id')
                        ->from(DB::raw("table(populate_faculties('$emp_id'))"));
                })
                ->where('student_id', $student_id)
                ->first();
        }
        if ($data != "") {
            $show_all_view = true;
        } else {
            $show_all_view = false;
        }
        // dd($data);
        return view('student_center.profile.transfer', compact('data', 'student_id', 'show_all_view', 'search_message'));
    }

    public function transfer_store(Request $request)
    {
        // Validation
        $validator = Validator::make(
            $request->all(),
            [
                'to_class_code_id' => 'required|numeric'

            ],
            [
                'to_class_code_id.required' => 'This Field is Required'
            ]
        );

        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }


        try {

            DB::beginTransaction();
            $userprofile = session()->get('userinfo');
            $emp_id = $userprofile->emp_id;
            // dd($emp_id);

            $student_id = base64_decode($request->student_id);

            $get_std_data = StudentEnrollment::where('student_id', $student_id)->first();

            $from_class_code_data = DB::table('main_class_codes')->where('class_code_id', $get_std_data->class_code_id)->first();
            // dd($request->to_class_code_id);;

            $to_class_code_data = DB::table('main_class_codes')->where('class_code_id', $request->to_class_code_id)->first();
            $from_semester = DB::table('semesters')->where('semester_id', $from_class_code_data->semester_id)->first();
            $to_semester = DB::table('semesters')->where('semester_id', $to_class_code_data->semester_id)->first();
            // dd($to_semester);
            $data = DB::table('std_transfer_history')->insert(
                [
                    'student_id' => $student_id,
                    'trans_date' => date('Y-m-d'),
                    'from_class_code_id' => $from_class_code_data->class_code_id,
                    'from_semester' => $from_semester->semester_name,
                    'to_class_code_id' => $request->to_class_code_id,
                    'to_semester' => $to_semester->semester_name,
                    'entry_user' => $emp_id,
                ]
            );

            $datasave = StudentEnrollment::where('student_id', $student_id)->update([
                'update_date' => date('Y-m-d'),
                'update_user' => $emp_id,
                'class_code_id' => $request->to_class_code_id
            ]);
            DB::commit();
            return back()->with('status', 'Record Added Successfully');
        } catch (\Exception $e) {
            DB::rollBack();
            //    dd(1);
            return back()->with('error', $e->getMessage());
        }
    }

    public function issuingcard()
    {
        return view('student_center.profile.issuingcard');
    }

    public function issuingcard_store(Request $request)
    {
        dd($request);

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
                ->whereIn('project_id', function ($query) use ($emp_id) {
                    $query->select('project_id')
                        ->from(DB::raw("table(populate_projects('$emp_id'))"));
                })
                ->whereIn('faculty_id', function ($query) use ($emp_id) {
                    $query->select('faculty_id')
                        ->from(DB::raw("table(populate_faculties('$emp_id'))"));
                })
                ->where('student_id', $student_id)
                ->first();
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
                ->whereIn('project_id', function ($query) use ($emp_id) {
                    $query->select('project_id')
                        ->from(DB::raw("table(populate_projects('$emp_id'))"));
                })
                ->whereIn('faculty_id', function ($query) use ($emp_id) {
                    $query->select('faculty_id')
                        ->from(DB::raw("table(populate_faculties('$emp_id'))"));
                })
                ->where('student_id', $student_id)
                ->first();
        }
        if ($data != "") {
            $show_all_view = true;
        } else {
            $show_all_view = false;
        }

        return view('student_center.profile.changeloginpassword', compact('data', 'student_id', 'show_all_view', 'search_message'));
    }

    public function changeloginpassword_store(Request $request)
    {
        // Validation
        $validator = Validator::make(
            $request->all(),
            [
                'web_password' => 'required'
            ],
            [
                'web_password.required' => 'This Field is Required'
            ]
        );

        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }
        $student_id = base64_decode($request->student_id);
        $userprofile = session()->get('userinfo');
        $emp_id = $userprofile->emp_id;
        // Generate New Password
        $husis_password_hash = DB::select("select custom_hash('" . $student_id . "','" . $request->web_password . "') as lv_hashpassword from dual");
        $husis_password = $husis_password_hash[0]->lv_hashpassword;
        // dd($husis_password);
        $datasave = StudentEnrollment::where('student_id', $student_id)->update([
            'update_date' => date('Y-m-d'),
            'update_user' => $emp_id,
            'password' => $husis_password
        ]);
        // dd('aa');

        return back()->with('status', 'Student Password Updated Successfully');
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
                ->whereIn('project_id', function ($query) use ($emp_id) {
                    $query->select('project_id')
                        ->from(DB::raw("table(populate_projects('$emp_id'))"));
                })
                ->whereIn('faculty_id', function ($query) use ($emp_id) {
                    $query->select('faculty_id')
                        ->from(DB::raw("table(populate_faculties('$emp_id'))"));
                })
                ->where('student_id', $student_id)
                ->first();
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
        $semester = DB::select("select
                    (select semester_name from semesters where semester_id=a.semester_id) as Semester,
                    rtrim (xmlagg (xmlelement (e, b.PREREQUISITE_COURSE_ID||',')).extract ('//text()'), ',') PreReq
                    from class_code_semester_courses a,COURSE_PREREQUISITE b
                    where a.course_id=b.course_id(+)
                    and a.class_code_id=(select class_code_id from students_enrollment where student_id='" . $student_id . "')
                    group by a.semester_id");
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
        $data = StudentEnrollment::where('student_id', $student_id)->update($input);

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
                ->whereIn('project_id', function ($query) use ($emp_id) {
                    $query->select('project_id')
                        ->from(DB::raw("table(populate_projects('$emp_id'))"));
                })
                ->whereIn('faculty_id', function ($query) use ($emp_id) {
                    $query->select('faculty_id')
                        ->from(DB::raw("table(populate_faculties('$emp_id'))"));
                })
                ->where('student_id', $student_id)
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

        // dd($input);
        $data = StudentEnrollment::where('student_id', $student_id)->update($input);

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
                ->whereIn('project_id', function ($query) use ($emp_id) {
                    $query->select('project_id')
                        ->from(DB::raw("table(populate_projects('$emp_id'))"));
                })
                ->whereIn('faculty_id', function ($query) use ($emp_id) {
                    $query->select('faculty_id')
                        ->from(DB::raw("table(populate_faculties('$emp_id'))"));
                })
                ->where('student_id', $student_id)
                ->first();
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

    public function manage_std_certificate_pdf($id, $certificate_name, $certificate_id)
    {
        $student_id = decrypt($id);
        $certificate_id = decrypt($certificate_id);
        $certificate_name = decrypt($certificate_name);
        return view('pdf.manage_std_certificate_pdf', compact('student_id', 'certificate_name', 'certificate_id'));
    }

    public function studentProfileVerify()
    {
        $userprofile = session()->get('userinfo');
        //dd($userprofile->department_name);
        $dept = $userprofile->department_name;

        $std_data = DB::select("select ser.student_id,ser.student_name,ser.father_name,ser.student_nic,
       ser.program_short_name,ser.faculty_short_name,spv.faculty_status,spv.acad_status
from students_enrollment_report ser,std_profile_verification spv where
ser.student_id=spv.student_id and ser.reg_no is null");
        //        $std_data=DB::select("select * from students_enrollment_report  where reg_no is null");
        return view('student_center.student_profile_verification.std_profile_verification')->with(['std_data' => $std_data, 'dept' => $dept]);
    }

    public function studentProfileVerifyFacultytatus(Request $request)
    {

        $input = $request->all();
        //dd($input['student_id']);
        $userprofile = session()->get('userinfo');
        $emp_id = $userprofile->emp_id;
        $date = date('d-M-Y');
        //dd($date);
        $data_update = DB::update("UPDATE std_profile_verification
        SET faculty_user_id = '" . $emp_id . "', faculty_status = 'Approved', faculty_user_approval_date = '" . $date . "'
        WHERE student_id='" . $input['student_id'] . "' ");

        return (['message' => "Status update successfully !"]);
    }

    public function studentProfileVerifyAcadtatus(Request $request)
    {

        $input = $request->all();
        //dd($input['student_id']);
        $userprofile = session()->get('userinfo');
        $emp_id = $userprofile->emp_id;
        $date = date('d-M-Y');
        //dd($date);
        $data_update = DB::update("UPDATE std_profile_verification
        SET acad_user_id = '" . $emp_id . "', acad_status = 'Approved',acad_user_approval_date = '" . $date . "'
        WHERE student_id='" . $input['student_id'] . "' ");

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
//dd($card);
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

        $student_id = $input['search_std'];
        $project_id = $data[0]->project_id;
        $faculty_id = $data[0]->faculty_id;
        $program_id = $data[0]->program_id;

        $card_data = DB::select("
    SELECT
        --sp.PIC,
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
           SUBSTR(STUDENT_NIC, 1, 1) AS N1,
           SUBSTR(REPLACE(STUDENT_NIC, '-', ''), 2, 1) AS N2,
           SUBSTR(REPLACE(STUDENT_NIC, '-', ''), 3, 1) AS N3,
           SUBSTR(REPLACE(STUDENT_NIC, '-', ''), 4, 1) AS N4,
           SUBSTR(REPLACE(STUDENT_NIC, '-', ''), 5, 1) AS N5,
           '-' AS N6,
           SUBSTR(REPLACE(STUDENT_NIC, '-', ''), 6, 1) AS N7,
           SUBSTR(REPLACE(STUDENT_NIC, '-', ''), 7, 1) AS N8,
           SUBSTR(REPLACE(STUDENT_NIC, '-', ''), 8, 1) AS N9,
           SUBSTR(REPLACE(STUDENT_NIC, '-', ''), 9, 1) AS N10,
           SUBSTR(REPLACE(STUDENT_NIC, '-', ''), 10, 1) AS N11,
           SUBSTR(REPLACE(STUDENT_NIC, '-', ''), 11, 1) AS N12,
           SUBSTR(REPLACE(STUDENT_NIC, '-', ''), 12, 1) AS N13,
           '-' AS N14,
           SUBSTR(REPLACE(STUDENT_NIC, '-', ''), 13, 1) AS N15,
           se.STUDENT_CELL_NO,
           NVL(bg.BLOOD_GROUP, '------') AS BLOOD_GROUP,
           se.DOB,
           se.PERMANENT_ADDRESS,
           mcc.BATCH_ENROLLMENT_DATE AS PROGRAM_START_DATE,
           mcc.BATCH_ENROLLMENT_DATE + (pg.DURATION_IN_YEARS * 365) AS PROGRAM_END_DATE,
           se.ADMISSION_DATE,
           se.STUDENT_ID || (SELECT class_code
                             FROM main_class_codes
                             WHERE class_code_id = se.class_code_id) AS BAR_CODE,
           CASE
               WHEN p.PROJECT_ID = 1 THEN 'HOSTEL STATUS: ' || UPPER(NVL(se.HOSTEL_STATUS, '-----'))
               ELSE NULL
           END AS HOSTEL_STATUS,
           CASE
               WHEN p.PROJECT_ID = 1 THEN 'TRANSPORT STATUS: ' || UPPER(NVL(se.TRANSPORT_STATUS, '-----'))
               ELSE NULL
           END AS TRANSPORT_STATUS,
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
//dd($card_data);
        return $card_data;
    }


    public function stdCardPostPrint(Request $request)
    {
        $input = $request->id;
        //dd($input);

        $data = DB::select("select project_id,faculty_id,program_id
        from students_enrollment_report where student_id='" . $request->id . "' ");

        //$student_id = $request->id;
//        $student_id = $request->id;
//        $project_id = $data[0]->project_id;
//        $faculty_id = $data[0]->faculty_id;
//        $program_id = $data[0]->program_id;

        $student_id = '3215-2024';
        $project_id = '1';
        $faculty_id = '2';
        $program_id = '26';

        $card_data = DB::select("
    SELECT
            sp.PIC,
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
           SUBSTR(STUDENT_NIC, 1, 1) AS N1,
           SUBSTR(REPLACE(STUDENT_NIC, '-', ''), 2, 1) AS N2,
           SUBSTR(REPLACE(STUDENT_NIC, '-', ''), 3, 1) AS N3,
           SUBSTR(REPLACE(STUDENT_NIC, '-', ''), 4, 1) AS N4,
           SUBSTR(REPLACE(STUDENT_NIC, '-', ''), 5, 1) AS N5,
           '-' AS N6,
           SUBSTR(REPLACE(STUDENT_NIC, '-', ''), 6, 1) AS N7,
           SUBSTR(REPLACE(STUDENT_NIC, '-', ''), 7, 1) AS N8,
           SUBSTR(REPLACE(STUDENT_NIC, '-', ''), 8, 1) AS N9,
           SUBSTR(REPLACE(STUDENT_NIC, '-', ''), 9, 1) AS N10,
           SUBSTR(REPLACE(STUDENT_NIC, '-', ''), 10, 1) AS N11,
           SUBSTR(REPLACE(STUDENT_NIC, '-', ''), 11, 1) AS N12,
           SUBSTR(REPLACE(STUDENT_NIC, '-', ''), 12, 1) AS N13,
           '-' AS N14,
           SUBSTR(REPLACE(STUDENT_NIC, '-', ''), 13, 1) AS N15,
           se.STUDENT_CELL_NO,
           NVL(bg.BLOOD_GROUP, '------') AS BLOOD_GROUP,
           se.DOB,
           se.PERMANENT_ADDRESS,
           mcc.BATCH_ENROLLMENT_DATE AS PROGRAM_START_DATE,
           mcc.BATCH_ENROLLMENT_DATE + (pg.DURATION_IN_YEARS * 365) AS PROGRAM_END_DATE,
           se.ADMISSION_DATE,
           se.STUDENT_ID || (SELECT class_code
                             FROM main_class_codes
                             WHERE class_code_id = se.class_code_id) AS BAR_CODE,
           CASE
               WHEN p.PROJECT_ID = 1 THEN '' || UPPER(NVL(se.HOSTEL_STATUS, '-----'))
               ELSE NULL
           END AS HOSTEL_STATUS,
           CASE
               WHEN p.PROJECT_ID = 1 THEN '' || UPPER(NVL(se.TRANSPORT_STATUS, '-----'))
               ELSE NULL
           END AS TRANSPORT_STATUS,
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


        $image_blob = DB::table('students_pictures')
            ->where('student_id', '2-2023')
            ->first();

        if (isset($image_blob)) {

            $std_pic = $image_blob->pic;
        } else {

            $std_pic = "";
        }

//dd($image_blob->pic);


        $style = array(
            'border' => 0,
            'vpadding' => 'auto',
            'hpadding' => 'auto',
            'fgcolor' => array(0, 0, 0),
            'bgcolor' => false, //array(255,255,255)
            'module_width' => 1, // width of a single module in points
            'module_height' => 1 // height of a single module in points
        );
        //$code = 'Enrollment No :' . $data[0]->enrollment_no . '- Student Name :' . $data[0]->student_name . '- Father Name :' . $data[0]->father_name . '- DOB :' . $data[0]->dob . '- Last Exam :' . $data[0]->last_exam . '- Program :' . $data[0]->program;
        //    $code = url('/verification/data/'. $data_code[0]->url );
        //$code = url('/verification/data/' . encrypt($card_data[0]->reg_no));
        //dd($code);
        $qrcode = PDF::write2DBarcode('$code', 'QRCODE,Q', 10, 22, 35, 35, $style, 'N');

        $html = 'aa';
        $imagePath = public_path('/student_card/front_std_card.jpg'); // Is path par image upload karein
        $imagePathback = public_path('/student_card/back_std_card.jpg'); // Is path par image upload karein


// Generate QR Code
        $result = Builder::create()
            ->writer(new PngWriter())
            ->data(url('/verification/data/' . encrypt($card_data[0]->reg_no)))
            ->encoding(new Encoding('UTF-8'))
            ->size(300)
            ->margin(10)
            ->build();

        // Fetching student's picture
        $image_blob = DB::table('students_pictures')->where('student_id', $student_id)->first();
        if ($image_blob) {
            // If image is found, convert it to base64
            $imageData = base64_encode($image_blob->pic);
            $base64Image2 = 'data:image/jpeg;base64,' . $imageData; // Ensure the image type is correct (JPEG, PNG, etc.)
        } else {
            // Provide a default image or handle error if no image is found
            $base64Image2 = 'data:image/png;base64,' . base64_encode(file_get_contents('path/to/default-image.png'));
        }

// Convert QR Code to Base64
        $qrcodeBase64 = base64_encode($result->getString());

        // Image ko base64 encode karein
        $imageData = base64_encode(file_get_contents($imagePath));
        $base64Image = 'data:image/png;base64,' . $imageData;

        $imageDataback = base64_encode(file_get_contents($imagePathback));
        $base64Imageback = 'data:image/png;base64,' . $imageDataback;

        $cnic = $card_data[0]->n1 . $card_data[0]->n2 . $card_data[0]->n3 . $card_data[0]->n4 . $card_data[0]->n5 . $card_data[0]->n6 . $card_data[0]->n7 . $card_data[0]->n8 . $card_data[0]->n9 . $card_data[0]->n10 . $card_data[0]->n11 . $card_data[0]->n12 . $card_data[0]->n13 . $card_data[0]->n14 . $card_data[0]->n15;
        // HTML content for ID card with custom size

        $html = '
            <html>
                <body style="margin: 0; padding: 0; width: 100%; height: 100%;">
                    <div style="
                        width: 280px;
                        height: 430 px;
                        position: absolute;
                        top: 0;
                        left: 0;
                        background-image: url(' . $base64Image . ');
                        background-size: 100% 100%;
                        background-repeat: no-repeat;
                        background-position: center;
                        object-fit: cover;
                        margin-left:10px;
                    ">
                    </div>

                    <div style="width: 60px;margin-top: 75px;margin-left: 100px; text-align: center;position: absolute; top:9px;">
                        <img src="' . $base64Image2 . '" height="105" width="105"  style=" -webkit-border-radius: 50%;border-radius:50px ;">
                    </div>

                    <div style="margin-top: 194px; margin-left: -5px; width: 250px; text-align: center; color: #fff; position: relative;font-family:Roboto;">' . $card_data[0]->student_name . '</div>

                    <div style="margin-top: 4px; margin-left: -5px; width: 250px; text-align: center; color: #000; position: absolute; font-size: 12px;font-family:Roboto;">' . $card_data[0]->faculty . '</div>

                    <table cellspacing="0" cellpadding="1.2"  border="0" style="z-index: 9;margin-top: 33px;position: absolute; font-size: 12px;font-family:Roboto;left:11px;">


                        <tr>
                            <td style="width: 85px;font-weight:bold;font-size:10px;">SP.ID</td>
                            <td style="width: 170px;font-size:10px;">' . $card_data[0]->student_id . '</td>
                        </tr>

                        <tr>
                            <td style="width: 60px;font-weight:bold;font-size:10px;">CNIC</td>
                            <td style="font-size:10px;">' . $cnic . '</td>
                        </tr>

                        <tr>
                            <td style="width: 60px;font-weight:bold;font-size:10px;">F.Name</td>
                            <td style="font-size:10px;">' . $card_data[0]->father_name . '</td>
                        </tr>

                        <tr>
                            <td style="width: 60px;font-weight:bold;font-size:10px;">Program</td>
                            <td style="font-size:10px;">' . $card_data[0]->program_short_name . '</td>
                        </tr>

                        <tr>
                            <td style="width: 60px;font-weight:bold;font-size:10px;">Enrol.No</td>
                            <td style="font-size:10px;">' . $card_data[0]->reg_no . '</td>
                        </tr>

                        <tr>
                            <td style="width: 60px;font-weight:bold;font-size:10px;">Transport</td>
                            <td style="font-size:10px;">' . $card_data[0]->transport_status . '</td>
                        </tr>

                        <tr>
                            <td style="width: 60px;font-weight:bold;font-size:10px;">Hostel</td>
                            <td style="font-size:10px;">' . $card_data[0]->hostel_status . '</td>
                        </tr>

                        <tr>
                            <td style="width: 60px;font-weight:bold;font-size:10px;">Blood Gr.</td>
                            <td style="font-size:10px;">' . $card_data[0]->blood_group . '</td>
                        </tr>

                        <tr>
                            <td style="width: 60px;font-weight:bold;font-size:10px;">Emergency No.</td>
                            <td style="font-size:10px;">' . $card_data[0]->student_cell_no . '</td>

                        </tr>


                        <div style="position: absolute; top: 60px; left: 160px;">
                            <img src="data:image/png;base64,' . $qrcodeBase64 . '" alt="QR Code" style="width: 70px; height: 70px;">
                        </div>

                    </table>

                    <div style="width: 158%;height: 120%;top: 0;left: 0px; background-image: url(' . $base64Imageback . ');background-size: 100% 100%;background-repeat: no-repeat;background-position: center;object-fit: cover;margin-left:-10px;"></div>

                    <div style="position:absolute;top:205px;width:225px; font-size: 12px;font-family:Roboto; text-align:center;left:10px;">' . $card_data[0]->address . '</div>


                </body>
            </html>
        ';

        // <table cellspacing="0" cellpadding="1.2"  border="0" style="z-index: 9; font-size: 12px;font-family:Roboto;left:11px;position:absolute;top:205px;">

        //                 <tr>
        //                     <td style="width: 170px; text-align:center;">' . $card_data[0]->address . '</td>
        //                 </tr>

        //             </table>

        // PDF generate karein
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadHTML($html);

        // Custom paper size set karein
        $pdf->setPaper([30, -30, 220, 301], 'portrait'); // Aapke custom size ke hisaab se

//$front_card='<img src="http://localhost/public/student_card/front_std_card.jpg" width= "240px" height= "336px" style="object-fit: contain;">';
        //$front_card='<img src="http://localhost/public/student_card/front_std_card.jpg" style="width: 240px;height: 350px;">';

//        $data = [
//            'pcv' =>$card_data
//
//        ];

        //$pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('student_center.student_id_card.id_card_pdf', $data)->setPaper([30, -30, 220, 301]);


        return $pdf->stream($card_data[0]->student_id . 'pdf');


        // PDF stream karein
        //return $pdf->stream('school-id-card.pdf');


    }


}
