<?php

namespace App\Http\Controllers\Accounts;

use PDF;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Redirect;

use NumberFormatter;
use Session;
use Illuminate\Support\Facades\Validator;
use Webklex\PDFMerger\Facades\PDFMergerFacade as PDFMerger;

class StdTransactionController extends Controller
{

    //*************************************** Student Transport Update *************************************** //

    public function stdTransaction()
    {


        return view("accounts.std_transaction_update.std_transaction_update");
    }

    public function stdgetRecordByttransaction(Request $request)
    {
        $transactionId = $request->input('transaction_id');

        $lockFinancialYearForm = DB::table('lock_packages_and_transactions')->select('*')->first();
        $lock_year_date = date('Y-m-d', strtotime($lockFinancialYearForm->lock_date));
        $today = Carbon::today();
        $cutoffDate = ($today->gt(Carbon::create($today->year, 6, 30)))
            ? Carbon::create($today->year, 6, 30)
            : Carbon::create($today->year - 1, 6, 30);

        $cutoffDate_1 = $cutoffDate->format('Y-m-d');
        $results = DB::table('transactions')
            ->select(
                'transaction_id',
                'transaction_date',
                'student_id',
                'voucher_type',
                'issued_voucher_no AS voucher_no',
                'period_name',
                DB::raw('(SELECT SUM(NVL(dr, 0)) FROM transactions_detail WHERE transaction_id = transactions.transaction_id) AS Debit'),
                DB::raw('(SELECT SUM(NVL(cr, 0)) FROM transactions_detail WHERE transaction_id = transactions.transaction_id) AS Credit')
            )
            ->where(function ($query) use ($transactionId) {
                $query->where('transaction_id', $transactionId)
                    ->orWhere('issued_voucher_no', $transactionId);
            })
            ->where('transaction_date', '>', $cutoffDate_1)
            ->where('transaction_date', '>', $lock_year_date)
            ->get();

        if ($results->count() > 0) {
            return response()->json([
                'transection_record' => $results,
                'status' => 200,
                'message' => 'Get Success Record'
            ]);
        } else {
            return response()->json([
                'transection_record' => $results,
                'status' => 200,
                'message' => 'Not Success Record'
            ]);
        }
    }

    public function stdgetRecordByttransactionByDetails($id)
    {
        $transactionId = isset($id) ? $id : null;
        $lockFinancialYearForm = DB::table('lock_packages_and_transactions')->select('*')->first();
        $lock_year_date = date('Y-m-d', strtotime($lockFinancialYearForm->lock_date));
        $today = Carbon::today();
        $cutoffDate = ($today->gt(Carbon::create($today->year, 6, 30)))
            ? Carbon::create($today->year, 6, 30)
            : Carbon::create($today->year - 1, 6, 30);

        $cutoffDate_1 = $cutoffDate->format('Y-m-d');
        $results = DB::table('transactions')
            ->where('transaction_id', $transactionId)
            ->where('transaction_date', '>', $cutoffDate_1)
            ->where('transaction_date', '>', $lock_year_date)
            ->first();

        // $transaction_detils_by_id = DB::table('transaction_details')
        // ->select(DB::raw("ROWIDTOCHAR(rowid) as row_id"), '*') // Include raw expression and other columns
        // ->where('transaction_id', $transactionId)
        // ->get();


        // $transaction_detils_by_id = DB::table('transactions_detail')
        //     ->select(
        //         DB::raw('ROWIDTOCHAR(ROWID) as row_id'),
        //         'transaction_id',
        //         'detail_account_id',
        //         'student_id',
        //         'dr',
        //         'cr',
        //         'detail_narration'
        //     )
        //     ->where('transaction_id', $transactionId)
        //     ->get();

        $transaction_detils_by_id = DB::table('transactions_detail')
            ->join('transactions', 'transactions.transaction_id', '=', 'transactions_detail.transaction_id')
            ->select(
                DB::raw('ROWIDTOCHAR(transactions_detail.ROWID) as row_id'),
                'transactions_detail.transaction_id',
                'transactions_detail.detail_account_id',
                'transactions_detail.student_id',
                'transactions_detail.dr',
                'transactions_detail.cr',
                'transactions_detail.detail_narration'
            )
            ->where('transactions_detail.transaction_id', $transactionId)
            ->where('transactions.transaction_date', '>', $cutoffDate_1)
            ->where('transactions.transaction_date', '>', $lock_year_date)
            ->get();


        return view("accounts.std_transaction_update.std_transaction_details",  ['result' => $results, 'transaction_detils_by_id' => $transaction_detils_by_id]);
    }

    public function submitTransaction(Request $request)
    {
        $transactionDetails = $request->input('transaction_details');

        foreach ($transactionDetails as $transaction) {
            DB::table('transactions_detail')->where('transaction_id', $transaction['transaction_id'])->where('rowid', $transaction['row_id'])
                ->update(
                    [
                        'student_id' => $transaction['student_id'],
                        'dr' => $transaction['dr'],
                        'cr' => $transaction['cr'],
                        'detail_narration' => $transaction['detail_narration'],
                    ]
                );
        }

        return response()->json(['status' => 'success']);
    }

    public function updateTransactionDate(Request $request)
    {
        $transactionId = $request->transaction_id;
        $transactionDate = date('Y-m-d', strtotime($request->transaction_date));

        $transaction = DB::table('transactions')->where('transaction_id', $transactionId)->first();

        if (isset($transaction)) {
            DB::table('transactions')->where('transaction_id', $transactionId)->update([
                'transaction_date' =>  $transactionDate
            ]);

            return response()->json(['status' => 'success']);
        }

        return response()->json(['status' => 'error']);
    }

