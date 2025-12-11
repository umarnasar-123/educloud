<?php

namespace App\Http\Controllers\Accounts;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Redirect;

use Session;
use Illuminate\Support\Facades\Validator;
use Webklex\PDFMerger\Facades\PDFMergerFacade as PDFMerger;
use Elibyy\TCPDF\Facades\TCPDF as PDF;
use NumberFormatter;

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

    public function studentDetailsVocherPdf(Request $request){
    // 1. Validate Request (No change)
    $validator = Validator::make($request->all(), [
        'to_date' => 'required',
        'from_date' => 'required',
    ]);

    // (You may want to handle validation failure here, e.g., $validator->validate();)

    $from_date = date('Y-m-d', strtotime($request->from_date));
    $to_date = date('Y-m-d', strtotime($request->to_date));

    // --- Fetch University Name and Logo (No change) ---
    $university = DB::table('universities')->select('name', 'logo')->where('id', 1)->first();
    if (function_exists('fetchLowercaseResults')) {
        $university = fetchLowercaseResults($university);
    }
    $university_name = $university->name ?? 'University Name Missing';
    $logo = public_path($university->logo ?? '');
    // --- END FETCH ---

    // 2. Fetch Unique Vouchers (No change)
    $vouchers = DB::table('student_bank_voucher_detail as a')
        ->select('a.voucher_no')
        ->whereBetween('a.entry_date', [$from_date, $to_date])
        ->groupBy('a.voucher_no')
        ->orderBy('a.voucher_no', 'ASC')
        ->get();

    $vouchers = fetchLowercaseResults($vouchers);
    $userinfo = session()->get('userinfo'); // Fetched once
    $type_short_name = "STUDENT FEE VOCHER"; // Main Heading
    $type = 'Fee';

    // --- REVISED HORIZONTAL LAYOUT CONFIGURATION (A4 Portrait, Two Side-by-Side Vouchers) ---
    // Two copies side-by-side on a single A4 page
    $A4_WIDTH = 210;

    // New Horizontal Layout Parameters (total width 210mm)
    $LEFT_MARGIN = 5;       // 5mm margin from left edge
    $RIGHT_MARGIN = 5;      // 5mm margin from right edge
    $GAP = 5;               // 5mm gap between the two vouchers (for the cutter line)
    // (210 - 5 - 5 - 5) / 2 = 97.5mm per voucher box
    $VOUCHER_WIDTH = ($A4_WIDTH - $LEFT_MARGIN - $RIGHT_MARGIN - $GAP) / 2;

    // Fixed Voucher Dimensions
    $BOX_START_X_LEFT = $LEFT_MARGIN;
    $BOX_START_X_RIGHT = $LEFT_MARGIN + $VOUCHER_WIDTH + $GAP;
    $BOX_WIDTH = $VOUCHER_WIDTH;
    $BOX_HEIGHT = 136; // Keep the standard height, but we only draw one set of boxes on the page
    $BOX_START_Y = 10; // Start at 10mm top margin

    $CONTENT_MARGIN = 1.5; // Internal margin (reduced for narrower voucher)
    $CONTENT_WIDTH = $BOX_WIDTH - (2 * $CONTENT_MARGIN); // 97.5 - 3 = 94.5mm

    // Define Logo dimensions
    // ------------------------------------------------
    $LOGO_W = 20; // Increased from 15
    $LOGO_H = 16; // Increased from 12
    // ------------------------------------------------

    $columns = [];
    $titles = ['BANK COPY', 'STUDENT COPY'];
    $x_starts = [$BOX_START_X_LEFT, $BOX_START_X_RIGHT];

    foreach ($titles as $index => $title) {
        $box_x = $x_starts[$index];
        $col_config = ['title' => $title];

        // Core X/Y coordinates
        $col_config['box_x'] = $box_x;
        $col_config['box_y'] = $BOX_START_Y; // Same Y position for both
        $col_config['box_w'] = $BOX_WIDTH;
        $col_config['box_h'] = $BOX_HEIGHT;

        $col_config['content_x'] = $box_x + $CONTENT_MARGIN;
        $col_config['content_w'] = $CONTENT_WIDTH;

        // Logo and University Text Positioning
        $col_config['logo_x'] = $col_config['content_x'];
        $col_config['logo_w'] = $LOGO_W;
        $col_config['logo_h'] = $LOGO_H;

        $col_config['uni_text_x'] = $col_config['logo_x'] + $LOGO_W + 1; // 1mm gap
        $col_config['uni_text_w'] = $CONTENT_WIDTH - $LOGO_W - 1;

        $columns[] = $col_config;
    }

    // Separator line details (Vertical line in the middle of the 5mm gap)
    $VERTICAL_SEP_X = $LEFT_MARGIN + $VOUCHER_WIDTH + ($GAP / 2);
    // --- END OF REVISED LAYOUT CONFIGURATION ---

    // Define proportional widths for the two table columns (No change)
    $desc_width = '70%';
    $amount_width = '30%';
    $default_font_size = 8.5;
    $line_spacing = 4;

    // --- FUTURISTIC COLOR PALETTE (NON-BREAKING SPACES REMOVED HERE) ---
    $COLOR_PRIMARY = array(39, 55, 71); // Dark Slate/Navy
    $COLOR_ACCENT = array(0, 150, 255); // Electric Blue/Cyan
    $COLOR_LIGHT_BG = array(245, 248, 250); // Very Light Grey/Off-White
    $COLOR_DARK_TEXT = array(34, 49, 63); // Dark Text

    $border_style_dark = array('width' => 0.2, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => $COLOR_DARK_TEXT);
    $border_style_light = array('width' => 0.1, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => $COLOR_DARK_TEXT);

    // -----------------------------------------------------------------------------------------------------------------------
    // START OF VOUCHER LOOP
    // -----------------------------------------------------------------------------------------------------------------------
    foreach ($vouchers as $val) {
        $id = $val->voucher_no;

        // --- Data Fetching (No change) ---
        // CHANGED: Orientation to Portrait 'P'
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

        // Generate HTML Table Rows and Calculate Total (Done Once)
        $total_amount = 0;
        $rows_html = '';
        $row_count = 0;
        foreach ($voucher_detail_get as $od) {
            $title = $accountTitles[$od->detail_account_id] ?? "TUITION FEE INCOME";
            $amount = $od->amount ?? 0;
            $total_amount += $amount;
            // Add explicit text-align: left; to description cell
            $row_class = ($row_count % 2 == 0) ? 'body-row-even' : 'body-row-odd';
            $rows_html .= '<tr class="' . $row_class . '">
                                <td style="width:' . $desc_width . '; text-align: left;">' . htmlspecialchars($title) . '</td>
                                <td class="amount-col" style="width:' . $amount_width . ';">' . number_format($amount) . '</td>
                            </tr>';
            $row_count++;
        }

        // Make sure you have the NumberFormatter class available or mock it if you are in a minimal environment.
        $amountInWords = ucwords((new NumberFormatter('en_IN', NumberFormatter::SPELLOUT))->format($total_amount));

        // --- PDF Setup (No change) ---
        PDF::SetAuthor($university_name);
        PDF::SetTitle('Student ' . $type . ' Voucher');
        PDF::setPrintHeader(false);
        PDF::setPrintFooter(false);
        // Note: SetMargins will be ignored since we manually draw with PDF::Rect, but good practice to keep
        PDF::SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);
        PDF::SetAutoPageBreak(FALSE, PDF_MARGIN_BOTTOM);
        PDF::setImageScale(PDF_IMAGE_SCALE_RATIO);

        // Add one page per voucher ID
        PDF::AddPage();

        $bMargin = PDF::getBreakMargin();
        $auto_page_break = PDF::getAutoPageBreak();
        PDF::SetAutoPageBreak(false, 0);
        PDF::SetAutoPageBreak($auto_page_break, $bMargin);
        PDF::setPageMark();

        // -----------------------------------------------------------------------------------------------------------------------
        // PREPARE DATA/HTML FOR NEW BORDERED SECTIONS (E and F) (No change)
        // -----------------------------------------------------------------------------------------------------------------------

        // E. BASIC INFO BLOCK DATA
        $acc_no_val = $acc_no ?? '';
        $branch_name_val = $branch_name ?? '';
        $voucher_no_val = $main_payment->voucher_no ?? '';
        $issue_date_val = isset($main_payment->issue_date) ? date('d-M-Y', strtotime($main_payment->issue_date)) : '';
        $due_date_val = isset($main_payment->due_date) ? date('d-M-Y', strtotime($main_payment->due_date)) : '';
        $payment_val = $main_payment->payment_method ?? 'Voucher'; // Default to Voucher as per request
        $instrument_no_val = $main_payment->instrument_no ?? '';
        $instrument_bank_val = $main_payment->instrument_bank ?? '';
        $remarks_val = $main_payment->general_remarks ?? '';

        // Handle Instrument/Bank line
        $instrument_text = '';
        $full_instrument_text = "Instrument No: <span style='font-weight: bold;'></span> | Bank: <span style='font-weight: bold;'></span>"; // Base for empty values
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
                border: none; /* Removed individual cell borders */
                border-bottom: 0.1pt solid rgb(220, 220, 220); /* Light bottom line separator for rows */
            }
            .info-table tr:last-child td { border-bottom: none; } /* No border on last row */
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

        // Estmiated heights for blocks (Adjusted for tighter fit)
        $E_HEIGHT = 45;
        $F_HEIGHT = 20;

        // G. HTML Table (Fee Details) setup (No change)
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
                text-align: left; /* Explicitly align body content left */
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

        // Calculate estimated table height for PDF::writeHTMLCell (No change)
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
            $WATERMARK_SIZE = 30; // Slightly smaller watermark
            $alpha = 0.08;
            $wm_x = $col['box_x'] + ($col['box_w'] / 2) - ($WATERMARK_SIZE / 2);
            $wm_y = $col['box_y'] + ($col['box_h'] / 2) - ($WATERMARK_SIZE / 2);
            PDF::SetAlpha($alpha);
            PDF::Image($logo, $wm_x, $wm_y, $WATERMARK_SIZE, $WATERMARK_SIZE, '', '', 'M', false, 300, '', false, false, 0, false, false, false);
            PDF::SetAlpha(1); // Reset alpha

            // B. DRAW BORDER FRAME (Darker border)
            $border_style = $border_style_dark;
            // Use new BOX_WIDTH and BOX_HEIGHT
            PDF::Rect($col['box_x'], $col['box_y'], $col['box_w'], $col['box_h'], 'D', $border_style);

            // C. HEADER SECTION (Dark Shaded Block with White Text - Copy Title)
            $header_html = '<h4 style="text-align: center; color: white; margin: 0; padding: 0; line-height: 15px;">' . strtoupper($col['title']) . '</h4>';
            PDF::SetFillColor($COLOR_PRIMARY[0], $COLOR_PRIMARY[1], $COLOR_PRIMARY[2]);
            // Use dynamic box_y for Y start
            PDF::writeHTMLCell($col['box_w'] - 0.2, 7, $col['box_x'] + 0.1, $col['box_y'], $header_html, 1, 0, 1, true, 'C', true);
            PDF::SetFillColor(255, 255, 255); // Reset fill color
            PDF::SetTextColor(0, 0, 0); // Reset text color

            // ----------------------------------------------------------------------
            // D. REVISED HEADER HIERARCHY  (ADJUSTMENTS IMPLEMENTED HERE)
            // ----------------------------------------------------------------------

            // 1. Lift logo/header block slightly upper side (Change: +7 to +5)
            $y_header_start = $col['box_y'] + 5;
            $logo_y_pos = $y_header_start;

            // 2. Adjust University Name Position (Pull text down slightly for "too upper side" fix)
            $uni_text_y_pos = $logo_y_pos + 1;
            $text_x = $col['uni_text_x'];
            $text_w = $col['uni_text_w'];

            // 1. Logo Image (Now using new, larger dimensions)
            PDF::Image($logo, $col['logo_x'], $logo_y_pos, $col['logo_w'], $col['logo_h'], '', '', 'T', false, 0, '', false, false, 0, false, false, false);

            // 2. University Name (Primary/Dark Text - Bold)
            PDF::SetFont('helvetica', 'B', $default_font_size + 1.5);
            PDF::SetTextColor($COLOR_DARK_TEXT[0], $COLOR_DARK_TEXT[1], $COLOR_DARK_TEXT[2]);
            $uni_name_html = '<div style="text-align: left; font-size: ' . ($default_font_size + 1.5) . 'pt; font-weight: bold; line-height: 22px; color: rgb(' . $COLOR_DARK_TEXT[0] . ',' . $COLOR_DARK_TEXT[1] . ',' . $COLOR_DARK_TEXT[2] . ');">' . $university_name . '</div>';
            // Output University Name (5mm cell height)
            PDF::writeHTMLCell($text_w, 2, $text_x, $uni_text_y_pos, $uni_name_html, 0, 0, 0, true, 'L', true);

            // 3. Project Info (Muted Secondary Text - Remove gap between university name and project)
            PDF::SetFont('helvetica', 'R', $default_font_size - 0.5);
            PDF::SetTextColor(100, 100, 100); // Muted grey
            // Start Y exactly at the end of the 5mm university name cell: $uni_text_y_pos + 5
            $y_project = $uni_text_y_pos + 5; // MODIFIED: Removes gap by starting immediately after the 5mm cell
            $project_text = strtoupper($student->project ?? 'PROJECT N/A');
            // Output Project
            PDF::Text($text_x, $y_project, $project_text);

            // 4. Faculty Info (Muted Secondary Text - In the next line)
            $y_faculty = $y_project + 3.5; // 3.5mm below Project (Single line height)
            $faculty_text = strtoupper($student->faculty ?? 'FACULTY N/A');
            // Output Faculty
            PDF::Text($text_x, $y_faculty, $faculty_text);

            // 5. Main Heading (type_short_name) - Accent Color, Centered, Prominent BOX
            // USER REQUEST 3 (part 1): Add gap below header/faculty info
            $y_main_title = $y_faculty + 5.5; // Increased gap from 4mm to 5.5mm
            $title_box_h = 7; // Height of the title box
            PDF::SetFont('helvetica', 'B', $default_font_size + 2.5); // Larger and bolder
            $font_color_accent = 'rgb(' . $COLOR_ACCENT[0] . ',' . $COLOR_ACCENT[1] . ',' . $COLOR_ACCENT[2] . ')';

            // Text HTML with line-height for vertical centering
            $type_short_name_html = '<div style="text-align: center; line-height: ' . ($title_box_h - 1) . 'mm; font-size: ' . ($default_font_size + 2.5) . 'pt; font-weight: bold; color: ' . $font_color_accent . ';">' . $type_short_name . '</div>';

            // Output Main Title in a Bordered Box
            PDF::SetTextColor($COLOR_ACCENT[0], $COLOR_ACCENT[1], $COLOR_ACCENT[2]); // Set the accent color for the border
            PDF::writeHTMLCell(
                $col['content_w'],
                $title_box_h,
                $col['content_x'],
                $y_main_title,
                $type_short_name_html,
                1, // Border
                0, // Next line
                0, // Fill (no fill)
                true,
                'C', // Align H (Center)
                true // Align V (Middle - use line-height for better result)
            );

            // Reset Font and Color for subsequent blocks
            PDF::SetFont('helvetica', '', $default_font_size);
            PDF::SetTextColor(0, 0, 0);

            // ----------------------------------------------------------------------
            // E. BASIC INFO BLOCK
            // ----------------------------------------------------------------------
            // Start below the Main Title box
            // USER REQUEST 3 (part 2): Add gap below type_short_name box
            $y_block1_start = $y_main_title + $title_box_h + 3; // Increased gap from 1.5mm to 3mm
            PDF::writeHTMLCell($col['content_w'], $E_HEIGHT, $col['content_x'], $y_block1_start, $block_e_html, 1, 0, 0, true, 'L', true);
            $y_cursor_e_end = $y_block1_start + $E_HEIGHT + 0.5; // Estimated end Y (E_HEIGHT + top/bottom border thickness)

            // ----------------------------------------------------------------------
            // F. STUDENT INFO BLOCK
            // ----------------------------------------------------------------------
            // USER REQUEST 3 (part 3): Add gap between boxes (Block E and Block F)
            $y_cursor_f = $y_cursor_e_end + 3; // Increased gap from 1.5mm to 3mm
            PDF::writeHTMLCell($col['content_w'], $F_HEIGHT, $col['content_x'], $y_cursor_f, $block_f_html, 1, 0, 0, true, 'L', true);
            $y_cursor_f_end = $y_cursor_f + $F_HEIGHT + 0.5; // Update cursor position

            // ----------------------------------------------------------------------
            // G. HTML Table (Fee Details)
            // ----------------------------------------------------------------------
            // USER REQUEST 3 (part 4): Add gap between boxes (Block F and Table)
            $y_table_start = $y_cursor_f_end + 4.5; // Increased gap from 3mm to 4.5mm
            PDF::writeHTMLCell($col['content_w'], $table_h, $col['content_x'], $y_table_start, $htmlTable, 0, 0, 0, true, 'C', true);

            // ----------------------------------------------------------------------
            // H. Signatures (Accent Colored Lines)
            // ----------------------------------------------------------------------
            // Adjusted position to fit BOX_HEIGHT (136mm)
            $y_line_sign = $col['box_y'] + $col['box_h'] + 3; // 15mm from bottom edge
            $line_style = array('width' => 0.4, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => $COLOR_ACCENT);

            $SIG_W = 30; // Signature line width
            $SIG_GAP = $col['content_w'] - (2 * $SIG_W) - 1; // Remaining width for gap
            $SIG_C_X = $col['content_x']; // Cashier X start
            $SIG_D_START_X = $col['content_x'] + $SIG_W + $SIG_GAP; // Depositor X start

            // Cashier's Line
            PDF::line($SIG_C_X, $y_line_sign, $SIG_C_X + $SIG_W, $y_line_sign, $line_style);
            // Depositor's Line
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

            // 1. Separator line
            // Adjusted position to fit BOX_HEIGHT (136mm)
            $y_line_footer_sep = $col['box_y'] + $col['box_h'] + 10; // 7mm from bottom edge
            $thin_line_style_dark = array('width' => 0.2, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => $COLOR_DARK_TEXT);
            PDF::line($col['content_x'], $y_line_footer_sep, $col['content_x'] + $col['content_w'], $y_line_footer_sep, $thin_line_style_dark);

            // 2. Combined Footer Content
            $y_footer_start = $y_line_footer_sep + 0.5; // Start 0.5mm below the line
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

            // Draw the single, footer cell
            PDF::writeHTMLCell($col['content_w'], 6, $col['content_x'], $y_footer_start, $footer_html, 0, 0, 0, true, 'C', true);

        }

        // ----------------------------------------------------------------------
        // J. Vertical Separator Line (Dashed line between the two vouchers)
        // ----------------------------------------------------------------------
        $dash_style_vertical = array('width' => 0.4, 'cap' => 'round', 'dash' => '3,3,3,3', 'phase' => 0, 'color' => array(150, 150, 150));
        // Draw vertical line in the middle gap from top margin to the box bottom
        PDF::line($VERTICAL_SEP_X, $BOX_START_Y, $VERTICAL_SEP_X, $BOX_START_Y + $BOX_HEIGHT, $dash_style_vertical);
    }

    // Final Output
    PDF::Output('Student Fee Voucher.pdf', 'I');
}

    // public function studentDetailsVocherPdf(Request $request)
    // {
    //     $validator = Validator::make($request->all(), [
    //         'to_date' => 'required',
    //         'from_date' => 'required',
    //     ]);

    //     $from_date = date('Y-m-d', strtotime($request->from_date));
    //     $to_date = date('Y-m-d', strtotime($request->to_date));

    //     $check_monthlyfee = DB::table('student_bank_voucher_detail as a')
    //         ->select('a.voucher_no')
    //         ->whereBetween('a.entry_date', [$from_date, $to_date])
    //         ->groupBy('a.voucher_no')
    //         ->orderBy('a.voucher_no', 'ASC')
    //         ->get();

    //     $check_monthlyfee = fetchLowercaseResults($check_monthlyfee);

    //     foreach ($check_monthlyfee as $key => $val) {

    //         $id = $val->voucher_no;
    //         \Illuminate\Support\Facades\Config::set('tcpdf.page_orientation', 'L');
    //         $get_student_id = DB::table('student_bank_voucher_detail')->where('voucher_no', $id)->first();
    //         $get_student_id = fetchLowercaseResults($get_student_id);

    //         $student_id = $get_student_id->student_id;
    //         $student_in = DB::select("select * from students_enrollment_report where student_id = '" . $student_id . "'");
    //         $student_in = fetchLowercaseResults($student_in);

    //         $userinfo = session()->get('userinfo');
    //         $payment = DB::select("select * from student_bank_voucher_detail where voucher_no ='" . $id . "'");
    //         $payment = fetchLowercaseResults($payment);

    //         $voucher_detail_get = DB::table('student_bank_voucher_detail')->where('voucher_no', $id)->get();
    //         $voucher_detail_get = fetchLowercaseResults($payment);


    //         $type_short_name = "FV";
    //         $type = 'Fee';

    //         //PDF::reset();
    //         PDF::SetAuthor('Hamdard University');
    //         PDF::SetTitle('Student ' . $type . ' Voucher');
    //         PDF::SetSubject('Student ' . $type . ' Voucher');
    //         PDF::SetKeywords('TCPDF, PDF, example, test, guide');

    //         // remove default header/footer
    //         PDF::setPrintHeader(false);
    //         PDF::setPrintFooter(false);

    //         // set margins
    //         PDF::SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);
    //         // set auto page breaks
    //         PDF::SetAutoPageBreak(FALSE, PDF_MARGIN_BOTTOM);
    //         // set image scale factor
    //         PDF::setImageScale(PDF_IMAGE_SCALE_RATIO);
    //         // set font
    //         PDF::AddPage();
    //         PDF::SetFont('helvetica', 'B', 8);
    //         PDF::Text(55, 2, "Bank Copy");


    //         $logo = public_path("/assets/images/voucher_logo.jpg");

    //         PDF::Image($logo, -4, 0, 24, 23, 'PNG', '', 'T', false, 0, '', false, false, 0, false, false, false);

    //         // get the current page break margin
    //         $bMargin = PDF::getBreakMargin();
    //         $dates = date('Y-m-d', time());
    //         $auto_page_break = PDF::getAutoPageBreak();
    //         PDF::SetAutoPageBreak(false, 0);
    //         PDF::SetAutoPageBreak($auto_page_break, $bMargin);
    //         PDF::setPageMark();
    //         PDF::SetFont('helvetica', 'B', 8);
    //         PDF::Text(244, 9, "Hamdard University");
    //         PDF::SetFont('helvetica', '', 7.5);
    //         PDF::Text(244, 13, "Main Campus");
    //         PDF::Text(244, 17, '' . (isset($student_in[0]->project_short_name) ? $student_in[0]->project_short_name : '') . ' (' . (isset($student_in[0]->faculty_short_name) ? $student_in[0]->faculty_short_name : '') . ') - ' . (isset($type_short_name) ? $type_short_name : '') . '');
    //         PDF::SetFont('helvetica', 'B', 8);
    //         PDF::Text(20, 9, "Hamdard University");
    //         PDF::SetFont('helvetica', '', 7.5);
    //         PDF::Text(20, 13, "Main Campus");
    //         PDF::Text(18, 17, '' . (isset($student_in[0]->project_short_name) ? $student_in[0]->project_short_name : '') . ' (' . (isset($student_in[0]->faculty_short_name) ? $student_in[0]->faculty_short_name : '') . ') - ' . (isset($type_short_name) ? $type_short_name : '') . '');
    //         PDF::SetFont('helvetica', 'B', 8);
    //         PDF::Text(95, 9, "Hamdard University");
    //         PDF::SetFont('helvetica', '', 7.5);
    //         PDF::Text(95, 13, "Main Campus");
    //         PDF::Text(93, 17, '' . (isset($student_in[0]->project_short_name) ? $student_in[0]->project_short_name : '') . ' (' . (isset($student_in[0]->faculty_short_name) ? $student_in[0]->faculty_short_name : '') . ') - ' . (isset($type_short_name) ? $type_short_name : '') . '');
    //         PDF::SetFont('helvetica', 'B', 8);
    //         PDF::Text(170, 9, "Hamdard University");
    //         PDF::SetFont('helvetica', '', 7.5);
    //         PDF::Text(170, 13, "Main Campus");
    //         PDF::Text(168, 17, '' . (isset($student_in[0]->project_short_name) ? $student_in[0]->project_short_name : '') . ' (' . (isset($student_in[0]->faculty_short_name) ? $student_in[0]->faculty_short_name : '') . ') - ' . (isset($type_short_name) ? $type_short_name : '') . '');
    //         PDF::SetFont('helvetica', 'R', 8);
    //         PDF::Text(1, 24, "Acc# : ");
    //         PDF::Text(1, 33, "PV No : ");
    //         PDF::Text(20, 40, "Issued Date : " . (isset($payment[0]->issue_date) ? date('d-M-Y', strtotime($payment[0]->issue_date)) : 'N/A'));
    //         PDF::Text(20, 44, "Due Date     : " . (isset($payment[0]->due_date) ? date('d-M-Y', strtotime($payment[0]->due_date)) : 'N/A'));

    //         if (isset($payment[0]->bank_id)) {
    //             $get_acc_no = DB::table('detail_chart_of_accounts')->where('detail_account_id', $payment[0]->bank_id)->first();
    //             $get_acc_no = fetchLowercaseResults($get_acc_no);
    //             if ($get_acc_no) {
    //                 $acc_no = $get_acc_no->account_no;
    //                 $branch_name = $get_acc_no->branch_name;
    //             } else {
    //                 $acc_no = "";
    //                 $branch_name = "";
    //             }
    //         }

    //         PDF::SetFont('helvetica', 'B', 8);
    //         PDF::Text(18, 24, '' . isset($acc_no) ? $acc_no : '');
    //         PDF::Text(18, 28, '' . isset($branch_name) ? $branch_name : '');
    //         PDF::Text(18, 33, '' . isset($payment[0]->voucher_no));
    //         PDF::SetFont('helvetica', 'R', 8);
    //         PDF::Text(1, 50, "Payment Method:");
    //         PDF::Text(25, 50, '' . isset($payment[0]->payment_method));
    //         if (!empty($payment[0]->instrument_no)) {
    //             PDF::Text(1, 55, "Instrument No: ");
    //             PDF::Text(20, 55, $payment[0]->instrument_no);
    //         }
    //         if (!empty($payment[0]->instrument_bank)) {
    //             PDF::Text(1, 60, "Instrument Bank: ");
    //             PDF::Text(24, 60, $payment[0]->instrument_bank);
    //         }
    //         if (isset($payment[0]->general_remarks) && $payment[0]->general_remarks != null) {
    //             PDF::Text(1, 65, "General");
    //             PDF::Text(1, 70, "Remarks:  ");
    //             $x = 18;
    //             $y = 65;
    //             $maxWidth = 20;
    //             $maxHeight = 3;
    //             $text = $payment[0]->general_remarks;
    //             $wrappedText = wordwrap($text, $maxWidth, "\n", true);
    //             $lines = explode("\n", $wrappedText);
    //             foreach ($lines as $index => $line) {
    //                 $lineY = $y + ($index * $maxHeight);
    //                 PDF::Text($x, $lineY, $line);
    //             }
    //         }

    //         PDF::SetFont('helvetica', 'R', 8);
    //         PDF::Text(1, 75, "Batch : ");
    //         PDF::Text(1, 80, "Std-ID  : ");
    //         PDF::Text(1, 85, "Name  : ");

    //         PDF::Text(18, 75, '' . isset($student_in[0]->class_code));
    //         // PDF::Text(18, 80, '' . $student_in[0]->student_id);
    //         PDF::Text(18, 80, '' . (isset($student_in[0]->student_id) ? $student_in[0]->student_id : ''));
    //         PDF::Text(18, 85, '' . isset($student_in[0]->student_name));
    //         $designation = '';
    //         $designationN = '';

    //         // --- FIX START: Added thead and tbody tags ---
    //         $designation = '<table border="1" cellpadding="3">
    //             <thead>
    //             <tr style="font-size: 12px;background-color: #ECEFF1;">
    //             <td style="border: 1px solid black;width:205px;"><strong>Description</strong></td>
    //             <td style="border: 1px solid black;width:52px;"><strong>Amount</strong></td>
    //            </tr>
    //            </thead>
    //            <tbody>';
    //         // --- FIX END ---

    //         $i = 0;
    //         $test = 0;
    //         $detailAccountIds = array_filter(array_map(function ($od) {
    //             return $od->detail_account_id ?? null;
    //         }, $voucher_detail_get));
    //         $accountTitles = [];
    //         if (!empty($detailAccountIds)) {
    //             $accounts = DB::table('detail_chart_of_accounts')
    //                 ->whereIn('detail_account_id', $detailAccountIds)
    //                 ->get();
    //             $accounts = fetchLowercaseResults($accounts);
    //             foreach ($accounts as $account) {
    //                 $accountTitles[$account->detail_account_id] = $account->detail_account_title ?? '';
    //             }
    //         }

    //         foreach ($voucher_detail_get as $od) {
    //             $acc_title = '';
    //             if (!empty($od->detail_account_id) && isset($accountTitles[$od->detail_account_id])) {
    //                 $acc_title = $accountTitles[$od->detail_account_id];
    //             }
    //             $designation .= '<tr style="font-size: 10px;">
    //                 <td>' . htmlspecialchars($acc_title) . '</td>
    //                 <td>' . number_format($od->amount ?? 0) . '</td>
    //             </tr>';
    //             $test += $od->amount ?? 0;
    //             $i++;
    //         }
    //         $amountInWords = ucwords((new NumberFormatter('en_IN', NumberFormatter::SPELLOUT))->format($test));
    //         $designation .= "<tr><th style='font-weight:bold;font-size:8px' colspan='8' align='center'><b>Total Amount</b></th>
    //         <th style='font-weight:bold;font-size:8px' colspan='' align='center'><b>" . number_format($test) . "</b></th></tr>";
    //         $designation .= '<tr >
    //         <th style="font-weight:bold;font-size:9px;border-left: 1px solid black;border-bottom: 1px solid black;width: 100px;" align="center " > <b>Amount In Words</b> </th><th style="font-weight:bold;font-size:9px;border-right: 1px solid black;border-bottom: 1px solid black;width: 157px;" align="right">' . $amountInWords . '</th></tr>';

    //         // --- FIX START: Close tbody ---
    //         $designation .= '</tbody></table>';
    //         // --- FIX END ---

    //         PDF::writeHTMLCell(75, 75, 1, 90, $designation, 0, 0, 0, true, '', true);
    //         PDF::SetFont('helvetica', 'R', 8);
    //         $style7 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
    //         PDF::line(5, 194, 28, 194, $style7);
    //         $style8 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
    //         PDF::line(70, 194, 46, 194, $style8);
    //         PDF::SetFont('helvetica', 'B', 8);
    //         PDF::Text(5, 195, "Cashier's  Sign  ");
    //         PDF::Text(45, 195, "Depositor's  Sign ");
    //         PDF::SetFont('helvetica', 'R', 8);
    //         PDF::Text(5, 200, '' . "By  " . $userinfo->emp_name);
    //         $style7 = array('width' => 0.2, 'cap' => 'round', 'dash' => '2,2,2,2', 'phase' => 0, 'color' => array(0, 0, 0));
    //         PDF::line(75.5, 0, 95, 100004, $style7);
    //         PDF::SetFont('helvetica', 'B', 8);
    //         PDF::Text(128, 2, "Office Copy");
    //         $logo = public_path("/assets/images/voucher_logo.jpg");
    //         PDF::Image($logo, 71, 0, 24, 23, 'PNG', '', 'T', false, 0, '', false, false, 0, false, false, false);
    //         // get the current page break margin
    //         $bMargin = PDF::getBreakMargin();
    //         $auto_page_break = PDF::getAutoPageBreak();
    //         PDF::SetAutoPageBreak(false, 0);
    //         PDF::SetAutoPageBreak($auto_page_break, $bMargin);
    //         PDF::setPageMark();
    //         PDF::SetFont('helvetica', 'B', 8);
    //         PDF::SetFont('helvetica', '', 8);
    //         PDF::SetFont('helvetica', 'R', 8);
    //         PDF::Text(76, 24, "Acc# : ");
    //         PDF::Text(76, 33, "PV No : ");

    //         PDF::SetFont('helvetica', 'R', 8);
    //         PDF::Text(98, 40, "Issued Date : " . (isset($payment[0]->issue_date) ? date('d-M-Y', strtotime($payment[0]->issue_date)) : 'N/A'));
    //         PDF::Text(98, 44, "Due Date     : " . (isset($payment[0]->due_date) ? date('d-M-Y', strtotime($payment[0]->due_date)) : 'N/A'));

    //         PDF::SetFont('helvetica', 'B', 8);
    //         PDF::Text(95, 24, isset($acc_no) ? $acc_no : '');
    //         PDF::Text(95, 28, '' . isset($branch_name) ? $branch_name : '');
    //         PDF::Text(95, 33, isset($payment[0]->voucher_no) ? $payment[0]->voucher_no : '');
    //         PDF::SetFont('helvetica', 'R', 8);
    //         PDF::SetFont('helvetica', 'R', 8);
    //         PDF::SetFont('helvetica', 'R', 8);
    //         PDF::Text(76, 50, "Payment Method:");
    //         PDF::Text(99, 50, isset($payment[0]->payment_method) ? $payment[0]->payment_method : '');
    //         if (isset($payment[0]->instrument_no) && $payment[0]->instrument_no != null) {
    //             PDF::Text(76, 55, "Instrument No: ");
    //             PDF::Text(96, 55, '' . $payment[0]->instrument_no);
    //         }
    //         if (isset($payment[0]->instrument_bank) && $payment[0]->instrument_bank != null) {
    //             PDF::Text(76, 60, "Instrument Bank: ");
    //             PDF::Text(98, 60, '' . $payment[0]->instrument_bank);
    //         }
    //         if (isset($payment[0]->general_remarks) && $payment[0]->general_remarks != null) {
    //             PDF::Text(76, 65, "General");
    //             PDF::Text(76, 70, "Remarks: ");
    //             // Trial
    //             $x = 93;
    //             $y = 65;
    //             $maxWidth = 20;
    //             $maxHeight = 3;
    //             // Get the original text
    //             $text = $payment[0]->general_remarks;
    //             // Perform word wrapping
    //             $wrappedText = wordwrap($text, $maxWidth, "\n", true);
    //             // Split the wrapped text into an array of lines
    //             $lines = explode("\n", $wrappedText);
    //             // Output each line using Text() method with adjusted position
    //             foreach ($lines as $index => $line) {
    //                 $lineY = $y + ($index * $maxHeight);
    //                 PDF::Text($x, $lineY, $line);
    //             }
    //         }
    //         PDF::SetFont('helvetica', 'R', 8);
    //         PDF::Text(76, 75, "Batch  : ");
    //         PDF::Text(76, 80, "Std-ID  : ");
    //         PDF::Text(76, 85, "Name  : ");
    //         PDF::SetFont('helvetica', 'R', 8);
    //         PDF::Text(93, 75, isset($student_in[0]->class_code) ? $student_in[0]->class_code : '');
    //         PDF::Text(93, 80, '' . (isset($student_in[0]->student_id) ? $student_in[0]->student_id : ''));
    //         PDF::Text(93, 85, '' . isset($student_in[0]->student_name) ? $student_in[0]->student_name : '');
    //         $designation = '';
    //         $designationN = '';

    //         // --- FIX START: Added thead and tbody tags ---
    //         $designation = '<table border="1" cellpadding="3">
    //         <thead>
    //         <tr style="font-size: 12px;background-color: #ECEFF1;">
    //         <td style="border: 1px solid black;width:205px;"><strong>Description</strong></td>
    //         <td style="border: 1px solid black;width:52px;"><strong>Amount</strong></td>
    //         </tr>
    //         </thead>
    //         <tbody>';
    //         // --- FIX END ---

    //         $i = 0;
    //         $test2 = 0;
    //         foreach ($voucher_detail_get as $od) {
    //             $acc_title = "";
    //             if (isset($od->detail_account_id)) {
    //                 $get_acc_title = DB::table('detail_chart_of_accounts')
    //                     ->where('detail_account_id', $od->detail_account_id)
    //                     ->first();

    //                 if ($get_acc_title) {
    //                     $get_acc_title = fetchLowercaseResults($get_acc_title);
    //                     $acc_title = $get_acc_title->detail_account_title ?? "";
    //                 }
    //             }
    //             $test2 += $od->amount;
    //             $designation .= '<tr style="font-size: 10px;">
    //                 <td>' . $acc_title . '</td>
    //                 <td>' . number_format($od->amount) . '</td>
    //             </tr>';
    //             $i++;
    //         }

    //         $designation .= "<tr><th style='font-weight:bold;font-size:8px' colspan='8' align='center'><b>Total Amount</b></th>
    //         <th style='font-weight:bold;font-size:8px' colspan='8' align='center'><b>" . number_format($test2) . "</b></th></tr>";
    //         $designation .= '<tr >
    //         <th style="font-weight:bold;font-size:9px;border-left: 1px solid black;border-bottom: 1px solid black;width: 100px;" align="center " > <b>Amount In Words</b> </th><th style="font-weight:bold;font-size:9px;border-right: 1px solid black;border-bottom: 1px solid black;width: 157px;" align="right">' . $amountInWords . '</th></tr>';

    //         // --- FIX START: Close tbody ---
    //         $designation .= '</tbody></table>';
    //         // --- FIX END ---

    //         PDF::writeHTMLCell(75, 75, 76, 90, $designation, 0, 0, 0, true, '', true);
    //         PDF::SetFont('helvetica', 'R', 8);
    //         $style9 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
    //         PDF::line(77, 194, 106, 194, $style9);
    //         $style10 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
    //         PDF::line(120, 194, 145, 194, $style10);
    //         PDF::SetFont('helvetica', 'B', 8);
    //         PDF::Text(76, 195, "Cashier's  Sign  ");
    //         PDF::SetFont('helvetica', 'B', 8);
    //         PDF::Text(120, 195, "Depositor's  Sign ");
    //         PDF::SetFont('helvetica', 'R', 8);
    //         PDF::Text(76, 200, '' . "By  " . $userinfo->emp_name);
    //         $style7 = array('width' => 0.2, 'cap' => 'round', 'dash' => '2,2,2,2', 'phase' => 0, 'color' => array(0, 0, 0));
    //         PDF::line(150.5, 0, 150, 9000, $style7);
    //         PDF::SetFont('helvetica', 'B', 8);
    //         PDF::Text(203, 2, "Student File ");
    //         $logo = public_path("/assets/images/voucher_logo.jpg");
    //         PDF::Image($logo, 146, 0, 24, 23, 'JPG', '', 'T', false, 0, '', false, false, 0, false, false, false);
    //         $bMargin = PDF::getBreakMargin();
    //         $auto_page_break = PDF::getAutoPageBreak();
    //         PDF::SetAutoPageBreak(false, 0);
    //         PDF::SetAutoPageBreak($auto_page_break, $bMargin);
    //         PDF::setPageMark();
    //         PDF::SetFont('helvetica', 'B', 8);
    //         PDF::SetFont('helvetica', '', 8);
    //         PDF::SetFont('helvetica', 'R', 9);
    //         PDF::Text(151, 24, "Acc# : ");
    //         PDF::Text(151, 33, "PV No : ");
    //         PDF::SetFont('helvetica', 'R', 8);
    //         PDF::Text(178, 40, "Issued Date : " . (isset($payment[0]->issue_date) ? date('d-M-Y', strtotime($payment[0]->issue_date)) : 'N/A'));
    //         PDF::Text(178, 44, "Due Date     : " . (isset($payment[0]->due_date) ? date('d-M-Y', strtotime($payment[0]->due_date)) : 'N/A'));
    //         PDF::SetFont('helvetica', 'B', 8);
    //         PDF::Text(175, 24, '' . isset($acc_no) ? $acc_no : '');
    //         PDF::Text(175, 28, '' . isset($branch_name) ? $branch_name : '');
    //         PDF::Text(175, 33, '' . isset($payment[0]->voucher_no) ? $payment[0]->voucher_no : '');
    //         PDF::SetFont('helvetica', 'R', 8);
    //         PDF::SetFont('helvetica', 'R', 8);
    //         PDF::Text(151, 50, "Payment Method: ");
    //         PDF::Text(174, 50, '' . isset($payment[0]->payment_method) ? $payment[0]->payment_method : '');
    //         if (isset($payment[0]->instrument_no) && $payment[0]->instrument_no != null) {
    //             PDF::Text(151, 55, "Instrument No: ");
    //             PDF::Text(170, 55, '' . $payment[0]->instrument_no);
    //             PDF::Text(151, 60, "Instrument Bank: ");
    //             PDF::Text(173, 60, '' . $payment[0]->instrument_bank);
    //         }
    //         if (isset($payment[0]->general_remarks) && $payment[0]->general_remarks != null) {
    //             PDF::Text(151, 65, "General");
    //             PDF::Text(151, 70, "Remarks:  ");
    //             // Trial
    //             $x = 166;
    //             $y = 65;
    //             $maxWidth = 20;
    //             $maxHeight = 3;
    //             $text = $payment[0]->general_remarks;
    //             $wrappedText = wordwrap($text, $maxWidth, "\n", true);
    //             $lines = explode("\n", $wrappedText);
    //             foreach ($lines as $index => $line) {
    //                 $lineY = $y + ($index * $maxHeight);
    //                 PDF::Text($x, $lineY, $line);
    //             }
    //         }
    //         PDF::SetFont('helvetica', 'R', 9);
    //         PDF::Text(151, 75, "Batch  : ");
    //         PDF::Text(151, 80, "Std-ID  : ");
    //         PDF::Text(151, 85, "Name  : ");
    //         PDF::SetFont('helvetica', 'R', 8);
    //         PDF::Text(166, 75, '' . isset($student_in[0]->class_code) ? $student_in[0]->class_code : '');
    //         PDF::Text(166, 80, '' . (isset($student_in[0]->student_id) ? $student_in[0]->student_id : ''));
    //         PDF::Text(166, 85, '' . isset($student_in[0]->student_name) ? $student_in[0]->student_name : '');
    //         $designation = '';
    //         $designationN = '';

    //         // --- FIX START: Added thead and tbody tags ---
    //         $designation = '<table border="1" cellpadding="3">
    //         <thead>
    //         <tr style="font-size: 12px;background-color: #ECEFF1;">
    //         <td style="border: 1px solid black;width:205px;"><strong>Description</strong></td>
    //         <td style="border: 1px solid black;width:52px;"><strong>Amount</strong></td>
    //         </tr>
    //         </thead>
    //         <tbody>';
    //         // --- FIX END ---

    //         $i = 0;
    //         $test2 = 0;

    //         foreach ($voucher_detail_get as $od) {
    //             $acc_title = "";
    //             if (isset($od->detail_account_id)) {
    //                 $get_acc_title = DB::table('detail_chart_of_accounts')
    //                     ->where('detail_account_id', $od->detail_account_id)
    //                     ->first();

    //                 if ($get_acc_title) {
    //                     $get_acc_title = fetchLowercaseResults($get_acc_title);
    //                     $acc_title = $get_acc_title->detail_account_title ?? "";
    //                 }
    //             }
    //             $test2 += $od->amount;
    //             $designation .= '<tr style="font-size: 10px;">
    //                 <td>' . $acc_title . '</td>
    //                 <td>' . number_format($od->amount) . '</td>
    //             </tr>';
    //             $i++;
    //         }
    //         $designation .= "<tr><th style='font-weight:bold;font-size:8px' colspan='8' align='center'><b>Total Amount</b></th>
    //         <th style='font-weight:bold;font-size:8px' colspan='8' align='center'><b>" . number_format($test2) . "</b></th></tr>";
    //         $designation .= '<tr >
    //         <th style="font-weight:bold;font-size:9px;border-left: 1px solid black;border-bottom: 1px solid black;width: 100px;" align="center " > <b>Amount In Words</b> </th><th style="font-weight:bold;font-size:9px;border-right: 1px solid black;border-bottom: 1px solid black;width: 157px;" align="right">' . $amountInWords . '</th></tr>';

    //         // --- FIX START: Close tbody ---
    //         $designation .= '</tbody></table>';
    //         // --- FIX END ---

    //         PDF::writeHTMLCell(75, 75, 150.5, 90, $designation, 0, 0, 0, true, '', true);
    //         PDF::SetFont('helvetica', 'R', 8);
    //         $style22 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
    //         PDF::line(153, 194, 182, 194, $style22);
    //         $style27 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
    //         PDF::line(225, 194, 192, 194, $style27);
    //         PDF::SetFont('helvetica', 'B', 8);
    //         PDF::Text(151, 195, "Cashier's  Sign  ");
    //         PDF::SetFont('helvetica', 'B', 8);
    //         PDF::Text(192, 195, "Depositor's  Sign ");
    //         PDF::SetFont('helvetica', 'R', 8);
    //         PDF::Text(151, 200, '' . "By  " . $userinfo->emp_name);
    //         $style7 = array('width' => 0.1, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
    //         PDF::SetFont('helvetica', 'B', 8);
    //         PDF::Text(272, 2, "Student Copy");
    //         $logo = public_path("/assets/images/voucher_logo.jpg");
    //         PDF::Image($logo, 221, 0, 24, 23, 'JPG', '', 'T', false, 0, '', false, false, 0, false, false, false);
    //         $bMargin = PDF::getBreakMargin();
    //         $auto_page_break = PDF::getAutoPageBreak();
    //         PDF::SetAutoPageBreak(false, 0);
    //         PDF::SetAutoPageBreak($auto_page_break, $bMargin);
    //         PDF::setPageMark();
    //         PDF::SetFont('helvetica', 'B', 8);
    //         PDF::SetFont('helvetica', '', 8);
    //         PDF::SetFont('helvetica', 'R', 8);
    //         PDF::Text(226, 24, "Acc# : ");
    //         PDF::Text(226, 33, "PV No : ");
    //         PDF::SetFont('helvetica', 'R', 8);
    //         PDF::Text(241, 40, "Issued Date : " . (isset($payment[0]->issue_date) ? date('d-M-Y', strtotime($payment[0]->issue_date)) : 'N/A'));
    //         PDF::Text(241, 44, "Due Date     : " . (isset($payment[0]->due_date) ? date('d-M-Y', strtotime($payment[0]->due_date)) : 'N/A'));
    //         PDF::SetFont('helvetica', 'B', 8);
    //         PDF::Text(241, 24, '' . isset($acc_no) ? $acc_no : '');
    //         PDF::Text(241, 28, '' . isset($branch_name) ? $branch_name : '');
    //         PDF::Text(241, 33, '' . isset($payment[0]->voucher_no) ? $payment[0]->voucher_no : '');
    //         PDF::SetFont('helvetica', 'R', 8);
    //         PDF::SetFont('helvetica', 'R', 8);
    //         PDF::Text(226, 50, "Payment Method: ");
    //         PDF::Text(249, 50, '' . isset($payment[0]->payment_method) ? $payment[0]->payment_method : '');
    //         if (isset($payment[0]->instrument_no) && isset($payment[0]->instrument_bank)) {
    //             if ($payment[0]->instrument_no != null) {
    //                 PDF::Text(226, 55, "Instrument No: ");
    //                 PDF::Text(245, 55, '' . $payment[0]->instrument_no);
    //                 PDF::Text(226, 60, "Instrument Bank: ");
    //                 PDF::Text(248, 60, '' . $payment[0]->instrument_bank);
    //             }
    //         }
    //         if (isset($payment[0]->general_remarks) && $payment[0]->general_remarks != null) {
    //             PDF::Text(226, 65, "General");
    //             PDF::Text(226, 70, "Remarks:  ");
    //             $x = 242;
    //             $y = 65;
    //             $maxWidth = 20;
    //             $maxHeight = 3;
    //             $text = $payment[0]->general_remarks;
    //             $wrappedText = wordwrap($text, $maxWidth, "\n", true);
    //             $lines = explode("\n", $wrappedText);
    //             foreach ($lines as $index => $line) {
    //                 $lineY = $y + ($index * $maxHeight);
    //                 PDF::Text($x, $lineY, $line);
    //             }
    //         }
    //         PDF::SetFont('helvetica', 'R', 8);
    //         PDF::Text(226, 75, "Batch : ");
    //         PDF::Text(226, 80, "Std-ID  : ");
    //         PDF::Text(226, 85, "Name  : ");
    //         PDF::SetFont('helvetica', 'R', 8);
    //         PDF::Text(242, 75, '' . isset($student_in[0]->class_code) ? $student_in[0]->class_code : '');
    //         PDF::Text(242, 80, '' . (isset($student_in[0]->student_id) ? $student_in[0]->student_id : ''));
    //         PDF::Text(242, 85, '' . isset($student_in[0]->student_name) ? $student_in[0]->student_name : '');
    //         $designation = '';
    //         $designationN = '';

    //         // --- FIX START: Added thead and tbody tags ---
    //         $designation = '<table border="1" cellpadding="3">
    //         <thead>
    //         <tr style="font-size: 12px;background-color: #ECEFF1;">
    //         <td style="border: 1px solid black;width:195px;" ><strong>Description</strong></td>
    //         <td style="border: 1px solid black;width:52px;" ><strong>Amount</strong></td>
    //         </tr>
    //         </thead>
    //         <tbody>';

    //         $i = 0;
    //         $test4 = 0;
    //         foreach ($voucher_detail_get as $od) {
    //             $acc_title = "";
    //             if (isset($od->detail_account_id)) {
    //                 $get_acc_title = DB::table('detail_chart_of_accounts')
    //                     ->where('detail_account_id', $od->detail_account_id)
    //                     ->first();

    //                 if ($get_acc_title) {
    //                     $get_acc_title = fetchLowercaseResults($get_acc_title);
    //                     $acc_title = $get_acc_title->detail_account_title ?? "";
    //                 }
    //             }
    //             $test2 += $od->amount;
    //             $designation .= '<tr style="font-size: 10px;">
    //                 <td>' . $acc_title . '</td>
    //                 <td>' . number_format($od->amount) . '</td>
    //             </tr>';
    //             $i++;
    //         }
    //         $designation .= "<tr><th style='font-weight:bold;font-size:8px' colspan='8' align='center'><b>Total Amount</b></th>
    //         <th style='font-weight:bold;font-size:8px' colspan='8' align='center'><b>" . number_format($test4) . "</b></th></tr>";
    //         $designation .= '<tr>
    //         <th style="font-weight:bold;font-size:9px;border-left: 1px solid black;border-bottom: 1px solid black;width: 100px;" align="center " > <b>Amount In Words</b> </th><th style="font-weight:bold;font-size:9px;border-right: 1px solid black;border-bottom: 1px solid black;width: 152px;" align="right">' . $amountInWords . '</th></tr>';

    //         // --- FIX START: Close tbody ---
    //         $designation .= '</tbody></table>';
    //         // --- FIX END ---

    //         PDF::writeHTMLCell(75, 75, 225, 90, $designation, 0, 0, 0, true, '', true);
    //         PDF::SetFont('helvetica', 'R', 8);
    //         $style28 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
    //         PDF::line(226, 194, 255, 194, $style28);
    //         $style16 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
    //         PDF::line(264, 194, 295, 194, $style16);
    //         PDF::SetFont('helvetica', 'B', 8);
    //         PDF::Text(226, 195, "Cashier's  Sign  ");
    //         PDF::SetFont('helvetica', 'B', 8);
    //         PDF::Text(264, 195, "Depositor's  Sign ");
    //         PDF::SetFont('helvetica', 'R', 8);
    //         PDF::Text(226, 200, '' . "By  " . $userinfo->emp_name);
    //         $style7 = array('width' => 0.2, 'cap' => 'round', 'dash' => '2,2,2,2', 'phase' => 0, 'color' => array(0, 0, 0));
    //         PDF::line(225, 0, 225, 15000, $style7);
    //     }
    //     PDF::Output('Student Detail Voucher.pdf', 'I');
    // }

}
