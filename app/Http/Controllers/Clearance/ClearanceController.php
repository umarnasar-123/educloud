<?php

namespace App\Http\Controllers\Clearance;

use App\Http\Controllers\Controller;
use App\Http\Requests\ClearanceRequest;
use App\Http\Services\ClearanceService;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Elibyy\TCPDF\Facades\TCPDF;
use App\Models\{
    ClearanceEmployee,
    ClearanceQuestion,
    ClearanceHierarchy,
    Employee,
    Department,
    Resignation
};
use App\Http\Requests\{
    ClearanceLevelRequest
};
use DB, Str, File;

class ClearanceController extends Controller
{
    public function __construct()
    {
        $path = public_path('clearance/document/');
        if (!File::isDirectory($path))  File::makeDirectory($path, 0777, true, true);
    }

    public function index()
    {
        return view('clearance.index');
    }

    public function store(ClearanceRequest $request)
    {
        $emp_question = [];
        // Questions
        $emp_question['question_one']           = $request->question_one;
        $emp_question['question_one_comment']   = $request->question_one_comment;
        $emp_question['question_two']           = $request->question_two;
        $emp_question['question_two_comment']   = $request->question_two_comment;
        $emp_question['question_three']         = $request->question_three;
        $emp_question['question_three_comment'] = $request->question_three_comment;
        $emp_question['question_four']          = $request->question_four;
        $emp_question['question_five']          = $request->question_five;
        $emp_question['question_five_comment']  = $request->question_five_comment;
        $emp_question['question_six']           = $request->question_six;
        $emp_question['you_expected']           = $request->you_expected;
        $emp_question['expected_comment']       = $request->expected_comment;
        $emp_question['work_load']              = $request->work_load;
        $emp_question['recommendation']         = $request->recommendation;
        $emp_question['suggestion']             = $request->suggestion;
        $emp_question['acknowledgement']        = !empty($request->acknowledgement) ? $request->acknowledgement : '';
        $emp_question['rehire']                 = $request->rehire;
        $emp_question['rehire_detail']          = !empty($request->rehire_detail) ? $request->rehire_detail : '';

        $emp_hrcy_levels = ClearanceHierarchy::select('level_no')->where('emp_id', auth()->id())->get();

        $exception = DB::transaction(function () use ($emp_question, $request, $emp_hrcy_levels) {

            $result = ClearanceEmployee::create($request->validated());
            $emp_question['clearance_id'] = $result->id;
            ClearanceQuestion::create($emp_question);
            Employee::findOrFail(auth()->id())->update(['clearance_status' => true]);

            if (count($emp_hrcy_levels) > 0)
                for ($i = 1; $i <= count($emp_hrcy_levels); $i++)
                    ClearanceEmployee::find($result->id)->update(['level' . $i =>  'P']);
        });

        return is_null($exception) ?  redirect(route('clearance.show'))->with(['success' => 'Clearance form submitted successfully']) :  redirect(route('clearance.show'))->with(['error' => 'something went wrong']);
    }

    public function show()
    {
        $clearance_list = ClearanceEmployee::with('clearance_questions')->where('emp_id', auth()->id())->get();
        return view('clearance.list', compact('clearance_list'));
    }