    public function deleteTransactionRows(Request $request)
    {
        $rowIds = $request->input('rowIds');
        // dd($rowIds);
        if (empty($rowIds)) {
            return response()->json(['success' => false, 'message' => 'No Rows Provided.']);
        }

        try {
            $row_data = DB::table('transactions_detail')->whereIn('rowid', $rowIds)->delete();
            // dd($row_data);
            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Failed To Delete Rows.']);
        }
    }


    //*************************************** Batch Wise Fee Package *************************************** //



    public function feePackage(Request $request)
    {
        return view('student_center.batch_wise_fee_packages.batch_wise_fee_packages');
    }

    public function GetFeePackageRecords(Request $request)
    {
        // dd(1);
        $classcodeId = $request->input('class_code_id');

        // $results = DB::table('MAIN_CLASS_CODES as A')
        //     ->select([
        //         DB::raw('id'),
        //         'A.PROJECT_ID',
        //         DB::raw('(SELECT NVL(project_short_name, PROJECT) FROM PROJECTS WHERE PROJECT_ID = A.PROJECT_ID) as PROJECT'),
        //         'A.PROGRAM_ID',
        //         DB::raw('(SELECT NVL(program_short_name, PROGRAM_NAME) FROM PROGRAMS WHERE PROGRAM_ID = A.PROGRAM_ID) as PROGRAM'),
        //         DB::raw('(SELECT NVL(FACULTY_SHORT_NAME, FACULTY) FROM FACULTIES
        //           WHERE FACULTY_ID = (SELECT FACULTY_ID  FROM PROGRAMS WHERE PROGRAM_ID = A.PROGRAM_ID)) as FACULTY'),
        //         'A.SEMESTER_ID',
        //         DB::raw('(SELECT SEMESTER_NAME FROM SEMESTERS WHERE SEMESTER_ID = A.SEMESTER_ID) as CLASS'),
        //         'A.SECTION_ID',
        //         DB::raw('(SELECT SECTION FROM SECTIONS WHERE SECTION_ID = A.SECTION_ID) as SECTION'),
        //         'A.class_code_id',
        //         'A.class_code',
        //         'A.credit_hrs',
        //         'A.class_status'
        //     ])
        //     ->where('a.class_code_id', $classcodeId)
        //     ->orderByDesc('a.class_code_id')
        //     ->get();

        $results = DB::table('main_class_codes as a')
            ->select([
                DB::raw('id'),
                'a.project_id',
                DB::raw('(select ifnull(project_short_name, project) from projects where project_id = a.project_id) as project'),
                'a.program_id',
                DB::raw('(select ifnull(program_short_name, program_name) from programs where program_id = a.program_id) as program'),
                DB::raw('(select ifnull(faculty_short_name, faculty) from faculties
                  where faculty_id = (select faculty_id from programs where program_id = a.program_id)) as faculty'),
                'a.semester_id',
                DB::raw('(select semester_name from semesters where semester_id = a.semester_id) as class'),
                'a.section_id',
                DB::raw('(select section from sections where section_id = a.section_id) as section'),
                'a.class_code_id',
                'a.class_code',
                'a.credit_hrs',
                'a.class_status'
            ])
            ->where('a.class_code_id', $classcodeId)
            ->orderByDesc('a.class_code_id')
            ->get();


        if ($results->count() > 0) {
            return response()->json([
                'fee_package_records' => $results,
                'status' => 200,
                'message' => 'Get Success Record'
            ]);
        } else {
            return response()->json([
                'fee_package_records' => $results,
                'status' => 200,
                'message' => 'Not Success Record'
            ]);
        }
    }

    public function GetFeePackageRecordsDetails($id)
    {
        $classCodeId = isset($id) ? $id : null;

        // $package_details_by_id = DB::table('CLASS_CODE_SEMESTER_FEE as a')
        //     ->select([
        //         DB::raw('id'),
        //         'class_code_id',
        //         'SEMESTER_ID',
        //         'INSTALLMENT_NO',
        //         'MONTH',
        //         'detail_account_id',
        //         'Amount',
        //         'Per_Course_Fee',
        //         'Per_Crhr_Fee',
        //         'TUITION_FEE',
        //         'SEMESTER_CHARGES',
        //         'EXAM_FEE',
        //         'CRHR_FLAG'
        //     ])
        //     ->where('class_code_id', $classCodeId)
        //     ->get();

        $package_details_by_id = DB::table('class_code_semester_fee as a')
            ->select([
                DB::raw('id'),
                'class_code_id',
                'semester_id',
                'installment_no',
                'month',
                'detail_account_id',
                'amount',
                'per_course_fee',
                'per_crhr_fee',
                'tuition_fee',
                'semester_charges',
                'exam_fee',
                'crhr_flag'
            ])
            ->where('class_code_id', $classCodeId)
            ->get();


        $semesters = DB::table('semesters')
            ->select('semester_name', 'semester_id')
            ->whereIn('semester_id', function ($query) use ($classCodeId) {
                $query->select('semester_id')
                    ->from('program_semesters')
                    ->where('semester_id', '>=', 0)
                    ->where('program_id', function ($subQuery) use ($classCodeId) {
                        $subQuery->select('program_id')
                            ->from('main_class_codes')
                            ->where('class_code_id', $classCodeId);
                    });
            })
            ->orderBy('semester_id')
            ->get();

        $accounts = DB::table('detail_chart_of_accounts')
            ->select('detail_account_title', 'detail_account_id')
            ->where('account_status', 'Active')
            ->whereIn('detail_account_id', function ($query) {
                $query->select('detail_account_id')
                    ->from('accounts_accessible_in_fee');
            })
            ->orderBy('detail_account_title')
            ->get();

        return view("student_center.batch_wise_fee_packages.batch_wise_fee_packages_details",  ['package_details_by_id' => $package_details_by_id, 'semesters' => $semesters, 'accounts' => $accounts, 'classCodeId' => $classCodeId]);
    }

