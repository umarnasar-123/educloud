<?php

namespace App\Http\Controllers\StudentCenter;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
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
use Illuminate\Support\Facades\DB;
use TCPDF;
use Illuminate\Support\Facades\Crypt;

class StudentAccountController extends Controller
{
    use SearchStudentSessionData;
    public function fee_account(Request $request)
    {
        // $ardummy=DB::table('student_full_ledger')
        // ->where('student_id', '=', $request->search_student)
        // ->first();
        // $ardummy=DB::table('student_course_registeration')
        // ->where('student_id', '=', $request->search_student)
        // ->get();
        // dd($ardummy);
        // dd($request->search_student);
        //Dummy
        $this->SearchStudentRequestSession($request);
        $submitbtn = session('submitbtn'); // 'submitbtn' ki value retrieve karna
        $searchStudent = session('search_student');
        // dd($submitbtn,$searchStudent);
        $data = "";
        $student_id = null;
        $search_message = true;
        $SubmitBtn = isset($request->submitbtn) ? $request->submitbtn : $submitbtn;
        if (isset($SubmitBtn)) {
            // Validation
            // $validator = Validator::make(
            //     $request->all(),
            //     [
            //         'search_student' => 'required',
            //     ],
            //     [
            //         'search_student.required' => 'This Field is Required'
            //     ]
            // );

            // // Return the message
            // if ($validator->fails()) {
            //     return Redirect::back()->withErrors($validator);
            // }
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
        // NEW CODE START
        //        $get_courses_transaction_id = DB::table('student_course_registeration')
        //        ->where('student_id', $student_id)
        //        ->distinct()
        //        ->get();

        //    $courses_transaction_id = [];
        //    foreach ($get_courses_transaction_id as $key => $value) {
        //        if ($value->transaction_id != null) {
        //            $courses_transaction_id[] = $value->transaction_id;
        //        }
        //    }
        //    $dataAsString = implode(',', $courses_transaction_id);
        //    dd($get_courses_transaction_id);

        return view('student_center.accounts.fee_account', compact('data', 'student_id', 'show_all_view', 'search_message'));
    }

    public function fee_account_finance(Request $request)
    {
        // $ardummy=DB::table('student_full_ledger')
        // ->where('student_id', '=', $request->search_student)
        // ->first();
        // $ardummy=DB::table('student_course_registeration')
        // ->where('student_id', '=', $request->search_student)
        // ->get();
        // dd($ardummy);
        // dd($request->search_student);
        //Dummy
        $this->SearchStudentRequestSession($request);
        $submitbtn = session('submitbtn'); // 'submitbtn' ki value retrieve karna
        $searchStudent = session('search_student');
        // dd($submitbtn,$searchStudent);
        $data = "";
        $student_id = null;
        $search_message = true;
        $SubmitBtn = isset($request->submitbtn) ? $request->submitbtn : $submitbtn;
        if (isset($SubmitBtn)) {
            // Validation
            // $validator = Validator::make(
            //     $request->all(),
            //     [
            //         'search_student' => 'required',
            //     ],
            //     [
            //         'search_student.required' => 'This Field is Required'
            //     ]
            // );

            // // Return the message
            // if ($validator->fails()) {
            //     return Redirect::back()->withErrors($validator);
            // }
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
        // NEW CODE START
        //        $get_courses_transaction_id = DB::table('student_course_registeration')
        //        ->where('student_id', $student_id)
        //        ->distinct()
        //        ->get();

        //    $courses_transaction_id = [];
        //    foreach ($get_courses_transaction_id as $key => $value) {
        //        if ($value->transaction_id != null) {
        //            $courses_transaction_id[] = $value->transaction_id;
        //        }
        //    }
        //    $dataAsString = implode(',', $courses_transaction_id);
        //    dd($get_courses_transaction_id);

        return view('student_center.accounts.fee_account_finance', compact('data', 'student_id', 'show_all_view', 'search_message'));
    }


    public function fee_account_refresh_from_batch($id)
    {
        $userprofile = session()->get('userinfo');
        $emp_id = $userprofile->emp_id;

        $student_id = decrypt($id);
        $std_info = DB::table('students_enrollment_report')->where('student_id', $student_id)->first();
        $std_info = fetchLowercaseResults($std_info);

        // Get Student Fee By Class Code id & Semester id
        $get_std_feeses = DB::table('class_code_semester_fee')->where('class_code_id', $std_info->class_code_id)->get()->toArray();
        // dd($get_std_feeses);
        $get_std_feeses = fetchLowercaseResults($get_std_feeses);

        foreach ($get_std_feeses as $key => $value) {
            DB::table('student_semester_fee')->insert(
                [
                    'student_id'     => $student_id,
                    'semester_id'     => $value->semester_id,
                    'installment_no'     => $value->installment_no,
                    'month'     => $value->month,
                    'detail_account_id'     => $value->detail_account_id,
                    'amount'     => $value->amount,
                    'entry_date'     => date('Y-m-d'),
                    'entry_user'     => $emp_id
                ]
            );
        }
        // Get Student Fee By Class Code id & Semester id
        return back()->with('status', 'Success! Student fees have been added from batch');
    }
    //Ajax
    public function get_semester_fee_by_semester_id_foreditpkg(Request $request)
    {
        $semester_id = $request->semester_id;
        $student_id = $request->student_id;
        if ($semester_id != null) {
            $semesterfee_list = DB::table('student_semester_fee')->where('student_id', $student_id)->where('semester_id', $semester_id)->orderby('semester_id', 'ASC')->orderby('installment_no', 'ASC')->get();
        } else {
            $semesterfee_list = DB::table('student_semester_fee')->where('student_id', $student_id)->orderby('semester_id', 'ASC')->orderby('installment_no', 'ASC')->get();
        }

        $semesterfee_list = fetchLowercaseResults($semesterfee_list);

        // dd($substatus_list[0]->status);
        if (isset($semesterfee_list)) {
            $semesterfee_list = $semesterfee_list;
        } else {
            $semesterfee_list = 0;
        }
        //Trial
        $add = '';
        $total = 0;
        //  $detail_account_list=DB::table('detail_chart_of_accounts')->where('account_status','Active')->get();
        $detail_account_list = DB::select("select detail_account_title,detail_account_id
         from detail_chart_of_accounts
         where detail_account_id in (Select detail_account_id from accounts_accessible_in_fee)
         order by detail_account_title");
        $detail_account_list = fetchLowercaseResults($detail_account_list);

        $std_semester_list = DB::select("select semester_name,semester_id from semesters where semester_id in (select semester_id from student_semester_fee where student_id='$student_id') order by semester_id");
        $std_semester_list = fetchLowercaseResults($std_semester_list);


        foreach ($semesterfee_list as $key => $semesterfee) {
            $detail_account_list_dropdown = '';
            $semester_list_dropdown = '';
            foreach ($detail_account_list as $key => $item) {
                if ($semesterfee->detail_account_id == $item->detail_account_id) {
                    $detail_acc_selected_option = 'Selected';
                } else {
                    $detail_acc_selected_option = '';
                }
                $detail_account_list_dropdown .= '<option value="' . $item->detail_account_id . '" ' . $detail_acc_selected_option . '>&nbsp;' . $item->detail_account_title . '</option>';
            }

            foreach ($std_semester_list as $key => $item) {
                if ($semesterfee->semester_id == $item->semester_id) {
                    $semester_selected_option = 'Selected';
                } else {
                    $semester_selected_option = '';
                }
                $semester_list_dropdown .= '<option value="' . $item->semester_id . '" ' . $semester_selected_option . '>&nbsp;' . $item->semester_name . '</option>';
            }

            $add .= '<tr sno="' . $semesterfee->installment_no . '">';
            $add .= '<td class="t-Report-cell" align="center" headers="CHECK$01">';
            $add .=
                '<input type="checkbox" name="record2" value="1" class="u-TF-item u-TF-item--checkbox row-selector" id="f01_0001" autocomplete="off" style="margin-left: -45px;">';
            $add .= '</td>';
            $add .= '<td class="t-Report-cell" headers="SEMESTER_ID">';
            $add .=
                ' <select name="semester_id[]" class="form-control-modern-sm" id="f04_0001" autocomplete="off">' . $semester_list_dropdown . '</select>';
            $add .= '</td>';
            $add .= '<td class="t-Report-cell" align="center" headers="INSTALLMENT_NO">';
            $add .=
                ' <input type="text" name="installment_no[]" size="2" maxlength="2000" value="' . $semesterfee->installment_no . '" class="form-control-modern-sm text-center " style="text-align:center;" id="f05_0001" autocomplete="off">';
            $add .= ' </td>';
            $add .= '<td class="t-Report-cell" headers="DETAIL_ACCOUNT_ID">';
            $add .=
                ' <select name="detail_account_id[]" class="form-control-modern-sm" id="f06_0001" autocomplete="off">' . $detail_account_list_dropdown . '</select>';
            $add .= '</td>';
            $add .= '<td class="t-Report-cell" headers="FOR_MONTH">';
            $add .= '<input type="date" name="month[]" class="form-control-modern-sm" value="' . date('Y-m-d', strtotime($semesterfee->month)) . '" id="" style="width: 219px;">';
            $add .= '</td>';
            $add .= ' <td class="t-Report-cell" align="right" headers="AMOUNT">';
            $add .=
                '<input type="text" name="amount[]" size="8" maxlength="2000" value="' . $semesterfee->amount . '" class="form-control-modern-sm text-right" style="text-align:right;" id="f07_0001" autocomplete="off">
            <input type="hidden" name="entry_date[]" value="' . $semesterfee->entry_date . '">
            <input type="hidden" name="entry_user[]" value="' . $semesterfee->entry_user . '">
            ';
            $add .= '</td>';
            $add .= '</tr>';

            $total += $semesterfee->amount;
        }
        //Trial
        return response()->json([
            'semesterfee_list' => $add,
            'total' => $total
        ]);
    }

    public function appendrow_foreditpkg(Request $request)
    {
        $selected_semester_id = $request->selected_semester_id;
        $student_id = $request->student_id;
        if ($request->selected_semester_id != NULL) {
            $last_serial = $request->last_serial + 1;
        } else {
            $last_serial = 1;
        }

        $add = '';
        //  $detail_account_list=DB::table('detail_chart_of_accounts')->where('account_status','Active')->get();
        $detail_account_list = DB::select("select detail_account_title,detail_account_id
         from detail_chart_of_accounts
         where detail_account_id in (Select detail_account_id from accounts_accessible_in_fee)
         order by detail_account_title");
        $std_semester_list = DB::select("select semester_name,semester_id
from semesters
where semester_id in (select semester_id from program_Semesters where semester_id>0 and program_id=(select program_id from students_enrollment_report where student_id='$student_id')) order by semester_id");

        $detail_account_list_dropdown = '';
        $semester_list_dropdown = '';
        foreach ($detail_account_list as $key => $item) {
            $detail_account_list_dropdown .= '<option value="' . $item->detail_account_id . '">&nbsp;' . $item->detail_account_title . '</option>';
        }

        foreach ($std_semester_list as $key => $item) {

            if ($selected_semester_id == $item->semester_id) {
                $semester_selected_option = 'Selected';
            } else {
                $semester_selected_option = '';
            }

            $semester_list_dropdown .= '<option value="' . $item->semester_id . '" ' . $semester_selected_option . '>&nbsp;' . $item->semester_name . '</option>';
        }

        $add .= '<tr sno="' . $last_serial . '" last_semester_id="' . $selected_semester_id . '">';
        $add .= '<td class="t-Report-cell" align="center" headers="CHECK$01">';
        $add .=
            '<input type="checkbox" name="record2" value="1" class="largerCheckbox row-selector" id="f01_0001" autocomplete="off" style="margin-left: -45px;">';
        $add .= '</td>';
        $add .= '<td class="t-Report-cell" headers="SEMESTER_ID">';
        $add .=
            ' <select name="semester_id[]" class="form-control-modern " id="f04_0001" autocomplete="off">' . $semester_list_dropdown . '</select>';
        $add .= '</td>';
        $add .= '<td class="t-Report-cell" align="center" headers="INSTALLMENT_NO">';
        $add .=
            ' <input type="text" name="installment_no[]" size="2" maxlength="2000" class="form-control-modern" value="' . $last_serial . '" style="text-align:center;" id="f05_0001" autocomplete="off">';
        $add .= ' </td>';
        $add .= '<td class="t-Report-cell" headers="DETAIL_ACCOUNT_ID">';
        $add .=
            ' <select name="detail_account_id[]" class="form-control-modern" id="f06_0001" autocomplete="off">' . $detail_account_list_dropdown . '</select>';
        $add .= '</td>';
        $add .= '<td class="t-Report-cell" headers="FOR_MONTH">';
        $add .= '<input type="date" class="form-control-modern" name="month[]" value="' . date('Y-m-d') . '" id="" style="width: 219px;">';
        $add .= '</td>';
        $add .= ' <td class="t-Report-cell" align="right" headers="AMOUNT">';
        $add .=
            '<input type="text" name="amount[]" size="8" maxlength="2000" class="form-control-modern editpkgamount" style="text-align:right;" id="f07_0001" autocomplete="off">';
        $add .= '</td>';
        $add .= '</tr>';

        return response()->json([
            'editpkg_append_row' => $add
        ]);
    }

    public function appendrow_forextrafeepkg(Request $request)
    {
        $student_id = $request->student_id;
        $userprofile = $request->session()->get('userinfo');
        $add = '';
        //  $detail_account_list=DB::table('detail_chart_of_accounts')->where('account_status','Active')->get();
        $detail_account_list = DB::select("select detail_account_title,detail_account_id
from detail_chart_of_accounts
where detail_account_id in (Select detail_account_id from accounts_accessible_in_fee)
or detail_account_id in (select detail_account_id from coa_heads where MAIN_ACCOUNT_TYPE='Revenue' and sub_account_id<>9)
order by detail_account_title");
        $std_semester_list = DB::select("select semester_name,semester_id
         from semesters
         where semester_id in (select semester_id from program_Semesters where semester_id>0 and program_id=(select program_id from students_enrollment_report where student_id='$student_id')) order by semester_id");

        $detail_account_list_dropdown = '';
        $semester_list_dropdown = '';

        $detail_account_list_dropdown .= '<option value="">&nbsp;</option>';
        foreach ($detail_account_list as $key => $item) {
            $detail_account_list_dropdown .= '<option value="' . $item->detail_account_id . '">&nbsp;' . $item->detail_account_title . '</option>';
        }

        $semester_list_dropdown .= '<option value="">&nbsp;</option>';
        foreach ($std_semester_list as $key => $item) {
            $semester_list_dropdown .= '<option value="' . $item->semester_id . '">&nbsp;' . $item->semester_name . '</option>';
        }

        $add .= '<tr class="table-row-modern" data-aos="fade-up">';
        $add .= '<td class="t-Report-cell" align="center" headers="CHECK$01">';
        $add .=
            '<input type="checkbox" name="record" class="largerCheckbox" style="margin-left: -19px;">';
        $add .= '</td>';
        $add .= '<td class="t-Report-cell" headers="transaction_date">';
        $add .= '<input type="date" name="transaction_date[]" value="' . date('Y-m-d') . '" class="input-modern date-input" style="width: 219px;">';
        $add .= '</td>';
        $add .= '<td class="t-Report-cell" headers="SEMESTER_ID">';
        $add .=
            ' <select name="semester_id[]" class="form-control-modern custom-select" id="f04_0001" autocomplete="off">' . $semester_list_dropdown . '</select>';
        $add .= '</td>';
        $add .= '<td class="t-Report-cell" headers="DETAIL_ACCOUNT_ID">';
        $add .=
            ' <select name="detail_account_id[]" class="form-control-modern custom-select" id="f06_0001" autocomplete="off" style="width:340px;" >' . $detail_account_list_dropdown . '</select>';
        $add .= '</td>';

        $add .= ' <td class="t-Report-cell" align="left" headers="narration">';
        $add .=
            '<input type="text" name="narration[]" size="8" maxlength="2000" class="input-modern" style="text-align:right;width: 201px;" id="f07_0001" autocomplete="off">';
        $add .= '</td>';
        $add .= ' <td class="t-Report-cell" align="left" headers="entry_user"><span class="viewonlystyle">' . $userprofile->emp_id . '</span><input type="hidden" name="entry_user[]" value="' . $userprofile->emp_id . '"><input type="hidden" name="entry_date[]" value="' . date('Y-m-d') . '">';
        $add .= '</td>';
        $add .= ' <td class="t-Report-cell" align="right" headers="dr">';
        $add .=
            '<input type="text" name="dr[]" size="8" maxlength="2000" class="input-modern extra_fee_pkg_dr_onchange" style="text-align:right;width: 70px;" id="f07_0001" autocomplete="off">';
        $add .= '</td>';
        $add .= ' <td class="t-Report-cell" align="right" headers="cr">';
        $add .=
            '<input type="text" name="cr[]" size="8" maxlength="2000" class="input-modern extra_fee_pkg_cr_onchange" style="text-align:right;width: 70px;" id="f07_0001" autocomplete="off">';
        $add .= '</td>';
        $add .= '</tr>';

        return response()->json([
            'extrafee_append_row' => $add
        ]);
    }


    public function edit_pkg_modal_store_forfee_account(Request $request)
    {

        $data = $request->all();
        // dd($data);
        $userprofile = session()->get('userinfo');
        $emp_id = $userprofile->emp_id;
        // dd($data);

        // Fetch lock date for the financial year
        $lockFinancialYearForm = DB::table('lock_packages_and_transactions')->select('*')->first();
        $lock_year_date = date('Y-m-d', strtotime($lockFinancialYearForm->lock_date));

        DB::beginTransaction();
        try {
            foreach ($data['detail_account_id'] as $key => $item) {
                $month = date('Y-m-d', strtotime($data['month'][$key]));

                $commonData = [
                    'student_id' => $data['student_id'],
                    'semester_id' => $data['semester_id'][$key],
                    'installment_no' => $data['installment_no'][$key],
                    'detail_account_id' => $item,
                    'month' => $data['month'][$key],
                    'amount' => $data['amount'][$key],
                    'entry_user' => $emp_id,
                    'entry_date' => date('Y-m-d H:i:s'),
                ];

                $historyData = $commonData + [
                    'action' => isset($data['cms_row_id'][$key]) ? 'update' : 'insert',
                    'update_user' => $emp_id,
                    'update_date' => date('Y-m-d H:i:s'),
                ];

                if (isset($data['cms_row_id'][$key])) {
                    // Update logic
                    $updated = DB::table('student_semester_fee')
                        ->where('row_id', $data['cms_row_id'][$key])
                        ->where('month', '>', $lock_year_date)
                        ->update($commonData);

                    if ($updated) {
                        DB::table('student_semester_fee_history')->insert($historyData);
                    }
                } else {
                    if ($month > $lock_year_date) {
                        DB::table('student_semester_fee')->insert($commonData);
                        DB::table('student_semester_fee_history')->insert($historyData);
                    } else {

                        return redirect('/studentcenter/accounts/fee?search_student=' . $data['student_id'] . '&submitbtn=submitbtn&fee_package_tab=1')->with('errors', 'The selected month is locked and cannot be updated.');
                    }
                }
            }

            DB::commit();
            return redirect('/studentcenter/accounts/fee?search_student=' . $data['student_id'] . '&submitbtn=submitbtn&fee_package_tab=1')->with('status', 'Record Added Successfully');
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
        // dd('aa');
        // $pass_status_0 = DB::table('student_semester_fee')->where('student_id', $data['student_id'])->whereIn('semester_id', $data['semester_id'])->update(['status' => 0]);

        // foreach ($data['semester_id'] as $key => $semesterid) {
        //     DB::table('student_semester_fee')->insert(
        //         [
        //             'student_id'     => $data['student_id'],
        //             'semester_id'     => $semesterid,
        //             'installment_no' => $data['installment_no'][$key],
        //             'detail_account_id' => $data['detail_account_id'][$key],
        //             'month' => $data['month'][$key],
        //             'amount' => $data['amount'][$key],
        //             'entry_date' => isset($data['entry_date'][$key]) ? $data['entry_date'][$key] : '',
        //             'entry_user' => isset($data['entry_user'][$key]) ? $data['entry_user'][$key] : '',
        //             'update_date' => date('Y-m-d'),
        //             'update_user' => $emp_id,
        //         ]
        //     );
        // }

        // $delete_status_0 = DB::table('student_semester_fee')->where('student_id', $data['student_id'])->where('status', 0)->delete();

        // dd('AA');
        return redirect('/studentcenter/accounts/fee?search_student=' . $data['student_id'] . '&submitbtn=submitbtn&fee_package_tab=1')->with('status', 'Record Added Successfully');
    }

    public function extrafee_pkg_modal_store_forfee_account(Request $request)
    {

        // dd($request);
        $data = $request->all();
        $userprofile = session()->get('userinfo');
        $emp_id = $userprofile->emp_id;
        // dd('aa');
        // Fetch lock date for the financial year
        $lockFinancialYearForm = DB::table('lock_packages_and_transactions')->select('*')->first();
        $lock_year_date = date('Y-m-d', strtotime($lockFinancialYearForm->lock_date));

        foreach ($data['detail_account_id'] as $key => $item) {
            $month = date('Y-m-d', strtotime($item['transaction_date'][$key] ?? 'now'));

            $commonData = [
                'student_id' => $request->student_id,
                'semester_id' => $data['semester_id'][$key],
                'narration' => $data['narration'][$key],
                'detail_account_id' => $data['detail_account_id'][$key],
                'transaction_date' => $month,
                'dr' => $data['dr'][$key] ?? 0,
                'cr' => $data['cr'][$key] ?? 0,
                'entry_user' => $emp_id,
                'entry_date' => date('Y-m-d'),
            ];

            $historyData = $commonData + [
                'action' => isset($data['cms_row_id'][$key]) ? 'update' : 'insert',
                'update_user' => $emp_id,
                'update_date' => date('Y-m-d H:i:s')
            ];

            if (isset($data['cms_row_id'][$key])) {
                // Update record
                $updatedRows = DB::table('student_extra_fee')
                    ->where('transaction_date', '>', $lock_year_date)
                    ->where('rowid', $data['cms_row_id'][$key])
                    ->update($commonData); // Exclude 'action'

                if ($updatedRows) {
                    DB::table('student_extra_fee_history')->insert($historyData);
                }
                // else {
                //     // Handle case where update fails due to locked date
                //     return response()->json([
                //         'status' => 'error',
                //         'message' => "The record is locked or could not be updated."
                //     ], 200);
                // }
            } else {
                // Check if the month is within the valid range
                if ($month > $lock_year_date) {
                    // Insert new record
                    DB::table('student_extra_fee')->insert($commonData); // Exclude 'action'
                    DB::table('student_extra_fee_history')->insert($historyData); // Include 'action'
                } else {
                    // Handle case where insertion is blocked due to lock
                    return redirect('/studentcenter/accounts/fee?search_student=' . $data['student_id'] . '&submitbtn=submitbtn&extra_fee_pkg_tab=1')->with('errors', 'Year Lock');
                }
            }
        }

        // dd($data);
        // $pass_status_0 = DB::table('student_extra_fee')->where('student_id', $data['student_id'])->whereIn('semester_id', $data['semester_id'])->update(['status' => 0]);

        // foreach ($data['semester_id'] as $key => $semesterid) {
        //     DB::table('student_extra_fee')->insert(
        //         [
        //             'student_id'     => $data['student_id'],
        //             'transaction_date' => isset($data['transaction_date'][$key]) ? $data['transaction_date'][$key] : '',
        //             'semester_id'     => $semesterid,
        //             'detail_account_id' => $data['detail_account_id'][$key],
        //             'narration' => $data['narration'][$key],
        //             'dr' => $data['dr'][$key],
        //             'cr' => $data['cr'][$key],
        //             'entry_date' => isset($data['entry_date'][$key]) ? $data['entry_date'][$key] : '',
        //             'entry_user' => isset($data['entry_user'][$key]) ? $data['entry_user'][$key] : '',
        //             'update_date' => date('Y-m-d'),
        //             'update_user' => $emp_id,
        //         ]
        //     );
        // }

        // $delete_status_0 = DB::table('student_extra_fee')->where('student_id', $data['student_id'])->where('status', 0)->delete();

        // dd('AA');
        return redirect('/studentcenter/accounts/fee?search_student=' . $data['student_id'] . '&submitbtn=submitbtn&extra_fee_pkg_tab=1')->with('status', 'Record Added Successfully');
    }



    public function extrafee_pkg_deleteall_forfee_account(Request $request)
    {
        $ids = $request->ids;
        $student_id = $request->student_id;
        $userprofile = session()->get('userinfo');
        $emp_id = $userprofile->emp_id;
        // Fetch lock date for the financial year
        $lockFinancialYearForm = DB::table('lock_packages_and_transactions')->select('*')->first();
        $lock_year_date = date('Y-m-d', strtotime($lockFinancialYearForm->lock_date));


        // Fetch records to be deleted
        $recordsToDelete = DB::table('student_extra_fee')
            ->whereIn('row_id', explode(",", $ids))
            ->where('transaction_date', '>', $lock_year_date)
            ->get();



        if ($recordsToDelete->isNotEmpty()) {
            // Prepare data for insertion into the history table
            $historyData = [];
            foreach ($recordsToDelete as $record) {
                $recordArray = (array) $record; // Convert object to array
                $recordArray['entry_user'] = $emp_id; // Add user info
                $recordArray['entry_date'] = date('Y-m-d H:i:s'); // Add timestamp
                $recordArray['action'] = 'delete'; // Specify action
                $historyData[] = $recordArray;
            }

            // Insert all records into the history table
            DB::table('student_extra_fee_history')->insert($historyData);

            // Delete the records from the original table
            DB::table("student_extra_fee")
                ->where('student_id', $student_id)
                ->whereIn('rowid', explode(",", $ids))
                ->where('transaction_date', '>', $lock_year_date)
                ->delete();
        }
        // dd($data);
        return response()->json(['success' => "Record Deleted successfully."]);
    }

    public function fee_pkg_deleteall_forfee_account(Request $request)
    {
        $ids = $request->ids;
        $student_id = $request->student_id;
        $userprofile = session()->get('userinfo');
        $emp_id = $userprofile->emp_id;
        // Fetch lock date for the financial year
        $lockFinancialYearForm = DB::table('lock_packages_and_transactions')->select('*')->first();
        $lock_year_date = date('Y-m-d', strtotime($lockFinancialYearForm->lock_date));


        // Fetch records to be deleted
        $recordsToDelete = DB::table('student_semester_fee')
            ->whereIn('row_id', explode(",", $ids))
            ->where('month', '>', $lock_year_date)
            ->get();
        if ($recordsToDelete->isNotEmpty()) {
            // Prepare data for insertion into the history table
            $historyData = [];
            foreach ($recordsToDelete as $record) {
                $recordArray = (array) $record; // Convert object to array
                $recordArray['entry_user'] = $emp_id; // Add user info
                $recordArray['entry_date'] = date('Y-m-d H:i:s'); // Add timestamp
                $recordArray['action'] = 'delete'; // Specify action
                $historyData[] = $recordArray;
            }

            // Insert all records into the history table
            DB::table('student_semester_fee_history')->insert($historyData);

            // Delete the records from the original table
            DB::table("student_semester_fee")
                ->where('student_id', $student_id)
                ->whereIn('row_id', explode(",", $ids))
                ->where('month', '>', $lock_year_date)
                ->delete();
        }
        // dd($data);
        // $data = DB::table("student_semester_fee")->where('student_id', $student_id)->whereIn('rowid', explode(",", $ids))
        // ->where('month', '>', $lock_year_date)
        // ->delete();
        return response()->json(['success' => "Record Deleted successfully."]);
    }

    public function reg_cources_fee(Request $request)
    {
        $this->SearchStudentRequestSession($request);
        $submitbtn = session('submitbtn'); // 'submitbtn' ki value retrieve karna
        $searchStudent = session('search_student');
        $data = "";
        $student_id = "";
        $search_message = true;
        $today = Carbon::today();
        $cutoffDate = ($today->gt(Carbon::create($today->year, 6, 30)))
            ? Carbon::create($today->year, 6, 30)
            : Carbon::create($today->year - 1, 6, 30);
        $SubmitBtn = isset($request->submitbtn) ? $request->submitbtn : $submitbtn;
        if (isset($SubmitBtn)) {
            // Validation
            if (!isset($searchStudent)) {

                $validator = Validator::make(
                    $request->all(),
                    [
                        'search_student' => 'required',
                    ],
                    [
                        'search_student.required' => 'This Field is Required'
                    ]
                );

                // Return the message
                if ($validator->fails()) {
                    return Redirect::back()->withErrors($validator);
                }
            }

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
        $cutoffDate_1 = $cutoffDate->format('Y-m-d');
        // dd($cutoffDate_1);
        return view('student_center.accounts.change_reg_course_fee', compact('data', 'cutoffDate_1', 'student_id', 'show_all_view', 'search_message'));
    }

    public function reg_cources_fee_store(Request $request)
    {
        $student_id = base64_decode($request->student_id);
        // dd($request);
        // dd($request);
        $data = $request->all();
        $data['student_id'] = $student_id;
        // dd($data);

        foreach ($data['offer_no'] as $key => $offer_no) {
            DB::table('student_course_registeration')->where('student_id', $data['student_id'])->where('offer_no', $offer_no)->update(
                [
                    'amount' => $data['amount'][$key],
                    'amount_remarks' => $data['amount_remarks'][$key],
                ]
            );
        }

        return redirect('/studentcenter/accounts/reg-cources-fee?search_student=' . $data['student_id'] . '&submitbtn=submitbtn')->with('status', 'Record Added Successfully');
    }

    public function hostel_account(Request $request)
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
        $detail_account_id = fetchLowercaseResults($detail_account_id);

        $semester = DB::select(
            "
    SELECT
        (SELECT semester_name FROM semesters WHERE semester_id = a.semester_id) AS Semester,
        GROUP_CONCAT(b.PREREQUISITE_COURSE_ID SEPARATOR ',') AS PreReq
    FROM
        class_code_semester_courses a
    LEFT JOIN
        COURSE_PREREQUISITE b ON a.course_id = b.course_id
    WHERE
        a.class_code_id = (SELECT class_code_id FROM students_enrollment WHERE student_id = ?)
    GROUP BY
        a.semester_id
    ",
            [$student_id]
        );

        $semester = fetchLowercaseResults($semester);

        $detail_account_list = DB::select("select detail_account_title,detail_account_id
                                                        from detail_chart_of_accounts
                                                        where detail_account_id in (Select detail_account_id from accounts_access_in_hostel)
                                                        order by detail_account_title");
        $detail_account_list = fetchLowercaseResults($detail_account_list);

        $emp_id = $request->session()->get('userinfo');
        return view('student_center.accounts.hostel_account')
            ->with([
                'student_id' => $student_id,
                'data' => $data,
                'show_all_view' => $show_all_view,
                'search_message' => $search_message,
                'detail_account_id' => $detail_account_id,
                'emp_id' => $emp_id,
                'detail_account_list' => $detail_account_list,
                'semester' => $semester
            ]);
    }

    public function transport_account(Request $request)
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


        $detail_account_list = DB::select("select detail_account_title,detail_account_id
        from detail_chart_of_accounts
        order by detail_account_title");

        $detail_account_list = fetchLowercaseResults(
            $detail_account_list,
        );

        // dd($show_all_view);

        return view('student_center.accounts.transport_account')
            ->with(['detail_account_list' => $detail_account_list, 'student_id' => $student_id, 'data' => $data, 'show_all_view' => $show_all_view, 'search_message' => $search_message]);
    }

    public function transport_account_update_fee(Request $request)
    {
        $feeData = $request->input('feeData');
        $emp_id = Auth::user()->emp_id;

        // Fetch lock date for the financial year
        $lockFinancialYearForm = DB::table('lock_packages_and_transactions')->select('*')->first();
        $lock_year_date = date('Y-m-d', strtotime($lockFinancialYearForm->lock_date));

        if (!empty($feeData)) {
            foreach ($feeData as $item) {
                $month = date('Y-m-d', strtotime($item['month'] ?? 'now'));

                $commonData = [
                    'student_id' => $request->student_id,
                    'semester_id' => $item['semester_id'],
                    'installment_no' => $item['installment_no'],
                    'detail_account_id' => $item['detail_account_id'],
                    'month' => $month,
                    'for_month' => $month,
                    'amount' => $item['amount'] ?? 0,
                    'entry_user' => $emp_id,
                    'entry_date' => date('Y-m-d'),
                ];

                $historyData = $commonData + [
                    'action' => isset($item['cms_row_id']) ? 'update' : 'insert',
                    'update_user' => $emp_id,
                    'update_date' => date('Y-m-d H:i:s')
                ];

                if (isset($item['cms_row_id'])) {
                    // Update record
                    $updatedRows = DB::table('student_transport_fee')
                        ->where('month', '>', $lock_year_date)
                        ->where('rowid', $item['cms_row_id'])
                        ->update($commonData); // Exclude 'action'

                    if ($updatedRows) {
                        DB::table('student_transport_fee_history')->insert($historyData);
                    }
                    // else {
                    //     // Handle case where update fails due to locked date
                    //     return response()->json([
                    //         'status' => 'error',
                    //         'message' => "The record is locked or could not be updated."
                    //     ], 200);
                    // }
                } else {
                    // Check if the month is within the valid range
                    if ($month > $lock_year_date) {
                        // Insert new record
                        DB::table('student_transport_fee')->insert($commonData); // Exclude 'action'
                        DB::table('student_transport_fee_history')->insert($historyData); // Include 'action'
                    } else {
                        // Handle case where insertion is blocked due to lock
                        return response()->json([
                            'status' => 'error',
                            'message' => "The month is locked for updates."
                        ], 200);
                    }
                }
            }

            return response()->json([
                'status' => 'success',
                'message' => 'Records have been successfully updated or inserted.',
            ], 200);
        } else {
            return response()->json([
                'status' => 'error',
                'message' => 'No data provided.',
            ], 400); // Bad Request
        }
    }


    public function hostel_account_update_fee(Request $request)
    {
        $feeData = $request->input('feeData');
        $emp_id = Auth::user()->emp_id;

        // Fetch lock date for the financial year
        $lockFinancialYearForm = DB::table('lock_packages_and_transactions')->select('*')->first();
        $lock_year_date = date('Y-m-d', strtotime($lockFinancialYearForm->lock_date));

        if (!empty($feeData)) {
            foreach ($feeData as $item) {
                $month = date('Y-m-d', strtotime($item['month'] ?? 'now'));

                $commonData = [
                    'student_id' => $request->student_id,
                    'semester_id' => $item['semester_id'],
                    'installment_no' => $item['installment_no'],
                    'detail_account_id' => $item['detail_account_id'],
                    'month' => $month,
                    'for_month' => $month,
                    'amount' => $item['amount'] ?? 0,
                    'entry_user' => $emp_id,
                    'entry_date' => date('Y-m-d'),
                ];

                $historyData = $commonData + [
                    'action' => isset($item['cms_row_id']) ? 'update' : 'insert',
                    'update_user' => $emp_id,
                    'update_date' => date('Y-m-d H:i:s')
                ];

                if (isset($item['cms_row_id'])) {
                    // Update record
                    $updatedRows = DB::table('student_hostel_fee')
                        ->where('month', '>', $lock_year_date)
                        ->where('cms_id', $item['cms_row_id'])
                        ->update($commonData); // Exclude 'action'

                    if ($updatedRows) {
                        DB::table('student_hostel_fee_history')->insert($historyData);
                    }
                    // else {
                    //     // Handle case where update fails due to locked date
                    //     return response()->json([
                    //         'status' => 'error',
                    //         'message' => "The record is locked or could not be updated."
                    //     ], 200);
                    // }
                } else {
                    // Check if the month is within the valid range
                    if ($month > $lock_year_date) {
                        // Insert new record
                        DB::table('student_hostel_fee')->insert($commonData); // Exclude 'action'
                        DB::table('student_hostel_fee_history')->insert($historyData); // Include 'action'
                    } else {
                        // Handle case where insertion is blocked due to lock
                        return response()->json([
                            'status' => 'error',
                            'message' => "The month is locked for updates."
                        ], 200);
                    }
                }
            }

            return response()->json([
                'status' => 'success',
                'message' => 'Records have been successfully updated or inserted.',
            ], 200);
        } else {
            return response()->json([
                'status' => 'error',
                'message' => 'No data provided.',
            ], 400); // Bad Request
        }
    }




    public function transport_account_deleteRecords(Request $request)
    {
        $ids = $request->input('ids'); // Retrieve selected cms_id values
        $emp_id = Auth::user()->emp_id;
        $lockFinancialYearForm = DB::table('lock_packages_and_transactions')->select('*')->first();
        $lock_year_date = date('Y-m-d', strtotime($lockFinancialYearForm->lock_date));

        if ($ids && is_array($ids)) {
            // Fetch records to be deleted
            $recordsToDelete = DB::table('student_transport_fee')
                ->whereIn('cms_id', $ids)
                ->where('month', '>', $lock_year_date)
                ->get();

            if ($recordsToDelete->isNotEmpty()) {
                // Prepare data for insertion into the history table
                $historyData = [];
                foreach ($recordsToDelete as $record) {
                    $recordArray = (array) $record; // Convert object to array
                    $recordArray['entry_user'] = $emp_id; // Add user info
                    $recordArray['entry_date'] = date('Y-m-d H:i:s'); // Add timestamp
                    $recordArray['action'] = 'delete'; // Specify action
                    $historyData[] = $recordArray;
                }

                // Insert all records into the history table
                DB::table('student_transport_fee_history')->insert($historyData);

                // Delete the records from the original table
                DB::table("student_transport_fee")
                    // ->where('student_id', $student_id)
                    ->whereIn('cms_id', $ids)
                    ->where('month', '>', $lock_year_date)
                    ->delete();
            }
        }
        // dd($data);
        return redirect()->back()->with('success', 'Deleted Successfully.');
    }

    public function hostel_account_deleteRecords(Request $request)
    {
        $ids = $request->input('ids'); // Retrieve selected cms_id values
        $emp_id = Auth::user()->emp_id;
        $lockFinancialYearForm = DB::table('lock_packages_and_transactions')->select('*')->first();
        $lock_year_date = date('Y-m-d', strtotime($lockFinancialYearForm->lock_date));

        // Fetch records to be deleted
        $recordsToDelete = DB::table('student_hostel_fee')
            ->whereIn('rowid', $ids)
            ->where('month', '>', $lock_year_date)
            ->get();

        if ($recordsToDelete->isNotEmpty()) {
            // Prepare data for insertion into the history table
            $historyData = [];
            foreach ($recordsToDelete as $record) {
                $recordArray = (array) $record; // Convert object to array
                $recordArray['entry_user'] = $emp_id; // Add user info
                $recordArray['entry_date'] = date('Y-m-d H:i:s'); // Add timestamp
                $recordArray['action'] = 'delete'; // Specify action
                $historyData[] = $recordArray;
            }

            // Insert all records into the history table
            DB::table('student_hostel_fee_history')->insert($historyData);

            // Delete the records from the original table
            DB::table("student_hostel_fee")
                // ->where('student_id', $student_id)
                ->whereIn('rowid', $ids)
                ->where('month', '>', $lock_year_date)
                ->delete();
        }

        return redirect()->back()->with('success', 'Hostel package Deleted successfully.');
    }

    public function transport_account_deleteRecords_extra(Request $request)
    {
        $ids = $request->input('ids'); // Retrieve selected cms_id values
        $emp_id = Auth::user()->emp_id;
        $lockFinancialYearForm = DB::table('lock_packages_and_transactions')->select('*')->first();
        $lock_year_date = date('Y-m-d', strtotime($lockFinancialYearForm->lock_date));

        // Fetch records to be deleted
        $recordsToDelete = DB::table('student_extra_transport_fee')
            ->whereIn('cms_id', $ids)
            ->where('transaction_date', '>', $lock_year_date)
            ->get();

        if ($recordsToDelete->isNotEmpty()) {
            // Prepare data for insertion into the history table
            $historyData = [];
            foreach ($recordsToDelete as $record) {
                $recordArray = (array) $record; // Convert object to array
                $recordArray['entry_user'] = $emp_id; // Add user info
                $recordArray['entry_date'] = date('Y-m-d H:i:s'); // Add timestamp
                $recordArray['action'] = 'delete'; // Specify action
                $historyData[] = $recordArray;
            }

            // Insert all records into the history table
            DB::table('student_extra_transport_fee_history')->insert($historyData);

            // Delete the records from the original table
            DB::table("student_extra_transport_fee")
                // ->where('student_id', $student_id)
                ->whereIn('cms_id', $ids)
                ->where('transaction_date', '>', $lock_year_date)
                ->delete();
        }
        return redirect()->back()->with('success', 'Transport package Deleted successfully!');
    }

    public function hostel_account_deleteRecords_extra(Request $request)
    {
        $ids = $request->input('ids'); // Retrieve selected cms_id values
        $emp_id = Auth::user()->emp_id;
        $lockFinancialYearForm = DB::table('lock_packages_and_transactions')->select('*')->first();
        $lock_year_date = date('Y-m-d', strtotime($lockFinancialYearForm->lock_date));


        // Fetch records to be deleted
        $recordsToDelete = DB::table('student_extra_hostel_fee')
            ->whereIn('cms_id', $ids)
            ->where('transaction_date', '>', $lock_year_date)
            ->get();

        if ($recordsToDelete->isNotEmpty()) {
            // Prepare data for insertion into the history table
            $historyData = [];
            foreach ($recordsToDelete as $record) {
                $recordArray = (array) $record; // Convert object to array
                $recordArray['entry_user'] = $emp_id; // Add user info
                $recordArray['entry_date'] = date('Y-m-d H:i:s'); // Add timestamp
                $recordArray['action'] = 'delete'; // Specify action
                $historyData[] = $recordArray;
            }

            // Insert all records into the history table
            DB::table('student_extra_hostel_fee_history')->insert($historyData);

            // Delete the records from the original table
            DB::table("student_extra_hostel_fee")
                // ->where('student_id', $student_id)
                ->whereIn('cms_id', $ids)
                ->where('transaction_date', '>', $lock_year_date)
                ->delete();
        }
        return redirect()->back()->with('success', 'Hostel package Deleted successfully.');
    }


    public function transport_account_update_fee_extra(Request $request)
    {
        $feeData = $request->input('feeData');
        $emp_id = Auth::user()->emp_id;

        // Fetch lock date for the financial year
        $lockFinancialYearForm = DB::table('lock_packages_and_transactions')->select('*')->first();
        $lock_year_date = date('Y-m-d', strtotime($lockFinancialYearForm->lock_date));

        if (!empty($feeData)) {
            foreach ($feeData as $item) {
                $month = date('Y-m-d', strtotime($item['transaction_date'] ?? 'now'));

                $commonData = [
                    'student_id' => $request->student_id,
                    'semester_id' => $item['semester_id'],
                    'narration' => $item['narration'],
                    'detail_account_id' => $item['detail_account_id'],
                    'transaction_date' => $month,
                    'dr' => $item['dr'] ?? 0,
                    'cr' => $item['cr'] ?? 0,
                    'entry_user' => $emp_id,
                    'entry_date' => date('Y-m-d'),
                ];

                $historyData = $commonData + [
                    'action' => isset($item['cms_row_id']) ? 'update' : 'insert',
                    'update_user' => $emp_id,
                    'update_date' => date('Y-m-d H:i:s')
                ];

                if (isset($item['cms_row_id'])) {
                    // Update record
                    $updatedRows = DB::table('student_extra_transport_fee')
                        ->where('transaction_date', '>', $lock_year_date)
                        ->where('cms_id', $item['cms_row_id'])
                        ->update($commonData); // Exclude 'action'

                    if ($updatedRows) {
                        DB::table('student_extra_transport_fee_history')->insert($historyData);
                    }
                    // else {
                    //     // Handle case where update fails due to locked date
                    //     return response()->json([
                    //         'status' => 'error',
                    //         'message' => "The record is locked or could not be updated."
                    //     ], 200);
                    // }
                } else {
                    // Check if the month is within the valid range
                    if ($month > $lock_year_date) {
                        // Insert new record
                        DB::table('student_extra_transport_fee')->insert($commonData); // Exclude 'action'
                        DB::table('student_extra_transport_fee_history')->insert($historyData); // Include 'action'
                    } else {
                        // Handle case where insertion is blocked due to lock
                        return response()->json([
                            'status' => 'error',
                            'message' => "The month is locked for updates."
                        ], 200);
                    }
                }
            }

            return response()->json([
                'status' => 'success',
                'message' => 'Records have been successfully updated or inserted.',
            ], 200);
        } else {
            return response()->json([
                'status' => 'error',
                'message' => 'No data provided.',
            ], 400); // Bad Request
        }
    }


    public function hostel_account_update_fee_extra(Request $request)
    {
        $feeData = $request->input('feeData');
        $emp_id = Auth::user()->emp_id;

        // Fetch lock date for the financial year
        $lockFinancialYearForm = DB::table('lock_packages_and_transactions')->select('*')->first();
        $lock_year_date = date('Y-m-d', strtotime($lockFinancialYearForm->lock_date));

        if (!empty($feeData)) {
            foreach ($feeData as $item) {
                $month = date('Y-m-d', strtotime($item['transaction_date'] ?? 'now'));

                $commonData = [
                    'student_id' => $request->student_id,
                    'semester_id' => $item['semester_id'],
                    'narration' => $item['narration'],
                    'detail_account_id' => $item['detail_account_id'],
                    'transaction_date' => $month,
                    'dr' => $item['dr'] ?? 0,
                    'cr' => $item['cr'] ?? 0,
                    'entry_user' => $emp_id,
                    'entry_date' => date('Y-m-d'),
                ];

                $historyData = $commonData + [
                    'action' => isset($item['cms_row_id']) ? 'update' : 'insert',
                    'update_user' => $emp_id,
                    'update_date' => date('Y-m-d H:i:s')
                ];

                if (isset($item['cms_row_id'])) {
                    // Update record
                    $updatedRows = DB::table('student_extra_hostel_fee')
                        ->where('transaction_date', '>', $lock_year_date)
                        ->where('cms_id', $item['cms_row_id'])
                        ->update($commonData); // Exclude 'action'

                    if ($updatedRows) {
                        DB::table('student_extra_hostel_fee_history')->insert($historyData);
                    }
                    // else {
                    //     // Handle case where update fails due to locked date
                    //     return response()->json([
                    //         'status' => 'error',
                    //         'message' => "The record is locked or could not be updated."
                    //     ], 200);
                    // }
                } else {
                    // Check if the month is within the valid range
                    if ($month > $lock_year_date) {
                        // Insert new record
                        DB::table('student_extra_hostel_fee')->insert($commonData); // Exclude 'action'
                        DB::table('student_extra_hostel_fee_history')->insert($historyData); // Include 'action'
                    } else {
                        // Handle case where insertion is blocked due to lock
                        return response()->json([
                            'status' => 'error',
                            'message' => "The month is locked for updates."
                        ], 200);
                    }
                }
            }

            return response()->json([
                'status' => 'success',
                'message' => 'Records have been successfully updated or inserted.',
            ], 200);
        } else {
            return response()->json([
                'status' => 'error',
                'message' => 'No data provided.',
            ], 400); // Bad Request
        }
    }

    public function student_ledger(Request $request)
    {
        $this->SearchStudentRequestSession($request);
        $submitbtn = session('submitbtn'); // 'submitbtn' ki value retrieve karna
        $searchStudent = session('search_student');
        $data = "";
        $student_id = isset($request->search_student) ? $request->search_student : $searchStudent;
        // dd($student_id);

        $student_id = "";
        $search_message = true;
        $SubmitBtn = isset($request->submitbtn) ? $request->submitbtn : $submitbtn;
        if (isset($SubmitBtn)) {
            // Validation
            if (!isset($searchStudent)) {

                $validator = Validator::make(
                    $request->all(),
                    [
                        'search_student' => 'required',
                    ],
                    [
                        'search_student.required' => 'This Field is Required'
                    ]
                );

                // Return the message
                if ($validator->fails()) {
                    return Redirect::back()->withErrors($validator);
                }
            }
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

            // dd( $data);
        }
        if ($data != "") {
            $show_all_view = true;
        } else {
            $show_all_view = false;
        }
        $comine_balance = DB::select("select 'Account Fee' as Description,nvl(sum(dr),0)-nvl(sum(cr),0) Balance
        from student_ledger
        where student_id='" . $student_id . "'
        and '" . $student_id . "' is not null
        union all
        select 'Hostel Fee' as Description,nvl(sum(dr),0)-nvl(sum(cr),0) Balance
        from student_hostel_ledger
        where student_id='" . $student_id . "'
        and '" . $student_id . "' is not null
        union all
        select 'Transport Fee' as Description,nvl(sum(dr),0)-nvl(sum(cr),0) Balance
        from student_transport_ledger
        where student_id='" . $student_id . "'
        and '" . $student_id . "' is not null");

        $comine_balance = fetchLowercaseResults($comine_balance);





        //        dd($comine_balance);
        return view('student_center.accounts.student_ledger', compact(
            'data',
            'student_id',
            'show_all_view',
            'search_message',
            'comine_balance'
        ));
    }

    public function student_ledger_pdf_fee_ledger($id)
    {
        $student_id = decrypt($id);

        // 1. Fetch Basic Data
        $university = DB::table('universities')->select('name', 'logo')->where('id', 1)->first();
        // Assuming fetchLowercaseResults is a helper function you use:
        if (function_exists('fetchLowercaseResults')) {
            $university = fetchLowercaseResults($university);
        }

        // Define Logo Path and Colors
        $logo = public_path($university->logo ?? '');
        $corporate_blue = [39, 93, 138];
        $light_gray = [240, 240, 240];

        // 2. Data Queries
        $merged_data = collect();
        if (isset($student_id)) {
            // ---------------- FIRST QUERY (student_ledger) ----------------
            $fee_ledger_list = DB::select("
            SELECT transaction_date, transaction_id, voucher_type AS type, narration, offer_type, semester_id,
            (SELECT semester_name FROM semesters WHERE semester_id = a.semester_id) AS semester,
            detail_account_id,
            (SELECT detail_account_title FROM detail_chart_of_accounts WHERE detail_account_id = a.detail_account_id) AS account,
            dr, cr,
            SUM(IFNULL(dr,0) - IFNULL(cr,0)) OVER (ORDER BY transaction_date ASC, semester_id, transaction_id, detail_account_id, narration, offer_type, dr, cr) AS balance
            FROM student_ledger a WHERE student_id = :student_id AND offer_type IS NULL ORDER BY transaction_date ASC", ['student_id' => $student_id]);

            // ---------------- SECOND QUERY (students_installment_v) ----------------
            $students_installment_v_list = DB::select("
            SELECT transaction_date, transaction_id,
            (SELECT detail_account_title FROM detail_chart_of_accounts WHERE detail_account_id = a.detail_account_id) AS account,
            (SELECT semester_name FROM semesters WHERE semester_id = a.semester_id) AS semester,
            '' AS type, dr, cr, offer_type, narration
            FROM students_installment_v a WHERE student_id = :student_id ORDER BY transaction_date ASC", ['student_id' => $student_id]);

            // ---------------- THIRD QUERY (student_course_registration) ----------------
            $course_data_list = DB::select("
            SELECT trans_date AS transaction_date, transaction_id,
            (SELECT detail_account_title FROM detail_chart_of_accounts WHERE detail_account_id = a.detail_account_id) AS account,
            (SELECT semester_name FROM semesters WHERE semester_id = a.semester_id) AS semester,
            'RFV' AS type, amount AS dr, '' AS cr,
            (SELECT course_title FROM courses WHERE course_id = a.course_id) AS narration,
            (SELECT offer_type FROM course_offering WHERE offer_id = a.base_offer_id) AS offer_type
            FROM student_course_registeration a WHERE student_id = :student_id AND IFNULL(amount, 0) != 0 ORDER BY trans_date ASC", ['student_id' => $student_id]);

            // MERGE ALL
            $merged_data = collect($fee_ledger_list)
                ->merge($students_installment_v_list)
                ->merge($course_data_list)
                ->sortBy('transaction_date');
        }
        // Assuming fetchLowercaseResults is a helper function you use:
        if (function_exists('fetchLowercaseResults')) {
            $merged_data = fetchLowercaseResults($merged_data);
        }


        // 3. User & Student Meta Data
        $userprofile = session()->get('userinfo');
        $login_username = $userprofile->emp_name ?? 'N/A';

        $data = DB::table('students_enrollment_report')->where('student_id', $student_id)->first();

        // Assuming fetchLowercaseResults is a helper function you use:
        if (function_exists('fetchLowercaseResults')) {
            $data = fetchLowercaseResults($data);
        }

        if (!$data) {
            $data = (object)[
                'gender' => '',
                'student_name' => 'STUDENT NOT FOUND',
                'father_name' => 'N/A',
                'project' => 'N/A',
                'faculty' => 'N/A',
                'program' => 'N/A',
                'student_id' => 'N/A',
                'reg_no' => 'N/A',
            ];
        }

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
            $data,
            $login_username,
            $logo,
            $university,
            $corporate_blue,
            $light_gray
        ) extends TCPDF {
            protected $reportData;
            protected $loginUsername;
            protected $logo;
            protected $university;
            protected $corporateBlue;
            protected $lightGray;

            public function __construct(
                $orientation = 'P',
                $unit = 'mm',
                $format = 'A4',
                $unicode = true,
                $encoding = 'UTF-8',
                $encryption = null,
                $diskcache = false,
                $tcpdf_HREF = false,
                $reportData = null,
                $login_username = '',
                $logo = '',
                $university = null,
                $corporate_blue = [],
                $light_gray = []
            ) {
                parent::__construct($orientation, $unit, $format, $unicode, $encoding, $encryption, $diskcache, $tcpdf_HREF);

                $this->reportData = $reportData;
                $this->loginUsername = $login_username;
                $this->logo = $logo;
                $this->university = $university;
                $this->corporateBlue = $corporate_blue;
                $this->lightGray = $light_gray;
            }

            // -----------------------------------------------------------------------

            public function Header()
            {
                $data = $this->reportData;
                $login_username = $this->loginUsername;
                $logo = $this->logo;
                $university = $this->university;
                $corporate_blue = $this->corporateBlue;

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
                $this->Cell(0, 5, $data->project ?? '', 0, 1, 'L', 0, '', 0);

                // Faculty & Program
                $this->SetFont('times', 'I', 10);
                $this->SetX(33);
                $this->Cell(0, 5, ($data->faculty ?? '') . ' | ' . ($data->program ?? ''), 0, 1, 'L', 0, '', 0);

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

                // 4. REPORT TITLE
                $this->SetY($header_line_y + 1.5);
                $this->SetFont('helvetica', 'B', 14);
                $this->SetTextColor(0, 0, 0);
                $this->Cell(0, 5, 'STUDENT FEE LEDGER', 0, 1, 'C', 0, '', 0);
                $this->Ln(2);

                // 5. STUDENT DETAILS (IN A BOX)
                $box_start_y = $this->GetY();
                $box_height = 14;
                $box_end_y = $box_start_y + $box_height;
                $box_border_style = ['all' => ['width' => 0.4, 'color' => $corporate_blue]];
                $label_w = 20;
                $value_w_id = 45;
                $col_gap = 5;
                $col_width_left = $label_w + $value_w_id;
                $col_width_right = $writable_width - $col_width_left - $col_gap;

                $this->Rect($margin_left, $box_start_y, $writable_width, $box_height, 'D', $box_border_style);

                // Horizontal mid-line
                $mid_y = $box_start_y + 7;
                $this->SetLineStyle(['width' => 0.2, 'color' => [150, 150, 150]]);
                $this->Line($margin_left, $mid_y, $page_width - $margin_right, $mid_y);

                // Vertical Line (Stops at mid-y to exclude the Name: row)
                $this->Line($margin_left + $col_width_left + ($col_gap / 2), $box_start_y, $margin_left + $col_width_left + ($col_gap / 2), $mid_y);

                $this->SetY($box_start_y + 1);
                $this->SetFont('helvetica', '', 10);

                $s_name = ($data->gender === "Female")
                    ? ($data->student_name ?? '') . " D/O " . ($data->father_name ?? '')
                    : ($data->student_name ?? '') . " S/O " . ($data->father_name ?? '');

                // Row 1 (Student ID & Enrollment)
                $this->SetX($margin_left + 1);
                $this->SetFont('helvetica', 'B', 9);
                $this->Cell($label_w, 5, 'Student ID:', 0, 0, 'L', 0, '', 0);
                $this->SetFont('helvetica', '', 9);
                $this->Cell($value_w_id, 5, ($data->student_id ?? ''), 0, 0, 'L', 0, '', 0);

                $this->SetX($margin_left + $col_width_left + $col_gap + 1);
                $this->SetFont('helvetica', 'B', 9);
                $this->Cell($label_w, 5, 'Enrollment:', 0, 0, 'L', 0, '', 0);
                $this->SetFont('helvetica', '', 9);
                $this->Cell($col_width_right - $label_w - 2, 5, ($data->reg_no ?? ''), 0, 1, 'L', 0, '', 0);

                // Row 2 (Name)
                $this->SetY($mid_y + 1);
                $this->SetX($margin_left + 1);
                $this->SetFont('helvetica', 'B', 9);
                $this->Cell($label_w, 5, 'Name:', 0, 0, 'L', 0, '', 0);
                $this->SetFont('helvetica', '', 9);
                $this->Cell($writable_width - $label_w - 2, 5, $s_name, 0, 1, 'L', 0, '', 0);

                $this->Ln(4);

                // Reset fill color for table header
                $this->SetFillColor(255, 255, 255);

                // ** TABLE HEADER **
                // Col Widths: [Trans Date (20), Trans ID (15), Account (30), Sem. (12), Narration (78), Dr (15), Cr (15), Balance (15)] -> Total 200mm
                $col_widths = [20, 15, 30, 12, 78, 15, 15, 15];
                $col_names = ["Trans Date", "Trans ID", "Account", "Sem.", "Narration", "Dr", "Cr", "Balance"];
                $col_aligns = ["C", "C", "L", "C", "L", "L", "L", "L"];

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
                    // Ensure all header cells start at the same Y
                    $this->MultiCell($w, 7, $col_names[$key], $header_border_style, $col_aligns[$key], 1, 0, $start_x, $y_header_start, true, 0, false, true, 7, 'M', true);
                    $start_x += $w;
                }
                $this->Ln(7);

                $this->SetTextColor(0, 0, 0);
                $this->SetFillColor(255, 255, 255);
            }

            public function Footer()
            {
                $corporate_blue = $this->corporateBlue;

                $page_width = 210;
                $margin_left = 5;
                $writable_width = $page_width - ($margin_left * 2);

                // 1. Signature Box Dimensions and Positioning
                $col_width = $writable_width / 4;
                $box_height = 16;
                $box_start_y = -35;

                $internal_border_style = ['R' => ['width' => 0.2, 'color' => [150, 150, 150]]];
                $labels = ["PREPARED BY", "CHECKED BY", "VERIFIED BY", "AUDITOR/APPROVER"];

                $this->SetY($box_start_y);
                $this->SetX($margin_left);
                $box_border_style = ['all' => ['width' => 0.4, 'color' => $corporate_blue]];
                $this->Rect($margin_left, $this->GetY(), $writable_width, $box_height, 'D', $box_border_style);

                // 2. Draw Header/Label Row
                $label_height = 5;
                $this->SetY($box_start_y + 1);
                $this->SetFont('helvetica', 'B', 8);
                $this->SetTextColor(0, 0, 0);
                $this->SetFillColor(240, 240, 240);

                for ($i = 0; $i < 4; $i++) {
                    $border = ($i < 3) ? $internal_border_style : 0;
                    $this->SetX($margin_left + ($col_width * $i));
                    $this->Cell($col_width, $label_height, $labels[$i], $border, 0, 'C', 1, '', 0, false, 'T', 'M');
                }
                $this->Ln();

                // 3. Draw Signature Line Row
                $line_y = $this->GetY() + 4;
                $this->SetY($box_start_y + 1 + $label_height + 1);

                for ($i = 0; $i < 4; $i++) {
                    $current_x = $margin_left + ($col_width * $i);
                    $line_start_x = $current_x + 5;
                    $line_end_x = $current_x + $col_width - 5;
                    $this->SetLineStyle(['width' => 0.3, 'color' => [0, 0, 0]]);
                    $this->Line($line_start_x, $line_y, $line_end_x, $line_y);
                }

                // 4. Footer Message & Generated On Time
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
        $pdf->SetTitle('Student Fee Ledger - ' . ($data->student_id ?? 'N/A'));
        $pdf->SetSubject('Fee Ledger');

        // Set Left and Right Margins to 5mm
        $pdf->SetMargins(5, 76, 5);
        $pdf->SetAutoPageBreak(TRUE, 40);
        $pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

        $pdf->AddPage();

        // =========================================================
        // MAIN TABLE BODY
        // =========================================================

        // Col Widths: [Trans Date (20), Trans ID (15), Account (30), Sem. (12), Narration (78), Dr (15), Cr (15), Balance (15)] -> Total 200mm
        $w1 = 20;
        $w2 = 15;
        $w3 = 30;
        $w4 = 12;
        $w5 = 78;
        $w6 = 15;
        $w7 = 15;
        $w8 = 15;

        $margin_left = 5;

        // Border style for data rows
        $data_border_style = [
            'T' => ['width' => 0.1, 'color' => [150, 150, 150]],
            'B' => ['width' => 0.2, 'color' => [100, 100, 100]], // Slightly thicker bottom border
            'L' => ['width' => 0.1, 'color' => [150, 150, 150]],
            'R' => ['width' => 0.1, 'color' => [150, 150, 150]]
        ];

        // Loop Variables
        $dr_total = 0;
        $cr_total = 0;
        $running_balance = 0;
        $row_count = 0;

        // Set Font for Data Rows
        $pdf->SetFont('helvetica', '', 8);

        foreach ($merged_data as $item) {
            $row_count++;

            $fill_color = ($row_count % 2 == 0) ? $light_gray : [255, 255, 255];
            $fill = ($row_count % 2 == 0) ? 1 : 0;
            $pdf->SetFillColor($fill_color[0], $fill_color[1], $fill_color[2]);

            $debit = (float)($item->dr ?? 0);
            $credit = (float)($item->cr ?? 0);

            $dr_total += $debit;
            $cr_total += $credit;
            $running_balance += $debit - $credit;

            // Narration Cleanup logic
            $description = $item->narration;
            if (str_contains($description, '00:00:00') && class_exists('\Carbon\Carbon') && preg_match('/\d{4}-\d{2}-\d{2}/', $description, $matches)) {
                $formattedDate = Carbon\Carbon::parse($matches[0])->format('d-M-Y');
                $description = str_replace($matches[0] . ' 00:00:00', $formattedDate, $description);
            }

            $dr_cr = ($running_balance < 0) ? "Cr" : "Dr";
            $balance = abs($running_balance);

            // --- Calculate Row Height ---
            $pdf->SetFont('helvetica', '', 8);
            $narration_height = $pdf->getStringHeight($w5 - 1, $description, false, true, '', 0);
            $account_height = $pdf->getStringHeight($w3 - 1, $item->account ?? '', false, true, '', 0);
            $row_height = max(6, $narration_height, $account_height) + 1;

            // Check for page break using the public wrapper
            $pdf->PublicCheckPageBreak($row_height);

            $x = $margin_left;
            $y_start = $pdf->GetY();


            // 1. Trans Date
            $pdf->MultiCell($w1, $row_height, date('d-M-Y', strtotime($item->transaction_date)), $data_border_style, 'C', $fill, 0, $x, $y_start, true, 0, false, true, $row_height, 'M');
            $x += $w1;

            // 2. Trans ID
            $pdf->MultiCell($w2, $row_height, ($item->transaction_id ?? ''), $data_border_style, 'C', $fill, 0, $x, $y_start, true, 0, false, true, $row_height, 'M');
            $x += $w2;

            // 3. Account
            $pdf->MultiCell($w3, $row_height, ($item->account ?? ''), $data_border_style, 'L', $fill, 0, $x, $y_start, true, 0, false, true, $row_height, 'M');
            $x += $w3;

            // 4. Semester
            $pdf->MultiCell($w4, $row_height, ($item->semester ?? ''), $data_border_style, 'C', $fill, 0, $x, $y_start, true, 0, false, true, $row_height, 'M');
            $x += $w4;

            // 5. Narration
            $pdf->MultiCell($w5, $row_height, ($description ?? ''), $data_border_style, 'L', $fill, 0, $x, $y_start, true, 0, false, true, $row_height, 'M');
            $x += $w5;

            // 6. Dr
            $pdf->MultiCell($w6, $row_height, ($debit > 0 ? number_format($debit) : '-'), $data_border_style, 'L', $fill, 0, $x, $y_start, true, 0, false, true, $row_height, 'M');
            $x += $w6;

            // 7. Cr
            $pdf->MultiCell($w7, $row_height, ($credit > 0 ? number_format($credit) : '-'), $data_border_style, 'L', $fill, 0, $x, $y_start, true, 0, false, true, $row_height, 'M');
            $x += $w7;

            // 8. Balance
            $pdf->SetFont('helvetica', 'B', 8);
            $pdf->MultiCell($w8, $row_height, number_format($balance) . ' ' . $dr_cr, $data_border_style, 'L', $fill, 1, $x, $y_start, true, 0, false, true, $row_height, 'M');
            $pdf->SetFont('helvetica', '', 8);
        }

        // --- GRAND TOTAL ROW ---
        $total_row_height = 7;
        $x = $margin_left;
        $y_start = $pdf->GetY();

        // --- GRAND TOTAL ROW ---
        $total_border_style = ['all' => ['width' => 0.5, 'color' => [0, 0, 0]]];
        $total_fill_color = [220, 220, 220];
        $colspan_width = $w1 + $w2 + $w3 + $w4 + $w5;

        $pdf->SetFillColor($total_fill_color[0], $total_fill_color[1], $total_fill_color[2]);
        $pdf->SetFont('helvetica', 'B', 9);
        $pdf->SetTextColor(0, 0, 0);

        $x = $margin_left;
        $y_start = $pdf->GetY();
        $line_height = $total_row_height;

        // 1. Colspan (GRAND TOTAL:)
        $pdf->MultiCell($colspan_width, $line_height, 'GRAND TOTAL:', 1, 'L', 1, 0, $x, $y_start, true, 0, false, true, $line_height, 'M');
        $x += $colspan_width;

        // 2. Dr Total
        $pdf->MultiCell($w6, $line_height, number_format($dr_total), 1, 'L', 1, 0, $x, $y_start, true, 0, false, true, $line_height, 'M');
        $x += $w6;

        // 3. Cr Total
        $pdf->MultiCell($w7, $line_height, number_format($cr_total), 1, 'L', 1, 0, $x, $y_start, true, 0, false, true, $line_height, 'M');
        $x += $w7;

        // 4. Final Balance
        $final_balance_text = number_format(abs($running_balance)) . ' ' . (($running_balance < 0) ? "Cr" : "Dr");
        $pdf->MultiCell($w8, $line_height, $final_balance_text, 1, 'L', 1, 1, $x, $y_start, true, 0, false, true, $line_height, 'M');

        // --- NEECHEY JUGAAR HUE WE HAI: I have draw a manual bottom line across the entire Grand Total row ---
        $pdf->SetLineStyle(['width' => 0.5, 'color' => [0, 0, 0]]);
        $pdf->Line($margin_left, $y_start + $line_height, $margin_left + $w1 + $w2 + $w3 + $w4 + $w5 + $w6 + $w7 + $w8, $y_start + $line_height);


        // Output PDF
        $pdf->Output('Fee_Ledger-' . $student_id . '.pdf', 'I');
    }


    //     public function student_ledger_pdf_fee_ledger($id)
    //     {
    //         $student_id = decrypt($id);
    //         // dd($student_id);
    //                   if (isset($student_id)) {
    //                                             // ---------------- FIRST QUERY (student_ledger) ----------------
    //                                             $fee_ledger_list = DB::select(
    //                                                 "
    //     SELECT
    //         transaction_date,
    //         transaction_id,
    //         voucher_type AS type,
    //         narration,
    //         offer_type,
    //         semester_id,
    //         (SELECT semester_name FROM semesters WHERE semester_id = a.semester_id)
    // AS semester,
    //         detail_account_id,
    //         (SELECT detail_account_title FROM detail_chart_of_accounts WHERE detail_account_id = a.detail_account_id) AS account,
    //         dr,
    //         cr,
    //         SUM(IFNULL(dr,0) - IFNULL(cr,0)) OVER (
    //             ORDER BY transaction_date ASC, semester_id, transaction_id, detail_account_id, narration, offer_type, dr, cr
    //         ) AS balance
    //     FROM student_ledger a
    //     WHERE student_id = :student_id
    //     AND offer_type IS NULL
    //     ORDER BY transaction_date ASC
    // ",
    //                                                 ['student_id' => $student_id],
    //                                             );

    //                                             $fee_ledger_list = fetchLowercaseResults($fee_ledger_list);

    //                                             // ---------------- SECOND QUERY (students_installment_v) ----------------
    //                                             $students_installment_v_list = DB::select(
    //                                                 "
    //                 SELECT
    //                     transaction_date,
    //                     transaction_id,
    //                     (SELECT detail_account_title FROM detail_chart_of_accounts WHERE detail_account_id = a.detail_account_id) AS account,
    //                     (SELECT semester_name FROM semesters WHERE semester_id = a.semester_id) AS semester,
    //                     '' AS type,
    //                     dr,
    //                     cr,
    //                     offer_type,
    //                     narration
    //                 FROM students_installment_v a
    //                 WHERE student_id = :student_id
    //                 ORDER BY transaction_date ASC
    //             ",
    //                                                 ['student_id' => $student_id],
    //                                             );

    //                                             $students_installment_v_list = fetchLowercaseResults(
    //                                                 $students_installment_v_list,
    //                                             );

    //                                             // ---------------- THIRD QUERY (student_course_registration) ----------------
    //                                             $course_data_list = DB::select(
    //                                                 "
    //                 SELECT
    //                     trans_date AS transaction_date,
    //                     transaction_id,
    //                     (SELECT detail_account_title FROM detail_chart_of_accounts WHERE detail_account_id = a.detail_account_id) AS account,
    //                     (SELECT semester_name FROM semesters WHERE semester_id = a.semester_id) AS semester,
    //                     'RFV' AS type,
    //                     amount AS dr,
    //                     '' AS cr,
    //                     (SELECT course_title FROM courses WHERE course_id = a.course_id) AS narration,
    //                     (SELECT offer_type FROM course_offering WHERE offer_id = a.base_offer_id) AS offer_type
    //                 FROM student_course_registeration a
    //                 WHERE student_id = :student_id
    //                 AND IFNULL(amount, 0) != 0
    //                 ORDER BY trans_date ASC
    //             ",
    //                                                 ['student_id' => $student_id],
    //                                             );

    //                                             $course_data_list = fetchLowercaseResults($course_data_list);

    //                                             // ---------------- MERGE ALL ----------------
    //                                             $merged_data = collect($fee_ledger_list)
    //                                                 ->merge($students_installment_v_list)
    //                                                 ->merge($course_data_list)
    //                                                 ->sortBy('transaction_date');
    //                                         } else {
    //                                             $merged_data = collect();
    //                                         }
    //                                           $merged_data = fetchLowercaseResults($merged_data);
    //         $dr_total = 0;
    //         $cr_total = 0;
    //         $running_balance = 0; // Initialize the running balance
    //         //Trial
    //         //Get Student Data
    //         //Get Student Data
    //         // set document information
    //         //AR
    //         //***SET HEADER***
    //         $userprofile = session()->get('userinfo');
    //         $login_username = $userprofile->emp_name;
    //         $data = DB::table('students_enrollment_report')->where('student_id', $student_id)->first();
    //         $data = fetchLowercaseResults($data);
    //         PDF::setHeaderCallback(function ($pdf) use ($data, $login_username) {

    //             PDF::SetFont('times', '', 9);
    //             PDF::Text(145, 43, "From the Desk of");
    //             PDF::SetFont('times', 'B', 9);
    //             PDF::Text(169, 43, $login_username);
    //             // Set font
    //             // $userutl = url("/public/assets/images/payslip-logo.jpg");
    //             // PDF::Image($userutl, 48, 0, 20, 20, 'JPG', '', 'T', false, 0, '', false, false, 0, false, false, false);
    //             // PDF::SetXY(0, 0);

    //             PDF::SetFont('times', '', 18);
    //             PDF::Text(2, 3, "HAMDARD UNIVERSITY");

    //             PDF::SetFont('times', '', 10);
    //             PDF::Text(2, 10, "" . $data->project . "");

    //             PDF::SetFont('times', '', 10);
    //             PDF::Text(2, 14, "" . $data->faculty . "");

    //             PDF::SetFont('times', '', 10);
    //             PDF::Text(2, 18, "" . $data->program . "");

    //             PDF::SetFont('times', 'B', 13);
    //             PDF::Text(82, 24, "Student Fee Ledger");
    //             PDF::line(82, 30, 120, 30);

    //             PDF::SetFont('times', '', 10);
    //             PDF::Text(1, 33, "Enrollment No: " . $data->reg_no . "");

    //             PDF::SetFont('times', '', 10);
    //             PDF::Text(1, 38, "Student ID:       " . $data->student_id . " ");

    //             PDF::SetFont('times', '', 10);
    //             if ($data->gender == "Female") {
    //                 PDF::Text(1, 43, "Student Name:  " . $data->student_name . " D/O " . $data->father_name . "");
    //             } else {
    //                 PDF::Text(1, 43, "Student Name:  " . $data->student_name . " S/O " . $data->father_name . "");
    //             }




    //             $PgNo = "Page " . PDF::getAliasNumPage() . " of " . PDF::getAliasNbPages();
    //             PDF::SetFont('times', '', 9);
    //             PDF::Text(180, 5, " " . $PgNo . " ");

    //             PDF::SetFont('times', '', 9);
    //             PDF::Text(180, 9, " " . date('D d M Y') . "");

    //             PDF::SetFont('times', '', 9);
    //             PDF::Text(182, 13, "(" . date('h:m a') . ")");

    //             // $style2 = array('width' => 0.1, 'cap' => 'butt', 'join' => 'miter', 'dash' => 3, 'color' => array(0, 0, 0));
    //             // PDF::line(1, 51, 209, 51, $style2);

    //             PDF::SetFont('times', '', 8);

    //             $tbl = '<table border="1">
    //         <tr>
    //         <th align="start" width="60px"> TransDate</th>
    //         <th align="center" width="40px"> TransID</th>
    //         <th align="start" width="170px"> Account</th>
    //         <th align="start" width="115px"> Semester</th>
    //         <th align="start" width="180px"> Narration</th>
    //         <th align="right" width="50px"> Dr &nbsp;&nbsp;</th>
    //         <th align="right" width="50px"> Cr &nbsp;&nbsp;</th>
    //         <th align="right" width="70px"> Balance &nbsp;&nbsp;</th>
    //         </tr> </table>';

    //             $pdf->SetXY(5, 60);
    //             $pdf->writeHTMLCell(210, 8, 1, 52, $tbl, 0, 0, 0, true, 'C', true);

    //             // $style3 = array('width' => 0.1, 'cap' => 'butt', 'join' => 'miter', 'dash' => 3, 'color' => array(0, 0, 0));
    //             // PDF::line(1, 56, 215, 56, $style3);
    //             // Set font

    //             $pdf->SetY(-500);
    //             $pdf->SetFont('helvetica', 'I', 8);
    //             PDF::Cell(517, 1, 'Page ' . $pdf->getAliasNumPage() . '/' . $pdf->getAliasNbPages(), 0, false, 'C', 0, '', 0, false, 'T', 'M');
    //         });

    //         //***SET Footer***
    //         PDF::setFooterCallback(function ($pdf) {

    //             // Position at 15 mm from bottom
    //             $pdf->SetY(-15);
    //             // Set font
    //             $pdf->SetFont('helvetica', 'I', 8);
    //             // Page number
    //             $style28 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
    //             PDF::line(5, 285, 40, 285, $style28);

    //             PDF::SetFont('helvetica', 'R', 9);
    //             PDF::Text(11, 287, "Checked By");

    //             $style29 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
    //             PDF::line(65, 285, 100, 285, $style29);

    //             PDF::SetFont('helvetica', 'R', 9);
    //             PDF::Text(73, 287, "Prepared By");

    //             $style31 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
    //             PDF::line(125, 285, 160, 285, $style31);

    //             PDF::SetFont('helvetica', 'R', 9);
    //             PDF::Text(135, 287, "Verified By");

    //             $style16 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
    //             PDF::line(175, 285, 209, 285, $style16);

    //             PDF::SetFont('helvetica', 'R', 9);
    //             PDF::Text(190, 287, "Auditor");
    //         });
    //         //AR
    //         PDF::SetAuthor('HAMDARD UNIVERSITY');
    //         PDF::SetTitle('Student Fee Ledger');
    //         PDF::SetSubject('Student Fee Ledger');
    //         PDF::SetKeywords('TCPDF, PDF, example, test, guide');

    //         // set margins
    //         PDF::SetMargins(24, 57);
    //         // set auto page breaks
    //         PDF::SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

    //         // set image scale factor
    //         PDF::setImageScale(PDF_IMAGE_SCALE_RATIO);
    //         PDF::AddPage();

    //         PDF::SetFont('times', '', 8);
    //          $tbl = '<table border="1">';

    //         // Initialize variables before the loop
    //         $dr_total = 0;
    //         $cr_total = 0;
    //         $running_balance = 0; // MUST be initialized to 0
    //         $dr_cr = "";

    //         // For Fee Ledger
    //         foreach ($merged_data as $key => $item) {

    //             // Explicitly cast 'dr' and 'cr' to float to prevent "non-numeric value encountered"
    //             // This handles cases where $item->dr or $item->cr might be an empty string "" instead of NULL or a number.
    //             $debit = (float)($item->dr ?? 0);
    //             $credit = (float)($item->cr ?? 0);

    //             $dr_total += $debit;
    //             $cr_total += $credit;
    //             $running_balance += $debit - $credit; // Calculation is safe now

    //             // Get Semester Name
    //             $entry['description'] = $item->narration; // Default assignment

    //             if (
    //                 str_contains(
    //                     $item->narration,
    //                     '00:00:00',
    //                 )
    //             ) {
    //                 // Extract the date portion
    //                 if (
    //                     preg_match(
    //                         '/\d{4}-\d{2}-\d{2}/',
    //                         $item->narration,
    //                         $matches,
    //                     )
    //                 ) {
    //                     $formattedDate = \Carbon\Carbon::parse(
    //                         $matches[0],
    //                     )->format('d-M-Y');
    //                     // Replace the date with the formatted date
    //                     $entry['description'] = str_replace(
    //                         $matches[0] . ' 00:00:00',
    //                         $formattedDate,
    //                         $item->narration,
    //                     );
    //                 }
    //             }

    //             // Determine Dr/Cr status for the balance
    //             if ($running_balance < 0) {
    //                 $dr_cr = "Cr";
    //             } else {
    //                 $dr_cr = "Dr";
    //             }
    //             $balance = abs($running_balance);

    //             // Table row for the transaction
    //             $tbl .= '<tr>';
    //             $tbl .= '<td align="start" width="60px"> ' . date('d-M-y', strtotime($item->transaction_date)) . '</td>';
    //             $tbl .= '<td align="center" width="40px"> ' . $item->transaction_id . '</td>';
    //             $tbl .= '<td align="start" width="170px"> ' . $item->account . '</td>';
    //             $tbl .= ' <td align="start" width="115px"> ' . $item->semester . '</td>';
    //             $tbl .= ' <td align="start" width="180px"> ' . $entry['description'] . '</td>';
    //             // Use the type-cast values for formatting (they are guaranteed numbers)
    //             $tbl .= '<td align="right" width="50px"> ' . number_format($debit) . '&nbsp;&nbsp;</td>';
    //             $tbl .= '<td align="right" width="50px"> ' . number_format($credit) . '&nbsp;&nbsp;</td>';
    //             $tbl .= '<td align="right" width="70px">' . number_format($balance) . ' &nbsp;' . $dr_cr . '&nbsp;&nbsp;</td>';
    //             $tbl .= '</tr>';
    //         }

    //         // Total row
    //         $tbl .= '<tr>';
    //         $tbl .= '<td align="start" style="border-top: 1px solid black;"><strong>Total:</strong></td>';
    //         $tbl .= '<td align="center" style="border-top: 1px solid black;"></td>';
    //         $tbl .= '<td align="center" style="border-top: 1px solid black;"></td>';
    //         $tbl .= '<td align="center" style="border-top: 1px solid black;"></td>';
    //         $tbl .= '<td align="center" style="border-top: 1px solid black;"></td>';
    //         $tbl .= '<td align="right" colspan="" style="border-top: 1px solid black;"><strong>' . number_format($dr_total) . '</strong></td>';
    //         $tbl .= '<td align="right" style="border-top: 1px solid black;"><strong>' . number_format($cr_total) . '</strong></td>';
    //         $tbl .= '<td align="right" style="border-top: 1px solid black;"><strong></strong></td>';
    //         $tbl .= '</tr>';

    //         $tbl .= '</table>';

    //         PDF::SetXY(5, 60);
    //         PDF::writeHTMLCell(210, 8, 0, 57, $tbl, 0, 0, 0, true, 'C', true);

    //         PDF::Output('Fee_Ledger-' . $student_id . '.pdf', 'I');
    //         // Trial

    //     }


    public function student_ledger_sd_pdf_fee_ledger($id)
    {
        $student_id = decrypt($id);

        // 1. Fetch Basic Data
        $university = DB::table('universities')->select('name', 'logo')->where('id', 1)->first();
        // Assuming fetchLowercaseResults is a helper function you use:
        if (function_exists('fetchLowercaseResults')) {
            $university = fetchLowercaseResults($university);
        }

        // Define Logo Path and Colors
        $logo = public_path($university->logo ?? '');
        $corporate_blue = [39, 93, 138];
        $light_gray = [240, 240, 240];

        // 2. Data Queries
        $merged_data = collect();
        if (isset($student_id)) {
                       // ---------------- FIRST QUERY (student_ledger) ----------------
            $fee_ledger_list = DB::select("
            SELECT transaction_date, transaction_id, voucher_type AS type, narration, offer_type, semester_id,
            (SELECT semester_name FROM semesters WHERE semester_id = a.semester_id) AS semester,
            detail_account_id,
            (SELECT detail_account_title FROM detail_chart_of_accounts WHERE detail_account_id = a.detail_account_id) AS account,
            dr, cr,
            SUM(IFNULL(dr,0) - IFNULL(cr,0)) OVER (ORDER BY transaction_date ASC, semester_id, transaction_id, detail_account_id, narration, offer_type, dr, cr) AS balance
            FROM student_ledger a WHERE student_id = :student_id AND offer_type IS NULL ORDER BY transaction_date ASC", ['student_id' => $student_id]);

            // ---------------- SECOND QUERY (students_installment_v) ----------------
            $students_installment_v_list = DB::select("
            SELECT transaction_date, transaction_id,
            (SELECT detail_account_title FROM detail_chart_of_accounts WHERE detail_account_id = a.detail_account_id) AS account,
            (SELECT semester_name FROM semesters WHERE semester_id = a.semester_id) AS semester,
            '' AS type, dr, cr, offer_type, narration
            FROM students_installment_v a WHERE student_id = :student_id ORDER BY transaction_date ASC", ['student_id' => $student_id]);

            // ---------------- THIRD QUERY (student_course_registration) ----------------
            $course_data_list = DB::select("
            SELECT trans_date AS transaction_date, transaction_id,
            (SELECT detail_account_title FROM detail_chart_of_accounts WHERE detail_account_id = a.detail_account_id) AS account,
            (SELECT semester_name FROM semesters WHERE semester_id = a.semester_id) AS semester,
            'RFV' AS type, amount AS dr, '' AS cr,
            (SELECT course_title FROM courses WHERE course_id = a.course_id) AS narration,
            (SELECT offer_type FROM course_offering WHERE offer_id = a.base_offer_id) AS offer_type
            FROM student_course_registeration a WHERE student_id = :student_id AND IFNULL(amount, 0) != 0 ORDER BY trans_date ASC", ['student_id' => $student_id]);

            $security_deposit_data_list = DB::select("SELECT
                    a.transaction_date,
                    a.transaction_id,
                    a.narration,
                    a.semester_id,
                    a.dr,
                    a.cr,
                    s.semester_name AS semester,
                    s.semester_name AS class,
                    a.detail_account_id,
                    d.detail_account_title AS account,
                    SUM(IFNULL(a.dr, 0) - IFNULL(a.cr, 0)) OVER (
                        ORDER BY a.transaction_date,
                                a.semester_id,
                                a.transaction_id,
                                a.detail_account_id,
                                a.narration,
                                a.dr,
                                a.cr
                    ) AS balance
                FROM student_security_ledger a
                LEFT JOIN semesters s ON s.semester_id = a.semester_id
                LEFT JOIN detail_chart_of_accounts d ON d.detail_account_id = a.detail_account_id
                WHERE a.student_id = '$student_id'
                AND a.detail_account_id = 573
                AND a.ledger_type = 'Fee Related'
                ORDER BY a.transaction_date, a.semester_id, a.transaction_id, a.dr, a.cr;
            ");

            // Merge all data into a single collection
            $merged_data = collect($fee_ledger_list)
                ->merge($students_installment_v_list)
                ->merge($course_data_list)
                ->merge($security_deposit_data_list)
                ->sortBy('transaction_date');
        }
        // Assuming fetchLowercaseResults is a helper function you use:
        if (function_exists('fetchLowercaseResults')) {
            $merged_data = fetchLowercaseResults($merged_data);
        }


        // 3. User & Student Meta Data
        $userprofile = session()->get('userinfo');
        $login_username = $userprofile->emp_name ?? 'N/A';

        $data = DB::table('students_enrollment_report')->where('student_id', $student_id)->first();

        // Assuming fetchLowercaseResults is a helper function you use:
        if (function_exists('fetchLowercaseResults')) {
            $data = fetchLowercaseResults($data);
        }

        if (!$data) {
            $data = (object)[
                'gender' => '',
                'student_name' => 'STUDENT NOT FOUND',
                'father_name' => 'N/A',
                'project' => 'N/A',
                'faculty' => 'N/A',
                'program' => 'N/A',
                'student_id' => 'N/A',
                'reg_no' => 'N/A',
            ];
        }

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
            $data,
            $login_username,
            $logo,
            $university,
            $corporate_blue,
            $light_gray
        ) extends TCPDF {
            protected $reportData;
            protected $loginUsername;
            protected $logo;
            protected $university;
            protected $corporateBlue;
            protected $lightGray;

            public function __construct(
                $orientation = 'P',
                $unit = 'mm',
                $format = 'A4',
                $unicode = true,
                $encoding = 'UTF-8',
                $encryption = null,
                $diskcache = false,
                $tcpdf_HREF = false,
                $reportData = null,
                $login_username = '',
                $logo = '',
                $university = null,
                $corporate_blue = [],
                $light_gray = []
            ) {
                parent::__construct($orientation, $unit, $format, $unicode, $encoding, $encryption, $diskcache, $tcpdf_HREF);

                $this->reportData = $reportData;
                $this->loginUsername = $login_username;
                $this->logo = $logo;
                $this->university = $university;
                $this->corporateBlue = $corporate_blue;
                $this->lightGray = $light_gray;
            }

            // -----------------------------------------------------------------------

            public function Header()
            {
                $data = $this->reportData;
                $login_username = $this->loginUsername;
                $logo = $this->logo;
                $university = $this->university;
                $corporate_blue = $this->corporateBlue;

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
                $this->Cell(0, 5, $data->project ?? '', 0, 1, 'L', 0, '', 0);

                // Faculty & Program
                $this->SetFont('times', 'I', 10);
                $this->SetX(33);
                $this->Cell(0, 5, ($data->faculty ?? '') . ' | ' . ($data->program ?? ''), 0, 1, 'L', 0, '', 0);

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

                // 4. REPORT TITLE
                $this->SetY($header_line_y + 1.5);
                $this->SetFont('helvetica', 'B', 14);
                $this->SetTextColor(0, 0, 0);
                $this->Cell(0, 5, 'STUDENT FEE LEDGER WITH SECURITY DEPOSIT', 0, 1, 'C', 0, '', 0);
                $this->Ln(2);

                // 5. STUDENT DETAILS (IN A BOX)
                $box_start_y = $this->GetY();
                $box_height = 14;
                $box_end_y = $box_start_y + $box_height;
                $box_border_style = ['all' => ['width' => 0.4, 'color' => $corporate_blue]];
                $label_w = 20;
                $value_w_id = 45;
                $col_gap = 5;
                $col_width_left = $label_w + $value_w_id;
                $col_width_right = $writable_width - $col_width_left - $col_gap;

                $this->Rect($margin_left, $box_start_y, $writable_width, $box_height, 'D', $box_border_style);

                // Horizontal mid-line
                $mid_y = $box_start_y + 7;
                $this->SetLineStyle(['width' => 0.2, 'color' => [150, 150, 150]]);
                $this->Line($margin_left, $mid_y, $page_width - $margin_right, $mid_y);

                // Vertical Line (Stops at mid-y to exclude the Name: row)
                $this->Line($margin_left + $col_width_left + ($col_gap / 2), $box_start_y, $margin_left + $col_width_left + ($col_gap / 2), $mid_y);

                $this->SetY($box_start_y + 1);
                $this->SetFont('helvetica', '', 10);

                $s_name = ($data->gender === "Female")
                    ? ($data->student_name ?? '') . " D/O " . ($data->father_name ?? '')
                    : ($data->student_name ?? '') . " S/O " . ($data->father_name ?? '');

                // Row 1 (Student ID & Enrollment)
                $this->SetX($margin_left + 1);
                $this->SetFont('helvetica', 'B', 9);
                $this->Cell($label_w, 5, 'Student ID:', 0, 0, 'L', 0, '', 0);
                $this->SetFont('helvetica', '', 9);
                $this->Cell($value_w_id, 5, ($data->student_id ?? ''), 0, 0, 'L', 0, '', 0);

                $this->SetX($margin_left + $col_width_left + $col_gap + 1);
                $this->SetFont('helvetica', 'B', 9);
                $this->Cell($label_w, 5, 'Enrollment:', 0, 0, 'L', 0, '', 0);
                $this->SetFont('helvetica', '', 9);
                $this->Cell($col_width_right - $label_w - 2, 5, ($data->reg_no ?? ''), 0, 1, 'L', 0, '', 0);

                // Row 2 (Name)
                $this->SetY($mid_y + 1);
                $this->SetX($margin_left + 1);
                $this->SetFont('helvetica', 'B', 9);
                $this->Cell($label_w, 5, 'Name:', 0, 0, 'L', 0, '', 0);
                $this->SetFont('helvetica', '', 9);
                $this->Cell($writable_width - $label_w - 2, 5, $s_name, 0, 1, 'L', 0, '', 0);

                $this->Ln(4);

                // Reset fill color for table header
                $this->SetFillColor(255, 255, 255);

                // ** TABLE HEADER **
                // Col Widths: [Trans Date (20), Trans ID (15), Account (30), Sem. (12), Narration (78), Dr (15), Cr (15), Balance (15)] -> Total 200mm
                $col_widths = [20, 15, 30, 12, 78, 15, 15, 15];
                $col_names = ["Trans Date", "Trans ID", "Account", "Sem.", "Narration", "Dr", "Cr", "Balance"];
                $col_aligns = ["C", "C", "L", "C", "L", "L", "L", "L"];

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
                    // Ensure all header cells start at the same Y
                    $this->MultiCell($w, 7, $col_names[$key], $header_border_style, $col_aligns[$key], 1, 0, $start_x, $y_header_start, true, 0, false, true, 7, 'M', true);
                    $start_x += $w;
                }
                $this->Ln(7);

                $this->SetTextColor(0, 0, 0);
                $this->SetFillColor(255, 255, 255);
            }

            public function Footer()
            {
                $corporate_blue = $this->corporateBlue;

                $page_width = 210;
                $margin_left = 5;
                $writable_width = $page_width - ($margin_left * 2);

                // 1. Signature Box Dimensions and Positioning
                $col_width = $writable_width / 4;
                $box_height = 16;
                $box_start_y = -35;

                $internal_border_style = ['R' => ['width' => 0.2, 'color' => [150, 150, 150]]];
                $labels = ["PREPARED BY", "CHECKED BY", "VERIFIED BY", "AUDITOR/APPROVER"];

                $this->SetY($box_start_y);
                $this->SetX($margin_left);
                $box_border_style = ['all' => ['width' => 0.4, 'color' => $corporate_blue]];
                $this->Rect($margin_left, $this->GetY(), $writable_width, $box_height, 'D', $box_border_style);

                // 2. Draw Header/Label Row
                $label_height = 5;
                $this->SetY($box_start_y + 1);
                $this->SetFont('helvetica', 'B', 8);
                $this->SetTextColor(0, 0, 0);
                $this->SetFillColor(240, 240, 240);

                for ($i = 0; $i < 4; $i++) {
                    $border = ($i < 3) ? $internal_border_style : 0;
                    $this->SetX($margin_left + ($col_width * $i));
                    $this->Cell($col_width, $label_height, $labels[$i], $border, 0, 'C', 1, '', 0, false, 'T', 'M');
                }
                $this->Ln();

                // 3. Draw Signature Line Row
                $line_y = $this->GetY() + 4;
                $this->SetY($box_start_y + 1 + $label_height + 1);

                for ($i = 0; $i < 4; $i++) {
                    $current_x = $margin_left + ($col_width * $i);
                    $line_start_x = $current_x + 5;
                    $line_end_x = $current_x + $col_width - 5;
                    $this->SetLineStyle(['width' => 0.3, 'color' => [0, 0, 0]]);
                    $this->Line($line_start_x, $line_y, $line_end_x, $line_y);
                }

                // 4. Footer Message & Generated On Time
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
        $pdf->SetTitle('Student Fee Ledger with Security Deposit - ' . ($data->student_id ?? 'N/A'));
        $pdf->SetSubject('Fee Ledger with Security Deposit');

        // Set Left and Right Margins to 5mm
        $pdf->SetMargins(5, 76, 5);
        $pdf->SetAutoPageBreak(TRUE, 40);
        $pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

        $pdf->AddPage();

        // =========================================================
        // MAIN TABLE BODY
        // =========================================================

        // Col Widths: [Trans Date (20), Trans ID (15), Account (30), Sem. (12), Narration (78), Dr (15), Cr (15), Balance (15)] -> Total 200mm
        $w1 = 20;
        $w2 = 15;
        $w3 = 30;
        $w4 = 12;
        $w5 = 78;
        $w6 = 15;
        $w7 = 15;
        $w8 = 15;

        $margin_left = 5;

        // Border style for data rows
        $data_border_style = [
            'T' => ['width' => 0.1, 'color' => [150, 150, 150]],
            'B' => ['width' => 0.2, 'color' => [100, 100, 100]], // Slightly thicker bottom border
            'L' => ['width' => 0.1, 'color' => [150, 150, 150]],
            'R' => ['width' => 0.1, 'color' => [150, 150, 150]]
        ];

        // Loop Variables
        $dr_total = 0;
        $cr_total = 0;
        $running_balance = 0;
        $row_count = 0;

        // Set Font for Data Rows
        $pdf->SetFont('helvetica', '', 8);

        foreach ($merged_data as $item) {
            $row_count++;

            $fill_color = ($row_count % 2 == 0) ? $light_gray : [255, 255, 255];
            $fill = ($row_count % 2 == 0) ? 1 : 0;
            $pdf->SetFillColor($fill_color[0], $fill_color[1], $fill_color[2]);

            $debit = (float)($item->dr ?? 0);
            $credit = (float)($item->cr ?? 0);

            $dr_total += $debit;
            $cr_total += $credit;
            $running_balance += $debit - $credit;

            // Narration Cleanup logic
            $description = $item->narration;
            if (str_contains($description, '00:00:00') && class_exists('\Carbon\Carbon') && preg_match('/\d{4}-\d{2}-\d{2}/', $description, $matches)) {
                $formattedDate = Carbon\Carbon::parse($matches[0])->format('d-M-Y');
                $description = str_replace($matches[0] . ' 00:00:00', $formattedDate, $description);
            }

            $dr_cr = ($running_balance < 0) ? "Cr" : "Dr";
            $balance = abs($running_balance);

            // --- Calculate Row Height ---
            $pdf->SetFont('helvetica', '', 8);
            $narration_height = $pdf->getStringHeight($w5 - 1, $description, false, true, '', 0);
            $account_height = $pdf->getStringHeight($w3 - 1, $item->account ?? '', false, true, '', 0);
            $row_height = max(6, $narration_height, $account_height) + 1;

            // Check for page break using the public wrapper
            $pdf->PublicCheckPageBreak($row_height);

            $x = $margin_left;
            $y_start = $pdf->GetY();


            // 1. Trans Date
            $pdf->MultiCell($w1, $row_height, date('d-M-Y', strtotime($item->transaction_date)), $data_border_style, 'C', $fill, 0, $x, $y_start, true, 0, false, true, $row_height, 'M');
            $x += $w1;

            // 2. Trans ID
            $pdf->MultiCell($w2, $row_height, ($item->transaction_id ?? ''), $data_border_style, 'C', $fill, 0, $x, $y_start, true, 0, false, true, $row_height, 'M');
            $x += $w2;

            // 3. Account
            $pdf->MultiCell($w3, $row_height, ($item->account ?? ''), $data_border_style, 'L', $fill, 0, $x, $y_start, true, 0, false, true, $row_height, 'M');
            $x += $w3;

            // 4. Semester
            $pdf->MultiCell($w4, $row_height, ($item->semester ?? ''), $data_border_style, 'C', $fill, 0, $x, $y_start, true, 0, false, true, $row_height, 'M');
            $x += $w4;

            // 5. Narration
            $pdf->MultiCell($w5, $row_height, ($description ?? ''), $data_border_style, 'L', $fill, 0, $x, $y_start, true, 0, false, true, $row_height, 'M');
            $x += $w5;

            // 6. Dr
            $pdf->MultiCell($w6, $row_height, ($debit > 0 ? number_format($debit) : '-'), $data_border_style, 'L', $fill, 0, $x, $y_start, true, 0, false, true, $row_height, 'M');
            $x += $w6;

            // 7. Cr
            $pdf->MultiCell($w7, $row_height, ($credit > 0 ? number_format($credit) : '-'), $data_border_style, 'L', $fill, 0, $x, $y_start, true, 0, false, true, $row_height, 'M');
            $x += $w7;

            // 8. Balance
            $pdf->SetFont('helvetica', 'B', 8);
            $pdf->MultiCell($w8, $row_height, number_format($balance) . ' ' . $dr_cr, $data_border_style, 'L', $fill, 1, $x, $y_start, true, 0, false, true, $row_height, 'M');
            $pdf->SetFont('helvetica', '', 8);
        }

        // --- GRAND TOTAL ROW ---
        $total_row_height = 7;
        $x = $margin_left;
        $y_start = $pdf->GetY();

        // --- GRAND TOTAL ROW ---
        $total_border_style = ['all' => ['width' => 0.5, 'color' => [0, 0, 0]]];
        $total_fill_color = [220, 220, 220];
        $colspan_width = $w1 + $w2 + $w3 + $w4 + $w5;

        $pdf->SetFillColor($total_fill_color[0], $total_fill_color[1], $total_fill_color[2]);
        $pdf->SetFont('helvetica', 'B', 9);
        $pdf->SetTextColor(0, 0, 0);

        $x = $margin_left;
        $y_start = $pdf->GetY();
        $line_height = $total_row_height;

        // 1. Colspan (GRAND TOTAL:)
        $pdf->MultiCell($colspan_width, $line_height, 'GRAND TOTAL:', 1, 'L', 1, 0, $x, $y_start, true, 0, false, true, $line_height, 'M');
        $x += $colspan_width;

        // 2. Dr Total
        $pdf->MultiCell($w6, $line_height, number_format($dr_total), 1, 'L', 1, 0, $x, $y_start, true, 0, false, true, $line_height, 'M');
        $x += $w6;

        // 3. Cr Total
        $pdf->MultiCell($w7, $line_height, number_format($cr_total), 1, 'L', 1, 0, $x, $y_start, true, 0, false, true, $line_height, 'M');
        $x += $w7;


        // 4. Final Balance
        $final_balance_text = number_format(abs($running_balance)) . ' ' . (($running_balance < 0) ? "Cr" : "Dr");
        $pdf->MultiCell($w8, $line_height, $final_balance_text, 1, 'L', 1, 1, $x, $y_start, true, 0, false, true, $line_height, 'M');

        // --- NEECHEY JUGAAR HUE WE HAI: I have draw a manual bottom line across the entire Grand Total row ---
        $pdf->SetLineStyle(['width' => 0.5, 'color' => [0, 0, 0]]);
        $pdf->Line($margin_left, $y_start + $line_height, $margin_left + $w1 + $w2 + $w3 + $w4 + $w5 + $w6 + $w7 + $w8, $y_start + $line_height);


        // Output PDF
        $pdf->Output('Fee_Ledger_with_Security_Deposit-' . $student_id . '.pdf', 'I');
    }



    // public function student_ledger_sd_pdf_fee_ledger($id)
    // {
    //     $student_id = decrypt($id);
    //     // dd($student_id);
    //     if (isset($student_id)) {
    //         // Query for fee ledger list
    //                    // ---------------- FIRST QUERY (student_ledger) ----------------
    //         $fee_ledger_list = DB::select("
    //         SELECT transaction_date, transaction_id, voucher_type AS type, narration, offer_type, semester_id,
    //         (SELECT semester_name FROM semesters WHERE semester_id = a.semester_id) AS semester,
    //         detail_account_id,
    //         (SELECT detail_account_title FROM detail_chart_of_accounts WHERE detail_account_id = a.detail_account_id) AS account,
    //         dr, cr,
    //         SUM(IFNULL(dr,0) - IFNULL(cr,0)) OVER (ORDER BY transaction_date ASC, semester_id, transaction_id, detail_account_id, narration, offer_type, dr, cr) AS balance
    //         FROM student_ledger a WHERE student_id = :student_id AND offer_type IS NULL ORDER BY transaction_date ASC", ['student_id' => $student_id]);

    //         // ---------------- SECOND QUERY (students_installment_v) ----------------
    //         $students_installment_v_list = DB::select("
    //         SELECT transaction_date, transaction_id,
    //         (SELECT detail_account_title FROM detail_chart_of_accounts WHERE detail_account_id = a.detail_account_id) AS account,
    //         (SELECT semester_name FROM semesters WHERE semester_id = a.semester_id) AS semester,
    //         '' AS type, dr, cr, offer_type, narration
    //         FROM students_installment_v a WHERE student_id = :student_id ORDER BY transaction_date ASC", ['student_id' => $student_id]);

    //         // ---------------- THIRD QUERY (student_course_registration) ----------------
    //         $course_data_list = DB::select("
    //         SELECT trans_date AS transaction_date, transaction_id,
    //         (SELECT detail_account_title FROM detail_chart_of_accounts WHERE detail_account_id = a.detail_account_id) AS account,
    //         (SELECT semester_name FROM semesters WHERE semester_id = a.semester_id) AS semester,
    //         'RFV' AS type, amount AS dr, '' AS cr,
    //         (SELECT course_title FROM courses WHERE course_id = a.course_id) AS narration,
    //         (SELECT offer_type FROM course_offering WHERE offer_id = a.base_offer_id) AS offer_type
    //         FROM student_course_registeration a WHERE student_id = :student_id AND IFNULL(amount, 0) != 0 ORDER BY trans_date ASC", ['student_id' => $student_id]);

    //         $security_deposit_data_list = DB::select("SELECT
    //                 a.transaction_date,
    //                 a.transaction_id,
    //                 a.narration,
    //                 a.semester_id,
    //                 a.dr,
    //                 a.cr,
    //                 s.semester_name AS semester,
    //                 s.semester_name AS class,
    //                 a.detail_account_id,
    //                 d.detail_account_title AS account,
    //                 SUM(IFNULL(a.dr, 0) - IFNULL(a.cr, 0)) OVER (
    //                     ORDER BY a.transaction_date,
    //                             a.semester_id,
    //                             a.transaction_id,
    //                             a.detail_account_id,
    //                             a.narration,
    //                             a.dr,
    //                             a.cr
    //                 ) AS balance
    //             FROM student_security_ledger a
    //             LEFT JOIN semesters s ON s.semester_id = a.semester_id
    //             LEFT JOIN detail_chart_of_accounts d ON d.detail_account_id = a.detail_account_id
    //             WHERE a.student_id = '$student_id'
    //             AND a.detail_account_id = 573
    //             AND a.ledger_type = 'Fee Related'
    //             ORDER BY a.transaction_date, a.semester_id, a.transaction_id, a.dr, a.cr;
    //         ");

    //         // Merge all data into a single collection
    //         $merged_data = collect($fee_ledger_list)
    //             ->merge($students_installment_v_list)
    //             ->merge($course_data_list)
    //             ->merge($security_deposit_data_list)
    //             ->sortBy('transaction_date');
    //     } else {
    //         $merged_data = collect(); // Empty collection
    //     }
    //     // Assuming fetchLowercaseResults is a helper function you use:
    //     if (function_exists('fetchLowercaseResults')) {
    //         $merged_data = fetchLowercaseResults($merged_data);
    //     }

    //     $dr_total = 0;
    //     $cr_total = 0;
    //     $running_balance = 0; // Initialize the running balance


    //     // dd($security_deposit_data_list);

    //     //Trial
    //     //Get Student Data
    //     //Get Student Data
    //     // set document information
    //     //AR
    //     //***SET HEADER***
    //     $userprofile = session()->get('userinfo');
    //     $login_username = $userprofile->emp_name;
    //     $data = DB::table('students_enrollment_report')->where('student_id', $student_id)->first();
    //       if (function_exists('fetchLowercaseResults')) {
    //         $data = fetchLowercaseResults($data);
    //     }

    //     PDF::setHeaderCallback(function ($pdf) use ($data, $login_username) {

    //         PDF::SetFont('times', '', 9);
    //         PDF::Text(145, 43, "From the Desk of");
    //         PDF::SetFont('times', 'B', 9);
    //         PDF::Text(169, 43, $login_username);
    //         // Set font


    //         // $userutl = url("/public/assets/images/payslip-logo.jpg");

    //         // PDF::Image($userutl, 48, 0, 20, 20, 'JPG', '', 'T', false, 0, '', false, false, 0, false, false, false);

    //         // PDF::SetXY(0, 0);

    //         PDF::SetFont('times', '', 18);
    //         PDF::Text(2, 3, "HAMDARD UNIVERSITY");

    //         PDF::SetFont('times', '', 10);
    //         PDF::Text(2, 10, "" . $data->project . "");

    //         PDF::SetFont('times', '', 10);
    //         PDF::Text(2, 14, "" . $data->faculty . "");

    //         PDF::SetFont('times', '', 10);
    //         PDF::Text(2, 18, "" . $data->program . "");

    //         PDF::SetFont('times', 'B', 13);
    //         PDF::Text(60, 24, "Student Fee Ledger With Security Deposit");
    //         PDF::line(60, 30, 139, 30);

    //         PDF::SetFont('times', '', 10);
    //         PDF::Text(1, 33, "Enrollment No: " . $data->reg_no . "");

    //         PDF::SetFont('times', '', 10);
    //         PDF::Text(1, 38, "Student ID:       " . $data->student_id . " ");

    //         PDF::SetFont('times', '', 10);
    //         if ($data->gender == "Female") {
    //             PDF::Text(1, 43, "Student Name:  " . $data->student_name . " D/O " . $data->father_name . "");
    //         } else {
    //             PDF::Text(1, 43, "Student Name:  " . $data->student_name . " S/O " . $data->father_name . "");
    //         }




    //         $PgNo = "Page " . PDF::getAliasNumPage() . " of " . PDF::getAliasNbPages();
    //         PDF::SetFont('times', '', 9);
    //         PDF::Text(180, 5, " " . $PgNo . " ");

    //         PDF::SetFont('times', '', 9);
    //         PDF::Text(180, 9, " " . date('D d M Y') . "");

    //         PDF::SetFont('times', '', 9);
    //         PDF::Text(182, 13, "(" . date('h:m a') . ")");

    //         // $style2 = array('width' => 0.1, 'cap' => 'butt', 'join' => 'miter', 'dash' => 3, 'color' => array(0, 0, 0));
    //         // PDF::line(1, 51, 209, 51, $style2);

    //         PDF::SetFont('times', '', 8);

    //         $tbl = '<table border="1">
    //     <tr>
    //     <th align="start" width="60px"> TransDate</th>
    //     <th align="center" width="40px"> TransID</th>
    //     <th align="start" width="170px"> Account</th>
    //     <th align="start" width="115px"> Semester</th>
    //     <th align="start" width="180px"> Narration</th>
    //     <th align="right" width="50px"> Dr &nbsp;&nbsp;</th>
    //     <th align="right" width="50px"> Cr &nbsp;&nbsp;</th>
    //     <th align="right" width="70px"> Balance &nbsp;&nbsp;</th>
    //     </tr></table>';

    //         $pdf->SetXY(5, 60);
    //         $pdf->writeHTMLCell(210, 8, 1, 55, $tbl, 0, 0, 0, true, 'C', true);

    //         // $style3 = array('width' => 0.1, 'cap' => 'butt', 'join' => 'miter', 'dash' => 3, 'color' => array(0, 0, 0));
    //         // PDF::line(1, 56, 215, 56, $style3);
    //         // Set font

    //         $pdf->SetY(-500);
    //         $pdf->SetFont('helvetica', 'I', 8);
    //         PDF::Cell(517, 1, 'Page ' . $pdf->getAliasNumPage() . '/' . $pdf->getAliasNbPages(), 0, false, 'C', 0, '', 0, false, 'T', 'M');
    //     });

    //     //***SET Footer***
    //     PDF::setFooterCallback(function ($pdf) {

    //         // Position at 15 mm from bottom
    //         $pdf->SetY(-15);
    //         // Set font
    //         $pdf->SetFont('helvetica', 'I', 8);
    //         // Page number
    //         $style28 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
    //         PDF::line(5, 285, 40, 285, $style28);

    //         PDF::SetFont('helvetica', 'R', 9);
    //         PDF::Text(11, 287, "Checked By");

    //         $style29 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
    //         PDF::line(65, 285, 100, 285, $style29);

    //         PDF::SetFont('helvetica', 'R', 9);
    //         PDF::Text(73, 287, "Prepared By");

    //         $style31 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
    //         PDF::line(125, 285, 160, 285, $style31);

    //         PDF::SetFont('helvetica', 'R', 9);
    //         PDF::Text(135, 287, "Verified By");

    //         $style16 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
    //         PDF::line(175, 285, 209, 285, $style16);

    //         PDF::SetFont('helvetica', 'R', 9);
    //         PDF::Text(190, 287, "Auditor");
    //     });
    //     //AR
    //     PDF::SetAuthor('HAMDARD UNIVERSITY');
    //     PDF::SetTitle('Student Fee Ledger');
    //     PDF::SetSubject('Student Fee Ledger');
    //     PDF::SetKeywords('TCPDF, PDF, example, test, guide');

    //     // set margins
    //     PDF::SetMargins(24, 60);
    //     // set auto page breaks
    //     PDF::SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

    //     // set image scale factor
    //     PDF::setImageScale(PDF_IMAGE_SCALE_RATIO);
    //     PDF::AddPage();

    //     PDF::SetFont('times', '', 8);

    //     $tbl = '<table border="1">';

    //     // $style3 = array('width' => 0.1, 'cap' => 'butt', 'join' => 'miter', 'dash' => 3, 'color' => array(0, 0, 0));
    //     // PDF::line(1, 56, 215, 56, $style3);
    //     $dr_total = 0;
    //     $cr_total = 0;
    //     $dr_cr = "";



    //     // For Fee Ledger
    //     foreach ($merged_data as $key => $item) {
    //         $debit = floatval($item->dr);
    //         $credit = floatval($item->cr);

    //         $dr_total += $debit;
    //         $cr_total += $credit;
    //         $running_balance += $debit - $credit;
    //         if ($running_balance < 0) {
    //             $dr_cr = "Cr";
    //         } else {
    //             $dr_cr = "Dr";
    //         }
    //         $balance = abs($running_balance);

    //         $entry['description'] = $item->narration; // Default assignment

    //         if (
    //             str_contains(
    //                 $item->narration,
    //                 '00:00:00',
    //             )
    //         ) {
    //             // Extract the date portion
    //             if (
    //                 preg_match(
    //                     '/\d{4}-\d{2}-\d{2}/',
    //                     $item->narration,
    //                     $matches,
    //                 )
    //             ) {
    //                 $formattedDate = \Carbon\Carbon::parse(
    //                     $matches[0],
    //                 )->format('d-M-Y');
    //                 // Replace the date with the formatted date
    //                 $entry['description'] = str_replace(
    //                     $matches[0] . ' 00:00:00',
    //                     $formattedDate,
    //                     $item->narration,
    //                 );
    //             }
    //         }

    //         $tbl .= '<tr>';
    //         $tbl .= '<td align="start" width="60px"> ' . date('d-M-y', strtotime($item->transaction_date)) . '</td>';
    //         $tbl .= '<td align="center" width="40px"> ' . $item->transaction_id . '</td>';
    //         $tbl .= '<td align="start" width="170px"> ' . $item->account . '</td>';
    //         $tbl .= ' <td align="start" width="115px"> ' . $item->semester . '</td>';
    //         $tbl .= ' <td align="start" width="180px"> ' . $entry['description'] . '</td>';
    //         $tbl .= '<td align="right" width="50px">' . floatval($item->dr) . '&nbsp;&nbsp;</td>';
    //         $tbl .= '<td align="right" width="50px">' . floatval($item->cr) . '&nbsp;&nbsp;</td>';
    //         $tbl .= '<td align="right" width="70px">' . floatval($balance) . ' &nbsp;' . $dr_cr . '&nbsp;&nbsp;</td>';
    //         $tbl .= '</tr>';


    //         // $tbl .= '<tr><td colspan="8" style="height: 15px;"></td></tr>';
    //     }

    //     $tbl .= '<tr>';
    //     $tbl .= '<td align="start" style="border-top: 1px solid black;"><strong>Total:</strong></td>';
    //     $tbl .= '<td align="center" style="border-top: 1px solid black;"><strong></strong></td>';
    //     $tbl .= '<td align="center" style="border-top: 1px solid black;"><strong></strong></td>';
    //     $tbl .= '<td align="center" style="border-top: 1px solid black;"><strong></strong></td>';
    //     $tbl .= '<td align="center" style="border-top: 1px solid black;"><strong></strong></td>';
    //     $tbl .= '<td align="right" style="border-top: 1px solid black;"><strong>' . floatval($dr_total) . '</strong></td>';
    //     $tbl .= '<td align="right" style="border-top: 1px solid black;"><strong>' . floatval($cr_total) . '</strong></td>';
    //     $tbl .= '<td align="right" style="border-top: 1px solid black;"><strong></strong></td>';

    //     $tbl .= '</tr>';
    //     $tbl .= '</table>';

    //     PDF::SetXY(5, 60);
    //     PDF::writeHTMLCell(210, 8, 0, 60, $tbl, 0, 0, 0, true, 'C', true);

    //     PDF::Output('Fee Ledger With Security Deposit-' . $student_id . '.pdf', 'I');
    //     //Trial

    // }




        public function student_ledger_pdf_hostel_fee_ledger($id)
    {
        $student_id = decrypt($id);

        // 1. Fetch Basic Data
        $university = DB::table('universities')->select('name', 'logo')->where('id', 1)->first();
        // Assuming fetchLowercaseResults is a helper function you use:
        if (function_exists('fetchLowercaseResults')) {
            $university = fetchLowercaseResults($university);
        }

        // Define Logo Path and Colors
        $logo = public_path($university->logo ?? '');
        $corporate_blue = [39, 93, 138];
        $light_gray = [240, 240, 240];

        // 2. Data Queries
        $merged_data = collect();
        if (isset($student_id)) {
                               $hostel_fee_ledger_list = DB::select("select
        transaction_Date,transaction_id,narration,
        dr,
        cr,
        semester_id,
        (select semester_name from semesters where semester_id=a.semester_id) as class,
        detail_account_id,
        (select detail_account_title from detail_chart_of_accounts
         where detail_account_id=a.detail_account_id) as account,
        sum(nvl(dr,0)-nvl(cr,0)) over (order by transaction_date,
        semester_id,transaction_id,detail_account_id) as balance
        from student_hostel_ledger a
        where student_id='$student_id' order by transaction_Date,semester_id,transaction_id,detail_account_id,dr");
        }
        // Assuming fetchLowercaseResults is a helper function you use:
        if (function_exists('fetchLowercaseResults')) {
            $merged_data = fetchLowercaseResults($hostel_fee_ledger_list);
        }


        // 3. User & Student Meta Data
        $userprofile = session()->get('userinfo');
        $login_username = $userprofile->emp_name ?? 'N/A';

        $data = DB::table('students_enrollment_report')->where('student_id', $student_id)->first();

        // Assuming fetchLowercaseResults is a helper function you use:
        if (function_exists('fetchLowercaseResults')) {
            $data = fetchLowercaseResults($data);
        }

        if (!$data) {
            $data = (object)[
                'gender' => '',
                'student_name' => 'STUDENT NOT FOUND',
                'father_name' => 'N/A',
                'project' => 'N/A',
                'faculty' => 'N/A',
                'program' => 'N/A',
                'student_id' => 'N/A',
                'reg_no' => 'N/A',
            ];
        }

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
            $data,
            $login_username,
            $logo,
            $university,
            $corporate_blue,
            $light_gray
        ) extends TCPDF {
            protected $reportData;
            protected $loginUsername;
            protected $logo;
            protected $university;
            protected $corporateBlue;
            protected $lightGray;

            public function __construct(
                $orientation = 'P',
                $unit = 'mm',
                $format = 'A4',
                $unicode = true,
                $encoding = 'UTF-8',
                $encryption = null,
                $diskcache = false,
                $tcpdf_HREF = false,
                $reportData = null,
                $login_username = '',
                $logo = '',
                $university = null,
                $corporate_blue = [],
                $light_gray = []
            ) {
                parent::__construct($orientation, $unit, $format, $unicode, $encoding, $encryption, $diskcache, $tcpdf_HREF);

                $this->reportData = $reportData;
                $this->loginUsername = $login_username;
                $this->logo = $logo;
                $this->university = $university;
                $this->corporateBlue = $corporate_blue;
                $this->lightGray = $light_gray;
            }

            // -----------------------------------------------------------------------

            public function Header()
            {
                $data = $this->reportData;
                $login_username = $this->loginUsername;
                $logo = $this->logo;
                $university = $this->university;
                $corporate_blue = $this->corporateBlue;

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
                $this->Cell(0, 5, $data->project ?? '', 0, 1, 'L', 0, '', 0);

                // Faculty & Program
                $this->SetFont('times', 'I', 10);
                $this->SetX(33);
                $this->Cell(0, 5, ($data->faculty ?? '') . ' | ' . ($data->program ?? ''), 0, 1, 'L', 0, '', 0);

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

                // 4. REPORT TITLE
                $this->SetY($header_line_y + 1.5);
                $this->SetFont('helvetica', 'B', 14);
                $this->SetTextColor(0, 0, 0);
                $this->Cell(0, 5, 'STUDENT HOSTEL FEE LEDGER', 0, 1, 'C', 0, '', 0);
                $this->Ln(2);

                // 5. STUDENT DETAILS (IN A BOX)
                $box_start_y = $this->GetY();
                $box_height = 14;
                $box_end_y = $box_start_y + $box_height;
                $box_border_style = ['all' => ['width' => 0.4, 'color' => $corporate_blue]];
                $label_w = 20;
                $value_w_id = 45;
                $col_gap = 5;
                $col_width_left = $label_w + $value_w_id;
                $col_width_right = $writable_width - $col_width_left - $col_gap;

                $this->Rect($margin_left, $box_start_y, $writable_width, $box_height, 'D', $box_border_style);

                // Horizontal mid-line
                $mid_y = $box_start_y + 7;
                $this->SetLineStyle(['width' => 0.2, 'color' => [150, 150, 150]]);
                $this->Line($margin_left, $mid_y, $page_width - $margin_right, $mid_y);

                // Vertical Line (Stops at mid-y to exclude the Name: row)
                $this->Line($margin_left + $col_width_left + ($col_gap / 2), $box_start_y, $margin_left + $col_width_left + ($col_gap / 2), $mid_y);

                $this->SetY($box_start_y + 1);
                $this->SetFont('helvetica', '', 10);

                $s_name = ($data->gender === "Female")
                    ? ($data->student_name ?? '') . " D/O " . ($data->father_name ?? '')
                    : ($data->student_name ?? '') . " S/O " . ($data->father_name ?? '');

                // Row 1 (Student ID & Enrollment)
                $this->SetX($margin_left + 1);
                $this->SetFont('helvetica', 'B', 9);
                $this->Cell($label_w, 5, 'Student ID:', 0, 0, 'L', 0, '', 0);
                $this->SetFont('helvetica', '', 9);
                $this->Cell($value_w_id, 5, ($data->student_id ?? ''), 0, 0, 'L', 0, '', 0);

                $this->SetX($margin_left + $col_width_left + $col_gap + 1);
                $this->SetFont('helvetica', 'B', 9);
                $this->Cell($label_w, 5, 'Enrollment:', 0, 0, 'L', 0, '', 0);
                $this->SetFont('helvetica', '', 9);
                $this->Cell($col_width_right - $label_w - 2, 5, ($data->reg_no ?? ''), 0, 1, 'L', 0, '', 0);

                // Row 2 (Name)
                $this->SetY($mid_y + 1);
                $this->SetX($margin_left + 1);
                $this->SetFont('helvetica', 'B', 9);
                $this->Cell($label_w, 5, 'Name:', 0, 0, 'L', 0, '', 0);
                $this->SetFont('helvetica', '', 9);
                $this->Cell($writable_width - $label_w - 2, 5, $s_name, 0, 1, 'L', 0, '', 0);

                $this->Ln(4);

                // Reset fill color for table header
                $this->SetFillColor(255, 255, 255);

                // ** TABLE HEADER **
                // Col Widths: [Trans Date (20), Trans ID (15), Account (30), Sem. (12), Narration (78), Dr (15), Cr (15), Balance (15)] -> Total 200mm
                $col_widths = [20, 15, 30, 12, 78, 15, 15, 15];
                $col_names = ["Trans Date", "Trans ID", "Account", "Sem.", "Narration", "Dr", "Cr", "Balance"];
                $col_aligns = ["C", "C", "L", "C", "L", "L", "L", "L"];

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
                    // Ensure all header cells start at the same Y
                    $this->MultiCell($w, 7, $col_names[$key], $header_border_style, $col_aligns[$key], 1, 0, $start_x, $y_header_start, true, 0, false, true, 7, 'M', true);
                    $start_x += $w;
                }
                $this->Ln(7);

                $this->SetTextColor(0, 0, 0);
                $this->SetFillColor(255, 255, 255);
            }

            public function Footer()
            {
                $corporate_blue = $this->corporateBlue;

                $page_width = 210;
                $margin_left = 5;
                $writable_width = $page_width - ($margin_left * 2);

                // 1. Signature Box Dimensions and Positioning
                $col_width = $writable_width / 4;
                $box_height = 16;
                $box_start_y = -35;

                $internal_border_style = ['R' => ['width' => 0.2, 'color' => [150, 150, 150]]];
                $labels = ["PREPARED BY", "CHECKED BY", "VERIFIED BY", "AUDITOR/APPROVER"];

                $this->SetY($box_start_y);
                $this->SetX($margin_left);
                $box_border_style = ['all' => ['width' => 0.4, 'color' => $corporate_blue]];
                $this->Rect($margin_left, $this->GetY(), $writable_width, $box_height, 'D', $box_border_style);

                // 2. Draw Header/Label Row
                $label_height = 5;
                $this->SetY($box_start_y + 1);
                $this->SetFont('helvetica', 'B', 8);
                $this->SetTextColor(0, 0, 0);
                $this->SetFillColor(240, 240, 240);

                for ($i = 0; $i < 4; $i++) {
                    $border = ($i < 3) ? $internal_border_style : 0;
                    $this->SetX($margin_left + ($col_width * $i));
                    $this->Cell($col_width, $label_height, $labels[$i], $border, 0, 'C', 1, '', 0, false, 'T', 'M');
                }
                $this->Ln();

                // 3. Draw Signature Line Row
                $line_y = $this->GetY() + 4;
                $this->SetY($box_start_y + 1 + $label_height + 1);

                for ($i = 0; $i < 4; $i++) {
                    $current_x = $margin_left + ($col_width * $i);
                    $line_start_x = $current_x + 5;
                    $line_end_x = $current_x + $col_width - 5;
                    $this->SetLineStyle(['width' => 0.3, 'color' => [0, 0, 0]]);
                    $this->Line($line_start_x, $line_y, $line_end_x, $line_y);
                }

                // 4. Footer Message & Generated On Time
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
        $pdf->SetTitle('Student Hostel Fee Ledger - ' . ($data->student_id ?? 'N/A'));
        $pdf->SetSubject('Student Hostel Fee Ledger');

        // Set Left and Right Margins to 5mm
        $pdf->SetMargins(5, 76, 5);
        $pdf->SetAutoPageBreak(TRUE, 40);
        $pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

        $pdf->AddPage();

        // =========================================================
        // MAIN TABLE BODY
        // =========================================================

        // Col Widths: [Trans Date (20), Trans ID (15), Account (30), Sem. (12), Narration (78), Dr (15), Cr (15), Balance (15)] -> Total 200mm
        $w1 = 20;
        $w2 = 15;
        $w3 = 30;
        $w4 = 12;
        $w5 = 78;
        $w6 = 15;
        $w7 = 15;
        $w8 = 15;

        $margin_left = 5;

        // Border style for data rows
        $data_border_style = [
            'T' => ['width' => 0.1, 'color' => [150, 150, 150]],
            'B' => ['width' => 0.2, 'color' => [100, 100, 100]], // Slightly thicker bottom border
            'L' => ['width' => 0.1, 'color' => [150, 150, 150]],
            'R' => ['width' => 0.1, 'color' => [150, 150, 150]]
        ];

        // Loop Variables
        $dr_total = 0;
        $cr_total = 0;
        $running_balance = 0;
        $row_count = 0;

        // Set Font for Data Rows
        $pdf->SetFont('helvetica', '', 8);

        foreach ($merged_data as $item) {
            $row_count++;

            $fill_color = ($row_count % 2 == 0) ? $light_gray : [255, 255, 255];
            $fill = ($row_count % 2 == 0) ? 1 : 0;
            $pdf->SetFillColor($fill_color[0], $fill_color[1], $fill_color[2]);

            $debit = (float)($item->dr ?? 0);
            $credit = (float)($item->cr ?? 0);

            $dr_total += $debit;
            $cr_total += $credit;
            $running_balance += $debit - $credit;

            // Narration Cleanup logic
            $description = $item->narration;
            if (str_contains($description, '00:00:00') && class_exists('\Carbon\Carbon') && preg_match('/\d{4}-\d{2}-\d{2}/', $description, $matches)) {
                $formattedDate = Carbon\Carbon::parse($matches[0])->format('d-M-Y');
                $description = str_replace($matches[0] . ' 00:00:00', $formattedDate, $description);
            }

            $dr_cr = ($running_balance < 0) ? "Cr" : "Dr";
            $balance = abs($running_balance);

            // --- Calculate Row Height ---
            $pdf->SetFont('helvetica', '', 8);
            $narration_height = $pdf->getStringHeight($w5 - 1, $description, false, true, '', 0);
            $account_height = $pdf->getStringHeight($w3 - 1, $item->account ?? '', false, true, '', 0);
            $row_height = max(6, $narration_height, $account_height) + 1;

            // Check for page break using the public wrapper
            $pdf->PublicCheckPageBreak($row_height);

            $x = $margin_left;
            $y_start = $pdf->GetY();


            // 1. Trans Date
            $pdf->MultiCell($w1, $row_height, date('d-M-Y', strtotime($item->transaction_date)), $data_border_style, 'C', $fill, 0, $x, $y_start, true, 0, false, true, $row_height, 'M');
            $x += $w1;

            // 2. Trans ID
            $pdf->MultiCell($w2, $row_height, ($item->transaction_id ?? ''), $data_border_style, 'C', $fill, 0, $x, $y_start, true, 0, false, true, $row_height, 'M');
            $x += $w2;

            // 3. Account
            $pdf->MultiCell($w3, $row_height, ($item->account ?? ''), $data_border_style, 'L', $fill, 0, $x, $y_start, true, 0, false, true, $row_height, 'M');
            $x += $w3;

            // 4. Semester
            $pdf->MultiCell($w4, $row_height, ($item->class ?? ''), $data_border_style, 'C', $fill, 0, $x, $y_start, true, 0, false, true, $row_height, 'M');
            $x += $w4;

            // 5. Narration
            $pdf->MultiCell($w5, $row_height, ($description ?? ''), $data_border_style, 'L', $fill, 0, $x, $y_start, true, 0, false, true, $row_height, 'M');
            $x += $w5;

            // 6. Dr
            $pdf->MultiCell($w6, $row_height, ($debit > 0 ? number_format($debit) : '-'), $data_border_style, 'L', $fill, 0, $x, $y_start, true, 0, false, true, $row_height, 'M');
            $x += $w6;

            // 7. Cr
            $pdf->MultiCell($w7, $row_height, ($credit > 0 ? number_format($credit) : '-'), $data_border_style, 'L', $fill, 0, $x, $y_start, true, 0, false, true, $row_height, 'M');
            $x += $w7;

            // 8. Balance
            $pdf->SetFont('helvetica', 'B', 8);
            $pdf->MultiCell($w8, $row_height, number_format($balance) . ' ' . $dr_cr, $data_border_style, 'L', $fill, 1, $x, $y_start, true, 0, false, true, $row_height, 'M');
            $pdf->SetFont('helvetica', '', 8);
        }

        // --- GRAND TOTAL ROW ---
        $total_row_height = 7;
        $x = $margin_left;
        $y_start = $pdf->GetY();

        // --- GRAND TOTAL ROW ---
        $total_border_style = ['all' => ['width' => 0.5, 'color' => [0, 0, 0]]];
        $total_fill_color = [220, 220, 220];
        $colspan_width = $w1 + $w2 + $w3 + $w4 + $w5;

        $pdf->SetFillColor($total_fill_color[0], $total_fill_color[1], $total_fill_color[2]);
        $pdf->SetFont('helvetica', 'B', 9);
        $pdf->SetTextColor(0, 0, 0);

        $x = $margin_left;
        $y_start = $pdf->GetY();
        $line_height = $total_row_height;

        // 1. Colspan (GRAND TOTAL:)
        $pdf->MultiCell($colspan_width, $line_height, 'GRAND TOTAL:', 1, 'L', 1, 0, $x, $y_start, true, 0, false, true, $line_height, 'M');
        $x += $colspan_width;

        // 2. Dr Total
        $pdf->MultiCell($w6, $line_height, number_format($dr_total), 1, 'L', 1, 0, $x, $y_start, true, 0, false, true, $line_height, 'M');
        $x += $w6;

        // 3. Cr Total
        $pdf->MultiCell($w7, $line_height, number_format($cr_total), 1, 'L', 1, 0, $x, $y_start, true, 0, false, true, $line_height, 'M');
        $x += $w7;


        // 4. Final Balance
        $final_balance_text = number_format(abs($running_balance)) . ' ' . (($running_balance < 0) ? "Cr" : "Dr");
        $pdf->MultiCell($w8, $line_height, $final_balance_text, 1, 'L', 1, 1, $x, $y_start, true, 0, false, true, $line_height, 'M');

        // --- NEECHEY JUGAAR HUE WE HAI: I have draw a manual bottom line across the entire Grand Total row ---
        $pdf->SetLineStyle(['width' => 0.5, 'color' => [0, 0, 0]]);
        $pdf->Line($margin_left, $y_start + $line_height, $margin_left + $w1 + $w2 + $w3 + $w4 + $w5 + $w6 + $w7 + $w8, $y_start + $line_height);


        // Output PDF
        $pdf->Output('Student_Hostel_Fee_Ledger-' . $student_id . '.pdf', 'I');
    }


    // public function student_ledger_pdf_hostel_fee_ledger($id)
    // {
    //     $student_id = decrypt($id);
    //     $hostel_fee_ledger_list = DB::select("select
    //     transaction_Date,transaction_id,narration,
    //     dr,
    //     cr,
    //     semester_id,
    //     (select semester_name from semesters where semester_id=a.semester_id) as class,
    //     detail_account_id,
    //     (select detail_account_title from detail_chart_of_accounts
    //      where detail_account_id=a.detail_account_id) as account,
    //     sum(nvl(dr,0)-nvl(cr,0)) over (order by transaction_date,
    //     semester_id,transaction_id,detail_account_id) as balance
    //     from student_hostel_ledger a
    //     where student_id='$student_id' order by transaction_Date,semester_id,transaction_id,detail_account_id,dr");


    //         $hostel_fee_ledger_list = fetchLowercaseResults($hostel_fee_ledger_list);

    //     // dd($hostel_fee_ledger_list);
    //     // set document information
    //     //AR
    //     //***SET HEADER***
    //     $userprofile = session()->get('userinfo');
    //     $login_username = $userprofile->emp_name;
    //     $data = DB::table('students_enrollment_report')->where('student_id', $student_id)->first();
    //         $data = fetchLowercaseResults($data);

    //     PDF::setHeaderCallback(function ($pdf) use ($data, $login_username) {

    //         PDF::SetFont('times', '', 9);
    //         PDF::Text(145, 43, "From the Desk of");
    //         PDF::SetFont('times', 'B', 9);
    //         PDF::Text(169, 43, $login_username);
    //         // Set font
    //         // $userutl = url("/public/assets/images/payslip-logo.jpg");
    //         // PDF::Image($userutl, 48, 0, 20, 20, 'JPG', '', 'T', false, 0, '', false, false, 0, false, false, false);
    //         // PDF::SetXY(0, 0);

    //         PDF::SetFont('times', '', 18);
    //         PDF::Text(67, 3, "HAMDARD UNIVERSITY");

    //         PDF::SetFont('times', '', 10);
    //         PDF::Text(67, 10, "" . $data->project . "");

    //         PDF::SetFont('times', '', 10);
    //         PDF::Text(67, 14, "" . $data->faculty . "");

    //         PDF::SetFont('times', '', 10);
    //         PDF::Text(67, 18, "" . $data->program . "");

    //         PDF::SetFont('times', '', 13);
    //         PDF::Text(82, 24, "Student Hostel Fee Ledger");
    //         PDF::line(82, 30, 131, 30);

    //         PDF::SetFont('times', '', 10);
    //         PDF::Text(1, 33, "Enrollment No: " . $data->reg_no . "");

    //         PDF::SetFont('times', '', 10);
    //         PDF::Text(1, 38, "Student ID:       " . $data->student_id . " ");

    //         PDF::SetFont('times', '', 10);
    //         if ($data->gender == "Female") {
    //             PDF::Text(1, 43, "Student Name:  " . $data->student_name . " D/O " . $data->father_name . "");
    //         } else {
    //             PDF::Text(1, 43, "Student Name:  " . $data->student_name . " S/O " . $data->father_name . "");
    //         }




    //         $PgNo = "Page " . PDF::getAliasNumPage() . " of " . PDF::getAliasNbPages();
    //         PDF::SetFont('times', '', 9);
    //         PDF::Text(180, 2, " " . $PgNo . " ");

    //         PDF::SetFont('times', '', 9);
    //         PDF::Text(180, 6, " " . date('D d M Y') . "");

    //         PDF::SetFont('times', '', 9);
    //         PDF::Text(182, 10, "(" . date('h:m a') . ")");

    //         $style2 = array('width' => 0.1, 'cap' => 'butt', 'join' => 'miter', 'dash' => 3, 'color' => array(0, 0, 0));
    //         PDF::line(1, 51, 209, 51, $style2);

    //         PDF::SetFont('times', '', 8);

    //         $tbl = '<table>
    //     <tr>
    //     <th align="start">TransDate</th>
    //     <th align="start">TransID</th>
    //     <th align="start">Account</th>
    //     <th align="start">Semester</th>
    //     <th align="start">Narration</th>
    //     <th align="center">Dr</th>
    //     <th align="center">Cr</th>
    //     <th align="end">Balance</th>
    //     </tr> <tr> <td></td></tr>';

    //         $pdf->SetXY(5, 60);
    //         $pdf->writeHTMLCell(210, 8, 5, 52, $tbl, 0, 0, 0, true, 'C', true);

    //         $style3 = array('width' => 0.1, 'cap' => 'butt', 'join' => 'miter', 'dash' => 3, 'color' => array(0, 0, 0));
    //         PDF::line(1, 56, 215, 56, $style3);
    //         // Set font

    //         $pdf->SetY(-500);
    //         $pdf->SetFont('helvetica', 'I', 8);
    //         PDF::Cell(517, 1, 'Page ' . $pdf->getAliasNumPage() . '/' . $pdf->getAliasNbPages(), 0, false, 'C', 0, '', 0, false, 'T', 'M');
    //     });

    //     //***SET Footer***
    //     PDF::setFooterCallback(function ($pdf) {

    //         // Position at 15 mm from bottom
    //         $pdf->SetY(-15);
    //         // Set font
    //         $pdf->SetFont('helvetica', 'I', 8);
    //         // Page number
    //         $style28 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
    //         PDF::line(5, 285, 40, 285, $style28);

    //         PDF::SetFont('helvetica', 'R', 9);
    //         PDF::Text(15, 287, "Accountant");

    //         $style29 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
    //         PDF::line(45, 285, 80, 285, $style29);

    //         PDF::SetFont('helvetica', 'R', 9);
    //         PDF::Text(55, 287, "Account Head");

    //         $style31 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
    //         PDF::line(85, 285, 120, 285, $style31);

    //         PDF::SetFont('helvetica', 'R', 9);
    //         PDF::Text(95, 287, "Director Finance");

    //         $style16 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
    //         PDF::line(125, 285, 160, 285, $style16);

    //         PDF::SetFont('helvetica', 'R', 9);
    //         PDF::Text(135, 287, "Registrar");

    //         $style17 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
    //         PDF::line(165, 285, 200, 285, $style17);

    //         PDF::SetFont('helvetica', 'R', 9);
    //         PDF::Text(175, 287, "Vice Chancellor");
    //     });
    //     //AR
    //     PDF::SetAuthor('HAMDARD UNIVERSITY');
    //     PDF::SetTitle('Student Hostel Fee Ledger');
    //     PDF::SetSubject('Student Hostel Fee Ledger');
    //     PDF::SetKeywords('TCPDF, PDF, example, test, guide');

    //     // set margins
    //     PDF::SetMargins(24, 60);
    //     // set auto page breaks
    //     PDF::SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

    //     // set image scale factor
    //     PDF::setImageScale(PDF_IMAGE_SCALE_RATIO);
    //     PDF::AddPage();

    //     PDF::SetFont('times', '', 8);

    //     $tbl = '<table>';

    //     $style3 = array('width' => 0.1, 'cap' => 'butt', 'join' => 'miter', 'dash' => 3, 'color' => array(0, 0, 0));
    //     PDF::line(1, 56, 215, 56, $style3);
    //     $dr_total = 0;
    //     $cr_total = 0;
    //     $balance_total = 0;
    //     $std_balance = 0;
    //     $balance_total = 0;
    //     $dr_cr = "";

    //     // For Fee Hostel Ledger
    //     foreach ($hostel_fee_ledger_list as $key => $item) {

    //         if ($item->balance < 0) {
    //             $dr_cr = "Cr";
    //         } else {
    //             $dr_cr = "Dr";
    //         }
    //         $balance = abs($item->balance);
    //         $tbl .= '<tr>';
    //         $tbl .= '<td align="start">' . date('d-M-y', strtotime($item->transaction_date)) . '</td>';
    //         $tbl .= '<td align="start">' . $item->transaction_id . '</td>';
    //         $tbl .= '<td align="start">' . $item->account . '</td>';
    //         $tbl .= ' <td align="start">' . $item->class . '</td>';
    //         $tbl .= ' <td align="start">' . $item->narration . '</td>';
    //         $tbl .= '<td align="center">' . number_format($item->dr) . '</td>';
    //         $tbl .= '<td align="center">' . number_format($item->cr) . '</td>';
    //         $tbl .= '<td align="end">&nbsp;&nbsp;&nbsp;&nbsp;' . number_format($balance) . ' ' . $dr_cr . '</td>';
    //         $tbl .= '</tr>';
    //         $dr_total += $item->dr;
    //         $cr_total += $item->cr;
    //         $balance_total = $balance;

    //         $tbl .= '<tr><td colspan="8" style="height: 15px;"></td></tr>';
    //     }

    //     $tbl .= '<tr>';
    //     $tbl .= '<td align="start" style="border-top: 1px solid black;"><strong>Total:</strong></td>';
    //     $tbl .= '<td align="center" style="border-top: 1px solid black;"><strong></strong></td>';
    //     $tbl .= '<td align="center" style="border-top: 1px solid black;"><strong></strong></td>';
    //     $tbl .= '<td align="center" style="border-top: 1px solid black;"><strong></strong></td>';
    //     $tbl .= '<td align="center" style="border-top: 1px solid black;"><strong></strong></td>';
    //     $tbl .= '<td align="center" style="border-top: 1px solid black;"><strong>' . number_format($dr_total) . '</strong></td>';
    //     $tbl .= '<td align="center" style="border-top: 1px solid black;"><strong>' . number_format($cr_total) . '</strong></td>';
    //     $tbl .= '<td align="start" style="border-top: 1px solid black;"><strong>&nbsp;&nbsp;&nbsp;&nbsp;' . number_format($balance_total) . '</strong></td>';
    //     $tbl .= '</tr>';
    //     $tbl .= '</table>';

    //     // For Fee Hostel Ledger

    //     PDF::SetXY(5, 60);
    //     PDF::writeHTMLCell(210, 8, 5, 60, $tbl, 0, 0, 0, true, 'C', true);

    //     PDF::Output('Hostel Fee Ledger-' . $student_id . '.pdf', 'I');
    //     //Trial

    // }


     public function student_ledger_sd_pdf_hostel_fee_ledger($id)
    {
        $student_id = decrypt($id);

        // 1. Fetch Basic Data
        $university = DB::table('universities')->select('name', 'logo')->where('id', 1)->first();
        // Assuming fetchLowercaseResults is a helper function you use:
        if (function_exists('fetchLowercaseResults')) {
            $university = fetchLowercaseResults($university);
        }

        // Define Logo Path and Colors
        $logo = public_path($university->logo ?? '');
        $corporate_blue = [39, 93, 138];
        $light_gray = [240, 240, 240];

        // 2. Data Queries
        $merged_data = collect();
        if (isset($student_id)) {
            $hostel_fee_ledger_list = DB::select("
                SELECT *
                FROM (
                    -- Hostel Ledger
                    SELECT
                        transaction_date,
                        transaction_id,
                        narration,
                        dr,
                        cr,
                        semester_id,
                        (SELECT semester_name FROM semesters WHERE semester_id = a.semester_id) AS class,
                        detail_account_id,
                        (SELECT detail_account_title FROM detail_chart_of_accounts
                        WHERE detail_account_id = a.detail_account_id) AS account,
                        SUM(IFNULL(dr,0) - IFNULL(cr,0)) OVER (
                            ORDER BY transaction_date, semester_id, transaction_id, detail_account_id
                        ) AS balance
                    FROM student_hostel_ledger a
                    WHERE student_id = '$student_id'
                    UNION ALL
                    -- Security Ledger (Hostel Related)
                    SELECT
                        transaction_date,
                        transaction_id,
                        narration,
                        dr,
                        cr,
                        semester_id,
                        (SELECT semester_name FROM semesters WHERE semester_id = a.semester_id) AS class,
                        detail_account_id,
                        (SELECT detail_account_title FROM detail_chart_of_accounts
                        WHERE detail_account_id = a.detail_account_id) AS account,
                        SUM(IFNULL(dr,0) - IFNULL(cr,0)) OVER (
                            ORDER BY transaction_date, semester_id, transaction_id, detail_account_id
                        ) AS balance
                    FROM student_security_ledger a
                    WHERE student_id = '$student_id'
                    AND detail_account_id = 574
                    AND ledger_type = 'Hostel Related'
                ) AS combined

                ORDER BY transaction_date, semester_id, transaction_id, detail_account_id, dr
            ");
        }

        // Assuming fetchLowercaseResults is a helper function you use:
        if (function_exists('fetchLowercaseResults')) {
            $merged_data = fetchLowercaseResults($hostel_fee_ledger_list);
        }

        // 3. User & Student Meta Data
        $userprofile = session()->get('userinfo');
        $login_username = $userprofile->emp_name ?? 'N/A';

        $data = DB::table('students_enrollment_report')->where('student_id', $student_id)->first();

        // Assuming fetchLowercaseResults is a helper function you use:
        if (function_exists('fetchLowercaseResults')) {
            $data = fetchLowercaseResults($data);
        }

        if (!$data) {
            $data = (object)[
                'gender' => '',
                'student_name' => 'STUDENT NOT FOUND',
                'father_name' => 'N/A',
                'project' => 'N/A',
                'faculty' => 'N/A',
                'program' => 'N/A',
                'student_id' => 'N/A',
                'reg_no' => 'N/A',
            ];
        }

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
            $data,
            $login_username,
            $logo,
            $university,
            $corporate_blue,
            $light_gray
        ) extends TCPDF {
            protected $reportData;
            protected $loginUsername;
            protected $logo;
            protected $university;
            protected $corporateBlue;
            protected $lightGray;

            public function __construct(
                $orientation = 'P',
                $unit = 'mm',
                $format = 'A4',
                $unicode = true,
                $encoding = 'UTF-8',
                $encryption = null,
                $diskcache = false,
                $tcpdf_HREF = false,
                $reportData = null,
                $login_username = '',
                $logo = '',
                $university = null,
                $corporate_blue = [],
                $light_gray = []
            ) {
                parent::__construct($orientation, $unit, $format, $unicode, $encoding, $encryption, $diskcache, $tcpdf_HREF);

                $this->reportData = $reportData;
                $this->loginUsername = $login_username;
                $this->logo = $logo;
                $this->university = $university;
                $this->corporateBlue = $corporate_blue;
                $this->lightGray = $light_gray;
            }

            // -----------------------------------------------------------------------

            public function Header()
            {
                $data = $this->reportData;
                $login_username = $this->loginUsername;
                $logo = $this->logo;
                $university = $this->university;
                $corporate_blue = $this->corporateBlue;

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
                $this->Cell(0, 5, $data->project ?? '', 0, 1, 'L', 0, '', 0);

                // Faculty & Program
                $this->SetFont('times', 'I', 10);
                $this->SetX(33);
                $this->Cell(0, 5, ($data->faculty ?? '') . ' | ' . ($data->program ?? ''), 0, 1, 'L', 0, '', 0);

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

                // 4. REPORT TITLE
                $this->SetY($header_line_y + 1.5);
                $this->SetFont('helvetica', 'B', 14);
                $this->SetTextColor(0, 0, 0);
                $this->Cell(0, 5, 'STUDENT HOSTEL FEE LEDGER WITH SECURITY DEPOSIT', 0, 1, 'C', 0, '', 0);
                $this->Ln(2);

                // 5. STUDENT DETAILS (IN A BOX)
                $box_start_y = $this->GetY();
                $box_height = 14;
                $box_end_y = $box_start_y + $box_height;
                $box_border_style = ['all' => ['width' => 0.4, 'color' => $corporate_blue]];
                $label_w = 20;
                $value_w_id = 45;
                $col_gap = 5;
                $col_width_left = $label_w + $value_w_id;
                $col_width_right = $writable_width - $col_width_left - $col_gap;

                $this->Rect($margin_left, $box_start_y, $writable_width, $box_height, 'D', $box_border_style);

                // Horizontal mid-line
                $mid_y = $box_start_y + 7;
                $this->SetLineStyle(['width' => 0.2, 'color' => [150, 150, 150]]);
                $this->Line($margin_left, $mid_y, $page_width - $margin_right, $mid_y);

                // Vertical Line (Stops at mid-y to exclude the Name: row)
                $this->Line($margin_left + $col_width_left + ($col_gap / 2), $box_start_y, $margin_left + $col_width_left + ($col_gap / 2), $mid_y);

                $this->SetY($box_start_y + 1);
                $this->SetFont('helvetica', '', 10);

                $s_name = ($data->gender === "Female")
                    ? ($data->student_name ?? '') . " D/O " . ($data->father_name ?? '')
                    : ($data->student_name ?? '') . " S/O " . ($data->father_name ?? '');

                // Row 1 (Student ID & Enrollment)
                $this->SetX($margin_left + 1);
                $this->SetFont('helvetica', 'B', 9);
                $this->Cell($label_w, 5, 'Student ID:', 0, 0, 'L', 0, '', 0);
                $this->SetFont('helvetica', '', 9);
                $this->Cell($value_w_id, 5, ($data->student_id ?? ''), 0, 0, 'L', 0, '', 0);

                $this->SetX($margin_left + $col_width_left + $col_gap + 1);
                $this->SetFont('helvetica', 'B', 9);
                $this->Cell($label_w, 5, 'Enrollment:', 0, 0, 'L', 0, '', 0);
                $this->SetFont('helvetica', '', 9);
                $this->Cell($col_width_right - $label_w - 2, 5, ($data->reg_no ?? ''), 0, 1, 'L', 0, '', 0);

                // Row 2 (Name)
                $this->SetY($mid_y + 1);
                $this->SetX($margin_left + 1);
                $this->SetFont('helvetica', 'B', 9);
                $this->Cell($label_w, 5, 'Name:', 0, 0, 'L', 0, '', 0);
                $this->SetFont('helvetica', '', 9);
                $this->Cell($writable_width - $label_w - 2, 5, $s_name, 0, 1, 'L', 0, '', 0);

                $this->Ln(4);

                // Reset fill color for table header
                $this->SetFillColor(255, 255, 255);

                // ** TABLE HEADER **
                // Col Widths: [Trans Date (20), Trans ID (15), Account (30), Sem. (12), Narration (78), Dr (15), Cr (15), Balance (15)] -> Total 200mm
                $col_widths = [20, 15, 30, 12, 78, 15, 15, 15];
                $col_names = ["Trans Date", "Trans ID", "Account", "Sem.", "Narration", "Dr", "Cr", "Balance"];
                $col_aligns = ["C", "C", "L", "C", "L", "L", "L", "L"];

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
                    // Ensure all header cells start at the same Y
                    $this->MultiCell($w, 7, $col_names[$key], $header_border_style, $col_aligns[$key], 1, 0, $start_x, $y_header_start, true, 0, false, true, 7, 'M', true);
                    $start_x += $w;
                }
                $this->Ln(7);

                $this->SetTextColor(0, 0, 0);
                $this->SetFillColor(255, 255, 255);
            }

            public function Footer()
            {
                $corporate_blue = $this->corporateBlue;

                $page_width = 210;
                $margin_left = 5;
                $writable_width = $page_width - ($margin_left * 2);

                // 1. Signature Box Dimensions and Positioning
                $col_width = $writable_width / 4;
                $box_height = 16;
                $box_start_y = -35;

                $internal_border_style = ['R' => ['width' => 0.2, 'color' => [150, 150, 150]]];
                $labels = ["PREPARED BY", "CHECKED BY", "VERIFIED BY", "AUDITOR/APPROVER"];

                $this->SetY($box_start_y);
                $this->SetX($margin_left);
                $box_border_style = ['all' => ['width' => 0.4, 'color' => $corporate_blue]];
                $this->Rect($margin_left, $this->GetY(), $writable_width, $box_height, 'D', $box_border_style);

                // 2. Draw Header/Label Row
                $label_height = 5;
                $this->SetY($box_start_y + 1);
                $this->SetFont('helvetica', 'B', 8);
                $this->SetTextColor(0, 0, 0);
                $this->SetFillColor(240, 240, 240);

                for ($i = 0; $i < 4; $i++) {
                    $border = ($i < 3) ? $internal_border_style : 0;
                    $this->SetX($margin_left + ($col_width * $i));
                    $this->Cell($col_width, $label_height, $labels[$i], $border, 0, 'C', 1, '', 0, false, 'T', 'M');
                }
                $this->Ln();

                // 3. Draw Signature Line Row
                $line_y = $this->GetY() + 4;
                $this->SetY($box_start_y + 1 + $label_height + 1);

                for ($i = 0; $i < 4; $i++) {
                    $current_x = $margin_left + ($col_width * $i);
                    $line_start_x = $current_x + 5;
                    $line_end_x = $current_x + $col_width - 5;
                    $this->SetLineStyle(['width' => 0.3, 'color' => [0, 0, 0]]);
                    $this->Line($line_start_x, $line_y, $line_end_x, $line_y);
                }

                // 4. Footer Message & Generated On Time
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
        $pdf->SetTitle('Student Hostel Fee Ledger With Security Deposit - ' . ($data->student_id ?? 'N/A'));
        $pdf->SetSubject('Student Hostel Fee Ledger With Security Deposit');

        // Set Left and Right Margins to 5mm
        $pdf->SetMargins(5, 76, 5);
        $pdf->SetAutoPageBreak(TRUE, 40);
        $pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

        $pdf->AddPage();

        // =========================================================
        // MAIN TABLE BODY
        // =========================================================

        // Col Widths: [Trans Date (20), Trans ID (15), Account (30), Sem. (12), Narration (78), Dr (15), Cr (15), Balance (15)] -> Total 200mm
        $w1 = 20;
        $w2 = 15;
        $w3 = 30;
        $w4 = 12;
        $w5 = 78;
        $w6 = 15;
        $w7 = 15;
        $w8 = 15;

        $margin_left = 5;

        // Border style for data rows
        $data_border_style = [
            'T' => ['width' => 0.1, 'color' => [150, 150, 150]],
            'B' => ['width' => 0.2, 'color' => [100, 100, 100]], // Slightly thicker bottom border
            'L' => ['width' => 0.1, 'color' => [150, 150, 150]],
            'R' => ['width' => 0.1, 'color' => [150, 150, 150]]
        ];

        // Loop Variables
        $dr_total = 0;
        $cr_total = 0;
        $running_balance = 0;
        $row_count = 0;

        // Set Font for Data Rows
        $pdf->SetFont('helvetica', '', 8);

        foreach ($merged_data as $item) {
            $row_count++;

            $fill_color = ($row_count % 2 == 0) ? $light_gray : [255, 255, 255];
            $fill = ($row_count % 2 == 0) ? 1 : 0;
            $pdf->SetFillColor($fill_color[0], $fill_color[1], $fill_color[2]);

            $debit = (float)($item->dr ?? 0);
            $credit = (float)($item->cr ?? 0);

            $dr_total += $debit;
            $cr_total += $credit;
            $running_balance += $debit - $credit;

            // Narration Cleanup logic
            $description = $item->narration;
            if (str_contains($description, '00:00:00') && class_exists('\Carbon\Carbon') && preg_match('/\d{4}-\d{2}-\d{2}/', $description, $matches)) {
                $formattedDate = Carbon\Carbon::parse($matches[0])->format('d-M-Y');
                $description = str_replace($matches[0] . ' 00:00:00', $formattedDate, $description);
            }

            $dr_cr = ($running_balance < 0) ? "Cr" : "Dr";
            $balance = abs($running_balance);

            // --- Calculate Row Height ---
            $pdf->SetFont('helvetica', '', 8);
            $narration_height = $pdf->getStringHeight($w5 - 1, $description, false, true, '', 0);
            $account_height = $pdf->getStringHeight($w3 - 1, $item->account ?? '', false, true, '', 0);
            $row_height = max(6, $narration_height, $account_height) + 1;

            // Check for page break using the public wrapper
            $pdf->PublicCheckPageBreak($row_height);

            $x = $margin_left;
            $y_start = $pdf->GetY();


            // 1. Trans Date
            $pdf->MultiCell($w1, $row_height, date('d-M-Y', strtotime($item->transaction_date)), $data_border_style, 'C', $fill, 0, $x, $y_start, true, 0, false, true, $row_height, 'M');
            $x += $w1;

            // 2. Trans ID
            $pdf->MultiCell($w2, $row_height, ($item->transaction_id ?? ''), $data_border_style, 'C', $fill, 0, $x, $y_start, true, 0, false, true, $row_height, 'M');
            $x += $w2;

            // 3. Account
            $pdf->MultiCell($w3, $row_height, ($item->account ?? ''), $data_border_style, 'L', $fill, 0, $x, $y_start, true, 0, false, true, $row_height, 'M');
            $x += $w3;

            // 4. Semester
            $pdf->MultiCell($w4, $row_height, ($item->class ?? ''), $data_border_style, 'C', $fill, 0, $x, $y_start, true, 0, false, true, $row_height, 'M');
            $x += $w4;

            // 5. Narration
            $pdf->MultiCell($w5, $row_height, ($description ?? ''), $data_border_style, 'L', $fill, 0, $x, $y_start, true, 0, false, true, $row_height, 'M');
            $x += $w5;

            // 6. Dr
            $pdf->MultiCell($w6, $row_height, ($debit > 0 ? number_format($debit) : '-'), $data_border_style, 'L', $fill, 0, $x, $y_start, true, 0, false, true, $row_height, 'M');
            $x += $w6;

            // 7. Cr
            $pdf->MultiCell($w7, $row_height, ($credit > 0 ? number_format($credit) : '-'), $data_border_style, 'L', $fill, 0, $x, $y_start, true, 0, false, true, $row_height, 'M');
            $x += $w7;

            // 8. Balance
            $pdf->SetFont('helvetica', 'B', 8);
            $pdf->MultiCell($w8, $row_height, number_format($balance) . ' ' . $dr_cr, $data_border_style, 'L', $fill, 1, $x, $y_start, true, 0, false, true, $row_height, 'M');
            $pdf->SetFont('helvetica', '', 8);
        }

        // --- GRAND TOTAL ROW ---
        $total_row_height = 7;
        $x = $margin_left;
        $y_start = $pdf->GetY();

        // --- GRAND TOTAL ROW ---
        $total_border_style = ['all' => ['width' => 0.5, 'color' => [0, 0, 0]]];
        $total_fill_color = [220, 220, 220];
        $colspan_width = $w1 + $w2 + $w3 + $w4 + $w5;

        $pdf->SetFillColor($total_fill_color[0], $total_fill_color[1], $total_fill_color[2]);
        $pdf->SetFont('helvetica', 'B', 9);
        $pdf->SetTextColor(0, 0, 0);

        $x = $margin_left;
        $y_start = $pdf->GetY();
        $line_height = $total_row_height;

        // 1. Colspan (GRAND TOTAL:)
        $pdf->MultiCell($colspan_width, $line_height, 'GRAND TOTAL:', 1, 'L', 1, 0, $x, $y_start, true, 0, false, true, $line_height, 'M');
        $x += $colspan_width;

        // 2. Dr Total
        $pdf->MultiCell($w6, $line_height, number_format($dr_total), 1, 'L', 1, 0, $x, $y_start, true, 0, false, true, $line_height, 'M');
        $x += $w6;

        // 3. Cr Total
        $pdf->MultiCell($w7, $line_height, number_format($cr_total), 1, 'L', 1, 0, $x, $y_start, true, 0, false, true, $line_height, 'M');
        $x += $w7;

        // 4. Final Balance
        $final_balance_text = number_format(abs($running_balance)) . ' ' . (($running_balance < 0) ? "Cr" : "Dr");
        $pdf->MultiCell($w8, $line_height, $final_balance_text, 1, 'L', 1, 1, $x, $y_start, true, 0, false, true, $line_height, 'M');

        // --- NEECHEY JUGAAR HUE WE HAI: I have draw a manual bottom line across the entire Grand Total row ---
        $pdf->SetLineStyle(['width' => 0.5, 'color' => [0, 0, 0]]);
        $pdf->Line($margin_left, $y_start + $line_height, $margin_left + $w1 + $w2 + $w3 + $w4 + $w5 + $w6 + $w7 + $w8, $y_start + $line_height);


        // Output PDF
        $pdf->Output('Student_Hostel_Fee_Ledger_with_Security_Deposit-' . $student_id . '.pdf', 'I');
    }

//     public function student_ledger_sd_pdf_hostel_fee_ledger($id)
//     {
//         $student_id = decrypt($id);
//        $hostel_fee_ledger_list = DB::select("

//     SELECT *
//     FROM (
//         -- Hostel Ledger
//         SELECT
//             transaction_date,
//             transaction_id,
//             narration,
//             dr,
//             cr,
//             semester_id,
//             (SELECT semester_name FROM semesters WHERE semester_id = a.semester_id) AS class,
//             detail_account_id,
//             (SELECT detail_account_title FROM detail_chart_of_accounts
//              WHERE detail_account_id = a.detail_account_id) AS account,
//             SUM(IFNULL(dr,0) - IFNULL(cr,0)) OVER (
//                 ORDER BY transaction_date, semester_id, transaction_id, detail_account_id
//             ) AS balance
//         FROM student_hostel_ledger a
//         WHERE student_id = '$student_id'

//         UNION ALL

//         -- Security Ledger (Hostel Related)
//         SELECT
//             transaction_date,
//             transaction_id,
//             narration,
//             dr,
//             cr,
//             semester_id,
//             (SELECT semester_name FROM semesters WHERE semester_id = a.semester_id) AS class,
//             detail_account_id,
//             (SELECT detail_account_title FROM detail_chart_of_accounts
//              WHERE detail_account_id = a.detail_account_id) AS account,
//             SUM(IFNULL(dr,0) - IFNULL(cr,0)) OVER (
//                 ORDER BY transaction_date, semester_id, transaction_id, detail_account_id
//             ) AS balance
//         FROM student_security_ledger a
//         WHERE student_id = '$student_id'
//           AND detail_account_id = 574
//           AND ledger_type = 'Hostel Related'
//     ) AS combined

//     ORDER BY transaction_date, semester_id, transaction_id, detail_account_id, dr

// ");
// $hostel_fee_ledger_list = fetchLowercaseResults($hostel_fee_ledger_list);
//         // dd($hostel_fee_ledger_list);
//         // set document information
//         //AR
//         //***SET HEADER***
//         $userprofile = session()->get('userinfo');
//         $login_username = $userprofile->emp_name;
//         $data = DB::table('students_enrollment_report')->where('student_id', $student_id)->first();
//         $data = fetchLowercaseResults($data);
//         PDF::setHeaderCallback(function ($pdf) use ($data, $login_username) {

//             PDF::SetFont('times', '', 9);
//             PDF::Text(145, 43, "From the Desk of");
//             PDF::SetFont('times', 'B', 9);
//             PDF::Text(169, 43, $login_username);
//             // Set font
//             // $userutl = url("/public/assets/images/payslip-logo.jpg");
//             // PDF::Image($userutl, 48, 0, 20, 20, 'JPG', '', 'T', false, 0, '', false, false, 0, false, false, false);
//             // PDF::SetXY(0, 0);

//             PDF::SetFont('times', '', 18);
//             PDF::Text(67, 3, "HAMDARD UNIVERSITY");

//             PDF::SetFont('times', '', 10);
//             PDF::Text(67, 10, "" . $data->project . "");

//             PDF::SetFont('times', '', 10);
//             PDF::Text(67, 14, "" . $data->faculty . "");

//             PDF::SetFont('times', '', 10);
//             PDF::Text(67, 18, "" . $data->program . "");

//             PDF::SetFont('times', '', 13);
//             PDF::Text(50, 24, "Student Hostel Fee Ledger With Security Deposit");
//             PDF::line(50, 30, 142, 30);

//             PDF::SetFont('times', '', 10);
//             PDF::Text(1, 33, "Enrollment No: " . $data->reg_no . "");

//             PDF::SetFont('times', '', 10);
//             PDF::Text(1, 38, "Student ID:       " . $data->student_id . " ");

//             PDF::SetFont('times', '', 10);
//             if ($data->gender == "Female") {
//                 PDF::Text(1, 43, "Student Name:  " . $data->student_name . " D/O " . $data->father_name . "");
//             } else {
//                 PDF::Text(1, 43, "Student Name:  " . $data->student_name . " S/O " . $data->father_name . "");
//             }




//             $PgNo = "Page " . PDF::getAliasNumPage() . " of " . PDF::getAliasNbPages();
//             PDF::SetFont('times', '', 9);
//             PDF::Text(180, 2, " " . $PgNo . " ");

//             PDF::SetFont('times', '', 9);
//             PDF::Text(180, 6, " " . date('D d M Y') . "");

//             PDF::SetFont('times', '', 9);
//             PDF::Text(182, 10, "(" . date('h:m a') . ")");

//             $style2 = array('width' => 0.1, 'cap' => 'butt', 'join' => 'miter', 'dash' => 3, 'color' => array(0, 0, 0));
//             PDF::line(1, 51, 209, 51, $style2);

//             PDF::SetFont('times', '', 8);

//             $tbl = '<table>
//         <tr>
//         <th align="start">TransDate</th>
//         <th align="start">TransID</th>
//         <th align="start">Account</th>
//         <th align="start">Semester</th>
//         <th align="start">Narration</th>
//         <th align="center">Dr</th>
//         <th align="center">Cr</th>
//         <th align="end">Balance</th>
//         </tr> <tr> <td></td></tr>';

//             $pdf->SetXY(5, 60);
//             $pdf->writeHTMLCell(210, 8, 5, 52, $tbl, 0, 0, 0, true, 'C', true);

//             $style3 = array('width' => 0.1, 'cap' => 'butt', 'join' => 'miter', 'dash' => 3, 'color' => array(0, 0, 0));
//             PDF::line(1, 56, 215, 56, $style3);
//             // Set font

//             $pdf->SetY(-500);
//             $pdf->SetFont('helvetica', 'I', 8);
//             PDF::Cell(517, 1, 'Page ' . $pdf->getAliasNumPage() . '/' . $pdf->getAliasNbPages(), 0, false, 'C', 0, '', 0, false, 'T', 'M');
//         });

//         //***SET Footer***
//         PDF::setFooterCallback(function ($pdf) {

//             // Position at 15 mm from bottom
//             $pdf->SetY(-15);
//             // Set font
//             $pdf->SetFont('helvetica', 'I', 8);
//             // Page number
//             $style28 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
//             PDF::line(5, 285, 40, 285, $style28);

//             PDF::SetFont('helvetica', 'R', 9);
//             PDF::Text(15, 287, "Accountant");

//             $style29 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
//             PDF::line(45, 285, 80, 285, $style29);

//             PDF::SetFont('helvetica', 'R', 9);
//             PDF::Text(55, 287, "Account Head");

//             $style31 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
//             PDF::line(85, 285, 120, 285, $style31);

//             PDF::SetFont('helvetica', 'R', 9);
//             PDF::Text(95, 287, "Director Finance");

//             $style16 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
//             PDF::line(125, 285, 160, 285, $style16);

//             PDF::SetFont('helvetica', 'R', 9);
//             PDF::Text(135, 287, "Registrar");

//             $style17 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
//             PDF::line(165, 285, 200, 285, $style17);

//             PDF::SetFont('helvetica', 'R', 9);
//             PDF::Text(175, 287, "Vice Chancellor");
//         });
//         //AR
//         PDF::SetAuthor('HAMDARD UNIVERSITY');
//         PDF::SetTitle('Student Hostel Fee Ledger');
//         PDF::SetSubject('Student Hostel Fee Ledger');
//         PDF::SetKeywords('TCPDF, PDF, example, test, guide');

//         // set margins
//         PDF::SetMargins(24, 60);
//         // set auto page breaks
//         PDF::SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

//         // set image scale factor
//         PDF::setImageScale(PDF_IMAGE_SCALE_RATIO);
//         PDF::AddPage();

//         PDF::SetFont('times', '', 8);

//         $tbl = '<table>';

//         $style3 = array('width' => 0.1, 'cap' => 'butt', 'join' => 'miter', 'dash' => 3, 'color' => array(0, 0, 0));
//         PDF::line(1, 56, 215, 56, $style3);
//         $dr_total = 0;
//         $cr_total = 0;
//         $balance_total = 0;
//         $std_balance = 0;
//         $balance_total = 0;
//         $dr_cr = "";

//         // For Fee Hostel Ledger
//         foreach ($hostel_fee_ledger_list as $key => $item) {

//             if ($item->balance < 0) {
//                 $dr_cr = "Cr";
//             } else {
//                 $dr_cr = "Dr";
//             }
//             $balance = abs($item->balance);
//             $tbl .= '<tr>';
//             $tbl .= '<td align="start">' . date('d-M-y', strtotime($item->transaction_date)) . '</td>';
//             $tbl .= '<td align="start">' . $item->transaction_id . '</td>';
//             $tbl .= '<td align="start">' . $item->account . '</td>';
//             $tbl .= ' <td align="start">' . $item->class . '</td>';
//             $tbl .= ' <td align="start">' . $item->narration . '</td>';
//             $tbl .= '<td align="center">' . number_format($item->dr) . '</td>';
//             $tbl .= '<td align="center">' . number_format($item->cr) . '</td>';
//             $tbl .= '<td align="end">&nbsp;&nbsp;&nbsp;&nbsp;' . number_format($balance) . ' ' . $dr_cr . '</td>';
//             $tbl .= '</tr>';
//             $dr_total += $item->dr;
//             $cr_total += $item->cr;
//             $balance_total = $balance;

//             $tbl .= '<tr><td colspan="8" style="height: 15px;"></td></tr>';
//         }

//         $tbl .= '<tr>';
//         $tbl .= '<td align="start" style="border-top: 1px solid black;"><strong>Total:</strong></td>';
//         $tbl .= '<td align="center" style="border-top: 1px solid black;"><strong></strong></td>';
//         $tbl .= '<td align="center" style="border-top: 1px solid black;"><strong></strong></td>';
//         $tbl .= '<td align="center" style="border-top: 1px solid black;"><strong></strong></td>';
//         $tbl .= '<td align="center" style="border-top: 1px solid black;"><strong></strong></td>';
//         $tbl .= '<td align="center" style="border-top: 1px solid black;"><strong>' . number_format($dr_total) . '</strong></td>';
//         $tbl .= '<td align="center" style="border-top: 1px solid black;"><strong>' . number_format($cr_total) . '</strong></td>';
//         $tbl .= '<td align="start" style="border-top: 1px solid black;"><strong>&nbsp;&nbsp;&nbsp;&nbsp;' . number_format($balance_total) . '</strong></td>';
//         $tbl .= '</tr>';
//         $tbl .= '</table>';

//         // For Fee Hostel Ledger

//         PDF::SetXY(5, 60);
//         PDF::writeHTMLCell(210, 8, 5, 60, $tbl, 0, 0, 0, true, 'C', true);

//         PDF::Output('Student Hostel Fee Ledger With Security Deposit-' . $student_id . '.pdf', 'I');
//         //Trial

//     }


   public function student_ledger_pdf_transport_fee_ledger($id)
    {
        $student_id = decrypt($id);

        // 1. Fetch Basic Data
        $university = DB::table('universities')->select('name', 'logo')->where('id', 1)->first();
        // Assuming fetchLowercaseResults is a helper function you use:
        if (function_exists('fetchLowercaseResults')) {
            $university = fetchLowercaseResults($university);
        }

        // Define Logo Path and Colors
        $logo = public_path($university->logo ?? '');
        $corporate_blue = [39, 93, 138];
        $light_gray = [240, 240, 240];

        // 2. Data Queries
        $merged_data = collect();
        if (isset($student_id)) {
           $transport_fee_ledger_list = DB::select("

    SELECT
        transaction_date,
        transaction_id,
        narration,
        dr,
        cr,
        semester_id,
        (SELECT semester_name FROM semesters WHERE semester_id = a.semester_id) AS class,
        detail_account_id,
        (SELECT detail_account_title FROM detail_chart_of_accounts
         WHERE detail_account_id = a.detail_account_id) AS account,
        SUM(IFNULL(dr,0) - IFNULL(cr,0)) OVER (
            ORDER BY transaction_date, semester_id, transaction_id, detail_account_id
        ) AS balance
    FROM student_transport_ledger a
    WHERE student_id = '$student_id'
    ORDER BY transaction_date, semester_id, transaction_id, detail_account_id, dr

");
        }

        // Assuming fetchLowercaseResults is a helper function you use:
        if (function_exists('fetchLowercaseResults')) {
            $merged_data = fetchLowercaseResults($transport_fee_ledger_list);
        }

        // 3. User & Student Meta Data
        $userprofile = session()->get('userinfo');
        $login_username = $userprofile->emp_name ?? 'N/A';

        $data = DB::table('students_enrollment_report')->where('student_id', $student_id)->first();

        // Assuming fetchLowercaseResults is a helper function you use:
        if (function_exists('fetchLowercaseResults')) {
            $data = fetchLowercaseResults($data);
        }

        if (!$data) {
            $data = (object)[
                'gender' => '',
                'student_name' => 'STUDENT NOT FOUND',
                'father_name' => 'N/A',
                'project' => 'N/A',
                'faculty' => 'N/A',
                'program' => 'N/A',
                'student_id' => 'N/A',
                'reg_no' => 'N/A',
            ];
        }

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
            $data,
            $login_username,
            $logo,
            $university,
            $corporate_blue,
            $light_gray
        ) extends TCPDF {
            protected $reportData;
            protected $loginUsername;
            protected $logo;
            protected $university;
            protected $corporateBlue;
            protected $lightGray;

            public function __construct(
                $orientation = 'P',
                $unit = 'mm',
                $format = 'A4',
                $unicode = true,
                $encoding = 'UTF-8',
                $encryption = null,
                $diskcache = false,
                $tcpdf_HREF = false,
                $reportData = null,
                $login_username = '',
                $logo = '',
                $university = null,
                $corporate_blue = [],
                $light_gray = []
            ) {
                parent::__construct($orientation, $unit, $format, $unicode, $encoding, $encryption, $diskcache, $tcpdf_HREF);

                $this->reportData = $reportData;
                $this->loginUsername = $login_username;
                $this->logo = $logo;
                $this->university = $university;
                $this->corporateBlue = $corporate_blue;
                $this->lightGray = $light_gray;
            }

            // -----------------------------------------------------------------------

            public function Header()
            {
                $data = $this->reportData;
                $login_username = $this->loginUsername;
                $logo = $this->logo;
                $university = $this->university;
                $corporate_blue = $this->corporateBlue;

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
                $this->Cell(0, 5, $data->project ?? '', 0, 1, 'L', 0, '', 0);

                // Faculty & Program
                $this->SetFont('times', 'I', 10);
                $this->SetX(33);
                $this->Cell(0, 5, ($data->faculty ?? '') . ' | ' . ($data->program ?? ''), 0, 1, 'L', 0, '', 0);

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

                // 4. REPORT TITLE
                $this->SetY($header_line_y + 1.5);
                $this->SetFont('helvetica', 'B', 14);
                $this->SetTextColor(0, 0, 0);
                $this->Cell(0, 5, 'STUDENT TRANSPORT FEE LEDGER', 0, 1, 'C', 0, '', 0);
                $this->Ln(2);

                // 5. STUDENT DETAILS (IN A BOX)
                $box_start_y = $this->GetY();
                $box_height = 14;
                $box_end_y = $box_start_y + $box_height;
                $box_border_style = ['all' => ['width' => 0.4, 'color' => $corporate_blue]];
                $label_w = 20;
                $value_w_id = 45;
                $col_gap = 5;
                $col_width_left = $label_w + $value_w_id;
                $col_width_right = $writable_width - $col_width_left - $col_gap;

                $this->Rect($margin_left, $box_start_y, $writable_width, $box_height, 'D', $box_border_style);

                // Horizontal mid-line
                $mid_y = $box_start_y + 7;
                $this->SetLineStyle(['width' => 0.2, 'color' => [150, 150, 150]]);
                $this->Line($margin_left, $mid_y, $page_width - $margin_right, $mid_y);

                // Vertical Line (Stops at mid-y to exclude the Name: row)
                $this->Line($margin_left + $col_width_left + ($col_gap / 2), $box_start_y, $margin_left + $col_width_left + ($col_gap / 2), $mid_y);

                $this->SetY($box_start_y + 1);
                $this->SetFont('helvetica', '', 10);

                $s_name = ($data->gender === "Female")
                    ? ($data->student_name ?? '') . " D/O " . ($data->father_name ?? '')
                    : ($data->student_name ?? '') . " S/O " . ($data->father_name ?? '');

                // Row 1 (Student ID & Enrollment)
                $this->SetX($margin_left + 1);
                $this->SetFont('helvetica', 'B', 9);
                $this->Cell($label_w, 5, 'Student ID:', 0, 0, 'L', 0, '', 0);
                $this->SetFont('helvetica', '', 9);
                $this->Cell($value_w_id, 5, ($data->student_id ?? ''), 0, 0, 'L', 0, '', 0);

                $this->SetX($margin_left + $col_width_left + $col_gap + 1);
                $this->SetFont('helvetica', 'B', 9);
                $this->Cell($label_w, 5, 'Enrollment:', 0, 0, 'L', 0, '', 0);
                $this->SetFont('helvetica', '', 9);
                $this->Cell($col_width_right - $label_w - 2, 5, ($data->reg_no ?? ''), 0, 1, 'L', 0, '', 0);

                // Row 2 (Name)
                $this->SetY($mid_y + 1);
                $this->SetX($margin_left + 1);
                $this->SetFont('helvetica', 'B', 9);
                $this->Cell($label_w, 5, 'Name:', 0, 0, 'L', 0, '', 0);
                $this->SetFont('helvetica', '', 9);
                $this->Cell($writable_width - $label_w - 2, 5, $s_name, 0, 1, 'L', 0, '', 0);

                $this->Ln(4);

                // Reset fill color for table header
                $this->SetFillColor(255, 255, 255);

                // ** TABLE HEADER **
                // Col Widths: [Trans Date (20), Trans ID (15), Account (30), Sem. (12), Narration (78), Dr (15), Cr (15), Balance (15)] -> Total 200mm
                $col_widths = [20, 15, 30, 12, 78, 15, 15, 15];
                $col_names = ["Trans Date", "Trans ID", "Account", "Sem.", "Narration", "Dr", "Cr", "Balance"];
                $col_aligns = ["C", "C", "L", "C", "L", "L", "L", "L"];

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
                    // Ensure all header cells start at the same Y
                    $this->MultiCell($w, 7, $col_names[$key], $header_border_style, $col_aligns[$key], 1, 0, $start_x, $y_header_start, true, 0, false, true, 7, 'M', true);
                    $start_x += $w;
                }
                $this->Ln(7);

                $this->SetTextColor(0, 0, 0);
                $this->SetFillColor(255, 255, 255);
            }

            public function Footer()
            {
                $corporate_blue = $this->corporateBlue;

                $page_width = 210;
                $margin_left = 5;
                $writable_width = $page_width - ($margin_left * 2);

                // 1. Signature Box Dimensions and Positioning
                $col_width = $writable_width / 4;
                $box_height = 16;
                $box_start_y = -35;

                $internal_border_style = ['R' => ['width' => 0.2, 'color' => [150, 150, 150]]];
                $labels = ["PREPARED BY", "CHECKED BY", "VERIFIED BY", "AUDITOR/APPROVER"];

                $this->SetY($box_start_y);
                $this->SetX($margin_left);
                $box_border_style = ['all' => ['width' => 0.4, 'color' => $corporate_blue]];
                $this->Rect($margin_left, $this->GetY(), $writable_width, $box_height, 'D', $box_border_style);

                // 2. Draw Header/Label Row
                $label_height = 5;
                $this->SetY($box_start_y + 1);
                $this->SetFont('helvetica', 'B', 8);
                $this->SetTextColor(0, 0, 0);
                $this->SetFillColor(240, 240, 240);

                for ($i = 0; $i < 4; $i++) {
                    $border = ($i < 3) ? $internal_border_style : 0;
                    $this->SetX($margin_left + ($col_width * $i));
                    $this->Cell($col_width, $label_height, $labels[$i], $border, 0, 'C', 1, '', 0, false, 'T', 'M');
                }
                $this->Ln();

                // 3. Draw Signature Line Row
                $line_y = $this->GetY() + 4;
                $this->SetY($box_start_y + 1 + $label_height + 1);

                for ($i = 0; $i < 4; $i++) {
                    $current_x = $margin_left + ($col_width * $i);
                    $line_start_x = $current_x + 5;
                    $line_end_x = $current_x + $col_width - 5;
                    $this->SetLineStyle(['width' => 0.3, 'color' => [0, 0, 0]]);
                    $this->Line($line_start_x, $line_y, $line_end_x, $line_y);
                }

                // 4. Footer Message & Generated On Time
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
        $pdf->SetTitle('Student Transport Fee Ledger - ' . ($data->student_id ?? 'N/A'));
        $pdf->SetSubject('Student Transport Fee Ledger');

        // Set Left and Right Margins to 5mm
        $pdf->SetMargins(5, 76, 5);
        $pdf->SetAutoPageBreak(TRUE, 40);
        $pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

        $pdf->AddPage();

        // =========================================================
        // MAIN TABLE BODY
        // =========================================================

        // Col Widths: [Trans Date (20), Trans ID (15), Account (30), Sem. (12), Narration (78), Dr (15), Cr (15), Balance (15)] -> Total 200mm
        $w1 = 20;
        $w2 = 15;
        $w3 = 30;
        $w4 = 12;
        $w5 = 78;
        $w6 = 15;
        $w7 = 15;
        $w8 = 15;

        $margin_left = 5;

        // Border style for data rows
        $data_border_style = [
            'T' => ['width' => 0.1, 'color' => [150, 150, 150]],
            'B' => ['width' => 0.2, 'color' => [100, 100, 100]], // Slightly thicker bottom border
            'L' => ['width' => 0.1, 'color' => [150, 150, 150]],
            'R' => ['width' => 0.1, 'color' => [150, 150, 150]]
        ];

        // Loop Variables
        $dr_total = 0;
        $cr_total = 0;
        $running_balance = 0;
        $row_count = 0;

        // Set Font for Data Rows
        $pdf->SetFont('helvetica', '', 8);

        foreach ($merged_data as $item) {
            $row_count++;

            $fill_color = ($row_count % 2 == 0) ? $light_gray : [255, 255, 255];
            $fill = ($row_count % 2 == 0) ? 1 : 0;
            $pdf->SetFillColor($fill_color[0], $fill_color[1], $fill_color[2]);

            $debit = (float)($item->dr ?? 0);
            $credit = (float)($item->cr ?? 0);

            $dr_total += $debit;
            $cr_total += $credit;
            $running_balance += $debit - $credit;

            // Narration Cleanup logic
            $description = $item->narration;
            if (str_contains($description, '00:00:00') && class_exists('\Carbon\Carbon') && preg_match('/\d{4}-\d{2}-\d{2}/', $description, $matches)) {
                $formattedDate = Carbon\Carbon::parse($matches[0])->format('d-M-Y');
                $description = str_replace($matches[0] . ' 00:00:00', $formattedDate, $description);
            }

            $dr_cr = ($running_balance < 0) ? "Cr" : "Dr";
            $balance = abs($running_balance);

            // --- Calculate Row Height ---
            $pdf->SetFont('helvetica', '', 8);
            $narration_height = $pdf->getStringHeight($w5 - 1, $description, false, true, '', 0);
            $account_height = $pdf->getStringHeight($w3 - 1, $item->account ?? '', false, true, '', 0);
            $row_height = max(6, $narration_height, $account_height) + 1;

            // Check for page break using the public wrapper
            $pdf->PublicCheckPageBreak($row_height);

            $x = $margin_left;
            $y_start = $pdf->GetY();


            // 1. Trans Date
            $pdf->MultiCell($w1, $row_height, date('d-M-Y', strtotime($item->transaction_date)), $data_border_style, 'C', $fill, 0, $x, $y_start, true, 0, false, true, $row_height, 'M');
            $x += $w1;

            // 2. Trans ID
            $pdf->MultiCell($w2, $row_height, ($item->transaction_id ?? ''), $data_border_style, 'C', $fill, 0, $x, $y_start, true, 0, false, true, $row_height, 'M');
            $x += $w2;

            // 3. Account
            $pdf->MultiCell($w3, $row_height, ($item->account ?? ''), $data_border_style, 'L', $fill, 0, $x, $y_start, true, 0, false, true, $row_height, 'M');
            $x += $w3;

            // 4. Semester
            $pdf->MultiCell($w4, $row_height, ($item->class ?? ''), $data_border_style, 'C', $fill, 0, $x, $y_start, true, 0, false, true, $row_height, 'M');
            $x += $w4;

            // 5. Narration
            $pdf->MultiCell($w5, $row_height, ($description ?? ''), $data_border_style, 'L', $fill, 0, $x, $y_start, true, 0, false, true, $row_height, 'M');
            $x += $w5;

            // 6. Dr
            $pdf->MultiCell($w6, $row_height, ($debit > 0 ? number_format($debit) : '-'), $data_border_style, 'L', $fill, 0, $x, $y_start, true, 0, false, true, $row_height, 'M');
            $x += $w6;

            // 7. Cr
            $pdf->MultiCell($w7, $row_height, ($credit > 0 ? number_format($credit) : '-'), $data_border_style, 'L', $fill, 0, $x, $y_start, true, 0, false, true, $row_height, 'M');
            $x += $w7;

            // 8. Balance
            $pdf->SetFont('helvetica', 'B', 8);
            $pdf->MultiCell($w8, $row_height, number_format($balance) . ' ' . $dr_cr, $data_border_style, 'L', $fill, 1, $x, $y_start, true, 0, false, true, $row_height, 'M');
            $pdf->SetFont('helvetica', '', 8);
        }

        // --- GRAND TOTAL ROW ---
        $total_row_height = 7;
        $x = $margin_left;
        $y_start = $pdf->GetY();

        // --- GRAND TOTAL ROW ---
        $total_border_style = ['all' => ['width' => 0.5, 'color' => [0, 0, 0]]];
        $total_fill_color = [220, 220, 220];
        $colspan_width = $w1 + $w2 + $w3 + $w4 + $w5;

        $pdf->SetFillColor($total_fill_color[0], $total_fill_color[1], $total_fill_color[2]);
        $pdf->SetFont('helvetica', 'B', 9);
        $pdf->SetTextColor(0, 0, 0);

        $x = $margin_left;
        $y_start = $pdf->GetY();
        $line_height = $total_row_height;

        // 1. Colspan (GRAND TOTAL:)
        $pdf->MultiCell($colspan_width, $line_height, 'GRAND TOTAL:', 1, 'L', 1, 0, $x, $y_start, true, 0, false, true, $line_height, 'M');
        $x += $colspan_width;

        // 2. Dr Total
        $pdf->MultiCell($w6, $line_height, number_format($dr_total), 1, 'L', 1, 0, $x, $y_start, true, 0, false, true, $line_height, 'M');
        $x += $w6;

        // 3. Cr Total
        $pdf->MultiCell($w7, $line_height, number_format($cr_total), 1, 'L', 1, 0, $x, $y_start, true, 0, false, true, $line_height, 'M');
        $x += $w7;

        // 4. Final Balance
        $final_balance_text = number_format(abs($running_balance)) . ' ' . (($running_balance < 0) ? "Cr" : "Dr");
        $pdf->MultiCell($w8, $line_height, $final_balance_text, 1, 'L', 1, 1, $x, $y_start, true, 0, false, true, $line_height, 'M');

        // --- NEECHEY JUGAAR HUE WE HAI: I have draw a manual bottom line across the entire Grand Total row ---
        $pdf->SetLineStyle(['width' => 0.5, 'color' => [0, 0, 0]]);
        $pdf->Line($margin_left, $y_start + $line_height, $margin_left + $w1 + $w2 + $w3 + $w4 + $w5 + $w6 + $w7 + $w8, $y_start + $line_height);


        // Output PDF
        $pdf->Output('Student_Transport_Fee_Ledger-' . $student_id . '.pdf', 'I');
    }


//     public function student_ledger_pdf_transport_fee_ledger($id)
//     {
//         $student_id = decrypt($id);
//        $transport_fee_ledger_list = DB::select("

//     SELECT
//         transaction_date,
//         transaction_id,
//         narration,
//         dr,
//         cr,
//         semester_id,
//         (SELECT semester_name FROM semesters WHERE semester_id = a.semester_id) AS class,
//         detail_account_id,
//         (SELECT detail_account_title FROM detail_chart_of_accounts
//          WHERE detail_account_id = a.detail_account_id) AS account,
//         SUM(IFNULL(dr,0) - IFNULL(cr,0)) OVER (
//             ORDER BY transaction_date, semester_id, transaction_id, detail_account_id
//         ) AS balance
//     FROM student_transport_ledger a
//     WHERE student_id = '$student_id'
//     ORDER BY transaction_date, semester_id, transaction_id, detail_account_id, dr

// ");
//  // dd($hostel_fee_ledger_list);
//         // set document information
//         //AR
//         //***SET HEADER***
//         $userprofile = session()->get('userinfo');
//         $login_username = $userprofile->emp_name;
//         $data = DB::table('students_enrollment_report')->where('student_id', $student_id)->first();
//         PDF::setHeaderCallback(function ($pdf) use ($data, $login_username) {

//             PDF::SetFont('times', '', 9);
//             PDF::Text(145, 43, "From the Desk of");
//             PDF::SetFont('times', 'B', 9);
//             PDF::Text(169, 43, $login_username);
//             // Set font
//             // $userutl = url("/public/assets/images/payslip-logo.jpg");
//             // PDF::Image($userutl, 48, 0, 20, 20, 'JPG', '', 'T', false, 0, '', false, false, 0, false, false, false);
//             // PDF::SetXY(0, 0);

//             PDF::SetFont('times', '', 18);
//             PDF::Text(2, 3, "HAMDARD UNIVERSITY");

//             PDF::SetFont('times', '', 10);
//             PDF::Text(2, 10, "" . $data->project . "");

//             PDF::SetFont('times', '', 10);
//             PDF::Text(2, 14, "" . $data->faculty . "");

//             PDF::SetFont('times', '', 10);
//             PDF::Text(2, 18, "" . $data->program . "");

//             PDF::SetFont('times', 'B', 13);
//             PDF::Text(82, 24, "Student Transport Fee Ledger");
//             PDF::line(82, 30, 137, 30);

//             PDF::SetFont('times', '', 10);
//             PDF::Text(1, 33, "Enrollment No: " . $data->reg_no . "");

//             PDF::SetFont('times', '', 10);
//             PDF::Text(1, 38, "Student ID:       " . $data->student_id . " ");

//             PDF::SetFont('times', '', 10);
//             if ($data->gender == "Female") {
//                 PDF::Text(1, 43, "Student Name:  " . $data->student_name . " D/O " . $data->father_name . "");
//             } else {
//                 PDF::Text(1, 43, "Student Name:  " . $data->student_name . " S/O " . $data->father_name . "");
//             }


//             // $style1 = array('width' => 0.1, 'cap' => 'butt', 'join' => 'miter', 'dash' => 2, 'color' => array(0,0,0));
//             // PDF::line(25,48,70,48,$style1);

//             $PgNo = "Page " . PDF::getAliasNumPage() . " of " . PDF::getAliasNbPages();
//             PDF::SetFont('times', '', 9);
//             PDF::Text(180, 5, " " . $PgNo . " ");

//             PDF::SetFont('times', '', 9);
//             PDF::Text(180, 9, " " . date('D d M Y') . "");

//             PDF::SetFont('times', '', 9);
//             PDF::Text(182, 13, "(" . date('h:m a') . ")");

//             $style2 = array('width' => 0.1, 'cap' => 'butt', 'join' => 'miter', 'dash' => 3, 'color' => array(0, 0, 0));
//             PDF::line(1, 51, 209, 51, $style2);

//             PDF::SetFont('times', '', 8);

//             $tbl = '<table>
//         <tr>
//         <th align="start">TransDate</th>
//         <th align="start">TransID</th>
//         <th align="start">Account</th>
//         <th align="start">Semester</th>
//         <th align="start">Narration</th>
//         <th align="center">Dr</th>
//         <th align="center">Cr</th>
//         <th align="end">Balance</th>
//         </tr> <tr> <td></td></tr>';

//             $pdf->SetXY(5, 60);
//             $pdf->writeHTMLCell(210, 8, 5, 52, $tbl, 0, 0, 0, true, 'C', true);

//             $style3 = array('width' => 0.1, 'cap' => 'butt', 'join' => 'miter', 'dash' => 3, 'color' => array(0, 0, 0));
//             PDF::line(1, 56, 215, 56, $style3);
//             // Set font

//             $pdf->SetY(-500);
//             $pdf->SetFont('helvetica', 'I', 8);
//             PDF::Cell(517, 1, 'Page ' . $pdf->getAliasNumPage() . '/' . $pdf->getAliasNbPages(), 0, false, 'C', 0, '', 0, false, 'T', 'M');
//         });

//         //***SET Footer***
//         PDF::setFooterCallback(function ($pdf) {

//             // Position at 15 mm from bottom
//             $pdf->SetY(-15);
//             // Set font
//             $pdf->SetFont('helvetica', 'I', 8);
//             // Page number
//             $style28 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
//             PDF::line(5, 285, 40, 285, $style28);

//             PDF::SetFont('helvetica', 'R', 9);
//             PDF::Text(15, 287, "Accountant");

//             $style29 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
//             PDF::line(45, 285, 80, 285, $style29);

//             PDF::SetFont('helvetica', 'R', 9);
//             PDF::Text(55, 287, "Account Head");

//             $style31 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
//             PDF::line(85, 285, 120, 285, $style31);

//             PDF::SetFont('helvetica', 'R', 9);
//             PDF::Text(95, 287, "Director Finance");

//             $style16 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
//             PDF::line(125, 285, 160, 285, $style16);

//             PDF::SetFont('helvetica', 'R', 9);
//             PDF::Text(135, 287, "Registrar");

//             $style17 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
//             PDF::line(165, 285, 200, 285, $style17);

//             PDF::SetFont('helvetica', 'R', 9);
//             PDF::Text(175, 287, "Vice Chancellor");
//         });
//         //AR
//         PDF::SetAuthor('HAMDARD UNIVERSITY');
//         PDF::SetTitle('Student Hostel Fee Ledger');
//         PDF::SetSubject('Student Hostel Fee Ledger');
//         PDF::SetKeywords('TCPDF, PDF, example, test, guide');

//         // set margins
//         PDF::SetMargins(24, 60);
//         // set auto page breaks
//         PDF::SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

//         // set image scale factor
//         PDF::setImageScale(PDF_IMAGE_SCALE_RATIO);
//         PDF::AddPage();

//         PDF::SetFont('times', '', 8);

//         $tbl = '<table>';

//         $style3 = array('width' => 0.1, 'cap' => 'butt', 'join' => 'miter', 'dash' => 3, 'color' => array(0, 0, 0));
//         PDF::line(1, 56, 215, 56, $style3);
//         $dr_total = 0;
//         $cr_total = 0;
//         $balance_total = 0;
//         $std_balance = 0;
//         $balance_total = 0;
//         $dr_cr = "";

//         // For Fee Hostel Ledger
//         foreach ($transport_fee_ledger_list as $key => $item) {

//             if ($item->balance < 0) {
//                 $dr_cr = "Cr";
//             } else {
//                 $dr_cr = "Dr";
//             }
//             $balance = abs($item->balance);
//             $tbl .= '<tr>';
//             $tbl .= '<td align="start">' . date('d-M-y', strtotime($item->transaction_date)) . '</td>';
//             $tbl .= '<td align="start">' . $item->transaction_id . '</td>';
//             $tbl .= '<td align="start">' . $item->account . '</td>';
//             $tbl .= ' <td align="start">' . $item->class . '</td>';
//             $tbl .= ' <td align="start">' . $item->narration . '</td>';
//             $tbl .= '<td align="center">' . number_format($item->dr) . '</td>';
//             $tbl .= '<td align="center">' . number_format($item->cr) . '</td>';
//             $tbl .= '<td align="end">&nbsp;&nbsp;&nbsp;&nbsp;' . number_format($balance) . ' ' . $dr_cr . '</td>';
//             $tbl .= '</tr>';
//             $dr_total += $item->dr;
//             $cr_total += $item->cr;
//             $balance_total = $balance;

//             $tbl .= '<tr><td colspan="8" style="height: 15px;"></td></tr>';
//         }


//         $tbl .= '<tr>';
//         $tbl .= '<td align="start" style="border-top: 1px solid black;"><strong>Total:</strong></td>';
//         $tbl .= '<td align="center" style="border-top: 1px solid black;"><strong></strong></td>';
//         $tbl .= '<td align="center" style="border-top: 1px solid black;"><strong></strong></td>';
//         $tbl .= '<td align="center" style="border-top: 1px solid black;"><strong></strong></td>';
//         $tbl .= '<td align="center" style="border-top: 1px solid black;"><strong></strong></td>';
//         $tbl .= '<td align="center" style="border-top: 1px solid black;"><strong>' . number_format($dr_total) . '</strong></td>';
//         $tbl .= '<td align="center" style="border-top: 1px solid black;"><strong>' . number_format($cr_total) . '</strong></td>';
//         $tbl .= '<td align="start" style="border-top: 1px solid black;"><strong>&nbsp;&nbsp;&nbsp;&nbsp;' . number_format($balance_total) . '</strong></td>';
//         $tbl .= '</tr>';
//         $tbl .= '</table>';

//         // For Fee Hostel Ledger

//         PDF::SetXY(5, 60);
//         PDF::writeHTMLCell(210, 8, 5, 60, $tbl, 0, 0, 0, true, 'C', true);

//         PDF::Output('Transport Fee Ledger-' . $student_id . '.pdf', 'I');
//         //Trial

//     }

    //Edit Student Picture
    public function perpaper_crhrfee(Request $request)
    {
        $this->SearchStudentRequestSession($request);
        $submitbtn = session('submitbtn'); // 'submitbtn' ki value retrieve karna
        $searchStudent = session('search_student');
        // dd($searchStudent);

        $data = "";
        $student_id = "";
        $search_message = true;
        $SubmitBtn = isset($request->submitbtn) ? $request->submitbtn : $submitbtn;
        if (isset($SubmitBtn)) {
            $search_message = false;
            $student_id =  $searchStudent;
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

        return view('student_center.accounts.per_paper_crhr_fee', compact('data', 'student_id', 'show_all_view', 'search_message'));
    }


    public function perpaper_crhrfee_store(Request $request)
    {
        $input = $request->all();
        $student_id = base64_decode($input['student_id']);

        $data = DB::table('students_enrollment')->where('student_id', $student_id)->update([
            'per_paper_fee' => $input['per_paper_fee'],
            'per_crhr_fee' => $input['per_crhr_fee']
        ]);

        return back()->with('status', 'Student Per Paper / Per Credit Hour Fee Updated Successfully');
    }

    public function feeInstallment(Request $request)
    {
        $installment_list = [];

        $data = "";
        $student_id = null;
        $search_message = true;
        $currentDate = date('Y-m-d');
        if (isset($request->search_student)) {

            $search_message = false;
            $student_id = $request->search_student;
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

            //  and installment_date > '" . $currentDate . "'
            $installment_list = DB::select("select header_id,installment_id,amount,offer_type,semester_id,installment_date,narration,status,
        transaction_date,voucher_date,enable_flag,last_update_date,last_updated_by,creation_date,created_by
        from students_installment a where student_id='" . $student_id . "' and installment_date > '" . $currentDate . "' order by installment_date asc");

            $installment_list = fetchLowercaseResults($installment_list);
        }
        if ($data != "") {
            $show_all_view = true;
        } else {
            $show_all_view = false;
        }

        return view('student_center.accounts.fee_installment', compact('data', 'student_id', 'show_all_view', 'search_message', 'installment_list'));
    }

    public function stdfeePackage(Request $request)
    {
        $installment_list = [];
        $fee_ledger_list = [];
        $data = "";
        $semesters = [];
        $fees_list = [];
        $concession_list = [];
        $student_id = null;
        $search_message = true;
        $currentDate = date('Y-m-d');
        $sessions = DB::table('edu_sessions')
            ->select(
                DB::raw("CONCAT(sessions_code, '-', sessions_year) AS type1"),
                DB::raw("CONCAT(sessions_code, '-', sessions_year) AS type2")
            )
            ->orderBy('sessions_id', 'DESC')
            ->get();

        $sessions = fetchLowercaseResults($sessions);
        // dd($sessions);

        if (isset($request->search_student)) {

            $search_message = false;
            $student_id = $request->search_student;

            // $concession_list = DB::table('student_concession_fee as a')
            //     ->select(
            //         'a.transaction_id',
            //         'a.transaction_date',
            //         'a.semester_id',
            //         'a.student_id',
            //         'a.detail_account_id',
            //         'a.concession_type_id',
            //         'a.narration',
            //         'a.cr',
            //         'a.entry_date',
            //         'a.entry_user',
            //         'a.update_date',
            //         'a.update_user',
            //         'a.group',
            //         'a.con_percent',
            //         'a.employees_id',
            //         'a.sibling_id',
            //         DB::raw("(SELECT SUM(dr) FROM student_ledger WHERE student_id = ? AND detail_account_id = 2 AND semester_id = a.semester_id) as total_dr"),
            //         DB::raw("(SELECT detail_account_title FROM detail_chart_of_accounts WHERE detail_account_id = a.detail_account_id) as account_title"),
            //         DB::raw("(SELECT detail_account_title FROM detail_chart_of_accounts WHERE detail_account_id = a.concession_type_id) as concession_name"),
            //         DB::raw("(SELECT emp_name FROM employees WHERE emp_id = a.employees_id) as employees_name")
            //     )
            //     ->where('a.student_id', $student_id)
            //     ->orderBy('a.transaction_id', 'desc')
            //     ->addBinding([$student_id], 'select')
            //     ->get();

            $concession_list = DB::table('student_concession_fee as a')
                ->select(
                    'a.id',
                    'a.student_id',
                    'a.transaction_id',
                    'a.transaction_date',
                    'a.con_date',
                    'a.semester_id',

                    DB::raw("(select sum(dr)
                  from student_ledger
                  where student_id = a.student_id
                  and detail_account_id = 2
                  and semester_id = a.semester_id
                ) as tuition_fee"),

                    DB::raw("(select detail_account_title
                  from detail_chart_of_accounts
                  where detail_account_id = a.detail_account_id
                ) as account_title"),

                    'a.detail_account_id',

                    DB::raw("(select detail_account_title
                  from detail_chart_of_accounts
                  where detail_account_id = a.concession_type_id
                ) as concession_name"),

                    'a.concession_type_id',

                    DB::raw("concat(ucase(left(a.narration, 1)), lcase(substring(a.narration, 2))) as narration"),

                    'a.cr',
                    'a.entry_date',
                    'a.entry_user',
                    'a.update_date',
                    'a.update_user',
                    'a.group',
                    'a.con_percent',

                    DB::raw("(select emp_name from employees where emp_id = a.employees_id) as employees_name"),

                    'a.employees_id',
                    'a.sibling_id'
                )
                ->where('a.student_id', $student_id)
                ->orderBy('a.transaction_id', 'desc')
                ->get();



            $concession_list = fetchLowercaseResults($concession_list);

            // dd($concession_list);

            $semesters = DB::table('main_class_codes as mcc')
                ->join('program_semesters as psem', 'mcc.program_id', '=', 'psem.program_id')
                ->join('semesters as sem', 'psem.semester_id', '=', 'sem.semester_id')
                ->where('mcc.class_code_id', function ($query) use ($student_id) {
                    $query->select('class_code_id')
                        ->from('students_enrollment')
                        ->where('student_id', $student_id)
                        ->limit(1);
                })
                ->where('sem.semester_name', '!=', 'Electives')
                ->select('sem.semester_name', 'sem.semester_id')
                ->orderBy('sem.semester_id')
                ->get();

            $semesters = fetchLowercaseResults($semesters);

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

            //  and installment_date > '" . $currentDate . "'
            $fees_list = DB::select("select transaction_date,
        transaction_id,
        narration,
        semester_id,
        (select semester_name
        from semesters
        where semester_id = a.semester_id) as class,
        detail_account_id,
        (select detail_account_title
        from detail_chart_of_accounts
        where detail_account_id = a.detail_account_id) as account,
        dr,
        cr,
        sum(nvl(dr, 0) - nvl(cr, 0)) over(order by transaction_date, transaction_id, semester_id, detail_account_id, narration, dr, cr) as balance
        from student_ledger a where student_id='" . $student_id . "'
        order by transaction_date,
        transaction_id,
        semester_id,
        detail_account_id,
        narration,
        dr,
        cr");

            $fees_list = fetchLowercaseResults($fees_list);
        }

        if ($data != "") {
            $show_all_view = true;
        } else {
            $show_all_view = false;
        }

        $emp = DB::table('employees')
            ->where('emp_status', 'Active')
            ->get();
        $emp = fetchLowercaseResults($emp);

        $std = DB::table('students_enrollment')
            ->where('status', 'Active')
            ->get();

        $std = fetchLowercaseResults($std);

        $accounts_list = DB::table('detail_chart_of_accounts')
            ->select('DETAIL_ACCOUNT_TITLE as d', 'DETAIL_ACCOUNT_ID as r')
            ->whereRaw('UPPER(category) = ?', ['CONCESSION'])
            ->where('ACCOUNT_STATUS', 'Active')
            // ->whereIn('DETAIL_ACCOUNT_ID', [640,641])
            ->get();

        $groups_list = DB::table('GROUPS')->select('GROUP_NAME as d', 'GROUP_ID as r')->get();


        if (!empty($student_id)) {
            // ---------------- FIRST QUERY (student_ledger) ----------------
            $fee_ledger_list = DB::select(
                "
    SELECT
        transaction_date,
        transaction_id,
        voucher_type AS type,
        narration,
        offer_type,
        semester_id,
        (SELECT semester_name FROM semesters WHERE semester_id = a.semester_id)
AS semester,
        detail_account_id,
        (SELECT detail_account_title FROM detail_chart_of_accounts WHERE detail_account_id = a.detail_account_id) AS account,
        dr,
        cr,
        SUM(IFNULL(dr,0) - IFNULL(cr,0)) OVER (
            ORDER BY transaction_date ASC, semester_id, transaction_id, detail_account_id, narration, offer_type, dr, cr
        ) AS balance
    FROM student_ledger a
    WHERE student_id = :student_id
    AND offer_type IS NULL
    ORDER BY transaction_date ASC
",
                ['student_id' => $student_id],
            );

            $fee_ledger_list = fetchLowercaseResults($fee_ledger_list);

            // ---------------- SECOND QUERY (students_installment_v) ----------------
            $students_installment_v_list = DB::select(
                "
                SELECT
                    transaction_date,
                    transaction_id,
                    (SELECT detail_account_title FROM detail_chart_of_accounts WHERE detail_account_id = a.detail_account_id) AS account,
                    (SELECT semester_name FROM semesters WHERE semester_id = a.semester_id) AS semester,
                    '' AS type,
                    dr,
                    cr,
                    offer_type,
                    narration
                FROM students_installment_v a
                WHERE student_id = :student_id
                ORDER BY transaction_date ASC
            ",
                ['student_id' => $student_id],
            );

            $students_installment_v_list = fetchLowercaseResults(
                $students_installment_v_list,
            );

            // ---------------- THIRD QUERY (student_course_registration) ----------------
            $course_data_list = DB::select(
                "
                SELECT
                    trans_date AS transaction_date,
                    transaction_id,
                    (SELECT detail_account_title FROM detail_chart_of_accounts WHERE detail_account_id = a.detail_account_id) AS account,
                    (SELECT semester_name FROM semesters WHERE semester_id = a.semester_id) AS semester,
                    'RFV' AS type,
                    amount AS dr,
                    '' AS cr,
                    (SELECT course_title FROM courses WHERE course_id = a.course_id) AS narration,
                    (SELECT offer_type FROM course_offering WHERE offer_id = a.base_offer_id) AS offer_type
                FROM student_course_registeration a
                WHERE student_id = :student_id
                AND IFNULL(amount, 0) != 0
                ORDER BY trans_date ASC
            ",
                ['student_id' => $student_id],
            );

            $course_data_list = fetchLowercaseResults($course_data_list);

            // ---------------- MERGE ALL ----------------
            $merged_data = collect($fee_ledger_list)
                ->merge($students_installment_v_list)
                ->merge($course_data_list)
                ->sortBy('transaction_date');
        } else {
            $merged_data = collect();
        }

        try {
            $taxAccounts = DB::select('
                                                          SELECT detail_account_id as id, detail_account_title as title
                                                            FROM detail_chart_of_accounts
                                                            ORDER BY detail_account_title
                                                        ');
        } catch (\Exception $e) {
            // Log error and set empty array as fallback
            \Log::error(
                'Failed to fetch tax accounts: ' . $e->getMessage(),
            );
            $taxAccounts = [];
        }
        // dd($fee_ledger_list);

        return view('student_center.accounts.std_concession_fee', compact('groups_list', 'accounts_list', 'taxAccounts', 'fee_ledger_list', 'merged_data', 'emp', 'std', 'fees_list', 'data', 'concession_list', 'semesters', 'sessions', 'student_id', 'show_all_view', 'search_message', 'installment_list'));
    }


    public function store(Request $request)
    {
        // Validation
        $request->validate([
            'conc_std_id' => 'required',
            'credit' => 'required|numeric',
        ]);

        try {
            DB::beginTransaction();

            // Generate next transaction number
            $v_transaction_no = DB::table('student_concession_fee')
                ->selectRaw('COALESCE(MAX(transaction_id), 0) + 1 as new_id')
                ->value('new_id');

            // Check concession date
            if ($request->concession_date > "2025-07-01") {

                // If TAX exists insert tax row
                if (!empty($request->tax) && $request->tax > 0) {
                    DB::table('student_concession_fee')->insert([
                        'transaction_id'       => $v_transaction_no,
                        'transaction_date'     => $request->concession_date,
                        'student_id'           => $request->conc_std_id,
                        'semester_id'          => $request->semester_id,
                        'con_percent'          => null,
                        'cr'                   => $request->tax,
                        'entry_user'           => auth()->user()->emp_id,
                        'detail_account_id'    => $request->tax_account_code ?? 321,
                        'group'        => null,
                        'concession_type_id'   => null,
                        'employees_id'         => $request->employees_id,
                        'sibling_id'           => $request->sibling_id,
                        'narration'            => null,
                        'offer_type'           => $request->offer_type,
                        'con_date'             => $request->concession_date,
                        'entry_date'           => now()->format('Y-m-d'),
                        'time'                 => now()->format('H:i:s'),
                        'created_date'         => now()->format('Y-m-d')
                    ]);
                }

                // Main record insertion
                DB::table('student_concession_fee')->insert([
                    'transaction_id'       => $v_transaction_no,
                    'transaction_date'     => $request->concession_date,
                    'student_id'           => $request->conc_std_id,
                    'semester_id'          => $request->semester_id,
                    'con_percent'          => $request->con_percent,
                    'cr'                   => $request->credit,
                    'entry_user'           => auth()->user()->emp_id,
                    'detail_account_id'    => $request->concession_type_id ?? 2,
                    'group'                => $request->group_id,
                    'concession_type_id'   => $request->concession_type_id,
                    'employees_id'         => $request->employees_id,
                    'sibling_id'           => $request->sibling_id,
                    'narration'            => $request->narration,
                    'offer_type'           => $request->offer_type,
                    'con_date'             => $request->concession_date,
                    'entry_date'           => now()->format('Y-m-d'),
                    'time'                 => now()->format('H:i:s'),
                    'created_date'         => now()->format('Y-m-d')
                ]);

                DB::commit();

                return redirect()->route('student-concession-fee', [
                    'search_student' => $request->conc_std_id,
                    'submitbtn' => 'submitbtn'
                ])->with('success', 'Concession fee added successfully.');
            }

            // If date is NOT valid
            DB::rollBack();
            return back()->with('error', 'Concession date must be greater than 2025-07-01.');
        } catch (\Exception $e) {

            DB::rollBack();
            return back()->with('error', 'Error: ' . $e->getMessage());
        }
    }


    public function edit($transactionId, $studentId)
    {

        $fee_ledger_list = [];
        $fee = DB::table('STUDENT_CONCESSION_FEE as a')
            // ->select('TRANSACTION_ID', 'STUDENT_ID', 'CR', 'CON_DATE', 'NARRATION')
            ->leftJoin('semesters as s', 's.semester_id', '=', 'a.semester_id')
            ->select(
                'a.*',
                's.semester_name'
            )
            ->where('a.TRANSACTION_ID', $transactionId)
            ->where('a.STUDENT_ID', $studentId)
            ->whereNotNull('a.NARRATION')
            ->first();
        $fee = fetchLowercaseResults($fee);

        if (!empty($fee->con_percent)) {
            $fee_ledger_list = DB::select(
                "
    SELECT
        transaction_date,
        transaction_id,
        voucher_type AS type,
        narration,
        offer_type,
        semester_id,
        (SELECT semester_name FROM semesters WHERE semester_id = a.semester_id)
AS semester,
        detail_account_id,
        (SELECT detail_account_title FROM detail_chart_of_accounts WHERE detail_account_id = a.detail_account_id) AS account,
        dr,
        cr,
        SUM(IFNULL(dr,0) - IFNULL(cr,0)) OVER (
            ORDER BY transaction_date ASC, semester_id, transaction_id, detail_account_id, narration, offer_type, dr, cr
        ) AS balance
    FROM student_ledger a
    WHERE student_id = :student_id
    AND offer_type IS NULL
    ORDER BY transaction_date ASC
",
                ['student_id' => $studentId],
            );
        }
        $fee_ledger_list = fetchLowercaseResults($fee_ledger_list);

        return view('student_center.accounts.edit_std_concession_fee', compact('fee', 'fee_ledger_list'));
    }

    public function update(Request $request, $transactionId)
    {
        if (isset($request->con_percent)) {
            $request->validate([
                'con_percent' => 'required|numeric',
                'credit' => 'required|numeric',
                'concession_date' => 'required',
                'narration' => 'required'
            ]);
            // dd(1);
        } else {
            $request->validate([
                'cr' => 'required|numeric',
                'concession_date' => 'required',
                'narration' => 'required'
            ]);
        }

        if (isset($request->con_percent)) {
            DB::table('STUDENT_CONCESSION_FEE')
                ->where('TRANSACTION_ID', $transactionId)
                ->where('student_id', $request->student_id) // Ensure student_id matches
                ->whereNotNull('NARRATION')
                ->update([
                    'con_percent' => $request->con_percent,
                    'cr' => $request->credit,
                    'con_date' => $request->concession_date,
                    'narration' => $request->narration,
                    'UPDATE_DATE' => date('Y-m-d'),
                    'UPDATE_USER' => auth()->user()->emp_id,
                    'update_time' => now()->format('H:i:s')
                ]);
            DB::table('STUDENT_CONCESSION_FEE')
                ->where('TRANSACTION_ID', $transactionId)
                ->where('student_id', $request->student_id) // Ensure student_id matches
                ->whereNull('NARRATION')
                ->update([
                    'cr' => $request->tax,
                    'con_date' => $request->concession_date,
                    'UPDATE_DATE' => date('Y-m-d'),
                    'UPDATE_USER' => auth()->user()->emp_id,
                    'update_time' => now()->format('H:i:s')
                ]);
        } else {
            DB::table('STUDENT_CONCESSION_FEE')
                ->where('TRANSACTION_ID', $transactionId)
                ->where('student_id', $request->student_id) // Ensure student_id matches
                ->whereNotNull('NARRATION')
                ->update([
                    'cr' => $request->cr,
                    'con_date' => $request->concession_date,
                    'narration' => $request->narration,
                    'UPDATE_DATE' => date('Y-m-d'),
                    'UPDATE_USER' => auth()->user()->emp_id,
                    'update_time' => now()->format('H:i:s')
                ]);
        }

        return redirect()->route('student-concession-fee', [
            'search_student' => $request->student_id,
            'submitbtn' => 'submitbtn'
        ])->with('success', 'Record updated successfully.');
    }


    public function destroy($transactionId, $studentId)
    {
        DB::table('STUDENT_CONCESSION_FEE')
            ->where('TRANSACTION_ID', $transactionId)
            ->where('STUDENT_ID', $studentId)
            ->delete();

        return redirect()->back()->with('success', 'Concession fee deleted successfully.');
    }

    public function feeInstallment_post(Request $request)
    {
        $emp_id = Auth::user()->emp_id;
        $student_id = $request->inst_std_id;
        $std_due_payment = $request->std_due_payment;
        $installment_amount = $request->installment_amount;
        $currentDate = date('Y-m-d');
        // dd($request);

        if ($request->total_installment == "1") {
            $total_installment = 1;
        } elseif ($request->total_installment == "2") {
            $total_installment = 2;
        } elseif ($request->total_installment == "3") {
            $total_installment = 3;
        } else {
            $total_installment = 0;
        }


        // $installment_amount = $std_due_payment / $total_installment;
        // dd($installment_amount);
        //            foreach(){
        //
        //                $insert_data=DB::insert("");
        //            }
        DB::beginTransaction();
        try {

            // Get the maximum HEADER_ID and increment it by 1
            $maxHeaderId = DB::table('students_installment_header')->max('header_id');
            $maxHeaderId = fetchLowercaseResults($maxHeaderId);

            $headerId = $maxHeaderId ? $maxHeaderId + 1 : 1;

            $studentId = $student_id;

            $results = DB::select("
                SELECT NVL(SUM(dr), 0) - NVL(SUM(cr), 0) AS balance
                FROM student_ledger a
                WHERE student_id = ?", [$studentId]);

            $results = fetchLowercaseResults($results);

            $std_info = DB::table('students_enrollment_report')
                ->where('student_id', $studentId)
                ->first();
            $std_info = fetchLowercaseResults($std_info);

            // GET Course Offereing Detail
            // $course_offering_info=DB::table('course_offering')->where('project_id',$std_info->project_id)->where('program_id',$std_info->program_id)->whereDate('reg_start_date','>',date('Y-m-d'))->orderby('offer_id','desc')->first();
            $course_offering_info = DB::table('course_offering')
                ->where('project_id', $std_info->project_id)
                ->where('program_id', $std_info->program_id)
                ->orderby('offer_id', 'desc')
                ->first();

            $course_offering_info = fetchLowercaseResults($course_offering_info);

            // dd($results);

            // Insert into STUDENTS_INSTALLMENT_HEADER
            // DB::table('STUDENTS_INSTALLMENT_HEADER')->insert([
            //     'HEADER_ID' => $headerId,
            //     'INSTALLMENT_DATE' => date('Y-m-d'),
            //     'OFFER_TYPE' => $course_offering_info->offer_type,
            //     'INSTALLMENTS' => $total_installment,
            //     'AMOUNT' => $installment_amount,
            //     'STUDENT_ID' => $studentId,
            //     'REMARKS' => $request->remarks,
            //     'ENABLE_FLAG' => 'Y',
            //     'CREATION_DATE' => date('Y-m-d'),
            //     'CREATED_BY' => $emp_id,
            //     'INSTALLMENT_TYPE' => 'Tution-fee'
            // ]);

            DB::table('students_installment_header')->insert([
                'header_id' => $headerId,
                'installment_date' => date('Y-m-d'),
                'offer_type' => $course_offering_info->offer_type,
                'installments' => $total_installment,
                'amount' => $installment_amount,
                'student_id' => $studentId,
                'remarks' => $request->remarks,
                'enable_flag' => 'Y',
                'creation_date' => date('Y-m-d'),
                'created_by' => $emp_id,
                'installment_type' => 'tution-fee'
            ]);


            // dd($results);

            // Installment calculation
            $installmentCount = $total_installment;
            $installmentAmount = round($installment_amount);
            $installmentDate = Carbon::now();
            $installmentDate = $installmentDate->addMonth();
            $sno = 0;
            for ($i = 1; $i <= $installmentCount; $i++) {
                // Get the maximum INSTALLMENT_ID and increment it by 1
                $maxInstallmentId = DB::table('students_installment')->max('installment_id');
                $installmentId = $maxInstallmentId ? $maxInstallmentId + 1 : 1;
                // if ($i == 1) {
                //     DB::table('STUDENTS_INSTALLMENT')->insert([
                //         'HEADER_ID' => $headerId,
                //         'INSTALLMENT_ID' => $installmentId,
                //         'STUDENT_ID' => $studentId,
                //         'AMOUNT' => ($i == $installmentCount) ? $installmentAmount : $installmentAmount,
                //         'OFFER_TYPE' => $course_offering_info->offer_type,
                //         'INSTALLMENT_DATE' => date('Y-m-d', strtotime('+10 days')),
                //         'NARRATION' => 'Installment No ' . ++$sno,
                //         'TRANSACTION_DATE' => date('Y-m-d'),
                //         'CREATED_BY' => $emp_id,
                //         'VOUCHER_DATE' => date('Y-m-d')
                //     ]);
                // } else {
                // DB::table('students_installment')->insert([
                //     'HEADER_ID' => $headerId,
                //     'INSTALLMENT_ID' => $installmentId,
                //     'STUDENT_ID' => $studentId,
                //     'AMOUNT' => ($i == $installmentCount) ? $installmentAmount : $installmentAmount,
                //     'OFFER_TYPE' => $course_offering_info->offer_type,
                //     'INSTALLMENT_DATE' => $installmentDate,
                //     'NARRATION' => 'Installment No ' . ++$sno,
                //     'TRANSACTION_DATE' => date('Y-m-d'),
                //     'CREATED_BY' => $emp_id,
                //     'VOUCHER_DATE' => date('Y-m-d')
                // ]);

                DB::table('students_installment')->insert([
                    'header_id' => $headerId,
                    'installment_id' => $installmentId,
                    'student_id' => $studentId,
                    'amount' => ($i == $installmentCount) ? $installmentAmount : $installmentAmount,
                    'offer_type' => $course_offering_info->offer_type,
                    'installment_date' => $installmentDate,
                    'narration' => 'Installment No ' . ++$sno,
                    'transaction_date' => date('Y-m-d'),
                    'created_by' => $emp_id,
                    'voucher_date' => date('Y-m-d')
                ]);

                // }


                // Increment the date by one month
                $installmentDate = $installmentDate->addMonth();
            }

            DB::commit();

            $due_payment = DB::select("select nvl(sum(dr),0)-nvl(sum(cr),0) as v_dues from student_ledger where student_id='" . $student_id . "'");
            if (isset($due_payment[0])) {
                $std_due_payment = $due_payment[0]->v_dues;
            } else {
                $std_due_payment = '';
            }

            return response()->json(['status' => true, 'std_due_payment' => $std_due_payment]);
            // return view('student_center.accounts.installment_history', compact('installment_list'));

        } catch (\Exception $e) {
            DB::rollback();
            // return response()->json(['status' => 'error', 'message' => $e->getMessage()]);
            return back()->with('error', 'Error');
        }


        // return view ("accounts.fee_installment")->with(['installment_list'=>$installment_list]);
    }

    public function updateDelete(Request $request)
    {
        // dd($request);

        $emp_id = Auth::user()->emp_id;
        if ($request->has('action') && $request->action === 'delete') {
            DB::table('students_installment')
                ->whereIn('installment_id', $request->installment_ids)
                ->where('student_id', $request->inst_std_id)
                ->delete();

            $due_payment = DB::select("select nvl(sum(dr),0)-nvl(sum(cr),0) as v_dues from student_ledger where student_id='" . $request->inst_std_id . "'");
            if (isset($due_payment[0])) {
                $std_due_payment = $due_payment[0]->v_dues;
            } else {
                $std_due_payment = '';
            }
            return response()->json(['std_due_payment' => $std_due_payment]);
        }

        if ($request->has('action') && $request->action === 'update') {
            foreach ($request->installment_id as $key => $installmentId) {
                DB::table('students_installment')->where('installment_id', $installmentId)->where('student_id', $request->inst_std_id)
                    ->update([
                        'installment_date' => date('Y-m-d', strtotime($request->installment_date[$key])),
                        'amount' => $request->amount[$key],
                        'enable_flag' => $request->enable_flag[$key],
                        'status' => $request->enable_flag[$key],
                        'last_update_date' => date('Y-m-d'),
                        'last_updated_by' => $emp_id
                    ]);
            }

            $due_payment = DB::select("select nvl(sum(dr),0)-nvl(sum(cr),0) as v_dues from student_ledger where student_id='" . $request->inst_std_id . "'");
            if (isset($due_payment[0])) {
                $std_due_payment = $due_payment[0]->v_dues;
            } else {
                $std_due_payment = '';
            }
            return response()->json(['std_due_payment' => $std_due_payment]);
        }
    }

    public function fetchInstallmentHistory(Request $request)
    {
        $student_id = $request->input('inst_std_id');
        $currentDate = date('Y-m-d');


        $installment_list = DB::select("select header_id,installment_id,amount,offer_type,semester_id,installment_date,narration,status,
        transaction_date,voucher_date,enable_flag,last_update_date,last_updated_by,creation_date,created_by
        from students_installment a where student_id='" . $student_id . "' and installment_date > '" . $currentDate . "' order by installment_date asc");

        // Return the view or HTML for the table rows
        return view('student_center.accounts.installment_history', compact('installment_list'));
    }

    public function stdConcessionReportView()
    {
        //        $start =date('Y-M-'.'1');
        //        $end =date('Y-M-'.'30');
        //        $concession_data=DB::select("select
        //STUDENT_ID, (select student_name from students_enrollment where student_id=scf.student_id) name,
        //TRANSACTION_DATE AS PKG_DATE,
        //SEMESTER_ID,
        //(SELECT SEMESTER_NAME FROM SEMESTERS WHERE SEMESTER_ID=SCF.SEMESTER_ID) SEM_NAME,
        //DETAIL_ACCOUNT_ID,(select detail_account_title from detail_chart_of_accounts  where detail_account_id=scf.detail_account_id) title,
        //CONCESSION_TYPE_ID,(select detail_account_title from detail_chart_of_accounts  where detail_account_id=scf.CONCESSION_TYPE_ID) Concession_type,
        //NARRATION,
        //CR,
        //ENTRY_DATE,
        //ENTRY_USER,
        //CREATED_DATE,
        //UPDATE_DATE,
        //UPDATE_USER,
        //HAMDARD_GROUP,
        //CON_PERCENT,
        //TRANSACTION_ID,
        //EMPLOYEES_ID,
        //SIBLING_ID,
        //OFFER_TYPE,
        //CON_DATE,
        //(select project from projects where project_id in (select se.PROJECT_ID from students_enrollment_report se  where  se.STUDENT_ID = scf.STUDENT_ID)) Campus,
        //(select FACULTY_SHORT_NAME from faculties where FACULTY_ID in (select se.FACULTY_ID from students_enrollment_report se  where  se.STUDENT_ID = scf.STUDENT_ID)) Faculty,
        //(select se.COUNTRY_STATUS from students_enrollment se  where  se.STUDENT_ID = scf.STUDENT_ID) COUNTRY_STATUS,
        //(select PROGRAM_SHORT_NAME from programs where PROGRAM_ID in (select se.PROGRAM_ID from students_enrollment_report se  where  se.STUDENT_ID = scf.STUDENT_ID)) PROGRAM
        //from STUDENT_CONCESSION_FEE scf where CREATED_DATE between '".$start."' and '".$end."'  ");
        return view('student_center.accounts.std_concession_report');
    }
    public function stdConcessionReportPost(Request $request)
    {
        $input = $request->all();

        //        $start_date = date('d/m/Y', strtotime($input['start_date']));
        //        $end_date = date('d/m/Y', strtotime($input['end_date']));
        //
        $start = date('Y-M-d', strtotime($request->start_date));
        $end = date('Y-M-d', strtotime($request->end_date));
        //dd($start,$end);
        $concession_data = DB::select("select
STUDENT_ID, (select student_name from students_enrollment where student_id=scf.student_id) name,
TRANSACTION_DATE AS PKG_DATE,
SEMESTER_ID,
(SELECT SEMESTER_NAME FROM SEMESTERS WHERE SEMESTER_ID=SCF.SEMESTER_ID) SEM_NAME,
DETAIL_ACCOUNT_ID,(select detail_account_title from detail_chart_of_accounts  where detail_account_id=scf.detail_account_id) title,
CONCESSION_TYPE_ID,(select detail_account_title from detail_chart_of_accounts  where detail_account_id=scf.CONCESSION_TYPE_ID) Concession_type,
NARRATION,
CR,
ENTRY_DATE,
ENTRY_USER,
CREATED_DATE,
UPDATE_DATE,
UPDATE_USER,
GROUP,
CON_PERCENT,
TRANSACTION_ID,
EMPLOYEES_ID,
SIBLING_ID,
OFFER_TYPE,
CON_DATE,
(select project from projects where project_id in (select se.PROJECT_ID from students_enrollment_report se  where  se.STUDENT_ID = scf.STUDENT_ID)) Campus,
(select FACULTY_SHORT_NAME from faculties where FACULTY_ID in (select se.FACULTY_ID from students_enrollment_report se  where  se.STUDENT_ID = scf.STUDENT_ID)) Faculty,
(select se.COUNTRY_STATUS from students_enrollment se  where  se.STUDENT_ID = scf.STUDENT_ID) COUNTRY_STATUS,
(select PROGRAM_SHORT_NAME from programs where PROGRAM_ID in (select se.PROGRAM_ID from students_enrollment_report se  where  se.STUDENT_ID = scf.STUDENT_ID)) PROGRAM
from STUDENT_CONCESSION_FEE scf where CREATED_DATE between '" . $start . "' and '" . $end . "'  ");

        //dd($concession_data);
        return view('student_center.accounts.std_concession_report')->with(['concession_data' => $concession_data]);
    }
}