    public function showFormData($id)
    {
        $filename = 'clearance_form.pdf';
        $status = $app_date = $hod_name = [];

        $data = ClearanceEmployee::with([
            'clearance_questions', 'clearance_hierarchy',
            'departments', 'employee', 'designation'
        ])->where('uuid', $id)->first();
        $all_departments = ClearanceHierarchy::where('emp_id', $data->employee->emp_id)->get();

        $hr_level_controller = new ClearanceService();
        $level_1_auth   = $hr_level_controller->getLevelsAuth($data->emp_id, 1);
        $level_2_auth   = $hr_level_controller->getLevelsAuth($data->emp_id, 2);
        $level_3_auth   = $hr_level_controller->getLevelsAuth($data->emp_id, 3);
        $level_4_auth   = $hr_level_controller->getLevelsAuth($data->emp_id, 4);
        $level_5_auth   = $hr_level_controller->getLevelsAuth($data->emp_id, 5);
        $level_6_auth   = $hr_level_controller->getLevelsAuth($data->emp_id, 6);
        $level_7_auth   = $hr_level_controller->getLevelsAuth($data->emp_id, 7);
        $level_8_auth   = $hr_level_controller->getLevelsAuth($data->emp_id, 8);
        $level_9_auth   = $hr_level_controller->getLevelsAuth($data->emp_id, 9);
        $level_10_auth  = $hr_level_controller->getLevelsAuth($data->emp_id, 10);

        if (!empty($level_1_auth) && $level_1_auth != "NA") {

            if ($data->level1 == 'P') {
                $status[] = 'Pending';
                $app_date[] = '';
                $hod_name[] = $level_1_auth;
            } elseif ($data->level1 == 'A') {
                $status[] = 'Cleared';
                $app_date[] = $data->level1_approval_date;
                $hod_name[] = $level_1_auth;
            } elseif ($data->level1 == 'R') {
                $status[] = 'Not Cleared';
                $app_date[] = $data->level1_approval_date;
                $hod_name[] = $level_1_auth;
            }
        }
        if (!empty($level_2_auth) && $level_2_auth != "NA") {

            if ($data->level2 == 'P') {
                $status[] = 'Pending';
                $app_date[] = '';
                $hod_name[] = $level_2_auth;
            } elseif ($data->level2 == 'A') {
                $status[] = 'Cleared';
                $app_date[] = $data->level2_approval_date;
                $hod_name[] = $level_2_auth;
            } elseif ($data->level2 == 'R') {
                $status[] = 'Not Cleared';
                $app_date[] = $data->level2_approval_date;
                $hod_name[] = $level_2_auth;
            }
        }

        if (!empty($level_3_auth) && $level_3_auth != "NA") {

            if ($data->level3 == 'P') {
                $status[] = 'Pending';
                $app_date[] = '';
                $hod_name[] = $level_3_auth;
            } elseif ($data->level3 == 'A') {
                $status[] = 'Cleared';
                $app_date[] = $data->level3_approval_date;
                $hod_name[] = $level_3_auth;
            } elseif ($data->level3 == 'R') {
                $status[] = 'Not Cleared';
                $app_date[] = $data->level3_approval_date;
                $hod_name[] = $level_3_auth;
            }
        }

        if (!empty($level_4_auth) && $level_4_auth != "NA") {

            if ($data->level4 == 'P') {
                $status[] = 'Pending';
                $app_date[] = '';
                $hod_name[] = $level_4_auth;
            } elseif ($data->level4 == 'A') {
                $status[] = 'Cleared';
                $app_date[] = $data->level4_approval_date;
                $hod_name[] = $level_4_auth;
            } elseif ($data->level4 == 'R') {
                $status[] = 'Not Cleared';
                $app_date[] = $data->level4_approval_date;
                $hod_name[] = $level_4_auth;
            }
        }

        if (!empty($level_5_auth) && $level_5_auth != "NA") {

            if ($data->level5 == 'P') {
                $status[] = 'Pending';
                $app_date[] = '';
                $hod_name[] = $level_5_auth;
            } elseif ($data->level5 == 'A') {
                $status[] = 'Cleared';
                $app_date[] = $data->level5_approval_date;
                $hod_name[] = $level_5_auth;
            } elseif ($data->level5 == 'R') {
                $status[] = 'Not Cleared';
                $app_date[] = $data->level5_approval_date;
                $hod_name[] = $level_5_auth;
            }
        }

        if (!empty($level_6_auth) && $level_6_auth != "NA") {

            if ($data->level6 == 'P') {
                $status[] = 'Pending';
                $app_date[] = '';
                $hod_name[] = $level_6_auth;
            } elseif ($data->level6 == 'A') {
                $status[] = 'Cleared';
                $app_date[] = $data->level6_approval_date;
                $hod_name[] = $level_6_auth;
            } elseif ($data->level6 == 'R') {
                $status[] = 'Not Cleared';
                $app_date[] = $data->level6_approval_date;
                $hod_name[] = $level_6_auth;
            }
        }

        if (!empty($level_7_auth) && $level_7_auth != "NA") {

            if ($data->level7 == 'P') {
                $status[] = 'Pending';
                $app_date[] = '';
                $hod_name[] = $level_7_auth;
            } elseif ($data->level7 == 'A') {
                $status[] = 'Cleared';
                $app_date[] = $data->level7_approval_date;
                $hod_name[] = $level_7_auth;
            } elseif ($data->level7 == 'R') {
                $status[] = 'Not Cleared';
                $app_date[] = $data->level7_approval_date;
                $hod_name[] = $level_7_auth;
            }
        }

        if (!empty($level_8_auth) && $level_8_auth != "NA") {

            if ($data->level8 == 'P') {
                $status[] = 'Pending';
                $app_date[] = '';
                $hod_name[] = $level_8_auth;
            } elseif ($data->level8 == 'A') {
                $status[] = 'Cleared';
                $app_date[] = $data->level8_approval_date;
                $hod_name[] = $level_8_auth;
            } elseif ($data->level8 == 'R') {
                $status[] = 'Not Cleared';
                $app_date[] = $data->level8_approval_date;
                $hod_name[] = $level_8_auth;
            }
        }

        if (!empty($level_9_auth) && $level_9_auth != "NA") {

            if ($data->level9 == 'P') {
                $status[] = 'Pending';
                $app_date[] = '';
                $hod_name[] = $level_9_auth;
            } elseif ($data->level9 == 'A') {
                $status[] = 'Cleared';
                $app_date[] = $data->level9_approval_date;
                $hod_name[] = $level_9_auth;
            } elseif ($data->level9 == 'R') {
                $status[] = 'Not Cleared';
                $app_date[] = $data->level9_approval_date;
                $hod_name[] = $level_9_auth;
            }
        }

        if (!empty($level_10_auth) && $level_10_auth != "NA") {

            if ($data->level10 == 'P') {
                $status[] = 'Pending';
                $app_date[] = '';
                $hod_name[] = $level_10_auth;
            } elseif ($data->level10 == 'A') {
                $status[] = 'Cleared';
                $app_date[] = $data->level10_approval_date;
                $hod_name[] = $level_10_auth;
            } elseif ($data->level10 == 'R') {
                $status[] = 'Not Cleared';
                $app_date[] = $data->level10_approval_date;
                $hod_name[] = $level_10_auth;
            }
        }

        $pdf = new TCPDF;

        $pdf::SetAuthor('HAMDARD UNIVERSITY');
        $pdf::SetTitle($data->employee->emp_name . ' Clerance Form');
        $pdf::SetSubject('Employee HEC Profile');
        $pdf::SetKeywords('TCPDF, PDF, example, test, guide');

        // remove default header/footer
        $pdf::setPrintHeader(false);
        $pdf::setPrintFooter(false);

        // set margins
        $pdf::SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);