    public function submitFeePackageRecords(Request $request)
    {
        dd($request->all());
        $fee_package_details = $request->input('fee_package_details');

        // foreach ($fee_package_details as $package) {
        //     DB::table('class_code_semester_fee')
        //         ->where('class_code_id', $package['class_code_id'])
        //         ->where('id', $package['row_id'])
        //         ->update([
        //             'semester_id' => $package['semester_id'],
        //             'installment_no' => $package['installment_no'],
        //             'month' => $package['month'],
        //             // 'month' => $package[date('d-M-y', strtotime('month'))],
        //             'detail_account_id' => $package['detail_account_id'],
        //             'amount' => $package['amount'],
        //             'per_course_fee' => $package['per_course_fee'],
        //             'per_crhr_fee' => $package['per_crhr_fee'],
        //             'tution_fee' => $package['tution_fee'],
        //             'semester_charges' => $package['semester_charges'],
        //             'exam_fee' => $package['exam_fee'],
        //             'crhr_flag' => $package['crhr_flag'],
        //         ]);
        // }

        foreach ($fee_package_details as $item) {

    $month = date('Y-m-d', strtotime($item['month'])); // convert month to Y-m-d

    DB::table('class_code_semester_fee')
        ->updateOrInsert(
            [
                'class_code_id' => $item['class_code_id'],
                'id' => $item['row_id'] // primary key or unique row identifier
            ],
            [
                'semester_id' => $item['semester_id'],
                'installment_no' => $item['installment_no'],
                'month' => $month,
                'detail_account_id' => $item['detail_account_id'],
                'amount' => $item['amount'],
                'per_course_fee' => $item['per_course_fee'] ?? 0,
                'per_crhr_fee' => $item['per_crhr_fee'] ?? 0,
                'tution_fee' => $item['tution_fee'] ?? 0,
                'semester_charges' => $item['semester_charges'] ?? 0,
                'exam_fee' => $item['exam_fee'] ?? 0,
                'crhr_flag' => $item['crhr_flag'] ?? 'Y',
                'updated_at' => now(),
                'updated_by' => auth()->user()->emp_id
            ]
        );
}


        return response()->json(['status' => 'success']);
    }

    public function deleteFeePackageRecordsRows(Request $request)
    {
        $rowIds = $request->input('rowIds');
        // dd($rowIds);
        if (empty($rowIds)) {
            return response()->json(['success' => false, 'message' => 'No Rows Provided.']);
        }

        try {
            $row_data = DB::table('class_code_semester_fee')->whereIn('id', $rowIds)->get();
            // dd($row_data);
            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Failed To Delete Rows.']);
        }
    }

    public function submitFeePackageRecordsAttachment(Request $request)
    {
        $class_code_file_attachment = [];
        if ($request->hasfile('class_code_file')) {
            foreach ($request->file('class_code_file') as $file) {
                $filename = now()->format('YmdHis') . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('students/batches/'), $filename);
                $class_code_file_attachment[] = $filename;
            }
        }

        $input_attachments = isset($class_code_file_attachment) ? json_encode($class_code_file_attachment) : null;

        $classCodeId = $request->class_code_id;
        $inputAttachments = $input_attachments;

        $record = DB::table('CLASS_CODE_ATTACHMENT')
            ->where('class_code_id', $classCodeId)
            ->first();

        if ($record) {
            DB::table('CLASS_CODE_ATTACHMENT')
                ->where('class_code_id', $classCodeId)
                ->update([
                    'class_code_file' => $inputAttachments,
                    'updated_at' => now(),
                    'updated_by' => auth()->user()->emp_id,
                ]);
        } else {
            DB::table('CLASS_CODE_ATTACHMENT')
                ->insert([
                    'class_code_id' => $classCodeId,
                    'class_code_file' => $inputAttachments,
                    'updated_at' => now(),
                    'created_by' => auth()->user()->emp_id,
                ]);
        }

