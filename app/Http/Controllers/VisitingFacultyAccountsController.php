<?php

namespace App\Http\Controllers;

use Exception;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\Employee;
use Illuminate\Support\Facades\Auth;
use App\Models\Accounts\Finance\FinancialYear;
use Webklex\PDFMerger\Facades\PDFMergerFacade;
use Maatwebsite\Excel\Concerns\ToArray;
use Redirect;
use Session;
use DateTime;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class VisitingFacultyAccountsController extends Controller
{

    ///////////////  VISITING AND PERMANENT FACULTY INDUCTION  \\\\\\\\\\\\\\\\\\\\

    public function vpfi(Request $request)
    {
        $emp_id = $request->input('emp_id');

        $users = DB::table('employees')
            ->select('employees.*', 'emp_qualification.qualification')
            ->leftJoin('emp_qualification', 'emp_qualification.qualification_id', '=', 'employees.qualification_id')
            ->where('employees.emp_status', 'Active')->get();

        $gl_users = DB::table('gl_emp_info_payroll')->get();

        $emp_offering = DB::table('course_offering as co')
            ->select(
                'co.offer_id',
                'co.offer_type',
                'co.project_id',
                'p.program_id',
                'p.department_id',
                'p.program_short_name',
                'ad.department_code',
                'ad.department_name',
                'ad.faculty_code',
                'ad.faculty_name',
                'aou.project_code',
                'aou.project_name',
                'ai.institute_code',
                'ai.institute_name'
            )
            ->leftJoin('programs as p', 'p.program_id', '=', 'co.program_id')
            ->leftJoin('acc_department as ad', function ($join) {
                $join->whereColumn('ad.old_departments_id1', '=', 'p.department_id')
                    ->orWhereColumn('ad.old_departments_id2', '=', 'p.department_id')
                    ->orWhereColumn('ad.old_departments_id3', '=', 'p.department_id')
                    ->orWhereColumn('ad.old_departments_id4', '=', 'p.department_id')
                    ->orWhereColumn('ad.old_departments_id5', '=', 'p.department_id')
                    ->orWhereColumn('ad.old_departments_id6', '=', 'p.department_id')
                    ->orWhereColumn('ad.old_departments_id7', '=', 'p.department_id')
                    ->orWhereColumn('ad.old_departments_id8', '=', 'p.department_id')
                    ->orWhereColumn('ad.old_departments_id9', '=', 'p.department_id');
            })
            ->leftJoin('acc_operating_units as aou', 'aou.old_project_id', '=', 'co.project_id')
            ->leftJoin('acc_institute as ai', function ($join) {
                $join->on('ai.project_code', '=', 'aou.project_code')
                    ->on('ai.faculty_code', '=', 'ad.faculty_code');
            })
            ->get()
            ->toArray();

        foreach ($emp_offering as $key => $item) {
            $items = DB::table('course_offering_detail as cod')
                ->leftJoin('courses as c', 'cod.course_id', '=', 'c.course_id')
                ->select('cod.offer_no', 'cod.offer_id', 'cod.emp_id', 'c.course_id', 'c.course_code', 'c.course_title')
                ->whereNull('cod.result_status')
                ->where('cod.offer_id', $item->offer_id)
                // ->where('cod.emp_id', 1004612) 
                ->get();
            // $emp_offering[$key]->items = $items->toArray();

            if ($items->isNotEmpty()) {
                $emp_offering[$key]->items = $items->toArray();
            } else {
                unset($emp_offering[$key]);
            }
        }
        $emp_offering = array_values($emp_offering);

        // dd($emp_offering);



        $companies = DB::table('acc_companies')->get();
        $visiting_type = DB::table('acc_visiting_teacher_type')->where('status', 'Active')->get();

        $latestBudgetYear = DB::table('acc_financial_year')->where('status', 'Active')
            ->orderByDesc('id', 'desc')
            ->skip(1)
            ->first();
        // dd($latestBudgetYear);

        return view('accounts.finance.visiting_and_permanent_faculty_accounts.induction', compact(
            'users',
            'emp_offering',
            'companies',
            'gl_users',
            'visiting_type',
            'latestBudgetYear',
        ));
    }


    public function storeInduction(Request $request)
    {
        // dd($request->files);
        try {


            // $deliveryDate = array_filter($request->input('items'), function ($items) {
            //     return !empty($rfvfp['delivery_date']);
            // });


            // if (empty($deliveryDate)) {
            //     return response()->json([
            //         'status' => false,
            //         'message' => ['Delivery Date is Required! Please select Delivery Date in the table!']
            //     ]);
            // }

            $rules = [
                'vendor_id' => 'required',
            ];

            $customMessages = [
                'vendor_id.required' => 'The vendor is required.',
            ];

            $validator = Validator::make($request->all(), $rules, $customMessages);

            if ($validator->fails()) {
                return response()->json([
                    'status' => false,
                    'message' => $validator->errors()->all(),
                ]);
            }

            // Prepare form data
            $formData = [
                'posting_date' => $request->input('posting_date') ? Carbon::parse($request->input('posting_date'))->format('Y-m-d') : null,
                'company_code' => $request->input('company_code') ?: null,
                'vendor_id' => $request->input('vendor_id') ?: null,
                'type' => 'manual',
            ];

            // if (!$request->has('editfa') || $request->editfa !== 'edit_fa') {

            // } elseif ($request->has('editfa') && $request->editfa === 'edit_fa') {
            //     $fa_no = $request->input('fa_no');
            // }

            $id = DB::table('faculty_induction')->max('id');
            $id = ($id ?: 0) + 1;

            $uploadedFiles = [];
            $invoiceFileFound = false;

            if ($request->hasFile('files')) {
                $files = is_array($request->file('files')) ? $request->file('files') : [$request->file('files')];

                foreach ($files as $file) {
                    if (is_object($file)) {
                        $originalFileName = $file->getClientOriginalName();
                        $uploadPath = public_path('manual_financial_advice');
                        $date = date('dmY');
                        $timestamp = str_replace('.', '', microtime(true)); // Microsecond timestamp

                        if (preg_match('/cv/i', $originalFileName)) {
                            $customFileName = "induction_{$id}_cv_{$date}_{$timestamp}";
                            $invoiceFileFound = true;
                        } elseif (preg_match('/cnic/i', $originalFileName)) {
                            $customFileName = "induction_{$id}_cnic_{$date}_{$timestamp}";
                        } elseif (preg_match('/last[_]?degree/i', $originalFileName)) {
                            $customFileName = "induction_{$id}_last_degree_{$date}_{$timestamp}";
                        } else {
                            $customFileName = "induction_{$id}_otherdoc_{$date}_{$timestamp}";
                        }

                        $extension = $file->getClientOriginalExtension();
                        $fileName = "{$customFileName}.{$extension}";

                        $counter = 1;
                        while (file_exists($uploadPath . '/' . $fileName)) {
                            $fileName = "{$customFileName}_{$counter}.{$extension}";
                            $counter++;
                        }
                        $file->move($uploadPath, $fileName);
                        $uploadedFiles[] = $fileName;
                    }
                }

                if (!$request->has('editfa') || $request->editfa !== 'edit_fa') {
                    if (!$invoiceFileFound) {
                        return response()->json([
                            'status' => false,
                            'message' => ['Please upload an Invoice document that starts with "invoice"!']
                        ]);
                    }
                }
            }

            if (!$request->has('editfa') || $request->editfa !== 'edit_fa') {
                if (empty($uploadedFiles)) {
                    return response()->json([
                        'status' => false,
                        'message' => ['Document is Required! Please upload document.']
                    ]);
                }
            }

            $formData['created_by'] = Auth::user()->emp_id;
            $formData['created_at'] = Carbon::now();

            $formData['file'] = implode(',', $uploadedFiles);


            $instituteId = $request->input('institute_id');
            $projectId = $request->input('project_id');


            DB::beginTransaction();

            if ($request->has('data') && is_array($request->data)) {
                $filteredProducts = array_filter($request->data, function ($row) {
                    return count(array_filter($row)) > 0;
                });

                $insertedId = DB::table('faculty_induction')->insertGetId($formData);
                // dd($max);
                foreach ($filteredProducts as $index => $row) {
                    $tableData = $this->prepareTableData($row, $insertedId, $instituteId, $projectId);
                    if (!DB::table('faculty_induction_rate')->insert($tableData)) {
                        throw new \Exception('Failed to insert row ' . ($index + 1));
                    }
                }

            }

            DB::commit();

            return response()->json([
                'status' => true,
                'message' => 'Manual Financial Advice Successfully Created',
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => false,
                'message' => 'An unexpected error occurred: ' . $e->getMessage(),
            ]);
        }
    }

    /**
     * Prepare table data for insertion.
     * 
     * @param array $row
     * @param int $faId
     * @param int $instituteId
     * @param int $projectId
     * @return array
     */
    private function prepareTableData($row, $insertedId, $instituteId, $projectId)
    {
        return [
            'fa_id' => $insertedId,
            'gl_acc_code' => $row['gl_acc_code'] ?? null,
            'project_id' => $projectId,
            'institute_id' => $instituteId,
            'department_id' => $row['department_id'] ?? null,
            'item_code' => $row['item_code'] ?? null,
            'item' => $row['item'] ?? null,
            'measurement_of_unit_code' => $row['mou'] ?? null,
            // 'unit_price_before_sst' => (int) ($row['unit_price_before_sst'] ?? 0),
            // 'sst_rate' => $row['sst_rate'] ?? null,
            // 'wht_rate' => $row['wht_rate'] ?? null,
            'qty_price' => (int) ($row['unit_price_including_taxes'] ?? 0),
            'qty' => (int) ($row['qty'] ?? 0),
            'total_purchase_amount' => (int) ($row['total_purchased_amount'] ?? 0),
            'description' => $row['description'] ?? null,
            'invoice_no' => $row['invoice_no'] ?? null,
            'invoice_date' => $row['invoice_date'] ?? null,
            'delivery_date' => $row['delivery_date'] ?? null,
            'dc_no' => $row['dc_no'] ?? null,
            // 'sub_gl_acc' => $row['sub_gl_acc'] ?? null,
        ];
    }


    ///////////////   REQUEST FOR VISITING & PERMANENT FACULTY PAYMENT   \\\\\\\\\\\\\\\\\\\\

    public function rfvfp()
    {
        $companies = DB::table('acc_companies')->select('*')->get();
        $institute = DB::select('SELECT company_code, institute_code, institute_name, project_code,faculty_code FROM acc_institute');
        $visiting_type = DB::table('acc_visiting_teacher_type')->where('status', 'Active')->get();
        $institute_department_list = DB::table('acc_institute as i')
            ->select('i.company_code', 'i.institute_code', 'i.institute_name', 'd.department_code', 'd.department_name')
            ->leftJoin('acc_department as d', 'i.faculty_code', '=', 'd.faculty_code')
            ->get();
        $latestBudgetYear = DB::table('acc_financial_year')->where('status', 'Active')
            ->orderByDesc('id', 'DESC')
            ->skip(1)
            ->first();

        $offer_type = DB::select("
        SELECT year AS a, year AS b 
        FROM offer_types 
        ORDER BY TO_NUMBER(SUBSTR(year, -5)) ASC, sno ASC
    ");

        // $ser = DB::table('students_enrollment_report')->limit(1000)->get();
        // dd($ser);

        return view('accounts.finance.visiting_and_permanent_faculty_accounts.request_for_payment', compact('offer_type', 'companies', 'latestBudgetYear', 'institute', 'visiting_type', 'institute_department_list'));
    }

    public function fetchRecordsForRFVFP(Request $request)
    {

        // try {
        //     $emp_offering = DB::table('course_offering as co')
        //         ->select(
        //             'co.offer_id',
        //             'co.offer_type',
        //             'co.project_id',
        //             'p.program_id',
        //             'p.department_id',
        //             'p.program_short_name',
        //             'ad.department_code',
        //             'ad.department_name',
        //             'ad.faculty_code',
        //             'ad.faculty_name',
        //             'aou.project_code',
        //             'aou.project_name',
        //             'ai.institute_code',
        //             'ai.institute_name'
        //         )
        //         ->leftJoin('programs as p', 'p.program_id', '=', 'co.program_id')
        //         ->leftJoin('acc_department as ad', 'ad.old_departments_id1', '=', 'p.department_id')
        //         ->leftJoin('acc_operating_units as aou', 'aou.old_project_id', '=', 'co.project_id')
        //         ->leftJoin('acc_institute as ai', function ($join) {
        //             $join->on('ai.project_code', '=', 'aou.project_code')
        //                 ->on('ai.faculty_code', '=', 'ad.faculty_code');
        //         })
        //         ->get()
        //         ->toArray();
        // } catch (\Exception $e) {
        //     Log::error('Error fetching emp_offering data: ' . $e->getMessage());
        //     return response()->json(['error' => 'Failed to fetch emp_offering data'], 500);
        // }

        // foreach ($emp_offering as $key => $item) {
        //     try {
        //         $items = DB::table('course_offering_detail as cod')
        //             ->leftJoin('courses as c', 'cod.course_id', '=', 'c.course_id')
        //             ->leftJoin('student_course_registeration as scr', 'scr.offer_no', '=', 'cod.offer_no')
        //             ->leftJoin('student_attendance as sa', 'sa.offer_no', '=', 'cod.offer_no')
        //             ->select(
        //                 'cod.offer_no',
        //                 'cod.offer_id',
        //                 'cod.emp_id',
        //                 'c.course_id',
        //                 'c.course_code',
        //                 'c.course_title',
        //                 'c.credit_hrs as credit_hours',
        //                 DB::raw('COUNT(DISTINCT sa.attendance_date) as no_of_teacher_visits'),
        //                 DB::raw('COUNT(DISTINCT scr.student_id) as no_of_students')
        //             )
        //             ->where('cod.emp_id', 1004612)
        //             ->whereNull('cod.result_status')
        //             ->where('cod.offer_id', $item->offer_id)
        //             ->groupBy(
        //                 'cod.offer_no',
        //                 'cod.offer_id',
        //                 'cod.emp_id',
        //                 'c.course_id',
        //                 'c.course_code',
        //                 'c.course_title',
        //                 'c.credit_hrs'
        //             )
        //             ->get();

        //         if ($items->isNotEmpty()) {
        //             foreach ($items as $itemDetail) {
        //                 $itemDetail->total_hours = $itemDetail->credit_hours * 16;
        //             }
        //             $emp_offering[$key]->items = $items->toArray();
        //         } else {
        //             unset($emp_offering[$key]);
        //         }
        //     } catch (\Exception $e) {
        //         Log::error("Error fetching details for offer_id {$item->offer_id}: " . $e->getMessage());
        //         return response()->json(['error' => "Failed to fetch details for offer_id {$item->offer_id}"], 500);
        //     }
        // }


        $input = $request->all();
        $randnumber = rand() . now()->format('YmdHisv');
        // dd($randnumber);
        // dd($input);


        // $pay_from_date = $input['pay_from_date'];
        // $pay_to_date = $input['pay_to_date'];

        // $pay_from_date_formatted = Carbon::parse($pay_from_date)->format('Y-m-d');
        // $pay_to_date_formatted = Carbon::parse($pay_to_date)->format('Y-m-d');

        $add = '';
        $count = $input['count'];
        $comp_code = $input['comp_code'];
        $institute_code = $input['institute_code'];
        $project_code = $input['project_code'];
        $faculty_code = $input['faculty_code'];
        $offer_type = $input['offer_type'];
        $subgl = '';
        $expwht = '';
        $visiting_teacher_type = $input['visiting_teacher_type'];
        if ($visiting_teacher_type == "VF") {
            $subgl = DB::table('acc_assign_sub_gl_to_vt_type')
                ->where('visiting_teacher_type_code', $visiting_teacher_type)
                ->value('sub_gl_acc_code');

            if ($subgl) {
                $expwht = DB::table('acc_withholding_tr_detail')
                    ->where('sub_gl_acc_code', $subgl)
                    ->value('head_of_tax_section');
            }
        }


        $emp_offering = DB::table('course_offering as co')
            ->select(
                'co.offer_id',
                'co.offer_type',
                'co.project_id',
                'p.program_id',
                'p.department_id',
                'p.program_short_name',
                'ad.department_code',
                'ad.department_name',
                'ad.faculty_code',
                'ad.faculty_name',
                'aou.project_code',
                'aou.project_name',
                'ai.institute_code',
                'ai.institute_name',
                'cod.offer_no',
                'cod.emp_id',
                'c.course_id',
                'c.course_code',
                'c.course_title',
                'c.credit_hrs as credit_hours',
                'e.visiting_teacher_type_code',
                DB::raw('c.credit_hrs * 16 as total_hours'),
                DB::raw('
                (SELECT COUNT(DISTINCT sa.attendance_date)
                 FROM student_attendance sa 
                 WHERE sa.offer_no = cod.offer_no) as no_of_teacher_visits'),
                DB::raw('
                (SELECT COUNT(DISTINCT scr.student_id)
                 FROM student_course_registeration scr
                 WHERE scr.offer_no = cod.offer_no) as no_of_students')
            )
            ->leftJoin('course_offering_detail as cod', 'cod.offer_id', '=', 'co.offer_id')
            ->leftJoin('programs as p', 'p.program_id', '=', 'co.program_id')
            ->leftJoin('acc_department as ad', function ($join) {
                $join->whereColumn('ad.old_departments_id1', '=', 'p.department_id')
                    ->orWhereColumn('ad.old_departments_id2', '=', 'p.department_id')
                    ->orWhereColumn('ad.old_departments_id3', '=', 'p.department_id')
                    ->orWhereColumn('ad.old_departments_id4', '=', 'p.department_id')
                    ->orWhereColumn('ad.old_departments_id5', '=', 'p.department_id')
                    ->orWhereColumn('ad.old_departments_id6', '=', 'p.department_id')
                    ->orWhereColumn('ad.old_departments_id7', '=', 'p.department_id')
                    ->orWhereColumn('ad.old_departments_id8', '=', 'p.department_id')
                    ->orWhereColumn('ad.old_departments_id9', '=', 'p.department_id');
            })
            ->leftJoin('acc_operating_units as aou', 'aou.old_project_id', '=', 'co.project_id')
            ->leftJoin('acc_institute as ai', function ($join) {
                $join->on('ai.project_code', '=', 'aou.project_code')
                    ->whereColumn('ai.faculty_code', '=', 'ad.faculty_code');
            })
            ->leftJoin('courses as c', 'cod.course_id', '=', 'c.course_id')
            // ->leftJoin('student_course_registeration as scr', 'scr.offer_no', '=', 'cod.offer_no')
            // ->leftJoin('student_attendance as sa', 'sa.offer_no', '=', 'cod.offer_no')
            ->leftJoin('employees as e', 'e.emp_id', '=', 'cod.emp_id')
            // ->where('cod.emp_id', 1005911)
            ->when($institute_code, function ($query) use ($institute_code) {
                return $query->where('ai.institute_code', $institute_code);
            })
            ->when($visiting_teacher_type, function ($query) use ($visiting_teacher_type) {
                return $query->where('e.visiting_teacher_type_code', $visiting_teacher_type);
            })
            ->when($offer_type, function ($query) use ($offer_type) {
                return $query->where('co.offer_type', $offer_type);
            })
            ->groupBy(
                'co.offer_id',
                'co.offer_type',
                'co.project_id',
                'p.program_id',
                'p.department_id',
                'p.program_short_name',
                'ad.department_code',
                'ad.department_name',
                'ad.faculty_code',
                'ad.faculty_name',
                'aou.project_code',
                'aou.project_name',
                'ai.institute_code',
                'ai.institute_name',
                'cod.offer_no',
                'cod.emp_id',
                'c.course_id',
                'c.course_code',
                'c.course_title',
                'c.credit_hrs',
                'e.visiting_teacher_type_code'
            )
            ->orderBy('cod.emp_id', 'ASC')
            ->get()
            ->toArray();
        $emp_offering = array_values($emp_offering);

        // dd($emp_offering);


        foreach ($emp_offering as $index => $val) {
            $offerNo = $val->offer_no;

            $forviewResult = DB::table('course_offering as co')
                ->leftJoin('course_offering_detail as cod', 'cod.offer_id', '=', 'co.offer_id')
                ->select('co.offer_type', 'cod.course_id', 'cod.offer_no')
                ->where('cod.offer_no', $offerNo)
                ->first();

            $empId = $val->emp_id;
            $departmentName = $val->department_name;
            $departmentCode = $val->department_code;
            $prog_name = $val->program_short_name;
            $prog_id = $val->program_id;
            $courseId = $val->course_id;
            $courseCode = $val->course_code;
            $courseTitle = $val->course_title;
            $noOfTeacherVisits = $val->no_of_teacher_visits;
            $creditHours = $val->credit_hours;
            $maxHours = $val->total_hours;
            $noOfStudents = $val->no_of_students;
            $cnic = DB::table('employees')->where('emp_id', $empId)->value('nic');
            $emp_name = DB::table('employees')->where('emp_id', $empId)->value('emp_name');

            if ($visiting_teacher_type == "VF") {
                $accNo = DB::table('detail_chart_of_accounts')
                    ->selectRaw("REGEXP_SUBSTR(detail_account_title, '[0-9]{5}-[0-9]{7,8}-[0-9]+') AS extracted_value")
                    ->where('cnic', $cnic)
                    ->pluck('extracted_value')->first();
                // $accNo = DB::table('detail_chart_of_accounts')->where('cnic', $cnic)->value('account_no');
            } else {
                $accNo = DB::table('gl_emp_info_payroll')->where('emp_id', $empId)->value('account_no');
            }
            // dd($data);
            if ($expwht) {
                $filterOrNot = DB::table('acc_activetaxpayerlist_offbr_incometax')->where('sr_no', $empId)->exists();


                $wht_rate = DB::table('acc_withholding_tr_detail')
                    ->where('head_of_tax_section', $expwht)
                    ->where('vendor_type_code', 'VT02')
                    ->when(!$filterOrNot, function ($query) {
                        return $query->skip(1);
                    })
                    ->first(['tax_rate', 'tax_payer_status_code']);

                $taxpayer = DB::table('acc_tax_payer_status')
                    ->where('tax_payer_status_code', $wht_rate->tax_payer_status_code)
                    ->first(['tax_payer_status', 'tax_payer_status_code']);
            }

            // if($offerNo){
            //     $per_course_fee = DB::table('student_enrollment_report')->where('offer_no')
            // }

            $add .= '<tr>';
            $add .= '<td style="text-align:center; padding: 18px; border-radius: 8px !important;">';
            $add .= '<input type="checkbox" class="deleteRowbyCheckbox">';
            $add .= '</td>';
            $add .= '<td align="center" style="border-radius: 8px !important;">';
            $add .= '<input type="text" value="' . $count . '" style="width: 55px;" class="submitted form-control" disabled >';
            $add .= '</td>';
            $add .= '<td align="center" style="border-radius: 8px !important;">';
            $add .= '<input type="text" value="' . $val->emp_id . '" readonly name="rfvfp[' . $count . '][emp_id]" style="width: 95px;" class="submitted form-control">';
            $add .= '</td>';
            $add .= '<td align="center" style="border-radius: 8px !important;">';
            $add .= '<input type="text" value="' . $emp_name . '" readonly name="rfvfp[' . $count . '][emp_name]" class="submitted expened-text">';
            $add .= '</td>';
            $add .= '<td align="center" style="border-radius: 8px !important;">';
            $add .= '<input type="text" value="' . $cnic . '" readonly name="rfvfp[' . $count . '][cnic_no]" style="width: 182px;" class="submitted form-control">';
            $add .= '</td>';
            $add .= '<td align="center" style="border-radius: 8px !important;">';
            $add .= '<input type="text" value="' . $departmentName . '" readonly name="rfvfp[' . $count . '][department_name]" class="submitted expened-text">';
            $add .= '<div class="d-none">';
            $add .= '<input type="text" value="' . $departmentCode . '" name="rfvfp[' . $count . '][department_code]" class="submitted expened-text">';
            $add .= '</div>';
            $add .= '</td>';
            $add .= '<td align="center" style="border-radius: 8px !important;">';
            $add .= '<input type="text" value="' . $prog_name . '" readonly name="rfvfp[' . $count . '][program_name]" class="submitted expened-text">';
            $add .= '<div class="d-none">';
            $add .= '<input type="text" value="' . $prog_id . '" name="rfvfp[' . $count . '][program_id]" class="submitted expened-text">';
            $add .= '</div>';
            $add .= '</td>';
            $add .= '<td align="center" style="border-radius: 8px !important;">';
            $add .= '<input type="text" value="' . $offerNo . '" readonly name="rfvfp[' . $count . '][offer_no]" style="width: 80px;" class="submitted form-control">';
            $add .= '</td>';
            $add .= '<td align="center" style="border-radius: 8px !important;">';
            $add .= '<input type="text" value="' . $courseTitle . '" readonly name="rfvfp[' . $count . '][course_name]" class="submitted expened-text">';
            $add .= '<div class="d-none">';
            $add .= '<input type="text" value="' . $courseId . '" name="rfvfp[' . $count . '][course_id]" class="submitted expened-text">';
            $add .= '<input type="text" value="' . $courseCode . '" name="rfvfp[' . $count . '][course_code]" class="submitted expened-text">';
            $add .= '</div>';
            $add .= '</td>';
            $add .= '<td align="center" style="border-radius: 8px !important;">';
            $add .= '<input type="text" value="" name="rfvfp[' . $count . '][course_fee]" class="submitted expened-text input1">';
            $add .= '</td>';
            $add .= '<td align="center" style="border-radius: 8px !important;">';
            $add .= '<input type="text" value="' . $noOfTeacherVisits . '" readonly name="rfvfp[' . $count . '][no_of_teacher_visits]" style="width: 46px;" class="submitted form-control input2">';
            $add .= '</td>';
            $add .= '<td align="center" style="border-radius: 8px !important;">';
            $add .= '<input type="text" value="' . $creditHours . '" readonly name="rfvfp[' . $count . '][credit_hours]" style="width: 40px;" class="submitted form-control input3">';
            $add .= '</td>';
            $add .= '<td align="center" style="border-radius: 8px !important;">';
            $add .= '<input type="text" value="' . $maxHours . '" readonly name="rfvfp[' . $count . '][max_hrs]" style="width: 46px;" class="submitted form-control input4">';
            $add .= '</td>';
            $add .= '<td align="center" style="border-radius: 8px !important;">';
            $add .= '<input type="number" value="" name="rfvfp[' . $count . '][per_hour_rate]" style="width: 72px;" class="submitted form-control input5">';
            $add .= '</td>';
            $add .= '<td align="center" style="border-radius: 8px !important;">';
            $add .= '<input type="text" value="0" name="rfvfp[' . $count . '][paid_hours]" style="width: 46px;" class="submitted form-control input6">';
            $add .= '</td>';
            $add .= '<td align="center" style="border-radius: 8px !important;">';
            $add .= '<input type="text" readonly value="" name="rfvfp[' . $count . '][hours]" style="width: 54px;" class="submitted form-control input7">';
            $add .= '</td>';
            $add .= '<td align="center" style="border-radius: 8px !important;">';
            $add .= '<input type="text" readonly value="" name="rfvfp[' . $count . '][visiting_remuneration]" style="width: 140px;" class="submitted form-control input8">';
            $add .= '</td>';
            $add .= '<td align="center" style="border-radius: 8px !important;">';
            $add .= '<input type="number" name="rfvfp[' . $count . '][conveyance_per_day]" style="width: 72px;" class="submitted form-control input9">';
            $add .= '</td>';
            $add .= '<td align="center" style="border-radius: 8px !important;">';
            $add .= '<input type="text" readonly name="rfvfp[' . $count . '][conveyance_visit_amount]" style="width: 110px;" class="submitted form-control input10">';
            $add .= '</td>';
            $add .= '<td align="center" style="border-radius: 8px !important;">';
            $add .= '<input type="text" readonly name="rfvfp[' . $count . '][total_remuneration]" style="width: 140px;" class="submitted form-control input11">';
            $add .= '</td>';

            $add .= '<td align="center" style="border-radius: 8px !important;">';
            $add .= '<input type="text" value="' . $noOfStudents . '" readonly name="rfvfp[' . $count . '][no_of_students]" style="width: 58px;" class="submitted form-control">';
            $add .= '</td>';
            $wht_rate_value = (!empty($wht_rate->tax_rate)) ? $wht_rate->tax_rate : '0';
            $tax_payer_status_value = (!empty($taxpayer->tax_payer_status)) ? $taxpayer->tax_payer_status : 'N/A';
            $tax_payer_status_code_value = (!empty($taxpayer->tax_payer_status_code)) ? $taxpayer->tax_payer_status_code : '';

            $add .= '<td align="center" style="border-radius: 8px !important;">';
            if ($visiting_teacher_type != "PVF") {

                $add .= '<input type="text" readonly value="' . $wht_rate_value . '" name="rfvfp[' . $count . '][wht_rate]" style="width: 54px;" class="submitted form-control input12">';
            }
            $add .= '</td>';
            // dd(1);

            $add .= '<td align="center" style="border-radius: 8px !important;">';
            if ($visiting_teacher_type != "PVF") {

                $add .= '<input type="text" readonly name="rfvfp[' . $count . '][wht_amount]" style="width: 105px;" class="submitted form-control input13">';
            }
            $add .= '</td>';
            $add .= '<td align="center" style="border-radius: 8px !important;">';
            $add .= '<input type="text" readonly name="rfvfp[' . $count . '][net_payable]" style="width: 140px;" class="submitted form-control input14">';
            $add .= '</td>';
            $add .= '<td align="center" style="border-radius: 8px !important;">';
            $add .= '<input type="text" value="' . $accNo . '" readonly name="rfvfp[' . $count . '][account_no]" class="submitted expened-text">';
            $add .= '</td>';
            $add .= '<td align="center" style="border-radius: 8px !important;">';
            if ($visiting_teacher_type != "PVF") {
                $add .= '<input type="text" value="' . $tax_payer_status_value . '" readonly name="rfvfp[' . $count . '][tax_payer_status]" style="width: 108px;" class="submitted form-control">';
            }
            $add .= '<div class="d-none">';
            $add .= '<input type="text" value="' . $tax_payer_status_code_value . '" name="rfvfp[' . $count . '][tax_payer_status_code]"  class="submitted form-control">';
            $add .= '</div>';
            $add .= '</td>';
            $add .= '<td align="center" style="border-radius: 8px !important;">';
            if ($visiting_teacher_type != "PVF") {
                $add .= '<input type="file" name="rfvfp[' . $count . '][tax_payer_file]" accept=".pdf" class="submitted expened-text">';
            }
            $add .= '</td>';
            $add .= '<td align="center" style="border-radius: 8px !important;align-content: center">';
            $encodedOfferNo = base64_encode($offerNo);
            $add .= '<a href="/std/att/absent/present/for/rfvfp/' . $encodedOfferNo . '" target="_blank" class="view-attendance-button" style="padding: 6px 12px; background-color: #4CAF50; color: white; text-decoration: none; border-radius: 4px;">View Attendance</a>';
            $add .= '</td>';

            $add .= '<td align="center" style="border-radius: 8px !important;align-content: center">';
            if ($forviewResult) {
                $encodedOfferNoP = base64_encode($forviewResult->offer_no);
                $encodedCourseIdP = base64_encode($forviewResult->course_id);
                $encodedOfferTypeP = base64_encode($forviewResult->offer_type);

                $add .= '<a href="/print/non/obe/sheet/for/rfvfp/' . $encodedOfferNoP . '/' . $encodedCourseIdP . '/' . $encodedOfferTypeP . '" target="_blank" class="print-sheet-button" style="padding: 6px 12px; background-color: #4d50bc; color: white; text-decoration: none; border-radius: 4px;">View Sheet</a>';
            } else {
                $add .= '<p>No data found for the specified offer number.</p>';
            }
            $add .= '</td>';

            $add .= '</tr>';
            $count++;
        }

        return response()->json([

            'append_row' => $add,

        ]);

    }


    public function stdAttAbsentPresentForRfvfp(Request $request, $offer_no)
    {
        // Get user info from session
        $user = Session::get('userinfo');
        $emp_id = $user->emp_id;

        // Decode offer_no and get offer_no from request
        $offer_no = base64_decode($offer_no);
        // $offer_no = $request->offer_no;
        // dd($offer_no);

        // dd( $offer_no );
        $program_detail = DB::table('all_offerings')
            // ->join('departments','departments.department_id','=','all_offerings.department_id')
            ->join('projects', 'projects.project_id', '=', 'all_offerings.project_id')
            ->join('faculties', 'faculties.faculty_id', '=', 'all_offerings.faculty_id')
            ->join('faculties', 'faculties.faculty_id', '=', 'all_offerings.faculty_id')
            ->join('courses', 'courses.course_id', '=', 'all_offerings.course_id')
            ->select('all_offerings.*', 'projects.project', 'faculties.faculty', 'courses.course_code')
            ->where('all_offerings.offer_no', $offer_no)
            ->first();
        // dd($program_detail);
        $offer_type = DB::table('all_offerings')->where('offer_no', $offer_no)->pluck('offer_type')->first();
        //  dd( $year);
        // $offer_type  ='Spring-2025';
        list($season, $year) = explode('-', $offer_type);
        $year = (int) $year; // Convert year to integer

        // Check the condition
        if ($year >= 2025 || ($year == 2024 && $season == 'Fall')) {
            $response = true;
        } else {
            $response = false;
        }
        // dd($response);
        $attendanceData = DB::select("select
        a.student_id,
        (select initcap(student_name) from students_enrollment where student_id=a.student_id) as Student_name,
        to_char(b.attendance_Date,'DDMM') as Day,
        to_number(to_char(b.attendance_Date,'YYMMDD')) as for_order,
        a.course_id,
        a.offer_type,

        a.course_title,
        a.emp_id,
        a.teacher as lecturer,
        a.offer_no,
        a.offer_id,
        nvl(b.attendance_status,'-') as attendance_status,
        b.occurance,
        b.sessions,
        (select project from projects where project_id=(select project_id from all_offerings where offer_no=a.offer_no)) project,
        (select Faculty from faculties where faculty_id=(select faculty_id from all_offerings where offer_no=a.offer_no)) Faculty,
        (select department_name from departments where department_id=(select department_id from all_offerings where offer_no=a.offer_no)) as Department
        from student_course_Reg_report a,student_attendance b
        where a.offer_no=b.offer_no
        and a.student_id=b.student_id
        and a.offer_no='$offer_no'
         order by for_order,Student_name ASC");

        $headingData = DB::select("   SELECT
           b.occurance,
           TO_CHAR(b.attendance_Date, 'DDMM') AS Day,
           b.sessions
       FROM
           student_course_Reg_report a
       JOIN
           student_attendance b ON a.offer_no = b.offer_no
       WHERE
           a.offer_no = '$offer_no'
       GROUP BY
           b.occurance,b.attendance_Date, b.sessions
           order by b.attendance_Date");

        $sessions = DB::table('student_attendance')
            ->select(DB::raw("TO_CHAR(attendance_Date, 'DDMM') AS Day"), 'occurance', 'sessions')
            ->join('students_enrollment', 'students_enrollment.student_id', '=', 'student_attendance.student_id')
            ->where('offer_no', '=', $offer_no)
            ->groupBy('occurance', 'attendance_Date', 'offer_no', 'sessions')
            ->orderBy('attendance_Date')
            ->get()
            ->toArray();

        $unique_student_ids = array_values(array_unique(array_column($attendanceData, "student_id")));

        if (!empty($unique_student_ids)) {


            $no_of_rows = count($unique_student_ids);
            // $unique_days = array_values(array_unique(array_column($attendanceData, "day")));
            $unique_days = array_column($sessions, "day");
            $occurance = array_column($sessions, "occurance");
            $session = array_column($sessions, "sessions");
            $percentage = [];

            // dd($occurance);
            $no_of_cols = count($unique_days);
            $ranges_rows = array_chunk(range(0, $no_of_rows - 1), 30);
            $ranges_cols = array_chunk(range(0, $no_of_cols - 1), 38);
            // dd($ranges_rows);
            // dd($ranges_rows);
            $html = '';
            $count = 0;
            $attend = '';
            for ($i = 0; $i < count($ranges_rows); $i++) {


                for ($j = 0; $j < count($ranges_cols); $j++) {
                    $html .= '<table class="table-container"><thead><tr><th style="font-size:12px !important; ">SNO</th><th style="font-size:12px !important; ">Student ID</th>';
                    $html .= "<th style='font-size:12px !important;text-align:left !important'>Student Name</th>";
                    for ($k = 0; $k < count($ranges_cols[$j]); $k++) {
                        $unique_day = substr($unique_days[$ranges_cols[$j][$k]], 0, 2); // Extracting first 2 digits
                        $unique_month = substr($unique_days[$ranges_cols[$j][$k]], 2, 2); // Extracting last 2 digits
                        $html .= '<th>' . $unique_day . '<br>' . $unique_month . ' <br>' . $session[$ranges_cols[$j][$k]] . '</th>';
                    }
                    $total = 0; // Initialize a variable to store the total sum

                    for ($k = 0; $k < count($ranges_cols[$j]); $k++) {
                        // Convert the value to float and add it to the total
                        $total += floatval($session[$ranges_cols[$j][$k]]);
                    }

                    $html .= '<th style="padding-top:22px !important;">' . $total . '</th>';

                    $html .= '</tr></thead>';
                    for ($l = 0; $l < count($ranges_rows[$i]); $l++) {

                        $unique_id = $unique_student_ids[$ranges_rows[$i][$l]];
                        // dd($unique_id);
                        $sno = $ranges_rows[$i][$l] + 1;
                        $student_name = DB::table('students_enrollment')->where('student_id', $unique_id)->pluck('student_name')->first();
                        $html .= "<tbody><tr><td style='font-size:12px !important; '>" . $sno . "</td><td style='font-size:12px !important;;font-weight:500 '>" . $unique_id . "</td>";
                        $html .= "<td style='font-size:12px !important;text-align:left !important;font-weight:500 '>" . $student_name . "</td>";

                        if (!isset($percentage[$unique_id])) {
                            $percentage[$unique_id] = ['A' => 0, 'P' => 0, 'total' => 0, 'per' => 0, 'id' => $unique_id, 'name' => $student_name];

                        }

                        for ($k = 0; $k < count($ranges_cols[$j]); $k++) {

                            $days = $unique_days[$ranges_cols[$j][$k]];
                            $occurances = $occurance[$ranges_cols[$j][$k]];
                            $session_s = $session[$ranges_cols[$j][$k]];

                            $date = DateTime::createFromFormat('dm', $days);
                            $days_1 = strtoupper($date->format('m-d'));
                            // dd($days_1);

                            $db = DB::table('student_attendance')
                                ->where('attendance_date', 'LIKE', '%' . $days_1 . '%')
                                ->where('offer_no', $offer_no)
                                ->where('occurance', $occurances)
                                ->where('sessions', $session_s)
                                ->where('student_id', $unique_id)
                                ->first();

                            // dd($db);
                            // if (!$db) {
                            //     $html .= '<td></td>';

                            // } else {
                            //     foreach ($attendanceData as $index => $attendance) {
                            //         // dd($attendance);

                            //         if ($attendance->day === $days && $attendance->student_id === $unique_id && $attendance->occurance === $occurances && $attendance->sessions === $session_s) {
                            //             $attend = $attendance->attendance_status;
                            //             if ($attend === 'A') {

                            //                 $var = $percentage[$unique_id]['A'];
                            //                 $percentage[$unique_id]['A'] += 1;
                            //                 // dd($percentage[$unique_id]['A']);
                            //             } else  if ( $attend === 'P') {
                            //                 $var = $percentage[$unique_id]['P'];
                            //                 // dd($var);
                            //                 $percentage[$unique_id]['P'] += 1;
                            //             }

                            //             $total = $percentage[$unique_id]['total'];
                            //             $percentage[$unique_id]['total'] += 1;
                            //             $records= DB::table('individual_std_attendance_per')
                            //             ->where('offer_no',$offer_no)
                            //             ->where('student_id',$unique_id)
                            //             ->first();
                            //             $percentage[$unique_id]['per'] = $records->per;
                            //             $font_color = ($attend === 'A') ? 'red' : 'black'; // Set font color to red if attendance is 'A', otherwise black
                            //             $html .= '<td style="color: ' . $font_color . ';font-size:10px">' . $attend . '</td>';
                            //         }

                            //     }
                            // }
                            if ($response) {


                                if (!$db) {
                                    $html .= '<td style="color:red;font-size:10px">A</td>';
                                    $percentage[$unique_id]['A'] += 1;
                                    $percentage[$unique_id]['total'] += 1;

                                } else {
                                    foreach ($attendanceData as $index => $attendance) {
                                        // dd($attendance);

                                        if ($attendance->day === $days && $attendance->student_id === $unique_id && $attendance->occurance === $occurances && $attendance->sessions === $session_s) {
                                            $attend = $attendance->attendance_status;

                                            if ($attend === 'A') {

                                                $var = $percentage[$unique_id]['A'];
                                                $percentage[$unique_id]['A'] += 1;
                                                // dd($percentage[$unique_id]['A']);
                                            } else if ($attend === 'P') {
                                                $var = $percentage[$unique_id]['P'];
                                                // dd($var);
                                                $percentage[$unique_id]['P'] += 1;
                                            }

                                            $total = $percentage[$unique_id]['total'];
                                            $percentage[$unique_id]['total'] += 1;
                                            // $records=
                                            // $percentage[$unique_id]['per'] = $records->per;
                                            $font_color = ($attend === 'A') ? 'red' : 'black'; // Set font color to red if attendance is 'A', otherwise black
                                            $html .= '<td style="color: ' . $font_color . ';font-size:10px">' . $attend . '</td>';
                                        }

                                    }
                                    foreach ($percentage as $key => $value) {
                                        # code...
                                        $percentage[$unique_id]['per'] = round(($percentage[$unique_id]['P'] / $percentage[$unique_id]['total']) * 100);
                                    }
                                }

                            } else {
                                if (!$db) {
                                    $html .= '<td></td>';

                                } else {
                                    foreach ($attendanceData as $index => $attendance) {
                                        // dd($attendance);

                                        if ($attendance->day === $days && $attendance->student_id === $unique_id && $attendance->occurance === $occurances && $attendance->sessions === $session_s) {
                                            $attend = $attendance->attendance_status;
                                            if ($attend === 'A') {

                                                $var = $percentage[$unique_id]['A'];
                                                $percentage[$unique_id]['A'] += 1;
                                                // dd($percentage[$unique_id]['A']);
                                            } else if ($attend === 'P') {
                                                $var = $percentage[$unique_id]['P'];
                                                // dd($var);
                                                $percentage[$unique_id]['P'] += 1;
                                            }

                                            $total = $percentage[$unique_id]['total'];
                                            $percentage[$unique_id]['total'] += 1;
                                            $records = DB::table('individual_std_attendance_per')
                                                ->where('offer_no', $offer_no)
                                                ->where('student_id', $unique_id)
                                                ->first();
                                            $percentage[$unique_id]['per'] = $records->per;
                                            $font_color = ($attend === 'A') ? 'red' : 'black'; // Set font color to red if attendance is 'A', otherwise black
                                            $html .= '<td style="color: ' . $font_color . ';font-size:10px">' . $attend . '</td>';
                                        }

                                    }
                                }

                            }
                            $count = $k;

                        }
                        $html .= '</tr>';
                        // dd($html);
                    }
                    $html .= '</tbody></table>';
                    // if ($i != count($ranges_rows) - 1) {
                    $html .= '<div style="page-break-inside:avoid;page-break-after:always"></div>';

                    // }


                }

            }


            // dd($percentage);
            $data = [
                'pcv' => $html,
                'percentage' => $percentage,
                'programs' => $program_detail
            ];
            // dd($percentage);
            // dd(1);
            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('examination.templates.absent_present', $data)->setPaper('a4', 'landscape');


            return $pdf->stream('attendance.pdf');


        } else {

            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('examination.templates.not_found')->setPaper('a4', 'landscape');

            return $pdf->stream('attendance.pdf');

        }
    }

    public function printNonObeSheetForRfvfp(Request $request)
    {
        //         dd($request->all());
        $offer_no = base64_decode($request->offer_no);
        $course_id = base64_decode($request->course_id);
        $offer_type = base64_decode($request->offer_type);


        $program_detail = DB::table('all_offerings')
            //        ->join('projects','projects.project_id','=','all_offerings.project_id')
//        ->join('faculties','faculties.faculty_id','=','all_offerings.faculty_id')
//            ->join('programs','programs.faculty_id','=','faculties.faculty_id')
//            ->join('courses','courses.course_id','=','all_offerings.course_id')
//        ->select('all_offerings.*','projects.project','faculties.faculty','courses.course_code','programs.program_name as program')
            ->where('all_offerings.offer_no', $offer_no)
            ->where('all_offerings.course_id', $course_id)
            ->where('all_offerings.offer_type', $offer_type)

            ->first();
        //dd($program_detail );
        $program_detail = DB::table('all_offerings as ao')
            ->leftJoin('projects as pr', 'pr.project_id', '=', 'ao.project_id')
            ->leftJoin('faculties as f', 'f.faculty_id', '=', 'ao.faculty_id')
            ->leftJoin('programs as p', 'p.program_id', '=', 'ao.program_id')
            ->select('ao.*', 'f.faculty', 'p.program_name', 'pr.project')
            ->where('ao.offer_no', $offer_no)
            ->first();

        //        dd($active_offering);


        $course_name = DB::table('courses')
            ->select(DB::raw("course_code || ' ' || course_title as v_title, total_marks as v_total_marks"))
            ->where('course_id', function ($query) use ($offer_no) {
                $query->select('course_id')
                    ->from('course_offering_detail')
                    ->where('offer_no', $offer_no);
            })->first();

        $offer_types = $request->offer_type;
        $faculty = $program_detail->faculty;
        $course_title = $course_name->v_title;
        $lecturer = $program_detail->teacher;
        $project = $program_detail->project;
        $program = $program_detail->program_name;
        $expect = [
            '1741-2022',
            '1744-2022',
            '1729-2022',
            '1752-2022',
            '1028-2022',
            '1757-2022',
            '1750-2022',
            '1715-2022',
            '1740-2022',
            '1716-2022',
            '1912-2022',
            '1754-2022',
            '1734-2022',
            '1747-2022',
            '1749-2022'
        ];

        $absent = 0;
        $pass = 0;
        $fail = 0;
        $list = DB::select("
SELECT  sessional_exams.*, students_enrollment.student_name
FROM sessional_exams
JOIN students_enrollment ON students_enrollment.student_id = sessional_exams.student_id
WHERE offer_no = :offer_no
order by students_enrollment.student_name
",
            ['offer_no' => $offer_no]
        );


        //dd($list);
        $columns_of_sheet = DB::select("
        SELECT  sessional_exams_activities.sno,sessional_exams_activities.total_marks, sessional_exam_types.exam_title
        FROM sessional_exams_activities
        LEFT JOIN sessional_exam_types ON sessional_exam_types.sessional_exam_id = sessional_exams_activities.sessional_exam_id
WHERE sessional_exams_activities.offer_no = :offer_no ",
            ['offer_no' => $offer_no]
        );
        //        dd($columns_of_sheet);

        foreach ($columns_of_sheet as $offer) {
            // dd($offer);
            $examDate = DB::table('sessional_exams')->where('offer_no', $offer_no)
                ->where('course_id', $course_id)
                ->where('offer_no_sno', $offer->sno)
                ->value('exam_date');
            $offer->exam_date = Carbon::parse($examDate)->format('d-M-Y');
            ;
        }
        // dd($nonObeSheet);

        $unique_student_ids = array_values(array_unique(array_column($list, "student_id")));
        // dd($unique_student_ids);
//        dd($columns_of_sheet);

        foreach ($columns_of_sheet as $index => $item) {
            $count = DB::table('sessional_exams')->where('offer_no', $offer_no)->where('offer_no_sno', $item->sno)->count();
            if ($count <= 0) {
                //                dd($count);
//               dd($item);
                unset($columns_of_sheet[$index]);
            }
        }
        array_values($columns_of_sheet);
        $absent = [];
        //        dd($columns_of_sheet);

        $no_of_rows = count($unique_student_ids);
        $ranges_rows = array_chunk(range(0, $no_of_rows - 1), 27);
        $ranges_cols = array_chunk(range(0, count($columns_of_sheet) - 1), 10);
        //         dd($unique_student_ids);
        $html = '';
        $marks = [];
        $Absent = [];
        $class_code = 0;
        if ($unique_student_ids != null) {
            $getClassCode = $unique_student_ids[0];
            $classCodeCrieteria = DB::select("SELECT *
FROM CLASS_CODE_GRADE_CRIETERIA
WHERE
 CLASS_CODE_ID = (
    SELECT CLASS_CODE_ID
    FROM STUDENTS_ENROLLMENT
    WHERE STUDENT_ID = '$getClassCode'
)");

            $class_codeZeroIndex = $classCodeCrieteria[0]->class_code_id;
            $classCodeCrieteriaZeroIndex = DB::select("SELECT min_grade,max_grade FROM CLASS_CODE_GRADE_CRIETERIA WHERE CLASS_CODE_ID = '$class_codeZeroIndex'");
            // dd($classCodeCrieteriaZeroIndex);
// function isCloseToNextGrade($obtainedMarks, $grades) {
//     foreach ($grades as $grade) {
//         $maxGrade = floatval(intval($grade->max_grade));

            //         // Check if the difference is between 0.1 and 1.99

            //         if ($obtainedMarks > $maxGrade - 2 && $obtainedMarks <= $maxGrade - 1) {
//             return true;
//         }
//     }
//     return false;
// }

            function isCloseToNextGrade($obtainedMarks, $grades)
            {
                foreach ($grades as $grade) {
                    $maxGrade = floatval($grade->max_grade);

                    // Check if the difference is between 0.1 and 1.99
                    if ($obtainedMarks > $maxGrade - 2 && $obtainedMarks <= $maxGrade - 0.1) {
                        return true;
                    }
                }
                return false;
            }

            // function isCloseToNextGrade($obtainedMarks, $grades) {
//     foreach ($grades as $grade) {
//         $maxGrade = intval($grade->max_grade); // Ensure max_grade is a float value
// // dd($maxGrade);
//         // Check if the difference is between 0.1 and 1
//         $difference = $maxGrade - $obtainedMarks;
//         if ($difference >= 0.1 && $difference <= 1) {
//             return true;
//         }
//     }
//     return false;
// }

            // function isCloseToNextGrade($obtainedMarks, $grades) {
//     foreach ($grades as $grade) {
//         $minGrade = floatval($grade->min_grade); // Ensure min_grade is a float value
//         $maxGrade = floatval($grade->max_grade); // Ensure max_grade is a float value

            //         // Check if the difference with min_grade is between 0.1 and 1
//                                                 // 53.99-50 =3.99
//         $differenceWithMin = $obtainedMarks - ($maxGrade - $minGrade);
//         if ($differenceWithMin >= 0.1 && $differenceWithMin <= 1) {
//             return true;
//         }

            //         // Check if the difference with max_grade is between 0.1 and 1

            //     }

            //     return false;
// }


            // function isCloseToNextGrade($obtainedMarks, $grades) {
//     $counter = 0; // Initialize counter

            //     foreach ($grades as $grade) {
//         $counter++; // Increment counter for each iteration

            //         if ($counter == 4) { // Check on the 4th iteration
//             $maxGrade = intval($grade->min_grade); // Access the max_grade correctly
//             dd($maxGrade); // Output the value on the 4th iteration

            //             // Check if the difference is between 0.1 and 1
//             $difference = $maxGrade - $obtainedMarks;
//             if ($difference >= 0.1 && $difference <= 1) {
//                 return true;
//             }
//         }
//     }

            //     return false;
// }


            $students_with_grade = [];
            $grades = [];
            //            foreach ($classCodeCrieteria as $gradeObject) {
//                if (!in_array($gradeObject->grade, $grades)) {
//                    $grades[] = $gradeObject->grade;
//                    $students_with_grade[$gradeObject->grade] = 0;
//
//                }
//            }
            sort($grades);
            // dd($columns_of_sheet);
            usort($columns_of_sheet, function ($a, $b) {
                return strtotime($a->exam_date) - strtotime($b->exam_date);
            });
            // dd($grades);
            // dd($classCodeCrieteria);
            for ($i = 0; $i < count($ranges_rows); $i++) {


                for ($j = 0; $j < count($ranges_cols); $j++) {
                    $html .= '<table class="table-container"><thead><tr><th style="font-size:11.5px !important; ">SNO</th><th style="font-size:11.5px !important; ">Student ID</th>';
                    $html .= "<th style='font-size:11.5px !important;;text-align:left !important'>Student Name</th><th style='font-size:11.5px !important;'>Seat No</th>";
                    // dd($html);
                    for ($k = 0; $k < count($ranges_cols[$j]); $k++) {
                        if ($columns_of_sheet[$ranges_cols[$j][$k]]) {
                            $html .= '<th><span style="font-size:11.5px; font-weight:700;">' . $columns_of_sheet[$ranges_cols[$j][$k]]->exam_title . '</span><br><br><span>' . $columns_of_sheet[$ranges_cols[$j][$k]]->exam_date . '</span> <br><br><span style="font-size:11.5px; font-weight:700;">' . $columns_of_sheet[$ranges_cols[$j][$k]]->total_marks . '</span></th>';

                        }
                    }

                    for ($l = 0; $l < count($ranges_rows[$i]); $l++) {
                        $student_id = $unique_student_ids[$ranges_rows[$i][$l]];
                        $student_name = DB::table('students_enrollment')->where('student_id', $student_id)->pluck('student_name')->first();
                        $sno = $ranges_rows[$i][$l] + 1;
                        if (!isset($marks[$student_id])) {
                            // dd($student_id);
                            $marks[$student_id] = [
                                'total' => 0,
                                'obt' => 0
                            ];
                            // dd($marks);
                        }

                        $seat_no = DB::select("
                    SELECT ROUND(P + A) || '-' || P || '-' || per as seat FROM individual_std_attendance_per WHERE student_id = :student_id AND offer_no = :offer_no
                    ",
                            [
                                'offer_no' => $offer_no,
                                'student_id' => $student_id
                            ]
                        );
                        // dd($seat_no);
                        $seat = isset($seat_no[0]->seat) ?? '';
                        $html .= "<tbody><tr><td style='font-size:11.5px !important; '>" . $sno . "</td><td style='font-size:11.5px !important; '><b>" . $student_id . "</b></td>";
                        $html .= "<td style='font-size:11.5px !important;text-align:left !important '><b>" . $student_name . "</b></td>";
                        $html .= "<td style='font-size:11.5px !important; '>" . $seat . "</td>";

                        for ($k = 0; $k < count($ranges_cols[$j]); $k++) {
                            foreach ($list as $entry) {
                                //                                     dd($entry);
                                if ($entry->student_id === $student_id && $entry->offer_no_sno === $columns_of_sheet[$ranges_cols[$j][$k]]->sno) {
                                    //                                     dd($entry);
                                    if ($entry->sessional_exam_id == 7 && $entry->obtained_marks === null) {
                                        //                                        dd($entry);
                                        $Absent[$entry->student_id] = $entry->offer_no_sno;
                                    }
                                    if ($entry->sessional_exam_id == 9 && $entry->obtained_marks === null) {
                                        //                                        dd($entry);
                                        $Absent[$entry->student_id] = $entry->offer_no_sno;
                                    }
                                    if (isset($entry->obtained_marks)) {
                                        // dd($marks[$student_id]['total']);
                                        $obt = $marks[$student_id]['obt'];
                                        $marks[$student_id]['obt'] = $obt + $entry->obtained_marks;

                                        $html .= '<td style="font-size:11.5px; ">' . $entry->obtained_marks . '</td>';

                                    } else {
                                        $html .= '<td style="color:red ;font-size:11.5px;">A</td>';

                                    }
                                    $tot = $marks[$student_id]['total'];
                                    $marks[$student_id]['total'] = $tot + $entry->total_marks;

                                }

                            }
                        }

                    }
                    $html .= '</tr></tbody></table>';
                    $html .= '<div style="page-break-inside:avoid;page-break-after:always"></div>';


                }
            }

            for ($i = 0; $i < count($ranges_rows); $i++) {


                for ($j = 0; $j < 1; $j++) {
                    $html .= '<table class="table-container"><thead><tr><th style="font-size:11.5px !important;border-bottom:0px !important ">SNO</th><th style="font-size:11.5px !important;border-bottom:0px !important  ">Student ID</th>';
                    $html .= "<th style='font-size:11.5px !important;border-bottom:0px !important;text-align:left !important '>Student Name</th><th style='font-size:11.5px !important;border-bottom:0px !important '>Seat No</th><th style='font-size:11.5px !important;' colspan='5'>Exam Summary</th>";
                    $html .= "<tr><th style='font-size:11.5px !important;' colspan='4'></th>";
                    $html .= "<th style='font-size:11.5px !important;'>Obt</th><th style='font-size:11.5px !important;'>Total</th><th style='font-size:11.5px !important;'>Grd</th><th style='font-size:11.5px !important;'>GPA</th><th style='font-size:11.5px !important;'>RES</th><tr>";
                    // dd($html);

                    for ($l = 0; $l < count($ranges_rows[$i]); $l++) {

                        //                    for ($l = 0; $l < count($ranges_rows[$i]); $l++) {
                        $student_id = $unique_student_ids[$ranges_rows[$i][$l]];
                        $student_name = DB::table('students_enrollment')->where('student_id', $student_id)->pluck('student_name')->first();
                        $sno = $ranges_rows[$i][$l] + 1;
                        $seat_no = DB::select("
                    SELECT ROUND(P + A) || '-' || P || '-' || per as seat FROM individual_std_attendance_per WHERE student_id = :student_id AND offer_no = :offer_no
                    ",
                            [
                                'offer_no' => $offer_no,
                                'student_id' => $student_id
                            ]
                        );
                        // dd($seat_no);
                        $seat = isset($seat_no[0]->seat) ?? '';
                        $html .= "<tbody><tr><td style='font-size:11.5px !important; '>" . $sno . "</td><td style='font-size:11.5px !important; '><b>" . $student_id . "</b></td>";
                        $html .= "<td style='font-size:11.5px !important;;text-align:left !important '><b>" . $student_name . "</b></td>";
                        $html .= "<td style='font-size:11.5px !important; '>" . $seat . "</td>";

                        $totalObtMarks = round($marks[$student_id]['obt']) != null ? round($marks[$student_id]['obt']) : 0;

                        $totalMarks = round($marks[$student_id]['total']);
                        $check = array_search($student_id, $expect);

                        if ($check == true) {
                            //dd(1);
                            $gpa = DB::select("SELECT GPA,GRADE,CLASS_CODE_ID
        FROM CLASS_CODE_GRADE_CRIETERIA
        WHERE CLASS_CODE_ID = 3073
        AND '$totalObtMarks'/'$totalMarks'*100 BETWEEN MIN_GRADE AND MAX_GRADE
        ");
                        } else {
                            //dd($student_id);
                            $gpa = DB::select("SELECT GPA,GRADE,CLASS_CODE_ID
        FROM CLASS_CODE_GRADE_CRIETERIA
        WHERE '$totalObtMarks'/'$totalMarks'*100 BETWEEN MIN_GRADE AND MAX_GRADE
        AND CLASS_CODE_ID = (
            SELECT CLASS_CODE_ID
            FROM STUDENTS_ENROLLMENT
            WHERE STUDENT_ID = '$student_id'
        )");
                        }
                        //dd($check);
//                        dd($gpa);


                        //                         dd($gpa,$gpa[0]->grade);

                        //                        if($l == 14)
//                        {
                        //dd($gpa);
//                        }
                        // dd($gpa);
                        if (isset($gpa[0]->grade)) {
                            $class_code = $gpa[0]->class_code_id;
                            //                            dd(1);
                            $color = $gpa[0]->grade == 'F' ? 'red' : 'black';
                            $grade = $gpa[0]->grade;
                            $gpa = $gpa[0]->gpa;
                        } else {
                            $color = 'red';
                            $grade = 'A';
                            $gpa = 0;
                        }

                        if (isCloseToNextGrade($totalObtMarks, $classCodeCrieteriaZeroIndex)) {
                            $color = '#8B0000'; // Apply blue color
                            $textDecoration = 'underline'; // Apply underline
                        } else {
                            $color = 'black'; // Default color
                            $textDecoration = 'none'; // Default style
                        }
                        //
                        // $html .= "<td style='font-size:11.5px !important; 'style='font-size:11.5px !important;color:$color '>" . $totalObtMarks . "</td>";
                        $html .= "<td style='font-size:11.5px !important; color:$color; text-decoration:$textDecoration;'>" . $totalObtMarks . "</td>";
                        $html .= "<td style='font-size:11.5px !important; font-weight: 700;'>" . $totalMarks . "</td>";
                        if (isset($grade)) {
                            //                            dd(1);
                            if (isset($students_with_grade[$grade])) {
                                $students_with_grade[$grade] += 1;
                            } else {
                                $students_with_grade[$grade] = 1;
                            }
                        }
                        $html .= "<td style='font-size:11.5px !important;color:$color '>" . $grade . "</td>";
                        // dd( $html);
                        $html .= "<td style='font-size:11.5px !important; '>" . $gpa . "</td>";
                        if ($totalObtMarks == 0 || (isset($gpa[0]) && $grade == 'F')) {
                            $fail += 1;
                            $html .= "<td style='font-size:11.5px !important; color:red'>Fail</td>";

                        } else {
                            $pass += 1;

                            $html .= "<td style='font-size:11.5px !important;color:green '>Pass</td>";

                        }


                    }
                    $html .= '</tr></tbody></table>';
                    $html .= '<div style="page-break-inside:avoid;page-break-after:always"></div>';

                }
            }
            //            dd($marks);
            ksort($students_with_grade);
            $getClassCode = $unique_student_ids[0];
            //            dd($class_code);
//            $grades_all = DB::table('CLASS_CODE_GRADE_CRIETERIA')
//                ->select('GRADE')  // Include the columns you want to select
//                ->where('CLASS_CODE_ID', $class_code)
//                ->distinct()  // Use distinct after all necessary columns are selected
//                ->orderBy('MIN_GRADE', 'desc')  // Order by MIN_GRADE after selecting it
//                ->pluck('GRADE')
//                ->all();
            $gradingNew = DB::table('CLASS_CODE_GRADE_CRIETERIA')
                ->select('GRADE', DB::raw('MIN(MIN_GRADE) AS MIN_GRADE'))
                ->where('CLASS_CODE_ID', 3260)
                ->groupBy('GRADE')
                ->orderBy('MIN_GRADE', 'desc')
                ->get();
            $grade_all = [];
            foreach ($gradingNew as $key => $result) {
                $grades_all[$key] = $result->grade;
            }
            //             dd($grades_all);
            $classCodeCrieteria = DB::select("SELECT *
FROM CLASS_CODE_GRADE_CRIETERIA
WHERE
 CLASS_CODE_ID = '$class_code'");
            //table
//            dd($absent);
            $exclude = intval($fail) - count($Absent);
            //            dd($exclude);
            $html .= '<div class="grid-container">
                    <div class="grid-item" style="width: 30%">
                    <h3 style="  text-decoration: underline;"> Result Statistics: </h3>
                        <p>Registered Students :' . count($unique_student_ids) . '</p>

                        <p>Absent In Final Exam :' . count($Absent) . '</p>

                        <p>Fail Including
                            Absent Students :' . $fail . '</p>

                        <p>Fail Excluding
                            Absent Students :' . $exclude . '</p>

                        <p>Pass Students :' . $pass . '</p>

                    </div>
                    <div class="grid-item" tyle="width: 70%">
                    <h3 style="width: 30% ;   text-decoration: underline;">  Grading Scheme:</h3>

                        <table class="table-container1" >
                            <thead>
                                <th>From</th>
                                <th>To</th>
                                <th>Grade</th>
                                <th>GPA</th>
                            </thead>
                            <tbody>';
            foreach ($classCodeCrieteria as $ccc) {

                $html .= '<tr>
                                                <td>' . $ccc->min_grade . '</td>
                                                <td>' . $ccc->max_grade . '</td>
                                                <td>' . $ccc->grade . '</td>
                                                <td>' . $ccc->gpa . '</td>
                                            </tr>';

            }
            $html .= '</tbody>
                        </table>
                    </div>
                </div>';



            $numStudents = array_values($students_with_grade);
            //                        dd($students_with_grade);

            $maxCount = max($students_with_grade);
            //        dd(count($students_with_grade));
            $grades = array_keys($students_with_grade);
            $height_chart = count($grades) * 40;

            //        dd($height_chart);
            $html .= '<div class="chart" style="width:' . $height_chart . ' ">';
            $html .= '<h3 style="text-decoration: underline;"> Bar Graph: </h3>'; // non obe sheet
            $html .= '<div class="y-axis-label">Number of Students</div>'; // Add y-axis label
            //   dd($grades);
            // Loop through each grade and generate corresponding bar and label
            for ($i = 0; $i < count($grades); $i++) {
                //                dd($students_with_grade);
                $d_index = $students_with_grade[$grades[$i]] ?? 0;
                //                dd(   $d_index);
                $height = ($d_index / $maxCount) * 200; // Calculate bar height relative to the maximum count
                $left = 10 + $i * 50; // Set the horizontal position of the bar and label
                $lefts = $left + 15;
                $html .= '<div class="bar" style="height: ' .
                    $height .
                    'px; left: ' .
                    $left .
                    'px;">';

                // Check if the number of students is greater than zero
                if ($d_index > 0) {
                    $html .= $d_index;
                }

                $html .= '</div>';
                $html .= '<div class="label" style="left: ' . $lefts . 'px;"><span style="text-align:center ">' . $grades[$i] . '</span></div>';
            }


            $html .= '</div>';
            $html .= '<div class="x-axis-title">Grades</div>';

            // dd($grades_all);
            $data = [
                'pcv' => $html,
                'students' => $numStudents,
                'grading' => $students_with_grade,

                'grades' => $grades,
                'programs' => $program_detail

                // 'percentage' => $percentage
            ];
            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('examination.templates.obe_marks', $data)->setPaper('a4', 'landscape');
            return $pdf->stream('NonOBE.pdf');

        } else {
            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('examination.templates.not_found_result')->setPaper('a4', 'landscape');

            return $pdf->stream('NonOBE.pdf');
        }

    }



    ///////////////   VISITING TEACHER TYPE   \\\\\\\\\\\\\\\\\\\\

    public function visitingteachertypeCreate()
    {
        $data_acc = DB::table('acc_visiting_teacher_type')
            ->select('acc_visiting_teacher_type.*', 'acc_companies.company_name as company_name')
            ->leftJoin('acc_companies', 'acc_visiting_teacher_type.company_code', '=', 'acc_companies.company_code')
            ->where('acc_visiting_teacher_type.status', 'Active')
            ->orderby('acc_visiting_teacher_type.id', 'DESC')
            ->get();

        return view('accounts.finance.visiting_and_permanent_faculty_accounts.visiting_teacher_type.create', compact('data_acc'));
    }

    public function visitingteachertypeList()
    {
        $data_acc = DB::table('acc_visiting_teacher_type')
            ->select('acc_visiting_teacher_type.*', 'acc_companies.company_name as company_name')
            ->leftJoin('acc_companies', 'acc_visiting_teacher_type.company_code', '=', 'acc_companies.company_code')
            ->orderby('acc_visiting_teacher_type.id', 'DESC')
            ->get();

        return view('accounts.finance.visiting_and_permanent_faculty_accounts.visiting_teacher_type.list', compact('data_acc'));
    }

    public function visitingteachertypeStore(Request $request)
    {
        $validator = Validator::make(
            $request->all(),
            [
                'assign_company' => 'required',
                'visiting_teacher_type_code' => 'required',
                'visiting_teacher_type' => 'required'
            ],
            [
                'assign_company.required' => 'This Field is Required',
                'visiting_teacher_type_code.required' => 'This Field is Required',
                'visiting_teacher_type.required' => 'This Field is Required'
            ]
        );

        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $userprofile = $request->session()->get('userinfo');
        $data = $request->all();

        DB::table('acc_visiting_teacher_type')->insert([
            'company_code' => strtoupper($data['assign_company']),
            'visiting_teacher_type_code' => strtoupper($data['visiting_teacher_type_code']),
            'visiting_teacher_type' => strtoupper($data['visiting_teacher_type']),
            'created_by' => $userprofile->emp_id,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        return redirect('/acc/visitingteachertype/create')->with('success', 'Record Added Successfully');
    }
    public function visitingteachertypeEdit(Request $request)
    {

        $input = $request->all();
        $id = base64_decode($input['id']);
        $data = DB::table('acc_visiting_teacher_type')->select('*')->where('id', $id)->first();

        return view("accounts.finance.visiting_and_permanent_faculty_accounts.visiting_teacher_type.edit")->with(['data' => $data]);
    }


    public function visitingteachertypeUpdate(Request $request)
    {
        $validator = Validator::make(
            $request->all(),
            [
                'assign_company' => 'required',
                'visiting_teacher_type' => 'required'
            ],
            [
                'assign_company.required' => 'This Field is Required',
                'visiting_teacher_type.required' => 'This Field is Required'
            ]
        );

        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $input = $request->all();
        $id = base64_decode($input['id']);
        $userprofile = $request->session()->get('userinfo');

        DB::table('acc_visiting_teacher_type')
            ->where('id', $id)
            ->update([
                'company_code' => strtoupper($input['assign_company']),
                'visiting_teacher_type' => strtoupper($input['visiting_teacher_type']),
                'updated_by' => $userprofile->emp_id,
                'status' => isset($input['status']) ? 'Active' : 'Inactive',
                'updated_at' => now(),
                'updated_by' => $userprofile->emp_id
            ]);

        return redirect('/acc/visitingteachertype/list')->with('success', 'Record Updated Successfully');
    }

    public function getcompanytitlebyid_forvisitingteachertype(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $visiting_teacher_type_code = strtoupper($input['visiting_teacher_type_code']);
        $visiting_teacher_type = strtoupper($input['visiting_teacher_type']);
        $get_company_title = DB::select("select * from acc_companies where company_code='" . $company_code . "'");
        if ($get_company_title) {
            $company_title = $get_company_title[0]->company_name;
        } else {
            $company_title = "";
        }

        //  check duplicate
        $check_duplicate = DB::select("select * from acc_visiting_teacher_type where company_code='" . $company_code . "' and visiting_teacher_type_code='" . $visiting_teacher_type_code . "' and visiting_teacher_type='" . $visiting_teacher_type . "'");
        $check_duplicate_1 = DB::select("select * from acc_visiting_teacher_type where visiting_teacher_type_code='" . $visiting_teacher_type_code . "'");
        $check_duplicate_2 = DB::select("select * from acc_visiting_teacher_type where visiting_teacher_type='" . $visiting_teacher_type . "'");
        if ($check_duplicate || $check_duplicate_1 || $check_duplicate_2) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }
        //  check duplicate

        $output = [
            'response' =>
                [
                    'company_title' => $company_title,
                    'duplicate_error' => $duplicate_error
                ],
        ];

        return response()->json($output);
    }

    public function checkduplicatedata_forvisitingteachertype(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $visiting_teacher_type_code = strtoupper($input['visiting_teacher_type_code']);
        $visiting_teacher_type = strtoupper($input['visiting_teacher_type']);
        //  check duplicate
        $check_duplicate = DB::select("select * from acc_visiting_teacher_type where company_code='" . $company_code . "' and visiting_teacher_type_code='" . $visiting_teacher_type_code . "' and visiting_teacher_type='" . $visiting_teacher_type . "'");
        $check_duplicate_1 = DB::select("select * from acc_visiting_teacher_type where visiting_teacher_type_code='" . $visiting_teacher_type_code . "'");
        $check_duplicate_2 = DB::select("select * from acc_visiting_teacher_type where visiting_teacher_type='" . $visiting_teacher_type . "'");
        if ($check_duplicate || $check_duplicate_1 || $check_duplicate_2) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }
        //  check duplicate

        $output = [
            'response' =>
                [
                    'duplicate_error' => $duplicate_error,
                ],
        ];
        return response()->json($output);
    }

    //ASSIGN SUB GL TO VISITING TEACHER TYPE

    public function assignsubgltovisitingteachertypeCreate()
    {
        $data_acc = DB::table('acc_assign_sub_gl_to_vt_type')
            ->select('acc_assign_sub_gl_to_vt_type.*', 'acc_sub_gl_accounts.sub_gl_acc as sub_gl_acc_name', 'acc_visiting_teacher_type.visiting_teacher_type as visiting_teacher_type_name', 'acc_companies.company_name as company_name')
            ->leftJoin('acc_companies', 'acc_assign_sub_gl_to_vt_type.company_code', '=', 'acc_companies.company_code')
            ->leftJoin('acc_visiting_teacher_type', 'acc_assign_sub_gl_to_vt_type.visiting_teacher_type_code', '=', 'acc_visiting_teacher_type.visiting_teacher_type_code')
            ->leftJoin('acc_sub_gl_accounts', 'acc_assign_sub_gl_to_vt_type.sub_gl_acc_code', '=', 'acc_sub_gl_accounts.sub_gl_acc_code')
            ->where('acc_assign_sub_gl_to_vt_type.status', 'Active')
            ->orderby('acc_assign_sub_gl_to_vt_type.id', 'DESC')
            ->get();

        return view('accounts.finance.visiting_and_permanent_faculty_accounts.assign_sub_gl_to_visiting_teacher_type.create', compact('data_acc'));
    }

    public function assignsubgltovisitingteachertypeList()
    {
        $data_acc = DB::table('acc_assign_sub_gl_to_vt_type')
            ->select('acc_assign_sub_gl_to_vt_type.*', 'acc_sub_gl_accounts.sub_gl_acc as sub_gl_acc_name', 'acc_visiting_teacher_type.visiting_teacher_type as visiting_teacher_type_name', 'acc_companies.company_name as company_name')
            ->leftJoin('acc_companies', 'acc_assign_sub_gl_to_vt_type.company_code', '=', 'acc_companies.company_code')
            ->leftJoin('acc_visiting_teacher_type', 'acc_assign_sub_gl_to_vt_type.visiting_teacher_type_code', '=', 'acc_visiting_teacher_type.visiting_teacher_type_code')
            ->leftJoin('acc_sub_gl_accounts', 'acc_assign_sub_gl_to_vt_type.sub_gl_acc_code', '=', 'acc_sub_gl_accounts.sub_gl_acc_code')
            ->orderby('acc_assign_sub_gl_to_vt_type.id', 'DESC')
            ->get();


        return view('accounts.finance.visiting_and_permanent_faculty_accounts.assign_sub_gl_to_visiting_teacher_type.list', compact('data_acc'));
    }

    public function assignsubgltovisitingteachertypeStore(Request $request)
    {
        $validator = Validator::make(
            $request->all(),
            [
                'assign_company' => 'required',
                'visiting_teacher_type_code' => 'required',
                'sub_gl_acc_code' => 'required'
            ],
            [
                'assign_company.required' => 'This Field is Required',
                'visiting_teacher_type_code.required' => 'This Field is Required',
                'sub_gl_acc_code.required' => 'This Field is Required'
            ]
        );

        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $userprofile = $request->session()->get('userinfo');
        $data = $request->all();

        DB::table('acc_assign_sub_gl_to_vt_type')->insert([
            'company_code' => strtoupper($data['assign_company']),
            'visiting_teacher_type_code' => strtoupper($data['visiting_teacher_type_code']),
            'sub_gl_acc_code' => strtoupper($data['sub_gl_acc_code']),
            'created_by' => $userprofile->emp_id,
            'created_at' => now()
        ]);

        return redirect('/acc/assignsubgltovisitingteachertype/create')->with('success', 'Record Added Successfully');
    }
    public function assignsubgltovisitingteachertypeEdit(Request $request)
    {

        $input = $request->all();
        $id = base64_decode($input['id']);
        $data = DB::table('acc_assign_sub_gl_to_vt_type')->select('*')->where('id', $id)->first();

        return view("accounts.finance.visiting_and_permanent_faculty_accounts.assign_sub_gl_to_visiting_teacher_type.edit")->with(['data' => $data]);
    }


    public function assignsubgltovisitingteachertypeUpdate(Request $request)
    {
        $validator = Validator::make(
            $request->all(),
            [
                'assign_company' => 'required',
                'visiting_teacher_type_code' => 'required',
                'sub_gl_acc_code' => 'required'
            ],
            [
                'assign_company.required' => 'This Field is Required',
                'visiting_teacher_type_code.required' => 'This Field is Required',
                'sub_gl_acc_code.required' => 'This Field is Required'
            ]
        );

        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $input = $request->all();
        $id = base64_decode($input['id']);
        $userprofile = $request->session()->get('userinfo');

        DB::table('acc_assign_sub_gl_to_vt_type')
            ->where('id', $id)
            ->update([
                'company_code' => strtoupper($input['assign_company']),
                'visiting_teacher_type_code' => strtoupper($input['visiting_teacher_type_code']),
                'sub_gl_acc_code' => strtoupper($input['sub_gl_acc_code']),
                'status' => isset($input['status']) ? 'Active' : 'Inactive',
                'updated_at' => now(),
                'updated_by' => $userprofile->emp_id
            ]);

        return redirect('/acc/assignsubgltovisitingteachertype/list')->with('success', 'Record Updated Successfully');
    }

    public function getcompanytitlebyid_forassignsubgltovisitingteachertype(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $visiting_teacher_type_code = strtoupper($input['visiting_teacher_type_code']);
        $sub_gl_acc_code = strtoupper($input['sub_gl_acc_code']);
        $get_company_title = DB::select("select * from acc_companies where company_code='" . $company_code . "'");
        if ($get_company_title) {
            $company_title = $get_company_title[0]->company_name;
        } else {
            $company_title = "";
        }

        $visiting_teacher_type_list = DB::table('acc_visiting_teacher_type')->where('company_code', $company_code)->get();

        $visiting_teacher_type_dropdown = '';
        $visiting_teacher_type_dropdown .= '<option value="">Select Visiting Teacher Type</option>';
        foreach ($visiting_teacher_type_list as $row) {
            $visiting_teacher_type_dropdown .= '<option value="' . $row->visiting_teacher_type_code . '">' . $row->visiting_teacher_type_code . ' - (' . $row->visiting_teacher_type . ')</option>';
        }

        $subglacc_list = DB::table('acc_sub_gl_accounts')->where('company', $company_code)->get();

        $sub_gl_acc_dropdown = '';
        $sub_gl_acc_dropdown .= '<option value="">Select Sub Gl Accounts</option>';
        foreach ($subglacc_list as $row) {
            $sub_gl_acc_dropdown .= '<option value="' . $row->sub_gl_acc_code . '">' . $row->sub_gl_acc_code . ' - (' . $row->sub_gl_acc . ')</option>';
        }


        //  check duplicate
        $check_duplicate = DB::select("select * from acc_assign_sub_gl_to_vt_type where company_code='" . $company_code . "' and visiting_teacher_type_code='" . $visiting_teacher_type_code . "' and sub_gl_acc_code='" . $sub_gl_acc_code . "'");

        if ($check_duplicate) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }
        //  check duplicate

        $output = [
            'response' =>
                [
                    'company_title' => $company_title,
                    'visiting_teacher_type_dropdown' => $visiting_teacher_type_dropdown,
                    'sub_gl_acc_dropdown' => $sub_gl_acc_dropdown,
                    'duplicate_error' => $duplicate_error
                ],
        ];

        return response()->json($output);
    }

    public function checkduplicatedata_forassignsubgltovisitingteachertype(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $visiting_teacher_type_code = strtoupper($input['visiting_teacher_type_code']);
        $sub_gl_acc_code = strtoupper($input['sub_gl_acc_code']);
        //  check duplicate
        $check_duplicate = DB::select("select * from acc_assign_sub_gl_to_vt_type where company_code='" . $company_code . "' and visiting_teacher_type_code='" . $visiting_teacher_type_code . "' and sub_gl_acc_code='" . $sub_gl_acc_code . "'");

        if ($check_duplicate) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }
        //  check duplicate

        $output = [
            'response' =>
                [
                    'duplicate_error' => $duplicate_error,
                ],
        ];
        return response()->json($output);
    }

    // VISITING CONVEYANCE ALLOWANCE

    public function visitingconveyanceallowanceCreate(Request $request)
    {
        $vfca_id = '';
        $data = '';
        $id = '';
        $data_acc = '';
        $input = $request->all();

        if (!empty($input['id'])) {
            $id = base64_decode($input['id']);
        }
        // dd($input);
        if (!empty($id)) {
            $data = DB::table('acc_visiting_conveyance_allowance')
                ->select('*')
                ->where('id', $id)
                ->first();
        } else {
            $vfca_id = (DB::table('acc_visiting_conveyance_allowance')->max('vfca_id') ?? 0) + 1;

            $data_acc = DB::table('acc_visiting_conveyance_allowance')
                ->select('acc_visiting_conveyance_allowance.*', 'emp_designation.designation', 'acc_operating_units.project_name', 'acc_visiting_teacher_type.visiting_teacher_type as visiting_teacher_type_name', 'acc_companies.company_name as company_name')
                ->leftJoin('acc_companies', 'acc_visiting_conveyance_allowance.company_code', '=', 'acc_companies.company_code')
                ->leftJoin('acc_visiting_teacher_type', 'acc_visiting_conveyance_allowance.visiting_teacher_type_code', '=', 'acc_visiting_teacher_type.visiting_teacher_type_code')
                ->leftJoin('acc_operating_units', 'acc_visiting_conveyance_allowance.project_code', '=', 'acc_operating_units.project_code')
                ->leftJoin('emp_designation', 'acc_visiting_conveyance_allowance.designation_id', '=', 'emp_designation.designation_id')
                ->orderby('acc_visiting_conveyance_allowance.id', 'DESC')
                ->get();
        }
        $companies = DB::table('acc_companies')->get();
        $visiting_code = DB::table('acc_visiting_teacher_type')->where('status', 'Active')->get();
        $project = DB::table('acc_operating_units')->get();
        $designation = DB::table('emp_designation')->where('enable_flag','Y')->select('designation_id', 'designation')->get();
        // dd($designation);

        return view('accounts.finance.visiting_and_permanent_faculty_accounts.conveyance_allowance.create', compact('visiting_code', 'project', 'designation', 'data_acc', 'companies', 'vfca_id'))->with(['data' => $data]);
    }

    public function updateVfcaStatus(Request $request)
    {
        $vfca_id = $request->vfca_id;
        $status = $request->status;

        DB::beginTransaction();

        try {
            DB::table('acc_visiting_conveyance_allowance')
                ->where('vfca_id', $vfca_id)
                ->update([
                    'status' => $status,
                    'status_changed_by' => Auth::user()->emp_id,
                    'status_changed_at' => now(),
                ]);

            DB::commit();

            return response()->json(['message' => 'Status updated successfully.']);
        } catch (\Exception $e) {
            DB::rollback();

            \Log::error('Failed to update VFCA status: ' . $e->getMessage());

            return response()->json(['message' => 'Failed to update VFCA status. Please try again.'], 500);
        }
    }


    public function visitingconveyanceallowanceStore(Request $request)
    {
        $userprofile = $request->session()->get('userinfo');
        $data = $request->all();

        $validator = Validator::make($data, [
            'vfca_id' => 'required',
            'company_code' => 'required',
            'visiting_teacher_type_code' => 'required',
            'project_code' => 'required',
            'designation_id' => 'required',
            'conveyance_allowance' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => $validator->errors()->all(),
            ]);
        }

        $id = base64_decode($data['id'] ?? '');

        DB::beginTransaction();

        try {
            if (!empty($id)) {
                DB::table('acc_visiting_conveyance_allowance')->where('id', $id)->update([
                    'vfca_id' => $data['vfca_id'],
                    'company_code' => strtoupper($data['company_code']),
                    'visiting_teacher_type_code' => strtoupper($data['visiting_teacher_type_code']),
                    'project_code' => strtoupper($data['project_code']),
                    'designation_id' => strtoupper($data['designation_id']),
                    'conveyance_allowance' => strtoupper($data['conveyance_allowance']),
                    'updated_by' => $userprofile->emp_id,
                    'updated_on' => now(),
                ]);
            } else {
                if (empty($id)) {
                    $duplicateRecord = DB::table('acc_visiting_conveyance_allowance')
                    ->where('designation_id', $data['designation_id'])
                    ->where('project_code', $data['project_code'])
                    ->where('conveyance_allowance', $data['conveyance_allowance'])
                    ->first();
            
                if ($duplicateRecord) {
                    if ($duplicateRecord->status === 'Active') {
                        return response()->json([
                            'status' => false,
                            'message' => 'The same conveyance allowance is already assigned to this designation and project with an active status.',
                        ]);
                    } elseif ($duplicateRecord->status === 'Inactive') {
                        return response()->json([
                            'status' => false,
                            'message' => 'The same conveyance allowance is already assigned but is inactive. Please activate it instead of creating a duplicate entry.',
                        ]);
                    }
                }
                    $existingRecord = DB::table('acc_visiting_conveyance_allowance')
                        ->where('designation_id', $data['designation_id'])
                        ->where('project_code', $data['project_code'])
                        ->first();
                
                    if ($existingRecord) {
                        if ($existingRecord->status === 'Active') {
                            return response()->json([
                                'status' => false,
                                'message' => 'Conveyance allowance is already assigned to this designation and project with an active status.',
                            ]);
                        } elseif ($existingRecord->status === 'Inactive') {
                            return response()->json([
                                'status' => false,
                                'message' => 'Conveyance allowance is already assigned to this designation and project but is inactive. Please activate it instead of adding a new entry.',
                            ]);
                        }
                    }                              
                }
                $vfca_id = (DB::table('acc_visiting_conveyance_allowance')->max('vfca_id') ?? 0) + 1;

                $existingVfca_id = DB::table('acc_visiting_conveyance_allowance')
                ->where('vfca_id', $vfca_id)
                ->first();
                if ($existingVfca_id) {
                    return response()->json([
                        'status' => false,
                        'message' => 'Vfca ID Duplication Error.',
                    ]);
                }
                DB::table('acc_visiting_conveyance_allowance')->insert([
                    'vfca_id' => $vfca_id,
                    'company_code' => strtoupper($data['company_code']),
                    'visiting_teacher_type_code' => strtoupper($data['visiting_teacher_type_code']),
                    'project_code' => strtoupper($data['project_code']),
                    'designation_id' => strtoupper($data['designation_id']),
                    'conveyance_allowance' => strtoupper($data['conveyance_allowance']),
                    'created_by' => $userprofile->emp_id,
                    'created_on' => now(),
                ]);
            }

            DB::commit();

            return response()->json([
                'status' => true,
                'message' => !empty($id) ? 'Visiting Conveyance Allowance updated successfully!' : 'Visiting Conveyance Allowance saved successfully!',
            ]);

        } catch (\Exception $e) {
            DB::rollBack();

            \Log::error("Error occurred while saving Visiting Conveyance Allowance: " . $e->getMessage());

            return response()->json([
                'status' => false,
                'message' => 'An error occurred while saving. Please try again.',
            ]);
        }
    }

}