        // set auto page breaks
        $pdf::SetAutoPageBreak(FALSE, PDF_MARGIN_BOTTOM);

        // set image scale factor
        $pdf::setImageScale(PDF_IMAGE_SCALE_RATIO);

        $pdf::AddPage();

        $pdf::SetFont('helvetica', 'R', 9);
        $pdf::Text(2, 3, "Emp No: HU/HUCFF/" . $data->employee->emp_id);
        $pdf::Text(2, 8, "Date: " . now()->format('d-M-y'));

        $logo = url("/public/assets/images/hu_emp_profile.jpg");
        $pdf::Image($logo, 45, 1, 15, 15, 'JPG', '', 'T', false, 0, '', false, false, 0, false, false, false);

        // get the current page break margin
        $bMargin = $pdf::getBreakMargin();

        $auto_page_break = $pdf::getAutoPageBreak();

        $pdf::SetAutoPageBreak(false, 0);

        $img_file = url("/public/assets/images/logo-hu-20.jpg");
        //PDF::Image($img_file, 25, 70, 150, 150, 'PNG', '', 'T', false, 300, '', false, false, 0);
        $pdf::Image($img_file, 18, 90, 170, 170, '', '', 'T', false, 0, '', false, false, 0, false, false, false);

        $pdf::SetAutoPageBreak($auto_page_break, $bMargin);

        $pdf::setPageMark();

        //PDF::Rect(0, 0, PDF::getPageWidth(),    PDF::getPageHeight(), 'DF', "",  array(220, 220, 200));
        $pdf::Rect(0, 28, $pdf::getPageWidth(),   49, 'DF', "",  array(209, 226, 216));

        $pdf::SetFont('helvetica', 'B', 23);
        $pdf::Text(58, 3, "HAMDARD UNIVERSITY");

        // PDF::setCellHeightRatio(0.1);
        $pdf::SetFont('helvetica', '', 19);
        $pdf::Text(73, 11, "In Pursuit of Excellence");

        $pdf::SetFont('helvetica', '', 12);
        //PDF::line(85,25,125,25);
        $pdf::Text(88, 20, "Clearance Form Data");

