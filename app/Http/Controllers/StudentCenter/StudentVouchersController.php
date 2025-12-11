<?php

namespace App\Http\Controllers\StudentCenter;

use App\Models\College\ClgStdSibling;
use App\Models\StudentCenter\StudentHostelFee;
use App\Models\StudentCenter\StudentSemesterFee;
use App\Models\Transports\StudentTransportFee;
use PDF;
use NumberFormatter;
use App\Models\StudentCenter\StudentExtraHostelFee;
use App\Http\Controllers\Controller;
use App\Models\Transports\StudentBankVoucherDetail;
use App\Models\Transports\Transaction;
use App\Traits\SearchStudentSessionData;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Students\StudentEnrollment;
use Elibyy\TCPDF\Facades\TCPDF;
use View;
use Auth;
use App\Models\StudentCenter\StudentExtraFee;

class StudentVouchersController extends Controller
{
    use SearchStudentSessionData;
    public function voucher_change_pending_amount()
    {
        $pending_vocher_record = [];
        return view('student_center.vouchers.change_pending_voucher_amount', compact('pending_vocher_record'));
    }
    public function getPendingVoucherRecord(Request $request)
    {
        //        dd($request);
        $pending_vocher_record = DB::select("select
        STUDENT_ID,
          id,
        (select student_name from students_enrollment where student_id=a.student_id) as Student_Name,
        BANK_ID,
        ISSUE_DATE,
        DUE_DATE,
        entry_Date,
        sno,
        DETAIL_ACCOUNT_ID,
        (select detail_account_title from detail_chart_of_accounts where detail_account_id=a.detail_account_id) Account,
        AMOUNT
        from STUDENT_BANK_VOUCHER_DETAIL a
        where  voucher_no='" . $request->voucher_no . "'
        and nvl(status,'Pending')='Pending'
        order by sno");

        $pending_vocher_record = fetchLowercaseResults($pending_vocher_record);

        //        dd($pending_vocher_record);
        $voucher_no = $request->voucher_no;
        return view('student_center.vouchers.change_pending_voucher_amount', compact(
            'pending_vocher_record',
            'voucher_no'
        ));
    }

    public function changeVoucherAmount(Request $request)
    {
        $records = $request->input('records');
        $employee_id = session()->get('userinfo');
        foreach ($records as $record) {
            $amount = preg_replace('/[^\d.]/', '', $record['amount']);
            StudentBankVoucherDetail::where('id', $record['id'])
                ->where('voucher_no', $record['voucher_no'])
                ->update([
                    'amount' => $amount,
                    'entry_user' => $employee_id->emp_id
                ]);
        }

        return redirect()->back()->with('success', 'All Pending Voucher Amounts Updated Successfully');
    }


    //***********************General Voucher*****************************************************
    public function issuing_general_vouchers(Request $request)
    {
        //        dd($request);
        $emp_id = $request->session()->get('userinfo');
        //dd($emp_id);
        $project_id = DB::select("select project,project_id from projects order by project_id");
        $project_id = fetchLowercaseResults($project_id);

        $faculty_id = DB::select("select faculty as faculty,faculty_id from faculties order by faculty");
        $faculty_id = fetchLowercaseResults($faculty_id);

        $program = [];
        //        dd($faculty_id);
        // dd('aa');
        // dd('aa');
        $currentdate = date('Y-m-d');
        // $voucher_list = DB::select("
        // SELECT student_id,
        // case
        //  when student_id is not null then
        //     vustd(student_id)
        // else
        //     null
        // end student_id_encrypt,
        // project_id,BANK_ID,PAYMENT_METHOD,VOUCHER_NO,ISSUE_DATE,DUE_DATE,
        // (select emp_name from employees where emp_id=a.entry_user) as Entry_By,
        // status,sum(AMOUNT) as amount
        // from student_bank_voucher_detail a
        // where ledger_type='General Related'
        // and entry_user='" . $emp_id->emp_id . "' and status='Pending'
        // and entry_date='" . $currentdate . "'
        // group by student_id,project_id,BANK_ID,payment_method,VOUCHER_NO,ISSUE_DATE,DUE_DATE,entry_user,status
        // order by issue_date desc,voucher_no desc");
        // $account = DB::select("select detail_account_title,detail_account_id
        // from detail_chart_of_accounts
        // --where detail_account_id in (select detail_account_id from general_vouchers_accounts)
        // where detail_account_id in (select detail_account_id from general_vouchers_accounts where project_id in (select project_id from employees where emp_id='" . $emp_id->emp_id . "'))");
        // $bank_id = DB::select("select detail_account_title,detail_account_id
        // from detail_chart_of_accounts
        // where detail_account_id in (select bank_id from general_vouchers_banks)
        // and detail_account_id in (select detail_account_id from BANKS_ACCESSIBLE_IN_PROJECT where project_id='" . $project_id[0]->project_id . "')");


        $voucher_data = DB::table('student_bank_voucher_detail as a')
            ->leftJoin('employees as e', 'a.entry_user', '=', 'e.emp_id')
            ->leftJoin('general_vouchers_accounts as gva', 'gva.project_id', '=', 'a.project_id')
            ->leftJoin('detail_chart_of_accounts as dca', 'dca.detail_account_id', '=', 'gva.detail_account_id')
            ->leftJoin('general_vouchers_banks as gvb', 'gvb.bank_id', '=', 'a.BANK_ID')
            ->leftJoin('BANKS_ACCESSIBLE_IN_PROJECT as b', function ($join) {
                $join->on('b.detail_account_id', '=', 'a.BANK_ID');
                $join->on('b.project_id', '=', 'a.project_id');
            })
            ->select(
                'a.student_id',
                DB::raw("CASE WHEN a.student_id IS NOT NULL THEN a.student_id ELSE NULL END AS student_id_encrypt"),
                'a.project_id',
                'a.BANK_ID',
                'a.PAYMENT_METHOD',
                'a.VOUCHER_NO',
                'a.ISSUE_DATE',
                'a.DUE_DATE',
                'e.emp_name as Entry_By',
                'a.status',
                DB::raw("SUM(a.AMOUNT) as amount"),
                'dca.detail_account_id',
                'dca.detail_account_title as account',
            )
            ->where('a.ledger_type', 'General Related')
            // ->where('a.entry_user', $emp_id->emp_id)
            // ->where('a.status', 'Pending')
            // ->whereDate('a.entry_date', $currentdate)
            ->groupBy(
                'a.student_id',
                'a.project_id',
                'a.BANK_ID',
                'a.PAYMENT_METHOD',
                'a.VOUCHER_NO',
                'a.ISSUE_DATE',
                'a.DUE_DATE',
                'a.entry_user',
                'a.status',
                'dca.detail_account_id',
                'dca.detail_account_title',
                'e.emp_name'
            )
            ->orderBy('a.ISSUE_DATE', 'desc')
            ->orderBy('a.VOUCHER_NO', 'desc')
            ->get();




        $voucher_list = fetchLowercaseResults($voucher_data);

        $account = DB::table('detail_chart_of_accounts')
            ->select('detail_account_title', 'detail_account_id')
            // ->whereIn('detail_account_id', function($query) use ($emp_id) {
            //     $query->select('detail_account_id')
            //           ->from('general_vouchers_accounts')
            //           ->whereIn('project_id', function($q) use ($emp_id) {
            //               $q->select('project_id')
            //                 ->from('employees')
            //                 ->where('emp_id', $emp_id->emp_id);
            //           });
            // })
            ->get();
        $account = fetchLowercaseResults($account);

        $bank_id = DB::table('detail_chart_of_accounts')
            ->select('detail_account_title', 'detail_account_id')
            // ->whereIn('detail_account_id', function($query) {
            //     $query->select('bank_id')->from('general_vouchers_banks');
            // })
            // ->whereIn('detail_account_id', function($query) use ($project_id) {
            //     $query->select('detail_account_id')
            //           ->from('BANKS_ACCESSIBLE_IN_PROJECT')
            //           ->where('project_id', $project_id[0]->project_id);
            // })
            ->get();
        $bank_id = fetchLowercaseResults($bank_id);


        //    dd($voucher_list);
        $date = strtotime("+7 day");
        //        dd($date);
        return view('student_center.vouchers.issuing_general_vouchers', compact('project_id', 'faculty_id', 'account', 'bank_id', 'voucher_list', 'date'));
    }

    //     public function getStudents(Request $request)
    //     {
    //         $query = DB::table('students_enrollment');
    // $query = fetchLowercaseResults($query);
    // dd($query);
    //         if ($request->has('search')) {
    //             $query->where('student_name', 'like', '%' . $request->search . '%')
    //                 ->orWhere('student_id', 'like', '%' . $request->search . '%');
    //         }

    //         $students = $query->paginate(20); // adjust page size as needed

    //         return response()->json($students);
    //     }

    public function getStudents(Request $request)
    {
        // Start the query
        $query = DB::table('students_enrollment');

        // Apply search filter if provided
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('student_name', 'like', "%{$search}%")
                    ->orWhere('student_id', 'like', "%{$search}%");
            });
        }

        // Paginate results
        $students = $query->orderBy('student_name', 'asc')->paginate(20);

        // If you need lowercase results, do it here after fetching
        $students->getCollection()->transform(function ($student) {
            return fetchLowercaseResults($student);
        });

        return response()->json($students);
    }


    public function generalVoucherList(Request $request)
    {
        $std_id = $request->input('searchstudents');
        $employee_id = $request->session()->get('userinfo');
        //        dd($std_id);
        $date = strtotime("+7 day");
        $project_id = DB::select("select project,project_id from projects order by project_id");
        $project_id = fetchLowercaseResults($project_id);


        $faculty_id = DB::select("select faculty as faculty,faculty_id from faculties order by faculty");
        $faculty_id = fetchLowercaseResults($faculty_id);

        $program = [];
        //        dd($faculty_id);
        // //        dd($bank_id);
        // $voucher_list = DB::select("
        // SELECT student_id,
        // case
        //  when student_id is not null then
        //     vustd(student_id)
        // else
        //     null
        // end student_id_encrypt,
        // project_id,BANK_ID,PAYMENT_METHOD,VOUCHER_NO,ISSUE_DATE,DUE_DATE,
        // (select emp_name from employees where emp_id=a.entry_user) as Entry_By,
        // status,sum(AMOUNT) as amount
        // from student_bank_voucher_detail a
        // where ledger_type='General Related'
        // and ( (entry_user='" . $employee_id->emp_id . "' and '" . $std_id . "' is null)
        //        or student_id='" . $std_id . "'
        //        or to_char(voucher_no)='" . $std_id . "'
        //        or to_char(instrument_no)='" . $std_id . "'
        //     )
        // group by student_id,project_id,BANK_ID,payment_method,VOUCHER_NO,ISSUE_DATE,DUE_DATE,entry_user,status
        // order by issue_date desc,voucher_no desc");

        $voucher_data = DB::table('student_bank_voucher_detail as a')
            ->leftJoin('employees as e', 'a.entry_user', '=', 'e.emp_id')
            ->select(
                'a.student_id',
                DB::raw("CASE WHEN a.student_id IS NOT NULL THEN a.student_id ELSE NULL END AS student_id_encrypt"),
                'a.project_id',
                'a.BANK_ID',
                'a.PAYMENT_METHOD',
                'a.VOUCHER_NO',
                'a.ISSUE_DATE',
                'a.DUE_DATE',
                'e.emp_name as Entry_By',
                'a.status',
                DB::raw("SUM(a.AMOUNT) as amount")
            )
            ->where('a.ledger_type', 'General Related')
            ->where(function ($query) use ($employee_id, $std_id) {
                if (empty($std_id)) {
                    $query->where('a.entry_user', $employee_id->emp_id);
                } else {
                    $query->where('a.student_id', $std_id)
                        ->orWhere('a.voucher_no', $std_id)
                        ->orWhere('a.instrument_no', $std_id)
                        ->orWhere('a.entry_user', $employee_id->emp_id);
                }
            })
            ->groupBy(
                'a.student_id',
                'a.project_id',
                'a.BANK_ID',
                'a.PAYMENT_METHOD',
                'a.VOUCHER_NO',
                'a.ISSUE_DATE',
                'a.DUE_DATE',
                'a.entry_user',
                'a.status',
                'e.emp_name'
            )
            ->orderBy('a.ISSUE_DATE', 'desc')
            ->orderBy('a.VOUCHER_NO', 'desc')
            ->get();



        $voucher_list = fetchLowercaseResults($voucher_data);
        // dd($voucher_list);
        $account = DB::table('detail_chart_of_accounts')
            ->select('detail_account_title', 'detail_account_id')
            // ->whereIn('detail_account_id', function($query) use ($emp_id) {
            //     $query->select('detail_account_id')
            //           ->from('general_vouchers_accounts')
            //           ->whereIn('project_id', function($q) use ($emp_id) {
            //               $q->select('project_id')
            //                 ->from('employees')
            //                 ->where('emp_id', $emp_id->emp_id);
            //           });
            // })
            ->get();
        $account = fetchLowercaseResults($account);

        $bank_id = DB::table('detail_chart_of_accounts')
            ->select('detail_account_title', 'detail_account_id')
            // ->whereIn('detail_account_id', function($query) {
            //     $query->select('bank_id')->from('general_vouchers_banks');
            // })
            // ->whereIn('detail_account_id', function($query) use ($project_id) {
            //     $query->select('detail_account_id')
            //           ->from('BANKS_ACCESSIBLE_IN_PROJECT')
            //           ->where('project_id', $project_id[0]->project_id);
            // })
            ->get();
        $bank_id = fetchLowercaseResults($bank_id);

        //        dd($voucher_list);
        //        dd($date);
        return view('student_center.vouchers.issuing_general_vouchers', compact('project_id', 'faculty_id', 'account', 'bank_id', 'voucher_list', 'date', 'std_id'));
    }
    public function getBank(Request $request)
    {
        //        dd($request);
        $userprofile = $request->session()->get('userinfo');
        //        dd($request);
        //    dd($userprofile);
        $employee_id = $userprofile->emp_id;
        //     $search_data = DB::select("select detail_account_title,detail_account_id
        // from detail_chart_of_accounts
        // where detail_account_id in (select bank_id from general_vouchers_banks)
        // and detail_account_id in (select detail_account_id from BANKS_ACCESSIBLE_IN_PROJECT where project_id='" . $request->project_id . "')");

        $search_data = DB::select("select detail_account_title,detail_account_id from detail_chart_of_accounts");

        $search_data = fetchLowercaseResults($search_data);

        $output = [
            'response' => [
                'code' => 200,
                'data' => $search_data
            ]
        ];
        //    dd($output);
        return response()->json($output);
    }
    public function generalVoucherStore(Request $request)
    {
        if (!isset($request->bank_id)) {
            return redirect()->back()->with('errors', 'Please Select Bank');
        }
        $userinfo = $request->session()->get('userinfo');
        DB::table('voucher_sequence')->insert([
            'year' => date('y')
        ]);

        // Fetch last inserted ID
        $v_c_no = DB::getPdo()->lastInsertId();

        // Final voucher number (ID + year)
        $req_vcno = $v_c_no . '' . date('y');

        $date = strtotime("+8 day");
        $bankvoucher = [];
        foreach ($request['student_detail'] as $key => $value) {

            if (!empty($value['account']) && !empty($value['amount'])) {
                $bankvoucher = StudentBankVoucherDetail::create([
                    'student_id' => $request->student_id,
                    'project_id' => $request->project_id,
                    'voucher_no' => $req_vcno,
                    'bank_id' => $request->bank_id,
                    'instrument_no' => $request->instrument_no,
                    'instrument_bank' => $request->instrument_bank,
                    'entry_date' => date('Y-m-d'),
                    'issue_date' => date('Y-m-d', strtotime($request->issue_date)),
                    'due_date' => date('Y-m-d', strtotime($request->due_date . ' + 8 days')),
                    'sno' => $key++,
                    'detail_account_id' => $value['account'],
                    'amount' => $value['amount'],
                    'entry_user' => $userinfo->emp_id,
                    'general_remarks' => $request->general_remark,
                    'status' => 'Pending',
                    'ledger_type' => 'General Related',
                    'payment_method' => $request->payment_method,
                    'faculty_id' => $request->faculty_id,
                    'department_id' => $request->department
                ]);
            }
        }


        if ($request->student_id != null) {
            $response = $this->taxDuringVoucher($req_vcno, $request->student_id);
        }

        return redirect('studentcenter/vouchers/general-voucher-list?searchstudents=' . $req_vcno)->with('status', 'Voucher Created Successfully');
    }

    //////////////////////////////Fee Vouchers//////////////////////////////////////////////////////////////////
    public function issuing_fee_vouchers(Request $request)
    {

        $this->SearchStudentRequestSession($request);
        $submitbtn = session('submitbtn'); // 'submitbtn' ki value retrieve karna
        $searchStudent = session('search_student');

        $data = "";
        $student_id = "";
        $search_message = true;
        $SubmitBtn = isset($request->submitbtn) ? $request->submitbtn : $submitbtn;
        if (isset($SubmitBtn)) {
            $search_message = false;
            $student_id = isset($request->search_student) ? $request->search_student : $searchStudent;
            $emp_id = Auth::user()->emp_id;
            $data = DB::table('students_enrollment_report')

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

        $semester = DB::select("
    SELECT
        (SELECT semester_name
         FROM semesters
         WHERE semester_id = a.semester_id
        ) AS semester,

        GROUP_CONCAT(b.prerequisite_course_id SEPARATOR ',') AS PreReq

    FROM class_code_semester_courses AS a
    LEFT JOIN course_prerequisite AS b
        ON a.course_id = b.course_id

    WHERE a.class_code_id = (
        SELECT class_code_id
        FROM students_enrollment
        WHERE student_id = ?
    )

    GROUP BY a.semester_id
", [$student_id]);


        $semester = fetchLowercaseResults($semester);

        $emp_id = $request->session()->get('userinfo');

        if (isset($request->generate_voucher_btn)) {
            $generate_voucher_btn = false;
        } else {
            $generate_voucher_btn = true;
        }

        if (isset($request->voucher_no)) {
            $voucher_no = $request->voucher_no;
        } else {
            $voucher_no = null;
        }

        if (isset($request->voucher_generated)) {
            $voucher_generated = true;
        } else {
            $voucher_generated = false;
        }
        $extra_fee_package = [];
        return view('student_center.vouchers.issuing_fee_vouchers')
            ->with([
                'student_id' => $student_id,
                'data' => $data,
                'show_all_view' => $show_all_view,
                'search_message' => $search_message,
                'voucher_generated' => $voucher_generated,
                'detail_account_id' => $detail_account_id,
                'voucher_no' => $voucher_no,
                'emp_id' => $emp_id,
                'semester' => $semester,
                'generate_voucher_btn' => $generate_voucher_btn,
                'voucher_no' => $voucher_no,
                'extra_fee_package' => $extra_fee_package
            ]);
    }
    public function issuing_student_fee_voucher_apply_changes(Request $request)
    {
        //dd($request);
        $studentId = $request->student_id;
        $voucherNo = $request->voucher_no;
        $data1 = DB::table('student_bank_voucher_detail')
            ->where('student_id', $studentId)
            ->where('voucher_no', $voucherNo)
            ->update([
                'bank_id' => $request->input('bank_id'),
                'payment_method' => $request->input('payment_method'),
                'issue_date' => $request->input('issued_date'),
                'due_date' => $request->input('due_date'),
                'instrument_no' => $request->input('instrument_no'),
                'instrument_bank' => $request->input('instrument_bank'),
                'general_remarks' => $request->input('general_remarks')
            ]);



        // Update per-account details
        foreach ($request->detail_account_id as $key => $value) {
            DB::table('student_bank_voucher_detail')
                ->where('student_id', $studentId)
                ->where('voucher_no', $voucherNo)
                ->where('detail_account_id', $value)
                ->where('sno', $request->sno_1[$key])
                ->update([
                    'amount' => $request->balances[$key],
                ]);
        }

        // Delete rows with null or zero amounts
        DB::table('student_bank_voucher_detail')
            ->where('student_id', $studentId)
            ->where('voucher_no', $voucherNo)
            ->where(function ($query) {
                $query->whereNull('amount')->orWhere('amount', 0);
            })
            ->delete();

        $response = $this->taxDuringVoucher($voucherNo, $studentId);
        // dd($data1,$data2);
        return redirect('/studentcenter/vouchers/issuing-fee-vouchers?_token=zbfMOTCNgwdkLOLaaBNSiaVt1uVO6WkahxqEwODS&search_student=' . $studentId . '&submitbtn=submitbtn&generate_voucher_btn=false&voucher_no=' . $voucherNo . '&voucher_generated=true');
    }
    public function delete_fee_voucher_rows(Request $request)
    {
        $userprofile = session()->get('userinfo');
        $selectedItems = $request->input('selectedItems');

        if ($selectedItems != null) {
            $data = DB::table('student_bank_voucher_detail')->whereIn('rowid', $selectedItems)->delete();
        } else {
            return response()->json(['error' => true]);
        }

        return response()->json(['success' => true]);
    }
    public function issueAllStdFee(Request $request)
    {
        $userprofile = session()->get('userinfo');
        $student_id = $request->student_id;
        // Generate New Voucher Now  START

        $sno = '';
        // Test
        $detailAccountId = 321;
        $some_head_has_balance = DB::select("select nvl(sum(dr),0)-nvl(sum(cr),0) as v_balance from student_ledger where student_id='" . $student_id . "'");
        // -------Generate the voucher now
        $some_head_has_balance = fetchLowercaseResults($some_head_has_balance);

        if ($some_head_has_balance[0]->v_balance > 0) {
            // Step 1: Write the query
            $query = DB::table(DB::raw('
(
    WITH balance_data AS (
        SELECT
            student_id,
            detail_account_id,
            NVL(SUM(dr), 0) - NVL(SUM(cr), 0) AS balance
        FROM student_ledger1
        WHERE student_id = ?
          AND detail_account_id IS NOT NULL
          AND detail_account_id != ?
        GROUP BY student_id, detail_account_id
    ),
    positive_balances AS (
        SELECT
            student_id,
            SUM(balance) AS total_positive_balance
        FROM balance_data
        WHERE balance > 0
        GROUP BY student_id
    ),
    negative_balances AS (
        SELECT
            student_id,
            SUM(ABS(balance)) AS total_negative_balance
        FROM balance_data
        WHERE balance < 0
        GROUP BY student_id
    ),
    adjusted_balances AS (
        SELECT
            p.student_id,
            p.total_positive_balance - COALESCE(n.total_negative_balance, 0) AS adjusted_balance
        FROM positive_balances p
        LEFT JOIN negative_balances n
            ON p.student_id = n.student_id
    ),
    account_balances AS (
        SELECT
            student_id,
            detail_account_id,
            balance
        FROM balance_data
        WHERE balance > 0
    )
    SELECT
        a.student_id,
        a.detail_account_id,
        a.balance,
        ab.adjusted_balance,
        ROUND(
            (a.balance /
                (SELECT SUM(balance)
                 FROM account_balances
                 WHERE student_id = a.student_id)
            ) * ab.adjusted_balance
        ) AS distributed_balance
    FROM account_balances a
    JOIN adjusted_balances ab
        ON a.student_id = ab.student_id
) subquery
'))
                ->addBinding([$student_id, $detailAccountId], 'select');

            // Step 2: Execute the query
            $fee_balance_detail_acc_id_get = $query->get();
        }
        $fee_balance_detail_acc_id_get = fetchLowercaseResults($fee_balance_detail_acc_id_get);


        // dd($fee_balance_detail_acc_id_get);
        // -----generate the voucher_no first

        // -----assign min bank id by default to voucher
        $student_info = DB::table('students_enrollment_report')->where('student_id', $student_id)->first();
        $student_info = fetchLowercaseResults($student_info);

        $get_bank_id = DB::select("select min(detail_account_id) as v_bank_id
    from detail_chart_of_accounts
    where detail_account_id in (select bank_id from student_vouchers_banks where project_id='" . $student_info->project_id . "' and student_portal_status='Yes')");


        $get_bank_id = fetchLowercaseResults($get_bank_id);

        //  dd($get_bank_id[0]->v_bank_id);

        // -----generate unique voucher no
        // NEW Code Start
        // $new_voucher_no=DB::table('student_bank_voucher_detail')->where('voucher_no', 'LIKE', "%20%")->where('voucher_no', 'LIKE', "%23%")->orderby('voucher_no','desc')->first();
        // $new_vouncherno=str_replace("23","",$new_voucher_no->voucher_no);
        // $v_voucher_no=$new_vouncherno+1 ."23";
        // NEW Code End
        // OLD CODE START
        // insert a new row to get next auto-increment ID
        $id = DB::table('voucher_sequence')->insertGetId([
            'year' => date('Y')
        ]);

        // Generate voucher number (same logic as Oracle)
        $v_voucher_no = $id . date('y');   // example: 12525

        // dd($v_voucher_no);
        // OLD CODE END

        // ------if some head has balane and overall balance is null then dont generate voucher
        $data = [];
        $some_head_has_balance = DB::select("select nvl(sum(dr),0)-nvl(sum(cr),0) as v_balance from student_ledger where student_id='" . $student_id . "'");
        // -------Generate the voucher now


        $sno = 1; // start from 1

        if ($some_head_has_balance[0]->v_balance > 0) {
            foreach ($fee_balance_detail_acc_id_get as $value) {
                DB::table('student_bank_voucher_detail')->insert([
                    'student_id' =>  $student_id,
                    'project_id' =>  $student_info->project_id,
                    'class_code_id' =>  $student_info->class_code_id,
                    'voucher_no' =>  $v_voucher_no,
                    'bank_id' =>  $get_bank_id[0]->v_bank_id,
                    'entry_date' =>  date('Y-m-d'),
                    'issue_Date' =>  date('Y-m-d'),
                    'due_date' =>  date('Y-m-d', strtotime('+7 days')),
                    'sno' =>  $sno,
                    'detail_account_id' =>  $value->detail_account_id,
                    'amount' =>  $value->distributed_balance,
                    'entry_user' =>  $userprofile->emp_id,
                    'status' =>  'Pending',
                    'ledger_type' =>  'Fee Related',
                    'payment_method' =>  'Voucher'
                ]);

                $sno++; // increment after each insert
            }

            // Insert the zero-amount entry
            DB::table('student_bank_voucher_detail')->insert([
                'student_id' =>  $student_id,
                'project_id' =>  $student_info->project_id,
                'class_code_id' =>  $student_info->class_code_id,
                'voucher_no' =>  $v_voucher_no,
                'bank_id' =>  $get_bank_id[0]->v_bank_id,
                'entry_date' =>  date('Y-m-d'),
                'issue_Date' =>  date('Y-m-d'),
                'due_date' =>  date('Y-m-d', strtotime('+7 days')),
                'sno' =>  $sno,
                'detail_account_id' =>  2,
                'amount' =>  0,
                'entry_user' => $userprofile->emp_id,
                'status' =>  'Pending',
                'ledger_type' =>  'Fee Related',
                'payment_method' =>  'Voucher'
            ]);

            $sno++; // increment again for next use
        }

        // Handle no balance case
        $balance = DB::table('student_ledger')
            ->where('student_id', $student_id)
            ->selectRaw('NVL(SUM(dr), 0) - NVL(SUM(cr), 0) AS balance')
            ->value('balance');

        $sno = $sno > 0 ? $sno : 1; // continue from previous sno, or start at 1
        if ($balance <= 0) {
            // First insert
            DB::table('student_bank_voucher_detail')->insert([
                'student_id' =>  $student_id,
                'project_id' =>  $student_info->project_id,
                'class_code_id' =>  $student_info->class_code_id,
                'voucher_no' =>  $v_voucher_no,
                'bank_id' =>  $get_bank_id[0]->v_bank_id,
                'entry_date' =>  date('Y-m-d'),
                'issue_Date' =>  date('Y-m-d'),
                'due_date' =>  date('Y-m-d', strtotime('+7 days')),
                'sno' =>  $sno,
                'detail_account_id' =>  337,
                'amount' =>  0,
                'entry_user' =>  $userprofile->emp_id,
                'status' =>  'Pending',
                'ledger_type' =>  'Fee Related',
                'payment_method' =>  'Voucher'
            ]);

            $sno++; // increment

            // Second insert
            DB::table('student_bank_voucher_detail')->insert([
                'student_id' =>  $student_id,
                'project_id' =>  $student_info->project_id,
                'class_code_id' =>  $student_info->class_code_id,
                'voucher_no' =>  $v_voucher_no,
                'bank_id' =>  $get_bank_id[0]->v_bank_id,
                'entry_date' =>  date('Y-m-d'),
                'issue_Date' =>  date('Y-m-d'),
                'due_date' =>  date('Y-m-d', strtotime('+7 days')),
                'sno' =>  $sno,
                'detail_account_id' =>  2,
                'amount' =>  0,
                'entry_user' => $userprofile->emp_id,
                'status' =>  'Pending',
                'ledger_type' =>  'Fee Related',
                'payment_method' =>  'Voucher'
            ]);
        }
        // NEW

        $voucher_no = $v_voucher_no;
        // dd($data);
        // $generate_voucher_btn=false;
        return redirect('/studentcenter/vouchers/issuing-fee-vouchers?_token=zbfMOTCNgwdkLOLaaBNSiaVt1uVO6WkahxqEwODS&search_student=' . $student_id . '&submitbtn=submitbtn&generate_voucher_btn=false&voucher_no=' . $voucher_no . '');
        // return view('student_center.vouchers.issuing_fee_vouchers',['project_id'=>$project_id,'student_id'=>$student_id,'voucher_no'=>$v_voucher_no,'generate_voucher_btn'=>$generate_voucher_btn]);
    }
    public function generateStdFeeVoucher(Request $request)
    {
        // set document information
        \Illuminate\Support\Facades\Config::set('tcpdf.page_orientation', 'L');

        //        dd($request->student_id[0]);
        //        print_r($request);die;
        //        dd($request);
        $student_id = $request->student_id1;
        $student_in = DB::select("select * from students_enrollment_report where student_id = '" . $student_id . "'");
        //dd($student_in);
        //dd($student_in[0]->project_id);

        //        dd($student_id);
        //    dd($request);
        $acc_no = "";
        $acc_title = "";
        if (isset($request->bank_id)) {
            $get_acc_no = DB::table('detail_chart_of_accounts')->where('detail_account_id', $request->bank_id)->first();
            if ($get_acc_no) {
                $acc_no = $get_acc_no->account_no;
                $acc_title = $get_acc_no->branch_name;
            } else {
                $acc_no = "";
                $acc_title = "";
            }
        }


        $genrate_voucher = DB::select("select voucher_detail_account_id as detail_account_id,
    (select detail_account_title from detail_chart_of_accounts
     where detail_account_id=a.voucher_detail_account_id) account,
    nvl(sum(dr),0)-nvl(sum(cr),0) as balance
      from student_ledger1 a
     where student_id='$student_id'
    and '" . $student_id . "' is not null
     group by voucher_detail_account_id
    order by  detail_account_id");
        //****************************new process***********************************************
        $amount = DB::select("select sum(nvl(dr,0)-nvl(cr,0)) as balance
        from student_ledger1 a
        where student_id='" . $student_id . "'");
        //        dd($amount[0]->balance);
        //        ***********************************************************************
        $userinfo = $request->session()->get('userinfo');
        //        dd($genrate_voucher);
        //        dd(date('Y-m-d', time()));
        $date = strtotime("+7 day");
        //        dd(date('Y-m-d', $date));
        $testing = 0;
        foreach ($amount as $t_amount) {
            $test = $t_amount->balance;
            $testing += $test;
        }
        //dd($testing);
        $student_name = DB::select("select student_name from students_enrollment where student_id = '" . $student_id . "'");
        //dd($student_name[0]->student_name);
        $voucher_no = DB::select("select max(voucher_no) as v_no from student_bank_voucher_detail");

        $v_c_no = DB::select('select voucher_no20.nextval from dual');
        $vv_nno = $v_c_no[0]->nextval . '' . date('y');
        $d_no = '398';
        $detail_no = intval($d_no);
        $c_code = intval($student_in[0]->class_code_id);
        $cc_code = intval($c_code);
        $emop_id = $userinfo->emp_id;
        $empp_id = intval($emop_id);
        $f_id = $student_in[0]->faculty_id;
        $ff_id = intval($f_id);
        $d_id = $student_in[0]->department_id;
        $dd_id = intval($d_id);
        $b_id = $request->bank_id;
        $bb_id = intval($b_id);
        $p_id = $student_in[0]->project_id;
        $p_id = intval($p_id);
        // $bankvoucher = StudentBankVoucherDetail::create([
        //     'student_id' => $student_id,
        //     'project_id' => $p_id,
        //     'bank_id' => $bb_id,
        //     'entry_date' => date('Y-m-d'),
        //     'issue_date' => date('Y-m-d'),
        //     'due_date' => date('Y-m-d', $date),
        //     'voucher_no' => $vv_nno,
        //     'sno' => '209',
        //     'detail_account_id' => $detail_no,
        //     'amount' => $testing,
        //     'status' => 'Pending',
        //     'class_code_id' =>$cc_code ,
        //     'general_remarks' => $request->general_remarks,
        //     'entry_user' => $empp_id ,
        //     'ledger_type' => 'Hostel Related',
        //     'payment_method' => $request->payment_method,
        //     'faculty_id' => $ff_id ,
        //     'department_id' => $dd_id,
        //     'student_email' => $student_in[0]->father_email,
        //     'instrument_no' => $request->instrument_no,
        //     'instrument_bank' => $request->instrument_bank
        // ]);
        $payment = DB::select("select * from student_bank_voucher_detail where voucher_no ='" . $bankvoucher->voucher_no . "'
        and student_id ='" . $student_id . "'");
        PDF::reset();
        PDF::SetAuthor('HAMDARD UNIVERSITY');
        PDF::SetTitle(' Profile');
        PDF::SetSubject('Employee Profile');
        PDF::SetKeywords('TCPDF, PDF, example, test, guide');

        // remove default header/footer
        PDF::setPrintHeader(false);
        PDF::setPrintFooter(false);

        // set default monospaced font
        // PDF::SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

        // set margins
        PDF::SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);

        // set auto page breaks
        PDF::SetAutoPageBreak(FALSE, PDF_MARGIN_BOTTOM);

        // set image scale factor
        PDF::setImageScale(PDF_IMAGE_SCALE_RATIO);
        // set font
        PDF::AddPage();
        PDF::SetFont('helvetica', 'B', 8);
        PDF::Text(55, 2, "Bank Copy");
        //        PDF::SetFont('helvetica','R', 9);

        //        PDF::Text(2, 3, "Emp No: HU/EP/".$clg_std_fee[0]->std_id);
        //        PDF::Text(2, 8, "Date: ".date('d-M-y'));



        $logo = public_path("/assets/images/payslip-logo.jpg");


        PDF::Image($logo, -1, 0, 29, 28, 'PNG', '', 'T', false, 0, '', false, false, 0, false, false, false);

        // get the current page break margin
        $bMargin = PDF::getBreakMargin();
        $dates = date('Y-m-d', time());
        //        dd(date('Y-m-d', strtotime('+7 days)));
        $auto_page_break = PDF::getAutoPageBreak();

        PDF::SetAutoPageBreak(false, 0);

        // $img_file = public_path("/assets/images/logo-hu-20.jpg");
        //PDF::Image($img_file, 25, 70, 150, 150, 'PNG', '', 'T', false, 300, '', false, false, 0);
        // PDF::Image($img_file, 18, 90, 170, 170, '', '', 'T', false, 0, '', false, false, 0, false, false, false);

        PDF::SetAutoPageBreak($auto_page_break, $bMargin);

        PDF::setPageMark();

        //PDF::Rect(0, 0, PDF::getPageWidth(),    PDF::getPageHeight(), 'DF', "",  array(220, 220, 200));
        //        PDF::Rect(0, 28, PDF::getPageWidth(),   49, 'DF', "",  array(209, 226, 216));

        PDF::SetFont('helvetica', 'B', 9.5);
        PDF::Text(249, 9, "HAMDARD  UNIVERSITY");
        //
        // PDF::setCellHeightRatio(0.1);
        PDF::SetFont('helvetica', '', 7.5);
        PDF::Text(249, 13, "IN PURSUIT OF EXCELLENCE");
        PDF::Text(249, 17, '' . $student_in[0]->class_code);
        PDF::SetFont('helvetica', 'B', 9.5);
        PDF::Text(23, 9, "HAMDARD  UNIVERSITY");
        //
        // PDF::setCellHeightRatio(0.1);
        PDF::SetFont('helvetica', '', 7.5);
        PDF::Text(23, 13, "IN PURSUIT OF EXCELLENCE");
        PDF::Text(23, 17, '' . $student_in[0]->class_code);
        PDF::SetFont('helvetica', 'B', 9.5);
        PDF::Text(100, 9, "HAMDARD  UNIVERSITY");
        //
        // PDF::setCellHeightRatio(0.1);
        PDF::SetFont('helvetica', '', 7.5);
        PDF::Text(100, 13, "IN PURSUIT OF EXCELLENCE");
        PDF::Text(100, 17, '' . $student_in[0]->class_code);
        PDF::SetFont('helvetica', 'B', 9.5);
        PDF::Text(180, 9, "HAMDARD  UNIVERSITY");
        //
        // PDF::setCellHeightRatio(0.1);
        PDF::SetFont('helvetica', '', 7.5);
        PDF::Text(180, 13, "IN PURSUIT OF EXCELLENCE");
        PDF::Text(180, 17, '' . $student_in[0]->class_code);

        PDF::SetFont('helvetica', 'R', 9);
        //        PDF::Text(4, 18, "Acc title :  ");
        PDF::Text(1, 24, "Acc# : ");
        PDF::Text(1, 33, "PV No : ");
        //        $style7 = array('width' => 0.2, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(229,229,229));
        //        PDF::line(0,28,210,28,$style7);


        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(20, 43, "Issued Date : " . date('Y-m-d', time()));
        //    PDF::Text(18, 40, "Due Date : ");
        PDF::Text(20, 48, "Due Date     : " . date('Y-m-d', $date));

        PDF::SetFont('helvetica', 'B', 9);
        //        PDF::Text(18, 18, 'Handard University Karachi');
        PDF::Text(18, 24, '' . $acc_no);
        PDF::Text(18, 28, '' . $acc_title);
        PDF::Text(18, 33, '' . $vv_nno);


        PDF::SetFont('helvetica', 'R', 9);
        //    PDF::Text(4, 52, "Payment Method : ");
        //        *****************Payment Method*******************************************
        PDF::SetFont('helvetica', 'R', 6);
        PDF::Text(1, 56, "Payment  ");
        PDF::Text(18, 56, '' . $payment[0]->payment_method);
        PDF::Text(1, 61, "Method: ");
        if ($payment[0]->instrument_no != null) {
            PDF::Text(20, 61, "Instrument No: ");
            PDF::Text(45, 61, '' . $payment[0]->instrument_no);
            PDF::Text(20, 66, "Instrument Bank: ");
            PDF::Text(45, 66, '' . $payment[0]->instrument_bank);
        }
        if ($payment[0]->general_remarks != null) {
            PDF::Text(1, 75, "General");
            PDF::Text(1, 80, "Remarks:  ");
            PDF::Text(18, 75, '' . $payment[0]->general_remarks);
        }


        //
        //        PDF::SetFont('helvetica','R', 9);
        //        PDF::Text(23, 62, ''.$student_in[0]->class_code);
        //        PDF::Text(23, 107, ''.$bankvoucher->student_id);
        //        PDF::Text(23, 112, ''.$student_name[0]->student_name);
        //************************************************************************************
        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(1, 90, "Batch : ");
        PDF::Text(1, 96, "Std-ID  : ");
        PDF::Text(1, 101, "Name  : ");

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(20, 90, '' . $student_in[0]->class_code);
        PDF::Text(20, 96, '' . $bankvoucher->student_id);
        PDF::Text(20, 101, '' . $student_name[0]->student_name);

        $designation = '';
        $designationN = '';

        $designation = '<table border="1" cellpadding="3">

        <tr style="font-size: 12px;background-color: #ECEFF1;">
         <td style="border: 1px solid black;width:205px;"><strong>Description</strong></td>
          <td style="border: 1px solid black;width:52px;"><strong>Amount</strong></td>



          </tr>';

        $i = 0;
        $test = 0;
        foreach ($genrate_voucher as $od) {
            $detail_account_id = DB::select("select * from detail_chart_of_accounts where detail_account_id='" . $od->detail_account_id . "'");

            foreach ($detail_account_id as $ot) {

                $test += $od->balance;
                $designation .= '<tr style="font-size: 10px;" >
                            <td >' . $ot->detail_account_title . '</td>
                            <td>' . $od->balance . '</td>

                        </tr>';;
                $i++;
            }
        }
        $amountInWords = ucwords((new NumberFormatter('en_IN', NumberFormatter::SPELLOUT))->format($test));
        $designation .= "<tr><th style='font-weight:bold;font-size:8px' colspan='8' align='center'><b>Total Amount</b></th>
<th style='font-weight:bold;font-size:8px' colspan='' align='center'><b>$test</b></th></tr>";
        //        $designation .= "<tr><td style='font-weight:bold;font-size:12px' colspan='16' align='center'>$amountInWords</td>
        //</tr>";
        //
        //
        ////
        //        $designation .= "<tr><th style='font-weight:bold;font-size:12px' colspan='8' align='center'>Remaning Amount</th>
        //<th style='font-weight:bold;font-size:12px' colspan='8' align='center'> ".$clg_std_fees[0]->balance." </th></tr>";
        $designation .= '<tr >
<th style="font-weight:bold;font-size:9px;border-left: 1px solid black;border-bottom: 1px solid black;width: 100px;" align="center " > <b>Amount In Words</b> </th><th style="font-weight:bold;font-size:9px;border-right: 1px solid black;border-bottom: 1px solid black;width: 157px;" align="right">' . $amountInWords . '</th></tr>';
        $designation .= '</table>';
        PDF::writeHTMLCell(75, 75, 1, 105, $designation, 0, 0, 0, true, '', true);
        //    PDF::SetFont('helvetica','R', 9);
        //        PDF::Text(5, 97, "Total Amount  ");
        //        PDF::SetFont('helvetica','R', 9);
        //        PDF::Text(45, 97, ''.$test);

        PDF::SetFont('helvetica', 'R', 9);
        //        PDF::Text(4, 56, "Payment  ");
        //        PDF::Text(4, 148, '' . $amountInWords);

        $style7 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
        PDF::line(5, 194, 28, 194, $style7);
        $style8 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
        PDF::line(70, 194, 46, 194, $style8);
        //
        PDF::SetFont('helvetica', 'B', 9);
        PDF::Text(5, 195, "Cashier's  Sign  ");

        PDF::SetFont('helvetica', 'B', 9);
        PDF::Text(45, 195, "Depositor's  Sign ");

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(5, 200, '' . "By  " . $userinfo->emp_name);

        //    PDF::SetFont('helvetica', 'R', 9);
        //    PDF::Text(4, 187, "For Bank related query/issue contact:");
        //    PDF::SetFont('helvetica', 'R', 9);
        //    PDF::Text(4, 190, "Aqeel Khan (Cash Management UBL))");
        //    PDF::SetFont('helvetica', 'R', 9);
        //    PDF::Text(4, 193, "Email: aqeel.khan@ubl.compk");


        $style7 = array('width' => 0.2, 'cap' => 'round', 'dash' => '2,2,2,2', 'phase' => 0, 'color' => array(0, 0, 0));
        PDF::line(75.5, 0, 95, 100004, $style7);

        //Close and output PDF document

        // ***************************************************************
        PDF::SetFont('helvetica', 'B', 8);
        PDF::Text(130, 2, "Office Copy");
        //        PDF::etFont('helvetica','R', 9);

        //        PDF::Text(2, 3, "Emp No: HU/EP/".$clg_std_fee[0]->std_id);
        //        PDF::Text(2, 8, "Date: ".date('d-M-y'));


        $logo = public_path("/assets/images/payslip-logo.jpg");

        PDF::Image($logo, 77, 0, 29, 28, 'PNG', '', 'T', false, 0, '', false, false, 0, false, false, false);

        // get the current page break margin
        $bMargin = PDF::getBreakMargin();

        $auto_page_break = PDF::getAutoPageBreak();

        PDF::SetAutoPageBreak(false, 0);

        // $img_file = public_path("/assets/images/logo-hu-20.jpg");
        //PDF::Image($img_file, 25, 70, 150, 150, 'PNG', '', 'T', false, 300, '', false, false, 0);
        // PDF::Image($img_file, 18, 90, 170, 170, '', '', 'T', false, 0, '', false, false, 0, false, false, false);

        PDF::SetAutoPageBreak($auto_page_break, $bMargin);

        PDF::setPageMark();

        //PDF::Rect(0, 0, PDF::getPageWidth(),    PDF::getPageHeight(), 'DF', "",  array(220, 220, 200));
        //        PDF::Rect(0, 28, PDF::getPageWidth(),   49, 'DF', "",  array(209, 226, 216));


        PDF::SetFont('helvetica', 'B', 8);
        //        PDF::Text(239, 7, "HAMDARD  UNIVERSITY");
        //
        // PDF::setCellHeightRatio(0.1);
        PDF::SetFont('helvetica', '', 8);
        //        PDF::Text(240, 10, "IN PURSUIT OF EXCELLENCE");

        PDF::SetFont('helvetica', 'R', 9);
        //        PDF::Text(83, 18, "Acc title :  ");
        PDF::Text(76, 24, "Acc# : ");
        PDF::Text(76, 33, "PV No : ");
        //        $style7 = array('width' => 0.2, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(229,229,229));
        //        PDF::line(0,28,210,28,$style7);
        //***********************************************************************


        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(98, 43, "Issued Date : " . date('Y-m-d', time()));
        //    PDF::Text(18, 40, "Due Date : ");
        PDF::Text(98, 48, "Due Date     : " . date('Y-m-d', $date));


        PDF::SetFont('helvetica', 'B', 9);
        //        PDF::Text(95, 18, 'Hamdard University Karachi');
        PDF::Text(95, 24, '' . $acc_no);
        PDF::Text(95, 28, '' . $acc_title);
        //    PDF::Text(94, 40, "Due Date : ");
        PDF::Text(95, 33, '' . $vv_nno);
        PDF::SetFont('helvetica', 'R', 9);
        //    PDF::Text(83, 52, "Payment Method : ");


        PDF::SetFont('helvetica', 'R', 9);
        //    PDF::Text(4, 52, "Payment Method : ");
        //        *****************Payment Method*******************************************
        PDF::SetFont('helvetica', 'R', 6);
        PDF::Text(76, 56, "Payment  ");
        PDF::Text(95, 56, '' . $payment[0]->payment_method);
        PDF::Text(76, 61, "Method: ");
        if ($payment[0]->instrument_no != null) {
            PDF::Text(98, 61, "Instrument No: ");
            PDF::Text(120, 61, '' . $payment[0]->instrument_no);
            PDF::Text(98, 66, "Instrument Bank: ");
            PDF::Text(124, 66, '' . $payment[0]->instrument_bank);
        }
        if ($payment[0]->general_remarks != null) {
            PDF::Text(76, 75, "General");
            PDF::Text(76, 80, "Remarks: ");
            PDF::Text(95, 75, '' . $payment[0]->general_remarks);
        }
        //        *************************************************

        //    PDF::Text(18, 40, "Due Date : ");

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(76, 90, "Batch  : ");
        PDF::Text(76, 96, "Std-ID  : ");
        PDF::Text(76, 101, "Name  : ");

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(98, 90, '' . $student_in[0]->class_code);
        PDF::Text(98, 96, '' . $bankvoucher->student_id);
        PDF::Text(98, 101, '' . $student_name[0]->student_name);

        $designation = '';
        $designationN = '';

        $designation = '<table border="1" cellpadding="3">

    <tr style="font-size: 12px;background-color: #ECEFF1;">
    <td style="border: 1px solid black;width:205px;"><strong>Description</strong></td>
    <td style="border: 1px solid black;width:52px;"><strong>Amount</strong></td>


    </tr>';
        $i = 0;
        $test2 = 0;
        foreach ($genrate_voucher as $od) {
            $detail_account_id = DB::select("select * from detail_chart_of_accounts where detail_account_id='" . $od->detail_account_id . "'");

            foreach ($detail_account_id as $ot) {
                $test2 += $od->balance;
                $designation .= '<tr style="font-size: 10px;" >
                            <td >' . $ot->detail_account_title . '</td>
                            <td>' . $od->balance . '</td>

                        </tr>';
                $i++;
            }
        }
        $designation .= "<tr><th style='font-weight:bold;font-size:8px' colspan='8' align='center'><b>Total Amount</b></th>
<th style='font-weight:bold;font-size:8px' colspan='8' align='center'><b>$test2</b></th></tr>";
        $designation .= '<tr >
<th style="font-weight:bold;font-size:9px;border-left: 1px solid black;border-bottom: 1px solid black;width: 100px;" align="center " > <b>Amount In Words</b> </th><th style="font-weight:bold;font-size:9px;border-right: 1px solid black;border-bottom: 1px solid black;width: 157px;" align="right">' . $amountInWords . '</th></tr>';
        $designation .= '</table>';
        PDF::writeHTMLCell(75, 75, 76, 105, $designation, 0, 0, 0, true, '', true);

        //        PDF::SetFont('helvetica','R', 9);
        //        PDF::Text(83, 97, "Total Amount  ");
        //        PDF::SetFont('helvetica','R', 9);
        //        PDF::Text(129, 97, ''.$test);
        //

        PDF::SetFont('helvetica', 'R', 9);
        //        PDF::Text(4, 56, "Payment  ");
        //        PDF::Text(83, 148, '' . $amountInWords);
        $style9 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
        PDF::line(77, 194, 106, 194, $style9);
        $style10 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
        PDF::line(120, 194, 145, 194, $style10);

        PDF::SetFont('helvetica', 'B', 9);
        PDF::Text(76, 195, "Cashier's  Sign  ");

        PDF::SetFont('helvetica', 'B', 9);
        PDF::Text(120, 195, "Depositor's  Sign ");
        //
        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(76, 200, '' . "By  " . $userinfo->emp_name);
        //    PDF::SetFont('helvetica', 'R', 9);
        //    PDF::Text(76, 187, "For Bank related query/issue contact:");
        //    PDF::SetFont('helvetica', 'R', 9);
        //    PDF::Text(76, 190, "Aqeel Khan (Cash Management UBL))");
        //    PDF::SetFont('helvetica', 'R', 9);
        //    PDF::Text(76, 193, "Email: aqeel.khan@ubl.compk");


        $style7 = array('width' => 0.2, 'cap' => 'round', 'dash' => '2,2,2,2', 'phase' => 0, 'color' => array(0, 0, 0));
        PDF::line(150.5, 0, 175, 9000, $style7);
        // ***************************************************************
        // ***************************************************************
        PDF::SetFont('helvetica', 'B', 8);
        PDF::Text(205, 2, "Student File ");
        //        PDF::SetFont('helvetica','R', 9);

        //        PDF::Text(2, 3, "Emp No: HU/EP/".$clg_std_fee[0]->std_id);
        //        PDF::Text(2, 8, "Date: ".date('d-M-y'));


        $logo = public_path("/assets/images/payslip-logo.jpg");


        PDF::Image($logo, 157, 0, 29, 28, 'JPG', '', 'T', false, 0, '', false, false, 0, false, false, false);

        // get the current page break margin
        $bMargin = PDF::getBreakMargin();

        $auto_page_break = PDF::getAutoPageBreak();

        PDF::SetAutoPageBreak(false, 0);

        // $img_file = public_path("/assets/images/logo-hu-20.jpg");
        //PDF::Image($img_file, 25, 70, 150, 150, 'PNG', '', 'T', false, 300, '', false, false, 0);
        // PDF::Image($img_file, 18, 90, 170, 170, '', '', 'T', false, 0, '', false, false, 0, false, false, false);

        PDF::SetAutoPageBreak($auto_page_break, $bMargin);

        PDF::setPageMark();

        //PDF::Rect(0, 0, PDF::getPageWidth(),    PDF::getPageHeight(), 'DF', "",  array(220, 220, 200));
        //        PDF::Rect(0, 28, PDF::getPageWidth(),   49, 'DF', "",  array(209, 226, 216));


        PDF::SetFont('helvetica', 'B', 8);
        //        PDF::Text(239, 7, "HAMDARD  UNIVERSITY");
        //
        // PDF::setCellHeightRatio(0.1);
        PDF::SetFont('helvetica', '', 8);
        //        PDF::Text(240, 10, "IN PURSUIT OF EXCELLENCE");

        PDF::SetFont('helvetica', 'R', 9);
        //        PDF::Text(163, 18, "Acc title :  ");
        PDF::Text(151, 24, "Acc# : ");
        PDF::Text(151, 33, "PV No : ");
        //        $style7 = array('width' => 0.2, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(229,229,229));
        //        PDF::line(0,28,210,28,$style7);


        //        ********************************************************************

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(178, 43, "Issued Date : " . date('Y-m-d', time()));
        //    PDF::Text(18, 40, "Due Date : ");
        PDF::Text(178, 48, "Due Date     : " . date('Y-m-d', $date));

        PDF::SetFont('helvetica', 'B', 9);
        //        PDF::Text(175, 18, 'Handard University Karachi');
        PDF::Text(175, 24, '' . $acc_no);
        PDF::Text(175, 28, '' . $acc_title);
        //    PDF::Text(172, 40, "Due Date : ");
        PDF::Text(175, 33, '' . $vv_nno);
        //    PDF::Text(83, 52, "Payment Method : ");


        PDF::SetFont('helvetica', 'R', 9);
        //    PDF::Text(4, 52, "Payment Method : ");
        //        *****************Payment Method*******************************************
        PDF::SetFont('helvetica', 'R', 6);
        PDF::Text(151, 56, "Payment  ");
        PDF::Text(172, 56, '' . $payment[0]->payment_method);
        PDF::Text(151, 61, "Method: ");
        if ($payment[0]->instrument_no != null) {
            PDF::Text(178, 61, "Instrument No: ");
            PDF::Text(200, 61, '' . $payment[0]->instrument_no);
            PDF::Text(178, 66, "Instrument Bank: ");
            PDF::Text(203, 66, '' . $payment[0]->instrument_bank);
        }
        if ($payment[0]->general_remarks != null) {
            PDF::Text(151, 75, "General");
            PDF::Text(151, 80, "Remarks:  ");
            PDF::Text(172, 75, '' . $payment[0]->general_remarks);
        }
        //        *************************************************

        //    PDF::Text(18, 40, "Due Date : ");

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(151, 90, "Batch  : ");
        PDF::Text(151, 96, "Std-ID  : ");
        PDF::Text(151, 101, "Name  : ");

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(180, 90, '' . $student_in[0]->class_code);
        PDF::Text(180, 96, '' . $bankvoucher->student_id);
        PDF::Text(180, 101, '' . $student_name[0]->student_name);
        //        *********************************************************
        $designation = '';
        $designationN = '';

        $designation = '<table border="1" cellpadding="3">

    <tr style="font-size: 12px;background-color: #ECEFF1;">
    <td style="border: 1px solid black;width:205px;"><strong>Description</strong></td>
    <td style="border: 1px solid black;width:52px;"><strong>Amount</strong></td>

    </tr>';
        $i = 0;
        $test2 = 0;
        foreach ($genrate_voucher as $od) {
            $detail_account_id = DB::select("select * from detail_chart_of_accounts where detail_account_id='" . $od->detail_account_id . "'");

            foreach ($detail_account_id as $ot) {
                $test2 += $od->balance;
                $designation .= '<tr style="font-size: 10px;" >
                            <td>' . $ot->detail_account_title . '</td>
                            <td>' . $od->balance . '</td>

                        </tr>';;
                $i++;
            }
        }
        $designation .= "<tr><th style='font-weight:bold;font-size:8px' colspan='8' align='center'><b>Total Amount</b></th>
<th style='font-weight:bold;font-size:8px' colspan='8' align='center'><b>$test2</b></th></tr>";
        //      dd($clg_std_fees);
        //        foreach( $clg_std_fees as $od ) {
        //        if($clg_std_fees[0]->balance == 0){
        //            $designation .= "<tr class='d-none' ><th style='font-weight:bold;font-size:12px' colspan='8' align='center' class='d-none'>Remaning Amount</th>
        //<th style='font-weight:bold;font-size:12px' colspan='8' align='center' class='d-none'> ".$clg_std_fees[0]->balance."</th></tr>";
        //        }
        //        else{
        //            $designation .= "<tr><th style='font-weight:bold;font-size:12px' colspan='8' align='center'>Remaning Amount</th>
        //<th style='font-weight:bold;font-size:12px' colspan='8' align='center' > ".$clg_std_fees[0]->balance."</th></tr>";
        //        }
        $designation .= '<tr >
<th style="font-weight:bold;font-size:9px;border-left: 1px solid black;border-bottom: 1px solid black;width: 100px;" align="center " > <b>Amount In Words</b> </th><th style="font-weight:bold;font-size:9px;border-right: 1px solid black;border-bottom: 1px solid black;width: 157px;" align="right">' . $amountInWords . '</th></tr>';
        $designation .= '</table>';
        PDF::writeHTMLCell(75, 75, 150.5, 105, $designation, 0, 0, 0, true, '', true);
        //        PDF::SetFont('helvetica','R', 9);
        //        PDF::Text(163, 97, "Total Amount  ");
        //        PDF::SetFont('helvetica','R', 9);
        //        PDF::Text(200, 97, ''.$test);
        PDF::SetFont('helvetica', 'R', 9);
        //        PDF::Text(4, 56, "Payment  ");
        //        PDF::Text(163, 148, ''.$amountInWords);
        $style22 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
        PDF::line(153, 194, 182, 194, $style22);
        $style27 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
        PDF::line(225, 194, 192, 194, $style27);

        PDF::SetFont('helvetica', 'B', 9);
        PDF::Text(151, 195, "Cashier's  Sign  ");

        PDF::SetFont('helvetica', 'B', 9);
        PDF::Text(192, 195, "Depositor's  Sign ");

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(151, 200, '' . "By  " . $userinfo->emp_name);
        //
        //    PDF::SetFont('helvetica','R', 9);
        ////        PDF::Text(83, 176,''. "By  ".$userinfo->emp_name);
        //    PDF::SetFont('helvetica','R', 9);
        //    PDF::Text(151, 187, "For Bank related query/issue contact:");
        //    PDF::SetFont('helvetica','R', 9);
        //    PDF::Text(151, 190, "Aqeel Khan (Cash Management UBL))");
        //    PDF::SetFont('helvetica','R', 9);
        //    PDF::Text(151, 193, "Email: aqeel.khan@ubl.compk");

        $style7 = array('width' => 0.1, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
        //    PDF::line(230,0,64,1000,$style7);
        // ***************************************************************
        // ***************************************************************
        PDF::SetFont('helvetica', 'B', 8);
        PDF::Text(272, 2, "Student Copy");
        //        PDF::SetFont('helvetica','R', 9);

        //        PDF::Text(2, 3, "Emp No: HU/EP/".$clg_std_fee[0]->std_id);
        //        PDF::Text(2, 8, "Date: ".date('d-M-y'));



        $logo = public_path("/assets/images/payslip-logo.jpg");


        PDF::Image($logo, 226, 0, 29, 28, 'JPG', '', 'T', false, 0, '', false, false, 0, false, false, false);

        // get the current page break margin
        $bMargin = PDF::getBreakMargin();

        $auto_page_break = PDF::getAutoPageBreak();

        PDF::SetAutoPageBreak(false, 0);

        // $img_file = public_path("/assets/images/logo-hu-20.jpg");
        //PDF::Image($img_file, 25, 70, 150, 150, 'PNG', '', 'T', false, 300, '', false, false, 0);
        // PDF::Image($img_file, 18, 90, 170, 170, '', '', 'T', false, 0, '', false, false, 0, false, false, false);

        PDF::SetAutoPageBreak($auto_page_break, $bMargin);

        PDF::setPageMark();

        //PDF::Rect(0, 0, PDF::getPageWidth(),    PDF::getPageHeight(), 'DF', "",  array(220, 220, 200));
        //        PDF::Rect(0, 28, PDF::getPageWidth(),   49, 'DF', "",  array(209, 226, 216));


        PDF::SetFont('helvetica', 'B', 8);
        //        PDF::Text(239, 7, "HAMDARD  UNIVERSITY");
        //
        // PDF::setCellHeightRatio(0.1);
        PDF::SetFont('helvetica', '', 8);
        //        PDF::Text(240, 10, "IN PURSUIT OF EXCELLENCE");

        PDF::SetFont('helvetica', 'R', 9);
        //        PDF::Text(232, 18, "Acc title :  ");
        PDF::Text(226, 24, "Acc# : ");
        PDF::Text(226, 33, "PV No : ");
        //        $style7 = array('width' => 0.2, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(229,229,229));
        //        PDF::line(0,28,210,28,$style7);

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(241, 43, "Issued Date : " . date('Y-m-d', time()));
        //    PDF::Text(18, 40, "Due Date : ");
        PDF::Text(241, 48, "Due Date     : " . date('Y-m-d', $date));

        PDF::SetFont('helvetica', 'B', 9);
        //        PDF::Text(245, 18, 'Handard University Karachi');
        PDF::Text(241, 24, '' . $acc_no);
        PDF::Text(241, 28, '' . $acc_title);
        //    PDF::Text(238, 40, "Due Date : ");
        PDF::Text(241, 33, '' . $vv_nno);
        PDF::SetFont('helvetica', 'R', 9);
        //    PDF::Text(232, 52, "Payment Method : ");

        //        *****************Payment Method*******************************************
        PDF::SetFont('helvetica', 'R', 6);
        PDF::Text(226, 56, "Payment  ");
        PDF::Text(241, 56, '' . $payment[0]->payment_method);
        PDF::Text(226, 61, "Method: ");
        if ($payment[0]->instrument_no != null) {
            PDF::Text(247, 61, "Instrument No: ");
            PDF::Text(268, 61, '' . $payment[0]->instrument_no);
            PDF::Text(247, 66, "Instrument Bank: ");
            PDF::Text(272, 66, '' . $payment[0]->instrument_bank);
        }
        if ($payment[0]->general_remarks != null) {
            PDF::Text(226, 75, "General");
            PDF::Text(226, 80, "Remarks:  ");
            PDF::Text(241, 75, '' . $payment[0]->general_remarks);
        }
        //        *************************************************
        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(226, 90, "Batch : ");
        PDF::Text(226, 96, "Std-ID  : ");
        PDF::Text(226, 101, "Name  : ");

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(245, 90, '' . $student_in[0]->class_code);
        PDF::Text(245, 96, '' . $bankvoucher->student_id);
        PDF::Text(245, 101, '' . $student_name[0]->student_name);

        $designation = '';
        $designationN = '';

        $designation = '<table border="1" cellpadding="3">

    <tr style="font-size: 12px;background-color: #ECEFF1;">
    <td style="border: 1px solid black;width:205px;" ><strong>Description</strong></td>
    <td style="border: 1px solid black;width:52px;" ><strong>Amount</strong></td>

    </tr>';

        $i = 0;
        $test4 = 0;
        foreach ($genrate_voucher as $od) {
            $detail_account_id = DB::select("select * from detail_chart_of_accounts where detail_account_id='" . $od->detail_account_id . "'");

            foreach ($detail_account_id as $ot) {
                $test4 += $od->balance;
                $designation .= '<tr style="font-size: 10px;">
                            <td>' . $ot->detail_account_title . '</td>
                            <td>' . $od->balance . '</td>

                        </tr>';;
                $i++;
            }
        }
        //        dd($clg_std_fees[0]->balance);
        $designation .= "<tr><th style='font-weight:bold;font-size:8px' colspan='8' align='center'><b>Total Amount</b></th>
<th style='font-weight:bold;font-size:8px' colspan='8' align='center'><b>$test4</b></th></tr>";
        //        $designation .= "<tr><th style='font-weight:bold;font-size:12px' colspan='8' align='center' border='none'>Total Amount</th>
        //<th style='font-weight:bold;font-size:12px' colspan='8' align='center'>$test</th></tr>";
        //        $designation .= "<tr><th style='font-weight:bold;font-size:12px' colspan='8' align='center'>Remaning Amount</th>
        //<th style='font-weight:bold;font-size:12px' colspan='8' align='center'> ".$clg_std_fees[0]->balance." </th></tr>";
        $designation .= '<tr >
<th style="font-weight:bold;font-size:9px;border-left: 1px solid black;border-bottom: 1px solid black;width: 100px;" align="center " > <b>Amount In Words</b> </th><th style="font-weight:bold;font-size:9px;border-right: 1px solid black;border-bottom: 1px solid black;width: 157px;" align="right">' . $amountInWords . '</th></tr>';
        $designation .= '</table>';
        PDF::writeHTMLCell(75, 75, 225, 105, $designation, 0, 0, 0, true, '', true);
        //        PDF::SetFont('helvetica','R', 9);
        //        PDF::Text(232, 97, "Total Amount  ");
        //        PDF::SetFont('helvetica','R', 9);
        //        PDF::Text(270, 97, ''.$test);

        PDF::SetFont('helvetica', 'R', 9);
        //        PDF::Text(4, 56, "Payment  ");
        //        PDF::Text(232, 148, ''.$amountInWords);
        $style28 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
        PDF::line(226, 194, 255, 194, $style28);
        $style16 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
        PDF::line(264, 194, 295, 194, $style16);

        PDF::SetFont('helvetica', 'B', 9);
        PDF::Text(226, 195, "Cashier's  Sign  ");

        PDF::SetFont('helvetica', 'B', 9);
        PDF::Text(264, 195, "Depositor's  Sign ");

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(226, 200, '' . "By  " . $userinfo->emp_name);


        //        PDF::SetFont('helvetica','R', 9);
        //        PDF::Text(83, 176,''. "By  ".$userinfo->emp_name);
        //    PDF::SetFont('helvetica','R', 9);
        //    PDF::Text(226, 187, "For Bank related query/issue contact:");
        //    PDF::SetFont('helvetica','R', 9);
        //    PDF::Text(226, 190, "Aqeel Khan (Cash Management UBL))");
        //    PDF::SetFont('helvetica','R', 9);
        //    PDF::Text(226, 193, "Email: aqeel.khan@ubl.compk");
        //
        $style7 = array('width' => 0.2, 'cap' => 'round', 'dash' => '2,2,2,2', 'phase' => 0, 'color' => array(0, 0, 0));
        //        PDF::line(80,0,200,15000,$style7);
        PDF::line(225, 0, 242, 15000, $style7);
        // ***************************************************************
        PDF::Output(' Student Fee Voucher.pdf', 'I');
    }

    public function addFeePackage(Request $request)
    {
        //        dd($request);
        foreach ($request['student_detail'] as $key => $value) {
            //             dd($value['transaction_date']);
            $s_dob = Carbon::parse($value['transaction_date'])->format('Y-M-d');
            //dd($s_dob);
            $today_date = Carbon::now()->format('y-M-d');

            $f_id = $value['detail_account_id'];
            $detail_account_id = intval($f_id);
            $d_id = $value['installment_no'];
            $dr = intval($d_id);
            $cr = $value['amount'];
            $cr1 = intval($cr);
            $semester = $value['semester'];
            $semester1 = intval($semester);
            $TESTSTS = StudentSemesterFee::create([
                'student_id' => $request->student_id,
                'month' => $s_dob,
                'semester_id' => $semester1,
                'detail_account_id' => $detail_account_id,
                'installment_no' => $dr,
                'amount' => $cr1,
                //            'entry_user' => $value['entry_user'],
                'entry_date' => $today_date,
            ]);
        }

        //dd($TESTSTS);
        return redirect()->back()->with('success', 'Added Fee Package Successfuly');
    }
    public function addExtraFeePackage(Request $request)
    {
        //        dd($request);
        //    $emop_id=$userinfo->emp_id;
        //    $empp_id=intval($emop_id);
        $f_id = $request->detail_account_id;
        $detail_account_id = intval($f_id);
        $d_id = $request->dr;
        $dr = intval($d_id);
        $cr = $request->cr;
        $cr1 = intval($cr);
        $semester = $request->semester;
        $semester1 = intval($semester);
        $today_date = Carbon::now()->format('y-M-d');
        $entry_date = date('Y-m-d', strtotime($request->transaction_date));
        //        dd($entry_date);
        //        $TESTSTS  = DB::insert('INSERT INTO student_extra_hostel_fee (student_id, transaction_date, semester_id, detail_account_id, narration, dr, cr, entry_user,entry_date)
        //                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)',
        //            [
        //                $request->student_id,
        //                $request->transaction_date,
        //                $semester1,
        //                $detail_account_id,
        //                $request->narration,
        //                $dr,
        //                $cr1,
        //                $request->entry_user,
        //                $today_date
        //
        //            ]);
        //        dd($TESTSTS);
        //        dd($cr1);
        //            dd($today_date);
        foreach ($request['student_detail'] as $key => $value) {
            //             dd($value['transaction_date']);
            $s_dob = Carbon::parse($value['transaction_date'])->format('Y-M-d');
            //dd($s_dob);
            $f_id = $value['detail_account_id'];
            $detail_account_id = intval($f_id);
            $d_id = $value['dr'];
            $dr = intval($d_id);
            $cr = $value['cr'];
            $cr1 = intval($cr);
            $semester = $value['semester'];
            $semester1 = intval($semester);
            $TESTSTS = StudentExtraFee::create([
                'student_id' => $request->student_id,
                'transaction_date' => $s_dob,
                'semester_id' => $semester1,
                'detail_account_id' => $detail_account_id,
                'narration' => $value['narration'],
                'dr' => $dr,
                'cr' => $cr1,
                'entry_user' => $value['entry_user'],
                'entry_date' => $today_date,
            ]);

            //            $TESTSTS= DB::table('student_extra_fee')->insert([
            //                'student_id' => $request->student_id,
            //                'transaction_date' => $s_dob,
            //                'semester_id' => $semester1,
            //                'detail_account_id' => $detail_account_id,
            //                'narration' => $value['narration'],
            //                'dr' => $dr,
            //                'cr' => $cr1,
            //                'entry_user' => $value['entry_user'],
            //                'entry_date' => $today_date,
            //            ]);

        }

        //dd($TESTSTS);
        return redirect()->back()->with('success', 'Added Extra  Fee Package Successfuly');
    }

    //***************************Transport Voucher**********************************************
    public function issuing_transport_vouchers(Request $request)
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

        $semester = DB::select("
    SELECT
        (SELECT semester_name
         FROM semesters
         WHERE semester_id = a.semester_id
        ) AS semester,

        GROUP_CONCAT(b.prerequisite_course_id SEPARATOR ',') AS PreReq

    FROM class_code_semester_courses AS a
    LEFT JOIN course_prerequisite AS b
        ON a.course_id = b.course_id

    WHERE a.class_code_id = (
        SELECT class_code_id
        FROM students_enrollment
        WHERE student_id = ?
    )

    GROUP BY a.semester_id
", [$student_id]);

        $semester = fetchLowercaseResults($semester);

        //            dd($semester->semester);
        $emp_id = $request->session()->get('userinfo');
        if (isset($request->generate_voucher_btn)) {
            $generate_voucher_btn = false;
        } else {
            $generate_voucher_btn = true;
        }

        if (isset($request->voucher_no)) {
            $voucher_no = $request->voucher_no;
        } else {
            $voucher_no = null;
        }

        if (isset($request->voucher_generated)) {
            $voucher_generated = true;
        } else {
            $voucher_generated = false;
        }
        $std_semester_list = DB::select("select semester_name,semester_id from semesters where semester_id in (select semester_id from student_semester_fee where student_id='$student_id') order by semester_id");

        $std_semester_list = fetchLowercaseResults($std_semester_list);

        return view('student_center.vouchers.issuing_transport_vouchers')
            ->with([
                'student_id' => $student_id,
                'data' => $data,
                'show_all_view' => $show_all_view,
                'search_message' => $search_message,
                'detail_account_id' => $detail_account_id,
                'emp_id' => $emp_id,
                'semester' => $semester,
                'generate_voucher_btn' => $generate_voucher_btn,
                'voucher_no' => $voucher_no,
                'voucher_generated' => $voucher_generated,
                'student_id' => $student_id,
                'std_semester_list' => $std_semester_list
            ]);
    }
    public function issueAllStdTransport(Request $request)
    {
        //        dd($request->student_id);
        $student_id = $request->student_id;
        $userprofile = $request->session()->get('userinfo');
        // Generate New Voucher Now  START
        $some_head_has_balance = DB::select("select nvl(sum(dr),0)-nvl(sum(cr),0) as v_balance from student_transport_ledger where student_id='" . $student_id . "'");

        $some_head_has_balance = fetchLowercaseResults($some_head_has_balance);

        // -------Generate the voucher now
        if ($some_head_has_balance[0]->v_balance > 0) {
            $detailAccountId = 321;

            // Step 1: Write the query
            $query = DB::table(DB::raw('
            (
                WITH balance_data AS (
                    SELECT
                        student_id,
                        detail_account_id,
                        NVL(SUM(dr), 0) - NVL(SUM(cr), 0) AS balance
                    FROM student_transport_ledger
                    WHERE student_id = ?
                      AND detail_account_id IS NOT NULL
                      AND detail_account_id != ?
                    GROUP BY student_id, detail_account_id
                ),
                positive_balances AS (
                    SELECT
                        student_id,
                        SUM(balance) AS total_positive_balance
                    FROM balance_data
                    WHERE balance > 0
                    GROUP BY student_id
                ),
                negative_balances AS (
                    SELECT
                        student_id,
                        SUM(ABS(balance)) AS total_negative_balance
                    FROM balance_data
                    WHERE balance < 0
                    GROUP BY student_id
                ),
                adjusted_balances AS (
                    SELECT
                        p.student_id,
                        p.total_positive_balance - COALESCE(n.total_negative_balance, 0) AS adjusted_balance
                    FROM positive_balances p
                    LEFT JOIN negative_balances n
                        ON p.student_id = n.student_id
                ),
                account_balances AS (
                    SELECT
                        student_id,
                        detail_account_id,
                        balance
                    FROM balance_data
                    WHERE balance > 0
                )
                SELECT
                    a.student_id,
                    a.detail_account_id,
                    a.balance,
                    ab.adjusted_balance,
                    ROUND(
                        (a.balance /
                            (SELECT SUM(balance)
                             FROM account_balances
                             WHERE student_id = a.student_id)
                        ) * ab.adjusted_balance
                    ) AS distributed_balance
                FROM account_balances a
                JOIN adjusted_balances ab
                    ON a.student_id = ab.student_id
            ) subquery
            '))
                ->addBinding([$student_id, $detailAccountId], 'select');

            // Step 2: Execute the query
            $transport_balance_detail_acc_id_get = $query->get();

            $transport_balance_detail_acc_id_get = fetchLowercaseResults($transport_balance_detail_acc_id_get);
        }
        $generate_voucher_no_first = DB::select("
    SELECT DATE_FORMAT(CURDATE(), '%y') AS v_year
");

        $generate_voucher_no_first = fetchLowercaseResults($generate_voucher_no_first);


        if ($generate_voucher_no_first[0]->v_year == 15) {
        }

        $student_info = DB::table('students_enrollment_report')->where('student_id', $student_id)->first();

        $student_info = fetchLowercaseResults($student_info);

        $get_bank_id = DB::select("select min(detail_account_id) as v_bank_id

        from detail_chart_of_accounts

        where detail_account_id in (select bank_id from student_vouchers_banks where project_id='" . $student_info->project_id . "' and student_portal_status='Yes')");
        $get_bank_id = fetchLowercaseResults($get_bank_id);

        //  dd($get_bank_id[0]->v_bank_id);



        // -----generate unique voucher no

        // NEW Code Start

        // NEW Code End

        // OLD CODE START

        DB::table('voucher_sequence')->insert([
            'year' => date('y')
        ]);

        // Fetch last inserted ID
        $v_c_no = DB::getPdo()->lastInsertId();

        // Final voucher number (ID + year)
        $v_voucher_no = $v_c_no . date('y');

        // dd($v_voucher_no);

        // OLD CODE END



        // ------if some head has balane and overall balance is null then dont generate voucher

        $some_head_has_balance = DB::select("select nvl(sum(dr),0)-nvl(sum(cr),0) as v_balance from student_transport_ledger where student_id='" . $student_id . "'");

        $some_head_has_balance = fetchLowercaseResults($some_head_has_balance);

        // -------Generate the voucher now
        if ($some_head_has_balance[0]->v_balance > 0) {
            foreach ($transport_balance_detail_acc_id_get as $key => $value) {
                $sno = ++$key;
                DB::table('student_bank_voucher_detail')->insert([

                    'student_id' =>  $student_id,

                    'project_id' =>  $student_info->project_id,

                    'class_code_id' =>  $student_info->class_code_id,

                    'voucher_no' =>  $v_voucher_no,

                    'bank_id' =>  $get_bank_id[0]->v_bank_id,

                    'entry_date' =>  date('Y-m-d'),

                    'issue_Date' =>  date('Y-m-d'),

                    'due_date' => (date('d') <= 15) ? date('Y-m-15') : date('Y-m-d', strtotime('+7 days')),

                    'sno' =>  $sno,

                    'detail_account_id' =>  $value->detail_account_id,

                    'amount' =>  $value->distributed_balance,

                    'entry_user' =>  $userprofile->emp_id,

                    'status' =>  'Pending',

                    'ledger_type' =>  'Transport Related',

                    'payment_method' =>  'Voucher'

                ]);
            }
        }




        // NEW
        // Check if no balance is available
        $balance = DB::table('student_transport_ledger')
            ->where('student_id', $student_id)
            ->selectRaw('NVL(SUM(dr), 0) - NVL(SUM(cr), 0) AS balance')
            ->value('balance');

        $balance = fetchLowercaseResults($balance);

        // dd($balance);
        $sno = 0;
        if ($balance <= 0) {
            $sno += 1;
            DB::table('student_bank_voucher_detail')->insert([

                'student_id' =>  $student_id,

                'project_id' =>  $student_info->project_id,

                'class_code_id' =>  $student_info->class_code_id,

                'voucher_no' =>  $v_voucher_no,

                'bank_id' =>  $get_bank_id[0]->v_bank_id,

                'entry_date' =>  date('Y-m-d'),

                'issue_Date' =>  date('Y-m-d'),

                'due_date' => (date('d') <= 15) ? date('Y-m-15') : date('Y-m-d', strtotime('+7 days')),

                'sno' =>  $sno,

                'detail_account_id' =>  2609,

                'amount' =>  0,

                'entry_user' =>  $userprofile->emp_id,

                'status' =>  'Pending',

                'ledger_type' =>  'Transport Related',

                'payment_method' =>  'Voucher'

            ]);

            $sno += 1;
            DB::table('student_bank_voucher_detail')->insert([

                'student_id' =>  $student_id,

                'project_id' =>  $student_info->project_id,

                'class_code_id' =>  $student_info->class_code_id,

                'voucher_no' =>  $v_voucher_no,

                'bank_id' =>  $get_bank_id[0]->v_bank_id,

                'entry_date' =>  date('Y-m-d'),

                'issue_Date' =>  date('Y-m-d'),

                'due_date' => (date('d') <= 15) ? date('Y-m-15') : date('Y-m-d', strtotime('+7 days')),

                'sno' =>  $sno,

                'detail_account_id' =>  398,

                'amount' =>  0,

                'entry_user' => $userprofile->emp_id,

                'status' =>  'Pending',

                'ledger_type' =>  'Transport Related',

                'payment_method' =>  'Voucher'

            ]);
        }
        // NEW

        // $response = $this->taxDuringVoucher($v_voucher_no, $student_id);
        $voucher_no = $v_voucher_no;

        //    dd($std_balances);
        return redirect('/studentcenter/vouchers/issuing-transport-vouchers?search_student=' . $student_id . '&submitbtn=submitbtn&generate_voucher_btn=false&voucher_no=' . $voucher_no . '');
    }
    public function extraTransportPackageFee(Request $request)
    {
        //        $data="";
        //        dd($request);
        //        DB::insert(DB::raw('
        //    INSERT INTO student_extra_transport_fee
        //    (student_id, transaction_date, semester_id, detail_account_id, narration, dr, cr, entry_user)
        //    VALUES (?, SYSDATE(), ?, NULL, NULL, NULL, NULL, ?)
        //'), [$v_student_id, $v_sem_id, $app_user]);
        foreach ($request['student_detail'] as $key => $value) {
            //             dd($value['entry_user']);
            $s_dob = Carbon::parse($value['transaction_date'])->format('Y-M-d');
            //dd($s_dob);
            $today_date = Carbon::now()->format('y-M-d');

            $f_id = $value['detail_account_id'];
            $detail_account_id = intval($f_id);
            //            $d_id=$value['installment_no'];
            //            $dr=intval($d_id);
            $cr = $value['cr'];
            $cr1 = intval($cr);
            $dr = $value['dr'];
            $dr1 = intval($dr);
            $semester = $value['semester'];
            $semester1 = intval($semester);
            $narration = $value['narration'];
            //dd($narration);
            $emp = DB::select("select emp_id from employees where emp_name='" . $value['entry_user'] . "'");
            //dd($emp[0]->emp_id);


            $TESTSTS  = DB::insert(
                'INSERT INTO student_extra_transport_fee (student_id, transaction_date, semester_id, detail_account_id, narration, dr, cr, entry_user,entry_date)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)',
                [
                    $request->student_id,
                    $s_dob,
                    $semester1,
                    $detail_account_id,
                    $narration,
                    $dr1,
                    $cr1,
                    $emp[0]->emp_id,
                    $today_date

                ]
            );
        }

        //dd($TESTSTS);
        //        $today_date=Carbon::now()->format('y-M-d');

        //        dd($TESTSTS);
        //        $TESTSTS = StudentTransportFee::create([
        //            'student_id' => $request->student_id,
        //            'month' => $month,
        //            'for_month' => $s_dob,
        //            'semester_id' => $semester1,
        //            'detail_account_id' => $detail_account_id,
        ////                'installment_no' => $dr,
        //            'amount' => $cr1,
        ////            'entry_user' => $value['entry_user'],
        //            'entry_date' => $today_date,
        //        ]);
        return redirect()->back()->with('success', 'Added Extra Transport Fee Package');
    }
    public function extraTransportPackage(Request $request)
    {
        //        dd($request);
        foreach ($request['student_detail'] as $key => $value) {
            //             dd($value['transaction_date']);
            $s_dob = Carbon::parse($value['for_month'])->format('Y-M-d');
            //dd($s_dob);
            $month = Carbon::parse($value['month'])->format('Y-M-d');
            $today_date = Carbon::now()->format('y-M-d');

            $f_id = $value['detail_account_id'];
            $detail_account_id = intval($f_id);
            //            $d_id=$value['installment_no'];
            //            $dr=intval($d_id);
            $cr = $value['amount'];
            $cr1 = intval($cr);
            $semester = $value['semester'];
            $semester1 = intval($semester);
            $TESTSTS = StudentTransportFee::create([
                'student_id' => $request->student_id,
                'month' => $month,
                'for_month' => $s_dob,
                'semester_id' => $semester1,
                'detail_account_id' => $detail_account_id,
                //                'installment_no' => $dr,
                'amount' => $cr1,
                //            'entry_user' => $value['entry_user'],
                'entry_date' => $today_date,
            ]);
        }

        return redirect()->back()->with('success', 'Added Extra Transport Fee Package');
    }
    public function issuing_student_transport_voucher_apply_changes(Request $request)
    {
        // dd($request->student_id);
        $student_id = $request->student_id;
        $voucherNo = $request->voucher_no;

        DB::transaction(function () use ($request, $student_id, $voucherNo) {
            // Update general voucher details
            DB::table('student_bank_voucher_detail')
                ->where('student_id', $student_id)
                ->where('voucher_no', $voucherNo)
                ->update([
                    'bank_id' => $request->input('bank_id'),
                    'payment_method' => $request->input('payment_method'),
                    'issue_date' => $request->input('issued_date'),
                    'due_date' => $request->input('due_date'),
                    'general_remarks' => $request->input('general_remarks'),
                ]);

            // Update per-account details
            foreach ($request->detail_account_id as $key => $value) {
                DB::table('student_bank_voucher_detail')
                    ->where('student_id', $student_id)
                    ->where('voucher_no', $voucherNo)
                    ->where('detail_account_id', $value)
                    ->update([
                        'amount' => $request->balances[$key],
                    ]);
            }

            // Delete rows with null or zero amounts
            DB::table('student_bank_voucher_detail')
                ->where('student_id', $student_id)
                ->where('voucher_no', $voucherNo)
                ->where(function ($query) {
                    $query->whereNull('amount')->orWhere('amount', 0);
                })
                ->delete();
        });

        $response = $this->taxDuringVoucher($voucherNo, $student_id);
        // dd($data1,$data2);
        //        return redirect('/studentcenter/vouchers/issuing-fee-vouchers?_token=zbfMOTCNgwdkLOLaaBNSiaVt1uVO6WkahxqEwODS&search_student='.$studentId.'&submitbtn=submitbtn&generate_voucher_btn=false&voucher_no='.$voucherNo.'&voucher_generated=true');
        return redirect('/studentcenter/vouchers/issuing-transport-vouchers?search_student=' . $student_id . '&submitbtn=submitbtn&generate_voucher_btn=false&voucher_no=' . $voucherNo . '&voucher_generated=true');
    }
    //************************Generate Hostel Voucher****************************************************
    public function issuing_hostel_vouchers(Request $request)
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

        $semester = DB::select("
    SELECT
        (SELECT semester_name
         FROM semesters
         WHERE semester_id = a.semester_id
        ) AS semester,

        GROUP_CONCAT(b.prerequisite_course_id SEPARATOR ',') AS PreReq

    FROM class_code_semester_courses AS a
    LEFT JOIN course_prerequisite AS b
        ON a.course_id = b.course_id

    WHERE a.class_code_id = (
        SELECT class_code_id
        FROM students_enrollment
        WHERE student_id = ?
    )

    GROUP BY a.semester_id
", [$student_id]);

        $semester = fetchLowercaseResults($semester);

        //            dd($semester->semester);
        $emp_id = $request->session()->get('userinfo');
        if (isset($request->generate_voucher_btn)) {
            $generate_voucher_btn = false;
        } else {
            $generate_voucher_btn = true;
        }

        if (isset($request->voucher_no)) {
            $voucher_no = $request->voucher_no;
        } else {
            $voucher_no = null;
        }

        if (isset($request->voucher_generated)) {
            $voucher_generated = true;
        } else {
            $voucher_generated = false;
        }
        $extra_fee_package = DB::select(" select
            student_id,transaction_Date,semester_id,
            (select semester_name from semesters
             where semester_id=a.semester_id) semester,
            detail_account_id,narration,dr,cr,entry_user
            from STUDENT_EXTRA_HOSTEL_FEE a
            where  student_id='" . $student_id . "'
            order by transaction_Date desc");

        $extra_fee_package = fetchLowercaseResults($extra_fee_package);

        //        dd($extra_fee_package);
        $fee_package = DB::select("select TRANSACTION_ID,SEMESTER_ID,INSTALLMENT_NO,
            MONTH,FOR_MONTH,detail_account_id,Amount
            from STUDENT_HOSTEL_FEE a
            where  student_id='" . $student_id . "'");
        $fee_package = fetchLowercaseResults($fee_package);

        //            dd($fee_package);
        return view('student_center.vouchers.issuing_hostel_vouchers')
            ->with([
                'student_id' => $student_id,
                'data' => $data,
                'show_all_view' => $show_all_view,
                'search_message' => $search_message,
                'detail_account_id' => $detail_account_id,
                'emp_id' => $emp_id,
                'semester' => $semester,
                'extra_fee_package' => $extra_fee_package,
                'fee_package' => $fee_package,
                'generate_voucher_btn' => $generate_voucher_btn,
                'voucher_no' => $voucher_no,
                'voucher_generated' => $voucher_generated
            ]);
    }
    public function issueAllStdHostel(Request $request)
    {
        $student_id = $request->student_id;
        // Generate New Voucher Now  START
        $get_emp_id = session()->get('userinfo');
        $emp_id = $get_emp_id->emp_id;

        $some_head_has_balance = DB::select("select nvl(sum(dr),0)-nvl(sum(cr),0) as v_balance from student_hostel_ledger where student_id='" . $student_id . "'");

        $some_head_has_balance = fetchLowercaseResults($some_head_has_balance);

        // -------Generate the voucher now
        if ($some_head_has_balance[0]->v_balance > 0) {
            $detailAccountId = 321;

            // Step 1: Write the query
            $query = DB::table(DB::raw('
            (
                WITH balance_data AS (
                    SELECT
                        student_id,
                        detail_account_id,
                        NVL(SUM(dr), 0) - NVL(SUM(cr), 0) AS balance
                    FROM student_hostel_ledger
                    WHERE student_id = ?
                      AND detail_account_id IS NOT NULL
                      AND detail_account_id != ?
                    GROUP BY student_id, detail_account_id
                ),
                positive_balances AS (
                    SELECT
                        student_id,
                        SUM(balance) AS total_positive_balance
                    FROM balance_data
                    WHERE balance > 0
                    GROUP BY student_id
                ),
                negative_balances AS (
                    SELECT
                        student_id,
                        SUM(ABS(balance)) AS total_negative_balance
                    FROM balance_data
                    WHERE balance < 0
                    GROUP BY student_id
                ),
                adjusted_balances AS (
                    SELECT
                        p.student_id,
                        p.total_positive_balance - COALESCE(n.total_negative_balance, 0) AS adjusted_balance
                    FROM positive_balances p
                    LEFT JOIN negative_balances n
                        ON p.student_id = n.student_id
                ),
                account_balances AS (
                    SELECT
                        student_id,
                        detail_account_id,
                        balance
                    FROM balance_data
                    WHERE balance > 0
                )
                SELECT
                    a.student_id,
                    a.detail_account_id,
                    a.balance,
                    ab.adjusted_balance,
                    ROUND(
                        (a.balance /
                            (SELECT SUM(balance)
                             FROM account_balances
                             WHERE student_id = a.student_id)
                        ) * ab.adjusted_balance
                    ) AS distributed_balance
                FROM account_balances a
                JOIN adjusted_balances ab
                    ON a.student_id = ab.student_id
            ) subquery
            '))
                ->addBinding([$student_id, $detailAccountId], 'select');

            // Step 2: Execute the query
            $hostel_balance_detail_acc_id_get = $query->get();

            $hostel_balance_detail_acc_id_get = fetchLowercaseResults($hostel_balance_detail_acc_id_get);
        }
        // dd($hostel_balance_detail_acc_id_get);
        $generate_voucher_no_first = DB::select("
    SELECT DATE_FORMAT(CURDATE(), '%y') AS v_year
");


        $generate_voucher_no_first = fetchLowercaseResults($generate_voucher_no_first);

        if ($generate_voucher_no_first[0]->v_year == 15) {
        }

        $student_info = DB::table('students_enrollment_report')->where('student_id', $student_id)->first();
        $student_info = fetchLowercaseResults($student_info);

        $get_bank_id = DB::select("select min(detail_account_id) as v_bank_id

        from detail_chart_of_accounts

        where detail_account_id in (select bank_id from student_vouchers_banks where project_id='" . $student_info->project_id . "' and student_portal_status='Yes')");

        $get_bank_id = fetchLowercaseResults($get_bank_id);

        //  dd($get_bank_id[0]->v_bank_id);



        // -----generate unique voucher no

        // NEW Code Start

        // NEW Code End

        // OLD CODE START

        // Insert a row to generate next auto-increment ID
        DB::table('voucher_sequence')->insert([
            'year' => date('y')
        ]);

        // Fetch last inserted ID
        $v_c_no = DB::getPdo()->lastInsertId();

        // Final voucher number (ID + year)
        $v_voucher_no = $v_c_no . date('y');


        // dd($v_voucher_no);

        // OLD CODE END



        // ------if some head has balane and overall balance is null then dont generate voucher
        $dataabc = DB::table('account_general_settings')
            ->select('HOSTEL_ADMISSION_FEE_ID', 'HOSTEL_FEE_ID')
            ->first();

        $v_admission_fee_id = 574;
        $v_tuition_fee_id = 22;
        $some_head_has_balance = DB::select("select nvl(sum(dr),0)-nvl(sum(cr),0) as v_balance from student_hostel_ledger where student_id='" . $student_id . "'");
        // -------Generate the voucher now
        if ($some_head_has_balance[0]->v_balance > 0) {
            foreach ($hostel_balance_detail_acc_id_get as $key => $value) {
                $sno = ++$key;
                DB::table('student_bank_voucher_detail')->insert([

                    'student_id' =>  $student_id,

                    'project_id' =>  $student_info->project_id,

                    'class_code_id' =>  $student_info->class_code_id,

                    'voucher_no' =>  $v_voucher_no,

                    'bank_id' =>  $get_bank_id[0]->v_bank_id,

                    'entry_date' =>  date('Y-m-d'),

                    'issue_Date' =>  date('Y-m-d'),

                    'due_date' => (date('d') <= 15) ? date('Y-m-15') : date('Y-m-d', strtotime('+7 days')),

                    'sno' =>  $sno,

                    'detail_account_id' =>  $value->detail_account_id,

                    'amount' =>  $value->distributed_balance,

                    'entry_user' =>  $emp_id,

                    'status' =>  'Pending',

                    'ledger_type' =>  'Hostel Related',

                    'payment_method' =>  'Voucher'

                ]);
            }


            $sno += 1;
            DB::table('student_bank_voucher_detail')->insert([

                'student_id' =>  $student_id,

                'project_id' =>  $student_info->project_id,

                'class_code_id' =>  $student_info->class_code_id,

                'voucher_no' =>  $v_voucher_no,

                'bank_id' =>  $get_bank_id[0]->v_bank_id,

                'entry_date' =>  date('Y-m-d'),

                'issue_Date' =>  date('Y-m-d'),

                'due_date' => (date('d') <= 15) ? date('Y-m-15') : date('Y-m-d', strtotime('+7 days')),

                'sno' =>  $sno,

                'detail_account_id' =>  $v_admission_fee_id,

                'amount' =>  0,

                'entry_user' =>  $emp_id,

                'status' =>  'Pending',

                'ledger_type' =>  'Hostel Related',

                'payment_method' =>  'Voucher'

            ]);
        }

        // NEW
        // Check if no balance is available
        $balance = DB::table('student_hostel_ledger')
            ->where('student_id', $student_id)
            ->selectRaw('NVL(SUM(dr), 0) - NVL(SUM(cr), 0) AS balance')
            ->value('balance');
        $sno = 0;
        if ($balance <= 0) {
            $sno += 1;
            DB::table('student_bank_voucher_detail')->insert([

                'student_id' =>  $student_id,

                'project_id' =>  $student_info->project_id,

                'class_code_id' =>  $student_info->class_code_id,

                'voucher_no' =>  $v_voucher_no,

                'bank_id' =>  $get_bank_id[0]->v_bank_id,

                'entry_date' =>  date('Y-m-d'),

                'issue_Date' =>  date('Y-m-d'),

                'due_date' => (date('d') <= 15) ? date('Y-m-15') : date('Y-m-d', strtotime('+7 days')),

                'sno' =>  $sno,

                'detail_account_id' =>  $v_admission_fee_id,

                'amount' =>  0,

                'entry_user' =>  $emp_id,

                'status' =>  'Pending',

                'ledger_type' =>  'Hostel Related',

                'payment_method' =>  'Voucher'

            ]);

            $sno += 1;
            DB::table('student_bank_voucher_detail')->insert([

                'student_id' =>  $student_id,

                'project_id' =>  $student_info->project_id,

                'class_code_id' =>  $student_info->class_code_id,

                'voucher_no' =>  $v_voucher_no,

                'bank_id' =>  $get_bank_id[0]->v_bank_id,

                'entry_date' =>  date('Y-m-d'),

                'issue_Date' =>  date('Y-m-d'),

                'due_date' => (date('d') <= 15) ? date('Y-m-15') : date('Y-m-d', strtotime('+7 days')),

                'sno' =>  $sno,

                'detail_account_id' =>  $v_tuition_fee_id,

                'amount' =>  0,

                'entry_user' =>  $emp_id,

                'status' =>  'Pending',

                'ledger_type' =>  'Hostel Related',

                'payment_method' =>  'Voucher'

            ]);

            $sno += 1;
            DB::table('student_bank_voucher_detail')->insert([

                'student_id' =>  $student_id,

                'project_id' =>  $student_info->project_id,

                'class_code_id' =>  $student_info->class_code_id,

                'voucher_no' =>  $v_voucher_no,

                'bank_id' =>  $get_bank_id[0]->v_bank_id,

                'entry_date' =>  date('Y-m-d'),

                'issue_Date' =>  date('Y-m-d'),

                'due_date' => (date('d') <= 15) ? date('Y-m-15') : date('Y-m-d', strtotime('+7 days')),

                'sno' =>  $sno,

                'detail_account_id' =>  397,

                'amount' =>  0,

                'entry_user' =>  $emp_id,

                'status' =>  'Pending',

                'ledger_type' =>  'Hostel Related',

                'payment_method' =>  'Voucher'

            ]);
        }
        // NEW
        $voucher_no = $v_voucher_no;



        return redirect('/studentcenter/vouchers/issuing-hostel-vouchers?search_student=' . $student_id . '&submitbtn=submitbtn&generate_voucher_btn=false&voucher_no=' . $voucher_no . '');
    }


    public function addHostelExtraFeePackage(Request $request)
    {
        // dd($request->all());
        $validator = Validator::make($request->all(), [
            'std_id' => 'required|string|max:20',
            'transaction_date' => 'required|date',
            'semester' => 'required|numeric',
            'detail_account_id' => 'required|numeric',
            'entry_user' => 'required|string|max:30',
            'dr' => 'nullable|numeric',
            'cr' => 'nullable|numeric',
            'narration' => 'nullable|string|max:100',
        ], [
            'std_id.required' => 'Student ID is required.',
            'transaction_date.required' => 'Transaction date is required.',
            'semester.required' => 'Semester is required.',
            'detail_account_id.required' => 'Detail account is required.',
            'entry_user.required' => 'Entry user is required.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => $validator->errors()->first(),
            ], 422);
        }

        DB::beginTransaction();

        try {
            $today_date = Carbon::now()->format('Y-m-d');
            $transaction_date = Carbon::parse($request->transaction_date)->format('Y-m-d');

            DB::table('student_extra_hostel_fee')->insert([
                'student_id'        => $request->std_id,
                'semester_id'       => intval($request->semester),
                'transaction_date'  => $transaction_date,
                'detail_account_id' => intval($request->detail_account_id),
                'narration'         => $request->narration ?? null,
                'dr'                => $request->dr ? intval($request->dr) : 0,
                'cr'                => $request->cr ? intval($request->cr) : 0,
                'entry_date'        => $today_date,
                'entry_user'        => $request->entry_user,
                'update_date'       => null,
                'update_user'       => null,
                'transaction_id'    => null,
            ]);

            DB::commit();

            return response()->json([
                'status' => 'success',
                'message' => 'Extra hostel fee package added successfully.',
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();

            return response()->json([
                'status' => 'error',
                'message' => 'Failed to add hostel fee package: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function addHostelFeePackage(Request $request)
    {
        //        dd($request);
        foreach ($request['student_detail'] as $key => $value) {
            //             dd($value['transaction_date']);
            $s_dob = Carbon::parse($value['for_month'])->format('Y-M-d');
            //dd($s_dob);
            $month = Carbon::parse($value['month'])->format('Y-M-d');
            $today_date = Carbon::now()->format('y-M-d');

            $f_id = $value['detail_account_id'];
            $detail_account_id = intval($f_id);
            $d_id = $value['installment_no'];
            $dr = intval($d_id);
            $cr = $value['amount'];
            $cr1 = intval($cr);
            $semester = $value['semester'];
            $semester1 = intval($semester);
            $TESTSTS = StudentHostelFee::create([
                'student_id' => $request->student_id,
                'month' => $month,
                'for_month' => $s_dob,
                'semester_id' => $semester1,
                'detail_account_id' => $detail_account_id,
                'installment_no' => $dr,
                'amount' => $cr1,
                //            'entry_user' => $value['entry_user'],
                'entry_date' => $today_date,
            ]);
        }

        //dd($TESTSTS);
        return redirect()->back()->with('success', 'Added Hostel Fee Package Successfuly');
    }
    public function issuing_student_hostel_voucher_apply_changes(Request $request)
    {
        $student_id = $request->student_id;
        $voucherNo = $request->voucher_no;

        DB::transaction(function () use ($request, $student_id, $voucherNo) {
            // Update general voucher details
            DB::table('student_bank_voucher_detail')
                ->where('student_id', $student_id)
                ->where('voucher_no', $voucherNo)
                ->update([
                    'bank_id' => $request->input('bank_id'),
                    'payment_method' => $request->input('payment_method'),
                    'issue_date' => $request->input('issued_date'),
                    'due_date' => $request->input('due_date'),
                    'general_remarks' => $request->input('general_remarks'),
                ]);

            // Update per-account details
            foreach ($request->detail_account_id as $key => $value) {
                DB::table('student_bank_voucher_detail')
                    ->where('student_id', $student_id)
                    ->where('voucher_no', $voucherNo)
                    ->where('detail_account_id', $value)
                    ->update([
                        'amount' => $request->balances[$key],
                    ]);
            }

            // Delete rows with null or zero amounts
            DB::table('student_bank_voucher_detail')
                ->where('student_id', $student_id)
                ->where('voucher_no', $voucherNo)
                ->where(function ($query) {
                    $query->whereNull('amount')->orWhere('amount', 0);
                })
                ->delete();
        });

        $response = $this->taxDuringVoucher($voucherNo, $student_id);
        // dd($data1,$data2);
        //        return redirect('/studentcenter/vouchers/issuing-fee-vouchers?_token=zbfMOTCNgwdkLOLaaBNSiaVt1uVO6WkahxqEwODS&search_student='.$studentId.'&submitbtn=submitbtn&generate_voucher_btn=false&voucher_no='.$voucherNo.'&voucher_generated=true');
        return redirect('/studentcenter/vouchers/issuing-hostel-vouchers?search_student=' . $student_id . '&submitbtn=submitbtn&generate_voucher_btn=false&voucher_no=' . $voucherNo . '&voucher_generated=true');
    }

    //************************Generate Fee Voucher****************************************************

public function studentcenter_vouchers_show($id, $type)
{
    $id = decrypt($id);
    // --- Fetch University Name and Logo ---
    $university = DB::table('universities')->select('name', 'logo')->where('id', 1)->first();
    if (function_exists('fetchLowercaseResults')) {
        $university = fetchLowercaseResults($university);
    }
    $university_name = $university->name ?? 'University Name Missing';
    $logo = public_path($university->logo ?? '');
    // --- END FETCH ---

    $userinfo = session()->get('userinfo'); // Fetched once

    // 1. Determine the voucher title based on type (Logic moved to run once)
    if ($type == "Transport") {
        $type_short_name = "STUDENT TRANSPORT FEE VOCHER";
    } elseif ($type == "General") {
        $type_short_name = "STUDENT GENERAL FEE VOCHER";
    } elseif ($type == "Hostel") {
        $type_short_name = "STUDENT HOSTEL FEE VOCHER";
    } elseif ($type == "Fee") {
        $type_short_name = "STUDENT FEE VOCHER";
    } else {
        $type_short_name = " ";
    }

    // --- REVISED HORIZONTAL LAYOUT CONFIGURATION (A4 Portrait, Two Side-by-Side Vouchers) ---
    $A4_WIDTH = 210;
    $LEFT_MARGIN = 5;
    $RIGHT_MARGIN = 5;
    $GAP = 5;
    $VOUCHER_WIDTH = ($A4_WIDTH - $LEFT_MARGIN - $RIGHT_MARGIN - $GAP) / 2;

    $BOX_START_X_LEFT = $LEFT_MARGIN;
    $BOX_START_X_RIGHT = $LEFT_MARGIN + $VOUCHER_WIDTH + $GAP;
    $BOX_WIDTH = $VOUCHER_WIDTH;
    $BOX_HEIGHT = 136;
    $BOX_START_Y = 10;

    $CONTENT_MARGIN = 1.5;
    $CONTENT_WIDTH = $BOX_WIDTH - (2 * $CONTENT_MARGIN);

    $LOGO_W = 20;
    $LOGO_H = 16;

    $columns = [];
    $titles = ['BANK COPY', 'STUDENT COPY'];
    $x_starts = [$BOX_START_X_LEFT, $BOX_START_X_RIGHT];

    foreach ($titles as $index => $title) {
        $box_x = $x_starts[$index];
        $col_config = ['title' => $title];

        $col_config['box_x'] = $box_x;
        $col_config['box_y'] = $BOX_START_Y;
        $col_config['box_w'] = $BOX_WIDTH;
        $col_config['box_h'] = $BOX_HEIGHT;

        $col_config['content_x'] = $box_x + $CONTENT_MARGIN;
        $col_config['content_w'] = $CONTENT_WIDTH;

        $col_config['logo_x'] = $col_config['content_x'];
        $col_config['logo_w'] = $LOGO_W;
        $col_config['logo_h'] = $LOGO_H;

        $col_config['uni_text_x'] = $col_config['logo_x'] + $LOGO_W + 1;
        $col_config['uni_text_w'] = $CONTENT_WIDTH - $LOGO_W - 1;

        $columns[] = $col_config;
    }

    $VERTICAL_SEP_X = $LEFT_MARGIN + $VOUCHER_WIDTH + ($GAP / 2);
    // --- END OF REVISED LAYOUT CONFIGURATION ---

    $desc_width = '70%';
    $amount_width = '30%';
    $default_font_size = 8.5;
    $line_spacing = 4;

    // --- COLOR PALETTE ---
    $COLOR_PRIMARY = array(39, 55, 71);
    $COLOR_ACCENT = array(0, 150, 255);
    $COLOR_LIGHT_BG = array(245, 248, 250);
    $COLOR_DARK_TEXT = array(34, 49, 63);

    $border_style_dark = array('width' => 0.2, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => $COLOR_DARK_TEXT);
    $border_style_light = array('width' => 0.1, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => $COLOR_DARK_TEXT);

    // -----------------------------------------------------------------------------------------------------------------------
    // START OF SINGLE VOUCHER DATA PROCESSING (No need for outer loop)
    // -----------------------------------------------------------------------------------------------------------------------

    // --- Data Fetching (Uses the function parameter $id) ---
    \Illuminate\Support\Facades\Config::set('tcpdf.page_orientation', 'P');
    $main_payment_raw = DB::table('student_bank_voucher_detail')->where('voucher_no', $id)->first();
    $main_payment = fetchLowercaseResults($main_payment_raw);
    $student_id = $main_payment->student_id ?? null;
    $student_in = DB::select("select * from students_enrollment_report where student_id = '" . $student_id . "'");
    $student_data = fetchLowercaseResults($student_in);
    $student = $student_data[0] ?? (object)[];
    $acc_no = "";
    $branch_name = "";
    if (isset($main_payment->bank_id)) {
        $bank_info = DB::table('detail_chart_of_accounts')->where('detail_account_id', $main_payment->bank_id)->first();
        $bank_info = fetchLowercaseResults($bank_info);
        if ($bank_info) {
            $acc_no = $bank_info->account_no ?? "";
            $branch_name = $bank_info->branch_name ?? "";
        }
    }
    $voucher_detail_get = DB::table('student_bank_voucher_detail')->where('voucher_no', $id)->get();
    $voucher_detail_get = fetchLowercaseResults($voucher_detail_get);
    $detailAccountIds = $voucher_detail_get->pluck('detail_account_id')->filter()->toArray();
    $accountTitles = [];
    if (!empty($detailAccountIds)) {
        $accounts = DB::table('detail_chart_of_accounts')->whereIn('detail_account_id', $detailAccountIds)->get();
        $accounts = fetchLowercaseResults($accounts);
        foreach ($accounts as $acc) {
            $accountTitles[$acc->detail_account_id] = $acc->detail_account_title ?? '';
        }
    }

    // Generate HTML Table Rows and Calculate Total
    $total_amount = 0;
    $rows_html = '';
    $row_count = 0;
    foreach ($voucher_detail_get as $od) {
        $title = $accountTitles[$od->detail_account_id] ?? "TUITION FEE INCOME";
        $amount = $od->amount ?? 0;
        $total_amount += $amount;
        $row_class = ($row_count % 2 == 0) ? 'body-row-even' : 'body-row-odd';
        $rows_html .= '<tr class="' . $row_class . '">
                            <td style="width:' . $desc_width . '; text-align: left;">' . htmlspecialchars($title) . '</td>
                            <td class="amount-col" style="width:' . $amount_width . ';">' . number_format($amount) . '</td>
                        </tr>';
        $row_count++;
    }

    // Make sure you have the NumberFormatter class available or mock it if you are in a minimal environment.
    $amountInWords = ucwords((new NumberFormatter('en_IN', NumberFormatter::SPELLOUT))->format($total_amount));

    // --- PDF Setup (Runs only once) ---
    PDF::SetAuthor($university_name);
    PDF::SetTitle('Student ' . $type . ' Voucher');
    PDF::setPrintHeader(false);
    PDF::setPrintFooter(false);
    PDF::SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);
    PDF::SetAutoPageBreak(FALSE, PDF_MARGIN_BOTTOM);
    PDF::setImageScale(PDF_IMAGE_SCALE_RATIO);

    // Add the single page for this voucher
    PDF::AddPage();

    $bMargin = PDF::getBreakMargin();
    $auto_page_break = PDF::getAutoPageBreak();
    PDF::SetAutoPageBreak(false, 0);
    PDF::SetAutoPageBreak($auto_page_break, $bMargin);
    PDF::setPageMark();

    // -----------------------------------------------------------------------------------------------------------------------
    // PREPARE DATA/HTML FOR BLOCKS E, F, G (Runs only once)
    // -----------------------------------------------------------------------------------------------------------------------

    // E. BASIC INFO BLOCK DATA
    $acc_no_val = $acc_no ?? '';
    $branch_name_val = $branch_name ?? '';
    $voucher_no_val = $main_payment->voucher_no ?? '';
    $issue_date_val = isset($main_payment->issue_date) ? date('d-M-Y', strtotime($main_payment->issue_date)) : '';
    $due_date_val = isset($main_payment->due_date) ? date('d-M-Y', strtotime($main_payment->due_date)) : '';
    $payment_val = $main_payment->payment_method ?? 'Voucher';
    $instrument_no_val = $main_payment->instrument_no ?? '';
    $instrument_bank_val = $main_payment->instrument_bank ?? '';
    $remarks_val = $main_payment->general_remarks ?? '';

    // Handle Instrument/Bank line
    $instrument_text = '';
    $full_instrument_text = "Instrument No: <span style='font-weight: bold;'></span> | Bank: <span style='font-weight: bold;'></span>";
    if (!empty($instrument_no_val) || !empty($instrument_bank_val)) {
         $instrument_text .= "Instrument No: <span style='font-weight: bold;'>" . htmlspecialchars($instrument_no_val) . "</span>";
         $instrument_text .= " | Bank: <span style='font-weight: bold;'>" . htmlspecialchars($instrument_bank_val) . "</span>";
    } else {
         $instrument_text = $full_instrument_text;
    }

    // *** STYLE CHANGE 1: Remove inner borders from table cells for a "whole" look ***
    $style_block_e_f = '
    <style>
        .info-table { width: 100%; border-collapse: separate; border-spacing: 0 1px; font-family: helvetica; font-size: ' . $default_font_size . 'pt; }
        .info-table td {
            padding: 2px 4px;
            line-height: 12px;
            vertical-align: middle;
            border: none;
            border-bottom: 0.1pt solid rgb(220, 220, 220);
        }
        .info-table tr:last-child td { border-bottom: none; }
        .info-label { width: 30%; font-weight: bold; color: rgb(' . $COLOR_ACCENT[0] . ',' . $COLOR_ACCENT[1] . ',' . $COLOR_ACCENT[2] . '); text-align: left; }
        .info-value { width: 70%; font-weight: normal; color: rgb(' . $COLOR_DARK_TEXT[0] . ',' . $COLOR_DARK_TEXT[1] . ',' . $COLOR_DARK_TEXT[2] . '); text-align: left; background-color: rgb(255, 255, 255); }
        .full-row-label { font-weight: bold; color: rgb(' . $COLOR_ACCENT[0] . ',' . $COLOR_ACCENT[1] . ',' . $COLOR_ACCENT[2] . '); }
        .muted-text { font-size: ' . ($default_font_size - 1) . 'pt; color: rgb(100, 100, 100); }
    </style>';


    // E. BASIC INFO HTML
    $block_e_html = $style_block_e_f . '
    <table class="info-table" border="0" cellpadding="0" cellspacing="0">
        <tr><td class="info-label">Acc. #:</td><td class="info-value">' . htmlspecialchars($acc_no_val) . '</td></tr>
        <tr><td class="info-label">Branch:</td><td class="info-value">' . htmlspecialchars($branch_name_val) . '</td></tr>
        <tr><td class="info-label">Voucher #:</td><td class="info-value" style="font-weight: bold; color: rgb(' . $COLOR_ACCENT[0] . ',' . $COLOR_ACCENT[1] . ',' . $COLOR_ACCENT[2] . ');">' . htmlspecialchars($voucher_no_val) . '</td></tr>
        <tr><td class="info-label">Issue Date:</td><td class="info-value">' . htmlspecialchars($issue_date_val) . '</td></tr>
        <tr><td class="info-label">Due Date:</td><td class="info-value" style="font-weight: bold;">' . htmlspecialchars($due_date_val) . '</td></tr>
        <tr><td class="info-label">Payment:</td><td class="info-value" style="font-weight: bold;">' . htmlspecialchars($payment_val) . '</td></tr>
        <tr><td colspan="2" class="info-value muted-text" style="width: 100%;">' . $instrument_text . '</td></tr>
        <tr><td colspan="2" class="info-value" style="width: 100%;">
            <span class="full-row-label">REMARKS:</span><br/>' . htmlspecialchars($remarks_val) . '
        </td></tr>
    </table>';

    // F. STUDENT INFO DATA
    $batch_val = $student->class_code ?? '';
    $std_id_val = $student->student_id ?? '';
    $name_val = $student->student_name ?? '';

    // F. STUDENT INFO HTML
    $block_f_html = $style_block_e_f . '
    <table class="info-table" border="0" cellpadding="0" cellspacing="0">
        <tr><td class="info-label">Batch:</td><td class="info-value">' . htmlspecialchars($batch_val) . '</td></tr>
        <tr><td class="info-label">Std ID:</td><td class="info-value" style="font-weight: bold;">' . htmlspecialchars($std_id_val) . '</td></tr>
        <tr><td class="info-label">Name:</td><td class="info-value">' . htmlspecialchars($name_val) . '</td></tr>
    </table>';

    // Estmiated heights for blocks
    $E_HEIGHT = 45;
    $F_HEIGHT = 20;

    // G. HTML Table (Fee Details) setup
    $table_style = '
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
            font-family: helvetica;
            font-size: 8.5pt;
            line-height: 12px;
        }
        td {
            padding: 2px 4px;
            line-height: 12px;
            vertical-align: middle;
            border: none;
            border-bottom: 0.1pt solid rgb(220, 220, 220);
            text-align: left;
        }
        .header-row {
            background-color: rgb(' . $COLOR_PRIMARY[0] . ',' . $COLOR_PRIMARY[1] . ',' . $COLOR_PRIMARY[2] . ');
            color: white;
            font-weight: bold;
            text-transform: uppercase;
            padding-top: 4px;
            padding-bottom: 4px;
            border-bottom: none;
        }
        .body-row-even {
            background-color: rgb(255, 255, 255);
            color: rgb(' . $COLOR_DARK_TEXT[0] . ',' . $COLOR_DARK_TEXT[1] . ',' . $COLOR_DARK_TEXT[2] . ');
        }
        .body-row-odd {
            background-color: rgb(' . $COLOR_LIGHT_BG[0] . ',' . $COLOR_LIGHT_BG[1] . ',' . $COLOR_LIGHT_BG[2] . ');
            color: rgb(' . $COLOR_DARK_TEXT[0] . ',' . $COLOR_DARK_TEXT[1] . ',' . $COLOR_DARK_TEXT[2] . ');
        }
        .total-row {
            background-color: rgb(' . $COLOR_ACCENT[0] . ',' . $COLOR_ACCENT[1] . ',' . $COLOR_ACCENT[2] . ');
            color: white;
            font-weight: bold;
            font-size: 9.5pt;
            border-top: none;
            padding-top: 5px;
            padding-bottom: 5px;
        }
        .words-row {
            background-color: rgb(240, 245, 250);
            font-weight: normal;
            border-top: none;
            font-size: 8pt;
            color: rgb(' . $COLOR_DARK_TEXT[0] . ',' . $COLOR_DARK_TEXT[1] . ',' . $COLOR_DARK_TEXT[2] . ');
        }
        .amount-col {
            text-align: right;
            padding-right: 5px;
            font-weight: bold;
        }
    </style>';

    // Calculate estimated table height for PDF::writeHTMLCell
    $table_header_h = 5;
    $table_row_h = 4;
    $table_total_h = 5;
    $table_words_h = 5;
    $table_h = $table_header_h + ($row_count * $table_row_h) + $table_total_h + $table_words_h + 3;

    $htmlTable = $table_style . '<table border="0" cellpadding="0" cellspacing="0">
        <thead>
            <tr class="header-row">
                <td style="width:' . $desc_width . '; text-align: left;">Fee Description</td>
                <td class="amount-col" style="width:' . $amount_width . ';">Amount (PKR)</td>
            </tr>
        </thead>
        <tbody>' . $rows_html . '
            <tr class="total-row">
                <td style="width:' . $desc_width . '; text-align: left;">NET PAYABLE AMOUNT</td>
                <td class="amount-col" style="width:' . $amount_width . ';">' . number_format($total_amount) . '</td>
            </tr>
            <tr class="words-row">
                <td colspan="2" >
                    <b>Amount In Words</b>: ' . $amountInWords . '
                </td>
            </tr>
        </tbody>
        </table>';

    // -----------------------------------------------------------------------------------------------------------------------
    // DRAWING LOOP (Draws both Bank Copy and Student Copy side-by-side)
    // -----------------------------------------------------------------------------------------------------------------------
    foreach ($columns as $col) {

        // A. DRAW WATERMARK
        $WATERMARK_SIZE = 30;
        $alpha = 0.08;
        $wm_x = $col['box_x'] + ($col['box_w'] / 2) - ($WATERMARK_SIZE / 2);
        $wm_y = $col['box_y'] + ($col['box_h'] / 2) - ($WATERMARK_SIZE / 2);
        PDF::SetAlpha($alpha);
        PDF::Image($logo, $wm_x, $wm_y, $WATERMARK_SIZE, $WATERMARK_SIZE, '', '', 'M', false, 300, '', false, false, 0, false, false, false);
        PDF::SetAlpha(1);

        // B. DRAW BORDER FRAME
        $border_style = $border_style_dark;
        PDF::Rect($col['box_x'], $col['box_y'], $col['box_w'], $col['box_h'], 'D', $border_style);

        // C. HEADER SECTION (Copy Title)
        $header_html = '<h4 style="text-align: center; color: white; margin: 0; padding: 0; line-height: 15px;">' . strtoupper($col['title']) . '</h4>';
        PDF::SetFillColor($COLOR_PRIMARY[0], $COLOR_PRIMARY[1], $COLOR_PRIMARY[2]);
        PDF::writeHTMLCell($col['box_w'] - 0.2, 7, $col['box_x'] + 0.1, $col['box_y'], $header_html, 1, 0, 1, true, 'C', true);
        PDF::SetFillColor(255, 255, 255);
        PDF::SetTextColor(0, 0, 0);

        // ----------------------------------------------------------------------
        // D. REVISED HEADER HIERARCHY
        // ----------------------------------------------------------------------

        // 1. Logo Position
        $y_header_start = $col['box_y'] + 5;
        $logo_y_pos = $y_header_start;

        // 2. University Name Position
        $uni_text_y_pos = $logo_y_pos + 1;
        $text_x = $col['uni_text_x'];
        $text_w = $col['uni_text_w'];

        // 1. Logo Image
        PDF::Image($logo, $col['logo_x'], $logo_y_pos, $col['logo_w'], $col['logo_h'], '', '', 'T', false, 0, '', false, false, 0, false, false, false);

        // 2. University Name
        PDF::SetFont('helvetica', 'B', $default_font_size + 1.5);
        PDF::SetTextColor($COLOR_DARK_TEXT[0], $COLOR_DARK_TEXT[1], $COLOR_DARK_TEXT[2]);
        $uni_name_html = '<div style="text-align: left; font-size: ' . ($default_font_size + 1.5) . 'pt; font-weight: bold; line-height: 22px; color: rgb(' . $COLOR_DARK_TEXT[0] . ',' . $COLOR_DARK_TEXT[1] . ',' . $COLOR_DARK_TEXT[2] . ');">' . $university_name . '</div>';
        PDF::writeHTMLCell($text_w, 2, $text_x, $uni_text_y_pos, $uni_name_html, 0, 0, 0, true, 'L', true);

        // 3. Project Info
        PDF::SetFont('helvetica', 'R', $default_font_size - 0.5);
        PDF::SetTextColor(100, 100, 100);
        $y_project = $uni_text_y_pos + 5;
        $project_text = strtoupper($student->project ?? 'PROJECT N/A');
        PDF::Text($text_x, $y_project, $project_text);

        // 4. Faculty Info
        $y_faculty = $y_project + 3.5;
        $faculty_text = strtoupper($student->faculty ?? 'FACULTY N/A');
        PDF::Text($text_x, $y_faculty, $faculty_text);

        // 5. Main Heading (type_short_name)
        $y_main_title = $y_faculty + 5.5; // Gap below faculty info
        $title_box_h = 7;
        PDF::SetFont('helvetica', 'B', $default_font_size + 2.5);
        $font_color_accent = 'rgb(' . $COLOR_ACCENT[0] . ',' . $COLOR_ACCENT[1] . ',' . $COLOR_ACCENT[2] . ')';

        $type_short_name_html = '<div style="text-align: center; line-height: ' . ($title_box_h - 1) . 'mm; font-size: ' . ($default_font_size + 2.5) . 'pt; font-weight: bold; color: ' . $font_color_accent . ';">' . $type_short_name . '</div>';

        PDF::SetTextColor($COLOR_ACCENT[0], $COLOR_ACCENT[1], $COLOR_ACCENT[2]);
        PDF::writeHTMLCell(
            $col['content_w'],
            $title_box_h,
            $col['content_x'],
            $y_main_title,
            $type_short_name_html,
            1,
            0,
            0,
            true,
            'C',
            true
        );

        // Reset Font and Color for subsequent blocks
        PDF::SetFont('helvetica', '', $default_font_size);
        PDF::SetTextColor(0, 0, 0);

        // ----------------------------------------------------------------------
        // E. BASIC INFO BLOCK
        // ----------------------------------------------------------------------
        $y_block1_start = $y_main_title + $title_box_h + 3; // Gap below title box
        PDF::writeHTMLCell($col['content_w'], $E_HEIGHT, $col['content_x'], $y_block1_start, $block_e_html, 1, 0, 0, true, 'L', true);
        $y_cursor_e_end = $y_block1_start + $E_HEIGHT + 0.5;

        // ----------------------------------------------------------------------
        // F. STUDENT INFO BLOCK
        // ----------------------------------------------------------------------
        $y_cursor_f = $y_cursor_e_end + 3; // Gap between blocks E and F
        PDF::writeHTMLCell($col['content_w'], $F_HEIGHT, $col['content_x'], $y_cursor_f, $block_f_html, 1, 0, 0, true, 'L', true);
        $y_cursor_f_end = $y_cursor_f + $F_HEIGHT + 0.5;

        // ----------------------------------------------------------------------
        // G. HTML Table (Fee Details)
        // ----------------------------------------------------------------------
        $y_table_start = $y_cursor_f_end + 4.5; // Gap between block F and table
        PDF::writeHTMLCell($col['content_w'], $table_h, $col['content_x'], $y_table_start, $htmlTable, 0, 0, 0, true, 'C', true);

        // ----------------------------------------------------------------------
        // H. Signatures (Accent Colored Lines)
        // ----------------------------------------------------------------------
        // *** MODIFICATION HERE: Change -15 to -25 (or a higher negative number) to move signatures down and create a gap. ***
        $y_line_sign = $col['box_y'] + $col['box_h'] + 3; // CORRECTED LINE: Increased offset from bottom
        $line_style = array('width' => 0.4, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => $COLOR_ACCENT);

        $SIG_W = 30;
        $SIG_GAP = $col['content_w'] - (2 * $SIG_W) - 1;
        $SIG_C_X = $col['content_x'];
        $SIG_D_START_X = $col['content_x'] + $SIG_W + $SIG_GAP;

        PDF::line($SIG_C_X, $y_line_sign, $SIG_C_X + $SIG_W, $y_line_sign, $line_style);
        PDF::line($SIG_D_START_X, $y_line_sign, $SIG_D_START_X + $SIG_W, $y_line_sign, $line_style);

        // Text
        PDF::SetFont('helvetica', 'B', 8);
        PDF::SetTextColor($COLOR_DARK_TEXT[0], $COLOR_DARK_TEXT[1], $COLOR_DARK_TEXT[2]);
        PDF::Text($SIG_C_X, $y_line_sign + 1, "Cashier's Sign");
        PDF::Text($SIG_D_START_X + 2, $y_line_sign + 1, "Depositor's Sign");
        PDF::SetTextColor(0, 0, 0);

        // ----------------------------------------------------------------------
        // I. FOOTER CONTENT
        // ----------------------------------------------------------------------
        $y_line_footer_sep = $col['box_y'] + $col['box_h'] + 10;
        $thin_line_style_dark = array('width' => 0.2, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => $COLOR_DARK_TEXT);
        PDF::line($col['content_x'], $y_line_footer_sep, $col['content_x'] + $col['content_w'], $y_line_footer_sep, $thin_line_style_dark);

        $y_footer_start = $y_line_footer_sep + 0.5;
        $datetime_text = date('d-M-Y H:i:s');
        $generated_by_info = 'Generated By: ' . ($userinfo->emp_name ?? 'N/A');
        $datetime_info = 'Date/Time: ' . $datetime_text;
        $font_color_accent_footer = 'rgb(' . $COLOR_ACCENT[0] . ',' . $COLOR_ACCENT[1] . ',' . $COLOR_ACCENT[2] . ')';

        $footer_html = '
        <table border="0" cellpadding="0" cellspacing="0" style="width: 100%; font-family: helvetica; line-height: 10px; padding: 2px 0;">
            <tr>
                <td style="width: 100%; text-align: center; padding: 0; border: none; font-size: 8pt; color: rgb(100, 100, 100);">
                    <span style="font-weight: bold; color: ' . $font_color_accent_footer . ';">' . $generated_by_info . '</span> |
                    <span style="font-weight: bold; color: ' . $font_color_accent_footer . ';">' . $datetime_info . '</span>
                    <br/>
                    <span style="font-style: italic; font-size: 7pt; color: rgb(150, 150, 150);">THIS IS AN AUTHORIZED SYSTEM GENERATED VOUCHER</span>
                </td>
            </tr>
        </table>';

        PDF::writeHTMLCell($col['content_w'], 6, $col['content_x'], $y_footer_start, $footer_html, 0, 0, 0, true, 'C', true);
    }

    // ----------------------------------------------------------------------
    // J. Vertical Separator Line (Dashed line between the two vouchers)
    // ----------------------------------------------------------------------
    $dash_style_vertical = array('width' => 0.4, 'cap' => 'round', 'dash' => '3,3,3,3', 'phase' => 0, 'color' => array(150, 150, 150));
    // Draw vertical line in the middle gap from top margin to the box bottom
    PDF::line($VERTICAL_SEP_X, $BOX_START_Y, $VERTICAL_SEP_X, $BOX_START_Y + $BOX_HEIGHT, $dash_style_vertical);


    // Final Output
    PDF::Output('Professional Student Detail Voucher - Elegant Horizontal.pdf', 'I');
}

    // public function studentcenter_vouchers_show($id, $type)
    // {
    //     // $id=$id;
    //     $id = decrypt($id);
    //     \Illuminate\Support\Facades\Config::set('tcpdf.page_orientation', 'L');
    //     $get_student_id = DB::table('student_bank_voucher_detail')->where('voucher_no', $id)->first();
    //     $get_student_id = fetchLowercaseResults($get_student_id);
    //     // dd($id);
    //     $student_id = $get_student_id->student_id;
    //     $student_in = DB::select("select * from students_enrollment_report where student_id = '" . $student_id . "'");
    //     $student_in = fetchLowercaseResults($student_in);

    //     // $student_in = DB::table('students_enrollment_report')->where('student_id',$student_id)->first();
    //     //   dd($student_in);

    //     $userinfo = session()->get('userinfo');
    //     $payment = DB::select("select * from student_bank_voucher_detail where voucher_no ='" . $id . "'");
    //     $payment = fetchLowercaseResults($payment);

    //     $voucher_detail_get = DB::table('student_bank_voucher_detail')->where('voucher_no', $id)->get();
    //     $voucher_detail_get = fetchLowercaseResults($voucher_detail_get);
    //     // dd($voucher_detail_get);

    //     if ($type == "Transport") {
    //         $type_short_name = "TV";
    //     } elseif ($type == "General") {
    //         $type_short_name = "GV";
    //     } elseif ($type == "Hostel") {
    //         $type_short_name = "HV";
    //     } elseif ($type == "Fee") {
    //         $type_short_name = "FV";
    //     } else {
    //         $type_short_name = " ";
    //     }

    //     PDF::reset();
    //     if (isset($student_in[0]->project_id)) {
    //         if ($student_in[0]->project_id == 12) {
    //             PDF::SetAuthor('HAMDARD INTERMEDIATE COLLEGE');
    //         } else {
    //             PDF::SetAuthor('HAMDARD UNIVERSITY');
    //         }
    //     } else {
    //         PDF::SetAuthor('HAMDARD UNIVERSITY');
    //     }

    //     PDF::SetTitle('Student ' . $type . ' Voucher');
    //     PDF::SetSubject('Student ' . $type . ' Voucher');
    //     PDF::SetKeywords('TCPDF, PDF, example, test, guide');

    //     // remove default header/footer
    //     PDF::setPrintHeader(false);
    //     PDF::setPrintFooter(false);

    //     // set default monospaced font
    //     // PDF::SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

    //     // set margins
    //     PDF::SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);
    //     // set auto page breaks
    //     PDF::SetAutoPageBreak(FALSE, PDF_MARGIN_BOTTOM);
    //     // set image scale factor
    //     PDF::setImageScale(PDF_IMAGE_SCALE_RATIO);
    //     // set font
    //     PDF::AddPage();
    //     PDF::SetFont('helvetica', 'B', 8);
    //     PDF::Text(50, 2, "Bank Copy");

    //     if (isset($student_in[0]->project_id)) {
    //         if ($student_in[0]->project_id == 12) {
    //             $logo = public_path("/assets/images/clg.png");
    //             PDF::Image($logo, -3, 0, 29, 28, 'PNG', '', 'T', false, 0, '', false, false, 0, false, false, false);
    //         } else {
    //             $logo = public_path("/assets/images/payslip-logo.jpg");
    //             PDF::Image($logo, -5, 0, 29, 28, 'JPG', '', 'T', false, 0, '', false, false, 0, false, false, false);
    //         }
    //     } else {
    //         $logo = public_path("/assets/images/payslip-logo.jpg");
    //         PDF::Image($logo, -5, 0, 29, 28, 'JPG', '', 'T', false, 0, '', false, false, 0, false, false, false);
    //     }




    //     // PDF::Image($logo, -5, 0, 29, 28, 'JPG', '', 'T', false, 0, '', false, false, 0, false, false, false);

    //     // get the current page break margin
    //     $bMargin = PDF::getBreakMargin();
    //     $dates = date('Y-m-d', time());
    //     $auto_page_break = PDF::getAutoPageBreak();

    //     PDF::SetAutoPageBreak(false, 0);
    //     PDF::SetAutoPageBreak($auto_page_break, $bMargin);
    //     PDF::setPageMark();


    //     if (isset($student_in[0]->project_short_name)) {
    //         $project_short_name = $student_in[0]->project_short_name;
    //     } else {
    //         $project_short_name = "";
    //     }
    //     if (isset($student_in[0]->faculty_short_name)) {
    //         $faculty_short_name = $student_in[0]->faculty_short_name;
    //     } else {
    //         $faculty_short_name = "";
    //     }

    //     if (isset($payment[0]->issue_date)) {
    //         $issue_date = $payment[0]->issue_date;
    //     } else {
    //         $issue_date = "";
    //     }
    //     if (isset($payment[0]->due_date)) {
    //         $due_date = $payment[0]->due_date;
    //     } else {
    //         $due_date = "";
    //     }

    //     PDF::SetFont('helvetica', 'B', 7);

    //     if (isset($student_in[0]->project_id)) {
    //         if ($student_in[0]->project_id == 12) {
    //             PDF::Text(22, 9, "HAMDARD INTERMEDIATE COLLEGE");
    //         } else {
    //             PDF::Text(22, 9, "HAMDARD  UNIVERSITY");
    //         }
    //     } else {
    //         PDF::Text(22, 9, "HAMDARD  UNIVERSITY");
    //     }
    //     PDF::SetFont('helvetica', '', 7.5);
    //     PDF::Text(22, 13, "IN PURSUIT OF EXCELLENCE");

    //     PDF::Text(22, 17, '' . $project_short_name . ' (' . $faculty_short_name . ') - ' . $type_short_name . '');
    //     PDF::SetFont('helvetica', 'B', 7);
    //     if (isset($student_in[0]->project_id)) {
    //         if ($student_in[0]->project_id == 12) {
    //             PDF::Text(99, 9, "HAMDARD INTERMEDIATE COLLEGE");
    //         } else {
    //             PDF::Text(99, 9, "HAMDARD  UNIVERSITY");
    //         }
    //     } else {
    //         PDF::Text(99, 9, "HAMDARD  UNIVERSITY");
    //     }
    //     PDF::SetFont('helvetica', '', 7.5);
    //     PDF::Text(99, 13, "IN PURSUIT OF EXCELLENCE");

    //     PDF::Text(99, 17, '' . $project_short_name . ' (' . $faculty_short_name . ') - ' . $type_short_name . '');
    //     PDF::SetFont('helvetica', 'B', 7);
    //     if (isset($student_in[0]->project_id)) {
    //         if ($student_in[0]->project_id == 12) {
    //             PDF::Text(173, 9, "HAMDARD INTERMEDIATE COLLEGE");
    //         } else {
    //             PDF::Text(173, 9, "HAMDARD  UNIVERSITY");
    //         }
    //     } else {
    //         PDF::Text(173, 9, "HAMDARD  UNIVERSITY");
    //     }
    //     PDF::SetFont('helvetica', '', 7.5);
    //     PDF::Text(173, 13, "IN PURSUIT OF EXCELLENCE");

    //     PDF::Text(173, 17, '' . $project_short_name . ' (' . $faculty_short_name . ') - ' . $type_short_name . '');

    //     PDF::SetFont('helvetica', 'B', 7);
    //     if (isset($student_in[0]->project_id)) {
    //         if ($student_in[0]->project_id == 12) {
    //             PDF::Text(249, 9, "HAMDARD INTERMEDIATE COLLEGE");
    //         } else {
    //             PDF::Text(249, 9, "HAMDARD  UNIVERSITY");
    //         }
    //     } else {
    //         PDF::Text(249, 9, "HAMDARD  UNIVERSITY");
    //     }
    //     PDF::SetFont('helvetica', '', 7.5);
    //     PDF::Text(249, 13, "IN PURSUIT OF EXCELLENCE");
    //     PDF::Text(249, 17, '' . $project_short_name . ' (' . $faculty_short_name . ') - ' . $type_short_name . '');

    //     PDF::SetFont('helvetica', 'R', 8);
    //     PDF::Text(1, 24, "Acc# : ");
    //     PDF::Text(1, 33, "PV No : ");

    //     PDF::Text(20, 40, "Issued Date : " . date('d-M-Y', strtotime($issue_date)));
    //     PDF::Text(20, 44, "Due Date     : " . date('d-M-Y', strtotime($due_date)));

    //     if (isset($payment[0]->bank_id)) {
    //         $get_acc_no = DB::table('detail_chart_of_accounts')->where('detail_account_id', $payment[0]->bank_id)->first();
    //         $get_acc_no = fetchLowercaseResults($get_acc_no);

    //         if ($get_acc_no) {
    //             $acc_no = $get_acc_no->account_no;
    //             $branch_name = $get_acc_no->branch_name;
    //         } else {
    //             $acc_no = "";
    //             $branch_name = "";
    //         }
    //     }

    //     PDF::SetFont('helvetica', 'B', 8);
    //     PDF::Text(18, 24, '' . $acc_no);
    //     PDF::Text(18, 28, '' . $branch_name);
    //     PDF::Text(18, 33, '' . $payment[0]->voucher_no);
    //     PDF::SetFont('helvetica', 'R', 6);
    //     PDF::Text(1, 50, "Payment Method:");
    //     PDF::Text(25, 50, '' . $payment[0]->payment_method);
    //     if ($payment[0]->instrument_no != null) {
    //         PDF::Text(1, 55, "Instrument No: ");
    //         PDF::Text(20, 55, '' . $payment[0]->instrument_no);
    //         PDF::Text(1, 60, "Instrument Bank: ");
    //         PDF::Text(24, 60, '' . $payment[0]->instrument_bank);
    //     }
    //     if ($payment[0]->general_remarks != null) {
    //         PDF::Text(1, 65, "General");
    //         PDF::Text(1, 68, "Remarks:  ");
    //         // Trial
    //         $x = 18;
    //         $y = 65;
    //         $maxWidth = 50;
    //         $maxHeight = 3;
    //         // Get the original text
    //         $text = $payment[0]->general_remarks;
    //         // Perform word wrapping
    //         $wrappedText = wordwrap($text, $maxWidth, "\n", true);
    //         // Split the wrapped text into an array of lines
    //         $lines = explode("\n", $wrappedText);
    //         // Output each line using Text() method with adjusted position
    //         foreach ($lines as $index => $line) {
    //             $lineY = $y + ($index * $maxHeight);
    //             PDF::Text($x, $lineY, $line);
    //         }
    //         // Trial
    //     }

    //     PDF::SetFont('helvetica', 'R', 8);
    //     PDF::Text(1, 75, "Batch : ");
    //     PDF::Text(1, 80, "Std-ID  : ");
    //     PDF::Text(1, 85, "Name  : ");
    //     if (isset($student_in[0]->class_code)) {
    //         $class_code = $student_in[0]->class_code;
    //     } else {
    //         $class_code = "";
    //     }

    //     if (isset($student_in[0]->student_id)) {
    //         $student_id = $student_in[0]->student_id;
    //     } else {
    //         $student_id = "";
    //     }

    //     if (isset($student_in[0]->student_name)) {
    //         $student_name = $student_in[0]->student_name;
    //     } else {
    //         $student_name = "";
    //     }
    //     PDF::Text(18, 75, '' . $class_code);
    //     PDF::Text(18, 80, '' . $student_id);
    //     PDF::Text(18, 85, '' . $student_name);

    //     $designation = '';
    //     $designationN = '';

    //     $designation = '<table border="1" cellpadding="3">

    //         <tr style="font-size: 12px;background-color: #ECEFF1;">
    //          <td style="border: 1px solid black;width:205px;"><strong>Description</strong></td>
    //           <td style="border: 1px solid black;width:52px;"><strong>Amount</strong></td>



    //           </tr>';

    //     $i = 0;
    //     $test = 0;
    //     foreach ($voucher_detail_get as $od) {
    //         if (isset($od->detail_account_id)) {
    //             $get_acc_title = DB::table('detail_chart_of_accounts')->where('detail_account_id', $od->detail_account_id)->first();
    //             $get_acc_title = fetchLowercaseResults($get_acc_title);
    //             // dd($get_acc_title);
    //             $acc_title = $get_acc_title->detail_account_title;
    //         } else {
    //             $acc_title = "";
    //         }

    //         $designation .= '<tr style="font-size: 10px;" >
    //             <td >' . $acc_title . '</td>
    //             <td>' . number_format($od->amount) . '</td>
    //             </tr>';
    //         $test += $od->amount;
    //         $i++;
    //     }
    //     $amountInWords = ucwords((new NumberFormatter('en_IN', NumberFormatter::SPELLOUT))->format($test));
    //     // dd($amountInWords);
    //     $designation .= "<tr><th style='font-weight:bold;font-size:8px' colspan='8' align='center'><b>Total Amount</b></th>
    // <th style='font-weight:bold;font-size:8px' colspan='' align='center'><b>" . number_format($test) . "</b></th></tr>";
    //     $designation .= '<tr >
    // <th style="font-weight:bold;font-size:9px;border-left: 1px solid black;border-bottom: 1px solid black;width: 100px;" align="center " > <b>Amount In Words</b> </th><th style="font-weight:bold;font-size:9px;border-right: 1px solid black;border-bottom: 1px solid black;width: 157px;" align="right">' . $amountInWords . '</th></tr>';
    //     $designation .= '</table>';
    //     PDF::writeHTMLCell(75, 75, 1, 90, $designation, 0, 0, 0, true, '', true);
    //     PDF::SetFont('helvetica', 'R', 8);
    //     $style7 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
    //     PDF::line(5, 194, 28, 194, $style7);
    //     $style8 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
    //     PDF::line(70, 194, 46, 194, $style8);
    //     PDF::SetFont('helvetica', 'B', 8);
    //     PDF::Text(5, 195, "Cashier's  Sign  ");
    //     PDF::Text(45, 195, "Depositor's  Sign ");
    //     PDF::SetFont('helvetica', 'R', 8);
    //     PDF::Text(5, 200, '' . "By  " . $userinfo->emp_name);

    //     $style7 = array('width' => 0.2, 'cap' => 'round', 'dash' => '2,2,2,2', 'phase' => 0, 'color' => array(0, 0, 0));
    //     PDF::line(75.5, 0, 95, 100004, $style7);

    //     //Close and output PDF document

    //     // ***************************************************************
    //     PDF::SetFont('helvetica', 'B', 8);
    //     PDF::Text(125, 2, "Office Copy");


    //     if (isset($student_in[0]->project_id)) {
    //         if ($student_in[0]->project_id == 12) {
    //             $logo = public_path("/assets/images/clg.png");
    //             PDF::Image($logo, 72, 0, 29, 28, 'PNG', '', 'T', false, 0, '', false, false, 0, false, false, false);
    //         } else {
    //             $logo = public_path("/assets/images/payslip-logo.jpg");
    //             PDF::Image($logo, 70, 0, 29, 28, 'PNG', '', 'T', false, 0, '', false, false, 0, false, false, false);
    //         }
    //     } else {
    //         $logo = public_path("/assets/images/payslip-logo.jpg");
    //         PDF::Image($logo, 70, 0, 29, 28, 'PNG', '', 'T', false, 0, '', false, false, 0, false, false, false);
    //     }


    //     // get the current page break margin
    //     $bMargin = PDF::getBreakMargin();
    //     $auto_page_break = PDF::getAutoPageBreak();
    //     PDF::SetAutoPageBreak(false, 0);
    //     PDF::SetAutoPageBreak($auto_page_break, $bMargin);
    //     PDF::setPageMark();
    //     PDF::SetFont('helvetica', 'B', 8);
    //     PDF::SetFont('helvetica', '', 8);
    //     PDF::SetFont('helvetica', 'R', 8);
    //     PDF::Text(76, 24, "Acc# : ");
    //     PDF::Text(76, 33, "PV No : ");

    //     PDF::SetFont('helvetica', 'R', 8);
    //     PDF::Text(98, 40, "Issued Date : " . date('d-M-Y', strtotime($issue_date)));
    //     PDF::Text(98, 44, "Due Date     : " . date('d-M-Y', strtotime($due_date)));
    //     PDF::SetFont('helvetica', 'B', 8);
    //     PDF::Text(95, 24, '' . $acc_no);
    //     PDF::Text(95, 28, '' . $branch_name);
    //     PDF::Text(95, 33, '' . $payment[0]->voucher_no);
    //     PDF::SetFont('helvetica', 'R', 8);
    //     PDF::SetFont('helvetica', 'R', 8);
    //     //        *****************Payment Method*******************************************
    //     PDF::SetFont('helvetica', 'R', 6);
    //     PDF::Text(76, 50, "Payment Method:");
    //     PDF::Text(99, 50, '' . $payment[0]->payment_method);
    //     if ($payment[0]->instrument_no != null) {
    //         PDF::Text(76, 55, "Instrument No: ");
    //         PDF::Text(96, 55, '' . $payment[0]->instrument_no);
    //         PDF::Text(76, 60, "Instrument Bank: ");
    //         PDF::Text(98, 60, '' . $payment[0]->instrument_bank);
    //     }
    //     if ($payment[0]->general_remarks != null) {
    //         PDF::Text(76, 65, "General");
    //         PDF::Text(76, 68, "Remarks: ");
    //         // Trial
    //         $x = 93;
    //         $y = 65;
    //         $maxWidth = 50;
    //         $maxHeight = 2;
    //         // Get the original text
    //         $text = $payment[0]->general_remarks;
    //         // Perform word wrapping
    //         $wrappedText = wordwrap($text, $maxWidth, "\n", true);
    //         // Split the wrapped text into an array of lines
    //         $lines = explode("\n", $wrappedText);
    //         // Output each line using Text() method with adjusted position
    //         foreach ($lines as $index => $line) {
    //             $lineY = $y + ($index * $maxHeight);
    //             PDF::Text($x, $lineY, $line);
    //         }
    //         // Trial
    //     }
    //     //        *************************************************
    //     PDF::SetFont('helvetica', 'R', 8);
    //     PDF::Text(76, 75, "Batch  : ");
    //     PDF::Text(76, 80, "Std-ID  : ");
    //     PDF::Text(76, 85, "Name  : ");
    //     PDF::SetFont('helvetica', 'R', 8);
    //     PDF::Text(93, 75, '' . $class_code);
    //     PDF::Text(93, 80, '' . $student_id);
    //     PDF::Text(93, 85, '' . $student_name);
    //     $designation = '';
    //     $designationN = '';
    //     $designation = '<table border="1" cellpadding="3">
    //     <tr style="font-size: 12px;background-color: #ECEFF1;">
    //     <td style="border: 1px solid black;width:205px;"><strong>Description</strong></td>
    //     <td style="border: 1px solid black;width:52px;"><strong>Amount</strong></td>
    //     </tr>';
    //     $i = 0;
    //     $test2 = 0;
    //     foreach ($voucher_detail_get as $od) {
    //         if (isset($od->detail_account_id)) {
    //             $get_acc_title = DB::table('detail_chart_of_accounts')->where('detail_account_id', $od->detail_account_id)->first();
    //             $get_acc_title = fetchLowercaseResults($get_acc_title);

    //             $acc_title = $get_acc_title->detail_account_title;
    //         } else {
    //             $acc_title = "";
    //         }
    //         $test2 += $od->amount;
    //         $designation .= '<tr style="font-size: 10px;" >
    //             <td >' . $acc_title . '</td>
    //             <td>' . number_format($od->amount) . '</td>
    //                         </tr>';
    //         $i++;
    //     }
    //     $designation .= "<tr><th style='font-weight:bold;font-size:8px' colspan='8' align='center'><b>Total Amount</b></th>
    // <th style='font-weight:bold;font-size:8px' colspan='8' align='center'><b>" . number_format($test2) . "</b></th></tr>";
    //     $designation .= '<tr >
    // <th style="font-weight:bold;font-size:9px;border-left: 1px solid black;border-bottom: 1px solid black;width: 100px;" align="center " > <b>Amount In Words</b> </th><th style="font-weight:bold;font-size:9px;border-right: 1px solid black;border-bottom: 1px solid black;width: 157px;" align="right">' . $amountInWords . '</th></tr>';
    //     $designation .= '</table>';
    //     PDF::writeHTMLCell(75, 75, 76, 90, $designation, 0, 0, 0, true, '', true);

    //     PDF::SetFont('helvetica', 'R', 8);
    //     $style9 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
    //     PDF::line(77, 194, 106, 194, $style9);
    //     $style10 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
    //     PDF::line(120, 194, 145, 194, $style10);

    //     PDF::SetFont('helvetica', 'B', 8);
    //     PDF::Text(76, 195, "Cashier's  Sign  ");

    //     PDF::SetFont('helvetica', 'B', 8);
    //     PDF::Text(120, 195, "Depositor's  Sign ");
    //     //
    //     PDF::SetFont('helvetica', 'R', 8);
    //     PDF::Text(76, 200, '' . "By  " . $userinfo->emp_name);

    //     $style7 = array('width' => 0.2, 'cap' => 'round', 'dash' => '2,2,2,2', 'phase' => 0, 'color' => array(0, 0, 0));
    //     PDF::line(150.5, 0, 150, 9000, $style7);
    //     // ***************************************************************
    //     // ***************************************************************
    //     PDF::SetFont('helvetica', 'B', 8);
    //     PDF::Text(200, 2, "Student File ");


    //     if (isset($student_in[0]->project_id)) {
    //         if ($student_in[0]->project_id == 12) {
    //             $logo = public_path("/assets/images/clg.png");
    //             PDF::Image($logo, 147, 0, 29, 28, 'PNG', '', 'T', false, 0, '', false, false, 0, false, false, false);
    //         } else {
    //             $logo = public_path("/assets/images/payslip-logo.jpg");
    //             PDF::Image($logo, 145, 0, 29, 28, 'JPG', '', 'T', false, 0, '', false, false, 0, false, false, false);
    //         }
    //     } else {
    //         $logo = public_path("/assets/images/payslip-logo.jpg");
    //         PDF::Image($logo, 145, 0, 29, 28, 'JPG', '', 'T', false, 0, '', false, false, 0, false, false, false);
    //     }



    //     // get the current page break margin
    //     $bMargin = PDF::getBreakMargin();

    //     $auto_page_break = PDF::getAutoPageBreak();

    //     PDF::SetAutoPageBreak(false, 0);
    //     PDF::SetAutoPageBreak($auto_page_break, $bMargin);
    //     PDF::setPageMark();
    //     PDF::SetFont('helvetica', 'B', 8);
    //     PDF::SetFont('helvetica', '', 8);
    //     PDF::SetFont('helvetica', 'R', 9);
    //     PDF::Text(151, 24, "Acc# : ");
    //     PDF::Text(151, 33, "PV No : ");
    //     //        ********************************************************************

    //     PDF::SetFont('helvetica', 'R', 8);
    //     PDF::Text(178, 40, "Issued Date : " . date('d-M-Y', strtotime($issue_date)));
    //     PDF::Text(178, 44, "Due Date     : " . date('d-M-Y', strtotime($due_date)));
    //     PDF::SetFont('helvetica', 'B', 8);
    //     PDF::Text(175, 24, '' . $acc_no);
    //     PDF::Text(175, 28, '' . $branch_name);
    //     PDF::Text(175, 33, '' . $payment[0]->voucher_no);



    //     PDF::SetFont('helvetica', 'R', 6);
    //     PDF::Text(151, 50, "Payment Method: ");
    //     PDF::Text(174, 50, '' . $payment[0]->payment_method);
    //     if ($payment[0]->instrument_no != null) {
    //         PDF::Text(151, 55, "Instrument No: ");
    //         PDF::Text(170, 55, '' . $payment[0]->instrument_no);
    //         PDF::Text(151, 60, "Instrument Bank: ");
    //         PDF::Text(173, 60, '' . $payment[0]->instrument_bank);
    //     }
    //     if ($payment[0]->general_remarks != null) {
    //         PDF::Text(151, 65, "General");
    //         PDF::Text(151, 68, "Remarks:  ");
    //         // Trial
    //         $x = 166;
    //         $y = 65;
    //         $maxWidth = 50;
    //         $maxHeight = 3;
    //         // Get the original text
    //         $text = $payment[0]->general_remarks;
    //         // Perform word wrapping
    //         $wrappedText = wordwrap($text, $maxWidth, "\n", true);
    //         // Split the wrapped text into an array of lines
    //         $lines = explode("\n", $wrappedText);
    //         // Output each line using Text() method with adjusted position
    //         foreach ($lines as $index => $line) {
    //             $lineY = $y + ($index * $maxHeight);
    //             PDF::Text($x, $lineY, $line);
    //         }
    //         // Trial
    //     }
    //     PDF::SetFont('helvetica', 'R', 9);
    //     PDF::Text(151, 75, "Batch  : ");
    //     PDF::Text(151, 80, "Std-ID  : ");
    //     PDF::Text(151, 85, "Name  : ");

    //     PDF::SetFont('helvetica', 'R', 8);
    //     PDF::Text(166, 75, '' . $class_code);
    //     PDF::Text(166, 80, '' . $student_id);
    //     PDF::Text(166, 85, '' . $student_name);
    //     //        *********************************************************
    //     $designation = '';
    //     $designationN = '';

    //     $designation = '<table border="1" cellpadding="3">

    //     <tr style="font-size: 12px;background-color: #ECEFF1;">
    //     <td style="border: 1px solid black;width:205px;"><strong>Description</strong></td>
    //     <td style="border: 1px solid black;width:52px;"><strong>Amount</strong></td>

    //     </tr>';
    //     $i = 0;
    //     $test2 = 0;
    //     foreach ($voucher_detail_get as $od) {
    //         if (isset($od->detail_account_id)) {
    //             $get_acc_title = DB::table('detail_chart_of_accounts')->where('detail_account_id', $od->detail_account_id)->first();
    //             $get_acc_title = fetchLowercaseResults($get_acc_title);

    //             $acc_title = $get_acc_title->detail_account_title;
    //         } else {
    //             $acc_title = "";
    //         }
    //         $test2 += $od->amount;
    //         $designation .= '<tr style="font-size: 10px;" >
    //             <td >' . $acc_title . '</td>
    //             <td>' . number_format($od->amount) . '</td>
    //                         </tr>';
    //         $i++;
    //     }
    //     $designation .= "<tr><th style='font-weight:bold;font-size:8px' colspan='8' align='center'><b>Total Amount</b></th>
    // <th style='font-weight:bold;font-size:8px' colspan='8' align='center'><b>" . number_format($test2) . "</b></th></tr>";
    //     $designation .= '<tr >
    // <th style="font-weight:bold;font-size:9px;border-left: 1px solid black;border-bottom: 1px solid black;width: 100px;" align="center " > <b>Amount In Words</b> </th><th style="font-weight:bold;font-size:9px;border-right: 1px solid black;border-bottom: 1px solid black;width: 157px;" align="right">' . $amountInWords . '</th></tr>';
    //     $designation .= '</table>';
    //     PDF::writeHTMLCell(75, 75, 150.5, 90, $designation, 0, 0, 0, true, '', true);
    //     PDF::SetFont('helvetica', 'R', 8);
    //     $style22 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
    //     PDF::line(153, 194, 182, 194, $style22);
    //     $style27 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
    //     PDF::line(225, 194, 192, 194, $style27);
    //     PDF::SetFont('helvetica', 'B', 8);
    //     PDF::Text(151, 195, "Cashier's  Sign  ");
    //     PDF::SetFont('helvetica', 'B', 8);
    //     PDF::Text(192, 195, "Depositor's  Sign ");
    //     PDF::SetFont('helvetica', 'R', 8);
    //     PDF::Text(151, 200, '' . "By  " . $userinfo->emp_name);
    //     $style7 = array('width' => 0.1, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
    //     PDF::SetFont('helvetica', 'B', 8);

    //     PDF::Text(272, 2, "Student Copy");



    //     if (isset($student_in[0]->project_id)) {
    //         if ($student_in[0]->project_id == 12) {
    //             $logo = public_path("/assets/images/clg.png");
    //             PDF::Image($logo, 222, 0, 29, 26, 'PNG', '', 'T', false, 0, '', false, false, 0, false, false, false);
    //         } else {
    //             $logo = public_path("/assets/images/payslip-logo.jpg");
    //             PDF::Image($logo, 220, 0, 29, 26, 'JPG', '', 'T', false, 0, '', false, false, 0, false, false, false);
    //         }
    //     } else {
    //         $logo = public_path("/assets/images/payslip-logo.jpg");
    //         PDF::Image($logo, 220, 0, 29, 26, 'JPG', '', 'T', false, 0, '', false, false, 0, false, false, false);
    //     }


    //     // get the current page break margin
    //     $bMargin = PDF::getBreakMargin();
    //     $auto_page_break = PDF::getAutoPageBreak();
    //     PDF::SetAutoPageBreak(false, 0);
    //     PDF::SetAutoPageBreak($auto_page_break, $bMargin);
    //     PDF::setPageMark();
    //     PDF::SetFont('helvetica', 'B', 8);
    //     PDF::SetFont('helvetica', '', 8);
    //     PDF::SetFont('helvetica', 'R', 8);
    //     PDF::Text(226, 24, "Acc# : ");
    //     PDF::Text(226, 33, "PV No : ");
    //     PDF::SetFont('helvetica', 'R', 8);
    //     PDF::Text(241, 40, "Issued Date : " . date('d-M-Y', strtotime($payment[0]->issue_date)));
    //     PDF::Text(241, 44, "Due Date     : " . date('d-M-Y', strtotime($payment[0]->due_date)));
    //     PDF::SetFont('helvetica', 'B', 8);
    //     PDF::Text(241, 24, '' . $acc_no);
    //     PDF::Text(241, 28, '' . $branch_name);
    //     PDF::Text(241, 33, '' . $payment[0]->voucher_no);
    //     PDF::SetFont('helvetica', 'R', 8);

    //     //        *****************Payment Method*******************************************
    //     PDF::SetFont('helvetica', 'R', 6);
    //     PDF::Text(226, 50, "Payment Method: ");
    //     PDF::Text(249, 50, '' . $payment[0]->payment_method);
    //     if ($payment[0]->instrument_no != null) {
    //         PDF::Text(226, 55, "Instrument No: ");
    //         PDF::Text(245, 55, '' . $payment[0]->instrument_no);
    //         PDF::Text(226, 60, "Instrument Bank: ");
    //         PDF::Text(248, 60, '' . $payment[0]->instrument_bank);
    //     }
    //     if ($payment[0]->general_remarks != null) {
    //         PDF::Text(226, 65, "General");
    //         PDF::Text(226, 68, "Remarks:  ");
    //         // Trial
    //         $x = 242;
    //         $y = 65;
    //         $maxWidth = 50;
    //         $maxHeight = 3;
    //         // Get the original text
    //         $text = $payment[0]->general_remarks;
    //         // Perform word wrapping
    //         $wrappedText = wordwrap($text, $maxWidth, "\n", true);
    //         // Split the wrapped text into an array of lines
    //         $lines = explode("\n", $wrappedText);
    //         // Output each line using Text() method with adjusted position
    //         foreach ($lines as $index => $line) {
    //             $lineY = $y + ($index * $maxHeight);
    //             PDF::Text($x, $lineY, $line);
    //         }
    //         // Trial
    //     }
    //     PDF::SetFont('helvetica', 'R', 8);
    //     PDF::Text(226, 75, "Batch : ");
    //     PDF::Text(226, 80, "Std-ID  : ");
    //     PDF::Text(226, 85, "Name  : ");

    //     PDF::SetFont('helvetica', 'R', 8);
    //     PDF::Text(242, 75, '' . $class_code);
    //     PDF::Text(242, 80, '' . $student_id);
    //     PDF::Text(242, 85, '' . $student_name);

    //     $designation = '';
    //     $designationN = '';
    //     $designation = '<table border="1" cellpadding="3">
    //     <tr style="font-size: 12px;background-color: #ECEFF1;">
    //     <td style="border: 1px solid black;width:195px;" ><strong>Description</strong></td>
    //     <td style="border: 1px solid black;width:52px;" ><strong>Amount</strong></td>
    //     </tr>';

    //     $i = 0;
    //     $test4 = 0;
    //     foreach ($voucher_detail_get as $od) {
    //         if (isset($od->detail_account_id)) {
    //             $get_acc_title = DB::table('detail_chart_of_accounts')->where('detail_account_id', $od->detail_account_id)->first();
    //             $get_acc_title = fetchLowercaseResults($get_acc_title);

    //             $acc_title = $get_acc_title->detail_account_title;
    //         } else {
    //             $acc_title = "";
    //         }

    //         $test4 += $od->amount;
    //         $designation .= '<tr style="font-size: 10px;">
    //         <td >' . $acc_title . '</td>
    //         <td>' . number_format($od->amount) . '</td>
    //                         </tr>';
    //         $i++;
    //     }

    //     $designation .= "<tr><th style='font-weight:bold;font-size:8px' colspan='8' align='center'><b>Total Amount</b></th>
    // <th style='font-weight:bold;font-size:8px' colspan='8' align='center'><b>" . number_format($test4) . "</b></th></tr>";
    //     $designation .= '<tr>
    // <th style="font-weight:bold;font-size:9px;border-left: 1px solid black;border-bottom: 1px solid black;width: 100px;" align="center " > <b>Amount In Words</b> </th><th style="font-weight:bold;font-size:9px;border-right: 1px solid black;border-bottom: 1px solid black;width: 152px;" align="right">' . $amountInWords . '</th></tr>';
    //     $designation .= '</table>';
    //     PDF::writeHTMLCell(75, 75, 225, 90, $designation, 0, 0, 0, true, '', true);
    //     PDF::SetFont('helvetica', 'R', 8);
    //     $style28 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
    //     PDF::line(226, 194, 255, 194, $style28);
    //     $style16 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
    //     PDF::line(264, 194, 295, 194, $style16);
    //     PDF::SetFont('helvetica', 'B', 8);
    //     PDF::Text(226, 195, "Cashier's  Sign  ");
    //     PDF::SetFont('helvetica', 'B', 8);
    //     PDF::Text(264, 195, "Depositor's  Sign ");
    //     PDF::SetFont('helvetica', 'R', 8);
    //     PDF::Text(226, 200, '' . "By  " . $userinfo->emp_name);
    //     $style7 = array('width' => 0.2, 'cap' => 'round', 'dash' => '2,2,2,2', 'phase' => 0, 'color' => array(0, 0, 0));
    //     PDF::line(225, 0, 225, 15000, $style7);
    //     PDF::Output('Student Voucher.pdf', 'I');
    // }

    // **Posting Vouchers**
    public function std_voucher_posting_create(Request $request)
    {
        // dd($request);
        // dd('aa');
        $userprofile = session()->get('userinfo');
        $emp_id = $userprofile->emp_id;
        // dd('a');
        $voucher_history = [];
        $voucher_after_posting = [];
        $voucher_no_history_search = "";
        $voucher_no_posting_search = "";
        if (isset($request->voucher_no_history_search)) {
            $voucher_no_history_search = $request->voucher_no_history_search;

            $voucher_history = DB::select("SELECT entry_date,voucher_no,instrument_no,sno,bank_id,student_id,issue_date,due_date,status,
        detail_account_id,
        (select transaction_id from transactions where issued_voucher_no=a.voucher_no) trans_id,
        (select transaction_Date from transactions where issued_voucher_no=a.voucher_no) trans_date,
        (select detail_account_title from detail_chart_of_accounts where detail_account_id=a.detail_account_id) as account,
        amount
        from student_bank_voucher_detail a
        where voucher_no='" . $request->voucher_no_history_search . "' or instrument_no='" . $request->voucher_no_history_search . "'
        order by entry_date desc,voucher_no desc,sno");
        }

        if (session('vTransactionId')) {
            $voucher_after_posting = DB::select("select transaction_id,student_id,detail_narration,sno,
        detail_account_id,
        (select detail_account_title from detail_chart_of_accounts where detail_account_id=a.detail_account_id) account,
        dr,cr
        from transactions_detail a
        where transaction_id='" . session('vTransactionId') . "'");
        }

        //     if (isset($request->voucher_no_posting_search)) {

        //      // Fetching the student id, bank id, and other details from pending voucher posting
        //      $voucherNo = $request->voucher_no_posting_search;
        //      $pendingVoucherDetails = DB::table('student_bank_voucher_detail')
        //          ->select('project_id', 'student_id', 'bank_id', 'ledger_type', 'general_remarks')
        //          ->where('voucher_no', $voucherNo)
        //          ->where('status', 'Pending')
        //          ->distinct()
        //          ->first();

        //      if (!$pendingVoucherDetails) {
        //          // Handle the case when the pending voucher details are not found
        //          return back()->with('error','Pending voucher not found.');
        //      }

        //      $vProjectId = $pendingVoucherDetails->project_id;
        //      $vStudentId = $pendingVoucherDetails->student_id;
        //      $vBankId = $pendingVoucherDetails->bank_id;
        //      $vLedgerType = $pendingVoucherDetails->ledger_type;
        //      $vGeneralRemarks = $pendingVoucherDetails->general_remarks;

        //      // Posting the voucher
        //      $vTransactionId = DB::table('transactions')->max('transaction_id') + 1;
        //     //  $request->merge(['p3190_v_transaction_id' => $vTransactionId]);

        //      if (!is_null($vStudentId)) {
        //          $vClassCodeId = DB::table('students_enrollment')
        //              ->where('student_id', $vStudentId)
        //              ->value('class_code_id');

        //          $vSemId = DB::table('main_class_codes')
        //              ->where('class_code_id', $vClassCodeId)
        //              ->value('semester_id');
        //      }

        //      $vNarration = 'Received Issued Voucher No ' . $voucherNo . ' ' . $vGeneralRemarks;
        //      $currentDate = date('Y-m-d');
        //      $previousDate = date('Y-m-d', strtotime($currentDate . ' -1 day'));
        //      // Inserting into transactions table
        //      DB::table('transactions')->insert([
        //          'project_id' => $vProjectId,
        //          'transaction_id' => $vTransactionId,
        //          'transaction_date' => $previousDate,
        //          'voucher_type' => 'BR',
        //          'entry_user' => $emp_id,
        //          'entry_time' => date('h:i'),
        //          'transaction_narration' => $vNarration,
        //          'student_id' => $vStudentId,
        //          'ledger_type' => $vLedgerType,
        //          'entry_date' => date('Y-m-d'),
        //          'issued_voucher_no' => $voucherNo
        //      ]);

        //      // Inserting into transactions_detail for credit entries
        //      $creditEntries = DB::table('student_bank_voucher_detail')
        //     ->select('sno', DB::raw($vTransactionId . ' as transaction_id'), 'student_id', DB::raw($vSemId . ' as semester_id'), DB::raw('NULL as emp_id'), DB::raw("'" . $vNarration . "' as detail_narration"), 'detail_account_id', 'amount as cr')
        //     ->where('voucher_no', $voucherNo)
        //     ->where('amount', '>', 0)
        //     ->get();

        // if ($creditEntries->isNotEmpty()) {
        //     foreach ($creditEntries as $creditEntry) {
        //         DB::table('transactions_detail')->insert([
        //             'sno' => $creditEntry->sno,
        //             'transaction_id' => $creditEntry->transaction_id,
        //             'student_id' => $creditEntry->student_id,
        //             'semester_id' => $creditEntry->semester_id,
        //             'emp_id' => null,
        //             'detail_narration' => $creditEntry->detail_narration,
        //             'detail_account_id' => $creditEntry->detail_account_id,
        //             'cr' => $creditEntry->cr
        //         ]);
        //     }
        // }

        // $vSno = DB::table('student_bank_voucher_detail')
        //     ->where('voucher_no', $voucherNo)
        //     ->where('amount', '>', 0)
        //     ->max('sno') + 1;

        // $debitEntries = DB::table('student_bank_voucher_detail')
        //     ->select(DB::raw($vSno . ' as sno'), DB::raw($vTransactionId . ' as transaction_id'), DB::raw("'" . $vNarration . "' as detail_narration"), DB::raw("'" . $vBankId . "' as detail_account_id"), DB::raw('SUM(amount) as dr'))
        //     ->where('voucher_no', $voucherNo)
        //     ->where('amount', '>', 0)
        //     ->get();

        // if ($debitEntries->isNotEmpty()) {
        //     foreach ($debitEntries as $debitEntry) {
        //         DB::table('transactions_detail')->insert([
        //             'sno' => $debitEntry->sno,
        //             'transaction_id' => $debitEntry->transaction_id,
        //             'detail_narration' => $debitEntry->detail_narration,
        //             'detail_account_id' => $debitEntry->detail_account_id,
        //             'dr' => $debitEntry->dr
        //         ]);
        //     }
        // }


        //      // Update the student voucher entry status to 'Posted'
        //      DB::table('student_bank_voucher_detail')
        //          ->where('voucher_no', $voucherNo)
        //          ->update(['status' => 'Posted']);

        //      // Nullify the barcode id field
        //      $voucherNo=null;


        //      $voucher_after_posting=DB::select("select transaction_id,student_id,detail_narration,sno,
        //      detail_account_id,
        //      (select detail_account_title from detail_chart_of_accounts where detail_account_id=a.detail_account_id) account,
        //      dr,cr
        //      from transactions_detail a
        //      where transaction_id='".$vTransactionId."'");
        //      session()->flash('success','Voucher posted successfully.');
        //     return redirect('/studentcenter/vouchers/posting/create');
        //     }

        return view('student_center.vouchers.post_std_voucher', ['voucher_after_posting' => $voucher_after_posting, 'voucher_no_history_search' => $voucher_no_history_search, 'voucher_history' => $voucher_history]);
    }


    public function std_voucher_posting_store(Request $request)
    {
        $userprofile = session()->get('userinfo');
        $emp_id = $userprofile->emp_id;

        $voucher_history = [];
        $voucher_after_posting = [];
        $voucher_no_history_search = "";
        $voucher_no_posting_search = "";

        // Fetching the student id, bank id, and other details from pending voucher posting
        $voucherNo = $request->voucher_no_posting_search;
        $pendingVoucherDetails = DB::table('student_bank_voucher_detail')
            ->select('project_id', 'student_id', 'bank_id', 'ledger_type', 'general_remarks')
            ->where('voucher_no', $voucherNo)
            ->where('status', 'Pending')
            ->distinct()
            ->first();

        $check_Voucherposted = DB::table('transactions')->where('issued_voucher_no', $voucherNo)->first();
        // dd($pendingVoucherDetails,$check_Voucherposted,$request);

        if (!$pendingVoucherDetails) {
            // Handle the case when the pending voucher details are not found
            return back()->with('error', 'Pending voucher not found.');
        } elseif (isset($check_Voucherposted)) {
            return back()->with('error', 'Voucher Already Posted.');
        } else {
        }

        // dd('aa');
        $vProjectId = $pendingVoucherDetails->project_id;
        $vStudentId = $pendingVoucherDetails->student_id;
        if ($request->posting_type == "2") {
            $vBankId = 2745;
        } else {
            $vBankId = $pendingVoucherDetails->bank_id;
        }

        $vLedgerType = $pendingVoucherDetails->ledger_type;
        $vGeneralRemarks = $pendingVoucherDetails->general_remarks;

        // Posting the voucher
        $vTransactionId = DB::table('transactions')->max('transaction_id') + 1;
        //  $request->merge(['p3190_v_transaction_id' => $vTransactionId]);

        if (!is_null($vStudentId)) {
            $vClassCodeId = DB::table('students_enrollment')
                ->where('student_id', $vStudentId)
                ->value('class_code_id');

            $vSemId = DB::table('main_class_codes')
                ->where('class_code_id', $vClassCodeId)
                ->value('semester_id');
        } else {
            $vSemId = 'null';
        }

        $vNarration = 'Received Issued Voucher No ' . $voucherNo . ' ' . $vGeneralRemarks;
        $currentDate = date('Y-m-d');
        $previousDate = date('Y-m-d', strtotime($currentDate . ' -1 day'));
        // Inserting into transactions table
        DB::table('transactions')->insert([
            'project_id' => $vProjectId,
            'transaction_id' => $vTransactionId,
            'transaction_date' => $previousDate,
            'voucher_type' => 'BR',
            'entry_user' => $emp_id,
            'entry_time' => date('h:i'),
            'transaction_narration' => $vNarration,
            'student_id' => $vStudentId,
            'ledger_type' => $vLedgerType,
            'entry_date' => date('Y-m-d'),
            'issued_voucher_no' => $voucherNo
        ]);

        // Inserting into transactions_detail for credit entries
        $creditEntries = DB::table('student_bank_voucher_detail')
            ->select('sno', DB::raw($vTransactionId . ' as transaction_id'), 'student_id', DB::raw($vSemId . ' as semester_id'), DB::raw('NULL as emp_id'), DB::raw("'" . $vNarration . "' as detail_narration"), 'detail_account_id', 'amount as cr')
            ->where('voucher_no', $voucherNo)
            ->where('amount', '>', 0)
            ->get();

        if ($creditEntries->isNotEmpty()) {
            foreach ($creditEntries as $creditEntry) {
                DB::table('transactions_detail')->insert([
                    'sno' => $creditEntry->sno,
                    'transaction_id' => $creditEntry->transaction_id,
                    'student_id' => $creditEntry->student_id,
                    'semester_id' => $creditEntry->semester_id,
                    'emp_id' => null,
                    'detail_narration' => $creditEntry->detail_narration,
                    'detail_account_id' => $creditEntry->detail_account_id,
                    'cr' => $creditEntry->cr
                ]);
            }
        }

        $vSno = DB::table('student_bank_voucher_detail')
            ->where('voucher_no', $voucherNo)
            ->where('amount', '>', 0)
            ->max('sno') + 1;

        $debitEntries = DB::table('student_bank_voucher_detail')
            ->select(DB::raw($vSno . ' as sno'), DB::raw($vTransactionId . ' as transaction_id'), DB::raw("'" . $vNarration . "' as detail_narration"), DB::raw("'" . $vBankId . "' as detail_account_id"), DB::raw('SUM(amount) as dr'))
            ->where('voucher_no', $voucherNo)
            ->where('amount', '>', 0)
            ->get();

        if ($debitEntries->isNotEmpty()) {
            foreach ($debitEntries as $debitEntry) {
                DB::table('transactions_detail')->insert([
                    'sno' => $debitEntry->sno,
                    'transaction_id' => $debitEntry->transaction_id,
                    'detail_narration' => $debitEntry->detail_narration,
                    'detail_account_id' => $debitEntry->detail_account_id,
                    'dr' => $debitEntry->dr
                ]);
            }
        }


        // Update the student voucher entry status to 'Posted'
        DB::table('student_bank_voucher_detail')
            ->where('voucher_no', $voucherNo)
            ->update(['status' => 'Posted']);

        // Nullify the barcode id field
        $voucherNo = null;

        session()->flash('success', 'Voucher posted successfully.');

        return back()->with('vTransactionId', $vTransactionId);
        // return view('student_center.vouchers.post_std_voucher',['voucher_after_posting'=>$voucher_after_posting,'voucher_no_history_search'=>$voucher_no_history_search,'voucher_history'=>$voucher_history]);

    }


    public function std_admission_voucher_posting_create(Request $request)
    {
        $userprofile = session()->get('userinfo');
        $emp_id = $userprofile->emp_id;

        $voucher_history = [];
        $voucher_after_posting = [];
        $voucher_no_history_search = "";
        $voucher_no_posting_search = "";
        if (isset($request->voucher_no_history_search)) {
            $voucher_no_history_search = $request->voucher_no_history_search;

            $voucher_history = DB::select("SELECT entry_date,voucher_no,instrument_no,sno,bank_id,student_id,issue_date,due_date,status,
        detail_account_id,
        (select transaction_id from transactions where issued_voucher_no=a.voucher_no) trans_id,
        (select transaction_Date from transactions where issued_voucher_no=a.voucher_no) trans_date,
        (select detail_account_title from detail_chart_of_accounts where detail_account_id=a.detail_account_id) as account,
        amount
        from student_bank_voucher_detail a
        where voucher_no='" . $request->voucher_no_history_search . "' or instrument_no='" . $request->voucher_no_history_search . "'
        order by entry_date desc,voucher_no desc,sno");
        }


        if (session('vTransactionId')) {
            $voucher_after_posting = DB::select("select transaction_id,student_id,detail_narration,sno,
        detail_account_id,
        (select detail_account_title from detail_chart_of_accounts where detail_account_id=a.detail_account_id) account,
        dr,cr
        from transactions_detail a
        where transaction_id='" . session('vTransactionId') . "'");
        }
        //     if (isset($request->voucher_no_posting_search)) {
        //      // Fetching the student id, bank id, and other details from pending voucher posting
        //      $voucherNo = $request->voucher_no_posting_search;
        //      $pendingVoucherDetails = DB::table('student_bank_voucher_detail')
        //          ->select('project_id', 'student_id', 'bank_id', 'ledger_type', 'general_remarks')
        //          ->where('voucher_no', $voucherNo)
        //          ->where('status', 'Pending')
        //          ->where('detail_account_id',23)
        //          ->distinct()
        //          ->first();

        //      if (!$pendingVoucherDetails) {
        //          // Handle the case when the pending voucher details are not found
        //          return back()->with('error','Only Admission related vouchers are allowed here!.');
        //      }

        //      $vProjectId = $pendingVoucherDetails->project_id;
        //      $vStudentId = $pendingVoucherDetails->student_id;
        //      $vBankId = $pendingVoucherDetails->bank_id;
        //      $vLedgerType = $pendingVoucherDetails->ledger_type;
        //      $vGeneralRemarks = $pendingVoucherDetails->general_remarks;

        //      // Posting the voucher
        //      $vTransactionId = DB::table('transactions')->max('transaction_id') + 1;
        //     //  $request->merge(['p3190_v_transaction_id' => $vTransactionId]);

        //      if (!is_null($vStudentId)) {
        //          $vClassCodeId = DB::table('students_enrollment')
        //              ->where('student_id', $vStudentId)
        //              ->value('class_code_id');

        //          $vSemId = DB::table('main_class_codes')
        //              ->where('class_code_id', $vClassCodeId)
        //              ->value('semester_id');
        //      }


        //      $vNarration = 'Received Issued Voucher No ' . $voucherNo . ' ' . $vGeneralRemarks;
        //      $currentDate = date('Y-m-d');
        //      $previousDate = date('Y-m-d', strtotime($currentDate . ' -1 day'));
        //      // Inserting into transactions table
        //      DB::table('transactions')->insert([
        //          'project_id' => $vProjectId,
        //          'transaction_id' => $vTransactionId,
        //          'transaction_date' => $previousDate,
        //          'voucher_type' => 'BR',
        //          'entry_user' => $emp_id,
        //          'entry_time' => date('h:i'),
        //          'transaction_narration' => $vNarration,
        //          'student_id' => $vStudentId,
        //          'ledger_type' => $vLedgerType,
        //          'entry_date' => date('Y-m-d'),
        //          'issued_voucher_no' => $voucherNo
        //      ]);

        //      // Inserting into transactions_detail for credit entries
        //      $creditEntries = DB::table('student_bank_voucher_detail')
        //     ->select('sno', DB::raw($vTransactionId . ' as transaction_id'), 'student_id', DB::raw('NULL as emp_id'), DB::raw("'" . $vNarration . "' as detail_narration"), 'detail_account_id', 'amount as cr')
        //     ->where('voucher_no', $voucherNo)
        //     ->where('amount', '>', 0)
        //     ->get();

        // if ($creditEntries->isNotEmpty()) {
        //     foreach ($creditEntries as $creditEntry) {
        //         DB::table('transactions_detail')->insert([
        //             'sno' => $creditEntry->sno,
        //             'transaction_id' => $creditEntry->transaction_id,
        //             'student_id' => $creditEntry->student_id,
        //             // 'semester_id' => $creditEntry->semester_id,
        //             'emp_id' => null,
        //             'detail_narration' => $creditEntry->detail_narration,
        //             'detail_account_id' => $creditEntry->detail_account_id,
        //             'cr' => $creditEntry->cr
        //         ]);
        //     }
        // }

        // $vSno = DB::table('student_bank_voucher_detail')
        //     ->where('voucher_no', $voucherNo)
        //     ->where('amount', '>', 0)
        //     ->max('sno') + 1;

        // $debitEntries = DB::table('student_bank_voucher_detail')
        //     ->select(DB::raw($vSno . ' as sno'), DB::raw($vTransactionId . ' as transaction_id'), DB::raw("'" . $vNarration . "' as detail_narration"), DB::raw("'" . $vBankId . "' as detail_account_id"), DB::raw('SUM(amount) as dr'))
        //     ->where('voucher_no', $voucherNo)
        //     ->where('amount', '>', 0)
        //     ->get();

        // if ($debitEntries->isNotEmpty()) {
        //     foreach ($debitEntries as $debitEntry) {
        //         DB::table('transactions_detail')->insert([
        //             'sno' => $debitEntry->sno,
        //             'transaction_id' => $debitEntry->transaction_id,
        //             'detail_narration' => $debitEntry->detail_narration,
        //             'detail_account_id' => $debitEntry->detail_account_id,
        //             'dr' => $debitEntry->dr
        //         ]);
        //     }
        // }

        //      // Update the student voucher entry status to 'Posted'
        //      DB::table('student_bank_voucher_detail')
        //          ->where('voucher_no', $voucherNo)
        //          ->update(['status' => 'Posted']);

        //      // Nullify the barcode id field
        //      $voucherNo=null;


        //      $voucher_after_posting=DB::select("select transaction_id,student_id,detail_narration,sno,
        //      detail_account_id,
        //      (select detail_account_title from detail_chart_of_accounts where detail_account_id=a.detail_account_id) account,
        //      dr,cr
        //      from transactions_detail a
        //      where transaction_id='".$vTransactionId."'");
        //      session()->flash('success','Voucher posted successfully.');
        //      return redirect('/studentcenter/admission/vouchers/posting/create');
        //     }

        return view('student_center.vouchers.post_admission_voucher', ['voucher_after_posting' => $voucher_after_posting, 'voucher_no_history_search' => $voucher_no_history_search, 'voucher_history' => $voucher_history]);
    }


    public function std_admission_voucher_posting_store(Request $request)
    {
        $userprofile = session()->get('userinfo');
        $emp_id = $userprofile->emp_id;

        $voucher_history = [];
        $voucher_after_posting = [];
        $voucher_no_history_search = "";
        $voucher_no_posting_search = "";


        // Fetching the student id, bank id, and other details from pending voucher posting
        $voucherNo = $request->voucher_no_posting_search;
        $pendingVoucherDetails = DB::table('student_bank_voucher_detail')
            ->select('project_id', 'student_id', 'bank_id', 'ledger_type', 'general_remarks')
            ->where('voucher_no', $voucherNo)
            ->where('status', 'Pending')
            ->where('detail_account_id', 23)
            ->distinct()
            ->first();

        $check_Voucherposted = DB::table('transactions')->where('issued_voucher_no', $voucherNo)->first();
        // dd($check_Voucherposted,$request);

        if (!$pendingVoucherDetails) {
            // Handle the case when the pending voucher details are not found
            return back()->with('error', 'Only Admission related vouchers are allowed here!.');
        } elseif (isset($check_Voucherposted)) {
            return back()->with('error', 'Voucher Already Posted.');
        } else {
        }

        $vProjectId = $pendingVoucherDetails->project_id;
        $vStudentId = $pendingVoucherDetails->student_id;
        $vBankId = $pendingVoucherDetails->bank_id;
        $vLedgerType = $pendingVoucherDetails->ledger_type;
        $vGeneralRemarks = $pendingVoucherDetails->general_remarks;

        // Posting the voucher
        $vTransactionId = DB::table('transactions')->max('transaction_id') + 1;
        //  $request->merge(['p3190_v_transaction_id' => $vTransactionId]);

        if (!is_null($vStudentId)) {
            $vClassCodeId = DB::table('students_enrollment')
                ->where('student_id', $vStudentId)
                ->value('class_code_id');

            $vSemId = DB::table('main_class_codes')
                ->where('class_code_id', $vClassCodeId)
                ->value('semester_id');
        }


        $vNarration = 'Received Issued Voucher No ' . $voucherNo . ' ' . $vGeneralRemarks;
        $currentDate = date('Y-m-d');
        $previousDate = date('Y-m-d', strtotime($currentDate . ' -1 day'));
        // Inserting into transactions table
        DB::table('transactions')->insert([
            'project_id' => $vProjectId,
            'transaction_id' => $vTransactionId,
            'transaction_date' => $previousDate,
            'voucher_type' => 'BR',
            'entry_user' => $emp_id,
            'entry_time' => date('h:i'),
            'transaction_narration' => $vNarration,
            'student_id' => $vStudentId,
            'ledger_type' => $vLedgerType,
            'entry_date' => date('Y-m-d'),
            'issued_voucher_no' => $voucherNo
        ]);

        // Inserting into transactions_detail for credit entries
        $creditEntries = DB::table('student_bank_voucher_detail')
            ->select('sno', DB::raw($vTransactionId . ' as transaction_id'), 'student_id', DB::raw('NULL as emp_id'), DB::raw("'" . $vNarration . "' as detail_narration"), 'detail_account_id', 'amount as cr')
            ->where('voucher_no', $voucherNo)
            ->where('amount', '>', 0)
            ->get();

        if ($creditEntries->isNotEmpty()) {
            foreach ($creditEntries as $creditEntry) {
                DB::table('transactions_detail')->insert([
                    'sno' => $creditEntry->sno,
                    'transaction_id' => $creditEntry->transaction_id,
                    'student_id' => $creditEntry->student_id,
                    // 'semester_id' => $creditEntry->semester_id,
                    'emp_id' => null,
                    'detail_narration' => $creditEntry->detail_narration,
                    'detail_account_id' => $creditEntry->detail_account_id,
                    'cr' => $creditEntry->cr
                ]);
            }
        }

        $vSno = DB::table('student_bank_voucher_detail')
            ->where('voucher_no', $voucherNo)
            ->where('amount', '>', 0)
            ->max('sno') + 1;

        $debitEntries = DB::table('student_bank_voucher_detail')
            ->select(DB::raw($vSno . ' as sno'), DB::raw($vTransactionId . ' as transaction_id'), DB::raw("'" . $vNarration . "' as detail_narration"), DB::raw("'" . $vBankId . "' as detail_account_id"), DB::raw('SUM(amount) as dr'))
            ->where('voucher_no', $voucherNo)
            ->where('amount', '>', 0)
            ->get();

        if ($debitEntries->isNotEmpty()) {
            foreach ($debitEntries as $debitEntry) {
                DB::table('transactions_detail')->insert([
                    'sno' => $debitEntry->sno,
                    'transaction_id' => $debitEntry->transaction_id,
                    'detail_narration' => $debitEntry->detail_narration,
                    'detail_account_id' => $debitEntry->detail_account_id,
                    'dr' => $debitEntry->dr
                ]);
            }
        }

        // Update the student voucher entry status to 'Posted'
        DB::table('student_bank_voucher_detail')
            ->where('voucher_no', $voucherNo)
            ->update(['status' => 'Posted']);

        // Nullify the barcode id field
        $voucherNo = null;

        session()->flash('success', 'Voucher posted successfully.');

        return back()->with('vTransactionId', $vTransactionId);
    }

    public function taxDuringVoucher($voucherNo, $studentId)
    {

        // Initialize variables
        $fromDate = null;
        $toDate = null;
        $paidAmount = 0;
        $voucherAmount = 0;
        $totalAmount = 0;
        $paidTax = 0;
        $tax = 0;
        $sno = 0;
        $programId = '';
        $projectId = '';

        // Fetch program_id and project_id
        $enrollment = DB::table('students_enrollment_report')
            ->where('student_id', $studentId)
            ->first(['program_id', 'project_id']);

        if ($enrollment) {
            $programId = $enrollment->program_id;
            $projectId = $enrollment->project_id;
        }

        // Determine date range
        $currentMonth = Carbon::now()->month;

        if ($currentMonth >= 1 && $currentMonth <= 6) {
            $fromDate = Carbon::create(now()->year - 1, 7, 1, 0, 0, 0); // July 1st last year
            $toDate = Carbon::create(now()->year, 6, 30, 23, 59, 59); // June 30th this year
        } else {
            $fromDate = Carbon::create(now()->year, 7, 1, 0, 0, 0); // July 1st this year
            $toDate = Carbon::now(); // Current date
        }

        // Calculate paid amount
        $paidAmount = DB::table('dr_cr_transactions')
            ->where('student_id', $studentId)
            ->whereIn('voucher_type', ['BR', 'CR'])
            ->whereBetween('transaction_date', [$fromDate, $toDate])
            ->whereIn('detail_account_id', function ($query) {
                $query->select('detail_account_id')
                    ->from('coa_heads')
                    ->where('main_account_id', 5);
            })
            ->sum('cr');

        // Calculate voucher amount
        $voucherAmount = DB::table('student_bank_voucher_detail')
            ->where('voucher_no', $voucherNo)
            ->whereIn('detail_account_id', function ($query) {
                $query->select('detail_account_id')
                    ->from('coa_heads')
                    ->where('main_account_id', 5);
            })
            ->sum('amount');

        $totalAmount = $paidAmount + $voucherAmount;

        // Delete previous tax entry if applicable
        DB::table('student_bank_voucher_detail')
            ->where('voucher_no', $voucherNo)
            ->where('detail_account_id', 3111)
            ->delete();

        // Get the next sequence number
        $sno = DB::table('student_bank_voucher_detail')
            ->where('voucher_no', $voucherNo)
            ->max('sno') ?? 0;

        // Tax calculation conditions
        if (($totalAmount > 500000 && $projectId != 4)) {
            $paidTax = DB::table('dr_cr_transactions')
                ->where('student_id', $studentId)
                ->where('detail_account_id', 3111)
                ->whereBetween('transaction_date', [$fromDate, $toDate])
                ->sum('cr');

            $tax = (int) ($totalAmount * 0.03); // 3% tax
            $tax = max(0, $tax - $paidTax);


            if ($tax > 0) {
                // Fetch the existing record
                $existingRecord = DB::table('student_bank_voucher_detail')
                    ->where('voucher_no', $voucherNo)
                    ->where('sno', $sno)
                    ->first();

                if ($existingRecord) {
                    // Insert new record with incremented sno
                    DB::table('student_bank_voucher_detail')->insert([
                        'student_id' => $existingRecord->student_id,
                        'project_id' => $existingRecord->project_id,
                        'bank_id' => $existingRecord->bank_id,
                        'entry_date' => $existingRecord->entry_date,
                        'issue_date' => $existingRecord->issue_date,
                        'due_date' => $existingRecord->due_date,
                        'voucher_no' => $voucherNo,
                        'sno' => $sno + 1,
                        'detail_account_id' => 3111,
                        'amount' => $tax,
                        'status' => $existingRecord->status,
                        'class_code_id' => $existingRecord->class_code_id,
                        'general_remarks' => $existingRecord->general_remarks,
                        'entry_user' => 0,
                        'ledger_type' => $existingRecord->ledger_type,
                        'payment_method' => $existingRecord->payment_method,
                        'instrument_no' => $existingRecord->instrument_no,
                        'instrument_bank' => $existingRecord->instrument_bank
                    ]);

                    // Commit is not needed in Laravel, as it handles transactions automatically
                }
            }
        }

        return response()->json(['message' => 'Tax processed successfully']);
    }

    public function calculateTax(Request $request)
    {
        $studentId = $request->input('student_id_tax');
        $totalAmount = $request->input('total_amount');

        try {
            $currentDate = now();
            $fromDate = $currentDate->month >= 7
                ? $currentDate->startOfYear()->subMonths(6)
                : $currentDate->startOfYear()->subYears(1)->addMonths(6);
            $toDate = $currentDate;

            $paidAmount = DB::table('dr_cr_transactions')
                ->where('student_id', $studentId)
                ->whereIn('voucher_type', ['BR', 'CR'])
                ->whereBetween('transaction_date', [$fromDate, $toDate])
                ->whereIn('detail_account_id', function ($query) {
                    $query->select('detail_account_id')
                        ->from('coa_heads')
                        ->where('main_account_id', 5);
                })
                ->sum('cr');

            $totalPaid = $totalAmount + $paidAmount;

            if ($totalPaid > 500000) {
                $paidTax = DB::table('dr_cr_transactions')
                    ->where('student_id', $studentId)
                    ->where('detail_account_id', 3111)
                    ->whereBetween('transaction_date', [$fromDate, $toDate])
                    ->sum('cr');

                $previousTax = max(0, intval(($paidAmount * 3 / 100) - $paidTax));
                $findAmount = $totalAmount - $previousTax;
            } else {
                $findAmount = $totalAmount;
            }

            $currentTax = intval($findAmount * 3 / 100);
            $findAmount -= $currentTax;

            $now_total = $currentTax + $findAmount;

            if ($now_total != $totalAmount) {
                $findAmount_2 = $totalAmount - $now_total;

                $currentTax_2 = intval($findAmount_2 * 3 / 100);

                $findAmount_2 -= $currentTax_2;

                $currentTax = $currentTax + $currentTax_2;
                $findAmount = $findAmount + $findAmount_2;

                $now_total_2 = $currentTax + $findAmount + $currentTax_2 + $findAmount_2;
                if ($now_total_2 != $totalAmount) {
                    $findAmount_3 = $totalAmount - $now_total_2;

                    $currentTax = $currentTax + $currentTax_2;
                    $findAmount = $findAmount + $findAmount_2 + $findAmount_3;
                }
            }



            return response()->json(['find_amount' => $findAmount, 'current_tax' => $currentTax], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}

//************************************************************************************