        return back()->with('status_2', 'Your Attachments Uploaded Successfully');
    }

    public function studentDetailsVocher()
    {
        return view('student_center.student_details_voucher.student_details_voucher');
    }

    public function studentDetailsVocherPdf(Request $request)
    {

        // dd($request->all());
        $validator = Validator::make($request->all(), [
            'to_date' => 'required',
            'from_date' => 'required',
        ]);

        $from_date = date('Y-m-d', strtotime($request->from_date));
        $to_date = date('Y-m-d', strtotime($request->to_date));

        $check_monthlyfee = DB::table('student_bank_voucher_detail as a')
            ->select('a.voucher_no')
            // ->whereIn('a.voucher_no', function ($query) use ($from_date, $to_date) {
            //     $query->select('b.issued_voucher_no')
            //         ->from('transactions as b')
            //         ->whereBetween('b.transaction_date', [$from_date, $to_date]);
            // })
            ->groupBy('a.voucher_no')
            ->orderBy('a.voucher_no', 'ASC')
            ->get();

$check_monthlyfee = fetchLowercaseResults($check_monthlyfee);


        // $check_monthlyfee = DB::table('student_bank_voucher_detail as a')
        //     ->select('a.voucher_no')
        //     ->whereIn('a.voucher_no', function ($query) {
        //         $query->select('b.issued_voucher_no')
        //             ->from('transactions as b')
        //             // ->where('student_id', '!=', null)
        //             ->whereBetween('b.transaction_date', ['2023-07-01', '2023-07-02']);
        //     })
        //     ->groupBy('a.voucher_no')
        //     ->orderBy('a.voucher_no', 'ASC')->get();

        // dd($check_monthlyfee);

        foreach ($check_monthlyfee as $key => $val) {

            $id = $val->voucher_no;
            \Illuminate\Support\Facades\Config::set('tcpdf.page_orientation', 'L');
            $get_student_id = DB::table('student_bank_voucher_detail')->where('voucher_no', $id)->first();
$get_student_id = fetchLowercaseResults($get_student_id);

            $student_id = $get_student_id->student_id;
            $student_in = DB::select("select * from students_enrollment_report where student_id = '" . $student_id . "'");
$student_in = fetchLowercaseResults($student_in);

            $userinfo = session()->get('userinfo');
            $payment = DB::select("select * from student_bank_voucher_detail where voucher_no ='" . $id . "'");
$payment = fetchLowercaseResults($payment);

            $voucher_detail_get = DB::table('student_bank_voucher_detail')->where('voucher_no', $id)->get();
$voucher_detail_get = fetchLowercaseResults($payment);


            $type_short_name = "FV";
            $type = 'Fee';

            //PDF::reset();
            PDF::SetAuthor('Hamdard University');
            PDF::SetTitle('Student ' . $type . ' Voucher');
            PDF::SetSubject('Student ' . $type . ' Voucher');
            PDF::SetKeywords('TCPDF, PDF, example, test, guide');

            // remove default header/footer
            PDF::setPrintHeader(false);
            PDF::setPrintFooter(false);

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


            $logo = public_path("/assets/images/voucher_logo.jpg");

            PDF::Image($logo, -4, 0, 24, 23, 'PNG', '', 'T', false, 0, '', false, false, 0, false, false, false);

            // get the current page break margin
            $bMargin = PDF::getBreakMargin();
            $dates = date('Y-m-d', time());
            $auto_page_break = PDF::getAutoPageBreak();

            PDF::SetAutoPageBreak(false, 0);
            PDF::SetAutoPageBreak($auto_page_break, $bMargin);
            PDF::setPageMark();

            PDF::SetFont('helvetica', 'B', 8);
            PDF::Text(244, 9, "Hamdard University");
            PDF::SetFont('helvetica', '', 7.5);
            PDF::Text(244, 13, "Main Campus");

            PDF::Text(
                244,
                17,
                '' . (isset($student_in[0]->project_short_name) ? $student_in[0]->project_short_name : '') .
                    ' (' .
                    (isset($student_in[0]->faculty_short_name) ? $student_in[0]->faculty_short_name : '') .
                    ') - ' .
                    (isset($type_short_name) ? $type_short_name : '') .
                    ''
            );

            PDF::SetFont('helvetica', 'B', 8);
            PDF::Text(20, 9, "Hamdard University");
            PDF::SetFont('helvetica', '', 7.5);
            PDF::Text(20, 13, "Main Campus");

            PDF::Text(
                18,
                17,
                '' . (isset($student_in[0]->project_short_name) ? $student_in[0]->project_short_name : '') .
                    ' (' .
                    (isset($student_in[0]->faculty_short_name) ? $student_in[0]->faculty_short_name : '') .
                    ') - ' .
                    (isset($type_short_name) ? $type_short_name : '') .
                    ''
            );
            PDF::SetFont('helvetica', 'B', 8);
            PDF::Text(95, 9, "Hamdard University");
            PDF::SetFont('helvetica', '', 7.5);
            PDF::Text(95, 13, "Main Campus");

            PDF::Text(
                93,
                17,
                '' . (isset($student_in[0]->project_short_name) ? $student_in[0]->project_short_name : '') .
                    ' (' .
                    (isset($student_in[0]->faculty_short_name) ? $student_in[0]->faculty_short_name : '') .
                    ') - ' .
                    (isset($type_short_name) ? $type_short_name : '') .
                    ''
            );
            PDF::SetFont('helvetica', 'B', 8);
            PDF::Text(170, 9, "Hamdard University");
            PDF::SetFont('helvetica', '', 7.5);
            PDF::Text(170, 13, "Main Campus");

            PDF::Text(
                168,
                17,
                '' . (isset($student_in[0]->project_short_name) ? $student_in[0]->project_short_name : '') .
                    ' (' .
                    (isset($student_in[0]->faculty_short_name) ? $student_in[0]->faculty_short_name : '') .
                    ') - ' .
                    (isset($type_short_name) ? $type_short_name : '') .
                    ''
            );
            PDF::SetFont('helvetica', 'R', 8);
            PDF::Text(1, 24, "Acc# : ");
            PDF::Text(1, 33, "PV No : ");

            PDF::Text(20, 40, "Issued Date : " . (isset($payment[0]->issue_date) ? date('d-M-Y', strtotime($payment[0]->issue_date)) : 'N/A'));
            PDF::Text(20, 44, "Due Date     : " . (isset($payment[0]->due_date) ? date('d-M-Y', strtotime($payment[0]->due_date)) : 'N/A'));

            if (isset($payment[0]->bank_id)) {
                $get_acc_no = DB::table('detail_chart_of_accounts')->where('detail_account_id', $payment[0]->bank_id)->first();
                dd($get_acc_no);
                $get_acc_no = fetchLowercaseResults($get_acc_no);
                if ($get_acc_no) {
                    $acc_no = $get_acc_no->account_no;
                    $branch_name = $get_acc_no->branch_name;
                } else {
                    $acc_no = "";
                    $branch_name = "";
                }
            }

            PDF::SetFont('helvetica', 'B', 8);
            PDF::Text(18, 24, '' . isset($acc_no) ? $acc_no : '');
            PDF::Text(18, 28, '' . isset($branch_name) ? $branch_name : '');
            PDF::Text(18, 33, '' . isset($payment[0]->voucher_no));
            PDF::SetFont('helvetica', 'R', 8);
            PDF::Text(1, 50, "Payment Method:");
            PDF::Text(25, 50, '' . isset($payment[0]->payment_method));

            if (!empty($payment[0]->instrument_no)) {
                PDF::Text(1, 55, "Instrument No: ");
                PDF::Text(20, 55, $payment[0]->instrument_no);
            }

            if (!empty($payment[0]->instrument_bank)) {
                PDF::Text(1, 60, "Instrument Bank: ");
                PDF::Text(24, 60, $payment[0]->instrument_bank);
            }

            if (isset($payment[0]->general_remarks) && $payment[0]->general_remarks != null) {
                PDF::Text(1, 65, "General");
                PDF::Text(1, 70, "Remarks:  ");
                // Trial
                $x = 18;
                $y = 65;
                $maxWidth = 20;
                $maxHeight = 3;
                // Get the original text
                $text = $payment[0]->general_remarks;
                // Perform word wrapping
                $wrappedText = wordwrap($text, $maxWidth, "\n", true);
                // Split the wrapped text into an array of lines
                $lines = explode("\n", $wrappedText);
                // Output each line using Text() method with adjusted position
                foreach ($lines as $index => $line) {
                    $lineY = $y + ($index * $maxHeight);
                    PDF::Text($x, $lineY, $line);
                }
                // Trial
            }

            PDF::SetFont('helvetica', 'R', 8);
            PDF::Text(1, 75, "Batch : ");
            PDF::Text(1, 80, "Std-ID  : ");
            PDF::Text(1, 85, "Name  : ");

            PDF::Text(18, 75, '' . isset($student_in[0]->class_code));
            // PDF::Text(18, 80, '' . $student_in[0]->student_id);
            PDF::Text(18, 80, '' . (isset($student_in[0]->student_id) ? $student_in[0]->student_id : ''));
            PDF::Text(18, 85, '' . isset($student_in[0]->student_name));

            $designation = '';
            $designationN = '';

            $designation = '<table border="1" cellpadding="3">

            <tr style="font-size: 12px;background-color: #ECEFF1;">
            <td style="border: 1px solid black;width:205px;"><strong>Description</strong></td>
            <td style="border: 1px solid black;width:52px;"><strong>Amount</strong></td>

          </tr>';

            $i = 0;
            $test = 0;
            foreach ($voucher_detail_get as $od) {
                if (isset($od->detail_account_id)) {
                    $get_acc_title = DB::table('detail_chart_of_accounts')->where('detail_account_id', $od->detail_account_id)->first();
$get_acc_title = fetchLowercaseResults($get_acc_title);

                    $acc_title = $get_acc_title->detail_account_title;
                } else {
                    $acc_title = "";
                }

                $designation .= '<tr style="font-size: 10px;" >
            <td >' . $acc_title . '</td>
            <td>' . number_format($od->amount) . '</td>
            </tr>';
                $test += $od->amount;
                $i++;
            }
            $amountInWords = ucwords((new NumberFormatter('en_IN', NumberFormatter::SPELLOUT))->format($test));
            $designation .= "<tr><th style='font-weight:bold;font-size:8px' colspan='8' align='center'><b>Total Amount</b></th>

            <th style='font-weight:bold;font-size:8px' colspan='' align='center'><b>" . number_format($test) . "</b></th></tr>";
            $designation .= '<tr >
            <th style="font-weight:bold;font-size:9px;border-left: 1px solid black;border-bottom: 1px solid black;width: 100px;" align="center " > <b>Amount In Words</b> </th><th style="font-weight:bold;font-size:9px;border-right: 1px solid black;border-bottom: 1px solid black;width: 157px;" align="right">' . $amountInWords . '</th></tr>';
            $designation .= '</table>';
            PDF::writeHTMLCell(75, 75, 1, 90, $designation, 0, 0, 0, true, '', true);
            PDF::SetFont('helvetica', 'R', 8);
            $style7 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
            PDF::line(5, 194, 28, 194, $style7);
            $style8 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
            PDF::line(70, 194, 46, 194, $style8);
            PDF::SetFont('helvetica', 'B', 8);
            PDF::Text(5, 195, "Cashier's  Sign  ");
            PDF::Text(45, 195, "Depositor's  Sign ");
            PDF::SetFont('helvetica', 'R', 8);
            PDF::Text(5, 200, '' . "By  " . $userinfo->emp_name);

            $style7 = array('width' => 0.2, 'cap' => 'round', 'dash' => '2,2,2,2', 'phase' => 0, 'color' => array(0, 0, 0));
            PDF::line(75.5, 0, 95, 100004, $style7);

            //Close and output PDF document

            // ***************************************************************
            PDF::SetFont('helvetica', 'B', 8);
            PDF::Text(128, 2, "Office Copy");


            $logo = public_path("/assets/images/voucher_logo.jpg");

            PDF::Image($logo, 71, 0, 24, 23, 'PNG', '', 'T', false, 0, '', false, false, 0, false, false, false);
            // get the current page break margin
            $bMargin = PDF::getBreakMargin();
            $auto_page_break = PDF::getAutoPageBreak();
            PDF::SetAutoPageBreak(false, 0);
            PDF::SetAutoPageBreak($auto_page_break, $bMargin);
            PDF::setPageMark();
            PDF::SetFont('helvetica', 'B', 8);
            PDF::SetFont('helvetica', '', 8);
            PDF::SetFont('helvetica', 'R', 8);
            PDF::Text(76, 24, "Acc# : ");
            PDF::Text(76, 33, "PV No : ");

            PDF::SetFont('helvetica', 'R', 8);
            PDF::Text(98, 40, "Issued Date : " . (isset($payment[0]->issue_date) ? date('d-M-Y', strtotime($payment[0]->issue_date)) : 'N/A'));
            PDF::Text(98, 44, "Due Date     : " . (isset($payment[0]->due_date) ? date('d-M-Y', strtotime($payment[0]->due_date)) : 'N/A'));

            PDF::SetFont('helvetica', 'B', 8);
            PDF::Text(95, 24, isset($acc_no) ? $acc_no : '');
            PDF::Text(95, 28, '' . isset($branch_name) ? $branch_name : '');
            PDF::Text(95, 33, isset($payment[0]->voucher_no) ? $payment[0]->voucher_no : '');
            PDF::SetFont('helvetica', 'R', 8);
            PDF::SetFont('helvetica', 'R', 8);
            //        *****************Payment Method*******************************************
            PDF::SetFont('helvetica', 'R', 8);

            PDF::Text(76, 50, "Payment Method:");

            PDF::Text(99, 50, isset($payment[0]->payment_method) ? $payment[0]->payment_method : '');

            if (isset($payment[0]->instrument_no) && $payment[0]->instrument_no != null) {
                PDF::Text(76, 55, "Instrument No: ");
                PDF::Text(96, 55, '' . $payment[0]->instrument_no);
            }

            if (isset($payment[0]->instrument_bank) && $payment[0]->instrument_bank != null) {
                PDF::Text(76, 60, "Instrument Bank: ");
                PDF::Text(98, 60, '' . $payment[0]->instrument_bank);
            }

            if (isset($payment[0]->general_remarks) && $payment[0]->general_remarks != null) {
                PDF::Text(76, 65, "General");
                PDF::Text(76, 70, "Remarks: ");
                // Trial
                $x = 93;
                $y = 65;
                $maxWidth = 20;
                $maxHeight = 3;
                // Get the original text
                $text = $payment[0]->general_remarks;
                // Perform word wrapping
                $wrappedText = wordwrap($text, $maxWidth, "\n", true);
                // Split the wrapped text into an array of lines
                $lines = explode("\n", $wrappedText);
                // Output each line using Text() method with adjusted position
                foreach ($lines as $index => $line) {
                    $lineY = $y + ($index * $maxHeight);
                    PDF::Text($x, $lineY, $line);
                }
                // Trial
            }

            //        *************************************************
            PDF::SetFont('helvetica', 'R', 8);
            PDF::Text(76, 75, "Batch  : ");
            PDF::Text(76, 80, "Std-ID  : ");
            PDF::Text(76, 85, "Name  : ");
            PDF::SetFont('helvetica', 'R', 8);
            PDF::Text(93, 75, isset($student_in[0]->class_code) ? $student_in[0]->class_code : '');

            PDF::Text(93, 80, '' . (isset($student_in[0]->student_id) ? $student_in[0]->student_id : ''));

            PDF::Text(93, 85, '' . isset($student_in[0]->student_name) ? $student_in[0]->student_name : '');
            $designation = '';
            $designationN = '';
            $designation = '<table border="1" cellpadding="3">
            <tr style="font-size: 12px;background-color: #ECEFF1;">
            <td style="border: 1px solid black;width:205px;"><strong>Description</strong></td>
            <td style="border: 1px solid black;width:52px;"><strong>Amount</strong></td>
            </tr>';
            $i = 0;
            $test2 = 0;
            foreach ($voucher_detail_get as $od) {
                if (isset($od->detail_account_id)) {
                    $get_acc_title = DB::table('detail_chart_of_accounts')->where('detail_account_id', $od->detail_account_id)->first();
$get_acc_title = fetchLowercaseResults($get_acc_title);

                    $acc_title = $get_acc_title->detail_account_title;
                } else {
                    $acc_title = "";
                }
                $test2 += $od->amount;
                $designation .= '<tr style="font-size: 10px;" >
            <td >' . $acc_title . '</td>
            <td>' . number_format($od->amount) . '</td>
                        </tr>';
                $i++;
            }
            $designation .= "<tr><th style='font-weight:bold;font-size:8px' colspan='8' align='center'><b>Total Amount</b></th>
            <th style='font-weight:bold;font-size:8px' colspan='8' align='center'><b>" . number_format($test2) . "</b></th></tr>";
            $designation .= '<tr >
            <th style="font-weight:bold;font-size:9px;border-left: 1px solid black;border-bottom: 1px solid black;width: 100px;" align="center " > <b>Amount In Words</b> </th><th style="font-weight:bold;font-size:9px;border-right: 1px solid black;border-bottom: 1px solid black;width: 157px;" align="right">' . $amountInWords . '</th></tr>';
            $designation .= '</table>';
            PDF::writeHTMLCell(75, 75, 76, 90, $designation, 0, 0, 0, true, '', true);

            PDF::SetFont('helvetica', 'R', 8);
            $style9 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
            PDF::line(77, 194, 106, 194, $style9);
            $style10 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
            PDF::line(120, 194, 145, 194, $style10);

            PDF::SetFont('helvetica', 'B', 8);
            PDF::Text(76, 195, "Cashier's  Sign  ");

            PDF::SetFont('helvetica', 'B', 8);
            PDF::Text(120, 195, "Depositor's  Sign ");
            //
            PDF::SetFont('helvetica', 'R', 8);
            PDF::Text(76, 200, '' . "By  " . $userinfo->emp_name);

            $style7 = array('width' => 0.2, 'cap' => 'round', 'dash' => '2,2,2,2', 'phase' => 0, 'color' => array(0, 0, 0));
            PDF::line(150.5, 0, 150, 9000, $style7);
            // ***************************************************************
            PDF::SetFont('helvetica', 'B', 8);
            PDF::Text(203, 2, "Student File ");

            $logo = public_path("/assets/images/voucher_logo.jpg");

            PDF::Image($logo, 146, 0, 24, 23, 'JPG', '', 'T', false, 0, '', false, false, 0, false, false, false);
            // get the current page break margin
            $bMargin = PDF::getBreakMargin();

            $auto_page_break = PDF::getAutoPageBreak();

            PDF::SetAutoPageBreak(false, 0);
            PDF::SetAutoPageBreak($auto_page_break, $bMargin);
            PDF::setPageMark();
            PDF::SetFont('helvetica', 'B', 8);
            PDF::SetFont('helvetica', '', 8);
            PDF::SetFont('helvetica', 'R', 9);
            PDF::Text(151, 24, "Acc# : ");
            PDF::Text(151, 33, "PV No : ");

            PDF::SetFont('helvetica', 'R', 8);
            PDF::Text(178, 40, "Issued Date : " . (isset($payment[0]->issue_date) ? date('d-M-Y', strtotime($payment[0]->issue_date)) : 'N/A'));
            PDF::Text(178, 44, "Due Date     : " . (isset($payment[0]->due_date) ? date('d-M-Y', strtotime($payment[0]->due_date)) : 'N/A'));

            PDF::SetFont('helvetica', 'B', 8);
            PDF::Text(175, 24, '' . isset($acc_no) ? $acc_no : '');
            PDF::Text(175, 28, '' . isset($branch_name) ? $branch_name : '');
            PDF::Text(175, 33, '' . isset($payment[0]->voucher_no) ? $payment[0]->voucher_no : '');

            PDF::SetFont('helvetica', 'R', 8);
            PDF::SetFont('helvetica', 'R', 8);
            PDF::Text(151, 50, "Payment Method: ");
            PDF::Text(174, 50, '' . isset($payment[0]->payment_method) ? $payment[0]->payment_method : '');

            if (isset($payment[0]->instrument_no) && $payment[0]->instrument_no != null) {
                PDF::Text(151, 55, "Instrument No: ");
                PDF::Text(170, 55, '' . $payment[0]->instrument_no);
                PDF::Text(151, 60, "Instrument Bank: ");
                PDF::Text(173, 60, '' . $payment[0]->instrument_bank);
            }

            if (isset($payment[0]->general_remarks) && $payment[0]->general_remarks != null) {
                PDF::Text(151, 65, "General");
                PDF::Text(151, 70, "Remarks:  ");
                // Trial
                $x = 166;
                $y = 65;
                $maxWidth = 20;
                $maxHeight = 3;
                // Get the original text
                $text = $payment[0]->general_remarks;
                // Perform word wrapping
                $wrappedText = wordwrap($text, $maxWidth, "\n", true);
                // Split the wrapped text into an array of lines
                $lines = explode("\n", $wrappedText);
                // Output each line using Text() method with adjusted position
                foreach ($lines as $index => $line) {
                    $lineY = $y + ($index * $maxHeight);
                    PDF::Text($x, $lineY, $line);
                }
                // Trial
            }

            PDF::SetFont('helvetica', 'R', 9);
            PDF::Text(151, 75, "Batch  : ");
            PDF::Text(151, 80, "Std-ID  : ");
            PDF::Text(151, 85, "Name  : ");

            PDF::SetFont('helvetica', 'R', 8);
            PDF::Text(166, 75, '' . isset($student_in[0]->class_code) ? $student_in[0]->class_code : '');
            PDF::Text(166, 80, '' . (isset($student_in[0]->student_id) ? $student_in[0]->student_id : ''));

            PDF::Text(166, 85, '' . isset($student_in[0]->student_name) ? $student_in[0]->student_name : '');

            $designation = '';
            $designationN = '';

            $designation = '<table border="1" cellpadding="3">

            <tr style="font-size: 12px;background-color: #ECEFF1;">
            <td style="border: 1px solid black;width:205px;"><strong>Description</strong></td>
            <td style="border: 1px solid black;width:52px;"><strong>Amount</strong></td>

            </tr>';
            $i = 0;
            $test2 = 0;
            foreach ($voucher_detail_get as $od) {
                if (isset($od->detail_account_id)) {
                    $get_acc_title = DB::table('detail_chart_of_accounts')->where('detail_account_id', $od->detail_account_id)->first();
$get_acc_title = fetchLowercaseResults($get_acc_title);

                    $acc_title = $get_acc_title->detail_account_title;
                } else {
                    $acc_title = "";
                }
                $test2 += $od->amount;
                $designation .= '<tr style="font-size: 10px;" >
            <td >' . $acc_title . '</td>
            <td>' . number_format($od->amount) . '</td>
                        </tr>';
                $i++;
            }
            $designation .= "<tr><th style='font-weight:bold;font-size:8px' colspan='8' align='center'><b>Total Amount</b></th>
            <th style='font-weight:bold;font-size:8px' colspan='8' align='center'><b>" . number_format($test2) . "</b></th></tr>";
            $designation .= '<tr >
            <th style="font-weight:bold;font-size:9px;border-left: 1px solid black;border-bottom: 1px solid black;width: 100px;" align="center " > <b>Amount In Words</b> </th><th style="font-weight:bold;font-size:9px;border-right: 1px solid black;border-bottom: 1px solid black;width: 157px;" align="right">' . $amountInWords . '</th></tr>';
            $designation .= '</table>';
            PDF::writeHTMLCell(75, 75, 150.5, 90, $designation, 0, 0, 0, true, '', true);
            PDF::SetFont('helvetica', 'R', 8);
            $style22 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
            PDF::line(153, 194, 182, 194, $style22);
            $style27 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
            PDF::line(225, 194, 192, 194, $style27);
            PDF::SetFont('helvetica', 'B', 8);
            PDF::Text(151, 195, "Cashier's  Sign  ");
            PDF::SetFont('helvetica', 'B', 8);
            PDF::Text(192, 195, "Depositor's  Sign ");
            PDF::SetFont('helvetica', 'R', 8);
            PDF::Text(151, 200, '' . "By  " . $userinfo->emp_name);
            $style7 = array('width' => 0.1, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
            PDF::SetFont('helvetica', 'B', 8);

            PDF::Text(272, 2, "Student Copy");

            $logo = public_path("/assets/images/voucher_logo.jpg");

            PDF::Image($logo, 221, 0, 24, 23, 'JPG', '', 'T', false, 0, '', false, false, 0, false, false, false);
            // get the current page break margin
            $bMargin = PDF::getBreakMargin();
            $auto_page_break = PDF::getAutoPageBreak();
            PDF::SetAutoPageBreak(false, 0);
            PDF::SetAutoPageBreak($auto_page_break, $bMargin);
            PDF::setPageMark();
            PDF::SetFont('helvetica', 'B', 8);
            PDF::SetFont('helvetica', '', 8);
            PDF::SetFont('helvetica', 'R', 8);
            PDF::Text(226, 24, "Acc# : ");
            PDF::Text(226, 33, "PV No : ");
            PDF::SetFont('helvetica', 'R', 8);
            PDF::Text(241, 40, "Issued Date : " . (isset($payment[0]->issue_date) ? date('d-M-Y', strtotime($payment[0]->issue_date)) : 'N/A'));
            PDF::Text(241, 44, "Due Date     : " . (isset($payment[0]->due_date) ? date('d-M-Y', strtotime($payment[0]->due_date)) : 'N/A'));

            PDF::SetFont('helvetica', 'B', 8);
            PDF::Text(241, 24, '' . isset($acc_no) ? $acc_no : '');
            PDF::Text(241, 28, '' . isset($branch_name) ? $branch_name : '');
            PDF::Text(241, 33, '' . isset($payment[0]->voucher_no) ? $payment[0]->voucher_no : '');
            PDF::SetFont('helvetica', 'R', 8);

            //        *****************Payment Method*******************************************
            PDF::SetFont('helvetica', 'R', 8);
            PDF::Text(226, 50, "Payment Method: ");
            PDF::Text(249, 50, '' . isset($payment[0]->payment_method) ? $payment[0]->payment_method : '');

            if (isset($payment[0]->instrument_no) && isset($payment[0]->instrument_bank)) {
                if ($payment[0]->instrument_no != null) {
                    PDF::Text(226, 55, "Instrument No: ");
                    PDF::Text(245, 55, '' . $payment[0]->instrument_no);
                    PDF::Text(226, 60, "Instrument Bank: ");
                    PDF::Text(248, 60, '' . $payment[0]->instrument_bank);
                }
            }

            if (isset($payment[0]->general_remarks) && $payment[0]->general_remarks != null) {
                PDF::Text(226, 65, "General");
                PDF::Text(226, 70, "Remarks:  ");
                // Trial
                $x = 242;
                $y = 65;
                $maxWidth = 20;
                $maxHeight = 3;
                // Get the original text
                $text = $payment[0]->general_remarks;
                // Perform word wrapping
                $wrappedText = wordwrap($text, $maxWidth, "\n", true);
                // Split the wrapped text into an array of lines
                $lines = explode("\n", $wrappedText);
                // Output each line using Text() method with adjusted position
                foreach ($lines as $index => $line) {
                    $lineY = $y + ($index * $maxHeight);
                    PDF::Text($x, $lineY, $line);
                }
                // Trial
            }

            PDF::SetFont('helvetica', 'R', 8);
            PDF::Text(226, 75, "Batch : ");
            PDF::Text(226, 80, "Std-ID  : ");
            PDF::Text(226, 85, "Name  : ");

            PDF::SetFont('helvetica', 'R', 8);
            PDF::Text(242, 75, '' . isset($student_in[0]->class_code) ? $student_in[0]->class_code : '');
            // PDF::Text(242, 80, '' . $student_in[0]->student_id);
            PDF::Text(242, 80, '' . (isset($student_in[0]->student_id) ? $student_in[0]->student_id : ''));
            PDF::Text(242, 85, '' . isset($student_in[0]->student_name) ? $student_in[0]->student_name : '');

            $designation = '';
            $designationN = '';
            $designation = '<table border="1" cellpadding="3">
            <tr style="font-size: 12px;background-color: #ECEFF1;">
            <td style="border: 1px solid black;width:195px;" ><strong>Description</strong></td>
            <td style="border: 1px solid black;width:52px;" ><strong>Amount</strong></td>
            </tr>';

            $i = 0;
            $test4 = 0;
            foreach ($voucher_detail_get as $od) {
                if (isset($od->detail_account_id)) {
                    $get_acc_title = DB::table('detail_chart_of_accounts')->where('detail_account_id', $od->detail_account_id)->first();
$get_acc_title = fetchLowercaseResults($get_acc_title);

                    $acc_title = $get_acc_title->detail_account_title;
                } else {
                    $acc_title = "";
                }

                $test4 += $od->amount;
                $designation .= '<tr style="font-size: 10px;">
                <td >' . $acc_title . '</td>
                <td>' . number_format($od->amount) . '</td>
                        </tr>';
                $i++;
            }

            $designation .= "<tr><th style='font-weight:bold;font-size:8px' colspan='8' align='center'><b>Total Amount</b></th>
            <th style='font-weight:bold;font-size:8px' colspan='8' align='center'><b>" . number_format($test4) . "</b></th></tr>";
            $designation .= '<tr>
            <th style="font-weight:bold;font-size:9px;border-left: 1px solid black;border-bottom: 1px solid black;width: 100px;" align="center " > <b>Amount In Words</b> </th><th style="font-weight:bold;font-size:9px;border-right: 1px solid black;border-bottom: 1px solid black;width: 152px;" align="right">' . $amountInWords . '</th></tr>';
            $designation .= '</table>';
            PDF::writeHTMLCell(75, 75, 225, 90, $designation, 0, 0, 0, true, '', true);
            PDF::SetFont('helvetica', 'R', 8);
            $style28 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
            PDF::line(226, 194, 255, 194, $style28);
            $style16 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
            PDF::line(264, 194, 295, 194, $style16);
            PDF::SetFont('helvetica', 'B', 8);
            PDF::Text(226, 195, "Cashier's  Sign  ");
            PDF::SetFont('helvetica', 'B', 8);
            PDF::Text(264, 195, "Depositor's  Sign ");
            PDF::SetFont('helvetica', 'R', 8);
            PDF::Text(226, 200, '' . "By  " . $userinfo->emp_name);
            $style7 = array('width' => 0.2, 'cap' => 'round', 'dash' => '2,2,2,2', 'phase' => 0, 'color' => array(0, 0, 0));
            PDF::line(225, 0, 225, 15000, $style7);
        }

        PDF::Output('Student Detail Voucher.pdf', 'I');
    }
}