        $style7 = array('width' => 0.2, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(229, 229, 229));
        $pdf::line(0, 28, 210, 28, $style7);

        $pdf::SetFont('helvetica', 'B', 20);
        $pdf::Text(5, 30, $data->employee->emp_name);

        if (!empty($data->designation)) {

            $pdf::SetFont('helvetica', 'I', 12);
            $pdf::Text(5, 39, $data->designation->designation);
        } else {

            $pdf::SetFont('helvetica', 'I', 12);
            $pdf::Text(5, 39, "Designation");
        }

        $pdf::SetFont('helvetica', 'R', 11);
        $pdf::Text(5, 44, "Born on " . date('d-M-y', strtotime($data->employee->dob)));

        $cell = url("/public/assets/images/phone-icn.jpg");
        $pdf::Image($cell, 5, 53, 5, 5, '', '', 'T', false, 0, '', false, false, 0, false, false, false);

        $pdf::SetFont('helvetica', 'R', 12);
        $pdf::Text(10, 53, $data->employee->cell_no . ", ");

        $pdf::SetFont('helvetica', 'R', 12);
        $pdf::Text(40, 53, $data->employee->house_phone_no);

        $mail = url("/public/assets/images/mail-icn.jpg");
        $pdf::Image($mail, 5, 59, 5, 5, '', '', 'T', false, 0, '', false, false, 0, false, false, false);

        $pdf::SetFont('helvetica', 'R', 12);
        $pdf::Text(10, 59, $data->employee->official_email);

        $locationIcon = url("/public/assets/images/location-icn.jpg");
        $pdf::Image($locationIcon, 5, 65, 5, 5, '', '', 'T', false, 0, '', false, false, 0, false, false, false);

        $pdf::SetFont('helvetica', 'R', 12);
        $pdf::MultiCell(200, 65, $data->employee->current_address, 0, 'L', 0, 1, 10, 65, true, 0, false, true, 0);
        $pdf::Ln(4);

        $style7 = array('width' => 0.2, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(229, 229, 229));
        $pdf::line(0, 77, 210, 77, $style7);

        $pdf::SetFont('helvetica', 'B', 12);
        // $pdf::Text(100, 52, "Faculty :");
        $pdf::MultiCell(55, 85, "Faculty :", 0, 'R', 0, 1, 80, 50, true);

        $pdf::SetFont('helvetica', 'R', 10);

        $pdf::SetFont('helvetica', 'B', 12);
        $pdf::MultiCell(55, 85, "Department :", 0, 'R', 0, 1, 80, 41, true);

        $pdf::SetFont('helvetica', 'R', 10);
        $pdf::MultiCell(55, 6, $data->faculities->faculty, 0, 'L', 0, 2, 135, 50, true);

        $pdf::SetFont('helvetica', 'R', 10);
        $pdf::MultiCell(55, 6, $data->departments->department_name, 0, 'R', 0, 1, 120, 42, true);
        $pdf::Ln(7);

        if (count($all_departments) > 0) {
            $top  = 85;
            $top2 = -175;
            $date = '';

            foreach ($all_departments as $key => $item) {

                // dump($date);
                ($app_date[$key] != "") ? $date = Carbon::parse($app_date[$key])->format('d-M-y') : $date = '-';
                $element_ul1 = '<h4 style="font-size:20px;text-decoration:underline;text-align:center;font-weight:600 !important;">CLEARANCE FROM THE ' . strtoupper($item->employees_to->department->department_name) . '</h4>
                <p style="">This is certified that according to our records, nothing is outstanding againts the above named employee.</p>
                <label>Date: ' . $date . '</label>&nbsp;
                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                <label>HOD/Incharge ' . $hod_name[$key] . ': ' . ($status[$key]) . '</label>';

                $pdf::writeHTMLCell(190, 89, 5, $top, $element_ul1, 0, 0, 0, true, '', true);

                if ($key == 6)   $pdf::AddPage();

                if ($key > 5)   $pdf::writeHTMLCell(190, 89, 5, $top2, $element_ul1, 0, 0, 0, true, '', true);

                $top += 35;
                $top2 += 35;
            }
        }

        $pdf::Output(public_path('/clearance/document/' . $filename), 'I');
    }

    public function createLevelForm()
    {
        $employees = Employee::select('emp_id', 'emp_name')->get();
        $departments = Department::select('department_id', 'department_name', 'faculty_id')->get();

        return view('clearance.hr.create', compact('employees', 'departments'));
    }

    public function ajaxGetEmployees(Request $request)
    {
        $employees = Employee::select('emp_id', 'emp_name')->where('department_id', $request->dept_id)->where('emp_status', 'Active')->get();
        return response()->json(['status' => 200, 'data' => $employees], 200);
    }

    public function storeEmployeeLevel(ClearanceLevelRequest $request)
    {
        $emp_exists = ClearanceHierarchy::where('emp_id', $request->emp_id)->get();

        if (!is_null($emp_exists) && count($emp_exists) > 0) {

            $emp_exists->each(function ($item, $key) {
                $item->delete();
            });

            foreach ($request->hierarchy as $item) {

                ClearanceHierarchy::create([
                    'emp_id' => (int) $request->emp_id,
                    'level_id' => (int) $item['level_id'],
                    'level_no' => (int) $item['level_no']
                ]);
            }

            $employee = Employee::findOrFail($request->emp_id);
            $employee->update(['open_clearance' => true]);

            return redirect(route('clearance.hr.list'))->with(['success' => 'Clearance form hierarcy submitted successfully']);
        } else {

            if (count($request->hierarchy) > 0) {

                foreach ($request->hierarchy as $item) {

                    ClearanceHierarchy::create([
                        'emp_id' => (int) $request->emp_id,
                        'level_id' => (int) $item['level_id'],
                        'level_no' => (int) $item['level_no']
                    ]);
                }
                $employee = Employee::findOrFail($request->emp_id);
                $employee->update(['open_clearance' => true]);

                return redirect(route('clearance.hr.list'))->with(['success' => 'Clearance form hierarcy submitted successfully']);
            }
        }
    }

    public function showClearanceLevel()
    {
        $data = ClearanceHierarchy::with('employees', 'employees_to')->get();
        return view('clearance.hr.list', compact('data'));
    }

    public function updateStatusClearance(Request $request)
    {
        $clearance_levels = collect([]);

        for ($level_no = 1; $level_no <= 10; $level_no++) {

            $clearance_levels = $clearance_levels->merge(ClearanceService::getHodLevelStatus(auth()->id(), $level_no));
        }

        return view('clearance.hod.clearance_approval_list', compact('clearance_levels'));
    }

    public function updateHodClearanceAjax(Request $request)
    {
        $data = ClearanceEmployee::with('clearance_questions', 'designation', 'employee', 'departments', 'faculities')->find($request->id);
        if (!$data) return response()->json(['status' => 200, 'data' => []], 421);

        return response()->json(['status' => 200, 'data' => $data], 200);
    }

    public function updateStatusHodClearance(Request $request)
    {
        $inputs = [];
        $inputs['id'] = $request->cl_id;
        $inputs['emp_id'] = $request->emp_id;
        $inputs['level_id'] = $request->level_id;
        $inputs['remarks'] = $request->emp_remarks;

        $checkStatusLevel = ClearanceEmployee::findOrFail($inputs['id']);
        if (!$checkStatusLevel) return back()->with(['error' => 'Clearance status error something wrong']);

        $response  = ClearanceService::getEachHodLevels($checkStatusLevel, $request->status, $inputs);

        if ($response) return back()->with(['success' => 'Clearance status updated successfully']);
        return back()->with(['error' => 'Clearance status not updated successfully']);
    }

    public function openedClearanceList()
    {
        $opened_lists = Resignation::with(['head_employees', 'levels_employees', 'employees' => fn ($q) => $q->where('open_clearance', true)])->select('*')->orderBy('id', 'desc')->get();
        return view('clearance.hr.hr_open_clearance_list', compact('opened_lists'));
    }

    public function hrGetClearanceApproved(Request $request)
    {
        $data = [];
        $data = ClearanceEmployee::select('*')->get();
        return view('clearance.hr.hr_approved_clearance_list', compact('data'));
    }

    public function getHodClearedAndNotClearedList(Request $request)
    {
        if (!empty($request->get('status')) && $request->get('status') == 'c')  $status = 'Cleared';
        elseif (!empty($request->get('status')) && $request->get('status') == 'nc')  $status = 'Not Cleared';

        $cleared_list = ClearanceHierarchy::where('level_id', auth()->id())->where('status', $status)->get();

        return view('clearance.hod.cleared_list', compact('cleared_list', 'status'));
    }
}
